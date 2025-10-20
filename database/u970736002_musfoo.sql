/*M!999999\- enable the sandbox mode */ 
-- MariaDB dump 10.19-11.8.3-MariaDB, for Linux (x86_64)
--
-- Host: localhost    Database: u970736002_musfoo
-- ------------------------------------------------------
-- Server version	11.8.3-MariaDB-log

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*M!100616 SET @OLD_NOTE_VERBOSITY=@@NOTE_VERBOSITY, NOTE_VERBOSITY=0 */;

--
-- Table structure for table `barangays`
--

DROP TABLE IF EXISTS `barangays`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `barangays` (
  `barangay_id` int(11) NOT NULL AUTO_INCREMENT,
  `barangay_name` text NOT NULL,
  `municipality_id` int(11) NOT NULL,
  PRIMARY KEY (`barangay_id`)
) ENGINE=InnoDB AUTO_INCREMENT=386 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `barangays`
--

/*!40000 ALTER TABLE `barangays` DISABLE KEYS */;
set autocommit=0;
INSERT INTO `barangays` VALUES
(1,'Alegria',1),
(2,'Bagong Buhay',1),
(3,'Bella',1),
(4,'Calades',1),
(5,'Concepcion',1),
(6,'Dawa-dawa',1),
(7,'Gulayon',1),
(8,'Ilisan',1),
(9,'Kapatagan',1),
(10,'Kauswagan',1),
(11,'Kawayan',1),
(12,'La Paz',1),
(13,'Lambuyogan',1),
(14,'Lapirawan',1),
(15,'Litayon',1),
(16,'Lutiman',1),
(17,'Milagrosa Baluno',1),
(18,'Naga-naga',1),
(19,'Pandan-pandan',1),
(20,'Payongan',1),
(21,'Poblacion',1),
(22,'Santa Maria',1),
(23,'Santo Niño',1),
(24,'Talaptap',1),
(25,'Tampalan',1),
(26,'Tandiong Muslim',1),
(27,'Timbang-timbang',1),
(28,'Agutayan',2),
(29,'Bagong Borbon',2),
(30,'Basalem',2),
(31,'Bawang',2),
(32,'Bliss',2),
(33,'Bulaan',2),
(34,'Compostela',2),
(35,'Danlugan',2),
(36,'Datu Panas',2),
(37,'Del Monte',2),
(38,'Guintuloan',2),
(39,'Guitom',2),
(40,'Guminta',2),
(41,'Labrador',2),
(42,'Lantawan',2),
(43,'Mabuhay',2),
(44,'Maganay',2),
(45,'Manlin',2),
(46,'Muyo',2),
(47,'Pamintayan',2),
(48,'Pling',2),
(49,'Poblacion',2),
(50,'Pulog',2),
(51,'San Jose',2),
(52,'Talairan',2),
(53,'Talamimi',2),
(54,'Villacastor (Galit)',2),
(55,'Balangao',3),
(56,'Butong',3),
(57,'Ditay',3),
(58,'Gaulan',3),
(59,'Goling',3),
(60,'Guinoman',3),
(61,'Kauswagan',3),
(62,'Lindang',3),
(63,'Lobing',3),
(64,'Luop',3),
(65,'Manangon',3),
(66,'Mejo',3),
(67,'Natan',3),
(68,'Paradise',3),
(69,'Pilar',3),
(70,'Poblacion (Diplahan)',3),
(71,'Sampoli A',3),
(72,'Sampoli B',3),
(73,'Santa Cruz',3),
(74,'Songcuya',3),
(75,'Tinongtongan',3),
(76,'Tuno',3),
(77,'Balugo',4),
(78,'Bolungisan',4),
(79,'Baluyan',4),
(80,'Cana-an',4),
(81,'Dumpoc',4),
(82,'Gandiangan',4),
(83,'Guintolan',4),
(84,'Israel (Balian Israel)',4),
(85,'Lower Baluran',4),
(86,'La Victoria',4),
(87,'Little Baguio',4),
(88,'Lumbog',4),
(89,'Lumpanac',4),
(90,'Mali Little Baguio',4),
(91,'Poblacion (Santa Fe)',4),
(92,'Pulawan (Mountain View)',4),
(93,'San Jose',4),
(94,'Santa Barbara',4),
(95,'Upper Baluran',4),
(96,'Bacalan',5),
(97,'Bangkerohan',5),
(98,'Buluan',5),
(99,'Caparan',5),
(100,'Domandan',5),
(101,'Don Andres',5),
(102,'Doña Josefa',5),
(103,'Guituan',5),
(104,'Ipil Heights',5),
(105,'Labe',5),
(106,'Logan',5),
(107,'Tirso Babiera (Lower Ipil Heights)',5),
(108,'Lower Taway',5),
(109,'Lumbia',5),
(110,'Maasin',5),
(111,'Magdaup',5),
(112,'Makilas',5),
(113,'Pangi',5),
(114,'Poblacion',5),
(115,'Sanito',5),
(116,'Suclema',5),
(117,'Taway',5),
(118,'Tenan',5),
(119,'Tiayon',5),
(120,'Timalang',5),
(121,'Tomitom',5),
(122,'Upper Pangi',5),
(123,'Veteran\'s Village',5),
(124,'Banker',6),
(125,'Bolo Battalion',6),
(126,'Buayan',6),
(127,'Cainglet',6),
(128,'Calapan',6),
(129,'Francisco L. Peña, Sr.',6),
(130,'Concepcion (Balungis)',6),
(131,'Diampak',6),
(132,'Dipala',6),
(133,'Gacbusan',6),
(134,'Goodyear',6),
(135,'Lacnapan',6),
(136,'Little Baguio',6),
(137,'Lumbayao',6),
(138,'Nazareth',6),
(139,'Palinta',6),
(140,'Peñaranda',6),
(141,'Poblacion',6),
(142,'Riverside',6),
(143,'Sanghanan',6),
(144,'Santa Cruz',6),
(145,'Sayao',6),
(146,'Shiolan',6),
(147,'Simbol',6),
(148,'Sininan',6),
(149,'Tamin',6),
(150,'Tampilisan',6),
(151,'Tigbangagan',6),
(152,'Timuay Danda (Mangahas)',6),
(153,'Abunda',7),
(154,'Bagong Silang (Tumalog)',7),
(155,'Bangkaw-bangkaw',7),
(156,'Caliran (Turko)',7),
(157,'Catipan',7),
(158,'Kauswagan',7),
(159,'Ligaya',7),
(160,'Looc-Barlac',7),
(161,'Malinao (Sagasa)',7),
(162,'Pamansaan',7),
(163,'Pinalim (San Roque)',7),
(164,'Poblacion (Mabuhay)',7),
(165,'Punawan',7),
(166,'Santo Niño (Tobi-an)',7),
(167,'Sawa',7),
(168,'Sioton',7),
(169,'Taguisian',7),
(170,'Tandu-Comot (Katipunan)',7),
(171,'Bacao',8),
(172,'Basakbawang',8),
(173,'Bontong',8),
(174,'Camanga',8),
(175,'Candiis',8),
(176,'Catituan',8),
(177,'Dansulao',8),
(178,'Del Pilar',8),
(179,'Guilawa',8),
(180,'Kigay',8),
(181,'La Dicha',8),
(182,'Lipacan',8),
(183,'Logpond',8),
(184,'Malongon',8),
(185,'Molom',8),
(186,'Mabini',8),
(187,'Overland',8),
(188,'Palalian',8),
(189,'Payag',8),
(190,'Poblacion',8),
(191,'Rebocon',8),
(192,'Aguinaldo',9),
(193,'Baga',9),
(194,'Baluno',9),
(195,'Bangkaw-bangkaw',9),
(196,'Cabong',9),
(197,'Crossing Santa Clara',9),
(198,'Gubawang',9),
(199,'Guintoloan',9),
(200,'Kaliantana',9),
(201,'La Paz',9),
(202,'Lower Sulitan',9),
(203,'Mamagon',9),
(204,'Marsolo',9),
(205,'Poblacion',9),
(206,'San Isidro',9),
(207,'Sandayong',9),
(208,'Santa Clara',9),
(209,'Sulo',9),
(210,'Tambanan',9),
(211,'Taytay Manubo',9),
(212,'Tilubog',9),
(213,'Tipan',9),
(214,'Upper Sulitan',9),
(215,'Bateria',10),
(216,'Calais',10),
(217,'Esperanza',10),
(218,'Fama',10),
(219,'Galas',10),
(220,'Gandaan',10),
(221,'Kahayagan',10),
(222,'Looc Sapi',10),
(223,'Matim',10),
(224,'Noque',10),
(225,'Pulo Laum',10),
(226,'Pulo Mabao',10),
(227,'San Isidro',10),
(228,'San Jose',10),
(229,'Santa Maria',10),
(230,'Solar (Poblacion)',10),
(231,'Tambanan',10),
(232,'Villacorte',10),
(233,'Villagonzalo',10),
(234,'Balian',11),
(235,'Balogo',11),
(236,'Balungisan',11),
(237,'Binangonan',11),
(238,'Bulacan',11),
(239,'Bulawan',11),
(240,'Calape',11),
(241,'Dalama',11),
(242,'Fatima (Silal)',11),
(243,'Guiwan',11),
(244,'Katipunan',11),
(245,'Kima',11),
(246,'Kulasian',11),
(247,'Kulisap',11),
(248,'La Fortuna',11),
(249,'Labatan',11),
(250,'Mayabo (Santa Maria)',11),
(251,'Minundas (Santo. Niño)',11),
(252,'Mountain View (Puluan)',11),
(253,'Nanan',11),
(254,'Poblacion (Payao)',11),
(255,'San Isidro',11),
(256,'San Roque',11),
(257,'San Vicente (Binangonan)',11),
(258,'Silal',11),
(259,'Sumilong',11),
(260,'Talaptap',11),
(261,'Upper Sumilong',11),
(262,'Ali Alsree',12),
(263,'Balansag',12),
(264,'Calula',12),
(265,'Casacon',12),
(266,'Don Perfecto',12),
(267,'Gango',12),
(268,'Katipunan',12),
(269,'Kulambugan',12),
(270,'Mabini',12),
(271,'Magsaysay',12),
(272,'Malubal',12),
(273,'New Antique',12),
(274,'New Sagay',12),
(275,'Palmera',12),
(276,'Pres. Roxas',12),
(277,'Remedios',12),
(278,'San Antonio',12),
(279,'San Fernandino',12),
(280,'San Jose',12),
(281,'Santo Rosario',12),
(282,'Siawang',12),
(283,'Silingan',12),
(284,'Surabay',12),
(285,'Taruc',12),
(286,'Tilasan',12),
(287,'Tupilac',12),
(288,'Bagongsilang',13),
(289,'Balagon',13),
(290,'Balingasan',13),
(291,'Balucanan',13),
(292,'Bataan (Dacanay)',13),
(293,'Batu',13),
(294,'Buyogan',13),
(295,'Camanga',13),
(296,'Coloran',13),
(297,'Kimos (Kima)',13),
(298,'Labasan',13),
(299,'Lagting',13),
(300,'Laih',13),
(301,'Logpond',13),
(302,'Magsaysay',13),
(303,'Mahayahay',13),
(304,'Maligaya',13),
(305,'Maniha',13),
(306,'Minsulao',13),
(307,'Mirangan',13),
(308,'Monching',13),
(309,'Paruk',13),
(310,'Poblacion',13),
(311,'Princesa Sumama',13),
(312,'Salinding',13),
(313,'San Isidro',13),
(314,'Sibuguey',13),
(315,'Siloh',13),
(316,'Villagracia',13),
(317,'Aurora',14),
(318,'Baganipay',14),
(319,'Bolingan',14),
(320,'Bualan',14),
(321,'Cawilan',14),
(322,'Florida',14),
(323,'Kasigpitan',14),
(324,'Laparay',14),
(325,'Mahayahay',14),
(326,'Moalboal',14),
(327,'Poblacion (Talusan)',14),
(328,'Sagay',14),
(329,'Samonte',14),
(330,'Tuburan',14),
(331,'Achasol',15),
(332,'Azusano',15),
(333,'Bangco',15),
(334,'Camanga',15),
(335,'Culasian',15),
(336,'Dalangin',15),
(337,'Dalangin Muslim',15),
(338,'Dalisay',15),
(339,'Gomotoc',15),
(340,'Imelda (Upper Camanga)',15),
(341,'Kipit',15),
(342,'Kitabog',15),
(343,'La Libertad',15),
(344,'Longilog',15),
(345,'Mabini',15),
(346,'Malagandis',15),
(347,'Mate',15),
(348,'Moalboal',15),
(349,'Namnama',15),
(350,'New Canaan',15),
(351,'Palomoc',15),
(352,'Poblacion (Titay)',15),
(353,'Poblacion Muslim',15),
(354,'Pulidan',15),
(355,'San Antonio',15),
(356,'San Isidro',15),
(357,'Santa Fe',15),
(358,'Supit',15),
(359,'Tugop',15),
(360,'Tugop Muslim',15),
(361,'Baluran',16),
(362,'Batungan',16),
(363,'Cayamcam',16),
(364,'Datu Tumanggong',16),
(365,'Gaycon',16),
(366,'Langon',16),
(367,'Libertad (Pob.)',16),
(368,'Linguisan',16),
(369,'Little Margos',16),
(370,'Loboc',16),
(371,'Looc-labuan',16),
(372,'Lower Tungawan',16),
(373,'Malungon',16),
(374,'Masao',16),
(375,'San Isidro',16),
(376,'San Pedro',16),
(377,'San Vicente',16),
(378,'Santo Niño',16),
(379,'Sisay',16),
(380,'Taglibas',16),
(381,'Tigbanuang',16),
(382,'Tigbucay',16),
(383,'Tigpalay',16),
(384,'Timbabauan',16),
(385,'Upper Tungawan',16);
/*!40000 ALTER TABLE `barangays` ENABLE KEYS */;
commit;

