<?php
if ( $_SESSION['LIBELLE_ROLE'] == "" ) {
    redirect('login');
    } 
if (isset($_POST['ajoutPere'])) {

  
    $PER_NOM = htmlspecialchars($_POST['per_nom']);
    $PER_PRENOM = htmlspecialchars($_POST['per_prenom']);
    $PER_NATIONALITE = htmlspecialchars($_POST['per_nationalite']);
    $PER_CONTACT =  htmlspecialchars($_POST['per_contact']);
    $PER_PROFESSION =  htmlspecialchars($_POST['per_profession']);
    $PER_RESIDENCE =  htmlspecialchars($_POST['per_residence']);
    

    if (!empty($_POST['per_nom']) AND !empty($_POST['per_prenom'])  AND!empty($_POST['per_nationalite']) AND !empty($_POST['per_contact']) AND !empty($_POST['per_profession'])  AND !empty($_POST['per_residence'])  ) 
{
   
       $test= pere:: AJOUT_PERE($PER_NOM,$PER_PRENOM,$PER_NATIONALITE,$PER_CONTACT,$PER_PROFESSION,$PER_RESIDENCE);
       $success = "Ajouté avec success";

 
}else{
 $erreur = "Tous les champs obligatoires doivent être remplis !!!";

}

       
    

   
}

$ECOLE = ecole::ECOLE_INFO();