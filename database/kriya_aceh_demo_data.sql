-- Demo data from the project's DatabaseSeeder.
-- Import into an empty Kriya Aceh schema. All demo accounts use Password123!.

SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

INSERT INTO `users` (`id`, `name`, `email`, `password`, `remember_token`, `created_at`, `updated_at`, `phone`, `address`, `role`) VALUES
(1, 'Admin Kriya Aceh', 'admin@kriyaaceh.test', '$2y$12$2xR..f43WJq2kp8ndj/mDOG1ycfHeFI9XGgigvDz2/qVaXpeMKqvi', NULL, CURRENT_TIMESTAMP, CURRENT_TIMESTAMP, '081234567890', 'Banda Aceh', 'admin'),
(2, 'Cut Aisyah', 'penjual1@kriyaaceh.test', '$2y$12$2xR..f43WJq2kp8ndj/mDOG1ycfHeFI9XGgigvDz2/qVaXpeMKqvi', NULL, CURRENT_TIMESTAMP, CURRENT_TIMESTAMP, '6281234567890', 'Banda Aceh', 'seller'),
(3, 'Teuku Rahmat', 'penjual2@kriyaaceh.test', '$2y$12$2xR..f43WJq2kp8ndj/mDOG1ycfHeFI9XGgigvDz2/qVaXpeMKqvi', NULL, CURRENT_TIMESTAMP, CURRENT_TIMESTAMP, '6281234567891', 'Pidie', 'seller'),
(4, 'Siti Rahma', 'penjual3@kriyaaceh.test', '$2y$12$2xR..f43WJq2kp8ndj/mDOG1ycfHeFI9XGgigvDz2/qVaXpeMKqvi', NULL, CURRENT_TIMESTAMP, CURRENT_TIMESTAMP, '6281234567892', 'Takengon', 'seller'),
(5, 'Nadia Pembeli', 'pembeli1@kriyaaceh.test', '$2y$12$2xR..f43WJq2kp8ndj/mDOG1ycfHeFI9XGgigvDz2/qVaXpeMKqvi', NULL, CURRENT_TIMESTAMP, CURRENT_TIMESTAMP, '081234560000', 'Banda Aceh', 'buyer'),
(6, 'Rizky Pembeli', 'pembeli2@kriyaaceh.test', '$2y$12$2xR..f43WJq2kp8ndj/mDOG1ycfHeFI9XGgigvDz2/qVaXpeMKqvi', NULL, CURRENT_TIMESTAMP, CURRENT_TIMESTAMP, '081234560000', 'Banda Aceh', 'buyer');

INSERT INTO `seller_profiles` (`id`, `user_id`, `shop_name`, `slug`, `description`, `story`, `city`, `logo`, `whatsapp`, `status`, `created_at`, `updated_at`, `is_demo`) VALUES
(1, 2, 'Rumoh Rencong', 'rumoh-rencong', 'Contoh profil UMKM fiktif untuk demo. Mengolah anyaman dan ukiran kecil dengan sentuhan motif Aceh.', 'Rumoh Rencong adalah profil contoh yang dibuat untuk demo Kriya Aceh. Cut Aisyah tumbuh melihat keluarganya menganyam pandan di waktu senggang. Kini ia membuat tas dan hiasan kecil dengan motif yang terinspirasi dari rumah-rumah Aceh. Setiap produk pada profil ini adalah data contoh, bukan penawaran toko sungguhan.', 'Banda Aceh', NULL, '6281234567890', 'approved', CURRENT_TIMESTAMP, CURRENT_TIMESTAMP, 1),
(2, 3, 'Pinto Craft', 'pinto-craft', 'Contoh profil UMKM fiktif untuk demo. Menampilkan tenun, songket, dan kerajinan bermotif Pinto Aceh.', 'Pinto Craft adalah profil contoh yang dibuat untuk demo Kriya Aceh. Teuku Rahmat tertarik pada bentuk geometris yang sering dijumpai pada ornamen pintu Aceh. Ia bekerja bersama perajin lokal untuk membuat kain dan cendera mata terinspirasi motif tersebut. Semua cerita dan produk di toko ini merupakan data contoh.', 'Pidie', NULL, '6281234567891', 'approved', CURRENT_TIMESTAMP, CURRENT_TIMESTAMP, 1),
(3, 4, 'Kerawang Gayo', 'kerawang-gayo', 'Contoh profil UMKM fiktif untuk demo. Mengangkat kerawang Gayo melalui bordir dan aksesori kain.', 'Kerawang Gayo adalah profil contoh yang dibuat untuk demo Kriya Aceh. Siti Rahma terinspirasi oleh pola kerawang yang dikenal di dataran tinggi Gayo. Ia merancang kain dan dompet dengan bordir yang dikerjakan perlahan agar garis motif tetap rapi. Seluruh profil dan produk di toko ini adalah data contoh.', 'Takengon', NULL, '6281234567892', 'approved', CURRENT_TIMESTAMP, CURRENT_TIMESTAMP, 1);

