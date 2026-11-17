  <!-- Presentation Start -->
  <div class="container-fluid p-5">
<?php 
  if(isset($expo)){ // not egale à NULL
    echo '
      <div class="row justify-content-center shadow p-4 bg-white rounded">
        <div class="col-lg-8 mx-auto">
            <div class="col-md-2">
                <h5 class="section-title">About</h5>
            </div>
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

  </div>
  <!-- End Presentation -->