-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3306
-- Generation Time: Nov 21, 2025 at 05:49 AM
-- Server version: 9.1.0
-- PHP Version: 8.3.14

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `db_freshcatch_mart`
--

-- --------------------------------------------------------

--
-- Table structure for table `tbl_adminlogin`
--

DROP TABLE IF EXISTS `tbl_adminlogin`;
CREATE TABLE IF NOT EXISTS `tbl_adminlogin` (
  `login_id` int NOT NULL AUTO_INCREMENT,
  `username` varchar(25) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `password` varchar(25) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  PRIMARY KEY (`login_id`)
) ENGINE=MyISAM AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `tbl_adminlogin`
--

INSERT INTO `tbl_adminlogin` (`login_id`, `username`, `password`) VALUES
(1, 'admin', 'admin');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_cart`
--

DROP TABLE IF EXISTS `tbl_cart`;
CREATE TABLE IF NOT EXISTS `tbl_cart` (
  `cart_id` int NOT NULL AUTO_INCREMENT,
  `grand_total` int NOT NULL,
  `status` varchar(30) NOT NULL,
  `date` date NOT NULL,
  PRIMARY KEY (`cart_id`)
) ENGINE=MyISAM AUTO_INCREMENT=53 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `tbl_cart`
--

INSERT INTO `tbl_cart` (`cart_id`, `grand_total`, `status`, `date`) VALUES
(1, 2752, 'paid', '2025-09-09'),
(2, 2752, 'paid', '2025-09-09'),
(3, 4472, 'paid', '2025-09-09'),
(4, 4472, 'paid', '2025-09-09'),
(5, 5848, 'paid', '2025-09-09'),
(6, 5848, 'paid', '2025-09-09'),
(7, 7224, 'paid', '2025-09-09'),
(8, 5160, 'paid', '2025-09-12'),
(9, 15160, 'paid', '2025-09-15'),
(10, 13784, 'paid', '2025-09-15'),
(11, 13784, 'paid', '2025-09-15'),
(12, 28784, 'paid', '2025-09-15'),
(13, 38784, 'paid', '2025-09-15'),
(14, 1440, 'paid', '2025-10-07'),
(15, 160, 'paid', '2025-10-07'),
(16, 80, 'paid', '2025-10-12'),
(17, 80, 'paid', '2025-10-12'),
(18, 220, 'paid', '2025-10-15'),
(19, 720, 'paid', '2025-10-15'),
(20, 80, 'paid', '2025-10-15'),
(21, 0, 'paid', '2025-10-15'),
(22, 720, 'paid', '2025-10-15'),
(23, 80, 'paid', '2025-10-15'),
(24, 80, 'paid', '2025-10-15'),
(25, 200, 'paid', '2025-10-15'),
(26, 200, 'paid', '2025-10-15'),
(27, 200, 'paid', '2025-10-15'),
(28, 200, 'paid', '2025-10-15'),
(29, 220, 'paid', '2025-10-17'),
(30, 1000, 'paid', '2025-10-17'),
(31, 0, 'paid', '2025-10-17'),
(32, 1000, 'paid', '2025-10-17'),
(33, 400, 'paid', '2025-10-17'),
(34, 2000, 'paid', '2025-10-19'),
(35, 200, 'paid', '2025-11-18'),
(36, 360, 'paid', '2025-11-18'),
(37, 0, 'paid', '2025-11-18'),
(38, 1000, 'paid', '2025-11-18'),
(39, 800, 'paid', '2025-11-18'),
(40, 800, 'paid', '2025-11-18'),
(41, 800, 'paid', '2025-11-18'),
(42, 200, 'paid', '2025-11-18'),
(43, 630, 'paid', '2025-11-18'),
(44, 350, 'paid', '2025-11-18'),
(45, 400, 'paid', '2025-11-18'),
(46, 200, 'paid', '2025-11-18'),
(47, 400, 'paid', '2025-11-18'),
(48, 200, 'paid', '2025-11-18'),
(49, 2000, 'paid', '2025-11-18'),
(50, 1200, 'paid', '2025-11-18'),
(51, 1800, 'paid', '2025-11-18'),
(52, 250, 'paid', '2025-11-19');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_cartdetails`
--

