# Portfolio

Site portfolio personnel développé avec **Laravel** et **Livewire**. Il présente mes projets, mes compétences et mon parcours, et propose un formulaire de contact qui m'envoie les messages par email.

## Fonctionnalités

- Présentation des projets (filtrage par catégorie, projets mis en avant)
- Section compétences avec niveaux de maîtrise
- Section parcours (formations, stages, expériences)
- Formulaire de contact : message enregistré en base et envoyé par email
- Administration des projets, compétences et parcours, réservée à l'environnement local (`APP_ENV=local`)

## Stack technique

- PHP 8.4, Laravel 13, Livewire 4
- Tailwind CSS 4 et Vite
- Resend (`resend/resend-laravel`) disponible pour l'envoi d'emails
- Base de données : SQLite en local, PostgreSQL (Supabase) en production
- Docker (Nginx + PHP-FPM) pour le déploiement

## Prérequis

- PHP 8.4 et Composer
- Node.js et npm

## Installation locale

```bash
composer setup
```

Cette commande installe les dépendances, crée le fichier `.env` à partir de `.env.example`, génère la clé d'application, lance les migrations puis compile les assets.

Pour remplir le portfolio avec le contenu de départ :

```bash
php artisan db:seed --class=ProjectSeeder
php artisan db:seed --class=SkillSeeder
php artisan db:seed --class=JourneySeeder
```

## Utilisation

```bash
composer dev      # serveur de développement
npm run build     # compilation des assets pour la production
composer test     # tests
```

## Déploiement (Render + Supabase)

L'application se déploie avec le `Dockerfile` du dépôt sur un Web Service Render de type **Docker**. La base de données est un projet **Supabase** (PostgreSQL).

Au démarrage, `docker/entrypoint.sh` exécute les migrations, charge les seeders (projets, compétences, parcours) et active les caches de production. Le port d'écoute est adapté automatiquement à la variable `PORT` fournie par Render.

### Variables d'environnement à définir sur Render

| Variable | Rôle |
|---|---|
| `APP_NAME`, `APP_ENV=production`, `APP_DEBUG=false` | Configuration de l'application |
| `APP_KEY` | Clé de chiffrement Laravel (`php artisan key:generate --show`) |
| `APP_URL` | URL publique du service |
| `DB_CONNECTION=pgsql` | Utilise PostgreSQL |
| `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD` | Identifiants du **Session pooler** Supabase (port `5432`) |
| `DB_SSLMODE=require` | Connexion SSL obligatoire |
| `SESSION_DRIVER`, `CACHE_STORE`, `QUEUE_CONNECTION` | `database` |
| `MAIL_MAILER`, `MAIL_HOST`, `MAIL_PORT`, `MAIL_USERNAME`, `MAIL_PASSWORD`, `MAIL_ENCRYPTION`, `MAIL_FROM_ADDRESS`, `MAIL_FROM_NAME` | Envoi des emails du formulaire de contact |

> Ne jamais publier de valeurs secrètes (mot de passe de base, mot de passe d'application Gmail, `APP_KEY`) dans le dépôt : elles se saisissent uniquement dans l'interface Render.

## Structure du projet

```
app/            Contrôleurs, modèles, composants Livewire, mails, middleware
config/         Configuration Laravel
database/       Migrations et seeders
docker/         Configuration Nginx et script d'entrée du conteneur
public/         Point d'entrée web et assets compilés
resources/      Vues Blade, CSS et JavaScript
routes/         Routes web
tests/          Tests automatisés
Dockerfile      Image de production
```
