<?php
if ( $_SESSION['LIBELLE_ROLE'] == "" ) {
     redirect('login');
     }
if ($_GET['ID_CANTINE']) {
       $ID_CANTINE1 = htmlspecialchars($_GET['ID_CANTINE']);
       $ID_CANTINE = new cantine($ID_CANTINE1);
  }

  if (isset($_POST['modifyCantine'])) {

    $ID_MOIS =  htmlspecialchars($_POST['mois']);
    $DATE_CANTINE = htmlspecialchars($_POST['date_cantine']);
    $MONTANT_CANTINE =  htmlspecialchars($_POST['nouveau_montant']);

if (!empty($_POST['mois']) AND !empty($_POST['date_cantine']) AND !empty($_POST['nouveau_montant']))
{

      cantine::MODIF_CANTINE($ID_MOIS, $DATE_CANTINE,$MONTANT_CANTINE,$ID_CANTINE1);
      redirect("profil-eleve?ID_ELEVE=$ID_CANTINE->ID_ELEVE");
}else {
    $erreur = "Remplissez les Champs !!!";
}
}

  $ID_MOIS = cantine::LISTE_MOIS();


  $ECOLE = ecole::ECOLE_INFO();