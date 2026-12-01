    <!-- Presentation Start -->
    <div class="container-fluid px-4 px-lg-5 py-5">

        <!-- En-tête de page -->
        <div class="d-flex flex-wrap align-items-center justify-content-between mb-4">
            <div>
                <h1 class="h3 text-gray-800 fw-bold mb-1">
                    <i class="bi bi-ticket-perforated text-primary me-2"></i>
                    <?= esc($titre) ?>
                </h1>
                <p class="text-muted mb-0">
                    Gestion et suivi des tickets visiteurs
                </p>
            </div>
        </div>

        <!-- Style amélioré par CHAT GPT le 27/11/26 -->
        <?php $session = session(); ?>

        <!-- Carte principale -->
        <div class="card border-0 shadow-sm rounded-4">

            <!-- En-tête de la carte -->
            <div class="card-header bg-white border-0 p-4">
                <div class="d-flex flex-wrap justify-content-between align-items-center">

                    <div>
                        <h5 class="fw-bold mb-1">
                            <i class="bi bi-list-ul text-primary me-2"></i>
                            Liste des tickets
                        </h5>
                    </div>
                
                    <a href="https://obiwan.univ-brest.fr/~e21811674/index.php/ticket/creer">
                        <button class="btn btn-primary rounded-3 px-4 py-2 mt-3 mt-md-0" type="button">
                            <i class="bi bi-plus-lg me-2"></i>
                            Générer les tickets
                        </button>
                    </a>

                </div>
            </div>

            <div class="card-body p-4">

                <?php if (!empty($tickets) && is_array($tickets)): ?>

                    <!-- Nombre de tickets -->
                    <div class="mb-3">
                        <span class="badge bg-primary-subtle text-primary px-3 py-2 rounded-pill">
                            <i class="bi bi-ticket-detailed me-1"></i>
                            <?= count($tickets) ?> ticket(s)
                        </span>
                    </div>

                    <!-- Tableau responsive -->
                    <div class="table-responsive border rounded-3">

                        <table class="table table-hover align-middle mb-0">

                            <thead class="table-light">
                                <tr>
                                    <th class="px-3 py-3">#</th>
                                    <th>Matricule</th>
                                    <th>Mot de passe</th>
                                    <th>Email</th>
                                    <th>Nom</th>
                                    <th>Prénom</th>
                                    <th>Commentaire</th>
                                    <th>Création</th>
                                    <th>Validité</th>
                                    <th class="text-center">Actions</th>
                                </tr>
                            </thead>

                            <tbody>

                                <?php foreach ($tickets as $tkt): ?>

                                    <tr>

                                        <td class="px-3 fw-semibold text-muted">
                                            <?= esc($tkt['tkt_id']) ?>
                                        </td>

                                        <td>
                                            <span class="badge bg-primary-subtle text-primary font-monospace">
                                                <?= esc($tkt['tkt_num_visiteur']) ?>
                                            </span>
                                        </td>

                                        <td>
                                            <span class="text-muted">
                                                <?= esc($tkt['tkt_vis_mdp']) ?>
                                            </span>
                                        </td>

                                        <td>
                                            <?= esc($tkt['vis_pseudo']) ?>
                                        </td>

                                        <td class="fw-semibold">
                                            <?= esc($tkt['vis_nom']) ?>
                                        </td>

                                        <td>
                                            <?= esc($tkt['vis_prenom']) ?>
                                        </td>

                                        <td>
                                            <span class="text-muted small">
                                                <?= esc($tkt['cmt_comment']) ?>
                                            </span>
                                        </td>

                                        <td class="text-nowrap">
                                            <small>
                                                <?= esc($tkt['tkt_date']) ?>
                                            </small>
                                        </td>

                                        <td>
                                            <?php if ($tkt['tkt_validite'] == 'A'): ?>
                                                <span class="badge bg-success-subtle text-success rounded-pill px-3 py-2">
                                                    <i class="bi bi-check-circle me-1"></i>
                                                    Valide
                                                </span>
                                            <?php else: ?>
                                                <span class="badge bg-danger-subtle text-danger rounded-pill px-3 py-2">
                                                    <i class="bi bi-x-circle me-1"></i>
                                                    Invalide
                                                </span>
                                            <?php endif; ?>
                                        </td>

                                        <td class="text-center text-nowrap">

                                            <!-- Supprimer -->
                                            <a href="https://obiwan.univ-brest.fr/~e21811674/index.php/ticket/afficher/<?= $tkt['tkt_id']?>">
                                                <button type="button"
                                                        class="btn btn-outline-danger btn-sm rounded-3"
                                                        title="Supprimer"
                                                        aria-label="Supprimer le ticket">
                                                    <i class="bi bi-trash3-fill"></i>
                                                </button>
                                            </a>

                                            <!-- Désactiver -->
                                            <button type="button"
                                                    class="btn btn-outline-secondary btn-sm rounded-3"
                                                    title="Désactiver"
                                                    aria-label="Désactiver le ticket">
                                                <i class="bi bi-eye-slash-fill"></i>
                                            </button>

                                        </td>

                                    </tr>

                                <?php endforeach; ?>

                            </tbody>

                        </table>

                    </div>

                <?php else: ?>

                    <!-- Aucun ticket -->
                    <div class="text-center py-5">

                        <div class="mb-3">
                            <i class="bi bi-ticket-perforated text-muted"
                            style="font-size: 4rem;"></i>
                        </div>

                        <h5 class="fw-bold text-dark">
                            Aucun ticket disponible
                        </h5>

                        <p class="text-muted mb-0">
                            Aucun ticket visiteur n'a été enregistré pour le moment.
                        </p>

                    </div>

                <?php endif; ?>

            </div>
        </div>
        <!-- Style amélioré par CHAT GPT le 27/11/26 -->

    <!-- Presentation End -->
