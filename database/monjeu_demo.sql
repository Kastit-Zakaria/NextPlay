-- NextPlay : base de donnees de demonstration
-- Import : creer une base vide (utf8mb4_general_ci) puis importer ce fichier.
-- Tous les comptes ont le mot de passe : Demo1234!
-- Compte administrateur : admin@nextplay.test
-- Compte membre : roger.durand@nextplay.test


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `actus` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `id_user` int(11) DEFAULT NULL,
  `game` varchar(255) DEFAULT NULL,
  `type` enum('nouveauté','mise à jour','sortie','événement') DEFAULT NULL,
  `content` text DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `visible` tinyint(4) DEFAULT 1,
  PRIMARY KEY (`id`),
  KEY `id_user` (`id_user`),
  CONSTRAINT `actus_ibfk_1` FOREIGN KEY (`id_user`) REFERENCES `users` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `actus` WRITE;
/*!40000 ALTER TABLE `actus` DISABLE KEYS */;
INSERT INTO `actus` (`id`, `id_user`, `game`, `type`, `content`, `image`, `created_at`, `visible`) VALUES (1,1,'FC26','mise à jour','Nouvelle mise à jour le 26 juin 2026 : les TOTS sont enfin disponibles !','1781517122_c79e99f986859cd1959b.jpg','2026-06-15 09:52:02',1);
INSERT INTO `actus` (`id`, `id_user`, `game`, `type`, `content`, `image`, `created_at`, `visible`) VALUES (3,1,'World Of Warcraft','événement','Cherche 3 joueurs pour un raid niveau 45 : il me faut un tank, un healer et un mage !','1781604935_18083229fc7403dc4059.jpg','2026-06-16 10:15:35',1);
INSERT INTO `actus` (`id`, `id_user`, `game`, `type`, `content`, `image`, `created_at`, `visible`) VALUES (4,7,'Bienvenue','nouveauté','Salut tout le monde, je viens de m\'inscrire ! Passez sur mon profil me faire un petit coucou.',NULL,'2026-06-18 10:55:19',1);
/*!40000 ALTER TABLE `actus` ENABLE KEYS */;
UNLOCK TABLES;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `articles` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `id_user` int(11) DEFAULT NULL,
  `game` varchar(255) DEFAULT NULL,
  `subject` varchar(255) DEFAULT NULL,
  `content` text DEFAULT NULL,
  `cover_image` varchar(255) DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `visible` tinyint(4) DEFAULT 1,
  PRIMARY KEY (`id`),
  KEY `id_user` (`id_user`),
  CONSTRAINT `articles_ibfk_1` FOREIGN KEY (`id_user`) REFERENCES `users` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `articles` WRITE;
/*!40000 ALTER TABLE `articles` DISABLE KEYS */;
INSERT INTO `articles` (`id`, `id_user`, `game`, `subject`, `content`, `cover_image`, `created_at`, `visible`) VALUES (2,2,'BO7','Mise à jour Warzone','La nouvelle carte de Battle Royale arrive avec la mise à jour du 28 juin 2026.',NULL,'2026-06-15 12:25:45',0);
INSERT INTO `articles` (`id`, `id_user`, `game`, `subject`, `content`, `cover_image`, `created_at`, `visible`) VALUES (4,1,'Forza','Mondes ouverts : ce qui rend un jeu de course mémorable','Une carte immense ne suffit pas. Ce qui donne envie de revenir, ce sont les routes qui ont du caractère et les défis placés au bon endroit.\r\n\r\nLa conduite compte autant que le décor : chaque voiture doit se comporter différemment, sans décourager les nouveaux joueurs.\r\n\r\nEnfin, jouer à plusieurs change tout. Une simple balade entre amis devient vite une course improvisée.',NULL,'2026-06-16 10:30:09',1);
INSERT INTO `articles` (`id`, `id_user`, `game`, `subject`, `content`, `cover_image`, `created_at`, `visible`) VALUES (5,2,'Forza Horizon','Cinq conseils pour bien débuter dans Forza Horizon','Explorez la carte avant d\'enchaîner les courses, activez les aides de conduite au début, essayez plusieurs types de véhicules, ajustez la difficulté selon vos progrès et rejoignez un convoi pour découvrir le jeu à plusieurs.',NULL,'2026-06-16 10:33:10',1);
INSERT INTO `articles` (`id`, `id_user`, `game`, `subject`, `content`, `cover_image`, `created_at`, `visible`) VALUES (7,6,'Nintendo','Cybersécurité : pourquoi les studios de jeux vidéo sont visés','Les studios de jeux sont devenus des cibles de choix pour les pirates. Les projets en cours et les données des joueurs ont beaucoup de valeur. Une bonne protection passe par des sauvegardes, des mots de passe solides et une vigilance face au phishing.','1781687349_4cdafffa296633e92bfd.png','2026-06-17 09:09:09',1);
/*!40000 ALTER TABLE `articles` ENABLE KEYS */;
UNLOCK TABLES;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `badges` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `label` varchar(100) DEFAULT NULL,
  `icon_path` varchar(255) DEFAULT NULL,
  `visible` tinyint(4) DEFAULT 1,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `badges` WRITE;
