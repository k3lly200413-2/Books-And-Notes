<?php
include_once 'bootstrap.php';
include_once 'dyn_sec.php';

$id_mqtt= 'user_' . $_SESSION['idutente'];
$pwd_mqtt    = generatePassword(16);
$_SESSION['id_mqtt']    = $id_mqtt;

// if user is already created then this will give an error, but we will ignore it
$r = dynsec([['command' => 'createClient', 'username' => $id_mqtt, 'password' => $pwd_mqtt]]);

// on the other hand if we have an error here that means that there is a real problem, if try to set a password but there already is a password set then it just overrides it
$r = dynsec([['command' => 'setClientPassword', 'username' => $id_mqtt, 'password' => $pwd_mqtt]]);

if (empty($r) || isset($r[0]['error'])) {
    error_log('dynsec: ' . $r[0]['error']);
}
else {
    $_SESSION['pwd_mqtt']   = $pwd_mqtt;
}
