<?php require_once $_SERVER['DOCUMENT_ROOT'] . '/config.php'; 
require_once ROOT . '/data.php';
?>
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
            <!-- TODO: use home cards to display liked items  -->
        </main>

        <?php require ROOT.'/home/navbar.php' ?>
        <!-- Footer -->
        <?php require ROOT.'/home/footer.php' ?>
        <!-- Footer -->

    </body>
</html>