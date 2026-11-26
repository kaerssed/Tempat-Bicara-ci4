-- Jalankan satu kali pada database tempat_bicara jika SQL asli sudah diimpor.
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
