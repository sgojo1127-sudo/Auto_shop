<div class="container my-5 py-5">
    <div class="row justify-content-center">
        <div class="col-md-5">
            <div class="card shadow border-0 rounded-4 p-4 bg-white">
                <div class="text-center mb-4">
                    <h2 class="fw-bold text-dark mb-1 text-uppercase tracking-wide">Espace Client</h2>
                    <p class="text-muted small">Connectez-vous pour gérer vos véhicules et vos pièces</p>
                </div>

                <?php if (!empty($error)): ?>
                    <div class="alert alert-danger alert-dismissible fade show small rounded-3 py-2" role="alert">
                        <i class="fa-solid fa-triangle-exclamation me-2"></i> <?= htmlspecialchars($error) ?>
                    </div>
                <?php endif; ?>

                <form action="index.php?action=connexion" method="POST">
                    <div class="mb-3">
                        <label for="email" class="form-label small fw-semibold text-muted">Adresse Email</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light border-end-0 text-muted"><i class="fa-solid fa-envelope"></i></span>
                            <input type="email" name="email" id="email" class="form-control bg-light border-start-0" placeholder="exemple@mail.com" required>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label for="password" class="form-label small fw-semibold text-muted">Mot de passe</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light border-end-0 text-muted"><i class="fa-solid fa-lock"></i></span>
                            <input type="password" name="password" id="password" class="form-control bg-light border-start-0" placeholder="••••••••" required>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-car-red w-100 py-2.5 rounded-pill fw-bold shadow-sm mb-3">
                        <i class="fa-solid fa-right-to-bracket me-2"></i> Se connecter
                    </button>
                </form>

                <div class="text-center mt-2 d-flex justify-content-between">
                    <a href="index.php?action=inscription" class="small text-car-red fw-semibold text-decoration-none">Pas de compte ? S'inscrire</a>
                    <a href="index.php?action=accueil" class="text-muted small text-decoration-none"><i class="fa-solid fa-arrow-left me-1"></i> Accueil</a>
                </div>
            </div>
        </div>
    </div>
</div>