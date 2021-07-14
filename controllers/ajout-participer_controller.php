<?php

if (isset($_POST['ajoutParticiper'])) {

    $association = htmlspecialchars($_POST['association']);
    $evenement = htmlspecialchars($_POST['evenement']);

   if (!empty($_POST['association']) AND !empty($_POST['evenement'])) 
   {
    Participer::AJOUT_PARTICIPER($association, $evenement);
    $success = "Ajouté avec success";
   }else{
    $erreur = "Tous les champs doivent être remplis !!!";
   
   }
   
}

$listeAssociation = Association:: LISTE_ASSOCIATION();
$listeEvenement = Evenement:: GetAllEvenement();