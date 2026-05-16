<?php

namespace App\Repositories\Dashboard;

use App\Models\Admin;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class AdminRepository
{
    /**
     * Create a new class instance.
     */
    public function __construct()
    {
        //
    }

    public function getAdmins()
    {
        $admins = Admin::select('id', 'name', 'email', 'role_id', 'created_at', 'status')->paginate(10);

        return $admins;
    }

    public function getAdmin(Admin $admin)
    {
        return $admin;
    }

    public function store($request)
    {
        $photoPath = null;

        if ($request->hasFile('profile_photo')) {
            $photoPath = $request->file('profile_photo')
                ->store('admins', 'public');
        }

        $admin = Admin::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => bcrypt($request->password),
            'role_id' => $request->role_id,
            'status' => $request->boolean('status'),
            'profile_photo' => $photoPath,
        ]);

        return $admin;
    }

    public function update($request, Admin $admin)
    {
        $admin = $this->getAdmin($admin);

        $data = [
            'name' => $request->name,
            'email' => $request->email,
            'role_id' => $request->role_id,
            'status' => $request->boolean('status'),
        ];

        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        if ($request->hasFile('profile_photo')) {

            if ($admin->profile_photo && Storage::disk('public')->exists($admin->profile_photo)) {
                Storage::disk('public')->delete($admin->profile_photo);
            }

            $data['profile_photo'] = $request->file('profile_photo')->store('admins', 'public');
        }

        $admin->update($data);

        return $admin;
    }

    public function destroy(Admin $admin)
    {
        if (
            $admin->profile_photo &&
            Storage::disk('public')->exists($admin->profile_photo)
        ) {
            Storage::disk('public')->delete($admin->profile_photo);
        }

        return $admin->delete();
    }

    public function changeStatus(Admin $admin, bool $status)
    {
        $admin->update([
            'status' => $status,
        ]);

        return $admin;
    }
}
