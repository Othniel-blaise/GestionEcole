<?php



if (isset($_GET['delete'])) {

 Utilisateur::deleteOneUtilisateur($_GET['delete']);

}
 $resultats  = Utilisateur::getAllUtilisateurWithRole();

 ?>