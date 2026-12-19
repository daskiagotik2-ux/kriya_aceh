<?php

namespace Database\Seeders;

use App\Models\SellerProfile;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(['email' => 'admin@kriyaaceh.test'], [
            'name' => 'Admin Kriya Aceh',
            'password' => Hash::make('Password123!'),
            'role' => 'admin',
            'phone' => '081234567890',
            'address' => 'Banda Aceh',
        ]);

        $sellers = [
            [
                'name' => 'Cut Aisyah',
                'email' => 'penjual1@kriyaaceh.test',
                'shop' => 'Rumoh Rencong',
                'city' => 'Banda Aceh',
                'wa' => '6281234567890',
                'description' => 'Contoh profil UMKM fiktif untuk demo. Mengolah anyaman dan ukiran kecil dengan sentuhan motif Aceh.',
                'story' => 'Rumoh Rencong adalah profil contoh yang dibuat untuk demo Kriya Aceh. Cut Aisyah tumbuh melihat keluarganya menganyam pandan di waktu senggang. Kini ia membuat tas dan hiasan kecil dengan motif yang terinspirasi dari rumah-rumah Aceh. Setiap produk pada profil ini adalah data contoh, bukan penawaran toko sungguhan.',
            ],
            [
                'name' => 'Teuku Rahmat',
                'email' => 'penjual2@kriyaaceh.test',
                'shop' => 'Pinto Craft',
                'city' => 'Pidie',
                'wa' => '6281234567891',
                'description' => 'Contoh profil UMKM fiktif untuk demo. Menampilkan tenun, songket, dan kerajinan bermotif Pinto Aceh.',
                'story' => 'Pinto Craft adalah profil contoh yang dibuat untuk demo Kriya Aceh. Teuku Rahmat tertarik pada bentuk geometris yang sering dijumpai pada ornamen pintu Aceh. Ia bekerja bersama perajin lokal untuk membuat kain dan cendera mata terinspirasi motif tersebut. Semua cerita dan produk di toko ini merupakan data contoh.',
            ],
            [
                'name' => 'Siti Rahma',
                'email' => 'penjual3@kriyaaceh.test',
                'shop' => 'Kerawang Gayo',
                'city' => 'Takengon',
                'wa' => '6281234567892',
                'description' => 'Contoh profil UMKM fiktif untuk demo. Mengangkat kerawang Gayo melalui bordir dan aksesori kain.',
                'story' => 'Kerawang Gayo adalah profil contoh yang dibuat untuk demo Kriya Aceh. Siti Rahma terinspirasi oleh pola kerawang yang dikenal di dataran tinggi Gayo. Ia merancang kain dan dompet dengan bordir yang dikerjakan perlahan agar garis motif tetap rapi. Seluruh profil dan produk di toko ini adalah data contoh.',
            ],
        ];

        foreach ($sellers as $sellerData) {
            $user = User::updateOrCreate(['email' => $sellerData['email']], [
                'name' => $sellerData['name'],
                'password' => Hash::make('Password123!'),
                'role' => 'seller',
                'phone' => $sellerData['wa'],
                'address' => $sellerData['city'],
            ]);

            SellerProfile::updateOrCreate(['user_id' => $user->id], [
                'shop_name' => $sellerData['shop'],
                'slug' => Str::slug($sellerData['shop']),
                'description' => $sellerData['description'],
                'story' => $sellerData['story'],
                'city' => $sellerData['city'],
                'whatsapp' => $sellerData['wa'],
                'status' => 'approved',
                'is_demo' => true,
            ]);
        }

        foreach ([
            ['name' => 'Nadia Pembeli', 'email' => 'pembeli1@kriyaaceh.test'],
            ['name' => 'Rizky Pembeli', 'email' => 'pembeli2@kriyaaceh.test'],
        ] as $buyer) {
            User::updateOrCreate(['email' => $buyer['email']], [
                'name' => $buyer['name'],
                'password' => Hash::make('Password123!'),
                'role' => 'buyer',
                'phone' => '081234560000',
                'address' => 'Banda Aceh',
            ]);
        }
    }
}
