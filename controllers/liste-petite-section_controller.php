<?php
if ( $_SESSION['LIBELLE_ROLE'] == "" ) {
    redirect('login');
    }
    
$resultats = eleve::PAIEMENT_PETITE_SECTION();


$ECOLE = ecole::ECOLE_INFO();