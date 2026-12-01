
  <!-- Presentation Start -->
    <div class="container-fluid p-5 bg-dark">

      <!-- Titre amélioré par CHAT GPT le 29/11/26 -->   
	    <div class="text-center mb-5">
    		<h1 class="display-3 fw-bold text-secondary mb-3">
        		<?php echo $titre; ?>
    		</h1>
    		<p class="text-muted fs-5">
        		Découvrez les messages laissés dans notre livre d'or !
    		</p>
    		<div class="mx-auto bg-primary rounded" style="height: 4px; width: 80px;"></div>
	    </div>

    <!-- Bouton  amélioré par CHAT GPT le 29/11/26 -->
    <div class="text-center mb-5">
      <a href="https://obiwan.univ-brest.fr/~e21811674/index.php/livreor/ajouter"
        class="btn btn-primary btn-lg rounded-pill px-5 shadow">
          Ajouter un commentaire
      </a>
    </div>

      <!-- div améliorée par CHAT GPT le 29/11/26 -->
      <div class="col-sm-9 container-fluid bg-light px-0 shadow-sm rounded-4 mb-4">
        <br \><br \>
<?php 
   if (! empty($comment) && is_array($comment))
  {

    foreach ($comment as $com)
    {
      echo '<p class="mb-0 text-center homemade-apple-regular">' . esc($com['cmt_comment'])  . '</p>';
      echo '<p class="mb-0 text-end px-5 m-5">' . esc($com['vis_pseudo']) . ', '. esc($com['cmt_date']) . '</p>';
      echo '<hr> <br \>'; 
    }

  }
  else {
        echo ("Pas de commentaire dans le livre d'or pour l'instant !");
    }
?>
      </div>
      <br /><br />
    </div>
    
  </div>
   <!-- End Presentation -->
