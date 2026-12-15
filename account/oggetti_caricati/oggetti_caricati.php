<?php require_once dirname(__DIR__, 2) . '/bootstrap.php';?>

<!DOCTYPE html>
<html lang="en">
    <head>
        
        <!-- CSS -->
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">

        <link rel="stylesheet" href="<?= BASE_URL ?>/account/style.css">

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
            <div class="container">
                <p><a href="<?= BASE_URL ?>/index.php">Home</a> > <a href="<?= BASE_URL ?>/account/account.php">Account</a> > Oggetti Caricati</p>
                <div class="row">
                    <div class="col">
                        <img src="<?= BASE_URL ?>/img/default-profile.webp" alt="user pfp">
                    </div>
                    <div class="col sub-nav">
                        <!-- Ci sarà di sicuro un modo per usare quei folder tree al posto di farlo manualmente ma per ora va bene così -->
                        <h2>[ NOME DI ACCOUNT ]</h2>
                        <p>Gestisci i tuoi Ordini e Acquisti.</p>
                    </div>
                </div>
                <?php foreach ($orderDetails as $order): ?>
                    <?php include __DIR__ .'/carta_ogg_car.php'; ?>
                <?php endforeach; ?>
            </div>
        </main>

        <?php require ROOT.'/template/navbar.php' ?>

        <!-- Footer -->
        <?php require ROOT.'/template/footer.php' ?>
        <!-- Footer -->

    </body>
</html>