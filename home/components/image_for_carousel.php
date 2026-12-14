<?php
// $img is the current item from the foreach in home.php, $i is its index
$src = htmlspecialchars($img);
$alt = htmlspecialchars($img);
?>
<div class="carousel-item <?= $i === 0 ? 'active' : '' ?>">
    <img class="d-block w-100" src="<?= $src ?>" alt="<?= $alt ?>">
</div>