--
-- Table structure for table `cart`
--

DROP TABLE IF EXISTS `cart`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `cart` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `quantity` int(11) NOT NULL,
  `type` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `user_id` (`user_id`),
  KEY `product_id` (`product_id`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `cart`
--

/*!40000 ALTER TABLE `cart` DISABLE KEYS */;
set autocommit=0;
INSERT INTO `cart` VALUES
(2,73,8,1,1),
(7,76,11,1,1);
/*!40000 ALTER TABLE `cart` ENABLE KEYS */;
commit;

--
-- Table structure for table `category`
--

DROP TABLE IF EXISTS `category`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `category` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `description` varchar(1000) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=14 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `category`
--

/*!40000 ALTER TABLE `category` DISABLE KEYS */;
set autocommit=0;
INSERT INTO `category` VALUES
(1,'Fresh Meat and Poultry','Certified halal beef, chicken, lamb, and goat'),
(2,'Processed and Packaged Foods','Canned goods (e.g., sardines, corned beef, halal luncheon meat); Instant noodles and snacks; Packaged sauces and seasonings'),
(3,'Dairy Products','Milk, cheese, butter, and yogurt with halal certification; Non-alcoholic flavored milk drinks'),
(4,'Beverages','Halal-certified bottled water, juices, tea, and coffee; Energy drinks without alcohol or haram ingredients'),
(5,'Baked Goods','Bread, pastries, cakes, and cookies without lard, alcohol, or gelatin; Halal-certified baking ingredients (e.g., yeast, margarine)'),
(6,'Seafood','Naturally halal (fish, shrimp, crab, squid); Pre-packaged or frozen with halal labeling'),
(7,'Fruits and Vegetables','Naturally halal and widely available fresh produce'),
(8,'Condiments and Spices','Soy sauce, vinegar, ketchup, halal oyster sauce, etc.; Spice mixes and pastes without alcohol or pork-based ingredients'),
(9,'Frozen and Ready-to-Eat Meals','Halal frozen entrees (e.g., kebab, biryani, rendang); Microwaveable or instant halal meals'),
(10,'Sweets and Confectionery','Halal-certified candies, chocolates, and gums; No gelatin from non-halal sources, alcohol, or animal enzymes'),
(11,'Fast Food and Restaurant Dishes','Offered by halal-certified restaurants (e.g., Jollibee Halal outlets in Mindanao); Middle Eastern, Indian, Malaysian, and local halal Filipino cuisines'),
(12,'Health Supplements and Vitamins','Halal-certified capsules (vegetable-based or fish-based gelatin); Powders and tonics without alcohol or haram derivatives'),
(13,'Baby Food','Infant formulas and cereals with halal certification');
/*!40000 ALTER TABLE `category` ENABLE KEYS */;
commit;

--
-- Table structure for table `details`
--

DROP TABLE IF EXISTS `details`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `details` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `sales_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `quantity` int(11) NOT NULL,
  `latitude` text NOT NULL,
  `longitude` text NOT NULL,
  `status` tinyint(4) NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`),
  KEY `sales_id` (`sales_id`),
  KEY `product_id` (`product_id`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `details`
--

/*!40000 ALTER TABLE `details` DISABLE KEYS */;
set autocommit=0;
INSERT INTO `details` VALUES
(1,1,8,1,'14.90381221792471','120.93080520629884',10),
(2,2,3,1,'7.776719540365098','122.58822440926453',10),
(3,3,11,10,'7.7755643910535905','122.58805274788757',10),
(4,4,11,1,'7.780496770763702','122.57620811287781',0);
/*!40000 ALTER TABLE `details` ENABLE KEYS */;
commit;

--
-- Table structure for table `event_types`
--

DROP TABLE IF EXISTS `event_types`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `event_types` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `shop_id` int(11) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `event_types`
--

/*!40000 ALTER TABLE `event_types` DISABLE KEYS */;
set autocommit=0;
INSERT INTO `event_types` VALUES
(2,'Birthday Celebration',4),
(3,'Birthday Party ',57),
(4,'Birthday',69),
(5,'Reunion',69),
(6,'Aniversary',69),
(7,'Weeding',69);
/*!40000 ALTER TABLE `event_types` ENABLE KEYS */;
commit;

--
-- Table structure for table `feedback`
--

DROP TABLE IF EXISTS `feedback`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `feedback` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `fullname` text NOT NULL,
  `email` text NOT NULL,
  `message` text NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=13 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `feedback`
--

/*!40000 ALTER TABLE `feedback` DISABLE KEYS */;
set autocommit=0;
/*!40000 ALTER TABLE `feedback` ENABLE KEYS */;
commit;

--
-- Table structure for table `municipalities`
--

DROP TABLE IF EXISTS `municipalities`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `municipalities` (
  `municipality_id` int(11) NOT NULL AUTO_INCREMENT,
  `municipality_name` text NOT NULL,
  `province_id` int(11) NOT NULL,
  PRIMARY KEY (`municipality_id`)
) ENGINE=InnoDB AUTO_INCREMENT=17 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `municipalities`
--

/*!40000 ALTER TABLE `municipalities` DISABLE KEYS */;
set autocommit=0;
INSERT INTO `municipalities` VALUES
(5,'Ipil',1);
/*!40000 ALTER TABLE `municipalities` ENABLE KEYS */;
commit;

--
-- Table structure for table `notifications`
--

DROP TABLE IF EXISTS `notifications`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `notifications` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) NOT NULL,
  `new_user_id` int(11) NOT NULL DEFAULT 0,
  `owner_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL DEFAULT 0,
  `message` text DEFAULT NULL,
  `is_read` tinyint(1) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `notifications`
--

/*!40000 ALTER TABLE `notifications` DISABLE KEYS */;
set autocommit=0;
INSERT INTO `notifications` VALUES
(1,69,78,0,0,'A new user has registered',1,'2025-10-03 11:41:00'),
(2,70,78,0,0,'A new user has registered',1,'2025-10-03 11:41:00'),
(3,71,78,0,0,'A new user has registered',1,'2025-10-03 11:41:00'),
(4,72,78,0,0,'A new user has registered',1,'2025-10-03 11:41:00'),
(5,69,79,0,0,'A new user has registered',1,'2025-10-03 14:37:56'),
(6,70,79,0,0,'A new user has registered',1,'2025-10-03 14:37:56'),
(7,71,79,0,0,'A new user has registered',1,'2025-10-03 14:37:56'),
(8,72,79,0,0,'A new user has registered',1,'2025-10-03 14:37:56');
/*!40000 ALTER TABLE `notifications` ENABLE KEYS */;
commit;

--
-- Table structure for table `products`
--

DROP TABLE IF EXISTS `products`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `products` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `shop_id` int(11) NOT NULL,
  `categ_id` int(11) NOT NULL,
  `name` text NOT NULL,
  `description` longtext NOT NULL,
  `slug` text NOT NULL,
  `price` int(11) NOT NULL,
  `new_price` int(11) NOT NULL,
  `new_stock` int(11) NOT NULL,
  `sold` int(11) NOT NULL,
  `available_stock` int(11) NOT NULL,
  `new_exp_date` date NOT NULL,
  `photo` text NOT NULL,
  `status` tinyint(4) NOT NULL DEFAULT 0,
  `counter` int(11) NOT NULL,
  `delete_flag` int(11) NOT NULL DEFAULT 0,
  `inventory` int(11) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=28 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `products`
--

/*!40000 ALTER TABLE `products` DISABLE KEYS */;
set autocommit=0;
INSERT INTO `products` VALUES
(1,66,11,'fried chicken','<p>wwww</p>','',30,0,0,0,0,'0000-00-00','1757931044_68c7e6243de38.gif',1,0,0,1),
(2,69,1,'Lomi','<p>“Our Lomi is cooked with fresh noodles, halal-certified chicken or beef, vegetables, and clean spices.&nbsp;</p>','',100,100,45,0,45,'2025-10-06','1757994243_68c8dd03b6e40.jpg',1,0,1,1),
(3,69,1,'Chicken barbeque legs w/rice','<p>&nbsp;“Our Chicken barbeque is made with halal-certified chicken, fresh garlic, calamansi, lemongrass, and natural spices.</p>','',79,79,40,0,40,'2025-10-04','1757995706_68c8e2ba4358a.gif',1,0,1,1),
(4,69,1,'Chicken barbeque legs w/rice','<p>“Our Chicken Barbeque is made with halal-certified chicken, fresh garlic, calamansi, lemongrass, and natural spices.</p>','',79,0,0,0,0,'0000-00-00','1757995993_68c8e3d94faf0.gif',1,0,1,0),
(5,69,11,'Chicken barbeque legs w/rice','“Our Chicken barbeque is made with halal-certified chicken, fresh garlic, calamansi, lemongrass, and natural spices. ','',79,79,20,0,20,'2025-09-17','1757996625_68c8e6514344c.png',1,0,0,1),
(6,69,1,'Chicken barbeque Pecho w/rice','<p>“Our Chicken Barbeque is made with halal-certified chicken, fresh garlic, calamansi, lemongrass, and natural spices.&nbsp;</p>','',79,79,12,0,12,'2025-09-20','1757997518_68c8e9cea55b1.gif',1,0,1,1),
(7,69,11,'Lumpia','<p>“Our Lumpia is made with halal-certified chicken or beef, fresh vegetables, and natural seasonings. (60 by 3 pieces).</p>','',60,60,65,0,65,'2025-10-11','1757997940_68c8eb748dcc3.gif',1,0,1,1),
(8,69,11,'Halo Halo','<p>“Our Halo-Halo is made with fresh fruits, sweet beans, shaved ice, halal-certified milk, and natural toppings.&nbsp;</p>','',60,60,8,0,8,'2025-09-19','1757998491_68c8ed9b1b4f8.gif',1,0,0,1),
(9,69,11,'Chicken Burger with Veggies & Cheese','<p>“Our Burger is made with halal-certified beef or chicken, fresh vegetables, and halal cheese.&nbsp;</p>','',50,50,5,0,5,'2025-09-19','1757999344_68c8f0f01433e.jpg',1,0,0,1),
(10,70,11,'Tuna Kinilaw','<p>“Our Tuna Kinilaw is made with fresh tuna, vinegar, calamansi, onions, ginger, and chili.</p>','',130,130,20,0,20,'2025-09-19','1758001639_68c8f9e7970e8.jpg',1,0,0,1),
(11,70,11,'Tuna Sinigang/Tinola','<p>“Our Tuna Sinigang/Tinola is cooked with fresh tuna, vegetables, ginger, and natural spices.&nbsp;</p>','',105,105,15,0,15,'2025-09-19','1758001792_68c8fa80d1d62.jpg',1,0,0,1),
(12,70,11,'Tuna Lumpia','<p>“Our Tuna Lumpia is made with fresh tuna, vegetables, and halal seasonings.</p>','',50,50,40,0,40,'2025-09-19','1758002829_68c8fe8d61ccb.jpg',1,0,0,1),
(13,70,11,'Calamares','<p>“Our Calamares is made with fresh squid, flour, eggs, and halal seasonings.&nbsp;</p>','',120,120,10,0,10,'2025-09-17','1758002951_68c8ff073895e.jpg',1,0,0,1),
(14,70,11,'Tuna Sisig','<p>“Our Tuna Sisig is made with fresh tuna, onions, chili, and halal seasonings.</p>','',140,140,25,0,25,'2025-09-19','1758003077_68c8ff85dc279.jpg',1,0,0,1),
(15,70,11,'Tuna Belly','<p>“Our Tuna Belly is grilled using fresh tuna, calamansi, soy sauce, and halal spices.</p>','',120,120,10,0,10,'2025-09-19','1758004281_68c90439a2cf8.jpg',1,0,0,1),
(16,71,11,'Chicken Tuna/Pastil','<p>“Our Chicken/Tuna Pastil is made with halal-certified chicken or tuna, steamed rice, and halal spices. (60 by 3 pieces).</p>','',60,60,50,0,50,'2025-09-19','1758006661_68c90d85dde6f.gif',1,0,0,1),
(17,71,11,'Beef Pastil','<p>“Our Beef Pastil is made with halal-certified beef, steamed rice, and halal spices.&nbsp; (60 by 2 pieces).</p>','',60,60,20,0,20,'2025-09-19','1758007003_68c90edbe208f.gif',1,0,0,1),
(18,71,11,'Chicken Pastil with Egg and Soft Drink','<p>“Our Chicken Pastil with Egg and Soft drink is made with halal-certified chicken, fresh egg, steamed rice, and clean seasonings. </p>','',55,55,30,0,30,'2025-09-19','1758007220_68c90fb4107c9.gif',1,0,0,1),
(19,71,11,'Chicken Pastil with Siomai and Soft Drink ','<p>“Our Chicken Pastil with Siomai and Soft drink is made with halal-certified chicken, halal siomai, steamed rice, and clean seasonings.</p>','',55,55,20,0,20,'2025-09-19','1758007519_68c910df351aa.gif',1,0,0,1),
(20,71,11,'Chicken Pastil with Hotdog and Soft Drink','<p>“Our Chicken Pastil with Hotdog and Soft drink is made with halal-certified chicken, halal hotdog, steamed rice, and clean seasonings.</p>','',55,55,40,0,40,'2025-09-19','1758008936_68c916685e5fa.gif',1,0,0,1),
(21,72,11,'BEEF BIRYAN','<p>Savor the aroma of fresh herbs produced locally and spices straight from the Middle East, India, Pakistan, Bangladesh, and Malaysia</p>','',880,880,20,0,20,'2025-09-19','1758248749_68ccbf2d57dcd.jpg',1,0,0,1),
(22,72,11,'whole chicken biryani w/ rice','yummy whole chicken biryani with rice','',880,880,10,0,10,'2025-09-19','1758248962_68ccc002225f2.jpg',1,0,0,1),
(23,72,11,'NUGGETS','<p>enjoy the original and yummy nuggets of biryani</p>','',105,105,25,0,25,'2025-09-19','1758249681_68ccc2d171dd1.jpg',1,0,0,1),
(24,72,11,'NUGGETS AND FRIES','<p>A tasty serving of golden, crispy chicken nuggets paired with perfectly cooked French fries, served in a takeout box. A small cup of savory dipping sauce garnished with a fresh green leaf adds extra flavor, making this a delicious and satisfying snack or meal.</p>','',90,0,0,0,0,'0000-00-00','1758249970_68ccc3f2564ee.jpg',1,0,0,1),
(25,72,11,'BLUEBERRY CHEESECAKE','<p>A rich and creamy blueberry cheesecake with a buttery graham cracker crust, topped with a generous layer of glossy blueberry compote. The smooth cheesecake filling perfectly balances the sweet-tart flavor of the blueberries, making it an irresistible dessert for any occasion.</p>','',220,220,8,0,8,'2025-09-19','1758252874_68cccf4a0b012.jpg',1,0,0,1),
(26,72,11,'STRAWBERRY CHEESECAKE','<p>A smooth and creamy strawberry cheesecake layered on a golden graham cracker crust, topped with a luscious strawberry glaze and chunky strawberry pieces. The glossy topping adds a burst of sweetness that perfectly complements the rich, velvety cheesecake beneath.</p>','',220,220,17,0,17,'2025-09-20','1758252994_68cccfc2c6827.jpg',1,0,0,1),
(27,69,11,'Limpia','<p>Fresh and healthy lumpia</p>','',60,60,10,0,10,'2025-10-07','1759502650_68dfe13ac0d3f.jpeg',1,0,0,1);
/*!40000 ALTER TABLE `products` ENABLE KEYS */;
commit;

--
-- Table structure for table `provinces`
--

DROP TABLE IF EXISTS `provinces`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `provinces` (
  `province_id` int(11) NOT NULL AUTO_INCREMENT,
  `province_name` text NOT NULL,
  PRIMARY KEY (`province_id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `provinces`
