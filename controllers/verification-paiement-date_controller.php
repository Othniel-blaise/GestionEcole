<?php

if ( $_SESSION['LIBELLE_ROLE'] == "" ) {
    redirect('login');
    }
    $resultats =( isset($_POST['verifier']) && $_POST['date_debut'] !== '' && $_POST['date_debut'] !== '') ? paiement::RECHERCHE_PAIEMENT($_POST['date_debut'],$_POST['date_fin'],$_POST['id_versement'],$_POST['id_section'] ) : paiement::LISTE_VERSEMENT_ELEVE_TOUS();
    $total = paiement::RECHERCHE_PAIEMENT_TOTAL($_POST['date_debut'],$_POST['date_fin'],$_POST['id_versement'],$_POST['id_section'] );
    $size = sizeof($resultats) > 0 ? true : false;
    $ID_SECTION = section::LISTE_SECTION();
    $ID_VERSEMENT = versement::LISTE_VERSEMENT();

    $ECOLE = ecole::ECOLE_INFO();