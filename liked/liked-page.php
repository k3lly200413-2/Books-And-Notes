<?php
require_once dirname(__DIR__) . '/bootstrap.php';

requireLogin();

$custom_css = ['card','home'];                                  // il css che contiene le card
$contentView = ROOT . '/liked/liked-page-view.php';   // adatta al tuo percorso
$showNavbar = true;
$items = $dbh->getLikedItems($_SESSION['idutente']);
require ROOT . '/template/base.php';
?>