INSERT INTO `categories` (`id`, `name`, `slug`, `icon`, `created_at`, `updated_at`) VALUES
(1, 'Anyaman', 'anyaman', '✦', CURRENT_TIMESTAMP, CURRENT_TIMESTAMP),
(2, 'Tenun/Songket', 'tenun-songket', '✦', CURRENT_TIMESTAMP, CURRENT_TIMESTAMP),
(3, 'Bordir', 'bordir', '✦', CURRENT_TIMESTAMP, CURRENT_TIMESTAMP),
(4, 'Ukiran Kayu', 'ukiran-kayu', '✦', CURRENT_TIMESTAMP, CURRENT_TIMESTAMP),
(5, 'Rencong & Logam', 'rencong-logam', '✦', CURRENT_TIMESTAMP, CURRENT_TIMESTAMP),
(6, 'Gerabah', 'gerabah', '✦', CURRENT_TIMESTAMP, CURRENT_TIMESTAMP),
(7, 'Aksesoris', 'aksesoris', '✦', CURRENT_TIMESTAMP, CURRENT_TIMESTAMP),
(8, 'Souvenir', 'souvenir', '✦', CURRENT_TIMESTAMP, CURRENT_TIMESTAMP);

INSERT INTO `products` (`id`, `seller_profile_id`, `category_id`, `name`, `slug`, `description`, `material`, `dimension`, `price`, `stock`, `weight`, `is_active`, `created_at`, `updated_at`, `is_demo`) VALUES
(1, 1, 1, 'Tas Anyaman Pandan Pidie', 'tas-anyaman-pandan-pidie', 'Daun pandan kering dianyam rapat dengan tangan, lalu dirapikan agar nyaman dibawa. Pola silang sederhana memberi kesan alami; cocok untuk belanja ringan atau menemani aktivitas harian.', 'Pandan alami', '30 x 25 x 10 cm', 185000, 12, 450, 1, CURRENT_TIMESTAMP, CURRENT_TIMESTAMP, 1),
(2, 2, 1, 'Tikar Anyaman Motif Aceh', 'tikar-anyaman-motif-aceh', 'Tikar ini dibuat dari daun pandan pilihan yang dibersihkan, dijemur, lalu dianyam satu per satu. Motif geometrisnya terinspirasi ragam hias Aceh dan pas digunakan untuk duduk bersama di rumah.', 'Pandan kering', '200 x 120 cm', 325000, 8, 1600, 1, CURRENT_TIMESTAMP, CURRENT_TIMESTAMP, 1),
(3, 3, 2, 'Songket Aceh Motif Pintu Aceh', 'songket-aceh-motif-pintu-aceh', 'Benang katun ditenun perlahan dengan aksen benang keemasan pada bagian motif. Ragam hias pintu mengingatkan pada keramahan rumah Aceh; kain ini dapat dikenakan pada acara keluarga atau disimpan sebagai koleksi.', 'Katun dan benang metalik', '200 x 75 cm', 1250000, 4, 700, 1, CURRENT_TIMESTAMP, CURRENT_TIMESTAMP, 1),
(4, 1, 2, 'Selendang Tenun Pidie', 'selendang-tenun-pidie', 'Selendang ditenun dengan alat tradisional menggunakan benang katun yang terasa ringan. Susunan garis dan warna mengambil inspirasi dari alam Pidie, nyaman dipakai sebagai pelengkap busana.', 'Benang katun', '180 x 55 cm', 680000, 7, 350, 1, CURRENT_TIMESTAMP, CURRENT_TIMESTAMP, 1),
(5, 2, 3, 'Kain Bordir Kerawang Gayo', 'kain-bordir-kerawang-gayo', 'Kain katun ini dihias bordir kerawang dengan garis yang dijahit teliti oleh tangan. Pola berulangnya membawa ciri visual Gayo dan dapat digunakan sebagai selendang atau bahan busana.', 'Kain katun dan benang bordir', '200 x 60 cm', 420000, 6, 300, 1, CURRENT_TIMESTAMP, CURRENT_TIMESTAMP, 1),
(6, 3, 3, 'Dompet Bordir Motif Gayo', 'dompet-bordir-motif-gayo', 'Kain kanvas dipotong dan dijahit menjadi dompet ringkas, lalu diberi bordir motif Gayo. Ruang penyimpanannya pas untuk kartu dan uang kecil saat bepergian.', 'Kanvas dan benang bordir', '20 x 12 cm', 145000, 15, 180, 1, CURRENT_TIMESTAMP, CURRENT_TIMESTAMP, 1),
(7, 1, 4, 'Hiasan Ukir Motif Pinto Aceh', 'hiasan-ukir-motif-pinto-aceh', 'Kayu mahoni dipahat dan diamplas hingga permukaannya halus, lalu diberi lapisan pelindung. Motif geometris terinspirasi Pinto Aceh, cocok digantung sebagai aksen ruang tamu.', 'Kayu mahoni', '35 x 25 x 2 cm', 510000, 5, 900, 1, CURRENT_TIMESTAMP, CURRENT_TIMESTAMP, 1),
(8, 2, 4, 'Nampan Ukir Kayu Jeumpa', 'nampan-ukir-kayu-jeumpa', 'Nampan dibuat dari kayu pilihan yang dipotong, dipahat, dan dirapikan oleh pengrajin. Detail bunga jeumpa memberi sentuhan lokal; dapat dipakai menyajikan kudapan atau menjadi pajangan.', 'Kayu trembesi', '35 x 24 x 4 cm', 285000, 9, 650, 1, CURRENT_TIMESTAMP, CURRENT_TIMESTAMP, 1),
(9, 3, 5, 'Miniatur Rencong Kuningan', 'miniatur-rencong-kuningan', 'Miniatur ini dibentuk dari kuningan dan dipoles agar detailnya terlihat rapi. Bentuknya merujuk pada rencong sebagai simbol sejarah Aceh, untuk pajangan koleksi dan bukan untuk digunakan sebagai senjata.', 'Kuningan', '18 x 4 x 1 cm', 350000, 6, 280, 1, CURRENT_TIMESTAMP, CURRENT_TIMESTAMP, 1),
(10, 1, 5, 'Bros Logam Motif Pinto Aceh', 'bros-logam-motif-pinto-aceh', 'Logam dibentuk dan dipoles dengan detail geometris yang terinspirasi ornamen Pinto Aceh. Bros ringan ini dapat menjadi aksen pada kerudung, kain, atau tas.', 'Kuningan berlapis', '5 x 4 cm', 125000, 14, 45, 1, CURRENT_TIMESTAMP, CURRENT_TIMESTAMP, 1),
(11, 2, 6, 'Gerabah Vas Tanah Liat Aceh', 'gerabah-vas-tanah-liat-aceh', 'Tanah liat dibentuk dengan tangan, dikeringkan, lalu dibakar hingga kokoh. Permukaan bertekstur alami memberi karakter hangat untuk bunga kering atau dekorasi meja.', 'Tanah liat', '18 x 12 cm', 160000, 10, 850, 1, CURRENT_TIMESTAMP, CURRENT_TIMESTAMP, 1),
(12, 3, 6, 'Pot Gerabah Ukir Sederhana', 'pot-gerabah-ukir-sederhana', 'Pot dibuat dari tanah liat lokal dan dibakar dalam tungku, kemudian diberi guratan hias secara manual. Bentuknya cocok untuk tanaman kecil atau sebagai wadah dekoratif.', 'Tanah liat bakar', '16 x 16 cm', 135000, 11, 900, 1, CURRENT_TIMESTAMP, CURRENT_TIMESTAMP, 1),
(13, 1, 7, 'Kalung Aksesoris Motif Pinto', 'kalung-aksesoris-motif-pinto', 'Liontin kayu dibentuk dan dihaluskan, lalu dilukis dengan pola geometris terinspirasi Pinto Aceh. Tali yang dapat disesuaikan membuatnya mudah dipadukan dengan busana sehari-hari.', 'Kayu dan tali katun', 'Liontin 5 x 3 cm', 95000, 18, 60, 1, CURRENT_TIMESTAMP, CURRENT_TIMESTAMP, 1),
(14, 2, 7, 'Gelang Manik Warna Gayo', 'gelang-manik-warna-gayo', 'Manik-manik kaca dirangkai satu per satu dengan kombinasi warna yang mengingatkan pada lanskap dataran tinggi Gayo. Gelang ini ringan dan dapat dipakai sendiri atau bersama aksesori lain.', 'Manik kaca dan benang elastis', 'Lingkar 17–20 cm', 75000, 20, 35, 1, CURRENT_TIMESTAMP, CURRENT_TIMESTAMP, 1),
(15, 3, 8, 'Kupiah Meukeutop Mini', 'kupiah-meukeutop-mini', 'Kupiah mini ini dibuat dari kain berwarna yang disusun dan dijahit rapi mengikuti bentuk kupiah meukeutop. Ukurannya pas untuk pajangan meja atau buah tangan, bukan untuk dikenakan.', 'Kain katun dan benang', '8 x 7 cm', 85000, 16, 70, 1, CURRENT_TIMESTAMP, CURRENT_TIMESTAMP, 1),
(16, 1, 8, 'Gantungan Kunci Motif Aceh', 'gantungan-kunci-motif-aceh', 'Potongan kayu dibentuk, diamplas, lalu diberi ilustrasi motif Aceh dengan lapisan pelindung. Ringan untuk dibawa dan cocok sebagai kenang-kenangan kecil dari Aceh.', 'Kayu dan ring logam', '6 x 3 cm', 45000, 30, 25, 1, CURRENT_TIMESTAMP, CURRENT_TIMESTAMP, 1);

