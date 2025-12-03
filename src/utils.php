<?php
// Sécurisation des sessions
function start_session() {
    // Configuration sécurisée des cookies de session
    ini_set('session.cookie_httponly', 1);      // Empêche l'accès JavaScript
    ini_set('session.cookie_secure', 0);        // 0 pour développement local, 1 pour HTTPS en production
    ini_set('session.cookie_samesite', 'Strict'); // Protection CSRF
    ini_set('session.use_strict_mode', 1);       // Empêche la fixation de session
    
    session_start();
}

// Générer un token CSRF
function generate_csrf_token() {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

// Vérifier le token CSRF
function verify_csrf_token($token) {
    if (empty($_SESSION['csrf_token'])) {
        return false;
    }
    return hash_equals($_SESSION['csrf_token'], $token);
}

// Stocker le token dans un cookie de session également
function set_csrf_cookie() {
    $token = generate_csrf_token();
    setcookie('csrf_token', $token, [
        'expires' => 0, // Cookie de session
        'path' => '/',
        'domain' => '',
        'secure' => false,   // false pour développement local, true pour HTTPS en production
        'httponly' => true, // Pas accessible en JavaScript
        'samesite' => 'Strict'
    ]);
    return $token;
}

// Valider la robustesse d'un mot de passe
function validate_password($password) {
    // Minimum 8 caractères
    if (strlen($password) < 8) {
        return false;
    }
    // Au moins une majuscule
    if (!preg_match('/[A-Z]/', $password)) {
        return false;
    }
    // Au moins une minuscule
    if (!preg_match('/[a-z]/', $password)) {
        return false;
    }
    // Au moins un chiffre
    if (!preg_match('/[0-9]/', $password)) {
        return false;
    }
    // Au moins un caractère spécial
    if (!preg_match('/[^A-Za-z0-9]/', $password)) {
        return false;
    }
    return true;
}

// Messages d'erreurs génériques
function get_generic_error($type) {
    $errors = [
        'auth' => 'Erreur d\'authentification',
        'upload' => 'Erreur lors de l\'upload',
        'csrf' => 'Erreur de sécurité',
        'session' => 'Session expirée',
        'permission' => 'Accès refusé'
    ];
    return $errors[$type] ?? 'Une erreur est survenue';
}

// Dummy user store (username => password hash)
// En production, utiliser une base de données
// Mots de passe: alice -> Alice123!, bob -> Bob456@
$USERS = [
    'alice' => '$2y$12$ahEnOYZD0rI7qiS2JYbuKOOgyJcVIjeW4Tt9Nx2ABrNyccqfUTvKS',
    'bob'   => '$2y$12$DCC3UOu4xCP1kdv1cXuIne6wOSAe0ObedfYYMIl0MofFTk6LyTjum',
];
?>