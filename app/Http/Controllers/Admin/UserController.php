<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Spatie\Permission\Models\Role;

class UserController extends Controller
{
    /**
     * التحقق من صلاحية إدارة المستخدمين.
     */
    private function authorizeUserAccess(User $actor): void
    {
        if (
            !$actor->hasRole('Super Admin') &&
            !$actor->can('manage_users')
        ) {
            abort(403, 'ليس لديك صلاحية إدارة المستخدمين.');
        }
    }

    /**
     * التحقق من إمكانية إدارة المستخدم المستهدف.
     */
    private function authorizeUserManagement(
        User $actor,
        User $target
    ): void {
        $this->authorizeUserAccess($actor);

        if (
            $target->hasRole('Super Admin') &&
            !$actor->hasRole('Super Admin')
        ) {
            abort(403, 'لا يمكنك إدارة حساب Super Admin.');
        }
    }

    /**
     * التحقق من صلاحية إدارة الأدوار.
     */
    private function canManageRoles(User $actor): bool
    {
        return $actor->hasRole('Super Admin')
            || $actor->can('manage_roles');
    }

    /**
     * عرض المستخدمين.
     */
    public function index(Request $request)
    {
        $actor = $request->user();

        $this->authorizeUserAccess($actor);

        $query = User::with('roles')->latest();

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
            });
        }

        if ($request->filled('role')) {
            $role = $request->role;

            $query->whereHas('roles', function ($q) use ($role) {
                $q->where('name', $role);
            });
        }

        $users = $query->paginate(15)->withQueryString();

        $roles = Role::where('guard_name', 'web')
            ->orderBy('name')
            ->get();

        $stats = [
            'total' => User::count(),

            'admins' => User::role([
                'Super Admin',
                'Admin',
                'Manager',
                'Event Manager',
                'Ticket Manager',
                'Ticket Scanner',
            ])->count(),

            'customers' => User::doesntHave('roles')->count(),
        ];

        return view('admin.users.index', compact(
            'users',
            'roles',
            'stats'
        ));
    }

    /**
     * عرض تفاصيل مستخدم.
     */
    public function show(Request $request, User $user)
    {
        $this->authorizeUserManagement(
            $request->user(),
            $user
        );

        $user->load([
            'roles.permissions',
            'permissions',
        ]);

        return view('admin.users.show', compact('user'));
    }

    /**
     * نموذج إضافة مستخدم.
     */
    public function create(Request $request)
    {
        $actor = $request->user();

        $this->authorizeUserAccess($actor);

        $roles = $this->getAssignableRoles($actor);

        return view('admin.users.create', compact('roles'));
    }

    /**
     * حفظ مستخدم جديد.
     */
    public function store(Request $request)
    {
        $actor = $request->user();

        $this->authorizeUserAccess($actor);

        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:255',
            ],

            'email' => [
                'required',
                'email',
                'max:255',
                'unique:users,email',
            ],

            'password' => [
                'required',
                'confirmed',
                Password::min(8)->letters()->numbers(),
            ],

            'role' => [
                'nullable',
                'integer',
                Rule::exists('roles', 'id')
                    ->where('guard_name', 'web'),
            ],
        ]);

        $role = null;

        if ($request->filled('role')) {

            if (!$this->canManageRoles($actor)) {
                abort(403, 'ليس لديك صلاحية إسناد الأدوار.');
            }

            $role = Role::where('guard_name', 'web')
                ->findOrFail($validated['role']);

            $assignableRoles = $this->getAssignableRoles($actor);

            if (!$assignableRoles->contains('id', $role->id)) {
                abort(403, 'ليس لديك صلاحية إسناد هذا الدور.');
            }
        }

        DB::transaction(function () use ($validated, $role) {

            $user = User::create([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'password' => Hash::make($validated['password']),
            ]);

            if ($role) {
                $user->assignRole($role);
            }
        });

        return redirect()
            ->route('admin.users.index')
            ->with('success', 'تم إنشاء المستخدم بنجاح.');
    }

    /**
     * نموذج تعديل المستخدم.
     */
    public function edit(Request $request, User $user)
    {
        $actor = $request->user();

        $this->authorizeUserManagement($actor, $user);

        $roles = $this->getAssignableRoles($actor);

        $user->load('roles');

        return view('admin.users.edit', compact(
            'user',
            'roles'
        ));
    }

    /**
     * تحديث بيانات المستخدم.
     */
    public function update(Request $request, User $user)
    {
        $actor = $request->user();

        $this->authorizeUserManagement($actor, $user);

        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:255',
            ],

            'email' => [
                'required',
                'email',
                Rule::unique('users', 'email')->ignore($user->id),
            ],

            'password' => [
                'nullable',
                'confirmed',
                Password::min(8)->letters()->numbers(),
            ],

            'role' => [
                'nullable',
                'integer',
                Rule::exists('roles', 'id')
                    ->where('guard_name', 'web'),
            ],
        ]);

        $canManageRoles = $this->canManageRoles($actor);

        // منع تغيير دور الحساب الشخصي.
        if ($actor->id === $user->id && $request->has('role')) {
            abort(403, 'لا يمكنك تغيير دور حسابك الشخصي.');
        }

        // منع إرسال حقل الدور دون امتلاك الصلاحية.
        if ($request->has('role') && !$canManageRoles) {
            abort(403, 'ليس لديك صلاحية تعديل أدوار المستخدمين.');
        }

        $role = null;

        if ($request->has('role') && !empty($validated['role'])) {

            $role = Role::where('guard_name', 'web')
                ->findOrFail($validated['role']);

            $assignableRoles = $this->getAssignableRoles($actor);

            if (!$assignableRoles->contains('id', $role->id)) {
                abort(403, 'ليس لديك صلاحية إسناد هذا الدور.');
            }
        }

        DB::transaction(function () use (
            $validated,
            $user,
            $request,
            $canManageRoles,
            $role
        ) {

            $user->name = $validated['name'];
            $user->email = $validated['email'];

            if (!empty($validated['password'])) {
                $user->password = Hash::make($validated['password']);
            }

            $user->save();

            if ($canManageRoles && $request->has('role')) {

                if ($role) {
                    $user->syncRoles([$role]);
                } else {
                    $user->syncRoles([]);
                }
            }
        });

        return redirect()
            ->route('admin.users.show', $user->id)
            ->with('success', 'تم تحديث بيانات المستخدم بنجاح.');
    }

    /**
     * حذف مستخدم.
     */
    public function destroy(Request $request, User $user)
    {
        $actor = $request->user();

        $this->authorizeUserManagement($actor, $user);

        // منع حذف الحساب الشخصي.
        if ($actor->id === $user->id) {
            return back()->with(
                'error',
                'لا يمكنك حذف حسابك الشخصي.'
            );
        }

        // حماية الحجوزات والسجلات المالية المرتبطة.
        if ($user->bookings()->exists()) {
            return back()->with(
                'error',
                'لا يمكن حذف هذا المستخدم لوجود حجوزات مرتبطة بحسابه.'
            );
        }

        DB::transaction(function () use ($user) {

            $user->syncRoles([]);
            $user->syncPermissions([]);

            $user->delete();
        });

        return redirect()
            ->route('admin.users.index')
            ->with('success', 'تم حذف المستخدم بنجاح.');
    }

    /**
     * الأدوار التي يسمح للمسؤول بإسنادها.
     */
    private function getAssignableRoles(User $actor)
    {
        $roles = Role::where('guard_name', 'web')
            ->with('permissions')
            ->orderBy('name')
            ->get();

        if ($actor->hasRole('Super Admin')) {
            return $roles;
        }

        if (!$actor->can('manage_roles')) {
            return $roles->filter(function ($role) {
                return false;
            })->values();
        }

        $actorPermissionIds = $actor->getAllPermissions()
            ->pluck('id')
            ->map(fn($id) => (int) $id);

        return $roles->filter(function ($role) use ($actorPermissionIds) {

            if ($role->name === 'Super Admin') {
                return false;
            }

            $rolePermissionIds = $role->permissions
                ->pluck('id')
                ->map(fn($id) => (int) $id);

            return $rolePermissionIds
                ->diff($actorPermissionIds)
                ->isEmpty();
        })->values();
    }
}
