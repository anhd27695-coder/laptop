-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Máy chủ: 127.0.0.1
-- Thời gian đã tạo: Th3 08, 2026 lúc 02:56 PM
-- Phiên bản máy phục vụ: 10.4.32-MariaDB
-- Phiên bản PHP: 8.1.25

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Cơ sở dữ liệu: `next_tech`
--

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `brands`
--

CREATE TABLE `brands` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `logo` varchar(255) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `brands`
--

INSERT INTO `brands` (`id`, `name`, `slug`, `logo`, `description`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'Dell', 'dell', 'brands/q5XFZ4TsJWcrFoVM32t8IglL0snh0kdmEW2jyNs1.png', 'Thương hiệu laptop hàng đầu thế giới', 1, '2025-12-24 00:41:32', '2026-02-28 03:51:53'),
(2, 'HP', 'hp', 'brands/3ZXcumP8oaPdD9wmRmcaQlvRCA8MOB2Zo4YYtHrg.png', 'Hewlett-Packard - Laptop chất lượng cao', 1, '2025-12-24 00:41:32', '2026-02-28 03:52:26'),
(3, 'Asus', 'asus', 'brands/5VhNH839WVMvWdlgPvNSS8qfK8NQzB2IyBCsJGkv.jpg', 'Laptop gaming và văn phòng uy tín', 1, '2025-12-24 00:41:32', '2026-02-28 03:53:23'),
(4, 'Lenovo', 'lenovo', 'brands/PoClwNRBlynlfWsPbytfpqv4EktwQp9jDN98iwls.png', 'Thương hiệu laptop tin cậy', 1, '2025-12-24 00:41:32', '2026-02-28 03:53:54'),
(5, 'Acer', 'acer', 'brands/Kp1qsrbmr3JliAZtiLiCPfl9Dcvd3HMcdGrZEut1.jpg', 'Laptop giá tốt, hiệu năng cao', 1, '2025-12-24 00:41:32', '2026-02-28 03:54:30'),
(6, 'MSI', 'msi', 'brands/Q6o4qwdC8C9QQDL5sEKpDXFETh3VxvoKa2k5B2vu.jpg', 'Chuyên laptop gaming cao cấp', 1, '2025-12-24 00:41:32', '2026-02-28 03:55:04'),
(7, 'Apple', 'apple', 'brands/rvlypN1rUQOA7SlgrU6D1IBqSwdJpLJZ8wAq5Nzk.jpg', 'MacBook - Đỉnh cao công nghệ', 1, '2025-12-24 00:41:32', '2026-02-28 03:55:31'),
(8, 'LG', 'lg', 'brands/wb1KvmX2ez9XE9BBVqYDtze5Gq0V2wVdcY91gofb.jpg', 'Laptop mỏng nhẹ, thiết kế đẹp', 1, '2025-12-24 00:41:32', '2026-02-28 03:56:02'),
(9, 'Corsair', 'corsair', 'brands/LPPeR9lu9xlrCBQP4AJ1biQlIfEePP6huABZR51x.png', NULL, 1, '2025-12-29 08:05:15', '2026-02-28 04:34:04'),
(10, 'Kingston', 'kingston', 'brands/AHCc0iHRJVvwA7kOxBVYfIQh81SYe0G4ZL4r1cbb.png', NULL, 1, '2025-12-29 08:05:15', '2026-02-28 04:34:40'),
(11, 'G.Skill', 'gskill', 'brands/433vGQzcko07DAG1DwCwsMQwNt5reIYRD3WTjcHl.jpg', NULL, 1, '2025-12-29 08:05:15', '2026-02-28 04:35:36'),
(12, 'Crucial', 'crucial', 'brands/IMT7EjtyWKcTiQW0eXNngPnkFDhTlifegYd71jpe.png', NULL, 1, '2025-12-29 08:05:15', '2026-02-28 04:36:11'),
(13, 'Samsung', 'samsung', 'brands/7eM7tWlalwpuKdNRNC2RCKOkob5xjx4f1bmUzog9.png', NULL, 1, '2025-12-29 08:07:45', '2026-02-28 03:49:46'),
(14, 'Western Digital', 'western-digital', 'brands/NTFwHILzKjhUpdI8bgGJ1XOvwSocHEGnKUCpcpgz.png', NULL, 1, '2025-12-29 08:07:45', '2026-02-28 03:50:36'),
(15, 'Seagate', 'seagate', 'brands/bSRr70JC2HRz0xFPhOOxr6NdDy9q9UcQFept2UZT.png', NULL, 1, '2025-12-29 08:07:45', '2026-02-28 03:51:09');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `carts`
--

CREATE TABLE `carts` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `carts`
--

INSERT INTO `carts` (`id`, `user_id`, `created_at`, `updated_at`) VALUES
(1, 3, '2025-12-24 01:02:13', '2025-12-24 01:02:13'),
(2, 1, '2025-12-24 01:04:48', '2025-12-24 01:04:48'),
(3, 4, '2025-12-26 11:21:27', '2025-12-26 11:21:27'),
(4, 5, '2026-01-08 02:50:32', '2026-01-08 02:50:32'),
(5, 6, '2026-01-08 02:54:38', '2026-01-08 02:54:38'),
(6, 7, '2026-01-08 02:58:55', '2026-01-08 02:58:55'),
(7, 8, '2026-01-08 03:04:12', '2026-01-08 03:04:12'),
(8, 9, '2026-01-08 03:27:58', '2026-01-08 03:27:58'),
(9, 10, '2026-01-08 04:07:09', '2026-01-08 04:07:09'),
(10, 11, '2026-01-08 04:10:52', '2026-01-08 04:10:52'),
(11, 12, '2026-01-08 04:31:48', '2026-01-08 04:31:48'),
(12, 2, '2026-01-08 04:38:45', '2026-01-08 04:38:45'),
(13, 117, '2026-02-05 15:11:05', '2026-02-05 15:11:05'),
(14, 118, '2026-02-06 02:48:38', '2026-02-06 02:48:38'),
(15, 119, '2026-02-09 04:03:03', '2026-02-09 04:03:03'),
(16, 120, '2026-03-02 04:21:51', '2026-03-02 04:21:51'),
(17, 122, '2026-03-08 05:11:16', '2026-03-08 05:11:16');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `cart_items`
--

CREATE TABLE `cart_items` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `product_id` bigint(20) UNSIGNED NOT NULL,
  `flash_sale_id` bigint(20) UNSIGNED DEFAULT NULL,
  `flash_price` decimal(12,2) DEFAULT NULL,
  `quantity` int(11) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `cart_items`
--

INSERT INTO `cart_items` (`id`, `user_id`, `product_id`, `flash_sale_id`, `flash_price`, `quantity`, `created_at`, `updated_at`) VALUES
(33, 8, 53, NULL, NULL, 1, '2026-01-08 03:06:34', '2026-01-08 03:06:34'),
(34, 3, 80, NULL, NULL, 1, '2026-01-08 03:08:55', '2026-01-08 03:08:55'),
(35, 9, 80, NULL, NULL, 1, '2026-01-08 03:29:57', '2026-01-08 03:29:57'),
(40, 12, 81, NULL, NULL, 1, '2026-01-08 04:34:45', '2026-01-08 04:34:45'),
(44, 119, 41, NULL, NULL, 1, '2026-03-01 06:34:16', '2026-03-01 06:34:16'),
(63, 1, 109, NULL, NULL, 1, '2026-03-08 13:37:20', '2026-03-08 13:37:20'),
(64, 120, 109, NULL, NULL, 1, '2026-03-08 13:43:24', '2026-03-08 13:43:24');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `categories`
--

CREATE TABLE `categories` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `categories`
--

INSERT INTO `categories` (`id`, `name`, `slug`, `description`, `image`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'Laptop Gaming', 'laptop-gaming', 'Laptop chuyên game với hiệu năng mạnh mẽ', 'categories/u3ljPOfBGnDEMxPBJ9rqZbSRE46TG9gW1PbDymly.png', 1, '2025-12-24 00:41:26', '2026-02-28 04:38:28'),
(2, 'Laptop Văn Phòng', 'laptop-van-phong', 'Laptop phù hợp cho công việc văn phòng', 'categories/q2qy1NqsyY3hd7Ilb1vWYMvnWghPOcH3vkkbMBd3.jpg', 1, '2025-12-24 00:41:26', '2026-02-28 04:39:24'),
(3, 'Laptop Đồ Họa', 'laptop-do-hoa', 'Laptop cho thiết kế đồ họa và sáng tạo nội dung', 'categories/OyxY2qC2Oig3WvLmda6KhlUnYgsmjWi97uUQRIEL.jpg', 1, '2025-12-24 00:41:26', '2026-02-28 04:40:41'),
(5, 'RAM', 'ram', 'Bộ nhớ RAM cho laptop', 'categories/e1xvk47auFLLubQiptWOAlOBsvHWBcIKRpJSCVuV.jpg', 1, '2025-12-24 00:41:26', '2026-02-28 04:41:22'),
(6, 'SSD', 'ssd', 'Ổ cứng SSD tốc độ cao', 'categories/niQZSzDQU0ZPe1d1k9NdLehFz5nCmb4sPMKhFgOT.jpg', 1, '2025-12-24 00:41:26', '2026-02-28 04:41:52'),
(7, 'Phụ Kiện', 'phu-kien', 'Phụ kiện laptop: chuột, bàn phím, túi xách...', 'categories/DLTr7WLzNrRUTmMEp8I1xRfke7mltPqtmGTNzOup.jpg', 1, '2025-12-24 00:41:26', '2026-02-28 04:42:50'),
(8, 'Laptop', 'laptop', 'Laptop các loại', 'categories/qJ73AemTsU6aYHbk0roAoaGRAGZiv7kmM3HuU61n.jpg', 1, '2025-12-24 21:31:29', '2026-02-28 04:36:57');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `contacts`
--

CREATE TABLE `contacts` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `phone` varchar(255) DEFAULT NULL,
  `subject` varchar(255) NOT NULL,
  `message` text NOT NULL,
  `status` enum('unread','read','replied') NOT NULL DEFAULT 'unread',
  `read_at` timestamp NULL DEFAULT NULL,
  `replied_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `contacts`
--

INSERT INTO `contacts` (`id`, `name`, `email`, `phone`, `subject`, `message`, `status`, `read_at`, `replied_at`, `created_at`, `updated_at`) VALUES
(4, 'Đặng Ánh', 'anhd27695@gmail.com', '0914247775', 'đơn hàng', 'giao nhanh cho tôi', 'replied', NULL, NULL, '2026-03-07 15:17:08', '2026-03-07 15:19:41'),
(7, 'Đặng Ánh', 'anhd27695@gmail.com', '0914247775', 'laptop', 'đã nhận được hàng', 'replied', NULL, '2026-03-07 15:27:07', '2026-03-07 15:25:51', '2026-03-07 15:27:07'),
(14, 'Đặng Ánh', 'anhd27695@gmail.com', '0914247775', 'đơn hàng', 'đã nhận hàng', 'replied', NULL, '2026-03-07 16:00:29', '2026-03-07 15:59:57', '2026-03-07 16:00:29');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `contact_messages`
--

CREATE TABLE `contact_messages` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `uuid` varchar(255) NOT NULL,
  `connection` text NOT NULL,
  `queue` text NOT NULL,
  `payload` longtext NOT NULL,
  `exception` longtext NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `flash_sales`
--

CREATE TABLE `flash_sales` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `start_at` datetime NOT NULL,
  `end_at` datetime NOT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `banner_image` varchar(255) DEFAULT NULL,
  `max_discount_percentage` int(11) NOT NULL DEFAULT 70,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `flash_sales`
--

INSERT INTO `flash_sales` (`id`, `name`, `description`, `start_at`, `end_at`, `is_active`, `banner_image`, `max_discount_percentage`, `created_at`, `updated_at`) VALUES
(1, 'Flash sale tháng 3', 'máy tính giá rẻ', '2026-03-08 19:00:00', '2026-03-09 19:00:00', 1, 'flash-sales/CwxfFXuHeiZ92kuLzmNW8zXftc8rX66VY6PZ4FY3.png', 70, '2026-03-08 05:39:26', '2026-03-08 12:16:18');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `flash_sale_products`
--

CREATE TABLE `flash_sale_products` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `flash_sale_id` bigint(20) UNSIGNED NOT NULL,
  `product_id` bigint(20) UNSIGNED NOT NULL,
  `original_price` decimal(12,2) NOT NULL,
  `flash_price` decimal(12,2) NOT NULL,
  `discount_percentage` int(11) NOT NULL,
  `stock_quantity` int(11) NOT NULL,
  `sold_quantity` int(11) NOT NULL DEFAULT 0,
  `priority` int(11) NOT NULL DEFAULT 0,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `flash_sale_products`
--

INSERT INTO `flash_sale_products` (`id`, `flash_sale_id`, `product_id`, `original_price`, `flash_price`, `discount_percentage`, `stock_quantity`, `sold_quantity`, `priority`, `is_active`, `created_at`, `updated_at`) VALUES
(3, 1, 41, 15990000.00, 10900000.00, 31, 5, 0, 1, 1, '2026-03-08 11:55:47', '2026-03-08 11:55:47'),
(4, 1, 55, 38990000.00, 30000000.00, 23, 5, 1, 2, 1, '2026-03-08 12:03:48', '2026-03-08 12:34:32'),
(5, 1, 53, 42990000.00, 32000000.00, 25, 5, 1, 3, 1, '2026-03-08 12:16:54', '2026-03-08 12:26:37'),
(6, 1, 54, 28990000.00, 20000000.00, 31, 5, 0, 4, 1, '2026-03-08 12:17:15', '2026-03-08 12:17:15');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `migrations`
--

CREATE TABLE `migrations` (
  `id` int(10) UNSIGNED NOT NULL,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '2014_10_12_000000_create_users_table', 1),
(2, '2014_10_12_100000_create_password_resets_table', 1),
(3, '2019_08_19_000000_create_failed_jobs_table', 1),
(4, '2019_12_14_000001_create_personal_access_tokens_table', 1),
(5, '2025_12_24_071712_add_fields_to_users_table', 1),
(6, '2025_12_24_071715_create_categories_table', 1),
(7, '2025_12_24_071718_create_brands_table', 1),
(8, '2025_12_24_071721_create_products_table', 1),
(9, '2025_12_24_071724_create_product_images_table', 1),
(10, '2025_12_24_071727_create_carts_table', 1),
(11, '2025_12_24_071730_create_cart_items_table', 1),
(12, '2025_12_24_071733_create_orders_table', 1),
(13, '2025_12_24_071736_create_order_items_table', 1),
(14, '2025_12_24_071739_create_reviews_table', 1),
(15, '2025_12_24_101345_add_user_id_to_cart_items_table', 2),
(16, '2025_12_25_014515_remove_price_from_cart_items_table', 3),
(17, '2025_12_25_024347_make_shipping_postal_code_nullable_in_orders_table', 4),
(18, '2025_12_26_083511_create_vouchers_table', 5),
(19, '2025_12_26_091018_add_voucher_code_to_orders_table', 6),
(20, '2025_12_26_191200_update_payment_method_enum_in_orders_table', 7),
(21, '2025_12_26_205300_add_google_id_to_users_table', 8),
(22, '2025_12_27_121555_create_wishlists_table', 9),
(23, '2025_12_27_123501_create_newsletter_subscriptions_table', 10),
(24, '2025_12_28_205833_create_contact_messages_table', 11),
(25, '2025_12_28_210014_create_contacts_table', 11),
(26, '2025_12_29_182856_create_notifications_table', 12),
(27, '2025_12_29_192324_add_loyalty_points_to_users_table', 13),
(28, '2025_12_29_192401_add_points_to_users_table', 13),
(29, '2026_01_10_172159_create_product_variants_table', 14),
(30, '2026_01_10_172226_create_product_variant_images_table', 14),
(31, '2026_02_05_221714_add_user_id_to_vouchers_table', 15),
(33, '2026_03_02_add_completed_status_to_orders', 16),
(34, '2026_03_07_222216_add_replied_at_to_contacts_table', 17),
(35, '2026_03_07_224316_add_contact_id_to_notifications_table', 18),
(36, '2026_03_08_010646_add_combo_discount_to_orders_table', 19),
(37, '2026_03_08_create_flash_sales_table', 20),
(38, '2026_03_08_120000_add_flash_fields_to_cart_items_and_order_items', 21);

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `newsletter_subscriptions`
--

CREATE TABLE `newsletter_subscriptions` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `email` varchar(255) NOT NULL,
  `name` varchar(255) DEFAULT NULL,
  `status` enum('active','unsubscribed') NOT NULL DEFAULT 'active',
  `preferences` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`preferences`)),
  `unsubscribe_token` varchar(32) NOT NULL,
  `subscribed_at` timestamp NULL DEFAULT NULL,
  `unsubscribed_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `newsletter_subscriptions`
--

INSERT INTO `newsletter_subscriptions` (`id`, `email`, `name`, `status`, `preferences`, `unsubscribe_token`, `subscribed_at`, `unsubscribed_at`, `created_at`, `updated_at`) VALUES
(2, 'bui464640@gmail.com', NULL, 'active', NULL, 'k50Uy6FdFYhjQBsBgzVyKkSTsizcAcHc', '2025-12-27 05:41:57', NULL, '2025-12-27 05:41:57', '2025-12-27 05:41:57'),
(3, 'cetil74945@cucadas.com', NULL, 'active', NULL, 'nFKsALlu7u57WQUmgv3bQ7sgqQI3po85', '2026-01-08 02:55:35', NULL, '2026-01-08 02:55:35', '2026-01-08 02:55:35'),
(4, 'xotad59250@gavrom.com', NULL, 'active', NULL, 'yp6Nrv6IYWmknRNV9uomvpV1AGMpz9Zd', '2026-01-08 03:05:13', NULL, '2026-01-08 03:05:13', '2026-01-08 03:05:13'),
(5, 'pevoyew604@dubokutv.com', NULL, 'active', NULL, 'cTteZpXX07aQ0fkOTPM6ebFvysvS540y', '2026-01-08 03:28:43', NULL, '2026-01-08 03:28:43', '2026-01-08 03:28:43'),
(6, 'gotije4543@cameltok.com', NULL, 'active', NULL, 'tGx89QW2SLIyIHULYvkYfhhMaBhPRTe6', '2026-01-08 04:34:23', NULL, '2026-01-08 04:34:23', '2026-01-08 04:34:23');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `notifications`
--

CREATE TABLE `notifications` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `contact_id` bigint(20) UNSIGNED DEFAULT NULL,
  `type` varchar(255) NOT NULL,
  `title` varchar(255) NOT NULL,
  `message` text NOT NULL,
  `link` varchar(255) DEFAULT NULL,
  `icon` varchar(255) NOT NULL DEFAULT '?',
  `is_read` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `notifications`
--

INSERT INTO `notifications` (`id`, `user_id`, `contact_id`, `type`, `title`, `message`, `link`, `icon`, `is_read`, `created_at`, `updated_at`) VALUES
(1, 2, NULL, 'promotion', 'heloooo', 'chao các cháu', NULL, '?', 1, '2025-12-29 11:42:51', '2026-01-08 04:38:54'),
(2, 3, NULL, 'promotion', 'heloooo', 'chao các cháu', NULL, '?', 1, '2025-12-29 11:42:51', '2025-12-29 11:44:59'),
(3, 4, NULL, 'promotion', 'heloooo', 'chao các cháu', NULL, '?', 0, '2025-12-29 11:42:51', '2025-12-29 11:42:51'),
(4, 3, NULL, 'points', '? Bạn nhận được 10 điểm!', 'Tích điểm từ đơn hàng 2.390.000₫', 'http://127.0.0.1:8000/profile', '⭐', 1, '2026-01-08 03:17:14', '2026-01-08 03:24:10'),
(5, 9, NULL, 'points', '? Bạn nhận được 10 điểm!', 'Tích điểm từ đơn hàng 2.311.000₫', 'http://127.0.0.1:8000/profile', '⭐', 1, '2026-01-08 03:30:19', '2026-01-08 03:35:14'),
(9, 11, NULL, 'points', '? Bạn nhận được 25 điểm!', 'Tích điểm từ đơn hàng 43.011.000₫', 'http://127.0.0.1:8000/profile', '⭐', 0, '2026-01-08 04:16:57', '2026-01-08 04:16:57'),
(10, 11, NULL, 'points', '? Bạn nhận được 10 điểm!', 'Tích điểm từ đơn hàng 5.590.000₫', 'http://127.0.0.1:8000/profile', '⭐', 0, '2026-01-08 04:25:56', '2026-01-08 04:25:56'),
(11, 12, NULL, 'points', '? Bạn nhận được 10 điểm!', 'Tích điểm từ đơn hàng 671.000₫', 'http://localhost:8000/profile', '⭐', 0, '2026-01-08 04:32:54', '2026-01-08 04:32:54'),
(12, 2, NULL, 'announcement', 'thông báo', 'test12312312', NULL, '?', 1, '2026-01-08 04:38:06', '2026-01-08 04:38:54'),
(13, 1, NULL, 'points', '? Bạn nhận được 10 điểm!', 'Tích điểm từ đơn hàng 6.511.000₫', 'http://127.0.0.1:8000/profile', '⭐', 0, '2026-01-18 04:49:56', '2026-01-18 04:49:56'),
(14, 111, NULL, 'points', '⚠️ Điểm thưởng đã được điều chỉnh', 'Admin đã cập nhật điểm thưởng của bạn', 'http://127.0.0.1:8000/profile', '⭐', 0, '2026-02-05 14:30:50', '2026-02-05 14:30:50'),
(15, 117, NULL, 'points', '? Bạn nhận được điểm thưởng!', 'Admin đã cập nhật điểm thưởng của bạn', 'http://127.0.0.1:8000/profile', '⭐', 0, '2026-02-05 15:12:47', '2026-02-05 15:12:47'),
(16, 117, NULL, 'points_exchange', '? Đổi điểm thành công!', 'Bạn đã đổi 20 điểm lấy 1 lượt quay Vòng quay may mắn!', 'http://127.0.0.1:8000/lucky-wheel', '?', 0, '2026-02-05 15:13:19', '2026-02-05 15:13:19'),
(17, 117, NULL, 'points_exchange', '? Đổi điểm thành công!', 'Bạn đã đổi 20 điểm lấy 1 lượt quay Vòng quay may mắn!', 'http://127.0.0.1:8000/lucky-wheel', '?', 0, '2026-02-05 15:29:50', '2026-02-05 15:29:50'),
(18, 118, NULL, 'points', '? Bạn nhận được điểm thưởng!', 'Admin đã cập nhật điểm thưởng của bạn', 'http://127.0.0.1:8000/profile', '⭐', 0, '2026-02-06 02:49:36', '2026-02-06 02:49:36'),
(19, 118, NULL, 'points_exchange', '? Đổi điểm thành công!', 'Bạn đã đổi 20 điểm lấy 1 lượt quay Vòng quay may mắn!', 'http://127.0.0.1:8000/lucky-wheel', '?', 0, '2026-02-06 02:52:13', '2026-02-06 02:52:13'),
(20, 118, NULL, 'points_exchange', '? Đổi điểm thành công!', 'Bạn đã đổi 20 điểm lấy 1 lượt quay Vòng quay may mắn!', 'http://127.0.0.1:8000/lucky-wheel', '?', 0, '2026-02-06 02:55:12', '2026-02-06 02:55:12'),
(21, 118, NULL, 'points_exchange', '? Đổi điểm thành công!', 'Bạn đã đổi 20 điểm lấy 1 lượt quay Vòng quay may mắn!', 'http://127.0.0.1:8000/lucky-wheel', '?', 0, '2026-02-06 02:56:32', '2026-02-06 02:56:32'),
(22, 118, NULL, 'points_exchange', '? Đổi điểm thành công!', 'Bạn đã đổi 20 điểm lấy 1 lượt quay Vòng quay may mắn!', 'http://127.0.0.1:8000/lucky-wheel', '?', 0, '2026-02-06 02:56:43', '2026-02-06 02:56:43'),
(23, 118, NULL, 'points_exchange', '? Đổi điểm thành công!', 'Bạn đã đổi 20 điểm lấy 1 lượt quay Vòng quay may mắn!', 'http://127.0.0.1:8000/lucky-wheel', '?', 0, '2026-02-06 02:56:59', '2026-02-06 02:56:59'),
(24, 118, NULL, 'points_exchange', '? Đổi điểm thành công!', 'Bạn đã đổi 20 điểm lấy 1 lượt quay Vòng quay may mắn!', 'http://127.0.0.1:8000/lucky-wheel', '?', 0, '2026-02-06 02:57:16', '2026-02-06 02:57:16'),
(25, 118, NULL, 'points_exchange', '? Đổi điểm thành công!', 'Bạn đã đổi 20 điểm lấy 1 lượt quay Vòng quay may mắn!', 'http://127.0.0.1:8000/lucky-wheel', '?', 0, '2026-02-06 03:01:24', '2026-02-06 03:01:24'),
(26, 119, NULL, 'points', '🎁 Bạn nhận được 25 điểm!', 'Tích điểm từ đơn hàng 38.511.000₫', 'http://127.0.0.1:8000/profile', '⭐', 0, '2026-03-01 05:28:17', '2026-03-01 05:28:17'),
(27, 119, NULL, 'points', '🎁 Bạn nhận được 15 điểm!', 'Tích điểm từ đơn hàng 16.090.000₫', 'http://127.0.0.1:8000/profile', '⭐', 0, '2026-03-01 06:34:59', '2026-03-01 06:34:59'),
(28, 1, NULL, 'points', '🎁 Bạn nhận được 10 điểm!', 'Tích điểm từ đơn hàng 390.000₫', 'http://127.0.0.1:8000/profile', '⭐', 0, '2026-03-02 04:17:58', '2026-03-02 04:17:58'),
(29, 120, NULL, 'points', '🎁 Bạn nhận được 15 điểm!', 'Tích điểm từ đơn hàng 16.090.000₫', 'http://127.0.0.1:8000/profile', '⭐', 0, '2026-03-02 04:23:27', '2026-03-02 04:23:27'),
(30, 120, NULL, 'points', '🎁 Bạn nhận được 25 điểm!', 'Tích điểm từ đơn hàng 40.090.000₫', 'http://localhost:8000/profile', '⭐', 0, '2026-03-02 04:26:00', '2026-03-02 04:26:00'),
(31, 120, NULL, 'points_exchange', '🎰 Đổi điểm thành công!', 'Bạn đã đổi 20 điểm lấy 1 lượt quay Vòng quay may mắn!', 'http://127.0.0.1:8000/lucky-wheel', '🎁', 0, '2026-03-02 04:30:30', '2026-03-02 04:30:30'),
(32, 120, NULL, 'order_completed', '✅ Đơn hàng hoàn tất', 'Bạn đã xác nhận nhận hàng cho đơn hàng #ORD20260302C13427. Cảm ơn bạn đã mua sắm!', 'http://127.0.0.1:8000/orders/359', '✅', 0, '2026-03-02 04:43:15', '2026-03-02 04:43:15'),
(33, 120, NULL, 'order_completed', '✅ Đơn hàng hoàn tất', 'Bạn đã xác nhận nhận hàng cho đơn hàng #ORD20260302C9D83E. Cảm ơn bạn đã mua sắm!', 'http://127.0.0.1:8000/orders/358', '✅', 0, '2026-03-02 04:43:37', '2026-03-02 04:43:37'),
(34, 120, NULL, 'lucky_spin', '🎉 Bạn nhận được 1 lượt quay!', 'Chúc mừng! Đơn hàng 161.100.000₫ của bạn đã nhận được 1 lượt quay Vòng quay may mắn! Nhanh tay vào quay để nhận phần thưởng hấp dẫn.', 'http://127.0.0.1:8000/lucky-wheel', '🎰', 0, '2026-03-07 14:36:58', '2026-03-07 14:36:58'),
(35, 120, NULL, 'points', '🎁 Bạn nhận được 25 điểm!', 'Tích điểm từ đơn hàng 161.100.000₫', 'http://127.0.0.1:8000/profile', '⭐', 0, '2026-03-07 14:36:58', '2026-03-07 14:36:58'),
(36, 120, NULL, 'delivery_notification', '📦 Đơn hàng của bạn đã giao', 'Đơn hàng #ORD2026030786B466 đã được giao. Vui lòng xác nhận nhận hàng để hoàn tất đơn hàng.', 'http://127.0.0.1:8000/orders/360', '📦', 0, '2026-03-07 14:38:35', '2026-03-07 14:38:35'),
(37, 1, NULL, 'payment_confirmed', '💰 Khách hàng đã thanh toán COD', 'Khách hàng đã xác nhận thanh toán cho đơn hàng #ORD2026030786B466 (161.100.000₫). Vui lòng xác nhận đã nhận tiền.', 'http://127.0.0.1:8000/admin/orders/360', '💰', 0, '2026-03-07 14:47:12', '2026-03-07 14:47:12'),
(38, 120, NULL, 'order_completed', '✅ Đơn hàng hoàn tất', 'Bạn đã xác nhận nhận hàng cho đơn hàng #ORD2026030786B466. Cảm ơn bạn đã mua sắm!', 'http://127.0.0.1:8000/orders/360', '✅', 0, '2026-03-07 14:47:21', '2026-03-07 14:47:21'),
(39, 120, NULL, 'payment_received', '✅ Thanh toán COD đã được xác nhận', 'Admin đã xác nhận nhận tiền cho đơn hàng #ORD2026030786B466 (161.100.000₫). Cảm ơn bạn đã thanh toán!', 'http://127.0.0.1:8000/orders/360', '✅', 0, '2026-03-07 15:08:00', '2026-03-07 15:08:00'),
(40, 120, NULL, 'lucky_spin', '🎉 Bạn nhận được 1 lượt quay!', 'Chúc mừng! Đơn hàng 161.100.000₫ của bạn đã nhận được 1 lượt quay Vòng quay may mắn! Nhanh tay vào quay để nhận phần thưởng hấp dẫn.', 'http://127.0.0.1:8000/lucky-wheel', '🎰', 0, '2026-03-07 15:10:54', '2026-03-07 15:10:54'),
(41, 120, NULL, 'points', '🎁 Bạn nhận được 25 điểm!', 'Tích điểm từ đơn hàng 161.100.000₫', 'http://127.0.0.1:8000/profile', '⭐', 0, '2026-03-07 15:10:54', '2026-03-07 15:10:54'),
(42, 120, NULL, 'delivery_notification', '📦 Đơn hàng của bạn đã giao', 'Đơn hàng #ORD20260307234893 đã được giao. Vui lòng xác nhận nhận hàng để hoàn tất đơn hàng.', 'http://localhost:8000/orders/361', '📦', 0, '2026-03-07 15:24:03', '2026-03-07 15:24:03'),
(43, 120, NULL, 'points_exchange', '🎰 Đổi điểm thành công!', 'Bạn đã đổi 20 điểm lấy 1 lượt quay Vòng quay may mắn!', 'http://127.0.0.1:8000/lucky-wheel', '🎁', 0, '2026-03-07 15:24:45', '2026-03-07 15:24:45'),
(44, 120, NULL, 'order_completed', '✅ Đơn hàng hoàn tất', 'Bạn đã xác nhận nhận hàng cho đơn hàng #ORD20260307234893. Cảm ơn bạn đã mua sắm!', 'http://127.0.0.1:8000/orders/361', '✅', 0, '2026-03-07 15:25:14', '2026-03-07 15:25:14'),
(46, 1, NULL, 'contact_reply', '📧 Phản hồi từ NextTech', 'Admin đã trả lời tin nhắn liên hệ của bạn: \"Test Contact History\". Cảm ơn bạn đã liên hệ. Chúng tôi sẽ phản hồi sớm!', 'http://localhost/contact', '📧', 0, '2026-03-07 15:40:14', '2026-03-07 15:40:14'),
(47, 1, NULL, 'contact_reply', '📧 Phản hồi từ NextTech', 'Admin đã trả lời tin nhắn liên hệ của bạn: \"Test Contact History 2\". Cảm ơn bạn đã liên hệ. Chúng tôi sẽ phản hồi sớm!', 'http://localhost/contact', '📧', 0, '2026-03-07 15:42:30', '2026-03-07 15:42:30'),
(48, 1, NULL, 'contact_reply', '📧 Phản hồi từ NextTech', 'Admin đã trả lời tin nhắn liên hệ của bạn: \"Test Contact History 2\". Cảm ơn bạn đã liên hệ. Chúng tôi sẽ phản hồi sớm!', 'http://localhost/contact', '📧', 0, '2026-03-07 15:42:39', '2026-03-07 15:42:39'),
(51, 120, 14, 'contact_reply', '📧 Phản hồi từ NextTech', 'Admin đã trả lời tin nhắn liên hệ của bạn: \"đơn hàng\". cảm ơn bạn', 'http://127.0.0.1:8000/contact', '📧', 0, '2026-03-07 16:00:29', '2026-03-07 16:00:29'),
(52, 120, NULL, 'points', '🎁 Bạn nhận được 25 điểm!', 'Tích điểm từ đơn hàng 43.011.000₫', 'http://127.0.0.1:8000/profile', '⭐', 0, '2026-03-08 12:26:37', '2026-03-08 12:26:37'),
(53, 120, NULL, 'points', '🎁 Bạn nhận được 15 điểm!', 'Tích điểm từ đơn hàng 16.011.000₫', 'http://127.0.0.1:8000/profile', '⭐', 0, '2026-03-08 12:30:58', '2026-03-08 12:30:58'),
(54, 120, NULL, 'points', '🎁 Bạn nhận được 15 điểm!', 'Tích điểm từ đơn hàng 16.040.000₫', 'http://127.0.0.1:8000/profile', '⭐', 0, '2026-03-08 12:32:07', '2026-03-08 12:32:07'),
(55, 1, NULL, 'points', '🎁 Bạn nhận được 25 điểm!', 'Tích điểm từ đơn hàng 38.990.000₫', 'http://localhost:8000/profile', '⭐', 0, '2026-03-08 12:34:32', '2026-03-08 12:34:32'),
(56, 120, NULL, 'delivery_notification', '📦 Đơn hàng của bạn đã giao', 'Đơn hàng #ORD20260308AD2967 đã được giao. Vui lòng xác nhận nhận hàng để hoàn tất đơn hàng.', 'http://localhost:8000/orders/364', '📦', 0, '2026-03-08 12:40:40', '2026-03-08 12:40:40'),
(57, 1, NULL, 'points', '🎁 Bạn nhận được 25 điểm!', 'Tích điểm từ đơn hàng 42.990.000₫', 'http://localhost:8000/profile', '⭐', 0, '2026-03-08 12:45:08', '2026-03-08 12:45:08'),
(58, 1, NULL, 'points', '🎁 Bạn nhận được 25 điểm!', 'Tích điểm từ đơn hàng 38.990.000₫', 'http://localhost:8000/profile', '⭐', 0, '2026-03-08 12:57:36', '2026-03-08 12:57:36'),
(59, 1, NULL, 'points', '🎁 Bạn nhận được 15 điểm!', 'Tích điểm từ đơn hàng 17.990.000₫', 'http://localhost:8000/profile', '⭐', 0, '2026-03-08 13:01:57', '2026-03-08 13:01:57'),
(60, 1, NULL, 'points', '🎁 Bạn nhận được 15 điểm!', 'Tích điểm từ đơn hàng 17.990.000₫', 'http://localhost:8000/profile', '⭐', 0, '2026-03-08 13:03:44', '2026-03-08 13:03:44'),
(61, 1, NULL, 'points', '🎁 Bạn nhận được 15 điểm!', 'Tích điểm từ đơn hàng 17.990.000₫', 'http://localhost:8000/profile', '⭐', 0, '2026-03-08 13:05:53', '2026-03-08 13:05:53'),
(62, 1, NULL, 'points', '🎁 Bạn nhận được 15 điểm!', 'Tích điểm từ đơn hàng 17.990.000₫', 'http://localhost:8000/profile', '⭐', 0, '2026-03-08 13:10:49', '2026-03-08 13:10:49'),
(63, 1, NULL, 'points', '🎁 Bạn nhận được 25 điểm!', 'Tích điểm từ đơn hàng 42.990.000₫', 'http://localhost:8000/profile', '⭐', 0, '2026-03-08 13:11:17', '2026-03-08 13:11:17'),
(64, 1, NULL, 'points', '🎁 Bạn nhận được 10 điểm!', 'Tích điểm từ đơn hàng 371.000₫', 'http://localhost:8000/profile', '⭐', 0, '2026-03-08 13:38:45', '2026-03-08 13:38:45'),
(65, 120, NULL, 'points', '🎁 Bạn nhận được 10 điểm!', 'Tích điểm từ đơn hàng 371.000₫', 'http://127.0.0.1:8000/profile', '⭐', 0, '2026-03-08 13:43:47', '2026-03-08 13:43:47');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `orders`
--

CREATE TABLE `orders` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `order_number` varchar(255) NOT NULL,
  `customer_name` varchar(255) NOT NULL,
  `customer_email` varchar(255) NOT NULL,
  `customer_phone` varchar(255) NOT NULL,
  `shipping_address` text NOT NULL,
  `shipping_city` varchar(255) NOT NULL,
  `subtotal` decimal(12,2) NOT NULL,
  `shipping_cost` decimal(12,2) NOT NULL DEFAULT 0.00,
  `tax` decimal(12,2) NOT NULL DEFAULT 0.00,
  `discount` decimal(12,2) NOT NULL DEFAULT 0.00,
  `combo_discount` decimal(12,2) NOT NULL DEFAULT 0.00,
  `voucher_code` varchar(255) DEFAULT NULL,
  `total` decimal(12,2) NOT NULL,
  `payment_method` enum('cod','bank_transfer','credit_card','momo','zalopay','vnpay') NOT NULL DEFAULT 'cod',
  `payment_status` enum('pending','paid','failed','refunded') NOT NULL DEFAULT 'pending',
  `status` enum('pending','processing','shipped','delivered','completed','cancelled') NOT NULL DEFAULT 'pending',
  `notes` text DEFAULT NULL,
  `paid_at` timestamp NULL DEFAULT NULL,
  `shipped_at` timestamp NULL DEFAULT NULL,
  `delivered_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `orders`
--

INSERT INTO `orders` (`id`, `user_id`, `order_number`, `customer_name`, `customer_email`, `customer_phone`, `shipping_address`, `shipping_city`, `subtotal`, `shipping_cost`, `tax`, `discount`, `combo_discount`, `voucher_code`, `total`, `payment_method`, `payment_status`, `status`, `notes`, `paid_at`, `shipped_at`, `delivered_at`, `created_at`, `updated_at`) VALUES
(1, 3, 'ORD202512253A50AB', 'test', 'test@gmail.com', '0345734212', 'ytugh', 'jghjghj', 37000000.00, 0.00, 0.00, 0.00, 0.00, NULL, 37000000.00, 'momo', 'pending', 'cancelled', NULL, NULL, NULL, NULL, '2025-12-24 19:46:45', '2025-12-24 19:48:04'),
(2, 3, 'ORD2025122536EF6A', 'test', 'test@gmail.com', '0345734212', 'sadasd', 'sadasdas', 16000000.00, 0.00, 0.00, 0.00, 0.00, NULL, 16000000.00, 'momo', 'pending', 'pending', NULL, NULL, NULL, NULL, '2025-12-24 19:51:39', '2025-12-24 19:51:39'),
(3, 3, 'ORD20251225802C66', 'test', 'test@gmail.com', '0345734212', 'gfhfgh', 'fghfgh', 16000000.00, 0.00, 0.00, 0.00, 0.00, NULL, 16000000.00, 'momo', 'pending', 'pending', NULL, NULL, NULL, NULL, '2025-12-24 19:56:20', '2025-12-24 19:56:20'),
(4, 3, 'ORD20251225B6922E', 'test', 'test@gmail.com', '0345734212', 'sadasd', 'ádasda', 27000000.00, 0.00, 0.00, 0.00, 0.00, NULL, 27000000.00, 'momo', 'pending', 'pending', NULL, NULL, NULL, NULL, '2025-12-24 20:01:19', '2025-12-24 20:01:19'),
(5, 3, 'ORD20251225C14F70', 'test', 'test@gmail.com', '0345734212', 'sadasda', 'ádasdas', 16000000.00, 0.00, 0.00, 0.00, 0.00, NULL, 16000000.00, 'momo', 'pending', 'pending', NULL, NULL, NULL, NULL, '2025-12-24 20:02:57', '2025-12-24 20:02:57'),
(6, 3, 'ORD202512258C856A', 'test', 'test@gmail.com', '0345734212', 'iopiop', 'oipiop', 16000000.00, 0.00, 0.00, 0.00, 0.00, NULL, 16000000.00, 'momo', 'pending', 'pending', NULL, NULL, NULL, NULL, '2025-12-24 20:08:45', '2025-12-24 20:08:45'),
(7, 3, 'ORD20251225EB51BA', 'test', 'test@gmail.com', '0345734212', 'dfgdfg', 'dfgdfgd', 27000000.00, 0.00, 0.00, 0.00, 0.00, NULL, 27000000.00, 'momo', 'pending', 'pending', '\nMoMo RequestID: 1766632187 | Type: qr', NULL, NULL, NULL, '2025-12-24 20:09:47', '2025-12-24 20:09:49'),
(8, 3, 'ORD20251225B68BAA', 'test', 'test@gmail.com', '0345734212', 'sdfsdf', 'sdfsdf', 16000000.00, 0.00, 0.00, 0.00, 0.00, NULL, 16000000.00, 'momo', 'paid', 'delivered', '\nMoMo RequestID: 1766632220 | Type: atm', '2025-12-24 20:11:44', NULL, NULL, '2025-12-24 20:10:20', '2025-12-26 00:00:03'),
(9, 3, 'ORD20251225AABBD2', 'test', 'test@gmail.com', '0345734212', 'sadasd', 'ádasd', 27000000.00, 0.00, 0.00, 0.00, 0.00, NULL, 27000000.00, 'momo', 'pending', 'delivered', '\nMoMo RequestID: 1766632330 | Type: atm', NULL, NULL, NULL, '2025-12-24 20:12:10', '2025-12-26 00:00:17'),
(10, 3, 'ORD202512254F62A7', 'test', 'test@gmail.com', '0345734212', 'bmnbn', 'nbmbnmbn', 29000000.00, 0.00, 0.00, 0.00, 0.00, NULL, 29000000.00, 'cod', 'pending', 'cancelled', NULL, NULL, NULL, NULL, '2025-12-24 20:16:26', '2025-12-24 20:16:32'),
(11, 1, 'ORD20251226FD8C0F', 'Admin', 'admin@nexttech.com', '0123456789', '123 Admin Street', 'Hanoi', 42990000.00, 0.00, 0.00, 0.00, 0.00, NULL, 42990000.00, 'cod', 'pending', 'pending', NULL, NULL, NULL, NULL, '2025-12-26 01:33:31', '2025-12-26 01:33:31'),
(12, 1, 'ORD20251226F7C993', 'Admin', 'admin@nexttech.com', '0123456789', '123 Admin Street', 'Hanoi', 42990000.00, 0.00, 0.00, 0.00, 0.00, NULL, 42990000.00, 'cod', 'pending', 'cancelled', NULL, NULL, NULL, NULL, '2025-12-26 02:16:44', '2025-12-26 02:16:51'),
(13, 1, 'ORD202512264A62DD', 'Admin', 'admin@nexttech.com', '0123456789', '123 Admin Street', 'Hanoi', 85980000.00, 0.00, 0.00, 0.00, 0.00, NULL, 85980000.00, 'cod', 'pending', 'cancelled', NULL, NULL, NULL, NULL, '2025-12-26 02:17:05', '2025-12-26 02:17:42'),
(14, 1, 'ORD20251226B834F5', 'Admin', 'admin@nexttech.com', '0123456789', '123 Admin Street', 'Hanoi', 42990000.00, 0.00, 0.00, 0.00, 0.00, NULL, 42990000.00, 'cod', 'pending', 'cancelled', NULL, NULL, NULL, NULL, '2025-12-26 02:25:45', '2025-12-26 02:25:51'),
(15, 1, 'ORD20251226E4671A', 'Admin', 'admin@nexttech.com', '0123456789', '123 Admin Street', 'Hanoi', 42990000.00, 0.00, 0.00, 0.00, 0.00, NULL, 42990000.00, 'cod', 'pending', 'cancelled', NULL, NULL, NULL, NULL, '2025-12-26 02:26:09', '2025-12-26 02:26:27'),
(16, 1, 'ORD202512264F28A8', 'Admin', 'admin@nexttech.com', '0123456789', '123 Admin Street', 'Hanoi', 42990000.00, 0.00, 0.00, 0.00, 0.00, NULL, 42990000.00, 'cod', 'pending', 'cancelled', NULL, NULL, NULL, NULL, '2025-12-26 02:35:59', '2025-12-26 02:36:02'),
(17, 1, 'ORD20251226DB699F', 'Admin', 'admin@nexttech.com', '0123456789', '123 Admin Street', 'Hanoi', 42990000.00, 0.00, 0.00, 0.00, 0.00, NULL, 42990000.00, 'momo', 'pending', 'pending', '\nMoMo RequestID: 1766741788 | Type: qr', NULL, NULL, NULL, '2025-12-26 02:36:28', '2025-12-26 02:36:30'),
(18, 1, 'ORD20251226ACA385', 'Admin', 'admin@nexttech.com', '0123456789', '123 Admin Street', 'Hanoi', 42990000.00, 0.00, 0.00, 0.00, 0.00, NULL, 42990000.00, 'cod', 'pending', 'cancelled', NULL, NULL, NULL, NULL, '2025-12-26 02:47:40', '2025-12-26 02:56:57'),
(19, 1, 'ORD20251226AA298D', 'Admin', 'admin@nexttech.com', '0123456789', '123 Admin Street', 'Hanoi', 42990000.00, 0.00, 0.00, 0.00, 0.00, NULL, 42990000.00, 'cod', 'pending', 'cancelled', NULL, NULL, NULL, NULL, '2025-12-26 10:38:53', '2025-12-26 10:38:56'),
(20, 1, 'ORD20251226004AA6', 'Admin', 'admin@nexttech.com', '0123456789', '123 Admin Street', 'Hanoi', 42990000.00, 0.00, 0.00, 0.00, 0.00, NULL, 42990000.00, 'cod', 'pending', 'cancelled', NULL, NULL, NULL, NULL, '2025-12-26 10:59:58', '2025-12-26 11:00:00'),
(21, 4, 'ORD20251226296756', 'test', 'buituyenkc2004@gmail.com', '3242342342', 'ỷhggg', 'dgdgdgdg', 42990000.00, 0.00, 0.00, 0.00, 0.00, NULL, 42990000.00, 'vnpay', 'pending', 'pending', NULL, NULL, NULL, NULL, '2025-12-26 12:17:45', '2025-12-26 12:17:45'),
(22, 4, 'ORD202512264F35D0', 'test', 'buituyenkc2004@gmail.com', '3242342342', 'sfsdf', 'sdfsdf', 42990000.00, 0.00, 0.00, 0.00, 0.00, NULL, 42990000.00, 'vnpay', 'pending', 'pending', NULL, NULL, NULL, NULL, '2025-12-26 12:39:55', '2025-12-26 12:39:55'),
(23, 4, 'ORD20251226C40004', 'test', 'buituyenkc2004@gmail.com', '3242342342', 'ádasd', 'ádasdas', 42990000.00, 0.00, 0.00, 0.00, 0.00, NULL, 42990000.00, 'cod', 'pending', 'pending', NULL, NULL, NULL, NULL, '2025-12-26 13:11:47', '2025-12-26 13:11:47'),
(24, 4, 'ORD202512269F0F5F', 'test', 'buituyenkc2004@gmail.com', '3242342342', 'sdasd', 'ádasdas', 42990000.00, 0.00, 0.00, 0.00, 0.00, NULL, 42990000.00, 'cod', 'pending', 'processing', 'sdasdasd', NULL, NULL, NULL, '2025-12-26 13:41:31', '2025-12-26 13:42:09'),
(25, 4, 'ORD20251226716692', 'test', 'buituyenkc2004@gmail.com', '3242342342', 'Hanoi, 120, Le Duan Road, Cửa Nam, Hoan Kiem District, Hanoi, 11018, Vietnam', 'Hanoi', 42990000.00, 0.00, 0.00, 100000.00, 0.00, 'WELCOME10', 42890000.00, 'cod', 'pending', 'cancelled', NULL, NULL, NULL, NULL, '2025-12-26 14:19:06', '2025-12-26 14:20:55'),
(26, 4, 'ORD202512268BFAC9', 'test', 'buituyenkc2004@gmail.com', '3242342342', 'Hanoi Train Station, 120, Le Duan Road, Cửa Nam, Hoan Kiem District, Hanoi, 11018, Vietnam', 'Hanoi', 42990000.00, 21000.00, 0.00, 100000.00, 0.00, 'WELCOME10', 42911000.00, 'cod', 'pending', 'pending', NULL, NULL, NULL, NULL, '2025-12-26 14:21:29', '2025-12-26 14:21:29'),
(27, 3, 'ORD2026010848BC6A', 'test', 'test@gmail.com', '0345734212', 'Nam Định, Nam Dinh province, 42000, Vietnam', 'Nam Định', 2290000.00, 100000.00, 0.00, 0.00, 0.00, NULL, 2390000.00, 'momo', 'pending', 'pending', '\nMoMo RequestID: 1767842234 | Type: atm', NULL, NULL, NULL, '2026-01-08 03:17:14', '2026-01-08 03:17:15'),
(28, 9, 'ORD202601083305B6', 'test23', 'pevoyew604@dubokutv.com', '3242342342', 'Hanoi, 120, Le Duan Road, Cửa Nam, Hoan Kiem District, Hanoi, 11018, Vietnam', 'Hanoi', 2290000.00, 21000.00, 0.00, 0.00, 0.00, NULL, 2311000.00, 'momo', 'pending', 'cancelled', '\nMoMo RequestID: 1767843019 | Type: atm', NULL, NULL, NULL, '2026-01-08 03:30:19', '2026-01-08 03:34:55'),
(32, 11, 'ORD20260108FFB708', 'test3234', 'nihex33618@cameltok.com', '34123123123', 'Hanoi, 120, Le Duan Road, Cửa Nam, Hoan Kiem District, Hanoi, 11018, Vietnam', 'Hanoi', 42990000.00, 21000.00, 0.00, 0.00, 0.00, NULL, 43011000.00, 'vnpay', 'paid', 'processing', '\nVNPAY Success: {\"vnp_Amount\":\"4301100000\",\"vnp_BankCode\":\"NCB\",\"vnp_BankTranNo\":\"VNP15386339\",\"vnp_CardType\":\"ATM\",\"vnp_OrderInfo\":\"Thanh toan don hang #ORD20260108FFB708\",\"vnp_PayDate\":\"20260108111718\",\"vnp_ResponseCode\":\"00\",\"vnp_TmnCode\":\"FJ5NX2WO\",\"vnp_TransactionNo\":\"15386339\",\"vnp_TransactionStatus\":\"00\",\"vnp_TxnRef\":\"ORD20260108FFB708\"}', NULL, NULL, NULL, '2026-01-08 04:16:57', '2026-01-08 04:17:23'),
(33, 11, 'ORD2026010814645B', 'test3234', 'nihex33618@cameltok.com', '34123123123', 'Nam Dinh province, Vietnam', 'Việt Nam', 5490000.00, 100000.00, 0.00, 0.00, 0.00, NULL, 5590000.00, 'vnpay', 'paid', 'processing', '\nVNPAY Success: {\"vnp_Amount\":\"559000000\",\"vnp_BankCode\":\"NCB\",\"vnp_BankTranNo\":\"VNP15386357\",\"vnp_CardType\":\"ATM\",\"vnp_OrderInfo\":\"Thanh toan don hang #ORD2026010814645B\",\"vnp_PayDate\":\"20260108112615\",\"vnp_ResponseCode\":\"00\",\"vnp_TmnCode\":\"FJ5NX2WO\",\"vnp_TransactionNo\":\"15386357\",\"vnp_TransactionStatus\":\"00\",\"vnp_TxnRef\":\"ORD2026010814645B\"}', NULL, NULL, NULL, '2026-01-08 04:25:56', '2026-01-08 04:26:22'),
(34, 12, 'ORD20260108499198', 'test213', 'gotije4543@cameltok.com', '34123123123', 'Vietnam National University, Hanoi, 144, Xuan Thuy Road, Dịch Vọng Hậu, Cau Giay District, Hanoi, 10141, Vietnam', 'Hanoi', 650000.00, 21000.00, 0.00, 0.00, 0.00, NULL, 671000.00, 'vnpay', 'paid', 'processing', '\nVNPAY Success: {\"vnp_Amount\":\"67100000\",\"vnp_BankCode\":\"NCB\",\"vnp_BankTranNo\":\"VNP15386377\",\"vnp_CardType\":\"ATM\",\"vnp_OrderInfo\":\"Thanh toan don hang #ORD20260108499198\",\"vnp_PayDate\":\"20260108113311\",\"vnp_ResponseCode\":\"00\",\"vnp_TmnCode\":\"FJ5NX2WO\",\"vnp_TransactionNo\":\"15386377\",\"vnp_TransactionStatus\":\"00\",\"vnp_TxnRef\":\"ORD20260108499198\"}', NULL, NULL, NULL, '2026-01-08 04:32:54', '2026-01-08 04:33:17'),
(35, 1, 'ORD202601187123AF', 'Admin', 'admin@nexttech.com', '0123456789', 'Hanoi Train Station, 120, Le Duan Road, Cửa Nam, Hoan Kiem District, Hanoi, 11018, Vietnam', 'Hanoi', 6490000.00, 21000.00, 0.00, 0.00, 0.00, NULL, 6511000.00, 'cod', 'pending', 'pending', NULL, NULL, NULL, NULL, '2026-01-18 04:49:56', '2026-01-18 04:49:56'),
(36, 17, 'ORD202601180C8C51', 'Võ Minh Linh', 'user1@nexttech.vn', '0639804183', '6921 Phố Nghị', 'Hà Nội', 10791400.00, 75000.00, 0.00, 50000.00, 0.00, 'FAKE576', 10816400.00, 'vnpay', 'paid', 'pending', NULL, '2025-11-08 17:23:04', NULL, NULL, '2025-11-08 17:17:04', '2025-11-08 17:17:04'),
(37, 17, 'ORD20260118F7CB82', 'Võ Minh Linh', 'user1@nexttech.vn', '0639804183', '6921 Phố Nghị', 'Hà Nội', 222490000.00, 50000.00, 0.00, 0.00, 0.00, NULL, 222540000.00, 'cod', 'pending', 'processing', NULL, NULL, NULL, NULL, '2025-10-24 00:12:23', '2025-10-24 00:12:23'),
(38, 17, 'ORD202601183EFD9D', 'Võ Minh Linh', 'user1@nexttech.vn', '0639804183', '6921 Phố Nghị', 'Hà Nội', 186920000.00, 75000.00, 0.00, 200000.00, 0.00, 'FAKE871', 186795000.00, 'vnpay', 'pending', 'processing', NULL, NULL, NULL, NULL, '2026-01-16 23:22:33', '2026-01-16 23:22:33'),
(39, 18, 'ORD20260118DB60A0', 'Dương Quốc Nga', 'user2@nexttech.vn', '0602362033', '995 Phố Đổng Sỹ Điệp', 'Hà Nội', 27990000.00, 50000.00, 0.00, 100000.00, 0.00, 'FAKE987', 27940000.00, 'cod', 'pending', 'shipped', 'Ad rerum eligendi nulla asperiores aut ea.', NULL, '2025-10-27 05:11:18', NULL, '2025-10-25 05:11:18', '2025-10-25 05:11:18'),
(40, 18, 'ORD20260118BD8185', 'Dương Quốc Nga', 'user2@nexttech.vn', '0602362033', '995 Phố Đổng Sỹ Điệp', 'Hà Nội', 4580000.00, 0.00, 0.00, 0.00, 0.00, NULL, 4580000.00, 'momo', 'pending', 'cancelled', NULL, NULL, NULL, NULL, '2025-08-10 21:13:13', '2025-08-10 21:13:13'),
(41, 18, 'ORD20260118DC9D53', 'Dương Quốc Nga', 'user2@nexttech.vn', '0602362033', '995 Phố Đổng Sỹ Điệp', 'Hà Nội', 12870000.00, 75000.00, 0.00, 50000.00, 0.00, 'FAKE196', 12895000.00, 'vnpay', 'paid', 'cancelled', 'Odit est doloremque corporis ipsam ut autem velit earum.', '2025-07-21 01:08:51', NULL, NULL, '2025-07-21 00:14:51', '2025-07-21 00:14:51'),
(42, 18, 'ORD20260118058DA6', 'Dương Quốc Nga', 'user2@nexttech.vn', '0602362033', '995 Phố Đổng Sỹ Điệp', 'Hà Nội', 212930000.00, 75000.00, 0.00, 0.00, 0.00, NULL, 213005000.00, 'cod', 'pending', 'pending', NULL, NULL, NULL, NULL, '2025-07-24 14:51:13', '2025-07-24 14:51:13'),
(43, 18, 'ORD202601189E506C', 'Dương Quốc Nga', 'user2@nexttech.vn', '0602362033', '995 Phố Đổng Sỹ Điệp', 'Hà Nội', 68954000.00, 75000.00, 0.00, 100000.00, 0.00, 'FAKE667', 68929000.00, 'momo', 'paid', 'pending', NULL, '2025-10-19 19:01:27', NULL, NULL, '2025-10-19 18:27:27', '2025-10-19 18:27:27'),
(44, 19, 'ORD202601189E5E19', 'Ngô Hữu Trang', 'user3@nexttech.vn', '0840863032', '362 Phố Phượng', 'Buôn Ma Thuột', 5040000.00, 0.00, 0.00, 200000.00, 0.00, 'FAKE849', 4840000.00, 'cod', 'pending', 'shipped', NULL, NULL, '2025-08-30 02:51:25', NULL, '2025-08-28 02:51:25', '2025-08-28 02:51:25'),
(45, 20, 'ORD20260118B54544', 'Đinh Văn Tài', 'user4@nexttech.vn', '0896544771', '337 Phố Mạc Tiến Trân', 'Quy Nhơn', 94352300.00, 50000.00, 0.00, 50000.00, 0.00, 'FAKE370', 94352300.00, 'momo', 'pending', 'pending', NULL, NULL, NULL, NULL, '2025-10-07 14:32:43', '2025-10-07 14:32:43'),
(46, 20, 'ORD202601183902A4', 'Đinh Văn Tài', 'user4@nexttech.vn', '0896544771', '337 Phố Mạc Tiến Trân', 'Quy Nhơn', 161950000.00, 50000.00, 0.00, 0.00, 0.00, NULL, 162000000.00, 'vnpay', 'pending', 'processing', NULL, NULL, NULL, NULL, '2025-12-05 02:01:46', '2025-12-05 02:01:46'),
(47, 20, 'ORD202601188D14FB', 'Đinh Văn Tài', 'user4@nexttech.vn', '0896544771', '337 Phố Mạc Tiến Trân', 'Quy Nhơn', 450000.00, 30000.00, 0.00, 100000.00, 0.00, 'FAKE833', 380000.00, 'vnpay', 'pending', 'shipped', NULL, NULL, '2025-11-14 15:11:48', NULL, '2025-11-12 15:11:48', '2025-11-12 15:11:48'),
(48, 20, 'ORD20260118F2986C', 'Đinh Văn Tài', 'user4@nexttech.vn', '0896544771', '337 Phố Mạc Tiến Trân', 'Quy Nhơn', 119970000.00, 75000.00, 0.00, 0.00, 0.00, NULL, 120045000.00, 'momo', 'paid', 'shipped', NULL, '2026-01-06 00:55:52', '2026-01-09 00:16:52', NULL, '2026-01-06 00:16:52', '2026-01-06 00:16:52'),
(49, 20, 'ORD20260118A96DFC', 'Đinh Văn Tài', 'user4@nexttech.vn', '0896544771', '337 Phố Mạc Tiến Trân', 'Quy Nhơn', 21280000.00, 30000.00, 0.00, 100000.00, 0.00, 'FAKE557', 21210000.00, 'vnpay', 'paid', 'pending', 'Est atque laboriosam beatae sed ad architecto.', '2026-01-06 10:55:13', NULL, NULL, '2026-01-06 10:38:13', '2026-01-06 10:38:13'),
(50, 21, 'ORD202601187A255F', 'Huỳnh Tuấn Thảo', 'user5@nexttech.vn', '0303343421', '9815 Phố Ngụy Khôi Thường', 'Vinh', 52980000.00, 50000.00, 0.00, 200000.00, 0.00, 'FAKE455', 52830000.00, 'vnpay', 'paid', 'delivered', NULL, '2025-11-21 00:25:23', '2025-11-23 00:06:23', '2025-11-27 00:06:23', '2025-11-21 00:06:23', '2025-11-21 00:06:23'),
(51, 21, 'ORD2026011857A076', 'Huỳnh Tuấn Thảo', 'user5@nexttech.vn', '0303343421', '9815 Phố Ngụy Khôi Thường', 'Vinh', 113930000.00, 50000.00, 0.00, 200000.00, 0.00, 'FAKE827', 113780000.00, 'vnpay', 'paid', 'pending', NULL, '2025-08-20 04:51:36', NULL, NULL, '2025-08-20 04:49:36', '2025-08-20 04:49:36'),
(52, 22, 'ORD202601185F7F11', 'Hồ Quốc Mai', 'user6@nexttech.vn', '0359925383', '973 Phố Dư', 'Hải Phòng', 4770000.00, 50000.00, 0.00, 200000.00, 0.00, 'FAKE485', 4620000.00, 'cod', 'pending', 'processing', 'Incidunt fuga quo non mollitia eaque dolor.', NULL, NULL, NULL, '2025-08-05 22:13:29', '2025-08-05 22:13:29'),
(53, 22, 'ORD20260118E8FB9A', 'Hồ Quốc Mai', 'user6@nexttech.vn', '0359925383', '973 Phố Dư', 'Hải Phòng', 29854000.00, 50000.00, 0.00, 200000.00, 0.00, 'FAKE255', 29704000.00, 'cod', 'paid', 'delivered', 'Ipsa ullam rem ad.', '2025-12-01 17:56:25', '2025-12-03 17:22:25', '2025-12-07 17:22:25', '2025-12-01 17:22:25', '2025-12-01 17:22:25'),
(54, 22, 'ORD20260118063576', 'Hồ Quốc Mai', 'user6@nexttech.vn', '0359925383', '973 Phố Dư', 'Hải Phòng', 75644600.00, 75000.00, 0.00, 100000.00, 0.00, 'FAKE288', 75619600.00, 'cod', 'pending', 'shipped', NULL, NULL, '2025-12-17 09:44:01', NULL, '2025-12-16 09:44:01', '2025-12-16 09:44:01'),
(55, 22, 'ORD20260118988D5C', 'Hồ Quốc Mai', 'user6@nexttech.vn', '0359925383', '973 Phố Dư', 'Hải Phòng', 147920000.00, 0.00, 0.00, 100000.00, 0.00, 'FAKE176', 147820000.00, 'vnpay', 'paid', 'pending', NULL, '2025-12-20 06:02:15', NULL, NULL, '2025-12-20 05:46:15', '2025-12-20 05:46:15'),
(56, 22, 'ORD202601185DC7C5', 'Hồ Quốc Mai', 'user6@nexttech.vn', '0359925383', '973 Phố Dư', 'Hải Phòng', 1290000.00, 75000.00, 0.00, 0.00, 0.00, NULL, 1365000.00, 'momo', 'paid', 'shipped', NULL, '2026-01-09 19:25:39', '2026-01-11 18:49:39', NULL, '2026-01-09 18:49:39', '2026-01-09 18:49:39'),
(57, 23, 'ORD20260118192F2A', 'Dương Quốc Hà', 'user7@nexttech.vn', '0869581216', '6 Phố Hoàng Canh Ngân', 'Hải Phòng', 33844000.00, 50000.00, 0.00, 100000.00, 0.00, 'FAKE196', 33794000.00, 'momo', 'paid', 'cancelled', NULL, '2025-12-24 14:17:04', NULL, NULL, '2025-12-24 13:56:04', '2025-12-24 13:56:04'),
(58, 23, 'ORD20260118ECC27A', 'Dương Quốc Hà', 'user7@nexttech.vn', '0869581216', '6 Phố Hoàng Canh Ngân', 'Hải Phòng', 41970000.00, 0.00, 0.00, 200000.00, 0.00, 'FAKE752', 41770000.00, 'vnpay', 'pending', 'pending', NULL, NULL, NULL, NULL, '2025-12-21 05:36:54', '2025-12-21 05:36:54'),
(59, 24, 'ORD20260118D3A690', 'Tô Thị Trang', 'user8@nexttech.vn', '0624096019', '86 Phố Lô', 'Cần Thơ', 133940000.00, 0.00, 0.00, 0.00, 0.00, NULL, 133940000.00, 'momo', 'pending', 'delivered', 'Ipsa assumenda consequatur aut omnis exercitationem.', NULL, '2025-10-14 04:44:23', '2025-10-19 04:44:23', '2025-10-11 04:44:23', '2025-10-11 04:44:23'),
(60, 25, 'ORD20260118B24006', 'Vũ Hữu Nhung', 'user9@nexttech.vn', '0863836394', '658 Phố Nhậm Nhuận Thạc', 'Biên Hòa', 12880000.00, 50000.00, 0.00, 0.00, 0.00, NULL, 12930000.00, 'cod', 'pending', 'shipped', NULL, NULL, '2025-10-11 10:25:34', NULL, '2025-10-08 10:25:34', '2025-10-08 10:25:34'),
(61, 25, 'ORD202601186A20B0', 'Vũ Hữu Nhung', 'user9@nexttech.vn', '0863836394', '658 Phố Nhậm Nhuận Thạc', 'Biên Hòa', 2670000.00, 30000.00, 0.00, 100000.00, 0.00, 'FAKE519', 2600000.00, 'momo', 'pending', 'delivered', NULL, NULL, '2026-01-19 23:57:19', '2026-01-23 23:57:19', '2026-01-16 23:57:19', '2026-01-16 23:57:19'),
(62, 26, 'ORD2026011825A526', 'Đinh Quốc Linh', 'user10@nexttech.vn', '0545777576', '5780 Phố Bùi Hiệp Khiếu', 'Vũng Tàu', 248910000.00, 30000.00, 0.00, 200000.00, 0.00, 'FAKE584', 248740000.00, 'vnpay', 'pending', 'processing', NULL, NULL, NULL, NULL, '2025-12-24 01:00:26', '2025-12-24 01:00:26'),
(63, 26, 'ORD20260118756FFE', 'Đinh Quốc Linh', 'user10@nexttech.vn', '0545777576', '5780 Phố Bùi Hiệp Khiếu', 'Vũng Tàu', 27880700.00, 30000.00, 0.00, 50000.00, 0.00, 'FAKE950', 27860700.00, 'cod', 'pending', 'pending', 'Cupiditate nam dicta ut est necessitatibus et illo et.', NULL, NULL, NULL, '2025-12-12 17:05:36', '2025-12-12 17:05:36'),
(64, 26, 'ORD20260118C8B2DF', 'Đinh Quốc Linh', 'user10@nexttech.vn', '0545777576', '5780 Phố Bùi Hiệp Khiếu', 'Vũng Tàu', 51280000.00, 75000.00, 0.00, 200000.00, 0.00, 'FAKE812', 51155000.00, 'momo', 'paid', 'processing', 'Iure maiores est non voluptas rerum.', '2026-01-17 08:31:23', NULL, NULL, '2026-01-17 08:30:23', '2026-01-17 08:30:23'),
(65, 26, 'ORD202601186FD3A9', 'Đinh Quốc Linh', 'user10@nexttech.vn', '0545777576', '5780 Phố Bùi Hiệp Khiếu', 'Vũng Tàu', 86970000.00, 0.00, 0.00, 50000.00, 0.00, 'FAKE726', 86920000.00, 'momo', 'paid', 'pending', 'Illum ea sed mollitia consequuntur velit.', '2026-01-14 03:50:03', NULL, NULL, '2026-01-14 03:05:03', '2026-01-14 03:05:03'),
(66, 26, 'ORD20260118D6E0B4', 'Đinh Quốc Linh', 'user10@nexttech.vn', '0545777576', '5780 Phố Bùi Hiệp Khiếu', 'Vũng Tàu', 3781400.00, 75000.00, 0.00, 100000.00, 0.00, 'FAKE433', 3756400.00, 'momo', 'paid', 'pending', NULL, '2025-09-05 02:06:41', NULL, NULL, '2025-09-05 01:16:41', '2025-09-05 01:16:41'),
(67, 27, 'ORD20260118968024', 'Vũ Thị Hằng', 'user11@nexttech.vn', '0759467357', '4412 Phố Doãn', 'Huế', 114240000.00, 75000.00, 0.00, 100000.00, 0.00, 'FAKE291', 114215000.00, 'cod', 'pending', 'processing', NULL, NULL, NULL, NULL, '2026-01-13 07:50:53', '2026-01-13 07:50:53'),
(68, 27, 'ORD20260118CA1A6B', 'Vũ Thị Hằng', 'user11@nexttech.vn', '0759467357', '4412 Phố Doãn', 'Huế', 239096000.00, 0.00, 0.00, 200000.00, 0.00, 'FAKE599', 238896000.00, 'cod', 'pending', 'processing', NULL, NULL, NULL, NULL, '2025-08-12 11:29:03', '2025-08-12 11:29:03'),
(69, 27, 'ORD20260118AC0757', 'Vũ Thị Hằng', 'user11@nexttech.vn', '0759467357', '4412 Phố Doãn', 'Huế', 2270000.00, 50000.00, 0.00, 0.00, 0.00, NULL, 2320000.00, 'vnpay', 'paid', 'shipped', NULL, '2025-12-11 00:16:43', '2025-12-13 23:41:43', NULL, '2025-12-10 23:41:43', '2025-12-10 23:41:43'),
(70, 27, 'ORD20260118D6D162', 'Vũ Thị Hằng', 'user11@nexttech.vn', '0759467357', '4412 Phố Doãn', 'Huế', 5930000.00, 75000.00, 0.00, 200000.00, 0.00, 'FAKE761', 5805000.00, 'vnpay', 'pending', 'shipped', NULL, NULL, '2025-10-13 13:01:17', NULL, '2025-10-10 13:01:17', '2025-10-10 13:01:17'),
(71, 28, 'ORD202601185215BC', 'Huỳnh Anh Thư', 'user12@nexttech.vn', '0444251394', '851 Phố Dư Thuận Vương', 'Quy Nhơn', 56460000.00, 50000.00, 0.00, 50000.00, 0.00, 'FAKE180', 56460000.00, 'vnpay', 'pending', 'pending', 'Error et ipsam incidunt sit qui.', NULL, NULL, NULL, '2025-12-07 12:22:14', '2025-12-07 12:22:14'),
(72, 28, 'ORD202601188B9AB4', 'Huỳnh Anh Thư', 'user12@nexttech.vn', '0444251394', '851 Phố Dư Thuận Vương', 'Quy Nhơn', 144752300.00, 50000.00, 0.00, 50000.00, 0.00, 'FAKE913', 144752300.00, 'momo', 'pending', 'cancelled', 'Minima aut quo repellat soluta et fugiat dolores.', NULL, NULL, NULL, '2025-12-15 19:26:58', '2025-12-15 19:26:58'),
(73, 28, 'ORD20260118B8B91D', 'Huỳnh Anh Thư', 'user12@nexttech.vn', '0444251394', '851 Phố Dư Thuận Vương', 'Quy Nhơn', 99010000.00, 0.00, 0.00, 100000.00, 0.00, 'FAKE153', 98910000.00, 'vnpay', 'pending', 'processing', NULL, NULL, NULL, NULL, '2025-09-16 16:59:36', '2025-09-16 16:59:36'),
(74, 28, 'ORD202601183ECE17', 'Huỳnh Anh Thư', 'user12@nexttech.vn', '0444251394', '851 Phố Dư Thuận Vương', 'Quy Nhơn', 204816000.00, 50000.00, 0.00, 100000.00, 0.00, 'FAKE815', 204766000.00, 'vnpay', 'pending', 'pending', NULL, NULL, NULL, NULL, '2025-11-01 11:11:29', '2025-11-01 11:11:29'),
(75, 29, 'ORD20260118C4621A', 'Hoàng Quốc Yến', 'user13@nexttech.vn', '0511301203', '7 Phố Biện', 'Quy Nhơn', 110020000.00, 50000.00, 0.00, 100000.00, 0.00, 'FAKE176', 109970000.00, 'cod', 'paid', 'delivered', NULL, '2025-10-08 01:29:16', '2025-10-10 01:12:16', '2025-10-12 01:12:16', '2025-10-08 01:12:16', '2025-10-08 01:12:16'),
(76, 29, 'ORD202601181FBC12', 'Hoàng Quốc Yến', 'user13@nexttech.vn', '0511301203', '7 Phố Biện', 'Quy Nhơn', 8551400.00, 0.00, 0.00, 50000.00, 0.00, 'FAKE540', 8501400.00, 'vnpay', 'pending', 'processing', 'Odio aut necessitatibus qui ad sint incidunt accusantium.', NULL, NULL, NULL, '2025-10-28 18:36:54', '2025-10-28 18:36:54'),
(77, 29, 'ORD202601187BF557', 'Hoàng Quốc Yến', 'user13@nexttech.vn', '0511301203', '7 Phố Biện', 'Quy Nhơn', 128940000.00, 0.00, 0.00, 100000.00, 0.00, 'FAKE162', 128840000.00, 'cod', 'pending', 'cancelled', 'Quia optio repellendus dolore quia consequatur.', NULL, NULL, NULL, '2025-11-23 22:34:16', '2025-11-23 22:34:16'),
(78, 29, 'ORD20260118D92F25', 'Hoàng Quốc Yến', 'user13@nexttech.vn', '0511301203', '7 Phố Biện', 'Quy Nhơn', 44630000.00, 30000.00, 0.00, 0.00, 0.00, NULL, 44660000.00, 'cod', 'pending', 'pending', NULL, NULL, NULL, NULL, '2025-09-08 12:35:33', '2025-09-08 12:35:33'),
(79, 29, 'ORD20260118AD83A3', 'Hoàng Quốc Yến', 'user13@nexttech.vn', '0511301203', '7 Phố Biện', 'Quy Nhơn', 169890000.00, 75000.00, 0.00, 200000.00, 0.00, 'FAKE241', 169765000.00, 'vnpay', 'pending', 'shipped', 'Dolores minima aut commodi architecto temporibus expedita.', NULL, '2026-01-17 23:48:07', NULL, '2026-01-14 23:48:07', '2026-01-14 23:48:07'),
(80, 30, 'ORD20260118D3C0AA', 'Huỳnh Hữu Vy', 'user14@nexttech.vn', '0893219078', '49 Phố Vịnh', 'Quy Nhơn', 129926900.00, 0.00, 0.00, 200000.00, 0.00, 'FAKE766', 129726900.00, 'vnpay', 'paid', 'shipped', 'Commodi laborum ullam natus accusantium aliquam culpa.', '2025-09-15 00:55:47', '2025-09-18 00:04:47', NULL, '2025-09-15 00:04:47', '2025-09-15 00:04:47'),
(81, 30, 'ORD202601187F7828', 'Huỳnh Hữu Vy', 'user14@nexttech.vn', '0893219078', '49 Phố Vịnh', 'Quy Nhơn', 29990000.00, 75000.00, 0.00, 100000.00, 0.00, 'FAKE468', 29965000.00, 'momo', 'paid', 'pending', NULL, '2025-12-28 20:28:38', NULL, NULL, '2025-12-28 19:43:38', '2025-12-28 19:43:38'),
(82, 31, 'ORD202601183D6F65', 'Ngô Anh Chi', 'user15@nexttech.vn', '0941970727', '65 Phố Hà Nga Mỹ', 'Hà Nội', 117507300.00, 0.00, 0.00, 0.00, 0.00, NULL, 117507300.00, 'cod', 'paid', 'delivered', NULL, '2025-12-16 21:41:15', '2025-12-18 21:38:15', '2025-12-20 21:38:15', '2025-12-16 21:38:15', '2025-12-16 21:38:15'),
(83, 31, 'ORD20260118E62394', 'Ngô Anh Chi', 'user15@nexttech.vn', '0941970727', '65 Phố Hà Nga Mỹ', 'Hà Nội', 193500000.00, 75000.00, 0.00, 100000.00, 0.00, 'FAKE919', 193475000.00, 'momo', 'pending', 'cancelled', NULL, NULL, NULL, NULL, '2026-01-14 04:13:37', '2026-01-14 04:13:37'),
(84, 31, 'ORD20260118107C7E', 'Ngô Anh Chi', 'user15@nexttech.vn', '0941970727', '65 Phố Hà Nga Mỹ', 'Hà Nội', 97446900.00, 50000.00, 0.00, 200000.00, 0.00, 'FAKE825', 97296900.00, 'vnpay', 'paid', 'delivered', NULL, '2025-08-06 18:39:39', '2025-08-07 17:52:39', '2025-08-12 17:52:39', '2025-08-06 17:52:39', '2025-08-06 17:52:39'),
(85, 31, 'ORD20260118BAF15D', 'Ngô Anh Chi', 'user15@nexttech.vn', '0941970727', '65 Phố Hà Nga Mỹ', 'Hà Nội', 62940000.00, 0.00, 0.00, 0.00, 0.00, NULL, 62940000.00, 'vnpay', 'pending', 'cancelled', NULL, NULL, NULL, NULL, '2025-10-29 06:22:07', '2025-10-29 06:22:07'),
(86, 32, 'ORD20260118463F66', 'Lê Thanh Bình', 'user16@nexttech.vn', '0648990319', '156 Phố Lan', 'Quy Nhơn', 122706000.00, 0.00, 0.00, 50000.00, 0.00, 'FAKE165', 122656000.00, 'momo', 'pending', 'pending', NULL, NULL, NULL, NULL, '2025-11-13 18:31:34', '2025-11-13 18:31:34'),
(87, 32, 'ORD20260118878A44', 'Lê Thanh Bình', 'user16@nexttech.vn', '0648990319', '156 Phố Lan', 'Quy Nhơn', 12990000.00, 50000.00, 0.00, 200000.00, 0.00, 'FAKE946', 12840000.00, 'vnpay', 'pending', 'processing', NULL, NULL, NULL, NULL, '2025-12-27 08:47:52', '2025-12-27 08:47:52'),
(88, 32, 'ORD2026011846F4B2', 'Lê Thanh Bình', 'user16@nexttech.vn', '0648990319', '156 Phố Lan', 'Quy Nhơn', 45150000.00, 50000.00, 0.00, 0.00, 0.00, NULL, 45200000.00, 'vnpay', 'paid', 'cancelled', 'Placeat voluptas voluptas id porro ipsam eligendi laudantium.', '2025-08-01 11:40:26', NULL, NULL, '2025-08-01 10:58:26', '2025-08-01 10:58:26'),
(89, 33, 'ORD20260118AFB65F', 'Lý Anh Trang', 'user17@nexttech.vn', '0944366265', '396 Phố Nguyễn Thảo Khánh', 'Thái Nguyên', 203920000.00, 50000.00, 0.00, 0.00, 0.00, NULL, 203970000.00, 'vnpay', 'paid', 'cancelled', NULL, '2025-09-12 18:24:02', NULL, NULL, '2025-09-12 17:54:02', '2025-09-12 17:54:02'),
(90, 33, 'ORD2026011810FC6E', 'Lý Anh Trang', 'user17@nexttech.vn', '0944366265', '396 Phố Nguyễn Thảo Khánh', 'Thái Nguyên', 52375000.00, 50000.00, 0.00, 200000.00, 0.00, 'FAKE945', 52225000.00, 'cod', 'pending', 'shipped', NULL, NULL, '2025-08-11 15:30:51', NULL, '2025-08-09 15:30:51', '2025-08-09 15:30:51'),
(91, 33, 'ORD2026011815E8BD', 'Lý Anh Trang', 'user17@nexttech.vn', '0944366265', '396 Phố Nguyễn Thảo Khánh', 'Thái Nguyên', 39990000.00, 0.00, 0.00, 100000.00, 0.00, 'FAKE847', 39890000.00, 'momo', 'paid', 'processing', 'Quo aliquam quia ipsa maxime cumque.', '2025-12-20 00:19:20', NULL, NULL, '2025-12-19 23:53:20', '2025-12-19 23:53:20'),
(92, 33, 'ORD20260118E106C9', 'Lý Anh Trang', 'user17@nexttech.vn', '0944366265', '396 Phố Nguyễn Thảo Khánh', 'Thái Nguyên', 46980000.00, 0.00, 0.00, 50000.00, 0.00, 'FAKE802', 46930000.00, 'momo', 'paid', 'cancelled', NULL, '2025-09-27 00:19:17', NULL, NULL, '2025-09-26 23:25:17', '2025-09-26 23:25:17'),
(93, 33, 'ORD20260118FF35B5', 'Lý Anh Trang', 'user17@nexttech.vn', '0944366265', '396 Phố Nguyễn Thảo Khánh', 'Thái Nguyên', 117690000.00, 30000.00, 0.00, 0.00, 0.00, NULL, 117720000.00, 'momo', 'paid', 'pending', NULL, '2025-11-22 04:00:39', NULL, NULL, '2025-11-22 03:36:39', '2025-11-22 03:36:39'),
(94, 34, 'ORD20260118DE7351', 'Bùi Tuấn Tài', 'user18@nexttech.vn', '0595664857', '4 Phố Hy Hợp Hoài', 'Nha Trang', 50970000.00, 75000.00, 0.00, 200000.00, 0.00, 'FAKE444', 50845000.00, 'cod', 'pending', 'processing', NULL, NULL, NULL, NULL, '2025-10-22 10:09:59', '2025-10-22 10:09:59'),
(95, 34, 'ORD20260118373E4F', 'Bùi Tuấn Tài', 'user18@nexttech.vn', '0595664857', '4 Phố Hy Hợp Hoài', 'Nha Trang', 95642100.00, 0.00, 0.00, 200000.00, 0.00, 'FAKE123', 95442100.00, 'vnpay', 'paid', 'processing', NULL, '2025-12-01 16:52:18', NULL, NULL, '2025-12-01 16:02:18', '2025-12-01 16:02:18'),
(96, 35, 'ORD2026011811B3A8', 'Bùi Văn Nhung', 'user19@nexttech.vn', '0390105803', '8 Phố Thôi', 'Quy Nhơn', 7845000.00, 30000.00, 0.00, 0.00, 0.00, NULL, 7875000.00, 'vnpay', 'paid', 'cancelled', NULL, '2025-08-12 12:02:33', NULL, NULL, '2025-08-12 11:28:33', '2025-08-12 11:28:33'),
(97, 36, 'ORD20260118756098', 'Hồ Văn Hà', 'user20@nexttech.vn', '0905144991', '3 Phố Mạch', 'Hải Phòng', 91740000.00, 75000.00, 0.00, 200000.00, 0.00, 'FAKE192', 91615000.00, 'cod', 'pending', 'pending', NULL, NULL, NULL, NULL, '2025-08-23 05:06:54', '2025-08-23 05:06:54'),
(98, 36, 'ORD20260118025CB7', 'Hồ Văn Hà', 'user20@nexttech.vn', '0905144991', '3 Phố Mạch', 'Hải Phòng', 3781400.00, 30000.00, 0.00, 100000.00, 0.00, 'FAKE827', 3711400.00, 'vnpay', 'paid', 'delivered', NULL, '2025-07-22 08:08:21', '2025-07-24 07:52:21', '2025-07-28 07:52:21', '2025-07-22 07:52:21', '2025-07-22 07:52:21'),
(99, 36, 'ORD20260118FA42D6', 'Hồ Văn Hà', 'user20@nexttech.vn', '0905144991', '3 Phố Mạch', 'Hải Phòng', 59970000.00, 0.00, 0.00, 50000.00, 0.00, 'FAKE990', 59920000.00, 'cod', 'paid', 'delivered', NULL, '2025-08-06 09:19:36', '2025-08-07 09:00:36', '2025-08-08 09:00:36', '2025-08-06 09:00:36', '2025-08-06 09:00:36'),
(100, 36, 'ORD20260118DC978F', 'Hồ Văn Hà', 'user20@nexttech.vn', '0905144991', '3 Phố Mạch', 'Hải Phòng', 86970000.00, 75000.00, 0.00, 0.00, 0.00, NULL, 87045000.00, 'cod', 'pending', 'shipped', 'Fugit numquam ea veritatis quis dolor est.', NULL, '2025-12-12 21:19:17', NULL, '2025-12-11 21:19:17', '2025-12-11 21:19:17'),
(101, 37, 'ORD202601181B5AEC', 'Phạm Thị Chi', 'user21@nexttech.vn', '0892145187', '321 Phố Giao Kiện Lạc', 'Vinh', 34760000.00, 0.00, 0.00, 200000.00, 0.00, 'FAKE273', 34560000.00, 'cod', 'pending', 'cancelled', 'Magnam nesciunt optio libero ducimus ex alias.', NULL, NULL, NULL, '2025-07-18 18:05:03', '2025-07-18 18:05:03'),
(102, 38, 'ORD20260118399E0A', 'Đỗ Văn Phong', 'user22@nexttech.vn', '0731749516', '785 Phố La Hiển Điệp', 'Hồ Chí Minh', 19050000.00, 0.00, 0.00, 100000.00, 0.00, 'FAKE220', 18950000.00, 'momo', 'pending', 'delivered', NULL, NULL, '2025-09-26 17:38:49', '2025-09-30 17:38:49', '2025-09-24 17:38:49', '2025-09-24 17:38:49'),
(103, 39, 'ORD2026011825FC64', 'Phạm Văn Nhung', 'user23@nexttech.vn', '0799871038', '956 Phố Quế', 'Vũng Tàu', 172830000.00, 0.00, 0.00, 200000.00, 0.00, 'FAKE406', 172630000.00, 'cod', 'paid', 'delivered', NULL, '2025-12-16 23:36:02', '2025-12-18 23:33:02', '2025-12-23 23:33:02', '2025-12-16 23:33:02', '2025-12-16 23:33:02'),
(104, 39, 'ORD202601187FDDDB', 'Phạm Văn Nhung', 'user23@nexttech.vn', '0799871038', '956 Phố Quế', 'Vũng Tàu', 36860000.00, 50000.00, 0.00, 50000.00, 0.00, 'FAKE674', 36860000.00, 'vnpay', 'pending', 'shipped', NULL, NULL, '2025-07-25 16:42:44', NULL, '2025-07-24 16:42:44', '2025-07-24 16:42:44'),
(105, 39, 'ORD2026011857E59C', 'Phạm Văn Nhung', 'user23@nexttech.vn', '0799871038', '956 Phố Quế', 'Vũng Tàu', 592500.00, 50000.00, 0.00, 0.00, 0.00, NULL, 642500.00, 'vnpay', 'pending', 'processing', NULL, NULL, NULL, NULL, '2025-10-20 22:06:15', '2025-10-20 22:06:15'),
(106, 39, 'ORD20260118F61827', 'Phạm Văn Nhung', 'user23@nexttech.vn', '0799871038', '956 Phố Quế', 'Vũng Tàu', 17990000.00, 30000.00, 0.00, 50000.00, 0.00, 'FAKE945', 17970000.00, 'momo', 'paid', 'processing', NULL, '2025-09-12 15:09:21', NULL, NULL, '2025-09-12 14:12:21', '2025-09-12 14:12:21'),
(107, 40, 'ORD202601182B037E', 'Đinh Minh Nam', 'user24@nexttech.vn', '0384984668', '267 Phố Hồng', 'Hạ Long', 100800000.00, 30000.00, 0.00, 50000.00, 0.00, 'FAKE506', 100780000.00, 'cod', 'pending', 'cancelled', NULL, NULL, NULL, NULL, '2025-08-15 20:52:18', '2025-08-15 20:52:18'),
(108, 40, 'ORD20260118B4FF32', 'Đinh Minh Nam', 'user24@nexttech.vn', '0384984668', '267 Phố Hồng', 'Hạ Long', 5150000.00, 75000.00, 0.00, 50000.00, 0.00, 'FAKE939', 5175000.00, 'vnpay', 'pending', 'delivered', 'In itaque reprehenderit cum assumenda dolorem.', NULL, '2025-10-19 09:36:34', '2025-10-23 09:36:34', '2025-10-17 09:36:34', '2025-10-17 09:36:34'),
(109, 40, 'ORD202601180E6F67', 'Đinh Minh Nam', 'user24@nexttech.vn', '0384984668', '267 Phố Hồng', 'Hạ Long', 35042300.00, 30000.00, 0.00, 200000.00, 0.00, 'FAKE915', 34872300.00, 'cod', 'paid', 'delivered', NULL, '2025-12-05 03:30:48', '2025-12-07 03:22:48', '2025-12-09 03:22:48', '2025-12-05 03:22:48', '2025-12-05 03:22:48'),
(110, 40, 'ORD20260118B66961', 'Đinh Minh Nam', 'user24@nexttech.vn', '0384984668', '267 Phố Hồng', 'Hạ Long', 30662100.00, 50000.00, 0.00, 50000.00, 0.00, 'FAKE187', 30662100.00, 'cod', 'pending', 'processing', 'Dignissimos atque voluptatem ipsum et quaerat neque eum.', NULL, NULL, NULL, '2026-01-10 09:07:16', '2026-01-10 09:07:16'),
(111, 41, 'ORD20260118B9BB02', 'Mai Hữu Phương', 'user25@nexttech.vn', '0481185435', '4422 Phố Bạc Khôi Diệp', 'Biên Hòa', 74970000.00, 0.00, 0.00, 0.00, 0.00, NULL, 74970000.00, 'vnpay', 'pending', 'delivered', 'Consequatur voluptatem sed quia.', NULL, '2025-09-22 10:46:04', '2025-09-25 10:46:04', '2025-09-20 10:46:04', '2025-09-20 10:46:04'),
(112, 41, 'ORD202601181F44D7', 'Mai Hữu Phương', 'user25@nexttech.vn', '0481185435', '4422 Phố Bạc Khôi Diệp', 'Biên Hòa', 3780000.00, 0.00, 0.00, 100000.00, 0.00, 'FAKE232', 3680000.00, 'vnpay', 'paid', 'processing', NULL, '2025-11-07 21:01:13', NULL, NULL, '2025-11-07 20:12:13', '2025-11-07 20:12:13'),
(113, 42, 'ORD20260118C0B753', 'Đinh Thị Quân', 'user26@nexttech.vn', '0681305614', '8488 Phố Mộc Nghiêm Khai', 'Hồ Chí Minh', 118046000.00, 0.00, 0.00, 50000.00, 0.00, 'FAKE455', 117996000.00, 'cod', 'pending', 'pending', 'Facilis qui et facilis et nostrum est quisquam esse.', NULL, NULL, NULL, '2025-08-21 02:30:00', '2025-08-21 02:30:00'),
(114, 42, 'ORD20260118025944', 'Đinh Thị Quân', 'user26@nexttech.vn', '0681305614', '8488 Phố Mộc Nghiêm Khai', 'Hồ Chí Minh', 33460000.00, 50000.00, 0.00, 50000.00, 0.00, 'FAKE154', 33460000.00, 'vnpay', 'paid', 'cancelled', NULL, '2025-11-14 13:32:59', NULL, NULL, '2025-11-14 13:29:59', '2025-11-14 13:29:59'),
(115, 42, 'ORD20260118858393', 'Đinh Thị Quân', 'user26@nexttech.vn', '0681305614', '8488 Phố Mộc Nghiêm Khai', 'Hồ Chí Minh', 124006900.00, 75000.00, 0.00, 100000.00, 0.00, 'FAKE667', 123981900.00, 'vnpay', 'paid', 'pending', NULL, '2025-09-17 01:42:13', NULL, NULL, '2025-09-17 01:10:13', '2025-09-17 01:10:13'),
(116, 42, 'ORD20260118F3E65D', 'Đinh Thị Quân', 'user26@nexttech.vn', '0681305614', '8488 Phố Mộc Nghiêm Khai', 'Hồ Chí Minh', 249900000.00, 50000.00, 0.00, 200000.00, 0.00, 'FAKE243', 249750000.00, 'vnpay', 'paid', 'shipped', NULL, '2025-07-31 23:06:34', '2025-08-01 22:08:34', NULL, '2025-07-31 22:08:34', '2025-07-31 22:08:34'),
(117, 42, 'ORD20260118A24305', 'Đinh Thị Quân', 'user26@nexttech.vn', '0681305614', '8488 Phố Mộc Nghiêm Khai', 'Hồ Chí Minh', 3380000.00, 75000.00, 0.00, 50000.00, 0.00, 'FAKE988', 3405000.00, 'vnpay', 'pending', 'pending', NULL, NULL, NULL, NULL, '2025-08-10 00:03:51', '2025-08-10 00:03:51'),
(118, 43, 'ORD20260118B730F7', 'Mai Hoàng Trang', 'user27@nexttech.vn', '0531198695', '45 Phố Hồng Nhung Đoàn', 'Vinh', 104940000.00, 0.00, 0.00, 200000.00, 0.00, 'FAKE670', 104740000.00, 'cod', 'pending', 'shipped', 'Autem quia et non sit modi ducimus eos.', NULL, '2025-09-10 09:17:54', NULL, '2025-09-08 09:17:54', '2025-09-08 09:17:54'),
(119, 43, 'ORD20260118132AA5', 'Mai Hoàng Trang', 'user27@nexttech.vn', '0531198695', '45 Phố Hồng Nhung Đoàn', 'Vinh', 17640000.00, 50000.00, 0.00, 0.00, 0.00, NULL, 17690000.00, 'cod', 'pending', 'cancelled', NULL, NULL, NULL, NULL, '2026-01-11 01:42:00', '2026-01-11 01:42:00'),
(120, 43, 'ORD2026011866F128', 'Mai Hoàng Trang', 'user27@nexttech.vn', '0531198695', '45 Phố Hồng Nhung Đoàn', 'Vinh', 39151400.00, 0.00, 0.00, 100000.00, 0.00, 'FAKE248', 39051400.00, 'momo', 'pending', 'pending', NULL, NULL, NULL, NULL, '2025-10-17 12:48:17', '2025-10-17 12:48:17'),
(121, 44, 'ORD2026011898F1A9', 'Lý Văn Yến', 'user28@nexttech.vn', '0483501858', '7 Phố Quản Võ Hiền', 'Thái Nguyên', 39980000.00, 0.00, 0.00, 100000.00, 0.00, 'FAKE997', 39880000.00, 'cod', 'paid', 'delivered', NULL, '2025-08-12 04:57:37', '2025-08-13 04:56:37', '2025-08-15 04:56:37', '2025-08-12 04:56:37', '2025-08-12 04:56:37'),
(122, 44, 'ORD20260118F444E1', 'Lý Văn Yến', 'user28@nexttech.vn', '0483501858', '7 Phố Quản Võ Hiền', 'Thái Nguyên', 38330000.00, 0.00, 0.00, 0.00, 0.00, NULL, 38330000.00, 'momo', 'pending', 'pending', NULL, NULL, NULL, NULL, '2025-12-06 22:01:18', '2025-12-06 22:01:18'),
(123, 45, 'ORD20260118804E1D', 'Phan Anh An', 'user29@nexttech.vn', '0436068573', '32 Phố An', 'Hồ Chí Minh', 12990000.00, 50000.00, 0.00, 50000.00, 0.00, 'FAKE627', 12990000.00, 'momo', 'pending', 'cancelled', NULL, NULL, NULL, NULL, '2025-08-13 09:33:41', '2025-08-13 09:33:41'),
(124, 45, 'ORD202601184A62C4', 'Phan Anh An', 'user29@nexttech.vn', '0436068573', '32 Phố An', 'Hồ Chí Minh', 54040000.00, 75000.00, 0.00, 50000.00, 0.00, 'FAKE728', 54065000.00, 'momo', 'pending', 'cancelled', NULL, NULL, NULL, NULL, '2025-09-11 20:40:35', '2025-09-11 20:40:35'),
(125, 45, 'ORD20260118A59644', 'Phan Anh An', 'user29@nexttech.vn', '0436068573', '32 Phố An', 'Hồ Chí Minh', 151720000.00, 0.00, 0.00, 200000.00, 0.00, 'FAKE128', 151520000.00, 'momo', 'paid', 'shipped', 'Sint eaque cum hic dolor culpa illum.', '2025-09-12 07:03:14', '2025-09-13 06:33:14', NULL, '2025-09-12 06:33:14', '2025-09-12 06:33:14'),
(126, 45, 'ORD20260118DA1EA3', 'Phan Anh An', 'user29@nexttech.vn', '0436068573', '32 Phố An', 'Hồ Chí Minh', 115006900.00, 50000.00, 0.00, 50000.00, 0.00, 'FAKE953', 115006900.00, 'cod', 'pending', 'pending', 'Recusandae atque et pariatur voluptatem illo corrupti.', NULL, NULL, NULL, '2025-09-19 02:40:18', '2025-09-19 02:40:18'),
(127, 45, 'ORD202601184D3FCA', 'Phan Anh An', 'user29@nexttech.vn', '0436068573', '32 Phố An', 'Hồ Chí Minh', 20665000.00, 30000.00, 0.00, 0.00, 0.00, NULL, 20695000.00, 'cod', 'pending', 'processing', NULL, NULL, NULL, NULL, '2025-10-06 03:18:07', '2025-10-06 03:18:07'),
(128, 46, 'ORD2026011810D58B', 'Đỗ Anh Mai', 'user30@nexttech.vn', '0437625369', '1 Phố Doãn Cương Mỹ', 'Biên Hòa', 24205000.00, 75000.00, 0.00, 100000.00, 0.00, 'FAKE254', 24180000.00, 'momo', 'paid', 'cancelled', NULL, '2025-09-19 19:11:39', NULL, NULL, '2025-09-19 18:18:39', '2025-09-19 18:18:39'),
(129, 46, 'ORD2026011866A5DC', 'Đỗ Anh Mai', 'user30@nexttech.vn', '0437625369', '1 Phố Doãn Cương Mỹ', 'Biên Hòa', 36305000.00, 0.00, 0.00, 50000.00, 0.00, 'FAKE279', 36255000.00, 'momo', 'pending', 'shipped', NULL, NULL, '2025-08-27 22:06:29', NULL, '2025-08-26 22:06:29', '2025-08-26 22:06:29'),
(130, 46, 'ORD20260118DB68AE', 'Đỗ Anh Mai', 'user30@nexttech.vn', '0437625369', '1 Phố Doãn Cương Mỹ', 'Biên Hòa', 1780000.00, 75000.00, 0.00, 100000.00, 0.00, 'FAKE779', 1755000.00, 'momo', 'pending', 'shipped', NULL, NULL, '2025-10-30 03:37:29', NULL, '2025-10-27 03:37:29', '2025-10-27 03:37:29'),
(131, 46, 'ORD20260118C94186', 'Đỗ Anh Mai', 'user30@nexttech.vn', '0437625369', '1 Phố Doãn Cương Mỹ', 'Biên Hòa', 24970000.00, 30000.00, 0.00, 50000.00, 0.00, 'FAKE410', 24950000.00, 'cod', 'pending', 'processing', NULL, NULL, NULL, NULL, '2025-09-24 13:42:45', '2025-09-24 13:42:45'),
(132, 46, 'ORD20260118C30C9C', 'Đỗ Anh Mai', 'user30@nexttech.vn', '0437625369', '1 Phố Doãn Cương Mỹ', 'Biên Hòa', 450000.00, 0.00, 0.00, 0.00, 0.00, NULL, 450000.00, 'cod', 'pending', 'shipped', NULL, NULL, '2025-12-27 10:13:55', NULL, '2025-12-24 10:13:55', '2025-12-24 10:13:55'),
(133, 47, 'ORD20260118A3A6B4', 'Lê Hữu Phương', 'user31@nexttech.vn', '0488656892', '1 Phố Phạm Khuê Thơ', 'Đà Nẵng', 94980000.00, 50000.00, 0.00, 100000.00, 0.00, 'FAKE734', 94930000.00, 'vnpay', 'paid', 'processing', NULL, '2025-09-11 13:05:11', NULL, NULL, '2025-09-11 12:33:11', '2025-09-11 12:33:11'),
(134, 47, 'ORD2026011892ACDE', 'Lê Hữu Phương', 'user31@nexttech.vn', '0488656892', '1 Phố Phạm Khuê Thơ', 'Đà Nẵng', 27990000.00, 75000.00, 0.00, 0.00, 0.00, NULL, 28065000.00, 'cod', 'pending', 'cancelled', 'Suscipit dolorum tempora quia maiores.', NULL, NULL, NULL, '2025-08-30 09:49:13', '2025-08-30 09:49:13'),
(135, 48, 'ORD20260118392939', 'Tô Đức Hạnh', 'user32@nexttech.vn', '0432673751', '308 Phố Phó Ẩn Đoàn', 'Nha Trang', 17417500.00, 75000.00, 0.00, 200000.00, 0.00, 'FAKE919', 17292500.00, 'vnpay', 'paid', 'shipped', NULL, '2025-12-13 18:18:41', '2025-12-15 17:38:41', NULL, '2025-12-13 17:38:41', '2025-12-13 17:38:41'),
(136, 48, 'ORD2026011828E973', 'Tô Đức Hạnh', 'user32@nexttech.vn', '0432673751', '308 Phố Phó Ẩn Đoàn', 'Nha Trang', 103526000.00, 30000.00, 0.00, 200000.00, 0.00, 'FAKE933', 103356000.00, 'momo', 'paid', 'cancelled', 'Est eos quas asperiores quo recusandae pariatur.', '2025-10-22 15:52:50', NULL, NULL, '2025-10-22 15:28:50', '2025-10-22 15:28:50'),
(137, 49, 'ORD202601183653BE', 'Lý Quốc Chi', 'user33@nexttech.vn', '0991892373', '556 Phố Ấu Hậu Lân', 'Nam Định', 207300000.00, 0.00, 0.00, 0.00, 0.00, NULL, 207300000.00, 'vnpay', 'pending', 'shipped', NULL, NULL, '2025-08-09 05:44:21', NULL, '2025-08-06 05:44:21', '2025-08-06 05:44:21'),
(138, 49, 'ORD202601180F4057', 'Lý Quốc Chi', 'user33@nexttech.vn', '0991892373', '556 Phố Ấu Hậu Lân', 'Nam Định', 64842300.00, 0.00, 0.00, 200000.00, 0.00, 'FAKE312', 64642300.00, 'momo', 'paid', 'pending', 'Laborum corrupti ut voluptas incidunt omnis consequatur.', '2025-07-21 05:40:20', NULL, NULL, '2025-07-21 05:23:20', '2025-07-21 05:23:20'),
(139, 49, 'ORD20260118EBA14B', 'Lý Quốc Chi', 'user33@nexttech.vn', '0991892373', '556 Phố Ấu Hậu Lân', 'Nam Định', 66525000.00, 75000.00, 0.00, 200000.00, 0.00, 'FAKE339', 66400000.00, 'momo', 'paid', 'processing', NULL, '2025-12-11 09:55:08', NULL, NULL, '2025-12-11 08:55:08', '2025-12-11 08:55:08'),
(140, 49, 'ORD20260118E02F99', 'Lý Quốc Chi', 'user33@nexttech.vn', '0991892373', '556 Phố Ấu Hậu Lân', 'Nam Định', 40776000.00, 75000.00, 0.00, 100000.00, 0.00, 'FAKE917', 40751000.00, 'momo', 'paid', 'cancelled', 'Impedit itaque corporis ut consequatur voluptatum odit cupiditate.', '2025-10-07 12:56:30', NULL, NULL, '2025-10-07 12:23:30', '2025-10-07 12:23:30'),
(141, 49, 'ORD20260118E05E60', 'Lý Quốc Chi', 'user33@nexttech.vn', '0991892373', '556 Phố Ấu Hậu Lân', 'Nam Định', 127554600.00, 0.00, 0.00, 0.00, 0.00, NULL, 127554600.00, 'momo', 'pending', 'processing', NULL, NULL, NULL, NULL, '2025-08-15 19:34:38', '2025-08-15 19:34:38'),
(142, 50, 'ORD20260118370F0B', 'Đỗ Hoàng Hương', 'user34@nexttech.vn', '0940240023', '35 Phố Nghiêm', 'Vinh', 3380000.00, 75000.00, 0.00, 200000.00, 0.00, 'FAKE419', 3255000.00, 'momo', 'paid', 'pending', NULL, '2025-08-04 23:07:38', NULL, NULL, '2025-08-04 22:58:38', '2025-08-04 22:58:38'),
(143, 50, 'ORD202601185DFD64', 'Đỗ Hoàng Hương', 'user34@nexttech.vn', '0940240023', '35 Phố Nghiêm', 'Vinh', 29130000.00, 50000.00, 0.00, 200000.00, 0.00, 'FAKE479', 28980000.00, 'momo', 'pending', 'delivered', 'Asperiores corporis nesciunt omnis nisi.', NULL, '2025-12-30 12:50:49', '2026-01-03 12:50:49', '2025-12-27 12:50:49', '2025-12-27 12:50:49'),
(144, 50, 'ORD20260118D7CD85', 'Đỗ Hoàng Hương', 'user34@nexttech.vn', '0940240023', '35 Phố Nghiêm', 'Vinh', 38970000.00, 0.00, 0.00, 200000.00, 0.00, 'FAKE297', 38770000.00, 'momo', 'paid', 'processing', NULL, '2025-08-14 11:24:11', NULL, NULL, '2025-08-14 10:25:11', '2025-08-14 10:25:11'),
(145, 51, 'ORD202601187574C7', 'Nguyễn Minh Dũng', 'user35@nexttech.vn', '0610147711', '4 Phố Như', 'Hạ Long', 53270000.00, 75000.00, 0.00, 0.00, 0.00, NULL, 53345000.00, 'momo', 'paid', 'cancelled', 'Placeat assumenda earum temporibus tempore vitae.', '2025-09-30 01:22:59', NULL, NULL, '2025-09-30 00:31:59', '2025-09-30 00:31:59'),
(146, 51, 'ORD202601189A7A83', 'Nguyễn Minh Dũng', 'user35@nexttech.vn', '0610147711', '4 Phố Như', 'Hạ Long', 9850000.00, 75000.00, 0.00, 0.00, 0.00, NULL, 9925000.00, 'momo', 'paid', 'pending', NULL, '2025-09-01 23:46:19', NULL, NULL, '2025-09-01 23:23:19', '2025-09-01 23:23:19'),
(147, 51, 'ORD20260118CCE397', 'Nguyễn Minh Dũng', 'user35@nexttech.vn', '0610147711', '4 Phố Như', 'Hạ Long', 29750000.00, 30000.00, 0.00, 100000.00, 0.00, 'FAKE570', 29680000.00, 'vnpay', 'paid', 'delivered', NULL, '2025-08-14 06:34:34', '2025-08-17 05:43:34', '2025-08-22 05:43:34', '2025-08-14 05:43:34', '2025-08-14 05:43:34'),
(148, 51, 'ORD20260118E98881', 'Nguyễn Minh Dũng', 'user35@nexttech.vn', '0610147711', '4 Phố Như', 'Hạ Long', 52870000.00, 0.00, 0.00, 50000.00, 0.00, 'FAKE352', 52820000.00, 'vnpay', 'pending', 'cancelled', NULL, NULL, NULL, NULL, '2025-11-16 14:00:20', '2025-11-16 14:00:20'),
(149, 51, 'ORD20260118EE1E18', 'Nguyễn Minh Dũng', 'user35@nexttech.vn', '0610147711', '4 Phố Như', 'Hạ Long', 45762300.00, 0.00, 0.00, 50000.00, 0.00, 'FAKE584', 45712300.00, 'momo', 'paid', 'processing', NULL, '2026-01-10 04:08:37', NULL, NULL, '2026-01-10 03:33:37', '2026-01-10 03:33:37'),
(150, 52, 'ORD2026011875134C', 'Đinh Văn Dũng', 'user36@nexttech.vn', '0667263144', '4 Phố Ninh Lĩnh Lân', 'Hải Phòng', 86250000.00, 0.00, 0.00, 200000.00, 0.00, 'FAKE829', 86050000.00, 'momo', 'pending', 'delivered', NULL, NULL, '2025-11-28 21:31:30', '2025-12-02 21:31:30', '2025-11-26 21:31:30', '2025-11-26 21:31:30'),
(151, 53, 'ORD202601189103F1', 'Võ Anh Mai', 'user37@nexttech.vn', '0693753506', '2951 Phố Kha Kính Hồng', 'Buôn Ma Thuột', 69510000.00, 75000.00, 0.00, 50000.00, 0.00, 'FAKE498', 69535000.00, 'vnpay', 'paid', 'delivered', NULL, '2025-11-29 15:57:15', '2025-12-01 15:40:15', '2025-12-03 15:40:15', '2025-11-29 15:40:15', '2025-11-29 15:40:15'),
(152, 53, 'ORD202601181744FA', 'Võ Anh Mai', 'user37@nexttech.vn', '0693753506', '2951 Phố Kha Kính Hồng', 'Buôn Ma Thuột', 113135000.00, 30000.00, 0.00, 0.00, 0.00, NULL, 113165000.00, 'vnpay', 'pending', 'delivered', 'Omnis deserunt voluptas alias sit.', NULL, '2025-08-06 18:47:15', '2025-08-10 18:47:15', '2025-08-05 18:47:15', '2025-08-05 18:47:15'),
(153, 53, 'ORD20260118AA5164', 'Võ Anh Mai', 'user37@nexttech.vn', '0693753506', '2951 Phố Kha Kính Hồng', 'Buôn Ma Thuột', 172424000.00, 50000.00, 0.00, 100000.00, 0.00, 'FAKE526', 172374000.00, 'vnpay', 'pending', 'delivered', NULL, NULL, '2025-09-04 23:55:17', '2025-09-09 23:55:17', '2025-09-02 23:55:17', '2025-09-02 23:55:17'),
(154, 54, 'ORD20260118D0B926', 'Phạm Hoàng Hằng', 'user38@nexttech.vn', '0641446001', '4092 Phố Độ', 'Hồ Chí Minh', 86970000.00, 30000.00, 0.00, 0.00, 0.00, NULL, 87000000.00, 'vnpay', 'pending', 'pending', 'Aut neque facere ipsam dolor et.', NULL, NULL, NULL, '2025-12-21 04:18:56', '2025-12-21 04:18:56'),
(155, 54, 'ORD20260118364E1F', 'Phạm Hoàng Hằng', 'user38@nexttech.vn', '0641446001', '4092 Phố Độ', 'Hồ Chí Minh', 91530000.00, 75000.00, 0.00, 100000.00, 0.00, 'FAKE969', 91505000.00, 'cod', 'pending', 'shipped', NULL, NULL, '2025-09-11 12:58:12', NULL, '2025-09-10 12:58:12', '2025-09-10 12:58:12'),
(156, 54, 'ORD20260118DEB13B', 'Phạm Hoàng Hằng', 'user38@nexttech.vn', '0641446001', '4092 Phố Độ', 'Hồ Chí Minh', 26550700.00, 30000.00, 0.00, 100000.00, 0.00, 'FAKE564', 26480700.00, 'momo', 'paid', 'cancelled', NULL, '2025-07-28 23:05:57', NULL, NULL, '2025-07-28 22:24:57', '2025-07-28 22:24:57'),
(157, 54, 'ORD20260118B2776D', 'Phạm Hoàng Hằng', 'user38@nexttech.vn', '0641446001', '4092 Phố Độ', 'Hồ Chí Minh', 41860000.00, 50000.00, 0.00, 200000.00, 0.00, 'FAKE735', 41710000.00, 'cod', 'paid', 'delivered', NULL, '2025-10-10 17:04:33', '2025-10-12 16:59:33', '2025-10-16 16:59:33', '2025-10-10 16:59:33', '2025-10-10 16:59:33'),
(158, 54, 'ORD202601186EC63A', 'Phạm Hoàng Hằng', 'user38@nexttech.vn', '0641446001', '4092 Phố Độ', 'Hồ Chí Minh', 49980000.00, 30000.00, 0.00, 100000.00, 0.00, 'FAKE923', 49910000.00, 'momo', 'paid', 'delivered', NULL, '2025-10-14 14:54:28', '2025-10-17 14:30:28', '2025-10-21 14:30:28', '2025-10-14 14:30:28', '2025-10-14 14:30:28'),
(159, 55, 'ORD2026011842768C', 'Nguyễn Tuấn Hà', 'user39@nexttech.vn', '0933443405', '665 Phố Đào', 'Hà Nội', 56840000.00, 75000.00, 0.00, 0.00, 0.00, NULL, 56915000.00, 'momo', 'pending', 'shipped', NULL, NULL, '2025-12-01 19:22:42', NULL, '2025-11-29 19:22:42', '2025-11-29 19:22:42'),
(160, 55, 'ORD202601184B8186', 'Nguyễn Tuấn Hà', 'user39@nexttech.vn', '0933443405', '665 Phố Đào', 'Hà Nội', 89102100.00, 50000.00, 0.00, 100000.00, 0.00, 'FAKE646', 89052100.00, 'cod', 'paid', 'delivered', 'Ut deserunt odio fugiat.', '2025-12-15 19:07:47', '2025-12-18 18:45:47', '2025-12-22 18:45:47', '2025-12-15 18:45:47', '2025-12-15 18:45:47'),
(161, 55, 'ORD20260118E8ABBE', 'Nguyễn Tuấn Hà', 'user39@nexttech.vn', '0933443405', '665 Phố Đào', 'Hà Nội', 44750000.00, 0.00, 0.00, 200000.00, 0.00, 'FAKE737', 44550000.00, 'vnpay', 'paid', 'delivered', NULL, '2025-10-07 18:40:28', '2025-10-08 17:45:28', '2025-10-09 17:45:28', '2025-10-07 17:45:28', '2025-10-07 17:45:28'),
(162, 56, 'ORD20260118531E8D', 'Phạm Hoàng Khoa', 'user40@nexttech.vn', '0518407554', '10 Phố Dân', 'Biên Hòa', 119740000.00, 0.00, 0.00, 100000.00, 0.00, 'FAKE667', 119640000.00, 'momo', 'paid', 'shipped', 'Eligendi dolores voluptatem tempore ratione voluptatem quos nam unde.', '2025-11-08 11:14:42', '2025-11-10 10:39:42', NULL, '2025-11-08 10:39:42', '2025-11-08 10:39:42');
INSERT INTO `orders` (`id`, `user_id`, `order_number`, `customer_name`, `customer_email`, `customer_phone`, `shipping_address`, `shipping_city`, `subtotal`, `shipping_cost`, `tax`, `discount`, `combo_discount`, `voucher_code`, `total`, `payment_method`, `payment_status`, `status`, `notes`, `paid_at`, `shipped_at`, `delivered_at`, `created_at`, `updated_at`) VALUES
(163, 56, 'ORD202601182BADD8', 'Phạm Hoàng Khoa', 'user40@nexttech.vn', '0518407554', '10 Phố Dân', 'Biên Hòa', 38760000.00, 30000.00, 0.00, 0.00, 0.00, NULL, 38790000.00, 'cod', 'pending', 'pending', NULL, NULL, NULL, NULL, '2025-09-10 10:09:39', '2025-09-10 10:09:39'),
(164, 57, 'ORD202601183E332A', 'Đặng Thị Lan', 'user41@nexttech.vn', '0970072794', '1 Phố Thùy', 'Vũng Tàu', 91030000.00, 75000.00, 0.00, 100000.00, 0.00, 'FAKE932', 91005000.00, 'vnpay', 'pending', 'shipped', 'Deserunt minima vero quod delectus autem.', NULL, '2025-08-17 12:19:08', NULL, '2025-08-16 12:19:08', '2025-08-16 12:19:08'),
(165, 58, 'ORD20260118DFB030', 'Tô Văn Chi', 'user42@nexttech.vn', '0563683665', '2387 Phố Trình', 'Nam Định', 74950000.00, 0.00, 0.00, 50000.00, 0.00, 'FAKE680', 74900000.00, 'vnpay', 'paid', 'processing', 'Voluptatibus tempore nam optio labore.', '2025-11-16 17:47:18', NULL, NULL, '2025-11-16 16:52:18', '2025-11-16 16:52:18'),
(166, 58, 'ORD202601186190AE', 'Tô Văn Chi', 'user42@nexttech.vn', '0563683665', '2387 Phố Trình', 'Nam Định', 570000.00, 50000.00, 0.00, 100000.00, 0.00, 'FAKE233', 520000.00, 'vnpay', 'pending', 'pending', NULL, NULL, NULL, NULL, '2025-11-28 06:24:21', '2025-11-28 06:24:21'),
(167, 59, 'ORD20260118AFDBF8', 'Đinh Quốc Hằng', 'user43@nexttech.vn', '0610509040', '4914 Phố Tôn', 'Nam Định', 40630000.00, 50000.00, 0.00, 100000.00, 0.00, 'FAKE901', 40580000.00, 'cod', 'paid', 'delivered', 'Corrupti et placeat sed nostrum tenetur odit numquam.', '2025-08-13 21:42:03', '2025-08-16 21:12:03', '2025-08-17 21:12:03', '2025-08-13 21:12:03', '2025-08-13 21:12:03'),
(168, 59, 'ORD20260118DD1523', 'Đinh Quốc Hằng', 'user43@nexttech.vn', '0610509040', '4914 Phố Tôn', 'Nam Định', 98411400.00, 30000.00, 0.00, 0.00, 0.00, NULL, 98441400.00, 'vnpay', 'paid', 'shipped', NULL, '2025-07-21 14:17:56', '2025-07-22 13:27:56', NULL, '2025-07-21 13:27:56', '2025-07-21 13:27:56'),
(169, 59, 'ORD20260118013A98', 'Đinh Quốc Hằng', 'user43@nexttech.vn', '0610509040', '4914 Phố Tôn', 'Nam Định', 59980000.00, 50000.00, 0.00, 50000.00, 0.00, 'FAKE397', 59980000.00, 'vnpay', 'pending', 'shipped', NULL, NULL, '2025-10-10 06:16:54', NULL, '2025-10-09 06:16:54', '2025-10-09 06:16:54'),
(170, 59, 'ORD20260118D5D003', 'Đinh Quốc Hằng', 'user43@nexttech.vn', '0610509040', '4914 Phố Tôn', 'Nam Định', 16250000.00, 30000.00, 0.00, 0.00, 0.00, NULL, 16280000.00, 'vnpay', 'paid', 'delivered', 'Nostrum explicabo et aspernatur cum quia.', '2026-01-01 11:33:20', '2026-01-03 11:32:20', '2026-01-07 11:32:20', '2026-01-01 11:32:20', '2026-01-01 11:32:20'),
(171, 59, 'ORD20260118CA6EAD', 'Đinh Quốc Hằng', 'user43@nexttech.vn', '0610509040', '4914 Phố Tôn', 'Nam Định', 39764000.00, 0.00, 0.00, 0.00, 0.00, NULL, 39764000.00, 'cod', 'pending', 'processing', 'Ducimus est rerum consectetur possimus sint magnam architecto.', NULL, NULL, NULL, '2025-09-28 16:05:00', '2025-09-28 16:05:00'),
(172, 60, 'ORD202601182059E7', 'Hồ Văn Trang', 'user44@nexttech.vn', '0845025027', '7259 Phố Đôn Tiên Đoàn', 'Buôn Ma Thuột', 218016900.00, 50000.00, 0.00, 200000.00, 0.00, 'FAKE305', 217866900.00, 'momo', 'pending', 'processing', 'Eveniet et provident enim dolorum.', NULL, NULL, NULL, '2025-10-03 13:57:15', '2025-10-03 13:57:15'),
(173, 61, 'ORD202601184391A7', 'Ngô Thanh Huyền', 'user45@nexttech.vn', '0764298367', '1 Phố Kim Sương Toản', 'Biên Hòa', 73836500.00, 75000.00, 0.00, 50000.00, 0.00, 'FAKE454', 73861500.00, 'cod', 'pending', 'pending', NULL, NULL, NULL, NULL, '2025-10-08 22:09:30', '2025-10-08 22:09:30'),
(174, 61, 'ORD2026011864FA94', 'Ngô Thanh Huyền', 'user45@nexttech.vn', '0764298367', '1 Phố Kim Sương Toản', 'Biên Hòa', 136111400.00, 30000.00, 0.00, 200000.00, 0.00, 'FAKE159', 135941400.00, 'momo', 'paid', 'processing', NULL, '2025-08-09 15:10:21', NULL, NULL, '2025-08-09 14:37:21', '2025-08-09 14:37:21'),
(175, 61, 'ORD20260118555CF7', 'Ngô Thanh Huyền', 'user45@nexttech.vn', '0764298367', '1 Phố Kim Sương Toản', 'Biên Hòa', 990000.00, 50000.00, 0.00, 200000.00, 0.00, 'FAKE128', 840000.00, 'cod', 'pending', 'cancelled', 'Optio laudantium corrupti nihil fugit id quidem hic animi.', NULL, NULL, NULL, '2025-11-15 06:59:20', '2025-11-15 06:59:20'),
(176, 61, 'ORD20260118EEE596', 'Ngô Thanh Huyền', 'user45@nexttech.vn', '0764298367', '1 Phố Kim Sương Toản', 'Biên Hòa', 5380000.00, 30000.00, 0.00, 100000.00, 0.00, 'FAKE294', 5310000.00, 'vnpay', 'paid', 'shipped', NULL, '2025-12-27 07:44:16', '2025-12-30 07:26:16', NULL, '2025-12-27 07:26:16', '2025-12-27 07:26:16'),
(177, 62, 'ORD20260118EBEF33', 'Đinh Đức Khoa', 'user46@nexttech.vn', '0881773435', '91 Phố Phan Ánh Hào', 'Hồ Chí Minh', 85020000.00, 75000.00, 0.00, 0.00, 0.00, NULL, 85095000.00, 'cod', 'pending', 'processing', NULL, NULL, NULL, NULL, '2025-08-20 19:21:54', '2025-08-20 19:21:54'),
(178, 62, 'ORD20260118305B92', 'Đinh Đức Khoa', 'user46@nexttech.vn', '0881773435', '91 Phố Phan Ánh Hào', 'Hồ Chí Minh', 5395000.00, 30000.00, 0.00, 0.00, 0.00, NULL, 5425000.00, 'vnpay', 'pending', 'delivered', NULL, NULL, '2025-11-19 01:40:34', '2025-11-24 01:40:34', '2025-11-17 01:40:34', '2025-11-17 01:40:34'),
(179, 62, 'ORD20260118A2CF09', 'Đinh Đức Khoa', 'user46@nexttech.vn', '0881773435', '91 Phố Phan Ánh Hào', 'Hồ Chí Minh', 190000.00, 0.00, 0.00, 50000.00, 0.00, 'FAKE799', 140000.00, 'momo', 'pending', 'processing', NULL, NULL, NULL, NULL, '2025-09-20 22:27:17', '2025-09-20 22:27:17'),
(180, 62, 'ORD202601182B19BF', 'Đinh Đức Khoa', 'user46@nexttech.vn', '0881773435', '91 Phố Phan Ánh Hào', 'Hồ Chí Minh', 12310000.00, 75000.00, 0.00, 200000.00, 0.00, 'FAKE815', 12185000.00, 'cod', 'paid', 'delivered', NULL, '2026-01-17 19:14:40', '2026-01-19 18:51:40', '2026-01-21 18:51:40', '2026-01-17 18:51:40', '2026-01-17 18:51:40'),
(181, 62, 'ORD2026011883865E', 'Đinh Đức Khoa', 'user46@nexttech.vn', '0881773435', '91 Phố Phan Ánh Hào', 'Hồ Chí Minh', 60442000.00, 30000.00, 0.00, 100000.00, 0.00, 'FAKE466', 60372000.00, 'momo', 'paid', 'pending', NULL, '2025-11-04 14:04:31', NULL, NULL, '2025-11-04 13:57:31', '2025-11-04 13:57:31'),
(182, 63, 'ORD2026011893FBE4', 'Hồ Anh Tài', 'user47@nexttech.vn', '0572527710', '9271 Phố Hình Phượng Tuyến', 'Cần Thơ', 115746000.00, 0.00, 0.00, 0.00, 0.00, NULL, 115746000.00, 'momo', 'pending', 'processing', NULL, NULL, NULL, NULL, '2025-12-23 01:54:38', '2025-12-23 01:54:38'),
(183, 64, 'ORD202601183326ED', 'Huỳnh Minh Nam', 'user48@nexttech.vn', '0896752445', '28 Phố Uông Nữ Di', 'Vinh', 80940000.00, 30000.00, 0.00, 200000.00, 0.00, 'FAKE996', 80770000.00, 'cod', 'paid', 'delivered', NULL, '2025-10-26 04:15:24', '2025-10-28 04:01:24', '2025-10-29 04:01:24', '2025-10-26 04:01:24', '2025-10-26 04:01:24'),
(184, 64, 'ORD20260118F8B4D4', 'Huỳnh Minh Nam', 'user48@nexttech.vn', '0896752445', '28 Phố Uông Nữ Di', 'Vinh', 27980000.00, 30000.00, 0.00, 100000.00, 0.00, 'FAKE704', 27910000.00, 'cod', 'pending', 'cancelled', NULL, NULL, NULL, NULL, '2026-01-02 02:45:10', '2026-01-02 02:45:10'),
(185, 65, 'ORD20260118741064', 'Đặng Quốc Hà', 'user49@nexttech.vn', '0574036858', '4 Phố Thân Tuệ Kỷ', 'Cần Thơ', 113950000.00, 75000.00, 0.00, 200000.00, 0.00, 'FAKE518', 113825000.00, 'cod', 'pending', 'pending', NULL, NULL, NULL, NULL, '2025-09-26 01:42:38', '2025-09-26 01:42:38'),
(186, 65, 'ORD20260118EEA5AE', 'Đặng Quốc Hà', 'user49@nexttech.vn', '0574036858', '4 Phố Thân Tuệ Kỷ', 'Cần Thơ', 148804000.00, 30000.00, 0.00, 0.00, 0.00, NULL, 148834000.00, 'vnpay', 'pending', 'shipped', 'Quasi recusandae qui dolor et et qui est.', NULL, '2025-09-25 05:30:41', NULL, '2025-09-22 05:30:41', '2025-09-22 05:30:41'),
(187, 65, 'ORD2026011810096A', 'Đặng Quốc Hà', 'user49@nexttech.vn', '0574036858', '4 Phố Thân Tuệ Kỷ', 'Cần Thơ', 580000.00, 30000.00, 0.00, 100000.00, 0.00, 'FAKE186', 510000.00, 'momo', 'paid', 'delivered', NULL, '2025-08-26 03:11:35', '2025-08-29 02:20:35', '2025-09-01 02:20:35', '2025-08-26 02:20:35', '2025-08-26 02:20:35'),
(188, 66, 'ORD20260118F58CEF', 'Ngô Hoàng Bình', 'user50@nexttech.vn', '0780979806', '4643 Phố Phi Đình Dân', 'Hà Nội', 135112100.00, 30000.00, 0.00, 100000.00, 0.00, 'FAKE330', 135042100.00, 'vnpay', 'pending', 'processing', NULL, NULL, NULL, NULL, '2025-08-03 10:23:45', '2025-08-03 10:23:45'),
(189, 67, 'ORD202601188ABCE7', 'Trần Đức Dũng', 'user51@nexttech.vn', '0442606963', '1629 Phố Lư San Hương', 'Biên Hòa', 2690000.00, 50000.00, 0.00, 0.00, 0.00, NULL, 2740000.00, 'momo', 'pending', 'delivered', NULL, NULL, '2025-10-28 12:31:39', '2025-11-01 12:31:39', '2025-10-25 12:31:39', '2025-10-25 12:31:39'),
(190, 67, 'ORD20260118280267', 'Trần Đức Dũng', 'user51@nexttech.vn', '0442606963', '1629 Phố Lư San Hương', 'Biên Hòa', 38250000.00, 75000.00, 0.00, 50000.00, 0.00, 'FAKE890', 38275000.00, 'cod', 'pending', 'processing', NULL, NULL, NULL, NULL, '2025-07-20 14:28:36', '2025-07-20 14:28:36'),
(191, 68, 'ORD202601185C602C', 'Huỳnh Thị Vinh', 'user52@nexttech.vn', '0662873950', '5146 Phố Hy Bào Khang', 'Hạ Long', 80390000.00, 50000.00, 0.00, 200000.00, 0.00, 'FAKE766', 80240000.00, 'momo', 'paid', 'cancelled', NULL, '2025-11-07 19:06:43', NULL, NULL, '2025-11-07 18:53:43', '2025-11-07 18:53:43'),
(192, 68, 'ORD202601186DF94F', 'Huỳnh Thị Vinh', 'user52@nexttech.vn', '0662873950', '5146 Phố Hy Bào Khang', 'Hạ Long', 16682000.00, 30000.00, 0.00, 50000.00, 0.00, 'FAKE827', 16662000.00, 'vnpay', 'paid', 'cancelled', NULL, '2025-12-24 00:57:12', NULL, NULL, '2025-12-24 00:23:12', '2025-12-24 00:23:12'),
(193, 69, 'ORD20260118AD856F', 'Đỗ Hoàng Tuấn', 'user53@nexttech.vn', '0544463187', '96 Phố Ánh Khuyên Khanh', 'Biên Hòa', 47950000.00, 0.00, 0.00, 50000.00, 0.00, 'FAKE607', 47900000.00, 'vnpay', 'paid', 'cancelled', 'Perferendis in consequatur tenetur quia possimus dolores ab.', '2026-01-15 01:30:10', NULL, NULL, '2026-01-15 01:12:10', '2026-01-15 01:12:10'),
(194, 69, 'ORD20260118384638', 'Đỗ Hoàng Tuấn', 'user53@nexttech.vn', '0544463187', '96 Phố Ánh Khuyên Khanh', 'Biên Hòa', 90756000.00, 75000.00, 0.00, 0.00, 0.00, NULL, 90831000.00, 'vnpay', 'paid', 'delivered', NULL, '2025-09-25 11:58:44', '2025-09-28 11:21:44', '2025-10-03 11:21:44', '2025-09-25 11:21:44', '2025-09-25 11:21:44'),
(195, 69, 'ORD202601187E86BB', 'Đỗ Hoàng Tuấn', 'user53@nexttech.vn', '0544463187', '96 Phố Ánh Khuyên Khanh', 'Biên Hòa', 25990000.00, 0.00, 0.00, 200000.00, 0.00, 'FAKE676', 25790000.00, 'cod', 'paid', 'delivered', 'Quod saepe dolorem rerum natus.', '2025-11-13 22:18:26', '2025-11-15 22:04:26', '2025-11-16 22:04:26', '2025-11-13 22:04:26', '2025-11-13 22:04:26'),
(196, 69, 'ORD2026011850A8B9', 'Đỗ Hoàng Tuấn', 'user53@nexttech.vn', '0544463187', '96 Phố Ánh Khuyên Khanh', 'Biên Hòa', 14392000.00, 75000.00, 0.00, 0.00, 0.00, NULL, 14467000.00, 'cod', 'pending', 'pending', 'Voluptas architecto ipsam et.', NULL, NULL, NULL, '2025-12-21 01:28:14', '2025-12-21 01:28:14'),
(197, 69, 'ORD202601181A5793', 'Đỗ Hoàng Tuấn', 'user53@nexttech.vn', '0544463187', '96 Phố Ánh Khuyên Khanh', 'Biên Hòa', 177736000.00, 75000.00, 0.00, 0.00, 0.00, NULL, 177811000.00, 'cod', 'pending', 'pending', NULL, NULL, NULL, NULL, '2025-11-29 21:08:44', '2025-11-29 21:08:44'),
(198, 70, 'ORD202601180D3A94', 'Dương Tuấn Phong', 'user54@nexttech.vn', '0881233536', '11 Phố Lều Ngà Thủy', 'Hà Nội', 3660000.00, 50000.00, 0.00, 50000.00, 0.00, 'FAKE613', 3660000.00, 'vnpay', 'paid', 'delivered', NULL, '2025-12-26 00:27:36', '2025-12-27 23:33:36', '2025-12-30 23:33:36', '2025-12-25 23:33:36', '2025-12-25 23:33:36'),
(199, 70, 'ORD202601180F4E0B', 'Dương Tuấn Phong', 'user54@nexttech.vn', '0881233536', '11 Phố Lều Ngà Thủy', 'Hà Nội', 1180000.00, 75000.00, 0.00, 0.00, 0.00, NULL, 1255000.00, 'vnpay', 'paid', 'delivered', NULL, '2025-09-26 13:27:15', '2025-09-28 12:44:15', '2025-10-03 12:44:15', '2025-09-26 12:44:15', '2025-09-26 12:44:15'),
(200, 71, 'ORD2026011801D6D2', 'Lê Minh An', 'user55@nexttech.vn', '0395143051', '552 Phố Điền Đan Trinh', 'Nam Định', 33650000.00, 50000.00, 0.00, 0.00, 0.00, NULL, 33700000.00, 'cod', 'pending', 'pending', 'Occaecati quam omnis voluptatem voluptas commodi et.', NULL, NULL, NULL, '2025-12-04 13:08:26', '2025-12-04 13:08:26'),
(201, 71, 'ORD202601185E0465', 'Lê Minh An', 'user55@nexttech.vn', '0395143051', '552 Phố Điền Đan Trinh', 'Nam Định', 42661400.00, 30000.00, 0.00, 50000.00, 0.00, 'FAKE183', 42641400.00, 'vnpay', 'paid', 'delivered', NULL, '2025-11-27 05:09:04', '2025-11-29 04:43:04', '2025-12-03 04:43:04', '2025-11-27 04:43:04', '2025-11-27 04:43:04'),
(202, 71, 'ORD20260118313412', 'Lê Minh An', 'user55@nexttech.vn', '0395143051', '552 Phố Điền Đan Trinh', 'Nam Định', 33582000.00, 75000.00, 0.00, 100000.00, 0.00, 'FAKE606', 33557000.00, 'cod', 'pending', 'shipped', 'Facere ab quos similique vero expedita.', NULL, '2025-09-28 12:49:13', NULL, '2025-09-26 12:49:13', '2025-09-26 12:49:13'),
(203, 71, 'ORD202601182C928C', 'Lê Minh An', 'user55@nexttech.vn', '0395143051', '552 Phố Điền Đan Trinh', 'Nam Định', 18432000.00, 50000.00, 0.00, 50000.00, 0.00, 'FAKE397', 18432000.00, 'momo', 'pending', 'pending', NULL, NULL, NULL, NULL, '2025-09-26 18:13:33', '2025-09-26 18:13:33'),
(204, 71, 'ORD20260118C9A852', 'Lê Minh An', 'user55@nexttech.vn', '0395143051', '552 Phố Điền Đan Trinh', 'Nam Định', 89970000.00, 50000.00, 0.00, 200000.00, 0.00, 'FAKE474', 89820000.00, 'vnpay', 'paid', 'delivered', NULL, '2025-08-14 03:56:07', '2025-08-15 03:25:07', '2025-08-20 03:25:07', '2025-08-14 03:25:07', '2025-08-14 03:25:07'),
(205, 72, 'ORD2026011818C66D', 'Dương Văn An', 'user56@nexttech.vn', '0805907914', '369 Phố Đái Phúc Mỹ', 'Buôn Ma Thuột', 46850000.00, 30000.00, 0.00, 100000.00, 0.00, 'FAKE688', 46780000.00, 'momo', 'pending', 'shipped', NULL, NULL, '2026-01-17 23:43:17', NULL, '2026-01-15 23:43:17', '2026-01-15 23:43:17'),
(206, 72, 'ORD20260118015EB8', 'Dương Văn An', 'user56@nexttech.vn', '0805907914', '369 Phố Đái Phúc Mỹ', 'Buôn Ma Thuột', 68166000.00, 0.00, 0.00, 0.00, 0.00, NULL, 68166000.00, 'momo', 'pending', 'pending', NULL, NULL, NULL, NULL, '2025-12-08 03:20:03', '2025-12-08 03:20:03'),
(207, 72, 'ORD20260118CB7F6E', 'Dương Văn An', 'user56@nexttech.vn', '0805907914', '369 Phố Đái Phúc Mỹ', 'Buôn Ma Thuột', 3480700.00, 75000.00, 0.00, 100000.00, 0.00, 'FAKE330', 3455700.00, 'vnpay', 'paid', 'shipped', NULL, '2025-08-03 17:02:40', '2025-08-04 16:20:40', NULL, '2025-08-03 16:20:40', '2025-08-03 16:20:40'),
(208, 72, 'ORD202601180F3FDB', 'Dương Văn An', 'user56@nexttech.vn', '0805907914', '369 Phố Đái Phúc Mỹ', 'Buôn Ma Thuột', 6870000.00, 75000.00, 0.00, 200000.00, 0.00, 'FAKE965', 6745000.00, 'vnpay', 'pending', 'pending', NULL, NULL, NULL, NULL, '2025-08-07 10:00:22', '2025-08-07 10:00:22'),
(209, 72, 'ORD202601181DEDCB', 'Dương Văn An', 'user56@nexttech.vn', '0805907914', '369 Phố Đái Phúc Mỹ', 'Buôn Ma Thuột', 5670000.00, 50000.00, 0.00, 200000.00, 0.00, 'FAKE633', 5520000.00, 'momo', 'paid', 'cancelled', 'Nemo placeat iste quisquam.', '2025-08-06 00:16:39', NULL, NULL, '2025-08-05 23:35:39', '2025-08-05 23:35:39'),
(210, 73, 'ORD20260118C6AC8E', 'Nguyễn Thanh Khoa', 'user57@nexttech.vn', '0619440647', '368 Phố Dư Hoàn Thy', 'Hà Nội', 94156900.00, 0.00, 0.00, 0.00, 0.00, NULL, 94156900.00, 'cod', 'paid', 'delivered', NULL, '2025-12-16 05:20:59', '2025-12-17 05:04:59', '2025-12-21 05:04:59', '2025-12-16 05:04:59', '2025-12-16 05:04:59'),
(211, 73, 'ORD202601185FF18F', 'Nguyễn Thanh Khoa', 'user57@nexttech.vn', '0619440647', '368 Phố Dư Hoàn Thy', 'Hà Nội', 43980000.00, 75000.00, 0.00, 100000.00, 0.00, 'FAKE133', 43955000.00, 'cod', 'pending', 'shipped', NULL, NULL, '2025-11-08 03:33:23', NULL, '2025-11-05 03:33:23', '2025-11-05 03:33:23'),
(212, 73, 'ORD202601185E0CE0', 'Nguyễn Thanh Khoa', 'user57@nexttech.vn', '0619440647', '368 Phố Dư Hoàn Thy', 'Hà Nội', 106950000.00, 75000.00, 0.00, 0.00, 0.00, NULL, 107025000.00, 'momo', 'paid', 'shipped', NULL, '2025-10-29 09:09:58', '2025-10-31 08:30:58', NULL, '2025-10-29 08:30:58', '2025-10-29 08:30:58'),
(213, 73, 'ORD202601187D406E', 'Nguyễn Thanh Khoa', 'user57@nexttech.vn', '0619440647', '368 Phố Dư Hoàn Thy', 'Hà Nội', 72650000.00, 30000.00, 0.00, 0.00, 0.00, NULL, 72680000.00, 'momo', 'pending', 'processing', NULL, NULL, NULL, NULL, '2025-09-12 00:06:03', '2025-09-12 00:06:03'),
(214, 73, 'ORD202601183A2DB9', 'Nguyễn Thanh Khoa', 'user57@nexttech.vn', '0619440647', '368 Phố Dư Hoàn Thy', 'Hà Nội', 92640000.00, 75000.00, 0.00, 0.00, 0.00, NULL, 92715000.00, 'vnpay', 'pending', 'shipped', NULL, NULL, '2025-09-05 05:37:14', NULL, '2025-09-03 05:37:14', '2025-09-03 05:37:14'),
(215, 74, 'ORD2026011850C430', 'Tô Anh Dũng', 'user58@nexttech.vn', '0621976956', '946 Phố Hội', 'Đà Nẵng', 202430000.00, 50000.00, 0.00, 50000.00, 0.00, 'FAKE992', 202430000.00, 'momo', 'pending', 'cancelled', NULL, NULL, NULL, NULL, '2025-08-27 03:43:58', '2025-08-27 03:43:58'),
(216, 74, 'ORD20260118BBC990', 'Tô Anh Dũng', 'user58@nexttech.vn', '0621976956', '946 Phố Hội', 'Đà Nẵng', 79960000.00, 30000.00, 0.00, 200000.00, 0.00, 'FAKE473', 79790000.00, 'momo', 'pending', 'pending', NULL, NULL, NULL, NULL, '2025-09-11 00:05:31', '2025-09-11 00:05:31'),
(217, 75, 'ORD20260118468A14', 'Mai Anh Hạnh', 'user59@nexttech.vn', '0726689880', '758 Phố Định', 'Buôn Ma Thuột', 40452000.00, 30000.00, 0.00, 0.00, 0.00, NULL, 40482000.00, 'cod', 'pending', 'cancelled', NULL, NULL, NULL, NULL, '2025-12-05 22:05:56', '2025-12-05 22:05:56'),
(218, 75, 'ORD20260118DDF85B', 'Mai Anh Hạnh', 'user59@nexttech.vn', '0726689880', '758 Phố Định', 'Buôn Ma Thuột', 45470000.00, 50000.00, 0.00, 50000.00, 0.00, 'FAKE553', 45470000.00, 'cod', 'pending', 'pending', NULL, NULL, NULL, NULL, '2025-09-20 20:13:16', '2025-09-20 20:13:16'),
(219, 75, 'ORD2026011810FD82', 'Mai Anh Hạnh', 'user59@nexttech.vn', '0726689880', '758 Phố Định', 'Buôn Ma Thuột', 36454000.00, 30000.00, 0.00, 200000.00, 0.00, 'FAKE563', 36284000.00, 'cod', 'pending', 'cancelled', 'Ut et eum necessitatibus hic velit voluptatibus.', NULL, NULL, NULL, '2025-12-20 16:25:58', '2025-12-20 16:25:58'),
(220, 75, 'ORD2026011864254E', 'Mai Anh Hạnh', 'user59@nexttech.vn', '0726689880', '758 Phố Định', 'Buôn Ma Thuột', 146510000.00, 50000.00, 0.00, 100000.00, 0.00, 'FAKE353', 146460000.00, 'cod', 'pending', 'processing', NULL, NULL, NULL, NULL, '2025-12-08 19:15:38', '2025-12-08 19:15:38'),
(221, 75, 'ORD2026011889C569', 'Mai Anh Hạnh', 'user59@nexttech.vn', '0726689880', '758 Phố Định', 'Buôn Ma Thuột', 78764000.00, 0.00, 0.00, 0.00, 0.00, NULL, 78764000.00, 'cod', 'pending', 'pending', NULL, NULL, NULL, NULL, '2025-09-19 06:46:31', '2025-09-19 06:46:31'),
(222, 76, 'ORD20260118D81615', 'Huỳnh Hoàng Lan', 'user60@nexttech.vn', '0962627266', '265 Phố Tăng Canh Đan', 'Hồ Chí Minh', 136936900.00, 50000.00, 0.00, 0.00, 0.00, NULL, 136986900.00, 'momo', 'paid', 'cancelled', 'Suscipit id et et minus.', '2025-10-22 23:43:04', NULL, NULL, '2025-10-22 23:04:04', '2025-10-22 23:04:04'),
(223, 76, 'ORD20260118206675', 'Huỳnh Hoàng Lan', 'user60@nexttech.vn', '0962627266', '265 Phố Tăng Canh Đan', 'Hồ Chí Minh', 92542300.00, 30000.00, 0.00, 200000.00, 0.00, 'FAKE279', 92372300.00, 'cod', 'pending', 'cancelled', NULL, NULL, NULL, NULL, '2025-11-03 06:06:39', '2025-11-03 06:06:39'),
(224, 76, 'ORD202601186660F5', 'Huỳnh Hoàng Lan', 'user60@nexttech.vn', '0962627266', '265 Phố Tăng Canh Đan', 'Hồ Chí Minh', 105640000.00, 30000.00, 0.00, 50000.00, 0.00, 'FAKE858', 105620000.00, 'vnpay', 'pending', 'delivered', NULL, NULL, '2025-10-02 09:22:04', '2025-10-03 09:22:04', '2025-09-30 09:22:04', '2025-09-30 09:22:04'),
(225, 76, 'ORD2026011893F4A6', 'Huỳnh Hoàng Lan', 'user60@nexttech.vn', '0962627266', '265 Phố Tăng Canh Đan', 'Hồ Chí Minh', 54870000.00, 0.00, 0.00, 100000.00, 0.00, 'FAKE459', 54770000.00, 'momo', 'pending', 'delivered', NULL, NULL, '2025-11-03 04:48:47', '2025-11-04 04:48:47', '2025-11-02 04:48:47', '2025-11-02 04:48:47'),
(226, 76, 'ORD202601180AF67F', 'Huỳnh Hoàng Lan', 'user60@nexttech.vn', '0962627266', '265 Phố Tăng Canh Đan', 'Hồ Chí Minh', 176910000.00, 0.00, 0.00, 0.00, 0.00, NULL, 176910000.00, 'vnpay', 'pending', 'processing', 'Explicabo saepe debitis quasi blanditiis numquam.', NULL, NULL, NULL, '2025-12-15 01:14:03', '2025-12-15 01:14:03'),
(227, 77, 'ORD20260118D51E5E', 'Nguyễn Anh Thư', 'user61@nexttech.vn', '0849340122', '611 Phố Mộc Chương Khanh', 'Hà Nội', 165331900.00, 50000.00, 0.00, 200000.00, 0.00, 'FAKE532', 165181900.00, 'cod', 'pending', 'shipped', 'Sed velit sequi ad minima aut.', NULL, '2025-10-22 17:39:04', NULL, '2025-10-20 17:39:04', '2025-10-20 17:39:04'),
(228, 77, 'ORD20260118EBA8C2', 'Nguyễn Anh Thư', 'user61@nexttech.vn', '0849340122', '611 Phố Mộc Chương Khanh', 'Hà Nội', 12990000.00, 75000.00, 0.00, 50000.00, 0.00, 'FAKE172', 13015000.00, 'vnpay', 'paid', 'shipped', NULL, '2025-09-25 16:25:56', '2025-09-28 16:02:56', NULL, '2025-09-25 16:02:56', '2025-09-25 16:02:56'),
(229, 77, 'ORD202601182C0EBB', 'Nguyễn Anh Thư', 'user61@nexttech.vn', '0849340122', '611 Phố Mộc Chương Khanh', 'Hà Nội', 42382000.00, 50000.00, 0.00, 100000.00, 0.00, 'FAKE202', 42332000.00, 'vnpay', 'paid', 'shipped', NULL, '2025-10-19 12:37:44', '2025-10-20 11:46:44', NULL, '2025-10-19 11:46:44', '2025-10-19 11:46:44'),
(230, 77, 'ORD20260118C42FFE', 'Nguyễn Anh Thư', 'user61@nexttech.vn', '0849340122', '611 Phố Mộc Chương Khanh', 'Hà Nội', 132300000.00, 50000.00, 0.00, 200000.00, 0.00, 'FAKE796', 132150000.00, 'cod', 'pending', 'processing', 'Aut ipsam quibusdam cum perspiciatis rem sed.', NULL, NULL, NULL, '2026-01-11 08:20:38', '2026-01-11 08:20:38'),
(231, 78, 'ORD20260118166055', 'Trịnh Quốc Thư', 'user62@nexttech.vn', '0893457116', '966 Phố Hàng Hải Nhiên', 'Hải Phòng', 40850000.00, 50000.00, 0.00, 200000.00, 0.00, 'FAKE361', 40700000.00, 'vnpay', 'pending', 'pending', NULL, NULL, NULL, NULL, '2025-10-30 14:01:05', '2025-10-30 14:01:05'),
(232, 78, 'ORD2026011886399A', 'Trịnh Quốc Thư', 'user62@nexttech.vn', '0893457116', '966 Phố Hàng Hải Nhiên', 'Hải Phòng', 43980000.00, 75000.00, 0.00, 0.00, 0.00, NULL, 44055000.00, 'cod', 'paid', 'delivered', NULL, '2025-11-09 19:09:53', '2025-11-10 19:02:53', '2025-11-15 19:02:53', '2025-11-09 19:02:53', '2025-11-09 19:02:53'),
(233, 78, 'ORD202601182C1D5A', 'Trịnh Quốc Thư', 'user62@nexttech.vn', '0893457116', '966 Phố Hàng Hải Nhiên', 'Hải Phòng', 91930000.00, 50000.00, 0.00, 200000.00, 0.00, 'FAKE656', 91780000.00, 'momo', 'paid', 'pending', NULL, '2025-10-19 02:43:08', NULL, NULL, '2025-10-19 02:07:08', '2025-10-19 02:07:08'),
(234, 78, 'ORD2026011828A5F5', 'Trịnh Quốc Thư', 'user62@nexttech.vn', '0893457116', '966 Phố Hàng Hải Nhiên', 'Hải Phòng', 6150000.00, 30000.00, 0.00, 50000.00, 0.00, 'FAKE288', 6130000.00, 'momo', 'pending', 'pending', 'Rerum cum saepe accusamus nihil.', NULL, NULL, NULL, '2026-01-01 08:44:46', '2026-01-01 08:44:46'),
(235, 79, 'ORD20260118188C35', 'Ngô Thanh Quân', 'user63@nexttech.vn', '0942748532', '7 Phố Ong Thoại Luận', 'Nam Định', 5070000.00, 30000.00, 0.00, 100000.00, 0.00, 'FAKE799', 5000000.00, 'momo', 'paid', 'pending', NULL, '2025-11-18 17:19:17', NULL, NULL, '2025-11-18 16:27:17', '2025-11-18 16:27:17'),
(236, 79, 'ORD202601188532F2', 'Ngô Thanh Quân', 'user63@nexttech.vn', '0942748532', '7 Phố Ong Thoại Luận', 'Nam Định', 43980000.00, 30000.00, 0.00, 50000.00, 0.00, 'FAKE728', 43960000.00, 'vnpay', 'pending', 'delivered', NULL, NULL, '2025-11-08 04:41:50', '2025-11-09 04:41:50', '2025-11-07 04:41:50', '2025-11-07 04:41:50'),
(237, 80, 'ORD202601182D13A6', 'Lê Anh Nam', 'user64@nexttech.vn', '0735947136', '60 Phố Trần', 'Hạ Long', 49970000.00, 75000.00, 0.00, 50000.00, 0.00, 'FAKE607', 49995000.00, 'vnpay', 'pending', 'pending', NULL, NULL, NULL, NULL, '2026-01-03 00:35:47', '2026-01-03 00:35:47'),
(238, 81, 'ORD20260118997F2E', 'Lý Hữu Khoa', 'user65@nexttech.vn', '0716946137', '9 Phố Nhậm Văn Tài', 'Quy Nhơn', 56944000.00, 30000.00, 0.00, 100000.00, 0.00, 'FAKE808', 56874000.00, 'cod', 'pending', 'pending', NULL, NULL, NULL, NULL, '2026-01-14 08:03:45', '2026-01-14 08:03:45'),
(239, 81, 'ORD202601182077CB', 'Lý Hữu Khoa', 'user65@nexttech.vn', '0716946137', '9 Phố Nhậm Văn Tài', 'Quy Nhơn', 25520000.00, 75000.00, 0.00, 100000.00, 0.00, 'FAKE984', 25495000.00, 'momo', 'pending', 'cancelled', NULL, NULL, NULL, NULL, '2025-10-28 01:06:07', '2025-10-28 01:06:07'),
(240, 81, 'ORD20260118C28DD3', 'Lý Hữu Khoa', 'user65@nexttech.vn', '0716946137', '9 Phố Nhậm Văn Tài', 'Quy Nhơn', 23197500.00, 75000.00, 0.00, 200000.00, 0.00, 'FAKE441', 23072500.00, 'cod', 'paid', 'delivered', NULL, '2025-09-03 12:03:41', '2025-09-05 11:06:41', '2025-09-06 11:06:41', '2025-09-03 11:06:41', '2025-09-03 11:06:41'),
(241, 82, 'ORD20260118656812', 'Võ Hữu Phương', 'user66@nexttech.vn', '0856783446', '248 Phố Lỳ', 'Nam Định', 6647100.00, 30000.00, 0.00, 200000.00, 0.00, 'FAKE587', 6477100.00, 'momo', 'paid', 'shipped', NULL, '2025-09-17 07:45:26', '2025-09-20 07:43:26', NULL, '2025-09-17 07:43:26', '2025-09-17 07:43:26'),
(242, 83, 'ORD2026011864A149', 'Nguyễn Quốc Hà', 'user67@nexttech.vn', '0404878925', '765 Phố Hứa', 'Nha Trang', 45837500.00, 30000.00, 0.00, 0.00, 0.00, NULL, 45867500.00, 'momo', 'pending', 'shipped', NULL, NULL, '2025-09-25 09:41:36', NULL, '2025-09-23 09:41:36', '2025-09-23 09:41:36'),
(243, 83, 'ORD202601180BFE20', 'Nguyễn Quốc Hà', 'user67@nexttech.vn', '0404878925', '765 Phố Hứa', 'Nha Trang', 229400000.00, 0.00, 0.00, 200000.00, 0.00, 'FAKE316', 229200000.00, 'vnpay', 'pending', 'shipped', NULL, NULL, '2025-07-31 16:43:43', NULL, '2025-07-28 16:43:43', '2025-07-28 16:43:43'),
(244, 83, 'ORD202601183C7AA3', 'Nguyễn Quốc Hà', 'user67@nexttech.vn', '0404878925', '765 Phố Hứa', 'Nha Trang', 123126000.00, 0.00, 0.00, 50000.00, 0.00, 'FAKE673', 123076000.00, 'cod', 'pending', 'cancelled', 'Incidunt rerum animi in et.', NULL, NULL, NULL, '2026-01-15 14:45:05', '2026-01-15 14:45:05'),
(245, 83, 'ORD20260118DF5BCF', 'Nguyễn Quốc Hà', 'user67@nexttech.vn', '0404878925', '765 Phố Hứa', 'Nha Trang', 72270000.00, 30000.00, 0.00, 100000.00, 0.00, 'FAKE204', 72200000.00, 'cod', 'pending', 'pending', NULL, NULL, NULL, NULL, '2025-11-04 18:31:21', '2025-11-04 18:31:21'),
(246, 84, 'ORD202601185711BA', 'Bùi Tuấn Hằng', 'user68@nexttech.vn', '0666810512', '98 Phố Triệu Hiền Lam', 'Hồ Chí Minh', 64340000.00, 30000.00, 0.00, 50000.00, 0.00, 'FAKE888', 64320000.00, 'cod', 'pending', 'shipped', NULL, NULL, '2025-08-19 09:55:50', NULL, '2025-08-18 09:55:50', '2025-08-18 09:55:50'),
(247, 84, 'ORD202601182A87E6', 'Bùi Tuấn Hằng', 'user68@nexttech.vn', '0666810512', '98 Phố Triệu Hiền Lam', 'Hồ Chí Minh', 124096000.00, 75000.00, 0.00, 0.00, 0.00, NULL, 124171000.00, 'momo', 'pending', 'shipped', NULL, NULL, '2025-10-24 12:16:01', NULL, '2025-10-23 12:16:01', '2025-10-23 12:16:01'),
(248, 84, 'ORD202601183200CB', 'Bùi Tuấn Hằng', 'user68@nexttech.vn', '0666810512', '98 Phố Triệu Hiền Lam', 'Hồ Chí Minh', 5672100.00, 75000.00, 0.00, 0.00, 0.00, NULL, 5747100.00, 'momo', 'pending', 'cancelled', NULL, NULL, NULL, NULL, '2025-12-05 07:32:15', '2025-12-05 07:32:15'),
(249, 85, 'ORD20260118346DF8', 'Huỳnh Đức Dũng', 'user69@nexttech.vn', '0741932208', '9 Phố Ty Mẫn Phi', 'Thái Nguyên', 103110000.00, 30000.00, 0.00, 100000.00, 0.00, 'FAKE284', 103040000.00, 'momo', 'paid', 'cancelled', NULL, '2025-10-09 13:45:23', NULL, NULL, '2025-10-09 12:46:23', '2025-10-09 12:46:23'),
(250, 85, 'ORD202601185FC05E', 'Huỳnh Đức Dũng', 'user69@nexttech.vn', '0741932208', '9 Phố Ty Mẫn Phi', 'Thái Nguyên', 21172000.00, 30000.00, 0.00, 50000.00, 0.00, 'FAKE958', 21152000.00, 'cod', 'paid', 'delivered', NULL, '2025-11-14 16:28:21', '2025-11-15 16:13:21', '2025-11-17 16:13:21', '2025-11-14 16:13:21', '2025-11-14 16:13:21'),
(251, 85, 'ORD20260118B30C66', 'Huỳnh Đức Dũng', 'user69@nexttech.vn', '0741932208', '9 Phố Ty Mẫn Phi', 'Thái Nguyên', 89812100.00, 75000.00, 0.00, 200000.00, 0.00, 'FAKE486', 89687100.00, 'vnpay', 'paid', 'shipped', 'Ipsam reprehenderit non enim quod quam culpa.', '2026-01-08 00:57:27', '2026-01-09 00:55:27', NULL, '2026-01-08 00:55:27', '2026-01-08 00:55:27'),
(252, 85, 'ORD20260118C27FCD', 'Huỳnh Đức Dũng', 'user69@nexttech.vn', '0741932208', '9 Phố Ty Mẫn Phi', 'Thái Nguyên', 94950000.00, 75000.00, 0.00, 200000.00, 0.00, 'FAKE361', 94825000.00, 'cod', 'pending', 'processing', NULL, NULL, NULL, NULL, '2025-10-17 11:06:05', '2025-10-17 11:06:05'),
(253, 86, 'ORD202601187F0A8B', 'Vũ Thị Hùng', 'user70@nexttech.vn', '0692806836', '714 Phố Ma Đăng Cầm', 'Buôn Ma Thuột', 80772300.00, 75000.00, 0.00, 100000.00, 0.00, 'FAKE954', 80747300.00, 'cod', 'pending', 'cancelled', 'Assumenda ad magnam sit quo ut sit.', NULL, NULL, NULL, '2025-12-03 21:23:39', '2025-12-03 21:23:39'),
(254, 86, 'ORD20260118079A08', 'Vũ Thị Hùng', 'user70@nexttech.vn', '0692806836', '714 Phố Ma Đăng Cầm', 'Buôn Ma Thuột', 104910000.00, 50000.00, 0.00, 100000.00, 0.00, 'FAKE353', 104860000.00, 'cod', 'pending', 'cancelled', NULL, NULL, NULL, NULL, '2025-12-18 14:53:10', '2025-12-18 14:53:10'),
(255, 86, 'ORD20260118DAA05D', 'Vũ Thị Hùng', 'user70@nexttech.vn', '0692806836', '714 Phố Ma Đăng Cầm', 'Buôn Ma Thuột', 177334600.00, 50000.00, 0.00, 200000.00, 0.00, 'FAKE323', 177184600.00, 'momo', 'paid', 'delivered', NULL, '2025-08-14 05:17:26', '2025-08-15 04:37:26', '2025-08-20 04:37:26', '2025-08-14 04:37:26', '2025-08-14 04:37:26'),
(256, 87, 'ORD20260118BD2D51', 'Phan Hữu Vinh', 'user71@nexttech.vn', '0894229856', '89 Phố Ân', 'Hạ Long', 47350000.00, 30000.00, 0.00, 100000.00, 0.00, 'FAKE928', 47280000.00, 'cod', 'pending', 'shipped', NULL, NULL, '2025-11-22 06:04:56', NULL, '2025-11-21 06:04:56', '2025-11-21 06:04:56'),
(257, 87, 'ORD2026011817566D', 'Phan Hữu Vinh', 'user71@nexttech.vn', '0894229856', '89 Phố Ân', 'Hạ Long', 74950000.00, 0.00, 0.00, 0.00, 0.00, NULL, 74950000.00, 'cod', 'pending', 'pending', NULL, NULL, NULL, NULL, '2025-08-13 20:42:47', '2025-08-13 20:42:47'),
(258, 88, 'ORD20260118BC390B', 'Đinh Thị Quân', 'user72@nexttech.vn', '0417842228', '8 Phố Nghiêm Việt Ngạn', 'Huế', 143940000.00, 30000.00, 0.00, 0.00, 0.00, NULL, 143970000.00, 'vnpay', 'paid', 'pending', 'Voluptate voluptates qui a error voluptas.', '2025-11-20 20:37:48', NULL, NULL, '2025-11-20 19:49:48', '2025-11-20 19:49:48'),
(259, 88, 'ORD202601187E350E', 'Đinh Thị Quân', 'user72@nexttech.vn', '0417842228', '8 Phố Nghiêm Việt Ngạn', 'Huế', 15980000.00, 50000.00, 0.00, 0.00, 0.00, NULL, 16030000.00, 'momo', 'pending', 'cancelled', NULL, NULL, NULL, NULL, '2026-01-01 12:50:53', '2026-01-01 12:50:53'),
(260, 88, 'ORD20260118BA293B', 'Đinh Thị Quân', 'user72@nexttech.vn', '0417842228', '8 Phố Nghiêm Việt Ngạn', 'Huế', 97930000.00, 50000.00, 0.00, 200000.00, 0.00, 'FAKE986', 97780000.00, 'vnpay', 'paid', 'processing', 'Officiis voluptatum voluptatibus dolorem adipisci repellat.', '2025-12-07 01:00:07', NULL, NULL, '2025-12-07 00:24:07', '2025-12-07 00:24:07'),
(261, 88, 'ORD20260118067CA6', 'Đinh Thị Quân', 'user72@nexttech.vn', '0417842228', '8 Phố Nghiêm Việt Ngạn', 'Huế', 44460000.00, 30000.00, 0.00, 100000.00, 0.00, 'FAKE357', 44390000.00, 'vnpay', 'paid', 'cancelled', 'Vitae et molestiae asperiores fuga.', '2025-12-05 15:44:56', NULL, NULL, '2025-12-05 14:50:56', '2025-12-05 14:50:56'),
(262, 89, 'ORD202601181ED06C', 'Tô Văn Nhung', 'user73@nexttech.vn', '0781716284', '3007 Phố Ánh', 'Đà Nẵng', 13640000.00, 50000.00, 0.00, 200000.00, 0.00, 'FAKE743', 13490000.00, 'momo', 'pending', 'cancelled', NULL, NULL, NULL, NULL, '2026-01-02 09:30:07', '2026-01-02 09:30:07'),
(263, 90, 'ORD20260118E298E5', 'Lê Minh Tuấn', 'user74@nexttech.vn', '0614571048', '3362 Phố Hà Miên Quyết', 'Hồ Chí Minh', 60850000.00, 30000.00, 0.00, 50000.00, 0.00, 'FAKE612', 60830000.00, 'vnpay', 'paid', 'cancelled', 'Et sint voluptatem repellat fugiat.', '2025-12-21 15:47:29', NULL, NULL, '2025-12-21 15:28:29', '2025-12-21 15:28:29'),
(264, 90, 'ORD20260118300FDE', 'Lê Minh Tuấn', 'user74@nexttech.vn', '0614571048', '3362 Phố Hà Miên Quyết', 'Hồ Chí Minh', 70879600.00, 0.00, 0.00, 50000.00, 0.00, 'FAKE376', 70829600.00, 'vnpay', 'pending', 'processing', NULL, NULL, NULL, NULL, '2025-11-17 09:58:06', '2025-11-17 09:58:06'),
(265, 90, 'ORD2026011894273B', 'Lê Minh Tuấn', 'user74@nexttech.vn', '0614571048', '3362 Phố Hà Miên Quyết', 'Hồ Chí Minh', 64372000.00, 50000.00, 0.00, 0.00, 0.00, NULL, 64422000.00, 'momo', 'pending', 'pending', 'Consequatur quia nihil aliquid laudantium.', NULL, NULL, NULL, '2025-11-22 22:28:48', '2025-11-22 22:28:48'),
(266, 90, 'ORD202601186BD259', 'Lê Minh Tuấn', 'user74@nexttech.vn', '0614571048', '3362 Phố Hà Miên Quyết', 'Hồ Chí Minh', 51750000.00, 50000.00, 0.00, 0.00, 0.00, NULL, 51800000.00, 'vnpay', 'paid', 'cancelled', NULL, '2025-11-19 21:50:03', NULL, NULL, '2025-11-19 21:22:03', '2025-11-19 21:22:03'),
(267, 90, 'ORD2026011826BB55', 'Lê Minh Tuấn', 'user74@nexttech.vn', '0614571048', '3362 Phố Hà Miên Quyết', 'Hồ Chí Minh', 11230000.00, 0.00, 0.00, 0.00, 0.00, NULL, 11230000.00, 'vnpay', 'pending', 'pending', NULL, NULL, NULL, NULL, '2025-10-15 23:41:31', '2025-10-15 23:41:31'),
(268, 91, 'ORD20260118E55113', 'Phạm Thị Khoa', 'user75@nexttech.vn', '0958641721', '9 Phố Công', 'Cần Thơ', 40440000.00, 0.00, 0.00, 0.00, 0.00, NULL, 40440000.00, 'cod', 'paid', 'delivered', 'Consequatur qui aut nam vel veniam labore nemo.', '2025-07-31 23:43:02', '2025-08-03 22:46:02', '2025-08-07 22:46:02', '2025-07-31 22:46:02', '2025-07-31 22:46:02'),
(269, 91, 'ORD202601184DF8A0', 'Phạm Thị Khoa', 'user75@nexttech.vn', '0958641721', '9 Phố Công', 'Cần Thơ', 146404000.00, 50000.00, 0.00, 50000.00, 0.00, 'FAKE564', 146404000.00, 'momo', 'pending', 'pending', NULL, NULL, NULL, NULL, '2025-11-13 11:22:27', '2025-11-13 11:22:27'),
(270, 92, 'ORD202601183FF90B', 'Nguyễn Hữu Hùng', 'user76@nexttech.vn', '0357376854', '5305 Phố Cầm', 'Hải Phòng', 10660000.00, 75000.00, 0.00, 200000.00, 0.00, 'FAKE252', 10535000.00, 'vnpay', 'paid', 'shipped', 'Sapiente sapiente blanditiis neque voluptatem sint nam.', '2025-09-24 12:53:27', '2025-09-26 12:07:27', NULL, '2025-09-24 12:07:27', '2025-09-24 12:07:27'),
(271, 92, 'ORD2026011843D951', 'Nguyễn Hữu Hùng', 'user76@nexttech.vn', '0357376854', '5305 Phố Cầm', 'Hải Phòng', 139230000.00, 30000.00, 0.00, 200000.00, 0.00, 'FAKE883', 139060000.00, 'vnpay', 'pending', 'pending', NULL, NULL, NULL, NULL, '2025-12-06 12:57:00', '2025-12-06 12:57:00'),
(272, 93, 'ORD20260118A9521F', 'Trịnh Anh Lan', 'user77@nexttech.vn', '0875746346', '57 Phố Lâm Mai Yến', 'Thái Nguyên', 52560000.00, 0.00, 0.00, 200000.00, 0.00, 'FAKE984', 52360000.00, 'vnpay', 'paid', 'shipped', NULL, '2025-11-01 04:11:31', '2025-11-02 03:20:31', NULL, '2025-11-01 03:20:31', '2025-11-01 03:20:31'),
(273, 93, 'ORD202601182A2C35', 'Trịnh Anh Lan', 'user77@nexttech.vn', '0875746346', '57 Phố Lâm Mai Yến', 'Thái Nguyên', 3370000.00, 0.00, 0.00, 0.00, 0.00, NULL, 3370000.00, 'cod', 'pending', 'shipped', NULL, NULL, '2025-09-26 21:29:53', NULL, '2025-09-24 21:29:53', '2025-09-24 21:29:53'),
(274, 93, 'ORD20260118FA60A3', 'Trịnh Anh Lan', 'user77@nexttech.vn', '0875746346', '57 Phố Lâm Mai Yến', 'Thái Nguyên', 27184000.00, 50000.00, 0.00, 200000.00, 0.00, 'FAKE265', 27034000.00, 'cod', 'paid', 'delivered', NULL, '2025-08-03 06:49:13', '2025-08-06 06:36:13', '2025-08-09 06:36:13', '2025-08-03 06:36:13', '2025-08-03 06:36:13'),
(275, 93, 'ORD20260118DE1F50', 'Trịnh Anh Lan', 'user77@nexttech.vn', '0875746346', '57 Phố Lâm Mai Yến', 'Thái Nguyên', 27184000.00, 50000.00, 0.00, 50000.00, 0.00, 'FAKE218', 27184000.00, 'vnpay', 'paid', 'processing', NULL, '2025-09-13 06:22:46', NULL, NULL, '2025-09-13 05:55:46', '2025-09-13 05:55:46'),
(276, 93, 'ORD20260118463B71', 'Trịnh Anh Lan', 'user77@nexttech.vn', '0875746346', '57 Phố Lâm Mai Yến', 'Thái Nguyên', 90720000.00, 0.00, 0.00, 200000.00, 0.00, 'FAKE792', 90520000.00, 'cod', 'pending', 'shipped', NULL, NULL, '2025-08-11 13:28:23', NULL, '2025-08-10 13:28:23', '2025-08-10 13:28:23'),
(277, 94, 'ORD20260118BDE205', 'Mai Thanh Bình', 'user78@nexttech.vn', '0771203670', '7 Phố Uông Hiền Khánh', 'Quy Nhơn', 74020000.00, 0.00, 0.00, 100000.00, 0.00, 'FAKE621', 73920000.00, 'vnpay', 'pending', 'shipped', 'Maxime vel quas voluptates amet.', NULL, '2025-10-06 12:53:25', NULL, '2025-10-05 12:53:25', '2025-10-05 12:53:25'),
(278, 94, 'ORD202601186D7B9A', 'Mai Thanh Bình', 'user78@nexttech.vn', '0771203670', '7 Phố Uông Hiền Khánh', 'Quy Nhơn', 85960000.00, 50000.00, 0.00, 100000.00, 0.00, 'FAKE567', 85910000.00, 'vnpay', 'pending', 'cancelled', NULL, NULL, NULL, NULL, '2025-08-20 13:02:13', '2025-08-20 13:02:13'),
(279, 94, 'ORD202601187E0CD7', 'Mai Thanh Bình', 'user78@nexttech.vn', '0771203670', '7 Phố Uông Hiền Khánh', 'Quy Nhơn', 14180000.00, 30000.00, 0.00, 0.00, 0.00, NULL, 14210000.00, 'cod', 'pending', 'cancelled', NULL, NULL, NULL, NULL, '2025-07-18 23:16:03', '2025-07-18 23:16:03'),
(280, 94, 'ORD20260118CE0BCD', 'Mai Thanh Bình', 'user78@nexttech.vn', '0771203670', '7 Phố Uông Hiền Khánh', 'Quy Nhơn', 179950000.00, 75000.00, 0.00, 100000.00, 0.00, 'FAKE183', 179925000.00, 'vnpay', 'pending', 'cancelled', 'Eos sed tempora et aliquam qui hic debitis aliquid.', NULL, NULL, NULL, '2025-11-30 17:00:31', '2025-11-30 17:00:31'),
(281, 94, 'ORD202601189BDFF6', 'Mai Thanh Bình', 'user78@nexttech.vn', '0771203670', '7 Phố Uông Hiền Khánh', 'Quy Nhơn', 104910000.00, 75000.00, 0.00, 50000.00, 0.00, 'FAKE396', 104935000.00, 'vnpay', 'pending', 'processing', NULL, NULL, NULL, NULL, '2026-01-15 04:17:33', '2026-01-15 04:17:33'),
(282, 95, 'ORD202601180C8EA7', 'Phạm Văn Yến', 'user79@nexttech.vn', '0886739975', '34 Phố Lạc', 'Cần Thơ', 27420000.00, 0.00, 0.00, 50000.00, 0.00, 'FAKE919', 27370000.00, 'cod', 'pending', 'shipped', NULL, NULL, '2026-01-15 14:03:25', NULL, '2026-01-13 14:03:25', '2026-01-13 14:03:25'),
(283, 95, 'ORD20260118FBB01B', 'Phạm Văn Yến', 'user79@nexttech.vn', '0886739975', '34 Phố Lạc', 'Cần Thơ', 46556000.00, 50000.00, 0.00, 50000.00, 0.00, 'FAKE113', 46556000.00, 'momo', 'pending', 'cancelled', NULL, NULL, NULL, NULL, '2026-01-18 04:52:54', '2026-01-18 04:52:54'),
(284, 95, 'ORD20260118D1B82E', 'Phạm Văn Yến', 'user79@nexttech.vn', '0886739975', '34 Phố Lạc', 'Cần Thơ', 29820000.00, 0.00, 0.00, 50000.00, 0.00, 'FAKE892', 29770000.00, 'vnpay', 'paid', 'pending', 'Maiores nostrum aperiam voluptas qui et velit.', '2025-07-21 19:24:51', NULL, NULL, '2025-07-21 18:36:51', '2025-07-21 18:36:51'),
(285, 96, 'ORD20260118EC7F3F', 'Đặng Văn Bình', 'user80@nexttech.vn', '0352298603', '3482 Phố Bạch', 'Hải Phòng', 53970000.00, 0.00, 0.00, 200000.00, 0.00, 'FAKE263', 53770000.00, 'cod', 'pending', 'shipped', NULL, NULL, '2025-09-02 06:12:55', NULL, '2025-09-01 06:12:55', '2025-09-01 06:12:55'),
(286, 96, 'ORD202601187B5084', 'Đặng Văn Bình', 'user80@nexttech.vn', '0352298603', '3482 Phố Bạch', 'Hải Phòng', 570000.00, 50000.00, 0.00, 200000.00, 0.00, 'FAKE472', 420000.00, 'momo', 'paid', 'delivered', NULL, '2025-12-02 07:19:08', '2025-12-05 06:58:08', '2025-12-10 06:58:08', '2025-12-02 06:58:08', '2025-12-02 06:58:08'),
(287, 96, 'ORD202601187DE0A7', 'Đặng Văn Bình', 'user80@nexttech.vn', '0352298603', '3482 Phố Bạch', 'Hải Phòng', 13990000.00, 75000.00, 0.00, 50000.00, 0.00, 'FAKE684', 14015000.00, 'vnpay', 'paid', 'cancelled', 'Corporis qui dolor et officiis minus aut voluptatem.', '2025-08-24 12:01:47', NULL, NULL, '2025-08-24 11:46:47', '2025-08-24 11:46:47'),
(288, 96, 'ORD20260118ABBD44', 'Đặng Văn Bình', 'user80@nexttech.vn', '0352298603', '3482 Phố Bạch', 'Hải Phòng', 6262500.00, 50000.00, 0.00, 100000.00, 0.00, 'FAKE674', 6212500.00, 'vnpay', 'pending', 'shipped', NULL, NULL, '2025-08-11 06:31:11', NULL, '2025-08-09 06:31:11', '2025-08-09 06:31:11'),
(289, 97, 'ORD20260118A31BF1', 'Mai Tuấn Vy', 'user81@nexttech.vn', '0634834998', '9220 Phố Đới Lĩnh Phúc', 'Quy Nhơn', 125742300.00, 75000.00, 0.00, 0.00, 0.00, NULL, 125817300.00, 'momo', 'paid', 'cancelled', NULL, '2025-07-19 12:27:30', NULL, NULL, '2025-07-19 12:03:30', '2025-07-19 12:03:30'),
(290, 97, 'ORD20260118991150', 'Mai Tuấn Vy', 'user81@nexttech.vn', '0634834998', '9220 Phố Đới Lĩnh Phúc', 'Quy Nhơn', 94040000.00, 30000.00, 0.00, 0.00, 0.00, NULL, 94070000.00, 'cod', 'pending', 'processing', NULL, NULL, NULL, NULL, '2026-01-09 23:46:23', '2026-01-09 23:46:23'),
(291, 98, 'ORD20260118BAB5D5', 'Huỳnh Tuấn Phong', 'user82@nexttech.vn', '0315900939', '856 Phố Bế Đan Yên', 'Quy Nhơn', 33980000.00, 75000.00, 0.00, 50000.00, 0.00, 'FAKE805', 34005000.00, 'cod', 'pending', 'processing', NULL, NULL, NULL, NULL, '2025-10-20 03:07:32', '2025-10-20 03:07:32'),
(292, 98, 'ORD2026011872D1A1', 'Huỳnh Tuấn Phong', 'user82@nexttech.vn', '0315900939', '856 Phố Bế Đan Yên', 'Quy Nhơn', 1350000.00, 30000.00, 0.00, 200000.00, 0.00, 'FAKE820', 1180000.00, 'vnpay', 'pending', 'shipped', 'Quisquam odit dignissimos minus ipsam commodi sit.', NULL, '2025-10-23 21:11:13', NULL, '2025-10-20 21:11:13', '2025-10-20 21:11:13'),
(293, 98, 'ORD202601182DE1E6', 'Huỳnh Tuấn Phong', 'user82@nexttech.vn', '0315900939', '856 Phố Bế Đan Yên', 'Quy Nhơn', 47160000.00, 0.00, 0.00, 100000.00, 0.00, 'FAKE668', 47060000.00, 'momo', 'pending', 'delivered', NULL, NULL, '2025-08-16 02:02:01', '2025-08-20 02:02:01', '2025-08-13 02:02:01', '2025-08-13 02:02:01'),
(294, 99, 'ORD202601187B0386', 'Hồ Hoàng Vy', 'user83@nexttech.vn', '0362755041', '108 Phố Lại', 'Thái Nguyên', 99224400.00, 75000.00, 0.00, 0.00, 0.00, NULL, 99299400.00, 'vnpay', 'pending', 'shipped', NULL, NULL, '2025-08-26 11:23:33', NULL, '2025-08-23 11:23:33', '2025-08-23 11:23:33'),
(295, 99, 'ORD20260118B9C74D', 'Hồ Hoàng Vy', 'user83@nexttech.vn', '0362755041', '108 Phố Lại', 'Thái Nguyên', 42666700.00, 75000.00, 0.00, 50000.00, 0.00, 'FAKE555', 42691700.00, 'vnpay', 'paid', 'shipped', 'Quaerat animi illum et sed hic nulla voluptas.', '2025-07-21 05:46:21', '2025-07-22 05:30:21', NULL, '2025-07-21 05:30:21', '2025-07-21 05:30:21'),
(296, 99, 'ORD20260118B995CC', 'Hồ Hoàng Vy', 'user83@nexttech.vn', '0362755041', '108 Phố Lại', 'Thái Nguyên', 24990000.00, 75000.00, 0.00, 100000.00, 0.00, 'FAKE672', 24965000.00, 'vnpay', 'pending', 'shipped', NULL, NULL, '2026-01-16 00:08:21', NULL, '2026-01-13 00:08:21', '2026-01-13 00:08:21'),
(297, 99, 'ORD20260118163D07', 'Hồ Hoàng Vy', 'user83@nexttech.vn', '0362755041', '108 Phố Lại', 'Thái Nguyên', 145501400.00, 75000.00, 0.00, 100000.00, 0.00, 'FAKE535', 145476400.00, 'cod', 'pending', 'pending', 'Quisquam et soluta atque ex dicta minus.', NULL, NULL, NULL, '2025-11-06 09:33:37', '2025-11-06 09:33:37'),
(298, 99, 'ORD202601189F4F1B', 'Hồ Hoàng Vy', 'user83@nexttech.vn', '0362755041', '108 Phố Lại', 'Thái Nguyên', 53970000.00, 75000.00, 0.00, 200000.00, 0.00, 'FAKE965', 53845000.00, 'vnpay', 'pending', 'delivered', 'Est quos nihil occaecati quo earum aut nihil.', NULL, '2025-12-01 06:44:38', '2025-12-06 06:44:38', '2025-11-30 06:44:38', '2025-11-30 06:44:38'),
(299, 100, 'ORD20260118DCDF8B', 'Dương Anh Hương', 'user84@nexttech.vn', '0886254866', '498 Phố Đàm', 'Hải Phòng', 60840000.00, 30000.00, 0.00, 50000.00, 0.00, 'FAKE966', 60820000.00, 'cod', 'pending', 'shipped', NULL, NULL, '2025-08-14 05:14:52', NULL, '2025-08-13 05:14:52', '2025-08-13 05:14:52'),
(300, 100, 'ORD202601184540DB', 'Dương Anh Hương', 'user84@nexttech.vn', '0886254866', '498 Phố Đàm', 'Hải Phòng', 43540000.00, 75000.00, 0.00, 0.00, 0.00, NULL, 43615000.00, 'cod', 'pending', 'shipped', 'Aut sed maxime earum praesentium voluptatem.', NULL, '2025-12-19 19:08:45', NULL, '2025-12-18 19:08:45', '2025-12-18 19:08:45'),
(301, 100, 'ORD20260118C75C72', 'Dương Anh Hương', 'user84@nexttech.vn', '0886254866', '498 Phố Đàm', 'Hải Phòng', 11260000.00, 0.00, 0.00, 200000.00, 0.00, 'FAKE251', 11060000.00, 'momo', 'paid', 'delivered', NULL, '2025-11-11 14:46:03', '2025-11-14 14:01:03', '2025-11-19 14:01:03', '2025-11-11 14:01:03', '2025-11-11 14:01:03'),
(302, 101, 'ORD2026011884F4B6', 'Hoàng Thanh An', 'user85@nexttech.vn', '0348449230', '86 Phố Lữ', 'Biên Hòa', 71980000.00, 0.00, 0.00, 100000.00, 0.00, 'FAKE735', 71880000.00, 'vnpay', 'paid', 'processing', 'Maiores facilis ea eaque aut sed.', '2025-10-28 23:16:28', NULL, NULL, '2025-10-28 23:10:28', '2025-10-28 23:10:28'),
(303, 101, 'ORD202601188E3727', 'Hoàng Thanh An', 'user85@nexttech.vn', '0348449230', '86 Phố Lữ', 'Biên Hòa', 39260000.00, 0.00, 0.00, 200000.00, 0.00, 'FAKE352', 39060000.00, 'vnpay', 'paid', 'processing', NULL, '2025-08-09 08:05:11', NULL, NULL, '2025-08-09 07:06:11', '2025-08-09 07:06:11'),
(304, 101, 'ORD20260118514340', 'Hoàng Thanh An', 'user85@nexttech.vn', '0348449230', '86 Phố Lữ', 'Biên Hòa', 7460000.00, 30000.00, 0.00, 200000.00, 0.00, 'FAKE526', 7290000.00, 'momo', 'pending', 'shipped', NULL, NULL, '2025-11-24 16:22:51', NULL, '2025-11-23 16:22:51', '2025-11-23 16:22:51'),
(305, 101, 'ORD202601188BE59D', 'Hoàng Thanh An', 'user85@nexttech.vn', '0348449230', '86 Phố Lữ', 'Biên Hòa', 87574600.00, 75000.00, 0.00, 50000.00, 0.00, 'FAKE343', 87599600.00, 'vnpay', 'pending', 'shipped', NULL, NULL, '2025-11-21 08:05:56', NULL, '2025-11-19 08:05:56', '2025-11-19 08:05:56'),
(306, 101, 'ORD20260118221254', 'Hoàng Thanh An', 'user85@nexttech.vn', '0348449230', '86 Phố Lữ', 'Biên Hòa', 5070000.00, 50000.00, 0.00, 100000.00, 0.00, 'FAKE798', 5020000.00, 'momo', 'pending', 'delivered', NULL, NULL, '2025-09-02 09:20:51', '2025-09-05 09:20:51', '2025-08-31 09:20:51', '2025-08-31 09:20:51'),
(307, 102, 'ORD2026011856764A', 'Dương Hoàng Vinh', 'user86@nexttech.vn', '0366430772', '151 Phố Mẫn Phụng Châu', 'Hải Phòng', 13990000.00, 0.00, 0.00, 0.00, 0.00, NULL, 13990000.00, 'cod', 'pending', 'processing', 'Et autem non voluptatibus similique dolor quia.', NULL, NULL, NULL, '2026-01-12 00:09:18', '2026-01-12 00:09:18'),
(308, 102, 'ORD20260118770B6B', 'Dương Hoàng Vinh', 'user86@nexttech.vn', '0366430772', '151 Phố Mẫn Phụng Châu', 'Hải Phòng', 45980000.00, 30000.00, 0.00, 100000.00, 0.00, 'FAKE972', 45910000.00, 'momo', 'pending', 'shipped', 'Ut fuga dignissimos quos rerum harum accusamus.', NULL, '2025-10-27 21:15:12', NULL, '2025-10-26 21:15:12', '2025-10-26 21:15:12'),
(309, 102, 'ORD2026011886CE68', 'Dương Hoàng Vinh', 'user86@nexttech.vn', '0366430772', '151 Phố Mẫn Phụng Châu', 'Hải Phòng', 43176000.00, 0.00, 0.00, 0.00, 0.00, NULL, 43176000.00, 'vnpay', 'pending', 'pending', NULL, NULL, NULL, NULL, '2025-11-16 21:55:38', '2025-11-16 21:55:38'),
(310, 102, 'ORD20260118A0312E', 'Dương Hoàng Vinh', 'user86@nexttech.vn', '0366430772', '151 Phố Mẫn Phụng Châu', 'Hải Phòng', 103342000.00, 50000.00, 0.00, 200000.00, 0.00, 'FAKE534', 103192000.00, 'momo', 'pending', 'pending', 'Voluptatibus eos et a qui incidunt.', NULL, NULL, NULL, '2025-11-30 14:19:19', '2025-11-30 14:19:19'),
(311, 102, 'ORD2026011835B372', 'Dương Hoàng Vinh', 'user86@nexttech.vn', '0366430772', '151 Phố Mẫn Phụng Châu', 'Hải Phòng', 1770000.00, 0.00, 0.00, 100000.00, 0.00, 'FAKE782', 1670000.00, 'vnpay', 'pending', 'delivered', 'Consequatur quam ipsum voluptatem.', NULL, '2025-12-25 17:32:31', '2025-12-28 17:32:31', '2025-12-23 17:32:31', '2025-12-23 17:32:31'),
(312, 103, 'ORD20260118BCCF7D', 'Dương Tuấn Chi', 'user87@nexttech.vn', '0728902253', '4 Phố Khưu Khuê Cẩn', 'Cần Thơ', 127728000.00, 50000.00, 0.00, 100000.00, 0.00, 'FAKE827', 127678000.00, 'cod', 'pending', 'pending', 'Praesentium ad ipsum autem et quas.', NULL, NULL, NULL, '2025-08-15 22:33:56', '2025-08-15 22:33:56'),
(313, 104, 'ORD20260118086D51', 'Hoàng Minh Mai', 'user88@nexttech.vn', '0425958858', '81 Phố Thy', 'Hồ Chí Minh', 19660000.00, 30000.00, 0.00, 0.00, 0.00, NULL, 19690000.00, 'momo', 'paid', 'processing', 'Rerum sint sunt quis incidunt fugiat aliquam.', '2025-11-07 09:48:01', NULL, NULL, '2025-11-07 09:00:01', '2025-11-07 09:00:01'),
(314, 104, 'ORD2026011887F6AD', 'Hoàng Minh Mai', 'user88@nexttech.vn', '0425958858', '81 Phố Thy', 'Hồ Chí Minh', 40776000.00, 75000.00, 0.00, 0.00, 0.00, NULL, 40851000.00, 'momo', 'pending', 'shipped', 'Pariatur omnis incidunt eos delectus nobis est.', NULL, '2025-10-24 15:13:39', NULL, '2025-10-21 15:13:39', '2025-10-21 15:13:39'),
(315, 104, 'ORD20260118265875', 'Hoàng Minh Mai', 'user88@nexttech.vn', '0425958858', '81 Phố Thy', 'Hồ Chí Minh', 126111000.00, 30000.00, 0.00, 100000.00, 0.00, 'FAKE315', 126041000.00, 'cod', 'pending', 'shipped', NULL, NULL, '2026-01-15 09:59:54', NULL, '2026-01-13 09:59:54', '2026-01-13 09:59:54'),
(316, 105, 'ORD2026011802D997', 'Đinh Đức Hằng', 'user89@nexttech.vn', '0873137549', '2 Phố Bì', 'Hạ Long', 190000.00, 75000.00, 0.00, 50000.00, 0.00, 'FAKE936', 215000.00, 'vnpay', 'pending', 'shipped', NULL, NULL, '2025-11-11 09:32:55', NULL, '2025-11-09 09:32:55', '2025-11-09 09:32:55'),
(317, 105, 'ORD202601184AB03D', 'Đinh Đức Hằng', 'user89@nexttech.vn', '0873137549', '2 Phố Bì', 'Hạ Long', 2670000.00, 0.00, 0.00, 100000.00, 0.00, 'FAKE568', 2570000.00, 'vnpay', 'paid', 'pending', NULL, '2026-01-15 18:15:53', NULL, NULL, '2026-01-15 18:08:53', '2026-01-15 18:08:53'),
(318, 105, 'ORD202601188F4888', 'Đinh Đức Hằng', 'user89@nexttech.vn', '0873137549', '2 Phố Bì', 'Hạ Long', 87860000.00, 75000.00, 0.00, 50000.00, 0.00, 'FAKE357', 87885000.00, 'momo', 'paid', 'pending', 'Iure nostrum sapiente nihil at dolore necessitatibus aperiam eaque.', '2025-12-10 02:01:34', NULL, NULL, '2025-12-10 01:05:34', '2025-12-10 01:05:34'),
(319, 105, 'ORD20260118D58F06', 'Đinh Đức Hằng', 'user89@nexttech.vn', '0873137549', '2 Phố Bì', 'Hạ Long', 37767500.00, 75000.00, 0.00, 200000.00, 0.00, 'FAKE744', 37642500.00, 'vnpay', 'pending', 'processing', NULL, NULL, NULL, NULL, '2025-08-06 23:46:12', '2025-08-06 23:46:12'),
(320, 105, 'ORD2026011853A246', 'Đinh Đức Hằng', 'user89@nexttech.vn', '0873137549', '2 Phố Bì', 'Hạ Long', 74640000.00, 30000.00, 0.00, 100000.00, 0.00, 'FAKE320', 74570000.00, 'cod', 'pending', 'pending', 'Aspernatur fuga quos quaerat consectetur commodi velit.', NULL, NULL, NULL, '2025-09-29 23:35:32', '2025-09-29 23:35:32');
INSERT INTO `orders` (`id`, `user_id`, `order_number`, `customer_name`, `customer_email`, `customer_phone`, `shipping_address`, `shipping_city`, `subtotal`, `shipping_cost`, `tax`, `discount`, `combo_discount`, `voucher_code`, `total`, `payment_method`, `payment_status`, `status`, `notes`, `paid_at`, `shipped_at`, `delivered_at`, `created_at`, `updated_at`) VALUES
(321, 106, 'ORD202601186F5BEF', 'Võ Tuấn Cường', 'user90@nexttech.vn', '0865230124', '920 Phố Lưu Đan Duệ', 'Quy Nhơn', 24990000.00, 50000.00, 0.00, 200000.00, 0.00, 'FAKE718', 24840000.00, 'vnpay', 'paid', 'delivered', NULL, '2025-10-26 06:08:27', '2025-10-27 05:24:27', '2025-11-01 05:24:27', '2025-10-26 05:24:27', '2025-10-26 05:24:27'),
(322, 106, 'ORD202601184EA103', 'Võ Tuấn Cường', 'user90@nexttech.vn', '0865230124', '920 Phố Lưu Đan Duệ', 'Quy Nhơn', 175890000.00, 30000.00, 0.00, 100000.00, 0.00, 'FAKE626', 175820000.00, 'cod', 'pending', 'processing', NULL, NULL, NULL, NULL, '2025-11-16 22:47:15', '2025-11-16 22:47:15'),
(323, 106, 'ORD20260118E75BF0', 'Võ Tuấn Cường', 'user90@nexttech.vn', '0865230124', '920 Phố Lưu Đan Duệ', 'Quy Nhơn', 36760000.00, 75000.00, 0.00, 0.00, 0.00, NULL, 36835000.00, 'momo', 'pending', 'delivered', 'Eaque quae deleniti delectus qui.', NULL, '2025-09-09 07:47:26', '2025-09-14 07:47:26', '2025-09-06 07:47:26', '2025-09-06 07:47:26'),
(324, 106, 'ORD20260118222B02', 'Võ Tuấn Cường', 'user90@nexttech.vn', '0865230124', '920 Phố Lưu Đan Duệ', 'Quy Nhơn', 19740000.00, 50000.00, 0.00, 100000.00, 0.00, 'FAKE960', 19690000.00, 'momo', 'pending', 'pending', NULL, NULL, NULL, NULL, '2026-01-15 12:05:34', '2026-01-15 12:05:34'),
(325, 106, 'ORD20260118E507CD', 'Võ Tuấn Cường', 'user90@nexttech.vn', '0865230124', '920 Phố Lưu Đan Duệ', 'Quy Nhơn', 138622100.00, 0.00, 0.00, 200000.00, 0.00, 'FAKE173', 138422100.00, 'cod', 'pending', 'processing', 'Dolorum expedita vel est culpa ut placeat.', NULL, NULL, NULL, '2025-08-11 03:33:34', '2025-08-11 03:33:34'),
(326, 107, 'ORD20260118C962D7', 'Lê Thị Quân', 'user91@nexttech.vn', '0990210666', '8806 Phố Ông Sinh Tiến', 'Vũng Tàu', 153390000.00, 30000.00, 0.00, 100000.00, 0.00, 'FAKE978', 153320000.00, 'cod', 'pending', 'cancelled', NULL, NULL, NULL, NULL, '2025-09-16 03:00:14', '2025-09-16 03:00:14'),
(327, 107, 'ORD20260118F331B0', 'Lê Thị Quân', 'user91@nexttech.vn', '0990210666', '8806 Phố Ông Sinh Tiến', 'Vũng Tàu', 4966400.00, 30000.00, 0.00, 200000.00, 0.00, 'FAKE760', 4796400.00, 'momo', 'paid', 'pending', NULL, '2025-12-23 06:51:12', NULL, NULL, '2025-12-23 06:43:12', '2025-12-23 06:43:12'),
(328, 108, 'ORD20260118321E79', 'Dương Văn Mai', 'user92@nexttech.vn', '0889691893', '77 Phố Từ', 'Hạ Long', 78940000.00, 30000.00, 0.00, 50000.00, 0.00, 'FAKE954', 78920000.00, 'vnpay', 'paid', 'shipped', NULL, '2025-07-25 16:52:50', '2025-07-27 15:56:50', NULL, '2025-07-25 15:56:50', '2025-07-25 15:56:50'),
(329, 108, 'ORD2026011894E135', 'Dương Văn Mai', 'user92@nexttech.vn', '0889691893', '77 Phố Từ', 'Hạ Long', 990000.00, 75000.00, 0.00, 200000.00, 0.00, 'FAKE277', 865000.00, 'momo', 'pending', 'processing', NULL, NULL, NULL, NULL, '2025-09-01 18:48:28', '2025-09-01 18:48:28'),
(330, 109, 'ORD2026011866FDD6', 'Hoàng Thanh Chi', 'user93@nexttech.vn', '0655494933', '6265 Phố Khưu', 'Vinh', 102902100.00, 0.00, 0.00, 200000.00, 0.00, 'FAKE897', 102702100.00, 'momo', 'paid', 'pending', NULL, '2025-11-10 04:10:15', NULL, NULL, '2025-11-10 03:26:15', '2025-11-10 03:26:15'),
(331, 109, 'ORD20260118EB1677', 'Hoàng Thanh Chi', 'user93@nexttech.vn', '0655494933', '6265 Phố Khưu', 'Vinh', 42350000.00, 30000.00, 0.00, 200000.00, 0.00, 'FAKE487', 42180000.00, 'vnpay', 'paid', 'processing', NULL, '2025-09-29 06:37:24', NULL, NULL, '2025-09-29 06:08:24', '2025-09-29 06:08:24'),
(332, 109, 'ORD20260118B0758C', 'Hoàng Thanh Chi', 'user93@nexttech.vn', '0655494933', '6265 Phố Khưu', 'Vinh', 107970000.00, 75000.00, 0.00, 200000.00, 0.00, 'FAKE148', 107845000.00, 'momo', 'paid', 'shipped', NULL, '2025-09-11 23:25:41', '2025-09-14 22:26:41', NULL, '2025-09-11 22:26:41', '2025-09-11 22:26:41'),
(333, 109, 'ORD2026011852336E', 'Hoàng Thanh Chi', 'user93@nexttech.vn', '0655494933', '6265 Phố Khưu', 'Vinh', 5280000.00, 50000.00, 0.00, 50000.00, 0.00, 'FAKE479', 5280000.00, 'vnpay', 'pending', 'shipped', NULL, NULL, '2025-11-16 22:45:21', NULL, '2025-11-15 22:45:21', '2025-11-15 22:45:21'),
(334, 110, 'ORD20260118328CB5', 'Đặng Hoàng Lan', 'user94@nexttech.vn', '0855924719', '1 Phố Ty Vi Mẫn', 'Biên Hòa', 580000.00, 50000.00, 0.00, 100000.00, 0.00, 'FAKE969', 530000.00, 'cod', 'pending', 'pending', NULL, NULL, NULL, NULL, '2025-08-13 02:40:07', '2025-08-13 02:40:07'),
(335, 111, 'ORD2026011835FD7D', 'Đỗ Thị Lan', 'user95@nexttech.vn', '0373235713', '4 Phố Đài', 'Huế', 155522000.00, 30000.00, 0.00, 200000.00, 0.00, 'FAKE280', 155352000.00, 'cod', 'pending', 'cancelled', NULL, NULL, NULL, NULL, '2025-12-27 03:46:44', '2025-12-27 03:46:44'),
(336, 111, 'ORD20260118923782', 'Đỗ Thị Lan', 'user95@nexttech.vn', '0373235713', '4 Phố Đài', 'Huế', 53850000.00, 50000.00, 0.00, 200000.00, 0.00, 'FAKE247', 53700000.00, 'vnpay', 'paid', 'delivered', 'Animi eius eveniet qui in labore autem labore.', '2026-01-17 01:42:37', '2026-01-18 00:44:37', '2026-01-22 00:44:37', '2026-01-17 00:44:37', '2026-01-17 00:44:37'),
(337, 111, 'ORD20260118B7A0F6', 'Đỗ Thị Lan', 'user95@nexttech.vn', '0373235713', '4 Phố Đài', 'Huế', 28174000.00, 30000.00, 0.00, 100000.00, 0.00, 'FAKE910', 28104000.00, 'cod', 'pending', 'shipped', 'Aut laborum atque reiciendis.', NULL, '2025-10-27 03:59:49', NULL, '2025-10-26 03:59:49', '2025-10-26 03:59:49'),
(338, 111, 'ORD20260118B6B53C', 'Đỗ Thị Lan', 'user95@nexttech.vn', '0373235713', '4 Phố Đài', 'Huế', 33960000.00, 30000.00, 0.00, 0.00, 0.00, NULL, 33990000.00, 'vnpay', 'paid', 'shipped', 'Non facilis unde quasi quas delectus quaerat.', '2025-12-06 07:51:09', '2025-12-07 07:47:09', NULL, '2025-12-06 07:47:09', '2025-12-06 07:47:09'),
(339, 111, 'ORD20260118ABF537', 'Đỗ Thị Lan', 'user95@nexttech.vn', '0373235713', '4 Phố Đài', 'Huế', 72044600.00, 75000.00, 0.00, 50000.00, 0.00, 'FAKE701', 72069600.00, 'vnpay', 'paid', 'processing', 'Qui dolorum quas aut quas.', '2025-12-04 15:08:52', NULL, NULL, '2025-12-04 14:56:52', '2025-12-04 14:56:52'),
(340, 112, 'ORD20260118F42F6B', 'Nguyễn Hữu Huyền', 'user96@nexttech.vn', '0541859347', '5698 Phố Ân', 'Hà Nội', 9980000.00, 30000.00, 0.00, 200000.00, 0.00, 'FAKE748', 9810000.00, 'momo', 'paid', 'pending', NULL, '2025-11-09 04:26:50', NULL, NULL, '2025-11-09 03:46:50', '2025-11-09 03:46:50'),
(341, 113, 'ORD20260118632D77', 'Huỳnh Quốc Lan', 'user97@nexttech.vn', '0766926000', '8 Phố Tôn', 'Vũng Tàu', 70772300.00, 50000.00, 0.00, 0.00, 0.00, NULL, 70822300.00, 'cod', 'pending', 'cancelled', 'Voluptas et nemo mollitia.', NULL, NULL, NULL, '2025-12-18 19:56:58', '2025-12-18 19:56:58'),
(342, 113, 'ORD20260118CCD898', 'Huỳnh Quốc Lan', 'user97@nexttech.vn', '0766926000', '8 Phố Tôn', 'Vũng Tàu', 83225000.00, 30000.00, 0.00, 50000.00, 0.00, 'FAKE413', 83205000.00, 'cod', 'pending', 'shipped', NULL, NULL, '2025-12-12 20:20:36', NULL, '2025-12-11 20:20:36', '2025-12-11 20:20:36'),
(343, 113, 'ORD2026011848C85B', 'Huỳnh Quốc Lan', 'user97@nexttech.vn', '0766926000', '8 Phố Tôn', 'Vũng Tàu', 4990000.00, 75000.00, 0.00, 50000.00, 0.00, 'FAKE984', 5015000.00, 'vnpay', 'pending', 'pending', NULL, NULL, NULL, NULL, '2025-07-22 07:24:36', '2025-07-22 07:24:36'),
(344, 113, 'ORD202601181C93E2', 'Huỳnh Quốc Lan', 'user97@nexttech.vn', '0766926000', '8 Phố Tôn', 'Vũng Tàu', 58760000.00, 75000.00, 0.00, 100000.00, 0.00, 'FAKE411', 58735000.00, 'cod', 'pending', 'cancelled', 'Occaecati iste tempore labore aspernatur veniam sed quia doloremque.', NULL, NULL, NULL, '2025-08-06 04:21:40', '2025-08-06 04:21:40'),
(345, 114, 'ORD2026011881A9B6', 'Hồ Hoàng Chi', 'user98@nexttech.vn', '0734929950', '33 Phố Lê Giang Án', 'Cần Thơ', 11940000.00, 30000.00, 0.00, 0.00, 0.00, NULL, 11970000.00, 'cod', 'pending', 'pending', 'Dolores ut explicabo soluta rem qui porro pariatur vel.', NULL, NULL, NULL, '2025-12-07 04:45:04', '2025-12-07 04:45:04'),
(346, 114, 'ORD20260118A80969', 'Hồ Hoàng Chi', 'user98@nexttech.vn', '0734929950', '33 Phố Lê Giang Án', 'Cần Thơ', 99812000.00, 75000.00, 0.00, 50000.00, 0.00, 'FAKE249', 99837000.00, 'momo', 'pending', 'pending', 'Natus iure architecto modi fuga.', NULL, NULL, NULL, '2025-08-29 02:26:57', '2025-08-29 02:26:57'),
(347, 114, 'ORD202601185CEF1C', 'Hồ Hoàng Chi', 'user98@nexttech.vn', '0734929950', '33 Phố Lê Giang Án', 'Cần Thơ', 106940000.00, 30000.00, 0.00, 200000.00, 0.00, 'FAKE899', 106770000.00, 'cod', 'pending', 'shipped', 'Non minus et molestiae assumenda est perferendis voluptatem.', NULL, '2025-08-26 21:03:14', NULL, '2025-08-25 21:03:14', '2025-08-25 21:03:14'),
(348, 114, 'ORD20260118E4FFEF', 'Hồ Hoàng Chi', 'user98@nexttech.vn', '0734929950', '33 Phố Lê Giang Án', 'Cần Thơ', 37640000.00, 30000.00, 0.00, 100000.00, 0.00, 'FAKE277', 37570000.00, 'cod', 'pending', 'shipped', 'Autem ducimus et eum amet autem impedit distinctio velit.', NULL, '2025-11-11 17:54:51', NULL, '2025-11-10 17:54:51', '2025-11-10 17:54:51'),
(349, 114, 'ORD202601182997DA', 'Hồ Hoàng Chi', 'user98@nexttech.vn', '0734929950', '33 Phố Lê Giang Án', 'Cần Thơ', 215204600.00, 30000.00, 0.00, 200000.00, 0.00, 'FAKE617', 215034600.00, 'vnpay', 'paid', 'pending', NULL, '2025-12-12 02:52:26', NULL, NULL, '2025-12-12 02:49:26', '2025-12-12 02:49:26'),
(350, 115, 'ORD2026011817E115', 'Phan Văn Phong', 'user99@nexttech.vn', '0350794808', '62 Phố Hứa Quân Uy', 'Vinh', 29510000.00, 30000.00, 0.00, 0.00, 0.00, NULL, 29540000.00, 'vnpay', 'paid', 'delivered', NULL, '2025-07-24 05:40:40', '2025-07-27 05:16:40', '2025-07-29 05:16:40', '2025-07-24 05:16:40', '2025-07-24 05:16:40'),
(351, 115, 'ORD2026011845EB32', 'Phan Văn Phong', 'user99@nexttech.vn', '0350794808', '62 Phố Hứa Quân Uy', 'Vinh', 124950000.00, 50000.00, 0.00, 100000.00, 0.00, 'FAKE713', 124900000.00, 'momo', 'pending', 'cancelled', NULL, NULL, NULL, NULL, '2025-11-17 10:07:11', '2025-11-17 10:07:11'),
(352, 115, 'ORD20260118C5FEC3', 'Phan Văn Phong', 'user99@nexttech.vn', '0350794808', '62 Phố Hứa Quân Uy', 'Vinh', 21990000.00, 50000.00, 0.00, 100000.00, 0.00, 'FAKE324', 21940000.00, 'vnpay', 'pending', 'shipped', NULL, NULL, '2025-08-13 22:41:09', NULL, '2025-08-10 22:41:09', '2025-08-10 22:41:09'),
(353, 116, 'ORD20260118C78E68', 'Võ Quốc Tài', 'user100@nexttech.vn', '0742309017', '35 Phố Mang Linh Phượng', 'Nha Trang', 2290000.00, 0.00, 0.00, 0.00, 0.00, NULL, 2290000.00, 'momo', 'pending', 'delivered', NULL, NULL, '2025-10-17 11:53:09', '2025-10-20 11:53:09', '2025-10-15 11:53:09', '2025-10-15 11:53:09'),
(354, 116, 'ORD202601189B33A2', 'Võ Quốc Tài', 'user100@nexttech.vn', '0742309017', '35 Phố Mang Linh Phượng', 'Nha Trang', 101806000.00, 30000.00, 0.00, 50000.00, 0.00, 'FAKE246', 101786000.00, 'cod', 'pending', 'cancelled', NULL, NULL, NULL, NULL, '2025-11-25 19:34:18', '2025-11-25 19:34:18'),
(356, 119, 'ORD20260301B0D94B', 'Ánh Đặng', 'dangngocanh1601@gmail.com', '01923912312', 'Thái Bình, Hung Yen Province, Vietnam', 'Thái Bình', 15990000.00, 100000.00, 0.00, 0.00, 0.00, NULL, 16090000.00, 'vnpay', 'pending', 'pending', NULL, NULL, NULL, NULL, '2026-03-01 06:34:59', '2026-03-01 06:34:59'),
(357, 1, 'ORD202603029BCF0E', 'Admin', 'admin@nexttech.com', '0123456789', 'abc, Đội Cung, Thành Vinh Ward, Nghe An province, Vietnam', 'Thành Vinh Ward', 290000.00, 100000.00, 0.00, 0.00, 0.00, NULL, 390000.00, 'vnpay', 'paid', 'processing', '\nVNPAY Success: {\"vnp_Amount\":\"39000000\",\"vnp_BankCode\":\"NCB\",\"vnp_BankTranNo\":\"VNP15435189\",\"vnp_CardType\":\"ATM\",\"vnp_OrderInfo\":\"Thanh toan don hang #ORD202603029BCF0E\",\"vnp_PayDate\":\"20260302111929\",\"vnp_ResponseCode\":\"00\",\"vnp_TmnCode\":\"7FO32J8B\",\"vnp_TransactionNo\":\"15435189\",\"vnp_TransactionStatus\":\"00\",\"vnp_TxnRef\":\"ORD202603029BCF0E\"}', NULL, NULL, NULL, '2026-03-02 04:17:58', '2026-03-02 04:20:02'),
(358, 120, 'ORD20260302C9D83E', 'Ánh Đặng', 'anhd27695@gmail.com', '01923912312', 'Tiền Hải, Hung Yen Province, Vietnam', 'Tiền Hải', 15990000.00, 100000.00, 0.00, 0.00, 0.00, NULL, 16090000.00, 'vnpay', 'paid', 'completed', '\nVNPAY Success: {\"vnp_Amount\":\"1609000000\",\"vnp_BankCode\":\"NCB\",\"vnp_BankTranNo\":\"VNP15435196\",\"vnp_CardType\":\"ATM\",\"vnp_OrderInfo\":\"Thanh toan don hang #ORD20260302C9D83E\",\"vnp_PayDate\":\"20260302112419\",\"vnp_ResponseCode\":\"00\",\"vnp_TmnCode\":\"7FO32J8B\",\"vnp_TransactionNo\":\"15435196\",\"vnp_TransactionStatus\":\"00\",\"vnp_TxnRef\":\"ORD20260302C9D83E\"}', NULL, NULL, NULL, '2026-03-02 04:23:27', '2026-03-02 04:43:37'),
(359, 120, 'ORD20260302C13427', 'Ánh Đặng', 'anhd27695@gmail.com', '01923912312', 'Hạ Long Bay, Cầu Bài Thơ 2, Bạch Đằng, Hong Gai Ward, Quang Ninh Province, 01000, Vietnam', 'Hong Gai Ward', 39990000.00, 100000.00, 0.00, 0.00, 0.00, NULL, 40090000.00, 'momo', 'paid', 'completed', '\nMoMo RequestID: 1772425560 | Type: atm', '2026-03-02 04:27:11', NULL, NULL, '2026-03-02 04:26:00', '2026-03-02 04:43:15'),
(360, 120, 'ORD2026030786B466', 'Ánh Đặng', 'anhd27695@gmail.com', '01923912312', 'Bà Rịa - Vũng Tàu Province, Vietnam', 'Việt Nam', 161000000.00, 100000.00, 0.00, 0.00, 0.00, NULL, 161100000.00, 'cod', 'paid', 'completed', '\n✅ Admin đã xác nhận nhận tiền COD - 07/03/2026 22:08', '2026-03-07 14:47:12', NULL, '2026-03-07 14:38:35', '2026-03-07 14:36:58', '2026-03-07 15:08:00'),
(361, 120, 'ORD20260307234893', 'Ánh Đặng', 'anhd27695@gmail.com', '01923912312', 'Cà Mau, Phường Tân Thành, Cà Mau Province, 98100, Vietnam', 'Cà Mau', 161000000.00, 100000.00, 0.00, 0.00, 0.00, NULL, 161100000.00, 'vnpay', 'paid', 'completed', '\nVNPAY Success: {\"vnp_Amount\":\"16110000000\",\"vnp_BankCode\":\"NCB\",\"vnp_BankTranNo\":\"VNP15441934\",\"vnp_CardType\":\"ATM\",\"vnp_OrderInfo\":\"Thanh toan don hang #ORD20260307234893\",\"vnp_PayDate\":\"20260307221152\",\"vnp_ResponseCode\":\"00\",\"vnp_TmnCode\":\"7FO32J8B\",\"vnp_TransactionNo\":\"15441934\",\"vnp_TransactionStatus\":\"00\",\"vnp_TxnRef\":\"ORD20260307234893\"}', NULL, NULL, '2026-03-07 15:24:03', '2026-03-07 15:10:54', '2026-03-07 15:25:14'),
(362, 120, 'ORD202603085B5547', 'Ánh Đặng', 'anhd27695@gmail.com', '01923912312', 'Hanoi Museum, Pham Hung Road, Mễ Trì Hạ, Tu Liem Ward, Hanoi, 10161, Vietnam', 'Hanoi', 42990000.00, 21000.00, 0.00, 0.00, 0.00, NULL, 43011000.00, 'momo', 'pending', 'pending', '\nMoMo RequestID: 1772972797 | Type: atm', NULL, NULL, NULL, '2026-03-08 12:26:37', '2026-03-08 12:26:37'),
(363, 120, 'ORD20260308FE1B04', 'Ánh Đặng', 'anhd27695@gmail.com', '01923912312', 'Hanoi Museum, Pham Hung Road, Mễ Trì Hạ, Tu Liem Ward, Hanoi, 10161, Vietnam', 'Hanoi', 15990000.00, 21000.00, 0.00, 0.00, 0.00, NULL, 16011000.00, 'momo', 'pending', 'pending', '\nMoMo RequestID: 1772973058 | Type: atm', NULL, NULL, NULL, '2026-03-08 12:30:58', '2026-03-08 12:30:58'),
(364, 120, 'ORD20260308AD2967', 'Ánh Đặng', 'anhd27695@gmail.com', '01923912312', 'Noi Bai International Airport, To Thang Long Bridge, Noi Bai Commune, Hanoi, Vietnam', 'Hanoi', 15990000.00, 50000.00, 0.00, 0.00, 0.00, NULL, 16040000.00, 'vnpay', 'paid', 'delivered', '\nVNPAY Success: {\"vnp_Amount\":\"1604000000\",\"vnp_BankCode\":\"NCB\",\"vnp_BankTranNo\":\"VNP15442436\",\"vnp_CardType\":\"ATM\",\"vnp_OrderInfo\":\"Thanh toan don hang #ORD20260308AD2967\",\"vnp_PayDate\":\"20260308193249\",\"vnp_ResponseCode\":\"00\",\"vnp_TmnCode\":\"7FO32J8B\",\"vnp_TransactionNo\":\"15442436\",\"vnp_TransactionStatus\":\"00\",\"vnp_TxnRef\":\"ORD20260308AD2967\"}', NULL, NULL, '2026-03-08 12:40:40', '2026-03-08 12:32:07', '2026-03-08 12:40:40'),
(365, 1, 'ORD20260308E85B96', 'Admin', 'admin@nexttech.com', '0123456789', '123 Admin Street', 'Hanoi', 38990000.00, 0.00, 0.00, 0.00, 0.00, NULL, 38990000.00, 'vnpay', 'paid', 'shipped', '\nVNPAY Success: {\"vnp_Amount\":\"3899000000\",\"vnp_BankCode\":\"NCB\",\"vnp_BankTranNo\":\"VNP15442440\",\"vnp_CardType\":\"ATM\",\"vnp_OrderInfo\":\"Thanh toan don hang #ORD20260308E85B96\",\"vnp_PayDate\":\"20260308193508\",\"vnp_ResponseCode\":\"00\",\"vnp_TmnCode\":\"7FO32J8B\",\"vnp_TransactionNo\":\"15442440\",\"vnp_TransactionStatus\":\"00\",\"vnp_TxnRef\":\"ORD20260308E85B96\"}', NULL, NULL, NULL, '2026-03-08 12:34:32', '2026-03-08 12:40:49'),
(366, 1, 'ORD2026030858313C', 'Admin', 'admin@nexttech.com', '0123456789', '123 Admin Street', 'Hanoi', 42990000.00, 0.00, 0.00, 0.00, 0.00, NULL, 42990000.00, 'momo', 'pending', 'pending', '\nMoMo RequestID: 1772973908 | Type: atm', NULL, NULL, NULL, '2026-03-08 12:45:08', '2026-03-08 12:45:08'),
(367, 1, 'ORD202603080F2E85', 'Admin', 'admin@nexttech.com', '0123456789', '123 Admin Street', 'Hanoi', 38990000.00, 0.00, 0.00, 0.00, 0.00, NULL, 38990000.00, 'momo', 'pending', 'pending', '\nMoMo RequestID: 1772974656 | Type: atm', NULL, NULL, NULL, '2026-03-08 12:57:36', '2026-03-08 12:57:36'),
(368, 1, 'ORD202603084FF2A8', 'Admin', 'admin@nexttech.com', '0123456789', '123 Admin Street', 'Hanoi', 17990000.00, 0.00, 0.00, 0.00, 0.00, NULL, 17990000.00, 'momo', 'pending', 'pending', '\nMoMo RequestID: 1772974917 | Type: atm', NULL, NULL, NULL, '2026-03-08 13:01:57', '2026-03-08 13:01:57'),
(369, 1, 'ORD20260308BB46D7', 'Admin', 'admin@nexttech.com', '0123456789', '123 Admin Street', 'Hanoi', 17990000.00, 0.00, 0.00, 0.00, 0.00, NULL, 17990000.00, 'momo', 'pending', 'pending', '\nMoMo RequestID: 1772975024 | Type: atm', NULL, NULL, NULL, '2026-03-08 13:03:44', '2026-03-08 13:03:44'),
(370, 1, 'ORD20260308DD4506', 'Admin', 'admin@nexttech.com', '0123456789', '123 Admin Street', 'Hanoi', 17990000.00, 0.00, 0.00, 0.00, 0.00, NULL, 17990000.00, 'momo', 'failed', 'cancelled', '\nMoMo RequestID: 1772975153 | Type: atm\nPayment Failed - Giao dịch bị từ chối bởi người dùng.', NULL, NULL, NULL, '2026-03-08 13:05:53', '2026-03-08 13:10:16'),
(371, 1, 'ORD202603080C58EC', 'Admin', 'admin@nexttech.com', '0123456789', '123 Admin Street', 'Hanoi', 17990000.00, 0.00, 0.00, 0.00, 0.00, NULL, 17990000.00, 'cod', 'pending', 'pending', NULL, NULL, NULL, NULL, '2026-03-08 13:10:49', '2026-03-08 13:10:49'),
(372, 1, 'ORD2026030827CA56', 'Admin', 'admin@nexttech.com', '0123456789', '123 Admin Street', 'Hanoi', 42990000.00, 0.00, 0.00, 0.00, 0.00, NULL, 42990000.00, 'momo', 'failed', 'cancelled', '\nMoMo RequestID: 1772975477 | Type: atm\nPayment Failed - Giao dịch bị từ chối bởi người dùng.', NULL, NULL, NULL, '2026-03-08 13:11:17', '2026-03-08 13:13:12'),
(373, 1, 'ORD202603089C3D3B', 'Admin', 'admin@nexttech.com', '0123456789', 'Hanoi Museum, Pham Hung Road, Mễ Trì Hạ, Tu Liem Ward, Hanoi, 10161, Vietnam', 'Hanoi', 350000.00, 21000.00, 0.00, 0.00, 0.00, NULL, 371000.00, 'momo', 'pending', 'pending', '\nMoMo RequestID: 1772977125 | Type: atm', NULL, NULL, NULL, '2026-03-08 13:38:45', '2026-03-08 13:38:45'),
(374, 120, 'ORD20260308D9D3FF', 'Ánh Đặng', 'anhd27695@gmail.com', '123123123123', 'Hanoi Train Station, 120, Le Duan Road, Van Mieu - Quoc Tu Giam Ward, Hanoi, 11508, Vietnam', 'Hanoi', 350000.00, 21000.00, 0.00, 0.00, 0.00, NULL, 371000.00, 'momo', 'pending', 'pending', '\nMoMo RequestID: 1772977427 | Type: atm', NULL, NULL, NULL, '2026-03-08 13:43:47', '2026-03-08 13:43:47');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `order_items`
--

CREATE TABLE `order_items` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `order_id` bigint(20) UNSIGNED NOT NULL,
  `product_id` bigint(20) UNSIGNED NOT NULL,
  `flash_sale_id` bigint(20) UNSIGNED DEFAULT NULL,
  `product_name` varchar(255) NOT NULL,
  `product_sku` varchar(255) NOT NULL,
  `quantity` int(11) NOT NULL,
  `price` decimal(12,2) NOT NULL,
  `flash_price` decimal(12,2) DEFAULT NULL,
  `subtotal` decimal(12,2) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `order_items`
--

INSERT INTO `order_items` (`id`, `order_id`, `product_id`, `flash_sale_id`, `product_name`, `product_sku`, `quantity`, `price`, `flash_price`, `subtotal`, `created_at`, `updated_at`) VALUES
(11, 11, 53, NULL, 'Asus ROG Strix G16 G614JV', 'ASUS-ROG16-I7-16-1TB-4060', 1, 42990000.00, NULL, 42990000.00, '2025-12-26 01:33:31', '2025-12-26 01:33:31'),
(12, 12, 53, NULL, 'Asus ROG Strix G16 G614JV', 'ASUS-ROG16-I7-16-1TB-4060', 1, 42990000.00, NULL, 42990000.00, '2025-12-26 02:16:44', '2025-12-26 02:16:44'),
(13, 13, 53, NULL, 'Asus ROG Strix G16 G614JV', 'ASUS-ROG16-I7-16-1TB-4060', 2, 42990000.00, NULL, 85980000.00, '2025-12-26 02:17:05', '2025-12-26 02:17:05'),
(14, 14, 53, NULL, 'Asus ROG Strix G16 G614JV', 'ASUS-ROG16-I7-16-1TB-4060', 1, 42990000.00, NULL, 42990000.00, '2025-12-26 02:25:45', '2025-12-26 02:25:45'),
(15, 15, 53, NULL, 'Asus ROG Strix G16 G614JV', 'ASUS-ROG16-I7-16-1TB-4060', 1, 42990000.00, NULL, 42990000.00, '2025-12-26 02:26:09', '2025-12-26 02:26:09'),
(16, 16, 53, NULL, 'Asus ROG Strix G16 G614JV', 'ASUS-ROG16-I7-16-1TB-4060', 1, 42990000.00, NULL, 42990000.00, '2025-12-26 02:35:59', '2025-12-26 02:35:59'),
(17, 17, 53, NULL, 'Asus ROG Strix G16 G614JV', 'ASUS-ROG16-I7-16-1TB-4060', 1, 42990000.00, NULL, 42990000.00, '2025-12-26 02:36:28', '2025-12-26 02:36:28'),
(18, 18, 53, NULL, 'Asus ROG Strix G16 G614JV', 'ASUS-ROG16-I7-16-1TB-4060', 1, 42990000.00, NULL, 42990000.00, '2025-12-26 02:47:40', '2025-12-26 02:47:40'),
(19, 19, 53, NULL, 'Asus ROG Strix G16 G614JV', 'ASUS-ROG16-I7-16-1TB-4060', 1, 42990000.00, NULL, 42990000.00, '2025-12-26 10:38:53', '2025-12-26 10:38:53'),
(20, 20, 53, NULL, 'Asus ROG Strix G16 G614JV', 'ASUS-ROG16-I7-16-1TB-4060', 1, 42990000.00, NULL, 42990000.00, '2025-12-26 10:59:58', '2025-12-26 10:59:58'),
(21, 21, 53, NULL, 'Asus ROG Strix G16 G614JV', 'ASUS-ROG16-I7-16-1TB-4060', 1, 42990000.00, NULL, 42990000.00, '2025-12-26 12:17:45', '2025-12-26 12:17:45'),
(22, 22, 53, NULL, 'Asus ROG Strix G16 G614JV', 'ASUS-ROG16-I7-16-1TB-4060', 1, 42990000.00, NULL, 42990000.00, '2025-12-26 12:39:55', '2025-12-26 12:39:55'),
(23, 23, 53, NULL, 'Asus ROG Strix G16 G614JV', 'ASUS-ROG16-I7-16-1TB-4060', 1, 42990000.00, NULL, 42990000.00, '2025-12-26 13:11:47', '2025-12-26 13:11:47'),
(24, 24, 53, NULL, 'Asus ROG Strix G16 G614JV', 'ASUS-ROG16-I7-16-1TB-4060', 1, 42990000.00, NULL, 42990000.00, '2025-12-26 13:41:31', '2025-12-26 13:41:31'),
(25, 25, 53, NULL, 'Asus ROG Strix G16 G614JV', 'ASUS-ROG16-I7-16-1TB-4060', 1, 42990000.00, NULL, 42990000.00, '2025-12-26 14:19:06', '2025-12-26 14:19:06'),
(26, 26, 53, NULL, 'Asus ROG Strix G16 G614JV', 'ASUS-ROG16-I7-16-1TB-4060', 1, 42990000.00, NULL, 42990000.00, '2025-12-26 14:21:29', '2025-12-26 14:21:29'),
(27, 27, 80, NULL, 'Crucial P3 Plus 1TB NVMe M.2 PCIe Gen 4.0', 'SSD-CRU-9963', 1, 2290000.00, NULL, 2290000.00, '2026-01-08 03:17:14', '2026-01-08 03:17:14'),
(28, 28, 80, NULL, 'Crucial P3 Plus 1TB NVMe M.2 PCIe Gen 4.0', 'SSD-CRU-9963', 1, 2290000.00, NULL, 2290000.00, '2026-01-08 03:30:19', '2026-01-08 03:30:19'),
(32, 32, 53, NULL, 'Asus ROG Strix G16 G614JV', 'ASUS-ROG16-I7-16-1TB-4060', 1, 42990000.00, NULL, 42990000.00, '2026-01-08 04:16:57', '2026-01-08 04:16:57'),
(33, 33, 74, NULL, 'G.Skill Trident Z5 RGB 32GB (2x16GB) DDR5 6000MHz', 'RAM-GSK-1555', 1, 5490000.00, NULL, 5490000.00, '2026-01-08 04:25:56', '2026-01-08 04:25:56'),
(34, 34, 65, NULL, 'Balo Laptop 15.6 inch', 'ACC-3DVCQX', 1, 650000.00, NULL, 650000.00, '2026-01-08 04:32:54', '2026-01-08 04:32:54'),
(35, 35, 81, NULL, 'Seagate FireCuda 530 2TB NVMe M.2 PCIe Gen 4.0', 'SSD-SEA-1297', 1, 6490000.00, NULL, 6490000.00, '2026-01-18 04:49:56', '2026-01-18 04:49:56'),
(36, 36, 63, NULL, 'Bàn phím cơ Keychron K2', 'ACC-7HPCDU', 2, 1890700.00, NULL, 3781400.00, '2025-11-08 17:17:04', '2025-11-08 17:17:04'),
(37, 36, 66, NULL, 'Đế tản nhiệt laptop Cooling Pad', 'ACC-ASJ0L6', 2, 325000.00, NULL, 650000.00, '2025-11-08 17:17:04', '2025-11-08 17:17:04'),
(38, 36, 71, NULL, 'Lót chuột Gaming XXL', 'ACC-T4JYPK', 2, 190000.00, NULL, 380000.00, '2025-11-08 17:17:04', '2025-11-08 17:17:04'),
(39, 36, 73, NULL, 'Kingston Fury Beast 32GB (2x16GB) DDR4 3600MHz RGB', 'RAM-KIN-6835', 2, 2990000.00, NULL, 5980000.00, '2025-11-08 17:17:04', '2025-11-08 17:17:04'),
(40, 37, 48, NULL, 'Acer Aspire 5 A515-58GM', 'ACER-ASP5-I5-16-512-2050', 3, 17990000.00, NULL, 53970000.00, '2025-10-24 00:12:23', '2025-10-24 00:12:23'),
(41, 37, 51, NULL, 'Dell XPS 13 9315', 'DELL-XPS13-I7-16-512', 2, 29990000.00, NULL, 59980000.00, '2025-10-24 00:12:23', '2025-10-24 00:12:23'),
(42, 37, 55, NULL, 'Lenovo Legion 5 Pro 16IRX8', 'LEN-LEG5-I7-16-1TB-4060', 3, 35990000.00, NULL, 107970000.00, '2025-10-24 00:12:23', '2025-10-24 00:12:23'),
(43, 37, 71, NULL, 'Lót chuột Gaming XXL', 'ACC-T4JYPK', 3, 190000.00, NULL, 570000.00, '2025-10-24 00:12:23', '2025-10-24 00:12:23'),
(44, 38, 46, NULL, 'Lenovo ThinkPad E14 Gen 5', 'LEN-E14-I7-16-512', 3, 21990000.00, NULL, 65970000.00, '2026-01-16 23:22:33', '2026-01-16 23:22:33'),
(45, 38, 56, NULL, 'Lenovo Yoga Slim 7 14IMH9', 'LEN-YOGA7-U7-16-1TB', 1, 27990000.00, NULL, 27990000.00, '2026-01-16 23:22:33', '2026-01-16 23:22:33'),
(46, 38, 60, NULL, 'Acer Nitro 5 AN515-58', 'ACER-NIT5-I7-16-512-4060', 3, 28990000.00, NULL, 86970000.00, '2026-01-16 23:22:33', '2026-01-16 23:22:33'),
(47, 38, 81, NULL, 'Seagate FireCuda 530 2TB NVMe M.2 PCIe Gen 4.0', 'SSD-SEA-1297', 1, 5990000.00, NULL, 5990000.00, '2026-01-16 23:22:33', '2026-01-16 23:22:33'),
(48, 39, 56, NULL, 'Lenovo Yoga Slim 7 14IMH9', 'LEN-YOGA7-U7-16-1TB', 1, 27990000.00, NULL, 27990000.00, '2025-10-25 05:11:18', '2025-10-25 05:11:18'),
(49, 40, 80, NULL, 'Crucial P3 Plus 1TB NVMe M.2 PCIe Gen 4.0', 'SSD-CRU-9963', 2, 2290000.00, NULL, 4580000.00, '2025-08-10 21:13:13', '2025-08-10 21:13:13'),
(50, 41, 74, NULL, 'G.Skill Trident Z5 RGB 32GB (2x16GB) DDR5 6000MHz', 'RAM-GSK-1555', 2, 4990000.00, NULL, 9980000.00, '2025-07-21 00:14:51', '2025-07-21 00:14:51'),
(51, 41, 77, NULL, 'Samsung 980 PRO 1TB NVMe M.2 PCIe Gen 4.0', 'SSD-SAM-6792', 1, 2890000.00, NULL, 2890000.00, '2025-07-21 00:14:51', '2025-07-21 00:14:51'),
(52, 42, 53, NULL, 'Asus ROG Strix G16 G614JV', 'ASUS-ROG16-I7-16-1TB-4060', 2, 39990000.00, NULL, 79980000.00, '2025-07-24 14:51:13', '2025-07-24 14:51:13'),
(53, 42, 57, NULL, 'HP Envy 13-ba1535TU', 'HP-ENVY13-I7-16-512', 2, 22990000.00, NULL, 45980000.00, '2025-07-24 14:51:13', '2025-07-24 14:51:13'),
(54, 42, 60, NULL, 'Acer Nitro 5 AN515-58', 'ACER-NIT5-I7-16-512-4060', 3, 28990000.00, NULL, 86970000.00, '2025-07-24 14:51:13', '2025-07-24 14:51:13'),
(55, 43, 47, NULL, 'HP Pavilion 15-eg2081TU', 'HP-PAV15-I5-8-512', 2, 13592000.00, NULL, 27184000.00, '2025-10-19 18:27:27', '2025-10-19 18:27:27'),
(56, 43, 55, NULL, 'Lenovo Legion 5 Pro 16IRX8', 'LEN-LEG5-I7-16-1TB-4060', 1, 35990000.00, NULL, 35990000.00, '2025-10-19 18:27:27', '2025-10-19 18:27:27'),
(57, 43, 77, NULL, 'Samsung 980 PRO 1TB NVMe M.2 PCIe Gen 4.0', 'SSD-SAM-6792', 2, 2890000.00, NULL, 5780000.00, '2025-10-19 18:27:27', '2025-10-19 18:27:27'),
(58, 44, 68, NULL, 'Webcam Full HD 1080p', 'ACC-YIJO2T', 1, 890000.00, NULL, 890000.00, '2025-08-28 02:51:25', '2025-08-28 02:51:25'),
(59, 44, 70, NULL, 'Sạc Laptop 65W USB-C', 'ACC-YU23UK', 2, 590000.00, NULL, 1180000.00, '2025-08-28 02:51:25', '2025-08-28 02:51:25'),
(60, 44, 79, NULL, 'Kingston NV2 500GB NVMe M.2 PCIe Gen 4.0', 'SSD-KIN-4364', 3, 990000.00, NULL, 2970000.00, '2025-08-28 02:51:25', '2025-08-28 02:51:25'),
(61, 45, 50, NULL, 'MSI Katana 15 B13VGK', 'MSI-KAT15-I7-16-1TB-4070', 1, 30792300.00, NULL, 30792300.00, '2025-10-07 14:32:43', '2025-10-07 14:32:43'),
(62, 45, 51, NULL, 'Dell XPS 13 9315', 'DELL-XPS13-I7-16-512', 2, 29990000.00, NULL, 59980000.00, '2025-10-07 14:32:43', '2025-10-07 14:32:43'),
(63, 45, 70, NULL, 'Sạc Laptop 65W USB-C', 'ACC-YU23UK', 1, 590000.00, NULL, 590000.00, '2025-10-07 14:32:43', '2025-10-07 14:32:43'),
(64, 45, 73, NULL, 'Kingston Fury Beast 32GB (2x16GB) DDR4 3600MHz RGB', 'RAM-KIN-6835', 1, 2990000.00, NULL, 2990000.00, '2025-10-07 14:32:43', '2025-10-07 14:32:43'),
(65, 46, 54, NULL, 'Asus Zenbook 14 OLED UX3405MA', 'ASUS-ZEN14-U7-16-512', 2, 26990000.00, NULL, 53980000.00, '2025-12-05 02:01:46', '2025-12-05 02:01:46'),
(66, 46, 55, NULL, 'Lenovo Legion 5 Pro 16IRX8', 'LEN-LEG5-I7-16-1TB-4060', 3, 35990000.00, NULL, 107970000.00, '2025-12-05 02:01:46', '2025-12-05 02:01:46'),
(67, 47, 65, NULL, 'Balo Laptop 15.6 inch', 'ACC-3DVCQX', 1, 450000.00, NULL, 450000.00, '2025-11-12 15:11:48', '2025-11-12 15:11:48'),
(68, 48, 53, NULL, 'Asus ROG Strix G16 G614JV', 'ASUS-ROG16-I7-16-1TB-4060', 3, 39990000.00, NULL, 119970000.00, '2026-01-06 00:16:52', '2026-01-06 00:16:52'),
(69, 49, 42, NULL, 'Dell Vostro 3520', 'DELL-VOS15-I7-16-512', 1, 19990000.00, NULL, 19990000.00, '2026-01-06 10:38:13', '2026-01-06 10:38:13'),
(70, 49, 62, NULL, 'Chuột Gaming Logitech G502 HERO', 'ACC-VOQKEU', 1, 1290000.00, NULL, 1290000.00, '2026-01-06 10:38:13', '2026-01-06 10:38:13'),
(71, 50, 45, NULL, 'Lenovo IdeaPad Slim 3 15IAH8', 'LEN-SLIM3-I5-8-512', 1, 12990000.00, NULL, 12990000.00, '2025-11-21 00:06:23', '2025-11-21 00:06:23'),
(72, 50, 53, NULL, 'Asus ROG Strix G16 G614JV', 'ASUS-ROG16-I7-16-1TB-4060', 1, 39990000.00, NULL, 39990000.00, '2025-11-21 00:06:23', '2025-11-21 00:06:23'),
(73, 51, 54, NULL, 'Asus Zenbook 14 OLED UX3405MA', 'ASUS-ZEN14-U7-16-512', 3, 26990000.00, NULL, 80970000.00, '2025-08-20 04:49:36', '2025-08-20 04:49:36'),
(74, 51, 60, NULL, 'Acer Nitro 5 AN515-58', 'ACER-NIT5-I7-16-512-4060', 1, 28990000.00, NULL, 28990000.00, '2025-08-20 04:49:36', '2025-08-20 04:49:36'),
(75, 51, 64, NULL, 'Tai nghe Gaming HyperX Cloud II', 'ACC-QU7TXZ', 2, 1890000.00, NULL, 3780000.00, '2025-08-20 04:49:36', '2025-08-20 04:49:36'),
(76, 51, 71, NULL, 'Lót chuột Gaming XXL', 'ACC-T4JYPK', 1, 190000.00, NULL, 190000.00, '2025-08-20 04:49:36', '2025-08-20 04:49:36'),
(77, 52, 75, NULL, 'Crucial Ballistix 16GB (2x8GB) DDR4 3200MHz', 'RAM-CRU-5586', 3, 1590000.00, NULL, 4770000.00, '2025-08-05 22:13:29', '2025-08-05 22:13:29'),
(78, 53, 47, NULL, 'HP Pavilion 15-eg2081TU', 'HP-PAV15-I5-8-512', 2, 13592000.00, NULL, 27184000.00, '2025-12-01 17:22:25', '2025-12-01 17:22:25'),
(79, 53, 68, NULL, 'Webcam Full HD 1080p', 'ACC-YIJO2T', 3, 890000.00, NULL, 2670000.00, '2025-12-01 17:22:25', '2025-12-01 17:22:25'),
(80, 54, 50, NULL, 'MSI Katana 15 B13VGK', 'MSI-KAT15-I7-16-1TB-4070', 2, 30792300.00, NULL, 61584600.00, '2025-12-16 09:44:01', '2025-12-16 09:44:01'),
(81, 54, 76, NULL, 'Kingston Fury Impact 32GB (2x16GB) DDR4 3200MHz SODIMM', 'RAM-KIN-7454', 3, 2690000.00, NULL, 8070000.00, '2025-12-16 09:44:01', '2025-12-16 09:44:01'),
(82, 54, 81, NULL, 'Seagate FireCuda 530 2TB NVMe M.2 PCIe Gen 4.0', 'SSD-SEA-1297', 1, 5990000.00, NULL, 5990000.00, '2025-12-16 09:44:01', '2025-12-16 09:44:01'),
(83, 55, 58, NULL, 'HP Victus 16-r0127TX', 'HP-VIC16-I5-16-512-4050', 3, 24990000.00, NULL, 74970000.00, '2025-12-20 05:46:15', '2025-12-20 05:46:15'),
(84, 55, 60, NULL, 'Acer Nitro 5 AN515-58', 'ACER-NIT5-I7-16-512-4060', 2, 28990000.00, NULL, 57980000.00, '2025-12-20 05:46:15', '2025-12-20 05:46:15'),
(85, 55, 74, NULL, 'G.Skill Trident Z5 RGB 32GB (2x16GB) DDR5 6000MHz', 'RAM-GSK-1555', 3, 4990000.00, NULL, 14970000.00, '2025-12-20 05:46:15', '2025-12-20 05:46:15'),
(86, 56, 62, NULL, 'Chuột Gaming Logitech G502 HERO', 'ACC-VOQKEU', 1, 1290000.00, NULL, 1290000.00, '2026-01-09 18:49:39', '2026-01-09 18:49:39'),
(87, 57, 59, NULL, 'Acer Swift 3 SF314-512', 'ACER-SWIFT3-I5-16-512', 2, 14392000.00, NULL, 28784000.00, '2025-12-24 13:56:04', '2025-12-24 13:56:04'),
(88, 57, 69, NULL, 'Cáp USB-C to HDMI 4K', 'ACC-MG88T8', 1, 290000.00, NULL, 290000.00, '2025-12-24 13:56:04', '2025-12-24 13:56:04'),
(89, 57, 75, NULL, 'Crucial Ballistix 16GB (2x8GB) DDR4 3200MHz', 'RAM-CRU-5586', 3, 1590000.00, NULL, 4770000.00, '2025-12-24 13:56:04', '2025-12-24 13:56:04'),
(90, 58, 41, NULL, 'Dell Inspiron 15 3520', 'DELL-INS15-I5-8-512', 3, 13990000.00, NULL, 41970000.00, '2025-12-21 05:36:54', '2025-12-21 05:36:54'),
(91, 59, 41, NULL, 'Dell Inspiron 15 3520', 'DELL-INS15-I5-8-512', 1, 13990000.00, NULL, 13990000.00, '2025-10-11 04:44:23', '2025-10-11 04:44:23'),
(92, 59, 43, NULL, 'Asus Vivobook 15 OLED A1505VA', 'ASUS-VIVO15-I5-16-512', 1, 16990000.00, NULL, 16990000.00, '2025-10-11 04:44:23', '2025-10-11 04:44:23'),
(93, 59, 58, NULL, 'HP Victus 16-r0127TX', 'HP-VIC16-I5-16-512-4050', 1, 24990000.00, NULL, 24990000.00, '2025-10-11 04:44:23', '2025-10-11 04:44:23'),
(94, 59, 61, NULL, 'MSI Prestige 14 Evo A13M', 'MSI-PRE14-I7-16-1TB', 3, 25990000.00, NULL, 77970000.00, '2025-10-11 04:44:23', '2025-10-11 04:44:23'),
(95, 60, 65, NULL, 'Balo Laptop 15.6 inch', 'ACC-3DVCQX', 2, 450000.00, NULL, 900000.00, '2025-10-08 10:25:34', '2025-10-08 10:25:34'),
(96, 60, 81, NULL, 'Seagate FireCuda 530 2TB NVMe M.2 PCIe Gen 4.0', 'SSD-SEA-1297', 2, 5990000.00, NULL, 11980000.00, '2025-10-08 10:25:34', '2025-10-08 10:25:34'),
(97, 61, 68, NULL, 'Webcam Full HD 1080p', 'ACC-YIJO2T', 3, 890000.00, NULL, 2670000.00, '2026-01-16 23:57:19', '2026-01-16 23:57:19'),
(98, 62, 49, NULL, 'MSI GF63 Thin 11UC', 'MSI-GF63-I5-8-512-3050', 2, 19990000.00, NULL, 39980000.00, '2025-12-24 01:00:26', '2025-12-24 01:00:26'),
(99, 62, 55, NULL, 'Lenovo Legion 5 Pro 16IRX8', 'LEN-LEG5-I7-16-1TB-4060', 2, 35990000.00, NULL, 71980000.00, '2025-12-24 01:00:26', '2025-12-24 01:00:26'),
(100, 62, 58, NULL, 'HP Victus 16-r0127TX', 'HP-VIC16-I5-16-512-4050', 2, 24990000.00, NULL, 49980000.00, '2025-12-24 01:00:26', '2025-12-24 01:00:26'),
(101, 62, 60, NULL, 'Acer Nitro 5 AN515-58', 'ACER-NIT5-I7-16-512-4060', 3, 28990000.00, NULL, 86970000.00, '2025-12-24 01:00:26', '2025-12-24 01:00:26'),
(102, 63, 61, NULL, 'MSI Prestige 14 Evo A13M', 'MSI-PRE14-I7-16-1TB', 1, 25990000.00, NULL, 25990000.00, '2025-12-12 17:05:36', '2025-12-12 17:05:36'),
(103, 63, 63, NULL, 'Bàn phím cơ Keychron K2', 'ACC-7HPCDU', 1, 1890700.00, NULL, 1890700.00, '2025-12-12 17:05:36', '2025-12-12 17:05:36'),
(104, 64, 41, NULL, 'Dell Inspiron 15 3520', 'DELL-INS15-I5-8-512', 3, 13990000.00, NULL, 41970000.00, '2026-01-17 08:30:23', '2026-01-17 08:30:23'),
(105, 64, 65, NULL, 'Balo Laptop 15.6 inch', 'ACC-3DVCQX', 3, 450000.00, NULL, 1350000.00, '2026-01-17 08:30:23', '2026-01-17 08:30:23'),
(106, 64, 74, NULL, 'G.Skill Trident Z5 RGB 32GB (2x16GB) DDR5 6000MHz', 'RAM-GSK-1555', 1, 4990000.00, NULL, 4990000.00, '2026-01-17 08:30:23', '2026-01-17 08:30:23'),
(107, 64, 79, NULL, 'Kingston NV2 500GB NVMe M.2 PCIe Gen 4.0', 'SSD-KIN-4364', 3, 990000.00, NULL, 2970000.00, '2026-01-17 08:30:23', '2026-01-17 08:30:23'),
(108, 65, 60, NULL, 'Acer Nitro 5 AN515-58', 'ACER-NIT5-I7-16-512-4060', 3, 28990000.00, NULL, 86970000.00, '2026-01-14 03:05:03', '2026-01-14 03:05:03'),
(109, 66, 63, NULL, 'Bàn phím cơ Keychron K2', 'ACC-7HPCDU', 2, 1890700.00, NULL, 3781400.00, '2025-09-05 01:16:41', '2025-09-05 01:16:41'),
(110, 67, 49, NULL, 'MSI GF63 Thin 11UC', 'MSI-GF63-I5-8-512-3050', 3, 19990000.00, NULL, 59970000.00, '2026-01-13 07:50:53', '2026-01-13 07:50:53'),
(111, 67, 54, NULL, 'Asus Zenbook 14 OLED UX3405MA', 'ASUS-ZEN14-U7-16-512', 2, 26990000.00, NULL, 53980000.00, '2026-01-13 07:50:53', '2026-01-13 07:50:53'),
(112, 67, 69, NULL, 'Cáp USB-C to HDMI 4K', 'ACC-MG88T8', 1, 290000.00, NULL, 290000.00, '2026-01-13 07:50:53', '2026-01-13 07:50:53'),
(113, 68, 57, NULL, 'HP Envy 13-ba1535TU', 'HP-ENVY13-I7-16-512', 3, 22990000.00, NULL, 68970000.00, '2025-08-12 11:29:03', '2025-08-12 11:29:03'),
(114, 68, 58, NULL, 'HP Victus 16-r0127TX', 'HP-VIC16-I5-16-512-4050', 3, 24990000.00, NULL, 74970000.00, '2025-08-12 11:29:03', '2025-08-12 11:29:03'),
(115, 68, 59, NULL, 'Acer Swift 3 SF314-512', 'ACER-SWIFT3-I5-16-512', 3, 14392000.00, NULL, 43176000.00, '2025-08-12 11:29:03', '2025-08-12 11:29:03'),
(116, 68, 61, NULL, 'MSI Prestige 14 Evo A13M', 'MSI-PRE14-I7-16-1TB', 2, 25990000.00, NULL, 51980000.00, '2025-08-12 11:29:03', '2025-08-12 11:29:03'),
(117, 69, 69, NULL, 'Cáp USB-C to HDMI 4K', 'ACC-MG88T8', 2, 290000.00, NULL, 580000.00, '2025-12-10 23:41:43', '2025-12-10 23:41:43'),
(118, 69, 72, NULL, 'Corsair Vengeance RGB Pro 16GB (2x8GB) DDR4 3200MHz', 'RAM-COR-9174', 1, 1690000.00, NULL, 1690000.00, '2025-12-10 23:41:43', '2025-12-10 23:41:43'),
(119, 70, 64, NULL, 'Tai nghe Gaming HyperX Cloud II', 'ACC-QU7TXZ', 2, 1890000.00, NULL, 3780000.00, '2025-10-10 13:01:17', '2025-10-10 13:01:17'),
(120, 70, 70, NULL, 'Sạc Laptop 65W USB-C', 'ACC-YU23UK', 3, 590000.00, NULL, 1770000.00, '2025-10-10 13:01:17', '2025-10-10 13:01:17'),
(121, 70, 71, NULL, 'Lót chuột Gaming XXL', 'ACC-T4JYPK', 2, 190000.00, NULL, 380000.00, '2025-10-10 13:01:17', '2025-10-10 13:01:17'),
(122, 71, 43, NULL, 'Asus Vivobook 15 OLED A1505VA', 'ASUS-VIVO15-I5-16-512', 3, 16990000.00, NULL, 50970000.00, '2025-12-07 12:22:14', '2025-12-07 12:22:14'),
(123, 71, 78, NULL, 'WD Black SN850X 2TB NVMe M.2 PCIe Gen 4.0', 'SSD-WES-8018', 1, 5490000.00, NULL, 5490000.00, '2025-12-07 12:22:14', '2025-12-07 12:22:14'),
(124, 72, 50, NULL, 'MSI Katana 15 B13VGK', 'MSI-KAT15-I7-16-1TB-4070', 1, 30792300.00, NULL, 30792300.00, '2025-12-15 19:26:58', '2025-12-15 19:26:58'),
(125, 72, 51, NULL, 'Dell XPS 13 9315', 'DELL-XPS13-I7-16-512', 2, 29990000.00, NULL, 59980000.00, '2025-12-15 19:26:58', '2025-12-15 19:26:58'),
(126, 72, 54, NULL, 'Asus Zenbook 14 OLED UX3405MA', 'ASUS-ZEN14-U7-16-512', 2, 26990000.00, NULL, 53980000.00, '2025-12-15 19:26:58', '2025-12-15 19:26:58'),
(127, 73, 51, NULL, 'Dell XPS 13 9315', 'DELL-XPS13-I7-16-512', 3, 29990000.00, NULL, 89970000.00, '2025-09-16 16:59:36', '2025-09-16 16:59:36'),
(128, 73, 69, NULL, 'Cáp USB-C to HDMI 4K', 'ACC-MG88T8', 2, 290000.00, NULL, 580000.00, '2025-09-16 16:59:36', '2025-09-16 16:59:36'),
(129, 73, 78, NULL, 'WD Black SN850X 2TB NVMe M.2 PCIe Gen 4.0', 'SSD-WES-8018', 1, 5490000.00, NULL, 5490000.00, '2025-09-16 16:59:36', '2025-09-16 16:59:36'),
(130, 73, 79, NULL, 'Kingston NV2 500GB NVMe M.2 PCIe Gen 4.0', 'SSD-KIN-4364', 3, 990000.00, NULL, 2970000.00, '2025-09-16 16:59:36', '2025-09-16 16:59:36'),
(131, 74, 42, NULL, 'Dell Vostro 3520', 'DELL-VOS15-I7-16-512', 2, 19990000.00, NULL, 39980000.00, '2025-11-01 11:11:29', '2025-11-01 11:11:29'),
(132, 74, 53, NULL, 'Asus ROG Strix G16 G614JV', 'ASUS-ROG16-I7-16-1TB-4060', 3, 39990000.00, NULL, 119970000.00, '2025-11-01 11:11:29', '2025-11-01 11:11:29'),
(133, 74, 59, NULL, 'Acer Swift 3 SF314-512', 'ACER-SWIFT3-I5-16-512', 3, 14392000.00, NULL, 43176000.00, '2025-11-01 11:11:29', '2025-11-01 11:11:29'),
(134, 74, 72, NULL, 'Corsair Vengeance RGB Pro 16GB (2x8GB) DDR4 3200MHz', 'RAM-COR-9174', 1, 1690000.00, NULL, 1690000.00, '2025-11-01 11:11:29', '2025-11-01 11:11:29'),
(135, 75, 54, NULL, 'Asus Zenbook 14 OLED UX3405MA', 'ASUS-ZEN14-U7-16-512', 3, 26990000.00, NULL, 80970000.00, '2025-10-08 01:12:16', '2025-10-08 01:12:16'),
(136, 75, 57, NULL, 'HP Envy 13-ba1535TU', 'HP-ENVY13-I7-16-512', 1, 22990000.00, NULL, 22990000.00, '2025-10-08 01:12:16', '2025-10-08 01:12:16'),
(137, 75, 62, NULL, 'Chuột Gaming Logitech G502 HERO', 'ACC-VOQKEU', 1, 1290000.00, NULL, 1290000.00, '2025-10-08 01:12:16', '2025-10-08 01:12:16'),
(138, 75, 75, NULL, 'Crucial Ballistix 16GB (2x8GB) DDR4 3200MHz', 'RAM-CRU-5586', 3, 1590000.00, NULL, 4770000.00, '2025-10-08 01:12:16', '2025-10-08 01:12:16'),
(139, 76, 63, NULL, 'Bàn phím cơ Keychron K2', 'ACC-7HPCDU', 2, 1890700.00, NULL, 3781400.00, '2025-10-28 18:36:54', '2025-10-28 18:36:54'),
(140, 76, 75, NULL, 'Crucial Ballistix 16GB (2x8GB) DDR4 3200MHz', 'RAM-CRU-5586', 3, 1590000.00, NULL, 4770000.00, '2025-10-28 18:36:54', '2025-10-28 18:36:54'),
(141, 77, 45, NULL, 'Lenovo IdeaPad Slim 3 15IAH8', 'LEN-SLIM3-I5-8-512', 3, 12990000.00, NULL, 38970000.00, '2025-11-23 22:34:16', '2025-11-23 22:34:16'),
(142, 77, 51, NULL, 'Dell XPS 13 9315', 'DELL-XPS13-I7-16-512', 3, 29990000.00, NULL, 89970000.00, '2025-11-23 22:34:16', '2025-11-23 22:34:16'),
(143, 78, 46, NULL, 'Lenovo ThinkPad E14 Gen 5', 'LEN-E14-I7-16-512', 2, 21990000.00, NULL, 43980000.00, '2025-09-08 12:35:33', '2025-09-08 12:35:33'),
(144, 78, 66, NULL, 'Đế tản nhiệt laptop Cooling Pad', 'ACC-ASJ0L6', 2, 325000.00, NULL, 650000.00, '2025-09-08 12:35:33', '2025-09-08 12:35:33'),
(145, 79, 41, NULL, 'Dell Inspiron 15 3520', 'DELL-INS15-I5-8-512', 3, 13990000.00, NULL, 41970000.00, '2026-01-14 23:48:07', '2026-01-14 23:48:07'),
(146, 79, 44, NULL, 'Asus TUF Gaming A15 FA507NU', 'ASUS-TUF15-R7-16-512-4050', 2, 24990000.00, NULL, 49980000.00, '2026-01-14 23:48:07', '2026-01-14 23:48:07'),
(147, 79, 57, NULL, 'HP Envy 13-ba1535TU', 'HP-ENVY13-I7-16-512', 3, 22990000.00, NULL, 68970000.00, '2026-01-14 23:48:07', '2026-01-14 23:48:07'),
(148, 79, 73, NULL, 'Kingston Fury Beast 32GB (2x16GB) DDR4 3600MHz RGB', 'RAM-KIN-6835', 3, 2990000.00, NULL, 8970000.00, '2026-01-14 23:48:07', '2026-01-14 23:48:07'),
(149, 80, 43, NULL, 'Asus Vivobook 15 OLED A1505VA', 'ASUS-VIVO15-I5-16-512', 2, 16990000.00, NULL, 33980000.00, '2025-09-15 00:04:47', '2025-09-15 00:04:47'),
(150, 80, 50, NULL, 'MSI Katana 15 B13VGK', 'MSI-KAT15-I7-16-1TB-4070', 3, 30792300.00, NULL, 92376900.00, '2025-09-15 00:04:47', '2025-09-15 00:04:47'),
(151, 80, 75, NULL, 'Crucial Ballistix 16GB (2x8GB) DDR4 3200MHz', 'RAM-CRU-5586', 1, 1590000.00, NULL, 1590000.00, '2025-09-15 00:04:47', '2025-09-15 00:04:47'),
(152, 80, 79, NULL, 'Kingston NV2 500GB NVMe M.2 PCIe Gen 4.0', 'SSD-KIN-4364', 2, 990000.00, NULL, 1980000.00, '2025-09-15 00:04:47', '2025-09-15 00:04:47'),
(153, 81, 51, NULL, 'Dell XPS 13 9315', 'DELL-XPS13-I7-16-512', 1, 29990000.00, NULL, 29990000.00, '2025-12-28 19:43:38', '2025-12-28 19:43:38'),
(154, 82, 50, NULL, 'MSI Katana 15 B13VGK', 'MSI-KAT15-I7-16-1TB-4070', 1, 30792300.00, NULL, 30792300.00, '2025-12-16 21:38:15', '2025-12-16 21:38:15'),
(155, 82, 56, NULL, 'Lenovo Yoga Slim 7 14IMH9', 'LEN-YOGA7-U7-16-1TB', 3, 27990000.00, NULL, 83970000.00, '2025-12-16 21:38:15', '2025-12-16 21:38:15'),
(156, 82, 66, NULL, 'Đế tản nhiệt laptop Cooling Pad', 'ACC-ASJ0L6', 3, 325000.00, NULL, 975000.00, '2025-12-16 21:38:15', '2025-12-16 21:38:15'),
(157, 82, 70, NULL, 'Sạc Laptop 65W USB-C', 'ACC-YU23UK', 3, 590000.00, NULL, 1770000.00, '2025-12-16 21:38:15', '2025-12-16 21:38:15'),
(158, 83, 42, NULL, 'Dell Vostro 3520', 'DELL-VOS15-I7-16-512', 2, 19990000.00, NULL, 39980000.00, '2026-01-14 04:13:37', '2026-01-14 04:13:37'),
(159, 83, 54, NULL, 'Asus Zenbook 14 OLED UX3405MA', 'ASUS-ZEN14-U7-16-512', 3, 26990000.00, NULL, 80970000.00, '2026-01-14 04:13:37', '2026-01-14 04:13:37'),
(160, 83, 55, NULL, 'Lenovo Legion 5 Pro 16IRX8', 'LEN-LEG5-I7-16-1TB-4060', 2, 35990000.00, NULL, 71980000.00, '2026-01-14 04:13:37', '2026-01-14 04:13:37'),
(161, 83, 71, NULL, 'Lót chuột Gaming XXL', 'ACC-T4JYPK', 3, 190000.00, NULL, 570000.00, '2026-01-14 04:13:37', '2026-01-14 04:13:37'),
(162, 84, 50, NULL, 'MSI Katana 15 B13VGK', 'MSI-KAT15-I7-16-1TB-4070', 3, 30792300.00, NULL, 92376900.00, '2025-08-06 17:52:39', '2025-08-06 17:52:39'),
(163, 84, 72, NULL, 'Corsair Vengeance RGB Pro 16GB (2x8GB) DDR4 3200MHz', 'RAM-COR-9174', 3, 1690000.00, NULL, 5070000.00, '2025-08-06 17:52:39', '2025-08-06 17:52:39'),
(164, 85, 49, NULL, 'MSI GF63 Thin 11UC', 'MSI-GF63-I5-8-512-3050', 3, 19990000.00, NULL, 59970000.00, '2025-10-29 06:22:07', '2025-10-29 06:22:07'),
(165, 85, 79, NULL, 'Kingston NV2 500GB NVMe M.2 PCIe Gen 4.0', 'SSD-KIN-4364', 3, 990000.00, NULL, 2970000.00, '2025-10-29 06:22:07', '2025-10-29 06:22:07'),
(166, 86, 46, NULL, 'Lenovo ThinkPad E14 Gen 5', 'LEN-E14-I7-16-512', 3, 21990000.00, NULL, 65970000.00, '2025-11-13 18:31:34', '2025-11-13 18:31:34'),
(167, 86, 59, NULL, 'Acer Swift 3 SF314-512', 'ACER-SWIFT3-I5-16-512', 3, 14392000.00, NULL, 43176000.00, '2025-11-13 18:31:34', '2025-11-13 18:31:34'),
(168, 86, 76, NULL, 'Kingston Fury Impact 32GB (2x16GB) DDR4 3200MHz SODIMM', 'RAM-KIN-7454', 3, 2690000.00, NULL, 8070000.00, '2025-11-13 18:31:34', '2025-11-13 18:31:34'),
(169, 86, 78, NULL, 'WD Black SN850X 2TB NVMe M.2 PCIe Gen 4.0', 'SSD-WES-8018', 1, 5490000.00, NULL, 5490000.00, '2025-11-13 18:31:34', '2025-11-13 18:31:34'),
(170, 87, 45, NULL, 'Lenovo IdeaPad Slim 3 15IAH8', 'LEN-SLIM3-I5-8-512', 1, 12990000.00, NULL, 12990000.00, '2025-12-27 08:47:52', '2025-12-27 08:47:52'),
(171, 88, 43, NULL, 'Asus Vivobook 15 OLED A1505VA', 'ASUS-VIVO15-I5-16-512', 1, 16990000.00, NULL, 16990000.00, '2025-08-01 10:58:26', '2025-08-01 10:58:26'),
(172, 88, 57, NULL, 'HP Envy 13-ba1535TU', 'HP-ENVY13-I7-16-512', 1, 22990000.00, NULL, 22990000.00, '2025-08-01 10:58:26', '2025-08-01 10:58:26'),
(173, 88, 70, NULL, 'Sạc Laptop 65W USB-C', 'ACC-YU23UK', 1, 590000.00, NULL, 590000.00, '2025-08-01 10:58:26', '2025-08-01 10:58:26'),
(174, 88, 80, NULL, 'Crucial P3 Plus 1TB NVMe M.2 PCIe Gen 4.0', 'SSD-CRU-9963', 2, 2290000.00, NULL, 4580000.00, '2025-08-01 10:58:26', '2025-08-01 10:58:26'),
(175, 89, 49, NULL, 'MSI GF63 Thin 11UC', 'MSI-GF63-I5-8-512-3050', 3, 19990000.00, NULL, 59970000.00, '2025-09-12 17:54:02', '2025-09-12 17:54:02'),
(176, 89, 51, NULL, 'Dell XPS 13 9315', 'DELL-XPS13-I7-16-512', 3, 29990000.00, NULL, 89970000.00, '2025-09-12 17:54:02', '2025-09-12 17:54:02'),
(177, 89, 54, NULL, 'Asus Zenbook 14 OLED UX3405MA', 'ASUS-ZEN14-U7-16-512', 2, 26990000.00, NULL, 53980000.00, '2025-09-12 17:54:02', '2025-09-12 17:54:02'),
(178, 90, 46, NULL, 'Lenovo ThinkPad E14 Gen 5', 'LEN-E14-I7-16-512', 2, 21990000.00, NULL, 43980000.00, '2025-08-09 15:30:51', '2025-08-09 15:30:51'),
(179, 90, 66, NULL, 'Đế tản nhiệt laptop Cooling Pad', 'ACC-ASJ0L6', 1, 325000.00, NULL, 325000.00, '2025-08-09 15:30:51', '2025-08-09 15:30:51'),
(180, 90, 76, NULL, 'Kingston Fury Impact 32GB (2x16GB) DDR4 3200MHz SODIMM', 'RAM-KIN-7454', 3, 2690000.00, NULL, 8070000.00, '2025-08-09 15:30:51', '2025-08-09 15:30:51'),
(181, 91, 53, NULL, 'Asus ROG Strix G16 G614JV', 'ASUS-ROG16-I7-16-1TB-4060', 1, 39990000.00, NULL, 39990000.00, '2025-12-19 23:53:20', '2025-12-19 23:53:20'),
(182, 92, 48, NULL, 'Acer Aspire 5 A515-58GM', 'ACER-ASP5-I5-16-512-2050', 1, 17990000.00, NULL, 17990000.00, '2025-09-26 23:25:17', '2025-09-26 23:25:17'),
(183, 92, 60, NULL, 'Acer Nitro 5 AN515-58', 'ACER-NIT5-I7-16-512-4060', 1, 28990000.00, NULL, 28990000.00, '2025-09-26 23:25:17', '2025-09-26 23:25:17'),
(184, 93, 42, NULL, 'Dell Vostro 3520', 'DELL-VOS15-I7-16-512', 3, 19990000.00, NULL, 59970000.00, '2025-11-22 03:36:39', '2025-11-22 03:36:39'),
(185, 93, 43, NULL, 'Asus Vivobook 15 OLED A1505VA', 'ASUS-VIVO15-I5-16-512', 3, 16990000.00, NULL, 50970000.00, '2025-11-22 03:36:39', '2025-11-22 03:36:39'),
(186, 93, 64, NULL, 'Tai nghe Gaming HyperX Cloud II', 'ACC-QU7TXZ', 2, 1890000.00, NULL, 3780000.00, '2025-11-22 03:36:39', '2025-11-22 03:36:39'),
(187, 93, 79, NULL, 'Kingston NV2 500GB NVMe M.2 PCIe Gen 4.0', 'SSD-KIN-4364', 3, 990000.00, NULL, 2970000.00, '2025-11-22 03:36:39', '2025-11-22 03:36:39'),
(188, 94, 43, NULL, 'Asus Vivobook 15 OLED A1505VA', 'ASUS-VIVO15-I5-16-512', 3, 16990000.00, NULL, 50970000.00, '2025-10-22 10:09:59', '2025-10-22 10:09:59'),
(189, 95, 51, NULL, 'Dell XPS 13 9315', 'DELL-XPS13-I7-16-512', 3, 29990000.00, NULL, 89970000.00, '2025-12-01 16:02:18', '2025-12-01 16:02:18'),
(190, 95, 63, NULL, 'Bàn phím cơ Keychron K2', 'ACC-7HPCDU', 3, 1890700.00, NULL, 5672100.00, '2025-12-01 16:02:18', '2025-12-01 16:02:18'),
(191, 96, 66, NULL, 'Đế tản nhiệt laptop Cooling Pad', 'ACC-ASJ0L6', 3, 325000.00, NULL, 975000.00, '2025-08-12 11:28:33', '2025-08-12 11:28:33'),
(192, 96, 80, NULL, 'Crucial P3 Plus 1TB NVMe M.2 PCIe Gen 4.0', 'SSD-CRU-9963', 3, 2290000.00, NULL, 6870000.00, '2025-08-12 11:28:33', '2025-08-12 11:28:33'),
(193, 97, 43, NULL, 'Asus Vivobook 15 OLED A1505VA', 'ASUS-VIVO15-I5-16-512', 2, 16990000.00, NULL, 33980000.00, '2025-08-23 05:06:54', '2025-08-23 05:06:54'),
(194, 97, 54, NULL, 'Asus Zenbook 14 OLED UX3405MA', 'ASUS-ZEN14-U7-16-512', 2, 26990000.00, NULL, 53980000.00, '2025-08-23 05:06:54', '2025-08-23 05:06:54'),
(195, 97, 68, NULL, 'Webcam Full HD 1080p', 'ACC-YIJO2T', 1, 890000.00, NULL, 890000.00, '2025-08-23 05:06:54', '2025-08-23 05:06:54'),
(196, 97, 77, NULL, 'Samsung 980 PRO 1TB NVMe M.2 PCIe Gen 4.0', 'SSD-SAM-6792', 1, 2890000.00, NULL, 2890000.00, '2025-08-23 05:06:54', '2025-08-23 05:06:54'),
(197, 98, 63, NULL, 'Bàn phím cơ Keychron K2', 'ACC-7HPCDU', 2, 1890700.00, NULL, 3781400.00, '2025-07-22 07:52:21', '2025-07-22 07:52:21'),
(198, 99, 49, NULL, 'MSI GF63 Thin 11UC', 'MSI-GF63-I5-8-512-3050', 3, 19990000.00, NULL, 59970000.00, '2025-08-06 09:00:36', '2025-08-06 09:00:36'),
(199, 100, 60, NULL, 'Acer Nitro 5 AN515-58', 'ACER-NIT5-I7-16-512-4060', 3, 28990000.00, NULL, 86970000.00, '2025-12-11 21:19:17', '2025-12-11 21:19:17'),
(200, 101, 51, NULL, 'Dell XPS 13 9315', 'DELL-XPS13-I7-16-512', 1, 29990000.00, NULL, 29990000.00, '2025-07-18 18:05:03', '2025-07-18 18:05:03'),
(201, 101, 75, NULL, 'Crucial Ballistix 16GB (2x8GB) DDR4 3200MHz', 'RAM-CRU-5586', 3, 1590000.00, NULL, 4770000.00, '2025-07-18 18:05:03', '2025-07-18 18:05:03'),
(202, 102, 76, NULL, 'Kingston Fury Impact 32GB (2x16GB) DDR4 3200MHz SODIMM', 'RAM-KIN-7454', 3, 2690000.00, NULL, 8070000.00, '2025-09-24 17:38:49', '2025-09-24 17:38:49'),
(203, 102, 78, NULL, 'WD Black SN850X 2TB NVMe M.2 PCIe Gen 4.0', 'SSD-WES-8018', 2, 5490000.00, NULL, 10980000.00, '2025-09-24 17:38:49', '2025-09-24 17:38:49'),
(204, 103, 51, NULL, 'Dell XPS 13 9315', 'DELL-XPS13-I7-16-512', 3, 29990000.00, NULL, 89970000.00, '2025-12-16 23:33:02', '2025-12-16 23:33:02'),
(205, 103, 54, NULL, 'Asus Zenbook 14 OLED UX3405MA', 'ASUS-ZEN14-U7-16-512', 3, 26990000.00, NULL, 80970000.00, '2025-12-16 23:33:02', '2025-12-16 23:33:02'),
(206, 103, 64, NULL, 'Tai nghe Gaming HyperX Cloud II', 'ACC-QU7TXZ', 1, 1890000.00, NULL, 1890000.00, '2025-12-16 23:33:02', '2025-12-16 23:33:02'),
(207, 104, 55, NULL, 'Lenovo Legion 5 Pro 16IRX8', 'LEN-LEG5-I7-16-1TB-4060', 1, 35990000.00, NULL, 35990000.00, '2025-07-24 16:42:44', '2025-07-24 16:42:44'),
(208, 104, 69, NULL, 'Cáp USB-C to HDMI 4K', 'ACC-MG88T8', 3, 290000.00, NULL, 870000.00, '2025-07-24 16:42:44', '2025-07-24 16:42:44'),
(209, 105, 67, NULL, 'Hub USB-C 7 in 1', 'ACC-MKO8FO', 1, 592500.00, NULL, 592500.00, '2025-10-20 22:06:15', '2025-10-20 22:06:15'),
(210, 106, 48, NULL, 'Acer Aspire 5 A515-58GM', 'ACER-ASP5-I5-16-512-2050', 1, 17990000.00, NULL, 17990000.00, '2025-09-12 14:12:21', '2025-09-12 14:12:21'),
(211, 107, 54, NULL, 'Asus Zenbook 14 OLED UX3405MA', 'ASUS-ZEN14-U7-16-512', 3, 26990000.00, NULL, 80970000.00, '2025-08-15 20:52:18', '2025-08-15 20:52:18'),
(212, 107, 62, NULL, 'Chuột Gaming Logitech G502 HERO', 'ACC-VOQKEU', 3, 1290000.00, NULL, 3870000.00, '2025-08-15 20:52:18', '2025-08-15 20:52:18'),
(213, 107, 73, NULL, 'Kingston Fury Beast 32GB (2x16GB) DDR4 3600MHz RGB', 'RAM-KIN-6835', 2, 2990000.00, NULL, 5980000.00, '2025-08-15 20:52:18', '2025-08-15 20:52:18'),
(214, 107, 74, NULL, 'G.Skill Trident Z5 RGB 32GB (2x16GB) DDR5 6000MHz', 'RAM-GSK-1555', 2, 4990000.00, NULL, 9980000.00, '2025-08-15 20:52:18', '2025-08-15 20:52:18'),
(215, 108, 70, NULL, 'Sạc Laptop 65W USB-C', 'ACC-YU23UK', 3, 590000.00, NULL, 1770000.00, '2025-10-17 09:36:34', '2025-10-17 09:36:34'),
(216, 108, 72, NULL, 'Corsair Vengeance RGB Pro 16GB (2x8GB) DDR4 3200MHz', 'RAM-COR-9174', 2, 1690000.00, NULL, 3380000.00, '2025-10-17 09:36:34', '2025-10-17 09:36:34'),
(217, 109, 50, NULL, 'MSI Katana 15 B13VGK', 'MSI-KAT15-I7-16-1TB-4070', 1, 30792300.00, NULL, 30792300.00, '2025-12-05 03:22:48', '2025-12-05 03:22:48'),
(218, 109, 70, NULL, 'Sạc Laptop 65W USB-C', 'ACC-YU23UK', 3, 590000.00, NULL, 1770000.00, '2025-12-05 03:22:48', '2025-12-05 03:22:48'),
(219, 109, 71, NULL, 'Lót chuột Gaming XXL', 'ACC-T4JYPK', 1, 190000.00, NULL, 190000.00, '2025-12-05 03:22:48', '2025-12-05 03:22:48'),
(220, 109, 80, NULL, 'Crucial P3 Plus 1TB NVMe M.2 PCIe Gen 4.0', 'SSD-CRU-9963', 1, 2290000.00, NULL, 2290000.00, '2025-12-05 03:22:48', '2025-12-05 03:22:48'),
(221, 110, 58, NULL, 'HP Victus 16-r0127TX', 'HP-VIC16-I5-16-512-4050', 1, 24990000.00, NULL, 24990000.00, '2026-01-10 09:07:16', '2026-01-10 09:07:16'),
(222, 110, 63, NULL, 'Bàn phím cơ Keychron K2', 'ACC-7HPCDU', 3, 1890700.00, NULL, 5672100.00, '2026-01-10 09:07:16', '2026-01-10 09:07:16'),
(223, 111, 44, NULL, 'Asus TUF Gaming A15 FA507NU', 'ASUS-TUF15-R7-16-512-4050', 3, 24990000.00, NULL, 74970000.00, '2025-09-20 10:46:04', '2025-09-20 10:46:04'),
(224, 112, 64, NULL, 'Tai nghe Gaming HyperX Cloud II', 'ACC-QU7TXZ', 2, 1890000.00, NULL, 3780000.00, '2025-11-07 20:12:13', '2025-11-07 20:12:13'),
(225, 113, 55, NULL, 'Lenovo Legion 5 Pro 16IRX8', 'LEN-LEG5-I7-16-1TB-4060', 2, 35990000.00, NULL, 71980000.00, '2025-08-21 02:30:00', '2025-08-21 02:30:00'),
(226, 113, 59, NULL, 'Acer Swift 3 SF314-512', 'ACER-SWIFT3-I5-16-512', 3, 14392000.00, NULL, 43176000.00, '2025-08-21 02:30:00', '2025-08-21 02:30:00'),
(227, 113, 77, NULL, 'Samsung 980 PRO 1TB NVMe M.2 PCIe Gen 4.0', 'SSD-SAM-6792', 1, 2890000.00, NULL, 2890000.00, '2025-08-21 02:30:00', '2025-08-21 02:30:00'),
(228, 114, 43, NULL, 'Asus Vivobook 15 OLED A1505VA', 'ASUS-VIVO15-I5-16-512', 1, 16990000.00, NULL, 16990000.00, '2025-11-14 13:29:59', '2025-11-14 13:29:59'),
(229, 114, 78, NULL, 'WD Black SN850X 2TB NVMe M.2 PCIe Gen 4.0', 'SSD-WES-8018', 3, 5490000.00, NULL, 16470000.00, '2025-11-14 13:29:59', '2025-11-14 13:29:59'),
(230, 115, 41, NULL, 'Dell Inspiron 15 3520', 'DELL-INS15-I5-8-512', 1, 13990000.00, NULL, 13990000.00, '2025-09-17 01:10:13', '2025-09-17 01:10:13'),
(231, 115, 43, NULL, 'Asus Vivobook 15 OLED A1505VA', 'ASUS-VIVO15-I5-16-512', 1, 16990000.00, NULL, 16990000.00, '2025-09-17 01:10:13', '2025-09-17 01:10:13'),
(232, 115, 50, NULL, 'MSI Katana 15 B13VGK', 'MSI-KAT15-I7-16-1TB-4070', 3, 30792300.00, NULL, 92376900.00, '2025-09-17 01:10:13', '2025-09-17 01:10:13'),
(233, 115, 66, NULL, 'Đế tản nhiệt laptop Cooling Pad', 'ACC-ASJ0L6', 2, 325000.00, NULL, 650000.00, '2025-09-17 01:10:13', '2025-09-17 01:10:13'),
(234, 116, 41, NULL, 'Dell Inspiron 15 3520', 'DELL-INS15-I5-8-512', 3, 13990000.00, NULL, 41970000.00, '2025-07-31 22:08:34', '2025-07-31 22:08:34'),
(235, 116, 54, NULL, 'Asus Zenbook 14 OLED UX3405MA', 'ASUS-ZEN14-U7-16-512', 2, 26990000.00, NULL, 53980000.00, '2025-07-31 22:08:34', '2025-07-31 22:08:34'),
(236, 116, 55, NULL, 'Lenovo Legion 5 Pro 16IRX8', 'LEN-LEG5-I7-16-1TB-4060', 3, 35990000.00, NULL, 107970000.00, '2025-07-31 22:08:34', '2025-07-31 22:08:34'),
(237, 116, 57, NULL, 'HP Envy 13-ba1535TU', 'HP-ENVY13-I7-16-512', 2, 22990000.00, NULL, 45980000.00, '2025-07-31 22:08:34', '2025-07-31 22:08:34'),
(238, 117, 72, NULL, 'Corsair Vengeance RGB Pro 16GB (2x8GB) DDR4 3200MHz', 'RAM-COR-9174', 2, 1690000.00, NULL, 3380000.00, '2025-08-10 00:03:51', '2025-08-10 00:03:51'),
(239, 118, 51, NULL, 'Dell XPS 13 9315', 'DELL-XPS13-I7-16-512', 3, 29990000.00, NULL, 89970000.00, '2025-09-08 09:17:54', '2025-09-08 09:17:54'),
(240, 118, 74, NULL, 'G.Skill Trident Z5 RGB 32GB (2x16GB) DDR5 6000MHz', 'RAM-GSK-1555', 3, 4990000.00, NULL, 14970000.00, '2025-09-08 09:17:54', '2025-09-08 09:17:54'),
(241, 119, 69, NULL, 'Cáp USB-C to HDMI 4K', 'ACC-MG88T8', 2, 290000.00, NULL, 580000.00, '2026-01-11 01:42:00', '2026-01-11 01:42:00'),
(242, 119, 70, NULL, 'Sạc Laptop 65W USB-C', 'ACC-YU23UK', 1, 590000.00, NULL, 590000.00, '2026-01-11 01:42:00', '2026-01-11 01:42:00'),
(243, 119, 78, NULL, 'WD Black SN850X 2TB NVMe M.2 PCIe Gen 4.0', 'SSD-WES-8018', 3, 5490000.00, NULL, 16470000.00, '2026-01-11 01:42:00', '2026-01-11 01:42:00'),
(244, 120, 51, NULL, 'Dell XPS 13 9315', 'DELL-XPS13-I7-16-512', 1, 29990000.00, NULL, 29990000.00, '2025-10-17 12:48:17', '2025-10-17 12:48:17'),
(245, 120, 63, NULL, 'Bàn phím cơ Keychron K2', 'ACC-7HPCDU', 2, 1890700.00, NULL, 3781400.00, '2025-10-17 12:48:17', '2025-10-17 12:48:17'),
(246, 120, 76, NULL, 'Kingston Fury Impact 32GB (2x16GB) DDR4 3200MHz SODIMM', 'RAM-KIN-7454', 2, 2690000.00, NULL, 5380000.00, '2025-10-17 12:48:17', '2025-10-17 12:48:17'),
(247, 121, 42, NULL, 'Dell Vostro 3520', 'DELL-VOS15-I7-16-512', 2, 19990000.00, NULL, 39980000.00, '2025-08-12 04:56:37', '2025-08-12 04:56:37'),
(248, 122, 48, NULL, 'Acer Aspire 5 A515-58GM', 'ACER-ASP5-I5-16-512-2050', 2, 17990000.00, NULL, 35980000.00, '2025-12-06 22:01:18', '2025-12-06 22:01:18'),
(249, 122, 69, NULL, 'Cáp USB-C to HDMI 4K', 'ACC-MG88T8', 2, 290000.00, NULL, 580000.00, '2025-12-06 22:01:18', '2025-12-06 22:01:18'),
(250, 122, 70, NULL, 'Sạc Laptop 65W USB-C', 'ACC-YU23UK', 3, 590000.00, NULL, 1770000.00, '2025-12-06 22:01:18', '2025-12-06 22:01:18'),
(251, 123, 45, NULL, 'Lenovo IdeaPad Slim 3 15IAH8', 'LEN-SLIM3-I5-8-512', 1, 12990000.00, NULL, 12990000.00, '2025-08-13 09:33:41', '2025-08-13 09:33:41'),
(252, 124, 43, NULL, 'Asus Vivobook 15 OLED A1505VA', 'ASUS-VIVO15-I5-16-512', 3, 16990000.00, NULL, 50970000.00, '2025-09-11 20:40:35', '2025-09-11 20:40:35'),
(253, 124, 64, NULL, 'Tai nghe Gaming HyperX Cloud II', 'ACC-QU7TXZ', 1, 1890000.00, NULL, 1890000.00, '2025-09-11 20:40:35', '2025-09-11 20:40:35'),
(254, 124, 70, NULL, 'Sạc Laptop 65W USB-C', 'ACC-YU23UK', 2, 590000.00, NULL, 1180000.00, '2025-09-11 20:40:35', '2025-09-11 20:40:35'),
(255, 125, 44, NULL, 'Asus TUF Gaming A15 FA507NU', 'ASUS-TUF15-R7-16-512-4050', 2, 24990000.00, NULL, 49980000.00, '2025-09-12 06:33:14', '2025-09-12 06:33:14'),
(256, 125, 55, NULL, 'Lenovo Legion 5 Pro 16IRX8', 'LEN-LEG5-I7-16-1TB-4060', 2, 35990000.00, NULL, 71980000.00, '2025-09-12 06:33:14', '2025-09-12 06:33:14'),
(257, 125, 56, NULL, 'Lenovo Yoga Slim 7 14IMH9', 'LEN-YOGA7-U7-16-1TB', 1, 27990000.00, NULL, 27990000.00, '2025-09-12 06:33:14', '2025-09-12 06:33:14'),
(258, 125, 70, NULL, 'Sạc Laptop 65W USB-C', 'ACC-YU23UK', 3, 590000.00, NULL, 1770000.00, '2025-09-12 06:33:14', '2025-09-12 06:33:14'),
(259, 126, 41, NULL, 'Dell Inspiron 15 3520', 'DELL-INS15-I5-8-512', 1, 13990000.00, NULL, 13990000.00, '2025-09-19 02:40:18', '2025-09-19 02:40:18'),
(260, 126, 50, NULL, 'MSI Katana 15 B13VGK', 'MSI-KAT15-I7-16-1TB-4070', 3, 30792300.00, NULL, 92376900.00, '2025-09-19 02:40:18', '2025-09-19 02:40:18'),
(261, 126, 64, NULL, 'Tai nghe Gaming HyperX Cloud II', 'ACC-QU7TXZ', 3, 1890000.00, NULL, 5670000.00, '2025-09-19 02:40:18', '2025-09-19 02:40:18'),
(262, 126, 79, NULL, 'Kingston NV2 500GB NVMe M.2 PCIe Gen 4.0', 'SSD-KIN-4364', 3, 990000.00, NULL, 2970000.00, '2025-09-19 02:40:18', '2025-09-19 02:40:18'),
(263, 127, 45, NULL, 'Lenovo IdeaPad Slim 3 15IAH8', 'LEN-SLIM3-I5-8-512', 1, 12990000.00, NULL, 12990000.00, '2025-10-06 03:18:07', '2025-10-06 03:18:07'),
(264, 127, 62, NULL, 'Chuột Gaming Logitech G502 HERO', 'ACC-VOQKEU', 2, 1290000.00, NULL, 2580000.00, '2025-10-06 03:18:07', '2025-10-06 03:18:07'),
(265, 127, 66, NULL, 'Đế tản nhiệt laptop Cooling Pad', 'ACC-ASJ0L6', 1, 325000.00, NULL, 325000.00, '2025-10-06 03:18:07', '2025-10-06 03:18:07'),
(266, 127, 75, NULL, 'Crucial Ballistix 16GB (2x8GB) DDR4 3200MHz', 'RAM-CRU-5586', 3, 1590000.00, NULL, 4770000.00, '2025-10-06 03:18:07', '2025-10-06 03:18:07'),
(267, 128, 67, NULL, 'Hub USB-C 7 in 1', 'ACC-MKO8FO', 2, 592500.00, NULL, 1185000.00, '2025-09-19 18:18:39', '2025-09-19 18:18:39'),
(268, 128, 70, NULL, 'Sạc Laptop 65W USB-C', 'ACC-YU23UK', 2, 590000.00, NULL, 1180000.00, '2025-09-19 18:18:39', '2025-09-19 18:18:39'),
(269, 128, 74, NULL, 'G.Skill Trident Z5 RGB 32GB (2x16GB) DDR5 6000MHz', 'RAM-GSK-1555', 3, 4990000.00, NULL, 14970000.00, '2025-09-19 18:18:39', '2025-09-19 18:18:39'),
(270, 128, 80, NULL, 'Crucial P3 Plus 1TB NVMe M.2 PCIe Gen 4.0', 'SSD-CRU-9963', 3, 2290000.00, NULL, 6870000.00, '2025-09-19 18:18:39', '2025-09-19 18:18:39'),
(271, 129, 48, NULL, 'Acer Aspire 5 A515-58GM', 'ACER-ASP5-I5-16-512-2050', 2, 17990000.00, NULL, 35980000.00, '2025-08-26 22:06:29', '2025-08-26 22:06:29'),
(272, 129, 66, NULL, 'Đế tản nhiệt laptop Cooling Pad', 'ACC-ASJ0L6', 1, 325000.00, NULL, 325000.00, '2025-08-26 22:06:29', '2025-08-26 22:06:29'),
(273, 130, 68, NULL, 'Webcam Full HD 1080p', 'ACC-YIJO2T', 2, 890000.00, NULL, 1780000.00, '2025-10-27 03:37:29', '2025-10-27 03:37:29'),
(274, 131, 57, NULL, 'HP Envy 13-ba1535TU', 'HP-ENVY13-I7-16-512', 1, 22990000.00, NULL, 22990000.00, '2025-09-24 13:42:45', '2025-09-24 13:42:45'),
(275, 131, 69, NULL, 'Cáp USB-C to HDMI 4K', 'ACC-MG88T8', 1, 290000.00, NULL, 290000.00, '2025-09-24 13:42:45', '2025-09-24 13:42:45'),
(276, 131, 72, NULL, 'Corsair Vengeance RGB Pro 16GB (2x8GB) DDR4 3200MHz', 'RAM-COR-9174', 1, 1690000.00, NULL, 1690000.00, '2025-09-24 13:42:45', '2025-09-24 13:42:45'),
(277, 132, 65, NULL, 'Balo Laptop 15.6 inch', 'ACC-3DVCQX', 1, 450000.00, NULL, 450000.00, '2025-12-24 10:13:55', '2025-12-24 10:13:55'),
(278, 133, 53, NULL, 'Asus ROG Strix G16 G614JV', 'ASUS-ROG16-I7-16-1TB-4060', 2, 39990000.00, NULL, 79980000.00, '2025-09-11 12:33:11', '2025-09-11 12:33:11'),
(279, 133, 66, NULL, 'Đế tản nhiệt laptop Cooling Pad', 'ACC-ASJ0L6', 2, 325000.00, NULL, 650000.00, '2025-09-11 12:33:11', '2025-09-11 12:33:11'),
(280, 133, 73, NULL, 'Kingston Fury Beast 32GB (2x16GB) DDR4 3600MHz RGB', 'RAM-KIN-6835', 3, 2990000.00, NULL, 8970000.00, '2025-09-11 12:33:11', '2025-09-11 12:33:11'),
(281, 133, 76, NULL, 'Kingston Fury Impact 32GB (2x16GB) DDR4 3200MHz SODIMM', 'RAM-KIN-7454', 2, 2690000.00, NULL, 5380000.00, '2025-09-11 12:33:11', '2025-09-11 12:33:11'),
(282, 134, 56, NULL, 'Lenovo Yoga Slim 7 14IMH9', 'LEN-YOGA7-U7-16-1TB', 1, 27990000.00, NULL, 27990000.00, '2025-08-30 09:49:13', '2025-08-30 09:49:13'),
(283, 135, 64, NULL, 'Tai nghe Gaming HyperX Cloud II', 'ACC-QU7TXZ', 2, 1890000.00, NULL, 3780000.00, '2025-12-13 17:38:41', '2025-12-13 17:38:41'),
(284, 135, 67, NULL, 'Hub USB-C 7 in 1', 'ACC-MKO8FO', 3, 592500.00, NULL, 1777500.00, '2025-12-13 17:38:41', '2025-12-13 17:38:41'),
(285, 135, 73, NULL, 'Kingston Fury Beast 32GB (2x16GB) DDR4 3600MHz RGB', 'RAM-KIN-6835', 3, 2990000.00, NULL, 8970000.00, '2025-12-13 17:38:41', '2025-12-13 17:38:41'),
(286, 135, 77, NULL, 'Samsung 980 PRO 1TB NVMe M.2 PCIe Gen 4.0', 'SSD-SAM-6792', 1, 2890000.00, NULL, 2890000.00, '2025-12-13 17:38:41', '2025-12-13 17:38:41'),
(287, 136, 49, NULL, 'MSI GF63 Thin 11UC', 'MSI-GF63-I5-8-512-3050', 3, 19990000.00, NULL, 59970000.00, '2025-10-22 15:28:50', '2025-10-22 15:28:50'),
(288, 136, 59, NULL, 'Acer Swift 3 SF314-512', 'ACER-SWIFT3-I5-16-512', 3, 14392000.00, NULL, 43176000.00, '2025-10-22 15:28:50', '2025-10-22 15:28:50'),
(289, 136, 71, NULL, 'Lót chuột Gaming XXL', 'ACC-T4JYPK', 2, 190000.00, NULL, 380000.00, '2025-10-22 15:28:50', '2025-10-22 15:28:50'),
(290, 137, 48, NULL, 'Acer Aspire 5 A515-58GM', 'ACER-ASP5-I5-16-512-2050', 2, 17990000.00, NULL, 35980000.00, '2025-08-06 05:44:21', '2025-08-06 05:44:21'),
(291, 137, 54, NULL, 'Asus Zenbook 14 OLED UX3405MA', 'ASUS-ZEN14-U7-16-512', 3, 26990000.00, NULL, 80970000.00, '2025-08-06 05:44:21', '2025-08-06 05:44:21'),
(292, 137, 60, NULL, 'Acer Nitro 5 AN515-58', 'ACER-NIT5-I7-16-512-4060', 3, 28990000.00, NULL, 86970000.00, '2025-08-06 05:44:21', '2025-08-06 05:44:21'),
(293, 137, 72, NULL, 'Corsair Vengeance RGB Pro 16GB (2x8GB) DDR4 3200MHz', 'RAM-COR-9174', 2, 1690000.00, NULL, 3380000.00, '2025-08-06 05:44:21', '2025-08-06 05:44:21'),
(294, 138, 45, NULL, 'Lenovo IdeaPad Slim 3 15IAH8', 'LEN-SLIM3-I5-8-512', 2, 12990000.00, NULL, 25980000.00, '2025-07-21 05:23:20', '2025-07-21 05:23:20'),
(295, 138, 50, NULL, 'MSI Katana 15 B13VGK', 'MSI-KAT15-I7-16-1TB-4070', 1, 30792300.00, NULL, 30792300.00, '2025-07-21 05:23:20', '2025-07-21 05:23:20'),
(296, 138, 76, NULL, 'Kingston Fury Impact 32GB (2x16GB) DDR4 3200MHz SODIMM', 'RAM-KIN-7454', 3, 2690000.00, NULL, 8070000.00, '2025-07-21 05:23:20', '2025-07-21 05:23:20'),
(297, 139, 41, NULL, 'Dell Inspiron 15 3520', 'DELL-INS15-I5-8-512', 2, 13990000.00, NULL, 27980000.00, '2025-12-11 08:55:08', '2025-12-11 08:55:08'),
(298, 139, 48, NULL, 'Acer Aspire 5 A515-58GM', 'ACER-ASP5-I5-16-512-2050', 2, 17990000.00, NULL, 35980000.00, '2025-12-11 08:55:08', '2025-12-11 08:55:08'),
(299, 139, 66, NULL, 'Đế tản nhiệt laptop Cooling Pad', 'ACC-ASJ0L6', 3, 325000.00, NULL, 975000.00, '2025-12-11 08:55:08', '2025-12-11 08:55:08'),
(300, 139, 75, NULL, 'Crucial Ballistix 16GB (2x8GB) DDR4 3200MHz', 'RAM-CRU-5586', 1, 1590000.00, NULL, 1590000.00, '2025-12-11 08:55:08', '2025-12-11 08:55:08'),
(301, 140, 47, NULL, 'HP Pavilion 15-eg2081TU', 'HP-PAV15-I5-8-512', 3, 13592000.00, NULL, 40776000.00, '2025-10-07 12:23:30', '2025-10-07 12:23:30'),
(302, 141, 46, NULL, 'Lenovo ThinkPad E14 Gen 5', 'LEN-E14-I7-16-512', 3, 21990000.00, NULL, 65970000.00, '2025-08-15 19:34:38', '2025-08-15 19:34:38'),
(303, 141, 50, NULL, 'MSI Katana 15 B13VGK', 'MSI-KAT15-I7-16-1TB-4070', 2, 30792300.00, NULL, 61584600.00, '2025-08-15 19:34:38', '2025-08-15 19:34:38'),
(304, 142, 72, NULL, 'Corsair Vengeance RGB Pro 16GB (2x8GB) DDR4 3200MHz', 'RAM-COR-9174', 2, 1690000.00, NULL, 3380000.00, '2025-08-04 22:58:38', '2025-08-04 22:58:38'),
(305, 143, 41, NULL, 'Dell Inspiron 15 3520', 'DELL-INS15-I5-8-512', 2, 13990000.00, NULL, 27980000.00, '2025-12-27 12:50:49', '2025-12-27 12:50:49'),
(306, 143, 69, NULL, 'Cáp USB-C to HDMI 4K', 'ACC-MG88T8', 2, 290000.00, NULL, 580000.00, '2025-12-27 12:50:49', '2025-12-27 12:50:49'),
(307, 143, 71, NULL, 'Lót chuột Gaming XXL', 'ACC-T4JYPK', 3, 190000.00, NULL, 570000.00, '2025-12-27 12:50:49', '2025-12-27 12:50:49'),
(308, 144, 45, NULL, 'Lenovo IdeaPad Slim 3 15IAH8', 'LEN-SLIM3-I5-8-512', 3, 12990000.00, NULL, 38970000.00, '2025-08-14 10:25:11', '2025-08-14 10:25:11'),
(309, 145, 61, NULL, 'MSI Prestige 14 Evo A13M', 'MSI-PRE14-I7-16-1TB', 2, 25990000.00, NULL, 51980000.00, '2025-09-30 00:31:59', '2025-09-30 00:31:59'),
(310, 145, 62, NULL, 'Chuột Gaming Logitech G502 HERO', 'ACC-VOQKEU', 1, 1290000.00, NULL, 1290000.00, '2025-09-30 00:31:59', '2025-09-30 00:31:59'),
(311, 146, 62, NULL, 'Chuột Gaming Logitech G502 HERO', 'ACC-VOQKEU', 3, 1290000.00, NULL, 3870000.00, '2025-09-01 23:23:19', '2025-09-01 23:23:19'),
(312, 146, 73, NULL, 'Kingston Fury Beast 32GB (2x16GB) DDR4 3600MHz RGB', 'RAM-KIN-6835', 2, 2990000.00, NULL, 5980000.00, '2025-09-01 23:23:19', '2025-09-01 23:23:19'),
(313, 147, 41, NULL, 'Dell Inspiron 15 3520', 'DELL-INS15-I5-8-512', 2, 13990000.00, NULL, 27980000.00, '2025-08-14 05:43:34', '2025-08-14 05:43:34'),
(314, 147, 70, NULL, 'Sạc Laptop 65W USB-C', 'ACC-YU23UK', 3, 590000.00, NULL, 1770000.00, '2025-08-14 05:43:34', '2025-08-14 05:43:34'),
(315, 148, 58, NULL, 'HP Victus 16-r0127TX', 'HP-VIC16-I5-16-512-4050', 1, 24990000.00, NULL, 24990000.00, '2025-11-16 14:00:20', '2025-11-16 14:00:20'),
(316, 148, 61, NULL, 'MSI Prestige 14 Evo A13M', 'MSI-PRE14-I7-16-1TB', 1, 25990000.00, NULL, 25990000.00, '2025-11-16 14:00:20', '2025-11-16 14:00:20'),
(317, 148, 64, NULL, 'Tai nghe Gaming HyperX Cloud II', 'ACC-QU7TXZ', 1, 1890000.00, NULL, 1890000.00, '2025-11-16 14:00:20', '2025-11-16 14:00:20'),
(318, 149, 50, NULL, 'MSI Katana 15 B13VGK', 'MSI-KAT15-I7-16-1TB-4070', 1, 30792300.00, NULL, 30792300.00, '2026-01-10 03:33:37', '2026-01-10 03:33:37'),
(319, 149, 74, NULL, 'G.Skill Trident Z5 RGB 32GB (2x16GB) DDR5 6000MHz', 'RAM-GSK-1555', 3, 4990000.00, NULL, 14970000.00, '2026-01-10 03:33:37', '2026-01-10 03:33:37'),
(320, 150, 56, NULL, 'Lenovo Yoga Slim 7 14IMH9', 'LEN-YOGA7-U7-16-1TB', 3, 27990000.00, NULL, 83970000.00, '2025-11-26 21:31:30', '2025-11-26 21:31:30'),
(321, 150, 62, NULL, 'Chuột Gaming Logitech G502 HERO', 'ACC-VOQKEU', 1, 1290000.00, NULL, 1290000.00, '2025-11-26 21:31:30', '2025-11-26 21:31:30'),
(322, 150, 79, NULL, 'Kingston NV2 500GB NVMe M.2 PCIe Gen 4.0', 'SSD-KIN-4364', 1, 990000.00, NULL, 990000.00, '2025-11-26 21:31:30', '2025-11-26 21:31:30'),
(323, 151, 42, NULL, 'Dell Vostro 3520', 'DELL-VOS15-I7-16-512', 3, 19990000.00, NULL, 59970000.00, '2025-11-29 15:40:15', '2025-11-29 15:40:15'),
(324, 151, 71, NULL, 'Lót chuột Gaming XXL', 'ACC-T4JYPK', 3, 190000.00, NULL, 570000.00, '2025-11-29 15:40:15', '2025-11-29 15:40:15'),
(325, 151, 73, NULL, 'Kingston Fury Beast 32GB (2x16GB) DDR4 3600MHz RGB', 'RAM-KIN-6835', 3, 2990000.00, NULL, 8970000.00, '2025-11-29 15:40:15', '2025-11-29 15:40:15'),
(326, 152, 41, NULL, 'Dell Inspiron 15 3520', 'DELL-INS15-I5-8-512', 2, 13990000.00, NULL, 27980000.00, '2025-08-05 18:47:15', '2025-08-05 18:47:15'),
(327, 152, 56, NULL, 'Lenovo Yoga Slim 7 14IMH9', 'LEN-YOGA7-U7-16-1TB', 3, 27990000.00, NULL, 83970000.00, '2025-08-05 18:47:15', '2025-08-05 18:47:15'),
(328, 152, 67, NULL, 'Hub USB-C 7 in 1', 'ACC-MKO8FO', 2, 592500.00, NULL, 1185000.00, '2025-08-05 18:47:15', '2025-08-05 18:47:15'),
(329, 153, 56, NULL, 'Lenovo Yoga Slim 7 14IMH9', 'LEN-YOGA7-U7-16-1TB', 3, 27990000.00, NULL, 83970000.00, '2025-09-02 23:55:17', '2025-09-02 23:55:17'),
(330, 153, 59, NULL, 'Acer Swift 3 SF314-512', 'ACER-SWIFT3-I5-16-512', 2, 14392000.00, NULL, 28784000.00, '2025-09-02 23:55:17', '2025-09-02 23:55:17'),
(331, 153, 60, NULL, 'Acer Nitro 5 AN515-58', 'ACER-NIT5-I7-16-512-4060', 2, 28990000.00, NULL, 57980000.00, '2025-09-02 23:55:17', '2025-09-02 23:55:17'),
(332, 153, 72, NULL, 'Corsair Vengeance RGB Pro 16GB (2x8GB) DDR4 3200MHz', 'RAM-COR-9174', 1, 1690000.00, NULL, 1690000.00, '2025-09-02 23:55:17', '2025-09-02 23:55:17'),
(333, 154, 60, NULL, 'Acer Nitro 5 AN515-58', 'ACER-NIT5-I7-16-512-4060', 3, 28990000.00, NULL, 86970000.00, '2025-12-21 04:18:56', '2025-12-21 04:18:56'),
(334, 155, 57, NULL, 'HP Envy 13-ba1535TU', 'HP-ENVY13-I7-16-512', 1, 22990000.00, NULL, 22990000.00, '2025-09-10 12:58:12', '2025-09-10 12:58:12'),
(335, 155, 61, NULL, 'MSI Prestige 14 Evo A13M', 'MSI-PRE14-I7-16-1TB', 2, 25990000.00, NULL, 51980000.00, '2025-09-10 12:58:12', '2025-09-10 12:58:12'),
(336, 155, 74, NULL, 'G.Skill Trident Z5 RGB 32GB (2x16GB) DDR5 6000MHz', 'RAM-GSK-1555', 3, 4990000.00, NULL, 14970000.00, '2025-09-10 12:58:12', '2025-09-10 12:58:12'),
(337, 155, 75, NULL, 'Crucial Ballistix 16GB (2x8GB) DDR4 3200MHz', 'RAM-CRU-5586', 1, 1590000.00, NULL, 1590000.00, '2025-09-10 12:58:12', '2025-09-10 12:58:12'),
(338, 156, 46, NULL, 'Lenovo ThinkPad E14 Gen 5', 'LEN-E14-I7-16-512', 1, 21990000.00, NULL, 21990000.00, '2025-07-28 22:24:57', '2025-07-28 22:24:57'),
(339, 156, 63, NULL, 'Bàn phím cơ Keychron K2', 'ACC-7HPCDU', 1, 1890700.00, NULL, 1890700.00, '2025-07-28 22:24:57', '2025-07-28 22:24:57'),
(340, 156, 68, NULL, 'Webcam Full HD 1080p', 'ACC-YIJO2T', 3, 890000.00, NULL, 2670000.00, '2025-07-28 22:24:57', '2025-07-28 22:24:57'),
(341, 157, 42, NULL, 'Dell Vostro 3520', 'DELL-VOS15-I7-16-512', 2, 19990000.00, NULL, 39980000.00, '2025-10-10 16:59:33', '2025-10-10 16:59:33');
INSERT INTO `order_items` (`id`, `order_id`, `product_id`, `flash_sale_id`, `product_name`, `product_sku`, `quantity`, `price`, `flash_price`, `subtotal`, `created_at`, `updated_at`) VALUES
(342, 157, 68, NULL, 'Webcam Full HD 1080p', 'ACC-YIJO2T', 1, 890000.00, NULL, 890000.00, '2025-10-10 16:59:33', '2025-10-10 16:59:33'),
(343, 157, 79, NULL, 'Kingston NV2 500GB NVMe M.2 PCIe Gen 4.0', 'SSD-KIN-4364', 1, 990000.00, NULL, 990000.00, '2025-10-10 16:59:33', '2025-10-10 16:59:33'),
(344, 158, 44, NULL, 'Asus TUF Gaming A15 FA507NU', 'ASUS-TUF15-R7-16-512-4050', 2, 24990000.00, NULL, 49980000.00, '2025-10-14 14:30:28', '2025-10-14 14:30:28'),
(345, 159, 44, NULL, 'Asus TUF Gaming A15 FA507NU', 'ASUS-TUF15-R7-16-512-4050', 2, 24990000.00, NULL, 49980000.00, '2025-11-29 19:22:42', '2025-11-29 19:22:42'),
(346, 159, 62, NULL, 'Chuột Gaming Logitech G502 HERO', 'ACC-VOQKEU', 3, 1290000.00, NULL, 3870000.00, '2025-11-29 19:22:42', '2025-11-29 19:22:42'),
(347, 159, 73, NULL, 'Kingston Fury Beast 32GB (2x16GB) DDR4 3600MHz RGB', 'RAM-KIN-6835', 1, 2990000.00, NULL, 2990000.00, '2025-11-29 19:22:42', '2025-11-29 19:22:42'),
(348, 160, 53, NULL, 'Asus ROG Strix G16 G614JV', 'ASUS-ROG16-I7-16-1TB-4060', 2, 39990000.00, NULL, 79980000.00, '2025-12-15 18:45:47', '2025-12-15 18:45:47'),
(349, 160, 62, NULL, 'Chuột Gaming Logitech G502 HERO', 'ACC-VOQKEU', 2, 1290000.00, NULL, 2580000.00, '2025-12-15 18:45:47', '2025-12-15 18:45:47'),
(350, 160, 63, NULL, 'Bàn phím cơ Keychron K2', 'ACC-7HPCDU', 3, 1890700.00, NULL, 5672100.00, '2025-12-15 18:45:47', '2025-12-15 18:45:47'),
(351, 160, 69, NULL, 'Cáp USB-C to HDMI 4K', 'ACC-MG88T8', 3, 290000.00, NULL, 870000.00, '2025-12-15 18:45:47', '2025-12-15 18:45:47'),
(352, 161, 48, NULL, 'Acer Aspire 5 A515-58GM', 'ACER-ASP5-I5-16-512-2050', 1, 17990000.00, NULL, 17990000.00, '2025-10-07 17:45:28', '2025-10-07 17:45:28'),
(353, 161, 58, NULL, 'HP Victus 16-r0127TX', 'HP-VIC16-I5-16-512-4050', 1, 24990000.00, NULL, 24990000.00, '2025-10-07 17:45:28', '2025-10-07 17:45:28'),
(354, 161, 70, NULL, 'Sạc Laptop 65W USB-C', 'ACC-YU23UK', 3, 590000.00, NULL, 1770000.00, '2025-10-07 17:45:28', '2025-10-07 17:45:28'),
(355, 162, 51, NULL, 'Dell XPS 13 9315', 'DELL-XPS13-I7-16-512', 2, 29990000.00, NULL, 59980000.00, '2025-11-08 10:39:42', '2025-11-08 10:39:42'),
(356, 162, 56, NULL, 'Lenovo Yoga Slim 7 14IMH9', 'LEN-YOGA7-U7-16-1TB', 2, 27990000.00, NULL, 55980000.00, '2025-11-08 10:39:42', '2025-11-08 10:39:42'),
(357, 162, 64, NULL, 'Tai nghe Gaming HyperX Cloud II', 'ACC-QU7TXZ', 2, 1890000.00, NULL, 3780000.00, '2025-11-08 10:39:42', '2025-11-08 10:39:42'),
(358, 163, 42, NULL, 'Dell Vostro 3520', 'DELL-VOS15-I7-16-512', 1, 19990000.00, NULL, 19990000.00, '2025-09-10 10:09:39', '2025-09-10 10:09:39'),
(359, 163, 43, NULL, 'Asus Vivobook 15 OLED A1505VA', 'ASUS-VIVO15-I5-16-512', 1, 16990000.00, NULL, 16990000.00, '2025-09-10 10:09:39', '2025-09-10 10:09:39'),
(360, 163, 68, NULL, 'Webcam Full HD 1080p', 'ACC-YIJO2T', 2, 890000.00, NULL, 1780000.00, '2025-09-10 10:09:39', '2025-09-10 10:09:39'),
(361, 164, 44, NULL, 'Asus TUF Gaming A15 FA507NU', 'ASUS-TUF15-R7-16-512-4050', 1, 24990000.00, NULL, 24990000.00, '2025-08-16 12:19:08', '2025-08-16 12:19:08'),
(362, 164, 49, NULL, 'MSI GF63 Thin 11UC', 'MSI-GF63-I5-8-512-3050', 3, 19990000.00, NULL, 59970000.00, '2025-08-16 12:19:08', '2025-08-16 12:19:08'),
(363, 164, 64, NULL, 'Tai nghe Gaming HyperX Cloud II', 'ACC-QU7TXZ', 2, 1890000.00, NULL, 3780000.00, '2025-08-16 12:19:08', '2025-08-16 12:19:08'),
(364, 164, 80, NULL, 'Crucial P3 Plus 1TB NVMe M.2 PCIe Gen 4.0', 'SSD-CRU-9963', 1, 2290000.00, NULL, 2290000.00, '2025-08-16 12:19:08', '2025-08-16 12:19:08'),
(365, 165, 51, NULL, 'Dell XPS 13 9315', 'DELL-XPS13-I7-16-512', 2, 29990000.00, NULL, 59980000.00, '2025-11-16 16:52:18', '2025-11-16 16:52:18'),
(366, 165, 74, NULL, 'G.Skill Trident Z5 RGB 32GB (2x16GB) DDR5 6000MHz', 'RAM-GSK-1555', 3, 4990000.00, NULL, 14970000.00, '2025-11-16 16:52:18', '2025-11-16 16:52:18'),
(367, 166, 71, NULL, 'Lót chuột Gaming XXL', 'ACC-T4JYPK', 3, 190000.00, NULL, 570000.00, '2025-11-28 06:24:21', '2025-11-28 06:24:21'),
(368, 167, 41, NULL, 'Dell Inspiron 15 3520', 'DELL-INS15-I5-8-512', 2, 13990000.00, NULL, 27980000.00, '2025-08-13 21:12:03', '2025-08-13 21:12:03'),
(369, 167, 62, NULL, 'Chuột Gaming Logitech G502 HERO', 'ACC-VOQKEU', 1, 1290000.00, NULL, 1290000.00, '2025-08-13 21:12:03', '2025-08-13 21:12:03'),
(370, 167, 73, NULL, 'Kingston Fury Beast 32GB (2x16GB) DDR4 3600MHz RGB', 'RAM-KIN-6835', 2, 2990000.00, NULL, 5980000.00, '2025-08-13 21:12:03', '2025-08-13 21:12:03'),
(371, 167, 76, NULL, 'Kingston Fury Impact 32GB (2x16GB) DDR4 3200MHz SODIMM', 'RAM-KIN-7454', 2, 2690000.00, NULL, 5380000.00, '2025-08-13 21:12:03', '2025-08-13 21:12:03'),
(372, 168, 48, NULL, 'Acer Aspire 5 A515-58GM', 'ACER-ASP5-I5-16-512-2050', 2, 17990000.00, NULL, 35980000.00, '2025-07-21 13:27:56', '2025-07-21 13:27:56'),
(373, 168, 56, NULL, 'Lenovo Yoga Slim 7 14IMH9', 'LEN-YOGA7-U7-16-1TB', 2, 27990000.00, NULL, 55980000.00, '2025-07-21 13:27:56', '2025-07-21 13:27:56'),
(374, 168, 63, NULL, 'Bàn phím cơ Keychron K2', 'ACC-7HPCDU', 2, 1890700.00, NULL, 3781400.00, '2025-07-21 13:27:56', '2025-07-21 13:27:56'),
(375, 168, 68, NULL, 'Webcam Full HD 1080p', 'ACC-YIJO2T', 3, 890000.00, NULL, 2670000.00, '2025-07-21 13:27:56', '2025-07-21 13:27:56'),
(376, 169, 51, NULL, 'Dell XPS 13 9315', 'DELL-XPS13-I7-16-512', 2, 29990000.00, NULL, 59980000.00, '2025-10-09 06:16:54', '2025-10-09 06:16:54'),
(377, 170, 64, NULL, 'Tai nghe Gaming HyperX Cloud II', 'ACC-QU7TXZ', 1, 1890000.00, NULL, 1890000.00, '2026-01-01 11:32:20', '2026-01-01 11:32:20'),
(378, 170, 72, NULL, 'Corsair Vengeance RGB Pro 16GB (2x8GB) DDR4 3200MHz', 'RAM-COR-9174', 2, 1690000.00, NULL, 3380000.00, '2026-01-01 11:32:20', '2026-01-01 11:32:20'),
(379, 170, 78, NULL, 'WD Black SN850X 2TB NVMe M.2 PCIe Gen 4.0', 'SSD-WES-8018', 2, 5490000.00, NULL, 10980000.00, '2026-01-01 11:32:20', '2026-01-01 11:32:20'),
(380, 171, 59, NULL, 'Acer Swift 3 SF314-512', 'ACER-SWIFT3-I5-16-512', 2, 14392000.00, NULL, 28784000.00, '2025-09-28 16:05:00', '2025-09-28 16:05:00'),
(381, 171, 74, NULL, 'G.Skill Trident Z5 RGB 32GB (2x16GB) DDR5 6000MHz', 'RAM-GSK-1555', 1, 4990000.00, NULL, 4990000.00, '2025-09-28 16:05:00', '2025-09-28 16:05:00'),
(382, 171, 81, NULL, 'Seagate FireCuda 530 2TB NVMe M.2 PCIe Gen 4.0', 'SSD-SEA-1297', 1, 5990000.00, NULL, 5990000.00, '2025-09-28 16:05:00', '2025-09-28 16:05:00'),
(383, 172, 50, NULL, 'MSI Katana 15 B13VGK', 'MSI-KAT15-I7-16-1TB-4070', 3, 30792300.00, NULL, 92376900.00, '2025-10-03 13:57:15', '2025-10-03 13:57:15'),
(384, 172, 53, NULL, 'Asus ROG Strix G16 G614JV', 'ASUS-ROG16-I7-16-1TB-4060', 3, 39990000.00, NULL, 119970000.00, '2025-10-03 13:57:15', '2025-10-03 13:57:15'),
(385, 172, 64, NULL, 'Tai nghe Gaming HyperX Cloud II', 'ACC-QU7TXZ', 3, 1890000.00, NULL, 5670000.00, '2025-10-03 13:57:15', '2025-10-03 13:57:15'),
(386, 173, 56, NULL, 'Lenovo Yoga Slim 7 14IMH9', 'LEN-YOGA7-U7-16-1TB', 1, 27990000.00, NULL, 27990000.00, '2025-10-08 22:09:30', '2025-10-08 22:09:30'),
(387, 173, 59, NULL, 'Acer Swift 3 SF314-512', 'ACER-SWIFT3-I5-16-512', 2, 14392000.00, NULL, 28784000.00, '2025-10-08 22:09:30', '2025-10-08 22:09:30'),
(388, 173, 67, NULL, 'Hub USB-C 7 in 1', 'ACC-MKO8FO', 1, 592500.00, NULL, 592500.00, '2025-10-08 22:09:30', '2025-10-08 22:09:30'),
(389, 173, 78, NULL, 'WD Black SN850X 2TB NVMe M.2 PCIe Gen 4.0', 'SSD-WES-8018', 3, 5490000.00, NULL, 16470000.00, '2025-10-08 22:09:30', '2025-10-08 22:09:30'),
(390, 174, 51, NULL, 'Dell XPS 13 9315', 'DELL-XPS13-I7-16-512', 2, 29990000.00, NULL, 59980000.00, '2025-08-09 14:37:21', '2025-08-09 14:37:21'),
(391, 174, 57, NULL, 'HP Envy 13-ba1535TU', 'HP-ENVY13-I7-16-512', 3, 22990000.00, NULL, 68970000.00, '2025-08-09 14:37:21', '2025-08-09 14:37:21'),
(392, 174, 63, NULL, 'Bàn phím cơ Keychron K2', 'ACC-7HPCDU', 2, 1890700.00, NULL, 3781400.00, '2025-08-09 14:37:21', '2025-08-09 14:37:21'),
(393, 174, 72, NULL, 'Corsair Vengeance RGB Pro 16GB (2x8GB) DDR4 3200MHz', 'RAM-COR-9174', 2, 1690000.00, NULL, 3380000.00, '2025-08-09 14:37:21', '2025-08-09 14:37:21'),
(394, 175, 79, NULL, 'Kingston NV2 500GB NVMe M.2 PCIe Gen 4.0', 'SSD-KIN-4364', 1, 990000.00, NULL, 990000.00, '2025-11-15 06:59:20', '2025-11-15 06:59:20'),
(395, 176, 76, NULL, 'Kingston Fury Impact 32GB (2x16GB) DDR4 3200MHz SODIMM', 'RAM-KIN-7454', 2, 2690000.00, NULL, 5380000.00, '2025-12-27 07:26:16', '2025-12-27 07:26:16'),
(396, 177, 45, NULL, 'Lenovo IdeaPad Slim 3 15IAH8', 'LEN-SLIM3-I5-8-512', 2, 12990000.00, NULL, 25980000.00, '2025-08-20 19:21:54', '2025-08-20 19:21:54'),
(397, 177, 48, NULL, 'Acer Aspire 5 A515-58GM', 'ACER-ASP5-I5-16-512-2050', 3, 17990000.00, NULL, 53970000.00, '2025-08-20 19:21:54', '2025-08-20 19:21:54'),
(398, 177, 72, NULL, 'Corsair Vengeance RGB Pro 16GB (2x8GB) DDR4 3200MHz', 'RAM-COR-9174', 3, 1690000.00, NULL, 5070000.00, '2025-08-20 19:21:54', '2025-08-20 19:21:54'),
(399, 178, 66, NULL, 'Đế tản nhiệt laptop Cooling Pad', 'ACC-ASJ0L6', 1, 325000.00, NULL, 325000.00, '2025-11-17 01:40:34', '2025-11-17 01:40:34'),
(400, 178, 72, NULL, 'Corsair Vengeance RGB Pro 16GB (2x8GB) DDR4 3200MHz', 'RAM-COR-9174', 3, 1690000.00, NULL, 5070000.00, '2025-11-17 01:40:34', '2025-11-17 01:40:34'),
(401, 179, 71, NULL, 'Lót chuột Gaming XXL', 'ACC-T4JYPK', 1, 190000.00, NULL, 190000.00, '2025-09-20 22:27:17', '2025-09-20 22:27:17'),
(402, 180, 65, NULL, 'Balo Laptop 15.6 inch', 'ACC-3DVCQX', 3, 450000.00, NULL, 1350000.00, '2026-01-17 18:51:40', '2026-01-17 18:51:40'),
(403, 180, 72, NULL, 'Corsair Vengeance RGB Pro 16GB (2x8GB) DDR4 3200MHz', 'RAM-COR-9174', 2, 1690000.00, NULL, 3380000.00, '2026-01-17 18:51:40', '2026-01-17 18:51:40'),
(404, 180, 75, NULL, 'Crucial Ballistix 16GB (2x8GB) DDR4 3200MHz', 'RAM-CRU-5586', 1, 1590000.00, NULL, 1590000.00, '2026-01-17 18:51:40', '2026-01-17 18:51:40'),
(405, 180, 81, NULL, 'Seagate FireCuda 530 2TB NVMe M.2 PCIe Gen 4.0', 'SSD-SEA-1297', 1, 5990000.00, NULL, 5990000.00, '2026-01-17 18:51:40', '2026-01-17 18:51:40'),
(406, 181, 47, NULL, 'HP Pavilion 15-eg2081TU', 'HP-PAV15-I5-8-512', 1, 13592000.00, NULL, 13592000.00, '2025-11-04 13:57:31', '2025-11-04 13:57:31'),
(407, 181, 49, NULL, 'MSI GF63 Thin 11UC', 'MSI-GF63-I5-8-512-3050', 2, 19990000.00, NULL, 39980000.00, '2025-11-04 13:57:31', '2025-11-04 13:57:31'),
(408, 181, 80, NULL, 'Crucial P3 Plus 1TB NVMe M.2 PCIe Gen 4.0', 'SSD-CRU-9963', 3, 2290000.00, NULL, 6870000.00, '2025-11-04 13:57:31', '2025-11-04 13:57:31'),
(409, 182, 44, NULL, 'Asus TUF Gaming A15 FA507NU', 'ASUS-TUF15-R7-16-512-4050', 3, 24990000.00, NULL, 74970000.00, '2025-12-23 01:54:38', '2025-12-23 01:54:38'),
(410, 182, 47, NULL, 'HP Pavilion 15-eg2081TU', 'HP-PAV15-I5-8-512', 3, 13592000.00, NULL, 40776000.00, '2025-12-23 01:54:38', '2025-12-23 01:54:38'),
(411, 183, 45, NULL, 'Lenovo IdeaPad Slim 3 15IAH8', 'LEN-SLIM3-I5-8-512', 1, 12990000.00, NULL, 12990000.00, '2025-10-26 04:01:24', '2025-10-26 04:01:24'),
(412, 183, 54, NULL, 'Asus Zenbook 14 OLED UX3405MA', 'ASUS-ZEN14-U7-16-512', 1, 26990000.00, NULL, 26990000.00, '2025-10-26 04:01:24', '2025-10-26 04:01:24'),
(413, 183, 61, NULL, 'MSI Prestige 14 Evo A13M', 'MSI-PRE14-I7-16-1TB', 1, 25990000.00, NULL, 25990000.00, '2025-10-26 04:01:24', '2025-10-26 04:01:24'),
(414, 183, 74, NULL, 'G.Skill Trident Z5 RGB 32GB (2x16GB) DDR5 6000MHz', 'RAM-GSK-1555', 3, 4990000.00, NULL, 14970000.00, '2025-10-26 04:01:24', '2025-10-26 04:01:24'),
(415, 184, 41, NULL, 'Dell Inspiron 15 3520', 'DELL-INS15-I5-8-512', 2, 13990000.00, NULL, 27980000.00, '2026-01-02 02:45:10', '2026-01-02 02:45:10'),
(416, 185, 51, NULL, 'Dell XPS 13 9315', 'DELL-XPS13-I7-16-512', 1, 29990000.00, NULL, 29990000.00, '2025-09-26 01:42:38', '2025-09-26 01:42:38'),
(417, 185, 61, NULL, 'MSI Prestige 14 Evo A13M', 'MSI-PRE14-I7-16-1TB', 3, 25990000.00, NULL, 77970000.00, '2025-09-26 01:42:38', '2025-09-26 01:42:38'),
(418, 185, 81, NULL, 'Seagate FireCuda 530 2TB NVMe M.2 PCIe Gen 4.0', 'SSD-SEA-1297', 1, 5990000.00, NULL, 5990000.00, '2025-09-26 01:42:38', '2025-09-26 01:42:38'),
(419, 186, 41, NULL, 'Dell Inspiron 15 3520', 'DELL-INS15-I5-8-512', 2, 13990000.00, NULL, 27980000.00, '2025-09-22 05:30:41', '2025-09-22 05:30:41'),
(420, 186, 56, NULL, 'Lenovo Yoga Slim 7 14IMH9', 'LEN-YOGA7-U7-16-1TB', 3, 27990000.00, NULL, 83970000.00, '2025-09-22 05:30:41', '2025-09-22 05:30:41'),
(421, 186, 59, NULL, 'Acer Swift 3 SF314-512', 'ACER-SWIFT3-I5-16-512', 2, 14392000.00, NULL, 28784000.00, '2025-09-22 05:30:41', '2025-09-22 05:30:41'),
(422, 186, 76, NULL, 'Kingston Fury Impact 32GB (2x16GB) DDR4 3200MHz SODIMM', 'RAM-KIN-7454', 3, 2690000.00, NULL, 8070000.00, '2025-09-22 05:30:41', '2025-09-22 05:30:41'),
(423, 187, 69, NULL, 'Cáp USB-C to HDMI 4K', 'ACC-MG88T8', 2, 290000.00, NULL, 580000.00, '2025-08-26 02:20:35', '2025-08-26 02:20:35'),
(424, 188, 57, NULL, 'HP Envy 13-ba1535TU', 'HP-ENVY13-I7-16-512', 2, 22990000.00, NULL, 45980000.00, '2025-08-03 10:23:45', '2025-08-03 10:23:45'),
(425, 188, 61, NULL, 'MSI Prestige 14 Evo A13M', 'MSI-PRE14-I7-16-1TB', 3, 25990000.00, NULL, 77970000.00, '2025-08-03 10:23:45', '2025-08-03 10:23:45'),
(426, 188, 63, NULL, 'Bàn phím cơ Keychron K2', 'ACC-7HPCDU', 3, 1890700.00, NULL, 5672100.00, '2025-08-03 10:23:45', '2025-08-03 10:23:45'),
(427, 188, 78, NULL, 'WD Black SN850X 2TB NVMe M.2 PCIe Gen 4.0', 'SSD-WES-8018', 1, 5490000.00, NULL, 5490000.00, '2025-08-03 10:23:45', '2025-08-03 10:23:45'),
(428, 189, 76, NULL, 'Kingston Fury Impact 32GB (2x16GB) DDR4 3200MHz SODIMM', 'RAM-KIN-7454', 1, 2690000.00, NULL, 2690000.00, '2025-10-25 12:31:39', '2025-10-25 12:31:39'),
(429, 190, 44, NULL, 'Asus TUF Gaming A15 FA507NU', 'ASUS-TUF15-R7-16-512-4050', 1, 24990000.00, NULL, 24990000.00, '2025-07-20 14:28:36', '2025-07-20 14:28:36'),
(430, 190, 65, NULL, 'Balo Laptop 15.6 inch', 'ACC-3DVCQX', 2, 450000.00, NULL, 900000.00, '2025-07-20 14:28:36', '2025-07-20 14:28:36'),
(431, 190, 78, NULL, 'WD Black SN850X 2TB NVMe M.2 PCIe Gen 4.0', 'SSD-WES-8018', 1, 5490000.00, NULL, 5490000.00, '2025-07-20 14:28:36', '2025-07-20 14:28:36'),
(432, 190, 80, NULL, 'Crucial P3 Plus 1TB NVMe M.2 PCIe Gen 4.0', 'SSD-CRU-9963', 3, 2290000.00, NULL, 6870000.00, '2025-07-20 14:28:36', '2025-07-20 14:28:36'),
(433, 191, 45, NULL, 'Lenovo IdeaPad Slim 3 15IAH8', 'LEN-SLIM3-I5-8-512', 3, 12990000.00, NULL, 38970000.00, '2025-11-07 18:53:43', '2025-11-07 18:53:43'),
(434, 191, 49, NULL, 'MSI GF63 Thin 11UC', 'MSI-GF63-I5-8-512-3050', 2, 19990000.00, NULL, 39980000.00, '2025-11-07 18:53:43', '2025-11-07 18:53:43'),
(435, 191, 65, NULL, 'Balo Laptop 15.6 inch', 'ACC-3DVCQX', 1, 450000.00, NULL, 450000.00, '2025-11-07 18:53:43', '2025-11-07 18:53:43'),
(436, 191, 79, NULL, 'Kingston NV2 500GB NVMe M.2 PCIe Gen 4.0', 'SSD-KIN-4364', 1, 990000.00, NULL, 990000.00, '2025-11-07 18:53:43', '2025-11-07 18:53:43'),
(437, 192, 59, NULL, 'Acer Swift 3 SF314-512', 'ACER-SWIFT3-I5-16-512', 1, 14392000.00, NULL, 14392000.00, '2025-12-24 00:23:12', '2025-12-24 00:23:12'),
(438, 192, 80, NULL, 'Crucial P3 Plus 1TB NVMe M.2 PCIe Gen 4.0', 'SSD-CRU-9963', 1, 2290000.00, NULL, 2290000.00, '2025-12-24 00:23:12', '2025-12-24 00:23:12'),
(439, 193, 41, NULL, 'Dell Inspiron 15 3520', 'DELL-INS15-I5-8-512', 3, 13990000.00, NULL, 41970000.00, '2026-01-15 01:12:10', '2026-01-15 01:12:10'),
(440, 193, 73, NULL, 'Kingston Fury Beast 32GB (2x16GB) DDR4 3600MHz RGB', 'RAM-KIN-6835', 2, 2990000.00, NULL, 5980000.00, '2026-01-15 01:12:10', '2026-01-15 01:12:10'),
(441, 194, 44, NULL, 'Asus TUF Gaming A15 FA507NU', 'ASUS-TUF15-R7-16-512-4050', 2, 24990000.00, NULL, 49980000.00, '2025-09-25 11:21:44', '2025-09-25 11:21:44'),
(442, 194, 47, NULL, 'HP Pavilion 15-eg2081TU', 'HP-PAV15-I5-8-512', 3, 13592000.00, NULL, 40776000.00, '2025-09-25 11:21:44', '2025-09-25 11:21:44'),
(443, 195, 61, NULL, 'MSI Prestige 14 Evo A13M', 'MSI-PRE14-I7-16-1TB', 1, 25990000.00, NULL, 25990000.00, '2025-11-13 22:04:26', '2025-11-13 22:04:26'),
(444, 196, 59, NULL, 'Acer Swift 3 SF314-512', 'ACER-SWIFT3-I5-16-512', 1, 14392000.00, NULL, 14392000.00, '2025-12-21 01:28:14', '2025-12-21 01:28:14'),
(445, 197, 47, NULL, 'HP Pavilion 15-eg2081TU', 'HP-PAV15-I5-8-512', 3, 13592000.00, NULL, 40776000.00, '2025-11-29 21:08:44', '2025-11-29 21:08:44'),
(446, 197, 55, NULL, 'Lenovo Legion 5 Pro 16IRX8', 'LEN-LEG5-I7-16-1TB-4060', 3, 35990000.00, NULL, 107970000.00, '2025-11-29 21:08:44', '2025-11-29 21:08:44'),
(447, 197, 60, NULL, 'Acer Nitro 5 AN515-58', 'ACER-NIT5-I7-16-512-4060', 1, 28990000.00, NULL, 28990000.00, '2025-11-29 21:08:44', '2025-11-29 21:08:44'),
(448, 198, 68, NULL, 'Webcam Full HD 1080p', 'ACC-YIJO2T', 3, 890000.00, NULL, 2670000.00, '2025-12-25 23:33:36', '2025-12-25 23:33:36'),
(449, 198, 79, NULL, 'Kingston NV2 500GB NVMe M.2 PCIe Gen 4.0', 'SSD-KIN-4364', 1, 990000.00, NULL, 990000.00, '2025-12-25 23:33:36', '2025-12-25 23:33:36'),
(450, 199, 70, NULL, 'Sạc Laptop 65W USB-C', 'ACC-YU23UK', 2, 590000.00, NULL, 1180000.00, '2025-09-26 12:44:15', '2025-09-26 12:44:15'),
(451, 200, 44, NULL, 'Asus TUF Gaming A15 FA507NU', 'ASUS-TUF15-R7-16-512-4050', 1, 24990000.00, NULL, 24990000.00, '2025-12-04 13:08:26', '2025-12-04 13:08:26'),
(452, 200, 70, NULL, 'Sạc Laptop 65W USB-C', 'ACC-YU23UK', 1, 590000.00, NULL, 590000.00, '2025-12-04 13:08:26', '2025-12-04 13:08:26'),
(453, 200, 76, NULL, 'Kingston Fury Impact 32GB (2x16GB) DDR4 3200MHz SODIMM', 'RAM-KIN-7454', 3, 2690000.00, NULL, 8070000.00, '2025-12-04 13:08:26', '2025-12-04 13:08:26'),
(454, 201, 55, NULL, 'Lenovo Legion 5 Pro 16IRX8', 'LEN-LEG5-I7-16-1TB-4060', 1, 35990000.00, NULL, 35990000.00, '2025-11-27 04:43:04', '2025-11-27 04:43:04'),
(455, 201, 63, NULL, 'Bàn phím cơ Keychron K2', 'ACC-7HPCDU', 2, 1890700.00, NULL, 3781400.00, '2025-11-27 04:43:04', '2025-11-27 04:43:04'),
(456, 201, 77, NULL, 'Samsung 980 PRO 1TB NVMe M.2 PCIe Gen 4.0', 'SSD-SAM-6792', 1, 2890000.00, NULL, 2890000.00, '2025-11-27 04:43:04', '2025-11-27 04:43:04'),
(457, 202, 47, NULL, 'HP Pavilion 15-eg2081TU', 'HP-PAV15-I5-8-512', 1, 13592000.00, NULL, 13592000.00, '2025-09-26 12:49:13', '2025-09-26 12:49:13'),
(458, 202, 49, NULL, 'MSI GF63 Thin 11UC', 'MSI-GF63-I5-8-512-3050', 1, 19990000.00, NULL, 19990000.00, '2025-09-26 12:49:13', '2025-09-26 12:49:13'),
(459, 203, 47, NULL, 'HP Pavilion 15-eg2081TU', 'HP-PAV15-I5-8-512', 1, 13592000.00, NULL, 13592000.00, '2025-09-26 18:13:33', '2025-09-26 18:13:33'),
(460, 203, 68, NULL, 'Webcam Full HD 1080p', 'ACC-YIJO2T', 3, 890000.00, NULL, 2670000.00, '2025-09-26 18:13:33', '2025-09-26 18:13:33'),
(461, 203, 71, NULL, 'Lót chuột Gaming XXL', 'ACC-T4JYPK', 1, 190000.00, NULL, 190000.00, '2025-09-26 18:13:33', '2025-09-26 18:13:33'),
(462, 203, 79, NULL, 'Kingston NV2 500GB NVMe M.2 PCIe Gen 4.0', 'SSD-KIN-4364', 2, 990000.00, NULL, 1980000.00, '2025-09-26 18:13:33', '2025-09-26 18:13:33'),
(463, 204, 51, NULL, 'Dell XPS 13 9315', 'DELL-XPS13-I7-16-512', 3, 29990000.00, NULL, 89970000.00, '2025-08-14 03:25:07', '2025-08-14 03:25:07'),
(464, 205, 57, NULL, 'HP Envy 13-ba1535TU', 'HP-ENVY13-I7-16-512', 2, 22990000.00, NULL, 45980000.00, '2026-01-15 23:43:17', '2026-01-15 23:43:17'),
(465, 205, 69, NULL, 'Cáp USB-C to HDMI 4K', 'ACC-MG88T8', 3, 290000.00, NULL, 870000.00, '2026-01-15 23:43:17', '2026-01-15 23:43:17'),
(466, 206, 44, NULL, 'Asus TUF Gaming A15 FA507NU', 'ASUS-TUF15-R7-16-512-4050', 1, 24990000.00, NULL, 24990000.00, '2025-12-08 03:20:03', '2025-12-08 03:20:03'),
(467, 206, 59, NULL, 'Acer Swift 3 SF314-512', 'ACER-SWIFT3-I5-16-512', 3, 14392000.00, NULL, 43176000.00, '2025-12-08 03:20:03', '2025-12-08 03:20:03'),
(468, 207, 63, NULL, 'Bàn phím cơ Keychron K2', 'ACC-7HPCDU', 1, 1890700.00, NULL, 1890700.00, '2025-08-03 16:20:40', '2025-08-03 16:20:40'),
(469, 207, 75, NULL, 'Crucial Ballistix 16GB (2x8GB) DDR4 3200MHz', 'RAM-CRU-5586', 1, 1590000.00, NULL, 1590000.00, '2025-08-03 16:20:40', '2025-08-03 16:20:40'),
(470, 208, 80, NULL, 'Crucial P3 Plus 1TB NVMe M.2 PCIe Gen 4.0', 'SSD-CRU-9963', 3, 2290000.00, NULL, 6870000.00, '2025-08-07 10:00:22', '2025-08-07 10:00:22'),
(471, 209, 65, NULL, 'Balo Laptop 15.6 inch', 'ACC-3DVCQX', 2, 450000.00, NULL, 900000.00, '2025-08-05 23:35:39', '2025-08-05 23:35:39'),
(472, 209, 75, NULL, 'Crucial Ballistix 16GB (2x8GB) DDR4 3200MHz', 'RAM-CRU-5586', 3, 1590000.00, NULL, 4770000.00, '2025-08-05 23:35:39', '2025-08-05 23:35:39'),
(473, 210, 50, NULL, 'MSI Katana 15 B13VGK', 'MSI-KAT15-I7-16-1TB-4070', 3, 30792300.00, NULL, 92376900.00, '2025-12-16 05:04:59', '2025-12-16 05:04:59'),
(474, 210, 68, NULL, 'Webcam Full HD 1080p', 'ACC-YIJO2T', 2, 890000.00, NULL, 1780000.00, '2025-12-16 05:04:59', '2025-12-16 05:04:59'),
(475, 211, 46, NULL, 'Lenovo ThinkPad E14 Gen 5', 'LEN-E14-I7-16-512', 2, 21990000.00, NULL, 43980000.00, '2025-11-05 03:33:23', '2025-11-05 03:33:23'),
(476, 212, 55, NULL, 'Lenovo Legion 5 Pro 16IRX8', 'LEN-LEG5-I7-16-1TB-4060', 2, 35990000.00, NULL, 71980000.00, '2025-10-29 08:30:58', '2025-10-29 08:30:58'),
(477, 212, 57, NULL, 'HP Envy 13-ba1535TU', 'HP-ENVY13-I7-16-512', 1, 22990000.00, NULL, 22990000.00, '2025-10-29 08:30:58', '2025-10-29 08:30:58'),
(478, 212, 81, NULL, 'Seagate FireCuda 530 2TB NVMe M.2 PCIe Gen 4.0', 'SSD-SEA-1297', 2, 5990000.00, NULL, 11980000.00, '2025-10-29 08:30:58', '2025-10-29 08:30:58'),
(479, 213, 41, NULL, 'Dell Inspiron 15 3520', 'DELL-INS15-I5-8-512', 3, 13990000.00, NULL, 41970000.00, '2025-09-12 00:06:03', '2025-09-12 00:06:03'),
(480, 213, 56, NULL, 'Lenovo Yoga Slim 7 14IMH9', 'LEN-YOGA7-U7-16-1TB', 1, 27990000.00, NULL, 27990000.00, '2025-09-12 00:06:03', '2025-09-12 00:06:03'),
(481, 213, 76, NULL, 'Kingston Fury Impact 32GB (2x16GB) DDR4 3200MHz SODIMM', 'RAM-KIN-7454', 1, 2690000.00, NULL, 2690000.00, '2025-09-12 00:06:03', '2025-09-12 00:06:03'),
(482, 214, 42, NULL, 'Dell Vostro 3520', 'DELL-VOS15-I7-16-512', 3, 19990000.00, NULL, 59970000.00, '2025-09-03 05:37:14', '2025-09-03 05:37:14'),
(483, 214, 44, NULL, 'Asus TUF Gaming A15 FA507NU', 'ASUS-TUF15-R7-16-512-4050', 1, 24990000.00, NULL, 24990000.00, '2025-09-03 05:37:14', '2025-09-03 05:37:14'),
(484, 214, 72, NULL, 'Corsair Vengeance RGB Pro 16GB (2x8GB) DDR4 3200MHz', 'RAM-COR-9174', 1, 1690000.00, NULL, 1690000.00, '2025-09-03 05:37:14', '2025-09-03 05:37:14'),
(485, 214, 81, NULL, 'Seagate FireCuda 530 2TB NVMe M.2 PCIe Gen 4.0', 'SSD-SEA-1297', 1, 5990000.00, NULL, 5990000.00, '2025-09-03 05:37:14', '2025-09-03 05:37:14'),
(486, 215, 53, NULL, 'Asus ROG Strix G16 G614JV', 'ASUS-ROG16-I7-16-1TB-4060', 3, 39990000.00, NULL, 119970000.00, '2025-08-27 03:43:58', '2025-08-27 03:43:58'),
(487, 215, 55, NULL, 'Lenovo Legion 5 Pro 16IRX8', 'LEN-LEG5-I7-16-1TB-4060', 2, 35990000.00, NULL, 71980000.00, '2025-08-27 03:43:58', '2025-08-27 03:43:58'),
(488, 215, 74, NULL, 'G.Skill Trident Z5 RGB 32GB (2x16GB) DDR5 6000MHz', 'RAM-GSK-1555', 1, 4990000.00, NULL, 4990000.00, '2025-08-27 03:43:58', '2025-08-27 03:43:58'),
(489, 215, 78, NULL, 'WD Black SN850X 2TB NVMe M.2 PCIe Gen 4.0', 'SSD-WES-8018', 1, 5490000.00, NULL, 5490000.00, '2025-08-27 03:43:58', '2025-08-27 03:43:58'),
(490, 216, 48, NULL, 'Acer Aspire 5 A515-58GM', 'ACER-ASP5-I5-16-512-2050', 3, 17990000.00, NULL, 53970000.00, '2025-09-11 00:05:31', '2025-09-11 00:05:31'),
(491, 216, 61, NULL, 'MSI Prestige 14 Evo A13M', 'MSI-PRE14-I7-16-1TB', 1, 25990000.00, NULL, 25990000.00, '2025-09-11 00:05:31', '2025-09-11 00:05:31'),
(492, 217, 47, NULL, 'HP Pavilion 15-eg2081TU', 'HP-PAV15-I5-8-512', 1, 13592000.00, NULL, 13592000.00, '2025-12-05 22:05:56', '2025-12-05 22:05:56'),
(493, 217, 49, NULL, 'MSI GF63 Thin 11UC', 'MSI-GF63-I5-8-512-3050', 1, 19990000.00, NULL, 19990000.00, '2025-12-05 22:05:56', '2025-12-05 22:05:56'),
(494, 217, 80, NULL, 'Crucial P3 Plus 1TB NVMe M.2 PCIe Gen 4.0', 'SSD-CRU-9963', 3, 2290000.00, NULL, 6870000.00, '2025-12-05 22:05:56', '2025-12-05 22:05:56'),
(495, 218, 49, NULL, 'MSI GF63 Thin 11UC', 'MSI-GF63-I5-8-512-3050', 2, 19990000.00, NULL, 39980000.00, '2025-09-20 20:13:16', '2025-09-20 20:13:16'),
(496, 218, 78, NULL, 'WD Black SN850X 2TB NVMe M.2 PCIe Gen 4.0', 'SSD-WES-8018', 1, 5490000.00, NULL, 5490000.00, '2025-09-20 20:13:16', '2025-09-20 20:13:16'),
(497, 219, 59, NULL, 'Acer Swift 3 SF314-512', 'ACER-SWIFT3-I5-16-512', 2, 14392000.00, NULL, 28784000.00, '2025-12-20 16:25:58', '2025-12-20 16:25:58'),
(498, 219, 64, NULL, 'Tai nghe Gaming HyperX Cloud II', 'ACC-QU7TXZ', 1, 1890000.00, NULL, 1890000.00, '2025-12-20 16:25:58', '2025-12-20 16:25:58'),
(499, 219, 77, NULL, 'Samsung 980 PRO 1TB NVMe M.2 PCIe Gen 4.0', 'SSD-SAM-6792', 2, 2890000.00, NULL, 5780000.00, '2025-12-20 16:25:58', '2025-12-20 16:25:58'),
(500, 220, 41, NULL, 'Dell Inspiron 15 3520', 'DELL-INS15-I5-8-512', 2, 13990000.00, NULL, 27980000.00, '2025-12-08 19:15:38', '2025-12-08 19:15:38'),
(501, 220, 55, NULL, 'Lenovo Legion 5 Pro 16IRX8', 'LEN-LEG5-I7-16-1TB-4060', 3, 35990000.00, NULL, 107970000.00, '2025-12-08 19:15:38', '2025-12-08 19:15:38'),
(502, 220, 69, NULL, 'Cáp USB-C to HDMI 4K', 'ACC-MG88T8', 2, 290000.00, NULL, 580000.00, '2025-12-08 19:15:38', '2025-12-08 19:15:38'),
(503, 220, 74, NULL, 'G.Skill Trident Z5 RGB 32GB (2x16GB) DDR5 6000MHz', 'RAM-GSK-1555', 2, 4990000.00, NULL, 9980000.00, '2025-12-08 19:15:38', '2025-12-08 19:15:38'),
(504, 221, 58, NULL, 'HP Victus 16-r0127TX', 'HP-VIC16-I5-16-512-4050', 2, 24990000.00, NULL, 49980000.00, '2025-09-19 06:46:31', '2025-09-19 06:46:31'),
(505, 221, 59, NULL, 'Acer Swift 3 SF314-512', 'ACER-SWIFT3-I5-16-512', 2, 14392000.00, NULL, 28784000.00, '2025-09-19 06:46:31', '2025-09-19 06:46:31'),
(506, 222, 42, NULL, 'Dell Vostro 3520', 'DELL-VOS15-I7-16-512', 2, 19990000.00, NULL, 39980000.00, '2025-10-22 23:04:04', '2025-10-22 23:04:04'),
(507, 222, 50, NULL, 'MSI Katana 15 B13VGK', 'MSI-KAT15-I7-16-1TB-4070', 3, 30792300.00, NULL, 92376900.00, '2025-10-22 23:04:04', '2025-10-22 23:04:04'),
(508, 222, 80, NULL, 'Crucial P3 Plus 1TB NVMe M.2 PCIe Gen 4.0', 'SSD-CRU-9963', 2, 2290000.00, NULL, 4580000.00, '2025-10-22 23:04:04', '2025-10-22 23:04:04'),
(509, 223, 49, NULL, 'MSI GF63 Thin 11UC', 'MSI-GF63-I5-8-512-3050', 3, 19990000.00, NULL, 59970000.00, '2025-11-03 06:06:39', '2025-11-03 06:06:39'),
(510, 223, 50, NULL, 'MSI Katana 15 B13VGK', 'MSI-KAT15-I7-16-1TB-4070', 1, 30792300.00, NULL, 30792300.00, '2025-11-03 06:06:39', '2025-11-03 06:06:39'),
(511, 223, 71, NULL, 'Lót chuột Gaming XXL', 'ACC-T4JYPK', 1, 190000.00, NULL, 190000.00, '2025-11-03 06:06:39', '2025-11-03 06:06:39'),
(512, 223, 75, NULL, 'Crucial Ballistix 16GB (2x8GB) DDR4 3200MHz', 'RAM-CRU-5586', 1, 1590000.00, NULL, 1590000.00, '2025-11-03 06:06:39', '2025-11-03 06:06:39'),
(513, 224, 54, NULL, 'Asus Zenbook 14 OLED UX3405MA', 'ASUS-ZEN14-U7-16-512', 1, 26990000.00, NULL, 26990000.00, '2025-09-30 09:22:04', '2025-09-30 09:22:04'),
(514, 224, 55, NULL, 'Lenovo Legion 5 Pro 16IRX8', 'LEN-LEG5-I7-16-1TB-4060', 2, 35990000.00, NULL, 71980000.00, '2025-09-30 09:22:04', '2025-09-30 09:22:04'),
(515, 224, 62, NULL, 'Chuột Gaming Logitech G502 HERO', 'ACC-VOQKEU', 1, 1290000.00, NULL, 1290000.00, '2025-09-30 09:22:04', '2025-09-30 09:22:04'),
(516, 224, 76, NULL, 'Kingston Fury Impact 32GB (2x16GB) DDR4 3200MHz SODIMM', 'RAM-KIN-7454', 2, 2690000.00, NULL, 5380000.00, '2025-09-30 09:22:04', '2025-09-30 09:22:04'),
(517, 225, 61, NULL, 'MSI Prestige 14 Evo A13M', 'MSI-PRE14-I7-16-1TB', 2, 25990000.00, NULL, 51980000.00, '2025-11-02 04:48:47', '2025-11-02 04:48:47'),
(518, 225, 77, NULL, 'Samsung 980 PRO 1TB NVMe M.2 PCIe Gen 4.0', 'SSD-SAM-6792', 1, 2890000.00, NULL, 2890000.00, '2025-11-02 04:48:47', '2025-11-02 04:48:47'),
(519, 226, 41, NULL, 'Dell Inspiron 15 3520', 'DELL-INS15-I5-8-512', 3, 13990000.00, NULL, 41970000.00, '2025-12-15 01:14:03', '2025-12-15 01:14:03'),
(520, 226, 43, NULL, 'Asus Vivobook 15 OLED A1505VA', 'ASUS-VIVO15-I5-16-512', 3, 16990000.00, NULL, 50970000.00, '2025-12-15 01:14:03', '2025-12-15 01:14:03'),
(521, 226, 56, NULL, 'Lenovo Yoga Slim 7 14IMH9', 'LEN-YOGA7-U7-16-1TB', 3, 27990000.00, NULL, 83970000.00, '2025-12-15 01:14:03', '2025-12-15 01:14:03'),
(522, 227, 50, NULL, 'MSI Katana 15 B13VGK', 'MSI-KAT15-I7-16-1TB-4070', 3, 30792300.00, NULL, 92376900.00, '2025-10-20 17:39:04', '2025-10-20 17:39:04'),
(523, 227, 55, NULL, 'Lenovo Legion 5 Pro 16IRX8', 'LEN-LEG5-I7-16-1TB-4060', 2, 35990000.00, NULL, 71980000.00, '2025-10-20 17:39:04', '2025-10-20 17:39:04'),
(524, 227, 66, NULL, 'Đế tản nhiệt laptop Cooling Pad', 'ACC-ASJ0L6', 3, 325000.00, NULL, 975000.00, '2025-10-20 17:39:04', '2025-10-20 17:39:04'),
(525, 228, 45, NULL, 'Lenovo IdeaPad Slim 3 15IAH8', 'LEN-SLIM3-I5-8-512', 1, 12990000.00, NULL, 12990000.00, '2025-09-25 16:02:56', '2025-09-25 16:02:56'),
(526, 229, 56, NULL, 'Lenovo Yoga Slim 7 14IMH9', 'LEN-YOGA7-U7-16-1TB', 1, 27990000.00, NULL, 27990000.00, '2025-10-19 11:46:44', '2025-10-19 11:46:44'),
(527, 229, 59, NULL, 'Acer Swift 3 SF314-512', 'ACER-SWIFT3-I5-16-512', 1, 14392000.00, NULL, 14392000.00, '2025-10-19 11:46:44', '2025-10-19 11:46:44'),
(528, 230, 42, NULL, 'Dell Vostro 3520', 'DELL-VOS15-I7-16-512', 1, 19990000.00, NULL, 19990000.00, '2026-01-11 08:20:38', '2026-01-11 08:20:38'),
(529, 230, 55, NULL, 'Lenovo Legion 5 Pro 16IRX8', 'LEN-LEG5-I7-16-1TB-4060', 3, 35990000.00, NULL, 107970000.00, '2026-01-11 08:20:38', '2026-01-11 08:20:38'),
(530, 230, 65, NULL, 'Balo Laptop 15.6 inch', 'ACC-3DVCQX', 3, 450000.00, NULL, 1350000.00, '2026-01-11 08:20:38', '2026-01-11 08:20:38'),
(531, 230, 73, NULL, 'Kingston Fury Beast 32GB (2x16GB) DDR4 3600MHz RGB', 'RAM-KIN-6835', 1, 2990000.00, NULL, 2990000.00, '2026-01-11 08:20:38', '2026-01-11 08:20:38'),
(532, 231, 45, NULL, 'Lenovo IdeaPad Slim 3 15IAH8', 'LEN-SLIM3-I5-8-512', 1, 12990000.00, NULL, 12990000.00, '2025-10-30 14:01:05', '2025-10-30 14:01:05'),
(533, 231, 54, NULL, 'Asus Zenbook 14 OLED UX3405MA', 'ASUS-ZEN14-U7-16-512', 1, 26990000.00, NULL, 26990000.00, '2025-10-30 14:01:05', '2025-10-30 14:01:05'),
(534, 231, 69, NULL, 'Cáp USB-C to HDMI 4K', 'ACC-MG88T8', 3, 290000.00, NULL, 870000.00, '2025-10-30 14:01:05', '2025-10-30 14:01:05'),
(535, 232, 46, NULL, 'Lenovo ThinkPad E14 Gen 5', 'LEN-E14-I7-16-512', 2, 21990000.00, NULL, 43980000.00, '2025-11-09 19:02:53', '2025-11-09 19:02:53'),
(536, 233, 41, NULL, 'Dell Inspiron 15 3520', 'DELL-INS15-I5-8-512', 3, 13990000.00, NULL, 41970000.00, '2025-10-19 02:07:08', '2025-10-19 02:07:08'),
(537, 233, 46, NULL, 'Lenovo ThinkPad E14 Gen 5', 'LEN-E14-I7-16-512', 2, 21990000.00, NULL, 43980000.00, '2025-10-19 02:07:08', '2025-10-19 02:07:08'),
(538, 233, 73, NULL, 'Kingston Fury Beast 32GB (2x16GB) DDR4 3600MHz RGB', 'RAM-KIN-6835', 2, 2990000.00, NULL, 5980000.00, '2025-10-19 02:07:08', '2025-10-19 02:07:08'),
(539, 234, 75, NULL, 'Crucial Ballistix 16GB (2x8GB) DDR4 3200MHz', 'RAM-CRU-5586', 2, 1590000.00, NULL, 3180000.00, '2026-01-01 08:44:46', '2026-01-01 08:44:46'),
(540, 234, 79, NULL, 'Kingston NV2 500GB NVMe M.2 PCIe Gen 4.0', 'SSD-KIN-4364', 3, 990000.00, NULL, 2970000.00, '2026-01-01 08:44:46', '2026-01-01 08:44:46'),
(541, 235, 72, NULL, 'Corsair Vengeance RGB Pro 16GB (2x8GB) DDR4 3200MHz', 'RAM-COR-9174', 3, 1690000.00, NULL, 5070000.00, '2025-11-18 16:27:17', '2025-11-18 16:27:17'),
(542, 236, 46, NULL, 'Lenovo ThinkPad E14 Gen 5', 'LEN-E14-I7-16-512', 2, 21990000.00, NULL, 43980000.00, '2025-11-07 04:41:50', '2025-11-07 04:41:50'),
(543, 237, 41, NULL, 'Dell Inspiron 15 3520', 'DELL-INS15-I5-8-512', 2, 13990000.00, NULL, 27980000.00, '2026-01-03 00:35:47', '2026-01-03 00:35:47'),
(544, 237, 46, NULL, 'Lenovo ThinkPad E14 Gen 5', 'LEN-E14-I7-16-512', 1, 21990000.00, NULL, 21990000.00, '2026-01-03 00:35:47', '2026-01-03 00:35:47'),
(545, 238, 44, NULL, 'Asus TUF Gaming A15 FA507NU', 'ASUS-TUF15-R7-16-512-4050', 1, 24990000.00, NULL, 24990000.00, '2026-01-14 08:03:45', '2026-01-14 08:03:45'),
(546, 238, 47, NULL, 'HP Pavilion 15-eg2081TU', 'HP-PAV15-I5-8-512', 2, 13592000.00, NULL, 27184000.00, '2026-01-14 08:03:45', '2026-01-14 08:03:45'),
(547, 238, 75, NULL, 'Crucial Ballistix 16GB (2x8GB) DDR4 3200MHz', 'RAM-CRU-5586', 3, 1590000.00, NULL, 4770000.00, '2026-01-14 08:03:45', '2026-01-14 08:03:45'),
(548, 239, 79, NULL, 'Kingston NV2 500GB NVMe M.2 PCIe Gen 4.0', 'SSD-KIN-4364', 3, 990000.00, NULL, 2970000.00, '2025-10-28 01:06:07', '2025-10-28 01:06:07'),
(549, 239, 80, NULL, 'Crucial P3 Plus 1TB NVMe M.2 PCIe Gen 4.0', 'SSD-CRU-9963', 2, 2290000.00, NULL, 4580000.00, '2025-10-28 01:06:07', '2025-10-28 01:06:07'),
(550, 239, 81, NULL, 'Seagate FireCuda 530 2TB NVMe M.2 PCIe Gen 4.0', 'SSD-SEA-1297', 3, 5990000.00, NULL, 17970000.00, '2025-10-28 01:06:07', '2025-10-28 01:06:07'),
(551, 240, 62, NULL, 'Chuột Gaming Logitech G502 HERO', 'ACC-VOQKEU', 2, 1290000.00, NULL, 2580000.00, '2025-09-03 11:06:41', '2025-09-03 11:06:41'),
(552, 240, 67, NULL, 'Hub USB-C 7 in 1', 'ACC-MKO8FO', 3, 592500.00, NULL, 1777500.00, '2025-09-03 11:06:41', '2025-09-03 11:06:41'),
(553, 240, 69, NULL, 'Cáp USB-C to HDMI 4K', 'ACC-MG88T8', 3, 290000.00, NULL, 870000.00, '2025-09-03 11:06:41', '2025-09-03 11:06:41'),
(554, 240, 81, NULL, 'Seagate FireCuda 530 2TB NVMe M.2 PCIe Gen 4.0', 'SSD-SEA-1297', 3, 5990000.00, NULL, 17970000.00, '2025-09-03 11:06:41', '2025-09-03 11:06:41'),
(555, 241, 63, NULL, 'Bàn phím cơ Keychron K2', 'ACC-7HPCDU', 3, 1890700.00, NULL, 5672100.00, '2025-09-17 07:43:26', '2025-09-17 07:43:26'),
(556, 241, 66, NULL, 'Đế tản nhiệt laptop Cooling Pad', 'ACC-ASJ0L6', 3, 325000.00, NULL, 975000.00, '2025-09-17 07:43:26', '2025-09-17 07:43:26'),
(557, 242, 55, NULL, 'Lenovo Legion 5 Pro 16IRX8', 'LEN-LEG5-I7-16-1TB-4060', 1, 35990000.00, NULL, 35990000.00, '2025-09-23 09:41:36', '2025-09-23 09:41:36'),
(558, 242, 67, NULL, 'Hub USB-C 7 in 1', 'ACC-MKO8FO', 3, 592500.00, NULL, 1777500.00, '2025-09-23 09:41:36', '2025-09-23 09:41:36'),
(559, 242, 76, NULL, 'Kingston Fury Impact 32GB (2x16GB) DDR4 3200MHz SODIMM', 'RAM-KIN-7454', 3, 2690000.00, NULL, 8070000.00, '2025-09-23 09:41:36', '2025-09-23 09:41:36'),
(560, 243, 53, NULL, 'Asus ROG Strix G16 G614JV', 'ASUS-ROG16-I7-16-1TB-4060', 3, 39990000.00, NULL, 119970000.00, '2025-07-28 16:43:43', '2025-07-28 16:43:43'),
(561, 243, 55, NULL, 'Lenovo Legion 5 Pro 16IRX8', 'LEN-LEG5-I7-16-1TB-4060', 3, 35990000.00, NULL, 107970000.00, '2025-07-28 16:43:43', '2025-07-28 16:43:43'),
(562, 243, 69, NULL, 'Cáp USB-C to HDMI 4K', 'ACC-MG88T8', 3, 290000.00, NULL, 870000.00, '2025-07-28 16:43:43', '2025-07-28 16:43:43'),
(563, 243, 70, NULL, 'Sạc Laptop 65W USB-C', 'ACC-YU23UK', 1, 590000.00, NULL, 590000.00, '2025-07-28 16:43:43', '2025-07-28 16:43:43'),
(564, 244, 45, NULL, 'Lenovo IdeaPad Slim 3 15IAH8', 'LEN-SLIM3-I5-8-512', 2, 12990000.00, NULL, 25980000.00, '2026-01-15 14:45:05', '2026-01-15 14:45:05'),
(565, 244, 48, NULL, 'Acer Aspire 5 A515-58GM', 'ACER-ASP5-I5-16-512-2050', 3, 17990000.00, NULL, 53970000.00, '2026-01-15 14:45:05', '2026-01-15 14:45:05'),
(566, 244, 59, NULL, 'Acer Swift 3 SF314-512', 'ACER-SWIFT3-I5-16-512', 3, 14392000.00, NULL, 43176000.00, '2026-01-15 14:45:05', '2026-01-15 14:45:05'),
(567, 245, 55, NULL, 'Lenovo Legion 5 Pro 16IRX8', 'LEN-LEG5-I7-16-1TB-4060', 2, 35990000.00, NULL, 71980000.00, '2025-11-04 18:31:21', '2025-11-04 18:31:21'),
(568, 245, 69, NULL, 'Cáp USB-C to HDMI 4K', 'ACC-MG88T8', 1, 290000.00, NULL, 290000.00, '2025-11-04 18:31:21', '2025-11-04 18:31:21'),
(569, 246, 41, NULL, 'Dell Inspiron 15 3520', 'DELL-INS15-I5-8-512', 2, 13990000.00, NULL, 27980000.00, '2025-08-18 09:55:50', '2025-08-18 09:55:50'),
(570, 246, 48, NULL, 'Acer Aspire 5 A515-58GM', 'ACER-ASP5-I5-16-512-2050', 2, 17990000.00, NULL, 35980000.00, '2025-08-18 09:55:50', '2025-08-18 09:55:50'),
(571, 246, 71, NULL, 'Lót chuột Gaming XXL', 'ACC-T4JYPK', 2, 190000.00, NULL, 380000.00, '2025-08-18 09:55:50', '2025-08-18 09:55:50'),
(572, 247, 47, NULL, 'HP Pavilion 15-eg2081TU', 'HP-PAV15-I5-8-512', 3, 13592000.00, NULL, 40776000.00, '2025-10-23 12:16:01', '2025-10-23 12:16:01'),
(573, 247, 54, NULL, 'Asus Zenbook 14 OLED UX3405MA', 'ASUS-ZEN14-U7-16-512', 3, 26990000.00, NULL, 80970000.00, '2025-10-23 12:16:01', '2025-10-23 12:16:01'),
(574, 247, 68, NULL, 'Webcam Full HD 1080p', 'ACC-YIJO2T', 2, 890000.00, NULL, 1780000.00, '2025-10-23 12:16:01', '2025-10-23 12:16:01'),
(575, 247, 71, NULL, 'Lót chuột Gaming XXL', 'ACC-T4JYPK', 3, 190000.00, NULL, 570000.00, '2025-10-23 12:16:01', '2025-10-23 12:16:01'),
(576, 248, 63, NULL, 'Bàn phím cơ Keychron K2', 'ACC-7HPCDU', 3, 1890700.00, NULL, 5672100.00, '2025-12-05 07:32:15', '2025-12-05 07:32:15'),
(577, 249, 60, NULL, 'Acer Nitro 5 AN515-58', 'ACER-NIT5-I7-16-512-4060', 3, 28990000.00, NULL, 86970000.00, '2025-10-09 12:46:23', '2025-10-09 12:46:23'),
(578, 249, 75, NULL, 'Crucial Ballistix 16GB (2x8GB) DDR4 3200MHz', 'RAM-CRU-5586', 3, 1590000.00, NULL, 4770000.00, '2025-10-09 12:46:23', '2025-10-09 12:46:23'),
(579, 249, 76, NULL, 'Kingston Fury Impact 32GB (2x16GB) DDR4 3200MHz SODIMM', 'RAM-KIN-7454', 2, 2690000.00, NULL, 5380000.00, '2025-10-09 12:46:23', '2025-10-09 12:46:23'),
(580, 249, 81, NULL, 'Seagate FireCuda 530 2TB NVMe M.2 PCIe Gen 4.0', 'SSD-SEA-1297', 1, 5990000.00, NULL, 5990000.00, '2025-10-09 12:46:23', '2025-10-09 12:46:23'),
(581, 250, 59, NULL, 'Acer Swift 3 SF314-512', 'ACER-SWIFT3-I5-16-512', 1, 14392000.00, NULL, 14392000.00, '2025-11-14 16:13:21', '2025-11-14 16:13:21'),
(582, 250, 62, NULL, 'Chuột Gaming Logitech G502 HERO', 'ACC-VOQKEU', 1, 1290000.00, NULL, 1290000.00, '2025-11-14 16:13:21', '2025-11-14 16:13:21'),
(583, 250, 78, NULL, 'WD Black SN850X 2TB NVMe M.2 PCIe Gen 4.0', 'SSD-WES-8018', 1, 5490000.00, NULL, 5490000.00, '2025-11-14 16:13:21', '2025-11-14 16:13:21'),
(584, 251, 44, NULL, 'Asus TUF Gaming A15 FA507NU', 'ASUS-TUF15-R7-16-512-4050', 3, 24990000.00, NULL, 74970000.00, '2026-01-08 00:55:27', '2026-01-08 00:55:27'),
(585, 251, 63, NULL, 'Bàn phím cơ Keychron K2', 'ACC-7HPCDU', 3, 1890700.00, NULL, 5672100.00, '2026-01-08 00:55:27', '2026-01-08 00:55:27'),
(586, 251, 75, NULL, 'Crucial Ballistix 16GB (2x8GB) DDR4 3200MHz', 'RAM-CRU-5586', 2, 1590000.00, NULL, 3180000.00, '2026-01-08 00:55:27', '2026-01-08 00:55:27'),
(587, 251, 81, NULL, 'Seagate FireCuda 530 2TB NVMe M.2 PCIe Gen 4.0', 'SSD-SEA-1297', 1, 5990000.00, NULL, 5990000.00, '2026-01-08 00:55:27', '2026-01-08 00:55:27'),
(588, 252, 53, NULL, 'Asus ROG Strix G16 G614JV', 'ASUS-ROG16-I7-16-1TB-4060', 2, 39990000.00, NULL, 79980000.00, '2025-10-17 11:06:05', '2025-10-17 11:06:05'),
(589, 252, 74, NULL, 'G.Skill Trident Z5 RGB 32GB (2x16GB) DDR5 6000MHz', 'RAM-GSK-1555', 3, 4990000.00, NULL, 14970000.00, '2025-10-17 11:06:05', '2025-10-17 11:06:05'),
(590, 253, 50, NULL, 'MSI Katana 15 B13VGK', 'MSI-KAT15-I7-16-1TB-4070', 1, 30792300.00, NULL, 30792300.00, '2025-12-03 21:23:39', '2025-12-03 21:23:39'),
(591, 253, 58, NULL, 'HP Victus 16-r0127TX', 'HP-VIC16-I5-16-512-4050', 2, 24990000.00, NULL, 49980000.00, '2025-12-03 21:23:39', '2025-12-03 21:23:39'),
(592, 254, 41, NULL, 'Dell Inspiron 15 3520', 'DELL-INS15-I5-8-512', 3, 13990000.00, NULL, 41970000.00, '2025-12-18 14:53:10', '2025-12-18 14:53:10'),
(593, 254, 42, NULL, 'Dell Vostro 3520', 'DELL-VOS15-I7-16-512', 3, 19990000.00, NULL, 59970000.00, '2025-12-18 14:53:10', '2025-12-18 14:53:10'),
(594, 254, 79, NULL, 'Kingston NV2 500GB NVMe M.2 PCIe Gen 4.0', 'SSD-KIN-4364', 3, 990000.00, NULL, 2970000.00, '2025-12-18 14:53:10', '2025-12-18 14:53:10'),
(595, 255, 50, NULL, 'MSI Katana 15 B13VGK', 'MSI-KAT15-I7-16-1TB-4070', 2, 30792300.00, NULL, 61584600.00, '2025-08-14 04:37:26', '2025-08-14 04:37:26'),
(596, 255, 55, NULL, 'Lenovo Legion 5 Pro 16IRX8', 'LEN-LEG5-I7-16-1TB-4060', 3, 35990000.00, NULL, 107970000.00, '2025-08-14 04:37:26', '2025-08-14 04:37:26'),
(597, 255, 78, NULL, 'WD Black SN850X 2TB NVMe M.2 PCIe Gen 4.0', 'SSD-WES-8018', 1, 5490000.00, NULL, 5490000.00, '2025-08-14 04:37:26', '2025-08-14 04:37:26'),
(598, 255, 80, NULL, 'Crucial P3 Plus 1TB NVMe M.2 PCIe Gen 4.0', 'SSD-CRU-9963', 1, 2290000.00, NULL, 2290000.00, '2025-08-14 04:37:26', '2025-08-14 04:37:26'),
(599, 256, 41, NULL, 'Dell Inspiron 15 3520', 'DELL-INS15-I5-8-512', 3, 13990000.00, NULL, 41970000.00, '2025-11-21 06:04:56', '2025-11-21 06:04:56'),
(600, 256, 76, NULL, 'Kingston Fury Impact 32GB (2x16GB) DDR4 3200MHz SODIMM', 'RAM-KIN-7454', 2, 2690000.00, NULL, 5380000.00, '2025-11-21 06:04:56', '2025-11-21 06:04:56'),
(601, 257, 55, NULL, 'Lenovo Legion 5 Pro 16IRX8', 'LEN-LEG5-I7-16-1TB-4060', 2, 35990000.00, NULL, 71980000.00, '2025-08-13 20:42:47', '2025-08-13 20:42:47'),
(602, 257, 79, NULL, 'Kingston NV2 500GB NVMe M.2 PCIe Gen 4.0', 'SSD-KIN-4364', 3, 990000.00, NULL, 2970000.00, '2025-08-13 20:42:47', '2025-08-13 20:42:47'),
(603, 258, 46, NULL, 'Lenovo ThinkPad E14 Gen 5', 'LEN-E14-I7-16-512', 3, 21990000.00, NULL, 65970000.00, '2025-11-20 19:49:48', '2025-11-20 19:49:48'),
(604, 258, 61, NULL, 'MSI Prestige 14 Evo A13M', 'MSI-PRE14-I7-16-1TB', 3, 25990000.00, NULL, 77970000.00, '2025-11-20 19:49:48', '2025-11-20 19:49:48'),
(605, 259, 45, NULL, 'Lenovo IdeaPad Slim 3 15IAH8', 'LEN-SLIM3-I5-8-512', 1, 12990000.00, NULL, 12990000.00, '2026-01-01 12:50:53', '2026-01-01 12:50:53'),
(606, 259, 73, NULL, 'Kingston Fury Beast 32GB (2x16GB) DDR4 3600MHz RGB', 'RAM-KIN-6835', 1, 2990000.00, NULL, 2990000.00, '2026-01-01 12:50:53', '2026-01-01 12:50:53'),
(607, 260, 49, NULL, 'MSI GF63 Thin 11UC', 'MSI-GF63-I5-8-512-3050', 1, 19990000.00, NULL, 19990000.00, '2025-12-07 00:24:07', '2025-12-07 00:24:07'),
(608, 260, 51, NULL, 'Dell XPS 13 9315', 'DELL-XPS13-I7-16-512', 2, 29990000.00, NULL, 59980000.00, '2025-12-07 00:24:07', '2025-12-07 00:24:07'),
(609, 260, 73, NULL, 'Kingston Fury Beast 32GB (2x16GB) DDR4 3600MHz RGB', 'RAM-KIN-6835', 2, 2990000.00, NULL, 5980000.00, '2025-12-07 00:24:07', '2025-12-07 00:24:07'),
(610, 260, 81, NULL, 'Seagate FireCuda 530 2TB NVMe M.2 PCIe Gen 4.0', 'SSD-SEA-1297', 2, 5990000.00, NULL, 11980000.00, '2025-12-07 00:24:07', '2025-12-07 00:24:07'),
(611, 261, 56, NULL, 'Lenovo Yoga Slim 7 14IMH9', 'LEN-YOGA7-U7-16-1TB', 1, 27990000.00, NULL, 27990000.00, '2025-12-05 14:50:56', '2025-12-05 14:50:56'),
(612, 261, 78, NULL, 'WD Black SN850X 2TB NVMe M.2 PCIe Gen 4.0', 'SSD-WES-8018', 3, 5490000.00, NULL, 16470000.00, '2025-12-05 14:50:56', '2025-12-05 14:50:56'),
(613, 262, 45, NULL, 'Lenovo IdeaPad Slim 3 15IAH8', 'LEN-SLIM3-I5-8-512', 1, 12990000.00, NULL, 12990000.00, '2026-01-02 09:30:07', '2026-01-02 09:30:07'),
(614, 262, 66, NULL, 'Đế tản nhiệt laptop Cooling Pad', 'ACC-ASJ0L6', 2, 325000.00, NULL, 650000.00, '2026-01-02 09:30:07', '2026-01-02 09:30:07'),
(615, 263, 51, NULL, 'Dell XPS 13 9315', 'DELL-XPS13-I7-16-512', 2, 29990000.00, NULL, 59980000.00, '2025-12-21 15:28:29', '2025-12-21 15:28:29'),
(616, 263, 69, NULL, 'Cáp USB-C to HDMI 4K', 'ACC-MG88T8', 3, 290000.00, NULL, 870000.00, '2025-12-21 15:28:29', '2025-12-21 15:28:29'),
(617, 264, 50, NULL, 'MSI Katana 15 B13VGK', 'MSI-KAT15-I7-16-1TB-4070', 2, 30792300.00, NULL, 61584600.00, '2025-11-17 09:58:06', '2025-11-17 09:58:06'),
(618, 264, 66, NULL, 'Đế tản nhiệt laptop Cooling Pad', 'ACC-ASJ0L6', 1, 325000.00, NULL, 325000.00, '2025-11-17 09:58:06', '2025-11-17 09:58:06'),
(619, 264, 73, NULL, 'Kingston Fury Beast 32GB (2x16GB) DDR4 3600MHz RGB', 'RAM-KIN-6835', 3, 2990000.00, NULL, 8970000.00, '2025-11-17 09:58:06', '2025-11-17 09:58:06'),
(620, 265, 44, NULL, 'Asus TUF Gaming A15 FA507NU', 'ASUS-TUF15-R7-16-512-4050', 2, 24990000.00, NULL, 49980000.00, '2025-11-22 22:28:48', '2025-11-22 22:28:48'),
(621, 265, 59, NULL, 'Acer Swift 3 SF314-512', 'ACER-SWIFT3-I5-16-512', 1, 14392000.00, NULL, 14392000.00, '2025-11-22 22:28:48', '2025-11-22 22:28:48'),
(622, 266, 44, NULL, 'Asus TUF Gaming A15 FA507NU', 'ASUS-TUF15-R7-16-512-4050', 2, 24990000.00, NULL, 49980000.00, '2025-11-19 21:22:03', '2025-11-19 21:22:03'),
(623, 266, 70, NULL, 'Sạc Laptop 65W USB-C', 'ACC-YU23UK', 3, 590000.00, NULL, 1770000.00, '2025-11-19 21:22:03', '2025-11-19 21:22:03'),
(624, 267, 62, NULL, 'Chuột Gaming Logitech G502 HERO', 'ACC-VOQKEU', 2, 1290000.00, NULL, 2580000.00, '2025-10-15 23:41:31', '2025-10-15 23:41:31'),
(625, 267, 68, NULL, 'Webcam Full HD 1080p', 'ACC-YIJO2T', 3, 890000.00, NULL, 2670000.00, '2025-10-15 23:41:31', '2025-10-15 23:41:31'),
(626, 267, 73, NULL, 'Kingston Fury Beast 32GB (2x16GB) DDR4 3600MHz RGB', 'RAM-KIN-6835', 2, 2990000.00, NULL, 5980000.00, '2025-10-15 23:41:31', '2025-10-15 23:41:31'),
(627, 268, 51, NULL, 'Dell XPS 13 9315', 'DELL-XPS13-I7-16-512', 1, 29990000.00, NULL, 29990000.00, '2025-07-31 22:46:02', '2025-07-31 22:46:02'),
(628, 268, 72, NULL, 'Corsair Vengeance RGB Pro 16GB (2x8GB) DDR4 3200MHz', 'RAM-COR-9174', 3, 1690000.00, NULL, 5070000.00, '2025-07-31 22:46:02', '2025-07-31 22:46:02'),
(629, 268, 76, NULL, 'Kingston Fury Impact 32GB (2x16GB) DDR4 3200MHz SODIMM', 'RAM-KIN-7454', 2, 2690000.00, NULL, 5380000.00, '2025-07-31 22:46:02', '2025-07-31 22:46:02'),
(630, 269, 44, NULL, 'Asus TUF Gaming A15 FA507NU', 'ASUS-TUF15-R7-16-512-4050', 3, 24990000.00, NULL, 74970000.00, '2025-11-13 11:22:27', '2025-11-13 11:22:27'),
(631, 269, 49, NULL, 'MSI GF63 Thin 11UC', 'MSI-GF63-I5-8-512-3050', 2, 19990000.00, NULL, 39980000.00, '2025-11-13 11:22:27', '2025-11-13 11:22:27'),
(632, 269, 59, NULL, 'Acer Swift 3 SF314-512', 'ACER-SWIFT3-I5-16-512', 2, 14392000.00, NULL, 28784000.00, '2025-11-13 11:22:27', '2025-11-13 11:22:27'),
(633, 269, 68, NULL, 'Webcam Full HD 1080p', 'ACC-YIJO2T', 3, 890000.00, NULL, 2670000.00, '2025-11-13 11:22:27', '2025-11-13 11:22:27'),
(634, 270, 72, NULL, 'Corsair Vengeance RGB Pro 16GB (2x8GB) DDR4 3200MHz', 'RAM-COR-9174', 1, 1690000.00, NULL, 1690000.00, '2025-09-24 12:07:27', '2025-09-24 12:07:27'),
(635, 270, 73, NULL, 'Kingston Fury Beast 32GB (2x16GB) DDR4 3600MHz RGB', 'RAM-KIN-6835', 3, 2990000.00, NULL, 8970000.00, '2025-09-24 12:07:27', '2025-09-24 12:07:27'),
(636, 271, 49, NULL, 'MSI GF63 Thin 11UC', 'MSI-GF63-I5-8-512-3050', 3, 19990000.00, NULL, 59970000.00, '2025-12-06 12:57:00', '2025-12-06 12:57:00'),
(637, 271, 61, NULL, 'MSI Prestige 14 Evo A13M', 'MSI-PRE14-I7-16-1TB', 3, 25990000.00, NULL, 77970000.00, '2025-12-06 12:57:00', '2025-12-06 12:57:00'),
(638, 271, 62, NULL, 'Chuột Gaming Logitech G502 HERO', 'ACC-VOQKEU', 1, 1290000.00, NULL, 1290000.00, '2025-12-06 12:57:00', '2025-12-06 12:57:00'),
(639, 272, 58, NULL, 'HP Victus 16-r0127TX', 'HP-VIC16-I5-16-512-4050', 2, 24990000.00, NULL, 49980000.00, '2025-11-01 03:20:31', '2025-11-01 03:20:31'),
(640, 272, 62, NULL, 'Chuột Gaming Logitech G502 HERO', 'ACC-VOQKEU', 2, 1290000.00, NULL, 2580000.00, '2025-11-01 03:20:31', '2025-11-01 03:20:31'),
(641, 273, 71, NULL, 'Lót chuột Gaming XXL', 'ACC-T4JYPK', 2, 190000.00, NULL, 380000.00, '2025-09-24 21:29:53', '2025-09-24 21:29:53'),
(642, 273, 73, NULL, 'Kingston Fury Beast 32GB (2x16GB) DDR4 3600MHz RGB', 'RAM-KIN-6835', 1, 2990000.00, NULL, 2990000.00, '2025-09-24 21:29:53', '2025-09-24 21:29:53'),
(643, 274, 47, NULL, 'HP Pavilion 15-eg2081TU', 'HP-PAV15-I5-8-512', 2, 13592000.00, NULL, 27184000.00, '2025-08-03 06:36:13', '2025-08-03 06:36:13'),
(644, 275, 47, NULL, 'HP Pavilion 15-eg2081TU', 'HP-PAV15-I5-8-512', 2, 13592000.00, NULL, 27184000.00, '2025-09-13 05:55:46', '2025-09-13 05:55:46'),
(645, 276, 56, NULL, 'Lenovo Yoga Slim 7 14IMH9', 'LEN-YOGA7-U7-16-1TB', 3, 27990000.00, NULL, 83970000.00, '2025-08-10 13:28:23', '2025-08-10 13:28:23'),
(646, 276, 71, NULL, 'Lót chuột Gaming XXL', 'ACC-T4JYPK', 2, 190000.00, NULL, 380000.00, '2025-08-10 13:28:23', '2025-08-10 13:28:23'),
(647, 276, 72, NULL, 'Corsair Vengeance RGB Pro 16GB (2x8GB) DDR4 3200MHz', 'RAM-COR-9174', 2, 1690000.00, NULL, 3380000.00, '2025-08-10 13:28:23', '2025-08-10 13:28:23'),
(648, 276, 73, NULL, 'Kingston Fury Beast 32GB (2x16GB) DDR4 3600MHz RGB', 'RAM-KIN-6835', 1, 2990000.00, NULL, 2990000.00, '2025-08-10 13:28:23', '2025-08-10 13:28:23'),
(649, 277, 60, NULL, 'Acer Nitro 5 AN515-58', 'ACER-NIT5-I7-16-512-4060', 2, 28990000.00, NULL, 57980000.00, '2025-10-05 12:53:25', '2025-10-05 12:53:25'),
(650, 277, 69, NULL, 'Cáp USB-C to HDMI 4K', 'ACC-MG88T8', 1, 290000.00, NULL, 290000.00, '2025-10-05 12:53:25', '2025-10-05 12:53:25'),
(651, 277, 75, NULL, 'Crucial Ballistix 16GB (2x8GB) DDR4 3200MHz', 'RAM-CRU-5586', 3, 1590000.00, NULL, 4770000.00, '2025-10-05 12:53:25', '2025-10-05 12:53:25'),
(652, 277, 78, NULL, 'WD Black SN850X 2TB NVMe M.2 PCIe Gen 4.0', 'SSD-WES-8018', 2, 5490000.00, NULL, 10980000.00, '2025-10-05 12:53:25', '2025-10-05 12:53:25'),
(653, 278, 41, NULL, 'Dell Inspiron 15 3520', 'DELL-INS15-I5-8-512', 2, 13990000.00, NULL, 27980000.00, '2025-08-20 13:02:13', '2025-08-20 13:02:13'),
(654, 278, 60, NULL, 'Acer Nitro 5 AN515-58', 'ACER-NIT5-I7-16-512-4060', 2, 28990000.00, NULL, 57980000.00, '2025-08-20 13:02:13', '2025-08-20 13:02:13'),
(655, 279, 41, NULL, 'Dell Inspiron 15 3520', 'DELL-INS15-I5-8-512', 1, 13990000.00, NULL, 13990000.00, '2025-07-18 23:16:03', '2025-07-18 23:16:03'),
(656, 279, 71, NULL, 'Lót chuột Gaming XXL', 'ACC-T4JYPK', 1, 190000.00, NULL, 190000.00, '2025-07-18 23:16:03', '2025-07-18 23:16:03'),
(657, 280, 51, NULL, 'Dell XPS 13 9315', 'DELL-XPS13-I7-16-512', 2, 29990000.00, NULL, 59980000.00, '2025-11-30 17:00:31', '2025-11-30 17:00:31'),
(658, 280, 53, NULL, 'Asus ROG Strix G16 G614JV', 'ASUS-ROG16-I7-16-1TB-4060', 3, 39990000.00, NULL, 119970000.00, '2025-11-30 17:00:31', '2025-11-30 17:00:31'),
(659, 281, 51, NULL, 'Dell XPS 13 9315', 'DELL-XPS13-I7-16-512', 3, 29990000.00, NULL, 89970000.00, '2026-01-15 04:17:33', '2026-01-15 04:17:33'),
(660, 281, 76, NULL, 'Kingston Fury Impact 32GB (2x16GB) DDR4 3200MHz SODIMM', 'RAM-KIN-7454', 3, 2690000.00, NULL, 8070000.00, '2026-01-15 04:17:33', '2026-01-15 04:17:33'),
(661, 281, 80, NULL, 'Crucial P3 Plus 1TB NVMe M.2 PCIe Gen 4.0', 'SSD-CRU-9963', 3, 2290000.00, NULL, 6870000.00, '2026-01-15 04:17:33', '2026-01-15 04:17:33'),
(662, 282, 57, NULL, 'HP Envy 13-ba1535TU', 'HP-ENVY13-I7-16-512', 1, 22990000.00, NULL, 22990000.00, '2026-01-13 14:03:25', '2026-01-13 14:03:25'),
(663, 282, 64, NULL, 'Tai nghe Gaming HyperX Cloud II', 'ACC-QU7TXZ', 2, 1890000.00, NULL, 3780000.00, '2026-01-13 14:03:25', '2026-01-13 14:03:25'),
(664, 282, 66, NULL, 'Đế tản nhiệt laptop Cooling Pad', 'ACC-ASJ0L6', 2, 325000.00, NULL, 650000.00, '2026-01-13 14:03:25', '2026-01-13 14:03:25'),
(665, 283, 59, NULL, 'Acer Swift 3 SF314-512', 'ACER-SWIFT3-I5-16-512', 3, 14392000.00, NULL, 43176000.00, '2026-01-18 04:52:54', '2026-01-18 04:52:54');
INSERT INTO `order_items` (`id`, `order_id`, `product_id`, `flash_sale_id`, `product_name`, `product_sku`, `quantity`, `price`, `flash_price`, `subtotal`, `created_at`, `updated_at`) VALUES
(666, 283, 72, NULL, 'Corsair Vengeance RGB Pro 16GB (2x8GB) DDR4 3200MHz', 'RAM-COR-9174', 2, 1690000.00, NULL, 3380000.00, '2026-01-18 04:52:54', '2026-01-18 04:52:54'),
(667, 284, 46, NULL, 'Lenovo ThinkPad E14 Gen 5', 'LEN-E14-I7-16-512', 1, 21990000.00, NULL, 21990000.00, '2025-07-21 18:36:51', '2025-07-21 18:36:51'),
(668, 284, 69, NULL, 'Cáp USB-C to HDMI 4K', 'ACC-MG88T8', 2, 290000.00, NULL, 580000.00, '2025-07-21 18:36:51', '2025-07-21 18:36:51'),
(669, 284, 71, NULL, 'Lót chuột Gaming XXL', 'ACC-T4JYPK', 2, 190000.00, NULL, 380000.00, '2025-07-21 18:36:51', '2025-07-21 18:36:51'),
(670, 284, 80, NULL, 'Crucial P3 Plus 1TB NVMe M.2 PCIe Gen 4.0', 'SSD-CRU-9963', 3, 2290000.00, NULL, 6870000.00, '2025-07-21 18:36:51', '2025-07-21 18:36:51'),
(671, 285, 41, NULL, 'Dell Inspiron 15 3520', 'DELL-INS15-I5-8-512', 1, 13990000.00, NULL, 13990000.00, '2025-09-01 06:12:55', '2025-09-01 06:12:55'),
(672, 285, 42, NULL, 'Dell Vostro 3520', 'DELL-VOS15-I7-16-512', 2, 19990000.00, NULL, 39980000.00, '2025-09-01 06:12:55', '2025-09-01 06:12:55'),
(673, 286, 71, NULL, 'Lót chuột Gaming XXL', 'ACC-T4JYPK', 3, 190000.00, NULL, 570000.00, '2025-12-02 06:58:08', '2025-12-02 06:58:08'),
(674, 287, 41, NULL, 'Dell Inspiron 15 3520', 'DELL-INS15-I5-8-512', 1, 13990000.00, NULL, 13990000.00, '2025-08-24 11:46:47', '2025-08-24 11:46:47'),
(675, 288, 64, NULL, 'Tai nghe Gaming HyperX Cloud II', 'ACC-QU7TXZ', 3, 1890000.00, NULL, 5670000.00, '2025-08-09 06:31:11', '2025-08-09 06:31:11'),
(676, 288, 67, NULL, 'Hub USB-C 7 in 1', 'ACC-MKO8FO', 1, 592500.00, NULL, 592500.00, '2025-08-09 06:31:11', '2025-08-09 06:31:11'),
(677, 289, 45, NULL, 'Lenovo IdeaPad Slim 3 15IAH8', 'LEN-SLIM3-I5-8-512', 1, 12990000.00, NULL, 12990000.00, '2025-07-19 12:03:30', '2025-07-19 12:03:30'),
(678, 289, 50, NULL, 'MSI Katana 15 B13VGK', 'MSI-KAT15-I7-16-1TB-4070', 1, 30792300.00, NULL, 30792300.00, '2025-07-19 12:03:30', '2025-07-19 12:03:30'),
(679, 289, 53, NULL, 'Asus ROG Strix G16 G614JV', 'ASUS-ROG16-I7-16-1TB-4060', 2, 39990000.00, NULL, 79980000.00, '2025-07-19 12:03:30', '2025-07-19 12:03:30'),
(680, 289, 79, NULL, 'Kingston NV2 500GB NVMe M.2 PCIe Gen 4.0', 'SSD-KIN-4364', 2, 990000.00, NULL, 1980000.00, '2025-07-19 12:03:30', '2025-07-19 12:03:30'),
(681, 290, 51, NULL, 'Dell XPS 13 9315', 'DELL-XPS13-I7-16-512', 3, 29990000.00, NULL, 89970000.00, '2026-01-09 23:46:23', '2026-01-09 23:46:23'),
(682, 290, 68, NULL, 'Webcam Full HD 1080p', 'ACC-YIJO2T', 1, 890000.00, NULL, 890000.00, '2026-01-09 23:46:23', '2026-01-09 23:46:23'),
(683, 290, 75, NULL, 'Crucial Ballistix 16GB (2x8GB) DDR4 3200MHz', 'RAM-CRU-5586', 2, 1590000.00, NULL, 3180000.00, '2026-01-09 23:46:23', '2026-01-09 23:46:23'),
(684, 291, 43, NULL, 'Asus Vivobook 15 OLED A1505VA', 'ASUS-VIVO15-I5-16-512', 2, 16990000.00, NULL, 33980000.00, '2025-10-20 03:07:32', '2025-10-20 03:07:32'),
(685, 292, 65, NULL, 'Balo Laptop 15.6 inch', 'ACC-3DVCQX', 3, 450000.00, NULL, 1350000.00, '2025-10-20 21:11:13', '2025-10-20 21:11:13'),
(686, 293, 43, NULL, 'Asus Vivobook 15 OLED A1505VA', 'ASUS-VIVO15-I5-16-512', 1, 16990000.00, NULL, 16990000.00, '2025-08-13 02:02:01', '2025-08-13 02:02:01'),
(687, 293, 54, NULL, 'Asus Zenbook 14 OLED UX3405MA', 'ASUS-ZEN14-U7-16-512', 1, 26990000.00, NULL, 26990000.00, '2025-08-13 02:02:01', '2025-08-13 02:02:01'),
(688, 293, 75, NULL, 'Crucial Ballistix 16GB (2x8GB) DDR4 3200MHz', 'RAM-CRU-5586', 2, 1590000.00, NULL, 3180000.00, '2025-08-13 02:02:01', '2025-08-13 02:02:01'),
(689, 294, 50, NULL, 'MSI Katana 15 B13VGK', 'MSI-KAT15-I7-16-1TB-4070', 3, 30792300.00, NULL, 92376900.00, '2025-08-23 11:23:33', '2025-08-23 11:23:33'),
(690, 294, 67, NULL, 'Hub USB-C 7 in 1', 'ACC-MKO8FO', 3, 592500.00, NULL, 1777500.00, '2025-08-23 11:23:33', '2025-08-23 11:23:33'),
(691, 294, 72, NULL, 'Corsair Vengeance RGB Pro 16GB (2x8GB) DDR4 3200MHz', 'RAM-COR-9174', 3, 1690000.00, NULL, 5070000.00, '2025-08-23 11:23:33', '2025-08-23 11:23:33'),
(692, 295, 47, NULL, 'HP Pavilion 15-eg2081TU', 'HP-PAV15-I5-8-512', 3, 13592000.00, NULL, 40776000.00, '2025-07-21 05:30:21', '2025-07-21 05:30:21'),
(693, 295, 63, NULL, 'Bàn phím cơ Keychron K2', 'ACC-7HPCDU', 1, 1890700.00, NULL, 1890700.00, '2025-07-21 05:30:21', '2025-07-21 05:30:21'),
(694, 296, 44, NULL, 'Asus TUF Gaming A15 FA507NU', 'ASUS-TUF15-R7-16-512-4050', 1, 24990000.00, NULL, 24990000.00, '2026-01-13 00:08:21', '2026-01-13 00:08:21'),
(695, 297, 42, NULL, 'Dell Vostro 3520', 'DELL-VOS15-I7-16-512', 3, 19990000.00, NULL, 59970000.00, '2025-11-06 09:33:37', '2025-11-06 09:33:37'),
(696, 297, 53, NULL, 'Asus ROG Strix G16 G614JV', 'ASUS-ROG16-I7-16-1TB-4060', 2, 39990000.00, NULL, 79980000.00, '2025-11-06 09:33:37', '2025-11-06 09:33:37'),
(697, 297, 63, NULL, 'Bàn phím cơ Keychron K2', 'ACC-7HPCDU', 2, 1890700.00, NULL, 3781400.00, '2025-11-06 09:33:37', '2025-11-06 09:33:37'),
(698, 297, 70, NULL, 'Sạc Laptop 65W USB-C', 'ACC-YU23UK', 3, 590000.00, NULL, 1770000.00, '2025-11-06 09:33:37', '2025-11-06 09:33:37'),
(699, 298, 42, NULL, 'Dell Vostro 3520', 'DELL-VOS15-I7-16-512', 1, 19990000.00, NULL, 19990000.00, '2025-11-30 06:44:38', '2025-11-30 06:44:38'),
(700, 298, 43, NULL, 'Asus Vivobook 15 OLED A1505VA', 'ASUS-VIVO15-I5-16-512', 2, 16990000.00, NULL, 33980000.00, '2025-11-30 06:44:38', '2025-11-30 06:44:38'),
(701, 299, 41, NULL, 'Dell Inspiron 15 3520', 'DELL-INS15-I5-8-512', 3, 13990000.00, NULL, 41970000.00, '2025-08-13 05:14:52', '2025-08-13 05:14:52'),
(702, 299, 65, NULL, 'Balo Laptop 15.6 inch', 'ACC-3DVCQX', 2, 450000.00, NULL, 900000.00, '2025-08-13 05:14:52', '2025-08-13 05:14:52'),
(703, 299, 81, NULL, 'Seagate FireCuda 530 2TB NVMe M.2 PCIe Gen 4.0', 'SSD-SEA-1297', 3, 5990000.00, NULL, 17970000.00, '2025-08-13 05:14:52', '2025-08-13 05:14:52'),
(704, 300, 53, NULL, 'Asus ROG Strix G16 G614JV', 'ASUS-ROG16-I7-16-1TB-4060', 1, 39990000.00, NULL, 39990000.00, '2025-12-18 19:08:45', '2025-12-18 19:08:45'),
(705, 300, 68, NULL, 'Webcam Full HD 1080p', 'ACC-YIJO2T', 2, 890000.00, NULL, 1780000.00, '2025-12-18 19:08:45', '2025-12-18 19:08:45'),
(706, 300, 70, NULL, 'Sạc Laptop 65W USB-C', 'ACC-YU23UK', 3, 590000.00, NULL, 1770000.00, '2025-12-18 19:08:45', '2025-12-18 19:08:45'),
(707, 301, 73, NULL, 'Kingston Fury Beast 32GB (2x16GB) DDR4 3600MHz RGB', 'RAM-KIN-6835', 3, 2990000.00, NULL, 8970000.00, '2025-11-11 14:01:03', '2025-11-11 14:01:03'),
(708, 301, 80, NULL, 'Crucial P3 Plus 1TB NVMe M.2 PCIe Gen 4.0', 'SSD-CRU-9963', 1, 2290000.00, NULL, 2290000.00, '2025-11-11 14:01:03', '2025-11-11 14:01:03'),
(709, 302, 55, NULL, 'Lenovo Legion 5 Pro 16IRX8', 'LEN-LEG5-I7-16-1TB-4060', 2, 35990000.00, NULL, 71980000.00, '2025-10-28 23:10:28', '2025-10-28 23:10:28'),
(710, 303, 61, NULL, 'MSI Prestige 14 Evo A13M', 'MSI-PRE14-I7-16-1TB', 1, 25990000.00, NULL, 25990000.00, '2025-08-09 07:06:11', '2025-08-09 07:06:11'),
(711, 303, 78, NULL, 'WD Black SN850X 2TB NVMe M.2 PCIe Gen 4.0', 'SSD-WES-8018', 2, 5490000.00, NULL, 10980000.00, '2025-08-09 07:06:11', '2025-08-09 07:06:11'),
(712, 303, 80, NULL, 'Crucial P3 Plus 1TB NVMe M.2 PCIe Gen 4.0', 'SSD-CRU-9963', 1, 2290000.00, NULL, 2290000.00, '2025-08-09 07:06:11', '2025-08-09 07:06:11'),
(713, 304, 68, NULL, 'Webcam Full HD 1080p', 'ACC-YIJO2T', 2, 890000.00, NULL, 1780000.00, '2025-11-23 16:22:51', '2025-11-23 16:22:51'),
(714, 304, 73, NULL, 'Kingston Fury Beast 32GB (2x16GB) DDR4 3600MHz RGB', 'RAM-KIN-6835', 1, 2990000.00, NULL, 2990000.00, '2025-11-23 16:22:51', '2025-11-23 16:22:51'),
(715, 304, 76, NULL, 'Kingston Fury Impact 32GB (2x16GB) DDR4 3200MHz SODIMM', 'RAM-KIN-7454', 1, 2690000.00, NULL, 2690000.00, '2025-11-23 16:22:51', '2025-11-23 16:22:51'),
(716, 305, 50, NULL, 'MSI Katana 15 B13VGK', 'MSI-KAT15-I7-16-1TB-4070', 2, 30792300.00, NULL, 61584600.00, '2025-11-19 08:05:56', '2025-11-19 08:05:56'),
(717, 305, 61, NULL, 'MSI Prestige 14 Evo A13M', 'MSI-PRE14-I7-16-1TB', 1, 25990000.00, NULL, 25990000.00, '2025-11-19 08:05:56', '2025-11-19 08:05:56'),
(718, 306, 72, NULL, 'Corsair Vengeance RGB Pro 16GB (2x8GB) DDR4 3200MHz', 'RAM-COR-9174', 3, 1690000.00, NULL, 5070000.00, '2025-08-31 09:20:51', '2025-08-31 09:20:51'),
(719, 307, 41, NULL, 'Dell Inspiron 15 3520', 'DELL-INS15-I5-8-512', 1, 13990000.00, NULL, 13990000.00, '2026-01-12 00:09:18', '2026-01-12 00:09:18'),
(720, 308, 57, NULL, 'HP Envy 13-ba1535TU', 'HP-ENVY13-I7-16-512', 2, 22990000.00, NULL, 45980000.00, '2025-10-26 21:15:12', '2025-10-26 21:15:12'),
(721, 309, 59, NULL, 'Acer Swift 3 SF314-512', 'ACER-SWIFT3-I5-16-512', 3, 14392000.00, NULL, 43176000.00, '2025-11-16 21:55:38', '2025-11-16 21:55:38'),
(722, 310, 53, NULL, 'Asus ROG Strix G16 G614JV', 'ASUS-ROG16-I7-16-1TB-4060', 2, 39990000.00, NULL, 79980000.00, '2025-11-30 14:19:19', '2025-11-30 14:19:19'),
(723, 310, 59, NULL, 'Acer Swift 3 SF314-512', 'ACER-SWIFT3-I5-16-512', 1, 14392000.00, NULL, 14392000.00, '2025-11-30 14:19:19', '2025-11-30 14:19:19'),
(724, 310, 73, NULL, 'Kingston Fury Beast 32GB (2x16GB) DDR4 3600MHz RGB', 'RAM-KIN-6835', 3, 2990000.00, NULL, 8970000.00, '2025-11-30 14:19:19', '2025-11-30 14:19:19'),
(725, 311, 70, NULL, 'Sạc Laptop 65W USB-C', 'ACC-YU23UK', 3, 590000.00, NULL, 1770000.00, '2025-12-23 17:32:31', '2025-12-23 17:32:31'),
(726, 312, 46, NULL, 'Lenovo ThinkPad E14 Gen 5', 'LEN-E14-I7-16-512', 3, 21990000.00, NULL, 65970000.00, '2025-08-15 22:33:56', '2025-08-15 22:33:56'),
(727, 312, 47, NULL, 'HP Pavilion 15-eg2081TU', 'HP-PAV15-I5-8-512', 1, 13592000.00, NULL, 13592000.00, '2025-08-15 22:33:56', '2025-08-15 22:33:56'),
(728, 312, 59, NULL, 'Acer Swift 3 SF314-512', 'ACER-SWIFT3-I5-16-512', 3, 14392000.00, NULL, 43176000.00, '2025-08-15 22:33:56', '2025-08-15 22:33:56'),
(729, 312, 74, NULL, 'G.Skill Trident Z5 RGB 32GB (2x16GB) DDR5 6000MHz', 'RAM-GSK-1555', 1, 4990000.00, NULL, 4990000.00, '2025-08-15 22:33:56', '2025-08-15 22:33:56'),
(730, 313, 43, NULL, 'Asus Vivobook 15 OLED A1505VA', 'ASUS-VIVO15-I5-16-512', 1, 16990000.00, NULL, 16990000.00, '2025-11-07 09:00:01', '2025-11-07 09:00:01'),
(731, 313, 68, NULL, 'Webcam Full HD 1080p', 'ACC-YIJO2T', 3, 890000.00, NULL, 2670000.00, '2025-11-07 09:00:01', '2025-11-07 09:00:01'),
(732, 314, 47, NULL, 'HP Pavilion 15-eg2081TU', 'HP-PAV15-I5-8-512', 3, 13592000.00, NULL, 40776000.00, '2025-10-21 15:13:39', '2025-10-21 15:13:39'),
(733, 315, 55, NULL, 'Lenovo Legion 5 Pro 16IRX8', 'LEN-LEG5-I7-16-1TB-4060', 2, 35990000.00, NULL, 71980000.00, '2026-01-13 09:59:54', '2026-01-13 09:59:54'),
(734, 315, 59, NULL, 'Acer Swift 3 SF314-512', 'ACER-SWIFT3-I5-16-512', 3, 14392000.00, NULL, 43176000.00, '2026-01-13 09:59:54', '2026-01-13 09:59:54'),
(735, 315, 66, NULL, 'Đế tản nhiệt laptop Cooling Pad', 'ACC-ASJ0L6', 3, 325000.00, NULL, 975000.00, '2026-01-13 09:59:54', '2026-01-13 09:59:54'),
(736, 315, 74, NULL, 'G.Skill Trident Z5 RGB 32GB (2x16GB) DDR5 6000MHz', 'RAM-GSK-1555', 2, 4990000.00, NULL, 9980000.00, '2026-01-13 09:59:54', '2026-01-13 09:59:54'),
(737, 316, 71, NULL, 'Lót chuột Gaming XXL', 'ACC-T4JYPK', 1, 190000.00, NULL, 190000.00, '2025-11-09 09:32:55', '2025-11-09 09:32:55'),
(738, 317, 68, NULL, 'Webcam Full HD 1080p', 'ACC-YIJO2T', 3, 890000.00, NULL, 2670000.00, '2026-01-15 18:08:53', '2026-01-15 18:08:53'),
(739, 318, 42, NULL, 'Dell Vostro 3520', 'DELL-VOS15-I7-16-512', 3, 19990000.00, NULL, 59970000.00, '2025-12-10 01:05:34', '2025-12-10 01:05:34'),
(740, 318, 54, NULL, 'Asus Zenbook 14 OLED UX3405MA', 'ASUS-ZEN14-U7-16-512', 1, 26990000.00, NULL, 26990000.00, '2025-12-10 01:05:34', '2025-12-10 01:05:34'),
(741, 318, 65, NULL, 'Balo Laptop 15.6 inch', 'ACC-3DVCQX', 2, 450000.00, NULL, 900000.00, '2025-12-10 01:05:34', '2025-12-10 01:05:34'),
(742, 319, 55, NULL, 'Lenovo Legion 5 Pro 16IRX8', 'LEN-LEG5-I7-16-1TB-4060', 1, 35990000.00, NULL, 35990000.00, '2025-08-06 23:46:12', '2025-08-06 23:46:12'),
(743, 319, 67, NULL, 'Hub USB-C 7 in 1', 'ACC-MKO8FO', 3, 592500.00, NULL, 1777500.00, '2025-08-06 23:46:12', '2025-08-06 23:46:12'),
(744, 320, 42, NULL, 'Dell Vostro 3520', 'DELL-VOS15-I7-16-512', 2, 19990000.00, NULL, 39980000.00, '2025-09-29 23:35:32', '2025-09-29 23:35:32'),
(745, 320, 60, NULL, 'Acer Nitro 5 AN515-58', 'ACER-NIT5-I7-16-512-4060', 1, 28990000.00, NULL, 28990000.00, '2025-09-29 23:35:32', '2025-09-29 23:35:32'),
(746, 320, 64, NULL, 'Tai nghe Gaming HyperX Cloud II', 'ACC-QU7TXZ', 3, 1890000.00, NULL, 5670000.00, '2025-09-29 23:35:32', '2025-09-29 23:35:32'),
(747, 321, 44, NULL, 'Asus TUF Gaming A15 FA507NU', 'ASUS-TUF15-R7-16-512-4050', 1, 24990000.00, NULL, 24990000.00, '2025-10-26 05:24:27', '2025-10-26 05:24:27'),
(748, 322, 55, NULL, 'Lenovo Legion 5 Pro 16IRX8', 'LEN-LEG5-I7-16-1TB-4060', 3, 35990000.00, NULL, 107970000.00, '2025-11-16 22:47:15', '2025-11-16 22:47:15'),
(749, 322, 56, NULL, 'Lenovo Yoga Slim 7 14IMH9', 'LEN-YOGA7-U7-16-1TB', 2, 27990000.00, NULL, 55980000.00, '2025-11-16 22:47:15', '2025-11-16 22:47:15'),
(750, 322, 72, NULL, 'Corsair Vengeance RGB Pro 16GB (2x8GB) DDR4 3200MHz', 'RAM-COR-9174', 3, 1690000.00, NULL, 5070000.00, '2025-11-16 22:47:15', '2025-11-16 22:47:15'),
(751, 322, 80, NULL, 'Crucial P3 Plus 1TB NVMe M.2 PCIe Gen 4.0', 'SSD-CRU-9963', 3, 2290000.00, NULL, 6870000.00, '2025-11-16 22:47:15', '2025-11-16 22:47:15'),
(752, 323, 44, NULL, 'Asus TUF Gaming A15 FA507NU', 'ASUS-TUF15-R7-16-512-4050', 1, 24990000.00, NULL, 24990000.00, '2025-09-06 07:47:26', '2025-09-06 07:47:26'),
(753, 323, 69, NULL, 'Cáp USB-C to HDMI 4K', 'ACC-MG88T8', 1, 290000.00, NULL, 290000.00, '2025-09-06 07:47:26', '2025-09-06 07:47:26'),
(754, 323, 78, NULL, 'WD Black SN850X 2TB NVMe M.2 PCIe Gen 4.0', 'SSD-WES-8018', 1, 5490000.00, NULL, 5490000.00, '2025-09-06 07:47:26', '2025-09-06 07:47:26'),
(755, 323, 81, NULL, 'Seagate FireCuda 530 2TB NVMe M.2 PCIe Gen 4.0', 'SSD-SEA-1297', 1, 5990000.00, NULL, 5990000.00, '2025-09-06 07:47:26', '2025-09-06 07:47:26'),
(756, 324, 74, NULL, 'G.Skill Trident Z5 RGB 32GB (2x16GB) DDR5 6000MHz', 'RAM-GSK-1555', 3, 4990000.00, NULL, 14970000.00, '2026-01-15 12:05:34', '2026-01-15 12:05:34'),
(757, 324, 75, NULL, 'Crucial Ballistix 16GB (2x8GB) DDR4 3200MHz', 'RAM-CRU-5586', 3, 1590000.00, NULL, 4770000.00, '2026-01-15 12:05:34', '2026-01-15 12:05:34'),
(758, 325, 54, NULL, 'Asus Zenbook 14 OLED UX3405MA', 'ASUS-ZEN14-U7-16-512', 3, 26990000.00, NULL, 80970000.00, '2025-08-11 03:33:34', '2025-08-11 03:33:34'),
(759, 325, 61, NULL, 'MSI Prestige 14 Evo A13M', 'MSI-PRE14-I7-16-1TB', 2, 25990000.00, NULL, 51980000.00, '2025-08-11 03:33:34', '2025-08-11 03:33:34'),
(760, 325, 63, NULL, 'Bàn phím cơ Keychron K2', 'ACC-7HPCDU', 3, 1890700.00, NULL, 5672100.00, '2025-08-11 03:33:34', '2025-08-11 03:33:34'),
(761, 326, 58, NULL, 'HP Victus 16-r0127TX', 'HP-VIC16-I5-16-512-4050', 3, 24990000.00, NULL, 74970000.00, '2025-09-16 03:00:14', '2025-09-16 03:00:14'),
(762, 326, 61, NULL, 'MSI Prestige 14 Evo A13M', 'MSI-PRE14-I7-16-1TB', 3, 25990000.00, NULL, 77970000.00, '2025-09-16 03:00:14', '2025-09-16 03:00:14'),
(763, 326, 65, NULL, 'Balo Laptop 15.6 inch', 'ACC-3DVCQX', 1, 450000.00, NULL, 450000.00, '2025-09-16 03:00:14', '2025-09-16 03:00:14'),
(764, 327, 63, NULL, 'Bàn phím cơ Keychron K2', 'ACC-7HPCDU', 2, 1890700.00, NULL, 3781400.00, '2025-12-23 06:43:12', '2025-12-23 06:43:12'),
(765, 327, 67, NULL, 'Hub USB-C 7 in 1', 'ACC-MKO8FO', 2, 592500.00, NULL, 1185000.00, '2025-12-23 06:43:12', '2025-12-23 06:43:12'),
(766, 328, 44, NULL, 'Asus TUF Gaming A15 FA507NU', 'ASUS-TUF15-R7-16-512-4050', 3, 24990000.00, NULL, 74970000.00, '2025-07-25 15:56:50', '2025-07-25 15:56:50'),
(767, 328, 70, NULL, 'Sạc Laptop 65W USB-C', 'ACC-YU23UK', 1, 590000.00, NULL, 590000.00, '2025-07-25 15:56:50', '2025-07-25 15:56:50'),
(768, 328, 72, NULL, 'Corsair Vengeance RGB Pro 16GB (2x8GB) DDR4 3200MHz', 'RAM-COR-9174', 2, 1690000.00, NULL, 3380000.00, '2025-07-25 15:56:50', '2025-07-25 15:56:50'),
(769, 329, 79, NULL, 'Kingston NV2 500GB NVMe M.2 PCIe Gen 4.0', 'SSD-KIN-4364', 1, 990000.00, NULL, 990000.00, '2025-09-01 18:48:28', '2025-09-01 18:48:28'),
(770, 330, 41, NULL, 'Dell Inspiron 15 3520', 'DELL-INS15-I5-8-512', 3, 13990000.00, NULL, 41970000.00, '2025-11-10 03:26:15', '2025-11-10 03:26:15'),
(771, 330, 48, NULL, 'Acer Aspire 5 A515-58GM', 'ACER-ASP5-I5-16-512-2050', 3, 17990000.00, NULL, 53970000.00, '2025-11-10 03:26:15', '2025-11-10 03:26:15'),
(772, 330, 62, NULL, 'Chuột Gaming Logitech G502 HERO', 'ACC-VOQKEU', 1, 1290000.00, NULL, 1290000.00, '2025-11-10 03:26:15', '2025-11-10 03:26:15'),
(773, 330, 63, NULL, 'Bàn phím cơ Keychron K2', 'ACC-7HPCDU', 3, 1890700.00, NULL, 5672100.00, '2025-11-10 03:26:15', '2025-11-10 03:26:15'),
(774, 331, 45, NULL, 'Lenovo IdeaPad Slim 3 15IAH8', 'LEN-SLIM3-I5-8-512', 3, 12990000.00, NULL, 38970000.00, '2025-09-29 06:08:24', '2025-09-29 06:08:24'),
(775, 331, 72, NULL, 'Corsair Vengeance RGB Pro 16GB (2x8GB) DDR4 3200MHz', 'RAM-COR-9174', 2, 1690000.00, NULL, 3380000.00, '2025-09-29 06:08:24', '2025-09-29 06:08:24'),
(776, 332, 55, NULL, 'Lenovo Legion 5 Pro 16IRX8', 'LEN-LEG5-I7-16-1TB-4060', 3, 35990000.00, NULL, 107970000.00, '2025-09-11 22:26:41', '2025-09-11 22:26:41'),
(777, 333, 73, NULL, 'Kingston Fury Beast 32GB (2x16GB) DDR4 3600MHz RGB', 'RAM-KIN-6835', 1, 2990000.00, NULL, 2990000.00, '2025-11-15 22:45:21', '2025-11-15 22:45:21'),
(778, 333, 80, NULL, 'Crucial P3 Plus 1TB NVMe M.2 PCIe Gen 4.0', 'SSD-CRU-9963', 1, 2290000.00, NULL, 2290000.00, '2025-11-15 22:45:21', '2025-11-15 22:45:21'),
(779, 334, 69, NULL, 'Cáp USB-C to HDMI 4K', 'ACC-MG88T8', 2, 290000.00, NULL, 580000.00, '2025-08-13 02:40:07', '2025-08-13 02:40:07'),
(780, 335, 43, NULL, 'Asus Vivobook 15 OLED A1505VA', 'ASUS-VIVO15-I5-16-512', 3, 16990000.00, NULL, 50970000.00, '2025-12-27 03:46:44', '2025-12-27 03:46:44'),
(781, 335, 47, NULL, 'HP Pavilion 15-eg2081TU', 'HP-PAV15-I5-8-512', 1, 13592000.00, NULL, 13592000.00, '2025-12-27 03:46:44', '2025-12-27 03:46:44'),
(782, 335, 51, NULL, 'Dell XPS 13 9315', 'DELL-XPS13-I7-16-512', 3, 29990000.00, NULL, 89970000.00, '2025-12-27 03:46:44', '2025-12-27 03:46:44'),
(783, 335, 79, NULL, 'Kingston NV2 500GB NVMe M.2 PCIe Gen 4.0', 'SSD-KIN-4364', 1, 990000.00, NULL, 990000.00, '2025-12-27 03:46:44', '2025-12-27 03:46:44'),
(784, 336, 44, NULL, 'Asus TUF Gaming A15 FA507NU', 'ASUS-TUF15-R7-16-512-4050', 2, 24990000.00, NULL, 49980000.00, '2026-01-17 00:44:37', '2026-01-17 00:44:37'),
(785, 336, 62, NULL, 'Chuột Gaming Logitech G502 HERO', 'ACC-VOQKEU', 3, 1290000.00, NULL, 3870000.00, '2026-01-17 00:44:37', '2026-01-17 00:44:37'),
(786, 337, 47, NULL, 'HP Pavilion 15-eg2081TU', 'HP-PAV15-I5-8-512', 2, 13592000.00, NULL, 27184000.00, '2025-10-26 03:59:49', '2025-10-26 03:59:49'),
(787, 337, 79, NULL, 'Kingston NV2 500GB NVMe M.2 PCIe Gen 4.0', 'SSD-KIN-4364', 1, 990000.00, NULL, 990000.00, '2025-10-26 03:59:49', '2025-10-26 03:59:49'),
(788, 338, 44, NULL, 'Asus TUF Gaming A15 FA507NU', 'ASUS-TUF15-R7-16-512-4050', 1, 24990000.00, NULL, 24990000.00, '2025-12-06 07:47:09', '2025-12-06 07:47:09'),
(789, 338, 73, NULL, 'Kingston Fury Beast 32GB (2x16GB) DDR4 3600MHz RGB', 'RAM-KIN-6835', 3, 2990000.00, NULL, 8970000.00, '2025-12-06 07:47:09', '2025-12-06 07:47:09'),
(790, 339, 50, NULL, 'MSI Katana 15 B13VGK', 'MSI-KAT15-I7-16-1TB-4070', 2, 30792300.00, NULL, 61584600.00, '2025-12-04 14:56:52', '2025-12-04 14:56:52'),
(791, 339, 68, NULL, 'Webcam Full HD 1080p', 'ACC-YIJO2T', 2, 890000.00, NULL, 1780000.00, '2025-12-04 14:56:52', '2025-12-04 14:56:52'),
(792, 339, 76, NULL, 'Kingston Fury Impact 32GB (2x16GB) DDR4 3200MHz SODIMM', 'RAM-KIN-7454', 1, 2690000.00, NULL, 2690000.00, '2025-12-04 14:56:52', '2025-12-04 14:56:52'),
(793, 339, 81, NULL, 'Seagate FireCuda 530 2TB NVMe M.2 PCIe Gen 4.0', 'SSD-SEA-1297', 1, 5990000.00, NULL, 5990000.00, '2025-12-04 14:56:52', '2025-12-04 14:56:52'),
(794, 340, 74, NULL, 'G.Skill Trident Z5 RGB 32GB (2x16GB) DDR5 6000MHz', 'RAM-GSK-1555', 2, 4990000.00, NULL, 9980000.00, '2025-11-09 03:46:50', '2025-11-09 03:46:50'),
(795, 341, 41, NULL, 'Dell Inspiron 15 3520', 'DELL-INS15-I5-8-512', 1, 13990000.00, NULL, 13990000.00, '2025-12-18 19:56:58', '2025-12-18 19:56:58'),
(796, 341, 50, NULL, 'MSI Katana 15 B13VGK', 'MSI-KAT15-I7-16-1TB-4070', 1, 30792300.00, NULL, 30792300.00, '2025-12-18 19:56:58', '2025-12-18 19:56:58'),
(797, 341, 61, NULL, 'MSI Prestige 14 Evo A13M', 'MSI-PRE14-I7-16-1TB', 1, 25990000.00, NULL, 25990000.00, '2025-12-18 19:56:58', '2025-12-18 19:56:58'),
(798, 342, 41, NULL, 'Dell Inspiron 15 3520', 'DELL-INS15-I5-8-512', 1, 13990000.00, NULL, 13990000.00, '2025-12-11 20:20:36', '2025-12-11 20:20:36'),
(799, 342, 51, NULL, 'Dell XPS 13 9315', 'DELL-XPS13-I7-16-512', 2, 29990000.00, NULL, 59980000.00, '2025-12-11 20:20:36', '2025-12-11 20:20:36'),
(800, 342, 67, NULL, 'Hub USB-C 7 in 1', 'ACC-MKO8FO', 2, 592500.00, NULL, 1185000.00, '2025-12-11 20:20:36', '2025-12-11 20:20:36'),
(801, 342, 76, NULL, 'Kingston Fury Impact 32GB (2x16GB) DDR4 3200MHz SODIMM', 'RAM-KIN-7454', 3, 2690000.00, NULL, 8070000.00, '2025-12-11 20:20:36', '2025-12-11 20:20:36'),
(802, 343, 74, NULL, 'G.Skill Trident Z5 RGB 32GB (2x16GB) DDR5 6000MHz', 'RAM-GSK-1555', 1, 4990000.00, NULL, 4990000.00, '2025-07-22 07:24:36', '2025-07-22 07:24:36'),
(803, 344, 45, NULL, 'Lenovo IdeaPad Slim 3 15IAH8', 'LEN-SLIM3-I5-8-512', 1, 12990000.00, NULL, 12990000.00, '2025-08-06 04:21:40', '2025-08-06 04:21:40'),
(804, 344, 53, NULL, 'Asus ROG Strix G16 G614JV', 'ASUS-ROG16-I7-16-1TB-4060', 1, 39990000.00, NULL, 39990000.00, '2025-08-06 04:21:40', '2025-08-06 04:21:40'),
(805, 344, 77, NULL, 'Samsung 980 PRO 1TB NVMe M.2 PCIe Gen 4.0', 'SSD-SAM-6792', 2, 2890000.00, NULL, 5780000.00, '2025-08-06 04:21:40', '2025-08-06 04:21:40'),
(806, 345, 73, NULL, 'Kingston Fury Beast 32GB (2x16GB) DDR4 3600MHz RGB', 'RAM-KIN-6835', 3, 2990000.00, NULL, 8970000.00, '2025-12-07 04:45:04', '2025-12-07 04:45:04'),
(807, 345, 79, NULL, 'Kingston NV2 500GB NVMe M.2 PCIe Gen 4.0', 'SSD-KIN-4364', 3, 990000.00, NULL, 2970000.00, '2025-12-07 04:45:04', '2025-12-07 04:45:04'),
(808, 346, 56, NULL, 'Lenovo Yoga Slim 7 14IMH9', 'LEN-YOGA7-U7-16-1TB', 2, 27990000.00, NULL, 55980000.00, '2025-08-29 02:26:57', '2025-08-29 02:26:57'),
(809, 346, 59, NULL, 'Acer Swift 3 SF314-512', 'ACER-SWIFT3-I5-16-512', 1, 14392000.00, NULL, 14392000.00, '2025-08-29 02:26:57', '2025-08-29 02:26:57'),
(810, 346, 60, NULL, 'Acer Nitro 5 AN515-58', 'ACER-NIT5-I7-16-512-4060', 1, 28990000.00, NULL, 28990000.00, '2025-08-29 02:26:57', '2025-08-29 02:26:57'),
(811, 346, 65, NULL, 'Balo Laptop 15.6 inch', 'ACC-3DVCQX', 1, 450000.00, NULL, 450000.00, '2025-08-29 02:26:57', '2025-08-29 02:26:57'),
(812, 347, 48, NULL, 'Acer Aspire 5 A515-58GM', 'ACER-ASP5-I5-16-512-2050', 2, 17990000.00, NULL, 35980000.00, '2025-08-25 21:03:14', '2025-08-25 21:03:14'),
(813, 347, 51, NULL, 'Dell XPS 13 9315', 'DELL-XPS13-I7-16-512', 2, 29990000.00, NULL, 59980000.00, '2025-08-25 21:03:14', '2025-08-25 21:03:14'),
(814, 347, 78, NULL, 'WD Black SN850X 2TB NVMe M.2 PCIe Gen 4.0', 'SSD-WES-8018', 2, 5490000.00, NULL, 10980000.00, '2025-08-25 21:03:14', '2025-08-25 21:03:14'),
(815, 348, 42, NULL, 'Dell Vostro 3520', 'DELL-VOS15-I7-16-512', 1, 19990000.00, NULL, 19990000.00, '2025-11-10 17:54:51', '2025-11-10 17:54:51'),
(816, 348, 64, NULL, 'Tai nghe Gaming HyperX Cloud II', 'ACC-QU7TXZ', 3, 1890000.00, NULL, 5670000.00, '2025-11-10 17:54:51', '2025-11-10 17:54:51'),
(817, 348, 81, NULL, 'Seagate FireCuda 530 2TB NVMe M.2 PCIe Gen 4.0', 'SSD-SEA-1297', 2, 5990000.00, NULL, 11980000.00, '2025-11-10 17:54:51', '2025-11-10 17:54:51'),
(818, 349, 41, NULL, 'Dell Inspiron 15 3520', 'DELL-INS15-I5-8-512', 2, 13990000.00, NULL, 27980000.00, '2025-12-12 02:49:26', '2025-12-12 02:49:26'),
(819, 349, 50, NULL, 'MSI Katana 15 B13VGK', 'MSI-KAT15-I7-16-1TB-4070', 2, 30792300.00, NULL, 61584600.00, '2025-12-12 02:49:26', '2025-12-12 02:49:26'),
(820, 349, 53, NULL, 'Asus ROG Strix G16 G614JV', 'ASUS-ROG16-I7-16-1TB-4060', 3, 39990000.00, NULL, 119970000.00, '2025-12-12 02:49:26', '2025-12-12 02:49:26'),
(821, 349, 64, NULL, 'Tai nghe Gaming HyperX Cloud II', 'ACC-QU7TXZ', 3, 1890000.00, NULL, 5670000.00, '2025-12-12 02:49:26', '2025-12-12 02:49:26'),
(822, 350, 48, NULL, 'Acer Aspire 5 A515-58GM', 'ACER-ASP5-I5-16-512-2050', 1, 17990000.00, NULL, 17990000.00, '2025-07-24 05:16:40', '2025-07-24 05:16:40'),
(823, 350, 62, NULL, 'Chuột Gaming Logitech G502 HERO', 'ACC-VOQKEU', 3, 1290000.00, NULL, 3870000.00, '2025-07-24 05:16:40', '2025-07-24 05:16:40'),
(824, 350, 64, NULL, 'Tai nghe Gaming HyperX Cloud II', 'ACC-QU7TXZ', 3, 1890000.00, NULL, 5670000.00, '2025-07-24 05:16:40', '2025-07-24 05:16:40'),
(825, 350, 79, NULL, 'Kingston NV2 500GB NVMe M.2 PCIe Gen 4.0', 'SSD-KIN-4364', 2, 990000.00, NULL, 1980000.00, '2025-07-24 05:16:40', '2025-07-24 05:16:40'),
(826, 351, 46, NULL, 'Lenovo ThinkPad E14 Gen 5', 'LEN-E14-I7-16-512', 2, 21990000.00, NULL, 43980000.00, '2025-11-17 10:07:11', '2025-11-17 10:07:11'),
(827, 351, 54, NULL, 'Asus Zenbook 14 OLED UX3405MA', 'ASUS-ZEN14-U7-16-512', 3, 26990000.00, NULL, 80970000.00, '2025-11-17 10:07:11', '2025-11-17 10:07:11'),
(828, 352, 46, NULL, 'Lenovo ThinkPad E14 Gen 5', 'LEN-E14-I7-16-512', 1, 21990000.00, NULL, 21990000.00, '2025-08-10 22:41:09', '2025-08-10 22:41:09'),
(829, 353, 80, NULL, 'Crucial P3 Plus 1TB NVMe M.2 PCIe Gen 4.0', 'SSD-CRU-9963', 1, 2290000.00, NULL, 2290000.00, '2025-10-15 11:53:09', '2025-10-15 11:53:09'),
(830, 354, 47, NULL, 'HP Pavilion 15-eg2081TU', 'HP-PAV15-I5-8-512', 3, 13592000.00, NULL, 40776000.00, '2025-11-25 19:34:18', '2025-11-25 19:34:18'),
(831, 354, 61, NULL, 'MSI Prestige 14 Evo A13M', 'MSI-PRE14-I7-16-1TB', 2, 25990000.00, NULL, 51980000.00, '2025-11-25 19:34:18', '2025-11-25 19:34:18'),
(832, 354, 64, NULL, 'Tai nghe Gaming HyperX Cloud II', 'ACC-QU7TXZ', 3, 1890000.00, NULL, 5670000.00, '2025-11-25 19:34:18', '2025-11-25 19:34:18'),
(833, 354, 72, NULL, 'Corsair Vengeance RGB Pro 16GB (2x8GB) DDR4 3200MHz', 'RAM-COR-9174', 2, 1690000.00, NULL, 3380000.00, '2025-11-25 19:34:18', '2025-11-25 19:34:18'),
(835, 356, 41, NULL, 'Dell Inspiron 15 3520', 'DELL-INS15-I5-8-512', 1, 15990000.00, NULL, 15990000.00, '2026-03-01 06:34:59', '2026-03-01 06:34:59'),
(836, 357, 71, NULL, 'Lót chuột Gaming XXL', 'ACC-T4JYPK', 1, 290000.00, NULL, 290000.00, '2026-03-02 04:17:58', '2026-03-02 04:17:58'),
(837, 358, 41, NULL, 'Dell Inspiron 15 3520', 'DELL-INS15-I5-8-512', 1, 15990000.00, NULL, 15990000.00, '2026-03-02 04:23:27', '2026-03-02 04:23:27'),
(838, 359, 50, NULL, 'MSI Katana 15 B13VGK', 'MSI-KAT15-I7-16-1TB-4070', 1, 39990000.00, NULL, 39990000.00, '2026-03-02 04:26:00', '2026-03-02 04:26:00'),
(839, 360, 96, NULL, 'Laptop Đồ họa ConceptD 7 Ezel Pro CC715-91P-X8CX', 'ConceptD 7 Ezel Pro CC715-91P-X8CX', 1, 161000000.00, NULL, 161000000.00, '2026-03-07 14:36:58', '2026-03-07 14:36:58'),
(840, 361, 96, NULL, 'Laptop Đồ họa ConceptD 7 Ezel Pro CC715-91P-X8CX', 'ConceptD 7 Ezel Pro CC715-91P-X8CX', 1, 161000000.00, NULL, 161000000.00, '2026-03-07 15:10:54', '2026-03-07 15:10:54'),
(841, 362, 53, 1, 'Asus ROG Strix G16 G614JV', 'ASUS-ROG16-I7-16-1TB-4060', 1, 32000000.00, 32000000.00, 32000000.00, '2026-03-08 12:26:37', '2026-03-08 12:26:37'),
(842, 363, 41, NULL, 'Dell Inspiron 15 3520', 'DELL-INS15-I5-8-512', 1, 15990000.00, NULL, 15990000.00, '2026-03-08 12:30:58', '2026-03-08 12:30:58'),
(843, 364, 41, NULL, 'Dell Inspiron 15 3520', 'DELL-INS15-I5-8-512', 1, 15990000.00, NULL, 15990000.00, '2026-03-08 12:32:07', '2026-03-08 12:32:07'),
(844, 365, 55, 1, 'Lenovo Legion 5 Pro 16IRX8', 'LEN-LEG5-I7-16-1TB-4060', 1, 30000000.00, 30000000.00, 30000000.00, '2026-03-08 12:34:32', '2026-03-08 12:34:32'),
(845, 366, 53, NULL, 'Asus ROG Strix G16 G614JV', 'ASUS-ROG16-I7-16-1TB-4060', 1, 42990000.00, NULL, 42990000.00, '2026-03-08 12:45:08', '2026-03-08 12:45:08'),
(846, 367, 55, NULL, 'Lenovo Legion 5 Pro 16IRX8', 'LEN-LEG5-I7-16-1TB-4060', 1, 38990000.00, NULL, 38990000.00, '2026-03-08 12:57:36', '2026-03-08 12:57:36'),
(847, 368, 59, NULL, 'Acer Swift 3 SF314-512', 'ACER-SWIFT3-I5-16-512', 1, 17990000.00, NULL, 17990000.00, '2026-03-08 13:01:57', '2026-03-08 13:01:57'),
(848, 369, 59, NULL, 'Acer Swift 3 SF314-512', 'ACER-SWIFT3-I5-16-512', 1, 17990000.00, NULL, 17990000.00, '2026-03-08 13:03:44', '2026-03-08 13:03:44'),
(849, 370, 59, NULL, 'Acer Swift 3 SF314-512', 'ACER-SWIFT3-I5-16-512', 1, 17990000.00, NULL, 17990000.00, '2026-03-08 13:05:53', '2026-03-08 13:05:53'),
(850, 371, 59, NULL, 'Acer Swift 3 SF314-512', 'ACER-SWIFT3-I5-16-512', 1, 17990000.00, NULL, 17990000.00, '2026-03-08 13:10:49', '2026-03-08 13:10:49'),
(851, 372, 53, NULL, 'Asus ROG Strix G16 G614JV', 'ASUS-ROG16-I7-16-1TB-4060', 1, 42990000.00, NULL, 42990000.00, '2026-03-08 13:11:17', '2026-03-08 13:11:17'),
(852, 373, 109, NULL, 'Loa Microlab B27 2.0', 'USB', 1, 350000.00, NULL, 350000.00, '2026-03-08 13:38:45', '2026-03-08 13:38:45'),
(853, 374, 109, NULL, 'Loa Microlab B27 2.0', 'USB', 1, 350000.00, NULL, 350000.00, '2026-03-08 13:43:47', '2026-03-08 13:43:47');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `password_resets`
--

CREATE TABLE `password_resets` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `personal_access_tokens`
--

CREATE TABLE `personal_access_tokens` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tokenable_type` varchar(255) NOT NULL,
  `tokenable_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `token` varchar(64) NOT NULL,
  `abilities` text DEFAULT NULL,
  `last_used_at` timestamp NULL DEFAULT NULL,
  `expires_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `products`
--

CREATE TABLE `products` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `category_id` bigint(20) UNSIGNED NOT NULL,
  `brand_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `sku` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `specifications` text DEFAULT NULL,
  `cpu` varchar(255) DEFAULT NULL,
  `ram` varchar(255) DEFAULT NULL,
  `storage` varchar(255) DEFAULT NULL,
  `screen_size` varchar(255) DEFAULT NULL,
  `graphics_card` varchar(255) DEFAULT NULL,
  `operating_system` varchar(255) DEFAULT NULL,
  `color` varchar(255) DEFAULT NULL,
  `price` decimal(12,2) NOT NULL,
  `sale_price` decimal(12,2) DEFAULT NULL,
  `discount_percent` int(11) NOT NULL DEFAULT 0,
  `stock` int(11) NOT NULL DEFAULT 0,
  `warranty` varchar(255) DEFAULT NULL,
  `main_image` varchar(255) DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `is_featured` tinyint(1) NOT NULL DEFAULT 0,
  `is_new` tinyint(1) NOT NULL DEFAULT 0,
  `meta_title` varchar(255) DEFAULT NULL,
  `meta_description` text DEFAULT NULL,
  `meta_keywords` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `products`
--

INSERT INTO `products` (`id`, `category_id`, `brand_id`, `name`, `slug`, `sku`, `description`, `specifications`, `cpu`, `ram`, `storage`, `screen_size`, `graphics_card`, `operating_system`, `color`, `price`, `sale_price`, `discount_percent`, `stock`, `warranty`, `main_image`, `is_active`, `is_featured`, `is_new`, `meta_title`, `meta_description`, `meta_keywords`, `created_at`, `updated_at`) VALUES
(41, 8, 1, 'Dell Inspiron 15 3520', 'dell-inspiron-15-3520', 'DELL-INS15-I5-8-512', 'Laptop Dell Inspiron 15 3520 là lựa chọn hoàn hảo cho công việc văn phòng và học tập. Với thiết kế mỏng nhẹ, hiệu năng ổn định cùng thời lượng pin lâu dài.', NULL, 'Intel Core i5-1235U (up to 4.4GHz, 12MB Cache)', '8GB DDR4 2666MHz (2x4GB)', '512GB SSD M.2 PCIe NVMe', '15.6 inch FHD (1920x1080) Anti-Glare', 'Intel UHD Graphics', 'Windows 11 Home', 'Carbon Black', 15990000.00, 13990000.00, 13, 21, '12 tháng', 'products/0wC0rURMI2EUupnd7yD20Kn7o1c4w4rIHG7hFTwQ.jpg', 1, 1, 1, NULL, NULL, NULL, '2025-12-24 21:31:29', '2026-03-08 12:32:07'),
(42, 8, 1, 'Dell Vostro 3520', 'dell-vostro-3520', 'DELL-VOS15-I7-16-512', 'Dell Vostro 3520 được thiết kế dành riêng cho doanh nghiệp vừa và nhỏ. Hiệu năng mạnh mẽ, bảo mật cao và độ bền vượt trội.', NULL, 'Intel Core i7-1255U (up to 4.7GHz, 12MB Cache)', '16GB DDR4 2666MHz (2x8GB)', '512GB SSD M.2 PCIe NVMe', '15.6 inch FHD (1920x1080) Anti-Glare', 'Intel Iris Xe Graphics', 'Windows 11 Pro', 'Carbon Black', 21990000.00, 19990000.00, 9, 15, '12 tháng', 'products/gtJhT8bZFZmr00kPPtCrLJTnfRtDhdeJPUnFZ6Dt.png', 1, 0, 1, NULL, NULL, NULL, '2025-12-24 21:31:29', '2026-02-28 02:23:47'),
(43, 8, 3, 'Asus Vivobook 15 OLED A1505VA', 'asus-vivobook-15-oled-a1505va', 'ASUS-VIVO15-I5-16-512', 'Asus Vivobook 15 OLED với màn hình OLED sống động, hiệu năng Intel thế hệ 13 mạnh mẽ. Thiết kế mỏng nhẹ, thời trang phù hợp cho mọi đối tượng.', NULL, 'Intel Core i5-13500H (up to 4.7GHz, 18MB Cache)', '16GB DDR4 3200MHz', '512GB SSD M.2 PCIe NVMe', '15.6 inch 2.8K OLED (2880x1620) 120Hz', 'Intel Iris Xe Graphics', 'Windows 11 Home', 'Indie Black', 18990000.00, 16990000.00, 11, 30, '24 tháng', 'products/6V7ababLixdynYqenRtnUZpV8o89TacJwNNoenEA.jpg', 1, 1, 1, NULL, NULL, NULL, '2025-12-24 21:31:29', '2026-02-28 02:32:32'),
(44, 1, 3, 'Asus TUF Gaming A15 FA507NU', 'asus-tuf-gaming-a15-fa507nu', 'ASUS-TUF15-R7-16-512-4050', 'Laptop gaming Asus TUF A15 với AMD Ryzen 7 và RTX 4050 mang đến hiệu năng chơi game mượt mà. Thiết kế bền bỉ chuẩn quân đội MIL-STD-810H.', NULL, 'AMD Ryzen 7 7735HS (up to 4.75GHz, 16MB Cache)', '16GB DDR5 4800MHz', '512GB SSD M.2 PCIe NVMe', '15.6 inch FHD (1920x1080) 144Hz IPS', 'NVIDIA GeForce RTX 4050 6GB GDDR6', 'Windows 11 Home', 'Mecha Gray', 27990000.00, 24990000.00, 11, 20, '24 tháng', 'products/yievyTvo4JNELGSH8WW8BIGh9KClZDrdIECSfSy0.png', 1, 1, 0, NULL, NULL, NULL, '2025-12-24 21:31:29', '2026-02-28 02:34:06'),
(45, 8, 4, 'Lenovo IdeaPad Slim 3 15IAH8', 'lenovo-ideapad-slim-3-15iah8', 'LEN-SLIM3-I5-8-512', 'Lenovo IdeaPad Slim 3 mang đến sự cân bằng hoàn hảo giữa hiệu năng và giá cả. Phù hợp cho học sinh, sinh viên và nhân viên văn phòng.', NULL, 'Intel Core i5-12450H (up to 4.4GHz, 12MB Cache)', '8GB DDR4 3200MHz', '512GB SSD M.2 PCIe NVMe', '15.6 inch FHD (1920x1080) IPS', 'Intel UHD Graphics', 'Windows 11 Home', 'Arctic Grey', 14990000.00, 12990000.00, 13, 35, '12 tháng', 'products/dDIwMemgRszVUQhd7kEJEuijKNoT097rKJghnWUH.jpg', 1, 0, 1, NULL, NULL, NULL, '2025-12-24 21:31:29', '2026-02-28 02:35:58'),
(46, 8, 4, 'Lenovo ThinkPad E14 Gen 5', 'lenovo-thinkpad-e14-gen-5', 'LEN-E14-I7-16-512', 'ThinkPad E14 Gen 5 là laptop doanh nghiệp với độ bền cao, bảo mật tốt và hiệu năng ổn định. Bàn phím TrackPoint huyền thoại.', NULL, 'Intel Core i7-1355U (up to 5.0GHz, 12MB Cache)', '16GB DDR4 3200MHz', '512GB SSD M.2 PCIe NVMe', '14 inch FHD (1920x1080) IPS Anti-Glare', 'Intel Iris Xe Graphics', 'Windows 11 Pro', 'Black', 23990000.00, 21990000.00, 8, 18, '24 tháng', 'products/3QB1EsLuvN8q6sZcFWZc7MblHyosaSXrVrPptOy5.jpg', 1, 1, 0, NULL, NULL, NULL, '2025-12-24 21:31:29', '2026-02-28 02:38:39'),
(47, 8, 2, 'HP Pavilion 15-eg2081TU', 'hp-pavilion-15-eg2081tu', 'HP-PAV15-I5-8-512', 'HP Pavilion 15 với thiết kế sang trọng, màn hình sắc nét và hiệu năng tốt. Lựa chọn lý tưởng cho công việc và giải trí.', NULL, 'Intel Core i5-1235U (up to 4.4GHz, 12MB Cache)', '8GB DDR4 3200MHz', '512GB SSD M.2 PCIe NVMe', '15.6 inch FHD (1920x1080) IPS', 'Intel Iris Xe Graphics', 'Windows 11 Home', 'Natural Silver', 16990000.00, 13592000.00, 20, 28, '12 tháng', 'products/qlDYDUcLf579bcP8O44N5zy8eWmtTCeQcVWt5vhL.png', 1, 0, 1, NULL, NULL, NULL, '2025-12-24 21:31:29', '2026-02-28 02:40:32'),
(48, 8, 5, 'Acer Aspire 5 A515-58GM', 'acer-aspire-5-a515-58gm', 'ACER-ASP5-I5-16-512-2050', 'Acer Aspire 5 với card đồ họa rời RTX 2050 mang đến khả năng xử lý đồ họa tốt. Phù hợp cho thiết kế và gaming nhẹ.', NULL, 'Intel Core i5-13420H (up to 4.6GHz, 12MB Cache)', '16GB DDR4 3200MHz', '512GB SSD M.2 PCIe NVMe', '15.6 inch FHD (1920x1080) IPS', 'NVIDIA GeForce RTX 2050 4GB GDDR6', 'Windows 11 Home', 'Steel Gray', 19990000.00, 17990000.00, 10, 22, '12 tháng', 'products/fgdvwRn0bGtkid0hs8uJzCwLTsQMoCBSNOml5e6B.jpg', 1, 0, 1, NULL, NULL, NULL, '2025-12-24 21:31:29', '2026-02-28 02:41:38'),
(49, 1, 6, 'MSI GF63 Thin 11UC', 'msi-gf63-thin-11uc', 'MSI-GF63-I5-8-512-3050', 'MSI GF63 Thin là laptop gaming mỏng nhẹ với hiệu năng tốt. Card đồ họa RTX 3050 cho trải nghiệm gaming mượt mà.', NULL, 'Intel Core i5-11400H (up to 4.5GHz, 12MB Cache)', '8GB DDR4 3200MHz', '512GB SSD M.2 PCIe NVMe', '15.6 inch FHD (1920x1080) 144Hz IPS', 'NVIDIA GeForce RTX 3050 4GB GDDR6', 'Windows 11 Home', 'Black', 22990000.00, 19990000.00, 13, 15, '24 tháng', 'products/rtXTSl4hkEtU5vsQCCjPvsGkBPdwiQVEpGyW00Cr.jpg', 1, 1, 0, NULL, NULL, NULL, '2025-12-24 21:31:29', '2026-02-28 02:43:53'),
(50, 8, 6, 'MSI Katana 15 B13VGK', 'msi-katana-15-b13vgk', 'MSI-KAT15-I7-16-1TB-4070', 'MSI Katana 15 với RTX 4070 mang đến hiệu năng gaming đỉnh cao. Thiết kế lấy cảm hứng từ thanh kiếm Samurai.', NULL, 'Intel Core i7-13620H (up to 4.9GHz, 24MB Cache)', '16GB DDR5 4800MHz', '1TB SSD M.2 PCIe NVMe Gen4', '15.6 inch FHD (1920x1080) 144Hz IPS', 'NVIDIA GeForce RTX 4070 8GB GDDR6', 'Windows 11 Home', 'Black', 39990000.00, 36790000.00, 8, 9, '24 tháng', 'products/2HBg1NopE7jqc8JkFh6KcD6fMG2mHu237QO8bM7E.jpg', 1, 1, 1, NULL, NULL, NULL, '2025-12-24 21:31:29', '2026-03-02 04:26:00'),
(51, 8, 1, 'Dell XPS 13 9315', 'dell-xps-13-9315', 'DELL-XPS13-I7-16-512', 'Dell XPS 13 9315 với thiết kế siêu mỏng nhẹ, màn hình InfinityEdge tuyệt đẹp.', NULL, 'Intel Core i7-1250U (up to 4.7GHz)', '16GB LPDDR5 5200MHz', '512GB SSD M.2 PCIe NVMe', '13.4 inch FHD+ InfinityEdge', 'Intel Iris Xe Graphics', 'Windows 11 Home', 'Platinum Silver', 32990000.00, 29990000.00, 9, 12, '24 tháng', 'products/M7iT11Tl6rm7CpUSes09OKVxQQoBIEgX5dAjeF25.jpg', 1, 1, 1, NULL, NULL, NULL, '2025-12-24 21:38:06', '2026-02-28 02:20:36'),
(53, 8, 3, 'Asus ROG Strix G16 G614JV', 'asus-rog-strix-g16-g614jv', 'ASUS-ROG16-I7-16-1TB-4060', 'ROG Strix G16 với màn hình 16 inch QHD 240Hz, RTX 4060 cho gaming đỉnh cao.', NULL, 'Intel Core i7-13650HX (up to 4.9GHz)', '16GB DDR5 4800MHz', '1TB SSD M.2 PCIe NVMe Gen4', '16 inch QHD 240Hz IPS', 'NVIDIA RTX 4060 8GB', 'Windows 11 Home', 'Eclipse Gray', 42990000.00, 39990000.00, 7, 8, '24 tháng', 'products/AGbZ5uOSrJy6IrAINf64ptwpx0klR0L3LzYvz4VA.jpg', 1, 1, 1, NULL, NULL, NULL, '2025-12-24 21:40:58', '2026-03-08 13:13:12'),
(54, 8, 3, 'Asus Zenbook 14 OLED UX3405MA', 'asus-zenbook-14-oled-ux3405ma', 'ASUS-ZEN14-U7-16-512', 'Zenbook 14 OLED với Intel Core Ultra, màn hình OLED 3K tuyệt đẹp.', NULL, 'Intel Core Ultra 7 155H (up to 4.8GHz)', '16GB LPDDR5X 7467MHz', '512GB SSD M.2 PCIe NVMe Gen4', '14 inch 3K OLED 120Hz', 'Intel Arc Graphics', 'Windows 11 Home', 'Ponder Blue', 28990000.00, 26990000.00, 7, 18, '24 tháng', 'products/T0lttaSipMe4UUzgswzVLzkqVF79Mb5OmxTGYlmG.jpg', 1, 1, 1, NULL, NULL, NULL, '2025-12-24 21:40:58', '2026-02-09 04:30:49'),
(55, 8, 4, 'Lenovo Legion 5 Pro 16IRX8', 'lenovo-legion-5-pro-16irx8', 'LEN-LEG5-I7-16-1TB-4060', 'Legion 5 Pro với màn hình 16 inch WQXGA 240Hz, RTX 4060 cho gaming mượt mà.', NULL, 'Intel Core i7-13700HX (up to 5.0GHz)', '16GB DDR5 5600MHz', '1TB SSD M.2 PCIe NVMe Gen4', '16 inch WQXGA 240Hz IPS', 'NVIDIA RTX 4060 8GB', 'Windows 11 Home', 'Onyx Grey', 38990000.00, 35990000.00, 8, 12, '24 tháng', 'products/ub6fPAX2FUlfsh4p5Otzvb8F5a9wZb4e5Sqj7YS6.jpg', 1, 1, 1, NULL, NULL, NULL, '2025-12-24 21:40:58', '2026-03-08 12:57:36'),
(56, 8, 4, 'Lenovo Yoga Slim 7 14IMH9', 'lenovo-yoga-slim-7-14imh9', 'LEN-YOGA7-U7-16-1TB', 'Yoga Slim 7 với Intel Core Ultra, màn hình OLED 2.8K sắc nét.', NULL, 'Intel Core Ultra 7 155H (up to 4.8GHz)', '16GB LPDDR5X 7467MHz', '1TB SSD M.2 PCIe NVMe Gen4', '14 inch 2.8K OLED 90Hz', 'Intel Arc Graphics', 'Windows 11 Home', 'Luna Grey', 29990000.00, 27990000.00, 7, 16, '24 tháng', 'products/OMVTdJRv3cKRmRBIHkxmxbsEzZ1XLujTbgBiPWUK.jpg', 1, 0, 1, NULL, NULL, NULL, '2025-12-24 21:40:58', '2026-02-28 02:10:03'),
(57, 8, 2, 'HP Envy 13-ba1535TU', 'hp-envy-13-ba1535tu', 'HP-ENVY13-I7-16-512', 'HP Envy 13 với thiết kế kim loại cao cấp, màn hình cảm ứng FHD.', NULL, 'Intel Core i7-1165G7 (up to 4.7GHz)', '16GB DDR4 3200MHz', '512GB SSD M.2 PCIe NVMe', '13.3 inch FHD Touch IPS', 'Intel Iris Xe Graphics', 'Windows 11 Home', 'Natural Silver', 24990000.00, 22990000.00, 8, 20, '12 tháng', 'products/31xMI2iVUD2KZYBsgbjgfzv6fKsQiUQZUKSyCm6T.jpg', 1, 0, 0, NULL, NULL, NULL, '2025-12-24 21:40:58', '2026-02-28 02:11:44'),
(58, 8, 2, 'HP Victus 16-r0127TX', 'hp-victus-16-r0127tx', 'HP-VIC16-I5-16-512-4050', 'HP Victus 16 gaming laptop với RTX 4050, màn hình 16.1 inch FHD 144Hz.', NULL, 'Intel Core i5-13500H (up to 4.7GHz)', '16GB DDR4 3200MHz', '512GB SSD M.2 PCIe NVMe', '16.1 inch FHD 144Hz IPS', 'NVIDIA RTX 4050 6GB', 'Windows 11 Home', 'Performance Blue', 26990000.00, 24990000.00, 7, 17, '12 tháng', 'products/FNWkW3Hpp1sF4RWe6RW9e8TlGN0W4oB0tyGhAeS6.jpg', 1, 0, 1, NULL, NULL, NULL, '2025-12-24 21:40:58', '2026-02-28 02:12:52'),
(59, 8, 5, 'Acer Swift 3 SF314-512', 'acer-swift-3-sf314-512', 'ACER-SWIFT3-I5-16-512', 'Acer Swift 3 mỏng nhẹ chỉ 1.2kg, pin lâu dài đến 12 giờ.', NULL, 'Intel Core i5-1240P (up to 4.4GHz)', '16GB LPDDR5 4800MHz', '512GB SSD M.2 PCIe NVMe', '14 inch FHD IPS', 'Intel Iris Xe Graphics', 'Windows 11 Home', 'Silver', 17990000.00, 14392000.00, 20, 22, '12 tháng', 'products/iA7Y8DZ8IeKVKQabBDKAEeEegCMZ8gEuc0oMCK9E.png', 1, 0, 1, NULL, NULL, NULL, '2025-12-24 21:40:58', '2026-03-08 13:10:49'),
(60, 8, 5, 'Acer Nitro 5 AN515-58', 'acer-nitro-5-an515-58', 'ACER-NIT5-I7-16-512-4060', 'Acer Nitro 5 gaming laptop với RTX 4060, màn hình 15.6 inch 165Hz.', NULL, 'Intel Core i7-12650H (up to 4.7GHz)', '16GB DDR4 3200MHz', '512GB SSD M.2 PCIe NVMe', '15.6 inch FHD 165Hz IPS', 'NVIDIA RTX 4060 8GB', 'Windows 11 Home', 'Shale Black', 31990000.00, 28990000.00, 9, 13, '24 tháng', 'products/0DaQoj24QmzKoz0UrDlQlEZPGrVH4W0e3YgzpraL.jpg', 1, 1, 1, NULL, NULL, NULL, '2025-12-24 21:40:58', '2026-02-28 02:16:51'),
(61, 8, 6, 'MSI Prestige 14 Evo A13M', 'msi-prestige-14-evo-a13m', 'MSI-PRE14-I7-16-1TB', 'MSI Prestige 14 Evo với Intel Evo Platform, pin lâu, sạc nhanh.', NULL, 'Intel Core i7-1360P (up to 5.0GHz)', '16GB LPDDR5 5200MHz', '1TB SSD M.2 PCIe NVMe Gen4', '14 inch FHD+ IPS', 'Intel Iris Xe Graphics', 'Windows 11 Pro', 'Urban Silver', 27990000.00, 25990000.00, 7, 11, '24 tháng', 'products/EHb3zxcZ5m8YLllhXmDpk91QrqO2YQy6SdckxQBq.jpg', 1, 0, 1, NULL, NULL, NULL, '2025-12-24 21:40:58', '2026-02-28 02:19:25'),
(62, 7, 4, 'Chuột Gaming Logitech G502 HERO', 'chuot-gaming-logitech-g502-hero', 'ACC-VOQKEU', 'Chuột gaming chuyên nghiệp với 11 nút lập trình được, cảm biến HERO 25K DPI', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1590000.00, 1290000.00, 19, 50, NULL, 'products/e2qIcwccVmHfxXkecRwJzdrrmHCs9QSNJDcorvd7.jpg', 1, 0, 0, NULL, NULL, NULL, '2025-12-28 14:27:04', '2026-02-27 13:57:19'),
(63, 7, 4, 'Bàn phím cơ Keychron K2', 'ban-phim-co-keychron-k2', 'ACC-7HPCDU', 'Bàn phím cơ không dây, hot-swap, tương thích Mac và Windows', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 2590000.00, 2210000.00, 15, 30, NULL, 'products/qI8lWBWMN2qDjTZPadZR4CXdovIHH8SK0YcWuUxl.jpg', 1, 0, 0, NULL, NULL, NULL, '2025-12-28 14:27:04', '2026-02-27 14:03:24'),
(64, 7, 3, 'Tai nghe Gaming HyperX Cloud II', 'tai-nghe-gaming-hyperx-cloud-ii', 'ACC-QU7TXZ', 'Tai nghe gaming 7.1 surround sound, mic khử ồn', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 2290000.00, 1890000.00, 17, 40, NULL, 'products/IfdONySyjsftVn0OgHlWmnZj9UQibpxDBacEQVKL.jpg', 1, 0, 0, NULL, NULL, NULL, '2025-12-28 14:27:04', '2026-02-27 14:02:37'),
(65, 7, 1, 'Balo Laptop 15.6 inch', 'balo-laptop-156-inch', 'ACC-3DVCQX', 'Balo laptop chống sốc, nhiều ngăn, chống nước', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 650000.00, 450000.00, 31, 99, NULL, 'products/soWFqPHXIKJXp6lpEvIqey7nAGahWnI4MmUVttaO.jpg', 1, 0, 0, NULL, NULL, NULL, '2025-12-28 14:27:04', '2026-02-27 14:04:27'),
(66, 7, 3, 'Đế tản nhiệt laptop Cooling Pad', 'de-tan-nhiet-laptop-cooling-pad', 'ACC-ASJ0L6', 'Đế tản nhiệt 4 quạt, điều chỉnh độ cao, LED RGB', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 500000.00, 325000.00, 35, 60, NULL, 'products/4KJwjtJffmHi5RNhFUsHAg2yrXcUdyvKOn4U6vsI.png', 1, 0, 0, NULL, NULL, NULL, '2025-12-28 14:27:04', '2026-02-27 14:05:30'),
(67, 7, 4, 'Hub USB-C 7 in 1', 'hub-usb-c-7-in-1', 'ACC-MKO8FO', 'Hub đa năng: HDMI 4K, USB 3.0, SD/TF card reader, USB-C PD', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 790000.00, 700000.00, 11, 45, NULL, 'products/b04N2iqZC30muN1jWQGFifzYyghg701MX8RCtD7c.jpg', 1, 0, 0, NULL, NULL, NULL, '2025-12-28 14:27:04', '2026-02-27 14:54:49'),
(68, 7, 3, 'Webcam Full HD 1080p', 'webcam-full-hd-1080p', 'ACC-YIJO2T', 'Webcam 1080p 30fps, mic tích hợp, tự động lấy nét', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1190000.00, 890000.00, 25, 35, NULL, 'products/AAgLHTodq09GvFeksXyWPhNq2pXTwTGPDGHu1qpN.jpg', 1, 0, 0, NULL, NULL, NULL, '2025-12-28 14:27:04', '2026-02-28 01:58:48'),
(69, 7, 3, 'Cáp USB-C to HDMI 4K', 'cap-usb-c-to-hdmi-4k', 'ACC-MG88T8', 'Cáp chuyển đổi USB-C sang HDMI, hỗ trợ 4K@60Hz', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 390000.00, 290000.00, 26, 80, NULL, 'products/HiqjshHEyrGeky5e5oBB8D7uUdQXoaTKipeOkmq0.jpg', 1, 0, 0, NULL, NULL, NULL, '2025-12-28 14:27:04', '2026-02-28 01:59:48'),
(70, 7, 8, 'Sạc Laptop 65W USB-C', 'sac-laptop-65w-usb-c', 'ACC-YU23UK', 'Sạc nhanh 65W, tương thích đa thiết bị, an toàn', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 790000.00, 590000.00, 25, 55, NULL, 'products/MJpL6EstNlvnYSmKfSihLwiGaICteX41SFzBTVbR.jpg', 1, 0, 0, NULL, NULL, NULL, '2025-12-28 14:27:04', '2026-02-28 02:06:33'),
(71, 7, 4, 'Lót chuột Gaming XXL', 'lot-chuot-gaming-xxl', 'ACC-T4JYPK', 'Lót chuột siêu lớn 90x40cm, chống nước, viền khâu chắc chắn', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 290000.00, 190000.00, 34, 119, NULL, 'products/ydVQNP8SX4ogR8FMp57Y8AjKtBGv9om7nzRDhz8U.jpg', 1, 0, 0, NULL, NULL, NULL, '2025-12-28 14:27:04', '2026-03-02 04:17:58'),
(72, 5, 9, 'Corsair Vengeance RGB Pro 16GB (2x8GB) DDR4 3200MHz', 'corsair-vengeance-rgb-pro-16gb-2x8gb-ddr4-3200mhz', 'RAM-COR-9174', 'RAM Corsair Vengeance RGB Pro với đèn LED RGB động, tản nhiệt nhôm cao cấp, tốc độ 3200MHz cho hiệu suất vượt trội.', NULL, NULL, '16GB (2x8GB)', 'DDR4 3200MHz', NULL, NULL, NULL, NULL, 1890000.00, 1690000.00, 11, 25, NULL, 'products/uXoQ03DcgATePxuX04zsuFacVTzOHxfMNL3IPwpF.png', 1, 1, 1, NULL, NULL, NULL, '2025-12-29 08:05:37', '2026-02-27 13:50:31'),
(73, 5, 10, 'Kingston Fury Beast 32GB (2x16GB) DDR4 3600MHz RGB', 'kingston-fury-beast-32gb-2x16gb-ddr4-3600mhz-rgb', 'RAM-KIN-6835', 'Kingston Fury Beast DDR4 RGB với hiệu suất cao, đèn LED RGB tùy chỉnh, tương thích Intel XMP và AMD Ryzen.', NULL, NULL, '32GB (2x16GB)', 'DDR4 3600MHz', NULL, NULL, NULL, NULL, 3290000.00, 2990000.00, 9, 18, NULL, 'products/t8IUnECbscUauk0E8dIlA9kxw9yUrnhJ5J7izXm0.jpg', 1, 0, 1, NULL, NULL, NULL, '2025-12-29 08:05:37', '2026-02-27 13:51:37'),
(74, 5, 11, 'G.Skill Trident Z5 RGB 32GB (2x16GB) DDR5 6000MHz', 'gskill-trident-z5-rgb-32gb-2x16gb-ddr5-6000mhz', 'RAM-GSK-1555', 'RAM DDR5 thế hệ mới nhất từ G.Skill với tốc độ 6000MHz, đèn LED RGB đa vùng, tản nhiệt nhôm cao cấp.', NULL, NULL, '32GB (2x16GB)', 'DDR5 6000MHz', NULL, NULL, NULL, NULL, 5490000.00, 4990000.00, 9, 11, NULL, 'products/mhZNNr1b1WyTX4gqlTWh8IIw2S9w2QFtLP7NsuSc.png', 1, 1, 0, NULL, NULL, NULL, '2025-12-29 08:05:37', '2026-02-27 13:53:12'),
(75, 5, 12, 'Crucial Ballistix 16GB (2x8GB) DDR4 3200MHz', 'crucial-ballistix-16gb-2x8gb-ddr4-3200mhz', 'RAM-CRU-5586', 'RAM Crucial Ballistix hiệu suất cao, thiết kế tản nhiệt tối ưu, tương thích tốt với các nền tảng AMD và Intel.', NULL, NULL, '16GB (2x8GB)', 'DDR4 3200MHz', NULL, NULL, NULL, NULL, 1590000.00, NULL, 0, 30, NULL, 'products/GcczJN3vOPfgwxH69GmCQJBvQ4C7wIQ2s8r1p5lo.jpg', 1, 1, 0, NULL, NULL, NULL, '2025-12-29 08:05:37', '2026-02-27 13:54:17'),
(76, 5, 10, 'Kingston Fury Impact 32GB (2x16GB) DDR4 3200MHz SODIMM', 'kingston-fury-impact-32gb-2x16gb-ddr4-3200mhz-sodimm', 'RAM-KIN-7454', 'RAM laptop Kingston Fury Impact DDR4 SODIMM, hiệu suất cao cho gaming laptop và workstation, plug-and-play.', NULL, NULL, '32GB (2x16GB)', 'DDR4 3200MHz SODIMM', NULL, NULL, NULL, NULL, 2990000.00, 2690000.00, 10, 20, NULL, 'products/5EpUAaTaYFB6hepjhrKm4plYdEidfSxlVZxRWP8m.jpg', 1, 0, 1, NULL, NULL, NULL, '2025-12-29 08:05:37', '2026-02-27 13:56:19'),
(77, 6, 13, 'Samsung 980 PRO 1TB NVMe M.2 PCIe Gen 4.0', 'samsung-980-pro-1tb-nvme-m2-pcie-gen-40', 'SSD-SAM-6792', 'SSD Samsung 980 PRO với tốc độ đọc/ghi lên đến 7000/5000 MB/s, công nghệ V-NAND, hỗ trợ PCIe Gen 4.0 cho hiệu suất tối đa.', NULL, 'PCIe Gen 4.0 x4', NULL, '1TB NVMe M.2', NULL, NULL, NULL, NULL, 3290000.00, 2890000.00, 12, 30, NULL, 'products/LWAKoXrt9V9fXeYSvxDUu7j8tk2TUkr6WUsGgqMD.jpg', 1, 1, 1, NULL, NULL, NULL, '2025-12-29 08:07:45', '2026-02-09 03:51:54'),
(78, 6, 14, 'WD Black SN850X 2TB NVMe M.2 PCIe Gen 4.0', 'wd-black-sn850x-2tb-nvme-m2-pcie-gen-40', 'SSD-WES-8018', 'WD Black SN850X gaming SSD với tốc độ cực nhanh 7300 MB/s, tản nhiệt tích hợp, tối ưu cho gaming và content creation.', NULL, 'PCIe Gen 4.0 x4', NULL, '2TB NVMe M.2', NULL, NULL, NULL, NULL, 5990000.00, 5490000.00, 8, 20, NULL, 'products/irK832f8hg5LOh6gRIqG8rGaPFY00b94eOISJu8Q.jpg', 1, 0, 1, NULL, NULL, NULL, '2025-12-29 08:07:45', '2026-02-09 04:28:44'),
(79, 6, 10, 'Kingston NV2 500GB NVMe M.2 PCIe Gen 4.0', 'kingston-nv2-500gb-nvme-m2-pcie-gen-40', 'SSD-KIN-4364', 'SSD Kingston NV2 giá rẻ với hiệu suất tốt, tốc độ đọc/ghi 3500/2100 MB/s, phù hợp nâng cấp laptop và PC.', NULL, 'PCIe Gen 4.0 x4', NULL, '500GB NVMe M.2', NULL, NULL, NULL, NULL, 1190000.00, 990000.00, 17, 45, NULL, 'products/df5kbIK2Dw9V2FT2Wa6AUjUNSnnSI1Fz5gAsGmM0.jpg', 1, 0, 0, NULL, NULL, NULL, '2025-12-29 08:07:45', '2026-02-27 13:48:43'),
(80, 6, 12, 'Crucial P3 Plus 1TB NVMe M.2 PCIe Gen 4.0', 'crucial-p3-plus-1tb-nvme-m2-pcie-gen-40', 'SSD-CRU-9963', 'Crucial P3 Plus với tốc độ đọc lên đến 5000 MB/s, công nghệ Micron 3D NAND, tiết kiệm năng lượng cho laptop.', NULL, 'PCIe Gen 4.0 x4', NULL, '1TB NVMe M.2', NULL, NULL, NULL, NULL, 2290000.00, NULL, 0, 34, NULL, 'products/L9a9cufKJUxSpKfVcQGAhtKLf5z8CXG3Pq7qLc1g.jpg', 1, 1, 1, NULL, NULL, NULL, '2025-12-29 08:07:45', '2026-02-28 01:49:00'),
(81, 6, 15, 'Seagate FireCuda 530 2TB NVMe M.2 PCIe Gen 4.0', 'seagate-firecuda-530-2tb-nvme-m2-pcie-gen-40', 'SSD-SEA-1297', 'Seagate FireCuda 530 gaming SSD tốc độ 7300/6900 MB/s, tản nhiệt cao cấp, bảo hành 5 năm, lý tưởng cho PS5 và gaming PC.', NULL, 'PCIe Gen 4.0 x4', NULL, '2TB NVMe M.2', NULL, NULL, NULL, 'xám, bạc, trắng', 6490000.00, 5990000.00, 8, 14, NULL, 'products/1s8hETRQUVpTSCkSChXJNJsP2J1maYaDmALuWUvg.jpg', 1, 1, 0, NULL, NULL, NULL, '2025-12-29 08:07:45', '2026-02-28 01:52:19'),
(82, 1, 5, 'Laptop Acer Nitro V 16 ProPanel ANV16-41-R6ZY NH.QP2SV.002', 'laptop-acer-nitro-v-16-propanel-anv16-41-r6zy-nhqp2sv002', 'SSD-SAM-6890', 'Laptop Acer Nitro V 16 ProPanel ANV16-41-R6ZY NH.QP2SV.002 là chiếc laptop gaming tầm trung của hãng Acer cân bằng tốt giữa hiệu năng, khả năng nâng cấp và chất lượng hiển thị. Sở hữu màn hình 16 inch chuẩn màu 100% sRGB, tần số quét 165Hz, vi xử lý AMD Ryzen™ 5 8645HS cùng GPU RTX 3050 6GB, chiếc laptop này mang đến trải nghiệm mượt mà cả trong game lẫn sáng tạo', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'Black', 30990000.00, 26590000.00, 14, 20, '12 tháng', 'products/fmTVXUDGclu6iY1dHBc4bnoRFtfhFmPcRHk6mSXV.jpg', 1, 0, 1, NULL, NULL, NULL, '2026-02-28 05:39:57', '2026-02-28 05:39:57'),
(83, 7, 1, 'Bàn phím cơ gaming E-Dra EK375v2 Alpha Linear switch', 'ban-phim-co-gaming-e-dra-ek375v2-alpha-linear-switch', 'E-DRA Linear Custom Switch', 'có dây', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 750000.00, 650000.00, 13, 20, '24 tháng', 'products/SVZhHlirTGaJL1u4X72kvO824CCHzsXZWMskUS7P.jpg', 1, 0, 0, NULL, NULL, NULL, '2026-03-01 05:44:07', '2026-03-01 05:44:07'),
(84, 7, 3, 'Bàn phím Asus ROG Strix Scope II 96 Wireless ROG NX Snow Switch', 'ban-phim-asus-rog-strix-scope-ii-96-wireless-rog-nx-snow-switch', 'Aura sync', 'Thiết kế thu gọn tối đa với bàn phím 96%,màu sắc LED đồng bộ với nhiều thiết bị', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 4990000.00, 3590000.00, 28, 20, '12 tháng', 'products/re8w3SvE8oh90jjD4Dn8UAjpXqdkh1N2Q8VVbTLA.png', 1, 0, 0, NULL, NULL, NULL, '2026-03-01 05:48:46', '2026-03-01 05:48:46'),
(85, 7, 2, 'Bàn phím có dây Razer Huntsman V3 Pro Tenkeyless Counter-Strike 2 Edition', 'ban-phim-co-day-razer-huntsman-v3-pro-tenkeyless-counter-strike-2-edition', 'Razer™ Analog Optical Switch Gen-2', 'Bàn phím Razer Huntsman V3 Pro Tenkeyless Counter‑Strike 2 Edition là bàn phím cơ esports cao cấp với thiết kế TKL gọn gàng, phù hợp cho game thủ thi đấu', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 6990000.00, 6590000.00, 6, 20, '24 tháng', 'products/2PvLeggPg0aVebB71JYSS4qytxGEm0emRBBqGWGM.png', 1, 0, 0, NULL, NULL, NULL, '2026-03-01 05:52:33', '2026-03-01 05:52:33'),
(86, 7, 6, 'Bàn phím MSI FORGE TKL WIRELESS MLG EDITION', 'ban-phim-msi-forge-tkl-wireless-mlg-edition', 'Loại Switch thuộc thương hiệu', 'bàn phím gaming xịn xò', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 3190000.00, 2190000.00, 31, 20, '24 tháng', 'products/8AhfFyE8WqwrwPBwBG12Sh3Hw7YIIcf3rIg9EGeo.png', 1, 0, 0, NULL, NULL, NULL, '2026-03-01 05:55:41', '2026-03-01 05:55:41'),
(87, 7, 3, 'Chuột ASUS P722 ROG KERIS II Origin WL Black', 'chuot-asus-p722-rog-keris-ii-origin-wl-black', 'Không dây 2.4Ghz', 'Không LED lên đến 192 giờ, có LED lên đến 91 giờ', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 3900000.00, 3500000.00, 10, 20, NULL, 'products/yc84cqLYLmrzpZgoti5yiBR2iid37ehmWgb4hwA3.png', 1, 0, 0, NULL, NULL, NULL, '2026-03-01 05:58:33', '2026-03-01 05:58:33'),
(88, 7, 1, 'Chuột Razer Basilisk V3', 'chuot-razer-basilisk-v3', 'Có dây USB', 'RGB 16.8 triệu màu', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 990000.00, 750000.00, 24, 20, NULL, 'products/TWjVFdviDmq3RtgBUwaEYGk074ItducoNYT70XCs.png', 1, 0, 0, NULL, NULL, NULL, '2026-03-01 06:00:40', '2026-03-01 06:00:40'),
(89, 7, 2, 'Chuột Logitech G502 X Plus LightSpeed White', 'chuot-logitech-g502-x-plus-lightspeed-white', 'USB-C to USB-A', 'RGB 16.8 triệu màu', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 3890000.00, 3100000.00, 20, 20, NULL, 'products/WFw0wDhUV3xLNcKkmSKvYKTe7mMIoefpGhZoY3fb.png', 1, 0, 0, NULL, NULL, NULL, '2026-03-01 06:04:32', '2026-03-01 06:04:32'),
(90, 3, 1, 'Dell Precision 15 5560', 'dell-precision-15-5560', 'Core i7-11800H', 'Dell Precision 5560 thuộc dòng máy trạm của laptop Dell cao cấp nên được trang bị một cấu hình rất mạnh. Máy sở hữu bộ vi xử lý intel thế hệ 11 mới nhất, với hai loại chip xử lý CPU Core i7 và Core i9 tiên tiến. Với Intel Tiger Lake giúp nâng cấp khả năng đồ họa của máy tối ưu. Đồng thời hỗ trợ nâng cao các tác vụ AI khi kết hợp với nhân xử lý chuyên dụng được cài đặt trong máy.', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'Black', 20900000.00, 18990000.00, 9, 10, '12 tháng', 'products/CH1AQXNmSRyitdwJmjgdEuOJGG8MSbx0vsMpWe9a.jpg', 1, 0, 1, NULL, NULL, NULL, '2026-03-01 06:10:42', '2026-03-01 06:10:42'),
(91, 7, 1, 'Tai nghe Razer Barracuda X Chroma Phantom White Edition', 'tai-nghe-razer-barracuda-x-chroma-phantom-white-edition', 'Over-ear', 'pin 30 giờ', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 3990000.00, 2990000.00, 25, 15, '24 tháng', 'products/o2Y2pS1ZzDtLIL3cZRPSzRgKDYD9jcxcFkdzRwwR.jpg', 1, 0, 0, NULL, NULL, NULL, '2026-03-01 06:16:49', '2026-03-01 06:16:49'),
(92, 7, 4, 'Tai nghe Gaming Logitech G733 LIGHTSPEED Wireless 7.1 RGB', 'tai-nghe-gaming-logitech-g733-lightspeed-wireless-71-rgb', 'LIGHTSPEED không dây qua USB', 'Thời gian sử dụng pin cao lên đến 29h đồng hồ', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 3590000.00, 3100000.00, 14, 15, '12 tháng', 'products/csrE7xuZIGMEDUWtzegB1iK245sOrlyVXkSHca5m.jpg', 1, 0, 0, NULL, NULL, NULL, '2026-03-01 06:20:04', '2026-03-01 06:20:04'),
(93, 7, 6, 'Tai nghe gaming có dây Dareu EH925L', 'tai-nghe-gaming-co-day-dareu-eh925l', 'DareU-108B', 'Tai nghe Dareu EH925L được trang bị công nghệ âm thanh giả lập 7.1, cho phép người dùng cảm nhận âm thanh vòm sống động và chân thực', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 799000.00, 699000.00, 13, 15, '12 tháng', 'products/MBqch3SFiHNCbhYKCIoGzvM1doR25edSzIkJmlnX.jpg', 1, 0, 0, NULL, NULL, NULL, '2026-03-01 06:22:21', '2026-03-01 06:22:21'),
(94, 7, 5, 'Đế tản nhiệt Laptop COOLCOLD 17inch 5FAN RGB màu đen 13/K44', 'de-tan-nhiet-laptop-coolcold-17inch-5fan-rgb-mau-den-13k44', 'CoolCold', 'Phù hợp với game thủ, nhân viên văn phòng, sinh viên ngành công nghệ', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 799000.00, 599000.00, 25, 15, '12 tháng', 'products/5O9mcscmt32dr9R3jAYDukb1NijwRe0ECGnMZpZq.jpg', 1, 0, 0, NULL, NULL, NULL, '2026-03-07 13:46:10', '2026-03-07 13:46:10'),
(95, 7, 6, 'Đế tản nhiệt Laptop GIVECOOL S608 8 Fan LED', 'de-tan-nhiet-laptop-givecool-s608-8-fan-led', 'GIVECOOL', 'tối ưu giúp kiểm soát nhiệt độ, tăng hiệu quả vận hành và kéo dài tuổi thọ thiết bị', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 599000.00, 499000.00, 17, 15, '24 tháng', 'products/ReZwQTLpYoBV9ztAR9X2R70LItNFVSEkkuRe5F3o.jpg', 1, 0, 0, NULL, NULL, NULL, '2026-03-07 13:48:14', '2026-03-07 13:48:14'),
(96, 3, 1, 'Laptop Đồ họa ConceptD 7 Ezel Pro CC715-91P-X8CX', 'laptop-do-hoa-conceptd-7-ezel-pro-cc715-91p-x8cx', 'ConceptD 7 Ezel Pro CC715-91P-X8CX', 'Sở hữu những tính năng ưu việt từ ConceptD 7 Ezel hoàn toàn có thể đáp ứng được, ConceptD 7 Ezel bao gồm Intel® i7 10875H và NVIDIA® RTX2060 6G với Max-Q Design, the ConceptD 7 Ezel PANTONE® Validated hiển thị chuẩn 4K UHD, việc lên ý tưởng và thiết kế của những nhà sáng tạo không còn gặp khó khắn. đặc biệt đối với các nghệ sĩ 3D.', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'Natural Silver', 161000000.00, 151000000.00, 6, 13, '24 tháng', 'products/7Zg2BtfT8QngMPACqkFcDWTgbN7X9tFoB4ZxBqxW.png', 1, 0, 0, NULL, NULL, NULL, '2026-03-07 13:55:43', '2026-03-07 15:10:54'),
(97, 3, 2, 'Laptop Workstation HP Zbook 15 G5 3AX12AV', 'laptop-workstation-hp-zbook-15-g5-3ax12av', 'Workstation Zbook 15 G5', 'HP ZBook 15 G5-3AX12AV giúp xử lý nhiều công việc hơn cùng một lúc với bộ xử lý Intel đa nhân thế hệ mới nhất được thiết kế để xử lý các ứng dụng phức tạp, đa luồng như Adobe Premier Pro và tốc độ lõi nhanh và tăng tốc với Autodesk 3ds Max. Kết xuất hình ảnh và thiết kế quang học nhanh chóng với đồ họa được chứng nhận NVIDIA Quadro - được tối ưu hóa cho sự ổn định và hiệu suất cao nhất với các ứng dụng phần mềm chuyên nghiệp.', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'bạc', 60000000.00, 45990000.00, 23, 15, '24 tháng', 'products/fZvtk2KiiHjiYI0jDAX5Gw8LqsPu7bC4plOnOz9V.png', 1, 0, 0, NULL, NULL, NULL, '2026-03-07 13:57:52', '2026-03-07 13:57:52'),
(98, 3, 8, 'Laptop LG Gram 360 14T90R-G.AH55A5', 'laptop-lg-gram-360-14t90r-gah55a5', '512GB NVMe SSD', 'LG gram 2in1 có thể thay đổi góc độ trình chiếu nhờ bản lề 360 độ.', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'xám', 35000000.00, 29990000.00, 14, 15, '12 tháng', 'products/bPNutQ68D5swuFo2s7Jgl9b2K2pv3oR55Zh9UXh9.png', 1, 0, 0, NULL, NULL, NULL, '2026-03-07 18:45:11', '2026-03-07 18:45:11'),
(99, 3, 5, 'Laptop Acer Predator Triton 14 AI PT14-52T-99TU', 'laptop-acer-predator-triton-14-ai-pt14-52t-99tu', 'Intel Core Ultra 9 288V', 'Trong kỷ nguyên công nghệ bùng nổ, ranh giới giữa một cỗ máy chơi game đơn thuần và một trạm làm việc sáng tạo đang dần bị xóa nhòa. Laptop Acer Predator Triton 14 AI PT14-52T-99TU (NH.U0GSV.001) xuất hiện như một minh chứng hùng hồn cho sự giao thoa hoàn hảo đó. Đây không chỉ là \"vũ khí hạng nặng\" dành cho các game thủ chuyên nghiệp muốn thống trị đấu trường ảo, mà còn là công cụ đắc lực cho các nhà sáng tạo nội dung, kiến trúc sư hay lập trình viên AI cần hiệu năng xử lý vượt trội. Với thiết kế tinh xảo cùng sức mạnh phần cứng tân tiến, sản phẩm này hứa hẹn tái định nghĩa trải nghiệm di động của người dùng sành sỏi.', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'Black', 95000000.00, 85990000.00, 9, 15, '24 tháng', 'products/kAXotG7vkWTbI4ZD73XbE2fH7VzoMpXjxzglejij.jpg', 1, 0, 0, NULL, NULL, NULL, '2026-03-07 18:47:30', '2026-03-07 18:47:30'),
(100, 1, 5, 'Laptop Acer Nitro Lite NL16-71G-56WQ', 'laptop-acer-nitro-lite-nl16-71g-56wq', 'CPU Intel Core i5-13420H', 'Acer Nitro Lite NL16-71G-56WQ (NH.D59SV.001) là mẫu laptop gaming thế hệ mới nổi bật với thiết kế mỏng nhẹ, màu trắng ngọc trai trẻ trung và cấu hình mạnh mẽ chuẩn gaming. Sản phẩm phù hợp cho game thủ, sinh viên công nghệ, người sáng tạo nội dung hoặc bất kỳ ai cần một thiết bị đa năng, bền bỉ cho cả chơi game lẫn làm việc, học tập.', NULL, 'Intel® Core™ i5-13420H Processor', '16GB DDR5 4800MHz (8GB onboard + 8GB rời)', '512GB SSD PCIe NVMe', '16inch FHD+, IPS, 165Hz, 300nits, 45% NTSC Acer ComfyView™ LED-backlit TFT LCD', 'NVIDIA® GeForce® RTX™ 3050 6GB GDDR6', 'Windows 11', 'Natural Silver', 25000000.00, 22350000.00, 11, 15, '12 tháng', 'products/WjF3LomJRxMaW8GKG7zab6VZyvL2RpT0HHZsywf3.jpg', 1, 0, 0, NULL, NULL, NULL, '2026-03-07 18:51:38', '2026-03-07 18:53:19'),
(101, 1, 5, 'Laptop Acer Nitro V 16S AI AN16S-61-R193', 'laptop-acer-nitro-v-16s-ai-an16s-61-r193', 'AMD Ryzen AI 9 365', 'phù hợp chơi game, học tập và làm việc đồ họa – sáng tạo nội dung.', NULL, 'AMD Ryzen™ AI 9 365 Processor (Up to 50 TOPS)', '16GB DDR5 5600MHz (1x16GB)', '512GB SSD PCIe NVMe', '16.0 inch 2K+, IPS, 180Hz, 100% sRGB, 400nits, 16:10, Non-touch', 'NVIDIA® GeForce® RTX™ 5070 8GB GDDR7 (792 AI TOPS)', 'Windows 11', 'đen', 55000000.00, 45550000.00, 17, 15, '24 tháng', 'products/T3tLboOKR9uGHvwKvZWa6D7s5W4a0bcE82dbXxCX.jpg', 1, 0, 0, NULL, NULL, NULL, '2026-03-07 18:56:59', '2026-03-07 18:58:38'),
(102, 1, 6, 'Laptop MSI Thin 15 (B13UC-2044VN)', 'laptop-msi-thin-15-b13uc-2044vn', 'CPU Intel Core i7-13620H (24MB, Up to 4.90GHz)', 'Laptop MSI Thin 15 (B13UC-2044VN) là mẫu laptop gaming tầm trung nổi bật với thiết kế mỏng nhẹ, hiệu năng mạnh mẽ và màn hình tần số quét cao. Sản phẩm phù hợp cho game thủ, sinh viên công nghệ, người làm đồ họa và những ai cần một thiết bị đa năng phục vụ tốt cả công việc lẫn giải trí.', NULL, 'Intel® Core™ i7-13620H Processor', '16GB DDR4 3200MHz (2x8GB)', '512GB SSD NVMe PCIe Gen4x4', '15.6Inch FHD IPS 144Hz 45%NTSC', 'NVIDIA® GeForce RTX™ 3050 4GB GDDR6 + Intel® UHD Graphics', 'Windows 11', 'đen', 25000000.00, 22500000.00, 10, 15, '12 tháng', 'products/LDKzJ873KnbSNSkseKsNrap0QVByGQd7IE7Qybyq.jpg', 1, 0, 0, NULL, NULL, NULL, '2026-03-07 19:01:15', '2026-03-07 19:02:19'),
(103, 1, 2, 'Laptop HP Gaming Omen 16-ah0212TX', 'laptop-hp-gaming-omen-16-ah0212tx', 'Intel® Core™ Ultra 9 275HX', 'Laptop HP Gaming Omen 16-ah0212TX C1WR1PA là một laptop gaming siêu phẩm công nghệ được chế tạo để đáp ứng mọi yêu cầu khắt khe nhất từ những game thủ chuyên nghiệp, nhà sáng tạo nội dung, cho đến các kỹ sư công nghệ cao. Sở hữu những linh kiện hàng đầu, hứa hẹn mang lại một trải nghiệm chưa từng có, vượt xa mọi giới hạn về tốc độ, đồ họa và khả năng xử lý.', NULL, NULL, '64GB DDR5 5600MHz', '2TB PCIe® Gen4 NVMe™ Performance M.2 SSD', '16 inch 2.5K (2560 x 1600) OLED UWVA, 240Hz, VRR', 'NVIDIA® GeForce RTX™ 5090 24GB GDDR7 AI TOPs: 1.824 AI TOPs', 'Windows 11', 'đen', 139000000.00, 129000000.00, 7, 15, '24 tháng', 'products/T6DW8UHyFJAaeNYGEO0YCKUDSunzjsvTsKIGCheh.jpg', 1, 0, 0, NULL, NULL, NULL, '2026-03-07 19:05:38', '2026-03-07 19:07:20'),
(107, 1, 5, 'Laptop Acer Predator Triton 14 AI PT14-52T-99TU (NH.U0GSV.001)', 'laptop-acer-predator-triton-14-ai-pt14-52t-99tu-nhu0gsv001', 'Intel® Core™ Ultra 9 288V Processor (48 TOPS NPU)', 'máy tính chơi game', NULL, 'Intel® Core™ Ultra 9 288V Processor (48 TOPS NPU)', '32GB LPDDR5X Up to 8533MHz onboard', '2TB SSD PCIe NVMe SED', '14.5 inch 2.8K, OLED, 120Hz, 400nits, 100% DCI-P3, Acer CineCrystal, 16:10, Touch', 'NVIDIA® GeForce RTX™ 5070 8GB GDDR7 (798 AI TOPS)', 'Windows 11', 'đen', 86000000.00, 76000000.00, 12, 15, '24 tháng', 'products/0TANGdOfUSNnkQhFpO58hZEaCE9QKdMQSuqZnhtR.jpg', 1, 0, 0, NULL, NULL, NULL, '2026-03-07 19:13:23', '2026-03-07 19:14:43'),
(108, 7, 9, 'Loa vi tính Microlab G100BT', 'loa-vi-tinh-microlab-g100bt', 'Microlab', 'Hệ thống loa 2.1 của Loa Bluetooth Microlab G100BT/2.1 sẽ đem lại chất lượng âm thanh đỉnh cao. Sẽ không nằm trong việc nghe nhạc thông thường, giờ đây bạn có thể chơi game, xem phim một cách sống động như thật', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 650000.00, 550000.00, 15, 15, NULL, 'products/5B5GxkdZcX1VitHUKQDT3LDyLGZdKHxEFwRVmdcJ.jpg', 1, 0, 0, NULL, NULL, NULL, '2026-03-07 19:20:47', '2026-03-07 19:20:47'),
(109, 7, 12, 'Loa Microlab B27 2.0', 'loa-microlab-b27-20', 'USB', 'loa âm thanh chất lượng cao', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 350000.00, 300000.00, 14, 13, NULL, 'products/YVK5Yjmnv5uexs4vb9NoHZPHf8bBGkVHzeipStYY.jpg', 1, 0, 0, NULL, NULL, NULL, '2026-03-07 19:23:59', '2026-03-08 13:43:47');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `product_images`
--

CREATE TABLE `product_images` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `product_id` bigint(20) UNSIGNED NOT NULL,
  `image_path` varchar(255) NOT NULL,
  `sort_order` int(11) NOT NULL DEFAULT 0,
  `is_primary` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `product_images`
--

INSERT INTO `product_images` (`id`, `product_id`, `image_path`, `sort_order`, `is_primary`, `created_at`, `updated_at`) VALUES
(1, 53, 'products/eKxsmhkzXrLge9evfFag7q9mYgAWWHYARIfbpO4f.jpg', 0, 0, '2025-12-25 20:04:46', '2025-12-25 20:04:46'),
(3, 77, 'products/3KjvITcreKxFvMXP27x6tRHAXkMyoJzdIW0Eljmu.jpg', 0, 0, '2026-02-09 04:07:05', '2026-02-09 04:07:05'),
(4, 78, 'products/1CIyyFnCytyZ3l2VMCzPmCBhuyNLQCtQeYI0idm2.jpg', 0, 0, '2026-02-09 04:29:32', '2026-02-09 04:29:32'),
(5, 80, 'products/UKy0LW1Botu5mhrkCtEYOXdtkxiQBwCCDdNayXjN.jpg', 0, 0, '2026-02-28 01:49:00', '2026-02-28 01:49:00'),
(6, 81, 'products/8WmzEXGsuq4N1nJRMd34zpSDBIWw1qhMt95E6kB9.jpg', 0, 0, '2026-02-28 01:52:19', '2026-02-28 01:52:19'),
(7, 68, 'products/RmCrRGosi6k27Xov7WASbQoUlhopQHJXlxJ1APT1.jpg', 0, 0, '2026-02-28 01:58:48', '2026-02-28 01:58:48'),
(8, 69, 'products/cH95F8tMpwI1iBBudxuw017wUmNXsKal75W9gGk8.jpg', 0, 0, '2026-02-28 01:59:48', '2026-02-28 01:59:48'),
(9, 70, 'products/Hl8pxDf66m1aWAGClqxBYpufJEqjdLLVE8D2DMpF.jpg', 0, 0, '2026-02-28 02:06:33', '2026-02-28 02:06:33'),
(10, 71, 'products/yHySm0It3KrFGEjbRpeMZ9CgtSl1Op3vcL9eqXm1.jpg', 0, 0, '2026-02-28 02:08:15', '2026-02-28 02:08:15'),
(11, 56, 'products/uT2d7djU9k51cvC2XcmcMyFuDXy3GZsDU0shBhao.jpg', 0, 0, '2026-02-28 02:10:03', '2026-02-28 02:10:03'),
(12, 57, 'products/zrHKYTqYcw3NEWlDTvGqBlYiFRWBIHFCle8k2zEz.jpg', 0, 0, '2026-02-28 02:11:44', '2026-02-28 02:11:44'),
(13, 58, 'products/LqMNicssbzqWAuCFBWPxWe5AymR5Ieg9uB8XDvKH.jpg', 0, 0, '2026-02-28 02:12:52', '2026-02-28 02:12:52'),
(14, 59, 'products/VlM5C2Ve1vLvI2Ji3nR4SY3GLxmf2JVHDc0xrm2M.jpg', 0, 0, '2026-02-28 02:15:25', '2026-02-28 02:15:25'),
(15, 60, 'products/Tlb4kUswEkeS4IxQPiEfckq0MpuHi15tqFyfW2v0.png', 0, 0, '2026-02-28 02:16:51', '2026-02-28 02:16:51'),
(16, 65, 'products/WEA2c9MYwJnrujMwO02BO06rY8qIeGLdhbdejPWX.jpg', 0, 0, '2026-02-28 02:17:57', '2026-02-28 02:17:57'),
(17, 61, 'products/lrbYgpqrWtdNHreCXqF3ubAe2p4h36x7hn8g8grR.jpg', 0, 0, '2026-02-28 02:19:25', '2026-02-28 02:19:25'),
(18, 51, 'products/k8W9Rke2qsGNdnd7mZy7JfktQLRPbMChNAsBqB4L.jpg', 0, 0, '2026-02-28 02:20:36', '2026-02-28 02:20:36'),
(19, 41, 'products/DbnokcFm9v1HRdoaMEhiutldVUZXuQ4lK2dDpNQF.jpg', 0, 0, '2026-02-28 02:21:46', '2026-02-28 02:21:46'),
(20, 42, 'products/K9jSZjuyTFcZX2AixIFB4lBk4ot0iwGidGjbWVzh.jpg', 0, 0, '2026-02-28 02:23:47', '2026-02-28 02:23:47'),
(21, 43, 'products/wOhcmeAO5rjEaRBLMxJcu0NCQUuKE9BHwOHkuQZ3.jpg', 0, 0, '2026-02-28 02:32:32', '2026-02-28 02:32:32'),
(22, 44, 'products/kUKYoEfNXuQcBZVFt8Uo12M2JXB3uDGQO3PF9j90.jpg', 0, 0, '2026-02-28 02:33:53', '2026-02-28 02:33:53'),
(23, 45, 'products/NrzlsCLKbNSGVV4vGjDOrC5lByWFmNisGg3p6AUz.jpg', 0, 0, '2026-02-28 02:35:58', '2026-02-28 02:35:58'),
(24, 46, 'products/dvNoILp3uA2bmMm3qLLXkaQM9iJSXkD6h4K7AJ3B.jpg', 0, 0, '2026-02-28 02:38:39', '2026-02-28 02:38:39'),
(25, 47, 'products/23rjHHpn7LbDAzkwvnnNmVWahvnJBmZBiZkgSwF7.jpg', 0, 0, '2026-02-28 02:40:32', '2026-02-28 02:40:32'),
(26, 48, 'products/MUmkIHa9nk7qik3FpCkrcbF5cOoKl4RbFFn3eLsj.jpg', 0, 0, '2026-02-28 02:41:38', '2026-02-28 02:41:38'),
(27, 49, 'products/wjGkVZ32IySR2NCQXddbYF4l6xN2sZJcvyFdYwTP.png', 0, 0, '2026-02-28 02:43:32', '2026-02-28 02:43:32'),
(28, 50, 'products/QbxFSVRYp0rb7gKLM5BstqtP6WrnH9RbRk4oSbt4.jpg', 0, 0, '2026-02-28 02:48:54', '2026-02-28 02:48:54'),
(29, 66, 'products/X3fuUqJvyUTi5VNevxOIILGfFZA4Rtn6uOxsDIbb.jpg', 0, 0, '2026-02-28 02:55:51', '2026-02-28 02:55:51');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `product_variants`
--

CREATE TABLE `product_variants` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `product_id` bigint(20) UNSIGNED NOT NULL,
  `color_name` varchar(255) NOT NULL,
  `color_code` varchar(255) DEFAULT NULL,
  `main_image` varchar(255) DEFAULT NULL,
  `price` decimal(15,2) DEFAULT NULL,
  `sale_price` decimal(15,2) DEFAULT NULL,
  `stock` int(11) NOT NULL DEFAULT 0,
  `sku` varchar(255) DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `product_variants`
--

INSERT INTO `product_variants` (`id`, `product_id`, `color_name`, `color_code`, `main_image`, `price`, `sale_price`, `stock`, `sku`, `is_active`, `created_at`, `updated_at`) VALUES
(5, 81, 'Xám', '#9ca3af', NULL, NULL, NULL, 8, 'SSD-SEA-1297-XAM-815', 1, '2026-01-10 11:04:47', '2026-02-28 01:52:19'),
(7, 53, 'Xám', '#9ca3af', NULL, NULL, NULL, 8, 'ASUS-ROG16-I7-16-1TB-4060-XAM-772', 1, '2026-01-10 11:30:25', '2026-01-10 13:53:54'),
(8, 53, 'Trắng', '#ffffff', NULL, NULL, NULL, 5, 'ASUS-ROG16-I7-16-1TB-4060-TRANG-497', 1, '2026-01-10 11:30:32', '2026-01-10 13:53:54'),
(9, 75, 'Đen', '#000000', NULL, NULL, NULL, 4, 'RAM-CRU-5586-DEN-191', 1, '2026-01-10 12:11:54', '2026-02-27 13:54:17'),
(10, 53, 'Đen', '#000000', NULL, NULL, NULL, 6, 'ASUS-ROG16-I7-16-1TB-4060-DEN-786', 1, '2026-01-10 12:29:04', '2026-01-10 13:53:54'),
(12, 81, 'Đen', '#000000', NULL, NULL, NULL, 2, 'SSD-SEA-1297-DEN-220', 1, '2026-01-19 11:57:49', '2026-02-28 01:52:19');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `product_variant_images`
--

CREATE TABLE `product_variant_images` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `variant_id` bigint(20) UNSIGNED NOT NULL,
  `image_path` varchar(255) NOT NULL,
  `sort_order` int(11) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `reviews`
--

CREATE TABLE `reviews` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `product_id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `rating` int(11) NOT NULL,
  `title` varchar(255) DEFAULT NULL,
  `comment` text DEFAULT NULL,
  `is_approved` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `reviews`
--

INSERT INTO `reviews` (`id`, `product_id`, `user_id`, `rating`, `title`, `comment`, `is_approved`, `created_at`, `updated_at`) VALUES
(1, 96, 120, 5, NULL, 'máy tính ngon', 1, '2026-03-07 18:17:16', '2026-03-07 18:17:50');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `points` int(11) NOT NULL DEFAULT 0,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `google_id` varchar(255) DEFAULT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `phone` varchar(255) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `city` varchar(255) DEFAULT NULL,
  `postal_code` varchar(255) DEFAULT NULL,
  `role` enum('admin','user') NOT NULL DEFAULT 'user'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `points`, `email_verified_at`, `password`, `google_id`, `remember_token`, `created_at`, `updated_at`, `phone`, `address`, `city`, `postal_code`, `role`) VALUES
(1, 'Admin', 'admin@nexttech.com', 190, NULL, '$2y$10$nu1agBqWSYzHifRbcwq9D.cG3HBy.JkOKAL3sA1.pTBKIP0FoP1ta', NULL, NULL, '2025-12-24 00:29:40', '2026-03-08 13:38:45', '0123456789', '123 Admin Street', 'Hanoi', NULL, 'admin'),
(2, 'Test User', 'user@nexttech.com', 0, NULL, '$2y$10$Gwtr5Ax373fI818j6FwNp.Org0hgtSNLbpOhmduDypjfhe9xUDW0K', NULL, NULL, '2025-12-24 00:29:40', '2025-12-24 00:29:40', '0987654321', '456 User Street', 'Ho Chi Minh', '700000', 'user'),
(3, 'test', 'test@gmail.com', 10, NULL, '$2y$10$VB9G30NViAeRzP2v6cQ/0uzhHnYSI5YlO36HpHJm9ui8pirEyJ5Q2', NULL, NULL, '2025-12-24 01:02:13', '2026-01-08 03:17:14', '0345734212', NULL, NULL, NULL, 'user'),
(4, 'test', 'buituyenkc2004@gmail.com', 0, '2025-12-26 11:22:05', '$2y$10$iXYhZPLQVB3N7Uy3BXWxsOlc.IaDNiiTV7RSr6HpqyHMRayxUfW5a', '113871577405499759391', NULL, '2025-12-26 11:21:27', '2025-12-26 14:01:28', '3242342342', NULL, NULL, NULL, 'user'),
(5, 'tesst', 'naxen43615@dubokutv.com', 0, NULL, '$2y$10$zCefDAol7f3tU/w1E7fw5uSGbXAQbBn51rk/dF4iNehBFLECiLiQi', NULL, NULL, '2026-01-08 02:50:32', '2026-01-08 02:50:32', '3242342342', NULL, NULL, NULL, 'user'),
(6, 'test1', 'cetil74945@cucadas.com', 0, '2026-01-08 02:55:03', '$2y$10$hYUhs.wNx4AlMDoppOurt.dkU86DjMsy2pzVYMuWRVzex2RMxVF6u', NULL, NULL, '2026-01-08 02:54:38', '2026-01-08 02:55:03', '3242342342', NULL, NULL, NULL, 'user'),
(7, 'test13', 'nosoke4047@dubokutv.com', 0, NULL, '$2y$10$poxoGEcAbd..PD2wnWt3mOr0uNZYIHoEJsB8yXD9uMhL1qiWpA2.a', NULL, NULL, '2026-01-08 02:58:55', '2026-01-08 02:58:55', '3242342342', NULL, NULL, NULL, 'user'),
(8, 'test', 'xotad59250@gavrom.com', 0, '2026-01-08 03:04:37', '$2y$10$dh1X0nCJn1SXkM3qYbruQ.v7M6K5nkoMnHpZ4FFBqYauEuto6w8v.', NULL, NULL, '2026-01-08 03:04:12', '2026-01-08 03:04:37', '0123456789', NULL, NULL, NULL, 'user'),
(9, 'test23', 'pevoyew604@dubokutv.com', 10, '2026-01-08 03:28:10', '$2y$10$yRriNIM0f3qHsJoZ91bh6.ggyfeeadfNqiuM5LJCKtuwAmQRezn3q', NULL, NULL, '2026-01-08 03:27:58', '2026-01-08 03:30:19', '3242342342', NULL, NULL, NULL, 'user'),
(10, 'Đức Diễn Phú', 'phuducdien@gmail.com', 0, NULL, '$2y$10$Jd7h6FWFUyfIiAa7cj0SNOln7zb6qqKiFR10AkSVQCTJ/4uMGRF7m', '104645434594677466498', NULL, '2026-01-08 04:07:08', '2026-01-08 04:07:08', NULL, NULL, NULL, NULL, 'user'),
(11, 'test3234', 'nihex33618@cameltok.com', 35, '2026-01-08 04:11:20', '$2y$10$IUsBc2RrU1Qhntq6UVZs0eS5EqnSnDknyFgJ5ZSoKkTDxgUSxkqvO', NULL, NULL, '2026-01-08 04:10:52', '2026-01-08 04:25:56', '34123123123', NULL, NULL, NULL, 'user'),
(12, 'test213', 'gotije4543@cameltok.com', 10, '2026-01-08 04:32:08', '$2y$10$Ndlgpkaq8CV9h2TT2XkANOh7r84JXHlld1Td7JrTLRBlai6zHwC/i', NULL, NULL, '2026-01-08 04:31:48', '2026-01-08 04:32:54', '34123123123', NULL, NULL, NULL, 'user'),
(17, 'Võ Minh Linh', 'user1@nexttech.vn', 470, '2026-01-18 09:46:58', '$2y$10$GbknSXA5iJ.5G6VwU.WD3e/JZqcmhGNzITfYxo6vhslG5eQ2U69X6', NULL, NULL, '2026-01-18 09:46:58', '2026-01-18 09:46:58', '0639804183', '6921 Phố Nghị', 'Hà Nội', '72270', 'user'),
(18, 'Dương Quốc Nga', 'user2@nexttech.vn', 254, '2026-01-18 09:46:58', '$2y$10$wcMKejFbqTbQs.JxiB7y/.B9uGXdG6h1AfBijvIetSiCezW7NhNyy', NULL, NULL, '2026-01-18 09:46:58', '2026-01-18 09:46:58', '0602362033', '995 Phố Đổng Sỹ Điệp', 'Hà Nội', '98707', 'user'),
(19, 'Ngô Hữu Trang', 'user3@nexttech.vn', 3466, '2026-01-18 09:46:58', '$2y$10$JoLkrt5tg3q/cVhYaq3Un.IjAqz3nGVaQr6JWzpncFXNG8elq/7eK', NULL, NULL, '2026-01-18 09:46:58', '2026-01-18 09:46:58', '0840863032', '362 Phố Phượng', 'Buôn Ma Thuột', '62506', 'user'),
(20, 'Đinh Văn Tài', 'user4@nexttech.vn', 3148, '2026-01-18 09:46:58', '$2y$10$K5K9rkz/DP78WlfFsHwgLuEb4GgfbLWZr5RFyX8z1LeGbKdkFbnv2', NULL, NULL, '2026-01-18 09:46:58', '2026-01-18 09:46:58', '0896544771', '337 Phố Mạc Tiến Trân', 'Quy Nhơn', '29207', 'user'),
(21, 'Huỳnh Tuấn Thảo', 'user5@nexttech.vn', 2959, '2026-01-18 09:46:58', '$2y$10$u2uqxVbr8vwWatUQsdJPeewmB7YB0xeFmSfupVhfLG6ey3nlIBILW', NULL, NULL, '2026-01-18 09:46:58', '2026-01-18 09:46:58', '0303343421', '9815 Phố Ngụy Khôi Thường', 'Vinh', '79056', 'user'),
(22, 'Hồ Quốc Mai', 'user6@nexttech.vn', 3989, '2026-01-18 09:46:58', '$2y$10$x41YIr8kXGDjW4HDUjmYauahli1y8Tgz0qW9goXOr7a07atzGaUZ2', NULL, NULL, '2026-01-18 09:46:58', '2026-01-18 09:46:58', '0359925383', '973 Phố Dư', 'Hải Phòng', '72404', 'user'),
(23, 'Dương Quốc Hà', 'user7@nexttech.vn', 4423, '2026-01-18 09:46:58', '$2y$10$P57EQiwePGiX7Exowb48pebbKl2wtD/UfsQboJ/bfz/jMTAdKFwnS', NULL, NULL, '2026-01-18 09:46:58', '2026-01-18 09:46:58', '0869581216', '6 Phố Hoàng Canh Ngân', 'Hải Phòng', '33170', 'user'),
(24, 'Tô Thị Trang', 'user8@nexttech.vn', 634, '2026-01-18 09:46:58', '$2y$10$mkBJ2RSy0.cWvr2Luq2icOlk7O.0WxsrUStyO/4PhMemnT7PaGKBu', NULL, NULL, '2026-01-18 09:46:58', '2026-01-18 09:46:58', '0624096019', '86 Phố Lô', 'Cần Thơ', '82438', 'user'),
(25, 'Vũ Hữu Nhung', 'user9@nexttech.vn', 2320, '2026-01-18 09:46:58', '$2y$10$iuuoc0PZxJ7JR4RqDFoEWOp0gzhq8v6RBkyX03SUPwqe/Y8sdq1lK', NULL, NULL, '2026-01-18 09:46:58', '2026-01-18 09:46:58', '0863836394', '658 Phố Nhậm Nhuận Thạc', 'Biên Hòa', '97686', 'user'),
(26, 'Đinh Quốc Linh', 'user10@nexttech.vn', 2786, '2026-01-18 09:46:58', '$2y$10$E5vSq7II6sxM1i93pH9JWOlFC1EmL442hucibsRiFWGQG5ZAXYoEm', NULL, NULL, '2026-01-18 09:46:58', '2026-01-18 09:46:58', '0545777576', '5780 Phố Bùi Hiệp Khiếu', 'Vũng Tàu', '62451', 'user'),
(27, 'Vũ Thị Hằng', 'user11@nexttech.vn', 3995, '2026-01-18 09:46:58', '$2y$10$CZCfLqfqD92UDpOBVh6QjeQkpgSpcZQ6WR0dCiQ431jG0nZaRtaN2', NULL, NULL, '2026-01-18 09:46:58', '2026-01-18 09:46:58', '0759467357', '4412 Phố Doãn', 'Huế', '60123', 'user'),
(28, 'Huỳnh Anh Thư', 'user12@nexttech.vn', 4231, '2026-01-18 09:46:59', '$2y$10$7hgdQgdoih5yrkEFmH0z7eIh6fVGZUEYm3LJHlaEdI2tFY6tdJoX6', NULL, NULL, '2026-01-18 09:46:59', '2026-01-18 09:46:59', '0444251394', '851 Phố Dư Thuận Vương', 'Quy Nhơn', '89362', 'user'),
(29, 'Hoàng Quốc Yến', 'user13@nexttech.vn', 3651, '2026-01-18 09:46:59', '$2y$10$cFzFdHardYZ5ZuvkCZwggOyYiK.2ALHPBOLxG/k5iO.f.kCu1KsuC', NULL, NULL, '2026-01-18 09:46:59', '2026-01-18 09:46:59', '0511301203', '7 Phố Biện', 'Quy Nhơn', '28077', 'user'),
(30, 'Huỳnh Hữu Vy', 'user14@nexttech.vn', 3433, '2026-01-18 09:46:59', '$2y$10$qrWEweNdSkiqJFDYIEHL0OxziVs/Eksgy4KRdU/KHgCnkS92dvbd2', NULL, NULL, '2026-01-18 09:46:59', '2026-01-18 09:46:59', '0893219078', '49 Phố Vịnh', 'Quy Nhơn', '25706', 'user'),
(31, 'Ngô Anh Chi', 'user15@nexttech.vn', 4770, '2026-01-18 09:46:59', '$2y$10$pZ00Hm8R41nVRP6XI05ZWunNDecxRYdbWQKEsMPZpe5DlPTL/UUu2', NULL, NULL, '2026-01-18 09:46:59', '2026-01-18 09:46:59', '0941970727', '65 Phố Hà Nga Mỹ', 'Hà Nội', '54718', 'user'),
(32, 'Lê Thanh Bình', 'user16@nexttech.vn', 1193, '2026-01-18 09:46:59', '$2y$10$lQ6BnUmSs7MQyzJQ9B3rZOXLr7Jb3hxS2//KqyCRYIIm04rIOwOxq', NULL, NULL, '2026-01-18 09:46:59', '2026-01-18 09:46:59', '0648990319', '156 Phố Lan', 'Quy Nhơn', '35405', 'user'),
(33, 'Lý Anh Trang', 'user17@nexttech.vn', 2839, '2026-01-18 09:46:59', '$2y$10$09tBJ9ZTTHagZUo/yrWq1.fMmd2IFERqyXJByuuXh6.GzMRwnrfBW', NULL, NULL, '2026-01-18 09:46:59', '2026-01-18 09:46:59', '0944366265', '396 Phố Nguyễn Thảo Khánh', 'Thái Nguyên', '87724', 'user'),
(34, 'Bùi Tuấn Tài', 'user18@nexttech.vn', 1112, '2026-01-18 09:46:59', '$2y$10$cKEc2Iw1tHDnvnSQsbyrZut.CJZg8qhwbqIsbMlYOTwA9SU4259tW', NULL, NULL, '2026-01-18 09:46:59', '2026-01-18 09:46:59', '0595664857', '4 Phố Hy Hợp Hoài', 'Nha Trang', '24898', 'user'),
(35, 'Bùi Văn Nhung', 'user19@nexttech.vn', 2754, '2026-01-18 09:46:59', '$2y$10$bjoIIanjO45T.T8j5o65oeBcpBUp7BjKBq6cIDw90z0.tQSczLQgG', NULL, NULL, '2026-01-18 09:46:59', '2026-01-18 09:46:59', '0390105803', '8 Phố Thôi', 'Quy Nhơn', '68826', 'user'),
(36, 'Hồ Văn Hà', 'user20@nexttech.vn', 4217, '2026-01-18 09:46:59', '$2y$10$rWnHMnFEsHcsZB0ZwhBc7.8Nq82cHAnSc/2j2xBOC84AZS5moKbfm', NULL, NULL, '2026-01-18 09:46:59', '2026-01-18 09:46:59', '0905144991', '3 Phố Mạch', 'Hải Phòng', '29097', 'user'),
(37, 'Phạm Thị Chi', 'user21@nexttech.vn', 4788, '2026-01-18 09:46:59', '$2y$10$6goTAY.a/ieZEC6rkOeqSeBxjiINXBbTTlWUZf6AeTfOfm926KZbi', NULL, NULL, '2026-01-18 09:46:59', '2026-01-18 09:46:59', '0892145187', '321 Phố Giao Kiện Lạc', 'Vinh', '60430', 'user'),
(38, 'Đỗ Văn Phong', 'user22@nexttech.vn', 1229, '2026-01-18 09:46:59', '$2y$10$O46rGd2JKT1DykTnyldP9uAgCu.E5uhdhWoV5eKaGWQHJ5o5XNsbC', NULL, NULL, '2026-01-18 09:46:59', '2026-01-18 09:46:59', '0731749516', '785 Phố La Hiển Điệp', 'Hồ Chí Minh', '25366', 'user'),
(39, 'Phạm Văn Nhung', 'user23@nexttech.vn', 4624, '2026-01-18 09:46:59', '$2y$10$phrCRM2qH8Zb/9XX3bgLt.1fftfELq92zUTn.kbf5DGNTVz4uGN7q', NULL, NULL, '2026-01-18 09:46:59', '2026-01-18 09:46:59', '0799871038', '956 Phố Quế', 'Vũng Tàu', '43002', 'user'),
(40, 'Đinh Minh Nam', 'user24@nexttech.vn', 4042, '2026-01-18 09:47:00', '$2y$10$HkGvvaOdcklIsjFiyjWfeeH1HXXbBHG4sy0YPZ4nNwvllGVOcNgIq', NULL, NULL, '2026-01-18 09:47:00', '2026-01-18 09:47:00', '0384984668', '267 Phố Hồng', 'Hạ Long', '98972', 'user'),
(41, 'Mai Hữu Phương', 'user25@nexttech.vn', 159, '2026-01-18 09:47:00', '$2y$10$.RcbCN7wTVRglMzFeXp2o.7Q.z4.JKmJq/T.6Cks6f8FemVFGHL9G', NULL, NULL, '2026-01-18 09:47:00', '2026-01-18 09:47:00', '0481185435', '4422 Phố Bạc Khôi Diệp', 'Biên Hòa', '15077', 'user'),
(42, 'Đinh Thị Quân', 'user26@nexttech.vn', 77, '2026-01-18 09:47:00', '$2y$10$IiTGypsWMgxvQd/oCabK4./9YeoUomx6F83keElNSNNLJstsERN96', NULL, NULL, '2026-01-18 09:47:00', '2026-01-18 09:47:00', '0681305614', '8488 Phố Mộc Nghiêm Khai', 'Hồ Chí Minh', '97984', 'user'),
(43, 'Mai Hoàng Trang', 'user27@nexttech.vn', 3892, '2026-01-18 09:47:00', '$2y$10$nmZvoIqt.ubRXusrA4J38OS7hB4em1Vva5kTRgvugE1j9uT6h2jvO', NULL, NULL, '2026-01-18 09:47:00', '2026-01-18 09:47:00', '0531198695', '45 Phố Hồng Nhung Đoàn', 'Vinh', '59569', 'user'),
(44, 'Lý Văn Yến', 'user28@nexttech.vn', 217, '2026-01-18 09:47:00', '$2y$10$O0xg8FChkTPoFqxqNls8dOZHyRXeRrYNPpx5gUKFnU.V6lBkU54IO', NULL, NULL, '2026-01-18 09:47:00', '2026-01-18 09:47:00', '0483501858', '7 Phố Quản Võ Hiền', 'Thái Nguyên', '85677', 'user'),
(45, 'Phan Anh An', 'user29@nexttech.vn', 1732, '2026-01-18 09:47:00', '$2y$10$isDzjuC46ArCqcixSzTGJu/xFT8QBQy3rU4S9/LS7nrTNbXtuG5ZG', NULL, NULL, '2026-01-18 09:47:00', '2026-01-18 09:47:00', '0436068573', '32 Phố An', 'Hồ Chí Minh', '40860', 'user'),
(46, 'Đỗ Anh Mai', 'user30@nexttech.vn', 3841, '2026-01-18 09:47:00', '$2y$10$ZJbaUiTtTNbEaHsii7RG1.WyUgS3kaWJbp0hfK5axN.0Mj0dDKi56', NULL, NULL, '2026-01-18 09:47:00', '2026-01-18 09:47:00', '0437625369', '1 Phố Doãn Cương Mỹ', 'Biên Hòa', '21467', 'user'),
(47, 'Lê Hữu Phương', 'user31@nexttech.vn', 3148, '2026-01-18 09:47:00', '$2y$10$oQY.P18LEjkEN5uBQEIovOXDlA.pjnO.kO0paHotWx4DpPd0jWln6', NULL, NULL, '2026-01-18 09:47:00', '2026-01-18 09:47:00', '0488656892', '1 Phố Phạm Khuê Thơ', 'Đà Nẵng', '42411', 'user'),
(48, 'Tô Đức Hạnh', 'user32@nexttech.vn', 3285, '2026-01-18 09:47:00', '$2y$10$yc660e0DzYQppJKEjKsh3uXFIYcHFgp496DVkB8tO/W7Xx7.tE/ja', NULL, NULL, '2026-01-18 09:47:00', '2026-01-18 09:47:00', '0432673751', '308 Phố Phó Ẩn Đoàn', 'Nha Trang', '19200', 'user'),
(49, 'Lý Quốc Chi', 'user33@nexttech.vn', 1415, '2026-01-18 09:47:00', '$2y$10$NUdZYVRKvmhwaEjD7D6UQeZffTlwqJWk.OK6LN1KmuigVDR8.dyvO', NULL, NULL, '2026-01-18 09:47:00', '2026-01-18 09:47:00', '0991892373', '556 Phố Ấu Hậu Lân', 'Nam Định', '83759', 'user'),
(50, 'Đỗ Hoàng Hương', 'user34@nexttech.vn', 3461, '2026-01-18 09:47:01', '$2y$10$x/YgqgQdfRKcdgLWDRfS6.RlkIGQDnZjjdH3LuOdkDAQbAaJvQEqm', NULL, NULL, '2026-01-18 09:47:01', '2026-01-18 09:47:01', '0940240023', '35 Phố Nghiêm', 'Vinh', '52800', 'user'),
(51, 'Nguyễn Minh Dũng', 'user35@nexttech.vn', 1450, '2026-01-18 09:47:01', '$2y$10$vSPrZTLuNK8JXJyFp/zfEO2YU7iy3NEjn5CHJWJoN6GsiAMT258T6', NULL, NULL, '2026-01-18 09:47:01', '2026-01-18 09:47:01', '0610147711', '4 Phố Như', 'Hạ Long', '29968', 'user'),
(52, 'Đinh Văn Dũng', 'user36@nexttech.vn', 2939, '2026-01-18 09:47:01', '$2y$10$XigkzerTjtFlW1s7s4FQNOsd3VmOWxFv4277cCCS66iturUjTykpa', NULL, NULL, '2026-01-18 09:47:01', '2026-01-18 09:47:01', '0667263144', '4 Phố Ninh Lĩnh Lân', 'Hải Phòng', '74387', 'user'),
(53, 'Võ Anh Mai', 'user37@nexttech.vn', 2039, '2026-01-18 09:47:01', '$2y$10$FEqHDQE2ngpI3EhEDURXX.V8oM3SAyctC9O44xXvvlxZs5SWD5ut6', NULL, NULL, '2026-01-18 09:47:01', '2026-01-18 09:47:01', '0693753506', '2951 Phố Kha Kính Hồng', 'Buôn Ma Thuột', '89786', 'user'),
(54, 'Phạm Hoàng Hằng', 'user38@nexttech.vn', 4869, '2026-01-18 09:47:01', '$2y$10$tqrOE.EiUgZTeHr9kW0PSOiDyytNfYTpcmQYZq7a19rl/Qm8tPBI2', NULL, NULL, '2026-01-18 09:47:01', '2026-01-18 09:47:01', '0641446001', '4092 Phố Độ', 'Hồ Chí Minh', '14236', 'user'),
(55, 'Nguyễn Tuấn Hà', 'user39@nexttech.vn', 3641, '2026-01-18 09:47:01', '$2y$10$6bjkUrsp5tt9LyDvYyJn2OOkeRrkXJlh5wFvyoiDkz11nRojenQ0K', NULL, NULL, '2026-01-18 09:47:01', '2026-01-18 09:47:01', '0933443405', '665 Phố Đào', 'Hà Nội', '96336', 'user'),
(56, 'Phạm Hoàng Khoa', 'user40@nexttech.vn', 2361, '2026-01-18 09:47:01', '$2y$10$lAvj9tkdDoSLDKL45rEk6OiarbsnchEsmQ2Habl7W/seVuF2oGVga', NULL, NULL, '2026-01-18 09:47:01', '2026-01-18 09:47:01', '0518407554', '10 Phố Dân', 'Biên Hòa', '10442', 'user'),
(57, 'Đặng Thị Lan', 'user41@nexttech.vn', 2967, '2026-01-18 09:47:01', '$2y$10$fIRa0BFk4W0Z/F3cKAqN0OVp3FuS7dPKtxZfuKV7B52t9v2UP/99W', NULL, NULL, '2026-01-18 09:47:01', '2026-01-18 09:47:01', '0970072794', '1 Phố Thùy', 'Vũng Tàu', '29587', 'user'),
(58, 'Tô Văn Chi', 'user42@nexttech.vn', 1857, '2026-01-18 09:47:01', '$2y$10$l/0yoLZDgKDzCY3MF9dP.OtdPa.nmJvRRUd7Y90GS9XTp30I5wCGi', NULL, NULL, '2026-01-18 09:47:01', '2026-01-18 09:47:01', '0563683665', '2387 Phố Trình', 'Nam Định', '71989', 'user'),
(59, 'Đinh Quốc Hằng', 'user43@nexttech.vn', 507, '2026-01-18 09:47:01', '$2y$10$aVv42gsnvhaXgnnGL8Dy9ua.7bXVXctrJBAhLl1kjoR/HM3GVjHl6', NULL, NULL, '2026-01-18 09:47:01', '2026-01-18 09:47:01', '0610509040', '4914 Phố Tôn', 'Nam Định', '20917', 'user'),
(60, 'Hồ Văn Trang', 'user44@nexttech.vn', 3086, '2026-01-18 09:47:01', '$2y$10$e7IfX8C7Ha51dEi2NWu2s.94YwZ/ap2eyzeCDSKtcUIZhlxdonazG', NULL, NULL, '2026-01-18 09:47:01', '2026-01-18 09:47:01', '0845025027', '7259 Phố Đôn Tiên Đoàn', 'Buôn Ma Thuột', '67253', 'user'),
(61, 'Ngô Thanh Huyền', 'user45@nexttech.vn', 1434, '2026-01-18 09:47:02', '$2y$10$u3iloM5mpnqE/Dpq4.ztDu7tVhf3suMPJiQZHdv/a332aBX5cKV6y', NULL, NULL, '2026-01-18 09:47:02', '2026-01-18 09:47:02', '0764298367', '1 Phố Kim Sương Toản', 'Biên Hòa', '74332', 'user'),
(62, 'Đinh Đức Khoa', 'user46@nexttech.vn', 4816, '2026-01-18 09:47:02', '$2y$10$NOy1H7oLTQMr04D73js5UOmiaRe/tL8gPN4ooQxuTuuZxGQcqu3/W', NULL, NULL, '2026-01-18 09:47:02', '2026-01-18 09:47:02', '0881773435', '91 Phố Phan Ánh Hào', 'Hồ Chí Minh', '94034', 'user'),
(63, 'Hồ Anh Tài', 'user47@nexttech.vn', 2845, '2026-01-18 09:47:02', '$2y$10$ITnuFryJXLlNg647ryGmSuirmK/nLSXSjDm94oBIadF/PPfe6H6z2', NULL, NULL, '2026-01-18 09:47:02', '2026-01-18 09:47:02', '0572527710', '9271 Phố Hình Phượng Tuyến', 'Cần Thơ', '15362', 'user'),
(64, 'Huỳnh Minh Nam', 'user48@nexttech.vn', 607, '2026-01-18 09:47:02', '$2y$10$Vs1JR0P4RfL2e10eD73RDeNCf9z2I23zqHeJLhKVhNIlBM42C98yi', NULL, NULL, '2026-01-18 09:47:02', '2026-01-18 09:47:02', '0896752445', '28 Phố Uông Nữ Di', 'Vinh', '71899', 'user'),
(65, 'Đặng Quốc Hà', 'user49@nexttech.vn', 3770, '2026-01-18 09:47:02', '$2y$10$HL.GNPMuds4TavoZgFz0G.hJJZ4A3A7.qQUvN2.68BlUFEUyDWnxO', NULL, NULL, '2026-01-18 09:47:02', '2026-01-18 09:47:02', '0574036858', '4 Phố Thân Tuệ Kỷ', 'Cần Thơ', '88481', 'user'),
(66, 'Ngô Hoàng Bình', 'user50@nexttech.vn', 1206, '2026-01-18 09:47:02', '$2y$10$2L.BkTRjYFnBvYwLzkfSYeo7Yy163MjF85677vGUiseHdrDmZ.Mm.', NULL, NULL, '2026-01-18 09:47:02', '2026-01-18 09:47:02', '0780979806', '4643 Phố Phi Đình Dân', 'Hà Nội', '84397', 'user'),
(67, 'Trần Đức Dũng', 'user51@nexttech.vn', 4706, '2026-01-18 09:47:02', '$2y$10$PesJAGY3zN53P1/zCXY80.zMOJ8V2wtZUZEioVGbMaiKwAb.TjcIW', NULL, NULL, '2026-01-18 09:47:02', '2026-01-18 09:47:02', '0442606963', '1629 Phố Lư San Hương', 'Biên Hòa', '26729', 'user'),
(68, 'Huỳnh Thị Vinh', 'user52@nexttech.vn', 215, '2026-01-18 09:47:02', '$2y$10$fR.kFB.SWrogq3/ermu67ujE1cdIptNxOZQJoi45Ee5pnm8fJnW.m', NULL, NULL, '2026-01-18 09:47:02', '2026-01-18 09:47:02', '0662873950', '5146 Phố Hy Bào Khang', 'Hạ Long', '71253', 'user'),
(69, 'Đỗ Hoàng Tuấn', 'user53@nexttech.vn', 153, '2026-01-18 09:47:02', '$2y$10$GI/Z/5yfaJR.IDYzewsSWu5az0xbXe.GO.N6uCEV8ntarqAlF2cx.', NULL, NULL, '2026-01-18 09:47:02', '2026-01-18 09:47:02', '0544463187', '96 Phố Ánh Khuyên Khanh', 'Biên Hòa', '54371', 'user'),
(70, 'Dương Tuấn Phong', 'user54@nexttech.vn', 2094, '2026-01-18 09:47:02', '$2y$10$vSTJtp8uzMuPVp0gE3R4ief/uSnH/NenE8XwnMgHbO75Sdt3kgxU.', NULL, NULL, '2026-01-18 09:47:02', '2026-01-18 09:47:02', '0881233536', '11 Phố Lều Ngà Thủy', 'Hà Nội', '14461', 'user'),
(71, 'Lê Minh An', 'user55@nexttech.vn', 3006, '2026-01-18 09:47:02', '$2y$10$Pqgq6VgcnIvkkwOA.GyXx.Fb35BATq/ywEYwi21GngkJXOzhI/TrO', NULL, NULL, '2026-01-18 09:47:02', '2026-01-18 09:47:02', '0395143051', '552 Phố Điền Đan Trinh', 'Nam Định', '91027', 'user'),
(72, 'Dương Văn An', 'user56@nexttech.vn', 4394, '2026-01-18 09:47:02', '$2y$10$yL7zFkG.qiLxBxGLDkJSpOgLtXkJI9FTXuKcHnf9uvNU29qmKvAhG', NULL, NULL, '2026-01-18 09:47:02', '2026-01-18 09:47:02', '0805907914', '369 Phố Đái Phúc Mỹ', 'Buôn Ma Thuột', '20747', 'user'),
(73, 'Nguyễn Thanh Khoa', 'user57@nexttech.vn', 4026, '2026-01-18 09:47:03', '$2y$10$TudQPUKjCBv7RwNQ07fsMObAWX8eBvFZtfHSJwrx5Ghw1OSjsxmIG', NULL, NULL, '2026-01-18 09:47:03', '2026-01-18 09:47:03', '0619440647', '368 Phố Dư Hoàn Thy', 'Hà Nội', '27963', 'user'),
(74, 'Tô Anh Dũng', 'user58@nexttech.vn', 4121, '2026-01-18 09:47:03', '$2y$10$7S57xfncODzZkrjklSSd2eJIrLWpBJ5KqGfhgUHhMQ7q9g8VBDAqC', NULL, NULL, '2026-01-18 09:47:03', '2026-01-18 09:47:03', '0621976956', '946 Phố Hội', 'Đà Nẵng', '77478', 'user'),
(75, 'Mai Anh Hạnh', 'user59@nexttech.vn', 798, '2026-01-18 09:47:03', '$2y$10$4Buk9MMDPRIUhm1s3sbcf.OijaKclBAHK/uqWZ.THlp5FNouf/hEa', NULL, NULL, '2026-01-18 09:47:03', '2026-01-18 09:47:03', '0726689880', '758 Phố Định', 'Buôn Ma Thuột', '45421', 'user'),
(76, 'Huỳnh Hoàng Lan', 'user60@nexttech.vn', 2888, '2026-01-18 09:47:03', '$2y$10$2aB0YqVhcQjHrzDMZGfaEetwBEBg/Qv9GVEhAEFMCXCai7c2gynwu', NULL, NULL, '2026-01-18 09:47:03', '2026-01-18 09:47:03', '0962627266', '265 Phố Tăng Canh Đan', 'Hồ Chí Minh', '35330', 'user'),
(77, 'Nguyễn Anh Thư', 'user61@nexttech.vn', 4192, '2026-01-18 09:47:03', '$2y$10$AliP4V5JLXseDT1G20Zs5uGiC8JHmYD1tbmuR53dKEFF.brGQh2kW', NULL, NULL, '2026-01-18 09:47:03', '2026-01-18 09:47:03', '0849340122', '611 Phố Mộc Chương Khanh', 'Hà Nội', '17590', 'user'),
(78, 'Trịnh Quốc Thư', 'user62@nexttech.vn', 801, '2026-01-18 09:47:03', '$2y$10$J/F/Smsb.2xG2oe7BSddcetNX2YWDBzEwrcT3Jk782PTTvzQH7DuG', NULL, NULL, '2026-01-18 09:47:03', '2026-01-18 09:47:03', '0893457116', '966 Phố Hàng Hải Nhiên', 'Hải Phòng', '18644', 'user'),
(79, 'Ngô Thanh Quân', 'user63@nexttech.vn', 1660, '2026-01-18 09:47:03', '$2y$10$NJ5XVDwS1lEiWYaEcds91.NZnjs5/aGy1JPaIV3EwPfuct9PJ8J8u', NULL, NULL, '2026-01-18 09:47:03', '2026-01-18 09:47:03', '0942748532', '7 Phố Ong Thoại Luận', 'Nam Định', '90241', 'user'),
(80, 'Lê Anh Nam', 'user64@nexttech.vn', 2834, '2026-01-18 09:47:03', '$2y$10$OFsoyDQhnkLSu9ViV/.jzO7hTzcCGQbQUaH5yv/ND7qM2nK/eJURS', NULL, NULL, '2026-01-18 09:47:03', '2026-01-18 09:47:03', '0735947136', '60 Phố Trần', 'Hạ Long', '20542', 'user'),
(81, 'Lý Hữu Khoa', 'user65@nexttech.vn', 4512, '2026-01-18 09:47:03', '$2y$10$zUhb06cLYzQpheQ1X6HktO07qxsWLZQcPxEIOen4YFf.O8dqnAdeu', NULL, NULL, '2026-01-18 09:47:03', '2026-01-18 09:47:03', '0716946137', '9 Phố Nhậm Văn Tài', 'Quy Nhơn', '30165', 'user'),
(82, 'Võ Hữu Phương', 'user66@nexttech.vn', 3284, '2026-01-18 09:47:03', '$2y$10$Nhfvw1jtmJwSVbNbk3Ipl.BCUayxTIlBfkzzuGmMCoxWA0s9sATAS', NULL, NULL, '2026-01-18 09:47:03', '2026-01-18 09:47:03', '0856783446', '248 Phố Lỳ', 'Nam Định', '70949', 'user'),
(83, 'Nguyễn Quốc Hà', 'user67@nexttech.vn', 4760, '2026-01-18 09:47:04', '$2y$10$MOQrPMrRsRUchz3Gj.DT/uQr29.dkE36aJuYNMSyJ9lgooUEAZ37y', NULL, NULL, '2026-01-18 09:47:04', '2026-01-18 09:47:04', '0404878925', '765 Phố Hứa', 'Nha Trang', '79959', 'user'),
(84, 'Bùi Tuấn Hằng', 'user68@nexttech.vn', 1788, '2026-01-18 09:47:04', '$2y$10$C/GeIuyV.xOIrtsMC2sm2e5MMr3sUKcW5hVhhWhv4z86f1yk1qnvK', NULL, NULL, '2026-01-18 09:47:04', '2026-01-18 09:47:04', '0666810512', '98 Phố Triệu Hiền Lam', 'Hồ Chí Minh', '87564', 'user'),
(85, 'Huỳnh Đức Dũng', 'user69@nexttech.vn', 399, '2026-01-18 09:47:04', '$2y$10$8jK.yHUzXBaERN6NBxlRH.Zd1k.AY630igA9dFwgKf9I346g51z9.', NULL, NULL, '2026-01-18 09:47:04', '2026-01-18 09:47:04', '0741932208', '9 Phố Ty Mẫn Phi', 'Thái Nguyên', '60111', 'user'),
(86, 'Vũ Thị Hùng', 'user70@nexttech.vn', 2349, '2026-01-18 09:47:04', '$2y$10$13UCoggZG3xEsaNEyh2sY.7uTfN45tw4NBuYOcnq5/8oMr4ph8nlO', NULL, NULL, '2026-01-18 09:47:04', '2026-01-18 09:47:04', '0692806836', '714 Phố Ma Đăng Cầm', 'Buôn Ma Thuột', '82586', 'user'),
(87, 'Phan Hữu Vinh', 'user71@nexttech.vn', 3220, '2026-01-18 09:47:04', '$2y$10$ih3n0SMb0wZkjPOgTE07suA.kRL0pPOzmsSqiq3nfQVEaK6frbbq2', NULL, NULL, '2026-01-18 09:47:04', '2026-01-18 09:47:04', '0894229856', '89 Phố Ân', 'Hạ Long', '84545', 'user'),
(88, 'Đinh Thị Quân', 'user72@nexttech.vn', 599, '2026-01-18 09:47:04', '$2y$10$imKHPUhPeaKuar12bjGw.urlyV5H2c9eB9XyVi.oy8sBffM2SbANG', NULL, NULL, '2026-01-18 09:47:04', '2026-01-18 09:47:04', '0417842228', '8 Phố Nghiêm Việt Ngạn', 'Huế', '18889', 'user'),
(89, 'Tô Văn Nhung', 'user73@nexttech.vn', 3308, '2026-01-18 09:47:04', '$2y$10$RAHDXdAiw31aE4ixZClk5eEnYQut5bA0..W2/F/i1tTmrIlXvxLvq', NULL, NULL, '2026-01-18 09:47:04', '2026-01-18 09:47:04', '0781716284', '3007 Phố Ánh', 'Đà Nẵng', '85560', 'user'),
(90, 'Lê Minh Tuấn', 'user74@nexttech.vn', 327, '2026-01-18 09:47:04', '$2y$10$Ddx/t97.tUdwa089QGodyOU.MH.jMg8hLIwmglCzCzvJtGpAMOnQu', NULL, NULL, '2026-01-18 09:47:04', '2026-01-18 09:47:04', '0614571048', '3362 Phố Hà Miên Quyết', 'Hồ Chí Minh', '90786', 'user'),
(91, 'Phạm Thị Khoa', 'user75@nexttech.vn', 4750, '2026-01-18 09:47:05', '$2y$10$dDMpepfRBSEfnmdaPQhapO6tI.sV0xu99C4ZID.uC7LHSyqs3XGCm', NULL, NULL, '2026-01-18 09:47:05', '2026-01-18 09:47:05', '0958641721', '9 Phố Công', 'Cần Thơ', '43084', 'user'),
(92, 'Nguyễn Hữu Hùng', 'user76@nexttech.vn', 856, '2026-01-18 09:47:05', '$2y$10$2d/tL5.WsaxxEq9YE5i9TOGmHdJppkv9Ym/LiQlV0cSg8PEADX7vK', NULL, NULL, '2026-01-18 09:47:05', '2026-01-18 09:47:05', '0357376854', '5305 Phố Cầm', 'Hải Phòng', '92377', 'user'),
(93, 'Trịnh Anh Lan', 'user77@nexttech.vn', 4759, '2026-01-18 09:47:05', '$2y$10$UR/ZMk6zqyqdrvpHtuODY.idOhyqc6SwXTnm3okCwH3ylSppnY4lK', NULL, NULL, '2026-01-18 09:47:05', '2026-01-18 09:47:05', '0875746346', '57 Phố Lâm Mai Yến', 'Thái Nguyên', '39548', 'user'),
(94, 'Mai Thanh Bình', 'user78@nexttech.vn', 3585, '2026-01-18 09:47:05', '$2y$10$7iuojG.n5WGT1MrWTJmfK.yh3fTzsE.j4ReUF9LlAZ9UZbYmhaCIW', NULL, NULL, '2026-01-18 09:47:05', '2026-01-18 09:47:05', '0771203670', '7 Phố Uông Hiền Khánh', 'Quy Nhơn', '88655', 'user'),
(95, 'Phạm Văn Yến', 'user79@nexttech.vn', 3098, '2026-01-18 09:47:05', '$2y$10$TDbd1IllxTZbEEQx3j.eJOhJd5C0r7rk82fOw4kd.7DtRjwfX1Bqa', NULL, NULL, '2026-01-18 09:47:05', '2026-01-18 09:47:05', '0886739975', '34 Phố Lạc', 'Cần Thơ', '33329', 'user'),
(96, 'Đặng Văn Bình', 'user80@nexttech.vn', 1679, '2026-01-18 09:47:05', '$2y$10$G36KZ6A.niEzNVP/V8e24OKj1g9tSBA5sXhz/34J6Q.joRNtjwiuO', NULL, NULL, '2026-01-18 09:47:05', '2026-01-18 09:47:05', '0352298603', '3482 Phố Bạch', 'Hải Phòng', '95386', 'user'),
(97, 'Mai Tuấn Vy', 'user81@nexttech.vn', 78, '2026-01-18 09:47:05', '$2y$10$dhPWluJ.zO1W9xIBug/3xuKaxb/gTOlXNySsOl8Afe2L9ODQ9Gtai', NULL, NULL, '2026-01-18 09:47:05', '2026-01-18 09:47:05', '0634834998', '9220 Phố Đới Lĩnh Phúc', 'Quy Nhơn', '74896', 'user'),
(98, 'Huỳnh Tuấn Phong', 'user82@nexttech.vn', 3005, '2026-01-18 09:47:05', '$2y$10$3OniPzDxKuPsFa/ShlGT1uAf.dQ.rm/cR5NQdg41YaYBwL3zrGO0S', NULL, NULL, '2026-01-18 09:47:05', '2026-01-18 09:47:05', '0315900939', '856 Phố Bế Đan Yên', 'Quy Nhơn', '93476', 'user'),
(99, 'Hồ Hoàng Vy', 'user83@nexttech.vn', 1544, '2026-01-18 09:47:05', '$2y$10$htnh5AWfV/XTB/6VWSHMIepjK9WQqzoAu/Sybhjs9t/fSk6/wE6BK', NULL, NULL, '2026-01-18 09:47:05', '2026-01-18 09:47:05', '0362755041', '108 Phố Lại', 'Thái Nguyên', '76323', 'user'),
(100, 'Dương Anh Hương', 'user84@nexttech.vn', 4493, '2026-01-18 09:47:06', '$2y$10$MsOuNzlcldO35ldQ.A/TyOV3CtY47RzZoth5O1o2Q/2HYho4YI0KS', NULL, NULL, '2026-01-18 09:47:06', '2026-01-18 09:47:06', '0886254866', '498 Phố Đàm', 'Hải Phòng', '55280', 'user'),
(101, 'Hoàng Thanh An', 'user85@nexttech.vn', 1060, '2026-01-18 09:47:06', '$2y$10$DPMezybET5Zxk5R5VnQHhev3lzqDwrW9o5Us7IOqmEy3ctcJ0sNkW', NULL, NULL, '2026-01-18 09:47:06', '2026-01-18 09:47:06', '0348449230', '86 Phố Lữ', 'Biên Hòa', '90246', 'user'),
(102, 'Dương Hoàng Vinh', 'user86@nexttech.vn', 3783, '2026-01-18 09:47:06', '$2y$10$lW/v/qdLcmNC8loCLyAaa.aVB4.gxeWt8P8xH1prAaQbkFNP9WhZ.', NULL, NULL, '2026-01-18 09:47:06', '2026-01-18 09:47:06', '0366430772', '151 Phố Mẫn Phụng Châu', 'Hải Phòng', '29623', 'user'),
(103, 'Dương Tuấn Chi', 'user87@nexttech.vn', 2282, '2026-01-18 09:47:06', '$2y$10$8Q31i4WSGiuJE/c5O7kite6QK.va.ZMd2YpiI8mHIs2ASf8jnExGC', NULL, NULL, '2026-01-18 09:47:06', '2026-01-18 09:47:06', '0728902253', '4 Phố Khưu Khuê Cẩn', 'Cần Thơ', '50774', 'user'),
(104, 'Hoàng Minh Mai', 'user88@nexttech.vn', 4737, '2026-01-18 09:47:06', '$2y$10$hx8vPhn1q7attmyH0Y3UAOwbf68CRKD9Is/Kb9i53LPtVSBI2/H7y', NULL, NULL, '2026-01-18 09:47:06', '2026-01-18 09:47:06', '0425958858', '81 Phố Thy', 'Hồ Chí Minh', '23029', 'user'),
(105, 'Đinh Đức Hằng', 'user89@nexttech.vn', 3109, '2026-01-18 09:47:06', '$2y$10$bVGFWfpNbcgU6VOLQpt5N.xzdiY.1TTPcTXFScEATkotuAJOCfsG2', NULL, NULL, '2026-01-18 09:47:06', '2026-01-18 09:47:06', '0873137549', '2 Phố Bì', 'Hạ Long', '51479', 'user'),
(106, 'Võ Tuấn Cường', 'user90@nexttech.vn', 2745, '2026-01-18 09:47:06', '$2y$10$dViD1rre1gSaxwJMrA2DzegMJ1jw2QXYSZ0aJcClJSwthUNwFm3PG', NULL, NULL, '2026-01-18 09:47:06', '2026-01-18 09:47:06', '0865230124', '920 Phố Lưu Đan Duệ', 'Quy Nhơn', '10789', 'user'),
(107, 'Lê Thị Quân', 'user91@nexttech.vn', 3978, '2026-01-18 09:47:06', '$2y$10$aAhUuojoZYorH0sstlRDG.CIiD9UcZv/xk/9KCHNUJP63RCjQlXkK', NULL, NULL, '2026-01-18 09:47:06', '2026-01-18 09:47:06', '0990210666', '8806 Phố Ông Sinh Tiến', 'Vũng Tàu', '23639', 'user'),
(108, 'Dương Văn Mai', 'user92@nexttech.vn', 31, '2026-01-18 09:47:07', '$2y$10$PS4re/AZUFSxVkGmOxz48e2S59VM68z0X1P.DfNRzfM7F5UFjuDYK', NULL, NULL, '2026-01-18 09:47:07', '2026-01-18 09:47:07', '0889691893', '77 Phố Từ', 'Hạ Long', '13427', 'user'),
(109, 'Hoàng Thanh Chii', 'user93@nexttech.vn', 3508, '2026-01-18 09:47:07', '$2y$10$Thg5H8zUkwm58aBzRB0dnuhtsyFPWzE86K1Ep3bNSsLVaVY/.PpRK', NULL, NULL, '2026-01-18 09:47:07', '2026-01-18 09:58:58', '0655494933', '6265 Phố Khưu', 'Vinh', '27949', 'user'),
(110, 'Đặng Hoàng Lan', 'user94@nexttech.vn', 2469, '2026-01-18 09:47:07', '$2y$10$UNyJQAI.MDBnwqrDpuhc0eEGV3rjmTVRZrl1Tzi5f1PFo6qfqSZ0u', NULL, NULL, '2026-01-18 09:47:07', '2026-01-18 09:47:07', '0855924719', '1 Phố Ty Vi Mẫn', 'Biên Hòa', '37675', 'user'),
(111, 'Đỗ Thị Lan', 'user95@nexttech.vn', 2000, '2026-01-18 09:47:07', '$2y$10$8YD/LXuErgZ3rb5eL9295.6EGgJGUgs5.EpmUE1vIBU7kTPl.MMZi', NULL, NULL, '2026-01-18 09:47:07', '2026-02-05 14:30:50', '0373235713', '4 Phố Đài', 'Huế', '79145', 'user'),
(112, 'Nguyễn Hữu Huyền', 'user96@nexttech.vn', 4716, '2026-01-18 09:47:07', '$2y$10$d0kXtvGIpxwSwGasxH7A/eY624TVx0ey.AxekJ32NCCRJEfgYYI/a', NULL, NULL, '2026-01-18 09:47:07', '2026-01-18 09:47:07', '0541859347', '5698 Phố Ân', 'Hà Nội', '81324', 'user'),
(113, 'Huỳnh Quốc Lan', 'user97@nexttech.vn', 3897, '2026-01-18 09:47:07', '$2y$10$lPq2Y49DMqxo8il/5Xcnm.pu9hFkc0Iyj2c/wAnwBJObHJ63HgfCe', NULL, NULL, '2026-01-18 09:47:07', '2026-01-18 09:47:07', '0766926000', '8 Phố Tôn', 'Vũng Tàu', '51690', 'user'),
(114, 'Hồ Hoàng Chi', 'user98@nexttech.vn', 1904, '2026-01-18 09:47:07', '$2y$10$8VjbB9J0jFEZVwHQ6rJQFuL6Gy52RwDlxqsUV54lQY0c6x2UrMh4W', NULL, NULL, '2026-01-18 09:47:07', '2026-01-18 09:47:07', '0734929950', '33 Phố Lê Giang Án', 'Cần Thơ', '78309', 'user'),
(115, 'Phan Văn Phong', 'user99@nexttech.vn', 3770, '2026-01-18 09:47:07', '$2y$10$nAQzC57lorHb0LQLQcAz5eM.MtGoypAL/dN3K3sFsGCRBbGtEP7k.', NULL, NULL, '2026-01-18 09:47:07', '2026-01-18 09:47:07', '0350794808', '62 Phố Hứa Quân Uy', 'Vinh', '64072', 'user'),
(116, 'Võ Quốc Tài', 'user100@nexttech.vn', 302, '2026-01-18 09:47:07', '$2y$10$5Ufb8E1FkzDomhLGjWefiecoE89.TBYY9qJGB/1bez.tAacykpKXi', NULL, NULL, '2026-01-18 09:47:07', '2026-01-18 09:47:07', '0742309017', '35 Phố Mang Linh Phượng', 'Nha Trang', '77040', 'user'),
(117, 'TEST1', 'vebem82824@cimario.com', 1960, '2026-02-05 15:11:36', '$2y$10$.MGbT3RRbU9SlksSRXKwHuT4z821njEsteQ8HsMQPgWi9NDjLiEMK', NULL, NULL, '2026-02-05 15:11:05', '2026-02-05 15:29:50', '0123456789', NULL, NULL, NULL, 'user'),
(118, 'tesst2', 'jifan57141@cimario.com', 1860, '2026-02-06 02:49:03', '$2y$10$8VZHTYaGPIdqQTfjNOBbSevxKjGwOb/CjvLD8dVp20aUkwLxXeGha', NULL, NULL, '2026-02-06 02:48:38', '2026-02-06 03:01:24', '0123456789', NULL, NULL, NULL, 'user'),
(119, 'Ánh Đặng', 'dangngocanh1601@gmail.com', 40, NULL, '$2y$10$dCuefi.f3Vofk4lG.4BaVegD0sj36GTG4HGlb5c1VQpcSuvKUNIRu', '106826325478136376926', NULL, '2026-02-09 04:03:03', '2026-03-01 06:34:59', NULL, NULL, NULL, NULL, 'user'),
(120, 'Ánh Đặng', 'anhd27695@gmail.com', 115, NULL, '$2y$10$JoM9YF61kHJTnmh25Czo2.HGycBAMd81NyY./i2OW5r.XNeBzVz/O', '107055603325042390640', NULL, '2026-03-02 04:21:51', '2026-03-08 13:43:47', NULL, NULL, NULL, NULL, 'user'),
(122, 'Khánh', 'khanh123@gmail.com', 0, NULL, '$2y$10$GmGhngaz3hKeZ1y.hzrAmOdQTUVtEM5a/SGf7woz/RqNLoArq/adC', NULL, NULL, '2026-03-08 05:11:16', '2026-03-08 05:11:16', '0333345678', NULL, NULL, NULL, 'user');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `vouchers`
--

CREATE TABLE `vouchers` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `code` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `type` enum('percentage','fixed') NOT NULL DEFAULT 'percentage',
  `value` decimal(10,2) NOT NULL,
  `min_order_value` decimal(10,2) NOT NULL DEFAULT 0.00,
  `max_discount` decimal(10,2) DEFAULT NULL,
  `usage_limit` int(11) DEFAULT NULL,
  `used_count` int(11) NOT NULL DEFAULT 0,
  `start_date` datetime NOT NULL,
  `end_date` datetime NOT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `vouchers`
--

INSERT INTO `vouchers` (`id`, `user_id`, `code`, `name`, `description`, `type`, `value`, `min_order_value`, `max_discount`, `usage_limit`, `used_count`, `start_date`, `end_date`, `is_active`, `created_at`, `updated_at`) VALUES
(1, NULL, 'TEST1', 'test', NULL, 'percentage', 10.00, 50000000.00, 500000.00, NULL, 0, '2025-12-26 09:09:37', '2025-12-28 16:04:00', 1, '2025-12-26 02:05:30', '2025-12-26 02:05:30'),
(2, NULL, 'WELCOME10', 'Giảm 10% cho đơn hàng đầu tiên', 'Giảm 10% cho đơn hàng đầu tiên, tối đa 100.000đ', 'percentage', 10.00, 500000.00, 100000.00, 100, 2, '2025-12-19 10:00:38', '2026-03-26 10:00:38', 1, '2025-12-26 03:00:38', '2025-12-26 14:21:29'),
(3, NULL, 'SALE50K', 'Giảm 50.000đ', 'Giảm 50.000đ cho đơn hàng từ 1.000.000đ', 'fixed', 50000.00, 1000000.00, NULL, 50, 0, '2025-12-19 10:00:38', '2026-02-26 10:00:38', 1, '2025-12-26 03:00:38', '2025-12-26 03:00:38'),
(4, NULL, 'FREESHIP', 'Miễn phí vận chuyển', 'Miễn phí vận chuyển cho đơn hàng từ 500.000đ', 'fixed', 50000.00, 500000.00, NULL, 200, 0, '2025-12-19 10:00:38', '2026-06-26 10:00:38', 1, '2025-12-26 03:00:38', '2025-12-26 03:00:38'),
(5, NULL, 'MEGA20', 'Giảm 20% - Mega Sale', 'Giảm 20% cho đơn hàng từ 2.000.000đ, tối đa 500.000đ', 'percentage', 20.00, 2000000.00, 500000.00, 30, 0, '2025-12-19 10:00:38', '2026-01-26 10:00:38', 1, '2025-12-26 03:00:38', '2025-12-26 03:00:38'),
(6, NULL, 'VIP100K', 'Giảm 100.000đ - VIP', 'Giảm 100.000đ cho đơn hàng từ 3.000.000đ', 'fixed', 100000.00, 3000000.00, NULL, 20, 0, '2025-12-19 10:00:38', '2026-01-26 10:00:38', 1, '2025-12-26 03:00:38', '2025-12-26 03:00:38'),
(7, NULL, 'WELCOMETVM', 'Voucher Chào Mừng', 'Mã giảm giá 10% tối đa 100k cho khách hàng mới đăng ký newsletter', 'percentage', 10.00, 0.00, 100000.00, NULL, 0, '2025-12-27 13:16:42', '2026-12-27 13:16:42', 1, '2025-12-27 06:16:42', '2025-12-27 06:16:42'),
(10, 118, 'LUCKY-NLCLZN5L', 'Miễn phí ship', 'Phần thưởng từ Vòng quay may mắn - Hết hạn sau 15 ngày', 'fixed', 0.00, 0.00, NULL, 1, 0, '2026-02-06 09:56:46', '2026-02-21 09:56:46', 1, '2026-02-06 02:56:46', '2026-02-06 02:56:46'),
(13, 1, 'LUCKY-HIEGYLDT', 'Giảm 10%', 'Phần thưởng từ Vòng quay may mắn - Hết hạn sau 15 ngày', 'percentage', 10.00, 100000.00, 500000.00, 1, 0, '2026-02-09 10:32:23', '2026-02-24 10:32:23', 1, '2026-02-09 03:32:23', '2026-02-09 03:32:23'),
(14, 119, 'LUCKY-Z4M0MOKO', 'Giảm 10%', 'Phần thưởng từ Vòng quay may mắn - Hết hạn sau 15 ngày', 'percentage', 10.00, 100000.00, 500000.00, 1, 1, '2026-02-28 12:42:54', '2026-03-15 12:42:54', 1, '2026-02-28 05:42:54', '2026-03-01 05:28:17'),
(15, 120, 'LUCKY-IFGVZ1JZ', 'Voucher 50K', 'Phần thưởng từ Vòng quay may mắn - Hết hạn sau 15 ngày', 'fixed', 50000.00, 100000.00, NULL, 1, 0, '2026-03-02 11:30:33', '2026-03-17 11:30:33', 1, '2026-03-02 04:30:33', '2026-03-02 04:30:33'),
(16, 120, 'LUCKY-ZDEGU7JM', 'Giảm 10%', 'Phần thưởng từ Vòng quay may mắn - Hết hạn sau 15 ngày', 'percentage', 10.00, 100000.00, 500000.00, 1, 0, '2026-03-07 22:24:35', '2026-03-22 22:24:35', 1, '2026-03-07 15:24:35', '2026-03-07 15:24:35');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `wishlists`
--

CREATE TABLE `wishlists` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `product_id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `wishlists`
--

INSERT INTO `wishlists` (`id`, `user_id`, `product_id`, `created_at`, `updated_at`) VALUES
(15, 119, 77, '2026-02-28 03:07:44', '2026-02-28 03:07:44'),
(16, 119, 72, '2026-02-28 03:07:46', '2026-02-28 03:07:46');

--
-- Chỉ mục cho các bảng đã đổ
--

--
-- Chỉ mục cho bảng `brands`
--
ALTER TABLE `brands`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `brands_slug_unique` (`slug`);

--
-- Chỉ mục cho bảng `carts`
--
ALTER TABLE `carts`
  ADD PRIMARY KEY (`id`),
  ADD KEY `carts_user_id_foreign` (`user_id`);

--
-- Chỉ mục cho bảng `cart_items`
--
ALTER TABLE `cart_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `cart_items_product_id_foreign` (`product_id`),
  ADD KEY `cart_items_user_id_foreign` (`user_id`),
  ADD KEY `cart_items_flash_sale_id_foreign` (`flash_sale_id`);

--
-- Chỉ mục cho bảng `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `categories_slug_unique` (`slug`);

--
-- Chỉ mục cho bảng `contacts`
--
ALTER TABLE `contacts`
  ADD PRIMARY KEY (`id`),
  ADD KEY `contacts_status_index` (`status`),
  ADD KEY `contacts_created_at_index` (`created_at`);

--
-- Chỉ mục cho bảng `contact_messages`
--
ALTER TABLE `contact_messages`
  ADD PRIMARY KEY (`id`);

--
-- Chỉ mục cho bảng `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Chỉ mục cho bảng `flash_sales`
--
ALTER TABLE `flash_sales`
  ADD PRIMARY KEY (`id`);

--
-- Chỉ mục cho bảng `flash_sale_products`
--
ALTER TABLE `flash_sale_products`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `flash_sale_products_flash_sale_id_product_id_unique` (`flash_sale_id`,`product_id`),
  ADD KEY `flash_sale_products_product_id_foreign` (`product_id`);

--
-- Chỉ mục cho bảng `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Chỉ mục cho bảng `newsletter_subscriptions`
--
ALTER TABLE `newsletter_subscriptions`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `newsletter_subscriptions_email_unique` (`email`),
  ADD UNIQUE KEY `newsletter_subscriptions_unsubscribe_token_unique` (`unsubscribe_token`),
  ADD KEY `newsletter_subscriptions_email_index` (`email`),
  ADD KEY `newsletter_subscriptions_status_index` (`status`),
  ADD KEY `newsletter_subscriptions_unsubscribe_token_index` (`unsubscribe_token`);

--
-- Chỉ mục cho bảng `notifications`
--
ALTER TABLE `notifications`
  ADD PRIMARY KEY (`id`),
  ADD KEY `notifications_user_id_foreign` (`user_id`),
  ADD KEY `notifications_contact_id_foreign` (`contact_id`);

--
-- Chỉ mục cho bảng `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `orders_order_number_unique` (`order_number`),
  ADD KEY `orders_user_id_foreign` (`user_id`);

--
-- Chỉ mục cho bảng `order_items`
--
ALTER TABLE `order_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `order_items_order_id_foreign` (`order_id`),
  ADD KEY `order_items_product_id_foreign` (`product_id`),
  ADD KEY `order_items_flash_sale_id_foreign` (`flash_sale_id`);

--
-- Chỉ mục cho bảng `password_resets`
--
ALTER TABLE `password_resets`
  ADD PRIMARY KEY (`email`);

--
-- Chỉ mục cho bảng `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `personal_access_tokens_token_unique` (`token`),
  ADD KEY `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`,`tokenable_id`);

--
-- Chỉ mục cho bảng `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `products_slug_unique` (`slug`),
  ADD UNIQUE KEY `products_sku_unique` (`sku`),
  ADD KEY `products_category_id_foreign` (`category_id`),
  ADD KEY `products_brand_id_foreign` (`brand_id`);

--
-- Chỉ mục cho bảng `product_images`
--
ALTER TABLE `product_images`
  ADD PRIMARY KEY (`id`),
  ADD KEY `product_images_product_id_foreign` (`product_id`);

--
-- Chỉ mục cho bảng `product_variants`
--
ALTER TABLE `product_variants`
  ADD PRIMARY KEY (`id`),
  ADD KEY `product_variants_product_id_color_name_index` (`product_id`,`color_name`);

--
-- Chỉ mục cho bảng `product_variant_images`
--
ALTER TABLE `product_variant_images`
  ADD PRIMARY KEY (`id`),
  ADD KEY `product_variant_images_variant_id_index` (`variant_id`);

--
-- Chỉ mục cho bảng `reviews`
--
ALTER TABLE `reviews`
  ADD PRIMARY KEY (`id`),
  ADD KEY `reviews_product_id_foreign` (`product_id`),
  ADD KEY `reviews_user_id_foreign` (`user_id`);

--
-- Chỉ mục cho bảng `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`);

--
-- Chỉ mục cho bảng `vouchers`
--
ALTER TABLE `vouchers`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `vouchers_code_unique` (`code`),
  ADD KEY `vouchers_user_id_foreign` (`user_id`);

--
-- Chỉ mục cho bảng `wishlists`
--
ALTER TABLE `wishlists`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `wishlists_user_id_product_id_unique` (`user_id`,`product_id`),
  ADD KEY `wishlists_product_id_foreign` (`product_id`);

--
-- AUTO_INCREMENT cho các bảng đã đổ
--

--
-- AUTO_INCREMENT cho bảng `brands`
--
ALTER TABLE `brands`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT cho bảng `carts`
--
ALTER TABLE `carts`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT cho bảng `cart_items`
--
ALTER TABLE `cart_items`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=65;

--
-- AUTO_INCREMENT cho bảng `categories`
--
ALTER TABLE `categories`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT cho bảng `contacts`
--
ALTER TABLE `contacts`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT cho bảng `contact_messages`
--
ALTER TABLE `contact_messages`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT cho bảng `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT cho bảng `flash_sales`
--
ALTER TABLE `flash_sales`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT cho bảng `flash_sale_products`
--
ALTER TABLE `flash_sale_products`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT cho bảng `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=39;

--
-- AUTO_INCREMENT cho bảng `newsletter_subscriptions`
--
ALTER TABLE `newsletter_subscriptions`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT cho bảng `notifications`
--
ALTER TABLE `notifications`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=66;

--
-- AUTO_INCREMENT cho bảng `orders`
--
ALTER TABLE `orders`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=375;

--
-- AUTO_INCREMENT cho bảng `order_items`
--
ALTER TABLE `order_items`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=854;

--
-- AUTO_INCREMENT cho bảng `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT cho bảng `products`
--
ALTER TABLE `products`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=110;

--
-- AUTO_INCREMENT cho bảng `product_images`
--
ALTER TABLE `product_images`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=30;

--
-- AUTO_INCREMENT cho bảng `product_variants`
--
ALTER TABLE `product_variants`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT cho bảng `product_variant_images`
--
ALTER TABLE `product_variant_images`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT cho bảng `reviews`
--
ALTER TABLE `reviews`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT cho bảng `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=123;

--
-- AUTO_INCREMENT cho bảng `vouchers`
--
ALTER TABLE `vouchers`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT cho bảng `wishlists`
--
ALTER TABLE `wishlists`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- Các ràng buộc cho các bảng đã đổ
--

--
-- Các ràng buộc cho bảng `carts`
--
ALTER TABLE `carts`
  ADD CONSTRAINT `carts_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Các ràng buộc cho bảng `cart_items`
--
ALTER TABLE `cart_items`
  ADD CONSTRAINT `cart_items_flash_sale_id_foreign` FOREIGN KEY (`flash_sale_id`) REFERENCES `flash_sales` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `cart_items_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `cart_items_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Các ràng buộc cho bảng `flash_sale_products`
--
ALTER TABLE `flash_sale_products`
  ADD CONSTRAINT `flash_sale_products_flash_sale_id_foreign` FOREIGN KEY (`flash_sale_id`) REFERENCES `flash_sales` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `flash_sale_products_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE;

--
-- Các ràng buộc cho bảng `notifications`
--
ALTER TABLE `notifications`
  ADD CONSTRAINT `notifications_contact_id_foreign` FOREIGN KEY (`contact_id`) REFERENCES `contacts` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `notifications_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Các ràng buộc cho bảng `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `orders_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Các ràng buộc cho bảng `order_items`
--
ALTER TABLE `order_items`
  ADD CONSTRAINT `order_items_flash_sale_id_foreign` FOREIGN KEY (`flash_sale_id`) REFERENCES `flash_sales` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `order_items_order_id_foreign` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `order_items_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE;

--
-- Các ràng buộc cho bảng `products`
--
ALTER TABLE `products`
  ADD CONSTRAINT `products_brand_id_foreign` FOREIGN KEY (`brand_id`) REFERENCES `brands` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `products_category_id_foreign` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE CASCADE;

--
-- Các ràng buộc cho bảng `product_images`
--
ALTER TABLE `product_images`
  ADD CONSTRAINT `product_images_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE;

--
-- Các ràng buộc cho bảng `product_variants`
--
ALTER TABLE `product_variants`
  ADD CONSTRAINT `product_variants_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE;

--
-- Các ràng buộc cho bảng `product_variant_images`
--
ALTER TABLE `product_variant_images`
  ADD CONSTRAINT `product_variant_images_variant_id_foreign` FOREIGN KEY (`variant_id`) REFERENCES `product_variants` (`id`) ON DELETE CASCADE;

--
-- Các ràng buộc cho bảng `reviews`
--
ALTER TABLE `reviews`
  ADD CONSTRAINT `reviews_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `reviews_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Các ràng buộc cho bảng `vouchers`
--
ALTER TABLE `vouchers`
  ADD CONSTRAINT `vouchers_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Các ràng buộc cho bảng `wishlists`
--
ALTER TABLE `wishlists`
  ADD CONSTRAINT `wishlists_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `wishlists_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
