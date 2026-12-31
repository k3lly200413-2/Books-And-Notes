<?php
// $item arriva da item.php tramite $dbh->getItem() ed è null se l'articolo non esiste
if ($item === null) {
    echo '<div class="container"><p>Articolo non trovato.</p></div>';
    return;
}

// nel DB c'è una sola immagine per oggetto; il ciclo resta pronto per averne di più
$images = [];
foreach ($item['images'] as $i => $src) {
    $images[] = ['src' => '/' . ltrim($src, '/'), 'alt' => $item['title'] . ' - foto ' . ($i + 1)];
}
if (count($images) === 0) {
    $images = [['src' => '/img/placeholder.webp', 'alt' => 'Nessuna immagine']];
}
$images = array_slice($images, 0, 5);   // al massimo 5
$count = count($images);
?>
<div class="container">
    <p><a href="<?= BASE_URL ?>/index.php">Home</a> > Articolo</p>
    <div class="row">
        <div class="col-lg-8 mb-3">
            <div class="gallery gallery--<?= $count ?>">
                <?php foreach ($images as $img): ?>
                    <div class="gallery__item">
                        <img src="<?= htmlspecialchars(BASE_URL . $img['src']) ?>"
                            alt="<?= htmlspecialchars($img['alt']) ?>">
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
        <div class="col-lg-4">
            <h2><?= htmlspecialchars($item['title']) ?></h2>
            <p>
                <?= htmlspecialchars($item['author']) ?>
                <?php if (!empty($item['condizione'])): ?>
                    · <?= htmlspecialchars($item['condizione']) ?>
                <?php endif; ?>
            </p>
            <p>
                <?php if ($item['new_price'] !== null): ?>
                    <span class="new-price"><?= number_format($item['new_price'], 2, ',', '.') ?> €</span>
                    <span class="old-price"><?= number_format($item['price'], 2, ',', '.') ?> €</span>
                <?php else: ?>
                    <span class="new-price"><?= number_format($item['price'], 2, ',', '.') ?> €</span>
                <?php endif; ?>
            </p>
            <p><?= nl2br(htmlspecialchars($item['description'])) ?></p>
            <?php if ($item['available']): ?>
                <form method="post" action="<?= BASE_URL ?>/cart/cart-action.php">
                    <input type="hidden" name="return" value="<?= htmlspecialchars($_SERVER['REQUEST_URI']) ?>">
                    <input type="hidden" name="action" value="add">
                    <input type="hidden" name="oggetto" value="<?= $itemId ?>">
                    <button class="follow-button small mb-2 d-block" type="submit" aria-label="Buy">
                        Acquista
                    </button>
                </form>
                <?php if (!isLoggedIn() || $sellerId != $_SESSION['idutente']): ?>
                    <form method="post" action="<?= BASE_URL ?>/open_chat.php">
                        <input type="hidden" name="itemId" value="<?= (int)$itemId ?>">
                        <button class="follow-button small mb-2 d-block" type="submit" aria-label="Ask For Info">
                            Chiedi Info
                        </button>
                    </form>
                <?php endif; ?>
                <!-- <a href="#buy" class="follow-button small mb-2 d-block">Acquista</a> -->
            <?php else: ?>
                <p><em>Non più disponibile</em></p>
            <?php endif; ?>
        </div>
    </div>
</div>