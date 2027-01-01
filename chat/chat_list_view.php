<h2>Le mie chat</h2>
<ul>
<?php foreach ($chats as $c): ?>
    <a href="<?= BASE_URL ?>/chat.php?id=<?= urlencode($c['id']) ?>">
      <div class="row menu-item">
        <div class="col">
          <img src="<?= imageUrl($dbh->getItem(($dbh->getChat($c['id'])['idOggetto']))['images'], 'default-item.webp') ?>" alt="<?= htmlspecialchars($c['title']) ?>">
        </div>
        <div class="col">
          <div class="row"><p><?= htmlspecialchars($c['title'] . ' – ' . $c['other_user']) ?></p></div>
          <div class="row"><p><?= htmlspecialchars($c['last_message'] ?? '') ?></p></div>
        </div>
      </div>
    </a>
<?php endforeach; ?>
<?php if (!$chats): ?><li>Nessuna chat</li><?php endif; ?>
</ul>