--

/*!40000 ALTER TABLE `provinces` DISABLE KEYS */;
set autocommit=0;
INSERT INTO `provinces` VALUES
(1,'Zamboanga Sibugay');
/*!40000 ALTER TABLE `provinces` ENABLE KEYS */;
commit;

--
-- Table structure for table `sales`
--

DROP TABLE IF EXISTS `sales`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `sales` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) NOT NULL,
  `pay_id` text NOT NULL,
  `paymeth` int(11) NOT NULL COMMENT '0=GCASH\r\n1=COD\r\n',
  `receipt` mediumtext NOT NULL,
  `sales_date` date NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `user_id` (`user_id`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `sales`
--

/*!40000 ALTER TABLE `sales` DISABLE KEYS */;
set autocommit=0;
INSERT INTO `sales` VALUES
(1,73,'111',0,'images/51sXzk+IxoL._SY445_SX342_.jpg','2025-10-14'),
(2,76,'111',0,'images/fc5b17df-8345-421e-bbcd-0c47cafa5b2c.jfif','2025-10-15'),
(3,76,'ORD-20251015035028-4629',1,'','2025-10-15'),
(4,76,'111',0,'images/8798ecdd-521f-479a-bda7-0ae7348c46f9.jfif','2025-10-15');
/*!40000 ALTER TABLE `sales` ENABLE KEYS */;
commit;

--
-- Table structure for table `tbl_otp`
--

DROP TABLE IF EXISTS `tbl_otp`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `tbl_otp` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `userid` int(11) NOT NULL,
  `stat` int(11) NOT NULL,
  `otp` varchar(255) NOT NULL,
  `type` int(11) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `tbl_otp`
--

/*!40000 ALTER TABLE `tbl_otp` DISABLE KEYS */;
set autocommit=0;
INSERT INTO `tbl_otp` VALUES
(1,67,0,'254491',0),
(2,73,0,'546962',0),
(3,74,0,'209137',0),
(4,75,0,'751365',0),
(5,76,0,'351200',0),
(6,78,0,'088250',0),
(7,79,0,'892565',0);
/*!40000 ALTER TABLE `tbl_otp` ENABLE KEYS */;
commit;

--
-- Table structure for table `tbl_ratings`
--

DROP TABLE IF EXISTS `tbl_ratings`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `tbl_ratings` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) NOT NULL,
  `shop_id` int(11) NOT NULL,
  `prod_id` int(11) NOT NULL,
  `rating` int(11) NOT NULL,
  `review` text NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `tbl_ratings`
