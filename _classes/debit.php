<?php

/**
 * 
 */
class enseignant
{
    public $ID_ENS;
    public $NOM_ENS;
    public $PRENOM_ENS;
    public $MATRICULE_ENS;
    public $NBRE_ENFANTS;
    public $FONCTION;
    public $ANNEE_ENTRE;
    public $NUMERO_CNPS;
    public $MONTANT_MENSUEL;
    public $MONTANT_ANNUEL;
    public $PHOTO;
    public $NUMERO_TEL;
    public $SITUATION_FAMILIALE;

    public function __construct($ID_ENS)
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
    }

       public static function AJOUT_ENSEI($NOM_ENS, $PRENOM_ENS, $MATRICULE_ENS, $NBRE_ENFANTS, $FONCTION, $ANNEE_ENTRE, $NUMERO_CNPS, $MONTANT_MENSUEL, $MONTANT_ANNUEL, $PHOTO, $NUMERO_TEL, $SITUATION_FAMILIALE, $STATUT)
       {
           global $db;

           $req = $db->fetch('INSERT INTO enseignant (NOM_ENS,PRENOM_ENS,MATRICULE_ENS,NBRE_ENFANTS,FONCTION,ANNEE_ENTRE,NUMERO_CNPS,MONTANT_MENSUEL,MONTANT_ANNUEL,PHOTO,NUMERO_TEL,SITUATION_FAMILIALE,STATUT) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?)', [$NOM_ENS,$PRENOM_ENS,$MATRICULE_ENS,$NBRE_ENFANTS,$FONCTION,$ANNEE_ENTRE,$NUMERO_CNPS,$MONTANT_MENSUEL,$MONTANT_ANNUEL,$PHOTO,$NUMERO_TEL,$SITUATION_FAMILIALE,$STATUT], false);
           return $req;
       }
}