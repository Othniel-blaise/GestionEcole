<?php
if ( $_SESSION['LIBELLE_ROLE'] == "" ) {
    redirect('login');
    }
if ($_GET['CODE_ELEVE']) {

    $ID_ELEVE = htmlspecialchars($_GET['CODE_ELEVE']);
    
    $eleve = new eleve($ID_ELEVE);

    if (isset($_POST['modifEleve'])) {

        $ID_ANNEE_SCOLARITE = htmlspecialchars($_POST['el_an_sco']);
        $ID_SECTION = htmlspecialchars($_POST['el_section']);
        $MATRICULE_ELEVE = htmlspecialchars($_POST['el_matricule']);
        $MATRICULE_ECOLE = htmlspecialchars($_POST['el_matricule_ecole']);
        $NOM = htmlspecialchars($_POST['el_nom']);
        $PRENOM = htmlspecialchars($_POST['el_prenom']);
        $DATE_NAISSANCE =  htmlspecialchars($_POST['el_date']);
        $LIEU_NAISSANCE =  htmlspecialchars($_POST['el_lieu']);
        $NUMERO_ACTE =  htmlspecialchars($_POST['el_numero_acte']);
        $SEXE =  htmlspecialchars($_POST['el_sexe']);
        $NATIONALITE =  htmlspecialchars($_POST['el_nationalite']);
        $PREMIERE_ENTREE =  htmlspecialchars($_POST['el_entree']);
        $NATION_ETRAN =  htmlspecialchars($_POST['nation_etran']);
        $RESIDENCE =  htmlspecialchars($_POST['el_residence']);
        $ID_MERE =  htmlspecialchars($_POST['el_mere']);
        $ID_PERE =  htmlspecialchars($_POST['el_pere']);
        $SALLE =  htmlspecialchars($_POST['salle']);
       
        if (!empty($_POST['el_nom']) AND !empty($_POST['el_prenom']) AND !empty($_POST['el_date']) AND !empty($_POST['el_lieu']) AND !empty($_POST['el_sexe'])AND !empty($_POST['el_nationalite']) AND !empty($_POST['el_residence'])) 
    {

        eleve::MODIFICATION_ELEVE($ID_SECTION,$ID_MERE,$ID_PERE,$ID_ANNEE_SCOLARITE, $MATRICULE_ELEVE,$MATRICULE_ECOLE,$NOM,$PRENOM,$DATE_NAISSANCE,$LIEU_NAISSANCE,$NUMERO_ACTE,
        $SEXE,$NATIONALITE,$PREMIERE_ENTREE,$NATION_ETRAN,$RESIDENCE,$SALLE,$ID_ELEVE);
       
        redirect("modif-eleve?CODE_ELEVE=$ID_ELEVE");
        $success = "Modifié avec success";

     
    }else{
     $erreur = "Tous les champs obligatoires doivent être remplis !!!";
    
    }
    
           
        
    
       
    }
    
   }

$ID_ANNEE = anneeScolaire::ID_ANNEE();
$ID_SECTION = section::LISTE_SECTION();
$ID_MERE = mere::LISTE_MERE();
$ID_PERE = pere::LISTE_PERE();
$ID_SALLE = salle::LISTE_SALLE();
$ECOLE = ecole::ECOLE_INFO();