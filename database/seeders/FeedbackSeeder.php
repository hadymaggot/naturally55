<?php

namespace Database\Seeders;

use App\Models\Feedback;
use Illuminate\Database\Seeder;

class FeedbackSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            ['Rina Wulandari', 'rina.w@example.com', 'Produknya bagus-bagus, semoga katalognya terus bertambah. Untuk foto produk mohon ditambah sudut lain.', 1],
            ['Budi Santoso', 'budi.s@example.com', 'Pengiriman cepat dan kemasan rapi. Tolong sediakan pilihan ukuran kaos yang lebih lengkap.', 2],
            ['Siti Nurhaliza', null, 'Website mudah dipakai. Mohon tambahkan filter harga di halaman daftar produk.', 2],
            ['Andi Pratama', 'andi.p@example.com', 'Admin ramah saat dihubungi lewat WhatsApp. Terima kasih banyak.', 3],
            ['Dewi Lestari', 'dewi.l@example.com', 'Sambal botolnya enak sekali, tapi stoknya sering habis. Bisa dibuat pre-order?', 4],
            ['Fajar Nugroho', null, 'Tampilan di HP sudah nyaman. Semoga ada metode pembayaran tambahan.', 5],
            ['Maya Anggraini', 'maya.a@example.com', 'Deskripsi produk sudah jelas. Akan lebih baik jika ada informasi komposisi lengkap.', 6],
            ['Rizky Ramadhan', 'rizky.r@example.com', 'Harga bersaing dibanding toko lain. Lanjutkan!', 7],
            ['Nina Kurnia', null, 'Mohon info kalau ada diskon atau promo bundling untuk hampers.', 9],
            ['Hendra Gunawan', 'hendra.g@example.com', 'Tombol Tokopedia sangat membantu karena saya bisa langsung checkout.', 11],
            ['Putri Maharani', 'putri.m@example.com', 'Halaman kontak perlu menampilkan alamat toko supaya bisa dikunjungi langsung.', 13],
            ['Yoga Permana', null, 'Ulasan pelanggan sangat membantu saya memilih produk. Terima kasih.', 15],
        ];

        foreach ($data as [$nama, $email, $pesan, $hariLalu]) {
            $waktu = now()->subDays($hariLalu)->subMinutes($hariLalu * 37);

            $sudahAda = Feedback::where('nama', $nama)->where('pesan', $pesan)->exists();

            if ($sudahAda) {
                continue;
            }

            Feedback::factory()->create([
                'nama' => $nama,
                'email' => $email,
                'pesan' => $pesan,
                'created_at' => $waktu,
                'updated_at' => $waktu,
            ]);
        }
    }
}
