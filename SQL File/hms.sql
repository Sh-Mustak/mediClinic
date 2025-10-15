-- phpMyAdmin SQL Dump
-- version 5.0.4
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: May 10, 2025 at 07:46 PM
-- Server version: 10.4.16-MariaDB
-- PHP Version: 7.4.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `hms`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `id` int(11) NOT NULL,
  `username` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `updationDate` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`id`, `username`, `password`, `updationDate`) VALUES
(1, 'admin', 'Test@12345', '30-10-2022 11:42:05 AM');

-- --------------------------------------------------------

--
-- Table structure for table `appointment`
--

CREATE TABLE `appointment` (
  `id` int(11) NOT NULL,
  `doctorSpecialization` varchar(255) DEFAULT NULL,
  `doctorId` int(11) DEFAULT NULL,
  `userId` int(11) DEFAULT NULL,
  `consultancyFees` int(11) DEFAULT NULL,
  `appointmentDate` varchar(255) DEFAULT NULL,
  `appointmentTime` varchar(255) DEFAULT NULL,
  `postingDate` timestamp NULL DEFAULT current_timestamp(),
  `userStatus` int(11) DEFAULT NULL,
  `doctorStatus` int(11) DEFAULT NULL,
  `updationDate` timestamp NULL DEFAULT NULL ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `appointment`
--

INSERT INTO `appointment` (`id`, `doctorSpecialization`, `doctorId`, `userId`, `consultancyFees`, `appointmentDate`, `appointmentTime`, `postingDate`, `userStatus`, `doctorStatus`, `updationDate`) VALUES
(11, 'Pediatrics', 31, 42, 2000, NULL, 'Saturday: 10:25 AM - 10:50 AM', '2025-04-12 23:27:19', 1, 1, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `appointment_requests`
--

CREATE TABLE `appointment_requests` (
  `id` int(11) NOT NULL,
  `doctorSpecialization` varchar(30) NOT NULL,
  `doctorId` int(11) NOT NULL,
  `userId` int(11) NOT NULL,
  `consultancyFees` decimal(10,2) NOT NULL,
  `appointmentDate` date NOT NULL,
  `appointmentTime` varchar(10) NOT NULL,
  `userStatus` int(11) NOT NULL,
  `doctorStatus` int(11) NOT NULL,
  `status` enum('Pending','Approved','Rejected') DEFAULT 'Pending'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `appointment_requests`
--

INSERT INTO `appointment_requests` (`id`, `doctorSpecialization`, `doctorId`, `userId`, `consultancyFees`, `appointmentDate`, `appointmentTime`, `userStatus`, `doctorStatus`, `status`) VALUES
(1, '', 4, 3, '0.00', '2024-11-06', '00:00:00', 0, 0, 'Pending'),
(2, '', 4, 3, '1000.00', '2024-11-06', '00:00:00', 0, 0, 'Pending'),
(3, '', 4, 3, '0.00', '2024-11-05', '16:00:00', 0, 1, 'Pending');

-- --------------------------------------------------------

--
-- Table structure for table `blogs`
--

CREATE TABLE `blogs` (
  `id` int(11) NOT NULL,
  `doctor_id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `blogs`
--

INSERT INTO `blogs` (`id`, `doctor_id`, `title`, `image`, `description`, `created_at`) VALUES
(1, 31, 'একদম ঠিক বুঝেছি — আপনি চাচ্ছেন', '1746882422_Blue and Yellow Professional Geometry Digital Marketing Strategies Outdoor Banner  (1).jpg', '<p data-start=\"0\" data-end=\"92\" class=\"\">একদম ঠিক বুঝেছি — আপনি চাচ্ছেন <code data-start=\"31\" data-end=\"41\">about-us</code> পেজের মতো একই ধাঁচে <strong data-start=\"62\" data-end=\"70\">Blog</strong> ফিচার বানাতে, যেখানে:</p>\r\n<ul data-start=\"94\" data-end=\"335\">\r\n<li data-start=\"94\" data-end=\"135\" class=\"\">\r\n<p data-start=\"96\" data-end=\"135\" class=\"\">Blog এর title, image, description থাকবে</p>\r\n</li>\r\n<li data-start=\"136\" data-end=\"204\" class=\"\">\r\n<p data-start=\"138\" data-end=\"204\" class=\"\">ডাক্তারের নামের তালিকা থেকে নির্বাচন করা যাবে (doctors টেবিল থেকে)</p>\r\n</li>\r\n<li data-start=\"205\" data-end=\"300\" class=\"\">\r\n<p data-start=\"207\" data-end=\"300\" class=\"\">Blog গুলো লিস্ট আকারে দেখাবে (title, image, description সহ) এবং একই পেজে edit করার অপশন থাকবে</p>\r\n</li>\r\n<li data-start=\"301\" data-end=\"335\" class=\"\">\r\n<p data-start=\"303\" data-end=\"335\" class=\"\">ডাটাবেস টেবিলের নাম হবে: <code data-start=\"328\" data-end=\"335\">blogs</code></p>\r\n</li>\r\n</ul>\r\n<p data-start=\"337\" data-end=\"433\" class=\"\">আমি নিচে সম্পূর্ণ কোড (form + display + update) আপনার দেওয়া ডিজাইনের সাথে সামঞ্জস্য রেখে দিচ্ছি।</p>', '2025-05-10 13:00:42'),
(2, 31, 'Lorem 11', '1746882474_BBA-MBA-spring-2025-orientation-program.jpg', '<span style=\"color: rgb(71, 85, 105); font-size: 15.2px; background-color: rgba(0, 0, 0, 0.02);\">একদম ঠিক বুঝেছি — আপনি চাচ্ছেন</span><span style=\"color: rgb(71, 85, 105); font-size: 15.2px; background-color: rgba(0, 0, 0, 0.02);\">একদম ঠিক বুঝেছি — আপনি চাচ্ছেন</span><span style=\"color: rgb(71, 85, 105); font-size: 15.2px; background-color: rgba(0, 0, 0, 0.02);\">একদম ঠিক বুঝেছি — আপনি চাচ্ছেন</span><span style=\"color: rgb(71, 85, 105); font-size: 15.2px; background-color: rgba(0, 0, 0, 0.02);\">একদম ঠিক বুঝেছি — আপনি চাচ্ছেন</span><span style=\"color: rgb(71, 85, 105); font-size: 15.2px; background-color: rgba(0, 0, 0, 0.02);\">একদম ঠিক বুঝেছি — আপনি চাচ্ছেন</span><span style=\"color: rgb(71, 85, 105); font-size: 15.2px; background-color: rgba(0, 0, 0, 0.02);\">একদম ঠিক বুঝেছি — আপনি চাচ্ছেন</span><span style=\"color: rgb(71, 85, 105); font-size: 15.2px; background-color: rgba(0, 0, 0, 0.02);\">একদম ঠিক বুঝেছি — আপনি চাচ্ছেন</span><span style=\"color: rgb(71, 85, 105); font-size: 15.2px; background-color: rgba(0, 0, 0, 0.02);\">একদম ঠিক বুঝেছি — আপনি চাচ্ছেন</span><span style=\"color: rgb(71, 85, 105); font-size: 15.2px; background-color: rgba(0, 0, 0, 0.02);\">একদম ঠিক বুঝেছি — আপনি চাচ্ছেন</span><span style=\"color: rgb(71, 85, 105); font-size: 15.2px; background-color: rgba(0, 0, 0, 0.02);\">একদম ঠিক বুঝেছি — আপনি চাচ্ছেন</span><span style=\"color: rgb(71, 85, 105); font-size: 15.2px; background-color: rgba(0, 0, 0, 0.02);\">একদম ঠিক বুঝেছি — আপনি চাচ্ছেন</span><span style=\"color: rgb(71, 85, 105); font-size: 15.2px; background-color: rgba(0, 0, 0, 0.02);\">একদম ঠিক বুঝেছি — আপনি চাচ্ছেন</span><span style=\"color: rgb(71, 85, 105); font-size: 15.2px; background-color: rgba(0, 0, 0, 0.02);\">একদম ঠিক বুঝেছি — আপনি চাচ্ছেন</span><span style=\"color: rgb(71, 85, 105); font-size: 15.2px; background-color: rgba(0, 0, 0, 0.02);\">একদম ঠিক বুঝেছি — আপনি চাচ্ছেন</span><span style=\"color: rgb(71, 85, 105); font-size: 15.2px; background-color: rgba(0, 0, 0, 0.02);\">একদম ঠিক বুঝেছি — আপনি চাচ্ছেন</span><span style=\"color: rgb(71, 85, 105); font-size: 15.2px; background-color: rgba(0, 0, 0, 0.02);\">একদম ঠিক বুঝেছি — আপনি চাচ্ছেন</span><span style=\"color: rgb(71, 85, 105); font-size: 15.2px; background-color: rgba(0, 0, 0, 0.02);\">একদম ঠিক বুঝেছি — আপনি চাচ্ছেন</span><span style=\"color: rgb(71, 85, 105); font-size: 15.2px; background-color: rgba(0, 0, 0, 0.02);\">একদম ঠিক বুঝেছি — আপনি চাচ্ছেন</span><span style=\"color: rgb(71, 85, 105); font-size: 15.2px; background-color: rgba(0, 0, 0, 0.02);\">একদম ঠিক বুঝেছি — আপনি চাচ্ছেন</span><span style=\"color: rgb(71, 85, 105); font-size: 15.2px; background-color: rgba(0, 0, 0, 0.02);\">একদম ঠিক বুঝেছি — আপনি চাচ্ছেন</span><span style=\"color: rgb(71, 85, 105); font-size: 15.2px; background-color: rgba(0, 0, 0, 0.02);\">একদম ঠিক বুঝেছি — আপনি চাচ্ছেন</span><span style=\"color: rgb(71, 85, 105); font-size: 15.2px; background-color: rgba(0, 0, 0, 0.02);\">একদম ঠিক বুঝেছি — আপনি চাচ্ছেন</span><span style=\"color: rgb(71, 85, 105); font-size: 15.2px; background-color: rgba(0, 0, 0, 0.02);\">একদম ঠিক বুঝেছি — আপনি চাচ্ছেন</span><span style=\"color: rgb(71, 85, 105); font-size: 15.2px; background-color: rgba(0, 0, 0, 0.02);\">একদম ঠিক বুঝেছি — আপনি চাচ্ছেন</span><span style=\"color: rgb(71, 85, 105); font-size: 15.2px; background-color: rgba(0, 0, 0, 0.02);\">একদম ঠিক বুঝেছি — আপনি চাচ্ছেন</span><span style=\"color: rgb(71, 85, 105); font-size: 15.2px; background-color: rgba(0, 0, 0, 0.02);\">একদম ঠিক বুঝেছি — আপনি চাচ্ছেন</span><span style=\"color: rgb(71, 85, 105); font-size: 15.2px; background-color: rgba(0, 0, 0, 0.02);\">একদম ঠিক বুঝেছি — আপনি চাচ্ছেন</span><span style=\"color: rgb(71, 85, 105); font-size: 15.2px; background-color: rgba(0, 0, 0, 0.02);\">একদম ঠিক বুঝেছি — আপনি চাচ্ছেন</span><span style=\"color: rgb(71, 85, 105); font-size: 15.2px; background-color: rgba(0, 0, 0, 0.02);\">একদম ঠিক বুঝেছি — আপনি চাচ্ছেন</span><span style=\"color: rgb(71, 85, 105); font-size: 15.2px; background-color: rgba(0, 0, 0, 0.02);\">একদম ঠিক বুঝেছি — আপনি চাচ্ছেন</span><span style=\"color: rgb(71, 85, 105); font-size: 15.2px; background-color: rgba(0, 0, 0, 0.02);\">একদম ঠিক বুঝেছি — আপনি চাচ্ছেন</span><span style=\"color: rgb(71, 85, 105); font-size: 15.2px; background-color: rgba(0, 0, 0, 0.02);\">একদম ঠিক বুঝেছি — আপনি চাচ্ছেন</span><span style=\"color: rgb(71, 85, 105); font-size: 15.2px; background-color: rgba(0, 0, 0, 0.02);\">একদম ঠিক বুঝেছি — আপনি চাচ্ছেন</span><span style=\"color: rgb(71, 85, 105); font-size: 15.2px; background-color: rgba(0, 0, 0, 0.02);\">একদম ঠিক বুঝেছি — আপনি চাচ্ছেন</span><span style=\"color: rgb(71, 85, 105); font-size: 15.2px; background-color: rgba(0, 0, 0, 0.02);\">একদম ঠিক বুঝেছি — আপনি চাচ্ছেন</span><span style=\"color: rgb(71, 85, 105); font-size: 15.2px; background-color: rgba(0, 0, 0, 0.02);\">একদম ঠিক বুঝেছি — আপনি চাচ্ছেন</span><span style=\"color: rgb(71, 85, 105); font-size: 15.2px; background-color: rgba(0, 0, 0, 0.02);\">একদম ঠিক বুঝেছি — আপনি চাচ্ছেন</span><span style=\"color: rgb(71, 85, 105); font-size: 15.2px; background-color: rgba(0, 0, 0, 0.02);\">একদম ঠিক বুঝেছি — আপনি চাচ্ছেন</span><span style=\"color: rgb(71, 85, 105); font-size: 15.2px; background-color: rgba(0, 0, 0, 0.02);\">একদম ঠিক বুঝেছি — আপনি চাচ্ছেন</span><span style=\"color: rgb(71, 85, 105); font-size: 15.2px; background-color: rgba(0, 0, 0, 0.02);\">একদম ঠিক বুঝেছি — আপনি চাচ্ছেন</span><span style=\"color: rgb(71, 85, 105); font-size: 15.2px; background-color: rgba(0, 0, 0, 0.02);\">একদম ঠিক বুঝেছি — আপনি চাচ্ছেন</span><span style=\"color: rgb(71, 85, 105); font-size: 15.2px; background-color: rgba(0, 0, 0, 0.02);\">একদম ঠিক বুঝেছি — আপনি চাচ্ছেন</span><span style=\"color: rgb(71, 85, 105); font-size: 15.2px; background-color: rgba(0, 0, 0, 0.02);\">একদম ঠিক বুঝেছি — আপনি চাচ্ছেন</span><span style=\"color: rgb(71, 85, 105); font-size: 15.2px; background-color: rgba(0, 0, 0, 0.02);\">একদম ঠিক বুঝেছি — আপনি চাচ্ছেন</span><span style=\"color: rgb(71, 85, 105); font-size: 15.2px; background-color: rgba(0, 0, 0, 0.02);\">একদম ঠিক বুঝেছি — আপনি চাচ্ছেন</span><span style=\"color: rgb(71, 85, 105); font-size: 15.2px; background-color: rgba(0, 0, 0, 0.02);\">একদম ঠিক বুঝেছি — আপনি চাচ্ছেন</span><span style=\"color: rgb(71, 85, 105); font-size: 15.2px; background-color: rgba(0, 0, 0, 0.02);\">একদম ঠিক বুঝেছি — আপনি চাচ্ছেন</span><span style=\"color: rgb(71, 85, 105); font-size: 15.2px; background-color: rgba(0, 0, 0, 0.02);\">একদম ঠিক বুঝেছি — আপনি চাচ্ছেন</span><span style=\"color: rgb(71, 85, 105); font-size: 15.2px; background-color: rgba(0, 0, 0, 0.02);\">একদম ঠিক বুঝেছি — আপনি চাচ্ছেন</span><span style=\"color: rgb(71, 85, 105); font-size: 15.2px; background-color: rgba(0, 0, 0, 0.02);\">একদম ঠিক বুঝেছি — আপনি চাচ্ছেন</span><span style=\"color: rgb(71, 85, 105); font-size: 15.2px; background-color: rgba(0, 0, 0, 0.02);\">একদম ঠিক বুঝেছি — আপনি চাচ্ছেন</span><span style=\"color: rgb(71, 85, 105); font-size: 15.2px; background-color: rgba(0, 0, 0, 0.02);\">একদম ঠিক বুঝেছি — আপনি চাচ্ছেন</span><span style=\"color: rgb(71, 85, 105); font-size: 15.2px; background-color: rgba(0, 0, 0, 0.02);\">একদম ঠিক বুঝেছি — আপনি চাচ্ছেন</span><span style=\"color: rgb(71, 85, 105); font-size: 15.2px; background-color: rgba(0, 0, 0, 0.02);\">একদম ঠিক বুঝেছি — আপনি চাচ্ছেন</span><span style=\"color: rgb(71, 85, 105); font-size: 15.2px; background-color: rgba(0, 0, 0, 0.02);\">একদম ঠিক বুঝেছি — আপনি চাচ্ছেন</span><span style=\"color: rgb(71, 85, 105); font-size: 15.2px; background-color: rgba(0, 0, 0, 0.02);\">একদম ঠিক বুঝেছি — আপনি চাচ্ছেন</span><span style=\"color: rgb(71, 85, 105); font-size: 15.2px; background-color: rgba(0, 0, 0, 0.02);\">একদম ঠিক বুঝেছি — আপনি চাচ্ছেন</span><span style=\"color: rgb(71, 85, 105); font-size: 15.2px; background-color: rgba(0, 0, 0, 0.02);\">একদম ঠিক বুঝেছি — আপনি চাচ্ছেন</span><span style=\"color: rgb(71, 85, 105); font-size: 15.2px; background-color: rgba(0, 0, 0, 0.02);\">একদম ঠিক বুঝেছি — আপনি চাচ্ছেন</span><span style=\"color: rgb(71, 85, 105); font-size: 15.2px; background-color: rgba(0, 0, 0, 0.02);\">একদম ঠিক বুঝেছি — আপনি চাচ্ছেন</span><span style=\"color: rgb(71, 85, 105); font-size: 15.2px; background-color: rgba(0, 0, 0, 0.02);\">একদম ঠিক বুঝেছি — আপনি চাচ্ছেন</span><span style=\"color: rgb(71, 85, 105); font-size: 15.2px; background-color: rgba(0, 0, 0, 0.02);\">একদম ঠিক বুঝেছি — আপনি চাচ্ছেন</span><span style=\"color: rgb(71, 85, 105); font-size: 15.2px; background-color: rgba(0, 0, 0, 0.02);\">একদম ঠিক বুঝেছি — আপনি চাচ্ছেন</span><span style=\"color: rgb(71, 85, 105); font-size: 15.2px; background-color: rgba(0, 0, 0, 0.02);\">একদম ঠিক বুঝেছি — আপনি চাচ্ছেন</span><span style=\"color: rgb(71, 85, 105); font-size: 15.2px; background-color: rgba(0, 0, 0, 0.02);\">একদম ঠিক বুঝেছি — আপনি চাচ্ছেন</span><span style=\"color: rgb(71, 85, 105); font-size: 15.2px; background-color: rgba(0, 0, 0, 0.02);\">একদম ঠিক বুঝেছি — আপনি চাচ্ছেন</span><span style=\"color: rgb(71, 85, 105); font-size: 15.2px; background-color: rgba(0, 0, 0, 0.02);\">একদম ঠিক বুঝেছি — আপনি চাচ্ছেন</span><span style=\"color: rgb(71, 85, 105); font-size: 15.2px; background-color: rgba(0, 0, 0, 0.02);\">একদম ঠিক বুঝেছি — আপনি চাচ্ছেন</span>', '2025-05-10 13:07:54'),
(5, 31, 'Alienware 16 Aurora, 16X Aurora With Up to Intel Core Ultra 9 CPU, GeForce RTX 5070 GPU Launched', '1746889088_alienware_16_aurora_main_1746883346376.avif', '<p style=\"margin-bottom: 20px; font-size: 16px; color: rgb(62, 67, 62); width: 728px; line-height: 24px; font-family: &quot;Open Sans&quot;, HelveticaNeue, Helvetica, Arial, sans-serif;\">Alienware 16 Aurora and Alienware 16X Aurora were launched by the company on Friday as the latest entry and mid-level laptops from the Dell subsidiary. These laptops sport a more subtle, sober design than other Alienware models. They are equipped with up to Intel Core Ultra 9 processors, up to 64GB of RAM, up to 2TB of SSD storage, and up to Nvidia GeForce RTX 5070 GPUs. They run on Windows 11 out-of-the-box and offer support for Wi-Fi 7 connectivity.</p><h2 id=\"heading_1\" style=\"margin-right: 0px; margin-bottom: 5px; margin-left: 0px; font-size: 16px; font-weight: 700; line-height: 24px; color: rgb(62, 67, 62); font-family: &quot;Open Sans&quot;, HelveticaNeue, Helvetica, Arial, sans-serif; letter-spacing: normal;\">Alienware 16 Aurora, Alienware 16X Aurora Price and Availability</h2><p style=\"margin-bottom: 20px; font-size: 16px; color: rgb(62, 67, 62); width: 728px; line-height: 24px; font-family: &quot;Open Sans&quot;, HelveticaNeue, Helvetica, Arial, sans-serif;\">Alienware 16 Aurora&nbsp;<a class=\"sp_lnk2\" href=\"https://www.dell.com/en-us/shop/dell-laptops/alienware-16-aurora-gaming-laptop/spd/alienware-aurora-ac16250-gaming-laptop\" rel=\"nofollow\" target=\"_blank\" style=\"color: rgb(218, 0, 0);\">pricing</a>&nbsp;starts at $1,149 (roughly Rs. 98,100) while the Alienware 16X Aurora&nbsp;<a class=\"sp_lnk2\" href=\"https://www.dell.com/en-us/shop/dell-laptops/alienware-16x-aurora-gaming-laptop/spd/alienware-aurora-ac16251-gaming-laptop\" rel=\"nofollow\" target=\"_blank\" style=\"color: rgb(218, 0, 0);\">begins at $1,949</a>&nbsp;(roughly Rs. 1,66,500). Both laptops are available in three variants with better GPUs, and the company will also let customers order customised builds via its website. There\'s no word from the company about availability in other regions, including India.</p><h2 id=\"heading_2\" style=\"margin-right: 0px; margin-bottom: 5px; margin-left: 0px; font-size: 16px; font-weight: 700; line-height: 24px; color: rgb(62, 67, 62); font-family: &quot;Open Sans&quot;, HelveticaNeue, Helvetica, Arial, sans-serif; letter-spacing: normal;\">Alienware 16 Aurora, Alienware 16X Aurora Specifications</h2><p style=\"margin-bottom: 20px; font-size: 16px; color: rgb(62, 67, 62); width: 728px; line-height: 24px; font-family: &quot;Open Sans&quot;, HelveticaNeue, Helvetica, Arial, sans-serif;\">Both the newly announced Alienware 16 Aurora and&nbsp;Alienware 16X Aurora models sport 16-inch (2,560×1,600 pixels) IPS displays with up to 240Hz refresh rate (120Hz on the 16 Aurora model) and up to 500nits peak brightness. The laptops are equipped with up to a 1080p IR camera with Windows Hello support.</p>', '2025-05-10 14:58:08'),
(6, 31, 'Samsung Galaxy Z Fold 7 Dimensions Surface Online; Inner Screen Tipped to Feature Slim Bezels', '1746889153_galaxy_z_fold_6_samsung_black_1746619625886.avif', '<p style=\"margin-bottom: 20px; font-size: 16px; color: rgb(62, 67, 62); width: 728px; line-height: 24px; font-family: &quot;Open Sans&quot;, HelveticaNeue, Helvetica, Arial, sans-serif;\">Samsung Galaxy Z Fold 7 is expected to debut in the coming months, and recent reports suggest that it could be the slimmest foldable in the world. A tipster has now leaked the dimensions of the purported Galaxy Z Fold 7, giving us an idea of the shape of the smartphone, which is expected to be wider and taller than its predecessor, the&nbsp;<a class=\"sp_lnk2\" href=\"https://www.gadgets360.com/samsung-galaxy-z-fold-6-price-in-india-126923\" style=\"color: rgb(218, 0, 0);\">Galaxy Z Fold 6</a>. The next generation Galaxy Z Fold phone is also tipped to sport much slimmer bezels on the inner screen.</p><h2 id=\"heading_1\" style=\"margin-right: 0px; margin-bottom: 5px; margin-left: 0px; font-size: 16px; font-weight: 700; line-height: 24px; color: rgb(62, 67, 62); font-family: &quot;Open Sans&quot;, HelveticaNeue, Helvetica, Arial, sans-serif; letter-spacing: normal;\">Samsung Galaxy Z Fold 7 Dimensions (Expected)</h2><p style=\"margin-bottom: 20px; font-size: 16px; color: rgb(62, 67, 62); width: 728px; line-height: 24px; font-family: &quot;Open Sans&quot;, HelveticaNeue, Helvetica, Arial, sans-serif;\">An X (formerly Twitter) post by user Ice Cat on Friday compares the dimensions of the Galaxy Z Fold 7 with the Galaxy Z Fold 6 and the&nbsp;<a class=\"sp_lnk2\" href=\"https://www.gadgets360.com/samsung-galaxy-z-fold-6-special-edition-price-in-india-128946\" style=\"color: rgb(218, 0, 0);\">Galaxy Z Fold SE</a>&nbsp;(also known as the Samsung W25 in China). The tipster, who was previously known as Ice Universe, has a strong track record for leaking accurate information, especially related to Samsung devices.</p>', '2025-05-10 14:59:13'),
(8, 31, 'OpenAI Said to Be Working on Weekly and Lifetime ChatGPT Subscription Plans', '1746889733_chatgpt5_reuters_1738830474708.avif', '<p style=\"margin-bottom: 20px; font-size: 16px; color: rgb(62, 67, 62); width: 728px; line-height: 24px; font-family: &quot;Open Sans&quot;, HelveticaNeue, Helvetica, Arial, sans-serif;\"><a href=\"https://www.gadgets360.com/tags/openai\" style=\"color: rgb(218, 0, 0);\">OpenAI</a>&nbsp;might be working on introducing more duration-based subscription plans. A tipster shared strings of code from the ChatGPT app and found mentions of weekly and lifetime subscriptions for the artificial intelligence (AI) chatbot. These tiers could be part of the ChatGPT Plus plan. Notably, the pricing details of the tiers are currently unclear. The San Francisco-based AI firm has not officially revealed any details about any new subscription plans. Notably, in December 2024, the company introduced the Pro subscription tier, which is priced at $200 (roughly Rs. 17,000) a month.</p><h2 id=\"heading_1\" style=\"margin-right: 0px; margin-bottom: 5px; margin-left: 0px; font-size: 16px; font-weight: 700; line-height: 24px; color: rgb(62, 67, 62); font-family: &quot;Open Sans&quot;, HelveticaNeue, Helvetica, Arial, sans-serif; letter-spacing: normal;\">OpenAI Could Be Planning ChatGPT\'s New Subscription Tiers</h2><p style=\"margin-bottom: 20px; font-size: 16px; color: rgb(62, 67, 62); width: 728px; line-height: 24px; font-family: &quot;Open Sans&quot;, HelveticaNeue, Helvetica, Arial, sans-serif;\">In a&nbsp;<a href=\"https://x.com/M1Astra/status/1920333309575393429\" target=\"_blank\" rel=\"nofollow\" style=\"color: rgb(218, 0, 0);\">post</a>&nbsp;on X (formerly known as Twitter), AI tipster M1 (M1Astra) shared strings of code from the latest build of the ChatGPT app. The code revealed details about possible subscription plans the company might be considering. Gadgets 360 staff members were not able to verify the information shared in the leak.</p>', '2025-05-10 15:08:53');

-- --------------------------------------------------------

--
-- Table structure for table `doctors`
--

CREATE TABLE `doctors` (
  `id` int(11) NOT NULL,
  `specilization` varchar(255) DEFAULT NULL,
  `doctorName` varchar(255) DEFAULT NULL,
  `docSchedule` text DEFAULT NULL,
  `docFees` varchar(255) DEFAULT NULL,
  `contactno` bigint(11) DEFAULT NULL,
  `docEmail` varchar(255) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `verification_token` varchar(255) DEFAULT NULL,
  `is_verified` tinyint(1) UNSIGNED DEFAULT 0,
  `about` text DEFAULT NULL,
  `creationDate` timestamp NULL DEFAULT current_timestamp(),
  `updationDate` timestamp NULL DEFAULT NULL ON UPDATE current_timestamp(),
  `otp` varchar(6) DEFAULT NULL,
  `otp_sent_at` datetime DEFAULT NULL,
  `otp_verified_for_day` date DEFAULT NULL,
  `last_otp_verified` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `doctors`
--

INSERT INTO `doctors` (`id`, `specilization`, `doctorName`, `docSchedule`, `docFees`, `contactno`, `docEmail`, `password`, `verification_token`, `is_verified`, `about`, `creationDate`, `updationDate`, `otp`, `otp_sent_at`, `otp_verified_for_day`, `last_otp_verified`) VALUES
(31, 'Pediatrics', 'Gourab', 'Saturday: 10:00 AM - 1:00 PM, 5:00 PM - 8:00 PM   Sunday: 10:00 AM - 2:00 PM   Monday: 10:00 AM - 1:00 PM, 4:00 PM - 7:00 PM   Tuesday: Off   Wednesday: 11:00 AM - 3:00 PM   Thursday: 2:00 PM - 6:00 PM   Friday: Off  ', '2000', 1620285060, 'shahriarmustak68@gmail.com', '$2y$10$S5QxRovy.6a6Yj8tLQjqd.Xotz5QC0z160N2K8foRW/SG41UhTGja', '2582b89a857ab0e6040e8ae3fccaaf85038572c3a23c549777def73481bdbeccae6e9904f80024b66ce39ac6ee74a79a0150', 1, 'dfdfdfdfdf', '2025-04-12 21:25:54', '2025-04-12 23:43:08', '165843', '2025-04-13 01:42:36', '2025-04-13', '2025-04-13 01:43:08');

-- --------------------------------------------------------

--
-- Table structure for table `doctorslog`
--

CREATE TABLE `doctorslog` (
  `id` int(11) NOT NULL,
  `uid` int(11) DEFAULT NULL,
  `username` varchar(255) DEFAULT NULL,
  `userip` binary(16) DEFAULT NULL,
  `loginTime` timestamp NULL DEFAULT current_timestamp(),
  `logout` varchar(255) DEFAULT NULL,
  `status` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `doctorspecilization`
--

CREATE TABLE `doctorspecilization` (
  `id` int(11) NOT NULL,
  `specilization` varchar(255) DEFAULT NULL,
  `creationDate` timestamp NULL DEFAULT current_timestamp(),
  `updationDate` timestamp NULL DEFAULT NULL ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `doctorspecilization`
--

INSERT INTO `doctorspecilization` (`id`, `specilization`, `creationDate`, `updationDate`) VALUES
(2, 'Internal Medicine', '2022-10-30 18:09:57', NULL),
(3, 'Obstetrics and Gynecology', '2022-10-30 18:10:18', NULL),
(4, 'Dermatology', '2022-10-30 18:10:28', NULL),
(5, 'Pediatrics', '2022-10-30 18:10:37', NULL),
(6, 'Radiology', '2022-10-30 18:10:46', NULL),
(7, 'General Surgery', '2022-10-30 18:10:56', NULL),
(8, 'Ophthalmology', '2022-10-30 18:11:03', NULL),
(9, 'Anesthesia', '2022-10-30 18:11:15', NULL),
(10, 'Pathology', '2022-10-30 18:11:22', NULL),
(11, 'ENT', '2022-10-30 18:11:30', NULL),
(12, 'Dental Care', '2022-10-30 18:11:39', NULL),
(13, 'Dermatologists', '2022-10-30 18:12:02', NULL),
(14, 'Endocrinologists', '2022-10-30 18:12:10', NULL),
(15, 'Neurologists', '2022-10-30 18:12:30', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `doctor_availability`
--

CREATE TABLE `doctor_availability` (
  `id` int(11) NOT NULL,
  `doctor_id` int(11) NOT NULL,
  `day` varchar(10) NOT NULL,
  `start_time` time NOT NULL,
  `end_time` time NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Table structure for table `tblcontactus`
--

CREATE TABLE `tblcontactus` (
  `id` int(11) NOT NULL,
  `fullname` varchar(255) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `contactno` bigint(12) DEFAULT NULL,
  `message` mediumtext DEFAULT NULL,
  `PostingDate` timestamp NULL DEFAULT current_timestamp(),
  `AdminRemark` mediumtext DEFAULT NULL,
  `LastupdationDate` timestamp NULL DEFAULT NULL ON UPDATE current_timestamp(),
  `IsRead` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `tblmedicalhistory`
--

CREATE TABLE `tblmedicalhistory` (
  `ID` int(10) NOT NULL,
  `PatientID` int(10) DEFAULT NULL,
  `DoctorID` int(10) NOT NULL,
  `BloodPressure` varchar(200) DEFAULT NULL,
  `BloodSugar` varchar(200) NOT NULL,
  `Weight` varchar(100) DEFAULT NULL,
  `Temperature` varchar(200) DEFAULT NULL,
  `MedicalPres` mediumtext DEFAULT NULL,
  `CreationDate` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `tblmedicalhistory`
--

INSERT INTO `tblmedicalhistory` (`ID`, `PatientID`, `DoctorID`, `BloodPressure`, `BloodSugar`, `Weight`, `Temperature`, `MedicalPres`, `CreationDate`) VALUES
(8, 42, 31, '120', '80', '90', '99.2', 'test', '2025-04-12 23:44:55');

-- --------------------------------------------------------

--
-- Table structure for table `tblpage`
--

CREATE TABLE `tblpage` (
  `ID` int(10) NOT NULL,
  `PageType` varchar(200) DEFAULT NULL,
  `PageTitle` varchar(200) DEFAULT NULL,
  `PageDescription` mediumtext DEFAULT NULL,
  `Email` varchar(120) DEFAULT NULL,
  `MobileNumber` bigint(10) DEFAULT NULL,
  `UpdationDate` timestamp NULL DEFAULT current_timestamp(),
  `OpenningTime` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `tblpage`
--

INSERT INTO `tblpage` (`ID`, `PageType`, `PageTitle`, `PageDescription`, `Email`, `MobileNumber`, `UpdationDate`, `OpenningTime`) VALUES
(1, 'aboutus', 'About Us', '<p data-start=\"130\" data-end=\"336\" class=\"\" style=\"display: inline !important;\"><strong data-start=\"130\" data-end=\"288\">At <font color=\"#0033cc\">Medi</font><font color=\"#33cc66\">Clinic,</font>&nbsp;our primary focus is on providing high-quality outpatient medical care — offering expert attention without the need for emergency services.</strong><br data-start=\"288\" data-end=\"291\">\r\nOur comprehensive range of services includes:</p><ul data-start=\"338\" data-end=\"692\"><li data-start=\"338\" data-end=\"392\" class=\"\"><p data-start=\"340\" data-end=\"392\" class=\"\">Routine check-ups and preventive health screenings</p></li><li data-start=\"393\" data-end=\"427\" class=\"\"><p data-start=\"395\" data-end=\"427\" class=\"\">Vaccinations and immunizations</p></li><li data-start=\"428\" data-end=\"510\" class=\"\"><p data-start=\"430\" data-end=\"510\" class=\"\">Diagnosis and treatment of common illnesses such as colds, flu, and infections</p></li><li data-start=\"511\" data-end=\"573\" class=\"\"><p data-start=\"513\" data-end=\"573\" class=\"\">Minor medical procedures including wound care and stitches</p></li><li data-start=\"574\" data-end=\"629\" class=\"\"><p data-start=\"576\" data-end=\"629\" class=\"\">On-site laboratory testing (blood, urine, and more)</p></li><li data-start=\"630\" data-end=\"692\" class=\"\"><p data-start=\"632\" data-end=\"692\" class=\"\">Prescription renewals and referrals to trusted specialists</p></li></ul><p data-start=\"162\" data-end=\"651\" class=\"\"></p><p data-start=\"694\" data-end=\"825\" class=\"\"><b>With a patient-centered approach, MediClinic ensures timely, compassionate, and cost-effective care for your everyday health needs.</b></p>', NULL, NULL, '2020-05-20 07:21:52', NULL),
(2, 'contactus', '', '', '', 0, '2020-05-20 07:24:07', '9 am To 8 Pm');

-- --------------------------------------------------------

--
-- Table structure for table `tblpatient`
--

CREATE TABLE `tblpatient` (
  `ID` int(10) NOT NULL,
  `Docid` int(10) DEFAULT NULL,
  `PatientName` varchar(200) DEFAULT NULL,
  `PatientContno` bigint(10) DEFAULT NULL,
  `PatientEmail` varchar(200) DEFAULT NULL,
  `PatientGender` varchar(50) DEFAULT NULL,
  `PatientAdd` mediumtext DEFAULT NULL,
  `PatientAge` int(10) DEFAULT NULL,
  `PatientMedhis` mediumtext DEFAULT NULL,
  `CreationDate` timestamp NULL DEFAULT current_timestamp(),
  `UpdationDate` timestamp NULL DEFAULT NULL ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `userlog`
--

CREATE TABLE `userlog` (
  `id` int(11) NOT NULL,
  `uid` int(11) DEFAULT NULL,
  `username` varchar(255) DEFAULT NULL,
  `userip` binary(16) DEFAULT NULL,
  `loginTime` timestamp NULL DEFAULT current_timestamp(),
  `logout` varchar(255) DEFAULT NULL,
  `status` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `fullName` varchar(255) DEFAULT NULL,
  `address` longtext DEFAULT NULL,
  `phone` varchar(14) DEFAULT NULL,
  `gender` varchar(255) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `regDate` timestamp NULL DEFAULT current_timestamp(),
  `updationDate` timestamp NULL DEFAULT NULL ON UPDATE current_timestamp(),
  `token` varchar(255) DEFAULT NULL,
  `email_verified` tinyint(1) DEFAULT 0,
  `otp` varchar(6) DEFAULT NULL,
  `otp_sent_at` datetime DEFAULT NULL,
  `last_otp_verified` datetime DEFAULT NULL,
  `otp_verified_for_day` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `fullName`, `address`, `phone`, `gender`, `email`, `password`, `regDate`, `updationDate`, `token`, `email_verified`, `otp`, `otp_sent_at`, `last_otp_verified`, `otp_verified_for_day`) VALUES
(42, 'Shahriar Mustak', 'narayanganj', '01620285060', 'male', 'andtv9468@gmail.com', '$2y$10$Sj7Sn1H./POqJFs5CxgcFeLYzPCaN11ZkVPMzzjZf0PO9CEpNEJQa', '2025-04-10 12:15:57', '2025-04-12 22:37:00', 'd74bca976e2ccc3b328982d5f05e4fca672c662e50969d75f30e42361cc843abc2cb11aafe2480bc534963d5b05a223ddc16', 1, '286927', '2025-04-13 00:36:00', '2025-04-13 00:37:00', '2025-04-13'),
(44, 'Shahriar Mustak', 'narayanganj', '01620285060', 'female', 'shahriarmustak94@gmail.com', '$2y$10$fiOqJgzneeXqfqCM1nIAKuaBWFgkoOjooOAshJiOkcdo/6Fw4Pc8e', '2025-04-12 11:15:58', '2025-04-12 11:18:02', '40acdc19bd874525d85f909bd389155d5d64ca0b2506f9842361328164bc9dba0f752eb23517269ae7d1c77adf1faf0c6952', 1, '678075', '2025-04-12 13:17:30', '2025-04-12 13:18:02', '2025-04-12'),
(45, 'Shahriar', 'Gazipur', '01620285060', 'male', 'shahriarmustak68@gmail.com', '$2y$10$2SdiDI5EFofjj0MZf2Tehe.6UXQuFiWC3LmbOErNf1X2l4wD2I01K', '2025-04-12 11:25:04', '2025-04-12 11:39:23', '6e6b1d1c0651b1c320bd6b84c95cb3de6af2a7bce25a33a0adfecfe0c4254ee28d4137666c99805365d6fb0f1ebc8c099734', 1, '178605', '2025-04-12 13:38:18', '2025-04-12 13:39:23', '2025-04-12'),
(47, 'Shoaib Ahmed', 'Purbachal American City, Rupganj, Narayangonj', '01610567124', 'male', 'ahammed7270@gmail.com', '$2y$10$LnB.5BOtmIcG8wQOypO3Oe.gRHg5yMTlAoxSJKJNBu1PPgx6kST0S', '2025-04-22 06:23:13', '2025-05-04 04:12:06', '46f88deabdcfed28f627f39e46ddfe87e6b237f1372d463a9b0d992d7e8d963322d6823eab72ac20e4648542f5c88a4482d1', 1, '295741', '2025-05-04 06:04:06', '2025-05-04 06:12:06', '2025-05-04');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `appointment`
--
ALTER TABLE `appointment`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `appointment_requests`
--
ALTER TABLE `appointment_requests`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `blogs`
--
ALTER TABLE `blogs`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `doctors`
--
ALTER TABLE `doctors`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `doctorslog`
--
ALTER TABLE `doctorslog`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `doctorspecilization`
--
ALTER TABLE `doctorspecilization`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `doctor_availability`
--
ALTER TABLE `doctor_availability`
  ADD PRIMARY KEY (`id`),
  ADD KEY `doctor_id` (`doctor_id`);

--
-- Indexes for table `tblcontactus`
--
ALTER TABLE `tblcontactus`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tblmedicalhistory`
--
ALTER TABLE `tblmedicalhistory`
  ADD PRIMARY KEY (`ID`);

--
-- Indexes for table `tblpage`
--
ALTER TABLE `tblpage`
  ADD PRIMARY KEY (`ID`);

--
-- Indexes for table `tblpatient`
--
ALTER TABLE `tblpatient`
  ADD PRIMARY KEY (`ID`);

--
-- Indexes for table `userlog`
--
ALTER TABLE `userlog`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin`
--
ALTER TABLE `admin`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `appointment`
--
ALTER TABLE `appointment`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `appointment_requests`
--
ALTER TABLE `appointment_requests`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `blogs`
--
ALTER TABLE `blogs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `doctors`
--
ALTER TABLE `doctors`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=32;

--
-- AUTO_INCREMENT for table `doctorslog`
--
ALTER TABLE `doctorslog`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=144;

--
-- AUTO_INCREMENT for table `doctorspecilization`
--
ALTER TABLE `doctorspecilization`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT for table `doctor_availability`
--
ALTER TABLE `doctor_availability`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `tblcontactus`
--
ALTER TABLE `tblcontactus`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `tblmedicalhistory`
--
ALTER TABLE `tblmedicalhistory`
  MODIFY `ID` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `tblpage`
--
ALTER TABLE `tblpage`
  MODIFY `ID` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `tblpatient`
--
ALTER TABLE `tblpatient`
  MODIFY `ID` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `userlog`
--
ALTER TABLE `userlog`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=74;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=48;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `doctor_availability`
--
ALTER TABLE `doctor_availability`
  ADD CONSTRAINT `doctor_availability_ibfk_1` FOREIGN KEY (`doctor_id`) REFERENCES `doctors` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
