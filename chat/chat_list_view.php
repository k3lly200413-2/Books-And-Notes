<div class="home-section">
  <h2>Le mie chat</h2>
  <ul class="list-unstyled d-grid gap-3">
    <?php foreach ($chats as $c): ?>
      <li>
        
          <div class="row menu-item">
            <div class="col-md-auto">
              <img class="rounded object-fit-cover flex-shrink-0"
                style="max-width: 160px; max-height: 160px;"
                src="<?= imageUrl($c['image'], 'default-item.webp') ?>"
                alt="<?= htmlspecialchars($c['title']) ?>">
            </div>
            <a href="<?= BASE_URL ?>/chat.php?id=<?= urlencode($c['id']) ?>">
            <div class="col">
              <h5 class="fw-semibold mb-2"><?= htmlspecialchars($c['title'] . ' – ' . $c['other_user']) ?></h5>
              <p class="mb-0 opacity-75 text-break"><?= htmlspecialchars(mb_strimwidth($c['last_message'] ?? '', 0, 80, '…')) ?></p>
            </div>
          </div>
        </a>
      </li>
    <?php endforeach; ?>
    <?php if (!$chats): ?><li>Nessuna chat</li><?php endif; ?>
  </ul>
</div>
