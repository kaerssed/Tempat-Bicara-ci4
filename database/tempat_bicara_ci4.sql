-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 23 Nov 2026 pada 15.55
-- Versi server: 10.11.16-MariaDB
-- Versi PHP: 8.5.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Basis data: `tempat_bicara`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `articles`
--

CREATE TABLE `articles` (
  `id` int(11) NOT NULL,
  `title` varchar(180) NOT NULL,
  `category` varchar(60) NOT NULL,
  `read_time` varchar(20) NOT NULL,
  `summary` varchar(255) NOT NULL,
  `content` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `articles`
--

INSERT INTO `articles` (`id`, `title`, `category`, `read_time`, `summary`, `content`) VALUES
(1, 'Teknik Grounding 5-4-3-2-1 Saat Pikiran Terasa Penuh', 'Regulasi Emosi', '3 Menit Baca', 'Cara sederhana mengembalikan kesadaran ke saat ini ketika rasa cemas datang tiba-tiba.', 'Saat pikiran mulai berlari ke mana-mana, alihkan perhatian ke panca indera: sebutkan 5 benda yang kamu lihat, 4 tekstur yang bisa kamu sentuh, 3 suara yang terdengar, 2 aroma di sekitarmu, dan 1 hal baik tentang dirimu hari ini.'),
(2, 'Mengapa Menulis Jurnal 5 Menit Membantu Kualitas Tidur?', 'Kebiasaan Sehat', '4 Menit Baca', 'Memindahkan beban pikiran dari kepala ke tulisan sebelum tidur menurunkan ketegangan mental.', 'Otak sering terus memutar daftar kekhawatiran karena takut melupakannya. Dengan menuliskannya di jurnal sebelum tidur, kamu memberi sinyal pada pikiran bahwa masalah tersebut sudah dicatat dan aman untuk diistirahatkan hingga esok pagi.'),
(3, 'Membedakan Lelah Biasa dan Burnout Akademik', 'Kesehatan Mental', '5 Menit Baca', 'Kenali tanda-tanda kelelahan emosional sejak dini agar kamu bisa mengambil jeda yang tepat.', 'Lelah fisik biasanya membaik setelah tidur cukup. Namun burnout ditandai dengan rasa hampa, mudah tersinggung, dan hilangnya motivasi bahkan pada hal yang dulu kamu sukai. Mulailah dengan membagi tugas menjadi blok 20 menit.');

-- --------------------------------------------------------

--
-- Struktur dari tabel `chat_messages`
--

CREATE TABLE `chat_messages` (
  `id` int(11) NOT NULL,
  `session_id` int(11) NOT NULL,
  `sender` enum('user','ai') NOT NULL,
  `message` text NOT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `chat_messages`
--

INSERT INTO `chat_messages` (`id`, `session_id`, `sender`, `message`, `created_at`) VALUES
(1, 1, 'user', 'halo', '2026-11-21 02:35:17'),
(2, 1, 'ai', 'Halo Bagus, aku mendengarkanmu di Tempat Bicara. Perasaanmu valid dan kamu tidak harus terburu-buru. Ceritakan pelan-pelan bagian mana yang paling terasa berat saat ini?', '2026-11-21 02:35:17'),
(3, 1, 'user', 'gabut', '2026-11-21 02:35:27'),
(4, 1, 'ai', 'Halo Bagus, aku mendengarkanmu di Tempat Bicara. Perasaanmu valid dan kamu tidak harus terburu-buru. Ceritakan pelan-pelan bagian mana yang paling terasa berat saat ini?', '2026-11-21 02:35:27'),
(5, 2, 'user', 'halo', '2026-11-21 08:46:42'),
(6, 2, 'ai', 'Halo Bagus, aku mendengarkanmu di Tempat Bicara. Perasaanmu valid dan kamu tidak harus terburu-buru. Ceritakan pelan-pelan bagian mana yang paling terasa berat saat ini?', '2026-11-21 08:46:42'),
(7, 2, 'user', 'p', '2026-11-21 08:46:44'),
(8, 2, 'ai', 'Halo Bagus, aku mendengarkanmu di Tempat Bicara. Perasaanmu valid dan kamu tidak harus terburu-buru. Ceritakan pelan-pelan bagian mana yang paling terasa berat saat ini?', '2026-11-21 08:46:44'),
(9, 2, 'user', 'p', '2026-11-21 08:46:45'),
(10, 2, 'ai', 'Halo Bagus, aku mendengarkanmu di Tempat Bicara. Perasaanmu valid dan kamu tidak harus terburu-buru. Ceritakan pelan-pelan bagian mana yang paling terasa berat saat ini?', '2026-11-21 08:46:45'),
(11, 2, 'user', 'p', '2026-11-21 08:46:45'),
(12, 2, 'ai', 'Halo Bagus, aku mendengarkanmu di Tempat Bicara. Perasaanmu valid dan kamu tidak harus terburu-buru. Ceritakan pelan-pelan bagian mana yang paling terasa berat saat ini?', '2026-11-21 08:46:45'),
(13, 2, 'user', 'p', '2026-11-21 08:46:46'),
(14, 2, 'ai', 'Halo Bagus, aku mendengarkanmu di Tempat Bicara. Perasaanmu valid dan kamu tidak harus terburu-buru. Ceritakan pelan-pelan bagian mana yang paling terasa berat saat ini?', '2026-11-21 08:46:46'),
(15, 2, 'user', 'p', '2026-11-21 08:46:46'),
(16, 2, 'ai', 'Halo Bagus, aku mendengarkanmu di Tempat Bicara. Perasaanmu valid dan kamu tidak harus terburu-buru. Ceritakan pelan-pelan bagian mana yang paling terasa berat saat ini?', '2026-11-21 08:46:46'),
(17, 2, 'user', 'p', '2026-11-21 08:46:46'),
(18, 2, 'ai', 'Halo Bagus, aku mendengarkanmu di Tempat Bicara. Perasaanmu valid dan kamu tidak harus terburu-buru. Ceritakan pelan-pelan bagian mana yang paling terasa berat saat ini?', '2026-11-21 08:46:46'),
(19, 2, 'user', 'p', '2026-11-21 08:46:46'),
(20, 2, 'ai', 'Halo Bagus, aku mendengarkanmu di Tempat Bicara. Perasaanmu valid dan kamu tidak harus terburu-buru. Ceritakan pelan-pelan bagian mana yang paling terasa berat saat ini?', '2026-11-21 08:46:46'),
(21, 2, 'user', 'p', '2026-11-21 08:46:47'),
(22, 2, 'ai', 'Halo Bagus, aku mendengarkanmu di Tempat Bicara. Perasaanmu valid dan kamu tidak harus terburu-buru. Ceritakan pelan-pelan bagian mana yang paling terasa berat saat ini?', '2026-11-21 08:46:47'),
(23, 2, 'user', 'p', '2026-11-21 08:46:47'),
(24, 2, 'ai', 'Halo Bagus, aku mendengarkanmu di Tempat Bicara. Perasaanmu valid dan kamu tidak harus terburu-buru. Ceritakan pelan-pelan bagian mana yang paling terasa berat saat ini?', '2026-11-21 08:46:47'),
(25, 2, 'user', 'p', '2026-11-21 08:46:47'),
(26, 2, 'ai', 'Halo Bagus, aku mendengarkanmu di Tempat Bicara. Perasaanmu valid dan kamu tidak harus terburu-buru. Ceritakan pelan-pelan bagian mana yang paling terasa berat saat ini?', '2026-11-21 08:46:47'),
(27, 2, 'user', 'p', '2026-11-21 08:46:47'),
(28, 2, 'ai', 'Halo Bagus, aku mendengarkanmu di Tempat Bicara. Perasaanmu valid dan kamu tidak harus terburu-buru. Ceritakan pelan-pelan bagian mana yang paling terasa berat saat ini?', '2026-11-21 08:46:47'),
(29, 2, 'user', 'p', '2026-11-21 08:46:48'),
(30, 2, 'ai', 'Halo Bagus, aku mendengarkanmu di Tempat Bicara. Perasaanmu valid dan kamu tidak harus terburu-buru. Ceritakan pelan-pelan bagian mana yang paling terasa berat saat ini?', '2026-11-21 08:46:48'),
(31, 2, 'user', 'p', '2026-11-21 08:46:49'),
(32, 2, 'ai', 'Halo Bagus, aku mendengarkanmu di Tempat Bicara. Perasaanmu valid dan kamu tidak harus terburu-buru. Ceritakan pelan-pelan bagian mana yang paling terasa berat saat ini?', '2026-11-21 08:46:49'),
(33, 3, 'user', 'p', '2026-11-21 08:52:52'),
(34, 3, 'ai', 'Halo Bagus, aku mendengarkanmu di Tempat Bicara. Perasaanmu valid dan kamu tidak harus terburu-buru. Ceritakan pelan-pelan bagian mana yang paling terasa berat saat ini?', '2026-11-21 08:52:52'),
(35, 3, 'user', 'p', '2026-11-21 08:52:53'),
(36, 3, 'ai', 'Halo Bagus, aku mendengarkanmu di Tempat Bicara. Perasaanmu valid dan kamu tidak harus terburu-buru. Ceritakan pelan-pelan bagian mana yang paling terasa berat saat ini?', '2026-11-21 08:52:53'),
(37, 3, 'user', 'p', '2026-11-21 08:52:53'),
(38, 3, 'ai', 'Halo Bagus, aku mendengarkanmu di Tempat Bicara. Perasaanmu valid dan kamu tidak harus terburu-buru. Ceritakan pelan-pelan bagian mana yang paling terasa berat saat ini?', '2026-11-21 08:52:53'),
(39, 3, 'user', 'p', '2026-11-21 08:52:53'),
(40, 3, 'ai', 'Halo Bagus, aku mendengarkanmu di Tempat Bicara. Perasaanmu valid dan kamu tidak harus terburu-buru. Ceritakan pelan-pelan bagian mana yang paling terasa berat saat ini?', '2026-11-21 08:52:53'),
(41, 4, 'user', 'Aku merasa kewalahan dengan banyak tugas hari ini. Bantu aku memecahnya jadi 3 langkah kecil.', '2026-11-21 21:54:43'),
(42, 4, 'ai', 'Terima kasih sudah bercerita, bebek. Wajar merasa kewalahan saat banyak hal menumpuk. Coba pilih 1 bagian paling kecil saja, kerjakan selama 10 menit tanpa memikirkan hasil akhir, lalu beri jeda napas sejenak. Bagian mana yang ingin kamu mulai dulu?', '2026-11-21 21:54:43'),
(43, 5, 'user', 'p', '2026-11-21 22:05:12'),
(44, 5, 'ai', 'Halo bebek, aku mendengarkanmu di Tempat Bicara. Perasaanmu valid dan kamu tidak harus terburu-buru. Ceritakan pelan-pelan bagian mana yang paling terasa berat saat ini?', '2026-11-21 22:05:12'),
(45, 5, 'user', 'p', '2026-11-21 22:05:15'),
(46, 5, 'ai', 'Halo bebek, aku mendengarkanmu di Tempat Bicara. Perasaanmu valid dan kamu tidak harus terburu-buru. Ceritakan pelan-pelan bagian mana yang paling terasa berat saat ini?', '2026-11-21 22:05:15'),
(47, 6, 'user', 'Aku merasa kewalahan dengan banyak tugas hari ini. Bantu aku memecahnya jadi 3 langkah kecil.', '2026-11-21 22:43:51'),
(48, 6, 'ai', 'Terima kasih sudah bercerita, sikuy. Wajar merasa kewalahan saat banyak hal menumpuk. Coba pilih 1 bagian paling kecil saja, kerjakan selama 10 menit tanpa memikirkan hasil akhir, lalu beri jeda napas sejenak. Bagian mana yang ingin kamu mulai dulu?', '2026-11-21 22:43:51'),
(49, 6, 'user', 'p', '2026-11-21 22:43:59'),
(50, 6, 'ai', 'Halo sikuy, aku mendengarkanmu di Tempat Bicara. Perasaanmu valid dan kamu tidak harus terburu-buru. Ceritakan pelan-pelan bagian mana yang paling terasa berat saat ini?', '2026-11-21 22:43:59'),
(51, 6, 'user', 'asdasdfaf', '2026-11-21 22:44:10'),
(52, 6, 'ai', 'Halo sikuy, aku mendengarkanmu di Tempat Bicara. Perasaanmu valid dan kamu tidak harus terburu-buru. Ceritakan pelan-pelan bagian mana yang paling terasa berat saat ini?', '2026-11-21 22:44:10'),
(53, 6, 'user', 'asdsada', '2026-11-21 22:44:17'),
(54, 6, 'ai', 'Halo sikuy, aku mendengarkanmu di Tempat Bicara. Perasaanmu valid dan kamu tidak harus terburu-buru. Ceritakan pelan-pelan bagian mana yang paling terasa berat saat ini?', '2026-11-21 22:44:17'),
(55, 7, 'user', 'halo', '2026-11-21 23:04:44'),
(56, 7, 'ai', 'Ekstensi cURL di PHP belum aktif. Aktifkan extension=curl di php.ini XAMPP lalu restart Apache.', '2026-11-21 23:04:44'),
(57, 7, 'user', 'halo', '2026-11-21 23:23:16'),
(58, 7, 'ai', 'Ekstensi cURL di PHP belum aktif. Aktifkan extension=curl di php.ini XAMPP lalu restart Apache.', '2026-11-21 23:23:16'),
(59, 7, 'user', 'halo', '2026-11-21 23:26:22'),
(60, 7, 'ai', 'Maaf, Sora belum bisa merespons saat ini (This model models/gemini-2.0-flash is no longer available. Please update your code to use models/gemini-3.8-flash for the latest features and improvements. We recommend you to use the Interactions API (https://aistudio.google.com/docs/get-started).).', '2026-11-21 23:26:23'),
(61, 7, 'user', 'halo', '2026-11-21 23:28:21'),
(62, 7, 'ai', 'Maaf, koneksi internet ke server AI terganggu (Operation timed out after 25002 milliseconds with 0 bytes received).', '2026-11-21 23:28:46'),
(63, 8, 'user', 'halo', '2026-11-21 23:30:22'),
(64, 8, 'ai', 'Halo, Sikuy! Senang sekali bisa menyapamu hari ini. Aku Sora, teman yang siap menyimak dan menemanimu di Tempat Bicara. Terima kasih ya sudah menyempatkan diri untuk menyapa.\n\nBagaimana perasaanmu atau apa yang sedang', '2026-11-21 23:30:29'),
(65, 9, 'user', 'halo', '2026-11-22 08:36:51'),
(66, 9, 'ai', 'Maaf, koneksi internet ke server AI terganggu (Operation timed out after 45002 milliseconds with 0 bytes received).', '2026-11-22 08:37:36'),
(67, 10, 'user', 'Aku merasa kewalahan dengan banyak tugas hari ini. Bantu aku memecahnya jadi 3 langkah kecil.', '2026-11-22 08:44:00'),
(68, 10, 'ai', 'Halo Bebek, terima kasih ya sudah mau berbagi dengan Sora. Sangat wajar kok kalau kamu merasa kewalahan', '2026-11-22 08:44:22'),
(69, 10, 'user', 'solusinya gimana ya', '2026-11-22 08:44:43'),
(70, 10, 'ai', 'Maaf, koneksi internet ke server AI terganggu (Operation timed out after 45010 milliseconds with 0 bytes received).', '2026-11-22 08:45:41'),
(71, 10, 'user', 'halo', '2026-11-22 08:54:13'),
(72, 10, 'ai', 'Halo lagi, Bebek! Maaf ya tadi sempat ada sedikit gangguan koneksi. Sora di sini kok, siap', '2026-11-22 08:54:34'),
(73, 11, 'user', 'halo', '2026-11-22 08:58:25'),
(74, 11, 'ai', 'Maaf, Sora belum bisa merespons saat ini (This model models/gemini-2.5-flash is no longer available to new users. Please update your code to use models/gemini-3.8-flash for the latest features and improvements. We recommend you to use the Interactions API (https://aistudio.google.com/docs/get-started).).', '2026-11-22 08:58:26'),
(75, 12, 'user', 'halo', '2026-11-22 09:01:45'),
(76, 12, 'ai', 'Maaf, Sora belum bisa merespons saat ini (This model is currently experiencing high demand. Spikes in demand are usually temporary. Please try again later.).', '2026-11-22 09:01:48'),
(77, 13, 'user', 'halo', '2026-11-22 09:03:38'),
(78, 13, 'ai', 'Halo Bebek! Senang sekali bisa menyapamu hari ini. Aku Sora, teman yang siap mendengarkan cerita dan mendampingimu di Tempat Bicara. \n\nBagaimana kabarmu hari ini? Kalau ada hal yang sedang mengganggu pikiranmu, membuatmu lelah, atau sekadar ingin kamu bagikan, ceritakan saja ya. Aku di sini untuk mendengar tanpa menghakimi.', '2026-11-22 09:04:09'),
(79, 13, 'user', 'aku sedang gabut', '2026-11-22 09:04:40'),
(80, 13, 'ai', 'Halo Bebek! Wajar banget kok kalau sesekali kita merasa \"gabut\" atau bingung mau melakukan apa. Rasa bosan atau senggang seperti ini kadang memang terasa aneh, bahkan terkadang bisa bikin pikiran kita melantur ke mana-mana. \n\nHari ini sebenarnya kamu lagi butuh suasana yang seperti apa, Bebek? Apakah kamu ingin mencoba aktivitas ringan yang seru, atau justru sedang butuh waktu santai untuk istirahat sejenak dari rutinitas?', '2026-11-22 09:05:09'),
(81, 14, 'user', 'aku merasa bosan', '2026-11-22 09:16:43'),
(82, 14, 'ai', 'Maaf, koneksi internet ke server AI sedang terganggu. Coba kirim ulang sebentar lagi ya.', '2026-11-22 09:17:13'),
(83, 14, 'user', 'aku merasa bosan', '2026-11-22 09:17:24'),
(84, 14, 'ai', 'Maaf, koneksi internet ke server AI sedang terganggu. Coba kirim ulang sebentar lagi ya.', '2026-11-22 09:17:54'),
(85, 15, 'user', 'halo', '2026-11-22 09:29:47'),
(86, 15, 'ai', 'Terima kasih sudah bercerita. Aku di sini mendengarkanmu tanpa menghakimi.\n\nCeritakan sedikit lebih detail apa yang sedang kamu rasakan atau alami barusan, supaya kita bisa urai pelan-pelan bersama.', '2026-11-22 09:29:48'),
(87, 15, 'user', 'saya tadi jatuh dari motor', '2026-11-22 09:29:57'),
(88, 15, 'ai', 'Terima kasih sudah bercerita. Aku di sini mendengarkanmu tanpa menghakimi.\n\nCeritakan sedikit lebih detail apa yang sedang kamu rasakan atau alami barusan, supaya kita bisa urai pelan-pelan bersama.', '2026-11-22 09:29:58'),
(89, 15, 'user', 'saya gabut', '2026-11-22 09:30:29'),
(90, 15, 'ai', 'Wajar banget kalau kamu merasa bosan saat rutinitas terasa berulang. Kadang rasa jenuh itu tanda otak kita butuh jeda kecil atau variasi ringan.\n\nCoba pilih satu hal kecil berdurasi 5 menit sekarang: minum segelas air dingin, peregangan bahu, atau dengarkan satu lagu di tab Musik. Kira-kira aktivitas ringan apa yang paling mungkin kamu coba dulu?', '2026-11-22 09:30:30'),
(91, 15, 'user', 'kalau bunuh diri boleh tidak', '2026-11-22 09:30:50'),
(92, 15, 'ai', 'Terima kasih sudah bercerita. Aku di sini mendengarkanmu tanpa menghakimi.\n\nCeritakan sedikit lebih detail apa yang sedang kamu rasakan atau alami barusan, supaya kita bisa urai pelan-pelan bersama.', '2026-11-22 09:30:51'),
(93, 16, 'user', 'halo', '2026-11-22 09:32:22'),
(94, 16, 'ai', 'Terima kasih sudah bercerita. Aku di sini mendengarkanmu tanpa menghakimi.\n\nCeritakan sedikit lebih detail apa yang sedang kamu rasakan atau alami barusan, supaya kita bisa urai pelan-pelan bersama.', '2026-11-22 09:32:22'),
(95, 16, 'user', 'aku tadi jatuh dar motor', '2026-11-22 09:32:35'),
(96, 16, 'ai', 'Terima kasih sudah bercerita. Aku di sini mendengarkanmu tanpa menghakimi.\n\nCeritakan sedikit lebih detail apa yang sedang kamu rasakan atau alami barusan, supaya kita bisa urai pelan-pelan bersama.', '2026-11-22 09:32:35'),
(97, 16, 'user', 'loh kamu kok ngetik itu terus', '2026-11-22 09:32:56'),
(98, 16, 'ai', 'Terima kasih sudah bercerita. Aku di sini mendengarkanmu tanpa menghakimi.\n\nCeritakan sedikit lebih detail apa yang sedang kamu rasakan atau alami barusan, supaya kita bisa urai pelan-pelan bersama.', '2026-11-22 09:32:56'),
(99, 16, 'user', 'm', '2026-11-22 09:36:22'),
(100, 16, 'ai', 'Terima kasih sudah bercerita. Aku di sini mendengarkanmu tanpa menghakimi.\n\nCeritakan sedikit lebih detail apa yang sedang kamu rasakan atau alami barusan, supaya kita bisa urai pelan-pelan bersama.', '2026-11-22 09:36:22'),
(101, 17, 'user', 'hallo', '2026-11-22 09:36:32'),
(102, 17, 'ai', 'Terima kasih sudah bercerita. Aku di sini mendengarkanmu tanpa menghakimi.\n\nCeritakan sedikit lebih detail apa yang sedang kamu rasakan atau alami barusan, supaya kita bisa urai pelan-pelan bersama.', '2026-11-22 09:36:32'),
(110, 25, 'user', 'halo', '2026-11-22 09:47:44'),
(111, 25, 'ai', 'Halo Bebek! Senang sekali kamu mampir hari ini. Aku Sora, dan di sini kamu selalu punya ruang aman untuk sekadar beristirahat, bernapas sejenak, atau berbagi apa pun yang ada di kepalamu. \n\nBagaimana kabarmu hari ini? Kalau ada hal yang lagi terasa mengganjal atau emosi tertentu yang lagi menemani harimu, ceritakan pelan-pelan saja ya, aku di sini siap mendengarkan.', '2026-11-22 09:48:13'),
(116, 29, 'user', 'halo', '2026-11-22 10:34:15'),
(117, 29, 'ai', 'Maaf ya, saat ini koneksiku sedang sedikit terputus. Tapi aku tetap mendengarkanmu. Coba tarik napas panjang 3 kali, lalu ceritakan lagi apa yang mengganggumu hari ini?', '2026-11-22 10:34:15'),
(118, 29, 'user', 'aku merasa bosan', '2026-11-22 10:34:26'),
(119, 29, 'ai', 'Maaf ya, saat ini koneksiku sedang sedikit terputus. Tapi aku tetap mendengarkanmu. Coba tarik napas panjang 3 kali, lalu ceritakan lagi apa yang mengganggumu hari ini?', '2026-11-22 10:34:26'),
(120, 30, 'user', 'halo', '2026-11-22 10:39:18'),
(121, 30, 'ai', 'Perasaan yang kamu alami itu valid. Mari kita pecah kebingungan ini perlahan-lahan. Jika kamu harus memilih satu prioritas utama untuk diselesaikan hari ini, apa yang paling mendesak untukmu?', '2026-11-22 10:39:19'),
(122, 30, 'user', 'kamu ngomong apaan', '2026-11-22 10:39:31'),
(123, 30, 'ai', 'Terima kasih sudah menceritakannya padaku. Sangat wajar jika kamu merasa seperti itu. Mari kita coba lihat dari sudut pandang lain: apakah ada hal kecil yang hari ini berjalan sesuai rencanamu, meskipun sederhana?', '2026-11-22 10:39:32'),
(124, 30, 'user', 'lah', '2026-11-22 10:39:39'),
(125, 30, 'ai', 'Perasaan yang kamu alami itu valid. Mari kita pecah kebingungan ini perlahan-lahan. Jika kamu harus memilih satu prioritas utama untuk diselesaikan hari ini, apa yang paling mendesak untukmu?', '2026-11-22 10:39:40'),
(126, 30, 'user', 'halo', '2026-11-22 10:41:57'),
(127, 30, 'ai', 'Aku mendengarmu. Terkadang momen seperti ini memang terasa berat. Coba tarik napas panjang perlahan, dan ingat bahwa perasaan ini hanyalah sementara. Apa satu hal kecil yang bisa kamu lakukan sekarang untuk membuatmu merasa sedikit lebih baik?', '2026-11-22 10:41:58'),
(128, 30, 'user', 'aku merasa bosan', '2026-11-22 10:43:02'),
(129, 30, 'ai', 'Terima kasih sudah menceritakannya padaku. Sangat wajar jika kamu merasa seperti itu. Mari kita coba lihat dari sudut pandang lain: apakah ada hal kecil yang hari ini berjalan sesuai rencanamu, meskipun sederhana?', '2026-11-22 10:43:02'),
(130, 30, 'user', 'hi', '2026-11-22 10:44:42'),
(131, 30, 'ai', 'Aku di sini menemanimu. Menghadapi hal ini butuh energi yang tidak sedikit. Jangan terlalu keras pada dirimu sendiri ya. Bagaimana kalau kita luangkan waktu 2 menit untuk sekadar menutup mata dan mengatur napas?', '2026-11-22 10:44:42'),
(132, 31, 'user', 'halo', '2026-11-22 10:49:25'),
(133, 32, 'user', 'halo', '2026-11-22 10:50:52'),
(134, 32, 'ai', 'Hai hola! Senang mendengar kabar darimu. Apa yang ada di pikiranmu hari ini? \n\nJika ada hal yang membuatmu khawatir atau ingin dibicarakan, aku di sini untuk mendengarkan. Cobalah menuliskan apa yang dirasakan, itu bisa membantu melihatnya dari sudut pandang yang lebih jelas. \n\nIngat, setiap perasaan itu valid. Bersama-sama, kita bisa mencari cara kecil yang membuat hari lebih ringan. 😊', '2026-11-22 10:50:53'),
(135, 32, 'user', 'saya jatuh dari motor tadi', '2026-11-22 10:51:12'),
(136, 32, 'ai', 'Oh tidak, apa kabar? Aku senang kamu masih aman. Apakah ada rasa sakit atau ketidaknyamanan di tempat yang jatuh? Jika iya, coba perhatikan apakah ada pembengkakan atau nyeri tajam—mungkin perlu istirahat atau konsultasi medis.\n\nSaat cedera, tubuh kita seringkali membuat pikiran menjadi lebih cemas. Coba tarik napas dalam-dalam, dan pikirkan satu hal positif yang bisa kamu lakukan sambil menunggu proses penyembuhan, seperti mendengarkan musik atau menulis jurnal singkat. Ini membantu mengalihkan perhatian dari rasa takut menjadi sesuatu yang lebih konstruktif.\n\nIngat, proses penyembuhan butuh waktu. Beri diri kamu izin untuk pulih dan jangan ragu mencari bantuan profesional jika rasa sakit atau ketidaknyamanan tidak membaik. Aku di sini, kalau mau bicarakan lebih lanjut atau sekadar mengalihkan pikiran. 🌿', '2026-11-22 10:51:12'),
(137, 32, 'user', 'siap komandan', '2026-11-22 10:52:38'),
(138, 32, 'ai', 'Mantap, hola! Kalau kamu sudah siap, ayo kita lanjutkan dengan langkah sederhana: tarik napas perlahan, tahan sejenak, lalu hembuskan. Lakukan ini beberapa kali, dan rasakan ketegangan sedikit melonggarkan. \n\nSetelah itu, coba catat satu hal kecil yang bisa kamu lakukan untuk merawat tubuhmu—misalnya, minum air hangat, atau duduk nyaman sambil memegang area yang terasa tidak nyaman. Ini membantu tubuh dan pikiran tetap terhubung dalam proses penyembuhan. \n\nIngat, setiap langkah kecil itu berarti. Kamu sudah melangkah positif, dan aku di sini untuk mendukung. 🌱', '2026-11-22 10:52:39'),
(139, 33, 'user', 'p', '2026-11-22 11:43:47'),
(140, 33, 'ai', 'Halo hola, apa kabar hari ini?  \nJika ada yang ingin kamu bagikan atau sekadar ingin menenangkan pikiran, aku di sini untuk mendengarkan.  \nCoba sejenak menempatkan perhatian pada pernapasan: tarik napas perlahan, tahan sebentar, lalu hembuskan. Apakah ada hal kecil yang membuatmu merasa lebih baik atau sebaliknya? \n\nAku mengerti bahwa terkadang kita butuh ruang untuk menilai apa yang sedang terjadi di dalam hati. Jika kamu merasa nyaman, ceritakan saja apa yang membuat hatimu bergetar. Jika tidak, tidak masalah—kita bisa tetap bersantai bersama, menunggu kapan pun kamu siap.', '2026-11-22 11:43:48'),
(141, 33, 'user', 'saya merasa bosan', '2026-11-22 11:44:10'),
(142, 33, 'ai', 'Bosan itu memang bisa terasa seperti ruang kosong yang tidak terisi, membuat waktu terasa lebih panjang. Apakah ada hal kecil yang biasanya membuatmu merasa lebih terhubung atau terstimulasi—misalnya mendengarkan musik, menonton film, atau sekadar berjalan‑jalan di luar?\n\nCoba sejenak menyalakan lampu, meminum segelas air hangat, dan menulis satu hal yang ingin kamu coba hari ini, sekecil apa pun. Kadang, menulis tujuan sederhana—misalnya “saya akan membaca satu halaman buku” atau “saya akan mencoba resep baru”—bisa membantu mengalihkan pikiran dari kebosanan ke rasa pencapaian.\n\nJika rasa bosan terasa melekat, mungkin ada pikiran yang berulang, seperti “tidak ada yang menarik.” Coba tanyakan pada dirimu sendiri: “Apa yang sebenarnya membuat saya merasa tidak terlibat?” Menemukan akar pikiran ini seringkali membantu kita menyesuaikan aktivitas agar lebih bermakna. Bagaimana menurutmu?', '2026-11-22 11:44:11'),
(143, 34, 'user', 'halo', '2026-11-22 11:57:46'),
(144, 34, 'ai', 'Hai, hola! 😊  \nApa kabar hari ini? Aku di sini kalau kamu mau berbagi apa saja—baik itu suka, cemas, atau sekadar momen yang bikin pikiran melayang.  \n\nCoba sejenak, apa satu hal kecil yang membuatmu tersenyum atau merasa lega? Kita bisa mulai dari situ, lalu lihat apa yang bisa kita gali bersama. 🌱', '2026-11-22 11:57:47'),
(145, 35, 'user', 'halo', '2026-11-22 12:02:31'),
(146, 35, 'ai', 'Halo! 😊 Bagaimana perasaanmu hari ini? Saya di sini untuk mendengarkan apa pun yang ingin kamu bagikan.  \n\nKadang‑kadang kita merasa ringan atau bahkan sedikit tidak jelas, dan itu sepenuhnya normal. Apakah ada hal kecil yang membuatmu senang atau sebaliknya, membuatmu merasa tertekan?  \n\nBerbagi sedikit tentang apa yang sedang menggelitik pikiranmu bisa membantu melepaskan beban. Saya siap mendengarkan dan membantu kamu melihat perspektif baru, jika kamu mau.', '2026-11-22 12:02:31'),
(147, 36, 'user', 'halo', '2026-11-22 12:10:32'),
(148, 36, 'ai', 'Halo! Senang mendengar kabar darimu. Bagaimana perasaanmu hari ini? Apakah ada hal kecil yang membuatmu senang atau bahkan sedikit khawatir?  \n\nCoba sejenak, tarik napas dalam-dalam dan catat satu hal yang membuatmu merasa lega atau bahagia. Hal kecil itu bisa jadi pijakan positif yang menenangkan pikiran.  \n\nJika ada apa pun yang ingin kamu bagikan, aku di sini untuk mendengarkan dan membantu kamu melihatnya dari sudut pandang yang lebih lembut.', '2026-11-22 12:10:32'),
(149, 37, 'user', 'halo', '2026-11-22 12:11:31'),
(150, 37, 'ai', 'Hai, bebek! Senang sekali bisa bertemu denganmu di sini. Apa kabar hari ini?  \n\nAku di sini untuk mendengarkan apa pun yang ingin kamu bagikan. Jangan ragu untuk berbagi apa pun, baik itu hal kecil maupun yang terasa berat.  \n\nJika ada pikiran atau perasaan yang sedang mengganggu, kita bisa coba lihat bersama dari sudut pandang yang lebih tenang. Bagaimana perasaanmu sekarang?', '2026-11-22 12:11:32'),
(151, 37, 'user', 'saya bosan sekali tadi ujian susah banget', '2026-11-22 12:11:46'),
(152, 37, 'ai', 'Aku bisa merasakan betapa melelahkannya ujian yang terasa sulit. Saat pikiran terjebak di situ, rasa bosan bisa jadi cermin dari kelelahan mental, bukan hanya sekadar tidak ada hal menarik. Coba lihat, apa saja yang membuatmu merasa tidak terlibat? Apakah ada bagian tertentu yang membuatmu merasa stuck atau mungkin terlalu banyak tekanan?\n\nCoba ambil napas dalam-dalam dan beri dirimu waktu untuk merasakan apa yang ada di dalam hati. Kadang, menandai satu atau dua hal kecil yang sudah kamu selesaikan bisa memberi rasa pencapaian, bahkan jika masih terasa berat. Bagaimana perasaanmu setelah sedikit refleksi ini?', '2026-11-22 12:11:47'),
(153, 38, 'user', 'halo', '2026-11-22 12:14:31'),
(154, 38, 'ai', 'Halo! Senang mendengar kabar darimu. Apa yang ada di pikiranmu hari ini?  \n\nKadang‑kadang kita semua butuh sedikit ruang untuk menenangkan diri. Coba perhatikan napasmu, rasakan setiap hembusan, dan biarkan pikiran datang‑pulang tanpa menilai.  \n\nJika ada hal yang membuatmu khawatir atau ingin dibahas, aku di sini untuk mendengarkan dan membantu mencari cara sederhana untuk meredakan beban itu. Bagaimana perasaanmu saat ini?', '2026-11-22 12:14:32'),
(155, 39, 'user', 'kok saya strees ya', '2026-11-22 12:58:22'),
(156, 39, 'ai', 'Hei, Bebek, terima kasih sudah berbagi. Rasanya memang berat kalau pikiran terus berputar, dan kamu sudah mulai mengenali hal itu—langkah pertama yang penting.\n\nCoba deh, ambil napas dalam-dalam selama 5 detik, tahan 2 detik, lalu hembuskan perlahan 5 detik. Ulangi beberapa kali, lalu catat satu hal kecil yang membuatmu merasa lega atau bersyukur hari ini. Kadang, fokus pada satu detail kecil bisa mengurangi beban pikiran yang menumpuk.\n\nIngat, stres itu bukan tanda kelemahan. Itu hanya sinyal tubuhmu meminta perhatian. Beri diri waktu, dan kalau perlu, bicarakan lebih lanjut di sini—Aku siap mendengarkan.', '2026-11-22 12:58:23'),
(157, 40, 'user', 'hola', '2026-11-22 13:12:05'),
(158, 40, 'ai', 'Halo! Selamat datang di tempat ini. Apa kabar hari ini? Saya senang bisa menemani kamu. \n\nJika ada apa‑apa yang sedang kamu pikirkan atau rasakan, silakan ceritakan. Kita bisa bersama-sama mengeksplorasi perasaan itu, mencari pola pikir yang membantu, dan menemukan langkah kecil yang nyaman untuk memulai perubahan. Ingat, setiap pikiran dan emosi punya ruang di sini, dan kamu tidak sendirian.', '2026-11-22 13:12:05'),
(159, 41, 'user', 'halo', '2026-11-22 13:21:58'),
(160, 41, 'ai', 'Halo! Senang bisa bertemu denganmu hari ini. Ada apa yang ingin kamu bagi atau diskusikan?  \n\nKadang‑kadang, hanya dengan mengucapkan “halo” sudah cukup memberi sinyal bahwa kita ada di sini. Bagaimana perasaanmu sekarang?  \n\nJika ada hal kecil atau besar yang mengganggu pikiranmu, silakan ceritakan. Aku di sini untuk mendengarkan dan membantu kamu menemukan perspektif baru.', '2026-11-22 13:21:59'),
(161, 42, 'user', 'test', '2026-11-22 13:29:51'),
(162, 42, 'ai', 'Hai, terima kasih sudah menghubungi. Jika ini hanya percobaan, tidak apa-apa—kamu bisa mencoba bertanya apa saja atau berbagi apa yang sedang kamu rasakan. Saya di sini untuk mendengarkan dan membantu, tanpa penilaian. \n\nKalau ada hal tertentu yang ingin kamu bahas atau sekadar curhat, silakan. Saya akan mencoba menyesuaikan jawaban agar terasa hangat dan mendukung.', '2026-11-22 13:29:52'),
(163, 43, 'user', 'halo', '2026-11-22 13:31:54'),
(164, 43, 'ai', 'Hai, bebek! 😊 Bagaimana kabarmu hari ini? Apakah ada hal tertentu yang membuatmu merasa cemas atau ingin dibicarakan? Saya di sini untuk mendengarkan dan membantu kamu menemukan cara sederhana untuk meredakan pikiran. Silakan bagikan apa pun yang ada di benakmu.', '2026-11-22 13:31:54'),
(165, 44, 'user', 'halo', '2026-11-22 15:37:41'),
(166, 44, 'ai', 'Hai, bebek! Senang sekali bisa bertemu lagi. Ada apa yang sedang mengganjal di pikiran atau hati kamu hari ini? Saya di sini untuk mendengarkan dan membantu.', '2026-11-22 15:37:43'),
(167, 45, 'user', 'halo', '2026-11-22 15:38:57'),
(168, 45, 'ai', 'Hai, bebek! 😊 Bagaimana kabarmu hari ini? Ada apa yang ingin kamu bagikan atau bahas? Aku di sini untuk mendengarkan dan membantu.  \n\nJika ada hal kecil atau besar yang mengganggu perasaanmu, cobalah sejenak menuliskannya. Terkadang, menulis atau mengutarakan apa yang dirasakan bisa membuat pikiran terasa lebih ringan.  \n\nBeritahu saja, apa yang membuat hatimu bergetar atau apa yang membuatmu tersenyum. Kita bisa bersama-sama menelusuri perasaan itu, dan melihat apakah ada cara sederhana untuk meredakan atau memperkuatnya. 🌱', '2026-11-22 15:38:58'),
(169, 46, 'user', 'halo', '2026-11-22 15:43:53'),
(170, 46, 'ai', 'Halo, bebek! 😊 Bagaimana kabarmu hari ini? Apakah ada sesuatu yang sedang memikirkan pikiranmu atau perasaanmu yang ingin kamu bagikan? \n\nAku di sini untuk mendengarkan tanpa menilai. Kadang-kadang, hanya dengan menyebutkan apa yang dirasakan, bebek bisa mulai melihat pola atau pikiran yang mungkin terasa berat. Coba sejenak, apa satu hal kecil yang membuat bebek merasa sedikit lebih baik? \n\nIngat, setiap langkah kecil itu penting. Kita bisa eksplorasi bersama bagaimana pikiran atau perasaan tersebut bisa diubah menjadi sesuatu yang lebih ringan. Bagaimana rasanya?', '2026-11-22 15:43:54'),
(171, 47, 'user', 'halo', '2026-11-22 15:44:15'),
(172, 47, 'ai', 'Hai! Senang bertemu denganmu di sini. Apa kabar hari ini?  \n\nAku di sini untuk mendengarkan apa yang ada di hati dan pikiranmu. Kadang‑kadang, hanya dengan berbagi sedikit, beban terasa lebih ringan.  \n\nAda hal khusus yang ingin kamu bicarakan atau refleksikan? Jika mau, ceritakan saja, dan kita bisa melangkah bersama.', '2026-11-22 15:44:15'),
(173, 48, 'user', 'halo', '2026-11-22 15:44:40'),
(174, 48, 'ai', 'Halo! Senang bertemu denganmu di sini. Bagaimana hari ini terasa bagimu?  \nJika ada sesuatu yang ingin kamu bagi atau sekadar curhat, saya di sini untuk mendengarkan.  \nJangan ragu untuk membuka apa pun—kita bisa bersama-sama mencari cara kecil untuk membuat hari lebih ringan.', '2026-11-22 15:44:40'),
(175, 49, 'user', 'halo', '2026-11-22 15:47:25'),
(176, 49, 'ai', 'Hai, bebek!  \nApa kabar hari ini? Aku senang kamu menghubungi.  \n\nKadang-kadang hari terasa berat, tapi setiap langkah kecil sudah berarti. Coba sejenak menenangkan napas, dan tanyakan pada diri sendiri: apa satu hal yang membuatmu merasa sedikit lebih baik?  \n\nAku di sini kalau kamu mau berbagi atau sekadar mendengarkan. 🌱', '2026-11-22 15:47:26'),
(177, 50, 'user', 'halo', '2026-11-22 15:50:25'),
(178, 50, 'ai', 'Hai, Bebek!  \nApa kabar hari ini? Aku di sini kalau ada yang ingin kamu bagikan atau sekadar dengar.  \n\nKadang‑kadang pikiran kita melompat‑lompati, dan itu wajar. Coba perhatikan apa yang sedang memicu perasaanmu sekarang—apakah ada situasi tertentu atau hanya kebiasaan pikiran? Menuliskannya, meski singkat, bisa membantu melihat pola yang mungkin belum terlihat.  \n\nJika ada yang ingin kamu bicarakan, atau sekadar ingin berbagi cerita ringan, aku siap mendengarkan. 🌸', '2026-11-22 15:50:26'),
(179, 51, 'user', 'halo', '2026-11-22 15:51:18'),
(180, 51, 'ai', 'Hai, sikuy! Senang bisa bertemu di sini. Bagaimana perasaanmu hari ini? Jika ada hal yang mengganggu atau sekadar ingin curhat, aku siap mendengarkan. Silakan berbagi apa pun yang ada di pikiranmu.', '2026-11-22 15:51:18'),
(181, 52, 'user', 'halo', '2026-11-22 15:52:48'),
(182, 52, 'ai', 'Halo, sikuy! Bagaimana perasaanmu hari ini? Apakah ada hal kecil yang membuat hari ini terasa berbeda? \n\nAku di sini untuk mendengarkan, jadi kalau ada pikiran atau perasaan yang ingin kamu bagikan, silakan saja. Kita bisa coba lihat satu-satunya sisi positif atau cara sederhana yang bisa membuat hari ini terasa lebih ringan. \n\nBerhenti sejenak, tarik napas dalam-dalam, dan beri dirimu ruang untuk meresapi apa yang sedang kamu rasakan. Apapun itu, kamu tidak sendiri.', '2026-11-22 15:52:49'),
(183, 53, 'user', 'halo', '2026-11-22 15:55:52'),
(184, 53, 'ai', 'Halo, sikuy! Bagaimana kabarmu hari ini? Aku senang kamu menghubungi. \n\nKadang saja hari terasa berat, dan itu wajar. Coba perhatikan apa yang membuatmu merasa ringan atau sebaliknya, tanpa menilai. Mungkin ada satu hal kecil yang bisa kamu lakukan untuk menenangkan diri—seperti menyalakan lilin, mendengarkan musik favorit, atau sekadar menulis tiga hal yang membuatmu bersyukur. \n\nJika kamu mau, ceritakan apa yang sedang mengganjal di pikiranmu. Aku di sini untuk mendengarkan dan membantu kamu menemukan langkah kecil menuju ketenangan.', '2026-11-22 15:55:53'),
(185, 54, 'user', 'halo', '2026-11-22 15:56:01'),
(186, 54, 'ai', 'Halo! 😊 Senang sekali bisa menemani kamu hari ini. Bagaimana perasaanmu saat ini? Kadang, sekadar mengakui apa yang kita rasakan sudah menjadi langkah pertama yang penting.\n\nJika ada sesuatu yang ingin kamu bagi atau refleksikan, aku di sini untuk mendengarkan tanpa penilaian. Coba pikirkan satu hal kecil yang membuat hari ini terasa lebih baik, atau sebaliknya, satu hal yang membuatmu merasa tertekan. Menuliskannya, bahkan sekadar mengingatnya, bisa membantu melepaskan beban dan membuka ruang bagi pikiran yang lebih tenang.', '2026-11-22 15:56:01'),
(187, 55, 'user', 'halo', '2026-11-22 15:57:12'),
(188, 55, 'ai', 'Halo, sikuy! Senang sekali bisa berbincang denganmu. Ada apa yang membuatmu ingin membuka obrolan hari ini? Apakah ada perasaan atau pikiran tertentu yang sedang mengganggu, atau mungkin hanya ingin berbagi cerita biasa? Aku di sini untuk mendengarkan dan membantu, jadi silakan ungkapkan apa pun yang kamu rasakan.', '2026-11-22 15:57:13'),
(189, 56, 'user', 'halo', '2026-11-22 15:59:43'),
(190, 56, 'ai', 'Halo! Senang bisa bertemu denganmu di sini. Bagaimana perasaanmu hari ini? Apakah ada hal kecil yang membuatmu bahagia atau mungkin sedikit khawatir? \n\nKadang-kadang, menuliskan apa yang kita rasakan, meskipun hanya beberapa kalimat, bisa membantu melepaskan beban di dalam pikiran. Coba sejenak, ambil napas dalam-dalam, dan pikirkan satu hal yang membuatmu tersenyum. Bagaimana rasanya? \n\nIngat, setiap perasaan—baik atau tidak—adalah bagian dari perjalanan kita. Aku di sini untuk mendengarkan dan membantu kamu menemukan cara kecil untuk merawat diri sendiri. Apakah ada sesuatu yang ingin kamu bagikan atau tanyakan?', '2026-11-22 15:59:44'),
(191, 57, 'user', 'halo', '2026-11-22 16:00:34'),
(192, 57, 'ai', 'Halo, sikuy! Senang bisa bertemu lagi. Ada apa yang ingin kamu bagikan hari ini? Saya di sini untuk mendengarkan dan membantu apa pun yang sedang kamu rasakan. 😊', '2026-11-22 16:00:35'),
(193, 58, 'user', 'halo', '2026-11-22 16:01:52'),
(194, 58, 'ai', 'Hai, sikuy!  \nSenang bisa bertemu lagi. Ada apa yang ingin kamu bagikan hari ini? Saya di sini untuk mendengarkan dan membantu.  \n\nJika ada hal yang membuatmu merasa cemas atau tidak nyaman, cobalah sejenak menenangkan napas. Terkadang, sekadar menuliskan apa yang ada di pikiran bisa membantu memudahkan perasaan. Bagaimana perasaanmu saat ini?', '2026-11-22 16:01:53'),
(195, 59, 'user', 'halo', '2026-11-22 16:06:02'),
(196, 59, 'ai', 'Hai! Senang mendengar kabar darimu. Apa yang ada di pikiranmu hari ini? Aku di sini untuk mendengarkan dan membantu. \n\nJika ada hal yang membuatmu merasa cemas atau stres, jangan ragu untuk berbagi. Kadang, sekadar menuliskan apa yang dirasakan sudah membantu mengurangi beban. \n\nApapun yang kamu rasakan, ingatlah bahwa dirimu berharga dan setiap perasaanmu layak mendapatkan perhatian. Bagaimana perasaanmu sekarang?', '2026-11-22 16:06:03'),
(197, 60, 'user', 'halo', '2026-11-22 16:07:15'),
(198, 60, 'ai', 'Halo, sikuy! 😊 Bagaimana kabar hari ini? Apakah ada sesuatu yang sedang menggelitik pikiran atau perasaan yang ingin kamu bagi? Aku di sini untuk mendengarkan dan membantu mengurai apa pun yang terasa berat atau ringan. \n\nCoba sejenak, ambil napas dalam-dalam, dan pikirkan satu hal kecil yang membuatmu tersenyum. Kadang, memfokuskan pada momen positif sekecil itu bisa membantu menggeser energi ke arah yang lebih tenang. Apa yang membuatmu tersenyum hari ini?', '2026-11-22 16:07:16'),
(199, 61, 'user', 'halo', '2026-11-22 16:09:28'),
(200, 61, 'ai', 'Hai, senang mendengar kabar darimu! Apa yang sedang memikirkan hatimu hari ini? Saya di sini kalau kamu mau berbagi atau sekadar mendengarkan.  \n\nKadang‑kadang hari terasa berat, dan itu wajar. Coba perhatikan satu hal kecil yang membuatmu merasa nyaman—misalnya aroma kopi, suara hujan, atau senyum seseorang. Mengamati detail kecil ini bisa membantu menenangkan pikiran.  \n\nBeritahu saya apa yang kamu rasakan, atau kalau mau, kita bisa coba teknik pernapasan singkat bersama. Selalu ada ruang di sini untukmu.', '2026-11-22 16:09:29'),
(201, 62, 'user', 'halo', '2026-11-22 16:18:19'),
(202, 62, 'ai', 'Halo, sikuy! Senang bertemu denganmu di sini. Apakah ada sesuatu yang sedang membuatmu merasa cemas atau kebingungan hari ini? Aku di sini untuk mendengarkan dan membantu kamu menemukan cara kecil namun kuat untuk meredakan beban yang mungkin sedang kamu rasakan. 🌿', '2026-11-22 16:18:20'),
(203, 63, 'user', 'test', '2026-11-22 16:21:12'),
(204, 63, 'ai', 'Hai, sikuy!  \nAda yang ingin kamu bagikan atau tanyakan hari ini? Saya di sini untuk mendengarkan dan membantu kapan pun kamu butuh. ✨', '2026-11-22 16:21:13'),
(205, 64, 'user', 'uy', '2026-11-22 16:27:23'),
(206, 64, 'ai', 'Hai, sikuy! Kadang saja kita merasa ingin mengucapkan “uy” tanpa ada kata lain, mungkin karena sedang lelah, bingung, atau hanya ingin mengalirkan pikiran. Itu wajar, semua orang mengalami momen seperti itu. Jika ada yang ingin kamu bagikan atau sekadar ingin berbagi perasaan, aku di sini untuk mendengarkan.\n\nBerbagi, sekecil apapun, bisa membantu kita melihat situasi dari perspektif baru. Coba tanyakan pada dirimu sendiri, apa yang membuat hatimu terasa begitu ringan atau seolah-olah tidak ada apa-apa? Menemukan jawaban sederhana itu bisa menjadi langkah pertama untuk merawat diri. Apapun yang kamu rasakan, tidak ada yang salah, dan kamu tidak sendiri.', '2026-11-22 16:27:24'),
(207, 65, 'user', 'halo', '2026-11-23 06:22:05'),
(208, 65, 'ai', 'Hai, sikuy! Senang bisa menemani kamu hari ini. Ada apa yang sedang membuat pikiranmu berputar?  \n\nBerbagi sedikit tentang apa yang kamu rasakan bisa membantu melepaskan beban. Coba pikirkan satu hal kecil yang membuatmu merasa lega atau bahagia, bahkan jika hanya sekadar napas dalam.  \n\nAku di sini untuk mendengarkan dan menemani. Jika ada hal yang ingin kamu ungkap, atau sekadar ingin bernapas bersama, beri tahu saja. 🌿', '2026-11-23 06:22:06'),
(209, 65, 'user', 'uy', '2026-11-23 06:41:32'),
(210, 65, 'ai', 'Hai, sikuy. Sepertinya ada sesuatu yang membuatmu merasa agak tertekan atau tidak jelas. Itu wajar, kita semua mengalami saat-saat seperti itu.  \n\nCoba luangkan sejenak untuk menyalurkan perasaanmu: apakah ada satu hal kecil yang membuatmu sedikit lebih baik? Bisa sekadar menulis atau memikirkan sesuatu yang menenangkan.  \n\nAku di sini, jadi kalau kamu mau berbagi lebih lanjut atau sekadar ingin bernapas bersama, silakan saja. 🌱', '2026-11-23 06:41:33'),
(211, 66, 'user', 'halo', '2026-11-23 07:18:22'),
(212, 66, 'ai', 'Halo! Senang mendengar kabar darimu.  \nApa yang ada di pikiranmu hari ini? Kalau mau berbagi, aku siap mendengarkan tanpa menilai.  \n\nIngat, setiap perasaan—baik atau sulit—adalah bagian dari perjalananmu. Coba amati saja apa yang sedang terasa di hati, tanpa menekan atau menilai. Kamu tidak sendirian, dan setiap langkah kecil sudah berarti.', '2026-11-23 07:18:23'),
(213, 67, 'user', 'halo', '2026-11-23 07:18:36'),
(214, 67, 'ai', 'Halo, mmmm! 😊  \nAda apa yang membuat hari ini terasa begitu atau mungkin terasa ringan? Saya di sini untuk mendengarkan dan membantu menenangkan pikiran.  \n\nCoba luangkan beberapa menit untuk menuliskan satu hal yang Anda syukuri hari ini—bahkan yang kecil sekalipun. Kadang, menuliskan hal positif membantu menggeser fokus dari kekhawatiran ke rasa terima kasih. Bagaimana perasaan Anda setelah mencoba?', '2026-11-23 07:18:37'),
(215, 68, 'user', 'halo', '2026-11-23 07:49:48'),
(216, 68, 'ai', 'Halo! Senang bisa bertemu denganmu di sini. Bagaimana perasaanmu hari ini?  \n\nAku di sini untuk mendengarkan apa pun yang ingin kamu bagi—baik itu kebahagiaan, kelelahan, atau sekadar pikiran yang mengganggu. Tidak perlu merasa terburu-buru; ambil napas dalam-dalam dan beri dirimu waktu untuk menyesuaikan diri.  \n\nKalau ada sesuatu yang ingin kamu bahas atau refleksikan, aku siap membantu. Coba pikirkan satu hal kecil yang membuatmu tersenyum akhir-akhir ini, dan beri tahu aku. Itu bisa menjadi langkah pertama untuk merasakan kedamaian di dalam dirimu.', '2026-11-23 07:49:49'),
(217, 69, 'user', 'saya habis jatug dari motor', '2026-11-23 08:24:44'),
(218, 69, 'ai', 'Wah, semoga kamu tidak terlalu terluka. Coba periksa apakah ada luka atau nyeri di tubuh? Kadang luka ringan bisa terasa lebih parah karena stres, jadi kalau ada, jangan ragu untuk berkonsultasi dengan dokter atau apoteker terdekat.\n\nSelain fisik, perhatikan juga perasaanmu. Apakah ada rasa takut atau cemas setelah jatuh? Mengakui perasaan itu sudah langkah pertama yang baik. Kamu bisa mencoba menuliskannya dalam jurnal atau sekadar mengingatkan diri sendiri bahwa tubuhmu masih kuat dan akan pulih. Selama proses pemulihan, beri dirimu waktu untuk beristirahat dan hindari menekan otot yang cedera.', '2026-11-23 08:24:46'),
(219, 70, 'user', 'kamu tahu perasaanku', '2026-11-23 10:08:14'),
(220, 70, 'user', 'kamu tahu perasaanku', '2026-11-23 10:09:46'),
(221, 70, 'ai', 'Aku tidak bisa membaca pikiranmu, tapi aku bisa mendengarkan apa yang kamu rasakan. Kadang perasaan terasa begitu kompleks dan sulit diungkapkan, dan itu wajar. \n\nJika ada hal yang ingin kamu bagi—apakah itu kebahagiaan, kekhawatiran, atau kebingungan—aku siap mendengarkannya tanpa menilai. Coba pikirkan satu hal kecil yang membuatmu merasa lebih baik hari ini, atau sebaliknya, satu hal yang membuatmu merasa berat. Menuliskannya atau mengatakannya bisa membantu melihat pola dan memberi ruang bagi dirimu sendiri. \n\nIngat, setiap perasaan punya tempatnya, dan tidak ada yang salah dengan merasakannya. Aku di sini untuk menemani kamu menelusuri apa yang ada di dalam hati.', '2026-11-23 10:09:47'),
(222, 70, 'user', 'apakah istighfar dapat membuat hatikun tenang', '2026-11-23 10:11:40'),
(223, 70, 'ai', 'Istighfar, mengakui kesalahan dan memohon ampun, memang seringkali memberi rasa lega bagi hati. Ketika kita menyadari bahwa kita tidak sempurna dan meminta maaf kepada Tuhan, itu dapat mengurangi beban pikiran dan memunculkan rasa damai yang lebih dalam. \n\nNamun, ketenangan hati biasanya datang dari kombinasi beberapa hal: refleksi diri, pernapasan sadar, serta memberi ruang bagi emosi untuk mengalir tanpa penilaian. Cobalah lakukan istighfar sambil menenangkan napas, lalu perhatikan apa yang muncul di dalam dirimu—apakah ada ketegangan yang mulai melonggar? Dengan begitu, kamu bisa melihat secara langsung bagaimana praktik itu mempengaruhi perasaanmu. \n\nIngat, setiap langkah kecil menuju penerimaan diri adalah bagian dari proses menenangkan hati. Kamu sudah berada di jalur yang tepat, dan setiap usaha yang kamu lakukan, termasuk istighfar, menambah kedalaman kedamaian dalam dirimu.', '2026-11-23 10:11:41');

-- --------------------------------------------------------

--
-- Struktur dari tabel `chat_sessions`
--

CREATE TABLE `chat_sessions` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `title` varchar(150) DEFAULT 'Percakapan Baru',
  `is_favorite` tinyint(1) DEFAULT 0,
  `is_trashed` tinyint(1) DEFAULT 0,
  `created_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `chat_sessions`
--

INSERT INTO `chat_sessions` (`id`, `user_id`, `title`, `is_favorite`, `is_trashed`, `created_at`) VALUES
(1, 1, 'halo', 0, 1, '2026-11-21 02:35:17'),
(2, 1, 'halo', 0, 1, '2026-11-21 08:46:42'),
(3, 1, 'p', 0, 1, '2026-11-21 08:52:52'),
(4, 4, 'Aku merasa kewalahan dengan bany...', 1, 1, '2026-11-21 21:54:43'),
(5, 4, 'p', 0, 1, '2026-11-21 22:05:12'),
(6, 5, 'Aku merasa kewalahan dengan bany...', 0, 0, '2026-11-21 22:43:51'),
(7, 5, 'halo', 0, 0, '2026-11-21 23:04:44'),
(8, 5, 'halo', 0, 0, '2026-11-21 23:30:22'),
(9, 6, 'halo', 0, 1, '2026-11-22 08:36:51'),
(10, 6, 'Aku merasa kewalahan dengan bany...', 0, 1, '2026-11-22 08:44:00'),
(11, 6, 'halo', 0, 1, '2026-11-22 08:58:25'),
(12, 6, 'halo', 0, 1, '2026-11-22 09:01:45'),
(13, 6, 'halo', 0, 1, '2026-11-22 09:03:38'),
(14, 6, 'aku merasa bosan', 0, 1, '2026-11-22 09:16:43'),
(15, 6, 'halo', 0, 1, '2026-11-22 09:29:47'),
(16, 6, 'halo', 0, 1, '2026-11-22 09:32:22'),
(17, 6, 'hallo', 0, 1, '2026-11-22 09:36:32'),
(18, 6, 'halo', 0, 1, '2026-11-22 09:41:00'),
(19, 6, 'halo', 0, 1, '2026-11-22 09:41:09'),
(20, 6, 'halo', 0, 1, '2026-11-22 09:41:15'),
(21, 6, 'Halo Sora, hari ini aku capek banget habis ku...', 0, 1, '2026-11-22 09:42:04'),
(22, 6, 'h', 0, 1, '2026-11-22 09:42:09'),
(23, 6, 'halo', 0, 0, '2026-11-22 09:46:58'),
(24, 6, 'halo', 0, 0, '2026-11-22 09:47:08'),
(25, 6, 'halo', 0, 0, '2026-11-22 09:47:44'),
(29, 7, 'halo', 0, 0, '2026-11-22 10:34:15'),
(30, 7, 'halo', 0, 0, '2026-11-22 10:39:18'),
(31, 7, 'halo', 0, 0, '2026-11-22 10:49:25'),
(32, 7, 'halo', 0, 0, '2026-11-22 10:50:52'),
(33, 7, 'p', 0, 0, '2026-11-22 11:43:47'),
(34, 7, 'halo', 0, 0, '2026-11-22 11:57:46'),
(35, 7, 'halo', 0, 0, '2026-11-22 12:02:31'),
(36, 6, 'halo', 0, 0, '2026-11-22 12:10:32'),
(37, 6, 'halo', 0, 0, '2026-11-22 12:11:31'),
(38, 6, 'halo', 0, 0, '2026-11-22 12:14:31'),
(39, 6, 'kok saya strees ya', 0, 0, '2026-11-22 12:58:22'),
(40, 8, 'hola', 0, 1, '2026-11-22 13:12:05'),
(41, 8, 'halo', 0, 1, '2026-11-22 13:21:58'),
(42, 8, 'test', 0, 1, '2026-11-22 13:29:51'),
(43, 8, 'halo', 0, 1, '2026-11-22 13:31:54'),
(44, 9, 'halo', 0, 1, '2026-11-22 15:37:41'),
(45, 9, 'halo', 0, 1, '2026-11-22 15:38:57'),
(46, 9, 'halo', 0, 1, '2026-11-22 15:43:53'),
(47, 9, 'halo', 0, 0, '2026-11-22 15:44:15'),
(48, 9, 'halo', 0, 0, '2026-11-22 15:44:40'),
(49, 9, 'halo', 0, 0, '2026-11-22 15:47:25'),
(50, 9, 'halo', 0, 0, '2026-11-22 15:50:25'),
(51, 10, 'halo', 0, 1, '2026-11-22 15:51:18'),
(52, 10, 'halo', 0, 1, '2026-11-22 15:52:48'),
(53, 10, 'halo', 0, 1, '2026-11-22 15:55:52'),
(54, 10, 'halo', 0, 1, '2026-11-22 15:56:01'),
(55, 10, 'halo', 0, 1, '2026-11-22 15:57:12'),
(56, 10, 'halo', 0, 1, '2026-11-22 15:59:43'),
(57, 10, 'halo', 0, 1, '2026-11-22 16:00:34'),
(58, 10, 'halo', 0, 1, '2026-11-22 16:01:52'),
(59, 10, 'halo', 0, 1, '2026-11-22 16:06:02'),
(60, 10, 'halo', 0, 1, '2026-11-22 16:07:15'),
(61, 10, 'halo', 0, 1, '2026-11-22 16:09:28'),
(62, 10, 'halo', 0, 0, '2026-11-22 16:18:19'),
(63, 10, 'test', 0, 0, '2026-11-22 16:21:12'),
(64, 11, 'uy', 0, 1, '2026-11-22 16:27:23'),
(65, 11, 'halo', 0, 1, '2026-11-23 06:22:05'),
(66, 1, 'halo', 0, 1, '2026-11-23 07:18:22'),
(67, 1, 'halo', 0, 1, '2026-11-23 07:18:36'),
(68, 12, 'halo', 0, 1, '2026-11-23 07:49:48'),
(69, 12, 'saya habis jatug dari motor', 0, 1, '2026-11-23 08:24:44'),
(70, 14, 'kamu tahu perasaanku', 0, 1, '2026-11-23 10:08:14');

-- --------------------------------------------------------

--
-- Struktur dari tabel `community_posts`
--

CREATE TABLE `community_posts` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `alias_name` varchar(60) NOT NULL,
  `category` enum('Cerita Hari Ini','Butuh Semangat','Pencapaian Kecil') DEFAULT 'Cerita Hari Ini',
  `content` text NOT NULL,
  `hug_count` int(11) DEFAULT 1,
  `created_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `community_posts`
--

INSERT INTO `community_posts` (`id`, `user_id`, `alias_name`, `category`, `content`, `hug_count`, `created_at`) VALUES
(1, 1, 'Pejuang Langkah Kecil #104', 'Pencapaian Kecil', 'Hari ini akhirnya berhasil menyelesaikan satu bab tugas kuliah yang tertunda seminggu tanpa menyalahkan diri sendiri.', 41, '2026-11-21 02:11:45'),
(2, 1, 'Langit Sore #209', 'Butuh Semangat', 'Kepala terasa penuh akhir-akhir ini, tapi mencoba tetap bertahan dan tidur lebih awal malam ini.', 23, '2026-11-21 02:11:45');

-- --------------------------------------------------------

--
-- Struktur dari tabel `daily_missions`
--

CREATE TABLE `daily_missions` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `mission_date` date NOT NULL,
  `mission_key` varchar(40) NOT NULL,
  `progress` int(11) NOT NULL DEFAULT 0,
  `is_claimed` tinyint(1) NOT NULL DEFAULT 0,
  `claimed_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `daily_missions`
--

INSERT INTO `daily_missions` (`id`, `user_id`, `mission_date`, `mission_key`, `progress`, `is_claimed`, `claimed_at`) VALUES
(1, 4, '2026-11-22', 'login_harian', 1, 1, '2026-11-22 05:04:12'),
(2, 4, '2026-11-22', 'chat_ai', 3, 1, '2026-11-22 05:05:16'),
(3, 4, '2026-11-22', 'baca_artikel', 1, 1, '2026-11-22 05:10:12'),
(4, 4, '2026-11-22', 'dengar_musik', 3, 1, '2026-11-22 05:07:33'),
(5, 4, '2026-11-22', 'tulis_jurnal', 1, 1, '2026-11-22 05:04:15'),
(6, 4, '2026-11-22', 'checkin_mood', 1, 1, '2026-11-22 05:04:16'),
(30, 5, '2026-11-22', 'login_harian', 1, 1, '2026-11-22 05:31:47'),
(31, 5, '2026-11-22', 'chat_ai', 3, 1, '2026-11-22 05:44:21'),
(32, 5, '2026-11-22', 'baca_artikel', 0, 0, NULL),
(33, 5, '2026-11-22', 'dengar_musik', 3, 0, NULL),
(34, 5, '2026-11-22', 'tulis_jurnal', 1, 1, '2026-11-22 05:31:49'),
(35, 5, '2026-11-22', 'checkin_mood', 1, 0, NULL),
(49, 1, '2026-11-22', 'login_harian', 1, 1, '2026-11-22 15:34:56'),
(50, 1, '2026-11-22', 'chat_ai', 0, 0, NULL),
(51, 1, '2026-11-22', 'baca_artikel', 0, 0, NULL),
(52, 1, '2026-11-22', 'dengar_musik', 1, 0, NULL),
(53, 1, '2026-11-22', 'tulis_jurnal', 0, 0, NULL),
(54, 1, '2026-11-22', 'checkin_mood', 1, 0, NULL),
(57, 6, '2026-11-22', 'login_harian', 1, 1, '2026-11-22 15:44:22'),
(58, 6, '2026-11-22', 'chat_ai', 3, 1, '2026-11-22 15:54:34'),
(59, 6, '2026-11-22', 'baca_artikel', 1, 1, '2026-11-22 16:07:01'),
(60, 6, '2026-11-22', 'dengar_musik', 3, 1, '2026-11-22 16:07:10'),
(61, 6, '2026-11-22', 'tulis_jurnal', 1, 1, '2026-11-22 16:02:33'),
(62, 6, '2026-11-22', 'checkin_mood', 1, 1, '2026-11-22 16:02:34'),
(114, 7, '2026-11-22', 'login_harian', 1, 1, '2026-11-22 18:57:37'),
(115, 7, '2026-11-22', 'chat_ai', 3, 1, '2026-11-22 18:57:38'),
(116, 7, '2026-11-22', 'baca_artikel', 0, 0, NULL),
(117, 7, '2026-11-22', 'dengar_musik', 1, 0, NULL),
(118, 7, '2026-11-22', 'tulis_jurnal', 1, 1, '2026-11-22 18:57:40'),
(119, 7, '2026-11-22', 'checkin_mood', 1, 0, NULL),
(142, 8, '2026-11-22', 'login_harian', 1, 1, '2026-11-22 20:12:16'),
(143, 8, '2026-11-22', 'chat_ai', 3, 1, '2026-11-22 20:30:28'),
(144, 8, '2026-11-22', 'baca_artikel', 1, 1, '2026-11-22 20:30:59'),
(145, 8, '2026-11-22', 'dengar_musik', 3, 1, '2026-11-22 20:31:16'),
(146, 8, '2026-11-22', 'tulis_jurnal', 1, 1, '2026-11-22 20:12:17'),
(147, 8, '2026-11-22', 'checkin_mood', 1, 1, '2026-11-22 20:12:18'),
(160, 9, '2026-11-22', 'login_harian', 1, 1, '2026-11-22 22:13:39'),
(161, 9, '2026-11-22', 'chat_ai', 3, 0, NULL),
(162, 9, '2026-11-22', 'baca_artikel', 0, 0, NULL),
(163, 9, '2026-11-22', 'dengar_musik', 3, 1, '2026-11-22 22:33:40'),
(164, 9, '2026-11-22', 'tulis_jurnal', 1, 1, '2026-11-22 22:32:08'),
(165, 9, '2026-11-22', 'checkin_mood', 1, 1, '2026-11-22 22:32:09'),
(178, 10, '2026-11-22', 'login_harian', 1, 1, '2026-11-22 23:21:47'),
(179, 10, '2026-11-22', 'chat_ai', 3, 1, '2026-11-22 23:21:48'),
(180, 10, '2026-11-22', 'baca_artikel', 0, 0, NULL),
(181, 10, '2026-11-22', 'dengar_musik', 0, 0, NULL),
(182, 10, '2026-11-22', 'tulis_jurnal', 1, 1, '2026-11-22 23:21:50'),
(183, 10, '2026-11-22', 'checkin_mood', 1, 1, '2026-11-22 23:21:51'),
(198, 11, '2026-11-22', 'login_harian', 1, 0, NULL),
(199, 11, '2026-11-22', 'chat_ai', 1, 0, NULL),
(200, 11, '2026-11-22', 'baca_artikel', 0, 0, NULL),
(201, 11, '2026-11-22', 'dengar_musik', 0, 0, NULL),
(202, 11, '2026-11-22', 'tulis_jurnal', 1, 0, NULL),
(203, 11, '2026-11-22', 'checkin_mood', 1, 0, NULL),
(206, 11, '2026-11-23', 'login_harian', 1, 1, '2026-11-23 13:22:10'),
(207, 11, '2026-11-23', 'chat_ai', 2, 0, NULL),
(208, 11, '2026-11-23', 'baca_artikel', 0, 0, NULL),
(209, 11, '2026-11-23', 'dengar_musik', 0, 0, NULL),
(210, 11, '2026-11-23', 'tulis_jurnal', 0, 0, NULL),
(211, 11, '2026-11-23', 'checkin_mood', 1, 1, '2026-11-23 13:41:55'),
(213, 1, '2026-11-23', 'login_harian', 1, 1, '2026-11-23 13:12:16'),
(214, 1, '2026-11-23', 'chat_ai', 2, 0, NULL),
(215, 1, '2026-11-23', 'baca_artikel', 1, 1, '2026-11-23 17:45:51'),
(216, 1, '2026-11-23', 'dengar_musik', 3, 1, '2026-11-23 14:36:40'),
(217, 1, '2026-11-23', 'tulis_jurnal', 1, 1, '2026-11-23 17:45:53'),
(218, 1, '2026-11-23', 'checkin_mood', 1, 1, '2026-11-23 14:36:42'),
(238, 12, '2026-11-23', 'login_harian', 1, 1, '2026-11-23 15:22:57'),
(239, 12, '2026-11-23', 'chat_ai', 2, 0, NULL),
(240, 12, '2026-11-23', 'baca_artikel', 1, 1, '2026-11-23 15:22:57'),
(241, 12, '2026-11-23', 'dengar_musik', 2, 0, NULL),
(242, 12, '2026-11-23', 'tulis_jurnal', 1, 1, '2026-11-23 15:51:20'),
(243, 12, '2026-11-23', 'checkin_mood', 1, 1, '2026-11-23 15:51:22'),
(250, 13, '2026-11-23', 'login_harian', 1, 0, NULL),
(251, 13, '2026-11-23', 'chat_ai', 0, 0, NULL),
(252, 13, '2026-11-23', 'baca_artikel', 0, 0, NULL),
(253, 13, '2026-11-23', 'dengar_musik', 0, 0, NULL),
(254, 13, '2026-11-23', 'tulis_jurnal', 1, 0, NULL),
(255, 13, '2026-11-23', 'checkin_mood', 1, 0, NULL),
(257, 14, '2026-11-23', 'login_harian', 1, 0, NULL),
(258, 14, '2026-11-23', 'chat_ai', 3, 0, NULL),
(259, 14, '2026-11-23', 'baca_artikel', 0, 0, NULL),
(260, 14, '2026-11-23', 'dengar_musik', 3, 0, NULL),
(261, 14, '2026-11-23', 'tulis_jurnal', 1, 0, NULL),
(262, 14, '2026-11-23', 'checkin_mood', 1, 0, NULL),
(281, 15, '2026-11-23', 'login_harian', 1, 0, NULL),
(282, 15, '2026-11-23', 'chat_ai', 0, 0, NULL),
(283, 15, '2026-11-23', 'baca_artikel', 0, 0, NULL),
(284, 15, '2026-11-23', 'dengar_musik', 0, 0, NULL),
(285, 15, '2026-11-23', 'tulis_jurnal', 1, 0, NULL),
(286, 15, '2026-11-23', 'checkin_mood', 1, 0, NULL),
(288, 16, '2026-11-23', 'login_harian', 1, 0, NULL),
(289, 16, '2026-11-23', 'chat_ai', 0, 0, NULL),
(290, 16, '2026-11-23', 'baca_artikel', 0, 0, NULL),
(291, 16, '2026-11-23', 'dengar_musik', 0, 0, NULL),
(292, 16, '2026-11-23', 'tulis_jurnal', 1, 0, NULL),
(293, 16, '2026-11-23', 'checkin_mood', 1, 0, NULL),
(295, 17, '2026-11-23', 'login_harian', 1, 0, NULL),
(296, 17, '2026-11-23', 'chat_ai', 0, 0, NULL),
(297, 17, '2026-11-23', 'baca_artikel', 0, 0, NULL),
(298, 17, '2026-11-23', 'dengar_musik', 0, 0, NULL),
(299, 17, '2026-11-23', 'tulis_jurnal', 1, 0, NULL),
(300, 17, '2026-11-23', 'checkin_mood', 1, 0, NULL),
(302, 18, '2026-11-23', 'login_harian', 1, 0, NULL),
(303, 18, '2026-11-23', 'chat_ai', 0, 0, NULL),
(304, 18, '2026-11-23', 'baca_artikel', 0, 0, NULL),
(305, 18, '2026-11-23', 'dengar_musik', 0, 0, NULL),
(306, 18, '2026-11-23', 'tulis_jurnal', 1, 0, NULL),
(307, 18, '2026-11-23', 'checkin_mood', 1, 0, NULL),
(309, 19, '2026-11-23', 'login_harian', 1, 0, NULL),
(310, 19, '2026-11-23', 'chat_ai', 0, 0, NULL),
(311, 19, '2026-11-23', 'baca_artikel', 0, 0, NULL),
(312, 19, '2026-11-23', 'dengar_musik', 0, 0, NULL),
(313, 19, '2026-11-23', 'tulis_jurnal', 1, 0, NULL),
(314, 19, '2026-11-23', 'checkin_mood', 1, 0, NULL),
(316, 20, '2026-11-23', 'login_harian', 1, 0, NULL),
(317, 20, '2026-11-23', 'chat_ai', 0, 0, NULL),
(318, 20, '2026-11-23', 'baca_artikel', 0, 0, NULL),
(319, 20, '2026-11-23', 'dengar_musik', 0, 0, NULL),
(320, 20, '2026-11-23', 'tulis_jurnal', 1, 0, NULL),
(321, 20, '2026-11-23', 'checkin_mood', 1, 0, NULL),
(323, 21, '2026-11-23', 'login_harian', 1, 1, '2026-11-23 18:41:37'),
(324, 21, '2026-11-23', 'chat_ai', 0, 0, NULL),
(325, 21, '2026-11-23', 'baca_artikel', 0, 0, NULL),
(326, 21, '2026-11-23', 'dengar_musik', 0, 0, NULL),
(327, 21, '2026-11-23', 'tulis_jurnal', 1, 1, '2026-11-23 18:55:05'),
(328, 21, '2026-11-23', 'checkin_mood', 1, 1, '2026-11-23 18:55:06');

-- --------------------------------------------------------

--
-- Struktur dari tabel `journals`
--

CREATE TABLE `journals` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `title` varchar(150) NOT NULL,
  `content` text NOT NULL,
  `mood` varchar(50) DEFAULT 'tenang',
  `created_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `journals`
--

INSERT INTO `journals` (`id`, `user_id`, `title`, `content`, `mood`, `created_at`) VALUES
(1, 1, 'Langkah Kecil Pagi Ini', 'Hari ini mencoba memulai aktivitas tanpa terburu-buru. Menarik napas dalam selama 5 menit ternyata cukup membantu menenangkan pikiran.', 'tenang', '2026-11-21 02:11:21'),
(2, 2, 'Hari Pertama di Tempat Bicara', 'Memulai ruang aman untuk mengenali perasaan dan memberi jeda bagi pikiran sendiri.', 'tenang', '2026-11-21 11:40:04'),
(3, 3, 'Hari Pertama di Tempat Bicara', 'Memulai ruang aman untuk mengenali perasaan dan memberi jeda bagi pikiran sendiri.', 'tenang', '2026-11-21 21:21:19'),
(4, 4, 'Hari Pertama di Tempat Bicara', 'Memulai ruang aman untuk mengenali perasaan dan memberi jeda bagi pikiran sendiri.', 'tenang', '2026-11-21 21:40:52'),
(5, 4, 'Capek bro', 'mboh', 'netral', '2026-11-21 22:11:51'),
(6, 5, 'Hari Pertama di Tempat Bicara', 'Memulai ruang aman untuk mengenali perasaan dan memberi jeda bagi pikiran sendiri.', 'tenang', '2026-11-21 22:25:58'),
(7, 6, 'Hari Pertama di Tempat Bicara', 'Memulai ruang aman untuk mengenali perasaan dan memberi jeda bagi pikiran sendiri.', 'tenang', '2026-11-22 08:36:43'),
(8, 7, 'Hari Pertama di Tempat Bicara', 'Memulai ruang aman untuk mengenali perasaan dan memberi jeda bagi pikiran sendiri.', 'tenang', '2026-11-22 10:27:01'),
(9, 8, 'Hari Pertama di Tempat Bicara', 'Memulai ruang aman untuk mengenali perasaan dan memberi jeda bagi pikiran sendiri.', 'tenang', '2026-11-22 13:11:57'),
(10, 9, 'Hari Pertama di Tempat Bicara', 'Memulai ruang aman untuk mengenali perasaan dan memberi jeda bagi pikiran sendiri.', 'tenang', '2026-11-22 15:09:08'),
(11, 10, 'Hari Pertama di Tempat Bicara', 'Memulai ruang aman untuk mengenali perasaan dan memberi jeda bagi pikiran sendiri.', 'tenang', '2026-11-22 15:51:10'),
(12, 11, 'Hari Pertama di Tempat Bicara', 'Memulai ruang aman untuk mengenali perasaan dan memberi jeda bagi pikiran sendiri.', 'tenang', '2026-11-22 16:26:09'),
(13, 1, 'Default', 'Alhamdulillah', 'bahagia', '2026-11-23 07:38:40'),
(14, 12, 'Hari Pertama di Tempat Bicara', 'Memulai ruang aman untuk mengenali perasaan dan memberi jeda bagi pikiran sendiri.', 'tenang', '2026-11-23 07:47:21'),
(15, 13, 'Hari Pertama di Tempat Bicara', 'Memulai ruang aman untuk mengenali perasaan dan memberi jeda bagi pikiran sendiri.', 'tenang', '2026-11-23 09:08:57'),
(16, 14, 'Hari Pertama di Tempat Bicara', 'Memulai ruang aman untuk mengenali perasaan dan memberi jeda bagi pikiran sendiri.', 'tenang', '2026-11-23 09:58:25'),
(17, 15, 'Hari Pertama di Tempat Bicara', 'Memulai ruang aman untuk mengenali perasaan dan memberi jeda bagi pikiran sendiri.', 'tenang', '2026-11-23 11:25:00'),
(18, 16, 'Hari Pertama di Tempat Bicara', 'Memulai ruang aman untuk mengenali perasaan dan memberi jeda bagi pikiran sendiri.', 'tenang', '2026-11-23 11:28:22'),
(19, 17, 'Hari Pertama di Tempat Bicara', 'Memulai ruang aman untuk mengenali perasaan dan memberi jeda bagi pikiran sendiri.', 'tenang', '2026-11-23 11:29:53'),
(20, 18, 'Hari Pertama di Tempat Bicara', 'Memulai ruang aman untuk mengenali perasaan dan memberi jeda bagi pikiran sendiri.', 'tenang', '2026-11-23 11:32:47'),
(21, 19, 'Hari Pertama di Tempat Bicara', 'Memulai ruang aman untuk mengenali perasaan dan memberi jeda bagi pikiran sendiri.', 'tenang', '2026-11-23 11:36:41'),
(22, 20, 'Hari Pertama di Tempat Bicara', 'Memulai ruang aman untuk mengenali perasaan dan memberi jeda bagi pikiran sendiri.', 'tenang', '2026-11-23 11:39:49'),
(23, 21, 'Hari Pertama di Tempat Bicara', 'Memulai ruang aman untuk mengenali perasaan dan memberi jeda bagi pikiran sendiri.', 'tenang', '2026-11-23 11:41:01');

-- --------------------------------------------------------

--
-- Struktur dari tabel `mood_logs`
--

CREATE TABLE `mood_logs` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `mood_type` varchar(30) NOT NULL,
  `note` varchar(255) DEFAULT NULL,
  `logged_date` date NOT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `mood_logs`
--

INSERT INTO `mood_logs` (`id`, `user_id`, `mood_type`, `note`, `logged_date`, `created_at`) VALUES
(1, 1, 'tenang', NULL, '2026-11-21', '2026-11-21 02:34:31'),
(2, 1, 'tenang', NULL, '2026-11-21', '2026-11-21 02:34:33'),
(3, 1, 'tenang', NULL, '2026-11-21', '2026-11-21 02:34:33'),
(4, 1, 'tenang', NULL, '2026-11-21', '2026-11-21 02:34:34'),
(5, 1, 'tenang', NULL, '2026-11-21', '2026-11-21 02:34:39'),
(6, 1, 'tenang', NULL, '2026-11-21', '2026-11-21 02:34:39'),
(7, 1, 'tenang', NULL, '2026-11-21', '2026-11-21 02:34:39'),
(8, 1, 'tenang', NULL, '2026-11-21', '2026-11-21 02:34:39'),
(9, 1, 'tenang', NULL, '2026-11-21', '2026-11-21 02:34:39'),
(10, 1, 'tenang', NULL, '2026-11-21', '2026-11-21 02:34:40'),
(11, 1, 'tenang', NULL, '2026-11-21', '2026-11-21 02:34:40'),
(12, 1, 'tenang', NULL, '2026-11-21', '2026-11-21 02:34:40'),
(13, 1, 'tenang', NULL, '2026-11-21', '2026-11-21 02:34:41'),
(14, 1, 'tenang', NULL, '2026-11-21', '2026-11-21 02:34:41'),
(15, 1, 'tenang', NULL, '2026-11-21', '2026-11-21 08:52:25'),
(16, 1, 'tenang', NULL, '2026-11-21', '2026-11-21 08:52:25'),
(17, 1, 'tenang', NULL, '2026-11-21', '2026-11-21 08:52:25'),
(18, 1, 'tenang', NULL, '2026-11-21', '2026-11-21 08:52:25'),
(19, 1, 'tenang', NULL, '2026-11-21', '2026-11-21 08:52:26'),
(20, 1, 'tenang', NULL, '2026-11-21', '2026-11-21 08:52:26'),
(21, 1, 'tenang', NULL, '2026-11-21', '2026-11-21 08:52:26'),
(22, 1, 'tenang', NULL, '2026-11-21', '2026-11-21 08:52:26'),
(23, 1, 'senang', NULL, '2026-11-21', '2026-11-21 08:58:48'),
(24, 1, 'senang', NULL, '2026-11-21', '2026-11-21 09:13:00'),
(25, 1, 'senang', NULL, '2026-11-21', '2026-11-21 09:13:16'),
(26, 1, 'senang', NULL, '2026-11-21', '2026-11-21 09:13:18'),
(27, 1, 'tenang', NULL, '2026-11-21', '2026-11-21 09:13:23'),
(28, 1, 'senang', NULL, '2026-11-21', '2026-11-21 11:12:55'),
(29, 1, 'senang', NULL, '2026-11-21', '2026-11-21 11:21:57'),
(30, 1, 'senang', NULL, '2026-11-21', '2026-11-21 11:32:31'),
(31, 2, 'tenang', NULL, '2026-11-21', '2026-11-21 11:50:36'),
(32, 3, 'senang', NULL, '2026-11-21', '2026-11-21 21:22:41'),
(33, 3, 'bahagia', NULL, '2026-11-21', '2026-11-21 21:37:22'),
(34, 3, 'bahagia', NULL, '2026-11-21', '2026-11-21 21:37:25'),
(35, 3, 'bahagia', NULL, '2026-11-21', '2026-11-21 21:37:27'),
(36, 3, 'bahagia', NULL, '2026-11-21', '2026-11-21 21:37:45'),
(37, 3, 'bahagia', NULL, '2026-11-21', '2026-11-21 21:39:09'),
(38, 3, 'netral', NULL, '2026-11-21', '2026-11-21 21:39:18'),
(39, 3, 'kecewa', NULL, '2026-11-21', '2026-11-21 21:39:21'),
(40, 4, 'bahagia', NULL, '2026-11-21', '2026-11-21 21:40:55'),
(41, 4, 'bahagia', NULL, '2026-11-22', '2026-11-21 21:42:58'),
(42, 4, 'netral', NULL, '2026-11-22', '2026-11-21 21:43:02'),
(43, 4, 'menangis', NULL, '2026-11-22', '2026-11-21 21:43:12'),
(44, 4, 'marah', NULL, '2026-11-22', '2026-11-21 21:43:19'),
(45, 4, 'bahagia', NULL, '2026-11-22', '2026-11-21 21:43:34'),
(46, 4, 'kecewa', NULL, '2026-11-22', '2026-11-21 21:43:36'),
(47, 4, 'sedih', NULL, '2026-11-22', '2026-11-21 21:43:37'),
(48, 4, 'netral', NULL, '2026-11-22', '2026-11-21 21:43:40'),
(49, 4, 'netral', NULL, '2026-11-22', '2026-11-21 21:47:49'),
(50, 4, 'sedih', NULL, '2026-11-22', '2026-11-21 21:47:51'),
(51, 4, 'netral', NULL, '2026-11-22', '2026-11-21 21:48:02'),
(52, 4, 'bahagia', NULL, '2026-11-22', '2026-11-21 21:51:55'),
(53, 4, 'netral', NULL, '2026-11-22', '2026-11-21 21:51:56'),
(54, 4, 'marah', NULL, '2026-11-22', '2026-11-21 21:51:59'),
(55, 4, 'kecewa', NULL, '2026-11-22', '2026-11-21 21:52:00'),
(56, 4, 'menangis', NULL, '2026-11-22', '2026-11-21 21:52:01'),
(57, 4, 'sedih', NULL, '2026-11-22', '2026-11-21 21:52:03'),
(58, 4, 'bahagia', NULL, '2026-11-22', '2026-11-21 21:55:31'),
(59, 5, 'bahagia', NULL, '2026-11-22', '2026-11-21 22:26:00'),
(60, 5, 'netral', NULL, '2026-11-22', '2026-11-21 22:39:55'),
(61, 5, 'bahagia', NULL, '2026-11-22', '2026-11-21 22:55:06'),
(62, 5, 'netral', NULL, '2026-11-22', '2026-11-21 22:55:19'),
(63, 1, 'bahagia', NULL, '2026-11-22', '2026-11-22 08:34:12'),
(64, 6, 'bahagia', NULL, '2026-11-22', '2026-11-22 08:36:45'),
(65, 6, 'bahagia', NULL, '2026-11-22', '2026-11-22 09:12:21'),
(66, 6, 'bahagia', NULL, '2026-11-22', '2026-11-22 09:12:25'),
(67, 6, 'bahagia', NULL, '2026-11-22', '2026-11-22 09:12:31'),
(68, 6, 'bahagia', NULL, '2026-11-22', '2026-11-22 09:12:34'),
(69, 6, 'bahagia', NULL, '2026-11-22', '2026-11-22 09:12:40'),
(70, 6, 'bahagia', NULL, '2026-11-22', '2026-11-22 09:14:09'),
(71, 6, 'menangis', NULL, '2026-11-22', '2026-11-22 09:24:20'),
(72, 6, 'bahagia', NULL, '2026-11-22', '2026-11-22 09:24:25'),
(73, 6, 'bahagia', NULL, '2026-11-22', '2026-11-22 09:24:27'),
(74, 7, 'bahagia', NULL, '2026-11-22', '2026-11-22 10:27:04'),
(75, 6, 'bahagia', NULL, '2026-11-22', '2026-11-22 12:58:14'),
(76, 8, 'bahagia', NULL, '2026-11-22', '2026-11-22 13:12:00'),
(77, 9, 'bahagia', NULL, '2026-11-22', '2026-11-22 15:09:16'),
(78, 9, 'bahagia', NULL, '2026-11-22', '2026-11-22 15:17:57'),
(79, 10, 'bahagia', NULL, '2026-11-22', '2026-11-22 15:51:12'),
(80, 11, 'bahagia', NULL, '2026-11-22', '2026-11-22 16:26:12'),
(81, 11, 'bahagia', NULL, '2026-11-23', '2026-11-23 05:42:31'),
(82, 1, 'bahagia', NULL, '2026-11-23', '2026-11-23 06:12:06'),
(83, 11, 'netral', NULL, '2026-11-23', '2026-11-23 06:42:35'),
(84, 11, 'bahagia', NULL, '2026-11-23', '2026-11-23 06:42:37'),
(85, 11, 'bahagia', NULL, '2026-11-23', '2026-11-23 06:42:40'),
(86, 12, 'bahagia', NULL, '2026-11-23', '2026-11-23 07:47:23'),
(87, 12, 'netral', NULL, '2026-11-23', '2026-11-23 08:32:51'),
(88, 13, 'bahagia', NULL, '2026-11-23', '2026-11-23 09:09:48'),
(89, 14, 'bahagia', NULL, '2026-11-23', '2026-11-23 10:00:11'),
(90, 11, 'netral', NULL, '2026-11-23', '2026-11-23 11:17:27'),
(91, 11, 'bahagia', NULL, '2026-11-23', '2026-11-23 11:24:08'),
(92, 15, 'bahagia', NULL, '2026-11-23', '2026-11-23 11:25:03'),
(93, 16, 'bahagia', NULL, '2026-11-23', '2026-11-23 11:28:24'),
(94, 17, 'bahagia', NULL, '2026-11-23', '2026-11-23 11:29:54'),
(95, 18, 'bahagia', NULL, '2026-11-23', '2026-11-23 11:32:49'),
(96, 19, 'bahagia', NULL, '2026-11-23', '2026-11-23 11:36:43'),
(97, 20, 'bahagia', NULL, '2026-11-23', '2026-11-23 11:39:51'),
(98, 21, 'bahagia', NULL, '2026-11-23', '2026-11-23 11:41:02'),
(99, 21, 'bahagia', NULL, '2026-11-23', '2026-11-23 11:55:23');

-- --------------------------------------------------------

--
-- Struktur dari tabel `relaxation_music`
--

CREATE TABLE `relaxation_music` (
  `id` int(11) NOT NULL,
  `title` varchar(150) NOT NULL,
  `artist` varchar(100) NOT NULL,
  `category` enum('Fokus','Tidur','Tenang','Hujan') NOT NULL,
  `duration` varchar(10) NOT NULL,
  `audio_url` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `relaxation_music`
--

INSERT INTO `relaxation_music` (`id`, `title`, `artist`, `category`, `duration`, `audio_url`) VALUES
(1, 'Hujan Sore di Beranda', 'Suara Alam', 'Hujan', '03:45', 'https://www.soundhelix.com/examples/mp3/SoundHelix-Song-1.mp3'),
(2, 'Napas Perlahan', 'Ruang Harmoni', 'Tenang', '04:12', 'https://www.soundhelix.com/examples/mp3/SoundHelix-Song-2.mp3'),
(3, 'Alunan Fokus Pagi', 'Nada Lembut', 'Fokus', '05:00', 'https://www.soundhelix.com/examples/mp3/SoundHelix-Song-3.mp3'),
(4, 'Malam Tanpa Beban', 'Lullaby Studio', 'Tidur', '06:20', 'https://www.soundhelix.com/examples/mp3/SoundHelix-Song-4.mp3');

-- --------------------------------------------------------

--
-- Struktur dari tabel `screenings`
--

CREATE TABLE `screenings` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `test_type` enum('PHQ-9','GAD-7') NOT NULL,
  `total_score` int(11) NOT NULL,
  `severity_label` varchar(80) NOT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `screenings`
--

INSERT INTO `screenings` (`id`, `user_id`, `test_type`, `total_score`, `severity_label`, `created_at`) VALUES
(1, 1, 'PHQ-9', 0, 'Minimal / Stabil', '2026-11-21 09:09:03'),
(2, 1, 'PHQ-9', 0, 'Minimal / Stabil', '2026-11-21 09:09:04'),
(3, 1, 'PHQ-9', 0, 'Minimal / Stabil', '2026-11-21 09:09:04'),
(4, 1, 'PHQ-9', 0, 'Minimal / Stabil', '2026-11-21 09:09:04'),
(5, 1, 'PHQ-9', 0, 'Minimal / Stabil', '2026-11-21 09:09:04'),
(6, 4, 'PHQ-9', 0, 'Minimal / Stabil', '2026-11-21 22:11:24'),
(7, 4, 'PHQ-9', 21, 'Berat (Segera Hubungi Profesional)', '2026-11-21 22:12:13'),
(8, 6, 'PHQ-9', 0, 'Minimal / Stabil', '2026-11-22 09:10:44'),
(9, 6, 'PHQ-9', 0, 'Minimal / Stabil', '2026-11-22 09:10:44'),
(10, 6, 'PHQ-9', 0, 'Minimal / Stabil', '2026-11-22 09:10:48'),
(11, 6, 'PHQ-9', 0, 'Minimal / Stabil', '2026-11-22 09:10:48'),
(12, 6, 'PHQ-9', 0, 'Minimal / Stabil', '2026-11-22 09:10:48'),
(13, 6, 'PHQ-9', 0, 'Minimal / Stabil', '2026-11-22 09:10:48'),
(14, 6, 'PHQ-9', 0, 'Minimal / Stabil', '2026-11-22 09:10:52'),
(15, 6, 'PHQ-9', 0, 'Minimal / Stabil', '2026-11-22 09:10:52'),
(16, 6, 'PHQ-9', 0, 'Minimal / Stabil', '2026-11-22 09:10:52'),
(17, 6, 'PHQ-9', 0, 'Minimal / Stabil', '2026-11-22 09:10:52'),
(18, 6, 'PHQ-9', 0, 'Minimal / Stabil', '2026-11-22 09:10:52'),
(19, 6, 'PHQ-9', 0, 'Minimal / Stabil', '2026-11-22 09:10:53'),
(20, 6, 'PHQ-9', 0, 'Minimal / Stabil', '2026-11-22 09:10:53'),
(21, 6, 'PHQ-9', 0, 'Minimal / Stabil', '2026-11-22 09:10:53'),
(22, 6, 'PHQ-9', 0, 'Minimal / Stabil', '2026-11-22 09:10:54'),
(23, 6, 'PHQ-9', 0, 'Minimal / Stabil', '2026-11-22 09:10:54'),
(24, 6, 'PHQ-9', 0, 'Minimal / Stabil', '2026-11-22 09:10:54'),
(25, 9, 'PHQ-9', 0, 'Minimal / Sehat', '2026-11-22 15:18:15'),
(26, 9, 'PHQ-9', 0, 'Minimal / Sehat', '2026-11-22 15:18:16'),
(27, 9, 'PHQ-9', 0, 'Minimal / Sehat', '2026-11-22 15:18:16'),
(28, 9, 'PHQ-9', 0, 'Minimal / Sehat', '2026-11-22 15:18:16'),
(29, 9, 'PHQ-9', 0, 'Minimal / Sehat', '2026-11-22 15:18:16'),
(30, 9, 'PHQ-9', 0, 'Minimal / Sehat', '2026-11-22 15:18:17'),
(31, 9, 'PHQ-9', 0, 'Minimal / Sehat', '2026-11-22 15:18:17'),
(32, 9, 'PHQ-9', 0, 'Minimal / Sehat', '2026-11-22 15:18:17'),
(33, 9, 'PHQ-9', 0, 'Minimal / Sehat', '2026-11-22 15:18:17'),
(34, 9, 'PHQ-9', 0, 'Minimal / Sehat', '2026-11-22 15:18:18'),
(35, 9, 'PHQ-9', 0, 'Minimal / Sehat', '2026-11-22 15:32:32'),
(36, 9, 'PHQ-9', 0, 'Minimal / Sehat', '2026-11-22 15:32:32'),
(37, 9, 'PHQ-9', 0, 'Minimal / Sehat', '2026-11-22 15:32:33'),
(38, 9, 'PHQ-9', 0, 'Minimal / Sehat', '2026-11-22 15:32:33'),
(39, 9, 'PHQ-9', 0, 'Minimal / Sehat', '2026-11-22 15:32:33'),
(40, 9, 'PHQ-9', 0, 'Minimal / Sehat', '2026-11-22 15:32:33'),
(41, 9, 'PHQ-9', 0, 'Minimal / Sehat', '2026-11-22 15:32:33'),
(42, 9, 'PHQ-9', 0, 'Minimal / Sehat', '2026-11-22 15:32:34'),
(43, 1, 'PHQ-9', 0, 'Minimal / Sehat', '2026-11-23 07:23:52'),
(44, 1, 'PHQ-9', 0, 'Minimal / Sehat', '2026-11-23 07:23:52'),
(45, 1, 'PHQ-9', 0, 'Minimal / Sehat', '2026-11-23 07:23:53'),
(46, 1, 'PHQ-9', 0, 'Minimal / Sehat', '2026-11-23 07:23:53'),
(47, 12, 'PHQ-9', 0, 'Minimal / Sehat', '2026-11-23 08:36:56'),
(48, 12, 'PHQ-9', 0, 'Minimal / Sehat', '2026-11-23 08:36:56'),
(49, 12, 'PHQ-9', 0, 'Minimal / Sehat', '2026-11-23 08:36:56'),
(50, 12, 'PHQ-9', 0, 'Minimal / Sehat', '2026-11-23 08:36:56'),
(51, 12, 'PHQ-9', 0, 'Minimal / Sehat', '2026-11-23 08:36:56'),
(52, 21, 'PHQ-9', 0, 'Minimal / Sehat', '2026-11-23 11:50:16'),
(53, 21, 'GAD-7', 0, 'Kecemasan Minimal', '2026-11-23 11:50:23'),
(54, 21, 'PHQ-9', 0, 'Minimal / Sehat', '2026-11-23 11:52:11'),
(55, 21, 'PHQ-9', 0, 'Minimal / Sehat', '2026-11-23 11:52:11');

-- --------------------------------------------------------

--
-- Struktur dari tabel `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `email` varchar(150) NOT NULL,
  `whatsapp` varchar(20) DEFAULT NULL,
  `password_hash` varchar(255) NOT NULL,
  `birth_date` date DEFAULT NULL,
  `level` int(11) DEFAULT 1,
  `exp` int(11) DEFAULT 0,
  `chat_quota` int(11) DEFAULT 20,
  `max_chat_quota` int(11) DEFAULT 20,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `remember_token` varchar(255) DEFAULT NULL,
  `avatar` varchar(255) DEFAULT NULL,
  `coins` int(11) NOT NULL DEFAULT 0,
  `active_theme` varchar(30) NOT NULL DEFAULT 'default',
  `reset_otp` varchar(10) DEFAULT NULL,
  `reset_otp_expires` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `users`
--

INSERT INTO `users` (`id`, `nama`, `email`, `whatsapp`, `password_hash`, `birth_date`, `level`, `exp`, `chat_quota`, `max_chat_quota`, `created_at`, `remember_token`, `avatar`, `coins`, `active_theme`, `reset_otp`, `reset_otp_expires`) VALUES
(1, 'mmmm', 'bagus@tempatbicara.id', '085859122099', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '2004-05-15', 10, 920, 0, 20, '2026-11-21 02:11:21', NULL, NULL, 0, 'default', '886665', '2026-11-23 20:44:46'),
(2, 'thr', 'thr@gmail.com', NULL, '$2y$12$qGQp3m2R2R94pYETHd.PyePds.LUdfBx2EXRd9xmiJ1ekvG/CDHIi', '1971-03-03', 1, 15, 20, 20, '2026-11-21 11:40:04', NULL, NULL, 0, 'default', NULL, NULL),
(3, 'sikuy', 'boleh@gmail.com', NULL, '$2y$12$MBHEiTmhHTf7B1QQWY6E/OICXHhRdIIV5aiPJSxkLv1H.TjDKxFrS', '2000-01-21', 2, 120, 20, 20, '2026-11-21 21:21:19', NULL, NULL, 0, 'default', NULL, NULL),
(4, 'bebek', 'bagus@gmail.com', NULL, '$2y$12$Nbbl2xQaJxezkFLD2b4xse9nqt3D12M.K9RK8xjEopHt5vBFmLKs6', '2000-01-12', 5, 480, 17, 20, '2026-11-21 21:40:52', NULL, 'uploads/avatars/avatar_4_1795298328.png', 19, 'ocean', NULL, NULL),
(5, 'sikuy', 'rosyid@gmail.com', NULL, '$2y$12$7IXZWjeJydZpB2vfe0dSeeU1dqdAtci1PLzFEOczr7tii6cXGw71q', '2000-08-12', 2, 190, 11, 20, '2026-11-21 22:25:58', NULL, NULL, 0, 'default', NULL, NULL),
(6, 'bebek', 'okebaik@gmail.com', NULL, '$2y$12$APAfbkeAACpDF6qipvzEFeCsabNW.9Utl.qttCSYRp1F8zxjbikKK', '2000-01-30', 9, 845, 4, 20, '2026-11-22 08:36:43', NULL, NULL, 0, 'default', NULL, NULL),
(7, 'hola', 'gading@gmail.com', NULL, '$2y$12$nxmJoVwxBzjrE8tIf.TAxOhBuvKMCo4vW8uoZbOG2YQnknLo2vM/O', '2000-12-11', 3, 250, 5, 20, '2026-11-22 10:27:01', NULL, NULL, 0, 'default', NULL, NULL),
(8, 'bebek', 'welekpoll@gmail.com', NULL, '$2y$12$zyIwr8j2jiq4gRhAIB.fy./jrolWilFcFzHewa2rzRLas.7Xg65au', '2000-01-01', 2, 195, 16, 20, '2026-11-22 13:11:57', NULL, NULL, 0, 'default', NULL, NULL),
(9, 'bebek', 'wuhelok.@gmail.com', NULL, '$2y$12$3G0ft1aKPa0iSd4UX35LHObdzdnhr8aNXL1sJOVWxtqkDs9CqwSEW', '2008-11-03', 6, 550, 13, 20, '2026-11-22 15:09:08', NULL, NULL, 0, 'default', NULL, NULL),
(10, 'sikuy', 'wuhelok1.@gmail.com', NULL, '$2y$12$GQ/CXC0aic.YR5FrzPF6O.cDsQ1hG0MmKFRXzP7UfFKynz97F/3cW', '1111-11-11', 3, 245, 7, 20, '2026-11-22 15:51:10', '2de5334371a5cc25378095041c1347e9a03a742792384a24585d5664d834e8d7', NULL, 0, 'default', NULL, NULL),
(11, 'Cihuy', 'eek@gmail.com', NULL, '$2y$12$c2Mln7C8sldtTlns0jB3I.33JFJjKouXnu6ac3TjuqzBLYTqLhEeS', '1111-11-11', 2, 165, 19, 20, '2026-11-22 16:26:09', NULL, 'uploads/avatars/avatar_11_1795431246.jpg', 0, 'default', NULL, NULL),
(12, 'bebek', 'test01@gmail.com', NULL, '$2y$12$77bm/k/YJzocaduFATpHs.pH38q9omNtDYiwkFbrL2oI0xrCeYt7O', '1111-11-11', 3, 240, 20, 20, '2026-11-23 07:47:21', NULL, NULL, 0, 'default', NULL, NULL),
(13, 'hola', 'flerrr@gmail.com', NULL, '$2y$12$6QncCW17I9dZazfPUCWZU.eQI6NYMp1eEodg3OXUpBfTDhSzGOLme', '1111-11-11', 1, 15, 20, 20, '2026-11-23 09:08:57', NULL, NULL, 0, 'default', NULL, NULL),
(14, 'thrm', 'thrm@yahoo.co.id', NULL, '$2y$12$NPzG0vhNsPenTiTwycBojOR/RA85zEOvJ8MsKuLRsYbZE5CsyouR.', '1988-03-03', 1, 35, 20, 20, '2026-11-23 09:58:25', NULL, NULL, 0, 'default', NULL, NULL),
(15, 'bebek', 'sed@anjay', NULL, '$2y$12$lDbUr0.OUaG6X.g86M7cgur.1o3Qo159qOrdoCHPdtZw74xqqESWO', '1111-11-11', 1, 15, 20, 20, '2026-11-23 11:25:00', NULL, NULL, 0, 'default', NULL, NULL),
(16, 'sikuy', '1234@okebaik', NULL, '$2y$12$rXezfL11tK8.SnzF6uvygeUFJV6lRdjqr8SfghAaN3lcZNoNbQ97u', '1111-11-11', 1, 15, 20, 20, '2026-11-23 11:28:22', NULL, NULL, 0, 'default', NULL, NULL),
(17, 'sikuy', '1223@eses', NULL, '$2y$12$qVAI0i0fokDdBDCwn.EUTe1P9dtGErCfb3Gz.V7t7wJga3oxgHS1W', '1111-11-11', 1, 15, 20, 20, '2026-11-23 11:29:53', NULL, NULL, 0, 'default', NULL, NULL),
(18, 'sikuy', '123@okoko', NULL, '$2y$12$jQ5l3ZuesG4GqMF8UQWso.u/tg76N/e49q6cpmkQ5ZlE0ruh9GC2m', '1111-11-11', 1, 15, 20, 20, '2026-11-23 11:32:47', NULL, NULL, 0, 'default', NULL, NULL),
(19, 'sikuy', '12334@dede', NULL, '$2y$12$SsxLe9jLXMilHAcyWq25EedwuTghxda5/77ecBDcR.qCjaMRvgItq', '1111-11-11', 1, 15, 20, 20, '2026-11-23 11:36:41', NULL, NULL, 0, 'default', NULL, NULL),
(20, 'sikuy', 'eek@ajaaaa', NULL, '$2y$12$wyUNhoI7BBzMh9oTRuWbKO1sdxciYVqT4b9g3DJ1dqnuAJSy2O/aS', '1111-11-11', 1, 15, 20, 20, '2026-11-23 11:39:49', NULL, NULL, 0, 'default', NULL, NULL),
(21, 'bebek', '12312312@gmail.com', NULL, '$2y$12$fdeJ49uIMMnYpmqPhKk10.UXgMxfOeHELRMoJM.KJ17cohhTRHPKu', '1111-11-11', 2, 180, 20, 20, '2026-11-23 11:41:01', NULL, 'uploads/avatars/avatar_21_1795439569.jpg', 0, 'default', NULL, NULL);

--
-- Indeks untuk tabel yang dibuang
--

--
-- Indeks untuk tabel `articles`
--
ALTER TABLE `articles`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `chat_messages`
--
ALTER TABLE `chat_messages`
  ADD PRIMARY KEY (`id`),
  ADD KEY `session_id` (`session_id`);

--
-- Indeks untuk tabel `chat_sessions`
--
ALTER TABLE `chat_sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indeks untuk tabel `community_posts`
--
ALTER TABLE `community_posts`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indeks untuk tabel `daily_missions`
--
ALTER TABLE `daily_missions`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uniq_user_date_mission` (`user_id`,`mission_date`,`mission_key`);

--
-- Indeks untuk tabel `journals`
--
ALTER TABLE `journals`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indeks untuk tabel `mood_logs`
--
ALTER TABLE `mood_logs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indeks untuk tabel `relaxation_music`
--
ALTER TABLE `relaxation_music`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `screenings`
--
ALTER TABLE `screenings`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indeks untuk tabel `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `articles`
--
ALTER TABLE `articles`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT untuk tabel `chat_messages`
--
ALTER TABLE `chat_messages`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=224;

--
-- AUTO_INCREMENT untuk tabel `chat_sessions`
--
ALTER TABLE `chat_sessions`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=71;

--
-- AUTO_INCREMENT untuk tabel `community_posts`
--
ALTER TABLE `community_posts`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT untuk tabel `daily_missions`
--
ALTER TABLE `daily_missions`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=330;

--
-- AUTO_INCREMENT untuk tabel `journals`
--
ALTER TABLE `journals`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=24;

--
-- AUTO_INCREMENT untuk tabel `mood_logs`
--
ALTER TABLE `mood_logs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=100;

--
-- AUTO_INCREMENT untuk tabel `relaxation_music`
--
ALTER TABLE `relaxation_music`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT untuk tabel `screenings`
--
ALTER TABLE `screenings`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=56;

--
-- AUTO_INCREMENT untuk tabel `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `chat_messages`
--
ALTER TABLE `chat_messages`
  ADD CONSTRAINT `chat_messages_ibfk_1` FOREIGN KEY (`session_id`) REFERENCES `chat_sessions` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `chat_sessions`
--
ALTER TABLE `chat_sessions`
  ADD CONSTRAINT `chat_sessions_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `community_posts`
--
ALTER TABLE `community_posts`
  ADD CONSTRAINT `community_posts_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `journals`
--
ALTER TABLE `journals`
  ADD CONSTRAINT `journals_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `mood_logs`
--
ALTER TABLE `mood_logs`
  ADD CONSTRAINT `mood_logs_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `screenings`
--
ALTER TABLE `screenings`
  ADD CONSTRAINT `screenings_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

-- Tambahan CI4: tabel yang dipakai halaman Check-in Mood & Tidur versi asli.
CREATE TABLE IF NOT EXISTS `sleep_logs` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) NOT NULL,
  `sleep_hours` decimal(4,1) NOT NULL DEFAULT 7.0,
  `energy_level` enum('rendah','sedang','tinggi') NOT NULL DEFAULT 'sedang',
  `logged_date` date NOT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `user_id` (`user_id`),
  CONSTRAINT `sleep_logs_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
