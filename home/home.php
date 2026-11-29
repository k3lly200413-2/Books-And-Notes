<?php require_once $_SERVER['DOCUMENT_ROOT'] . '/config.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>

    <!-- CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">

    <link rel="stylesheet" href="<?=BASE_URL?>/style.css">

    <!-- jQuery -->
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <?php require ROOT.'/home/header.php' ?>

    <!-- carousel for images -->
    <div id="carouselExampleSlidesOnly" class="carousel slide" data-ride="carousel">
        <div class="carousel-inner">
            <?php foreach ($carouselImages as $i => $img): ?>
                <?php include 'image_for_carousel.php'; ?>
            <?php endforeach; ?>
        </div>
    </div>


    <?php foreach($titles as $title): ?>
        <section style="max-width: 1200px; display: flex; margin: 0 auto; flex-direction: column;">
            <h2><?php echo($title); ?></h2>
            <div class="scroll">
                <?php foreach ($bestSeller as $book): ?>
                    <?php include 'card.php'; ?>
                <?php endforeach; ?>
            </div>
        </section>
    <?php endforeach; ?>

    <section style="max-width: 1200px; display: flex; margin: 0 auto; flex-direction: column;">
        <h2>Featured Users</h2>
        <div class="scroll">
            <?php foreach ($account as $f_u => $featured_user): ?>
                <?php include 'featured-user.php'; ?>
            <?php endforeach; ?>
        </div>
    </section>

    <?php require ROOT.'/home/navbar.php' ?>
    
    <!-- Footer -->
    <?php require ROOT.'/home/footer.php' ?>
    <!-- Footer -->
</body>
</html>