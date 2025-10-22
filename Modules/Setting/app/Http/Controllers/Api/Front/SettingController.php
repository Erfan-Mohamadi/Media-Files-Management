<?php

namespace Modules\Setting\Http\Controllers\Api\Front;

use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Cache;
use Modules\Setting\Models\Setting;

class SettingController extends Controller
{
    public function index()
    {
        $settings = Cache::rememberForever('api_settings', function () {
            return Setting::query()->orderBy('group')->get(['id', 'name', 'value', 'group', 'type'])
                ->groupBy('group');
        });

        return response()->success('Get all settings', compact('settings'));
    }
}
