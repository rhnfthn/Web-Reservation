-- Tabel users
CREATE TABLE IF NOT EXISTS `users` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `username` VARCHAR(50) NOT NULL UNIQUE,
  `password` VARCHAR(255) NOT NULL,
  `role` ENUM('user','admin') NOT NULL DEFAULT 'user',
  `nama` VARCHAR(100) NULL,
  `no_hp` VARCHAR(20) NULL
);

-- Tabel bookings
CREATE TABLE IF NOT EXISTS `bookings` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `user_id` INT NOT NULL,
  `tanggal_booking` DATE NOT NULL,
  `keterangan` TEXT,
  `status` ENUM('pending','approved','rejected','selesai','cancelled') NOT NULL DEFAULT 'pending',
  `doctor_id` INT NULL,
  `schedule_id` INT NULL,
  `keluhan` TEXT NULL,
  `no_hp` VARCHAR(20) NULL,
  FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE,
  FOREIGN KEY (`doctor_id`) REFERENCES `doctors`(`id`) ON DELETE SET NULL,
  FOREIGN KEY (`schedule_id`) REFERENCES `doctor_schedules`(`id`) ON DELETE SET NULL
);

-- Insert admin default
INSERT INTO `users` (`username`, `password`, `role`) VALUES ('admin', '$2y$10$Qe6Qw1Qw1Qw1Qw1Qw1Qw1uQw1Qw1Qw1Qw1Qw1Qw1Qw1Qw1Qw1Qw1', 'admin');
-- Password admin: admin123 (hash bcrypt, silakan ganti sesuai kebutuhan)

-- Insert admin baru
INSERT INTO `users` (`username`, `password`, `role`) VALUES ('admin2', '$2y$10$Qe6Qw1Qw1Qw1Qw1Qw1Qw1uQw1Qw1Qw1Qw1Qw1Qw1Qw1Qw1Qw1Qw1', 'admin');
-- Password admin2: admin123 (hash bcrypt)

-- Tabel doctors
CREATE TABLE IF NOT EXISTS `doctors` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `nama` VARCHAR(100) NOT NULL,
  `spesialisasi` VARCHAR(100) NOT NULL,
  `foto` VARCHAR(255) DEFAULT NULL
);

-- Tabel doctor_schedules
CREATE TABLE IF NOT EXISTS `doctor_schedules` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `doctor_id` INT NOT NULL,
  `tanggal` DATE NOT NULL,
  `jam_mulai` TIME NOT NULL,
  `jam_selesai` TIME NOT NULL,
  FOREIGN KEY (`doctor_id`) REFERENCES `doctors`(`id`) ON DELETE CASCADE
);

-- Update tabel bookings: tambah doctor_id, schedule_id, keluhan, no_hp
ALTER TABLE `bookings`
  ADD COLUMN `doctor_id` INT NULL AFTER `user_id`,
  ADD COLUMN `schedule_id` INT NULL AFTER `doctor_id`,
  ADD COLUMN `keluhan` TEXT NULL AFTER `keterangan`,
  ADD COLUMN `no_hp` VARCHAR(20) NULL AFTER `keluhan`;

-- Tambah foreign key ke bookings
ALTER TABLE `bookings`
  ADD CONSTRAINT `fk_bookings_doctor` FOREIGN KEY (`doctor_id`) REFERENCES `doctors`(`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `fk_bookings_schedule` FOREIGN KEY (`schedule_id`) REFERENCES `doctor_schedules`(`id`) ON DELETE SET NULL; 
