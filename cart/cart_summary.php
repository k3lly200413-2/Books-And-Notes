<?php /* cart_summary.php expects: $orderCount, $total */ ?>
<div class="card main-order">
    <div class="card-body">
        <h5 class="card-title">Riepilogo</h5>
        <div class="d-flex justify-content-between">
            <span>Articoli (<?= count($order) ?>)</span>
        </div>
        <hr>
        <div class="d-flex justify-content-between font-weight-bold mb-3">
            <span>Totale</span>
            <span><?= number_format($total, 2, ',', '.') ?> €</span>
        </div>
        <a href="<?= BASE_URL ?>/cart/checkout.php" class="btn btn-primary btn-block">Procedi all'ordine</a>
    </div>
</div>