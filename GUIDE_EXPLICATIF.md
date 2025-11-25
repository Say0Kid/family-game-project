# 🎮 Family Game - Guide Explicatif du Projet

## 📖 Présentation Générale

**Family Game** est un site e-commerce dédié au gaming, développé avec le framework PHP Symfony 7.3. Il combine une boutique en ligne, un blog et un système d'administration complet.

---

## 🎯 Objectifs du Projet

### Fonctionnalités Principales

✅ **Boutique en ligne** - Vente de produits gaming (PC, périphériques, accessoires)  
✅ **Blog** - Articles et actualités sur le gaming  
✅ **Panier** - Gestion du panier en session avec mise à jour en temps réel  
✅ **Authentification** - Système de connexion/inscription sécurisé  
✅ **Dashboard utilisateur** - Historique des commandes et statistiques  
✅ **Administration** - Panel d'admin complet avec EasyAdmin  
✅ **Design moderne** - Thème cyberpunk avec animations et effets néon

---

## 🏗️ Architecture Technique

### Stack Technologique

```
┌─────────────────────────────────────────┐
│         FRONTEND (Templates)            │
│   Twig + CSS + JavaScript               │
├─────────────────────────────────────────┤
│         FRAMEWORK SYMFONY 7.3           │
│   Contrôleurs + Services + Entities     │
├─────────────────────────────────────────┤
│         DOCTRINE ORM                    │
│   Mapping Objet-Relationnel             │
├─────────────────────────────────────────┤
│         BASE DE DONNÉES MYSQL           │
│   6 Tables + Relations                  │
└─────────────────────────────────────────┘
```

### Technologies Utilisées

| Composant           | Technologie      | Version | Rôle                          |
| ------------------- | ---------------- | ------- | ----------------------------- |
| **Backend**         | PHP              | 8.3.14  | Langage serveur               |
| **Framework**       | Symfony          | 7.3.7   | Architecture MVC              |
| **Base de données** | MySQL            | 8.0     | Stockage des données          |
| **ORM**             | Doctrine         | 3.x     | Gestion base de données       |
| **Templates**       | Twig             | 3.x     | Moteur de templates           |
| **Admin**           | EasyAdmin        | 4.x     | Interface d'administration    |
| **Sécurité**        | Symfony Security | 7.3     | Authentification/Autorisation |

---

## 🗄️ Structure de la Base de Données

### Schéma Relationnel

```
┌─────────────┐
│    User     │
│  (4 users)  │
└──────┬──────┘
       │ 1:N
       │
┌──────▼──────┐       ┌──────────────┐
│    Order    │──1:N──│  OrderItem   │
│ (commandes) │       │   (lignes)   │
└─────────────┘       └──────┬───────┘
                             │ N:1
                             │
                    ┌────────▼────────┐
                    │    Product      │
                    │  (6 produits)   │
                    └────────┬────────┘
                             │ N:1
                             │
                    ┌────────▼────────┐
                    │    Category     │
                    │  (catégories)   │
                    └─────────────────┘

┌─────────────┐
│   Article   │
│ (3 articles)│
└──────┬──────┘
       │ N:1
       │
┌──────▼──────┐
│    User     │
│  (auteur)   │
└─────────────┘
```

### Tables Principales

**1. User** - Utilisateurs du site

-   `id` : Identifiant unique
-   `email` : Email (unique, utilisé pour la connexion)
-   `password` : Mot de passe haché avec bcrypt
-   `roles` : Rôles JSON (`ROLE_USER` ou `ROLE_ADMIN`)

**2. Product** - Produits en vente

-   `id` : Identifiant unique
-   `name` : Nom du produit
-   `slug` : URL friendly (généré automatiquement)
-   `description` : Description détaillée
-   `price` : Prix en centimes (ex: 99900 = 999,00 €)
-   `stock` : Quantité disponible
-   `image` : Nom du fichier image
-   `category_id` : Lien vers la catégorie

**3. Article** - Articles de blog

-   `id` : Identifiant unique
-   `title` : Titre de l'article
-   `slug` : URL friendly
-   `content` : Contenu HTML
-   `image` : Image de couverture
-   `is_published` : Statut de publication
-   `author_id` : Lien vers l'auteur (User)

**4. Order** - Commandes

