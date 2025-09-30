<?php
if ( $_SESSION['LIBELLE_ROLE'] == "" ) {
  redirect('login');
  }
  if ($_GET['id_user']) {
       $id_user = htmlspecialchars($_GET['id_user']);
       $user = new user($id_user);
  }
  if (isset($_POST['modifyMdp'])) {

   // debug($_POST);

      $ancien_mot_de_passe = htmlspecialchars($_POST['ancien_mot_de_passe']);
       $nouveau_mot_de_passe = password_hash($_POST['nouveau_mot_de_passe'], PASSWORD_DEFAULT);



     if (!empty($_POST['ancien_mot_de_passe']) AND !empty($_POST['nouveau_mot_de_passe']))
     {


      $data  = user::getUtilisateurAccount($_SESSION['LOGIN_USER']);

      if (password_verify($_POST['ancien_mot_de_passe'],$data['MDP_USER'])) {

     user::updateUserMdp( $nouveau_mot_de_passe, $id_user);
      if ($data1 == false) {

      
        $success = "Le mot de passe a été modifié avec success !!!";
        redirect('logout');
        
       }
      }else{
        $erreur = "L'ancien mot de passe est incorrect !!!";
      }

     }else{
      $erreur = "Tous les champs doivent être remplis !!!";
     
     }
}
 $user = new user($id_user);


 $ECOLE = ecole::ECOLE_INFO();