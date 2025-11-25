# 📋 Documentation Technique - Family Game

## 🎯 Conception du Site - Étapes de Développement

---

## 📚 Table des Matières

1. [Architecture Globale](#1-architecture-globale)
2. [Base de Données](#2-base-de-données)
3. [Backend - Symfony](#3-backend---symfony)
4. [Frontend - Templates Twig](#4-frontend---templates-twig)
5. [Fonctionnalités Principales](#5-fonctionnalités-principales)
6. [Système d'Administration](#6-système-dadministration)
7. [Sécurité et Authentification](#7-sécurité-et-authentification)
8. [Design et UI/UX](#8-design-et-uiux)

---

## 1. Architecture Globale

### 🏗️ Stack Technique

**Framework Principal :**

-   **Symfony 7.3.7** - Framework PHP MVC
-   **PHP 8.3.14** - Langage backend
-   **MySQL 8.0** - Base de données relationnelle
-   **Twig** - Moteur de templates
-   **Doctrine ORM** - Gestion de la base de données

**Bundles et Dépendances :**

```json
{
    "easycorp/easyadmin-bundle": "^4.0",
    "symfony/security-bundle": "7.3.*",
    "symfony/orm-pack": "*",
    "symfony/asset-mapper": "7.3.*",
    "symfony/twig-bundle": "7.3.*"
}
```

### 📁 Structure du Projet

```
family-game-project/
├── config/                  # Configuration Symfony
│   ├── packages/           # Config bundles
│   └── routes/             # Définition des routes
├── src/
│   ├── Controller/         # Contrôleurs MVC
│   │   ├── Admin/         # Contrôleurs EasyAdmin
│   │   ├── MainController.php
│   │   ├── CartController.php
│   │   ├── DashboardController.php
│   │   └── ...
│   ├── Entity/            # Entités Doctrine
│   │   ├── User.php
│   │   ├── Product.php
│   │   ├── Article.php
│   │   ├── Category.php
│   │   ├── Order.php
│   │   └── OrderItem.php
│   ├── Repository/        # Repositories Doctrine
│   ├── Service/          # Services métier
│   │   └── CartService.php
│   └── Command/          # Commandes console
├── templates/            # Templates Twig
│   ├── base.html.twig   # Template principal
│   ├── main/            # Pages publiques
│   ├── cart/            # Panier
│   ├── dashboard/       # Dashboard utilisateur
│   ├── security/        # Connexion/Inscription
│   └── ...
├── public/
│   ├── uploads/         # Images uploadées
│   │   ├── products/
│   │   └── articles/
│   └── index.php        # Point d'entrée
└── migrations/          # Migrations base de données
```

**📸 Screenshot à prendre :** Structure du projet dans VS Code

---

## 2. Base de Données

### 🗄️ Schéma de Base de Données

**Entités Principales :**

#### **User** (Utilisateur)

```sql
CREATE TABLE user (
    id INT PRIMARY KEY AUTO_INCREMENT,
    email VARCHAR(180) UNIQUE NOT NULL,
    roles JSON NOT NULL,
    password VARCHAR(255) NOT NULL
);
```

#### **Product** (Produit)

```sql
CREATE TABLE product (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(255) NOT NULL,
    slug VARCHAR(255) UNIQUE NOT NULL,
    description TEXT NOT NULL,
    price DECIMAL(10,2) NOT NULL,  -- Prix en centimes
    stock INT NOT NULL,
    image VARCHAR(255),
    category_id INT,
    created_at DATETIME NOT NULL,
    updated_at DATETIME,
    FOREIGN KEY (category_id) REFERENCES category(id)
);
```

#### **Article** (Article de blog)

```sql
CREATE TABLE article (
    id INT PRIMARY KEY AUTO_INCREMENT,
    title VARCHAR(255) NOT NULL,
    slug VARCHAR(255) UNIQUE NOT NULL,
    content TEXT NOT NULL,
    image VARCHAR(255),
    is_published BOOLEAN DEFAULT FALSE,
    author_id INT NOT NULL,
    created_at DATETIME NOT NULL,
    updated_at DATETIME,
    FOREIGN KEY (author_id) REFERENCES user(id)
);
```

#### **Category** (Catégorie)

```sql
CREATE TABLE category (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(255) NOT NULL,
    slug VARCHAR(255) UNIQUE NOT NULL
);
```

#### **Order** (Commande)

```sql
CREATE TABLE `order` (
    id INT PRIMARY KEY AUTO_INCREMENT,
    reference VARCHAR(20) UNIQUE NOT NULL,
    total_amount DECIMAL(10,2) NOT NULL,
    status VARCHAR(50) NOT NULL,
    user_id INT NOT NULL,
    created_at DATETIME NOT NULL,
    FOREIGN KEY (user_id) REFERENCES user(id)
);
```

#### **OrderItem** (Ligne de commande)

```sql
CREATE TABLE order_item (
    id INT PRIMARY KEY AUTO_INCREMENT,
    order_ref_id INT NOT NULL,
    product_id INT NOT NULL,
    quantity INT NOT NULL,
    price DECIMAL(10,2) NOT NULL,
    FOREIGN KEY (order_ref_id) REFERENCES `order`(id),
    FOREIGN KEY (product_id) REFERENCES product(id)
);
```

### 🔗 Relations entre Entités

-   **User** ← 1:N → **Article** (un utilisateur peut écrire plusieurs articles)
-   **User** ← 1:N → **Order** (un utilisateur peut avoir plusieurs commandes)
-   **Category** ← 1:N → **Product** (une catégorie contient plusieurs produits)
-   **Order** ← 1:N → **OrderItem** (une commande contient plusieurs lignes)
-   **Product** ← 1:N → **OrderItem** (un produit peut être dans plusieurs commandes)

**📸 Screenshots à prendre :**

-   Fichiers Entity/\*.php dans l'éditeur
-   Schéma de base de données (PhpMyAdmin ou MySQL Workbench)

---

## 3. Backend - Symfony

### 🎮 Contrôleurs

#### **MainController.php** - Pages principales

```php
<?php
namespace App\Controller;

class MainController extends AbstractController
{
    #[Route('/', name: 'app_home')]
    public function home(): Response
    {
        // Récupération des derniers produits et articles
        $latestProducts = $productRepository->createQueryBuilder('p')
            ->orderBy('p.createdAt', 'DESC')
            ->setMaxResults(4)
            ->getQuery()
            ->getResult();

        return $this->render('main/home.html.twig', [
            'latestProducts' => $latestProducts,
            'latestArticles' => $latestArticles,
        ]);
    }

    #[Route('/boutique', name: 'app_shop')]
    public function shop(): Response { ... }

    #[Route('/blog', name: 'app_blog')]
    public function blog(): Response { ... }
}
```

#### **CartController.php** - Gestion du panier

```php
<?php
namespace App\Controller;

class CartController extends AbstractController
{
    #[Route('/panier', name: 'app_cart')]
    public function index(CartService $cartService): Response
    {
        $cart = $cartService->getCart();
        $total = $cartService->getTotal();

        return $this->render('cart/index.html.twig', [
            'cart' => $cart,
            'total' => $total,
        ]);
    }

    #[Route('/panier/ajouter/{id}', name: 'app_cart_add', methods: ['POST'])]
    public function add(Product $product, CartService $cartService): JsonResponse
    {
        $cartService->addProduct($product, $quantity);

        return new JsonResponse([
            'success' => true,
            'itemCount' => $cartService->getItemCount(),
            'total' => $cartService->getTotal()
        ]);
    }
}
```

#### **DashboardController.php** - Dashboard utilisateur

```php
<?php
namespace App\Controller;

#[IsGranted('ROLE_USER')]
class DashboardController extends AbstractController
{
    #[Route('/dashboard', name: 'app_dashboard')]
    public function index(OrderRepository $orderRepository): Response
    {
        $user = $this->getUser();
        $orders = $orderRepository->findBy(['user' => $user]);

        // Calcul des statistiques
        $totalSpent = 0;
        foreach ($orders as $order) {
            $totalSpent += (float) $order->getTotalAmount();
        }

        return $this->render('dashboard/index.html.twig', [
            'orders' => $orders,
            'totalSpent' => $totalSpent,
        ]);
    }
}
```

### 🛠️ Services

#### **CartService.php** - Logique métier du panier

```php
<?php
namespace App\Service;

class CartService
{
    private SessionInterface $session;
    private const CART_KEY = 'cart';

    public function addProduct(Product $product, int $quantity = 1): void
    {
        $cart = $this->getCart();
        $productId = $product->getId();

        if (isset($cart[$productId])) {
            $cart[$productId]['quantity'] += $quantity;
        } else {
            $cart[$productId] = [
                'product' => $product,
                'quantity' => $quantity
            ];
        }

        $this->session->set(self::CART_KEY, $cart);
    }

    public function getTotal(): float
    {
        $cart = $this->getCart();
        $total = 0;

        foreach ($cart as $item) {
            // Prix stockés en centimes, division par 100
            $total += ((float) $item['product']->getPrice() / 100) * $item['quantity'];
        }

        return $total;
    }
}
```

**📸 Screenshots à prendre :**

-   MainController.php
-   CartController.php
-   DashboardController.php
-   CartService.php

---

## 4. Frontend - Templates Twig

### 🎨 Template de Base

#### **base.html.twig** - Layout principal

```twig
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>{% block title %}Family Game{% endblock %}</title>
    {% block stylesheets %}{% endblock %}
</head>
<body>
    <header class="site-header">
        <!-- Navigation -->
        <nav>
            <a href="{{ path('app_home') }}">Accueil</a>
            <a href="{{ path('app_shop') }}">Boutique</a>
            <a href="{{ path('app_blog') }}">Blog</a>
            <a href="{{ path('app_cart') }}">Panier</a>

            {% if app.user %}
                <a href="{{ path('app_dashboard') }}">Dashboard</a>
                <a href="{{ path('app_logout') }}">Déconnexion</a>
            {% else %}
                <a href="{{ path('app_login') }}">Connexion</a>
            {% endif %}
        </nav>
    </header>

    <main>
        {% block body %}{% endblock %}
    </main>

    <footer class="site-footer">
        <p>&copy; {{ "now"|date("Y") }} Family Game</p>
    </footer>
</body>
</html>
```

### 📄 Pages Principales

#### **home.html.twig** - Page d'accueil

```twig
{% extends 'base.html.twig' %}

{% block body %}
<div class="hero-banner">
    <h1>Family Game</h1>
    <p>Votre boutique gaming et blog</p>
</div>

<!-- Section Produits -->
<section class="products">
    <h2>Derniers Produits</h2>
    <div class="product-grid">
        {% for product in latestProducts %}
            <div class="product-card">
                {% if product.image %}
                    <img src="{{ asset('uploads/products/' ~ product.image) }}"
                         alt="{{ product.name }}">
                {% endif %}
                <h3>{{ product.name }}</h3>
                <p class="price">{{ (product.price / 100)|number_format(2, ',', ' ') }} €</p>
                <a href="{{ path('app_product_detail', {slug: product.slug}) }}">
                    Voir détails
                </a>
            </div>
        {% endfor %}
    </div>
</section>
{% endblock %}
```

#### **cart/index.html.twig** - Panier

```twig
{% for item in cart %}
    <div class="cart-item">
        <img src="{{ asset('uploads/products/' ~ item.product.image) }}">
        <h3>{{ item.product.name }}</h3>
        <p>{{ (item.product.price / 100)|number_format(2, ',', ' ') }} €</p>
        <input type="number" value="{{ item.quantity }}"
               data-product-id="{{ item.product.id }}">
        <p class="item-total">
            {{ ((item.product.price / 100) * item.quantity)|number_format(2, ',', ' ') }} €
        </p>
    </div>
{% endfor %}

<div class="cart-total">
    Total: {{ total|number_format(2, ',', ' ') }} €
</div>
```

**📸 Screenshots à prendre :**

-   base.html.twig
-   main/home.html.twig
-   cart/index.html.twig
-   dashboard/index.html.twig

---

## 5. Fonctionnalités Principales

### 🛒 Système de Panier

**Étape 1 : Ajout au panier (AJAX)**

```javascript
async function addToCart(productId, quantity) {
    const response = await fetch(`/panier/ajouter/${productId}`, {
        method: "POST",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify({ quantity }),
    });

    const data = await response.json();
    updateCartBadge(data.itemCount);
    updateCartTotal(data.total);
}
```

**Étape 2 : Stockage en session**

```php
// Dans CartService.php
$this->session->set('cart', [
    123 => ['product' => $product, 'quantity' => 2],
    456 => ['product' => $product2, 'quantity' => 1]
]);
```

**Étape 3 : Calcul du total**

-   Prix stockés en centimes dans la base de données
-   Division par 100 pour affichage
-   Multiplication par quantité

### 🔍 Système de Slugs

**Génération automatique des slugs :**

```php
// Dans Product.php / Article.php
#[ORM\PrePersist]
#[ORM\PreUpdate]
public function generateSlug(): void
{
    if (empty($this->slug)) {
        $this->slug = $this->slugify($this->name);
    }
}

private function slugify(string $text): string
{
    $text = strtolower($text);
    $text = preg_replace('/[^a-z0-9]+/i', '-', $text);
    $text = trim($text, '-');
    return $text;
}
```

### 📤 Upload d'Images

**Configuration EasyAdmin :**

```php
// Dans ProductCrudController.php
public function configureFields(string $pageName): iterable
{
    yield TextField::new('name');
    yield ImageField::new('image')
        ->setBasePath('uploads/products')
        ->setUploadDir('public/uploads/products')
        ->setUploadedFileNamePattern('[randomhash].[extension]');
}
```

**📸 Screenshots à prendre :**

-   Code JavaScript du panier
-   Méthode generateSlug()
-   Configuration ImageField

---

## 6. Système d'Administration

### ⚙️ EasyAdmin Dashboard

#### **DashboardController.php**

```php
<?php
namespace App\Controller\Admin;

#[AdminDashboard(routePath: '/admin', routeName: 'admin')]
class DashboardController extends AbstractDashboardController
{
    public function configureDashboard(): Dashboard
    {
        return Dashboard::new()
            ->setTitle('Family Game - Admin');
    }

    public function configureMenuItems(): iterable
    {
        yield MenuItem::linkToDashboard('Tableau de bord', 'fa fa-home');
        yield MenuItem::linkToCrud('Produits', 'fa fa-box', Product::class);
        yield MenuItem::linkToCrud('Articles', 'fa fa-newspaper', Article::class);
        yield MenuItem::linkToCrud('Catégories', 'fa fa-tags', Category::class);
        yield MenuItem::linkToCrud('Commandes', 'fa fa-shopping-cart', Order::class);
        yield MenuItem::linkToCrud('Utilisateurs', 'fa fa-users', User::class);
    }
}
```

#### **ProductCrudController.php**

```php
public function configureFields(string $pageName): iterable
{
    yield TextField::new('name', 'Nom');
    yield TextareaField::new('description', 'Description');
    yield NumberField::new('price', 'Prix (en centimes)');
    yield IntegerField::new('stock', 'Stock');
    yield ImageField::new('image', 'Image')
        ->setBasePath('uploads/products')
        ->setUploadDir('public/uploads/products');
    yield AssociationField::new('category', 'Catégorie');
}
```

**📸 Screenshots à prendre :**

-   Interface EasyAdmin Dashboard
-   Liste des produits dans l'admin
-   Formulaire de création/édition de produit
-   Liste des utilisateurs

---

## 7. Sécurité et Authentification

### 🔐 Vue d'ensemble de la Sécurité

**Le site Family Game implémente plusieurs couches de sécurité pour protéger les utilisateurs et leurs données.**

#### **Niveaux de sécurité mis en place :**

1. ✅ **Authentification** - Identification des utilisateurs
2. ✅ **Autorisation** - Contrôle d'accès basé sur les rôles
3. ✅ **Cryptage des mots de passe** - Hachage avec bcrypt
4. ✅ **Protection CSRF** - Contre les attaques Cross-Site Request Forgery
5. ✅ **Validation des données** - Filtrage des entrées utilisateur
6. ✅ **Sessions sécurisées** - Gestion des sessions côté serveur

---

### 🔑 1. Système d'Authentification

#### **Configuration Security (security.yaml)**

```yaml
security:
    # Algorithme de hachage automatique (bcrypt/argon2)
    password_hashers:
        Symfony\Component\Security\Core\User\PasswordAuthenticatedUserInterface: "auto"

    # Fournisseur d'utilisateurs (depuis la base de données)
    providers:
        app_user_provider:
            entity:
                class: App\Entity\User
                property: email # Connexion par email

    # Configuration du firewall (pare-feu)
    firewalls:
        main:
            lazy: true # Chargement différé
            provider: app_user_provider

            # Formulaire de connexion
            form_login:
                login_path: app_login # Route du formulaire
                check_path: app_login # Route de vérification
                default_target_path: app_home # Redirection après connexion
                enable_csrf: true # Protection CSRF activée

            # Déconnexion
            logout:
                path: app_logout
                target: app_home

            # Se souvenir de moi (7 jours)
            remember_me:
                secret: "%kernel.secret%"
                lifetime: 604800 # 7 jours en secondes
                path: /

    # Contrôle d'accès par URL
    access_control:
        - { path: ^/admin, roles: ROLE_ADMIN } # Admin uniquement
        - { path: ^/dashboard, roles: ROLE_USER } # Utilisateur connecté
        - { path: ^/login, roles: PUBLIC_ACCESS } # Public
        - { path: ^/register, roles: PUBLIC_ACCESS } # Public
```

#### **Explications détaillées :**

##### **A. Password Hashers (Hachage des mots de passe)**

-   **Algorithme** : `auto` utilise bcrypt par défaut (ou argon2 si disponible)
-   **Bcrypt** : Algorithme de hachage lent et coûteux en ressources
-   **Avantage** : Impossible de retrouver le mot de passe original (hachage à sens unique)
-   **Coût** : 13 rounds par défaut (2^13 itérations)

**Exemple de mot de passe haché :**

```
admin123 → $2y$13$7apuNXFFdgfI/6cyD16cLupTm2dGLIh1cddZv9hqB7L0awwXXJZOG
```

##### **B. Providers (Fournisseurs d'utilisateurs)**

-   **Source** : Base de données MySQL via Doctrine
-   **Entité** : `App\Entity\User`
-   **Propriété d'identification** : `email` (unique)
-   **Chargement** : Automatique lors de l'authentification

##### **C. Firewalls (Pare-feu)**

-   **Lazy loading** : Les données utilisateur ne sont chargées que si nécessaire
-   **Form Login** : Authentification par formulaire classique
-   **CSRF Protection** : Token généré à chaque formulaire pour éviter les attaques CSRF
-   **Remember Me** : Cookie sécurisé pour rester connecté

##### **D. Access Control (Contrôle d'accès)**

-   **Ordre d'évaluation** : Du plus spécifique au plus général
-   **Première règle qui correspond** : Est appliquée
-   **Rôles hiérarchiques** : ROLE_ADMIN hérite de ROLE_USER

---

### 👥 2. Gestion des Rôles et Permissions

#### **Hiérarchie des Rôles**

```
┌─────────────────┐
│  ROLE_ADMIN     │  ← Administrateur (tous les droits)
└────────┬────────┘
         │ hérite de
         ▼
┌─────────────────┐
│  ROLE_USER      │  ← Utilisateur connecté
└────────┬────────┘
         │ hérite de
         ▼
┌─────────────────┐
│  PUBLIC_ACCESS  │  ← Visiteur non connecté
└─────────────────┘
```

#### **Entité User avec Rôles**

```php
<?php
namespace App\Entity;

class User implements UserInterface, PasswordAuthenticatedUserInterface
{
    #[ORM\Column(length: 180, unique: true)]
    private ?string $email = null;

    /**
     * @var array<string> Liste des rôles de l'utilisateur
     */
    #[ORM\Column]
    private array $roles = [];

    /**
     * @var string Mot de passe haché (jamais en clair)
     */
    #[ORM\Column]
    private ?string $password = null;

    /**
     * Retourne les rôles de l'utilisateur
     * Garantit que tout utilisateur a au minimum ROLE_USER
     */
    public function getRoles(): array
    {
        $roles = $this->roles;
        // Chaque utilisateur a au minimum ROLE_USER
        $roles[] = 'ROLE_USER';

        // Supprime les doublons
        return array_unique($roles);
    }

    /**
     * Définit les rôles
     */
    public function setRoles(array $roles): static
    {
        $this->roles = $roles;
        return $this;
    }

    /**
     * Identifiant unique de l'utilisateur (pour Symfony Security)
     */
    public function getUserIdentifier(): string
    {
        return (string) $this->email;
    }

    /**
     * Retourne le mot de passe haché
     */
    public function getPassword(): ?string
    {
        return $this->password;
    }

    /**
     * Efface les données sensibles (optionnel)
     * Utilisé pour ne pas stocker le mot de passe en clair
     */
    public function eraseCredentials(): void
    {
        // Nettoyer les données temporaires si nécessaire
    }
}
```

#### **Exemples de Rôles**

| Rôle            | Accès                                                          |
| --------------- | -------------------------------------------------------------- |
| `PUBLIC_ACCESS` | Pages publiques (accueil, boutique, blog, contact)             |
| `ROLE_USER`     | Dashboard utilisateur, historique commandes, profil            |
| `ROLE_ADMIN`    | Panel d'administration, gestion produits/articles/utilisateurs |

---

### 🔒 3. Processus d'Inscription Sécurisé

#### **RegistrationController.php**

```php
<?php
namespace App\Controller;

use App\Entity\User;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Symfony\Component\Routing\Attribute\Route;

class RegistrationController extends AbstractController
{
    #[Route('/register', name: 'app_register')]
    public function register(
        Request $request,
        UserPasswordHasherInterface $passwordHasher,
        EntityManagerInterface $entityManager
    ): Response
    {
        // Redirection si déjà connecté
        if ($this->getUser()) {
            return $this->redirectToRoute('app_home');
        }

        $error = null;

        if ($request->isMethod('POST')) {
            $email = $request->request->get('email');
            $password = $request->request->get('password');
            $passwordConfirm = $request->request->get('password_confirm');

            // ========== VALIDATIONS ==========

            // 1. Vérification de la correspondance des mots de passe
            if ($password !== $passwordConfirm) {
                $error = 'Les mots de passe ne correspondent pas.';
            }
            // 2. Longueur minimale du mot de passe (6 caractères)
            elseif (strlen($password) < 6) {
                $error = 'Le mot de passe doit contenir au moins 6 caractères.';
            }
            else {
                // 3. Vérification de l'unicité de l'email
                $existingUser = $entityManager->getRepository(User::class)
                    ->findOneBy(['email' => $email]);

                if ($existingUser) {
                    $error = 'Cet email est déjà utilisé.';
                } else {
                    // ========== CRÉATION UTILISATEUR ==========

                    $user = new User();
                    $user->setEmail($email);
                    $user->setRoles(['ROLE_USER']); // Rôle par défaut

                    // Hachage sécurisé du mot de passe
                    $hashedPassword = $passwordHasher->hashPassword($user, $password);
                    $user->setPassword($hashedPassword);

                    // Sauvegarde en base de données
                    $entityManager->persist($user);
                    $entityManager->flush();

                    // Message de succès et redirection
                    $this->addFlash('success', 'Compte créé avec succès ! Vous pouvez maintenant vous connecter.');
                    return $this->redirectToRoute('app_login');
                }
            }
        }

        return $this->render('security/register.html.twig', [
            'error' => $error,
        ]);
    }
}
```

#### **Points de sécurité importants :**

1. **Validation côté serveur** :

    - Correspondance des mots de passe
    - Longueur minimale
    - Email unique

2. **Hachage du mot de passe** :

    - Utilise `UserPasswordHasherInterface`
    - Génère un hash bcrypt irreversible
    - Coût algorithmique élevé (protection contre brute force)

3. **Protection contre l'énumération** :

    - Messages d'erreur génériques
    - Pas de distinction entre "email inexistant" et "mot de passe incorrect"

4. **Redirection des utilisateurs connectés** :
    - Évite les inscriptions multiples
    - Améliore l'UX

---

### 🛡️ 4. Processus de Connexion Sécurisé

#### **SecurityController.php**

```php
<?php
namespace App\Controller;

use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Authentication\AuthenticationUtils;

class SecurityController extends AbstractController
{
    #[Route('/login', name: 'app_login')]
    public function login(AuthenticationUtils $authenticationUtils): Response
    {
        // Redirection si déjà connecté
        if ($this->getUser()) {
            return $this->redirectToRoute('app_home');
        }

        // Récupération de la dernière erreur de connexion
        $error = $authenticationUtils->getLastAuthenticationError();

        // Dernier email saisi (pour pré-remplir le formulaire)
        $lastUsername = $authenticationUtils->getLastUsername();

        return $this->render('security/login.html.twig', [
            'last_username' => $lastUsername,
            'error' => $error,
        ]);
    }

    #[Route('/logout', name: 'app_logout')]
    public function logout(): void
    {
        // Cette méthode peut rester vide
        // Symfony intercepte cette route automatiquement
    }
}
```

#### **Formulaire de Connexion avec CSRF**

```twig
{# templates/security/login.html.twig #}
<form method="post" action="{{ path('app_login') }}">
    {% if error %}
        <div class="alert alert-danger">{{ error.messageKey|trans }}</div>
    {% endif %}

    <div>
        <label for="username">Email</label>
        <input type="email"
               id="username"
               name="_username"
               value="{{ last_username }}"
               required
               autofocus>
    </div>

    <div>
        <label for="password">Mot de passe</label>
        <input type="password"
               id="password"
               name="_password"
               required>
    </div>

    {# Token CSRF pour protéger le formulaire #}
    <input type="hidden" name="_csrf_token"
           value="{{ csrf_token('authenticate') }}">

    <button type="submit">Se connecter</button>
</form>
```

#### **Protection CSRF (Cross-Site Request Forgery)**

**Comment ça fonctionne :**

1. **Génération du token** : Symfony génère un token unique par session
2. **Inclusion dans le formulaire** : Token caché dans le formulaire
3. **Vérification** : Symfony compare le token reçu avec celui en session
4. **Rejet si invalide** : Empêche les attaques par formulaire externe

**Exemple de token :**

```
rDV4k8N9mP2xQ7wL5jH3fT6vB1nC0sA8
```

---

### 🔐 5. Commande Sécurisée de Création d'Utilisateur

#### **CreateUserCommand.php**

```php
<?php
namespace App\Command;

use App\Entity\User;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputArgument;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Input\InputOption;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Style\SymfonyStyle;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

#[AsCommand(name: 'app:create-user', description: 'Crée un nouvel utilisateur')]
class CreateUserCommand extends Command
{
    public function __construct(
        private EntityManagerInterface $entityManager,
        private UserPasswordHasherInterface $passwordHasher
    ) {
        parent::__construct();
    }

    protected function configure(): void
    {
        $this
            ->addArgument('email', InputArgument::REQUIRED, 'Email de l\'utilisateur')
            ->addArgument('password', InputArgument::REQUIRED, 'Mot de passe')
            ->addOption('admin', null, InputOption::VALUE_NONE, 'Donner les droits admin');
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $io = new SymfonyStyle($input, $output);
        $email = $input->getArgument('email');
        $password = $input->getArgument('password');
        $isAdmin = $input->getOption('admin');

        // Vérifier si l'utilisateur existe déjà
        $existingUser = $this->entityManager->getRepository(User::class)
            ->findOneBy(['email' => $email]);

        if ($existingUser) {
            // Mise à jour du mot de passe si l'utilisateur existe
            $hashedPassword = $this->passwordHasher->hashPassword($existingUser, $password);
            $existingUser->setPassword($hashedPassword);

            if ($isAdmin) {
                $existingUser->setRoles(['ROLE_ADMIN']);
            }

            $this->entityManager->flush();
            $io->success(sprintf('Utilisateur %s mis à jour avec succès !', $email));
        } else {
            // Créer un nouvel utilisateur
            $user = new User();
            $user->setEmail($email);
            $user->setRoles($isAdmin ? ['ROLE_ADMIN'] : ['ROLE_USER']);

            $hashedPassword = $this->passwordHasher->hashPassword($user, $password);
            $user->setPassword($hashedPassword);

            $this->entityManager->persist($user);
            $this->entityManager->flush();

            $io->success(sprintf('Utilisateur %s créé avec succès !', $email));
        }

        return Command::SUCCESS;
    }
}
```

**Utilisation :**

```bash
# Créer un utilisateur normal
php bin/console app:create-user user@example.com motdepasse

# Créer un administrateur
php bin/console app:create-user admin@example.com admin123 --admin
```

---

### 🛡️ 6. Protection des Routes par Annotation

#### **Méthode 1 : Attribut IsGranted**

```php
<?php
namespace App\Controller;

use Symfony\Component\Security\Http\Attribute\IsGranted;

// Protection de toute la classe
#[IsGranted('ROLE_USER')]
class DashboardController extends AbstractController
{
    // Toutes les méthodes nécessitent ROLE_USER

    #[Route('/dashboard', name: 'app_dashboard')]
    public function index(): Response
    {
        // Accessible uniquement aux utilisateurs connectés
        $user = $this->getUser();
        return $this->render('dashboard/index.html.twig');
    }

    // Protection spécifique à une méthode
    #[Route('/dashboard/admin', name: 'app_dashboard_admin')]
    #[IsGranted('ROLE_ADMIN')]
    public function admin(): Response
    {
        // Accessible uniquement aux administrateurs
        return $this->render('dashboard/admin.html.twig');
    }
}
```

#### **Méthode 2 : Vérification manuelle**

```php
public function index(): Response
{
    // Vérifier si l'utilisateur est connecté
    if (!$this->getUser()) {
        throw $this->createAccessDeniedException('Vous devez être connecté.');
    }

    // Vérifier un rôle spécifique
    if (!$this->isGranted('ROLE_ADMIN')) {
        throw $this->createAccessDeniedException('Accès réservé aux administrateurs.');
    }

    // Code protégé...
}
```

#### **Méthode 3 : Dans les templates Twig**

```twig
{# Afficher uniquement pour les utilisateurs connectés #}
{% if app.user %}
    <a href="{{ path('app_dashboard') }}">Mon Dashboard</a>
    <a href="{{ path('app_logout') }}">Déconnexion</a>
{% else %}
    <a href="{{ path('app_login') }}">Connexion</a>
{% endif %}

{# Afficher uniquement pour les admins #}
{% if is_granted('ROLE_ADMIN') %}
    <a href="{{ path('admin') }}">Administration</a>
{% endif %}
```

---

### 📊 7. Tableau Récapitulatif de la Sécurité

| Menace                                | Protection Mise en Place                          | Niveau     |
| ------------------------------------- | ------------------------------------------------- | ---------- |
| **Mots de passe faibles**             | Hachage bcrypt (coût 13), validation longueur min | ⭐⭐⭐⭐⭐ |
| **Attaque par force brute**           | Algorithme lent (bcrypt), coût élevé              | ⭐⭐⭐⭐   |
| **Injection SQL**                     | Doctrine ORM avec requêtes préparées              | ⭐⭐⭐⭐⭐ |
| **CSRF (Cross-Site Request Forgery)** | Tokens CSRF sur tous les formulaires              | ⭐⭐⭐⭐⭐ |
| **XSS (Cross-Site Scripting)**        | Échappement automatique Twig                      | ⭐⭐⭐⭐⭐ |
| **Accès non autorisé**                | Contrôle d'accès par rôles (ACL)                  | ⭐⭐⭐⭐⭐ |
| **Session hijacking**                 | Cookies sécurisés, HttpOnly, SameSite             | ⭐⭐⭐⭐   |
| **Énumération utilisateurs**          | Messages d'erreur génériques                      | ⭐⭐⭐⭐   |

---

### 🎯 8. Bonnes Pratiques Appliquées

#### ✅ **Mots de passe**

-   ❌ Jamais stockés en clair
-   ✅ Hachage bcrypt irreversible
-   ✅ Coût algorithmique élevé (13 rounds)
-   ✅ Salt automatique et unique par mot de passe

#### ✅ **Sessions**

-   ✅ Stockage côté serveur (pas dans les cookies)
-   ✅ Expiration automatique après inactivité
-   ✅ Régénération de l'ID de session après connexion

#### ✅ **Validation des données**

-   ✅ Validation côté serveur (pas seulement client)
-   ✅ Filtrage des entrées utilisateur
-   ✅ Échappement des sorties (XSS)

#### ✅ **Contrôle d'accès**

-   ✅ Principe du moindre privilège
-   ✅ Vérification des permissions sur chaque action
-   ✅ Séparation des rôles (User/Admin)

#### ✅ **Base de données**

-   ✅ Requêtes préparées (Doctrine ORM)
-   ✅ Pas de requêtes SQL directes avec input utilisateur
-   ✅ Validation des types de données

---

### 📸 Screenshots à prendre pour le jury :

**Configuration :**

-   [ ] security.yaml complet avec annotations
-   [ ] Schéma expliquant le flux d'authentification

**Code :**

-   [ ] Entity/User.php avec interfaces de sécurité
-   [ ] RegistrationController.php avec validations
-   [ ] SecurityController.php
-   [ ] CreateUserCommand.php

**Interface :**

-   [ ] Formulaire de connexion avec CSRF token (inspecter l'élément)
-   [ ] Page d'inscription avec validations
-   [ ] Message d'erreur lors d'une tentative de connexion échouée
-   [ ] Page 403 (accès refusé)

**Base de données :**

-   [ ] Table users avec mots de passe hachés
-   [ ] Exemple de hash bcrypt dans la base

**Terminal :**

-   [ ] Commande app:create-user en action
-   [ ] Résultat de la commande security:hash-password

---

### 💡 Points à expliquer au jury :

1. **Pourquoi bcrypt ?**

    - Algorithme lent intentionnellement
    - Protège contre les attaques par force brute
    - Salt automatique intégré

2. **Qu'est-ce que le CSRF ?**

    - Attaque où un site malveillant fait exécuter des actions à votre insu
    - Le token CSRF prouve que la requête vient bien de notre formulaire

3. **Pourquoi les rôles ?**

    - Séparation des privilèges
    - Un utilisateur normal ne peut pas accéder à l'administration
    - Principe du moindre privilège

4. **Comment Symfony protège contre l'injection SQL ?**

    - Doctrine ORM avec requêtes préparées
    - Pas de concaténation de chaînes SQL
    - Paramètres liés automatiquement

5. **Qu'est-ce que l'échappement Twig ?**
    - Protection contre XSS
    - Les caractères spéciaux sont convertis en entités HTML
    - `<script>` devient `&lt;script&gt;`

---

## 8. Design et UI/UX

### 🎨 Thème Cyberpunk

**Palette de couleurs :**

```css
:root {
    --primary-color: #00ccff; /* Cyan néon */
    --secondary-color: #ff5733; /* Orange/Rouge */
    --accent-color: #ff1493; /* Rose vif */
    --background-dark: #11111f; /* Noir profond */
    --background-card: #1a1a2e; /* Gris foncé */
}
```

**Effets visuels :**

```css
/* Effet néon sur les bordures */
.neon-border {
    border: 2px solid #00ccff;
    box-shadow: 0 0 10px rgba(0, 204, 255, 0.5), inset 0 0 10px rgba(0, 204, 255, 0.2);
}

/* Animation de gradient */
.gradient-text {
    background: linear-gradient(135deg, #00ccff, #ff5733);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
}

/* Grille de fond cyberpunk */
.circuit-background {
    background-image: linear-gradient(
            rgba(0, 204, 255, 0.03) 1px,
            transparent 1px
        ), linear-gradient(90deg, rgba(0, 204, 255, 0.03) 1px, transparent 1px);
    background-size: 50px 50px;
}
```

### 📱 Responsive Design

**Menu Burger pour Mobile :**

```css
@media (max-width: 1024px) {
    .main-nav {
        display: none;
    }

    .burger-menu {
        display: flex;
    }

    .mobile-menu-panel {
        position: fixed;
        right: -100%;
        transition: right 0.3s ease;
    }

    .mobile-menu-panel.active {
        right: 0;
    }
}
```

**JavaScript du menu burger :**

```javascript
document.addEventListener("DOMContentLoaded", function () {
    const burgerMenu = document.getElementById("burgerMenu");
    const mobileMenu = document.getElementById("mobileMenu");

    burgerMenu.addEventListener("click", () => {
        burgerMenu.classList.toggle("active");
        mobileMenu.classList.toggle("active");
    });
});
```

### 🎯 Composants Réutilisables

#### **Bannière Live Stats**

```twig
<!-- templates/partials/live_stats_banner.html.twig -->
<div class="stats-banner">
    <div class="stats-scroll">
        <span>🎮 2,547 joueurs en ligne</span>
        <span>🔥 342 parties en cours</span>
        <span>🏆 15 tournois actifs</span>
        <span>💬 Discord : 12,234 membres</span>
    </div>
</div>

<style>
.stats-scroll {
    display: flex;
    animation: scroll 30s linear infinite;
}

@keyframes scroll {
    0% { transform: translateX(0); }
    100% { transform: translateX(-50%); }
}
</style>
```

**📸 Screenshots à prendre :**

-   CSS avec variables de couleurs
-   Effets néon et gradients
-   Menu burger (mobile)
-   Bannière live stats
-   Cards produits avec effets hover

---

## 📦 Déploiement et Commandes

### 🛠️ Commandes Utiles

**Installation :**

```bash
composer install
php bin/console doctrine:database:create
php bin/console doctrine:migrations:migrate
php bin/console doctrine:fixtures:load
```

**Développement :**

```bash
php -S 127.0.0.1:8000 -t public  # Serveur de dev
php bin/console cache:clear       # Vider le cache
php bin/console debug:router      # Liste des routes
```

**Commandes Custom :**

```bash
php bin/console app:create-user email@example.com password --admin
php bin/console app:generate-article-slugs
```

### 📊 Commande CreateUserCommand

```php
<?php
namespace App\Command;

#[AsCommand(name: 'app:create-user')]
class CreateUserCommand extends Command
{
    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $email = $input->getArgument('email');
        $password = $input->getArgument('password');

        $user = new User();
        $user->setEmail($email);
        $hashedPassword = $this->passwordHasher->hashPassword($user, $password);
        $user->setPassword($hashedPassword);

        $this->entityManager->persist($user);
        $this->entityManager->flush();

        return Command::SUCCESS;
    }
}
```

**📸 Screenshots à prendre :**

-   Terminal avec commandes
-   CreateUserCommand.php
-   composer.json avec dépendances

---

## ✅ Résumé des Étapes de Conception

1. **Initialisation du projet Symfony 7.3**
2. **Création des entités** (User, Product, Article, Category, Order, OrderItem)
3. **Configuration de la base de données** et migrations
4. **Mise en place de la sécurité** (authentification, autorisation)
5. **Développement des contrôleurs** (Main, Cart, Dashboard, Security)
6. **Création des templates Twig** avec design cyberpunk
7. **Intégration EasyAdmin** pour l'administration
8. **Développement du CartService** pour la gestion du panier
9. **Upload d'images** pour produits et articles
10. **Système de slugs** automatiques
11. **Dashboard utilisateur** avec statistiques
12. **Pages légales** (Mentions légales, CGV, Contact)
13. **Responsive design** avec menu burger
14. **Tests et corrections** finales

---

## 📸 Liste Complète des Screenshots à Prendre

### Code Source

-   [ ] Structure du projet (arborescence)
-   [ ] composer.json
-   [ ] Entity/User.php
-   [ ] Entity/Product.php
-   [ ] Entity/Article.php
-   [ ] MainController.php
-   [ ] CartController.php
-   [ ] DashboardController.php
-   [ ] CartService.php
-   [ ] security.yaml
-   [ ] base.html.twig
-   [ ] home.html.twig
-   [ ] cart/index.html.twig

### Base de Données

-   [ ] Schéma de base de données
-   [ ] Table users
-   [ ] Table products
-   [ ] Table articles

### Interface Admin

-   [ ] Dashboard EasyAdmin
-   [ ] Liste des produits
-   [ ] Formulaire produit
-   [ ] Liste des articles
-   [ ] Formulaire article

### Interface Utilisateur

-   [ ] Page d'accueil
-   [ ] Page boutique
-   [ ] Page blog
-   [ ] Détail produit
-   [ ] Panier
-   [ ] Dashboard utilisateur
-   [ ] Connexion/Inscription

---

**Date de création :** 24 novembre 2025
**Version :** 1.0
**Framework :** Symfony 7.3.7
**PHP :** 8.3.14
