# 🚀 Guide de Déploiement sur Render.com

## 📋 Étapes Complètes

### 1. Préparer le Projet

**✅ Fichiers Créés :**

-   `render.yaml` - Configuration du déploiement
-   `.slugignore` - Fichiers à ignorer lors du build

**⚠️ Important : Adapter pour PostgreSQL**

Render utilise PostgreSQL gratuitement (pas MySQL). Il faut modifier la configuration :

#### A. Installer le driver PostgreSQL

```bash
composer require doctrine/dbal
```

#### B. Modifier `config/packages/doctrine.yaml`

Le fichier devrait déjà supporter PostgreSQL, mais vérifiez que vous avez :

```yaml
doctrine:
    dbal:
        url: "%env(resolve:DATABASE_URL)%"
        # Sera automatiquement détecté comme PostgreSQL par Render
```

#### C. Alternative : Utiliser MySQL externe

Si vous préférez MySQL, utilisez un service externe gratuit :

-   **PlanetScale** (gratuit, MySQL)
-   **Railway** (5$/mois, MySQL inclus)

Modifiez alors `render.yaml` pour supprimer la section `databases` et définir manuellement `DATABASE_URL`.

---

### 2. Créer un Repository Git

**Si pas encore fait :**

```bash
git init
git add .
git commit -m "Initial commit - Ready for Render deployment"
```

**Créer un repo sur GitHub :**

1. Aller sur https://github.com/new
2. Nom : `family-game-project`
3. Visibilité : Public ou Private
4. Ne pas initialiser avec README (vous en avez déjà un)

**Pousser le code :**

```bash
git branch -M main
git remote add origin https://github.com/VOTRE-USERNAME/family-game-project.git
git push -u origin main
```

---

### 3. Créer un Compte Render

