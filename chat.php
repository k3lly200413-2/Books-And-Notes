<?php 
    require_once 'bootstrap.php';
    if (isset($_GET['id'])){
        $chatId = $_GET['id'];
    }
    else{
        // chat id does not exist
        http_response_code(404);
    }

    $vendorId = $_POST['vendorId'];
    $itemId = $_POST['itemId'];

    $custom_css = "chat";
    $contentView = ROOT . '/chat/chat_view.php';
    $showNavbar = true;
    require ROOT . '/template/base.php';

?>
