<?php
    /*  
        Projet L3 _ QRiosity 
        2026-2027
        Assia SIMONNIN
        Application qui permet de gérer une exposition augmentée par un framework CodeIgniter.
    */

    namespace App\Models;
    use CodeIgniter\Model;
    class Db_model extends Model
    {
        protected $db;
    
        public function __construct()
        {
            // $this->db = db_connect(); //charger la base de données
            // ou
            $this->db = \Config\Database::connect();
        }
        
        /******************* COMPTE(S) *******************/

        // Fonction qui récupère tous les pseudos des comptes et leur profils
        // ordonnées par leur validité 
        public function get_all_compte()
        {
            $resultat = $this->db->query("SELECT * FROM t_compte_com
                                          LEFT JOIN t_profil_pro USING(com_id)
                                          ORDER BY(pro_active = 'A') DESC;");
            return $resultat->getResultArray();
        }

        // Fonction qui compte le nombre de comptes qui existe dans l'application QRiosity
        public function get_compte_nbr()
        {
            $resultat = $this->db->query("SELECT COUNT(com_pseudo) As nombre 
                                          FROM t_compte_com;");
            //$ligne = $resultat->getRow(); 
            //return $ligne->nombre;

            return $resultat->getRow(); 
        }

        // Fonction qui ajoute un compte à la base de données une fois que le mot de passe
        // saisi par l'utilisateur a été salé et haché
        // retourne false si le compte existe déjà 
        public function set_compte($saisie)
        {
            //Récuparation (+ traitement si nécessaire) des données du formulaire
            $login=$saisie['pseudo'];
            $mot_de_passe=$saisie['mdp'];

            // hachage et salage du mot de passe avec un trigger
            // $salt = "OnRajouteDuSelPourAllongerleMDP123!!45678__INSERT";
            // $mdp_hache = hash('sha256', $salt.$mot_de_passe);
            
            $sql1="SELECT com_pseudo 
                    FROM t_compte_com
                    WHERE com_pseudo = ?; "; 

            $resultat = $this->db->query($sql1, [$login]); 

            // si le compte n'existe pas 
            if($resultat->getNumRows() == 0){
                $sql="INSERT INTO t_compte_com VALUES(NULL,?,?);";
                return $this->db->query($sql, [$login, $mot_de_passe]);
            }else{
                return false; 
            }
        }

        // Fonction qui permet de connecter un utilisateur à son compte en
        // comparant son pseudo et mot de passe avec ceux enregistrés dans la
        // base de données et renvoie un booléen pour indiquer si la connexion 
        // a réussi ou pas 
        public function connect_compte($user,$pass)
        {
            // ignorer les espaces vides avant et après 
            $trim_user = trim($user, " "); 
            $trim_pass = trim($pass, " "); 

            // hachage et salage du mot de passe
            $salt = "OnRajouteDuSelPourAllongerleMDP123!!45678__INSERT";
            $mdp_hache = hash('sha256', $salt.$trim_pass);

            $sql="SELECT com_pseudo,com_mdp
                  FROM t_compte_com
                  WHERE com_pseudo=?
                  AND com_mdp= ?;";
            
            $resultat=$this->db->query($sql, [$trim_user, $mdp_hache]);
            
            if($resultat->getNumRows() > 0)
            {
                return true;
            }
            else
            {
                return false;
            }
        }

        /******************* PROFIL(S) *******************/

        // Fonction qui récupère le role d'un profil à partir du pseudo passé en paramètre 
        public function get_profil_role($pseudo)
        {
            $sql= "SELECT *
                   FROM t_profil_pro
                   RIGHT JOIN t_compte_com USING(com_id)
                   WHERE com_pseudo = ?;"; 

            $resultat=$this->db->query($sql, [$pseudo]);
            return $resultat->getRow(); 
        }

        // Fonction qui permet de désactiver un profil identifié 
        // par son id récupéré en paramètre seulement s'il est activé
        // ou de l'activer sinon en appelant une procedure 
        public function update_etat_profil($id)
        {
            // appel de la procedure d'activation / desactivation 
            // d'un profil
            $sql="CALL modifier_etat(?);";
            
            return $this->db->query($sql, [$id]);

        }

        /******************* ACTUALITE(S) *******************/

        // Fonction qui récupère uen seule actualité de la base de données identifiée par
        // le paramètre $numero qui fait référence à act_id
        public function get_actualite($numero)
        {
            $requete="SELECT * FROM t_actualite_act 
                      JOIN t_compte_com USING(com_id)
                      JOIN t_profil_pro USING(com_id)
                      WHERE act_validite = 'P'
                      AND act_id= ?;";
                      
            $resultat = $this->db->query($requete, [$numero]);
            return $resultat->getRow();
        }

        // Fonction qui récupère toutes les actualités de la base de données
        public function get_all_actualite()
        {
            $requete="SELECT * FROM t_actualite_act 
                      JOIN t_compte_com USING(com_id)
                      JOIN t_profil_pro USING(com_id)
                      WHERE act_validite = 'P'
                      ORDER BY act_date DESC LIMIT 8;";

            $resultat = $this->db->query($requete);
            return $resultat->getResultArray();
        }

        /******************* EXPOSITION *******************/

        // Fonction qui récupère les donnés d'une exposition (seule exposition dans 
        // la base de données)
        public function get_exposition()
        {
            $requete="SELECT *, DATEDIFF(pres_date_vern, CURDATE()) AS jour_restant FROM t_presentation_pres;";
            $resultat = $this->db->query($requete);
            return $resultat->getRow();
        }

        /******************* COMMENTAIRE(S) *******************/

        // Fonction qui permet de récupèrer tous les commentaires non modérés de la 
        // base de données
        public function get_all_commentaire()
        {
            $requete="SELECT * FROM t_commentaire_cmt
                      JOIN t_ticket_tkt USING(tkt_id)
                      JOIN t_visiteur_vis USING(vis_id)
                      WHERE cmt_validite = 'P'
                      ORDER BY cmt_date DESC;";

            $resultat = $this->db->query($requete);
            return $resultat->getResultArray();
        }

        // Fonction qui récupère un seul commentaire à partir du matricule du visiteur
        // passé en paramètre pour vérifier si le commentaire a été ajouté à la base de 
        // données ou pas 
        public function get_commentaire($matricule)
        {
            $requete="SELECT cmt_comment 
                      FROM t_commentaire_cmt
                      JOIN t_ticket_tkt USING(tkt_id)
                      JOIN t_visiteur_vis USING(vis_id)
                      WHERE cmt_validite = 'P'
                      AND tkt_validite = 'A'
                      AND tkt_num_visiteur = ?;"; 

            $resultat = $this->db->query($requete, [$matricule]);
            return $resultat->getRow();
        }

        // Fonction qui permet d'ajouter un commentaire dans la base de données en appelant
        // la procedure bonus d’ajout d’un commentaire et de mise à jour des données du 
        // visiteur associé connaissant l’ID et le mot de passe du ticket visiteur 
        // (sans oublier le délai des 3 heures !)
        public function set_commentaire($saisie)
        {
            //Récuparation (+ traitement si nécessaire) des données du formulaire

            $codeVis = $saisie['codeVisiteur'];
            $mdpTicket = $saisie['mdpTicket'];
            $nomVis = $commentVis = $saisie['nom'];
            $prenomVis = $commentVis = $saisie['prenom'];
            $departement = $saisie['departement'];
            $pseudoVis = $saisie['email'];
            $commentVis = $saisie['commentaire'];
            
            $sql1="CALL enter_commentaire(?, ?, ?, ?, ?, ?, ?);";

            return $this->db->query($sql1, [$codeVis, 
                                      $mdpTicket, 
                                      $commentVis, 
                                      $pseudoVis, 
                                      $prenomVis, 
                                      $nomVis,
                                      $departement
                                      ]);
        }


        /******************* OEUVRE(S) *******************/

        // Fonction qui récupère toutes les oeuvres de la base de données une seule fois
        // en appelant la procedure afficher_oeuvres qui récupère les information des oeuvres
        // en regroupant le nom des exposants via la fonction liste_nomPrenom et en regroupant
        // les langues de traduction de chaque oeuvre avec la fonction appelée liste_langues
        public function get_all_oeuvres()
        {
            // appel de la précedure de récupération des informations des oeuvres 
            $sql2="CALL afficher_oeuvres();";

            $resultat = $this->db->query($sql2);
            return $resultat->getResultArray();
        }

        // Fonction qui récupère les information d'une seule oeuvres identifiée avec le 
        // code unique de l'oeuvre passé en paramètre $code : la liste des exposnats d'une
        // oeuvre collective est récupérée via la fonction liste_nomPrenom et la liste des 
        // les langues de traduction de chaque oeuvre est récupérée via la fonction appelée 
        // liste_langues
        public function get_oeuvre($code)
        {
            $requete="SELECT DISTINCT(ovr_intitule), ovr_id, ovr_code, 
                             ovr_img, ovr_txt, ovr_date,
                             liste_nomPrenom(ovr_id) 
                             As exposants, liste_langues(ovr_id) As langues
	                    FROM t_oeuvre_ovr
                        WHERE ovr_code= ?;";
                      
            $resultat = $this->db->query($requete, [$code]);;
            return $resultat->getRow();

        }

        /******************* TICKET(S) *******************/

        // Fonction qui récupère le ticket valide identifié par le matricule visiteur passé
        // en parmètre
        public function get_ticket($matricule)
        {
            $requete="SELECT * FROM t_ticket_tkt
                      WHERE tkt_validite = 'A'
                      AND tkt_num_visiteur = ?;"; 

            $resultat = $this->db->query($requete, [$matricule]);
            return $resultat->getRow();
            
        }

        // Fonction qui récupère tous les tickets et leur informations (sur le visituer 
        // et/ou commenstaire s'il en a) grace à un appel d'une VIEW qui récoupe toutes 
        // les informations concernant les tickets 
        public function get_all_tickets()
        {
            // appel de la précedure de récupération des informations des tickets
            $sql2="SELECT * FROM DONNEES_VISITEURS
                   ORDER BY tkt_date DESC;";

            $resultat = $this->db->query($sql2);
            return $resultat->getResultArray();
        }

        // Fonction qui génère un ticket par l'organisateur identifié par son 
        // id récupéré en paramètre et fait appel à la précedure de création 
        // de tickets qui fait appel à 2 autres fonctions pour générer le matricule 
        // visiteur et le mot de passe du ticket et à un trigger qui s'assure de 
        // l'unicité de ses 2 colonnes dans la base de données
        public function make_tickets($id)
        {
            // appel de la précedure de création de tickets
            $sql2="CALL add_ticket(?)";

            return $this->db->query($sql2, [$id]);
        }

        // Fonction qui permet de supprimer un ticket et les données de ce 
        // ticket grâce à son identifiant passé en paramètre 
        public function delete_ticket($id)
        {
            // supprimer le commentaire
            $sql = "DELETE FROM t_commentaire_cmt
	                WHERE tkt_id = ?;"; 
            
            $this->db->query($sql, [$id]);

            // supprimer le ticket
            $sql1 = "DELETE FROM t_ticket_tkt
	                WHERE tkt_id = ?;"; 
            
            return $this->db->query($sql1, [$id]);
        }

        // Fonction qui permet d'indiquer si un ticket, identifié par le code du 
        // visiteur passé en paramètre, est encore valide dans le délai de 3 heures
        // retourne 1 si TRUE
        //          0 si FALSE 
        public function valid_ticket($codeVisiteur){

            // modére le ticket pour le rendre inutilisable
            $sql = "SELECT ticket_valide(?);"; 

            return $this->db->query($sql, [$codeVisiteur]);
        }

        // Fonction qui retourne le nombre de ticket associé à un visiteur
        // s'il existe dans la base de données sinon retourne 0
        public function nombre_ticket($id_tkt){

            // donne le nombre de ticket associé à un visiteur
            $sql2 = "SELECT nombre_ticket(?) As nbr";

            $result= $this->db->query($sql2, [$id_tkt]);
            return $result->getRow(); 

        }


        /******************* VISITEUR(S) *******************/

        // Fonction qui retourne l'identifiant du visiteur associé à un ticket
        // grâce à l'identifiant du ticket passé en paramètre 
        public function get_visiteur($id){

            // donne le nombre de ticket associé à un visiteur
            $sql2 = "SELECT vis_id FROM t_ticket_tkt
                     WHERE tkt_id = ?; ";

            $result= $this->db->query($sql2, [$id]);

                echo '<pre>';
    var_dump($result->getResult());
    echo '</pre>';
    
            return $result->getRow(); 
        }

        // Fonction qui supprime un visiteur identifié par son id passé en paramètre
        public function delete_visiteur($id_vis){

            // supprime un visiteur
            $sql2 = "DELETE FROM t_visiteur_vis
                     WHERE vis_id = ?; ";

            return $this->db->query($sql2, [$id_vis]);
        }


        /******************* EXPOSANT(S) *******************/

        // Fonction qui récupère les information d'un exposant identifiée avec le 
        // code unique de l'exposant passé en paramètre $code 
        public function get_exposant($code)
        {
            $requete="SELECT * FROM t_exposant_exp
                      WHERE exp_code = ?;" ;
                      
            $resultat = $this->db->query($requete, [$code]);;
            return $resultat->getRow();

        }

        // Fonction qui récupère tous les exposants de la base de données 
        public function get_all_exposants()
        {
            $sql2="SELECT * FROM t_exposant_exp;";

            $resultat = $this->db->query($sql2);
            return $resultat->getResultArray();
        }

        // Fonction qui récupère le lien de ou des exposants d'une oeuvre
        // grâce à un code unique de l'oeuvre passé en paramètre et fait 
        // appel à une view créée pour récupérer tous les liens
        public function get_lien_exposants($codeOvr)
        {
            // appel à une view créée pour récupérer tous les liens
            $sql2="SELECT * FROM LIEN_EXPOSANTS
                   WHERE ovr_code = ?; ";

            $resultat = $this->db->query($sql2, [$codeOvr]);
            return $resultat->getResultArray();
        }


    }

?>