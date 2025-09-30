<?php

/**
 * 
 */
class paiement
{
    public $ID_PAIEMENT;
    PUBLIC $ID_ELEVE;
    public $ID_VERSEMENT;
    PUBLIC $ID_ANNEE_SCOLARITE;
    public $DATE_PAIEMENT;
    PUBLIC $MONTANT_PAIEMENT;
    function __construct($ID_PAIEMENT)
    {
        global $db;

        $ID_PAIEMENT = str_secur($ID_PAIEMENT);

        $req = $db->fetch('SELECT * FROM paiement WHERE ID_PAIEMENT = ?', [$ID_PAIEMENT], false);
        $data = $req;

        $this->ID_PAIEMENT = $ID_PAIEMENT;
        $this->ID_ELEVE = $data['ID_ELEVE'];
        $this->ID_VERSEMENT = $data['ID_VERSEMENT'];
        $this->ID_ANNEE_SCOLARITE = $data['ID_ANNEE_SCOLARITE'];
        $this->DATE_PAIEMENT = $data['DATE_PAIEMENT'];
        $this->MONTANT_PAIEMENT = $data['MONTANT_PAIEMENT'];

        
    }

       static function AJOUT_PAIEMENT($ID_ELEVE,$ID_VERSEMENT,$ID_ANNEE_SCOLARITE,$DATE_PAIEMENT,$MONTANT_PAIEMENT) {

        global $db;

        $req = $db->fetch('INSERT INTO paiement (ID_ELEVE,ID_VERSEMENT,ID_ANNEE_SCOLARITE,DATE_PAIEMENT,MONTANT_PAIEMENT) VALUES (?,?,?,?,?)', [$ID_ELEVE,$ID_VERSEMENT,$ID_ANNEE_SCOLARITE,$DATE_PAIEMENT,$MONTANT_PAIEMENT], false);
        return $req;

    }

    

        static function LISTE_VERSEMENT_ELEVE($ID_ELEVE) {

        global $db;

        $annee= anneescolaire();

        $req = $db->fetch('SELECT * FROM eleve, paiement, type_de_versement,annee_scolaire where annee_scolaire.ID_ANNEE_SCOLARITE=paiement.ID_ANNEE_SCOLARITE AND LIBELLE_ANNEE_SCOLAIRE = "'.$annee.'" AND eleve.ID_ELEVE=paiement.ID_ELEVE AND type_de_versement.ID_VERSEMENT=paiement.ID_VERSEMENT AND eleve.ID_ELEVE= ?', [$ID_ELEVE], true);
        return $req;

    }

    static function LISTE_PAIEMENT_ELEVE($ID_ELEVE,$ID_ANNEE_SCOLARITE) {

        global $db;

        $req = $db->fetch('SELECT * FROM eleve, paiement, type_de_versement,annee_scolaire where annee_scolaire.ID_ANNEE_SCOLARITE=paiement.ID_ANNEE_SCOLARITE AND eleve.ID_ELEVE=paiement.ID_ELEVE AND type_de_versement.ID_VERSEMENT=paiement.ID_VERSEMENT AND eleve.ID_ELEVE= ?  AND annee_scolaire.ID_ANNEE_SCOLARITE = ?', [$ID_ELEVE,$ID_ANNEE_SCOLARITE], true);
        return $req;

    }

    static function LISTE_PAIEMENT_ELEVE_BY_MATRI($ID_ELEVE,$ID_ANNEE_SCOLARITE) {

        global $db;

        $req = $db->fetch('SELECT * FROM eleve, paiement, type_de_versement,annee_scolaire where annee_scolaire.ID_ANNEE_SCOLARITE=paiement.ID_ANNEE_SCOLARITE AND eleve.ID_ELEVE=paiement.ID_ELEVE AND type_de_versement.ID_VERSEMENT=paiement.ID_VERSEMENT AND eleve.MATRICULE_ECOLE= ?  AND annee_scolaire.ID_ANNEE_SCOLARITE = ?', [$ID_ELEVE,$ID_ANNEE_SCOLARITE], true);
        return $req;

    }

