-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Hôte : 127.0.0.1
-- Généré le : ven. 13 juin 2025 à 03:38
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
-- Base de données : `gestion_remuneration`
--

-- --------------------------------------------------------

--
-- Structure de la table `affectation`
--

CREATE TABLE `affectation` (
  `id` int(11) NOT NULL,
  `code_etudiant` int(15) NOT NULL,
  `id_salle` int(11) NOT NULL,
  `date_affectation` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `affectation`
--

INSERT INTO `affectation` (`id`, `code_etudiant`, `id_salle`, `date_affectation`) VALUES
(1, 12, 5, '2025-06-09 09:34:51'),
(2, 13, 5, '2025-06-09 09:34:51');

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
-- Structure de la table `grille_primes`
--

CREATE TABLE `grille_primes` (
  `id` int(11) NOT NULL,
  `type_prime` varchar(50) NOT NULL,
  `grade` varchar(50) NOT NULL,
  `anciennete_min` int(11) NOT NULL,
  `anciennete_max` int(11) NOT NULL,
  `montant_base` decimal(10,2) NOT NULL,
  `pourcentage_majoration` decimal(10,2) NOT NULL,
  `montant_total` decimal(10,2) NOT NULL,
  `dates` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `grille_primes`
--

INSERT INTO `grille_primes` (`id`, `type_prime`, `grade`, `anciennete_min`, `anciennete_max`, `montant_base`, `pourcentage_majoration`, `montant_total`, `dates`) VALUES
(1, 'Prime de Fonction', 'Enseignant-Professeur Ordinaire', 0, 5, 50000.00, 2.00, 51000.00, '2025-05-24 12:24:28'),
(3, 'Prime de Fonction', 'Enseignant-Assistant', 0, 5, 300000.00, 5.00, 315000.00, '2025-05-24 14:14:29');

-- --------------------------------------------------------

--
-- Structure de la table `paiements_primes`
--

CREATE TABLE `paiements_primes` (
  `id` int(11) NOT NULL,
  `matricule` varchar(100) NOT NULL,
  `type_prime` varchar(50) NOT NULL,
  `grade` varchar(50) NOT NULL,
  `anciennete` int(11) NOT NULL,
  `montant_verse` decimal(10,2) NOT NULL,
  `statut_paiement` varchar(50) NOT NULL,
  `date_paiement` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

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
  `date` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `personnels`
--

INSERT INTO `personnels` (`id`, `matricule`, `nom`, `postnom`, `prenom`, `sexe`, `tel`, `adresse`, `date_embauche`, `fonction`, `date`) VALUES
(12, '12839', 'BADIDI', 'KAZIMALI ', 'DIVIN', 'M', '0817767357', 'kinshasa', 'LPTA2', 'Informatique de Gestion', '2025-06-05 12:52:19'),
(13, '02929', 'NTUMBA', 'NGOY', 'VANESSA', 'F', '08208208208', 'KISNSHA', 'LPTA3', 'Informatique Industriel', '2025-06-05 13:02:45');

-- --------------------------------------------------------

--
-- Structure de la table `presence`
--

CREATE TABLE `presence` (
  `id` int(11) NOT NULL,
  `matr_enseignant` varchar(50) NOT NULL,
  `nbre_prest` int(11) NOT NULL,
  `mois` varchar(20) NOT NULL,
  `annee` int(11) NOT NULL,
  `obsr` text DEFAULT NULL,
  `date_enreg` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Structure de la table `salaire`
--

CREATE TABLE `salaire` (
  `id` int(11) NOT NULL,
  `matricule` varchar(50) NOT NULL,
  `anciennete` int(11) NOT NULL,
  `absence` decimal(10,2) NOT NULL,
  `salbase` decimal(10,2) NOT NULL,
  `transport` decimal(10,2) NOT NULL,
  `prime` decimal(10,2) DEFAULT NULL,
  `salnet` decimal(10,2) NOT NULL,
  `mois` varchar(20) NOT NULL,
  `annee` int(11) NOT NULL,
  `statut` varchar(15) NOT NULL DEFAULT 'Payé',
  `ipr` decimal(10,2) NOT NULL,
  `dates` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Structure de la table `types_primes`
--

CREATE TABLE `types_primes` (
  `id` int(11) NOT NULL,
  `designation` varchar(50) NOT NULL,
  `description` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `types_primes`
--

INSERT INTO `types_primes` (`id`, `designation`, `description`) VALUES
(1, 'Prime de Fonction', 'RAS');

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
(2, 'benjamine', '827ccb0eea8a706c4c34a16891f84e7b'),
(5, 'sarah', '827ccb0eea8a706c4c34a16891f84e7b'),
(6, 'vanessa', '827ccb0eea8a706c4c34a16891f84e7b'),
(7, 'socrate', '827ccb0eea8a706c4c34a16891f84e7b');

--
-- Index pour les tables déchargées
--

--
-- Index pour la table `affectation`
--
ALTER TABLE `affectation`
  ADD PRIMARY KEY (`id`),
  ADD KEY `code_etudiant` (`code_etudiant`),
  ADD KEY `id_salle` (`id_salle`);

--
-- Index pour la table `categories_agents`
--
ALTER TABLE `categories_agents`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `grille_primes`
--
ALTER TABLE `grille_primes`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `paiements_primes`
--
ALTER TABLE `paiements_primes`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `personnels`
--
ALTER TABLE `personnels`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `matricule` (`matricule`);

--
-- Index pour la table `presence`
--
ALTER TABLE `presence`
  ADD PRIMARY KEY (`id`),
  ADD KEY `matr_enseignant` (`matr_enseignant`);

--
-- Index pour la table `salaire`
--
ALTER TABLE `salaire`
  ADD PRIMARY KEY (`id`),
  ADD KEY `matricule` (`matricule`);

--
-- Index pour la table `types_primes`
--
ALTER TABLE `types_primes`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT pour les tables déchargées
--

--
-- AUTO_INCREMENT pour la table `affectation`
--
ALTER TABLE `affectation`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT pour la table `categories_agents`
--
ALTER TABLE `categories_agents`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT pour la table `grille_primes`
--
ALTER TABLE `grille_primes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT pour la table `paiements_primes`
--
ALTER TABLE `paiements_primes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT pour la table `personnels`
--
ALTER TABLE `personnels`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT pour la table `presence`
--
ALTER TABLE `presence`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT pour la table `salaire`
--
ALTER TABLE `salaire`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT pour la table `types_primes`
--
ALTER TABLE `types_primes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT pour la table `user`
--
ALTER TABLE `user`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- Contraintes pour les tables déchargées
--

--
-- Contraintes pour la table `affectation`
--
ALTER TABLE `affectation`
  ADD CONSTRAINT `affectation_ibfk_1` FOREIGN KEY (`code_etudiant`) REFERENCES `personnels` (`id`),
  ADD CONSTRAINT `affectation_ibfk_2` FOREIGN KEY (`id_salle`) REFERENCES `categories_agents` (`id`);

--
-- Contraintes pour la table `presence`
--
ALTER TABLE `presence`
  ADD CONSTRAINT `presence_ibfk_1` FOREIGN KEY (`matr_enseignant`) REFERENCES `personnels` (`matricule`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Contraintes pour la table `salaire`
--
ALTER TABLE `salaire`
  ADD CONSTRAINT `salaire_ibfk_1` FOREIGN KEY (`matricule`) REFERENCES `personnels` (`matricule`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
