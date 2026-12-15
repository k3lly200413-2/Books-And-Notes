    <!-- carousel for images -->
    <div id="carouselExampleSlidesOnly" class="carousel slide" data-ride="carousel">
        <div class="carousel-inner">
            <?php foreach ($carouselImages as $i => $img): ?>
                <?php require ROOT . '/home/components/image_for_carousel.php'; ?>        <!-- //ha senso averle in un altro file o è meglio sposatre tutto qua? -->
            <?php endforeach; ?>
        </div>
    </div>


    <?php foreach($sections as $title => $books): ?>
        <section class = "home-section">
            <h2><?php echo htmlspecialchars($title) ?></h2>
            <div class="scroll">
                <?php foreach ($books as $book): ?>
                    <?php require ROOT . '/home/components/card.php'; ?>
                <?php endforeach; ?>
            </div>
        </section>
    <?php endforeach; ?>

    <section class="home-section">
        <h2>Featured Users</h2>
        <div class="scroll">
            <?php foreach ($featuredUsers as $featured_user): ?>
                <?php require ROOT . '/home/components/featured-user.php'; ?>
            <?php endforeach; ?>
        </div>
    </section>

