<?php

if ( $_SESSION['LIBELLE_ROLE'] == "" ) {
    redirect('login');
    }
    $resultats =( isset($_POST['verifier']) && $_POST['date_debut'] !== '' && $_POST['date_debut'] !== '') ? evenement::RECHERCHE_PAIEMENT($_POST['date_debut'],$_POST['date_fin'],$_POST['id_evenement'],$_POST['id_section'] ) : evenement::VERSEMENT_EVENEMENT();
    $total = evenement::RECHERCHE_PAIEMENT_COUNT($_POST['date_debut'],$_POST['date_fin'],$_POST['id_evenement'],$_POST['id_section'] );
    $size = sizeof($resultats) > 0 ? true : false;

$ID_EVENEMENT = versement::LISTE_EVENEMENT();
$ID_SECTION = section::LISTE_SECTION();


$ECOLE = ecole::ECOLE_INFO();