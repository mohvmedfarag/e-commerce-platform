<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Http\Requests\AdminRequest;
use App\Models\Admin;
use App\Services\Dashboard\AdminService;
use App\Services\Dashboard\RoleService;

class AdminController extends Controller
{
    private $adminService, $roleService;

    public function __construct(
        AdminService $adminService,
        RoleService $roleService
    ) {
        $this->middleware('can:admins');
        $this->adminService = $adminService;
        $this->roleService = $roleService;
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $admins = $this->adminService->getAdmins();

        return view('dashboard.admins.index', compact('admins'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $roles = $this->roleService->getRoles();

        return view('dashboard.admins.create', compact('roles'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(AdminRequest $request)
    {
        $admin = $this->adminService->store($request);

        if (! $admin) {
            return redirect()->back()->with('error', __('dashboard.error_msg'));
        }

        return redirect()->route('dashboard.admins.index')->with('success', __('dashboard.success_msg'));
    }

    /**
     * Display the specified resource.
     */
    public function show(Admin $admin)
    {
        $admin = $this->adminService($admin);

        return view('dashboard.admins.show', compact('admin'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Admin $admin)
    {
        $roles = $this->roleService->getRoles();
        $admin = $this->adminService->getAdmin($admin);

        return view('dashboard.admins.edit', compact('admin', 'roles'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(AdminRequest $request, Admin $admin)
    {
        $updatedAdmin = $this->adminService->update($request, $admin);

        if (! $updatedAdmin) {
            return redirect()->back()->with('error', __('dashboard.error_msg'));
        }

        return redirect()->route('dashboard.admins.index')->with('success', __('dashboard.success_msg'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Admin $admin)
    {
        $deleted = $this->adminService->destroy($admin);

        if (! $deleted) {
            return redirect()->back()->with('error', __('dashboard.error_msg'));
        }

        return redirect()->route('dashboard.admins.index')->with('success', __('dashboard.success_msg'));
    }

    public function changeStatus(Admin $admin)
    {
        $updatedAdmin = $this->adminService->changeStatus($admin, !$admin->status);

        if (!$updatedAdmin) {
            return redirect()->back()->with('error', __('dashboard.error_msg'));
        }

        return redirect()->back()->with('success', __('dashboard.success_msg'));
    }
}
