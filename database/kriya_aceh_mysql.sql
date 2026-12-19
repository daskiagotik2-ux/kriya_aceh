-- Kriya Aceh database schema for MySQL/MariaDB.
-- Select an empty database in phpMyAdmin before importing this file.
-- Includes the demo records from DatabaseSeeder; replace these with real shop data before production.
-- Targets MySQL 5.7+ or a compatible MariaDB release.

SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

CREATE TABLE `users` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `name` VARCHAR(255) NOT NULL,
    `email` VARCHAR(255) NOT NULL,
    `password` VARCHAR(255) NOT NULL,
    `remember_token` VARCHAR(100) NULL DEFAULT NULL,
    `created_at` TIMESTAMP NULL DEFAULT NULL,
    `updated_at` TIMESTAMP NULL DEFAULT NULL,
    `phone` VARCHAR(30) NULL DEFAULT NULL,
    `address` TEXT NULL,
    `role` VARCHAR(255) NOT NULL DEFAULT 'buyer',
    PRIMARY KEY (`id`),
    UNIQUE KEY `users_email_unique` (`email`),
    KEY `users_role_index` (`role`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `password_reset_tokens` (
    `email` VARCHAR(255) NOT NULL,
    `token` VARCHAR(255) NOT NULL,
    `created_at` TIMESTAMP NULL DEFAULT NULL,
    PRIMARY KEY (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `sessions` (
    `id` VARCHAR(255) NOT NULL,
    `user_id` BIGINT UNSIGNED NULL DEFAULT NULL,
    `ip_address` VARCHAR(45) NULL DEFAULT NULL,
    `user_agent` TEXT NULL,
    `payload` LONGTEXT NOT NULL,
    `last_activity` INT NOT NULL,
    PRIMARY KEY (`id`),
    KEY `sessions_user_id_index` (`user_id`),
    KEY `sessions_last_activity_index` (`last_activity`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `cache` (
    `key` VARCHAR(255) NOT NULL,
    `value` MEDIUMTEXT NOT NULL,
    `expiration` INT NOT NULL,
    PRIMARY KEY (`key`),
    KEY `cache_expiration_index` (`expiration`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `cache_locks` (
    `key` VARCHAR(255) NOT NULL,
    `owner` VARCHAR(255) NOT NULL,
    `expiration` INT NOT NULL,
    PRIMARY KEY (`key`),
    KEY `cache_locks_expiration_index` (`expiration`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `jobs` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `queue` VARCHAR(255) NOT NULL,
    `payload` LONGTEXT NOT NULL,
    `attempts` TINYINT UNSIGNED NOT NULL,
    `reserved_at` INT UNSIGNED NULL DEFAULT NULL,
    `available_at` INT UNSIGNED NOT NULL,
    `created_at` INT UNSIGNED NOT NULL,
    PRIMARY KEY (`id`),
    KEY `jobs_queue_index` (`queue`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `job_batches` (
    `id` VARCHAR(255) NOT NULL,
    `name` VARCHAR(255) NOT NULL,
    `total_jobs` INT NOT NULL,
    `pending_jobs` INT NOT NULL,
    `failed_jobs` INT NOT NULL,
    `failed_job_ids` LONGTEXT NOT NULL,
    `options` MEDIUMTEXT NULL,
    `cancelled_at` INT NULL DEFAULT NULL,
    `created_at` INT NOT NULL,
    `finished_at` INT NULL DEFAULT NULL,
    PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `failed_jobs` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `uuid` VARCHAR(255) NOT NULL,
    `connection` TEXT NOT NULL,
    `queue` TEXT NOT NULL,
    `payload` LONGTEXT NOT NULL,
    `exception` LONGTEXT NOT NULL,
    `failed_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `seller_profiles` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `user_id` BIGINT UNSIGNED NOT NULL,
    `shop_name` VARCHAR(255) NOT NULL,
    `slug` VARCHAR(255) NOT NULL,
    `description` TEXT NULL,
    `story` TEXT NULL,
    `city` VARCHAR(255) NOT NULL,
    `logo` VARCHAR(255) NULL DEFAULT NULL,
    `whatsapp` VARCHAR(30) NULL DEFAULT NULL,
    `status` VARCHAR(255) NOT NULL DEFAULT 'pending',
    `rejection_reason` TEXT NULL,
    `created_at` TIMESTAMP NULL DEFAULT NULL,
    `updated_at` TIMESTAMP NULL DEFAULT NULL,
    `is_demo` TINYINT(1) NOT NULL DEFAULT 0,
    PRIMARY KEY (`id`),
    UNIQUE KEY `seller_profiles_user_id_unique` (`user_id`),
    UNIQUE KEY `seller_profiles_slug_unique` (`slug`),
    KEY `seller_profiles_status_index` (`status`),
    KEY `seller_profiles_is_demo_index` (`is_demo`),
    CONSTRAINT `seller_profiles_user_id_foreign`
        FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `categories` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `name` VARCHAR(255) NOT NULL,
    `slug` VARCHAR(255) NOT NULL,
    `icon` VARCHAR(255) NULL DEFAULT NULL,
    `created_at` TIMESTAMP NULL DEFAULT NULL,
    `updated_at` TIMESTAMP NULL DEFAULT NULL,
    PRIMARY KEY (`id`),
    UNIQUE KEY `categories_slug_unique` (`slug`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `products` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `seller_profile_id` BIGINT UNSIGNED NOT NULL,
    `category_id` BIGINT UNSIGNED NOT NULL,
    `name` VARCHAR(255) NOT NULL,
    `slug` VARCHAR(255) NOT NULL,
    `description` TEXT NOT NULL,
    `material` VARCHAR(255) NULL DEFAULT NULL,
    `dimension` VARCHAR(255) NULL DEFAULT NULL,
    `price` BIGINT UNSIGNED NOT NULL,
    `stock` INT UNSIGNED NOT NULL DEFAULT 0,
    `weight` INT UNSIGNED NOT NULL DEFAULT 500,
    `is_active` TINYINT(1) NOT NULL DEFAULT 1,
    `created_at` TIMESTAMP NULL DEFAULT NULL,
    `updated_at` TIMESTAMP NULL DEFAULT NULL,
    `is_demo` TINYINT(1) NOT NULL DEFAULT 0,
    PRIMARY KEY (`id`),
    UNIQUE KEY `products_slug_unique` (`slug`),
    KEY `products_is_active_index` (`is_active`),
    KEY `products_is_demo_index` (`is_demo`),
    CONSTRAINT `products_seller_profile_id_foreign`
        FOREIGN KEY (`seller_profile_id`) REFERENCES `seller_profiles` (`id`) ON DELETE CASCADE,
    CONSTRAINT `products_category_id_foreign`
        FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `product_images` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `product_id` BIGINT UNSIGNED NOT NULL,
    `path` VARCHAR(255) NOT NULL,
    `is_primary` TINYINT(1) NOT NULL DEFAULT 0,
    `created_at` TIMESTAMP NULL DEFAULT NULL,
    `updated_at` TIMESTAMP NULL DEFAULT NULL,
    PRIMARY KEY (`id`),
    CONSTRAINT `product_images_product_id_foreign`
        FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `carts` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `user_id` BIGINT UNSIGNED NULL DEFAULT NULL,
    `created_at` TIMESTAMP NULL DEFAULT NULL,
    `updated_at` TIMESTAMP NULL DEFAULT NULL,
    `session_id` VARCHAR(255) NULL DEFAULT NULL,
    PRIMARY KEY (`id`),
    UNIQUE KEY `carts_session_id_unique` (`session_id`),
    CONSTRAINT `carts_user_id_foreign`
        FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `orders` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `order_code` VARCHAR(255) NOT NULL,
    `user_id` BIGINT UNSIGNED NULL DEFAULT NULL,
    `seller_profile_id` BIGINT UNSIGNED NOT NULL,
    `total` BIGINT UNSIGNED NOT NULL,
    `shipping_cost` BIGINT UNSIGNED NOT NULL DEFAULT 0,
    `status` VARCHAR(255) NOT NULL DEFAULT 'pending',
    `payment_method` VARCHAR(255) NOT NULL,
    `payment_proof` VARCHAR(255) NULL DEFAULT NULL,
    `shipping_address` TEXT NOT NULL,
    `courier` VARCHAR(255) NOT NULL,
    `tracking_number` VARCHAR(255) NULL DEFAULT NULL,
    `created_at` TIMESTAMP NULL DEFAULT NULL,
    `updated_at` TIMESTAMP NULL DEFAULT NULL,
    `gift_packaging` TINYINT(1) NOT NULL DEFAULT 0,
    `buyer_name` VARCHAR(255) NULL DEFAULT NULL,
    `buyer_email` VARCHAR(255) NULL DEFAULT NULL,
    `buyer_whatsapp` VARCHAR(30) NULL DEFAULT NULL,
    PRIMARY KEY (`id`),
    UNIQUE KEY `orders_order_code_unique` (`order_code`),
    KEY `orders_status_index` (`status`),
    KEY `orders_buyer_whatsapp_index` (`buyer_whatsapp`),
    CONSTRAINT `orders_user_id_foreign`
        FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL,
    CONSTRAINT `orders_seller_profile_id_foreign`
        FOREIGN KEY (`seller_profile_id`) REFERENCES `seller_profiles` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `cart_items` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `cart_id` BIGINT UNSIGNED NOT NULL,
    `product_id` BIGINT UNSIGNED NOT NULL,
    `quantity` INT UNSIGNED NOT NULL DEFAULT 1,
    `created_at` TIMESTAMP NULL DEFAULT NULL,
    `updated_at` TIMESTAMP NULL DEFAULT NULL,
    PRIMARY KEY (`id`),
    UNIQUE KEY `cart_items_cart_id_product_id_unique` (`cart_id`, `product_id`),
    CONSTRAINT `cart_items_cart_id_foreign`
        FOREIGN KEY (`cart_id`) REFERENCES `carts` (`id`) ON DELETE CASCADE,
    CONSTRAINT `cart_items_product_id_foreign`
        FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `order_items` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `order_id` BIGINT UNSIGNED NOT NULL,
    `product_id` BIGINT UNSIGNED NULL DEFAULT NULL,
    `product_name` VARCHAR(255) NOT NULL,
    `quantity` INT UNSIGNED NOT NULL,
    `price` BIGINT UNSIGNED NOT NULL,
    `created_at` TIMESTAMP NULL DEFAULT NULL,
    `updated_at` TIMESTAMP NULL DEFAULT NULL,
    PRIMARY KEY (`id`),
    CONSTRAINT `order_items_order_id_foreign`
        FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE,
    CONSTRAINT `order_items_product_id_foreign`
        FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `reviews` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `user_id` BIGINT UNSIGNED NOT NULL,
    `product_id` BIGINT UNSIGNED NOT NULL,
    `order_id` BIGINT UNSIGNED NOT NULL,
    `rating` TINYINT UNSIGNED NOT NULL,
    `comment` TEXT NULL,
    `created_at` TIMESTAMP NULL DEFAULT NULL,
    `updated_at` TIMESTAMP NULL DEFAULT NULL,
    PRIMARY KEY (`id`),
    UNIQUE KEY `reviews_user_id_product_id_order_id_unique` (`user_id`, `product_id`, `order_id`),
    CONSTRAINT `reviews_user_id_foreign`
        FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
    CONSTRAINT `reviews_product_id_foreign`
        FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE,
    CONSTRAINT `reviews_order_id_foreign`
        FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `promo_campaigns` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `key` VARCHAR(255) NOT NULL,
    `quota_total` INT UNSIGNED NULL DEFAULT NULL,
    `quota_remaining` INT UNSIGNED NULL DEFAULT NULL,
    `ends_at` TIMESTAMP NULL DEFAULT NULL,
    `created_at` TIMESTAMP NULL DEFAULT NULL,
    `updated_at` TIMESTAMP NULL DEFAULT NULL,
    PRIMARY KEY (`id`),
    UNIQUE KEY `promo_campaigns_key_unique` (`key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `promo_redemptions` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `campaign_key` VARCHAR(255) NOT NULL,
    `user_id` BIGINT UNSIGNED NULL DEFAULT NULL,
    `order_id` BIGINT UNSIGNED NULL DEFAULT NULL,
    `created_at` TIMESTAMP NULL DEFAULT NULL,
    `updated_at` TIMESTAMP NULL DEFAULT NULL,
    `guest_session_id` VARCHAR(255) NULL DEFAULT NULL,
    PRIMARY KEY (`id`),
    UNIQUE KEY `promo_redemptions_campaign_key_guest_session_id_unique` (`campaign_key`, `guest_session_id`),
    CONSTRAINT `promo_redemptions_user_id_foreign`
        FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
    CONSTRAINT `promo_redemptions_order_id_foreign`
        FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `migrations` (
    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `migration` VARCHAR(255) NOT NULL,
    `batch` INT NOT NULL,
    PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `shipping_rates` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `destination_city` VARCHAR(255) NOT NULL,
    `courier` VARCHAR(255) NOT NULL,
    `first_kg_fee` BIGINT UNSIGNED NOT NULL,
    `additional_kg_fee` BIGINT UNSIGNED NOT NULL DEFAULT 0,
    `provider` VARCHAR(255) NOT NULL DEFAULT 'database',
    `provider_destination_id` VARCHAR(255) NULL DEFAULT NULL,
    `is_active` TINYINT(1) NOT NULL DEFAULT 1,
    `created_at` TIMESTAMP NULL DEFAULT NULL,
    `updated_at` TIMESTAMP NULL DEFAULT NULL,
    PRIMARY KEY (`id`),
    UNIQUE KEY `shipping_rates_destination_city_courier_unique` (`destination_city`, `courier`),
    KEY `shipping_rates_is_active_index` (`is_active`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `wishlists` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `user_id` BIGINT UNSIGNED NOT NULL,
    `product_id` BIGINT UNSIGNED NOT NULL,
    `created_at` TIMESTAMP NULL DEFAULT NULL,
    `updated_at` TIMESTAMP NULL DEFAULT NULL,
    PRIMARY KEY (`id`),
    UNIQUE KEY `wishlists_user_id_product_id_unique` (`user_id`, `product_id`),
    CONSTRAINT `wishlists_user_id_foreign`
        FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
    CONSTRAINT `wishlists_product_id_foreign`
        FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `addresses` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `user_id` BIGINT UNSIGNED NOT NULL,
    `label` VARCHAR(80) NOT NULL,
    `recipient_name` VARCHAR(120) NOT NULL,
    `phone` VARCHAR(30) NOT NULL,
    `address_line` TEXT NOT NULL,
    `city` VARCHAR(100) NOT NULL,
    `province` VARCHAR(100) NOT NULL,
    `postal_code` VARCHAR(15) NULL DEFAULT NULL,
    `is_default` TINYINT(1) NOT NULL DEFAULT 0,
    `created_at` TIMESTAMP NULL DEFAULT NULL,
    `updated_at` TIMESTAMP NULL DEFAULT NULL,
    PRIMARY KEY (`id`),
    KEY `addresses_user_id_is_default_index` (`user_id`, `is_default`),
    CONSTRAINT `addresses_user_id_foreign`
        FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `product_views` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `user_id` BIGINT UNSIGNED NOT NULL,
    `product_id` BIGINT UNSIGNED NOT NULL,
    `viewed_at` TIMESTAMP NOT NULL,
    `created_at` TIMESTAMP NULL DEFAULT NULL,
    `updated_at` TIMESTAMP NULL DEFAULT NULL,
    PRIMARY KEY (`id`),
    UNIQUE KEY `product_views_user_id_product_id_unique` (`user_id`, `product_id`),
    KEY `product_views_viewed_at_index` (`viewed_at`),
    CONSTRAINT `product_views_user_id_foreign`
        FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
    CONSTRAINT `product_views_product_id_foreign`
        FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `product_variants` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `product_id` BIGINT UNSIGNED NOT NULL,
    `size` VARCHAR(50) NULL DEFAULT NULL,
    `color` VARCHAR(50) NULL DEFAULT NULL,
    `created_at` TIMESTAMP NULL DEFAULT NULL,
    `updated_at` TIMESTAMP NULL DEFAULT NULL,
    PRIMARY KEY (`id`),
    KEY `product_variants_product_id_size_color_index` (`product_id`, `size`, `color`),
    CONSTRAINT `product_variants_product_id_foreign`
        FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `homepage_banners` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `title` VARCHAR(180) NOT NULL,
    `subtitle` TEXT NOT NULL,
    `image_path` VARCHAR(255) NOT NULL,
    `button_text` VARCHAR(80) NOT NULL,
    `button_url` VARCHAR(500) NOT NULL,
    `is_active` TINYINT(1) NOT NULL DEFAULT 0,
    `sort_order` INT UNSIGNED NOT NULL DEFAULT 0,
    `created_at` TIMESTAMP NULL DEFAULT NULL,
    `updated_at` TIMESTAMP NULL DEFAULT NULL,
    PRIMARY KEY (`id`),
    KEY `homepage_banners_is_active_sort_order_index` (`is_active`, `sort_order`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `site_settings` (
    `id` TINYINT UNSIGNED NOT NULL,
    `contact_email` VARCHAR(255) NULL DEFAULT NULL,
    `contact_whatsapp` VARCHAR(40) NULL DEFAULT NULL,
    `contact_address` VARCHAR(255) NULL DEFAULT NULL,
    `bank_name` VARCHAR(100) NULL DEFAULT NULL,
    `bank_account_name` VARCHAR(150) NULL DEFAULT NULL,
    `bank_account_number` VARCHAR(100) NULL DEFAULT NULL,
    `qris_image_url` VARCHAR(500) NULL DEFAULT NULL,
    `created_at` TIMESTAMP NULL DEFAULT NULL,
    `updated_at` TIMESTAMP NULL DEFAULT NULL,
    PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `admin_activity_logs` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `user_id` BIGINT UNSIGNED NULL DEFAULT NULL,
    `action` VARCHAR(160) NOT NULL,
    `subject_type` VARCHAR(100) NOT NULL,
    `subject_id` BIGINT UNSIGNED NULL DEFAULT NULL,
    `properties` JSON NULL,
    `ip_address` VARCHAR(45) NULL DEFAULT NULL,
    `created_at` TIMESTAMP NULL DEFAULT NULL,
    `updated_at` TIMESTAMP NULL DEFAULT NULL,
    PRIMARY KEY (`id`),
    KEY `admin_activity_logs_subject_type_subject_id_index` (`subject_type`, `subject_id`),
    KEY `admin_activity_logs_created_at_index` (`created_at`),
    CONSTRAINT `admin_activity_logs_user_id_foreign`
        FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `artisan_stories` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `seller_profile_id` BIGINT UNSIGNED NULL DEFAULT NULL,
    `created_by` BIGINT UNSIGNED NULL DEFAULT NULL,
    `title` VARCHAR(180) NOT NULL,
    `slug` VARCHAR(255) NOT NULL,
    `excerpt` VARCHAR(500) NOT NULL,
    `body` LONGTEXT NOT NULL,
    `cover_image` VARCHAR(255) NULL DEFAULT NULL,
    `is_published` TINYINT(1) NOT NULL DEFAULT 0,
    `published_at` TIMESTAMP NULL DEFAULT NULL,
    `created_at` TIMESTAMP NULL DEFAULT NULL,
    `updated_at` TIMESTAMP NULL DEFAULT NULL,
    PRIMARY KEY (`id`),
    UNIQUE KEY `artisan_stories_slug_unique` (`slug`),
    KEY `artisan_stories_is_published_index` (`is_published`),
    KEY `artisan_stories_published_at_index` (`published_at`),
    CONSTRAINT `artisan_stories_seller_profile_id_foreign`
        FOREIGN KEY (`seller_profile_id`) REFERENCES `seller_profiles` (`id`) ON DELETE SET NULL,
    CONSTRAINT `artisan_stories_created_by_foreign`
        FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

ALTER TABLE `users`
    ADD COLUMN `theme` VARCHAR(16) NOT NULL DEFAULT 'light';

ALTER TABLE `categories`
    ADD COLUMN `name_translations` JSON NULL;

ALTER TABLE `products`
    ADD COLUMN `discount_percent` TINYINT UNSIGNED NULL DEFAULT NULL,
    ADD COLUMN `discount_starts_at` TIMESTAMP NULL DEFAULT NULL,
    ADD COLUMN `discount_ends_at` TIMESTAMP NULL DEFAULT NULL,
    ADD COLUMN `moderation_note` TEXT NULL,
    ADD COLUMN `name_translations` JSON NULL,
    ADD COLUMN `description_translations` JSON NULL,
    ADD KEY `products_category_active_index` (`category_id`, `is_active`),
    ADD KEY `products_seller_active_index` (`seller_profile_id`, `is_active`),
    ADD FULLTEXT KEY `products_name_description_fulltext` (`name`, `description`);

ALTER TABLE `product_images`
    ADD COLUMN `thumbnail_path` VARCHAR(255) NULL DEFAULT NULL AFTER `path`;

ALTER TABLE `cart_items`
    DROP INDEX `cart_items_cart_id_product_id_unique`,
    ADD COLUMN `product_variant_id` BIGINT UNSIGNED NULL DEFAULT NULL AFTER `product_id`,
    ADD UNIQUE KEY `cart_items_cart_product_variant_unique` (`cart_id`, `product_id`, `product_variant_id`),
    ADD CONSTRAINT `cart_items_product_variant_id_foreign`
        FOREIGN KEY (`product_variant_id`) REFERENCES `product_variants` (`id`) ON DELETE CASCADE;

ALTER TABLE `order_items`
    ADD COLUMN `promo_campaign_key` VARCHAR(255) NULL DEFAULT NULL,
    ADD COLUMN `promo_quota_units` INT UNSIGNED NOT NULL DEFAULT 0,
    ADD COLUMN `variant_label` VARCHAR(120) NULL DEFAULT NULL,
    ADD KEY `order_items_promo_campaign_key_index` (`promo_campaign_key`);

ALTER TABLE `orders`
    ADD COLUMN `payment_deadline_at` TIMESTAMP NULL DEFAULT NULL,
    ADD COLUMN `payment_rejection_reason` TEXT NULL,
    ADD COLUMN `shipping_rate_id` BIGINT UNSIGNED NULL DEFAULT NULL,
    ADD COLUMN `shipping_city` VARCHAR(255) NULL DEFAULT NULL,
    ADD COLUMN `shipping_weight_grams` INT UNSIGNED NOT NULL DEFAULT 0,
    ADD COLUMN `shipping_first_kg_fee` BIGINT UNSIGNED NOT NULL DEFAULT 0,
    ADD COLUMN `shipping_additional_kg_fee` BIGINT UNSIGNED NOT NULL DEFAULT 0,
    ADD KEY `orders_payment_deadline_at_index` (`payment_deadline_at`),
    ADD CONSTRAINT `orders_shipping_rate_id_foreign`
        FOREIGN KEY (`shipping_rate_id`) REFERENCES `shipping_rates` (`id`) ON DELETE SET NULL;

ALTER TABLE `reviews`
    ADD COLUMN `seller_reply` TEXT NULL,
    ADD COLUMN `seller_replied_at` TIMESTAMP NULL DEFAULT NULL,
    ADD COLUMN `is_visible` TINYINT(1) NOT NULL DEFAULT 1,
    ADD COLUMN `moderation_note` TEXT NULL;

ALTER TABLE `promo_campaigns`
    ADD COLUMN `name` VARCHAR(150) NOT NULL DEFAULT '',
    ADD COLUMN `category` VARCHAR(150) NOT NULL DEFAULT '',
    ADD COLUMN `category_slugs` JSON NULL,
    ADD COLUMN `badge` VARCHAR(160) NOT NULL DEFAULT '',
    ADD COLUMN `description` TEXT NULL,
    ADD COLUMN `limit_label` VARCHAR(160) NOT NULL DEFAULT '',
    ADD COLUMN `type` VARCHAR(32) NOT NULL DEFAULT 'percent',
    ADD COLUMN `value` INT UNSIGNED NULL DEFAULT NULL,
    ADD COLUMN `quota_mode` VARCHAR(24) NOT NULL DEFAULT 'none',
    ADD COLUMN `minimum_quantity` INT UNSIGNED NULL DEFAULT NULL,
    ADD COLUMN `image` VARCHAR(255) NULL DEFAULT NULL,
    ADD COLUMN `theme` VARCHAR(24) NOT NULL DEFAULT 'dark',
    ADD COLUMN `is_active` TINYINT(1) NOT NULL DEFAULT 1;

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

INSERT INTO `promo_campaigns` (`key`, `quota_total`, `quota_remaining`, `ends_at`, `created_at`, `updated_at`, `name`, `category`, `category_slugs`, `badge`, `description`, `limit_label`, `type`, `value`, `quota_mode`, `minimum_quantity`, `image`, `theme`, `is_active`) VALUES
('songket', 50, 12, DATE_ADD(DATE_ADD(DATE_ADD(DATE_ADD(CURDATE(), INTERVAL 7 DAY), INTERVAL 23 HOUR), INTERVAL 59 MINUTE), INTERVAL 59 SECOND), CURRENT_TIMESTAMP, CURRENT_TIMESTAMP, 'Pesona Songket Aceh', 'Kain & Tenun Songket', '["tenun-songket"]', 'Diskon s/d 30%', 'Tenun istimewa Aceh dengan harga spesial selama persediaan promo masih ada.', 'Kuota harga promo terbatas', 'percent', 30, 'units', NULL, 'images/categories/tenun-songket.jpg', 'dark', 1),
('bordir', 100, 100, NULL, CURRENT_TIMESTAMP, CURRENT_TIMESTAMP, 'Gaya Kerawang Gayo', 'Tas & Aksesoris Bordir', '["bordir","aksesoris"]', 'Beli 2 Gratis Ongkir', 'Belanja minimal dua karya bordir atau aksesori dalam satu toko, ongkirnya kami tanggung.', 'Untuk 100 pembeli pertama', 'free_shipping', NULL, 'buyers', 2, 'images/categories/aksesoris.jpg', 'cream', 1),
('anyaman', NULL, NULL, DATE_ADD(DATE_ADD(DATE_ADD(DATE_ADD(CURDATE(), INTERVAL 3 DAY), INTERVAL 23 HOUR), INTERVAL 59 MINUTE), INTERVAL 59 SECOND), CURRENT_TIMESTAMP, CURRENT_TIMESTAMP, 'Anyaman Tanah Rencong', 'Anyaman Pandan & Rotan', '["anyaman"]', 'Harga Spesial Rp49.000', 'Karya anyaman pilihan dengan harga khusus, dibuat teliti oleh pengrajin lokal.', 'Promo terbatas 3 hari', 'fixed', 49000, 'none', NULL, 'images/categories/anyaman.jpg', 'dark', 1),
('souvenir', 50, 50, NULL, CURRENT_TIMESTAMP, CURRENT_TIMESTAMP, 'Oleh-Oleh Serambi Mekkah', 'Dekorasi & Cinderamata', '["gerabah","souvenir"]', 'Diskon 20% + Bonus Kemasan Hadiah', 'Pilih dekorasi dan buah tangan khas Aceh, lengkap dengan harga promo dan kemasan hadiah.', 'Stok promo terbatas', 'percent', 20, 'units', NULL, 'images/categories/gerabah.jpg', 'cream', 1),
('rencong', 25, 25, NULL, CURRENT_TIMESTAMP, CURRENT_TIMESTAMP, 'Warisan Emas Aceh', 'Perhiasan & Ukiran', '["rencong-logam","ukiran-kayu"]', 'Edisi Terbatas', 'Karya bernilai budaya dalam jumlah terbatas, tersedia selama kuota masih ada.', 'Hanya 25 unit', 'limited', NULL, 'units', NULL, 'images/categories/rencong-logam.svg', 'dark', 1);

INSERT INTO `site_settings` (`id`, `created_at`, `updated_at`) VALUES
(1, CURRENT_TIMESTAMP, CURRENT_TIMESTAMP);

INSERT INTO `migrations` (`migration`, `batch`) VALUES
('0001_01_01_000000_create_users_table', 1),
('0001_01_01_000001_create_cache_table', 1),
('0001_01_01_000002_create_jobs_table', 1),
('2026_12_06_000001_add_marketplace_fields_to_users_table', 2),
('2026_12_06_000002_create_seller_profiles_table', 2),
('2026_12_06_000003_create_categories_table', 2),
('2026_12_06_000004_create_products_table', 2),
('2026_12_06_000005_create_product_images_table', 2),
('2026_12_06_000006_create_carts_table', 2),
('2026_12_06_000007_create_cart_items_table', 2),
('2026_12_06_000008_create_orders_table', 2),
('2026_12_06_000009_create_order_items_table', 2),
('2026_12_06_000010_create_reviews_table', 2),
('2026_12_06_000011_add_demo_flags_to_marketplace_tables', 2),
('2026_12_06_000012_create_promo_campaigns_and_redemptions_tables', 3),
('2026_12_06_000013_add_gift_packaging_to_orders_table', 4),
('2026_12_08_000001_allow_guest_carts_and_orders', 5),
('2026_12_11_000001_add_payment_lifecycle_fields', 6),
('2026_12_11_000002_create_shipping_rates_table', 6),
('2026_12_13_000002_create_wishlists_table', 6),
('2026_12_13_000003_create_addresses_table', 6),
('2026_12_13_000004_create_product_views_table', 6),
('2026_12_13_000005_add_seller_product_features', 6),
('2026_12_13_000006_create_product_variants_table', 6),
('2026_12_13_000007_add_variants_to_cart_and_orders', 6),
('2026_12_13_000008_create_admin_management_features', 6),
('2026_12_13_000009_create_artisan_stories_table', 6),
('2026_12_13_000010_add_search_indexes_and_product_thumbnails', 6),
('2026_12_13_000011_add_translations_to_products_and_categories', 6),
('2026_12_14_000001_add_theme_to_users_table', 7),
('2026_12_14_000002_remove_email_verified_at_from_users_table', 7),
('2026_12_14_000003_add_rejection_reason_to_seller_profiles_table', 7);

SET FOREIGN_KEY_CHECKS = 1;
