    <!-- Presentation Start -->
    <div class="container-fluid p-5">

        <!-- Style amélioré par CHAT GPT le 29/11/26 -->
        <div class="row justify-content-center shadow p-4 bg-white rounded">
            <div class="col-lg-8 mx-auto">
                <h5 class="section-title"><?php echo $titre;?></h5>
                <br />
        <?php
            if (isset($news)){
                echo '<h1>' . $news->act_titre . '</h1>';
                echo '<br \>';
                echo $news->act_txt;
                echo '<br \><br \>';
                echo '<p><b>' . $news->com_pseudo . '</b>,  ';
                echo  $news->act_date . '</p>';
            }
            else {
                echo ("Pas d'actualité !");
            }
        ?>
            </div>
        </div>

        <br \><br \>

        <!-- Bouton retour amélioré par CHAT GPT -->
        <div class="d-flex justify-content-center my-4">
            <a href="https://obiwan.univ-brest.fr/~e21811674/">
                <button class="btn btn-outline-orange" type="button">
                    <i class="bi bi-arrow-left"></i> Retour
                </button>
            </a>
        </div>

    </div>
   <!-- End Presentation -->