DROP TABLE IF EXISTS `tbl_cartdetails`;
CREATE TABLE IF NOT EXISTS `tbl_cartdetails` (
  `cartdetails_id` int NOT NULL AUTO_INCREMENT,
  `cart_id` int DEFAULT NULL,
  `customer_id` int DEFAULT NULL,
  `product_id` int NOT NULL,
  `date` date NOT NULL,
  `quantity` int NOT NULL,
  `amount` int NOT NULL,
  PRIMARY KEY (`cartdetails_id`)
) ENGINE=MyISAM AUTO_INCREMENT=61 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `tbl_cartdetails`
--

INSERT INTO `tbl_cartdetails` (`cartdetails_id`, `cart_id`, `customer_id`, `product_id`, `date`, `quantity`, `amount`) VALUES
(12, 13, 2, 8, '2025-09-15', 2, 10000),
(2, 2, 1, 7, '2025-09-09', 3, 1032),
(3, 2, 1, 7, '2025-09-09', 3, 1032),
(4, 3, 1, 7, '2025-09-09', 5, 1720),
(11, 12, 1, 8, '2025-09-15', 3, 15000),
(9, 9, 1, 8, '2025-09-15', 2, 10000),
(30, 0, 3, 25, '2025-10-15', 1, 360),
(22, 0, 13, 11, '2025-10-15', 1, 720),
(45, 43, 14, 39, '2025-11-18', 2, 630),
(35, 33, 15, 26, '2025-10-17', 1, 400),
(36, 0, 15, 9, '2025-10-17', 1, 230),
(37, 34, 16, 10, '2025-10-19', 10, 2000),
(49, 46, 17, 15, '2025-11-18', 1, 200),
(48, 45, 12, 38, '2025-11-18', 1, 400),
(50, 47, 17, 26, '2025-11-18', 1, 400),
(51, 48, 17, 15, '2025-11-18', 1, 200),
(53, 49, 12, 18, '2025-11-18', 2, 2000),
(54, 50, 12, 37, '2025-11-18', 2, 1200),
(59, 51, 17, 37, '2025-11-18', 3, 1800),
(60, 52, 18, 41, '2025-11-19', 1, 250);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_category`
--

DROP TABLE IF EXISTS `tbl_category`;
CREATE TABLE IF NOT EXISTS `tbl_category` (
  `category_id` int NOT NULL AUTO_INCREMENT,
  `category_name` varchar(50) NOT NULL,
  `description` varchar(255) NOT NULL,
  `category_image` varchar(500) NOT NULL,
  PRIMARY KEY (`category_id`)
) ENGINE=MyISAM AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `tbl_category`
--

INSERT INTO `tbl_category` (`category_id`, `category_name`, `description`, `category_image`) VALUES
(1, 'Poultry', 'Fresh, tender poultry – farm-raised and full of flavor for your perfect meals.', 'chicken-cat.png'),
(2, 'Fishes & Sea Foods', 'Catch the best – fish, prawns, crabs & more!', 'fish-cat.png'),
(3, 'Red Meat', 'Juicy, tender cuts of premium red meat, delivered fresh for your perfect meal.', 'red meat-cat.png');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_customer`
--

DROP TABLE IF EXISTS `tbl_customer`;
CREATE TABLE IF NOT EXISTS `tbl_customer` (
  `customer_id` int NOT NULL AUTO_INCREMENT,
  `customer_name` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `email` varchar(30) NOT NULL,
  `contact_no` bigint NOT NULL,
  `location_id` int NOT NULL,
  `reg_date` date NOT NULL,
  `username` varchar(10) NOT NULL,
  `password` varchar(10) NOT NULL,
  PRIMARY KEY (`customer_id`)
) ENGINE=MyISAM AUTO_INCREMENT=22 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `tbl_customer`
--

