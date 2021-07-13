<?php

if (isset($_POST['recherche'])) {
 	
   $association = Association::getbydomaine($_POST['CODE_DOMAINE']);

}


   $listeDesDomaine=Domaine::LISTE_DOMAINE();