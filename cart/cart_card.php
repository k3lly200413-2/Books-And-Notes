<?php
/* expects: $order (date, totale, address, orderNumber, title, usernameVendor)
   optional: image, itemId */
$title          = htmlspecialchars($single_order['title']);
$usernameVendor = htmlspecialchars($single_order['usernameVendor']);
$date           = htmlspecialchars($single_order['date']);
$address        = htmlspecialchars($single_order['address']);
$orderNumber    = (int)$single_order['orderNumber'];
$totale         = number_format((float)$single_order['totale'], 2, ',', '.');
$image          = BASE_URL . '/' . ltrim($single_order['image'] ?? 'img/a2b17204-7a8b-4319-88c1-497ffad67192.webp', '/');
?>
<div class="main-order card mb-3">
    <div class="card-body">
        <div class="row">
            <div class="col-4 col-md-3">
                <img class="img-fluid rounded" src="<?= htmlspecialchars($image) ?>" alt="<?= $title ?>">
            </div>

            <div class="col-8 col-md-9 d-flex flex-column">
                <div class="d-flex justify-content-between">
                    <h5 class="card-title mb-1 mr-2"><?= $title ?></h5>
                    <strong class="text-nowrap"><?= $totale ?> €</strong>
                </div>

                <p class="medium mb-1">Venditore: <?= $usernameVendor ?></p>
                <p class="text-muted medium mb-2">
                    Ordine #<?= $orderNumber ?> · <?= $date ?><br>
                    <?= $address ?>
                </p>

                <div class="mt-auto">
                    <!-- placeholder: remove will use the real item id once the data comes from the DB -->
                    <form method="post" action="<?= BASE_URL ?>/cart/cart-action.php" class="m-0">
                        <input type="hidden" name="action" value="remove">
                        <input type="hidden" name="oggetto" value="<?= (int)($single_order['itemId'] ?? 0) ?>">
                        <button type="submit" class="follow-button btn btn-sm btn-outline-danger">Rimuovi</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>