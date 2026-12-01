<!-- Presentation Start -->

    <!-- Style amélioré par CHAT GPT le 29/11/26-->
    <section class="container-fluid py-5"> <div class="container">

        <div class="mb-5 text-center wow fadeIn" data-wow-delay="0.1s" style="max-width: 700px; margin: auto;">
            <!-- Style amélioré par CHAT GPT le 29/11/26 -->
            <h5 class="section-title shadow-orange p-4 bg-white rounded"><?php echo $titre;?>s</h5>
            <br \><br \><br \>
            <div class="mx-auto bg-primary rounded" style="height: 4px; width: 80px;"></div>

        </div>

        <br \><br \>

        <?php if (!empty($exposants) && is_array($exposants)){

            echo '<div class="row g-4">'; 

               foreach ($exposants as $exp){

                        $url = base_url() . 'bootstrap/img/' . esc($exp['exp_img']);
                        $lien = base_url() . 'index.php/exposant/afficher/' . esc($exp['exp_code']);
                        $nom = (isset($exp['exp_prenom']) ? $exp['exp_prenom'] . ' ' : '') . $exp['exp_nom'];

                    echo '<div class="col-12 col-sm-6 col-lg-4">

                        <a href="' .esc($lien) . '" class="exposant-link">

                            <div class="card exposant-card h-100">

                                <img
                                    src="' . esc($url) .'"
                                    class="card-img-top exposant-img"
                                    alt=" ' . esc($nom). ' "
                                    loading="lazy"
                                    decoding="async"
                                    width="400"
                                    height="300"
                                >

                                <div class="card-body text-center">

                                    <h5 class="card-title">
                                    ' . esc($nom) . '
                                    </h5>

                                    <span class="btn btn-outline-primary btn-sm">
                                        Lire plus
                                    </span>

                                </div>

                            </div>

                        </a>

                    </div>'; 
               }

            }else{
                echo '<p class="text-center text-muted">
                            Aucun exposant disponible actuellement.
                        </p>'; 
            } ?>
        </div>

    </div>
    <!-- Affichage amélioré par CHAT GPT -->

    </section> 
    <!-- Presentation End -->