    <?php
        require_once __DIR__ . '/bootstrap.php';  

        $pageTitle = "Books & Notes - Home";
        $carouselImages = $dbh->getCarouselImages(3);
        $sections = [
            "Top Rated" => $dbh->getTopRatedItems(10),
            "New Releases" => $dbh->getLatestItems(10)
            //"Casual Selection" =>$dbh->getCasualItems(10),
            ];
        $featuredUsers = $dbh->getFeaturedUsers(3);

        $showNavbar = true;  //utile solo se in alcune pagine non serve
        $custom_css = ['card','home'];

        $contentView = ROOT . '/home/home_view.php';
        require ROOT . '/template/base.php';
    ?>