INSERT INTO `tbl_customer` (`customer_id`, `customer_name`, `email`, `contact_no`, `location_id`, `reg_date`, `username`, `password`) VALUES
(1, 'tanjiro', 'tanjiro@gmail.com', 7418520960, 1, '2025-09-09', 'karthik', 'karthik'),
(2, 'josee', 'jos@gmail.com', 9087654322, 3, '2025-09-02', 'josee', 'jose123'),
(3, 'arjun', 'p28120074@gmail.com', 7012087830, 1, '2025-09-26', 'arjun', '741852963'),
(5, 'volker', 'karthikbinu0000@gmail.com', 8521597534, 6, '2025-09-26', 'vol', 'vol147'),
(6, 'Anitta', 'karthikbinu0000@gmail.com', 7777555567, 3, '2025-09-26', 'Anitta', 'Anitta123@'),
(7, 'Ashna', 'karthikbinu0000@gmail.com', 8888666644, 2, '2025-09-26', 'Ashna', 'Ashna23Rtf'),
(13, 'Shajahan Basheer', 'shajahan2rockzz@gmail.com', 7736715794, 3, '2025-10-13', 'thaju', '1234@thaju'),
(12, 'Yaseen Basheer', 'shajahan1rockzz@gmail.com', 8086568282, 1, '2025-10-13', 'yaseen', '1234@yasee'),
(14, 'hafees', 'balagovindapanicker533@gmail.c', 8590587703, 7, '2025-10-15', 'haf123', 'haf321'),
(17, 'Mathew', 'ahammedyy26@gmail.com', 9875614259, 7, '2025-11-18', 'mathew', 'mathew1234'),
(18, 'Diya Gokul', 'donabyju5@gmail.com', 7543218970, 6, '2025-11-19', 'diya123', 'diya321'),
(19, 'jithu Krishnan', 'donabyju5@gmail.com', 8362786340, 1, '2025-11-19', 'jithu123', 'jithu321'),
(20, 'Neethu Sabu', 'donabyju5@gmail.com', 8653421780, 8, '2025-11-19', 'neethu123', 'neethu321'),
(21, 'Vanitha vijayakumar', 'donabyju5@gmail.com', 7645231870, 8, '2025-11-19', 'vanitha123', 'vanitha321');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_dailystock`
--

DROP TABLE IF EXISTS `tbl_dailystock`;
CREATE TABLE IF NOT EXISTS `tbl_dailystock` (
  `dailystock_id` int NOT NULL AUTO_INCREMENT,
  `shopowner_id` int NOT NULL,
  `product_id` int NOT NULL,
  `stock_date` date NOT NULL,
  `stock` int NOT NULL,
  `amount` int NOT NULL,
  PRIMARY KEY (`dailystock_id`)
) ENGINE=MyISAM AUTO_INCREMENT=24 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `tbl_dailystock`
--

INSERT INTO `tbl_dailystock` (`dailystock_id`, `shopowner_id`, `product_id`, `stock_date`, `stock`, `amount`) VALUES
(1, 9, 5, '2025-08-26', 45, 244),
(2, 9, 11, '2025-10-07', 8, 1440),
(3, 29, 14, '2025-10-07', 8, 160),
(4, 29, 14, '2025-10-12', 9, 80),
(5, 9, 13, '2025-10-15', 9, 220),
(6, 9, 11, '2025-10-15', 7, 2160),
(7, 29, 14, '2025-10-15', 9, 240),
(8, 9, 10, '2025-10-15', 6, 800),
(9, 9, 13, '2025-10-17', 9, 220),
(10, 31, 18, '2025-10-17', 3, 2000),
(11, 9, 26, '2025-10-17', 8, 800),
(12, 9, 10, '2025-10-19', 7, 2000),
(13, 9, 10, '2025-11-18', 6, 200),
(14, 9, 25, '2025-11-18', 19, 360),
(15, 9, 37, '2025-11-18', 4, 600),
(16, 29, 30, '2025-11-18', 1, 1000),
(17, 41, 38, '2025-11-18', 4, 1550),
(18, 41, 38, '2025-11-18', 7, 1600),
(19, 41, 38, '2025-11-18', 4, 1600),
(20, 29, 15, '2025-11-18', 9, 400),
(21, 41, 39, '2025-11-18', 3, 630),
(22, 9, 24, '2025-11-18', 4, 350),
(23, 43, 41, '2025-11-19', 15, 250);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_deliveryadd`
--

