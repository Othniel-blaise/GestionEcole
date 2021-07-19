<?php
if ($_SESSION['LIBELLE_ROLE'] != "Admin" AND $_SESSION['LIBELLE_ROLE'] != "Utilisateur") {
    redirect('login');
  }

if (isset($_POST['ajoutAssistance'])) {

    $association = htmlspecialchars($_POST['association']);
    $type_assistance = htmlspecialchars($_POST['type_assistance']);
    $valeur = htmlspecialchars($_POST['valeur']);
    $date = htmlspecialchars($_POST['date']);
    $lib_assistance = htmlspecialchars($_POST['lib_assistance']);

   if (!empty($_POST['association']) AND !empty($_POST['type_assistance']) AND !empty($_POST['valeur']) AND !empty($_POST['date']) AND !empty($_POST['lib_assistance'])) 
   {
    Assistance::add_assistance($type_assistance, $association , $date, $valeur, $lib_assistance );
    $success = "Ajouté avec success";
   }else{
    $erreur = "Tous les champs doivent être remplis !!!";
   
   }
   
}

$listeAssociation = Association:: LISTE_ASSOCIATION();
$listeTypeAssistance = TypeAssistance:: LISTE_TYPE_ASSISTANCE();