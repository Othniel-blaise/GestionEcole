<?php

if ( $_SESSION['LIBELLE_ROLE'] == "" ) {
    redirect('login');
    }

    if (isset($_GET['ID_EVE'])) {
        $ID_EVE = $_GET['ID_EVE'];
        $resultats = evenement::deleteOneEvenement($_GET['ID_EVE']);
       }
       
    $resultats =( isset($_POST['verifier']) && $_POST['evenement'] !== '' && $_POST['id_section'] !== '') ? evenement::VERSEMENT_EVENEMENT_TYPE($_POST['evenement'],$_POST['id_section']) : evenement::VERSEMENT_EVENEMENT();
    $total = evenement::VERSEMENT_EVENEMENT_COUNT($_POST['evenement'],$_POST['id_section']);
    //debug($_POST['evenement']);
    $size = sizeof($resultats) > 0 ? true : false;

    $ID_EVENEMENT = versement::LISTE_EVENEMENT();
    $ID_SECTION = section::LISTE_SECTION();

    $ECOLE = ecole::ECOLE_INFO();