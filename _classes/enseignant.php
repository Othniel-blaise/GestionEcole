<?php

/**
 * 
 */
class enseignant
{
    public $ID_ENS;
    PUBLIC $NOM_ENS;
    public $PRENOM_ENS;
    PUBLIC $MATRICULE_ENS;
    public $NBRE_ENFANTS;
    public $FONCTION;
    PUBLIC $ANNEE_ENTRE;
    public $NUMERO_CNPS;
    PUBLIC $MONTANT_MENSUEL;
    public $MONTANT_ANNUEL;
    public $PHOTO;
    public $NUMERO_TEL;
    public $SITUATION_FAMILIALE;
    
    function __construct($ID_ENS)
    {
        global $db;

        $ID_ENS = str_secur($ID_ENS);

        $req = $db->fetch('SELECT * FROM enseignant WHERE ID_ENS = ?', [$ID_ENS], false);
        $data = $req;

        $this->ID_ENS = $ID_ENS;
        $this->NOM_ENS = $data['NOM_ENS'];
        $this->PRENOM_ENS = $data['PRENOM_ENS'];
        $this->MATRICULE_ENS = $data['MATRICULE_ENS'];
        $this->NBRE_ENFANTS = $data['NBRE_ENFANTS'];
        $this->FONCTION = $data['FONCTION'];
        $this->ANNEE_ENTRE = $data['ANNEE_ENTRE'];
        $this->NUMERO_CNPS = $data['NUMERO_CNPS'];
        $this->MONTANT_MENSUEL = $data['MONTANT_MENSUEL'];
        $this->MONTANT_ANNUEL = $data['MONTANT_ANNUEL'];
        $this->PHOTO = $data['PHOTO'];
        $this->NUMERO_TEL = $data['NUMERO_TEL'];
        $this->SITUATION_FAMILIALE = $data['SITUATION_FAMILIALE'];
        $this->STATUT = $data['STATUT'];
        $this->CLASSE = $data['CLASSE'];
        
    }

       static function AJOUT_ENSEI($NOM_ENS,$PRENOM_ENS,$MATRICULE_ENS,$NBRE_ENFANTS,$FONCTION,$ANNEE_ENTRE,$NUMERO_CNPS,$MONTANT_MENSUEL,$MONTANT_ANNUEL,$PHOTO,$NUMERO_TEL,$SITUATION_FAMILIALE,$STATUT,$CLASSE) {

        global $db;

        $req = $db->fetch('INSERT INTO enseignant (NOM_ENS,PRENOM_ENS,MATRICULE_ENS,NBRE_ENFANTS,FONCTION,ANNEE_ENTRE,NUMERO_CNPS,MONTANT_MENSUEL,MONTANT_ANNUEL,PHOTO,NUMERO_TEL,SITUATION_FAMILIALE,STATUT,CLASSE) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?)', [$NOM_ENS,$PRENOM_ENS,$MATRICULE_ENS,$NBRE_ENFANTS,$FONCTION,$ANNEE_ENTRE,$NUMERO_CNPS,$MONTANT_MENSUEL,$MONTANT_ANNUEL,$PHOTO,$NUMERO_TEL,$SITUATION_FAMILIALE,$STATUT,$CLASSE], false);
        return $req;

    }

    

        static function LISTE_ENSEI() {

        global $db;
       $annee= anneescolaire();

        $req = $db->fetch('SELECT * FROM `enseignant`,annee_scolaire where enseignant.ID_ANNEE_SCOLARITE=annee_scolaire.ID_ANNEE_SCOLARITE AND LIBELLE_ANNEE_SCOLAIRE = "'.$annee.'" ORDER BY LIBELLE_ANNEE_SCOLAIRE DESC', [], true);
        return $req;

    }

    static function LISTE() {

        global $db;

        $req = $db->fetch('SELECT * FROM `enseignant` WHERE STATUT = 1 ', [], true);
        return $req;

    }

