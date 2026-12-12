-- MySQL dump 10.13  Distrib 8.0.46, for macos15 (arm64)
--
-- Host: 127.0.0.1    Database: online_exam
-- ------------------------------------------------------
-- Server version	8.0.46

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!50503 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;

--
-- Table structure for table `admins`
--

DROP TABLE IF EXISTS `admins`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `admins` (
  `id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` tinyint DEFAULT '1',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `admins`
--

LOCK TABLES `admins` WRITE;
/*!40000 ALTER TABLE `admins` DISABLE KEYS */;
INSERT INTO `admins` VALUES (1,'admin','admin@gmail.com','$2y$12$bZ.k34w0szK2V7vhFP5juO6cRl84pyJhzysoeUTROx6uhchokx47.',1,'2026-12-12 08:08:50');
/*!40000 ALTER TABLE `admins` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `attempt_questions`
--

DROP TABLE IF EXISTS `attempt_questions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `attempt_questions` (
  `id` int NOT NULL AUTO_INCREMENT,
  `attempt_id` int NOT NULL,
  `question_id` int NOT NULL,
  `question_order` int NOT NULL,
  `option_order` json DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `unique_attempt_question` (`attempt_id`,`question_id`),
  UNIQUE KEY `unique_question_order` (`attempt_id`,`question_order`),
  KEY `question_id` (`question_id`),
  CONSTRAINT `attempt_questions_ibfk_1` FOREIGN KEY (`attempt_id`) REFERENCES `exam_attempts` (`id`) ON DELETE CASCADE,
  CONSTRAINT `attempt_questions_ibfk_2` FOREIGN KEY (`question_id`) REFERENCES `questions` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `attempt_questions`
--

LOCK TABLES `attempt_questions` WRITE;
/*!40000 ALTER TABLE `attempt_questions` DISABLE KEYS */;
INSERT INTO `attempt_questions` VALUES (1,1,28,1,'[\"C\", \"B\", \"A\", \"D\"]'),(2,1,26,2,'[\"C\", \"B\", \"D\", \"A\"]'),(3,1,29,3,'[\"C\", \"A\", \"B\", \"D\"]'),(4,1,22,4,'[\"C\", \"D\", \"B\", \"A\"]'),(5,1,30,5,'[\"D\", \"B\", \"C\", \"A\"]'),(6,1,27,6,'[\"B\", \"C\", \"A\", \"D\"]'),(7,1,24,7,'[\"A\", \"B\", \"C\", \"D\"]'),(8,1,25,8,'[\"C\", \"B\", \"D\", \"A\"]'),(9,1,21,9,'[\"B\", \"C\", \"A\", \"D\"]'),(10,1,23,10,'[\"C\", \"D\", \"A\", \"B\"]');
/*!40000 ALTER TABLE `attempt_questions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `exam_attempts`
--

DROP TABLE IF EXISTS `exam_attempts`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `exam_attempts` (
  `id` int NOT NULL AUTO_INCREMENT,
  `student_id` int NOT NULL,
  `exam_id` int NOT NULL,
  `attempt_no` int DEFAULT '1',
  `start_time` datetime NOT NULL,
  `end_time` datetime DEFAULT NULL,
  `deadline` datetime NOT NULL,
  `submitted_at` datetime DEFAULT NULL,
  `total_questions` int DEFAULT '0',
  `attempted_questions` int DEFAULT '0',
  `correct_answers` int DEFAULT '0',
  `wrong_answers` int DEFAULT '0',
  `unanswered` int DEFAULT '0',
  `score` decimal(8,2) DEFAULT '0.00',
  `status` enum('ongoing','submitted','auto_submitted') COLLATE utf8mb4_unicode_ci DEFAULT 'ongoing',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `unique_attempt` (`student_id`,`exam_id`,`attempt_no`),
  KEY `exam_id` (`exam_id`),
  CONSTRAINT `exam_attempts_ibfk_1` FOREIGN KEY (`student_id`) REFERENCES `students` (`id`),
  CONSTRAINT `exam_attempts_ibfk_2` FOREIGN KEY (`exam_id`) REFERENCES `exams` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `exam_attempts`
--

LOCK TABLES `exam_attempts` WRITE;
/*!40000 ALTER TABLE `exam_attempts` DISABLE KEYS */;
INSERT INTO `exam_attempts` VALUES (1,1,3,1,'2026-12-12 13:51:09','2026-12-12 13:52:01','2026-12-12 14:06:09','2026-12-12 13:52:01',10,10,2,8,0,2.00,'submitted','2026-12-12 08:21:09');
/*!40000 ALTER TABLE `exam_attempts` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `exams`
--

DROP TABLE IF EXISTS `exams`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `exams` (
  `id` int NOT NULL AUTO_INCREMENT,
  `subject_id` int NOT NULL,
  `exam_name` varchar(200) COLLATE utf8mb4_unicode_ci NOT NULL,
  `total_questions` int NOT NULL,
  `total_marks` int NOT NULL,
  `passing_marks` int DEFAULT '0',
  `duration` int NOT NULL COMMENT 'Duration in minutes',
  `start_time` datetime DEFAULT NULL,
  `end_time` datetime DEFAULT NULL,
  `shuffle_questions` tinyint DEFAULT '1',
  `shuffle_options` tinyint DEFAULT '1',
  `allow_retake` tinyint DEFAULT '0',
  `status` enum('draft','active','inactive') COLLATE utf8mb4_unicode_ci DEFAULT 'draft',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `subject_id` (`subject_id`),
  CONSTRAINT `exams_ibfk_1` FOREIGN KEY (`subject_id`) REFERENCES `subjects` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `exams`
--

LOCK TABLES `exams` WRITE;
/*!40000 ALTER TABLE `exams` DISABLE KEYS */;
INSERT INTO `exams` VALUES (1,1,'Computer Fundamentals Test',10,10,4,15,NULL,NULL,1,1,1,'active','2026-12-12 08:17:26'),(2,2,'PHP and MySQL Test',10,10,4,15,NULL,NULL,1,1,1,'active','2026-12-12 08:17:26'),(3,3,'JavaScript Test',10,10,4,15,NULL,NULL,1,1,1,'active','2026-12-12 08:17:26');
/*!40000 ALTER TABLE `exams` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `questions`
--

DROP TABLE IF EXISTS `questions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `questions` (
  `id` int NOT NULL AUTO_INCREMENT,
  `exam_id` int NOT NULL,
  `question` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `option_a` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `option_b` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `option_c` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `option_d` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `correct_answer` enum('A','B','C','D') COLLATE utf8mb4_unicode_ci NOT NULL,
  `marks` int DEFAULT '1',
  `negative_marks` decimal(5,2) DEFAULT '0.00',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `exam_id` (`exam_id`),
  CONSTRAINT `questions_ibfk_1` FOREIGN KEY (`exam_id`) REFERENCES `exams` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=31 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `questions`
--

LOCK TABLES `questions` WRITE;
/*!40000 ALTER TABLE `questions` DISABLE KEYS */;
INSERT INTO `questions` VALUES (1,1,'What is the brain of a computer?','Monitor','CPU','Keyboard','Mouse','B',1,0.00,'2026-12-12 08:17:28'),(2,1,'Which device is used to input text?','Monitor','Printer','Keyboard','Speaker','C',1,0.00,'2026-12-12 08:17:28'),(3,1,'What is the full form of RAM?','Read Access Memory','Random Access Memory','Run Access Memory','Remote Access Memory','B',1,0.00,'2026-12-12 08:17:28'),(4,1,'Which one is an operating system?','MS Word','Google Chrome','Windows','HTML','C',1,0.00,'2026-12-12 08:17:28'),(5,1,'Which device produces hard copies?','Scanner','Printer','Mouse','Keyboard','B',1,0.00,'2026-12-12 08:17:28'),(6,1,'Which is the smallest unit of data?','Byte','Bit','KB','MB','B',1,0.00,'2026-12-12 08:17:28'),(7,1,'Which language is used to create web page structure?','HTML','SQL','PHP','Python','A',1,0.00,'2026-12-12 08:17:28'),(8,1,'What is the full form of CPU?','Central Processing Unit','Computer Personal Unit','Central Program Utility','Control Processing User','A',1,0.00,'2026-12-12 08:17:28'),(9,1,'Which of these is an input device?','Monitor','Printer','Scanner','Speaker','C',1,0.00,'2026-12-12 08:17:28'),(10,1,'Which memory is volatile?','ROM','Hard Disk','RAM','DVD','C',1,0.00,'2026-12-12 08:17:28'),(11,2,'What is the full form of PHP?','Personal Home Page','PHP Hypertext Preprocessor','Private Home Page','Program Home Processor','B',1,0.00,'2026-12-12 08:17:32'),(12,2,'Which symbol is used to declare a variable in PHP?','#','@','$','&','C',1,0.00,'2026-12-12 08:17:32'),(13,2,'Which function is used to display output in PHP?','echo()','printText()','display()','show()','A',1,0.00,'2026-12-12 08:17:32'),(14,2,'Which extension is commonly used for PHP files?','.html','.css','.php','.js','C',1,0.00,'2026-12-12 08:17:32'),(15,2,'Which function connects to MySQL using MySQLi?','mysqli_connect()','mysql_open()','db_connect()','connect_mysql()','A',1,0.00,'2026-12-12 08:17:32'),(16,2,'Which SQL command retrieves records?','INSERT','UPDATE','SELECT','DELETE','C',1,0.00,'2026-12-12 08:17:32'),(17,2,'Which SQL command adds new records?','SELECT','INSERT','DROP','ALTER','B',1,0.00,'2026-12-12 08:17:32'),(18,2,'Which PHP function starts a session?','session_start()','start_session()','begin_session()','session_open()','A',1,0.00,'2026-12-12 08:17:32'),(19,2,'Which keyword is used to define a PHP function?','method','function','define','func','B',1,0.00,'2026-12-12 08:17:32'),(20,2,'Which MySQL key uniquely identifies a record?','Foreign Key','Duplicate Key','Primary Key','Secondary Key','C',1,0.00,'2026-12-12 08:17:32'),(21,3,'Which keyword declares a block-scoped variable?','var','let','define','static','B',1,0.00,'2026-12-12 08:17:35'),(22,3,'Which method displays a message in an alert box?','message()','alert()','display()','show()','B',1,0.00,'2026-12-12 08:17:35'),(23,3,'Which symbol is used for strict equality?','==','=','===','!=','C',1,0.00,'2026-12-12 08:17:35'),(24,3,'Which method selects an element by ID?','getElementById()','getClass()','queryID()','selectElement()','A',1,0.00,'2026-12-12 08:17:35'),(25,3,'Which keyword declares a constant?','var','let','const','fixed','C',1,0.00,'2026-12-12 08:17:35'),(26,3,'Which method converts JSON text into an object?','JSON.stringify()','JSON.parse()','JSON.convert()','JSON.object()','B',1,0.00,'2026-12-12 08:17:35'),(27,3,'Which event occurs when a user clicks an element?','onchange','onload','onclick','onmouseover','C',1,0.00,'2026-12-12 08:17:35'),(28,3,'Which operator represents logical AND?','||','&&','!','==','B',1,0.00,'2026-12-12 08:17:35'),(29,3,'Which method adds an element to the end of an array?','pop()','shift()','push()','remove()','C',1,0.00,'2026-12-12 08:17:35'),(30,3,'JavaScript is primarily executed by which environment?','Browser JavaScript engine','MySQL server','CSS engine','PHP compiler','A',1,0.00,'2026-12-12 08:17:35');
/*!40000 ALTER TABLE `questions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `results`
--

DROP TABLE IF EXISTS `results`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `results` (
  `id` int NOT NULL AUTO_INCREMENT,
  `attempt_id` int NOT NULL,
  `student_id` int NOT NULL,
  `exam_id` int NOT NULL,
  `total_marks` decimal(8,2) DEFAULT '0.00',
  `obtained_marks` decimal(8,2) DEFAULT '0.00',
  `percentage` decimal(5,2) DEFAULT '0.00',
  `result_status` enum('pass','fail') COLLATE utf8mb4_unicode_ci DEFAULT 'fail',
  `published` tinyint DEFAULT '0',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `attempt_id` (`attempt_id`),
  KEY `student_id` (`student_id`),
  KEY `exam_id` (`exam_id`),
  CONSTRAINT `results_ibfk_1` FOREIGN KEY (`attempt_id`) REFERENCES `exam_attempts` (`id`),
  CONSTRAINT `results_ibfk_2` FOREIGN KEY (`student_id`) REFERENCES `students` (`id`),
  CONSTRAINT `results_ibfk_3` FOREIGN KEY (`exam_id`) REFERENCES `exams` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `results`
--

LOCK TABLES `results` WRITE;
/*!40000 ALTER TABLE `results` DISABLE KEYS */;
INSERT INTO `results` VALUES (1,1,1,3,10.00,2.00,20.00,'fail',1,'2026-12-12 08:22:01');
/*!40000 ALTER TABLE `results` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `student_answers`
--

DROP TABLE IF EXISTS `student_answers`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `student_answers` (
  `id` int NOT NULL AUTO_INCREMENT,
  `attempt_id` int NOT NULL,
  `question_id` int NOT NULL,
  `selected_answer` enum('A','B','C','D') COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `is_correct` tinyint DEFAULT '0',
  `marks_obtained` decimal(8,2) DEFAULT '0.00',
  `answered_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `unique_student_answer` (`attempt_id`,`question_id`),
  KEY `question_id` (`question_id`),
  CONSTRAINT `student_answers_ibfk_1` FOREIGN KEY (`attempt_id`) REFERENCES `exam_attempts` (`id`) ON DELETE CASCADE,
  CONSTRAINT `student_answers_ibfk_2` FOREIGN KEY (`question_id`) REFERENCES `questions` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `student_answers`
--

LOCK TABLES `student_answers` WRITE;
/*!40000 ALTER TABLE `student_answers` DISABLE KEYS */;
INSERT INTO `student_answers` VALUES (1,1,28,'B',1,1.00,'2026-12-12 13:51:13'),(2,1,26,'D',0,0.00,'2026-12-12 13:51:20'),(3,1,29,'D',0,0.00,'2026-12-12 13:51:22'),(4,1,22,'D',0,0.00,'2026-12-12 13:51:24'),(5,1,30,'C',0,0.00,'2026-12-12 13:51:27'),(6,1,27,'A',0,0.00,'2026-12-12 13:51:29'),(7,1,24,'A',1,1.00,'2026-12-12 13:51:32'),(8,1,25,'A',0,0.00,'2026-12-12 13:51:34'),(9,1,21,'A',0,0.00,'2026-12-12 13:51:36'),(10,1,23,'A',0,0.00,'2026-12-12 13:51:53');
/*!40000 ALTER TABLE `student_answers` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `students`
--

DROP TABLE IF EXISTS `students`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `students` (
  `id` int NOT NULL AUTO_INCREMENT,
  `student_name` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `roll_no` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `mobile` varchar(15) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` tinyint DEFAULT '1',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `roll_no` (`roll_no`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `students`
--

LOCK TABLES `students` WRITE;
/*!40000 ALTER TABLE `students` DISABLE KEYS */;
INSERT INTO `students` VALUES (1,'test','123','test@gmail.com','9876543210','$2y$12$k.MEE.4uNQVIlZvvXnyROOn7aDYwUPMg89UnjUzr4isWwwRvE6ZGK',1,'2026-12-12 08:13:43');
/*!40000 ALTER TABLE `students` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `subjects`
--

DROP TABLE IF EXISTS `subjects`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `subjects` (
  `id` int NOT NULL AUTO_INCREMENT,
  `subject_name` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `status` tinyint DEFAULT '1',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `subjects`
--

LOCK TABLES `subjects` WRITE;
/*!40000 ALTER TABLE `subjects` DISABLE KEYS */;
INSERT INTO `subjects` VALUES (1,'Computer Fundamentals','Basic computer knowledge',1,'2026-12-12 08:17:23'),(2,'PHP and MySQL','Web development and database',1,'2026-12-12 08:17:23'),(3,'JavaScript','JavaScript programming basics',1,'2026-12-12 08:17:23');
/*!40000 ALTER TABLE `subjects` ENABLE KEYS */;
UNLOCK TABLES;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2026-12-12 14:11:42
