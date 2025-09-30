<?php

if ( $_SESSION['LIBELLE_ROLE'] == "" ) {
    redirect('login');
    }
  
  if (isset($_POST['verifier'])) {
  
    
      $DATE_DEBUT = htmlspecialchars($_POST['date_debut']);
      $DATE_FIN = htmlspecialchars($_POST['date_fin']);
      $ID_ANNEE = htmlspecialchars($_POST['id_annee']);
      $ID_CLASSE = htmlspecialchars($_POST['id_section']);
  
     
      if (!empty($_POST['id_annee']) AND !empty($_POST['id_section']) AND !empty($_POST['date_fin']) AND !empty($_POST['date_debut'])) 
  {

            if ($ID_CLASSE == 'Tous') {

                 $resultats= cantine::RECHERCHE_PAIEMENT_CANTINE_TOUS($DATE_DEBUT,$DATE_FIN,$ID_ANNEE);
                 $total  = cantine::RECHERCHE_PAIEMENT_CANTINE_TOUS_TOTAL($DATE_DEBUT,$DATE_FIN,$ID_ANNEE);

            }else {

                $resultats= cantine::RECHERCHE_PAIEMENT_CANTINE($DATE_DEBUT,$DATE_FIN,$ID_ANNEE,$ID_CLASSE);
                $total = cantine::RECHERCHE_PAIEMENT_CANTINE_TOTAL($DATE_DEBUT,$DATE_FIN,$ID_ANNEE,$ID_CLASSE);
            }
     
        
    
  }else{
   $erreur = "Remplissez tous les champs !!!";
  
  }
  
  }

$ID_MOIS = cantine::LISTE_MOIS();
$ID_ANNEE = anneeScolaire::ID_ANNEE();
$ID_SECTION = section::LISTE_SECTION();

$ECOLE = ecole::ECOLE_INFO();