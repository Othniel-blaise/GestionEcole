<?php
if ( $_SESSION['LIBELLE_ROLE'] == "" ) {
    redirect('login');
    }
    
$resultats=anneeScolaire::LISTE_DES_ANNEE();

$ECOLE = ecole::ECOLE_INFO();