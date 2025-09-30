<?php

/**
 * 
 */
class salle
{
    public $ID_SALLE;
    PUBLIC $LIBELLE_SALLE;
    public $ENSEIGNANT;
    PUBLIC $CONTACT;
    function __construct($ID_SALLE)
    {
        global $db;

        $ID_SALLE = str_secur($ID_SALLE);

        $req = $db->fetch('SELECT * FROM salle WHERE ID_SALLE = ?', [$ID_SALLE], false);
        $data = $req;

        $this->ID_SALLE = $ID_SALLE;
        $this->LIBELLE_SALLE = $data['LIBELLE_SALLE'];
        $this->ENSEIGNANT = $data['ENSEIGNANT'];
        $this->CONTACT = $data['CONTACT'];
       
        
    }

       static function AJOUT_SALLE($LIBELLE_SALLE,$ENSEIGNANT,$CONTACT) {

        global $db;

        $req = $db->fetch('INSERT INTO salle (LIBELLE_SALLE, ENSEIGNANT, CONTACT) VALUES (?,?,?)', [$LIBELLE_SALLE,$ENSEIGNANT,$CONTACT], false);
        return $req;

    }

    static function LISTE_ELEVE($SALLE,$CLASSE) {

        global $db;
       $annee= anneescolaire();

        $req = $db->fetch('SELECT * FROM `eleve`,`section`,annee_scolaire,salle where salle.ID_SALLE=eleve.SALLE AND salle.ID_SALLE = ? AND section.ID_SECTION = ? AND eleve.ID_SECTION=section.ID_SECTION AND eleve.ID_ANNEE_SCOLARITE=annee_scolaire.ID_ANNEE_SCOLARITE AND LIBELLE_ANNEE_SCOLAIRE = "'.$annee.'" ORDER BY LIBELLE_ANNEE_SCOLAIRE DESC', [$SALLE,$CLASSE], true);
        return $req;

    }

    

        static function LISTE_SALLE() {

        global $db;

        $req = $db->fetch('SELECT * FROM `salle` ORDER BY ID_SALLE ASC', [], true);
        return $req;

    }

    static function SALLE_ELEVE($ID_ELEVE) {

        global $db;

        $req = $db->fetch('SELECT * FROM `salle`, `eleve` WHERE eleve.SALLE = salle.ID_SALLE AND ID_ELEVE = ? ', [$ID_ELEVE], true);
        return $req;

    }

    static function MODIF_SALLE($LIBELLE_SALLE,$ENSEIGNANT,$CONTACT,$ID_SALLE)
    {
        global $db;

        $ID_SALLE = str_secur($ID_SALLE);

        $curent = new section($ID_SALLE);

        
           $reqProduct = $db->fetch('
                UPDATE `salle` SET `LIBELLE_SALLE` = ?, `ENSEIGNANT` = ?, `CONTACT` = ?  WHERE ID_SALLE = ? ',[$LIBELLE_SALLE,$ENSEIGNANT,$CONTACT,$ID_SALLE], false);

            return $reqProduct;

    }

    static function deleteOneSalle($ID_SALLE)
    {
        global $db;

        $id = str_secur($ID_SALLE);

        $req = $db->fetch('
            DELETE 
            FROM salle  
            WHERE ID_SALLE = ?
            ',
            [$ID_SALLE], false);
        $data = $req;
        return $data;
    }

   
}
