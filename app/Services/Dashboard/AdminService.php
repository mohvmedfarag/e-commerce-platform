<?php

namespace App\Services\Dashboard;

use App\Models\Admin;
use App\Repositories\Dashboard\AdminRepository;
use Illuminate\Support\Facades\Cache;

class AdminService
{
    private $adminRepository;

    /**
     * Create a new class instance.
     */
    public function __construct(AdminRepository $adminRepository)
    {
        $this->adminRepository = $adminRepository;
    }

    public function getAdmins(){
        return $this->adminRepository->getAdmins();
    }

    public function getAdmin(Admin $admin){
        $admin = $this->adminRepository->getAdmin($admin);
        if(!$admin){
            abort(404);
        }

        return $admin;
    }

    public function store($request)
    {
        return $this->adminRepository->store($request);
    }

    public function update($request, Admin $admin)
    {
        $admin = $this->getAdmin($admin);

        if(!$admin){
            abort(404);
        }

        return $this->adminRepository->update($request, $admin);
    }

    public function destroy(Admin $admin){
        $admin = $this->getAdmin($admin);

        if(!$admin){
            abort(404);
        }

        Cache::forget('adminsCount');

        return $this->adminRepository->destroy($admin);
    }

    public function changeStatus(Admin $admin, $status){

        $admin = $this->getAdmin($admin);

        if(!$admin){
            abort(404);
        }

        $admin = $this->adminRepository->changeStatus($admin, $status);

        return $admin;
    }
}
