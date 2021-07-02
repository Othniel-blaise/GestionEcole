<?php


class Utilisateur
{
    public  $id_user;
    public  $id_role;
    public  $id_sexe;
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

        $this->ID_USER = $ID_USER;
        $this->ID_ROLE = $data['ID_ROLE'];
        $this->ID_SEXE = $data['ID_SEXE'];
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
    static function addNewUtilisateur($id_role, $id_sexe, $id_direction, $id_fonction, $nom_user, $prenom_user, $matricule_user, $email_user, $numero_user, $login_user, $avatar, $mot_de_passe) {

        global $db;

        $req = $db->fetch('INSERT INTO utilisateur (ID_ROLE, ID_SEXE, ID_DIRECTION, ID_FONCTION, NOM_USER, PRENOM_USER, MATRICULE_USER, EMAIL_USER, NUMERO_USER, LOGIN_USER, PHOTO_USER, MOT_DE_PASSE) VALUES (?,?,?,?,?,?,?,?,?,?,?,?)', [$id_role, $id_sexe, $id_direction, $id_fonction, $nom_user, $prenom_user, $matricule_user, $email_user, $numero_user, $login_user, $avatar, $mot_de_passe], false);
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

    //Rechercher un agent par son matricule
    static function getUtilisateurByMatricule($matricule) {

        global $db;
        $matricule = str_secur($matricule);

        $req = $db->fetch('SELECT * FROM utilisateur WHERE MATRICULE_USER = ?', [$matricule], false);
        return $req;
    }

        static function getUtilisateurById($id_user) {

        global $db;
        $id_user = str_secur($id_user);

        $req = $db->fetch('SELECT * FROM utilisateur WHERE ID_USER = ?', [$id_user], false);
        return $req;
    }



    static function getUtilisateurRole($userAccount) {

        global $db;
        $userAccount = str_secur($userAccount);

        $req = $db->fetch('SELECT * FROM utilisateur,role,direction,fonction WHERE login_user = ? AND utilisateur.ID_ROLE=role.id_role AND utilisateur.ID_DIRECTION=direction.ID_DIRECTION AND utilisateur.ID_FONCTION=fonction.ID_FONCTION',
         [$userAccount], false);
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
    static function updateUtilisateurInfos($id_sexe, $id_direction, $id_fonction, $nom_user, $prenom_user, $matricule_user, $email_user, $numero_user, $login_user,$id_user)
    {
        global $db;

        $id_user = str_secur($id_user);

        $curentUser = new Utilisateur($id_user);

        if (($curentUser->MATRICULE_USER != null) )
        {
           $reqProduct = $db->fetch('
                UPDATE `utilisateur` SET `ID_SEXE` = ?, `ID_DIRECTION` = ?, `ID_FONCTION` = ?, `NOM_USER` = ?, `PRENOM_USER` = ?, `EMAIL_USER` = ?, `NUMERO_USER` = ? WHERE `utilisateur`.`ID_USER` = ?',[$id_sexe, $id_direction, $id_fonction, $nom_user, $prenom_user, $email_user, $numero_user, $id_user], false);

            return $reqProduct;

        }else
        {
            echo 'utilisateur inexsistant';
        }

    }

        static function updateUtilisateurInfosByAdmin($id_role, $id_sexe, $id_direction, $id_fonction, $nom_user, $prenom_user, $matricule_user, $email_user, $numero_user, $login_user,$id_user)
    {
        global $db;

        $id_user = str_secur($id_user);

        $curentUser = new Utilisateur($id_user);

        if (($curentUser->MATRICULE_USER != null) )
        {
           $reqProduct = $db->fetch('
                UPDATE `utilisateur` SET `ID_ROLE` = ?, `ID_SEXE` = ?, `ID_DIRECTION` = ?, `ID_FONCTION` = ?, `NOM_USER` = ?, `PRENOM_USER` = ?, `EMAIL_USER` = ?, `NUMERO_USER` = ? WHERE `utilisateur`.`ID_USER` = ?',[$id_role, $id_sexe, $id_direction, $id_fonction, $nom_user, $prenom_user, $email_user, $numero_user, $id_user], false);

            return $reqProduct;

        }else
        {
            echo 'utilisateur inexsistant';
        }

    }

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

    //Mettre a jour un users
    static function updateUserAgent($id, $usersname, $password, $email)
    {
        global $db;

        $id = str_secur($id);
        $usersname = str_secur($usersname);
        $password = str_secur($password);
        $email = str_secur($email);

        $curentUser = new Users($id);

        if (($curentUser->username != null) && ($curentUser->password != null) )
        {
            $password = hash('ripemd160', $password);
            $reqProduct = $db->fetch('
                UPDATE  users u
                SET username = ?, password = ? , email = ?  
                WHERE u.id = ?
                ',[$usersname, $password, $id], false);

            $data = $reqProduct;
            echo 'mis a jour ok';
            return $data;

        }else
        {
            echo 'utilisateur inexsistant';
        }

    }

    static function login($usersname, $password){

        global $db;
        $usersname = str_secur($usersname);
        $password  = str_secur($password);

        if(isset($usersname) && isset($password))
        {
            if(!empty($password) && !empty($password))
            {

                $password = hash('ripemd160', $password);
                $curentUser = $db->fetch('SELECT level FROM users WHERE  username = ? AND password = ?', 
                    [$usersname, $password], false);

                $curentUser = $curentUser['level'];
                
                if (isset($curentUser) && $curentUser == 1 ){
                    $_SESSION['type'] = '1';
                    return 1;
                }
                if (isset($curentUser) && $curentUser == 2) {
                    $_SESSION['type'] = '2';
                    return 2;
                }
                if (isset($curentUser) && $curentUser == 3) {
                    $_SESSION['type'] = '3';
                    return 3;
                }
                if (!isset($curentUser) && $curentUser == '') {
                 return 0;
             }
         }
     }

 }

 static  function register($username,$level,$email,$password){

    global $db;
    $username = str_secur($username);
    $password  = str_secur($password);
    $email  = str_secur($email);
    $level  = str_secur($level);

    if(isset($username) && isset($password))
    {
        if(!empty($username) && !empty($password)){

            $password = hash('ripemd160', $password);
            $db->fetch('INSERT INTO users (username,email, password, level) VALUES (?,?,?,?)', [$username,$email, $password, $level]);

            return 1;
        }

    }
    return 0;
}
}