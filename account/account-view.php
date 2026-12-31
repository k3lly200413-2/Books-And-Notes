<div class="container w-100">
    <div class="row">
        <div class="col sub-nav">
            <p><a href="<?= BASE_URL ?>/index.php">Home</a> > Account</p>
            <h2>[ Gestisci Account ]</h2>
            <p>Gestisci i tuoi dati personali e preferenze.</p>
        </div>
    </div>
    <div class="row">
        <div class="col text-center profile">
            <img src="<?= htmlspecialchars($profileImage, ENT_QUOTES, 'UTF-8') ?>" alt="pfp">
            <h3> <?= htmlspecialchars($user['username'], ENT_QUOTES, 'UTF-8')?></h3>
            <p><?= htmlspecialchars($user['email'], ENT_QUOTES, 'UTF-8')?></p>
        </div>
    </div>
    <div class="row menu-item">
        <div class="col"><a href="#Notifiche">Notifiche</a></div>
    </div>
    <div class="row menu-item">
        <div class="col"><a href="<?= BASE_URL ?>/account/ordini_e_acquisti/ordini_e_acquisti.php">Ordini e Acquisti</a></div>
    </div>
    <div class="row menu-item">
        <div class="col"><a href="<?= BASE_URL ?>/account/oggetti_caricati/oggetti_caricati.php">Oggetti caricati</a></div>
    </div>
    <div class="row menu-item">
        <div class="col"><a href="<?= BASE_URL ?>/account/modifica_account/dati-personali.php">Informazioni Personali</a></div>
    </div>
    <div class="row menu-item logout">
        <div class="col"><a href="<?= BASE_URL ?>/login/logout.php"> Esci / Logout</a></div>
    </div>
</div>