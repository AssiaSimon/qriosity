<?php
    namespace App\Controllers;
    use App\Models\Db_model;
    use CodeIgniter\Exceptions\PageNotFoundException;
    class About extends BaseController
    {
        public function afficher()
        {
            $model = model(Db_model::class);
        
            $data['expo'] = $model->get_exposition();

            return view('templates/haut_accueil', $data)
                . view('menu_visiteur')
                . view('affichage_about')
                . view('templates/bas_accueil');
        }
    }
?>