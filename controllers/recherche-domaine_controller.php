<?php

if (isset($_POST['recherche'])) {
 	
   $association = Association::getbydomaine($_POST['CODE_DOMAINE']);
debug($association);
}


   $listeDesDomaine=Domaine::LISTE_DOMAINE();