INSERT INTO `product_images` (`product_id`, `path`, `is_primary`, `created_at`, `updated_at`) VALUES
(1, 'https://images.unsplash.com/photo-1490312278390-ab64016e0aa9?auto=format&fit=crop&w=900&q=80', 1, CURRENT_TIMESTAMP, CURRENT_TIMESTAMP),
(2, 'https://images.unsplash.com/photo-1490312278390-ab64016e0aa9?auto=format&fit=crop&w=900&q=80', 1, CURRENT_TIMESTAMP, CURRENT_TIMESTAMP),
(3, 'https://images.unsplash.com/photo-1490312278390-ab64016e0aa9?auto=format&fit=crop&w=900&q=80', 1, CURRENT_TIMESTAMP, CURRENT_TIMESTAMP),
(4, 'https://images.unsplash.com/photo-1490312278390-ab64016e0aa9?auto=format&fit=crop&w=900&q=80', 1, CURRENT_TIMESTAMP, CURRENT_TIMESTAMP),
(5, 'https://images.unsplash.com/photo-1490312278390-ab64016e0aa9?auto=format&fit=crop&w=900&q=80', 1, CURRENT_TIMESTAMP, CURRENT_TIMESTAMP),
(6, 'https://images.unsplash.com/photo-1490312278390-ab64016e0aa9?auto=format&fit=crop&w=900&q=80', 1, CURRENT_TIMESTAMP, CURRENT_TIMESTAMP),
(7, 'https://images.unsplash.com/photo-1490312278390-ab64016e0aa9?auto=format&fit=crop&w=900&q=80', 1, CURRENT_TIMESTAMP, CURRENT_TIMESTAMP),
(8, 'https://images.unsplash.com/photo-1490312278390-ab64016e0aa9?auto=format&fit=crop&w=900&q=80', 1, CURRENT_TIMESTAMP, CURRENT_TIMESTAMP),
(9, 'https://images.unsplash.com/photo-1490312278390-ab64016e0aa9?auto=format&fit=crop&w=900&q=80', 1, CURRENT_TIMESTAMP, CURRENT_TIMESTAMP),
(10, 'https://images.unsplash.com/photo-1490312278390-ab64016e0aa9?auto=format&fit=crop&w=900&q=80', 1, CURRENT_TIMESTAMP, CURRENT_TIMESTAMP),
(11, 'https://images.unsplash.com/photo-1490312278390-ab64016e0aa9?auto=format&fit=crop&w=900&q=80', 1, CURRENT_TIMESTAMP, CURRENT_TIMESTAMP),
(12, 'https://images.unsplash.com/photo-1490312278390-ab64016e0aa9?auto=format&fit=crop&w=900&q=80', 1, CURRENT_TIMESTAMP, CURRENT_TIMESTAMP),
(13, 'https://images.unsplash.com/photo-1490312278390-ab64016e0aa9?auto=format&fit=crop&w=900&q=80', 1, CURRENT_TIMESTAMP, CURRENT_TIMESTAMP),
(14, 'https://images.unsplash.com/photo-1490312278390-ab64016e0aa9?auto=format&fit=crop&w=900&q=80', 1, CURRENT_TIMESTAMP, CURRENT_TIMESTAMP),
(15, 'https://images.unsplash.com/photo-1490312278390-ab64016e0aa9?auto=format&fit=crop&w=900&q=80', 1, CURRENT_TIMESTAMP, CURRENT_TIMESTAMP),
(16, 'https://images.unsplash.com/photo-1490312278390-ab64016e0aa9?auto=format&fit=crop&w=900&q=80', 1, CURRENT_TIMESTAMP, CURRENT_TIMESTAMP);

SET FOREIGN_KEY_CHECKS = 1;