/*!40000 ALTER TABLE `badges` DISABLE KEYS */;
INSERT INTO `badges` (`id`, `label`, `icon_path`, `visible`) VALUES (1,'Novice','badges/bronze.png',1);
INSERT INTO `badges` (`id`, `label`, `icon_path`, `visible`) VALUES (2,'Initié','badges/initie.png',1);
INSERT INTO `badges` (`id`, `label`, `icon_path`, `visible`) VALUES (3,'Confirmé','badges/confirme.png',1);
INSERT INTO `badges` (`id`, `label`, `icon_path`, `visible`) VALUES (4,'Vétéran','badges/veteran.png',1);
INSERT INTO `badges` (`id`, `label`, `icon_path`, `visible`) VALUES (5,'Légende','badges/legende.png',1);
/*!40000 ALTER TABLE `badges` ENABLE KEYS */;
UNLOCK TABLES;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `categories` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `label` varchar(100) DEFAULT NULL,
  `visible` tinyint(4) DEFAULT 1,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=12 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `categories` WRITE;
/*!40000 ALTER TABLE `categories` DISABLE KEYS */;
INSERT INTO `categories` (`id`, `label`, `visible`) VALUES (1,'FPS',1);
INSERT INTO `categories` (`id`, `label`, `visible`) VALUES (2,'RPG',1);
INSERT INTO `categories` (`id`, `label`, `visible`) VALUES (3,'Sport',1);
INSERT INTO `categories` (`id`, `label`, `visible`) VALUES (4,'Aventure',1);
INSERT INTO `categories` (`id`, `label`, `visible`) VALUES (5,'Combat',1);
INSERT INTO `categories` (`id`, `label`, `visible`) VALUES (6,'Stratégie',1);
INSERT INTO `categories` (`id`, `label`, `visible`) VALUES (7,'Simulation',1);
INSERT INTO `categories` (`id`, `label`, `visible`) VALUES (8,'Horreur',1);
INSERT INTO `categories` (`id`, `label`, `visible`) VALUES (9,'Plateforme',1);
INSERT INTO `categories` (`id`, `label`, `visible`) VALUES (10,'Autre',1);
INSERT INTO `categories` (`id`, `label`, `visible`) VALUES (11,'enfant',1);
/*!40000 ALTER TABLE `categories` ENABLE KEYS */;
UNLOCK TABLES;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `challenges` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `id_sender` int(11) DEFAULT NULL,
  `id_receiver` int(11) DEFAULT NULL,
  `id_game` int(11) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `status` varchar(50) DEFAULT 'en attente',
  `created_at` datetime DEFAULT NULL,
  `visible` tinyint(4) DEFAULT 1,
  `proof_sender` varchar(255) DEFAULT NULL,
  `proof_receiver` varchar(255) DEFAULT NULL,
  `signalement` tinyint(4) DEFAULT 0,
  `id_winner` int(11) DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `id_sender` (`id_sender`),
  KEY `id_receiver` (`id_receiver`),
  KEY `id_game` (`id_game`),
  CONSTRAINT `challenges_ibfk_1` FOREIGN KEY (`id_sender`) REFERENCES `users` (`id`),
  CONSTRAINT `challenges_ibfk_2` FOREIGN KEY (`id_receiver`) REFERENCES `users` (`id`),
  CONSTRAINT `challenges_ibfk_3` FOREIGN KEY (`id_game`) REFERENCES `games` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `challenges` WRITE;
