<?php

namespace Modules\Admin\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Modules\Admin\Http\Requests\Admin\StoreAdminRequest;
use Modules\Admin\Http\Requests\Admin\UpdateAdminRequest;
use Modules\Admin\Models\Admin;
use Modules\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class AdminController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $admins = Admin::query()
            ->with('role')
            ->when($request->search, fn ($q) => $q->where('name', 'like', "%{$request->search}%")
                ->orWhere('mobile', 'like', "%{$request->search}%")
            )
            ->when($request->role_id, fn ($q) => $q->where('role_id', $request->role_id)
            )
            ->when($request->status !== null, fn ($q) => $q->where('status', $request->status)
            )
            ->latest('id')
            ->get();

        return view('admin::admin.admin.index', compact('admins'));
    }

    /**
     * Show the form for creating a new admin.
     */
    public function create()
    {
        $roles = Cache::rememberForever('roles_except_super_admin', function () {
            return Role::cachedRoles()->filter(fn ($role) => $role->name !== Role::SUPER_ADMIN);
        });
        $admin = auth('admin')->user();  // returns the Admin model

        activity('تغییرات در ادمین ها')
            ->causedBy($admin)
            ->withProperties(['نام' => $admin->name])
            ->log('ادمین با موفقیت اضافه شد');

        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        return view('admin::admin.admin.create', compact('roles'));
    }

    /**
     * Store a newly created admin.
     */
    public function store(StoreAdminRequest $request)
    {
        $validated = $request->validated();

        $validated['password'] = bcrypt($validated['password']);

        Admin::query()->create($validated);

        Cache::forget('admins_list');

        return redirect()->route('admin.index')->with('success', 'ادمین با موفقیت اضافه شد.');
    }

    /**
     * Show the form for editing the specified admin.
     */
    public function edit(Admin $admin)
    {
        $roles = Cache::rememberForever('roles_except_super_admin', function () {
            return Role::cachedRoles()->filter(fn ($role) => $role->name !== Role::SUPER_ADMIN);
        });

        $isSuperAdmin = $admin->role?->name === Role::SUPER_ADMIN;

        // Log the activity using the currently logged-in admin
        activity('تغییرات در ادمین ها')
            ->causedBy(auth('admin')->user())
            ->withProperties(['نام' => $admin->name])
            ->log('ادمین با موفقیت ویرایش شد');

        return view('admin::admin.admin.edit', compact('roles', 'admin', 'isSuperAdmin'));
    }

    /**
     * Update the specified admin.
     */
    public function update(UpdateAdminRequest $request, Admin $admin)
    {
        $validated = $request->validated();

        if (! empty($validated['password'])) {
            $validated['password'] = bcrypt($validated['password']);
        } else {
            unset($validated['password']);
        }

        if ($admin->role?->name === Role::SUPER_ADMIN) {
            unset($validated['role_id'], $validated['status']);
        }
        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        $admin->update($validated);

        Cache::forget('admins_list');

        return redirect()->route('admin.index')->with('success', 'ادمین با موفقیت بروزرسانی شد.');
    }

    /**
     * Remove the specified admin.
     */
    public function destroy(Admin $admin)
    {
        if ($admin->role?->name === Role::SUPER_ADMIN) {
            return redirect()->route('admin.index')->withErrors('نمی‌توانید مدیر کل را حذف کنید.');
        }

        $admin->delete();

        Cache::forget('admins_list');

        // Log the activity using the currently logged-in admin
        activity('تغییرات در ادمین ها')
            ->causedBy(auth('admin')->user())
            ->withProperties(['نام' => $admin->name])
            ->log('ادمین با موفقیت حذف شد');

        return redirect()->route('admin.index')->with('success', 'ادمین با موفقیت حذف شد.');
    }

    /**
     * Display the specified admin.
     */
    public function show(Admin $admin)
    {
        return view('admin::admins.show', compact('admin'));
    }

    /**
     * Show permissions page for an admin.
     */
    public function permissions(Admin $admin)
    {
        return view('admin::admins.permissions', compact('admin'));
    }
}
