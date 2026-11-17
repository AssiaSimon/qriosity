<?php
    namespace App\Controllers;
    use App\Models\Db_model;
    use CodeIgniter\Exceptions\PageNotFoundException;
    class Accueil extends BaseController
    {
        public function afficher()
        {
            //$data['parametre_url'] = base_url() . "accueil/";

            $model = model(Db_model::class);
            
            $data['titre'] = 'Actualités :';
            $data['news'] = $model->get_all_actualite();
            $data['expo'] = $model->get_exposition();

            return view('templates/haut_accueil', $data)
                . view('menu_visiteur')
                . view('affichage_accueil')
                . view('templates/bas_accueil');
            
        }
    }
?>