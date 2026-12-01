   <!-- Presentation Start -->
    <div class="container-fluid p-5">

        <div class="cards-2">
            <div class="container">
                <!-- Style amélioré par CHAT GPT le 29/11/26 -->
                <div class="row justify-content-center shadow p-4 bg-white rounded">
                    <div class="col-lg-9 mx-auto">
                        <h5 class="section-title"><?php echo $titre;?></h5>
                        <br />
                <?php
                    if (isset($exposant)){
                        echo '<h1>'  . $exposant->exp_prenom . ' ' . $exposant->exp_nom . '</h1>';
                        echo '<br \>';
                        echo  $exposant->exp_biographie;
                        echo '<br \><br \>';

                        if($exposant->exp_url == NULL){
                            echo '<p><b>Pas de site officiel</b> </p>';
                        }else{
                            echo '<p><b><a href="' . $exposant->exp_url . '">Site officiel</a></b> </p>';
                        }
                    }
                    else {
                        echo ("Aucun exposant Connu !");
                    }
                ?>
                    </div>
                </div>
            </div>
        </div>

    </div>
   <!-- End Presentation -->