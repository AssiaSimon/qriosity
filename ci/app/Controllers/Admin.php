<?php
    namespace App\Controllers;
    use App\Models\Db_model;
    use CodeIgniter\Exceptions\PageNotFoundException;
    class Admin extends BaseController
    {
        public function afficher()
        {
            return view('templates/haut_admin')
                . view('menu_administrateur')
                . view('admin_accueil')
                . view('templates/bas_admin');
        }
    }
?>