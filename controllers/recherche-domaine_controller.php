<?php

//if (isset($_POST['recherche'])) {
 	
  // $association = Association::getbydomaine($_POST['CODE_DOMAINE']);
//debug($association);
//}

$association =( isset($_POST['recherche']) && $_POST['CODE_DOMAINE'] !== '') ? Association::getAssoiationByDomaine($_POST['CODE_DOMAINE']) : Association::getAssoiationByDomaineWithout();
$size = sizeof($association) > 0 ? true : false;
$listeDesDomaine=Domaine::LISTE_DOMAINE();
