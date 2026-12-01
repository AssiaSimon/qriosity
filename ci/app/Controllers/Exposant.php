<?php
    namespace App\Controllers;
    use App\Models\Db_model;
    use CodeIgniter\Exceptions\PageNotFoundException;
    class Exposant extends BaseController
    {
        public function __construct()
        {
            helper('form');
            $this->model = model(Db_model::class);
        }
        public function afficher()
        {
  
            $data['titre'] = 'Exposant';
            $data['exposants'] = $this->model->get_all_exposants(); 

            return view('templates/haut', $data)
                . view('affichage_exposants')
                . view('templates/bas');
            
        }
        public function afficher1($code)
        {
  
            $data['titre'] = 'Code de l\'exposant : ' . $code;
            $data['exposant'] = $this->model->get_exposant($code);

            return view('templates/haut', $data)
                . view('affichage_exposant')
                . view('templates/bas');
            
        }
    }
?>