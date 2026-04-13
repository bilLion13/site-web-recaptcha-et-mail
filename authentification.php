
<?php
/**
 * Système d'Authentification et de Gestion de Session
 * 
 * Ce fichier gère l'authentification des utilisateurs, la vérification des sessions,
 * et le suivi du timeout d'inactivité pour la sécurité de l'application
 */

// Définir le fuseau horaire par défaut pour toute l'application
date_default_timezone_set('America/Toronto');
require_once __DIR__ . "/db.php";

// Démarrer la session PHP pour gérer les variables de session
session_start();

// Temps d'inactivité maximum en secondes avant expiration automatique de la session
const IDLE_TIMEOUT_SECONDS = 20;

/**
 * Fonction de redirection vers la page de connexion
 * Utilisée quand l'utilisateur n'est pas authentifié
 */
function redirect_to_login(): void {
    header("Location: login.php");
    exit;
}

/**
 * Récupère les informations de l'utilisateur connecté
 * 
 * Vérifie le token d'authentification, valide la session,
 * gère le timeout d'inactivité, et retourne les données utilisateur
 * 
 * @return ?array Retourne un tableau avec les données utilisateur, ou null si non authentifié
 */
function current_user(): ?array {
    global $pdo;

    // Vérifier si le cookie d'authentification existe
    if (empty($_COOKIE['auth_token'])) {
        return null;
    }

    // Récupérer le token depuis le cookie et le hacher
    $token     = $_COOKIE['auth_token'];
    $tokenHash = hash('sha256', $token);

    // Requête pour récupérer la session et l'utilisateur associé
    $stmt = $pdo->prepare("
        SELECT s.id AS session_id, s.user_id, s.last_activity, s.expires_at,
               u.login, u.nom, u.courriel, u.role, u.date_naissance, u.nb_connexions,u.verification_token, u.token_expiry
        FROM auth_sessions s
        JOIN users u ON u.id = s.user_id
        WHERE s.token_hash = :h
        LIMIT 1
    ");
    $stmt->execute([':h' => $tokenHash]);
    $row = $stmt->fetch();

    // Si aucune session trouvée, l'utilisateur n'est pas authentifié
    if (!$row) return null;

    // Calculer le temps d'inactivité en secondes
    $last    = strtotime($row['last_activity']);
    $now     = time();
    $expires = $row['expires_at'] ? strtotime($row['expires_at']) : null;
    $idle    = $now - $last;
    
    // DEBUG TEMPORAIRE - Enregistrer les informations de session
    error_log("IDLE: $idle | LAST: " . $row['last_activity'] . " | NOW: " . date('Y-m-d H:i:s'));
    error_log("EXPIRES: " . $row['expires_at']);

    // Vérifier si la session est expirée (timeout d'inactivité ou date d'expiration dépassée)
    if (
        !$last ||
        $idle > IDLE_TIMEOUT_SECONDS ||
        ($expires && $now > $expires)
    ) {
        // Supprimer la session expirée de la base de données
        $pdo->prepare("DELETE FROM auth_sessions WHERE id = :id")
            ->execute([':id' => $row['session_id']]);

        // Supprimer le cookie d'authentification
        setcookie('auth_token', '', $now - 3600, '/travail-carl-1/');
        return null;
    }

    // Mettre à jour le timestamp de dernière activité pour maintenir la session active
    $pdo->prepare("
        UPDATE auth_sessions SET last_activity = NOW() WHERE id = :id
    ")->execute([':id' => $row['session_id']]);

    // Retourner les informations de l'utilisateur
    return [
        'id'             => (int)$row['user_id'],
        'login'          => $row['login'],
        'nom'            => $row['nom'],
        'courriel'       => $row['courriel'],
        'role'           => $row['role'],
        'date_naissance' => $row['date_naissance'],
        'nb_connexions'  => (int)$row['nb_connexions']
    ];
}

/**
 * Exige que l'utilisateur soit authentifié
 * 
 * Vérifie si l'utilisateur est connecté et le redirige vers la login si ce n'est pas le cas
 * 
 * @return array Retourne les données de l'utilisateur authentifié
 */
function require_auth(): array {
    $u = current_user();
    if (!$u) {
        header("Location: login.php");
        exit;
    }
    if ($u['verification_token'] != null) {
        die("Compte non activé.");
    }
    return $u;
}