--

/*!40000 ALTER TABLE `tbl_ratings` DISABLE KEYS */;
set autocommit=0;
INSERT INTO `tbl_ratings` VALUES
(1,78,71,20,4,'goods and services','2025-10-03 23:38:11'),
(2,78,71,19,4,'goods and services','2025-10-03 23:38:11'),
(3,78,72,22,4,'goods and services','2025-10-03 23:38:11'),
(4,78,69,9,4,'Nice one ','2025-10-04 08:51:12'),
(5,73,69,8,5,'xcvbn','2025-10-14 19:41:49'),
(6,73,69,27,5,'sdfghj','2025-10-14 19:56:38'),
(7,73,69,8,5,'erty','2025-10-14 20:00:14');
/*!40000 ALTER TABLE `tbl_ratings` ENABLE KEYS */;
commit;

--
-- Table structure for table `tblbooking`
--

DROP TABLE IF EXISTS `tblbooking`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `tblbooking` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) NOT NULL,
  `shop_id` int(11) NOT NULL,
  `booking_date` date NOT NULL,
  `booking_type` varchar(255) NOT NULL,
  `booking_guest` int(11) NOT NULL,
  `email` varchar(255) NOT NULL,
  `mobilenum` varchar(255) NOT NULL,
  `type` int(11) NOT NULL,
  `status` int(11) NOT NULL,
  `rid` mediumtext NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=12 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `tblbooking`
