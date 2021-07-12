<?php



if (isset($_GET['delete'])) {

 Utilisateur::deleteOneUtilisateur($_GET['delete']);
 redirect("liste-utilisateur");
}
 $resultats  = Utilisateur::getAllUtilisateurWithRole();

 ?>