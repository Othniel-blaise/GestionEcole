<?php


class Evenement
{
    public  $CODE_EVENEMENT;
    public  $CODE_TYPE_EVENEMENT;
    public  $NOM_EVENEMENT;
    public  $DATE_EVENEMENT;
    public  $LIBELLE_EVENEMENT;

    function __construct($CODE_EVENEMENT) {

        global $db;

        $CODE_EVENEMENT = str_secur($CODE_EVENEMENT);

        $req = $db->fetch('SELECT * FROM evenement WHERE CODE_EVENEMENT = ?', [$CODE_EVENEMENT], false);
        $data = $req;

        $this->CODE_EVENEMENT = $CODE_EVENEMENT;
        $this->CODE_TYPE_EVENEMENT = $data['CODE_TYPE_EVENEMENT'];
        $this->NOM_EVENEMENT= $data['NOM_EVENEMENT'];
        $this->DATE_EVENEMENT= $data['DATE_EVENEMENT'];
        $this->LIBELLE_EVENEMENT= $data['LIBELLE_EVENEMENT'];
    }


//
    static function GetAllEvenement() {

        global $db;
        $req = $db->fetch('SELECT * FROM evenement ORDER BY CODE_EVENEMENT DESC', []);
        return $req;

    }

    static function GetAllevenementInfo() {

        global $db;
        $req = $db->fetch('SELECT * FROM evenement,association, type_evenement, participer WHERE association.CODE_ASSOCIATION=participer.CODE_ASSOCIATION and evenement.CODE_EVENEMENT=participer.CODE_EVENEMENT', []);
        return $req;

    }

    static function RechercheEvenement($date_debut,$date_fin) {

        global $db;
        $date_debut = $_POST['date_debut'];
        $date_fin = $_POST['date_fin'];
        $req = $db->fetch('SELECT * FROM evenement,association, type_evenement, participer WHERE association.CODE_ASSOCIATION=participer.CODE_ASSOCIATION AND evenement.CODE_EVENEMENT=participer.CODE_EVENEMENT AND DATE_EVENEMENT BETWEEN ? AND ? ORDER BY DATE_EVENEMENT desc ', [$date_debut,$date_fin]);
       return $req ;
    
    }

   
    //Ajouter un membre
    static function add_evenement($CODE_TYPE_EVENEMENT, $NOM_EVENEMENT, $DATE_EVENEMENT, $LIBELLE_EVENEMENT) {

        global $db;

        $req = $db->fetch('INSERT INTO evenement (CODE_TYPE_EVENEMENT, NOM_EVENEMENT, DATE_EVENEMENT, LIBELLE_EVENEMENT) VALUES (?,?,?,?)', [$CODE_TYPE_EVENEMENT, $NOM_EVENEMENT, $DATE_EVENEMENT, $LIBELLE_EVENEMENT], false);
        return $req;

    }
    static function NOMBRE_ENREGISTREMENT() {
        global $db;

        $req = $db->fetch("SELECT COUNT(CODE_EVENEMENT) AS nombre FROM EVENEMENT", [], true);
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

}   