--

/*!40000 ALTER TABLE `tblbooking` DISABLE KEYS */;
set autocommit=0;
INSERT INTO `tblbooking` VALUES
(1,78,1,'2025-10-13','Birthday Party',20,'gacayanrealyn09@gmail.com','09078955232',0,0,''),
(2,78,72,'2025-10-25','Reunion',100,'gacayanrealyn09@gmail.com','09078955232',0,0,''),
(3,78,71,'2025-11-04','Birthday ',30,'gacayanrealyn09@gmail.com','09078955232',0,0,''),
(4,78,69,'2025-10-20','Birthday ',40,'gacayanrealyn09@gmail.com','09078955232',0,0,''),
(5,76,69,'2025-10-06','Birthday',20,'anige1312@gmail.com','09576937927',0,0,''),
(6,76,69,'2025-10-07','Weeding',20,'anige1312@gmail.com','09576937927',0,0,''),
(9,73,69,'2025-10-24','bday',18,'benzyy.maczyy12@gmail.com','09619071712',1,1,'RSV-20251014-002176'),
(10,76,69,'2025-10-17','Birthday ',20,'anige1312@gmail.com','09576937927',1,1,'RSV-20251015-3F69BE'),
(11,76,69,'2025-10-16','Birthday ',20,'anige1312@gmail.com','09576937927',1,2,'RSV-20251015-0F8F97');
/*!40000 ALTER TABLE `tblbooking` ENABLE KEYS */;
commit;

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `users` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `email` text NOT NULL,
  `password` text NOT NULL,
  `type` int(11) NOT NULL,
  `firstname` text NOT NULL,
  `middlename` text NOT NULL,
  `lastname` text NOT NULL,
  `shopname` text NOT NULL,
  `shoplatitude` text NOT NULL,
  `shoplongitude` text NOT NULL,
  `address` text NOT NULL,
  `contact` text NOT NULL,
  `valid_id_type` int(11) NOT NULL,
  `valid_id` mediumtext DEFAULT NULL,
  `halal_cert` longtext NOT NULL,
  `id_with_selfie` mediumtext DEFAULT NULL,
  `profile` mediumtext DEFAULT NULL,
  `qr` mediumtext NOT NULL,
  `status` int(11) NOT NULL DEFAULT 0,
  `delete_flag` int(11) NOT NULL DEFAULT 0,
  `reset_code` text NOT NULL,
  `date_created` datetime NOT NULL DEFAULT current_timestamp(),
  `date_updated` datetime DEFAULT NULL ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `valid_id_type` (`valid_id_type`)
) ENGINE=InnoDB AUTO_INCREMENT=80 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `users`
--

