<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Http\Requests\CouponRequest;
use App\Models\Coupon;
use App\Services\Dashboard\CouponService;

class CouponController extends Controller
{
    public function __construct(
        private CouponService $couponService,
    ) {
        $this->middleware('can:categories');
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $keyword = request('keyword');

        $coupons = $this->couponService->coupons($keyword);

        return view('dashboard.coupons.index', compact('coupons', 'keyword'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(CouponRequest $request)
    {
        try {

            $coupon = $this->couponService->create(
                $request->validated()
            );

            return response()->json([
                'status' => true,
                'message' => __('dashboard.success_msg'),
                'coupon' => $coupon,
            ], 201);

        } catch (\Exception $e) {

            return response()->json([
                'status' => false,
                'message' => __('dashboard.error_msg'),
            ], 404);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Coupon $coupon)
    {
        return view(
            'dashboard.coupons.edit',
            compact('coupon')
        );
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(
        CouponRequest $request,
        Coupon $coupon
    ) {
        try {

            $this->couponService->update(
                $coupon,
                $request->validated()
            );

            return back()
                ->with('success', __('dashboard.success_msg'));

        } catch (\Exception $e) {

            return back()
                ->withInput()
                ->with('error', __('dashboard.error_msg'));
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Coupon $coupon)
    {
        $this->couponService->delete($coupon);

        return response()->json([
            'status' => true,
            'message' => __('dashboard.success_msg'),
        ], 204);
    }

    public function changeStatus(Coupon $coupon)
    {
        $coupon = $this->couponService
            ->changeStatus($coupon);

        return response()->json([
            'status' => true,
            'message' => __('dashboard.success_msg'),
            'data' => [
                'id' => $coupon->id,
                'status_text' => $coupon->is_active
                    ? __('dashboard.active')
                    : __('dashboard.inactive'),
            ],
        ]);
    }
}
