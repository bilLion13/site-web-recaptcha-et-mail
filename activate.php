<?php
require_once __DIR__ . '/db.php';

$token = $_GET['token'] ?? '';

if (!$token) {
    die("Token invalide.");
}
var_dump($user['token_expiry']);
var_dump(strtotime($user['token_expiry']));
var_dump(time());
die();
// Chercher utilisateur
$stmt = $pdo->prepare("
    SELECT * FROM users 
    WHERE verification_token = :token
    LIMIT 1
");

$stmt->execute([':token' => $token]);
$user = $stmt->fetch();

if (!$user) {
    die("Lien invalide.");
}

// Vérifier expiration
if (!$user['token_expiry'] || strtotime($user['token_expiry']) < time()) {
    die("Lien expiré.");
}

// Activer le compte
$pdo->prepare("
    UPDATE users 
    SET is_active = 1, verification_token = NULL, token_expiry = NULL
    WHERE id = :id
")->execute([':id' => $user['id']]);

echo " Compte activé ! <a href='login.php'>Se connecter</a>";