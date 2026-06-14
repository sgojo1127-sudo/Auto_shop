<div class="container my-5">
    <div class="card shadow-sm border-0 rounded-4 p-4">
        <div class="row">
            <div class="col-md-5">
                <img src="uploads/<?= htmlspecialchars($part['photo']) ?>" 
                     class="img-fluid rounded-4 w-100 shadow-sm" 
                     style="max-height: 430px; object-fit: cover;" 
                     alt="<?= htmlspecialchars($part['nom']) ?>">
            </div>

        <div class="col-md-7">
    <h2 class="fw-bold"><?= htmlspecialchars($part['nom']) ?></h2>
    
    <h3 class="text-car-blue fw-bold mb-4">
        <?= number_format($part['prix'], 2, ',', ' ') ?> $
    </h3>

    <div class="table-responsive">
        <table class="table table-striped table-borderless">
            <tbody>
                <tr><td class="fw-bold">Référence</td><td><?= htmlspecialchars($part['reference'] ?? 'N/A') ?></td></tr>
                <tr><td class="fw-bold">Stock</td><td><?= htmlspecialchars($part['quantite_stock']) ?></td></tr>
                <tr><td class="fw-bold">Compatibilité</td><td><?= htmlspecialchars($part['marque_compatible'] ?? 'Non spécifiée') ?></td></tr>
                <tr><td class="fw-bold">Catégorie ID</td><td><?= htmlspecialchars($part['categorie_id'] ?? 'N/A') ?></td></tr>
            </tbody>
        </table>
    </div>

    <p class="mt-3"><strong>Description :</strong><br>
    <?= nl2br(htmlspecialchars($part['description'])) ?></p>

    <hr>

    <div class="d-flex gap-2">
        <a href="https://wa.me/243846966694" class="btn btn-success flex-grow-1 rounded-pill">
            <i class="fab fa-whatsapp"></i> WhatsApp
        </a>
        <button onclick="ajouterAuPanier(<?= $part['id'] ?>, 'piece')" 
                class="btn btn-primary flex-grow-1 rounded-pill fw-bold" 
                style="background-color: #0d6efd !important; border: none;">
            <i class="fas fa-shopping-cart"></i> Réserver
        </button>
       <script>
function ajouterAuPanier(id, type) {
    fetch('index.php?action=reserver&id=' + id + '&type=' + type)
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            alert('Ajouté au panier avec succès !');
            let badge = document.querySelector('.navbar .badge');
            if (badge) badge.innerText = data.count;
        } else {
            alert('Erreur lors de l\'ajout.');
        }
    })
    .catch(error => {
        console.error('Erreur:', error);
        alert('Erreur technique.');
    });
}
</script>
    </div>
</div>
        </div>
    </div>
</div>