<?php require_once $_SERVER['DOCUMENT_ROOT'] . '/config.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    
    <!-- CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">

    <link rel="stylesheet" href="style.css">

    <!-- jQuery -->
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <!-- sticky top allows for div to be dragged down over other containers -->
    <?php require ROOT.'/home/header.php' ?>
    <main>
        <div class="w-100">
            <div>
                <p><a href="<?= BASE_URL ?>\index.php">Home</a> > <a href="<?= BASE_URL ?>\index.php">Account</a> > Dati Personali</p>
                <h2>Dati Personali</h2>
            </div>
            <div>
                <label for="Nome">Nome:</label>
                <input type="text" class="form-control" placeholder="Nome" aria-label="Nome">
            </div>
            <div>
                <label for="Cognome">Cognome:</label>
                <input type="text" class="form-control" placeholder="Cognome" aria-label="Nome">
            </div>
            <div>
                <label for="Università">Università:</label>
                <input type="text" class="form-control" placeholder="Università" aria-label="Nome">
            </div>
            <div>
                <label for="Facoltà">Facoltà:</label>
                <input type="text" class="form-control" placeholder="Facoltà" aria-label="Nome">
            </div>
            <div>
                <label for="Anno">Anno:</label>
                <input type="text" class="form-control" placeholder="Anno" aria-label="Nome">
            </div>
            <div>
                <label for="Email">Email:</label>
                <input type="email" class="form-control" placeholder="Email" aria-label="Nome">
            </div>
            <div>
                <label for="Password">Password:</label>
                <input type="password" class="form-control" placeholder="Password" aria-label="Nome">
            </div>
            <div class="d-flex">
                <a href="account.php" class="btn btn-primary flex-fill mr-2 mt-2">Salva</a>
                <a href="account.php" class="btn btn-secondary flex-fill mt-2">Annulla</a>
            </div>
        </div>
    </main>

    <?php require ROOT.'/home/navbar.php' ?>

    <!-- Footer -->
    <?php require ROOT.'/home/footer.php' ?>
    <!-- Footer -->
    
</body>
</html>