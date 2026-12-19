<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PlatformSetting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PlatformSettingController extends Controller
{
    private const DEFAULTS = [
        'platform_name' => 'SunuPharma',
        'support_email' => '',
        'support_phone' => '',
        'default_trial_days' => '14',
        'maintenance_mode' => '0',
    ];

    public function index(): View
    {
        $settings = array_merge(self::DEFAULTS, PlatformSetting::query()->pluck('value', 'key')->all());

        return view('admin.settings.index', compact('settings'));
    }

    public function update(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'platform_name' => ['required', 'string', 'max:100'],
            'support_email' => ['nullable', 'email', 'max:255'],
            'support_phone' => ['nullable', 'string', 'max:40'],
            'default_trial_days' => ['required', 'integer', 'min:0', 'max:365'],
            'maintenance_mode' => ['nullable', 'boolean'],
        ]);
        $data['maintenance_mode'] = $request->boolean('maintenance_mode') ? '1' : '0';

        foreach ($data as $key => $value) {
            PlatformSetting::updateOrCreate(['key' => $key], ['value' => (string) ($value ?? '')]);
            cache()->forget('platform_settings.' . $key);
        }

        return back()->with('success', 'Les paramètres ont été enregistrés.');
    }
}
