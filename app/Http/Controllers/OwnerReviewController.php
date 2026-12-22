<?php

namespace App\Http\Controllers;

use App\Models\House;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\ValidationException;

class OwnerReviewController extends Controller
{
    private function replyColumn(): string
    {
        // Older DarRif migrations called this column replay.
        $schema = DB::connection()->getSchemaBuilder();
        foreach (['reply', 'replay'] as $column) {
            if ($schema->hasColumn('reviews', $column)) {
                return $column;
            }
        }
        throw new \LogicException('The reviews table needs a nullable reply or replay column.');
    }

    private function owned(Request $request)
    {
        $owner = $request->user();
        abort_unless($owner->role === 'owner' && $owner->is_approved && !$owner->is_blocked, 403);

        return DB::table('reviews as r')
            ->join('house_bookings as b', 'b.id', '=', 'r.house_booking_id')
            ->join('houses as h', 'h.id', '=', 'b.house_id')
            ->join('users as u', 'u.id', '=', 'r.user_id')
            ->where('h.user_id', $owner->id)
            ->whereColumn('b.user_id', 'r.user_id')
            ->whereBetween('r.rating', [1, 5]);
    }

    public function index(Request $request)
    {
        $base = $this->owned($request);
        $filters = $request->validate([
            'house' => ['nullable', 'integer', 'min:1'],
            'tab' => ['nullable', 'in:all,waiting,replied'],
        ]);
        $houseId = (int) ($filters['house'] ?? 0);
        $tab = $filters['tab'] ?? 'all';
        $homes = House::where('user_id', $request->user()->id)
            ->orderBy('title')->orderBy('id')->get(['id', 'title']);

        if ($houseId) {
            abort_unless($homes->contains('id', $houseId), 404);
            $base->where('h.id', $houseId);
        }
        $column = $this->replyColumn();
        $empty = "NULLIF(TRIM(r.$column), '')";
        $counts = (clone $base)->selectRaw('r.rating, COUNT(*) AS amount')
            ->groupBy('r.rating')->pluck('amount', 'rating');
        $total = $counts->sum();
        $average = $total ? $counts->map(fn ($n, $rating) => $n * $rating)->sum() / $total : null;
        $waiting = (clone $base)->whereRaw("$empty IS NULL")->count();

        if ($tab !== 'all') {
            $base->whereRaw($empty . ($tab === 'waiting' ? ' IS NULL' : ' IS NOT NULL'));
        }
        $reviews = $base->select('r.id', 'r.rating', 'r.comment', 'r.created_at',
                "r.$column as answer", 'u.name', 'u.photo', 'h.title', 'h.id as home_id')
            ->selectSub(DB::table('house_photos as p')->select('p.path')
                ->whereColumn('p.house_id', 'h.id')->where('p.path', '!=', '')
                ->orderByRaw("CASE WHEN p.path = 'houses/default.jpg' THEN 1 ELSE 0 END")
                ->orderBy('position')->orderBy('id')->limit(1), 'cover')
            ->orderByDesc('r.created_at')->orderByDesc('r.id')
            ->paginate(6)->appends(array_filter(['tab'=>$tab, 'house'=>$houseId]))->fragment('feedback');

        if ($reviews->currentPage() > $reviews->lastPage()) {
            return to_route('owner.reviews.index', array_filter([
                'tab'=>$tab, 'house'=>$houseId, 'page'=>$reviews->lastPage(),
            ]))->with('reply_notice', $request->session()->get('reply_notice'));
        }

        return view('owner.reviews', compact('homes', 'houseId', 'tab', 'reviews',
            'counts', 'total', 'average', 'waiting'));
    }

    public function update(Request $request, int $review)
    {
        $request->merge(['reply_for' => $review]);
        $data = $request->validate(['reply' => ['required', 'string', 'max:2000']]);
        $this->saveReply($request, $review, trim($data['reply']));

        return back()->with('reply_notice', 'Your public reply was saved.');
    }

    public function destroy(Request $request, int $review)
    {
        $request->validate(['confirm_delete' => ['accepted']]);
        $this->saveReply($request, $review, null);

        return back()->with('reply_notice', 'Your reply was removed. The guest review is unchanged.');
    }

    private function saveReply(Request $request, int $review, ?string $answer): void
    {
        $column = $this->replyColumn();
        DB::transaction(function () use ($request, $review, $answer, $column) {
            $row = $this->owned($request)->where('r.id', $review)
                ->lockForUpdate()->first(['h.id as home_id', "r.$column as answer"]);
            abort_unless($row, 404);
            Gate::authorize('manage-house', House::findOrFail($row->home_id));

            // Do not overwrite a newer reply from another open browser tab.
            if ($request->input('version') !== hash('sha256', (string) $row->answer)) {
                throw ValidationException::withMessages(['version' => 'The reply changed. Refresh and check it before saving again.']);
            }
            DB::table('reviews')->where('id', $review)->update([
                $column => $answer, 'updated_at' => now(),
            ]);
        }, 3);
    }
}
