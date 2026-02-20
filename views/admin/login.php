<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title>Admin Login - ChocoDelight</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body style="background: #2d1b19; display: flex; align-items: center; justify-content: center; height: 100vh;">
    <div class="auth-container" style="margin: 0;">
        <h2 style="text-align: center; margin-bottom: 2rem;">Administration</h2>

        <?php if ($error): ?>
            <div
                style="background: #fee2e2; color: #dc2626; padding: 1rem; border-radius: 8px; margin-bottom: 1.5rem; text-align: center;">
                <?php echo $error; ?>
            </div>
        <?php endif; ?>

        <form action="index.php?page=admin&action=login" method="POST">
            <div class="form-group">
                <label for="username">Nom d'utilisateur</label>
                <input type="text" name="username" id="username" required>
            </div>
            <div class="form-group">
                <label for="password">Mot de passe</label>
                <input type="password" name="password" id="password" required>
            </div>
            <button type="submit" class="btn btn-primary" style="width: 100%; padding: 1rem;">Accéder au Back
                Office</button>
        </form>
        <div style="text-align: center; margin-top: 2rem;">
            <a href="index.php" style="font-size: 0.8rem; color: #888;">Retour au site</a>
        </div>
    </div>
</body>

</html>