1. Aller sur [https://render.com](https://render.com)
2. Cliquer sur **"Get Started"**
3. S'inscrire avec GitHub (recommandé) ou email

---

### 4. Déployer sur Render

#### Option A : Déploiement Automatique (Recommandé)

**1. Dashboard Render → "New +" → "Blueprint"**

**2. Connecter votre Repository GitHub**

-   Autoriser Render à accéder à vos repos
-   Sélectionner `family-game-project`

**3. Render détectera automatiquement `render.yaml`**

-   Cliquer sur **"Apply"**
-   Render va créer :
    -   Le service web (`family-game`)
    -   La base de données PostgreSQL (`family-game-db`)

**4. Attendre le Build (5-10 minutes)**

-   Vous pouvez suivre les logs en temps réel
-   Le build exécute automatiquement :
    -   `composer install`
    -   `cache:clear`
    -   `asset-map:compile`

**5. Une fois déployé, ouvrir le Shell**

Dans le dashboard Render → Votre service `family-game` → **"Shell"**

Exécuter les commandes de migration et création d'admin :

```bash
php bin/console doctrine:migrations:migrate --no-interaction
php bin/console app:create-user admin@familygame.com admin123 --admin
```

---

#### Option B : Déploiement Manuel (Si render.yaml ne fonctionne pas)

**1. Dashboard Render → "New +" → "Web Service"**

**2. Configuration :**

-   **Build Command :**

    ```bash
    composer install --no-dev --optimize-autoloader && php bin/console cache:clear --env=prod && php bin/console asset-map:compile
    ```

-   **Start Command :**
    ```bash
    php -S 0.0.0.0:$PORT -t public
    ```

**3. Variables d'environnement :**

-   `APP_ENV` = `prod`
-   `APP_DEBUG` = `0`
-   `APP_SECRET` = (générer avec : `php -r "echo bin2hex(random_bytes(32));"`)
-   `DATABASE_URL` = (connecter une base PostgreSQL)

**4. Créer la Base de Données**

-   "New +" → "PostgreSQL"
-   Nom : `family-game-db`
-   Copier la "Internal Database URL"
-   Retour au service web → Ajouter la variable `DATABASE_URL`

---

### 5. Configuration Post-Déploiement

#### A. Exécuter les Migrations

Dans le Shell Render :

```bash
php bin/console doctrine:database:create --if-not-exists
php bin/console doctrine:migrations:migrate --no-interaction
```

#### B. Créer un Utilisateur Admin

```bash
php bin/console app:create-user admin@familygame.com admin123 --admin
```

#### C. Charger des Données de Test (Optionnel)

**⚠️ Attention :** Les fixtures ne fonctionnent qu'en environnement `dev`.

Pour charger en production :

```bash
APP_ENV=dev php bin/console doctrine:fixtures:load --no-interaction
```

Ou créez manuellement quelques produits via l'admin : `https://votre-app.onrender.com/admin`

---

### 6. Obtenir votre URL

Une fois le déploiement terminé :

**URL générée automatiquement :**

```
https://family-game-xxxx.onrender.com
```

**Personnaliser l'URL (optionnel) :**

-   Dashboard → Votre service → "Settings" → "Custom Domain"
-   Vous pouvez connecter votre propre domaine (ex: `familygame.fr`)

---

### 7. Configuration d'un Domaine Personnel (Optionnel)

#### A. Acheter un Domaine

Fournisseurs recommandés :

-   **OVH** (France) - À partir de 1€/an pour un `.fr`
-   **Namecheap** - À partir de 8$/an
-   **Cloudflare** - Prix de gros

#### B. Configurer le DNS

Chez votre registrar (OVH, Namecheap, etc.) :

**Enregistrements DNS à ajouter :**

```
Type: CNAME
Name: www
Value: family-game-xxxx.onrender.com

Type: A
Name: @
Value: [IP fournie par Render]
```

**Sur Render :**

-   Settings → Custom Domain
-   Ajouter : `familygame.fr` et `www.familygame.fr`
-   Render générera automatiquement le certificat SSL

**Délai de propagation :** 5 minutes à 48 heures

---

## 🔧 Résolution de Problèmes

### Erreur : "Build Failed"

**Vérifier les logs :**

-   Dashboard → Votre service → "Logs"

**Problèmes courants :**

1. **Extensions PHP manquantes :**

    ```bash
    # Ajouter dans composer.json
    "require": {
        "ext-pdo": "*",
        "ext-pdo_pgsql": "*"
    }
    ```

2. **Erreur Composer :**

    ```bash
    # Vérifier composer.json et composer.lock
    composer validate
    ```

3. **Cache non vidé :**
    - Shell → `php bin/console cache:clear --env=prod`

---

### Erreur : "Database Connection Failed"

**Vérifier la variable DATABASE_URL :**

```bash
# Dans le Shell Render
echo $DATABASE_URL
```

**Format attendu :**

```
postgresql://user:password@host:5432/database_name
```

**Si elle est vide :**

-   Dashboard → Service → Environment
-   Vérifier que `DATABASE_URL` est liée à la base de données

---

### Erreur 500 après Déploiement

**Consulter les logs :**

```bash
# Dans le Shell Render
tail -n 100 var/log/prod.log
```

**Vérifier les permissions :**

```bash
chmod -R 777 var/
```

**Vider le cache :**

```bash
php bin/console cache:clear --env=prod --no-warmup
php bin/console cache:warmup --env=prod
```

---

### Le Site se Met en Veille

**Problème :** Le plan gratuit de Render met le service en veille après 15 minutes d'inactivité.

**Solutions :**

1. **UptimeRobot (Gratuit) :**

    - Créer un compte sur https://uptimerobot.com
    - Ajouter votre URL : `https://family-game-xxxx.onrender.com`
    - Ping toutes les 5 minutes (gratuit)
    - Votre site restera toujours actif

2. **Passer au plan payant (7$/mois) :**
    - Pas de mise en veille
    - Performance améliorée
    - Support prioritaire

---

## 📊 Monitoring et Logs

### Consulter les Logs en Direct

**Dashboard Render → Votre service → "Logs"**

Types de logs :

-   **Build Logs** - Logs de compilation
-   **Deploy Logs** - Logs de déploiement
-   **Service Logs** - Logs d'exécution (erreurs PHP, requêtes)

### Logs Symfony

```bash
# Dans le Shell Render
tail -f var/log/prod.log
```

---

## 🔄 Mise à Jour du Site

### Déploiement Automatique (Configuré dans render.yaml)

Chaque fois que vous pushez sur GitHub, Render redéploie automatiquement :

```bash
# Faire des modifications localement
git add .
git commit -m "Fix: Correction du panier"
git push origin main
```

**Render va :**

1. Détecter le push
2. Lancer le build automatiquement
3. Redéployer le site (2-5 minutes)

### Déploiement Manuel

Si vous ne voulez pas de déploiement automatique :

**render.yaml :**

```yaml
autoDeploy: false # Changer à false
```

**Déployer manuellement :**

-   Dashboard → Service → "Manual Deploy" → "Deploy latest commit"

---

## ✅ Checklist de Déploiement

### Avant le Premier Déploiement

-   [ ] Code pushé sur GitHub
-   [ ] `render.yaml` créé et configuré
-   [ ] `.slugignore` créé
-   [ ] Compte Render créé
-   [ ] Repository connecté à Render

### Après le Déploiement

-   [ ] Site accessible via l'URL Render
-   [ ] Migrations exécutées
-   [ ] Utilisateur admin créé
-   [ ] Page d'accueil s'affiche correctement
-   [ ] Boutique accessible
-   [ ] Panier fonctionnel (test ajout produit)
-   [ ] Connexion admin testée (`/admin`)
-   [ ] Images s'affichent correctement
-   [ ] SSL actif (HTTPS)

### Configuration UptimeRobot (Optionnel)

-   [ ] Compte UptimeRobot créé
-   [ ] Monitor ajouté pour votre URL
-   [ ] Ping configuré (5 minutes)
-   [ ] Email d'alerte configuré

---

## 🎯 URLs à Tester

Une fois déployé, tester ces pages :

```
✅ https://votre-app.onrender.com/
✅ https://votre-app.onrender.com/boutique
✅ https://votre-app.onrender.com/blog
✅ https://votre-app.onrender.com/panier
✅ https://votre-app.onrender.com/login
✅ https://votre-app.onrender.com/register
✅ https://votre-app.onrender.com/admin (avec compte admin)
```

---

## 💡 Conseils pour la Présentation au Jury

### 1. Préparer une Démonstration

**Avant la présentation :**

-   Créer 3-4 produits avec images via `/admin`
-   Créer 1-2 articles de blog
-   Tester l'ajout au panier
-   Vérifier que tout fonctionne

**Pendant la présentation :**

-   Montrer le site en ligne (pas en local)
-   Démontrer l'ajout au panier
-   Se connecter à l'admin en direct
-   Créer un produit en live

### 2. Préparer les Accès

**Comptes à préparer :**

```
Admin :
Email : admin@familygame.com
Password : admin123

User :
Email : user@familygame.com
Password : user123
```

### 3. Avoir un Plan B

**Si le site est en veille :**

-   Ouvrir l'URL 5 minutes avant la présentation
-   Le site se réveillera automatiquement

**Si problème de connexion :**

-   Avoir des captures d'écran de backup
-   Pouvoir montrer le code source

---

## 📞 Support

**Documentation Render :**

-   https://render.com/docs
-   https://render.com/docs/deploy-symfony

**Community Render :**

-   https://community.render.com

**Symfony Deployment :**

-   https://symfony.com/doc/current/deployment.html

---

## 🎉 Félicitations !

Votre site est maintenant en ligne et accessible au monde entier !

**URL de votre site :** `https://family-game-xxxx.onrender.com`

**Prochaines étapes :**

1. ✅ Tester toutes les fonctionnalités
2. ✅ Ajouter des produits et articles
3. ✅ Configurer UptimeRobot
4. ✅ Partager l'URL avec le jury
5. ✅ Préparer votre présentation

---

**Bon déploiement ! 🚀**
