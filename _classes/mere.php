<?php

/**
 * 
 */
class mere
{
    public $ID_MERE;
    PUBLIC $MER_NOM;
    public $MER_PRENOM;
    PUBLIC $MER_NATIONALITE;
    public $MER_CONTACT;
    PUBLIC $MER_PROFESSION;
    PUBLIC $MER_RESIDENCE;
    
    function __construct($ID_MERE)
    {
        global $db;

        $ID_MERE = str_secur($ID_MERE);

        $req = $db->fetch('SELECT * FROM mere WHERE ID_MERE = ?', [$ID_MERE], false);
        $data = $req;

        $this->ID_MERE = $ID_MERE;
        $this->MER_NOM = $data['MER_NOM'];
        $this->MER_PRENOM = $data['MER_PRENOM'];
        $this->MER_NATIONALITE = $data['MER_NATIONALITE'];
        $this->MER_CONTACT = $data['MER_CONTACT'];
        $this->MER_PROFESSION = $data['MER_PROFESSION'];
        $this->MER_RESIDENCE = $data['MER_RESIDENCE'];
        
        
        
    }

    static function AJOUT_MERE($MER_NOM,$MER_PRENOM,$MER_NATIONALITE,$MER_CONTACT,$MER_PROFESSION,$MER_RESIDENCE) {

        global $db;

        $req = $db->fetch('INSERT INTO mere (MER_NOM,MER_PRENOM,MER_NATIONALITE,MER_CONTACT,MER_PROFESSION,MER_RESIDENCE) VALUES (?,?,?,?,?,?)', [$MER_NOM,$MER_PRENOM,$MER_NATIONALITE,$MER_CONTACT,$MER_PROFESSION,$MER_RESIDENCE], false);
        return $req;

    }

    

        static function LISTE_MERE() {

        global $db;

        $req = $db->fetch('SELECT * FROM `mere` ORDER BY MER_NOM,MER_PRENOM DESC', [], true);
        return $req;

    }


     //Supprimer un utilisateur de la bd
     static function deleteOneMere($ID_MERE)
     {
         global $db;
 
         $id = str_secur($ID_MERE);
 
         $req = $db->fetch('
             DELETE 
             FROM mere  
             WHERE ID_MERE = ?
             ',
             [$ID_MERE], false);
         $data = $req;
         return $data;
     }



   //recherche avec CODE_ASSOCIATION
   static function GET_BY_ID_MERE($ID_MERE){

   global $db;
    $req = $db->fetch('SELECT * FROM mere WHERE ID_MERE = ?', [$ID_MERE], false);
    return $req;

}

     
    // MODIFICATION D'UNE mere
    static function MODIF_MERE($MER_NOM,$MER_PRENOM, $MER_NATIONALITE,$MER_CONTACT,$MER_PROFESSION,$MER_RESIDENCE,$ID_MERE)
    {
        global $db;

        $ID_MERE = str_secur($ID_MERE);

        $curent = new mere($ID_MERE);

        
           $reqProduct = $db->fetch('
                UPDATE `mere` SET `MER_NOM` = ?,`MER_PRENOM` = ? , `MER_NATIONALITE` = ?, `MER_CONTACT` = ?, `MER_PROFESSION` = ? , `MER_RESIDENCE` = ? WHERE `mere`.`ID_MERE` = ?',[$MER_NOM,$MER_PRENOM,$MER_NATIONALITE,$MER_CONTACT,$MER_PROFESSION,$MER_RESIDENCE ,$ID_MERE], false);

            return $reqProduct;

    }

    // MODIFICATION D'UNE ASSOCIATION
    static function MODIFICATION_ASSOCIATION($CODE_LOCALITE,$NOM_ASSOCIATION,$SIGLE_ASSOCIATION,$DATE_CREATION,$NUM_RECEPISE,$NB_ADHERENT,$OBJECTIF,$FINANCEMENT,$ACTIVITE_PHARE,$RAISON_SOCIALE,$CODE_ASSOCIATION)
    {
        global $db;

        $CODE_ASSOCIATION = str_secur($CODE_ASSOCIATION);

        $curentAssociation = new Association($CODE_ASSOCIATION);

        if (($curentAssociation->CODE_ASSOCIATION != null) )
        {
           $reqProduct = $db->fetch('
                UPDATE `association` SET `CODE_LOCALITE` = ?,`NOM_ASSOCIATION` = ?, `SIGLE_ASSOCIATION` = ?, `DATE_CREATION` = ?, `NUM_RECEPISE` = ?, `NB_ADHERENT` = ?, `OBJECTIF` = ?, `FINANCEMENT` = ?, `ACTIVITE_PHARE` = ?,`RAISON_SOCIALE` = ? WHERE `association`.`CODE_ASSOCIATION` = ?',[$CODE_LOCALITE, $NOM_ASSOCIATION,$SIGLE_ASSOCIATION,$DATE_CREATION,$NUM_RECEPISE,$NB_ADHERENT,$OBJECTIF,$FINANCEMENT,$ACTIVITE_PHARE,$RAISON_SOCIALE,$CODE_ASSOCIATION], false);

            return $reqProduct;

        }else
        {
            echo 'Association inexsistante';
        }

    }
}
