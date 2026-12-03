-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Hôte : 127.0.0.1:3306
-- Généré le : lun. 30 nov. 2026 à 19:18
-- Version du serveur : 8.4.7
-- Version de PHP : 8.3.28

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de données : `pigo1`
--

-- --------------------------------------------------------

--
-- Structure de la table `activite`
--

DROP TABLE IF EXISTS `activite`;
CREATE TABLE IF NOT EXISTS `activite` (
  `id_activite` int NOT NULL AUTO_INCREMENT,
  `nom_activite` varchar(180) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `date_debut` date DEFAULT NULL,
  `date_fin` date DEFAULT NULL,
  `lieu` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `statut` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'PLANIFIEE',
  `id_projet` int NOT NULL,
  `id_utilisateur_responsable` int DEFAULT NULL,
  PRIMARY KEY (`id_activite`),
  KEY `fk_activite_projet` (`id_projet`),
  KEY `fk_activite_responsable` (`id_utilisateur_responsable`),
  KEY `idx_activite_dates` (`date_debut`,`date_fin`)
) ;

--
-- Déchargement des données de la table `activite`
--

INSERT INTO `activite` (`id_activite`, `nom_activite`, `description`, `date_debut`, `date_fin`, `lieu`, `statut`, `id_projet`, `id_utilisateur_responsable`) VALUES
(1, 'DISTRU BION LARGENT', 'AIDE njkd', '2026-01-02', '2026-02-06', 'gaza', 'EN_COURS', 1, 2),
(2, 'jsdhkw', 'jhqsbdh', '2025-01-01', '2025-02-02', 'snsknkjs', 'EN_COURS', 1, 10),
(3, 'DISTRUbion materielle soins', 'distrub', '2026-02-02', '2026-12-02', 'gaza', 'EN_COURS', 1, 5);

-- --------------------------------------------------------

--
-- Structure de la table `autoriser`
--

