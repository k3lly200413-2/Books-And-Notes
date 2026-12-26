<?php
require_once 'bootstrap.php';
requireLogin();

$chats = $dbh->getUserChats($_SESSION['idutente']);

$custom_css = "chat";
$contentView = ROOT . '/chat/chat_list_view.php';
$showNavbar = true;
require ROOT . '/template/base.php';