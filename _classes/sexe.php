<?php


class Sexe
{

    public  $id_sexe;
    public  $libelle_sexe;
    

    function __construct($ID_SEXE) {

        global $db;

        $id_sexe = str_secur($id_sexe);

        $req = $db->fetch('SELECT * FROM sexe WHERE ID_SEXE = ?', [$id_sexe], false);
        $data = $req;

        $this->ID_SEXE = $ID_SEXE;
       

    }


    //requete dans une founction qui permet d'avoir la liste de tous les sexe 
    static function LISTE_SEXE() {

        global $db;

        $req = $db->fetch('SELECT * FROM `sexe`', [], true);
        return $req;

    }

   
}