<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Role;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Spatie\Permission\Models\Permission;
use Illuminate\Support\Facades\DB;


class RoleController extends Controller
{
    /**
     * التحقق من صلاحية إدارة الأدوار.
     */
    private function authorizeRoleManagement(User $actor): void
    {
        if (
            !$actor->hasRole('Super Admin') &&
            !$actor->can('manage_roles')
        ) {
            abort(403, 'ليس لديك صلاحية إدارة الأدوار والصلاحيات.');
        }
    }

    /**
     * حماية دور Super Admin.
     */
    private function protectSuperAdmin(User $actor, Role $role): void
    {
        if (
            $role->name === 'Super Admin' &&
            !$actor->hasRole('Super Admin')
        ) {
            abort(403, 'لا يمكنك تعديل دور Super Admin.');
        }
    }

    /**
     * عرض الأدوار.
     */
    public function index(Request $request)
    {
        $actor = $request->user();

        $this->authorizeRoleManagement($actor);

        $query = Role::withCount('users')
            ->where('guard_name', 'web')
            ->latest();

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where('name', 'like', "%{$search}%");
        }

        $roles = $query->paginate(15)->withQueryString();

        $stats = [
            'total' => Role::where('guard_name', 'web')->count(),
            'users' => DB::table('model_has_roles')
                ->where('model_type', User::class)
                ->distinct('model_id')
                ->count('model_id'),
            'permissions' => Permission::where('guard_name', 'web')->count(),
        ];

        return view('admin.roles.index', compact(
            'roles',
            'stats'
        ));
    }

    /**
     * نموذج إنشاء دور.
     */
    public function create(Request $request)
    {
        $this->authorizeRoleManagement($request->user());

        $permissions = Permission::where('guard_name', 'web')
            ->orderBy('name')
            ->get();

        return view('admin.roles.create', compact('permissions'));
    }

    /**
     * حفظ دور جديد.
     */
    public function store(Request $request)
    {
        $actor = $request->user();

        $this->authorizeRoleManagement($actor);

        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('roles', 'name')
                    ->where('guard_name', 'web'),
            ],

            'permissions' => [
                'nullable',
                'array',
            ],

            'permissions.*' => [
                'integer',
                'distinct',
                Rule::exists('permissions', 'id')
                    ->where('guard_name', 'web'),
            ],
        ]);

        $permissions = Permission::whereIn(
            'id',
            $validated['permissions'] ?? []
        )->get();

        $this->ensureAssignablePermissions($actor, $permissions);

        DB::transaction(function () use ($validated, $permissions) {

            $role = Role::create([
                'name' => $validated['name'],
                'guard_name' => 'web',
            ]);

            $role->syncPermissions($permissions);
        });

        return redirect()
            ->route('admin.roles.index')
            ->with('success', 'تم إنشاء الدور بنجاح.');
    }

    /**
     * عرض تفاصيل دور.
     */
    public function show(Request $request, Role $role)
    {
        $actor = $request->user();

        $this->authorizeRoleManagement($actor);
        $this->protectSuperAdmin($actor, $role);

        $role->load('permissions');

        $users = $role->users()
            ->select('users.id', 'users.name', 'users.email')
            ->latest()
            ->paginate(10);

        return view('admin.roles.show', compact(
            'role',
            'users'
        ));
    }

    /**
     * نموذج تعديل دور.
     */
    public function edit(Request $request, Role $role)
    {
        $actor = $request->user();

        $this->authorizeRoleManagement($actor);
        $this->protectSuperAdmin($actor, $role);

        $role->load('permissions');

        $permissions = Permission::where('guard_name', 'web')
            ->orderBy('name')
            ->get();

        return view('admin.roles.edit', compact(
            'role',
            'permissions'
        ));
    }

    /**
     * تحديث دور.
     */
    public function update(Request $request, Role $role)
    {
        $actor = $request->user();

        $this->authorizeRoleManagement($actor);
        $this->protectSuperAdmin($actor, $role);

        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('roles', 'name')
                    ->where('guard_name', 'web')
                    ->ignore($role->id),
            ],

            'permissions' => [
                'nullable',
                'array',
            ],

            'permissions.*' => [
                'integer',
                'distinct',
                Rule::exists('permissions', 'id')
                    ->where('guard_name', 'web'),
            ],
        ]);

        $permissions = Permission::whereIn(
            'id',
            $validated['permissions'] ?? []
        )->get();

        $this->ensureAssignablePermissions($actor, $permissions);

        DB::transaction(function () use (
            $role,
            $validated,
            $permissions
        ) {
            $role->update([
                'name' => $validated['name'],
            ]);

            $role->syncPermissions($permissions);
        });

        return redirect()
            ->route('admin.roles.show', $role->id)
            ->with('success', 'تم تحديث الدور وصلاحياته بنجاح.');
    }

    /**
     * حذف دور.
     */
    public function destroy(Request $request, Role $role)
    {
        $actor = $request->user();

        $this->authorizeRoleManagement($actor);
        $this->protectSuperAdmin($actor, $role);

        if ($role->users()->exists()) {
            return back()->with(
                'error',
                'لا يمكن حذف هذا الدور لوجود مستخدمين مرتبطين به.'
            );
        }

        DB::transaction(function () use ($role) {
            $role->syncPermissions([]);
            $role->delete();
        });

        return redirect()
            ->route('admin.roles.index')
            ->with('success', 'تم حذف الدور بنجاح.');
    }

    /**
     * منع إسناد صلاحيات أعلى من صلاحيات المسؤول.
     */
    private function ensureAssignablePermissions(
        User $actor,
        $permissions
    ): void {
        if ($actor->hasRole('Super Admin')) {
            return;
        }

        $actorPermissionIds = $actor->getAllPermissions()
            ->pluck('id')
            ->map(fn($id) => (int) $id);

        $requestedPermissionIds = $permissions
            ->pluck('id')
            ->map(fn($id) => (int) $id);

        if (
            $requestedPermissionIds
            ->diff($actorPermissionIds)
            ->isNotEmpty()
        ) {
            abort(403, 'لا يمكنك إسناد صلاحيات لا تمتلكها.');
        }
    }
}
