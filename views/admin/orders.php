<?php
$page_title = "Gestion des Commandes";
require_once 'views/admin/dashboard.php';
?>

<div style="background: white; border-radius: 15px; box-shadow: var(--shadow); padding: 2rem; margin-top: 2rem;">
    <h3>Toutes les commandes</h3>

    <table class="admin-table" style="margin-top: 2rem;">
        <thead>
            <tr>
                <th>N° Commande</th>
                <th>Client</th>
                <th>Date</th>
                <th>Montant</th>
                <th>Statut</th>
                <th>Adresse</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($orders as $order): ?>
                <tr>
                    <td><strong>#
                            <?php echo $order['order_number']; ?>
                        </strong></td>
                    <td>
                        <?php echo htmlspecialchars($order['first_name'] . ' ' . $order['last_name']); ?>
                    </td>
                    <td>
                        <?php echo date('d/m/Y H:i', strtotime($order['created_at'])); ?>
                    </td>
                    <td><strong style="color: var(--primary-color);">
                            <?php echo number_format($order['total_amount'], 2); ?> €
                        </strong></td>
                    <td>
                        <span
                            style="display: inline-block; padding: 0.3rem 1rem; border-radius: 50px; font-size: 0.8rem; font-weight: 700; background: #e8f5e9; color: #2e7d32;">
                            <?php echo ucfirst($order['status']); ?>
                        </span>
                    </td>
                    <td style="font-size: 0.85rem; color: var(--text-light); max-width: 250px;">
                        <?php echo htmlspecialchars($order['shipping_address']); ?>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

</body>

</html>