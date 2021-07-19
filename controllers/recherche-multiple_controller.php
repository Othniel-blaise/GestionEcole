<?php
if ($_SESSION['LIBELLE_ROLE'] == "") {
   redirect('autorisation');
 }
$association =( isset($_POST['recherche']) && $_POST['CODE_LOCALITE'] !== '' && $_POST['CODE_DOMAINE'] !== '') ? Association::getAssoiationByMultiple($_POST['CODE_LOCALITE'],$_POST['CODE_DOMAINE'] ) : Association::getAssoiationByMultipleWithout();
$size = sizeof($association) > 0 ? true : false;

   $listeDesDomaine=Domaine::LISTE_DOMAINE();
   $listeDesLocalites = Localite::LISTE_LOCALITE();
   