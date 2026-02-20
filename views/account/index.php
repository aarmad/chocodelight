<?php require_once 'views/layout/header.php'; ?>

<section style="padding: 5rem 5%;">
    <div style="max-width: 1000px; margin: 0 auto;">
        <div
            style="display: flex; justify-content: space-between; align-items: flex-end; margin-bottom: 3rem; border-bottom: 2px solid #eee; padding-bottom: 2rem;">
            <div>
                <h1 style="font-size: 2.5rem;">Bonjour,
                    <?php echo htmlspecialchars($user['first_name']); ?> !
                </h1>
                <p style="color: var(--text-light);">Bienvenue dans votre espace client ChocoDelight.</p>
            </div>
            <a href="index.php?page=auth&action=logout" class="btn btn-outline"
                style="padding: 0.5rem 1.5rem;">Déconnexion</a>
        </div>

        <div style="display: grid; grid-template-columns: 1fr 300px; gap: 4rem;">
            <!-- Order History -->
            <div>
                <h3 style="margin-bottom: 2rem;"><i class="fa-solid fa-clock-rotate-left"></i> Historique de vos
                    commandes</h3>

                <?php if (empty($orders)): ?>
                    <div
                        style="background: white; padding: 3rem; border-radius: 15px; text-align: center; box-shadow: var(--shadow);">
                        <p>Vous n'avez pas encore passé de commande.</p>
                        <a href="index.php?page=shop" class="btn btn-primary" style="margin-top: 1.5rem;">Commencer mes
                            achats</a>
                    </div>
                <?php else: ?>
                    <div style="display: flex; flex-direction: column; gap: 1.5rem;">
                        <?php foreach ($orders as $order): ?>
                            <div
                                style="background: white; padding: 1.5rem; border-radius: 15px; box-shadow: var(--shadow); display: flex; justify-content: space-between; align-items: center;">
                                <div>
                                    <p style="font-weight: 700;">Commande #
                                        <?php echo $order['order_number']; ?>
                                    </p>
                                    <p style="font-size: 0.85rem; color: var(--text-light);">
                                        <?php echo date('d/m/Y', strtotime($order['created_at'])); ?>
                                    </p>
                                </div>
                                <div style="text-align: center;">
                                    <span
                                        style="display: inline-block; padding: 0.3rem 1rem; border-radius: 50px; font-size: 0.8rem; font-weight: 700; background: #e8f5e9; color: #2e7d32;">
                                        <?php echo ucfirst($order['status']); ?>
                                    </span>
                                </div>
                                <div style="text-align: right;">
                                    <p style="font-weight: 700; color: var(--primary-color);">
                                        <?php echo number_format($order['total_amount'], 2); ?>
                                        <?php echo CURRENCY; ?>
                                    </p>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>

            <!-- Profile Info -->
            <aside>
                <div style="background: white; padding: 2rem; border-radius: 15px; box-shadow: var(--shadow);">
                    <h4 style="margin-bottom: 1.5rem;">Mes Informations</h4>
                    <div style="margin-bottom: 1rem;">
                        <span style="display: block; font-size: 0.8rem; color: var(--text-light);">Nom complet</span>
                        <strong>
                            <?php echo htmlspecialchars($user['first_name'] . ' ' . $user['last_name']); ?>
                        </strong>
                    </div>
                    <div style="margin-bottom: 1rem;">
                        <span style="display: block; font-size: 0.8rem; color: var(--text-light);">Email</span>
                        <strong>
                            <?php echo htmlspecialchars($user['email']); ?>
                        </strong>
                    </div>
                    <div style="margin-top: 2rem; border-top: 1px solid #eee; padding-top: 1.5rem;">
                        <a href="#" style="color: var(--secondary-color); font-size: 0.9rem; font-weight: 600;">Modifier
                            mon profil</a>
                    </div>
                </div>
            </aside>
        </div>
    </div>
</section>

<?php require_once 'views/layout/footer.php'; ?>