-   `id` : Identifiant unique
-   `reference` : Référence unique (ex: ORD-20241124-1234)
-   `total_amount` : Montant total
-   `status` : Statut (pending, completed, cancelled)
-   `user_id` : Lien vers l'utilisateur

**5. OrderItem** - Lignes de commande

-   `id` : Identifiant unique
-   `order_ref_id` : Lien vers la commande
-   `product_id` : Lien vers le produit
-   `quantity` : Quantité commandée
-   `price` : Prix unitaire au moment de la commande

**6. Category** - Catégories de produits

-   `id` : Identifiant unique
-   `name` : Nom de la catégorie
-   `slug` : URL friendly

---

## 🔐 Système de Sécurité

### Niveaux de Protection

```
┌──────────────────────────────────────────────┐
│  1. AUTHENTIFICATION                         │
│  → Email + Mot de passe                      │
│  → Hachage bcrypt (coût 13)                  │
└──────────────────────────────────────────────┘
                    ↓
┌──────────────────────────────────────────────┐
│  2. AUTORISATION                             │
│  → Rôles : ROLE_USER / ROLE_ADMIN            │
│  → Contrôle d'accès par route                │
└──────────────────────────────────────────────┘
                    ↓
┌──────────────────────────────────────────────┐
│  3. PROTECTION CSRF                          │
│  → Token unique par formulaire               │
│  → Validation côté serveur                   │
└──────────────────────────────────────────────┘
                    ↓
┌──────────────────────────────────────────────┐
│  4. VALIDATION DES DONNÉES                   │
│  → Filtrage des entrées utilisateur          │
│  → Échappement des sorties (XSS)             │
└──────────────────────────────────────────────┘
```

### Exemple Concret : Connexion Sécurisée

**Étape 1 : Utilisateur saisit email/mot de passe**

```
Email : admin@familygame.com
Mot de passe : admin123
```

**Étape 2 : Symfony vérifie le token CSRF**

```php
if (!$csrfToken->isTokenValid('authenticate', $submittedToken)) {
    throw new InvalidCsrfTokenException();
}
```

**Étape 3 : Recherche de l'utilisateur dans la base**

```sql
SELECT * FROM user WHERE email = 'admin@familygame.com'
```

**Étape 4 : Vérification du mot de passe**

```php
$isValid = password_verify('admin123', $user->getPassword());
// Compare avec : $2y$13$7apuNXFFdgfI/6cyD16cLu...
```

**Étape 5 : Création de la session**

```php
$session->set('_security_main', serialize($token));
```

**Résultat : Utilisateur connecté avec son rôle ROLE_ADMIN**

---

## 🛒 Fonctionnement du Panier

### Architecture du Panier

Le panier utilise les **sessions PHP** pour stocker les produits :

```php
// Structure en session
$_SESSION['cart'] = [
    123 => [
        'product' => Product object,
        'quantity' => 2
    ],
    456 => [
        'product' => Product object,
        'quantity' => 1
    ]
];
```

### Cycle de Vie du Panier

```
┌─────────────────────────────────────────────────────┐
│  1. AJOUT PRODUIT                                   │
│  → Clic "Ajouter au panier"                         │
│  → Requête AJAX vers /panier/ajouter/{id}           │
└────────────────────┬────────────────────────────────┘
                     ↓
┌─────────────────────────────────────────────────────┐
│  2. TRAITEMENT CÔTÉ SERVEUR (CartService)           │
│  → Vérification du stock                            │
│  → Ajout/Mise à jour dans la session                │
│  → Calcul du total                                  │
└────────────────────┬────────────────────────────────┘
                     ↓
┌─────────────────────────────────────────────────────┐
│  3. RÉPONSE JSON                                    │
│  → { success: true, itemCount: 3, total: 299.97 }  │
└────────────────────┬────────────────────────────────┘
                     ↓
┌─────────────────────────────────────────────────────┐
│  4. MISE À JOUR DE L'INTERFACE                      │
│  → Badge du panier mis à jour                       │
│  → Message de confirmation affiché                  │
└─────────────────────────────────────────────────────┘
```

### Exemple Pratique

**Produit ajouté :**

-   Nom : "Souris Gaming RGB"
-   Prix : 4999 centimes → **49,99 €**
-   Quantité : 2

**Calcul du total :**

