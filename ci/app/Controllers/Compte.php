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

            $session=session();
            if ($session->has('uSer'))
            {
                // récupéré les informations de sessions
                $role = $session->get('role');
                $active = $session->get('active');

                if($active == 'A' && $role == 'O'){
                    return view('templates/haut', ['titre' => 'Se connecter'])
                            . view('connexion/compte_connecter')
                            . view('templates/bas');

                }

                $data['titre']="Liste de tous les comptes / profils";
                $data['nombre']= $this->model->get_compte_nbr();
                $data['logins'] = $this->model->get_all_compte();
                
                return view('templates/haut_admin', $data)
                    . view('menu_administrateur')
                    . view('affichage_comptes')
                    . view('templates/bas_admin');
            } else {
                //return redirect()->to(site_url('compte/connecter')); 

                // L’utilisateur veut afficher le formulaire pour se connecter
                return view('templates/haut', ['titre' => 'Se connecter'])
                    . view('connexion/compte_connecter')
                    . view('templates/bas');
            }
        }

        public function creer()
        {
            //helper('form');
            //$model = model(Db_model::class);

            $session=session();
            if (!$session->has('uSer'))
            {
                return view('templates/haut', ['titre' => 'Se connecter'])
                    . view('connexion/compte_connecter')
                    . view('templates/bas'); 
            }

            if($session->has('uSer')){
                // récupéré les informations de sessions
                $role = $session->get('role');
                $active = $session->get('active');

                if($active == 'A' && $role == 'O'){
                    return view('templates/haut', ['titre' => 'Se connecter'])
                            . view('connexion/compte_connecter')
                            . view('templates/bas');

                }
            }

            // L’utilisateur a validé le formulaire en cliquant sur le bouton
            //if ($this->request->getMethod()=="post") //POUR VERSION < V4.5.0
            if ($this->request->getMethod()=="POST") //POUR VERSION >= V4.5.0
            {
                if (! $this->validate([
                    'pseudo' => 'required|max_length[255]|min_length[2]|valid_email',
                    'mdp' => 'required|max_length[255]|min_length[8]'
                ],
                [ // Configuration des messages d’erreurs
                    'pseudo' => [
                        'required' => 'Veuillez entrer un pseudo pour le compte !',
                        'valid_email' => 'Veuillez saisir une adresse e-mail valide.',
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
                        . view('menu_administrateur')
                        . view('compte/compte_creer')
                        . view('templates/bas_admin');
                }
                // La validation du formulaire a réussi, traitement du formulaire
                
                $recuperation = $this->validator->getValidated();
               $data['reussi']= $this->model->set_compte($recuperation);
                
                $data['le_compte']=$recuperation['pseudo'];
                $data['le_message']="Nouveau nombre de comptes : ";
                $data['erreur'] = "Le compte ne peut pas être crée !"; 
                //Appel de la fonction créée dans le précédent tutoriel :
                $data['le_total']=$this->model->get_compte_nbr();
                
                return view('templates/haut_admin', $data)
                    . view('menu_administrateur')
                    . view('compte/compte_succes')
                    . view('templates/bas_admin');
            }

            // L’utilisateur veut afficher le formulaire pour créer un compte
            return view('templates/haut_admin', ['titre' => 'Créer un compte'])
                . view('menu_administrateur')
                . view('compte/compte_creer')
                . view('templates/bas_admin');
        }

        public function connecter()
        {
            //$model = model(Db_model::class); // A compléter ou commenter...

            // L’utilisateur a validé le formulaire en cliquant sur le bouton
            if ($this->request->getMethod()=="POST"){
                if (! $this->validate([
                    'pseudo' => 'required',
                    'mdp' => 'required'
                ],
                [ // Configuration des messages d’erreurs
                    'pseudo' => [
                        'required' => 'Veuillez entrer un email pour le compte !',
                    ],
                    'mdp' => [
                        'required' => 'Veuillez entrer un mot de passe !',
                    ],
                ]
                ))
                { // La validation du formulaire a échoué, retour au formulaire !
                    return view('templates/haut', ['titre' => 'Se connecter', 
                                                    'erreur' => 'Veuillez remplir tous les champs'])
                    . view('connexion/compte_connecter')
                    . view('templates/bas');
                }
                // La validation du formulaire a réussi, traitement du formulaire
                $username=$this->request->getVar('pseudo');
                $password=$this->request->getVar('mdp');
                if ($this->model->connect_compte($username,$password)==true)
                {
                    $session=session();
                    $session->set('uSer',$username);

                    $data['uSer']=$this->model->get_profil_role($username);

                    // C'est un administrateur
                    if($data['uSer']->pro_role == NULL){
                        $active = 'A'; 
                        $role ='A'; 
                        $nom = '_'; 
                        $prenom = '_'; 

                    }else{
                        $active = $data['uSer']->pro_active; 
                        $role = $data['uSer']->pro_role; 
                        
                        $nom = $data['uSer']->pro_nom; 
                        $prenom = $data['uSer']->pro_prenom; 
                    }

                    // enregistrer les informations dans la sessions
                    $session->set('active', $active);
                    $session->set('role', $role);
                    $session->set('nom', $nom);
                    $session->set('prenom', $prenom);
                    $session->set('id', $data['uSer']->com_id);
                    

                    // affichage menu 
                    if($active == 'A' && $role == 'O'){
                        return view('templates/haut_admin', ['titre' => 'Espace Organisateur'])
                            . view('menu_organisateur')
                            . view('connexion/admin_accueil')
                            . view('templates/bas_admin');

                    }else if($active == 'A' && $role == 'A'){
                        return view('templates/haut_admin', ['titre' => 'Espace Administrateur'])
                            . view('menu_administrateur')
                            . view('connexion/admin_accueil')
                            . view('templates/bas_admin');
                    }else{
                        return view('templates/haut', ['titre' => 'Se connecter'])
                            . view('connexion/compte_connecter')
                            . view('templates/bas');
                    }
                }
                else
                { 
                    return view('templates/haut', ['titre' => 'Se connecter',
                                                    'erreur' => 'Identifiants erronés ou inexistants !'])
                        . view('connexion/compte_connecter')
                        . view('templates/bas');
                }
            }
            
            // L’utilisateur veut afficher le formulaire pour se connecter
            return view('templates/haut', ['titre' => 'Se connecter'])
                . view('connexion/compte_connecter')
                . view('templates/bas');
        }

        public function afficher_profil()
        {
            $session=session();
            if ($session->has('uSer'))
            {
                $data['le_message']="Affichage des données du profil ici !!!";

                // récupéré les informations de sessions
                $pseudo = $session->get('uSer');
                $role = $session->get('role');
                $active = $session->get('active');

                if($active == 'A' && $role == 'O'){
                    return view('templates/haut_admin')
                            . view('menu_organisateur')
                            . view('connexion/compte_profil')
                            . view('templates/bas_admin');

                }else if($active == 'A' && $role == 'A'){
                    return view('templates/haut_admin')
                        . view('menu_administrateur')
                        . view('connexion/compte_profil')
                        . view('templates/bas_admin');
                }
            }
            else
            {
                // L’utilisateur veut afficher le formulaire pour se connecter
                return view('templates/haut', ['titre' => 'Se connecter'])
                    . view('connexion/compte_connecter')
                    . view('templates/bas');
            }
        }

        // récupère le pseudo du profil à modidfier de l'url 
        public function modifier_etat($id)
        {
            $session=session();
            if ($session->has('uSer'))
            {
                // récupéré les informations de sessions
                $role = $session->get('role');
                $active = $session->get('active');

                if($active == 'A' && $role == 'A'){
                    $this->model->update_etat_profil($id); 
                }else{
                    // L’utilisateur veut afficher le formulaire pour se connecter
                    return view('templates/haut', ['titre' => 'Se connecter'])
                        . view('connexion/compte_connecter')
                        . view('templates/bas');
                }

                $data['admin_id'] = $session->get('id');
                $data['titre']="Liste de tous les comptes / profils";
                $data['nombre']= $this->model->get_compte_nbr();
                $data['logins'] = $this->model->get_all_compte();
                
                return view('templates/haut_admin', $data)
                    . view('menu_administrateur')
                    . view('affichage_comptes')
                    . view('templates/bas_admin'); 

            }else{
                // L’utilisateur veut afficher le formulaire pour se connecter
                //return redirect()->to(site_url('compte/connecter')); 

                return view('templates/haut', ['titre' => 'Se connecter'])
                    . view('connexion/compte_connecter')
                    . view('templates/bas');
            }
        }
        
        public function deconnecter()
        {
            $session=session();
            $session->destroy();

            $data['titre'] = 'Actualités :';
            $data['news'] = $this->model->get_all_actualite();
            $data['expo'] = $this->model->get_exposition();

            return view('templates/haut_accueil', $data)
                . view('menu_visiteur')
                . view('affichage_accueil')
                . view('templates/bas_accueil');
        }
    }
?>