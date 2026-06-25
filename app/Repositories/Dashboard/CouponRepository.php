<?php

namespace App\Repositories\Dashboard;

use App\Models\Coupon;

class CouponRepository
{
    public function all(?string $keyword = null)
    {
        return Coupon::when($keyword, function ($query) use ($keyword) {
                $query->search($keyword);
            })
            ->latest()
            ->paginate(5);
    }

    public function create(array $data)
    {
        return Coupon::create($data);
    }

    public function update(Coupon $coupon, array $data)
    {
        $coupon->update($data);

        return $coupon;
    }

    public function delete(Coupon $coupon)
    {
        return $coupon->delete();
    }

    public function changeStatus(Coupon $coupon)
    {
        $coupon->update([
            'is_active' => ! $coupon->is_active
        ]);

        return $coupon->fresh();
    }
}