/*!40000 ALTER TABLE `challenges` DISABLE KEYS */;
INSERT INTO `challenges` (`id`, `id_sender`, `id_receiver`, `id_game`, `description`, `status`, `created_at`, `visible`, `proof_sender`, `proof_receiver`, `signalement`, `id_winner`) VALUES (1,1,2,1,'Le premier qui atteint le rang Or en partie classée remporte le défi !','refusé','2026-06-25 11:14:36',1,NULL,NULL,0,NULL);
INSERT INTO `challenges` (`id`, `id_sender`, `id_receiver`, `id_game`, `description`, `status`, `created_at`, `visible`, `proof_sender`, `proof_receiver`, `signalement`, `id_winner`) VALUES (2,1,2,1,'Duel en 1 contre 1 : le premier à atteindre 100 sbires gagne.','accepté','2026-06-25 11:40:09',1,'1782388473_875ca71b982e7b375fb5.png',NULL,0,NULL);
INSERT INTO `challenges` (`id`, `id_sender`, `id_receiver`, `id_game`, `description`, `status`, `created_at`, `visible`, `proof_sender`, `proof_receiver`, `signalement`, `id_winner`) VALUES (3,1,2,1,'Premier pentakill de la semaine, capture d\'écran à l\'appui !','en attente','2026-06-25 16:05:05',1,NULL,NULL,0,NULL);
/*!40000 ALTER TABLE `challenges` ENABLE KEYS */;
UNLOCK TABLES;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `commentaires` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `id_user` int(11) DEFAULT NULL,
  `id_actu` int(11) DEFAULT NULL,
  `content` text DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `id_user` (`id_user`),
  KEY `id_actu` (`id_actu`),
  CONSTRAINT `commentaires_ibfk_1` FOREIGN KEY (`id_user`) REFERENCES `users` (`id`),
  CONSTRAINT `commentaires_ibfk_2` FOREIGN KEY (`id_actu`) REFERENCES `actus` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=13 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `commentaires` WRITE;