DROP TABLE IF EXISTS `tbl_deliveryadd`;
CREATE TABLE IF NOT EXISTS `tbl_deliveryadd` (
  `delivery_id` int NOT NULL AUTO_INCREMENT,
  `cart_id` int NOT NULL,
  `Address` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `pincode` int NOT NULL,
  `landmark` varchar(50) NOT NULL,
  `contact_no` bigint NOT NULL,
  PRIMARY KEY (`delivery_id`)
) ENGINE=MyISAM AUTO_INCREMENT=39 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `tbl_deliveryadd`
--

INSERT INTO `tbl_deliveryadd` (`delivery_id`, `cart_id`, `Address`, `pincode`, `landmark`, `contact_no`) VALUES
(13, 29, 'Puthenpurackal(H) kudayathoor P.O Kolapra', 685590, 'Near VollyBall Court Kolapra', 8029751489),
(8, 24, 'thiruvathira(h) manakad p.o thodupuzha', 685090, 'near school', 9487539874),
(9, 25, 'kadanattukunnel(h) kudayathoor p.o kolapra', 685590, 'near kolapra bridge', 8029751489),
(14, 31, 'xyz (h) thodupuzha', 685892, 'opposite josco thodupuzha', 7894587452),
(17, 34, 'Vettiplackal (H) kudayathoor P.O Kolapra', 685590, 'near police station kanjar', 9874859612),
(18, 35, 'Cheerankuzhiyil (H) manakad p.o thodupuzha', 685698, 'opposite Krishna store', 9496825956),
(19, 37, 'ascfvdbgh', 255656, 'svbgrfju5', 98767263253),
(21, 40, 'kallamackal(H) arackulam', 255656, 'near st.joseph clg', 98767263253),
(22, 0, 'kallamackal(H) arackulam', 255656, 'near st.joseph clg', 98767263253),
(23, 42, 'kallamackal(H) arackulam', 255656, 'near st.joseph clg', 98767263253),
(24, 43, 'kallamackal(H) arackulam', 255656, 'near st.joseph clg', 98767263253),
(25, 43, 'kallamackal(H) arackulam', 255656, 'near st.joseph clg', 98767263253),
(26, 43, 'kallamackal(H) arackulam', 255656, 'jbjkh', 98767263253),
(27, 44, 'kallamackal(H) arackulam', 255656, 'near st.joseph clg', 98767263253),
(28, 45, 'vettiplackal(H)', 685590, 'near police station', 9541085789),
(29, 46, 'thodupuzha', 685590, 'near school', 9541085789),
(30, 48, 'vanniyapurayil(h)', 685498, 'near kseb office', 9968547512),
(31, 49, 'kallamackal(H) arackulam', 255656, 'near st.joseph clg', 98767263253),
(32, 50, 'kallamackal(H) arackulam', 255656, 'near st.joseph clg', 98767263253),
(33, 51, 'kallamackal(H) arackulam', 255656, 'near st.joseph clg', 98767263253),
(34, 53, 'vanniyapurayil(h)', 685498, 'near kseb', 9968547512),
(35, 54, 'vanniyapurayil(h)', 685498, 'near kseb', 9968547512),
(36, 59, 'kallamackal(H) arackulam', 255656, 'near st.joseph clg', 98767263253),
(37, 60, 'malayil house\r\nkottarakara po\r\nkollam', 686648, 'near st josephs college kottarakara', 7537543210),
(38, 60, 'malayil house\r\nkottarakara po\r\nkollam', 686648, 'near st josephs college kottarakara', 7537543210);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_district`
--

DROP TABLE IF EXISTS `tbl_district`;
CREATE TABLE IF NOT EXISTS `tbl_district` (
  `district_id` int NOT NULL AUTO_INCREMENT,
  `district_name` varchar(30) NOT NULL,
  PRIMARY KEY (`district_id`)
) ENGINE=MyISAM AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `tbl_district`
--

INSERT INTO `tbl_district` (`district_id`, `district_name`) VALUES
(1, 'Idukki'),
(2, 'Kottayam'),
(3, 'Ernakulam'),
(4, 'Kollam'),
(5, 'kannur');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_location`
--

DROP TABLE IF EXISTS `tbl_location`;
CREATE TABLE IF NOT EXISTS `tbl_location` (
  `district_id` int NOT NULL,
  `location_id` int NOT NULL AUTO_INCREMENT,
  `location_name` varchar(30) NOT NULL,
  PRIMARY KEY (`location_id`)
) ENGINE=MyISAM AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `tbl_location`
--

