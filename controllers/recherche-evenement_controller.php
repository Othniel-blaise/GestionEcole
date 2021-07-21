    <?php
    if ($_SESSION['LIBELLE_ROLE'] == "") {
        redirect('autorisation');
    }
    $evenement =( isset($_POST['recherche']) && $_POST['date_debut'] !== '' && $_POST['date_debut'] !== '') ? Evenement::RechercheEvenement($_POST['date_debut'],$_POST['date_fin'] ) : Evenement::GetAllevenementInfo();
    $size = sizeof($evenement) > 0 ? true : false;