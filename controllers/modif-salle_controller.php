<?php
if ( $_SESSION['LIBELLE_ROLE'] == "" ) {
     redirect('login');
     }
if ($_GET['ID_SALLE']) {
       $ID_SALLE = htmlspecialchars($_GET['ID_SALLE']);
       $salle = new salle($ID_SALLE);

       //die(var_dump($ID_ANNEE_SCOLARITE1[0]));


       if (isset($_POST['modifSalle'])) 
       {                                                      
             
              $SALLE = ($_POST['salle']);
              $ENSEIGNANT = ($_POST['enseignant']);
              $CONTACT = ($_POST['contact']);
           
       
              if (!empty($_POST['salle'])) 
              {
                     
                     salle::MODIF_SALLE($SALLE,$ENSEIGNANT,$CONTACT,$ID_SALLE);
                   
                     redirect("ajout-salle");
                     $success = "Ajouté avec success";
              
              
              }else{
                     $erreur = "Tous les champs obligatoires doivent être remplis !!!";
              }
       }

  }


$ECOLE = ecole::ECOLE_INFO();