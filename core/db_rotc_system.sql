-- MySQL dump 10.13  Distrib 8.0.34, for Win64 (x86_64)
--
-- Host: localhost    Database: db_rotc_attendance
-- ------------------------------------------------------
-- Server version	8.0.34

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
-- Table structure for table `approval_logs`
--

DROP TABLE IF EXISTS `approval_logs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `approval_logs` (
  `id` int NOT NULL AUTO_INCREMENT,
  `status` varchar(45) CHARACTER SET utf8mb4  DEFAULT NULL,
  `remarks` varchar(255) CHARACTER SET utf8mb4  DEFAULT NULL,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `added_by` int DEFAULT NULL,
  `date_scheduled` datetime DEFAULT NULL,
  `or_no` varchar(45) CHARACTER SET utf8mb4  DEFAULT NULL,
  `request_id` int DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=38 DEFAULT CHARSET=utf8mb4 ;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `approval_logs`
--

LOCK TABLES `approval_logs` WRITE;
/*!40000 ALTER TABLE `approval_logs` DISABLE KEYS */;
INSERT INTO `approval_logs` VALUES (1,'VERIFY','dsafdsaf',NULL,174,NULL,NULL,NULL),(2,'DISAPPROVED',NULL,NULL,174,NULL,NULL,NULL),(3,'APPROVED','dasfdsafadsfadsfdafdaf','2025-07-20 04:08:51',1,'2025-07-20 04:08:00','13213213',21),(4,'VERIFY','HOW','2025-07-20 04:55:40',174,NULL,NULL,NULL),(5,'APPROVED','NICE ONE','2025-07-20 04:56:07',1,'2025-07-20 04:55:00','1232132',22),(6,'VERIFY','APPROVED BY PUROK LEADER REQUEST TO PROCESS','2025-07-20 13:29:35',174,NULL,NULL,23),(7,'APPROVED','APPROVED BY PUROK LEADER REQUEST TO PROCESS','2025-07-20 13:30:16',1,'2025-07-20 13:30:00','00000000001',23),(8,'VERIFY','sadfdsafdasf','2025-07-20 13:58:06',174,NULL,NULL,24),(9,'APPROVED','APPROVED FOR PERMIT','2025-07-20 13:58:42',1,'2025-07-20 13:58:00','00000000002',24),(10,'VERIFY','APPROVED BY PUROK LEADER','2025-07-20 14:05:10',174,NULL,NULL,25),(11,'APPROVED','APPROVED BY BARANGAY ADMIN','2025-07-20 14:05:44',1,'2025-07-20 14:05:00','00000000003',25),(12,'RESOLVED','SDAFDSAFDAS','2025-07-20 14:15:12',1,NULL,NULL,26),(13,'DISMISSED',NULL,'2025-07-20 14:17:57',1,NULL,NULL,27),(14,'RESOLVED',NULL,'2025-07-20 14:41:35',1,NULL,NULL,30),(15,'DISMISSED',NULL,'2025-07-20 14:41:44',1,NULL,NULL,29),(16,NULL,'dsafdafad','2025-07-20 14:55:11',1,NULL,NULL,33),(17,'REVIEW','DSAFDSAFASF','2025-07-20 14:56:17',1,NULL,NULL,32),(18,'VERIFY',NULL,'2025-07-20 15:36:56',174,NULL,NULL,34),(19,'APPROVED','dsfdsafads','2025-07-20 15:37:21',1,'2025-07-20 15:37:00','000000000123',34),(20,'VERIFY',NULL,'2025-07-20 15:43:33',174,NULL,NULL,38),(21,'VERIFY',NULL,'2025-07-20 15:43:38',174,NULL,NULL,36),(22,'VERIFY',NULL,'2025-07-20 15:43:41',174,NULL,NULL,37),(23,'VERIFY',NULL,'2025-07-20 15:43:45',174,NULL,NULL,35),(24,'APPROVED','dsafasdf','2025-07-20 15:44:05',1,'2025-07-20 15:43:00','000000000124',38),(25,'APPROVED',NULL,'2025-07-20 15:44:22',1,'2025-07-20 15:44:00','000000000125',37),(26,'APPROVED',NULL,'2025-07-20 15:44:34',1,'2025-07-20 15:44:00','000000000126',36),(27,'APPROVED',NULL,'2025-07-20 15:44:44',1,'2025-07-20 15:44:00','000000000127',35),(28,'VERIFY','LEGIT REQUEST','2025-07-20 15:52:08',174,NULL,NULL,39),(29,'APPROVED','READY TO PROCESS','2025-07-20 15:53:23',1,'2025-07-20 15:52:00','000000000129',39),(30,'VERIFY',NULL,'2025-07-25 00:06:33',211,NULL,NULL,100),(31,'VERIFY','good','2025-07-28 14:32:21',292,NULL,NULL,103),(32,'DISAPPROVED','not prk 1 resxgd','2025-07-28 15:22:28',292,NULL,NULL,105),(33,'VERIFY',NULL,'2025-07-28 15:25:42',292,NULL,NULL,104),(34,'APPROVED',NULL,'2025-07-28 15:26:26',1,'2025-07-28 15:26:00',NULL,104),(35,'REVIEW',NULL,'2025-08-09 22:53:58',1,NULL,NULL,40),(36,'REVIEW',NULL,'2025-08-09 22:58:31',1,NULL,NULL,59),(37,'DISMISSED',NULL,'2025-08-09 23:01:25',1,NULL,NULL,49);
/*!40000 ALTER TABLE `approval_logs` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `assistance_applications`
--

DROP TABLE IF EXISTS `assistance_applications`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `assistance_applications` (
  `id` int NOT NULL AUTO_INCREMENT,
  `resident_id` int DEFAULT NULL,
  `purok` int NOT NULL,
  `assistance_type` varchar(100) CHARACTER SET utf8mb4  DEFAULT NULL,
  `reason` text CHARACTER SET utf8mb4 ,
  `attachments` text CHARACTER SET utf8mb4 ,
  `application_date` datetime DEFAULT CURRENT_TIMESTAMP,
  `status` varchar(50) CHARACTER SET utf8mb4  DEFAULT 'Pending',
  `verified` tinyint(1) NOT NULL DEFAULT '0',
  `feedback` text CHARACTER SET utf8mb4 ,
  `control_no` varchar(30) CHARACTER SET utf8mb4  NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 ;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `assistance_applications`
--

LOCK TABLES `assistance_applications` WRITE;
/*!40000 ALTER TABLE `assistance_applications` DISABLE KEYS */;
INSERT INTO `assistance_applications` VALUES (1,1,18,'Medical Assistance','ssss',NULL,'2025-06-03 10:37:27','Pending',0,NULL,'AST-20250603-2D814'),(2,1,18,'Medical Assistance','sss',NULL,'2025-06-03 10:47:49','Pending',0,NULL,'AST-20250603-32528');
/*!40000 ALTER TABLE `assistance_applications` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `attendance`
--

DROP TABLE IF EXISTS `attendance`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `attendance` (
  `id` int NOT NULL AUTO_INCREMENT,
  `student_id` int DEFAULT NULL,
  `attended_date` date DEFAULT NULL,
  `platoon_id` int DEFAULT NULL,
  `status` varchar(45) DEFAULT 'ONGOING',
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `added_by` int DEFAULT NULL,
  `time_in_am` time DEFAULT NULL,
  `time_out_am` time DEFAULT NULL,
  `time_in_pm` time DEFAULT NULL,
  `time_out_pm` time DEFAULT NULL,
  `remarks` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=126 DEFAULT CHARSET=utf8mb4 ;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `attendance`
--

LOCK TABLES `attendance` WRITE;
/*!40000 ALTER TABLE `attendance` DISABLE KEYS */;
INSERT INTO `attendance` VALUES (110,303,'2025-11-16',12,'Late','2025-11-16 17:53:26',301,NULL,NULL,'17:53:26','17:53:31',NULL),(111,304,'2025-11-16',12,'Late','2025-11-16 17:53:26',301,NULL,NULL,'17:53:41',NULL,NULL),(112,305,'2025-11-16',12,'Absent','2025-11-16 17:53:26',301,NULL,NULL,NULL,NULL,NULL),(113,306,'2025-11-16',12,'Absent','2025-11-16 17:53:26',301,NULL,NULL,NULL,NULL,NULL),(114,307,'2025-11-16',12,'Late','2025-11-16 17:53:26',301,NULL,NULL,'17:53:26','17:53:31',NULL),(115,308,'2025-11-16',12,'Late','2025-11-16 17:53:26',301,NULL,NULL,'17:53:26','17:53:31',NULL),(116,303,'2025-11-17',12,'Late','2025-11-16 18:17:10',301,NULL,NULL,'18:17:10',NULL,NULL),(117,304,'2025-11-17',12,'Late','2025-11-16 18:17:10',301,NULL,NULL,'18:17:10',NULL,NULL),(118,305,'2025-11-17',12,'Late','2025-11-16 18:17:10',301,NULL,NULL,'18:17:10',NULL,NULL),(119,306,'2025-11-17',12,'Late','2025-11-16 18:17:10',301,NULL,NULL,'18:17:10',NULL,NULL),(120,307,'2025-11-17',12,'Late','2025-11-16 18:17:10',301,NULL,NULL,'18:17:10',NULL,NULL),(121,308,'2025-11-17',12,'Late','2025-11-16 18:17:10',301,NULL,NULL,'18:17:10',NULL,NULL),(122,311,'2025-11-22',13,'Late','2025-11-16 18:32:42',301,NULL,NULL,'18:32:42',NULL,NULL),(123,312,'2025-11-22',13,'Late','2025-11-16 18:32:42',301,NULL,NULL,'18:32:42','18:34:01',NULL),(124,311,'2025-11-29',13,'Absent','2025-11-16 18:35:07',301,NULL,NULL,NULL,NULL,NULL),(125,312,'2025-11-29',13,'Absent','2025-11-16 18:35:07',301,NULL,NULL,NULL,NULL,NULL);
/*!40000 ALTER TABLE `attendance` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `category_form`
--

DROP TABLE IF EXISTS `category_form`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `category_form` (
  `id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(255) CHARACTER SET utf8mb4  DEFAULT NULL,
  `deleted` int DEFAULT '0',
  `description` varchar(255) CHARACTER SET utf8mb4  DEFAULT NULL,
  `icon` varchar(255) CHARACTER SET utf8mb4  DEFAULT NULL,
  `button_name` varchar(255) CHARACTER SET utf8mb4  DEFAULT NULL,
  `group` int DEFAULT NULL,
  `title` varchar(255) CHARACTER SET utf8mb4  DEFAULT NULL,
  `color_button` varchar(45) CHARACTER SET utf8mb4  DEFAULT NULL,
  `approval_status` varchar(255) CHARACTER SET utf8mb4  DEFAULT NULL,
  `is_approval` int DEFAULT '1',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 ;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `category_form`
--

