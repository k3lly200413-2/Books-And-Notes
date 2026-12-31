<?php
require_once 'bootstrap.php';
require_once ROOT.'/mosquitto/vendor/autoload.php';
requireLogin();

use PhpMqtt\Client\MqttClient;
use PhpMqtt\Client\ConnectionSettings;

$userId = (int)$_SESSION['idutente'];
$chatId = (string)($_POST['chatId'] ?? '');
$text   = trim((string)($_POST['text'] ?? ''));


// 1. valid chat id and membership
if (!preg_match('/^[a-f0-9]{64}$/', $chatId)) {
    http_response_code(400);
    exit;
}
$chat = $dbh->getChat($chatId);
if (!$chat || ($chat['seller_id'] != $userId && $chat['buyer_id'] != $userId)) {
    http_response_code(403);
    exit;
}

// 2. valid text
if ($text === '' || mb_strlen($text) > 2000) {
    http_response_code(400);
    exit;
}
// 3. save first

try {
    $client = OpenAI::client(OPENAI_API_KEY);
    $result = $client->moderations()->create([
        'model' => 'omni-moderation-latest',
        'input' => $text,
    ]);
    if ($result->results[0]->flagged) {
        http_response_code(422);   // blocked
        exit;
    }
} catch (Throwable $e) {
    error_log('Moderation failed: ' . $e->getMessage());
    http_response_code(503);       // moderation unavailable
    exit;
}

// 4. save, then announce
$messageId = $dbh->saveMessage($chatId, $userId, $text);
$username  = $dbh->getUser($userId)['username'];

// 4. then announce it
$payload = json_encode([
    'id'   => $messageId,
    'uid'  => $userId,
    'user' => $username,
    'text' => $text,
    'ts'   => (int)(microtime(true) * 1000),
], JSON_UNESCAPED_UNICODE);

try {
    $settings = (new ConnectionSettings())
        ->setUsername('php')
        ->setPassword(MQTT_PHP_PASSWORD);
    $mqtt = new MqttClient('127.0.0.1', 1883, 'php-sender-' . uniqid());
    $mqtt->connect($settings);
    $mqtt->publish('chat/chat_' . $chatId, $payload, 0);
    $mqtt->disconnect();
} catch (Throwable $e) {
    error_log('MQTT publish failed: ' . $e->getMessage());
}

http_response_code(200);
?>
