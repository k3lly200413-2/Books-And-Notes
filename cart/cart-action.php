<?php
require_once dirname(__DIR__) . '/bootstrap.php';
requireLogin();
$userId = $_SESSION['idutente'];
$itemId = (int)($_POST['oggetto'] ?? 0);

if ($itemId > 0) {
    if (($_POST['action'] ?? '') === 'add') {
        $dbh->addToCart($userId, $itemId);
    }
    if (($_POST['action'] ?? '') === 'remove') {
        $stmt = $dbh->removeFromCart($userId, $itemId);
    }
}

$back = $_POST['return'] ?? '';

if ($back === '' || $back[0] !== '/' || str_starts_with($back, '//')) {
    $back = BASE_URL . '/index.php';
}

header('Location: ' . $back);
exit;