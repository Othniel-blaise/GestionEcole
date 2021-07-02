<?php

/**
 * 
 */
class TypeDocument
{
    public $ID_TYPE_DOCUMENT;
    PUBLIC $LIBELLE_TYPE_DOCUMENT;
    
    function __construct($ID_TYPE_DOCUMENT)
    {
        global $db;

        $ID_TYPE_DOCUMENT = str_secur($ID_TYPE_DOCUMENT);

        $req = $db->fetch('SELECT * FROM TYPE_DOCUMENT WHERE ID_TYPE_DOCUMENT = ?', [$ID_TYPE_DOCUMENT], false);
        $data = $req;

        $this->ID_TYPE_DOCUMENT = $ID_TYPE_DOCUMENT;
        $this->ID_TYPE_DOCUMENT = $data['ID_TYPE_DOCUMENT'];
        
    }

       static function AjoutTYPE_DOCUMENT($LIBELLE_TYPE_DOCUMENT) {

        global $db;

        $req = $db->fetch('INSERT INTO TYPE_DOCUMENT (LIBELLE_TYPE_DOCUMENT) VALUES (?)', [$LIBELLE_TYPE_DOCUMENT], false);
        return $req;

    }

        static function LISTE_TYPE_DOCUMENT() {

        global $db;

        $req = $db->fetch('SELECT * FROM `TYPE_DOCUMENT`', [], true);
        return $req;

    }

    static function SUPPRIMER_TYPE_DOCUMENT($ID_TYPE_DOCUMENT)
    {
        global $db;

        $ID_TYPE_DOCUMENT = str_secur($ID_TYPE_DOCUMENT);

        $req = $db->fetch('
            DELETE 
            FROM TYPE_DOCUMENT  
            WHERE ID_TYPE_DOCUMENT= ?
            ',
            [$ID_TYPE_DOCUMENT], false);
        $data = $req;
        return $data;
    }


     static function MODIFIER_TYPE_DOCUMENT($LIBELLE_TYPE_DOCUMENT, $ID_TYPE_DOCUMENT)
    {
        global $db;

        $ID_TYPE_DOCUMENT = str_secur($ID_TYPE_DOCUMENT);
        $LIBELLE_TYPE_DOCUMENT = str_secur($LIBELLE_TYPE_DOCUMENT);
        $curentTYPE_DOCUMENT = new TYPE_DOCUMENT($ID_TYPE_DOCUMENT);

        if (($curentTYPE_DOCUMENT->ID_TYPE_DOCUMENT != null) )
        {
           $reqProduct = $db->fetch('
                UPDATE `TYPE_DOCUMENT` SET `ID_TYPE_DOCUMENT` = ?, `LIBELLE_TYPE_DOCUMENT` = ? WHERE `TYPE_DOCUMENT`.`ID_TYPE_DOCUMENT` = ?',[$LIBELLE_TYPE_DOCUMENT,], false);

            return $reqProduct;

        }else
        {
            echo 'TYPE_DOCUMENT INEXISTANT';
        }

    }
}