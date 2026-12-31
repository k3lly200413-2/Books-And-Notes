<?php /* expects: $orderCount, $total */ ?>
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

        <form method="post" action="<?= BASE_URL ?>/cart/checkout.php">
            <div class="form-group">
                <label for="indirizzo">Indirizzo di spedizione</label>
                <input type="text" class="form-control" id="indirizzo" name="indirizzo"
                       maxlength="200" required>
            </div>
            <button type="submit" class="btn btn-primary btn-block">Procedi all'ordine</button>
        </form>
    </div>
</div>