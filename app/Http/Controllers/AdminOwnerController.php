<?php

namespace App\Http\Controllers;

use App\Services\DatabaseUploads;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class AdminOwnerController extends Controller
{
    private function authorizeAdmin(Request $request): void
    {
        $actor = $request->user();
        abort_unless($actor && $actor->role === 'admin' && !$actor->is_blocked, 403);
    }

    private function accounts()
    {
        return DB::table('users')->where('role','owner')->where('is_blocked', false);
    }

    private function group(string $tab)
    {
        $query = $this->accounts();
        if ($tab === 'approved') {
            return $query->where('is_approved',true);
        }
        $query->where('is_approved',false);
        if ($tab === 'rejected') {
            return $query->whereNotNull('owner_rejection_reason');
        }
        $query->whereNull('owner_rejection_reason');
        return $tab === 'missing'
            ? $query->whereRaw("NULLIF(TRIM(proof_document), '') IS NULL")
            : $query->whereRaw("NULLIF(TRIM(proof_document), '') IS NOT NULL");
    }

    private function version(object $owner): string
    {
        return hash('sha256', $owner->id.'|'.$owner->proof_document.'|'.$owner->owner_submitted_at);
    }

    // Match the private root and server-generated filenames used by ProfileController.
    private function fileFor(object $owner): ?array
    {
        $name = (string) $owner->proof_document;
        $prefix = 'proofs/'.$owner->id.'/';
        if (!str_starts_with($name,$prefix) ||
            !preg_match('/^[a-zA-Z0-9_-]+\.(pdf|png|jpe?g)$/iD',substr($name,strlen($prefix)))) {
            return null;
        }
        if (config('filesystems.database_uploads')) {
            $bytes = (new DatabaseUploads(true))->get($name);
            if (!$bytes || strlen($bytes) > 4 * 1024 * 1024) return null;
            $type = (new \finfo(FILEINFO_MIME_TYPE))->buffer($bytes);
            $ext = ['application/pdf'=>'pdf','image/jpeg'=>'jpg','image/png'=>'png'][$type] ?? null;
            $actual = strtolower(pathinfo($name, PATHINFO_EXTENSION));
            if (!$ext || $ext !== ($actual === 'jpeg' ? 'jpg' : $actual)) return null;
            return compact('bytes', 'type', 'ext');
        }
        $root = realpath(storage_path('app/private/darrif'));
        if (!$root) return null;
        $file = realpath($root.DIRECTORY_SEPARATOR.$name);
        $folder = $root.DIRECTORY_SEPARATOR.'proofs'.DIRECTORY_SEPARATOR.$owner->id;
        if (!$file || dirname($file) !== $folder || !is_file($file) || !is_readable($file)
            || filesize($file) > 5*1024*1024 || filesize($file) === 0) return null;

        $type = (new \finfo(FILEINFO_MIME_TYPE))->file($file);
        $ext = ['application/pdf'=>'pdf','image/jpeg'=>'jpg','image/png'=>'png'][$type] ?? null;
        $actual = strtolower(pathinfo($file, PATHINFO_EXTENSION));
        if (!$ext || $ext !== ($actual === 'jpeg' ? 'jpg' : $actual)) return null;
        return compact('file','type','ext');
    }

    public function listing(Request $request): array
    {
        $this->authorizeAdmin($request);
        $tabs = ['pending'=>'Pending','approved'=>'Approved','rejected'=>'Rejected','missing'=>'Awaiting documents'];
        $tab = $request->query('tab');
        if (!is_string($tab) || !isset($tabs[$tab])) $tab = 'pending';
        $search = $request->query('q');
        $search = is_string($search) ? mb_substr(trim($search),0,100) : '';
        $filters = ['section'=>'owners','tab'=>$tab];
        if ($search !== '') $filters['q'] = $search;

        $counts = [];
        foreach ($tabs as $key=>$label) {
            $counts[$key] = $this->group($key)->count();
        }
        $query = $this->group($tab)->select('id','name','email','country','photo','proof_document',
            'created_at','owner_submitted_at','owner_reviewed_at','owner_rejection_reason');
        if ($search !== '') {
            $like = '%'.strtr(mb_strtolower($search), ['!'=>'!!','%'=>'!%','_'=>'!_']).'%';
            $query->whereRaw("(LOWER(name) LIKE ? ESCAPE '!' OR LOWER(email) LIKE ? ESCAPE '!')",[$like,$like]);
        }
        if ($tab === 'pending') $query->orderBy('id');
        else $query->orderByDesc('owner_reviewed_at')->orderByDesc('id');
        $page = min(100000,max(1,$request->integer('page',1)));
        $owners = $query->paginate(5,['*'],'page',$page)->appends($filters)->fragment('oa-work');
        $selected = $owners->getCollection()->firstWhere('id',$request->integer('owner')) ?? $owners->first();
        $missing = $tab==='pending' && $search==='' ? $this->group('missing')->orderBy('id')->limit(2)->get(['id','name','photo']) : [];
        $version = $selected ? $this->version($selected) : '';
        $format = $selected ? ($this->fileFor($selected)['ext'] ?? null) : null;
        $canDecide = $selected && $tab === 'pending';
        return compact('tabs','tab','search','counts','filters','owners','selected','missing','version','format','canDecide');
    }

    public function document(Request $request, int $owner, string $version)
    {
        $this->authorizeAdmin($request);
        $account = $this->accounts()->where('id',$owner)->first();
        abort_unless($account && hash_equals($this->version($account),$version),404);
        $proof = $this->fileFor($account);
        abort_unless($proof,404);
        $headers = [
            'Content-Type'=>$proof['type'],
            'Content-Disposition'=>'inline; filename="proof.'.$proof['ext'].'"',
            'X-Content-Type-Options'=>'nosniff',
            'X-Frame-Options'=>'SAMEORIGIN',
            'Content-Security-Policy'=>"frame-ancestors 'self'; base-uri 'none'; form-action 'none'",
            'Referrer-Policy'=>'no-referrer',
            'Cross-Origin-Resource-Policy'=>'same-origin',
        ];
        $response = isset($proof['bytes'])
            ? response($proof['bytes'], 200, $headers)
            : response()->file($proof['file'], $headers);
        $response->headers->set('Cache-Control','private, no-store, max-age=0');
        return $response;
    }

    public function decide(Request $request, int $owner)
    {
        $this->authorizeAdmin($request);
        if (is_string($request->input('reason'))) {
            $request->merge(['reason'=>trim($request->input('reason'))]);
        }
        $data = $request->validate([
            'decision'=>['required','in:approve,reject'],
            'reason'=>['required_if:decision,reject','nullable','string','max:600'],
            'version'=>['required','string','size:64'],
            'confirm'=>['accepted'],
        ]);
        $approve = $data['decision']==='approve';
        $admin = $request->user()->id;
        DB::transaction(function () use ($owner,$data,$approve,$admin) {
            $actor = DB::table('users')->where('id',$admin)->lockForUpdate()->first();
            abort_unless($actor && $actor->role==='admin' && !$actor->is_blocked,403);
            $target = $this->accounts()->where('id',$owner)->lockForUpdate()->first();
            abort_unless($target,404);
            if ($target->is_approved || $target->owner_rejection_reason !== null ||
                !trim((string)$target->proof_document) || !hash_equals($this->version($target),$data['version'])) {
                throw ValidationException::withMessages(['version'=>'This application changed. Review the latest submission first.']);
            }
            if ($approve && !$this->fileFor($target)) {
                throw ValidationException::withMessages(['version'=>'The document is unavailable. Ask for a replacement.']);
            }
            $updated = $this->group('pending')->where('id',$owner)
                ->where('proof_document',$target->proof_document)->update([
                    'is_approved'=>$approve,
                    'owner_rejection_reason'=>$approve ? null : $data['reason'],
                    'owner_reviewed_at'=>now(), 'owner_reviewed_by'=>$admin, 'updated_at'=>now(),
                ]);
            abort_unless($updated === 1,409);
        },3);
        return to_route('admin.dashboard',['section'=>'owners'])
            ->with('owner_notice',$approve ? 'Owner approved. Dashboard access is enabled.' : 'Application rejected. The owner can read your reason and resubmit.');
    }
}
