<?php
if ($_SESSION['LIBELLE_ROLE'] != "Admin" AND $_SESSION['LIBELLE_ROLE'] != "Utilisateur") {
    redirect('login');
  }
if (isset($_POST['ajoutFormation'])) {

    $nombre = Formation::NOMBRE_ENREGISTREMENT();
    $valeur = $nombre[0]['nombre'];
    $auto = ++$valeur;
    $type_formation = htmlspecialchars($_POST['type_formation']);
    $date = htmlspecialchars($_POST['date']);
    $lib_formation = htmlspecialchars($_POST['lib_formation']);
    $nom_formation = "Formation ".$auto;

   if (!empty($_POST['type_formation']) AND !empty($_POST['date']) AND !empty($_POST['lib_formation'])) 
   {
    Formation::add_formation($type_formation, $nom_formation , $date, $lib_formation);
    $success = "Ajouté avec success";
   }else{
    $erreur = "Tous les champs doivent être remplis !!!";
   
   }
   
}


$listeTypeFormation = TypeFormation:: LISTE_TYPE_FORMATION();