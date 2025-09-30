<?php
if ( $_SESSION['LIBELLE_ROLE'] == "" ) {
     redirect('login');
     }
if ($_GET['ID_PAIEMENT']) {
       $CODE_PAIEMENT = htmlspecialchars($_GET['ID_PAIEMENT']);
       $ID_PAIEMENT = new paiement($CODE_PAIEMENT);
  }


  if (isset($_POST['modifyPaiement'])) {

          $ID_VERSEMENT =  htmlspecialchars($_POST['versement']);
           $DATE_PAIEMENT = htmlspecialchars($_POST['date_paiement']);
          $MONTANT_PAIEMENT =  htmlspecialchars($_POST['nouveau_montant']);
 
 
 
      if (!empty($_POST['date_paiement']) AND !empty($_POST['nouveau_montant']) AND !empty($_POST['versement']))
      {
 
            paiement::MODIF_PAIEMENT($ID_VERSEMENT, $DATE_PAIEMENT,$MONTANT_PAIEMENT,$CODE_PAIEMENT);
            redirect("profil-eleve?ID_ELEVE=$ID_PAIEMENT->ID_ELEVE");
      }
 }
 $ID_VERSEMENT = versement::LISTE_VERSEMENT();

 $ECOLE = ecole::ECOLE_INFO();