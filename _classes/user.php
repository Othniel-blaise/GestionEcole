<?php

/**
 * 
 */
class user
{
    public $ID_USER;
    PUBLIC $NOM_USER;
    public $PRENOM_USER;
    PUBLIC $LOGIN_USER;
    public $MDP_USER;
    PUBLIC $ID_ROLE;
    function __construct($ID_USER)
    {
        global $db;

        $ID_USER = str_secur($ID_USER);

        $req = $db->fetch('SELECT * FROM user WHERE ID_USER = ?', [$ID_USER], false);
        $data = $req;

        $this->ID_USER = $ID_USER;
        $this->NOM_USER = $data['NOM_USER'];
        $this->PRENOM_USER = $data['PRENOM_USER'];
        $this->LOGIN_USER = $data['LOGIN_USER'];
        $this->MDP_USER = $data['MDP_USER'];
        $this->ID_ROLE = $data['ID_ROLE'];

        
    }

       static function AJOUT_USER($NOM_USER,$PRENOM_USER,$LOGIN_USER,$MDP_USER,$ID_ROLE) {

        global $db;

        $req = $db->fetch('INSERT INTO user (NOM_USER,PRENOM_USER,LOGIN_USER,MDP_USER,ID_ROLE) VALUES (?,?,?,?,?)', [$NOM_USER,$PRENOM_USER,$LOGIN_USER,$MDP_USER,$ID_ROLE], false);
        return $req;

    }

    

        static function LISTE_USER() {

        global $db;

        $req = $db->fetch('SELECT * FROM `user`', [], true);
        return $req;

    }
 //Supprimer un utilisateur de la bd
    static function deleteOneUtilisateur($ID_USER)
    {
        global $db;

        $id = str_secur($ID_USER);

        $req = $db->fetch('
            DELETE 
            FROM user  
            WHERE ID_USER = ?
            ',
            [$ID_USER], false);
        $data = $req;
        return $data;
    }

    static function getUtilisateurAccount($userAccount) {

        global $db;
        $userAccount = str_secur($userAccount);

        $req = $db->fetch('SELECT * FROM user WHERE LOGIN_USER = ?', [$userAccount], false);
        return $req;
    }

    static function getUtilisateurRole($userAccount) {

        global $db;
        $userAccount = str_secur($userAccount);

        $req = $db->fetch('SELECT * FROM user,role WHERE LOGIN_USER = ? AND user.ID_ROLE=role.ID_ROLE',
         [$userAccount], false);
        return $req;
    }
    // MODIFICATION DU MOT DE PASSE
    static function updateUserMdp($mot_de_passe, $id_user)
    {
        global $db;

        $id_user = str_secur($id_user);
        $curentUser = new user($id_user);

           $reqProduct = $db->fetch('
                UPDATE `user` SET `MDP_USER` = ? WHERE `user`.`ID_USER` = ?',[$mot_de_passe, $id_user], false);

            return $reqProduct;

    }
}
