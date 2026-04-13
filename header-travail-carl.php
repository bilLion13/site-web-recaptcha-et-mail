<?php
/**
 * En-tête et Barre de Navigation
 * 
 * Ce fichier contient la barre de navigation Bootstrap et l'en-tête HTML commun
 * Affiche différentes options de menu selon l'état de connexion de l'utilisateur
 */

require_once __DIR__ . '/authentification.php';

// Récupérer les informations de l'utilisateur connecté
$user = current_user() ?? null;
?>

<?php
// Configuration des paramètres d'affichage des erreurs (développement)
ini_set('display_errors', 1);
error_reporting(E_ALL);

// URL de base pour les liens de navigation
define('BASE_URL', '/travail-carl-1/');

/**
 * Génère un élément de navigation
 * 
 * @param string $page Nom du fichier PHP (ex: "page1.php")
 * @param string $label Texte affiché dans le menu
 * @param string|null $href URL personnalisée (optionnel)
 * @return string Élément HTML de navigation
 */
function nav_item(string $page, string $label, string $href = null): string
{
    // Récupérer le fichier actuel
    $currentPage = basename($_SERVER['PHP_SELF']);
    // Marquer l'élément comme actif s'il correspond à la page actuelle
    $active = ($currentPage === $page) ? 'active' : '';
    // Utiliser l'URL personnalisée ou construire l'URL par défaut
    $href = $href ?? BASE_URL . $page;

    return "<li class='nav-item'>
                <a class='nav-link $active' href='$href'>$label</a>
            </li>";
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Projet web</title>

  <!-- Bootstrap CSS pour le style et la responsivité -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <!-- CSS personnalisé de l'application -->
  <link href="<?= BASE_URL ?>style.css" rel="stylesheet">
</head>
<body>

<!-- Barre de navigation principale -->
<nav class="navbar navbar-expand-md navbar-dark bg-dark shadow sticky-top">
  <div class="container">

    <!-- Logo/Marque -->
    <a class="navbar-brand fw-bold" href="<?= BASE_URL ?>page1.php">
        Travail Carl PHP
    </a>

    <!-- Bouton hamburger pour mobile -->
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarCollapse">
      <span class="navbar-toggler-icon"></span>
    </button>

    <!-- Menu de navigation -->
    <div class="collapse navbar-collapse" id="navbarCollapse">

      <!-- Pages de navigation (alignées à droite) -->
      <ul class="navbar-nav ms-auto">

        <?php
        // Afficher les liens de navigation
        echo nav_item("page1.php", "Accueil");
        echo nav_item("page2.php", "Page 2");
        echo nav_item("page_personnel.php", "Personnel");
        echo nav_item("page_admin.php", "Administration");
        echo nav_item("creation-utilisateur.php", "Créer un compte");

        // Afficher le lien Login ou Logout selon l'état de connexion
        if (!$user) {
            echo nav_item("login.php", "Login");
        } else {
            echo nav_item("logout.php", "Logout");
        }
        ?>

      </ul>

      <!-- Afficher les informations de l'utilisateur connecté -->
      <?php if ($user): ?>
        <span class="navbar-text text-light ms-3">
            <?= htmlspecialchars($user['nom'] ?? '') ?>
            (<?= htmlspecialchars($user['role'] ?? '') ?>)
        </span>
      <?php endif; ?>

    </div>
  </div>
</nav>

<!-- Contenu principal de la page -->
<main class="container">
</main>

<!-- AJOUTE ÇA -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>