    static function LISTE_PAIEMENT_ELEVE_BY_MATRI_TOTAL($ID_ELEVE,$ID_ANNEE_SCOLARITE) {

        global $db;

        $req = $db->fetch('SELECT SUM(MONTANT_PAIEMENT) as total FROM eleve, paiement, type_de_versement,annee_scolaire where annee_scolaire.ID_ANNEE_SCOLARITE=paiement.ID_ANNEE_SCOLARITE AND eleve.ID_ELEVE=paiement.ID_ELEVE AND type_de_versement.ID_VERSEMENT=paiement.ID_VERSEMENT AND eleve.MATRICULE_ECOLE= ?  AND annee_scolaire.ID_ANNEE_SCOLARITE = ?', [$ID_ELEVE,$ID_ANNEE_SCOLARITE], true);
        return $req;

    }


    static function deleteOnePaiement($ID_PAIEMENT)
    {
        global $db;

        $ID_PAIEMENT = str_secur($ID_PAIEMENT);

        $req = $db->fetch('
            DELETE 
            FROM paiement  
            WHERE ID_PAIEMENT = ?
            ',
            [$ID_PAIEMENT], false);
        $data = $req;
        return $data;
    }

    static function LISTE_VERSEMENT_ANNEE_SCOLAIRE($ID_ANNEE_SCOLARITE,$id_versement,$id_section) {

        global $db;

        $id_versement = $_POST['id_versement'];
        $id_section = $_POST['id_section'];
        $req = $db->fetch('SELECT * FROM eleve,section,paiement, type_de_versement,annee_scolaire where annee_scolaire.ID_ANNEE_SCOLARITE=paiement.ID_ANNEE_SCOLARITE AND eleve.ID_ELEVE=paiement.ID_ELEVE AND type_de_versement.ID_VERSEMENT=paiement.ID_VERSEMENT AND eleve.ID_SECTION=section.ID_SECTION AND paiement.ID_ANNEE_SCOLARITE= ?  AND type_de_versement.ID_VERSEMENT= ? AND section.ID_SECTION = ?', [$ID_ANNEE_SCOLARITE,$id_versement,$id_section], true);
        return $req;

    }

    static function LISTE_VERSEMENT_ANNEE_SCOLAIRE_SOMME($ID_ANNEE_SCOLARITE,$id_versement,$id_section) {

        global $db;

        $id_versement = $_POST['id_versement'];
        $id_section = $_POST['id_section'];
        $req = $db->fetch('SELECT SUM(MONTANT_PAIEMENT) as total FROM eleve,section,paiement, type_de_versement,annee_scolaire where annee_scolaire.ID_ANNEE_SCOLARITE=paiement.ID_ANNEE_SCOLARITE AND eleve.ID_ELEVE=paiement.ID_ELEVE AND type_de_versement.ID_VERSEMENT=paiement.ID_VERSEMENT AND eleve.ID_SECTION=section.ID_SECTION AND paiement.ID_ANNEE_SCOLARITE= ?  AND type_de_versement.ID_VERSEMENT= ? AND section.ID_SECTION = ?', [$ID_ANNEE_SCOLARITE,$id_versement,$id_section], true);
        return $req;

    }

    static function LISTE_VERSEMENT_ELEVE_TOUS() {

        global $db;

        $annee= anneescolaire();

        $req = $db->fetch('SELECT * FROM eleve, paiement, type_de_versement,annee_scolaire, section where eleve.ID_SECTION=section.ID_SECTION AND annee_scolaire.ID_ANNEE_SCOLARITE=paiement.ID_ANNEE_SCOLARITE AND LIBELLE_ANNEE_SCOLAIRE = "'.$annee.'" AND eleve.ID_ELEVE=paiement.ID_ELEVE AND type_de_versement.ID_VERSEMENT=paiement.ID_VERSEMENT ORDER BY DATE_PAIEMENT DESC', [], true);
        return $req;

    }

    static function LISTE_VERSEMENT_ELEVE_TOUS_PAIEMENT() {

        global $db;

        $annee= anneescolaire();

        $req = $db->fetch('SELECT sum(MONTANT_PAIEMENT) as total FROM eleve, paiement, type_de_versement,annee_scolaire where annee_scolaire.ID_ANNEE_SCOLARITE=paiement.ID_ANNEE_SCOLARITE  AND  LIBELLE_ANNEE_SCOLAIRE = "'.$annee.'" AND eleve.ID_ELEVE=paiement.ID_ELEVE  AND type_de_versement.ID_VERSEMENT=paiement.ID_VERSEMENT ORDER BY DATE_PAIEMENT DESC', [], true);
        return $req;

    }

