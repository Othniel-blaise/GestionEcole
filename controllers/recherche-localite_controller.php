<?php
if ($_SESSION['LIBELLE_ROLE'] == "") {
  redirect('autorisation');
}
$association =( isset($_POST['recherche']) && $_POST['CODE_LOCALITE'] !== '') ? Association::getAssoiationByLocalite($_POST['CODE_LOCALITE']) : Association::getAssoiationByLocaliteWithout();
$size = sizeof($association) > 0 ? true : false;

$listeDesLocalites = Localite::LISTE_LOCALITE();