    <!-- Presentation Start -->
    <div class="container-fluid px-4 px-lg-5 py-5">

        <!-- Style amélioré par CHAT GPT le 28/11/26 -->
        <div class="container-fluid min-vh-100 d-flex align-items-center justify-content-center bg-light py-5">

            <div class="col-xl-4 col-lg-5 col-md-7 col-sm-10">

                <div class="card border-0 shadow-lg rounded-4">

                    <div class="card-body p-5">

                        <div class="text-center mb-4">

                            <div class="mb-3">
                                <i class="bi bi-ticket-perforated-fill text-primary" style="font-size: 3.5rem;"></i>
                            </div>

                            <h1 class="h3 fw-bold text-primary mb-2">
                                <?= esc($titre); ?>
                            </h1>

                        </div>

                        <?php if (session()->getFlashdata('error')): ?>
                            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                <?= esc(session()->getFlashdata('error')); ?>
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        <?php endif; ?>

                        <?= form_open('/ticket/creer'); ?>

                            <?= csrf_field(); ?>

                            <div class="mb-4">

                                <label for="nbr" class="form-label fw-semibold">
                                    Nombre de tickets à générer
                                </label>

                                <select name="nbr" id="nbr" class="form-select form-select-lg border-primary" required>

                                    <option value="" selected disabled>
                                        Choisir une quantité
                                    </option>

                                    <!-- 1 selected choisi par défault -->
                                    <option value="1" selected>1 ticket</option>
                                    <option value="2">2 tickets</option>
                                    <option value="3">3 tickets</option>
                                    <option value="4">4 tickets</option>
                                    <option value="5">5 tickets</option>
                                    <option value="6">6 tickets</option>
                                    <option value="7">7 tickets</option>
                                    <option value="8">8 tickets</option>
                                    <option value="9">9 tickets</option>
                                    <option value="10">10 tickets</option>

                                </select>

                                <span class="text-danger">
                                    <?= validation_show_error('nbr') ?>
                                </span>

                            </div>

                            <div class="d-grid">

                                <button type="submit" name="submit" class="btn btn-primary btn-lg rounded-3">

                                    <i class="bi bi-plus-circle me-2"></i>
                                    Générer les tickets

                                </button>

                            </div>

                        <?= form_close(); ?>

                    </div>

                    <div class="card-footer bg-primary bg-opacity-10 border-0 text-center py-3 rounded-bottom-4">

                        <small class="text-primary">
                            <i class="bi bi-shield-check me-1"></i>
                            Génération sécurisée de vos tickets
                        </small>

                    </div>

                </div>

            </div>
        </div>

        <!-- Style amélioré par CHAT GPT le 28/11/26 -->