LOCK TABLES `category_form` WRITE;
/*!40000 ALTER TABLE `category_form` DISABLE KEYS */;
INSERT INTO `category_form` VALUES (1,'Barangay ID Application',0,'Request a Barangay ID or apply as a Solo Parent, PWD, or Senior Citizen.','bi-house-fill','Apply Now',1,'Barangay Application – Brgy. ID, Solo Parent, PWD, Senior Citizen','primary','PENDING|VERIFY|APPROVED',1),(2,'Barangay Certification & Permit Requests',0,'Request official documents such as certifications, permits, or affidavits issued by the barangay.','bi-file-earmark-text-fill','Request Now',1,'Barangay Certification & Permit Requests','primary','PENDING|VERIFY|APPROVED',1),(3,'Barangay Assistance Programs',0,'View Barangay Pala-o Assistance Programs and apply for available support services.','bi-heart-fill','Apply Now',1,'Barangay Assistance Programs','primary','PENDING|VERIFY|APPROVED',1),(4,'Barangay Infrastructure Requests',0,'Report damaged street lights, potholes, drainage problems, or other infrastructure concerns in your area.','bi-tools','Report Issue',2,'Barangay Infrastructure Requests','secondary','PENDING|RESOLVED|DISMISSED',0),(5,'Barangay Public Safety Services',0,'File a complaint or report an incident directly to barangay authorities.','bi-shield-fill-exclamation','Report Now',2,'Barangay Public Safety Services','danger','PENDING|RESOLVED|DISMISSED',0),(6,'Barangay Feedback and Complaints',0,'Please use the form below to submit your feedback or complaints regarding any Barangay services or facilities.','bi-chat-left-dots-fill','Send Feedback',2,'Barangay Feedback and Complaints','warning','PENDING|REVIEW|DISMISSED',0);
/*!40000 ALTER TABLE `category_form` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `category_form_sub`
--

DROP TABLE IF EXISTS `category_form_sub`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `category_form_sub` (
  `sub_id` int NOT NULL AUTO_INCREMENT,
  `category_id` int DEFAULT NULL,
  `name` varchar(255) CHARACTER SET utf8mb4  DEFAULT NULL,
  `deleted` int DEFAULT '0',
  `amount_prrice` decimal(10,2) DEFAULT '0.00',
  `generated_document` int DEFAULT NULL,
  `document_name` varchar(255) CHARACTER SET utf8mb4  DEFAULT NULL,
  PRIMARY KEY (`sub_id`)
) ENGINE=InnoDB AUTO_INCREMENT=30 DEFAULT CHARSET=utf8mb4 ;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `category_form_sub`
--

LOCK TABLES `category_form_sub` WRITE;
/*!40000 ALTER TABLE `category_form_sub` DISABLE KEYS */;
INSERT INTO `category_form_sub` VALUES (1,1,'Barangay ID',0,100.00,1,'barangay_id'),(2,1,'Solo Parent',0,100.00,NULL,NULL),(3,1,'Person with Disability(PWD)',0,100.00,NULL,NULL),(4,1,'Senior Citizen',0,100.00,NULL,NULL),(5,2,'Certificate of Indigency',0,100.00,1,'indigency'),(6,2,'Certificate of Residency',0,100.00,NULL,NULL),(7,2,'Barangay Clearance',0,100.00,1,'barangay_clearance'),(8,2,'Certificate of Good Moral Standing',0,100.00,1,'good_moral'),(9,2,'Barangay Permit for Events / Activities',0,100.00,NULL,NULL),(10,2,'Endorsement Letter',0,100.00,NULL,NULL),(11,2,'Barangay Certificate for Proof of Income',0,100.00,1,'proof_of_income'),(12,2,'Certificate of Low Income',0,100.00,1,'low_income'),(13,2,'Certificate of Solo Parent',0,100.00,1,'solo_parent'),(14,3,'Medical Assistance',0,100.00,NULL,NULL),(15,3,'Educational Support',0,100.00,NULL,NULL),(16,3,'Livelihood Assistance',0,100.00,NULL,NULL),(17,3,'Disaster Relief Aid',0,100.00,NULL,NULL),(18,3,'Burial Assistance',0,100.00,NULL,NULL),(19,4,'Broken Street Light',0,100.00,NULL,NULL),(20,4,'Damaged Road',0,100.00,NULL,NULL),(21,4,'Clogged Drainage',0,100.00,NULL,NULL),(22,4,'Missing Signage',0,100.00,NULL,NULL),(23,4,'Others',0,100.00,NULL,NULL),(24,5,'Incident Report',0,100.00,NULL,NULL),(25,5,'Complaint',0,100.00,NULL,NULL),(26,5,'Others',0,100.00,NULL,NULL),(27,6,'Feedback',0,100.00,NULL,NULL),(28,6,'Complaint',0,100.00,NULL,NULL),(29,6,'Suggestion',0,100.00,NULL,NULL);
/*!40000 ALTER TABLE `category_form_sub` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `children`
--

DROP TABLE IF EXISTS `children`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `children` (
  `id` int NOT NULL AUTO_INCREMENT,
  `parent_id` int DEFAULT NULL,
  `full_name` varchar(255) CHARACTER SET utf8mb4  DEFAULT NULL,
  `birthdate` varchar(255) CHARACTER SET utf8mb4  DEFAULT NULL,
  `birth_place` varchar(255) CHARACTER SET utf8mb4  DEFAULT NULL,
  `age` varchar(255) CHARACTER SET utf8mb4  DEFAULT NULL,
  `religion` varchar(255) CHARACTER SET utf8mb4  DEFAULT NULL,
  `folder` varchar(255) CHARACTER SET utf8mb4  DEFAULT NULL,
  `file` varchar(255) CHARACTER SET utf8mb4  DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 ;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `children`
--

LOCK TABLES `children` WRITE;
/*!40000 ALTER TABLE `children` DISABLE KEYS */;
/*!40000 ALTER TABLE `children` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `college`
--

DROP TABLE IF EXISTS `college`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `college` (
  `id` int NOT NULL AUTO_INCREMENT,
  `code` varchar(255) DEFAULT NULL,
  `name` varchar(255) DEFAULT NULL,
  `deleted` int DEFAULT '0',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 ;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `college`
--

LOCK TABLES `college` WRITE;
/*!40000 ALTER TABLE `college` DISABLE KEYS */;
INSERT INTO `college` VALUES (4,'COS','COLLEGE OF SCIENCE2',1),(5,'COS','COLLEGE OF SCIENCE',0);
/*!40000 ALTER TABLE `college` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `comment_task`
--

DROP TABLE IF EXISTS `comment_task`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `comment_task` (
  `id` int NOT NULL AUTO_INCREMENT,
  `task_id` varchar(255) CHARACTER SET utf8mb4  DEFAULT NULL,
  `message` varchar(255) CHARACTER SET utf8mb4  DEFAULT NULL,
  `currentUser` varchar(255) CHARACTER SET utf8mb4  DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=14 DEFAULT CHARSET=utf8mb4 ;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `comment_task`
--

LOCK TABLES `comment_task` WRITE;
/*!40000 ALTER TABLE `comment_task` DISABLE KEYS */;
INSERT INTO `comment_task` VALUES (1,'1753021176756','dsafasdf','ID1-marvunsuser5'),(2,'1753021176756','afdasfa','ID1-marvunsuser5'),(3,'1753021176756','dsafdsaf','ID1-marvunsuser5'),(4,'1753021176756','dasfa','ID1-marvunsuser5'),(5,'1753021176756','dsafaf','ID1-marvunsuser5'),(6,'1753021482524','dasfasdf','ID1-marvunsuser5'),(7,'1753023606689','dsafasdfa','ID1-marvunsuser5'),(8,'1753023606689','fasfads','ID1-marvunsuser5'),(9,'1753023650578','dsafasdfdas','ID1-marvunsuser5'),(10,'1753023801768','dasfaf','ID1-marvunsuser5'),(11,'1753023801768','afdfsafda','ID191-marvunsuser1'),(12,'1753024244672','DSAFSAFDAS','ID1-marvunsuser5'),(13,'1753024244672','DONE TASK','ID191-marvunsuser1');
/*!40000 ALTER TABLE `comment_task` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `contacts`
--

DROP TABLE IF EXISTS `contacts`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `contacts` (
  `id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(255) CHARACTER SET utf8mb4  NOT NULL,
  `contact1` varchar(50) CHARACTER SET utf8mb4  NOT NULL,
  `contact2` varchar(50) CHARACTER SET utf8mb4  DEFAULT NULL,
  `email` varchar(255) CHARACTER SET utf8mb4  DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 ;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `contacts`
--

LOCK TABLES `contacts` WRITE;
/*!40000 ALTER TABLE `contacts` DISABLE KEYS */;
INSERT INTO `contacts` VALUES (1,'sdafasfdas','fafa','fdsafasf','dasfsdaf','2025-07-21 17:14:27'),(2,'sdafsaf1231','dsafsadfa','31212321','marvinvillanea1@gmail.com','2025-07-21 17:17:41'),(3,'Stakeholder 1','63636363663','936097366363',NULL,'2025-07-24 06:09:06');
/*!40000 ALTER TABLE `contacts` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `department`
--

DROP TABLE IF EXISTS `department`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `department` (
  `id` int NOT NULL AUTO_INCREMENT,
  `code` varchar(255) DEFAULT NULL,
  `name` varchar(255) DEFAULT NULL,
  `deleted` int DEFAULT '0',
  `college_id` int DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 ;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `department`
--

LOCK TABLES `department` WRITE;
/*!40000 ALTER TABLE `department` DISABLE KEYS */;
INSERT INTO `department` VALUES (1,'BSITte','Bachelor of Science Information Technologyte',1,NULL),(2,'BSIT','BSIT - ITA',0,NULL),(3,'BSHM','BSHM',0,NULL),(4,'BSIT','Bachelor of Science Information Technology',0,5),(5,'BS ENGENEERING','BSED',1,5);
/*!40000 ALTER TABLE `department` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `document_requests`
--

DROP TABLE IF EXISTS `document_requests`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `document_requests` (
  `id` int NOT NULL AUTO_INCREMENT,
  `resident_id` int DEFAULT NULL,
  `document_type` varchar(100) CHARACTER SET utf8mb4  DEFAULT NULL,
  `purpose` text CHARACTER SET utf8mb4 ,
  `request_date` datetime DEFAULT CURRENT_TIMESTAMP,
  `status` varchar(50) CHARACTER SET utf8mb4  DEFAULT 'Pending',
  `purok` int DEFAULT NULL,
  `attachment` varchar(255) CHARACTER SET utf8mb4  DEFAULT NULL,
  `feedback` text CHARACTER SET utf8mb4 ,
  `verified` tinyint(1) NOT NULL DEFAULT '0',
  `control_no` varchar(30) CHARACTER SET utf8mb4  NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 ;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `document_requests`
--

LOCK TABLES `document_requests` WRITE;
/*!40000 ALTER TABLE `document_requests` DISABLE KEYS */;
INSERT INTO `document_requests` VALUES (1,1,'Certificate of Indigency','ddd','2025-06-03 10:32:31','Pending',17,NULL,NULL,0,'DOC-683e5ebf4f3a2'),(2,1,'Certificate of Indigency','sss','2025-06-03 10:48:37','Pending',18,NULL,NULL,0,'DOC-683e62850593a');
/*!40000 ALTER TABLE `document_requests` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `feedback_reports`
--

DROP TABLE IF EXISTS `feedback_reports`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `feedback_reports` (
  `id` int NOT NULL AUTO_INCREMENT,
  `resident_id` int DEFAULT NULL,
  `category` varchar(100) CHARACTER SET utf8mb4  DEFAULT NULL,
  `message` text CHARACTER SET utf8mb4 ,
  `rating` int DEFAULT NULL,
  `date_submitted` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `control_no` varchar(30) CHARACTER SET utf8mb4  NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 ;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `feedback_reports`
--

LOCK TABLES `feedback_reports` WRITE;
/*!40000 ALTER TABLE `feedback_reports` DISABLE KEYS */;
INSERT INTO `feedback_reports` VALUES (1,1,'Feedback','maldita',1,'2025-06-02 21:10:40','FDBK-683E67B02E671');
/*!40000 ALTER TABLE `feedback_reports` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `infrastructure_reports`
--

DROP TABLE IF EXISTS `infrastructure_reports`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `infrastructure_reports` (
  `id` int NOT NULL AUTO_INCREMENT,
  `resident_id` int DEFAULT NULL,
  `purok` varchar(100) CHARACTER SET utf8mb4  DEFAULT NULL,
  `issue_type` varchar(100) CHARACTER SET utf8mb4  DEFAULT NULL,
  `description` text CHARACTER SET utf8mb4 ,
  `status` varchar(50) CHARACTER SET utf8mb4  DEFAULT 'Pending',
  `request_date` datetime DEFAULT CURRENT_TIMESTAMP,
  `photo` varchar(255) CHARACTER SET utf8mb4  DEFAULT NULL,
  `purok_location` varchar(255) CHARACTER SET utf8mb4  DEFAULT NULL,
  `report_feedback` text CHARACTER SET utf8mb4 ,
  `control_no` varchar(30) CHARACTER SET utf8mb4  NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 ;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `infrastructure_reports`
--

LOCK TABLES `infrastructure_reports` WRITE;
/*!40000 ALTER TABLE `infrastructure_reports` DISABLE KEYS */;
INSERT INTO `infrastructure_reports` VALUES (1,1,'19','Broken Street Light','sss','Pending','2025-06-03 10:58:18',NULL,'house 109',NULL,'IRP-20250603-46D8C');
/*!40000 ALTER TABLE `infrastructure_reports` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `logs`
--

DROP TABLE IF EXISTS `logs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `logs` (
  `id` int NOT NULL AUTO_INCREMENT,
  `user_id` int DEFAULT NULL,
  `description` longtext CHARACTER SET utf8mb4 ,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=730 DEFAULT CHARSET=utf8mb4 ;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `logs`
--

LOCK TABLES `logs` WRITE;
/*!40000 ALTER TABLE `logs` DISABLE KEYS */;
INSERT INTO `logs` VALUES (547,1,'Update Transaction At 2025-09-29 17:09 pm','2025-09-29 23:43:41'),(548,1,'Logout At 2025-09-30 03:09 am','2025-09-30 09:09:05'),(549,NULL,'Update Transaction At 2025-09-30 03:09 am','2025-09-30 09:09:11'),(550,1,'Login At 2025-09-30 03:09 am','2025-09-30 09:09:11'),(551,NULL,'Update Transaction At 2025-10-10 15:10 pm','2025-10-10 21:59:09'),(552,1,'Login At 2025-10-10 15:10 pm','2025-10-10 21:59:09'),(553,1,'Update Transaction At 2025-10-10 16:10 pm','2025-10-10 22:08:26'),(554,1,'Update Transaction At 2025-10-10 16:10 pm','2025-10-10 22:08:30'),(555,1,'Logout At 2025-10-10 16:10 pm','2025-10-10 22:21:48'),(556,NULL,'Update Transaction At 2025-10-10 16:10 pm','2025-10-10 22:22:03'),(557,303,'Login At 2025-10-10 16:10 pm','2025-10-10 22:22:03'),(558,303,'Logout At 2025-10-10 16:10 pm','2025-10-10 22:26:28'),(559,NULL,'Update Transaction At 2025-10-10 16:10 pm','2025-10-10 22:26:39'),(560,303,'Login At 2025-10-10 16:10 pm','2025-10-10 22:26:39'),(561,NULL,'Update Transaction At 2025-10-11 15:10 pm','2025-10-11 21:55:23'),(562,1,'Login At 2025-10-11 15:10 pm','2025-10-11 21:55:23'),(563,1,'Logout At 2025-10-11 15:10 pm','2025-10-11 21:57:11'),(564,NULL,'Update Transaction At 2025-10-11 15:10 pm','2025-10-11 21:57:36'),(565,303,'Login At 2025-10-11 15:10 pm','2025-10-11 21:57:36'),(566,303,'Logout At 2025-10-11 16:10 pm','2025-10-11 22:00:58'),(567,NULL,'Update Transaction At 2025-10-11 16:10 pm','2025-10-11 22:01:08'),(568,1,'Login At 2025-10-11 16:10 pm','2025-10-11 22:01:08'),(569,1,'Logout At 2025-10-11 16:10 pm','2025-10-11 22:01:28'),(570,NULL,'Update Transaction At 2025-10-11 16:10 pm','2025-10-11 22:01:36'),(571,303,'Login At 2025-10-11 16:10 pm','2025-10-11 22:01:36'),(572,303,'Logout At 2025-10-11 16:10 pm','2025-10-11 22:05:44'),(573,NULL,'Update Transaction At 2025-10-11 16:10 pm','2025-10-11 22:05:52'),(574,1,'Login At 2025-10-11 16:10 pm','2025-10-11 22:05:52'),(575,1,'Logout At 2025-10-11 16:10 pm','2025-10-11 22:09:02'),(576,NULL,'Update Transaction At 2025-10-11 16:10 pm','2025-10-11 22:09:33'),(577,1,'Login At 2025-10-11 16:10 pm','2025-10-11 22:09:33'),(578,1,'Logout At 2025-10-11 16:10 pm','2025-10-11 22:15:08'),(579,NULL,'Update Transaction At 2025-10-11 16:10 pm','2025-10-11 22:17:33'),(580,1,'Login At 2025-10-11 16:10 pm','2025-10-11 22:17:33'),(581,1,'Logout At 2025-10-11 16:10 pm','2025-10-11 22:27:06'),(582,NULL,'Update Transaction At 2025-10-11 16:10 pm','2025-10-11 22:28:17'),(583,303,'Login At 2025-10-11 16:10 pm','2025-10-11 22:28:17'),(584,303,'Logout At 2025-10-11 16:10 pm','2025-10-11 22:29:18'),(585,NULL,'Update Transaction At 2025-10-11 16:10 pm','2025-10-11 22:29:26'),(586,1,'Login At 2025-10-11 16:10 pm','2025-10-11 22:29:26'),(587,NULL,'Update Transaction At 2025-10-13 09:10 am','2025-10-13 15:47:18'),(588,1,'Login At 2025-10-13 09:10 am','2025-10-13 15:47:18'),(589,1,'Logout At 2025-10-13 09:10 am','2025-10-13 15:48:37'),(590,NULL,'Update Transaction At 2025-10-13 09:10 am','2025-10-13 15:48:44'),(591,1,'Login At 2025-10-13 09:10 am','2025-10-13 15:48:44'),(592,1,'Logout At 2025-10-13 09:10 am','2025-10-13 15:50:08'),(593,NULL,'Update Transaction At 2025-10-13 09:10 am','2025-10-13 15:51:20'),(594,1,'Login At 2025-10-13 09:10 am','2025-10-13 15:51:20'),(595,1,'Logout At 2025-10-13 10:10 am','2025-10-13 16:04:58'),(596,NULL,'Update Transaction At 2025-10-13 10:10 am','2025-10-13 16:05:52'),(597,1,'Login At 2025-10-13 10:10 am','2025-10-13 16:05:52'),(598,NULL,'Update Transaction At 2025-11-03 13:11 pm','2025-11-03 20:38:24'),(599,1,'Login At 2025-11-03 13:11 pm','2025-11-03 20:38:24'),(600,1,'Logout At 2025-11-03 13:11 pm','2025-11-03 20:39:10'),(601,NULL,'Update Transaction At 2025-11-03 13:11 pm','2025-11-03 20:39:37'),(602,1,'Login At 2025-11-03 13:11 pm','2025-11-03 20:39:37'),(603,1,'Logout At 2025-11-03 13:11 pm','2025-11-03 20:40:17'),(604,NULL,'Update Transaction At 2025-11-03 13:11 pm','2025-11-03 20:40:40'),(605,1,'Login At 2025-11-03 13:11 pm','2025-11-03 20:40:40'),(606,1,'Update Transaction At 2025-11-03 13:11 pm','2025-11-03 20:45:34'),(607,NULL,'Update Transaction At 2025-11-15 15:11 pm','2025-11-15 22:00:07'),(608,1,'Login At 2025-11-15 15:11 pm','2025-11-15 22:00:07'),(609,1,'Update Transaction At 2025-11-15 15:11 pm','2025-11-15 22:07:51'),(610,1,'Update Transaction At 2025-11-15 15:11 pm','2025-11-15 22:07:53'),(611,1,'Logout At 2025-11-15 15:11 pm','2025-11-15 22:24:12'),(612,NULL,'Update Transaction At 2025-11-15 15:11 pm','2025-11-15 22:32:59'),(613,NULL,'Update Transaction At 2025-11-15 15:11 pm','2025-11-15 22:33:03'),(614,NULL,'Update Transaction At 2025-11-15 15:11 pm','2025-11-15 22:33:32'),(615,NULL,'Update Transaction At 2025-11-15 15:11 pm','2025-11-15 22:33:40'),(616,305,'Login At 2025-11-15 15:11 pm','2025-11-15 22:33:40'),(617,305,'Logout At 2025-11-15 15:11 pm','2025-11-15 22:34:07'),(618,NULL,'Update Transaction At 2025-11-15 15:11 pm','2025-11-15 22:35:40'),(619,1,'Login At 2025-11-15 15:11 pm','2025-11-15 22:35:40'),(620,1,'Logout At 2025-11-15 15:11 pm','2025-11-15 22:52:39'),(621,NULL,'Update Transaction At 2025-11-15 15:11 pm','2025-11-15 22:58:02'),(622,1,'Login At 2025-11-15 15:11 pm','2025-11-15 22:58:02'),(623,1,'Logout At 2025-11-15 16:11 pm','2025-11-15 23:04:02'),(624,NULL,'Update Transaction At 2025-11-15 16:11 pm','2025-11-15 23:05:54'),(625,NULL,'Update Transaction At 2025-11-15 16:11 pm','2025-11-15 23:07:04'),(626,1,'Login At 2025-11-15 16:11 pm','2025-11-15 23:07:04'),(627,1,'Logout At 2025-11-15 16:11 pm','2025-11-15 23:20:12'),(628,NULL,'Update Transaction At 2025-11-15 16:11 pm','2025-11-15 23:22:18'),(629,NULL,'Update Transaction At 2025-11-15 16:11 pm','2025-11-15 23:23:36'),(630,305,'Login At 2025-11-15 16:11 pm','2025-11-15 23:23:36'),(631,305,'Logout At 2025-11-15 16:11 pm','2025-11-15 23:24:05'),(632,NULL,'Update Transaction At 2025-11-15 16:11 pm','2025-11-15 23:24:12'),(633,1,'Login At 2025-11-15 16:11 pm','2025-11-15 23:24:12'),(634,1,'Logout At 2025-11-15 16:11 pm','2025-11-15 23:30:06'),(635,NULL,'Update Transaction At 2025-11-15 16:11 pm','2025-11-15 23:30:44'),(636,1,'Login At 2025-11-15 16:11 pm','2025-11-15 23:30:44'),(637,1,'Logout At 2025-11-16 08:11 am','2025-11-16 15:33:46'),(638,NULL,'Update Transaction At 2025-11-16 08:11 am','2025-11-16 15:34:07'),(639,1,'Login At 2025-11-16 08:11 am','2025-11-16 15:34:07'),(640,1,'Logout At 2025-11-16 08:11 am','2025-11-16 15:46:51'),(641,NULL,'Update Transaction At 2025-11-16 08:11 am','2025-11-16 15:47:01'),(642,1,'Login At 2025-11-16 08:11 am','2025-11-16 15:47:01'),(643,1,'Update Transaction At 2025-11-16 09:11 am','2025-11-16 16:35:47'),(644,1,'Update Transaction At 2025-11-16 09:11 am','2025-11-16 16:36:03'),(645,1,'Update Transaction At 2025-11-16 09:11 am','2025-11-16 16:36:03'),(646,1,'Update Transaction At 2025-11-16 09:11 am','2025-11-16 16:36:03'),(647,1,'Update Transaction At 2025-11-16 09:11 am','2025-11-16 16:36:03'),(648,1,'Update Transaction At 2025-11-16 09:11 am','2025-11-16 16:36:03'),(649,1,'Update Transaction At 2025-11-16 09:11 am','2025-11-16 16:36:03'),(650,1,'Update Transaction At 2025-11-16 09:11 am','2025-11-16 16:36:03'),(651,1,'Update Transaction At 2025-11-16 09:11 am','2025-11-16 16:36:08'),(652,1,'Update Transaction At 2025-11-16 09:11 am','2025-11-16 16:36:08'),(653,1,'Update Transaction At 2025-11-16 09:11 am','2025-11-16 16:36:08'),(654,1,'Update Transaction At 2025-11-16 09:11 am','2025-11-16 16:36:08'),(655,1,'Update Transaction At 2025-11-16 09:11 am','2025-11-16 16:36:08'),(656,1,'Update Transaction At 2025-11-16 09:11 am','2025-11-16 16:36:08'),(657,1,'Update Transaction At 2025-11-16 09:11 am','2025-11-16 16:36:08'),(658,1,'Update Transaction At 2025-11-16 09:11 am','2025-11-16 16:36:42'),(659,1,'Update Transaction At 2025-11-16 09:11 am','2025-11-16 16:36:42'),(660,1,'Update Transaction At 2025-11-16 09:11 am','2025-11-16 16:36:42'),(661,1,'Update Transaction At 2025-11-16 09:11 am','2025-11-16 16:36:42'),(662,1,'Update Transaction At 2025-11-16 09:11 am','2025-11-16 16:36:42'),(663,1,'Update Transaction At 2025-11-16 09:11 am','2025-11-16 16:36:42'),(664,1,'Update Transaction At 2025-11-16 09:11 am','2025-11-16 16:36:42'),(665,1,'Update Transaction At 2025-11-16 09:11 am','2025-11-16 16:59:07'),(666,1,'Update Transaction At 2025-11-16 10:11 am','2025-11-16 17:01:04'),(667,1,'Update Transaction At 2025-11-16 10:11 am','2025-11-16 17:01:28'),(668,1,'Logout At 2025-11-16 10:11 am','2025-11-16 17:01:55'),(669,NULL,'Update Transaction At 2025-11-16 10:11 am','2025-11-16 17:03:44'),(670,305,'Login At 2025-11-16 10:11 am','2025-11-16 17:03:44'),(671,305,'Logout At 2025-11-16 10:11 am','2025-11-16 17:07:02'),(672,NULL,'Update Transaction At 2025-11-16 10:11 am','2025-11-16 17:07:09'),(673,1,'Login At 2025-11-16 10:11 am','2025-11-16 17:07:09'),(674,1,'Logout At 2025-11-16 17:11 pm','2025-11-16 17:54:10'),(675,NULL,'Update Transaction At 2025-11-16 17:11 pm','2025-11-16 17:54:15'),(676,305,'Login At 2025-11-16 17:11 pm','2025-11-16 17:54:15'),(677,305,'Logout At 2025-11-16 18:11 pm','2025-11-16 18:19:03'),(678,NULL,'Update Transaction At 2025-11-16 18:11 pm','2025-11-16 18:19:24'),(679,1,'Login At 2025-11-16 18:11 pm','2025-11-16 18:19:24'),(680,1,'Logout At 2025-11-16 18:11 pm','2025-11-16 18:20:09'),(681,NULL,'Update Transaction At 2025-11-16 18:11 pm','2025-11-16 18:21:02'),(682,NULL,'Update Transaction At 2025-11-16 18:11 pm','2025-11-16 18:21:19'),(683,305,'Login At 2025-11-16 18:11 pm','2025-11-16 18:21:19'),(684,305,'Logout At 2025-11-16 18:11 pm','2025-11-16 18:21:36'),(685,NULL,'Update Transaction At 2025-11-16 18:11 pm','2025-11-16 18:22:23'),(686,305,'Login At 2025-11-16 18:11 pm','2025-11-16 18:22:23'),(687,305,'Logout At 2025-11-16 18:11 pm','2025-11-16 18:26:15'),(688,NULL,'Update Transaction At 2025-11-16 18:11 pm','2025-11-16 18:26:42'),(689,305,'Login At 2025-11-16 18:11 pm','2025-11-16 18:26:42'),(690,305,'Logout At 2025-11-16 18:11 pm','2025-11-16 18:27:51'),(691,NULL,'Update Transaction At 2025-11-16 18:11 pm','2025-11-16 18:27:58'),(692,311,'Login At 2025-11-16 18:11 pm','2025-11-16 18:27:58'),(693,311,'Logout At 2025-11-16 18:11 pm','2025-11-16 18:28:08'),(694,NULL,'Update Transaction At 2025-11-16 18:11 pm','2025-11-16 18:28:13'),(695,1,'Login At 2025-11-16 18:11 pm','2025-11-16 18:28:13'),(696,1,'Logout At 2025-11-16 18:11 pm','2025-11-16 18:28:39'),(697,NULL,'Update Transaction At 2025-11-16 18:11 pm','2025-11-16 18:29:04'),(698,NULL,'Update Transaction At 2025-11-16 18:11 pm','2025-11-16 18:29:17'),(699,312,'Login At 2025-11-16 18:11 pm','2025-11-16 18:29:17'),(700,312,'Logout At 2025-11-16 18:11 pm','2025-11-16 18:29:23'),(701,NULL,'Update Transaction At 2025-11-16 18:11 pm','2025-11-16 18:29:28'),(702,1,'Login At 2025-11-16 18:11 pm','2025-11-16 18:29:28'),(703,1,'Logout At 2025-11-16 18:11 pm','2025-11-16 18:35:49'),(704,NULL,'Update Transaction At 2025-11-16 18:11 pm','2025-11-16 18:35:57'),(705,311,'Login At 2025-11-16 18:11 pm','2025-11-16 18:35:57'),(706,311,'Logout At 2025-11-16 18:11 pm','2025-11-16 18:36:48'),(707,NULL,'Update Transaction At 2025-11-16 18:11 pm','2025-11-16 18:36:53'),(708,1,'Login At 2025-11-16 18:11 pm','2025-11-16 18:36:53'),(709,NULL,'Update Transaction At 2025-12-01 22:12 pm','2025-12-01 22:54:36'),(710,1,'Login At 2025-12-01 22:12 pm','2025-12-01 22:54:36'),(711,1,'Update Transaction At 2025-12-01 22:12 pm','2025-12-01 22:54:51'),(712,1,'Update Transaction At 2025-12-01 22:12 pm','2025-12-01 22:55:20'),(713,1,'Update Transaction At 2025-12-01 22:12 pm','2025-12-01 22:55:20'),(714,1,'Update Transaction At 2025-12-01 22:12 pm','2025-12-01 22:55:20'),(715,1,'Update Transaction At 2025-12-01 22:12 pm','2025-12-01 22:55:20'),(716,1,'Update Transaction At 2025-12-01 22:12 pm','2025-12-01 22:55:20'),(717,1,'Update Transaction At 2025-12-01 22:12 pm','2025-12-01 22:55:20'),(718,1,'Update Transaction At 2025-12-01 22:12 pm','2025-12-01 22:55:20'),(719,1,'Update Transaction At 2025-12-01 22:12 pm','2025-12-01 22:55:30'),(720,1,'Update Transaction At 2025-12-01 22:12 pm','2025-12-01 22:55:30'),(721,1,'Update Transaction At 2025-12-01 22:12 pm','2025-12-01 22:55:30'),(722,1,'Update Transaction At 2025-12-01 22:12 pm','2025-12-01 22:55:30'),(723,1,'Update Transaction At 2025-12-01 22:12 pm','2025-12-01 22:55:30'),(724,1,'Update Transaction At 2025-12-01 22:12 pm','2025-12-01 22:55:30'),(725,1,'Update Transaction At 2025-12-01 22:12 pm','2025-12-01 22:55:30'),(726,1,'Update Transaction At 2025-12-01 22:12 pm','2025-12-01 22:55:44'),(727,1,'Update Transaction At 2025-12-01 22:12 pm','2025-12-01 22:56:00'),(728,1,'Update Transaction At 2025-12-01 22:12 pm','2025-12-01 22:57:38'),(729,1,'Logout At 2025-12-01 22:12 pm','2025-12-01 22:58:27');
/*!40000 ALTER TABLE `logs` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `meeting_appointments`
--

DROP TABLE IF EXISTS `meeting_appointments`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `meeting_appointments` (
  `id` int NOT NULL AUTO_INCREMENT,
  `resident_id` int DEFAULT NULL,
  `meeting_datetime` datetime DEFAULT CURRENT_TIMESTAMP,
  `meeting_with` varchar(255) CHARACTER SET utf8mb4  NOT NULL,
  `purpose` varchar(255) CHARACTER SET utf8mb4  DEFAULT NULL,
  `location` varchar(255) CHARACTER SET utf8mb4  DEFAULT NULL,
  `status` enum('Pending','Upcoming','Completed','Cancelled') CHARACTER SET utf8mb4  DEFAULT 'Pending',
  `details` text CHARACTER SET utf8mb4 ,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `deleted` int DEFAULT '0',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 ;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `meeting_appointments`
--

LOCK TABLES `meeting_appointments` WRITE;
/*!40000 ALTER TABLE `meeting_appointments` DISABLE KEYS */;
INSERT INTO `meeting_appointments` VALUES (7,NULL,'2025-07-31 23:09:00','today','today','today','Pending','today','2025-07-20 15:09:33','2025-07-20 15:09:33',0);
/*!40000 ALTER TABLE `meeting_appointments` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `officials`
--

DROP TABLE IF EXISTS `officials`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `officials` (
  `id` int NOT NULL AUTO_INCREMENT,
  `position` varchar(255) CHARACTER SET utf8mb4  NOT NULL,
  `name` varchar(255) CHARACTER SET utf8mb4  NOT NULL,
  `contact` varchar(255) CHARACTER SET utf8mb4  DEFAULT NULL,
  `email` varchar(255) CHARACTER SET utf8mb4  DEFAULT NULL,
  `photo` longtext CHARACTER SET utf8mb4 ,
  PRIMARY KEY (`id`),
  UNIQUE KEY `position` (`position`)
) ENGINE=InnoDB AUTO_INCREMENT=27 DEFAULT CHARSET=utf8mb4 ;
/*!40101 SET character_set_client = @saved_cs_client */;


