DROP SCHEMA IF EXISTS `books_and_notes`; -- da eliminare prima di consegnare -- 

SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0;
SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0;
SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='ONLY_FULL_GROUP_BY,STRICT_TRANS_TABLES,NO_ZERO_IN_DATE,NO_ZERO_DATE,ERROR_FOR_DIVISION_BY_ZERO,NO_ENGINE_SUBSTITUTION';


CREATE SCHEMA IF NOT EXISTS `books_and_notes` DEFAULT CHARACTER SET utf8mb4;
USE `books_and_notes`;

CREATE TABLE IF NOT EXISTS `utente` (
    `idutente` INT NOT NULL AUTO_INCREMENT,
    `username` VARCHAR(50) NOT NULL UNIQUE,
    `email` VARCHAR(100) NOT NULL UNIQUE,
    `password` VARCHAR(255) NOT NULL,
    `nome` VARCHAR(45) NOT NULL,
    `cognome` VARCHAR(45) NOT NULL,
    `immagine` VARCHAR(100) NOT NULL DEFAULT 'default-profile.webp',
    `attivo` TINYINT NOT NULL DEFAULT 1,
    `universita` VARCHAR(100) NULL,
    `facolta` VARCHAR(100) NULL,
    `anno` TINYINT UNSIGNED NULL,
    PRIMARY KEY (`idutente`)
) ENGINE = InnoDB;


CREATE TABLE IF NOT EXISTS `categoria` (
    `idcategoria` INT NOT NULL AUTO_INCREMENT,
    `nomecategoria` VARCHAR(50) NOT NULL,
    PRIMARY KEY (`idcategoria`)
) ENGINE = InnoDB;


