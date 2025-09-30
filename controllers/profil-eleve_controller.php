<?php

if ( $_SESSION['LIBELLE_ROLE'] == "" ) {
    redirect('login');
    }

 if (isset($_GET['ID_EVE'])) {
        $ID_EVE = $_GET['ID_EVE'];
        $resultats = evenement::deleteOneEvenement($_GET['ID_EVE']);
        $ID_ELEVE1 = htmlspecialchars($_GET['ID_ELEVE_DELETE']);
        redirect("profil-eleve?ID_ELEVE= $ID_ELEVE1");
       }


 if (isset($_GET['ID_CANTINE_SUP'])) {

        cantine::deleteOneCantine($_GET['ID_CANTINE_SUP']);
        $ID_ELEVE1 = htmlspecialchars($_GET['ID_ELEVE_DELETE']);
        redirect("profil-eleve?ID_ELEVE= $ID_ELEVE1");
       }

if ($_GET['ID_PAIEMENT_DELETE']) {
    $ID_ELEVE1 = htmlspecialchars($_GET['ID_ELEVE_DELETE']);
    $ID_PAIEMENT= htmlspecialchars($_GET['ID_PAIEMENT_DELETE']);
    paiement::deleteOnePaiement($_GET['ID_PAIEMENT_DELETE']);
   // debug($ID_ELEVE1);
    redirect("profil-eleve?ID_ELEVE= $ID_ELEVE1");
}

if ($_GET['ID_ELEVE']) {
    $ID_ELEVE = htmlspecialchars($_GET['ID_ELEVE']);
    $infoEleve = eleve::INFO_ELEVE($ID_ELEVE);
    $salle = salle::SALLE_ELEVE($_GET['ID_ELEVE']);
    $resultats = paiement::LISTE_VERSEMENT_ELEVE($ID_ELEVE);
    $resultat = evenement::VERSEMENT_EVENEMENT_ELEVE($ID_ELEVE);
    $cantine =cantine:: LISTE_CANTINE_ELEVE($ID_ELEVE);
    $annee = anneeScolaire::LISTE_ANNEE();
    $montant = paiement::MONTANT_VERSE($ID_ELEVE);
}

if (isset($_POST['cantine'])) {
    $ID_ANNEE_SCOLARITE1 = anneeScolaire::ID_ANNEE();
    $ID_ANNEE_SCOLARITE1[0]["ID_ANNEE_SCOLARITE"];                                                                        
    $ID_MOIS = htmlspecialchars($_POST['mois']);
    $MONTANT_CANTINE = htmlspecialchars($_POST['montant_cantine']);
    $DATE_CANTINE = htmlspecialchars($_POST['date_cantine']);
   
    if (!empty($_POST['mois']) AND !empty($_POST['montant_cantine'])) 
{
   
       cantine::AJOUT_CANTINE($ID_ELEVE,$ID_MOIS,$annee[0]["ID_ANNEE_SCOLARITE"],$DATE_CANTINE,$MONTANT_CANTINE);
       redirect("profil-eleve?ID_ELEVE= $ID_ELEVE");
       $success = "Ajouté avec success";

 
}else{
 $erreur = "Tous les champs obligatoires doivent être remplis !!!";

}
 
}

if (isset($_POST['ajoutPaiement'])) {
    $ID_ANNEE_SCOLARITE1 = anneeScolaire::ID_ANNEE();
    $ID_ANNEE_SCOLARITE1[0]["ID_ANNEE_SCOLARITE"];                                                                        
    $ID_VERSEMENT = htmlspecialchars($_POST['versement']);
    $MONTANT_PAIEMENT = htmlspecialchars($_POST['montant']);
    $DATE_PAIEMENT = htmlspecialchars($_POST['date_paiement']);
   
    if (!empty($_POST['versement']) AND !empty($_POST['montant']) AND !empty($_POST['date_paiement'])) 
{
   
       paiement::AJOUT_PAIEMENT($ID_ELEVE,$ID_VERSEMENT,$annee[0]["ID_ANNEE_SCOLARITE"],$DATE_PAIEMENT,$MONTANT_PAIEMENT);
       redirect("profil-eleve?ID_ELEVE= $ID_ELEVE");
       $success = "Ajouté avec success";

 
}else{
 $erreur = "Tous les champs obligatoires doivent être remplis !!!";

}
 
}

if (isset($_POST['ajoutActivite'])) {
    $DATE_INSCRIPTION = date('Y-m-d');                                                                       
    $ID_TYPE_EVE = htmlspecialchars($_POST['evenement']);
    $MONTANT_EVE = htmlspecialchars($_POST['montant_acti']);
 
    if (!empty($_POST['evenement']) AND !empty($_POST['montant_acti']) ) 
{
   
       evenement::AJOUT_EVENEMENT($ID_ELEVE,$ID_TYPE_EVE,$annee[0]["ID_ANNEE_SCOLARITE"],$DATE_INSCRIPTION,$MONTANT_EVE);
       redirect("profil-eleve?ID_ELEVE= $ID_ELEVE");
       $success = "Ajouté avec success";

 
}else{
 $erreur = "Tous les champs obligatoires doivent être remplis !!!";

}
 
}


$ID_VERSEMENT = versement::LISTE_VERSEMENT();

$ID_EVENEMENT = versement::LISTE_EVENEMENT();

$ID_MOIS = cantine::LISTE_MOIS();


$ECOLE = ecole::ECOLE_INFO();