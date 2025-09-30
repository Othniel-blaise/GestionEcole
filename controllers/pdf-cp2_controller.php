<?php
if ( $_SESSION['LIBELLE_ROLE'] == "" ) {
    redirect('login');
    }
    
$resultats = eleve::PAIEMENT_CP2();

$ECOLE = ecole::ECOLE_INFO();