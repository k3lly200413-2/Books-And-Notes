<?php
    require_once 'bootstrap.php';
    requireLogin();

    $chatId = $_POST['chatId'] ?? NULL;
    $text   = $_POST['text'] ?? '';
    $chat   = $dbh->getChat($chatId);
    if ($chat['seller_id'] != $_SESSION['idutente'] && $chat['buyer_id'] != $_SESSION['idutente']) {
        die;
    }

    $dbh->saveMessage($chatId, $_SESSION['idutente'], $text);

?>
