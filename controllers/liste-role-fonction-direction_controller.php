

<?php

  if ($_SESSION['LIBELLE_ROLE'] != "ADMINISTRATEUR") {
  redirect('login');
}

if (isset($_GET['delete1'])) {

 Role::SUPPRIMER_ROLE($_GET['delete1']);

}
 $resultats_role  = Role::LISTE_ROLE();

  if (isset($_POST['AjoutRole'])) {

      $nom_role = htmlspecialchars($_POST['nom_role']);

     if (!empty($_POST['nom_role']) ) 
     {
      Role::AjoutRole($nom_role);
      $successR = "Ajouté avec success !!!";
      redirect('liste-role-fonction-direction');
     }else{

        $erreurR = "Tous les champs doivent être remplis !!!";
     
     }
     
}

?>



<?php 

if (isset($_GET['delete2'])) {

 Direction::SUPPRIMER_DIRECTION($_GET['delete2']);

}
 $resultats_Direction  = Direction::LISTE_DIRECTION();

if (isset($_POST['AjoutDirection'])) {

      $nom_direction = htmlspecialchars($_POST['nom_direction']);

     if (!empty($_POST['nom_direction']) ) 
     {
      Direction::AjoutDirection($nom_direction);
      $successD = "Ajouté avec success !!!";
     }else{

        $erreurD = "Tous les champs doivent être remplis !!!";
     
     }
     
}
?>

<?php 

if (isset($_GET['delete3'])) {

 Fonction::SUPPRIMER_FONCTION($_GET['delete3']);

}
 $resultats_Fonction  = Fonction::LISTE_FONCTION();

  if (isset($_POST['AjoutFonction'])) {

      $nom_fonction = htmlspecialchars($_POST['nom_fonction']);

     if (!empty($_POST['nom_fonction']) ) 
     {
      Fonction::AjoutFonction($nom_fonction);
      $successF = "Ajouté avec success !!!";
     }else{

        $erreurF = "Tous les champs doivent être remplis !!!";
     
     }
     
}
 ?>

