                    <!-- Amélioration du placement du booton avec CHAT GPT le 20/11/26 -->
                    <nav class="navbar navbar-expand-lg navbar-dark p-3 p-lg-0 px-lg-5" style="background: #111111;">
                        <!-- Logo à gauche -->    
                        <a href="<?php echo base_url();?>" class="navbar-brand d-block d-lg-none">
                            <h1 class="m-0 display-4 text-primary text-uppercase">
                                <?php 
                                    if(isset($expo)){ // not egale à NULL
                                        echo $expo->pres_logo; 
                                    }
                                ?>
                            </h1>
                        </a>

                        <!-- Toggle et connexion à droite -->
                        <div class="d-flex align-items-center ms-auto">

                            <button type="button" class="navbar-toggler me-2"
                                data-bs-toggle="collapse" data-bs-target="#navbarCollapse">
                                <span class="navbar-toggler-icon"></span>
                            </button>

                            <a href="<?php echo base_url();?>index.php/compte/connecter"
                            class="btn btn-primary d-lg-none">
                                Connexion
                            </a>

                        </div>

                        <!-- Menu de navigation -->
                        <div class="collapse navbar-collapse justify-content-between" id="navbarCollapse">
                            <div class="navbar-nav mr-auto py-0">
                                <a href="<?php echo base_url();?>" class="nav-item nav-link active">Accueil</a>
                                <a href="<?php echo base_url();?>index.php/about/afficher" class="nav-item nav-link">À propos</a>
                                <a href="<?php echo base_url();?>index.php/oeuvre/afficher" class="nav-item nav-link">Galérie</a>
                                <a href="<?php echo base_url();?>index.php/exposant/afficher" class="nav-item nav-link">Exposants</a>
                                <a href="<?php echo base_url();?>index.php/livreor/afficher" class="nav-item nav-link">Livre d'or</a>
                            </div>

                            <div class="d-none d-lg-flex align-items-center py-2">
                                <a href="https://obiwan.univ-brest.fr/~e21811674/index.php/compte/connecter"
                                class="btn btn-primary">
                                    Connexion
                                </a>
                            </div>
                        </div>
                    </nav>
                </div>
            </div>
        </div>
    </div>
    <!-- Header End -->
    