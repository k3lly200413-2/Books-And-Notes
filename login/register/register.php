<?php
require_once dirname(__DIR__, 2) . '/bootstrap.php';

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST'){
    $username = trim($_POST['username'] ?? '');
    $nome = trim($_POST['nome'] ?? '');
    $cognome = trim($_POST['cognome'] ?? '');
    $email = strtolower(trim($_POST['email'] ?? ''));
    $password = $_POST['password'] ?? '';
    $confirm = $_POST['password_confirm'] ?? '';

    
    if (!preg_match('/^[A-Za-z0-9_.-]{3,50}$/', $username)) {  //caratteri validi per l'username, compreso fra 3 e 50 caratteri
        $errors[] = "Username non valido";
    }

    if ($nome === '' || mb_strlen($nome) > 45) {
        $errors[] = "Inserisci un nome valido";
    }

    if ($cognome === '' || mb_strlen($cognome) > 45) {
        $errors[] = "Inserisci un cognome valido";
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {  
        $errors[] = "Inserisci un indirizzo email valido";
    }

    if (strlen($password) < 8 || strlen($password) > 72) {
        $errors[] = "La lunghezza della password non è corretta";
    }

    if ($password !== $confirm) {
        $errors[] = "Le password non coincidono";
    }

    if (!$errors){
        if($dbh->usernameExists($username)){
           $errors[]= "username già utilizzato";
        }

        if($dbh->emailExists($email)){
           $errors[]= "email già utilizzata";
        }
    }

    if (!$errors){
        $id = $dbh->registerUser($username, $email, $password, $nome, $cognome);

        if ($id !== false) {
            session_regenerate_id(true);
            $_SESSION['idutente'] = (int)$id;
            $_SESSION['username'] = $username;
            require ROOT.'/setupMQTTUser.php';
            header('Location: ' . BASE_URL . '/index.php');
            exit;
        }
        $errors[] = "Username o email già utilizzati";
    }


}

$pageTitle   = "Books & Notes - Registrati";
$showNavbar  = false;
$contentView = ROOT . '/login/register/register-view.php';
require ROOT . '/template/base.php';

?>