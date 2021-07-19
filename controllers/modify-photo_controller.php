<?php 
  if ($_SESSION['LIBELLE_ROLE'] == "") {
	redirect('autorisation');
  }
  if ($_GET['id_user']) {
       $id_user = htmlspecialchars($_GET['id_user']);
       $Utilisateur = new Utilisateur($id_user);
  }

if (isset($_POST['modifyPhoto'])) {

 	if (isset($_FILES['avatar']) AND !empty($_FILES['avatar']['name']) ) {
 		$tailleMax = 3097152;
 		$extensionsValides = array('jpg', 'jpeg', 'gif', 'png');

 		if ($_FILES['avatar']['size'] <= $tailleMax) {
 			
 			$extensionUpload = strtolower(substr(strrchr($_FILES['avatar']['name'], '.'), 1));
 			if (in_array($extensionUpload, $extensionsValides)) 
 			{
 				$cheminAvatar = "assets/fichier/avatar/".$_SESSION['ID_USER'].".".$extensionUpload;
 				$resultat = move_uploaded_file($_FILES['avatar']['tmp_name'], $cheminAvatar);

 				if ($resultat) {
 					Utilisateur::updateUserPhoto($cheminAvatar, $id_user);
 					$success = "Votre photo a été modifié avec success";
					 redirect('modify-photo');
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


 ?>