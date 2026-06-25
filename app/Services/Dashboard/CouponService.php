<?php

namespace App\Services\Dashboard;

use App\Models\Coupon;
use App\Repositories\Dashboard\CouponRepository;

class CouponService
{
    public function __construct(
        protected CouponRepository $couponRepository
    ) {}

    public function coupons(?string $keyword = null)
    {
        return $this->couponRepository->all($keyword);
    }

    public function create(array $data)
    {
        return $this->couponRepository->create($data);
    }

    public function update(Coupon $coupon, array $data)
    {
        return $this->couponRepository->update($coupon, $data);
    }

    public function delete(Coupon $coupon)
    {
        return $this->couponRepository->delete($coupon);
    }

    public function changeStatus(Coupon $coupon)
    {
        return $this->couponRepository->changeStatus($coupon);
    }
}
