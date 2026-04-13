<?php
/**
 * Page de création d'utilisateur
 * Avec reCAPTCHA v3 + Vérification par email
 */

require_once __DIR__ . '/db.php';
require_once __DIR__ . '/authentification.php';
require_once __DIR__ . '/email-verification.php';   // ← le fichier avec ta classe EmailVerification

// Redirection si déjà connecté
if (current_user()) {
    header('Location: page_personnel.php');
    exit;
}
define('hcaptcha_site_key', getenv('HCAPTCHA_SITE_KEY'));
define('hcaptcha_secret_key', getenv('HCAPTCHA_SECRET_KEY'));

// Configuration reCAPTCHA v3 (à mettre idéalement dans un fichier config.php)
define('RECAPTCHA_V3_SITE_KEY', getenv('RECAPTCHA_SITE_KEY_V3'));
define('RECAPTCHA_V3_SECRET_KEY', getenv('RECAPTCHA_SECRET_KEY_V3'));
$erreur = '';
$success = '';

// Traitement du formulaire
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $hcaptchaResponse = $_POST['h-captcha-response'] ?? '';

if (empty($hcaptchaResponse)) {
    $erreur = "Veuillez valider le captcha.";
} else {

    $verify = file_get_contents(
        "https://hcaptcha.com/siteverify?secret=" . hcaptcha_secret_key .
        "&response=" . $hcaptchaResponse .
        "&remoteip=" . $_SERVER['REMOTE_ADDR']
    );

    $responseData = json_decode($verify, true);

    if (!$responseData['success']) {
        $erreur = "Captcha invalide, veuillez réessayer.";
    } else {
        // Récupération des données
        $login          = trim($_POST['login'] ?? '');
        $nom            = trim($_POST['nom'] ?? '');
        $courriel       = trim($_POST['courriel'] ?? '');
        $date_naissance = $_POST['date_naissance'] ?? '';
        $password       = $_POST['password'] ?? '';

        if (empty($login) || empty($nom) || empty($courriel) || empty($date_naissance) || empty($password)) {
            $erreur = "Tous les champs sont obligatoires.";
        } elseif (!filter_var($courriel, FILTER_VALIDATE_EMAIL)) {
            $erreur = "Adresse email invalide.";
        } else {
            // Hash du mot de passe
            $password_hash = password_hash($password, PASSWORD_DEFAULT);

            // Insertion dans la base de données
            $stmt = $pdo->prepare("
                INSERT INTO users (login, nom, courriel, date_naissance, password_hash, role, nb_connexions)
                VALUES (:login, :nom, :courriel, :date_naissance, :password_hash, 'usager', 0)
            ");

            try {
                $stmt->execute([
                    ':login'          => $login,
                    ':nom'            => $nom,
                    ':courriel'       => $courriel,
                    ':date_naissance' => $date_naissance,
                    ':password_hash'  => $password_hash
                ]);

                // Envoi du code de vérification par email
                $emailVerif = new EmailVerification($pdo);   // utilise ta classe
                $result = $emailVerif->sendVerificationEmail($courriel, $nom);

                if ($result['success']) {
                    // On stocke l'email en session pour la page de vérification
                    $_SESSION['pending_email'] = $courriel;
                    $_SESSION['just_created'] = true;

                    echo "📧 Un email d’activation a été envoyé. Vérifiez votre boîte mail.";
                    exit;
                } else {
                    $erreur = "Utilisateur créé, mais l'email de vérification n'a pas pu être envoyé.";
                }

            } catch (Exception $e) {
                $erreur = "Erreur lors de la création de l'utilisateur : " . $e->getMessage();
            }
        }
    }
}
}
?>

<?php require 'header-travail-carl.php'; ?>

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow">
                <div class="card-header bg-success text-white">
                    <h3 class="mb-0">Créer un nouveau compte</h3>
                </div>
                <div class="card-body">

                    <?php if ($erreur): ?>
                        <div class="alert alert-danger"><?= htmlspecialchars($erreur) ?></div>
                    <?php endif; ?>

                    <?php if ($success): ?>
                        <div class="alert alert-success"><?= htmlspecialchars($success) ?></div>
                    <?php endif; ?>

                    <form method="post" id="createForm">
                        <div class="mb-3">
                            <label class="form-label">Login</label>
                            <input type="text" name="login" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Nom complet</label>
                            <input type="text" name="nom" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Email</label>
                            <input type="email" name="courriel" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Date de naissance</label>
                            <input type="date" name="date_naissance" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Mot de passe</label>
                            <input type="password" name="password" class="form-control" required>
                        </div>

                        
                        <!-- hCaptcha -->
                        <script src="https://js.hcaptcha.com/1/api.js" async defer></script>

                        <div class="h-captcha" 
                            data-sitekey="<?= hcaptcha_site_key ?>">
                        </div>

                        <button type="submit" class="btn btn-success w-100" id="submitBtn">
                            Créer le compte
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>


