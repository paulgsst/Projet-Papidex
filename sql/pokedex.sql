CREATE TABLE `pokedex` (
  `numero` int(10) UNSIGNED NOT NULL,
  `nom` varchar(100) NOT NULL,
  `type1` varchar(50) NOT NULL,
  `type2` varchar(50) DEFAULT NULL,
  `image` varchar(255) NOT NULL,
  `taille` double NOT NULL,
  `poids` double NOT NULL,
  `pv` int(10) UNSIGNED NOT NULL,
  `attaque` int(10) UNSIGNED NOT NULL,
  `defense` int(10) UNSIGNED NOT NULL,
  PRIMARY KEY (`numero`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `pokedex` (`numero`, `nom`, `type1`, `type2`, `image`, `taille`, `poids`, `pv`, `attaque`, `defense`) VALUES
(133, 'Évoli', 'Normal', NULL, 'images/evoli.png', 0.3, 6.5, 60, 55, 50),
(382, 'Kyogre', 'Eau', NULL, 'images/kyogre.png', 4.5, 352, 100, 100, 90),
(383, 'Groudon', 'Sol', NULL, 'images/groudon.png', 3.5, 950, 100, 150, 140),
(384, 'Rayquaza', 'Dragon', 'Vol', 'images/rayquaza.png', 7, 206.5, 105, 150, 90),
(386, 'Deoxys Forme Normale', 'Psy', NULL, 'images/deoxys.png', 1.7, 60.8, 50, 150, 50),
(445, 'Carchacrok', 'Dragon', 'Sol', 'images/garchomp.png', 1.9, 95, 108, 130, 95),
(612, 'Tranchodon', 'Dragon', NULL, 'images/haxorus.png', 1.8, 105.5, 76, 147, 90),
(643, 'Reshiram', 'Dragon', 'Feu', 'images/reshiram.png', 3.2, 330, 100, 120, 100),
(644, 'Zekrom', 'Dragon', 'Electrik', 'images/zekrom.png', 2.9, 345, 100, 150, 120),
(646, 'Kyurem', 'Dragon', 'Glace', 'images/kyurem.png', 3, 325, 125, 130, 90),
(6767, 'Raimundonstre', 'Psy', 'Roche', 'images/monpokepref.png', 1.82, 64.67, 50, 150, 140),
(6768, 'Razor', 'Acier', 'Electrik', 'images/razor.png', 1.77, 63, 150, 130, 160),
(6769, 'Lamolix', 'Tenebres', 'Insecte', 'images/lamolix.png', 1.83, 72, 100, 200, 60);