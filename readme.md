# Helpdesk – TP Jour 4

## 1. Prérequis
- PHP 8.4
- MySQL 8.0
- WAMP et Apache

## 2. Extensions PHP
- PDO
- pdo_mysql

## 3. Base de données
Créer la base `helpdesk` dans phpMyAdmin et importer `schema.sql`.

## 4. Variables d'environnement
- `DB_HOST=localhost`
- `DB_NAME=helpdesk`
- `DB_USER=root`
- `DB_PASS=`

## 5. Lancement
Démarrer WAMP puis ouvrir :
`http://localhost/helpdesktp4/TP4/public/login.php`

## 6. Utilisateur de test
- Email : `jean.test@helpdesk.local`
- Mot de passe : `MotDePasseTest123!`

## 7. Fonctionnalités
- Authentification et déconnexion.
- Gestion des tickets (CRUD).
- Gestion des sessions.
- Protection CSRF.
- Requêtes préparées et validation des données.
- Contrôle des accès.

## 8. Tests réalisés
- Connexion à MySQL.
- CRUD des tickets.
- Authentification.
- Protection des pages privées.
- Déconnexion.
- Test d'apostrophe dans un titre.

## 9. Fonctionnalités non terminées
- Affectation des tickets aux techniciens.
- Gestion avancée des permissions.
- Automatisation des tests de sécurité.