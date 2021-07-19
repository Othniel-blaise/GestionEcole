<?php
if ($_SESSION['LIBELLE_ROLE'] != "Admin" AND $_SESSION['LIBELLE_ROLE'] != "Utilisateur") {
    redirect('autorisation');
  }
if (isset($_POST['ajoutSuivre'])) {

    $association = htmlspecialchars($_POST['association']);
    $formation = htmlspecialchars($_POST['formation']);

   if (!empty($_POST['association']) AND !empty($_POST['formation'])) 
   {
    Suivre::AJOUT_SUIVRE($association, $formation);
    $success = "Ajouté avec success";
   }else{
    $erreur = "Tous les champs doivent être remplis !!!";
   
   }
   
}

$listeAssociation = Association:: LISTE_ASSOCIATION();
$listeFormation = Formation:: GetAllFormation();