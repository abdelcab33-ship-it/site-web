# 🚀 Guide de Démarrage Rapide

## 3 étapes pour démarrer

### ✅ Étape 1: Importer la base de données

1. Ouvrez **Laragon**
2. Cliquez sur le bouton **Database** → **HeidiSQL**
3. Connectez-vous (utilisateur: `root`, pas de mot de passe)
4. Clic droit → Nouvelle base de données → Appelez-la `ecommerce`
5. Clic droit sur `ecommerce` → Importer un fichier SQL
6. Sélectionnez `C:\laragon\www\ecommerce\config\schema.sql`

**OU via terminal:**
```bash
cd C:\laragon\bin\mysql\mysql5.7.33\bin
mysql -u root < C:\laragon\www\ecommerce\config\schema.sql
```

### ✅ Étape 2: Configurer Mistral AI

1. Récupérez votre clé API:
   - Allez à https://console.mistral.ai/
   - Connectez-vous / Créez un compte
   - Générez une clé API

2. Ouvrez `C:\laragon\www\ecommerce\config\db.php`
3. Trouvez cette ligne:
```php
define('MISTRAL_API_KEY', 'YOUR_MISTRAL_API_KEY_HERE');
```

4. Remplacez par votre clé:
```php
define('MISTRAL_API_KEY', 'sk-xxxxxxxxxxxxxxxx');
```

5. Sauvegardez le fichier

### ✅ Étape 3: Démarrer le site

1. **Démarrez Laragon** (cliquez sur le bouton START)
2. Ouvrez votre navigateur
3. Allez à: **http://localhost/ecommerce/public/**

C'est fait! 🎉

---

## 🔓 Identifiants de test

### Connexion Admin
- **Email**: admin@ecommerce.fr
- **Mot de passe**: password
- **URL**: http://localhost/ecommerce/public/login.php

### Connexion Client
- **Email**: customer@ecommerce.fr
- **Mot de passe**: password

---

## 📝 Premier test

1. **Se connecter**: admin@ecommerce.fr / password
2. **Aller à l'admin**: Clic sur "Admin" dans le menu
3. **Ajouter un produit**: Products → + Ajouter un produit
4. **Voir la magie**: La description est générée automatiquement par Mistral! ✨
5. **Tester le site**: Retour à l'accueil, recherchez votre produit

---

## 🆘 Problèmes courants?

| Problème | Solution |
|----------|----------|
| Erreur de connexion à la BD | Vérifiez que MySQL est démarré dans Laragon |
| Page blanche | Vérifiez le chemin: `localhost/ecommerce/public/` |
| Mistral ne fonctionne pas | Vérifiez votre clé API dans `config/db.php` |
| Login impossible | Les données de test sont préremplies |

---

## 💡 Prochaines étapes

1. **Customiser le design**: Modifiez `public/css/style.css`
2. **Ajouter plus de produits**: Via l'admin
3. **Activer les vrais paiements**: Intégrez Stripe ou PayPal
4. **Activer les emails**: Configurez PHPMailer
5. **Déployer**: Uploadez sur un serveur web

---

## 📚 Ressources

- 🔗 Mistral AI: https://mistral.ai
- 🔗 Laragon: https://laragon.org
- 🔗 PHP: https://www.php.net

Besoin d'aide? Consultez le `README.md` complet!

**Bon shopping! 🛒**
