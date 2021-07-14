<?php



if (isset($_GET['delete'])) {

 Utilisateur::deleteOneUtilisateur($_GET['delete']);
 redirect("liste-assistance");
}
 $resultats  = Assistance::GetAllAssistanceInfo();

 ?>