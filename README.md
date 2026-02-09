# My Cinema

Application web de gestion de cinéma (back-office).

## Prérequis

- PHP 8.3 ou supérieur
- MySQL
- Serveur web (Apache, Nginx, ou serveur PHP intégré)

## Installation

### 1. Installer MySQL (macOS avec Homebrew)

```bash
# Installer MySQL
brew install mysql

# Démarrer le service MySQL
brew services start mysql

# Sécuriser l'installation
mysql_secure_installation
```

Lors de `mysql_secure_installation` :
- Définir un mot de passe pour `root`
- Répondre `Y` (Yes) aux autres questions

### 2. Vérifier l'installation MySQL

```bash
mysql --version
mysql -u root -p
```

Entrer le mot de passe défini précédemment, puis taper `EXIT;` pour quitter.

### 3. Cloner le projet

```bash
git clone git@github.com:EpitechWebAcademiePromo2027/W-WEB-102-LIL-1-1-my_cinema-18.git
cd mycinema
```

### 4. Structure du projet

```
my-cinema/
├── backend/
│   ├── config/
│   ├── controllers/
│   ├── models/
│   ├── repositories/
│   ├── services/
│   └── index.php
├── frontend/
│   ├── css/
│   ├── js/
│   └── *.html
└── script.sql
```

## Lancement du projet

### Avec PHP Server (VSCode)

1. Installer l'extension "PHP Server" dans VSCode
2. Ouvrir le projet dans VSCode
3. Clic droit sur `backend/index.php` → "PHP Server: Serve project"
4. Clic droit sur `frontend/index.html` → "PHP Server: Serve project"

Ou lancer manuellement :

**Backend** :
- Clic droit sur `backend/index.php`
- "PHP Server: Serve project"
- Noter l'URL (ex: `http://localhost:8000`)

**Frontend** :
- Clic droit sur `frontend/index.html`
- "PHP Server: Serve project"
- Accéder à l'URL affichée (ex: `http://localhost:8001`)

### Alternative : Serveur PHP intégré

```bash
# Backend (terminal 1)
cd backend
php -S localhost:8000

# Frontend (terminal 2)
cd frontend
php -S localhost:8001
```

Accéder à : `http://localhost:8001`

## Fonctionnalités

### Films
- Créer, modifier, supprimer des films
- Protection : suppression impossible si séances associées

### Salles
- Créer, modifier des salles
- Soft delete (désactivation)
- Réactivation possible
- Protection : désactivation impossible si séances futures

### Séances
- Créer, modifier, supprimer des séances
- Détection automatique des conflits d'horaire
- Prise en compte de la durée des films

## Architecture

### Backend (PHP)
- MVC + Repository Pattern + Services
- Point d'entrée unique : `index.php`
- Controllers : gestion des actions
- Repositories : requêtes SQL
- Services : logique métier complexe
- Models : structure des données

### Frontend (HTML/CSS/JS)
- Pages HTML
- Communication API via `fetch()`
- Gestion des formulaires et modals

## Dépannage

### Erreur CORS
Vérifier que les headers CORS sont présents dans `backend/index.php`.

### Connexion à la base de données échoue
Vérifier les identifiants dans `backend/config/Database.php`.

### API non accessible
Vérifier que l'URL dans `frontend/js/api.js` est correcte.

## Auteur
Charlotte - Epitech Web Academy (Promo 2027)