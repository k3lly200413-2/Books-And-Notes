<h2>Le mie chat</h2>
<ul class="list-unstyled">
<?php foreach ($chats as $c): ?>
  <li>
    <a class="chat-item" href="<?= BASE_URL ?>/chat.php?id=<?= urlencode($c['id']) ?>">
      <img src="<?= imageUrl($c['image'], 'default-item.webp') ?>" alt="<?= htmlspecialchars($c['title']) ?>">
      <div class="chat-text">
        <p class="chat-title"><?= htmlspecialchars($c['title'] . ' – ' . $c['other_user']) ?></p>
        <p class="chat-last"><?= htmlspecialchars(mb_strimwidth($c['last_message'] ?? '', 0, 60, '…')) ?></p>
      </div>
    </a>
  </li>
<?php endforeach; ?>
<?php if (!$chats): ?><li>Nessuna chat</li><?php endif; ?>
</ul>