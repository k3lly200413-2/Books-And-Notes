<div  class="home-section">
    <h2>Registrati</h2>

    <?php if (!empty($errors)): ?>
        <div>
            <ul>
                <?php foreach ($errors as $errorMessage): ?>
                    <li><?= htmlspecialchars($errorMessage, ENT_QUOTES, 'UTF-8') ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <form method="post" action="">
        <div class="form-group">
            <h5><label for="username">Username</label></h5>
            <input type="text" class="form-control" id="username" name="username" autocomplete="username" required>
        </div>
        <div class="form-group">
            <h5><label for="nome">Nome</label></h5>
            <input type="text" class="form-control" id="nome" name="nome" autocomplete="given-name" required>
        </div>
        <div class="form-group">
            <h5><label for="cognome">Cognome</label></h5>
            <input type="text" class="form-control" id="cognome" name="cognome" autocomplete="family-name" required>
        </div>
        <div class="form-group">
            <h5><label for="email">Email</label></h5>
            <input type="email" class="form-control" id="email" name="email" autocomplete="email" required>
        </div>
        <div class="form-group">
            <h5><label for="password">Password (almeno 8 caratteri)</label></h5>
            <input type="password" class="form-control" id="password" name="password" autocomplete="new-password" minlength="8" required>
        </div>
        <div class="form-group">
            <h5><label for="password_confirm">Conferma password</label></h5>
            <input type="password" class="form-control" id="password_confirm" name="password_confirm" autocomplete="new-password" minlength="8" required>
        </div>
        <button type="submit" class="btn btn-primary btn-block">Crea account</button>
    </form>

    <p class="mt-3">
        Hai gia' un account?
        <a href="<?= BASE_URL ?>/login/login.php">Accedi</a>
    </p>
</div>
