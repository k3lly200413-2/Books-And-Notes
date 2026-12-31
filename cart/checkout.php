<?php
require_once dirname(__DIR__) . 'bootstrap.php';

requireLogin();

$indirizzo = trim($_POST['indirizzo'] ?? '');

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $indirizzo !== '') {
    $idOrdine = $dbh->addOrder($_SESSION['idutente'], $indirizzo);   // false if the cart is empty

    if ($idOrdine !== false) {
        header('Location: ' . BASE_URL . '/ordini_e_acquisti.php');   // your orders page
        exit;
    }
}

header('Location: ' . BASE_URL . 'cart/cart-section.php');
exit;
?>
