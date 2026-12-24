<?php
require_once 'bootstrap.php';
requireLogin();

$userId = (int)$_SESSION['idutente'];
$chat = $dbh->getChat($_GET['id'] ?? 0);

if (!$chat || ($chat['seller_id'] != $userId && $chat['buyer_id'] != $userId)) {
    http_response_code(404);
    exit;
}

$chatId   = (int)$chat['idchat'];
$username = $dbh->getUser($userId)['username'];

$custom_css = "chat";
$contentView = ROOT . '/chat/chat_view.php';
$showNavbar = true;
require ROOT . '/template/base.php';