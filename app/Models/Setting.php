<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    public const SHOP_KEYS = ['nama_toko', 'tagline', 'whatsapp', 'email', 'alamat', 'hari_buka', 'hari_tutup', 'jam_buka', 'jam_tutup', 'maps_embed', 'instagram', 'tokopedia', 'shopee', 'teks_footer'];

    public const DEFAULT_NAME = 'Naturally55';

    public const DAYS = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu'];

    protected $fillable = [
        'key',
        'value',
    ];

    public static function shop(): array
    {
        $stored = static::whereIn('key', self::SHOP_KEYS)->pluck('value', 'key');

        $shop = collect(self::SHOP_KEYS)
            ->mapWithKeys(fn ($key) => [$key => $stored[$key] ?? null])
            ->all();

        $shop['nama_toko'] = $shop['nama_toko'] ?: self::DEFAULT_NAME;

        $shop['jam_operasional'] = self::formatHours($shop);

        return $shop;
    }

    private static function formatHours(array $shop): ?string
    {
        foreach (['hari_buka', 'hari_tutup', 'jam_buka', 'jam_tutup'] as $key) {
            if (blank($shop[$key])) {
                return null;
            }
        }

        $first = array_search($shop['hari_buka'], self::DAYS, true);
        $last = array_search($shop['hari_tutup'], self::DAYS, true);

        $days = match (true) {
            $first === 0 && $last === 6 => 'Setiap hari',
            $first === $last => $shop['hari_buka'],
            default => $shop['hari_buka'].' - '.$shop['hari_tutup'],
        };

        return $days.', '.str_replace(':', '.', $shop['jam_buka']).' - '.str_replace(':', '.', $shop['jam_tutup']);
    }

    public static function value(string $key): ?string
    {
        return static::where('key', $key)->value('value');
    }

    public static function store(string $key, ?string $value): void
    {
        static::updateOrCreate(['key' => $key], ['value' => $value]);
    }

    public static function saveShop(array $data): void
    {
        foreach (self::SHOP_KEYS as $key) {
            static::updateOrCreate(['key' => $key], ['value' => $data[$key] ?? null]);
        }
    }
}
