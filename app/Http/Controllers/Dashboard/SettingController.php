<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Http\Requests\SettingRequest;
use App\Services\Dashboard\SettingService;

class SettingController extends Controller
{
    public function __construct(
        protected SettingService $settingService
    ) {
        $this->middleware('can:settings');
    }

    public function edit()
    {
        $setting = $this->settingService->getSetting();

        return view('dashboard.settings.edit', compact('setting'));
    }

    public function update(SettingRequest $request)
    {
        try {

            $this->settingService->update(
                $request->validated()
            );

            return back()->with(
                'success',
                __('dashboard.success_msg')
            );

        } catch (\Exception $e) {

            return back()
                ->withInput()
                ->with(
                    'error',
                    __('dashboard.error_msg')
                );
        }
    }
}
