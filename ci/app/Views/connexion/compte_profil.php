    
    <!-- Presentation Start -->
    <div class="container-fluid px-4 px-lg-5 py-5">

        <!-- En-tête de page -->
        <div class="mb-4">

            <h1 class="h3 text-gray-800 fw-bold mb-1">
                <i class="bi bi-person-circle text-primary me-2"></i>
                Profil
            </h1>

        </div>


        <!-- format amélioré par CHAT GPT le 27/11/26 -->
        <!-- Carte Profil -->
        <div class="row justify-content-center">

            <div class="col-xl-6 col-lg-8 col-md-10">

                <div class="card border-0 shadow-sm rounded-4 overflow-hidden">

                    <?php
                        $session = session();
                    ?>

                    <!-- Bandeau supérieur -->
                    <div class="bg-primary text-white text-center py-4">

                        <div class="mb-3">

                            <div class="rounded-circle bg-white text-primary d-inline-flex align-items-center justify-content-center shadow"
                                style="width: 100px; height: 100px; font-size: 2rem; font-weight: bold;">

                                <?= strtoupper(substr($session->get('prenom'), 0, 1) . substr($session->get('nom'), 0, 1)) ?>

                            </div>

                        </div>

                        <h4 class="fw-bold mb-1">

                            <?= $session->get('prenom') . ' ' . $session->get('nom') ?>

                        </h4>

                    </div>


                    <!-- Informations personnelles -->
                    <div class="card-body p-4 p-md-5">

                        <h5 class="fw-bold text-dark mb-4">

                            <i class="bi bi-info-circle text-primary me-2"></i>
                            Informations personnelles

                        </h5>


                        <!-- Nom -->
                        <div class="d-flex align-items-center border-bottom py-3">

                            <div class="rounded-3 bg-primary-subtle text-primary d-flex align-items-center justify-content-center me-3"
                                style="width: 45px; height: 45px;">

                                <i class="bi bi-person-fill fs-5"></i>

                            </div>

                            <div class="flex-grow-1">

                                <small class="text-muted d-block">
                                    Nom
                                </small>

                                <span class="fw-semibold text-dark">

                                    <?php echo $session->get('nom'); ?>

                                </span>

                            </div>

                        </div>


                        <!-- Prénom -->
                        <div class="d-flex align-items-center border-bottom py-3">

                            <div class="rounded-3 bg-primary-subtle text-primary d-flex align-items-center justify-content-center me-3"
                                style="width: 45px; height: 45px;">

                                <i class="bi bi-person-vcard-fill fs-5"></i>

                            </div>

                            <div class="flex-grow-1">

                                <small class="text-muted d-block">
                                    Prénom
                                </small>

                                <span class="fw-semibold text-dark">

                                    <?php echo $session->get('prenom'); ?>

                                </span>

                            </div>

                        </div>


                        <!-- Email -->
                        <div class="d-flex align-items-center py-3">

                            <div class="rounded-3 bg-primary-subtle text-primary d-flex align-items-center justify-content-center me-3"
                                style="width: 45px; height: 45px;">

                                <i class="bi bi-envelope-fill fs-5"></i>

                            </div>

                            <div class="flex-grow-1">

                                <small class="text-muted d-block">
                                    Email
                                </small>

                                <span class="fw-semibold text-info text-break">

                                    <b><?php echo $session->get('uSer'); ?></b>

                                </span>

                            </div>

                        </div>


                        <!-- Bouton Modifier -->
                        <div class="mt-4 pt-3">

                            <button class="btn btn-primary w-100 py-3 rounded-3 fw-semibold"
                                    type="submit">

                                <i class="bi bi-pencil-square me-2"></i>
                                Modifier

                            </button>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    <!-- Presentation End -->