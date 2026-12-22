<div class="home-section">
    <?php if (count($items) === 0): ?>
        <p>Non hai ancora articoli nei preferiti.</p>
    <?php else: ?>
        <div class="d-flex flex-wrap gap-3">
            <?php foreach ($items as $book): ?>
                <?php include ROOT . '/components/card.php'; ?>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>