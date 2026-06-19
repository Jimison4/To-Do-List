-- Création base de données
CREATE DATABASE IF NOT EXISTS `to_do_list` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `to_do_list`;

-- Création table
CREATE TABLE IF NOT EXISTS `todos` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `title` VARCHAR(255) NOT NULL,
  `date_time` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `checked` TINYINT(1) NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Insertion données test (optionnel)
INSERT INTO `todos` (`title`, `checked`) VALUES
('Découvrir l\'application To-Do List', 1),
('Mettre en place le Plan d\'Assurance Qualité (PAQ)', 0),
('Exécuter les scénarios de test d\'intégration', 0);
