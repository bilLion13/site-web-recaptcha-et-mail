<?php
/**
 * Fichier de Configuration de la Base de Données
 * 
 * Ce fichier établit la connexion à la base de données MySQL en utilisant PDO (PHP Data Objects)
 * Les paramètres de connexion peuvent être modifiés selon votre environnement
 */

// Paramètres de connexion à la base de données
$DB_HOST = "localhost";     // Adresse du serveur MySQL
$DB_NAME = "travail_carl";  // Nom de la base de données
$DB_USER = "root";           // Utilisateur MySQL
$DB_PASS = "";              // Mot de passe MySQL

try {
    // Création d'une nouvelle instance PDO pour la connexion à MySQL
    $pdo = new PDO(
        "mysql:host=$DB_HOST;dbname=$DB_NAME;charset=utf8mb4",
        $DB_USER,
        $DB_PASS,
        [
            // ERRMODE_EXCEPTION : les erreurs lèvent une exception PDOException
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            // Les résultats des requêtes sont retournés sous forme de tableaux associatifs
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
        ]
    );
    // Définir le fuseau horaire de la base de données (EDT - Eastern Daylight Time)
    $pdo->exec("SET time_zone = '-04:00'");
} catch (PDOException $e) {
    // En cas d'erreur de connexion, afficher un message d'erreur et arrêter l'exécution
    die("Erreur de connexion à la base de données : " . $e->getMessage());
}
?>