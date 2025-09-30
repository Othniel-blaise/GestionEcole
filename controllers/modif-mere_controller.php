<?php 
if ( $_SESSION['LIBELLE_ROLE'] == "" ) {
    redirect('login');
    }
    
if ($_GET['ID_MERE']) {

    $ID_MERE = htmlspecialchars($_GET['ID_MERE']);
    $mere = new mere($ID_MERE);



    if (isset($_POST['ajoutMere'])) {

  
        $MER_NOM = htmlspecialchars($_POST['mer_nom']);
        $MER_PRENOM = htmlspecialchars($_POST['mer_prenom']);;
        $MER_NATIONALITE = htmlspecialchars($_POST['mer_nationalite']);
        $MER_CONTACT =  htmlspecialchars($_POST['mer_contact']);
        $MER_PROFESSION =  htmlspecialchars($_POST['mer_profession']);
        $MER_RESIDENCE =  htmlspecialchars($_POST['mer_residence']);
       
    
        if (!empty($_POST['mer_nom']) AND !empty($_POST['mer_prenom']) AND!empty($_POST['mer_nationalite']) AND !empty($_POST['mer_contact']) AND !empty($_POST['mer_profession'])  AND !empty($_POST['mer_residence'])) 
    {
       
           $test= mere::MODIF_MERE($MER_NOM,$MER_PRENOM, $MER_NATIONALITE,$MER_CONTACT,$MER_PROFESSION,$MER_RESIDENCE,$ID_MERE);
           redirect("modif-mere?ID_MERE=$ID_MERE");
           $success = "Modifié avec success";
    
     
    }else{
     $erreur = "Tous les champs obligatoires doivent être remplis !!!";
    
    }
    
 
       
    }

}

$ECOLE = ecole::ECOLE_INFO();