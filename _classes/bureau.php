<?php


class bureau
{
    public  $CODE_MEMBRE;
    public  $CODE_POSTE;
    public  $CODE_ASSOCIATION;
    public  $NOM_MEMBRE;
    public  $PRENOM_MEMBRE;
    public  $CONTACT_MEMBRE;
    public  $EMAIL;
    public  $AVATAR;
    
    function __construct($CODE_MEMBRE) {

        global $db;

        $CODE_MEMBRE = str_secur($CODE_MEMBRE);

        $req = $db->fetch('SELECT * FROM bureau_executif WHERE CODE_MEMBRE = ?', [$CODE_MEMBRE], false);
        $data = $req;

        $this->CODE_MEMBRE = $CODE_MEMBRE;
        $this->CODE_POSTE = $data['CODE_POSTE'];
        $this->CODE_ASSOCIATION = $data['CODE_ASSOCIATION'];
        $this->NOM_MEMBRE= $data['NOM_MEMBRE'];
        $this->PRENOM_MEMBRE= $data['PRENOM_MEMBRE'];
        $this->CONTACT_MEMBRE= $data['CONTACT_MEMBRE'];
        $this->EMAIL= $data['EMAIL'];
        $this->AVATAR= $data['AVATAR'];
    }


//Liste de tous les users
    static function GetAllMembreBureau() {

        global $db;
        $req = $db->fetch('SELECT * FROM bureau_executif', []);
        return $req;

    }

   
    //Ajouter un membre
    static function add_membre_bureau($CODE_POSTE, $CODE_ASSOCIATION, $NOM_MEMBRE, $PRENOM_MEMBRE, $CONTACT_MEMBRE, $EMAIL, $AVATAR) {

        global $db;

        $req = $db->fetch('INSERT INTO bureau_executif (CODE_POSTE, CODE_ASSOCIATION, NOM_MEMBRE, PRENOM_MEMBRE, CONTACT_MEMBRE, EMAIL, AVATAR) VALUES (?,?,?,?,?,?,?)', [$CODE_POSTE, $CODE_ASSOCIATION, $NOM_MEMBRE, $PRENOM_MEMBRE, $CONTACT_MEMBRE, $EMAIL, $AVATAR], false);
        return $req;

    }

//Liste de tous les users
    static function getAllUtilisateurWithRole() {

        global $db;

        $req = $db->fetch('SELECT * FROM utilisateur, role, fonction, direction WHERE utilisateur.id_role=role.id_role AND utilisateur.ID_DIRECTION=direction.ID_DIRECTION AND utilisateur.ID_FONCTION=fonction.ID_FONCTION', [], true);

        return $req;

    }
//Liste de tous les users
    static function getUtilisateurAccount($userAccount) {

        global $db;
        $userAccount = str_secur($userAccount);

        $req = $db->fetch('SELECT * FROM utilisateur WHERE login_user = ?', [$userAccount], false);
        return $req;
    }

// LA LISTE DES UTILISATEUR
        static function getUtilisateurById($id_user) {

        global $db;
        $id_user = str_secur($id_user);

        $req = $db->fetch('SELECT * FROM utilisateur WHERE ID_USER = ?', [$id_user], false);
        return $req;
    }

//LISTE DES UTILISATEUR A TRAVERS LEUR ROLE, DIRECTION, FONCTION

    static function getUtilisateurRole($userAccount) {

        global $db;
        $userAccount = str_secur($userAccount);

        $req = $db->fetch('SELECT * FROM utilisateur,role,direction,fonction WHERE login_user = ? AND utilisateur.ID_ROLE=role.id_role AND utilisateur.ID_DIRECTION=direction.ID_DIRECTION AND utilisateur.ID_FONCTION=fonction.ID_FONCTION',
         [$userAccount], false);
        return $req;
    }
// RECHERCHE D'UN UTILISATEUR PAR SON MATRICULE
    static function getUtilisateurByMatricule($matricule) {

        global $db;
        $matricule = str_secur($matricule);

        $req = $db->fetch('SELECT * FROM utilisateur WHERE MATRICULE_USER = ?', [$matricule], false);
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