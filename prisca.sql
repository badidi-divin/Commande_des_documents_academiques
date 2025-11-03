-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Hôte : 127.0.0.1
-- Généré le : ven. 11 juil. 2025 à 14:51
-- Version du serveur : 10.4.32-MariaDB
-- Version de PHP : 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de données : `prisca`
--

-- --------------------------------------------------------

--
-- Structure de la table `demande_documents`
--

CREATE TABLE `demande_documents` (
  `id` int(11) NOT NULL,
  `numero_demande` varchar(20) NOT NULL,
  `nom` varchar(100) NOT NULL,
  `postnom` varchar(100) NOT NULL,
  `prenom` varchar(100) NOT NULL,
  `sexe` enum('M','F') NOT NULL,
  `matricule` varchar(50) NOT NULL,
  `telephone` varchar(20) NOT NULL,
  `email` varchar(100) NOT NULL,
  `documents_demandes` text NOT NULL,
  `promotions` text NOT NULL,
  `autres_documents` varchar(255) DEFAULT NULL,
  `photo_passeport` varchar(255) NOT NULL,
  `fichiers_justificatifs` text NOT NULL,
  `date_demande` timestamp NOT NULL DEFAULT current_timestamp(),
  `statut` varchar(50) DEFAULT 'En attente'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `demande_documents`
--

INSERT INTO `demande_documents` (`id`, `numero_demande`, `nom`, `postnom`, `prenom`, `sexe`, `matricule`, `telephone`, `email`, `documents_demandes`, `promotions`, `autres_documents`, `photo_passeport`, `fichiers_justificatifs`, `date_demande`, `statut`) VALUES
(5, 'REQ202507110001', 'BADIDI', 'KAZIMALI', 'divin', 'M', '79797', '0817767357', 'divinbadidi081@gmail.com', 'Diplôme de Graduat (Ancien Système), Diplôme de Licence (Ancien + Nouveau Système)', 'G3 Ancien Système, L3 LMD', 'RAS', 'uploads/photos/photo_687100c0d6739.png', '[\"uploads\\/justificatifs\\/doc_687100c0d6d30.pdf\"]', '2025-07-11 12:17:04', 'En attente');

-- --------------------------------------------------------

--
-- Structure de la table `user`
--

CREATE TABLE `user` (
  `id` int(11) NOT NULL,
  `nom` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `user`
--

INSERT INTO `user` (`id`, `nom`, `password`) VALUES
(1, 'prisca', '827ccb0eea8a706c4c34a16891f84e7b');

--
-- Index pour les tables déchargées
--

--
-- Index pour la table `demande_documents`
--
ALTER TABLE `demande_documents`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `numero_demande` (`numero_demande`);

--
-- Index pour la table `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT pour les tables déchargées
--

--
-- AUTO_INCREMENT pour la table `demande_documents`
--
ALTER TABLE `demande_documents`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT pour la table `user`
--
ALTER TABLE `user`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
