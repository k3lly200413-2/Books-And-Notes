<?php 
require_once dirname(__DIR__, 2) . '/bootstrap.php';

requireLogin();

$idutente = $_SESSION['idutente'];
$user = $dbh->getUser($_SESSION['idutente']);

if(!$user){
    header('Location: ' . BASE_URL . '/login.php');
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST'){
    $username = trim($_POST['username'] ?? '');
    $nome = trim($_POST['nome'] ?? '');
    $cognome = trim($_POST['cognome'] ?? '');
    $universita = trim($_POST['universita'] ?? '');
    $facolta = trim($_POST['facolta'] ?? '');
    $anno = filter_var($_POST['anno'] ?? null, FILTER_VALIDATE_INT);

    
    if (!preg_match('/^[A-Za-z0-9_.-]{3,50}$/', $username)) {
    $error = "Username non valido.";
    } 

    elseif ($nome === '' || $cognome === '' || $universita === '' || $facolta === '' ||
        $anno === false || $anno === null || $anno < 1) {
            $error = "Ricontrolla i dati inseriti";
        } else {
            $dbh->updateUser($idutente, $username, $nome, $cognome, $universita, $facolta, $anno);
            $_SESSION['username'] = $username;
            header('Location: ' . BASE_URL . '/account.php');
            exit;
            }
}

$pageTitle = "Modifica dati";
$custom_css = 'dati-personali';
$showNavbar = true;
$contentView = ROOT . '/account/modifica_account/dati-personali-view.php';
require ROOT . '/template/base.php';
?>