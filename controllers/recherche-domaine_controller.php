<?php
if ($_SESSION['LIBELLE_ROLE'] == "") {
  redirect('autorisation');
}
$association =( isset($_POST['recherche']) && $_POST['CODE_DOMAINE'] !== '') ? Association::getAssoiationByDomaine($_POST['CODE_DOMAINE']) : Association::getAssoiationByDomaineWithout();
$size = sizeof($association) > 0 ? true : false;
$listeDesDomaine=Domaine::LISTE_DOMAINE();
