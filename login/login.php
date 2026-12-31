<?php
require_once dirname(__DIR__) . '/bootstrap.php';

//verifica se l'utente è già loggato, nel caso non richiede nuovamente l'accesso
if (isLoggedIn() == True){
    header('Location: ' . BASE_URL . '/index.php');
    exit;
}

$error = '';
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST'){
    $email = strtolower(trim($_POST['email'] ?? ''));
    $password = $_POST['password'] ?? '';

    $user = $dbh->checkLogin($email, $password);

    if ($user){
        session_regenerate_id(true);
        $_SESSION['idutente'] = (int)$user['idutente'];
        $_SESSION['username'] = $user['username'];
        require ROOT . '/setupMQTTUser.php';
        header('Location: ' . BASE_URL . '/account/account.php');
        exit;
    } else {
        $error = "email o password non corretti";
    }
}

$pageTitle   = "Books & Notes - Accedi";
$showNavbar  = false;
$contentView = ROOT . '/login/login-view.php';
$custom_css  = "account";
require ROOT . '/template/base.php';
?>
