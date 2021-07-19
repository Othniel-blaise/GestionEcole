<?php
if ($_SESSION['LIBELLE_ROLE'] == "") {
    redirect('autorisation');
  }
$association =( isset($_POST['recherche']) && $_POST['CODE_TYPE_ASSOCIATION'] !== '') ? Association::getAssoiationByTypeAssociation($_POST['CODE_TYPE_ASSOCIATION']) : Association::getAssoiationByTypeAssociationWithout();
$size = sizeof($association) > 0 ? true : false;
$listeDesTypeAssociation = TypeAssociation::LISTE_TYPE_ASSOCIATION();