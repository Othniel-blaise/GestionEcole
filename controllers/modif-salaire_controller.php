<?php
if ( $_SESSION['LIBELLE_ROLE'] == "" ) {
     redirect('login');
     }
if ($_GET['ID_SALAIRE']) {
       $ID_SALAIRE1 = htmlspecialchars($_GET['ID_SALAIRE']);
       $ID_ENS = htmlspecialchars($_GET['ID_ENS']);
       $ID_SALAIRE = new salaire($ID_SALAIRE1);




       if (isset($_POST['modifSalaire'])) 
       {                                                       
              $ID_MOIS = htmlspecialchars($_POST['mois']);
              $MONTANT_SALAIRE = ($_POST['montant_s']);
              $DATE_SALAIRE = htmlspecialchars($_POST['date_s']);
              $DEDUCTION_SALAIRE = htmlspecialchars($_POST['deduction']);
              $LIBELLE_DEDUCTION = ($_POST['lib_dedu']);
       
              if (!empty($_POST['mois']) AND !empty($_POST['montant_s']) AND !empty($_POST['date_s'])) 
              {
                     
                     salaire::MODIFICATION_SALAIRE($ID_MOIS,$MONTANT_SALAIRE, $DATE_SALAIRE,$DEDUCTION_SALAIRE,$LIBELLE_DEDUCTION,$ID_SALAIRE1);

                     redirect("profil-enseignant?ID_ENS=$ID_ENS");
                     $success = "Ajouté avec success";
              
              
              }else{
                     $erreur = "Tous les champs obligatoires doivent être remplis !!!";
              }
       }

  }
$ID_MOIS=salaire::LISTE_MOIS();

$ECOLE = ecole::ECOLE_INFO();