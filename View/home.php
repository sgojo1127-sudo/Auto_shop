<section class="position-relative text-white d-flex align-items-center justify-content-center text-center py-5" style="background: linear-gradient(rgba(10, 25, 47, 0.75), rgba(30, 30, 36, 0.75)), url('https://images.unsplash.com/photo-1503376780353-7e6692767b70?q=80&w=1920') center/cover no-repeat; min-height: 60vh;">
    <div class="container py-5">
        <h1 class="display-3 fw-extrabold text-uppercase tracking-wider mb-3">Trouvez votre véhicule idéal</h1>
        <p class="lead fs-4 max-w-2xl mx-auto text-light opacity-90 mb-4">Vente de voitures neuves, d'occasion de prestige et de pièces de rechange d'origine certifiée.</p>
        <div class="d-flex justify-content-center gap-3">
            <a href="index.php?action=catalogue-vehicules" class="btn btn-car-red btn-lg px-5 py-3 fw-bold shadow-lg">
                <i class="fa-solid fa-car me-2"></i> Voir les Véhicules
            </a>
            <a href="index.php?action=catalogue-pieces" 
               class="btn btn-primary btn-lg px-5 py-3 fw-bold" 
               style="transition: transform 0.3s ease; display: inline-block;"
               onmouseover="this.style.transform='translateY(-5px)'" 
               onmouseout="this.style.transform='translateY(0)'">
               <i class="fa-solid fa-wrench me-2"></i> Pièces de Rechange
            </a>
        </div>
    </div>
</section>

<section class="container my-5 py-5">
    <div class="row align-items-center g-5">
        <div class="col-lg-6">
            <span class="text-car-red fw-bold text-uppercase tracking-wider small d-block mb-2">Qui sommes-nous ?</span>
            <h2 class="display-5 fw-bold text-dark mb-4">Une expertise automobile de confiance</h2>
            <p class="text-muted fs-5 mb-4">Spécialisé dans l'importation et la vente, nous mettons à votre disposition des services complets de livraison rapide pour vos véhicules et pièces.</p>
            <div class="d-flex align-items-center gap-3 bg-white p-3 rounded-4 shadow-sm border-start border-danger border-4">
                <i class="fa-solid fa-shield-halved text-car-red fs-2"></i>
                <div>
                    <h6 class="fw-bold mb-0">Garantie & Fiabilité certifiées</h6>
                    <small class="text-muted">Tous nos produits subissent un contrôle rigoureux.</small>
                </div>
            </div>
        </div>
        <div class="col-lg-6">
            <div class="row g-4">
                <div class="col-sm-6"><div class="p-5 bg-white shadow-sm rounded-4 text-center border-bottom border-danger border-3"><h3 class="display-5 fw-bold text-dark mb-1">500+</h3><span class="text-muted fw-semibold">Véhicules</span></div></div>
                <div class="col-sm-6"><div class="p-5 bg-white shadow-sm rounded-4 text-center border-bottom border-dark border-3"><h3 class="display-5 fw-bold text-car-red mb-1">10k+</h3><span class="text-muted fw-semibold">Pièces</span></div></div>
            </div>
        </div>
    </div>
</section>

<section class="bg-white py-5">
    <div class="container my-4">
        <div class="d-flex justify-content-between align-items-end mb-4">
            <div>
                <span class="text-car-red fw-bold text-uppercase small tracking-wider">Arrivages</span>
                <h3 class="fw-bold text-dark display-6 mb-0">Véhicules récents</h3>
            </div>
            <a href="index.php?action=catalogue-vehicules" class="btn btn-sm btn-outline-danger rounded-pill px-4">Voir tout <i class="fa-solid fa-arrow-right ms-1"></i></a>
        </div>
        
        <div class="row g-4">
            <?php foreach($recentVehicles as $v): ?>
                <div class="col-md-4">
                    <div class="card h-100 shadow-sm border-0 rounded-4 overflow-hidden">
                        <img src="uploads/<?= htmlspecialchars($v['photo_principale']) ?>" class="card-img-top" style="height: 230px; object-fit: cover;">
                        <div class="card-body p-4">
                            <h5 class="fw-bold"><?= htmlspecialchars($v['marque'] . ' ' . $v['modele']) ?></h5>
                            <p class="text-muted small"><i class="fa-solid fa-gauge me-1"></i> <?= number_format($v['kilometrage'], 0) ?> km</p>
                            <div class="d-flex justify-content-between align-items-center pt-3 border-top">
                                <h4 class="text-car-red fw-bold mb-0"><?= number_format($v['prix'], 2) ?> $</h4>
                                <div class="d-flex gap-2">
                                    <a href="index.php?action=vehicule-detail&id=<?= $v['id'] ?>" class="btn btn-dark btn-sm rounded-pill">Détails</a>
                                    <button onclick="ajouterAuPanier(<?= $v['id'] ?>, 'vehicule')" class="btn btn-danger btn-sm rounded-pill">
                                        <i class="fa-solid fa-cart-plus"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="bg-white py-5">
    <div class="container my-4">
        <div class="d-flex justify-content-between align-items-end mb-4">
            <h3 class="fw-bold text-dark display-6 mb-0">Pièces de rechange</h3>
            <a href="index.php?action=catalogue-pieces" class="btn btn-sm btn-outline-primary rounded-pill px-4">Voir tout <i class="fa-solid fa-arrow-right ms-1"></i></a>
        </div>
        
        <div class="row g-4">
            <?php 
            $counter = 0;
            foreach($popularParts as $p): 
                if($counter >= 3) break;
            ?>
                <div class="col-md-4">
                    <div class="card h-100 shadow-sm border-0 rounded-4 overflow-hidden">
                        <img src="uploads/<?= htmlspecialchars($p['photo'] ?? 'default.JPEG') ?>" 
                             class="card-img-top" style="height: 230px; object-fit: cover;">
                        <div class="card-body p-4">
                            <h5 class="fw-bold"><?= htmlspecialchars($p['nom']) ?></h5>
                            <p class="text-muted small"><i class="fa-solid fa-wrench me-1"></i> Pièce de rechange</p>
                            <div class="d-flex justify-content-between align-items-center pt-3 border-top">
                                <h4 class="text-primary fw-bold mb-0"><?= number_format($p['prix'], 2, ',', ' ') ?> $</h4>
                                <div class="d-flex gap-2">
                                    <a href="index.php?action=detail-piece&id=<?= $p['id'] ?>" class="btn btn-dark btn-sm rounded-pill">Détails</a>
                                    <button onclick="ajouterAuPanier(<?= $p['id'] ?>, 'piece')" class="btn btn-primary btn-sm rounded-pill">
                                        <i class="fa-solid fa-cart-plus"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            <?php 
                $counter++;
            endforeach; 
            ?>
        </div>
    </div>
</section>

<script>
function ajouterAuPanier(id, type) {
    fetch(`index.php?action=reserver&id=${id}&type=${type}`)
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            let badge = document.querySelector('.navbar .badge');
            if (badge) {
                badge.innerText = data.count;
            } else {
                location.reload(); 
            }
        }
    })
    .catch(error => console.error('Erreur:', error));
}
</script>