```php
$itemTotal = (4999 / 100) * 2 = 99.98 €
```

**Persistance :**

-   Stocké en session (pas en base de données)
-   Disponible tant que la session est active
-   Converti en commande lors de la validation

---

## 👤 Dashboard Utilisateur

### Fonctionnalités

Le dashboard utilisateur (`/dashboard`) affiche :

**📊 Statistiques Personnelles**

```
┌─────────────────────┐  ┌─────────────────────┐
│  Commandes Totales  │  │   Total Dépensé     │
│         8           │  │      1 247,50 €     │
└─────────────────────┘  └─────────────────────┘

┌─────────────────────┐  ┌─────────────────────┐
│   En Attente        │  │    Complétées       │
│         2           │  │          6          │
└─────────────────────┘  └─────────────────────┘
```

**📋 Historique des Commandes**

| Référence         | Date       | Montant  | Statut        | Actions    |
| ----------------- | ---------- | -------- | ------------- | ---------- |
| ORD-20241120-5678 | 20/11/2024 | 299,99 € | ✅ Complété   | 👁️ Détails |
| ORD-20241118-3456 | 18/11/2024 | 149,50 € | ⏳ En attente | 👁️ Détails |

**Protection :**

-   Route protégée par `#[IsGranted('ROLE_USER')]`
-   Seul l'utilisateur connecté voit ses propres commandes

---

## ⚙️ Panel d'Administration

### EasyAdmin - Interface Complète

L'administration (`/admin`) est réservée aux utilisateurs avec **ROLE_ADMIN**.

**Menu d'administration :**

```
📊 Tableau de bord
├── 📦 Produits (6)
│   ├── Créer un produit
│   ├── Modifier
│   ├── Supprimer
│   └── Upload image
│
├── 📰 Articles (3)
│   ├── Créer un article
│   ├── Modifier
│   ├── Publier/Dépublier
│   └── Upload image
│
├── 🏷️ Catégories
│   ├── Créer une catégorie
│   └── Gérer les slugs
│
├── 🛒 Commandes
│   ├── Voir les commandes
│   ├── Changer le statut
│   └── Voir les détails
│
└── 👥 Utilisateurs (4)
    ├── Voir les utilisateurs
    ├── Modifier les rôles
    └── Réinitialiser mot de passe
```

### Fonctionnalités Clés

**1. Gestion des Produits**

-   Ajout/Modification/Suppression
-   Upload d'images (PNG, JPG, WebP)
-   Gestion du stock
-   Prix en centimes (conversion automatique)
-   Génération automatique des slugs

**2. Gestion des Articles**

-   Éditeur de texte riche
-   Publication/Dépublication
-   Upload d'images de couverture
-   Attribution automatique de l'auteur

**3. Gestion des Commandes**

-   Visualisation des commandes
-   Changement de statut (pending → completed)
-   Détails des produits commandés

---

## 🎨 Design Cyberpunk

### Palette de Couleurs

```css
Couleur Principale : #00CCFF (Cyan néon)
━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━

Couleur Secondaire : #FF5733 (Orange/Rouge)
━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━

Couleur Accent : #FF1493 (Rose vif)
━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━

Fond Principal : #11111F (Noir profond)
■■■■■■■■■■■■■■■■■■■■■■■■■■■■■■■■■■■

Fond Cartes : #1A1A2E (Gris foncé)
■■■■■■■■■■■■■■■■■■■■■■■■■■■■■■■■■■■
```

### Effets Visuels

**Effet Néon :**

```css
box-shadow: 0 0 10px rgba(0, 204, 255, 0.5), 0 0 20px rgba(0, 204, 255, 0.3),
    0 0 30px rgba(0, 204, 255, 0.1);
```

**Dégradés :**

```css
background: linear-gradient(135deg, #00ccff, #ff5733);
```

**Animations :**

-   Effet de glitch sur le titre
-   Défilement de la bannière "Live Stats"
-   Hover avec glow sur les cartes produits
-   Transitions fluides (0.3s ease)

---

## 📱 Responsive Design

### Breakpoints

| Écran        | Largeur        | Adaptations                            |
| ------------ | -------------- | -------------------------------------- |
| **Desktop**  | > 1024px       | Navigation complète, grille 4 colonnes |
| **Tablette** | 768px - 1024px | Grille 3 colonnes, menu burger         |
| **Mobile**   | < 768px        | Grille 1-2 colonnes, menu burger       |

