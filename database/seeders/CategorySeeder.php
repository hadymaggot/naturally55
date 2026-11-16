<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            'Makanan' => 'Aneka makanan ringan dan berat',
            'Minuman' => 'Minuman segar dan sehat',
            'Fashion' => 'Pakaian dan aksesori',
            'Kecantikan' => 'Perawatan tubuh dan wajah alami',
            'Rumah Tangga' => 'Perlengkapan rumah sehari-hari',
        ];

        foreach ($data as $kategori => $deskripsi) {
            Category::updateOrCreate(['kategori' => $kategori], ['deskripsi' => $deskripsi]);
        }
    }
}
