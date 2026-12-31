<div class="container w-100">

<?php if (!$profile): ?>

    <h2>Utente non trovato</h2>
    <p>Il profilo che cerchi non esiste o non è più disponibile.</p>
    <a href="<?= BASE_URL ?>/index.php" class="btn btn-primary">Torna alla home</a>

<?php else: ?>

    <?php $username = htmlspecialchars($profile['username'], ENT_QUOTES, 'UTF-8'); ?>

    <p><a href="<?= BASE_URL ?>/index.php">Home</a> &gt; <?= $username ?></p>

    <?php if ($isOwnProfile): ?>
        <div class="alert alert-info" role="alert">
            Questo è il tuo profilo pubblico, come lo vedono gli altri utenti.
            <a href="<?= $accountUrl ?>">Vai al tuo account</a>
        </div>
    <?php endif; ?>

    <div class="row align-items-center">
        <div class="col-auto">
            <img src="<?= htmlspecialchars(imageUrl($profile['image']), ENT_QUOTES, 'UTF-8') ?>"
                 alt="Foto profilo di <?= $username ?>"
                 class="profile-pic">
        </div>
        <div class="col">
            <h2><?= $username ?></h2>

            <?php if (isLoggedIn() && !$isOwnProfile): ?>
                <button type="button" class="follow-button" aria-label="Segui <?= $username ?>"> Follow </button>
            <?php endif; ?>

            <?php if ((float)$profile['rating'] > 0): ?>
                <p>Valutazione: <?= number_format((float)$profile['rating'], 1) ?> / 5 &#9733;</p>
            <?php endif; ?>

            <?php if (!empty($profile['universita'])): ?>
                <p>
                    <?= htmlspecialchars($profile['universita'], ENT_QUOTES, 'UTF-8') ?>
                    <?php if (!empty($profile['facolta'])): ?>
                        &middot; <?= htmlspecialchars($profile['facolta'], ENT_QUOTES, 'UTF-8') ?>
                    <?php endif; ?>
                </p>
            <?php endif; ?>

            <p><?= (int)$profile['items_count'] ?> oggetti in vendita</p>
        </div>
    </div>

    <?php if (empty($items)): ?>
        <p class="mt-4">Questo utente non ha ancora oggetti in vendita.</p>
    <?php endif; ?>

    <?php if (!empty($books)): ?>
        <section class="board">
            <h2 class="board-title">Libri</h2>
            <div class="scroll">
                <?php foreach ($books as $book): ?>
                    <?php require ROOT . '/home/components/card.php'; ?>
                <?php endforeach; ?>
            </div>
        </section>
    <?php endif; ?>

    <?php if (!empty($notes)): ?>
        <section class="board">
            <h2 class="board-title">Appunti</h2>
            <div class="scroll">
                <?php foreach ($notes as $book): ?>
                    <?php require ROOT . '/home/components/card.php'; ?>
                <?php endforeach; ?>
            </div>
        </section>
    <?php endif; ?>

<?php endif; ?>

</div>
