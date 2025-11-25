# 🎮 Family Game - Boutique & Blog

![Symfony](https://img.shields.io/badge/Symfony-7.2-000000?style=for-the-badge&logo=symfony)
![PHP](https://img.shields.io/badge/PHP-8.2-777BB4?style=for-the-badge&logo=php)
![Doctrine](https://img.shields.io/badge/Doctrine-ORM-FC6A31?style=for-the-badge)

Une application Symfony moderne combinant une boutique en ligne de jeux vidéo et un blog communautaire, avec un design néon futuriste et une interface utilisateur optimisée.

## 📋 Table des matières

-   [Fonctionnalités](#-fonctionnalités)
-   [Technologies](#-technologies)
-   [Prérequis](#-prérequis)
-   [Installation](#-installation)
-   [Configuration](#-configuration)
-   [Utilisation](#-utilisation)
-   [Structure du projet](#-structure-du-projet)
-   [Tests](#-tests)
-   [Contribution](#-contribution)
-   [Licence](#-licence)

## ✨ Fonctionnalités

### 🛒 Boutique

-   **Catalogue de produits** avec système de catégories
-   **Gestion du panier** en session avec badge en temps réel
-   **Page produit détaillée** avec informations complètes
-   **Système de stock** avec indicateurs visuels
-   **Ajout au panier AJAX** avec notifications stylisées
-   **Badge panier dynamique** avec animation pulse

### 📝 Blog

-   **Articles** avec catégories et auteur
-   **Page d'accueil** présentant les derniers articles
-   **Système de publication** avec dates

### 🔐 Authentification

-   **Système de connexion/inscription** complet
-   **Gestion des rôles** (User, Admin)
-   **Panel d'administration** EasyAdmin pour les administrateurs
-   **Protection des routes** sensibles

### 🎨 Design

-   **Thème néon futuriste** avec effets de lueur cyan/orange
-   **Animations CSS** (pulse, float, glow)
-   **Interface responsive** optimisée mobile/tablette
-   **Hero banner** avec logo animé et cadre personnalisé

### ⚙️ Administration

-   **EasyAdmin Dashboard** complet
-   **CRUD** pour Products, Categories, Users, Orders, Articles
-   **Fixtures** pour données de test (20 produits, 5 catégories)

## 🛠 Technologies

-   **Backend:** Symfony 7.2
-   **ORM:** Doctrine
-   **Base de données:** MySQL/MariaDB
-   **Admin Panel:** EasyAdminBundle
-   **Authentification:** Symfony Security
-   **Assets:** AssetMapper (Stimulus, Turbo)
-   **Fixtures:** DoctrineFixturesBundle
-   **Migrations:** DoctrineMigrationsBundle

## 📦 Prérequis

-   PHP 8.2 ou supérieur
-   Composer 2.x
-   MySQL 8.0 ou MariaDB 10.x
-   Symfony CLI (optionnel mais recommandé)
-   Node.js et npm (pour les assets frontend si nécessaire)

## 🚀 Installation

### 1. Cloner le repository

```bash
git clone https://github.com/votre-username/family-game-project.git
cd family-game-project
```

### 2. Installer les dépendances

```bash
composer install
```

### 3. Configurer la base de données

Créez un fichier `.env.local` à la racine du projet :

```env
DATABASE_URL="mysql://username:password@127.0.0.1:3306/family_game?serverVersion=8.0&charset=utf8mb4"
```

Remplacez `username` et `password` par vos identifiants MySQL.

### 4. Créer la base de données

```bash
php bin/console doctrine:database:create
php bin/console doctrine:migrations:migrate
```

### 5. Charger les fixtures (données de test)

```bash
php bin/console doctrine:fixtures:load
```

Cette commande créera :

-   5 catégories de jeux
-   20 produits avec descriptions et prix
-   1 utilisateur admin (voir section Configuration)

### 6. Lancer le serveur de développement

```bash
symfony server:start
```

Ou avec PHP natif :

```bash
php -S localhost:8000 -t public
```

L'application sera accessible sur `http://localhost:8000`

## ⚙️ Configuration

### Compte administrateur par défaut

Après avoir chargé les fixtures, vous pouvez vous connecter avec :

-   **Email:** admin@familygame.com
-   **Mot de passe:** admin123

Pour créer un nouvel administrateur :

```bash
php bin/console security:hash-password
# Entrez le mot de passe souhaité
# Créez ensuite l'utilisateur en base avec le hash et le rôle ROLE_ADMIN
```

### Assets et images

Placez vos images dans le dossier `public/images/` :

-   `logo.png` - Logo principal (utilisé dans le header et le hero banner)
-   `frame.png` - Cadre du hero banner (optionnel)

### Configuration du panier

Le panier utilise les sessions Symfony. Configuration dans `config/packages/framework.yaml` :

```yaml
framework:
    session:
        handler_id: null
        cookie_secure: auto
        cookie_samesite: lax
```

## 🎯 Utilisation

### Accès aux différentes sections

-   **Accueil:** `/` - Page d'accueil avec hero banner et derniers produits/articles
-   **Boutique:** `/boutique` - Liste complète des produits
-   **Produit:** `/produit/{slug}` - Page détaillée d'un produit
-   **Panier:** `/panier` - Gestion du panier d'achat
-   **Blog:** `/blog` - Liste des articles
-   **Article:** `/article/{slug}` - Lecture d'un article
-   **Connexion:** `/login` - Authentification
-   **Inscription:** `/register` - Créer un compte
-   **Admin:** `/admin` - Panel EasyAdmin (ROLE_ADMIN requis)

### Gestion du panier

Le panier offre les fonctionnalités suivantes :

```javascript
// Ajouter un produit (AJAX)
POST / panier / ajouter / { id };

// Modifier la quantité
POST / panier / modifier / { id };
Body: {
    quantity: number;
}

// Supprimer un produit
POST / panier / supprimer / { id };

// Vider le panier
POST / panier / vider;

// Obtenir le compteur (pour le badge)
GET / panier / count;
Response: {
    count: number;
}
```

### Services disponibles

#### CartService

```php
// Récupérer le service
$cartService = $this->container->get(CartService::class);

// Méthodes disponibles
$cartService->addProduct($product, $quantity);    // Ajouter un produit
$cartService->removeProduct($productId);          // Retirer un produit
$cartService->updateQuantity($productId, $qty);   // Modifier la quantité
$cartService->getCart();                          // Obtenir le panier complet
$cartService->getTotal();                         // Calculer le total
$cartService->getItemCount();                     // Nombre total d'articles
$cartService->clear();                            // Vider le panier
$cartService->isEmpty();                          // Vérifier si vide
```

## 📂 Structure du projet

```
family-game-project/
├── assets/                    # Assets frontend (JS, CSS)
│   ├── controllers/          # Stimulus controllers
│   ├── styles/              # Fichiers CSS
│   └── app.js               # Point d'entrée JS
├── bin/                      # Exécutables (console, phpunit)
├── config/                   # Configuration Symfony
│   ├── packages/            # Config des bundles
│   └── routes/              # Définition des routes
├── migrations/               # Migrations de base de données
├── public/                   # Répertoire web public
│   ├── images/              # Images (logo, frame, etc.)
│   └── index.php            # Point d'entrée
├── src/
│   ├── Controller/          # Controllers MVC
│   │   ├── Admin/          # Controllers EasyAdmin
│   │   ├── MainController.php
│   │   └── CartController.php
│   ├── Entity/              # Entités Doctrine
│   │   ├── Product.php
│   │   ├── Category.php
│   │   ├── User.php
│   │   ├── Order.php
│   │   ├── OrderItem.php
│   │   └── Article.php
│   ├── Repository/          # Repositories Doctrine
│   ├── Service/             # Services métier
│   │   └── CartService.php
│   ├── DataFixtures/        # Fixtures (données de test)
│   │   ├── ProductFixtures.php
│   │   └── CategoryFixtures.php
│   └── Kernel.php
├── templates/                # Templates Twig
│   ├── base.html.twig       # Template de base
│   ├── main/                # Templates pages principales
│   │   ├── home.html.twig
│   │   ├── shop.html.twig
│   │   ├── product_detail.html.twig
│   │   └── blog.html.twig
│   ├── cart/                # Templates panier
│   │   └── index.html.twig
│   └── security/            # Templates authentification
│       ├── login.html.twig
│       └── register.html.twig
├── tests/                    # Tests unitaires et fonctionnels
├── var/                      # Cache et logs
├── vendor/                   # Dépendances Composer
├── .env                      # Variables d'environnement (template)
├── composer.json             # Dépendances PHP
└── README.md                 # Ce fichier
```

## 🧪 Tests

Exécuter les tests PHPUnit :

```bash
php bin/phpunit
```

Pour des tests spécifiques :

```bash
php bin/phpunit tests/Controller/MainControllerTest.php
```

## 🎨 Personnalisation du design

### Couleurs principales

Les couleurs du thème néon sont définies dans les templates :

-   **Cyan néon:** `#00CCFF` - Éléments principaux, bordures, effets
-   **Orange/Rouge:** `#FF5733` - Accents, prix, CTA
-   **Fond sombre:** `#11111F` - Background principal
-   **Texte clair:** `#EAEAEA` - Texte par défaut
-   **Texte secondaire:** `#AAAAAA` - Texte de support

### Animations

Principales animations CSS disponibles :

-   `badgePulse` - Pulsation du badge panier
-   `logoFloat` - Flottement du logo
-   `neonPulse` - Effet néon pulsant
-   `starTwinkle` - Scintillement des étoiles

## 📱 Responsive Design

L'application est entièrement responsive avec des breakpoints :

-   **Desktop:** > 968px
-   **Tablette:** 768px - 968px
-   **Mobile:** < 768px
-   **Petit mobile:** < 480px

## 🔧 Commandes utiles

### Doctrine

```bash
# Créer une nouvelle migration
php bin/console make:migration

# Exécuter les migrations
php bin/console doctrine:migrations:migrate

# Créer une nouvelle entité
php bin/console make:entity

# Valider le schéma
php bin/console doctrine:schema:validate
```

### Cache

```bash
# Vider le cache
php bin/console cache:clear

# Warm up du cache
php bin/console cache:warmup
```

### Assets

```bash
# Compiler les assets (si utilisation de Webpack Encore)
npm run build

# Watch mode pour le développement
npm run watch
```

## 🤝 Contribution

Les contributions sont les bienvenues ! Pour contribuer :

1. Forkez le projet
2. Créez une branche pour votre fonctionnalité (`git checkout -b feature/AmazingFeature`)
3. Committez vos changements (`git commit -m 'Add some AmazingFeature'`)
4. Pushez vers la branche (`git push origin feature/AmazingFeature`)
5. Ouvrez une Pull Request

## 📝 Roadmap

Fonctionnalités prévues :

-   [ ] Système de paiement (Stripe/PayPal)
-   [ ] Gestion complète des commandes
-   [ ] Envoi d'emails de confirmation
-   [ ] Système de commentaires sur les articles
-   [ ] Wishlist / Liste de souhaits
-   [ ] Système de notation des produits
-   [ ] Recherche avancée avec filtres
-   [ ] Espace utilisateur avec historique des commandes
-   [ ] Intégration API externe pour prix/stock
-   [ ] Mode sombre/clair (toggle)

## 🐛 Problèmes connus

Aucun problème majeur connu actuellement. Si vous rencontrez un bug, merci de créer une issue sur GitHub.

## 📄 Licence

Ce projet est sous licence MIT. Voir le fichier `LICENSE` pour plus d'informations.

## 👨‍💻 Auteur

**Family Game Team**

-   GitHub: [@votre-username](https://github.com/votre-username)
-   Email: contact@familygame.com

## 🙏 Remerciements

-   Symfony Framework
-   EasyAdmin Bundle
-   Doctrine ORM
-   La communauté Symfony

---

**Bon développement ! 🚀**
