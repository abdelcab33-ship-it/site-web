# E-Commerce avec PHP, Laragon et Mistral AI

Site de vente en ligne complet avec authentification, panier d'achat, paiement et tableau de bord admin. Les descriptions de produits sont générées automatiquement par l'IA Mistral.

## 🚀 Démarrage rapide

### 1. Installation de la base de données

1. Ouvrez **Laragon** et lancez **MySQL** (HeidiSQL inclus)
2. Créez une nouvelle base de données ou importez le schéma SQL:
   - Ouvrez `HeidiSQL` (Outils → HeidiSQL)
   - Connectez-vous (utilisateur: root, pas de mot de passe)
   - Exécutez le fichier `config/schema.sql`

Ou via la ligne de commande MySQL:
```bash
mysql -u root < config/schema.sql
```

### 2. Configuration Mistral AI

1. Récupérez votre clé API Mistral:
   - Allez sur https://console.mistral.ai/
   - Créez un compte ou connectez-vous
   - Générez une clé API

2. Ouvrez `config/db.php` et remplacez:
```php
define('MISTRAL_API_KEY', 'YOUR_MISTRAL_API_KEY_HERE');
```
par votre vraie clé.

### 3. Lancer le site

1. Placez le dossier `ecommerce` dans `C:\laragon\www\`
2. Démarrez **Laragon**
3. Ouvrez dans le navigateur: `http://localhost/ecommerce/public/`

## 📋 Identifiants de test

- **Admin**: admin@ecommerce.fr / password
- **Client**: customer@ecommerce.fr / password

## 📁 Structure du projet

```
ecommerce/
├── config/
│   ├── db.php              # Configuration BD et Mistral
│   ├── functions.php       # Fonctions utiles et API Mistral
│   └── schema.sql          # Schéma de la BD
├── public/
│   ├── index.php           # Page d'accueil
│   ├── login.php           # Authentification
│   ├── product.php         # Détail produit
│   ├── cart.php            # Panier
│   ├── checkout.php        # Paiement
│   ├── orders.php          # Mes commandes
│   ├── logout.php          # Déconnexion
│   ├── css/
│   │   └── style.css       # Styles complets
│   ├── js/
│   └── uploads/            # Images produits
├── admin/
│   ├── dashboard.php       # Tableau de bord
│   ├── products.php        # Gestion produits
│   ├── orders.php          # Gestion commandes
│   └── users.php           # Gestion utilisateurs
└── includes/
    ├── header.php          # En-tête site
    └── footer.php          # Pied de page
```

## ✨ Fonctionnalités

### Frontend Client
✅ Catalogue de produits avec recherche
✅ Panier d'achat fonctionnel
✅ Système de paiement
✅ Authentification client
✅ Gestion des commandes

### Admin
✅ Tableau de bord avec statistiques
✅ Gestion des produits (CRUD)
✅ Descriptions générées par Mistral AI
✅ Gestion des commandes
✅ Suivi des utilisateurs

### IA Mistral
✅ Génération automatique de descriptions produits
✅ Descriptions professionnelles en français
✅ Intégration API complète

## 🔧 Personnalisation

### Ajouter des produits

1. **Admin uniquement**: Allez à `http://localhost/ecommerce/admin/products.php`
2. Cliquez sur "+ Ajouter un produit"
3. Remplissez le formulaire:
   - Nom du produit
   - Catégorie
   - Prix
   - Stock
4. La description est générée automatiquement par Mistral!

### Modifier la base de données

Toutes les tables sont définies dans `config/schema.sql`:
- `users` - Utilisateurs et authentification
- `products` - Catalogue de produits
- `cart` - Panier d'achat
- `orders` - Commandes
- `order_items` - Articles des commandes
- `reviews` - Avis clients

### Modes de paiement

Actuellement configurés dans `checkout.php`:
- Carte bancaire
- PayPal
- Virement bancaire

Pour activer des vrais paiements, intégrez:
- **Stripe**: https://stripe.com
- **PayPal**: https://developer.paypal.com
- **Autre**: Service de paiement de votre choix

## 🐛 Dépannage

### Erreur de connexion BD
- Vérifiez que MySQL est démarré dans Laragon
- Vérifiez les identifiants dans `config/db.php`
- Vérifiez que la base de données existe

### Mistral ne fonctionne pas
- Vérifiez votre clé API dans `config/db.php`
- Vérifiez que vous avez des crédits Mistral
- Vérifiez votre connexion Internet

### Le site n'affiche rien
- Vérifiez que le dossier est dans `C:\laragon\www\ecommerce\`
- Accédez à `http://localhost/ecommerce/public/`
- Vérifiez les erreurs dans `C:\laragon\logs\php_error.log`

## 📱 Responsive Design

Le site est entièrement responsive:
- ✅ Desktop
- ✅ Tablette
- ✅ Mobile

## 🔐 Sécurité

- Mots de passe hashés avec bcrypt
- Requêtes SQL échappées
- Sessions sécurisées
- Validation des inputs

## 📞 Support

Besoin d'aide?
- Consultez la documentation: https://mistral.ai/docs
- Laragon: https://laragon.org
- PHP: https://www.php.net

## 📝 Licence

Libre d'utilisation à des fins personnelles et commerciales.

---

**Bon développement! 🎉**
