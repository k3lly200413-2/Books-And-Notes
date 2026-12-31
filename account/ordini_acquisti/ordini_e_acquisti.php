<?php 
    require_once dirname(__DIR__, 2) . '/bootstrap.php';
    $showNavbar = true;
    $custom_css = 'ordini_e_acquisti';
    $contentView = ROOT . '/account/ordini_acquisti/ordini_e_acquisti_view.php';
    $userId = $_SESSION['idutente'];
    $orderDetails = $dbh->getLastNOrders(5, $userId);
    $itemsByOrder = [];
    foreach ($dbh->getOrderItems($userId) as $row) {
        $itemsByOrder[$row['orderNumber']][] = $row;
    }
    require ROOT . '/template/base.php';
?>