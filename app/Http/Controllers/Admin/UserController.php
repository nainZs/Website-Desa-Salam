<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class UserController extends Controller
{
    public function index(): View
    {
        Gate::authorize('manage-users');

        return view('desa-salam.cms.users', [
            'title' => 'Pengguna Admin',
            'users' => User::where('role', 'administrator')->orderBy('name')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        Gate::authorize('manage-users');
        $data = $this->validated($request);
        DB::transaction(function () use ($request, $data) {
            $user = new User;
            $user->forceFill($data + ['role' => 'administrator'])->save();
            $this->log($request, 'create', $user);
        });

        return back()->with('status', 'Akun admin dibuat.');
    }

    public function update(Request $request, User $user): RedirectResponse
    {
        Gate::authorize('manage-users');
        $data = $this->validated($request, $user);
        if ($request->user()->is($user) && ! $data['is_active']) {
            throw ValidationException::withMessages(['is_active' => 'Anda tidak dapat menonaktifkan akun sendiri.']);
        }

        DB::transaction(function () use ($request, $data, $user) {
            $admins = User::where('role', 'administrator')->orderBy('id')->lockForUpdate()->get();
            $actor = $admins->find($request->user()->id);
            abort_unless($actor?->isActiveAdmin() && $actor->auth_version === $request->session()->get('admin_auth_version'), 403);
            $account = $admins->find($user->id);
            abort_unless($account, 404);
            if ($account->is_active && ! $data['is_active'] && $admins->where('is_active', true)->count() <= 1) {
                throw ValidationException::withMessages(['is_active' => 'Harus ada setidaknya satu admin aktif.']);
            }
            $account->forceFill($data);
            if ($account->isDirty(['is_active', 'password', 'email'])) {
                $account->auth_version++;
            }
            $account->save();
            if ($actor->is($account)) {
                $request->session()->put('admin_auth_version', $account->auth_version);
            }
            $this->log($request, 'update', $account);
        });

        return back()->with('status', 'Perubahan akun admin tersimpan.');
    }

    private function validated(Request $request, ?User $user = null): array
    {
        $data = $request->validate([
            'name' => 'required|string|max:100',
            'email' => ['required', 'email', 'max:255', Rule::unique('users')->ignore($user?->id)],
            'role' => 'missing',
            'is_active' => 'required|boolean',
            'password' => [$user ? 'nullable' : 'required', 'string', Password::min(12)->letters()->numbers(), 'confirmed', 'max:255'],
        ], ['role.missing' => 'Semua akun admin memiliki hak yang sama. Buka ulang halaman ini.']);
        $data['is_active'] = (bool) $data['is_active'];
        if (empty($data['password'])) {
            unset($data['password']);
        }

        return $data;
    }

    private function log(Request $request, string $action, User $user): void
    {
        AuditLog::create([
            'user_id' => $request->user()->id, 'action' => $action, 'section' => 'pengguna-admin',
            'description' => ($action === 'create' ? 'Membuat' : 'Memperbarui').' akun admin #'.$user->id,
        ]);
    }
}
