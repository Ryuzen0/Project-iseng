/*
 Navicat Premium Data Transfer

 Source Server         : laravel_3
 Source Server Type    : MySQL
 Source Server Version : 80030 (8.0.30)
 Source Host           : localhost:3306
 Source Schema         : batara_panel

 Target Server Type    : MySQL
 Target Server Version : 80030 (8.0.30)
 File Encoding         : 65001

 Date: 15/06/2025 00:49:46
*/

SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

-- ----------------------------
-- Table structure for carousel
-- ----------------------------
DROP TABLE IF EXISTS `carousel`;
CREATE TABLE `carousel`  (
  `id_carousel` int NOT NULL,
  `img_carousel` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `label` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NULL DEFAULT NULL,
  `comment` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NULL DEFAULT NULL,
  PRIMARY KEY (`id_carousel`) USING BTREE
) ENGINE = InnoDB CHARACTER SET = utf8mb4 COLLATE = utf8mb4_0900_ai_ci ROW_FORMAT = Dynamic;

-- ----------------------------
-- Records of carousel
-- ----------------------------
INSERT INTO `carousel` VALUES (1, 'WhatsApp Image 2024-05-04 at 14.30.42_a1fb59c1.jpg', 'Panel 1', 'Ini adalah panel dengan motif yang bagus');
INSERT INTO `carousel` VALUES (2, 'WhatsApp Image 2024-05-04 at 13.56.24_8a823465.jpg', 'Panel 2', 'Panel dengan harga yang murah');
INSERT INTO `carousel` VALUES (3, 'WhatsApp Image 2024-05-04 at 14.04.07_1c241a18.jpg', 'Panel 3', 'Panel dengan Bahan yang kokoh');

-- ----------------------------
-- Table structure for product
-- ----------------------------
DROP TABLE IF EXISTS `product`;
CREATE TABLE `product`  (
  `id_product` int NOT NULL AUTO_INCREMENT,
  `card_title` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `img_product` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `deskripsi` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `harga_product` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  PRIMARY KEY (`id_product`) USING BTREE
) ENGINE = InnoDB AUTO_INCREMENT = 42 CHARACTER SET = utf8mb4 COLLATE = utf8mb4_0900_ai_ci ROW_FORMAT = Dynamic;

