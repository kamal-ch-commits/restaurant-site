# Restaurant Manager — Laravel & React

Plateforme web complete de gestion de restaurant avec:

- `backend/` : API Laravel 12 + Sanctum + MySQL
- `frontend/` : SPA React + Vite + React Router + Axios

## Découvrir le projet

Une application full-stack qui relie la salle, la cuisine et le stock. Le backend expose une API REST ; le frontend React fournit les écrans adaptés aux différents rôles.

### Parcours de démonstration locale

1. Se connecter avec un compte de démonstration.
2. Créer une réservation et consulter les tables disponibles.
3. Créer une commande et l'envoyer en cuisine.
4. Faire progresser son statut avec le compte cuisine.
5. Enregistrer son paiement et consulter les mouvements de stock.

Utiliser uniquement des données fictives pour ce parcours.

## 1. Analyse fonctionnelle

### Resume du besoin

L'application gere l'exploitation complete d'un grand restaurant: utilisateurs, droits d'acces, tables, reservations, menu, commandes, cuisine, paiements, stock et indicateurs d'activite.

### Acteurs

- Administrateur
- Receptionniste / caissier
- Serveur
- Personnel de cuisine
- Responsable du stock

### Fonctionnalites principales

- Authentification securisee par token Sanctum
- Gestion des roles et permissions
- Gestion des utilisateurs
- Gestion des tables et de leur statut
- Gestion des reservations avec prevention des conflits
- Gestion du menu, des categories et des recettes ingredients
- Gestion des commandes liees aux tables
- Workflow cuisine avec progression des statuts
- Paiement des commandes et verrouillage apres encaissement
- Gestion du stock, mouvements et alertes de seuil
- Tableau de bord statistique quotidien

### Regles de gestion

- Une table ne peut pas etre reservee deux fois sur le meme creneau
- Une commande doit toujours etre liee a une table
- Une commande peut etre rattachee a une reservation
- Une commande envoyee en cuisine deduit le stock
- Une commande payee ne peut plus etre modifiee
- Une table occupee ne doit pas apparaitre libre
- Un plat peut utiliser plusieurs ingredients

### Cas d'utilisation principaux

- Un receptionniste enregistre une reservation et affecte une table disponible
- Un serveur cree une commande sur une table et ajoute plusieurs plats
- La cuisine fait progresser une commande de `pending` a `served`
- Le caissier encaisse une commande et la fige
- Le responsable stock ajuste les quantites et surveille les alertes
- L'administrateur pilote le tableau de bord et gere les acces

## 2. Modules applicatifs

- Auth & RBAC
- Users & Roles
- Tables & Reservations
- Categories & Menu
- Orders & Kitchen Workflow
- Payments
- Inventory & Stock Movements
- Dashboard & KPIs

## 3. Base de donnees

### Entites principales

- `roles`
- `users`
- `clients`
- `restaurant_tables`
- `reservations`
- `categories`
- `menu_items`
- `menu_item_ingredients`
- `orders`
- `order_items`
- `payments`
- `ingredients`
- `stock_movements`

### Relations

- `roles` 1-n `users`
- `clients` 1-n `reservations`
- `restaurant_tables` 1-n `reservations`
- `restaurant_tables` 1-n `orders`
- `reservations` 1-n `orders`
- `categories` 1-n `menu_items`
- `menu_items` n-n `ingredients` via `menu_item_ingredients`
- `orders` 1-n `order_items`
- `orders` 1-1 `payments`
- `orders` 1-n `stock_movements`

## 4. Structure technique

### Backend Laravel

- `app/Models` : entites metier et relations Eloquent
- `app/Http/Controllers/Api` : endpoints REST
- `app/Http/Requests` : validations
- `app/Http/Resources` : serialization JSON
- `app/Http/Middleware` : permissions
- `app/Services` : logique metier
- `database/migrations` : schema relationnel
- `database/seeders` : donnees de demo
- `tests/Feature` : scenarios critiques

### Frontend React

- `src/context` : session et auth
- `src/layouts` : shell applicatif
- `src/components` : UI reutilisable
- `src/pages` : pages metier
- `src/services` : client Axios

## 5. Installation

### Prerequis

- PHP 8.2+
- Composer 2+
- MySQL 8+
- Node.js 22.12+

### Backend

```bash
cd backend
composer install
cp .env.example .env
php artisan key:generate
```

Sous Windows, remplacer `cp` par `copy`.

Configurer ensuite la connexion MySQL dans `backend/.env`, puis lancer:

```bash
php artisan migrate --seed
php artisan serve
```

### Frontend

```bash
cd frontend
npm ci
npm run dev
```

## 6. Commandes utiles

### Backend

```bash
php artisan serve
php artisan migrate --seed
php artisan test
```

### Frontend

```bash
npm run dev
npm run build
```

## 7. Roles

- `Administrateur` : acces total
- `Receptionniste / Caissier` : reservations, commandes, paiements
- `Serveur` : consultation tables/menu/reservations et gestion des commandes
- `Personnel de cuisine` : file cuisine et statuts
- `Responsable du stock` : ingredients, mouvements et alertes

## 8. Identifiants de test

Comptes réservés à la démonstration locale ; remplacer leurs mots de passe avant toute mise en ligne.

Mot de passe commun: `password`

- `admin@restaurant.test`
- `cashier@restaurant.test`
- `waiter@restaurant.test`
- `kitchen@restaurant.test`
- `stock@restaurant.test`

## 9. Resume des routes API

### Auth

- `POST /api/login`
- `GET /api/me`
- `POST /api/logout`

### Dashboard

- `GET /api/dashboard`

### Administration

- `GET /api/roles`
- `GET|POST|PUT|DELETE /api/users`

### Salle & reservations

- `GET|POST|PUT|DELETE /api/tables`
- `GET /api/reservations/available-tables`
- `GET|POST|PUT|DELETE /api/reservations`

### Catalogue

- `GET|POST|PUT|DELETE /api/categories`
- `GET|POST|PUT|DELETE /api/menu-items`

### Commandes & cuisine

- `GET|POST|PUT|DELETE /api/orders`
- `POST /api/orders/{order}/submit`
- `GET /api/kitchen/orders`
- `PATCH /api/kitchen/orders/{order}/status`

### Paiements

- `GET /api/payments`
- `POST /api/orders/{order}/payments`

### Stock

- `GET|POST|PUT|DELETE /api/ingredients`
- `POST /api/ingredients/{ingredient}/adjust`

## 10. Verification

- Tests backend : `cd backend && php artisan test` — authentification, réservations et commandes.
- Compilation frontend : `cd frontend && npm run build`.

Les résultats des exécutions automatisées sont disponibles dans l'onglet Actions du dépôt.