### Menu Burger (≤ 1024px)

```
État Fermé :          État Ouvert :
┌─────────────┐       ┌─────────────┐
│ [≡]         │       │ [✕]   Menu  │
└─────────────┘       ├─────────────┤
                      │ Accueil     │
                      │ Boutique    │
                      │ Blog        │
                      │ Panier      │
                      │ Dashboard   │
                      └─────────────┘
```

**Animation :**

-   Slide depuis la droite (right: -100% → right: 0)
-   Transition : 0.3s ease
-   Overlay semi-transparent sur le contenu

---

## 🚀 Fonctionnalités Avancées

### 1. Génération Automatique de Slugs

**Problème :** Les URLs avec espaces ou caractères spéciaux ne sont pas SEO-friendly.

**Solution :**

```php
"Souris Gaming RGB" → "souris-gaming-rgb"
"PC Master Race : Le Guide" → "pc-master-race-le-guide"
```

**Code :**

```php
#[ORM\PrePersist]
#[ORM\PreUpdate]
public function generateSlug(): void {
    if (empty($this->slug)) {
        $this->slug = $this->slugify($this->name);
    }
}
```

### 2. Prix en Centimes

**Problème :** Les décimales en base de données peuvent causer des erreurs d'arrondi.

**Solution :** Stocker les prix en centimes (entiers)

```
Base de données : 99900 (int)
Affichage : 999,00 € (float)
```

**Code Twig :**

```twig
{{ (product.price / 100)|number_format(2, ',', ' ') }} €
```

### 3. Upload d'Images Sécurisé

**Vérifications :**

-   ✅ Type MIME vérifié (image/jpeg, image/png, image/webp)
-   ✅ Taille limitée (5 Mo max)
-   ✅ Nom de fichier randomisé (évite les conflits)
-   ✅ Stockage dans `public/uploads/`

**Exemple :**

```
Fichier original : mon_produit.jpg
Fichier stocké : a3f7b92c1e45d8f6.jpg
```

---

## 📈 Statistiques du Projet

### Chiffres Clés

```
📊 Lignes de Code
├── PHP (Controllers + Entities + Services) : ~2000 lignes
├── Twig (Templates) : ~1500 lignes
├── CSS : ~800 lignes
└── JavaScript : ~300 lignes

📁 Fichiers
├── 6 Entités (User, Product, Article, Category, Order, OrderItem)
├── 8 Contrôleurs (Main, Cart, Dashboard, Security, Registration, Admin...)
├── 15+ Templates Twig
└── 6 CRUD Controllers EasyAdmin

🗄️ Base de Données
├── 6 Tables
├── 4 Utilisateurs (2 admins, 2 users)
├── 6 Produits avec images
├── 3 Articles publiés
└── Plusieurs commandes de test
```

---

## 🛠️ Installation et Démarrage

### Prérequis

-   PHP 8.3 ou supérieur
-   Composer (gestionnaire de dépendances PHP)
-   MySQL 8.0 ou supérieur
-   Serveur web (Apache/Nginx) ou PHP built-in server

### Installation

**1. Cloner le projet**

```bash
git clone https://github.com/username/family-game-project.git
cd family-game-project
```

**2. Installer les dépendances**

```bash
composer install
```

**3. Configurer la base de données**

```bash
# Modifier .env avec vos identifiants MySQL
DATABASE_URL="mysql://user:password@127.0.0.1:3306/family_game?serverVersion=8.0"
```

**4. Créer la base de données**

```bash
php bin/console doctrine:database:create
php bin/console doctrine:migrations:migrate
```

**5. Créer un utilisateur admin**

```bash
php bin/console app:create-user admin@familygame.com admin123 --admin
```

**6. Démarrer le serveur**

```bash
php -S 127.0.0.1:8000 -t public
```

**7. Accéder au site**

-   Site public : `http://127.0.0.1:8000`
-   Administration : `http://127.0.0.1:8000/admin`

---

## 🎯 Comptes de Test

### Utilisateurs Disponibles

**Administrateur :**

```
Email : admin@familygame.com
Mot de passe : admin123
Rôle : ROLE_ADMIN
Accès : Tout le site + Panel admin
```

**Utilisateur Normal :**

