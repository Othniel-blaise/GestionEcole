<?php
if ( $_SESSION['LIBELLE_ROLE'] == "" ) {
    redirect('login');
    }
    
if (isset($_GET['ID_PERE'])) {

    pere::deleteOnePere($_GET['ID_PERE']);
    redirect("liste-pere");
   }
   
$resultats=pere::LISTE_PERE();

$ECOLE = ecole::ECOLE_INFO();