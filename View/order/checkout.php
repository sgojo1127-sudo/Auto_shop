<div class="container my-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card p-4 shadow-sm rounded-4 border-0">
                <h3 class="fw-bold mb-4">Paiement sécurisé</h3>
                
                <div class="bg-light p-3 rounded mb-4 text-center">
                    <p class="mb-1 text-muted">Montant total à payer</p>
                    <h2 class="text-primary fw-bold"><?= number_format($_SESSION['total_a_payer'] ?? 0, 2) ?> $</h2>
                </div>

                <form action="index.php?action=traiter-paiement" method="POST">
                    <div class="mb-3">
                        <label class="form-label">Numéro de carte bancaire</label>
                        <input type="text" name="card_number" class="form-control" placeholder="0000 0000 0000 0000" required>
                    </div>
                    <div class="row">
                        <div class="col-6 mb-3">
                            <label class="form-label">Expiration</label>
                            <input type="text" name="expiry" class="form-control" placeholder="MM/AA" required>
                        </div>
                        <div class="col-6 mb-3">
                            <label class="form-label">CVC</label>
                            <input type="text" name="cvc" class="form-control" placeholder="***" required>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary w-100 rounded-pill mt-3">Payer maintenant</button>
                </form>
            </div>
        </div>
    </div>
</div>