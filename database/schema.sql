SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET time_zone = "+00:00";
SET FOREIGN_KEY_CHECKS = 0;

CREATE TABLE IF NOT EXISTS `tipologia` (
  `id_tipologia` smallint(4) NOT NULL,
  `descrizione_tipologia` varchar(30) DEFAULT NULL,
  `id_camera` smallint(2) DEFAULT NULL,
  PRIMARY KEY (`id_tipologia`),
  KEY `descrizione_tipologia` (`descrizione_tipologia`,`id_camera`),
  KEY `id_camera` (`id_camera`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `posizione` (
  `id_posizione` smallint(3) NOT NULL,
  `descrizione_posizione` varchar(20) NOT NULL,
  `id_camera` smallint(2) DEFAULT NULL,
  PRIMARY KEY (`id_posizione`),
  KEY `id_camera` (`id_camera`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `camere` (
  `id_camera` smallint(4) NOT NULL,
  `id_tipologia` smallint(4) NOT NULL,
  `id_posizione` smallint(4) NOT NULL,
  `disponibilita` tinyint(1) NOT NULL DEFAULT 0,
  PRIMARY KEY (`id_camera`),
  KEY `id_tipologia` (`id_tipologia`),
  KEY `id_posizione` (`id_posizione`),
  KEY `disponibilita` (`disponibilita`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `utente` (
  `id_utente` bigint(20) NOT NULL AUTO_INCREMENT,
  `nome` varchar(50) NOT NULL,
  `cognome` varchar(50) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `livello_accesso` tinyint(3) NOT NULL DEFAULT 1,
  PRIMARY KEY (`id_utente`),
  UNIQUE KEY `username` (`username`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `preno` (
  `id_prenotazione` bigint(20) NOT NULL AUTO_INCREMENT,
  `cognome` varchar(20) NOT NULL,
  `nome` varchar(20) NOT NULL,
  `id_camera` tinyint(2) NOT NULL,
  `giorno_in` date NOT NULL,
  `giorno_out` date NOT NULL,
  `tariffa` int(4) NOT NULL,
  `pax` tinyint(1) NOT NULL,
  `checked` tinyint(1) NOT NULL DEFAULT 0,
  PRIMARY KEY (`id_prenotazione`),
  KEY `idx_preno_checked_giorno_in` (`checked`,`giorno_in`),
  KEY `idx_preno_camera_periodo` (`id_camera`,`checked`,`giorno_in`,`giorno_out`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `in_home` (
  `id` bigint(20) NOT NULL AUTO_INCREMENT,
  `id_prenotazione` bigint(20) NOT NULL,
  `cognome` varchar(20) NOT NULL,
  `nome` varchar(20) NOT NULL,
  `pax` tinyint(1) NOT NULL,
  `id_camera` tinyint(2) NOT NULL,
  `giorno_in` date NOT NULL,
  `giorno_out` date NOT NULL,
  `tariffa` int(4) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_in_home_camera` (`id_camera`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `camere_occupate` (
  `id_camOccupata` tinyint(2) NOT NULL,
  `day_in` date NOT NULL,
  `day_out` date NOT NULL,
  KEY `idx_camere_occupate_camera_periodo` (`id_camOccupata`,`day_in`,`day_out`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `descrizione_addebito` (
  `id_addebito` tinyint(3) NOT NULL,
  `reparto` varchar(20) NOT NULL,
  `prodotto` varchar(20) NOT NULL,
  `prezzo` float NOT NULL,
  PRIMARY KEY (`id_addebito`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `tabella_addebiti` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `id_addebito` tinyint(3) NOT NULL,
  `id_camera` tinyint(2) NOT NULL,
  `data` date NOT NULL DEFAULT current_timestamp(),
  `quantita` tinyint(2) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `id_addebito` (`id_addebito`),
  KEY `idx_tabella_addebiti_camera_data` (`id_camera`,`data`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `tabella_pernottamento` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `id_prenotazione` bigint(20) NOT NULL,
  `tariffa` int(4) NOT NULL,
  `data` date NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `idx_tabella_pernottamento_prenotazione_data` (`id_prenotazione`,`data`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `documento_tipo` (
  `id_tipoDocumento` tinyint(1) NOT NULL,
  `nome_tipo` varchar(10) NOT NULL,
  PRIMARY KEY (`id_tipoDocumento`),
  KEY `nome_tipo` (`nome_tipo`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `tariffa` (
  `id_tariffa` int(3) NOT NULL,
  `prezzo` decimal(5,2) NOT NULL,
  `descrizione_posizione` varchar(20) NOT NULL,
  `descrizione_tipologia` varchar(15) NOT NULL,
  `from` date NOT NULL,
  `to` date NOT NULL,
  PRIMARY KEY (`id_tariffa`),
  KEY `prezzo` (`prezzo`,`descrizione_posizione`,`descrizione_tipologia`,`from`,`to`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `documento_fiscale` (
  `id_documentoFiscale` int(5) NOT NULL AUTO_INCREMENT,
  `id_tipoDocumento` tinyint(1) NOT NULL,
  `data_documento` date DEFAULT NULL,
  `id_utente` bigint(6) NOT NULL,
  `id_camera` smallint(3) NOT NULL,
  `id_tariffa` int(3) NOT NULL,
  PRIMARY KEY (`id_documentoFiscale`),
  KEY `id_tipoDocumento` (`id_tipoDocumento`,`data_documento`,`id_utente`,`id_camera`,`id_tariffa`),
  KEY `id_tariffa` (`id_tariffa`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `prenotazioni` (
  `id_prenotazione` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `from` date NOT NULL,
  `to` date NOT NULL,
  `id_camera` smallint(2) NOT NULL,
  `id_utente` bigint(20) NOT NULL,
  `id_tariffa` int(3) NOT NULL,
  `pax` tinyint(1) NOT NULL,
  PRIMARY KEY (`id_prenotazione`),
  KEY `camera` (`id_camera`),
  KEY `idCliente` (`id_utente`),
  KEY `from` (`from`,`to`,`id_tariffa`),
  KEY `id_tariffa` (`id_tariffa`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `in_casa` (
  `id_prenotazione` bigint(20) unsigned NOT NULL,
  `id_camera` smallint(2) NOT NULL,
  `check_in` date NOT NULL DEFAULT current_timestamp(),
  `check_out` date NOT NULL DEFAULT current_timestamp(),
  `checked` tinyint(1) NOT NULL,
  `pax` tinyint(1) NOT NULL,
  KEY `check-in` (`check_in`),
  KEY `id_prenotazione` (`id_prenotazione`,`id_camera`),
  KEY `id_camera` (`id_camera`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `in_arrivo` (
  `id_prenotazione` bigint(20) NOT NULL,
  `cognome` varchar(20) NOT NULL,
  `nome` varchar(20) NOT NULL,
  `pax` tinyint(1) NOT NULL,
  `id_camera` tinyint(2) NOT NULL,
  `giorno_in` date NOT NULL,
  `giorno_out` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `partenze` (
  `id_prenotazione` bigint(20) NOT NULL,
  `cognome` varchar(20) NOT NULL,
  `nome` varchar(20) NOT NULL,
  `pax` tinyint(1) NOT NULL,
  `id_camera` tinyint(2) NOT NULL,
  `giorno_in` date NOT NULL,
  `giorno_out` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `home` (
  `id` int(11) NOT NULL,
  `id_camera` int(11) NOT NULL,
  `checked` int(11) NOT NULL,
  `pax` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `addebito` (
  `id_addebito` int(6) NOT NULL AUTO_INCREMENT,
  `id_camera` smallint(2) NOT NULL,
  PRIMARY KEY (`id_addebito`),
  KEY `id_camera` (`id_camera`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `tipo_addebito` (
  `id_tipoAddebito` int(4) NOT NULL,
  `reparto` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

SET FOREIGN_KEY_CHECKS = 1;
