<?php 
   $ECOLE = ecole::ECOLE_INFO();

 //$req = date('Y-m-d')- $ECOLE[0]["DATE_REABON"];
 //debug($req);

if (isset($_POST['formConnect'])) {

  if ($ECOLE[0]['TYPE'] <= 2 AND date('Y-m-d') > $ECOLE[0]["DATE_REABON"] ) {

    redirect('abon');

  }else {

    $nom_user_con = htmlspecialchars($_POST['nom_user_con']);
    $mot_de_passe_con = htmlspecialchars($_POST['mot_de_passe_con']);

  if (empty($_POST['nom_user_con']) || empty($_POST['mot_de_passe_con'])) {

    $erreur="Tous les champs doivent être remplis";

      }else{

        
        $data  = user::getUtilisateurAccount($_POST['nom_user_con']);
         if ($data) {


          if (password_verify($_POST['mot_de_passe_con'],$data['MDP_USER']) ) {



           $data1  = user::getUtilisateurRole($_POST['nom_user_con']);

              $_SESSION['ID_USER']= $data1['ID_USER'];
              $_SESSION['NOM_USER']       = $data1['NOM_USER'];
              $_SESSION['PRENOM_USER']       = $data1['PRENOM_USER'];
              $_SESSION['LIBELLE_ROLE']   = $data1['LIBELLE_ROLE'];
              $_SESSION['LOGIN_USER']     = $data1['LOGIN_USER'];
          if ($data1) 
          {

              if (isset($data1['LIBELLE_ROLE'])) {

                if ($ECOLE[0]["NOM_ECOLE"]==""){
                  
                   redirect('parametre-ecole?ECOLE=1');

                }else {
                  
                  redirect('home');
                }

                

              }
          }

          }else
          {
            $erreur="Mot de passe incorret !!!";
            
          }
  
         }else
         {
          $erreur="Le Nom Utilisateur ".$nom_user_con." n'existe pas, contactez le chef";

         }
        }
    
  }

  
   }

   $ECOLE = ecole::ECOLE_INFO();