INSERT INTO `tbl_location` (`district_id`, `location_id`, `location_name`) VALUES
(1, 1, 'Thodupuzha'),
(3, 2, 'Edappally'),
(2, 3, 'Pala'),
(4, 6, 'Kottarakara'),
(1, 7, 'Muttom'),
(5, 8, 'Iritti');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_payment`
--

DROP TABLE IF EXISTS `tbl_payment`;
CREATE TABLE IF NOT EXISTS `tbl_payment` (
  `payment_id` int NOT NULL AUTO_INCREMENT,
  `totalamount` int NOT NULL,
  `cart_id` int NOT NULL,
  `customer_id` int NOT NULL,
  `status` varchar(50) NOT NULL,
  `date` date NOT NULL,
  PRIMARY KEY (`payment_id`)
) ENGINE=MyISAM AUTO_INCREMENT=52 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `tbl_payment`
--

INSERT INTO `tbl_payment` (`payment_id`, `totalamount`, `cart_id`, `customer_id`, `status`, `date`) VALUES
(16, 80, 17, 0, 'paid', '2025-10-12'),
(11, 28784, 12, 1, 'paid', '2025-09-15'),
(15, 80, 16, 0, 'paid', '2025-10-12'),
(14, 160, 15, 0, 'paid', '2025-10-07'),
(8, 15160, 9, 1, 'paid', '2025-09-15'),
(12, 38784, 13, 2, 'paid', '2025-09-04'),
(17, 220, 18, 0, 'paid', '2025-10-15'),
(18, 720, 19, 0, 'paid', '2025-10-15'),
(19, 80, 20, 0, 'paid', '2025-10-15'),
(20, 0, 21, 0, 'paid', '2025-10-15'),
(21, 720, 22, 0, 'paid', '2025-10-15'),
(22, 80, 23, 0, 'paid', '2025-10-15'),
(23, 80, 24, 0, 'paid', '2025-10-15'),
(24, 200, 25, 0, 'paid', '2025-10-15'),
(25, 200, 26, 3, 'paid', '2025-10-15'),
(26, 200, 27, 3, 'paid', '2025-10-15'),
(44, 400, 45, 12, 'paid', '2025-11-18'),
(28, 220, 29, 16, 'paid', '2025-10-17'),
(33, 2000, 34, 16, 'paid', '2025-10-19'),
(45, 200, 46, 17, 'paid', '2025-11-18'),
(42, 630, 43, 14, 'paid', '2025-11-18'),
(46, 400, 47, 17, 'paid', '2025-11-18'),
(47, 200, 48, 17, 'paid', '2025-11-18'),
(48, 2000, 49, 12, 'paid', '2025-11-18'),
(49, 1200, 50, 12, 'paid', '2025-11-18'),
(50, 1800, 51, 17, 'paid', '2025-11-18'),
(51, 250, 52, 18, 'paid', '2025-11-19');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_plan`
--

DROP TABLE IF EXISTS `tbl_plan`;
CREATE TABLE IF NOT EXISTS `tbl_plan` (
  `plan_id` int NOT NULL AUTO_INCREMENT,
  `plan_name` varchar(30) NOT NULL,
  `amount` int NOT NULL,
  `days` int NOT NULL,
  PRIMARY KEY (`plan_id`)
) ENGINE=MyISAM AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `tbl_plan`
--

