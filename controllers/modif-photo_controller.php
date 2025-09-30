<?php 
if ( $_SESSION['LIBELLE_ROLE'] == "" ) {
    redirect('login');
    }
    
if ($_GET['id_eleve']) {

    $ID_ELEVE = htmlspecialchars($_GET['id_eleve']);
    $eleve = new eleve($ID_ELEVE);
    
   }

if (isset($_POST['modifyPhoto'])) {

  if (isset($_FILES['avatar']) AND !empty($_FILES['avatar']['name']) ) {
      $tailleMax = 7097152;
      $extensionsValides = array('jpg', 'jpeg', 'gif', 'png');

      if ($_FILES['avatar']['size'] <= $tailleMax) {
          
          $extensionUpload = strtolower(substr(strrchr($_FILES['avatar']['name'], '.'), 1));
          if (in_array($extensionUpload, $extensionsValides)) 
          {
              $cheminAvatar = "assets/fichier/photo-eleve/".$ID_ELEVE.".".$extensionUpload;
              $resultat = move_uploaded_file($_FILES['avatar']['tmp_name'], $cheminAvatar);

              if ($resultat) {
                  eleve::updateElevePhoto($cheminAvatar, $ID_ELEVE);
                  archive :: updateElevePhoto($cheminAvatar, $ID_ELEVE);
                  $success = "Votre photo a été modifié avec success";
                  redirect("profil-eleve?ID_ELEVE= $ID_ELEVE");
              } else{
                  $erreur = " Erreur durant l'importation de votre photo";
              }

          }else{
              $erreur = "La Photo de profil doit être au format jpg, jpeg, gif, ou png";
          }
      }else{

          $erreur="Votre Photo de Profil ne doit pas depasser 2MO";
      }

  }else{
     $erreur = "Choisissez une Photo";
 }
}

$ECOLE = ecole::ECOLE_INFO();


?>