   <?php
  if ($_SESSION['LIBELLE_ROLE'] == "") {
   redirect('autorisation');
 }
if ($_GET['id_user']) {

   $id_user = htmlspecialchars($_GET['id_user']);
   $utilisateur = new Utilisateur($id_user);
  }

  if (isset($_POST['formInscription'])) {

      $nom_user = htmlspecialchars($_POST['nom_user']);
      $prenom_user = htmlspecialchars($_POST['prenom_user']);
      $email_user = htmlspecialchars($_POST['email_user']);
      $numero_user = htmlspecialchars($_POST['numero_user']);
      $id_sexe =  htmlspecialchars($_POST['id_sexe']);
      $id_fonction =  htmlspecialchars($_POST['id_fonction']);
      $id_direction =  htmlspecialchars($_POST['id_direction']);


     if (!empty($_POST['nom_user']) AND !empty($_POST['prenom_user']) AND !empty($_POST['email_user']) AND !empty($_POST['numero_user']) AND !empty($_POST['id_sexe']) AND !empty($_POST['id_fonction']) AND !empty($_POST['id_direction'])) 
     {


           Utilisateur::updateUtilisateurInfos($id_sexe, $id_direction, $id_fonction, $nom_user, $prenom_user, $matricule_user, $email_user, $numero_user, $login_user, $id_user);

        $success = "Votre compte a été modifié avec success !!!";


     }else{
      $erreur = "Tous les champs doivent être remplis !!!";
     
     }
     
}
$listeDesDirections=Direction::LISTE_DIRECTION();
$listeDesFonctions=Fonction::LISTE_FONCTION();
$listeDesGenre = genre::LISTE_GENRE();
$utilisateur = new Utilisateur($id_user);