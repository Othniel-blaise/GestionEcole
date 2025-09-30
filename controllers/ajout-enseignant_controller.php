<?php
if ( $_SESSION['LIBELLE_ROLE'] == "" ) {
    redirect('login');
    }

if (isset($_POST['ajoutEnsei'])) {
 
    $NOM_ENS = htmlspecialchars($_POST['ens_nom']);
    $PRENOM_ENS = htmlspecialchars($_POST['ens_prenom']);
    $MATRICULE_ENS = htmlspecialchars($_POST['mat_ens']);
    $NBRE_ENFANTS =  htmlspecialchars($_POST['nbre_enf']);
    $FONCTION =  htmlspecialchars($_POST['fonction']);
    $ANNEE_ENTRE = htmlspecialchars($_POST['année']);
    $NUMERO_CNPS =  htmlspecialchars($_POST['num_cnps']);
    $MONTANT_MENSUEL =  htmlspecialchars($_POST['montant_men']);
    $MONTANT_ANNUEL =  htmlspecialchars($_POST['montant_an']);
    $PHOTO = "assets/img/photo.jpg";
    $NUMERO_TEL = htmlspecialchars($_POST['num_tel']);
    $SITUATION_FAMILIALE = htmlspecialchars($_POST['famille']);
    $CLASSE = htmlspecialchars($_POST['el_section']);
    $STATUT = 1;

   
     
    if (!empty($_POST['ens_nom']) AND !empty($_POST['mat_ens']) AND !empty($_POST['ens_prenom']) AND !empty($_POST['nbre_enf']) AND!empty($_POST['fonction']) AND !empty($_POST['num_cnps']) AND !empty($_POST['montant_men']) AND !empty($_POST['montant_an'])) 
{
   
if ($_FILES['en_photo']['name'] != '') {
	
	$tailleMax = 7097152;
 	$extensionsValides = array('jpg', 'jpeg', 'gif', 'png');
 	if ($_FILES['en_photo']['size'] <= $tailleMax) {
 		$extensionUpload = strtolower(substr(strrchr($_FILES['en_photo']['name'], '.'), 1));
 		if (in_array($extensionUpload, $extensionsValides)) {
 			$cheminAvatar = "assets/fichier/photo-ensei/".$_FILES['en_photo']['name'];
 			$resultat = move_uploaded_file($_FILES['en_photo']['tmp_name'], $cheminAvatar);

            enseignant::AJOUT_ENSEI($NOM_ENS,$PRENOM_ENS,$MATRICULE_ENS,$NBRE_ENFANTS,$FONCTION,$ANNEE_ENTRE,$NUMERO_CNPS,$MONTANT_MENSUEL,$MONTANT_ANNUEL,$cheminAvatar,$NUMERO_TEL,$SITUATION_FAMILIALE,$STATUT,$CLASSE);

 			$success = "Ajouté avec success";
 		}else{
 				$erreur = "La Photo de profil doit être au format jpg, jpeg, gif, ou png";
 			}
 	}else{

 			$erreur="La Photo de Profil ne doit pas depasser 2MO";
 		}
}else{

    enseignant::AJOUT_ENSEI($NOM_ENS,$PRENOM_ENS,$MATRICULE_ENS,$NBRE_ENFANTS,$FONCTION,$ANNEE_ENTRE,$NUMERO_CNPS,$MONTANT_MENSUEL,$MONTANT_ANNUEL,$PHOTO,$NUMERO_TEL,$SITUATION_FAMILIALE,$STATUT,$CLASSE);
	 
	$success = "Ajouté avec success";
}


 
}else{
 $erreur = "Tous les champs obligatoires doivent être remplis !!!";

}

       
    

   
}

 
$ID_ANNEE = anneeScolaire::ID_ANNEE();
$ID_SECTION = section::LISTE_SECTION();

$ECOLE = ecole::ECOLE_INFO();