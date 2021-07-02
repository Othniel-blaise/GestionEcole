<?php 


if (isset($_POST['formConnect'])) {

  $nom_user_con = htmlspecialchars($_POST['nom_user_con']);
  $mot_de_passe_con = htmlspecialchars($_POST['mot_de_passe_con']);

  if (empty($_POST['nom_user_con']) || empty($_POST['mot_de_passe_con'])) {

    $erreur="Tous les champs doivent être remplis";

      }else{

        
        $data  = Utilisateur::getUtilisateurAccount($_POST['nom_user_con']);
         if ($data) {


          if (password_verify($_POST['mot_de_passe_con'],$data['MOT_DE_PASSE']) ) {



           $data1  = Utilisateur::getUtilisateurRole($_POST['nom_user_con']);

              $_SESSION['ID_USER']= $data1['ID_USER'];
              $_SESSION['NOM_USER']       = $data1['NOM_USER'];
              $_SESSION['PRENOM_USER']       = $data1['PRENOM_USER'];
              $_SESSION['MATRICULE_USER']  = $data['MATRICULE_USER'];
              $_SESSION['LIBELLE_ROLE']   = $data1['LIBELLE_ROLE'];
              $_SESSION['LIBELLE_FONCTION']  = $data1['LIBELLE_FONCTION'];
              $_SESSION['NUMERO_USER']    = $data1['NUMERO_USER'];
              $_SESSION['EMAIL_USER']        = $data1['EMAIL_USER'];
              $_SESSION['LOGIN_USER']     = $data1['LOGIN_USER'];
              $_SESSION['LIBELLE_FONCTION']     = $data1['LIBELLE_FONCTION'];
              $_SESSION['LIBELLE_DIRECTION']     = $data1['LIBELLE_DIRECTION'];
              $_SESSION['PHOTO_USER']     = $data1['PHOTO_USER'];
            
          if ($data1) 
          {

              if (isset($data1['LIBELLE_ROLE'])) {

                redirect('accueil');

              }
          }

          }else
          {
            $erreur="Mot de passe incorret !!!";
            
          }
  
         }else
         {
          $erreur="Le Nom Utilisateur ".$nom_user_con." n'existe pas, contactez la Direction Informatique";

         }
        }
   }

