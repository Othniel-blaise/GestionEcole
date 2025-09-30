<?php 
if ( $_SESSION['LIBELLE_ROLE'] == "" ) {
    redirect('login');
    }
if ($_GET['ID_PERE']) {

    $ID_PERE = htmlspecialchars($_GET['ID_PERE']);
    $pere = new pere($ID_PERE);


if (isset($_POST['modifPere'])) {

  
    $PER_NOM = htmlspecialchars($_POST['per_nom']);
    $PER_PRENOM = htmlspecialchars($_POST['per_prenom']);
    $PER_NATIONALITE = htmlspecialchars($_POST['per_nationalite']);
    $PER_CONTACT =  htmlspecialchars($_POST['per_contact']);
    $PER_PROFESSION =  htmlspecialchars($_POST['per_profession']);
    $PER_RESIDENCE =  htmlspecialchars($_POST['per_residence']);
    

    if (!empty($_POST['per_nom']) AND !empty($_POST['per_prenom'])  AND !empty($_POST['per_contact']) AND !empty($_POST['per_profession'])  AND !empty($_POST['per_residence'])) 
{
   
       pere:: MODIF_PERE($PER_NOM,$PER_PRENOM,$PER_NATIONALITE,$PER_CONTACT,$PER_PROFESSION,$PER_RESIDENCE,$ID_PERE);
       $success = "Modifier avec success";
       redirect("modif-pere?ID_PERE=$ID_PERE");
       
 
}else{
 $erreur = "Tous les champs obligatoires doivent être remplis !!!";

}

       
    
}
   
}


$ECOLE = ecole::ECOLE_INFO();