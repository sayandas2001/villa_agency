-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3306
-- Generation Time: Jun 26, 2026 at 03:02 PM
-- Server version: 8.4.7
-- PHP Version: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `villa_agency`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

DROP TABLE IF EXISTS `admin`;
CREATE TABLE IF NOT EXISTS `admin` (
  `id` int NOT NULL AUTO_INCREMENT,
  `emailid` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`id`, `emailid`, `password`, `created_at`) VALUES
(1, 'sayan@gmail.com', '202cb962ac59075b964b07152d234b70', '2026-06-26 07:02:35');

-- --------------------------------------------------------

--
-- Table structure for table `banner`
--

DROP TABLE IF EXISTS `banner`;
CREATE TABLE IF NOT EXISTS `banner` (
  `id` int NOT NULL AUTO_INCREMENT,
  `banner_title` varchar(255) NOT NULL,
  `banner_image` varchar(255) DEFAULT NULL,
  `banner_address` varchar(255) DEFAULT NULL,
  `created_at` datetime NOT NULL,
  `updated_at` datetime NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `banner`
--

INSERT INTO `banner` (`id`, `banner_title`, `banner_image`, `banner_address`, `created_at`, `updated_at`) VALUES
(1, 'Welcome Banner', 'banner-0111.jpg', 'Kolkata, West Bengal', '2026-06-26 12:42:37', '2026-06-26 07:34:51'),
(2, 'Summer Offer', 'banner-0221.jpg', 'Howrah, West Bengal', '2026-06-26 12:42:37', '2026-06-26 07:35:10');

-- --------------------------------------------------------

--
-- Table structure for table `contact`
--

DROP TABLE IF EXISTS `contact`;
CREATE TABLE IF NOT EXISTS `contact` (
  `id` int NOT NULL AUTO_INCREMENT,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `image` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `content` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `phone_no` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email_id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `contact`
--

INSERT INTO `contact` (`id`, `title`, `image`, `content`, `phone_no`, `email_id`, `created_at`, `updated_at`) VALUES
(1, 'Get In Touch', '1782459642_1763126269_email-icon1.png', 'Feel free to contact us for any property inquiries, site visits, or investment opportunities. Our team is available to assist you.', '+91 9876543782', 'info@realestate.com', '2026-06-26 13:00:56', '2026-06-26 14:36:38');

-- --------------------------------------------------------

--
-- Table structure for table `contact_form`
--

DROP TABLE IF EXISTS `contact_form`;
CREATE TABLE IF NOT EXISTS `contact_form` (
  `id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `subject` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `message` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `contact_form`
--

INSERT INTO `contact_form` (`id`, `name`, `email`, `subject`, `message`, `created_at`) VALUES
(1, 'Sayan Das', 'sayanmsd2001@gmail.com', 'seease', 'fseeeee', '2026-06-26 20:23:46'),
(2, 'tatai', 'sayanmsd2001@gmail.com', 'Room Booking', 'test mail', '2026-06-26 20:25:20');

-- --------------------------------------------------------

--
-- Table structure for table `feature_content`
--

DROP TABLE IF EXISTS `feature_content`;
CREATE TABLE IF NOT EXISTS `feature_content` (
  `id` int NOT NULL AUTO_INCREMENT,
  `feature_content` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `feature_image` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `updated_at` datetime NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `feature_content`
--

INSERT INTO `feature_content` (`id`, `feature_content`, `feature_image`, `updated_at`) VALUES
(3, 'The point of using Lorem Ipsum is that it has a more-or-less normal distribution of letters,', 'featured1.jpg', '2026-06-26 07:43:27');

-- --------------------------------------------------------

--
-- Table structure for table `feature_list`
--

DROP TABLE IF EXISTS `feature_list`;
CREATE TABLE IF NOT EXISTS `feature_list` (
  `id` int NOT NULL AUTO_INCREMENT,
  `feature_title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `feature_description` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `feature_list`
--

INSERT INTO `feature_list` (`id`, `feature_title`, `feature_description`, `created_at`, `updated_at`) VALUES
(1, 'Feature 1', 'It is a long established fact that a reader will be distracted by the readable content of a page when looking at its layout. The point of using Lorem Ipsum is that it has a more-or-less normal distribution of letters, as opposed to using \'Content here, co', '2026-06-26 12:49:30', '2026-06-26 07:37:16'),
(2, 'Feature 2', 'content of a page when looking at its layout. The point of using Lorem Ipsum is that it has a more-or-less normal distribution of letters, as opposed to using \'Content here, content here\', making it look', '2026-06-26 07:37:37', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `manager`
--

DROP TABLE IF EXISTS `manager`;
CREATE TABLE IF NOT EXISTS `manager` (
  `id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(55) COLLATE utf8mb4_unicode_ci NOT NULL,
  `phone` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `dob` date NOT NULL,
  `password` varchar(25) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`)
) ENGINE=MyISAM AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `manager`
--

INSERT INTO `manager` (`id`, `name`, `email`, `phone`, `dob`, `password`, `created_at`, `updated_at`) VALUES
(1, 'Sayan Das', 'abc@gmail.com', '9876543210', '2000-05-15', '123', '2026-06-26 13:04:05', '2026-06-26 14:18:27');

-- --------------------------------------------------------

--
-- Table structure for table `properties`
--

DROP TABLE IF EXISTS `properties`;
CREATE TABLE IF NOT EXISTS `properties` (
  `id` int NOT NULL AUTO_INCREMENT,
  `property_type` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `property_title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `property_description` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `property_image` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `flat_space` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `total_rooms` int NOT NULL,
  `floor_no` int NOT NULL,
  `parking_available` enum('Yes','No') COLLATE utf8mb4_unicode_ci NOT NULL,
  `payment_type` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `properties`
--

INSERT INTO `properties` (`id`, `property_type`, `property_title`, `property_description`, `property_image`, `flat_space`, `total_rooms`, `floor_no`, `parking_available`, `payment_type`, `created_at`, `updated_at`) VALUES
(1, 'Apartment', 'Luxury 3BHK Apartment', 'Fully furnished apartment with modern amenities.', 'property-021.jpg', '1500 Sq Ft', 3, 5, 'Yes', 'Rent', '2026-06-26 12:51:45', '2026-06-26 07:38:02'),
(3, 'Villa', 'Modern Duplex Villa', 'Independent duplex villa with private garden and parking.', 'villa1.jpg', '3200 Sq Ft', 5, 2, 'Yes', 'Sale', '2026-06-26 12:58:30', '0000-00-00 00:00:00'),
(4, 'Office', 'Commercial Office Space', 'Fully furnished office space in a prime business location.', 'property-0321.jpg', '2200 Sq Ft', 6, 10, 'Yes', 'Rent', '2026-06-26 12:58:30', '2026-06-26 07:38:32'),
(5, 'Flat', 'Affordable 2BHK Flat', 'Budget-friendly 2BHK flat suitable for small families.', 'property-011.jpg', '950 Sq Ft', 2, 4, 'No', 'Sale', '2026-06-26 12:58:30', '2026-06-26 07:38:47'),
(6, 'Penthouse', 'Luxury Penthouse', 'A luxurious penthouse with rooftop terrace and city views.', 'deal-011.jpg', '2800 Sq Ft', 4, 15, 'Yes', 'Sale', '2026-06-26 12:58:30', '2026-06-26 07:38:56');

-- --------------------------------------------------------

--
-- Table structure for table `property_space`
--

DROP TABLE IF EXISTS `property_space`;
CREATE TABLE IF NOT EXISTS `property_space` (
  `id` int NOT NULL AUTO_INCREMENT,
  `property_id` int NOT NULL,
  `property_title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `property_price` decimal(12,2) NOT NULL,
  `property_image` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `banner_image` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `property_address` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `total_bathrooms` int NOT NULL,
  `total_area` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `total_bedrooms` int NOT NULL,
  `total_floor` int NOT NULL,
  `total_parkings` int NOT NULL,
  `property_content` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_property_id` (`property_id`)
) ENGINE=MyISAM AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `property_space`
--

INSERT INTO `property_space` (`id`, `property_id`, `property_title`, `property_price`, `property_image`, `banner_image`, `property_address`, `total_bathrooms`, `total_area`, `total_bedrooms`, `total_floor`, `total_parkings`, `property_content`, `created_at`, `updated_at`) VALUES
(1, 6, 'Luxury 3BHK Apartment', 8500000.00, 'single-property22.jpg', 'banner-015.jpg', 'Salt Lake, Kolkata', 2, '1500 Sq Ft', 3, 8, 1, 'Modern apartment with spacious living room, modular kitchen, balcony, gym, lift, CCTV and 24x7 security.', '2026-06-26 13:14:58', '2026-06-26 07:50:57'),
(2, 1, 'Premium 2BHK Flat', 6200000.00, 'property-024.jpg', 'banner-023.jpg', 'New Town, Kolkata', 2, '1200 Sq Ft', 2, 10, 1, 'Beautiful 2BHK flat with premium interiors, power backup, community hall and children park.', '2026-06-26 13:14:58', '2026-06-26 07:51:08'),
(3, 3, 'Modern Duplex Villa', 18500000.00, 'property-042.jpg', 'banner-032.jpg', 'Rajarhat, Kolkata', 4, '3200 Sq Ft', 5, 2, 2, 'Independent duplex villa with private garden, terrace, modular kitchen and covered parking.', '2026-06-26 13:14:58', '2026-06-26 07:46:27'),
(4, 3, 'Luxury Villa with Pool', 26500000.00, 'banner-0121.jpg', 'property-051.jpg', 'New Town, Kolkata', 5, '4200 Sq Ft', 6, 3, 3, 'Luxury villa featuring private swimming pool, landscaped garden, smart home system and CCTV.', '2026-06-26 13:14:58', '2026-06-26 07:46:45'),
(5, 4, 'Commercial Office Space', 12500000.00, 'banner-0311.jpg', 'property-0211.jpg', 'Sector V, Salt Lake', 2, '2200 Sq Ft', 0, 12, 4, 'Fully furnished office with reception, conference room, pantry and high-speed internet.', '2026-06-26 13:14:58', '2026-06-26 07:48:23'),
(6, 4, 'Corporate Office Floor', 22500000.00, 'banner-0223.jpg', 'single-property23.jpg', 'Park Street, Kolkata', 4, '5000 Sq Ft', 0, 15, 10, 'Large corporate office floor suitable for IT companies and startups.', '2026-06-26 13:14:58', '2026-06-26 07:48:36'),
(7, 5, 'Affordable 2BHK Flat', 4200000.00, 'banner-0222.jpg', 'property-0612.jpg', 'Madhyamgram, Kolkata', 1, '950 Sq Ft', 2, 5, 1, 'Budget-friendly apartment with lift, security and nearby schools and markets.', '2026-06-26 13:14:58', '2026-06-26 07:47:52'),
(8, 5, 'Family Apartment', 5600000.00, 'banner-0231.jpg', 'property-0511.jpg', 'Dum Dum, Kolkata', 2, '1250 Sq Ft', 3, 7, 1, 'Perfect family apartment with spacious rooms, balcony and covered parking.', '2026-06-26 13:14:58', '2026-06-26 07:48:09');
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
