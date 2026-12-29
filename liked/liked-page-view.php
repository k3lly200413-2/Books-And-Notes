<div class="home-section">
    <?php if (count($items) === 0): ?>
        <h2>Non hai ancora articoli nei preferiti.</h2>
    <?php else: ?>
        <div class="noscroll">
            <?php foreach ($items as $book): ?>
                <?php include ROOT . '/home/components/card.php'; ?>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>