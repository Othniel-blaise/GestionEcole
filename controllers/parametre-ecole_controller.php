<?php 
if ( $_SESSION['LIBELLE_ROLE'] == "" ) {
    redirect('login');
    }
    
if ($_GET['ECOLE']) {

    $ecole = 1;
    $ecole = new ecole($ecole);



    if (isset($_POST['modifEcole'])) {

  
        $GROUPE_ECOLE = htmlspecialchars($_POST['intitule']);
        $NOM_ECOLE = htmlspecialchars($_POST['nom']);;
        $TEL_ECOLE = htmlspecialchars($_POST['tel']);
        $DIRECTEUR_ECOLE =  htmlspecialchars($_POST['directeur']);
        $GEOGRAPHIQUE_ECOLE =  htmlspecialchars($_POST['geo']);
        $MESSAGE_ECOLE =  htmlspecialchars($_POST['message']);
        
    
        if (!empty($_POST['nom']) AND!empty($_POST['tel']) AND !empty($_POST['geo'])) 
    {

        if ($_FILES['logo']['name'] != '') {
	
            $tailleMax = 7097152;
             $extensionsValides = array('jpg');
             if ($_FILES['logo']['size'] <= $tailleMax) {
                 $extensionUpload = strtolower(substr(strrchr($_FILES['logo']['name'], '.'), 1));
                 if (in_array($extensionUpload, $extensionsValides)) {
                     $cheminAvatar = "assets/fichier/logo/".$_FILES['logo']['name'];
                     $resultat = move_uploaded_file($_FILES['logo']['tmp_name'], $cheminAvatar);
        
                     ecole::MODIFICATION_ECOLE_LOGO($GROUPE_ECOLE,$NOM_ECOLE,$TEL_ECOLE, $DIRECTEUR_ECOLE,$GEOGRAPHIQUE_ECOLE,$MESSAGE_ECOLE,$cheminAvatar);
                         $success = "Paramètre modifié avec success";
                        redirect("parametre-ecole?ECOLE=1");
                 }else{
                         $erreur = "Le logo doit être au format jpg";
                     }
             }else{
        
                     $erreur="La Photo ne doit pas depasser 2MO";
                 }
        }else{
        
                 $test= ecole::MODIFICATION_ECOLE($GROUPE_ECOLE,$NOM_ECOLE,$TEL_ECOLE, $DIRECTEUR_ECOLE,$GEOGRAPHIQUE_ECOLE,$MESSAGE_ECOLE);
                 $success = "Paramètre modifié avec success";
                 redirect("parametre-ecole?ECOLE=1");
        }
       
           
     
    }else{
     $erreur = "Tous les champs obligatoires doivent être remplis !!!";
    
    }
    
 
       
    }

}

$ECOLE = ecole::ECOLE_INFO();