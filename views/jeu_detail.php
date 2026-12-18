<?php

declare(strict_types=1);

use App\controllers\AuthController;

$isLoggedIn = AuthController::isLoggedIn();
$jeu = $jeu ?? [];

$jeuId = (int) ($jeu['id_jeu'] ?? 0);
$titre = (string) ($jeu['titre'] ?? 'Jeu sans titre');
$anneeSortie = $jeu['annee_sortie'] ?? null;
$auteur = trim((string) ($jeu['auteur'] ?? ''));
$editeur = trim((string) ($jeu['editeur'] ?? ''));
$description = trim((string) ($jeu['description'] ?? ''));
$imageUrl = (string) ($jeu['image_url'] ?? '');
$reglesUrl = trim((string) ($jeu['regles_url'] ?? ''));

$joueursMin = (int) ($jeu['joueurs_min'] ?? 1);
$joueursMax = (int) ($jeu['joueurs_max'] ?? $joueursMin);
$dureeMinutes = (int) ($jeu['duree_minutes'] ?? 0);
$ageMin = (int) ($jeu['age_min'] ?? 0);

$texteJoueurs = ($joueursMin === $joueursMax)
    ? $joueursMin . ' joueur' . ($joueursMin > 1 ? 's' : '')
    : $joueursMin . ' - ' . $joueursMax . ' joueurs';

$metaParts = [];
if (!empty($anneeSortie)) {
    $metaParts[] = (string) (int) $anneeSortie;
}
if ($auteur !== '') {
    $metaParts[] = $auteur;
}
if ($editeur !== '') {
    $metaParts[] = $editeur;
}

$inCollection = (bool) ($inCollection ?? false);
$extensions = $extensions ?? [];

$avis = $avis ?? null;
$memos = $memos ?? [];
$parties = $parties ?? [];

$loginUrl = 'index.php?page=login';
$collectionUrl = $isLoggedIn ? 'index.php?page=collection_add&id=' . $jeuId . "&from=detail" : $loginUrl;
$newPartieUrl = $isLoggedIn ? 'index.php?page=partie_create&jeu_id=' . $jeuId : $loginUrl;
$saveAvisUrl = $isLoggedIn ? 'index.php?page=avis_save&jeu_id=' . $jeuId : $loginUrl;
$newMemoUrl = $isLoggedIn ? 'index.php?page=memo_create&jeu_id=' . $jeuId : $loginUrl;
?>

