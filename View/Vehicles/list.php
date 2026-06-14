<div class="container my-5">
    <div class="row">
        <div class="col-lg-3 mb-4">
            <div class="card p-4 shadow-sm border-0 rounded-4">
                <h5 class="fw-bold mb-3"><i class="fa-solid fa-filter text-car-red"></i> Filtres</h5>
                <form method="GET" action="index.php">
                    <input type="hidden" name="action" value="catalogue-vehicules">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Marque</label>
                        <input type="text" name="marque" class="form-control" value="<?= htmlspecialchars($_GET['marque'] ?? '') ?>" placeholder="Ex: Toyota">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Prix Maximum ($)</label>
                        <input type="number" name="prix_max" class="form-control" value="<?= htmlspecialchars($_GET['prix_max'] ?? '') ?>" placeholder="Ex: 20000">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Carburant</label>
                        <select name="carburant" class="form-select">
                            <option value="">Tous</option>
                            <option value="Essence" <?= ($_GET['carburant'] ?? '') === 'Essence' ? 'selected' : '' ?>>Essence</option>
                            <option value="Diesel" <?= ($_GET['carburant'] ?? '') === 'Diesel' ? 'selected' : '' ?>>Diesel</option>
                        </select>
                    </div>
                    <button type="submit" class="btn btn-car-red w-100 fw-bold py-2">Rechercher</button>
                </form>
            </div>
        </div>

        <div class="col-lg-9">
            <div class="row">
                <?php if (empty($vehicles)): ?>
                    <div class="col-12 text-center py-5">
                        <i class="fa-solid fa-car-rear display-1 text-muted mb-3"></i>
                        <p class="text-muted fs-5">Aucun véhicule disponible pour le moment.</p>
                    </div>
                <?php else: ?>
                    <?php foreach($vehicles as $v): ?>
                        <div class="col-md-6 col-xl-4 mb-4">
                            <div class="card h-100 shadow-sm border-0 rounded-4 overflow-hidden">
                                <img src="uploads/<?= htmlspecialchars($v['photo_principale']) ?>" class="card-img-top object-fit-cover" style="height: 190px;" alt="Véhicule">
                                <div class="card-body d-flex flex-column">
                                    <h5 class="fw-bold text-dark mb-1"><?= htmlspecialchars($v['marque'] . ' ' . $v['modele']) ?></h5>
                                    <p class="text-muted small mb-3"><?= htmlspecialchars($v['annee']) ?> • <?= number_format($v['kilometrage'], 0, ',', ' ') ?> km</p>
                                    <h4 class="text-car-red fw-bold mt-auto mb-3"><?= number_format($v['prix'], 2, ',', ' ') ?> $</h4>
                                    <a href="index.php?action=vehicule-detail&id=<?= $v['id'] ?>" class="btn btn-outline-dark btn-sm rounded-pill w-100 fw-semibold">Consulter</a>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>