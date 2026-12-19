<?php
    require_once $_SERVER['DOCUMENT_ROOT'] . '/config.php';

    // fake data, to be replaced by a DB query later
    $item = [
        'id'          => 1,
        'titolo'      => 'Onyx Storm',
        'autore'      => 'Rebecca Yarros',
        'descrizione' => 'Lorem ipsum dolor sit amet, consectetur adipiscing elit...',
        'prezzo'      => 10.00,
        'old_price'   => 13.00,
        'condizione'  => 'Ottime',
        'venditore'   => 'SomeUsername',
        'images'      => [
            ['src' => '/img/a2b17204-7a8b-4319-88c1-497ffad67192.webp', 'alt' => 'Fronte'],
            ['src' => '/img/f3af7799-f885-4c78-9ed9-ae32960dcb19.webp', 'alt' => 'Retro'],
            ['src' => '/img/text_img_1.svg',   'alt' => 'Foto 3'],
            ['src' => '/img/test_image_2.svg', 'alt' => 'Foto 4'],
            ['src' => '/img/test_image_3.svg', 'alt' => 'Foto 5'],
        ],
    ];

    // test the gallery with 1 to 5 images: item.php?n=1 ... item.php?n=5
    $n = max(1, min(5, (int)($_GET['n'] ?? 5)));
    $item['images'] = array_slice($item['images'], 0, $n);
?>
<?php
    $images = array_slice($item['images'], 0, 5);       // show at most 5
    if (count($images) === 0) {
        $images = [['src' => '/img/placeholder.webp', 'alt' => 'Nessuna immagine']];
    }
    $count = count($images);
?>
<div class="container">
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
            <h2><?= htmlspecialchars($item['titolo']) ?></h2>
            <p><?= htmlspecialchars($item['autore']) ?> · <?= htmlspecialchars($item['condizione']) ?></p>
            <p>
                <span class="new-price"><?= number_format($item['prezzo'], 2, ',', '.') ?> €</span>
                <span class="old-price"><?= number_format($item['old_price'], 2, ',', '.') ?> €</span>
            </p>
            <p><?= htmlspecialchars($item['descrizione']) ?></p>
            <a href="#buy" class="follow-button small mb-2 d-block">Acquista</a>
            <a href="#chat" class="follow-button small d-block">Chiedi info</a>
        </div>
    </div>
</div>