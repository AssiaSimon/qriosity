    <!-- Presentation Start -->
    <div class="container-fluid p-5">

        <div class="cards-2">
            <div class="container">
                <div class="row justify-content-center shadow p-4 bg-white rounded">
                    <div class="col-lg-9 mx-auto">
                        <h5 class="section-title"><?php echo $titre;?></h5>
                        <br />
                <?php
                    if (isset($oeuvre)){
                        echo '<img style="max-height: 400px; max-widht: 400px;" src="'; 
                            echo base_url() . '/bootstrap/img/'. $oeuvre->ovr_img . '" alt="'. $oeuvre->ovr_img . '">'; 
                        echo '<br \>';
                        echo '<h1>' . $oeuvre->ovr_intitule . '</h1>';
                        echo '<br \>';
                        echo $oeuvre->ovr_txt;
                        echo '<br \><br \>';
                        echo '<p><b><a href="">' . $oeuvre->exposants . '</a></b> </p>';
                    }
                    else {
                        echo ("Aucune oeuvre Connue !");
                    }
                ?>
                    </div>
                </div>
            </div>
        </div>

    </div>
   <!-- End Presentation -->