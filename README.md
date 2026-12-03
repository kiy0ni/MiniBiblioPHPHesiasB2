# MiniBiblio

Petite application Symfony 7 de gestion de livres : pages web (Twig) et API REST (JSON).

## Installation

Prérequis : PHP 8.2 ou plus récent (avec l'extension `pdo_sqlite`), Composer et la [CLI Symfony](https://symfony.com/download).

```bash
composer install
php bin/console doctrine:migrations:migrate
symfony serve
```

La base est un fichier SQLite, créé dans `var/` : il n'y a pas de serveur de base de données à installer.

## API

<!-- À compléter : liste des routes, avec un exemple de requête et de réponse -->
