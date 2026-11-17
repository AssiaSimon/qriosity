
    <!-- Oeuvres Start -->

    <div class="container-fluid p-5">
        <div class="mb-5 text-center wow fadeIn" data-wow-delay="0.1s" style="max-width: 700px; margin: auto;">
            <h5 class="section-title shadow-orange p-4 bg-white rounded"><?php echo $titre;?></h5>
            <h3>Découvrez les oeuvres</h3>
            <div class="mx-auto bg-primary rounded" style="height: 4px; width: 80px;"></div>

        </div>

        <div class="cards-2 section-gray">
            <div class="container">
                <div class="row">
                    <?php
                        if (! empty($oeuvres) && is_array($oeuvres))
                        {
                            foreach ($oeuvres as $ovr){
                                echo '<div class="col-md-4">
                                    <div class="card card-blog">
                                        <div class="card-image">'; 
                                            echo '<a href="https://obiwan.univ-brest.fr/~e21811674/index.php/oeuvre/afficher/' . $ovr["ovr_code"] .
                                            '"> <img class="img img-raised" src="'; 
                                            echo base_url() . '/bootstrap/img/'. $ovr["ovr_img"] . '" alt="'. $ovr["ovr_img"] . '"></a>'; 
                                        echo '</div>
                                        <div class="table">
                                            <h6 class="category text-danger">' . $ovr["exposants"] .  '</h6>'; 
                                            echo '<a href="https://obiwan.univ-brest.fr/~e21811674/index.php/oeuvre/afficher/' . $ovr["ovr_code"] . 
                                            '"><h4 class="card-caption">' .
                                                    $ovr["ovr_intitule"] .
                                                '</a></h4>'; 
                                            echo '<p class="card-description">' . $ovr["langues"] .  '</p>
                                        </div>
                                    </div>
                                </div>'; 
                            }
                        } else {
                            echo ("Aucune oeuvre pour l'instant !");
                        }
                    ?>  
                </div>
            </div>
        </div>
    </div>
    <!-- Oeuvres End -->