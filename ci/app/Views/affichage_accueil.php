  <!-- Presentation Start -->
  <div class="container-fluid p-5">

    <?php 
      if(isset($expo)){ // not egale à NULL
        echo '
          <div class="row justify-content-center">
            <div class="col-lg-8 mx-auto">
              <div class="mb-4 wow fadeIn" data-wow-delay="0.2s">
                <h1 class="display-3 mb-0">' . $expo->pres_titre .'</h1>
              </div>
              <p class="mb-4 wow fadeIn" data-wow-delay="0.3s">' .
                $expo->pres_presentation .
              '</p>

                <div class="row mb-4 wow fadeIn" data-wow-delay="0.2s">
                  <div class="col-md-2">
                    <h5 class="section-title">DEBUT</h5>
                </div>
                <div class="col-md-9">
                  <p class="mb-4 wow fadeIn" data-wow-delay="0.3s">' .
                    $expo->pres_date_deb  .
                  '</p>
                </div>
              </div>
                
              <div class="row mb-4 wow fadeIn" data-wow-delay="0.2s">
                <div class="col-md-2">
                  <h5 class="section-title">FIN</h5>
                </div>
                <div class="col-md-9">
                  <p class="mb-4 wow fadeIn" data-wow-delay="0.3s">' .
                    $expo->pres_date_fin  .
                  '</p>
                </div>
              </div>

              <div class="row mb-4 wow fadeIn" data-wow-delay="0.2s">
                <div class="col-md-9">'; 
                  if($expo->jour_restant  < 0){
                    echo '<p class="mb-4 wow fadeIn" data-wow-delay="0.3s">
                          Fin du vernissage depuis : ' . 
                          (-$expo->jour_restant) . ' jours.</p>';
                  }else{
                    echo '<div class="row mb-4 wow fadeIn" data-wow-delay="0.2s">
                            <div class="col-md-2">
                              <h5 class="section-title">' . 
                                $expo->jour_restant . 
                              '</h5>
                            </div>
                            <div class="col-md-9">
                              <p class="mb-4 wow fadeIn" data-wow-delay="0.3s">
                                  jours avant le vernissage.
                              </p>
                            </div>
                          </div>';
                  }
                echo
                '</div>
              </div>  
            </div>      
          </div>
        </div> '; 
      }
      else {
        echo ("Pas d'information sur l'exposition !");
      }
    ?>

    <div class="row mb-4 wow justify-content-center fadeIn" data-wow-delay="0.2s">
      <div class="col-md-8 shadow p-4 bg-white rounded">  
        <h1><?= esc($titre) ?></h1><br />

    <?php
      if (! empty($news) && is_array($news))
      {
        echo '  <table class="table table-condensed">
                  <thead>
                    <tr>
                      <th>Auteur</th>
                      <th>Titre</th>
                      <th>Texte</th>
                      <th>Date</th>
                      <th>Lien</th>
                    </tr>
                  </thead>
                  <tbody>'; 

        foreach ($news as $act)
        {
          echo '<tr>'; 
          echo '<td>' . esc($act['pro_prenom']) . ' ' . esc($act['pro_nom']) . '</td>';
          echo '<td>' . esc($act['act_titre']) . '</td>';
          echo '<td>' . esc($act['act_txt']) . '</td>';
          echo '<td>' . esc($act['act_date']) . '</td>';
          echo '<td><a href="https://obiwan.univ-brest.fr/~e21811674/index.php/actualite/afficher/'. $act['act_id'] . '">Voir</a></td>';
          echo '</tr>'; 
        }

        echo '    </tbody>
                </table>
              </div>'; 
      }
      else {
        echo("<h3>Aucune actualités pour l'instant !</h3>");
      }
      
    ?>

      </div>
    </div>
    
  </div>
  <!-- End Presentation -->
