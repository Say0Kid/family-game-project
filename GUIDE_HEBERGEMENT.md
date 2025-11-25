# 🌐 Guide d'Hébergement - Family Game

## 📋 Table des Matières

1. [Options d'Hébergement](#1-options-dhébergement)
2. [Préparation du Projet](#2-préparation-du-projet)
3. [Hébergement Gratuit (Recommandé pour Démo)](#3-hébergement-gratuit-recommandé)
4. [Hébergement Partagé](#4-hébergement-partagé)
5. [VPS/Serveur Dédié](#5-vpsserveur-dédié)
6. [Docker (Déploiement Conteneurisé)](#6-docker-déploiement-conteneurisé)
7. [Configuration de Production](#7-configuration-de-production)
8. [Checklist de Déploiement](#8-checklist-de-déploiement)

---

## 1. Options d'Hébergement

### Comparatif des Solutions

| Solution               | Prix              | Difficulté | Recommandé pour     | Avantages                        | Inconvénients                   |
| ---------------------- | ----------------- | ---------- | ------------------- | -------------------------------- | ------------------------------- |
| **Render.com**         | Gratuit           | ⭐⭐       | Démo/Portfolio      | Gratuit, Simple, SSL auto        | Mise en veille après inactivité |
| **Railway.app**        | Gratuit (5$/mois) | ⭐⭐       | Démo/Dev            | Gratuit, Base de données incluse | Limites CPU/RAM                 |
| **Heroku**             | 5-7$/mois         | ⭐⭐       | Production légère   | Simple, Nombreux add-ons         | Pas de plan gratuit             |
| **OVH/o2switch**       | 5-10€/mois        | ⭐⭐⭐     | Production PME      | Support FR, Performance          | Configuration manuelle          |
| **VPS (DigitalOcean)** | 5-20$/mois        | ⭐⭐⭐⭐   | Production pro      | Contrôle total                   | Nécessite compétences serveur   |
| **Docker (VPS)**       | 5-20$/mois        | ⭐⭐⭐⭐⭐ | Production scalable | Portable, Scalable               | Complexité technique            |

### Recommandation selon le Besoin

**Pour une présentation au jury / Portfolio :**
👉 **Render.com** ou **Railway.app** (Gratuit, simple, rapide)

**Pour un vrai site en production :**
👉 **o2switch** (hébergement français, support réactif, pas cher)

**Pour un projet professionnel évolutif :**
👉 **VPS DigitalOcean + Docker** (scalabilité, contrôle)

---

## 2. Préparation du Projet

### 2.1. Optimisation pour la Production

**Étape 1 : Créer un fichier `.env.prod`**

```bash
# .env.prod
APP_ENV=prod
APP_SECRET=GENEREZ_UN_SECRET_SECURISE_ICI
DATABASE_URL="mysql://user:password@host:3306/dbname?serverVersion=8.0&charset=utf8mb4"
```

**Générer un secret sécurisé :**

```bash
php -r "echo bin2hex(random_bytes(16));"
```

**Étape 2 : Compiler les assets**

```bash
php bin/console cache:clear --env=prod
php bin/console cache:warmup --env=prod
php bin/console asset-map:compile
```

**Étape 3 : Optimiser Composer**

```bash
composer install --no-dev --optimize-autoloader
```

**Étape 4 : Vérifier les migrations**

```bash
php bin/console doctrine:migrations:status
```

### 2.2. Fichiers à NE PAS Déployer

Créez/Vérifiez votre `.gitignore` :

```
###> symfony/framework-bundle ###
/.env.local
/.env.local.php
/.env.*.local
/config/secrets/prod/prod.decrypt.private.php
/public/bundles/
/var/
/vendor/
###< symfony/framework-bundle ###

###> phpunit/phpunit ###
/phpunit.xml
.phpunit.result.cache
###< phpunit/phpunit ###

###> symfony/phpunit-bridge ###
.phpunit.result.cache
/phpunit.xml
###< symfony/phpunit-bridge ###

# IDE
.idea/
.vscode/
*.swp
*.swo
*~

# OS
.DS_Store
Thumbs.db

# Uploads (à sauvegarder séparément)
/public/uploads/
```

---

## 3. Hébergement Gratuit (Recommandé)

### Option A : Render.com (Le Plus Simple)

#### 🎯 Avantages

-   ✅ Complètement gratuit
-   ✅ SSL automatique (HTTPS)
-   ✅ Déploiement Git automatique
-   ✅ Base de données PostgreSQL gratuite
-   ✅ Logs en temps réel

#### 📝 Étapes de Déploiement

**1. Créer un compte sur [Render.com](https://render.com)**

**2. Préparer le projet**

Créez un fichier `render.yaml` à la racine :

```yaml
services:
    - type: web
      name: family-game
      env: php
      buildCommand: |
          composer install --no-dev --optimize-autoloader
          php bin/console cache:clear --env=prod
          php bin/console doctrine:migrations:migrate --no-interaction
      startCommand: |
          php -S 0.0.0.0:$PORT -t public
      envVars:
          - key: APP_ENV
            value: prod
          - key: APP_SECRET
            generateValue: true
          - key: DATABASE_URL
            fromDatabase:
                name: family-game-db
                property: connectionString

databases:
    - name: family-game-db
      databaseName: family_game
      user: family_game_user
```

**3. Créer un dépôt Git et pusher**

```bash
git init
git add .
git commit -m "Initial commit"
git branch -M main
git remote add origin https://github.com/votre-username/family-game.git
git push -u origin main
```

**4. Connecter Render à votre GitHub**

-   Aller sur Render Dashboard
-   "New +" → "Web Service"
-   Connecter votre repository GitHub
-   Render détectera automatiquement `render.yaml`

**5. Attendre le déploiement (3-5 minutes)**

Votre site sera disponible sur : `https://family-game.onrender.com`

---

### Option B : Railway.app

#### 🎯 Avantages

-   ✅ 5$ de crédit gratuit par mois
-   ✅ MySQL/PostgreSQL inclus
-   ✅ Déploiement ultra-rapide
-   ✅ Interface moderne

#### 📝 Étapes de Déploiement

**1. Installer Railway CLI**

```bash
npm install -g @railway/cli
railway login
```

**2. Créer un nouveau projet**

```bash
railway init
railway link
```

**3. Ajouter une base de données MySQL**

Dans le dashboard Railway :

-   "New" → "Database" → "MySQL"
-   Copier la `DATABASE_URL` générée

**4. Configurer les variables d'environnement**

```bash
railway variables set APP_ENV=prod
railway variables set APP_SECRET=$(php -r "echo bin2hex(random_bytes(16));")
```

**5. Déployer**

```bash
railway up
```

Votre site sera disponible sur : `https://votre-projet.up.railway.app`

---

## 4. Hébergement Partagé

### Option : o2switch (Recommandé pour la France)

#### 🎯 Avantages

-   ✅ Hébergement français
-   ✅ Support en français
-   ✅ 5€/mois illimité
-   ✅ SSL gratuit
-   ✅ cPanel facile

#### 📝 Étapes de Déploiement

**1. Acheter un hébergement o2switch**

-   Aller sur [o2switch.fr](https://www.o2switch.fr)
-   Offre unique : 5€/mois (tout illimité)

**2. Préparer les fichiers**

Sur votre ordinateur :

```bash
# Optimiser pour production
composer install --no-dev --optimize-autoloader
php bin/console cache:clear --env=prod

# Créer une archive
tar -czf family-game.tar.gz .
```

**3. Uploader via FTP**

Utiliser FileZilla :

-   Host : `ftp.votre-domaine.com`
-   Username : fourni par o2switch
-   Password : fourni par o2switch
-   Port : 21

Uploader tous les fichiers dans `/public_html/`

**4. Configurer le DocumentRoot**

Dans cPanel → "Redirections" :

-   Rediriger la racine vers `/public_html/public/`

Ou créer un `.htaccess` à la racine :

```apache
<IfModule mod_rewrite.c>
    RewriteEngine On
    RewriteRule ^(.*)$ public/$1 [L]
</IfModule>
```

**5. Créer la base de données**

Dans cPanel → "MySQL Databases" :

-   Créer une base : `family_game`
-   Créer un utilisateur
-   Associer l'utilisateur à la base

**6. Configurer `.env`**

Via SSH ou éditeur de fichiers cPanel, modifier `.env` :

```env
APP_ENV=prod
APP_SECRET=votre_secret_genere
DATABASE_URL="mysql://user:password@localhost:3306/family_game?serverVersion=8.0&charset=utf8mb4"
```

**7. Exécuter les migrations**

Via SSH (Terminal o2switch) :

```bash
cd /home/votre-username/public_html
php bin/console doctrine:migrations:migrate --no-interaction
```

**8. Créer un utilisateur admin**

```bash
php bin/console app:create-user admin@familygame.com admin123 --admin
```

---

## 5. VPS/Serveur Dédié

### Option : DigitalOcean Droplet

#### 🎯 Avantages

-   ✅ Contrôle total
-   ✅ Performance maximale
-   ✅ Scalable
-   ✅ 5$/mois pour débuter

#### 📝 Configuration Complète

**1. Créer un Droplet**

-   OS : Ubuntu 22.04 LTS
-   Taille : Basic (1 GB RAM / 5$/mois)
-   Datacenter : Choisir le plus proche

**2. Se connecter en SSH**

```bash
ssh root@votre_ip
```

**3. Installer les dépendances**

```bash
# Mise à jour système
apt update && apt upgrade -y

# Installer PHP 8.3
add-apt-repository ppa:ondrej/php -y
apt update
apt install -y php8.3 php8.3-fpm php8.3-mysql php8.3-xml php8.3-mbstring php8.3-curl php8.3-zip php8.3-intl

# Installer Composer
curl -sS https://getcomposer.org/installer | php
mv composer.phar /usr/local/bin/composer

# Installer MySQL
apt install -y mysql-server

# Installer Nginx
apt install -y nginx
```

**4. Configurer MySQL**

```bash
# Sécuriser MySQL
mysql_secure_installation

# Créer la base de données
mysql -u root -p
```

Dans MySQL :

```sql
CREATE DATABASE family_game CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
CREATE USER 'family_game_user'@'localhost' IDENTIFIED BY 'mot_de_passe_securise';
GRANT ALL PRIVILEGES ON family_game.* TO 'family_game_user'@'localhost';
FLUSH PRIVILEGES;
EXIT;
```

**5. Déployer le projet**

```bash
# Créer un utilisateur pour l'application
adduser familygame
usermod -aG sudo familygame
su - familygame

# Cloner le projet
cd /var/www
git clone https://github.com/votre-username/family-game.git
cd family-game

# Installer les dépendances
composer install --no-dev --optimize-autoloader

# Configurer les permissions
sudo chown -R www-data:www-data var/
sudo chmod -R 775 var/

# Configurer .env
cp .env .env.local
nano .env.local
```

Dans `.env.local` :

```env
APP_ENV=prod
APP_SECRET=votre_secret_genere
DATABASE_URL="mysql://family_game_user:mot_de_passe@localhost:3306/family_game?serverVersion=8.0"
```

**6. Exécuter les migrations**

```bash
php bin/console doctrine:migrations:migrate --no-interaction
php bin/console app:create-user admin@familygame.com admin123 --admin
```

**7. Configurer Nginx**

```bash
sudo nano /etc/nginx/sites-available/family-game
```

Contenu :

```nginx
server {
    listen 80;
    server_name votre-domaine.com www.votre-domaine.com;
    root /var/www/family-game/public;

    location / {
        try_files $uri /index.php$is_args$args;
    }

    location ~ ^/index\.php(/|$) {
        fastcgi_pass unix:/var/run/php/php8.3-fpm.sock;
        fastcgi_split_path_info ^(.+\.php)(/.*)$;
        include fastcgi_params;
        fastcgi_param SCRIPT_FILENAME $realpath_root$fastcgi_script_name;
        fastcgi_param DOCUMENT_ROOT $realpath_root;
        internal;
    }

    location ~ \.php$ {
        return 404;
    }

    error_log /var/log/nginx/family_game_error.log;
    access_log /var/log/nginx/family_game_access.log;
}
```

**8. Activer le site**

```bash
sudo ln -s /etc/nginx/sites-available/family-game /etc/nginx/sites-enabled/
sudo nginx -t
sudo systemctl reload nginx
```

**9. Installer SSL avec Certbot**

```bash
sudo apt install -y certbot python3-certbot-nginx
sudo certbot --nginx -d votre-domaine.com -d www.votre-domaine.com
```

Votre site est maintenant disponible sur `https://votre-domaine.com` ! 🎉

---

## 6. Docker (Déploiement Conteneurisé)

### 📦 Configuration Docker

**1. Créer `Dockerfile`**

```dockerfile
# Dockerfile
FROM php:8.3-fpm

# Installer les extensions PHP
RUN apt-get update && apt-get install -y \
    git \
    unzip \
    libzip-dev \
    libpng-dev \
    libjpeg-dev \
    libfreetype6-dev \
    && docker-php-ext-configure gd --with-freetype --with-jpeg \
    && docker-php-ext-install pdo pdo_mysql zip gd intl

# Installer Composer
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

# Définir le répertoire de travail
WORKDIR /var/www/html

# Copier les fichiers du projet
COPY . .

# Installer les dépendances
RUN composer install --no-dev --optimize-autoloader

# Permissions
RUN chown -R www-data:www-data var/

EXPOSE 9000

CMD ["php-fpm"]
```

**2. Créer `docker-compose.yml`**

```yaml
version: "3.8"

services:
    php:
        build: .
        container_name: family_game_php
        volumes:
            - .:/var/www/html
        networks:
            - family_game_network

    nginx:
        image: nginx:alpine
        container_name: family_game_nginx
        ports:
            - "80:80"
        volumes:
            - .:/var/www/html
            - ./docker/nginx/default.conf:/etc/nginx/conf.d/default.conf
        depends_on:
            - php
        networks:
            - family_game_network

    mysql:
        image: mysql:8.0
        container_name: family_game_mysql
        environment:
            MYSQL_ROOT_PASSWORD: root
            MYSQL_DATABASE: family_game
            MYSQL_USER: family_game_user
            MYSQL_PASSWORD: family_game_password
        volumes:
            - mysql_data:/var/lib/mysql
        networks:
            - family_game_network

networks:
    family_game_network:
        driver: bridge

volumes:
    mysql_data:
```

**3. Créer `docker/nginx/default.conf`**

```nginx
server {
    listen 80;
    server_name localhost;
    root /var/www/html/public;
    index index.php;

    location / {
        try_files $uri /index.php$is_args$args;
    }

    location ~ ^/index\.php(/|$) {
        fastcgi_pass php:9000;
        fastcgi_split_path_info ^(.+\.php)(/.*)$;
        include fastcgi_params;
        fastcgi_param SCRIPT_FILENAME $realpath_root$fastcgi_script_name;
        fastcgi_param DOCUMENT_ROOT $realpath_root;
        internal;
    }

    location ~ \.php$ {
        return 404;
    }
}
```

**4. Démarrer les conteneurs**

```bash
docker-compose up -d
docker-compose exec php php bin/console doctrine:migrations:migrate --no-interaction
docker-compose exec php php bin/console app:create-user admin@familygame.com admin123 --admin
```

Accès : `http://localhost`

---

## 7. Configuration de Production

### 7.1. Variables d'Environnement Essentielles

```env
# .env.prod
APP_ENV=prod
APP_DEBUG=0
APP_SECRET=GENEREZ_UN_SECRET_SECURISE_64_CARACTERES

DATABASE_URL="mysql://user:password@host:3306/dbname?serverVersion=8.0&charset=utf8mb4"

# Mailer (optionnel)
MAILER_DSN=smtp://user:pass@smtp.example.com:587

# Sentry (monitoring erreurs - optionnel)
SENTRY_DSN=https://...@sentry.io/...
```

### 7.2. Optimisations

**Cache Doctrine :**

```yaml
# config/packages/prod/doctrine.yaml
doctrine:
    orm:
        metadata_cache_driver:
            type: pool
            pool: doctrine.system_cache_pool
        query_cache_driver:
            type: pool
            pool: doctrine.system_cache_pool
        result_cache_driver:
            type: pool
            pool: doctrine.result_cache_pool

framework:
    cache:
        pools:
            doctrine.result_cache_pool:
                adapter: cache.app
            doctrine.system_cache_pool:
                adapter: cache.system
```

**Compression des assets :**

```yaml
# config/packages/prod/framework.yaml
framework:
    assets:
        json_manifest_path: "%kernel.project_dir%/public/assets/manifest.json"
```

### 7.3. Sécurité

**Headers de sécurité (Nginx) :**

```nginx
add_header X-Frame-Options "SAMEORIGIN" always;
add_header X-Content-Type-Options "nosniff" always;
add_header X-XSS-Protection "1; mode=block" always;
add_header Referrer-Policy "no-referrer-when-downgrade" always;
add_header Content-Security-Policy "default-src 'self' http: https: data: blob: 'unsafe-inline'" always;
```

---

## 8. Checklist de Déploiement

### Avant le Déploiement

-   [ ] `.env.prod` configuré avec APP_SECRET sécurisé
-   [ ] `composer install --no-dev --optimize-autoloader` exécuté
-   [ ] `php bin/console cache:clear --env=prod` exécuté
-   [ ] Migrations testées en local
-   [ ] Fichiers sensibles ajoutés à `.gitignore`
-   [ ] Backup de la base de données locale
-   [ ] Tests passés avec succès

### Après le Déploiement

-   [ ] Base de données créée sur l'hébergeur
-   [ ] Migrations exécutées : `php bin/console doctrine:migrations:migrate`
-   [ ] Utilisateur admin créé : `php bin/console app:create-user`
-   [ ] SSL/HTTPS activé
-   [ ] Logs vérifiés (pas d'erreurs critiques)
-   [ ] Pages principales testées (home, boutique, panier, login)
-   [ ] Panier testé (ajout/suppression)
-   [ ] Connexion admin testée (`/admin`)
-   [ ] Uploads d'images fonctionnels
-   [ ] Permissions fichiers correctes (var/ writable)

### Maintenance Continue

-   [ ] Backup régulier de la base de données
-   [ ] Monitoring des logs d'erreurs
-   [ ] Mise à jour des dépendances (`composer update`)
-   [ ] Vérification de la disponibilité du site
-   [ ] Monitoring des performances

---

## 📞 Support et Ressources

### Documentation Officielle

-   **Symfony Deployment :** https://symfony.com/doc/current/deployment.html
-   **Doctrine Migrations :** https://www.doctrine-project.org/projects/doctrine-migrations-bundle.html
-   **Render Docs :** https://render.com/docs
-   **Railway Docs :** https://docs.railway.app

### Résolution de Problèmes Courants

**Erreur 500 après déploiement :**

```bash
# Vérifier les logs
tail -f var/log/prod.log

# Vérifier les permissions
chmod -R 775 var/
chown -R www-data:www-data var/
```

**Base de données non accessible :**

```bash
# Tester la connexion
php bin/console doctrine:database:create
php bin/console doctrine:schema:validate
```

**Assets manquants :**

```bash
php bin/console cache:clear --env=prod
php bin/console asset-map:compile
```

---

## 🎯 Recommandation Finale

### Pour votre Présentation au Jury :

1. **Hébergement gratuit :** **Render.com** (le plus simple)

    - Déploiement en 10 minutes
    - URL professionnelle : `https://family-game.onrender.com`
    - SSL automatique
    - Gratuit

2. **Si vous voulez un vrai domaine :**

    - Acheter un domaine (1€/an sur OVH)
    - Pointer vers Render
    - Exemple : `https://family-game.fr`

3. **Budget zéro :**
    - Render.com (site web gratuit)
    - Base de données gratuite incluse
    - Parfait pour un portfolio

---

**Bon déploiement ! 🚀**

_Pour toute question, consultez la documentation Symfony ou créez une issue sur GitHub._
