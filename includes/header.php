<?php
/**
 * includes/header.php
 * Barre de navigation réutilisable et initialisation de la session.
 */
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($page_title) ? $page_title . " - eLearning Bamako" : "eLearning Bamako"; ?></title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- FontAwesome Icons -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <!-- Style CSS personnalisé -->
    <link rel="stylesheet" href="public/css/style.css">
</head>
<body>
    <!-- Barre de Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark sticky-top">
        <div class="container">
            <a class="navbar-brand fw-bold d-flex align-items-center" href="index.php">
                <span class="mali-flag-dot me-2"></span> eLearning <span class="text-warning ms-1">Bamako</span>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto align-items-center">
                    <li class="nav-item">
                        <a class="nav-link nav-link-mali" href="index.php"><i class="fa-solid fa-house me-1"></i> Accueil</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link nav-link-mali" href="cours.php"><i class="fa-solid fa-graduation-cap me-1"></i> Nos Cours</a>
                    </li>
                    <?php if (isset($_SESSION['user_id'])): ?>
                        <li class="nav-item">
                            <a class="nav-link nav-link-mali" href="dasboard.php"><i class="fa-solid fa-chart-line me-1"></i> Tableau de bord</a>
                        </li>
                        <li class="nav-item ms-lg-2">
                            <span class="navbar-text text-white-50 me-2 small">
                                <i class="fa-solid fa-user text-success"></i> <?php echo htmlspecialchars($_SESSION['user_name']); ?>
                            </span>
                        </li>
                        <li class="nav-item">
                            <a class="btn btn-outline-danger btn-sm rounded-pill px-3 ms-2" href="logout.php"><i class="fa-solid fa-sign-out-alt"></i> Quitter</a>
                        </li>
                    <?php else: ?>
                        <li class="nav-item ms-lg-2">
                            <a class="btn btn-outline-light btn-sm rounded-pill px-3 me-2" href="login.php">Connexion</a>
                        </li>
                        <li class="nav-item">
                            <a class="btn btn-success btn-sm rounded-pill px-3 text-white" href="register.php">Inscription</a>
                        </li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </nav>