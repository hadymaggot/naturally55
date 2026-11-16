<?php

namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Database\Seeder;

class SettingSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            'nama_toko' => 'Naturally55',
            'tagline' => 'Pilihan Masa Kini',
            'whatsapp' => '6281234567890',
            'email' => 'halo@naturally55.test',
            'alamat' => 'Jl. Inpres No. 55, Larangan - Gaga, Kota Tangerang, Banten 15154',
            'hari_buka' => 'Senin',
            'hari_tutup' => 'Sabtu',
            'jam_buka' => '09:00',
            'jam_tutup' => '17:00',
            'instagram' => 'https://www.instagram.com/naturally55',
            'tokopedia' => 'https://www.tokopedia.com/naturally55',
            'shopee' => 'https://shopee.co.id/naturally55',
        ];

        foreach ($data as $key => $value) {
            $setting = Setting::firstOrCreate(['key' => $key], ['value' => $value]);

            if ($setting->value === null || $setting->value === '') {
                $setting->update(['value' => $value]);
            }
        }
    }
}
