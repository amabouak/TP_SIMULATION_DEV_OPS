# DevOps Demo App - Docker

Application Laravel complète avec environnement Dockerisé pour résoudre tous les problèmes DevOps.

## 🚀 Démarrage rapide avec Docker

### Prérequis
- Docker Engine 20.10+
- Docker Compose 2.0+

### Installation et lancement

```bash
# Cloner le repository
git clone https://github.com/equipe-dev/devops-demo.git
cd devops-demo

# Lancer tous les services
docker-compose up -d

# Attendre que tous les conteneurs soient prêts
docker-compose ps

# Exécuter les migrations
docker-compose exec app php artisan migrate

# Générer la clé d'application
docker-compose exec app php artisan key:generate
```

### Accès aux services

- **Application Laravel** : http://localhost
- **phpMyAdmin** : http://localhost:8080
  - Utilisateur : root
  - Mot de passe : rootpassword
- **Redis** : localhost:6379

## 🏗️ Architecture Docker

### Services inclus

1. **app** - Application Laravel (PHP 8.3 + FPM)
2. **webserver** - Nginx (serveur web)
3. **mysql** - MySQL 8.0 (base de données)
4. **redis** - Redis (cache/session)
5. **phpmyadmin** - Interface d'administration MySQL
6. **composer** - Gestionnaire de dépendances PHP
7. **npm** - Gestionnaire de dépendances JavaScript

### Volumes persistants

- `mysql_data` - Données MySQL persistantes

## 🛠️ Commandes utiles

### Gestion des conteneurs

```bash
# Arrêter tous les services
docker-compose down

# Rebuild et relancer
docker-compose up --build

# Voir les logs
docker-compose logs -f

# Accéder au shell de l'app
docker-compose exec app bash
```

### Artisan Laravel

```bash
# Exécuter des commandes Laravel
docker-compose exec app php artisan migrate
docker-compose exec app php artisan cache:clear
docker-compose exec app php artisan config:clear
```

### Base de données

```bash
# Accéder à MySQL
docker-compose exec mysql mysql -u root -p devops_demo

# Backup de la base
docker-compose exec mysql mysqldump -u root -p devops_demo > backup.sql
```

## 🔧 Configuration

### Variables d'environnement

Créer un fichier `.env` dans le répertoire racine :

```env
APP_NAME="DevOps Demo"
APP_ENV=production
APP_KEY=base64:your-generated-key
APP_DEBUG=false
APP_URL=http://localhost

DB_CONNECTION=mysql
DB_HOST=mysql
DB_PORT=3306
DB_DATABASE=devops_demo
DB_USERNAME=devops_user
DB_PASSWORD=devops_password

CACHE_DRIVER=redis
SESSION_DRIVER=redis
REDIS_HOST=redis
REDIS_PORT=6379
```

### Personnalisation

- **PHP** : Modifier `docker/php.ini`
- **Nginx** : Modifier `docker/nginx.conf`
- **MySQL** : Modifier `docker/mysql/my.cnf`

## 📊 Monitoring

### Logs des services

```bash
# Logs Laravel
docker-compose logs app

# Logs Nginx
docker-compose logs webserver

# Logs MySQL
docker-compose logs mysql
```

### Métriques

```bash
# Utilisation des ressources
docker stats

# Informations sur les conteneurs
docker-compose ps
```

## 🚀 Déploiement en production

### Préparation

```bash
# Build pour production
docker-compose -f docker-compose.prod.yml up --build -d

# Optimisation Laravel
docker-compose exec app php artisan config:cache
docker-compose exec app php artisan route:cache
docker-compose exec app php artisan view:cache
```

### Sécurité

- Changer tous les mots de passe par défaut
- Utiliser des certificats SSL
- Configurer le firewall
- Mettre à jour régulièrement les images Docker

## 🐛 Dépannage

### Problèmes courants

1. **Port déjà utilisé**
   ```bash
   # Changer les ports dans docker-compose.yml
   ports:
     - "8081:80"  # Au lieu de 80
   ```

2. **Permissions sur les volumes**
   ```bash
   # Corriger les permissions
   sudo chown -R $USER:$USER .
   ```

3. **Base de données inaccessible**
   ```bash
   # Vérifier que MySQL est démarré
   docker-compose logs mysql
   ```

## 📚 Ressources

- [Documentation Laravel](https://laravel.com/docs)
- [Documentation Docker](https://docs.docker.com)
- [Documentation Docker Compose](https://docs.docker.com/compose/)

## 🤝 Contribution

1. Fork le projet
2. Créer une branche feature
3. Commit les changements
4. Push vers la branche
5. Créer une Pull Request

---

**Résout tous les problèmes DevOps identifiés :**
- ✅ Versions standardisées
- ✅ Environnements isolés
- ✅ Déploiement automatisé
- ✅ Configuration centralisée
- ✅ Monitoring intégré