<section class="jeu-detail">
    <div class="jeu-detail__retour">
        <a href="index.php?page=home" class="lien-retour">
            <img src="assets/icons/arrow-left.svg" alt="" class="ui-icon">
            <span>Retour au catalogue</span>
        </a>
    </div>

    <div class="jeu-detail__hero">
        <div class="jeu-detail__visuel">
            <?php if ($imageUrl !== ''): ?>
                <img
                    src="<?= htmlspecialchars($imageUrl, ENT_QUOTES, 'UTF-8') ?>"
                    alt="<?= htmlspecialchars($titre, ENT_QUOTES, 'UTF-8') ?>"
                    class="jeu-detail__image"
                >
            <?php else: ?>
                <span class="jeu-detail__sans-image">Aucune image disponible</span>
            <?php endif; ?>
        </div>

        <div class="jeu-detail__infos">
            <h1 id="titre-jeu-detail" class="jeu-detail__titre">
                <?= htmlspecialchars($titre, ENT_QUOTES, 'UTF-8') ?>
            </h1>

            <?php if (!empty($metaParts)): ?>
                <p class="jeu-detail__meta">
                    <?= htmlspecialchars(implode(' · ', $metaParts), ENT_QUOTES, 'UTF-8') ?>
                </p>
            <?php endif; ?>

            <?php if ($description !== ''): ?>
                <p class="jeu-detail__description">
                    <?= nl2br(htmlspecialchars($description, ENT_QUOTES, 'UTF-8')) ?>
                </p>
            <?php endif; ?>

            <div class="jeu-carte__caracteristiques">
                <span class="jeu-bulle"><?= htmlspecialchars($texteJoueurs, ENT_QUOTES, 'UTF-8') ?></span>
                <span class="jeu-bulle"><?= $dureeMinutes ?> min</span>
                <span class="jeu-bulle"><?= $ageMin ?>+ ans</span>
            </div>

            <div class="jeu-detail__actions">
                <?php if ($reglesUrl !== ''): ?>
                    <a
                        href="<?= htmlspecialchars($reglesUrl, ENT_QUOTES, 'UTF-8') ?>"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="detail-btn detail-btn--secondaire">
                        <img src="assets/icons/file-text.svg" alt="" class="ui-icon">
                        <span>Voir les règles (PDF)</span>
                    </a>
                <?php endif; ?>

                <?php if ($isLoggedIn && $inCollection): ?>
                    <form
                        method="post"
                        action="index.php?page=collection_remove"
                        class="jeu-carte__formulaire"
                        onsubmit="return confirm('Retirer ce jeu de ta collection ?');">
                        <input type="hidden" name="jeu_id" value="<?= $jeuId ?>">
                        <input type="hidden" name="from" value="detail">
                        <button type="submit" class="detail-btn detail-btn--actif">
                            <img src="assets/icons/check.svg" alt="" class="ui-icon">
                            <span>Dans ma collection</span>
                        </button>
                    </form>
                <?php elseif ($isLoggedIn): ?>
                    <form method="post" action="index.php?page=collection_add" class="jeu-carte__formulaire">
                        <input type="hidden" name="jeu_id" value="<?= $jeuId ?>">
                        <input type="hidden" name="from" value="detail">
                        <button type="submit" class="detail-btn detail-btn--primaire">
                            <img src="assets/icons/plus.svg" alt="" class="ui-icon">
                            <span>Ajouter à ma collection</span>
                        </button>
                    </form>
                <?php else: ?>
                    <a
                        href="<?= htmlspecialchars($loginUrl, ENT_QUOTES, 'UTF-8') ?>"
                        class="detail-btn detail-btn--primaire">
                        <img src="assets/icons/plus.svg" alt="" class="ui-icon">
                        <span>Ajouter à ma collection</span>
                    </a>
                <?php endif; ?>

                <a
                    href="<?= htmlspecialchars($newPartieUrl, ENT_QUOTES, 'UTF-8') ?>"
                    class="detail-btn detail-btn--doux">
                    <img src="assets/icons/play.svg" alt="" class="ui-icon">
                    <span>Lancer une partie</span>
                </a>
            </div>
            <?php if (AuthController::isAdmin()): ?>
                <div class="jeu-admin-actions">
                    <a href="index.php?page=jeu_edit&id=<?= $jeuId ?>" class="detail-btn detail-btn--secondaire">
                        <span>Modifier le jeu</span>
                    </a>
                    <form
                        method="post"
                        action="index.php?page=jeu_delete"
                        class="jeu-carte__formulaire"
                        onsubmit="return confirm('Supprimer ce jeu et toutes ses données associées ?');"
                    >
                        <input type="hidden" name="id_jeu" value="<?= $jeuId ?>">
                        <button type="submit" class="detail-btn jeu-btn--danger">
                            <span>Supprimer</span>
                        </button>
                    </form>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <?php if (!empty($extensions)): ?>
        <section class="jeu-extensions">
            <h2 id="titre-extensions" class="jeu-section-titre">Extensions du jeu</h2>

            <div class="jeu-extensions__grille">
                <?php foreach ($extensions as $ext): ?>
                    <?php
                    $extId = (int) ($ext['id_extension'] ?? $ext['id_jeu'] ?? 0);
                    $extTitre = (string) ($ext['titre'] ?? 'Extension');
                    $extAnnee = $ext['annee_sortie'] ?? null;
                    $extDesc = trim((string) ($ext['description'] ?? ''));
                    $extImg = (string) ($ext['image_url'] ?? '');
                    $extAddUrl = $isLoggedIn
                        ? 'index.php?page=extension_add&id=' . $extId . '&jeu_id=' . $jeuId
                        : $loginUrl;
                    ?>
                    <article class="extension-carte">
                        <div class="extension-carte__visuel">
                            <?php if ($extImg !== ''): ?>
                                <img
                                    src="<?= htmlspecialchars($extImg, ENT_QUOTES, 'UTF-8') ?>"
                                    alt="<?= htmlspecialchars($extTitre, ENT_QUOTES, 'UTF-8') ?>"
                                    class="extension-carte__image"
                                    loading="lazy"
                                >
                            <?php endif; ?>
                        </div>

                        <div class="extension-carte__contenu">
                            <?php if (!empty($extAnnee)): ?>
                                <span class="extension-carte__annee"><?= (int) $extAnnee ?></span>
                            <?php endif; ?>
                            <h3 class="extension-carte__titre">
                                <?= htmlspecialchars($extTitre, ENT_QUOTES, 'UTF-8') ?>
                            </h3>
                            <?php if ($extDesc !== ''): ?>
                                <p class="extension-carte__desc">
                                    <?= htmlspecialchars($extDesc, ENT_QUOTES, 'UTF-8') ?>
                                </p>
                            <?php endif; ?>
                            <a
                                href="<?= htmlspecialchars($extAddUrl, ENT_QUOTES, 'UTF-8') ?>"
                                class="extension-carte__btn"
                            >
                                <img src="assets/icons/plus.svg" alt="" class="ui-icon">
                                <span>Ajouter l'extension</span>
                            </a>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        </section>
    <?php endif; ?>

    <section class="jeu-espace">
        <h2 id="titre-espace-jeu" class="jeu-section-titre">
            Mon espace <?= htmlspecialchars($titre, ENT_QUOTES, 'UTF-8') ?>
        </h2>
        <br>

        <div class="jeu-espace__grille">
            <article class="espace-carte">
                <h3 class="espace-carte__titre">
                    <img src="assets/icons/star.svg" alt="" class="ui-icon">
                    <span>Mon avis</span>
                </h3>

                <div class="espace-carte__corps">
                    <?php if ($isLoggedIn && !empty($avis)): ?>
                        <?php $note = max(0, min(5, (int) ($avis['note'] ?? 0))); ?>
                        <div class="avis-note">
                            <span class="avis-etoiles">
                                <?php for ($s = 1; $s <= 5; $s++): ?>
                                    <img src="assets/icons/<?= $s <= $note ? 'star.svg' : 'empty-star.svg' ?>"
                                     alt=""
                                     class="ui-icon ui-icon--sm">
                                <?php endfor; ?>
                            </span>
                            <span class="avis-valeur"><?= $note ?> / 5</span>
                        </div>

                        <?php if (!empty($avis['commentaire'])): ?>
                            <div class="espace-encadre">
                                <p class="espace-encadre__label">Mon commentaire</p>
                                <p class="espace-encadre__texte">
                                    <?= nl2br(htmlspecialchars((string) $avis['commentaire'], ENT_QUOTES, 'UTF-8')) ?>
                                </p>
                            </div>
                        <?php endif; ?>
                    <?php else: ?>
                        <p class="espace-vide">
                            <?= $isLoggedIn
                                ? "Tu n'as pas encore laissé d'avis sur ce jeu."
                                : 'Connecte-toi pour enregistrer ta note et ton commentaire.' ?>
                        </p>
                    <?php endif; ?>
                </div>

                <a href="<?= htmlspecialchars($saveAvisUrl, ENT_QUOTES, 'UTF-8') ?>" class="espace-btn espace-btn--secondaire">
                    Enregistrer mon avis
                </a>
            </article>

            <article class="espace-carte">
                <h3 class="espace-carte__titre">
                    <img src="assets/icons/note.svg" alt="" class="ui-icon">
                    <span>Mes mémos de règles</span>
                </h3>

                <div class="espace-carte__corps">
                    <?php if ($isLoggedIn && !empty($memos)): ?>
                        <div class="espace-liste">
                            <?php foreach ($memos as $memo): ?>
                                <a href="index.php?page=memo_detail&id=<?= (int) ($memo['id_memo'] ?? 0) ?>" class="espace-encadre">
                                        <p class="espace-encadre__label">
                                        <?= htmlspecialchars((string) ($memo['titre'] ?? 'Mémo'), ENT_QUOTES, 'UTF-8') ?>
                                    </p>
                                    <p class="espace-encadre__texte memo-apercu">
                                        <?= nl2br(htmlspecialchars((string) ($memo['contenu'] ?? ''), ENT_QUOTES, 'UTF-8')) ?>
                                    </p>
                                </a>     
                            <?php endforeach; ?>
                        </div>
                    <?php else: ?>
                        <p class="espace-vide">
                            <?= $isLoggedIn
                                ? 'Aucun mémo de règles enregistré pour ce jeu pour le moment.'
                                : 'Connecte-toi pour créer des mémos rapides pour tes parties.' ?>
                        </p>
                    <?php endif; ?>
                </div>
                
                
                <a href="<?= htmlspecialchars($newMemoUrl, ENT_QUOTES, 'UTF-8') ?>" class="espace-btn espace-btn--secondaire">
                    <img src="assets/icons/plus.svg" alt="" class="ui-icon">
                    <span>Nouveau mémo</span>
                </a>
            </article>

            <article class="espace-carte">
                <h3 class="espace-carte__titre">
                    <img src="assets/icons/trophy.svg" alt="" class="ui-icon">
                    <span>Mes parties jouées</span>
                </h3>

                <div class="espace-carte__corps">
                    <?php if ($isLoggedIn && !empty($parties)): ?>
                        <div class="espace-liste">
                            <?php foreach ($parties as $partie): ?>
                                <div class="espace-encadre partie-item">
                                    <div class="partie-item__haut">
                                        <span class="partie-item__date">
                                            <?= htmlspecialchars((string) ($partie['date_partie'] ?? ''), ENT_QUOTES, 'UTF-8') ?>
                                        </span>
                                        <span class="partie-item__statut">
                                            <?= htmlspecialchars((string) ($partie['statut'] ?? 'Terminée'), ENT_QUOTES, 'UTF-8') ?>
                                        </span>
                                    </div>
                                    <div class="partie-item__bas">
                                        <span class="partie-item__resultat">
                                            <?= htmlspecialchars((string) ($partie['resultat'] ?? ''), ENT_QUOTES, 'UTF-8') ?>
                                        </span>
                                        <?php if (isset($partie['score']) && $partie['score'] !== ''): ?>
                                            <span class="partie-item__score">
                                                <?= htmlspecialchars((string) $partie['score'], ENT_QUOTES, 'UTF-8') ?> pts
                                            </span>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php else: ?>
                        <p class="espace-vide">
                            <?= $isLoggedIn
                                ? "Aucune partie enregistrée sur ce jeu pour le moment."
                                : "Connecte-toi pour suivre l'historique de tes parties." ?>
                        </p>
                    <?php endif; ?>
                </div>

                <a href="<?= htmlspecialchars($newPartieUrl, ENT_QUOTES, 'UTF-8') ?>" class="espace-btn espace-btn--primaire">
                    <img src="assets/icons/plus.svg" alt="" class="ui-icon">
                    <span>Enregistrer une partie</span>
                </a>
            </article>
        </div>
    </section>
</section>