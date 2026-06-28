# Projet QCM - Application web de generation de QCM

## Description

Application web permettant a un utilisateur de s'inscrire, se connecter, repondre
a un QCM de 10 questions tirees aleatoirement, voir sa note sur 20, consulter le
detail des erreurs et son historique. Un administrateur peut gerer les utilisateurs
et les questions.

## Technologies utilisees

- HTML5 / CSS3
- PHP (sans framework, en PDO pour la base de donnees)
- MySQL / MariaDB

## Installation

1. Demarrer un serveur local avec PHP + MySQL (WampServer, XAMPP, Laragon...)
2. Creer la base de donnees en important le fichier `qcm.sql` dans phpMyAdmin
   (onglet "Importer" -> choisir le fichier -> Executer)
3. Verifier les infos de connexion dans `config.php` (host, dbname, user, pass)
4. Placer le dossier du projet dans le repertoire web (ex: `www/` ou `htdocs/`)
5. Ouvrir `http://localhost/qcm-site/index.php` dans le navigateur

## Comptes de test (deja presents dans la base)

- Utilisateur normal : elise@gmail.com / mdp : elise
- Administrateur : fred@gmail.com / mdp : fred

## Liste des fichiers

- `config.php` : connexion a la base de donnees
- `session.php` : gestion de la session (connecte / admin)
- `inscription.php` : creation de compte
- `connexion.php` : connexion
- `deconnexion.php` : deconnexion
- `index.php` : page d'accueil
- `qcm.php` : passage du QCM (tirage des questions, anti-triche, validation)
- `resultats.php` : affichage de la note et du detail des reponses
- `historique.php` : historique des tentatives et moyenne
- `admin.php` : interface d'administration (utilisateurs + questions)
- `style.css` : feuille de style du site

## Fonctionnalites anti-triche mises en place

- Passage en plein ecran obligatoire au lancement du QCM
- Si l'utilisateur quitte le plein ecran : message d'avertissement, possibilite
  d'annuler la tentative
- Detection de changement d'onglet (alerte affichee)
- Clic droit et copier/coller desactives pendant le QCM
- Limite de temps de 10 minutes (le QCM se valide automatiquement a la fin du chrono)

## Remarques

- Les mots de passe sont stockes hashes avec `password_hash()` / verifies avec
  `password_verify()`.
- Toutes les requetes SQL utilisent des requetes preparees (PDO) pour eviter
  les injections SQL.
- Un compte bloque par l'administrateur ne peut plus se connecter.
