<?php 
    require_once dirname(__DIR__) . '/bootstrap.php';
    $itemId = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
    $item = $itemId ? $dbh->getItem($itemId) : null;

    if ($item === null) {
        http_response_code(404);
    }
    $sellerId = $item['seller_id'];
    $custom_css = 'articolo';
    $contentView = ROOT . '/articolo/articolo_view.php';
    $showNavbar = true;
    require ROOT . '/template/base.php';
?>