    static function LISTE_VERSEMENT_ELEVE_TOUS_TOTAL() {

        global $db;

        $annee= anneescolaire();

        $req = $db->fetch('SELECT sum(MONTANT_PAIEMENT) as total FROM eleve, paiement, type_de_versement,annee_scolaire where annee_scolaire.ID_ANNEE_SCOLARITE=paiement.ID_ANNEE_SCOLARITE AND paiement.ID_VERSEMENT != 1 AND  LIBELLE_ANNEE_SCOLAIRE = "'.$annee.'" AND eleve.ID_ELEVE=paiement.ID_ELEVE AND eleve.ID_SECTION >= 4 AND type_de_versement.ID_VERSEMENT=paiement.ID_VERSEMENT ORDER BY DATE_PAIEMENT DESC', [], true);
        return $req;

    }

    static function LISTE_VERSEMENT_ELEVE_TOUS_TOTAL_MATERNELLE() {

        global $db;

        $annee= anneescolaire();

        $req = $db->fetch('SELECT sum(MONTANT_PAIEMENT) as total FROM eleve, paiement, type_de_versement,annee_scolaire where annee_scolaire.ID_ANNEE_SCOLARITE=paiement.ID_ANNEE_SCOLARITE AND paiement.ID_VERSEMENT != 1 AND LIBELLE_ANNEE_SCOLAIRE = "'.$annee.'" AND eleve.ID_ELEVE=paiement.ID_ELEVE AND  eleve.ID_SECTION <= 3 AND type_de_versement.ID_VERSEMENT=paiement.ID_VERSEMENT ORDER BY DATE_PAIEMENT DESC', [], true);
        return $req;

    }

    static function MONTANT_TOTAL_SCOLARITE_ANNEE_SCOLAIRE() {

        global $db;

        $annee= anneescolaire();

        $req = $db->fetch('SELECT SUM(section.SCOLARITE) as total FROM eleve,section,annee_scolaire where annee_scolaire.ID_ANNEE_SCOLARITE=eleve.ID_ANNEE_SCOLARITE AND eleve.ID_SECTION >= 4 AND LIBELLE_ANNEE_SCOLAIRE = "'.$annee.'" AND eleve.ID_SECTION=section.ID_SECTION', [], true);
        return $req;

    }

    static function MONTANT_TOTAL_SCOLARITE_ANNEE_SCOLAIRE_MATERNELLE() {

        global $db;

        $annee= anneescolaire();

        $req = $db->fetch('SELECT SUM(section.SCOLARITE) as total FROM eleve,section,annee_scolaire where annee_scolaire.ID_ANNEE_SCOLARITE=eleve.ID_ANNEE_SCOLARITE AND eleve.ID_SECTION <= 3 AND LIBELLE_ANNEE_SCOLAIRE = "'.$annee.'" AND eleve.ID_SECTION=section.ID_SECTION', [], true);
        return $req;

    }

  static function MONTANT_TOTAL_FOURNITURE_ANNEE_SCOLAIRE() {

            global $db;
    
            $annee= anneescolaire();
    
            $req = $db->fetch('SELECT SUM(section.FOURNITURE) as total FROM eleve,section,annee_scolaire where annee_scolaire.ID_ANNEE_SCOLARITE=eleve.ID_ANNEE_SCOLARITE AND LIBELLE_ANNEE_SCOLAIRE = "'.$annee.'" AND eleve.ID_SECTION=section.ID_SECTION', [], true);
            return $req;
    
        }

    static function MONTANT_TOTAL__ANNEXE_ANNEE_SCOLAIRE() {

        global $db;

        $annee= anneescolaire();

        $req = $db->fetch('SELECT SUM(section.ANNEXE) as total FROM eleve,section,annee_scolaire where annee_scolaire.ID_ANNEE_SCOLARITE=eleve.ID_ANNEE_SCOLARITE AND eleve.ID_SECTION >= 4 AND LIBELLE_ANNEE_SCOLAIRE = "'.$annee.'" AND eleve.ID_SECTION=section.ID_SECTION', [], true);
        return $req;

    }

