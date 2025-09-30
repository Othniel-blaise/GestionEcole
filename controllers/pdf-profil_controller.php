<?php

if ($_GET['CODE_ELEVE']) {

    $CODE_ELEVE = htmlspecialchars($_GET['CODE_ELEVE']);
    $infoEleve = eleve::INFO_ELEVE($CODE_ELEVE);

}


$ECOLE = ecole::ECOLE_INFO();