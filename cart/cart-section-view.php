<?php 
$showRemove = true;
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
    <?php foreach ($orderDetails as $order): ?>
        <?php include ROOT.'/account/ordini_acquisti/carta_ord_acq.php'; ?>
    <?php endforeach; ?>
</div>
