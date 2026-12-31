<?php

function isLoggedIn(){
    return isset($_SESSION["idutente"]);
}

function requireLogin(){
    if (!isLoggedIn()){
        header('Location: ' . BASE_URL . '/login/login.php');
        exit;
    }
}

function generateChatId($vendorId, $buyerId, $itemId){
    $raw = $vendorId.":".$buyerId.":".$itemId;
    return hash("sha256", $raw);
}

?>