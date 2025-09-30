<?php

/**
 * 
 */
class pere
{
    public $ID_PERE;
    PUBLIC $PER_NOM;
    public $PER_PRENOM;
    PUBLIC $PER_NATIONALITE;
    public $PER_CONTACT;
    PUBLIC $PER_PROFESSION;
    PUBLIC $PER_RESIDENCE;
    
    function __construct($ID_PERE)
    {
        global $db;

        $ID_PERE = str_secur($ID_PERE);

        $req = $db->fetch('SELECT * FROM pere WHERE ID_PERE = ?', [$ID_PERE], false);
        $data = $req;

        $this->ID_PERE = $ID_PERE;
        $this->PER_NOM = $data['PER_NOM'];
        $this->PER_PRENOM = $data['PER_PRENOM'];
        $this->PER_NATIONALITE = $data['PER_NATIONALITE'];
        $this->PER_CONTACT = $data['PER_CONTACT'];
        $this->PER_PROFESSION = $data['PER_PROFESSION'];
        $this->PER_RESIDENCE = $data['PER_RESIDENCE'];
       
        
        
    }

       static function AJOUT_PERE($PER_NOM,$PER_PRENOM,$PER_NATIONALITE,$PER_CONTACT,$PER_PROFESSION,$PER_RESIDENCE) {

        global $db;

        $req = $db->fetch('INSERT INTO pere (PER_NOM,PER_PRENOM,PER_NATIONALITE,PER_CONTACT,PER_PROFESSION,PER_RESIDENCE) VALUES (?,?,?,?,?,?)', [$PER_NOM,$PER_PRENOM,$PER_NATIONALITE,$PER_CONTACT,$PER_PROFESSION,$PER_RESIDENCE], false);
        return $req;

    }

    

        static function LISTE_PERE() {

        global $db;

        $req = $db->fetch('SELECT * FROM `pere` ORDER BY PER_NOM, PER_PRENOM desc', [], true);
        return $req;

    }

         //Supprimer un per de la bd
         static function deleteOnePere($ID_PERE)
         {
             global $db;
     
             $id = str_secur($ID_PERE);
     
             $req = $db->fetch('
                 DELETE 
                 FROM pere  
                 WHERE ID_PERE = ?
                 ',
                 [$ID_PERE], false);
             $data = $req;
             return $data;
         }

   static function GET_BY_ID_PERE($ID_PERE){

   global $db;
    $req = $db->fetch('SELECT * FROM pere WHERE ID_PERE = ?', [$ID_PERE], false);
    return $req;

}

static function MODIF_PERE($PER_NOM,$PER_PRENOM,$PER_NATIONALITE,$PER_CONTACT,$PER_PROFESSION,$PER_RESIDENCE,$ID_PERE)
{
    global $db;

    $ID_PERE = str_secur($ID_PERE);

    $curent = new pere($ID_PERE);
       $reqProduct = $db->fetch('
            UPDATE `pere` SET `PER_NOM` = ?,`PER_PRENOM` = ?,   `PER_NATIONALITE` = ?, `PER_CONTACT` = ?, `PER_PROFESSION` = ? , `PER_RESIDENCE` = ? WHERE `pere`.`ID_PERE` = ?',[$PER_NOM,$PER_PRENOM,$PER_NATIONALITE,$PER_CONTACT,$PER_PROFESSION,$PER_RESIDENCE,$ID_PERE], false);

        return $reqProduct;

}

}
