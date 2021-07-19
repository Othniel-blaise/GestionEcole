<?php
  if ($_SESSION['LIBELLE_ROLE'] == "") {
    redirect('autorisation');
  }
  if ($_GET['id_user']) {
       $id_user = htmlspecialchars($_GET['id_user']);
       $Utilisateur = new Utilisateur($id_user);
  }
  if (isset($_POST['modifyMdp'])) {

   // debug($_POST);

      $ancien_mot_de_passe = htmlspecialchars($_POST['ancien_mot_de_passe']);
       $nouveau_mot_de_passe = password_hash($_POST['nouveau_mot_de_passe'], PASSWORD_DEFAULT);
      $confirmation_mot_de_passe = htmlspecialchars($_POST['confirmation_mot_de_passe']);


     if (!empty($_POST['ancien_mot_de_passe']) AND !empty($_POST['nouveau_mot_de_passe']) AND !empty($_POST['confirmation_mot_de_passe']) )
     {

      if (password_verify($confirmation_mot_de_passe, $nouveau_mot_de_passe)) {


      $data  = Utilisateur::getUtilisateurAccount($_SESSION['LOGIN_USER']);

      if (password_verify($_POST['ancien_mot_de_passe'],$data['MOT_DE_PASSE'])) {

         Utilisateur::updateUserMdp( $nouveau_mot_de_passe, $id_user);
      if ($data1 == false) {

      
        $success = "Le mot de passe a été modifié avec success !!!";
        redirect('logout');
        
       }
      }else{
        $erreur = "L'ancien mot de passe est incorrect !!!";
      }

      }else{
        $erreur = "Vos mots de passe ne correspondent pas !!!";
      }

     }else{
      $erreur = "Tous les champs doivent être remplis !!!";
     
     }
}
 $Utilisateur = new Utilisateur($id_user);