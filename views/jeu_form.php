<?php

declare(strict_types=1);

$mode = ($mode ?? 'create') === 'edit' ? 'edit' : 'create';
$jeu = $jeu ?? [];
$error = $error ?? null;

$isEdit = $mode === 'edit';
$jeuId = (int) ($jeu['id_jeu'] ?? 0);
$actionUrl = $isEdit ? 'index.php?page=jeu_edit' : 'index.php?page=jeu_create';
$cancelUrl = $isEdit && $jeuId > 0 ? 'index.php?page=jeu_detail&id=' . $jeuId : 'index.php?page=home';
$val = static fn(string $key): string => htmlspecialchars((string) ($jeu[$key] ?? ''), ENT_QUOTES, 'UTF-8');
?>

<section class="jeu-form-page">
    <div class="jeu-form-carte">
        <div class="jeu-form-entete">
            <span class="jeu-form-badge" aria-hidden="true">
                <img src="assets/icons/box.svg" alt="" class="ui-icon">
            </span>
            <div>
                <h1 class="jeu-form-titre"><?= $isEdit ? 'Modifier le jeu' : 'Ajouter un jeu' ?></h1>
                <p class="jeu-form-sous-titre">
                    <?= $isEdit ? 'Mets à jour les informations de cette fiche catalogue.' : 'Crée une nouvelle fiche dans le catalogue.' ?>
                </p>
            </div>
        </div>

        <?php if (!empty($error)): ?>
            <p class="auth-erreur"><?= htmlspecialchars((string) $error, ENT_QUOTES, 'UTF-8') ?></p>
        <?php endif; ?>

        <form method="post" action="<?= $actionUrl ?>" class="jeu-form">
            <?php if ($isEdit): ?>
                <input type="hidden" name="id_jeu" value="<?= $jeuId ?>">
            <?php endif; ?>

            <h2 class="jeu-form-section">Informations générales</h2>
            <div class="jeu-form-grille">
                <div class="auth-champ">
                    <label for="titre" class="auth-label">Titre</label>
                    <input type="text" id="titre" name="titre" class="auth-input" maxlength="150" placeholder="Ex. Sky Team" value="<?= $val('titre') ?>" required>
                </div>

                <div class="auth-champ">
                    <label for="annee_sortie" class="auth-label">Année de sortie</label>
                    <input type="number" id="annee_sortie" name="annee_sortie" class="auth-input" min="1900" max="2100" placeholder="Ex. 2023" value="<?= $val('annee_sortie') ?>">
                </div>

                <div class="auth-champ">
                    <label for="duree_minutes" class="auth-label">Durée en minutes</label>
                    <input type="number" id="duree_minutes" name="duree_minutes" class="auth-input" min="1" placeholder="Ex. 20" value="<?= $val('duree_minutes') ?>">
                </div>

                <div class="auth-champ">
                    <label for="age_min" class="auth-label">Âge minimum</label>
                    <input type="number" id="age_min" name="age_min" class="auth-input" min="1" placeholder="Ex. 12" value="<?= $val('age_min') ?>">
                </div>

                <div class="auth-champ">
                    <label for="joueurs_min" class="auth-label">Joueurs min</label>
                    <input type="number" id="joueurs_min" name="joueurs_min" class="auth-input" min="1" placeholder="Ex. 2" value="<?= $val('joueurs_min') !== '' ? $val('joueurs_min') : '1' ?>" required>
                </div>

                <div class="auth-champ">
                    <label for="joueurs_max" class="auth-label">Joueurs max</label>
                    <input type="number" id="joueurs_max" name="joueurs_max" class="auth-input" min="1" placeholder="Ex. 2" value="<?= $val('joueurs_max') ?>" required>
                </div>
            </div>

            <h2 class="jeu-form-section">Visuel et règles</h2>
            <div class="jeu-form-grille">
                <div class="auth-champ">
                    <label for="image_url" class="auth-label">URL image</label>
                    <input type="url" id="image_url" name="image_url" class="auth-input" maxlength="255" placeholder="https://..." value="<?= $val('image_url') ?>">
                </div>

                <div class="auth-champ">
                    <label for="regles_url" class="auth-label">URL règles PDF</label>
                    <input type="url" id="regles_url" name="regles_url" class="auth-input" maxlength="255" placeholder="https://..." value="<?= $val('regles_url') ?>">
                </div>
            </div>

            <div class="auth-champ">
                <label for="description" class="auth-label">Description</label>
                <textarea id="description" name="description" rows="4" class="auth-input" placeholder="Décris le thème, le déroulement et le but du jeu..."><?= $val('description') ?></textarea>
            </div>

            <div class="jeu-form-footer">
                <span class="jeu-form-aide">Vérifie les informations avant la publication.</span>
                <div class="jeu-form-actions">
                    <a href="<?= htmlspecialchars($cancelUrl, ENT_QUOTES, 'UTF-8') ?>" class="jeu-btn">Annuler</a>
                    <button type="submit" class="jeu-btn jeu-btn--primary">
                        <span>Enregistrer le jeu</span>
                        <img src="assets/icons/check.svg" alt="" class="ui-icon ui-icon--sm">
                    </button>
                </div>
            </div>
        </form>
    </div>
</section>