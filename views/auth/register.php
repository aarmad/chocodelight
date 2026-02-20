<?php require_once 'views/layout/header.php'; ?>

<section style="padding: 5rem 5%;">
    <div class="auth-container">
        <h2 style="text-align: center; margin-bottom: 2rem;">Créer un compte</h2>

        <?php if ($error): ?>
            <div
                style="background: #fee2e2; color: #dc2626; padding: 1rem; border-radius: 8px; margin-bottom: 1.5rem; text-align: center;">
                <?php echo $error; ?>
            </div>
        <?php endif; ?>

        <form action="index.php?page=auth&action=register" method="POST">
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                <div class="form-group">
                    <label for="first_name">Prénom</label>
                    <input type="text" name="first_name" id="first_name" required>
                </div>
                <div class="form-group">
                    <label for="last_name">Nom</label>
                    <input type="text" name="last_name" id="last_name" required>
                </div>
            </div>
            <div class="form-group">
                <label for="email">Adresse Email</label>
                <input type="email" name="email" id="email" required>
            </div>
            <div class="form-group">
                <label for="password">Mot de passe</label>
                <input type="password" name="password" id="password" required>
            </div>
            <button type="submit" class="btn btn-primary" style="width: 100%; margin-top: 1rem;">S'inscrire</button>
        </form>

        <p style="text-align: center; margin-top: 2rem; font-size: 0.9rem; color: var(--text-light);">
            Déjà client ? <a href="index.php?page=auth&action=login"
                style="color: var(--primary-color); font-weight: 700;">Connectez-vous</a>
        </p>
    </div>
</section>

<?php require_once 'views/layout/footer.php'; ?>