/*!40000 ALTER TABLE `users` DISABLE KEYS */;
set autocommit=0;
INSERT INTO `users` VALUES
(1,'admin@admin.com','$2a$12$WEyX62.r4tnnefg4pB5iAeHDHoz3O8GX9d27j0wHsuKlBj65kKqfe',3,'Ilcyd','Phernan','Revantad','','','','Purok 5, Santa Clara, Naga, Zamboanga Sibugay','09539903167',4,'valid_id.jpg','','','sample.png','',1,0,'','2024-06-05 11:20:20','2025-03-28 11:16:40'),
(65,'rajakpardia03@gmail.com','$2y$10$ihsahbVPUQ1/meVhDiql6uLlTK7wFKTruo5H7I/X4AGaScfe8pvSe',2,'Gerald','','Aniñon','Marazzi','7.905669','122.524653','Purok malipayon, Ipil Heights, Ipil, Zamboanga Sibugay','09518348354',0,'IMG_20231122_225401.jpg','',NULL,'IMG_20231122_225401.jpg','',0,0,'SZFEmqubtJrQwsK','2025-09-15 10:02:53','2025-09-17 12:35:20'),
(66,'rajakpardia@gmail.com','$2y$10$jNwA328dy.uCBnIAROu7SOOTA1vbR1FrmjhaspemifnXBpJZFBuK2',2,'gerald','','aninon','marazzzi','7.767430','122.617859','454, Poblacion, Ipil, Zamboanga Sibugay','09518348354',0,'WIN_20250114_14_17_10_Pro.jpg','',NULL,'WIN_20250114_14_17_10_Pro.jpg','',2,0,'','2025-09-15 10:05:13','2025-09-16 03:10:15'),
(67,'gerald123@gmail.com','$2y$10$w2iEt10oh33x5gW9lfwsXOciRm3MzVJejFSsoRmbRYHgfDsD9jBxK',0,'saira','','mohammad','','','','wala, Magdaup, Ipil, Zamboanga Sibugay','09518348354',19,'WIN_20250217_14_58_16_Pro.jpg','','WIN_20250309_09_18_34_Pro.jpg','WIN_20250120_15_14_14_Pro.jpg','',1,0,'','2025-09-15 10:20:58','2025-09-15 10:22:15'),
(68,'saira123@gmail.com','$2y$10$5J4u8F7TixWet5r3gc9ae.cjYOdFMm3bQfJwZ1XWU.DJIYruPddTC',1,'gerald','','aninon','','','','miron, Tirso Babiera (Lower Ipil Heights), Ipil, Zamboanga Sibugay','09773063019',16,'WIN_20250309_09_18_34_Pro.jpg','',NULL,'WIN_20250217_14_58_16_Pro.jpg','',1,0,'','2025-09-15 11:05:07','2025-09-15 11:08:23'),
(69,'marazzi@gmail.com','$2y$10$nLll7DkxBORRt4YSEzvMIOVZB3UOZQdhi2dRzPUJMOGAsVEy0g5TC',2,'Meloding ','Mohammad','Rajak','Marazzi','7.780537','122.586737','Prk-3, Bangkerohan, Ipil, Zamboanga Sibugay','09816887049',0,'90f073b8-405d-458f-bd71-cd1f971c89a5.jfif','',NULL,'546197011_1002099741984708_1439105071798257489_n.jpg','ChatGPT Image Sep 18, 2025, 09_51_19 PM.png',1,0,'','2025-09-16 03:07:35','2025-10-14 20:06:47'),
(70,'tunagrills@gmail.com','$2y$10$aybl7hycJB2eqzud6QnukOZtUilBt9BwINRW0wKkz3EHxki6qB/wm',2,'Realyn','Puasa','Gacayan','Ipil Tuna Grills','7.781217','122.588110','Purok Makuguihon, Ipil Heights, Ipil, Zamboanga Sibugay','09078955232',0,'65626bf1-b90e-407a-9153-fb04ef82201f.jfif','',NULL,'548492008_1131717955145247_3481805051328019059_n.jpg','Screenshot_20251004-103005~2.png',1,0,'','2025-09-16 05:40:13','2025-10-04 03:19:55'),
(71,'pastilan@gmail.com','$2y$10$gl/VNlI0PdhbIXmnCCvhbeT5sa7LyPY4y7wK4ELBf1ztE5Eath7yC',2,'Pardia ','Mohammad','Rajak','PASTIL.an ','7.781727','122.587938','poblacion, Don Andres, Ipil, Zamboanga Sibugay','09816887049',0,'455eb83a-80ce-4c53-9593-dd85235843a7.jfif','',NULL,'pastil.jpg','Screenshot_20251004-103005~2.png',1,0,'','2025-09-16 06:52:02','2025-10-04 03:22:17'),
(72,'biryani@gmai.com','$2y$10$fQHLO6ndsorE7dM046ayKO08sSeNVEmnvindW/8cesofVha6DkyJq',2,'Gerad','Pantiano','Anino','Biryani','7.781387','122.588625','malipayon, Ipil Heights, Ipil, Zamboanga Sibugay','09096887049',0,'biryani.jpg','',NULL,'biryani.jpg','Screenshot_20251004-103005~2.png',1,0,'','2025-09-18 00:06:44','2025-10-04 03:26:09'),
(73,'benzyy.maczyy12@gmail.com','$2y$10$Mq9CR6Rpjxmy7Novku/LzehpTopyUNqlDLC95rp2By9qdhMPIjF6.',0,'Benru','Presno','Macatangay','','','','Malipayon, Taway, Ipil, Zamboanga Sibugay','09619071712',18,'OIP.jpg','','download.jpg','download (8).jpg','',2,0,'','2025-09-18 12:24:40','2025-09-19 01:07:02'),
(74,'alih@gmail.com','$2y$10$3mQHjhaiFtUknwLPLxUOouZcN0BJRwCD0gHltqihValjrss4TgeKW',0,'monaowara','','alih','','','','purok maioayon, Buluan, Ipil, Zamboanga Sibugay','09093483977',15,'1673414833771.png','','1673009320584.png','logo.jpg','',1,0,'','2025-09-19 01:05:39','2025-09-19 01:06:47'),
(75,'sherma@gmail.com','$2y$10$Gpghj6V24TgXfR0HpeDLv.WHTuCCqoSwQRsD5NcQRj8VBJp7gUXVW',0,'sherma','','gallener','','','','magool, Lower Taway, Ipil, Zamboanga Sibugay','09093484188',15,'STRAWBERRY.jpg','','1673414833771.png','wallpaperflare.com_wallpaper (3).jpg','',1,0,'','2025-09-19 04:49:21','2025-09-19 04:50:36'),
(76,'anige1312@gmail.com','$2y$10$Sz0JZnF3p6MTCc7rtf6mvuBtshtCVgBECeU9FAkWSdTXGsGcub84i',0,'Ageh','','Mohammad','','','','Magoolko, Ipil Heights, Ipil, Zamboanga Sibugay','09576937927',4,'Messenger_creation_46D80102-10F3-4D02-A1A6-9D70BAC769AB.jpeg','','1758870956885.jpg','Messenger_creation_46D80102-10F3-4D02-A1A6-9D70BAC769AB.jpeg','',2,0,'gkYI7yTRziWQLC4','2025-09-26 08:08:36','2025-10-15 04:47:00'),
(77,'rider@gmail.com','$2y$10$hoFM0mtHz2fHNKDiUc0xfOzbnMYu7rqIAsXzTERE4GIAzuh8kq4vC',1,'raida','','odie','','','','purok malipayon, Don Andres, Ipil, Zamboanga Sibugay','09098765432',4,'1737705157378.jpg','',NULL,'1737705157378.jpg','',1,0,'','2025-09-26 13:40:45','2025-09-26 13:41:47'),
(78,'gacayanrealyn09@gmail.com','$2y$10$Z0wDsBrFGkq0BnfYCwQ8XO6JUuZQ6G550oA5wUQ5YFM2hnoYqKvMq',0,'REALYN','PUASA','GACAYAN','','','','PUROK SAMPALOC, Magdaup, Ipil, Zamboanga Sibugay','09078955232',1,'1759484046848.jpg','','IMG_20250815_181423~2.jpg','FB_IMG_1750934994828.jpg','',1,0,'KUc2WxQjYadn8Ff','2025-10-03 11:41:00','2025-10-04 09:11:18'),
(79,'user@gmail.com','$2y$10$Th/mMpsOUbfsZ6FHvR1Do.LRDwl7fLQzg4iIJoIfQ6tNr9yemR/Ym',0,'Jhony','','Sins','','','','Wala nanjd, Bangkerohan, Ipil, Zamboanga Sibugay','08277582889',8,'Messenger_creation_80F34C55-F950-4D76-8E41-08B0775BD8EE.jpeg','','Messenger_creation_80F34C55-F950-4D76-8E41-08B0775BD8EE.jpeg','Messenger_creation_85019B81-4D53-4441-B295-10EF0756220A.jpeg','',1,0,'','2025-10-03 14:37:56','2025-10-03 14:38:28');
/*!40000 ALTER TABLE `users` ENABLE KEYS */;
commit;

