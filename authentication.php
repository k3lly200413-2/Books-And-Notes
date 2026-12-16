<?php

function isLoggedIn(){
    return isset($_SESSION["idutente"]);
}

function requireLogin(){
    if (!isLoggedIn()){
        header('Location: ' . BASE_URL . '/login.php');
        exit;
        }
}

?>