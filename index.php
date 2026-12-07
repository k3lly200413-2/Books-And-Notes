    <?php
        //per ora carica config e data per tutto il database attraverso bootstrap (la pagina iniziale deve sempre essere questa, si deve inserire in tutte le pagine che possono essere aperte non passando da index, lo faccio passare da bootstrap perché così è già pronto per quando verrà inserito il db)
        require_once __DIR__ . '/bootstrap.php';  
        // require_once("bootstrap.php");

        // Keeping to remember how it works

        // $templateParams["titolo"] = "Blog TW - Home";
        // $templateParams["nome"] = "lista-articoli.php";
        // $templateParams["articolicasuali"] = $dbh->getRandomPosts(2);
        // $templateParams["categorie"] = $dbh->getCategories();
        
        // what I may actually need

        // $templateParams["bestSellers"] = $dbh->getBestSellers();

        $titles = [
            "Best Sellers",
            "New Releases",
            "Test Test",
            "Something new",
        ];

        $bestSeller = [
            [
                'id'        => 1,
                'title'     => 'Onyx Storm',
                'author'    => 'Rebecca Yarros',
                'image'     => './img/a2b17204-7a8b-4319-88c1-497ffad67192.webp',
                'rating'    => 4.4,
                'price'     => 10.00,
                'old_price' => 13.00,
            ],
            [
                'id'     => 2,
                'title'  => 'Fourth Wing',
                'author' => 'Rebecca Yarros',
                'image'  => './img/f3af7799-f885-4c78-9ed9-ae32960dcb19.webp',
                'rating' => 4.6,
                'price'  => 9.50,          // no old_price, so that element is skipped
            ],
        ];

        $carouselImages = [
            [ 'src' => './img/text_img_1.svg', 'alt' => 'Some Image' ],
            [ 'src' => './img/test_image_2.svg', 'alt' => 'Some Other Image' ],
            [ 'src' => './img/test_image_3.svg', 'alt' => 'Some Other Other Image' ],
        ];

        $account = [
            [
                'username' => 'SomeUsername',
                'image'    => './img/default-profile.webp',
                'rating'   => 4.4,
                'category' => 'Some Category',
            ],
            [
                'username' => 'SomeUsername2',
                'image'    => './img/default-profile.webp',
                'rating'   => 3.9,
                'category' => 'Another Category',
            ],
        ];

        require __DIR__ . '/home/home.php';
    ?>