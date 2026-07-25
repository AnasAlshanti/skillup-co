-- MariaDB dump 10.19  Distrib 10.4.32-MariaDB, for Win64 (AMD64)
--
-- Host: localhost    Database: skillup_academy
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
-- Table structure for table `cache`
--

DROP TABLE IF EXISTS `cache`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `cache` (
  `key` varchar(255) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` bigint(20) NOT NULL,
  PRIMARY KEY (`key`),
  KEY `cache_expiration_index` (`expiration`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `cache`
--

LOCK TABLES `cache` WRITE;
/*!40000 ALTER TABLE `cache` DISABLE KEYS */;
/*!40000 ALTER TABLE `cache` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `cache_locks`
--

DROP TABLE IF EXISTS `cache_locks`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `cache_locks` (
  `key` varchar(255) NOT NULL,
  `owner` varchar(255) NOT NULL,
  `expiration` bigint(20) NOT NULL,
  PRIMARY KEY (`key`),
  KEY `cache_locks_expiration_index` (`expiration`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `cache_locks`
--

LOCK TABLES `cache_locks` WRITE;
/*!40000 ALTER TABLE `cache_locks` DISABLE KEYS */;
/*!40000 ALTER TABLE `cache_locks` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `categories`
--

DROP TABLE IF EXISTS `categories`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `categories` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name_ar` varchar(255) NOT NULL,
  `name_en` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `icon` varchar(255) NOT NULL DEFAULT 'bi-mortarboard',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `categories_slug_unique` (`slug`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `categories`
--

LOCK TABLES `categories` WRITE;
/*!40000 ALTER TABLE `categories` DISABLE KEYS */;
INSERT INTO `categories` VALUES (1,'البرمجة وتطوير الويب','Programming & Web Development','web-development','bi-code-slash','2026-07-21 15:12:10','2026-07-21 15:12:10'),(2,'التصميم الجرافيكي','Graphic Design','graphic-design','bi-palette','2026-07-21 15:12:10','2026-07-21 15:12:10'),(3,'صناعة المحتوى والمونتاج','Content Creation & Editing','content-creation','bi-camera-reels','2026-07-21 15:12:10','2026-07-21 15:12:10'),(4,'التصوير بالموبايل','Mobile Photography','mobile-photography','bi-phone','2026-07-21 15:12:10','2026-07-21 15:12:10'),(5,'التسويق الإلكتروني','Digital Marketing','digital-marketing','bi-megaphone','2026-07-21 15:12:10','2026-07-21 15:12:10'),(6,'الذكاء الاصطناعي','Artificial Intelligence','artificial-intelligence','bi-robot','2026-07-21 15:12:10','2026-07-21 15:12:10'),(7,'العمل الحر','Freelancing','freelancing','bi-briefcase','2026-07-21 15:12:10','2026-07-21 15:12:10'),(8,'مهارات التواصل والقيادة','Communication & Leadership','communication-leadership','bi-people','2026-07-21 15:12:10','2026-07-21 15:12:10');
/*!40000 ALTER TABLE `categories` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `certificates`
--

DROP TABLE IF EXISTS `certificates`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `certificates` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `certificate_number` varchar(255) NOT NULL,
  `user_id` bigint(20) unsigned DEFAULT NULL,
  `student_name` varchar(255) NOT NULL,
  `student_name_en` varchar(255) DEFAULT NULL,
  `course_id` bigint(20) unsigned DEFAULT NULL,
  `course_name` varchar(255) NOT NULL,
  `course_name_en` varchar(255) DEFAULT NULL,
  `instructor_name` varchar(255) DEFAULT NULL,
  `training_hours` int(10) unsigned DEFAULT NULL,
  `start_date` date DEFAULT NULL,
  `end_date` date DEFAULT NULL,
  `issue_date` date NOT NULL,
  `status` enum('valid','revoked') NOT NULL DEFAULT 'valid',
  `qr_path` varchar(255) DEFAULT NULL,
  `file_path` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `certificates_certificate_number_unique` (`certificate_number`),
  KEY `certificates_user_id_foreign` (`user_id`),
  KEY `certificates_course_id_foreign` (`course_id`),
  CONSTRAINT `certificates_course_id_foreign` FOREIGN KEY (`course_id`) REFERENCES `courses` (`id`) ON DELETE SET NULL,
  CONSTRAINT `certificates_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `certificates`
--

LOCK TABLES `certificates` WRITE;
/*!40000 ALTER TABLE `certificates` DISABLE KEYS */;
INSERT INTO `certificates` VALUES (1,'SKU-2026-GKFEIYT2',3,'محمد سامي','Mohammed Sami',1,'أساسيات تطوير الويب HTML & CSS','Web Development Fundamentals: HTML & CSS','أحمد خالد',30,'2026-06-08','2026-07-23','2026-05-23','valid','uploads/qrcodes/SKU-2026-GKFEIYT2.svg',NULL,'2026-07-21 15:12:11','2026-07-21 15:57:05'),(2,'SKU-2026-1GFLYCPD',4,'سارة أحمد','Sara Ahmad',3,'احتراف التصميم الجرافيكي','Mastering Graphic Design','نور الهدى عادل',30,'2026-06-08','2026-07-23','2026-07-13','valid','uploads/qrcodes/SKU-2026-1GFLYCPD.svg',NULL,'2026-07-21 15:12:12','2026-07-21 15:57:05'),(3,'SKU-2026-YW28OSDJ',5,'يوسف علي','Yousef Ali',8,'العمل الحر وبناء الملف المهني','Freelancing & Building Your Portfolio','أحمد خالد',30,'2026-06-08','2026-07-23','2026-05-24','valid','uploads/qrcodes/SKU-2026-YW28OSDJ.svg',NULL,'2026-07-21 15:12:12','2026-07-21 15:57:05'),(4,'SKU-2026-Z7FF324X',9,'عبدالله الزعيم','Abdullah Al-Zaeem',5,'التصوير الاحترافي بالموبايل','Professional Mobile Photography','محمود سمير',NULL,'2026-06-30','2026-07-21','2026-07-25','valid','uploads/qrcodes/SKU-2026-Z7FF324X.svg',NULL,'2026-07-25 14:05:33','2026-07-25 14:07:06');
/*!40000 ALTER TABLE `certificates` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `contact_messages`
--

DROP TABLE IF EXISTS `contact_messages`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `contact_messages` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `phone` varchar(255) DEFAULT NULL,
  `subject` varchar(255) DEFAULT NULL,
  `message` text NOT NULL,
  `is_read` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `contact_messages`
--

LOCK TABLES `contact_messages` WRITE;
/*!40000 ALTER TABLE `contact_messages` DISABLE KEYS */;
INSERT INTO `contact_messages` VALUES (1,'hsk','anasalshanti8@gmail.com','059636747473','sdsada','dsadds',0,'2026-07-21 15:52:22','2026-07-21 15:52:22');
/*!40000 ALTER TABLE `contact_messages` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `courses`
--

DROP TABLE IF EXISTS `courses`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `courses` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `title_ar` varchar(255) NOT NULL,
  `title_en` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `description_ar` text DEFAULT NULL,
  `description_en` text DEFAULT NULL,
  `requirements_ar` text DEFAULT NULL,
  `requirements_en` text DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `price` decimal(8,2) NOT NULL DEFAULT 0.00,
  `category_id` bigint(20) unsigned NOT NULL,
  `instructor_id` bigint(20) unsigned DEFAULT NULL,
  `level` enum('beginner','intermediate','advanced','all') NOT NULL DEFAULT 'beginner',
  `duration_hours` int(10) unsigned NOT NULL DEFAULT 0,
  `is_featured` tinyint(1) NOT NULL DEFAULT 0,
  `is_published` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `courses_slug_unique` (`slug`),
  KEY `courses_category_id_foreign` (`category_id`),
  KEY `courses_instructor_id_foreign` (`instructor_id`),
  CONSTRAINT `courses_category_id_foreign` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE CASCADE,
  CONSTRAINT `courses_instructor_id_foreign` FOREIGN KEY (`instructor_id`) REFERENCES `instructors` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `courses`
--

LOCK TABLES `courses` WRITE;
/*!40000 ALTER TABLE `courses` DISABLE KEYS */;
INSERT INTO `courses` VALUES (1,'أساسيات تطوير الويب HTML & CSS','Web Development Fundamentals: HTML & CSS','web-fundamentals-html-css','ابدأ رحلتك في عالم البرمجة وتعلم بناء صفحات ويب احترافية من الصفر باستخدام HTML5 و CSS3، مع مشاريع عملية حقيقية تُدرج في ملفك المهني.','Start your programming journey and learn to build professional web pages from scratch using HTML5 & CSS3, with real practical projects for your portfolio.','حاسوب أو لابتوب\nاتصال بالإنترنت\nلا تحتاج أي خبرة سابقة','A computer or laptop\nInternet connection\nNo prior experience needed','images/courses/web-fundamentals-html-css.svg',0.00,1,1,'beginner',20,1,1,'2026-07-21 15:12:10','2026-07-21 15:12:10'),(2,'JavaScript للمبتدئين','JavaScript for Beginners','javascript-beginners','تعلم لغة JavaScript من الأساسيات حتى بناء تطبيقات تفاعلية، الخطوة الثانية في طريقك لتصبح مطور ويب محترف.','Learn JavaScript from the basics to building interactive applications — your second step to becoming a professional web developer.','معرفة أساسية بـ HTML و CSS','Basic knowledge of HTML & CSS','images/courses/javascript-beginners.svg',25.00,1,1,'intermediate',30,1,1,'2026-07-21 15:12:10','2026-07-21 15:12:10'),(3,'احتراف التصميم الجرافيكي','Mastering Graphic Design','graphic-design-mastery','تعلم أسس التصميم الجرافيكي وبناء هوية بصرية متكاملة، من نظرية الألوان حتى تصميم منشورات السوشال ميديا الاحترافية.','Learn graphic design foundations and build complete brand identities, from color theory to professional social media designs.','حاسوب متوسط المواصفات\nشغف بالتصميم','A mid-range computer\nPassion for design','images/courses/graphic-design-mastery.svg',20.00,2,2,'beginner',25,1,1,'2026-07-21 15:12:10','2026-07-21 15:12:10'),(4,'صناعة المحتوى والمونتاج الاحترافي','Content Creation & Professional Editing','content-creation-editing','من الفكرة إلى الفيديو النهائي: تعلم كتابة المحتوى وتصويره ومونتاجه بأدوات بسيطة ومتاحة للجميع.','From idea to final video: learn to write, shoot and edit content with simple, accessible tools.','هاتف ذكي فقط','Just a smartphone','images/courses/content-creation-editing.svg',15.00,3,2,'beginner',18,0,1,'2026-07-21 15:12:10','2026-07-21 15:12:10'),(5,'التصوير الاحترافي بالموبايل','Professional Mobile Photography','mobile-photography-pro','حوّل هاتفك إلى كاميرا احترافية: قواعد التكوين، الإضاءة، والتعديل على الصور لصناعة محتوى بصري مميز.','Turn your phone into a professional camera: composition, lighting and photo editing for outstanding visual content.','هاتف ذكي بكاميرا جيدة','A smartphone with a decent camera','images/courses/mobile-photography-pro.svg',0.00,4,3,'beginner',12,0,1,'2026-07-21 15:12:10','2026-07-21 15:12:10'),(6,'التسويق الإلكتروني وإدارة الحملات','Digital Marketing & Campaign Management','digital-marketing-campaigns','تعلم إدارة الحملات الإعلانية على فيسبوك وإنستغرام، واستراتيجيات النمو والوصول للعملاء وزيادة المبيعات.','Learn to manage Facebook & Instagram ad campaigns, growth strategies, customer reach and sales.','معرفة أساسية بمنصات التواصل','Basic familiarity with social platforms','images/courses/digital-marketing-campaigns.svg',30.00,5,3,'intermediate',22,1,1,'2026-07-21 15:12:10','2026-07-21 15:12:10'),(7,'الذكاء الاصطناعي لزيادة الإنتاجية','AI for Productivity','ai-productivity','وظّف أدوات الذكاء الاصطناعي مثل ChatGPT وMidjourney في عملك ودراستك لرفع إنتاجيتك والتميّز في سوق العمل.','Leverage AI tools like ChatGPT and Midjourney in your work and studies to boost productivity and stand out.','لا تحتاج خبرة تقنية سابقة','No technical background required','images/courses/ai-productivity.svg',20.00,6,4,'beginner',15,1,1,'2026-07-21 15:12:10','2026-07-21 15:12:10'),(8,'العمل الحر وبناء الملف المهني','Freelancing & Building Your Portfolio','freelancing-portfolio','خطوتك الأولى نحو دخل مستقل: بناء ملف مهني قوي، والتسجيل في منصات العمل الحر، والحصول على أول عميل.','Your first step to independent income: build a strong portfolio, join freelance platforms, land your first client.','امتلاك مهارة قابلة للتسويق','A marketable skill','images/courses/freelancing-portfolio.svg',0.00,7,1,'all',10,1,1,'2026-07-21 15:12:10','2026-07-21 15:12:10'),(9,'مهارات التواصل والقيادة','Communication & Leadership Skills','communication-leadership-skills','طوّر مهاراتك الشخصية والمهنية: فن التواصل الفعال، العرض والتقديم، وقيادة فرق العمل.','Develop your personal and professional skills: effective communication, presentation, and team leadership.','الرغبة في التطوير الذاتي','A desire for self-development','images/courses/communication-leadership-skills.svg',0.00,8,4,'all',8,0,1,'2026-07-21 15:12:10','2026-07-21 15:12:10');
/*!40000 ALTER TABLE `courses` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `enrollments`
--

DROP TABLE IF EXISTS `enrollments`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `enrollments` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint(20) unsigned NOT NULL,
  `course_id` bigint(20) unsigned NOT NULL,
  `completed_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `enrollments_user_id_course_id_unique` (`user_id`,`course_id`),
  KEY `enrollments_course_id_foreign` (`course_id`),
  CONSTRAINT `enrollments_course_id_foreign` FOREIGN KEY (`course_id`) REFERENCES `courses` (`id`) ON DELETE CASCADE,
  CONSTRAINT `enrollments_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=16 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `enrollments`
--

LOCK TABLES `enrollments` WRITE;
/*!40000 ALTER TABLE `enrollments` DISABLE KEYS */;
INSERT INTO `enrollments` VALUES (1,3,1,NULL,'2026-07-21 15:12:11','2026-07-21 15:12:11'),(2,3,3,NULL,'2026-07-21 15:12:11','2026-07-21 15:12:11'),(3,3,9,NULL,'2026-07-21 15:12:11','2026-07-21 15:12:11'),(4,4,2,NULL,'2026-07-21 15:12:11','2026-07-21 15:12:11'),(5,4,3,NULL,'2026-07-21 15:12:11','2026-07-21 15:12:11'),(6,4,5,NULL,'2026-07-21 15:12:11','2026-07-21 15:12:11'),(7,5,7,NULL,'2026-07-21 15:12:11','2026-07-21 15:12:11'),(8,5,8,NULL,'2026-07-21 15:12:11','2026-07-21 15:12:11'),(9,5,9,NULL,'2026-07-21 15:12:11','2026-07-21 15:12:11'),(10,6,6,NULL,'2026-07-21 15:12:11','2026-07-21 15:12:11'),(11,6,7,NULL,'2026-07-21 15:12:11','2026-07-21 15:12:11'),(12,6,8,NULL,'2026-07-21 15:12:11','2026-07-21 15:12:11'),(13,7,4,NULL,'2026-07-21 15:12:11','2026-07-21 15:12:11'),(14,7,5,NULL,'2026-07-21 15:12:11','2026-07-21 15:12:11'),(15,7,7,NULL,'2026-07-21 15:12:11','2026-07-21 15:12:11');
/*!40000 ALTER TABLE `enrollments` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `failed_jobs`
--

DROP TABLE IF EXISTS `failed_jobs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `failed_jobs` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `uuid` varchar(255) NOT NULL,
  `connection` varchar(255) NOT NULL,
  `queue` varchar(255) NOT NULL,
  `payload` longtext NOT NULL,
  `exception` longtext NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`),
  KEY `failed_jobs_connection_queue_failed_at_index` (`connection`,`queue`,`failed_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `failed_jobs`
--

LOCK TABLES `failed_jobs` WRITE;
/*!40000 ALTER TABLE `failed_jobs` DISABLE KEYS */;
/*!40000 ALTER TABLE `failed_jobs` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `faqs`
--

DROP TABLE IF EXISTS `faqs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `faqs` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `question_ar` text NOT NULL,
  `question_en` text NOT NULL,
  `answer_ar` text NOT NULL,
  `answer_en` text NOT NULL,
  `sort_order` int(10) unsigned NOT NULL DEFAULT 0,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `faqs`
--

LOCK TABLES `faqs` WRITE;
/*!40000 ALTER TABLE `faqs` DISABLE KEYS */;
INSERT INTO `faqs` VALUES (1,'هل الدورات مجانية؟','Are the courses free?','العديد من دوراتنا مجانية بالكامل خصوصاً ضمن مبادرة \"من الخيمة للمهارة\"، وبعض الدورات المتقدمة برسوم رمزية لدعم استمرارية الأكاديمية.','Many of our courses are completely free, especially within the \"From Tent to Skill\" initiative. Some advanced courses have a symbolic fee to support the academy.',1,1,'2026-07-21 15:12:11','2026-07-21 15:12:11'),(2,'كيف أحصل على شهادة؟','How do I get a certificate?','بعد إتمام جميع دروس الدورة واجتياز الاختبارات، تصدر لك الأكاديمية شهادة موثقة برمز QR يمكن التحقق منها إلكترونياً.','After completing all lessons and passing the quizzes, the academy issues you a QR-verified certificate that can be validated online.',2,1,'2026-07-21 15:12:11','2026-07-21 15:12:11'),(3,'هل أحتاج خبرة سابقة للتسجيل؟','Do I need prior experience?','لا، معظم دوراتنا مصممة للمبتدئين وتبدأ من الصفر خطوة بخطوة.','No. Most of our courses are designed for beginners and start from zero, step by step.',3,1,'2026-07-21 15:12:11','2026-07-21 15:12:11'),(4,'كيف أتحقق من صحة شهادة؟','How can I verify a certificate?','من صفحة \"التحقق من الشهادة\" أدخل رقم الشهادة أو امسح رمز QR المطبوع عليها، وستظهر لك بياناتها كاملة فوراً.','From the \"Verify Certificate\" page, enter the certificate ID or scan its QR code, and its full details will appear instantly.',4,1,'2026-07-21 15:12:11','2026-07-21 15:12:11'),(5,'هل يمكنني التعلم من هاتفي فقط؟','Can I learn using only my phone?','نعم! منصتنا متجاوبة بالكامل مع الجوال، والعديد من الدورات مثل التصوير وصناعة المحتوى مصممة لتعتمد على الهاتف فقط.','Yes! Our platform is fully mobile-friendly, and many courses like photography and content creation are designed around the phone.',5,1,'2026-07-21 15:12:11','2026-07-21 15:12:11');
/*!40000 ALTER TABLE `faqs` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `instructors`
--

DROP TABLE IF EXISTS `instructors`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `instructors` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint(20) unsigned DEFAULT NULL,
  `name_ar` varchar(255) NOT NULL,
  `name_en` varchar(255) NOT NULL,
  `title_ar` varchar(255) DEFAULT NULL,
  `title_en` varchar(255) DEFAULT NULL,
  `bio_ar` text DEFAULT NULL,
  `bio_en` text DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `phone` varchar(255) DEFAULT NULL,
  `facebook` varchar(255) DEFAULT NULL,
  `linkedin` varchar(255) DEFAULT NULL,
  `is_featured` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `instructors_user_id_foreign` (`user_id`),
  CONSTRAINT `instructors_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `instructors`
--

LOCK TABLES `instructors` WRITE;
/*!40000 ALTER TABLE `instructors` DISABLE KEYS */;
INSERT INTO `instructors` VALUES (1,2,'أحمد خالد','Ahmad Khaled','مطور ويب ومدرب برمجة','Web Developer & Programming Trainer','مطور Full Stack بخبرة 8 سنوات، درّب مئات الشباب على البرمجة وتطوير الويب.','Full Stack developer with 8 years of experience, trained hundreds of youth in programming.',NULL,NULL,NULL,NULL,NULL,1,'2026-07-21 15:12:10','2026-07-21 15:12:10'),(2,NULL,'نور الهدى عادل','Nour Alhuda Adel','مصممة جرافيك وهوية بصرية','Graphic & Brand Identity Designer','مصممة محترفة متخصصة في الهوية البصرية وتصميم وسائل التواصل الاجتماعي.','Professional designer specialized in brand identity and social media design.',NULL,NULL,NULL,NULL,NULL,1,'2026-07-21 15:12:10','2026-07-21 15:12:10'),(3,NULL,'محمود سمير','Mahmoud Samir','خبير تسويق رقمي','Digital Marketing Expert','خبير في إدارة الحملات الإعلانية والتسويق عبر منصات التواصل.','Expert in ad campaigns management and social media marketing.',NULL,NULL,NULL,NULL,NULL,1,'2026-07-21 15:12:10','2026-07-21 15:12:10'),(4,NULL,'آلاء يوسف','Alaa Yousef','مدربة ذكاء اصطناعي وإنتاجية','AI & Productivity Trainer','متخصصة في توظيف أدوات الذكاء الاصطناعي لرفع الإنتاجية والتميز في سوق العمل.','Specialized in leveraging AI tools to boost productivity and excel in the job market.',NULL,NULL,NULL,NULL,NULL,1,'2026-07-21 15:12:10','2026-07-21 15:12:10');
/*!40000 ALTER TABLE `instructors` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `job_batches`
--

DROP TABLE IF EXISTS `job_batches`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `job_batches` (
  `id` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `total_jobs` int(11) NOT NULL,
  `pending_jobs` int(11) NOT NULL,
  `failed_jobs` int(11) NOT NULL,
  `failed_job_ids` longtext NOT NULL,
  `options` mediumtext DEFAULT NULL,
  `cancelled_at` int(11) DEFAULT NULL,
  `created_at` int(11) NOT NULL,
  `finished_at` int(11) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `job_batches`
--

LOCK TABLES `job_batches` WRITE;
/*!40000 ALTER TABLE `job_batches` DISABLE KEYS */;
/*!40000 ALTER TABLE `job_batches` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `jobs`
--

DROP TABLE IF EXISTS `jobs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `jobs` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `queue` varchar(255) NOT NULL,
  `payload` longtext NOT NULL,
  `attempts` smallint(5) unsigned NOT NULL,
  `reserved_at` int(10) unsigned DEFAULT NULL,
  `available_at` int(10) unsigned NOT NULL,
  `created_at` int(10) unsigned NOT NULL,
  PRIMARY KEY (`id`),
  KEY `jobs_queue_index` (`queue`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `jobs`
--

LOCK TABLES `jobs` WRITE;
/*!40000 ALTER TABLE `jobs` DISABLE KEYS */;
/*!40000 ALTER TABLE `jobs` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `lesson_completions`
--

DROP TABLE IF EXISTS `lesson_completions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `lesson_completions` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint(20) unsigned NOT NULL,
  `lesson_id` bigint(20) unsigned NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `lesson_completions_user_id_lesson_id_unique` (`user_id`,`lesson_id`),
  KEY `lesson_completions_lesson_id_foreign` (`lesson_id`),
  CONSTRAINT `lesson_completions_lesson_id_foreign` FOREIGN KEY (`lesson_id`) REFERENCES `lessons` (`id`) ON DELETE CASCADE,
  CONSTRAINT `lesson_completions_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `lesson_completions`
--

LOCK TABLES `lesson_completions` WRITE;
/*!40000 ALTER TABLE `lesson_completions` DISABLE KEYS */;
/*!40000 ALTER TABLE `lesson_completions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `lessons`
--

DROP TABLE IF EXISTS `lessons`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `lessons` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `course_id` bigint(20) unsigned NOT NULL,
  `title_ar` varchar(255) NOT NULL,
  `title_en` varchar(255) NOT NULL,
  `video_url` varchar(255) DEFAULT NULL,
  `content_ar` text DEFAULT NULL,
  `content_en` text DEFAULT NULL,
  `duration_minutes` int(10) unsigned NOT NULL DEFAULT 0,
  `sort_order` int(10) unsigned NOT NULL DEFAULT 0,
  `is_free_preview` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `lessons_course_id_foreign` (`course_id`),
  CONSTRAINT `lessons_course_id_foreign` FOREIGN KEY (`course_id`) REFERENCES `courses` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=43 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `lessons`
--

LOCK TABLES `lessons` WRITE;
/*!40000 ALTER TABLE `lessons` DISABLE KEYS */;
INSERT INTO `lessons` VALUES (1,1,'مقدمة إلى تطوير الويب','Introduction to Web Development','https://www.youtube.com/watch?v=ysz5S6PUM-U',NULL,NULL,25,1,1,'2026-07-21 15:12:10','2026-07-21 15:12:10'),(2,1,'بنية صفحة HTML','HTML Page Structure','https://www.youtube.com/watch?v=ysz5S6PUM-U',NULL,NULL,40,2,0,'2026-07-21 15:12:10','2026-07-21 15:12:10'),(3,1,'العناصر والوسوم الأساسية','Essential Elements & Tags','https://www.youtube.com/watch?v=ysz5S6PUM-U',NULL,NULL,45,3,0,'2026-07-21 15:12:10','2026-07-21 15:12:10'),(4,1,'مقدمة إلى CSS','Introduction to CSS','https://www.youtube.com/watch?v=ysz5S6PUM-U',NULL,NULL,35,4,0,'2026-07-21 15:12:10','2026-07-21 15:12:10'),(5,1,'التنسيق والألوان والخطوط','Styling, Colors & Fonts','https://www.youtube.com/watch?v=ysz5S6PUM-U',NULL,NULL,50,5,0,'2026-07-21 15:12:10','2026-07-21 15:12:10'),(6,1,'Flexbox و Grid','Flexbox & Grid','https://www.youtube.com/watch?v=ysz5S6PUM-U',NULL,NULL,55,6,0,'2026-07-21 15:12:10','2026-07-21 15:12:10'),(7,1,'مشروع عملي: موقع شخصي','Project: Personal Website','https://www.youtube.com/watch?v=ysz5S6PUM-U',NULL,NULL,90,7,0,'2026-07-21 15:12:10','2026-07-21 15:12:10'),(8,2,'مقدمة إلى JavaScript','Introduction to JavaScript','https://www.youtube.com/watch?v=ysz5S6PUM-U',NULL,NULL,30,1,1,'2026-07-21 15:12:10','2026-07-21 15:12:10'),(9,2,'المتغيرات وأنواع البيانات','Variables & Data Types','https://www.youtube.com/watch?v=ysz5S6PUM-U',NULL,NULL,45,2,0,'2026-07-21 15:12:10','2026-07-21 15:12:10'),(10,2,'الشروط والحلقات','Conditions & Loops','https://www.youtube.com/watch?v=ysz5S6PUM-U',NULL,NULL,50,3,0,'2026-07-21 15:12:10','2026-07-21 15:12:10'),(11,2,'الدوال','Functions','https://www.youtube.com/watch?v=ysz5S6PUM-U',NULL,NULL,45,4,0,'2026-07-21 15:12:10','2026-07-21 15:12:10'),(12,2,'التعامل مع DOM','Working with the DOM','https://www.youtube.com/watch?v=ysz5S6PUM-U',NULL,NULL,60,5,0,'2026-07-21 15:12:10','2026-07-21 15:12:10'),(13,2,'مشروع: تطبيق مهام تفاعلي','Project: Interactive To-Do App','https://www.youtube.com/watch?v=ysz5S6PUM-U',NULL,NULL,90,6,0,'2026-07-21 15:12:10','2026-07-21 15:12:10'),(14,3,'مدخل إلى عالم التصميم','Intro to the Design World','https://www.youtube.com/watch?v=ysz5S6PUM-U',NULL,NULL,30,1,1,'2026-07-21 15:12:10','2026-07-21 15:12:10'),(15,3,'نظرية الألوان','Color Theory','https://www.youtube.com/watch?v=ysz5S6PUM-U',NULL,NULL,45,2,0,'2026-07-21 15:12:10','2026-07-21 15:12:10'),(16,3,'الخطوط والتايبوغرافي','Fonts & Typography','https://www.youtube.com/watch?v=ysz5S6PUM-U',NULL,NULL,45,3,0,'2026-07-21 15:12:10','2026-07-21 15:12:10'),(17,3,'أساسيات التكوين','Composition Basics','https://www.youtube.com/watch?v=ysz5S6PUM-U',NULL,NULL,50,4,0,'2026-07-21 15:12:10','2026-07-21 15:12:10'),(18,3,'تصميم منشورات السوشال ميديا','Social Media Post Design','https://www.youtube.com/watch?v=ysz5S6PUM-U',NULL,NULL,60,5,0,'2026-07-21 15:12:10','2026-07-21 15:12:10'),(19,3,'مشروع: هوية بصرية كاملة','Project: Full Brand Identity','https://www.youtube.com/watch?v=ysz5S6PUM-U',NULL,NULL,120,6,0,'2026-07-21 15:12:10','2026-07-21 15:12:10'),(20,4,'أساسيات صناعة المحتوى','Content Creation Basics','https://www.youtube.com/watch?v=ysz5S6PUM-U',NULL,NULL,35,1,1,'2026-07-21 15:12:10','2026-07-21 15:12:10'),(21,4,'كتابة السيناريو','Script Writing','https://www.youtube.com/watch?v=ysz5S6PUM-U',NULL,NULL,40,2,0,'2026-07-21 15:12:10','2026-07-21 15:12:10'),(22,4,'المونتاج بتطبيق CapCut','Editing with CapCut','https://www.youtube.com/watch?v=ysz5S6PUM-U',NULL,NULL,60,3,0,'2026-07-21 15:12:10','2026-07-21 15:12:10'),(23,4,'مشروع: فيديو قصير احترافي','Project: Professional Short Video','https://www.youtube.com/watch?v=ysz5S6PUM-U',NULL,NULL,60,4,0,'2026-07-21 15:12:10','2026-07-21 15:12:10'),(24,5,'أساسيات التصوير','Photography Basics','https://www.youtube.com/watch?v=ysz5S6PUM-U',NULL,NULL,30,1,1,'2026-07-21 15:12:10','2026-07-21 15:12:10'),(25,5,'قواعد التكوين','Composition Rules','https://www.youtube.com/watch?v=ysz5S6PUM-U',NULL,NULL,40,2,0,'2026-07-21 15:12:10','2026-07-21 15:12:10'),(26,5,'الإضاءة الطبيعية','Natural Lighting','https://www.youtube.com/watch?v=ysz5S6PUM-U',NULL,NULL,40,3,0,'2026-07-21 15:12:10','2026-07-21 15:12:10'),(27,5,'تعديل الصور بـ Lightroom Mobile','Editing with Lightroom Mobile','https://www.youtube.com/watch?v=ysz5S6PUM-U',NULL,NULL,50,4,0,'2026-07-21 15:12:10','2026-07-21 15:12:10'),(28,6,'مدخل إلى التسويق الرقمي','Intro to Digital Marketing','https://www.youtube.com/watch?v=ysz5S6PUM-U',NULL,NULL,35,1,1,'2026-07-21 15:12:10','2026-07-21 15:12:10'),(29,6,'بناء الاستراتيجية التسويقية','Building a Marketing Strategy','https://www.youtube.com/watch?v=ysz5S6PUM-U',NULL,NULL,50,2,0,'2026-07-21 15:12:10','2026-07-21 15:12:10'),(30,6,'إعلانات فيسبوك وإنستغرام','Facebook & Instagram Ads','https://www.youtube.com/watch?v=ysz5S6PUM-U',NULL,NULL,70,3,0,'2026-07-21 15:12:10','2026-07-21 15:12:10'),(31,6,'تحليل النتائج والتحسين','Analytics & Optimization','https://www.youtube.com/watch?v=ysz5S6PUM-U',NULL,NULL,45,4,0,'2026-07-21 15:12:10','2026-07-21 15:12:10'),(32,7,'ما هو الذكاء الاصطناعي؟','What is AI?','https://www.youtube.com/watch?v=ysz5S6PUM-U',NULL,NULL,30,1,1,'2026-07-21 15:12:10','2026-07-21 15:12:10'),(33,7,'احتراف كتابة الأوامر Prompts','Mastering Prompts','https://www.youtube.com/watch?v=ysz5S6PUM-U',NULL,NULL,50,2,0,'2026-07-21 15:12:10','2026-07-21 15:12:10'),(34,7,'أدوات AI للتصميم والمحتوى','AI Tools for Design & Content','https://www.youtube.com/watch?v=ysz5S6PUM-U',NULL,NULL,55,3,0,'2026-07-21 15:12:10','2026-07-21 15:12:10'),(35,7,'مشروع: سير عمل متكامل بالـ AI','Project: Complete AI Workflow','https://www.youtube.com/watch?v=ysz5S6PUM-U',NULL,NULL,60,4,0,'2026-07-21 15:12:10','2026-07-21 15:12:10'),(36,8,'مدخل إلى العمل الحر','Intro to Freelancing','https://www.youtube.com/watch?v=ysz5S6PUM-U',NULL,NULL,30,1,1,'2026-07-21 15:12:10','2026-07-21 15:12:10'),(37,8,'بناء الملف المهني','Building Your Portfolio','https://www.youtube.com/watch?v=ysz5S6PUM-U',NULL,NULL,45,2,0,'2026-07-21 15:12:10','2026-07-21 15:12:10'),(38,8,'منصات العمل الحر','Freelance Platforms','https://www.youtube.com/watch?v=ysz5S6PUM-U',NULL,NULL,50,3,0,'2026-07-21 15:12:10','2026-07-21 15:12:10'),(39,8,'التسعير والتفاوض مع العملاء','Pricing & Client Negotiation','https://www.youtube.com/watch?v=ysz5S6PUM-U',NULL,NULL,40,4,0,'2026-07-21 15:12:10','2026-07-21 15:12:10'),(40,9,'أساسيات التواصل الفعال','Effective Communication Basics','https://www.youtube.com/watch?v=ysz5S6PUM-U',NULL,NULL,35,1,1,'2026-07-21 15:12:10','2026-07-21 15:12:10'),(41,9,'مهارات العرض والتقديم','Presentation Skills','https://www.youtube.com/watch?v=ysz5S6PUM-U',NULL,NULL,45,2,0,'2026-07-21 15:12:10','2026-07-21 15:12:10'),(42,9,'القيادة وإدارة الفريق','Leadership & Team Management','https://www.youtube.com/watch?v=ysz5S6PUM-U',NULL,NULL,50,3,0,'2026-07-21 15:12:10','2026-07-21 15:12:10');
/*!40000 ALTER TABLE `lessons` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `migrations`
--

DROP TABLE IF EXISTS `migrations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `migrations` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `migrations`
--

LOCK TABLES `migrations` WRITE;
/*!40000 ALTER TABLE `migrations` DISABLE KEYS */;
INSERT INTO `migrations` VALUES (1,'0001_01_01_000000_create_users_table',1),(2,'0001_01_01_000001_create_cache_table',1),(3,'0001_01_01_000002_create_jobs_table',1),(4,'2026_07_21_000001_create_skillup_tables',1),(5,'2026_07_25_000001_add_file_path_to_certificates',2),(6,'2026_07_25_000002_add_design_fields_to_certificates',3);
/*!40000 ALTER TABLE `migrations` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `password_reset_tokens`
--

DROP TABLE IF EXISTS `password_reset_tokens`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `password_reset_tokens`
--

LOCK TABLES `password_reset_tokens` WRITE;
/*!40000 ALTER TABLE `password_reset_tokens` DISABLE KEYS */;
/*!40000 ALTER TABLE `password_reset_tokens` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `posts`
--

DROP TABLE IF EXISTS `posts`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `posts` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `title_ar` varchar(255) NOT NULL,
  `title_en` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `body_ar` text DEFAULT NULL,
  `body_en` text DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `is_published` tinyint(1) NOT NULL DEFAULT 1,
  `user_id` bigint(20) unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `posts_slug_unique` (`slug`),
  KEY `posts_user_id_foreign` (`user_id`),
  CONSTRAINT `posts_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `posts`
--

LOCK TABLES `posts` WRITE;
/*!40000 ALTER TABLE `posts` DISABLE KEYS */;
/*!40000 ALTER TABLE `posts` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `quiz_attempts`
--

DROP TABLE IF EXISTS `quiz_attempts`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `quiz_attempts` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint(20) unsigned NOT NULL,
  `quiz_id` bigint(20) unsigned NOT NULL,
  `score` int(10) unsigned NOT NULL DEFAULT 0,
  `passed` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `quiz_attempts_user_id_foreign` (`user_id`),
  KEY `quiz_attempts_quiz_id_foreign` (`quiz_id`),
  CONSTRAINT `quiz_attempts_quiz_id_foreign` FOREIGN KEY (`quiz_id`) REFERENCES `quizzes` (`id`) ON DELETE CASCADE,
  CONSTRAINT `quiz_attempts_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `quiz_attempts`
--

LOCK TABLES `quiz_attempts` WRITE;
/*!40000 ALTER TABLE `quiz_attempts` DISABLE KEYS */;
/*!40000 ALTER TABLE `quiz_attempts` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `quiz_questions`
--

DROP TABLE IF EXISTS `quiz_questions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `quiz_questions` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `quiz_id` bigint(20) unsigned NOT NULL,
  `question_ar` text NOT NULL,
  `question_en` text NOT NULL,
  `options_ar` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL CHECK (json_valid(`options_ar`)),
  `options_en` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL CHECK (json_valid(`options_en`)),
  `correct_index` tinyint(3) unsigned NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `quiz_questions_quiz_id_foreign` (`quiz_id`),
  CONSTRAINT `quiz_questions_quiz_id_foreign` FOREIGN KEY (`quiz_id`) REFERENCES `quizzes` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `quiz_questions`
--

LOCK TABLES `quiz_questions` WRITE;
/*!40000 ALTER TABLE `quiz_questions` DISABLE KEYS */;
INSERT INTO `quiz_questions` VALUES (1,1,'ما هو الوسم الصحيح لأكبر عنوان في HTML؟','Which tag defines the largest heading in HTML?','[\"<h1>\",\"<h6>\",\"<head>\",\"<title>\"]','[\"<h1>\",\"<h6>\",\"<head>\",\"<title>\"]',0,'2026-07-21 15:12:11','2026-07-21 15:12:11'),(2,1,'ماذا تعني CSS؟','What does CSS stand for?','[\"\\u0623\\u0648\\u0631\\u0627\\u0642 \\u0627\\u0644\\u0623\\u0646\\u0645\\u0627\\u0637 \\u0627\\u0644\\u0645\\u062a\\u062a\\u0627\\u0644\\u064a\\u0629\",\"\\u0644\\u063a\\u0629 \\u0628\\u0631\\u0645\\u062c\\u0629\",\"\\u0642\\u0627\\u0639\\u062f\\u0629 \\u0628\\u064a\\u0627\\u0646\\u0627\\u062a\",\"\\u0646\\u0638\\u0627\\u0645 \\u062a\\u0634\\u063a\\u064a\\u0644\"]','[\"Cascading Style Sheets\",\"A programming language\",\"A database\",\"An operating system\"]',0,'2026-07-21 15:12:11','2026-07-21 15:12:11'),(3,1,'أي خاصية تغيّر لون النص في CSS؟','Which CSS property changes text color?','[\"color\",\"background\",\"font-size\",\"margin\"]','[\"color\",\"background\",\"font-size\",\"margin\"]',0,'2026-07-21 15:12:11','2026-07-21 15:12:11');
/*!40000 ALTER TABLE `quiz_questions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `quizzes`
--

DROP TABLE IF EXISTS `quizzes`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `quizzes` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `course_id` bigint(20) unsigned NOT NULL,
  `title_ar` varchar(255) NOT NULL,
  `title_en` varchar(255) NOT NULL,
  `pass_score` int(10) unsigned NOT NULL DEFAULT 60,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `quizzes_course_id_foreign` (`course_id`),
  CONSTRAINT `quizzes_course_id_foreign` FOREIGN KEY (`course_id`) REFERENCES `courses` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `quizzes`
--

LOCK TABLES `quizzes` WRITE;
/*!40000 ALTER TABLE `quizzes` DISABLE KEYS */;
INSERT INTO `quizzes` VALUES (1,1,'اختبار أساسيات HTML','HTML Basics Quiz',60,'2026-07-21 15:12:10','2026-07-21 15:12:10');
/*!40000 ALTER TABLE `quizzes` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `reviews`
--

DROP TABLE IF EXISTS `reviews`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `reviews` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint(20) unsigned NOT NULL,
  `course_id` bigint(20) unsigned NOT NULL,
  `rating` tinyint(3) unsigned NOT NULL DEFAULT 5,
  `comment` text DEFAULT NULL,
  `is_approved` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `reviews_user_id_foreign` (`user_id`),
  KEY `reviews_course_id_foreign` (`course_id`),
  CONSTRAINT `reviews_course_id_foreign` FOREIGN KEY (`course_id`) REFERENCES `courses` (`id`) ON DELETE CASCADE,
  CONSTRAINT `reviews_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `reviews`
--

LOCK TABLES `reviews` WRITE;
/*!40000 ALTER TABLE `reviews` DISABLE KEYS */;
INSERT INTO `reviews` VALUES (1,4,1,5,'دورة رائعة غيّرت مساري المهني، الشرح عملي وبسيط. شكراً SkillUp!',1,'2026-07-21 15:12:11','2026-07-21 15:12:11'),(2,5,2,5,'أفضل تجربة تعليمية مررت بها، المدرب متمكن والمحتوى منظم.',1,'2026-07-21 15:12:11','2026-07-21 15:12:11'),(3,6,3,4,'محتوى مميز ومشاريع عملية حقيقية أضفتها لملفي المهني.',1,'2026-07-21 15:12:11','2026-07-21 15:12:11'),(4,7,4,5,'بفضل هذه الدورة حصلت على أول مشروع عمل حر لي!',1,'2026-07-21 15:12:11','2026-07-21 15:12:11');
/*!40000 ALTER TABLE `reviews` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `sessions`
--

DROP TABLE IF EXISTS `sessions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `sessions` (
  `id` varchar(255) NOT NULL,
  `user_id` bigint(20) unsigned DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `payload` longtext NOT NULL,
  `last_activity` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `sessions_user_id_index` (`user_id`),
  KEY `sessions_last_activity_index` (`last_activity`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `sessions`
--

LOCK TABLES `sessions` WRITE;
/*!40000 ALTER TABLE `sessions` DISABLE KEYS */;
/*!40000 ALTER TABLE `sessions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `settings`
--

DROP TABLE IF EXISTS `settings`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `settings` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `key` varchar(255) NOT NULL,
  `value` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `settings_key_unique` (`key`)
) ENGINE=InnoDB AUTO_INCREMENT=30 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `settings`
--

LOCK TABLES `settings` WRITE;
/*!40000 ALTER TABLE `settings` DISABLE KEYS */;
INSERT INTO `settings` VALUES (1,'academy_name_ar','SkillUp Co','2026-07-21 15:12:11','2026-07-21 15:12:11'),(2,'academy_name_en','SkillUp Co','2026-07-21 15:12:11','2026-07-21 15:12:11'),(3,'tagline_ar','من الخيمة إلى المهارة… ومن المهارة إلى المستقبل','2026-07-21 15:12:11','2026-07-21 15:12:11'),(4,'tagline_en','From the tent to the skill… and from the skill to the future','2026-07-21 15:12:11','2026-07-21 15:12:11'),(5,'about_ar','بدأت فكرة SkillUp Co من مجموعة شباب آمنوا بأن المهارة يمكن أن تفتح أبواباً جديدة للشباب في ظل الظروف الصعبة. نقدم تدريبات عملية تساعد الشباب على تطوير أنفسهم والاستعداد لسوق العمل، ونصنع بيئة آمنة وداعمة ومحفّزة تساعدك على اكتشاف نفسك وتطوير قدراتك خطوة بخطوة.','2026-07-21 15:12:11','2026-07-21 15:12:11'),(6,'about_en','SkillUp Co started with a group of young people who believed that skills can open new doors for youth in difficult circumstances. We provide practical training that helps young people develop themselves and prepare for the job market, in a safe, supportive and motivating environment.','2026-07-21 15:12:11','2026-07-21 15:12:11'),(7,'vision_ar','أن تكون SkillUp Co منصةً رائدة لتطوير المهارات ومصدر إلهام لكل شخص يسعى للتقدم، حيث تتحوّل الأفكار إلى إنجازات والطموح إلى واقع — وأن نصنع جيلاً قادراً على كسر الظروف الصعبة بالعلم والمهارة، وتحويل الخيام من مكان انتظار إلى نقطة انطلاق نحو المستقبل.','2026-07-21 15:12:11','2026-07-21 15:12:11'),(8,'vision_en','To be a leading skills-development platform and a source of inspiration for everyone striving for progress — turning ideas into achievements and ambition into reality, building a generation able to break hard circumstances with knowledge and skill.','2026-07-21 15:12:11','2026-07-21 15:12:11'),(9,'mission_ar','تمكين الشباب من خلال التعلم العملي والتجربة، وبناء جيل واعٍ قادر على مواكبة التطور وصناعة الفرص بنفسه. نربط بين المعرفة والتطبيق لإيصال التعليم والمهارات الحديثة لكل شاب وشابة — خصوصاً في المناطق المهمشة ومراكز الإيواء.','2026-07-21 15:12:11','2026-07-21 15:12:11'),(10,'mission_en','Empowering youth through practical learning and experience, building an aware generation able to keep pace with development and create its own opportunities — especially in marginalized areas and shelters.','2026-07-21 15:12:11','2026-07-21 15:12:11'),(11,'primary_color','#186a60','2026-07-21 15:12:11','2026-07-21 16:02:27'),(12,'secondary_color','#dfa92c','2026-07-21 15:12:11','2026-07-21 16:02:27'),(13,'contact_email','info@skillup.ps','2026-07-21 15:12:11','2026-07-21 15:12:11'),(14,'contact_phone','+970594148171','2026-07-21 15:12:11','2026-07-21 15:12:11'),(15,'contact_address_ar','غزة، فلسطين','2026-07-21 15:12:11','2026-07-21 15:12:11'),(16,'contact_address_en','Gaza, Palestine','2026-07-21 15:12:11','2026-07-21 15:12:11'),(17,'facebook','https://facebook.com/skillupacademy','2026-07-21 15:12:11','2026-07-21 15:12:11'),(18,'instagram','https://instagram.com/skillupacademy','2026-07-21 15:12:11','2026-07-21 15:12:11'),(19,'whatsapp','https://wa.me/970594148171','2026-07-21 15:12:11','2026-07-21 15:12:11'),(20,'telegram',NULL,'2026-07-21 15:12:11','2026-07-21 16:02:27'),(21,'youtube',NULL,'2026-07-21 15:12:11','2026-07-21 16:02:27'),(22,'linkedin',NULL,'2026-07-21 15:12:11','2026-07-21 16:02:27'),(23,'logo','uploads/logo_6a5fc2434197b.jpeg','2026-07-21 15:12:11','2026-07-21 16:02:27'),(24,'cert_company_ar','SkillUp Co','2026-07-25 17:30:37','2026-07-25 17:30:37'),(25,'cert_company_en','SkillUp Co','2026-07-25 17:30:37','2026-07-25 17:30:37'),(26,'cert_tagline_en','SkillUp Co — Training & Development','2026-07-25 17:30:37','2026-07-25 17:30:37'),(27,'cert_ceo_name','م. إبراهيم بدر','2026-07-25 17:30:37','2026-07-25 17:30:37'),(28,'cert_ceo_title_ar','المدير التنفيذي','2026-07-25 17:30:37','2026-07-25 17:30:37'),(29,'cert_ceo_title_en','Chief Executive Officer','2026-07-25 17:30:37','2026-07-25 17:30:37');
/*!40000 ALTER TABLE `settings` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `testimonials`
--

DROP TABLE IF EXISTS `testimonials`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `testimonials` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name_ar` varchar(255) NOT NULL,
  `name_en` varchar(255) NOT NULL,
  `role_ar` varchar(255) DEFAULT NULL,
  `role_en` varchar(255) DEFAULT NULL,
  `content_ar` text NOT NULL,
  `content_en` text NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `sort_order` int(10) unsigned NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `testimonials`
--

LOCK TABLES `testimonials` WRITE;
/*!40000 ALTER TABLE `testimonials` DISABLE KEYS */;
INSERT INTO `testimonials` VALUES (1,'سارة أحمد','Sara Ahmad','خريجة دورة التصميم','Design Course Graduate','من داخل الخيمة تعلمت التصميم، واليوم أعمل بشكل حر وأساعد عائلتي. SkillUp غيّرت حياتي فعلاً.','From inside the tent I learned design, and today I freelance and support my family. SkillUp truly changed my life.',NULL,1,1,'2026-07-21 15:12:11','2026-07-21 15:12:11'),(2,'يوسف علي','Yousef Ali','متدرب برمجة','Programming Trainee','كنت أضيع وقتي بلا هدف، والآن أبني مواقع ويب حقيقية وأخطط لمستقبلي المهني بثقة.','I used to waste my time aimlessly. Now I build real websites and plan my career with confidence.',NULL,1,2,'2026-07-21 15:12:11','2026-07-21 15:12:11'),(3,'ليان محمود','Layan Mahmoud','صانعة محتوى','Content Creator','تعلمت المونتاج وصناعة المحتوى من هاتفي فقط، وبدأت أستقبل طلبات عمل من عملاء حقيقيين.','I learned editing and content creation using only my phone, and started receiving real client work.',NULL,1,3,'2026-07-21 15:12:11','2026-07-21 15:12:11');
/*!40000 ALTER TABLE `testimonials` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `users` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','instructor','student') NOT NULL DEFAULT 'student',
  `phone` varchar(255) DEFAULT NULL,
  `avatar` varchar(255) DEFAULT NULL,
  `bio` text DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `users`
--

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` VALUES (1,'مدير الأكاديمية','admin@skillup.ps',NULL,'$2y$12$..uufAfCZ9/tW90nirpLxe1zVKSQrgniDt8cH0kBfzGEiDuBX5uDe','admin','+970594148171',NULL,NULL,1,NULL,'2026-07-21 15:12:08','2026-07-21 15:12:08'),(2,'أحمد خالد','instructor@skillup.ps',NULL,'$2y$12$4Zr4FiFI.FxclIHxVEqtLODKjAXg3ct8jqmX1VEmrHWakCyDm14La','instructor',NULL,NULL,NULL,1,NULL,'2026-07-21 15:12:08','2026-07-21 15:12:08'),(3,'محمد سامي','student@skillup.ps',NULL,'$2y$12$xqJc0iyRHxuqVTonHojBJuxMeHlSXDWoa9I/lPvSHA2jumo8TpXs6','student',NULL,NULL,NULL,1,NULL,'2026-07-21 15:12:09','2026-07-21 15:12:09'),(4,'سارة أحمد','sara@example.com',NULL,'$2y$12$DUDihxzYnMeW5pJ4Ahl8DuUeWwNfdp5BTTvxb5c5BJLp8oRJYDCtS','student',NULL,NULL,NULL,1,NULL,'2026-07-21 15:12:09','2026-07-21 15:12:09'),(5,'يوسف علي','yousef@example.com',NULL,'$2y$12$aJG2GX/Er46IIyGzGTT0Y.0JSPpLLT.0ek2QSbghfTlhIm0BuwUT2','student',NULL,NULL,NULL,1,NULL,'2026-07-21 15:12:09','2026-07-21 15:12:09'),(6,'ليان محمود','layan@example.com',NULL,'$2y$12$f/M8ZaqYviifiLE5cSPB0uJE2MQQfYZN9DViye5z5omSmbbJgzWnq','student',NULL,NULL,NULL,1,NULL,'2026-07-21 15:12:10','2026-07-21 15:12:10'),(7,'عمر حسن','omar@example.com',NULL,'$2y$12$FVA5OCJxNraqS0PTooQuue4prJbjWBg3gmq6catlF6i5lDVALNl9G','student',NULL,NULL,NULL,1,NULL,'2026-07-21 15:12:10','2026-07-21 15:12:10'),(8,'ابراهيم','anasalshanti8@gmail.com',NULL,'$2y$12$Eo1PBUS8/L7LTw68n9zHleVnKzyqs3B4KHg9eNgYes1DCNggjnM2q','student','059595995',NULL,NULL,1,NULL,'2026-07-21 15:48:06','2026-07-21 15:48:06'),(9,'عبدالله الزعيم','anasshanti5@gmail.com',NULL,'$2y$12$NGa2SGvsb.Q2N3f5m25tre4wZ74FnJwnh/ZPBJvnsSCZXpdHhzVh.','student','0595725595',NULL,NULL,1,NULL,'2026-07-25 14:05:11','2026-07-25 14:05:11');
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

-- Dump completed on 2026-07-25 20:32:31