    static function MONTANT_TOTAL__ANNEXE_ANNEE_SCOLAIRE_MATERNELLE() {

        global $db;

        $annee= anneescolaire();

        $req = $db->fetch('SELECT SUM(section.ANNEXE) as total FROM eleve,section,annee_scolaire where annee_scolaire.ID_ANNEE_SCOLARITE=eleve.ID_ANNEE_SCOLARITE AND eleve.ID_SECTION <= 3 AND LIBELLE_ANNEE_SCOLAIRE = "'.$annee.'" AND eleve.ID_SECTION=section.ID_SECTION', [], true);
        return $req;

    }



    static function MONTANT_VERSE($ID_ELEVE) {

        global $db;

        $annee= anneescolaire();

        $req = $db->fetch('SELECT SUM(MONTANT_PAIEMENT) as montant FROM eleve, paiement,annee_scolaire, type_de_versement where type_de_versement.ID_VERSEMENT =paiement.ID_VERSEMENT and annee_scolaire.ID_ANNEE_SCOLARITE=paiement.ID_ANNEE_SCOLARITE AND LIBELLE_ANNEE_SCOLAIRE = "'.$annee.'" AND eleve.ID_ELEVE=paiement.ID_ELEVE AND type_de_versement.ID_VERSEMENT != 1  AND  eleve.ID_ELEVE = ? ', [$ID_ELEVE], true);
        return $req;

    }
    static function MONTANT_VERSE_TOUT($ID_ELEVE) {

        global $db;

        $annee= anneescolaire();

        $req = $db->fetch('SELECT SUM(MONTANT_PAIEMENT) as montant FROM eleve, paiement,annee_scolaire, type_de_versement where type_de_versement.ID_VERSEMENT =paiement.ID_VERSEMENT and annee_scolaire.ID_ANNEE_SCOLARITE=paiement.ID_ANNEE_SCOLARITE AND LIBELLE_ANNEE_SCOLAIRE = "'.$annee.'" AND eleve.ID_ELEVE=paiement.ID_ELEVE  AND  eleve.ID_ELEVE = ? ', [$ID_ELEVE], true);
        return $req;

    }



