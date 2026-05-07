-- Créer la base de données
CREATE DATABASE IF NOT EXISTS esatic_tp_twin_2;
USE esatic_tp_twin_2;

-- Créer la table filieres
DROP TABLE IF EXISTS `filieres`;
CREATE TABLE IF NOT EXISTS `filieres` (
 `id` int NOT NULL AUTO_INCREMENT,
 `nom_filiere` varchar(100) NOT NULL,
 `description_filiere` varchar(255) DEFAULT NULL,
 `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
 `updated_at` datetime DEFAULT NULL,
 PRIMARY KEY (`id`)
);

-- Créer la table etudiants
DROP TABLE IF EXISTS `etudiants`;
CREATE TABLE IF NOT EXISTS `etudiants` (
 `id` int NOT NULL AUTO_INCREMENT,
 `nom` varchar(45) NOT NULL,
 `prenoms` varchar(45) NOT NULL,
 `sexe` enum('M','F') DEFAULT NULL,
 `email` varchar(45) NOT NULL,
 `contact` varchar(20) DEFAULT NULL,
 `quartier` varchar(45) DEFAULT NULL,
 `presentation` longtext,
 `photo` varchar(100) DEFAULT NULL,
 `id_filiere` int DEFAULT NULL,
 `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
 `updated_at` datetime DEFAULT NULL,
 PRIMARY KEY (`id`),
 UNIQUE KEY `email` (`email`),
 KEY `id_filiere` (`id_filiere`)
);

-- Insérer les données dans filieres
INSERT INTO `filieres` (`id`, `nom_filiere`, `description_filiere`, `created_at`, `updated_at`) VALUES
(1, 'TWIN', 'Technologies du Web et Image Numérique', '2026-04-22 21:52:40', NULL);

-- Insérer les données dans etudiants
INSERT INTO `etudiants` (`id`, `nom`, `prenoms`, `sexe`, `email`, `contact`, `quartier`, `presentation`, `photo`, `id_filiere`, `created_at`, `updated_at`) VALUES
(1, 'BOUA', 'EDWIGE', 'F', 'bouaedwige@gmail.com', '0701010101', 'Bingerville', NULL, NULL, 1, '2026-04-22 21:54:51', NULL);
