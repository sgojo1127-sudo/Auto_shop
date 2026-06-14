<!DOCTYPE html>
<html lang="fr">
<head>
    <link rel="stylesheet" href="../css/style.css">
    <meta charset="UTF-8">
    <title>Connexion - AUTO SHOP</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f8f9fa; }
        .login-container { margin-top: 80px; }
        /* Couleurs pour le titre bicolore */
        .color-auto { color: #dc3545; } /* Rouge */
        .color-shop { color: #000000; } /* Noir */
        .btn-custom { background-color: #dc3545; color: white; border: none; }
        .btn-custom:hover { background-color: #bb2d3b; color: white; }
    </style>
</head>
<body>

<div class="container login-container">
    <div class="row justify-content-center">
        <div class="col-md-4">
            
            <div class="text-center mb-4">
                <h1 class="fw-bold">
                    <span class="color-auto">AUTO</span><span class="color-shop">SHOP</span>
                </h1>
                <h5 class="text-secondary">Espace de Connexion</h5>
            </div>

            <div class="card shadow-sm p-4 border-0 rounded-3">
                <form action="login_process.php" method="POST">
                    <div class="mb-3">
                        <label class="form-label fw-bold">Email</label>
                        <input type="email" name="email" class="form-control" required placeholder="nom@exemple.com">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Mot de passe</label>
                        <input type="password" name="password" class="form-control" required placeholder="••••••••">
                    </div>
                    <button type="submit" class="btn btn-custom w-100 py-2">Se connecter</button>
                </form>
            </div>
            
        </div>
    </div>
</div>

</body>
</html>


