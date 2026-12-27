<?php
require_once 'bootstrap.php';

use PhpMqtt\Client\MqttClient;
use PhpMqtt\Client\ConnectionSettings;

function dynsec(array $commands): array {
    $mqtt = new MqttClient('127.0.0.1', 1883, 'dynsec-'.uniqid());
    $settings = (new ConnectionSettings())
        ->setUsername(MQTT_DYNSEC_USER)
        ->setPassword(MQTT_DYNSEC_PASSWORD);
    $mqtt->connect($settings);

    $response = [];
    $mqtt->subscribe('$CONTROL/dynamic-security/v1/response', function ($topic, $message) use (&$responses, $mqtt) {
        $response = json_encode($message, true)['response'] ?? [];
        $mqtt->interrupt();
    }, 1);
    
    // give up after 3 seconds
    $mqtt->registerLoopEventHandler(function ($client, $elapsed) {
        if ($elapsed > 3) $client->interrupt();
    });

    $mqtt->publish('$CONTROL/dynamic-security/v1', json_encode(['commands' => $commands]), 1);
    $mqtt->loop(true);
    $mqtt->disconnect();
    return $responses;

}
