<?php
    namespace App\Controllers;
    use App\Models\Db_model;
    use CodeIgniter\Exceptions\PageNotFoundException;
    class Ticket extends BaseController
    {
        public function __construct()
        {
            helper('form');
            $this->model = model(Db_model::class);
        }
        
        public function afficher()
        {
  
            $session=session();
            if ($session->has('uSer'))
            {
                // récupéré les informations de sessions
                $role = $session->get('role');
                $active = $session->get('active');

                $data['titre'] = 'Ticket(s)';
                $data['tickets'] = $this->model->get_all_tickets(); 

                if($active == 'A' && $role == 'O'){
                    return view('templates/haut_admin', $data)
                            . view('menu_organisateur')
                            . view('affichage_ticket')
                            . view('templates/bas_admin');

                }else if($active == 'A' && $role == 'A'){
                    return view('templates/haut', ['titre' => 'Se connecter'])
                        . view('connexion/compte_connecter')
                        . view('templates/bas'); 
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

        public function creer()
        {
  
            $session=session();
            if ($session->has('uSer'))
            {
                // récupéré les informations de sessions
                $role = $session->get('role');
                $active = $session->get('active');
                $id = $session->get('id');


                // Si le formulaire est soumis
                if ($this->request->getMethod() === 'POST') {   
                    
                    if (! $this->validate([
                        'nbr' => 'required|integer|greater_than[0]|less_than[11]',
                    ],
                    [ // Configuration des messages d’erreurs
                        'nbr' => [
                            'required' => 'Veuillez choisir un nombre de tickets !',
                            'integer' => 'Veilliez choisir un nombre entier', 
                            'greater_than' => 'Le nombre minimum est de 1 ticket !', 
                            'less_than' => 'Le nombre maximum est de 10 tickets !',
                        ],
                    ]
                    ))
                    {
                        $data['titre'] = 'Génèrer des ticket(s)';
                        $data['tickets'] = $this->model->get_all_tickets(); 

                        // La validation du formulaire a échoué, retour au formulaire !
                        return view('templates/haut_admin', $data)
                            . view('menu_administrateur')
                            . view('ticket_add')
                            . view('templates/bas_admin');
                    } 


                    // Récupération du nombre de tickets    
                    $nbr = $this->request->getPost('nbr');    

                    for($i = 0; $i < $nbr; $i++){
                        $this->model->make_tickets($id);
                    }


                    $data['titre'] = 'Génèrer des ticket(s)';
                    $data['tickets'] = $this->model->get_all_tickets(); 

                    return view('templates/haut_admin', $data)
                            . view('menu_organisateur')
                            . view('affichage_ticket')
                            . view('templates/bas_admin');
                }

                $data['titre'] = 'Génèrer des ticket(s)';
                $data['tickets'] = $this->model->get_all_tickets(); 

                // affichage par défaut 
                if($active == 'A' && $role == 'O'){
                    return view('templates/haut_admin', $data)
                            . view('menu_organisateur')
                            . view('ticket_add')
                            . view('templates/bas_admin');

                }else if($active == 'A' && $role == 'A'){
                    
                    return view('templates/haut', ['titre' => 'Se connecter'])
                        . view('connexion/compte_connecter')
                        . view('templates/bas');  
                }

            }
            else
            {
                // L’utilisateur veut afficher le formulaire pour se connecter
                //return redirect()->to(site_url('compte/connecter')); 

                return view('templates/haut', ['titre' => 'Se connecter'])
                    . view('connexion/compte_connecter')
                    . view('templates/bas'); 
            }
            
        }

        // récupère le pseudo du profil à modidfier de l'url 
        public function supprime_ticket($id)
        {
            $session=session();
            if ($session->has('uSer'))
            {
                // récupéré les informations de sessions
                $role = $session->get('role');
                $active = $session->get('active');

                if($active == 'A' && $role == 'O'){

                    // récupéere le visiteur 
                    $vis = $this->model->get_visiteur($id); 
                    $id_vis = $vis->vis_id; 

                    // compter le nombre de tickets 
                    $nbr = $this->model->nombre_ticket($id)->nbr;

                    // supprime le ticket
                    $this->model->delete_ticket($id);

                    // visiteur n'a plus de ticket
                    if($nbr <= 1){
                        $this->model->delete_visiteur($id_vis); 
                    }
                }else{
                    return view('templates/haut', ['titre' => 'Se connecter'])
                        . view('connexion/compte_connecter')
                        . view('templates/bas'); 
                }

                return redirect()->to(site_url('ticket/afficher')); 

            }else{
                // L’utilisateur veut afficher le formulaire pour se connecter
                //return redirect()->to(site_url('compte/connecter')); 

                return view('templates/haut', ['titre' => 'Se connecter'])
                    . view('connexion/compte_connecter')
                    . view('templates/bas'); 
            }
        }

    }
?>