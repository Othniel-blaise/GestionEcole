<?php 

if ( $_SESSION['LIBELLE_ROLE'] == "" ) {
    redirect('login');
    }
    
if (isset($_POST['ajoutSection'])) {

  
    $LIBELLE_SECTION = htmlspecialchars($_POST['lib_section']);
    $FRAIS_ANNEXES = htmlspecialchars($_POST['frais_annexe']);
    $SCOLARITE = htmlspecialchars($_POST['scolarite']);
    $NOM_ENSEI = htmlspecialchars($_POST['nom_ensei']);
    $PRENOM_ENSEI = htmlspecialchars($_POST['prenom_ensei']);
    $CONTACT_ENSEI = htmlspecialchars($_POST['numero_ensei']);
   
    if (!empty($_POST['lib_section']) AND !empty($_POST['frais_annexe']) AND !empty($_POST['scolarite'])) 
{
   
       $test= section::AJOUT_SECTION($LIBELLE_SECTION,$FRAIS_ANNEXES,$SCOLARITE,$NOM_ENSEI,$PRENOM_ENSEI,$CONTACT_ENSEI);
       $success = "Ajouté avec success";

 
}else{
 $erreur = "Tous les champs obligatoires doivent être remplis !!!";

}

   
}

$ECOLE = ecole::ECOLE_INFO();