<?php

/**
 * 
 */
class anneeScolaire
{
    public $ID_ANNEE_SCOLARITE;
    PUBLIC $LIBELLE_ANNEE_SCOLAIRE;
    function __construct($ID_ANNEE_SCOLARITE)
    {
        global $db;

        $ID_ANNEE_SCOLARITE = str_secur($ID_ANNEE_SCOLARITE);

        $req = $db->fetch('SELECT * FROM annee_scolaire WHERE ID_ANNEE_SCOLARITE = ?', [$ID_ANNEE_SCOLARITE], false);
        $data = $req;

        $this->ID_ANNEE_SCOLARITE = $ID_ANNEE_SCOLARITE;
        $this->LIBELLE_ANNEE_SCOLAIRE = $data['LIBELLE_ANNEE_SCOLAIRE'];

        
    }

       static function AJOUT_ANNEE($LIBELLE_ANNEE_SCOLAIRE) {

        global $db;

        $req = $db->fetch('INSERT INTO annee_scolaire (LIBELLE_ANNEE_SCOLAIRE) VALUES (?)', [$LIBELLE_ANNEE_SCOLAIRE], false);
        return $req;

    }

    

        static function LISTE_ANNEE() {

        global $db;
        $annee= anneescolaire();

        $req = $db->fetch('SELECT ID_ANNEE_SCOLARITE FROM `annee_scolaire` WHERE LIBELLE_ANNEE_SCOLAIRE= "'.$annee.'"', [], true);
        return $req;

    }

    static function LISTE_DES_ANNEE() {

        global $db;

        $req = $db->fetch('SELECT * FROM `annee_scolaire`', [], true);
        return $req;

    }

    static function ID_ANNEE() {

        global $db;

        $req = $db->fetch('SELECT * FROM `annee_scolaire`ORDER BY ID_ANNEE_SCOLARITE DESC', [], true);
        return $req;

    }

}
