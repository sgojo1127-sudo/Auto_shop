<div class="container my-5 py-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow border-0 rounded-4 p-4 bg-white">
                <div class="text-center mb-4">
                    <h2 class="fw-bold text-dark mb-1 text-uppercase tracking-wide">Créer un compte</h2>
                    <p class="text-muted small">Inscrivez-vous pour valider votre panier et passer vos commandes</p>
                </div>

                <?php if (!empty($error)): ?>
                    <div class="alert alert-danger small rounded-3 py-2"><i class="fa-solid fa-triangle-exclamation me-2"></i> <?= htmlspecialchars($error) ?></div>
                <?php endif; ?>

                <form action="index.php?action=inscription" method="POST" enctype="multipart/form-data">
                    <div class="row g-3 mb-3">
                        <div class="col">
                            <label class="form-label small fw-semibold text-muted">Nom</label>
                            <input type="text" name="nom" class="form-control bg-light" placeholder="Votre nom" required>
                        </div>
                        <div class="col">
                            <label class="form-label small fw-semibold text-muted">Prénom</label>
                            <input type="text" name="prenom" class="form-control bg-light" placeholder="Votre prénom" required>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-semibold text-muted">Adresse Email</label>
                        <input type="email" name="email" class="form-control bg-light" placeholder="exemple@mail.com" required>
                    </div>

                    <div class="mb-4">
                        <label class="form-label small fw-semibold text-muted">Choisissez votre mot de passe</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light border-end-0 text-muted"><i class="fa-solid fa-lock"></i></span>
                            <input type="password" name="password" class="form-control bg-light border-start-0" placeholder="Minimum 6 caractères" required>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="form-label small fw-semibold text-muted d-block mb-2"><i class="fa-solid fa-user-ninja me-1"></i> Choisissez un avatar prédéfini...</label>
                        <div class="d-flex gap-3 justify-content-center mb-3">
                            <label class="avatar-selector">
                                <input type="radio" name="predefined_avatar" value="avatar1.png" checked>
                                <img src="uploads/avatar1.jpg" class="rounded-circle border border-2" style="width: 60px; height: 60px; cursor:pointer;" alt="Avatar 1">
                            </label>
                            <label class="avatar-selector">
                                <input type="radio" name="predefined_avatar" value="avatar2.png">
                                <img src="uploads/avatar2.png" class="rounded-circle border border-2" style="width: 60px; height: 60px; cursor:pointer;" alt="Avatar 2">
                            </label>
                            <label class="avatar-selector">
                                <input type="radio" name="predefined_avatar" value="avatar3.png">
                                <img src="uploads/avatar3.png" class="rounded-circle border border-2" style="width: 60px; height: 60px; cursor:pointer;" alt="Avatar 3">
                            </label>
                        </div>

                        <div class="text-center my-2 text-muted small fw-bold">— OU —</div>

                        <label class="form-label small fw-semibold text-muted"><i class="fa-solid fa-images me-1"></i> Ajoutez votre propre photo depuis la galerie</label>
                        <input type="file" name="avatar" class="form-control bg-light" accept="image/*">
                    </div>

                    <button type="submit" class="btn btn-car-red w-100 py-2.5 rounded-pill fw-bold shadow-sm mb-3">
                        <i class="fa-solid fa-user-plus me-2"></i> S'inscrire et commander
                    </button>
                </form>

                <div class="text-center mt-2">
                    <a href="index.php?action=connexion" class="small text-car-red fw-semibold text-decoration-none">Déjà un compte ? Se connecter ici</a>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .avatar-selector input[type="radio"] {
        display: none;
    }
    .avatar-selector input[type="radio"]:checked + img {
        border-color: #dc3545 !important;
        box-shadow: 0 0 10px rgba(220, 53, 69, 0.5);
        transform: scale(1.1);
        transition: all 0.2s ease;
    }
</style>