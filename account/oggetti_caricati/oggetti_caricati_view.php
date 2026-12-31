<div class="container">
    <p><a href="<?= BASE_URL ?>/index.php">Home</a> > <a href="<?= BASE_URL ?>/account/account.php">Account</a> > Oggetti Caricati</p>
    <div class="row">
        <div class="col">
            <img src="<?= BASE_URL ?>/img/default-profile.webp" alt="user pfp">
        </div>
        <div class="col sub-nav">
            <!-- Ci sarà di sicuro un modo per usare quei folder tree al posto di farlo manualmente ma per ora va bene così -->
            <h2>[ NOME DI ACCOUNT ]</h2>
            <p>Gestisci i tuoi Ordini e Acquisti.</p>
        </div>
    </div>
    <?php /*foreach ($orderDetails as $order): ?> 
        <?php include __DIR__ .'/carta_ogg_car.php'; ?>
    <?php endforeach; */?>
</div>