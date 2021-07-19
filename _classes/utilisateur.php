<?php


class Utilisateur
{
    public  $id_user;
    public  $id_role;
    public  $code_genre;
    public  $id_direction;
    public  $id_fonction;
    public  $nom_user;
    public  $prenom_user;
    public  $matricule_user;
    public  $email_user;
    public  $numero_user;
    public  $login_user;
    public  $avatar;
    public  $mot_de_passe;
    
    function __construct($id_user) {

        global $db;

        $id_user = str_secur($id_user);

        $req = $db->fetch('SELECT * FROM utilisateur WHERE ID_USER = ?', [$id_user], false);
        $data = $req;

        $this->ID_USER = $data['ID_USER'];
        $this->ID_ROLE = $data['ID_ROLE'];
        $this->CODE_GENRE = $data['CODE_GENRE'];
        $this->ID_DIRECTION= $data['ID_DIRECTION'];
        $this->ID_FONCTION= $data['ID_FONCTION'];
        $this->NOM_USER= $data['NOM_USER'];
        $this->PRENOM_USER= $data['PRENOM_USER'];
        $this->MATRICULE_USER= $data['MATRICULE_USER'];
        $this->EMAIL_USER= $data['EMAIL_USER'];
        $this->NUMERO_USER= $data['NUMERO_USER'];
        $this->PHOTO_USER= $data['PHOTO_USER'];
        $this->LOGIN_USER= $data['LOGIN_USER'];

    }


//Liste de tous les users
    static function getAllUtilisateur() {

        global $db;
        $req = $db->fetch('SELECT * FROM utilisateur', []);
        return $req;

    }
    static function nombreUtilisateur() {
        global $db;

        $req = $db->fetch("SELECT COUNT(ID_USER) AS nbrUser FROM utilisateur, role WHERE utilisateur.ID_ROLE=role.ID_ROLE AND LIBELLE_ROLE= 'ADMINISTRATEUR' ", [], true);
        return $req;


    }

   
    //Ajouter un utilisateur
    static function addNewUtilisateur($id_role, $code_genre, $id_direction, $id_fonction, $nom_user, $prenom_user, $matricule_user, $email_user, $numero_user, $login_user, $avatar, $mot_de_passe) {

        global $db;

        $req = $db->fetch('INSERT INTO utilisateur (ID_ROLE, CODE_GENRE, ID_DIRECTION, ID_FONCTION, NOM_USER, PRENOM_USER, MATRICULE_USER, EMAIL_USER, NUMERO_USER, LOGIN_USER, PHOTO_USER, MOT_DE_PASSE) VALUES (?,?,?,?,?,?,?,?,?,?,?,?)', [$id_role, $id_sexe, $id_direction, $id_fonction, $nom_user, $prenom_user, $matricule_user, $email_user, $numero_user, $login_user, $avatar, $mot_de_passe], false);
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