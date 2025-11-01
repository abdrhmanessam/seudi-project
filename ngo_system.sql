-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Nov 01, 2025 at 03:51 AM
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
-- Database: `ngo_system`
--

-- --------------------------------------------------------

--
-- Table structure for table `media_album_images`
--

CREATE TABLE `media_album_images` (
  `id` int(11) NOT NULL,
  `album_id` int(11) NOT NULL,
  `image_path` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `media_center_sections`
--

CREATE TABLE `media_center_sections` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `media_event_videos`
--

CREATE TABLE `media_event_videos` (
  `id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `youtube_link` varchar(500) NOT NULL,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `media_library_videos`
--

CREATE TABLE `media_library_videos` (
  `id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `youtube_link` varchar(500) NOT NULL,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `media_news`
--

CREATE TABLE `media_news` (
  `id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `image_path` varchar(255) DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `media_partners`
--

CREATE TABLE `media_partners` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `image_path` varchar(255) DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `media_photo_albums`
--

CREATE TABLE `media_photo_albums` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `media_statistics`
--

CREATE TABLE `media_statistics` (
  `id` int(11) NOT NULL,
  `title` varchar(255) DEFAULT NULL,
  `file_path` varchar(255) DEFAULT NULL,
  `file_type` enum('image','pdf') NOT NULL,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `programs`
--

CREATE TABLE `programs` (
  `id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `main_image` varchar(255) DEFAULT NULL,
  `pdf_file` varchar(255) DEFAULT NULL,
  `link` varchar(500) DEFAULT NULL,
  `start_date` date DEFAULT NULL,
  `end_date` date DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `programs`
--

INSERT INTO `programs` (`id`, `title`, `description`, `main_image`, `pdf_file`, `link`, `start_date`, `end_date`, `created_at`, `updated_at`) VALUES
(2, 'برنامج صقل النسخه السادسة', 'برنامج يهتم بتطوير المهارات والمعارف القيادية لدى الشباب في المرحلة الجماعية من خلال ورش العمل والدورات التدريبية والهكثونات المطولة التي تشتمل على ممارسات عملية وتكاليف دورية وإطلاع على تجارب قيادية مماثلة تساهم في رفع مستوى المعارف والمهارات التي تساعدهم في قيادة فرق العمل في القطاع الثالث وقيادة ذواتهم بكفاءة وفاعلية في جو مليء بالمنافسة والتحدي.\r\n', 'uploads/1761944704_cover_68fdc85790ea2.jpg', 'uploads/1761944843_اسكيما الكيميا.pdf', 'https://docs.google.com/forms/d/e/1FAIpQLSeQTlK97eLdacUr_dyXxZcAYJtxy0rL9froFl4YvxP0kKfMew/viewform', '2025-10-30', '2025-11-05', '2025-10-31 23:05:04', '2025-10-31 23:07:23');

-- --------------------------------------------------------

--
-- Table structure for table `program_images`
--

CREATE TABLE `program_images` (
  `id` int(11) NOT NULL,
  `program_id` int(11) NOT NULL,
  `image_path` varchar(255) NOT NULL,
  `uploaded_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `sections`
--

CREATE TABLE `sections` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `parent_id` int(11) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `sections`
--

INSERT INTO `sections` (`id`, `name`, `parent_id`, `description`, `created_at`, `updated_at`) VALUES
(1, 'عن الجمعية', NULL, NULL, '2025-10-30 19:14:59', '2025-10-30 19:14:59'),
(2, 'الحوكمة', 1, NULL, '2025-10-30 19:14:59', '2025-10-30 19:14:59'),
(3, 'الجمعية العمومية', 1, NULL, '2025-10-30 19:14:59', '2025-10-30 19:14:59'),
(4, 'الهيكل التنظيمي', 1, NULL, '2025-10-30 19:14:59', '2025-10-30 19:14:59'),
(5, 'أعضاء المجلس', 1, NULL, '2025-10-30 19:14:59', '2025-10-30 19:14:59'),
(6, 'المدير التنفيذي', 1, NULL, '2025-10-30 19:14:59', '2025-10-30 19:14:59'),
(7, 'شهادة التسجيل', 1, NULL, '2025-10-30 19:14:59', '2025-10-30 19:14:59'),
(8, 'شهادة التسجيل التجاري', 1, NULL, '2025-10-30 19:14:59', '2025-10-30 19:14:59'),
(9, 'ممتلكات الجمعية', 1, NULL, '2025-10-30 19:14:59', '2025-10-30 19:14:59'),
(10, 'حسابات بنكية', 1, NULL, '2025-10-30 19:14:59', '2025-10-30 19:14:59'),
(11, 'إحصائيات', 1, NULL, '2025-10-30 19:14:59', '2025-10-30 19:14:59'),
(12, 'لوائح وسياسات الجمعية', 2, NULL, '2025-10-30 19:14:59', '2025-10-30 19:14:59'),
(13, 'الخطة الاستراتيجية', 2, NULL, '2025-10-30 19:14:59', '2025-10-30 19:14:59'),
(14, 'الخطة التشغيلية', 2, NULL, '2025-10-30 19:14:59', '2025-10-30 19:14:59'),
(15, 'التقارير المالية', 2, NULL, '2025-10-30 19:14:59', '2025-10-30 19:14:59'),
(16, 'وثيقة الإفصاح', 2, NULL, '2025-10-30 19:14:59', '2025-10-30 19:14:59'),
(17, 'الميثاق الأخلاقي', 2, NULL, '2025-10-30 19:14:59', '2025-10-30 19:14:59'),
(18, 'لجان الجمعية', 2, NULL, '2025-10-30 19:14:59', '2025-10-30 19:14:59'),
(19, 'السنة 2024', 15, NULL, '2025-10-30 19:14:59', '2025-10-30 19:14:59'),
(20, 'الربع الأول', 19, NULL, '2025-10-30 19:14:59', '2025-10-30 19:14:59'),
(21, 'الربع الثاني', 19, NULL, '2025-10-30 19:14:59', '2025-10-30 19:14:59'),
(22, 'الربع الثالث', 19, NULL, '2025-10-30 19:14:59', '2025-10-30 19:14:59'),
(23, 'الربع الرابع', 19, NULL, '2025-10-30 19:14:59', '2025-10-30 19:14:59'),
(24, 'الإجمالي', 19, NULL, '2025-10-30 19:14:59', '2025-10-30 19:14:59'),
(26, 'أعضاء الجمعية العمومية', 3, NULL, '2025-10-30 19:14:59', '2025-10-30 19:14:59'),
(27, 'محاضر الجمعية العادية', 3, NULL, '2025-10-30 19:14:59', '2025-10-30 19:14:59'),
(28, 'محاضر الجمعية العمومية غير العادية', 3, NULL, '2025-10-30 19:14:59', '2025-10-30 19:14:59'),
(29, 'المؤسسون', 3, NULL, '2025-10-30 19:16:55', '2025-10-30 19:16:55');

-- --------------------------------------------------------

--
-- Table structure for table `section_files`
--

CREATE TABLE `section_files` (
  `id` int(11) NOT NULL,
  `section_id` int(11) NOT NULL,
  `file_name` varchar(255) DEFAULT NULL,
  `file_path` varchar(500) DEFAULT NULL,
  `file_type` enum('image','pdf') NOT NULL,
  `uploaded_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `section_files`
--

INSERT INTO `section_files` (`id`, `section_id`, `file_name`, `file_path`, `file_type`, `uploaded_at`) VALUES
(4, 12, 'اللائحه الاساسيه.pdf', 'uploads/1761843187_اللائحه الاساسيه.pdf', 'image', '2025-10-30 19:53:07'),
(5, 12, 'backend (1).jpeg', 'uploads/1761843200_backend (1).jpeg', 'image', '2025-10-30 19:53:20'),
(6, 27, 'اللائحه الاساسيه.pdf', 'uploads/1761843570_اللائحه الاساسيه.pdf', 'image', '2025-10-30 19:59:30');

-- --------------------------------------------------------

--
-- Table structure for table `volunteer_teams`
--

CREATE TABLE `volunteer_teams` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `slogan` varchar(255) DEFAULT NULL,
  `pdf_file` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `volunteer_teams`
--

INSERT INTO `volunteer_teams` (`id`, `name`, `slogan`, `pdf_file`, `created_at`) VALUES
(1, 'فريق الإعلام الواعي التطوعي', 'فريق الاعلام الواعي - فريق تطوعي جامد بس', NULL, '2025-10-31 21:14:53');

-- --------------------------------------------------------

--
-- Table structure for table `volunteer_team_files`
--

CREATE TABLE `volunteer_team_files` (
  `id` int(11) NOT NULL,
  `team_id` int(11) NOT NULL,
  `file_path` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `media_album_images`
--
ALTER TABLE `media_album_images`
  ADD PRIMARY KEY (`id`),
  ADD KEY `album_id` (`album_id`);

--
-- Indexes for table `media_center_sections`
--
ALTER TABLE `media_center_sections`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `media_event_videos`
--
ALTER TABLE `media_event_videos`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `media_library_videos`
--
ALTER TABLE `media_library_videos`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `media_news`
--
ALTER TABLE `media_news`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `media_partners`
--
ALTER TABLE `media_partners`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `media_photo_albums`
--
ALTER TABLE `media_photo_albums`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `media_statistics`
--
ALTER TABLE `media_statistics`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `programs`
--
ALTER TABLE `programs`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `program_images`
--
ALTER TABLE `program_images`
  ADD PRIMARY KEY (`id`),
  ADD KEY `program_id` (`program_id`);

--
-- Indexes for table `sections`
--
ALTER TABLE `sections`
  ADD PRIMARY KEY (`id`),
  ADD KEY `parent_id` (`parent_id`);

--
-- Indexes for table `section_files`
--
ALTER TABLE `section_files`
  ADD PRIMARY KEY (`id`),
  ADD KEY `section_id` (`section_id`);

--
-- Indexes for table `volunteer_teams`
--
ALTER TABLE `volunteer_teams`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `volunteer_team_files`
--
ALTER TABLE `volunteer_team_files`
  ADD PRIMARY KEY (`id`),
  ADD KEY `team_id` (`team_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `media_album_images`
--
ALTER TABLE `media_album_images`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `media_center_sections`
--
ALTER TABLE `media_center_sections`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `media_event_videos`
--
ALTER TABLE `media_event_videos`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `media_library_videos`
--
ALTER TABLE `media_library_videos`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `media_news`
--
ALTER TABLE `media_news`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `media_partners`
--
ALTER TABLE `media_partners`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `media_photo_albums`
--
ALTER TABLE `media_photo_albums`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `media_statistics`
--
ALTER TABLE `media_statistics`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `programs`
--
ALTER TABLE `programs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `program_images`
--
ALTER TABLE `program_images`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `sections`
--
ALTER TABLE `sections`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=33;

--
-- AUTO_INCREMENT for table `section_files`
--
ALTER TABLE `section_files`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `volunteer_teams`
--
ALTER TABLE `volunteer_teams`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `volunteer_team_files`
--
ALTER TABLE `volunteer_team_files`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `media_album_images`
--
ALTER TABLE `media_album_images`
  ADD CONSTRAINT `media_album_images_ibfk_1` FOREIGN KEY (`album_id`) REFERENCES `media_photo_albums` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `program_images`
--
ALTER TABLE `program_images`
  ADD CONSTRAINT `program_images_ibfk_1` FOREIGN KEY (`program_id`) REFERENCES `programs` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `sections`
--
ALTER TABLE `sections`
  ADD CONSTRAINT `sections_ibfk_1` FOREIGN KEY (`parent_id`) REFERENCES `sections` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `section_files`
--
ALTER TABLE `section_files`
  ADD CONSTRAINT `section_files_ibfk_1` FOREIGN KEY (`section_id`) REFERENCES `sections` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `volunteer_team_files`
--
ALTER TABLE `volunteer_team_files`
  ADD CONSTRAINT `volunteer_team_files_ibfk_1` FOREIGN KEY (`team_id`) REFERENCES `volunteer_teams` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
