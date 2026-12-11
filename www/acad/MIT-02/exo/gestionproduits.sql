-- phpMyAdmin SQL Dump
-- version 5.0.1
-- https://www.phpmyadmin.net/
--
-- Hôte : 127.0.0.1
-- Généré le : sam. 26 déc. 2020 à 18:52
-- Version du serveur :  10.4.11-MariaDB
-- Version de PHP : 7.2.28

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET AUTOCOMMIT = 0;
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de données : `dbmit1`
--

-- --------------------------------------------------------

--
-- Structure de la table `gestionproduits`
--

CREATE TABLE `gestionproduits` (
  `idproduit` varchar(14) NOT NULL,
  `designation` varchar(30) NOT NULL,
  `quantite` int(11) NOT NULL,
  `prixunitaire` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Déchargement des données de la table `gestionproduits`
--

INSERT INTO `gestionproduits` (`idproduit`, `designation`, `quantite`, `prixunitaire`) VALUES
('P1', 'Savon', 5, 10),
('P2', 'Désinfectant', 3, 1000),
('P3', 'Bassine', 2, 5000),
('P4', 'Huile', 2, 800);

--
-- Index pour les tables déchargées
--

--
-- Index pour la table `gestionproduits`
--
ALTER TABLE `gestionproduits`
  ADD PRIMARY KEY (`idproduit`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
