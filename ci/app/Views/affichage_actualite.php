    <!-- Presentation Start -->
    <div class="container-fluid p-5">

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
                echo '<p><b>' . $news->pro_prenom . ' ' . $news->pro_nom . '</b>,  ';
                echo  $news->act_date . '</p>';
            }
            else {
                echo ("Pas d'actualité !");
            }
        ?>
            </div>
        </div>

    </div>
   <!-- End Presentation -->