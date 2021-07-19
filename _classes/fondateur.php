<?php


class Fondateur
{
    public  $CODE_MEMBRE;
    public  $CODE_ASSOCIATION;
    public  $NOM_MEMBRE;
    public  $PRENOM_MEMBRE;
    public  $CONTACT_MEMBRE;
    public  $EMAIL;

    
    function __construct($CODE_MEMBRE) {

        global $db;

        $CODE_MEMBRE = str_secur($CODE_MEMBRE);

        $req = $db->fetch('SELECT * FROM fondateur WHERE CODE_MEMBRE = ?', [$CODE_MEMBRE], false);
        $data = $req;

        $this->CODE_MEMBRE = $CODE_MEMBRE;
        $this->CODE_ASSOCIATION = $data['CODE_ASSOCIATION'];
        $this->NOM_MEMBRE= $data['NOM_MEMBRE'];
        $this->PRENOM_MEMBRE= $data['PRENOM_MEMBRE'];
        $this->CONTACT_MEMBRE= $data['CONTACT_MEMBRE'];
        $this->EMAIL= $data['EMAIL'];
    }


//Liste de tous les users
    static function GetAllMembreFondateur() {

        global $db;
        $req = $db->fetch('SELECT * FROM fondateur', []);
        return $req;

    }

    static function GetAllMembreFondateurAll() {

        global $db;
        $req = $db->fetch('SELECT * FROM Fondateur,association where 
        association.CODE_ASSOCIATION=fondateur.CODE_ASSOCIATION ', []);
        return $req;

    }

   
    //Ajouter un membre
    static function add_membre_fondateur($CODE_ASSOCIATION, $NOM_MEMBRE, $PRENOM_MEMBRE, $CONTACT_MEMBRE, $EMAIL) {

        global $db;

        $req = $db->fetch('INSERT INTO fondateur (CODE_ASSOCIATION, NOM_MEMBRE, PRENOM_MEMBRE, CONTACT_MEMBRE, EMAIL) VALUES (?,?,?,?,?)', [$CODE_ASSOCIATION, $NOM_MEMBRE, $PRENOM_MEMBRE, $CONTACT_MEMBRE, $EMAIL], false);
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
// MODIFICATION D'UN UTILISATEUR PAR LE ADMIN
        static function updateUtilisateurInfosByAdmin($id_role, $code_genre, $id_direction, $id_fonction, $nom_user, $prenom_user, $matricule_user, $email_user, $numero_user, $login_user,$id_user)
    {
        global $db;

        $id_user = str_secur($id_user);

        $curentUser = new Utilisateur($id_user);

        if (($curentUser->MATRICULE_USER != null) )
        {
           $reqProduct = $db->fetch('
                UPDATE `utilisateur` SET `ID_ROLE` = ?, `CODE_GENRE` = ?, `ID_DIRECTION` = ?, `ID_FONCTION` = ?, `NOM_USER` = ?, `PRENOM_USER` = ?, `EMAIL_USER` = ?, `NUMERO_USER` = ? WHERE `utilisateur`.`ID_USER` = ?',[$id_role, $id_sexe, $id_direction, $id_fonction, $nom_user, $prenom_user, $email_user, $numero_user, $id_user], false);

            return $reqProduct;

        }else
        {
            echo 'utilisateur inexsistant';
        }

    }
// MODIFICATION DU MOT DE PASSE
    static function updateUserMdp($mot_de_passe, $id_user)
    {
        global $db;

        $id_user = str_secur($id_user);
        $curentUser = new Utilisateur($id_user);

        if (($curentUser->MATRICULE_USER != null) )
        {
           $reqProduct = $db->fetch('
                UPDATE `utilisateur` SET `MOT_DE_PASSE` = ? WHERE `utilisateur`.`ID_USER` = ?',[$mot_de_passe, $id_user], false);

            return $reqProduct;

        }else
        {
            echo 'utilisateur inexsistant';
        }

    }

        static function updateUserPhoto($avatar, $id_user)
    {
        global $db;

        $id_user = str_secur($id_user);
        $curentUser = new Utilisateur($id_user);

        if (($curentUser->MATRICULE_USER != null) )
        {
           $reqProduct = $db->fetch('
                UPDATE `utilisateur` SET `PHOTO_USER` = ? WHERE `utilisateur`.`ID_USER` = ?',[$avatar, $id_user], false);

            return $reqProduct;

        }else
        {
            echo 'utilisateur inexsistant';
        }

    }

}