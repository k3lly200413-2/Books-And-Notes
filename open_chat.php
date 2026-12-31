<?php
require_once 'bootstrap.php';
require_once 'dyn_sec.php';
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

<<<<<<< HEAD
$mqttUser       = 'user_' . $_SESSION['idutente'];
$buyerMqttId    = "user_$userId";
$sellerMqttId   = "user_$sellerId";
$mqttChat       = "chat_$chatId";

try {
    dynsec([
    ['command' => 'createRole', 'rolename' => $mqttChat],
    ['command' => 'addRoleACL', 'rolename' => $mqttChat, 'acltype' => 'publishClientReceive', 'topic' => "chat/$chatId", 'allow' => true],
    ['command' => 'addRoleACL', 'rolename' => $mqttChat, 'acltype' => 'subscribeLiteral', 'topic' => "chat/$chatId", "allow" => true],
    ['command' => 'addClientRole', 'username' => $buyerMqttId, 'rolename' => $mqttChat],
    ['command' => 'addClientRole', 'username' => $sellerMqttId, 'rolename' => $mqttChat],
 ]);
} catch (Throwable $e) {
    error_log('Mosquitto error: ' . $e->getMessage());
}



header("Location: chat.php?id=$chatId");
=======
header("Location: chat/chat.php?id=$chatId");
>>>>>>> origin/main
exit;