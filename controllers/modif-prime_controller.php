<?php
if ( $_SESSION['LIBELLE_ROLE'] == "" ) {
     redirect('login');
     }
if ($_GET['ID_PRIME']) {
       $ID_PRIME1 = htmlspecialchars($_GET['ID_PRIME']);
       $ID_ENS = htmlspecialchars($_GET['ID_ENS']);
       $ID_PRIME = new prime($ID_PRIME1);
       $ID_ANNEE_SCOLARITE1 = anneeScolaire::LISTE_ANNEE();
       $ID_ANNEE = $ID_ANNEE_SCOLARITE1[0]["ID_ANNEE_SCOLARITE"];

       //die(var_dump($ID_ANNEE_SCOLARITE1[0]));


       if (isset($_POST['modifPrime'])) 
       {                                                      
             
              $MONTANT_PRIME = ($_POST['montant_p']);
              $DATE_PRIME = htmlspecialchars($_POST['date_p']);
              $INFO  = htmlspecialchars($_POST['lib_dedu']);
       
              if (!empty($_POST['montant_p']) AND !empty($_POST['date_p'])) 
              {
                     
                     prime::MODIFICATION_PRIME($ID_ANNEE_SCOLARITE1[0]["ID_ANNEE_SCOLARITE"],$MONTANT_PRIME , $DATE_PRIME, $INFO,$ID_PRIME1);
                   
                     redirect("profil-enseignant?ID_ENS=$ID_ENS");
                     $success = "Ajouté avec success";
              
              
              }else{
                     $erreur = "Tous les champs obligatoires doivent être remplis !!!";
              }
       }

  }
$ID_MOIS=salaire::LISTE_MOIS();

$ECOLE = ecole::ECOLE_INFO();