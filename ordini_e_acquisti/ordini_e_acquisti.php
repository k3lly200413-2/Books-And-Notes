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
            <div class="container">
                <div class="row">
                    <div class="col sub-nav">
                        <!-- Ci sarà di sicuro un modo per usare quei folder tree al posto di farlo manualmente ma per ora va bene così -->
                        <p><a href="<?= BASE_URL ?>\index.php">Home</a> > <a href="<?= BASE_URL ?>\account\account-edit">Account</a> > Ordini e Acquisti</p>
                        <h2>[ NOME DI ACCOUNT ]</h2>
                        <p>Gestisci i tuoi Ordini e Acquisti.</p>
                    </div>
                </div>
                <div class="row ">
                    <div class="col">
                        Level 1: .col-sm-9
                        <div class="row">
                            <div class="col">
                                Level 2: .col-8 .col-sm-6
                            </div>
                            <div class="col">
                                Level 2: .col-4 .col-sm-6
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </main>

        <?php require ROOT.'/home/navbar.php' ?>

    </body>
</html>