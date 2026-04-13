<?php
/**
 * Page d'Administration
 * 
 * Gère les opérations d'administration des utilisateurs :
 * - Création d'utilisateurs
 * - Suppression d'utilisateurs (admin uniquement)
 * - Modification des rôles (admin uniquement)
 * - Affichage de la liste des utilisateurs
 */

require_once __DIR__ . "/authentification.php";
require_once __DIR__ . "/db.php";

// Exiger que l'utilisateur soit authentifié
$user = require_auth();

// Vérifier si l'utilisateur a le rôle d'administrateur
$isAdmin = ($user && $user['role'] === 'admin');

// Message d'action pour afficher les retours utilisateur
$actionMsg = "";

// Initialiser le token CSRF pour la protection contre les attaques CSRF
if (empty($_SESSION['csrf'])) {
    $_SESSION['csrf'] = bin2hex(random_bytes(16));
}

// =====================
// TRAITEMENT DES REQUÊTES POST
// =====================
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Vérifier le token CSRF pour la sécurité
    if (!hash_equals($_SESSION['csrf'], $_POST['csrf'] ?? '')) {
        $actionMsg = "Erreur de sécurité.";
    } else {

        // Créer un nouvel utilisateur
        if (isset($_POST['create_user'])) {

            // Récupérer et nettoyer les données du formulaire
            $login = trim($_POST['login']);
            $nom = trim($_POST['nom']);
            $courriel = trim($_POST['courriel']);
            $date_naissance = $_POST['date_naissance'];
            // Hacher le mot de passe de manière sécurisée
            $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

            // Insérer le nouvel utilisateur dans la base de données
            $stmt = $pdo->prepare("
                INSERT INTO users (login, nom, courriel, date_naissance, password_hash, role, nb_connexions)
                VALUES (:login, :nom, :courriel, :date_naissance, :password, 'usager', 0)
            ");

            $stmt->execute([
                ':login' => $login,
                ':nom' => $nom,
                ':courriel' => $courriel,
                ':date_naissance' => $date_naissance,
                ':password' => $password
            ]);

            $actionMsg = "Utilisateur ajouté.";
        }

        // Supprimer un utilisateur (admin uniquement)
        if ($isAdmin && isset($_POST['delete_user_id'])) {

            $id = (int)$_POST['delete_user_id'];

            // Empêcher un administrateur de supprimer son propre compte
            if ($id === (int)$user['id']) {
                $actionMsg = "Impossible de supprimer votre compte.";
            } else {
                // Supprimer l'utilisateur de la base de données
                $pdo->prepare("DELETE FROM users WHERE id = :id")
                    ->execute([':id' => $id]);

                $actionMsg = "Utilisateur supprimé.";
            }
        }

        // Modifier le rôle d'un utilisateur (admin uniquement)
        if ($isAdmin && isset($_POST['toggle_role_user_id'])) {

            $id = (int)$_POST['toggle_role_user_id'];
            // Basculer entre 'admin' et 'usager'
            $newRole = ($_POST['new_role'] === 'admin') ? 'admin' : 'usager';

            // Mettre à jour le rôle dans la base de données
            $pdo->prepare("UPDATE users SET role = :r WHERE id = :id")
                ->execute([':r' => $newRole, ':id' => $id]);

            $actionMsg = "Rôle modifié.";
        }
    }
}

// =====================
// RÉCUPÉRATION DES DONNÉES
// =====================
$users = [];
$totalConnexions = 0;