    static function VERIFICATION_PAIEMENT($ID_SECTION,$ID_VERSEMENT,$ID_ANNEE_SCOLARITE) {

        global $db;

        $req = $db->fetch('SELECT * FROM eleve, paiement, type_de_versement,section, annee_scolaire where eleve.ID_ELEVE=paiement.ID_ELEVE 
        AND type_de_versement.ID_VERSEMENT=paiement.ID_VERSEMENT AND eleve.ID_SECTION=section.ID_SECTION AND annee_scolaire.ID_ANNEE_SCOLARITE=paiement.ID_ANNEE_SCOLARITE AND section.ID_SECTION =? AND type_de_versement.ID_VERSEMENT=? AND annee_scolaire.ID_ANNEE_SCOLARITE = ?', [$ID_SECTION,$ID_VERSEMENT,$ID_ANNEE_SCOLARITE], true);
        return $req;

    }

    static function VERIFICATION_PAIEMENT_AJOUR($MONTANT,$ID_SECTION,$ID_VERSEMENT,$ID_ANNEE_SCOLARITE) {

        global $db;

        $req = $db->fetch('SELECT * FROM eleve, paiement, type_de_versement,section, annee_scolaire where eleve.ID_ELEVE=paiement.ID_ELEVE AND paiement.MONTANT_PAIEMENT >= ?
        AND type_de_versement.ID_VERSEMENT=paiement.ID_VERSEMENT AND eleve.ID_SECTION=section.ID_SECTION AND annee_scolaire.ID_ANNEE_SCOLARITE=paiement.ID_ANNEE_SCOLARITE AND section.ID_SECTION =? AND type_de_versement.ID_VERSEMENT=? AND annee_scolaire.ID_ANNEE_SCOLARITE = ?', [$MONTANT,$ID_SECTION,$ID_VERSEMENT,$ID_ANNEE_SCOLARITE], true);
        return $req;

    }

    static function VERIFICATION_PAIEMENT_AJOUR_SOMME($MONTANT,$ID_SECTION,$ID_VERSEMENT,$ID_ANNEE_SCOLARITE) {

        global $db;

        $req = $db->fetch('SELECT Sum(MONTANT_PAIEMENT) as total FROM eleve, paiement, type_de_versement,section, annee_scolaire where eleve.ID_ELEVE=paiement.ID_ELEVE AND paiement.MONTANT_PAIEMENT >= ?
        AND type_de_versement.ID_VERSEMENT=paiement.ID_VERSEMENT AND eleve.ID_SECTION=section.ID_SECTION AND annee_scolaire.ID_ANNEE_SCOLARITE=paiement.ID_ANNEE_SCOLARITE AND section.ID_SECTION =? AND type_de_versement.ID_VERSEMENT=? AND annee_scolaire.ID_ANNEE_SCOLARITE = ?', [$MONTANT,$ID_SECTION,$ID_VERSEMENT,$ID_ANNEE_SCOLARITE], true);
        return $req;

    }

    static function VERIFICATION_PAIEMENT_RELIQUAT($MONTANT,$ID_SECTION,$ID_VERSEMENT,$ID_ANNEE_SCOLARITE) {

        global $db;

        $req = $db->fetch('SELECT * FROM eleve, paiement, type_de_versement,section, annee_scolaire, mere, pere where mere.ID_MERE=eleve.ID_MERE AND pere.ID_PERE=eleve.ID_PERE AND eleve.ID_ELEVE=paiement.ID_ELEVE AND paiement.MONTANT_PAIEMENT < ?
        AND type_de_versement.ID_VERSEMENT=paiement.ID_VERSEMENT AND eleve.ID_SECTION=section.ID_SECTION AND annee_scolaire.ID_ANNEE_SCOLARITE=paiement.ID_ANNEE_SCOLARITE AND section.ID_SECTION =? AND type_de_versement.ID_VERSEMENT=? AND annee_scolaire.ID_ANNEE_SCOLARITE = ?', [$MONTANT,$ID_SECTION,$ID_VERSEMENT,$ID_ANNEE_SCOLARITE], true);
        return $req;

    }

    static function VERIFICATION_PAIEMENT_RELIQUAT_SOMME($MONTANT,$ID_SECTION,$ID_VERSEMENT,$ID_ANNEE_SCOLARITE) {

        global $db;

        $req = $db->fetch('SELECT Sum(MONTANT_PAIEMENT) as total FROM eleve, paiement, type_de_versement,section, annee_scolaire where eleve.ID_ELEVE=paiement.ID_ELEVE AND paiement.MONTANT_PAIEMENT < ?
        AND type_de_versement.ID_VERSEMENT=paiement.ID_VERSEMENT AND eleve.ID_SECTION=section.ID_SECTION AND annee_scolaire.ID_ANNEE_SCOLARITE=paiement.ID_ANNEE_SCOLARITE AND section.ID_SECTION =? AND type_de_versement.ID_VERSEMENT=? AND annee_scolaire.ID_ANNEE_SCOLARITE = ?', [$MONTANT,$ID_SECTION,$ID_VERSEMENT,$ID_ANNEE_SCOLARITE], true);
        return $req;

    }


    static function PAIEMENT_ANNUEL_AJOUR_T($ID_SECTION,$ID_ANNEE_SCOLARITE) {

        global $db;

        $req = $db->fetch('SELECT SUM(MONTANT_PAIEMENT) AS montant_total FROM paiement, eleve,mere,pere,annee_scolaire WHERE mere.ID_MERE=eleve.ID_MERE AND pere.ID_PERE=eleve.ID_PERE AND eleve.ID_SECTION= ? AND annee_scolaire.ID_ANNEE_SCOLARITE=paiement.ID_ANNEE_SCOLARITE AND eleve.ID_ELEVE=paiement.ID_ELEVE AND paiement.ID_ANNEE_SCOLARITE= ?', [$ID_SECTION,$ID_ANNEE_SCOLARITE], true);
        return $req;

    }
    
    static function PAIEMENT_ANNUEL_AJOUR($ID_SECTION,$ID_ANNEE_SCOLARITE) {

        global $db;

        $req = $db->fetch('SELECT NOM,PRENOM,SEXE, MER_NOM, MER_PRENOM, MER_CONTACT,PER_NOM, PER_PRENOM, PER_CONTACT, SUM(MONTANT_PAIEMENT) AS montant_total FROM paiement, eleve,mere,pere,annee_scolaire WHERE mere.ID_MERE=eleve.ID_MERE AND pere.ID_PERE=eleve.ID_PERE AND eleve.ID_SECTION= ? AND annee_scolaire.ID_ANNEE_SCOLARITE=paiement.ID_ANNEE_SCOLARITE AND eleve.ID_ELEVE=paiement.ID_ELEVE AND paiement.ID_ANNEE_SCOLARITE= ?   GROUP BY paiement.ID_ELEVE', [$ID_SECTION,$ID_ANNEE_SCOLARITE], true);
        return $req;

    }


    

    static function VERIFICATION_PAIEMENT_TOTAL($ID_SECTION,$ID_VERSEMENT,$ID_ANNEE_SCOLARITE) {

        global $db;

        $req = $db->fetch('SELECT Sum(MONTANT_PAIEMENT) as total FROM eleve, paiement, type_de_versement,section, annee_scolaire where eleve.ID_ELEVE=paiement.ID_ELEVE 
        AND type_de_versement.ID_VERSEMENT=paiement.ID_VERSEMENT AND eleve.ID_SECTION=section.ID_SECTION AND annee_scolaire.ID_ANNEE_SCOLARITE=paiement.ID_ANNEE_SCOLARITE AND section.ID_SECTION =? AND type_de_versement.ID_VERSEMENT=? AND annee_scolaire.ID_ANNEE_SCOLARITE = ?', [$ID_SECTION,$ID_VERSEMENT,$ID_ANNEE_SCOLARITE], true);
        return $req;

    }


    static function DEFAUT_PAIEMENT1($ID_SECTION1,$ID_ANNEE_SCOLARITE1,$ID_SECTION,$ID_VERSEMENT,$ID_ANNEE_SCOLARITE) {

        global $db;

        $req = $db->fetch('SELECT NOM,PRENOM,DATE_NAISSANCE,SEXE,PER_NOM, PER_PRENOM,PER_CONTACT,MER_NOM, MER_PRENOM,MER_CONTACT FROM eleve,mere, section, annee_scolaire,pere where  mere.ID_MERE=eleve.ID_MERE AND pere.ID_PERE=eleve.ID_PERE AND eleve.ID_SECTION=section.ID_SECTION and eleve.ID_ANNEE_SCOLARITE=annee_scolaire.ID_ANNEE_SCOLARITE AND  section.ID_SECTION =? AND  annee_scolaire.ID_ANNEE_SCOLARITE = ? EXCEPT SELECT eleve.NOM,eleve.PRENOM,eleve.DATE_NAISSANCE,eleve.SEXE, PER_NOM, PER_PRENOM,PER_CONTACT,MER_NOM, MER_PRENOM,MER_CONTACT FROM eleve,pere,mere, paiement, type_de_versement,section, annee_scolaire where pere.ID_PERE=eleve.ID_PERE AND mere.ID_MERE=eleve.ID_MERE AND eleve.ID_ELEVE=paiement.ID_ELEVE 
        AND type_de_versement.ID_VERSEMENT=paiement.ID_VERSEMENT AND eleve.ID_SECTION=section.ID_SECTION AND annee_scolaire.ID_ANNEE_SCOLARITE=paiement.ID_ANNEE_SCOLARITE AND section.ID_SECTION =? AND type_de_versement.ID_VERSEMENT=? AND annee_scolaire.ID_ANNEE_SCOLARITE = ?', [$ID_SECTION1,$ID_ANNEE_SCOLARITE1,$ID_SECTION,$ID_VERSEMENT,$ID_ANNEE_SCOLARITE], true);
        return $req;

    }

    static function DEFAUT_PAIEMENT($ID_SECTION1, $ID_ANNEE_SCOLARITE1, $ID_SECTION, $ID_VERSEMENT, $ID_ANNEE_SCOLARITE) {
    global $db;

    $sql = '
        SELECT 
            e.NOM, e.PRENOM, e.DATE_NAISSANCE, e.SEXE,
            p.PER_NOM, p.PER_PRENOM, p.PER_CONTACT,
            m.MER_NOM, m.MER_PRENOM, m.MER_CONTACT
        FROM eleve e
        JOIN pere p ON p.ID_PERE = e.ID_PERE
        JOIN mere m ON m.ID_MERE = e.ID_MERE
        JOIN section s ON s.ID_SECTION = e.ID_SECTION
        JOIN annee_scolaire a ON a.ID_ANNEE_SCOLARITE = e.ID_ANNEE_SCOLARITE
        WHERE s.ID_SECTION = ? 
          AND a.ID_ANNEE_SCOLARITE = ?
          AND NOT EXISTS (
              SELECT 1
              FROM paiement pa
              JOIN type_de_versement tv ON tv.ID_VERSEMENT = pa.ID_VERSEMENT
              WHERE pa.ID_ELEVE = e.ID_ELEVE
                AND pa.ID_VERSEMENT = ?
                AND pa.ID_ANNEE_SCOLARITE = ?
          )
    ';

    return $db->fetch($sql, [$ID_SECTION1, $ID_ANNEE_SCOLARITE1, $ID_VERSEMENT, $ID_ANNEE_SCOLARITE], true);
}


    static function RECHERCHE_PAIEMENT($date_debut,$date_fin,$id_versement,$id_section) {

        global $db;
        $date_debut = $_POST['date_debut'];
        $date_fin = $_POST['date_fin'];
        $id_versement = $_POST['id_versement'];
        $id_section = $_POST['id_section'];
        $req = $db->fetch('SELECT * FROM eleve, paiement, type_de_versement,section, annee_scolaire where eleve.ID_ELEVE=paiement.ID_ELEVE 
        AND type_de_versement.ID_VERSEMENT=paiement.ID_VERSEMENT AND eleve.ID_SECTION=section.ID_SECTION AND annee_scolaire.ID_ANNEE_SCOLARITE=paiement.ID_ANNEE_SCOLARITE AND DATE_PAIEMENT BETWEEN ? AND ?  AND type_de_versement.ID_VERSEMENT= ? AND section.ID_SECTION = ? ORDER BY DATE_PAIEMENT  desc ', [$date_debut,$date_fin,$id_versement,$id_section], true);
       return $req ;
    }

    static function RECHERCHE_PAIEMENT_TOTAL($date_debut,$date_fin,$id_versement,$id_section) {

        global $db;
        $date_debut = $_POST['date_debut'];
        $date_fin = $_POST['date_fin'];
        $id_versement = $_POST['id_versement'];
        $id_section = $_POST['id_section'];
        $req = $db->fetch('SELECT sum(MONTANT_PAIEMENT) as total FROM eleve, paiement, type_de_versement,section, annee_scolaire where eleve.ID_ELEVE=paiement.ID_ELEVE 
        AND type_de_versement.ID_VERSEMENT=paiement.ID_VERSEMENT AND eleve.ID_SECTION=section.ID_SECTION AND annee_scolaire.ID_ANNEE_SCOLARITE=paiement.ID_ANNEE_SCOLARITE AND DATE_PAIEMENT BETWEEN ? AND ? AND type_de_versement.ID_VERSEMENT= ? AND section.ID_SECTION = ? ORDER BY DATE_PAIEMENT  desc ', [$date_debut,$date_fin,$id_versement,$id_section], true);
       return $req ;
    
    }


        // MODIFICATION D'UNE PAIEMENT
        static function MODIF_PAIEMENT($ID_VERSEMENT,$DATE_PAIEMENT,$MONTANT_PAIEMENT,$ID_PAIEMENT)
        {
            global $db;
    
               $reqProduct = $db->fetch('
                    UPDATE `paiement` SET `ID_VERSEMENT` = ?, `DATE_PAIEMENT` = ?,`MONTANT_PAIEMENT` = ? WHERE `paiement`.`ID_PAIEMENT` = ?',[$ID_VERSEMENT,$DATE_PAIEMENT,$MONTANT_PAIEMENT,$ID_PAIEMENT], false);
    
                return $reqProduct;
    
          
    
        }

        static function PAIEMENT_BY_ID($ID_PAIEMENT) {

            global $db;
    
            $req = $db->fetch('SELECT * FROM eleve ,section, annee_scolaire, paiement, type_de_versement where eleve.ID_SECTION=section.ID_SECTION and annee_scolaire.ID_ANNEE_SCOLARITE =paiement.ID_ANNEE_SCOLARITE AND eleve.ID_ELEVE=paiement.ID_ELEVE AND type_de_versement.ID_VERSEMENT=paiement.ID_VERSEMENT AND paiement.ID_PAIEMENT= ?', [$ID_PAIEMENT], true);
            return $req;
    
        }

        static function MONTANT_TOTAL($ID_ANNEE_SCOLARITE) {

            global $db;
    
            $req = $db->fetch('SELECT SUM(MONTANT_PAIEMENT) as total FROM  paiement where ID_ANNEE_SCOLARITE = ?', [$ID_ANNEE_SCOLARITE], true);
            return $req;
    
        }
        


}
