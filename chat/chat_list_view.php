<h2>Le mie chat</h2>
<ul class="list-unstyled d-grid gap-3">
<?php foreach ($chats as $c): ?>
  <li>
    <a class="card flex-row align-items-start gap-3 p-3 text-reset text-decoration-none"
       href="<?= BASE_URL ?>/chat.php?id=<?= urlencode($c['id']) ?>">
      <img class="rounded object-fit-cover flex-shrink-0"
           style="width: 160px; height: 220px;"
           src="<?= imageUrl($c['image'], 'default-item.webp') ?>"
           alt="<?= htmlspecialchars($c['title']) ?>">
      <div class="overflow-hidden">
        <h5 class="fw-semibold mb-2"><?= htmlspecialchars($c['title'] . ' – ' . $c['other_user']) ?></h5>
        <p class="mb-0 opacity-75 text-break"><?= htmlspecialchars(mb_strimwidth($c['last_message'] ?? '', 0, 80, '…')) ?></p>
      </div>
    </a>
  </li>
<?php endforeach; ?>
<?php if (!$chats): ?><li>Nessuna chat</li><?php endif; ?>
</ul>