--
-- Table structure for table `platon`
--

DROP TABLE IF EXISTS `platon`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `platon` (
  `id` int NOT NULL AUTO_INCREMENT,
  `sy_id` int DEFAULT NULL,
  `section_id` int DEFAULT NULL,
  `name` varchar(245) DEFAULT NULL,
  `user_id` int DEFAULT NULL,
  `deleted` int DEFAULT '0',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=14 DEFAULT CHARSET=utf8mb4 ;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `platon`
--

LOCK TABLES `platon` WRITE;
/*!40000 ALTER TABLE `platon` DISABLE KEYS */;
INSERT INTO `platon` VALUES (12,5,NULL,'PLATON1',310,0),(13,4,NULL,'PLATOON 2',301,1);
/*!40000 ALTER TABLE `platon` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `platoon_student`
--

DROP TABLE IF EXISTS `platoon_student`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `platoon_student` (
  `id` int NOT NULL AUTO_INCREMENT,
  `user_id` int DEFAULT NULL,
  `platoon_id` int DEFAULT NULL,
  `deleted` int DEFAULT '0',
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=21 DEFAULT CHARSET=utf8mb4 ;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `platoon_student`
--

LOCK TABLES `platoon_student` WRITE;
/*!40000 ALTER TABLE `platoon_student` DISABLE KEYS */;
INSERT INTO `platoon_student` VALUES (13,303,12,1,'2025-11-16 17:08:01'),(14,304,12,1,'2025-11-16 17:08:01'),(15,305,12,0,'2025-11-16 17:08:01'),(16,306,12,0,'2025-11-16 17:08:01'),(17,307,12,0,'2025-11-16 17:08:01'),(18,308,12,0,'2025-11-16 17:08:01'),(19,311,13,0,'2025-11-16 18:31:16'),(20,312,13,0,'2025-11-16 18:31:16');
/*!40000 ALTER TABLE `platoon_student` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `post_edits`
--

DROP TABLE IF EXISTS `post_edits`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `post_edits` (
  `id` int NOT NULL AUTO_INCREMENT,
  `post_id` int NOT NULL,
  `edited_by` varchar(255) CHARACTER SET utf8mb4  NOT NULL,
  `edited_at` datetime NOT NULL,
  `old_title` text CHARACTER SET utf8mb4 ,
  `new_title` text CHARACTER SET utf8mb4 ,
  `old_content` text CHARACTER SET utf8mb4 ,
  `new_content` text CHARACTER SET utf8mb4 ,
  PRIMARY KEY (`id`),
  KEY `post_id` (`post_id`),
  CONSTRAINT `post_edits_ibfk_1` FOREIGN KEY (`post_id`) REFERENCES `posts` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 ;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `post_edits`
--

LOCK TABLES `post_edits` WRITE;
/*!40000 ALTER TABLE `post_edits` DISABLE KEYS */;
/*!40000 ALTER TABLE `post_edits` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `posts`
--

DROP TABLE IF EXISTS `posts`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `posts` (
  `id` int NOT NULL AUTO_INCREMENT,
  `author` varchar(255) CHARACTER SET utf8mb4  NOT NULL,
  `post_type` varchar(50) CHARACTER SET utf8mb4  NOT NULL,
  `post_category` varchar(100) CHARACTER SET utf8mb4  NOT NULL,
  `title` varchar(255) CHARACTER SET utf8mb4  NOT NULL,
  `content` longtext CHARACTER SET utf8mb4  NOT NULL,
  `attachment` varchar(255) CHARACTER SET utf8mb4  DEFAULT NULL,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `history` tinyint(1) DEFAULT '0',
  `event_date` datetime DEFAULT NULL,
  `location` varchar(255) CHARACTER SET utf8mb4  DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=31 DEFAULT CHARSET=utf8mb4 ;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `posts`
--

LOCK TABLES `posts` WRITE;
/*!40000 ALTER TABLE `posts` DISABLE KEYS */;
INSERT INTO `posts` VALUES (25,'test','Announcement','Announcements & Memorandums','test','\r\n        ',NULL,'2025-09-29 23:36:28',0,'2025-09-29 23:36:00','test'),(26,'test','Memorandum','Announcements & Memorandums','test','\r\n        ',NULL,'2025-09-29 23:36:43',0,'2025-09-29 23:36:00','test'),(27,'test','Event','Announcements & Memorandums','test','\r\n        ',NULL,'2025-09-29 23:36:59',0,'2025-09-29 23:36:00','test'),(28,'test1','Normal Post','Environmental Services','test1','',NULL,'2025-09-29 23:37:14',0,'2025-09-29 23:37:00','test'),(29,'Marvin','Announcement','Announcements & Memorandums','dsafads','<ul><li>sfdsafdasfdaf</li></ul>','src/images/posting/uploads/6908a2a937421_Blue Marketing Agency Social Media Square Post.png','2025-11-03 20:40:09',0,'2025-11-03 20:39:00','fdasfdasfadsf'),(30,'Marvin','Event','Environmental Services','dsafdasf','<ul><li><span style=\"font-size: 16px;\">s</span></li></ul>','src/images/posting/uploads/6908a2ebed3dd_bc7024ea-ea62-467f-8f65-6c56eb851127.jpeg','2025-11-03 20:41:15',0,'2025-11-21 20:40:00','fdasfdasfadsf');
/*!40000 ALTER TABLE `posts` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `puroks`
--

DROP TABLE IF EXISTS `puroks`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `puroks` (
  `id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(50) CHARACTER SET utf8mb4  NOT NULL,
  `purok_leader_id` int DEFAULT NULL,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=20 DEFAULT CHARSET=utf8mb4 ;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `puroks`
--

LOCK TABLES `puroks` WRITE;
/*!40000 ALTER TABLE `puroks` DISABLE KEYS */;
INSERT INTO `puroks` VALUES (1,'Purok 1',NULL,'2025-07-16 01:11:46','2025-07-16 01:11:46'),(2,'Purok 2',NULL,'2025-07-16 01:11:46','2025-07-16 01:11:46'),(3,'Purok 3',NULL,'2025-07-16 01:11:46','2025-07-16 01:11:46'),(4,'Purok 4',NULL,'2025-07-16 01:11:46','2025-07-16 01:11:46'),(5,'Purok 5',NULL,'2025-07-16 01:11:46','2025-07-16 01:11:46'),(6,'Purok 6',NULL,'2025-07-16 01:11:46','2025-07-16 01:11:46'),(7,'Purok 7',NULL,'2025-07-24 14:21:54','2025-07-24 14:21:54'),(8,'Purok 8',NULL,'2025-07-24 14:21:54','2025-07-24 14:21:54'),(9,'Purok 9',NULL,'2025-07-24 14:21:54','2025-07-24 14:21:54'),(10,'Purok 10',NULL,'2025-07-24 14:21:54','2025-07-24 14:21:54'),(11,'Purok 11',NULL,'2025-07-24 14:21:54','2025-07-24 14:21:54'),(12,'Purok 12',NULL,'2025-07-24 14:21:54','2025-07-24 14:21:54'),(13,'Purok 13',NULL,'2025-07-24 14:21:54','2025-07-24 14:21:54'),(14,'Purok 14',NULL,'2025-07-24 14:21:54','2025-07-24 14:21:54'),(15,'Purok 15',NULL,'2025-07-24 14:21:54','2025-07-24 14:21:54'),(16,'Purok 16',NULL,'2025-07-24 14:21:54','2025-07-24 14:21:54'),(17,'Purok 17',NULL,'2025-07-24 14:21:54','2025-07-24 14:21:54'),(18,'Purok 18',NULL,'2025-07-24 14:21:54','2025-07-24 14:21:54'),(19,'Purok 19',NULL,'2025-07-24 14:21:54','2025-07-24 14:21:54');
/*!40000 ALTER TABLE `puroks` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `residents`
--

DROP TABLE IF EXISTS `residents`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `residents` (
  `id` int NOT NULL AUTO_INCREMENT,
  `first_name` varchar(100) DEFAULT NULL,
  `middle_name` varchar(100) DEFAULT NULL,
  `last_name` varchar(100) DEFAULT NULL,
  `name_extension` varchar(10) DEFAULT NULL,
  `gender` enum('Male','Female','Other') DEFAULT NULL,
  `username` varchar(100) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `email` varchar(150) DEFAULT NULL,
  `barangay_id_number` varchar(50) DEFAULT NULL,
  `barangay_id_image` varchar(255) DEFAULT NULL,
  `date_of_birth` date DEFAULT NULL,
  `age` int DEFAULT NULL,
  `place_of_birth` varchar(100) DEFAULT NULL,
  `civil_status` varchar(20) DEFAULT NULL,
  `religion` varchar(50) DEFAULT NULL,
  `spouse` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin,
  `num_children` int DEFAULT NULL,
  `children` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin,
  `contact_number` varchar(20) DEFAULT NULL,
  `purok` varchar(50) DEFAULT NULL,
  `address` text,
  `occupation` varchar(100) DEFAULT NULL,
  `monthly_income` decimal(10,2) DEFAULT NULL,
  `household_size` int DEFAULT NULL,
  `housing_type` varchar(50) DEFAULT NULL,
  `education` varchar(100) DEFAULT NULL,
  `senior_citizen` tinyint(1) DEFAULT NULL,
  `pwd` tinyint(1) DEFAULT NULL,
  `indigent` tinyint(1) DEFAULT NULL,
  `valid_id` varchar(255) DEFAULT NULL,
  `proof_of_income` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `indigent_type` set('None','Senior Citizen','PWD','Solo Parent','Underemployed','4Ps Beneficiary') DEFAULT 'None',
  PRIMARY KEY (`id`),
  UNIQUE KEY `username` (`username`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 ;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `residents`
--

LOCK TABLES `residents` WRITE;
/*!40000 ALTER TABLE `residents` DISABLE KEYS */;
/*!40000 ALTER TABLE `residents` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `section`
--

DROP TABLE IF EXISTS `section`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `section` (
  `id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(245) DEFAULT NULL,
  `deleted` int DEFAULT '0',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 ;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `section`
--

LOCK TABLES `section` WRITE;
/*!40000 ALTER TABLE `section` DISABLE KEYS */;
INSERT INTO `section` VALUES (1,'BSIT - ITA',1),(2,'BASIT - SECTION A',0),(3,'client0001',1);
/*!40000 ALTER TABLE `section` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `sy`
--

DROP TABLE IF EXISTS `sy`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `sy` (
  `id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(45) DEFAULT NULL,
  `deleted` int DEFAULT '0',
  `active` int DEFAULT '0',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 ;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `sy`
--

LOCK TABLES `sy` WRITE;
/*!40000 ALTER TABLE `sy` DISABLE KEYS */;
INSERT INTO `sy` VALUES (1,'2023-2024',1,0),(2,'2023-2024',0,0),(3,'2024-2025',0,0),(4,'2025-2026',0,1),(5,'2026-2027',0,0);
/*!40000 ALTER TABLE `sy` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `system_info`
--

DROP TABLE IF EXISTS `system_info`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `system_info` (
  `id` int NOT NULL AUTO_INCREMENT,
  `title` varchar(255) CHARACTER SET utf8mb4  DEFAULT NULL,
  `descriptions` varchar(255) CHARACTER SET utf8mb4  DEFAULT NULL,
  `version` varchar(50) CHARACTER SET utf8mb4  DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `city` varchar(50) CHARACTER SET utf8mb4  DEFAULT NULL,
  `province` varchar(50) CHARACTER SET utf8mb4  DEFAULT NULL,
  `zip_code` varchar(50) CHARACTER SET utf8mb4  DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 ;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `system_info`
--

LOCK TABLES `system_info` WRITE;
/*!40000 ALTER TABLE `system_info` DISABLE KEYS */;
INSERT INTO `system_info` VALUES (3,'BIMS',NULL,NULL,'2025-07-13 09:38:43',NULL,NULL,NULL);
/*!40000 ALTER TABLE `system_info` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `table_sms`
--

DROP TABLE IF EXISTS `table_sms`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `table_sms` (
  `id` int NOT NULL AUTO_INCREMENT,
  `contact_no` varchar(255) CHARACTER SET utf8mb4  DEFAULT NULL,
  `description` longtext CHARACTER SET utf8mb4 ,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `status` varchar(50) CHARACTER SET utf8mb4  DEFAULT 'PENDING',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 ;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `table_sms`
--

LOCK TABLES `table_sms` WRITE;
/*!40000 ALTER TABLE `table_sms` DISABLE KEYS */;
/*!40000 ALTER TABLE `table_sms` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `task_management`
--

DROP TABLE IF EXISTS `task_management`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `task_management` (
  `task_id` int NOT NULL AUTO_INCREMENT,
  `taskid` varchar(255) CHARACTER SET utf8mb4  DEFAULT NULL,
  `tasktitle` varchar(255) CHARACTER SET utf8mb4  DEFAULT NULL,
  `description` varchar(255) CHARACTER SET utf8mb4  DEFAULT NULL,
  `dueDate` date DEFAULT NULL,
  `assignedTo` varchar(255) CHARACTER SET utf8mb4  DEFAULT NULL,
  `createdBy` varchar(255) CHARACTER SET utf8mb4  DEFAULT NULL,
  `completed` varchar(255) CHARACTER SET utf8mb4  DEFAULT NULL,
  `completedAt` date DEFAULT NULL,
  `feedback` varchar(45) CHARACTER SET utf8mb4  DEFAULT NULL,
  PRIMARY KEY (`task_id`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 ;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `task_management`
--

LOCK TABLES `task_management` WRITE;
/*!40000 ALTER TABLE `task_management` DISABLE KEYS */;
INSERT INTO `task_management` VALUES (1,'1753021176756','dsafsda','fasfdaf','2025-07-20','ID1-marvunsuser5','ID1-marvunsuser5','true','2025-07-20',NULL),(2,'1753021482524','sdf','asfafdasfa','2025-07-20','ID1-marvunsuser5','ID1-marvunsuser5','true','2025-07-20',NULL),(3,'1753023606689','dsafdas','fdasfdasfadf','2025-07-20','ID1-marvunsuser5','ID1-marvunsuser5','true','2025-07-20',NULL),(4,'1753023650578','ddsafdsa','fdasfdafa','2025-07-20','ID201-ELLAH','ID1-marvunsuser5','false',NULL,NULL),(5,'1753023801768','dsafdsa','fdsafdsafdasf','2025-07-20','ID191-marvunsuser1','ID1-marvunsuser5','true','2025-07-20',NULL),(6,'1753024244672','NEW TASK FOR 1 ADMIN','NEW TASK FOR 1 ADMIN','2025-07-20','ID191-marvunsuser1','ID191-marvunsuser1','true','2025-07-20',NULL);
/*!40000 ALTER TABLE `task_management` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `user_profiles`
--

DROP TABLE IF EXISTS `user_profiles`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `user_profiles` (
  `id` int NOT NULL AUTO_INCREMENT,
  `user_id` int NOT NULL,
  `first_name` varchar(100) CHARACTER SET utf8mb4  NOT NULL,
  `middle_name` varchar(100) CHARACTER SET utf8mb4  DEFAULT NULL,
  `last_name` varchar(100) CHARACTER SET utf8mb4  NOT NULL,
  `name_extension` varchar(10) CHARACTER SET utf8mb4  DEFAULT NULL,
  `gender` varchar(10) CHARACTER SET utf8mb4  DEFAULT NULL,
  `birthdate` date DEFAULT NULL,
  `address` text CHARACTER SET utf8mb4 ,
  `purok_id` int DEFAULT NULL,
  `contact_number` varchar(20) CHARACTER SET utf8mb4  DEFAULT NULL,
  `email` varchar(100) CHARACTER SET utf8mb4  DEFAULT NULL,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 ;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `user_profiles`
--

LOCK TABLES `user_profiles` WRITE;
/*!40000 ALTER TABLE `user_profiles` DISABLE KEYS */;
/*!40000 ALTER TABLE `user_profiles` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `users` (
  `user_id` int NOT NULL AUTO_INCREMENT,
  `username` varchar(45) CHARACTER SET utf8mb4  DEFAULT NULL,
  `email` varchar(45) CHARACTER SET utf8mb4  DEFAULT NULL,
  `password` varchar(45) CHARACTER SET utf8mb4  DEFAULT NULL,
  `status` int DEFAULT '1' COMMENT '0= not active, 1 = actrive',
  `verify` tinyint DEFAULT '1' COMMENT '0 = not verify , 1 = verfit by admin, 2 = reject',
  `user_type` varchar(45) CHARACTER SET utf8mb4  DEFAULT '2' COMMENT '1 = admin,   2 = user, 3 courier, 4 = shops',
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `driver_status` int DEFAULT NULL COMMENT '0 = available, 1 = not available',
  `token` varchar(255) CHARACTER SET utf8mb4  DEFAULT NULL,
  `code` varchar(255) CHARACTER SET utf8mb4  DEFAULT NULL,
  `deleted` int DEFAULT '0',
  `account_first_name` varchar(255) CHARACTER SET utf8mb4  DEFAULT NULL,
  `account_last_name` varchar(255) CHARACTER SET utf8mb4  DEFAULT NULL,
  `account_display_name` varchar(255) CHARACTER SET utf8mb4  DEFAULT NULL,
  `billing_address` varchar(255) CHARACTER SET utf8mb4  DEFAULT NULL,
  `contact_no` varchar(255) CHARACTER SET utf8mb4  DEFAULT NULL,
  `no_of_block` int DEFAULT '0',
  `gender` varchar(255) CHARACTER SET utf8mb4  DEFAULT NULL,
  `account_middle_name` varchar(255) CHARACTER SET utf8mb4  DEFAULT NULL,
  `birthdate` date DEFAULT NULL,
  `birthplace` varchar(45) CHARACTER SET utf8mb4  DEFAULT NULL,
  `age` int DEFAULT NULL,
  `civil_status` varchar(255) CHARACTER SET utf8mb4  DEFAULT NULL,
  `citizenship` varchar(255) CHARACTER SET utf8mb4  DEFAULT NULL,
  `address` varchar(255) CHARACTER SET utf8mb4  DEFAULT NULL,
  `agree` int DEFAULT NULL,
  `phone` varchar(255) CHARACTER SET utf8mb4  DEFAULT NULL,
  `purok` int DEFAULT NULL,
  `barangay_id` varchar(45) CHARACTER SET utf8mb4  DEFAULT NULL,
  `val_status` varchar(255) CHARACTER SET utf8mb4  DEFAULT NULL,
  `religion` varchar(255) CHARACTER SET utf8mb4  DEFAULT NULL,
  `barang_file` varchar(255) CHARACTER SET utf8mb4  DEFAULT NULL,
  `barang_folder` varchar(255) CHARACTER SET utf8mb4  DEFAULT NULL,
  `s_firstname` varchar(255) CHARACTER SET utf8mb4  DEFAULT NULL,
  `s_lastname` varchar(255) CHARACTER SET utf8mb4  DEFAULT NULL,
  `s_middlename` varchar(255) CHARACTER SET utf8mb4  DEFAULT NULL,
  `s_date` varchar(255) CHARACTER SET utf8mb4  DEFAULT NULL,
  `s_placebirth` varchar(255) CHARACTER SET utf8mb4  DEFAULT NULL,
  `s_age` varchar(255) CHARACTER SET utf8mb4  DEFAULT NULL,
  `s_gender` varchar(255) CHARACTER SET utf8mb4  DEFAULT NULL,
  `occupation` varchar(255) CHARACTER SET utf8mb4  DEFAULT NULL,
  `monthly_income` varchar(255) CHARACTER SET utf8mb4  DEFAULT NULL,
  `household_size` varchar(255) CHARACTER SET utf8mb4  DEFAULT NULL,
  `housing_type` varchar(255) CHARACTER SET utf8mb4  DEFAULT NULL,
  `education` varchar(255) CHARACTER SET utf8mb4  DEFAULT NULL,
  `is_senior` int DEFAULT '0',
  `is_pwd` int DEFAULT '0',
  `is_indigent` int DEFAULT '0',
  `valid_id_folder` varchar(255) CHARACTER SET utf8mb4  DEFAULT NULL,
  `valid_id_file` varchar(255) CHARACTER SET utf8mb4  DEFAULT NULL,
  `upload_income_folder` varchar(255) CHARACTER SET utf8mb4  DEFAULT NULL,
  `upload_income_file` varchar(255) CHARACTER SET utf8mb4  DEFAULT NULL,
  `is_4ps` int DEFAULT '0',
  `sy_id` int DEFAULT NULL,
  `section_id` int DEFAULT NULL,
  `platoon_id` int DEFAULT NULL,
  `department_id` int DEFAULT NULL,
  `student_id` varchar(255)  DEFAULT NULL,
  PRIMARY KEY (`user_id`)
) ENGINE=InnoDB AUTO_INCREMENT=313 DEFAULT CHARSET=utf8mb4 ;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `users`
--

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` VALUES (1,'marvunsuser5','admin@gmail.com','admin123',1,1,'1','2024-10-06 20:10:10','2025-12-01 22:54:36',NULL,'deb9a1045561cd70c03478520eb06ad4','317693',0,'ADMIN','ADMIN','ADMIN',NULL,'+639755983121',0,NULL,'ADMIN',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0,0,0,NULL,NULL,NULL,NULL,0,NULL,NULL,NULL,NULL,NULL),(301,'officer1','officer1@gmail.com','1234',1,1,'2','2025-09-29 23:40:52','2025-11-16 18:31:58',NULL,'4a9c9e4ba3c9594b73b99420e24f3bde6f918bd3c2a69a4cbaa5237aab5758b6',NULL,0,NULL,NULL,NULL,NULL,'09755983121',0,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0,0,0,NULL,NULL,NULL,NULL,0,NULL,NULL,NULL,NULL,NULL),(302,'officer2','officer2@gmail.com','1234',1,1,'1','2025-09-29 23:41:02','2025-09-29 23:44:53',NULL,'c29568b215cbae4e0d29caae7555c92b',NULL,0,NULL,NULL,NULL,NULL,'09755983121',0,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0,0,0,NULL,NULL,NULL,NULL,0,NULL,NULL,NULL,NULL,NULL),(303,'STUDENT1','STUDENT1@gmail.com','1234',1,1,'5','2025-09-29 23:41:47','2025-10-11 22:28:17',NULL,'6c115ca812ffdaf4d1d326986e03e8dd',NULL,0,'STUDENT1','STUDENT1',NULL,NULL,NULL,0,'Male','STUDENT1','2014-03-07','ILIGAN CITY',NULL,'Single','FILIPINO','J. Rodriguez Interior, Poblacion, Caloocan, 1406 Metro Manila, Philippines',NULL,'09755983121',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0,0,0,NULL,NULL,NULL,NULL,0,NULL,NULL,5,NULL,NULL),(304,'admin12112313@gmail.com','marvinvillanea13333@gmail.com','admin12112313',1,1,'5','2025-10-10 22:12:47','2025-10-10 22:12:47',NULL,'737839452fe6e2dff3c725e0e5ae9c10',NULL,0,'marvin23','VILLANEA333',NULL,NULL,NULL,0,'Male','TAPERE33','2025-10-10','ILIGAN CITY',NULL,'Single','FILIPINO','J. Rodriguez Interior, Poblacion, Caloocan, 1406 Metro Manila, Philippines',NULL,'09755983121',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0,0,0,NULL,NULL,NULL,NULL,0,NULL,NULL,4,2,NULL),(305,'marvinvillanea1@gmail.com','marvinvillanea1@gmail.com','admin123',1,1,'5','2025-11-15 22:32:59','2025-11-16 18:26:42',NULL,'fd3df1590668b93ee745d8123a9bd6de','462655',0,'DSFDSAFDASF','VILLANEA',NULL,NULL,NULL,0,'Male','TAPERE','2025-11-15',NULL,NULL,NULL,NULL,NULL,1,'09755983121',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0,0,0,NULL,NULL,NULL,NULL,0,4,NULL,NULL,4,'333213'),(306,'marvinvillanea1@gmail.com','marvinvillanea1@gmail.com','admin123',1,1,'5','2025-11-15 22:33:03','2025-11-15 23:22:18',NULL,'135a56a667af6164428f5000a3a702b0','462655',0,'DSFDSAFDASF','VILLANEA',NULL,NULL,NULL,0,'Male','TAPERE','2025-11-15',NULL,NULL,NULL,NULL,NULL,1,'09755983121',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0,0,0,NULL,NULL,NULL,NULL,0,4,NULL,NULL,4,'333213'),(307,'marvinvillanea1@gmail.com','marvinvillanea1@gmail.com','admin123',1,1,'5','2025-11-15 23:05:54','2025-11-15 23:22:18',NULL,'b79324fa88833fbcc166a35e39f2253d','462655',0,'DSFDSAFDASF','VILLANEA',NULL,NULL,NULL,0,'Male','TAPERE','2025-11-15',NULL,NULL,NULL,NULL,NULL,1,'09755983121',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0,0,0,NULL,NULL,NULL,NULL,0,4,2,NULL,4,'3332134'),(308,'marvinvillanea1@gmail.com','marvinvillanea1@gmail.com','admin123',1,1,'5','2025-11-15 23:22:18','2025-11-15 23:22:18',NULL,'30b70efa42e2f8cfb498f91b51857830','462655',0,'DSFDSAFDASF','VILLANEA',NULL,NULL,NULL,0,'Male','TAPERE','2025-11-08',NULL,NULL,NULL,NULL,NULL,1,'09755983121',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0,0,0,NULL,NULL,NULL,NULL,0,4,2,NULL,5,'STUID0000011'),(309,'officer1','officer1222@gmail.com','',1,1,'1','2025-11-16 16:59:56','2025-11-16 17:01:04',NULL,'4c25635d5fa24366af6ba949d9638630',NULL,0,'DSFDSAFDASF','VILLANEA',NULL,NULL,'09755983121',0,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0,0,0,NULL,NULL,NULL,NULL,0,NULL,NULL,NULL,NULL,NULL),(310,'marvinvillanea1222@gmail.com','officer1222333@gmail.com','admin123',1,1,'2','2025-11-16 17:01:20','2025-11-16 17:01:28',NULL,'57f00f1d5099d04dd21c1cc8c9b42e62',NULL,0,'DSFDSAFDASFdsafdsa','fdsafdsafsda',NULL,NULL,'09755983121',0,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0,0,0,NULL,NULL,NULL,NULL,0,NULL,NULL,NULL,NULL,NULL),(311,'000001111','student000001111@gmail.com','admin123',1,1,'5','2025-11-16 18:21:02','2025-11-16 18:35:57',NULL,'0dd890503c09b5f7df61f2e472a6b1c1','170517',0,'000001111','000001111',NULL,NULL,NULL,0,'Female','000001111','2007-01-30',NULL,NULL,NULL,NULL,NULL,1,'09755983121',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0,0,0,NULL,NULL,NULL,NULL,0,4,2,NULL,4,'000001111'),(312,'000001222','sstudent000001222@gmail.com','admin123',1,1,'5','2025-11-16 18:29:04','2025-12-01 22:55:44',NULL,'64293930523d8efaa3eec0f5dbde8244','122415',1,'000001222','000001222',NULL,NULL,NULL,0,'Male','000001222','2007-01-30',NULL,NULL,NULL,NULL,NULL,1,'09755983121',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0,0,0,NULL,NULL,NULL,NULL,0,4,2,NULL,5,'000001222');
/*!40000 ALTER TABLE `users` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Temporary view structure for view `v_resident_list_details`
--

DROP TABLE IF EXISTS `v_resident_list_details`;
/*!50001 DROP VIEW IF EXISTS `v_resident_list_details`*/;
SET @saved_cs_client     = @@character_set_client;
/*!50503 SET character_set_client = utf8mb4 */;
/*!50001 CREATE VIEW `v_resident_list_details` AS SELECT 
 1 AS `created_at`,
 1 AS `year_created`,
 1 AS `month_created`,
 1 AS `purok`,
 1 AS `account_first_name`,
 1 AS `account_middle_name`,
 1 AS `account_last_name`,
 1 AS `gender`,
 1 AS `citizenship`,
 1 AS `address`,
 1 AS `birthplace`,
 1 AS `phone`,
 1 AS `religion`,
 1 AS `occupation`,
 1 AS `monthly_income`,
 1 AS `birthdate`,
 1 AS `age`,
 1 AS `category`,
 1 AS `civil_status`,
 1 AS `is_4ps`,
 1 AS `is_pwd`,
 1 AS `is_indigent`,
 1 AS `Underemployed`,
 1 AS `household_size`,
 1 AS `housing_type`,
 1 AS `education`,
 1 AS `s_firstname`,
 1 AS `s_middlename`,
 1 AS `s_lastname`,
 1 AS `s_date`,
 1 AS `s_placebirth`,
 1 AS `s_age`,
 1 AS `s_gender`,
 1 AS `user_id`,
 1 AS `user_type`,
 1 AS `deleted`,
 1 AS `status`*/;
SET character_set_client = @saved_cs_client;

--
-- Table structure for table `view_page`
--

DROP TABLE IF EXISTS `view_page`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `view_page` (
  `id` int NOT NULL AUTO_INCREMENT,
  `user_id` int DEFAULT NULL,
  `datetime` datetime DEFAULT CURRENT_TIMESTAMP,
  `token` varchar(255) CHARACTER SET utf8mb4  DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=8988 DEFAULT CHARSET=utf8mb4 ;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `view_page`
--

LOCK TABLES `view_page` WRITE;
/*!40000 ALTER TABLE `view_page` DISABLE KEYS */;
INSERT INTO `view_page` VALUES (8546,NULL,'2025-07-13 17:50:24','b11144d06ba9d3ba50b6f7791b48de72'),(8547,NULL,'2025-07-13 17:50:37','8c147ba62c129f58a4219fd8a4855f32'),(8548,NULL,'2025-07-13 17:52:03','ff9c0efa339415d85d85676d5303da1f'),(8549,NULL,'2025-07-13 17:52:58','9862ec172129004b2859f19956b1cf20'),(8550,NULL,'2025-07-13 17:53:07','6ab50cf998aca10a179a91bb65391b7f'),(8551,NULL,'2025-07-13 17:55:16','6c9727697d56e7cbfe9c050b8d9be3cc'),(8552,NULL,'2025-07-13 20:54:00','86daaa5be0f0f0b9e88a865dab9fb307'),(8553,NULL,'2025-07-13 20:54:04','80fd1991f0cc5175cf8505a9fb308f7c'),(8554,NULL,'2025-07-13 22:49:16','5a68448d4586df82bc782e6dab03a678'),(8555,NULL,'2025-07-13 22:51:21','e7d3664f50cb323d4442ef024c5e2d6e'),(8556,NULL,'2025-07-13 22:51:57','aa9f7ca1d15f68ac45410dc09fb400c7'),(8557,NULL,'2025-07-13 22:51:57','00a8307bb8c650407c11212dace20ae2'),(8558,NULL,'2025-07-13 22:52:46','6a51caf76fea60748e01c9e45f7a5783'),(8559,NULL,'2025-07-13 22:56:21','322763946b79059ae2da47469cf35d64'),(8560,NULL,'2025-07-13 22:57:13','3c44277f11bbc937cd8a95707b9c0de9'),(8561,NULL,'2025-07-13 22:57:23','c1dc4954760d56d87c9934db060a2c15'),(8562,NULL,'2025-07-13 23:02:03','e624d71680d68655f4f8e8bd9fdc3090'),(8563,NULL,'2025-07-13 23:02:06','4e5d361ca7caf2e9c22396247747fcb2'),(8564,NULL,'2025-07-13 23:02:38','ebc75fa03cb84d57ac7751761bc19330'),(8565,NULL,'2025-07-13 23:03:22','bf5a9778d9dd8824a1f45c86c4fa15ef'),(8566,NULL,'2025-07-13 23:03:29','388fee8b05f0b3944b0870ccdd4912d4'),(8567,NULL,'2025-07-13 23:05:11','1372ff521f8257c30bfc8ef3713896b1'),(8568,NULL,'2025-07-13 23:05:41','2d65d0a93f599fb08335b2fcbcdc259e'),(8569,NULL,'2025-07-13 23:21:26','d892fad3abcd2e6b348de6283feb1a2c'),(8570,NULL,'2025-07-14 08:59:49','aa51304ef8a626774adda10f2a5f6813'),(8571,NULL,'2025-07-14 09:00:53','14ecf4805ea83e7955af46fd2718b8a1'),(8572,NULL,'2025-07-14 09:42:21','6646fedc25981a4063ef619805333245'),(8573,NULL,'2025-07-14 09:43:04','42abb7fe4f6c44dd939e80fd061d48ce'),(8574,NULL,'2025-07-14 22:57:33','af08f1b1a9178037ead1da58c5da2c1b'),(8575,NULL,'2025-07-14 22:58:16','c23d73e8aad003bd4b45dd569d990303'),(8576,NULL,'2025-07-14 22:58:57','94f2c75f57c20ec9ca67af0b6a9f0b7c'),(8577,NULL,'2025-07-14 23:07:55','f972397d704a1b493f0cca46ccebcae8'),(8578,NULL,'2025-07-14 23:10:25','a3b39687ee28bec34fc05a56e93a9360'),(8579,NULL,'2025-07-14 23:12:09','75005c95cc6cce9ec83df07553e6080d'),(8580,NULL,'2025-07-14 23:12:34','5fa91c81482e66a5cecac641cd79f7e4'),(8581,NULL,'2025-07-15 22:34:13','fb3f8e291c2e8afd566c23fe987fcb14'),(8582,NULL,'2025-07-16 21:22:09','04410621480e83f4cafa68449e09f4a5'),(8583,NULL,'2025-07-16 21:53:34','5a3d5aaf7003f64aee7cbe964cb72496'),(8584,NULL,'2025-07-16 21:54:23','e18117351931ae35f50fc84f11d17fe1'),(8585,NULL,'2025-07-16 22:10:32','cd3baa7e90ef521d57f5e4fb76c2ec1c'),(8586,NULL,'2025-07-16 22:21:48','c0aa0d9f2df5041fb20c1ca2ec0be88c'),(8587,NULL,'2025-07-16 23:11:20','e49076590a353029ac8abfa77ad3083f'),(8588,NULL,'2025-07-16 23:18:21','2ac7cdefb44a893c10de34d543953b60'),(8589,NULL,'2025-07-16 23:19:49','35f8704b7e8226cde4e51e04c7c48306'),(8590,NULL,'2025-07-16 23:23:17','aa4129f8a8064215707d41819d55a9e0'),(8591,NULL,'2025-07-16 23:23:17','b40e8dc07a5c399068045900ea5f8f4d'),(8592,NULL,'2025-07-16 23:23:38','0a829f9b7426e6c2d990b21c3f7e7d0e'),(8593,NULL,'2025-07-16 23:25:30','3ee6adb48e35618428b85e478f39bb75'),(8594,NULL,'2025-07-16 23:25:39','ae03c616598d21b7b984c78422618dd9'),(8595,NULL,'2025-07-16 23:29:43','54a17276169eccd77cf4b06086fedc42'),(8596,NULL,'2025-07-16 23:29:43','260349bcf7a86258c47a0d0acc126fb1'),(8597,NULL,'2025-07-16 23:29:49','2d2e58635b3657feac2694ecbac55f23'),(8598,NULL,'2025-07-16 23:29:59','432f666a00ab8e88e664d401bfa64ee5'),(8599,NULL,'2025-07-16 23:30:07','c931321e92cc582564f18ba529f28eaf'),(8600,NULL,'2025-07-16 23:33:08','42eef530fb15a69041f99a97615d4bfa'),(8601,NULL,'2025-07-16 23:33:36','10a46e88222659364c7487b3128888b4'),(8602,NULL,'2025-07-16 23:34:37','8007b4113ec765739c51462c9fe3171f'),(8603,NULL,'2025-07-16 23:34:41','26c8213d1f8ff2990b2a5ddfbca1f807'),(8604,NULL,'2025-07-16 23:35:55','27e7a9813154e72facbe680f9d621579'),(8605,NULL,'2025-07-16 23:36:18','f01fcb015163821a30b086059a7eed52'),(8606,NULL,'2025-07-16 23:36:51','1adb00c08ba909d5fe09d689d938e929'),(8607,NULL,'2025-07-16 23:38:01','34860ecd7a02c5e25ab5dcdfd5a65fd5'),(8608,NULL,'2025-07-16 23:38:56','f897bc2b8626afe50144e62e1555c006'),(8609,NULL,'2025-07-16 23:39:01','b4ef85eb2e67c9b6031ecd2f1968aab3'),(8610,NULL,'2025-07-16 23:39:16','55685694f94a7041fe87c8467270a805'),(8611,NULL,'2025-07-20 00:36:12','8b775c7bc0772a7766535c4ea530bbec'),(8612,NULL,'2025-07-20 00:36:15','09daac9609a243d8f8b52de3015ceb86'),(8613,NULL,'2025-07-20 00:36:21','1892970d41649ebb544d6300acd86069'),(8614,NULL,'2025-07-20 00:41:17','d1105e2a62d42b4b0af5417376dabadf'),(8615,NULL,'2025-07-20 00:49:33','c6acc0734a644408314fc0ec387bb19d'),(8616,NULL,'2025-07-20 00:50:23','152588fb32d284c712f66da09fef62d7'),(8617,NULL,'2025-07-20 01:20:58','05d7b276bfb03f32868633556a6c10d8'),(8618,NULL,'2025-07-20 01:44:32','4f9b39dd90d0fa6fd41d04b76daae101'),(8619,NULL,'2025-07-20 02:52:43','f6610734e6ab0f1c344d02dda41ec18b'),(8620,NULL,'2025-07-20 02:53:15','44efbf0912b376551aa295deb468f412'),(8621,NULL,'2025-07-20 02:55:07','abef41c0e75a475b19226f7b8495d48f'),(8622,NULL,'2025-07-20 02:55:20','21e12e7712f822f60f9602799268c18a'),(8623,NULL,'2025-07-20 02:58:17','10feb60c77719ed5c23f8d0c3956fce7'),(8624,NULL,'2025-07-20 02:58:39','95fc50e39b59041f1742dba02d7b9456'),(8625,NULL,'2025-07-20 03:01:12','b64838945a7f4e5d097bfc1aa5574d95'),(8626,NULL,'2025-07-20 03:41:29','96aac90618b4d00a8409d52a8203d599'),(8627,NULL,'2025-07-20 03:59:02','bd46d458c271f34289967dcd8fa13009'),(8628,NULL,'2025-07-20 04:00:29','7e86cb4c2972f7e08532fcfe26c01018'),(8629,NULL,'2025-07-20 04:00:32','0621dcd97100e2ccb3262bf0f37f4087'),(8630,NULL,'2025-07-20 04:07:53','f34eeff704269e18c0deba9535f4bc34'),(8631,NULL,'2025-07-20 04:55:00','31047d7aa85c137cbc6a436191350a47'),(8632,NULL,'2025-07-20 04:55:00','c19b86f3e4a50dbb86308dec61bf2366'),(8633,NULL,'2025-07-20 04:55:18','d93f78184ae46991c74a7394e8e796bc'),(8634,NULL,'2025-07-20 04:55:48','af4a742c5902b57c0a2219df68870b11'),(8635,NULL,'2025-07-20 12:57:13','28117a548a11f347e11454a759e7a4d5'),(8636,NULL,'2025-07-20 13:19:12','c15b50eb2c49186d10b327433e68ab53'),(8637,NULL,'2025-07-20 13:21:12','64021d096f464a9b9d0d53d9cb660961'),(8638,NULL,'2025-07-20 13:29:49','ddb3c7fdf885300c2ef6041ef3a9f5ec'),(8639,NULL,'2025-07-20 13:30:30','6f3d1f2ebe2a091471d19857e7b59ddf'),(8640,NULL,'2025-07-20 13:58:17','85fd80ff2de808501d5740c7508b8123'),(8641,NULL,'2025-07-20 14:00:19','5bff653b74dd430366f78f5a9c29b3be'),(8642,NULL,'2025-07-20 14:00:33','e920518dad6eae4899ee14eff96e622b'),(8643,NULL,'2025-07-20 14:00:54','e2213e59c2da5efb2a376179ce82a79c'),(8644,NULL,'2025-07-20 14:00:57','bd86d21d2b67c6e7b200ac1e7c87ada4'),(8645,NULL,'2025-07-20 14:05:20','5a845bd04deeb42be00323193bd592e3'),(8646,NULL,'2025-07-20 14:18:24','dbccbb787ac9b5fa8bf6e8afff84121c'),(8647,NULL,'2025-07-20 14:41:24','e22d8332ce041c09e35baa41d6ebcc86'),(8648,NULL,'2025-07-20 14:59:58','6b165823fd3dedb7715b271c1774f7b8'),(8649,NULL,'2025-07-20 15:00:08','3146e86c2eb2ef6287afc06008676c87'),(8650,NULL,'2025-07-20 15:03:43','637424ed1ee595719107a30094e126cf'),(8651,NULL,'2025-07-20 15:35:56','fa79fdc76b30ef77c4318248e5467777'),(8652,NULL,'2025-07-20 15:36:31','77f0ac9b903336f40fda7e8b8f93e29b'),(8653,NULL,'2025-07-20 15:37:01','a86171c0db3e7862a159def7c094a2a3'),(8654,NULL,'2025-07-20 15:42:15','dfc0c2dbbed150984dd882c6fc46f48b'),(8655,NULL,'2025-07-20 15:43:23','c9c2c0d83335b6a7bd1ccc3102f9da7e'),(8656,NULL,'2025-07-20 15:43:46','840b30b8cd7ec55329e0ba50280a304f'),(8657,NULL,'2025-07-20 15:49:03','bc214e79cc379edea948dcffd08a7519'),(8658,NULL,'2025-07-20 15:51:12','486bf4416277a5b331ff11085d3dc015'),(8659,NULL,'2025-07-20 15:52:19','1c522d1a8705068e427ca43c81e9ea5e'),(8660,NULL,'2025-07-20 15:52:32','3d77b27d2efdc28c8c004222d8f2fe67'),(8661,NULL,'2025-07-20 15:53:37','0288e6298ea34e7c17ee92a13041dcca'),(8662,NULL,'2025-07-20 15:54:27','f917eb2a95789eba53c75d38a1f5f3c7'),(8663,NULL,'2025-07-20 16:00:12','fbe5ffe41ec66ce123048a6063d6dd63'),(8664,NULL,'2025-07-20 16:00:18','1c4be5f3b96364490619d336982c6409'),(8665,NULL,'2025-07-20 16:00:25','f1a513651b115bd741551436e667f9ce'),(8666,NULL,'2025-07-20 16:00:46','e33f3589186b69789fa9e4e509e78015'),(8667,NULL,'2025-07-20 16:02:10','2db6164585484cd928fa56fd2e3a8023'),(8668,NULL,'2025-07-20 23:00:54','880e7c7eb5a7312f68abb569f60e90e4'),(8669,NULL,'2025-07-20 23:01:36','6aa7cdda9611869c46fdc583cbee76e4'),(8670,NULL,'2025-07-20 23:01:44','80d040c19f9b3767b2cebccb516ccb4c'),(8671,NULL,'2025-07-20 23:03:08','6efebbfc20aba9dd88d55879caef1db8'),(8672,NULL,'2025-07-20 23:03:29','55c7088ad04ec149f57ae0ca4c75301f'),(8673,NULL,'2025-07-20 23:10:57','a9dd92a785fd6a2e81f75e6754162a58'),(8674,NULL,'2025-07-20 23:11:13','48b2d24d66449086b5e021e36be53491'),(8675,NULL,'2025-07-20 23:11:48','e1e559a1b20650327be2059563b2bc9a'),(8676,NULL,'2025-07-21 23:54:14','7454ca85333e92a7a74fe73de3e0a0e1'),(8677,NULL,'2025-07-22 17:41:20','bb1e67ffcdb9b56bdbcbff67869f658e'),(8678,NULL,'2025-07-22 17:46:03','cf0c955c71bf424bd4819c824e183aa1'),(8679,NULL,'2025-07-22 17:48:13','3a909113d9f75601f5eeeb33d6ffef75'),(8680,NULL,'2025-07-23 09:29:32','d463ca5f2669b0245cb353d28d954ba8'),(8681,NULL,'2025-07-23 09:36:05','5bad80ef269b608b6462e811b73025e5'),(8682,NULL,'2025-07-23 09:51:38','2e8f3a2a040deb4e6cfe68f3d8c97473'),(8683,NULL,'2025-07-24 00:46:25','2b7026107153982a3791a8a04bc3c7fa'),(8684,NULL,'2025-07-24 00:47:00','f826e1378e23c37f7fefa563c46e3142'),(8685,NULL,'2025-07-24 00:47:58','ad59fe49f072e1e3bc3219d2997b394d'),(8686,NULL,'2025-07-24 00:48:04','81a1890a8b3a51c69eff9b593f5e9dfe'),(8687,NULL,'2025-07-24 00:52:56','95fce10cc28bb2ec50b83b5a41c988ac'),(8688,NULL,'2025-07-24 01:25:44','eeb53436d827e69891faff8713d810f3'),(8689,NULL,'2025-07-24 01:25:49','1ad53b2f83a03e8db572371db84e10d5'),(8690,NULL,'2025-07-24 01:26:00','53d5d67579bb00f9571147a60c50f7cd'),(8691,NULL,'2025-07-24 01:28:44','8980d8433095ec47fcde03a407355c85'),(8692,NULL,'2025-07-24 01:51:37','bc0ae83ddc9174f8f5c599dc17b757a2'),(8693,NULL,'2025-07-24 01:55:25','e4d69b59c8248cbfc53aa3fc9cc8a006'),(8694,NULL,'2025-07-24 02:00:57','c0520e7971499889227d508263661588'),(8695,NULL,'2025-07-24 13:16:24','0cbc24705f8857fe0943f5555d825b3b'),(8696,NULL,'2025-07-24 13:16:25','2e0f0c6126580b68fad8e82937a9317d'),(8697,NULL,'2025-07-24 15:04:25','e7cc7ba642e8ac3b806797011ec9103b'),(8698,NULL,'2025-07-24 15:04:37','0aeedb5438e180153f7eec6b1c4d31e1'),(8699,NULL,'2025-07-24 17:00:59','d014b2ecce3312f796d4cfe0fcb3fbea'),(8700,NULL,'2025-07-24 17:04:50','931c3789c92bd4b34dc17bd4b4698b48'),(8701,NULL,'2025-07-24 22:57:44','b7f016297adceed74b3ef769fb12c279'),(8702,NULL,'2025-07-24 23:13:24','8332dc20dec3b81d398e1c94f9a015b8'),(8703,NULL,'2025-07-24 23:16:50','bdd768749331cdcef256daa330dc6b65'),(8704,NULL,'2025-07-24 23:19:06','e04448df2e8cb816022c8618ca20f668'),(8705,NULL,'2025-07-24 23:28:10','dcbf0690c7b5ee09265641b64f49a3a6'),(8706,NULL,'2025-07-24 23:29:03','cd7cda5be22de1e496a8b7f002b0dd9d'),(8707,NULL,'2025-07-24 23:30:13','8f4bf2c41649a1a3357e421781adfd8f'),(8708,NULL,'2025-07-24 23:30:48','de6e80d8e342ee17b59f922daba239b3'),(8709,NULL,'2025-07-24 23:32:20','414fda8afb2990a78fbe53909bebb043'),(8710,NULL,'2025-07-24 23:33:17','b2bb5742c72927bb79c2d19f2f597ccc'),(8711,NULL,'2025-07-24 23:34:57','c81749bff6b8b38b1b80255482536aaa'),(8712,NULL,'2025-07-24 23:35:13','8042b6e7afdef6e108315b80ee283939'),(8713,NULL,'2025-07-24 23:36:19','15d1df8d9dbdb0791bb18f4a77c1afd1'),(8714,NULL,'2025-07-24 23:40:01','5abe37a7acf526286ed69cb4f62c7f17'),(8715,NULL,'2025-07-24 23:40:29','0aefb91f8e4dd3c4e69811dfffc61b88'),(8716,NULL,'2025-07-24 23:42:58','0f28408b4f1b1a4011ae283575392833'),(8717,NULL,'2025-07-24 23:43:56','eba3039fd17e3c63fdccb3edca1f7f68'),(8718,NULL,'2025-07-24 23:45:46','88f05c4daa207bfc6b63f775ab3ffffc'),(8719,NULL,'2025-07-24 23:46:44','54187bb467a499acd808351644ae4b47'),(8720,NULL,'2025-07-24 23:47:01','b3e640703d183ef89c6a09e97db183de'),(8721,NULL,'2025-07-24 23:47:18','654bc0341fe805f8ecea81394151db7d'),(8722,NULL,'2025-07-24 23:49:08','1dafe6456166aa4dedccc8e492e7663b'),(8723,NULL,'2025-07-24 23:50:21','cd9e8e8063a24a1631540adf401c2fc9'),(8724,NULL,'2025-07-24 23:50:36','4a4aef1f1d760221921fccd3b61de74f'),(8725,NULL,'2025-07-24 23:53:34','90786d332b2b18117ebaa2f25297437f'),(8726,NULL,'2025-07-24 23:53:45','7bd609efcd7c86acfa1e22af5ad2eb46'),(8727,NULL,'2025-07-24 23:54:50','1413b3a793442a00f61105c85dda5eee'),(8728,NULL,'2025-07-24 23:57:25','7c8a9b2c29dd9fe9558cd4edf83e7e75'),(8729,NULL,'2025-07-24 23:57:25','63f4fec2505afec5d225a46c446d9313'),(8730,NULL,'2025-07-24 23:59:38','a523b1bf6b411373d7f29184cdf80662'),(8731,NULL,'2025-07-25 00:01:06','b6f8f246f682eda8f040a26ef69537a9'),(8732,NULL,'2025-07-25 00:02:21','186e1bc5313337ad8778cf03848fabf1'),(8733,NULL,'2025-07-25 00:04:07','b7cef5d950ccc00c410d593162ddb040'),(8734,NULL,'2025-07-25 00:04:51','a569f7d5d36ca33bc0fac437f52e5d2f'),(8735,NULL,'2025-07-25 00:05:33','44bb7dd590c4b622be8ec6a6893ef28a'),(8736,NULL,'2025-07-25 00:08:35','e78cd86f27d28e6816a7d4090a84d233'),(8737,NULL,'2025-07-25 00:08:58','c68e9e3f2ce5a229468f6c0b50211edf'),(8738,NULL,'2025-07-25 00:09:23','ab7c12c0a13e90e950afff46aeaf3a80'),(8739,NULL,'2025-07-25 00:29:40','3dfa056d74556096ff990e73c1a4c84b'),(8740,NULL,'2025-07-25 00:30:43','37c7b774d3feb7e9677b521322a9a47c'),(8741,NULL,'2025-07-25 00:40:56','48ef5a4ba71b6b895ab405edd541d83d'),(8742,NULL,'2025-07-25 00:43:16','f4d11d2fff3e838165121f82a61beee8'),(8743,NULL,'2025-07-25 00:45:41','339e2ec9639a2a4c713833503b22c2c3'),(8744,NULL,'2025-07-25 00:45:41','6e7d47596be4a0638e86424d60254c14'),(8745,NULL,'2025-07-25 00:46:47','8e86f7ec30e66d5b644d4f8a822ea3c9'),(8746,NULL,'2025-07-25 00:50:27','6adc949edb7687295401e498dfc6c878'),(8747,NULL,'2025-07-25 00:50:27','2c048c43fd615e17b7f6e8ab3d12774f'),(8748,NULL,'2025-07-25 00:51:11','88297677ea6ef714c284a17e5de13693'),(8749,NULL,'2025-07-25 00:52:41','b2d89a1d62b38ddc4ea2ab384bce6d61'),(8750,NULL,'2025-07-25 00:56:15','b37e4574f47314afc867ba16a9f62641'),(8751,NULL,'2025-07-25 00:56:15','ff73485f66178083ef3f0923459cf38e'),(8752,NULL,'2025-07-25 00:56:56','1f47968872e3107cc1e17549a435bc54'),(8753,NULL,'2025-07-25 00:59:01','e45ea6a92808fd9f294b586a90b6d31a'),(8754,NULL,'2025-07-25 00:59:01','df058eeabaf2f92aa83ed7deb4b94718'),(8755,NULL,'2025-07-25 00:59:21','91efec53cd408ee898541759678a9691'),(8756,NULL,'2025-07-25 01:03:28','3a754909a3162b61e04ede7ac4a40c1f'),(8757,NULL,'2025-07-25 01:03:28','f46f280212a5e6ee3c309d0b6273ab84'),(8758,NULL,'2025-07-25 01:03:46','f9db3ac13fe738dad0df90af29f10842'),(8759,NULL,'2025-07-25 01:04:19','6d8cbe5d46e1a1542d4ce19841c62890'),(8760,NULL,'2025-07-25 01:04:59','a0a4132106f75148c0caf91954e870d6'),(8761,NULL,'2025-07-25 01:10:54','bf020d533ac4d43888f7752ac3dfd6f0'),(8762,NULL,'2025-07-25 01:23:19','96f87dee144e85027dee39aa17421235'),(8763,NULL,'2025-07-25 01:26:08','ea471dcf4f4de970bdb4249449dc9290'),(8764,NULL,'2025-07-25 01:28:03','a90b0066782f2aaa0796aeba9745d4b0'),(8765,NULL,'2025-07-25 01:28:16','1faea0861a6088fffd350b67c8e64cd5'),(8766,NULL,'2025-07-25 01:31:16','0e4964169fa92e774f06094eebfddcd6'),(8767,NULL,'2025-07-28 01:17:13','bea0e7cc50e9dedeff5e45792595d283'),(8768,NULL,'2025-07-28 01:23:29','06b32a501328341adfd98a1d8d19ddf0'),(8769,NULL,'2025-07-28 01:29:40','45f7756cb0d5b6ee092d73747d7908a6'),(8770,NULL,'2025-07-28 01:52:15','38c37228934a7edfb6cc93e3032057f9'),(8771,NULL,'2025-07-28 01:53:28','b214739e7b969050365a3b39418a7bf2'),(8772,NULL,'2025-07-28 01:53:35','d80b6272434a4e6e866f6a302de52211'),(8773,NULL,'2025-07-28 01:57:45','f4403a549a1001261b7d0e4ea2159e51'),(8774,NULL,'2025-07-28 01:57:45','1ff27055fc00eb4794ba364283dc9112'),(8775,NULL,'2025-07-28 01:59:59','a832cff5a780de410868137179ffc59b'),(8776,NULL,'2025-07-28 02:01:46','377e9a0f8db06e8f6476b79dd48cfebc'),(8777,NULL,'2025-07-28 02:01:46','0b518a06918bd153a7d740923e6f9811'),(8778,NULL,'2025-07-28 05:37:36','9ab9f88d52cab2ff4dfdb3f64fa60036'),(8779,NULL,'2025-07-28 06:15:43','2a677035b86c8f4041fe985418e4a906'),(8780,NULL,'2025-07-28 06:15:43','1c038a7aa5aa3d9bf6375e8375e38af6'),(8781,NULL,'2025-07-28 06:16:14','c8f55ed10a5e4241025c133ccf6dda14'),(8782,NULL,'2025-07-28 06:18:26','eb4b809b22b4f78323ca3795a97853b2'),(8783,NULL,'2025-07-28 08:38:23','d0b6e0c14b71e963f9728b44e3bbbd95'),(8784,NULL,'2025-07-28 08:43:30','e0d502a7e32e1a462441485168e75fe8'),(8785,NULL,'2025-07-28 08:43:30','6f156a32932e35ad93d5ff45134b8aba'),(8786,NULL,'2025-07-28 08:48:10','294325448f10301d2f74dee3db201c53'),(8787,NULL,'2025-07-28 08:48:47','d3372ff842776cc69fb8adc599455489'),(8788,NULL,'2025-07-28 08:51:28','7faabb6f259ef1addd8a7d2b6052abb2'),(8789,NULL,'2025-07-28 08:52:05','89f2da097d794dbc195d7ded9a374c3c'),(8790,NULL,'2025-07-28 08:53:13','e249c030c0f17d062c3a7d97dc3c3ff0'),(8791,NULL,'2025-07-28 08:55:36','0c72ac75007582dc727a7f83144fa658'),(8792,NULL,'2025-07-28 08:59:39','c0acd8e89796299b3b84516db7a83927'),(8793,NULL,'2025-07-28 08:59:39','3d12c127b92182eac416957eab8b9378'),(8794,NULL,'2025-07-28 08:59:54','cd00dbdfa48b0f39ed18d8e246cd271d'),(8795,NULL,'2025-07-28 09:01:18','3a079336c679468a98da5103687ebc83'),(8796,NULL,'2025-07-28 09:07:07','105bb6f5c87371c1c02383408f899b26'),(8797,NULL,'2025-07-28 09:14:24','0c746f920d61054aed7d54358bbcc8d9'),(8798,NULL,'2025-07-28 09:49:16','d85509b81ac88dfdec7c703503376399'),(8799,NULL,'2025-07-28 09:49:17','ad4a22ffade6a2af151605ef76a00a8b'),(8800,NULL,'2025-07-28 09:51:43','9deb4d6b2ba034a443438e3f1d3b9dcc'),(8801,NULL,'2025-07-28 09:52:58','2539e92a7395a6976edb8d2b85e7cfb7'),(8802,NULL,'2025-07-28 09:54:23','d43a8aaade724495c6fb2e58bc286abd'),(8803,NULL,'2025-07-28 09:56:23','c1d279be5ef961cff161692dae0dec70'),(8804,NULL,'2025-07-28 09:56:23','6a0b7e9cc2c08495afeff6427730e13a'),(8805,NULL,'2025-07-28 09:56:51','2a0d066279fd7c7690f2294d7eccae29'),(8806,NULL,'2025-07-28 09:59:12','5c1fd41728a09a0cc05998577307b340'),(8807,NULL,'2025-07-28 10:01:13','ac35701a6917986ce60eff3ae9a4516a'),(8808,NULL,'2025-07-28 14:00:36','fcaeadb2616819ea327405a1ecc8c84b'),(8809,NULL,'2025-07-28 14:00:36','3e23890f9624147ad0324ec15d228f9e'),(8810,NULL,'2025-07-28 14:04:16','2b98664443009ea8101f32736683db58'),(8811,NULL,'2025-07-28 14:23:56','1d483b34e120d486a078d297dfb7c088'),(8812,NULL,'2025-07-28 14:26:19','42618575de9f30e55acf8e811c408dbd'),(8813,NULL,'2025-07-28 14:27:53','b6ec0eef2e6832d98409fa5041cad340'),(8814,NULL,'2025-07-28 14:28:20','0b34ff29b9f0e5b4d5ad8be93f0956ab'),(8815,NULL,'2025-07-28 14:30:19','27e9b414d388c1ebc60849a334b2d144'),(8816,NULL,'2025-07-28 14:31:28','ae6b06678c0a3053a521aeb62c9929c5'),(8817,NULL,'2025-07-28 14:32:26','233555c2b92af899a3c2917c57ac64ca'),(8818,NULL,'2025-07-28 14:54:13','6f7322a28d2227d5efb546964617ecb3'),(8819,NULL,'2025-07-28 15:03:56','8bfc7e2a1277d704bf10d9388e28f4e8'),(8820,NULL,'2025-07-28 15:04:38','96e3f1c7bb8de92e49133e77e919bae8'),(8821,NULL,'2025-07-28 15:05:42','a8e5a5be967078b65c4999ab5ba823cd'),(8822,NULL,'2025-07-28 15:06:30','886e4b3897b7ea947b3815c47db95786'),(8823,NULL,'2025-07-28 15:08:24','cbef61e7d2521523ea52d52d63c1ff16'),(8824,NULL,'2025-07-28 15:08:24','fa1750402dfc19f31ed7531d028a74fd'),(8825,NULL,'2025-07-28 15:08:57','5def1de6c2104e9b55447bc03dd03ad6'),(8826,NULL,'2025-07-28 15:21:24','90f21a39a7a825ef1a5e2e8c152b7903'),(8827,NULL,'2025-07-28 15:22:37','b244124a229d990b2ec0bf4b3d5803fd'),(8828,NULL,'2025-07-28 15:24:05','cac76ac2e0aa1a2587b6bd3bf6d01032'),(8829,NULL,'2025-07-28 15:24:34','067d57902dd53c210772ba2065e70ba6'),(8830,NULL,'2025-07-28 15:25:00','bdb94dfe5dc17142d2e41e8c75b4f529'),(8831,NULL,'2025-07-28 15:25:49','080795520793124249fb4f9b0a11cb4f'),(8832,NULL,'2025-07-28 15:25:58','9065030a1902ae635e0ea85d504d021b'),(8833,NULL,'2025-07-28 20:18:59','4ee3c574cdfa76d6ed84b03344929614'),(8834,NULL,'2025-07-28 20:18:59','c926c484bb457bff979db63b74269ac5'),(8835,NULL,'2025-07-29 23:11:24','e7d440b5ab9f364f33e1e3f4c8c3367f'),(8836,NULL,'2025-08-04 00:55:45','598d5de9f608006d56156d6ee3b5ff6d'),(8837,NULL,'2025-08-04 12:54:11','d8565b4c51f4100708d56a012b470c13'),(8838,NULL,'2025-08-04 12:54:12','2304145ba5bd05760d50bdbed6421bb6'),(8839,NULL,'2025-08-04 13:55:43','12781f503445c0e2cee16dc96373adeb'),(8840,NULL,'2025-08-04 14:05:24','5c03f4cd1d9ddb17bd8b4684aac00905'),(8841,NULL,'2025-08-04 14:07:28','6f94dd4335e49a9d5445b448d21badda'),(8842,NULL,'2025-08-04 14:09:27','f803072a2baf60fd582f3e555264c30a'),(8843,NULL,'2025-08-04 14:18:34','a7ba11e5cde4cad707b8f6feb81a7934'),(8844,NULL,'2025-08-04 14:21:59','c5f14dd9abddd15b7225feb8d9657bc4'),(8845,NULL,'2025-08-04 14:22:26','45f6ddd8e21b55c67d0a223e579c8b63'),(8846,NULL,'2025-08-04 14:22:56','f9cb7e13f39d9343fae9580341da5b02'),(8847,NULL,'2025-08-04 14:28:28','4d26f7cb07f25bd5491fd92d4759ab4e'),(8848,NULL,'2025-08-06 07:57:12','8dd7ce7a0d16086216c02d30b096afee'),(8849,NULL,'2025-08-06 08:26:27','cc2b3b6af56cedc471d6fed375dfee25'),(8850,NULL,'2025-08-07 10:53:30','f727af97e8797807173dcf82effac6ba'),(8851,NULL,'2025-08-07 14:51:29','9f119d5f55c4ca9ab5a0736bf60cfbdb'),(8852,NULL,'2025-08-07 14:51:29','253d77cd8bca0d04fdc7b1aaada54681'),(8853,NULL,'2025-08-07 14:51:51','5ecb8052c242ffd36186dbad80ee6766'),(8854,NULL,'2025-08-07 14:52:18','e9c81c91a9b90eaa6d23d6179ccd20db'),(8855,NULL,'2025-08-07 14:52:42','fc1ab9ceab089e4aab078660aa0a607e'),(8856,NULL,'2025-08-07 14:52:52','4d21bf5bc124c87fd8fbdb36a5016161'),(8857,NULL,'2025-08-07 14:53:14','244e6dd13d611a6df66f1f00b5c9f4d8'),(8858,NULL,'2025-08-07 14:56:00','983d8c2b3cc6be2f18cd847761daf27f'),(8859,NULL,'2025-08-07 15:26:32','ed0cd5e17446813551d0946c63c5f30e'),(8860,NULL,'2025-08-07 15:37:22','25ea010c04743ab08e5ccf12644427ff'),(8861,NULL,'2025-08-07 15:54:53','e1a842f01dba1b3908e640426f548da3'),(8862,NULL,'2025-08-09 16:43:36','29babf047f8272d6fa6706bb6e2d5f5f'),(8863,NULL,'2025-08-09 17:48:14','94ad3bd0cbca9482a9c0461e28d8396d'),(8864,NULL,'2025-08-09 17:48:43','ce27505e4ad57b1cb072a4a3f3f8ac68'),(8865,NULL,'2025-08-09 17:49:04','19f4423a1247459704406b0a82044629'),(8866,NULL,'2025-08-09 22:59:03','dd61172da06a1a215e7ae7751a8edd1d'),(8867,NULL,'2025-08-09 23:44:42','60539244a0551a1fcea9eae4fcbafe4a'),(8868,NULL,'2025-08-09 23:44:58','d79a6c1740f763722967aa9df2cb5b61'),(8869,NULL,'2025-08-10 16:12:15','0c24617ad5316e36acbc7d2541f252e4'),(8870,NULL,'2025-08-10 16:32:07','fa6cefe34f2244205488ba8cd6fda43e'),(8871,NULL,'2025-08-10 16:32:12','34399773da9d5b94ea18eebf42fbf7c0'),(8872,NULL,'2025-08-10 16:32:14','df3131a59d3ecfa782d6eb6898c0df5a'),(8873,NULL,'2025-08-10 20:35:03','30f9d02ccb11ce83f44d948cd792a085'),(8874,NULL,'2025-08-10 20:40:39','6226add2c5ef17c11776eb6b29da4653'),(8875,NULL,'2025-08-10 20:54:30','85766f4e39f03e13a1592888b0234be1'),(8876,NULL,'2025-08-23 22:58:59','04c6661f1247fc494fbd5c63bc16a463'),(8877,NULL,'2025-08-23 22:59:26','21fd9102b7284ef99f916540ab487678'),(8878,NULL,'2025-08-23 22:59:31','143a29510d230c566ffd7aa2556f454e'),(8879,NULL,'2025-08-31 21:32:05','f5f718a8d76c39fb77f1746bc1732501'),(8880,NULL,'2025-08-31 21:33:11','4b9c10cdcbd6999afd90fc4ea603a1b7'),(8881,NULL,'2025-08-31 21:33:16','6ed73421aa42bd13cbb88a208dc6d95c'),(8882,NULL,'2025-08-31 21:43:39','d6301755af3922b39591c1655578e862'),(8883,NULL,'2025-08-31 21:47:05','75abd258470c35636cccef8c1ce4af6b'),(8884,NULL,'2025-08-31 21:58:43','f4146ac23f3a34d55c0d85887923a96f'),(8885,NULL,'2025-09-01 22:38:51','09682c50816d436c00c7bc3e875378fa'),(8886,NULL,'2025-09-01 22:45:27','1360559eccec83cb0ecd4e89f2effd1b'),(8887,NULL,'2025-09-02 22:46:23','4681405dc5ebc25fdeb0e98878831c3a'),(8888,NULL,'2025-09-02 22:49:09','4d7747e6e38301073d6ff16609c1e295'),(8889,NULL,'2025-09-03 23:38:01','c74235e2af79f8f99830828bb80e2765'),(8890,NULL,'2025-09-03 23:41:09','cf63918d58d6ec98a66ecd0631ef2c33'),(8891,NULL,'2025-09-11 11:04:34','f22304106dacc64f5207d417e84b25c9'),(8892,NULL,'2025-09-21 19:55:44','e0335bf3c0165d19b340faedfd92176d'),(8893,NULL,'2025-09-21 19:58:18','f1b8d7cb387cbc4d6da7253e86967988'),(8894,NULL,'2025-09-21 19:59:23','dca221fbcfe5d25f3b68969837bc155f'),(8895,NULL,'2025-09-21 20:00:36','9a07a6c2e65e5ad2b75fe059f343f681'),(8896,NULL,'2025-09-21 20:00:39','795efe9b2cd91ced122e24b19ed1f064'),(8897,NULL,'2025-09-21 20:01:14','9d2cfb226942edef6736025293e9393f'),(8898,NULL,'2025-09-21 20:01:26','a2cbdd0fea1f7d76fae228eb8e94fd11'),(8899,NULL,'2025-09-21 20:02:20','af6574fa97f27b52efa16283ba886ebd'),(8900,NULL,'2025-09-21 20:02:20','9cd48f993774608934200dd65cf4ec55'),(8901,NULL,'2025-09-21 20:02:30','33e057debdf163aa6334800135360711'),(8902,NULL,'2025-09-21 20:09:57','f49f3b767d4d58e0e403778d010fddd6'),(8903,NULL,'2025-09-21 20:11:31','fd0fe360c4df958c36c4e5cf9e7cb9ef'),(8904,NULL,'2025-09-21 20:12:32','c3ab628d0fc95a56b3cb3c7ded543f33'),(8905,NULL,'2025-09-21 20:12:55','85d3f18aeb244f46f514a615975dcf86'),(8906,NULL,'2025-09-21 20:16:58','66f2ce67dab5507fb203354967d3c9da'),(8907,NULL,'2025-09-21 20:17:12','cdea462eddf2cdfe36dfe794918fafa5'),(8908,NULL,'2025-09-21 20:17:27','1df69789411a87b861ae5b4b6c961039'),(8909,NULL,'2025-09-21 20:17:29','3673a44a8e6f5b8397963212b70324ab'),(8910,NULL,'2025-09-21 20:17:51','b374d0ab8b1f4afbf24bc243c9078f6b'),(8911,NULL,'2025-09-21 20:19:29','c38f908badfd9f995f6565632365995e'),(8912,NULL,'2025-09-21 20:21:24','ca9b158a6bfbd7ed5ac8e395765390b7'),(8913,NULL,'2025-09-21 20:21:24','bcb7a9f9e8b6a71b2f7a3b5d1dc2de61'),(8914,NULL,'2025-09-21 20:22:03','84a055576038435841417c70cc925959'),(8915,NULL,'2025-09-21 21:52:58','0a1cac83b4cd7959886732099a684f09'),(8916,NULL,'2025-09-22 22:15:53','2a73d5544c105424636f571743e05354'),(8917,NULL,'2025-09-22 22:23:07','7f6e86bd3c32e203e8e4a9e0972e3252'),(8918,NULL,'2025-09-24 22:20:38','67dc3b68d9749716f0e5ece8ac3bd8dc'),(8919,NULL,'2025-09-26 23:32:05','76088b38d5f60e5d7c459228ad9caa31'),(8920,NULL,'2025-09-26 23:44:32','32cb44709000df01e05276c2e09c0ad8'),(8921,NULL,'2025-09-26 23:45:44','50835cedb23f8e04768aecf93075fc44'),(8922,NULL,'2025-09-29 22:22:55','9628ab10fd7099c6609fecb3bf0bfae7'),(8923,NULL,'2025-09-29 22:34:26','b535403d00610fc6f1f8ae51c545cfa0'),(8924,NULL,'2025-09-29 22:47:52','a50285e7902f86c84979c74e979b5466'),(8925,NULL,'2025-09-29 23:01:22','e0c002a2b722d2cdccdb5b79e89b158f'),(8926,NULL,'2025-09-29 23:07:25','6d4919b6431ca5ea739560f11bf41e68'),(8927,NULL,'2025-09-29 23:07:27','b92dbc47e6573f0786d7b593450a69e4'),(8928,NULL,'2025-09-29 23:07:27','992eb8d053eb87a1b950430e04dd61fe'),(8929,NULL,'2025-09-29 23:31:02','27bf6ff65c3a4970f5a42dd879ffb639'),(8930,NULL,'2025-09-29 23:31:38','d690a196ff92ef6aae59710866ab0e03'),(8931,NULL,'2025-09-29 23:31:45','67fd486fac6218327df6d33e4e552462'),(8932,NULL,'2025-09-30 09:09:05','9da907127d8382de4a213a645ee58e15'),(8933,NULL,'2025-10-10 21:59:04','b281ff000f8bcd3b8f90c2acc8c09ac6'),(8934,NULL,'2025-10-10 22:21:48','6e97f0b6998d1405f642fc72eb657793'),(8935,NULL,'2025-10-10 22:26:28','f356dbec7b58343f05a157a0927caa3b'),(8936,NULL,'2025-10-11 21:55:16','25c42cfe1ebc58cafdd00e78f15385ae'),(8937,NULL,'2025-10-11 21:57:11','38ba0d2468cc2ac2dc0dda1be06ac93a'),(8938,NULL,'2025-10-11 22:00:58','28acf91a212934438ae5baad7abe7f36'),(8939,NULL,'2025-10-11 22:01:03','2f997274a0f5bbdb8fa986a42a11a282'),(8940,NULL,'2025-10-11 22:01:28','eaedc46ed565dd5323238402eb85af04'),(8941,NULL,'2025-10-11 22:05:44','0ed73cbf707a22382b7d8bdb2afb40e8'),(8942,NULL,'2025-10-11 22:09:02','84dc4228dc8881409f382df25359ac38'),(8943,NULL,'2025-10-11 22:15:08','1df99b3420a80c0505215cb61d1eb424'),(8944,NULL,'2025-10-11 22:27:06','fa0ce2c53a3509a95e3ace53ed1184f9'),(8945,NULL,'2025-10-11 22:29:18','2b3bb5e467231208bcb8343b6435f2c3'),(8946,NULL,'2025-10-13 15:47:11','e17fbe1b4607eb0a7f20ade8d81cd129'),(8947,NULL,'2025-10-13 15:48:37','a36462c27b42f140edc36a9c1fd48aa9'),(8948,NULL,'2025-10-13 15:50:08','6ebc224c06c9085c4b9ec8d58baff481'),(8949,NULL,'2025-10-13 16:04:58','4e9afaf788e439b0edfe0a3a1cf0a045'),(8950,NULL,'2025-11-03 20:22:40','77cd787626d7ae88978b2bbc409fda7b'),(8951,NULL,'2025-11-03 20:39:10','22fc799b4cebc8df798228e98bc507fe'),(8952,NULL,'2025-11-03 20:40:17','5539f5104f9bd176f5a72ee68e563a6f'),(8953,NULL,'2025-11-15 21:54:21','1771f67e6fef1fd6bedb3e6c4d7a1622'),(8954,NULL,'2025-11-15 21:54:23','cbffa8b8c61c805b782331918767fd91'),(8955,NULL,'2025-11-15 22:24:12','e96e8fb11fd5891d5f1ef14a186f2659'),(8956,NULL,'2025-11-15 22:33:03','ce2060ca8a2345baa06abe0b2b37e046'),(8957,NULL,'2025-11-15 22:33:07','90440f143d7895c9291fb56984d9a108'),(8958,NULL,'2025-11-15 22:34:07','015174c51c8da73b46a89dd820012ab6'),(8959,NULL,'2025-11-15 22:52:39','ce4c2f6c13e99055b44142ca2db5ea9e'),(8960,NULL,'2025-11-15 23:04:02','e71aabb9f729fbc6d7b4dd982939cecc'),(8961,NULL,'2025-11-15 23:05:58','7182cf0f465077c1f3178b0f04d073d9'),(8962,NULL,'2025-11-15 23:20:12','603fab27f8d44cb7da88b225bf59bd0a'),(8963,NULL,'2025-11-15 23:22:22','0c858d3e9bec396eaa6b63dc42687935'),(8964,NULL,'2025-11-15 23:24:05','b76580470a029cb2005ea797a4067a0c'),(8965,NULL,'2025-11-15 23:30:06','d0a70b0ffea095db467e5ca3cbdf6982'),(8966,NULL,'2025-11-16 15:33:46','ba669170a2ec35aaac58fac8bff158fb'),(8967,NULL,'2025-11-16 15:46:51','bc134eb2556eef1f5b49f8a3a0758255'),(8968,NULL,'2025-11-16 17:01:55','3832ea75629298bfbe4b9d83f6afef12'),(8969,NULL,'2025-11-16 17:07:02','21c4b390cfd704c55dfe93899e5f7940'),(8970,NULL,'2025-11-16 17:54:10','7fe415592973e54482a9945141fcfd10'),(8971,NULL,'2025-11-16 18:19:03','444b7569e6abfe2cb9c396f868629c64'),(8972,NULL,'2025-11-16 18:20:09','c588e2eebd09da7e7ae6b13491a92c4c'),(8973,NULL,'2025-11-16 18:21:08','0e10382281611d5d7c16952c06453187'),(8974,NULL,'2025-11-16 18:21:37','36d40acf8ccc86757d2114085e12fcf0'),(8975,NULL,'2025-11-16 18:22:16','c3f8872d0c888afefbc56258886faab9'),(8976,NULL,'2025-11-16 18:26:15','b0a33f50a79e4223c992e68502005108'),(8977,NULL,'2025-11-16 18:26:28','42e618992e6e32f7a3a5ecb885fc50af'),(8978,NULL,'2025-11-16 18:26:33','5ddb444e93e767feff60ddcf803d4120'),(8979,NULL,'2025-11-16 18:27:51','c550eb697c03d602a080f6e78e340b47'),(8980,NULL,'2025-11-16 18:28:08','5b63ba80a2de3b58423b473adf9861a2'),(8981,NULL,'2025-11-16 18:28:39','14d43bb50c0d20a1f6a72fa7c867b57a'),(8982,NULL,'2025-11-16 18:29:09','6b828286707b92e16ea9f78a47acfd13'),(8983,NULL,'2025-11-16 18:29:23','aad9a1a314361ee9077bb814aee6353d'),(8984,NULL,'2025-11-16 18:35:50','f691cb10b4e82c51b3eade40edee8730'),(8985,NULL,'2025-11-16 18:36:48','ce920d79ffa886749caa17243a6c0875'),(8986,NULL,'2025-12-01 22:54:24','03b891756bde325dce3af28ac482417c'),(8987,NULL,'2025-12-01 22:58:27','6e848f83e8ca96613d569e85a8d6cfb4');
/*!40000 ALTER TABLE `view_page` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Final view structure for view `v_resident_list_details`
--

/*!50001 DROP VIEW IF EXISTS `v_resident_list_details`*/;
/*!50001 SET @saved_cs_client          = @@character_set_client */;
/*!50001 SET @saved_cs_results         = @@character_set_results */;
/*!50001 SET @saved_col_connection     = @@collation_connection */;
/*!50001 SET character_set_client      = utf8mb4 */;
/*!50001 SET character_set_results     = utf8mb4 */;
/*!50001 CREATE ALGORITHM=UNDEFINED */
/*!50013 DEFINER=`root`@`localhost` SQL SECURITY DEFINER */
/*!50001 VIEW `v_resident_list_details` AS select `u`.`created_at` AS `created_at`,year(`u`.`created_at`) AS `year_created`,month(`u`.`created_at`) AS `month_created`,`u`.`purok` AS `purok`,`u`.`account_first_name` AS `account_first_name`,`u`.`account_middle_name` AS `account_middle_name`,`u`.`account_last_name` AS `account_last_name`,`u`.`gender` AS `gender`,`u`.`citizenship` AS `citizenship`,`u`.`address` AS `address`,`u`.`birthplace` AS `birthplace`,`u`.`phone` AS `phone`,`u`.`religion` AS `religion`,`u`.`occupation` AS `occupation`,`u`.`monthly_income` AS `monthly_income`,`u`.`birthdate` AS `birthdate`,`u`.`age` AS `age`,(case when (timestampdiff(YEAR,`u`.`birthdate`,curdate()) between 0 and 14) then 'Children' when (timestampdiff(YEAR,`u`.`birthdate`,curdate()) between 15 and 30) then 'Young Adults' when (timestampdiff(YEAR,`u`.`birthdate`,curdate()) between 31 and 59) then 'Adults' when (timestampdiff(YEAR,`u`.`birthdate`,curdate()) >= 60) then 'Senior Citizens' else NULL end) AS `category`,`u`.`civil_status` AS `civil_status`,(case when (`u`.`is_4ps` = 1) then 'YES' else 'NO' end) AS `is_4ps`,(case when (`u`.`is_pwd` = 1) then 'YES' else 'NO' end) AS `is_pwd`,(case when (`u`.`is_indigent` = 1) then 'YES' else 'NO' end) AS `is_indigent`,(case when (`u`.`occupation` is null) then 'Underemployed' else 'Employeed' end) AS `Underemployed`,`u`.`household_size` AS `household_size`,`u`.`housing_type` AS `housing_type`,`u`.`education` AS `education`,`u`.`s_firstname` AS `s_firstname`,`u`.`s_middlename` AS `s_middlename`,`u`.`s_lastname` AS `s_lastname`,`u`.`s_date` AS `s_date`,`u`.`s_placebirth` AS `s_placebirth`,`u`.`s_age` AS `s_age`,`u`.`s_gender` AS `s_gender`,`u`.`user_id` AS `user_id`,`u`.`user_type` AS `user_type`,`u`.`deleted` AS `deleted`,`u`.`status` AS `status` from `users` `u` */;
/*!50001 SET character_set_client      = @saved_cs_client */;
/*!50001 SET character_set_results     = @saved_cs_results */;
/*!50001 SET collation_connection      = @saved_col_connection */;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2025-12-02 10:10:51
