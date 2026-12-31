<?php
require_once 'bootstrap.php';
require_once 'mosquitto/vendor/autoload.php';

use PhpMqtt\Client\MqttClient;
use PhpMqtt\Client\ConnectionSettings;


function dynsec(array $commands): array {
    $mqtt = new MqttClient('127.0.0.1', 1883, 'dynsec-' . bin2hex(random_bytes(8)));

    $settings = (new ConnectionSettings())
        ->setUsername(MQTT_DYNSEC_USER)
        ->setPassword(MQTT_DYNSEC_PASSWORD);

    $responses = null;
    $correlationData = bin2hex(random_bytes(16));

    $mqtt->connect($settings);

    $mqtt->subscribe(
        '$CONTROL/dynamic-security/v1/response',
        function ($topic, $message) use (&$responses, $mqtt, $correlationData) {
            $data = json_decode($message, true);

            if (
                !is_array($data) ||
                ($data['correlationData'] ?? null) !== $correlationData
            ) {
                return;
            }

            $responses = $data['responses'] ?? [];
            $mqtt->interrupt();
        },
        1
    );

    $mqtt->registerLoopEventHandler(function ($client, $elapsed) {
        if ($elapsed > 5) {
            $client->interrupt();
        }
    });

    $mqtt->publish(
        '$CONTROL/dynamic-security/v1',
        json_encode([
            'commands' => $commands,
            'correlationData' => $correlationData
        ], JSON_THROW_ON_ERROR),
        1
    );

    $mqtt->loop(true);
    $mqtt->disconnect();

    if ($responses === null) {
        throw new RuntimeException('Dynsec response timeout');
    }

    foreach ($responses as $response) {
        if (isset($response['error'])) {
            throw new RuntimeException(
                'Dynsec command failed: ' . $response['error']
            );
        }
    }

    return $responses;
}

