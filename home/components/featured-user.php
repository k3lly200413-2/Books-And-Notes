<?php
// $bestSeller is set by the loop in index.php
$image          = imageUrl($featured_user['image']);
$rating         = number_format($featured_user['rating'], 1);
$notes_category = htmlspecialchars($featured_user['category']);
$username       = htmlspecialchars($featured_user['username']);
?>



<div class="user-wrapper">
    <div class="featured-user">
        <div class="UserPFP">
            <a href="<?= BASE_URL ?>/account/profilo-pubblico.php?id=<?= (int)$featured_user['id'] ?>">
            <img src="<?= htmlspecialchars($image, ENT_QUOTES, 'UTF-8') ?>" alt="<?= $username ?>">
            </a>
        </div>
        <div class="user-stats">
            <p><b>Username:</b> <?= $username   ?></p>
            <p><b>Rating:</b> <?= $rating ?></p>
            <p><b>Notes Category:</b> <?= $notes_category ?></p>
            <button type="button" class="follow-button" aria-label="follow">
                Follow
            </button>
        </div>
    </div>
</div>