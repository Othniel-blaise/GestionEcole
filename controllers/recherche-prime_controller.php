<?php

if ( $_SESSION['LIBELLE_ROLE'] == "" ) {
    redirect('login');
    }
  
  if (isset($_POST['verifier'])) {
  
    
      $DATE_DEBUT = htmlspecialchars($_POST['date_debut']);
      $DATE_FIN = htmlspecialchars($_POST['date_fin']);

     
      if (!empty($_POST['date_fin']) AND !empty($_POST['date_debut'])) 
  {
     

        $resultats= prime::RECHERCHE_PRIME_DATE($DATE_DEBUT, $DATE_FIN);
        $total  = prime::TOTAL_RECHERCHE_PRIME_DATE($DATE_DEBUT,$DATE_FIN);  
       
  }else{
   $erreur = "Remplissez tous les champs !!!";
  
  }
  
  }


  $ECOLE = ecole::ECOLE_INFO();