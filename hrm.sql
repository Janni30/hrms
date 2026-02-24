-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Nov 13, 2024 at 12:47 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `hrm`
--

-- --------------------------------------------------------

--
-- Table structure for table `absen`
--

CREATE TABLE `absen` (
  `id` int(11) NOT NULL,
  `eid` varchar(20) NOT NULL,
  `absen` varchar(30) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `id` int(11) NOT NULL,
  `user` varchar(50) NOT NULL,
  `pass` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`id`, `user`, `pass`) VALUES
(1, 'admin', 'Admin@#2024');

-- --------------------------------------------------------

--
-- Table structure for table `att`
--

CREATE TABLE `att` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `jt` varchar(50) NOT NULL,
  `tdate` date NOT NULL,
  `status` varchar(50) NOT NULL,
  `active` time NOT NULL,
  `break` time NOT NULL,
  `login` time NOT NULL,
  `logout` time NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `att`
--

INSERT INTO `att` (`id`, `username`, `jt`, `tdate`, `status`, `active`, `break`, `login`, `logout`) VALUES
(15, 'BSI2344', 'Part Time', '2024-10-08', 'present', '00:05:00', '02:03:00', '13:41:00', '21:40:00'),
(16, 'BSI2345', 'Part Time', '2024-10-08', 'halfday', '02:15:00', '02:00:00', '13:49:00', '16:04:00'),
(17, 'BSI2345', 'Part Time', '2024-10-09', 'absent', '04:24:00', '04:00:00', '10:52:00', '16:06:00'),
(18, 'BSI2344', 'Part Time', '2024-10-09', 'fullday', '07:46:00', '02:00:00', '14:45:00', '15:34:00'),
(19, 'BSI2345', 'Part Time', '2024-10-10', 'present', '00:00:00', '00:00:00', '10:51:00', '00:00:00'),
(20, 'BSI2344', 'Part Time', '2024-10-13', 'fullday', '06:02:00', '02:00:00', '19:42:00', '23:44:00'),
(21, 'BSI2345', 'Part Time', '2024-10-14', 'present', '00:00:00', '00:00:00', '10:39:00', '00:00:00'),
(22, 'BSI2307', 'Full Time', '2024-10-14', 'halfday', '02:56:00', '00:00:00', '13:12:00', '16:08:00'),
(23, 'BSI2345', 'Part Time', '2024-10-15', 'present', '00:45:00', '04:00:00', '10:36:00', '10:47:00'),
(24, 'BSI2344', 'Part Time', '2024-10-15', 'absent', '00:48:00', '02:00:00', '20:54:00', '20:54:00'),
(25, 'BSI2345', 'Part Time', '2024-10-16', 'fullday', '06:46:00', '02:00:00', '10:32:00', '16:13:00'),
(26, 'BSI2344', 'Part Time', '2024-10-16', 'absent', '00:15:00', '04:00:00', '21:31:00', '21:46:00'),
(27, 'BSI2345', 'Part Time', '2024-10-17', 'fullday', '05:01:00', '02:00:00', '12:24:00', '15:28:00'),
(28, 'BSI2344', 'Part Time', '2024-10-17', 'fullday', '07:06:00', '02:00:00', '15:28:00', '16:20:00'),
(29, 'BSI2345', 'Part Time', '2024-10-18', 'fullday', '06:41:00', '02:00:00', '13:00:00', '17:08:00'),
(30, 'BSI2344', 'Part Time', '2024-10-20', 'halfday', '14:32:00', '06:05:00', '18:22:00', '23:11:00'),
(31, 'BSI2346', '', '2024-10-20', 'absent', '02:08:00', '02:04:00', '19:32:00', '19:46:00'),
(32, 'BSI2307', 'Full Time', '2024-10-20', 'absent', '00:03:00', '00:03:00', '19:47:00', '19:57:00'),
(33, 'BSI2345', 'Part Time', '2024-10-21', 'fullday', '05:22:00', '02:00:00', '10:13:00', '15:36:00'),
(34, 'BSI2345', 'Part Time', '2024-10-23', 'absent', '02:00:00', '02:00:00', '11:45:00', '11:45:00'),
(35, 'BSI2344', 'Part Time', '2024-10-23', 'present', '02:00:00', '02:00:00', '11:45:00', '11:46:00'),
(36, 'BSI2344', 'Part Time', '2024-11-04', 'present', '00:37:00', '01:00:00', '12:23:00', '12:23:00'),
(37, 'BSI2344', 'Part Time', '2024-11-05', 'fullday', '07:40:00', '01:00:00', '13:30:00', '16:48:00'),
(38, 'BSI2344', 'Part Time', '2024-11-06', 'fullday', '08:06:00', '01:00:00', '12:40:00', '16:22:00'),
(39, 'BSI2344', 'Part Time', '2024-11-13', 'present', '08:38:00', '02:00:00', '16:49:00', '17:12:00');