DROP TABLE IF EXISTS `autoriser`;
CREATE TABLE IF NOT EXISTS `autoriser` (
  `id_role` int NOT NULL,
  `id_droit` int NOT NULL,
  PRIMARY KEY (`id_role`,`id_droit`),
  KEY `fk_autoriser_droit` (`id_droit`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `autoriser`
--

INSERT INTO `autoriser` (`id_role`, `id_droit`) VALUES
(1, 1),
(2, 1),
(3, 1),
(4, 1),
(1, 2),
(1, 3),
(1, 4),
(1, 5),
(1, 6),
(1, 7),
(1, 8),
(1, 9),
(1, 10),
(1, 11),
(1, 12),
(1, 13),
(1, 14),
(1, 15),
(2, 15),
(3, 15),
(1, 16),
(2, 16),
(3, 16),
(1, 17),
(1, 18),
(3, 18),
(1, 19),
(1, 20),
(2, 20),
(1, 21),
(1, 22),
(2, 22),
(1, 23),
(1, 24),
(1, 25),
(4, 25),
(1, 26),
(4, 26),
(1, 27),
(1, 28),
(4, 28),
(1, 29),
(2, 29),
(3, 29),
(1, 30),
(2, 30),
(1, 31),
(1, 32),
(1, 33),
(1, 34),
(2, 34),
(3, 34),
(4, 34),
(1, 35),
(2, 35),
(3, 35),
(4, 35),
(1, 36),
(4, 36),
(1, 37),
(4, 37),
(1, 38),
(2, 38),
(1, 39),
(2, 39),
(1, 40),
(3, 40),
(1, 41),
(3, 41);

-- --------------------------------------------------------

--
-- Structure de la table `beneficiaire`
--

DROP TABLE IF EXISTS `beneficiaire`;
CREATE TABLE IF NOT EXISTS `beneficiaire` (
  `id_beneficiaire` int NOT NULL AUTO_INCREMENT,
  `id_utilisateur` int NOT NULL,
  `date_naissance` date DEFAULT NULL,
  `sexe` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `adresse` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `situation_sociale` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `date_inscription` date NOT NULL DEFAULT (curdate()),
  `statut` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'ACTIF',
  PRIMARY KEY (`id_beneficiaire`),
  UNIQUE KEY `id_utilisateur` (`id_utilisateur`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `beneficiaire`
--

INSERT INTO `beneficiaire` (`id_beneficiaire`, `id_utilisateur`, `date_naissance`, `sexe`, `adresse`, `situation_sociale`, `date_inscription`, `statut`) VALUES
(1, 7, '2026-03-02', 'Femme', 'Q1', 'DAIDE', '2026-11-22', 'ACTIF'),
(2, 9, '2025-02-03', 'Homme', ';lkjhg', 'sds', '2026-11-22', 'ACTIF'),
(3, 11, '2005-12-02', 'M', 'Non renseignée', 'handicap', '2026-11-22', 'ACTIF');

-- --------------------------------------------------------

--
-- Structure de la table `beneficiaire_distribution`
--

DROP TABLE IF EXISTS `beneficiaire_distribution`;
CREATE TABLE IF NOT EXISTS `beneficiaire_distribution` (
  `id_distribution` int NOT NULL,
  `id_beneficiaire` int NOT NULL,
  `date_reception` datetime DEFAULT NULL,
  `statut_reception` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'PREVU',
  `commentaire` text COLLATE utf8mb4_unicode_ci,
  PRIMARY KEY (`id_distribution`,`id_beneficiaire`),
  KEY `fk_benef_dist_beneficiaire` (`id_beneficiaire`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `beneficiaire_distribution`
--

INSERT INTO `beneficiaire_distribution` (`id_distribution`, `id_beneficiaire`, `date_reception`, `statut_reception`, `commentaire`) VALUES
(1, 1, '2026-11-22 15:04:00', 'RECU', 'recu'),
(2, 3, '2026-11-22 23:28:15', 'RECU', 'recu');

-- --------------------------------------------------------

--
-- Structure de la table `benevole`
--

DROP TABLE IF EXISTS `benevole`;
CREATE TABLE IF NOT EXISTS `benevole` (
  `id_benevole` int NOT NULL AUTO_INCREMENT,
  `id_utilisateur` int NOT NULL,
  `competences` text COLLATE utf8mb4_unicode_ci,
  `disponibilites` text COLLATE utf8mb4_unicode_ci,
  `date_inscription` date NOT NULL DEFAULT (curdate()),
  `statut` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'ACTIF',
  PRIMARY KEY (`id_benevole`),
  UNIQUE KEY `id_utilisateur` (`id_utilisateur`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `benevole`
--

INSERT INTO `benevole` (`id_benevole`, `id_utilisateur`, `competences`, `disponibilites`, `date_inscription`, `statut`) VALUES
(1, 3, 'medecindsas', 'souventsdsa', '2026-11-22', 'ACTIF'),
(2, 4, 'medecin', 'souvent', '2026-11-22', 'ACTIF'),
(3, 5, 'jnk', 'hjbhj', '2026-11-22', 'ACTIF'),
(4, 8, 'ss', 's', '2026-11-22', 'ACTIF'),
(5, 12, NULL, NULL, '2026-11-22', 'ACTIF');

-- --------------------------------------------------------

--
-- Structure de la table `categorie_ressource`
--

DROP TABLE IF EXISTS `categorie_ressource`;
CREATE TABLE IF NOT EXISTS `categorie_ressource` (
  `id_categorie` int NOT NULL AUTO_INCREMENT,
  `nom_categorie` varchar(120) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  PRIMARY KEY (`id_categorie`),
  UNIQUE KEY `nom_categorie` (`nom_categorie`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `categorie_ressource`
--

INSERT INTO `categorie_ressource` (`id_categorie`, `nom_categorie`, `description`) VALUES
(1, 'Matériel informatique', 'Ordinateurs, périphériques et équipements informatiques utilisés pour les activités de l\'ONG.'),
(2, 'Matériel', 'Ordinateurs, périphériques');

-- --------------------------------------------------------

--
-- Structure de la table `demande_aide`
--

DROP TABLE IF EXISTS `demande_aide`;
CREATE TABLE IF NOT EXISTS `demande_aide` (
  `id_demande` int NOT NULL AUTO_INCREMENT,
  `date_demande` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `type_aide` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `statut` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'EN_ATTENTE',
  `date_traitement` datetime DEFAULT NULL,
  `commentaire_traitement` text COLLATE utf8mb4_unicode_ci,
  `id_beneficiaire` int NOT NULL,
  `id_utilisateur_traitement` int DEFAULT NULL,
  PRIMARY KEY (`id_demande`),
  KEY `fk_demande_beneficiaire` (`id_beneficiaire`),
  KEY `fk_demande_traitant` (`id_utilisateur_traitement`),
  KEY `idx_demande_statut` (`statut`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `demande_aide`
--

INSERT INTO `demande_aide` (`id_demande`, `date_demande`, `type_aide`, `description`, `statut`, `date_traitement`, `commentaire_traitement`, `id_beneficiaire`, `id_utilisateur_traitement`) VALUES
(1, '2026-11-22 23:19:06', 'Aide médicale', 'jai besion soins', 'APPROUVEE', '2026-11-22 20:25:11', 'demande approuve', 3, NULL);

-- --------------------------------------------------------

--
-- Structure de la table `detail_distribution`
--

DROP TABLE IF EXISTS `detail_distribution`;
CREATE TABLE IF NOT EXISTS `detail_distribution` (
  `id_distribution` int NOT NULL,
  `id_ressource` int NOT NULL,
  `quantite` decimal(12,3) NOT NULL,
  PRIMARY KEY (`id_distribution`,`id_ressource`),
  KEY `fk_detail_distribution_ressource` (`id_ressource`)
) ;

--
-- Déchargement des données de la table `detail_distribution`
--

INSERT INTO `detail_distribution` (`id_distribution`, `id_ressource`, `quantite`) VALUES
(1, 1, 2.000),
(2, 2, 3.000);

-- --------------------------------------------------------

--
-- Structure de la table `detail_reception`
--

DROP TABLE IF EXISTS `detail_reception`;
CREATE TABLE IF NOT EXISTS `detail_reception` (
  `id_distribution` int NOT NULL,
  `id_beneficiaire` int NOT NULL,
  `id_ressource` int NOT NULL,
  `quantite_recue` decimal(12,3) NOT NULL,
  PRIMARY KEY (`id_distribution`,`id_beneficiaire`,`id_ressource`),
  KEY `fk_detail_reception_ress_dist` (`id_distribution`,`id_ressource`)
) ;

-- --------------------------------------------------------

--
-- Structure de la table `distribution`
--

DROP TABLE IF EXISTS `distribution`;
CREATE TABLE IF NOT EXISTS `distribution` (
  `id_distribution` int NOT NULL AUTO_INCREMENT,
  `date_distribution` datetime NOT NULL,
  `lieu` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `statut` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'PLANIFIEE',
  `id_utilisateur` int NOT NULL,
  PRIMARY KEY (`id_distribution`),
  KEY `fk_distribution_organisateur` (`id_utilisateur`),
  KEY `idx_distribution_date` (`date_distribution`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `distribution`
--

INSERT INTO `distribution` (`id_distribution`, `date_distribution`, `lieu`, `description`, `statut`, `id_utilisateur`) VALUES
(1, '2026-03-03 20:45:00', 'BEYROUTH', 'distrubition colis', 'TERMINEE', 1),
(2, '2026-03-09 08:09:00', 'gaza', 'distrubition', 'TERMINEE', 1);

-- --------------------------------------------------------

--
-- Structure de la table `don`
--

DROP TABLE IF EXISTS `don`;
CREATE TABLE IF NOT EXISTS `don` (
  `id_don` int NOT NULL AUTO_INCREMENT,
  `date_don` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `type_don` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL,
  `montant` decimal(12,2) DEFAULT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `statut` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'ENREGISTRE',
  `id_donateur` int NOT NULL,
  PRIMARY KEY (`id_don`),
  KEY `fk_don_donateur` (`id_donateur`),
  KEY `idx_don_date` (`date_don`)
) ;

--
-- Déchargement des données de la table `don`
--

INSERT INTO `don` (`id_don`, `date_don`, `type_don`, `montant`, `description`, `statut`, `id_donateur`) VALUES
(1, '2026-11-22 10:44:50', 'FINANCIER', 5000.00, 'un don', 'VALIDE', 1);

-- --------------------------------------------------------

--
-- Structure de la table `donateur`
--

DROP TABLE IF EXISTS `donateur`;
CREATE TABLE IF NOT EXISTS `donateur` (
  `id_donateur` int NOT NULL AUTO_INCREMENT,
  `id_utilisateur` int NOT NULL,
  `type_donateur` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `adresse` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `date_inscription` date NOT NULL DEFAULT (curdate()),
  `statut` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'ACTIF',
  PRIMARY KEY (`id_donateur`),
  UNIQUE KEY `id_utilisateur` (`id_utilisateur`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `donateur`
--

INSERT INTO `donateur` (`id_donateur`, `id_utilisateur`, `type_donateur`, `adresse`, `date_inscription`, `statut`) VALUES
(1, 10, 'Organisation', 'ugi', '2026-11-22', 'ACTIF'),
(2, 13, NULL, NULL, '2026-11-23', 'ACTIF');

-- --------------------------------------------------------

--
-- Structure de la table `droit`
--

DROP TABLE IF EXISTS `droit`;
CREATE TABLE IF NOT EXISTS `droit` (
  `id_droit` int NOT NULL AUTO_INCREMENT,
  `nom_droit` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `module` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  PRIMARY KEY (`id_droit`),
  UNIQUE KEY `nom_droit` (`nom_droit`)
) ENGINE=InnoDB AUTO_INCREMENT=42 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `droit`
--

INSERT INTO `droit` (`id_droit`, `nom_droit`, `description`, `module`) VALUES
(1, 'DASHBOARD_LIRE', 'Consulter le tableau de bord', 'Dashboard'),
(2, 'UTILISATEUR_LIRE', 'Consulter les utilisateurs', 'Utilisateurs'),
(3, 'UTILISATEUR_CREER', 'Créer un utilisateur', 'Utilisateurs'),
(4, 'UTILISATEUR_MODIFIER', 'Modifier un utilisateur', 'Utilisateurs'),
(5, 'UTILISATEUR_DESACTIVER', 'Désactiver un utilisateur', 'Utilisateurs'),
(6, 'ROLE_GERER', 'Gérer les rôles et permissions', 'Sécurité'),
(7, 'BENEFICIAIRE_LIRE', 'Consulter les bénéficiaires', 'Bénéficiaires'),
(8, 'BENEFICIAIRE_GERER', 'Créer et modifier les bénéficiaires', 'Bénéficiaires'),
(9, 'BENEVOLE_LIRE', 'Consulter les bénévoles', 'Bénévoles'),
(10, 'BENEVOLE_GERER', 'Gérer les bénévoles', 'Bénévoles'),
(11, 'DONATEUR_LIRE', 'Consulter les donateurs', 'Donateurs'),
(12, 'DONATEUR_GERER', 'Gérer les donateurs', 'Donateurs'),
(13, 'PROJET_LIRE', 'Consulter les projets', 'Projets'),
(14, 'PROJET_GERER', 'Créer, modifier et gérer les projets', 'Projets'),
(15, 'ACTIVITE_LIRE', 'Consulter les activités', 'Activités'),
(16, 'ACTIVITE_GERER', 'Gérer les activités', 'Activités'),
(17, 'DEMANDE_AIDE_LIRE', 'Consulter les demandes d’aide', 'Demandes d’aide'),
(18, 'DEMANDE_AIDE_CREER', 'Créer une demande d’aide personnelle', 'Demandes d’aide'),
(19, 'DEMANDE_AIDE_TRAITER', 'Approuver, refuser et traiter les demandes', 'Demandes d’aide'),
(20, 'FORMATION_LIRE', 'Consulter les formations', 'Formations'),
(21, 'FORMATION_GERER', 'Gérer les formations', 'Formations'),
(22, 'FORMATION_INSCRIRE', 'S’inscrire aux formations', 'Formations'),
(23, 'RESSOURCE_LIRE', 'Consulter le catalogue des ressources', 'Ressources'),
(24, 'RESSOURCE_GERER', 'Gérer les ressources et stocks', 'Ressources'),
(25, 'DON_LIRE', 'Consulter les dons', 'Dons'),
(26, 'DON_GERER', 'Enregistrer et gérer les dons', 'Dons'),
(27, 'PAIEMENT_GERER', 'Gérer les paiements', 'Paiements'),
(28, 'RECU_LIRE', 'Consulter et générer les reçus', 'Reçus'),
(29, 'DISTRIBUTION_LIRE', 'Consulter les distributions', 'Distributions'),
(30, 'DISTRIBUTION_GERER', 'Organiser et gérer les distributions', 'Distributions'),
(31, 'DISTRIBUTION_RECEVOIR', 'Confirmer la réception de ses aides', 'Distributions'),
(32, 'RAPPORT_LIRE', 'Consulter les rapports et statistiques', 'Rapports'),
(33, 'PARAMETRES_GERER', 'Gérer les paramètres globaux', 'Paramètres'),
(34, 'COMPTE_MODIFIER', 'Modifier son compte personnel', 'Compte'),
(35, 'PREFERENCES_GERER', 'Gérer ses préférences personnelles', 'Paramètres personnels'),
(36, 'DON_CREER', 'Effectuer un don', 'Espace donateur'),
(37, 'DON_PERSONNEL_LIRE', 'Consulter ses propres dons', 'Espace donateur'),
(38, 'ACTIVITE_INSCRIRE', 'S’inscrire aux activités', 'Espace bénévole'),
(39, 'ACTIVITE_PERSONNEL_LIRE', 'Consulter ses affectations et participations', 'Espace bénévole'),
(40, 'DEMANDE_AIDE_PERSONNEL_LIRE', 'Consulter ses propres demandes', 'Espace bénéficiaire'),
(41, 'AIDE_RECUE_LIRE', 'Consulter les aides reçues', 'Espace bénéficiaire');

-- --------------------------------------------------------

--
-- Structure de la table `formation`
--

DROP TABLE IF EXISTS `formation`;
CREATE TABLE IF NOT EXISTS `formation` (
  `id_formation` int NOT NULL AUTO_INCREMENT,
  `titre` varchar(180) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `date_debut` date DEFAULT NULL,
  `date_fin` date DEFAULT NULL,
  `lieu` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `capacite` int DEFAULT NULL,
  `statut` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'PLANIFIEE',
  PRIMARY KEY (`id_formation`)
) ;

--
-- Déchargement des données de la table `formation`
--

INSERT INTO `formation` (`id_formation`, `titre`, `description`, `date_debut`, `date_fin`, `lieu`, `capacite`, `statut`) VALUES
(1, 'Formation aux premiers secours', 'Apprentissage des gestes de premiers secours', '2026-01-03', '2026-05-03', 'centre formation', 21, 'PLANIFIEE');

-- --------------------------------------------------------

--
-- Structure de la table `inscription_formation`
--

DROP TABLE IF EXISTS `inscription_formation`;
CREATE TABLE IF NOT EXISTS `inscription_formation` (
  `id_benevole` int NOT NULL,
  `id_formation` int NOT NULL,
  `date_inscription` date NOT NULL DEFAULT (curdate()),
  `statut_inscription` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'INSCRIT',
  `presence` varchar(30) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `commentaire` text COLLATE utf8mb4_unicode_ci,
  PRIMARY KEY (`id_benevole`,`id_formation`),
  KEY `fk_inscription_formation` (`id_formation`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `inscription_formation`
--

INSERT INTO `inscription_formation` (`id_benevole`, `id_formation`, `date_inscription`, `statut_inscription`, `presence`, `commentaire`) VALUES
(2, 1, '2026-11-22', 'INSCRIT', NULL, NULL),
(3, 1, '2026-11-22', 'INSCRIT', NULL, NULL),
(5, 1, '2026-11-23', 'INSCRIT', NULL, NULL);

-- --------------------------------------------------------

--
-- Structure de la table `mouvement_stock`
--

DROP TABLE IF EXISTS `mouvement_stock`;
CREATE TABLE IF NOT EXISTS `mouvement_stock` (
  `id_mouvement` int NOT NULL AUTO_INCREMENT,
  `date_mouvement` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `type_mouvement` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL,
  `quantite` decimal(12,3) NOT NULL,
  `motif` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `commentaire` text COLLATE utf8mb4_unicode_ci,
  `id_ressource` int NOT NULL,
  `id_utilisateur` int NOT NULL,
  `id_don` int DEFAULT NULL,
  `id_distribution` int DEFAULT NULL,
  PRIMARY KEY (`id_mouvement`),
  KEY `fk_mouvement_ressource` (`id_ressource`),
  KEY `fk_mouvement_utilisateur` (`id_utilisateur`),
  KEY `fk_mouvement_don` (`id_don`),
  KEY `fk_mouvement_distribution` (`id_distribution`),
  KEY `idx_mouvement_date` (`date_mouvement`)
) ;

--
-- Déchargement des données de la table `mouvement_stock`
--

INSERT INTO `mouvement_stock` (`id_mouvement`, `date_mouvement`, `type_mouvement`, `quantite`, `motif`, `commentaire`, `id_ressource`, `id_utilisateur`, `id_don`, `id_distribution`) VALUES
(1, '2026-11-22 11:49:21', 'ENTREE', 5.000, 'Stock initial', 'Acquisition initiale de 5 ordinateurs pour les activités de l\'ONG', 1, 1, NULL, NULL),
(2, '2026-11-22 11:55:23', 'ENTREE', 8.000, 'Stock initial', 'fdgf', 3, 1, NULL, NULL),
(3, '2026-11-22 12:00:14', 'ENTREE', 10.000, 'Stock initial', 'dsfd', 2, 1, NULL, NULL),
(4, '2026-11-22 15:04:01', 'SORTIE', 2.000, 'Distribution ONG', 'Sortie lors de la finalisation de la distribution #1', 1, 1, NULL, 1),
(5, '2026-11-22 23:28:15', 'SORTIE', 3.000, 'Distribution ONG', 'Sortie lors de la finalisation de la distribution #2', 2, 1, NULL, 2);

-- --------------------------------------------------------

--
-- Structure de la table `paiement`
--

DROP TABLE IF EXISTS `paiement`;
CREATE TABLE IF NOT EXISTS `paiement` (
  `id_paiement` int NOT NULL AUTO_INCREMENT,
  `date_paiement` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `montant` decimal(12,2) NOT NULL,
  `mode_paiement` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `reference_transaction` varchar(150) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `statut` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'EN_ATTENTE',
  `description` text COLLATE utf8mb4_unicode_ci,
  `id_don` int NOT NULL,
  PRIMARY KEY (`id_paiement`),
  KEY `fk_paiement_don` (`id_don`)
) ;

--
-- Déchargement des données de la table `paiement`
--

INSERT INTO `paiement` (`id_paiement`, `date_paiement`, `montant`, `mode_paiement`, `reference_transaction`, `statut`, `description`, `id_don`) VALUES
(1, '2026-11-22 10:56:06', 5000.00, 'VIREMENT', '023FR', 'EN_ATTENTE', 'dons recu', 1);

-- --------------------------------------------------------

--
-- Structure de la table `participation_beneficiaire`
--

DROP TABLE IF EXISTS `participation_beneficiaire`;
CREATE TABLE IF NOT EXISTS `participation_beneficiaire` (
  `id_beneficiaire` int NOT NULL,
  `id_activite` int NOT NULL,
  `date_participation` date DEFAULT NULL,
  `statut_participation` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'INSCRIT',
  `commentaire` text COLLATE utf8mb4_unicode_ci,
  PRIMARY KEY (`id_beneficiaire`,`id_activite`),
  KEY `fk_part_beneficiaire_activite` (`id_activite`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `participation_beneficiaire`
--

INSERT INTO `participation_beneficiaire` (`id_beneficiaire`, `id_activite`, `date_participation`, `statut_participation`, `commentaire`) VALUES
(1, 2, '2026-11-22', 'INSCRIT', NULL),
(2, 1, '2026-11-22', 'INSCRIT', NULL),
(3, 3, '2026-11-22', 'INSCRIT', NULL);

-- --------------------------------------------------------

--
-- Structure de la table `participation_benevole`
--

DROP TABLE IF EXISTS `participation_benevole`;
CREATE TABLE IF NOT EXISTS `participation_benevole` (
  `id_benevole` int NOT NULL,
  `id_activite` int NOT NULL,
  `date_affectation` date DEFAULT NULL,
  `role_activite` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `statut_participation` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'AFFECTE',
  `presence` varchar(30) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `commentaire` text COLLATE utf8mb4_unicode_ci,
  PRIMARY KEY (`id_benevole`,`id_activite`),
  KEY `fk_part_benevole_activite` (`id_activite`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `participation_benevole`
--

INSERT INTO `participation_benevole` (`id_benevole`, `id_activite`, `date_affectation`, `role_activite`, `statut_participation`, `presence`, `commentaire`) VALUES
(2, 2, '2026-11-22', NULL, 'AFFECTE', NULL, NULL),
(3, 1, '2026-11-22', NULL, 'AFFECTE', NULL, NULL),
(3, 3, '2026-11-22', NULL, 'AFFECTE', NULL, NULL),
(5, 1, '2026-11-23', NULL, 'AFFECTE', NULL, NULL);

-- --------------------------------------------------------

--
-- Structure de la table `participation_formation_beneficiaire`
--

DROP TABLE IF EXISTS `participation_formation_beneficiaire`;
CREATE TABLE IF NOT EXISTS `participation_formation_beneficiaire` (
  `id_beneficiaire` int NOT NULL,
  `id_formation` int NOT NULL,
  `date_inscription` date NOT NULL DEFAULT (curdate()),
  `statut_inscription` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'INSCRIT',
  `presence` varchar(30) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `commentaire` text COLLATE utf8mb4_unicode_ci,
  PRIMARY KEY (`id_beneficiaire`,`id_formation`),
  KEY `fk_pfb_formation` (`id_formation`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `participation_formation_beneficiaire`
--

INSERT INTO `participation_formation_beneficiaire` (`id_beneficiaire`, `id_formation`, `date_inscription`, `statut_inscription`, `presence`, `commentaire`) VALUES
(1, 1, '2026-11-22', 'INSCRIT', NULL, NULL),
(2, 1, '2026-11-22', 'INSCRIT', NULL, NULL);

-- --------------------------------------------------------

--
-- Structure de la table `posseder`
--

DROP TABLE IF EXISTS `posseder`;
CREATE TABLE IF NOT EXISTS `posseder` (
  `id_utilisateur` int NOT NULL,
  `id_role` int NOT NULL,
  PRIMARY KEY (`id_utilisateur`,`id_role`),
  KEY `fk_posseder_role` (`id_role`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `posseder`
--

INSERT INTO `posseder` (`id_utilisateur`, `id_role`) VALUES
(1, 1),
(3, 2),
(4, 2),
(5, 2),
(8, 2),
(12, 2),
(2, 3),
(7, 3),
(9, 3),
(11, 3),
(10, 4),
(13, 4);

-- --------------------------------------------------------

--
-- Structure de la table `projet`
--

DROP TABLE IF EXISTS `projet`;
CREATE TABLE IF NOT EXISTS `projet` (
  `id_projet` int NOT NULL AUTO_INCREMENT,
  `nom_projet` varchar(180) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `objectif` text COLLATE utf8mb4_unicode_ci,
  `date_debut` date DEFAULT NULL,
  `date_fin` date DEFAULT NULL,
  `budget_previsionnel` decimal(14,2) DEFAULT NULL,
  `statut` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'PLANIFIE',
  `taux_avancement` decimal(5,2) NOT NULL DEFAULT '0.00',
  `id_utilisateur_responsable` int DEFAULT NULL,
  PRIMARY KEY (`id_projet`),
  KEY `fk_projet_responsable` (`id_utilisateur_responsable`)
) ;

--
-- Déchargement des données de la table `projet`
--

INSERT INTO `projet` (`id_projet`, `nom_projet`, `description`, `objectif`, `date_debut`, `date_fin`, `budget_previsionnel`, `statut`, `taux_avancement`, `id_utilisateur_responsable`) VALUES
(1, 'AIDE_HUM', 'PERSONNE AIDE', 'AIDE LES PERSON VUL', '2026-01-01', '2026-02-09', 99999.71, 'EN_COURS', 30.00, 5);

-- --------------------------------------------------------

--
-- Structure de la table `recu`
--

DROP TABLE IF EXISTS `recu`;
CREATE TABLE IF NOT EXISTS `recu` (
  `id_recu` int NOT NULL AUTO_INCREMENT,
  `numero_recu` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `date_emission` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `montant` decimal(12,2) NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `id_don` int NOT NULL,
  PRIMARY KEY (`id_recu`),
  UNIQUE KEY `numero_recu` (`numero_recu`),
  UNIQUE KEY `id_don` (`id_don`)
) ;

--
-- Déchargement des données de la table `recu`
--

INSERT INTO `recu` (`id_recu`, `numero_recu`, `date_emission`, `montant`, `description`, `id_don`) VALUES
(1, 'PIGO-20261122-000001', '2026-11-22 10:56:16', 5000.00, 'un don', 1);

-- --------------------------------------------------------

--
-- Structure de la table `ressource`
--

DROP TABLE IF EXISTS `ressource`;
CREATE TABLE IF NOT EXISTS `ressource` (
  `id_ressource` int NOT NULL AUTO_INCREMENT,
  `nom` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `unite` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `quantite_stock` decimal(12,3) NOT NULL DEFAULT '0.000',
  `seuil_alerte` decimal(12,3) NOT NULL DEFAULT '0.000',
  `statut` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'ACTIVE',
  `id_categorie` int NOT NULL,
  `actif` tinyint(1) NOT NULL DEFAULT '1',
  PRIMARY KEY (`id_ressource`),
  KEY `fk_ressource_categorie` (`id_categorie`)
) ;

--
-- Déchargement des données de la table `ressource`
--

INSERT INTO `ressource` (`id_ressource`, `nom`, `description`, `unite`, `quantite_stock`, `seuil_alerte`, `statut`, `id_categorie`, `actif`) VALUES
(1, 'Ordinateur portable HP', 'Ordinateur portable destiné aux activités administratives et à la gestion des projets de l\'ONG.', 'pièce', 3.000, 2.000, 'ACTIVE', 1, 1),
(2, 'Ordinateur portable HP1', 'ordina', 'picece', 7.000, 3.000, 'ACTIVE', 1, 1),
(3, 'citroen4', 'dsfdj', 'unité', 8.000, 6.000, 'ACTIVE', 2, 1);

-- --------------------------------------------------------

--
-- Structure de la table `role`
--

DROP TABLE IF EXISTS `role`;
CREATE TABLE IF NOT EXISTS `role` (
  `id_role` int NOT NULL AUTO_INCREMENT,
  `nom_role` varchar(80) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  PRIMARY KEY (`id_role`),
  UNIQUE KEY `nom_role` (`nom_role`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `role`
--

INSERT INTO `role` (`id_role`, `nom_role`, `description`) VALUES
(1, 'ADMINISTRATEUR', 'Gestion globale de la plateforme'),
(2, 'BENEVOLE', 'Utilisateur bénévole'),
(3, 'BENEFICIAIRE', 'Utilisateur bénéficiaire'),
(4, 'DONATEUR', 'Utilisateur donateur');

-- --------------------------------------------------------

--
-- Structure de la table `utilisateur`
--

DROP TABLE IF EXISTS `utilisateur`;
CREATE TABLE IF NOT EXISTS `utilisateur` (
  `id_utilisateur` int NOT NULL AUTO_INCREMENT,
  `nom` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `prenom` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(180) COLLATE utf8mb4_unicode_ci NOT NULL,
  `mot_de_passe` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `telephone` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `date_creation` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `statut` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'ACTIF',
  PRIMARY KEY (`id_utilisateur`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=14 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `utilisateur`
--

INSERT INTO `utilisateur` (`id_utilisateur`, `nom`, `prenom`, `email`, `mot_de_passe`, `telephone`, `date_creation`, `statut`) VALUES
(1, 'TEST', 'Administrateur', 'admin.test@pigo.local', '$2y$10$wU9YPcQQD0VQVcJR8Imw9e1Ch3MuAvpVBAmrXBgN/hTIIW2iXYZPu', '77576199', '2026-11-21 15:51:55', 'ACTIF'),
(2, 'JOHN', 'BUFFEN', 'JOH@gmail.com', '$2y$10$PGcrqLbxCM2CyJ4lgelnheyH2UX4/ssHBPjLX6hh56HfRNh4Xm7O6', '77816940', '2026-11-22 06:49:38', 'ACTIF'),
(3, 'hhhnkjn', 'ddsmlkd', 'hds@gmail.com', '$2y$10$N2hI7zbveRoK3w.CbBBHBOwqlpZdIKz/IjjK989n9a7N2A6LyakyC', '77000000', '2026-11-22 07:33:11', 'ACTIF'),
(4, 'gou', 'ah', 'ali@gmail.com', '$2y$10$Ijq/wxbjEvdfMbN3bi5Gcuf2LbH30EEAUdjx9P5AIAuRac56AIADy', '77816940', '2026-11-22 07:35:45', 'ACTIF'),
(5, 'abdillahi', 'kadar', 'kadar@gmail.com', '$2y$10$dz9wRGV8vwvSNW9Z1Vnq/uKloQnewpG5kNVdPOmtJKeXMvqzgvAnq', '77000000', '2026-11-22 07:40:42', 'ACTIF'),
(7, 'JOHNdsfs', 'kadar', 'kaddsar1@gmail.com', '$2y$10$7JYWeVWg.oLHsbklMrZMk.96N7ikW8swxJdoKwx1FWdDqPSg.1fu.', '77000000', '2026-11-22 07:50:25', 'ACTIF'),
(8, 'vjdfkgdfsds', 'dscdasas', 'aldscsdi@gmail.com', '$2y$10$Lo2eVjQgRIlFR5B73p2IUOoNWVCYnoDDftFUZh14ZWrgdrJH45twq', '77816940', '2026-11-22 07:58:38', 'ACTIF'),
(9, 'eejekhwj', 'dwe', 'afdli@gmail.com', '$2y$10$n4qYz3kGSR3bZM85HZjovuGAt/Z46pwWYsF7OL/KqCD4MPlcurt0G', '77816940', '2026-11-22 07:59:54', 'ACTIF'),
(10, 'jqwkndqw', 'dwdnqwkw', 'kadwopar@gmail.com', '$2y$10$XGwRII4J5nQmzYF7p8BgZuxqNXYzxGtHDfZIoCSqtBlxdWUod7kP.', '77000000', '2026-11-22 08:00:52', 'ACTIF'),
(11, 'ALI', 'OMAR', 'QLI@GMAIL.COM', '$2y$10$dkRbMpXI9CClO473Qnm5YObJDzI5qmG7qxMd3m0YuCZfMYnK4x6Gu', '77000000', '2026-11-22 23:11:24', 'ACTIF'),
(12, 'gouled', 'ahmed', 'gouled2005@gmail.com', '$2y$10$8wyF8U7PaijyeH7cK7JGyuW1Xk8po1.onS3Hk92MmVfEbAasoLudq', '77816940', '2026-11-22 23:51:34', 'ACTIF'),
(13, 'HAWA', 'MED', 'HAWA@GMAIL.COM', '$2y$10$uz/b1fh/RBNfY/k7SdPj5uKyhaXEz88mgV4LAyhUnnssnQlR2gb1e', '77000000', '2026-11-23 10:21:19', 'ACTIF');

-- --------------------------------------------------------

--
-- Structure de la table `utilisateur_preference`
--

DROP TABLE IF EXISTS `utilisateur_preference`;
CREATE TABLE IF NOT EXISTS `utilisateur_preference` (
  `id_utilisateur` int NOT NULL,
  `langue` varchar(10) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'fr',
  `theme` varchar(10) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'clair',
  `notifications_email` tinyint(1) NOT NULL DEFAULT '1',
  `notifications_systeme` tinyint(1) NOT NULL DEFAULT '1',
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_utilisateur`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `utilisateur_preference`
--

INSERT INTO `utilisateur_preference` (`id_utilisateur`, `langue`, `theme`, `notifications_email`, `notifications_systeme`, `updated_at`) VALUES
(1, 'fr', 'clair', 1, 1, '2026-11-22 19:28:07');

--
-- Contraintes pour les tables déchargées
--

--
-- Contraintes pour la table `activite`
--
ALTER TABLE `activite`
  ADD CONSTRAINT `fk_activite_projet` FOREIGN KEY (`id_projet`) REFERENCES `projet` (`id_projet`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_activite_responsable` FOREIGN KEY (`id_utilisateur_responsable`) REFERENCES `utilisateur` (`id_utilisateur`) ON DELETE SET NULL ON UPDATE CASCADE;

--
-- Contraintes pour la table `autoriser`
--
ALTER TABLE `autoriser`
  ADD CONSTRAINT `fk_autoriser_droit` FOREIGN KEY (`id_droit`) REFERENCES `droit` (`id_droit`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_autoriser_role` FOREIGN KEY (`id_role`) REFERENCES `role` (`id_role`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Contraintes pour la table `beneficiaire`
--
ALTER TABLE `beneficiaire`
  ADD CONSTRAINT `fk_beneficiaire_utilisateur` FOREIGN KEY (`id_utilisateur`) REFERENCES `utilisateur` (`id_utilisateur`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Contraintes pour la table `beneficiaire_distribution`
--
ALTER TABLE `beneficiaire_distribution`
  ADD CONSTRAINT `fk_benef_dist_beneficiaire` FOREIGN KEY (`id_beneficiaire`) REFERENCES `beneficiaire` (`id_beneficiaire`) ON DELETE RESTRICT ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_benef_dist_distribution` FOREIGN KEY (`id_distribution`) REFERENCES `distribution` (`id_distribution`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Contraintes pour la table `benevole`
--
ALTER TABLE `benevole`
  ADD CONSTRAINT `fk_benevole_utilisateur` FOREIGN KEY (`id_utilisateur`) REFERENCES `utilisateur` (`id_utilisateur`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Contraintes pour la table `demande_aide`
--
ALTER TABLE `demande_aide`
  ADD CONSTRAINT `fk_demande_beneficiaire` FOREIGN KEY (`id_beneficiaire`) REFERENCES `beneficiaire` (`id_beneficiaire`) ON DELETE RESTRICT ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_demande_traitant` FOREIGN KEY (`id_utilisateur_traitement`) REFERENCES `utilisateur` (`id_utilisateur`) ON DELETE SET NULL ON UPDATE CASCADE;

--
-- Contraintes pour la table `detail_distribution`
--
ALTER TABLE `detail_distribution`
  ADD CONSTRAINT `fk_detail_distribution_distribution` FOREIGN KEY (`id_distribution`) REFERENCES `distribution` (`id_distribution`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_detail_distribution_ressource` FOREIGN KEY (`id_ressource`) REFERENCES `ressource` (`id_ressource`) ON DELETE RESTRICT ON UPDATE CASCADE;

--
-- Contraintes pour la table `detail_reception`
--
ALTER TABLE `detail_reception`
  ADD CONSTRAINT `fk_detail_reception_benef_dist` FOREIGN KEY (`id_distribution`,`id_beneficiaire`) REFERENCES `beneficiaire_distribution` (`id_distribution`, `id_beneficiaire`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_detail_reception_ress_dist` FOREIGN KEY (`id_distribution`,`id_ressource`) REFERENCES `detail_distribution` (`id_distribution`, `id_ressource`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Contraintes pour la table `distribution`
--
ALTER TABLE `distribution`
  ADD CONSTRAINT `fk_distribution_organisateur` FOREIGN KEY (`id_utilisateur`) REFERENCES `utilisateur` (`id_utilisateur`) ON DELETE RESTRICT ON UPDATE CASCADE;

--
-- Contraintes pour la table `don`
--
ALTER TABLE `don`
  ADD CONSTRAINT `fk_don_donateur` FOREIGN KEY (`id_donateur`) REFERENCES `donateur` (`id_donateur`) ON DELETE RESTRICT ON UPDATE CASCADE;

--
-- Contraintes pour la table `donateur`
--
ALTER TABLE `donateur`
  ADD CONSTRAINT `fk_donateur_utilisateur` FOREIGN KEY (`id_utilisateur`) REFERENCES `utilisateur` (`id_utilisateur`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Contraintes pour la table `inscription_formation`
--
ALTER TABLE `inscription_formation`
  ADD CONSTRAINT `fk_inscription_benevole` FOREIGN KEY (`id_benevole`) REFERENCES `benevole` (`id_benevole`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_inscription_formation` FOREIGN KEY (`id_formation`) REFERENCES `formation` (`id_formation`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Contraintes pour la table `mouvement_stock`
--
ALTER TABLE `mouvement_stock`
  ADD CONSTRAINT `fk_mouvement_distribution` FOREIGN KEY (`id_distribution`) REFERENCES `distribution` (`id_distribution`) ON DELETE SET NULL ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_mouvement_don` FOREIGN KEY (`id_don`) REFERENCES `don` (`id_don`) ON DELETE SET NULL ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_mouvement_ressource` FOREIGN KEY (`id_ressource`) REFERENCES `ressource` (`id_ressource`) ON DELETE RESTRICT ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_mouvement_utilisateur` FOREIGN KEY (`id_utilisateur`) REFERENCES `utilisateur` (`id_utilisateur`) ON DELETE RESTRICT ON UPDATE CASCADE;

--
-- Contraintes pour la table `paiement`
--
ALTER TABLE `paiement`
  ADD CONSTRAINT `fk_paiement_don` FOREIGN KEY (`id_don`) REFERENCES `don` (`id_don`) ON DELETE RESTRICT ON UPDATE CASCADE;

--
-- Contraintes pour la table `participation_beneficiaire`
--
ALTER TABLE `participation_beneficiaire`
  ADD CONSTRAINT `fk_part_beneficiaire_activite` FOREIGN KEY (`id_activite`) REFERENCES `activite` (`id_activite`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_part_beneficiaire_benef` FOREIGN KEY (`id_beneficiaire`) REFERENCES `beneficiaire` (`id_beneficiaire`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Contraintes pour la table `participation_benevole`
--
ALTER TABLE `participation_benevole`
  ADD CONSTRAINT `fk_part_benevole_activite` FOREIGN KEY (`id_activite`) REFERENCES `activite` (`id_activite`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_part_benevole_benevole` FOREIGN KEY (`id_benevole`) REFERENCES `benevole` (`id_benevole`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Contraintes pour la table `participation_formation_beneficiaire`
--
ALTER TABLE `participation_formation_beneficiaire`
  ADD CONSTRAINT `fk_pfb_beneficiaire` FOREIGN KEY (`id_beneficiaire`) REFERENCES `beneficiaire` (`id_beneficiaire`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_pfb_formation` FOREIGN KEY (`id_formation`) REFERENCES `formation` (`id_formation`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Contraintes pour la table `posseder`
--
ALTER TABLE `posseder`
  ADD CONSTRAINT `fk_posseder_role` FOREIGN KEY (`id_role`) REFERENCES `role` (`id_role`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_posseder_utilisateur` FOREIGN KEY (`id_utilisateur`) REFERENCES `utilisateur` (`id_utilisateur`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Contraintes pour la table `projet`
--
ALTER TABLE `projet`
  ADD CONSTRAINT `fk_projet_responsable` FOREIGN KEY (`id_utilisateur_responsable`) REFERENCES `utilisateur` (`id_utilisateur`) ON DELETE SET NULL ON UPDATE CASCADE;

--
-- Contraintes pour la table `recu`
--
ALTER TABLE `recu`
  ADD CONSTRAINT `fk_recu_don` FOREIGN KEY (`id_don`) REFERENCES `don` (`id_don`) ON DELETE RESTRICT ON UPDATE CASCADE;

--
-- Contraintes pour la table `ressource`
--
ALTER TABLE `ressource`
  ADD CONSTRAINT `fk_ressource_categorie` FOREIGN KEY (`id_categorie`) REFERENCES `categorie_ressource` (`id_categorie`) ON DELETE RESTRICT ON UPDATE CASCADE;

--
-- Contraintes pour la table `utilisateur_preference`
--
ALTER TABLE `utilisateur_preference`
  ADD CONSTRAINT `fk_preference_utilisateur` FOREIGN KEY (`id_utilisateur`) REFERENCES `utilisateur` (`id_utilisateur`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
