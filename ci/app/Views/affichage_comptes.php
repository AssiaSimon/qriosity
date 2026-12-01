<!-- Content Start -->

<div class="container-fluid px-3 px-md-5 py-5">

    <!-- Page Heading -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800"><?php echo $titre; ?></h1>
    </div>

    <br>

    <!-- Content amélioré par CHAT GPT 29/11/26 -->
    <div class="row justify-content-center">
        <div class="col-12">

            <div class="shadow p-3 p-md-4 bg-white rounded">

                <!-- Nombre de comptes et bouton -->
                <div class="d-flex flex-column flex-md-row justify-content-between align-items-center mb-3 gap-3">

                    <h5 class="font-weight-bold text-info mb-0">
                        Nombres de comptes : <?php echo esc($nombre->nombre); ?>
                    </h5>

                    <a href="https://obiwan.univ-brest.fr/~e21811674/index.php/compte/creer"
                       class="btn btn-primary px-4 py-2">
                        <b>+ Ajouter un compte</b>
                    </a>

                </div>

                <?php

                if (isset($error_admin)) {
                    echo '
                        <div class="alert alert-danger d-flex align-items-center rounded-3 shadow-sm" role="alert">
                            <i class="bi bi-x-circle-fill me-3 fs-5"></i>
                            <div>
                                ' . esc($error_admin) . '
                            </div>
                        </div>
                    ';
                }

                if (!empty($logins) && is_array($logins))
                {
                    echo '<div class="table-responsive">
                            <table class="table table-hover align-middle">
                                <thead class="table-info">
                                    <tr>
                                        <th scope="col">Nom</th>
                                        <th scope="col">Prénom</th>
                                        <th scope="col">Email</th>
                                        <th scope="col">Statut</th>
                                        <th scope="col">État</th>
                                        <th scope="col">Création du profil</th>
                                        <th scope="col">Action</th>
                                    </tr>
                                </thead>
                                <tbody>';

                    foreach ($logins as $pseudos)
                    {
                        // Gestion du rôle
                        if ($pseudos["pro_role"] == 'A') {
                            $role = 'Administrateur';
                            $roleClass = 'badge-warning';
                        } elseif ($pseudos["pro_role"] == 'O') {
                            $role = 'Organisateur';
                            $roleClass = 'badge-primary';
                        } else {
                            $role = 'Inconnu';
                            $roleClass = 'badge-secondary';
                        }

                        // Gestion du statut
                        if ($pseudos["pro_active"] == 'A') {
                            $statut = 'Actif';
                            $statutClass = 'badge-success';
                        } else {
                            $statut = 'Inactif';
                            $statutClass = 'badge-secondary';
                        }

                        //if($admin_id != $pseudos["com_id"]){
                            echo '<tr>
                                    <td>' . esc($pseudos["pro_nom"]) . '</td>
                                    <td>' . esc($pseudos["pro_prenom"]) . '</td>
                                    <td><strong>' . esc($pseudos["com_pseudo"]) . '</strong></td>
                                    <td><span class="badge ' . $roleClass . '">' . esc($role) . '</span></td>
                                    <td><span class="badge ' . $statutClass . '">' . esc($statut) . '</span></td>
                                    <td>' . esc($pseudos["pro_date"]) . '</td>
                                    <td class="text-nowrap">

                                        <!-- Supprimer -->
                                        <button type="button" class="btn btn-outline-danger btn-sm" title="Supprimer">
                                            <i class="bi bi-trash3-fill"></i>
                                        </button>

                                        <!-- Désactiver -->
                                        <a role="button" class="btn btn-outline-secondary btn-sm" title="Activer / Désactiver"
                                        href="https://obiwan.univ-brest.fr/~e21811674/index.php/compte/lister/' 
                                        . $pseudos["com_id"] . '">
                                            <i class="bi bi-eye-slash-fill"></i>
                                        </a>

                                        <!-- Modifier -->
                                        <button type="button" class="btn btn-outline-primary btn-sm" title="Modifier">
                                            <i class="bi bi-pencil-fill"></i>
                                        </button>

                                        <!-- Visualiser détails -->
                                        <button type="button" class="btn btn-outline-success btn-sm" title="Détails">
                                            <i class="bi bi-plus-circle-fill"></i>
                                        </button>

                                    </td>
                                </tr>';
                        }
                    //}

                    echo '      </tbody>
                            </table>
                        </div>';
                }
                else {
                    echo '<h3>Aucun compte/profil pour le moment</h3>';
                }
                ?>
        </div>
    </div>
</div>

<!-- Content End -->