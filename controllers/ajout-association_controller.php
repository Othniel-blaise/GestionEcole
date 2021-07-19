<?php 
if ($_SESSION['LIBELLE_ROLE'] != "Admin" AND $_SESSION['LIBELLE_ROLE'] != "Utilisateur") {
    redirect('login');
  }
if (isset($_POST['AjoutAssociation'])) {

    $nombre = Association::NOMBRE_ENREGISTREMENT();
    $NUM_DACPH = htmlspecialchars($_POST['numero_dacph']);
    $NOM_ASSOCIATION = htmlspecialchars($_POST['nom_structure']);
    $CODE_ASSOCIATION = "MPB-".$NUM_DACPH."-".++$nombre[0]['nombre'];
    $DATE_CREATION = htmlspecialchars($_POST['date_creation']);
    $NUM_RECEPISE = htmlspecialchars($_POST['num_recepise']);
    $SIGLE_ASSOCIATION = htmlspecialchars($_POST['sigle']);
    $CODE_LOCALITE = htmlspecialchars($_POST['localite']);
    $NB_ADHERENT =  htmlspecialchars($_POST['nb_adherent']);
    $CODE_TYPE_ASSOCIATION =  htmlspecialchars($_POST['type_association']);
    $CODE_GENRE =  htmlspecialchars($_POST['genre']);
    $OBJECTIF =  htmlspecialchars($_POST['objectifs']);
    $FINANCEMENT =  htmlspecialchars($_POST['financement']);
    $ACTIVITE_PHARE =  htmlspecialchars($_POST['activite']);
    $RAISON_SOCIALE =  htmlspecialchars($_POST['raison']);
    $NOM_MEMBRES =  htmlspecialchars($_POST['nom_se']);
    $PRENOM_MEMBRES=  htmlspecialchars($_POST['prenom_se']);
    $CONTACT_MEMBRES =  htmlspecialchars($_POST['num_se']);
    $EMAILS =  htmlspecialchars($_POST['email_se']); 
    $NOM_MEMBREP =  htmlspecialchars($_POST['nomp']);
    $PRENOM_MEMBREP=  htmlspecialchars($_POST['prenomp']);
    $CONTACT_MEMBREP =  htmlspecialchars($_POST['nump']);
    $EMAILP =  htmlspecialchars($_POST['emailp']);
    $AVATARP =  "assets/fichier/president/".$_FILES['photop']['name'];
    $CODE_DOMAINE = $_POST['code_domaine'];
    $uploadDir = 'assets/fichier/document/';
    $uploadFile = $uploadDir . $_FILES['bureau']['name'];
    $uploadFileFondateur = $uploadDir . $_FILES['fondateur']['name'];
    $uploadFilecommissaire = $uploadDir . $_FILES['commissaire']['name'];
    $uploadFileverbal = $uploadDir . $_FILES['verbal']['name'];
    $uploadFilereglement = $uploadDir . $_FILES['reglement']['name'];
    $uploadFilerecepise = $uploadDir . $_FILES['recepise']['name'];
    $uploadFileelection = $uploadDir . $_FILES['election']['name'];
    if (($_FILES['bureau']['name'] !=  "") AND ($_FILES['fondateur']['name'] != "") AND ($_FILES['verbal']['name'] != "") AND ($_FILES['reglement']['name'] != "") AND ($_FILES['recepise']['name'] != "") AND ($_FILES['election']['name'] != "")) {
        $CODE_STATUT='1';
    }else{
        $CODE_STATUT='2';
    }
    
    if (!empty($_POST['nom_structure']) AND !empty($_POST['date_creation']) AND !empty($_POST['numero_dacph']) AND !empty($_POST['num_recepise']) AND !empty($_POST['sigle']) AND !empty($_POST['localite']) AND !empty($_POST['nb_adherent']) AND!empty($_POST['type_association']) AND !empty($_POST['genre']) AND !empty($_POST['objectifs']) AND !empty($_POST['financement']) AND !empty($_POST['activite'])AND !empty($_POST['raison'])AND !empty($_POST['nomp']) AND !empty($_POST['prenomp']) AND !empty($_POST['nump'])AND !empty($_POST['nom_se']) AND !empty($_POST['prenom_se']) AND!empty($_POST['num_se'])) 
{
    $data = Association::VERIFICATION_DACPH($NUM_DACPH);

    if ($data==false) {

                if ($_FILES['bureau']['name'] != "") {
                    move_uploaded_file($_FILES['bureau']['tmp_name'], $uploadFile);
                        Document::AJOUT_DOCUMENT("1",$CODE_ASSOCIATION,$uploadFile);
                }else {
                    Document::AJOUT_DOCUMENT("1",$CODE_ASSOCIATION,"");
                }
                if ($_FILES['fondateur']['name'] != "") {
                    move_uploaded_file($_FILES['fondateur']['tmp_name'], $uploadFileFondateur);
                        Document::AJOUT_DOCUMENT("2",$CODE_ASSOCIATION,$uploadFileFondateur);
                }else {
                    Document::AJOUT_DOCUMENT("2",$CODE_ASSOCIATION,"");
                }

                if ($_FILES['commissaire']['name'] != "") {
                    move_uploaded_file($_FILES['commissaire']['tmp_name'], $uploadFilecommissaire);
                        Document::AJOUT_DOCUMENT("3",$CODE_ASSOCIATION,$uploadFilecommissaire);
                }else {
                    Document::AJOUT_DOCUMENT("3",$CODE_ASSOCIATION,"");
                }
                if ($_FILES['verbal']['name'] != "") {
                    move_uploaded_file($_FILES['verbal']['tmp_name'], $uploadFileverbal);
                        Document::AJOUT_DOCUMENT("4",$CODE_ASSOCIATION,$uploadFileverbal);
                }else {
                    Document::AJOUT_DOCUMENT("4",$CODE_ASSOCIATION,"");
                }

                if ($_FILES['reglement']['name'] != "") {
                    move_uploaded_file($_FILES['reglement']['tmp_name'], $uploadFilereglement);
                        Document::AJOUT_DOCUMENT("5",$CODE_ASSOCIATION,$uploadFilereglement);
                }else {
                    Document::AJOUT_DOCUMENT("5",$CODE_ASSOCIATION,"");
                }
                if ($_FILES['recepise']['name'] != "") {
                    move_uploaded_file($_FILES['recepise']['tmp_name'], $uploadFilerecepise);
                        Document::AJOUT_DOCUMENT("6",$CODE_ASSOCIATION,$uploadFilerecepise);
                }else {
                    Document::AJOUT_DOCUMENT("6",$CODE_ASSOCIATION,"");
                }
                if ($_FILES['election']['name'] != "") {
                    move_uploaded_file($_FILES['election']['tmp_name'], $uploadFileelection);
                        Document::AJOUT_DOCUMENT("7",$CODE_ASSOCIATION,$uploadFileelection);
                }else{
                    Document::AJOUT_DOCUMENT("7",$CODE_ASSOCIATION,"");
                }

        Association::AJOUT_ASSOCIATION($CODE_ASSOCIATION ,$CODE_TYPE_ASSOCIATION,$CODE_STATUT,$CODE_GENRE,$CODE_LOCALITE,$NOM_ASSOCIATION,$SIGLE_ASSOCIATION,$DATE_CREATION,$NUM_RECEPISE,$NUM_DACPH,$NB_ADHERENT,$OBJECTIF,$FINANCEMENT,$ACTIVITE_PHARE,$RAISON_SOCIALE); 
        if ($_FILES['photop']['name'] != "") {
            move_uploaded_file($_FILES['photop']['tmp_name'], $AVATARP);
            bureau::add_membre_bureau("1",$CODE_ASSOCIATION, $NOM_MEMBREP, $PRENOM_MEMBREP, $CONTACT_MEMBREP, $EMAILP,$AVATARP);
        }else {
            bureau::add_membre_bureau("1",$CODE_ASSOCIATION, $NOM_MEMBREP, $PRENOM_MEMBREP, $CONTACT_MEMBREP, $EMAILP,"");
        }
        bureau::add_membre_bureau("2",$CODE_ASSOCIATION, $NOM_MEMBRES, $PRENOM_MEMBRES, $CONTACT_MEMBRES, $EMAILS,"");
        
        
        foreach($CODE_DOMAINE as $key => $DOMAINE){
            $CURRENTVALUE = intval($DOMAINE);
            Intervenir::AJOUT_INTERVENIR($CODE_ASSOCIATION, $CURRENTVALUE);
        }
   
    }else{
        
        $erreur = "Le numéro DACPH existe déja";
    }
 
}else{
 $erreur = "Tous les champs obligatoires doivent être remplis !!!";

}

       
    

   
}
$listeDesLocalites = Localite::LISTE_LOCALITE();
$listeDesDomaines = Domaine::LISTE_DOMAINE();
$listeTypeAssociation = TypeAssociation::LISTE_TYPE_ASSOCIATION();
$listeGenre = Genre::LISTE_GENRE();
