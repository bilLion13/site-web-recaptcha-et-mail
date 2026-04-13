<?php
/**
 * Outil de Hachage de Mot de Passe
 * 
 * Ce fichier est un utilitaire de développement pour générer des hachés de mot de passe sécurisés
 * Accepte un paramètre GET 'pw' (par défaut 'Carl') et affiche son hash en utilisant password_hash()
 * 
 * Utilisation : http://localhost/travail-carl-1/tools_hash.php?pw=motdepasse
 */

// Récupérer le mot de passe depuis l'URL ou utiliser la valeur par défaut
$pw = $_GET['pw'] ?? 'Carl';

// Afficher le mot de passe original
echo "<h3>Mot de passe: " . htmlspecialchars($pw) . "</h3>";
echo "<p>Hash:</p>";
// Afficher le hash bcrypt du mot de passe (utilise l'algorithme PASSWORD_DEFAULT)
echo "<pre>" . password_hash($pw, PASSWORD_DEFAULT) . "</pre>";
?>