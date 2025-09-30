<?php

$ID_EVE = htmlspecialchars($_GET['ID_EVE']);
$evenement = new evenement($ID_EVE);
$ANCIEN = $evenement->MONTANT_EVE;

if (isset($_POST['modifMontant'])) {

    $MONTANT = htmlspecialchars($_POST['montant']);
    $MONTANT_EVE = $ANCIEN+$MONTANT;
   
   

    if (!empty($_POST['montant'])) 
{
   
       $test= evenement::MODIF_MONTANT($MONTANT_EVE,$ID_EVE);

        $ID_ELEVE1 = htmlspecialchars($_GET['ID_ELEVE_DELETE']);
        redirect("profil-eleve?ID_ELEVE= $ID_ELEVE1");

 
}else{
 $erreur = "Tous les champs obligatoires doivent être remplis !!!";

}


   
}

$ECOLE = ecole::ECOLE_INFO();