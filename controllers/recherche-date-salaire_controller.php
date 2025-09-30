<?php

if ( $_SESSION['LIBELLE_ROLE'] == "" ) {
    redirect('login');
    }
  
  if (isset($_POST['verifier'])) {
  
    
      $DATE_DEBUT = htmlspecialchars($_POST['date_debut']);
      $DATE_FIN = htmlspecialchars($_POST['date_fin']);

     
      if (!empty($_POST['date_fin']) AND !empty($_POST['date_debut'])) 
  {
     

        $resultats= salaire::RECHERCHE_SALAIRE_DATE($DATE_DEBUT, $DATE_FIN);
        $total  = salaire::TOTAL_RECHERCHE_SALAIRE_DATE($DATE_DEBUT,$DATE_FIN);  
        $deduction = salaire :: TOTAL_RECHERCHE_DEDUCTION_DATE($DATE_DEBUT,$DATE_FIN); 
    
  }else{
   $erreur = "Remplissez tous les champs !!!";
  
  }
  
  }


  $ECOLE = ecole::ECOLE_INFO();