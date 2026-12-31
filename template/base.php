<?php

$accountUrl = isLoggedIn()
    ? BASE_URL . '/account/account.php'
    : BASE_URL . '/login/login.php';

?>

<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title><?= $pageTitle ?></title>

    <!-- Bootstrap CSS -->
    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">

    <!-- CSS personalizzato -->
    <link rel="stylesheet" href="<?= BASE_URL ?>/css/template.css">

    <?php foreach ((array)($custom_css ?? []) as $css): ?>
    <link rel="stylesheet" href="<?= BASE_URL ?>/css/<?= htmlspecialchars($css) ?>.css?v=<?= filemtime(ROOT . '/css/' . $css . '.css') ?>">
    <?php endforeach; ?>

</head>

<body>

    <!-- Header -->
    <?php require ROOT . '/template/header.php'; ?>

    <!-- Contenuto specifico della pagina -->
    <main>
        <?php require $contentView; ?>
    </main>

    <?php if ($showNavbar): ?>
    <?php require ROOT . '/template/navbar.php'; ?>
    <?php endif; ?>

    <!-- Footer -->
    <?php require ROOT . '/template/footer.php'; ?>

    <!-- JavaScript -->
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>