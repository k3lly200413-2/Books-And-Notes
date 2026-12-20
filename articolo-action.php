<?php
require_once 'bootstrap.php';
$userId = $_SESSION['idutente'];
$itemId = (int)($_POST['oggetto'] ?? 0);

$back = $_POST['return'] ?? '';

header('Location: ' . $back);
exit;
?>
