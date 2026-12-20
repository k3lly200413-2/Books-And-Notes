<?php 
    require_once 'bootstrap.php';
    $showNavbar = true;
    $custom_css = 'ordini_e_acquisti';
    $contentView = ROOT . '\account\ordini_acquisti\ordini_e_acquisti_view.php';
    $orderDetails = $dbh->getLastNOrders(5, $_SESSION['idutente']);
    require ROOT . '/template/base.php';
?>