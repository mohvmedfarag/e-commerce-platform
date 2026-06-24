<?php

namespace App\Services\Dashboard;

use App\Repositories\Dashboard\BrandRepository;
use Illuminate\Support\Facades\Cache;

class BrandService
{
    private $brandRepository;
    /**
     * Create a new class instance.
     */
    public function __construct(BrandRepository $brandRepository)
    {
        $this->brandRepository = $brandRepository;
    }

    public function brands($keyword = null)
    {
        return $this->brandRepository->brands($keyword);
    }

    public function getBrand($id)
    {
        return $this->brandRepository->getBrand($id);
    }

    public function create(array $data)
    {
        return $this->brandRepository->create($data);
    }

    public function update($id, array $data)
    {
        return $this->brandRepository->update($id, $data);
    }

    public function delete($id)
    {
        $brand = $this->brandRepository->delete($id);
        Cache::forget('brandsCount');
        return $brand;
    }

    public function changeStatus($id)
    {
        return $this->brandRepository->changeStatus($id);
    }
}
