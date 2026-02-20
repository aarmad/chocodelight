<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>
        <?php echo isset($title) ? $title . ' - ' . SITE_NAME : SITE_NAME; ?>
    </title>
    <meta name="description"
        content="Découvrez les meilleurs chocolats artisanaux chez ChocoDelight. Tablettes, pralines et coffrets gourmands.">

    <!-- Favicon -->
    <link rel="icon" type="image/svg+xml" href="favicon.svg">

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&family=Playfair+Display:wght@700&display=swap"
        rel="stylesheet">

    <!-- CSS -->
    <link rel="stylesheet" href="assets/css/style.css">

    <!-- Font Awesome (for icons) -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>

<body>
    <header>
        <div class="brand">
            <a href="index.php">
                <?php echo SITE_NAME; ?>
            </a>
        </div>
        <nav>
            <ul>
                <li><a href="index.php">Accueil</a></li>
                <li><a href="index.php?page=shop">Boutique</a></li>
                <li><a href="index.php?page=shop&category=tablettes">Tablettes</a></li>
                <li><a href="index.php?page=shop&category=pralines">Pralines</a></li>
            </ul>
        </nav>
        <div class="nav-icons">
            <a href="index.php?page=auth&action=login"><i class="fa-regular fa-user"></i></a>
            <a href="index.php?page=cart" class="cart-icon">
                <i class="fa-solid fa-cart-shopping"></i>
                <?php
                $cartCount = isset($_SESSION['cart']) ? array_sum($_SESSION['cart']) : 0;
                if ($cartCount > 0):
                    ?>
                    <span class="cart-count">
                        <?php echo $cartCount; ?>
                    </span>
                <?php endif; ?>
            </a>
            <?php if (isset($_SESSION['admin_id'])): ?>
                <a href="index.php?page=admin" title="Admin Panel"><i class="fa-solid fa-lock"></i></a>
            <?php endif; ?>
        </div>
    </header>
    <main>