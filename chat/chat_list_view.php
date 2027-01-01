<h2>Le mie chat</h2>
<ul>
<?php foreach ($chats as $c): ?>
  <a href="/chat.php?id=<?= urlencode($c['id']) ?>">
    <div class="row menu-item">
      <div class="col">
        <img src="<?= getImage($c['idOggetto']) ?>" alt="<?= $c['title'] ?>">
      </div>
      <div class="col">
        <div class="row">
          <p><?= htmlspecialchars($c['title'] - $c['seller_id']) ?></p>
        </div>
        <div class="row">
          <p><?= getMessages($c['id'], 1)[0] ?></p>
        </div>
      </div>
    </div>
  </a>
<?php endforeach; ?>
<?php if (!$chats): ?><li>Nessuna chat</li><?php endif; ?>
</ul>