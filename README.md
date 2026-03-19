# 📦 Stock App MVP (Frontend & Backend)

Bienvenue dans le repository de **Stock App**, une application moderne de gestion de stock avec un frontend en Vue.js et un backend en Laravel. 🚀

## 🏗️ Architecture du Projet

Ce dépôt est un **monorepo** contenant à la fois le code côté client (Frontend) et le code côté serveur (Backend) :

- 📁 `stock-app-frontend/` : Application Vue.js (Interface Utilisateur)
- 📁 `stock-app-backend/` : API Laravel (Logique Serveur & Base de données)

## 🚀 Fonctionnalités Principales (MVP)

- Gestion des produits (CRUD)
- Gestion des ventes
- API RESTful robuste
- Interface utilisateur réactive (Vue.js)

## 💻 Installation en Local

### 1. Cloner le repository

```bash
git clone https://github.com/CLAUDE228/stock-app.git
cd stock-app
```

### 2. Lancer le Backend (Laravel)

```bash
cd stock-app-backend
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

L'API sera disponible sur `http://localhost:8000`

### 3. Lancer le Frontend (Vue.js)

```bash
# Dans un nouveau terminal, depuis la racine du projet
cd stock-app-frontend
npm install
npm run dev
```

L'application Vue sera disponible sur `http://localhost:5173` (ou similaire, selon l'affichage du terminal).

## 🧑‍💻 Technologies Utilisées

- **Frontend** : Vue.js, Vite
- **Backend** : Laravel PHP, MySQL
- **Outils** : Git, GitHub, Composer, NPM

## 🛠️ À Propos de l'Auteur

Créé par [@CLAUDE228](https://github.com/CLAUDE228) 💼🔥
