  <!-- Presentation Start -->
  <div class="container-fluid p-5">

        <div class="row justify-content-center">

            <?php if(isset($erreur)){
                echo '<div class="alert alert-danger alert-dismissible fade show text-center shadow-sm" role="alert">
                        <i class="bi bi-exclamation-triangle-fill me-2"></i>
                            '. esc($erreur) .'
                    </div>'; 
                }?>

            <div class="col-xl-3 col-md-6 mb-4 shadow p-4 bg-white rounded">
                <h2 class="text-center"><?php echo $titre; ?></h2>
                <br \>

                <?= session()->getFlashdata('error') ?>

                <?php echo form_open('/compte/connecter'); ?>
                <?= csrf_field() ?>

                    <!-- Style amélioré par CHAT GPT le 29/11/26 -->
                    <div class="row g-3">
                        <div class="col-12">
                            <input type="text" name ="pseudo" class="form-control px-4" 
                                placeholder="Email" value="<?= set_value('pseudo') ?>" style="height: 55px;">
                            <span class="text-danger">
                                <?= validation_show_error('pseudo') ?>
                            </span>
                        </div>
                        <div class="col-12">
                            <input type="text" name ="mdp" class="form-control px-4" 
                                placeholder="Mot de passe" style="height: 55px;">
                            <span class="text-danger">
                                <?= validation_show_error('mdp') ?>
                            </span>
                        </div>
                        <div class="col-12">
                            <button class="btn btn-primary w-100 py-3" name="submit" type="submit">Se connecter</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>

    </div>
    <!-- End Presentation -->