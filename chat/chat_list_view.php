<h2>Le mie chat</h2>
<ul class="list-unstyled">
<?php foreach ($chats as $c): ?>
  <li>
    <a href="<?= BASE_URL ?>/chat.php?id=<?= urlencode($c['id']) ?>">
      <div class="row menu-item">
        <div class="col">
          <img src="<?= imageUrl($c['image'], 'default-item.webp') ?>" alt="<?= htmlspecialchars($c['title']) ?>">
        </div>
        <div class="col">
          <div class="row"><p><?= htmlspecialchars($c['title'] . ' – ' . $c['other_user']) ?></p></div>
          <div class="row"><p><?= htmlspecialchars(mb_strimwidth($c['last_message'] ?? '', 0, 60, '…')) ?></p></div>
        </div>
      </div>
    </a>
  </li>
<?php endforeach; ?>
<?php if (!$chats): ?><li>Nessuna chat</li><?php endif; ?>
</ul>