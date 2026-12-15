# WatsonFony

## Prérequis

- PHP 8.2+ (extensions `pdo_sqlite`, `ctype`, `iconv`)
- [Composer](https://getcomposer.org/)
- [Symfony CLI](https://symfony.com/download) (optionnel, pour le serveur local)

## Installation

```bash
git clone <url-du-repo>
cd UEL313-Groupe7-S4/WatsonFony

composer install
php bin/console doctrine:migrations:migrate -n
```

La base de données est en SQLite (`var/data_dev.db`), rien d'autre à configurer.

## Lancer le projet

```bash
symfony serve
```

Ou sans la Symfony CLI :

```bash
php -S localhost:8000 -t public
```

Puis ouvrir http://localhost:8000
