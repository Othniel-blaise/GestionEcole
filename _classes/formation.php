<?php


class Formation
{
    public  $CODE_FORMATION;
    public  $CODE_TYPE_FORMATION;
    public  $NOM_FORMATION;
    public  $DATE_FORMATION;
    public  $LIBELLE_FORMATION;

    function __construct($CODE_FORMATION) {

        global $db;

        $CODE_FORMATION = str_secur($CODE_FORMATION);

        $req = $db->fetch('SELECT * FROM formation WHERE CODE_FORMATION = ?', [$CODE_FORMATION], false);
        $data = $req;

        $this->CODE_FORMATION = $CODE_FORMATION;
        $this->CODE_TYPE_FORMATION = $data['CODE_TYPE_FORMATION'];
        $this->NOM_FORMATION= $data['NOM_FORMATION'];
        $this->DATE_FORMATION= $data['DATE_FORMATION'];
        $this->LIBELLE_FORMATION= $data['LIBELLE_FORMATION'];
    }


//Liste 
    static function GetAllFormation() {

        global $db;
        $req = $db->fetch('SELECT * FROM formation ORDER BY CODE_FORMATION DESC', []);
        return $req;

    }


    static function GetAllFormationInfo() {

        global $db;
        $req = $db->fetch('SELECT * FROM suivre,association,formation,type_formation WHERE association.CODE_ASSOCIATION=suivre.CODE_ASSOCIATION and formation.CODE_FORMATION=suivre.CODE_FORMATION;', []);
        return $req;

    }

    static function NOMBRE_ENREGISTREMENT() {
        global $db;

        $req = $db->fetch("SELECT COUNT(CODE_FORMATION) AS nombre FROM FORMATION", [], true);
        return $req;


    }

    

   
    //Ajouter un membre
    static function add_formation($CODE_TYPE_FORMATION, $NOM_FORMATION, $DATE_FORMATION, $LIBELLE_FORMATION) {

        global $db;

        $req = $db->fetch('INSERT INTO formation (CODE_TYPE_FORMATION, NOM_FORMATION, DATE_FORMATION, LIBELLE_FORMATION) VALUES (?,?,?,?)', [$CODE_TYPE_FORMATION, $NOM_FORMATION, $DATE_FORMATION, $LIBELLE_FORMATION], false);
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