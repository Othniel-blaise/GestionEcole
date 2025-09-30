<?php 

if ( $_SESSION['LIBELLE_ROLE'] == "" ) {
    redirect('login');
    }
    
if (isset($_POST['ajoutAnnee'])) {

  
    $DATE_DEBUT = htmlspecialchars($_POST['date_debut']);
    $DATE_FIN = htmlspecialchars($_POST['date_fin']);
    $ANNEE_SCOLAIRE=$DATE_DEBUT."-".$DATE_FIN;
   
    if (!empty($_POST['date_debut']) AND !empty($_POST['date_fin'])) 
{
   
       $test= anneeScolaire::AJOUT_ANNEE($ANNEE_SCOLAIRE);
       $success = "Ajouté avec success";

 
}else{
 $erreur = "Tous les champs obligatoires doivent être remplis !!!";

}

       
    

   
}
$ECOLE = ecole::ECOLE_INFO();