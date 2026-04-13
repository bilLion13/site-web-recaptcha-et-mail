<?php
/**
 * Page de Connexion et d'Enregistrement
 * Version corrigée et améliorée
 */

require_once __DIR__ . '/config-captcha.php';
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/authentification.php';

// Si déjà connecté → redirection
if (current_user()) {
    header('Location: page_personnel.php');
    exit;
}

$erreur = '';
$success = '';

// ==================== TRAITEMENT CONNEXION ====================
if ($_SERVER['REQUEST_METHOD'] === 'POST' && !isset($_POST['create_user'])) {
    
    // Vérification du captcha en premier
    $recaptcha = $_POST['g-recaptcha-response'] ?? '';
    if (!$recaptcha) {
        $erreur = "Veuillez valider le captcha.";
    } else {
        $response = file_get_contents(
            "https://www.google.com/recaptcha/api/siteverify?secret=" . RECAPTCHA_V2_SECRET_KEY . "&response=" . $recaptcha
        );
        $responseKeys = json_decode($response, true);

        if (!$responseKeys["success"]) {
            $erreur = "Captcha invalide.";
        } else {
            // Captcha valide, on continue avec la connexion
            // Suppression ancien cookie
            if (!empty($_COOKIE['auth_token'])) {
                setcookie('auth_token', '', time() - 3600, '/travail-carl-1/');
                unset($_COOKIE['auth_token']);
            }

            $login = trim($_POST['uname'] ?? '');
            $motdepasse = $_POST['psw'] ?? '';

            if ($login === '' || $motdepasse === '') {
                $erreur = "Veuillez remplir tous les champs.";
            } else {
                $stmt = $pdo->prepare("SELECT * FROM users WHERE login = :login LIMIT 1");
                $stmt->execute([':login' => $login]);
                $utilisateur = $stmt->fetch();

                if ($utilisateur && password_verify($motdepasse, $utilisateur['password_hash'])) {

                    // Nettoyage anciennes sessions
                    $pdo->prepare("DELETE FROM auth_sessions WHERE user_id = :id")
                        ->execute([':id' => $utilisateur['id']]);

                    // Incrémenter compteur
                    $pdo->prepare("UPDATE users SET nb_connexions = nb_connexions + 1 WHERE id = :id")
                        ->execute([':id' => $utilisateur['id']]);

                    // Création nouvelle session
                    $token     = bin2hex(random_bytes(32));
                    $tokenHash = hash('sha256', $token);

                    $stmt = $pdo->prepare("
                        INSERT INTO auth_sessions 
                        (user_id, token_hash, created_at, last_activity, expires_at, user_agent, ip)
                        VALUES (:user_id, :token_hash, NOW(), NOW(), DATE_ADD(NOW(), INTERVAL 1 HOUR), :user_agent, :ip)
                    ");
                    $stmt->execute([
                        ':user_id'    => $utilisateur['id'],
                        ':token_hash' => $tokenHash,
                        ':user_agent' => $_SERVER['HTTP_USER_AGENT'],
                        ':ip'         => $_SERVER['REMOTE_ADDR']
                    ]);

                    setcookie("auth_token", $token, [
                        "expires"  => time() + 3600,
                        "path"     => "/travail-carl-1/",
                        "httponly" => true,
                        "samesite" => "Lax"
                    ]);

                    header("Location: page_personnel.php");
                    exit;
                } else {
                    $erreur = "Login ou mot de passe incorrect.";
                }
            }
        }
    }
}

// ==================== TRAITEMENT CRÉATION UTILISATEUR (ADMIN) ====================
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['create_user'])) {

    // === reCAPTCHA v3 (invisible) ===
    $recaptchaToken = $_POST['token'] ?? '';
    $secret = RECAPTCHA_V3_SECRET_KEY;

    $response = file_get_contents("https://www.google.com/recaptcha/api/siteverify?secret=$secret&response=$recaptchaToken");
    $responseKeys = json_decode($response, true);

    if (!$responseKeys["success"] || ($responseKeys["score"] ?? 0) < 0.5) {
        $erreur = "reCAPTCHA v3 invalide ou score trop faible.";
    } else {
        $login       = trim($_POST['login'] ?? '');
        $nom         = trim($_POST['nom'] ?? '');
        $courriel    = trim($_POST['courriel'] ?? '');
        $date_naissance = $_POST['date_naissance'] ?? '';
        $password    = $_POST['password'] ?? '';

        if (empty($login) || empty($nom) || empty($courriel) || empty($date_naissance) || empty($password)) {
            $erreur = "Tous les champs sont obligatoires.";
        } else {
            $password_hash = password_hash($password, PASSWORD_DEFAULT);

            $stmt = $pdo->prepare("
                INSERT INTO users (login, nom, courriel, date_naissance, password_hash, role, nb_connexions,is_active)
                VALUES (:login, :nom, :courriel, :date_naissance, :password_hash, 'usager', 0, 0)
            ");

            $stmt->execute([
                ':login'         => $login,
                ':nom'           => $nom,
                ':courriel'      => $courriel,
                ':date_naissance'=> $date_naissance,
                ':password_hash' => $password_hash
            ]);

            $success = "Utilisateur créé avec succès !";
        }
    }
}
?>

<script src="https://www.google.com/recaptcha/api.js"></script>
<?php require 'header-travail-carl.php'; ?>
<link href="style.css" rel="stylesheet">

<div class="auth-container">

    <!-- ==================== FORMULAIRE DE CONNEXION ==================== -->
    <div class="auth-card">
        <h2>Connexion</h2>

        <?php if ($erreur): ?>
            <div class="error-box"><?= htmlspecialchars($erreur) ?></div>
        <?php endif; ?>

        <?php if ($success): ?>
            <div class="success-box"><?= htmlspecialchars($success) ?></div>
        <?php endif; ?>

        <form method="post" class="d-flex flex-column gap-3">

    <input type="text" name="uname" placeholder="Nom d'utilisateur" required class="form-control">

    <input type="password" name="psw" placeholder="Mot de passe" required class="form-control">

    <!-- CAPTCHA centré -->
    <div class="d-flex justify-content-center">
        <div class="g-recaptcha" data-sitekey="<?= RECAPTCHA_V2_SITE_KEY ?>"></div>
    </div>

    <!-- BOUTON -->
    <button type="submit" class="btn btn-primary w-100">
        Se connecter
    </button>

</form>
    </div>


