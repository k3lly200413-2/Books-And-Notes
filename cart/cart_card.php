<?php
/* expects: $single_order (itemId, title, image, usernameVendor, quantity, totale) */
$itemId         = (int)$single_order['itemId'];
$title          = htmlspecialchars($single_order['title']);
$usernameVendor = htmlspecialchars($single_order['usernameVendor']);
$quantity       = (int)$single_order['quantity'];
$totale         = number_format((float)$single_order['totale'], 2, ',', '.');
$image          = BASE_URL . '/' . ltrim($single_order['image'], '/');
$itemUrl        = BASE_URL . '/item/item.php?id=' . $itemId;
?>
<div class="main-order card mb-3">
    <div class="card-body">
        <div class="row">
            <div class="col-4 col-md-3">
                <a href="<?= $itemUrl ?>">
                    <img class="img-fluid rounded" src="<?= htmlspecialchars($image) ?>" alt="<?= $title ?>">
                </a>
            </div>

            <div class="col-8 col-md-9 d-flex flex-column">
                <div class="d-flex justify-content-between">
                    <h5 class="card-title mb-1 mr-2">
                        <a class="text-reset" href="<?= $itemUrl ?>"><?= $title ?></a>
                    </h5>
                    <strong class="text-nowrap"><?= $totale ?> €</strong>
                </div>

                <p class="mb-1">Venditore: <?= $usernameVendor ?></p>
                <p class="text-muted mb-2">Quantità: <?= $quantity ?></p>

                <div class="mt-auto">
                    <form method="post" action="<?= BASE_URL ?>/cart-action.php" class="m-0">
                        <input type="hidden" name="return"  value="<?= htmlspecialchars($_SERVER['REQUEST_URI']) ?>">
                        <input type="hidden" name="action"  value="remove">
                        <input type="hidden" name="oggetto" value="<?= $itemId ?>">
                        <button type="submit" class="follow-button btn btn-sm btn-outline-danger">Rimuovi</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>