    <!-- Oeuvres Start -->

    <div class="container-fluid p-5">
        <div class="mb-5 text-center wow fadeIn" data-wow-delay="0.1s" style="max-width: 700px; margin: auto;">
            <!-- Style amélioré par CHAT GPT le 29/11/26 -->
            <h5 class="section-title shadow-orange p-4 bg-white rounded"><?php echo $titre;?></h5>
            <h3>Découvrez les oeuvres</h3>
            <div class="mx-auto bg-primary rounded" style="height: 4px; width: 80px;"></div>

        </div>

        <!-- Style amélioré par CHAT GPT le 29/11/26 -->
        <div class="cards-2 section-gray">
            <div class="container">
                <div class="row">

                    <?php
                    if (!empty($oeuvres) && is_array($oeuvres))
                    {
                        foreach ($oeuvres as $ovr) {

                            echo '<div class="col-md-4">
                                <div class="card card-blog">

                                    <div class="card-image">
                                        <a href="https://obiwan.univ-brest.fr/~e21811674/index.php/oeuvre/afficher/' . $ovr["ovr_code"] . '">
                                            <img class="img img-raised" src="' . base_url() . '/bootstrap/img/' . $ovr["ovr_img"] . '" alt="' . $ovr["ovr_img"] . '">
                                        </a>
                                    </div>

                                    <div class="table">
                                        <div class="auteurs text-danger" 
                                        <strong>' . $ovr["exposants"] . '</strong>' .'
                                        </div>';

                            echo '<a href="https://obiwan.univ-brest.fr/~e21811674/index.php/oeuvre/afficher/' . $ovr["ovr_code"] . '">
                                    <h4 class="card-caption">' . $ovr["ovr_intitule"] . '</h4>
                                </a>';

                            echo '<p class="card-description">' . $ovr["langues"] . '</p>

                                    </div>
                                </div>
                            </div>';
                        }
                    } 
                    else {
                        echo "Aucune oeuvre pour l'instant !";
                    }
                    ?>

                </div>
            </div>
        </div>
    </div>

    <!-- Oeuvres End -->