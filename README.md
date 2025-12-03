# Application PHP - Sécurité de base

Application PHP avec corrections de sécurité appliquées.

## Lancement

**Avec Docker :**
```bash
docker build -t basic-php-app .
docker run -d -p 8080:80 --name basic-app basic-php-app
```
Accédez à : `http://localhost:8080`

**Avec PHP local :**
```bash
cd src && php -S localhost:8000
```

## Identifiants

- **alice** / `Alice123!`
- **bob** / `Bob456@`

## Sécurités

- Protection XSS, CSRF, Sessions sécurisées
- Upload sécurisé (5 Mo max, jpg/png/gif/pdf)
- Validation mots de passe robustes
- Messages d'erreurs génériques

## Structure

- `src/index.php` - Connexion
- `src/dashboard.php` - Tableau de bord
- `src/upload.php` - Upload fichiers
- `src/utils.php` - Fonctions sécurité
