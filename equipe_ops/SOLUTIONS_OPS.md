# Solutions trouvées - Équipe OPS

## Résolution des problèmes rencontrés

### 🔧 Solution 1 — Version PHP incompatible
**Problème** : Laravel 11 requiert PHP ≥ 8.2, OPS a PHP 7.4

**Solutions possibles** :
- **Option A** : Mettre à niveau PHP à la version 8.3+ (recommandé)
- **Option B** : Downgrader Laravel à une version compatible avec PHP 7.4
- **Option C** : Utiliser Docker pour isoler l'environnement

```bash
# Installation PHP 8.3 sur l'environnement OPS
sudo apt update
sudo apt install php8.3 php8.3-cli php8.3-fpm php8.3-mysql php8.3-zip php8.3-intl
sudo update-alternatives --set php /usr/bin/php8.3
```

### 🔧 Solution 2 — Extensions PHP manquantes
**Problème** : Extension zip manquante

```bash
# Installation des extensions PHP requises
sudo apt install php-zip php-intl php-mysql php-gd php-mbstring
```

### 🔧 Solution 3 — Clé d'application manquante
**Problème** : Pas d'instruction pour générer la clé d'application

```bash
# Génération de la clé d'application
php artisan key:generate
```

### 🔧 Solution 4 — Migration MySQL incompatible
**Problème** : MySQL 5.7 ne supporte pas TIMESTAMP DEFAULT CURRENT_TIMESTAMP

**Solutions** :
- **Option A** : Mettre à jour MySQL vers la version 8.0+
- **Option B** : Modifier la migration pour être compatible MySQL 5.7

```sql
-- Modifier la migration products_table.php
-- Au lieu de : $table->timestamps();
-- Utiliser :
$table->timestamp('created_at')->useCurrent();
$table->timestamp('updated_at')->useCurrent()->useCurrentOnUpdate();
```

### 🔧 Solution 5 — Node.js trop ancien
**Problème** : Node 14 < 18 requis

```bash
# Installation Node.js 20 via NodeSource
curl -fsSL https://deb.nodesource.com/setup_20.x | sudo -E bash -
sudo apt-get install -y nodejs
```

### 🔧 Solution 6 — Permissions
**Problème** : Permissions insuffisantes sur storage/

```bash
# Attribution des bonnes permissions
sudo chown -R www-data:www-data storage/
sudo chmod -R 775 storage/
sudo chmod -R 775 bootstrap/cache/
```

## Déploiement OPS réussi (après corrections)

```bash
# 1. Préparation de l'environnement
sudo apt update && sudo apt install -y php8.3 php8.3-cli php8.3-fpm php8.3-mysql php8.3-zip php8.3-intl
curl -fsSL https://deb.nodesource.com/setup_20.x | sudo -E bash -
sudo apt-get install -y nodejs

# 2. Clonage et installation
git clone https://github.com/equipe-dev/devops-demo.git
cd devops-demo
composer install

# 3. Configuration
cp .env.example .env
php artisan key:generate

# 4. Base de données
mysql -u root -p -e "CREATE DATABASE devops_demo;"
php artisan migrate

# 5. Front-end
npm install
npm run build  # Pour la production

# 6. Permissions et lancement
sudo chown -R www-data:www-data storage/
sudo chmod -R 775 storage/ bootstrap/cache/
php artisan serve --host=0.0.0.0 --port=8000
```

## Leçons apprises par l'équipe OPS
- Importance de la documentation complète
- Nécessité d'harmoniser les versions entre équipes
- Besoin de scripts d'automatisation
- Utilisation de Docker recommandée pour éviter les conflits d'environnement
