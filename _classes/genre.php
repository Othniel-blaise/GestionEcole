<?php

/**
 * 
 */
class Genre
{
    public $ID_GENRE;
    PUBLIC $LIBELLE_GENRE;
    
    function __construct($ID_GENRE)
    {
        global $db;

        $ID_GENRE = str_secur($ID_GENRE);

        $req = $db->fetch('SELECT * FROM GENRE WHERE ID_GENRE = ?', [$ID_GENRE], false);
        $data = $req;

        $this->ID_GENRE = $ID_GENRE;
        $this->ID_GENRE = $data['ID_GENRE'];
        
    }

       static function AjoutGENRE($LIBELLE_GENRE) {

        global $db;

        $req = $db->fetch('INSERT INTO GENRE (LIBELLE_GENRE) VALUES (?)', [$LIBELLE_GENRE], false);
        return $req;

    }

        static function LISTE_GENRE() {

        global $db;

        $req = $db->fetch('SELECT * FROM `GENRE`', [], true);
        return $req;

    }

    static function SUPPRIMER_GENRE($ID_GENRE)
    {
        global $db;

        $ID_GENRE = str_secur($ID_GENRE);

        $req = $db->fetch('
            DELETE 
            FROM GENRE  
            WHERE ID_GENRE= ?
            ',
            [$ID_GENRE], false);
        $data = $req;
        return $data;
    }


     static function MODIFIER_GENRE($LIBELLE_GENRE, $ID_GENRE)
    {
        global $db;

        $ID_GENRE = str_secur($ID_GENRE);
        $LIBELLE_GENRE = str_secur($LIBELLE_GENRE);
        $curentGENRE = new GENRE($ID_GENRE);

        if (($curentGENRE->ID_GENRE != null) )
        {
           $reqProduct = $db->fetch('
                UPDATE `GENRE` SET `ID_GENRE` = ?, `LIBELLE_GENRE` = ? WHERE `GENRE`.`ID_GENRE` = ?',[$LIBELLE_GENRE,], false);

            return $reqProduct;

        }else
        {
            echo 'GENRE INEXISTANT';
        }

    }
}