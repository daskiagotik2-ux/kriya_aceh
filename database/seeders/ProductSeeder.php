<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Models\ProductImage;
use App\Models\SellerProfile;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $products = [
            [
                'Tas Anyaman Pandan Pidie', 'Anyaman',
                'Daun pandan kering dianyam rapat dengan tangan, lalu dirapikan agar nyaman dibawa. Pola silang sederhana memberi kesan alami; cocok untuk belanja ringan atau menemani aktivitas harian.',
                'Pandan alami', '30 x 25 x 10 cm', 185000, 12, 450,
            ],
            [
                'Tikar Anyaman Motif Aceh', 'Anyaman',
                'Tikar ini dibuat dari daun pandan pilihan yang dibersihkan, dijemur, lalu dianyam satu per satu. Motif geometrisnya terinspirasi ragam hias Aceh dan pas digunakan untuk duduk bersama di rumah.',
                'Pandan kering', '200 x 120 cm', 325000, 8, 1600,
            ],
            [
                'Songket Aceh Motif Pintu Aceh', 'Tenun-Songket',
                'Benang katun ditenun perlahan dengan aksen benang keemasan pada bagian motif. Ragam hias pintu mengingatkan pada keramahan rumah Aceh; kain ini dapat dikenakan pada acara keluarga atau disimpan sebagai koleksi.',
                'Katun dan benang metalik', '200 x 75 cm', 1250000, 4, 700,
            ],
            [
                'Selendang Tenun Pidie', 'Tenun-Songket',
                'Selendang ditenun dengan alat tradisional menggunakan benang katun yang terasa ringan. Susunan garis dan warna mengambil inspirasi dari alam Pidie, nyaman dipakai sebagai pelengkap busana.',
                'Benang katun', '180 x 55 cm', 680000, 7, 350,
            ],
            [
                'Kain Bordir Kerawang Gayo', 'Bordir',
                'Kain katun ini dihias bordir kerawang dengan garis yang dijahit teliti oleh tangan. Pola berulangnya membawa ciri visual Gayo dan dapat digunakan sebagai selendang atau bahan busana.',
                'Kain katun dan benang bordir', '200 x 60 cm', 420000, 6, 300,
            ],
            [
                'Dompet Bordir Motif Gayo', 'Bordir',
                'Kain kanvas dipotong dan dijahit menjadi dompet ringkas, lalu diberi bordir motif Gayo. Ruang penyimpanannya pas untuk kartu dan uang kecil saat bepergian.',
                'Kanvas dan benang bordir', '20 x 12 cm', 145000, 15, 180,
            ],
            [
                'Hiasan Ukir Motif Pinto Aceh', 'Ukiran-Kayu',
                'Kayu mahoni dipahat dan diamplas hingga permukaannya halus, lalu diberi lapisan pelindung. Motif geometris terinspirasi Pinto Aceh, cocok digantung sebagai aksen ruang tamu.',
                'Kayu mahoni', '35 x 25 x 2 cm', 510000, 5, 900,
            ],
            [
                'Nampan Ukir Kayu Jeumpa', 'Ukiran-Kayu',
                'Nampan dibuat dari kayu pilihan yang dipotong, dipahat, dan dirapikan oleh pengrajin. Detail bunga jeumpa memberi sentuhan lokal; dapat dipakai menyajikan kudapan atau menjadi pajangan.',
                'Kayu trembesi', '35 x 24 x 4 cm', 285000, 9, 650,
            ],
            [
                'Miniatur Rencong Kuningan', 'Rencong & Logam',
                'Miniatur ini dibentuk dari kuningan dan dipoles agar detailnya terlihat rapi. Bentuknya merujuk pada rencong sebagai simbol sejarah Aceh, untuk pajangan koleksi dan bukan untuk digunakan sebagai senjata.',
                'Kuningan', '18 x 4 x 1 cm', 350000, 6, 280,
            ],
            [
                'Bros Logam Motif Pinto Aceh', 'Rencong & Logam',
                'Logam dibentuk dan dipoles dengan detail geometris yang terinspirasi ornamen Pinto Aceh. Bros ringan ini dapat menjadi aksen pada kerudung, kain, atau tas.',
                'Kuningan berlapis', '5 x 4 cm', 125000, 14, 45,
            ],
            [
                'Gerabah Vas Tanah Liat Aceh', 'Gerabah',
                'Tanah liat dibentuk dengan tangan, dikeringkan, lalu dibakar hingga kokoh. Permukaan bertekstur alami memberi karakter hangat untuk bunga kering atau dekorasi meja.',
                'Tanah liat', '18 x 12 cm', 160000, 10, 850,
            ],
            [
                'Pot Gerabah Ukir Sederhana', 'Gerabah',
                'Pot dibuat dari tanah liat lokal dan dibakar dalam tungku, kemudian diberi guratan hias secara manual. Bentuknya cocok untuk tanaman kecil atau sebagai wadah dekoratif.',
                'Tanah liat bakar', '16 x 16 cm', 135000, 11, 900,
            ],
            [
                'Kalung Aksesoris Motif Pinto', 'Aksesoris',
                'Liontin kayu dibentuk dan dihaluskan, lalu dilukis dengan pola geometris terinspirasi Pinto Aceh. Tali yang dapat disesuaikan membuatnya mudah dipadukan dengan busana sehari-hari.',
                'Kayu dan tali katun', 'Liontin 5 x 3 cm', 95000, 18, 60,
            ],
            [
                'Gelang Manik Warna Gayo', 'Aksesoris',
                'Manik-manik kaca dirangkai satu per satu dengan kombinasi warna yang mengingatkan pada lanskap dataran tinggi Gayo. Gelang ini ringan dan dapat dipakai sendiri atau bersama aksesori lain.',
                'Manik kaca dan benang elastis', 'Lingkar 17–20 cm', 75000, 20, 35,
            ],
            [
                'Kupiah Meukeutop Mini', 'Souvenir',
                'Kupiah mini ini dibuat dari kain berwarna yang disusun dan dijahit rapi mengikuti bentuk kupiah meukeutop. Ukurannya pas untuk pajangan meja atau buah tangan, bukan untuk dikenakan.',
                'Kain katun dan benang', '8 x 7 cm', 85000, 16, 70,
            ],
            [
                'Gantungan Kunci Motif Aceh', 'Souvenir',
                'Potongan kayu dibentuk, diamplas, lalu diberi ilustrasi motif Aceh dengan lapisan pelindung. Ringan untuk dibawa dan cocok sebagai kenang-kenangan kecil dari Aceh.',
                'Kayu dan ring logam', '6 x 3 cm', 45000, 30, 25,
            ],
        ];

        $sellers = SellerProfile::orderBy('id')->get();
        $englishTranslations = [
            'Tas Anyaman Pandan Pidie' => [
                'Pidie Pandan Woven Bag',
                'Dried pandan leaves are handwoven and carefully finished for comfortable everyday use. Its simple crisscross pattern adds a natural touch, whether for light shopping or daily outings.',
            ],
            'Tikar Anyaman Motif Aceh' => [
                'Aceh Pattern Woven Mat',
                'Made from selected pandan leaves that are cleaned, dried, and woven by hand. Its geometric pattern is inspired by Acehnese ornament and is ideal for gathering at home.',
            ],
            'Songket Aceh Motif Pintu Aceh' => [
                'Aceh Songket with Pintu Aceh Motif',
                'Cotton yarn is woven slowly and accented with golden threads. The Pintu Aceh motif recalls the welcoming character of Acehnese homes. Wear it for family occasions or keep it as a collection piece.',
            ],
            'Selendang Tenun Pidie' => [
                'Pidie Woven Scarf',
                'Woven on a traditional loom from lightweight cotton yarn. Its lines and colors are inspired by the natural landscape of Pidie, making it a comfortable finishing touch for an outfit.',
            ],
            'Kain Bordir Kerawang Gayo' => [
                'Gayo Kerawang Embroidered Cloth',
                'This cotton cloth is carefully hand-embroidered with Kerawang patterns. Its repeating design reflects Gayo visual heritage and can be worn as a scarf or used as garment fabric.',
            ],
            'Dompet Bordir Motif Gayo' => [
                'Gayo Motif Embroidered Wallet',
                'Canvas is cut and sewn into a compact wallet, then finished with Gayo-inspired embroidery. It has room for cards and small cash while you are on the go.',
            ],
            'Hiasan Ukir Motif Pinto Aceh' => [
                'Pinto Aceh Carved Wood Wall Decor',
                'Mahogany is carved, sanded smooth, and protected with a finish. Its geometric design is inspired by Pinto Aceh and makes a distinctive accent for a living room.',
            ],
            'Nampan Ukir Kayu Jeumpa' => [
                'Jeumpa Carved Wooden Tray',
                'Crafted from selected wood, then cut, carved, and finished by hand. Jeumpa flower details add a local touch. Use it to serve snacks or display it as decor.',
            ],
            'Miniatur Rencong Kuningan' => [
                'Brass Rencong Miniature',
                'This brass miniature is shaped and polished to bring out its fine details. It references the rencong as a symbol of Acehnese history and is intended for display, not as a weapon.',
            ],
            'Bros Logam Motif Pinto Aceh' => [
                'Pinto Aceh Metal Brooch',
                'Formed and polished metal with geometric details inspired by Pinto Aceh ornament. This lightweight brooch adds an accent to a headscarf, fabric, or bag.',
            ],
            'Gerabah Vas Tanah Liat Aceh' => [
                'Aceh Clay Pottery Vase',
                'Clay is shaped by hand, dried, and fired until sturdy. Its naturally textured surface adds warmth to dried flowers or a tabletop display.',
            ],
            'Pot Gerabah Ukir Sederhana' => [
                'Simple Carved Pottery Planter',
                'Made from local clay and kiln-fired, then decorated with hand-drawn grooves. Its shape suits small plants or can be used as a decorative vessel.',
            ],
            'Kalung Aksesoris Motif Pinto' => [
                'Pinto Motif Pendant Necklace',
                'A wooden pendant is shaped and smoothed, then painted with geometric patterns inspired by Pinto Aceh. The adjustable cord makes it easy to pair with everyday clothing.',
            ],
            'Gelang Manik Warna Gayo' => [
                'Gayo Color Beaded Bracelet',
                'Glass beads are strung one by one in colors reminiscent of the Gayo highlands. Lightweight and easy to wear alone or layered with other accessories.',
            ],
            'Kupiah Meukeutop Mini' => [
                'Mini Meukeutop Cap Keepsake',
                'Colorful fabric is carefully assembled and sewn into a miniature meukeutop cap. It is sized for a desk display or souvenir, not for wearing.',
            ],
            'Gantungan Kunci Motif Aceh' => [
                'Aceh Motif Wooden Keychain',
                'A piece of wood is shaped, sanded, and decorated with an Aceh-inspired motif under a protective finish. A lightweight keepsake from Aceh.',
            ],
        ];

        foreach ($products as $index => [$name, $categoryName, $description, $material, $dimension, $price, $stock, $weight]) {
            $category = Category::where('slug', Str::slug($categoryName))->firstOrFail();
            $seller = $sellers[$index % $sellers->count()];
            $product = Product::updateOrCreate(['slug' => Str::slug($name)], [
                'seller_profile_id' => $seller->id,
                'category_id' => $category->id,
                'name' => $name,
                'name_translations' => ['id' => $name, 'en' => $englishTranslations[$name][0]],
                'description' => $description,
                'description_translations' => ['id' => $description, 'en' => $englishTranslations[$name][1]],
                'material' => $material,
                'dimension' => $dimension,
                'price' => $price,
                'stock' => $stock,
                'weight' => $weight,
                'is_active' => true,
                'is_demo' => true,
            ]);

            if (! $product->images()->exists()) {
                ProductImage::create([
                    'product_id' => $product->id,
                    'path' => 'https://images.unsplash.com/photo-1490312278390-ab64016e0aa9?auto=format&fit=crop&w=900&q=80',
                    'is_primary' => true,
                ]);
            }
        }
    }
}
