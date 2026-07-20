<?php

namespace App\Repositories\Dashboard;

use App\Models\Setting;
use Illuminate\Support\Facades\Storage;

class SettingRepository
{
    public function getSetting(): Setting
    {
        return Setting::firstOrFail();
    }

    public function update(array $data): Setting
    {
        $setting = $this->getSetting();

        if (isset($data['logo'])) {

            if ($setting->getRawOriginal('logo')) {

                Storage::disk('settings')
                    ->delete($setting->getRawOriginal('logo'));

            }

            $data['logo'] = Storage::disk('settings')
                ->put('', $data['logo']);

        }

        if (isset($data['favicon'])) {

            if ($setting->getRawOriginal('favicon')) {

                Storage::disk('settings')
                    ->delete($setting->getRawOriginal('favicon'));

            }

            $data['favicon'] = Storage::disk('settings')
                ->put('', $data['favicon']);

        }

        $setting->update($data);

        return $setting->fresh();
    }
}