    static function TOTAL_ANNUEL() {

        global $db;

        $req = $db->fetch('SELECT SUM(MONTANT_ANNUEL) as annuel FROM `enseignant` WHERE STATUT = 1 ', [], true);
        return $req;

    }

    static function LISTE_INACTIF() {

        global $db;

        $req = $db->fetch('SELECT * FROM `enseignant` WHERE STATUT = 0 ', [], true);
        return $req;

    }

    static function LIST_ENSEIGNANT($ID_ENS) {

        global $db;

        $req = $db->fetch('SELECT * FROM `enseignant` WHERE ID_ENS = ? ', [$ID_ENS], true);
        return $req;

    }

    static function LISTE_ENSEIGNANT_TOUS() {

        global $db;
       $annee= anneescolaire();

        $req = $db->fetch('SELECT * FROM `enseignant`,annee_scolaire where  enseignant.ID_ANNEE_SCOLARITE=annee_scolaire.ID_ANNEE_SCOLARITE AND STATUT = 0 ORDER BY NOM,PRENOM ASC', [], true);
        return $req;

    }

    static function MODIF_STATUT($STATUT,$ID_ENS)
    {
        global $db;
    
           $reqProduct = $db->fetch('
                UPDATE `enseignant` SET `STATUT` = ? WHERE ID_ENS= ? ',[$STATUT,$ID_ENS], false);
    
            return $reqProduct;
    
    }



    static function INFO_ENSEIGNANT($ID_ENS) {

        global $db;

        $req = $db->fetch('SELECT * FROM enseignant  where ID_ENS= ?' , [$ID_ENS], true);
        return $req;

    }




     //Supprimer un utilisateur de la bd
     static function deleteOneEleve($ID_ENS)
     {
         global $db;
 
         $ID_ENS = str_secur($ID_ENS);
 
         $req = $db->fetch('
             DELETE 
             FROM eleve  
             WHERE ID_ENS = ?
             ',
             [$ID_ENS], false);
         $data = $req;
         return $data;
     }






static function MODIFICATION_ENSEIGNANT($NOM_ENS, $PRENOM_ENS, $MATRICULE_ENS, $NBRE_ENFANTS,$FONCTION, $ANNEE_ENTRE,$NUMERO_CNPS,$MONTANT_MENSUEL,$MONTANT_ANNUEL,$NUMERO_TEL,$SITUATION_FAMILIALE,$CLASSE,$ID_ENS)
{
    global $db;

       $reqProduct = $db->fetch('
            UPDATE `enseignant` SET `NOM_ENS` = ?, `PRENOM_ENS` = ?,`MATRICULE_ENS` = ?, `NBRE_ENFANTS` = ?, `FONCTION` = ?, `ANNEE_ENTRE` = ?,`NUMERO_CNPS` = ?, `MONTANT_MENSUEL` = ?, `MONTANT_ANNUEL` = ?, `NUMERO_TEL` = ?, `SITUATION_FAMILIALE` = ?, `CLASSE` = ?  WHERE `enseignant`.`ID_ENS` = ?',[$NOM_ENS, $PRENOM_ENS, $MATRICULE_ENS, $NBRE_ENFANTS,$FONCTION, $ANNEE_ENTRE,$NUMERO_CNPS,$MONTANT_MENSUEL,$MONTANT_ANNUEL,$NUMERO_TEL,$SITUATION_FAMILIALE,$CLASSE,$ID_ENS], false);

        return $reqProduct;

}


static function updateEnsPhoto($PHOTO,$ID_ENS)
{
    global $db;

    $ID_ENS = str_secur($ID_ENS);

    $curent = new enseignant($ID_ENS);

    if (($curent->ID_ENS != null) )
    {
       $reqProduct = $db->fetch('
            UPDATE `enseignant` SET `PHOTO` = ? WHERE `enseignant`.`ID_ENS` = ?',[$PHOTO,$ID_ENS], false);

        return $reqProduct;

    }

}


    // MODIFICATION D'UN ELEVE




}