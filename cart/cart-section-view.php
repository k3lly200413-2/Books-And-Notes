<?php 
$showRemove = true;
$total= 0;
?>
<div class="container">
    <div class="row">
        <div class="col sub-nav">
            <!-- Ci sarà di sicuro un modo per usare quei folder tree al posto di farlo manualmente ma per ora va bene così -->
            <p><a href="<?= BASE_URL ?>/index.php">Home</a> > Carrello </p>
            <h2>Carrello</h2>
            <p>Gestisci il tuo carrello.</p>
        </div>
    </div>
    <div class="row">
        <div class="col-12 col-lg-8">
            <?php foreach ($order as $single_order): ?>
                <?php include ROOT . '/cart/cart_card.php'; 
                $total += $single_order['totale'];
                ?>
            <?php endforeach; ?>
        </div>

        <div class="col-12 col-lg-4">
            <div class="sticky-summary">
                <?php require ROOT . '/cart/cart_summary.php'; ?>
            </div>
        </div>
    </div>
</div>
