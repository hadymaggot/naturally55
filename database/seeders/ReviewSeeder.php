<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\Review;
use Illuminate\Database\Seeder;

class ReviewSeeder extends Seeder
{
    private const NAMA = [
        'Rina', 'Budi', 'Siti', 'Andi', 'Dewi', 'Fajar', 'Maya', 'Rizky', 'Nina', 'Hendra',
        'Putri', 'Yoga', 'Lia', 'Agus', 'Tari', 'Bayu', 'Wulan', 'Dimas', 'Citra', 'Eko',
    ];

    private const KOMENTAR = [
        5 => [
            'Kualitasnya sangat bagus, sesuai deskripsi dan pengiriman cepat. Pasti beli lagi.',
            'Luar biasa! Lebih bagus dari yang saya bayangkan. Sangat direkomendasikan.',
            'Packing rapi dan produk persis seperti di foto. Puas sekali.',
        ],
        4 => [
            'Produknya bagus dan harganya sepadan. Hanya pengirimannya agak lama.',
            'Sesuai harapan, rasa dan kualitasnya baik. Semoga stoknya selalu ada.',
            'Bagus, cuma kemasannya bisa dibuat lebih tebal lagi supaya aman.',
        ],
        3 => [
            'Lumayan, tapi menurut saya masih bisa ditingkatkan lagi.',
            'Standar saja, sesuai dengan harganya. Belum ada yang istimewa.',
        ],
        2 => [
            'Kurang sesuai ekspektasi, ukuran dan tampilannya sedikit berbeda dari foto.',
        ],
    ];

    private const POLA_RATING = [5, 4, 5, 5, 4, 3, 5, 4, 5, 2, 4, 5];

    public function run(): void
    {
        $indeks = 0;

        foreach (Product::orderBy('id')->get() as $urutan => $produk) {
            $jumlah = 1 + ($urutan % 3);

            for ($i = 0; $i < $jumlah; $i++) {
                $rating = self::POLA_RATING[$indeks % count(self::POLA_RATING)];
                $daftar = self::KOMENTAR[$rating];
                $nama = self::NAMA[$indeks % count(self::NAMA)];
                $komentar = $daftar[$indeks % count($daftar)];
                $indeks++;

                if (Review::where('product_id', $produk->id)->where('nama', $nama)->where('komentar', $komentar)->exists()) {
                    continue;
                }

                $waktu = now()->subDays(($indeks * 2) % 28)->subHours($indeks % 11);

                Review::factory()->create([
                    'product_id' => $produk->id,
                    'nama' => $nama,
                    'rating' => $rating,
                    'komentar' => $komentar,
                    'created_at' => $waktu,
                    'updated_at' => $waktu,
                ]);
            }
        }
    }
}
