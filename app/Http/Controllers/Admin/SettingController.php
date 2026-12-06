<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SystemSetting;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    public function index()
    {
        $settings = SystemSetting::query()->orderBy('group')->orderBy('key')->get()->groupBy('group');

        return view('admin.settings.index', compact('settings'));
    }

    public function update(Request $request)
    {
        $pairs = $request->validate([
            'settings' => ['required', 'array'],
            'settings.*' => ['nullable', 'string'],
        ])['settings'];

        foreach ($pairs as $key => $value) {
            $group = str_contains((string) $key, 'mail_') ? 'mail' : 'general';
            SystemSetting::setValue((string) $key, $value, $group);
        }

        return back()->with('success', 'System settings saved.');
    }
}
