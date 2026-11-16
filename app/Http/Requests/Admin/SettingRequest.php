<?php

namespace App\Http\Requests\Admin;

use App\Models\Setting;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class SettingRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'nama_toko' => 'required|string|max:60',
            'tagline' => 'nullable|string|max:100',
            'whatsapp' => ['nullable', 'regex:/^\+?[0-9\s\-()]{8,20}$/'],
            'email' => 'nullable|email|max:150',
            'alamat' => 'nullable|string|max:255',
            'hari_buka' => ['nullable', 'required_with:hari_tutup,jam_buka,jam_tutup', Rule::in(Setting::DAYS)],
            'hari_tutup' => ['nullable', 'required_with:hari_buka,jam_buka,jam_tutup', Rule::in(Setting::DAYS)],
            'jam_buka' => 'nullable|required_with:hari_buka,hari_tutup,jam_tutup|date_format:H:i',
            'jam_tutup' => 'nullable|required_with:hari_buka,hari_tutup,jam_buka|date_format:H:i|after:jam_buka',
            'maps_embed' => 'nullable|string|max:2000',
            'instagram' => 'nullable|url:http,https|max:255',
            'tokopedia' => 'nullable|url:http,https|max:255',
            'shopee' => 'nullable|url:http,https|max:255',
            'teks_footer' => 'nullable|string|max:200',
            'logo' => 'nullable|image|mimes:png,jpg,jpeg,webp|max:2048|dimensions:min_width=64,min_height=64,max_width=4000,max_height=4000',
            'hapus_logo' => 'nullable|boolean',
        ];
    }

    public function messages(): array
    {
        return [
            'hari_buka.required_with' => 'Pilih hari buka.',
            'hari_tutup.required_with' => 'Pilih hari tutup.',
            'jam_buka.required_with' => 'Isi jam buka.',
            'jam_tutup.required_with' => 'Isi jam tutup.',
            'jam_tutup.after' => 'Jam tutup harus setelah jam buka.',
            'nama_toko.required' => 'Nama toko wajib diisi.',
            'instagram.url' => 'Link Instagram harus diawali https://.',
            'tokopedia.url' => 'Link Tokopedia harus diawali https://.',
            'shopee.url' => 'Link Shopee harus diawali https://.',
            'logo.image' => 'Logo harus berupa gambar PNG, JPG, atau WEBP.',
            'logo.mimes' => 'Logo harus berformat PNG, JPG, atau WEBP.',
            'logo.max' => 'Ukuran logo maksimal 2 MB.',
            'logo.dimensions' => 'Ukuran logo minimal 64x64 piksel dan maksimal 4000x4000 piksel.',
            'whatsapp.regex' => 'Nomor WhatsApp hanya boleh berisi angka, spasi, tanda hubung, dan awalan +.',
        ];
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator) {
            $value = $this->input('maps_embed');

            if (filled($value) && $this->embedUrl($value) === null) {
                $validator->errors()->add('maps_embed', 'Tempel kode sematan dari Google Maps: Bagikan, Sematkan peta, lalu Salin HTML.');
            }
        });
    }

    public function normalized(): array
    {
        $data = $this->validated();

        if (! empty($data['whatsapp'])) {
            $digits = preg_replace('/\D+/', '', $data['whatsapp']);
            $data['whatsapp'] = str_starts_with($digits, '0') ? '62'.substr($digits, 1) : $digits;
        }

        $data['maps_embed'] = filled($data['maps_embed'] ?? null) ? $this->embedUrl($data['maps_embed']) : null;

        return $data;
    }

    private function embedUrl(string $value): ?string
    {
        if (preg_match('/src\s*=\s*["\']([^"\']+)["\']/i', $value, $match)) {
            $value = $match[1];
        }

        $value = html_entity_decode(trim($value));

        $allowed = '#^https://(www\.google\.com/maps/embed|www\.google\.com/maps\?|maps\.google\.com/maps\?)[^\s"\'<>]*$#';

        return preg_match($allowed, $value) ? $value : null;
    }
}
