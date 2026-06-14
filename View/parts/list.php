<div class="container my-5">
    <div class="row g-4">
        <div class="col-lg-3">
            <div class="card shadow-sm border-0 rounded-4 p-4">
               <h4 class="fw-bold mb-4">
    <i class="fa-solid fa-filter text-car-blue"></i> 
    Filtres
</h4>
                <form method="GET" action="index.php">
                    <input type="hidden" name="action" value="catalogue-pieces">
                    <div class="mb-3">
                        <label class="form-label fw-bold">Nom de la pièce</label>
                        <input type="text" name="search" class="form-control" placeholder="Ex: Batterie" value="<?= htmlspecialchars($_GET['search'] ?? '') ?>">
                    </div>
                    <div class="mb-4">
                        <label class="form-label fw-bold">Prix Maximum ($)</label>
                        <input type="number" name="prix_max" class="form-control" placeholder="Ex: 100" value="<?= htmlspecialchars($_GET['prix_max'] ?? '') ?>">
                    </div>
                             <button type="submit" class="btn btn-primary w-100 fw-bold py-2" style="background-color: #0d6efd; border: none;">
    Rechercher
</button>
                </form>
            </div>
        </div>

        <div class="col-lg-9">
            <div class="row g-4">
                <?php if (empty($parts)): ?>
                    <div class="col-12 text-center py-5"><h3>Aucune pièce trouvée</h3></div>
                <?php else: ?>
                    <?php foreach ($parts as $p): ?>
                        <div class="col-md-4">
                           <div class="card shadow-sm border-0 rounded-4 h-100 overflow-hidden">
    <img src="uploads/<?= htmlspecialchars($p['photo'] ?? 'default.jpg') ?>" 
         class="card-img-top" 
         style="height:180px; object-fit:cover; width: 100%;" 
         alt="Photo">

    <div class="card-body d-flex flex-column">
        <h5 class="fw-bold"><?= htmlspecialchars($p['nom_piece'] ?? $p['nom']) ?></h5>
        <p class="text-muted small"><?= htmlspecialchars($p['description']) ?></p>
        
        <h4 class="text-car-blue fw-bold mt-auto">
            <?= number_format($p['prix'], 2, ',', ' ') ?> $
        </h4>

        <a href="index.php?action=detail-piece&id=<?= $p['id'] ?>"
          class="btn btn-outline-dark btn-sm rounded-pill w-100 fw-semibold">
            Consulter
        </a>
    </div>
</div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>