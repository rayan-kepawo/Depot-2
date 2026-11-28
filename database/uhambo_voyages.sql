-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Hôte : 127.0.0.1:3306
-- Généré le : sam. 28 nov. 2026 à 01:28
-- Version du serveur : 9.1.0
-- Version de PHP : 8.3.14

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de données : `uhambo_voyages`
--

-- --------------------------------------------------------

--
-- Structure de la table `destinations`
--

DROP TABLE IF EXISTS `destinations`;
CREATE TABLE IF NOT EXISTS `destinations` (
  `id` int NOT NULL AUTO_INCREMENT,
  `code` varchar(20) NOT NULL,
  `nom` varchar(100) NOT NULL,
  `description` text,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `code` (`code`)
) ENGINE=MyISAM AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Déchargement des données de la table `destinations`
--

INSERT INTO `destinations` (`id`, `code`, `nom`, `description`, `created_at`) VALUES
(1, 'bangangte', 'Bangangt?', NULL, '2026-03-17 19:15:07'),
(2, 'douala', 'Douala', NULL, '2026-03-17 19:15:07'),
(3, 'bafoussam', 'Bafoussam', NULL, '2026-03-17 19:15:07'),
(4, 'dschang', 'Dschang', NULL, '2026-03-17 19:15:07'),
(5, 'mbouda', 'Mbouda', NULL, '2026-03-17 19:15:07');

-- --------------------------------------------------------

--
-- Structure de la table `offres`
--

DROP TABLE IF EXISTS `offres`;
CREATE TABLE IF NOT EXISTS `offres` (
  `id` int NOT NULL AUTO_INCREMENT,
  `destination_id` int NOT NULL,
  `classe` enum('classique','vip') NOT NULL,
  `nom` varchar(100) NOT NULL,
  `prix_normal` int NOT NULL,
  `prix_offre` int NOT NULL,
  `description` text,
  `date_debut` date DEFAULT NULL,
  `date_fin` date DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `destination_id` (`destination_id`)
) ENGINE=MyISAM AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Déchargement des données de la table `offres`
--

INSERT INTO `offres` (`id`, `destination_id`, `classe`, `nom`, `prix_normal`, `prix_offre`, `description`, `date_debut`, `date_fin`, `created_at`) VALUES
(1, 2, 'vip', 'Yaound? - Douala (VIP)', 10000, 8000, 'Voyagez avec le maximum de confort : wifi ? bord, si?ges inclinables, collations.', NULL, NULL, '2026-03-17 19:16:31'),
(2, 3, 'classique', 'Yaound? - Bafoussam (Aller-Retour)', 12000, 11000, 'R?servez votre aller-retour en classe classique et ?conomisez sur votre trajet.', NULL, NULL, '2026-03-17 19:16:31'),
(3, 4, 'classique', 'Yaound? - Dschang (?tudiant)', 5000, 4500, 'Tarif pr?f?rentiel pour les ?tudiants sur pr?sentation de la carte ?tudiante valide.', NULL, NULL, '2026-03-17 19:16:31');

-- --------------------------------------------------------

--
-- Structure de la table `reservations`
--

DROP TABLE IF EXISTS `reservations`;
CREATE TABLE IF NOT EXISTS `reservations` (
  `id` int NOT NULL AUTO_INCREMENT,
  `user_id` int NOT NULL,
  `destination_id` int NOT NULL,
  `classe` enum('classique','vip') NOT NULL,
  `date_depart` date NOT NULL,
  `passagers` int NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `nom` varchar(100) NOT NULL,
  `prenom` varchar(100) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `user_id` (`user_id`),
  KEY `destination_id` (`destination_id`)
) ENGINE=MyISAM AUTO_INCREMENT=16 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Déchargement des données de la table `reservations`
--