// Charger les données des utilisateurs si connecté
if ($user) {
    // Récupérer tous les utilisateurs
    $users = $pdo->query("
        SELECT id, login, nom, courriel, role, date_naissance, nb_connexions 
        FROM users ORDER BY login
    ")->fetchAll();

    // Calculer le nombre total de connexions
    $totalConnexions = $pdo->query("
        SELECT COALESCE(SUM(nb_connexions),0) AS total FROM users
    ")->fetch()['total'];
}

require 'header-travail-carl.php';
?>

<link href="style.css" rel="stylesheet">

<div class="page-container">

    <h1 class="mb-4 text-white">Administration</h1>

    <!-- MESSAGE -->
    <?php if ($actionMsg): ?>
        <div class="alert alert-info"><?= htmlspecialchars($actionMsg) ?></div>
    <?php endif; ?>

    <!-- FORMULAIRE (TOUJOURS VISIBLE) -->
    <div class="content-card mb-4">
        <h3>Ajouter utilisateur</h3>

        <form method="post" class="row g-3 mt-2">
            <input type="hidden" name="csrf" value="<?= $_SESSION['csrf'] ?>">

            <div class="col-md-3">
                <input class="form-control" name="login" placeholder="Login" required>
            </div>

            <div class="col-md-3">
                <input class="form-control" name="nom" placeholder="Nom" required>
            </div>

            <div class="col-md-3">
                <input class="form-control" name="courriel" placeholder="Email" required>
            </div>

            <div class="col-md-3">
                <input type="date" class="form-control" name="date_naissance" required>
            </div>

            <div class="col-md-6">
                <input type="password" class="form-control" name="password" placeholder="Mot de passe" required>
            </div>

            <div class="col-md-6">
                <button class="btn btn-success w-100" name="create_user">
                    Créer utilisateur
                </button>
            </div>
        </form>
    </div>

    <!-- SI PAS CONNECTÉ -->
    <?php if (!$user): ?>
        <div class="alert alert-warning">
            Vous devez être connecté pour voir les informations des utilisateurs.
        </div>
    <?php else: ?>

    <!-- INFOS USER CONNECTÉ -->
    <div class="alert alert-dark">
        <strong><?= htmlspecialchars($user['nom']) ?></strong>
        (<?= htmlspecialchars($user['role']) ?>)
        | <?= htmlspecialchars($user['courriel']) ?>
    </div>

    <!-- TABLE -->
    <div class="content-card">
        <h3>Utilisateurs</h3>

        <table class="table table-striped table-hover mt-3">
            <thead>
                <tr>
                    <th>Login</th>
                    <th>Nom</th>
                    <th>Email</th>
                    <th>Date naissance</th>
                    <th>Rôle</th>
                    <th>Connexions</th>
                    <?php if ($isAdmin): ?><th>Actions</th><?php endif; ?>
                </tr>
            </thead>

            <tbody>
            <?php foreach ($users as $u): ?>
                <tr>
                    <td><?= htmlspecialchars($u['login']) ?></td>
                    <td><?= htmlspecialchars($u['nom']) ?></td>
                    <td><?= htmlspecialchars($u['courriel']) ?></td>
                    <td><?= htmlspecialchars($u['date_naissance']) ?></td>

                    <td>
                        <?php if ($isAdmin): ?>
                        <form method="post">
                            <input type="hidden" name="csrf" value="<?= $_SESSION['csrf'] ?>">
                            <input type="hidden" name="toggle_role_user_id" value="<?= $u['id'] ?>">
                            <input type="hidden" name="new_role" value="<?= $u['role'] === 'admin' ? 'usager' : 'admin' ?>">

                            <input type="checkbox"
                                onchange="this.form.submit()"
                                <?= $u['role'] === 'admin' ? 'checked' : '' ?>>
                        </form>
                        <?php else: ?>
                            <?= htmlspecialchars($u['role']) ?>
                        <?php endif; ?>
                    </td>

                    <td><?= (int)$u['nb_connexions'] ?></td>

                    <?php if ($isAdmin): ?>
                    <td>
                        <form method="post" onsubmit="return confirm('Supprimer ?');">
                            <input type="hidden" name="csrf" value="<?= $_SESSION['csrf'] ?>">
                            <input type="hidden" name="delete_user_id" value="<?= $u['id'] ?>">
                            <button class="btn btn-danger btn-sm">Supprimer</button>
                        </form>
                    </td>
                    <?php endif; ?>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>

        
    </div>
    <div class="content-card">
            Total connexions :
            <span class="badge bg-primary"><?= $totalConnexions ?></span>
    </div>

    <?php endif; ?>

</div>