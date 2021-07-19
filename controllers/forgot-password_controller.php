<?php
if ( $_SESSION['LIBELLE_ROLE'] == "" ) {
  redirect('autorisation');
  }
  if ($_GET['id_user']) {
       $id_user = htmlspecialchars($_GET['id_user']);
       $Utilisateur = new Utilisateur($id_user);
  }
  if (isset($_POST['forgotMdp'])) {

   // debug($_POST);
       $nouveau_mot_de_passe = password_hash($_POST['nouveau_mot_de_passe'], PASSWORD_DEFAULT);
      $confirmation_mot_de_passe = htmlspecialchars($_POST['confirmation_mot_de_passe']);


     if (!empty($_POST['nouveau_mot_de_passe']) AND !empty($_POST['confirmation_mot_de_passe']) )
     {

      if (password_verify($confirmation_mot_de_passe, $nouveau_mot_de_passe)) {

         Utilisateur::updateUserMdp( $nouveau_mot_de_passe, $id_user);
      if ($data1 == false) {

        $success = "Le mot de passe a été modifié avec success !!!";
        
       }

      }else{
        $erreur = "Vos mots de passe ne correspondent pas !!!";
      }

     }else{
      $erreur = "Tous les champs doivent être remplis !!!";
     
     }
}
 $Utilisateur = new Utilisateur($id_user);