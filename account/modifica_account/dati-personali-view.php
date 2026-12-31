<div class="w-100">
    <div>
        <p><a href="<?= BASE_URL ?>/index.php">Home</a> > <a href="<?= BASE_URL ?>/account/account.php">Account</a> > Dati Personali</p>
        <h2>Dati Personali</h2>
    </div>

    <?php if (!empty($error)): ?>
    <div class="alert alert-danger" role="alert">
        <?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?>
    </div>
    <?php endif; ?>

    <form method="POST" action="">
        <div>
            <label for="username">Username:</label>
            <input type="text" class="form-control" id="username" name="username" value="<?= htmlspecialchars($user['username'], ENT_QUOTES, 'UTF-8') ?>"> 
        </div>
        <div>
            <label for="nome">Nome:</label>
            <input type="text" class="form-control" id="nome" name="nome" value="<?= htmlspecialchars($user['nome'], ENT_QUOTES, 'UTF-8') ?>"> 
        </div>
        <div>
            <label for="cognome">Cognome:</label>
            <input type="text" class="form-control" id="cognome" name="cognome" value="<?= htmlspecialchars($user['cognome'], ENT_QUOTES, 'UTF-8') ?>"> 
        </div>
        <div>
            <label for="universita">Universita:</label>
            <input type="text" class="form-control" id="universita" name="universita" value="<?= htmlspecialchars($user['universita'], ENT_QUOTES, 'UTF-8') ?>"> 
        </div>
        <div>
            <label for="facolta">Facolta:</label>
            <input type="text" class="form-control" id="facolta" name="facolta" value="<?= htmlspecialchars($user['facolta'], ENT_QUOTES, 'UTF-8') ?>"> 
        </div>
        <div>
            <label for="annno">Anno:</label>
            <input type="text" class="form-control" id="anno" name="anno" value="<?= htmlspecialchars($user['anno'], ENT_QUOTES, 'UTF-8') ?>"> 
        </div>
        
        <div class="d-flex">
            <button type="submit" class="btn btn-primary flex-fill mr-2 mt-2">Salva</button> 
            <a href="<?= BASE_URL ?>/account.php" class="btn btn-secondary flex-fill mt-2">Annulla</a>
        </div>
    </form>
</div>
