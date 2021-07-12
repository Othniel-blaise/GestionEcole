<?php 
if (isset($_POST['AjoutAssociation'])) {

    $nombre = Association::NOMBRE_ENREGISTREMENT();
    $NUM_DACPH = htmlspecialchars($_POST['numero_dacph']);
    $NOM_ASSOCIATION = htmlspecialchars($_POST['nom_structure']);
    $CODE_ASSOCIATION = "MPB-".$NUM_DACPH."-".$nombre[0]['nombre'];
    $CODE_STATUT='2';
    $DATE_CREATION = htmlspecialchars($_POST['date_creation']);
    $NUM_RECEPISE = htmlspecialchars($_POST['num_recepise']);
    $SIGLE_ASSOCIATION = htmlspecialchars($_POST['sigle']);
    $CODE_LOCALITE = htmlspecialchars($_POST['localite']);
    $NB_ADHERENT =  htmlspecialchars($_POST['nb_adherent']);
    $CODE_TYPE_ASSOCIATION =  htmlspecialchars($_POST['type_association']);
    $CODE_GENRE =  htmlspecialchars($_POST['genre']);
    $OBJECTIF =  htmlspecialchars($_POST['objectifs']);
    $FINANCEMENT =  htmlspecialchars($_POST['financement']);
    $ACTIVITE_PHARE =  htmlspecialchars($_POST['activite']);
    $RAISON_SOCIALE =  htmlspecialchars($_POST['raison']); 
    $CODE_DOMAINE = $_POST['code_domaine'];
    
    if (!empty($_POST['nom_structure']) AND !empty($_POST['date_creation']) AND !empty($_POST['numero_dacph']) AND !empty($_POST['num_recepise']) AND !empty($_POST['sigle']) AND !empty($_POST['localite']) AND !empty($_POST['nb_adherent']) AND!empty($_POST['type_association']) AND !empty($_POST['genre']) AND !empty($_POST['objectifs']) AND !empty($_POST['financement']) AND !empty($_POST['activite'])AND !empty($_POST['raison'])) 
{
    $data = Association::VERIFICATION_DACPH($NUM_DACPH);

    if ($data==false) {
        Association::AJOUT_ASSOCIATION($CODE_ASSOCIATION ,$CODE_TYPE_ASSOCIATION,$CODE_STATUT,$CODE_GENRE,$CODE_LOCALITE,$NOM_ASSOCIATION,$SIGLE_ASSOCIATION,$DATE_CREATION,$NUM_RECEPISE,$NUM_DACPH,$NB_ADHERENT,$OBJECTIF,$FINANCEMENT,$ACTIVITE_PHARE,$RAISON_SOCIALE); 
   
        for ($i=0; $i < sizeof($CODE_DOMAINE) ; $i++) { 
        Intervenir::AJOUT_INTERVENIR($CODE_ASSOCIATION, $CODE_DOMAINE[$i]);
}
   
    }else{
        
        $erreur = "Le numéro DACPH existe déja";
    }
 
}else{
 $erreur = "Tous les champs doivent être remplis !!!";

}

       
    

   
}
$listeDesLocalites = Localite::LISTE_LOCALITE();
$listeDesDomaines = Domaine::LISTE_DOMAINE();
$listeTypeAssociation = TypeAssociation::LISTE_TYPE_ASSOCIATION();
$listeGenre = Genre::LISTE_GENRE();
