<?php
    require_once 'bootstrap.php';
    requireLogin();

    $userId = (int)$_SESSION['idutente'];
    $itemId = (int)($_POST['oggetto']);

    if ($itemId > 0) {
        if($dbh->isInWishlist($userId, $itemId)){
            if ($action === 'remove') {
                $dbh->removeFromWishlist($userId, $itemId);
            } else {
                $dbh->addToWishlist($userId, $itemId);
            }
        }
    }

    // ritorna alla pagina di partenza, ma solo a percorsi interni
    $back = $_POST['return'] ?? '';
    if ($back === '' || $back[0] !== '/' || str_starts_with($back, '//')) {
        $back = BASE_URL . '/';
    }
    header('Location: ' . $back);
    exit;
?>