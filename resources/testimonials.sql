-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Dec 30, 2026 at 10:01 AM
-- Server version: 10.11.20-MariaDB
-- PHP Version: 8.4.28

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `bpparaju_abhiyan`
--

-- --------------------------------------------------------

--
-- Table structure for table `testimonials`
--

CREATE TABLE `testimonials` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `customer_name` varchar(255) NOT NULL,
  `customer_photo` varchar(255) DEFAULT NULL,
  `location` varchar(255) DEFAULT NULL,
  `booking_id` bigint(20) UNSIGNED DEFAULT NULL,
  `package_id` bigint(20) UNSIGNED DEFAULT NULL,
  `testimonial` text NOT NULL,
  `rating` int(11) NOT NULL DEFAULT 5,
  `is_approved` tinyint(1) NOT NULL DEFAULT 0,
  `is_featured` tinyint(1) NOT NULL DEFAULT 0,
  `approved_by` bigint(20) UNSIGNED DEFAULT NULL,
  `approved_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `testimonials`
--

INSERT INTO `testimonials` (`id`, `customer_name`, `customer_photo`, `location`, `booking_id`, `package_id`, `testimonial`, `rating`, `is_approved`, `is_featured`, `approved_by`, `approved_at`, `created_at`, `updated_at`) VALUES
(1, 'Kofi Danquah', 'testimonials/cjYGSIEvHnqva610oGGky4qMS5VxdYze4N92w49v.jpg', 'Berlin, Germany', NULL, NULL, 'My visit to Nepal was truly a wonderful and unforgettable experience! From exploring the vibrant city of Kathmandu to enjoying the natural beauty of Chitwan, Pokhara, Butwal and the incredible wildlife of Bardiya National Park, every destination offered something special. The breathtaking landscapes, rich culture, delicious food and warm hospitality of the people made my journey even more memorable.\r\n\r\nA heartfelt thank you to Abhiyan Global Services for the wonderful hospitality, support and for making my stay so fulfilling and enjoyable. I had an amazing time in Nepal and sincerely hope to visit again soon! 🙏', 5, 1, 1, 1, '2026-12-03 01:12:35', '2026-12-03 01:12:35', '2026-12-23 05:11:37'),
(2, 'Michael Anderson', 'testimonials/vCp92XdE5cPQqOQjiER9dl6kX3ELqGtWHzoWcPmj.png', 'USA', NULL, NULL, 'My trekking experience in the Annapurna region was absolutely incredible! The breathtaking mountain views, beautiful villages and welcoming local people made every step worthwhile. Nepal is truly a paradise for nature and adventure lovers. Special thanks to Abhiyan Global Services for their wonderful hospitality and support. I hope to return to Nepal again!', 5, 1, 1, 1, '2026-12-03 01:12:35', '2026-12-03 01:12:35', '2026-12-23 05:21:06'),
(3, 'Sophie Williams', 'testimonials/sQOzgzlipDIm61rsANxZz1NQebTeKejk9EdN9UVT.png', 'Australia', NULL, NULL, 'The journey to Tilicho Lake was challenging but absolutely worth it! The spectacular landscapes, crystal-clear lake and surrounding Himalayan peaks made it an unforgettable adventure. Nepal has so much natural beauty to offer. Thank you to Abhiyan Global Services for the excellent hospitality. I would happily visit Nepal again..', 5, 1, 1, 1, '2026-12-03 01:12:35', '2026-12-03 01:12:35', '2026-12-23 05:24:45'),
(4, 'Emma Johnson', 'testimonials/Y3l6kkdVAilUdi3Xa23xkMjkTeRP1dHaJv3BTUa4.png', 'Canada', NULL, NULL, 'Nepal exceeded all my expectations! Trekking through the Annapurna Circuit gave me the opportunity to experience incredible mountains, traditional villages and a beautiful culture. The people were incredibly welcoming, and the entire trip was memorable. Special thanks to Abhiyan Global Services for their kindness and hospitality. Until next time, Nepal.', 5, 1, 1, 1, '2026-12-03 01:12:35', '2026-12-03 01:12:35', '2026-12-23 05:27:51'),
(5, 'Isabella Rossi', 'testimonials/4wJuQt8hv3bXpqIYbnIE2Uopf6YrCZ1cvJIiPIQX.png', 'Italy', NULL, NULL, 'Visiting Lumbini was a peaceful and meaningful experience. Exploring the birthplace of Lord Buddha and experiencing the spiritual atmosphere was something I will always remember. Nepal\'s cultural heritage is truly remarkable. Many thanks to Abhiyan Global Services for their warm welcome and excellent assistance throughout my visit.', 5, 1, 1, 1, '2026-12-03 01:12:35', '2026-12-03 01:12:35', '2026-12-23 05:30:18'),
(6, 'Rahul Sharma', 'testimonials/rormDpCNRWAULWQssS8Dnv7ioy1OQ15iMzKPK5KK.png', 'India', NULL, NULL, 'Nepal felt like a home away from home! I enjoyed visiting Kathmandu, exploring its temples, experiencing the local culture and spending quality time in Pokhara. The hospitality was excellent and the overall experience was fantastic. A big thank you to Abhiyan Global Services for making my trip so memorable. Hope to visit again soon!', 5, 1, 1, 1, '2026-12-23 05:33:00', '2026-12-23 05:33:00', '2026-12-23 05:33:00'),
(7, 'Zhang Jun', NULL, 'China', NULL, NULL, 'My business trip to Kathmandu was a great experience. I appreciated the warm welcome, professional communication and smooth coordination throughout my stay. I also enjoyed exploring the local culture and experiencing Nepali hospitality. Thank you, Abhiyan Global Services, for making my visit comfortable and productive.', 5, 1, 1, 1, '2026-12-23 05:41:12', '2026-12-23 05:41:12', '2026-12-23 05:41:12');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `testimonials`
--
ALTER TABLE `testimonials`
  ADD PRIMARY KEY (`id`),
  ADD KEY `testimonials_booking_id_foreign` (`booking_id`),
  ADD KEY `testimonials_package_id_foreign` (`package_id`),
  ADD KEY `testimonials_approved_by_foreign` (`approved_by`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `testimonials`
--
ALTER TABLE `testimonials`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `testimonials`
--
ALTER TABLE `testimonials`
  ADD CONSTRAINT `testimonials_approved_by_foreign` FOREIGN KEY (`approved_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `testimonials_booking_id_foreign` FOREIGN KEY (`booking_id`) REFERENCES `bookings` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `testimonials_package_id_foreign` FOREIGN KEY (`package_id`) REFERENCES `packages` (`id`) ON DELETE SET NULL;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
