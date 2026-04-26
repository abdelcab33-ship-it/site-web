# ✅ Checklist d'installation

## Avant de démarrer
- [ ] Laragon installé et fonctionnel
- [ ] MySQL actif dans Laragon
- [ ] Compte Mistral AI créé

## Installation

### 1. Base de données
- [ ] Fichier `schema.sql` importé dans MySQL
- [ ] Base de données `ecommerce` créée
- [ ] Tables vérifiées dans HeidiSQL

### 2. Configuration
- [ ] Fichier `config/db.php` modifié
- [ ] Clé Mistral API insérée correctement
- [ ] Pas d'erreurs de syntaxe

### 3. Fichiers
- [ ] Tous les fichiers PHP copiés dans `C:\laragon\www\ecommerce\`
- [ ] Structure de dossiers correct:
  - [ ] `/config/`
  - [ ] `/public/`
  - [ ] `/admin/`
  - [ ] `/includes/`
  - [ ] `/public/css/`
  - [ ] `/public/uploads/`

## Vérification

### Frontend
- [ ] `http://localhost/ecommerce/public/` accessible
- [ ] Catalogue de produits visible
- [ ] Recherche fonctionne
- [ ] Connexion/Inscription fonctionne

### Admin
- [ ] `http://localhost/ecommerce/admin/dashboard.php` accessible
- [ ] Login: admin@ecommerce.fr / password
- [ ] Tableau de bord affiche les stats
- [ ] Gestion des produits fonctionne

### Mistral
- [ ] Ajouter un produit → Description générée
- [ ] Pas d'erreur de clé API
- [ ] Descriptions en français et professionnelles

## Sécurité
- [ ] Mot de passe BD strong (optionnel)
- [ ] HTTPS en production (important!)
- [ ] Clé API Mistral jamais partagée

## Optionnel
- [ ] Importer images produits dans `/public/uploads/`
- [ ] Customiser le CSS
- [ ] Activer les emails d'ordres
- [ ] Intégrer Stripe pour paiements
- [ ] Ajouter HTTPS avec certificat SSL

---

✨ Prêt? Lancez le site!

```bash
http://localhost/ecommerce/public/
```
