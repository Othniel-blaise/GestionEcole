<?php

if ( $_SESSION['LIBELLE_ROLE'] == "" ) {
    redirect('login');
    }
  
  if (isset($_POST['verifier'])) {
  
    
      $ID_ANNEE_SCOLARITE = htmlspecialchars($_POST['id_annee']);
      $ID_MOIS = htmlspecialchars($_POST['id_mois']);
      $ID_CLASSE = htmlspecialchars($_POST['id_section']);
  
     
      if (!empty($_POST['id_annee']) AND !empty($_POST['id_mois'])) 
  {

            if ($ID_CLASSE == 'Tous') {

                 $resultats= cantine::LISTE_CANTINE_PAR_MOIS_TOUS($ID_ANNEE_SCOLARITE,$ID_MOIS);
                 $total = cantine::LISTE_CANTINE_PAR_MOIS_TOUS_TOTAL($ID_ANNEE_SCOLARITE,$ID_MOIS);

            }else {

                $resultats= cantine::LISTE_CANTINE_PAR_MOIS($ID_ANNEE_SCOLARITE,$ID_MOIS,$ID_CLASSE);
                $total = cantine::LISTE_CANTINE_PAR_MOIS_TOTAL($ID_ANNEE_SCOLARITE,$ID_MOIS,$ID_CLASSE);
            }
     
        
    
  }else{
   $erreur = "Remplissez tous les champs !!!";
  
  }
  
  }

$ID_MOIS = cantine::LISTE_MOIS();
$ID_ANNEE = anneeScolaire::ID_ANNEE();
$ID_SECTION = section::LISTE_SECTION();

$ECOLE = ecole::ECOLE_INFO();