/*!40000 ALTER TABLE `commentaires` DISABLE KEYS */;
INSERT INTO `commentaires` (`id`, `id_user`, `id_actu`, `content`, `created_at`) VALUES (1,2,1,'Merci pour l\'info !','2026-06-15 12:21:38');
INSERT INTO `commentaires` (`id`, `id_user`, `id_actu`, `content`, `created_at`) VALUES (2,1,1,'Avec plaisir, bon jeu à tous !','2026-06-21 19:33:05');
INSERT INTO `commentaires` (`id`, `id_user`, `id_actu`, `content`, `created_at`) VALUES (5,1,3,'Départ du raid vendredi à 21h.','2026-06-23 13:18:14');
INSERT INTO `commentaires` (`id`, `id_user`, `id_actu`, `content`, `created_at`) VALUES (8,6,1,'Hâte de tester les nouvelles cartes.','2026-06-22 18:04:11');
INSERT INTO `commentaires` (`id`, `id_user`, `id_actu`, `content`, `created_at`) VALUES (9,2,3,'Je suis dispo, je peux jouer le tank !','2026-06-23 14:02:45');
INSERT INTO `commentaires` (`id`, `id_user`, `id_actu`, `content`, `created_at`) VALUES (10,4,3,'Je prends le rôle de healer.','2026-06-23 17:31:09');
INSERT INTO `commentaires` (`id`, `id_user`, `id_actu`, `content`, `created_at`) VALUES (11,1,4,'Bienvenue sur NextPlay !','2026-06-18 11:20:00');
INSERT INTO `commentaires` (`id`, `id_user`, `id_actu`, `content`, `created_at`) VALUES (12,3,4,'Salut et bienvenue parmi nous !','2026-06-18 12:47:32');
/*!40000 ALTER TABLE `commentaires` ENABLE KEYS */;
UNLOCK TABLES;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `games` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `id_user` int(11) DEFAULT NULL,
  `id_category` int(11) DEFAULT NULL,
  `title` varchar(255) DEFAULT NULL,
  `platform` varchar(100) DEFAULT NULL,
  `cover_image` varchar(255) DEFAULT NULL,
  `status` varchar(50) DEFAULT 'à jouer',
  `is_favorite` tinyint(1) DEFAULT 0,
  `visible` tinyint(4) DEFAULT 1,
  PRIMARY KEY (`id`),
  KEY `id_user` (`id_user`),
  KEY `id_category` (`id_category`),
  CONSTRAINT `games_ibfk_1` FOREIGN KEY (`id_user`) REFERENCES `users` (`id`),
  CONSTRAINT `games_ibfk_2` FOREIGN KEY (`id_category`) REFERENCES `categories` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `games` WRITE;
/*!40000 ALTER TABLE `games` DISABLE KEYS */;
INSERT INTO `games` (`id`, `id_user`, `id_category`, `title`, `platform`, `cover_image`, `status`, `is_favorite`, `visible`) VALUES (1,1,6,'League Of Legends','PC','1781516756_d2f4d10285968f829067.jpg','abandonné',1,1);
INSERT INTO `games` (`id`, `id_user`, `id_category`, `title`, `platform`, `cover_image`, `status`, `is_favorite`, `visible`) VALUES (2,1,3,'FC26','Multi-plateforme','1781516804_726dd7806231a84e2f2e.jpg','terminé',0,1);
INSERT INTO `games` (`id`, `id_user`, `id_category`, `title`, `platform`, `cover_image`, `status`, `is_favorite`, `visible`) VALUES (3,1,1,'Call Of Duty Black Ops 7','Multi-plateforme','1781516868_6bf9d045436bcf90e98e.jpg','en cours',1,1);
INSERT INTO `games` (`id`, `id_user`, `id_category`, `title`, `platform`, `cover_image`, `status`, `is_favorite`, `visible`) VALUES (4,1,7,'Mario','Multi-plateforme',NULL,'terminé',0,0);
INSERT INTO `games` (`id`, `id_user`, `id_category`, `title`, `platform`, `cover_image`, `status`, `is_favorite`, `visible`) VALUES (5,2,4,'Elden Ring','Multi-plateforme','1782158198_2ab8c3922666619fbbff.jpg','terminé',1,1);
INSERT INTO `games` (`id`, `id_user`, `id_category`, `title`, `platform`, `cover_image`, `status`, `is_favorite`, `visible`) VALUES (6,2,10,'Dark Souls III','PC','1782158254_f7cc87cb80f194a03e26.jpg','abandonné',0,1);
INSERT INTO `games` (`id`, `id_user`, `id_category`, `title`, `platform`, `cover_image`, `status`, `is_favorite`, `visible`) VALUES (7,2,1,'Valorant','PC','1782158317_b69cba84e2e9c3e0de85.jpg','abandonné',0,0);
INSERT INTO `games` (`id`, `id_user`, `id_category`, `title`, `platform`, `cover_image`, `status`, `is_favorite`, `visible`) VALUES (8,1,3,'Rocket League','PC',NULL,'terminé',0,1);
INSERT INTO `games` (`id`, `id_user`, `id_category`, `title`, `platform`, `cover_image`, `status`, `is_favorite`, `visible`) VALUES (9,1,7,'Gran Turismo 7','PS5',NULL,'en cours',1,1);
/*!40000 ALTER TABLE `games` ENABLE KEYS */;
UNLOCK TABLES;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `likes` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `id_user` int(11) DEFAULT NULL,
  `id_actu` int(11) DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `id_user` (`id_user`),
  KEY `id_actu` (`id_actu`),
  CONSTRAINT `likes_ibfk_1` FOREIGN KEY (`id_user`) REFERENCES `users` (`id`),
  CONSTRAINT `likes_ibfk_2` FOREIGN KEY (`id_actu`) REFERENCES `actus` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=36 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `likes` WRITE;
