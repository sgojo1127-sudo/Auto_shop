-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Hôte : 127.0.0.1
-- Généré le : lun. 15 juin 2026 à 01:35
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
-- Base de données : `auto_shop_db`
--

-- --------------------------------------------------------

--
-- Structure de la table `administrateurs`
--

CREATE TABLE `administrateurs` (
  `id` int(11) NOT NULL,
  `nom` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `mot_de_passe` varchar(255) NOT NULL,
  `role` varchar(20) DEFAULT 'admin',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `administrateurs`
--

INSERT INTO `administrateurs` (`id`, `nom`, `email`, `mot_de_passe`, `role`, `created_at`) VALUES
(1, 'Super Admin', 'admin@autoshop.com', '$2y$10$wE9mH6Q2kKBlfL5jBexVduA1iR7E3H6XyRk88Fme8C.0k92S4yBKG', 'super_admin', '2026-06-14 10:00:04');

-- --------------------------------------------------------

--
-- Structure de la table `categories`
--

CREATE TABLE `categories` (
  `id` int(11) NOT NULL,
  `nom` varchar(50) NOT NULL,
  `description` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `categories`
--

INSERT INTO `categories` (`id`, `nom`, `description`) VALUES
(1, 'Moteur', 'Pièces moteur, courroies, filtres et systèmes d\'échappement'),
(2, 'Freinage', 'Disques de frein, plaquettes, étriers et systèmes ABS'),
(3, 'Suspension', 'Amortisseurs, bras de suspension, ressorts et rotules'),
(4, 'Électricité', 'Batteries, alternateurs, démarreurs et éclairage'),
(5, 'Carrosserie', 'Pare-chocs, rétroviseurs, capots et vitrages');

-- --------------------------------------------------------

--
-- Structure de la table `commandes`
--

CREATE TABLE `commandes` (
  `id` int(11) NOT NULL,
  `utilisateur_id` int(11) NOT NULL,
  `total` decimal(10,2) NOT NULL,
  `statut` enum('En attente','Validée','Expédiée','Livrée','Annulée') DEFAULT 'En attente',
  `methode_paiement` enum('Livraison','Mobile Money','Carte Bancaire') NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `demandes_clients`
--

CREATE TABLE `demandes_clients` (
  `id` int(11) NOT NULL,
  `nom_client` varchar(100) DEFAULT NULL,
  `telephone_client` varchar(20) DEFAULT NULL,
  `description_besoin` text DEFAULT NULL,
  `statut` enum('en_attente','verifie','vendu') DEFAULT 'en_attente',
  `id_technicien` int(11) DEFAULT NULL,
  `date_creation` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `paiements`
--

CREATE TABLE `paiements` (
  `id` int(11) NOT NULL,
  `commande_id` int(11) NOT NULL,
  `transaction_ref` varchar(100) NOT NULL,
  `montant` decimal(10,2) NOT NULL,
  `statut_paiement` enum('Succès','Échoué','En attente') DEFAULT 'En attente',
  `date_paiement` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `pieces`
--

CREATE TABLE `pieces` (
  `id` int(11) NOT NULL,
  `categorie_id` int(11) NOT NULL,
  `nom` varchar(100) NOT NULL,
  `reference` varchar(50) NOT NULL,
  `marque_compatible` varchar(50) NOT NULL,
  `quantite_stock` int(11) NOT NULL DEFAULT 0,
  `prix` decimal(10,2) NOT NULL,
  `description` text DEFAULT NULL,
  `photo` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `pieces`
--

INSERT INTO `pieces` (`id`, `categorie_id`, `nom`, `reference`, `marque_compatible`, `quantite_stock`, `prix`, `description`, `photo`, `created_at`) VALUES
(4, 4, 'Batterie 12V', 'BATT-004', 'Universel', 10, 120.00, 'Batterie sans entretien', 'batterie.jpg', '2026-06-14 10:18:40'),
(9, 1, 'Bougie', 'BG-001', 'All', 100, 12.00, 'Le meilleur pour votre moteur', 'bougie.jpg', '2026-06-14 15:56:45');

-- --------------------------------------------------------

--
-- Structure de la table `utilisateurs`
--

CREATE TABLE `utilisateurs` (
  `id` int(11) NOT NULL,
  `nom` varchar(50) NOT NULL,
  `prenom` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `photo` varchar(255) DEFAULT 'default_avatar.png',
  `mot_de_passe` varchar(255) NOT NULL,
  `statut` enum('actif','bloque') DEFAULT 'actif',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `role` enum('admin','secretaire','technicien') NOT NULL DEFAULT 'technicien'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `utilisateurs`
--

INSERT INTO `utilisateurs` (`id`, `nom`, `prenom`, `email`, `photo`, `mot_de_passe`, `statut`, `created_at`, `role`) VALUES
(8, 'Anath', 'Ngoy', 'admin@autoshop.com', 'default_avatar.png', 'admin', 'actif', '2026-06-14 21:20:31', 'admin');

-- --------------------------------------------------------

--
-- Structure de la table `vehicules`
--

CREATE TABLE `vehicules` (
  `id` int(11) NOT NULL,
  `marque` varchar(50) NOT NULL,
  `modele` varchar(50) NOT NULL,
  `annee` int(11) NOT NULL,
  `kilometrage` int(11) NOT NULL,
  `carburant` enum('Essence','Diesel','Hybride','Électrique') NOT NULL,
  `transmission` enum('Manuelle','Automatique') NOT NULL,
  `couleur` varchar(30) NOT NULL,
  `prix` decimal(10,2) NOT NULL,
  `description` text DEFAULT NULL,
  `photo_principale` varchar(255) NOT NULL,
  `galerie` text DEFAULT NULL,
  `disponibilite` tinyint(1) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `vehicules`
--

INSERT INTO `vehicules` (`id`, `marque`, `modele`, `annee`, `kilometrage`, `carburant`, `transmission`, `couleur`, `prix`, `description`, `photo_principale`, `galerie`, `disponibilite`, `created_at`) VALUES
(2, 'Ford', 'Mustang', 2021, 8000, 'Essence', 'Automatique', 'Rouge', 45000.00, 'Sportive puissante', 'mustang.jpg', NULL, 1, '2026-06-14 10:16:38');

-- --------------------------------------------------------

--
-- Structure de la table `ventes_physiques`
--

CREATE TABLE `ventes_physiques` (
  `id` int(11) NOT NULL,
  `id_secretaire` int(11) DEFAULT NULL,
  `details_vente` text DEFAULT NULL,
  `montant_total` decimal(10,2) DEFAULT NULL,
  `date_vente` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Index pour les tables déchargées
--

--
-- Index pour la table `administrateurs`
--
ALTER TABLE `administrateurs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`),
  ADD KEY `idx_administrateurs_email` (`email`);

--
-- Index pour la table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `nom` (`nom`);

--
-- Index pour la table `commandes`
--
ALTER TABLE `commandes`
  ADD PRIMARY KEY (`id`),
  ADD KEY `utilisateur_id` (`utilisateur_id`),
  ADD KEY `idx_commandes_statut` (`statut`),
  ADD KEY `idx_commandes_date` (`created_at`);

--
-- Index pour la table `demandes_clients`
--
ALTER TABLE `demandes_clients`
  ADD PRIMARY KEY (`id`),
  ADD KEY `id_technicien` (`id_technicien`);

--
-- Index pour la table `paiements`
--
ALTER TABLE `paiements`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `transaction_ref` (`transaction_ref`),
  ADD KEY `commande_id` (`commande_id`),
  ADD KEY `idx_paiements_statut` (`statut_paiement`);

--
-- Index pour la table `pieces`
--
ALTER TABLE `pieces`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `reference` (`reference`),
  ADD KEY `categorie_id` (`categorie_id`),
  ADD KEY `idx_pieces_reference` (`reference`),
  ADD KEY `idx_pieces_nom` (`nom`),
  ADD KEY `idx_pieces_prix` (`prix`);

--
-- Index pour la table `utilisateurs`
--
ALTER TABLE `utilisateurs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`),
  ADD KEY `idx_utilisateurs_email` (`email`);

--
-- Index pour la table `vehicules`
--
ALTER TABLE `vehicules`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_vehicules_recherche` (`marque`,`modele`),
  ADD KEY `idx_vehicules_prix` (`prix`),
  ADD KEY `idx_vehicules_dispo` (`disponibilite`);

--
-- Index pour la table `ventes_physiques`
--
ALTER TABLE `ventes_physiques`
  ADD PRIMARY KEY (`id`),
  ADD KEY `id_secretaire` (`id_secretaire`);

--
-- AUTO_INCREMENT pour les tables déchargées
--

--
-- AUTO_INCREMENT pour la table `administrateurs`
--
ALTER TABLE `administrateurs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT pour la table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT pour la table `commandes`
--
ALTER TABLE `commandes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT pour la table `demandes_clients`
--
ALTER TABLE `demandes_clients`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `paiements`
--
ALTER TABLE `paiements`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT pour la table `pieces`
--
ALTER TABLE `pieces`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT pour la table `utilisateurs`
--
ALTER TABLE `utilisateurs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT pour la table `vehicules`
--
ALTER TABLE `vehicules`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT pour la table `ventes_physiques`
--
ALTER TABLE `ventes_physiques`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- Contraintes pour les tables déchargées
--

--
-- Contraintes pour la table `commandes`
--
ALTER TABLE `commandes`
  ADD CONSTRAINT `commandes_ibfk_1` FOREIGN KEY (`utilisateur_id`) REFERENCES `utilisateurs` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Contraintes pour la table `demandes_clients`
--
ALTER TABLE `demandes_clients`
  ADD CONSTRAINT `demandes_clients_ibfk_1` FOREIGN KEY (`id_technicien`) REFERENCES `utilisateurs` (`id`);

--
-- Contraintes pour la table `paiements`
--
ALTER TABLE `paiements`
  ADD CONSTRAINT `paiements_ibfk_1` FOREIGN KEY (`commande_id`) REFERENCES `commandes` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Contraintes pour la table `pieces`
--
ALTER TABLE `pieces`
  ADD CONSTRAINT `pieces_ibfk_1` FOREIGN KEY (`categorie_id`) REFERENCES `categories` (`id`) ON UPDATE CASCADE;

--
-- Contraintes pour la table `ventes_physiques`
--
ALTER TABLE `ventes_physiques`
  ADD CONSTRAINT `ventes_physiques_ibfk_1` FOREIGN KEY (`id_secretaire`) REFERENCES `utilisateurs` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
