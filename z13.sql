-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: localhost
-- Generation Time: Dec 17, 2026 at 12:20 PM
-- Server version: 11.8.9-MariaDB-0+deb13u1 from Debian
-- PHP Version: 8.4.28

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `z13`
--

-- --------------------------------------------------------

--
-- Table structure for table `goscieportalu`
--

CREATE TABLE `goscieportalu` (
  `id` int(11) NOT NULL,
  `ipaddress` varchar(45) NOT NULL,
  `browser` varchar(100) DEFAULT '',
  `screen_res` varchar(20) DEFAULT '',
  `window_res` varchar(20) DEFAULT '',
  `screen_colors` varchar(10) DEFAULT '',
  `cookies_enabled` tinyint(1) DEFAULT 0,
  `java_enabled` tinyint(1) DEFAULT 0,
  `language` varchar(30) DEFAULT '',
  `action` varchar(20) DEFAULT 'visit',
  `username_attempt` varchar(50) DEFAULT '',
  `datetime` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

--
-- Dumping data for table `goscieportalu`
--

INSERT INTO `goscieportalu` (`id`, `ipaddress`, `browser`, `screen_res`, `window_res`, `screen_colors`, `cookies_enabled`, `java_enabled`, `language`, `action`, `username_attempt`, `datetime`) VALUES
(1, '79.162.26.41', 'Firefox', '1920x1080', '1462x811', '24', 1, 0, 'pl', 'visit', '', '2026-12-17 12:56:25'),
(2, '79.162.26.41', 'Firefox', '', '', '', 0, 0, '', 'login_ok', 'admin', '2026-12-17 12:56:30'),
(3, '79.162.26.41', 'Firefox', '1920x1080', '1462x811', '24', 1, 0, 'pl', 'visit', '', '2026-12-17 12:56:32'),
(4, '79.162.26.41', 'Firefox', '1920x1080', '1462x811', '24', 1, 0, 'pl', 'visit', '', '2026-12-17 12:56:37'),
(5, '79.162.26.41', 'Firefox', '1920x1080', '1462x811', '24', 1, 0, 'pl', 'visit', '', '2026-12-17 13:00:36'),
(6, '79.162.26.41', 'Firefox', '1920x1080', '1462x811', '24', 1, 0, 'pl', 'visit', '', '2026-12-17 13:00:38'),
(7, '46.239.137.84', 'Chrome', '1707x1067', '1366x745', '24', 1, 0, 'en-US', 'visit', '', '2026-12-17 13:11:14'),
(8, '46.239.137.84', 'Chrome', '1707x1067', '1366x745', '24', 1, 0, 'en-US', 'visit', '', '2026-12-17 13:11:16'),
(9, '46.239.137.84', 'Chrome', '1707x1067', '1366x745', '24', 1, 0, 'en-US', 'visit', '', '2026-12-17 13:11:24'),
(10, '46.239.137.84', 'Chrome', '', '', '', 0, 0, '', 'login_ok', 'grad', '2026-12-17 13:11:27'),
(11, '46.239.137.84', 'Chrome', '1707x1067', '1366x745', '24', 1, 0, 'en-US', 'visit', '', '2026-12-17 13:11:27'),
(12, '46.239.137.84', 'Chrome', '1707x1067', '1366x745', '24', 1, 0, 'en-US', 'visit', '', '2026-12-17 13:11:49'),
(13, '46.239.137.84', 'Firefox', '1707x1067', '805x875', '24', 1, 0, 'en-US', 'visit', '', '2026-12-17 13:12:08'),
(14, '46.239.137.84', 'Firefox', '1707x1067', '805x875', '24', 1, 0, 'en-US', 'visit', '', '2026-12-17 13:12:10'),
(15, '46.239.137.84', 'Firefox', '1707x1067', '805x875', '24', 1, 0, 'en-US', 'visit', '', '2026-12-17 13:12:16'),
(16, '79.162.26.41', 'Firefox', '1920x1080', '1462x811', '24', 1, 0, 'pl', 'visit', '', '2026-12-17 13:12:21'),
(17, '46.239.137.84', 'Firefox', '', '', '', 0, 0, '', 'login_ok', 'grad2', '2026-12-17 13:12:22'),
(18, '46.239.137.84', 'Firefox', '1707x1067', '805x875', '24', 1, 0, 'en-US', 'visit', '', '2026-12-17 13:12:22'),
(19, '46.239.137.84', 'Firefox', '1707x1067', '805x875', '24', 1, 0, 'en-US', 'visit', '', '2026-12-17 13:12:24'),
(20, '46.239.137.84', 'Chrome', '1707x1067', '679x745', '24', 1, 0, 'en-US', 'visit', '', '2026-12-17 13:12:47'),
(21, '79.162.26.41', 'Firefox', '1920x1080', '1462x811', '24', 1, 0, 'pl', 'visit', '', '2026-12-17 13:13:35'),
(22, '79.162.26.41', 'Firefox', '1920x1080', '1462x811', '24', 1, 0, 'pl', 'visit', '', '2026-12-17 13:13:37'),
(23, '79.162.26.41', 'Firefox', '1920x1080', '1462x811', '24', 1, 0, 'pl', 'visit', '', '2026-12-17 13:13:50'),
(24, '46.239.137.84', 'Chrome', '1707x1067', '679x745', '24', 1, 0, 'en-US', 'visit', '', '2026-12-17 13:14:17'),
(25, '46.239.137.84', 'Chrome', '', '', '', 0, 0, '', 'login_ok', 'admin', '2026-12-17 13:14:22'),
(26, '46.239.137.84', 'Chrome', '1707x1067', '679x745', '24', 1, 0, 'en-US', 'visit', '', '2026-12-17 13:14:23'),
(27, '46.239.137.84', 'Chrome', '1707x1067', '679x745', '24', 1, 0, 'en-US', 'visit', '', '2026-12-17 13:14:26'),
(28, '79.162.26.41', 'Firefox', '1920x1080', '1462x811', '24', 1, 0, 'pl', 'visit', '', '2026-12-17 13:17:08'),
(29, '79.162.26.41', 'Firefox', '', '', '', 0, 0, '', 'login_ok', 'grad', '2026-12-17 13:17:11'),
(30, '79.162.26.41', 'Firefox', '1920x1080', '1462x811', '24', 1, 0, 'pl', 'visit', '', '2026-12-17 13:17:12'),
(31, '79.162.26.41', 'Firefox', '1920x1080', '1462x811', '24', 1, 0, 'pl', 'visit', '', '2026-12-17 13:17:14');

-- --------------------------------------------------------

--
-- Table structure for table `logowanie`
--

CREATE TABLE `logowanie` (
  `idl` int(11) NOT NULL,
  `idp` int(11) NOT NULL DEFAULT 0,
  `login_attempt` varchar(50) DEFAULT '',
  `datetime` datetime NOT NULL DEFAULT current_timestamp(),
  `state` int(11) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

--
-- Dumping data for table `logowanie`
--

INSERT INTO `logowanie` (`idl`, `idp`, `login_attempt`, `datetime`, `state`) VALUES
(1, 5, 'admin', '2026-12-17 12:56:30', 0),
(2, 5, 'admin', '2026-12-17 13:08:38', 0),
(3, 5, 'admin', '2026-12-17 13:09:28', 0),
(4, 6, 'grad', '2026-12-17 13:11:27', 0),
(5, 7, 'grad2', '2026-12-17 13:12:22', 0),
(6, 5, 'admin', '2026-12-17 13:14:22', 0),
(7, 6, 'grad', '2026-12-17 13:14:47', 0),
(8, 6, 'grad', '2026-12-17 13:14:51', 0),
(9, 5, 'admin', '2026-12-17 13:14:56', 0),
(10, 6, 'grad', '2026-12-17 13:15:09', 0),
(11, 6, 'grad', '2026-12-17 13:16:53', 0),
(12, 6, 'grad', '2026-12-17 13:16:55', 0),
(13, 6, 'grad', '2026-12-17 13:17:01', 0),
(14, 6, 'grad', '2026-12-17 13:17:11', 0),
(15, 6, 'grad', '2026-12-17 13:18:14', 0),
(16, 6, 'grad', '2026-12-17 13:18:28', 1),
(17, 6, 'grad', '2026-12-17 13:18:31', 0);

-- --------------------------------------------------------

--
-- Table structure for table `monit`
--

CREATE TABLE `monit` (
  `idm` int(11) NOT NULL,
  `idz` int(11) NOT NULL,
  `idpz` int(11) NOT NULL,
  `from_idp` int(11) NOT NULL,
  `to_idp` int(11) NOT NULL,
  `tresc` varchar(255) NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `podzadanie`
--

CREATE TABLE `podzadanie` (
  `idpz` int(11) NOT NULL,
  `idz` int(11) NOT NULL,
  `idp` int(11) NOT NULL,
  `nazwa_podzadania` varchar(150) NOT NULL,
  `stan` int(11) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

--
-- Dumping data for table `podzadanie`
--

INSERT INTO `podzadanie` (`idpz`, `idz`, `idp`, `nazwa_podzadania`, `stan`) VALUES
(1, 1, 2, 'Instalacja MS SQL Server', 0),
(2, 2, 1, 'Backup danych', 100),
(3, 2, 3, 'Testy dysku SSD', 50),
(4, 3, 1, 'Drukarka firmware update', 100),
(5, 3, 2, 'Access Point firmware update', 0),
(6, 3, 4, 'Sprawdzenie zasilaczy UPS', 80),
(7, 5, 1, 'bieganie', 63),
(8, 5, 5, 'skaknie', 90),
(9, 6, 2, 'kupowanie', 0),
(10, 7, 5, 'łowienie', 0),
(11, 8, 7, 'zad1', 92),
(12, 8, 7, 'zad2', 94),
(13, 9, 6, 'zad3', 9),
(14, 9, 7, 'zad4', 15);

-- --------------------------------------------------------

--
-- Table structure for table `pracownik`
--

CREATE TABLE `pracownik` (
  `idp` int(11) NOT NULL,
  `idpod` int(11) NOT NULL DEFAULT 1,
  `nazwisko` varchar(50) NOT NULL,
  `haslo` varchar(255) NOT NULL,
  `stan` int(11) NOT NULL DEFAULT 1,
  `X_pracownika` decimal(10,2) NOT NULL DEFAULT 25.00,
  `Y_pracownika` decimal(10,2) NOT NULL DEFAULT 25.00,
  `nazwa_pliku_fotki_pracownika` varchar(255) DEFAULT 'media/avatars/default.png'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

--
-- Dumping data for table `pracownik`
--

INSERT INTO `pracownik` (`idp`, `idpod`, `nazwisko`, `haslo`, `stan`, `X_pracownika`, `Y_pracownika`, `nazwa_pliku_fotki_pracownika`) VALUES
(1, 1, 'pracownik1', 'pass1', 1, 25.00, 25.00, 'media/avatars/default.png'),
(2, 1, 'pracownik2', 'pass2', 1, 25.00, 25.00, 'media/avatars/default.png'),
(3, 1, 'pracownik3', 'pass3', 1, 25.00, 25.00, 'media/avatars/default.png'),
(4, 1, 'pracownik4', 'pass4', 1, 25.00, 25.00, 'media/avatars/default.png'),
(5, 1, 'admin', 'admin', 1, 25.00, 25.00, 'media/avatars/default.png'),
(6, 1, 'grad', 'grad', 1, 25.00, 25.00, 'media/avatars/default.png'),
(7, 1, 'grad2', 'grad', 1, 25.00, 25.00, 'media/avatars/default.png');

-- --------------------------------------------------------

--
-- Table structure for table `zadanie`
--

CREATE TABLE `zadanie` (
  `idz` int(11) NOT NULL,
  `idp` int(11) NOT NULL,
  `nazwa_zadania` varchar(150) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

--
-- Dumping data for table `zadanie`
--

INSERT INTO `zadanie` (`idz`, `idp`, `nazwa_zadania`) VALUES
(1, 1, 'Serwer_Nr4'),
(2, 2, 'Komputer Jacka'),
(3, 3, 'Aktualizacja sprzętu'),
(5, 5, 'latanie'),
(6, 5, 'lutowanie'),
(7, 5, 'drugie zadanie'),
(8, 6, 'grad to grad2'),
(9, 7, 'grad2 to grad');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `goscieportalu`
--
ALTER TABLE `goscieportalu`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `logowanie`
--
ALTER TABLE `logowanie`
  ADD PRIMARY KEY (`idl`);

--
-- Indexes for table `monit`
--
ALTER TABLE `monit`
  ADD PRIMARY KEY (`idm`),
  ADD KEY `fk_monit_podzadanie` (`idpz`);

--
-- Indexes for table `podzadanie`
--
ALTER TABLE `podzadanie`
  ADD PRIMARY KEY (`idpz`),
  ADD KEY `fk_podzadanie_zadanie` (`idz`);

--
-- Indexes for table `pracownik`
--
ALTER TABLE `pracownik`
  ADD PRIMARY KEY (`idp`),
  ADD UNIQUE KEY `nazwisko` (`nazwisko`);

--
-- Indexes for table `zadanie`
--
ALTER TABLE `zadanie`
  ADD PRIMARY KEY (`idz`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `goscieportalu`
--
ALTER TABLE `goscieportalu`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=32;

--
-- AUTO_INCREMENT for table `logowanie`
--
ALTER TABLE `logowanie`
  MODIFY `idl` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT for table `monit`
--
ALTER TABLE `monit`
  MODIFY `idm` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `podzadanie`
--
ALTER TABLE `podzadanie`
  MODIFY `idpz` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `pracownik`
--
ALTER TABLE `pracownik`
  MODIFY `idp` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `zadanie`
--
ALTER TABLE `zadanie`
  MODIFY `idz` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `monit`
--
ALTER TABLE `monit`
  ADD CONSTRAINT `fk_monit_podzadanie` FOREIGN KEY (`idpz`) REFERENCES `podzadanie` (`idpz`) ON DELETE CASCADE;

--
-- Constraints for table `podzadanie`
--
ALTER TABLE `podzadanie`
  ADD CONSTRAINT `fk_podzadanie_zadanie` FOREIGN KEY (`idz`) REFERENCES `zadanie` (`idz`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
