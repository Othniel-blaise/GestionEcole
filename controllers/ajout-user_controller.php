<?php
if ( $_SESSION['LIBELLE_ROLE'] == "" ) {
   redirect('login');
   }
   
if (isset($_POST['ajoutUser'])) {

  
    $NOM_USER = htmlspecialchars($_POST['NOM_USER']);
    $PRENOM_USER = htmlspecialchars($_POST['PRENOM_USER']);
    $LOGIN_USER = htmlspecialchars($_POST['LOGIN_USER']);
    $MDP_USER = password_hash($_POST['MDP_USER'], PASSWORD_DEFAULT);
    $CONFI_MDP = htmlspecialchars($_POST['CONFI_MDP']);
    $ID_ROLE = htmlspecialchars($_POST['ID_ROLE']);
   
    if (!empty($_POST['NOM_USER']) AND !empty($_POST['PRENOM_USER']) AND !empty($_POST['LOGIN_USER']) AND !empty($_POST['MDP_USER']) AND !empty($_POST['CONFI_MDP'])) 
    {
        if (password_verify($CONFI_MDP, $MDP_USER)) {
  
         $data  = user::getUtilisateurAccount($LOGIN_USER);      
     
         if ($data == false) {
  
          user::AJOUT_USER($NOM_USER,$PRENOM_USER,$LOGIN_USER,$MDP_USER,$ID_ROLE);
          $success ="Compte Créé avec Sucess !!!";
  
         }else{
          $erreur ="Le Login est déja utilisé !!!";
         }
          
        }else{
           $erreur = "Vos mots de passe ne correspondent pas !!!";
          
        }
    }else
     {
        $erreur = "Tous les champs doivent être remplis !!!";
       
     }
    

   
}

$ROLE=role::LISTE_ROLE();

$ECOLE = ecole::ECOLE_INFO();