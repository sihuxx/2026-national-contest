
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
DROP TABLE IF EXISTS `applys`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `applys` (
  `idx` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(500) NOT NULL,
  `age` int(11) NOT NULL,
  `phone` varchar(500) NOT NULL,
  `region` varchar(500) NOT NULL,
  `skills` varchar(500) NOT NULL,
  `motive` text NOT NULL,
  `price` int(11) NOT NULL,
  `type` varchar(500) NOT NULL,
  `tags` varchar(500) NOT NULL,
  `date` datetime NOT NULL DEFAULT current_timestamp(),
  `user_idx` int(11) NOT NULL,
  `accept` datetime DEFAULT NULL,
  `reject` datetime DEFAULT NULL,
  PRIMARY KEY (`idx`),
  KEY `u_a` (`user_idx`),
  CONSTRAINT `u_a` FOREIGN KEY (`user_idx`) REFERENCES `users` (`idx`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `applys` WRITE;
/*!40000 ALTER TABLE `applys` DISABLE KEYS */;
/*!40000 ALTER TABLE `applys` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `pets`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `pets` (
  `idx` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(500) NOT NULL,
  `image` varchar(500) NOT NULL,
  `type` varchar(500) NOT NULL,
  `breed` varchar(500) NOT NULL,
  `age` int(11) NOT NULL,
  `gender` varchar(500) NOT NULL,
  `point` text NOT NULL,
  `user_idx` int(11) NOT NULL,
  `date` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`idx`),
  KEY `u_p` (`user_idx`),
  CONSTRAINT `u_p` FOREIGN KEY (`user_idx`) REFERENCES `users` (`idx`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `pets` WRITE;
/*!40000 ALTER TABLE `pets` DISABLE KEYS */;
/*!40000 ALTER TABLE `pets` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `petsitters`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `petsitters` (
  `idx` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(500) NOT NULL,
  `region` varchar(500) NOT NULL,
  `petType` varchar(500) NOT NULL,
  `rating` float NOT NULL,
  `reviewCount` int(11) NOT NULL,
  `recontractRate` int(11) NOT NULL,
  `price` int(11) NOT NULL,
  `available` tinyint(1) NOT NULL,
  `profile` varchar(500) NOT NULL,
  `tags` varchar(500) NOT NULL,
  PRIMARY KEY (`idx`)
) ENGINE=InnoDB AUTO_INCREMENT=52 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `petsitters` WRITE;
/*!40000 ALTER TABLE `petsitters` DISABLE KEYS */;
INSERT INTO `petsitters` VALUES (1,'김민지','서울 강남구','강아지',4.9,152,93,25000,1,'petsitter01.png','실내 흡연 없음,다른 반려동물 없음,노령견 케어'),(2,'박서연','서울 송파구','고양이',4.8,118,91,23000,1,'petsitter02.png','실내 흡연 없음,마당 있음'),(3,'이도윤','경기 성남시','강아지',4.7,103,88,27000,0,'petsitter03.png','대형견 가능,마당 있음,실내 흡연 없음'),(4,'최하린','부산 해운대구','고양이',4.6,95,84,22000,1,'petsitter04.png','의료 케어,다른 반려동물 없음'),(5,'정유진','대구 수성구','소동물',4.5,101,89,21000,1,'petsitter05.png','실내 흡연 없음,다른 반려동물 없음'),(6,'한지호','인천 연수구','강아지',4.3,67,80,24000,0,'petsitter06.png','대형견 가능,마당 있음'),(7,'윤채원','광주 북구','고양이',4.9,140,95,26000,1,'petsitter07.png','노령견 케어,의료 케어,실내 흡연 없음'),(8,'서지훈','대전 유성구','강아지',4.2,55,76,20000,1,'petsitter08.png','실내 흡연 없음,다른 반려동물 없음'),(9,'임수아','울산 남구','특수 케어',4.8,110,92,32000,0,'petsitter09.png','의료 케어,노령견 케어'),(10,'조현우','서울 마포구','강아지',4.4,74,81,23000,1,'petsitter10.png','마당 있음,실내 흡연 없음'),(11,'강예린','경기 고양시','고양이',4.7,88,86,24000,1,'petsitter11.png','다른 반려동물 없음,실내 흡연 없음'),(12,'배성민','서울 영등포구','강아지',4.9,166,96,29000,1,'petsitter12.png','대형견 가능,마당 있음,의료 케어'),(13,'오나연','부산 수영구','소동물',4.3,49,74,19000,0,'petsitter13.png','실내 흡연 없음,다른 반려동물 없음'),(14,'송지후','경기 용인시','강아지',4.6,97,87,25000,1,'petsitter14.png','마당 있음,실내 흡연 없음'),(15,'백하은','전북 전주시','고양이',4.1,44,71,20000,1,'petsitter15.png','다른 반려동물 없음,실내 흡연 없음'),(16,'신도현','충남 천안시','강아지',4.8,124,90,27000,0,'petsitter16.png','노령견 케어,의료 케어,대형견 가능'),(17,'문서윤','서울 은평구','특수 케어',4.5,82,85,31000,1,'petsitter17.png','의료 케어,실내 흡연 없음'),(18,'유태민','경기 부천시','강아지',4.2,61,77,21000,1,'petsitter18.png','실내 흡연 없음,다른 반려동물 없음'),(19,'권아린','경남 창원시','고양이',4.7,109,91,25000,1,'petsitter19.png','노령견 케어,실내 흡연 없음'),(20,'진우혁','서울 서초구','강아지',4.4,72,82,24000,0,'petsitter20.png','대형견 가능,마당 있음'),(21,'김하준','서울 강서구','강아지',4.3,58,79,22000,1,'petsitter21.png','실내 흡연 없음,다른 반려동물 없음'),(22,'이채은','경기 안양시','고양이',4.8,132,94,26000,1,'petsitter22.png','노령견 케어,실내 흡연 없음'),(23,'박지환','충북 청주시','강아지',4.1,43,70,20000,0,'petsitter23.png','실내 흡연 없음,마당 있음'),(24,'최서윤','서울 동작구','특수 케어',4.9,145,96,34000,1,'petsitter24.png','의료 케어,노령견 케어,실내 흡연 없음'),(25,'정시우','대전 서구','강아지',4.5,90,86,24000,1,'petsitter25.png','대형견 가능,마당 있음'),(26,'윤다은','전남 순천시','고양이',4.2,57,75,21000,1,'petsitter26.png','다른 반려동물 없음,실내 흡연 없음'),(27,'서민재','경기 수원시','강아지',4.7,112,90,28000,0,'petsitter27.png','대형견 가능,실내 흡연 없음'),(28,'강유나','서울 중랑구','소동물',4.4,69,81,19000,1,'petsitter28.png','마당 있음,다른 반려동물 없음'),(29,'조현서','부산 남구','강아지',4.8,126,92,29000,1,'petsitter29.png','노령견 케어,의료 케어'),(30,'백도윤','경기 화성시','고양이',4,38,68,18000,0,'petsitter30.png','실내 흡연 없음,다른 반려동물 없음'),(31,'송예린','서울 노원구','특수 케어',4.6,98,87,30000,1,'petsitter31.png','의료 케어,노령견 케어'),(32,'한도겸','경북 포항시','강아지',4.3,64,80,22000,1,'petsitter32.png','대형견 가능,실내 흡연 없음'),(33,'임가은','서울 광진구','고양이',4.9,158,97,27000,1,'petsitter33.png','노령견 케어,실내 흡연 없음,다른 반려동물 없음'),(34,'오세준','충남 아산시','강아지',4.2,52,73,21000,0,'petsitter34.png','마당 있음,실내 흡연 없음'),(35,'문하린','대구 달서구','소동물',4.5,84,85,20000,1,'petsitter35.png','다른 반려동물 없음,실내 흡연 없음'),(36,'유지호','서울 성북구','강아지',4.7,116,91,28000,1,'petsitter36.png','대형견 가능,마당 있음,실내 흡연 없음'),(37,'권채아','경기 남양주시','고양이',4.4,70,82,23000,1,'petsitter37.png','실내 흡연 없음,다른 반려동물 없음'),(38,'신태윤','광주 광산구','강아지',4.1,46,72,19000,0,'petsitter38.png','마당 있음,실내 흡연 없음'),(39,'배수민','서울 관악구','특수 케어',4.8,121,93,33000,1,'petsitter39.png','의료 케어,노령견 케어,실내 흡연 없음'),(40,'진하율','인천 부평구','강아지',4.3,62,78,22000,1,'petsitter40.png','대형견 가능,실내 흡연 없음'),(41,'안서진','세종시','고양이',4.6,93,88,24000,1,'petsitter41.png','다른 반려동물 없음,실내 흡연 없음'),(42,'남지훈','경기 의정부시','강아지',4.9,171,98,30000,1,'petsitter42.png','대형견 가능,마당 있음,의료 케어'),(43,'류하은','전북 익산시','소동물',4.2,51,74,18000,0,'petsitter43.png','실내 흡연 없음,다른 반려동물 없음'),(44,'장도현','서울 용산구','강아지',4.5,87,84,25000,1,'petsitter44.png','노령견 케어,실내 흡연 없음'),(45,'노유빈','경남 진주시','고양이',4.7,108,90,26000,1,'petsitter45.png','노령견 케어,의료 케어'),(46,'차민우','대전 동구','강아지',4,40,69,20000,0,'petsitter46.png','마당 있음,실내 흡연 없음'),(47,'허시아','서울 종로구','특수 케어',4.8,130,94,35000,1,'petsitter47.png','의료 케어,노령견 케어,실내 흡연 없음'),(48,'심주원','경기 평택시','강아지',4.4,73,81,23000,1,'petsitter48.png','대형견 가능,실내 흡연 없음'),(49,'탁서아','부산 동래구','고양이',4.6,96,87,24000,1,'petsitter49.png','다른 반려동물 없음,실내 흡연 없음'),(50,'고민석','서울 강동구','강아지',4.7,114,92,29000,0,'petsitter50.png','대형견 가능,마당 있음,실내 흡연 없음');
/*!40000 ALTER TABLE `petsitters` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `reserves`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `reserves` (
  `idx` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(500) NOT NULL,
  `phone` varchar(500) NOT NULL,
  `type` varchar(500) NOT NULL,
  `date` date NOT NULL,
  `request` text NOT NULL,
  `user_idx` int(11) NOT NULL,
  `petsitter_idx` int(11) NOT NULL,
  PRIMARY KEY (`idx`),
  KEY `u_r` (`user_idx`),
  CONSTRAINT `u_r` FOREIGN KEY (`user_idx`) REFERENCES `users` (`idx`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `reserves` WRITE;
/*!40000 ALTER TABLE `reserves` DISABLE KEYS */;
/*!40000 ALTER TABLE `reserves` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `services`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `services` (
  `idx` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(500) NOT NULL,
  `phone` varchar(500) NOT NULL,
  `type` varchar(500) NOT NULL,
  `service` varchar(500) NOT NULL,
  `date` date NOT NULL,
  `request` text NOT NULL,
  `user_idx` int(11) NOT NULL,
  PRIMARY KEY (`idx`),
  KEY `u_s` (`user_idx`),
  CONSTRAINT `u_s` FOREIGN KEY (`user_idx`) REFERENCES `users` (`idx`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `services` WRITE;
/*!40000 ALTER TABLE `services` DISABLE KEYS */;
/*!40000 ALTER TABLE `services` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `users` (
  `idx` int(11) NOT NULL AUTO_INCREMENT,
  `id` varchar(500) NOT NULL,
  `pw` varchar(500) NOT NULL,
  `name` varchar(500) NOT NULL,
  `phone` varchar(500) NOT NULL,
  `profile` varchar(500) DEFAULT NULL,
  `email` varchar(500) NOT NULL,
  `date` datetime NOT NULL DEFAULT current_timestamp(),
  `login_token` varchar(500) DEFAULT NULL,
  `ban` date DEFAULT NULL,
  `isAdmin` int(11) NOT NULL,
  PRIMARY KEY (`idx`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` VALUES (1,'admin','1234','관리자','01000000000',NULL,'admin@gmail.com','2026-08-25 14:45:01',NULL,NULL,1);
/*!40000 ALTER TABLE `users` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `wishs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `wishs` (
  `idx` int(11) NOT NULL AUTO_INCREMENT,
  `user_idx` int(11) NOT NULL,
  `petsitter_idx` int(11) NOT NULL,
  `date` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`idx`),
  KEY `u_w` (`user_idx`),
  CONSTRAINT `u_w` FOREIGN KEY (`user_idx`) REFERENCES `users` (`idx`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `wishs` WRITE;
/*!40000 ALTER TABLE `wishs` DISABLE KEYS */;
/*!40000 ALTER TABLE `wishs` ENABLE KEYS */;
UNLOCK TABLES;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

