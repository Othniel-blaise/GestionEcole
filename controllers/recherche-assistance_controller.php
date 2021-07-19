<?php
  if ($_SESSION['LIBELLE_ROLE'] == "") {
    redirect('autorisation');
  }
$assistance =( isset($_POST['recherche']) && $_POST['date_debut'] !== '' && $_POST['date_debut'] !== '') ? Assistance::RechercheAssistance($_POST['date_debut'],$_POST['date_fin'] ) : Assistance::GetAllAssistanceInfo();
$size = sizeof($assistance) > 0 ? true : false;