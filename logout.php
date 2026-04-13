<?php
/**
 * Page de Déconnexion
 * 
 * Ce fichier gère la déconnexion de l'utilisateur en supprimant sa session et son cookie
 */

require_once __DIR__ . "/db.php";
require_once __DIR__ . "/authentification.php";

// Récupérer le token d'authentification depuis le cookie
if (!empty($_COOKIE['auth_token'])) {
    // Hacher le token avec SHA256 pour le comparer en base de données
    $tokenHash = hash('sha256', $_COOKIE['auth_token']);

    // Supprimer la session de la base de données
    $pdo->prepare("DELETE FROM auth_sessions WHERE token_hash = :h")
        ->execute([':h' => $tokenHash]);
}

// Supprimer le cookie d'authentification en le mettant à expiration immédiate
setcookie('auth_token', '', time() - 3600, '/travail-carl-1/');

// Rediriger l'utilisateur vers la page de connexion
header("Location: login.php");
exit;