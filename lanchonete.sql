-- MySQL dump 10.13  Distrib 8.0.43, for Win64 (x86_64)
--
-- Host: 127.0.0.1    Database: lanchonete
-- ------------------------------------------------------
-- Server version	5.5.5-10.4.32-MariaDB

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!50503 SET NAMES utf8 */;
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
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `products` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(120) NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `image_url` varchar(255) DEFAULT NULL,
  `category` enum('doce','salgado','bebida') NOT NULL DEFAULT 'salgado',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=27 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `products`
--

LOCK TABLES `products` WRITE;
/*!40000 ALTER TABLE `products` DISABLE KEYS */;
INSERT INTO `products` VALUES (2,'Pão de Queijo',4.00,'https://lirp.cdn-website.com/b1b2b34b/dms3rep/multi/opt/pao-de-queijo-640w.png','salgado','2025-08-22 19:52:18'),(5,'Refrigerante Lata',6.00,'https://alloydeliveryimages.s3.sa-east-1.amazonaws.com/item_images/11542/669add5769e6e2x9g4.webp','bebida','2025-08-22 19:52:18'),(6,'risoli',5.00,'https://i.ytimg.com/vi/T2zk4C4G1xk/maxresdefault.jpg','salgado','2025-08-22 23:39:58'),(7,'Esfiha',4.50,'https://s2-receitas.glbimg.com/LTbh815cCJmCKarL0BrX0iqDpkQ=/1366x0/filters:format(jpeg)/https://i.s3.glbimg.com/v1/AUTH_1f540e0b94d8437dbbc39d567a1dee68/internal_photos/bs/2025/6/i/z2mrzpRXSuGOzSUMEjyg/esfiha-de-carne-moida-receita.jpg','salgado','2025-08-25 22:29:25'),(8,'Bala',0.75,'https://tse2.mm.bing.net/th/id/OIP.XUlvFvt82rUQEcC_2LEn4wHaHa?cb=thfc1&rs=1&pid=ImgDetMain&o=7&rm=3','doce','2025-08-25 23:02:25'),(10,'Suco',4.00,'https://tse2.mm.bing.net/th/id/OIP.ne4x-LuNrvY38nILEkLJiAHaJL?cb=thfc1&rs=1&pid=ImgDetMain&o=7&rm=3','bebida','2025-08-25 23:09:03'),(11,'Coxinha',5.50,'https://img.freepik.com/fotos-premium/coxinha-tradicional-petisco-brasileiro-recheado-com-frango-e-frito-isolado-no-fundo-branco_222945-40.jpg?w=2000','salgado','2025-08-25 23:09:54'),(12,'Brigadeiro',4.50,'https://tse3.mm.bing.net/th/id/OIP.8YmAua5pd7YyYCr4x-hrIgHaHa?cb=thfc1&rs=1&pid=ImgDetMain&o=7&rm=3','doce','2025-08-25 23:11:38'),(13,'Sonho',5.00,'https://tse4.mm.bing.net/th/id/OIP.t2oKi-Us4n8q1iAPwZbrcQHaE8?cb=thfc1&rs=1&pid=ImgDetMain&o=7&rm=3','doce','2025-08-25 23:12:36'),(14,'Bom bom',2.50,'https://i.pinimg.com/originals/c2/5f/97/c25f9758374c830e202b0802720dc8c7.jpg','doce','2025-08-25 23:13:23'),(15,'Chiclete trident',3.00,'https://tse3.mm.bing.net/th/id/OIP.GfGjze2GBq56zT4vhnKoogHaHa?cb=thfc1&rs=1&pid=ImgDetMain&o=7&rm=3','doce','2025-08-25 23:14:24'),(16,'Enrolado presunto e queijo',5.50,'https://images.tcdn.com.br/img/img_prod/673450/enroladinho_queijo_e_presunto_250_gramas_7287_1_2fb38ec715cf85ddd070451da458465d.jpg','salgado','2025-08-25 23:17:00'),(18,'Canudinho doce de leite',2.00,'https://tse1.mm.bing.net/th/id/OIP.2YQUMyyCb9JiiRf2hc9QYAHaEK?cb=thfc1&rs=1&pid=ImgDetMain&o=7&rm=3','doce','2025-08-25 23:20:47'),(21,'Empadinha',5.50,'https://tse4.mm.bing.net/th/id/OIP.BAnfVPDqXqhJmJChbqap7QHaE8?cb=thfc1&rs=1&pid=ImgDetMain&o=7&rm=3','salgado','2025-08-25 23:22:52'),(24,'Água Mineral 500ml',3.50,'https://http2.mlstatic.com/D_NQ_NP_919776-MLU76766016139_062024-O.webp','bebida','2025-08-27 20:26:49'),(25,'Chocolate Quente',5.00,'https://www.lupel.com.br/wp-content/uploads/2023/07/Copo-Termico-De-Isopor-180ml-C-20-Unid-Totalplast.webp','bebida','2025-08-27 20:27:14'),(26,'Vitamina Frutas Vermelhas',6.00,'https://vitat.com.br/receitas/images/recipeshandler.jpg?id=7203&tipo=r&default=s&ims=fit-in/414x275/filters:quality(60)','bebida','2025-08-27 20:28:21');
/*!40000 ALTER TABLE `products` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `sale_items`
--

DROP TABLE IF EXISTS `sale_items`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `sale_items` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `sale_id` int(11) NOT NULL,
  `product_id` int(11) DEFAULT NULL,
  `product_name` varchar(120) NOT NULL,
  `quantity` int(11) NOT NULL,
  `unit_price` decimal(10,2) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `sale_id` (`sale_id`),
  KEY `product_id` (`product_id`),
  CONSTRAINT `sale_items_ibfk_1` FOREIGN KEY (`sale_id`) REFERENCES `sales` (`id`),
  CONSTRAINT `sale_items_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=12 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `sale_items`
--

LOCK TABLES `sale_items` WRITE;
/*!40000 ALTER TABLE `sale_items` DISABLE KEYS */;
INSERT INTO `sale_items` VALUES (3,6,NULL,'Agua  600ml',1,3.25),(4,7,21,'Empadinha',1,5.50),(5,8,18,'Canudinho doce de leite',2,2.00),(6,8,16,'Enrolado presunto e queijo',1,5.50),(7,8,15,'Chiclete trident',3,3.00),(8,9,8,'Bala',2,0.75),(9,9,6,'risoli',1,5.00),(10,9,10,'Suco',3,4.00),(11,10,21,'Empadinha',1,5.50);
/*!40000 ALTER TABLE `sale_items` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `sales`
--

DROP TABLE IF EXISTS `sales`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `sales` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) NOT NULL,
  `total` decimal(10,2) NOT NULL,
  `payment_method` enum('credit_card','cash') NOT NULL,
  `cash_given` decimal(10,2) DEFAULT NULL,
  `change_amount` decimal(10,2) DEFAULT NULL,
  `created_at` datetime NOT NULL,
  PRIMARY KEY (`id`),
  KEY `user_id` (`user_id`),
  CONSTRAINT `sales_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `sales`
--

LOCK TABLES `sales` WRITE;
/*!40000 ALTER TABLE `sales` DISABLE KEYS */;
INSERT INTO `sales` VALUES (1,3,6.00,'cash',7.00,1.00,'2025-08-22 16:54:06'),(2,4,10.00,'cash',11.00,1.00,'2025-08-22 20:37:37'),(3,5,34.00,'cash',35.00,1.00,'2025-08-25 19:26:29'),(4,3,5.50,'cash',6.00,0.50,'2025-08-26 13:15:38'),(5,3,2.00,'credit_card',NULL,NULL,'2025-08-26 13:22:33'),(6,3,3.25,'credit_card',NULL,NULL,'2025-08-26 13:35:22'),(7,1,5.50,'credit_card',NULL,NULL,'2025-08-26 14:03:03'),(8,1,18.50,'credit_card',NULL,NULL,'2025-08-26 14:04:00'),(9,1,18.50,'cash',20.00,1.50,'2025-08-26 14:05:56'),(10,1,5.50,'credit_card',NULL,NULL,'2025-08-26 16:34:19');
/*!40000 ALTER TABLE `sales` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `users` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `email` varchar(120) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `role` enum('user','admin') NOT NULL DEFAULT 'user',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `users`
--

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` VALUES (1,'Administrador','admin@admin.com','$2b$12$bDrv.JxlZuEpsoN5em7OpeRtqpjODuZxqU.lhSKWDHd34R6SsW9cu','admin','2025-08-22 19:52:18'),(3,'felipefabricio30','felipefabricio30@hotmail.com','$2y$10$sJq31ie3DHvGGt3NAPNm3OP1hjmmz80imp2wtq07.IKVkt9wnGIv.','user','2025-08-22 19:53:06'),(4,'miguelito','miguelito@hotmail.com','$2y$10$UsEXAjLd/NDA4FhK/Sdr/Oix86vDFvcK1xebFhKqCU4NIk2xKioPC','user','2025-08-22 23:35:50'),(5,'sophiasilva','sophiasilva@escola.com.br','$2y$10$TmkiYsFcqZBGOALMDVwCiueghxZUjnNVk.Nziy8wobRYzm8FmCxcO','user','2025-08-25 22:25:31');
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

-- Dump completed on 2025-08-27 18:10:07
