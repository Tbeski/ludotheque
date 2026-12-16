<?php

declare(strict_types=1);

$pseudo = (string) ($pseudo ?? 'Joueur');
$jeux = $jeux ?? [];
$nbJeux = (int) ($nbJeux ?? count($jeux));
$nbExtensions = (int) ($nbExtensions ?? 0);
$nbParties = (int) ($nbParties ?? 0);
?>

<section class="profil-collection" aria-labelledby="titre-profil-collection">
    <div class="profil-collection__en-tete">
        <h1 id="titre-profil-collection" class="profil-collection__titre">
            Profil &amp; ma collection
        </h1>
    </div>

    <div class="profil-banniere">
        <div class="profil-identite">
            <div class="profil-avatar" aria-hidden="true">
                <?= htmlspecialchars(mb_strtoupper(mb_substr($pseudo, 0, 1)), ENT_QUOTES, 'UTF-8') ?>
            </div>
            <p class="profil-pseudo">
                <?= htmlspecialchars($pseudo, ENT_QUOTES, 'UTF-8') ?>
            </p>
        </div>

        <div class="profil-stats" aria-label="Statistiques du joueur">
            <div class="stat-bulle stat-bulle--jeux">
                <span class="stat-bulle__valeur"><?= $nbJeux ?></span>
                <span class="stat-bulle__label">Jeux possédés</span>
            </div>

            <div class="stat-bulle stat-bulle--extensions">
                <span class="stat-bulle__valeur"><?= $nbExtensions ?></span>
                <span class="stat-bulle__label">Extensions</span>
            </div>

            <div class="stat-bulle stat-bulle--parties">
                <span class="stat-bulle__valeur"><?= $nbParties ?></span>
                <span class="stat-bulle__label">Parties jouées</span>
            </div>
        </div>
    </div>
</section>

<section class="ma-collection" aria-labelledby="titre-ma-collection">
    <div class="ma-collection__en-tete">
        <h2 id="titre-ma-collection" class="ma-collection__titre">Ma collection</h2>

        <div class="collection-resume-bulles" aria-label="Résumé des contenus">
            <span class="collection-bulle collection-bulle--actif">
                Tous les jeux · <?= $nbJeux ?>
            </span>
            <span class="collection-bulle">
                Extensions · <?= $nbExtensions ?>
            </span>
        </div>
    </div>

    <?php if (empty($jeux)): ?>
        <div class="collection-vide">
            <p>Tu n’as pas encore ajouté de jeu à ta collection.</p>
            <a href="index.php?page=home" class="jeu-btn jeu-btn--collection">
                Explorer le catalogue
            </a>
        </div>
    <?php else: ?>
        <div class="catalogue-grille">
            <?php foreach ($jeux as $jeu): ?>
                <?php
                $jeuId = (int) ($jeu['id_jeu'] ?? 0);
                $titre = (string) ($jeu['titre'] ?? 'Jeu sans titre');
                $imageUrl = (string) ($jeu['image_url'] ?? '');
                $note = isset($jeu['note']) && $jeu['note'] !== null ? (int) $jeu['note'] : null;
                $nbMemos = (int) ($jeu['nb_memos'] ?? 0);

                $detailUrl = 'index.php?page=jeu_detail&id=' . $jeuId;
                $partieUrl = 'index.php?page=partie_create&jeu_id=' . $jeuId;
                ?>
                <article class="jeu-carte">
                    <a href="<?= htmlspecialchars($detailUrl, ENT_QUOTES, 'UTF-8') ?>"
                       class="jeu-carte__visuel"
                       aria-label="Voir la fiche détail de <?= htmlspecialchars($titre, ENT_QUOTES, 'UTF-8') ?>">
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
                            <a href="<?= htmlspecialchars($detailUrl, ENT_QUOTES, 'UTF-8') ?>">
                                <?= htmlspecialchars($titre, ENT_QUOTES, 'UTF-8') ?>
                            </a>
                        </h3>

                        <div class="jeu-carte__meta-perso">
                            <?php if ($note !== null): ?>
                                <span class="meta-badge meta-badge--note">★ <?= $note ?> / 5</span>
                            <?php else: ?>
                                <span class="meta-badge meta-badge--neutre">Non noté</span>
                            <?php endif; ?>

                            <span class="meta-badge meta-badge--neutre">
                                <?= $nbMemos ?> mémo<?= $nbMemos > 1 ? 's' : '' ?>
                            </span>
                        </div>

                        <div class="jeu-carte__actions">
                            <a href="<?= htmlspecialchars($partieUrl, ENT_QUOTES, 'UTF-8') ?>"
                               class="jeu-btn jeu-btn--collection">
                                ▸ Lancer une partie
                            </a>
                        </div>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</section>