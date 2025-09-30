<?php
if ( $_SESSION['LIBELLE_ROLE'] == "" ) {
     redirect('login');
     }
if ($_GET['ID_BONUS']) {
       $ID_BONUS1 = htmlspecialchars($_GET['ID_BONUS']);
       $ID_ENS = htmlspecialchars($_GET['ID_ENS']);
       $ID_BONUS = new bonus($ID_BONUS1);
       $ID_ANNEE_SCOLARITE1 = anneeScolaire::LISTE_ANNEE();
       $ID_ANNEE = $ID_ANNEE_SCOLARITE1[0]["ID_ANNEE_SCOLARITE"];




       if (isset($_POST['modifSalaire'])) 
       {                                                       
              $ID_MOIS = htmlspecialchars($_POST['mois']);
              $MONTANT_BONUS = ($_POST['montant_s']);
              $DATE_BONUS = htmlspecialchars($_POST['date_s']);
              $INFO = htmlspecialchars($_POST['lib_dedu']);
       
              if (!empty($_POST['mois']) AND !empty($_POST['montant_s']) AND !empty($_POST['date_s'])) 
              {
                     
                     bonus::MODIFICATION_AVANCE($ID_MOIS , $ID_ANNEE_SCOLARITE1[0]["ID_ANNEE_SCOLARITE"] , $MONTANT_BONUS, $DATE_BONUS,$INFO,$ID_BONUS1);

                     redirect("profil-enseignant?ID_ENS=$ID_ENS");
                     $success = "Ajouté avec success";
              
              
              }else{
                     $erreur = "Tous les champs obligatoires doivent être remplis !!!";
              }
       }

  }
$ID_MOIS=salaire::LISTE_MOIS();


$ECOLE = ecole::ECOLE_INFO();