<?php
$orderNumber = (int)$order['orderNumber'];
$date        = htmlspecialchars($order['date']);
$totale      = number_format((float)$order['totale'], 2, ',', '.');
$address     = htmlspecialchars($order['address']);
$showDetails = $showDetails ?? false;
?>
<div class="card mb-3">
    <div class="main-order card-body">

        <!-- order info -->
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

        <hr>

        <!-- items of this order -->
        <?php foreach ($itemsByOrder[$orderNumber] ?? [] as $it): ?>
            <?php for ($n = 0; $n < (int)$it['quantity']; $n++): ?>
                <div class="media align-items-center mb-2">
                    <img class="mr-3 rounded" width="120"
                        src="<?= htmlspecialchars(BASE_URL . '/' . ltrim($it['image'], '/')) ?>"
                        alt="<?= htmlspecialchars($it['title']) ?>">
                    <div class="media-body">
                        <h5 class="mb-0"><?= htmlspecialchars($it['title']) ?></h5>
                        <?php if ($it['author'] !== ''): ?>
                            <p class="text-muted mb-0"><?= htmlspecialchars($it['author']) ?></p>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endfor; ?>
            <?php if ($showDetails): ?>
                <div class="text-right mt-3">
                    <a class="follow-button btn btn-sm btn-primary"
                     // TODO: UNDEFINED ARRAY KEY
                    href="<?= BASE_URL ?>/articolo.php?id=<?= $it['idarticolo'] ?>">Dettagli</a>
                </div>
            <?php endif; ?>
        <?php endforeach; ?>

    </div>
</div>