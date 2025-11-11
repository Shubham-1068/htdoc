-- Create the sir1 table in hit7 database
CREATE DATABASE IF NOT EXISTS hit7;
USE hit7;

CREATE TABLE `sir1` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `one` varchar(255) DEFAULT NULL,
  `two` varchar(255) DEFAULT NULL,
  `three` varchar(255) DEFAULT NULL,
  `four` varchar(255) DEFAULT NULL,
  `five` varchar(255) DEFAULT NULL,
  `six` varchar(255) DEFAULT NULL,
  `seven` varchar(255) DEFAULT NULL,
  `eight` varchar(255) DEFAULT NULL,
  `nine` varchar(255) DEFAULT NULL,
  `ten` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