INSERT INTO `tbl_plan` (`plan_id`, `plan_name`, `amount`, `days`) VALUES
(1, 'Base Plan', 499, 60),
(2, 'Advanced Plan', 1299, 180),
(3, 'Premium Plan', 2399, 360);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_planpayment`
--

DROP TABLE IF EXISTS `tbl_planpayment`;
CREATE TABLE IF NOT EXISTS `tbl_planpayment` (
  `planpayment_id` int NOT NULL AUTO_INCREMENT,
  `date` date NOT NULL,
  `shopowner_id` int NOT NULL,
  `amount` int NOT NULL,
  `plan_id` int NOT NULL,
  `status` varchar(30) NOT NULL,
  PRIMARY KEY (`planpayment_id`)
) ENGINE=MyISAM AUTO_INCREMENT=24 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `tbl_planpayment`
--

INSERT INTO `tbl_planpayment` (`planpayment_id`, `date`, `shopowner_id`, `amount`, `plan_id`, `status`) VALUES
(1, '2025-08-01', 6, 1000, 1, 'paid'),
(2, '2025-08-01', 6, 1000, 0, 'paid'),
(3, '2025-08-01', 7, 1000, 0, 'paid'),
(4, '2025-08-01', 7, 1000, 0, 'paid'),
(5, '2025-08-01', 8, 1000, 1, 'paid'),
(6, '2025-08-01', 0, 3500, 2, 'paid'),
(7, '2025-08-01', 9, 3500, 2, 'paid'),
(8, '2025-08-05', 11, 3500, 2, 'paid'),
(9, '2025-08-08', 12, 3500, 2, 'paid'),
(10, '2025-08-22', 13, 3500, 2, 'paid'),
(11, '2025-08-24', 0, 0, 2, 'paid'),
(12, '2025-08-24', 21, 0, 3, 'paid'),
(13, '2025-08-24', 22, 5000, 3, 'paid'),
(14, '2025-08-24', 23, 5000, 3, 'paid'),
(15, '2025-08-24', 24, 1000, 1, 'paid'),
(16, '2025-09-26', 26, 3500, 2, 'paid'),
(17, '2025-09-26', 27, 5000, 3, 'paid'),
(18, '2025-09-26', 28, 1000, 1, 'paid'),
(19, '2025-10-07', 29, 3500, 2, 'paid'),
(20, '2025-10-12', 31, 1000, 1, 'paid'),
(21, '2025-10-15', 41, 499, 1, 'paid'),
(22, '2025-11-18', 42, 2399, 3, 'paid'),
(23, '2025-11-19', 43, 2399, 3, 'paid');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_product`
--

DROP TABLE IF EXISTS `tbl_product`;
CREATE TABLE IF NOT EXISTS `tbl_product` (
  `product_id` int NOT NULL AUTO_INCREMENT,
  `shopowner_id` int NOT NULL,
  `subcategory_id` int NOT NULL,
  `product_name` varchar(50) NOT NULL,
  `product_image` varchar(300) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `stock` int NOT NULL,
  `stock_date` date NOT NULL,
  `amount` int NOT NULL,
  PRIMARY KEY (`product_id`)
) ENGINE=MyISAM AUTO_INCREMENT=43 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `tbl_product`
--

