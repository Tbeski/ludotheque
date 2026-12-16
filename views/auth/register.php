<?php

declare(strict_types=1);

$error = $error ?? '';
$oldPseudo = htmlspecialchars((string) ($_POST['pseudo'] ?? ''), ENT_QUOTES, 'UTF-8');
$oldEmail = htmlspecialchars((string) ($_POST['email'] ?? ''), ENT_QUOTES, 'UTF-8');
?>

<section class="auth-page" aria-labelledby="auth-register-title">
    <div class="auth-topbar">
        <a href="index.php?page=home" class="auth-back">
            <span aria-hidden="true">←</span>
            <span>Retour au catalogue</span>
        </a>
    </div>

    <div class="auth-layout">
        <aside class="auth-visuel" aria-label="Présentation de la ludothèque">
            <div class="auth-visuel__media">
                <img
                    src="assets/images/bibliotheque.jpg"
                    alt="Étagères et jeux de société prêts pour une partie"
                    class="auth-visuel__image"
                >
            </div>
            <div class="auth-visuel__caption">
                <h2 class="auth-visuel__titre">Une place pour tous tes jeux.</h2>
                <p class="auth-visuel__texte">
                    Rassemble ta collection, tes notes et tes meilleurs souvenirs autour d'une même table.
                </p>
            </div>
        </aside>

        <div class="auth-carte">
            <div class="auth-onglets" role="tablist" aria-label="Authentification">
                <a href="index.php?page=login"
                   class="auth-onglet"
                   role="tab"
                   aria-selected="false">
                    Connexion
                </a>
                <a href="index.php?page=register"
                   class="auth-onglet is-active"
                   role="tab"
                   aria-selected="true">
                    Inscription
                </a>
            </div>

            <div class="auth-entete auth-entete--icone">
                <span class="auth-icone-badge" aria-hidden="true">
                    <img src="assets/icons/user-plus.svg" alt="" width="20" height="20">
                </span>
                <div>
                    <h1 id="auth-register-title" class="auth-titre">Créer un compte</h1>
                    <p class="auth-sous-titre">Retrouve tes jeux et tes parties au même endroit.</p>
                </div>
            </div>

            <?php if (!empty($error)): ?>
                <p class="auth-erreur" role="alert">
                    <?= htmlspecialchars((string) $error, ENT_QUOTES, 'UTF-8') ?>
                </p>
            <?php endif; ?>

            <form method="post" action="index.php?page=register" class="auth-formulaire">
                <div class="auth-champ">
                    <label for="pseudo" class="auth-label">Pseudo</label>
                    <input
                        type="text"
                        id="pseudo"
                        name="pseudo"
                        class="auth-input"
                        value="<?= $oldPseudo ?>"
                        maxlength="50"
                        placeholder="Ex. CamilleMeeple"
                        autocomplete="username"
                        required
                    >
                </div>

                <div class="auth-champ">
                    <label for="email" class="auth-label">Email</label>
                    <input
                        type="email"
                        id="email"
                        name="email"
                        class="auth-input"
                        value="<?= $oldEmail ?>"
                        placeholder="Ex. camille@exemple.fr"
                        autocomplete="email"
                        required
                    >
                </div>

                <div class="auth-champ">
                    <label for="password" class="auth-label">Mot de passe</label>
                    <div class="auth-mot-de-passe">
                        <input
                            type="password"
                            id="password"
                            name="password"
                            class="auth-input auth-input--password"
                            minlength="6"
                            placeholder="Saisir un mot de passe"
                            autocomplete="new-password"
                            required
                        >
                        <button
                            type="button"
                            class="auth-toggle-mdp"
                            data-toggle-password="password"
                            aria-label="Afficher ou masquer le mot de passe"
                        >
                            <span aria-hidden="true">👁</span>
                        </button>
                    </div>
                </div>

                <div class="auth-champ">
                    <label for="password_confirm" class="auth-label">Confirmation</label>
                    <div class="auth-mot-de-passe">
                        <input
                            type="password"
                            id="password_confirm"
                            name="password_confirm"
                            class="auth-input auth-input--password"
                            minlength="6"
                            placeholder="Répéter le mot de passe"
                            autocomplete="new-password"
                            required
                        >
                        <button
                            type="button"
                            class="auth-toggle-mdp"
                            data-toggle-password="password_confirm"
                            aria-label="Afficher ou masquer la confirmation du mot de passe"
                        >
                            <span aria-hidden="true">👁</span>
                        </button>
                    </div>
                </div>

                <button type="submit" class="auth-submit">
                    <span>Créer mon compte</span>
                    <span aria-hidden="true">→</span>
                </button>
            </form>

            <p class="auth-pied">
                Déjà un compte ?
                <a href="index.php?page=login" class="auth-lien-action">Se connecter</a>
            </p>
        </div>
    </div>
</section>

<script>
document.querySelectorAll('[data-toggle-password]').forEach((btn) => {
    btn.addEventListener('click', () => {
        const input = document.getElementById(btn.dataset.togglePassword);
        if (!input) return;
        input.type = input.type === 'password' ? 'text' : 'password';
    });
});
</script>