<?php
$date           = htmlspecialchars($order['date']);
$totale         = number_format($order['totale']);
$address        = htmlspecialchars($order['address']);
$orderNumber    = number_format($order['orderNumber']);
$title          = htmlspecialchars($order['title']);
$usernameVendor = htmlspecialchars($order['usernameVendor']);
?> 
            <div class="row top-part mt-3 ">
                    <div class="col">
                        <div class="row mb-0 pb-0">
                            <div class="col">
                                <p>CARICATO IL:</p>
                            </div>
                            <div class="col">
                                <p>PREZZO</p>
                            </div>
                            <div class="col">
                                <p>CONDIZIONE </p>
                            </div>
                            <!-- <div class="col">
                                <p>ORDINE # <?= $orderNumber ?></p>
                            </div> -->
                        </div>
                        <div class="row">
                            <div class="col">
                                <p><?= $date ?></p>
                            </div>
                            <div class="col">
                                <p><?= $totale ?></p>
                            </div>
                            <div class="col">
                                <p><?= $address ?></p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row top-part">
                    <div class="col main-order">
                        <div class="row">
                            <div class="col">
                                <img src="<?= BASE_URL ?>\img\a2b17204-7a8b-4319-88c1-497ffad67192.webp" alt="SomeImage" style="max-width: 180px; max-height: 180px">
                            </div>
                            <div class="col pt-3 mt-3">
                                <?= $title ?>
                                <div class="row">
                                    <div class="col">
                                        <!-- Description -->
                                        <p class="description pt-3 mt-3">
                                            Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. 
                                            Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat. 
                                            Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur. 
                                            Excepteur sint occaecat cupidatat non proident, sunt in culpa qui officia deserunt mollit anim id est laborum.
                                        </p>
                                    </div>
                                    <div class="col-auto d-flex flex-column justify-content-center">
                                        <a href="#buy" class="follow-button mb-2 text-center" aria-label="Buy">Buy</a>
                                        <a href="#Review" class="follow-button mb-2 text-center" aria-label="Review">Add to cart</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>