```
Email : test@example.com
Mot de passe : test123
Rôle : ROLE_USER
Accès : Site public + Dashboard utilisateur
```

---

## 📚 Pages du Site

### Pages Publiques (Accessibles à tous)

| Page                 | Route               | Description                                    |
| -------------------- | ------------------- | ---------------------------------------------- |
| **Accueil**          | `/`                 | Page d'accueil avec derniers produits/articles |
| **Boutique**         | `/boutique`         | Liste de tous les produits                     |
| **Détail Produit**   | `/produit/{slug}`   | Fiche détaillée d'un produit                   |
| **Blog**             | `/blog`             | Liste des articles                             |
| **Article**          | `/article/{slug}`   | Lecture d'un article                           |
| **Panier**           | `/panier`           | Contenu du panier                              |
| **Connexion**        | `/login`            | Formulaire de connexion                        |
| **Inscription**      | `/register`         | Formulaire d'inscription                       |
| **Contact**          | `/contact`          | Formulaire de contact                          |
| **Mentions Légales** | `/mentions-legales` | Mentions légales                               |
| **CGV**              | `/cgv`              | Conditions générales de vente                  |

### Pages Utilisateur (ROLE_USER requis)

| Page                | Route                      | Description                 |
| ------------------- | -------------------------- | --------------------------- |
| **Dashboard**       | `/dashboard`               | Tableau de bord utilisateur |
| **Détail Commande** | `/dashboard/commande/{id}` | Détails d'une commande      |

### Pages Admin (ROLE_ADMIN requis)

| Page                | Route                                                                  | Description              |
| ------------------- | ---------------------------------------------------------------------- | ------------------------ |
| **Dashboard Admin** | `/admin`                                                               | Tableau de bord admin    |
| **Produits**        | `/admin?crudAction=index&crudControllerFqcn=...ProductCrudController`  | Gestion des produits     |
| **Articles**        | `/admin?crudAction=index&crudControllerFqcn=...ArticleCrudController`  | Gestion des articles     |
| **Catégories**      | `/admin?crudAction=index&crudControllerFqcn=...CategoryCrudController` | Gestion des catégories   |
| **Commandes**       | `/admin?crudAction=index&crudControllerFqcn=...OrderCrudController`    | Gestion des commandes    |
| **Utilisateurs**    | `/admin?crudAction=index&crudControllerFqcn=...UserCrudController`     | Gestion des utilisateurs |

---

## 🔍 Points Techniques Importants

### 1. Architecture MVC

```
Requête HTTP
    ↓
Router (routes.yaml)
    ↓
Controller (MainController.php)
    ↓
Service/Repository (CartService.php, ProductRepository.php)
    ↓
Entity (Product.php)
    ↓
Doctrine ORM
    ↓
Base de données MySQL
    ↓
Réponse (via Template Twig)
```

### 2. Injection de Dépendances

Symfony utilise l'injection de dépendances automatique :

```php
public function index(
    ProductRepository $productRepository,
    CartService $cartService,
    EntityManagerInterface $entityManager
): Response {
    // Symfony injecte automatiquement les dépendances
}
```

### 3. Doctrine ORM

**Avantages :**

-   Pas de requêtes SQL manuelles
-   Protection contre l'injection SQL
-   Mapping automatique Objet ↔ Table
-   Migrations de schéma automatiques

**Exemple :**

```php
// Au lieu de :
$sql = "SELECT * FROM product WHERE price < 10000";

// On écrit :
$products = $productRepository->createQueryBuilder('p')
    ->where('p.price < :maxPrice')
    ->setParameter('maxPrice', 10000)
    ->getQuery()
    ->getResult();
```

---

## 💡 Concepts Clés à Retenir

### 1. Pourquoi Symfony ?

✅ **Framework mature et robuste** - Utilisé par des milliers d'entreprises  
✅ **Sécurité intégrée** - Protection CSRF, XSS, injection SQL  
✅ **Communauté active** - Documentation complète, nombreux bundles  
✅ **Bonnes pratiques** - Architecture MVC, SOLID principles  
✅ **Performance** - Cache intégré, optimisations

### 2. Pourquoi Bcrypt pour les mots de passe ?

