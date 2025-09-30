<?php
if ( $_SESSION['LIBELLE_ROLE'] == "" ) {
    redirect('login');
    }
    
    if ($_GET['SALLE']) {
        $SALLE = htmlspecialchars($_GET['SALLE']);
        $CLASSE = htmlspecialchars($_GET['CLASSE']);
        $resultats = salle::LISTE_ELEVE($SALLE,$CLASSE);
   }
    


$ECOLE = ecole::ECOLE_INFO();