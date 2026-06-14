<div class="container my-5">
    <h2>Votre Panier</h2>
    <table class="table">
        <thead><tr><th>Produit</th><th>Type</th><th>Prix</th></tr></thead>
        <tbody>
            <?php foreach($items as $item): ?>
            <tr>
                <td><?= htmlspecialchars($item['nom']) ?></td>
                <td><?= ucfirst($item['type']) ?></td>
                <td><?= number_format($item['prix'], 2) ?> $</td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    <h3>Total : <?= number_format($total, 2) ?> $</h3>
    <a href="index.php?action=valider-panier" class="btn btn-primary">Passer au paiement</a>
</div>