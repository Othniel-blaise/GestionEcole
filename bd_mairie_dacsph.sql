-- phpMyAdmin SQL Dump
-- version 4.8.0.1
-- https://www.phpmyadmin.net/
--
-- Hôte : 127.0.0.1
-- Généré le :  ven. 04 juin 2021 à 12:17
-- Version du serveur :  10.1.32-MariaDB
-- Version de PHP :  7.2.5

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET AUTOCOMMIT = 0;
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de données :  `bd_mairie_dacsph`
--

-- --------------------------------------------------------

--
-- Structure de la table `direction`
--

CREATE TABLE `direction` (
  `ID_DIRECTION` int(11) NOT NULL,
  `LIBELLE_DIRECTION` varchar(200) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Déchargement des données de la table `direction`
--

INSERT INTO `direction` (`ID_DIRECTION`, `LIBELLE_DIRECTION`) VALUES
(1, 'D1');

-- --------------------------------------------------------

--
-- Structure de la table `fonction`
--

CREATE TABLE `fonction` (
  `ID_FONCTION` int(11) NOT NULL,
  `LIBELLE_FONCTION` char(10) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Déchargement des données de la table `fonction`
--

INSERT INTO `fonction` (`ID_FONCTION`, `LIBELLE_FONCTION`) VALUES
(1, 'f1');

-- --------------------------------------------------------

--
-- Structure de la table `role`
--

CREATE TABLE `role` (
  `ID_ROLE` int(11) NOT NULL,
  `LIBELLE_ROLE` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Déchargement des données de la table `role`
--

INSERT INTO `role` (`ID_ROLE`, `LIBELLE_ROLE`) VALUES
(1, 'Administrateur');

-- --------------------------------------------------------

--
-- Structure de la table `sexe`
--

CREATE TABLE `sexe` (
  `ID_SEXE` int(11) NOT NULL,
  `LIBELLE_SEXE` varchar(10) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Déchargement des données de la table `sexe`
--

INSERT INTO `sexe` (`ID_SEXE`, `LIBELLE_SEXE`) VALUES
(1, 's1');

-- --------------------------------------------------------

--
-- Structure de la table `utilisateur`
--

CREATE TABLE `utilisateur` (
  `ID_USER` int(11) NOT NULL,
  `ID_ROLE` int(11) DEFAULT NULL,
  `ID_SEXE` int(11) DEFAULT NULL,
  `ID_DIRECTION` int(11) DEFAULT NULL,
  `ID_FONCTION` int(11) DEFAULT NULL,
  `NOM_USER` varchar(50) DEFAULT NULL,
  `PRENOM_USER` varchar(100) DEFAULT NULL,
  `MATRICULE_USER` varchar(10) DEFAULT NULL,
  `EMAIL_USER` varchar(100) DEFAULT NULL,
  `NUMERO_USER` varchar(15) DEFAULT NULL,
  `LOGIN_USER` varchar(100) DEFAULT NULL,
  `PHOTO_USER` varchar(200) NOT NULL,
  `MOT_DE_PASSE` varchar(200) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Déchargement des données de la table `utilisateur`
--

INSERT INTO `utilisateur` (`ID_USER`, `ID_ROLE`, `ID_SEXE`, `ID_DIRECTION`, `ID_FONCTION`, `NOM_USER`, `PRENOM_USER`, `MATRICULE_USER`, `EMAIL_USER`, `NUMERO_USER`, `LOGIN_USER`, `PHOTO_USER`, `MOT_DE_PASSE`) VALUES
(4, 1, 1, 1, 1, 'Tassi', 'Ange', 'C01542', 'angendah@gmail.com', '84561320.', 'ertte', '', '$2y$10$DKJBLNLa1a9fa.6VLGcqGu50FySR0HSMC6ObwMfBfyd/CvVzj9WEu'),
(5, 1, 1, 1, 1, 'Tassi', 'Ange', 'HJH', 'angendah@gmail.com', '1224885', 'TASSI', '', '$2y$10$C2cLMu0i3BTU7W6BkoAHDe102kja3dS0NbhNwWjU9fCcQeKMCxbGu'),
(7, 1, 1, 1, 1, 'N\'DAH', 'TASSI', '318954', 'angendah@gmail.com', '0778661504', 'MPB-TASSI', '', '$2y$10$hWMSg2vFyfhM6gLz/gwDD.NODwr28CH0Zw/PlXtqkXICwpor29.fm'),
(9, 1, 1, 1, 1, 'KOUAHO', 'PEIGNI', '123789', 'angendah@gmail.com', '0707856932', 'KOUAHO', 'assets/images/Logo.png', '$2y$10$gapf2YFy/KUtM1lKqvJTMOqdzFxKXEcaPiCUSzYvZOBY3GOTk/Dc.'),
(10, 1, 1, 1, 1, 'TRAORE', 'FATIM', '0125', 'traore@port-bouet.ci', '01587423', 'FATIM', 'assets/images/Logo.png', '$2y$10$yc.yRhOFBqKqzzrsm0xs5eIIl/zagst/1a7SA0Cq0eiNLJlXxWGoS');

--
-- Index pour les tables déchargées
--

--
-- Index pour la table `direction`
--
ALTER TABLE `direction`
  ADD PRIMARY KEY (`ID_DIRECTION`);

--
-- Index pour la table `fonction`
--
ALTER TABLE `fonction`
  ADD PRIMARY KEY (`ID_FONCTION`);

--
-- Index pour la table `role`
--
ALTER TABLE `role`
  ADD PRIMARY KEY (`ID_ROLE`);

--
-- Index pour la table `sexe`
--
ALTER TABLE `sexe`
  ADD PRIMARY KEY (`ID_SEXE`);

--
-- Index pour la table `utilisateur`
--
ALTER TABLE `utilisateur`
  ADD PRIMARY KEY (`ID_USER`),
  ADD KEY `FK_APPARTENIR` (`ID_DIRECTION`),
  ADD KEY `FK_ASSOCIATION_4` (`ID_ROLE`),
  ADD KEY `FK_AVOIR` (`ID_SEXE`),
  ADD KEY `FK_AVOIR1` (`ID_FONCTION`);

--
-- AUTO_INCREMENT pour les tables déchargées
--

--
-- AUTO_INCREMENT pour la table `utilisateur`
--
ALTER TABLE `utilisateur`
  MODIFY `ID_USER` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- Contraintes pour les tables déchargées
--

--
-- Contraintes pour la table `utilisateur`
--
ALTER TABLE `utilisateur`
  ADD CONSTRAINT `FK_APPARTENIR` FOREIGN KEY (`ID_DIRECTION`) REFERENCES `direction` (`ID_DIRECTION`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `FK_ASSOCIATION_4` FOREIGN KEY (`ID_ROLE`) REFERENCES `role` (`ID_ROLE`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `FK_AVOIR` FOREIGN KEY (`ID_SEXE`) REFERENCES `sexe` (`ID_SEXE`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `FK_AVOIR1` FOREIGN KEY (`ID_FONCTION`) REFERENCES `fonction` (`ID_FONCTION`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
