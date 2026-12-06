-- phpMyAdmin SQL Dump (Generated Complete & Restructured)
-- Database: `dbbnnkbjm`
-- Perubahan:
--   1. Role id=2 ('admin') -> 'super_admin'
--   2. Role id=3 ('editor') -> 'admin' (gabungan editor + author)
--   3. Role id=4 ('author') dihapus
--   4. Akun lama id=26 & id=27 dihapus, diganti akun baru id=29 (role_id=3 / admin)
--   5. Seluruh relasi user_id/resolved_by milik 26 & 27 dialihkan ke id=29

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";

/*!40101 SET NAMES utf8mb4 */;

-- --------------------------------------------------------
-- Table structure for table `article_category`
-- --------------------------------------------------------

DROP TABLE IF EXISTS `article_category`;
CREATE TABLE `article_category` (
  `article_id` bigint(20) NOT NULL,
  `category_id` bigint(20) NOT NULL,
  PRIMARY KEY (`article_id`, `category_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table `article_category`

INSERT INTO `article_category` (`article_id`, `category_id`) VALUES (30, 1);
INSERT INTO `article_category` (`article_id`, `category_id`) VALUES (31, 1);
INSERT INTO `article_category` (`article_id`, `category_id`) VALUES (31, 5);
INSERT INTO `article_category` (`article_id`, `category_id`) VALUES (32, 3);
INSERT INTO `article_category` (`article_id`, `category_id`) VALUES (33, 1);
INSERT INTO `article_category` (`article_id`, `category_id`) VALUES (33, 3);
INSERT INTO `article_category` (`article_id`, `category_id`) VALUES (34, 1);
INSERT INTO `article_category` (`article_id`, `category_id`) VALUES (34, 3);
INSERT INTO `article_category` (`article_id`, `category_id`) VALUES (35, 1);
INSERT INTO `article_category` (`article_id`, `category_id`) VALUES (35, 3);
INSERT INTO `article_category` (`article_id`, `category_id`) VALUES (35, 10);
INSERT INTO `article_category` (`article_id`, `category_id`) VALUES (36, 1);
INSERT INTO `article_category` (`article_id`, `category_id`) VALUES (36, 3);
INSERT INTO `article_category` (`article_id`, `category_id`) VALUES (37, 1);
INSERT INTO `article_category` (`article_id`, `category_id`) VALUES (37, 3);
INSERT INTO `article_category` (`article_id`, `category_id`) VALUES (38, 1);
INSERT INTO `article_category` (`article_id`, `category_id`) VALUES (38, 5);
INSERT INTO `article_category` (`article_id`, `category_id`) VALUES (39, 1);
INSERT INTO `article_category` (`article_id`, `category_id`) VALUES (39, 6);
INSERT INTO `article_category` (`article_id`, `category_id`) VALUES (40, 9);
INSERT INTO `article_category` (`article_id`, `category_id`) VALUES (42, 2);
INSERT INTO `article_category` (`article_id`, `category_id`) VALUES (43, 10);
INSERT INTO `article_category` (`article_id`, `category_id`) VALUES (30, 12);
INSERT INTO `article_category` (`article_id`, `category_id`) VALUES (31, 12);
INSERT INTO `article_category` (`article_id`, `category_id`) VALUES (32, 12);
INSERT INTO `article_category` (`article_id`, `category_id`) VALUES (33, 12);
INSERT INTO `article_category` (`article_id`, `category_id`) VALUES (34, 12);
INSERT INTO `article_category` (`article_id`, `category_id`) VALUES (35, 12);
INSERT INTO `article_category` (`article_id`, `category_id`) VALUES (36, 12);
INSERT INTO `article_category` (`article_id`, `category_id`) VALUES (37, 12);
INSERT INTO `article_category` (`article_id`, `category_id`) VALUES (38, 12);
INSERT INTO `article_category` (`article_id`, `category_id`) VALUES (39, 12);
INSERT INTO `article_category` (`article_id`, `category_id`) VALUES (42, 12);
INSERT INTO `article_category` (`article_id`, `category_id`) VALUES (49, 12);
INSERT INTO `article_category` (`article_id`, `category_id`) VALUES (49, 1);
INSERT INTO `article_category` (`article_id`, `category_id`) VALUES (49, 4);
INSERT INTO `article_category` (`article_id`, `category_id`) VALUES (50, 12);
INSERT INTO `article_category` (`article_id`, `category_id`) VALUES (50, 1);
INSERT INTO `article_category` (`article_id`, `category_id`) VALUES (50, 3);

-- --------------------------------------------------------
-- Table structure for table `article_histories`
-- --------------------------------------------------------

DROP TABLE IF EXISTS `article_histories`;
CREATE TABLE `article_histories` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` bigint(20) NOT NULL,
  `article_id` bigint(20) NOT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table `article_histories`

INSERT INTO `article_histories` (`id`, `user_id`, `article_id`, `created_at`, `updated_at`) VALUES (88, 29, 31, '2026-11-07 13:08:34', '2026-11-07 13:08:34');
INSERT INTO `article_histories` (`id`, `user_id`, `article_id`, `created_at`, `updated_at`) VALUES (89, 29, 30, '2026-11-07 13:08:43', '2026-11-07 13:08:43');
INSERT INTO `article_histories` (`id`, `user_id`, `article_id`, `created_at`, `updated_at`) VALUES (90, 29, 33, '2026-11-07 13:14:23', '2026-11-07 13:14:23');
INSERT INTO `article_histories` (`id`, `user_id`, `article_id`, `created_at`, `updated_at`) VALUES (91, 29, 32, '2026-11-07 13:15:04', '2026-11-07 13:15:04');
INSERT INTO `article_histories` (`id`, `user_id`, `article_id`, `created_at`, `updated_at`) VALUES (92, 29, 33, '2026-11-07 13:15:12', '2026-11-07 13:15:12');
INSERT INTO `article_histories` (`id`, `user_id`, `article_id`, `created_at`, `updated_at`) VALUES (93, 29, 34, '2026-11-07 13:17:52', '2026-11-07 13:17:52');
INSERT INTO `article_histories` (`id`, `user_id`, `article_id`, `created_at`, `updated_at`) VALUES (94, 29, 35, '2026-11-07 13:24:44', '2026-11-07 13:24:44');
INSERT INTO `article_histories` (`id`, `user_id`, `article_id`, `created_at`, `updated_at`) VALUES (95, 29, 38, '2026-11-07 13:50:55', '2026-11-07 13:50:55');
INSERT INTO `article_histories` (`id`, `user_id`, `article_id`, `created_at`, `updated_at`) VALUES (96, 29, 38, '2026-11-07 13:55:05', '2026-11-07 13:55:05');
INSERT INTO `article_histories` (`id`, `user_id`, `article_id`, `created_at`, `updated_at`) VALUES (97, 29, 38, '2026-11-07 13:57:00', '2026-11-07 13:57:00');
INSERT INTO `article_histories` (`id`, `user_id`, `article_id`, `created_at`, `updated_at`) VALUES (98, 29, 38, '2026-11-07 13:57:01', '2026-11-07 13:57:01');
INSERT INTO `article_histories` (`id`, `user_id`, `article_id`, `created_at`, `updated_at`) VALUES (99, 29, 38, '2026-11-07 13:57:28', '2026-11-07 13:57:28');
INSERT INTO `article_histories` (`id`, `user_id`, `article_id`, `created_at`, `updated_at`) VALUES (100, 29, 31, '2026-11-07 13:57:54', '2026-11-07 13:57:54');
INSERT INTO `article_histories` (`id`, `user_id`, `article_id`, `created_at`, `updated_at`) VALUES (101, 29, 38, '2026-11-07 13:58:00', '2026-11-07 13:58:00');
INSERT INTO `article_histories` (`id`, `user_id`, `article_id`, `created_at`, `updated_at`) VALUES (102, 29, 38, '2026-11-07 14:00:35', '2026-11-07 14:00:35');
INSERT INTO `article_histories` (`id`, `user_id`, `article_id`, `created_at`, `updated_at`) VALUES (103, 29, 38, '2026-11-07 21:20:54', '2026-11-07 21:20:54');
INSERT INTO `article_histories` (`id`, `user_id`, `article_id`, `created_at`, `updated_at`) VALUES (104, 29, 40, '2026-11-08 07:10:56', '2026-11-08 07:10:56');
INSERT INTO `article_histories` (`id`, `user_id`, `article_id`, `created_at`, `updated_at`) VALUES (105, 29, 40, '2026-11-08 07:57:21', '2026-11-08 07:57:21');
INSERT INTO `article_histories` (`id`, `user_id`, `article_id`, `created_at`, `updated_at`) VALUES (106, 29, 40, '2026-11-08 08:07:16', '2026-11-08 08:07:16');
INSERT INTO `article_histories` (`id`, `user_id`, `article_id`, `created_at`, `updated_at`) VALUES (107, 29, 40, '2026-11-08 09:56:19', '2026-11-08 09:56:19');
INSERT INTO `article_histories` (`id`, `user_id`, `article_id`, `created_at`, `updated_at`) VALUES (108, 29, 40, '2026-11-08 09:58:41', '2026-11-08 09:58:41');
INSERT INTO `article_histories` (`id`, `user_id`, `article_id`, `created_at`, `updated_at`) VALUES (109, 29, 39, '2026-11-08 10:04:15', '2026-11-08 10:04:15');
INSERT INTO `article_histories` (`id`, `user_id`, `article_id`, `created_at`, `updated_at`) VALUES (110, 29, 42, '2026-11-08 10:15:24', '2026-11-08 10:15:24');
INSERT INTO `article_histories` (`id`, `user_id`, `article_id`, `created_at`, `updated_at`) VALUES (111, 29, 42, '2026-11-08 10:37:39', '2026-11-08 10:37:39');
INSERT INTO `article_histories` (`id`, `user_id`, `article_id`, `created_at`, `updated_at`) VALUES (112, 29, 42, '2026-11-08 10:45:08', '2026-11-08 10:45:08');
INSERT INTO `article_histories` (`id`, `user_id`, `article_id`, `created_at`, `updated_at`) VALUES (113, 29, 42, '2026-11-08 11:03:43', '2026-11-08 11:03:43');
INSERT INTO `article_histories` (`id`, `user_id`, `article_id`, `created_at`, `updated_at`) VALUES (114, 29, 42, '2026-11-08 11:03:51', '2026-11-08 11:03:51');
INSERT INTO `article_histories` (`id`, `user_id`, `article_id`, `created_at`, `updated_at`) VALUES (115, 29, 43, '2026-11-08 15:02:24', '2026-11-08 15:02:24');
INSERT INTO `article_histories` (`id`, `user_id`, `article_id`, `created_at`, `updated_at`) VALUES (116, 29, 43, '2026-11-08 15:10:35', '2026-11-08 15:10:35');
INSERT INTO `article_histories` (`id`, `user_id`, `article_id`, `created_at`, `updated_at`) VALUES (117, 29, 40, '2026-11-08 15:57:41', '2026-11-08 15:57:41');
INSERT INTO `article_histories` (`id`, `user_id`, `article_id`, `created_at`, `updated_at`) VALUES (118, 29, 40, '2026-11-08 16:23:04', '2026-11-08 16:23:04');
INSERT INTO `article_histories` (`id`, `user_id`, `article_id`, `created_at`, `updated_at`) VALUES (119, 29, 40, '2026-11-08 17:59:44', '2026-11-08 17:59:44');
INSERT INTO `article_histories` (`id`, `user_id`, `article_id`, `created_at`, `updated_at`) VALUES (120, 29, 40, '2026-11-08 18:01:30', '2026-11-08 18:01:30');
INSERT INTO `article_histories` (`id`, `user_id`, `article_id`, `created_at`, `updated_at`) VALUES (121, 29, 40, '2026-11-08 18:04:17', '2026-11-08 18:04:17');
INSERT INTO `article_histories` (`id`, `user_id`, `article_id`, `created_at`, `updated_at`) VALUES (122, 29, 40, '2026-11-08 18:05:02', '2026-11-08 18:05:02');
INSERT INTO `article_histories` (`id`, `user_id`, `article_id`, `created_at`, `updated_at`) VALUES (123, 29, 40, '2026-11-08 18:06:48', '2026-11-08 18:06:48');
INSERT INTO `article_histories` (`id`, `user_id`, `article_id`, `created_at`, `updated_at`) VALUES (124, 29, 40, '2026-11-08 18:07:39', '2026-11-08 18:07:39');
INSERT INTO `article_histories` (`id`, `user_id`, `article_id`, `created_at`, `updated_at`) VALUES (125, 29, 40, '2026-11-08 18:08:04', '2026-11-08 18:08:04');
INSERT INTO `article_histories` (`id`, `user_id`, `article_id`, `created_at`, `updated_at`) VALUES (126, 29, 40, '2026-11-08 18:12:19', '2026-11-08 18:12:19');
INSERT INTO `article_histories` (`id`, `user_id`, `article_id`, `created_at`, `updated_at`) VALUES (127, 29, 40, '2026-11-08 18:12:24', '2026-11-08 18:12:24');
INSERT INTO `article_histories` (`id`, `user_id`, `article_id`, `created_at`, `updated_at`) VALUES (128, 29, 40, '2026-11-08 18:37:31', '2026-11-08 18:37:31');
INSERT INTO `article_histories` (`id`, `user_id`, `article_id`, `created_at`, `updated_at`) VALUES (129, 29, 43, '2026-11-09 16:43:51', '2026-11-09 16:43:51');
INSERT INTO `article_histories` (`id`, `user_id`, `article_id`, `created_at`, `updated_at`) VALUES (130, 29, 43, '2026-11-09 23:47:19', '2026-11-09 23:47:19');
INSERT INTO `article_histories` (`id`, `user_id`, `article_id`, `created_at`, `updated_at`) VALUES (131, 29, 42, '2026-11-09 23:47:36', '2026-11-09 23:47:36');
INSERT INTO `article_histories` (`id`, `user_id`, `article_id`, `created_at`, `updated_at`) VALUES (132, 29, 43, '2026-11-09 23:48:02', '2026-11-09 23:48:02');
INSERT INTO `article_histories` (`id`, `user_id`, `article_id`, `created_at`, `updated_at`) VALUES (133, 29, 42, '2026-11-09 23:48:08', '2026-11-09 23:48:08');
INSERT INTO `article_histories` (`id`, `user_id`, `article_id`, `created_at`, `updated_at`) VALUES (134, 29, 38, '2026-11-09 23:48:12', '2026-11-09 23:48:12');
INSERT INTO `article_histories` (`id`, `user_id`, `article_id`, `created_at`, `updated_at`) VALUES (135, 29, 39, '2026-11-09 23:48:27', '2026-11-09 23:48:27');
INSERT INTO `article_histories` (`id`, `user_id`, `article_id`, `created_at`, `updated_at`) VALUES (136, 29, 38, '2026-11-09 23:48:43', '2026-11-09 23:48:43');
INSERT INTO `article_histories` (`id`, `user_id`, `article_id`, `created_at`, `updated_at`) VALUES (137, 29, 37, '2026-11-09 23:48:49', '2026-11-09 23:48:49');
INSERT INTO `article_histories` (`id`, `user_id`, `article_id`, `created_at`, `updated_at`) VALUES (138, 29, 36, '2026-11-09 23:48:59', '2026-11-09 23:48:59');
INSERT INTO `article_histories` (`id`, `user_id`, `article_id`, `created_at`, `updated_at`) VALUES (139, 29, 36, '2026-11-09 23:51:32', '2026-11-09 23:51:32');
INSERT INTO `article_histories` (`id`, `user_id`, `article_id`, `created_at`, `updated_at`) VALUES (140, 25, 30, '2026-11-10 01:44:35', '2026-11-10 01:44:35');
INSERT INTO `article_histories` (`id`, `user_id`, `article_id`, `created_at`, `updated_at`) VALUES (141, 29, 38, '2026-11-10 13:35:43', '2026-11-10 13:35:43');
INSERT INTO `article_histories` (`id`, `user_id`, `article_id`, `created_at`, `updated_at`) VALUES (142, 29, 43, '2026-11-10 14:57:38', '2026-11-10 14:57:38');
INSERT INTO `article_histories` (`id`, `user_id`, `article_id`, `created_at`, `updated_at`) VALUES (143, 29, 42, '2026-11-10 15:39:47', '2026-11-10 15:39:47');
INSERT INTO `article_histories` (`id`, `user_id`, `article_id`, `created_at`, `updated_at`) VALUES (144, 29, 42, '2026-11-10 16:06:17', '2026-11-10 16:06:17');
INSERT INTO `article_histories` (`id`, `user_id`, `article_id`, `created_at`, `updated_at`) VALUES (145, 29, 42, '2026-11-10 16:06:35', '2026-11-10 16:06:35');
INSERT INTO `article_histories` (`id`, `user_id`, `article_id`, `created_at`, `updated_at`) VALUES (146, 29, 42, '2026-11-10 16:06:41', '2026-11-10 16:06:41');
INSERT INTO `article_histories` (`id`, `user_id`, `article_id`, `created_at`, `updated_at`) VALUES (147, 29, 42, '2026-11-10 16:06:47', '2026-11-10 16:06:47');
INSERT INTO `article_histories` (`id`, `user_id`, `article_id`, `created_at`, `updated_at`) VALUES (148, 29, 42, '2026-11-10 16:07:00', '2026-11-10 16:07:00');
INSERT INTO `article_histories` (`id`, `user_id`, `article_id`, `created_at`, `updated_at`) VALUES (149, 25, 30, '2026-11-11 16:27:09', '2026-11-11 16:27:09');
INSERT INTO `article_histories` (`id`, `user_id`, `article_id`, `created_at`, `updated_at`) VALUES (150, 25, 31, '2026-11-11 18:03:13', '2026-11-11 18:03:13');
INSERT INTO `article_histories` (`id`, `user_id`, `article_id`, `created_at`, `updated_at`) VALUES (151, 25, 31, '2026-11-11 18:16:10', '2026-11-11 18:16:10');
INSERT INTO `article_histories` (`id`, `user_id`, `article_id`, `created_at`, `updated_at`) VALUES (152, 25, 31, '2026-11-11 18:26:58', '2026-11-11 18:26:58');
INSERT INTO `article_histories` (`id`, `user_id`, `article_id`, `created_at`, `updated_at`) VALUES (153, 25, 31, '2026-11-11 18:27:04', '2026-11-11 18:27:04');
INSERT INTO `article_histories` (`id`, `user_id`, `article_id`, `created_at`, `updated_at`) VALUES (154, 25, 31, '2026-11-11 18:27:11', '2026-11-11 18:27:11');
INSERT INTO `article_histories` (`id`, `user_id`, `article_id`, `created_at`, `updated_at`) VALUES (155, 25, 31, '2026-11-11 18:29:39', '2026-11-11 18:29:39');
INSERT INTO `article_histories` (`id`, `user_id`, `article_id`, `created_at`, `updated_at`) VALUES (156, 25, 31, '2026-11-11 18:51:45', '2026-11-11 18:51:45');
INSERT INTO `article_histories` (`id`, `user_id`, `article_id`, `created_at`, `updated_at`) VALUES (157, 25, 31, '2026-11-11 18:52:02', '2026-11-11 18:52:02');
INSERT INTO `article_histories` (`id`, `user_id`, `article_id`, `created_at`, `updated_at`) VALUES (158, 25, 31, '2026-11-11 18:55:06', '2026-11-11 18:55:06');
INSERT INTO `article_histories` (`id`, `user_id`, `article_id`, `created_at`, `updated_at`) VALUES (159, 25, 31, '2026-11-11 19:03:42', '2026-11-11 19:03:42');
INSERT INTO `article_histories` (`id`, `user_id`, `article_id`, `created_at`, `updated_at`) VALUES (160, 25, 31, '2026-11-11 19:17:32', '2026-11-11 19:17:32');
INSERT INTO `article_histories` (`id`, `user_id`, `article_id`, `created_at`, `updated_at`) VALUES (161, 25, 31, '2026-11-11 19:26:22', '2026-11-11 19:26:22');
INSERT INTO `article_histories` (`id`, `user_id`, `article_id`, `created_at`, `updated_at`) VALUES (162, 25, 31, '2026-11-11 19:31:30', '2026-11-11 19:31:30');
INSERT INTO `article_histories` (`id`, `user_id`, `article_id`, `created_at`, `updated_at`) VALUES (163, 25, 31, '2026-11-11 19:37:00', '2026-11-11 19:37:00');
INSERT INTO `article_histories` (`id`, `user_id`, `article_id`, `created_at`, `updated_at`) VALUES (164, 25, 31, '2026-11-11 19:37:15', '2026-11-11 19:37:15');
INSERT INTO `article_histories` (`id`, `user_id`, `article_id`, `created_at`, `updated_at`) VALUES (165, 25, 31, '2026-11-11 19:37:26', '2026-11-11 19:37:26');
INSERT INTO `article_histories` (`id`, `user_id`, `article_id`, `created_at`, `updated_at`) VALUES (166, 25, 31, '2026-11-11 19:46:48', '2026-11-11 19:46:48');
INSERT INTO `article_histories` (`id`, `user_id`, `article_id`, `created_at`, `updated_at`) VALUES (167, 25, 31, '2026-11-11 19:54:43', '2026-11-11 19:54:43');
INSERT INTO `article_histories` (`id`, `user_id`, `article_id`, `created_at`, `updated_at`) VALUES (168, 25, 30, '2026-11-11 20:02:12', '2026-11-11 20:02:12');
INSERT INTO `article_histories` (`id`, `user_id`, `article_id`, `created_at`, `updated_at`) VALUES (169, 25, 31, '2026-11-11 20:02:34', '2026-11-11 20:02:34');
INSERT INTO `article_histories` (`id`, `user_id`, `article_id`, `created_at`, `updated_at`) VALUES (170, 25, 31, '2026-11-11 20:19:14', '2026-11-11 20:19:14');
INSERT INTO `article_histories` (`id`, `user_id`, `article_id`, `created_at`, `updated_at`) VALUES (171, 25, 31, '2026-11-11 20:20:57', '2026-11-11 20:20:57');
INSERT INTO `article_histories` (`id`, `user_id`, `article_id`, `created_at`, `updated_at`) VALUES (172, 25, 31, '2026-11-11 20:24:15', '2026-11-11 20:24:15');
INSERT INTO `article_histories` (`id`, `user_id`, `article_id`, `created_at`, `updated_at`) VALUES (173, 25, 31, '2026-11-11 20:30:52', '2026-11-11 20:30:52');
INSERT INTO `article_histories` (`id`, `user_id`, `article_id`, `created_at`, `updated_at`) VALUES (174, 25, 31, '2026-11-11 20:35:20', '2026-11-11 20:35:20');
INSERT INTO `article_histories` (`id`, `user_id`, `article_id`, `created_at`, `updated_at`) VALUES (175, 25, 31, '2026-11-11 20:39:37', '2026-11-11 20:39:37');
INSERT INTO `article_histories` (`id`, `user_id`, `article_id`, `created_at`, `updated_at`) VALUES (176, 25, 31, '2026-11-11 20:44:15', '2026-11-11 20:44:15');
INSERT INTO `article_histories` (`id`, `user_id`, `article_id`, `created_at`, `updated_at`) VALUES (177, 25, 31, '2026-11-11 21:06:18', '2026-11-11 21:06:18');
INSERT INTO `article_histories` (`id`, `user_id`, `article_id`, `created_at`, `updated_at`) VALUES (178, 25, 31, '2026-11-11 21:10:20', '2026-11-11 21:10:20');
INSERT INTO `article_histories` (`id`, `user_id`, `article_id`, `created_at`, `updated_at`) VALUES (179, 25, 31, '2026-11-11 21:14:14', '2026-11-11 21:14:14');
INSERT INTO `article_histories` (`id`, `user_id`, `article_id`, `created_at`, `updated_at`) VALUES (180, 29, 31, '2026-11-11 21:20:22', '2026-11-11 21:20:22');
INSERT INTO `article_histories` (`id`, `user_id`, `article_id`, `created_at`, `updated_at`) VALUES (181, 29, 36, '2026-11-11 21:21:30', '2026-11-11 21:21:30');
INSERT INTO `article_histories` (`id`, `user_id`, `article_id`, `created_at`, `updated_at`) VALUES (182, 29, 31, '2026-11-11 21:21:54', '2026-11-11 21:21:54');
INSERT INTO `article_histories` (`id`, `user_id`, `article_id`, `created_at`, `updated_at`) VALUES (183, 29, 31, '2026-11-11 21:39:40', '2026-11-11 21:39:40');
INSERT INTO `article_histories` (`id`, `user_id`, `article_id`, `created_at`, `updated_at`) VALUES (184, 29, 31, '2026-11-11 21:40:56', '2026-11-11 21:40:56');
INSERT INTO `article_histories` (`id`, `user_id`, `article_id`, `created_at`, `updated_at`) VALUES (185, 29, 31, '2026-11-11 21:50:29', '2026-11-11 21:50:29');
INSERT INTO `article_histories` (`id`, `user_id`, `article_id`, `created_at`, `updated_at`) VALUES (186, 25, 36, '2026-11-11 21:58:26', '2026-11-11 21:58:26');
INSERT INTO `article_histories` (`id`, `user_id`, `article_id`, `created_at`, `updated_at`) VALUES (187, 25, 30, '2026-11-11 22:07:09', '2026-11-11 22:07:09');
INSERT INTO `article_histories` (`id`, `user_id`, `article_id`, `created_at`, `updated_at`) VALUES (188, 25, 30, '2026-11-11 22:24:54', '2026-11-11 22:24:54');
INSERT INTO `article_histories` (`id`, `user_id`, `article_id`, `created_at`, `updated_at`) VALUES (189, 25, 31, '2026-11-11 22:32:27', '2026-11-11 22:32:27');
INSERT INTO `article_histories` (`id`, `user_id`, `article_id`, `created_at`, `updated_at`) VALUES (190, 25, 38, '2026-11-11 22:32:42', '2026-11-11 22:32:42');
INSERT INTO `article_histories` (`id`, `user_id`, `article_id`, `created_at`, `updated_at`) VALUES (191, 25, 35, '2026-11-11 22:33:14', '2026-11-11 22:33:14');
INSERT INTO `article_histories` (`id`, `user_id`, `article_id`, `created_at`, `updated_at`) VALUES (192, 25, 30, '2026-11-11 22:34:03', '2026-11-11 22:34:03');
INSERT INTO `article_histories` (`id`, `user_id`, `article_id`, `created_at`, `updated_at`) VALUES (193, 25, 38, '2026-11-11 22:34:13', '2026-11-11 22:34:13');
INSERT INTO `article_histories` (`id`, `user_id`, `article_id`, `created_at`, `updated_at`) VALUES (194, 25, 38, '2026-11-11 22:47:54', '2026-11-11 22:47:54');
INSERT INTO `article_histories` (`id`, `user_id`, `article_id`, `created_at`, `updated_at`) VALUES (195, 25, 30, '2026-11-12 00:02:54', '2026-11-12 00:02:54');
INSERT INTO `article_histories` (`id`, `user_id`, `article_id`, `created_at`, `updated_at`) VALUES (196, 25, 30, '2026-11-12 00:29:17', '2026-11-12 00:29:17');
INSERT INTO `article_histories` (`id`, `user_id`, `article_id`, `created_at`, `updated_at`) VALUES (197, 25, 30, '2026-11-12 00:29:19', '2026-11-12 00:29:19');
INSERT INTO `article_histories` (`id`, `user_id`, `article_id`, `created_at`, `updated_at`) VALUES (198, 25, 30, '2026-11-12 00:30:39', '2026-11-12 00:30:39');
INSERT INTO `article_histories` (`id`, `user_id`, `article_id`, `created_at`, `updated_at`) VALUES (199, 25, 31, '2026-11-12 00:31:46', '2026-11-12 00:31:46');
INSERT INTO `article_histories` (`id`, `user_id`, `article_id`, `created_at`, `updated_at`) VALUES (200, 25, 31, '2026-11-12 00:33:45', '2026-11-12 00:33:45');
INSERT INTO `article_histories` (`id`, `user_id`, `article_id`, `created_at`, `updated_at`) VALUES (201, 25, 30, '2026-11-12 00:34:07', '2026-11-12 00:34:07');
INSERT INTO `article_histories` (`id`, `user_id`, `article_id`, `created_at`, `updated_at`) VALUES (202, 25, 30, '2026-11-12 00:50:34', '2026-11-12 00:50:34');
INSERT INTO `article_histories` (`id`, `user_id`, `article_id`, `created_at`, `updated_at`) VALUES (203, 25, 30, '2026-11-12 01:04:23', '2026-11-12 01:04:23');
INSERT INTO `article_histories` (`id`, `user_id`, `article_id`, `created_at`, `updated_at`) VALUES (204, 25, 30, '2026-11-12 01:09:15', '2026-11-12 01:09:15');
INSERT INTO `article_histories` (`id`, `user_id`, `article_id`, `created_at`, `updated_at`) VALUES (205, 25, 30, '2026-11-12 01:11:15', '2026-11-12 01:11:15');
INSERT INTO `article_histories` (`id`, `user_id`, `article_id`, `created_at`, `updated_at`) VALUES (206, 25, 30, '2026-11-12 01:11:19', '2026-11-12 01:11:19');
INSERT INTO `article_histories` (`id`, `user_id`, `article_id`, `created_at`, `updated_at`) VALUES (207, 25, 30, '2026-11-12 01:12:02', '2026-11-12 01:12:02');
INSERT INTO `article_histories` (`id`, `user_id`, `article_id`, `created_at`, `updated_at`) VALUES (208, 25, 30, '2026-11-12 01:12:15', '2026-11-12 01:12:15');
INSERT INTO `article_histories` (`id`, `user_id`, `article_id`, `created_at`, `updated_at`) VALUES (209, 25, 30, '2026-11-12 01:12:34', '2026-11-12 01:12:34');
INSERT INTO `article_histories` (`id`, `user_id`, `article_id`, `created_at`, `updated_at`) VALUES (210, 25, 30, '2026-11-12 01:12:41', '2026-11-12 01:12:41');
INSERT INTO `article_histories` (`id`, `user_id`, `article_id`, `created_at`, `updated_at`) VALUES (211, 25, 30, '2026-11-12 01:13:16', '2026-11-12 01:13:16');
INSERT INTO `article_histories` (`id`, `user_id`, `article_id`, `created_at`, `updated_at`) VALUES (212, 25, 30, '2026-11-12 01:13:31', '2026-11-12 01:13:31');
INSERT INTO `article_histories` (`id`, `user_id`, `article_id`, `created_at`, `updated_at`) VALUES (213, 25, 30, '2026-11-12 01:14:54', '2026-11-12 01:14:54');
INSERT INTO `article_histories` (`id`, `user_id`, `article_id`, `created_at`, `updated_at`) VALUES (214, 25, 30, '2026-11-12 01:16:22', '2026-11-12 01:16:22');
INSERT INTO `article_histories` (`id`, `user_id`, `article_id`, `created_at`, `updated_at`) VALUES (215, 25, 30, '2026-11-12 01:22:28', '2026-11-12 01:22:28');
INSERT INTO `article_histories` (`id`, `user_id`, `article_id`, `created_at`, `updated_at`) VALUES (216, 25, 42, '2026-11-12 01:26:27', '2026-11-12 01:26:27');
INSERT INTO `article_histories` (`id`, `user_id`, `article_id`, `created_at`, `updated_at`) VALUES (217, 25, 42, '2026-11-12 01:38:21', '2026-11-12 01:38:21');
INSERT INTO `article_histories` (`id`, `user_id`, `article_id`, `created_at`, `updated_at`) VALUES (218, 25, 42, '2026-11-12 01:39:04', '2026-11-12 01:39:04');
INSERT INTO `article_histories` (`id`, `user_id`, `article_id`, `created_at`, `updated_at`) VALUES (219, 25, 42, '2026-11-12 01:39:32', '2026-11-12 01:39:32');
INSERT INTO `article_histories` (`id`, `user_id`, `article_id`, `created_at`, `updated_at`) VALUES (220, 25, 42, '2026-11-12 01:39:44', '2026-11-12 01:39:44');
INSERT INTO `article_histories` (`id`, `user_id`, `article_id`, `created_at`, `updated_at`) VALUES (221, 25, 42, '2026-11-12 01:50:57', '2026-11-12 01:50:57');
INSERT INTO `article_histories` (`id`, `user_id`, `article_id`, `created_at`, `updated_at`) VALUES (222, 25, 38, '2026-11-12 01:51:37', '2026-11-12 01:51:37');
INSERT INTO `article_histories` (`id`, `user_id`, `article_id`, `created_at`, `updated_at`) VALUES (223, 25, 38, '2026-11-12 01:54:50', '2026-11-12 01:54:50');
INSERT INTO `article_histories` (`id`, `user_id`, `article_id`, `created_at`, `updated_at`) VALUES (224, 25, 30, '2026-11-12 02:18:04', '2026-11-12 02:18:04');
INSERT INTO `article_histories` (`id`, `user_id`, `article_id`, `created_at`, `updated_at`) VALUES (225, 25, 31, '2026-11-12 02:18:25', '2026-11-12 02:18:25');
INSERT INTO `article_histories` (`id`, `user_id`, `article_id`, `created_at`, `updated_at`) VALUES (226, 25, 42, '2026-11-12 02:18:41', '2026-11-12 02:18:41');
INSERT INTO `article_histories` (`id`, `user_id`, `article_id`, `created_at`, `updated_at`) VALUES (227, 25, 42, '2026-11-12 02:32:57', '2026-11-12 02:32:57');
INSERT INTO `article_histories` (`id`, `user_id`, `article_id`, `created_at`, `updated_at`) VALUES (228, 25, 40, '2026-11-12 02:32:58', '2026-11-12 02:32:58');
INSERT INTO `article_histories` (`id`, `user_id`, `article_id`, `created_at`, `updated_at`) VALUES (229, 25, 40, '2026-11-12 02:59:55', '2026-11-12 02:59:55');
INSERT INTO `article_histories` (`id`, `user_id`, `article_id`, `created_at`, `updated_at`) VALUES (230, 25, 40, '2026-11-12 03:00:08', '2026-11-12 03:00:08');
INSERT INTO `article_histories` (`id`, `user_id`, `article_id`, `created_at`, `updated_at`) VALUES (231, 25, 39, '2026-11-12 03:01:21', '2026-11-12 03:01:21');
INSERT INTO `article_histories` (`id`, `user_id`, `article_id`, `created_at`, `updated_at`) VALUES (232, 25, 39, '2026-11-12 03:11:50', '2026-11-12 03:11:50');
INSERT INTO `article_histories` (`id`, `user_id`, `article_id`, `created_at`, `updated_at`) VALUES (233, 25, 39, '2026-11-12 03:13:09', '2026-11-12 03:13:09');
INSERT INTO `article_histories` (`id`, `user_id`, `article_id`, `created_at`, `updated_at`) VALUES (234, 25, 39, '2026-11-12 03:24:32', '2026-11-12 03:24:32');
INSERT INTO `article_histories` (`id`, `user_id`, `article_id`, `created_at`, `updated_at`) VALUES (235, 25, 39, '2026-11-12 03:24:34', '2026-11-12 03:24:34');
INSERT INTO `article_histories` (`id`, `user_id`, `article_id`, `created_at`, `updated_at`) VALUES (236, 25, 39, '2026-11-12 03:44:23', '2026-11-12 03:44:23');
INSERT INTO `article_histories` (`id`, `user_id`, `article_id`, `created_at`, `updated_at`) VALUES (237, 25, 30, '2026-11-12 03:50:01', '2026-11-12 03:50:01');
INSERT INTO `article_histories` (`id`, `user_id`, `article_id`, `created_at`, `updated_at`) VALUES (238, 29, 30, '2026-11-12 03:55:18', '2026-11-12 03:55:18');
INSERT INTO `article_histories` (`id`, `user_id`, `article_id`, `created_at`, `updated_at`) VALUES (239, 25, 30, '2026-11-12 03:56:48', '2026-11-12 03:56:48');
INSERT INTO `article_histories` (`id`, `user_id`, `article_id`, `created_at`, `updated_at`) VALUES (240, 25, 30, '2026-11-12 03:58:29', '2026-11-12 03:58:29');
INSERT INTO `article_histories` (`id`, `user_id`, `article_id`, `created_at`, `updated_at`) VALUES (241, 29, 30, '2026-11-12 03:59:04', '2026-11-12 03:59:04');
INSERT INTO `article_histories` (`id`, `user_id`, `article_id`, `created_at`, `updated_at`) VALUES (242, 29, 40, '2026-11-12 03:59:52', '2026-11-12 03:59:52');
INSERT INTO `article_histories` (`id`, `user_id`, `article_id`, `created_at`, `updated_at`) VALUES (243, 29, 43, '2026-11-12 04:15:59', '2026-11-12 04:15:59');
INSERT INTO `article_histories` (`id`, `user_id`, `article_id`, `created_at`, `updated_at`) VALUES (244, 29, 43, '2026-11-12 04:16:20', '2026-11-12 04:16:20');
INSERT INTO `article_histories` (`id`, `user_id`, `article_id`, `created_at`, `updated_at`) VALUES (245, 29, 42, '2026-11-12 04:16:30', '2026-11-12 04:16:30');
INSERT INTO `article_histories` (`id`, `user_id`, `article_id`, `created_at`, `updated_at`) VALUES (246, 29, 43, '2026-11-12 04:18:10', '2026-11-12 04:18:10');
INSERT INTO `article_histories` (`id`, `user_id`, `article_id`, `created_at`, `updated_at`) VALUES (247, 29, 43, '2026-11-12 04:26:18', '2026-11-12 04:26:18');
INSERT INTO `article_histories` (`id`, `user_id`, `article_id`, `created_at`, `updated_at`) VALUES (248, 29, 43, '2026-11-12 04:26:32', '2026-11-12 04:26:32');
INSERT INTO `article_histories` (`id`, `user_id`, `article_id`, `created_at`, `updated_at`) VALUES (249, 29, 43, '2026-11-12 04:27:47', '2026-11-12 04:27:47');
INSERT INTO `article_histories` (`id`, `user_id`, `article_id`, `created_at`, `updated_at`) VALUES (250, 29, 38, '2026-11-12 05:33:46', '2026-11-12 05:33:46');
INSERT INTO `article_histories` (`id`, `user_id`, `article_id`, `created_at`, `updated_at`) VALUES (251, 29, 38, '2026-11-12 05:34:04', '2026-11-12 05:34:04');
INSERT INTO `article_histories` (`id`, `user_id`, `article_id`, `created_at`, `updated_at`) VALUES (252, 12, 39, '2026-11-12 05:35:50', '2026-11-12 05:35:50');
INSERT INTO `article_histories` (`id`, `user_id`, `article_id`, `created_at`, `updated_at`) VALUES (253, 12, 43, '2026-11-12 05:36:00', '2026-11-12 05:36:00');
INSERT INTO `article_histories` (`id`, `user_id`, `article_id`, `created_at`, `updated_at`) VALUES (254, 12, 42, '2026-11-12 05:36:11', '2026-11-12 05:36:11');
INSERT INTO `article_histories` (`id`, `user_id`, `article_id`, `created_at`, `updated_at`) VALUES (255, 12, 40, '2026-11-12 05:36:54', '2026-11-12 05:36:54');
INSERT INTO `article_histories` (`id`, `user_id`, `article_id`, `created_at`, `updated_at`) VALUES (256, 29, 42, '2026-11-12 05:37:36', '2026-11-12 05:37:36');
INSERT INTO `article_histories` (`id`, `user_id`, `article_id`, `created_at`, `updated_at`) VALUES (257, 29, 40, '2026-11-12 05:38:13', '2026-11-12 05:38:13');
INSERT INTO `article_histories` (`id`, `user_id`, `article_id`, `created_at`, `updated_at`) VALUES (258, 29, 40, '2026-11-12 05:39:39', '2026-11-12 05:39:39');
INSERT INTO `article_histories` (`id`, `user_id`, `article_id`, `created_at`, `updated_at`) VALUES (259, 29, 43, '2026-11-12 06:00:51', '2026-11-12 06:00:51');
INSERT INTO `article_histories` (`id`, `user_id`, `article_id`, `created_at`, `updated_at`) VALUES (260, 29, 40, '2026-11-12 06:01:44', '2026-11-12 06:01:44');
INSERT INTO `article_histories` (`id`, `user_id`, `article_id`, `created_at`, `updated_at`) VALUES (261, 29, 40, '2026-11-12 06:09:36', '2026-11-12 06:09:36');
INSERT INTO `article_histories` (`id`, `user_id`, `article_id`, `created_at`, `updated_at`) VALUES (262, 29, 40, '2026-11-12 06:10:02', '2026-11-12 06:10:02');
INSERT INTO `article_histories` (`id`, `user_id`, `article_id`, `created_at`, `updated_at`) VALUES (263, 29, 40, '2026-11-12 06:22:30', '2026-11-12 06:22:30');
INSERT INTO `article_histories` (`id`, `user_id`, `article_id`, `created_at`, `updated_at`) VALUES (264, 29, 42, '2026-11-12 06:34:33', '2026-11-12 06:34:33');
INSERT INTO `article_histories` (`id`, `user_id`, `article_id`, `created_at`, `updated_at`) VALUES (265, 29, 42, '2026-11-12 07:17:24', '2026-11-12 07:17:24');
INSERT INTO `article_histories` (`id`, `user_id`, `article_id`, `created_at`, `updated_at`) VALUES (266, 29, 42, '2026-11-12 07:18:47', '2026-11-12 07:18:47');
INSERT INTO `article_histories` (`id`, `user_id`, `article_id`, `created_at`, `updated_at`) VALUES (267, 29, 42, '2026-11-12 07:34:18', '2026-11-12 07:34:18');
INSERT INTO `article_histories` (`id`, `user_id`, `article_id`, `created_at`, `updated_at`) VALUES (268, 29, 42, '2026-11-12 07:35:20', '2026-11-12 07:35:20');
INSERT INTO `article_histories` (`id`, `user_id`, `article_id`, `created_at`, `updated_at`) VALUES (269, 29, 42, '2026-11-12 07:39:53', '2026-11-12 07:39:53');
INSERT INTO `article_histories` (`id`, `user_id`, `article_id`, `created_at`, `updated_at`) VALUES (270, 29, 42, '2026-11-12 07:40:49', '2026-11-12 07:40:49');
INSERT INTO `article_histories` (`id`, `user_id`, `article_id`, `created_at`, `updated_at`) VALUES (271, 29, 42, '2026-11-12 07:40:58', '2026-11-12 07:40:58');
INSERT INTO `article_histories` (`id`, `user_id`, `article_id`, `created_at`, `updated_at`) VALUES (272, 29, 42, '2026-11-12 07:41:19', '2026-11-12 07:41:19');
INSERT INTO `article_histories` (`id`, `user_id`, `article_id`, `created_at`, `updated_at`) VALUES (273, 29, 42, '2026-11-12 07:41:54', '2026-11-12 07:41:54');
INSERT INTO `article_histories` (`id`, `user_id`, `article_id`, `created_at`, `updated_at`) VALUES (274, 29, 42, '2026-11-12 07:43:24', '2026-11-12 07:43:24');
INSERT INTO `article_histories` (`id`, `user_id`, `article_id`, `created_at`, `updated_at`) VALUES (275, 29, 42, '2026-11-12 07:43:51', '2026-11-12 07:43:51');
INSERT INTO `article_histories` (`id`, `user_id`, `article_id`, `created_at`, `updated_at`) VALUES (276, 29, 42, '2026-11-12 07:44:35', '2026-11-12 07:44:35');
INSERT INTO `article_histories` (`id`, `user_id`, `article_id`, `created_at`, `updated_at`) VALUES (277, 29, 42, '2026-11-12 07:47:23', '2026-11-12 07:47:23');
INSERT INTO `article_histories` (`id`, `user_id`, `article_id`, `created_at`, `updated_at`) VALUES (278, 25, 31, '2026-11-12 07:49:54', '2026-11-12 07:49:54');
INSERT INTO `article_histories` (`id`, `user_id`, `article_id`, `created_at`, `updated_at`) VALUES (279, 29, 31, '2026-11-12 07:49:54', '2026-11-12 07:49:54');
INSERT INTO `article_histories` (`id`, `user_id`, `article_id`, `created_at`, `updated_at`) VALUES (280, 25, 31, '2026-11-12 07:50:29', '2026-11-12 07:50:29');
INSERT INTO `article_histories` (`id`, `user_id`, `article_id`, `created_at`, `updated_at`) VALUES (281, 29, 31, '2026-11-12 07:50:30', '2026-11-12 07:50:30');
INSERT INTO `article_histories` (`id`, `user_id`, `article_id`, `created_at`, `updated_at`) VALUES (282, 25, 42, '2026-11-12 07:50:30', '2026-11-12 07:50:30');
INSERT INTO `article_histories` (`id`, `user_id`, `article_id`, `created_at`, `updated_at`) VALUES (283, 29, 42, '2026-11-12 07:50:30', '2026-11-12 07:50:30');
INSERT INTO `article_histories` (`id`, `user_id`, `article_id`, `created_at`, `updated_at`) VALUES (284, 29, 42, '2026-11-12 08:01:48', '2026-11-12 08:01:48');
INSERT INTO `article_histories` (`id`, `user_id`, `article_id`, `created_at`, `updated_at`) VALUES (285, 29, 42, '2026-11-12 08:02:10', '2026-11-12 08:02:10');
INSERT INTO `article_histories` (`id`, `user_id`, `article_id`, `created_at`, `updated_at`) VALUES (286, 29, 42, '2026-11-12 08:11:41', '2026-11-12 08:11:41');
INSERT INTO `article_histories` (`id`, `user_id`, `article_id`, `created_at`, `updated_at`) VALUES (287, 29, 42, '2026-11-12 08:11:45', '2026-11-12 08:11:45');
INSERT INTO `article_histories` (`id`, `user_id`, `article_id`, `created_at`, `updated_at`) VALUES (288, 29, 42, '2026-11-12 08:12:02', '2026-11-12 08:12:02');
INSERT INTO `article_histories` (`id`, `user_id`, `article_id`, `created_at`, `updated_at`) VALUES (289, 29, 42, '2026-11-12 08:12:04', '2026-11-12 08:12:04');
INSERT INTO `article_histories` (`id`, `user_id`, `article_id`, `created_at`, `updated_at`) VALUES (290, 29, 42, '2026-11-12 08:12:20', '2026-11-12 08:12:20');
INSERT INTO `article_histories` (`id`, `user_id`, `article_id`, `created_at`, `updated_at`) VALUES (291, 29, 42, '2026-11-12 08:24:31', '2026-11-12 08:24:31');
INSERT INTO `article_histories` (`id`, `user_id`, `article_id`, `created_at`, `updated_at`) VALUES (292, 29, 31, '2026-11-12 11:32:28', '2026-11-12 11:32:28');
INSERT INTO `article_histories` (`id`, `user_id`, `article_id`, `created_at`, `updated_at`) VALUES (293, 29, 43, '2026-11-12 11:32:43', '2026-11-12 11:32:43');
INSERT INTO `article_histories` (`id`, `user_id`, `article_id`, `created_at`, `updated_at`) VALUES (294, 29, 40, '2026-11-12 11:32:58', '2026-11-12 11:32:58');
INSERT INTO `article_histories` (`id`, `user_id`, `article_id`, `created_at`, `updated_at`) VALUES (295, 29, 43, '2026-11-12 11:34:02', '2026-11-12 11:34:02');
INSERT INTO `article_histories` (`id`, `user_id`, `article_id`, `created_at`, `updated_at`) VALUES (296, 29, 42, '2026-11-12 11:34:07', '2026-11-12 11:34:07');
INSERT INTO `article_histories` (`id`, `user_id`, `article_id`, `created_at`, `updated_at`) VALUES (297, 29, 42, '2026-11-12 11:34:21', '2026-11-12 11:34:21');
INSERT INTO `article_histories` (`id`, `user_id`, `article_id`, `created_at`, `updated_at`) VALUES (298, 29, 42, '2026-11-12 11:35:00', '2026-11-12 11:35:00');
INSERT INTO `article_histories` (`id`, `user_id`, `article_id`, `created_at`, `updated_at`) VALUES (299, 29, 31, '2026-11-13 06:36:52', '2026-11-13 06:36:52');
INSERT INTO `article_histories` (`id`, `user_id`, `article_id`, `created_at`, `updated_at`) VALUES (300, 25, 30, '2026-11-18 03:05:55', '2026-11-18 03:05:55');
INSERT INTO `article_histories` (`id`, `user_id`, `article_id`, `created_at`, `updated_at`) VALUES (301, 29, 37, '2026-11-18 07:50:19', '2026-11-18 07:50:19');
INSERT INTO `article_histories` (`id`, `user_id`, `article_id`, `created_at`, `updated_at`) VALUES (302, 29, 38, '2026-11-18 07:50:38', '2026-11-18 07:50:38');
INSERT INTO `article_histories` (`id`, `user_id`, `article_id`, `created_at`, `updated_at`) VALUES (303, 29, 42, '2026-11-18 07:50:53', '2026-11-18 07:50:53');
INSERT INTO `article_histories` (`id`, `user_id`, `article_id`, `created_at`, `updated_at`) VALUES (304, 29, 39, '2026-11-20 02:38:34', '2026-11-20 02:38:34');
INSERT INTO `article_histories` (`id`, `user_id`, `article_id`, `created_at`, `updated_at`) VALUES (305, 29, 40, '2026-11-20 02:38:47', '2026-11-20 02:38:47');
INSERT INTO `article_histories` (`id`, `user_id`, `article_id`, `created_at`, `updated_at`) VALUES (307, 25, 30, '2026-11-21 17:21:32', '2026-11-21 17:21:32');
INSERT INTO `article_histories` (`id`, `user_id`, `article_id`, `created_at`, `updated_at`) VALUES (308, 25, 30, '2026-11-21 17:40:43', '2026-11-21 17:40:43');
INSERT INTO `article_histories` (`id`, `user_id`, `article_id`, `created_at`, `updated_at`) VALUES (309, 25, 30, '2026-11-21 17:40:58', '2026-11-21 17:40:58');
INSERT INTO `article_histories` (`id`, `user_id`, `article_id`, `created_at`, `updated_at`) VALUES (310, 25, 30, '2026-11-21 17:44:55', '2026-11-21 17:44:55');
INSERT INTO `article_histories` (`id`, `user_id`, `article_id`, `created_at`, `updated_at`) VALUES (311, 25, 30, '2026-11-21 17:45:03', '2026-11-21 17:45:03');
INSERT INTO `article_histories` (`id`, `user_id`, `article_id`, `created_at`, `updated_at`) VALUES (312, 25, 30, '2026-11-21 17:46:10', '2026-11-21 17:46:10');
INSERT INTO `article_histories` (`id`, `user_id`, `article_id`, `created_at`, `updated_at`) VALUES (313, 29, 50, '2026-11-22 15:12:18', '2026-11-22 15:12:18');
INSERT INTO `article_histories` (`id`, `user_id`, `article_id`, `created_at`, `updated_at`) VALUES (314, 29, 50, '2026-11-23 17:30:21', '2026-11-23 17:30:21');
INSERT INTO `article_histories` (`id`, `user_id`, `article_id`, `created_at`, `updated_at`) VALUES (315, 29, 49, '2026-11-23 17:30:48', '2026-11-23 17:30:48');
INSERT INTO `article_histories` (`id`, `user_id`, `article_id`, `created_at`, `updated_at`) VALUES (316, 29, 43, '2026-11-23 17:31:12', '2026-11-23 17:31:12');
INSERT INTO `article_histories` (`id`, `user_id`, `article_id`, `created_at`, `updated_at`) VALUES (317, 29, 50, '2026-11-24 00:33:52', '2026-11-24 00:33:52');
INSERT INTO `article_histories` (`id`, `user_id`, `article_id`, `created_at`, `updated_at`) VALUES (318, 12, 40, '2026-11-24 00:35:27', '2026-11-24 00:35:27');
INSERT INTO `article_histories` (`id`, `user_id`, `article_id`, `created_at`, `updated_at`) VALUES (319, 25, 30, '2026-11-28 10:51:33', '2026-11-28 10:51:33');
INSERT INTO `article_histories` (`id`, `user_id`, `article_id`, `created_at`, `updated_at`) VALUES (320, 25, 30, '2026-11-28 10:57:52', '2026-11-28 10:57:52');
INSERT INTO `article_histories` (`id`, `user_id`, `article_id`, `created_at`, `updated_at`) VALUES (321, 25, 30, '2026-11-28 10:57:58', '2026-11-28 10:57:58');
INSERT INTO `article_histories` (`id`, `user_id`, `article_id`, `created_at`, `updated_at`) VALUES (322, 25, 30, '2026-11-28 10:58:29', '2026-11-28 10:58:29');
INSERT INTO `article_histories` (`id`, `user_id`, `article_id`, `created_at`, `updated_at`) VALUES (323, 25, 30, '2026-11-28 10:58:35', '2026-11-28 10:58:35');
INSERT INTO `article_histories` (`id`, `user_id`, `article_id`, `created_at`, `updated_at`) VALUES (324, 25, 30, '2026-11-28 10:58:56', '2026-11-28 10:58:56');
INSERT INTO `article_histories` (`id`, `user_id`, `article_id`, `created_at`, `updated_at`) VALUES (325, 25, 30, '2026-11-28 11:00:38', '2026-11-28 11:00:38');
INSERT INTO `article_histories` (`id`, `user_id`, `article_id`, `created_at`, `updated_at`) VALUES (326, 25, 30, '2026-11-28 11:01:24', '2026-11-28 11:01:24');
INSERT INTO `article_histories` (`id`, `user_id`, `article_id`, `created_at`, `updated_at`) VALUES (327, 25, 50, '2026-11-28 11:03:03', '2026-11-28 11:03:03');
INSERT INTO `article_histories` (`id`, `user_id`, `article_id`, `created_at`, `updated_at`) VALUES (328, 25, 30, '2026-11-28 11:16:21', '2026-11-28 11:16:21');
INSERT INTO `article_histories` (`id`, `user_id`, `article_id`, `created_at`, `updated_at`) VALUES (329, 25, 50, '2026-11-28 11:16:43', '2026-11-28 11:16:43');

-- --------------------------------------------------------
-- Table structure for table `article_images`
-- --------------------------------------------------------

DROP TABLE IF EXISTS `article_images`;
CREATE TABLE `article_images` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `article_id` bigint(20) NOT NULL,
  `file_path` varchar(255) NOT NULL,
  `file_name` varchar(255) NOT NULL,
  `alt_text` varchar(255) DEFAULT NULL,
  `sort_order` bigint(20) NOT NULL DEFAULT 0,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table `article_images`

INSERT INTO `article_images` (`id`, `article_id`, `file_path`, `file_name`, `alt_text`, `sort_order`, `created_at`, `updated_at`) VALUES (18, 38, 'storage/galeri/2026/galeri-1794058841-Pe3kQi.jpg', 'galeri-1794058841-Pe3kQi.jpg', 'bnn-perkuat-pemutakhiran-data-kawasan-rawan-narkoba-melalui-pengukuran-ikrn-tahun-2026-berbasis-website', 0, '2026-11-07 13:50:22', '2026-11-07 13:50:22');
INSERT INTO `article_images` (`id`, `article_id`, `file_path`, `file_name`, `alt_text`, `sort_order`, `created_at`, `updated_at`) VALUES (19, 38, 'storage/galeri/2026/galeri-1794058841-n7aZ0c.jpg', 'galeri-1794058841-n7aZ0c.jpg', 'bnn-perkuat-pemutakhiran-data-kawasan-rawan-narkoba-melalui-pengukuran-ikrn-tahun-2026-berbasis-website', 1, '2026-11-07 13:50:22', '2026-11-07 13:50:22');
INSERT INTO `article_images` (`id`, `article_id`, `file_path`, `file_name`, `alt_text`, `sort_order`, `created_at`, `updated_at`) VALUES (20, 38, 'storage/galeri/2026/galeri-1794058841-U9Hsl5.jpg', 'galeri-1794058841-U9Hsl5.jpg', 'bnn-perkuat-pemutakhiran-data-kawasan-rawan-narkoba-melalui-pengukuran-ikrn-tahun-2026-berbasis-website', 2, '2026-11-07 13:50:22', '2026-11-07 13:50:22');
INSERT INTO `article_images` (`id`, `article_id`, `file_path`, `file_name`, `alt_text`, `sort_order`, `created_at`, `updated_at`) VALUES (21, 38, 'storage/galeri/2026/galeri-1794058841-N8DnLL.jpg', 'galeri-1794058841-N8DnLL.jpg', 'bnn-perkuat-pemutakhiran-data-kawasan-rawan-narkoba-melalui-pengukuran-ikrn-tahun-2026-berbasis-website', 3, '2026-11-07 13:50:22', '2026-11-07 13:50:22');
INSERT INTO `article_images` (`id`, `article_id`, `file_path`, `file_name`, `alt_text`, `sort_order`, `created_at`, `updated_at`) VALUES (22, 38, 'storage/galeri/2026/galeri-1794058841-JvOQKE.jpg', 'galeri-1794058841-JvOQKE.jpg', 'bnn-perkuat-pemutakhiran-data-kawasan-rawan-narkoba-melalui-pengukuran-ikrn-tahun-2026-berbasis-website', 4, '2026-11-07 13:50:22', '2026-11-07 13:50:22');
INSERT INTO `article_images` (`id`, `article_id`, `file_path`, `file_name`, `alt_text`, `sort_order`, `created_at`, `updated_at`) VALUES (23, 38, 'storage/galeri/2026/galeri-1794058841-uGCFfk.jpg', 'galeri-1794058841-uGCFfk.jpg', 'bnn-perkuat-pemutakhiran-data-kawasan-rawan-narkoba-melalui-pengukuran-ikrn-tahun-2026-berbasis-website', 5, '2026-11-07 13:50:23', '2026-11-07 13:50:23');
INSERT INTO `article_images` (`id`, `article_id`, `file_path`, `file_name`, `alt_text`, `sort_order`, `created_at`, `updated_at`) VALUES (24, 42, 'storage/galeri/2026/galeri-1794157131-CkOSZz.png', 'galeri-1794157131-CkOSZz.png', 'test', 0, '2026-11-08 17:17:29', '2026-11-08 17:17:29');
INSERT INTO `article_images` (`id`, `article_id`, `file_path`, `file_name`, `alt_text`, `sort_order`, `created_at`, `updated_at`) VALUES (27, 42, 'storage/galeri/2026/galeri-1794157131-kW2ms8.jpg', 'galeri-1794157131-kW2ms8.jpg', 'test', 1, '2026-11-08 17:17:29', '2026-11-12 07:18:39');
INSERT INTO `article_images` (`id`, `article_id`, `file_path`, `file_name`, `alt_text`, `sort_order`, `created_at`, `updated_at`) VALUES (28, 42, 'storage/galeri/2026/galeri-1794157131-mGu68d.jpg', 'galeri-1794157131-mGu68d.jpg', 'test', 2, '2026-11-08 17:17:29', '2026-11-12 07:18:39');
INSERT INTO `article_images` (`id`, `article_id`, `file_path`, `file_name`, `alt_text`, `sort_order`, `created_at`, `updated_at`) VALUES (30, 42, 'storage/unggulan/bawaan/Berita-3.jpeg', 'Berita-3.jpeg', 'test', 3, '2026-11-12 07:18:39', '2026-11-12 07:18:39');
INSERT INTO `article_images` (`id`, `article_id`, `file_path`, `file_name`, `alt_text`, `sort_order`, `created_at`, `updated_at`) VALUES (31, 42, 'storage/unggulan/bawaan/Berita-2.jpeg', 'Berita-2.jpeg', 'test', 4, '2026-11-12 07:18:40', '2026-11-12 07:18:40');

-- --------------------------------------------------------
-- Table structure for table `article_notes`
-- --------------------------------------------------------

DROP TABLE IF EXISTS `article_notes`;
CREATE TABLE `article_notes` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `article_id` bigint(20) NOT NULL,
  `user_id` bigint(20) NOT NULL,
  `body` longtext NOT NULL,
  `quote` longtext DEFAULT NULL,
  `mark_start` bigint(20) DEFAULT NULL,
  `mark_end` bigint(20) DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  `mark_target` varchar(255) NOT NULL DEFAULT 'body',
  `mark_image` varchar(255) DEFAULT NULL,
  `resolved_at` datetime DEFAULT NULL,
  `resolved_by` bigint(20) DEFAULT NULL,
  `mark_source` longtext DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table `article_notes`

INSERT INTO `article_notes` (`id`, `article_id`, `user_id`, `body`, `quote`, `mark_start`, `mark_end`, `created_at`, `updated_at`, `mark_target`, `mark_image`, `resolved_at`, `resolved_by`, `mark_source`) VALUES (5, 31, 25, 'Perbaiki tanggalnya, harusnya tanggal 6 Kita Acaranya', 'Rabu, 4 November 2026', 53, 74, '2026-11-11 21:15:41', '2026-11-11 21:15:41', 'body', NULL, NULL, NULL, NULL);
INSERT INTO `article_notes` (`id`, `article_id`, `user_id`, `body`, `quote`, `mark_start`, `mark_end`, `created_at`, `updated_at`, `mark_target`, `mark_image`, `resolved_at`, `resolved_by`, `mark_source`) VALUES (6, 31, 25, 'ini juga', 'Rabu (4/11/2026).', 538, 555, '2026-11-12 00:32:09', '2026-11-12 00:32:09', 'body', NULL, NULL, NULL, NULL);
INSERT INTO `article_notes` (`id`, `article_id`, `user_id`, `body`, `quote`, `mark_start`, `mark_end`, `created_at`, `updated_at`, `mark_target`, `mark_image`, `resolved_at`, `resolved_by`, `mark_source`) VALUES (17, 42, 25, 'ddsddsddsds', NULL, NULL, NULL, '2026-11-12 02:20:24', '2026-11-12 07:47:58', 'image', 'galeri-25', '2026-11-12 07:47:58', 29, NULL);
INSERT INTO `article_notes` (`id`, `article_id`, `user_id`, `body`, `quote`, `mark_start`, `mark_end`, `created_at`, `updated_at`, `mark_target`, `mark_image`, `resolved_at`, `resolved_by`, `mark_source`) VALUES (18, 42, 25, 'ini juga', NULL, NULL, NULL, '2026-11-12 02:20:38', '2026-11-12 07:48:00', 'image', 'galeri-26', '2026-11-12 07:48:00', 29, NULL);
INSERT INTO `article_notes` (`id`, `article_id`, `user_id`, `body`, `quote`, `mark_start`, `mark_end`, `created_at`, `updated_at`, `mark_target`, `mark_image`, `resolved_at`, `resolved_by`, `mark_source`) VALUES (19, 30, 25, 'Revisi Text ini', 'Kegiatan dilanjutkan dengan pemaparan materi dan diskusi yang dipandu Penyuluh Narkoba Ahli Madya, Eva Fitri Yuanita, S.Pd., M.Tr.AP. Diskusi melibatkan dua satuan pendidikan percontohan, yaitu SMP Negeri 1 Padang Batung dan MTs Negeri 6 Hulu Sungai Selatan. Pembahasan mencakup pengalaman, tantangan, serta strategi penerapan materi P4GN dalam proses pembelajaran.', 1451, 1816, '2026-11-12 03:54:35', '2026-11-12 03:54:35', 'body', NULL, NULL, NULL, NULL);
INSERT INTO `article_notes` (`id`, `article_id`, `user_id`, `body`, `quote`, `mark_start`, `mark_end`, `created_at`, `updated_at`, `mark_target`, `mark_image`, `resolved_at`, `resolved_by`, `mark_source`) VALUES (20, 30, 25, 'Ganti gambarnya lek ku', NULL, NULL, NULL, '2026-11-12 03:57:25', '2026-11-12 03:57:25', 'image', 'andalan', NULL, NULL, 'storage/unggulan/2026/unggulan-1794056732-8dI7gM.jpeg');
INSERT INTO `article_notes` (`id`, `article_id`, `user_id`, `body`, `quote`, `mark_start`, `mark_end`, `created_at`, `updated_at`, `mark_target`, `mark_image`, `resolved_at`, `resolved_by`, `mark_source`) VALUES (21, 30, 25, 'revisi judulnya jadi \"BLA BLA BLA BLA\"\"', 'Cegah Narkoba Sejak Bangku Sekolah! BNN Perkuat Integrasi Kurikulum Antinarkoba di Hulu Sungai', 0, 94, '2026-11-12 03:58:17', '2026-11-12 03:58:17', 'title', NULL, NULL, NULL, NULL);
INSERT INTO `article_notes` (`id`, `article_id`, `user_id`, `body`, `quote`, `mark_start`, `mark_end`, `created_at`, `updated_at`, `mark_target`, `mark_image`, `resolved_at`, `resolved_by`, `mark_source`) VALUES (22, 50, 25, 'Test', 'Badan Narkotika Nasional (BNN) memusnahkan barang bukti dari dua kasus tindak pidana narkotika yang berhasil diungkap oleh BNN Provinsi DKI Jakarta. Dari total 1.482 gram sabu dan', 0, 179, '2026-11-28 11:17:36', '2026-11-28 11:17:36', 'body', NULL, NULL, NULL, NULL);

-- --------------------------------------------------------
-- Table structure for table `articles`
-- --------------------------------------------------------

DROP TABLE IF EXISTS `articles`;
CREATE TABLE `articles` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` bigint(20) NOT NULL,
  `title` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `excerpt` longtext DEFAULT NULL,
  `content` longtext NOT NULL,
  `featured_image` varchar(255) DEFAULT NULL,
  `featured_video` varchar(255) DEFAULT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'draft',
  `published_at` datetime DEFAULT NULL,
  `views_count` bigint(20) NOT NULL DEFAULT 0,
  `is_featured` bigint(20) NOT NULL DEFAULT 0,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  `jenis` varchar(255) NOT NULL DEFAULT 'berita',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table `articles`

INSERT INTO `articles` (`id`, `user_id`, `title`, `slug`, `excerpt`, `content`, `featured_image`, `featured_video`, `status`, `published_at`, `views_count`, `is_featured`, `created_at`, `updated_at`, `jenis`) VALUES (30, 29, 'Cegah Narkoba Sejak Bangku Sekolah! BNN Perkuat Integrasi Kurikulum Antinarkoba di Hulu Sungai Selatan', 'cegah-narkoba-sejak-bangku-sekolah-bnn-perkuat-integrasi-kurikulum-antinarkoba-di-hulu-sungai-selatan', 'Hulu Sungai Selatan, 5 November 2026 &ndash; Sekolah memiliki peran strategis dalam membentengi generasi muda dari ancaman penyalahgunaan narkoba. Unt...', '<p>Hulu Sungai Selatan, 5 November 2026 &ndash; Sekolah memiliki peran strategis dalam membentengi generasi muda dari ancaman penyalahgunaan narkoba. Untuk memperkuat peran tersebut, Direktorat Advokasi Deputi Bidang Pencegahan BNN melaksanakan kegiatan Asistensi Integrasi Kurikulum Antinarkoba di Kabupaten Hulu Sungai Selatan, bertempat di Aula Dinas Pendidikan Kabupaten Hulu Sungai Selatan.</p>\r\n<p>Kegiatan ini dihadiri Kepala Dinas Pendidikan Kabupaten Hulu Sungai Selatan, Rinaldy Prana Putra, S.STP., M.Si., Kepala Kantor Kementerian Agama Kabupaten Hulu Sungai Selatan, H. Burhan Noor, S.Pd., M.M., Kepala BNN Kabupaten Hulu Sungai Selatan, serta perwakilan satuan pendidikan percontohan Integrasi Kurikulum Antinarkoba.</p>\r\n<p>Dalam sambutannya, Kepala Dinas Pendidikan menyampaikan apresiasi atas sinergi BNN dengan pemerintah daerah dalam mendukung upaya pencegahan narkoba di lingkungan pendidikan. Ia juga menyatakan dukungan terhadap penerapan kebijakan No Vape di sekolah serta integrasi materi P4GN ke dalam pembelajaran tanpa menambah beban kurikulum.</p>\r\n<p>Direktur Advokasi Deputi Bidang Pencegahan BNN, Dra. Tatiek Sufahriani, M.Si., menegaskan bahwa Integrasi Kurikulum Antinarkoba merupakan kebutuhan strategis. Ancaman narkoba tidak hanya menyasar orang dewasa, tetapi juga telah merambah kalangan remaja dan anak-anak. Oleh karena itu, materi antinarkoba perlu diintegrasikan melalui diversifikasi kurikulum sesuai dengan karakteristik satuan pendidikan.</p>\r\n<p>Kegiatan dilanjutkan dengan pemaparan materi dan diskusi yang dipandu Penyuluh Narkoba Ahli Madya, Eva Fitri Yuanita, S.Pd., M.Tr.AP. Diskusi melibatkan dua satuan pendidikan percontohan, yaitu SMP Negeri 1 Padang Batung dan MTs Negeri 6 Hulu Sungai Selatan. Pembahasan mencakup pengalaman, tantangan, serta strategi penerapan materi P4GN dalam proses pembelajaran.</p>\r\n<p>Pada kesempatan tersebut, Kepala BNN Kabupaten Hulu Sungai Selatan, Agus Winarti, S.KM., M.PH., turut menyampaikan evaluasi dan capaian pelaksanaan Integrasi Kurikulum Antinarkoba. Ia juga mengapresiasi dukungan Dinas Pendidikan dan Kantor Kementerian Agama Kabupaten Hulu Sungai Selatan dalam memperkuat kolaborasi pencegahan narkoba di lingkungan pendidikan.</p>\r\n<p>Melalui kegiatan ini, BNN mendorong penguatan sinergi antara pemerintah daerah, Kementerian Agama, dan satuan pendidikan agar Integrasi Kurikulum Antinarkoba dapat diterapkan secara berkelanjutan. Upaya ini diharapkan tidak hanya meningkatkan pengetahuan peserta didik tentang bahaya narkoba, tetapi juga membangun karakter, ketahanan diri, dan kemampuan menolak penyalahgunaan narkoba sejak dini.</p>\r\n<p>#warondrugsforhumanity<br>Biro Humas Dan Protokol</p>', 'storage/unggulan/2026/unggulan-1794056732-8dI7gM.jpeg', NULL, 'published', '2026-11-07 13:05:51', 48, 0, '2026-11-07 13:05:51', '2026-11-28 11:16:21', 'berita');
INSERT INTO `articles` (`id`, `user_id`, `title`, `slug`, `excerpt`, `content`, `featured_image`, `featured_video`, `status`, `published_at`, `views_count`, `is_featured`, `created_at`, `updated_at`, `jenis`) VALUES (31, 29, 'BNN Perkuat Kapasitas Relawan, Bangun Ketahanan Masyarakat Antinarkoba dari Desa', 'bnn-perkuat-kapasitas-relawan-bangun-ketahanan-masyarakat-antinarkoba-dari-desa', 'Takisung, Kabupaten Tanah Laut, Kalimantan Selatan &ndash; Rabu, 4 November 2026\r\nPencegahan penyalahgunaan dan peredaran gelap narkotika membutuhkan...', '<p><em>Takisung, Kabupaten Tanah Laut, Kalimantan Selatan &ndash; Rabu, 4 November 2026</em></p>\r\n<p>Pencegahan penyalahgunaan dan peredaran gelap narkotika membutuhkan keterlibatan aktif seluruh elemen masyarakat. Relawan antinarkoba menjadi salah satu kekuatan penting dalam menggerakkan kepedulian, membangun kesadaran, serta memperkuat ketahanan masyarakat mulai dari lingkungan keluarga hingga desa.</p>\r\n<p>Semangat tersebut melandasi pelaksanaan Kegiatan Asistensi Relawan Antinarkoba di Desa Takisung, Kecamatan Takisung, Kabupaten Tanah Laut, Kalimantan Selatan, Rabu (4/11/2026).</p>\r\n<p>Kegiatan dibuka oleh Sekretaris Daerah Kabupaten Tanah Laut, Ismail Fahmi, S.E., M.T., yang menyampaikan bahwa pemerintah desa didorong untuk mengoptimalkan potensi dan sumber daya yang dimiliki guna membangun lingkungan yang sehat dan produktif. Dukungan pemerintah daerah dan desa menjadi bagian penting dalam menciptakan masyarakat yang memiliki ketahanan terhadap ancaman narkoba.</p>\r\n<p>Dalam kesempatan tersebut, Direktur Advokasi Deputi Bidang Pencegahan BNN, Dra. Tatiek Sufahriani, M.Si., menegaskan pentingnya peran relawan sebagai _agent of change_ atau agen perubahan. Relawan diharapkan tidak hanya menjadi penyampai informasi, tetapi juga mampu menggerakkan partisipasi masyarakat melalui edukasi, advokasi, dan aksi nyata pencegahan narkoba di lingkungan masing-masing.</p>\r\n<p>[baca-juga slug=\"cegah-narkoba-sejak-bangku-sekolah-bnn-perkuat-integrasi-kurikulum-antinarkoba-di-hulu-sungai-selatan\"]</p>\r\n<p>Menurutnya, keberadaan relawan merupakan kekuatan strategis dalam memperluas jangkauan upaya pencegahan narkoba. Dengan kedekatan dan interaksi langsung bersama masyarakat, relawan dapat menjadi penghubung antara program pemerintah dan kebutuhan nyata di lingkungan masyarakat.</p>\r\n<p>Sinergi lintas sektor turut diperkuat melalui kehadiran Drs. Andrey Ikhsan Lubis, M.Si., Direktur Pengembangan Sosial, Budaya dan Lingkungan Desa dan Perdesaan Kementerian Desa dan Pembangunan Daerah Tertinggal, serta Irjen Pol (Purn) Dra. Sri Handayani, M.H., Staf Ahli Bidang Pendidikan Karakter TP PKK Pusat.</p>\r\n<p>Dalam paparannya yang mengangkat tema Strategi, Peran dan Kebijakan Kementerian Desa PDT dalam Akselerasi P4GN di Tingkat Desa, Andrey Ikhsan Lubis menekankan bahwa pembangunan desa tidak hanya berorientasi pada infrastruktur, tetapi juga harus memperhatikan pemberdayaan masyarakat dan peningkatan kualitas kehidupan warga.</p>\r\n<p>Melalui program Desa Bersinar, upaya pencegahan narkoba dapat diintegrasikan ke dalam perencanaan pembangunan desa dengan mengoptimalkan potensi, kewenangan, dan sumber daya yang tersedia. Dukungan Dana Desa juga dapat dimanfaatkan untuk kegiatan edukasi, sosialisasi, pelatihan relawan, serta berbagai kegiatan pencegahan lainnya sesuai kebutuhan dan hasil musyawarah desa.</p>\r\n<p>Sementara itu, Sri Handayani menyoroti pentingnya keluarga sebagai benteng pertama pencegahan narkoba. Kader PKK dapat berperan sebagai fasilitator intervensi ketahanan keluarga maupun menjadi bagian relawan antinarkoba, terus bersinergi dengan BNN memperkuat daya tangkal keluarga terhadap penyalahgunaan narkoba.</p>\r\n<p>Melalui kegiatan asistensi ini, kapasitas dan komitmen relawan diharapkan semakin kuat untuk mengambil peran nyata dalam upaya P4GN. Relawan bukan sekadar simbol keterlibatan masyarakat, melainkan kekuatan penggerak yang mampu menumbuhkan kepedulian, menghidupkan partisipasi, dan membangun lingkungan yang tangguh terhadap ancaman narkoba.</p>\r\n<p>Sebab, desa yang bersih dari narkoba tidak dibangun hanya melalui kebijakan dan program pemerintah. Dibutuhkan relawan yang bergerak, keluarga yang peduli, masyarakat yang berdaya, serta kolaborasi lintas sektor yang berkelanjutan. Dari relawan, ketahanan antinarkoba tumbuh. Dari desa, Indonesia Bersinar diwujudkan.</p>\r\n<p>#warondrugsforhumanity</p>', 'storage/unggulan/2026/unggulan-1794056864-0gZy8A.jpeg', NULL, 'published', '2026-11-07 13:08:01', 46, 0, '2026-11-07 13:08:01', '2026-11-13 06:36:52', 'berita');
INSERT INTO `articles` (`id`, `user_id`, `title`, `slug`, `excerpt`, `content`, `featured_image`, `featured_video`, `status`, `published_at`, `views_count`, `is_featured`, `created_at`, `updated_at`, `jenis`) VALUES (32, 29, '122 HEKTARE LAHAN GANJA DIMUSNAHKAN, BNN DAN POLRI PUTUS RANTAI PASOK NARKOTIKA', '122-hektare-lahan-ganja-dimusnahkan-bnn-dan-polri-putus-rantai-pasok-narkotika', 'Badan Narkotika Nasional (BNN) bersama Kepolisian Republik Indonesia (Polri) terus menggencarkan pemberantasan peredaran gelap narkotika melalui opera...', '<p>Badan Narkotika Nasional (BNN) bersama Kepolisian Republik Indonesia (Polri) terus menggencarkan pemberantasan peredaran gelap narkotika melalui operasi terpadu di sejumlah wilayah. Upaya tersebut diwujudkan melalui sinergi BNN Pusat bersama BNN Provinsi Aceh dengan jajaran Polda Aceh, yang berhasil mengungkap dan memusnahkan lahan ganja dengan total luas mencapai &plusmn;122,86 hektare.</p>\r\n<p>Dari rangkaian operasi tersebut, petugas mengidentifikasi sekitar 186.450 batang tanaman ganja dengan perkiraan berat basah (bruto) mencapai 93,225 ton. Pemusnahan ini merupakan langkah strategis untuk memutus rantai pasok narkotika sejak dari sumber produksinya sekaligus mencegah hasil panen ganja masuk ke peredaran gelap.</p>\r\n<p>Operasi pemusnahan dilakukan secara bertahap di sejumlah wilayah. Pada 27 Oktober 2026, tim gabungan menemukan dan memusnahkan ladang ganja seluas &plusmn;18 hektare di Gampong Teupin Rusep, Kecamatan Sawang, serta mengamankan empat orang tersangka. Selanjutnya, pada 2 November 2026, dilakukan pemusnahan lanjutan di lokasi lain dengan luas sekitar &plusmn;25 hektare dan estimasi 37.500 batang tanaman ganja.</p>\r\n<p>Pada 31 Oktober 2026, pemusnahan dilakukan di dua lokasi, yakni Desa Blang Meurande dan wilayah Beutong Ateuh&ndash;Benggala, Kecamatan Beutong Ateuh. Petugas memusnahkan ladang ganja dengan total luas sekitar &plusmn;77 hektare melalui pembakaran, dengan estimasi 115.500 batang tanaman ganja.</p>\r\n<p>Sementara itu, pada 1 November 2026, penindakan dilakukan di beberapa wilayah lainnya. Di Bener Meriah, petugas mencabut sekitar 600 batang ganja dari lahan seluas &plusmn;0,04 hektare. Di wilayah hukum Polres Aceh Besar, pemusnahan dilakukan terhadap sekitar 1.050 batang ganja di lahan seluas &plusmn;0,7 hektare. Petugas juga memusnahkan sekitar 3.000 batang ganja di lahan seluas &plusmn;2 hektare di Desa Blang Pandak, Kecamatan Tangse. Adapun di wilayah hukum Polres Aceh Timur, petugas mengamankan barang bukti dari lahan seluas &plusmn;0,12 hektare yang diperkirakan ditanami 1.800 batang ganja.</p>\r\n<p>Rangkaian operasi ini menegaskan komitmen BNN dan Polri dalam memberantas narkotika dengan menyasar sumber produksi, tidak hanya peredaran di tingkat hilir. Sinergi antara aparat pusat dan daerah juga menjadi langkah penting untuk mempersempit ruang gerak jaringan narkotika.</p>\r\n<p>BNN bersama Polri mengajak masyarakat berperan aktif memberikan informasi apabila mengetahui adanya aktivitas penanaman, produksi, maupun peredaran gelap narkotika di lingkungan sekitarnya. Masyarakat dapat menyampaikan informasi atau pengaduan melalui Call Center BNN 184 yang siap melayani selama 24 jam setiap hari. Partisipasi masyarakat menjadi bagian penting dalam upaya bersama mewujudkan lingkungan yang bersih dari narkoba.</p>\r\n<p>#warondrugsforhumanity</p>', 'storage/unggulan/2026/unggulan-1794057047-MAeLEF.jpeg', NULL, 'published', '2026-11-07 13:11:10', 1, 0, '2026-11-07 13:11:10', '2026-11-07 13:15:04', 'berita');
INSERT INTO `articles` (`id`, `user_id`, `title`, `slug`, `excerpt`, `content`, `featured_image`, `featured_video`, `status`, `published_at`, `views_count`, `is_featured`, `created_at`, `updated_at`, `jenis`) VALUES (33, 29, 'TANPA PERLAWANAN BERARTI, TIM GABUNGAN GREBEK KAWASAN RAWAN KAMPUNG BAHARI', 'tanpa-perlawanan-berarti-tim-gabungan-grebek-kawasan-rawan-kampung-bahari', 'Badan Narkotika Nasional (BNN) bersama Kepolisian Republik Indonesia (Polri) kembali menggelar operasi gabungan berskala besar di kawasan Kampung Baha...', '<p>Badan Narkotika Nasional (BNN) bersama Kepolisian Republik Indonesia (Polri) kembali menggelar operasi gabungan berskala besar di kawasan Kampung Bahari, Jakarta Utara, pada Minggu (1/11). Operasi pemberantasan sarang peredaran gelap narkotika ini melibatkan ribuan personel gabungan yang terdiri atas unsur BNN Pusat, BNNP DKI Jakarta, Bareskrim Polri, serta Polda Metro Jaya guna mempersempit ruang gerak sindikat narkoba di wilayah tersebut.<br>​<br>Penggerebekan di kawasan yang selama ini dikenal sebagai basis peredaran narkoba di wilayah Jakarta Utara tersebut bukanlah yang pertama kali dilakukan oleh aparat. Sebelumnya, pada Agustus lalu, BNN bersama tim gabungan juga sempat melancarkan operasi serupa di lokasi yang sama sebagai bentuk komitmen berkelanjutan dalam membersihkan kawasan rawan narkoba di Kampung Bahari.</p>\r\n<p>​Berbeda dengan penggerebekan sebelumnya yang mendapatkan perlawanan sengit, pada penggerebekan kali ini kondisi dapat lebih terkendali. Situasi yang lebih kondusif ini memungkinkan petugas untuk menyisir setiap sudut target dengan tanpa hambatan berarti yang membahayakan keselamatan tim di lapangan.</p>\r\n<p>[baca-juga slug=\"122-hektare-lahan-ganja-dimusnahkan-bnn-dan-polri-putus-rantai-pasok-narkotika\"]</p>\r\n<p>Sejak awal personel gabungan dibagi menjadi dua kelompok. Tim pertama melakukan penyergapan dengan menumpangi 8 gerbong kereta api yang kemudian berhenti tepat di zona merah rawan peredaran narkoba di sepanjang rel kawasan Kampung Bahari. Kemudian disusul dengan tim kedua yang bergerak menutup akses kampung bahari dari arah jalan raya R.E. Martadinata, Tanjung Priok.</p>\r\n<p>​Dalam operasi penggeledahan tersebut, tim berhasil mengamankan berbagai barang bukti. Sejumlah barang bukti narkotika yang disita yakni berupa ganja dan ekstasi siap edar, puluhan alat hisap (bong) yang berserakan, serta alat pencetak ekstasi.</p>\r\n<p>Tidak hanya itu, tim di lapangan juga menyita puluhan senjata tajam seperti samurai, celurit, panah, tombak, hingga senjata api, serta beberapa unit telepon genggam, laptop, buku pencatatan transaksi penjualan narkotika, dan beberapa buku rekening bank milik para pengedar narkoba.</p>\r\n<p>​Sebagai tindak lanjut dari operasi gabungan ini, sebanyak 26 orang yang diduga kuat terlibat dalam jaringan sindikat narkotika turut diamankan oleh petugas. Seluruh terduga pelaku hingga saat ini masih dalam proses pemeriksaan lebih lanjut guna membongkar tuntas jaringan sindikat yang lebih besar di balik kawasan rawan narkoba Kampung Bahari.</p>\r\n<p>[baca-juga slug=\"cegah-narkoba-sejak-bangku-sekolah-bnn-perkuat-integrasi-kurikulum-antinarkoba-di-hulu-sungai-selatan\"]</p>\r\n<p>#warondrugsforhumanity</p>', 'storage/unggulan/2026/unggulan-1794057179-xMhFtY.jpeg', NULL, 'published', '2026-11-07 13:12:00', 2, 0, '2026-11-07 13:12:38', '2026-11-07 13:15:12', 'berita');
INSERT INTO `articles` (`id`, `user_id`, `title`, `slug`, `excerpt`, `content`, `featured_image`, `featured_video`, `status`, `published_at`, `views_count`, `is_featured`, `created_at`, `updated_at`, `jenis`) VALUES (34, 29, 'BNN Perkuat Pengawasan Jalur Laut dan Kerja Sama Internasional Berantas Narkotika', 'bnn-perkuat-pengawasan-jalur-laut-dan-kerja-sama-internasional-berantas-narkotika', 'Badan Narkotika Nasional (BNN) terus memperketat pengawasan jalur masuk yang berpotensi digunakan untuk penyelundupan narkotika ke Indonesia serta mem...', '<p>Badan Narkotika Nasional (BNN) terus memperketat pengawasan jalur masuk yang berpotensi digunakan untuk penyelundupan narkotika ke Indonesia serta memperkuat kerja sama lintas instansi dan internasional guna menekan peredaran gelap narkotika. Langkah strategis ini dinilai krusial mengingat jaringan sindikat internasional masih kerap memanfaatkan jalur perairan untuk menyelundupkan barang haram ke tanah air.</p>\r\n<p>Hal tersebut diungkapkan (Plt.) Deputi Pemberantasan BNN RI, Brigjen Pol. Drs. S. Adri Irniadi, S.I.K., M.H., dalam wawancara virtual pada program NTV Dialog Prime yang membahas pengungkapan kasus penyelundupan narkotika via laut, termasuk penggerebekan penyelundupan ketamine menggunakan kapal tanker MT Global 168.</p>\r\n<p>Menurut Brigjen Pol. Adri, Selat Malaka menjadi salah satu wilayah perairan yang kerap menjadi jalur favorite bagi para penyelundup narkotika terutama jaringan yang berasal dari kawasan _Golden Triangle_ (segitiga emas) di Asia Tenggara Posisi Geografis perairan tersebut yang strategis, tingginya permintaan (_demand_) serta besarnya nilai jual narkotika di Indonesia menjadi faktor utama yang mendorong para pelaku melancarkan aksinya.</p>\r\n<p>[baca-juga slug=\"tanpa-perlawanan-berarti-tim-gabungan-grebek-kawasan-rawan-kampung-bahari\"]</p>\r\n<p>Selain ancaman penyelundupan dari luar negeri, BNN juga mewaspadai ancaman dari dalam negeri, termasuk pengolahan sabu cair menjadi sabu kristal (_crystal methamphetamine_). Baru-baru ini, BNN mengungkap keberadaan laboratorium gelap ilegal (clandestine laboratory) di wilayah Aceh dengan menyita sekitar 1,2 ton bahan baku sabu cair (liquid methamphetamine) yang siap diproses lebih lanjut. Pengungkapan besar ini merupakan buah dari investigasi mendalam serta pertukaran informasi intelijen dengan instansi terkait dan mitra penegak hukum mancanegara.</p>\r\n<p>Brigjen Pol. Adri menegaskan bahwa komitmen pemberantasan narkotika dilakukan secara komprehensif&mdash;tidak hanya fokus memblokir pintu masuk perbatasan, tetapi juga aktif mendeteksi dan mengantisipasi potensi produksi domestik.</p>\r\n<p>Dalam kesempatan wawancara tersebut, Adri juga menyampaikan atensi Kepala BNN RI (Kapolri) kepada seluruh jajaran untuk senantiasa tetap semangat serta meningkatkan kerja sama dan sinergi dengan seluruh pemangku kepentingan (stakeholders) terkait dalam memberantas penyelundupan dan peredaran gelap narkotika, baik yang berasal dari luar negeri maupun yang diproduksi di dalam negeri. Sebagai upaya melindungi masyarakat dan menyelamatkan generasi penerus bangsa dari ancaman bahaya narkotika.</p>\r\n<p>#WarOnDrugsForHumanity</p>', 'storage/unggulan/2026/unggulan-1794057416-XaO0EY.jpeg', NULL, 'published', '2026-11-07 13:17:10', 1, 0, '2026-11-07 13:17:10', '2026-11-07 13:17:52', 'berita');
INSERT INTO `articles` (`id`, `user_id`, `title`, `slug`, `excerpt`, `content`, `featured_image`, `featured_video`, `status`, `published_at`, `views_count`, `is_featured`, `created_at`, `updated_at`, `jenis`) VALUES (35, 29, 'SINERGI BNN, POLRI, BEA DAN CUKAI UNGKAP LABORATORIUM GELAP NARKOTIKA JARINGAN INTERNASIONAL, SITA 1,2 TON SABU', 'sinergi-bnn-polri-bea-dan-cukai-ungkap-laboratorium-gelap-narkotika-jaringan-internasional-sita-12-ton-sabu', 'SIARAN PERS\r\nSinergi penegakan hukum dalam pemberantasan narkotika kembali membuahkan hasil. Setelah menggagalkan penyelundupan 1,16 ton ketamine di p...', '<p>SIARAN PERS</p>\r\n<p>Sinergi penegakan hukum dalam pemberantasan narkotika kembali membuahkan hasil. Setelah menggagalkan penyelundupan 1,16 ton ketamine di perairan Selat Malaka, Tim Gabungan yang terdiri atas BNN, Polri, serta Bea dan Cukai kembali mengungkap jaringan sindikat narkotika internasional yang mengoperasikan laboratorium gelap narkotika di Aceh. Operasi yang melibatkan National Narcotics Control Commission (NNCC) China ini berhasil mengamankan 11 orang tersangka serta menyita barang bukti sabu dengan total berat bruto mencapai 1,2 ton.</p>\r\n<p>Pengungkapan ini berawal dari pertukaran informasi intelijen antara NNCC China dan aparat penegak hukum Indonesia terkait aktivitas jaringan narkotika asal Tiongkok yang diduga mengirimkan metamfetamin cair (meth oil) ke Indonesia untuk diolah menjadi sabu kristal. Informasi tersebut kemudian ditindaklanjuti melalui penyelidikan bersama untuk menelusuri pergerakan para pelaku hingga lokasi yang diduga menjadi tempat pemurnian dan produksi narkotika di wilayah Aceh.</p>\r\n<p>Berdasarkan hasil penyelidikan, Tim Gabungan melakukan penindakan pada Rabu (21/10) di sebuah ruko yang diduga menjadi lokasi laboratorium gelap narkotika. Dalam operasi tersebut, petugas mengamankan 11 tersangka, termasuk dua warga negara Tiongkok berinisial LJ dan XM yang diduga berperan sebagai peracik atau koki narkotika. Sembilan tersangka lainnya merupakan warga negara Indonesia yang diduga terlibat dengan peran berbeda, mulai dari asisten koki hingga penghubung dan kurir.</p>\r\n<p>[baca-juga slug=\"bnn-perkuat-pengawasan-jalur-laut-dan-kerja-sama-internasional-berantas-narkotika\"]</p>\r\n<p>Dari hasil penggeledahan di lokasi laboratorium gelap narkotika petugas menyita barang bukti narkotika berupa 20 drum berisi sabu cair (meth oil) dan sekitar 500 kilogram sabu kristal (crystal meth), dengan total berat bruto mencapai 1,2 ton. Petugas juga menemukan empat kompor, dua tungku, tujuh tabung gas LPG ukuran 12 kilogram, serta tiga mesin cuci yang diduga digunakan dalam proses pengolahan sabu kristal. Seluruh barang bukti tersebut menguatkan dugaan adanya aktivitas pengolahan metamfetamina cair menjadi sabu kristal di lokasi tersebut.</p>\r\n<p>Saat ini, Tim Gabungan masih melakukan pengembangan penyidikan untuk mengungkap asal-usul bahan baku, menelusuri jalur distribusi, serta mengidentifikasi pihak lain yang terlibat dalam jaringan narkotika internasional tersebut. Keberhasilan pengungkapan ini menegaskan pentingnya kolaborasi lintas lembaga dan kerja sama internasional dalam membongkar jaringan narkotika hingga ke fasilitas produksinya, sekaligus memutus mata rantai peredaran gelap narkotika demi melindungi masyarakat dan generasi bangsa.</p>\r\n<p>#warondrugsforhumanity</p>', 'storage/unggulan/2026/unggulan-1794057619-nlys3F.jpeg', NULL, 'published', '2026-11-07 13:21:20', 2, 0, '2026-11-07 13:21:20', '2026-11-11 22:33:14', 'berita');
INSERT INTO `articles` (`id`, `user_id`, `title`, `slug`, `excerpt`, `content`, `featured_image`, `featured_video`, `status`, `published_at`, `views_count`, `is_featured`, `created_at`, `updated_at`, `jenis`) VALUES (36, 29, 'BERSINERGI BERANTAS NARKOTIKA, LINDUNGI MASA DEPAN ANAK BANGSA', 'bersinergi-berantas-narkotika-lindungi-masa-depan-anak-bangsa', 'Kapolri sekaligus Kepala BNN RI, Jenderal Polisi Suyudi Ario Seto, menegaskan komitmen negara untuk memberantas sindikat narkotika dan melindungi gene...', '<p>Kapolri sekaligus Kepala BNN RI, Jenderal Polisi Suyudi Ario Seto, menegaskan komitmen negara untuk memberantas sindikat narkotika dan melindungi generasi bangsa dari ancaman peredaran gelap narkotika. Komitmen tersebut diwujudkan melalui penegakan hukum yang tegas dan sinergi antarlembaga, sebagaimana terlihat dari dua pengungkapan besar jaringan narkotika internasional di wilayah Sumatera yang disampaikan pada Jumat (23/10).</p>\r\n<p>Dalam dua operasi di lokasi berbeda, Tim Gabungan BNN, Polri, serta Bea dan Cukai berhasil mengamankan 1,16 ton ketamine dari kapal MT Global 168 di perairan Tanjung Balai Asahan, Sumatera Utara, serta mengungkap laboratorium gelap narkotika di wilayah Pidie, Aceh, dengan barang bukti sabu seberat 1,2 ton bruto. Kedua pengungkapan ini menunjukkan keseriusan aparat dalam menindak beragam modus kejahatan narkotika, mulai dari penyelundupan melalui jalur laut hingga produksi narkotika secara ilegal.</p>\r\n<p>Besarnya barang bukti yang diamankan juga menggambarkan besarnya potensi bahaya yang berhasil dicegah melalui upaya pemberantasan narkotika. Dalam konferensi pers pengungkapan 1,16 ton ketamine di Pelabuhan Bandar Deli Belawan, Sumatera Utara, Jenderal Polisi Suyudi Ario Seto menyampaikan bahwa penyitaan tersebut diperkirakan dapat menyelamatkan sekitar 5,8 juta jiwa dari potensi penyalahgunaan narkotika serta mencegah kerugian biaya rehabilitasi hingga Rp 116 triliun.</p>\r\n<p>[baca-juga slug=\"sinergi-bnn-polri-bea-dan-cukai-ungkap-laboratorium-gelap-narkotika-jaringan-internasional-sita-12-ton-sabu\"]</p>\r\n<p>&ldquo;Angka-angka fantastis ini merupakan bukti nyata betapa besarnya daya rusak sindikat internasional terhadap ketahanan nasional Kita,&rdquo; tegas Jenderal Polisi Suyudi Ario Seto.</p>\r\n<p>Untuk menghadapi ancaman tersebut, Ia menekankan pentingnya sinergi dan kolaborasi berkelanjutan antaraparat penegak hukum. Ia juga mengajak masyarakat untuk meningkatkan kewaspadaan dan berperan aktif dalam memberikan informasi yang dapat membantu mengungkap peredaran gelap narkotika.</p>\r\n<p>&ldquo;Jangan pernah menganggap ancaman narkotika sebagai persoalan yang jauh dari Kita. Sindikat akan selalu mencari celah kelengahan di lingkungan Kita. Oleh karena itu, setiap informasi, kecurigaan di lapangan, dan kepedulian masyarakat adalah mata dan telinga yang menjadi bagian dari pertahanan bangsa Kita,&rdquo; ungkapnya.</p>\r\n<p>BNN bersama seluruh aparat penegak hukum berkomitmen untuk terus memperkuat sinergi dalam memutus mata rantai peredaran gelap narkotika. Komitmen ini menjadi bagian dari upaya melindungi masyarakat dan menyelamatkan generasi bangsa dari ancaman narkotika, sejalan dengan semangat War on Drugs for Humanity.</p>\r\n<p>#warondrugsforhumanity</p>', 'storage/galeri/2026/galeri-1794057810-MbM52s.jpeg', NULL, 'published', '2026-11-07 13:24:13', 4, 0, '2026-11-07 13:24:13', '2026-11-11 21:58:26', 'berita');
INSERT INTO `articles` (`id`, `user_id`, `title`, `slug`, `excerpt`, `content`, `featured_image`, `featured_video`, `status`, `published_at`, `views_count`, `is_featured`, `created_at`, `updated_at`, `jenis`) VALUES (37, 29, 'BNN Jemput Tersangka dan Barang Bukti 1,16 Ton Ketamin Kasus Kapal Medan', 'bnn-jemput-tersangka-dan-barang-bukti-116-ton-ketamin-kasus-kapal-medan', 'Badan Narkotika Nasional Republik Indonesia (BNN RI) bersama Bareskrim Polri dan Ditjen Bea Cukai melaksanakan penjemputan tersangka serta barang bukt...', '<p>Badan Narkotika Nasional Republik Indonesia (BNN RI) bersama Bareskrim Polri dan Ditjen Bea Cukai melaksanakan penjemputan tersangka serta barang bukti (BB) kasus tindak pidana narkotika jaringan internasional &ldquo;Kapal Medan&rdquo; (MT Global 168) di Terminal 1 Bandara Internasional Soekarno-Hatta, Tangerang, Banten, pada Senin (26/10).</p>\r\n<p>​Kegiatan penjemputan gabungan ini dijadwalkan mendarat (landing) pada pukul 16.00 WIB. Agenda tersebut merupakan tindak lanjut dari keberhasilan pengungkapan penyelundupan narkotika jenis Ketamin HCl seberat 1,16 ton di jalur laut perairan Tanjung Balai Asahan.</p>\r\n<p>​Dalam pengungkapan kasus ini, BNN RI memperkuat pengawasan dan analisis sinergis melalui joint investigation serta pemantauan Automatic Identification System (AIS) untuk memetakan pergerakan kapal tanker MT Global 168 yang mencurigakan, mulai dari kawasan Laut Andaman hingga perairan Tanjung Balai Asahan.</p>\r\n<p>​Dari operasi penindakan laut gabungan tersebut, petugas mengamankan tersangka berinisial YCY&mdash;warga negara Taiwan yang berperan sebagai pengendali pengiriman barang bukti&mdash;serta menyita 58 karung hijau berisi 1.160 bungkus paket Ketamin HCl dengan total berat 1,16 ton yang disembunyikan di ruang pompa (pump room) kapal.</p>\r\n<p>[baca-juga slug=\"bersinergi-berantas-narkotika-lindungi-masa-depan-anak-bangsa\"]</p>\r\n<p>​Melalui penjemputan ini, BNN menegaskan komitmennya untuk terus mengusut tuntas jaringan peredaran gelap narkotika lintas negara serta memperketat pengawasan di seluruh wilayah perairan Indonesia dari ancaman penyelundupan barang haram.</p>\r\n<p>#warondrugsforhumanity</p>', 'storage/unggulan/2026/unggulan-1794058109-JLsPgS.jpeg', NULL, 'published', '2026-11-07 13:27:00', 2, 0, '2026-11-07 13:27:11', '2026-11-18 07:50:19', 'berita');
INSERT INTO `articles` (`id`, `user_id`, `title`, `slug`, `excerpt`, `content`, `featured_image`, `featured_video`, `status`, `published_at`, `views_count`, `is_featured`, `created_at`, `updated_at`, `jenis`) VALUES (38, 29, 'BNN Perkuat Pemutakhiran Data Kawasan Rawan Narkoba melalui Pengukuran IKRN Tahun 2026 Berbasis Website', 'bnn-perkuat-pemutakhiran-data-kawasan-rawan-narkoba-melalui-pengukuran-ikrn-tahun-2026-berbasis-website', 'Jakarta, 4 November 2026 &ndash; Badan Narkotika Nasional (BNN) melalui Direktorat Pemberdayaan Alternatif, Deputi Bidang Pemberdayaan Masyarakat, men...', '<p>Jakarta, 4 November 2026 &ndash; Badan Narkotika Nasional (BNN) melalui Direktorat Pemberdayaan Alternatif, Deputi Bidang Pemberdayaan Masyarakat, menyelenggarakan Rapat Pengolahan Data Indeks Kawasan Rawan Narkoba (IKRN) Tahun 2026 sekaligus Sosialisasi Teknis Pengumpulan Data IKRN Berbasis Website. Kegiatan dilaksanakan secara daring melalui Zoom Meeting dan diikuti oleh jajaran PJ Dayamas BNNP, PJ Dayamas BNN Kabupaten/Kota seluruh Indonesia, serta personel Deputi Bidang Pemberdayaan Masyarakat.</p>\r\n<p>Kegiatan diawali dengan sambutan sekaligus pembukaan oleh Direktur Pemberdayaan Alternatif, Brigjen Pol Drs. Edi Swasono, MM. Dalam arahannya, Direktur menekankan pentingnya pemutakhiran data kawasan rawan narkoba sebagai dasar evaluasi pelaksanaan Program Pemberdayaan Alternatif sekaligus landasan dalam menentukan kebijakan penanganan kawasan rawan narkoba ke depan.</p>\r\n<p>Berdasarkan data pemetaan nasional yang disampaikan dalam sambutan Direktur, terdapat 9.330 desa/kelurahan yang teridentifikasi sebagai kawasan rawan narkoba, terdiri atas 392 kawasan kategori Bahaya dan 8.938 kawasan kategori Waspada. Sementara itu, dari total 83.669 desa/kelurahan di Indonesia, cakupan pemetaan baru mencapai 45.764 desa/kelurahan atau sekitar 54,70 persen. Kondisi tersebut menunjukkan perlunya penguatan pengumpulan dan pemutakhiran data secara berkelanjutan agar cakupan pemetaan dapat terus ditingkatkan.</p>\r\n<p>[baca-juga slug=\"bnn-jemput-tersangka-dan-barang-bukti-116-ton-ketamin-kasus-kapal-medan\"]</p>\r\n<p>Dalam kegiatan tersebut, materi sosialisasi teknis disampaikan oleh narasumber dari Penggerak Swadaya Masyarakat Direktorat Pemberdayaan Alternatif, yang membahas mekanisme pengumpulan data IKRN Tahun 2026 melalui sistem berbasis website. Materi meliputi pengenalan IKRN, penentuan target dan lokus pengukuran, tata cara penggunaan website, serta mekanisme pengisian kuesioner yang melibatkan tiga kelompok responden, yaitu masyarakat, aparatur desa/kelurahan, dan aparat penegak hukum.</p>\r\n<p>Pengukuran IKRN Tahun 2026 diarahkan antara lain pada 208 kawasan yang mendapatkan intervensi Program Pemberdayaan Alternatif melalui anggaran reguler dan Anggaran Biaya Tambahan (ABT). Selain itu, pengukuran juga mencakup wilayah yang belum memiliki indeks atau belum pernah diukur pada periode 2024&ndash;2025, wilayah yang mendapatkan intervensi melalui sinergi stakeholder maupun dukungan hibah/Corporate Social Responsibility (CSR), serta wilayah yang terindikasi mengalami perubahan status kerawanan narkoba.</p>\r\n<p>Salah satu aspek penting dalam pengukuran IKRN adalah mengetahui perkembangan kondisi kawasan setelah mendapatkan intervensi program. Hasil pengukuran akan digunakan untuk mengevaluasi peningkatan derajat keterpulihan kawasan rawan narkoba, sehingga pelaksanaan Program Pemberdayaan Alternatif dapat dinilai berdasarkan perubahan kondisi kawasan, bukan hanya berdasarkan terlaksananya kegiatan.</p>\r\n<p>Melalui kegiatan ini, BNNP dan BNNK diharapkan dapat melaksanakan pengumpulan data secara menyeluruh, objektif, dan sesuai dengan kondisi faktual di lapangan. Validitas data menjadi hal penting agar hasil pengukuran dapat dipertanggungjawabkan dan menjadi dasar penyusunan kebijakan penanganan kawasan rawan narkoba Tahun 2027.</p>\r\n<p>Melalui penguatan pengukuran IKRN berbasis website, BNN terus mendorong tata kelola data yang lebih terukur dan akuntabel sebagai bagian dari upaya mewujudkan kawasan yang tangguh, produktif, dan tanggap siaga dalam menghadapi ancaman penyalahgunaan serta peredaran gelap narkoba. (YW)</p>', 'storage/galeri/2026/galeri-1794058841-Pe3kQi.jpg', NULL, 'published', '2026-11-07 13:50:00', 24, 0, '2026-11-07 13:50:22', '2026-11-18 07:50:38', 'foto');
INSERT INTO `articles` (`id`, `user_id`, `title`, `slug`, `excerpt`, `content`, `featured_image`, `featured_video`, `status`, `published_at`, `views_count`, `is_featured`, `created_at`, `updated_at`, `jenis`) VALUES (39, 29, 'BNN SAMBUT INISIATIF PEMKOT PARIAMAN UNTUK PEMBENTUKAN BNN KOTA DAN OPTIMALISASI LAYANAN REHABILITASI', 'bnn-sambut-inisiatif-pemkot-pariaman-untuk-pembentukan-bnn-kota-dan-optimalisasi-layanan-rehabilitasi', 'Badan Narkotika Nasional (BNN) menerima audiensi jajaran Forum Koordinasi Pimpinan Daerah (Forkopimda) Kota Pariaman, Sumatera Barat, di Gedung Tan Sa...', '<p>Badan Narkotika Nasional (BNN) menerima audiensi jajaran Forum Koordinasi Pimpinan Daerah (Forkopimda) Kota Pariaman, Sumatera Barat, di Gedung Tan Satrisna BNN, Cawang, Jakarta Timur, pada Kamis (5/11). Wali Kota Pariaman, Yota Balad, beserta jajaran Forkopimda diterima oleh Direktur Pascarehabilitasi BNN, Rose Iptriwulandhani, dan Kepala Biro SDMAO BNN, Nuryanto.</p>\r\n<p>Kunjungan studi komparatif Pemerintah Kota Pariaman ini membahas rencana pembentukan BNN Kota Pariaman serta kebutuhan layanan rehabilitasi bagi masyarakat yang terpapar penyalahgunaan narkotika. Keberadaan instansi vertikal BNN dinilai semakin diperlukan, mengingat posisi Pariaman sebagai daerah wisata sekaligus jalur perlintasan yang memiliki kerawanan terhadap penyalahgunaan dan peredaran gelap narkotika.</p>\r\n<p>Wali Kota Pariaman menjelaskan bahwa hingga saat ini Kota Pariaman belum memiliki BNN Kota maupun fasilitas rujukan rehabilitasi yang secara khusus dapat memenuhi kebutuhan masyarakat setempat. Meskipun telah tersedia Institusi Penerima Wajib Lapor (IPWL) di RSUD Pariaman, pengelolaan layanan tersebut berada di bawah kewenangan Pemerintah Provinsi Sumatera Barat, bukan Pemerintah Kota Pariaman, meskipun fasilitasnya berlokasi di wilayah administratif Kota Pariaman.</p>\r\n<p>[baca-juga slug=\"bnn-perkuat-pemutakhiran-data-kawasan-rawan-narkoba-melalui-pengukuran-ikrn-tahun-2026-berbasis-website\"]</p>\r\n<p>Kondisi tersebut menjadi salah satu alasan Pemerintah Kota Pariaman memandang perlu adanya layanan rehabilitasi yang lebih mudah dijangkau masyarakat. Terlebih, daya tampung IPWL yang tersedia masih terbatas sehingga belum dapat mengakomodasi seluruh masyarakat Pariaman yang membutuhkan layanan rehabilitasi. Sebagai bentuk keseriusan mendukung pembentukan BNN Kota Pariaman, Wali Kota Yota Balad juga menyatakan kesiapan pemerintah daerah untuk menghibahkan lahan sebagai lokasi pembangunan kantor BNN.</p>\r\n<p>Menanggapi inisiatif tersebut, Kepala Biro SDMAO BNN menyampaikan apresiasi atas komitmen Pemerintah Kota Pariaman. Menurutnya, kesediaan pemerintah daerah untuk mendukung pembentukan BNN Kota merupakan wujud nyata komitmen dalam membangun sinergi dan menjalin kolaborasi dengan BNN guna mengoptimalkan pelaksanaan Pencegahan dan Pemberantasan Penyalahgunaan dan Peredaran Gelap Narkotika (P4GN).</p>\r\n<p>Sementara itu, terkait kebutuhan layanan rehabilitasi, Direktur Pascarehabilitasi BNN menyatakan kesiapan untuk memberikan pendampingan serta peningkatan kapasitas bagi petugas apabila Pemerintah Kota Pariaman menyiapkan klinik yang dapat ditunjuk sebagai IPWL. Dukungan tersebut diharapkan dapat membantu menghadirkan layanan rehabilitasi yang lebih mudah diakses masyarakat, khususnya bagi penyalahguna narkotika yang membutuhkan penanganan.</p>\r\n<p>BNN berharap kunjungan ini menjadi langkah awal bagi terbangunnya kerja sama yang konkret dan berkelanjutan dengan Pemerintah Kota Pariaman. Sinergi kedua pihak diharapkan dapat mendukung ketersediaan layanan P4GN yang lebih dekat dengan masyarakat, baik dalam upaya pencegahan maupun penanganan penyalahgunaan narkotika, sehingga masyarakat Kota Pariaman semakin terlindungi dari ancaman narkoba.</p>\r\n<p>#warondrugsforhumanity</p>', 'storage/unggulan/2026/unggulan-1794060207-ybCMBr.jpeg', NULL, 'published', '2026-11-07 14:04:19', 13, 0, '2026-11-07 14:04:19', '2026-11-20 02:38:34', 'berita');
INSERT INTO `articles` (`id`, `user_id`, `title`, `slug`, `excerpt`, `content`, `featured_image`, `featured_video`, `status`, `published_at`, `views_count`, `is_featured`, `created_at`, `updated_at`, `jenis`) VALUES (40, 29, 'PMA dan PMMA: Zat Berbahaya yang Sering Disalahartikan sebagai Ekstasi', 'pma-dan-pmma-zat-berbahaya-yang-sering-disalahartikan-sebagai-ekstasi', 'Pengertian PMA dan PMMA\r\nParamethoxyamphetamine (PMA) dan paramethoxymethamphetamine (PMMA) merupakan zat sintetis yang termasuk dalam kelompok stimul...', '<p><span style=\"font-size: 14pt; font-family: georgia, palatino, serif;\"><strong><span style=\"color: rgb(0, 0, 0);\">Pengertian PMA dan PMMA</span></strong></span></p>\r\n<p><span style=\"color: rgb(0, 0, 0);\"><strong>Paramethoxyamphetamine (PMA) </strong>dan <strong>paramethoxymethamphetamine (PMMA)</strong> merupakan zat sintetis yang termasuk dalam kelompok stimulan sekaligus memiliki efek halusinogen atau empati (empathogen) yang mirip dengan MDMA atau yang lebih dikenal sebagai ekstasi. Kedua zat ini telah dikenal sejak tahun 1970-an dan sering kali muncul di pasar gelap sebagai bagian dari obat-obatan pesta. Banyak orang yang mengonsumsi PMA atau PMMA sebenarnya mengira bahwa mereka sedang menggunakan MDMA, padahal kenyataannya zat yang dikonsumsi bisa saja tidak mengandung MDMA sama sekali. Dalam banyak kasus, pil yang dijual sebagai ekstasi justru merupakan campuran berbagai zat lain seperti amfetamin, PMA, PMMA, ketamin, atau senyawa sintetis lainnya.</span></p>\r\n<p><span style=\"color: rgb(0, 0, 0);\">Kesalahan persepsi ini menjadi sangat berbahaya karena PMA dan PMMA memiliki tingkat toksisitas yang lebih tinggi dibandingkan MDMA. Selain itu, efek yang ditimbulkan juga cenderung kurang memberikan rasa euforia, tetapi justru lebih berisiko terhadap kesehatan. Hal ini menjadikan kedua zat tersebut sebagai salah satu penyebab berbagai kasus overdosis dan kematian di berbagai negara, termasuk peningkatan kasus kematian yang pernah terjadi di Inggris dan Wales pada tahun 2012&ndash;2013 serta beberapa kasus di Australia dan Irlandia.</span></p>\r\n<p style=\"text-align: justify;\" data-section-id=\"1baju29\" data-start=\"1494\" data-end=\"1526\"><span style=\"font-size: 14pt;\"><strong><span style=\"color: rgb(0, 0, 0);\">Bentuk dan Penggunaan PMA dan PMMA</span></strong></span></p>\r\n<p><span style=\"color: rgb(0, 0, 0);\">Secara fisik, PMA dan PMMA sangat sulit dibedakan dari MDMA karena biasanya dijual dalam bentuk tablet atau kapsul dengan berbagai warna, ukuran, serta logo tertentu. Beberapa nama jalanan yang dikenal antara lain &ldquo;Dr Death&rdquo;, &ldquo;Death&rdquo;, &ldquo;Red Mitsubishi&rdquo;, hingga &ldquo;Pink Ecstasy&rdquo;. Tidak adanya perbedaan visual yang jelas membuat masyarakat tidak dapat mengetahui kandungan sebenarnya dari pil yang dikonsumsi tanpa pengujian laboratorium.</span></p>\r\n<p><span style=\"color: rgb(0, 0, 0);\">Dalam penggunaannya, PMA dan PMMA umumnya dikonsumsi dengan cara ditelan, namun juga dapat digunakan melalui cara lain seperti dihirup atau disuntikkan. Karena bentuk dan cara penggunaannya yang serupa dengan ekstasi, risiko kesalahan konsumsi menjadi semakin tinggi, terutama di lingkungan pesta atau klub malam.</span></p>\r\n<p><span style=\"color: rgb(0, 0, 0);\"><img style=\"max-width: 100%; height: 410px; border-radius: 4px;\" src=\"/storage/unggulan/2026/unggulan-1794121578-LmgRWy.webp\" alt=\"pma-dan-pmma-zat-berbahaya-yang-sering-disalahartikan-sebagai-ekstasi\" width=\"712\"></span></p>\r\n<p style=\"text-align: justify;\" data-section-id=\"19hfjmd\" data-start=\"2278\" data-end=\"2320\"><span style=\"font-size: 14pt;\"><strong><span style=\"color: rgb(0, 0, 0);\">Cara Kerja dan Efek yang Ditimbulkan PMA dan PMMA</span></strong></span></p>\r\n<p><span style=\"color: rgb(0, 0, 0);\">PMA dan PMMA bekerja dengan memengaruhi sistem saraf pusat, terutama dengan meningkatkan aktivitas zat kimia di otak yang berkaitan dengan suasana hati, energi, dan persepsi sensorik. Efek yang dirasakan dapat berbeda pada setiap individu, tergantung pada kondisi fisik seperti berat badan dan kesehatan, pengalaman penggunaan sebelumnya, jumlah zat yang dikonsumsi, serta apakah digunakan bersamaan dengan zat lain.</span></p>\r\n<p><span style=\"color: rgb(0, 0, 0);\">Secara umum, efek yang dapat muncul meliputi peningkatan energi dan stimulasi ringan, perubahan persepsi seperti melihat warna atau bentuk yang tidak biasa, peningkatan sensitivitas terhadap suara dan sentuhan, serta gejala fisik seperti pusing, mulut kering, peningkatan suhu tubuh, berkeringat berlebihan, detak jantung dan tekanan darah yang meningkat, hingga mual dan muntah. Beberapa pengguna juga mengalami kejang otot, gerakan mata tidak teratur, serta penurunan nafsu makan.</span></p>\r\n<p><span style=\"color: rgb(0, 0, 0);\">Selain itu, kondisi psikologis dan lingkungan juga sangat memengaruhi pengalaman penggunaan. Keadaan mental seseorang sebelum mengonsumsi zat, seperti rasa cemas atau stres, dapat memperburuk pengalaman yang dirasakan. Lingkungan yang ramai, bising, dan tidak nyaman juga dapat meningkatkan kemungkinan munculnya efek negatif seperti kecemasan, paranoia, atau pengalaman yang tidak menyenangkan.</span></p>\r\n<p style=\"text-align: justify;\" data-section-id=\"19b6zkx\" data-start=\"3620\" data-end=\"3676\"><strong><span style=\"color: rgb(0, 0, 0); font-size: 14pt;\">Perbedaan PMA dan PMMA dengan MDMA dan Risiko yang Lebih Tinggi</span></strong></p>\r\n<p><span style=\"color: rgb(0, 0, 0);\">Meskipun memiliki efek yang mirip dengan MDMA, PMA dan PMMA memiliki beberapa perbedaan penting yang membuatnya jauh lebih berbahaya. Salah satu perbedaan utama adalah waktu munculnya efek yang lebih lambat. Jika MDMA biasanya mulai bekerja dalam waktu 20 hingga 60 menit, PMA dan PMMA dapat memerlukan waktu lebih lama untuk menunjukkan efeknya. Kondisi ini sering membuat pengguna mengira bahwa dosis pertama tidak bekerja, sehingga mereka mengonsumsi tambahan dosis yang justru meningkatkan risiko overdosis.</span></p>\r\n<p><span style=\"color: rgb(0, 0, 0);\">Selain itu, PMA dan PMMA memiliki tingkat toksisitas yang lebih tinggi dan jarak antara dosis &ldquo;ringan&rdquo; dan dosis berbahaya sangat sempit. Kedua zat ini dapat menyebabkan peningkatan suhu tubuh yang ekstrem (hipertermia), gangguan jantung, tekanan darah tinggi, hingga kegagalan organ. Bahkan dalam beberapa kasus, satu pil saja sudah cukup untuk menyebabkan kondisi yang mengancam jiwa, terutama jika dikombinasikan dengan zat lain atau dikonsumsi dalam kondisi kesehatan tertentu.</span></p>\r\n<p><span style=\"color: rgb(0, 0, 0);\"><img style=\"max-width: 100%; height: 486px; border-radius: 4px;\" src=\"/storage/unggulan/2026/unggulan-1794121649-wjhv5M.webp\" alt=\"pma-dan-pmma-zat-berbahaya-yang-sering-disalahartikan-sebagai-ekstasi\" width=\"719\"></span></p>\r\n<p style=\"text-align: justify;\" data-section-id=\"fiafr3\" data-start=\"4673\" data-end=\"4714\"><span style=\"font-size: 14pt;\"><strong><span style=\"color: rgb(0, 0, 0);\">Risiko Overdosis PMA dan PMMA dan Tanda-Tandanya</span></strong></span></p>\r\n<p><span style=\"color: rgb(0, 0, 0);\"><strong>Overdosis</strong> akibat PMA dan PMMA merupakan kondisi serius yang dapat berujung pada <strong>kematian</strong>. Gejala yang dapat muncul antara lain peningkatan suhu tubuh yang sangat tinggi, kejang atau convulsions, kesulitan bernapas, detak jantung yang sangat cepat atau tidak teratur, mual dan muntah hebat, hingga kehilangan kesadaran atau koma. Dalam kondisi yang lebih parah, overdosis juga dapat menyebabkan gagal ginjal dan kerusakan organ lainnya.</span></p>\r\n<p><span style=\"color: rgb(0, 0, 0);\">Situasi ini menjadi lebih berbahaya karena banyak kasus terjadi akibat kesalahan persepsi pengguna yang mengira mereka mengonsumsi ekstasi biasa. Ketika efek tidak segera muncul, mereka cenderung mengonsumsi lebih banyak, yang pada akhirnya meningkatkan risiko fatal.</span></p>\r\n<p style=\"text-align: justify;\" data-section-id=\"lib1cb\" data-start=\"5421\" data-end=\"5476\"><span style=\"font-size: 14pt;\"><strong><span style=\"color: rgb(0, 0, 0);\">Dampak Setelah Penggunaan PMA dan PMMA dan Efek Jangka Panjang</span></strong></span></p>\r\n<p><span style=\"color: rgb(0, 0, 0);\">Setelah efek utama zat ini hilang, pengguna dapat mengalami kondisi yang dikenal sebagai &ldquo;<strong>coming down</strong>&rdquo;, yaitu fase penurunan yang ditandai dengan kesulitan berkonsentrasi, kecemasan, mudah marah, depresi, gangguan tidur, kelelahan, hingga perasaan paranoia. Kondisi ini dapat berlangsung selama beberapa hari setelah penggunaan.</span></p>\r\n<p><span style=\"color: rgb(0, 0, 0);\">Untuk efek jangka panjang, penelitian mengenai PMA dan PMMA masih terbatas. Namun, beberapa studi menunjukkan bahwa dampaknya kemungkinan serupa dengan MDMA, termasuk potensi gangguan pada sistem saraf dan kesehatan mental. Selain itu, meskipun belum ditemukan bukti kuat mengenai ketergantungan fisik, penggunaan berulang dapat menyebabkan toleransi, yaitu kebutuhan untuk mengonsumsi dosis yang lebih tinggi untuk mendapatkan efek yang sama, serta kemungkinan ketergantungan psikologis.</span></p>\r\n<p><span style=\"color: rgb(0, 0, 0);\"><img style=\"max-width: 100%; height: 406px; border-radius: 4px;\" src=\"/storage/unggulan/2026/unggulan-1794121759-Q1hOsB.webp\" alt=\"pma-dan-pmma-zat-berbahaya-yang-sering-disalahartikan-sebagai-ekstasi\" width=\"721\"></span></p>\r\n<p data-section-id=\"24kvhw\" data-start=\"6297\" data-end=\"6337\"><strong><span style=\"color: rgb(0, 0, 0); font-size: 14pt;\">Bahaya Penggunaan PMA dan PMMA Bersama Zat Lain</span></strong></p>\r\n<p><span style=\"color: rgb(0, 0, 0);\">Penggunaan PMA dan PMMA bersamaan dengan zat lain, baik yang legal seperti alkohol maupun zat ilegal lainnya, dapat meningkatkan risiko efek yang tidak terduga dan berbahaya. Kombinasi dengan alkohol dapat memperkuat efek negatif dan meningkatkan tekanan pada tubuh. Sementara itu, penggunaan bersama stimulan lain seperti kokain atau amfetamin dapat menyebabkan peningkatan detak jantung dan tekanan darah yang ekstrem hingga berujung pada gagal jantung. Penggunaan dengan ganja juga dapat meningkatkan risiko kecemasan dan paranoia.</span></p>\r\n<p><span style=\"color: rgb(0, 0, 0);\">Fenomena penggunaan lebih dari satu zat secara bersamaan ini dikenal sebagai <strong>polydrug use</strong>, yang secara umum meningkatkan risiko kesehatan dibandingkan penggunaan satu zat saja.</span></p>', 'storage/unggulan/2026/unggulan-1794121549-TnfdKj.webp', NULL, 'published', '2026-11-08 07:10:00', 32, 0, '2026-11-08 07:10:39', '2026-11-24 00:35:27', 'berita');
INSERT INTO `articles` (`id`, `user_id`, `title`, `slug`, `excerpt`, `content`, `featured_image`, `featured_video`, `status`, `published_at`, `views_count`, `is_featured`, `created_at`, `updated_at`, `jenis`) VALUES (42, 29, 'test', 'test', 'tes', '<p>tes</p>', 'storage/galeri/2026/galeri-1794157131-CkOSZz.png', NULL, 'published', '2026-11-08 10:15:00', 53, 0, '2026-11-08 10:15:19', '2026-12-01 02:08:07', 'foto');
INSERT INTO `articles` (`id`, `user_id`, `title`, `slug`, `excerpt`, `content`, `featured_image`, `featured_video`, `status`, `published_at`, `views_count`, `is_featured`, `created_at`, `updated_at`, `jenis`) VALUES (43, 29, 'Test Berita Video', 'test-1', 'Test Vidio', '<p>Test Vidio</p>', 'images/bnn-featured-thumbnail.jpg', 'storage/video/2026/video-1794150090-21OT7I.mp4', 'published', '2026-11-08 15:02:00', 18, 0, '2026-11-08 15:02:01', '2026-11-23 17:31:12', 'video');
INSERT INTO `articles` (`id`, `user_id`, `title`, `slug`, `excerpt`, `content`, `featured_image`, `featured_video`, `status`, `published_at`, `views_count`, `is_featured`, `created_at`, `updated_at`, `jenis`) VALUES (49, 29, 'BNN RAIH PENGHARGAAN KEMENIMIPAS ATAS PERAN AKTIF DALAM P4GN DI LAPAS DAN RUTAN', 'bnn-raih-penghargaan-kemenimipas-atas-peran-aktif-dalam-p4gn-di-lapas-dan-rutan', 'Upaya Badan Narkotika Nasional (BNN) dalam Pencegahan dan Pemberantasan Penyalahgunaan dan Peredaran Gelap Narkotika (P4GN) di lingkungan lembaga pema...', '<p>Upaya Badan Narkotika Nasional (BNN) dalam Pencegahan dan Pemberantasan Penyalahgunaan dan Peredaran Gelap Narkotika (P4GN) di lingkungan lembaga pemasyarakatan (Lapas) dan rumah tahanan negara (Rutan) mendapat apresiasi dari Kementerian Imigrasi dan Pemasyarakatan (Kemenimipas). Apresiasi tersebut diwujudkan melalui pemberian penghargaan kepada BNN pada Peringatan Hari Bakti ke-2 Kemenimipas yang berlangsung di Auditorium Prof. Dr. H. Muladi, S.H., Politeknik Imigrasi dan Pemasyarakatan Indonesia, Tangerang, Banten, Kamis (19/11).</p>\r\n<p style=\"line-height: 1.15; margin: 0px;\">&nbsp;</p>\r\n<p>Penghargaan diberikan langsung oleh Menteri Imigrasi dan Pemasyarakatan RI, Jenderal Polisi (Purn.) Drs. Agus Andrianto, S.H., M.H., dan diterima oleh Sekretaris Utama BNN RI, Irjen Pol Asep Saepudin, S.I.K. Pemberian penghargaan ini menjadi bentuk apresiasi atas sinergi kedua institusi dalam menangani permasalahan narkotika, khususnya di lingkungan pemasyarakatan yang memerlukan kolaborasi lintas sektor.</p>\r\n<p style=\"line-height: 1.15; margin: 0px;\">&nbsp;</p>\r\n<p>Kerja sama BNN dan Kemenimipas dalam P4GN terus dikembangkan, termasuk dalam pelaksanaan rehabilitasi bagi warga binaan yang mengalami penyalahgunaan narkotika. Upaya ini menjadi perhatian penting mengingat persoalan narkotika di Lapas dan Rutan tidak hanya berkaitan dengan peredaran gelap, tetapi juga menyangkut warga binaan yang membutuhkan layanan pemulihan.</p>\r\n<p>[baca-juga slug=\"pma-dan-pmma-zat-berbahaya-yang-sering-disalahartikan-sebagai-ekstasi\"]</p>\r\n<p>Sejak penandatanganan nota kesepahaman (MoU) dan perjanjian kerja sama pada 2025, kedua institusi telah melaksanakan berbagai upaya bersama untuk mendukung penanganan narkotika di lingkungan pemasyarakatan. Sinergi tersebut mencakup aspek pencegahan, penegakan hukum, hingga rehabilitasi, sebagai bagian dari pendekatan komprehensif dalam menangani permasalahan narkotika.</p>\r\n<p style=\"line-height: 1.15; margin: 0px;\">&nbsp;</p>\r\n<p>BNN dan Kemenimipas berkomitmen untuk terus memperkuat sinergi dalam pelaksanaan P4GN di lingkungan Lapas dan Rutan. Kolaborasi kedua institusi akan terus dikembangkan melalui upaya pencegahan, pemberantasan, penegakan hukum, serta rehabilitasi penyalahgunaan narkotika guna mewujudkan lingkungan pemasyarakatan yang bersih dari narkotika.</p>\r\n<p style=\"line-height: 1.15; margin: 0px;\">&nbsp;</p>\r\n<p>#warondrugsforhumanity</p>', 'storage/unggulan/2026/unggulan-1795350124-dacIkK.jpeg', NULL, 'published', '2008-11-22 12:22:00', 3, 0, '2026-11-22 12:22:24', '2026-12-01 01:56:25', 'berita');
INSERT INTO `articles` (`id`, `user_id`, `title`, `slug`, `excerpt`, `content`, `featured_image`, `featured_video`, `status`, `published_at`, `views_count`, `is_featured`, `created_at`, `updated_at`, `jenis`) VALUES (50, 29, 'BNN MUSNAHKAN BARANG BUKTI NARKOTIKA DARI DUA KASUS PENGUNGKAPAN BNNP DKI JAKARTA', 'bnn-musnahkan-barang-bukti-narkotika-dari-dua-kasus-pengungkapan-bnnp-dki-jakarta', 'Badan Narkotika Nasional (BNN) memusnahkan barang bukti dari dua kasus tindak pidana narkotika yang berhasil diungkap oleh BNN Provinsi DKI Jakarta. D...', '<p style=\"text-align: justify;\"><span style=\"font-family: arial, helvetica, sans-serif;\">Badan Narkotika Nasional (BNN) memusnahkan barang bukti dari dua kasus tindak pidana narkotika yang berhasil diungkap oleh BNN Provinsi DKI Jakarta. Dari total 1.482 gram sabu dan 162 mililiter etomidate yang disita, sebanyak 1.479,17 gram sabu dan 140 mililiter etomidate dimusnahkan setelah sebelumnya disisihkan guna kepentingan uji laboratorium, yaitu sabu sebanyak 2,36 gram dan etomidate sebanyak 22 mililiter.</span></p>\r\n<p style=\"text-align: justify;\"><span style=\"font-family: arial, helvetica, sans-serif;\">Kronologis Pengungkapan Kasus:</span></p>\r\n<p style=\"text-align: justify;\"><span style=\"font-family: arial, helvetica, sans-serif;\">1.⁠ ⁠LKN 0013</span><br><span style=\"font-family: arial, helvetica, sans-serif;\">Petugas BNN Provinsi DKI Jakarta menyita sebuah paket berisi narkoba yang dikirim melalui jasa ekspedisi, pada Sabtu (12/9). Paket tersebut diketahui berasal dari Medan dengan tujuan PT Mandala Sela Express di Koja, Jakarta Utara. Petugas berhasil mengamankan seorang pemilik paket berinisial DT dan mengamankan barang bukti narkotika berupa 989,6 gram sabu yang dibungkus dalam sebuah plastik teh cina berwarna hijau dan 162 mililiter etomidate yang dibungkus dalam 81 kemasan plastik berisi catridge mengandung cairan etomidate.</span></p>\r\n<p style=\"text-align: justify;\"><span style=\"font-family: arial, helvetica, sans-serif;\">2.⁠ ⁠LKN 0014</span><br><span style=\"font-family: arial, helvetica, sans-serif;\">Sebanyak 491,93 gram sabu disita petugas dari dua orang tersangka berinisial AP dan BP, pada Minggu (18/10). Keduanya diamankan petugas BNN Provinsi DKI Jakarta saat mobil yang dikendarainya melintas di jalan tol lingkar luar Jakarta, tepatnya di Gerbang Tol Meruya Utama. Petugas yang sebelumnya telah mendapatkan informasi akan adanya peredaran gelap narkotika yang dibawa dari Palembang menuju Jakarta selanjutnya melakukan penyelidikan hingga akhirnya melakukan penggeledahan terhadap sebuah mobil. Dari hasil penggeledahan petugas menemukan satu bungkus sachet kopi berisi 12,13 gram sabu. Dua hari berselang setelah kedua tersangka dan barang bukti diamankan di kantor BNN Provinsi DKI Jakarta, petugas kembali melakukan penggeledahan terhadap mobil tersangka dan ditemukan 2 bungkus plastik berisi sabu dengan berat masing-masing 283,5 gram dan 196,3 gram. Sehingga total barang bukti yang disita pada pengungkapan kasus ini adalah 491,93 gram sabu.</span></p>\r\n<div class=\"baca-juga\" contenteditable=\"false\" data-baca-juga-slug=\"pma-dan-pmma-zat-berbahaya-yang-sering-disalahartikan-sebagai-ekstasi\"><span class=\"baca-juga-label\">Baca juga: </span><a class=\"baca-juga-link\" href=\"/berita/pma-dan-pmma-zat-berbahaya-yang-sering-disalahartikan-sebagai-ekstasi\">PMA dan PMMA: Zat Berbahaya yang Sering Disalahartikan sebagai Ekstasi</a></div>\r\n<p style=\"margin: 0px; text-align: justify;\"><span style=\"font-family: arial, helvetica, sans-serif;\">Melalui pengungkapan dan pemusnahan barang bukti dari kedua kasus tersebut, BNN menegaskan komitmennya untuk terus memperkuat upaya pemberantasan peredaran gelap narkotika serta melindungi masyarakat dari ancaman penyalahgunaan narkotika. Pemusnahan barang bukti juga ini menjadi wujud komitmen BNN dalam memastikan setiap proses penegakan hukum berjalan secara transparan dan akuntabel, sekaligus mencegah barang bukti narkotika kembali disalahgunakan atau beredar di tengah masyarakat.</span></p>\r\n<p style=\"margin: 0px; text-align: justify; line-height: 1.15;\">&nbsp;</p>\r\n<p style=\"line-height: 1.15; margin: 0px; text-align: justify;\"><span style=\"font-family: arial, helvetica, sans-serif;\">#warondrugsforhumanity</span></p>', 'storage/unggulan/2026/unggulan-1795350435-sh7Ik8.jpeg', NULL, 'published', '2026-11-22 12:27:00', 6, 0, '2026-11-22 12:27:36', '2026-12-01 02:21:54', 'berita');

-- --------------------------------------------------------
-- Table structure for table `birokrasi_categories`
-- --------------------------------------------------------

DROP TABLE IF EXISTS `birokrasi_categories`;
CREATE TABLE `birokrasi_categories` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `description` longtext DEFAULT NULL,
  `is_active` bigint(20) NOT NULL DEFAULT 1,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table `birokrasi_categories`

INSERT INTO `birokrasi_categories` (`id`, `name`, `slug`, `description`, `is_active`, `created_at`, `updated_at`) VALUES (1, 'Road Map Reformasi Birokrasi', 'road-map', 'Peta jalan Reformasi Birokrasi Badan Narkotika Nasional Kota Banjarmasin.', 1, '2026-11-19 02:17:05', '2026-11-19 02:17:05');
INSERT INTO `birokrasi_categories` (`id`, `name`, `slug`, `description`, `is_active`, `created_at`, `updated_at`) VALUES (2, 'Rencana Aksi Reformasi Birokrasi', 'rencana-aksi', 'Rencana aksi yang menjadi pedoman pelaksanaan Reformasi Birokrasi.', 1, '2026-11-19 02:17:05', '2026-11-19 02:17:05');
INSERT INTO `birokrasi_categories` (`id`, `name`, `slug`, `description`, `is_active`, `created_at`, `updated_at`) VALUES (3, 'Laporan Pelaksanaan Reformasi Birokrasi', 'laporan-pelaksanaan', 'Laporan pelaksanaan Reformasi Birokrasi periode berjalan.', 1, '2026-11-19 02:17:05', '2026-11-19 02:17:05');
INSERT INTO `birokrasi_categories` (`id`, `name`, `slug`, `description`, `is_active`, `created_at`, `updated_at`) VALUES (4, 'Evaluasi Reformasi Birokrasi', 'evaluasi', 'Hasil evaluasi Reformasi Birokrasi beserta tindak lanjutnya.', 1, '2026-11-19 02:17:05', '2026-11-19 02:17:05');
INSERT INTO `birokrasi_categories` (`id`, `name`, `slug`, `description`, `is_active`, `created_at`, `updated_at`) VALUES (5, 'Zona Integritas (ZI)', 'zona-integritas', 'Pembangunan Zona Integritas menuju wilayah bebas korupsi dan wilayah birokrasi bersih.', 1, '2026-11-19 02:17:05', '2026-11-19 02:17:05');
INSERT INTO `birokrasi_categories` (`id`, `name`, `slug`, `description`, `is_active`, `created_at`, `updated_at`) VALUES (6, 'Laporan LHKPN', 'laporan-lhkpn', 'Laporan harta kekayaan penyelenggara negara pejabat Badan Narkotika Nasional Kota Banjarmasin.', 1, '2026-11-19 02:17:05', '2026-11-19 02:17:05');
INSERT INTO `birokrasi_categories` (`id`, `name`, `slug`, `description`, `is_active`, `created_at`, `updated_at`) VALUES (7, 'Dokumen Pendukung', 'dokumen-pendukung', 'Dokumen pendukung Reformasi Birokrasi Badan Narkotika Nasional Kota Banjarmasin.', 1, '2026-11-19 02:17:05', '2026-11-19 02:17:05');

-- --------------------------------------------------------
-- Table structure for table `bnn_leaders`
-- --------------------------------------------------------

DROP TABLE IF EXISTS `bnn_leaders`;
CREATE TABLE `bnn_leaders` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` bigint(20) DEFAULT NULL,
  `nama_lengkap` varchar(255) NOT NULL,
  `pangkat` varchar(255) DEFAULT NULL,
  `nrp` varchar(255) DEFAULT NULL,
  `foto` varchar(255) DEFAULT NULL,
  `tempat_lahir` varchar(255) DEFAULT NULL,
  `tanggal_lahir` date DEFAULT NULL,
  `agama` varchar(255) DEFAULT NULL,
  `pendidikan_terakhir` varchar(255) DEFAULT NULL,
  `mulai_menjabat` varchar(255) DEFAULT NULL,
  `akhir_menjabat` varchar(255) DEFAULT NULL,
  `periode` varchar(255) DEFAULT NULL,
  `is_active` bigint(20) NOT NULL DEFAULT 0,
  `sort_order` bigint(20) NOT NULL DEFAULT 0,
  `biografi` longtext DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table `bnn_leaders`

INSERT INTO `bnn_leaders` (`id`, `user_id`, `nama_lengkap`, `pangkat`, `nrp`, `foto`, `tempat_lahir`, `tanggal_lahir`, `agama`, `pendidikan_terakhir`, `mulai_menjabat`, `akhir_menjabat`, `periode`, `is_active`, `sort_order`, `biografi`, `created_at`, `updated_at`) VALUES (3, 29, 'Drs. H.Muhammad Nusri, Msi', NULL, NULL, 'storage/organisasi-kepala/2026/organisasi-kepala-1795759226-kmNiqa.jpg', 'Banjarmasin', '1957-08-21 00:00:00', 'Islam', 'S2 Administrasi Pembangunan', '2011 s.d 2013', NULL, '2011 s.d 2013', 1, 7, NULL, '2026-11-27 06:28:20', '2026-12-01 01:24:29');
INSERT INTO `bnn_leaders` (`id`, `user_id`, `nama_lengkap`, `pangkat`, `nrp`, `foto`, `tempat_lahir`, `tanggal_lahir`, `agama`, `pendidikan_terakhir`, `mulai_menjabat`, `akhir_menjabat`, `periode`, `is_active`, `sort_order`, `biografi`, `created_at`, `updated_at`) VALUES (4, 29, 'AJUN KOMISARIS BESAR POLISI (PURN) H. Ilyas, S.Sos.,MM', NULL, NULL, 'storage/organisasi-kepala/2026/organisasi-kepala-1795760065-6eLoci.jpg', 'Banjarmasin', '1960-05-10 00:00:00', 'Islam', 'S2 Manajemen', '2013 s.d Mei 2018', NULL, '2013 s.d Mei 2018', 1, 6, NULL, '2026-11-27 06:29:42', '2026-12-01 01:27:02');
INSERT INTO `bnn_leaders` (`id`, `user_id`, `nama_lengkap`, `pangkat`, `nrp`, `foto`, `tempat_lahir`, `tanggal_lahir`, `agama`, `pendidikan_terakhir`, `mulai_menjabat`, `akhir_menjabat`, `periode`, `is_active`, `sort_order`, `biografi`, `created_at`, `updated_at`) VALUES (5, 29, '', NULL, NULL, 'storage/organisasi-kepala/2026/organisasi-kepala-1795760099-Pj1XhF.jpg', NULL, NULL, NULL, NULL, NULL, NULL, '', 0, 5, NULL, '2026-11-27 06:29:52', '2026-11-27 07:52:09');
INSERT INTO `bnn_leaders` (`id`, `user_id`, `nama_lengkap`, `pangkat`, `nrp`, `foto`, `tempat_lahir`, `tanggal_lahir`, `agama`, `pendidikan_terakhir`, `mulai_menjabat`, `akhir_menjabat`, `periode`, `is_active`, `sort_order`, `biografi`, `created_at`, `updated_at`) VALUES (6, 29, '', NULL, NULL, 'storage/organisasi-kepala/2026/organisasi-kepala-1795760369-wOQv1z.jpg', NULL, NULL, NULL, NULL, NULL, NULL, '', 0, 4, NULL, '2026-11-27 06:30:00', '2026-11-27 07:52:09');
INSERT INTO `bnn_leaders` (`id`, `user_id`, `nama_lengkap`, `pangkat`, `nrp`, `foto`, `tempat_lahir`, `tanggal_lahir`, `agama`, `pendidikan_terakhir`, `mulai_menjabat`, `akhir_menjabat`, `periode`, `is_active`, `sort_order`, `biografi`, `created_at`, `updated_at`) VALUES (7, 29, '', NULL, NULL, 'storage/organisasi-kepala/2026/organisasi-kepala-1795760542-pr4NTL.jpg', NULL, NULL, NULL, NULL, NULL, NULL, '', 0, 3, NULL, '2026-11-27 06:30:16', '2026-11-27 07:52:09');
INSERT INTO `bnn_leaders` (`id`, `user_id`, `nama_lengkap`, `pangkat`, `nrp`, `foto`, `tempat_lahir`, `tanggal_lahir`, `agama`, `pendidikan_terakhir`, `mulai_menjabat`, `akhir_menjabat`, `periode`, `is_active`, `sort_order`, `biografi`, `created_at`, `updated_at`) VALUES (8, 29, '', NULL, NULL, 'storage/organisasi-kepala/2026/organisasi-kepala-1795760888-aeKaQp.webp', NULL, NULL, NULL, NULL, NULL, NULL, '', 0, 2, NULL, '2026-11-27 06:30:29', '2026-11-27 07:52:09');
INSERT INTO `bnn_leaders` (`id`, `user_id`, `nama_lengkap`, `pangkat`, `nrp`, `foto`, `tempat_lahir`, `tanggal_lahir`, `agama`, `pendidikan_terakhir`, `mulai_menjabat`, `akhir_menjabat`, `periode`, `is_active`, `sort_order`, `biografi`, `created_at`, `updated_at`) VALUES (9, 29, '', NULL, NULL, 'images/Wuryantono.jpeg', NULL, NULL, NULL, NULL, NULL, NULL, '', 0, 1, NULL, '2026-11-27 06:30:55', '2026-11-27 07:52:09');

-- --------------------------------------------------------
-- Table structure for table `cache`
-- --------------------------------------------------------

DROP TABLE IF EXISTS `cache`;
CREATE TABLE `cache` (
  `key` varchar(255) NOT NULL,
  `value` longtext NOT NULL,
  `expiration` bigint(20) NOT NULL,
  PRIMARY KEY (`key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- Table structure for table `cache_locks`
-- --------------------------------------------------------

DROP TABLE IF EXISTS `cache_locks`;
CREATE TABLE `cache_locks` (
  `key` varchar(255) NOT NULL,
  `owner` varchar(255) NOT NULL,
  `expiration` bigint(20) NOT NULL,
  PRIMARY KEY (`key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- Table structure for table `categories`
-- --------------------------------------------------------

DROP TABLE IF EXISTS `categories`;
CREATE TABLE `categories` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `description` longtext DEFAULT NULL,
  `color` varchar(255) DEFAULT NULL,
  `is_active` bigint(20) NOT NULL DEFAULT 1,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  `division_id` bigint(20) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table `categories`

INSERT INTO `categories` (`id`, `name`, `slug`, `description`, `color`, `is_active`, `created_at`, `updated_at`, `division_id`) VALUES (1, 'Berita Utama', 'berita-utama', 'Kategori berita utama BNN', '#0084ff', 1, '2026-10-21 03:10:18', '2026-11-19 02:17:05', NULL);
INSERT INTO `categories` (`id`, `name`, `slug`, `description`, `color`, `is_active`, `created_at`, `updated_at`, `division_id`) VALUES (2, 'Berita Kegiatan', 'berita-kegiatan', 'Kategori kegiatan satuan kerja BNN', '#10b981', 1, '2026-10-21 03:10:18', '2026-11-19 02:17:05', NULL);
INSERT INTO `categories` (`id`, `name`, `slug`, `description`, `color`, `is_active`, `created_at`, `updated_at`, `division_id`) VALUES (3, 'Bidang Pemberantasan', 'bidang-pemberantasan', NULL, NULL, 1, '2026-11-02 15:53:30', '2026-11-19 02:17:05', NULL);
INSERT INTO `categories` (`id`, `name`, `slug`, `description`, `color`, `is_active`, `created_at`, `updated_at`, `division_id`) VALUES (4, 'Bidang Sub Bagian Umum', 'bidang-sub-bagian-umum', NULL, NULL, 1, '2026-11-02 15:53:30', '2026-11-19 02:17:05', NULL);
INSERT INTO `categories` (`id`, `name`, `slug`, `description`, `color`, `is_active`, `created_at`, `updated_at`, `division_id`) VALUES (5, 'Bidang Pencegahan dan Pemberdayaan Masyarakat', 'bidang-pencegahan-dan-pemberdayaan-masyarakat', NULL, NULL, 1, '2026-11-02 15:53:30', '2026-11-19 02:17:05', NULL);
INSERT INTO `categories` (`id`, `name`, `slug`, `description`, `color`, `is_active`, `created_at`, `updated_at`, `division_id`) VALUES (6, 'Bidang Rehabilitasi', 'bidang-rehabilitasi', NULL, NULL, 1, '2026-11-02 15:53:30', '2026-11-19 02:17:05', NULL);
INSERT INTO `categories` (`id`, `name`, `slug`, `description`, `color`, `is_active`, `created_at`, `updated_at`, `division_id`) VALUES (7, 'Foto', 'berita-foto', 'Dokumentasi foto kegiatan BNN Kota Banjarmasin', '#7c3aed', 1, '2026-11-04 03:53:01', '2026-11-04 03:53:01', NULL);
INSERT INTO `categories` (`id`, `name`, `slug`, `description`, `color`, `is_active`, `created_at`, `updated_at`, `division_id`) VALUES (8, 'Video', 'berita-video', 'Dokumentasi video kegiatan BNN Kota Banjarmasin', '#e11d48', 1, '2026-11-04 03:53:01', '2026-11-04 03:53:01', NULL);
INSERT INTO `categories` (`id`, `name`, `slug`, `description`, `color`, `is_active`, `created_at`, `updated_at`, `division_id`) VALUES (9, 'Artikel', 'berita-artikel', 'Kategori Artikel BNN Kota Banjarmasin', '#f59e0b', 1, '2026-11-04 04:08:31', '2026-11-04 04:08:31', NULL);
INSERT INTO `categories` (`id`, `name`, `slug`, `description`, `color`, `is_active`, `created_at`, `updated_at`, `division_id`) VALUES (10, 'Siaran Pers', 'berita-siaran-pers', 'Kategori Siaran Pers BNN Kota Banjarmasin', '#0ea5e9', 1, '2026-11-04 04:08:31', '2026-11-04 04:08:31', NULL);
INSERT INTO `categories` (`id`, `name`, `slug`, `description`, `color`, `is_active`, `created_at`, `updated_at`, `division_id`) VALUES (11, 'Unggulan', 'berita-unggulan', 'Berita pilihan yang tampil di sorotan utama halaman beranda.', '#f59e0b', 1, '2026-11-10 14:40:21', '2026-11-10 14:40:21', NULL);
INSERT INTO `categories` (`id`, `name`, `slug`, `description`, `color`, `is_active`, `created_at`, `updated_at`, `division_id`) VALUES (12, 'Berita Satker', 'berita-satker', 'Berita satuan kerja dari bidang mana pun, ditandai penulis pada tiap berita bidang.', '#0ea5e9', 1, '2026-11-10 15:07:03', '2026-11-10 15:07:03', NULL);

-- --------------------------------------------------------
-- Table structure for table `comments`
-- --------------------------------------------------------

DROP TABLE IF EXISTS `comments`;
CREATE TABLE `comments` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` bigint(20) NOT NULL,
  `article_id` bigint(20) NOT NULL,
  `parent_id` bigint(20) DEFAULT NULL,
  `body` longtext NOT NULL,
  `is_approved` bigint(20) NOT NULL DEFAULT 0,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  `permission_status` varchar(255) NOT NULL DEFAULT 'pending',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table `comments`

INSERT INTO `comments` (`id`, `user_id`, `article_id`, `parent_id`, `body`, `is_approved`, `created_at`, `updated_at`, `permission_status`) VALUES (19, 29, 39, NULL, 'Keren', 0, '2026-11-08 10:04:28', '2026-11-08 10:04:28', 'pending');
INSERT INTO `comments` (`id`, `user_id`, `article_id`, `parent_id`, `body`, `is_approved`, `created_at`, `updated_at`, `permission_status`) VALUES (20, 29, 36, NULL, 'Keren Berita Berguna', 1, '2026-11-09 23:49:14', '2026-11-09 23:50:47', 'accepted');

-- --------------------------------------------------------
-- Table structure for table `contact_messages`
-- --------------------------------------------------------

DROP TABLE IF EXISTS `contact_messages`;
CREATE TABLE `contact_messages` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` bigint(20) DEFAULT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `subyek` varchar(255) NOT NULL,
  `pesan` longtext NOT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table `contact_messages`

INSERT INTO `contact_messages` (`id`, `user_id`, `name`, `email`, `subyek`, `pesan`, `created_at`, `updated_at`) VALUES (1, NULL, 'Junet', 'freejpgtopng1@gmail.com', 'Perihal Narasumber untuk kegiatan di SMPN 4 Banjarmasin', 'Kami ingin salahsatu anggota dari BNNK Banjarmasin yang bersedia untuk jadi narasumber', '2026-10-20 08:30:00', '2026-10-23 05:56:43');
INSERT INTO `contact_messages` (`id`, `user_id`, `name`, `email`, `subyek`, `pesan`, `created_at`, `updated_at`) VALUES (2, NULL, 'Udin', 'freejpgtopng3@gmail.com', 'Perihal Narasumber untuk kegiatan di SMPN 4 Banjarmasin', 'Kami ingin salahsatu anggota dari BNNK Banjarmasin yang bersedia untuk jadi narasumber', '2026-10-20 09:15:00', '2026-10-23 05:56:43');
INSERT INTO `contact_messages` (`id`, `user_id`, `name`, `email`, `subyek`, `pesan`, `created_at`, `updated_at`) VALUES (4, 28, 'Ujang Mamat', 'kuncijendela4@gmail.com', 'Pesan Mie Ayam', 'Jangan pakai ayam, pakai pentol aja', '2026-10-28 05:46:02', '2026-10-28 05:46:02');

-- --------------------------------------------------------
-- Table structure for table `email_verifications`
-- --------------------------------------------------------

DROP TABLE IF EXISTS `email_verifications`;
CREATE TABLE `email_verifications` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` bigint(20) NOT NULL,
  `email` varchar(255) NOT NULL,
  `code` varchar(255) NOT NULL,
  `expires_at` datetime NOT NULL,
  `is_used` bigint(20) NOT NULL DEFAULT 0,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table `email_verifications`

INSERT INTO `email_verifications` (`id`, `user_id`, `email`, `code`, `expires_at`, `is_used`, `created_at`, `updated_at`) VALUES (9, 11, 'cokimasukpenjara@gmail.com', '61384', '2026-10-13 01:18:09', 1, '2026-10-13 01:16:09', '2026-10-13 01:16:49');
INSERT INTO `email_verifications` (`id`, `user_id`, `email`, `code`, `expires_at`, `is_used`, `created_at`, `updated_at`) VALUES (10, 12, 'freejpgtopng6@gmail.com', '67181', '2026-10-13 01:54:04', 1, '2026-10-13 01:52:04', '2026-10-13 01:53:30');
INSERT INTO `email_verifications` (`id`, `user_id`, `email`, `code`, `expires_at`, `is_used`, `created_at`, `updated_at`) VALUES (11, 1, 'ilhamm1979@gmail.com', '34604', '2026-10-13 07:03:58', 1, '2026-10-13 07:01:58', '2026-10-13 07:03:01');
INSERT INTO `email_verifications` (`id`, `user_id`, `email`, `code`, `expires_at`, `is_used`, `created_at`, `updated_at`) VALUES (12, 1, 'ilhamm1979@gmail.com', '34325', '2026-10-13 07:05:01', 1, '2026-10-13 07:03:01', '2026-10-13 07:06:24');
INSERT INTO `email_verifications` (`id`, `user_id`, `email`, `code`, `expires_at`, `is_used`, `created_at`, `updated_at`) VALUES (13, 1, 'ilhamm1979@gmail.com', '49241', '2026-10-13 07:08:24', 1, '2026-10-13 07:06:24', '2026-10-13 07:08:02');
INSERT INTO `email_verifications` (`id`, `user_id`, `email`, `code`, `expires_at`, `is_used`, `created_at`, `updated_at`) VALUES (14, 13, 'c030324062@mahasiswa.poliban.ac.id', '97120', '2026-10-14 00:06:01', 1, '2026-10-14 00:04:01', '2026-10-14 00:04:35');
INSERT INTO `email_verifications` (`id`, `user_id`, `email`, `code`, `expires_at`, `is_used`, `created_at`, `updated_at`) VALUES (16, 25, 'freejpgtopng1@gmail.com', '66266', '2026-11-04 02:34:03', 0, '2026-11-04 02:32:03', '2026-11-04 02:32:03');

-- --------------------------------------------------------
-- Table structure for table `failed_jobs`
-- --------------------------------------------------------

DROP TABLE IF EXISTS `failed_jobs`;
CREATE TABLE `failed_jobs` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `uuid` varchar(255) NOT NULL,
  `connection` longtext NOT NULL,
  `queue` longtext NOT NULL,
  `payload` longtext NOT NULL,
  `exception` longtext NOT NULL,
  `failed_at` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- Table structure for table `homepage_kegiatans`
-- --------------------------------------------------------

DROP TABLE IF EXISTS `homepage_kegiatans`;
CREATE TABLE `homepage_kegiatans` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `order` bigint(20) NOT NULL DEFAULT 0,
  `image` varchar(255) NOT NULL,
  `title` varchar(255) NOT NULL,
  `description` longtext NOT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table `homepage_kegiatans`

INSERT INTO `homepage_kegiatans` (`id`, `order`, `image`, `title`, `description`, `created_at`, `updated_at`) VALUES (1, 1, 'storage/kegiatan/bawaan/deteksi-dini-supir.jpeg', 'Deteksi Dini Sopir Angkutan Dalam Rangka Arus Mudik', 'Kegiatan Deteksi Dini Sopir Angkutan dalam Rangka Arus Mudik merupakan pemeriksaan kesehatan bagi sopir angkutan umum menjelang masa mudik, meliputi cek tekanan darah, gula darah, dan kondisi fisik lainnya. Kegiatan ini bertujuan memastikan sopir dalam keadaan sehat dan siap mengemudi, guna mencegah kecelakaan akibat kelelahan atau gangguan kesehatan selama perjalanan mudik.', '2026-10-29 03:56:15', '2026-11-22 12:07:43');
INSERT INTO `homepage_kegiatans` (`id`, `order`, `image`, `title`, `description`, `created_at`, `updated_at`) VALUES (2, 2, 'storage/kegiatan/bawaan/jumat-bersinar-smpn3.jpg', 'Jumat Bersinar di SMPN 3 Banjarmasin', 'Kegiatan edukasi dan sosialisasi bahaya narkoba kepada para siswa SMPN 3 Banjarmasin. Diharapkan dengan kegiatan ini, para pelajar dapat menjauhi narkoba dan fokus pada pendidikan mereka untuk masa depan yang lebih baik.', '2026-10-29 03:56:15', '2026-10-29 03:56:15');
INSERT INTO `homepage_kegiatans` (`id`, `order`, `image`, `title`, `description`, `created_at`, `updated_at`) VALUES (3, 3, 'storage/kegiatan/bawaan/rapat.jpeg', 'Rapat Koordinasi BNN Kota Banjarmasin', 'Rapat koordinasi rutin yang diselenggarakan oleh BNN Kota Banjarmasin guna membahas strategi dan evaluasi program Pencegahan dan Pemberantasan Penyalahgunaan dan Peredaran Gelap Narkotika (P4GN) di wilayah Kota Banjarmasin.', '2026-10-29 03:56:15', '2026-10-29 03:56:15');
INSERT INTO `homepage_kegiatans` (`id`, `order`, `image`, `title`, `description`, `created_at`, `updated_at`) VALUES (4, 4, 'storage/kegiatan/2026/kegiatan-1793246687-6ae2c5df2a032.jpeg', 'Pelayanan Terpadu Keliling', 'Pelayanan Terpadu Keliling Mobil Bungas BNN Kota Banjarmasin dalam rangka memberikan layanan informasi dan konsultasi kepada masyarakat luas secara langsung dan mudah dijangkau.', '2026-10-29 03:56:15', '2026-10-29 04:04:47');

-- --------------------------------------------------------
-- Table structure for table `homepage_news_sections`
-- --------------------------------------------------------

DROP TABLE IF EXISTS `homepage_news_sections`;
CREATE TABLE `homepage_news_sections` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `category_id` bigint(20) NOT NULL,
  `order` bigint(20) NOT NULL DEFAULT 0,
  `is_active` bigint(20) NOT NULL DEFAULT 1,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table `homepage_news_sections`

INSERT INTO `homepage_news_sections` (`id`, `category_id`, `order`, `is_active`, `created_at`, `updated_at`) VALUES (1, 9, 1, 1, '2026-11-24 02:53:32', '2026-11-24 02:53:32');
INSERT INTO `homepage_news_sections` (`id`, `category_id`, `order`, `is_active`, `created_at`, `updated_at`) VALUES (2, 12, 2, 1, '2026-11-24 02:53:32', '2026-11-24 02:53:32');
INSERT INTO `homepage_news_sections` (`id`, `category_id`, `order`, `is_active`, `created_at`, `updated_at`) VALUES (3, 2, 3, 1, '2026-11-24 02:53:32', '2026-11-24 02:53:32');

-- --------------------------------------------------------
-- Table structure for table `homepage_sliders`
-- --------------------------------------------------------

DROP TABLE IF EXISTS `homepage_sliders`;
CREATE TABLE `homepage_sliders` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `order` bigint(20) NOT NULL DEFAULT 0,
  `image` varchar(255) NOT NULL,
  `title` varchar(255) DEFAULT NULL,
  `has_visit_button` bigint(20) NOT NULL DEFAULT 0,
  `link_url` varchar(255) DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table `homepage_sliders`

INSERT INTO `homepage_sliders` (`id`, `order`, `image`, `title`, `has_visit_button`, `link_url`, `created_at`, `updated_at`) VALUES (1, 1, 'storage/slider/bawaan/content-1-slideshow.avif', 'Konten Slider 1', 0, NULL, '2026-10-30 03:52:27', '2026-11-22 12:04:56');
INSERT INTO `homepage_sliders` (`id`, `order`, `image`, `title`, `has_visit_button`, `link_url`, `created_at`, `updated_at`) VALUES (2, 2, 'storage/slider/bawaan/content-2-slideshow.avif', 'Konten Slider 2 - Tolak Narkoba', 0, NULL, '2026-10-30 03:52:27', '2026-10-30 03:52:27');
INSERT INTO `homepage_sliders` (`id`, `order`, `image`, `title`, `has_visit_button`, `link_url`, `created_at`, `updated_at`) VALUES (3, 3, 'storage/slider/bawaan/content-3-slideshow.avif', 'Konten Slider 3 - Alur Pengaduan', 1, 'https://youtu.be/pTitWe9UJfk?si=Ot1rDuR7cN20nXzS', '2026-10-30 03:52:27', '2026-11-06 01:31:40');
INSERT INTO `homepage_sliders` (`id`, `order`, `image`, `title`, `has_visit_button`, `link_url`, `created_at`, `updated_at`) VALUES (5, 4, 'storage/slider/2026/slider-1793333262-6ae4180e82ba3.webp', 'Konten Slider 4', 0, NULL, '2026-11-20 03:49:42', '2026-11-20 03:49:42');

-- --------------------------------------------------------
-- Table structure for table `job_batches`
-- --------------------------------------------------------

DROP TABLE IF EXISTS `job_batches`;
CREATE TABLE `job_batches` (
  `id` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `total_jobs` bigint(20) NOT NULL,
  `pending_jobs` bigint(20) NOT NULL,
  `failed_jobs` bigint(20) NOT NULL,
  `failed_job_ids` longtext NOT NULL,
  `options` longtext DEFAULT NULL,
  `cancelled_at` bigint(20) DEFAULT NULL,
  `created_at` bigint(20) NOT NULL,
  `finished_at` bigint(20) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- Table structure for table `jobs`
-- --------------------------------------------------------

DROP TABLE IF EXISTS `jobs`;
CREATE TABLE `jobs` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `queue` varchar(255) NOT NULL,
  `payload` longtext NOT NULL,
  `attempts` bigint(20) NOT NULL,
  `reserved_at` bigint(20) DEFAULT NULL,
  `available_at` bigint(20) NOT NULL,
  `created_at` bigint(20) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- Table structure for table `media`
-- --------------------------------------------------------

DROP TABLE IF EXISTS `media`;
CREATE TABLE `media` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` bigint(20) NOT NULL,
  `file_name` varchar(255) NOT NULL,
  `file_path` varchar(255) NOT NULL,
  `file_type` varchar(255) DEFAULT NULL,
  `mime_type` varchar(255) DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- Table structure for table `media_libraries`
-- --------------------------------------------------------

DROP TABLE IF EXISTS `media_libraries`;
CREATE TABLE `media_libraries` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `file_path` varchar(255) NOT NULL,
  `file_name` varchar(255) NOT NULL,
  `file_size` varchar(255) DEFAULT NULL,
  `file_type` varchar(255) NOT NULL DEFAULT 'image',
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  `category` varchar(255) NOT NULL DEFAULT 'slider',
  `original_name` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table `media_libraries`

INSERT INTO `media_libraries` (`id`, `file_path`, `file_name`, `file_size`, `file_type`, `created_at`, `updated_at`, `category`, `original_name`) VALUES (1, 'storage/slider/bawaan/content-1-slideshow.avif', 'content-1-slideshow.avif', '82 KB', 'image/avif', '2026-10-30 03:52:27', '2026-10-30 03:52:27', 'slider', NULL);
INSERT INTO `media_libraries` (`id`, `file_path`, `file_name`, `file_size`, `file_type`, `created_at`, `updated_at`, `category`, `original_name`) VALUES (2, 'storage/slider/bawaan/content-2-slideshow.avif', 'content-2-slideshow.avif', '103 KB', 'image/avif', '2026-10-30 03:52:27', '2026-10-30 03:52:27', 'slider', NULL);
INSERT INTO `media_libraries` (`id`, `file_path`, `file_name`, `file_size`, `file_type`, `created_at`, `updated_at`, `category`, `original_name`) VALUES (3, 'storage/slider/bawaan/content-3-slideshow.avif', 'content-3-slideshow.avif', '75 KB', 'image/avif', '2026-10-30 03:52:27', '2026-10-30 03:52:27', 'slider', NULL);
INSERT INTO `media_libraries` (`id`, `file_path`, `file_name`, `file_size`, `file_type`, `created_at`, `updated_at`, `category`, `original_name`) VALUES (4, 'storage/kegiatan/bawaan/deteksi-dini-supir.jpeg', 'deteksi-dini-supir.jpeg', '699 KB', 'image/jpeg', '2026-10-30 03:52:27', '2026-11-02 16:21:27', 'kegiatan', NULL);
INSERT INTO `media_libraries` (`id`, `file_path`, `file_name`, `file_size`, `file_type`, `created_at`, `updated_at`, `category`, `original_name`) VALUES (5, 'storage/kegiatan/bawaan/jumat-bersinar-smpn3.jpg', 'jumat-bersinar-smpn3.jpg', '464 KB', 'image/jpeg', '2026-10-30 03:52:27', '2026-11-02 16:21:27', 'kegiatan', NULL);
INSERT INTO `media_libraries` (`id`, `file_path`, `file_name`, `file_size`, `file_type`, `created_at`, `updated_at`, `category`, `original_name`) VALUES (6, 'storage/kegiatan/bawaan/rapat.jpeg', 'rapat.jpeg', '186 KB', 'image/jpeg', '2026-10-30 03:52:27', '2026-11-02 16:21:27', 'kegiatan', NULL);
INSERT INTO `media_libraries` (`id`, `file_path`, `file_name`, `file_size`, `file_type`, `created_at`, `updated_at`, `category`, `original_name`) VALUES (7, 'storage/kegiatan/bawaan/jumat-bersinar-smpn3-foto2.jpeg', 'jumat-bersinar-smpn3-foto2.jpeg', '425 KB', 'image/jpeg', '2026-10-30 03:52:27', '2026-11-02 16:21:27', 'kegiatan', NULL);
INSERT INTO `media_libraries` (`id`, `file_path`, `file_name`, `file_size`, `file_type`, `created_at`, `updated_at`, `category`, `original_name`) VALUES (8, 'storage/slider/2026/slider-1793333262-6ae4180e82ba3.webp', 'kpscertification.co_.id-jenis-jenis-inspeksi-k3.webp', '63 KB', 'image/webp', '2026-10-30 04:07:42', '2026-10-30 04:07:42', 'slider', NULL);
INSERT INTO `media_libraries` (`id`, `file_path`, `file_name`, `file_size`, `file_type`, `created_at`, `updated_at`, `category`, `original_name`) VALUES (9, 'storage/slider/2026/slider-1793337936-6ae42a50a6395.jpeg', 'WhatsApp Image 2026-10-29 at 10.46.52.jpeg', '167 KB', 'image/jpeg', '2026-10-30 05:25:36', '2026-10-30 05:25:36', 'slider', NULL);
INSERT INTO `media_libraries` (`id`, `file_path`, `file_name`, `file_size`, `file_type`, `created_at`, `updated_at`, `category`, `original_name`) VALUES (10, 'storage/unggulan/bawaan/Berita-1.jpeg', 'Berita-1.jpeg', '261 KB', 'image/jpeg', '2026-11-02 16:21:27', '2026-11-02 16:21:27', 'berita', NULL);
INSERT INTO `media_libraries` (`id`, `file_path`, `file_name`, `file_size`, `file_type`, `created_at`, `updated_at`, `category`, `original_name`) VALUES (11, 'storage/unggulan/bawaan/Berita-2.jpeg', 'Berita-2.jpeg', '215 KB', 'image/jpeg', '2026-11-02 16:21:27', '2026-11-02 16:21:27', 'berita', NULL);
INSERT INTO `media_libraries` (`id`, `file_path`, `file_name`, `file_size`, `file_type`, `created_at`, `updated_at`, `category`, `original_name`) VALUES (12, 'storage/unggulan/bawaan/Berita-3.jpeg', 'Berita-3.jpeg', '178 KB', 'image/jpeg', '2026-11-02 16:21:27', '2026-11-02 16:21:27', 'berita', NULL);
INSERT INTO `media_libraries` (`id`, `file_path`, `file_name`, `file_size`, `file_type`, `created_at`, `updated_at`, `category`, `original_name`) VALUES (13, 'storage/unggulan/bawaan/Berita-4.jpeg', 'Berita-4.jpeg', '177 KB', 'image/jpeg', '2026-11-02 16:21:27', '2026-11-02 16:21:27', 'berita', NULL);
INSERT INTO `media_libraries` (`id`, `file_path`, `file_name`, `file_size`, `file_type`, `created_at`, `updated_at`, `category`, `original_name`) VALUES (14, 'storage/unggulan/bawaan/artikel-1.jpg', 'artikel-1.jpg', '132 KB', 'image/jpeg', '2026-11-02 16:21:27', '2026-11-02 16:21:27', 'berita', NULL);
INSERT INTO `media_libraries` (`id`, `file_path`, `file_name`, `file_size`, `file_type`, `created_at`, `updated_at`, `category`, `original_name`) VALUES (15, 'storage/unggulan/bawaan/artikel-2.jpg', 'artikel-2.jpg', '39 KB', 'image/jpeg', '2026-11-02 16:21:27', '2026-11-02 16:21:27', 'berita', NULL);
INSERT INTO `media_libraries` (`id`, `file_path`, `file_name`, `file_size`, `file_type`, `created_at`, `updated_at`, `category`, `original_name`) VALUES (16, 'storage/unggulan/bawaan/artikel-3.jpg', 'artikel-3.jpg', '64 KB', 'image/jpeg', '2026-11-02 16:21:27', '2026-11-02 16:21:27', 'berita', NULL);
INSERT INTO `media_libraries` (`id`, `file_path`, `file_name`, `file_size`, `file_type`, `created_at`, `updated_at`, `category`, `original_name`) VALUES (17, 'images/bnn-featured-thumbnail.jpg', 'bnn-featured-thumbnail.jpg', '40 KB', 'image/jpeg', '2026-11-02 16:21:27', '2026-11-02 16:21:27', 'berita', NULL);
INSERT INTO `media_libraries` (`id`, `file_path`, `file_name`, `file_size`, `file_type`, `created_at`, `updated_at`, `category`, `original_name`) VALUES (19, 'storage/galeri/2026/galeri-1794044968-d7FdpP.webp', 'galeri-1794044968-d7FdpP.webp', '125 KB', 'image/webp', '2026-11-07 09:49:28', '2026-11-07 09:49:28', 'berita', NULL);
INSERT INTO `media_libraries` (`id`, `file_path`, `file_name`, `file_size`, `file_type`, `created_at`, `updated_at`, `category`, `original_name`) VALUES (20, 'storage/galeri/2026/galeri-1794044978-Zj8c1D.webp', 'galeri-1794044978-Zj8c1D.webp', '134 KB', 'image/webp', '2026-11-07 09:49:38', '2026-11-07 09:49:38', 'berita', NULL);
INSERT INTO `media_libraries` (`id`, `file_path`, `file_name`, `file_size`, `file_type`, `created_at`, `updated_at`, `category`, `original_name`) VALUES (21, 'storage/galeri/2026/galeri-1794044987-Qw6wjy.webp', 'galeri-1794044987-Qw6wjy.webp', '153 KB', 'image/webp', '2026-11-07 09:49:47', '2026-11-07 09:49:47', 'berita', NULL);
INSERT INTO `media_libraries` (`id`, `file_path`, `file_name`, `file_size`, `file_type`, `created_at`, `updated_at`, `category`, `original_name`) VALUES (22, 'storage/unggulan/2026/unggulan-1794046623-uS0F9e.jpg', 'unggulan-1794046623-uS0F9e.jpg', '132 KB', 'image/jpg', '2026-11-07 10:17:03', '2026-11-07 10:17:03', 'berita', NULL);
INSERT INTO `media_libraries` (`id`, `file_path`, `file_name`, `file_size`, `file_type`, `created_at`, `updated_at`, `category`, `original_name`) VALUES (23, 'storage/unggulan/2026/unggulan-1794046629-zudCCP.jpg', 'unggulan-1794046629-zudCCP.jpg', '40 KB', 'image/jpg', '2026-11-07 10:17:09', '2026-11-07 10:17:09', 'berita', NULL);
INSERT INTO `media_libraries` (`id`, `file_path`, `file_name`, `file_size`, `file_type`, `created_at`, `updated_at`, `category`, `original_name`) VALUES (24, 'storage/unggulan/2026/unggulan-1794056732-8dI7gM.jpeg', 'unggulan-1794056732-8dI7gM.jpeg', '317 KB', 'image/jpeg', '2026-11-07 13:05:32', '2026-11-07 13:05:32', 'berita', NULL);
INSERT INTO `media_libraries` (`id`, `file_path`, `file_name`, `file_size`, `file_type`, `created_at`, `updated_at`, `category`, `original_name`) VALUES (25, 'storage/unggulan/2026/unggulan-1794056864-0gZy8A.jpeg', 'unggulan-1794056864-0gZy8A.jpeg', '176 KB', 'image/jpeg', '2026-11-07 13:07:44', '2026-11-07 13:07:44', 'berita', NULL);
INSERT INTO `media_libraries` (`id`, `file_path`, `file_name`, `file_size`, `file_type`, `created_at`, `updated_at`, `category`, `original_name`) VALUES (26, 'storage/unggulan/2026/unggulan-1794057047-MAeLEF.jpeg', 'unggulan-1794057047-MAeLEF.jpeg', '123 KB', 'image/jpeg', '2026-11-07 13:10:47', '2026-11-07 13:10:47', 'berita', NULL);
INSERT INTO `media_libraries` (`id`, `file_path`, `file_name`, `file_size`, `file_type`, `created_at`, `updated_at`, `category`, `original_name`) VALUES (27, 'storage/unggulan/2026/unggulan-1794057179-xMhFtY.jpeg', 'unggulan-1794057179-xMhFtY.jpeg', '283 KB', 'image/jpeg', '2026-11-07 13:12:59', '2026-11-07 13:12:59', 'berita', NULL);
INSERT INTO `media_libraries` (`id`, `file_path`, `file_name`, `file_size`, `file_type`, `created_at`, `updated_at`, `category`, `original_name`) VALUES (28, 'storage/unggulan/2026/unggulan-1794057416-XaO0EY.jpeg', 'unggulan-1794057416-XaO0EY.jpeg', '154 KB', 'image/jpeg', '2026-11-07 13:16:57', '2026-11-07 13:16:57', 'berita', NULL);
INSERT INTO `media_libraries` (`id`, `file_path`, `file_name`, `file_size`, `file_type`, `created_at`, `updated_at`, `category`, `original_name`) VALUES (29, 'storage/unggulan/2026/unggulan-1794057619-nlys3F.jpeg', 'unggulan-1794057619-nlys3F.jpeg', '212 KB', 'image/jpeg', '2026-11-07 13:20:19', '2026-11-07 13:20:19', 'berita', NULL);
INSERT INTO `media_libraries` (`id`, `file_path`, `file_name`, `file_size`, `file_type`, `created_at`, `updated_at`, `category`, `original_name`) VALUES (30, 'storage/galeri/2026/galeri-1794057810-MbM52s.jpeg', 'galeri-1794057810-MbM52s.jpeg', '98 KB', 'image/jpeg', '2026-11-07 13:23:30', '2026-11-07 13:23:30', 'berita', NULL);
INSERT INTO `media_libraries` (`id`, `file_path`, `file_name`, `file_size`, `file_type`, `created_at`, `updated_at`, `category`, `original_name`) VALUES (31, 'storage/unggulan/2026/unggulan-1794058109-JLsPgS.jpeg', 'unggulan-1794058109-JLsPgS.jpeg', '132 KB', 'image/jpeg', '2026-11-07 13:28:29', '2026-11-07 13:28:29', 'berita', NULL);
INSERT INTO `media_libraries` (`id`, `file_path`, `file_name`, `file_size`, `file_type`, `created_at`, `updated_at`, `category`, `original_name`) VALUES (32, 'storage/galeri/2026/galeri-1794058841-uGCFfk.jpg', 'galeri-1794058841-uGCFfk.jpg', '32 KB', 'image/jpg', '2026-11-07 13:40:41', '2026-11-07 13:40:41', 'berita', NULL);
INSERT INTO `media_libraries` (`id`, `file_path`, `file_name`, `file_size`, `file_type`, `created_at`, `updated_at`, `category`, `original_name`) VALUES (33, 'storage/galeri/2026/galeri-1794058841-JvOQKE.jpg', 'galeri-1794058841-JvOQKE.jpg', '30 KB', 'image/jpg', '2026-11-07 13:40:41', '2026-11-07 13:40:41', 'berita', NULL);
INSERT INTO `media_libraries` (`id`, `file_path`, `file_name`, `file_size`, `file_type`, `created_at`, `updated_at`, `category`, `original_name`) VALUES (34, 'storage/galeri/2026/galeri-1794058841-N8DnLL.jpg', 'galeri-1794058841-N8DnLL.jpg', '33 KB', 'image/jpg', '2026-11-07 13:40:41', '2026-11-07 13:40:41', 'berita', NULL);
INSERT INTO `media_libraries` (`id`, `file_path`, `file_name`, `file_size`, `file_type`, `created_at`, `updated_at`, `category`, `original_name`) VALUES (35, 'storage/galeri/2026/galeri-1794058841-U9Hsl5.jpg', 'galeri-1794058841-U9Hsl5.jpg', '26 KB', 'image/jpg', '2026-11-07 13:40:41', '2026-11-07 13:40:41', 'berita', NULL);
INSERT INTO `media_libraries` (`id`, `file_path`, `file_name`, `file_size`, `file_type`, `created_at`, `updated_at`, `category`, `original_name`) VALUES (36, 'storage/galeri/2026/galeri-1794058841-n7aZ0c.jpg', 'galeri-1794058841-n7aZ0c.jpg', '117 KB', 'image/jpg', '2026-11-07 13:40:41', '2026-11-07 13:40:41', 'berita', NULL);
INSERT INTO `media_libraries` (`id`, `file_path`, `file_name`, `file_size`, `file_type`, `created_at`, `updated_at`, `category`, `original_name`) VALUES (37, 'storage/galeri/2026/galeri-1794058841-Pe3kQi.jpg', 'galeri-1794058841-Pe3kQi.jpg', '26 KB', 'image/jpg', '2026-11-07 13:40:41', '2026-11-07 13:40:41', 'berita', NULL);
INSERT INTO `media_libraries` (`id`, `file_path`, `file_name`, `file_size`, `file_type`, `created_at`, `updated_at`, `category`, `original_name`) VALUES (38, 'storage/unggulan/2026/unggulan-1794060207-ybCMBr.jpeg', 'unggulan-1794060207-ybCMBr.jpeg', '168 KB', 'image/jpeg', '2026-11-07 14:03:27', '2026-11-07 14:03:27', 'berita', NULL);
INSERT INTO `media_libraries` (`id`, `file_path`, `file_name`, `file_size`, `file_type`, `created_at`, `updated_at`, `category`, `original_name`) VALUES (39, 'storage/unggulan/2026/unggulan-1794121549-TnfdKj.webp', 'unggulan-1794121549-TnfdKj.webp', '18 KB', 'image/webp', '2026-11-08 07:05:49', '2026-11-08 07:05:49', 'berita', NULL);
INSERT INTO `media_libraries` (`id`, `file_path`, `file_name`, `file_size`, `file_type`, `created_at`, `updated_at`, `category`, `original_name`) VALUES (40, 'storage/unggulan/2026/unggulan-1794121578-LmgRWy.webp', 'unggulan-1794121578-LmgRWy.webp', '18 KB', 'image/webp', '2026-11-08 07:06:18', '2026-11-08 07:06:18', 'berita', NULL);
INSERT INTO `media_libraries` (`id`, `file_path`, `file_name`, `file_size`, `file_type`, `created_at`, `updated_at`, `category`, `original_name`) VALUES (41, 'storage/unggulan/2026/unggulan-1794121649-wjhv5M.webp', 'unggulan-1794121649-wjhv5M.webp', '30 KB', 'image/webp', '2026-11-08 07:07:29', '2026-11-08 07:07:29', 'berita', NULL);
INSERT INTO `media_libraries` (`id`, `file_path`, `file_name`, `file_size`, `file_type`, `created_at`, `updated_at`, `category`, `original_name`) VALUES (42, 'storage/unggulan/2026/unggulan-1794121759-Q1hOsB.webp', 'unggulan-1794121759-Q1hOsB.webp', '12 KB', 'image/webp', '2026-11-08 07:09:19', '2026-11-08 07:09:19', 'berita', NULL);
INSERT INTO `media_libraries` (`id`, `file_path`, `file_name`, `file_size`, `file_type`, `created_at`, `updated_at`, `category`, `original_name`) VALUES (43, 'storage/unggulan/2026/unggulan-1794148372-WFnnfX.png', 'unggulan-1794148372-WFnnfX.png', '1.7 MB', 'image/png', '2026-11-08 14:32:52', '2026-11-08 14:32:52', 'berita', NULL);
INSERT INTO `media_libraries` (`id`, `file_path`, `file_name`, `file_size`, `file_type`, `created_at`, `updated_at`, `category`, `original_name`) VALUES (44, 'storage/video/2026/video-1794150090-21OT7I.mp4', 'video-1794150090-21OT7I.mp4', '13.2 MB', 'video/mp4', '2026-11-08 15:01:30', '2026-11-08 15:01:30', 'berita', NULL);
INSERT INTO `media_libraries` (`id`, `file_path`, `file_name`, `file_size`, `file_type`, `created_at`, `updated_at`, `category`, `original_name`) VALUES (45, 'storage/sisipan/2026/sisipan-1794153417-jmWvZC.jpg', 'sisipan-1794153417-jmWvZC.jpg', '342 KB', 'image/jpg', '2026-11-08 15:56:57', '2026-11-08 15:56:57', 'berita', NULL);
INSERT INTO `media_libraries` (`id`, `file_path`, `file_name`, `file_size`, `file_type`, `created_at`, `updated_at`, `category`, `original_name`) VALUES (47, 'storage/galeri/2026/galeri-1794157131-CkOSZz.png', 'galeri-1794157131-CkOSZz.png', '65 KB', 'image/png', '2026-11-08 16:58:51', '2026-11-08 16:58:51', 'berita', NULL);
INSERT INTO `media_libraries` (`id`, `file_path`, `file_name`, `file_size`, `file_type`, `created_at`, `updated_at`, `category`, `original_name`) VALUES (48, 'storage/galeri/2026/galeri-1794157131-iRA95p.jpg', 'galeri-1794157131-iRA95p.jpg', '41 KB', 'image/jpg', '2026-11-08 16:58:51', '2026-11-08 16:58:51', 'berita', NULL);
INSERT INTO `media_libraries` (`id`, `file_path`, `file_name`, `file_size`, `file_type`, `created_at`, `updated_at`, `category`, `original_name`) VALUES (49, 'storage/galeri/2026/galeri-1794157131-fgKtnx.webp', 'galeri-1794157131-fgKtnx.webp', '14 KB', 'image/webp', '2026-11-08 16:58:51', '2026-11-08 16:58:51', 'berita', NULL);
INSERT INTO `media_libraries` (`id`, `file_path`, `file_name`, `file_size`, `file_type`, `created_at`, `updated_at`, `category`, `original_name`) VALUES (50, 'storage/galeri/2026/galeri-1794157131-kW2ms8.jpg', 'galeri-1794157131-kW2ms8.jpg', '342 KB', 'image/jpg', '2026-11-08 16:58:51', '2026-11-08 16:58:51', 'berita', NULL);
INSERT INTO `media_libraries` (`id`, `file_path`, `file_name`, `file_size`, `file_type`, `created_at`, `updated_at`, `category`, `original_name`) VALUES (51, 'storage/galeri/2026/galeri-1794157131-mGu68d.jpg', 'galeri-1794157131-mGu68d.jpg', '75 KB', 'image/jpg', '2026-11-08 16:58:51', '2026-11-08 16:58:51', 'berita', NULL);
INSERT INTO `media_libraries` (`id`, `file_path`, `file_name`, `file_size`, `file_type`, `created_at`, `updated_at`, `category`, `original_name`) VALUES (52, 'storage/sisipan/2026/sisipan-1794298448-PI7eui.jpg', 'sisipan-1794298448-PI7eui.jpg', '186 KB', 'image/jpg', '2026-11-10 08:14:08', '2026-11-10 08:14:08', 'berita', NULL);
INSERT INTO `media_libraries` (`id`, `file_path`, `file_name`, `file_size`, `file_type`, `created_at`, `updated_at`, `category`, `original_name`) VALUES (60, 'storage/lhkpn-poster/2026/lhkpn-1794749807-Z4GAOt.webp', '1 1', '128004', 'image/webp', '2026-11-15 13:36:47', '2026-11-16 02:43:22', 'lhkpn', NULL);
INSERT INTO `media_libraries` (`id`, `file_path`, `file_name`, `file_size`, `file_type`, `created_at`, `updated_at`, `category`, `original_name`) VALUES (61, 'storage/lhkpn-poster/2026/lhkpn-1794749807-sweKve.webp', '2', '136936', 'image/webp', '2026-11-15 13:36:47', '2026-11-16 02:43:22', 'lhkpn', NULL);
INSERT INTO `media_libraries` (`id`, `file_path`, `file_name`, `file_size`, `file_type`, `created_at`, `updated_at`, `category`, `original_name`) VALUES (62, 'storage/lhkpn-poster/2026/lhkpn-1794749807-8wCfFh.webp', '3', '156622', 'image/webp', '2026-11-15 13:36:47', '2026-11-16 02:43:22', 'lhkpn', NULL);
INSERT INTO `media_libraries` (`id`, `file_path`, `file_name`, `file_size`, `file_type`, `created_at`, `updated_at`, `category`, `original_name`) VALUES (63, 'storage/lhkpn-poster/2026/lhkpn-1794749807-NPJPxl.webp', '4', '140646', 'image/webp', '2026-11-15 13:36:47', '2026-11-16 02:43:22', 'lhkpn', NULL);
INSERT INTO `media_libraries` (`id`, `file_path`, `file_name`, `file_size`, `file_type`, `created_at`, `updated_at`, `category`, `original_name`) VALUES (64, 'storage/ppid-berkas/bawaan/Tindak-Lanjut-Inpres-No.2-tahun-2020-Bagi-KL.pdf', 'Tindak Lanjut Inpres No. 2 Tahun 2020 Bagi Kementerian / Lembaga', '973713', 'application/pdf', '2026-11-16 03:52:58', '2026-11-16 03:52:58', 'ppid', NULL);
INSERT INTO `media_libraries` (`id`, `file_path`, `file_name`, `file_size`, `file_type`, `created_at`, `updated_at`, `category`, `original_name`) VALUES (65, 'storage/ppid-berkas/bawaan/SE-Pedoman-Pelaksanaan-Inpres-No-2-thn-2020-di-Lingkungan-BNN.pdf', 'SE Pedoman Pelaksanaan Inpres No. 2 Tahun 2020 di Lingkungan BNN', '518373', 'application/pdf', '2026-11-16 03:52:58', '2026-11-16 03:52:58', 'ppid', NULL);
INSERT INTO `media_libraries` (`id`, `file_path`, `file_name`, `file_size`, `file_type`, `created_at`, `updated_at`, `category`, `original_name`) VALUES (66, 'storage/ppid-berkas/2026/ppid-berkas-1795157368-ngDjyl.pdf', 'Rencana Kinerja Tahunan Sekretariat Utama BNN 2021 1', '236897', 'application/pdf', '2026-11-20 06:49:28', '2026-11-20 06:49:28', 'ppid', NULL);
INSERT INTO `media_libraries` (`id`, `file_path`, `file_name`, `file_size`, `file_type`, `created_at`, `updated_at`, `category`, `original_name`) VALUES (67, 'storage/birokrasi-berkas/2026/birokrasi-berkas-1795201725-r38Nwj.pdf', 'Rencana Kinerja Tahunan Sekretariat Utama BNN 2021 1', '236897', 'application/pdf', '2026-11-20 19:08:45', '2026-11-20 19:08:45', 'birokrasi', NULL);
INSERT INTO `media_libraries` (`id`, `file_path`, `file_name`, `file_size`, `file_type`, `created_at`, `updated_at`, `category`, `original_name`) VALUES (68, 'storage/birokrasi-berkas/2026/birokrasi-berkas-1795201780-KiagoC.pdf', '9. B Tanggap Darurat', '1111477', 'application/pdf', '2026-11-20 19:09:40', '2026-11-20 19:09:40', 'birokrasi', NULL);
INSERT INTO `media_libraries` (`id`, `file_path`, `file_name`, `file_size`, `file_type`, `created_at`, `updated_at`, `category`, `original_name`) VALUES (69, 'storage/birokrasi-berkas/2026/birokrasi-berkas-1795202412-5ir1PS.pdf', 'LHKPN Deputi Pemberantasan', '114059', 'application/pdf', '2026-11-20 19:20:12', '2026-11-20 19:20:12', 'birokrasi', NULL);
INSERT INTO `media_libraries` (`id`, `file_path`, `file_name`, `file_size`, `file_type`, `created_at`, `updated_at`, `category`, `original_name`) VALUES (70, 'storage/birokrasi-berkas/2026/birokrasi-berkas-1795216223-8ksDg7.pdf', 'Pengumuman Harta Kekayaan LHKPN 899076', '145188', 'application/pdf', '2026-11-20 23:10:23', '2026-11-20 23:10:23', 'birokrasi', NULL);
INSERT INTO `media_libraries` (`id`, `file_path`, `file_name`, `file_size`, `file_type`, `created_at`, `updated_at`, `category`, `original_name`) VALUES (71, 'storage/birokrasi-berkas/2026/birokrasi-berkas-1795216223-P5WopN.pdf', 'Pengumuman Harta Kekayaan LHKPN 899076 1', '142127', 'application/pdf', '2026-11-20 23:10:23', '2026-11-20 23:10:23', 'birokrasi', NULL);
INSERT INTO `media_libraries` (`id`, `file_path`, `file_name`, `file_size`, `file_type`, `created_at`, `updated_at`, `category`, `original_name`) VALUES (72, 'storage/sisipan/2026/sisipan-1795261134-jonkzB.png', 'sisipan-1795261134-jonkzB.png', '2.6 MB', 'image/png', '2026-11-21 11:38:54', '2026-11-21 11:38:54', 'berita', NULL);
INSERT INTO `media_libraries` (`id`, `file_path`, `file_name`, `file_size`, `file_type`, `created_at`, `updated_at`, `category`, `original_name`) VALUES (73, 'storage/sisipan/2026/sisipan-1795264274-F9W00T.png', 'sisipan-1795264274-F9W00T.png', '2.2 MB', 'image/png', '2026-11-21 12:31:14', '2026-11-21 12:31:14', 'berita', NULL);
INSERT INTO `media_libraries` (`id`, `file_path`, `file_name`, `file_size`, `file_type`, `created_at`, `updated_at`, `category`, `original_name`) VALUES (75, 'storage/kegiatan/2026/kegiatan-1793246687-6ae2c5df2a032.jpeg', 'kegiatan-1793246687-6ae2c5df2a032.jpeg', '250 KB', 'image/jpeg', '2026-11-22 11:47:59', '2026-11-22 11:47:59', 'kegiatan', NULL);
INSERT INTO `media_libraries` (`id`, `file_path`, `file_name`, `file_size`, `file_type`, `created_at`, `updated_at`, `category`, `original_name`) VALUES (76, 'storage/unggulan/2026/unggulan-1795350124-dacIkK.jpeg', 'unggulan-1795350124-dacIkK.jpeg', '188 KB', 'image/jpeg', '2026-11-22 12:22:04', '2026-11-22 12:22:04', 'berita', NULL);
INSERT INTO `media_libraries` (`id`, `file_path`, `file_name`, `file_size`, `file_type`, `created_at`, `updated_at`, `category`, `original_name`) VALUES (77, 'storage/unggulan/2026/unggulan-1795350435-sh7Ik8.jpeg', 'unggulan-1795350435-sh7Ik8.jpeg', '126 KB', 'image/jpeg', '2026-11-22 12:27:15', '2026-11-22 12:27:15', 'berita', NULL);
INSERT INTO `media_libraries` (`id`, `file_path`, `file_name`, `file_size`, `file_type`, `created_at`, `updated_at`, `category`, `original_name`) VALUES (78, 'storage/ppid-berkas/2026/ppid-berkas-1795350673-loJYCT.pdf', 'RKT Babes (1)', '199748', 'application/pdf', '2026-11-22 12:31:13', '2026-11-22 12:31:13', 'ppid', NULL);
INSERT INTO `media_libraries` (`id`, `file_path`, `file_name`, `file_size`, `file_type`, `created_at`, `updated_at`, `category`, `original_name`) VALUES (79, 'storage/ppid-berkas/2026/ppid-berkas-1795350673-grXPJi.pdf', 'RKT Babes', '199748', 'application/pdf', '2026-11-22 12:31:13', '2026-11-22 12:31:13', 'ppid', NULL);
INSERT INTO `media_libraries` (`id`, `file_path`, `file_name`, `file_size`, `file_type`, `created_at`, `updated_at`, `category`, `original_name`) VALUES (80, 'storage/ppid-berkas/2026/ppid-berkas-1795350673-5lb2FJ.pdf', 'RKT Pusat Laboratorium Narkotika Tahun 2021', '1755534', 'application/pdf', '2026-11-22 12:31:13', '2026-11-22 12:31:13', 'ppid', NULL);
INSERT INTO `media_libraries` (`id`, `file_path`, `file_name`, `file_size`, `file_type`, `created_at`, `updated_at`, `category`, `original_name`) VALUES (81, 'storage/ppid-berkas/2026/ppid-berkas-1795350673-xH6fjR.pdf', 'Rencana Kinerja Tahunan PPSDM BNN Tahun 2021', '79136', 'application/pdf', '2026-11-22 12:31:13', '2026-11-22 12:31:13', 'ppid', NULL);
INSERT INTO `media_libraries` (`id`, `file_path`, `file_name`, `file_size`, `file_type`, `created_at`, `updated_at`, `category`, `original_name`) VALUES (82, 'storage/ppid-berkas/2026/ppid-berkas-1795350674-CL36Xj.pdf', 'Rencana Kinerja Tahunan Deputi Bidang Hukum dan Kerja Sama Tahun 2021', '1542967', 'application/pdf', '2026-11-22 12:31:14', '2026-11-22 12:31:14', 'ppid', NULL);
INSERT INTO `media_libraries` (`id`, `file_path`, `file_name`, `file_size`, `file_type`, `created_at`, `updated_at`, `category`, `original_name`) VALUES (83, 'storage/ppid-berkas/2026/ppid-berkas-1795350674-hJYQg6.pdf', 'Rencana Kinerja Tahunan Deputi Bidang Rehabilitasi Tahun 2021', '147845', 'application/pdf', '2026-11-22 12:31:14', '2026-11-22 12:31:14', 'ppid', NULL);
INSERT INTO `media_libraries` (`id`, `file_path`, `file_name`, `file_size`, `file_type`, `created_at`, `updated_at`, `category`, `original_name`) VALUES (84, 'storage/ppid-berkas/2026/ppid-berkas-1795350674-lanCAI.pdf', 'Rencana Kinerja Tahunan dan Rencana Kerja Deputi Bidang Pemberdayaan Masyarakat BNN Tahun 2021', '2834345', 'application/pdf', '2026-11-22 12:31:14', '2026-11-22 12:31:14', 'ppid', NULL);
INSERT INTO `media_libraries` (`id`, `file_path`, `file_name`, `file_size`, `file_type`, `created_at`, `updated_at`, `category`, `original_name`) VALUES (85, 'storage/ppid-berkas/2026/ppid-berkas-1795350674-zzJ5Rg.pdf', 'RKT CEGAH 2021', '273543', 'application/pdf', '2026-11-22 12:31:14', '2026-11-22 12:31:14', 'ppid', NULL);
INSERT INTO `media_libraries` (`id`, `file_path`, `file_name`, `file_size`, `file_type`, `created_at`, `updated_at`, `category`, `original_name`) VALUES (86, 'storage/ppid-berkas/2026/ppid-berkas-1795350878-ed7sSI.pdf', 'Rencana Kinerja Tahunan Inspektorat Utama BNN Tahun 2021', '67056', 'application/pdf', '2026-11-22 12:34:38', '2026-11-22 12:34:38', 'ppid', NULL);
INSERT INTO `media_libraries` (`id`, `file_path`, `file_name`, `file_size`, `file_type`, `created_at`, `updated_at`, `category`, `original_name`) VALUES (87, 'storage/ppid-berkas/2026/ppid-berkas-1795350879-kk49Qt.pdf', 'Rencana Kinerja Tahunan Sekretariat Utama BNN 2021 1 (1)', '236897', 'application/pdf', '2026-11-22 12:34:39', '2026-11-22 12:34:39', 'ppid', NULL);
INSERT INTO `media_libraries` (`id`, `file_path`, `file_name`, `file_size`, `file_type`, `created_at`, `updated_at`, `category`, `original_name`) VALUES (88, 'storage/ppid-berkas/2026/ppid-berkas-1795362107-Gn3atj.pdf', 'Rencana Strategis Deputi Bidang Hukum dan Kerja Sama BNN 2020 2024', '3705252', 'application/pdf', '2026-11-22 15:41:47', '2026-11-22 15:41:47', 'ppid', NULL);
INSERT INTO `media_libraries` (`id`, `file_path`, `file_name`, `file_size`, `file_type`, `created_at`, `updated_at`, `category`, `original_name`) VALUES (89, 'storage/ppid-berkas/2026/ppid-berkas-1795362107-6rHXr0.pdf', 'Rencana Strategis Pusat Pengembangan Sumber Daya Manusia BNN Tahun 2020 2024 (1)', '631596', 'application/pdf', '2026-11-22 15:41:47', '2026-11-22 15:41:47', 'ppid', NULL);
INSERT INTO `media_libraries` (`id`, `file_path`, `file_name`, `file_size`, `file_type`, `created_at`, `updated_at`, `category`, `original_name`) VALUES (90, 'storage/ppid-berkas/2026/ppid-berkas-1795362107-l7tYZE.pdf', 'Renstra Puslitdatin BNN 2020 2024', '246326', 'application/pdf', '2026-11-22 15:41:47', '2026-11-22 15:41:47', 'ppid', NULL);
INSERT INTO `media_libraries` (`id`, `file_path`, `file_name`, `file_size`, `file_type`, `created_at`, `updated_at`, `category`, `original_name`) VALUES (91, 'storage/ppid-berkas/2026/ppid-berkas-1795362107-vgPoyD.pdf', 'Renstra BNN Puslab 2020 2024', '1799344', 'application/pdf', '2026-11-22 15:41:47', '2026-11-22 15:41:47', 'ppid', NULL);
INSERT INTO `media_libraries` (`id`, `file_path`, `file_name`, `file_size`, `file_type`, `created_at`, `updated_at`, `category`, `original_name`) VALUES (92, 'storage/ppid-berkas/2026/ppid-berkas-1795362107-SvyqTc.pdf', 'Renstra Babes', '3693411', 'application/pdf', '2026-11-22 15:41:47', '2026-11-22 15:41:47', 'ppid', NULL);
INSERT INTO `media_libraries` (`id`, `file_path`, `file_name`, `file_size`, `file_type`, `created_at`, `updated_at`, `category`, `original_name`) VALUES (93, 'storage/ppid-berkas/2026/ppid-berkas-1795362107-Kp7704.pdf', 'Renstra BNN 2020 2024 tertuang dalam PERKA BNN NO 6 TAHUN 2020', '3693411', 'application/pdf', '2026-11-22 15:41:47', '2026-11-22 15:41:47', 'ppid', NULL);
INSERT INTO `media_libraries` (`id`, `file_path`, `file_name`, `file_size`, `file_type`, `created_at`, `updated_at`, `category`, `original_name`) VALUES (94, 'storage/ppid-berkas/2026/ppid-berkas-1795362107-h6hzZ2.pdf', 'Rencana Strategis Sekretariat Utama BNN 2020 2024 1', '463975', 'application/pdf', '2026-11-22 15:41:47', '2026-11-22 15:41:47', 'ppid', NULL);
INSERT INTO `media_libraries` (`id`, `file_path`, `file_name`, `file_size`, `file_type`, `created_at`, `updated_at`, `category`, `original_name`) VALUES (95, 'storage/ppid-berkas/2026/ppid-berkas-1795362107-AkRUQF.pdf', 'Rencana Strategis Inspektorat Utama 2020 2024', '4401516', 'application/pdf', '2026-11-22 15:41:47', '2026-11-22 15:41:47', 'ppid', NULL);
INSERT INTO `media_libraries` (`id`, `file_path`, `file_name`, `file_size`, `file_type`, `created_at`, `updated_at`, `category`, `original_name`) VALUES (96, 'storage/ppid-berkas/2026/ppid-berkas-1795362107-4FxoCA.pdf', 'RENSTRA Cegah 2020 2024', '600729', 'application/pdf', '2026-11-22 15:41:47', '2026-11-22 15:41:47', 'ppid', NULL);
INSERT INTO `media_libraries` (`id`, `file_path`, `file_name`, `file_size`, `file_type`, `created_at`, `updated_at`, `category`, `original_name`) VALUES (97, 'storage/ppid-berkas/2026/ppid-berkas-1795362107-Va9jhi.pdf', 'Rencana Strategis Pusat Pengembangan Sumber Daya Manusia BNN Tahun 2020 2024', '631596', 'application/pdf', '2026-11-22 15:41:47', '2026-11-22 15:41:47', 'ppid', NULL);
INSERT INTO `media_libraries` (`id`, `file_path`, `file_name`, `file_size`, `file_type`, `created_at`, `updated_at`, `category`, `original_name`) VALUES (98, 'images/Wuryantono.jpeg', 'Wuryantono.jpeg', '13131', 'image/jpeg', '2026-11-23 11:44:43', '2026-11-27 02:24:48', 'organisasi-struktur-kepala', NULL);
INSERT INTO `media_libraries` (`id`, `file_path`, `file_name`, `file_size`, `file_type`, `created_at`, `updated_at`, `category`, `original_name`) VALUES (99, 'images/team-member-default.jpg', 'team-member-default.jpg', '50000', 'image/jpeg', '2026-11-23 11:44:43', '2026-11-23 11:44:43', 'organisasi-satker', NULL);
INSERT INTO `media_libraries` (`id`, `file_path`, `file_name`, `file_size`, `file_type`, `created_at`, `updated_at`, `category`, `original_name`) VALUES (100, 'images/organisasi/satuan-kerja/Struktur-Seksi-SUBBAG-UMUM.png', 'Struktur-Seksi-SUBBAG-UMUM.png', '65364', 'image/png', '2026-11-23 11:44:43', '2026-11-27 02:52:45', 'organisasi-satker-satker-kasubbag-umum-diagram', NULL);
INSERT INTO `media_libraries` (`id`, `file_path`, `file_name`, `file_size`, `file_type`, `created_at`, `updated_at`, `category`, `original_name`) VALUES (101, 'images/organisasi/satuan-kerja/Struktur Seksi PEMBERANTASAN.png', 'Struktur Seksi PEMBERANTASAN.png', '49362', 'image/png', '2026-11-23 11:44:43', '2026-11-27 02:52:45', 'organisasi-satker-satker-pemberantasan-diagram', NULL);
INSERT INTO `media_libraries` (`id`, `file_path`, `file_name`, `file_size`, `file_type`, `created_at`, `updated_at`, `category`, `original_name`) VALUES (102, 'images/organisasi/satuan-kerja/Struktur-Seksi-P2M.png', 'Struktur-Seksi-P2M.png', '70065', 'image/png', '2026-11-23 11:44:43', '2026-11-27 02:52:45', 'organisasi-satker-satker-p2m-diagram', NULL);
INSERT INTO `media_libraries` (`id`, `file_path`, `file_name`, `file_size`, `file_type`, `created_at`, `updated_at`, `category`, `original_name`) VALUES (103, 'images/organisasi/satuan-kerja/Struktur Seksi REHABILITASI.png', 'Struktur Seksi REHABILITASI.png', '83350', 'image/png', '2026-11-23 11:44:43', '2026-11-27 02:52:45', 'organisasi-satker-satker-rehabilitasi-diagram', NULL);
INSERT INTO `media_libraries` (`id`, `file_path`, `file_name`, `file_size`, `file_type`, `created_at`, `updated_at`, `category`, `original_name`) VALUES (104, 'images/Wuryantono.jpeg', 'Wuryantono.jpeg', '13131', 'image/jpeg', '2026-11-23 11:44:43', '2026-11-23 11:44:43', 'organisasi-kepala', NULL);
INSERT INTO `media_libraries` (`id`, `file_path`, `file_name`, `file_size`, `file_type`, `created_at`, `updated_at`, `category`, `original_name`) VALUES (105, 'storage/unggulan/2026/organisasi/struktur-1795661436-888vI8.jpeg', 'WhatsApp Image 2026-11-06 at 09.00.09 (1).jpeg', '61849', 'image/jpeg', '2026-11-26 02:50:36', '2026-11-27 02:52:45', 'organisasi-struktur-kepala', NULL);
INSERT INTO `media_libraries` (`id`, `file_path`, `file_name`, `file_size`, `file_type`, `created_at`, `updated_at`, `category`, `original_name`) VALUES (114, 'storage/organisasi-struktur-kepala/2026/organisasi-struktur-kepala-1795751564-Z7Gp84.png', 'unnamed (3).png', '521879', 'image/png', '2026-11-27 03:52:44', '2026-11-27 03:52:44', 'organisasi-struktur-kepala', NULL);
INSERT INTO `media_libraries` (`id`, `file_path`, `file_name`, `file_size`, `file_type`, `created_at`, `updated_at`, `category`, `original_name`) VALUES (115, 'storage/organisasi-struktur-kasubbag-umum/2026/organisasi-struktur-kasubbag-umum-1795756345-hcUW3I.jpg', 'Risna (1).jpg', '44473', 'image/jpeg', '2026-11-27 05:12:25', '2026-11-27 05:12:25', 'organisasi-struktur-kasubbag-umum', NULL);
INSERT INTO `media_libraries` (`id`, `file_path`, `file_name`, `file_size`, `file_type`, `created_at`, `updated_at`, `category`, `original_name`) VALUES (116, 'storage/organisasi-kepala/2026/organisasi-kepala-1795759226-kmNiqa.jpg', 'whatsapp-image-2019-08-29-at-08.21.04.jpg', '117324', 'image/jpeg', '2026-11-27 06:00:26', '2026-11-27 06:00:26', 'organisasi-kepala', NULL);
INSERT INTO `media_libraries` (`id`, `file_path`, `file_name`, `file_size`, `file_type`, `created_at`, `updated_at`, `category`, `original_name`) VALUES (117, 'storage/organisasi-kepala/2026/organisasi-kepala-1795760065-6eLoci.jpg', 'whatsapp-image-2019-08-29-at-08.20.27.jpg', '40778', 'image/jpeg', '2026-11-27 06:14:25', '2026-11-27 06:14:25', 'organisasi-kepala', NULL);
INSERT INTO `media_libraries` (`id`, `file_path`, `file_name`, `file_size`, `file_type`, `created_at`, `updated_at`, `category`, `original_name`) VALUES (119, 'storage/organisasi-kepala/2026/organisasi-kepala-1795760099-Pj1XhF.jpg', 'whatsapp-image-2019-08-29-at-08.20.28.jpg', '32214', 'image/jpeg', '2026-11-27 06:14:59', '2026-11-27 06:14:59', 'organisasi-kepala', NULL);
INSERT INTO `media_libraries` (`id`, `file_path`, `file_name`, `file_size`, `file_type`, `created_at`, `updated_at`, `category`, `original_name`) VALUES (120, 'storage/organisasi-kepala/2026/organisasi-kepala-1795760369-wOQv1z.jpg', 'asli.jpg', '55701', 'image/jpeg', '2026-11-27 06:19:29', '2026-11-27 06:19:29', 'organisasi-kepala', NULL);
INSERT INTO `media_libraries` (`id`, `file_path`, `file_name`, `file_size`, `file_type`, `created_at`, `updated_at`, `category`, `original_name`) VALUES (121, 'storage/organisasi-kepala/2026/organisasi-kepala-1795760542-pr4NTL.jpg', '20210420133511-img-0930-rotated.jpg', '52345', 'image/jpeg', '2026-11-27 06:22:22', '2026-11-27 06:22:22', 'organisasi-kepala', NULL);
INSERT INTO `media_libraries` (`id`, `file_path`, `file_name`, `file_size`, `file_type`, `created_at`, `updated_at`, `category`, `original_name`) VALUES (122, 'storage/organisasi-kepala/2026/organisasi-kepala-1795760888-aeKaQp.webp', 'WhatsApp-Image-2023-11-20-at-15.20.04.webp', '51792', 'image/webp', '2026-11-27 06:28:08', '2026-11-27 06:28:08', 'organisasi-kepala', NULL);
INSERT INTO `media_libraries` (`id`, `file_path`, `file_name`, `file_size`, `file_type`, `created_at`, `updated_at`, `category`, `original_name`) VALUES (123, 'storage/birokrasi-unggulan/2026/birokrasi-unggulan-1795933696-AGZA2x.jpg', '4d31671e9f9627365d0fd5fc0212e7f9', '21463', 'image/jpeg', '2026-11-29 06:28:20', '2026-11-29 06:28:20', 'birokrasi', NULL);
INSERT INTO `media_libraries` (`id`, `file_path`, `file_name`, `file_size`, `file_type`, `created_at`, `updated_at`, `category`, `original_name`) VALUES (124, 'storage/birokrasi-poster/2026/birokrasi-poster-1795933741-nfAEPl.png', 'Cover Depan Page 8', '1085172', 'image/png', '2026-11-29 06:29:04', '2026-11-29 06:29:04', 'birokrasi', NULL);
INSERT INTO `media_libraries` (`id`, `file_path`, `file_name`, `file_size`, `file_type`, `created_at`, `updated_at`, `category`, `original_name`) VALUES (125, 'storage/birokrasi-poster/2026/birokrasi-poster-1795943392-RcmsoX.png', 'Cover Belakang Page 8 (1)', '15967334', 'image/png', '2026-11-29 09:09:53', '2026-11-29 09:09:53', 'birokrasi', NULL);
INSERT INTO `media_libraries` (`id`, `file_path`, `file_name`, `file_size`, `file_type`, `created_at`, `updated_at`, `category`, `original_name`) VALUES (126, 'storage/ppid-berkas/2026/ppid-berkas-1795961848-FQlW6p.pdf', 'Model Pendidikan Anti Narkoba Untuk Kalangan Remaja REAN ID compressed 1', '12255168', 'application/pdf', '2026-11-29 14:17:30', '2026-11-29 14:17:30', 'ppid', NULL);
INSERT INTO `media_libraries` (`id`, `file_path`, `file_name`, `file_size`, `file_type`, `created_at`, `updated_at`, `category`, `original_name`) VALUES (127, 'storage/ppid-berkas/2026/ppid-berkas-1795961851-GMOxXG.pdf', 'Panduan Indeks Ketahanan Diri Remaja', '8339247', 'application/pdf', '2026-11-29 14:17:31', '2026-11-29 14:17:31', 'ppid', NULL);
INSERT INTO `media_libraries` (`id`, `file_path`, `file_name`, `file_size`, `file_type`, `created_at`, `updated_at`, `category`, `original_name`) VALUES (128, 'storage/ppid-berkas/2026/ppid-berkas-1795961852-zaZJI7.pdf', 'Pedoman Relawan Anti Narkoba', '1071174', 'application/pdf', '2026-11-29 14:17:32', '2026-11-29 14:17:32', 'ppid', NULL);
INSERT INTO `media_libraries` (`id`, `file_path`, `file_name`, `file_size`, `file_type`, `created_at`, `updated_at`, `category`, `original_name`) VALUES (129, 'storage/ppid-berkas/2026/ppid-berkas-1795961852-D0FlkB.pdf', 'Awas Narkoba Masuk Desa 2018', '12117861', 'application/pdf', '2026-11-29 14:17:34', '2026-11-29 14:17:34', 'ppid', NULL);
INSERT INTO `media_libraries` (`id`, `file_path`, `file_name`, `file_size`, `file_type`, `created_at`, `updated_at`, `category`, `original_name`) VALUES (130, 'storage/ppid-berkas/2026/ppid-berkas-1795961856-CfHPy9.pdf', 'User Manual Siparel Android', '1734810', 'application/pdf', '2026-11-29 14:17:37', '2026-11-29 14:17:37', 'ppid', NULL);
INSERT INTO `media_libraries` (`id`, `file_path`, `file_name`, `file_size`, `file_type`, `created_at`, `updated_at`, `category`, `original_name`) VALUES (132, 'storage/organisasi-satker-satker-p2m-pejabat/2026/organisasi-satker-satker-p2m-pejabat-1796088654-xdfvvk.jpeg', 'WhatsApp Image 2026-11-06 at 09.00.09 (1).jpeg', '61849', 'image/jpeg', '2026-12-01 01:30:55', '2026-12-01 01:30:55', 'organisasi-satker-satker-p2m-pejabat', NULL);

-- --------------------------------------------------------
-- Table structure for table `migrations`
-- --------------------------------------------------------

DROP TABLE IF EXISTS `migrations`;
CREATE TABLE `migrations` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `migration` varchar(255) NOT NULL,
  `batch` bigint(20) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table `migrations`

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (1, '0001_01_01_000000_create_users_table', 1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (2, '0001_01_01_000001_create_cache_table', 1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (3, '0001_01_01_000002_create_jobs_table', 1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (4, '2026_10_02_060447_create_bnn_content_tables', 1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (5, '2026_10_02_060815_add_two_factor_columns_to_users_table', 2);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (6, '2026_10_02_060816_create_passkeys_table', 2);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (7, '2026_10_07_054325_update_database_for_bnn_features', 3);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (8, '2026_10_11_162058_create_bnn_leaders_table', 4);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (11, '2026_10_11_173511_create_ppid_and_lhkpn_tables', 5);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (12, '2026_10_14_011326_create_reports_table', 6);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (13, '2026_10_14_023126_add_p4gn_fields_to_reports_table', 7);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (14, '2026_10_15_021417_drop_navbar_menus_and_phone_verifications_tables', 8);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (15, '2026_10_15_024413_drop_reports_and_user_reports_tables', 9);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (16, '2026_10_23_060000_create_contact_messages_table', 10);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (17, '2026_10_29_035547_create_homepage_kegiatans_table', 11);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (18, '2026_10_30_120000_create_homepage_sliders_table', 12);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (19, '2026_10_30_120001_create_media_libraries_table', 12);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (20, '2026_11_02_161733_add_category_to_media_libraries_table', 13);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (21, '2026_11_04_000000_add_permission_status_to_comments_table', 14);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (22, '2026_11_04_100000_create_article_histories_table', 15);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (24, '2026_11_07_120000_rapikan_struktur_media', 16);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (26, '2026_11_07_160000_ganti_folder_contoh_menjadi_bawaan', 17);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (28, '2026_11_07_183000_alt_text_galeri_menjadi_slug_judul', 18);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (29, '2026_11_08_000000_add_jenis_postingan_to_articles_table', 19);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (30, '2026_11_08_000001_normalize_jenis_publikasi_to_berita', 20);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (31, '2026_11_10_000000_tambah_kategori_unggulan', 21);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (32, '2026_11_10_000001_tambah_kategori_berita_satker', 22);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (33, '2026_11_12_000000_create_article_notes_table', 23);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (34, '2026_11_12_000001_add_mark_target_to_article_notes_table', 24);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (35, '2026_11_12_000002_add_mark_image_to_article_notes_table', 25);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (36, '2026_11_12_000003_add_resolved_to_article_notes_table', 26);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (37, '2026_11_13_000000_add_mark_source_to_article_notes_table', 27);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (38, '2026_11_15_022258_add_content_tags_periode_to_statistic_reports_table', 28);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (39, '2026_11_15_000000_add_jenis_to_statistic_reports_table', 29);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (40, '2026_11_15_100000_create_report_notes_table', 30);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (41, '2026_11_16_000000_tambah_kategori_lhkpn_dan_hapus_periode', 31);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (42, '2026_11_16_104500_pisah_rak_media_lhkpn', 32);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (43, '2026_11_16_150000_isikan_rak_berkas_ppid', 33);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (44, '2026_11_16_151000_create_ppid_reports_table', 33);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (45, '2026_11_18_000000_create_ppid_notes_table', 34);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (46, '2026_11_18_120000_create_report_birokrasi_tables', 35);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (47, '2026_11_19_120000_create_birokrasi_categories_table', 36);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (48, '2026_11_19_120100_add_navbar_ke_categories', 36);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (49, '2026_11_20_120000_create_navbar_items_table', 37);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (50, '2026_11_20_120100_isi_navbar_items', 38);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (51, '2026_11_20_120200_lepas_navbar_dari_kategori', 38);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (52, '2026_11_22_000000_pindahkan_media_kegiatan_ke_kategori_kegiatan', 39);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (53, '2026_11_23_000000_create_organization_members_table', 40);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (54, '2026_11_24_100000_create_homepage_news_sections_table', 41);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (55, '2026_11_26_083000_kosongkan_foto_struktur_dan_kepala_bnnk', 42);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (56, '2026_11_27_150000_alter_tanggal_lahir_to_date_in_bnn_leaders_table', 43);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (57, '2026_11_29_133044_add_original_name_to_media_libraries_table', 44);

-- --------------------------------------------------------
-- Table structure for table `navbar_items`
-- --------------------------------------------------------

DROP TABLE IF EXISTS `navbar_items`;
CREATE TABLE `navbar_items` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `menu` varchar(255) DEFAULT NULL,
  `parent_id` bigint(20) DEFAULT NULL,
  `source` varchar(255) NOT NULL,
  `source_id` bigint(20) DEFAULT NULL,
  `label` varchar(255) DEFAULT NULL,
  `url` varchar(255) DEFAULT NULL,
  `is_group` bigint(20) NOT NULL DEFAULT 0,
  `urutan` bigint(20) NOT NULL DEFAULT 0,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table `navbar_items`

INSERT INTO `navbar_items` (`id`, `menu`, `parent_id`, `source`, `source_id`, `label`, `url`, `is_group`, `urutan`, `created_at`, `updated_at`) VALUES (29, 'berita', 40, 'kategori', 1, NULL, NULL, 0, 7, '2026-11-20 00:22:17', '2026-11-20 00:22:17');
INSERT INTO `navbar_items` (`id`, `menu`, `parent_id`, `source`, `source_id`, `label`, `url`, `is_group`, `urutan`, `created_at`, `updated_at`) VALUES (30, 'berita', 40, 'kategori', 2, NULL, NULL, 0, 1, '2026-11-20 00:22:17', '2026-11-20 00:22:17');
INSERT INTO `navbar_items` (`id`, `menu`, `parent_id`, `source`, `source_id`, `label`, `url`, `is_group`, `urutan`, `created_at`, `updated_at`) VALUES (31, 'berita', 40, 'kategori', 3, NULL, NULL, 0, 6, '2026-11-20 00:22:17', '2026-11-20 00:22:17');
INSERT INTO `navbar_items` (`id`, `menu`, `parent_id`, `source`, `source_id`, `label`, `url`, `is_group`, `urutan`, `created_at`, `updated_at`) VALUES (32, 'berita', 40, 'kategori', 4, NULL, NULL, 0, 3, '2026-11-20 00:22:17', '2026-11-20 00:22:17');
INSERT INTO `navbar_items` (`id`, `menu`, `parent_id`, `source`, `source_id`, `label`, `url`, `is_group`, `urutan`, `created_at`, `updated_at`) VALUES (33, 'berita', 40, 'kategori', 5, NULL, NULL, 0, 2, '2026-11-20 00:22:17', '2026-11-20 00:22:17');
INSERT INTO `navbar_items` (`id`, `menu`, `parent_id`, `source`, `source_id`, `label`, `url`, `is_group`, `urutan`, `created_at`, `updated_at`) VALUES (34, 'berita', 40, 'kategori', 6, NULL, NULL, 0, 4, '2026-11-20 00:22:17', '2026-11-20 00:22:17');
INSERT INTO `navbar_items` (`id`, `menu`, `parent_id`, `source`, `source_id`, `label`, `url`, `is_group`, `urutan`, `created_at`, `updated_at`) VALUES (35, 'berita', NULL, 'kategori', 7, NULL, NULL, 0, 5, '2026-11-20 00:22:17', '2026-11-20 00:22:17');
INSERT INTO `navbar_items` (`id`, `menu`, `parent_id`, `source`, `source_id`, `label`, `url`, `is_group`, `urutan`, `created_at`, `updated_at`) VALUES (36, 'berita', NULL, 'kategori', 8, NULL, NULL, 0, 6, '2026-11-20 00:22:17', '2026-11-20 00:22:17');
INSERT INTO `navbar_items` (`id`, `menu`, `parent_id`, `source`, `source_id`, `label`, `url`, `is_group`, `urutan`, `created_at`, `updated_at`) VALUES (37, 'publikasi', NULL, 'kategori', 9, NULL, NULL, 0, 8, '2026-11-20 00:22:17', '2026-11-20 00:22:17');
INSERT INTO `navbar_items` (`id`, `menu`, `parent_id`, `source`, `source_id`, `label`, `url`, `is_group`, `urutan`, `created_at`, `updated_at`) VALUES (38, 'publikasi', NULL, 'kategori', 10, NULL, NULL, 0, 9, '2026-11-20 00:22:17', '2026-11-20 00:22:17');
INSERT INTO `navbar_items` (`id`, `menu`, `parent_id`, `source`, `source_id`, `label`, `url`, `is_group`, `urutan`, `created_at`, `updated_at`) VALUES (39, 'berita', 40, 'kategori', 11, NULL, NULL, 0, 5, '2026-11-20 00:22:17', '2026-11-20 00:22:17');
INSERT INTO `navbar_items` (`id`, `menu`, `parent_id`, `source`, `source_id`, `label`, `url`, `is_group`, `urutan`, `created_at`, `updated_at`) VALUES (40, 'berita', NULL, 'kategori', 12, NULL, NULL, 1, 7, '2026-11-20 00:22:17', '2026-11-20 00:22:17');
INSERT INTO `navbar_items` (`id`, `menu`, `parent_id`, `source`, `source_id`, `label`, `url`, `is_group`, `urutan`, `created_at`, `updated_at`) VALUES (41, 'informasi', 53, 'birokrasi', 1, NULL, NULL, 0, 1, '2026-11-20 00:22:17', '2026-11-20 00:22:17');
INSERT INTO `navbar_items` (`id`, `menu`, `parent_id`, `source`, `source_id`, `label`, `url`, `is_group`, `urutan`, `created_at`, `updated_at`) VALUES (42, 'informasi', 53, 'birokrasi', 2, NULL, NULL, 0, 2, '2026-11-20 00:22:17', '2026-11-20 00:22:17');
INSERT INTO `navbar_items` (`id`, `menu`, `parent_id`, `source`, `source_id`, `label`, `url`, `is_group`, `urutan`, `created_at`, `updated_at`) VALUES (43, 'informasi', 53, 'birokrasi', 3, NULL, NULL, 0, 3, '2026-11-20 00:22:17', '2026-11-20 00:22:17');
INSERT INTO `navbar_items` (`id`, `menu`, `parent_id`, `source`, `source_id`, `label`, `url`, `is_group`, `urutan`, `created_at`, `updated_at`) VALUES (44, 'informasi', 53, 'birokrasi', 4, NULL, NULL, 0, 4, '2026-11-20 00:22:17', '2026-11-20 00:22:17');
INSERT INTO `navbar_items` (`id`, `menu`, `parent_id`, `source`, `source_id`, `label`, `url`, `is_group`, `urutan`, `created_at`, `updated_at`) VALUES (45, 'informasi', 53, 'birokrasi', 5, NULL, NULL, 0, 5, '2026-11-20 00:22:17', '2026-11-20 00:22:17');
INSERT INTO `navbar_items` (`id`, `menu`, `parent_id`, `source`, `source_id`, `label`, `url`, `is_group`, `urutan`, `created_at`, `updated_at`) VALUES (46, 'informasi', 53, 'birokrasi', 6, NULL, NULL, 0, 6, '2026-11-20 00:22:17', '2026-11-20 00:22:17');
INSERT INTO `navbar_items` (`id`, `menu`, `parent_id`, `source`, `source_id`, `label`, `url`, `is_group`, `urutan`, `created_at`, `updated_at`) VALUES (47, 'informasi', 53, 'birokrasi', 7, NULL, NULL, 0, 7, '2026-11-20 00:22:17', '2026-11-20 00:22:17');
INSERT INTO `navbar_items` (`id`, `menu`, `parent_id`, `source`, `source_id`, `label`, `url`, `is_group`, `urutan`, `created_at`, `updated_at`) VALUES (48, 'organisasi', NULL, 'link', NULL, 'Informasi Profil', 'informasi-profil', 0, 1, '2026-11-20 00:22:17', '2026-11-20 00:22:17');
INSERT INTO `navbar_items` (`id`, `menu`, `parent_id`, `source`, `source_id`, `label`, `url`, `is_group`, `urutan`, `created_at`, `updated_at`) VALUES (49, 'organisasi', NULL, 'link', NULL, 'Struktur Organisasi', 'struktur', 0, 3, '2026-11-20 00:22:17', '2026-11-20 00:22:17');
INSERT INTO `navbar_items` (`id`, `menu`, `parent_id`, `source`, `source_id`, `label`, `url`, `is_group`, `urutan`, `created_at`, `updated_at`) VALUES (50, 'organisasi', NULL, 'link', NULL, 'Kepala BNNK dari Masa Ke Masa', 'kepala-bnn-k-dari-masa-ke-masa', 0, 4, '2026-11-20 00:22:17', '2026-11-20 00:22:17');
INSERT INTO `navbar_items` (`id`, `menu`, `parent_id`, `source`, `source_id`, `label`, `url`, `is_group`, `urutan`, `created_at`, `updated_at`) VALUES (51, 'organisasi', NULL, 'link', NULL, 'Satuan Kerja', NULL, 1, 2, '2026-11-20 00:22:17', '2026-11-20 00:22:17');
INSERT INTO `navbar_items` (`id`, `menu`, `parent_id`, `source`, `source_id`, `label`, `url`, `is_group`, `urutan`, `created_at`, `updated_at`) VALUES (52, 'informasi', NULL, 'link', NULL, 'Informasi Publik (PPID)', 'ppid', 0, 13, '2026-11-20 00:22:17', '2026-11-20 00:22:17');
INSERT INTO `navbar_items` (`id`, `menu`, `parent_id`, `source`, `source_id`, `label`, `url`, `is_group`, `urutan`, `created_at`, `updated_at`) VALUES (53, 'informasi', NULL, 'link', NULL, 'Reformasi Birokrasi', 'reformasi-birokrasi', 1, 14, '2026-11-20 00:22:17', '2026-11-20 00:22:17');
INSERT INTO `navbar_items` (`id`, `menu`, `parent_id`, `source`, `source_id`, `label`, `url`, `is_group`, `urutan`, `created_at`, `updated_at`) VALUES (54, 'layanan', NULL, 'link', NULL, 'BNN One Stop Service (BOSS)', 'https://boss.bnn.go.id/', 0, 10, '2026-11-20 00:22:17', '2026-11-20 00:22:17');
INSERT INTO `navbar_items` (`id`, `menu`, `parent_id`, `source`, `source_id`, `label`, `url`, `is_group`, `urutan`, `created_at`, `updated_at`) VALUES (55, 'layanan', NULL, 'link', NULL, 'Toko Stop Narkoba', 'https://www.lapor.go.id/', 0, 11, '2026-11-20 00:22:17', '2026-11-20 00:22:17');
INSERT INTO `navbar_items` (`id`, `menu`, `parent_id`, `source`, `source_id`, `label`, `url`, `is_group`, `urutan`, `created_at`, `updated_at`) VALUES (56, 'layanan', NULL, 'link', NULL, 'Perpustakaan Digital', 'https://perpustakaan.bnn.go.id/id', 0, 12, '2026-11-20 00:22:17', '2026-11-20 00:22:17');
INSERT INTO `navbar_items` (`id`, `menu`, `parent_id`, `source`, `source_id`, `label`, `url`, `is_group`, `urutan`, `created_at`, `updated_at`) VALUES (57, 'organisasi', 51, 'link', NULL, 'Kepala Sub Bagian Umum', 'satuan-kerja/kasubbag-umum', 0, 1, '2026-11-20 00:22:17', '2026-11-20 00:22:17');
INSERT INTO `navbar_items` (`id`, `menu`, `parent_id`, `source`, `source_id`, `label`, `url`, `is_group`, `urutan`, `created_at`, `updated_at`) VALUES (58, 'organisasi', 51, 'link', NULL, 'Katim Bidang Pencegahan dan Pemberdayaan Masyarakat', 'satuan-kerja/katim-bidang-pencegahan-dan-pemberdayaan-masyarakat', 0, 2, '2026-11-20 00:22:17', '2026-11-20 00:22:17');
INSERT INTO `navbar_items` (`id`, `menu`, `parent_id`, `source`, `source_id`, `label`, `url`, `is_group`, `urutan`, `created_at`, `updated_at`) VALUES (59, 'organisasi', 51, 'link', NULL, 'Katim Bidang Rehabilitasi', 'satuan-kerja/katim-bidang-rehabilitasi', 0, 3, '2026-11-20 00:22:17', '2026-11-20 00:22:17');
INSERT INTO `navbar_items` (`id`, `menu`, `parent_id`, `source`, `source_id`, `label`, `url`, `is_group`, `urutan`, `created_at`, `updated_at`) VALUES (60, 'organisasi', 51, 'link', NULL, 'Katim Bidang Pemberantasan', 'satuan-kerja/katim-bidang-pemberantasan', 0, 4, '2026-11-20 00:22:17', '2026-11-20 00:22:17');
INSERT INTO `navbar_items` (`id`, `menu`, `parent_id`, `source`, `source_id`, `label`, `url`, `is_group`, `urutan`, `created_at`, `updated_at`) VALUES (61, 'organisasi', 51, 'link', NULL, 'BNN Provinsi, Kabupaten/Kota dan Balai Rehabilitasi', 'satuan-kerja/alamat-kantor-bnnp-bnnk', 0, 5, '2026-11-20 00:22:17', '2026-11-20 00:22:17');

-- --------------------------------------------------------
-- Table structure for table `organization_members`
-- --------------------------------------------------------

DROP TABLE IF EXISTS `organization_members`;
CREATE TABLE `organization_members` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `kategori` varchar(255) NOT NULL DEFAULT 'struktur',
  `kode` varchar(255) NOT NULL,
  `label` varchar(255) NOT NULL,
  `nama` varchar(255) DEFAULT NULL,
  `pangkat` varchar(255) DEFAULT NULL,
  `nip_nrp` varchar(255) DEFAULT NULL,
  `jabatan` varchar(255) DEFAULT NULL,
  `foto` varchar(255) DEFAULT NULL,
  `gambar_struktur` varchar(255) DEFAULT NULL,
  `deskripsi` longtext DEFAULT NULL,
  `tugas` longtext DEFAULT NULL,
  `fungsi` longtext DEFAULT NULL,
  `sort_order` bigint(20) NOT NULL DEFAULT 0,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table `organization_members`

INSERT INTO `organization_members` (`id`, `kategori`, `kode`, `label`, `nama`, `pangkat`, `nip_nrp`, `jabatan`, `foto`, `gambar_struktur`, `deskripsi`, `tugas`, `fungsi`, `sort_order`, `created_at`, `updated_at`) VALUES (1, 'struktur', 'kepala', 'Kepala', 'Ade Nuramdani, S. H., S. I. K., M. M.', 'KOMISARIS BESAR POLISI', 'NRP. 78091207', 'KEPALA', 'storage/unggulan/2026/organisasi/struktur-1795661436-888vI8.jpeg', NULL, NULL, NULL, NULL, 1, '2026-11-23 02:01:50', '2026-11-27 06:49:14');
INSERT INTO `organization_members` (`id`, `kategori`, `kode`, `label`, `nama`, `pangkat`, `nip_nrp`, `jabatan`, `foto`, `gambar_struktur`, `deskripsi`, `tugas`, `fungsi`, `sort_order`, `created_at`, `updated_at`) VALUES (2, 'struktur', 'kasubbag-umum', 'Kasubbag Umum', 'AHMAD TIJANI A.MD.KOM', NULL, 'NRP. 77090906', 'KASUBBAG UMUM', 'storage/organisasi-struktur-kasubbag-umum/2026/organisasi-struktur-kasubbag-umum-1795756345-hcUW3I.jpg', NULL, 'Kepala Sub Bagian Umum Badan Narkotika Nasional Kota Banjarmasin Subbagian Umum mempunyai tugas melakukan penyiapan bahan pelaksanaan koordinasi penyusunan rencana program dan anggaran, pengelolaan sarana prasarana dan urusan rumah tangga, pengelolaan data informasi P4GN, layanan hukum dan kerja sama, urusan tata persuratan, kepegawaian, keuangan,kearsipan, dokumentasi, hubungan masyarakat, dan penyusunan evaluasi dan pelaporan dalam wilayah BNNK/Kota.', NULL, NULL, 2, '2026-11-23 02:01:50', '2026-12-01 01:51:11');
INSERT INTO `organization_members` (`id`, `kategori`, `kode`, `label`, `nama`, `pangkat`, `nip_nrp`, `jabatan`, `foto`, `gambar_struktur`, `deskripsi`, `tugas`, `fungsi`, `sort_order`, `created_at`, `updated_at`) VALUES (3, 'struktur', 'katim-pemberantasan', 'Katim Pemberantasan', 'HERU COKRO GATI S.', NULL, 'NRP. 75050790', 'KATIM PEMBERANTASAN', NULL, NULL, NULL, NULL, NULL, 3, '2026-11-23 02:01:50', '2026-11-27 05:09:50');
INSERT INTO `organization_members` (`id`, `kategori`, `kode`, `label`, `nama`, `pangkat`, `nip_nrp`, `jabatan`, `foto`, `gambar_struktur`, `deskripsi`, `tugas`, `fungsi`, `sort_order`, `created_at`, `updated_at`) VALUES (4, 'struktur', 'katim-p2m', 'Katim P2M', 'FARIDA APRIANA, SKM.', NULL, 'NIP. 19780409 200701 2 016', 'KATIM P2M', NULL, NULL, NULL, NULL, NULL, 4, '2026-11-23 02:01:50', '2026-11-27 05:09:51');
INSERT INTO `organization_members` (`id`, `kategori`, `kode`, `label`, `nama`, `pangkat`, `nip_nrp`, `jabatan`, `foto`, `gambar_struktur`, `deskripsi`, `tugas`, `fungsi`, `sort_order`, `created_at`, `updated_at`) VALUES (5, 'struktur', 'katim-rehabilitasi', 'Katim Rehabilitas', 'EKA FITRIANA Y.S.R., S.E.', NULL, 'NIP. 19690620 199203 2 008', 'KATIM REHABILITAS', NULL, NULL, NULL, NULL, NULL, 5, '2026-11-23 02:01:50', '2026-11-23 02:01:50');
INSERT INTO `organization_members` (`id`, `kategori`, `kode`, `label`, `nama`, `pangkat`, `nip_nrp`, `jabatan`, `foto`, `gambar_struktur`, `deskripsi`, `tugas`, `fungsi`, `sort_order`, `created_at`, `updated_at`) VALUES (6, 'satker', 'satker-kasubbag-umum', 'Kasubbag Umum', 'Hj. Susanti, S.Kep., MM', NULL, NULL, 'Kasubbag Umum', 'images/team-member-default.jpg', 'images/organisasi/satuan-kerja/Struktur-Seksi-SUBBAG-UMUM.png', 'Kepala Sub Bagian Umum Badan Narkotika Nasional Kota Banjarmasin Subbagian Umum mempunyai tugas melakukan penyiapan bahan pelaksanaan koordinasi penyusunan rencana program dan anggaran, pengelolaan sarana prasarana dan urusan rumah tangga, pengelolaan data informasi P4GN, layanan hukum dan kerja sama, urusan tata persuratan, kepegawaian, keuangan,kearsipan, dokumentasi, hubungan masyarakat, dan penyusunan evaluasi dan pelaporan dalam wilayah BNNK/Kota.', NULL, NULL, 1, '2026-11-23 02:01:50', '2026-11-23 02:01:50');
INSERT INTO `organization_members` (`id`, `kategori`, `kode`, `label`, `nama`, `pangkat`, `nip_nrp`, `jabatan`, `foto`, `gambar_struktur`, `deskripsi`, `tugas`, `fungsi`, `sort_order`, `created_at`, `updated_at`) VALUES (7, 'satker', 'satker-pemberantasan', 'Katim Pemberantasan', 'Heru Cokro Gati S.', NULL, NULL, 'Katim Pemberantasan', 'images/team-member-default.jpg', 'images/organisasi/satuan-kerja/Struktur Seksi PEMBERANTASAN.png', 'Kepala Tim Bidang Pemberantasan Badan Narkotika Nasional Kota Banjarmasin mempunyai tugas melakukan penyiapan pelaksanaan kebijakan teknis P4GN di bidang pemberantasan, meliputi kegiatan intelijen, penyelidikan, penyidikan, dan pengejaran terhadap jaringan peredaran gelap narkotika, psikotropika, prekursor, dan bahan adiktif lainnya dalam wilayah BNNK/Kota. Seksi Pemberantasan berperan dalam penegakan hukum tindak pidana narkotika melalui operasi interdiksi, pengungkapan kasus, pengawasan distribusi prekursor narkotika, serta pelaksanaan koordinasi dengan instansi penegak hukum terkait guna mewujudkan Indonesia bebas dari penyalahgunaan dan peredaran gelap narkoba.', NULL, NULL, 2, '2026-11-23 02:01:50', '2026-11-23 11:43:29');
INSERT INTO `organization_members` (`id`, `kategori`, `kode`, `label`, `nama`, `pangkat`, `nip_nrp`, `jabatan`, `foto`, `gambar_struktur`, `deskripsi`, `tugas`, `fungsi`, `sort_order`, `created_at`, `updated_at`) VALUES (8, 'satker', 'satker-p2m', 'Katim P2M', 'Farida Apriana, SKM.', NULL, NULL, 'Katim Pencegahan dan Pemberdayaan Masyarakat (P2M)', 'storage/organisasi-satker-satker-p2m-pejabat/2026/organisasi-satker-satker-p2m-pejabat-1796088654-xdfvvk.jpeg', 'images/organisasi/satuan-kerja/Struktur-Seksi-P2M.png', 'Kepala Tim Bidang Pencegahan dan Pemberdayaan Masyarakat (P2M) Badan Narkotika Nasional Kota Banjarmasin mempunyai tugas melakukan penyiapan pelaksanaan kebijakan teknis P4GN di bidang pencegahan, meliputi kegiatan diseminasi informasi, advokasi, dan pemberdayaan masyarakat secara alternatif melalui peran serta masyarakat dalam wilayah BNNK/Kota. Seksi P2M berperan dalam upaya pencegahan penyalahgunaan dan peredaran gelap narkoba melalui sosialisasi bahaya narkoba kepada seluruh lapisan masyarakat, pembentukan dan pembinaan kader anti narkoba, serta penguatan ketahanan masyarakat agar terhindar dari ancaman penyalahgunaan narkotika.', NULL, NULL, 3, '2026-11-23 02:01:50', '2026-12-01 01:30:58');
INSERT INTO `organization_members` (`id`, `kategori`, `kode`, `label`, `nama`, `pangkat`, `nip_nrp`, `jabatan`, `foto`, `gambar_struktur`, `deskripsi`, `tugas`, `fungsi`, `sort_order`, `created_at`, `updated_at`) VALUES (9, 'satker', 'satker-rehabilitasi', 'Katim Rehabilitasi', 'Eka Fitriana Y.S.R., S.E.', NULL, NULL, 'Katim Rehabilitasi', 'images/team-member-default.jpg', 'images/organisasi/satuan-kerja/Struktur Seksi REHABILITASI.png', 'Kepala Tim Bidang Rehabilitasi Badan Narkotika Nasional Kota Banjarmasin mempunyai tugas melakukan penyiapan pelaksanaan kebijakan teknis P4GN di bidang rehabilitasi, meliputi kegiatan asesmen, perencanaan terapi dan rehabilitasi, penyelenggaraan rehabilitasi rawat jalan, penguatan lembaga rehabilitasi, serta pascarehabilitasi bagi penyalah guna dan/atau pecandu narkotika dalam wilayah BNNK/Kota. Seksi Rehabilitasi berperan dalam pemulihan korban penyalahgunaan narkoba melalui layanan konseling, terapi medis dan sosial, pembinaan lanjutan, serta pendampingan reintegrasi sosial agar mantan penyalah guna dapat kembali produktif dan diterima di tengah masyarakat.', NULL, NULL, 4, '2026-11-23 02:01:50', '2026-11-23 11:43:29');

-- --------------------------------------------------------
-- Table structure for table `passkeys`
-- --------------------------------------------------------

DROP TABLE IF EXISTS `passkeys`;
CREATE TABLE `passkeys` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` bigint(20) NOT NULL,
  `name` varchar(255) NOT NULL,
  `credential_id` varchar(255) NOT NULL,
  `credential` longtext NOT NULL,
  `last_used_at` datetime DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- Table structure for table `password_reset_tokens`
-- --------------------------------------------------------

DROP TABLE IF EXISTS `password_reset_tokens`;
CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` datetime DEFAULT NULL,
  PRIMARY KEY (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table `password_reset_tokens`

INSERT INTO `password_reset_tokens` (`email`, `token`, `created_at`) VALUES ('cokimasukpenjara@gmail.com', '$2y$12$m3T2d5SayjibYLRInLeWoeSXTuOT7joy2b0EU3lFrMDgEgvW88RkK', '2026-10-13 01:19:58');
INSERT INTO `password_reset_tokens` (`email`, `token`, `created_at`) VALUES ('ilhamm1979@gmail.com', '$2y$12$srAv6sjpVSRmXh0NalNR7uq4KmS1i.tegQ6avgEiWvx2cbJaDmTli', '2026-10-19 08:55:01');

-- --------------------------------------------------------
-- Table structure for table `ppid_categories`
-- --------------------------------------------------------

DROP TABLE IF EXISTS `ppid_categories`;
CREATE TABLE `ppid_categories` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `icon` varchar(255) DEFAULT NULL,
  `sort_order` bigint(20) NOT NULL DEFAULT 1,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table `ppid_categories`

INSERT INTO `ppid_categories` (`id`, `name`, `slug`, `icon`, `sort_order`, `created_at`, `updated_at`) VALUES (1, 'Bahan Ajar', 'bahan-ajar', 'bi bi-journal-bookmark', 1, '2026-10-12 06:00:17', '2026-10-12 06:00:17');
INSERT INTO `ppid_categories` (`id`, `name`, `slug`, `icon`, `sort_order`, `created_at`, `updated_at`) VALUES (2, 'Indikator Kinerja Kegiatan (IKK)', 'ikk', 'bi bi-bar-chart-steps', 2, '2026-10-12 06:00:17', '2026-10-12 06:00:17');
INSERT INTO `ppid_categories` (`id`, `name`, `slug`, `icon`, `sort_order`, `created_at`, `updated_at`) VALUES (3, 'Indikator Kinerja Utama (IKU)', 'iku', 'bi bi-graph-up-arrow', 3, '2026-10-12 06:00:17', '2026-10-12 06:00:17');
INSERT INTO `ppid_categories` (`id`, `name`, `slug`, `icon`, `sort_order`, `created_at`, `updated_at`) VALUES (4, 'Indonesian Drug Report', 'indonesian-drug-report', 'bi bi-file-earmark-medical', 4, '2026-10-12 06:00:17', '2026-10-12 06:00:17');
INSERT INTO `ppid_categories` (`id`, `name`, `slug`, `icon`, `sort_order`, `created_at`, `updated_at`) VALUES (5, 'Infografis Triwulan', 'infografis-triwulan', 'bi bi-pie-chart', 5, '2026-10-12 06:00:17', '2026-10-12 06:00:17');
INSERT INTO `ppid_categories` (`id`, `name`, `slug`, `icon`, `sort_order`, `created_at`, `updated_at`) VALUES (6, 'Laporan Keuangan', 'laporan-keuangan', 'bi bi-cash-coin', 6, '2026-10-12 06:00:17', '2026-10-12 06:00:17');
INSERT INTO `ppid_categories` (`id`, `name`, `slug`, `icon`, `sort_order`, `created_at`, `updated_at`) VALUES (7, 'Laporan Kinerja', 'laporan-kinerja', 'bi bi-clipboard-data', 7, '2026-10-12 06:00:17', '2026-10-12 06:00:17');
INSERT INTO `ppid_categories` (`id`, `name`, `slug`, `icon`, `sort_order`, `created_at`, `updated_at`) VALUES (8, 'Peraturan', 'peraturan', 'bi bi-bank', 8, '2026-10-12 06:00:17', '2026-10-12 06:00:17');
INSERT INTO `ppid_categories` (`id`, `name`, `slug`, `icon`, `sort_order`, `created_at`, `updated_at`) VALUES (9, 'Perjanjian Kinerja', 'perjanjian-kinerja', 'bi bi-file-earmark-check', 9, '2026-10-12 06:00:17', '2026-10-12 06:00:17');
INSERT INTO `ppid_categories` (`id`, `name`, `slug`, `icon`, `sort_order`, `created_at`, `updated_at`) VALUES (10, 'Rencana Aksi', 'rencana-aksi', 'bi bi-calendar-check', 10, '2026-10-12 06:00:17', '2026-10-12 06:00:17');
INSERT INTO `ppid_categories` (`id`, `name`, `slug`, `icon`, `sort_order`, `created_at`, `updated_at`) VALUES (11, 'Rencana Strategi', 'rencana-strategi', 'bi bi-diagram-3', 11, '2026-10-12 06:00:17', '2026-10-12 06:00:17');
INSERT INTO `ppid_categories` (`id`, `name`, `slug`, `icon`, `sort_order`, `created_at`, `updated_at`) VALUES (12, 'Renja / RKT', 'renja-rkt', 'bi bi-newspaper', 12, '2026-10-12 06:00:17', '2026-10-12 06:00:17');

-- --------------------------------------------------------
-- Table structure for table `ppid_documents`
-- --------------------------------------------------------

DROP TABLE IF EXISTS `ppid_documents`;
CREATE TABLE `ppid_documents` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `ppid_category_id` bigint(20) NOT NULL,
  `user_id` bigint(20) DEFAULT NULL,
  `nama_dokumen` varchar(255) NOT NULL,
  `tahun` varchar(255) DEFAULT NULL,
  `file_pdf` varchar(255) NOT NULL,
  `keterangan` varchar(255) DEFAULT NULL,
  `download_count` bigint(20) NOT NULL DEFAULT 0,
  `sort_order` bigint(20) NOT NULL DEFAULT 1,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table `ppid_documents`

INSERT INTO `ppid_documents` (`id`, `ppid_category_id`, `user_id`, `nama_dokumen`, `tahun`, `file_pdf`, `keterangan`, `download_count`, `sort_order`, `created_at`, `updated_at`) VALUES (1, 11, 25, 'Renstra Badan Narkotika Nasional', 'Tahun 2020 - 2024', 'pdf/ppid/rencana-strategi/sample-renstra.pdf', 'Dokumen Renstra', 0, 1, '2026-10-12 06:00:17', '2026-10-12 06:00:17');
INSERT INTO `ppid_documents` (`id`, `ppid_category_id`, `user_id`, `nama_dokumen`, `tahun`, `file_pdf`, `keterangan`, `download_count`, `sort_order`, `created_at`, `updated_at`) VALUES (2, 11, 25, 'Renstra Sekretariat Utama BNN', 'Tahun 2020 - 2024', 'pdf/ppid/rencana-strategi/sample-renstra.pdf', 'Dokumen Renstra', 0, 2, '2026-10-12 06:00:17', '2026-10-12 06:00:17');
INSERT INTO `ppid_documents` (`id`, `ppid_category_id`, `user_id`, `nama_dokumen`, `tahun`, `file_pdf`, `keterangan`, `download_count`, `sort_order`, `created_at`, `updated_at`) VALUES (3, 11, 25, 'Renstra Deputi Bidang Pencegahan BNN', 'Tahun 2020 - 2024', 'pdf/ppid/rencana-strategi/sample-renstra.pdf', 'Dokumen Renstra', 0, 3, '2026-10-12 06:00:17', '2026-10-12 06:00:17');
INSERT INTO `ppid_documents` (`id`, `ppid_category_id`, `user_id`, `nama_dokumen`, `tahun`, `file_pdf`, `keterangan`, `download_count`, `sort_order`, `created_at`, `updated_at`) VALUES (4, 11, 25, 'Renstra Deputi Bidang Rehabilitasi BNN', 'Tahun 2020 - 2024', 'pdf/ppid/rencana-strategi/sample-renstra.pdf', 'Dokumen Renstra', 0, 4, '2026-10-12 06:00:17', '2026-10-12 06:00:17');
INSERT INTO `ppid_documents` (`id`, `ppid_category_id`, `user_id`, `nama_dokumen`, `tahun`, `file_pdf`, `keterangan`, `download_count`, `sort_order`, `created_at`, `updated_at`) VALUES (5, 12, 25, 'RKT Badan Narkotika Nasional', 'Tahun 2021', 'pdf/ppid/renja-rkt/sample-rkt.pdf', 'Dokumen RKT', 0, 1, '2026-10-12 06:00:17', '2026-10-12 06:00:17');
INSERT INTO `ppid_documents` (`id`, `ppid_category_id`, `user_id`, `nama_dokumen`, `tahun`, `file_pdf`, `keterangan`, `download_count`, `sort_order`, `created_at`, `updated_at`) VALUES (6, 12, 25, 'RKT Sekretariat Utama BNN', 'Tahun 2021', 'pdf/ppid/renja-rkt/sample-rkt.pdf', 'Dokumen RKT', 0, 2, '2026-10-12 06:00:17', '2026-10-12 06:00:17');
INSERT INTO `ppid_documents` (`id`, `ppid_category_id`, `user_id`, `nama_dokumen`, `tahun`, `file_pdf`, `keterangan`, `download_count`, `sort_order`, `created_at`, `updated_at`) VALUES (7, 12, 25, 'RKT Inspektorat Utama BNN', 'Tahun 2021', 'pdf/ppid/renja-rkt/sample-rkt.pdf', 'Dokumen RKT', 0, 3, '2026-10-12 06:00:17', '2026-10-12 06:00:17');
INSERT INTO `ppid_documents` (`id`, `ppid_category_id`, `user_id`, `nama_dokumen`, `tahun`, `file_pdf`, `keterangan`, `download_count`, `sort_order`, `created_at`, `updated_at`) VALUES (8, 12, 25, 'RKT Deputi Bidang Pencegahan BNN', 'Tahun 2021', 'pdf/ppid/renja-rkt/sample-rkt.pdf', 'Dokumen RKT', 0, 4, '2026-10-12 06:00:17', '2026-10-12 06:00:17');
INSERT INTO `ppid_documents` (`id`, `ppid_category_id`, `user_id`, `nama_dokumen`, `tahun`, `file_pdf`, `keterangan`, `download_count`, `sort_order`, `created_at`, `updated_at`) VALUES (9, 12, 25, 'RKT Deputi Bidang Pemberdayaan Masyarakat BNN', 'Tahun 2021', 'pdf/ppid/renja-rkt/sample-rkt.pdf', 'Dokumen RKT', 0, 5, '2026-10-12 06:00:17', '2026-10-12 06:00:17');
INSERT INTO `ppid_documents` (`id`, `ppid_category_id`, `user_id`, `nama_dokumen`, `tahun`, `file_pdf`, `keterangan`, `download_count`, `sort_order`, `created_at`, `updated_at`) VALUES (10, 12, 25, 'RKT Deputi Bidang Rehabilitasi BNN', 'Tahun 2021', 'pdf/ppid/renja-rkt/sample-rkt.pdf', 'Dokumen RKT', 0, 6, '2026-10-12 06:00:17', '2026-10-12 06:00:17');
INSERT INTO `ppid_documents` (`id`, `ppid_category_id`, `user_id`, `nama_dokumen`, `tahun`, `file_pdf`, `keterangan`, `download_count`, `sort_order`, `created_at`, `updated_at`) VALUES (11, 12, 25, 'RKT Deputi Bidang Hukum dan Kerjasama BNN', 'Tahun 2021', 'pdf/ppid/renja-rkt/sample-rkt.pdf', 'Dokumen RKT', 0, 7, '2026-10-12 06:00:17', '2026-10-12 06:00:17');
INSERT INTO `ppid_documents` (`id`, `ppid_category_id`, `user_id`, `nama_dokumen`, `tahun`, `file_pdf`, `keterangan`, `download_count`, `sort_order`, `created_at`, `updated_at`) VALUES (12, 12, 25, 'RKT Pusat Pengembangan Sumber Daya Manusia BNN', 'Tahun 2021', 'pdf/ppid/renja-rkt/sample-rkt.pdf', 'Dokumen RKT', 0, 8, '2026-10-12 06:00:17', '2026-10-12 06:00:17');
INSERT INTO `ppid_documents` (`id`, `ppid_category_id`, `user_id`, `nama_dokumen`, `tahun`, `file_pdf`, `keterangan`, `download_count`, `sort_order`, `created_at`, `updated_at`) VALUES (13, 12, 25, 'RKT Pusat Penelitian, Data, dan Informasi BNN', 'Tahun 2021', 'pdf/ppid/renja-rkt/sample-rkt.pdf', 'Dokumen RKT', 0, 9, '2026-10-12 06:00:17', '2026-10-12 06:00:17');
INSERT INTO `ppid_documents` (`id`, `ppid_category_id`, `user_id`, `nama_dokumen`, `tahun`, `file_pdf`, `keterangan`, `download_count`, `sort_order`, `created_at`, `updated_at`) VALUES (14, 12, 25, 'RKT Pusat Laboratorium Narkotika BNN', 'Tahun 2021', 'pdf/ppid/renja-rkt/sample-rkt.pdf', 'Dokumen RKT', 0, 10, '2026-10-12 06:00:17', '2026-10-12 06:00:17');
INSERT INTO `ppid_documents` (`id`, `ppid_category_id`, `user_id`, `nama_dokumen`, `tahun`, `file_pdf`, `keterangan`, `download_count`, `sort_order`, `created_at`, `updated_at`) VALUES (15, 12, 25, 'RKT Balai Besar Rehabilitasi Lido BNN', 'Tahun 2021', 'pdf/ppid/renja-rkt/sample-rkt.pdf', 'Dokumen RKT', 0, 11, '2026-10-12 06:00:17', '2026-10-12 06:00:17');

-- --------------------------------------------------------
-- Table structure for table `ppid_notes`
-- --------------------------------------------------------

DROP TABLE IF EXISTS `ppid_notes`;
CREATE TABLE `ppid_notes` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `ppid_report_id` bigint(20) NOT NULL,
  `user_id` bigint(20) NOT NULL,
  `body` longtext NOT NULL,
  `quote` longtext DEFAULT NULL,
  `mark_start` bigint(20) DEFAULT NULL,
  `mark_end` bigint(20) DEFAULT NULL,
  `mark_target` varchar(255) NOT NULL DEFAULT 'body',
  `resolved_at` datetime DEFAULT NULL,
  `resolved_by` bigint(20) DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- Table structure for table `ppid_reports`
-- --------------------------------------------------------

DROP TABLE IF EXISTS `ppid_reports`;
CREATE TABLE `ppid_reports` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` bigint(20) NOT NULL,
  `ppid_category_id` bigint(20) DEFAULT NULL,
  `title` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `content` longtext DEFAULT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'published',
  `published_at` datetime DEFAULT NULL,
  `views_count` bigint(20) NOT NULL DEFAULT 0,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table `ppid_reports`

INSERT INTO `ppid_reports` (`id`, `user_id`, `ppid_category_id`, `title`, `slug`, `content`, `status`, `published_at`, `views_count`, `created_at`, `updated_at`) VALUES (4, 29, 8, 'INPRES NO. 2 TAHUN 2020', 'inpres-no-2-tahun-2020', '<p style=\"line-height: 2.5; margin: 0px;\"><span style=\"font-size: 14pt; font-family: \'times new roman\', times, serif;\"><span style=\"font-family: \'times new roman\', times, serif;\"><strong>INPRES NO. 2 TAHUN 2020</strong></span></span></p>\r\n<p style=\"line-height: 1.5; margin: 0px;\"><span style=\"font-size: 14pt; font-family: \'times new roman\', times, serif;\"><a href=\"http://127.0.0.1:8000/storage/ppid-berkas/bawaan/SE-Pedoman-Pelaksanaan-Inpres-No-2-thn-2020-di-Lingkungan-BNN.pdf\" target=\"_blank\" rel=\"noopener noreferrer\" class=\"ppid-doc-link\"><i class=\"icon-default-style fa fa-arrow-circle-o-down fa-regular fa-circle-down\"></i>SE Pedoman Pelaksanaan Inpres No. 2 Tahun 2020 di Lingkungan BNN</a></span><span style=\"font-size: 14pt; font-family: \'times new roman\', times, serif;\"><a href=\"http://127.0.0.1:8000/storage/ppid-berkas/2026/ppid-berkas-1795350879-kk49Qt.pdf\" target=\"_blank\" rel=\"noopener noreferrer\" class=\"ppid-doc-link\"></a></span></p>\r\n<p style=\"line-height: 1.5; margin: 0px;\"><span style=\"font-size: 14pt;\"><a href=\"http://127.0.0.1:8000/storage/ppid-berkas/bawaan/Tindak-Lanjut-Inpres-No.2-tahun-2020-Bagi-KL.pdf\" target=\"_blank\" rel=\"noopener noreferrer\" class=\"ppid-doc-link\"><i class=\"icon-default-style fa fa-arrow-circle-o-down fa-regular fa-circle-down\"></i>Tindak Lanjut Inpres No. 2 Tahun 2020 Bagi Kementerian / Lembaga</a></span></p>\r\n<p style=\"line-height: 1.15; margin: 0;\"></p>', 'published', '2026-11-20 18:50:51', 0, '2026-11-16 06:45:57', '2026-11-22 17:36:29');
INSERT INTO `ppid_reports` (`id`, `user_id`, `ppid_category_id`, `title`, `slug`, `content`, `status`, `published_at`, `views_count`, `created_at`, `updated_at`) VALUES (5, 29, 12, 'Tahun 2021', 'tahun-2021', '<p style=\"line-height: 2.5; margin: 0px;\"><span style=\"font-size: 14pt; font-family: \'times new roman\', times, serif;\">Tahun 2021</span></p>\r\n<p style=\"line-height: 1.5; margin: 0px;\"><span style=\"font-size: 14pt; font-family: \'times new roman\', times, serif;\"><a href=\"http://127.0.0.1:8000/storage/ppid-berkas/2026/ppid-berkas-1795350673-loJYCT.pdf\" target=\"_blank\" rel=\"noopener noreferrer\" class=\"ppid-doc-link\"><i class=\"icon-default-style fa fa-arrow-circle-o-down fa-regular fa-circle-down\"></i>RKT Babes (1)</a></span><span style=\"font-family: \'times new roman\', times, serif;\"></span></p>\r\n<p style=\"line-height: 1.5; margin: 0px;\"><span style=\"font-family: \'times new roman\', times, serif;\"><a href=\"http://127.0.0.1:8000/storage/ppid-berkas/2026/ppid-berkas-1795350674-zzJ5Rg.pdf\" target=\"_blank\" rel=\"noopener noreferrer\" class=\"ppid-doc-link\"><i class=\"icon-default-style fa fa-arrow-circle-o-down fa-regular fa-circle-down\"></i>RKT CEGAH 2021</a></span></p>\r\n<p style=\"line-height: 1.5; margin: 0px;\"><span style=\"font-size: 14pt; font-family: \'times new roman\', times, serif;\"><a href=\"http://127.0.0.1:8000/storage/ppid-berkas/2026/ppid-berkas-1795350674-lanCAI.pdf\" target=\"_blank\" rel=\"noopener noreferrer\" class=\"ppid-doc-link\"><i class=\"icon-default-style fa fa-arrow-circle-o-down fa-regular fa-circle-down\"></i>Rencana Kinerja Tahunan dan Rencana Kerja Deputi Bidang Pemberdayaan Masyarakat BNN Tahun 2021</a></span></p>\r\n<p style=\"line-height: 1.5; margin: 0px;\"><span style=\"font-size: 14pt; font-family: \'times new roman\', times, serif;\"><a href=\"http://127.0.0.1:8000/storage/ppid-berkas/2026/ppid-berkas-1795350674-hJYQg6.pdf\" target=\"_blank\" rel=\"noopener noreferrer\" class=\"ppid-doc-link\"><i class=\"icon-default-style fa fa-arrow-circle-o-down fa-regular fa-circle-down\"></i>Rencana Kinerja Tahunan Deputi Bidang Rehabilitasi Tahun 2021</a></span><span style=\"font-size: 14pt; font-family: \'times new roman\', times, serif;\"><a href=\"http://127.0.0.1:8000/storage/ppid-berkas/2026/ppid-berkas-1795350674-CL36Xj.pdf\" target=\"_blank\" rel=\"noopener noreferrer\" class=\"ppid-doc-link\"><i class=\"icon-default-style fa fa-arrow-circle-o-down fa-regular fa-circle-down\"></i>Rencana Kinerja Tahunan Deputi Bidang Hukum dan Kerja Sama Tahun 2021</a></span><span style=\"font-size: 14pt; font-family: \'times new roman\', times, serif;\"><a href=\"http://127.0.0.1:8000/storage/ppid-berkas/2026/ppid-berkas-1795350878-ed7sSI.pdf\" target=\"_blank\" rel=\"noopener noreferrer\" class=\"ppid-doc-link\"><i class=\"icon-default-style fa fa-arrow-circle-o-down fa-regular fa-circle-down\"></i>Rencana Kinerja Tahunan Inspektorat Utama BNN Tahun 2021</a></span><span style=\"font-size: 14pt; font-family: \'times new roman\', times, serif;\"><a href=\"http://127.0.0.1:8000/storage/ppid-berkas/2026/ppid-berkas-1795350879-kk49Qt.pdf\" target=\"_blank\" rel=\"noopener noreferrer\" class=\"ppid-doc-link\"><i class=\"icon-default-style fa fa-arrow-circle-o-down fa-regular fa-circle-down\"></i>Rencana Kinerja Tahunan Sekretariat Utama BNN 2021 1 (1)</a></span></p>', 'published', '2026-11-22 12:34:58', 0, '2026-11-22 12:34:58', '2026-11-22 17:35:05');
INSERT INTO `ppid_reports` (`id`, `user_id`, `ppid_category_id`, `title`, `slug`, `content`, `status`, `published_at`, `views_count`, `created_at`, `updated_at`) VALUES (6, 29, 11, 'Tahun 2020 - 2024', 'tahun-2020-2024', '<p style=\"line-height: 2; margin: 0px;\"><span style=\"font-size: 14pt; font-family: \'times new roman\', times, serif;\"><span style=\"font-family: \'times new roman\', times, serif;\">Tahun 2020 - 2024</span></span></p>\r\n<p style=\"line-height: 1.5; margin: 0px;\"><span style=\"font-size: 14pt; font-family: \'times new roman\', times, serif;\"><a href=\"http://127.0.0.1:8000/storage/ppid-berkas/2026/ppid-berkas-1795362107-Va9jhi.pdf\" target=\"_blank\" rel=\"noopener noreferrer\" class=\"ppid-doc-link\"><i class=\"fa-regular fa-file-pdf\"></i>Rencana Strategis Pusat Pengembangan Sumber Daya Manusia BNN Tahun 2020 2024</a></span></p>\r\n<p style=\"line-height: 1.5; margin: 0px;\"><span style=\"font-family: \'times new roman\', times, serif;\"><a href=\"http://127.0.0.1:8000/storage/ppid-berkas/2026/ppid-berkas-1795362107-4FxoCA.pdf\" target=\"_blank\" rel=\"noopener noreferrer\" class=\"ppid-doc-link\"><i class=\"fa-regular fa-file-pdf\"></i>RENSTRA Cegah 2020 2024</a></span></p>\r\n<p style=\"line-height: 1.5; margin: 0px;\"><span style=\"font-size: 14pt; font-family: \'times new roman\', times, serif;\"><a href=\"http://127.0.0.1:8000/storage/ppid-berkas/2026/ppid-berkas-1795362107-AkRUQF.pdf\" target=\"_blank\" rel=\"noopener noreferrer\" class=\"ppid-doc-link\"><i class=\"fa-regular fa-file-pdf\"></i>Rencana Strategis Inspektorat Utama 2020 2024</a></span><span style=\"font-size: 14pt; font-family: \'times new roman\', times, serif;\"></span></p>\r\n<p style=\"line-height: 1.5; margin: 0px;\"><span style=\"font-size: 14pt; font-family: \'times new roman\', times, serif;\"><a href=\"http://127.0.0.1:8000/storage/ppid-berkas/2026/ppid-berkas-1795362107-h6hzZ2.pdf\" target=\"_blank\" rel=\"noopener noreferrer\" class=\"ppid-doc-link\"><i class=\"fa-regular fa-file-pdf\"></i>Rencana Strategis Sekretariat Utama BNN 2020 2024 1</a></span></p>\r\n<p style=\"line-height: 1.5; margin: 0px;\"><a href=\"http://127.0.0.1:8000/storage/ppid-berkas/2026/ppid-berkas-1795362107-Kp7704.pdf\" target=\"_blank\" rel=\"noopener noreferrer\" class=\"ppid-doc-link\"><i class=\"fa-regular fa-file-pdf\"></i>Renstra BNN 2020 2024 tertuang dalam PERKA BNN NO 6 TAHUN 2020</a></p>\r\n<p style=\"line-height: 1.5; margin: 0px;\"><span style=\"font-size: 14pt; font-family: \'times new roman\', times, serif;\"><a href=\"http://127.0.0.1:8000/storage/ppid-berkas/2026/ppid-berkas-1795362107-SvyqTc.pdf\" target=\"_blank\" rel=\"noopener noreferrer\" class=\"ppid-doc-link\"><i class=\"fa-regular fa-file-pdf\"></i>Renstra Babes</a></span></p>\r\n<p style=\"line-height: 1.5; margin: 0px;\"><span style=\"font-size: 14pt; font-family: \'times new roman\', times, serif;\"><a href=\"http://127.0.0.1:8000/storage/ppid-berkas/2026/ppid-berkas-1795362107-vgPoyD.pdf\" target=\"_blank\" rel=\"noopener noreferrer\" class=\"ppid-doc-link\"><i class=\"fa-regular fa-file-pdf\"></i>Renstra BNN Puslab 2020 2024</a></span></p>\r\n<p style=\"line-height: 1.5; margin: 0px;\"><span style=\"font-size: 14pt;\"><a href=\"http://127.0.0.1:8000/storage/ppid-berkas/2026/ppid-berkas-1795362107-l7tYZE.pdf\" target=\"_blank\" rel=\"noopener noreferrer\" class=\"ppid-doc-link\"><i class=\"fa-regular fa-file-pdf\"></i>Renstra Puslitdatin BNN 2020 2024</a></span></p>\r\n<p style=\"line-height: 1.5; margin: 0px;\"><span style=\"font-size: 14pt;\"><a href=\"http://127.0.0.1:8000/storage/ppid-berkas/2026/ppid-berkas-1795362107-6rHXr0.pdf\" target=\"_blank\" rel=\"noopener noreferrer\" class=\"ppid-doc-link\"><i class=\"fa-regular fa-file-pdf\"></i>Rencana Strategis Pusat Pengembangan Sumber Daya Manusia BNN Tahun 2020 2024 (1)</a></span></p>\r\n<p style=\"line-height: 1.5; margin: 0px;\"><span style=\"font-size: 14pt;\"><a href=\"http://127.0.0.1:8000/storage/ppid-berkas/2026/ppid-berkas-1795362107-Gn3atj.pdf\" target=\"_blank\" rel=\"noopener noreferrer\" class=\"ppid-doc-link\"><i class=\"fa-regular fa-file-pdf\"></i>Rencana Strategis Deputi Bidang Hukum dan Kerja Sama BNN 2020 2024</a></span></p>', 'published', '2026-11-22 15:43:35', 0, '2026-11-22 15:43:35', '2026-11-22 17:36:07');
INSERT INTO `ppid_reports` (`id`, `user_id`, `ppid_category_id`, `title`, `slug`, `content`, `status`, `published_at`, `views_count`, `created_at`, `updated_at`) VALUES (7, 29, 1, '1. Deputi Pencegahan', '1-deputi-pencegahan', '<p style=\"line-height: 1.15; margin: 0;\"><span style=\"font-family: \'times new roman\', times, serif;\">1. Deputi Pencegahan</span><span style=\"font-family: \'times new roman\', times, serif;\"></span></p>\r\n<p style=\"line-height: 1.15; margin: 0;\"><span style=\"font-family: \'times new roman\', times, serif;\"><a href=\"http://127.0.0.1:8000/storage/ppid-berkas/2026/ppid-berkas-1795961848-FQlW6p.pdf\" target=\"_blank\" rel=\"noopener noreferrer\" class=\"ppid-doc-link\"><i class=\"icon-default-style fa fa-arrow-circle-o-down fa-regular fa-circle-down\"></i>Model Pendidikan Anti Narkoba Untuk Kalangan Remaja REAN ID compressed 1</a></span></p>\r\n<p style=\"line-height: 1.15; margin: 0;\"><a href=\"http://127.0.0.1:8000/storage/ppid-berkas/2026/ppid-berkas-1795961851-GMOxXG.pdf\" target=\"_blank\" rel=\"noopener noreferrer\" class=\"ppid-doc-link\"><i class=\"icon-default-style fa fa-arrow-circle-o-down fa-regular fa-circle-down\"></i>Panduan Indeks Ketahanan Diri Remaja</a></p>\r\n<p style=\"line-height: 1.15; margin: 0;\"><a href=\"http://127.0.0.1:8000/storage/ppid-berkas/2026/ppid-berkas-1795961852-zaZJI7.pdf\" target=\"_blank\" rel=\"noopener noreferrer\" class=\"ppid-doc-link\"><i class=\"icon-default-style fa fa-arrow-circle-o-down fa-regular fa-circle-down\"></i>Pedoman Relawan Anti Narkoba</a></p>\r\n<p style=\"line-height: 1.15; margin: 0;\"><a href=\"http://127.0.0.1:8000/storage/ppid-berkas/2026/ppid-berkas-1795961852-D0FlkB.pdf\" target=\"_blank\" rel=\"noopener noreferrer\" class=\"ppid-doc-link\"><i class=\"icon-default-style fa fa-arrow-circle-o-down fa-regular fa-circle-down\"></i>Awas Narkoba Masuk Desa 2018</a></p>\r\n<p style=\"line-height: 1.15; margin: 0;\"><a href=\"http://127.0.0.1:8000/storage/ppid-berkas/2026/ppid-berkas-1795961856-CfHPy9.pdf\" target=\"_blank\" rel=\"noopener noreferrer\" class=\"ppid-doc-link\"><i class=\"icon-default-style fa fa-arrow-circle-o-down fa-regular fa-circle-down\"></i>User Manual Siparel Android</a></p>', 'published', '2026-11-29 14:35:16', 0, '2026-11-29 14:35:16', '2026-11-29 14:36:58');

-- --------------------------------------------------------
-- Table structure for table `report_birokrasi`
-- --------------------------------------------------------

DROP TABLE IF EXISTS `report_birokrasi`;
CREATE TABLE `report_birokrasi` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` bigint(20) NOT NULL,
  `title` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `excerpt` longtext DEFAULT NULL,
  `content` longtext DEFAULT NULL,
  `featured_image` varchar(255) DEFAULT NULL,
  `jenis` varchar(255) NOT NULL DEFAULT 'laporan',
  `status` varchar(255) NOT NULL DEFAULT 'draft',
  `published_at` datetime DEFAULT NULL,
  `views_count` bigint(20) NOT NULL DEFAULT 0,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table `report_birokrasi`

INSERT INTO `report_birokrasi` (`id`, `user_id`, `title`, `slug`, `excerpt`, `content`, `featured_image`, `jenis`, `status`, `published_at`, `views_count`, `created_at`, `updated_at`) VALUES (1, 29, 'Dokumen risalah rapat dari proses pembentukan peraturan, keputusan atau kebijakan yang dibentuk', 'dokumen-risalah-rapat-dari-proses-pembentukan-peraturan-keputusan-atau-kebijakan-yang-dibentuk', '1. Informasi Publik Tersedia Berkala\r\n\r\n\r\n\r\n\r\nLaporan Harta Kekayaan Pejabat Negara di Lingkungan BNN RI\r\n\r\n\r\n1.\r\nKepala Badan Narkotika Nasional Repu...', '<p style=\"line-height: 1.15; margin: 0px;\"><span style=\"font-family: arial, helvetica, sans-serif; font-size: 14pt;\"><strong>1. Informasi Publik Tersedia Berkala</strong></span></p>\r\n<p style=\"line-height: 1.15; margin: 0px;\"></p>\r\n<table border=\"1\" style=\"border-collapse: collapse; width: 100.045%; height: 102.375px;\"><colgroup><col style=\"width: 3.72419%;\"><col style=\"width: 86.484%;\"><col style=\"width: 9.79324%;\"></colgroup>\r\n<tbody>\r\n<tr style=\"height: 25.5938px;\">\r\n<td style=\"border: 1px solid rgb(100, 116, 139); height: 25.5938px; text-align: center; background-color: rgb(35, 80, 137); font-family: arial, helvetica, sans-serif;\" colspan=\"3\"><span style=\"color: rgb(255, 255, 255); font-size: 11pt;\"><strong>Laporan Harta Kekayaan Pejabat Negara di Lingkungan BNN RI</strong></span></td>\r\n</tr>\r\n<tr style=\"height: 25.5938px;\">\r\n<td style=\"border: 1px solid rgb(100, 116, 139); height: 25.5938px; font-family: arial, helvetica, sans-serif;\"><span style=\"font-size: 11pt;\">1.</span></td>\r\n<td style=\"border: 1px solid rgb(100, 116, 139); height: 25.5938px; font-family: arial, helvetica, sans-serif;\"><span style=\"font-size: 11pt;\"><strong>Kepala Badan Narkotika Nasional Republik Indonesia&nbsp;</strong></span></td>\r\n<td style=\"border: 1px solid rgb(100, 116, 139); height: 25.5938px; font-family: arial, helvetica, sans-serif;\"></td>\r\n</tr>\r\n<tr style=\"height: 25.5938px;\">\r\n<td style=\"border: 1px solid rgb(100, 116, 139); height: 25.5938px; font-family: arial, helvetica, sans-serif;\"></td>\r\n<td style=\"border: 1px solid rgb(100, 116, 139); height: 25.5938px; font-family: arial, helvetica, sans-serif;\"><span style=\"font-size: 11pt;\">LHKPN Tahun 2025</span></td>\r\n<td style=\"border: 1px solid rgb(100, 116, 139); height: 25.5938px; font-family: arial, helvetica, sans-serif; text-align: center;\"><a href=\"http://127.0.0.1:8000/storage/birokrasi-berkas/2026/birokrasi-berkas-1795216223-P5WopN.pdf\" target=\"_blank\" rel=\"noopener noreferrer\" class=\"ppid-doc-link\">Lihat</a></td>\r\n</tr>\r\n<tr style=\"height: 25.5938px;\">\r\n<td style=\"border: 1px solid rgb(100, 116, 139); height: 25.5938px; font-family: arial, helvetica, sans-serif;\"></td>\r\n<td style=\"height: 25.5938px; font-family: arial, helvetica, sans-serif; border: 1px solid rgb(100, 116, 139);\"><span style=\"font-size: 11pt;\">LHKPN Tahun 2022</span></td>\r\n<td style=\"border: 1px solid rgb(100, 116, 139); height: 25.5938px; font-family: arial, helvetica, sans-serif; text-align: center;\"><a href=\"http://127.0.0.1:8000/storage/birokrasi-berkas/2026/birokrasi-berkas-1795216223-8ksDg7.pdf\" target=\"_blank\" rel=\"noopener noreferrer\" class=\"ppid-doc-link\">Lihat</a></td>\r\n</tr>\r\n<tr>\r\n<td style=\"border: 1px solid rgb(100, 116, 139); font-family: arial, helvetica, sans-serif;\"><span style=\"font-size: 11pt;\">2.</span></td>\r\n<td style=\"border: 1px solid rgb(100, 116, 139); font-family: arial, helvetica, sans-serif;\"><span style=\"font-size: 11pt;\"><strong>Sekretaris Utama Badan Narkotika Nasional Republik Indonesia</strong></span></td>\r\n<td style=\"border: 1px solid rgb(100, 116, 139); font-family: arial, helvetica, sans-serif;\"></td>\r\n</tr>\r\n<tr>\r\n<td style=\"border: 1px solid rgb(100, 116, 139); font-family: arial, helvetica, sans-serif;\"></td>\r\n<td style=\"border: 1px solid rgb(100, 116, 139); font-family: arial, helvetica, sans-serif;\"><span style=\"font-size: 11pt;\"><span>LHKPN Tahun 2025</span></span></td>\r\n<td style=\"border: 1px solid rgb(100, 116, 139); font-family: arial, helvetica, sans-serif;\"></td>\r\n</tr>\r\n<tr>\r\n<td style=\"border: 1px solid rgb(100, 116, 139); font-family: arial, helvetica, sans-serif;\"></td>\r\n<td style=\"font-family: arial, helvetica, sans-serif; border: 1px solid rgb(100, 116, 139);\"><span style=\"font-size: 11pt;\"><span>LHKPN Tahun 2023</span></span></td>\r\n<td style=\"border: 1px solid rgb(100, 116, 139); font-family: arial, helvetica, sans-serif;\"></td>\r\n</tr>\r\n<tr>\r\n<td style=\"border: 1px solid rgb(100, 116, 139); font-family: arial, helvetica, sans-serif;\"><span style=\"font-size: 11pt;\">3.</span></td>\r\n<td style=\"border: 1px solid rgb(100, 116, 139); font-family: arial, helvetica, sans-serif;\"><span style=\"font-size: 11pt;\"><strong>Inspektur Utama Badan Narkotika Nasional Republik Indonesia</strong></span></td>\r\n<td style=\"border: 1px solid rgb(100, 116, 139); font-family: arial, helvetica, sans-serif;\"></td>\r\n</tr>\r\n<tr>\r\n<td style=\"border: 1px solid rgb(100, 116, 139); font-family: arial, helvetica, sans-serif;\"></td>\r\n<td style=\"border: 1px solid rgb(100, 116, 139); font-family: arial, helvetica, sans-serif;\"><span style=\"font-size: 11pt;\"><span>LHKPN Tahun 2025</span></span></td>\r\n<td style=\"border: 1px solid rgb(100, 116, 139); font-family: arial, helvetica, sans-serif;\"></td>\r\n</tr>\r\n<tr>\r\n<td style=\"border: 1px solid rgb(100, 116, 139); font-family: arial, helvetica, sans-serif;\"></td>\r\n<td style=\"font-family: arial, helvetica, sans-serif; border: 1px solid rgb(100, 116, 139);\"><span style=\"font-size: 11pt;\"><span>LHKPN Tahun 2024</span></span></td>\r\n<td style=\"border: 1px solid rgb(100, 116, 139); font-family: arial, helvetica, sans-serif;\"></td>\r\n</tr>\r\n<tr>\r\n<td style=\"border: 1px solid rgb(100, 116, 139); font-family: arial, helvetica, sans-serif;\"><span style=\"font-size: 11pt;\">4.</span></td>\r\n<td style=\"border: 1px solid rgb(100, 116, 139); font-family: arial, helvetica, sans-serif;\"><span style=\"font-size: 11pt;\"><strong>Deputi Pencegahan</strong></span></td>\r\n<td style=\"border: 1px solid rgb(100, 116, 139); font-family: arial, helvetica, sans-serif;\"></td>\r\n</tr>\r\n<tr>\r\n<td style=\"border: 1px solid rgb(100, 116, 139); font-family: arial, helvetica, sans-serif;\"></td>\r\n<td style=\"border: 1px solid rgb(100, 116, 139); font-family: arial, helvetica, sans-serif;\"><span style=\"font-size: 11pt;\"><span>LHKPN Tahun 2025</span></span></td>\r\n<td style=\"border: 1px solid rgb(100, 116, 139); font-family: arial, helvetica, sans-serif;\"></td>\r\n</tr>\r\n<tr>\r\n<td style=\"border: 1px solid rgb(100, 116, 139); font-family: arial, helvetica, sans-serif;\"></td>\r\n<td style=\"font-family: arial, helvetica, sans-serif; border: 1px solid rgb(100, 116, 139);\"><span style=\"font-size: 11pt;\"><span>LHKPN Tahun 2024</span></span></td>\r\n<td style=\"border: 1px solid rgb(100, 116, 139); font-family: arial, helvetica, sans-serif;\"></td>\r\n</tr>\r\n<tr>\r\n<td style=\"border: 1px solid rgb(100, 116, 139); font-family: arial, helvetica, sans-serif;\"><span style=\"font-size: 11pt;\">5.</span></td>\r\n<td style=\"border: 1px solid rgb(100, 116, 139); font-family: arial, helvetica, sans-serif;\"><span style=\"font-size: 11pt;\"><strong><span>Deputi Pemberdayaan Masyarakat</span></strong></span></td>\r\n<td style=\"border: 1px solid rgb(100, 116, 139); font-family: arial, helvetica, sans-serif;\"></td>\r\n</tr>\r\n<tr>\r\n<td style=\"border: 1px solid rgb(100, 116, 139); font-family: arial, helvetica, sans-serif;\"></td>\r\n<td style=\"border: 1px solid rgb(100, 116, 139); font-family: arial, helvetica, sans-serif;\"><span style=\"font-size: 11pt;\"><span>LHKPN Tahun 2025</span></span></td>\r\n<td style=\"border: 1px solid rgb(100, 116, 139); font-family: arial, helvetica, sans-serif;\"></td>\r\n</tr>\r\n<tr>\r\n<td style=\"border: 1px solid rgb(100, 116, 139); font-family: arial, helvetica, sans-serif;\">6.</td>\r\n<td style=\"font-family: arial, helvetica, sans-serif; border: 1px solid rgb(100, 116, 139);\"><strong><span style=\"font-size: 11pt;\">Deputi Pemberantasan</span></strong></td>\r\n<td style=\"border: 1px solid rgb(100, 116, 139); font-family: arial, helvetica, sans-serif; text-align: center;\"><a href=\"http://127.0.0.1:8000/storage/birokrasi-berkas/2026/birokrasi-berkas-1795202412-5ir1PS.pdf\" target=\"_blank\" rel=\"noopener noreferrer\" class=\"ppid-doc-link\">Lihat</a></td>\r\n</tr>\r\n<tr>\r\n<td style=\"border: 1px solid rgb(100, 116, 139); font-family: arial, helvetica, sans-serif;\">7.</td>\r\n<td style=\"font-family: arial, helvetica, sans-serif; border: 1px solid rgb(100, 116, 139);\"><strong><span style=\"font-size: 11pt;\"><span>Deputi Rehabilitasi</span></span></strong></td>\r\n<td style=\"border: 1px solid rgb(100, 116, 139); font-family: arial, helvetica, sans-serif;\"></td>\r\n</tr>\r\n<tr>\r\n<td style=\"border: 1px solid rgb(100, 116, 139); font-family: arial, helvetica, sans-serif;\"></td>\r\n<td style=\"border: 1px solid rgb(100, 116, 139); font-family: arial, helvetica, sans-serif;\"><span style=\"font-size: 11pt;\"><span>LHKPN Tahun 2025</span></span></td>\r\n<td style=\"border: 1px solid rgb(100, 116, 139); font-family: arial, helvetica, sans-serif;\"></td>\r\n</tr>\r\n<tr>\r\n<td style=\"border: 1px solid rgb(100, 116, 139); font-family: arial, helvetica, sans-serif;\"></td>\r\n<td style=\"font-family: arial, helvetica, sans-serif; border: 1px solid rgb(100, 116, 139);\"><span style=\"font-size: 11pt;\"><span>LHKPN Tahun 2024</span></span></td>\r\n<td style=\"border: 1px solid rgb(100, 116, 139); font-family: arial, helvetica, sans-serif;\"></td>\r\n</tr>\r\n<tr>\r\n<td style=\"border: 1px solid rgb(100, 116, 139); font-family: arial, helvetica, sans-serif;\"><span style=\"font-size: 11pt;\">8.</span></td>\r\n<td style=\"border: 1px solid rgb(100, 116, 139); font-family: arial, helvetica, sans-serif;\"><span style=\"font-size: 11pt;\"><strong><span>Deputi Hukum dan Kerjasama</span></strong></span></td>\r\n<td style=\"border: 1px solid rgb(100, 116, 139); font-family: arial, helvetica, sans-serif;\"></td>\r\n</tr>\r\n<tr>\r\n<td style=\"border: 1px solid rgb(100, 116, 139); font-family: arial, helvetica, sans-serif;\"></td>\r\n<td style=\"border: 1px solid rgb(100, 116, 139); font-family: arial, helvetica, sans-serif;\"><span style=\"font-size: 11pt;\"><span>LHKPN Tahun 2025</span></span></td>\r\n<td style=\"border: 1px solid rgb(100, 116, 139); font-family: arial, helvetica, sans-serif;\"></td>\r\n</tr>\r\n<tr>\r\n<td style=\"border: 1px solid rgb(100, 116, 139); font-family: arial, helvetica, sans-serif;\"></td>\r\n<td style=\"font-family: arial, helvetica, sans-serif; border: 1px solid rgb(100, 116, 139);\"><span style=\"font-size: 11pt;\">LHKPN Tahun 2024</span></td>\r\n<td style=\"border: 1px solid rgb(100, 116, 139); font-family: arial, helvetica, sans-serif;\"></td>\r\n</tr>\r\n</tbody>\r\n</table>', 'storage/unggulan/default/bnn-featured-1600x900-900x604.jpg', 'laporan', 'published', '2026-11-21 17:17:11', 1, '2026-11-20 19:19:23', '2026-11-21 17:17:29');
INSERT INTO `report_birokrasi` (`id`, `user_id`, `title`, `slug`, `excerpt`, `content`, `featured_image`, `jenis`, `status`, `published_at`, `views_count`, `created_at`, `updated_at`) VALUES (2, 29, 'Tesss', 'tesss', '\r\n\r\n Testt\r\n\r\n\r\n\r\nddadaadss\r\n', '<div class=\"birokrasi-accordion text-start mb-4\" contenteditable=\"false\">\r\n<div class=\"birokrasi-accordion-item is-open\">\r\n<div class=\"birokrasi-accordion-toggle\" role=\"button\" contenteditable=\"false\" tabindex=\"0\"><span class=\"birokrasi-accordion-icon\" contenteditable=\"false\"><i class=\"fa-solid fa-minus\"></i></span> <span class=\"birokrasi-accordion-tahun\" contenteditable=\"true\">Testt</span></div>\r\n<div class=\"birokrasi-accordion-panel\"><img src=\"/storage/lhkpn-poster/2026/lhkpn-1794749807-Z4GAOt.webp\" alt=\"1 1\" class=\"birokrasi-accordion-img\" loading=\"lazy\"></div>\r\n</div>\r\n</div>\r\n<p style=\"line-height: 1.15; margin: 0px;\">ddadaadss</p>\r\n<p style=\"line-height: 1.15; margin: 0;\"></p>', 'storage/unggulan/default/bnn-featured-1600x900-900x604.jpg', 'laporan', 'published', '2026-11-29 09:18:40', 2, '2026-11-29 09:18:40', '2026-11-29 14:38:20');

-- --------------------------------------------------------
-- Table structure for table `report_birokrasi_comments`
-- --------------------------------------------------------

DROP TABLE IF EXISTS `report_birokrasi_comments`;
CREATE TABLE `report_birokrasi_comments` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` bigint(20) DEFAULT NULL,
  `report_birokrasi_id` bigint(20) NOT NULL,
  `parent_id` bigint(20) DEFAULT NULL,
  `body` longtext NOT NULL,
  `is_approved` bigint(20) NOT NULL DEFAULT 0,
  `permission_status` varchar(255) NOT NULL DEFAULT 'pending',
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- Table structure for table `report_birokrasi_kategori`
-- --------------------------------------------------------

DROP TABLE IF EXISTS `report_birokrasi_kategori`;
CREATE TABLE `report_birokrasi_kategori` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `report_birokrasi_id` bigint(20) NOT NULL,
  `kategori` varchar(255) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table `report_birokrasi_kategori`

INSERT INTO `report_birokrasi_kategori` (`id`, `report_birokrasi_id`, `kategori`) VALUES (5, 1, 'laporan-lhkpn');
INSERT INTO `report_birokrasi_kategori` (`id`, `report_birokrasi_id`, `kategori`) VALUES (6, 2, 'evaluasi');
INSERT INTO `report_birokrasi_kategori` (`id`, `report_birokrasi_id`, `kategori`) VALUES (7, 2, 'zona-integritas');
INSERT INTO `report_birokrasi_kategori` (`id`, `report_birokrasi_id`, `kategori`) VALUES (8, 2, 'dokumen-pendukung');

-- --------------------------------------------------------
-- Table structure for table `roles`
-- --------------------------------------------------------

DROP TABLE IF EXISTS `roles`;
CREATE TABLE `roles` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table `roles`

INSERT INTO `roles` (`id`, `name`, `created_at`, `updated_at`) VALUES (1, 'user', '2026-10-04 08:41:54', '2026-10-04 08:41:54');
INSERT INTO `roles` (`id`, `name`, `created_at`, `updated_at`) VALUES (2, 'super_admin', '2026-10-11 16:54:55', '2026-10-11 16:54:55');
INSERT INTO `roles` (`id`, `name`, `created_at`, `updated_at`) VALUES (3, 'admin', '2026-10-11 16:54:55', '2026-10-11 16:54:55');

-- --------------------------------------------------------
-- Table structure for table `sessions`
-- --------------------------------------------------------

DROP TABLE IF EXISTS `sessions`;
CREATE TABLE `sessions` (
  `id` varchar(255) NOT NULL,
  `user_id` bigint(20) DEFAULT NULL,
  `ip_address` varchar(255) DEFAULT NULL,
  `user_agent` longtext DEFAULT NULL,
  `payload` longtext NOT NULL,
  `last_activity` bigint(20) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- Table structure for table `users`
-- --------------------------------------------------------

DROP TABLE IF EXISTS `users`;
CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `role_id` bigint(20) NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `phone` varchar(255) DEFAULT NULL,
  `email_verified_at` datetime DEFAULT NULL,
  `phone_verified_at` datetime DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `avatar` varchar(255) DEFAULT NULL,
  `is_active` bigint(20) NOT NULL DEFAULT 1,
  `remember_token` varchar(255) DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  `two_factor_secret` longtext DEFAULT NULL,
  `two_factor_recovery_codes` longtext DEFAULT NULL,
  `two_factor_confirmed_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table `users`

INSERT INTO `users` (`id`, `role_id`, `name`, `email`, `phone`, `email_verified_at`, `phone_verified_at`, `password`, `avatar`, `is_active`, `remember_token`, `created_at`, `updated_at`, `two_factor_secret`, `two_factor_recovery_codes`, `two_factor_confirmed_at`) VALUES (1, 1, 'Ahmad Tijani', 'ilhamm1979@gmail.com', NULL, '2026-10-13 07:08:02', NULL, '$2y$12$/yy/Ohk75wJXVlO.dXHPmeyKBjMJVaCi52XQR0Xxno7AknQKlTNNC', 'storage/avatars/avatar_1_1793166870.webp', 1, NULL, '2026-10-04 08:41:55', '2026-10-28 05:54:30', NULL, NULL, NULL);
INSERT INTO `users` (`id`, `role_id`, `name`, `email`, `phone`, `email_verified_at`, `phone_verified_at`, `password`, `avatar`, `is_active`, `remember_token`, `created_at`, `updated_at`, `two_factor_secret`, `two_factor_recovery_codes`, `two_factor_confirmed_at`) VALUES (11, 1, 'Mikhael Mangroove', 'cokimasukpenjara@gmail.com', NULL, '2026-10-13 01:16:49', NULL, '$2y$12$8LVwL1ssmAM7X.yaQ5uwCu/f3jcSCEYICaYcp/5iPxM5DzO2pAMZ2', NULL, 1, NULL, '2026-10-13 01:16:09', '2026-10-13 01:16:49', NULL, NULL, NULL);
INSERT INTO `users` (`id`, `role_id`, `name`, `email`, `phone`, `email_verified_at`, `phone_verified_at`, `password`, `avatar`, `is_active`, `remember_token`, `created_at`, `updated_at`, `two_factor_secret`, `two_factor_recovery_codes`, `two_factor_confirmed_at`) VALUES (12, 1, 'Qtaro Kujo', 'freejpgtopng6@gmail.com', NULL, '2026-10-13 01:53:30', NULL, '$2y$12$5HU4HpFbzGrIZx.M0/orCemIq5QsOJ1On8rmYSa0VKQmceewesh.C', 'storage/avatars/avatar_12_1793711135.jpg', 1, 'ohzWELusATIsamYJ8DP3nptMODUGnTpGlSyJQYw7FiKq8xlyieApa2qnCoGn', '2026-10-13 01:52:04', '2026-11-09 23:44:15', NULL, NULL, NULL);
INSERT INTO `users` (`id`, `role_id`, `name`, `email`, `phone`, `email_verified_at`, `phone_verified_at`, `password`, `avatar`, `is_active`, `remember_token`, `created_at`, `updated_at`, `two_factor_secret`, `two_factor_recovery_codes`, `two_factor_confirmed_at`) VALUES (13, 1, 'Natsuki Daniel', 'c030324062@mahasiswa.poliban.ac.id', NULL, '2026-10-14 00:04:35', NULL, '$2y$12$dwXXksFHkkJmxecSQCSzRuY4q/1m1MLRkRD6mpGN/Aqnhw6M3Mooa', 'storage/avatars/avatar_13_1791936432.webp', 1, NULL, '2026-10-14 00:04:01', '2026-10-14 00:07:12', NULL, NULL, NULL);
INSERT INTO `users` (`id`, `role_id`, `name`, `email`, `phone`, `email_verified_at`, `phone_verified_at`, `password`, `avatar`, `is_active`, `remember_token`, `created_at`, `updated_at`, `two_factor_secret`, `two_factor_recovery_codes`, `two_factor_confirmed_at`) VALUES (25, 2, 'Admin BNNK', 'freejpgtopng1@gmail.com', NULL, '2026-11-04 02:33:48', NULL, '$2y$12$/.fC4Ht3.WzSiWfFCyuZFuU17SKRg6o/v/hnp2phJjj5jc8FkDN3m', NULL, 1, 'auRv6esnaVFhIbSqtmwwMiSgqfTsuNKFV6sbliYMfdCh5jsDlC750xBVRbAr', '2026-10-21 03:52:12', '2026-11-07 19:57:50', NULL, NULL, NULL);
INSERT INTO `users` (`id`, `role_id`, `name`, `email`, `phone`, `email_verified_at`, `phone_verified_at`, `password`, `avatar`, `is_active`, `remember_token`, `created_at`, `updated_at`, `two_factor_secret`, `two_factor_recovery_codes`, `two_factor_confirmed_at`) VALUES (28, 1, 'Ujang Mamat', 'kuncijendela4@gmail.com', NULL, '2026-10-28 05:34:34', NULL, '$2y$12$iHXxs1sQziDWBUKJ9h0ZLOEHwQrvtZb9qowJrkRw3NkjWpidpHXGa', NULL, 1, NULL, '2026-10-28 05:34:34', '2026-10-28 05:34:34', NULL, NULL, NULL);
INSERT INTO `users` (`id`, `role_id`, `name`, `email`, `phone`, `email_verified_at`, `phone_verified_at`, `password`, `avatar`, `is_active`, `remember_token`, `created_at`, `updated_at`, `two_factor_secret`, `two_factor_recovery_codes`, `two_factor_confirmed_at`) VALUES (29, 3, 'Admin Konten BNNK', 'freejpgtopng2@gmail.com', NULL, '2026-11-07 18:17:51', NULL, '$2y$12$v5PNBKhpG615r/RUtw59yu/tbyA9IZlLi5msVys9mxzGzKuq6dbIu', NULL, 1, '2jTJDKkl3wnKEbgGcwqIKXgTJs6rih2UK8GrhH3M8oCMbkZ14Gcq8EjkYga5', '2026-10-21 03:52:12', '2026-11-07 18:25:20', NULL, NULL, NULL);

COMMIT;
