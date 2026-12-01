    
     <div class="container-fluid px-5 py-5">
        <div class="row justify-content-center">

            <!-- Affichage amélioré par CHAT GPT le 29/11/26 -->
            <div class="col-md-8 col-lg-6">

                <div class="card shadow border-0 rounded-4">

                    <div class="card-body text-center p-5">

                        <?php if($reussi != false): ?>

                        <!-- Icône de réussite -->
                        <div class="mb-4">
                            <i class="bi bi-check-circle-fill text-success"
                            style="font-size: 4rem;"></i>
                        </div>

                        <!-- Titre -->
                        <h3 class="text-success fw-bold mb-3">
                            Bravo !
                        </h3>

                        <p class="text-muted mb-4">
                            Le formulaire a été rempli avec succès.
                        </p>

                        <hr class="mb-4">

                        <!-- Informations du compte -->
                        <div class="bg-light rounded-3 p-4 text-start">

                            <h5 class="text-center mb-4">
                                Le compte suivant a été ajouté : 
                            </h5>

                            <p class="mb-3">
                                <strong>Compte :</strong>
                                <span class="text-primary">
                                    <?= esc($le_compte) ?>
                                </span>
                            </p>

                            <p class="mb-0">
                                <strong><?= esc($le_message) ?></strong>
                                <span class="badge bg-success">
                                    <?= esc($le_total->nombre) ?>
                                </span>
                            </p>

                        </div>

                        <?php else: ?>

                            <div class="alert alert-danger rounded-3 p-4 text-center">
                                <!-- Icône d'échec' -->
                                <div class="mb-4">
                                    <i class="bi bi-x-circle-fill text-danger fs-1 mb-3"
                                    style="font-size: 2rem;"></i>
                                </div>
                                <h5 class="mb-3"><?= esc($erreur) ?></h5>
                                <p class="mb-0">
                                    Attention : Le compte existe déjà !
                                </p>
                            </div>

                        <?php endif; ?>

                    </div>

                </div>

            </div>
            <!-- Affichage amélioré par CHAT GPT -->
        </div>

    </div>                
</div>