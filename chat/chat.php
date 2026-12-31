<?php
require_once dirname(__DIR__) . '/bootstrap.php';
requireLogin();

$userId = (int)$_SESSION['idutente'];
$chat = $dbh->getChat($_GET['id'] ?? 0);

if (!$chat || ($chat['seller_id'] != $userId && $chat['buyer_id'] != $userId)) {
    http_response_code(404);
    exit;
}

$chatId   = $chat['idchat'];
$username = $dbh->getUser($userId)['username'];
$messages = $dbh->getMessages($chatId);

$custom_css = "chat";
$contentView = ROOT . '/chat/chat_view.php';
$showNavbar = true;
require ROOT . '/template/base.php';