<?php

declare(strict_types=1);

$memo = $memo ?? [];
$jeu = $jeu ?? [];

$jeuId = (int) ($jeu['id_jeu'] ?? $memo['id_jeu'] ?? 0);
$jeuTitre = (string) ($jeu['titre'] ?? 'Jeu');
$titre = (string) ($memo['titre'] ?? 'Mémo');
$contenu = (string) ($memo['contenu'] ?? '');
$dateModif = (string) ($memo['date_modification'] ?? $memo['date_creation'] ?? '');
$detailJeuUrl = 'index.php?page=jeu_detail&id=' . $jeuId;
?>

<section class="auth-page">
    <div class="auth-topbar">
        <a href="<?= htmlspecialchars($detailJeuUrl, ENT_QUOTES, 'UTF-8') ?>" class="auth-back">
            <img src="assets/icons/arrow-left.svg" alt="" class="ui-icon">
            <span>Retour à <?= htmlspecialchars($jeuTitre, ENT_QUOTES, 'UTF-8') ?></span>
        </a>
    </div>

    <article class="auth-carte">
        <div class="auth-entete">
            <h1 class="auth-titre"><?= htmlspecialchars($titre, ENT_QUOTES, 'UTF-8') ?></h1>
            <?php if ($dateModif !== ''): ?>
                <p class="auth-sous-titre">Mis à jour le <?= htmlspecialchars($dateModif, ENT_QUOTES, 'UTF-8') ?></p>
            <?php endif; ?>
        </div>

        <div class="espace-encadre">
            <p class="espace-encadre__texte" style="overflow-wrap: anywhere;">
                <?= nl2br(htmlspecialchars($contenu, ENT_QUOTES, 'UTF-8')) ?>
            </p>
        </div>
    </article>
</section>