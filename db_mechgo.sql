-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3307
-- Generation Time: Nov 18, 2025 at 06:11 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `db_mechgo`
--

-- --------------------------------------------------------

--
-- Table structure for table `tbl_admin`
--

CREATE TABLE `tbl_admin` (
  `admin_id` int(11) NOT NULL,
  `admin_name` varchar(30) NOT NULL,
  `admin_email` varchar(30) NOT NULL,
  `admin_password` varchar(30) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_admin`
--

INSERT INTO `tbl_admin` (`admin_id`, `admin_name`, `admin_email`, `admin_password`) VALUES
(1, 'admin', 'admin@gmail.com', '1234');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_complaint`
--

CREATE TABLE `tbl_complaint` (
  `complaint_id` int(11) NOT NULL,
  `complaint_content` varchar(300) NOT NULL,
  `complaint_date` varchar(11) NOT NULL,
  `complaint_reply` varchar(300) NOT NULL,
  `complaint_status` int(11) NOT NULL DEFAULT 0,
  `user_id` int(11) NOT NULL,
  `mechanicshop_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_complaint`
--

INSERT INTO `tbl_complaint` (`complaint_id`, `complaint_content`, `complaint_date`, `complaint_reply`, `complaint_status`, `user_id`, `mechanicshop_id`) VALUES
(9, 'The mechanic was half an hour late.', '2025-10-11', 'Sorry for your inconvenience sir.', 1, 4, 13);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_district`
--

CREATE TABLE `tbl_district` (
  `district_id` int(11) NOT NULL,
  `district_name` varchar(30) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_district`
--

INSERT INTO `tbl_district` (`district_id`, `district_name`) VALUES
(20, 'Thiruvananthapuram'),
(21, 'Kollam'),
(22, 'Pathanamthitta'),
(23, 'Alappuzha'),
(24, 'Kottayam'),
(25, 'Idukki'),
(26, 'Ernakulam'),
(27, 'Thrissur'),
(28, 'Palakkad'),
(29, 'Malappuram'),
(30, 'Kozhikode'),
(31, 'Wayanad'),
(32, 'Kannur'),
(33, 'Kasaragod');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_mechanicshop`
--

CREATE TABLE `tbl_mechanicshop` (
  `mechshop_id` int(11) NOT NULL,
  `mechshop_name` varchar(30) NOT NULL,
  `mechshop_email` varchar(30) NOT NULL,
  `mechshop_contact` varchar(30) NOT NULL,
  `mechshop_address` varchar(30) NOT NULL,
  `mechshop_logo` varchar(30) NOT NULL,
  `mechshop_license` varchar(30) NOT NULL,
  `mechshop_status` int(11) NOT NULL DEFAULT 0,
  `mechshop_password` varchar(30) NOT NULL,
  `place_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_mechanicshop`
--

INSERT INTO `tbl_mechanicshop` (`mechshop_id`, `mechshop_name`, `mechshop_email`, `mechshop_contact`, `mechshop_address`, `mechshop_logo`, `mechshop_license`, `mechshop_status`, `mechshop_password`, `place_id`) VALUES
(13, 'Coolihans Garage', 'coolihans@gmail.com', '7646392315', 'bldg no.5', 'attachment_78103619.png', 'images.jpeg', 1, 'Aa123456', 12),
(15, 'Frankies Classic Garage', 'frankie@gmail.com', '9121937824', 'bldg no.11', 'frankies.JPG', 'license.jpeg', 1, 'Aa123456', 13),
(16, 'Monkey Garage', 'Monkey@gmail.com', '8677576211', 'bldg no.24', 'monkey.jpg', 'license.jpeg', 1, 'Aa123456', 14),
(17, 'Lowrider Custom Garage', 'lowrider@gamil.com', '7658028638', 'bldg no.33', 'Lowrider.JPG', 'license.jpeg', 1, 'Aa123456', 15),
(18, 'Coors banquet', 'coors@gmail.com', '8563860385', 'bldg no.4', 'coors.jpg', 'license.jpeg', 1, 'Aa123456', 16),
(19, 'Jimmys Garage', 'jimmy@gmail.com', '7731429823', 'bldg no.12', 'jimmy.JPG', 'license.jpeg', 1, 'Aa123456', 17),
(20, 'Maulstar', 'maulstar@gmail.com', '9400870368', 'bldg no.25', 'maulstar.jpg', 'license.jpeg', 1, 'Aa123456', 18),
(21, 'Roadster Classic Garage', 'roadster@gmail.com', '8121810327', 'bldg no.36', 'Roadster.JPG', 'license.jpeg', 1, 'Aa123456', 19),
(22, 'Smokeys Diesel Garage', 'smokey@gmail.com', '7425156497', 'bldg no.2', 'smokey.jpg', 'license.jpeg', 1, 'Aa123456', 20),
(23, 'Hamiltons Classic Garage', 'hamilton@gmail.com', '9194885239', 'bldg no.7', 'hamilton.JPG', 'license.jpeg', 1, 'Aa123456', 21),
(24, 'Remis Garage', 'remis@gmail.com', '8615037061', 'bldg no.88', 'remis.jpg', 'license.jpeg', 1, 'Aa123456', 22),
(25, 'Browns Custom Garage', 'brown@gmail.com', '7619764717', 'bldg no.13', 'browns.JPG', 'license.jpeg', 1, 'Aa123456', 23),
(26, 'Paulies Garage', 'paulies@gmail.com', '7256855224', 'bldg no.22', 'paulies.jpg', 'license.jpeg', 1, 'Aa123456', 24),
(27, 'Retrostar Garage', 'retrostar@gmail.com', '8281746440', 'bldg no.14', 'Retrostar.JPG', 'license.jpeg', 1, 'Aa123456', 25),
(28, 'Coldiron Customs', 'coldiron@gmail.com', '9197913666', 'bldg no.369', 'Coldiron.jpg', 'license.jpeg', 1, 'Aa123456', 26),
(29, 'Lonestar Custom Garage', 'lonestar@gmail.com', '7430792026', 'bldg no.26', 'lonestar.JPG', 'license.jpeg', 1, 'Aa123456', 27),
(30, 'Oldschool Garage', 'oldschool@gmail.com', '7072460588', 'bldg no.15', 'oldschool.jpg', 'license.jpeg', 1, 'Aa123456', 28),
(31, 'Jacksons Custom Garage', 'jacksons@gmail.com', '7072460588', 'bldg no.6', 'jacksons.JPG', 'license.jpeg', 1, 'Aa123456', 29),
(32, 'Octane Garage', 'octane@gmail.com', '7329472070', 'bldg no.10', 'octane.jpg', 'license.jpeg', 1, 'Aa123456', 30),
(33, 'Hotrod Garage', 'hotrod@gmail.com', '8879935646', 'bldg no.22', 'Hotrod.jpg', 'license.jpeg', 1, 'Aa123456', 31),
(34, 'Muscle Garage', 'muscle@gamil.com', '9767879347', 'bldg no.44', 'muscle.jpg', 'license.jpeg', 1, 'Aa123456', 32),
(35, 'Marks Classic Garage ', 'mark@gmail.com', '8783567707', 'bldg no.55', 'marks.jpg', 'license.jpeg', 1, 'Aa123456', 33),
(36, 'Mice and Motors Garage', 'micemotors@gmail.com', '8533684481', 'bldg no.21', 'mice&motors.jpg', 'license.jpeg', 1, 'Aa123456', 34),
(37, 'Matthews Garage', 'matthews@gmail.com', '9070864846', 'bldg no.7', 'mathews.JPG', 'license.jpeg', 1, 'Aa123456', 35),
(38, 'FullGas Garage', 'fullgas@gmail.com', '8169732026', 'bldg no.17', 'fullgas.jpg', 'license.jpeg', 1, 'Aa123456', 36),
(39, 'Jasons Motor Garage', 'jasons@gmail.com', '7889064244', 'bldg no.8', 'jason.jpg', 'license.jpeg', 1, 'Aa123456', 37),
(40, 'Hthree Custom Garage', 'Hthree@gmail.com', '9972896802', 'bldg no.45', 'hthree.jpg', 'license.jpeg', 1, 'Aa123456', 38),
(41, 'Vision Garage', 'vision@gmail.com', '7124749757', 'bldg no.66', 'vision.JPG', 'license.jpeg', 1, 'Aa123456', 39);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_place`
--

CREATE TABLE `tbl_place` (
  `place_id` int(11) NOT NULL,
  `place_name` varchar(30) NOT NULL,
  `district_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_place`
--

INSERT INTO `tbl_place` (`place_id`, `place_name`, `district_id`) VALUES
(12, 'Neyyattinkara', 20),
(13, 'Attingal', 20),
(14, 'Paravur', 21),
(15, 'Punalur', 21),
(16, 'Adoor', 22),
(17, 'Thiruvalla', 22),
(18, 'Kayamkulam', 23),
(19, 'Cherthala', 23),
(20, 'Changanassery', 24),
(21, 'Pala', 24),
(22, 'Thodupuzha', 25),
(23, 'Kattappana', 25),
(24, 'Kothamangalam', 26),
(25, 'Aluva', 26),
(26, 'Kodungallur', 27),
(27, 'wadakkanchery', 27),
(28, 'Ottapalam', 28),
(29, 'Edappal', 28),
(30, 'Tirur', 29),
(31, 'Perinthalmanna', 29),
(32, 'Vatakara', 30),
(33, 'Koyilandy', 30),
(34, 'Kalpetta', 31),
(35, 'Sultan Bathery', 31),
(36, 'Thalassery', 32),
(37, 'Payyanur', 32),
(38, 'Kanhangad', 33),
(39, 'Nileshwar', 33);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_rating`
--

CREATE TABLE `tbl_rating` (
  `rating_id` int(11) NOT NULL,
  `rating_comment` varchar(300) NOT NULL,
  `rating_value` int(11) NOT NULL,
  `rating_date` varchar(30) NOT NULL,
  `user_id` int(11) NOT NULL,
  `mechanicshop_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_rating`
--

INSERT INTO `tbl_rating` (`rating_id`, `rating_comment`, `rating_value`, `rating_date`, `user_id`, `mechanicshop_id`) VALUES
(6, 'good service', 3, '2025-10-11 20:02:26', 4, 13),
(7, 'good service', 4, '2025-10-11 20:02:35', 4, 13),
(8, 'good service', 5, '2025-10-11 20:02:43', 4, 13),
(10, 'good service', 2, '2025-10-11 20:03:08', 4, 13),
(11, 'good service', 4, '2025-10-11 20:03:12', 4, 13),
(12, 'good service', 3, '2025-10-11 20:03:17', 4, 13),
(13, 'good service', 4, '2025-10-11 20:03:24', 4, 13),
(14, 'good service', 4, '2025-10-11 20:03:33', 4, 13);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_request`
--

CREATE TABLE `tbl_request` (
  `req_id` int(11) NOT NULL,
  `req_date` varchar(30) NOT NULL,
  `req_status` int(11) NOT NULL DEFAULT 0,
  `req_content` varchar(300) NOT NULL,
  `user_id` int(11) NOT NULL,
  `vehicletype_id` int(11) NOT NULL,
  `mechanicshop_id` int(11) NOT NULL,
  `req_amount` varchar(30) NOT NULL,
  `staff_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_request`
--

INSERT INTO `tbl_request` (`req_id`, `req_date`, `req_status`, `req_content`, `user_id`, `vehicletype_id`, `mechanicshop_id`, `req_amount`, `staff_id`) VALUES
(18, '2025-10-11', 6, 'My vehicle has broken down. ', 4, 3, 13, '450', 8),
(19, '2025-10-11', 1, 'My vehicle is having engine issues', 5, 6, 13, '', 9),
(20, '2025-10-11', 0, 'Punctured tire', 6, 7, 13, '', 0);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_staff`
--

CREATE TABLE `tbl_staff` (
  `staff_id` int(11) NOT NULL,
  `staff_name` varchar(30) NOT NULL,
  `staff_email` varchar(30) NOT NULL,
  `staff_contact` varchar(30) NOT NULL,
  `staff_photo` varchar(600) NOT NULL,
  `staff_password` varchar(30) NOT NULL,
  `mechshop_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_staff`
--

INSERT INTO `tbl_staff` (`staff_id`, `staff_name`, `staff_email`, `staff_contact`, `staff_photo`, `staff_password`, `mechshop_id`) VALUES
(8, 'Aarav Sharma', 'AaravSharma@gmail.com', '7990836351', 'ereh1.jfif', 'Aa123456', 13),
(9, 'Mohammed Arif', 'MohammedArif@gmail.com', '6120559160', 'ereh.jfif', 'Aa123456', 13),
(10, 'Neel DSouza', 'NeelDSouza@gmail.com', '7966121057', 'ereh.jfif', 'Aa123456', 15),
(11, 'Rohan Iyer', 'RohanIyer@gmail.com', '8586568536', 'ereh1.jfif', 'Aa123456', 15),
(12, 'Aditya Verma', 'AdityaVerma@gmail.com', '9542609427', 'ereh.jfif', 'Aa123456', 16),
(13, 'Salman Khan', 'SalmanKhan@gmail.com', '9093977203', 'ereh1.jfif', 'Aa123456', 16),
(14, 'Ashwin Menon', 'AshwinMenon@gmail.com', '7468230159', 'ereh.jfif', 'Aa123456', 17),
(15, 'Daniel Mathew', 'DanielMathew@gmail.com', '8731045268', 'ereh1.jfif', 'Aa123456', 17),
(16, 'Rajat Kumar', 'RajatKumar@gmail.com', '9621304875', 'ereh.jfif', 'Aa123456', 18),
(17, 'Imran Sheikh', 'ImranSheikh@gmail.com', '7892056143', 'ereh1.jfif', 'Aa123456', 18),
(18, 'Joseph Fernandes', 'JosephFernandes@gmail.com', '6789123054', 'ereh.jfif', 'Aa123456', 19),
(19, 'Pranav Nair', 'PranavNair@gmail.com', '9407621583', 'ereh1.jfif', 'Aa123456', 19),
(20, 'Faiz Rahman', 'FaizRahman@gmail.com', '8334679021', 'ereh.jfif', 'Aa123456', 20),
(21, 'Vikram Reddy', 'VikramReddy@gmail.com', '7721954068', 'ereh1.jfif', 'Aa123456', 20),
(22, 'Arjun Patil', 'ArjunPatil@gmail.com', '6994123085', 'ereh.jfif', 'Aa123456', 21),
(23, 'Nabeel Ansari', 'NabeelAnsari@gmail.com', '8043759216', 'ereh1.jfif', 'Aa123456', 21),
(24, 'Roshan Thomas', 'RoshanThomas@gmail.com', '9215063874', 'ereh.jfif', 'Aa123456', 22),
(25, 'Harsh Raj', 'HarshRaj@gmail.com', '7620481953', 'ereh1.jfif', 'Aa123456', 22),
(26, 'Ayaan Ali', 'AyaanAli@gmail.com', '8902347165', 'ereh.jfif', 'Aa123456', 23),
(27, 'Rahul Chatterjee', 'RahulChatterjee@gmail.com', '9813762045', 'ereh1.jfif', 'Aa123456', 23),
(28, 'Zaid Khan', 'ZaidKhan@gmail.com', '7489150362', 'ereh.jfif', 'Aa123456', 24),
(29, 'Naveen Das', 'NaveenDas@gmail.com', '8320794516', 'ereh1.jfif', 'Aa123456', 24),
(30, 'Sameer Malik', 'SameerMalik@gmail.com', '9034621875', '', 'Aa123456', 25),
(31, 'Noel John', 'NoelJohn@gmail.com', '7612059834', '', 'Aa123456', 25),
(32, 'Rakesh Pillai', 'RakeshPillai@gmail.com', '9743105286', '', 'Aa123456', 26),
(33, 'Yusuf Ahmed', 'YusufAhmed@gmail.com', '8806712349', '', 'Aa123456', 26),
(34, 'Deepak Mehta', 'DeepakMehta@gmail.com', '7910456820', '', 'Aa123456', 27),
(35, 'Shane DCosta', 'ShaneDCosta@gmail.com', '7009284135', '', 'Aa123456', 28),
(36, 'Aisha Begum', 'AishaBegum@gmail.com', '8671023945', '', 'Aa123456', 28),
(37, 'Priya Nair', 'PriyaNair@gmail.com', '9427806135', '', 'Aa123456', 29),
(38, 'Maria DSouza', 'MariaDSouza@gmail.com', '7834906152', '', 'Aa123456', 29),
(39, 'Fatima Khan', 'FatimaKhan@gmail.com', '6983175042', '', 'Aa123456', 30),
(40, 'Sneha Iyer', 'SnehaIyer@gmail.com', '8210697345', '', 'Aa123456', 30),
(41, 'Grace Fernandes', 'GraceFernandes@gmail.com', '9072541836', '', 'Aa123456', 31),
(42, 'Zoya Rahman', 'ZoyaRahman@gmail.com', '7613094820', '', 'Aa123456', 31),
(43, 'Kavya Sharma', 'KavyaSharma@gmail.com', '8321905764', '', 'Aa123456', 32),
(44, 'Rukhsar Ahmed', 'RukhsarAhmed@gmail.com', '7896012347', '', 'Aa123456', 32),
(45, 'Ananya Reddy', 'AnanyaReddy@gmail.com', '9234081756', '', 'Aa123456', 33),
(46, 'Nisha Joseph', 'NishaJoseph@gmail.com', '8705231964', '', 'Aa123456', 33),
(47, 'Noor Fatima', 'NoorFatima@gmail.com', '9402837165', '', 'Aa123456', 34),
(48, 'Divya Menon', 'DivyaMenon@gmail.com', '7618402953', '', 'Aa123456', 34),
(49, 'Leena George', 'LeenaGeorge@gmail.com', '9824016573', '', 'Aa123456', 35),
(50, 'Sana Qureshi', 'SanaQureshi@gmail.com', '7703948152', '', 'Aa123456', 35),
(51, 'Meera Varma', 'MeeraVarma@gmail.com', '8129654307', '', 'Aa123456', 36),
(52, 'Christina Thomas', 'ChristinaThomas@gmail.com', '9042716835', '', 'Aa123456', 36),
(53, 'Hina Parveen', 'HinaParveen@gmail.com', '7413058926', '', 'Aa123456', 37),
(54, 'Aditi Raj', 'AditiRaj@gmail.com', '8610943725', '', 'Aa123456', 37),
(55, 'Rebecca Mathew', 'RebeccaMathew@gmail.com', '7932056814', '', 'Aa123456', 38),
(56, 'Farah Shaikh', 'FarahShaikh@gmail.com', '9804637152', '', 'Aa123456', 38),
(57, 'Tanvi Pillai', 'TanviPillai@gmail.com', '7689051243', '', 'Aa123456', 39),
(58, 'Sarah John', 'SarahJohn@gmail.com', '9406712835', '', 'Aa123456', 39),
(59, 'Iqra Hussain', 'IqraHussain@gmail.com', '8773204951', '', 'Aa123456', 40),
(60, 'Shruti Patel', 'ShrutiPatel@gmail.com', '7029481356', '', 'Aa123456', 40),
(61, 'Nida Khan', 'NidaKhan@gmail.com', '8325740916', '', 'Aa123456', 41),
(62, 'Reena Kurian', 'ReenaKurian@gmail.com', '7601943285', '', 'Aa123456', 41),
(63, 'Simran Kapoor', 'SimranKapoor@gmail.com', '9013752468', '', 'Aa123456', 27);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_user`
--

CREATE TABLE `tbl_user` (
  `user_id` int(11) NOT NULL,
  `user_name` varchar(30) NOT NULL,
  `user_email` varchar(30) NOT NULL,
  `user_contact` varchar(30) NOT NULL,
  `user_photo` varchar(30) NOT NULL,
  `user_password` varchar(30) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_user`
--

INSERT INTO `tbl_user` (`user_id`, `user_name`, `user_email`, `user_contact`, `user_photo`, `user_password`) VALUES
(4, 'Aman Yousef', 'aman@gmail.com', '9207350565', 'download3.jfif', 'Aa123456'),
(5, 'Muhamed Kalfan', 'kalfan@gmail.com', '8730824843', 'profile3.jfif', 'Aa123456'),
(6, 'Sreehari P', 'sreehari@gmail.com', '9282094959', 'profile1.jfif', 'Aa123456'),
(7, 'Genesis Peter', 'genesis@gmail.com', '7817728852', 'download1.jfif', 'Aa123456'),
(8, 'Shen Varghese', 'shen@gmail.com', '7729576153', 'profile2.jfif', 'Aa123456');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_vehicletype`
--

CREATE TABLE `tbl_vehicletype` (
  `vehicle_id` int(11) NOT NULL,
  `vehicle_name` varchar(30) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_vehicletype`
--

INSERT INTO `tbl_vehicletype` (`vehicle_id`, `vehicle_name`) VALUES
(2, 'Bike'),
(3, 'Car'),
(6, 'Van'),
(7, 'Bus'),
(8, 'Jeep'),
(22, 'Truck');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `tbl_admin`
--
ALTER TABLE `tbl_admin`
  ADD PRIMARY KEY (`admin_id`);

--
-- Indexes for table `tbl_complaint`
--
ALTER TABLE `tbl_complaint`
  ADD PRIMARY KEY (`complaint_id`);

--
-- Indexes for table `tbl_district`
--
ALTER TABLE `tbl_district`
  ADD PRIMARY KEY (`district_id`);

--
-- Indexes for table `tbl_mechanicshop`
--
ALTER TABLE `tbl_mechanicshop`
  ADD PRIMARY KEY (`mechshop_id`);

--
-- Indexes for table `tbl_place`
--
ALTER TABLE `tbl_place`
  ADD PRIMARY KEY (`place_id`);

--
-- Indexes for table `tbl_rating`
--
ALTER TABLE `tbl_rating`
  ADD PRIMARY KEY (`rating_id`);

--
-- Indexes for table `tbl_request`
--
ALTER TABLE `tbl_request`
  ADD PRIMARY KEY (`req_id`);

--
-- Indexes for table `tbl_staff`
--
ALTER TABLE `tbl_staff`
  ADD PRIMARY KEY (`staff_id`);

--
-- Indexes for table `tbl_user`
--
ALTER TABLE `tbl_user`
  ADD PRIMARY KEY (`user_id`);

--
-- Indexes for table `tbl_vehicletype`
--
ALTER TABLE `tbl_vehicletype`
  ADD PRIMARY KEY (`vehicle_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `tbl_admin`
--
ALTER TABLE `tbl_admin`
  MODIFY `admin_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `tbl_complaint`
--
ALTER TABLE `tbl_complaint`
  MODIFY `complaint_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `tbl_district`
--
ALTER TABLE `tbl_district`
  MODIFY `district_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=34;

--
-- AUTO_INCREMENT for table `tbl_mechanicshop`
--
ALTER TABLE `tbl_mechanicshop`
  MODIFY `mechshop_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=42;

--
-- AUTO_INCREMENT for table `tbl_place`
--
ALTER TABLE `tbl_place`
  MODIFY `place_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=40;

--
-- AUTO_INCREMENT for table `tbl_rating`
--
ALTER TABLE `tbl_rating`
  MODIFY `rating_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `tbl_request`
--
ALTER TABLE `tbl_request`
  MODIFY `req_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=27;

--
-- AUTO_INCREMENT for table `tbl_staff`
--
ALTER TABLE `tbl_staff`
  MODIFY `staff_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=64;

--
-- AUTO_INCREMENT for table `tbl_user`
--
ALTER TABLE `tbl_user`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `tbl_vehicletype`
--
ALTER TABLE `tbl_vehicletype`
  MODIFY `vehicle_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
