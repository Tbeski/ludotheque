<?php

declare(strict_types=1);

$jeu = $jeu ?? [];
$titre = (string) ($titre ?? '');
$contenu = (string) ($contenu ?? '');
$error = $error ?? null;

$jeuId = (int) ($jeu['id_jeu'] ?? 0);
$jeuTitre = (string) ($jeu['titre'] ?? 'Jeu');
$detailUrl = 'index.php?page=jeu_detail&id=' . $jeuId;
?>

<section class="auth-page">
    <div class="auth-topbar">
        <a href="<?= htmlspecialchars($detailUrl, ENT_QUOTES, 'UTF-8') ?>" class="auth-back">
            <img src="assets/icons/arrow-left.svg" alt="" class="ui-icon">
            <span>Retour à la fiche du jeu</span>
        </a>
    </div>

    <div class="auth-carte">
        <div class="auth-entete">
            <h1 class="auth-titre">Nouveau mémo — <?= htmlspecialchars($jeuTitre, ENT_QUOTES, 'UTF-8') ?></h1>
            <p class="auth-sous-titre">Note un point de règle, une mise en place ou une astuce pour tes prochaines parties.</p>
        </div>

        <?php if (!empty($error)): ?>
            <p class="auth-erreur"><?= htmlspecialchars((string) $error, ENT_QUOTES, 'UTF-8') ?></p>
        <?php endif; ?>

        <form method="post" action="index.php?page=memo_create" class="auth-formulaire">
            <input type="hidden" name="jeu_id" value="<?= $jeuId ?>">

            <div class="auth-champ">
                <label for="titre" class="auth-label">Titre du mémo</label>
                <input
                    type="text"
                    id="titre"
                    name="titre"
                    maxlength="150"
                    class="auth-input"
                    value="<?= htmlspecialchars($titre, ENT_QUOTES, 'UTF-8') ?>"
                    placeholder="Ex. : Décompte des points en fin de manche"
                    required
                >
            </div>

            <div class="auth-champ">
                <label for="contenu" class="auth-label">Contenu</label>
                <textarea
                    id="contenu"
                    name="contenu"
                    rows="5"
                    class="auth-input"
                    placeholder="Détaille la règle ou le rappel important..."
                    required
                ><?= htmlspecialchars($contenu, ENT_QUOTES, 'UTF-8') ?></textarea>
            </div>

            <button type="submit" class="auth-submit">
                <img src="assets/icons/check.svg" alt="" class="ui-icon">
                <span>Enregistrer le mémo</span>
            </button>
        </form>
    </div>
</section>