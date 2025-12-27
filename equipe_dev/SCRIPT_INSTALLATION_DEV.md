# Script d'installation - Équipe DEV

## Environnement utilisé
- **PHP** : 8.3+ (Compatible avec Laravel 11)
- **Composer** : 2.7+
- **Laravel** : 11.x
- **MySQL** : 8.0+
- **Node.js** : 20+
- **NPM** : 10+

## Installation complète

### 1. Cloner le repository
```bash
git clone https://github.com/equipe-dev/devops-demo.git
cd devops-demo
```

### 2. Installer les dépendances PHP
```bash
composer install
```

### 3. Configuration de l'environnement
```bash
cp .env.example .env
php artisan key:generate
```

### 4. Base de données
```bash
# Créer la base MySQL
mysql -u root -p -e "CREATE DATABASE devops_demo;"

# Lancer les migrations
php artisan migrate
```

### 5. Assets front-end
```bash
npm install
npm run dev
```

### 6. Lancement de l'application
```bash
php artisan serve
```

## Extensions PHP requises
- intl
- zip
- mysql
- gd
- mbstring

## Problèmes connus de l'équipe DEV (volontairement omis)
- ❌ Pas d'indication sur les versions exactes requises
- ❌ Pas de mention des extensions PHP
- ❌ README incomplet
- ❌ Pas d'instruction pour les permissions storage/
- ❌ Pas de mention sur l'importance de MySQL 8
