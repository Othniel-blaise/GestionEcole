<?php
if ( $_SESSION['LIBELLE_ROLE'] == "" ) {
    redirect('login');
    }

if (isset($_GET['delete'])) {

    user::deleteOneUtilisateur($_GET['delete']);
    redirect("liste-user");
   }

$resultats = user::LISTE_USER();


$ECOLE = ecole::ECOLE_INFO();
