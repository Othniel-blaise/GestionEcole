<?php

/**
 * 
 */
class section
{
    public $ID_SECTION;
    PUBLIC $LIBELLE_SECTION;
    public $FRAIS_ANNEXES;
    PUBLIC $SCOLARITE;
    public $NOM_ENSEI;
    PUBLIC $PRENOM_ENSEI;
    public $CONTACT_ENSEI;
    public $ANNEXE;
    public $DROIT_EXAMEN;
    function __construct($ID_SECTION)
    {
        global $db;

        $ID_SECTION = str_secur($ID_SECTION);

        $req = $db->fetch('SELECT * FROM section WHERE ID_SECTION = ?', [$ID_SECTION], false);
        $data = $req;

        $this->ID_SECTION = $ID_SECTION;
        $this->LIBELLE_SECTION = $data['LIBELLE_SECTION'];
        $this->FRAIS_ANNEXES = $data['FRAIS_ANNEXES'];
        $this->SCOLARITE = $data['SCOLARITE'];
        $this->NOM_ENSEI = $data['NOM_ENSEI'];
        $this->PRENOM_ENSEI = $data['PRENOM_ENSEI'];
        $this->CONTACT_ENSEI = $data['CONTACT_ENSEI'];
        $this->ANNEXE = $data['ANNEXE'];
        $this->DROIT_EXAMEN = $data['DROIT_EXAMEN'];
        
    }

       static function AJOUT_SECTION($LIBELLE_SECTION,$SCOLARITE) {

        global $db;

        $req = $db->fetch('INSERT INTO section (LIBELLE_SECTION,SCOLARITE,) VALUES (?,?)', [$LIBELLE_SECTION,$SCOLARITE], false);
        return $req;

    }

    

        static function LISTE_SECTION() {

        global $db;

        $req = $db->fetch('SELECT * FROM `section` ORDER BY ID_SECTION DESC', [], true);
        return $req;

    }

    static function MODIF_SECTION($LIBELLE_SECTION,$SCOLARITE,$ANNEXE,$DROIT_EXAMEN,$ID_SECTION)
    {
        global $db;

        $ID_SECTION = str_secur($ID_SECTION);

        $curent = new section($ID_SECTION);

        
           $reqProduct = $db->fetch('
                UPDATE `section` SET `LIBELLE_SECTION` = ?, `SCOLARITE` = ?, `ANNEXE` = ?, `DROIT_EXAMEN` = ? WHERE ID_SECTION = ? ',[$LIBELLE_SECTION,$SCOLARITE,$ANNEXE,$DROIT_EXAMEN,$ID_SECTION], false);

            return $reqProduct;

    }

    static function DROIT_EXAMEN() {

        global $db;

        $req = $db->fetch('SELECT * FROM `section` WHERE ID_SECTION = 9', [], true);
        return $req;

    }


   
}
