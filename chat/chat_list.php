<?php
require_once dirname(__DIR__) . '/bootstrap.php';
requireLogin();

$chats = $dbh->getUserChats($_SESSION['idutente']);


$custom_css = "account";
$contentView = ROOT . '/chat/chat_list_view.php';
$showNavbar = true;
require ROOT . '/template/base.php';