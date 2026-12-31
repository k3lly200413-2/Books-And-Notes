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

// usage: $newpassword = generatePassword(12); // for a 12-char password, upper/lower/numbers.
// functions that use rand() or mt_rand() are not secure according to the PHP manual.

function getRandomBytes($nbBytes = 32)
{
    $strong = true;
    // Function given by php, allows to generate pseudorandom binary bytes, $strong is used to either use or not a strong algo generator.
    // docs: https://www.php.net/manual/en/function.openssl-random-pseudo-bytes.php
    // src of function: https://gist.github.com/zyphlar/7217f566fc83a9633959
    $bytes = openssl_random_pseudo_bytes($nbBytes, $strong);
    if (false !== $bytes && true === $strong) {
        return $bytes;
    }
    else {
        throw new \Exception("Unable to generate secure token from OpenSSL.");
    }
}

function generatePassword($length){
    // /[^a-zA-Z0-9]/ says all but chars from a to z, A to Z, 0 to 9 are replaced with ""
    return substr(preg_replace("/[^a-zA-Z0-9]/", "", base64_encode(getRandomBytes($length+1))),0,$length);
}