INSERT INTO `tbl_product` (`product_id`, `shopowner_id`, `subcategory_id`, `product_name`, `product_image`, `stock`, `stock_date`, `amount`) VALUES
(11, 9, 3, 'Premium Boneless Chicken Breast Fillet', 'prod_68cd297a66b911.34642584.jpg', 9, '0000-00-00', 635),
(10, 9, 3, 'Premium Tender Chicken - Skinless Curry Cut', 'prod_68cd29209f49f4.51957736.jpg', 7, '0000-00-00', 200),
(9, 9, 3, 'Premium Chicken Drumsticks (Pack of 5, Skinless)', 'prod_68cd1edd430365.54191238.jpeg', 10, '0000-00-00', 230),
(12, 9, 3, 'Premium Chicken Boneless cubes', 'prod_68cd29cf319019.35570278.jpg', 10, '0000-00-00', 680),
(13, 9, 3, 'Premium Chicken Thigh / Whole Leg - Pack of 2 Pcs', 'prod_68cd2a15911a58.01127496.jpg', 10, '0000-00-00', 220),
(14, 29, 1, 'Kerala Sardine/Naadan Mathi', 'prod_68e4e444cbc2f5.72046828.jpg', 10, '0000-00-00', 80),
(15, 29, 5, 'Duck Curry Cut', 'prod_68efaa3171e880.77025548.jpg', 10, '0000-00-00', 200),
(16, 29, 0, 'Yellowfin tuna/Kera Big', 'prod_68efaa8bd557a6.53106784.jpg', 5, '0000-00-00', 160),
(17, 29, 0, 'Neymeen', 'prod_68efaafece88b9.26391321.jpg', 7, '0000-00-00', 300),
(18, 31, 9, 'Premium Tender Goat - Boneless Curry Cut', 'prod_68efb5aa3d7138.42694541.jpg', 7, '0000-00-00', 1000),
(19, 31, 0, 'Premium Goat - Ribs Cut', 'prod_68efb5f8b51f48.33966326.jpeg', 2, '0000-00-00', 1200),
(20, 31, 4, 'Buffalo Boneless curry cut', 'prod_68efb6599cc5c5.28013818.jpg', 10, '0000-00-00', 400),
(21, 31, 0, 'Premium Goat Raan / Leg Portion', 'prod_68efb6e5052881.36903514.jpg', 10, '0000-00-00', 1300),
(22, 31, 10, 'Pork Curry Cut', 'prod_68efb7cf2738d5.42088670.jpg', 10, '0000-00-00', 380),
(23, 9, 6, 'Quail /kaada', 'prod_68efb919543125.14368898.jpg', 21, '0000-00-00', 250),
(24, 9, 1, 'Sail Fish / Ola Meen', 'prod_68efb9640b1572.84473358.jpg', 5, '0000-00-00', 350),
(25, 9, 7, 'Indian Prawns', 'prod_68efba0c99f612.97132420.jpg', 20, '0000-00-00', 360),
(26, 9, 8, 'Sea Crab', 'prod_68efba38e037e4.71658566.jpg', 9, '0000-00-00', 400),
(27, 9, 1, 'Mackerel / Ayala', 'prod_68efba7c04f277.72015530.jpg', 7, '0000-00-00', 120),
(28, 29, 1, 'False Pomfret / Bheeman Avoli', 'prod_68efbaf04cddd4.22085218.jpg', 15, '0000-00-00', 350),
(29, 29, 0, 'Indian Anchovy / Kozhuva BIG', 'prod_68efbb5b007078.66624369.jpg', 25, '0000-00-00', 310),
(30, 29, 8, 'Mud Crab (Large)', 'prod_68efbb9ea30672.72515213.jpg', 3, '0000-00-00', 500),
(31, 29, 7, 'Prawns / Chemmeen BIG', 'prod_68efbc053d7947.37945295.jpg', 10, '0000-00-00', 600),
(32, 9, 1, 'Emperor Fish / Eari', 'prod_68efbcb2733252.04943438.jpg', 5, '0000-00-00', 500),
(33, 9, 0, 'Trevally fish / Vatta', 'prod_68efbd018c3317.21807959.jpg', 10, '0000-00-00', 260),
(34, 9, 0, 'Delicious Stingray / Thirandi', 'prod_68efbd4102c5b7.14004298.jpg', 50, '0000-00-00', 250),
(35, 9, 0, 'Pearl Spot / Karimeen', 'prod_68efbd848f59e1.26253876.jpg', 15, '0000-00-00', 360),
(36, 9, 0, 'Ribbon Fish / Vaala', 'prod_68efbde7818714.02072846.jpg', 5, '0000-00-00', 340),
(37, 9, 4, 'beef ribs', 'prod_68eff1fa9c8538.06662755.jpg', 7, '0000-00-00', 600),
(38, 41, 4, 'Beef Curry Cut', 'prod_691c99fa08f717.99022922.jpg', 21, '0000-00-00', 400),
(39, 41, 1, 'Kalanji Kayal [nadan]', 'prod_691cb794d4c0e3.07673381.jpg', 4, '2025-11-18', 315),
(40, 42, 1, 'Tilapia [FR]', 'prod_691ce83126e420.92890070.jpg', 5, '2025-11-18', 160),
(41, 43, 6, 'Quali 1 kg', 'prod_691d2a48542eb5.23929211.webp', 24, '2025-11-19', 250),
(42, 43, 3, 'Chicken Curry Cut (1 kg)', 'prod_691d62f617a653.30047778.jpg', 10, '2025-11-19', 200);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_shopowner`
--

DROP TABLE IF EXISTS `tbl_shopowner`;
CREATE TABLE IF NOT EXISTS `tbl_shopowner` (
  `shopowner_id` int NOT NULL AUTO_INCREMENT,
  `shopowner_name` varchar(30) NOT NULL,
  `shop_image` varchar(200) NOT NULL,
  `location_id` int NOT NULL,
  `plan_id` int DEFAULT NULL,
  `licence_no` varchar(70) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `contact_no` bigint NOT NULL,
  `email` varchar(50) NOT NULL,
  `registration_date` date NOT NULL,
  `username` varchar(10) NOT NULL,
  `password` varchar(8) NOT NULL,
  `status` varchar(10) NOT NULL,
  `renewdate` date DEFAULT NULL,
  PRIMARY KEY (`shopowner_id`)
) ENGINE=MyISAM AUTO_INCREMENT=44 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `tbl_shopowner`
--

INSERT INTO `tbl_shopowner` (`shopowner_id`, `shopowner_name`, `shop_image`, `location_id`, `plan_id`, `licence_no`, `contact_no`, `email`, `registration_date`, `username`, `password`, `status`, `renewdate`) VALUES
(9, 'ajith', 'fishshopimg.jpg', 1, 2, 'Lic1597', 9078561234, 'karthikbinu@gmail.com', '2025-08-01', 'klo', 'klo', 'paid', '2026-07-03'),
(41, 'Shajahan Basheer', '1 - Copy - Copy.JPG', 1, 1, 'KLC15479', 7736715794, 'shajahan2rockzz@gmail.com', '2025-10-15', 'yaz', 'yaz1234', 'paid', '2025-12-14'),
(29, 'deion', 'fish shop3.webp', 3, 2, '7845DSdfb', 7418527894, 'deion@gmail.com', '2025-10-07', 'deion', 'deion159', 'paid', '2026-09-08'),
(31, 'manu', 'fish shop img.webp', 1, 1, 'jnjc789651', 7418527894, 'instagramhacked62@gmail.com', '2025-10-12', 'manu', 'manu1478', 'paid', '2026-01-10'),
(42, 'krishna', 'small-local-fish-shop-front-260nw-1565343619.webp', 7, 3, 'KL324565', 9659874525, 'p28120074@gmail.com', '2025-11-18', 'krishna', 'krish123', 'paid', '2026-11-13'),
(43, 'Royal shop', 'fish shop img.webp', 6, 3, '65585hfg', 8463218970, 'royal@gmail.com', '2025-11-19', 'royal123', 'Royal322', 'paid', '2026-11-14');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_subcategory`
--

