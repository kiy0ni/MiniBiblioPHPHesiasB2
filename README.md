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

| Méthode | Route | Fonction | Réponse |
|---|---|---|---|
| GET | `/api/livres` | Liste des livres | 200 |
| GET | `/api/livres/{id}` | Détail d'un livre | 200 ou 404 |
| POST | `/api/livres` | Créer un livre | 201 ou 400 |
| PUT | `/api/livres/{id}` | Modifier un livre | 200, 400 ou 404 |
| DELETE | `/api/livres/{id}` | Supprimer un livre | 204 ou 404 |

Les requêtes de test sont dans la collection Bruno du dossier `bruno/`.

### Exemple d'utilisation : créer un livre

Requête :

```http
POST /api/livres
Content-Type: application/json

{
    "titre": "Stupeur et Tremblements",
    "auteur": "Amélie Nothomb",
    "annee": 1999,
    "categorie": 1
}
```

Réponse (`201 Created`) :

```json
{
    "id": 1,
    "titre": "Stupeur et Tremblements",
    "auteur": "Amélie Nothomb",
    "annee": 1999,
    "resume": null,
    "categorie": "Roman"
}
```

### Exemple d'utilisation : liste des livres

Requête :

```http
GET /api/livres
```

Réponse (`200 OK`) :

```json
[
    {
        "id": 1,
        "titre": "Stupeur et Tremblements",
        "auteur": "Amélie Nothomb",
        "annee": 1999,
        "resume": null,
        "categorie": "Roman"
    }
]
```

### Exemple d'utilisation : détail d'un livre

Requête :

```http
GET /api/livres/1
```

Réponse (`200 OK`) :

```json
{
    "id": 1,
    "titre": "Stupeur et Tremblements",
    "auteur": "Amélie Nothomb",
    "annee": 1999,
    "resume": null,
    "categorie": "Roman"
}
```

### Exemple d'utilisation : modifier un livre

Requête :

```http
PUT /api/livres/1
Content-Type: application/json

{
    "titre": "Stupeur et Tremblements",
    "auteur": "Amélie Nothomb",
    "annee": 1999,
    "resume": "Inspiré de l'expérience vécue par l'autrice au Japon au début des années 1990",
    "categorie": 1
}
```

Réponse (`200 OK`) :

```json
{
    "id": 1,
    "titre": "Stupeur et Tremblements",
    "auteur": "Amélie Nothomb",
    "annee": 1999,
    "resume": "Inspiré de l'expérience vécue par l'autrice au Japon au début des années 1990",
    "categorie": "Roman"
}
```

### Exemple d'utilisation : supprimer un livre

Requête :

```http
DELETE /api/livres/1
```

Réponse : `204 No Content`, sans contenu.

### Erreurs

Livre inexistant (`404 Not Found`) :

```json
{
    "erreur": "Le livre n'existe pas"
}
```

Données invalides (`400 Bad Request`) :

```json
{
    "erreur": "Données pas valide"
}
```
