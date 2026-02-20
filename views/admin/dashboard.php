<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title>Dashboard Admin - ChocoDelight</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>

<body class="admin-layout">
    <aside class="admin-sidebar" style="position: sticky; top: 0; height: 100vh;">
        <h2
            style="color: white; margin-bottom: 3rem; font-family: 'Playfair Display'; border-bottom: 1px solid rgba(255,255,255,0.1); padding-bottom: 1rem;">
            ChocoAdmin</h2>
        <nav>
            <ul style="display: flex; flex-direction: column; gap: 1rem;">
                <li><a href="index.php?page=admin&action=dashboard"
                        style="<?php echo ($action === 'dashboard') ? 'color: var(--secondary-color); font-weight: 700;' : 'color: #ccc;'; ?>"><i
                            class="fa-solid fa-gauge" style="width: 25px;"></i> Tableau de bord</a></li>
                <li><a href="index.php?page=admin&action=products"
                        style="<?php echo ($action === 'products' || strpos($action, 'product_') === 0) ? 'color: var(--secondary-color); font-weight: 700;' : 'color: #ccc;'; ?>"><i
                            class="fa-solid fa-box" style="width: 25px;"></i> Produits</a></li>
                <li><a href="index.php?page=admin&action=orders"
                        style="<?php echo ($action === 'orders') ? 'color: var(--secondary-color); font-weight: 700;' : 'color: #ccc;'; ?>"><i
                            class="fa-solid fa-cart-shopping" style="width: 25px;"></i> Commandes</a></li>
                <li style="margin-top: 3rem; border-top: 1px solid rgba(255,255,255,0.1); padding-top: 2rem;"><a
                        href="index.php?page=admin&action=logout" style="color: #e74c3c;"><i
                            class="fa-solid fa-right-from-bracket" style="width: 25px;"></i> Déconnexion</a></li>
                <li style="margin-top: 1rem;"><a href="index.php" style="color: #888;"><i class="fa-solid fa-eye"
                            style="width: 25px;"></i> Voir le site</a></li>
            </ul>
        </nav>
    </aside>

    <main class="admin-content">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 3rem;">
            <h1>
                <?php echo isset($page_title) ? $page_title : 'Tableau de bord'; ?>
            </h1>
            <div
                style="background: white; padding: 0.5rem 1.5rem; border-radius: 50px; font-weight: 600; box-shadow: 0 2px 10px rgba(0,0,0,0.05);">
                <i class="fa-solid fa-user-shield"></i>
                <?php echo $_SESSION['admin_user']; ?>
            </div>
        </div>

        <?php if ($action === 'dashboard'): ?>
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 2rem;">
                <div style="background: white; padding: 2rem; border-radius: 15px; box-shadow: var(--shadow);">
                    <p style="color: var(--text-light); font-size: 0.9rem;">Chiffre d'affaires</p>
                    <h2 style="font-size: 2rem; margin-top: 0.5rem;">
                        <?php echo number_format($stats['revenue'], 2); ?> €
                    </h2>
                </div>
                <div style="background: white; padding: 2rem; border-radius: 15px; box-shadow: var(--shadow);">
                    <p style="color: var(--text-light); font-size: 0.9rem;">Commandes</p>
                    <h2 style="font-size: 2rem; margin-top: 0.5rem;">
                        <?php echo $stats['orders_count']; ?>
                    </h2>
                </div>
                <div style="background: white; padding: 2rem; border-radius: 15px; box-shadow: var(--shadow);">
                    <p style="color: var(--text-light); font-size: 0.9rem;">Produits</p>
                    <h2 style="font-size: 2rem; margin-top: 0.5rem;">
                        <?php echo $stats['products_count']; ?>
                    </h2>
                </div>
                <div style="background: white; padding: 2rem; border-radius: 15px; box-shadow: var(--shadow);">
                    <p style="color: var(--text-light); font-size: 0.9rem;">Clients</p>
                    <h2 style="font-size: 2rem; margin-top: 0.5rem;">
                        <?php echo $stats['users_count']; ?>
                    </h2>
                </div>
            </div>
        <?php endif; ?>

        <?php /* Le contenu spécifique sera inclus ici via require dans l'AdminController */ ?>