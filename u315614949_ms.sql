-- phpMyAdmin SQL Dump
-- version 5.2.2
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3306
-- Generation Time: Dec 07, 2026 at 06:15 PM
-- Server version: 12.3.4-MariaDB-log
-- PHP Version: 7.2.34

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `u315614949_ms`
--

-- --------------------------------------------------------

--
-- Table structure for table `admins`
--

CREATE TABLE `admins` (
  `id` int(11) NOT NULL,
  `username` varchar(100) NOT NULL,
  `full_name` varchar(150) NOT NULL,
  `email` varchar(150) DEFAULT NULL,
  `password_hash` varchar(255) NOT NULL,
  `last_login` datetime DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `admins`
--

INSERT INTO `admins` (`id`, `username`, `full_name`, `email`, `password_hash`, `last_login`, `created_at`) VALUES
(1, 'admin', 'المهندس محمود هاشم رشوان', 'admin@jeddahkitchens.online', '$2y$10$5tJpTKFlOh2LppjRfnomBu2Dd7tVNYX8Za00vz0w5azTg5uanCbde', '2026-12-07 17:47:22', '2026-12-07 17:44:02');

-- --------------------------------------------------------

--
-- Table structure for table `decor_styles`
--

CREATE TABLE `decor_styles` (
  `id` int(11) NOT NULL,
  `title` varchar(150) NOT NULL,
  `description` text NOT NULL,
  `style_class` varchar(30) NOT NULL DEFAULT 's1',
  `sort_order` int(11) NOT NULL DEFAULT 0,
  `is_active` tinyint(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `decor_styles`
--

INSERT INTO `decor_styles` (`id`, `title`, `description`, `style_class`, `sort_order`, `is_active`) VALUES
(1, 'مودرن', 'خطوط نظيفة وألوان هادية وتفاصيل بسيطة.', 's1', 1, 1),
(2, 'كلاسيك', 'فخامة وزخارف ونقوش وألوان دافئة.', 's2', 2, 1),
(3, 'نيو كلاسيك', 'مزيج راقٍ بين الأصالة والحداثة.', 's3', 3, 1),
(4, 'مينيمال', 'أقل عناصر وأكبر راحة وأوسع مساحة.', 's4', 4, 1),
(5, 'صناعي (إندستريال)', 'خشب ومعدن وطوب بروح جريئة.', 's5', 5, 1),
(6, 'اسكندنافي', 'خامات فاتحة ودفء وإضاءة طبيعية.', 's6', 6, 1);

-- --------------------------------------------------------

--
-- Table structure for table `faqs`
--

CREATE TABLE `faqs` (
  `id` int(11) NOT NULL,
  `question` varchar(255) NOT NULL,
  `answer` text NOT NULL,
  `sort_order` int(11) NOT NULL DEFAULT 0,
  `is_active` tinyint(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `faqs`
--

INSERT INTO `faqs` (`id`, `question`, `answer`, `sort_order`, `is_active`) VALUES
(1, 'هل المعاينة والاستشارة الأولى مجانية؟', 'نعم، نناقش فكرتك ونعطيك تصوراً مبدئياً دون أي التزام.', 1, 1),
(2, 'كم تستغرق مدة التنفيذ؟', 'تختلف حسب حجم المشروع، لكن نحدد جدولاً زمنياً واضحاً قبل البدء ونلتزم به.', 2, 1),
(3, 'هل أقدر أحدد ميزانيتي؟', 'طبعاً، نصمم على ميزانيتك ونقترح بدائل في الخامات توفر عليك دون التضحية بالجودة.', 3, 1),
(4, 'هل تنفذون خارج المدينة؟', 'نعم، تواصل معنا وحدد موقعك وسنرتب المعاينة.', 4, 1),
(5, 'هل يوجد ضمان على الشغل؟', 'نعم، يوجد ضمان على التنفيذ وخدمة متابعة بعد التسليم.', 5, 1);

-- --------------------------------------------------------

--
-- Table structure for table `gallery`
--

CREATE TABLE `gallery` (
  `id` int(11) NOT NULL,
  `image_path` varchar(255) NOT NULL,
  `category_slug` varchar(50) NOT NULL,
  `title` varchar(200) NOT NULL DEFAULT '',
  `sort_order` int(11) NOT NULL DEFAULT 0,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `gallery`
--

INSERT INTO `gallery` (`id`, `image_path`, `category_slug`, `title`, `sort_order`, `is_active`, `created_at`) VALUES
(1, 'imgs/1.jpeg', 'off', 'سفره وكراسى', 1, 1, '2026-12-07 17:44:02'),
(2, 'imgs/2.jpeg', 'off', 'سفره وكراسى', 2, 1, '2026-12-07 17:44:02'),
(3, 'imgs/3.jpeg', 'off', 'سفره وكراسى', 3, 1, '2026-12-07 17:44:02'),
(4, 'imgs/4.jpeg', 'liv', 'ريسبشن', 4, 1, '2026-12-07 17:44:02'),
(5, 'imgs/5.jpeg', 'liv', 'ريسبشن', 5, 1, '2026-12-07 17:44:02'),
(6, 'imgs/6.jpeg', 'off', 'سفره وكراسى', 6, 1, '2026-12-07 17:44:02'),
(7, 'imgs/7.jpeg', 'liv', 'ريسبشن', 7, 1, '2026-12-07 17:44:02'),
(8, 'imgs/8.jpeg', 'liv', 'ريسبشن', 8, 1, '2026-12-07 17:44:02'),
(9, 'imgs/9.jpeg', 'liv', 'ريسبشن', 9, 1, '2026-12-07 17:44:02'),
(10, 'imgs/10.jpeg', 'liv', 'ريسبشن', 10, 1, '2026-12-07 17:44:02'),
(11, 'imgs/11.jpeg', 'liv', 'ريسبشن', 11, 1, '2026-12-07 17:44:02'),
(12, 'imgs/12.jpeg', 'liv', 'ريسبشن', 12, 1, '2026-12-07 17:44:02'),
(13, 'imgs/13.jpeg', 'liv', 'ريسبشن', 13, 1, '2026-12-07 17:44:02'),
(14, 'imgs/14.jpeg', 'liv', 'ريسبشن', 14, 1, '2026-12-07 17:44:02'),
(15, 'imgs/15.jpeg', 'liv', 'ريسبشن', 15, 1, '2026-12-07 17:44:02'),
(16, 'imgs/16.jpeg', 'liv', 'ريسبشن', 16, 1, '2026-12-07 17:44:02'),
(17, 'imgs/17.jpeg', 'liv', 'ريسبشن', 17, 1, '2026-12-07 17:44:02'),
(18, 'imgs/18.jpeg', 'liv', 'ريسبشن', 18, 1, '2026-12-07 17:44:02'),
(19, 'imgs/19.jpeg', 'liv', 'ريسبشن', 19, 1, '2026-12-07 17:44:02'),
(20, 'imgs/20.jpeg', 'liv', 'ريسبشن', 20, 1, '2026-12-07 17:44:02'),
(21, 'imgs/21.jpeg', 'liv', 'ريسبشن', 21, 1, '2026-12-07 17:44:02'),
(22, 'imgs/22.jpeg', 'liv', 'ريسبشن', 22, 1, '2026-12-07 17:44:02'),
(23, 'imgs/23.jpeg', 'off', 'سفره وكراسى', 23, 1, '2026-12-07 17:44:02'),
(24, 'imgs/24.jpeg', 'off', 'سفره وكراسى', 24, 1, '2026-12-07 17:44:02'),
(25, 'imgs/25.jpeg', 'off', 'سفره وكراسى', 25, 1, '2026-12-07 17:44:02'),
(26, 'imgs/26.jpeg', 'off', 'سفره وكراسى', 26, 1, '2026-12-07 17:44:02'),
(27, 'imgs/27.jpeg', 'off', 'سفره وكراسى', 27, 1, '2026-12-07 17:44:02'),
(28, 'imgs/28.jpeg', 'off', 'سفره وكراسى', 28, 1, '2026-12-07 17:44:02'),
(29, 'imgs/29.jpeg', 'off', 'سفره وكراسى', 29, 1, '2026-12-07 17:44:02'),
(30, 'imgs/30.jpeg', 'off', 'سفره وكراسى', 30, 1, '2026-12-07 17:44:02'),
(31, 'imgs/31.jpeg', 'off', 'سفره وكراسى', 31, 1, '2026-12-07 17:44:02'),
(32, 'imgs/32.jpeg', 'off', 'سفره وكراسى', 32, 1, '2026-12-07 17:44:02'),
(33, 'imgs/33.jpeg', 'off', 'سفره وكراسى', 33, 1, '2026-12-07 17:44:02'),
(34, 'imgs/34.jpeg', 'liv', 'ريسبشن', 34, 1, '2026-12-07 17:44:02'),
(35, 'imgs/35.jpeg', 'off', 'سفره وكراسى', 35, 1, '2026-12-07 17:44:02'),
(36, 'imgs/36.jpeg', 'off', 'سفره وكراسى', 36, 1, '2026-12-07 17:44:02'),
(37, 'imgs/37.jpeg', 'kit', ' ستاير ', 37, 1, '2026-12-07 17:44:02'),
(38, 'imgs/38.jpeg', 'kit', ' ستاير ', 38, 1, '2026-12-07 17:44:02'),
(39, 'imgs/39.jpeg', 'kit', ' ستاير ', 39, 1, '2026-12-07 17:44:02'),
(40, 'imgs/40.jpeg', 'kit', ' ستاير ', 40, 1, '2026-12-07 17:44:02'),
(41, 'imgs/41.jpeg', 'off', 'سفره وكراسى', 41, 1, '2026-12-07 17:44:02'),
(42, 'imgs/42.jpeg', 'off', 'سفره وكراسى', 42, 1, '2026-12-07 17:44:02'),
(43, 'imgs/43.jpeg', 'off', 'سفره وكراسى', 43, 1, '2026-12-07 17:44:02'),
(44, 'imgs/44.jpeg', 'off', 'سفره وكراسى', 44, 1, '2026-12-07 17:44:02'),
(45, 'imgs/45.jpeg', 'bed', 'غرفة نوم ماستر', 45, 1, '2026-12-07 17:44:02'),
(46, 'imgs/46.jpeg', 'bed', 'غرفة نوم ماستر', 46, 1, '2026-12-07 17:44:02'),
(47, 'imgs/47.jpeg', 'bed', 'غرفة نوم ماستر', 47, 1, '2026-12-07 17:44:02'),
(48, 'imgs/48.jpeg', 'bed', 'غرفة نوم ماستر', 48, 1, '2026-12-07 17:44:02'),
(49, 'imgs/50.jpeg', 'bed', 'غرفة نوم ماستر', 49, 1, '2026-12-07 17:44:02'),
(50, 'imgs/51.jpeg', 'liv', 'ريسبشن', 50, 1, '2026-12-07 17:44:02'),
(51, 'imgs/52.jpeg', 'kit', ' ستاير ', 51, 1, '2026-12-07 17:44:02'),
(52, 'imgs/53.jpeg', 'kit', ' ستاير ', 52, 1, '2026-12-07 17:44:02'),
(53, 'imgs/54.jpeg', 'kit', ' ستاير ', 53, 1, '2026-12-07 17:44:02'),
(54, 'imgs/55.jpeg', 'kit', ' ستاير ', 54, 1, '2026-12-07 17:44:02'),
(55, 'imgs/56.jpeg', 'kit', ' ستاير ', 55, 1, '2026-12-07 17:44:02'),
(56, 'imgs/57.jpeg', 'kit', ' ستاير ', 56, 1, '2026-12-07 17:44:02'),
(57, 'imgs/58.jpeg', 'kit', ' ستاير ', 57, 1, '2026-12-07 17:44:02'),
(58, 'imgs/59.jpeg', 'kit', ' ستاير ', 58, 1, '2026-12-07 17:44:02'),
(59, 'imgs/60.jpeg', 'kit', ' ستاير ', 59, 1, '2026-12-07 17:44:02'),
(60, 'imgs/61.jpeg', 'kit', ' ستاير ', 60, 1, '2026-12-07 17:44:02'),
(61, 'imgs/62.jpeg', 'kit', ' ستاير ', 61, 1, '2026-12-07 17:44:02'),
(62, 'imgs/63.jpeg', 'kit', ' ستاير ', 62, 1, '2026-12-07 17:44:02'),
(63, 'imgs/64.jpeg', 'kit', ' ستاير ', 63, 1, '2026-12-07 17:44:02');

-- --------------------------------------------------------

--
-- Table structure for table `gallery_categories`
--

CREATE TABLE `gallery_categories` (
  `id` int(11) NOT NULL,
  `slug` varchar(50) NOT NULL,
  `name` varchar(150) NOT NULL,
  `sort_order` int(11) NOT NULL DEFAULT 0,
  `is_active` tinyint(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `gallery_categories`
--

INSERT INTO `gallery_categories` (`id`, `slug`, `name`, `sort_order`, `is_active`) VALUES
(1, 'bed', 'غرف نوم', 1, 1),
(2, 'kit', 'ستاير ويفى وكهربائيه', 2, 1),
(3, 'liv', 'ريسبشن', 3, 1),
(4, 'off', 'سفره وكراسى', 4, 1);

-- --------------------------------------------------------

--
-- Table structure for table `leads`
--

CREATE TABLE `leads` (
  `id` int(11) NOT NULL,
  `client_name` varchar(150) NOT NULL,
  `phone` varchar(50) NOT NULL,
  `service_type` varchar(100) NOT NULL DEFAULT '',
  `message` text DEFAULT NULL,
  `status` enum('new','contacted','completed','archived') NOT NULL DEFAULT 'new',
  `ip_address` varchar(45) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `materials`
--

CREATE TABLE `materials` (
  `id` int(11) NOT NULL,
  `icon` varchar(50) NOT NULL,
  `title` varchar(150) NOT NULL,
  `description` text NOT NULL,
  `sort_order` int(11) NOT NULL DEFAULT 0,
  `is_active` tinyint(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `materials`
--

INSERT INTO `materials` (`id`, `icon`, `title`, `description`, `sort_order`, `is_active`) VALUES
(1, '🪵', 'الخشب الطبيعي', 'فخامة ومتانة وعمر طويل، مناسب للغرف الرئيسية والقطع المميزة.', 1, 1),
(2, '🧱', 'MDF و HDF', 'سطح ناعم وتشطيبات متعددة بسعر اقتصادي، مع الحرص على خامات عالية الكثافة.', 2, 1),
(3, '✨', 'أكريليك وهاي جلوس', 'لمعة عصرية للمطابخ والدواليب، سهل التنظيف ومقاوم للخدش.', 3, 1),
(4, '🪨', 'رخام وجرانيت وكوارتز', 'أسطح للمطابخ والكونسول والطاولات تتحمل الحرارة والاستخدام.', 4, 1),
(5, '🧵', 'أقمشة وجلود', 'خامات للمفروشات تقاوم البقع والاستخدام اليومي وتعطي راحة.', 5, 1),
(6, '💡', 'إضاءة LED', 'إضاءة مخفية وسبوتات موفرة للطاقة تبرز التفاصيل وتغير الجو.', 6, 1);

-- --------------------------------------------------------

--
-- Table structure for table `packages`
--

CREATE TABLE `packages` (
  `id` int(11) NOT NULL,
  `title` varchar(150) NOT NULL,
  `features` text NOT NULL,
  `is_hot` tinyint(1) NOT NULL DEFAULT 0,
  `badge_text` varchar(100) NOT NULL DEFAULT '',
  `btn_text` varchar(100) NOT NULL DEFAULT 'اطلب العرض',
  `sort_order` int(11) NOT NULL DEFAULT 0,
  `is_active` tinyint(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `packages`
--

INSERT INTO `packages` (`id`, `title`, `features`, `is_hot`, `badge_text`, `btn_text`, `sort_order`, `is_active`) VALUES
(1, 'تصميم فقط', 'مخططات ومقاسات\nتصور ثلاثي الأبعاد\nلوحة ألوان وخامات\nتعديلات على التصميم', 0, '', 'اطلب العرض', 1, 1),
(2, 'تصميم وتنفيذ', 'كل ما في باقة التصميم\nتصنيع الأثاث والتركيب\nإشراف كامل على الموقع\nضمان على التنفيذ', 1, 'الأكثر طلباً', 'اطلب العرض', 2, 1),
(3, 'تسليم مفتاح', 'تشطيب وديكور كامل\nأثاث وإضاءة وستاير ويفى وكهربائيه\nتنسيق نهائي للمكان\nتسلم وتسكن مباشرة', 0, '', 'اطلب العرض', 3, 1);

-- --------------------------------------------------------

--
-- Table structure for table `process_steps`
--

CREATE TABLE `process_steps` (
  `id` int(11) NOT NULL,
  `step_num` varchar(20) NOT NULL,
  `title` varchar(150) NOT NULL,
  `description` text NOT NULL,
  `sort_order` int(11) NOT NULL DEFAULT 0,
  `is_active` tinyint(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `process_steps`
--

INSERT INTO `process_steps` (`id`, `step_num`, `title`, `description`, `sort_order`, `is_active`) VALUES
(1, '01', 'الاستشارة', 'نتكلم عن احتياجاتك وذوقك وميزانيتك، ونعاين المكان أو نستلم المقاسات.', 1, 1),
(2, '02', 'التصميم', 'نجهز الفكرة والمخططات واللوحة اللونية وتصور ثلاثي الأبعاد.', 2, 1),
(3, '03', 'التسعير والاعتماد', 'نقدم عرض سعر واضح بالبنود، وتعتمد التصميم قبل البدء.', 3, 1),
(4, '04', 'التنفيذ', 'تصنيع وتركيب بإشراف مباشر وجدول زمني متفق عليه.', 4, 1),
(5, '05', 'التسليم والضمان', 'مراجعة نهائية لكل التفاصيل وتسليم المكان جاهزاً مع ضمان على التنفيذ.', 5, 1);

-- --------------------------------------------------------

--
-- Table structure for table `services`
--

CREATE TABLE `services` (
  `id` int(11) NOT NULL,
  `icon` varchar(50) NOT NULL,
  `title` varchar(150) NOT NULL,
  `description` text NOT NULL,
  `is_main` tinyint(1) NOT NULL DEFAULT 0,
  `sort_order` int(11) NOT NULL DEFAULT 0,
  `is_active` tinyint(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `services`
--

INSERT INTO `services` (`id`, `icon`, `title`, `description`, `is_main`, `sort_order`, `is_active`) VALUES
(1, '🪟', 'الستاير ويفى وكهربائيه', 'ستاير ويفى وكهربائيه مخمل وشيفون وبلاك آوت ورول وزيبرا وروماني، تفصيل على المقاس مع تركيب نظيف وسكك وإكسسوارات مختارة.', 1, 1, 1),
(2, '🛋️', 'الكنب', 'كنب مودرن وكلاسيك وركنات بتصميم حسب مساحتك، بهيكل قوي وإسفنج عالي الكثافة وأقمشة تتحمل الاستخدام.', 1, 2, 1),
(3, '🏛️', 'المجالس', 'مجالس عربية وأرضية وخليجية بتفصيل فاخر، مع مخدات ومساند وتنسيق كامل مع الستاير ويفى وكهربائيه والإضاءة.', 1, 3, 1),
(4, '🧵', 'التنجيد والتجديد', 'تجديد الكنب والكراسي القديمة بأقمشة وإسفنج جديد.', 0, 4, 1),
(5, '🏠', 'الديكور الداخلي', 'تنسيق متكامل للمكان بالألوان والإضاءة والإكسسوارات.', 0, 5, 1),
(6, '📐', 'تصاميم ثلاثية الأبعاد', 'تشوف الشكل النهائي قبل التنفيذ.', 0, 6, 1);

-- --------------------------------------------------------

--
-- Table structure for table `settings`
--

CREATE TABLE `settings` (
  `setting_key` varchar(100) NOT NULL,
  `setting_value` longtext DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `settings`
--

INSERT INTO `settings` (`setting_key`, `setting_value`) VALUES
('about_p1', 'أنا المهندس محمود هاشم رشوان، متخصص في تصميم وتنفيذ الأثاث والديكور الداخلي. أؤمن أن البيت مش مجرد جدران وقطع أثاث، بل مساحة تعبّر عن صاحبها وتريّحه كل يوم.'),
('about_p2', 'أبدأ دايماً بالاستماع إليك: طريقة معيشتك، وعدد أفراد الأسرة، والألوان اللي بتحبها، وميزانيتك. بعدها أحوّل ده كله لتصميم عملي وجميل، وأتابع التنفيذ بنفسي لحد آخر تفصيلة عشان النتيجة تطابق الصور اللي اتفقنا عليها.'),
('about_p3', 'شغلي يجمع بين الشكل الجميل والاستخدام العملي: استغلال ذكي للمساحات الصغيرة، وخامات تتحمل الاستخدام اليومي، وتشطيبات نظيفة تدوم سنين.'),
('about_title', 'من أنا'),
('contact_lead', 'ابعت لي تفاصيل مشروعك وهرد عليك في أقرب وقت.'),
('contact_options', 'غرفة نوم|مطبخ|ريسبشن|شقة كاملة|مكتب / محل|أخرى'),
('contact_title', 'ابدأ مشروعك الآن'),
('cta_band_btn', 'ابدأ الآن'),
('cta_band_sub', 'ابعت مقاسات مكانك أو صورة له، وهنرجعلك بتصور مبدئي.'),
('cta_band_title', 'عندك فكرة؟ خلينا نحولها لواقع'),
('designer_name', 'GMT Web'),
('designer_url', 'https://www.facebook.com/share/199H6ZiBeM/'),
('faq_title', 'أسئلة شائعة'),
('footer_copy', '© جميع الحقوق محفوظة - المهندس محمود هاشم رشوان'),
('gallery_lead', 'نماذج من مشاريعنا. اضغط على أي صورة لعرضها بالحجم الكامل.'),
('gallery_title', 'معرض الأعمال'),
('hero_btn1_text', 'احجز استشارتك'),
('hero_btn2_text', 'شاهد أعمالنا'),
('hero_sub', 'متخصص في تصميم وتنفيذ الستاير ويفى وكهربائيه والكنب والمجالس العربية الفاخرة، بخامات مختارة وتفصيل دقيق على مقاس مكانك. من أول فكرة لحد التركيب والتسليم.'),
('hero_tag', 'مهندس ديكور وأثاث | ستاير ويفى وكهربائيه • كنب • مجالس'),
('hero_title_before', 'نحوّل مساحتك إلى'),
('hero_title_gold', 'تحفة فنية'),
('hero_typed_words', 'أثاث بتصميم يشبهك|ديكور يعكس شخصيتك|تفاصيل تصنع الفرق|راحة وجمال في كل ركن'),
('instagram_url', 'https://www.instagram.com/marhaba_m.d_decoation?evlk=aGk2ZTdqN3Q2cTJj'),
('map_url', 'https://www.google.com/maps?q=26.2733871,50.1922533&z=17&hl=en'),
('marquee_items', 'ستاير ويفى وكهربائيه|كنب|مجالس عربية|مجالس أرضية|ستاير ويفى وكهربائيه رول|ستاير ويفى وكهربائيه مخمل|تنجيد|ديكور داخلي'),
('materials_lead', 'نختار الخامة المناسبة لاستخدامك وميزانيتك، ونوضح لك الفرق بصراحة.'),
('materials_title', 'الخامات اللي بنشتغل بيها'),
('member_icon', '🏅'),
('member_label', 'رقم العضوية:'),
('member_number', '93,0037'),
('member_show', '1'),
('member_title', 'عضو الهيئة السعودية للمهندسين'),
('meta_desc', 'تصميم وتنفيذ الأثاث والديكور الداخلي للشقق والفيلات والمحلات والمكاتب.'),
('nav_brand', 'المهندس للأثاث والديكور'),
('packages_lead', 'الأسعار حسب المساحة والخامات، تواصل معنا لعرض سعر دقيق.'),
('packages_title', 'باقات الخدمة'),
('page_title', 'المهندس محمود هاشم رشوان | تصميم أثاث وديكور داخلي'),
('phone_display', '0509268142'),
('phone_intl', '+966509268142'),
('process_lead', 'خطوات واضحة من أول تواصل لحد التسليم.'),
('process_title', 'إزاي بنشتغل؟'),
('services_lead', 'كل ما تحتاجه لمكان متكامل، تحت إشراف مهندس واحد.'),
('services_title', 'خدماتنا'),
('site_views', '8'),
('snapchat_url', 'https://www.snapchat.com/add/mhmwdhshm_rshwn'),
('styles_lead', 'اختار الستايل اللي يشبهك، ولو مش متأكد هنساعدك تحدده.'),
('styles_title', 'أنماط الديكور'),
('testimonials_note', '* ضع آراء عملائك الحقيقية مكان هذه النماذج.'),
('testimonials_title', 'آراء عملائنا'),
('tiktok_url', 'https://www.tiktok.com/@abuzyadmahammud'),
('whatsapp_number', '966509268142'),
('why_title', 'ليه تختارنا؟');

-- --------------------------------------------------------

--
-- Table structure for table `stats`
--

CREATE TABLE `stats` (
  `id` int(11) NOT NULL,
  `number_val` int(11) NOT NULL,
  `label` varchar(150) NOT NULL,
  `sort_order` int(11) NOT NULL DEFAULT 0,
  `is_active` tinyint(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `stats`
--

INSERT INTO `stats` (`id`, `number_val`, `label`, `sort_order`, `is_active`) VALUES
(1, 150, '+ مشروع منفذ', 1, 1),
(2, 8, '+ سنوات خبرة', 2, 1),
(3, 100, '% رضا العملاء', 3, 1),
(4, 24, 'ساعة للرد على استفسارك', 4, 1);

-- --------------------------------------------------------

--
-- Table structure for table `testimonials`
--

CREATE TABLE `testimonials` (
  `id` int(11) NOT NULL,
  `quote_text` text NOT NULL,
  `client_name` varchar(150) NOT NULL,
  `sort_order` int(11) NOT NULL DEFAULT 0,
  `is_active` tinyint(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `testimonials`
--

INSERT INTO `testimonials` (`id`, `quote_text`, `client_name`, `sort_order`, `is_active`) VALUES
(1, 'التصميم طلع أحلى من الصور اللي شفتها، والتنفيذ كان في ميعاده بالظبط.', 'عميلة - شقة تجمع', 1, 1),
(2, 'استغل مساحة المطبخ الصغيرة بشكل مذهل، وكل حاجة ليها مكان.', 'عميل - مطبخ', 2, 1),
(3, 'تعامل محترم وأسعار واضحة من الأول، ومفيش أي مفاجآت في الآخر.', 'عميل - فيلا', 3, 1);

-- --------------------------------------------------------

--
-- Table structure for table `why_us`
--

CREATE TABLE `why_us` (
  `id` int(11) NOT NULL,
  `icon` varchar(50) NOT NULL DEFAULT '✔',
  `title` varchar(150) NOT NULL,
  `description` text NOT NULL,
  `sort_order` int(11) NOT NULL DEFAULT 0,
  `is_active` tinyint(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `why_us`
--

INSERT INTO `why_us` (`id`, `icon`, `title`, `description`, `sort_order`, `is_active`) VALUES
(1, '✔', 'تصميم يخصك أنت', 'مفيش قوالب جاهزة، كل مشروع بيتصمم من الصفر.', 1, 1),
(2, '✔', 'خامات مضمونة', 'نختار موردين موثوقين وننصحك بأفضل خامة لكل ميزانية.', 2, 1),
(3, '✔', 'التزام بالمواعيد', 'جدول زمني واضح ومتابعة مستمرة حتى التسليم.', 3, 1),
(4, '✔', 'أسعار شفافة', 'بنود مكتوبة بدون مفاجآت أو تكاليف مخفية.', 4, 1),
(5, '✔', 'استغلال المساحات', 'حلول ذكية للشقق الصغيرة تعطيك مساحة أكبر وتخزين أكثر.', 5, 1),
(6, '✔', 'خدمة بعد التسليم', 'ضمان ومتابعة وصيانة لو احتجت أي تعديل.', 6, 1);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admins`
--
ALTER TABLE `admins`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- Indexes for table `decor_styles`
--
ALTER TABLE `decor_styles`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `faqs`
--
ALTER TABLE `faqs`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `gallery`
--
ALTER TABLE `gallery`
  ADD PRIMARY KEY (`id`),
  ADD KEY `category_slug` (`category_slug`);

--
-- Indexes for table `gallery_categories`
--
ALTER TABLE `gallery_categories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `slug` (`slug`);

--
-- Indexes for table `leads`
--
ALTER TABLE `leads`
  ADD PRIMARY KEY (`id`),
  ADD KEY `status` (`status`);

--
-- Indexes for table `materials`
--
ALTER TABLE `materials`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `packages`
--
ALTER TABLE `packages`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `process_steps`
--
ALTER TABLE `process_steps`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `services`
--
ALTER TABLE `services`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `settings`
--
ALTER TABLE `settings`
  ADD PRIMARY KEY (`setting_key`);

--
-- Indexes for table `stats`
--
ALTER TABLE `stats`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `testimonials`
--
ALTER TABLE `testimonials`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `why_us`
--
ALTER TABLE `why_us`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admins`
--
ALTER TABLE `admins`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `decor_styles`
--
ALTER TABLE `decor_styles`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `faqs`
--
ALTER TABLE `faqs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `gallery`
--
ALTER TABLE `gallery`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=64;

--
-- AUTO_INCREMENT for table `gallery_categories`
--
ALTER TABLE `gallery_categories`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `leads`
--
ALTER TABLE `leads`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `materials`
--
ALTER TABLE `materials`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `packages`
--
ALTER TABLE `packages`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `process_steps`
--
ALTER TABLE `process_steps`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `services`
--
ALTER TABLE `services`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `stats`
--
ALTER TABLE `stats`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `testimonials`
--
ALTER TABLE `testimonials`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `why_us`
--
ALTER TABLE `why_us`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
