<?php
require_once 'bootstrap.php';

if (empty($_SESSION['idutente'])) {
    header('Location: ' . BASE_URL . '/login.php');
    exit;
}

$userId = (int)$_SESSION['idutente'];
$items = $dbh->getWishlistItems($userId);

$custom_css = 'home';                                  // il css che contiene le card
$contentView = ROOT . '/liked/liked-page-view.php';   // adatta al tuo percorso
$showNavbar = true;
require ROOT . '/template/base.php';