CREATE TABLE IF NOT EXISTS `oggetto` (
    `idoggetto` INT NOT NULL AUTO_INCREMENT,
    `tipo` ENUM('libro', 'appunti') NOT NULL,
    `titolo` VARCHAR(100) NOT NULL,
    `autore` VARCHAR(100) NULL,
    `descrizione` TEXT NULL,
    `immagine` VARCHAR(100) NOT NULL,
    `prezzo` DECIMAL(8,2) NOT NULL,
    `nuovo_prezzo` DECIMAL(8, 2) NULL,
    `dataInserimento` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `disponibile` TINYINT NOT NULL DEFAULT 1,
    `venditore` INT NOT NULL,
    PRIMARY KEY (`idoggetto`),
    INDEX `fk_oggetto_venditore_indx` (`venditore`),
    CONSTRAINT `fk_oggetto_venditore`
      FOREIGN KEY (`VENDITORE`) REFERENCES `utente` (`idutente`)
      ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE = InnoDB;


CREATE TABLE IF NOT EXISTS `oggetto_ha_categoria` (
    `oggetto` INT NOT NULL,
    `categoria` INT NOT NULL,
    PRIMARY KEY (`oggetto`, `categoria`),
    INDEX `fk_ohc_categoria_idx` (`categoria`),
    CONSTRAINT `fk_ohc_oggetto`
      FOREIGN KEY (`oggetto`) REFERENCES `oggetto` (`idoggetto`)
      ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT `fk_ohc_categoria`
      FOREIGN KEY (`categoria`) REFERENCES `categoria` (`idcategoria`)
      ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE = InnoDB;

CREATE TABLE IF NOT EXISTS `immagine_oggetto` (
    `idimmagine` INT NOT NULL AUTO_INCREMENT,
    `oggetto` INT NOT NULL,
    `percorso` VARCHAR(100) NOT NULL,
    `ordine` TINYINT UNSIGNED NOT NULL DEFAULT 0,
    PRIMARY KEY (`idimmagine`),
    INDEX `fk_immagine_oggetto_idx` (`oggetto`, `ordine`),
    CONSTRAINT `fk_immagine_oggetto`
      FOREIGN KEY (`oggetto`) REFERENCES `oggetto` (`idoggetto`)
      ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE = InnoDB;


CREATE TABLE IF NOT EXISTS `recensione` (
    `idrecensione` INT NOT NULL AUTO_INCREMENT,
    `oggetto` INT NOT NULL,
    `utente` INT NOT NULL,
    `voto` TINYINT NOT NULL,
    `testo` TINYTEXT NULL,
    PRIMARY KEY (`idrecensione`),
    UNIQUE INDEX `una_per_utente` (`oggetto`, `utente`),
    INDEX `fk_recensione_utente_idx` (`utente`),
    CONSTRAINT `check_voto` CHECK (`voto` BETWEEN 1 AND 5),
    CONSTRAINT `fk_recensione_oggetto`
      FOREIGN KEY (`oggetto`) REFERENCES `oggetto` (`idoggetto`)
      ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT `fk_recensione_utente`
      FOREIGN KEY (`utente`) REFERENCES `utente` (`idutente`)
      ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE = InnoDB;


CREATE TABLE IF NOT EXISTS `preferito` (
    `oggetto` INT NOT NULL,
    `utente` INT NOT NULL,
    PRIMARY KEY (`utente`, `oggetto`),
    INDEX `fk_preferito_oggetto_idx` (`oggetto`),
    CONSTRAINT `fk_preferito_oggetto`
      FOREIGN KEY (`oggetto`) REFERENCES `oggetto` (`idoggetto`)
      ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT `fk_preferito_utente`
      FOREIGN KEY (`utente`) REFERENCES `utente` (`idutente`)
      ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE = InnoDB;


CREATE TABLE IF NOT EXISTS `carrello` (
    `oggetto` INT NOT NULL,
    `utente` INT NOT NULL,
    `quantita` INT NOT NULL DEFAULT 1,
    PRIMARY KEY (`utente`, `oggetto`),
    INDEX `fk_carrello_oggetto_idx` (`oggetto`),
    CONSTRAINT `fk_carrello_oggetto`
      FOREIGN KEY (`oggetto`) REFERENCES `oggetto` (`idoggetto`)
      ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT `fk_carrello_utente`
      FOREIGN KEY (`utente`) REFERENCES `utente` (`idutente`)
      ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE = InnoDB;


CREATE TABLE IF NOT EXISTS `ordine` (
    `idordine` INT NOT NULL AUTO_INCREMENT,
    `acquirente` INT NOT NULL,
    `dataOrdine` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `indirizzo` VARCHAR(200) NOT NULL,
    `totale` DECIMAL(8,2) NOT NULL,
    PRIMARY KEY (`idordine`),
    INDEX `fk_ordine_acquirente_idx` (`acquirente`),
    CONSTRAINT `fk_ordine_acquirente`
      FOREIGN KEY (`acquirente`) REFERENCES `utente` (`idutente`)
      ON DELETE NO ACTION ON UPDATE CASCADE
) ENGINE = InnoDB;


CREATE TABLE IF NOT EXISTS `dettaglio_ordine` (
  `ordine` INT NOT NULL,
  `oggetto` INT NOT NULL,
  `prezzo` DECIMAL(8,2) NOT NULL,
  `quantita` INT NOT NULL DEFAULT 1,
  PRIMARY KEY (`ordine`, `oggetto`),
  INDEX `fk_dettaglio_oggetto_idx` (`oggetto`),
  CONSTRAINT `fk_dettaglio_ordine`
    FOREIGN KEY (`ordine`) REFERENCES `ordine` (`idordine`)
    ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_dettaglio_oggetto`
    FOREIGN KEY (`oggetto`) REFERENCES `oggetto` (`idoggetto`)
    ON DELETE NO ACTION ON UPDATE CASCADE
) ENGINE = InnoDB;

CREATE TABLE IF NOT EXISTS `chat` (
  `idchat`   CHAR(64) NOT NULL,
  `utente1`  INT NOT NULL,
  `utente2`  INT NOT NULL,
  `idOggetto` INT NOT NULL,
  `creataIl` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`idchat`),
  UNIQUE KEY `una_chat_per_oggetto` (`utente1`, `utente2`, `idOggetto`),
  INDEX `fk_chat_utente2_idx` (`utente2`),
  CONSTRAINT `fk_chat_utente1`
    FOREIGN KEY (`utente1`) REFERENCES `utente` (`idutente`)
    ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_chat_utente2`
    FOREIGN KEY (`utente2`) REFERENCES `utente` (`idutente`)
    ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE = InnoDB;

CREATE TABLE messaggio (
  idmessaggio BIGINT AUTO_INCREMENT PRIMARY KEY,
  chat        CHAR(64) NOT NULL,
  mittente    INT NOT NULL,
  testo       TEXT NOT NULL,
  inviatoIl   DATETIME(3) NOT NULL DEFAULT CURRENT_TIMESTAMP(3),
  INDEX chat_ordine (chat, idmessaggio),
  FOREIGN KEY (chat) REFERENCES chat(idchat) ON DELETE CASCADE,
  FOREIGN KEY (mittente) REFERENCES utente(idutente) ON DELETE CASCADE
) ENGINE = InnoDB;

SET SQL_MODE=@OLD_SQL_MODE;
SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS;
SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS;