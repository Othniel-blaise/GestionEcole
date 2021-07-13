<?php

/**
 * 
 */
class Localite
{
    public $CODE_LOCALITE;
    PUBLIC $LIBELLE_LOCALITE;
    
    function __construct($CODE_LOCALITE)
    {
        global $db;

        $CODE_LOCALITE = str_secur($CODE_LOCALITE);

        $req = $db->fetch('SELECT * FROM LOCALITE WHERE CODE_LOCALITE = ?', [$CODE_LOCALITE], false);
        $data = $req;

        $this->CODE_LOCALITE = $CODE_LOCALITE;
        $this->CODE_LOCALITE = $data['CODE_LOCALITE'];
        
    }

       static function AJOUT_LOCALITE($LIBELLE_LOCALITE) {

        global $db;

        $req = $db->fetch('INSERT INTO LOCALITE (LIBELLE_LOCALITE) VALUES (?)', [$LIBELLE_LOCALITE], false);
        return $req;

    }

        static function LISTE_LOCALITE() {

        global $db;

        $req = $db->fetch('SELECT * FROM `LOCALITE`', [], true);
        return $req;

    }
    
    //recherche par localite

    static function getbylocalite($CODE_LOCALITE) {

        global $db;
        $CODE_LOCALITE = str_secur($CODE_LOCALITE);

        $req = $db->fetch('SELECT * FROM bureau_executif,poste,association,localite WHERE poste.CODE_POSTE=bureau_executif.CODE_POSTE AND poste.CODE_POSTE = 1 AND association.CODE_ASSOCIATION=bureau_executif.CODE_ASSOCIATION AND localite.CODE_LOCALITE = association.CODE_LOCALITE and localite.CODE_LOCALITE= 1 = ?', [$CODE_LOCALITE], false);
        return $req;
    }

    static function SUPPRIMER_LOCALITE($CODE_LOCALITE)
    {
        global $db;

        $CODE_LOCALITE = str_secur($CODE_LOCALITE);

        $req = $db->fetch('
            DELETE 
            FROM LOCALITE  
            WHERE CODE_LOCALITE= ?
            ',
            [$CODE_LOCALITE], false);
        $data = $req;
        return $data;
    }


     static function MODIFIER_LOCALITE($LIBELLE_LOCALITE, $CODE_LOCALITE)
    {
        global $db;

        $CODE_LOCALITE = str_secur($CODE_LOCALITE);
        $LIBELLE_LOCALITE = str_secur($LIBELLE_LOCALITE);
        $curentLOCALITE = new LOCALITE($CODE_LOCALITE);

        if (($curentLOCALITE->CODE_LOCALITE != null) )
        {
           $reqProduct = $db->fetch('
                UPDATE `LOCALITE` SET `CODE_LOCALITE` = ?, `LIBELLE_LOCALITE` = ? WHERE `LOCALITE`.`CODE_LOCALITE` = ?',[$LIBELLE_LOCALITE,], false);

            return $reqProduct;

        }else
        {
            echo 'LOCALITE INEXISTANT';
        }

    }
}