-- --------------------------------------------------------

--
-- Table structure for table `bank_details`
--

CREATE TABLE `bank_details` (
  `id` int(11) NOT NULL,
  `eid` varchar(20) NOT NULL,
  `name` varchar(50) NOT NULL,
  `cstart` date NOT NULL,
  `cend` date NOT NULL,
  `bname` varchar(50) NOT NULL,
  `accno` varchar(50) NOT NULL,
  `ifsc` varchar(50) NOT NULL,
  `pan` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `bank_details`
--

INSERT INTO `bank_details` (`id`, `eid`, `name`, `cstart`, `cend`, `bname`, `accno`, `ifsc`, `pan`) VALUES
(1, 'BSI2323', 'Umara Bi A', '0000-00-00', '0000-00-00', 'KOTAK MAHINDRA BANK', '3845030423', 'KKBK0008655', 'DJIPA3043P'),
(3, 'BSI2343', 'Ruban Raj R', '0000-00-00', '0000-00-00', 'Kotak Mahindra Bank', '5448237445', 'KKBK0000491', 'BPQPR8325P'),
(5, 'BSI2345', 'Janani Priya', '2024-10-17', '2024-10-15', 'IOB', '3456790999', 'dgt5677', 'ABCD1234'),
(6, 'BSI2346', 'Jothika Selvaraj', '0000-00-00', '0000-00-00', '', '', '', ''),
(7, 'BSI2322', 'Arthi Priya C', '0000-00-00', '0000-00-00', 'KOTAK MAHINDRA BANK', '7648826399', 'KKBK0008655', 'BYCPA7390A'),
(8, 'BSI2344', 'Jeevitha Ranjani M C', '2024-10-17', '2024-10-19', 'IOB', '001101000035944', 'IOBA0000066', 'ABCD1234'),
(9, 'BSI2307', 'Ansalin Sagar', '0000-00-00', '0000-00-00', '', '', '', ''),
(14, 'BSI2305', 'Gowthaman M', '0000-00-00', '0000-00-00', 'Indian Overseas Bank', '006601000035944', 'IOBA0000066', ''),
(15, 'BSI2342', 'Abinesh H', '0000-00-00', '0000-00-00', '', '', '', ''),
(17, 'BSI2336', 'Vaishakh S', '0000-00-00', '0000-00-00', '', '', '', ''),
(18, 'BSI2332', 'Nickkilda James', '0000-00-00', '0000-00-00', '', '', '', '');

-- --------------------------------------------------------

--
-- Table structure for table `basic_salary_info`
--

CREATE TABLE `basic_salary_info` (
  `id` int(11) NOT NULL,
  `eid` varchar(20) NOT NULL,
  `name` varchar(50) NOT NULL,
  `basis` varchar(50) NOT NULL,
  `amt` varchar(50) NOT NULL,
  `type` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `basic_salary_info`
--

INSERT INTO `basic_salary_info` (`id`, `eid`, `name`, `basis`, `amt`, `type`) VALUES
(1, 'BSI2323', 'Umara Bi A', '', '', ''),
(3, 'BSI2343', 'Ruban Raj R', '', '', ''),
(5, 'BSI2345', 'Janani Priya', '', '', ''),
(6, 'BSI2346', 'Jothika Selvaraj', '', '', ''),
(7, 'BSI2322', 'Arthi Priya C', '', '', ''),
(8, 'BSI2344', 'Jeevitha Ranjani M C', '', '', ''),
(14, 'BSI2305', 'Gowthaman M', '', '', ''),
(15, 'BSI2342', 'Abinesh H', '', '', ''),
(17, 'BSI2336', 'Vaishakh S', '', '', ''),
(18, 'BSI2332', 'Nickkilda James', '', '', '');

-- --------------------------------------------------------

--
-- Table structure for table `compliance`
--

CREATE TABLE `compliance` (
  `id` int(50) NOT NULL,
  `name` varchar(50) NOT NULL,
  `eid` int(50) NOT NULL,
  `date` date NOT NULL,
  `description` varchar(500) NOT NULL,
  `quries` varchar(500) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `dept`
--

CREATE TABLE `dept` (
  `id` int(11) NOT NULL,
  `des` varchar(20) NOT NULL,
  `dept` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `dept`
--

INSERT INTO `dept` (`id`, `des`, `dept`) VALUES
(1, 'Full Stack Developer', 'IT Team'),
(2, 'Front-End Developer', 'IT Team'),
(3, 'Back-End Developer', 'IT Team'),
(4, 'Digital Marketing', 'IT Team'),
(5, 'SEO Expert', 'IT Team'),
(6, 'Graphic Designer', 'IT Team'),
(7, 'UI/UX Designer', 'IT Team'),
(8, 'App Developer', 'IT Team'),
(9, ' HR Generalist', 'HR'),
(10, 'HR Manager', 'HR'),
(11, 'HR Assistant', 'HR'),
(12, 'Admin', 'Admin'),
(13, 'Tele-Caller', 'BDE'),
(14, 'Team Lead', 'IT Team'),
(15, 'Team Lead', 'AT&T'),
(16, 'Jr. Process Associat', 'AT&T'),
(18, 'Jr. Process Associat', 'AT&T'),
(20, 'UI/UX Design', 'IT Team');

-- --------------------------------------------------------

--
-- Table structure for table `docum`
--

CREATE TABLE `docum` (
  `id` int(100) NOT NULL,
  `eid` varchar(200) NOT NULL,
  `ename` varchar(200) NOT NULL,
  `image` varchar(255) NOT NULL,
  `aadhar_image` varchar(255) NOT NULL,
  `pan_image` varchar(255) NOT NULL,
  `bank_pass` varchar(255) NOT NULL,
  `marksheet` varchar(255) NOT NULL,
  `upload_on` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `status` enum('1','0') NOT NULL,
  `pdf_path` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `documents`
--

CREATE TABLE `documents` (
  `id` int(11) NOT NULL,
  `eid` varchar(255) NOT NULL,
  `ename` varchar(255) NOT NULL,
  `filename` varchar(255) NOT NULL,
  `filedata` longblob NOT NULL,
  `time_stamp` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `documents`
--

INSERT INTO `documents` (`id`, `eid`, `ename`, `filename`, `filedata`, `time_stamp`) VALUES
(120, 'BSI2344', 'Jeevitha Ranjani M C', 'Employee_Data_Security (2).pdf', 0x255044462d312e330a332030206f626a0a3c3c2f54797065202f506167650a2f506172656e742031203020520a2f5265736f75726365732032203020520a2f436f6e74656e74732034203020523e3e0a656e646f626a0a342030206f626a0a3c3c2f46696c746572202f466c6174654465636f6465202f4c656e677468203333363e3e0a73747265616d0a789c7d92cb4ec3301045f7fd8a59c282a9c7891f6109b442482044c20758c485a034a9f250d5bfc779a9a569bd8ae478ceb9331e0e2f0b8642c17ef190c0724d401219836403aba43be24ca260a0a2b0bb95a470b3daeef2f2602d3c99c6406cbfda2a6b0eb790fc8e25cb3507e2470ad718085042a2164021a10ae06e38ac2cc4e04a02428a400511b241f259dbaa305b7b3f714931647aa2701d6028ff51268dfbb8bc5e0db1ee5fa7793775bd2fab74a619281e0d6348fe6ea4e618e85ef3669aac2c4ceee634330da00b26075c22c531e2a7a4e7ac48db09315c5c968a50933f8a08910d1d7fd83cfb7661ce738c147f8e23c6c5c84c711624ec6bbd41b84019f58457e3d6c6e41037a669eb599c8175fd012409247fd75c225218845c273bbbb54503e506e25dd9d6b3d51a89d795424b54caaf9451bff7dd9b97d8b91e7fb23cadec6cde23cc3bef131a4de57fc872d7d70a656e6473747265616d0a656e646f626a0a312030206f626a0a3c3c2f54797065202f50616765730a2f4b696473205b3320302052205d0a2f436f756e7420310a2f4d65646961426f78205b302030203539352e3238203834312e38395d0a3e3e0a656e646f626a0a352030206f626a0a3c3c2f46696c746572202f466c6174654465636f6465202f4c656e677468203336343e3e0a73747265616d0a789c5d52cb6e833010bcf3153ea687084c1a82258444499038f4a1d27e5c308125452a061972e0efbbbb76d2aa4858e3b16776566b3f2f8fa5ee17e1bf99b1a960115daf5b03f378350d88335c5c7aedc950b47db3b81dafcd504f9e8fe26a9d17184add8d5e92f8ef78362f66159bac1dcff0e0f9afa605d3eb8bd87ce615eeabeb347dc35c307a118197a6a2850e7d9eebe9a51e40f82cdb962d9ef7cbba45cdef8d8f750211f25eda2ccdd8c23cd50d985a5fc04b8220154951a41ee8f6df596415e7eeefd543814b805fea257184383ee0120621114a5c2256211332266247c4a325725c2248a2ac44ee90c85c5c7d32454c316e05a5ba0568be6a83e5029665e413bb5c2219612a1248ac8bd8d53a11dedb6411e198ee843963c5fc8e5bc8581b317eb2bc5c229c33bf67cf13e3c391f23b4fe295f53c725fec292def3c2561e7493995f3a4b695f3a49caab03876dd73b7340e7a30f73937576370c4fcaa78b634d55ec3fde14de3442afa7f5c307f0db6a90a656e6473747265616d0a656e646f626a0a362030206f626a0a3c3c2f54797065202f466f6e740a2f42617365466f6e74202f48656c7665746963612d426f6c640a2f53756274797065202f54797065310a2f456e636f64696e67202f57696e416e7369456e636f64696e670a2f546f556e69636f64652035203020520a3e3e0a656e646f626a0a372030206f626a0a3c3c2f54797065202f466f6e740a2f42617365466f6e74202f48656c7665746963610a2f53756274797065202f54797065310a2f456e636f64696e67202f57696e416e7369456e636f64696e670a2f546f556e69636f64652035203020520a3e3e0a656e646f626a0a322030206f626a0a3c3c0a2f50726f63536574205b2f504446202f54657874202f496d61676542202f496d61676543202f496d616765495d0a2f466f6e74203c3c0a2f46312036203020520a2f46322037203020520a3e3e0a2f584f626a656374203c3c0a3e3e0a3e3e0a656e646f626a0a382030206f626a0a3c3c0a2f50726f647563657220284650444620312e3836290a2f4372656174696f6e446174652028443a32303234313031353131323135362b30325c2730305c27290a3e3e0a656e646f626a0a392030206f626a0a3c3c0a2f54797065202f436174616c6f670a2f50616765732031203020520a3e3e0a656e646f626a0a787265660a302031300a303030303030303030302036353533352066200a30303030303030343933203030303030206e200a30303030303031323435203030303030206e200a30303030303030303039203030303030206e200a30303030303030303837203030303030206e200a30303030303030353830203030303030206e200a30303030303031303134203030303030206e200a30303030303031313332203030303030206e200a30303030303031333539203030303030206e200a30303030303031343432203030303030206e200a747261696c65720a3c3c0a2f53697a652031300a2f526f6f742039203020520a2f496e666f2038203020520a3e3e0a7374617274787265660a313439310a2525454f460a, '2024-11-13 11:42:14');

-- --------------------------------------------------------

--
-- Table structure for table `emergency_contact`
--

CREATE TABLE `emergency_contact` (
  `id` int(11) NOT NULL,
  `eid` varchar(10) NOT NULL,
  `name` varchar(50) NOT NULL,
  `pname` varchar(50) NOT NULL,
  `prel` varchar(50) NOT NULL,
  `pnum` varchar(50) NOT NULL,
  `sname` varchar(50) NOT NULL,
  `srel` varchar(50) NOT NULL,
  `snum` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `emergency_contact`
--

INSERT INTO `emergency_contact` (`id`, `eid`, `name`, `pname`, `prel`, `pnum`, `sname`, `srel`, `snum`) VALUES
(1, 'BSI2323', 'Umara Bi A', 'AKBAR BASHA M', 'FATHER', '9655064425', 'SHAJADHI', 'A', '9443556890'),
(3, 'BSI2343', 'Ruban Raj R', 'Balaji', 'brother', '9087180744', '', '', ''),
(5, 'BSI2345', 'Janani Priya', 'Kannammal', 'Mother', '8870946289', 'Kaviya', 'Sister', '9524070940'),
(6, 'BSI2346', 'Jothika Selvaraj', 'Selvaraj N', 'Father', '9626481346', 'Sumathi S', 'Mother', '8940520324'),
(7, 'BSI2322', 'Arthi Priya C', 'CHANDRASEKAR', 'FATHER', '8838188486', 'UMARA BI`', 'FRIEND', '8946074678'),
(8, 'BSI2344', 'Jeevitha Ranjani M C', 'Chitra', 'Mother', '8122558106', 'Chitra', 'Mother', '08122558106'),
(9, 'BSI2307', 'Ansalin Sagar', '', '', '', '', '', ''),
(14, 'BSI2305', 'Gowthaman M', 'Rajamani M', 'Mother', '9629027262', 'Hari Krishna M', 'Brother', '7871298982'),
(17, 'BSI2336', 'Vaishakh S', '', '', '', '', '', ''),
(18, 'BSI2332', 'Nickkilda James', '', '', '', '', '', '');

-- --------------------------------------------------------

--
-- Table structure for table `employee`
--

CREATE TABLE `employee` (
  `id` int(11) NOT NULL,
  `eid` varchar(20) NOT NULL,
  `name` varchar(50) NOT NULL,
  `mail` varchar(100) NOT NULL,
  `shift` varchar(50) NOT NULL,
  `jt` varchar(50) NOT NULL,
  `pass` varchar(50) NOT NULL,
  `cpass` varchar(50) NOT NULL,
  `jdate` date NOT NULL,
  `phone` varchar(20) NOT NULL,
  `dob` date NOT NULL,
  `address` varchar(255) NOT NULL,
  `state` varchar(100) NOT NULL,
  `country` varchar(100) NOT NULL,
  `pincode` int(11) NOT NULL,
  `gender` varchar(20) NOT NULL,
  `file_name` varchar(255) NOT NULL,
  `uploaded_on` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `status` enum('1','0') NOT NULL,
  `emp_dest` varchar(255) NOT NULL,
  `dept` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `employee`
--

INSERT INTO `employee` (`id`, `eid`, `name`, `mail`, `shift`, `jt`, `pass`, `cpass`, `jdate`, `phone`, `dob`, `address`, `state`, `country`, `pincode`, `gender`, `file_name`, `uploaded_on`, `status`, `emp_dest`, `dept`) VALUES
(1, 'BSI2323', 'Umara Bi A', 'umra.blackstoneinfomatics@gmail.com', '', '', 'Ub@123', 'Ub@123', '2023-09-11', '8946074678', '1995-07-10', '27, MANIATHOTTAM STREET NO: 1, NAWAB HAKKIM ROAD, MARAKKADAI,', 'COIMBATORE', 'TAMILNADU', 641001, 'Female', 'Umra ID Image.jpg', '2024-08-05 09:08:15', '1', 'BUSINESS DEVELOPMENT EXECUTIVE', 'BDE'),
(3, 'BSI2343', 'Rubanraj R', '', '', '', 'Rrr@123', 'Rrr@123', '2024-02-21', '9788846249', '1994-02-03', '3-1/298, Pappammal Puram, Aundipatty - 625512, Theni District', 'Theni', 'Tamil nadu', 625512, 'Male', 'Ruban photo.jpeg', '2024-08-05 06:22:09', '1', 'SEO Executive', 'IT Team'),
(5, 'BSI2345', 'Janani Priya M', 'janani@gmail.com', 'Morning Shift', 'Part Time', 'Jp@123', 'Jp@123', '2024-02-12', '8680971529', '2002-05-30', '19A Mamarathottam,Ganapathy,CBE-641006', 'Tamilnadu', 'India', 641006, 'Male', 'IMG-20240214-WA0001.jpg', '2024-10-02 06:39:17', '1', 'Full Stack Developer', 'IT Team'),
(6, 'BSI2346', 'Jothika Selvaraj', '', '', '', 'Js@123', 'Js@123', '2024-02-12', '6374044356', '2003-11-29', '4/256 D1,  Katary dam(PO)', 'Tamil Nadu', 'India', 643213, 'Female', 'IMG_20240805_114850.jpg', '2024-08-13 06:21:16', '1', 'Full Stack Developer', 'IT Team'),
(7, 'BSI2322', 'Arthi Priya C', '', '', '', 'Ap@123', 'Ap@123', '2023-09-11', '9655885540', '1994-11-28', '27, GVD RESIDENCY, CHETTIPALAYAM POST, PERUR', 'COIMBATORE', 'TAMILNADU', 641010, 'Female', 'ARTHI PP PHOTO.jpg', '2024-08-07 09:53:14', '1', 'Tele-Caller', 'BDE'),
(8, 'BSI2344', 'Jeevitha Ranjani M C', 'jeevimadheswaran06@gmail.com', 'Morning Shift', 'Part Time', 'Jr@123', 'Jr@123', '2024-02-12', '7305961737', '2002-04-06', '19A,Srivalli Nagar, Avarampalayam, Coimbatore', '', '', 0, 'Female', 'IMG-20240622-WA0079.jpg', '2024-10-01 05:29:42', '1', 'Full Stack Developer', 'IT Team'),
(9, 'BSI2307', 'Ansalin Sagar', 'ansalinsagar@gmail.com', 'Morning Shift', 'Full Time', 'As@123', 'As@123', '2023-06-19', '9344093615', '2000-05-19', 'Kanyakumari, Tamil Nadu', 'Tamil Nadu', 'Tamil Nadu', 629163, 'Female', 'IMG-20240805-WA0010.jpg', '2024-09-26 08:58:53', '1', 'Full Stack Developer', 'IT Team'),
(14, 'BSI2305', 'Gowthaman M', 'gowthaman.blackstone@gmail.com', '', '', 'Gm@123', 'Gm@123', '2023-06-19', '7845769119', '1999-04-23', '2/541 Rajamani Illam, Thiruvalluvar Nagar, Chinnathadagam', 'Coimbatore', 'TamilNadu', 641030, 'Male', 'IMG-20240807-WA0023.jpg', '2024-08-08 06:27:03', '1', 'Full Stack Developer', 'IT Team'),
(17, 'BSI2336', 'Vaishakh S', 'tl@blackstoneinfomatics.com', '', '', 'Blackstone@123', 'Blackstone@123', '2024-01-24', '+91-8220303881', '1995-03-22', '', '', '', 0, 'Male', '86752 UAE VISA-1.jpg', '2024-08-07 10:00:17', '1', 'Team Lead', 'IT Team'),
(18, 'BSI2332', 'Nickkilda James', 'nicky.blackstoneinfomatics@gmail.com', '', '', 'HR@2024', 'HR@2024', '1999-01-04', '7845914919', '1999-07-23', '210,46 PUDUR KOLLAMPALAYAM ', 'ERODE', 'TAMILNADU', 638002, 'Female', 'WhatsApp Image 2024-08-07 at 3.19.27 PM.jpeg', '2024-08-07 09:59:54', '1', ' HR Generalist', 'HR');

-- --------------------------------------------------------

--
-- Table structure for table `expence`
--

CREATE TABLE `expence` (
  `id` int(11) NOT NULL,
  `item` varchar(100) NOT NULL,
  `pdate` date NOT NULL,
  `pby` varchar(50) NOT NULL,
  `amt` int(11) NOT NULL,
  `paidby` varchar(20) NOT NULL,
  `type` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `funds`
--

CREATE TABLE `funds` (
  `id` int(11) NOT NULL,
  `cdate` date NOT NULL,
  `item` varchar(20) NOT NULL,
  `status` varchar(50) NOT NULL,
  `cstatus` varchar(20) NOT NULL,
  `dstatus` varchar(20) NOT NULL,
  `total` int(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `harassement`
--

CREATE TABLE `harassement` (
  `id` int(11) NOT NULL,
  `eid` varchar(50) NOT NULL,
  `name` varchar(150) NOT NULL,
  `dinc` date NOT NULL,
  `lincient` varchar(50) NOT NULL,
  `hname` varchar(50) NOT NULL,
  `dincient` varchar(300) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `harsh`
--

CREATE TABLE `harsh` (
  `id` int(150) NOT NULL,
  `eid` varchar(100) NOT NULL,
  `ename` varchar(200) NOT NULL,
  `quries` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `holiday`
--

CREATE TABLE `holiday` (
  `id` int(11) NOT NULL,
  `fname` varchar(50) NOT NULL,
  `fdate` date NOT NULL,
  `day` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `leaves`
--

CREATE TABLE `leaves` (
  `id` int(11) NOT NULL,
  `eid` varchar(50) NOT NULL,
  `ename` varchar(50) NOT NULL,
  `ltype` varchar(50) NOT NULL,
  `lfrom` date NOT NULL,
  `lto` date NOT NULL,
  `lday` int(11) NOT NULL,
  `reason` varchar(150) NOT NULL,
  `status` varchar(20) DEFAULT 'Pending'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `personal_info`
--

CREATE TABLE `personal_info` (
  `id` int(11) NOT NULL,
  `eid` varchar(10) NOT NULL,
  `name` varchar(50) NOT NULL,
  `username` varchar(200) NOT NULL,
  `password` varchar(200) NOT NULL,
  `nationality` varchar(50) NOT NULL,
  `religion` varchar(50) NOT NULL,
  `marital` varchar(20) NOT NULL,
  `supose` varchar(50) NOT NULL,
  `child` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `personal_info`
--

INSERT INTO `personal_info` (`id`, `eid`, `name`, `username`, `password`, `nationality`, `religion`, `marital`, `supose`, `child`) VALUES
(1, 'BSI2323', 'Umara Bi A', '', '', 'INDIAN', 'MUSLIM', 'Single', '', 0),
(3, 'BSI2343', 'Ruban Raj R', '', '', 'Indian', 'Hindu', 'Single', '', 0),
(5, 'BSI2345', 'Janani Priya', 'hdf', 'tffvbbn', '', 'Hindu', 'Single', '', 0),
(6, 'BSI2346', 'Jothika Selvaraj', '', '', 'Indian', '', 'Single', '', 0),
(7, 'BSI2322', 'Arthi Priya C', '', '', 'INDIAN', '', 'Single', '', 0),
(8, 'BSI2344', 'Jeevitha Ranjani M C', '', '', 'Hindu', 'indian', '', '', 1),
(9, 'BSI2307', 'Ansalin Sagar', '', '', 'indian', '', '', '', 0),
(14, 'BSI2305', 'Gowthaman M', '', '', 'Indian', '', 'Single', 'N/A', 0),
(17, 'BSI2336', 'Vaishakh S', '', '', '', '', '', '', 0),
(18, 'BSI2332', 'Nickkilda James', '', '', '', '', '', '', 0);

-- --------------------------------------------------------

--
-- Table structure for table `query`
--

CREATE TABLE `query` (
  `id` int(150) NOT NULL,
  `eid` varchar(100) NOT NULL,
  `ename` varchar(200) NOT NULL,
  `quries` varchar(500) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `salary`
--

CREATE TABLE `salary` (
  `id` int(11) NOT NULL,
  `eid` varchar(20) NOT NULL,
  `ctc` int(11) NOT NULL,
  `lpa` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `task`
--

CREATE TABLE `task` (
  `id` int(30) NOT NULL,
  `eid` varchar(50) NOT NULL,
  `taskname` varchar(50) NOT NULL,
  `tdes` varchar(50) NOT NULL,
  `tsdate` date NOT NULL,
  `tedate` date NOT NULL,
  `sts` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `ttime`
--

CREATE TABLE `ttime` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `status` varchar(50) NOT NULL,
  `tdate` date NOT NULL,
  `time` time NOT NULL,
  `time1` time NOT NULL,
  `total` time NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `ttime`
--

INSERT INTO `ttime` (`id`, `username`, `status`, `tdate`, `time`, `time1`, `total`) VALUES
(282, 'BSI2344', 'active', '2024-11-13', '17:12:00', '00:00:00', '00:00:00');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `absen`
--
ALTER TABLE `absen`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `att`
--
ALTER TABLE `att`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `bank_details`
--
ALTER TABLE `bank_details`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `basic_salary_info`
--
ALTER TABLE `basic_salary_info`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `compliance`
--
ALTER TABLE `compliance`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `dept`
--
ALTER TABLE `dept`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `docum`
--
ALTER TABLE `docum`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `documents`
--
ALTER TABLE `documents`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `emergency_contact`
--
ALTER TABLE `emergency_contact`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `employee`
--
ALTER TABLE `employee`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `expence`
--
ALTER TABLE `expence`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `funds`
--
ALTER TABLE `funds`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `harassement`
--
ALTER TABLE `harassement`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `harsh`
--
ALTER TABLE `harsh`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `holiday`
--
ALTER TABLE `holiday`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `leaves`
--
ALTER TABLE `leaves`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `personal_info`
--
ALTER TABLE `personal_info`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `query`
--
ALTER TABLE `query`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `salary`
--
ALTER TABLE `salary`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `task`
--
ALTER TABLE `task`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `ttime`
--
ALTER TABLE `ttime`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `absen`
--
ALTER TABLE `absen`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `admin`
--
ALTER TABLE `admin`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `att`
--
ALTER TABLE `att`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=40;

--
-- AUTO_INCREMENT for table `bank_details`
--
ALTER TABLE `bank_details`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT for table `basic_salary_info`
--
ALTER TABLE `basic_salary_info`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT for table `compliance`
--
ALTER TABLE `compliance`
  MODIFY `id` int(50) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `dept`
--
ALTER TABLE `dept`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT for table `docum`
--
ALTER TABLE `docum`
  MODIFY `id` int(100) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `documents`
--
ALTER TABLE `documents`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=121;

--
-- AUTO_INCREMENT for table `emergency_contact`
--
ALTER TABLE `emergency_contact`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT for table `employee`
--
ALTER TABLE `employee`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT for table `expence`
--
ALTER TABLE `expence`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `funds`
--
ALTER TABLE `funds`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `harassement`
--
ALTER TABLE `harassement`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `harsh`
--
ALTER TABLE `harsh`
  MODIFY `id` int(150) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `holiday`
--
ALTER TABLE `holiday`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `leaves`
--
ALTER TABLE `leaves`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `personal_info`
--
ALTER TABLE `personal_info`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT for table `query`
--
ALTER TABLE `query`
  MODIFY `id` int(150) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `salary`
--
ALTER TABLE `salary`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `task`
--
ALTER TABLE `task`
  MODIFY `id` int(30) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=85;

--
-- AUTO_INCREMENT for table `ttime`
--
ALTER TABLE `ttime`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=283;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
