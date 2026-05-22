<?php

namespace App\Repositories\Dashboard;

use App\Models\City;
use App\Models\Country;
use App\Models\Governorate;

class WorldRepository
{
    /*
    |--------------------------------------------------------------------------
    | Countries
    |--------------------------------------------------------------------------
    */

    public function getCountries($keyword = null)
    {
        $countries = Country::withCount([
            'governorates',
            'cities'
        ]);

        if ($keyword) {

            $countries->where(function ($query) use ($keyword) {

                $query->where('name->en', 'LIKE', "%{$keyword}%")
                    ->orWhere('name->ar', 'LIKE', "%{$keyword}%");

            });
        }

        return $countries->paginate(5);
    }

    public function getCountry($id)
    {
        return Country::find($id);
    }

    public function changeStatus(int $countryId)
    {
        $country = $this->getCountry($countryId);
        $country->update([
            'is_active' => ! $country->is_active,
        ]);

        return $country;
    }

    /*
    |--------------------------------------------------------------------------
    | Governorates
    |--------------------------------------------------------------------------
    */

    public function getGovernorates(int $countryId, ?string $keyword = null)
    {
        $governorates = Governorate::with(['country', 'shippingCost'])
            ->where('country_id', $countryId)
            ->withCount('cities');

        if ($keyword) {

            $governorates->where(function ($query) use ($keyword) {

                $query->where('name->en', 'LIKE', "%{$keyword}%")
                    ->orWhere('name->ar', 'LIKE', "%{$keyword}%");

            });
        }

        return $governorates
            ->latest()
            ->paginate(5)
            ->appends(request()->query());
    }

    public function getGovernorate($id)
    {
        return Governorate::with(['country', 'cities'])
            ->find($id);
    }

    public function changeGovernorateStatus(Governorate $governorate)
    {
        $governorate->update([
            'is_active' => ! $governorate->is_active,
        ]);

        return $governorate;
    }

    public function updateShippingCost(Governorate $governorate, $cost)
    {
        $governorate->shippingCost()->updateOrCreate(
            ['governorate_id' => $governorate->id],
            ['shipping_cost' => $cost]
        );

        return $governorate->fresh('shippingCost');
    }

    /*
    |--------------------------------------------------------------------------
    | Cities
    |--------------------------------------------------------------------------
    */

    public function getCities(int $govId){
        return City::where('governorate_id', $govId)
        ->latest()
        ->get();
    }
}
