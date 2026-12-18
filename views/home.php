<?php

declare(strict_types=1);

use App\controllers\AuthController;

$isLoggedIn = AuthController::isLoggedIn();
$jeux = $jeux ?? [];
$q = $q ?? '';
$collectionIds = $collectionIds ?? [];
?>

<section class="bienvenue">
    <div class="bienvenue-banniere">
        <div class="introduction">
            <h2 id="titre-bienvenue" class="titre-intro">
                Gère ta ludothèque, tes mémos de règles et tes parties
            </h2>

            <form method="get" action="index.php" class="recherche-catalogue" role="search">
                <input type="hidden" name="page" value="home">

                <div class="recherche">
                    <span class="recherche-icone">
                        <img src="assets/icons/search.svg" alt="" width="18" height="18">
                    </span>

                    <input
                        type="search"
                        id="champ-recherche"
                        name="q"
                        class="recherche-input"
                        value="<?= htmlspecialchars((string) $q, ENT_QUOTES, 'UTF-8') ?>"
                        placeholder="Rechercher un jeu de société..."
                    >

                    <button type="submit" class="recherche-bouton">
                        <span class="recherche-bouton__label">Rechercher</span>
                    </button>
                </div>
            </form>
        </div>

        <div class="illustration">
            <img
                src="assets/images/illustration.jpg"
                alt="Tuiles hexagonales, dé et pions en bois posés sur une table"
                class="illustration-image"
            >
        </div>
    </div>
</section>

<section class="catalogue">
    <div class="catalogue-en-tete">
        <div>
            <h2 id="titre-catalogue" class="catalogue-titre">Tout le catalogue</h2>
        </div>
    </div>

    <?php if (empty($jeux)): ?>
        <div class="catalogue-vide">
            <p>
                Aucun jeu trouvé<?= $q !== '' ? ' pour « ' . htmlspecialchars((string) $q, ENT_QUOTES, 'UTF-8') . ' »' : '' ?>.
            </p>
            <?php if ($q !== ''): ?>
                <a href="index.php?page=home" class="catalogue-btn-reset">Réinitialiser</a>
            <?php endif; ?>
        </div>
    <?php else: ?>
        <div class="catalogue-grille">
            <?php foreach ($jeux as $jeu): ?>
                <?php
                $jeuId = (int) ($jeu['id_jeu'] ?? 0);
                $titre = (string) ($jeu['titre'] ?? 'Jeu sans titre');
                $imageUrl = (string) ($jeu['image_url'] ?? '');
                $joueursMin = (int) ($jeu['joueurs_min'] ?? 1);
                $joueursMax = (int) ($jeu['joueurs_max'] ?? $joueursMin);
                $dureeMinutes = (int) ($jeu['duree_minutes'] ?? 0);
                $ageMin = (int) ($jeu['age_min'] ?? 0);

                $texteJoueurs = ($joueursMin === $joueursMax)
                    ? $joueursMin . ' joueur' . ($joueursMin > 1 ? 's' : '')
                    : $joueursMin . '-' . $joueursMax . ' joueurs';

                $inCollection = $isLoggedIn && in_array($jeuId, $collectionIds, true);
                $detailUrl = 'index.php?page=jeu_detail&id=' . $jeuId;
                $loginUrl = 'index.php?page=login';
                ?>
                <article class="jeu-carte">
                    <a href="<?= htmlspecialchars($detailUrl, ENT_QUOTES, 'UTF-8') ?>"
                       class="jeu-carte__visuel">
                        <?php if ($imageUrl !== ''): ?>
                            <img
                                src="<?= htmlspecialchars($imageUrl, ENT_QUOTES, 'UTF-8') ?>"
                                alt="<?= htmlspecialchars($titre, ENT_QUOTES, 'UTF-8') ?>"
                                class="jeu-carte__image"
                                loading="lazy"
                            >
                        <?php else: ?>
                            <span class="jeu-carte__sans-image">Aucune image</span>
                        <?php endif; ?>
                    </a>

                    <div class="jeu-carte__corps">
                        <h3 class="jeu-carte__titre">
                            <?= htmlspecialchars($titre, ENT_QUOTES, 'UTF-8') ?>
                        </h3>

                        <div class="jeu-carte__caracteristiques">
                            <span class="jeu-bulle"><?= htmlspecialchars($texteJoueurs, ENT_QUOTES, 'UTF-8') ?></span>
                            <span class="jeu-bulle"><?= $dureeMinutes ?> min</span>
                            <span class="jeu-bulle"><?= $ageMin ?>+ ans</span>
                        </div>

                        <div class="jeu-carte__actions">
                            <?php if ($inCollection): ?>
                                <span class="jeu-btn jeu-btn--actif">
                                    <img src="assets/icons/check.svg" alt="" class="ui-icon ui-icon--sm">
                                    <span>Dans ma collection</span>
                                </span>
                                
                            <?php elseif ($isLoggedIn): ?>
                                <form method="post" action="index.php?page=collection_add" class="jeu-carte__formulaire">
                                    <input type="hidden" name="jeu_id" value="<?= $jeuId ?>">
                                    <input type="hidden" name="from" value="home">
                                    <button type="submit" class="jeu-btn jeu-btn--collection">
                                        <img src="assets/icons/plus.svg" alt="" class="ui-icon ui-icon--sm">
                                        <span>Ajouter à ma collection</span>
                                    </button>
                                </form>
                            <?php else: ?>
                                <a href="<?= htmlspecialchars($loginUrl, ENT_QUOTES, 'UTF-8') ?>"
                                   class="jeu-btn jeu-btn--collection">
                                    <img src="assets/icons/plus.svg" alt="" class="ui-icon ui-icon--sm">
                                    <span>Ajouter à ma collection</span>
                                </a>
                            <?php endif; ?>

                            <!-- <a href="<?= htmlspecialchars($detailUrl, ENT_QUOTES, 'UTF-8') ?>"
                               class="jeu-btn jeu-btn--detail">
                                Détails
                            </a> -->
                        </div>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</section>