  <!-- Presentation Start -->
    <div class="container-fluid p-5">

        <h2 class="display-1 text-center mb-0"style="font-size: 50px;">
            <?php echo $titre;?>
        </h2>
        <br /><br />

        <?= session()->getFlashdata('error') ?>

        <div class="row g-5 justify-content-center">
            <div class="col-lg-5">
                <div class="bg-dark rounded h-100 p-5">
                    <?php
                        // Création d’un formulaire qui pointe vers l’URL de base + /livreor/ajouter
                        echo form_open('/livreor/ajouter'); ?>
                        <?= csrf_field() ?>

                        <!-- Amélioré par CHAT GPT le 29/11/26 -->
                        <div class="row g-3">
                            <div class="col-6">
                                <input type="text" name ="codeVisiteur" class="form-control bg-white border-0 px-4" placeholder="Matricule du visiteur" style="height: 55px;">
                                <span class="text-danger">
                                    <?= validation_show_error('codeVisiteur') ?>
                                </span>
                            </div>
                            <div class="col-6">
                                <input type="text" name = "mdpTicket" class="form-control bg-white border-0 px-4" placeholder="Mot de passe du visiteur" style="height: 55px;">
                                <span class="text-danger">
                                    <?= validation_show_error('mdpTicket') ?>
                                </span>
                            </div>
                            <div class="col-12">
                                <input type="email" name="email" class="form-control bg-white border-0 px-4" placeholder="Email" style="height: 55px;">
                                <span class="text-danger">
                                    <?= validation_show_error('email') ?>
                                </span>
                            </div>
                            <div class="col-12">
                                <textarea name="commentaire" class="form-control bg-white border-0 px-4 py-3" rows="4" placeholder="Commentaire"></textarea>
                                <span class="text-danger">
                                    <?= validation_show_error('commentaire') ?>
                                </span>
                            </div>

                            <!-- Ligne horizontale générée par Chat GPT le 29/11/26 -->
                            <div class="d-flex align-items-center w-100">  
                                <span class="text-white">Facultatifs</span>     
                                <span style="flex-grow: 1; border-top: 1px solid white; margin-left: 10px;"></span> 
                            </div>
                            <!-- Ligne horizontale générée par Chat GPT le 29/11/26 -->


                            <div class="col-6">
                                <input type="text" name="nom" class="form-control bg-white border-0 px-4" placeholder="Nom" style="height: 55px;">
                                <span class="text-danger">
                                    <?= validation_show_error('nom') ?>
                                </span>
                            </div>
                            <div class="col-6">
                                <input type="text" name="prenom" class="form-control bg-white border-0 px-4" placeholder="Prenom" style="height: 55px;">
                                <span class="text-danger">
                                    <?= validation_show_error('prenom') ?>
                                </span>
                            </div>
                            <div class="col-6">
                                <input type="text" name="departement" class="form-control bg-white border-0 px-4" placeholder="Departement " style="height: 55px;">
                                <span class="text-danger">
                                    <?= validation_show_error('departement') ?>
                                </span>
                            </div>
                            <div class="col-12">
                                <button class="btn btn-primary w-100 py-3" type="submit">Ajouter le commentaire</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>             
        </div>
    </div>
   <!-- End Presentation -->
