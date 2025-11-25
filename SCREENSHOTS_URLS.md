# 📸 Liste des URLs pour Screenshots - Family Game

## 🌐 Pages Publiques (Sans connexion)

### Pages Principales

1. **Accueil** : http://127.0.0.1:8000/
2. **Boutique** : http://127.0.0.1:8000/boutique
3. **Blog** : http://127.0.0.1:8000/blog
4. **Panier** : http://127.0.0.1:8000/panier

### Détails Produits (exemples)

5. **Produit 1** : http://127.0.0.1:8000/produit/le-competiteur-ultime-razer-huntsman-v2-tkl
6. **Produit 2** : http://127.0.0.1:8000/produit/le-polyvalent-confortable-corsair-k70-rgb-mk-2
7. **Produit 3** : http://127.0.0.1:8000/produit/l-innovateur-sans-fil-logitech-g915-lightspeed

### Détails Articles (exemples)

8. **Article 1** : http://127.0.0.1:8000/article/pc-master-race-assemblez-votre-machine-de-guerre
9. **Article 2** : http://127.0.0.1:8000/article/performance-boost-les-10-reglages-secrets
10. **Article 3** : http://127.0.0.1:8000/article/de-gamer-a-streamer-le-kit-de-demarrage-essentiel

### Pages Légales

11. **Mentions légales** : http://127.0.0.1:8000/mentions-legales
12. **CGV** : http://127.0.0.1:8000/cgv
13. **Contact** : http://127.0.0.1:8000/contact

### Authentification

14. **Connexion** : http://127.0.0.1:8000/login
15. **Inscription** : http://127.0.0.1:8000/register

---

## 👤 Pages Utilisateur (Connexion requise - ROLE_USER)

**Se connecter avec :**

-   Email : `test@example.com`
-   Mot de passe : `test123`

16. **Dashboard Utilisateur** : http://127.0.0.1:8000/dashboard
17. **Détail Commande** : http://127.0.0.1:8000/dashboard/commande/{reference}
    _(Note: Créer une commande test d'abord si nécessaire)_

---

## ⚙️ Panneau Admin (Connexion requise - ROLE_ADMIN)

**Se connecter avec :**

-   Email : `admin@familygame.com`
-   Mot de passe : `admin123`

### Dashboard & Menu

18. **Dashboard Admin** : http://127.0.0.1:8000/admin

### Gestion Produits

19. **Liste Produits** : http://127.0.0.1:8000/admin/product
20. **Créer Produit** : http://127.0.0.1:8000/admin/product/new
21. **Éditer Produit** : http://127.0.0.1:8000/admin/product/{entityId}/edit

### Gestion Articles

22. **Liste Articles** : http://127.0.0.1:8000/admin/article
23. **Créer Article** : http://127.0.0.1:8000/admin/article/new
24. **Éditer Article** : http://127.0.0.1:8000/admin/article/{entityId}/edit

### Gestion Catégories

25. **Liste Catégories** : http://127.0.0.1:8000/admin/category
26. **Créer Catégorie** : http://127.0.0.1:8000/admin/category/new

### Gestion Commandes

27. **Liste Commandes** : http://127.0.0.1:8000/admin/order

### Gestion Utilisateurs

28. **Liste Utilisateurs** : http://127.0.0.1:8000/admin/user

---

## 📱 Éléments Spécifiques à Capturer

### Responsive (Mobile/Tablette)

-   Réduire la fenêtre à 768px de largeur pour voir le **menu burger**
-   Cliquer sur le menu burger pour voir l'**animation du menu mobile**

### Interactions

-   **Badge panier** avec compteur (ajouter des produits au panier)
-   **Bannière live stats** en défilement automatique
-   **Formulaire de contact** avec tous les champs
-   **Changement de quantité** dans le panier

### États spéciaux

-   **Panier vide** : http://127.0.0.1:8000/panier (vider le panier d'abord)
-   **Erreur 404** : http://127.0.0.1:8000/page-inexistante
-   **Message de succès** après inscription/connexion
-   **Validation de formulaire** (champs vides)

---

## 🎨 Captures Recommandées

### Vue d'ensemble (Full page)

-   Accueil complet avec scroll
-   Boutique avec grille de produits
-   Blog avec liste d'articles

### Détails (Sections spécifiques)

-   Header avec navigation
-   Footer avec liens légaux
-   Cards produits individuels
-   Cards articles individuels
-   Statistiques du dashboard utilisateur
-   Formulaires (connexion, inscription, contact)

---

## 🛠️ Outils Recommandés pour Screenshots

1. **Extension navigateur** : Full Page Screen Capture, GoFullPage
2. **Outils natifs** :
    - Windows : Win + Shift + S
    - Chrome DevTools : Ctrl + Shift + P → "Capture full size screenshot"
3. **Responsive** : Chrome DevTools (F12) → Toggle device toolbar

---

## ✅ Checklist

-   [ ] Pages publiques (15 captures)
-   [ ] Pages utilisateur (2 captures minimum)
-   [ ] Panneau admin (11 captures minimum)
-   [ ] Éléments UI (header, footer, menu burger)
-   [ ] Version mobile/responsive
-   [ ] Interactions et animations

**Total estimé : ~30-40 screenshots selon le niveau de détail souhaité**

---

## 💡 Conseils

1. Ajoutez des produits au panier avant de capturer la page panier
2. Connectez-vous avec différents comptes pour voir les différents niveaux d'accès
3. Capturez les états "vide" et "avec données" pour les listes
4. N'oubliez pas les messages de confirmation/erreur
5. Testez les formulaires pour capturer les validations

---

**Serveur démarré sur : http://127.0.0.1:8000**
**Date : 24 novembre 2025**
