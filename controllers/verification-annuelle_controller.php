<?php
if ( $_SESSION['LIBELLE_ROLE'] == "" ) {
    redirect('login');
    }
    
if (isset($_POST['defaut'])) {

  
    $ID_SECTION = htmlspecialchars($_POST['id_section']);
    $ID_ANNEE = htmlspecialchars($_POST['id_annee']);
    $SEUIL = htmlspecialchars($_POST['seuil']);
   
    if (!empty($_POST['id_section']) AND !empty($_POST['seuil'])AND !empty($_POST['id_annee'])) 
{
   
      
       $resultat= paiement::PAIEMENT_ANNUEL_AJOUR($ID_SECTION,$ID_ANNEE);
       $total = paiement:: PAIEMENT_ANNUEL_AJOUR_T($ID_SECTION,$ID_ANNEE);


 
}else{
 $erreur = "Tous les champs obligatoires doivent être remplis !!!";

}

       
    

   
}



$ID_ANNEE = anneeScolaire::ID_ANNEE();
$ID_SECTION = section::LISTE_SECTION();

$ECOLE = ecole::ECOLE_INFO();
