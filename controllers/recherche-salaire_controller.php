<?php

if (isset($_POST['verifier'])) {
  
    
    $ID_ANNEE_SCOLARITE = htmlspecialchars($_POST['id_annee']);
    $ID_MOIS = htmlspecialchars($_POST['id_mois']);

    if (!empty($_POST['id_annee']) AND !empty($_POST['id_mois'])) 
{

          if ($ID_MOIS == 'Tous') {

               $resultats= salaire::LISTE_SALAIRE_ANNEE($ID_ANNEE_SCOLARITE);
               $total = salaire::TOTAL_LISTE_SALAIRE_ANNEE($ID_ANNEE_SCOLARITE);
               $deduction = salaire::TOTAL_LISTE_DEDUCTION_ANNEE($ID_ANNEE_SCOLARITE);

          }else {

            $resultats= salaire::LISTE_SALAIRE_MOIS($ID_MOIS,$ID_ANNEE_SCOLARITE);
            $total = salaire::TOTAL_LISTE_SALAIRE_MOIS($ID_MOIS,$ID_ANNEE_SCOLARITE);
            $deduction = salaire::TOTAL_LISTE_DEDUCTION_MOIS($ID_MOIS,$ID_ANNEE_SCOLARITE);
          }
   
      
  
}else{
 $erreur = "Remplissez tous les champs !!!";

}

} 

$ID_MOIS = cantine::LISTE_MOIS();
$ID_ANNEE = anneeScolaire::ID_ANNEE();


$ECOLE = ecole::ECOLE_INFO();