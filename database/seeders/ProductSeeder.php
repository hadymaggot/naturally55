<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Database\Seeders\Support\ProductIllustration;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ProductSeeder extends Seeder
{
    private const OBSOLETE = ['Dodol Garut', 'Kacang Bawang', 'Kopi Robusta 250g'];

    private const COLORS = [
        'Makanan' => ['#f59e0b', '#ef4444'],
        'Minuman' => ['#06b6d4', '#3b82f6'],
        'Fashion' => ['#8b5cf6', '#ec4899'],
        'Kecantikan' => ['#f472b6', '#fb923c'],
        'Rumah Tangga' => ['#10b981', '#0d9488'],
    ];

    public function run(): void
    {
        $this->removeObsolete();

        $categories = Category::pluck('id_kategori', 'kategori');

        foreach ($this->data() as $kategori => $items) {
            foreach ($items as [$produk, $deskripsi, $harga, $status]) {
                $product = Product::updateOrCreate(
                    ['produk' => $produk, 'kategori_id' => $categories[$kategori]],
                    [
                        'deskripsi' => $deskripsi,
                        'harga' => $harga,
                        'status' => $status,
                        'tokopedia_url' => 'https://www.tokopedia.com/naturally55/'.Str::slug($produk),
                    ]
                );

                if (! $product->hasImage() || str_starts_with((string) $product->image, 'images/sample/')) {
                    $path = 'images/sample/'.Str::slug($produk).'.svg';
                    Storage::disk('public')->put($path, $this->svg($produk, $kategori, self::COLORS[$kategori]));
                    $product->update(['image' => $path]);
                }
            }
        }
    }

    private function removeObsolete(): void
    {
        Product::whereIn('produk', self::OBSOLETE)->get()->each(function (Product $product) {
            if ($product->image) {
                Storage::disk('public')->delete($product->image);
            }

            $product->delete();
        });
    }

    private function data(): array
    {
        return [
            'Makanan' => [
                ['Keripik Singkong', 'Keripik singkong iris tipis, digoreng renyah dengan bumbu original. Kemasan 200g, tanpa pengawet, cocok untuk teman santai.', 15, 'ada'],
                ['Kue Kering Nastar', 'Nastar lembut dengan isian selai nanas asli dan mentega pilihan. Satu toples isi 24 buah, ideal untuk hampers dan hari raya.', 85, 'hampir_habis'],
                ['Sambal Botol', 'Sambal terasi pedas gurih tahan hingga 3 bulan tanpa kulkas. Botol kaca 200ml, cocok untuk lauk, mi, maupun gorengan.', 25, 'ada'],
                ['Keripik Pisang', 'Keripik pisang kepok manis gurih dengan potongan tebal yang renyah. Kemasan 250g, dibuat dari pisang pilihan.', 18, 'ada'],
                ['Abon Sapi', 'Abon sapi gurih manis tanpa bahan pengawet dengan serat halus. Kemasan 100g, enak untuk nasi hangat dan isian roti.', 55, 'ada'],
            ],
            'Minuman' => [
                ['Kopi Arabika 250g', 'Biji kopi arabika sangrai medium dengan aroma floral dan rasa asam lembut. Tersedia dalam bentuk biji atau bubuk, kemasan 250g.', 75, 'ada'],
                ['Teh Melati', 'Teh hijau berpadu bunga melati kering yang wangi dan menenangkan. Kemasan 100g, nikmat diseduh panas maupun dingin.', 30, 'habis'],
                ['Jahe Instan', 'Minuman jahe instan hangat dari jahe merah asli. Isi 10 sachet, cocok untuk menghangatkan badan di cuaca dingin.', 22, 'ada'],
                ['Sirup Markisa', 'Sirup markisa asli dengan rasa asam manis yang segar. Botol 500ml, tinggal diencerkan dengan air dingin atau soda.', 38, 'ada'],
                ['Teh Hijau', 'Teh hijau daun pilihan dengan rasa segar dan sedikit sepat. Kemasan 100g, kaya antioksidan alami.', 28, 'hampir_habis'],
            ],
            'Fashion' => [
                ['Kaos Polos', 'Kaos katun combed 30s yang adem dan lembut di kulit. Potongan reguler, tersedia ukuran S sampai XXL dan banyak pilihan warna.', 65, 'ada'],
                ['Tote Bag Kanvas', 'Tas kanvas tebal serbaguna dengan tali panjang yang nyaman. Muat laptop 14 inci, cocok untuk kuliah, kerja, dan belanja.', 45, 'hampir_habis'],
                ['Topi Baseball', 'Topi baseball bahan katun dengan pengait belakang yang bisa diatur. Ringan, nyaman dipakai seharian di bawah terik.', 40, 'ada'],
                ['Kemeja Batik', 'Kemeja batik lengan pendek motif parang dengan bahan katun halus yang adem. Cocok untuk acara formal maupun harian.', 150, 'ada'],
                ['Dompet Kulit', 'Dompet lipat slim berbahan kulit sintetis yang awet. Memiliki 6 slot kartu dan 2 ruang uang kertas.', 75, 'habis'],
            ],
            'Kecantikan' => [
                ['Sabun Herbal', 'Sabun mandi batang berbahan lidah buaya dan minyak kelapa. Lembut untuk kulit sensitif dan menjaga kelembapan alami.', 18, 'ada'],
                ['Lulur Tradisional', 'Lulur badan dari rempah tradisional kunyit dan beras yang mengangkat sel kulit mati. Kemasan 200g, kulit terasa halus.', 35, 'ada'],
                ['Minyak Kelapa', 'Minyak kelapa murni cold-pressed 250ml. Dapat dipakai untuk perawatan rambut, kulit, maupun memasak sehari-hari.', 42, 'hampir_habis'],
                ['Lip Balm Madu', 'Pelembap bibir dengan ekstrak madu dan shea butter. Melindungi bibir kering dan pecah-pecah, dengan aroma manis yang lembut.', 20, 'ada'],
                ['Masker Rempah', 'Masker wajah bubuk dari kunyit, temulawak, dan bengkuang. Dicampur air atau madu, membuat wajah tampak cerah dan segar.', 28, 'ada'],
            ],
            'Rumah Tangga' => [
                ['Lilin Aromaterapi', 'Lilin soya dengan aroma lavender yang menenangkan. Nyala bersih hingga 30 jam, dalam wadah kaca yang bisa dipakai ulang.', 48, 'ada'],
                ['Keranjang Anyaman', 'Keranjang anyaman bambu buatan pengrajin lokal. Kuat, serbaguna untuk menyimpan pakaian, buah, atau mainan.', 65, 'ada'],
                ['Gelas Kayu', 'Gelas kayu jati set isi dua dengan finishing halus. Ramah lingkungan, nyaman digenggam, cocok untuk minuman dingin.', 55, 'habis'],
                ['Sapu Ijuk', 'Sapu ijuk gagang kayu dengan serat rapat yang menyapu bersih. Awet dan ramah lingkungan untuk lantai dalam maupun luar.', 25, 'ada'],
                ['Taplak Meja', 'Taplak meja katun motif tenun sederhana ukuran 120 x 120 cm. Mudah dicuci dan mempercantik meja makan.', 45, 'hampir_habis'],
            ],
        ];
    }

    private function svg(string $produk, string $kategori, array $warna): string
    {
        $inisial = htmlspecialchars(mb_strtoupper(mb_substr($produk, 0, 1)), ENT_XML1 | ENT_QUOTES, 'UTF-8');
        $nama = htmlspecialchars($produk, ENT_XML1 | ENT_QUOTES, 'UTF-8');
        [$dari, $ke] = $warna;

        $ilustrasi = ProductIllustration::for($produk, $warna);
        $isi = $ilustrasi
            ? '<g transform="translate(400 400) scale(1.5) translate(-150 -150)">'.$ilustrasi.'</g>'
            : '<text x="400" y="400" dy=".35em" font-family="Arial, Helvetica, sans-serif" font-size="260" font-weight="700" text-anchor="middle" fill="'.$ke.'">'.$inisial.'</text>';

        return <<<SVG
<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 800 800" role="img" aria-label="{$nama}">
  <defs>
    <linearGradient id="g" x1="0" y1="0" x2="1" y2="1">
      <stop offset="0" stop-color="{$dari}"/>
      <stop offset="1" stop-color="{$ke}"/>
    </linearGradient>
  </defs>
  <rect width="800" height="800" fill="url(#g)"/>
  <circle cx="660" cy="140" r="230" fill="#ffffff" fill-opacity="0.12"/>
  <circle cx="110" cy="700" r="190" fill="#ffffff" fill-opacity="0.10"/>
  <circle cx="400" cy="400" r="210" fill="#ffffff" fill-opacity="0.92"/>
  {$isi}
</svg>
SVG;
    }
}
