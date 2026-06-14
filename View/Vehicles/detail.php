<div class="container my-5">
    <a href="index.php?action=catalogue-vehicules" class="btn btn-outline-secondary rounded-pill btn-sm mb-4">
        <i class="fa-solid fa-arrow-left"></i> Retour au catalogue
    </a>
    
    <div class="row bg-white p-4 rounded-4 shadow-sm g-4">
        <div class="col-lg-6">
            <img src="uploads/<?= htmlspecialchars($vehicle['photo_principale']) ?>" 
                 class="img-fluid rounded-4 w-100 object-fit-cover shadow-sm" 
                 style="max-height: 430px;" 
                 alt="<?= htmlspecialchars($vehicle['marque'] . ' ' . $vehicle['modele']) ?>">
        </div>

        <div class="col-lg-6 d-flex flex-column">
            <h1 class="fw-bold text-dark mb-1"><?= htmlspecialchars($vehicle['marque'] . ' ' . $vehicle['modele']) ?></h1>
            <h2 class="text-car-red fw-bold mb-4"><?= number_format($vehicle['prix'], 2, ',', ' ') ?> $</h2>
            
            <div class="table-responsive mb-3">
                <table class="table table-striped align-middle">
                    <tbody>
                        <tr><td><strong>Année de fabrication</strong></td><td><?= htmlspecialchars($vehicle['annee']) ?></td></tr>
                        <tr><td><strong>Kilométrage</strong></td><td><?= number_format($vehicle['kilometrage'], 0, ',', ' ') ?> km</td></tr>
                        <tr><td><strong>Type de carburant</strong></td><td><?= htmlspecialchars($vehicle['carburant']) ?></td></tr>
                        <tr><td><strong>Boîte de vitesse</strong></td><td><?= htmlspecialchars($vehicle['transmission']) ?></td></tr>
                        <tr><td><strong>Couleur extérieure</strong></td><td><?= htmlspecialchars($vehicle['couleur']) ?></td></tr>
                    </tbody>
                </table>
            </div>

            <div class="mb-4">
                <h5 class="fw-bold text-dark">Description</h5>
                <p class="text-muted"><?= nl2br(htmlspecialchars($vehicle['description'])) ?></p>
            </div>

            <div class="mt-auto row g-2">
                <div class="col-md-6">
                    <a href="https://wa.me/243846966694?text=Je%20suis%20intéressé%20par%20le%20véhicule%20<?= urlencode($vehicle['marque'] . ' ' . $vehicle['modele']) ?>" 
                       target="_blank" 
                       class="btn btn-success w-100 rounded-pill py-2 fw-bold text-decoration-none">
                       <i class="fa-brands fa-whatsapp"></i> WhatsApp
                    </a>
                </div>
                <div class="col-md-6">
                   <button onclick="ajouterAuPanier(<?= $vehicle['id'] ?>, 'vehicule')" 
        class="btn btn-car-red w-100 rounded-pill py-2 fw-bold btn-animated">
    <i class="fa-solid fa-wallet"></i> Réserver
</button>

<script>
function ajouterAuPanier(id, type) {
    fetch(`index.php?action=reserver&id=${id}&type=${type}`)
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            alert('Ajouté au panier !'); // Tu peux remplacer par un toast Bootstrap
            // Optionnel : mettre à jour le badge dans la navbar ici
        }
    });
}
</script>
                </div>
            </div>
        </div>
    </div>
</div>