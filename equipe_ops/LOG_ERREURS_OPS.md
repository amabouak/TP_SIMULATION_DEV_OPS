# Log des erreurs - Équipe OPS

## Environnement OPS (versions anciennes)
- **PHP** : 7.4 (incompatible avec Laravel 11)
- **Composer** : 2.0
- **Laravel** : 11.x
- **MySQL** : 5.7 (incompatible)
- **Node.js** : 14 (trop ancien)

## Erreurs rencontrées

### ❌ Erreur 1 — Version PHP incompatible
```
Your PHP version (7.4) does not satisfy the minimum requirement of 8.2.
```
**Cause** : Laravel 11 nécessite PHP ≥ 8.2, l'équipe OPS utilise PHP 7.4.

### ❌ Erreur 2 — Extensions manquantes
```
Class 'ZipArchive' not found
```
**Cause** : Extension PHP zip manquante sur l'environnement OPS.

### ❌ Erreur 3 — Clé d'application manquante
```
No application encryption key has been specified.
```
**Cause** : L'équipe DEV n'a pas mentionné `php artisan key:generate`.

### ❌ Erreur 4 — Migration incompatible MySQL
```
Syntax error or access violation: 1067 Invalid default value
```
**Cause** : Migration incompatible avec MySQL 5.7 (pas de support TIMESTAMP avec CURRENT_TIMESTAMP).

### ❌ Erreur 5 — Node trop ancien
```
Error: Your node version is too old. Required >=18.
```
**Cause** : L'équipe OPS utilise Node 14, l'application nécessite Node 18+.

### ❌ Erreur 6 — Permissions
```
The stream or file "storage/logs/laravel.log" could not be opened
```
**Cause** : Permissions insuffisantes sur le dossier storage/.

## Instructions suivies (basées sur README DEV)
```bash
git clone https://github.com/equipe-dev/devops-demo.git
cd devops-demo
composer install          # ÉCHEC - Version PHP incompatible
mysql -u root -p -e "CREATE DATABASE devops_demo;"  # OK
php artisan migrate       # ÉCHEC - Multiple erreurs
npm install              # ÉCHEC - Node trop ancien
npm run dev              # ÉCHEC - Node trop ancien
php artisan serve        # ÉCHEC - Pas d'application fonctionnelle
```

## Impact
L'application ne peut pas être déployée dans l'environnement OPS actuel.
