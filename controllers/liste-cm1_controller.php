<?php
if ( $_SESSION['LIBELLE_ROLE'] == "" ) {
    redirect('login');
    }
    
$resultats = eleve::PAIEMENT_CM1();



$ECOLE = ecole::ECOLE_INFO();