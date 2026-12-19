<?php require_once dirname(__DIR__) . '/bootstrap.php';?>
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
    <div class="container w-100">
        <div class="row">
            <div class="col sub-nav">
                <p><a href="<?= BASE_URL ?>\index.php">Home</a> > Account</p>
                <h2>[ Gestisci Account ]</h2>
                <p>Gestisci i tuoi dati personali e preferenze.</p>
            </div>
        </div>
        <div class="row">
            <div class="col text-center profile">
                <img src="./img/default-profile.webp" alt="pfp">
                <h3>[ NOME DI ACCOUNT ]</h3>
                <p>[ email@account.com ]</p>
            </div>
        </div>
        <div class="row menu-item">
            <div class="col"><a href="#Notifiche">Notifiche</a></div>
        </div>
        <div class="row menu-item">
            <div class="col"><a href="<?= BASE_URL ?>/account/ordini_acquisti/ordini_e_acquisti.php">Ordini e Acquisti</a></div>
        </div>
        <div class="row menu-item">
            <div class="col"><a href="<?= BASE_URL ?>/account/oggetti_caricati/oggetti_caricati.php">Oggetti caricati</a></div>
        </div>
        <div class="row menu-item">
            <div class="col"><a href="dati-personali.php">Informazioni Personali</a></div>
        </div>
        <div class="row menu-item logout">
            <div class="col"><a href="<?= BASE_URL ?>/logout.php"> Esci / Logout</a></div>
        </div>
    </div>
</main>

<?php require ROOT.'/template/navbar.php' ?>

    <!-- Footer -->
    <?php require ROOT.'/template/footer.php' ?>
    <!-- Footer -->

</body>
</html>