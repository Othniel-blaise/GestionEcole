<?php 

if ( $_SESSION['LIBELLE_ROLE'] == "" ) {
redirect('login');
}
 

$nombreAssociation = association::nombreAssociation();
$nombreONG = association::NOMBRE_ENREGISTREMENT_ONG();
$nombreMIXTE = association::NOMBRE_ENREGISTREMENT_MIXTE();
$nombreFEMININE = association::NOMBRE_ENREGISTREMENT_FEMININE();
$nombreMUTUELLE = association::NOMBRE_ENREGISTREMENT_MUTUELLE();
$nombreSOCIAL = association::NOMBRE_ENREGISTREMENT_SOCIAL();
$nombreDeclare = association:: NOMBRE_ENREGISTREMENT_DECLARE();
$nombreNonDeclare = association::NOMBRE_ENREGISTREMENT_NON_DECLARE();
$pdeclare = $nombreDeclare[0]['nombre'] * 100/ $nombreAssociation[0]['nbrAssociation'];
$pnondeclare = $nombreNonDeclare[0]['nombre'] * 100/ $nombreAssociation[0]['nbrAssociation'];
                

 ?>