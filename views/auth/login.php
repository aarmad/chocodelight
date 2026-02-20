<?php require_once 'views/layout/header.php'; ?>

<section style="padding: 5rem 5%;">
    <div class="auth-container">
        <h2 style="text-align: center; margin-bottom: 2rem;">Connexion</h2>

        <?php if ($error): ?>
            <div
                style="background: #fee2e2; color: #dc2626; padding: 1rem; border-radius: 8px; margin-bottom: 1.5rem; text-align: center;">
                <?php echo $error; ?>
            </div>
        <?php endif; ?>

        <form action="index.php?page=auth&action=login" method="POST">
            <div class="form-group">
                <label for="email">Adresse Email</label>
                <input type="email" name="email" id="email" required placeholder="votre@email.com">
            </div>
            <div class="form-group">
                <label for="password">Mot de passe</label>
                <input type="password" name="password" id="password" required placeholder="••••••••">
            </div>
            <button type="submit" class="btn btn-primary" style="width: 100%; margin-top: 1rem;">Se connecter</button>
        </form>

        <p style="text-align: center; margin-top: 2rem; font-size: 0.9rem; color: var(--text-light);">
            Pas encore de compte ? <a href="index.php?page=auth&action=register"
                style="color: var(--primary-color); font-weight: 700;">Inscrivez-vous ici</a>
        </p>
    </div>
</section>

<?php require_once 'views/layout/footer.php'; ?>