<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Http\Requests\BrandRequest;
use App\Models\Brand;
use App\Services\Dashboard\BrandService;

class BrandController extends Controller
{
    private $brandService;

    public function __construct(BrandService $brandService)
    {
        $this->middleware('can:brands');
        $this->brandService = $brandService;
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $keyword = request()->get('keyword');
        $brands = $this->brandService->brands($keyword);

        return view('dashboard.brands.index', compact('brands', 'keyword'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('dashboard.brands.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(BrandRequest $request)
    {
        try {

            $this->brandService->create($request->validated());

            return redirect()->route('dashboard.brands.index')->with('success', __('dashboard.success_msg'));

        } catch (\Exception $e) {

            return redirect()->back()->withInput()->with('error', __('dashboard.error_msg'));
        }
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Brand $brand)
    {
        return view('dashboard.brands.edit', compact('brand'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(BrandRequest $request, Brand $brand)
    {
        try {

            $data = $request->validated();

            $this->brandService->update($brand, $data);

            return redirect()->route('dashboard.brands.index')->with('success', __('dashboard.success_msg'));

        } catch (\Exception $e) {

            return redirect()->back()->withInput()->with('error', __('dashboard.error_msg'));
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Brand $brand)
    {
        try {
            $this->brandService->delete($brand);
            
            return redirect()->route('dashboard.brands.index')->with('success', __('dashboard.success_msg'));

        } catch (\Exception $e) {

            return redirect()->back()->with('error', __('dashboard.error_msg'));
        }
    }

    public function changeStatus(Brand $brand)
    {
        try {
            $this->brandService->changeStatus($brand);

            return response()->json([
                'status' => true,
                'message' => 'Brand updated successfully',
                'brand' => $brand,
            ]);

        } catch (\Exception $e) {

            return response()->json([
                'status' => false,
                'message' => 'failed to update brand status',
            ]);
        }
    }
}