✅ **Irréversible** - Impossible de retrouver le mot de passe original  
✅ **Lent intentionnellement** - Protège contre les attaques par force brute  
✅ **Salt automatique** - Chaque mot de passe a un hash unique  
✅ **Coût ajustable** - Peut être augmenté avec la puissance des ordinateurs

### 3. Pourquoi les prix en centimes ?

✅ **Précision** - Les entiers évitent les erreurs d'arrondi  
✅ **Performance** - Calculs plus rapides qu'avec des décimales  
✅ **Compatibilité** - Standard dans l'e-commerce (Stripe, PayPal...)

**Exemple d'erreur évitée :**

```php
// Avec décimales (float) :
0.1 + 0.2 = 0.30000000000000004 ❌

// Avec centimes (int) :
10 + 20 = 30 ✅
```

---

## 📊 Diagramme de Flux Complet

### Achat d'un Produit (Du début à la fin)

```
1. Visiteur sur la page d'accueil
   ↓
2. Clic sur "Boutique"
   ↓
3. Recherche d'un produit → GET /boutique
   ↓
4. Clic sur "Voir détails" → GET /produit/souris-gaming-rgb
   ↓
5. Clic "Ajouter au panier" (quantité: 2)
   ↓
6. Requête AJAX → POST /panier/ajouter/123
   ↓
7. CartService vérifie le stock (10 disponibles)
   ↓
8. Ajout en session : cart[123] = {product: ..., quantity: 2}
   ↓
9. Calcul du total : (4999 / 100) * 2 = 99,98 €
   ↓
10. Réponse JSON : {success: true, itemCount: 2, total: 99.98}
    ↓
11. Mise à jour du badge panier : "2"
    ↓
12. Visiteur clique sur l'icône panier → GET /panier
    ↓
13. Affichage du panier avec 2 produits
    ↓
14. Clic "Valider la commande"
    ↓
15. Redirection vers /login (si non connecté)
    ↓
16. Connexion avec email/password
    ↓
17. Vérification CSRF + Bcrypt
    ↓
18. Session créée → Utilisateur connecté
    ↓
19. Retour au panier
    ↓
20. Confirmation de commande
    ↓
21. Création de l'Order en base de données
    ↓
22. Création des OrderItem (liens produits)
    ↓
23. Vidage du panier en session
    ↓
24. Redirection vers /dashboard
    ↓
25. Affichage de la commande dans l'historique
```

---

## 🎓 Questions Fréquentes du Jury

### Q1 : Pourquoi avoir choisi Symfony ?

**Réponse :** Symfony est un framework PHP professionnel utilisé dans l'industrie. Il offre une structure MVC claire, une sécurité robuste intégrée, et une documentation complète. C'est le framework le plus mature pour PHP.

### Q2 : Comment gérez-vous la sécurité des mots de passe ?

**Réponse :** Les mots de passe sont hachés avec bcrypt (coût 13), un algorithme de hachage lent et coûteux qui protège contre les attaques par force brute. Le mot de passe n'est jamais stocké en clair. Chaque hash inclut un "salt" unique généré automatiquement.

### Q3 : Qu'est-ce qu'une attaque CSRF et comment vous en protégez-vous ?

**Réponse :** CSRF (Cross-Site Request Forgery) est une attaque où un site malveillant fait exécuter des actions à l'insu de l'utilisateur. Symfony génère un token unique pour chaque formulaire, validé côté serveur. Sans ce token, la requête est rejetée.

### Q4 : Pourquoi utiliser un ORM comme Doctrine ?

**Réponse :** Doctrine protège contre l'injection SQL en utilisant des requêtes préparées. Il automatise le mapping entre les objets PHP et les tables SQL, facilite les migrations de schéma, et améliore la maintenabilité du code.

### Q5 : Comment fonctionne le système de rôles ?

**Réponse :** Symfony utilise une hiérarchie de rôles. `ROLE_ADMIN` hérite automatiquement de `ROLE_USER`. Chaque route peut être protégée avec `#[IsGranted('ROLE_X')]`. Les utilisateurs sans le bon rôle reçoivent une erreur 403 (Accès Refusé).

### Q6 : Pourquoi stocker le panier en session et non en base de données ?

**Réponse :** Le panier en session est temporaire et ne nécessite pas de stockage permanent. C'est plus rapide (pas de requêtes SQL) et évite de polluer la base avec des paniers abandonnés. Le panier devient une commande (Order) seulement lors de la validation.

