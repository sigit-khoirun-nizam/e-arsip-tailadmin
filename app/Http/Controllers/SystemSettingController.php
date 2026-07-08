<?php

namespace App\Http\Controllers;

use App\Models\SystemSetting;
use Illuminate\Http\Request;

class SystemSettingController extends Controller
{
    public function index()
    {
        $settings = SystemSetting::pluck('value', 'key')->all();
        $users = \App\Models\User::orderBy('name')->get();
        return view('settings.index', compact('settings', 'users'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'company_name' => 'required|string|max:255',
            'letter_format' => 'required|string|max:255',
            'retention_default' => 'required|integer|min:0',
            'logo' => 'nullable|image|max:2048', // 2MB max
            'ketua_pengurus_id' => 'nullable|exists:users,id',
            'bendahara_pengurus_id' => 'nullable|exists:users,id',
            'sekretaris_pengurus_id' => 'nullable|exists:users,id',
        ]);

        foreach ($request->only([
            'company_name', 
            'letter_format', 
            'retention_default',
            'ketua_pengurus_id',
            'bendahara_pengurus_id',
            'sekretaris_pengurus_id'
        ]) as $key => $value) {
            SystemSetting::updateOrCreate(['key' => $key], ['value' => $value]);
        }

        if ($request->hasFile('logo')) {
            $logoPath = $request->file('logo')->store('settings', 'public');
            SystemSetting::updateOrCreate(['key' => 'logo'], ['value' => $logoPath]);
        }

        return redirect()->route('settings.index')->with('success', 'System settings updated successfully.');
    }
}
