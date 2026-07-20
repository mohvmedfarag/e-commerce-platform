<?php

namespace App\Services\Dashboard;

use App\Repositories\Dashboard\SettingRepository;

class SettingService
{
    public function __construct(
        protected SettingRepository $settingRepository
    ) {}

    public function getSetting()
    {
        return $this->settingRepository->getSetting();
    }

    public function update(array $data)
    {
        return $this->settingRepository->update($data);
    }
}
