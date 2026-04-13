<?php
/**
 * Configuration globale pour tous les systèmes de captcha
 */

// Configuration de la base de données
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'verification_db');

// Configuration reCAPTCHA v2
define('RECAPTCHA_V2_SITE_KEY', getenv('RECAPTCHA_SITE_KEY_V2'));
define('RECAPTCHA_V2_SECRET_KEY', getenv('RECAPTCHA_SECRET_KEY_V2'));
    
// Configuration reCAPTCHA v3
define('RECAPTCHA_V3_SITE_KEY', getenv('RECAPTCHA_SITE_KEY_V3'));
define('RECAPTCHA_V3_SECRET_KEY', getenv('RECAPTCHA_SECRET_KEY_V3'));

define('hcaptcha_site_key', getenv('HCAPTCHA_SITE_KEY'));
define('hcaptcha_secret_key', getenv('HCAPTCHA_SECRET_KEY'));

// Configuration Email
define('SMTP_SERVER', 'smtp.gmail.com');
define('SMTP_PORT', 587);
define('SENDER_EMAIL', 'votre-email@gmail.com');
define('SENDER_PASSWORD', 'votre-mot-de-passe-app'); // Utiliser un mot de passe d'application Google

// Configuration de sécurité
define('EMAIL_VERIFICATION_EXPIRY', 3600); // 1 heure en secondes
define('MAX_VERIFICATION_ATTEMPTS', 5);
define('VERIFICATION_ATTEMPT_TIMEOUT', 300); // 5 minutes

// Fonction pour établir une connexion à la base de données
function getDatabaseConnection() {
    static $connection = null;
    
    if ($connection === null) {
        // Vérifier si la classe mysqli existe (extension PHP installée)
        if (!class_exists('mysqli')) {
            error_log('ERREUR: Extension mysqli non disponible');
            die('<div style="background: #f8d7da; color: #721c24; padding: 15px; border-radius: 5px; margin: 20px; border: 1px solid #f5c6cb; font-family: Arial;">' .
                 '<strong style="font-size: 16px;">❌ Erreur de Configuration</strong><br><br>' .
                 'L\'extension PHP <code style="background: #fff3cd; padding: 2px 6px; border-radius: 3px;">mysqli</code> n\'est pas disponible.<br><br>' .
                 '<strong>Comment corriger:</strong><br>' .
                 '1. Ouvrez votre fichier <code>php.ini</code><br>' .
                 '2. Trouvez la ligne: <code>;extension=mysqli</code> (avec un point-virgule au début)<br>' .
                 '3. Changez-la à: <code>extension=mysqli</code> (sans le point-virgule)<br>' .
                 '4. Sauvegardez et redémarrez PHP<br><br>' .
                 '<strong>Ou vous pouvez tester sans base de données</strong> - le captcha bicyclette et reCAPTCHA fonctionnent sans BD.' .
                 '</div>');
        }
        
        $connection = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
        
        if ($connection->connect_error) {
            die('Erreur de connexion à la base de données: ' . $connection->connect_error);
        }
        
        $connection->set_charset("utf8mb4");
    }
    
    return $connection;
}

// Créer les tables nécessaires si elles n'existent pas
function initializeDatabase() {
    $conn = getDatabaseConnection();
    
    // Table pour les vérifications par email
    $createTableSQL = "CREATE TABLE IF NOT EXISTS email_verifications (
        id INT AUTO_INCREMENT PRIMARY KEY,
        email VARCHAR(255) UNIQUE NOT NULL,
        token VARCHAR(255),
        code VARCHAR(10),
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        expires_at DATETIME,
        verified_at DATETIME NULL,
        INDEX idx_email (email),
        INDEX idx_token (token)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";
    
    if (!$conn->query($createTableSQL)) {
        error_log('Erreur création table email_verifications: ' . $conn->error);
    }
    
    // Table pour les tentatives de vérification
    $createAttemptsSQL = "CREATE TABLE IF NOT EXISTS verification_attempts (
        id INT AUTO_INCREMENT PRIMARY KEY,
        email VARCHAR(255) NOT NULL,
        attempt_time TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        success BOOLEAN DEFAULT FALSE,
        ip_address VARCHAR(45),
        INDEX idx_email (email),
        INDEX idx_time (attempt_time)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";
    
    if (!$conn->query($createAttemptsSQL)) {
        error_log('Erreur création table verification_attempts: ' . $conn->error);
    }
}

?>
