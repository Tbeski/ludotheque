<h1>Ludothèque</h1>

<?php if (isset($_SESSION['user'])): ?>
    <p>
        Connecté en tant que <strong><?= htmlspecialchars((string) $_SESSION['user']['pseudo'], ENT_QUOTES, 'UTF-8') ?></strong>
        (rôle : <?= htmlspecialchars((string) $_SESSION['user']['role'], ENT_QUOTES, 'UTF-8') ?>)
    </p>
    <ul>
        <li><a href="index.php?page=profile">Mon profil</a></li>
        <?php if (($_SESSION['user']['role'] ?? '') === 'admin'): ?>
            <li><a href="index.php?page=jeu_create">Ajouter un jeu (Admin)</a></li>
        <?php endif; ?>
        <li><a href="index.php?page=logout">Se déconnecter</a></li>
    </ul>
<?php else: ?>
    <p>Bienvenue ! Connecte-toi ou crée un compte pour gérer ta collection de jeux.</p>
    <ul>
        <li><a href="index.php?page=login">Se connecter</a></li>
        <li><a href="index.php?page=register">S'inscrire</a></li>
    </ul>
<?php endif; ?>