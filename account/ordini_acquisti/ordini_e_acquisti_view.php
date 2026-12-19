<?php
$showDetails = true;
?>

<div class="container">
    <div class="row">
        <div class="col sub-nav">
            <!-- Ci sarà di sicuro un modo per usare quei folder tree al posto di farlo manualmente ma per ora va bene così -->
            <p><a href="<?= BASE_URL ?>/index.php">Home</a> > <a href="<?= BASE_URL ?>/account/account.php">Account</a> > Ordini e Acquisti</p>
            <h2>[ NOME DI ACCOUNT ]</h2>
            <p>Gestisci i tuoi Ordini e Acquisti.</p>
        </div>
    </div>
    <?php foreach ($orderDetails as $order): ?>
        <?php include __DIR__ . '/carta_ord_acq.php'; ?>
    <?php endforeach; ?>
</div>