    <!-- Presentation Start -->
    <div class="container-fluid p-5">

        <div class="cards-2">
            <div class="container">
                <!-- Style amélioré par CHAT GPT le 29/11/26 -->
                <div class="row justify-content-center shadow p-4 bg-white rounded">
                    <div class="col-lg-9 mx-auto">
                        <h5 class="section-title"><?php echo esc($titre);?></h5>
                        <br />
                <?php
                    if (isset($oeuvre)){
                        echo '<img style="max-width: 100%; max-height: 400px; height: auto;" src="'; 
                            echo base_url() . '/bootstrap/img/'. $oeuvre->ovr_img . '" alt="'. $oeuvre->ovr_img . '">'; 
                        echo '<br \>';
                        echo '<h1>' . $oeuvre->ovr_intitule . '</h1>';
                        echo '<br \>';
                        echo '<p>' . $oeuvre->ovr_txt . '</p>';
                        echo '<p>Date de création : ' . $oeuvre->ovr_date . '</p>';
                        echo '<br \>';

                        if (! empty($exposants) && is_array($exposants))
                        {
                            echo '<ul>'; 

                            foreach ($exposants as $exp){
                                echo '<li><b class="me-3"><a href="https://obiwan.univ-brest.fr/~e21811674/index.php/exposant/afficher/' 
                                . $exp['exp_code']  . '">' 
                                . $exp['nom'] . '</a></b></li>   ';
                            }
                            echo '</ul>'; 
                        } else{
                            echo 'Aucun exposant connu'; 
                        }
                    }
                    else {
                        echo ("Aucune oeuvre Connue !");
                    }
                ?>
                    </div>
                </div>
            </div>

            <!-- Bouton retour amélioré par CHAT GPT le 29/11/26 -->
            <div class="d-flex justify-content-center my-4">
                <a href="https://obiwan.univ-brest.fr/~e21811674/index.php/oeuvre/afficher">
                    <button class="btn btn-outline-orange" type="button">
                        <i class="bi bi-arrow-left"></i> Retour
                    </button>
                </a>
            </div> 
        </div>

    </div>
   <!-- End Presentation -->