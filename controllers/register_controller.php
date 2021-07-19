   <?php
   if ($_SESSION['LIBELLE_ROLE'] != "Admin") {
      redirect('autorisation');
    }
   
  if (isset($_POST['formInscription'])) {

      $nom_user = htmlspecialchars($_POST['nom_user']);
      $prenom_user = htmlspecialchars($_POST['prenom_user']);
      $matricule_user = htmlspecialchars($_POST['matricule_user']);
      $email_user = htmlspecialchars($_POST['email_user']);
      $numero_user = htmlspecialchars($_POST['numero_user']);
      $login_user = htmlspecialchars($_POST['login_user']);
      $id_role =  htmlspecialchars($_POST['id_role']);
      $id_sexe =  htmlspecialchars($_POST['id_sexe']);
      $id_fonction =  htmlspecialchars($_POST['id_fonction']);
      $id_direction =  htmlspecialchars($_POST['id_direction']);
      $avatar =  "assets/fichier/avatar/Logo.png";
      $mot_de_passe = password_hash($_POST['mot_de_passe'], PASSWORD_DEFAULT);
      $mot_de_passe_confirmation = htmlspecialchars($_POST['mot_de_passe_confirmation']);

     if (!empty($_POST['nom_user']) AND !empty($_POST['prenom_user']) AND !empty($_POST['matricule_user']) AND !empty($_POST['email_user']) AND !empty($_POST['numero_user']) AND !empty($_POST['login_user']) AND !empty($_POST['id_sexe']) AND!empty($_POST['id_role']) AND !empty($_POST['id_fonction']) AND !empty($_POST['id_direction']) AND !empty($_POST['mot_de_passe']) AND !empty($_POST['mot_de_passe_confirmation'])) 
     {
      if (password_verify($mot_de_passe_confirmation, $mot_de_passe)) {

       $data  = Utilisateur::getUtilisateurAccount($login_user);      
   
       if ($data == false) {

        $data1= Utilisateur::getUtilisateurByMatricule($matricule_user);

        if ($data1 == false) {
           Utilisateur::addNewUtilisateur($id_role, $id_sexe, $id_direction, $id_fonction, $nom_user, $prenom_user, $matricule_user, $email_user, $numero_user, $login_user,$avatar, $mot_de_passe);
             $success = "Votre compte a été crée avec success !!!";

            redirect("accueil");

        } else{

          $erreur = "Le Matricule existe !!!";
        }
        

       }else{
        $erreur ="Le Login est déja utilisé !!!";
       }
        
      }else{
         $erreur = "Vos mots de passe ne correspondent pas !!!";
        
      }
     }else{
      $erreur = "Tous les champs doivent être remplis !!!";
     
     }
     
}
$listeDesRoles = Role::LISTE_ROLE();
$listeDesDirections=Direction::LISTE_DIRECTION();
$listeDesFonctions=Fonction::LISTE_FONCTION();
$listeDesgenre = Genre::LISTE_GENRE();