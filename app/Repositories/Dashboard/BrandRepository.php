<?php

namespace App\Repositories\Dashboard;

use App\Models\Brand;
use Illuminate\Support\Facades\Storage;

class BrandRepository
{
    public function brands(?string $keyword = null)
    {
        $query = Brand::query();

        if ($keyword) {
            $query->where('name', 'like', "%{$keyword}%");
        }

        return $query->paginate(10);
    }

    public function getBrand(Brand $brand)
    {
        return $brand;
    }

    public function create(array $data)
    {
        if(isset($data['logo'])) {
            $data['logo'] = $data['logo']->store('brands', 'public');
        }

        return Brand::create($data);
    }

    public function update(Brand $brand, array $data)
    {
        if (isset($data['logo'])) {

            // delete old logo
            if ($brand->logo && Storage::disk('public')->exists($brand->logo)) {
                Storage::disk('public')->delete($brand->logo);
            }

            // upload new logo
            $data['logo'] = $data['logo']->store('brands', 'public');
        }

        $brand->update($data);

        return $brand;
    }

    public function delete(Brand $brand)
    {
        if ($brand->logo && Storage::disk('public')->exists($brand->logo)) {
            Storage::disk('public')->delete($brand->logo);
        }

        return $brand->delete();
    }

    public function changeStatus($id)
    {
        $brand = $this->getBrand($id);
        $brand->status = ! $brand->status;
        $brand->save();

        return $brand;
    }
}
