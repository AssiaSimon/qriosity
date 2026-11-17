                    <nav class="navbar navbar-expand-lg navbar-dark p-3 p-lg-0 px-lg-5" style="background: #111111;">
                        <a href="<?php echo base_url();?>" class="navbar-brand d-block d-lg-none">
                            <h1 class="m-0 display-4 text-primary text-uppercase">
                                <?php 
                                    if(isset($expo)){ // not egale à NULL
                                        echo $expo->pres_logo; 
                                    }
                                ?>
                            </h1>
                        </a>
                        <button type="button" class="navbar-toggler" data-bs-toggle="collapse"
                            data-bs-target="#navbarCollapse">
                                <span class="navbar-toggler-icon"></span>
                        </button>
                        <div class="collapse navbar-collapse justify-content-between" id="navbarCollapse">
                            <div class="navbar-nav mr-auto py-0">
                                <a href="<?php echo base_url();?>" class="nav-item nav-link active">Accueil</a>
                                <a href="<?php echo base_url();?>index.php/about/afficher" class="nav-item nav-link">À propos</a>
                                <a href="<?php echo base_url();?>index.php/oeuvre/afficher" class="nav-item nav-link">Galérie</a>
                                <a href="team.html" class="nav-item nav-link">Exposants</a>
                                <a href="<?php echo base_url();?>index.php/livreor/afficher" class="nav-item nav-link">Livre d'or</a>
                                <a href="contact.html" class="nav-item nav-link">Contact</a>
                            </div>
                            <div class="d-none d-lg-flex align-items-center py-2">
                                <button class="btn btn-primary">Connexion</button>
                                <a class="btn btn-outline-secondary btn-square rounded-circle ms-2" href="">
                                    <i class="fab fa-facebook-f"></i>
                                </a>
                                <a class="btn btn-outline-secondary btn-square rounded-circle ms-2" href="">
                                    <i class="fab fa-twitter"></i>
                                </a>
                                <a class="btn btn-outline-secondary btn-square rounded-circle ms-2" href="">
                                    <i class="fab fa-linkedin-in"></i>
                                </a>
                            </div>
                        </div>
                    </nav>
                </div>
            </div>
        </div>
    </div>
    <!-- Header End -->
    