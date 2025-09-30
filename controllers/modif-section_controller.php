<?php

if ($_GET['ID_SECTION']) {

    $ID_SECTION = htmlspecialchars($_GET['ID_SECTION']);
    $section = new section($ID_SECTION);

    if (isset($_POST['modifSection'])) {

  
        $LIBELLE_SECTION = htmlspecialchars($_POST['lib_section']);
       
        $SCOLARITE = htmlspecialchars($_POST['scolarite']);
        $ANNEXE = htmlspecialchars($_POST['annexe']);
        $DROIT_EXAMEN = htmlspecialchars($_POST['droit']);
       
        if (!empty($_POST['lib_section']) AND !empty($_POST['scolarite'])) 
    {
       
           section::MODIF_SECTION($LIBELLE_SECTION,$SCOLARITE,$ANNEXE,$DROIT_EXAMEN,$ID_SECTION);
           redirect('liste-section');
           $success = "Ajouté avec success";
    
     
    }else{
     $erreur = "Tous les champs obligatoires doivent être remplis !!!";
    
    }
    
       
    }

}

$ECOLE = ecole::ECOLE_INFO();