<?php
if (isset($_POST['recherche'])) {
 	
    $localite = Localite::getbylocalite($_POST['CODE_LOCALITE']);
 debug($localite);
 }

$listeDesLocalites = Localite::LISTE_LOCALITE();