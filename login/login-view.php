<div class="home-section">
<h2> Accedi </h2>
<?php if ($error !== ''): ?>
        <div>
            <?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?>
        </div>
    <?php endif; ?>

    <form method="post" action="">
        <div>
            <h5><label for="email">Email</label></h5>
            <input type="email" class="form-control" id="email" name="email"
                   value="<?= htmlspecialchars($email, ENT_QUOTES, 'UTF-8') ?>"
                   autocomplete="email" required autofocus>
        </div>
        <div class="form-group">
            <h5><label for="password">Password</label></h5>
            <input type="password" class="form-control" id="password" name="password"
                   autocomplete="current-password" required>
        </div>
        <button type="submit" class="btn btn-primary btn-block">Accedi</button>
    </form>

    <p>
        Non hai un account?
        <a href="<?= BASE_URL ?>/login/register/register.php">Registrati</a>
    </p>


</div>