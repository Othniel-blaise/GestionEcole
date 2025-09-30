<?php
if ( $_SESSION['LIBELLE_ROLE'] == "" ) {
    redirect('login');
    }
    
if (isset($_POST['defaut'])) {

  
    $ID_SECTION = htmlspecialchars($_POST['id_section']);
    $ID_VERSEMENT = htmlspecialchars($_POST['id_versement']);
    $ID_ANNEE = htmlspecialchars($_POST['id_annee']);
    $SEUIL = htmlspecialchars($_POST['seuil']);
   
    if (!empty($_POST['id_section']) AND !empty($_POST['id_versement']) AND !empty($_POST['seuil'])) 
{
   
       $resultats= paiement::VERIFICATION_PAIEMENT($ID_SECTION,$ID_VERSEMENT,$ID_ANNEE);
       $resultat= paiement::DEFAUT_PAIEMENT($ID_SECTION,$ID_ANNEE,$ID_SECTION,$ID_VERSEMENT,$ID_ANNEE);
       $reliquat = paiement:: VERIFICATION_PAIEMENT_RELIQUAT($SEUIL,$ID_SECTION,$ID_VERSEMENT,$ID_ANNEE);
       $ajour = paiement :: VERIFICATION_PAIEMENT_AJOUR($SEUIL,$ID_SECTION,$ID_VERSEMENT,$ID_ANNEE);
       $totalajour = paiement::VERIFICATION_PAIEMENT_AJOUR_SOMME($SEUIL,$ID_SECTION,$ID_VERSEMENT,$ID_ANNEE);
       $totalreliquat = paiement::VERIFICATION_PAIEMENT_RELIQUAT_SOMME($SEUIL,$ID_SECTION,$ID_VERSEMENT,$ID_ANNEE);
       $total = paiement:: VERIFICATION_PAIEMENT_TOTAL($ID_SECTION,$ID_VERSEMENT,$ID_ANNEE);


 
}else{
 $erreur = "Tous les champs obligatoires doivent être remplis !!!";

}

       
    

   
}



$ID_ANNEE = anneeScolaire::ID_ANNEE();
$ID_SECTION = section::LISTE_SECTION();
$ID_VERSEMENT = versement::LISTE_VERSEMENT();

$ECOLE = ecole::ECOLE_INFO();