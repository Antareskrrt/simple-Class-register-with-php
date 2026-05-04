-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Creato il: Mag 04, 2026 alle 09:57
-- Versione del server: 10.4.32-MariaDB
-- Versione PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `alunni_valutazioni`
--

-- --------------------------------------------------------

--
-- Struttura della tabella `citta`
--

CREATE TABLE `citta` (
  `id_citta` char(4) NOT NULL,
  `nome` varchar(50) NOT NULL,
  `cap` char(5) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dump dei dati per la tabella `citta`
--

INSERT INTO `citta` (`id_citta`, `nome`, `cap`) VALUES
('A449', 'Artena', '00031'),
('C390', 'Cave', '00033'),
('C858', 'Colleferro', '00034'),
('D945', 'Gavignano', '00030'),
('G699', 'genazzano', '00030'),
('I573', 'Segni', '00037'),
('L639', 'Valmontone', '00038');

-- --------------------------------------------------------

--
-- Struttura della tabella `materie`
--

CREATE TABLE `materie` (
  `codice` int(11) NOT NULL,
  `nome_materia` varchar(30) NOT NULL,
  `numero_ore` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dump dei dati per la tabella `materie`
--

INSERT INTO `materie` (`codice`, `nome_materia`, `numero_ore`) VALUES
(1, 'italiano', 5),
(2, 'storia', 4),
(3, 'informatica', 6),
(4, 'sistemi e reti', 4);

-- --------------------------------------------------------

--
-- Struttura della tabella `studenti`
--

CREATE TABLE `studenti` (
  `matricola` int(11) NOT NULL,
  `cognome` varchar(30) NOT NULL,
  `nome` varchar(30) NOT NULL,
  `indirizzo` varchar(50) DEFAULT NULL,
  `email` varchar(100) NOT NULL,
  `data_nascita` date NOT NULL,
  `id_citta` char(4) NOT NULL DEFAULT 'C858'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dump dei dati per la tabella `studenti`
--

INSERT INTO `studenti` (`matricola`, `cognome`, `nome`, `indirizzo`, `email`, `data_nascita`, `id_citta`) VALUES
(1, 'Alessi', 'Alessio', NULL, 'alessio.alessi@itiscannizzarocolleferro.it', '2007-01-01', 'I573'),
(2, 'Amadio', 'Cristian', NULL, 'cristian.amadio@itiscannizzarocolleferro.it', '2007-02-01', 'C858'),
(3, 'Ascenzi', 'Mattia', NULL, 'mattia.ascenzi@itiscannizzarocolleferro.it', '2007-05-01', 'I573'),
(4, 'Bieli', 'Francesco', NULL, 'francesco.bieli@itiscannizzarocolleferro.it', '2007-07-01', 'L639'),
(5, 'Bono', 'Nicolò', NULL, 'nicolo.bono@itiscannizzarocolleferro.it', '2007-01-01', 'C390'),
(6, 'Bulugu', 'Eduardo Andrei Valentino', NULL, 'eduardoandreivalentino.bulugu@itiscannizzarocolleferro.it', '2007-12-01', 'C858'),
(7, 'Campulla', 'Leonardo', NULL, 'leonardo.campulla@itiscannizzarocolleferro.it', '2009-06-13', 'C858'),
(8, 'Chima', 'Samuele', NULL, 'samuele.chima@itiscannizzarocolleferro.it', '2008-05-13', 'C858'),
(9, 'Ciafrei', 'Daniele', NULL, 'daniele.ciafrei@itiscannizzarocolleferro.it', '2008-06-13', 'C390'),
(10, 'Colaiacomo', 'Matteo', NULL, 'matteo.colaiacomo2205@itiscannizzarocolleferro.it', '2007-06-16', 'C858'),
(11, 'Corsi', 'Lorenzo', NULL, 'lorenzo.corsi@itiscannizzarocolleferro.it', '2007-06-13', 'C858'),
(12, 'De Paolis', 'Giacomo', NULL, 'giacomo.depaoli@itiscannizzarocolleferro.it', '2008-07-13', 'A449'),
(13, 'Ediare', 'Carina Izehiuwa', NULL, 'carinaizehiuwa.ediare@itiscannizzarocolleferro.it', '2008-07-13', 'A449'),
(14, 'Fagnani', 'Marco', NULL, 'marco.fagnani@itiscannizzarocolleferro.it', '2008-07-13', 'L639'),
(15, 'Fiorellini', 'Dario', NULL, 'dario.fiorellini@itiscannizzarocolleferro.it', '2008-07-13', 'A449'),
(16, 'Graziani', 'Davide', NULL, 'davide.graziani@itiscannizzarocolleferro.it', '2008-07-13', 'A449'),
(17, 'Iannone', 'Matteo', NULL, 'matteo.iannone@itiscannizzarocolleferro.it', '2008-07-13', 'A449'),
(18, 'Iftimia', 'Marco Fiorello', NULL, 'marcofiorello.iftimia@itiscannizzarocolleferro.it', '2008-07-13', 'A449'),
(19, 'Mingarelli', 'Emanuele', NULL, 'emanuele.mingarelli@itiscannizzarocolleferro.it', '2008-07-13', 'A449'),
(20, 'Pompa', 'Vincenzo', NULL, 'vincenzo.pompa@itiscannizzarocolleferro.it', '2008-07-13', 'D945'),
(21, 'Pratesi', 'Giordano', NULL, 'giordano.pratesi@itiscannizzarocolleferro.it', '2008-07-13', 'C390'),
(22, 'Priori', 'Francesco', NULL, 'francesco.priori@itiscannizzarocolleferro.it', '2007-05-01', 'I573'),
(23, 'Rosciani', 'Edoardo', NULL, 'edoardo.rosciani@itiscannizzarocolleferro.it', '2007-05-01', 'I573'),
(24, 'Sarao', 'Tommaso', NULL, 'tommaso.sarao@itiscannizzarocolleferro.it', '2007-05-01', 'I573'),
(25, 'Sinibaldi', 'Vanessa', NULL, 'vanessa.sinibaldi@itiscannizzarocolleferro.it', '2009-06-13', 'C858'),
(26, 'Starnino', 'Silvano', NULL, 'silvano.starnino@itiscannizzarocolleferro.it', '2009-06-13', 'C390');

-- --------------------------------------------------------

--
-- Struttura della tabella `valutazioni`
--

CREATE TABLE `valutazioni` (
  `data` date NOT NULL,
  `matricola` int(11) NOT NULL,
  `codice` int(11) NOT NULL,
  `tipo_prova` enum('scritto','orale','pratico','grafico') NOT NULL,
  `voto` decimal(4,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dump dei dati per la tabella `valutazioni`
--

INSERT INTO `valutazioni` (`data`, `matricola`, `codice`, `tipo_prova`, `voto`) VALUES
('2025-12-01', 1, 1, 'scritto', 4.00),
('2025-10-12', 1, 3, 'orale', 8.50),
('2025-12-12', 1, 3, 'scritto', 6.00),
('2025-12-02', 2, 1, 'scritto', 4.00),
('2025-10-12', 2, 3, 'orale', 4.00),
('2025-12-12', 2, 3, 'scritto', 9.00),
('2025-12-02', 3, 1, 'scritto', 6.50),
('2025-12-12', 3, 3, 'scritto', 7.00),
('2025-12-02', 4, 1, 'scritto', 7.00),
('2025-10-12', 4, 3, 'orale', 5.50),
('2025-12-12', 4, 3, 'scritto', 4.00),
('2025-12-02', 5, 1, 'scritto', 8.00),
('2025-10-12', 5, 3, 'orale', 7.00),
('2025-10-15', 5, 3, 'orale', 7.00),
('2025-12-12', 5, 3, 'scritto', 3.00),
('2025-10-12', 6, 1, 'orale', 6.00),
('2025-12-02', 6, 1, 'scritto', 5.50),
('2025-10-12', 6, 3, 'orale', 6.00),
('2025-12-12', 6, 3, 'scritto', 5.50),
('2025-10-12', 7, 1, 'orale', 9.00),
('2025-12-02', 7, 1, 'scritto', 7.00),
('2025-10-12', 7, 3, 'orale', 9.00),
('2025-12-12', 7, 3, 'scritto', 7.00);

--
-- Indici per le tabelle scaricate
--

--
-- Indici per le tabelle `citta`
--
ALTER TABLE `citta`
  ADD PRIMARY KEY (`id_citta`);

--
-- Indici per le tabelle `materie`
--
ALTER TABLE `materie`
  ADD PRIMARY KEY (`codice`);

--
-- Indici per le tabelle `studenti`
--
ALTER TABLE `studenti`
  ADD PRIMARY KEY (`matricola`),
  ADD UNIQUE KEY `email` (`email`),
  ADD KEY `id_citta` (`id_citta`);

--
-- Indici per le tabelle `valutazioni`
--
ALTER TABLE `valutazioni`
  ADD PRIMARY KEY (`matricola`,`codice`,`data`),
  ADD KEY `codice` (`codice`);

--
-- AUTO_INCREMENT per le tabelle scaricate
--

--
-- AUTO_INCREMENT per la tabella `materie`
--
ALTER TABLE `materie`
  MODIFY `codice` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT per la tabella `studenti`
--
ALTER TABLE `studenti`
  MODIFY `matricola` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=28;

--
-- Limiti per le tabelle scaricate
--

--
-- Limiti per la tabella `valutazioni`
--
ALTER TABLE `valutazioni`
  ADD CONSTRAINT `valutazioni_ibfk_1` FOREIGN KEY (`matricola`) REFERENCES `studenti` (`matricola`),
  ADD CONSTRAINT `valutazioni_ibfk_2` FOREIGN KEY (`codice`) REFERENCES `materie` (`codice`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