/*!40000 ALTER TABLE `likes` DISABLE KEYS */;
INSERT INTO `likes` (`id`, `id_user`, `id_actu`, `created_at`) VALUES (14,2,4,'2026-06-23 08:17:01');
INSERT INTO `likes` (`id`, `id_user`, `id_actu`, `created_at`) VALUES (25,2,1,'2026-06-15 12:20:00');
INSERT INTO `likes` (`id`, `id_user`, `id_actu`, `created_at`) VALUES (26,3,1,'2026-06-15 13:05:00');
INSERT INTO `likes` (`id`, `id_user`, `id_actu`, `created_at`) VALUES (27,6,1,'2026-06-17 09:15:00');
INSERT INTO `likes` (`id`, `id_user`, `id_actu`, `created_at`) VALUES (28,7,1,'2026-06-18 11:02:00');
INSERT INTO `likes` (`id`, `id_user`, `id_actu`, `created_at`) VALUES (29,8,1,'2026-06-18 14:10:00');
INSERT INTO `likes` (`id`, `id_user`, `id_actu`, `created_at`) VALUES (30,4,3,'2026-06-16 11:00:00');
INSERT INTO `likes` (`id`, `id_user`, `id_actu`, `created_at`) VALUES (31,6,3,'2026-06-17 10:22:00');
INSERT INTO `likes` (`id`, `id_user`, `id_actu`, `created_at`) VALUES (32,9,3,'2026-09-24 13:05:00');
INSERT INTO `likes` (`id`, `id_user`, `id_actu`, `created_at`) VALUES (33,1,4,'2026-06-18 11:19:00');
INSERT INTO `likes` (`id`, `id_user`, `id_actu`, `created_at`) VALUES (34,3,4,'2026-06-18 12:46:00');
INSERT INTO `likes` (`id`, `id_user`, `id_actu`, `created_at`) VALUES (35,6,4,'2026-06-18 15:00:00');
/*!40000 ALTER TABLE `likes` ENABLE KEYS */;
UNLOCK TABLES;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `users` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `lastname` varchar(100) DEFAULT NULL,
  `firstname` varchar(100) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `role` varchar(20) DEFAULT 'user',
  `avatar` varchar(255) DEFAULT NULL,
  `bio` text DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `visible` tinyint(4) DEFAULT 1,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` (`id`, `lastname`, `firstname`, `email`, `password`, `role`, `avatar`, `bio`, `created_at`, `visible`) VALUES (1,'Kastit','Zakaria','admin@nextplay.test','$2y$10$uBKQeXeHnQxkZv1jfI3lKuqtQL24HdQx1SJoRAJMrJDRUBQiRmADO','admin','1782157114_4ab63f7affeacbc07535.png','Passionné de jeux vidéo, je parcours les jeux avec une seule obsession : tout terminer. RPG, FPS, jeux de stratégie... aucun genre ne me résiste. Toujours partant pour un challenge. Que le meilleur gagne ! ⚔️','2026-06-11 14:18:38',1);
INSERT INTO `users` (`id`, `lastname`, `firstname`, `email`, `password`, `role`, `avatar`, `bio`, `created_at`, `visible`) VALUES (2,'Durand','Roger','roger.durand@nextplay.test','$2y$10$uBKQeXeHnQxkZv1jfI3lKuqtQL24HdQx1SJoRAJMrJDRUBQiRmADO','user','1781187700_1d4be181b447f881caa4.png',NULL,'2026-06-11 14:21:40',1);
INSERT INTO `users` (`id`, `lastname`, `firstname`, `email`, `password`, `role`, `avatar`, `bio`, `created_at`, `visible`) VALUES (3,'Moreau','Lina','lina.moreau@nextplay.test','$2y$10$uBKQeXeHnQxkZv1jfI3lKuqtQL24HdQx1SJoRAJMrJDRUBQiRmADO','user','1781517009_b6752bbf548a9840e6a4.jpg','Fan de jeux de sport et de soirées entre amis.','2026-06-15 09:50:09',1);
INSERT INTO `users` (`id`, `lastname`, `firstname`, `email`, `password`, `role`, `avatar`, `bio`, `created_at`, `visible`) VALUES (4,'Lambert','Hugo','hugo.lambert@nextplay.test','$2y$10$uBKQeXeHnQxkZv1jfI3lKuqtQL24HdQx1SJoRAJMrJDRUBQiRmADO','user','default_avatar.png',NULL,'2026-06-15 17:00:51',1);
INSERT INTO `users` (`id`, `lastname`, `firstname`, `email`, `password`, `role`, `avatar`, `bio`, `created_at`, `visible`) VALUES (6,'Costa','Raul','raul.costa@nextplay.test','$2y$10$uBKQeXeHnQxkZv1jfI3lKuqtQL24HdQx1SJoRAJMrJDRUBQiRmADO','user','default_avatar.png',NULL,'2026-06-17 08:53:31',1);
INSERT INTO `users` (`id`, `lastname`, `firstname`, `email`, `password`, `role`, `avatar`, `bio`, `created_at`, `visible`) VALUES (7,'Paul','Jean','jean.paul@nextplay.test','$2y$10$uBKQeXeHnQxkZv1jfI3lKuqtQL24HdQx1SJoRAJMrJDRUBQiRmADO','user','1781780033_77dc286f7161adc09ef7.png',NULL,'2026-06-18 10:53:53',1);
INSERT INTO `users` (`id`, `lastname`, `firstname`, `email`, `password`, `role`, `avatar`, `bio`, `created_at`, `visible`) VALUES (8,'Clarc','Marc','marc.clarc@nextplay.test','$2y$10$uBKQeXeHnQxkZv1jfI3lKuqtQL24HdQx1SJoRAJMrJDRUBQiRmADO','user','1781789283_0c6ea7bf28f2700fa893.png',NULL,'2026-06-18 13:28:03',1);
INSERT INTO `users` (`id`, `lastname`, `firstname`, `email`, `password`, `role`, `avatar`, `bio`, `created_at`, `visible`) VALUES (9,'Benali','Sofia','sofia.benali@nextplay.test','$2y$10$uBKQeXeHnQxkZv1jfI3lKuqtQL24HdQx1SJoRAJMrJDRUBQiRmADO','user','default_avatar.png',NULL,'2026-09-24 12:56:57',1);
/*!40000 ALTER TABLE `users` ENABLE KEYS */;
UNLOCK TABLES;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `users_badges` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `id_user` int(11) DEFAULT NULL,
  `id_badge` int(11) DEFAULT NULL,
  `unlocked_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `id_user` (`id_user`),
  KEY `id_badge` (`id_badge`),
  CONSTRAINT `users_badges_ibfk_1` FOREIGN KEY (`id_user`) REFERENCES `users` (`id`),
  CONSTRAINT `users_badges_ibfk_2` FOREIGN KEY (`id_badge`) REFERENCES `badges` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `users_badges` WRITE;
/*!40000 ALTER TABLE `users_badges` DISABLE KEYS */;
/*!40000 ALTER TABLE `users_badges` ENABLE KEYS */;
UNLOCK TABLES;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

