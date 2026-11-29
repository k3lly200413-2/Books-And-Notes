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
                                <p>ORIDNE EFFETTUTATO IL:</p>
                            </div>
                            <div class="col">
                                <p>TOTALE</p>
                            </div>
                            <div class="col">
                                <p>INVIA A </p>
                            </div>
                            <div class="col">
                                <p>ORDINE # <?= $orderNumber ?></p>
                            </div>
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
                            <div class="col">
                                <p></p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row top-part">
                    <div class="col main-order">
                        <div class="row">
                            <div class="col">
                                <img src="<?= BASE_URL ?>\img\a2b17204-7a8b-4319-88c1-497ffad67192.webp" alt="SomeImage" style="max-width: 150px; max-height: 150px">
                            </div>
                            <div class="col pt-3 mt-3">
                                <?= $title ?>
                                <div class="row">
                                    <div class="col pt-3 mt-3">
                                        <?= $usernameVendor ?>
                                    </div>
                                    <div class="col pt-3 mt-3 text-center">
                                        <a href="#Review">
                                            <button type="button" class="review-button" aria-label="review">
                                                Review
                                            </button>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>