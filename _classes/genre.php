<?php

/**
 * 
 */
class Genre
{
    public $CODE_GENRE;
    PUBLIC $LIBELLE_GENRE;
    
    function __construct($CODE_GENRE)
    {
        global $db;

        $CODE_GENRE = str_secur($CODE_GENRE);

        $req = $db->fetch('SELECT * FROM GENRE WHERE CODE_GENRE = ?', [$CODE_GENRE], false);
        $data = $req;

        $this->CODE_GENRE = $CODE_GENRE;
        $this->CODE_GENRE = $data['CODE_GENRE'];
        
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

    static function SUPPRIMER_GENRE($CODE_GENRE)
    {
        global $db;

        $CODE_GENRE = str_secur($CODE_GENRE);

        $req = $db->fetch('
            DELETE 
            FROM GENRE  
            WHERE CODE_GENRE= ?
            ',
            [$CODE_GENRE], false);
        $data = $req;
        return $data;
    }


     static function MODIFIER_GENRE($LIBELLE_GENRE, $CODE_GENRE)
    {
        global $db;

        $CODE_GENRE = str_secur($CODE_GENRE);
        $LIBELLE_GENRE = str_secur($LIBELLE_GENRE);
        $curentGENRE = new GENRE($CODE_GENRE);

        if (($curentGENRE->CODE_GENRE != null) )
        {
           $reqProduct = $db->fetch('
                UPDATE `GENRE` SET `CODE_GENRE` = ?, `LIBELLE_GENRE` = ? WHERE `GENRE`.`CODE_GENRE` = ?',[$LIBELLE_GENRE,], false);

            return $reqProduct;

        }else
        {
            echo 'GENRE INEXISTANT';
        }

    }
}