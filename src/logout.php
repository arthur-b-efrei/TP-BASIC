<?php
require __DIR__.'/utils.php';
start_session();

// Détruire toutes les données de session
$_SESSION = array();

// Supprimer le cookie de session
if (isset($_COOKIE[session_name()])) {
    setcookie(session_name(), '', time()-3600, '/');
}

// Supprimer le cookie CSRF si présent
if (isset($_COOKIE['csrf_token'])) {
    setcookie('csrf_token', '', time()-3600, '/');
}

session_destroy();
header('Location: index.php');
exit;