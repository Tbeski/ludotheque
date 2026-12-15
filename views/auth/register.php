<h1>Inscription</h1>

<?php if (!empty($error)): ?>
    <p class="error"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></p>
<?php endif; ?>

<form method="post" action="index.php?page=register">
    <div>
        <label for="pseudo">Pseudo</label><br>
        <input type="text" id="pseudo" name="pseudo" maxlength="50" required>
    </div>
    <div>
        <label for="email">Email</label><br>
        <input type="email" id="email" name="email" required>
    </div>
    <div>
        <label for="password">Mot de passe</label><br>
        <input type="password" id="password" name="password" minlength="6" required>
    </div>
    <div>
        <label for="password_confirm">Confirmer le mot de passe</label><br>
        <input type="password" id="password_confirm" name="password_confirm" minlength="6" required>
    </div>
    <button type="submit">S'inscrire</button>
</form>

<p><a href="index.php?page=login">Déjà un compte ? Se connecter</a></p>