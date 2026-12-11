<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Feeder;
use App\Models\User;
use App\Services\AuditLogService;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

class UserController extends Controller
{
    public function index(Request $request): View
    {
        $users = User::query()
            ->withCount('ponds')
            ->when($request->search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%");
                });
            })
            ->when($request->role, function ($query, $role) {
                $query->where('role', $role);
            })
            ->when($request->status !== null && $request->status !== '', function ($query) use ($request) {
                $query->where('is_active', $request->status);
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $totalUsers = User::count();
        $totalFarmers = User::where('role', 'user')->count();
        $totalAdmins = User::where('role', 'admin')->count();
        $activeUsers = User::where('is_active', true)->count();

        return view('admin.users.index', compact(
            'users',
            'totalUsers',
            'totalFarmers',
            'totalAdmins',
            'activeUsers'
        ));
    }

    public function create(): View
    {
        $feeders = Feeder::orderBy('name')->get();
        return view('admin.users.create', compact('feeders'));
    }

    public function store(
        Request $request,
        AuditLogService $auditLog
    ): RedirectResponse {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', Password::min(8)->mixedCase()->numbers(), 'confirmed'],
            'role' => ['required', Rule::in(['admin', 'user'])],
            'is_active' => ['required', 'boolean'],
            'feeder_id' => ['nullable', 'integer', 'exists:feeders,id'],
            'pond_name' => ['nullable', 'string', 'max:80'],
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => $validated['password'],
            'role' => $validated['role'],
            'is_active' => $validated['is_active'],
            'email_verified_at' => now(),
        ]);

        if (!empty($validated['feeder_id'])) {
            $feeder = Feeder::find($validated['feeder_id']);
            if ($feeder) {
                $pondName = !empty($validated['pond_name']) ? trim($validated['pond_name']) : $feeder->name;
                $user->feeders()->syncWithoutDetaching([
                    $feeder->id => ['nickname' => $pondName],
                ]);
                $user->update(['active_feeder_id' => $feeder->id]);
            }
        }

        $auditLog->log(
            'created',
            'User Management',
            "Created {$user->role} account for {$user->name} ({$user->email}).",
            $user,
            null,
            [
                'name' => $user->name,
                'email' => $user->email,
                'role' => $user->role,
                'is_active' => $user->is_active,
            ]
        );

        return redirect()
            ->route('admin.users.index')
            ->with('success', 'User account created successfully.');
    }

    public function edit(User $user): View
    {
        $feeders = Feeder::orderBy('name')->get();
        return view('admin.users.edit', compact('user', 'feeders'));
    }

    public function update(
        Request $request,
        User $user,
        AuditLogService $auditLog
    ): RedirectResponse {
        $currentUser = $request->user();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($user->id),
            ],
            'role' => ['required', Rule::in(['admin', 'user'])],
            'is_active' => ['required', 'boolean'],
            'password' => ['nullable', 'string', 'min:8', 'confirmed'],
        ]);

        // Prevent an administrator from changing their own role.
        if ($currentUser->id === $user->id && $validated['role'] !== 'admin') {
            return back()->withErrors([
                'role' => 'You cannot remove your own administrator role.',
            ])->withInput();
        }

        // Prevent an administrator from deactivating their own account.
        if ($currentUser->id === $user->id && !$validated['is_active']) {
            return back()->withErrors([
                'is_active' => 'You cannot deactivate your own account.',
            ])->withInput();
        }

        // Protect the last active administrator.
        $removingAdminAccess = $user->role === 'admin'
            && ($validated['role'] !== 'admin' || !$validated['is_active']);

        if ($removingAdminAccess) {
            $activeAdmins = User::where('role', 'admin')
                ->where('is_active', true)
                ->count();

            if ($activeAdmins <= 1) {
                return back()->withErrors([
                    'role' => 'You cannot remove the last active administrator.',
                ])->withInput();
            }
        }

        // Capture existing values before updating.
        $oldName = $user->name;
        $oldEmail = $user->email;
        $oldRole = $user->role;
        $oldStatus = (bool) $user->is_active;

        $user->name = $validated['name'];
        $user->email = $validated['email'];
        $user->role = $validated['role'];
        $user->is_active = $validated['is_active'];

        $passwordChanged = !empty($validated['password']);

        if ($passwordChanged) {
            $user->password = $validated['password'];
        }

        $user->save();

        // Record ordinary profile information changes.
        $oldProfile = [];
        $newProfile = [];

        if ($oldName !== $user->name) {
            $oldProfile['name'] = $oldName;
            $newProfile['name'] = $user->name;
        }

        if ($oldEmail !== $user->email) {
            $oldProfile['email'] = $oldEmail;
            $newProfile['email'] = $user->email;
        }

        if (!empty($newProfile)) {
            $auditLog->log(
                'updated',
                'User Management',
                "Updated profile information for {$user->name} ({$user->email}).",
                $user,
                $oldProfile,
                $newProfile
            );
        }

        // Record role changes separately.
        if ($oldRole !== $user->role) {
            $auditLog->log(
                'role_changed',
                'User Management',
                "Changed the role of {$user->name} from {$oldRole} to {$user->role}.",
                $user,
                ['role' => $oldRole],
                ['role' => $user->role]
            );
        }

        // Record account activation or deactivation.
        if ($oldStatus !== (bool) $user->is_active) {
            $action = $user->is_active ? 'activated' : 'deactivated';

            $auditLog->log(
                $action,
                'User Management',
                "{$action} the account of {$user->name} ({$user->email}).",
                $user,
                ['is_active' => $oldStatus],
                ['is_active' => (bool) $user->is_active]
            );
        }

        // Record password changes without storing the actual password.
        if ($passwordChanged) {
            $auditLog->log(
                'password_changed',
                'User Management',
                "Changed the password for {$user->name} ({$user->email}).",
                $user,
                null,
                ['password_changed' => true]
            );
        }

        return redirect()
            ->route('admin.users.index')
            ->with('success', 'User account updated successfully.');
    }

    public function toggleStatus(
        User $user,
        AuditLogService $auditLog
    ): RedirectResponse {
        $currentUser = auth()->user();

        if ($currentUser->id === $user->id) {
            return back()->with('error', 'You cannot deactivate your own account.');
        }

        if ($user->role === 'admin' && $user->is_active) {
            $activeAdmins = User::where('role', 'admin')
                ->where('is_active', true)
                ->count();

            if ($activeAdmins <= 1) {
                return back()->with('error', 'You cannot deactivate the last active administrator.');
            }
        }

        $oldStatus = (bool) $user->is_active;

        $user->is_active = !$user->is_active;
        $user->save();

        $action = $user->is_active ? 'activated' : 'deactivated';

        $auditLog->log(
            $action,
            'User Management',
            "{$action} the account of {$user->name} ({$user->email}).",
            $user,
            ['is_active' => $oldStatus],
            ['is_active' => (bool) $user->is_active]
        );

        $message = $user->is_active
            ? 'User account activated successfully.'
            : 'User account deactivated successfully.';

        return back()->with('success', $message);
    }
}
