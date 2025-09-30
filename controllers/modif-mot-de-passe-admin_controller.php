<?php
  if ($_SESSION['LIBELLE_ROLE'] == "") {
    redirect('login');
  }
  if ($_GET['id_user']) {
       $id_user = htmlspecialchars($_GET['id_user']);
       $user = new user($id_user);
  }
  if (isset($_POST['modifyMdp'])) {

   // debug($_POST);


       $nouveau_mot_de_passe = password_hash($_POST['nouveau_mot_de_passe'], PASSWORD_DEFAULT);



     if (!empty($_POST['nouveau_mot_de_passe']))
     {


       user::updateUserMdp( $nouveau_mot_de_passe, $id_user);
        $success = "Le mot de passe a été modifié avec success !!!";
        redirect('liste-user');


     }else{
      $erreur = "Tous les champs doivent être remplis !!!";
     
     }
}
 $user = new user($id_user);

 $ECOLE = ecole::ECOLE_INFO();