<?php

if ( $_SESSION['LIBELLE_ROLE'] == "" ) {
    redirect('login');
    }
  
  if (isset($_POST['verifier'])) {
  
    
      $ID_ANNEE_SCOLARITE = htmlspecialchars($_POST['annee']);
      $ID_ELEVE = htmlspecialchars($_POST['eleve']);
  
     
      if (!empty($_POST['eleve']) AND !empty($_POST['annee'])) 
  {
     
    $resul= paiement::LISTE_PAIEMENT_ELEVE_BY_MATRI($ID_ELEVE,$ID_ANNEE_SCOLARITE);
      $total = paiement :: LISTE_PAIEMENT_ELEVE_BY_MATRI_TOTAL($ID_ELEVE,$ID_ANNEE_SCOLARITE);
    
  }else{
   $erreur = "Remplissez tous les champs !!!";
  
  }
  
  }


$ID_ANNEE = anneeScolaire::ID_ANNEE();
$ID_ELEVE=eleve::LISTE();

$ECOLE = ecole::ECOLE_INFO();