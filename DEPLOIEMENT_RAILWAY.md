# 🚂 Guide de Déploiement sur Railway.app

## 🎯 Pourquoi Railway ?

✅ **MySQL inclus gratuitement** (compatible avec votre config actuelle)  
✅ **5$ de crédit gratuit par mois** (suffisant pour un site de démo)  
✅ **Déploiement ultra-rapide** (2-3 minutes)  
✅ **Interface moderne et intuitive**  
✅ **SSL automatique (HTTPS)**  
✅ **Pas de mise en veille** (contrairement à Render gratuit)

---

## 📋 Prérequis

-   Compte GitHub (pour connecter votre code)
-   Carte bancaire (pour Railway, même si vous restez sur le plan gratuit)
-   Votre projet prêt avec les migrations

---

## 🚀 Déploiement Étape par Étape

### 1. Pousser votre Code sur GitHub

**Si pas encore fait :**

```powershell
# Initialiser Git (si pas déjà fait)
git init
git add .
git commit -m "Initial commit - Ready for Railway deployment"

# Créer un repo sur GitHub puis :
git branch -M main
git remote add origin https://github.com/VOTRE-USERNAME/family-game-project.git
git push -u origin main
```

---

### 2. Créer un Compte Railway

1. Aller sur [https://railway.app](https://railway.app)
2. Cliquer sur **"Login"** ou **"Start a New Project"**
3. Se connecter avec **GitHub** (recommandé)
4. Autoriser Railway à accéder à vos repositories

---

### 3. Créer un Nouveau Projet

**Option A : Via l'Interface Web (Recommandé)**

1. **Dashboard Railway** → Cliquer sur **"New Project"**

2. **Choisir "Deploy from GitHub repo"**

    - Sélectionner votre repository `family-game-project`
    - Railway va automatiquement détecter qu'il s'agit d'un projet PHP

3. **Railway va créer le service automatiquement**

---

**Option B : Via Railway CLI**

```powershell
# Installer Railway CLI
npm install -g @railway/cli

# Se connecter
railway login

# Créer un nouveau projet
railway init

# Lier au projet
railway link
```

---

### 4. Ajouter une Base de Données MySQL

1. Dans votre projet Railway, cliquer sur **"+ New"**
2. Sélectionner **"Database"**
3. Choisir **"Add MySQL"**
4. Railway va créer automatiquement une base MySQL

**Railway génère automatiquement ces variables :**

-   `MYSQL_URL` - URL complète de connexion
-   `MYSQL_HOST` - Hôte
-   `MYSQL_PORT` - Port (généralement 3306)
-   `MYSQL_USER` - Utilisateur
-   `MYSQL_PASSWORD` - Mot de passe
-   `MYSQL_DATABASE` - Nom de la base

---

### 5. Configurer les Variables d'Environnement

Dans votre service (pas la base de données) :

1. Cliquer sur votre service **"family-game-project"**
2. Aller dans l'onglet **"Variables"**
3. Ajouter les variables suivantes :

```env
APP_ENV=prod
APP_DEBUG=0
APP_SECRET=GENEREZ_UN_SECRET_ICI
DATABASE_URL=${{MySQL.MYSQL_URL}}?serverVersion=8.0&charset=utf8mb4
MESSENGER_TRANSPORT_DSN=doctrine://default?auto_setup=0
MAILER_DSN=null://null
```

**Pour générer APP_SECRET :**

```powershell
php -r "echo bin2hex(random_bytes(32));"
```

**Note importante :** `${{MySQL.MYSQL_URL}}` est une référence Railway qui sera automatiquement remplacée par l'URL de votre base MySQL.

---

### 6. Configurer le Déploiement PHP

Railway doit savoir comment démarrer votre application PHP.

**Créer un fichier `nixpacks.toml` à la racine du projet :**

```toml
[phases.setup]
nixPkgs = ['php83', 'php83Packages.composer']

[phases.install]
cmds = ['composer install --no-dev --optimize-autoloader']

[phases.build]
cmds = [
    'php bin/console cache:clear --env=prod --no-warmup',
    'php bin/console cache:warmup --env=prod',
    'php bin/console asset-map:compile'
]

[start]
cmd = 'php -S 0.0.0.0:$PORT -t public'
```

**Alternative : Utiliser un `Procfile` :**

Créer un fichier `Procfile` (sans extension) :

```
web: php -S 0.0.0.0:$PORT -t public
```

---

### 7. Déclencher le Déploiement

**Option 1 : Automatique (après push GitHub)**

```powershell
git add nixpacks.toml
git commit -m "Add Railway configuration"
git push origin main
```

Railway va automatiquement détecter le push et déployer.

**Option 2 : Manuel**

Dans le Dashboard Railway :

-   Cliquer sur votre service
-   Cliquer sur **"Deploy"** → **"Redeploy"**

---

### 8. Exécuter les Migrations

Une fois le déploiement terminé (2-3 minutes) :

**Via Railway CLI :**

```powershell
# Se connecter au service
railway run php bin/console doctrine:migrations:migrate --no-interaction
```

**Via l'Interface Web :**

1. Cliquer sur votre service
2. Aller dans l'onglet **"Deployments"**
3. Cliquer sur les **"..."** de la dernière version déployée
4. Sélectionner **"View Logs"** pour vérifier que tout fonctionne

**Note :** Pour exécuter des commandes, vous devrez utiliser Railway CLI car il n'y a pas de shell web comme Render.

---

### 9. Créer un Utilisateur Admin

```powershell
railway run php bin/console app:create-user admin@familygame.com admin123 --admin
```

---

### 10. Obtenir votre URL

Railway génère automatiquement une URL :

1. Dans votre service, aller dans **"Settings"**
2. Section **"Networking"**
3. Cliquer sur **"Generate Domain"**

Votre site sera accessible sur :

```
https://family-game-project-production-xxxx.up.railway.app
```

---

## 🔧 Configuration Avancée

### Personnaliser le Domaine

**Ajouter votre propre domaine :**

1. Service → **Settings** → **Networking**
2. Cliquer sur **"Custom Domain"**
3. Entrer votre domaine : `familygame.fr`
4. Configurer les DNS chez votre registrar :

```
Type: CNAME
Name: www
Value: family-game-project-production-xxxx.up.railway.app

Type: A
Name: @
Value: [IP fournie par Railway]
```

---

### Activer les Logs

Railway enregistre automatiquement tous les logs :

1. Service → **Deployments**
2. Cliquer sur une version
3. Voir les logs en temps réel

**Logs Symfony :**

```powershell
railway run tail -f var/log/prod.log
```

---

### Configuration de Production Avancée

**Créer `.railway.json` (optionnel) :**

```json
{
    "$schema": "https://railway.app/railway.schema.json",
    "build": {
        "builder": "NIXPACKS",
        "buildCommand": "composer install --no-dev --optimize-autoloader && php bin/console cache:clear --env=prod"
    },
    "deploy": {
        "startCommand": "php -S 0.0.0.0:$PORT -t public",
        "healthcheckPath": "/",
        "healthcheckTimeout": 100,
        "restartPolicyType": "ON_FAILURE",
        "restartPolicyMaxRetries": 10
    }
}
```

---

## 💰 Gestion du Budget

### Plan Gratuit (5$ de crédit)

Railway offre **5$ de crédit gratuit par mois**, ce qui équivaut à environ :

-   **500 heures d'exécution** pour un petit site
-   Suffisant pour un site de démo/portfolio

**Consommation estimée :**

-   Service PHP : ~0.002$/heure = ~1.50$/mois
-   Base MySQL : ~0.001$/heure = ~0.75$/mois
-   **Total : ~2.25$/mois** (reste 2.75$ de marge)

### Suivre la Consommation

1. Dashboard → **"Usage"**
2. Voir les coûts en temps réel
3. Définir des alertes

### Optimiser les Coûts

**Limiter les ressources :**

```json
// .railway.json
{
    "deploy": {
        "numReplicas": 1,
        "resources": {
            "memoryLimit": "512Mi",
            "cpuLimit": "0.5"
        }
    }
}
```

---

## 🐛 Résolution de Problèmes

### Erreur : "Build Failed"

**Vérifier les logs de build :**

```powershell
railway logs --deployment
```

**Problèmes courants :**

1. **Extensions PHP manquantes :**

    ```toml
    # nixpacks.toml
    [phases.setup]
    aptPkgs = ['php-mysql', 'php-xml', 'php-mbstring']
    ```

2. **Composer timeout :**
    ```powershell
    # Augmenter le timeout
    composer config --global process-timeout 2000
    ```

---

### Erreur : "Database Connection Failed"

**Vérifier la variable DATABASE_URL :**

```powershell
railway variables
```

**Format attendu :**

```
mysql://user:password@host:3306/database?serverVersion=8.0&charset=utf8mb4
```

**Si problème de connexion :**

1. Vérifier que le service et la base sont dans le même projet
2. Vérifier que `${{MySQL.MYSQL_URL}}` est bien écrit

---

### Erreur 500 après Déploiement

**Consulter les logs :**

```powershell
railway logs
```

**Vider le cache :**

```powershell
railway run php bin/console cache:clear --env=prod
```

**Vérifier les permissions :**

```powershell
railway run chmod -R 777 var/
```

---

### Site Lent ou Timeout

**Augmenter les ressources :**

1. Service → **Settings** → **Resources**
2. Ajuster la RAM : 512MB → 1GB
3. Ajuster le CPU : 0.5 → 1.0

**Note :** Cela augmentera les coûts.

---

## 📊 Monitoring

### Voir les Métriques

1. Service → **Metrics**
2. Voir :
    - CPU Usage
    - Memory Usage
    - Network Traffic
    - Request Count

### Alertes

Railway peut vous alerter par email :

1. Service → **Settings** → **Alerts**
2. Configurer les seuils

---

## 🔄 Mise à Jour du Site

### Déploiement Automatique

Railway redéploie automatiquement à chaque push sur `main` :

```powershell
# Faire des modifications
git add .
git commit -m "Update: Nouvelle fonctionnalité"
git push origin main
```

**Railway va automatiquement :**

1. Détecter le push
2. Builder le projet
3. Exécuter les commandes de build
4. Redémarrer le service

### Déploiement Manuel

```powershell
# Via CLI
railway up

# Ou via l'interface :
# Service → Deployments → "Deploy Latest"
```

### Rollback (Retour en Arrière)

Si un déploiement pose problème :

1. Service → **Deployments**
2. Trouver une version stable
3. Cliquer sur **"..."** → **"Rollback"**

---

## ✅ Checklist de Déploiement

### Préparation (Local)

-   [ ] Code pushé sur GitHub
-   [ ] `nixpacks.toml` ou `Procfile` créé
-   [ ] Migrations testées en local
-   [ ] `.gitignore` à jour (ne pas commiter `.env.local`)

### Configuration Railway

-   [ ] Compte Railway créé
-   [ ] Projet créé et repository connecté
-   [ ] Base de données MySQL ajoutée
-   [ ] Variables d'environnement configurées :
    -   [ ] `APP_ENV=prod`
    -   [ ] `APP_DEBUG=0`
    -   [ ] `APP_SECRET` (généré)
    -   [ ] `DATABASE_URL` (lié à MySQL)

### Après Déploiement

-   [ ] Build réussi (vérifier les logs)
-   [ ] Domaine généré
-   [ ] Migrations exécutées
-   [ ] Utilisateur admin créé
-   [ ] Site accessible via HTTPS
-   [ ] Tests fonctionnels :
    -   [ ] Page d'accueil
    -   [ ] Boutique
    -   [ ] Panier (ajout produit)
    -   [ ] Connexion
    -   [ ] Admin (`/admin`)

---

## 🎯 URLs à Tester

```
✅ https://votre-app.up.railway.app/
✅ https://votre-app.up.railway.app/boutique
✅ https://votre-app.up.railway.app/blog
✅ https://votre-app.up.railway.app/panier
✅ https://votre-app.up.railway.app/login
✅ https://votre-app.up.railway.app/register
✅ https://votre-app.up.railway.app/admin
```

---

## 💡 Commandes Utiles Railway CLI

```powershell
# Installer CLI
npm install -g @railway/cli

# Se connecter
railway login

# Lier un projet existant
railway link

# Voir les variables
railway variables

# Définir une variable
railway variables set APP_ENV=prod

# Exécuter une commande
railway run php bin/console cache:clear

# Voir les logs
railway logs

# Déployer
railway up

# Ouvrir le site dans le navigateur
railway open

# Status du projet
railway status
```

---

## 🎓 Conseils pour la Présentation au Jury

### 1. Préparer les Données

**Avant la présentation :**

```powershell
# Se connecter au service
railway link

# Créer des données de test
railway run php bin/console doctrine:fixtures:load --no-interaction
```

Ou créez manuellement via `/admin` :

-   3-4 produits avec images
-   1-2 articles de blog

### 2. Comptes d'Accès

```
Admin :
URL : https://votre-app.up.railway.app/admin
Email : admin@familygame.com
Password : admin123

Utilisateur :
Email : user@familygame.com
Password : user123
```

### 3. Démonstration Live

**Scénario recommandé :**

1. Montrer la page d'accueil
2. Parcourir la boutique
3. Ajouter un produit au panier
4. Se connecter
5. Accéder au dashboard utilisateur
6. Se connecter en admin
7. Créer un produit en direct via EasyAdmin

---

## 📞 Support

**Documentation Railway :**

-   https://docs.railway.app
-   https://docs.railway.app/deploy/deployments

**Community Railway :**

-   https://discord.gg/railway
-   https://help.railway.app

**Symfony sur Railway :**

-   https://nixpacks.com/docs/providers/php

---

## 🎉 Avantages de Railway

✅ **MySQL natif** (pas besoin d'adapter votre code)  
✅ **Pas de mise en veille** (site toujours actif)  
✅ **Déploiement rapide** (2-3 minutes)  
✅ **CLI puissante** (exécuter des commandes facilement)  
✅ **Métriques en temps réel**  
✅ **Rollback facile**  
✅ **SSL automatique**  
✅ **Scaling facile** si votre site grandit

---

## 💰 Coûts Estimés

| Ressource               | Consommation | Coût/mois  |
| ----------------------- | ------------ | ---------- |
| Service PHP (512MB RAM) | ~720h/mois   | ~1.50$     |
| MySQL Database          | ~720h/mois   | ~0.75$     |
| Trafic réseau           | Inclus       | 0$         |
| **TOTAL**               | -            | **~2.25$** |
| **Crédit gratuit**      | -            | **5$**     |
| **Reste disponible**    | -            | **2.75$**  |

**Conclusion :** Largement suffisant pour un site de démo/portfolio ! 🎯

---

**Bon déploiement sur Railway ! 🚂🚀**
