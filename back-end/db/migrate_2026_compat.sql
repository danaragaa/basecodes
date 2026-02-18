USE `basecodes`;

CREATE TABLE IF NOT EXISTS `materi_html` (
  `id` int NOT NULL AUTO_INCREMENT,
  `h2` varchar(100) NOT NULL,
  `descript` varchar(10000) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

CREATE TABLE IF NOT EXISTS `materi_css` (
  `id` int NOT NULL AUTO_INCREMENT,
  `h2` varchar(100) NOT NULL,
  `h3` varchar(100) DEFAULT NULL,
  `descript` varchar(10000) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

CREATE TABLE IF NOT EXISTS `materi_css_tambahan` (
  `id` int NOT NULL AUTO_INCREMENT,
  `list1` varchar(255) DEFAULT NULL,
  `list2` varchar(255) DEFAULT NULL,
  `list3` varchar(255) DEFAULT NULL,
  `list4` varchar(255) DEFAULT NULL,
  `list5` varchar(255) DEFAULT NULL,
  `list6` varchar(255) DEFAULT NULL,
  `code` text,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

CREATE TABLE IF NOT EXISTS `materi_mysql` (
  `id` int NOT NULL AUTO_INCREMENT,
  `h2` varchar(100) NOT NULL,
  `list` varchar(1000) DEFAULT NULL,
  `descript` varchar(1000) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

CREATE TABLE IF NOT EXISTS `materi_php` (
  `id` int NOT NULL AUTO_INCREMENT,
  `h2` varchar(100) NOT NULL,
  `h3` varchar(100) DEFAULT NULL,
  `descript` varchar(1000) DEFAULT NULL,
  `code` text,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

ALTER TABLE `materi_html`
  ADD COLUMN IF NOT EXISTS `h2` varchar(100) NOT NULL,
  ADD COLUMN IF NOT EXISTS `descript` varchar(10000) NOT NULL;

ALTER TABLE `materi_css`
  ADD COLUMN IF NOT EXISTS `h2` varchar(100) NOT NULL,
  ADD COLUMN IF NOT EXISTS `h3` varchar(100) DEFAULT NULL,
  ADD COLUMN IF NOT EXISTS `descript` varchar(10000) NOT NULL;

ALTER TABLE `materi_mysql`
  ADD COLUMN IF NOT EXISTS `h2` varchar(100) NOT NULL,
  ADD COLUMN IF NOT EXISTS `list` varchar(1000) DEFAULT NULL,
  ADD COLUMN IF NOT EXISTS `descript` varchar(1000) DEFAULT NULL;

ALTER TABLE `materi_php`
  ADD COLUMN IF NOT EXISTS `h2` varchar(100) NOT NULL,
  ADD COLUMN IF NOT EXISTS `h3` varchar(100) DEFAULT NULL,
  ADD COLUMN IF NOT EXISTS `descript` varchar(1000) DEFAULT NULL,
  ADD COLUMN IF NOT EXISTS `code` text;
