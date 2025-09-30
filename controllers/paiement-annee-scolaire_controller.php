<?php
if ( $_SESSION['LIBELLE_ROLE'] == "" ) {
    redirect('login');
    }
$resultats = paiement::LISTE_VERSEMENT_ELEVE_TOUS();
$total = paiement::LISTE_VERSEMENT_ELEVE_TOUS_PAIEMENT();

$ECOLE = ecole::ECOLE_INFO();