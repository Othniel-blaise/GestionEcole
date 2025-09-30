<?php


if (isset($_GET['ID_PRIME_SUP'])) {

    prime::deleteOnePrime($_GET['ID_PRIME_SUP']);
    $ID_ENSEI = htmlspecialchars($_GET['ID_ENS_DELETE']);
    debug($ID_ENSEI);
    redirect("profil-enseignant?ID_ENS=$ID_ENSEI");
   }

   if (isset($_GET['ID_SALAIRE_SUP'])) {

    salaire::deleteOneSalaire($_GET['ID_SALAIRE_SUP']);
    $ID_ENSEI = htmlspecialchars($_GET['ID_ENS_DELETE']);
    debug($ID_ENSEI);
    redirect("profil-enseignant?ID_ENS=$ID_ENSEI");
   }

   if (isset($_GET['ID_AVANCE_SUP'])) {

    avance::deleteOneAvance($_GET['ID_AVANCE_SUP']);
    $ID_ENSEI = htmlspecialchars($_GET['ID_ENS_DELETE']);
    debug($ID_ENSEI);
    redirect("profil-enseignant?ID_ENS=$ID_ENSEI");
   }

   if (isset($_GET['ID_BONUS_SUP'])) {

    bonus::deleteOneBonus($_GET['ID_BONUS_SUP']);
    $ID_ENSEI = htmlspecialchars($_GET['ID_ENS_DELETE']);
    debug($ID_ENSEI);
    redirect("profil-enseignant?ID_ENS=$ID_ENSEI");
   }


if ($_GET['ID_ENS']) {
    $ID_ENS = htmlspecialchars($_GET['ID_ENS']);
    $infoEnseignant = enseignant::INFO_ENSEIGNANT($ID_ENS);
    $resultats = salaire::LISTE_SALAIRE_ENS2($ID_ENS);
    $avance = avance::LISTE_AVANCE_ENSEI($ID_ENS);
    $deduction = salaire::LISTE_DEDUCTION_ENS($ID_ENS);
    $prime = prime ::LISTE_PRIME_ENSEI($ID_ENS);
    $bonus = bonus::LISTE_BONUS_ENSEI($ID_ENS);
    
    $TOTAL_SALAIRE = salaire::TOTAL_SALAIRE_ENS($ID_ENS);
    $TOTAL_PRIME = prime :: TOTAL_PRIME_ENSEI($ID_ENS);
    $TOTAL_BONUS = bonus::TOTAL_BONUS_ENSEI($ID_ENS);
    $TOTAL_AVANCE = avance::TOTAL_AVANCE_ENSEI($ID_ENS);
    $TOTAL_DEDUC = salaire::TOTAL_DEDUCTION_ENS($ID_ENS);
    $valeur = $TOTAL_AVANCE[0]['avance'] - $TOTAL_DEDUC[0]['deduction'];
    $SALAIRE_AVANCE = $TOTAL_AVANCE[0]['avance'] + $TOTAL_SALAIRE[0]['salaire'];
}

if (isset($_POST['ajoutSalaire'])) {
    $ID_ANNEE_SCOLARITE1 = anneeScolaire::LISTE_ANNEE();
    $ID_ANNEE = $ID_ANNEE_SCOLARITE1[0]["ID_ANNEE_SCOLARITE"];
    //debug($ID_ANNEE_SCOLARITE1);                                                                        
    $ID_MOIS = htmlspecialchars($_POST['mois']);
    $MONTANT_SALAIRE_NORMAL = ($_POST['montant_s']);
    $DATE_SALAIRE = htmlspecialchars($_POST['date_s']);
    $DEDUCTION_SALAIRE = htmlspecialchars($_POST['deduction']);
    $LIBELLE_DEDUCTION = ($_POST['lib_dedu']);
    $MONTANT_SALAIRE = $MONTANT_SALAIRE_NORMAL-$DEDUCTION_SALAIRE;
   
    if (!empty($_POST['mois']) AND !empty($_POST['montant_s']) AND !empty($_POST['date_s'])) 
{
   
       salaire::AJOUT_SALAIRE($ID_ENS,$ID_MOIS,$ID_ANNEE_SCOLARITE1[0]["ID_ANNEE_SCOLARITE"],$MONTANT_SALAIRE,$DATE_SALAIRE,$DEDUCTION_SALAIRE,$LIBELLE_DEDUCTION);
       redirect("profil-enseignant?ID_ENS=$ID_ENS");
       $success = "Ajouté avec success";

 
}else{
 $erreur = "Tous les champs obligatoires doivent être remplis !!!";

}
 
}

if (isset($_POST['ajout_avance'])) {
    $ID_ANNEE_SCOLARITE1 = anneeScolaire::LISTE_ANNEE();
    $ID_ANNEE = $ID_ANNEE_SCOLARITE1[0]["ID_ANNEE_SCOLARITE"];                                                                        
    $ID_MOIS = htmlspecialchars($_POST['mois']);
    $MONTANT_AVANCE = ($_POST['montant_avance']);
    $DATE_AVANCE = htmlspecialchars($_POST['date_avance']);
    $INFO = htmlspecialchars($_POST['lib_avance']);
    
   
    if (!empty($_POST['mois']) AND !empty($_POST['montant_avance']) AND !empty($_POST['date_avance'])) 
{
   
   avance ::AJOUT_AVANCE($ID_ENS, $ID_MOIS, $ID_ANNEE_SCOLARITE1[0]["ID_ANNEE_SCOLARITE"], $MONTANT_AVANCE, $DATE_AVANCE, $INFO);
       redirect("profil-enseignant?ID_ENS=$ID_ENS");
       $success = "Ajouté avec success";

 
}else{
 $erreur = "Tous les champs obligatoires doivent être remplis !!!";

}
 
}

