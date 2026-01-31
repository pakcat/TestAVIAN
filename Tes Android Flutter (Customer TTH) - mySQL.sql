-- MySQL dump 10.16  Distrib 10.1.48-MariaDB, for debian-linux-gnu (x86_64)
--
-- Host: localhost    Database: db
-- ------------------------------------------------------
-- Server version	10.1.48-MariaDB-0+deb9u2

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
-- Table structure for table `dbo.Customer`
--

DROP TABLE IF EXISTS `dbo.Customer`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `dbo.Customer` (
  `CustID` varchar(11) DEFAULT NULL,
  `Name` varchar(17) DEFAULT NULL,
  `Address` varchar(37) DEFAULT NULL,
  `BranchCode` varchar(3) DEFAULT NULL,
  `PhoneNo` varchar(14) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `dbo.Customer`
--

LOCK TABLES `dbo.Customer` WRITE;
/*!40000 ALTER TABLE `dbo.Customer` DISABLE KEYS */;
INSERT INTO `dbo.Customer` VALUES ('00A01090002','Mirza','Tengku Iskandar 5','00A','+6285277163045'),('00A01090018','Bintang Mandiri','Tengku Iskandari (Blang Bintang Lama)','00A','+6281360084071'),('00A01090021','Varia Muge Profil','T. Iskandar, Lam Glumpang','00A','+628126982982'),('00A01090026','Puga Jaya','Kebun Raya Sp.4 Pineung Lamgugop','00A','+6285277273340'),('00A01090033','Mandiri Baru','T Iskandar 4 Lamglumpang','00A','+6282367767579');
/*!40000 ALTER TABLE `dbo.Customer` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `dbo.CustomerTTH`
--

DROP TABLE IF EXISTS `dbo.CustomerTTH`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `dbo.CustomerTTH` (
  `ID` tinyint(4) DEFAULT NULL,
  `TTHNo` varchar(18) DEFAULT NULL,
  `SalesID` varchar(10) DEFAULT NULL,
  `TTOTTPNo` varchar(19) DEFAULT NULL,
  `CustID` varchar(11) DEFAULT NULL,
  `DocDate` varchar(19) DEFAULT NULL,
  `Received` tinyint(4) DEFAULT NULL,
  `ReceivedDate` datetime DEFAULT NULL,
  `FailedReason` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `dbo.CustomerTTH`
--

LOCK TABLES `dbo.CustomerTTH` WRITE;
/*!40000 ALTER TABLE `dbo.CustomerTTH` DISABLE KEYS */;
INSERT INTO `dbo.CustomerTTH` VALUES (1,'TTH-00A-2306-50137','00AC1A0103','TTOL-00A-2306-90079','00A01090002','2023-06-20 00:00:00',0,'',''),(2,'TTH-00A-2306-50137','00AC1A0103','TTOL-00A-2306-90084','00A01090002','2023-06-20 00:00:00',0,'',''),(3,'TTH-00A-2306-50137','00AC1A0103','TTOL-00A-2306-90083','00A01090002','2023-06-20 00:00:00',0,'',''),(4,'TTH-00A-2306-50137','00AC1A0103','TTOL-00A-2306-90081','00A01090018','2023-06-20 00:00:00',0,'',''),(5,'TTH-00A-2306-50137','00AC1A0103','TTOL-00A-2306-90082','00A01090018','2023-06-20 00:00:00',0,'',''),(6,'TTH-00A-2306-50137','00AC1A0103','TTOL-00A-2306-90158','00A01090021','2023-06-20 00:00:00',0,'',''),(7,'TTH-00A-2306-50137','00AC1A0103','TTOL-00A-2306-90086','00A01090033','2023-06-20 00:00:00',0,'',''),(8,'TTH-00A-2306-50137','00AC1A0103','TTOL-00A-2306-90159','00A01090026','2023-06-20 00:00:00',0,'',''),(9,'TTH-00A-2306-50137','00AC1A0103','TTOL-00A-2306-90089','00A01090026','2023-06-20 00:00:00',0,'',''),(10,'TTH-00A-2306-50137','00AC1A0103','TTOL-00A-2306-90087','00A01090026','2023-06-20 00:00:00',0,'','');
/*!40000 ALTER TABLE `dbo.CustomerTTH` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `dbo.CustomerTTHDetail`
--

DROP TABLE IF EXISTS `dbo.CustomerTTHDetail`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `dbo.CustomerTTHDetail` (
  `ID` tinyint(4) DEFAULT NULL,
  `TTHNo` varchar(18) DEFAULT NULL,
  `TTOTTPNo` varchar(19) DEFAULT NULL,
  `Jenis` varchar(13) DEFAULT NULL,
  `Qty` tinyint(4) DEFAULT NULL,
  `Unit` varchar(6) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `dbo.CustomerTTHDetail`
--

LOCK TABLES `dbo.CustomerTTHDetail` WRITE;
/*!40000 ALTER TABLE `dbo.CustomerTTHDetail` DISABLE KEYS */;
INSERT INTO `dbo.CustomerTTHDetail` VALUES (1,'TTH-00A-2306-50137','TTOL-00A-2306-90079','Emas 0.5 Gr',2,'Buah'),(2,'TTH-00A-2306-50137','TTOL-00A-2306-90081','Voucher 100rb',1,'Lembar'),(3,'TTH-00A-2306-50137','TTOL-00A-2306-90082','Voucher 50rb',5,'Lembar'),(4,'TTH-00A-2306-50137','TTOL-00A-2306-90083','Emas 1 Gr',2,'Buah'),(5,'TTH-00A-2306-50137','TTOL-00A-2306-90084','Emas 5 Gr',1,'Buah'),(6,'TTH-00A-2306-50137','TTOL-00A-2306-90086','Voucher 50rb',1,'Lembar'),(7,'TTH-00A-2306-50137','TTOL-00A-2306-90087','Voucher 50rb',5,'Lembar'),(8,'TTH-00A-2306-50137','TTOL-00A-2306-90089','Voucher 100rb',1,'Lembar'),(9,'TTH-00A-2306-50137','TTOL-00A-2306-90158','Emas 0.5 Gr',3,'Buah'),(10,'TTH-00A-2306-50137','TTOL-00A-2306-90159','Voucher 150rb',1,'Lembar');
/*!40000 ALTER TABLE `dbo.CustomerTTHDetail` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `dbo.MobileConfig`
--

DROP TABLE IF EXISTS `dbo.MobileConfig`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `dbo.MobileConfig` (
  `ID` tinyint(4) DEFAULT NULL,
  `BranchCode` varchar(3) DEFAULT NULL,
  `Name` varchar(11) DEFAULT NULL,
  `Description` varchar(11) DEFAULT NULL,
  `Value` varchar(70) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `dbo.MobileConfig`
--

LOCK TABLES `dbo.MobileConfig` WRITE;
/*!40000 ALTER TABLE `dbo.MobileConfig` DISABLE KEYS */;
INSERT INTO `dbo.MobileConfig` VALUES (1,'00A','SUMMARY TTH','Summary TTH','Emas 0.5 Gr|Emas 1 Gr|Emas 5 Gr|Emas 100 Gr|Voucher 50rb|Voucher 100rb');
/*!40000 ALTER TABLE `dbo.MobileConfig` ENABLE KEYS */;
UNLOCK TABLES;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2022-12-27 22:44:45
