
    <?php

if ($_GET['ID_ELEVE']) {
    $ID_ELEVE = htmlspecialchars($_GET['ID_ELEVE']);
    $eleve = eleve::INFO_ELEVE($ID_ELEVE);
    $resultats = paiement::LISTE_VERSEMENT_ELEVE($ID_ELEVE);
    $montant = paiement::MONTANT_VERSE_TOUT($ID_ELEVE);
}


$ECOLE = ecole::ECOLE_INFO();