<?php
if ( $_SESSION['LIBELLE_ROLE'] == "" ) {
    redirect('login');
    }
    
if (isset($_POST['defaut'])) {

  
    $ID_SECTION = htmlspecialchars($_POST['id_section']);
    $ID_VERSEMENT = htmlspecialchars($_POST['id_versement']);
    $ID_ANNEE = htmlspecialchars($_POST['id_annee']);
    $SEUIL = htmlspecialchars($_POST['seuil']);
   
    if (!empty($_POST['id_section']) AND !empty($_POST['id_versement']) AND !empty($_POST['id_annee']) ) 
{
   
       //$resultats= paiement::VERIFICATION_PAIEMENT($ID_SECTION,$ID_VERSEMENT,$ID_ANNEE);
       $resultat= evenement::DEFAUT_EVENEMENT($ID_SECTION,$ID_ANNEE,$ID_SECTION,$ID_VERSEMENT,$ID_ANNEE);
       $reliquat = evenement:: VERIFICATION_EVENEMENT_RELIQUAT($SEUIL,$ID_SECTION,$ID_VERSEMENT,$ID_ANNEE);
     
      $ajour = evenement::VERIFICATION_EVENEMENT_AJOUR($SEUIL,$ID_SECTION,$ID_VERSEMENT,$ID_ANNEE);//ok
      $totalajour = evenement::VERIFICATION_EVENEMENT_AJOUR_SOMME($SEUIL,$ID_SECTION,$ID_VERSEMENT,$ID_ANNEE);//ok
    
     $totalreliquat = evenement::VERIFICATION_EVENEMENT_RELIQUAT_SOMME($SEUIL,$ID_SECTION,$ID_VERSEMENT,$ID_ANNEE);
      // $total = paiement:: VERIFICATION_PAIEMENT_TOTAL($ID_SECTION,$ID_VERSEMENT,$ID_ANNEE);


 
}else{
 $erreur = "Tous les champs obligatoires doivent être remplis !!!";

}

       
    

   
}



$ID_ANNEE = anneeScolaire::ID_ANNEE();
$ID_SECTION = section::LISTE_SECTION();
$ID_VERSEMENT = evenement::LISTE_EVENEMENT();

$ECOLE = ecole::ECOLE_INFO();