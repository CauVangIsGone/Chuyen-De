-- MariaDB dump 10.19  Distrib 10.4.32-MariaDB, for Win64 (AMD64)
--
-- Host: localhost    Database: bakery
-- ------------------------------------------------------
-- Server version	10.4.32-MariaDB

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;

--
-- Table structure for table `category`
--

DROP TABLE IF EXISTS `category`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `category` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(100) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `category`
--

LOCK TABLES `category` WRITE;
/*!40000 ALTER TABLE `category` DISABLE KEYS */;
INSERT INTO `category` VALUES (1,'Choux'),(2,'Eclair'),(3,'Tart'),(4,'Cookies'),(5,'Puff'),(6,'Drinks');
/*!40000 ALTER TABLE `category` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `feedback`
--

DROP TABLE IF EXISTS `feedback`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `feedback` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `firstname` varchar(30) DEFAULT NULL,
  `lastname` varchar(30) DEFAULT NULL,
  `email` varchar(250) DEFAULT NULL,
  `phone_number` varchar(20) DEFAULT NULL,
  `subject_name` varchar(350) DEFAULT NULL,
  `note` varchar(1000) DEFAULT NULL,
  `status` int(11) DEFAULT 0,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `feedback`
--

LOCK TABLES `feedback` WRITE;
/*!40000 ALTER TABLE `feedback` DISABLE KEYS */;
INSERT INTO `feedback` VALUES (1,'Hai','Duong Danh','123@gmail.com','0914581269','review',' ádfasdfgasdf',0,'2024-04-20 01:10:38','2024-04-20 01:10:38'),(3,'Hai','1234','123@gmail.com','091','review',' 12345',0,'2024-04-23 14:43:36','2024-04-23 14:43:36');
/*!40000 ALTER TABLE `feedback` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `gallery`
--

DROP TABLE IF EXISTS `gallery`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `gallery` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `product_id` int(11) DEFAULT NULL,
  `thumbnail` varchar(500) DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `product_id` (`product_id`),
  CONSTRAINT `gallery_ibfk_1` FOREIGN KEY (`product_id`) REFERENCES `product` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `gallery`
--

LOCK TABLES `gallery` WRITE;
/*!40000 ALTER TABLE `gallery` DISABLE KEYS */;
/*!40000 ALTER TABLE `gallery` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `news`
--

DROP TABLE IF EXISTS `news`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `news` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `title` varchar(250) DEFAULT NULL,
  `href_param` varchar(250) DEFAULT NULL,
  `thumbnail` varchar(500) DEFAULT NULL,
  `content` text DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `news`
--

LOCK TABLES `news` WRITE;
/*!40000 ALTER TABLE `news` DISABLE KEYS */;
/*!40000 ALTER TABLE `news` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `order_details`
--

DROP TABLE IF EXISTS `order_details`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `order_details` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `order_id` int(11) DEFAULT NULL,
  `product_id` int(11) DEFAULT NULL,
  `price` int(11) DEFAULT NULL,
  `num` int(11) DEFAULT NULL,
  `total_money` int(11) DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `product_id` (`product_id`),
  KEY `order_id` (`order_id`),
  CONSTRAINT `order_details_ibfk_1` FOREIGN KEY (`product_id`) REFERENCES `product` (`id`),
  CONSTRAINT `order_details_ibfk_2` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=26 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `order_details`
--

LOCK TABLES `order_details` WRITE;
/*!40000 ALTER TABLE `order_details` DISABLE KEYS */;
INSERT INTO `order_details` VALUES (9,11,17,40000,3,120000),(10,11,18,35000,1,35000),(11,11,19,35000,2,70000),(12,12,3,25000,1,25000),(13,13,1,20000,1,20000),(14,14,5,26000,1,26000),(17,16,1,20000,1,20000),(18,17,6,32000,3,156000),(19,17,7,32000,1,156000),(20,17,30,28000,1,156000),(21,18,1,20000,1,20000),(22,19,16,37000,2,74000),(23,20,1,20000,1,20000),(24,21,1,20000,2,69000),(25,21,4,29000,1,69000);
/*!40000 ALTER TABLE `order_details` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `orders`
--

DROP TABLE IF EXISTS `orders`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `orders` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) DEFAULT NULL,
  `fullname` varchar(50) DEFAULT NULL,
  `email` varchar(150) DEFAULT NULL,
  `phone_number` varchar(20) DEFAULT NULL,
  `address` varchar(200) DEFAULT NULL,
  `note` varchar(1000) DEFAULT NULL,
  `order_date` datetime DEFAULT NULL,
  `status` varchar(50) DEFAULT NULL,
  `total_money` int(11) DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `user_id` (`user_id`),
  CONSTRAINT `orders_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `user` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=22 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `orders`
--

LOCK TABLES `orders` WRITE;
/*!40000 ALTER TABLE `orders` DISABLE KEYS */;
INSERT INTO `orders` VALUES (11,2,'usertest','123@gmail.com','09','sth','','2024-04-20 10:20:36','Shipping',225000),(12,2,'usertest','123@gmail.com','09','sth','','2024-04-20 11:05:56','pending',25000),(13,2,'usertest','123@gmail.com','09','sth','123','2024-04-20 11:07:20','pending',20000),(14,2,'usertest','123@gmail.com','09','sth','123','2023-04-30 11:09:29','pending',26000),(16,NULL,'test120424','123@gmail.com','09','sth','1','2024-04-20 11:43:34','Pending',20000),(17,4,'test','test@gmail.com','09','hanoi1','','2024-03-20 14:41:02','Pending',156000),(18,4,'test','test@gmail.com','09','hanoi1','','2024-04-23 14:42:23','Pending',20000),(19,5,'2304','123@gmail.com','09','hanoi1','123','2024-04-23 22:51:36','Pending',74000),(20,2,'usertest','123@gmail.com','091','sth','','2024-04-24 08:26:58','Pending',20000),(21,6,'user2404','123@gmail.com','0914581269','hanoi1','','2024-04-24 09:47:52','Pending',69000);
/*!40000 ALTER TABLE `orders` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `product`
--

DROP TABLE IF EXISTS `product`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `product` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `category_id` int(11) DEFAULT NULL,
  `title` varchar(250) DEFAULT NULL,
  `price` int(11) DEFAULT NULL,
  `discount` int(11) DEFAULT NULL,
  `thumbnail` varchar(500) DEFAULT NULL,
  `description` longtext DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  `deleted` int(11) DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `category_id` (`category_id`),
  CONSTRAINT `product_ibfk_1` FOREIGN KEY (`category_id`) REFERENCES `category` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=35 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `product`
--

LOCK TABLES `product` WRITE;
/*!40000 ALTER TABLE `product` DISABLE KEYS */;
INSERT INTO `product` VALUES (1,1,'Choux Basic',25000,20000,'https://handletheheat.com/wp-content/uploads/2014/09/How-to-Make-Eclairs-SQUARE.jpg',' ','2024-04-20 00:52:56','2024-04-23 14:45:57',NULL),(2,4,'Cookies Basic',30000,25000,'https://www.eatingwell.com/thmb/ShRWIxbTEC5S_zi0UBAMex6fcCk=/1500x0/filters:no_upscale():max_bytes(150000):strip_icc()/AppleTurnovers-Beauty-01-d37f9e295a334b3084574a099531086a.jpg','Cookies Basic ','2024-04-20 01:25:48','2024-04-20 01:25:48',NULL),(3,1,'Choux Cream',30000,25000,'https://www.abakingjourney.com/wp-content/uploads/2019/08/Choux-a-la-Creme-Feature2.jpg','Choux Cream','2024-04-20 01:25:48','2024-04-20 01:25:48',NULL),(4,1,'Choux Cream Premium',35000,29000,'https://takestwoeggs.com/wp-content/uploads/2021/09/Vanilla-Cream-Puffs-Choux-Au-Craquelin-TakesTwoEggs-Final-SQ.jpg','Choux Cream Premium','2024-04-20 01:25:48','2024-04-20 01:25:48',NULL),(5,1,'Choux Cream Choco',33000,26000,'https://www.abakingjourney.com/wp-content/uploads/2022/12/Chocolate-Choux_Feature.jpg','Choux Cream Choco ','2024-04-20 01:25:48','2024-04-20 08:43:55',NULL),(6,1,'Choux Caramel Choco',38000,32000,'https://images.immediate.co.uk/production/volatile/sites/30/2020/08/double-chocolate-profiteroles-with-salted-caramel-cream-202c2d7.jpg','Choux Caramel Choco','2024-04-20 01:25:48','2024-04-20 01:25:48',NULL),(7,1,'Choux Vanilla',38000,32000,'https://weebirdiecafe.files.wordpress.com/2014/05/p1070322-640x481.jpg','Choux Vanilla ','2024-04-20 01:25:48','2024-04-20 01:25:48',NULL),(8,2,'Eclair Basic',25000,23000,'https://i0.wp.com/eclairalicious.com/wp-content/uploads/2022/08/Eclairs_Main138-1.jpg?fit=1280%2C853&ssl=1','Eclair Basic ','2024-04-20 01:25:48','2024-04-20 01:25:48',NULL),(9,2,'Eclair Pearl',28000,24000,'https://levicechocolat.com/cdn/shop/products/eclait_vainilla_web.jpg?v=1677372982','Eclair Pearl ','2024-04-20 01:25:48','2024-04-20 01:25:48',NULL),(10,2,'Eclair Rasberry',28000,24000,'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcSfvbWdQNX4AUQW39v_Bkm-QK7YKqMGGZ6VB2ZN6cyZMQ&s','Eclair Rasberry ','2024-04-20 01:25:48','2024-04-20 01:25:48',NULL),(11,2,'Eclair Choco',30000,26000,'https://bakefromscratch.com/wp-content/uploads/2019/06/Eclairs175JBfull-1.jpg','Eclair Choco ','2024-04-20 01:25:48','2024-04-20 01:25:48',NULL),(12,2,'Eclair Strawberry',30000,26000,'https://lilacake.com/wp-content/uploads/2023/03/44-1-1.webp','Eclair Strawberry ','2024-04-20 01:25:48','2024-04-20 01:25:48',NULL),(13,2,'Eclair Classic',30000,26000,'https://parade.com/.image/t_share/MTkwNTgxNDc1ODQwOTYwMzgw/eclairs-au-chocolat.jpg','Eclair Classic ','2024-04-20 01:25:48','2024-04-20 01:25:48',NULL),(14,3,'Tart Basic',35000,31000,'https://hawonkoo.vn/medias/hwks1/images/2023/07/cach-lam-banh-tart-trung-bang-noi-chien-khong-dau-4.jpg','Tart Basic ','2024-04-20 01:25:48','2024-04-20 01:25:48',NULL),(15,3,'Tart Coconut ',33000,27000,'https://cdn.tgdd.vn/Files/2022/08/16/1456539/chia-se-cach-lam-tart-dua-gion-ngon-ai-an-cung-thich-202208160818049309.jpg','Tart Coconut ','2024-04-20 01:25:48','2024-04-20 01:25:48',NULL),(16,3,'Tart Strawberry ',44000,37000,'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcTd2NPKB6Nw3vXB_usDMSgYEWCmSHmSPg4_ae_A1M9U42qLIVaC4oyfp482_6ZJ7_mD3yc&usqp=CAU','Tart Strawberry ','2024-04-20 01:25:48','2024-04-20 01:25:48',NULL),(17,3,'Tart Blueberry ',43000,40000,'https://www.marthastewart.com/thmb/PPmYrYhgsbmV7TqcIQlH3auwQ08=/1500x0/filters:no_upscale():max_bytes(150000):strip_icc()/24edf12_e20_vert-24e56b4a5f754b54b875393389845ef7-horiz-9bd9d0154db947e3b7020a7d6199c77a.jpg','Tart Blueberry ','2024-04-20 01:25:48','2024-04-20 01:25:48',NULL),(18,3,'Tart Apple ',39000,35000,'https://images.immediate.co.uk/production/volatile/sites/30/2022/08/French-apple-tart-ffb6034.jpg?resize=768,574','Tart Apple ','2024-04-20 01:25:48','2024-04-20 01:25:48',NULL),(19,3,'Tart Matcha ',39000,35000,'https://tannhathuong.com/wp-content/uploads/2017/03/de-tart-banh-cookie-7.jpg','Tart Matcha ','2024-04-20 01:25:48','2024-04-20 01:25:48',NULL),(20,4,'Cookies Choco Chip ',28000,24000,'https://handletheheat.com/wp-content/uploads/2020/10/BAKERY-STYLE-CHOCOLATE-CHIP-COOKIES-9-637x637-1.jpg','Cookies Choco Chip ','2024-04-20 01:25:48','2024-04-20 01:25:48',NULL),(21,4,'Cookies Choco  ',28000,25000,'https://www.allrecipes.com/thmb/VVh4OIrz1M_EYHqj34kaLG0_R_U=/1500x0/filters:no_upscale():max_bytes(150000):strip_icc()/6225714-chewy-chocolate-cookies-LauraElizabeth-1x1-1-2000-ef2c786b53934b73914ffa9d695a8bd2.jpg','Cookies Choco  ','2024-04-20 01:25:48','2024-04-20 01:25:48',NULL),(22,4,'Cookies Mint ',28000,26000,'https://butterwithasideofbread.com/wp-content/uploads/2019/11/Mint-Chocolate-Chip-Pudding-cookies-34-500x500.jpg','Cookies Mint ','2024-04-20 01:25:48','2024-04-20 01:25:48',NULL),(23,4,'Cookies Strawberry ',28000,27000,'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcTyRWQv_ukbOe5zIhsrcq1lYCQuhp5CcHxFeaspiXVJZPq4QUFzNvnP_8tbZt7TjhcI7lk&usqp=CAU','Cookies Strawberry ','2024-04-20 01:25:48','2024-04-20 01:25:48',NULL),(24,5,'Puff Apple ',38000,31000,'https://www.eatingwell.com/thmb/ShRWIxbTEC5S_zi0UBAMex6fcCk=/1500x0/filters:no_upscale():max_bytes(150000):strip_icc()/AppleTurnovers-Beauty-01-d37f9e295a334b3084574a099531086a.jpg','Puff Apple','2024-04-20 01:25:48','2024-04-20 01:25:48',NULL),(25,5,'Puff Egg ',38000,33000,'https://img.buzzfeed.com/thumbnailer-prod-us-east-1/fc7068ad8096421e8ce04e9e3dcc4fbd/BFV37839_PuffPastryBreafkastCups_FB1080SQ.jpg','Puff Egg','2024-04-20 01:25:48','2024-04-20 01:25:48',NULL),(26,5,'Puff Strawberry ',35000,30000,'https://assets.ayobandung.com/crop/0x0:0x0/750x500/webp/photo/2023/07/03/Strawberry-puff-pastry-617038677.jpeg','Puff Strawberry','2024-04-20 01:25:48','2024-04-20 01:25:48',NULL),(27,5,'Puff Ham Cheese ',45000,40000,'https://basilandbubbly.com/wp-content/uploads/2020/12/ham-and-cheese-puff-pastry-20.jpg','Puff Ham Cheese&nbsp; ','2024-04-20 01:25:48','2024-04-20 08:47:57',NULL),(28,5,'Puff Choco ',35000,30000,'https://www.marcellinaincucina.com/wp-content/uploads/2022/04/chocolate-pastry-puffs-5-2-480x270.jpg','Puff Choco&nbsp; ','2024-04-20 01:25:48','2024-04-20 08:47:13',NULL),(29,6,'Milk Tea ',32000,26000,'https://assets.epicurious.com/photos/5953ca064919e41593325d97/1:1/w_2560%2Cc_limit/bubble_tea_recipe_062817.jpg','Milk Tea&nbsp; ','2024-04-20 01:25:48','2024-04-20 08:45:42',NULL),(30,6,'Milk Tea Caramel ',34000,28000,'https://images.onlymyhealth.com/imported/images/2023/February/27_Feb_2023/main-benefits-of-bubble-tea.jpg','Milk Tea Caramel','2024-04-20 01:25:48','2024-04-20 01:25:48',NULL),(31,6,'Milk Tea Oolong ',32000,28000,'https://thymeforflavor.com/wp-content/uploads/2022/09/feature-1-oolong-milk-tea.jpg','Milk Tea Oolong','2024-04-20 01:25:48','2024-04-20 01:25:48',NULL),(32,6,'Milk Tea Matcha',32000,29000,'https://greenheartlove.com/wp-content/uploads/2023/05/matcha-boba-tea-5.jpg','Milk Tea Matcha ','2024-04-20 01:25:48','2024-04-20 08:46:39',NULL),(33,6,'Orange Juice ',25000,23000,'https://healthmylifestyle.com/wp-content/uploads/2023/01/Fresh-squeezed-orange-juice-featured.jpg','Orange Juice ','2024-04-20 01:25:48','2024-04-20 01:25:48',NULL);
/*!40000 ALTER TABLE `product` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `role`
--

DROP TABLE IF EXISTS `role`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `role` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(20) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `role`
--

LOCK TABLES `role` WRITE;
/*!40000 ALTER TABLE `role` DISABLE KEYS */;
INSERT INTO `role` VALUES (1,'Admin'),(2,'User');
/*!40000 ALTER TABLE `role` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `tokens`
--

DROP TABLE IF EXISTS `tokens`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `tokens` (
  `user_id` int(11) NOT NULL,
  `token` varchar(32) NOT NULL,
  `created_at` datetime DEFAULT NULL,
  PRIMARY KEY (`user_id`,`token`),
  CONSTRAINT `tokens_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `user` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `tokens`
--

LOCK TABLES `tokens` WRITE;
/*!40000 ALTER TABLE `tokens` DISABLE KEYS */;
/*!40000 ALTER TABLE `tokens` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `user`
--

DROP TABLE IF EXISTS `user`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `user` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(50) DEFAULT NULL,
  `email` varchar(150) DEFAULT NULL,
  `phone_number` varchar(20) DEFAULT NULL,
  `address` varchar(200) DEFAULT NULL,
  `password` varchar(32) DEFAULT NULL,
  `role_id` int(11) DEFAULT 2,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  `deleted` int(11) DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `role_id` (`role_id`),
  CONSTRAINT `user_ibfk_1` FOREIGN KEY (`role_id`) REFERENCES `role` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `user`
--

LOCK TABLES `user` WRITE;
/*!40000 ALTER TABLE `user` DISABLE KEYS */;
INSERT INTO `user` VALUES (1,'Duong Danh Hai','ddh@gmail.com','0914581269','sth','1',1,'2024-04-01 00:55:10','2024-04-23 14:50:22',NULL),(2,'usertest','123@gmail.com','091','sth','123',2,'2024-04-20 00:56:28','2024-04-22 22:27:32',NULL),(3,'admin','ddh@gmail.com','0914581269','sth','1',1,'2024-04-01 00:55:10','2024-04-23 14:59:42',NULL),(4,'test','test@gmail.com','09','hanoi1','1',2,'2024-04-23 14:38:44','2024-04-23 14:44:06',NULL),(5,'2304','123@gmail.com','09','hanoi1','1',2,'2024-04-23 22:50:59','2024-04-23 22:50:59',NULL),(6,'user2404','123@gmail.com','0914581269','hanoi','123',2,'2024-04-24 09:46:24','2024-04-24 09:49:33',NULL);
/*!40000 ALTER TABLE `user` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Dumping routines for database 'bakery'
--
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed
