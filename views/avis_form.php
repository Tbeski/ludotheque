<?php

declare(strict_types=1);

$jeu = $jeu ?? [];
$avis = $avis ?? null;
$error = $error ?? null;

$jeuId = (int) ($jeu['id_jeu'] ?? 0);
$titre = (string) ($jeu['titre'] ?? 'Jeu');
$noteActuelle = isset($avis['note']) && $avis['note'] !== null ? (int) $avis['note'] : 0;
$commentaireActuel = (string) ($avis['commentaire'] ?? '');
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
            <h1 class="auth-titre">Mon avis sur <?= htmlspecialchars($titre, ENT_QUOTES, 'UTF-8') ?></h1>
            <p class="auth-sous-titre">Enregistre ta note (de 1 à 5) et ton commentaire personnel.</p>
        </div>

        <?php if (!empty($error)): ?>
            <p class="auth-erreur"><?= htmlspecialchars((string) $error, ENT_QUOTES, 'UTF-8') ?></p>
        <?php endif; ?>

        <form method="post" action="index.php?page=avis_save" class="auth-formulaire">
            <input type="hidden" name="jeu_id" value="<?= $jeuId ?>">

            <div class="auth-champ">
                <label for="note" class="auth-label">Note (sur 5)</label>
                <select id="note" name="note" class="auth-input" required>
                    <option value="">-- Choisir une note --</option>
                    <?php for ($i = 1; $i <= 5; $i++): ?>
                        <option value="<?= $i ?>" <?= $noteActuelle === $i ? 'selected' : '' ?>>
                            <?= $i ?> / 5
                        </option>
                    <?php endfor; ?>
                </select>
            </div>

            <div class="auth-champ">
                <label for="commentaire" class="auth-label">Commentaire (optionnel)</label>
                <textarea
                    id="commentaire"
                    name="commentaire"
                    rows="5"
                    class="auth-input"
                    placeholder="Ce que tu as aimé, la rejouabilité, le rythme..."
                ><?= htmlspecialchars($commentaireActuel, ENT_QUOTES, 'UTF-8') ?></textarea>
            </div>

            <button type="submit" class="auth-submit">
                <img src="assets/icons/check.svg" alt="" class="ui-icon">
                <span>Enregistrer mon avis</span>
            </button>
        </form>
    </div>
</section>