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

        // Fonction qui récupère tous les pseudos des comptes 
        public function get_all_compte()
        {
            $resultat = $this->db->query("SELECT com_pseudo FROM t_compte_com;");
            return $resultat->getResultArray();
        }

        // Fonction qui compte le nombre de comptes qui existe dans l'application QRiosity
        public function get_compte_nbr()
        {
            $resultat = $this->db->query("SELECT COUNT(com_pseudo) As nombre FROM t_compte_com;");
            //$ligne = $resultat->getRow(); 
            //return $ligne->nombre;

            return $resultat->getRow(); 
        }

        // Fonction qui ajoute un compte à la base de données une fois que le mot de passe
        // saisi par l'utilisateur a été salé et haché
        public function set_compte($saisie)
        {
            //Récuparation (+ traitement si nécessaire) des données du formulaire
            $login=$saisie['pseudo'];
            $mot_de_passe=$saisie['mdp'];

            // hachage et salage du mot de passe
            $salt = "OnRajouteDuSelPourAllongerleMDP123!!45678__INSERT";
            $mdp_hache = hash('sha256', $salt.$mot_de_passe);
            
            $sql="INSERT INTO t_compte_com VALUES(NULL,?,?);";
            return $this->db->query($sql, [$login, $mdp_hache]);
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
                      WHERE cmt_validite = 'P';";

            $resultat = $this->db->query($requete);
            return $resultat->getResultArray();
        }

        // Fonction qui récupère un seul commentaire à partir du matricule du visiteur
        // passé en paramètre pour vérifier si le commentaire a été ajouté à la base de 
        // données ou pas 
        public function get_commentaire($matricule)
        {
            $requete="SELECT cmt_comment FROM t_commentaire_cmt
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
                             ovr_img, ovr_txt, liste_nomPrenom(ovr_id) 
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

    }

?>