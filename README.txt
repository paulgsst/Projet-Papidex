1. PLACER LE PROJET DANS XAMPP
------------------------------
Copier le dossier du projet dans le répertoire "htdocs" de XAMPP :

  Windows : C:\xampp\htdocs\Projet-Pokedex\

2. DÉMARRER APACHE ET MYSQL
---------------------------
  1. Ouvrir le XAMPP Control Panel
  2. Cliquer sur "Start" en face de "Apache".
  3. Cliquer sur "Start" en face de "MySQL".
  4. Les deux modules doivent s'afficher en vert.

Si un module ne démarre pas, un autre programme utilise sans doute le
même port (80/443 pour Apache, 3306 pour MySQL). Fermer ce programme ou
changer le port via le bouton "Config" du module.


3. CRÉER LA BASE ET IMPORTER LE SQL
-----------------------------------
  1. Ouvrir phpMyAdmin : http://localhost/phpmyadmin
  2. Cliquer sur "Nouvelle base de données".
  3. Nom : pokedex
     Interclassement : utf8mb4_general_ci
     puis cliquer sur "Créer".
  4. Cliquer sur la base "pokedex" dans la colonne de gauche.
  5. Cliquer sur l'onglet SQL puis copier le contenu du fichier "sql\pokedex.sql"
  6. Cliquer sur "Executer" en bas de page.

4. ACCÉDER AU PROJET
--------------------
Dans le navigateur, avec Apache démarré :

  http://localhost/Projet-Papidex/