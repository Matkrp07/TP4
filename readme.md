# Helpdesk – Gestion des tickets

## 1. Présentation du projet

Projet réalisé dans le cadre du TP PHP orienté.

L'objectif est de développer un système simple de gestion de tickets informatiques, en utilisant la programmation orientée objet et une architecture organisée en plusieurs couches.

## 2. Prérequis techniques

- PHP 8.0 minimum
- PHP CLI pour lancer le projet
- Un éditeur de code (VS Code par exemple)

## 3. Structure du projet

```text
helpdesk/
├── src/
│   ├── Entities/
│   ├── Repositories/
│   ├── Services/
│   ├── Controllers/
│   └── Exceptions/
├── public/
│   └── index.php
├── tests/
│   ├── TicketServiceTest.php
│   └── TicketControllerTest.php
├── composer.json
└── README.md
```

## 4. Installation

Récupérer le projet, puis ouvrir un terminal à la racine du dossier `helpdesk`.

Aucune dépendance externe n'est nécessaire pour lancer la version actuelle.

## 5. Lancement

Exécuter la commande suivante :

```bash
php public/index.php
```

## 6. Fonctionnalités disponibles

- Création de tickets
- Affichage de la liste des tickets
- Consultation d'un ticket
- Fermeture d'un ticket
- Suppression d'un ticket depuis le service
- Vérification des erreurs et des règles métier

## 7. Tests réalisés

Les tests vérifient notamment :
- La création et l'enregistrement des tickets.
- Le refus d'un titre vide.
- La fermeture d'un ticket.
- Le refus d'une deuxième fermeture.
- La gestion des tickets inexistants.
- Le fonctionnement du contrôleur.

Pour lancer les tests :

```bash
php -d zend.assertions=1 -d assert.exception=1 tests/TicketServiceTest.php

php -d zend.assertions=1 -d assert.exception=1 tests/TicketControllerTest.php
```

## 8. Limites connues

Les tickets sont actuellement stockés en mémoire. Ils sont donc perdus lorsque le programme s'arrête.

Il n'y a pas encore d'interface graphique ni de base de données. Le projet fonctionne principalement avec des scripts PHP exécutés dans le terminal.