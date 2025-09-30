<?php
if ( $_SESSION['LIBELLE_ROLE'] == "" ) {
     redirect('login');
     }
if ($_GET['ID_AVANCE']) {
       $ID_AVANCE1 = htmlspecialchars($_GET['ID_AVANCE']);
       $ID_ENS = htmlspecialchars($_GET['ID_ENS']);
       $ID_AVANCE = new avance($ID_AVANCE1);
       $ID_ANNEE_SCOLARITE1 = anneeScolaire::LISTE_ANNEE();
       $ID_ANNEE = $ID_ANNEE_SCOLARITE1[0]["ID_ANNEE_SCOLARITE"];

       //die(var_dump($ID_ANNEE_SCOLARITE1[0]));


       if (isset($_POST['ModifAva'])) 
       {                                                      
              $ID_MOIS = htmlspecialchars($_POST['mois']);
              $MONTANT_AVANCE = ($_POST['montant_s']);
              $DATE_AVANCE = htmlspecialchars($_POST['date_s']);
              $INFO  = htmlspecialchars($_POST['lib_avance']);
       
              if (!empty($_POST['mois']) AND !empty($_POST['montant_s']) AND !empty($_POST['date_s'])) 
              {
                     
                     avance::MODIFICATION_AVANCE($ID_MOIS,$ID_ANNEE_SCOLARITE1[0]["ID_ANNEE_SCOLARITE"],$MONTANT_AVANCE,$DATE_AVANCE,$INFO,$ID_AVANCE1);

                     redirect("profil-enseignant?ID_ENS=$ID_ENS");
                     $success = "Ajouté avec success";
              
              
              }else{
                     $erreur = "Tous les champs obligatoires doivent être remplis !!!";
              }
       }

  }
$ID_MOIS=salaire::LISTE_MOIS();


$ECOLE = ecole::ECOLE_INFO();