<?php
if ( $_SESSION['LIBELLE_ROLE'] == "" ) {
    redirect('login');
    }

  if (isset($_POST['verifier'])) {
  
    
      $SALLE = htmlspecialchars($_POST['salle']);
      $CLASSE = htmlspecialchars($_POST['classe']);
     
  
     
      if (!empty($_POST['salle']) AND !empty($_POST['classe'])) 
  {

           

     $resultats= salle::LISTE_ELEVE($SALLE,$CLASSE);
            

  }else{
   $erreur = "Remplissez tous les champs !!!";
  
  }
  
  }

    $ECOLE = ecole::ECOLE_INFO();
    $ID_SALLE = salle::LISTE_SALLE();
    $ID_SECTION = section::LISTE_SECTION();