INSERT INTO `reservations` (`id`, `user_id`, `destination_id`, `classe`, `date_depart`, `passagers`, `created_at`, `nom`, `prenom`) VALUES
(1, 4, 2, 'classique', '2026-04-01', 1, '2026-03-31 01:05:45', '', ''),
(2, 4, 2, 'classique', '2026-04-01', 3, '2026-03-31 01:09:50', 'Ali', 'bob'),
(3, 4, 3, 'classique', '2026-04-02', 2, '2026-03-31 01:15:27', 'Ali', 'bob'),
(4, 4, 3, 'classique', '2026-04-02', 3, '2026-03-31 01:15:55', 'Ali', 'bob'),
(5, 4, 2, 'vip', '2026-03-30', 2, '2026-03-31 01:17:01', '', ''),
(6, 4, 2, 'classique', '2026-03-29', 1, '2026-03-31 01:17:51', 'Ali', 'bob'),
(7, 4, 2, 'classique', '2026-03-30', 1, '2026-03-31 01:18:05', 'Ali', 'bob'),
(8, 4, 3, 'vip', '2026-03-31', 3, '2026-03-31 01:21:47', 'Ali', 'bob'),
(9, 4, 2, 'vip', '2026-03-30', 3, '2026-03-31 01:23:55', '', ''),
(10, 4, 2, 'vip', '2026-03-30', 2, '2026-03-31 01:29:39', '', ''),
(11, 4, 5, 'classique', '2026-03-31', 1, '2026-03-31 01:30:24', 'Ali', 'bob'),
(12, 4, 5, 'vip', '2026-03-31', 1, '2026-03-31 01:35:02', 'Ali', 'bob'),
(13, 5, 2, 'classique', '2026-04-18', 1, '2026-04-02 07:58:38', 'KEPAWO', 'RAYAN'),
(14, 5, 2, 'classique', '2026-04-03', 1, '2026-04-02 08:24:36', 'KEPAWO', 'RAYAN'),
(15, 5, 2, 'classique', '2026-04-02', 2, '2026-04-02 08:49:18', 'KEPAWO', 'RAYAN');

-- --------------------------------------------------------

--
-- Structure de la table `users`
--

DROP TABLE IF EXISTS `users`;
CREATE TABLE IF NOT EXISTS `users` (
  `id` int NOT NULL AUTO_INCREMENT,
  `nom` varchar(100) DEFAULT NULL,
  `prenom` varchar(100) DEFAULT NULL,
  `age` int DEFAULT NULL,
  `email` varchar(150) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`)
) ENGINE=MyISAM AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Déchargement des données de la table `users`
--

INSERT INTO `users` (`id`, `nom`, `prenom`, `age`, `email`, `password`, `created_at`) VALUES
(1, 'KEPAWO', 'RAYAN', 25, 'kepaworayan@icloud.com', '$2y$10$qJRghLl.oNQFVMJhdM9BDeq2xNmUHdkYd0VOMMavTrXEBHefLhsCa', '2026-03-17 18:33:15'),
(2, 'abomo', 'fred', 23, 'kepaworayan@gmail.com', '$2y$10$WbFMVlHqq0GR.HAgtIU3Auoou7/5L4eGN4uNUkOcCBnXf9LAFGTgK', '2026-03-17 19:19:54'),
(3, 'tamo', 'gerard', 18, 'tamo@gmail.com', '$2y$10$ArAyzHHUeTWmHZxpP2eRJuFZRU3Nx44xWYmfScH2gi6oY/9UBN71y', '2026-03-17 19:26:36'),
(4, 'Ali', 'bob', 20, 'bobali@gmail.com', '$2y$10$V25mjVSn./Ap5Ofd12OfOOJZ6B3AjR8XO7ZKcB524u2.q2DQLoY4a', '2026-03-31 01:01:02'),
(5, 'KEPAWO', 'RAYAN', 22, 'rayan@gmail.com', '$2y$10$Yl6IRAvmSxeaBYy99fV8pOV.VL7iEOZf02dPtQ/bwwy1pOG4g53Ry', '2026-04-02 07:56:56');
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
