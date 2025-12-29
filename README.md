# 🎵 LMC Festival – Guide de démarrage

Bienvenue sur le projet **LMC Festival** ! Ce guide vous aidera à installer, configurer et lancer l’application en toute simplicité.

---

## 🚀 Installation rapide

1. **Cloner le dépôt**
   ```bash
   git clone git@gitlab.dombtsig.local:ap4_lmc/lmc_web.git
   cd lmc_web
   ```

2. **Installer les dépendances PHP (Laravel)**
   ```bash
   composer install
   ```

3. **Installer les dépendances front-end**
   ```bash
   npm install
   ```

4. **Copier le fichier d’environnement**
   ```bash
   cp .env.example .env
   ```

5. **Générer la clé d’application**
   ```bash
   php artisan key:generate
   ```

6. **Configurer la base de données**
   > Modifiez les variables suivantes dans le fichier `.env` :
   ```env
   DB_CONNECTION=mysql
   DB_HOST=192.168.101.30   # Adresse de votre serveur MySQL
   DB_PORT=3306             # Port MySQL (par défaut : 3306)
   DB_DATABASE=lmc_festival_dev   # Nom de la base de données
   DB_USERNAME=nom_de_votre_user        # Utilisateur MySQL
   DB_PASSWORD=mdp_de_votre_user      # Mot de passe MySQL
   ```

`

7. **Démarrer le serveur de développement**
   ```bash
   php artisan serve
   ```
   Accédez ensuite à [http://localhost:8000](http://localhost:8000)

8. **Compiler les assets front-end**
   ```bash
   npm run dev
   ```

---

## 🌱 Gestion des branches Git

### Créer une nouvelle branche
```bash
# Remplacez <nom-de-votre-branche> par un nom explicite
git checkout -b <nom-de-votre-branche>
```

### Lister les branches
```bash
git branch
```

### Changer de branche
```bash
git checkout <nom-de-votre-branche>
```

### Mettre à jour votre branche avec la branche principale
```bash
git fetch origin
# Si la branche principale s'appelle 'main' ou 'master', adaptez la commande :
git rebase origin/main
```

### Fusionner votre branche dans la branche principale
```bash
git checkout main
# ou master selon le projet
git merge <nom-de-votre-branche>
```

### Supprimer une branche locale
```bash
git branch -d <nom-de-votre-branche>
```

---

## 🛠️ Commandes utiles

- Lancer les tests :
  ```bash
  php artisan test
  # ou
  ./vendor/bin/pest
  ```
- Rafraîchir la base de données :
  ```bash
  php artisan migrate:fresh --seed
  ```
- Générer les modèles à partir de la base de données :
   ```bash
   php artisan code:models
   ```
- Compiler les assets en production :
  ```bash
  npm run build
  ```

---

## 📚 Ressources
- [Documentation Laravel](https://laravel.com/docs)
- [Documentation Node.js/NPM](https://docs.npmjs.com/)

---

**Bon développement !**
