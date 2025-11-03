-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Hôte : 127.0.0.1
-- Généré le : lun. 07 juil. 2025 à 21:56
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
-- Base de données : `nsilu`
--

-- --------------------------------------------------------

--
-- Structure de la table `categories_agents`
--

CREATE TABLE `categories_agents` (
  `id` int(11) NOT NULL,
  `categorie_principale` varchar(50) NOT NULL,
  `designation` varchar(50) NOT NULL,
  `code_abrege` varchar(50) NOT NULL,
  `description` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `categories_agents`
--

INSERT INTO `categories_agents` (`id`, `categorie_principale`, `designation`, `code_abrege`, `description`) VALUES
(5, '', 'Bill Gates', 'BG', ''),
(6, '', 'stanley', 'ST', '');

-- --------------------------------------------------------

--
-- Structure de la table `fichiers_documents`
--

CREATE TABLE `fichiers_documents` (
  `id` int(11) NOT NULL,
  `id_personnel` varchar(15) NOT NULL,
  `chemin_fichier` text NOT NULL,
  `dates` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Déchargement des données de la table `fichiers_documents`
--

INSERT INTO `fichiers_documents` (`id`, `id_personnel`, `chemin_fichier`, `dates`) VALUES
(1, '40', '../uploads/documents/doc_6868af2f000aa.pdf', '2025-07-05 04:50:55'),
(2, '41', '../uploads/documents/doc_6868d63985f99.pdf', '2025-07-05 07:37:30'),
(3, '42', '../uploads/documents/doc_6868d6ad0fd9d.pdf', '2025-07-05 07:39:25'),
(4, '43', '../uploads/documents/doc_686a91c8b84ef.pdf', '2025-07-06 15:10:01'),
(5, '44', '../uploads/documents/doc_686ad62d837c1.pdf', '2025-07-06 20:01:49'),
(6, '45', '../uploads/documents/doc_686c1f97885d6.pdf', '2025-07-07 19:27:19'),
(7, '1', '../uploads/documents/doc_686c206f89a93.pdf', '2025-07-07 19:30:55');

-- --------------------------------------------------------

--
-- Structure de la table `personnels`
--

CREATE TABLE `personnels` (
  `id` int(11) NOT NULL,
  `matricule` varchar(50) NOT NULL,
  `nom` varchar(100) NOT NULL,
  `postnom` varchar(100) DEFAULT NULL,
  `prenom` varchar(100) DEFAULT NULL,
  `sexe` enum('M','F') NOT NULL,
  `tel` varchar(20) DEFAULT NULL,
  `adresse` text DEFAULT NULL,
  `date_embauche` varchar(50) NOT NULL,
  `fonction` varchar(50) NOT NULL,
  `photo_passeport` text NOT NULL,
  `document_pdf` text NOT NULL,
  `date` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `personnels`
--

INSERT INTO `personnels` (`id`, `matricule`, `nom`, `postnom`, `prenom`, `sexe`, `tel`, `adresse`, `date_embauche`, `fonction`, `photo_passeport`, `document_pdf`, `date`) VALUES
(1, '7èME-2025-0001', 'BADIDI', 'KAZIMALI', 'DIVIN', 'M', '0817767357', 'kinshasa/Lingwala', '7ème', 'Null', 'photo_686c206f89a70.png', '', '2025-07-07 19:30:55');

-- --------------------------------------------------------

--
-- Structure de la table `user`
--

CREATE TABLE `user` (
  `id` int(11) NOT NULL,
  `nom` varchar(10) NOT NULL,
  `password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `user`
--

INSERT INTO `user` (`id`, `nom`, `password`) VALUES
(7, 'socrate', '827ccb0eea8a706c4c34a16891f84e7b'),
(8, 'Makiso', '6dfc35c47756e962ef055d1049f1f8ec'),
(10, 'Socrate', 'fb7b2a7429c2b38b62cfc4df565e4fc3'),
(11, 'divin', 'ea3dc49e04ffdd8e1b4a1628e16e341e'),
(12, 'MAKISO', '6dfc35c47756e962ef055d1049f1f8ec'),
(13, 'KISIDIKA', '08f90c1a417155361a5c4b8d297e0d78'),
(14, 'la joie', '827ccb0eea8a706c4c34a16891f84e7b');

--
-- Index pour les tables déchargées
--

--
-- Index pour la table `categories_agents`
--
ALTER TABLE `categories_agents`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `fichiers_documents`
--
ALTER TABLE `fichiers_documents`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `personnels`
--
ALTER TABLE `personnels`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `matricule` (`matricule`);

--
-- Index pour la table `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT pour les tables déchargées
--

--
-- AUTO_INCREMENT pour la table `categories_agents`
--
ALTER TABLE `categories_agents`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT pour la table `fichiers_documents`
--
ALTER TABLE `fichiers_documents`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT pour la table `personnels`
--
ALTER TABLE `personnels`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT pour la table `user`
--
ALTER TABLE `user`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
