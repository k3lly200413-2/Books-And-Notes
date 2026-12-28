<?php
require_once 'bootstrap.php';
require_once 'mosquitto/vendor/autoload.php';

use PhpMqtt\Client\MqttClient;
use PhpMqtt\Client\ConnectionSettings;

function dynsec(array $commands): array {
    $mqtt = new MqttClient('127.0.0.1', 1883, 'dynsec-'.uniqid());
    $settings = (new ConnectionSettings())
        ->setUsername(MQTT_DYNSEC_USER)
        ->setPassword(MQTT_DYNSEC_PASSWORD);
    
    // var_dump(MQTT_DYNSEC_USER, strlen(MQTT_DYNSEC_PASSWORD)); exit;
    $mqtt->connect($settings);

    $responses = [];
    $mqtt->subscribe('$CONTROL/dynamic-security/v1/response', function ($topic, $message) use (&$responses, $mqtt) {
        $responses = json_decode($message, true)['responses'] ?? [];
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
