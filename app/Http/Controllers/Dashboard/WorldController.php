<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Country;
use App\Models\Governorate;
use App\Services\Dashboard\WorldService;

class WorldController extends Controller
{
    protected $worldService;

    public function __construct(WorldService $worldService)
    {
        $this->middleware('can:shipping');
        $this->worldService = $worldService;
    }

    /*
    |--------------------------------------------------------------------------
    | Countries
    |--------------------------------------------------------------------------
    */

    public function countries()
    {
        $countries = $this->worldService->getCountries(request('keyword'));

        return view('dashboard.world.countries', compact('countries'));
    }

    public function changeStatus(int $country)
    {
        $country = $this->worldService->changeStatus($country);

        if (!$country) {
            return response()->json([
                'status' => false,
                'message' => __('dashboard.error_msg'),
            ]);
        }

        return response()->json([
            'status' => true,
            'message' => __('dashboard.success_msg'),
            'data' => $country,
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | Governorates
    |--------------------------------------------------------------------------
    */

    public function governorates(int $countryId)
    {
        $keyword = request('keyword');

        $governorates = $this->worldService
            ->getGovernorates($countryId, $keyword);

        return view('dashboard.world.governorates', compact('governorates'));
    }

    public function changeGovernorateStatus(Governorate $governorate)
    {
        $governorate = $this->worldService->changeGovernorateStatus($governorate);

        if (!$governorate) {
            return response()->json([
                'status' => false,
                'message' => __('dashboard.error_msg'),
            ]);
        }

        return response()->json([
            'status' => true,
            'message' => __('dashboard.success_msg'),
            'data' => $governorate,
        ]);
    }

    public function updateShippingCost(Governorate $governorate){
        $governorate = $this->worldService->updateShippingCost($governorate, request('shipping_cost'));
        if (!$governorate) {
            return response()->json([
                'status' => false,
                'message' => __('dashboard.error_msg'),
            ]);
        }

        return response()->json([
            'status' => true,
            'message' => __('dashboard.success_msg'),
            'data' => $governorate->shippingCost,
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | Cities
    |--------------------------------------------------------------------------
    */

    public function cities(int $govId)
    {
        $cities = $this->worldService->getCities($govId);
        return view('dashboard.world.cities', compact('cities'));
    }
}
