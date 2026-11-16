<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\SettingRequest;
use App\Models\Setting;
use App\Support\Branding;

class SettingController extends Controller
{
    public function edit()
    {
        $shop = Setting::shop();

        $branding = Branding::urls();

        return view('admin.settings.edit', compact('shop', 'branding'));
    }

    public function update(SettingRequest $request)
    {
        Setting::saveShop($request->normalized());

        if ($request->boolean('hapus_logo')) {
            Branding::clear();
        } elseif ($request->hasFile('logo')) {
            Branding::save($request->file('logo'));
        }

        return redirect()->route('admin.settings.edit')
            ->with('success', 'Pengaturan toko berhasil disimpan.');
    }
}
