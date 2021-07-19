<?php


class Assistance
{
    public  $CODE_ASSISTANCE;
    public  $CODE_TYPE_ASSISTANCE;
    public  $CODE_ASSOCIATION;
    public  $DATE_ASSISTANCE;
    public  $VALEUR_ASSISTANCE;
    public  $LIBELLE_ASSISTANCE;

    function __construct($CODE_ASSISTANCE) {

        global $db;

        $CODE_ASSISTANCE = str_secur($CODE_ASSISTANCE);

        $req = $db->fetch('SELECT * FROM assistance WHERE CODE_ASSISTANCE = ?', [$CODE_ASSISTANCE], false);
        $data = $req;

        $this->CODE_ASSISTANCE = $CODE_ASSISTANCE;
        $this->CODE_TYPE_ASSISTANCE = $data['CODE_TYPE_ASSISTANCE'];
        $this->CODE_ASSOCIATION= $data['CODE_ASSOCIATION'];
        $this->DATE_ASSISTANCE= $data['DATE_ASSISTANCE'];
        $this->VALEUR_ASSISTANCE= $data['VALEUR_ASSISTANCE'];
        $this->LIBELLE_ASSISTANCE= $data['LIBELLE_ASSISTANCE'];
    }


//Liste de tous les users
    static function GetAllAssistance() {

        global $db;
        $req = $db->fetch('SELECT * FROM assistance', []);
        return $req;

    }
//recherche entre deux date date 
static function RechercheAssistance($date_debut,$date_fin) {

    global $db;
    $date_debut = $_POST['date_debut'];
    $date_fin = $_POST['date_fin'];
    $req = $db->fetch('SELECT * FROM assistance,association, type_assistance WHERE association.code_association=assistance.code_association AND DATE_ASSISTANCE BETWEEN ? AND ? ORDER BY DATE_ASSISTANCE desc ', [$date_debut,$date_fin]);
   return $req ;

}
static function RechercheAssistanceValeur($date_debut,$date_fin) {

    global $db;
    $date_debut = $_POST['date_debut'];
    $date_fin = $_POST['date_fin'];
    $req = $db->fetch('SELECT SUM(VALEUR_ASSISTANCE) AS valeur FROM assistance,association, type_assistance WHERE association.code_association=assistance.code_association AND DATE_ASSISTANCE BETWEEN ? AND ? ORDER BY DATE_ASSISTANCE desc ', [$date_debut,$date_fin]);
   return $req ;

}



    static function GetAllAssistanceInfo() {

        global $db;
        $req = $db->fetch('SELECT * FROM assistance,association, type_assistance WHERE association.code_association=assistance.code_association', []);
        return $req;

    }

    // la somme des assistance
    static function SOMME_ASSISTANCE() {
        global $db;

        $req = $db->fetch('SELECT SUM(VALEUR_ASSISTANCE) AS valeur FROM assistance', [], true);
        return $req;


    }

   
    //Ajouter un membre
    static function add_assistance($CODE_TYPE_ASSISTANCE, $CODE_ASSOCIATION, $DATE_ASSISTANCE, $VALEUR_ASSISTANCE, $LIBELLE_ASSISTANCE) {

        global $db;

        $req = $db->fetch('INSERT INTO assistance (CODE_TYPE_ASSISTANCE, CODE_ASSOCIATION, DATE_ASSISTANCE, VALEUR_ASSISTANCE, LIBELLE_ASSISTANCE) VALUES (?,?,?,?,?)', [$CODE_TYPE_ASSISTANCE, $CODE_ASSOCIATION, $DATE_ASSISTANCE, $VALEUR_ASSISTANCE, $LIBELLE_ASSISTANCE], false);
        return $req;

    }


    //Supprimer un utilisateur de la bd
    static function deleteOneUtilisateur($id_user)
    {
        global $db;

        $id = str_secur($id_user);

        $req = $db->fetch('
            DELETE 
            FROM utilisateur  
            WHERE id_user = ?
            ',
            [$id_user], false);
        $data = $req;
        return $data;
    }
 //Mettre a jour un users
    static function updateUtilisateurInfos($code_genre, $id_direction, $id_fonction, $nom_user, $prenom_user, $matricule_user, $email_user, $numero_user, $login_user,$id_user)
    {
        global $db;

        $id_user = str_secur($id_user);

        $curentUser = new Utilisateur($id_user);

        if (($curentUser->MATRICULE_USER != null) )
        {
           $reqProduct = $db->fetch('
                UPDATE `utilisateur` SET `CODE_GENRE` = ?, `ID_DIRECTION` = ?, `ID_FONCTION` = ?, `NOM_USER` = ?, `PRENOM_USER` = ?, `EMAIL_USER` = ?, `NUMERO_USER` = ? WHERE `utilisateur`.`ID_USER` = ?',[$id_sexe, $id_direction, $id_fonction, $nom_user, $prenom_user, $email_user, $numero_user, $id_user], false);

            return $reqProduct;

        }else
        {
            echo 'utilisateur inexsistant';
        }

    }

}