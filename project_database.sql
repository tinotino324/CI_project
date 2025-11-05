-- MariaDB dump 10.19  Distrib 10.4.32-MariaDB, for Linux (x86_64)
--
-- Host: localhost    Database: MyTask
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
-- Table structure for table `products`
--

DROP TABLE IF EXISTS `products`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `products` (
  `productID` int(11) NOT NULL AUTO_INCREMENT,
  `product_code` varchar(50) NOT NULL,
  `category_id` int(11) NOT NULL,
  `subcategory_id` int(11) NOT NULL,
  `product_name` varchar(100) DEFAULT NULL,
  `origin` varchar(50) DEFAULT NULL,
  `manufacture_date` date DEFAULT NULL,
  `expiry_date` date DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `price` decimal(10,2) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `category` varchar(250) DEFAULT NULL,
  `sub_category` varchar(250) DEFAULT NULL,
  `product_image` text DEFAULT NULL,
  PRIMARY KEY (`productID`),
  UNIQUE KEY `product_code` (`product_code`)
) ENGINE=InnoDB AUTO_INCREMENT=20 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `products`
--

LOCK TABLES `products` WRITE;
/*!40000 ALTER TABLE `products` DISABLE KEYS */;
INSERT INTO `products` VALUES (3,'Molestiae fugit et',0,0,'Rowan Garcia','Et cillum nulla even','1971-10-11','1983-04-01',NULL,921.00,'2025-09-02 15:20:02','Deserunt eiusmod ita','Do consectetur mini','Screenshot_from_2025-08-27_13-25-34.png'),(4,'Repellendus Ratione',0,0,'Tana Curry','Fuga Adipisci ipsam','1993-04-09','2008-11-02',NULL,638.00,'2025-09-02 15:44:05','Facilis sint eum vel','Eum sit aute tenetu','Screenshot_from_2025-08-28_15-39-46.png'),(5,'Soluta earum aut ali',0,0,'Caryn Lowe','Sed mollit rem eius','1970-07-22','1981-08-28',NULL,154.00,'2025-09-02 15:44:14','Autem ad quisquam la','Assumenda pariatur','Screenshot_from_2025-08-28_15-39-461.png'),(6,'Alias inventore dolo',0,0,'Vaughan Downs','Explicabo Et accusa','1980-12-16','2016-09-28',NULL,159.00,'2025-09-02 15:44:34','Reprehenderit proide','In obcaecati culpa e','Screenshot_from_2025-08-28_15-39-462.png'),(7,'Fugiat aliqua Nost',0,0,'Dana Daniels','In quam dolores occa','2021-11-22','2019-03-05',NULL,118.00,'2025-09-02 15:44:40','Et ipsa tempora eos','Nulla ullamco error','Screenshot_from_2025-08-28_15-39-463.png'),(8,'Sunt neque esse por',0,0,'Benjamin Leach','Sunt eos qui et ip','2001-05-23','1991-11-04',NULL,989.00,'2025-09-02 16:50:02','Voluptatem rerum qu','Ea quia inventore ab','Screenshot_from_2025-08-27_07-01-09.png'),(9,'New',0,0,'Fatima Miranda','Aute elit error tem','2007-08-22','1982-05-13',NULL,841.00,'2025-09-02 17:17:18','Optio optio ut in','Reiciendis animi la',NULL),(10,'New One',0,0,'Fatima Miranda','Aute elit error tem','2007-08-22','1982-05-13',NULL,841.00,'2025-09-02 17:17:28','Optio optio ut in','Reiciendis animi la','Screenshot_from_2025-08-28_15-39-464.png'),(11,'Est expedita rerum',0,0,'New Product','Debitis enim mollit','2006-01-18','1984-01-18',NULL,522.00,'2025-09-02 17:31:43','Animi omnis sint i','Omnis error nisi aut','Screenshot_from_2025-08-27_20-57-05.png'),(15,'Rem qui dolorem even',0,0,'Checking','Fugiat dicta et veli','2024-02-11','2005-03-30',NULL,280.00,'2025-09-02 17:35:15','Quasi ad aspernatur','Voluptatem enim nobi','Screenshot_from_2025-08-27_13-25-341.png'),(16,'In obcaecati laboris',0,0,'Demo Product','Sed eius autem est e','2007-05-22','1986-05-03',NULL,689.00,'2025-09-02 17:35:53','Ad dolorem voluptate','Minima mollit enim n','Screenshot_from_2025-08-26_21-23-49.png'),(17,'Ipsa consequat Ab',0,0,'Demo 1','Rem sint sequi in m','1974-02-10','1977-06-01',NULL,335.00,'2025-09-02 17:44:07','Exercitationem ea qu','Dolore sunt fugit',NULL),(18,'Beatae et molestiae',0,0,'Elmo Moody New','Aliquid distinctio','1996-12-19','1971-12-10',NULL,578.00,'2025-09-02 17:44:33','Culpa dolorem omnis','Dicta cum odit perfe',NULL),(19,'Tempore facilis non',0,0,'product One','Et proident eveniet','1997-11-25','1978-04-15',NULL,894.00,'2025-09-02 17:45:44','Ullamco dolor invent','Similique blanditiis','Screenshot_from_2025-08-27_13-25-342.png');
/*!40000 ALTER TABLE `products` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `users` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `username` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `otp_code` varchar(6) DEFAULT NULL,
  `otp_expiry` datetime DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `username` (`username`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=23 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `users`
--

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` VALUES (22,'Tinolin Jeba','tinolinjeba@gmail.com','$2y$10$r3qNqa3A1kAsBfxEE6740eeqix34SyI/adtmJg0Z3sVrtxLkQHsHe',NULL,NULL,'2025-09-02 17:43:13');
/*!40000 ALTER TABLE `users` ENABLE KEYS */;
UNLOCK TABLES;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2025-09-02 23:31:01
