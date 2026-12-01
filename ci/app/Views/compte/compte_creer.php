    <div class="container-fluid px-5 py-5">
        <div class="row justify-content-center">
            <div class="col-xl-3 col-md-6 mb-4 shadow p-4 bg-white rounded">
                <h1><?php echo esc($titre); ?></h1>
                
                <?= session()->getFlashdata('error') ?>

                <?php
                // Création d’un formulaire qui pointe vers l’URL de base + /compte/creer
                echo form_open('/compte/creer'); ?>
                    <?= csrf_field() ?>
                    <div class="col-md-12">
                        <?= session()->getFlashdata('error') ?>
                            <div class="input-group blmd-form">
                                <div class="blmd-line">
                                    <input type="email" name="pseudo" autocomplete="off" id="username" class="form-control">
                                    <label  for="pseudo" class="blmd-label">Pseudo</label>
                                    <br \>
                                    <span class="text-danger">
                                        <?= validation_show_error('pseudo') ?>
                                    </span>
                                </div>
                            </div>
                            <div class="input-group blmd-form">
                                <div class="blmd-line">
                                    <input type="password" name="mdp" autocomplete="off" id="password" class="form-control">
                                    <label  for="mdp" class="blmd-label">Mot de passe</label>
                                    <br \>
                                    <span class="text-danger">
                                        <?= validation_show_error('mdp') ?>
                                    </span>
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-12 text-center">
                            <button type="submit" name="submit" class="btn btn-blmd ripple-effect btn-primary btn-lg btn-block"
                            value="Créer un nouveau compte">Créer un nouveau compte</button>
                        </div>
                        <br/>
                    </div>
                </form>
            </div>
        </div>  
    </div>
