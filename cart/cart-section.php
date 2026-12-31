<?php
    require_once dirname(__DIR__) . '/bootstrap.php';
    requireLogin();
    $custom_css = 'cart';
    $contentView = ROOT . '/cart/cart-section-view.php';
    $showNavbar = true;
    $userId = $_SESSION['idutente'];
    $order = $dbh->getCartItems((int)$userId);
    require ROOT . '/template/base.php';
?>