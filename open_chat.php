<?php
require_once 'bootstrap.php';
requireLogin();

$userId   = (int)$_SESSION['idutente'];
$itemId   = (int)($_POST['itemId'] ?? 0);
$sellerId = $dbh->getSellerId($itemId);

if ($sellerId === null || $sellerId === $userId) {
    http_response_code(400);
    exit;
}

$chatId = generateChatId($sellerId, $userId, $itemId);   // your function
$dbh->addChat($sellerId, $userId, $itemId, $chatId);

// INSERT IGNORE skips silently, so check the row really is this chat
$chat = $dbh->getChat($chatId);
if (!$chat || $chat['seller_id'] != $sellerId || $chat['buyer_id'] != $userId) {
    http_response_code(500);
    exit;
}

header("Location: chat.php?id=$chatId");
exit;