<?php

namespace App\Services\Dashboard;

use App\Models\Governorate;
use App\Repositories\Dashboard\WorldRepository;

class WorldService
{
    protected $worldRepository;

    public function __construct(WorldRepository $worldRepository)
    {
        $this->worldRepository = $worldRepository;
    }

    /*
    |--------------------------------------------------------------------------
    | Countries
    |--------------------------------------------------------------------------
    */

    public function getCountries($keyword = null)
    {
        return $this->worldRepository->getCountries($keyword);
    }

    public function getCountry($id)
    {
        $country = $this->worldRepository->getCountry($id);

        if (! $country) {
            abort(404);
        }

        return $country;
    }

    public function changeStatus(int $country)
    {
        // $country = $this->getCountry($id);

        return $this->worldRepository->changeStatus($country);
    }

    /*
    |--------------------------------------------------------------------------
    | Governorates
    |--------------------------------------------------------------------------
    */

    public function getGovernorates(int $countryId, ?string $keyword = null)
    {
        return $this->worldRepository
            ->getGovernorates($countryId, $keyword);
    }

    public function getGovernorate($id)
    {
        $governorate = $this->worldRepository->getGovernorate($id);

        if (! $governorate) {
            abort(404);
        }

        return $governorate;
    }

    public function changeGovernorateStatus(Governorate $governorate)
    {
        return $this->worldRepository
            ->changeGovernorateStatus($governorate);
    }

    public function updateShippingCost(Governorate $governorate, $cost)
    {
        return $this->worldRepository
            ->updateShippingCost($governorate, $cost);
    }

    /*
    |--------------------------------------------------------------------------
    | Cities
    |--------------------------------------------------------------------------
    */

    public function getCities(int $govId)
    {
        return $this->worldRepository->getCities($govId);
    }
}
