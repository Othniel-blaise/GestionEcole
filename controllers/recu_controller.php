<?php
if ($_GET['ID_PAIEMENT']) {
    $ID_PAIEMENT = htmlspecialchars($_GET['ID_PAIEMENT']);
    $eleve = paiement::PAIEMENT_BY_ID($ID_PAIEMENT);
   debug($eleve);
}


$ECOLE = ecole::ECOLE_INFO();