<?php

namespace App\Repositories\Dashboard;

use App\Models\Role;

class RoleRepository
{
    public function createRole($request){
        $role = Role::create(
            [
                'role' => [
                    'en' => $request->role['en'],
                    'ar' => $request->role['ar'],
                ],
                'permission' => json_encode($request->permissions),

            ]
        );
        return $role;
    }

    public function getRoles(){
        $roles = Role::select('id' ,'role', 'permission')->get();
        return $roles;
    }

    public function getRole($id){
        $role = Role::find($id);
        return $role;
    }

    public function updateRole($request,$role){
        
        $role = $role->update([
            'role' => $request->role,
            'permission' => json_encode($request->permission),
        ]);

        return $role;
    }
}
