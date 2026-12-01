<?php
    namespace App\Controllers;
    use App\Models\Db_model;
    use CodeIgniter\Exceptions\PageNotFoundException;
    
    class LivreOr extends BaseController
    {
        public function __construct()
        {
            helper('form');
            $this->model = model(Db_model::class);
        }
        public function afficher()
        {
            //$model = model(Db_model::class);

            $data['titre']="Livre d'or";
            $data['comment']= $this->model->get_all_commentaire(); 
            $data['expo'] = $this->model->get_exposition();

            return view('templates/haut', $data)
                . view('affichage_commentaires')
                . view('templates/bas');
        }

        public function ajouter()
        {
            //helper('form');
            //$model = model(Db_model::class);

            // L’utilisateur a validé le formulaire en cliquant sur le bouton
            //if ($this->request->getMethod()=="post") //POUR VERSION < V4.5.0
            if ($this->request->getMethod()=="POST") //POUR VERSION >= V4.5.0
            {
                if (! $this->validate([
                   'codeVisiteur' => 'required|max_length[6]|min_length[6]',
                    'mdpTicket' => 'required|max_length[15]|min_length[15]',
                    'nom' => 'max_length[60]|min_length[0]',
                    'prenom' => 'max_length[60]|min_length[0]',
                    'departement' => 'max_length[60]|min_length[0]',
                    'email' => 'required|max_length[200]|min_length[10]',
                    'commentaire' => 'required|max_length[500]|min_length[1]'
                ],
                [ // Configuration des messages d’erreurs
                    'codeVisiteur' => [
                        'required' => 'Veuillez entrer le matricule du visiteur !',
                        'min_length' => 'Le code saisi doit contenir exactement 6 caractères !',
                        'max_length' => 'Le code saisi doit contenir exactement 6 caractères !',
                    ],
                    'mdpTicket' => [
                        'required' => 'Veuillez entrer un mot de passe !',
                        'min_length' => 'Le mot de passe saisi doit contenir exactement 15 caractères !',
                        'max_length' => 'Le mot de passe saisi doit contenir exactement 15 caractères !',
                    ],
                    'nom' => [
                        'max_length' => 'Le nom saisi ne doit pas dépasser 60 caractères !',
                    ],
                    'prenom' => [
                        'max_length' => 'Le prenom saisi ne doit pas dépasser 60 caractères !',
                    ],
                    'departement' => [
                        'max_length' => 'Le departement saisi ne doit pas dépasser 60 caractères !',
                    ],
                    'email' => [
                        'required' => 'Veuillez entrer votre email !',
                        'min_length' => 'L\'email saisi doit contenir au moins 10 caractères !',
                        'max_length' => 'L\'email code saisi ne doit pas dépasser 200 caractères!',
                    ],
                    'commentaire' => [
                        'required' => 'Veuillez entrer votre commentaire !',
                        'min_length' => 'Le commentaire saisi doit contenir au moins 1 caractère !',
                        'max_length' => 'Le commentaire saisi ne doit pas dépasser 500 caractères!',
                    ],
                ]
                ))
                {
                // La validation du formulaire a échoué, retour au formulaire !
                    return view('templates/haut', ['titre' => 'Ajouter un commentaire'])
                        . view('livreor/livreor_ajouter')
                        . view('templates/bas');
                }
                
                // La validation du formulaire a réussi, traitement du formulaire
                
                $recuperation = $this->validator->getValidated(); 
                $this->model->set_commentaire($recuperation);
                
                $data['le_commentaire']=$recuperation['commentaire'];
                $data['le_message']="Ajouté par : \n";
                $data['le_mail_vist']=$recuperation['email'];
                $data['com_recupere']= $this->model->get_commentaire($recuperation['codeVisiteur']); 
                
                $data['valid']= $this->model->valid_ticket($recuperation['codeVisiteur']);
                $data['message_erreur'] = 'Délai des 3 heures de visite dépassé !'; 
                
                $data['ticket'] = $this->model->get_ticket($recuperation['codeVisiteur']); 
                $data['ticket_invalide'] = 'Le ticket est erronée ou invalide !'; 
                
                return view('templates/haut', $data)
                    . view('livreor/livreor_succes')
                    . view('templates/bas');
            }

            // L’utilisateur veut afficher le formulaire pour créer un compte
                return view('templates/haut', ['titre' => 'Ajouter un commentaire'])
                    . view('livreor/livreor_ajouter')
                    . view('templates/bas');
        }
    }
?>