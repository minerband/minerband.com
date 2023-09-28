-- phpMyAdmin SQL Dump
-- version 4.9.10
-- https://www.phpmyadmin.net/
--
-- Hôte : db5009249712.hosting-data.io
-- Généré le : mar. 05 juil. 2022 à 10:19
-- Version du serveur : 10.5.15-MariaDB-1:10.5.15+maria~bullseye-log
-- Version de PHP : 7.0.33-0+deb9u12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET AUTOCOMMIT = 0;
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de données : `dbs7835366`
--

-- --------------------------------------------------------

--
-- Structure de la table `algorithm`
--

CREATE TABLE `algorithm` (
  `id` int(11) NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `algorithm`
--

INSERT INTO `algorithm` (`id`, `name`, `slug`) VALUES
(1, 'Etash', 'etash'),
(2, 'Sha-256', 'sha-256');

-- --------------------------------------------------------

--
-- Structure de la table `benchmark`
--

CREATE TABLE `benchmark` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `coin_id` int(11) NOT NULL,
  `pool_id` int(11) NOT NULL,
  `hash` int(11) DEFAULT NULL,
  `created_at` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `benchmark`
--

INSERT INTO `benchmark` (`id`, `user_id`, `coin_id`, `pool_id`, `hash`, `created_at`) VALUES
(1, 5, 2, 3, 235658, '2022-07-04 10:37:47'),
(3, 6, 1, 2, 12000, '2022-07-04 11:12:33'),
(4, 6, 3, 4, 14500, '2022-07-04 11:12:53'),
(6, 5, 1, 2, 10000, '2022-07-04 11:13:23'),
(7, 5, 1, 2, 12500, '2022-07-04 11:13:33');

-- --------------------------------------------------------

--
-- Structure de la table `benchmark_component`
--

CREATE TABLE `benchmark_component` (
  `benchmark_id` int(11) NOT NULL,
  `component_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `benchmark_component`
--

INSERT INTO `benchmark_component` (`benchmark_id`, `component_id`) VALUES
(1, 1),
(3, 2),
(3, 4),
(4, 4),
(6, 3),
(7, 5);

-- --------------------------------------------------------

--
-- Structure de la table `blog_article`
--

CREATE TABLE `blog_article` (
  `id` int(11) NOT NULL,
  `status_id` int(11) NOT NULL,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `content` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` datetime NOT NULL,
  `updated_at` datetime NOT NULL,
  `slug` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `image_name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `blog_article`
--

INSERT INTO `blog_article` (`id`, `status_id`, `title`, `content`, `created_at`, `updated_at`, `slug`, `image_name`) VALUES
(1, 1, 'Débuter dans le mining', 'Le minage de crypto-monnaie est la plus récente tendance en croissance de la génération X. De Bitcoin à Ethereum, tous ceux qui connaissent le concept de minage de crypto-monnaies veulent gagner autant d’argent que possible. Et pour ceux qui ne se sont pa', '2022-07-04 09:25:43', '2022-07-04 09:25:43', 'debuter-dans-le-mining', 'minergate-soft2.png.png'),
(2, 1, 'Débuter dans le trading', 'S’il y a une question qui donne du tournis aux boursicoteurs débutants, c’est bel et bien comment apprendre le trading. L’activité est certes passionnante et accessible à tous, mais il peut être dur de trouver la stratégie gagnante sur les marchés financi', '2022-07-04 09:34:18', '2022-07-04 09:34:18', 'debuter-dans-le-trading', 'forex-broker-300x225.jpg'),
(3, 1, 'Qu’est-ce que les NFT', 'On les appelle NFT, non-fongible tokens ou encore nifties pour les intimes, mais que sont-ils ? Plongée dans un monde où les produits dématérialisés deviennent uniques.', '2022-07-04 09:38:28', '2022-07-04 09:38:28', 'quest-ce-que-les-nft', 'nft-beeple-trump-1200x726.jpg');

-- --------------------------------------------------------

--
-- Structure de la table `blog_article_blog_category`
--

CREATE TABLE `blog_article_blog_category` (
  `blog_article_id` int(11) NOT NULL,
  `blog_category_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `blog_article_blog_category`
--

INSERT INTO `blog_article_blog_category` (`blog_article_id`, `blog_category_id`) VALUES
(1, 1),
(2, 1),
(3, 1);

-- --------------------------------------------------------

--
-- Structure de la table `blog_article_comment`
--

CREATE TABLE `blog_article_comment` (
  `id` int(11) NOT NULL,
  `author_id` int(11) NOT NULL,
  `blog_article_id` int(11) NOT NULL,
  `content` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` datetime NOT NULL,
  `updated_at` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `blog_article_status`
--

CREATE TABLE `blog_article_status` (
  `id` int(11) NOT NULL,
  `label` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `internal_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `blog_article_status`
--

INSERT INTO `blog_article_status` (`id`, `label`, `internal_name`) VALUES
(1, 'Publié', 'published'),
(2, 'En attente', 'pending'),
(3, 'Annulé', 'cancelled');

-- --------------------------------------------------------

--
-- Structure de la table `blog_article_user`
--

CREATE TABLE `blog_article_user` (
  `blog_article_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `blog_article_user`
--

INSERT INTO `blog_article_user` (`blog_article_id`, `user_id`) VALUES
(1, 5),
(2, 7),
(3, 5),
(3, 6);

-- --------------------------------------------------------

--
-- Structure de la table `blog_category`
--

CREATE TABLE `blog_category` (
  `id` int(11) NOT NULL,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` datetime NOT NULL,
  `updated_at` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `blog_category`
--

INSERT INTO `blog_category` (`id`, `title`, `description`, `created_at`, `updated_at`) VALUES
(1, 'Cryptomonnaies', '<div>Cette catégorie rassemble tous les articles liés aux cryptomonnaies</div>', '2022-07-04 09:23:31', '2022-07-04 09:23:31');

-- --------------------------------------------------------

--
-- Structure de la table `brand`
--

CREATE TABLE `brand` (
  `id` int(11) NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `slug` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `image_name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `brand`
--

INSERT INTO `brand` (`id`, `name`, `description`, `slug`, `image_name`) VALUES
(1, 'MSI', '<div>Micro-Star International, Co. Ltd., plus connu sous sa marque MSI, est une société basée à Taïwan fondée en 1986.<br>La société fait partie des trois plus grands constructeurs de matériels informatiques au monde, essentiellement spécialisée dans l\'or', 'msi', 'flat,750x,075,f-pad,750x1000,f8f8f8.jpg'),
(3, 'ASUS', '<div>L\'entreprise a été fondée en 1989 à Taïwan5 par TH Tung, Ted Hsu, Wayne Hsieh et MT Liao, tous les quatre ingénieurs chez Acer. En 1994, Jonney Shih rejoint l\'entreprise. Au cours de l\'année 2004, 4 880 000 PC portables ont été produits par ASUSTeK, ', 'asus', 'portatiles-asus.jpg'),
(4, 'Gigabyte', '<div>Gigabyte Technology (abrégé Gigabyte) est une société de matériel informatique basée à Taïwan, fondée en 19861.<br><br>La société fait partie des plus grands constructeurs de matériel informatique au monde et emploie plus de 7 000 personnes. Elle est', 'gigabyte', 'gigabyte-logo.jpg'),
(5, 'AORUS', '<div>AORUS Technology (abrégé AORUS est une société de matériel informatique basée à Taïwan, fondée en 19861.<br><br>La société fait partie des plus grands constructeurs de matériel informatique au monde et emploie plus de 7 000 personnes. Elle est implan', 'aorus', 'images.png'),
(6, 'sapphire', '<div>Saphire est un des principaux partenaire d\'ATI1. L\'entreprise fabrique de nombreux modèles de cartes graphiques basés sur une puce ATI/AMD, appelés généralement Radeon, Radeon HD ou encore R9.</div>', 'sapphire', 'SAPPHIRE-lanza-su-nueva-serie-de-tarjetas-gráficas-Radeon-R300-NITRO-pronto-en-Latinoamérica.jpg');

-- --------------------------------------------------------

--
-- Structure de la table `chipset`
--

CREATE TABLE `chipset` (
  `id` int(11) NOT NULL,
  `constructor_id` int(11) NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `producted_at` datetime NOT NULL,
  `slug` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `image_name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `chipset`
--

INSERT INTO `chipset` (`id`, `constructor_id`, `name`, `producted_at`, `slug`, `image_name`) VALUES
(1, 1, '3080', '2022-07-04 10:30:00', '3080', NULL),
(2, 1, '2060', '2022-07-04 10:30:00', '2060', NULL),
(3, 1, '3090ti', '2022-07-04 10:31:00', '3090ti', NULL),
(4, 2, 'RX 5700 XT', '2022-07-04 10:31:00', 'rx-5700-xt', NULL),
(5, 2, 'RX 6700 XT', '2022-07-04 10:35:00', 'rx-6700-xt', NULL),
(6, 2, 'RX 5500', '2022-07-04 10:32:00', 'rx-5500', NULL);

-- --------------------------------------------------------

--
-- Structure de la table `coin`
--

CREATE TABLE `coin` (
  `id` int(11) NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `eur_by_hash` double DEFAULT NULL,
  `image_name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `coin`
--

INSERT INTO `coin` (`id`, `name`, `slug`, `eur_by_hash`, `image_name`) VALUES
(1, 'Ethereum', 'ethereum', 0.0000006634102, 'eth_light.png'),
(2, 'Ethereum 2', 'ethereum-2', 0.00000048252911, 'HxhSheVq.png'),
(3, 'Bitcoin', 'bitcoin', 0.00000000000329242506, 'Bitcoin.svg.png'),
(4, 'Neoxa', 'neoxa', 0.00009531637, 'welt.png'),
(5, 'Dogecoin', 'dogecoin', 0.00000009531637, 'dogecoin-light.png');

-- --------------------------------------------------------

--
-- Structure de la table `coin_algorithm`
--

CREATE TABLE `coin_algorithm` (
  `coin_id` int(11) NOT NULL,
  `algorithm_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `coin_algorithm`
--

INSERT INTO `coin_algorithm` (`coin_id`, `algorithm_id`) VALUES
(1, 1),
(2, 1),
(3, 2),
(4, 1),
(5, 1);

-- --------------------------------------------------------

--
-- Structure de la table `component`
--

CREATE TABLE `component` (
  `id` int(11) NOT NULL,
  `brand_id` int(11) NOT NULL,
  `chipset_id` int(11) NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `producted_at` datetime NOT NULL,
  `freq_oc` int(11) DEFAULT NULL,
  `freq_base` int(11) DEFAULT NULL,
  `bandwidth` int(11) DEFAULT NULL,
  `memory_interface` int(11) DEFAULT NULL,
  `power` int(11) DEFAULT NULL,
  `price` int(11) DEFAULT NULL,
  `slug` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `image_name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `component`
--

INSERT INTO `component` (`id`, `brand_id`, `chipset_id`, `name`, `producted_at`, `freq_oc`, `freq_base`, `bandwidth`, `memory_interface`, `power`, `price`, `slug`, `image_name`) VALUES
(1, 4, 3, 'Gigabyte GeForce RTX 3090 Ti GAMING OC', '2022-07-04 10:34:00', 1905, 1560, 21, 384, 850, 2250, 'gigabyte-geforce-rtx-3090-ti-gaming-oc', '03.jpg'),
(2, 1, 1, 'RTX 3080 GAMING X TRIO', '2022-07-04 10:40:00', 1770, 1365, 19, 384, 350, 1599, 'rtx-3080-gaming-x-trio', '03 (1).jpg'),
(3, 3, 2, 'RTX 2060 DUAL', '2022-07-04 10:59:00', 1755, 1365, 14000, 192, 500, 299, 'rtx-2060-dual', '04b.jpg'),
(4, 6, 4, 'Sapphire NITRO+ Radeon RX 5700 XT 8G', '2022-07-04 11:04:00', 2010, 1770, 14000, 256, 600, 550, 'sapphire-nitro-radeon-rx-5700-xt-8g', 'LD0005448153_2.jpg'),
(5, 6, 5, 'Sapphire Pulse RX 6700 XT', '2022-07-04 11:08:00', 1500, 1335, 14000, 256, 550, 600, 'sapphire-pulse-rx-6700-xt', 'LD0005802096_1.jpg'),
(6, 5, 6, 'AORUS RX 5500', '2022-07-04 11:10:00', 1450, 1300, 14000, 256, 300, 350, 'aorus-rx-5500', 'Gigabyte-RX-5500-XT-GTX-1650-Super-y-GTX-1660-Super-listadas-ante-la-ECC.jpg');

-- --------------------------------------------------------

--
-- Structure de la table `constructor`
--

CREATE TABLE `constructor` (
  `id` int(11) NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `slug` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `image_name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `constructor`
--

INSERT INTO `constructor` (`id`, `name`, `description`, `slug`, `image_name`) VALUES
(1, 'NVIDIA', '<div>Nvidia Corporation est une entreprise américaine spécialisée dans la conception de processeurs graphiques</div>', 'nvidia', 'pilotes-geforce-nvidia-game-ready-471-96.jpg'),
(2, 'AMD RADEON', '<div>RADEON est une marque du groupe AMD depuis 2000, avec la sortie des Radeon 68x0. Ces cartes graphiques succèdent à la gamme des ATI Rage, gestion Radeon FreeSync™.<br><br></div><div><br>Les concurrents directs des Radeon sont les GeForce du fabricant', 'amd-radeon', '1200px-AMD_Radeon_graphics_logo_2016.svg.png'),
(3, 'INTEL ARC', '<div>Intel Arc est une série de&nbsp;cartes graphiques conçue par Intel commercialisée le 30 mars 2022. Il s\'agit de GPU pour le marché des&nbsp;jeux vidéo.</div>', 'intel-arc', 'fJAojjDGDH3FvHLwTcVrAg.jpg');

-- --------------------------------------------------------

--
-- Structure de la table `doctrine_migration_versions`
--

CREATE TABLE `doctrine_migration_versions` (
  `version` varchar(191) COLLATE utf8_unicode_ci NOT NULL,
  `executed_at` datetime DEFAULT NULL,
  `execution_time` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `pool`
--

CREATE TABLE `pool` (
  `id` int(11) NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `founded_at` datetime NOT NULL,
  `slug` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `image_name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `pool`
--

INSERT INTO `pool` (`id`, `name`, `founded_at`, `slug`, `image_name`) VALUES
(2, 'Nanopool', '2020-01-01 00:00:00', 'nanopool', 'W6C_nE59_400x400.jpg'),
(3, 'Minergate', '2016-01-01 00:00:00', 'minergate', 'MinerGate-referral-logo.jpg'),
(4, 'Blake', '2022-01-01 00:00:00', 'blake', 'blake-logo-t-shirt-chemistry-name-700-203366791.jpg');

-- --------------------------------------------------------

--
-- Structure de la table `pool_coin`
--

CREATE TABLE `pool_coin` (
  `pool_id` int(11) NOT NULL,
  `coin_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `pool_coin`
--

INSERT INTO `pool_coin` (`pool_id`, `coin_id`) VALUES
(2, 1),
(2, 2),
(2, 3),
(3, 1),
(3, 2),
(4, 3),
(4, 4),
(4, 5);

-- --------------------------------------------------------

--
-- Structure de la table `posts`
--

CREATE TABLE `posts` (
  `id` int(11) NOT NULL,
  `author_id` int(11) NOT NULL,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `content` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` datetime NOT NULL,
  `updated_at` datetime NOT NULL,
  `is_published` tinyint(1) NOT NULL,
  `slug` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `posts`
--

INSERT INTO `posts` (`id`, `author_id`, `title`, `content`, `created_at`, `updated_at`, `is_published`, `slug`) VALUES
(1, 5, 'Terms and conditions of use', '<div><strong><br>1. Terms<br></strong><br></div><div>By accessing this website, you are agreeing to be bound by these website Terms and Conditions of Use, all applicable laws, and regulations, and agree that you are responsible for compliance with any applicable local laws. If you do not agree with any of these terms, you are prohibited from using or accessing this site. The materials contained in this website are protected by applicable copyright and trademark law.<br><br></div><div><strong><br>2. Use License<br></strong><br></div><div>Permission is granted to download the materials (information or software) on minerstat\'s website for personal and non-commercial use if not stated otherwise. This is the grant of a license, not a transfer of title, and under this license, you may not:<br><br></div><ul><li>modify or copy the materials;</li><li>attempt to decompile or reverse engineer any software contained on minerstat\'s website;</li><li>remove any copyright or other proprietary notations from the materials; or</li><li>transfer the materials to another person or \"mirror\" the materials on any other server.</li></ul><div>This license shall automatically terminate if you violate any of these restrictions and may be terminated by minerstat at any time. Upon terminating your viewing of these materials or upon the termination of this license, you must destroy any downloaded materials in your possession whether in electronic or printed format.<br><br></div><div>White label licencing is explained in <a href=\"https://minerstat.com/terms#white_label\">a separate section</a> of this page.<br><br></div><div><strong><br>3. Disclaimer<br></strong><br></div><div>The materials on minerstat\'s website are provided \"as is\". Minerstat makes no warranties, expressed or implied, and hereby disclaims and negates all other warranties, including without limitation, implied warranties or conditions of merchantability, fitness for a particular purpose, or non-infringement of intellectual property or other violation of rights. Further, minerstat does not warrant or make any representations concerning the accuracy, likely results, or reliability of the use of the materials on its website or otherwise relating to such materials or on any sites linked to this site.<br><br></div><div>Results from mining calculator, algorithms\' pages, coins\' pages, hardware pages, and miners\' pages are estimations based on the current difficulty, block reward, and exchange rate of that particular coin. For the reward calculations we use official coin sources. For the coin prices, we use the API provided by <a href=\"https://coinpaprika.com/api/\">Coinpaprika</a> and <a href=\"https://www.coingecko.com/en/api\">CoinGecko</a>. For pool\'s rewards estimations, we use the API provided by these pools. Errors can occur, so your investment decision shouldn\'t be based on the results of these pages.<br><br></div><div><strong><br>4. Limitations<br></strong><br></div><div>In no event shall minerstat or its suppliers be liable for any damages (including, without limitation, damages for loss of data or profit, or due to business interruption) arising out of the use or inability to use the materials on minerstat\'s website, even if minerstat or a minerstat authorized representative has been notified orally or in writing of the possibility of such damage. Because some jurisdictions do not allow limitations on implied warranties, or limitations of liability for consequential or incidental damages, these limitations may not apply to you.<br><br></div><div>In some parts, minerstat service depends on 3rd-party API data (such as but not limited to coin exchange rate, mining profitability, or balance on wallets and pools). In no event shall minerstat or its suppliers be liable for any disrupted, incorrect, or unavailable data or negative effect, damage, or results this may cause.<br><br></div><div>In some cases, when it is absolutely necessary for debugging and troubleshooting purposes and only per customer\'s help request, minerstat technical support can use remote console to connect to the customer\'s system. Minerstat employees will never access the system without customer\'s prior knowledge or outside the live communication with the customer. Remote console can be disabled by the customer or by technical support per customer\'s request or by firewall/router settings.<br><br></div><div><strong><br>5. Revisions and Errata<br></strong><br></div><div>The materials appearing on minerstat\'s website could include technical, typographical, or photographic errors. Minerstat does not warrant that any of the materials on its website are accurate, complete, or current. Minerstat may make changes to the materials contained on its website at any time without notice. Minerstat does not, however, make any commitment to update the materials.<br><br></div><div><strong><br>6. Links<br></strong><br></div><div>Minerstat has not reviewed all of the sites linked to its website and is not responsible for the contents of any such linked site. The inclusion of any link does not imply endorsement by minerstat of the site. Use of any such linked website is at the user\'s own risk.<br><br></div><div><strong><br>7. Site Terms of Use Modifications<br></strong><br></div><div>Minerstat may revise these terms of use for its website at any time without notice. By using this website you are agreeing to be bound by the then current version of these Terms and Conditions of Use.<br><br></div><div><strong><br>8. Governing Law<br></strong><br></div><div>Any claim relating to minerstat\'s website shall be governed by the laws without regard to its conflict of law provisions.<br><br></div><div><strong><br>9. Payments &amp; Taxes<br></strong><br></div><div>All payments will proceed through a third party payment processor (such as PayPal or CoinGate). Payments are not reversible. You are responsible for keeping the track of your plans\' expiration dates. We will, however, notify you before and after your plan expires through e-mail notifications. We are using Quaderno invoicing services, which means that the personal and company data that you provide at the checkout will be forwarded to them. You can read more about data in our <a href=\"https://minerstat.com/privacy\">Privacy Policy</a>.<br><br></div><div>Taxes are automatically calculated through Quaderno API based on the country of your residence or business and added to the final price. Minerstat is a company registered in Estonia, Europe with a valid VAT number.<br><br></div><div>To prevent any illegal activity (money laundering, tax evasion, etc.) we strictly discourage you from providing spoofed or illegally obtained personal data on our billing page or anywhere else related. We will consider such action as an abuse and an attack on our system and therefore all actors will be sanctioned with the cancellation of the account and the access to minerstat services or software will be prevented for them.<br><br></div><div><strong><br>10. Coupons &amp; Discounts<br></strong><br></div><div>Coupons and discounts have no cash or residual value. You can only use it for discount purposes and if the value of the coupon exceeds the total order price, you won\'t be paid the difference. Some of the coupons are account locked and/or are not transferable and/or reusable.<br><br></div><div>Duration discounts and upgrade discounts are automatic and based on your purchase history. Discounts are not guaranteed and should not be expected.<br><br></div><div><strong><br>11. Credits<br></strong><br></div><div>Minerstat Credits (known as \"msc\") is an innovative reward system that is available to all active minerstat main (admin) accounts. Participants are awarded with virtual credits that are deposited to their accounts from the exclusive pools and services that have joined the program. Awards are received periodically by mining on certain pools, using certain services, participating in various tasks, or as a gift from the minerstat staff.<br><br></div><div>Credits have no cash or residual value. They cannot be withdrawn, converted, or exchanged for fiat or cryptocurrency. Credits are not guaranteed and should not be expected.<br><br></div><div>You can use credits only for the discount purposes on the order page and if the value of the credits exceeds the total order price, you won\'t be paid the difference.<br><br></div><div>All of the credits expire after 45 days of the last credit that you have received.<br><br></div><div>All of the credits get deleted and cannot be recovered once user deletes their account or account gets deleted by the system once it was marked as inactive.<br><br></div><div>Attempt to abuse or cheat the Credits system or relevant pools and services will result in all credits being deducted and possible ban from using minerstat as a service.<br><br></div><div><strong><br>12. Limited accounts<br></strong><br></div><div>User can have only one Limited account to which no one else can have access to. Creating multiple Limited accounts or sharing an access to the Limited demo account with any 3rd party is strictly prohibited and will result in permanent account block. If user acts like a business (hosting/collocation provider or they are managing or building multiple workers for themselves or any other 3rd party), then user must upgrade Limited account to a Paying account for the number of workers user is managing. Violating these terms will result in a permanent block for all current and future associated accounts and all involved parties will be forbidden from further usage of the platform. Minerstat is not responsible for any costs or damages that might occur because of such block.<br><br></div><div><strong><br>13. Refunds<br></strong><br></div><div>Minerstat services are non-refundable.<br><br></div><div><strong><br>14. Expired tier accounts<br></strong><br></div><div>If customer doesn\'t extend their tier package before the expiration date, their account is demoted to a Limited account and enters the grace period. In the grace period the access to the dashboard is limited to the workers list and billing order pages since the account holds more workers than available in the plan. If the tier account isn\'t upgraded for the next three (3) days, software (msOS mining OS, Windows node, and/or ASIC Hub) will stop working for all workers on all accounts. If the tier account isn\'t upgraded for the next twenty seven (27) days, all but one worker are automatically removed from the dashboard, along with the statistics, custom configuration, users and customers, and all other data connected to the removed workers and accounts. This action is irreversible and data cannot be restored. Before the account expires, system will try to notify the customer by sending 4 e-mails with notification about the expiration. E-mails are send: 7 days before the expiration, 3 days before the expiration, 1 day before the expiration and at the moment the account expires.<br><br></div><div>If customer doesn\'t extend their minerstat add-on before the expiration date, their account enters the grace period that lasts 3 days. After 3 days, all benefits of the add-on are canceled and data connected to it is removed. Before the add-on expires, system will try to notify the customer by sending 4 e-mails with notification about the expiration. E-mails are send: 7 days before the expiration, 3 days before the expiration, 1 day before the expiration, and at the moment the add-on expires.<br><br></div><div><strong><br>15. Accounts over quota<br></strong><br></div><div>All accounts holding more workers than what their package holds have limited paid functionalities. The ability to browse through the workers list is preserved. Such accounts are required to either delete the exceeding number of workers or upgrade their account to higher number of workers within 7 days, otherwise the exceeding workers will be removed.<br><br></div><div><strong><br>16. Inactive workers and accounts<br></strong><br></div><div>All inactive* workers will be automatically deleted from the user\'s dashboard and all inactive** accounts will be automatically deleted from the database along with worker settings, e-mail address, statistics, assigned coupons, credits, and all other custom settings and entries that user has saved in their account. All of the user\'s mined earnings are available on the pool they were mining to. Minerstat has no access or control over the pools\' terms and conditions, so each user should keep up with the pool\'s terms regarding the rewards and their expiration times.<br><br></div><div>*Inactive worker is a worker on a Limited account that hasn\'t been seen online for 6 days. Seen online means mining for more than 30 minutes so that minerstat statistics server detects its mining activity.<br>**Inactive account is a Limited account that hasn\'t been logged in to the web dashboard for 62 days and has no workers added to the dashboard.<br><br></div><div><strong><br>17. Account security<br></strong><br></div><div>Each user is responsible for the security of their own account. You agree that you will keep your account secure, keep your access key a secret, and enable 2FA on the dashboard. To reset lost or forgotten 2FA, user can contact support@minerstat.com and minerstat support staff will guide them through the recovery process.<br><br></div><div><strong><br>18. Following the changes and updates<br></strong><br></div><div>All important events, information, news, updates, changes, and notifications are being published on the minerstat\'s changelog website that is publicly accessible on <a href=\"https://minerstat.com/changelog\">https://minerstat.com/changelog</a> You are taking the full responsibility of following and staying informed of the relevant content that we publish there. Everything published is taken as read and understood by you.<br><br></div><div><strong><br>19. Hardware and software support<br></strong><br></div><div>In no event shall minerstat or its suppliers be liable for unsupported software and hardware - either if it is unsupported from the beginning, partially supported, or if manufacturer removes or limits the support in any later phase. Since it is in the mining market\'s nature to change quickly and all of a sudden, not all changes can be applied in a reasonable time or at all.<br><br></div><div><strong><br>20. Account and data removal<br></strong><br></div><div>All workers in a Limited account are automatically removed after 6 days of inactivity and all inactive accounts are automatically removed after 62 days of inactivity. However, any user can request account and data removal at any time by solving the form that is available in the Settings menu or by sending a request to support@minerstat.com - we will remove the account and data connected to it within 48 hours.<br><br></div><div><strong><br>21. Free trial<br></strong><br></div><div>User is allowed to activate a free trial promotion only once.<br><br></div><div><strong><br>22. Live support<br></strong><br></div><div>Minerstat offers various options of live support, including chat widget on the website and direct communications on different social networks and platforms (such as Discord, Twitter, Facebook, Reddit, etc). We ask our customers to describe the issue they are having in the most possible details and in a polite way so that our support staff can help. We believe in direct and honest communication. In case of offensive, insulting, or disrespectful communication, our support staff can take a right to terminate live support and continue support only through e-mail. If unacceptable behavior from the customer\'s side continues, minerstat can take a right to refuse extension of customer\'s account, terminating relationship once the customer\'s current account will expire.<br><br></div><div><strong><br>23. Donation addresses<br></strong><br></div><div>Donation addresses (also known as \"Demo addresses\" or \"Testing addresses\") are predefined wallet addresses that come with each new user account. Main purpose of such addresses are faster startup and testing various configurations without extra work needed from the user\'s side. Donation addresses are anonymous and are not tied to any specific account for identification and therefore the balance cannot be withdrawn by or to the user. It is user\'s sole responsibility to change the donation addresses to their own addresses and set up a proper worker\'s configuration once they have stopped with the testing. User is notified about mining to the donation address on the workers\' list and the worker\'s profile.<br><br></div><div><br><br></div>', '2022-07-04 10:34:22', '2022-07-04 10:34:22', 1, 'terms-and-conditions-of-use');

-- --------------------------------------------------------

--
-- Structure de la table `reset_password_request`
--

CREATE TABLE `reset_password_request` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `selector` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `hashed_token` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `requested_at` datetime NOT NULL COMMENT '(DC2Type:datetime_immutable)',
  `expires_at` datetime NOT NULL COMMENT '(DC2Type:datetime_immutable)'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `user`
--

CREATE TABLE `user` (
  `id` int(11) NOT NULL,
  `username` varchar(180) COLLATE utf8_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `roles` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL CHECK (json_valid(`roles`)),
  `password` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `is_verified` tinyint(1) NOT NULL,
  `biography` longtext COLLATE utf8_unicode_ci DEFAULT NULL,
  `avatar_url` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `created_at` datetime NOT NULL,
  `updated_at` datetime NOT NULL,
  `last_connexion_at` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Index pour les tables déchargées
--

--
-- Index pour la table `algorithm`
--
ALTER TABLE `algorithm`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `benchmark`
--
ALTER TABLE `benchmark`
  ADD PRIMARY KEY (`id`),
  ADD KEY `IDX_B70C48FEA76ED395` (`user_id`),
  ADD KEY `IDX_B70C48FE84BBDA7` (`coin_id`),
  ADD KEY `IDX_B70C48FE7B3406DF` (`pool_id`);

--
-- Index pour la table `benchmark_component`
--
ALTER TABLE `benchmark_component`
  ADD PRIMARY KEY (`benchmark_id`,`component_id`),
  ADD KEY `IDX_DDD0791EE80D127B` (`benchmark_id`),
  ADD KEY `IDX_DDD0791EE2ABAFFF` (`component_id`);

--
-- Index pour la table `blog_article`
--
ALTER TABLE `blog_article`
  ADD PRIMARY KEY (`id`),
  ADD KEY `IDX_EECCB3E56BF700BD` (`status_id`);

--
-- Index pour la table `blog_article_blog_category`
--
ALTER TABLE `blog_article_blog_category`
  ADD PRIMARY KEY (`blog_article_id`,`blog_category_id`),
  ADD KEY `IDX_6C78CAA89452A475` (`blog_article_id`),
  ADD KEY `IDX_6C78CAA8CB76011C` (`blog_category_id`);

--
-- Index pour la table `blog_article_comment`
--
ALTER TABLE `blog_article_comment`
  ADD PRIMARY KEY (`id`),
  ADD KEY `IDX_CB5F6A58F675F31B` (`author_id`),
  ADD KEY `IDX_CB5F6A589452A475` (`blog_article_id`);

--
-- Index pour la table `blog_article_status`
--
ALTER TABLE `blog_article_status`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `blog_article_user`
--
ALTER TABLE `blog_article_user`
  ADD PRIMARY KEY (`blog_article_id`,`user_id`),
  ADD KEY `IDX_670DBECF9452A475` (`blog_article_id`),
  ADD KEY `IDX_670DBECFA76ED395` (`user_id`);

--
-- Index pour la table `blog_category`
--
ALTER TABLE `blog_category`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `brand`
--
ALTER TABLE `brand`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `chipset`
--
ALTER TABLE `chipset`
  ADD PRIMARY KEY (`id`),
  ADD KEY `IDX_AA29BCBB2D98BF9` (`constructor_id`);

--
-- Index pour la table `coin`
--
ALTER TABLE `coin`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `coin_algorithm`
--
ALTER TABLE `coin_algorithm`
  ADD PRIMARY KEY (`coin_id`,`algorithm_id`),
  ADD KEY `IDX_84CE322B84BBDA7` (`coin_id`),
  ADD KEY `IDX_84CE322BBBEB6CF7` (`algorithm_id`);

--
-- Index pour la table `component`
--
ALTER TABLE `component`
  ADD PRIMARY KEY (`id`),
  ADD KEY `IDX_49FEA15744F5D008` (`brand_id`),
  ADD KEY `IDX_49FEA157A588ADB3` (`chipset_id`);

--
-- Index pour la table `constructor`
--
ALTER TABLE `constructor`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `doctrine_migration_versions`
--
ALTER TABLE `doctrine_migration_versions`
  ADD PRIMARY KEY (`version`);

--
-- Index pour la table `pool`
--
ALTER TABLE `pool`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `pool_coin`
--
ALTER TABLE `pool_coin`
  ADD PRIMARY KEY (`pool_id`,`coin_id`),
  ADD KEY `IDX_D3C7861A7B3406DF` (`pool_id`),
  ADD KEY `IDX_D3C7861A84BBDA7` (`coin_id`);

--
-- Index pour la table `posts`
--
ALTER TABLE `posts`
  ADD PRIMARY KEY (`id`),
  ADD KEY `IDX_885DBAFAF675F31B` (`author_id`);

--
-- Index pour la table `reset_password_request`
--
ALTER TABLE `reset_password_request`
  ADD PRIMARY KEY (`id`),
  ADD KEY `IDX_7CE748AA76ED395` (`user_id`);

--
-- Index pour la table `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `UNIQ_8D93D649F85E0677` (`username`),
  ADD UNIQUE KEY `UNIQ_8D93D649E7927C74` (`email`);

--
-- AUTO_INCREMENT pour les tables déchargées
--

--
-- AUTO_INCREMENT pour la table `algorithm`
--
ALTER TABLE `algorithm`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT pour la table `benchmark`
--
ALTER TABLE `benchmark`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT pour la table `blog_article`
--
ALTER TABLE `blog_article`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT pour la table `blog_article_comment`
--
ALTER TABLE `blog_article_comment`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `blog_article_status`
--
ALTER TABLE `blog_article_status`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT pour la table `blog_category`
--
ALTER TABLE `blog_category`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT pour la table `brand`
--
ALTER TABLE `brand`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT pour la table `chipset`
--
ALTER TABLE `chipset`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT pour la table `coin`
--
ALTER TABLE `coin`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT pour la table `component`
--
ALTER TABLE `component`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT pour la table `constructor`
--
ALTER TABLE `constructor`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT pour la table `pool`
--
ALTER TABLE `pool`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT pour la table `posts`
--
ALTER TABLE `posts`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT pour la table `reset_password_request`
--
ALTER TABLE `reset_password_request`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `user`
--
ALTER TABLE `user`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- Contraintes pour les tables déchargées
--

--
-- Contraintes pour la table `benchmark`
--
ALTER TABLE `benchmark`
  ADD CONSTRAINT `FK_B70C48FE7B3406DF` FOREIGN KEY (`pool_id`) REFERENCES `pool` (`id`),
  ADD CONSTRAINT `FK_B70C48FE84BBDA7` FOREIGN KEY (`coin_id`) REFERENCES `coin` (`id`),
  ADD CONSTRAINT `FK_B70C48FEA76ED395` FOREIGN KEY (`user_id`) REFERENCES `user` (`id`);

--
-- Contraintes pour la table `benchmark_component`
--
ALTER TABLE `benchmark_component`
  ADD CONSTRAINT `FK_DDD0791EE2ABAFFF` FOREIGN KEY (`component_id`) REFERENCES `component` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `FK_DDD0791EE80D127B` FOREIGN KEY (`benchmark_id`) REFERENCES `benchmark` (`id`) ON DELETE CASCADE;

--
-- Contraintes pour la table `blog_article`
--
ALTER TABLE `blog_article`
  ADD CONSTRAINT `FK_EECCB3E56BF700BD` FOREIGN KEY (`status_id`) REFERENCES `blog_article_status` (`id`);

--
-- Contraintes pour la table `blog_article_blog_category`
--
ALTER TABLE `blog_article_blog_category`
  ADD CONSTRAINT `FK_6C78CAA89452A475` FOREIGN KEY (`blog_article_id`) REFERENCES `blog_article` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `FK_6C78CAA8CB76011C` FOREIGN KEY (`blog_category_id`) REFERENCES `blog_category` (`id`) ON DELETE CASCADE;

--
-- Contraintes pour la table `blog_article_comment`
--
ALTER TABLE `blog_article_comment`
  ADD CONSTRAINT `FK_CB5F6A589452A475` FOREIGN KEY (`blog_article_id`) REFERENCES `blog_article` (`id`),
  ADD CONSTRAINT `FK_CB5F6A58F675F31B` FOREIGN KEY (`author_id`) REFERENCES `user` (`id`);

--
-- Contraintes pour la table `blog_article_user`
--
ALTER TABLE `blog_article_user`
  ADD CONSTRAINT `FK_670DBECF9452A475` FOREIGN KEY (`blog_article_id`) REFERENCES `blog_article` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `FK_670DBECFA76ED395` FOREIGN KEY (`user_id`) REFERENCES `user` (`id`) ON DELETE CASCADE;

--
-- Contraintes pour la table `chipset`
--
ALTER TABLE `chipset`
  ADD CONSTRAINT `FK_AA29BCBB2D98BF9` FOREIGN KEY (`constructor_id`) REFERENCES `constructor` (`id`);

--
-- Contraintes pour la table `coin_algorithm`
--
ALTER TABLE `coin_algorithm`
  ADD CONSTRAINT `FK_84CE322B84BBDA7` FOREIGN KEY (`coin_id`) REFERENCES `coin` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `FK_84CE322BBBEB6CF7` FOREIGN KEY (`algorithm_id`) REFERENCES `algorithm` (`id`) ON DELETE CASCADE;

--
-- Contraintes pour la table `component`
--
ALTER TABLE `component`
  ADD CONSTRAINT `FK_49FEA15744F5D008` FOREIGN KEY (`brand_id`) REFERENCES `brand` (`id`),
  ADD CONSTRAINT `FK_49FEA157A588ADB3` FOREIGN KEY (`chipset_id`) REFERENCES `chipset` (`id`);

--
-- Contraintes pour la table `pool_coin`
--
ALTER TABLE `pool_coin`
  ADD CONSTRAINT `FK_D3C7861A7B3406DF` FOREIGN KEY (`pool_id`) REFERENCES `pool` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `FK_D3C7861A84BBDA7` FOREIGN KEY (`coin_id`) REFERENCES `coin` (`id`) ON DELETE CASCADE;

--
-- Contraintes pour la table `posts`
--
ALTER TABLE `posts`
  ADD CONSTRAINT `FK_885DBAFAF675F31B` FOREIGN KEY (`author_id`) REFERENCES `user` (`id`);

--
-- Contraintes pour la table `reset_password_request`
--
ALTER TABLE `reset_password_request`
  ADD CONSTRAINT `FK_7CE748AA76ED395` FOREIGN KEY (`user_id`) REFERENCES `user` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
