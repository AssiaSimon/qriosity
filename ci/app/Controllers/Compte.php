<?php
    namespace App\Controllers;
    use App\Models\Db_model;
    use CodeIgniter\Exceptions\PageNotFoundException;
    
    class Compte extends BaseController
    {
        public function __construct()
        {
            helper('form');
            $this->model = model(Db_model::class);
        }
        public function lister()
        {
            //$model = model(Db_model::class);

            $data['titre']="Liste de tous les comptes";
            $data['nombre']= $this->model->get_compte_nbr();
            $data['logins'] = $this->model->get_all_compte();
            
            return view('templates/haut_admin', $data)
                . view('affichage_comptes')
                . view('templates/bas_admin');
        }

        public function creer()
        {
            //helper('form');
            //$model = model(Db_model::class);

            // L’utilisateur a validé le formulaire en cliquant sur le bouton
            //if ($this->request->getMethod()=="post") //POUR VERSION < V4.5.0
            if ($this->request->getMethod()=="POST") //POUR VERSION >= V4.5.0
            {
                if (! $this->validate([
                    'pseudo' => 'required|max_length[255]|min_length[2]',
                    'mdp' => 'required|max_length[255]|min_length[8]'
                ],
                [ // Configuration des messages d’erreurs
                    'pseudo' => [
                        'required' => 'Veuillez entrer un pseudo pour le compte !',
                    ],
                    'mdp' => [
                        'required' => 'Veuillez entrer un mot de passe !',
                        'min_length' => 'Le mot de passe saisi est trop court !',
                    ],
                ]
                ))
                {
                // La validation du formulaire a échoué, retour au formulaire !
                    return view('templates/haut_admin', ['titre' => 'Créer un compte'])
                        . view('compte/compte_creer')
                        . view('templates/bas_admin');
                }
                // La validation du formulaire a réussi, traitement du formulaire
                
                $recuperation = $this->validator->getValidated();
                $this->model->set_compte($recuperation);
                
                $data['le_compte']=$recuperation['pseudo'];
                $data['le_message']="Nouveau nombre de comptes : ";
                //Appel de la fonction créée dans le précédent tutoriel :
                $data['le_total']=$this->model->get_compte_nbr();
                
                return view('templates/haut_admin', $data)
                    . view('compte/compte_succes')
                    . view('templates/bas_admin');
            }

            // L’utilisateur veut afficher le formulaire pour créer un compte
            return view('templates/haut_admin', ['titre' => 'Créer un compte'])
                . view('compte/compte_creer')
                . view('templates/bas_admin');
        }
    }
?>