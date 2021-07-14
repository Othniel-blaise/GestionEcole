<?php 

if ($_SESSION['LIBELLE_ROLE'] == "") {
  redirect('login');
} 

$nombreUser=utilisateur::nombreUtilisateur();
$nombreAssociation = association::nombreAssociation();
$nombreONG = association::NOMBRE_ENREGISTREMENT_ONG();
$nombreMIXTE = association::NOMBRE_ENREGISTREMENT_MIXTE();
$nombreFEMININE = association::NOMBRE_ENREGISTREMENT_FEMININE();
$nombreMUTUELLE = association::NOMBRE_ENREGISTREMENT_MUTUELLE();
$nombreSOCIAL = association::NOMBRE_ENREGISTREMENT_SOCIAL();

 ?>