<?php

namespace App\Http\Controllers;

use App\Services\DatabaseUploads;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use Throwable;

class ProfileController extends Controller
{
    public function edit(Request $request): View
    {
        return view('profile.edit', ['user' => $request->user()]);
    }

    public function update(Request $request): RedirectResponse
    {
        $user = $request->user();
        $action = $request->input('action', 'info');
        if ($action === 'proof' || $action === 'photo') {
            return $this->upload($request, $action === 'proof');
        }
        abort_unless($action === 'info', 422);

        if (is_string($request->email)) {
            $request->merge(['email' => strtolower(trim($request->email))]);
        }
        if (is_string($request->phone)) {
            $request->merge(['phone' => preg_replace('/[\\s()\-]/', '', $request->phone)]);
        }

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users')->ignore($user)],
            'phone' => ['required', 'string', 'regex:/^\+[1-9][0-9]{7,14}$/D'],
            'country' => ['required', 'string', 'max:100'],
        ], ['phone.regex' => 'Use an international number, for example +212612345678.']);

        if ($data['email'] !== $user->email) {
            $request->validate(['current_password' => ['required','string','current_password']]);
            $user->email_verified_at = null;
        }
        $user->name = $data['name'];
        $user->email = $data['email'];
        $user->phone = $data['phone'];
        $user->country = $data['country'];
        $user->saveOrFail();

        return redirect()->route('profile.edit')->with('status', 'profile-updated');
    }

    // No public URL or public symlink for identity documents.
    private function disk(bool $proof)
    {
        if (config('filesystems.database_uploads')) {
            return new DatabaseUploads($proof);
        }

        return $proof
            ? Storage::build(['driver' => 'local', 'root' => storage_path('app/private/darrif'), 'visibility' => 'private'])
            : Storage::disk('public');
    }

    private function upload(Request $request, bool $proof): RedirectResponse
    {
        $user = $request->user();
        if ($proof) {
            abort_unless($user->role === 'owner' && !$user->is_approved && !$user->is_blocked, 403);
        }
        $column = $proof ? 'proof_document' : 'photo';
        $request->validate([$column => $proof
            ? ['required', 'file', 'mimes:pdf,jpg,jpeg,png', config('filesystems.database_uploads') ? 'max:4096' : 'max:5120']
            : ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048', 'dimensions:max_width=4096,max_height=4096']
        ]);
        $disk = $this->disk($proof);
        $folder = ($proof ? 'proofs/' : 'avatars/').$user->id;
        $path = $disk->putFile($folder, $request->file($column));
        if (!$path) {
            throw ValidationException::withMessages([$column => 'Upload failed. Please try again.']);
        }
        try {
            $old = DB::transaction(function () use ($user, $column, $path, $proof) {
                $current = User::lockForUpdate()->findOrFail($user->id);
                if ($proof) {
                    abort_unless($current->role === 'owner' && !$current->is_approved && !$current->is_blocked, 403);
                }
                $old = $current->$column;
                if ($proof) {
                    $current->owner_rejection_reason = null;
                    $current->owner_submitted_at = now();
                    $current->owner_reviewed_at = null;
                    $current->owner_reviewed_by = null;
                }
                $current->$column = $path;
                $current->saveOrFail();
                return $old;
            });
        } catch (Throwable $error) {
            $disk->delete($path);
            throw $error;
        }
        $this->removeUpload($old, $proof, $user->id);

        return redirect()->route('profile.edit', ['tab' => $proof ? 'verification' : 'info'])
            ->with('status', $proof ? 'proof-uploaded' : 'photo-updated');
    }

    private function removeUpload(?string $path, bool $proof, int $id): void
    {
        $prefix = ($proof ? 'proofs/' : 'avatars/').$id.'/';
        if ($path && $path === $prefix.basename($path) && !str_contains($path, '..')) {
            $this->disk($proof)->delete($path);
        }
    }

    public function destroy(Request $request): RedirectResponse
    {
        $request->validateWithBag('userDeletion', [
            'password' => ['required', 'string', 'current_password'],
            'confirm_delete' => ['accepted'],
        ]);
        $user = $request->user();
        if ($user->role === 'admin') {
            return back()->withErrors(['account' => 'Admin accounts cannot be deleted here.'], 'userDeletion');
        }
        $deleted = DB::transaction(function () use ($user) {
            $current = User::lockForUpdate()->findOrFail($user->id);
            foreach (['houses', 'house_bookings', 'reviews'] as $table) {
                if (DB::table($table)->where('user_id', $current->id)->exists()) {
                    return null;
                }
            }
            DB::table('house_user')->where('user_id', $current->id)->delete();
            DB::table('password_reset_tokens')->where('email', $current->email)->delete();
            if (!$current->delete()) {
                throw new \RuntimeException('Account deletion failed.');
            }
            return $current;
        });
        if (!$deleted) {
            return back()->withErrors(['account' => 'Your account has linked homes, bookings or reviews. Contact support before closing it.'], 'userDeletion');
        }
        // The account is already deleted, so avoid writing a new remember token.
        Auth::guard('web')->logoutCurrentDevice();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        $this->removeUpload($deleted->photo, false, $user->id);
        $this->removeUpload($deleted->proof_document, true, $user->id);
        return redirect()->route('home')->with('status', 'account-deleted');
    }
}