### Q7 : Comment assurez-vous que les données utilisateur sont valides ?

**Réponse :** Validation à plusieurs niveaux :

1. **Frontend** : Attributs HTML (`required`, `type="email"`, `minlength`)
2. **Backend** : Vérifications PHP dans les contrôleurs
3. **Base de données** : Contraintes (UNIQUE, NOT NULL, FOREIGN KEY)
4. **Doctrine** : Annotations de validation (`@Assert\NotBlank`, `@Assert\Email`)

### Q8 : Qu'est-ce qu'un slug et pourquoi l'utiliser ?

**Réponse :** Un slug est une URL friendly générée à partir du titre :

-   `"Souris Gaming RGB"` → `"souris-gaming-rgb"`
-   Améliore le SEO (référencement Google)
-   Plus lisible qu'un ID numérique (`/produit/souris-gaming-rgb` vs `/produit/123`)
-   Généré automatiquement avec `#[ORM\PrePersist]`

---

## ✅ Checklist de Présentation

### Avant la Présentation

-   [ ] Serveur de développement démarré (`php -S 127.0.0.1:8000 -t public`)
-   [ ] Base de données à jour avec données de test
-   [ ] Comptes admin et user créés
-   [ ] Screenshots préparés (code + interface)
-   [ ] Documentation imprimée ou en PDF

### Démonstration Live

**Partie 1 : Frontend (5 min)**

-   [ ] Page d'accueil → Montrer le design cyberpunk
-   [ ] Boutique → Afficher les produits avec images
-   [ ] Ajouter au panier → Démontrer l'AJAX
-   [ ] Panier → Montrer le calcul du total

**Partie 2 : Authentification (3 min)**

-   [ ] Inscription → Créer un nouveau compte
-   [ ] Connexion → Se connecter avec un compte existant
-   [ ] Dashboard → Afficher les statistiques utilisateur

**Partie 3 : Administration (5 min)**

-   [ ] Se connecter en admin
-   [ ] Panel EasyAdmin → Montrer toutes les sections
-   [ ] Créer un produit → Upload d'image + slug automatique
-   [ ] Gérer les commandes → Changer le statut

**Partie 4 : Code (7 min)**

-   [ ] security.yaml → Expliquer l'authentification
-   [ ] User.php → Montrer les interfaces de sécurité
-   [ ] CartService.php → Logique du panier
-   [ ] DashboardController.php → Protection par rôle

---

## 📌 Conclusion

**Family Game** est un site e-commerce complet démontrant :

✅ Maîtrise du framework Symfony 7.3  
✅ Architecture MVC propre et maintenable  
✅ Sécurité multicouche (authentification, CSRF, bcrypt)  
✅ Gestion avancée du panier en session  
✅ Interface d'administration professionnelle  
✅ Design moderne et responsive  
✅ Bonnes pratiques de développement web

**Technologies maîtrisées :**

-   PHP 8.3 (backend)
-   Symfony 7.3 (framework)
-   MySQL 8.0 (base de données)
-   Doctrine ORM (mapping objet-relationnel)
-   Twig (templates)
-   JavaScript/AJAX (interactions dynamiques)
-   CSS (design responsive)
-   EasyAdmin (administration)

**Points forts du projet :**

-   Code structuré et commenté
-   Sécurité au cœur du développement
-   Interface utilisateur intuitive
-   Panel d'administration complet
-   Responsive design (mobile/tablette/desktop)

---

**Date de création :** 24 novembre 2024  
**Version :** 1.0  
**Framework :** Symfony 7.3.7  
**Auteur :** Projet Family Game

---

## 📞 Ressources Complémentaires

-   **Documentation Symfony :** https://symfony.com/doc/current/index.html
-   **Doctrine ORM :** https://www.doctrine-project.org/projects/orm.html
-   **EasyAdmin :** https://symfony.com/bundles/EasyAdminBundle/current/index.html
-   **Sécurité Symfony :** https://symfony.com/doc/current/security.html
-   **Twig :** https://twig.symfony.com/doc/3.x/

---

_Ce document est conçu pour être présenté au jury lors de la soutenance du projet. Il explique de manière claire et pédagogique toutes les fonctionnalités, choix techniques et concepts mis en œuvre._
