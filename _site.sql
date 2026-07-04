-- phpMyAdmin SQL Dump
-- version 3.3.9
-- http://www.phpmyadmin.net
--
-- Serveur: localhost
-- Généré le : Ven 10 Juillet 2015 à 16:21
-- Version du serveur: 5.5.8
-- Version de PHP: 5.3.5

SET SQL_MODE="NO_AUTO_VALUE_ON_ZERO";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8 */;

--
-- Base de données: `site`
--

-- --------------------------------------------------------

--
-- Structure de la table `membre`
--

CREATE TABLE IF NOT EXISTS `membre` (
  `id_membre` int(3) NOT NULL AUTO_INCREMENT,
  `nom` varchar(20) NOT NULL,
  `prenom` varchar(20) NOT NULL,
  `email` varchar(50) NOT NULL,
  `mdp` varchar(32) NOT NULL,
  `adresse` varchar(50) NOT NULL,
  `statut` int(1) NOT NULL DEFAULT '0',
  PRIMARY KEY (`id_membre`),
  UNIQUE KEY `mdp` (`mdp`)
) ENGINE=InnoDB  DEFAULT CHARSET=latin1 AUTO_INCREMENT=6 ;

--
-- Contenu de la table `membre`
--

INSERT INTO `membre` (`id_membre`, `nom`, `prenom`, `email`, `mdp`, `adresse`, `statut`) VALUES
(1,'Doe', 'John', 'john.doe@example.com', 'motdepasse1', '123 rue des Fleurs', 0),
(2,'Smith', 'Jane', 'jane.smith@example.com', 'motdepasse2', '456 avenue des Arbres', 0),
(3,'Brown', 'Alice', 'alice.brown@example.com', 'motdepasse3', '789 boulevard des Champs', 0);
(4, 'membre', 'membre', 'membre@exemple.com', 'membre', 'adresse0', 0),
(5, 'admin', 'admin', 'admin@exemple.com',  'admin', 'adresse1', 1);

-- --------------------------------------------------------

--
-- Structure de la table `annonce_immobiliere`
--

CREATE TABLE IF NOT EXISTS `annonce_immobiliere` (
  `id_annonce` int(10) NOT NULL AUTO_INCREMENT,
  `reference` varchar(20) NOT NULL,
  `phone` int(10) NOT NULL
  `type` varchar(50) NOT NULL,
  `titre` varchar(100) NOT NULL,
  `description` text NOT NULL,
  `localisation` varchar(100) NOT NULL,
  `surface` decimal(10,2) NOT NULL,
  `nombre_chambres` int(3) NOT NULL,
  `nombre_salles_bain` int(3) NOT NULL,
  `prix_min` decimal(10,2) NOT NULL,
  `prix_max` decimal(10,2) NOT NULL,
  `rooms` int(3) NOT NULL,
  `photo` varchar(250) NOT NULL,
  `date_publication` date NOT NULL,
  PRIMARY KEY (`id_annonce`),
  UNIQUE KEY `reference` (`reference`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 AUTO_INCREMENT=1;

INSERT INTO `annonce_immobiliere` (`id_annonce`, `reference`, `phone`, `type`, `titre`, `description`, `localisation`, `surface`, `nombre_chambres`, `nombre_salles_bain`, `prix_min`, `prix_max`, `photo`, `date_publication`)
VALUES
(1, 'REF001', 123456789, 'maison', 'Belle villa à Tunis', 'Spacieuse villa avec jardin et piscine', '123 Rue des Oliviers, Tunis, Tunisie', 300, 5, 3, 500000, 700000, 'uploads/property-1.jpg', CURDATE()),
(2, 'REF002', 123456789, 'appartement', 'Appartement moderne à Sousse', 'Appartement entièrement rénové près de la plage', '456 Avenue Habib Bourguiba, Sousse, Tunisie', 100, 2, 1, 150000, 200000, 'uploads/property-2.jpg', CURDATE()),
(3, 'REF003', 123456789, 'maison', 'Grande maison à Hammamet', 'Maison traditionnelle avec vue sur la mer', '789 Boulevard des Jasmins, Hammamet, Tunisie', 400, 6, 4, 800000, 1000000, 'uploads/property-3.jpg', CURDATE()),
(4, 'REF004', 123456789, 'appartement', 'Appartement en centre-ville de Tunis', 'Appartement lumineux avec terrasse', '1011 Rue de la Liberté, Tunis, Tunisie', 80, 1, 1, 100000, 120000, 'uploads/property-4.jpg', CURDATE()),
(5, 'REF005', 123456789, 'maison', 'Villa avec vue panoramique à Carthage', 'Magnifique villa avec jardin arboré', '1213 Avenue Hannibal, Carthage, Tunisie', 350, 4, 3, 600000, 800000, 'uploads/property-5.jpg', CURDATE()),
(6, 'REF006', 123456789, 'appartement', 'Appartement près du lac de Tunis', 'Appartement moderne avec accès facile aux commodités', '1415 Avenue du Lac, Tunis, Tunisie', 120, 2, 2, 180000, 220000, 'uploads/property-6.jpg', CURDATE());


CREATE TABLE `tblcontactdata` (
  `id` int(11) NOT NULL,
  `FullName` varchar(200) DEFAULT NULL,
  `PhoneNumber` char(12) DEFAULT NULL,
  `EmailId` varchar(200) DEFAULT NULL,
  `Subject` varchar(255) DEFAULT NULL,
  `Message` mediumtext DEFAULT NULL,
  `UserIp` varbinary(16) DEFAULT NULL,
  `PostingDate` timestamp NOT NULL DEFAULT current_timestamp(),
  `Is_Read` int(1) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;