if (isset($_POST['ajoutPrime'])) {
    $ID_ANNEE_SCOLARITE1 = anneeScolaire::LISTE_ANNEE();
    $ID_ANNEE = $ID_ANNEE_SCOLARITE1[0]["ID_ANNEE_SCOLARITE"];                                                                        
    $MONTANT_PRIME = ($_POST['montant_prime']);
    $DATE_PRIME = htmlspecialchars($_POST['date_prime']);
    $INFO = htmlspecialchars($_POST['libelle_prime']);
    
   
    if (!empty($_POST['montant_prime']) AND !empty($_POST['date_prime'])) 
{
   
   prime ::AJOUT_PRIME($ID_ENS,$ID_ANNEE_SCOLARITE1[0]["ID_ANNEE_SCOLARITE"], $MONTANT_PRIME, $DATE_PRIME, $INFO);
       redirect("profil-enseignant?ID_ENS=$ID_ENS");
       $success = "Ajouté avec success";

 
}else{
 $erreur = "Tous les champs obligatoires doivent être remplis !!!";

}
 
}

if (isset($_POST['ajout_bonus'])) {
    $ID_ANNEE_SCOLARITE1 = anneeScolaire::LISTE_ANNEE();
    $ID_ANNEE = $ID_ANNEE_SCOLARITE1[0]["ID_ANNEE_SCOLARITE"];                                                                        
    $ID_MOIS = htmlspecialchars($_POST['mois']);
    $MONTANT_BONUS = ($_POST['valeur']);
    $DATE_BONUS = htmlspecialchars($_POST['date_bonus']);
    $INFO = htmlspecialchars($_POST['lib_bonus']);
    
   
    if (!empty($_POST['mois']) AND !empty($_POST['valeur']) AND !empty($_POST['date_bonus'])) 
{
   
   
   bonus::AJOUT_BONUS($ID_ENS, $ID_ANNEE_SCOLARITE1[0]["ID_ANNEE_SCOLARITE"], $ID_MOIS, $MONTANT_BONUS, $DATE_BONUS, $INFO);
       redirect("profil-enseignant?ID_ENS=$ID_ENS");
       $success = "Ajouté avec success";

 
}else{
 $erreur = "Tous les champs obligatoires doivent être remplis !!!";

}
 
}

if (isset($_POST['modifPhoto'])) {
    
    if ($_FILES['photo']['name'] != '') {
    
        $tailleMax = 7097152;
         $extensionsValides = array('jpg', 'jpeg', 'gif', 'png');
         if ($_FILES['photo']['size'] <= $tailleMax) {
             $extensionUpload = strtolower(substr(strrchr($_FILES['photo']['name'], '.'), 1));
             if (in_array($extensionUpload, $extensionsValides)) {
                 $cheminAvatar = "assets/fichier/photo-ensei/".$_FILES['photo']['name'];
                 $resultat = move_uploaded_file($_FILES['photo']['tmp_name'], $cheminAvatar);
    
                 enseignant::updateEnsPhoto($cheminAvatar,$ID_ENS);
                 redirect("profil-enseignant?ID_ENS=$ID_ENS");
                 $success = "Ajouté avec success";
             }else{
                     $erreur = "La Photo de profil doit être au format jpg, jpeg, gif, ou png";
                 }
         }else{
    
                 $erreur="La Photo de Profil ne doit pas depasser 2MO";
             }
    }else {
        $erreur="Choisissez une photo";
    }
 
}

if (isset($_POST['modifEnseignant'])) {

        
    $NOM_ENS = htmlspecialchars($_POST['nom']);
    $PRENOM_ENS = htmlspecialchars($_POST['prenom']);
    $MATRICULE_ENS = htmlspecialchars($_POST['matricule']);
    $NBRE_ENFANTS = htmlspecialchars($_POST['enfant']);
    $FONCTION = htmlspecialchars($_POST['fonction']);
    $ANNEE_ENTRE = htmlspecialchars($_POST['entree']);
    $NUMERO_CNPS = htmlspecialchars($_POST['cnps']);
    $MONTANT_MENSUEL = htmlspecialchars($_POST['mensuel']);
    $MONTANT_ANNUEL = htmlspecialchars($_POST['annuel']);
    $NUMERO_TEL =  htmlspecialchars($_POST['tel']);
    $SITUATION_FAMILIALE =  htmlspecialchars($_POST['famille']);
    $CLASSE =  htmlspecialchars($_POST['section']);

    

    if (!empty($_POST['nom']) AND !empty($_POST['prenom']) AND !empty($_POST['mensuel']) AND !empty($_POST['annuel'])) 
{

        enseignant ::MODIFICATION_ENSEIGNANT($NOM_ENS, $PRENOM_ENS, $MATRICULE_ENS, $NBRE_ENFANTS,$FONCTION, $ANNEE_ENTRE,$NUMERO_CNPS,$MONTANT_MENSUEL,$MONTANT_ANNUEL,$NUMERO_TEL,$SITUATION_FAMILIALE,$CLASSE,$ID_ENS);
        redirect("profil-enseignant?ID_ENS=$ID_ENS");
 
}else{
 $erreur = "Tous les champs obligatoires doivent être remplis !!!";

}

       
    

   
}

$ID_MOIS = cantine::LISTE_MOIS();
 
$ID_SECTION = section::LISTE_SECTION();


$ECOLE = ecole::ECOLE_INFO();