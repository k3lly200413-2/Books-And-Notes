   <div class="navbar d-flex d-md-none">
        <div>
            <a href="<?= BASE_URL ?>/index.php">
                <svg width="20" height="20" viewBox="0 0 512 512">
                    <?php icon('heart', 'home'); ?>
                </svg>
            </a>
        </div>
        <div>
            <a href="<?= BASE_URL ?>/cart/cart-section.php">
                <svg width="38" height="38" viewBox="0 0 58 58">
                    <?php icon('cart','home'); ?>
                </svg>
            </a>
        </div>
        <div>
            <a href="<?= BASE_URL ?>/account/account.php" class="active">
                <img src="<?= BASE_URL ?>/img/default-profile.webp" style="max-width:40; max-height: 40px;">
            </a>
        </div>
    </div>