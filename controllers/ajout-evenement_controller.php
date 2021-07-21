<?php
if ($_SESSION['LIBELLE_ROLE'] != "Admin" AND $_SESSION['LIBELLE_ROLE'] != "Utilisateur") {
    redirect('login');
  }

if (isset($_POST['ajoutEvenement'])) {

    $nombre = Evenement::NOMBRE_ENREGISTREMENT();
    //$valeur = $nombre[0]['nombre'];
    //$auto = ++$valeur;
    $type_evenement = htmlspecialchars($_POST['type_evenement']);
    $date = htmlspecialchars($_POST['date']);
    $lib_evenement = htmlspecialchars($_POST['lib_evenement']);
    $nom_evenement = htmlspecialchars($_POST['nom_evenement']);

   if (!empty($_POST['type_evenement']) AND !empty($_POST['date']) AND !empty($_POST['nom_evenement'])) 
   {
    Evenement::add_evenement($type_evenement, $nom_evenement , $date, $lib_evenement);
    $success = "Ajouté avec success";
   }else{
    $erreur = "Tous les champs doivent être remplis !!!";
   
   }
   
}


$listeTypeEvenement = TypeEvenement:: LISTE_TYPE_EVENEMENT();