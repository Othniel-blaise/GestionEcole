<?php

if (isset($_GET['ID_SALLE'])) {

    salle::deleteOneSalle($_GET['ID_SALLE']);
    redirect("ajout-salle");
   }


if ( $_SESSION['LIBELLE_ROLE'] == "" ) {
    redirect('login');
    }

    if (isset($_POST['ajoutSalle'])) {

  
        $SALLE = htmlspecialchars($_POST['salle']);
        $ENSEIGNANT = htmlspecialchars($_POST['enseignant']);
        $CONTACT = htmlspecialchars($_POST['contact']);
       
        if (!empty($_POST['salle'])) 
    {
       
           $test= salle::AJOUT_SALLE($SALLE,$ENSEIGNANT,$CONTACT);
           $success = "Ajouté avec success";
    
     
    }else{
     $erreur = "Tous les champs obligatoires doivent être remplis !!!";
    
    }
    
           
        
    
       
    }
    
$resultats=salle::LISTE_SALLE();
$ECOLE = ecole::ECOLE_INFO();