--
-- Table structure for table `valid_id_type`
--

DROP TABLE IF EXISTS `valid_id_type`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `valid_id_type` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `type` int(11) NOT NULL DEFAULT 1,
  `name` text NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=37 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `valid_id_type`
--

/*!40000 ALTER TABLE `valid_id_type` DISABLE KEYS */;
set autocommit=0;
INSERT INTO `valid_id_type` VALUES
(1,1,'Philippine Passport from Department of Foreign Affairs'),
(2,1,'SSS ID or SSS UMID Card from Social Security System (SSS)'),
(3,1,'GSIS ID or GSIS UMID Card Government Service Insurance System (GSIS)'),
(4,1,'Driver\'s License from Land Transportation Office (LTO)'),
(5,1,'PRC ID from Professional Regulatory Commission (PRC)'),
(6,1,'OWWA ID Overseas Workers Welfare Administration (OWWA)'),
(7,1,'IDOLE Card from Department of Labor and Employment (IDOLE)'),
(8,1,'Voter\'s ID from Commission on Elections (COMELEC)'),
(9,1,'Voter\'s Certification from the Officer of Election with Dry Seal'),
(10,1,'Firearms License from Philippine National Police (PNP)'),
(11,1,'Senior Citizen ID from Local Government Unit (LGU)'),
(12,1,'Persons with Disabilities (PWD) ID from Local Government Unit (LGU)'),
(13,1,'NBI Clearance from National Bureau of Investigation (NBI)'),
(14,1,'Alien Certification of Registration or Immigrant Certificate of Registration'),
(15,1,'PhilHealth ID (digitized PVC)'),
(16,1,'Government Office and GOCC ID'),
(17,1,'Integrated Bar of the Philippines ID'),
(18,1,'School ID (for students) from the current School or University'),
(19,1,'Current Valid ePassport (For Renewal of ePassport)'),
(20,2,'TIN ID'),
(21,2,'Postal ID (issued 2015 onwards)'),
(22,2,'Barangay Certification'),
(23,2,'Government Service Insurance System (GSIS) e-Card'),
(24,2,'Seaman\'s Book'),
(25,2,'Certification from the National Council for the Welfare of Disabled Persons (NCWDP)'),
(26,2,'Department of Social Welfare and Development (DSWD) Certification'),
(27,2,'Company IDs issued by Private Entities or Institutions registered with or supervised or regulated either by the BSP, SEC or IC'),
(28,2,'Police Clearance'),
(29,2,'Barangay Clearance'),
(30,2,'Cedula or Community Tax Certificate'),
(31,2,'Government Service Record'),
(32,2,'Elementary or High School Form 137 for students'),
(33,2,'Transcript of Records from University or College'),
(34,2,'Land Title'),
(35,2,'PSA Marriage Contract'),
(36,2,'PSA Birth Certificate');
/*!40000 ALTER TABLE `valid_id_type` ENABLE KEYS */;
commit;

--
-- Dumping routines for database 'u970736002_musfoo'
--
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*M!100616 SET NOTE_VERBOSITY=@OLD_NOTE_VERBOSITY */;

-- Dump completed on 2025-10-16  8:15:36
