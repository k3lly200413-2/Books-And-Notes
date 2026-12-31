<?php
include_once 'bootstrap.php';
include_once 'dyn_sec.php';

$id_mqtt = 'user_' . $_SESSION['idutente'];
$pwd_mqtt = generatePassword(16);

$_SESSION['id_mqtt'] = $id_mqtt;

// Create the client
$createResult = dynsec([
    [
        'command' => 'createClient',
        'username' => $id_mqtt,
        'password' => $pwd_mqtt
    ]
]);

error_log("MQTT createClient ($id_mqtt): " . json_encode($createResult));

// Set its password
$passwordResult = dynsec([
    [
        'command' => 'setClientPassword',
        'username' => $id_mqtt,
        'password' => $pwd_mqtt
    ]
]);

error_log("MQTT setClientPassword ($id_mqtt): " . json_encode($passwordResult));

if (empty($passwordResult) || isset($passwordResult[0]['error'])) {
    error_log("MQTT setup failed for $id_mqtt");
    unset($_SESSION['pwd_mqtt']);
} else {
    $_SESSION['pwd_mqtt'] = $pwd_mqtt;
}