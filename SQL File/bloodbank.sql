-- phpMyAdmin SQL Dump
-- version 5.0.4
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: May 10, 2025 at 07:45 PM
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
-- Database: `bloodbank`
--

-- --------------------------------------------------------

--
-- Table structure for table `districts`
--

CREATE TABLE `districts` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `districts`
--

INSERT INTO `districts` (`id`, `name`) VALUES
(1, 'Araihazar'),
(2, 'Narayangnaj'),
(3, 'Narayangnaj');

-- --------------------------------------------------------

--
-- Table structure for table `locations`
--

CREATE TABLE `locations` (
  `id` int(11) NOT NULL,
  `district` varchar(100) NOT NULL,
  `thana` varchar(100) NOT NULL,
  `union_name` varchar(100) NOT NULL,
  `village` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `locations`
--

INSERT INTO `locations` (`id`, `district`, `thana`, `union_name`, `village`) VALUES
(5, 'Narayanganj', 'Araihazar', 'Araiharaz Pourosobha', 'Lakhupura'),
(7, 'Narayanganj', 'Araihazar', 'Araiharaz Pourosobha', 'Lakhupura'),
(8, 'Narayanganj', 'Araihazar', 'Araiharaz Pourosobha', ''),
(9, 'Narayanganj', 'Araihazar', 'Araiharaz Pourosobha', 'Lakhupura'),
(10, 'Narayanganj', 'Araihazar', 'Araiharaz Pourosobha', ''),
(12, 'Narayanganj', 'Araihazar', 'Araiharaz Pourosobha', ''),
(15, 'Narayanganj', 'Araihazar', 'Araiharaz Pourosobha', 'Lakhupura'),
(16, 'Narayanganj', 'Rupganj', 'Golakandail', 'Bhulta'),
(17, 'Narayanganj', 'Araihazar', 'Araiharaz Pourosobha', 'Jaogara'),
(18, 'Narayanganj', 'Araihazar', 'Araiharaz Pourosobha', 'Noapara'),
(19, 'Narayanganj', 'Araihazar', 'Araiharaz Pourosobha', 'Krisnopura'),
(23, 'Narayanganj', 'Araihazar', 'Satgram ', ''),
(24, 'Narayanganj', 'Araihazar', 'Dupatara ', ''),
(25, 'Narayanganj', 'Araihazar', 'Brahmandi', ''),
(26, 'Narayanganj', 'Araihazar', 'Fatepur', ''),
(27, 'Narayanganj', 'Araihazar', 'Bishnandhi', ''),
(28, 'Narayanganj', 'Araihazar', 'Mahmudpur', ''),
(29, 'Narayanganj', 'Araihazar', 'Haizadi', ''),
(30, 'Narayanganj', 'Araihazar', 'Uchitpura', ''),
(31, 'Narayanganj', 'Araihazar', 'Khagkanda', ''),
(32, 'Narayanganj', 'Araihazar', 'Kalapaharia', '');

-- --------------------------------------------------------

--
-- Table structure for table `tbladmin`
--

CREATE TABLE `tbladmin` (
  `ID` int(10) NOT NULL,
  `AdminName` varchar(120) DEFAULT NULL,
  `UserName` varchar(120) DEFAULT NULL,
  `MobileNumber` bigint(10) DEFAULT NULL,
  `Email` varchar(200) DEFAULT NULL,
  `Password` varchar(200) DEFAULT NULL,
  `AdminRegdate` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `tbladmin`
--

INSERT INTO `tbladmin` (`ID`, `AdminName`, `UserName`, `MobileNumber`, `Email`, `Password`, `AdminRegdate`) VALUES
(1, 'Admin', 'admin', 8979555558, 'admin@gmail.com', '3b5b333807fc9180a7466d3259406605', '2024-01-01 04:36:52');

-- --------------------------------------------------------

--
-- Table structure for table `tblblooddonars`
--

CREATE TABLE `tblblooddonars` (
  `id` int(11) NOT NULL,
  `FullName` varchar(100) DEFAULT NULL,
  `FatherName` varchar(100) DEFAULT NULL,
  `MobileNumber` char(20) DEFAULT NULL,
  `EmailId` varchar(100) DEFAULT NULL,
  `Age` int(11) DEFAULT NULL,
  `Gender` varchar(20) DEFAULT NULL,
  `BloodGroup` varchar(20) DEFAULT NULL,
  `last_donate` date DEFAULT NULL,
  `District` varchar(100) CHARACTER SET utf8mb4 DEFAULT NULL,
  `Thana` varchar(100) CHARACTER SET utf8mb4 DEFAULT NULL,
  `UnionName` varchar(100) CHARACTER SET utf8mb4 DEFAULT NULL,
  `WardNo` varchar(100) CHARACTER SET utf8mb4 DEFAULT NULL,
  `Village` varchar(100) CHARACTER SET utf8mb4 DEFAULT NULL,
  `profile_photos` varchar(100) DEFAULT NULL,
  `status` int(1) DEFAULT NULL,
  `Password` varchar(250) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `tblblooddonars`
--

INSERT INTO `tblblooddonars` (`id`, `FullName`, `FatherName`, `MobileNumber`, `EmailId`, `Age`, `Gender`, `BloodGroup`, `last_donate`, `District`, `Thana`, `UnionName`, `WardNo`, `Village`, `profile_photos`, `status`, `Password`) VALUES
(18, 'Nayem Hasan ', 'Mojenu saddar', '0164584136', 'mdnadim1366x@gmail.com', 18, 'Male', 'B+', '2024-06-27', 'Narayanganj', 'Araihazar', 'Araiharaz Pourosobha', NULL, 'Lakhupura', '1735628699_1735209253968.jpg', 1, '$2y$10$9XL/TvEUIfRAsguiCE0BBOPJn9Lp0xjrQXH97CFXjlsr48ftQ4JFi'),
(19, 'Masud Rana', 'Kazi Md Jasim Uddin', '01924252627', 'amimasud2500@gmail.com', 28, 'Male', 'AB+', '2024-01-01', 'Narayanganj', 'Araihazar', 'Araiharaz Pourosobha', NULL, 'Lakhupura', '1735709046_Masud Gaanwala.png', 1, '$2y$10$AyIRbK/JmY3zcyviwMlj2egtFz6RhNhsHBtVOO07SOX/MkIJJCEQG'),
(20, 'Sagor Howlader', 'Nurul hoq howlader', '01814594753', 'mhsagor751@gmail.com', 22, 'Male', 'O+', '2024-12-03', 'Narayanganj', 'Araihazar', 'Araiharaz Pourosobha', NULL, '', '1735711841_Picsart_24-11-19_16-59-44-902.jpg', 1, '$2y$10$tkJp8/XhyPXMMpB5QHxYpeR8hE7Ac08uYWgt40563NN.v12Bd2RO6'),
(21, 'Md Mojammel Alam Khan', 'Md. Shah Alam Khan', '01642425353', 'piashkhan91@gmail.com', 34, 'Male', 'O+', '1991-05-16', 'Narayanganj', 'Araihazar', 'Araiharaz Pourosobha', NULL, '', '1745479248_Piash.jpg', 1, '$2y$10$dXcXyISO9wOtBWmENhX6Z.EWZB0W16EW1i0mLOnaKWgYLUpGvnvbG'),
(22, 'Shoaib Ahmed', 'Shafiqul islam', '01610567124', 'ahammed7270@gmail.com', 25, 'Male', 'O+', '2025-04-06', 'Narayanganj', 'Araihazar', 'Araiharaz Pourosobha', NULL, 'Noapara', '1746807836_profile pic.jpg', 1, '$2y$10$ne8dFLMtQCzqjXb7TMfywuEx5kTm.QjfYObL9YewQx8mOhzSxeVdC');

-- --------------------------------------------------------

--
-- Table structure for table `tblbloodgroup`
--

CREATE TABLE `tblbloodgroup` (
  `id` int(11) NOT NULL,
  `BloodGroup` varchar(20) DEFAULT NULL,
  `PostingDate` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `tblbloodgroup`
--

INSERT INTO `tblbloodgroup` (`id`, `BloodGroup`, `PostingDate`) VALUES
(1, 'A-', '2024-01-01 20:33:50'),
(2, 'AB-', '2024-01-01 20:33:50'),
(3, 'O-', '2024-01-01 20:33:50'),
(4, 'A-', '2024-01-01 20:33:50'),
(5, 'A+', '2024-01-01 20:33:50'),
(6, 'AB+', '2024-01-01 20:33:50');

-- --------------------------------------------------------

--
-- Table structure for table `tblbloodrequirer`
--

CREATE TABLE `tblbloodrequirer` (
  `ID` int(10) NOT NULL,
  `BloodDonarID` int(10) DEFAULT NULL,
  `name` varchar(250) DEFAULT NULL,
  `EmailId` varchar(250) DEFAULT NULL,
  `ContactNumber` bigint(10) DEFAULT NULL,
  `BloodRequirefor` varchar(250) DEFAULT NULL,
  `Message` mediumtext DEFAULT NULL,
  `ApplyDate` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `tblbloodrequirer`
--

INSERT INTO `tblbloodrequirer` (`ID`, `BloodDonarID`, `name`, `EmailId`, `ContactNumber`, `BloodRequirefor`, `Message`, `ApplyDate`) VALUES
(1, 6, 'CC', 'rak@gmail.com', 7894561236, 'Father', 'Please help', '2024-01-06 11:57:24'),
(2, 3, 'Mukesh', 'muk@gmail.com', 5896231478, 'Others', 'Please help', '2024-01-06 11:58:48'),
(3, 6, 'Hitesh', 'hit@gmail.com', 1236547896, 'Brother', 'do the needful', '2024-01-07 12:02:12'),
(4, 10, 'Rahul Singh', 'rahk@gmail.com', 2536251425, 'Mother', 'Please help me', '2024-01-08 01:51:52'),
(5, 11, 'Anuj Kumar', 'ak@gmail.com', 8525232102, 'Others', 'Need blood on urgent basis', '2024-01-08 01:24:18'),
(6, 14, 'Karim Khan', 'help@blood.pkmcbd.com', 1924252627, 'Mother', 'plz response me', '2024-12-26 06:12:01'),
(7, 15, 'Moyen Ali', 'moyen@gmail.com', 1924252627, 'Brother', 'demo', '2024-12-28 07:34:25'),
(8, 20, 'Md. Mojammel Alam Khan', 'piashkhan91@gmai.com', 1642425353, 'Others', '???? ???? ???? ???', '2025-03-15 07:03:13');

-- --------------------------------------------------------

--
-- Table structure for table `tblcontactusinfo`
--

CREATE TABLE `tblcontactusinfo` (
  `id` int(11) NOT NULL,
  `Address` tinytext DEFAULT NULL,
  `EmailId` varchar(255) DEFAULT NULL,
  `ContactNo` char(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `tblcontactusinfo`
--

INSERT INTO `tblcontactusinfo` (`id`, `Address`, `EmailId`, `ContactNo`) VALUES
(1, 'Folpotti Road, Araihazar', 'info@pkhbd.com', '01949750214');

-- --------------------------------------------------------

--
-- Table structure for table `tblcontactusquery`
--

CREATE TABLE `tblcontactusquery` (
  `id` int(11) NOT NULL,
  `name` varchar(100) DEFAULT NULL,
  `EmailId` varchar(120) DEFAULT NULL,
  `ContactNumber` char(11) DEFAULT NULL,
  `Message` longtext DEFAULT NULL,
  `PostingDate` timestamp NOT NULL DEFAULT current_timestamp(),
  `status` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `tblpages`
--

CREATE TABLE `tblpages` (
  `id` int(11) NOT NULL,
  `PageName` varchar(255) DEFAULT NULL,
  `type` varchar(255) NOT NULL DEFAULT '',
  `detail` longtext NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

--
-- Dumping data for table `tblpages`
--

INSERT INTO `tblpages` (`id`, `PageName`, `type`, `detail`) VALUES
(2, 'Why Become Donor', 'donor', '<span style=\"color: rgb(0, 0, 0); font-family: &quot;Open Sans&quot;, Arial, sans-serif; font-size: 14px; text-align: justify;\">At vero eos et accusamus et iusto odio dignissimos ducimus qui blanditiis praesentium voluptatum deleniti atque corrupti quos dolores et quas molestias excepturi sint occaecati cupiditate non provident, similique sunt in culpa qui officia deserunt mollitia animi, id est laborum et dolorum fuga. Et harum quidem rerum facilis est et expedita distinctio. Nam libero tempore, cum soluta nobis est eligendi optio cumque nihil impedit quo minus id quod maxime placeat facere possimus, omnis voluptas assumenda est, omnis dolor repellendus. Temporibus autem quibusdam et aut officiis debitis aut rerum necessitatibus saepe eveniet ut et voluptates repudiandae sint et molestiae non recusandae. Itaque earum rerum hic tenetur a sapiente delectus, ut aut reiciendis voluptatibus maiores alias consequatur aut perferendis doloribus asperiores repellat</span>'),
(3, 'About Us ', 'aboutus', '										<div style=\"text-align: justify;\">\"Your blood can be the lifeline someone desperately needs. A single donation can save up to three lives and spread hope to countless families. It\'s a simple act of kindness that costs nothing but makes an immeasurable difference. Be a hero—donate blood and give the gift of life today!\"</div>\r\n										');

-- --------------------------------------------------------

--
-- Table structure for table `unions`
--

CREATE TABLE `unions` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `upazila_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Table structure for table `upazilas`
--

CREATE TABLE `upazilas` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `district_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `districts`
--
ALTER TABLE `districts`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `locations`
--
ALTER TABLE `locations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbladmin`
--
ALTER TABLE `tbladmin`
  ADD PRIMARY KEY (`ID`);

--
-- Indexes for table `tblblooddonars`
--
ALTER TABLE `tblblooddonars`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `Photo` (`profile_photos`),
  ADD KEY `bgroup` (`BloodGroup`);

--
-- Indexes for table `tblbloodgroup`
--
ALTER TABLE `tblbloodgroup`
  ADD PRIMARY KEY (`id`),
  ADD KEY `BloodGroup` (`BloodGroup`),
  ADD KEY `BloodGroup_2` (`BloodGroup`);

--
-- Indexes for table `tblbloodrequirer`
--
ALTER TABLE `tblbloodrequirer`
  ADD PRIMARY KEY (`ID`),
  ADD KEY `donorid` (`BloodDonarID`);

--
-- Indexes for table `tblcontactusinfo`
--
ALTER TABLE `tblcontactusinfo`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tblcontactusquery`
--
ALTER TABLE `tblcontactusquery`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tblpages`
--
ALTER TABLE `tblpages`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `unions`
--
ALTER TABLE `unions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `upazila_id` (`upazila_id`);

--
-- Indexes for table `upazilas`
--
ALTER TABLE `upazilas`
  ADD PRIMARY KEY (`id`),
  ADD KEY `district_id` (`district_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `districts`
--
ALTER TABLE `districts`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `locations`
--
ALTER TABLE `locations`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=33;

--
-- AUTO_INCREMENT for table `tbladmin`
--
ALTER TABLE `tbladmin`
  MODIFY `ID` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `tblblooddonars`
--
ALTER TABLE `tblblooddonars`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;

--
-- AUTO_INCREMENT for table `tblbloodgroup`
--
ALTER TABLE `tblbloodgroup`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `tblbloodrequirer`
--
ALTER TABLE `tblbloodrequirer`
  MODIFY `ID` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `tblcontactusinfo`
--
ALTER TABLE `tblcontactusinfo`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `tblcontactusquery`
--
ALTER TABLE `tblcontactusquery`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `tblpages`
--
ALTER TABLE `tblpages`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;

--
-- AUTO_INCREMENT for table `unions`
--
ALTER TABLE `unions`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `upazilas`
--
ALTER TABLE `upazilas`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `unions`
--
ALTER TABLE `unions`
  ADD CONSTRAINT `unions_ibfk_1` FOREIGN KEY (`upazila_id`) REFERENCES `upazilas` (`id`);

--
-- Constraints for table `upazilas`
--
ALTER TABLE `upazilas`
  ADD CONSTRAINT `upazilas_ibfk_1` FOREIGN KEY (`district_id`) REFERENCES `districts` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
