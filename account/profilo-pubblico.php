<?php
require_once dirname(__DIR__) . '/bootstrap.php';

$idutente = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);

$profile = $idutente ? $dbh->getPublicProfile($idutente) : null;

$items        = [];
$books        = [];
$notes        = [];
$isOwnProfile = false;

if ($profile) {
    $items = $dbh->getItemsBySeller((int)$profile['id']);
    $books = array_filter($items, function ($item) { return $item['type'] === 'libro'; });
    $notes = array_filter($items, function ($item) { return $item['type'] === 'appunti'; });

    $isOwnProfile = isLoggedIn() && (int)$_SESSION['idutente'] === (int)$profile['id'];

    $pageTitle = "Books & Notes - " . htmlspecialchars($profile['username'], ENT_QUOTES, 'UTF-8');
} else {
    http_response_code(404);
    $pageTitle = "Books & Notes - Profilo non trovato";
}

$custom_css  = ['card','profilo'];     
$showNavbar  = true;
$contentView = ROOT . '/account/profilo-pubblico-view.php';
require ROOT . '/template/base.php';
