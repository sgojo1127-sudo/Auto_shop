<div class="container my-5 py-5">
    <div class="card shadow border-0 rounded-4 p-4 bg-white">
        <h2 class="fw-bold text-dark mb-4">
            <i class="fa-solid fa-cart-shopping text-car-red me-2"></i>Mon Panier
        </h2>

        <?php if (empty($_SESSION['panier'])): ?>
            <div class="text-center py-5">
                <p class="text-muted fs-5">Votre panier est vide.</p>
                <a href="index.php?action=catalogue-vehicules" class="btn btn-car-red rounded-pill px-4">Continuer mes achats</a>
            </div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Produit</th>
                            <th>Type</th>
                            <th class="text-end">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($_SESSION['panier'] as $index => $item): ?>
                            <tr>
                                <td class="fw-bold">Produit Réf #<?= htmlspecialchars($item['id']) ?></td>
                                <td><span class="badge bg-secondary"><?= htmlspecialchars($item['type']) ?></span></td>
                                <td class="text-end">
                                    <a href="index.php?action=supprimer-panier&index=<?= $index ?>" class="btn btn-outline-danger btn-sm">Supprimer</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

            <div class="text-end mt-4">
                <?php if (isset($_SESSION['user_id'])): ?>
                    <a href="index.php?action=valider-panier" class="btn btn-success btn-lg px-5 rounded-pill shadow-lg">
    Payer maintenant <i class="fa-solid fa-credit-card ms-2"></i>
</a>
                <?php else: ?>
                    <div class="alert alert-warning">Connectez-vous pour finaliser votre commande.</div>
                    <a href="index.php?action=connexion" class="btn btn-car-red btn-lg rounded-pill px-5">Se connecter</a>
                <?php endif; ?>
            </div>
        <?php endif; ?>
    </div>
</div>