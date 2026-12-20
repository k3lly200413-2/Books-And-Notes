<?php
/* expects: $order (orderNumber, date, totale, address)
   optional flag: $showDetails */
$orderNumber = (int)$order['orderNumber'];
$date        = htmlspecialchars($order['date']);
$totale      = number_format((float)$order['totale'], 2, ',', '.');
$address     = htmlspecialchars($order['address']);
$showDetails = $showDetails ?? false;
?>
<div class="card mb-3">
    <div class="card-body">
        <div class="row">
            <div class="col-6 col-md-3">
                <small class="text-muted text-uppercase d-block">Data ordine</small>
                <?= $date ?>
            </div>
            <div class="col-6 col-md-3">
                <small class="text-muted text-uppercase d-block">Totale</small>
                <?= $totale ?> €
            </div>
            <div class="col-6 col-md-3 mt-3 mt-md-0">
                <small class="text-muted text-uppercase d-block">Invia a</small>
                <?= $address ?>
            </div>
            <div class="col-6 col-md-3 mt-3 mt-md-0">
                <small class="text-muted text-uppercase d-block">Ordine #</small>
                <?= $orderNumber ?>
            </div>
        </div>

        <?php if ($showDetails): ?>
            <div class="text-right mt-3">
                <a class="btn btn-sm btn-primary"
                   href="<?= BASE_URL ?>/account/ordini_acquisti/dettaglio.php?id=<?= $orderNumber ?>">Dettagli</a>
            </div>
        <?php endif; ?>
    </div>
</div>