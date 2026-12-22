# Gestion des emplois du temps universitaires

Application web de planification universitaire permettant de structurer les horaires de cours et les ressources pédagogiques.

## Fonctionnalités
- Gestion des spécialités, enseignants et matières.
- Création et gestion des emplois du temps et des séances.
- Consultation des horaires et espace enseignant.
- Gestion des messages de contact.

## Technologies
PHP 8.1+ · Laravel 10 · MySQL · Blade · Vite.

## Installation locale
Prérequis : PHP, Composer, Node.js/npm et MySQL.

```bash
git clone https://github.com/ahmedtaleb62/university-schedule-management.git
cd university-schedule-management
composer install
cp .env.example .env
php artisan key:generate
npm install
npm run build
```

Configurer la connexion à une base MySQL de développement dans `.env`, examiner les migrations puis exécuter :

```bash
php artisan migrate
php artisan serve
```

## Structure
- `app/` : modèles, contrôleurs et logique applicative.
- `routes/` : routes de l’application.
- `resources/` : vues et ressources frontend.
- `database/` : migrations et données de développement.

Vérifier la configuration et les parcours applicatifs dans votre environnement avant un déploiement.
