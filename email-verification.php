<?php
/**
 * Système de vérification par Email - Version améliorée avec PHPMailer
 */

date_default_timezone_set('America/Toronto');

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

 require_once __DIR__ . '/vendor/autoload.php';   // ← Important : charge PHPMailer

class EmailVerification {
    private $dbConnection = null;
    private $tokenExpiry = 3600; // 1 heure

    // Configuration Gmail (à modifier avec tes vraies infos)
    private $smtpServer = 'smtp.gmail.com';
    private $smtpPort = 587;
    private $senderEmail = 'dongmokenfackbilljunior@gmail.com';           // ← CHANGE ÇA
    private $senderPassword = 'stks vlnn lljt pzjf'; // ← CHANGE ÇA (App Password Google)
    private $senderName = 'Travail Carl PHP';

    public function __construct($dbConnection = null) {
        $this->dbConnection = $dbConnection;
    }

    /**
     * Générer un code de vérification (6 caractères)
     */
    private function generateVerificationCode($length = 6) {
        return strtoupper(substr(md5(random_bytes(32)), 0, $length));
    }

    /**
     * Envoyer l'email avec PHPMailer (beaucoup plus fiable que mail())
     */
    public function sendVerificationEmail($userEmail, $userName) {
        $verificationCode = $this->generateVerificationCode();
        $token = bin2hex(random_bytes(32));
        $expiresAt = date('Y-m-d H:i:s', time() + 3600); // expire dans 1 heure

        // Sauvegarde en DB
        $stmt = $this->dbConnection->prepare("
            UPDATE users 
            SET verification_token = :token, token_expiry = :expiry
            WHERE courriel = :email
        ");

        $stmt->execute([
            ':token' => $token,
            ':expiry' => $expiresAt,
            ':email' => $userEmail
        ]);

        // Lien d'activation
        $link = "http://10.10.211.46/travail-carl-1/activate.php?token=$token";

        // Sauvegarde en session
        $_SESSION['verification_code'] = $verificationCode;
        $_SESSION['verification_email'] = $userEmail;
        $_SESSION['verification_token'] = $token;
        $_SESSION['verification_expires'] = strtotime($expiresAt);

        // Envoi avec PHPMailer
        $mail = new PHPMailer(true);

        try {
            // Configuration SMTP
            $mail->isSMTP();
            $mail->Host       = $this->smtpServer;
            $mail->SMTPAuth   = true;
            $mail->Username   = $this->senderEmail;
            $mail->Password   = $this->senderPassword;
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
            $mail->Port       = $this->smtpPort;

            // Expéditeur et destinataire
            $mail->setFrom($this->senderEmail, $this->senderName);
            $mail->addAddress($userEmail, $userName);

            // Contenu de l'email
            $mail->isHTML(true);
            $mail->Subject = "Activation de votre compte";

            $mail->Body = "
            <p>Bonjour $userName,</p>

            <p>Merci de vous être inscrit !</p>

            <p>Cliquez sur ce lien pour activer votre compte :</p>

            <a href='$link'>$link</a>

            <p> Ce lien expire dans 1 heure.</p>
            ";

            $mail->send();

            return [
                'success' => true,
                'code'    => $verificationCode,
                'message' => 'Email de vérification envoyé avec succès'
            ];

        } catch (Exception $e) {
            return [
                'success' => false,
                'code'    => $verificationCode,
                'message' => 'Erreur PHPMailer : ' . $mail->ErrorInfo
            ];
        }
    }

    // Quand l’utilisateur valide son email avec le code reçu
    public function verifyCode($inputCode) {

        if ($_SESSION['verification_code'] === strtoupper($inputCode)) {

        $_SESSION['email_verified'] = true;

        // AJOUT IMPORTANT
        $stmt = $this->dbConnection->prepare("
            UPDATE users SET is_active = 1 WHERE courriel = :email
        ");
        $stmt->execute([
            ':email' => $_SESSION['verification_email']
        ]);

        unset($_SESSION['verification_code'], $_SESSION['verification_expires'], $_SESSION['verification_token']);

        return ['success' => true, 'message' => 'Email vérifié avec succès'];
        }

        return ['success' => false, 'message' => 'Code incorrect'];
    }

    public static function isEmailVerified() {
        return isset($_SESSION['email_verified']) && $_SESSION['email_verified'] === true;
    }

    public function resetVerification() {
        unset($_SESSION['verification_code'], $_SESSION['verification_expires'], 
              $_SESSION['verification_token'], $_SESSION['verification_email']);
    }
}
?>