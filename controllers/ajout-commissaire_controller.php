<?php
if ($_SESSION['LIBELLE_ROLE'] != "Admin" AND $_SESSION['LIBELLE_ROLE'] != "Utilisateur") {
    redirect('login');
  }
if (isset($_POST['ajoutBureau'])) {

    $association = htmlspecialchars($_POST['association']);
    $nom = htmlspecialchars($_POST['nom']);
    $prenom = htmlspecialchars($_POST['prenom']);
    $contact = htmlspecialchars($_POST['contact']);
    $email = htmlspecialchars($_POST['email']);

   if (!empty($_POST['association']) AND  !empty($_POST['nom']) AND !empty($_POST['prenom']) AND !empty($_POST['contact'])) 
   {
    Commissaire::add_membre_commissaire($association,$nom, $prenom, $contact,$email );
    $success = "Ajouté avec success";
   }else{
    $erreur = "Tous les champs doivent être remplis !!!";
   
   }
   
}

$listeAssociation = Association:: LISTE_ASSOCIATION();
