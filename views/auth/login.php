<?php

declare(strict_types=1);

$error = $error ?? '';
$oldEmail = htmlspecialchars((string) ($_POST['email'] ?? ''), ENT_QUOTES, 'UTF-8');
?>

<section class="auth-page" aria-labelledby="auth-login-title">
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
                <h2 class="auth-visuel__titre">Prêt pour une nouvelle partie ?</h2>
                <p class="auth-visuel__texte">
                    Retrouve les jeux que tu aimes, tes mémos de règles et le fil de tes parties.
                </p>
            </div>
        </aside>

        <div class="auth-carte">
            <div class="auth-onglets" role="tablist" aria-label="Authentification">
                <a href="index.php?page=login"
                   class="auth-onglet is-active"
                   role="tab"
                   aria-selected="true">
                    Connexion
                </a>
                <a href="index.php?page=register"
                   class="auth-onglet"
                   role="tab"
                   aria-selected="false">
                    Inscription
                </a>
            </div>

            <div class="auth-entete">
                <h1 id="auth-login-title" class="auth-titre">Heureux de te revoir !</h1>
                <p class="auth-sous-titre">Connecte-toi pour retrouver ta ludothèque.</p>
            </div>

            <?php if (!empty($error)): ?>
                <p class="auth-erreur" role="alert">
                    <?= htmlspecialchars((string) $error, ENT_QUOTES, 'UTF-8') ?>
                </p>
            <?php endif; ?>

            <form method="post" action="index.php?page=login" class="auth-formulaire">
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
                            placeholder="Saisir ton mot de passe"
                            autocomplete="current-password"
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

                <button type="submit" class="auth-submit">
                    <span>Se connecter</span>
                    <span aria-hidden="true">→</span>
                </button>
            </form>

            <p class="auth-pied">
                Pas encore de compte ?
                <a href="index.php?page=register" class="auth-lien-action">Créer un compte</a>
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