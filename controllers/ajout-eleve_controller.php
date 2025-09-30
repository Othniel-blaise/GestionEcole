<?php
if ( $_SESSION['LIBELLE_ROLE'] == "" ) {
    redirect('login');
    }

if (isset($_POST['ajoutEleve'])) {

  
    $ID_SECTION = htmlspecialchars($_POST['el_section']);
    $ID_MERE = htmlspecialchars($_POST['el_mere']);
    $ID_PERE = htmlspecialchars($_POST['el_pere']);
    $ID_ANNEE_SCOLARITE = htmlspecialchars($_POST['el_an_sco']);
    $MATRICULE_ELEVE = htmlspecialchars($_POST['el_matricule']);
    $MATRICULE_ECOLE = htmlspecialchars($_POST['el_matricule_ecole']);
    $NOM = htmlspecialchars($_POST['el_nom']);
    $PRENOM = htmlspecialchars($_POST['el_prenom']);
    $NUMERO_ACTE = htmlspecialchars($_POST['el_numero_acte']);
    $DATE_NAISSANCE =  htmlspecialchars($_POST['el_date']);
    $LIEU_NAISSANCE =  htmlspecialchars($_POST['el_lieu']);
    $SEXE =  htmlspecialchars($_POST['el_sexe']);
    $NATIONALITE =  htmlspecialchars($_POST['el_nationalite']);
    $PREMIERE_ENTREE =  htmlspecialchars($_POST['el_entree']);
    $RESIDENCE =  htmlspecialchars($_POST['el_residence']);
    $COUR =  htmlspecialchars($_POST['cour']);
    $NATION_ETRAN =  htmlspecialchars($_POST['nation_etran']);
    $SALLE =  htmlspecialchars($_POST['salle']);
    $PHOTO = "assets/img/photo.jpg";
    $DATE_ENTREE = date('Y-m-d');
    $DATE_DEPART=date('Y-m-d');
    $STATUT = 0 ;

    if (!empty($_POST['el_section']) AND !empty($_POST['el_mere']) AND !empty($_POST['el_pere']) AND !empty($_POST['el_an_sco']) AND!empty($_POST['el_nom']) AND !empty($_POST['el_prenom']) AND !empty($_POST['el_date']) AND !empty($_POST['el_lieu']) AND !empty($_POST['el_sexe'])AND !empty($_POST['el_nationalite']) AND !empty($_POST['el_entree']) AND !empty($_POST['el_matricule'])) 
{
   
if ($_FILES['el_photo']['name'] != '') {
	
	$tailleMax = 7097152;
 	$extensionsValides = array('jpg');
 	if ($_FILES['el_photo']['size'] <= $tailleMax) {
 		$extensionUpload = strtolower(substr(strrchr($_FILES['el_photo']['name'], '.'), 1));
 		if (in_array($extensionUpload, $extensionsValides)) {
 			$cheminAvatar = "assets/fichier/photo-eleve/".$_FILES['el_photo']['name'];
 			$resultat = move_uploaded_file($_FILES['el_photo']['tmp_name'], $cheminAvatar);

 			eleve::AJOUT_ELEVE($ID_SECTION,$ID_MERE,$ID_PERE,$ID_ANNEE_SCOLARITE,$MATRICULE_ELEVE,$MATRICULE_ECOLE,$NOM,$PRENOM,$DATE_NAISSANCE,$LIEU_NAISSANCE,$NUMERO_ACTE,$SEXE,
             $NATIONALITE, $PREMIERE_ENTREE,$RESIDENCE,$cheminAvatar,$NATION_ETRAN,$STATUT, $SALLE);
            
 			$success = "Ajouté avec success";
 		}else{
 				$erreur = "La Photo de profil doit être au format jpg";
 			}
 	}else{

 			$erreur="La Photo de Profil ne doit pas depasser 2MO";
 		}
}else{

	eleve::AJOUT_ELEVE($ID_SECTION,$ID_MERE,$ID_PERE,$ID_ANNEE_SCOLARITE,$MATRICULE_ELEVE,$MATRICULE_ECOLE,$NOM,$PRENOM,$DATE_NAISSANCE,$LIEU_NAISSANCE,$NUMERO_ACTE,
    $SEXE,$NATIONALITE, $PREMIERE_ENTREE,$RESIDENCE,$PHOTO,$NATION_ETRAN,$STATUT,$SALLE);
   
	$success = "Ajouté avec success";
}


 
}else{
 $erreur = "Tous les champs obligatoires doivent être remplis !!!";

}

       
    

   
}


$ID_SALLE = salle::LISTE_SALLE();
$ID_MERE = mere::LISTE_MERE();
$ID_PERE = pere::LISTE_PERE();
$ID_ANNEE = anneeScolaire::ID_ANNEE();
$ID_SECTION = section::LISTE_SECTION();
$ECOLE = ecole::ECOLE_INFO();