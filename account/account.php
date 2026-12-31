<?php
require_once dirname(__DIR__) . '/bootstrap.php';
requireLogin();

$user = $dbh->getUser($_SESSION['idutente']);
if (!$user){
    header('Location: ' . BASE_URL . '/login/logout.php');
    exit;
}
$profileImage = imageUrl($user['immagine']);

$pageTitle = "Books & Notes - Account";
$custom_css = 'account';
$contentView = ROOT . '/account/account-view.php';
$showNavbar = true;
require ROOT . '/template/base.php';
?>