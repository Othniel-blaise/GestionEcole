<?php

if ( $_SESSION['LIBELLE_ROLE'] == "" ) {
    redirect('login');
    }

    if (isset($_GET['ID_ENSEI_STATUT'])) {

        $ID_ENSEI = $_GET['ID_ENSEI_STATUT'];
        $ETAT = enseignant::LIST_ENSEIGNANT($ID_ENSEI);
         
        if ($ETAT[0]["STATUT"]==1) {
            $VALEUR = 0;
        }else {
            $VALEUR = 1;
        }
        enseignant::MODIF_STATUT($VALEUR,$ID_ENSEI);
        redirect("liste-enseignant");
    
       }
    
    
$resultats = enseignant::LISTE_INACTIF();

$ECOLE = ecole::ECOLE_INFO();