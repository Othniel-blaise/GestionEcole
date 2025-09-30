<?php

/**
 * 
 */
class ecole
{
    public $ID_ECOLE;
    PUBLIC $GROUPE_ECOLE;
    public $NOM_ECOLE;
    PUBLIC $TEL_ECOLE;
    public $DIRECTEUR_ECOLE;
    public $GEOGRAPHIQUE_ECOLE;
    public $MESSAGE_ECOLE;
    public $LOGO;
    function __construct($ID_ECOLE)
    {
        global $db;

        $ID_ECOLE = str_secur($ID_ECOLE);

        $req = $db->fetch('SELECT * FROM ecole WHERE ID_ECOLE = ?', [$ID_ECOLE], false);
        $data = $req;

        $this->ID_ECOLE = $ID_ECOLE;
        $this->GROUPE_ECOLE = $data['GROUPE_ECOLE'];
        $this->NOM_ECOLE = $data['NOM_ECOLE'];
        $this->TEL_ECOLE = $data['TEL_ECOLE'];
        $this->DIRECTEUR_ECOLE = $data['DIRECTEUR_ECOLE'];
        $this->GEOGRAPHIQUE_ECOLE = $data['GEOGRAPHIQUE_ECOLE'];
        $this->MESSAGE_ECOLE = $data['MESSAGE_ECOLE'];
        $this->LOGO = $data['LOGO'];
        
    }


static function MODIFICATION_ECOLE($GROUPE_ECOLE,$NOM_ECOLE,$TEL_ECOLE, $DIRECTEUR_ECOLE,$GEOGRAPHIQUE_ECOLE,$MESSAGE_ECOLE)
{
    global $db;

       $reqProduct = $db->fetch('
            UPDATE `ecole` SET `GROUPE_ECOLE` = ?,`NOM_ECOLE` = ?,`TEL_ECOLE` = ?,`DIRECTEUR_ECOLE` = ?, `GEOGRAPHIQUE_ECOLE` = ?,`MESSAGE_ECOLE` = ?  WHERE `ecole`.`ID_ECOLE` = 1',[$GROUPE_ECOLE,$NOM_ECOLE,$TEL_ECOLE, $DIRECTEUR_ECOLE,$GEOGRAPHIQUE_ECOLE,$MESSAGE_ECOLE], false);

        return $reqProduct;

}

static function MODIFICATION_ECOLE_LOGO($GROUPE_ECOLE,$NOM_ECOLE,$TEL_ECOLE, $DIRECTEUR_ECOLE,$GEOGRAPHIQUE_ECOLE,$MESSAGE_ECOLE,$LOGO)
{
    global $db;

       $reqProduct = $db->fetch('
            UPDATE `ecole` SET `GROUPE_ECOLE` = ?,`NOM_ECOLE` = ?,`TEL_ECOLE` = ?,`DIRECTEUR_ECOLE` = ?, `GEOGRAPHIQUE_ECOLE` = ?,`MESSAGE_ECOLE` = ?, `LOGO` = ?  WHERE `ecole`.`ID_ECOLE` = 1',[$GROUPE_ECOLE,$NOM_ECOLE,$TEL_ECOLE, $DIRECTEUR_ECOLE,$GEOGRAPHIQUE_ECOLE,$MESSAGE_ECOLE,$LOGO], false);

        return $reqProduct;

}

static function MODIFICATION_CODE($DATE_REABON,$CODE)
{
    global $db;

       $reqProduct = $db->fetch('
            UPDATE `ecole` SET `DATE_REABON` = ?,`CODE` = ? WHERE `ecole`.`ID_ECOLE` = 1',[$DATE_REABON,$CODE], false);

        return $reqProduct;

}

static function ECOLE_INFO() {

    global $db;

    $req = $db->fetch('SELECT * FROM `ecole` WHERE ID_ECOLE = 1 ', [], true);
    return $req;

}

}

