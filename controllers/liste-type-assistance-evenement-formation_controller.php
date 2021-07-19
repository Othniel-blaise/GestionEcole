

<?php
  if ($_SESSION['LIBELLE_ROLE'] != "Admin") {
   redirect('autorisation');
 }

if (isset($_GET['delete1'])) {

    TypeAssistance::SUPPRIMER_TYPE_ASSISTANCE($_GET['delete1']);
           redirect('liste-type-assistance-evenement-formation');

}
$resultats_assistance  = TypeAssistance::LISTE_TYPE_ASSISTANCE();

if (isset($_POST['AjoutTypeAssistance'])) {

    $typeAssistance = htmlspecialchars($_POST['Type_assistance']);

   if (!empty($_POST['Type_assistance']) ) 
   {
    TypeAssistance::AjoutTYPE_ASSISTANCE($typeAssistance);
    $successR = "Ajouté avec success !!!";
    redirect('liste-type-assistance-evenement-formation');
   }else{

      $erreurR = "Tous les champs doivent être remplis !!!";
   
   }
   
}


if (isset($_GET['delete2'])) {

   TypeEvenement::SUPPRIMER_TYPE_EVENEMENT($_GET['delete2']);
redirect('liste-type-assistance-evenement-formation');

}
$resultats_evenement  = TypeEvenement::LISTE_TYPE_EVENEMENT();

if (isset($_POST['ajoutTypeEvenement'])) {

    $nom_evenement = htmlspecialchars($_POST['type_evenement']);

   if (!empty($_POST['type_evenement']) ) 
   {
      TypeEvenement::AjoutTYPE_EVENEMENT($nom_evenement);
    $successD = "Ajouté avec success !!!";
    redirect('liste-type-assistance-evenement-formation');
   }else{

      $erreurD = "Tous les champs doivent être remplis !!!";
   
   }
   
}


if (isset($_GET['delete3'])) {

   TypeFormation::SUPPRIMER_TYPE_FORMATION($_GET['delete3']);
redirect('liste-type-assistance-evenement-formation');

}
$resultats_Formation  = TypeFormation::LISTE_TYPE_FORMATION();

if (isset($_POST['AjoutFormation'])) {

    $nom_formation = htmlspecialchars($_POST['nom_formation']);

   if (!empty($_POST['nom_formation']) ) 
   {
      TypeFormation::AjoutTYPE_FORMATION($nom_formation);
    redirect('liste-type-assistance-evenement-formation');
    $successF = "Ajouté avec success !!!";
   }else{

      $erreurF = "Tous les champs doivent être remplis !!!";
   
   }
   
}
?>

