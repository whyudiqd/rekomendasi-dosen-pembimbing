-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Oct 20, 2025 at 05:22 PM
-- Server version: 8.0.43
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `db_rekomendasi`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `id` int NOT NULL,
  `nama` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `username` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `password` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `foto` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`id`, `nama`, `username`, `password`, `foto`) VALUES
(4, 'Administrator', 'admin', '$2y$10$cNpbgy6nQ/yz7lGy4u7.huiiHb5sj8xrKwCPcGJ5gBHDmAZqp3eNK', 'profil.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `auth_group`
--

CREATE TABLE `auth_group` (
  `id` int NOT NULL,
  `name` varchar(150) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `auth_group_permissions`
--

CREATE TABLE `auth_group_permissions` (
  `id` bigint NOT NULL,
  `group_id` int NOT NULL,
  `permission_id` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `auth_permission`
--

CREATE TABLE `auth_permission` (
  `id` int NOT NULL,
  `name` varchar(255) NOT NULL,
  `content_type_id` int NOT NULL,
  `codename` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `auth_permission`
--

INSERT INTO `auth_permission` (`id`, `name`, `content_type_id`, `codename`) VALUES
(1, 'Can add log entry', 1, 'add_logentry'),
(2, 'Can change log entry', 1, 'change_logentry'),
(3, 'Can delete log entry', 1, 'delete_logentry'),
(4, 'Can view log entry', 1, 'view_logentry'),
(5, 'Can add permission', 2, 'add_permission'),
(6, 'Can change permission', 2, 'change_permission'),
(7, 'Can delete permission', 2, 'delete_permission'),
(8, 'Can view permission', 2, 'view_permission'),
(9, 'Can add group', 3, 'add_group'),
(10, 'Can change group', 3, 'change_group'),
(11, 'Can delete group', 3, 'delete_group'),
(12, 'Can view group', 3, 'view_group'),
(13, 'Can add user', 4, 'add_user'),
(14, 'Can change user', 4, 'change_user'),
(15, 'Can delete user', 4, 'delete_user'),
(16, 'Can view user', 4, 'view_user'),
(17, 'Can add content type', 5, 'add_contenttype'),
(18, 'Can change content type', 5, 'change_contenttype'),
(19, 'Can delete content type', 5, 'delete_contenttype'),
(20, 'Can view content type', 5, 'view_contenttype'),
(21, 'Can add session', 6, 'add_session'),
(22, 'Can change session', 6, 'change_session'),
(23, 'Can delete session', 6, 'delete_session'),
(24, 'Can view session', 6, 'view_session'),
(25, 'Can add dosen', 7, 'add_dosen'),
(26, 'Can change dosen', 7, 'change_dosen'),
(27, 'Can delete dosen', 7, 'delete_dosen'),
(28, 'Can view dosen', 7, 'view_dosen'),
(29, 'Can add mahasiswa', 8, 'add_mahasiswa'),
(30, 'Can change mahasiswa', 8, 'change_mahasiswa'),
(31, 'Can delete mahasiswa', 8, 'delete_mahasiswa'),
(32, 'Can view mahasiswa', 8, 'view_mahasiswa'),
(33, 'Can add rekomendasi', 9, 'add_rekomendasi'),
(34, 'Can change rekomendasi', 9, 'change_rekomendasi'),
(35, 'Can delete rekomendasi', 9, 'delete_rekomendasi'),
(36, 'Can view rekomendasi', 9, 'view_rekomendasi');

-- --------------------------------------------------------

--
-- Table structure for table `auth_user`
--

CREATE TABLE `auth_user` (
  `id` int NOT NULL,
  `password` varchar(128) NOT NULL,
  `last_login` datetime(6) DEFAULT NULL,
  `is_superuser` tinyint(1) NOT NULL,
  `username` varchar(150) NOT NULL,
  `first_name` varchar(150) NOT NULL,
  `last_name` varchar(150) NOT NULL,
  `email` varchar(254) NOT NULL,
  `is_staff` tinyint(1) NOT NULL,
  `is_active` tinyint(1) NOT NULL,
  `date_joined` datetime(6) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `auth_user`
--

INSERT INTO `auth_user` (`id`, `password`, `last_login`, `is_superuser`, `username`, `first_name`, `last_name`, `email`, `is_staff`, `is_active`, `date_joined`) VALUES
(1, 'pbkdf2_sha256$1000000$XR3j4iwR1scavPlAShlRj7$NlDdaIoWZysskTmAEi5aXPZre5sIFxN6pxLc2GNJ5AY=', '2025-08-23 14:21:00.818039', 1, 'admin123', '', '', 'admin123@gmail.com', 1, 1, '2025-08-22 17:14:30.150087'),
(2, 'pbkdf2_sha256$1000000$H7oma4FBgfcBexzIUSwpMb$dH8lk/Nu2QXUQeGwkfm7VqLpq+XKLoiwM/yt3jX+UBs=', NULL, 0, 'tester', '', '', '', 0, 1, '2025-08-23 14:18:32.553660');

-- --------------------------------------------------------

--
-- Table structure for table `auth_user_groups`
--

CREATE TABLE `auth_user_groups` (
  `id` bigint NOT NULL,
  `user_id` int NOT NULL,
  `group_id` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `auth_user_user_permissions`
--

CREATE TABLE `auth_user_user_permissions` (
  `id` bigint NOT NULL,
  `user_id` int NOT NULL,
  `permission_id` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `django_admin_log`
--

CREATE TABLE `django_admin_log` (
  `id` int NOT NULL,
  `action_time` datetime(6) NOT NULL,
  `object_id` longtext,
  `object_repr` varchar(200) NOT NULL,
  `action_flag` smallint UNSIGNED NOT NULL,
  `change_message` longtext NOT NULL,
  `content_type_id` int DEFAULT NULL,
  `user_id` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `django_content_type`
--

CREATE TABLE `django_content_type` (
  `id` int NOT NULL,
  `app_label` varchar(100) NOT NULL,
  `model` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `django_content_type`
--

INSERT INTO `django_content_type` (`id`, `app_label`, `model`) VALUES
(1, 'admin', 'logentry'),
(3, 'auth', 'group'),
(2, 'auth', 'permission'),
(4, 'auth', 'user'),
(5, 'contenttypes', 'contenttype'),
(6, 'sessions', 'session'),
(7, 'sistem', 'dosen'),
(8, 'sistem', 'mahasiswa'),
(9, 'sistem', 'rekomendasi');

-- --------------------------------------------------------

--
-- Table structure for table `django_migrations`
--

CREATE TABLE `django_migrations` (
  `id` bigint NOT NULL,
  `app` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `applied` datetime(6) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `django_migrations`
--

INSERT INTO `django_migrations` (`id`, `app`, `name`, `applied`) VALUES
(1, 'contenttypes', '0001_initial', '2025-08-21 15:45:42.191042'),
(2, 'auth', '0001_initial', '2025-08-21 15:45:42.606587'),
(3, 'admin', '0001_initial', '2025-08-21 15:45:42.705218'),
(4, 'admin', '0002_logentry_remove_auto_add', '2025-08-21 15:45:42.712208'),
(5, 'admin', '0003_logentry_add_action_flag_choices', '2025-08-21 15:45:42.723441'),
(6, 'contenttypes', '0002_remove_content_type_name', '2025-08-21 15:45:42.793912'),
(7, 'auth', '0002_alter_permission_name_max_length', '2025-08-21 15:45:42.824878'),
(8, 'auth', '0003_alter_user_email_max_length', '2025-08-21 15:45:42.859379'),
(9, 'auth', '0004_alter_user_username_opts', '2025-08-21 15:45:42.866620'),
(10, 'auth', '0005_alter_user_last_login_null', '2025-08-21 15:45:42.914139'),
(11, 'auth', '0006_require_contenttypes_0002', '2025-08-21 15:45:42.916883'),
(12, 'auth', '0007_alter_validators_add_error_messages', '2025-08-21 15:45:42.925317'),
(13, 'auth', '0008_alter_user_username_max_length', '2025-08-21 15:45:42.953373'),
(14, 'auth', '0009_alter_user_last_name_max_length', '2025-08-21 15:45:42.977866'),
(15, 'auth', '0010_alter_group_name_max_length', '2025-08-21 15:45:43.002784'),
(16, 'auth', '0011_update_proxy_permissions', '2025-08-21 15:45:43.010906'),
(17, 'auth', '0012_alter_user_first_name_max_length', '2025-08-21 15:45:43.033689'),
(18, 'sessions', '0001_initial', '2025-08-21 15:45:43.072174'),
(19, 'sistem', '0001_initial', '2025-08-21 15:45:43.174620');

-- --------------------------------------------------------

--
-- Table structure for table `django_session`
--

CREATE TABLE `django_session` (
  `session_key` varchar(40) NOT NULL,
  `session_data` longtext NOT NULL,
  `expire_date` datetime(6) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `django_session`
--

INSERT INTO `django_session` (`session_key`, `session_data`, `expire_date`) VALUES
('3eczxfljumxmnyjfj7tjztdtfmb9kpc5', '.eJxVjDsOwjAQBe_iGlnrL4aSPmewvLs2DiBHipMKcXcSKQW0b2beW8S0LjWuPc9xZHEVSpx-N0z0zG0H_EjtPkma2jKPKHdFHrTLYeL8uh3u30FNvW410sUX0MZYC8V7T86FpBOS0xk8cGGtDDgKZx0QrMdNcsooBjKlaCU-X8t6Nyc:1upp76:-4DD9oq2P2XzBck-mFp1yp0QTKoOzv8RRSsLMb7tMvA', '2025-09-06 14:21:00.824237');

-- --------------------------------------------------------

--
-- Table structure for table `dosen`
--

CREATE TABLE `dosen` (
  `id` int NOT NULL,
  `nama` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `bidang_keahlian` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `email` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `jumlah_bimbingan` int DEFAULT '0'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `dosen`
--

INSERT INTO `dosen` (`id`, `nama`, `bidang_keahlian`, `email`, `jumlah_bimbingan`) VALUES
(4, 'Aswian Editri S., MT', 'emrograman Lanjutan dan Rekayasa Perangkat Lunak', 'AswianEditri@gmail.com', 0),
(5, 'Indra Gunawan, ST., MPd., M.Kom', 'Teknologi IoT.\r\nRobotika.\r\nImage Processing.\r\nMikrokontroller.\r\nJaringan Komputer Lanjut.\r\nANALISIS DAN PERANCANGAN PERANGKAT LUNAK.\r\nMACHINE LEARNING.\r\nRANGKAIAN LOGIKA.\r\nELEKTRONIKA DASAR.\r\nTEKNOLOGI SENSOR.\r\nSISTEM DIGITAL.\r\nPENGANTAR TEKNIK KOMPUTER.\r\nFISIKA DASAR.\r\nBahasa Rakitan.\r\nMikroprosesor.\r\nKOMUNIKASI DATA.', 'contoh1@gmail.com', 0),
(6, 'Mahfuz, SE., M.Kom', 'Literasi Digital.\r\nEtika Profesi.\r\nSistem Pendukung Keputusan.\r\nFinancial Technology.\r\nSistem Informasi Manajemen.\r\nOrganisasi &amp; Arsitektur Komputer.\r\nKEWIRAUSAHAAN TI.\r\nWAWASAN INTERNET.\r\nINTERAKSI MANUSIA KOMPUTER.\r\nPENGANTAR SISTEM & TEKNOLOGI INFORMASI.\r\nANALISIS DAN PERANCANGAN PERANGKAT LUNAK.', 'contoh2@gmail.com', 0),
(7, 'Muhammad Wasil, SE., M.Kom', 'Organisasi & Arsitektur Komputer.\r\nAnalisis & Perancangan Perangkat Lunak.\r\nSistem Cerdas.\r\nInteraksi Manusia Komputer.\r\nImage Processing.\r\nEtika Profesi.\r\nRISET OPERASI.\r\nE-Business.\r\nSISTEM PAKAR.\r\nRekayasa Perangkat Lunak.\r\nENTERPRISE RESOURCE PLANNING.\r\nMETODOLOGI PENELITIAN.\r\nKEWIRAUSAHAAN TI.\r\nTATA KELOLA IT.\r\nPENGADAAN INFRASTRUKTUR TEKNOLOGI INFORMASI.\r\nDATA MINING.\r\nBUSINESS INTELLIGENT.', 'contoh3@gmail.com', 0),
(8, 'Hamzan Ahmadi, M.Kom', 'Keamanan Perangkat Lunak dan Secure Software', 'contoh4@gmail.com', 0),
(9, 'Suhartini, SE., M.Kom', 'Data Mining.\r\nRekayasa Perangkat Lunak.\r\nKewirausahaan TI.\r\nInteraksi Manusia Komputer.\r\nE-BUSINESS.\r\nTEKNOLOGI INFORMASI UNTUK KEMASLAHATAN UMMAT.\r\nKewarganegaraan.\r\nSISTEM PENDUKUNG KEPUTUSAN.\r\nSISTEM PAKAR.\r\nKAPITA SELEKTA.\r\nSistem Informasi Manajemen.', 'contoh5@gmail.com', 0),
(10, 'H. Muh. Farid Wajdi, M.Kom', 'Pemrograman Visual.\r\nSistem Basis Data.\r\nBig Data.\r\nIMAGE PROCESSING.\r\nAnalisis &amp; Perancangan Perangkat Lunak.\r\nPERANCANGAN WEB.\r\nIMAGE PROCESSING.\r\nMACHINE LEARNING.\r\nKEAMANAN SISTEM INFORMASI.\r\nKEAMANAN PERANGKAT LUNAK.', 'contoh6@gmail.com', 0),
(11, 'Yupi Kuspandi Putra, M.Kom', 'Desain Grafis & Visualisasi', 'contoh7@gmail.com', 0),
(12, 'Aris Sudianto, M.Kom', 'Dasar Pemrograman. \r\npemrograman Lanjut. \r\nRekayasa Perangkat Lunak. \r\nAnalisis & Perancangan Perangkat Lunak. \r\nPengantar Teknologi Informasi. \r\nMachine Learning. \r\nOrganisasi & Arsitektur Komputer. \r\nSistem Basis Data. \r\nSistem Operasi. \r\nKOMPUTASI PARALEL & TERDISTRIBUSI. \r\nAnalisis &amp; Perancangan Perangkat Lunak. \r\nINTERAKSI MANUSIA KOMPUTER. \r\nLiterasi Digital. \r\nPERANCANGAN WEB. \r\nINTERAKSI MANUSIA KOMPUTER. \r\nKOMPUTASI PARALEL & TERDISTRIBUSI.\r\nKeamanan Sistem Informasi.\r\nJARINGAN KOMPUTER LANJUT.\r\nALGORITMA.', 'contoh7@gmail.com', 0),
(13, 'Muh. Iqbal Sofyan, ST., M.Kom', 'Jaringan Komputer Lanjut', 'contoh9@example.com', 0),
(14, 'Bq. Andriska Candra P., M.Kom', 'Algoritma Lanjutan / Teori Algoritma', 'contoh10@gmail.com', 0),
(15, 'Imam Faturahman, M.Kom', 'Perancangan Web.\r\nSistem Pendukung Keputusan.\r\nPemrograman Web.\r\nTeori Bahasa &amp; Otomata.\r\nSistem Basis Data.\r\nKEWIRAUSAHAAN TI.\r\nE- Business.\r\nKOMPUTASI PARALEL & TERDISTRIBUSI.\r\nIMAGE PROCESSING.', 'contoh11@example.com', 0),
(16, 'Jumawal, M.Kom', 'Pemrograman Mobile.\r\nMikrokontroller.\r\nMachine Learning.', 'contoh12@example.com', 0),
(17, 'Zaenul Amri, M.Kom', 'Desain Grafis. \r\nVisualisasi.\r\nSistem Game.\r\nKeamanan Perangkat Lunak.\r\nJaringan Komputer Lanjut.', 'contoh13@example.com', 0),
(18, 'M. Nurul Wathani, M.Kom', 'Sistem Game.\r\nPemrograman Visual.\r\nBig Data.', 'contoh14@example.com', 0),
(19, 'DR. H. MUHAMMAD DJAMALUDDIN, B.E.,M.Kom.', 'Machine Learning. Sistem Cerdas. Computer Vision. IMAGE PROCESSING. PEMROGRAMAN LANJUT. TEORI BAHASA & OTOMATA. Pemrograman Berorientasi Objek.', 'contoh15@example.com', 0),
(20, 'LALU KERTAWIJAYA, M.Pd.', 'Bahasa Inggris.\r\nTI Untuk Kemaslahatan Ummat.\r\nKewirausahaan TI.\r\nAGAMA.', 'contoh15@gmail.com', 0),
(21, 'HARIANTO, M.Kom.', 'Jaringan Komputer.\r\nDasar Pemrograman.\r\nMikrokontroller.\r\nJaringan Komputer Lanjut.\r\nSISTEM OPERASI.\r\nKEAMANAN JARINGAN.\r\nRISET OPERASI.\r\nSistem Informasi Manajemen.', 'contoh17@gmail.com', 0),
(22, 'IDA WAHIDAH, M.Sc.', 'Matematika Diskrit.\r\nAljabar Linear.\r\nTI Untuk Kemaslahatan Ummat.', 'contoh18@gmail.com', 0),
(23, 'ZULKIPLI, M.Kom.', 'Pengantar Teknologi Informasi.\r\nSistem Operasi.\r\nSistem Basis Data.', 'contoh19@gmail.com', 0);

-- --------------------------------------------------------

--
-- Table structure for table `mahasiswa`
--

CREATE TABLE `mahasiswa` (
  `id` int NOT NULL,
  `nama` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `nim` varchar(9) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `username` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `password` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `prodi` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `mahasiswa`
--

INSERT INTO `mahasiswa` (`id`, `nama`, `nim`, `username`, `password`, `prodi`) VALUES
(10, 'Wahyudi', '210602122', 'Wahyudi', '$2y$10$hyesFMlVY.DBCJD.ciVlMuDMcYUjcR4PE9K5P63ZjxfTD2DFe5/6u', 'Informatika'),
(11, 'm. wahyudi rahmatul qodri', '210602015', '210602015', '$2y$10$tbEWxkFGy3QGOCfRA0rqPO3FR6gqgOLgUt4/qzu0xnVk/ITkERxPC', 'informatika'),
(12, 'mahasiswa', '123456789', '123456789', '$2y$10$HJIEQHbM2zfzaK7rFW5V.OBufOQSdonm51U8phXCjK/2INT11C1cG', 'informatika');

-- --------------------------------------------------------

--
-- Table structure for table `rekomendasi`
--

CREATE TABLE `rekomendasi` (
  `id` int NOT NULL,
  `skripsi_id` int NOT NULL,
  `dosen_id` int NOT NULL,
  `skor` float NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `rekomendasi`
--

INSERT INTO `rekomendasi` (`id`, `skripsi_id`, `dosen_id`, `skor`) VALUES
(8, 95, 14, 0.83);

-- --------------------------------------------------------

--
-- Table structure for table `sistem_dosen`
--

CREATE TABLE `sistem_dosen` (
  `id` bigint NOT NULL,
  `nama` varchar(100) NOT NULL,
  `keahlian` longtext NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `sistem_dosen`
--

INSERT INTO `sistem_dosen` (`id`, `nama`, `keahlian`) VALUES
(1, 'Dosen A', 'machine learning data mining text mining'),
(2, 'Dosen B', 'computer vision image processing deep learning'),
(3, 'Dosen C', 'sistem informasi basis data analisis sistem'),
(4, 'Dosen D', 'jaringan komputer keamanan siber cloud computing'),
(5, 'Dosen E', 'robotika artificial intelligence IoT');

-- --------------------------------------------------------

--
-- Table structure for table `sistem_mahasiswa`
--

CREATE TABLE `sistem_mahasiswa` (
  `id` bigint NOT NULL,
  `nama` varchar(100) NOT NULL,
  `nim` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `sistem_mahasiswa`
--

INSERT INTO `sistem_mahasiswa` (`id`, `nama`, `nim`) VALUES
(1, 'Mahasiswa 1', '123456789'),
(2, 'Mahasiswa 2', '987654321');

-- --------------------------------------------------------

--
-- Table structure for table `sistem_rekomendasi`
--

CREATE TABLE `sistem_rekomendasi` (
  `id` bigint NOT NULL,
  `skor` double NOT NULL,
  `tanggal` datetime(6) NOT NULL,
  `dosen_id` bigint NOT NULL,
  `mahasiswa_id` bigint NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `sistem_rekomendasi`
--

INSERT INTO `sistem_rekomendasi` (`id`, `skor`, `tanggal`, `dosen_id`, `mahasiswa_id`) VALUES
(1, 0.1973, '2025-08-21 16:17:02.285565', 1, 1),
(2, 0.1342, '2025-08-21 16:17:02.294014', 3, 1),
(3, 0.0638, '2025-08-21 16:17:02.296602', 2, 1),
(4, 0, '2025-08-21 16:17:02.298937', 4, 1),
(5, 0, '2025-08-21 16:17:02.301974', 5, 1);

-- --------------------------------------------------------

--
-- Table structure for table `skripsi`
--

CREATE TABLE `skripsi` (
  `id` int NOT NULL,
  `judul` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `kata_kunci` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci,
  `mahasiswa_id` int DEFAULT NULL,
  `status` enum('pending','diterima','ditolak') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'pending',
  `pilihan_dospem_1` int DEFAULT NULL,
  `pilihan_dospem_2` int DEFAULT NULL,
  `final_dosen_id` int DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `skripsi`
--

INSERT INTO `skripsi` (`id`, `judul`, `kata_kunci`, `mahasiswa_id`, `status`, `pilihan_dospem_1`, `pilihan_dospem_2`, `final_dosen_id`) VALUES
(95, 'PERANCANGAN SISTEM REKOMENDASI DOSEN PEMBIMBING SKRIPSI MENGGUNAKAN CONTENT-BASED FILTERING BERBASIS NATURAL LANGUAGE PROCESSING', 'Sistem rekomendasi merupakan salah satu bidang dalam kecerdasan buatan yang bertujuan memberikan saran atau usulan kepada pengguna berdasarkan preferensi, kebutuhan, atau karakteristik tertentu yang dimilikinya. Dalam konteks akademik, sistem rekomendasi dapat digunakan untuk mendukung proses penentuan dosen pembimbing skripsi yang sesuai dengan topik penelitian mahasiswa. Di Jurusan Informatika Universitas Hamzanwadi, proses pemilihan dosen pembimbing selama ini dilakukan oleh koordinator program studi dengan menelaah judul skripsi mahasiswa dan mencocokkannya dengan bidang keahlian dosen. Cara tersebut bersifat manual dan membutuhkan waktu serta ketelitian, terutama ketika jumlah mahasiswa dan dosen yang terlibat cukup banyak. Penelitian ini bertujuan untuk merancang sistem rekomendasi dosen pembimbing skripsi menggunakan pendekatan Content-Based Filtering (CBF) berbasis Natural Language Processing (NLP). Metode CBF digunakan untuk merekomendasikan dosen pembimbing berdasarkan kesamaan antara topik skripsi yang diajukan oleh mahasiswa dengan keahlian yang dimiliki dosen. Sedangkan NLP digunakan untuk mengolah teks pada topik skripsi dan keahlian dosen dalam bentuk dokumen teks, dengan menggunakan algoritma TF-IDF dan Cosine Similarity untuk menghitung tingkat kesamaan. Penelitian ini menghasilkan rancangan sistem rekomendasi yang dapat memberikan saran dosen pembimbing skripsi secara otomatis berdasarkan kecocokan antara topik penelitian dan keahlian dosen. Sistem ini diharapkan dapat membantu koordinator program studi dalam membuat keputusan yang lebih cepat, efisien, dan terukur, serta mempermudah pemilihan dosen pembimbing dengan dasar kesesuaian topik penelitian.', 11, 'diterima', 7, 14, NULL),
(96, 'Jaringan Komputer Lanjut', 'Jaringan', 11, 'ditolak', NULL, NULL, NULL),
(97, 'pengelompokan data mahasiswa menggunakan metode K-means', 'pengelompokan data mahasiswa menggunakan metode K-means', 10, 'pending', NULL, NULL, NULL),
(98, 'pengelompokan data mahasiswa menggunakan metode K-means', 'pengelompokan data mahasiswa menggunakan metode K-means', 10, 'pending', NULL, NULL, NULL),
(99, 'pengelompokan data mahasiswa menggunakan metode K-means', 'pengelompokan data mahasiswa menggunakan metode K-means', 10, 'pending', NULL, NULL, NULL),
(100, 'IMPLEMENTASI ALGORITMA K-MEANS UNTUK IDENTIFIKASI CALON PENERIMA BANTUAN SEMBAKO BERBASIS WEB DI PANCOR', 'Proses identifikasi calon penerima bantuan sosial sembako di Kelurahan Pancor, Kabupaten Lombok Timur, masih menghadapi berbagai kendala seperti ketidaktepatan sasaran dan kurangnya transparansi akibat proses pendataan yang konvensional. Penelitian ini bertujuan untuk merancang dan membangun sebuah sistem berbasis web yang mampu mengidentifikasi calon penerima bantuan secara lebih objektif dan efisien dengan mengimplementasikan algoritma K-Means. Metode penelitian yang digunakan adalah metode prototyping, yang mencakup tahap pengumpulan data sosial ekonomi masyarakat dari kantor kelurahan, studi pustaka, serta pengembangan dan pengujian sistem. Sistem ini mengklasifikasikan data masyarakat berdasarkan lima indikator utama: jumlah pendapatan, jenis pekerjaan, jumlah tanggungan, tingkat pendidikan, dan kondisi tempat tinggal. Hasil dari implementasi sistem menunjukkan bahwa algoritma K-Means berhasil mengelompokkan data calon penerima ke dalam tiga kategori, yaitu \"Sangat Layak\", \"Layak\", dan \"Tidak Layak\". Sistem ini menyediakan antarmuka yang ramah pengguna, meliputi fitur untuk analisis data, visualisasi hasil klasterisasi dalam bentuk tabel dan grafik, serta fungsionalitas untuk menambah data baru. Pengujian yang dilakukan dengan metode black-box testing menunjukkan bahwa seluruh fungsionalitas sistem berjalan sesuai dengan yang diharapkan dan tanpa error. Dengan demikian, sistem ini dapat menjadi solusi praktis bagi pemerintah kelurahan untuk meningkatkan akurasi, transparansi, dan efisiensi dalam proses distribusi bantuan sembako, sekaligus menjadi dasar untuk pengambilan keputusan yang berbasis data.\nKata Kunci: Bantuan Sosial, K-Means, Klasterisasi, Prototyping, Sembako.', 12, 'pending', NULL, NULL, NULL),
(101, 'IMPLEMENTASI ALGORITMA K-MEANS UNTUK IDENTIFIKASI CALON PENERIMA BANTUAN SEMBAKO BERBASIS WEB DI PANCOR', 'Proses identifikasi calon penerima bantuan sosial sembako di Kelurahan Pancor, Kabupaten Lombok Timur, masih menghadapi berbagai kendala seperti ketidaktepatan sasaran dan kurangnya transparansi akibat proses pendataan yang konvensional. Penelitian ini bertujuan untuk merancang dan membangun sebuah sistem berbasis web yang mampu mengidentifikasi calon penerima bantuan secara lebih objektif dan efisien dengan mengimplementasikan algoritma K-Means. Metode penelitian yang digunakan adalah metode prototyping, yang mencakup tahap pengumpulan data sosial ekonomi masyarakat dari kantor kelurahan, studi pustaka, serta pengembangan dan pengujian sistem. Sistem ini mengklasifikasikan data masyarakat berdasarkan lima indikator utama: jumlah pendapatan, jenis pekerjaan, jumlah tanggungan, tingkat pendidikan, dan kondisi tempat tinggal. Hasil dari implementasi sistem menunjukkan bahwa algoritma K-Means berhasil mengelompokkan data calon penerima ke dalam tiga kategori, yaitu \"Sangat Layak\", \"Layak\", dan \"Tidak Layak\". Sistem ini menyediakan antarmuka yang ramah pengguna, meliputi fitur untuk analisis data, visualisasi hasil klasterisasi dalam bentuk tabel dan grafik, serta fungsionalitas untuk menambah data baru. Pengujian yang dilakukan dengan metode black-box testing menunjukkan bahwa seluruh fungsionalitas sistem berjalan sesuai dengan yang diharapkan dan tanpa error. Dengan demikian, sistem ini dapat menjadi solusi praktis bagi pemerintah kelurahan untuk meningkatkan akurasi, transparansi, dan efisiensi dalam proses distribusi bantuan sembako, sekaligus menjadi dasar untuk pengambilan keputusan yang berbasis data.\nKata Kunci: Bantuan Sosial, K-Means, Klasterisasi, Prototyping, Sembako.', 12, 'pending', NULL, NULL, NULL),
(102, 'IMPLEMENTASI ALGORITMA K-MEANS UNTUK IDENTIFIKASI CALON PENERIMA BANTUAN SEMBAKO BERBASIS WEB DI PANCOR', 'Proses identifikasi calon penerima bantuan sosial sembako di Kelurahan Pancor, Kabupaten Lombok Timur, masih menghadapi berbagai kendala seperti ketidaktepatan sasaran dan kurangnya transparansi akibat proses pendataan yang konvensional. Penelitian ini bertujuan untuk merancang dan membangun sebuah sistem berbasis web yang mampu mengidentifikasi calon penerima bantuan secara lebih objektif dan efisien dengan mengimplementasikan algoritma K-Means. Metode penelitian yang digunakan adalah metode prototyping, yang mencakup tahap pengumpulan data sosial ekonomi masyarakat dari kantor kelurahan, studi pustaka, serta pengembangan dan pengujian sistem. Sistem ini mengklasifikasikan data masyarakat berdasarkan lima indikator utama: jumlah pendapatan, jenis pekerjaan, jumlah tanggungan, tingkat pendidikan, dan kondisi tempat tinggal. Hasil dari implementasi sistem menunjukkan bahwa algoritma K-Means berhasil mengelompokkan data calon penerima ke dalam tiga kategori, yaitu \"Sangat Layak\", \"Layak\", dan \"Tidak Layak\". Sistem ini menyediakan antarmuka yang ramah pengguna, meliputi fitur untuk analisis data, visualisasi hasil klasterisasi dalam bentuk tabel dan grafik, serta fungsionalitas untuk menambah data baru. Pengujian yang dilakukan dengan metode black-box testing menunjukkan bahwa seluruh fungsionalitas sistem berjalan sesuai dengan yang diharapkan dan tanpa error. Dengan demikian, sistem ini dapat menjadi solusi praktis bagi pemerintah kelurahan untuk meningkatkan akurasi, transparansi, dan efisiensi dalam proses distribusi bantuan sembako, sekaligus menjadi dasar untuk pengambilan keputusan yang berbasis data.\nKata Kunci: Bantuan Sosial, K-Means, Klasterisasi, Prototyping, Sembako.', 12, 'pending', NULL, NULL, NULL),
(103, 'IMPLEMENTASI ALGORITMA K-MEANS UNTUK IDENTIFIKASI CALON PENERIMA BANTUAN SEMBAKO BERBASIS WEB DI PANCOR', 'Proses identifikasi calon penerima bantuan sosial sembako di Kelurahan Pancor, Kabupaten Lombok Timur, masih menghadapi berbagai kendala seperti ketidaktepatan sasaran dan kurangnya transparansi akibat proses pendataan yang konvensional. Penelitian ini bertujuan untuk merancang dan membangun sebuah sistem berbasis web yang mampu mengidentifikasi calon penerima bantuan secara lebih objektif dan efisien dengan mengimplementasikan algoritma K-Means. Metode penelitian yang digunakan adalah metode prototyping, yang mencakup tahap pengumpulan data sosial ekonomi masyarakat dari kantor kelurahan, studi pustaka, serta pengembangan dan pengujian sistem. Sistem ini mengklasifikasikan data masyarakat berdasarkan lima indikator utama: jumlah pendapatan, jenis pekerjaan, jumlah tanggungan, tingkat pendidikan, dan kondisi tempat tinggal. Hasil dari implementasi sistem menunjukkan bahwa algoritma K-Means berhasil mengelompokkan data calon penerima ke dalam tiga kategori, yaitu \"Sangat Layak\", \"Layak\", dan \"Tidak Layak\". Sistem ini menyediakan antarmuka yang ramah pengguna, meliputi fitur untuk analisis data, visualisasi hasil klasterisasi dalam bentuk tabel dan grafik, serta fungsionalitas untuk menambah data baru. Pengujian yang dilakukan dengan metode black-box testing menunjukkan bahwa seluruh fungsionalitas sistem berjalan sesuai dengan yang diharapkan dan tanpa error. Dengan demikian, sistem ini dapat menjadi solusi praktis bagi pemerintah kelurahan untuk meningkatkan akurasi, transparansi, dan efisiensi dalam proses distribusi bantuan sembako, sekaligus menjadi dasar untuk pengambilan keputusan yang berbasis data.\nKata Kunci: Bantuan Sosial, K-Means, Klasterisasi, Prototyping, Sembako.', 12, 'pending', NULL, NULL, NULL),
(104, 'IMPLEMENTASI ALGORITMA K-MEANS UNTUK IDENTIFIKASI CALON PENERIMA BANTUAN SEMBAKO BERBASIS WEB DI PANCOR', 'Proses identifikasi calon penerima bantuan sosial sembako di Kelurahan Pancor, Kabupaten Lombok Timur, masih menghadapi berbagai kendala seperti ketidaktepatan sasaran dan kurangnya transparansi akibat proses pendataan yang konvensional. Penelitian ini bertujuan untuk merancang dan membangun sebuah sistem berbasis web yang mampu mengidentifikasi calon penerima bantuan secara lebih objektif dan efisien dengan mengimplementasikan algoritma K-Means. Metode penelitian yang digunakan adalah metode prototyping, yang mencakup tahap pengumpulan data sosial ekonomi masyarakat dari kantor kelurahan, studi pustaka, serta pengembangan dan pengujian sistem. Sistem ini mengklasifikasikan data masyarakat berdasarkan lima indikator utama: jumlah pendapatan, jenis pekerjaan, jumlah tanggungan, tingkat pendidikan, dan kondisi tempat tinggal. Hasil dari implementasi sistem menunjukkan bahwa algoritma K-Means berhasil mengelompokkan data calon penerima ke dalam tiga kategori, yaitu \"Sangat Layak\", \"Layak\", dan \"Tidak Layak\". Sistem ini menyediakan antarmuka yang ramah pengguna, meliputi fitur untuk analisis data, visualisasi hasil klasterisasi dalam bentuk tabel dan grafik, serta fungsionalitas untuk menambah data baru. Pengujian yang dilakukan dengan metode black-box testing menunjukkan bahwa seluruh fungsionalitas sistem berjalan sesuai dengan yang diharapkan dan tanpa error. Dengan demikian, sistem ini dapat menjadi solusi praktis bagi pemerintah kelurahan untuk meningkatkan akurasi, transparansi, dan efisiensi dalam proses distribusi bantuan sembako, sekaligus menjadi dasar untuk pengambilan keputusan yang berbasis data.\nKata Kunci: Bantuan Sosial, K-Means, Klasterisasi, Prototyping, Sembako.', 12, 'pending', NULL, NULL, NULL),
(105, 'IMPLEMENTASI ALGORITMA K-MEANS UNTUK IDENTIFIKASI CALON PENERIMA BANTUAN SEMBAKO BERBASIS WEB DI PANCOR', 'Proses identifikasi calon penerima bantuan sosial sembako di Kelurahan Pancor, Kabupaten Lombok Timur, masih menghadapi berbagai kendala seperti ketidaktepatan sasaran dan kurangnya transparansi akibat proses pendataan yang konvensional. Penelitian ini bertujuan untuk merancang dan membangun sebuah sistem berbasis web yang mampu mengidentifikasi calon penerima bantuan secara lebih objektif dan efisien dengan mengimplementasikan algoritma K-Means. Metode penelitian yang digunakan adalah metode prototyping, yang mencakup tahap pengumpulan data sosial ekonomi masyarakat dari kantor kelurahan, studi pustaka, serta pengembangan dan pengujian sistem. Sistem ini mengklasifikasikan data masyarakat berdasarkan lima indikator utama: jumlah pendapatan, jenis pekerjaan, jumlah tanggungan, tingkat pendidikan, dan kondisi tempat tinggal. Hasil dari implementasi sistem menunjukkan bahwa algoritma K-Means berhasil mengelompokkan data calon penerima ke dalam tiga kategori, yaitu \"Sangat Layak\", \"Layak\", dan \"Tidak Layak\". Sistem ini menyediakan antarmuka yang ramah pengguna, meliputi fitur untuk analisis data, visualisasi hasil klasterisasi dalam bentuk tabel dan grafik, serta fungsionalitas untuk menambah data baru. Pengujian yang dilakukan dengan metode black-box testing menunjukkan bahwa seluruh fungsionalitas sistem berjalan sesuai dengan yang diharapkan dan tanpa error. Dengan demikian, sistem ini dapat menjadi solusi praktis bagi pemerintah kelurahan untuk meningkatkan akurasi, transparansi, dan efisiensi dalam proses distribusi bantuan sembako, sekaligus menjadi dasar untuk pengambilan keputusan yang berbasis data.\nKata Kunci: Bantuan Sosial, K-Means, Klasterisasi, Prototyping, Sembako.', 12, 'pending', NULL, NULL, NULL),
(106, 'IMPLEMENTASI ALGORITMA K-MEANS UNTUK IDENTIFIKASI CALON PENERIMA BANTUAN SEMBAKO BERBASIS WEB DI PANCOR', 'Proses identifikasi calon penerima bantuan sosial sembako di Kelurahan Pancor, Kabupaten Lombok Timur, masih menghadapi berbagai kendala seperti ketidaktepatan sasaran dan kurangnya transparansi akibat proses pendataan yang konvensional. Penelitian ini bertujuan untuk merancang dan membangun sebuah sistem berbasis web yang mampu mengidentifikasi calon penerima bantuan secara lebih objektif dan efisien dengan mengimplementasikan algoritma K-Means. Metode penelitian yang digunakan adalah metode prototyping, yang mencakup tahap pengumpulan data sosial ekonomi masyarakat dari kantor kelurahan, studi pustaka, serta pengembangan dan pengujian sistem. Sistem ini mengklasifikasikan data masyarakat berdasarkan lima indikator utama: jumlah pendapatan, jenis pekerjaan, jumlah tanggungan, tingkat pendidikan, dan kondisi tempat tinggal. Hasil dari implementasi sistem menunjukkan bahwa algoritma K-Means berhasil mengelompokkan data calon penerima ke dalam tiga kategori, yaitu \"Sangat Layak\", \"Layak\", dan \"Tidak Layak\". Sistem ini menyediakan antarmuka yang ramah pengguna, meliputi fitur untuk analisis data, visualisasi hasil klasterisasi dalam bentuk tabel dan grafik, serta fungsionalitas untuk menambah data baru. Pengujian yang dilakukan dengan metode black-box testing menunjukkan bahwa seluruh fungsionalitas sistem berjalan sesuai dengan yang diharapkan dan tanpa error. Dengan demikian, sistem ini dapat menjadi solusi praktis bagi pemerintah kelurahan untuk meningkatkan akurasi, transparansi, dan efisiensi dalam proses distribusi bantuan sembako, sekaligus menjadi dasar untuk pengambilan keputusan yang berbasis data.\nKata Kunci: Bantuan Sosial, K-Means, Klasterisasi, Prototyping, Sembako.', 12, 'pending', NULL, NULL, NULL),
(107, 'IMPLEMENTASI ALGORITMA K-MEANS UNTUK IDENTIFIKASI CALON PENERIMA BANTUAN SEMBAKO BERBASIS WEB DI PANCOR', 'Proses identifikasi calon penerima bantuan sosial sembako di Kelurahan Pancor, Kabupaten Lombok Timur, masih menghadapi berbagai kendala seperti ketidaktepatan sasaran dan kurangnya transparansi akibat proses pendataan yang konvensional. Penelitian ini bertujuan untuk merancang dan membangun sebuah sistem berbasis web yang mampu mengidentifikasi calon penerima bantuan secara lebih objektif dan efisien dengan mengimplementasikan algoritma K-Means. Metode penelitian yang digunakan adalah metode prototyping, yang mencakup tahap pengumpulan data sosial ekonomi masyarakat dari kantor kelurahan, studi pustaka, serta pengembangan dan pengujian sistem. Sistem ini mengklasifikasikan data masyarakat berdasarkan lima indikator utama: jumlah pendapatan, jenis pekerjaan, jumlah tanggungan, tingkat pendidikan, dan kondisi tempat tinggal. Hasil dari implementasi sistem menunjukkan bahwa algoritma K-Means berhasil mengelompokkan data calon penerima ke dalam tiga kategori, yaitu \"Sangat Layak\", \"Layak\", dan \"Tidak Layak\". Sistem ini menyediakan antarmuka yang ramah pengguna, meliputi fitur untuk analisis data, visualisasi hasil klasterisasi dalam bentuk tabel dan grafik, serta fungsionalitas untuk menambah data baru. Pengujian yang dilakukan dengan metode black-box testing menunjukkan bahwa seluruh fungsionalitas sistem berjalan sesuai dengan yang diharapkan dan tanpa error. Dengan demikian, sistem ini dapat menjadi solusi praktis bagi pemerintah kelurahan untuk meningkatkan akurasi, transparansi, dan efisiensi dalam proses distribusi bantuan sembako, sekaligus menjadi dasar untuk pengambilan keputusan yang berbasis data.\nKata Kunci: Bantuan Sosial, K-Means, Klasterisasi, Prototyping, Sembako.', 12, 'pending', NULL, NULL, NULL),
(108, 'IMPLEMENTASI ALGORITMA K-MEANS UNTUK IDENTIFIKASI CALON PENERIMA BANTUAN SEMBAKO BERBASIS WEB DI PANCOR', 'Proses identifikasi calon penerima bantuan sosial sembako di Kelurahan Pancor, Kabupaten Lombok Timur, masih menghadapi berbagai kendala seperti ketidaktepatan sasaran dan kurangnya transparansi akibat proses pendataan yang konvensional. Penelitian ini bertujuan untuk merancang dan membangun sebuah sistem berbasis web yang mampu mengidentifikasi calon penerima bantuan secara lebih objektif dan efisien dengan mengimplementasikan algoritma K-Means. Metode penelitian yang digunakan adalah metode prototyping, yang mencakup tahap pengumpulan data sosial ekonomi masyarakat dari kantor kelurahan, studi pustaka, serta pengembangan dan pengujian sistem. Sistem ini mengklasifikasikan data masyarakat berdasarkan lima indikator utama: jumlah pendapatan, jenis pekerjaan, jumlah tanggungan, tingkat pendidikan, dan kondisi tempat tinggal. Hasil dari implementasi sistem menunjukkan bahwa algoritma K-Means berhasil mengelompokkan data calon penerima ke dalam tiga kategori, yaitu \"Sangat Layak\", \"Layak\", dan \"Tidak Layak\". Sistem ini menyediakan antarmuka yang ramah pengguna, meliputi fitur untuk analisis data, visualisasi hasil klasterisasi dalam bentuk tabel dan grafik, serta fungsionalitas untuk menambah data baru. Pengujian yang dilakukan dengan metode black-box testing menunjukkan bahwa seluruh fungsionalitas sistem berjalan sesuai dengan yang diharapkan dan tanpa error. Dengan demikian, sistem ini dapat menjadi solusi praktis bagi pemerintah kelurahan untuk meningkatkan akurasi, transparansi, dan efisiensi dalam proses distribusi bantuan sembako, sekaligus menjadi dasar untuk pengambilan keputusan yang berbasis data.\nKata Kunci: Bantuan Sosial, K-Means, Klasterisasi, Prototyping, Sembako.', 12, 'pending', NULL, NULL, NULL),
(109, 'IMPLEMENTASI ALGORITMA K-MEANS UNTUK IDENTIFIKASI CALON PENERIMA BANTUAN SEMBAKO BERBASIS WEB DI PANCOR', 'way', 12, 'pending', NULL, NULL, NULL),
(110, 'IMPLEMENTASI ALGORITMA K-MEANS UNTUK IDENTIFIKASI CALON PENERIMA BANTUAN SEMBAKO BERBASIS WEB DI PANCOR', 'way', 12, 'pending', NULL, NULL, NULL),
(111, 'IMPLEMENTASI ALGORITMA K-MEANS UNTUK IDENTIFIKASI CALON PENERIMA BANTUAN SEMBAKO BERBASIS WEB DI PANCOR', 'way', 12, 'pending', NULL, NULL, NULL),
(112, 'IMPLEMENTASI ALGORITMA K-MEANS UNTUK IDENTIFIKASI CALON PENERIMA BANTUAN SEMBAKO BERBASIS WEB DI PANCOR', 'way', 12, 'pending', NULL, NULL, NULL),
(113, 'IMPLEMENTASI ALGORITMA K-MEANS UNTUK IDENTIFIKASI CALON PENERIMA BANTUAN SEMBAKO BERBASIS WEB DI PANCOR', 'way', 12, 'pending', NULL, NULL, NULL),
(114, 'IMPLEMENTASI ALGORITMA K-MEANS UNTUK IDENTIFIKASI CALON PENERIMA BANTUAN SEMBAKO BERBASIS WEB DI PANCOR', 'way', 12, 'pending', NULL, NULL, NULL),
(115, 'IMPLEMENTASI ALGORITMA K-MEANS UNTUK IDENTIFIKASI CALON PENERIMA BANTUAN SEMBAKO BERBASIS WEB DI PANCOR', 'way', 12, 'pending', NULL, NULL, NULL),
(116, 'IMPLEMENTASI ALGORITMA K-MEANS UNTUK IDENTIFIKASI CALON PENERIMA BANTUAN SEMBAKO BERBASIS WEB DI PANCOR', 'way', 12, 'pending', NULL, NULL, NULL),
(117, 'IMPLEMENTASI ALGORITMA K-MEANS UNTUK IDENTIFIKASI CALON PENERIMA BANTUAN SEMBAKO BERBASIS WEB DI PANCOR', 'way', 12, 'pending', NULL, NULL, NULL),
(118, 'IMPLEMENTASI ALGORITMA K-MEANS UNTUK IDENTIFIKASI CALON PENERIMA BANTUAN SEMBAKO BERBASIS WEB DI PANCOR', 'way', 12, 'pending', NULL, NULL, NULL),
(119, 'IMPLEMENTASI ALGORITMA K-MEANS UNTUK IDENTIFIKASI CALON PENERIMA BANTUAN SEMBAKO BERBASIS WEB DI PANCOR', 'way', 12, 'pending', NULL, NULL, NULL),
(120, 'IMPLEMENTASI ALGORITMA K-MEANS UNTUK IDENTIFIKASI CALON PENERIMA BANTUAN SEMBAKO BERBASIS WEB DI PANCOR', 'way', 12, 'pending', NULL, NULL, NULL),
(121, 'IMPLEMENTASI ALGORITMA K-MEANS UNTUK IDENTIFIKASI CALON PENERIMA BANTUAN SEMBAKO BERBASIS WEB DI PANCOR', 'way', 12, 'pending', NULL, NULL, NULL),
(122, 'IMPLEMENTASI ALGORITMA K-MEANS UNTUK IDENTIFIKASI CALON PENERIMA BANTUAN SEMBAKO BERBASIS WEB DI PANCOR', 'way', 12, 'pending', NULL, NULL, NULL),
(123, 'IMPLEMENTASI ALGORITMA K-MEANS UNTUK IDENTIFIKASI CALON PENERIMA BANTUAN SEMBAKO BERBASIS WEB DI PANCOR', 'way', 12, 'pending', NULL, NULL, NULL),
(124, 'IMPLEMENTASI ALGORITMA K-MEANS UNTUK IDENTIFIKASI CALON PENERIMA BANTUAN SEMBAKO BERBASIS WEB DI PANCOR', 'way', 12, 'pending', NULL, NULL, NULL),
(125, 'IMPLEMENTASI ALGORITMA K-MEANS UNTUK IDENTIFIKASI CALON PENERIMA BANTUAN SEMBAKO BERBASIS WEB DI PANCOR', 'way', 12, 'pending', NULL, NULL, NULL),
(126, 'IMPLEMENTASI ALGORITMA K-MEANS UNTUK IDENTIFIKASI CALON PENERIMA BANTUAN SEMBAKO BERBASIS WEB DI PANCOR', 'way', 12, 'pending', NULL, NULL, NULL),
(127, 'Analisis Algoritma Klasifikasi Data', 'pe', 12, 'pending', NULL, NULL, NULL),
(128, 'Analisis Algoritma Klasifikasi Data', 'pe', 12, 'pending', NULL, NULL, NULL),
(129, 'Analisis Algoritma Klasifikasi Data', 'pe', 12, 'pending', NULL, NULL, NULL),
(130, 'Analisis Algoritma Klasifikasi Data', 'pe', 12, 'pending', NULL, NULL, NULL),
(131, 'Analisis Algoritma Klasifikasi Data', 'pe', 12, 'pending', NULL, NULL, NULL),
(132, 'Analisis Algoritma Klasifikasi Data', 'pe', 12, 'pending', NULL, NULL, NULL),
(133, 'Analisis Algoritma Klasifikasi Data', 'pe', 12, 'pending', NULL, NULL, NULL),
(134, 'Analisis Algoritma Klasifikasi Data', 'pe', 12, 'pending', NULL, NULL, NULL),
(135, 'Analisis Algoritma Klasifikasi Data', 'pe', 12, 'pending', NULL, NULL, NULL),
(136, 'Analisis Algoritma Klasifikasi Data', 'pe', 12, 'pending', NULL, NULL, NULL),
(137, 'Analisis Algoritma Klasifikasi Data', 'pe', 12, 'pending', NULL, NULL, NULL),
(138, 'Analisis Algoritma Klasifikasi Data', 'pe', 12, 'pending', NULL, NULL, NULL),
(139, 'Analisis Algoritma Klasifikasi Data', 'pe', 12, 'pending', NULL, NULL, NULL),
(140, 'Analisis Algoritma Klasifikasi Data', 'pe', 12, 'pending', NULL, NULL, NULL),
(141, 'Analisis Algoritma Klasifikasi Data', 'pe', 12, 'pending', NULL, NULL, NULL),
(142, 'Analisis Algoritma Klasifikasi Data', 'pe', 12, 'pending', NULL, NULL, NULL),
(143, 'Analisis Algoritma Klasifikasi Data', 'pe', 12, 'pending', NULL, NULL, NULL),
(144, 'Analisis Algoritma Klasifikasi Data', 'pe', 12, 'pending', NULL, NULL, NULL),
(145, 'Analisis Algoritma Klasifikasi Data', 'pe', 12, 'pending', NULL, NULL, NULL),
(146, 'Analisis Algoritma Klasifikasi Data', 'pe', 12, 'pending', NULL, NULL, NULL),
(147, 'Analisis Algoritma Klasifikasi Data', 'pe', 12, 'pending', NULL, NULL, NULL),
(148, 'Analisis Algoritma Klasifikasi Data menggunakan', 'Gantenk dan soleh', 12, 'pending', NULL, NULL, NULL),
(149, 'Analisis Algoritma Klasifikasi Data menggunakan', 'Gantenk dan soleh', 12, 'pending', NULL, NULL, NULL),
(150, 'Analisis Algoritma Klasifikasi Data menggunakan', 'Gantenk dan soleh', 12, 'pending', NULL, NULL, NULL),
(151, 'Analisis Algoritma Klasifikasi Data menggunakan', 'Gantenk dan soleh', 12, 'pending', NULL, NULL, NULL),
(152, 'Analisis Algoritma Klasifikasi Data menggunakan', 'Gantenk dan soleh', 12, 'pending', NULL, NULL, NULL),
(153, 'pengelompokan data mahasiswa menggunakanmetode k-means', 'memudahkan', 12, 'pending', NULL, NULL, NULL),
(154, 'pengelompokan data mahasiswa menggunakanmetode k-means', 'memudahkan', 12, 'pending', NULL, NULL, NULL),
(155, 'pengelompokan data mahasiswa menggunakanmetode k-means', 'memudahkan', 12, 'pending', NULL, NULL, NULL),
(156, 'pengelompokan data mahasiswa menggunakanmetode k-means', 'memudahkan', 12, 'pending', NULL, NULL, NULL),
(157, 'pengelompokan data mahasiswa menggunakanmetode k-means', 'memudahkan', 12, 'pending', NULL, NULL, NULL),
(158, 'pengelompokan data mahasiswa menggunakanmetode k-means', 'memudahkan', 12, 'pending', NULL, NULL, NULL),
(159, 'Perancangan Web Sistem Monitoring dan Warning Sistem Pada Bendungan Berbasis IOT', 'iot', 12, 'pending', NULL, NULL, NULL),
(160, 'IMPLEMENTASI ALGORITMA K-MEANS UNTUK IDENTIFIKASI CALON PENERIMA BANTUAN SEMBAKO BERBASIS WEB DI PANCOR', 'website', 12, 'pending', NULL, NULL, NULL),
(161, 'IMPLEMENTASI ALGORITMA K-MEANS UNTUK IDENTIFIKASI CALON PENERIMA BANTUAN SEMBAKO BERBASIS WEB DI PANCOR', 'website', 12, 'pending', NULL, NULL, NULL),
(162, 'IMPLEMENTASI ALGORITMA K-MEANS UNTUK IDENTIFIKASI CALON PENERIMA BANTUAN SEMBAKO BERBASIS WEB DI PANCOR', 'website', 12, 'pending', NULL, NULL, NULL),
(163, 'Analisis Algoritma Klasifikasi Data', 'data mining', 12, 'pending', NULL, NULL, NULL),
(164, 'Analisis Algoritma Klasifikasi Data', 'data mining', 12, 'pending', NULL, NULL, NULL),
(165, 'Analisis Algoritma Klasifikasi Data', 'data mining', 12, 'pending', NULL, NULL, NULL);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `auth_group`
--
ALTER TABLE `auth_group`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `name` (`name`);

--
-- Indexes for table `auth_group_permissions`
--
ALTER TABLE `auth_group_permissions`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `auth_group_permissions_group_id_permission_id_0cd325b0_uniq` (`group_id`,`permission_id`),
  ADD KEY `auth_group_permissio_permission_id_84c5c92e_fk_auth_perm` (`permission_id`);

--
-- Indexes for table `auth_permission`
--
ALTER TABLE `auth_permission`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `auth_permission_content_type_id_codename_01ab375a_uniq` (`content_type_id`,`codename`);

--
-- Indexes for table `auth_user`
--
ALTER TABLE `auth_user`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- Indexes for table `auth_user_groups`
--
ALTER TABLE `auth_user_groups`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `auth_user_groups_user_id_group_id_94350c0c_uniq` (`user_id`,`group_id`),
  ADD KEY `auth_user_groups_group_id_97559544_fk_auth_group_id` (`group_id`);

--
-- Indexes for table `auth_user_user_permissions`
--
ALTER TABLE `auth_user_user_permissions`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `auth_user_user_permissions_user_id_permission_id_14a6b632_uniq` (`user_id`,`permission_id`),
  ADD KEY `auth_user_user_permi_permission_id_1fbb5f2c_fk_auth_perm` (`permission_id`);

--
-- Indexes for table `django_admin_log`
--
ALTER TABLE `django_admin_log`
  ADD PRIMARY KEY (`id`),
  ADD KEY `django_admin_log_content_type_id_c4bce8eb_fk_django_co` (`content_type_id`),
  ADD KEY `django_admin_log_user_id_c564eba6_fk_auth_user_id` (`user_id`);

--
-- Indexes for table `django_content_type`
--
ALTER TABLE `django_content_type`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `django_content_type_app_label_model_76bd3d3b_uniq` (`app_label`,`model`);

--
-- Indexes for table `django_migrations`
--
ALTER TABLE `django_migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `django_session`
--
ALTER TABLE `django_session`
  ADD PRIMARY KEY (`session_key`),
  ADD KEY `django_session_expire_date_a5c62663` (`expire_date`);

--
-- Indexes for table `dosen`
--
ALTER TABLE `dosen`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `mahasiswa`
--
ALTER TABLE `mahasiswa`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `nim` (`nim`);

--
-- Indexes for table `rekomendasi`
--
ALTER TABLE `rekomendasi`
  ADD PRIMARY KEY (`id`),
  ADD KEY `skripsi_id` (`skripsi_id`),
  ADD KEY `dosen_id` (`dosen_id`);

--
-- Indexes for table `sistem_dosen`
--
ALTER TABLE `sistem_dosen`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `sistem_mahasiswa`
--
ALTER TABLE `sistem_mahasiswa`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `nim` (`nim`);

--
-- Indexes for table `sistem_rekomendasi`
--
ALTER TABLE `sistem_rekomendasi`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sistem_rekomendasi_dosen_id_2d74dfd5_fk_sistem_dosen_id` (`dosen_id`),
  ADD KEY `sistem_rekomendasi_mahasiswa_id_65a3039d_fk_sistem_mahasiswa_id` (`mahasiswa_id`);

--
-- Indexes for table `skripsi`
--
ALTER TABLE `skripsi`
  ADD PRIMARY KEY (`id`),
  ADD KEY `mahasiswa_id` (`mahasiswa_id`),
  ADD KEY `fk_pilihan_dospem_1` (`pilihan_dospem_1`),
  ADD KEY `fk_pilihan_dospem_2` (`pilihan_dospem_2`),
  ADD KEY `fk_final_dospem` (`final_dosen_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin`
--
ALTER TABLE `admin`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `auth_group`
--
ALTER TABLE `auth_group`
  MODIFY `id` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `auth_group_permissions`
--
ALTER TABLE `auth_group_permissions`
  MODIFY `id` bigint NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `auth_permission`
--
ALTER TABLE `auth_permission`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=37;

--
-- AUTO_INCREMENT for table `auth_user`
--
ALTER TABLE `auth_user`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `auth_user_groups`
--
ALTER TABLE `auth_user_groups`
  MODIFY `id` bigint NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `auth_user_user_permissions`
--
ALTER TABLE `auth_user_user_permissions`
  MODIFY `id` bigint NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `django_admin_log`
--
ALTER TABLE `django_admin_log`
  MODIFY `id` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `django_content_type`
--
ALTER TABLE `django_content_type`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `django_migrations`
--
ALTER TABLE `django_migrations`
  MODIFY `id` bigint NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT for table `dosen`
--
ALTER TABLE `dosen`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=24;

--
-- AUTO_INCREMENT for table `mahasiswa`
--
ALTER TABLE `mahasiswa`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `rekomendasi`
--
ALTER TABLE `rekomendasi`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `sistem_dosen`
--
ALTER TABLE `sistem_dosen`
  MODIFY `id` bigint NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `sistem_mahasiswa`
--
ALTER TABLE `sistem_mahasiswa`
  MODIFY `id` bigint NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `sistem_rekomendasi`
--
ALTER TABLE `sistem_rekomendasi`
  MODIFY `id` bigint NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `skripsi`
--
ALTER TABLE `skripsi`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=166;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `auth_group_permissions`
--
ALTER TABLE `auth_group_permissions`
  ADD CONSTRAINT `auth_group_permissio_permission_id_84c5c92e_fk_auth_perm` FOREIGN KEY (`permission_id`) REFERENCES `auth_permission` (`id`),
  ADD CONSTRAINT `auth_group_permissions_group_id_b120cbf9_fk_auth_group_id` FOREIGN KEY (`group_id`) REFERENCES `auth_group` (`id`);

--
-- Constraints for table `auth_permission`
--
ALTER TABLE `auth_permission`
  ADD CONSTRAINT `auth_permission_content_type_id_2f476e4b_fk_django_co` FOREIGN KEY (`content_type_id`) REFERENCES `django_content_type` (`id`);

--
-- Constraints for table `auth_user_groups`
--
ALTER TABLE `auth_user_groups`
  ADD CONSTRAINT `auth_user_groups_group_id_97559544_fk_auth_group_id` FOREIGN KEY (`group_id`) REFERENCES `auth_group` (`id`),
  ADD CONSTRAINT `auth_user_groups_user_id_6a12ed8b_fk_auth_user_id` FOREIGN KEY (`user_id`) REFERENCES `auth_user` (`id`);

--
-- Constraints for table `auth_user_user_permissions`
--
ALTER TABLE `auth_user_user_permissions`
  ADD CONSTRAINT `auth_user_user_permi_permission_id_1fbb5f2c_fk_auth_perm` FOREIGN KEY (`permission_id`) REFERENCES `auth_permission` (`id`),
  ADD CONSTRAINT `auth_user_user_permissions_user_id_a95ead1b_fk_auth_user_id` FOREIGN KEY (`user_id`) REFERENCES `auth_user` (`id`);

--
-- Constraints for table `django_admin_log`
--
ALTER TABLE `django_admin_log`
  ADD CONSTRAINT `django_admin_log_content_type_id_c4bce8eb_fk_django_co` FOREIGN KEY (`content_type_id`) REFERENCES `django_content_type` (`id`),
  ADD CONSTRAINT `django_admin_log_user_id_c564eba6_fk_auth_user_id` FOREIGN KEY (`user_id`) REFERENCES `auth_user` (`id`);

--
-- Constraints for table `rekomendasi`
--
ALTER TABLE `rekomendasi`
  ADD CONSTRAINT `rekomendasi_ibfk_1` FOREIGN KEY (`skripsi_id`) REFERENCES `skripsi` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `rekomendasi_ibfk_2` FOREIGN KEY (`dosen_id`) REFERENCES `dosen` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `sistem_rekomendasi`
--
ALTER TABLE `sistem_rekomendasi`
  ADD CONSTRAINT `sistem_rekomendasi_dosen_id_2d74dfd5_fk_sistem_dosen_id` FOREIGN KEY (`dosen_id`) REFERENCES `sistem_dosen` (`id`),
  ADD CONSTRAINT `sistem_rekomendasi_mahasiswa_id_65a3039d_fk_sistem_mahasiswa_id` FOREIGN KEY (`mahasiswa_id`) REFERENCES `sistem_mahasiswa` (`id`);

--
-- Constraints for table `skripsi`
--
ALTER TABLE `skripsi`
  ADD CONSTRAINT `fk_final_dospem` FOREIGN KEY (`final_dosen_id`) REFERENCES `dosen` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `fk_pilihan_dospem_1` FOREIGN KEY (`pilihan_dospem_1`) REFERENCES `dosen` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `fk_pilihan_dospem_2` FOREIGN KEY (`pilihan_dospem_2`) REFERENCES `dosen` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `skripsi_ibfk_1` FOREIGN KEY (`mahasiswa_id`) REFERENCES `mahasiswa` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