DROP TABLE IF EXISTS `tbl_subcategory`;
CREATE TABLE IF NOT EXISTS `tbl_subcategory` (
  `subcategory_id` int NOT NULL AUTO_INCREMENT,
  `category_id` int NOT NULL,
  `subcategory_name` varchar(50) NOT NULL,
  `description` varchar(255) NOT NULL,
  `subcategory_image` varchar(500) NOT NULL,
  PRIMARY KEY (`subcategory_id`)
) ENGINE=MyISAM AUTO_INCREMENT=12 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `tbl_subcategory`
--

INSERT INTO `tbl_subcategory` (`subcategory_id`, `category_id`, `subcategory_name`, `description`, `subcategory_image`) VALUES
(1, 2, 'Fishes', 'Fresh and flavorful fish — straight from the waters to your plate.', 'false_white_sardine_5b3a58765d_1.jpg'),
(7, 2, 'Prawns', 'Fresh, juicy, and full of flavor — perfect for curries, grills, and seafood lovers alike.', 'prawns.jpg'),
(3, 1, 'Chicken ', 'Fresh, tender chicken — perfect for everyday meals and special recipes.', 'download.webp'),
(4, 3, 'Beef', 'Premium quality beef, rich in flavor and freshness.', 'beef.jpg'),
(5, 1, 'Duck', ' Tender, flavorful duck meat — fresh, rich in taste, and perfect for your favorite dishes.', 'duck.webp'),
(6, 1, 'Quail', ' Delicately flavored and tender meat, perfect for gourmet meals and rich protein dishes.', 'download (1).webp'),
(8, 2, 'Crab', 'Succulent and rich in taste — a true seafood delicacy for unforgettable meals.', 'crab.jpg'),
(9, 3, 'Mutton', 'Tender, flavorful, and hearty — perfect for rich and satisfying dishes.', 'muttonn.png'),
(10, 3, 'Pork', 'Premium quality pork – fresh, tender, and expertly cut for rich flavor in every bite.\r\n', 'pork.webp');
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
