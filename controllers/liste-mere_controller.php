<?php
if ( $_SESSION['LIBELLE_ROLE'] == "" ) {
    redirect('login');
    }
if (isset($_GET['ID_MERE'])) {

    mere::deleteOneMere($_GET['ID_MERE']);
    redirect("liste-mere");
   }

$resultats=mere::LISTE_MERE();

$ECOLE = ecole::ECOLE_INFO();