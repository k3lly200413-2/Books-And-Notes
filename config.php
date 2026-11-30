<?php
// the folder this file lives in = the project root
define('ROOT', __DIR__);
define('BASE_URL', '');

// helper so pages don't repeat paths
function icon($name) {
    include ROOT . "/home/$name.php";
}?>