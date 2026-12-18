<?php

declare(strict_types=1);

use App\controllers\AuthController;

$currentPage = $_GET['page'] ?? 'home';
$isLoggedIn = AuthController::isLoggedIn();
$isAdmin = AuthController::isAdmin();
$pseudo = (string) ($_SESSION['user']['pseudo'] ?? '');
$role = (string) ($_SESSION['user']['role'] ?? '');
$pseudoAffiche = $role == "admin" ? ($pseudo." (".$role.")") : $pseudo;
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ludothèque</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&family=Plus+Jakarta+Sans:wght@600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <header class="navigation">
        <div class="barre-navigation">
            <div class="liens-navigation">
                <a href="index.php?page=home" class="marque-ludotheque" aria-label="Accueil Ludothèque">
                    <span class="de-ludotheque">
                        <img src="assets/icons/logo-symbole.svg" alt="" width="35" height="35">
                    </span>
                    <span class="texte-ludotheque">Ludothèque</span>
                </a>

                <nav class="nav-principale" aria-label="Navigation principale">
                    <?php
                    $isCatalogActive = $currentPage === 'home';
                    ?>
                    <a href="index.php?page=home"
                       class="nav-item <?= $isCatalogActive ? 'is-active' : '' ?>"
                       <?= $isCatalogActive ? 'aria-current="page"' : '' ?>>
                        <span class="nav-item__label">Catalogue</span>
                        <span class="indicateur-actif" aria-hidden="true"></span>
                    </a>

                    <?php if ($isLoggedIn): ?>
                        <?php $isCollectionActive = $currentPage === 'collection'; ?>
                        <a href="index.php?page=collection"
                           class="nav-item <?= $isCollectionActive ? 'is-active' : '' ?>"
                           <?= $isCollectionActive ? 'aria-current="page"' : '' ?>>
                            <span class="nav-item__label">Ma collection</span>
                            <span class="indicateur-actif" aria-hidden="true"></span>
                        </a>

                        <?php $isPartiesActive = $currentPage === 'parties'; ?>
                        <a href="index.php?page=parties"
                           class="nav-item <?= $isPartiesActive ? 'is-active' : '' ?>"
                           <?= $isPartiesActive ? 'aria-current="page"' : '' ?>>
                            <span class="nav-item__label">Mes parties</span>
                            <span class="indicateur-actif" aria-hidden="true"></span>
                        </a>
                    <?php endif; ?>

                    <?php if ($isAdmin): ?>
                        <?php $isCreateActive = $currentPage === 'jeu_create'; ?>
                        <a href="index.php?page=jeu_create"
                           class="nav-item <?= $isCreateActive ? 'is-active' : '' ?>"
                           <?= $isCreateActive ? 'aria-current="page"' : '' ?>>
                            <span class="nav-item__label">Ajouter un jeu</span>
                            <span class="indicateur-actif" aria-hidden="true"></span>
                        </a>
                    <?php endif; ?>
                </nav>
            </div>

            <div class="compte">
                <?php if ($isLoggedIn): ?>
                    <a href="index.php?page=profile" class="compte-profil">
                        <img src="assets/icons/user.svg" alt="" width="18" height="18">
                        <span class="compte-profil__pseudo"><?= htmlspecialchars($pseudoAffiche, ENT_QUOTES, 'UTF-8') ?></span>
                    </a>
                    <a href="index.php?page=logout" class="compte-deconnexion">
                        <span class="compte-deconnexion__label">Déconnexion</span>
                    </a>
                <?php else: ?>
                    <a href="index.php?page=login" class="compte-connexion">
                        <span class="compte-connexion__label">Connexion</span>
                    </a>
                    <a href="index.php?page=register" class="compte-inscription">
                        <span class="compte-inscription__label">S'inscrire</span>
                    </a>
                <?php endif; ?>
            </div>
        </div>
    </header>

    <main class="page-main">
        <?= $content ?>
    </main>
    <footer class="site-footer">
    <div class="site-footer__inner">
        <a href="index.php?page=home" class="site-footer__brand">
            <img src="assets/icons/logo.svg" alt="Ludothèque" class="site-footer__logo">
            <span>Ludothèque</span>
        </a>

        <p class="site-footer__copy">© <?= date('Y') ?> Ludothèque · Tbesh</p>

        <nav class="site-footer__links" aria-label="Liens de pied de page">
            <a href="index.php?page=home">Catalogue</a>
            <span>·</span>
            <a href="index.php?page=collection">Ma collection</a>
        </nav>
    </div>
</footer>
</body>
</html>