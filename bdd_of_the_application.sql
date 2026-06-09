-- phpMyAdmin SQL Dump
-- version 4.7.0
-- https://www.phpmyadmin.net/
--
-- Hôte : 127.0.0.1
-- Généré le :  mar. 09 juin 2026 à 21:31
-- Version du serveur :  5.7.17
-- Version de PHP :  5.6.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET AUTOCOMMIT = 0;
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de données :  `marketing`
--

-- --------------------------------------------------------

--
-- Structure de la table `client`
--

CREATE TABLE `client` (
  `id_client` int(30) NOT NULL,
  `nom` varchar(30) NOT NULL,
  `prenom` varchar(30) NOT NULL,
  `adress` varchar(30) NOT NULL,
  `tel` varchar(30) NOT NULL,
  `wilaya` varchar(30) NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

--
-- Déchargement des données de la table `client`
--

INSERT INTO `client` (`id_client`, `nom`, `prenom`, `adress`, `tel`, `wilaya`) VALUES
(1, 'alaa', 'ammari', 'skikdaaa', '0781864573', '21'),
(2, 'alaa', 'ammari', 'zramna', '0781864573', '21'),
(3, 'alaa', 'ammari', 'zramna', '0781864573', '21'),
(4, 'alaa', 'ammari', 'new york ', '05151588', '21'),
(5, 'alaa skii', 'boom', 'new york ', '05151588', '21'),
(6, 'alaa', 'amm', 'skik', '0781864577', '07'),
(7, 'fz', 'fz', 'fz', '0781864577', '14'),
(8, 'alaa', 'amm', 'skik', '0781864577', '12'),
(9, 'ski', 'alaa', 'skik', '0784569823', '16');

-- --------------------------------------------------------

--
-- Structure de la table `commande`
--

CREATE TABLE `commande` (
  `id` int(30) NOT NULL,
  `id_client` int(30) NOT NULL,
  `id_produite` int(30) NOT NULL,
  `prixTotale` int(30) NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

--
-- Déchargement des données de la table `commande`
--

INSERT INTO `commande` (`id`, `id_client`, `id_produite`, `prixTotale`) VALUES
(1, 3, 26, 300000),
(2, 4, 22, 15000),
(3, 5, 28, 15900),
(39, 11, 45, 150000),
(38, 11, 39, 42000),
(37, 11, 39, 42000),
(36, 2, 39, 2100),
(35, 9, 39, 700),
(34, 8, 26, 300000),
(33, 2, 20, 32000),
(32, 2, 20, 216000),
(31, 2, 35, 40000),
(30, 2, 29, 35600),
(29, 2, 26, 1800000),
(28, 2, 26, 1500000),
(27, 2, 20, 144000),
(26, 2, 20, 120000),
(25, 2, 35, 112000),
(24, 2, 35, 112000),
(23, 2, 35, 112000),
(22, 2, 35, 108000),
(40, 11, 45, 150000),
(41, 13, 46, 16000);

-- --------------------------------------------------------

--
-- Structure de la table `commenteur`
--

CREATE TABLE `commenteur` (
  `nom` varchar(30) NOT NULL,
  `commenter` varchar(40) NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

--
-- Déchargement des données de la table `commenteur`
--

INSERT INTO `commenteur` (`nom`, `commenter`) VALUES
('alaa ', 'lap,aiknbfuinaafafaf'),
('alaa ', 'bien jouer'),
('alaa ', 'tu est toujopur le meilleru continuer'),
('alaa ', 'crack hhh'),
('alaa_ski', 'gg hh'),
('alaa_ski', 'thank you this good application'),
('alaa_ski', 'bb'),
('alaa_ski', '<script>alert(\"you are hacked\")</script>');

-- --------------------------------------------------------

--
-- Structure de la table `connexion`
--

CREATE TABLE `connexion` (
  `id` int(255) NOT NULL,
  `email` varchar(25) NOT NULL,
  `password` varchar(255) NOT NULL,
  `user` varchar(50) NOT NULL,
  `date` date NOT NULL,
  `num_tel` varchar(10) NOT NULL,
  `role` varchar(6) NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

--
-- Déchargement des données de la table `connexion`
--

INSERT INTO `connexion` (`id`, `email`, `password`, `user`, `date`, `num_tel`, `role`) VALUES
(1, 'alaapoint2@gmail.com', 'alaa21', 'alaa_skiii', '2025-12-04', '0515689756', 'non'),
(14, 'pickman@gmail.com', '$2y$10$.KVecOf.k.gokQp3Vhz0z.l1AX6y08ko7Bd3C8lUDOerGwrACEUcG', 'pickerman', '2026-06-03', '5551515151', 'non'),
(3, 'killerxm611@gmail.com', 'alaa21', 'dadad', '2025-12-27', '0540245698', 'non'),
(4, 'bbbbbb@gmail.com', '1212', 'dadad', '2026-01-28', '0791456321', 'non'),
(5, 'killerxm611@gmail.com', '21', 'mohamed', '2006-01-01', '0540659872', 'non'),
(6, 'killerxm611@gmail.com', '31', 'alaa_ski', '2004-01-21', '0645845364', 'non'),
(7, 'alaazzzdz142@gmail.com', '21', 'ssdsd', '2026-04-10', '0580956358', 'non'),
(9, 'aaaaa@gmail.com', '21', 'erryry', '2026-05-04', '0781864577', 'non'),
(10, 'oooo@gmail.com', '$2y$10$KQXptvok2ve.u6kKNE/TxeQAqFo8M/IUJYS1RKmR5f2CDzh6P2.CG', 'boom', '2026-06-13', '0781864577', 'non'),
(13, 'alaadz142@gmail.com', '$2y$10$Kv909Tb28YlzBZyhdcDq4e3/EljbQm0nW4T2gdVjSEs12AjAINLXO', 'alaa_skii', '2004-06-06', '0781864573', 'admin'),
(12, 'boom21@gmail.com', '$2y$10$7QmW2nUJpq7xc9nezjVyo.psg2YdDig9HNrmWqSdVQUTf1ZGHXQGu', 'boom', '2001-06-06', '0784569821', 'non');

-- --------------------------------------------------------

--
-- Structure de la table `panier`
--

CREATE TABLE `panier` (
  `id_panier` int(255) NOT NULL,
  `id_client` int(255) NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

--
-- Déchargement des données de la table `panier`
--

INSERT INTO `panier` (`id_panier`, `id_client`) VALUES
(1, 2),
(2, 1),
(3, 4),
(4, 10),
(5, 11),
(6, 12),
(7, 13),
(8, 14);

-- --------------------------------------------------------

--
-- Structure de la table `panier_content`
--

CREATE TABLE `panier_content` (
  `id_panier` int(255) NOT NULL,
  `id_produite` int(255) NOT NULL,
  `quantity` int(255) NOT NULL,
  `id_panier_content` int(11) NOT NULL,
  `prix_totale` int(255) NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

--
-- Déchargement des données de la table `panier_content`
--

INSERT INTO `panier_content` (`id_panier`, `id_produite`, `quantity`, `id_panier_content`, `prix_totale`) VALUES
(1, 20, 5, 26, 32000),
(1, 35, 1, 25, 4000),
(1, 29, 2, 24, 8900),
(1, 26, 14, 18, 1950000),
(3, 26, 13, 27, 1950000),
(3, 22, 5, 28, 25000),
(1, 22, 2, 29, 5000),
(2, 26, 1, 30, 150000),
(1, 28, 5, 31, 26500),
(1, 41, 3, 32, 8100),
(1, 43, 1, 33, 900),
(1, 39, 3, 34, 2100),
(1, 47, 2, 35, 1500),
(7, 46, 20, 42, 16000),
(5, 45, 2, 37, 6000),
(5, 37, 1, 38, 2001),
(5, 36, 2, 39, 1500),
(7, 47, 1, 43, 1500),
(7, 39, 1, 44, 700);

-- --------------------------------------------------------

--
-- Structure de la table `produite`
--

CREATE TABLE `produite` (
  `id_produite` int(11) NOT NULL,
  `nom_prod` varchar(255) NOT NULL,
  `prix_prod` int(255) NOT NULL,
  `image` varchar(255) NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

--
-- Déchargement des données de la table `produite`
--

INSERT INTO `produite` (`id_produite`, `nom_prod`, `prix_prod`, `image`) VALUES
(47, 'cocoa ', 1500, 'cocoa.jpg'),
(46, 'chikola dubai', 800, 'photo_2026-05-29_22-52-03.jpg'),
(39, 'maxon', 700, 'maxon.jpg'),
(45, 'morjan', 3000, 'morjan.jpg'),
(36, 'milka', 1500, 'ch.jpg'),
(37, 'dore ', 2001, 'dorer.jpg');

--
-- Index pour les tables déchargées
--

--
-- Index pour la table `client`
--
ALTER TABLE `client`
  ADD PRIMARY KEY (`id_client`);

--
-- Index pour la table `commande`
--
ALTER TABLE `commande`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `connexion`
--
ALTER TABLE `connexion`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `num_tel` (`id`);

--
-- Index pour la table `panier`
--
ALTER TABLE `panier`
  ADD PRIMARY KEY (`id_panier`);

--
-- Index pour la table `panier_content`
--
ALTER TABLE `panier_content`
  ADD PRIMARY KEY (`id_panier_content`);

--
-- Index pour la table `produite`
--
ALTER TABLE `produite`
  ADD PRIMARY KEY (`id_produite`);

--
-- AUTO_INCREMENT pour les tables déchargées
--

--
-- AUTO_INCREMENT pour la table `client`
--
ALTER TABLE `client`
  MODIFY `id_client` int(30) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;
--
-- AUTO_INCREMENT pour la table `commande`
--
ALTER TABLE `commande`
  MODIFY `id` int(30) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=42;
--
-- AUTO_INCREMENT pour la table `connexion`
--
ALTER TABLE `connexion`
  MODIFY `id` int(255) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;
--
-- AUTO_INCREMENT pour la table `panier`
--
ALTER TABLE `panier`
  MODIFY `id_panier` int(255) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;
--
-- AUTO_INCREMENT pour la table `panier_content`
--
ALTER TABLE `panier_content`
  MODIFY `id_panier_content` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=45;
--
-- AUTO_INCREMENT pour la table `produite`
--
ALTER TABLE `produite`
  MODIFY `id_produite` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=48;COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
