<?php
if ( $_SESSION['LIBELLE_ROLE'] == "" ) {
    redirect('login');
    }
    
$resultats = eleve::PAIEMENT_GRANDE_SECTION();

$ECOLE = ecole::ECOLE_INFO();