-- ----------------------------
-- Records of product
-- ----------------------------
INSERT INTO `product` VALUES (1, ' Roronoa Zoro Ashura LX Studio', 'sg-11134201-7rast-maie8z6kybfn3bresize_w450_nl (1).jpg', 'Figur ini menampilkan Roronoa Zoro dalam pose legendaris \"Ashura\" yang diukir dengan presisi tinggi—termasuk tiga pedang dan jubah berkibar.', 'Rp185.000');
INSERT INTO `product` VALUES (2, 'Gojo Satoru Suit Ver. – Figure Rukappu Jujutsu Kaisen', 'f2f25697-6f22-433d-893b-33421716fc43.jpg', 'Figure ini menampilkan Gojo Satoru dengan kostum jas (Suit Ver.) yang elegan, lengkap dengan efek medan energi “Infinity” di sekelilingnya.', 'Rp546.000');
INSERT INTO `product` VALUES (3, 'One Piece Vol.1–28 (Bookpaper Box Set)', 'id-11134207-7rbkb-mao9szc5e2yg51resize_w450_nl.jpg', 'Kotak lengkap berisi 28 volume pertama manga One Piece edisi bookpaper—edisi terjemahan lokal yang ringan dan mudah dibaca.', 'Rp39.150');
INSERT INTO `product` VALUES (4, 'One Piece Monkey D Luffy Gear 5 Battle Records Action Figure', 'sg-11134201-7raul-ma21ploemuc6a4@resize_w450_nl.WEBP', 'Ukuran Figure : 20CM', 'Rp58.500');
INSERT INTO `product` VALUES (5, 'Gantungan HP & Kunci Jujutsu Kaisen', 'ganci.jpg', 'Gantungan multifungsi—bisa digantungkan di ponsel maupun kunci—menampilkan karakter dari Jujutsu Kaisen dalam bentuk desain full-colour print. Terbuat dari acrylic tebal (~2 mm), ringan namun kokoh, dan dilengkapi strap nylon. ', 'Rp12.800');
INSERT INTO `product` VALUES (6, 'One Piece Action Figure Luffy Nami Zoro Roronoa 15cm', 'id-11134207-7rbk8-m70prv6ffiqv48@resize_w450_nl.WEBP', 'Ukuran Figure : +-15CM', 'Rp68.000');
INSERT INTO `product` VALUES (7, 'Action Figure Spy x Family Anya Cosplay Luffy 2 Gear One Piece Statue', 'sg-11134201-7rfff-m9o7wla30m6xa3@resize_w450_nl.webp', 'Ukuran Figure : 9CM', 'Rp77.050');
INSERT INTO `product` VALUES (8, 'One Piece Zoro Enma Haki Itoryu Action Figure Koleksi', 'id-11134207-7r98p-lqlc0ribcgn999@resize_w450_nl.WEBP', 'Ukuran Figure : +- 21cm', 'Rp78.000');
INSERT INTO `product` VALUES (9, 'Action Figure Anime One Piece Roronoa Zoro Sanji', '3cb6861ddd9df7c281825183273d5ef3@resize_w450_nl.WEBP', 'Zoro 15 Cm\r\nSanji 17 Cm', 'Rp102.500');
INSERT INTO `product` VALUES (10, 'Action Figure Roronoa Zoro Tatsumaki Battle Effect Sanzen Sekai Anime Pajangan', 'id-11134207-7quky-ljw7698zglancc@resize_w450_nl.WEBP', 'Ukuran Figure: 18cm (Full + pedang 24cm)', 'Rp98.000');
INSERT INTO `product` VALUES (11, 'One Piece Action Figure Jinbei Brook Shanks Luffy Eustass Yamato Wcf', 'id-11134207-7r98w-lxxh41ytxlpmbc@resize_w450_nl.WEBP', 'Ukuran Figure : 11 - 13CM', 'Rp120.000');
INSERT INTO `product` VALUES (12, 'One Piece Action Figure Zoro Roronoa Ghost Back White Dapat 3 Kepala Three Heads Anime Pajangan', 'id-11134207-7rasf-m5f6l88pkade9b@resize_w450_nl.WEBP', 'Ukuran Figure : 24cm', 'Rp108.000');
INSERT INTO `product` VALUES (13, 'Dragon Ball Action Figure Vegeto 41cm Super Saiyan SS3 Pajangan Koleksi', 'id-11134207-7r991-luvlr02fq1n4e5@resize_w450_nl.WEBP', 'Ukuran Figure : 41cm', 'Rp240.000');
INSERT INTO `product` VALUES (14, 'Figure Velociraptor Blue Dino Dinosaurus PVC 30x6.5x17cm', 'id-11134207-7rask-m23b2rq60jd57f@resize_w450_nl.WEBP', 'Ukuran : 30 x 6.5 x 17cm', 'Rp110.000');
INSERT INTO `product` VALUES (15, 'Figure Mainan Dinosaurus Ceratosaurus T Rex', 'id-11134207-7rbk5-m655l0nadpsj89@resize_w450_nl.WEBP', 'Ukuran : 30 x 9 x 11cm', 'Rp110.000');
INSERT INTO `product` VALUES (16, 'Jurassic Dinosaurus King Sea Mosasaurus Action Figures Dinosaur World', '11c4501618b31b19e684d78b1d09ae6a@resize_w450_nl.WEBP', 'Ukuran 34 Cm jumbo', 'Rp84.500');
INSERT INTO `product` VALUES (17, 'Action Figure MONSTER GODZILLA ', '2c5203a40d3ded94cf03aa1e699bddd7@resize_w450_nl.WEBP', 'Tinggi 17 Cm\r\nPanjang 30 Cm \r\nArtikulasi tangan, ekor dan kaki', 'Rp76.500');
INSERT INTO `product` VALUES (18, 'Pajangan Action Figure Anime One Piece Luffy Gear 4', 'id-11134207-7rbk2-m8udikzryy5a8b@resize_w450_nl.WEBP', 'produk material : PVC\r\n\r\ntinggi produk : 17cm', 'Rp139.500');
INSERT INTO `product` VALUES (19, 'Pajangan Action Figure Anime One Piece Zoro Pvc Berkualitas', '850b0472b69fc47387e439889d2214dc@resize_w450_nl.WEBP', 'Bahan Produk: PVC\r\n\r\nKemasan Produk: Kotak Warna \r\n\r\nUkuran dari pijakan sampai tangan 15cm', 'Rp144.500');
INSERT INTO `product` VALUES (20, 'Action Figure Kimetsu No Yaiba Kibutsuji Muzan 1/6 Resin Demon Slayer', 'id-11134207-7ras8-m48ac33bgtim9a@resize_w450_nl.WEBP', 'Ukuran Tinggi Figure Jumbo 28Cm di ukur bersama base\r\nMaterial PVC', 'Rp145.000');

-- ----------------------------
-- Table structure for users
-- ----------------------------
DROP TABLE IF EXISTS `users`;
CREATE TABLE `users`  (
  `id` int NOT NULL AUTO_INCREMENT,
  `username` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NULL DEFAULT NULL,
  `email` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NULL DEFAULT NULL,
  `password` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NULL DEFAULT NULL,
  `created_at` date NULL DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE = InnoDB AUTO_INCREMENT = 3 CHARACTER SET = utf8mb4 COLLATE = utf8mb4_0900_ai_ci ROW_FORMAT = Dynamic;

-- ----------------------------
-- Records of users
-- ----------------------------
INSERT INTO `users` VALUES (1, 'tommy', 'tommysatrio36@gmail.com', '$2y$10$P.dc7DeosOFRYpBGoCYO6uf7T9KnV3Kcv.7c8ycLNdHh2lxwwWr7.', '2025-06-14');
INSERT INTO `users` VALUES (2, 'superadmin', 'admin@gmail.com', '$2y$10$M.kIpIjKvvY/5qHLH5bQheajMkFL3Ku8LeJ9T.pOF7Uvt2kYzEreS', '2025-06-14');

SET FOREIGN_KEY_CHECKS = 1;
