<?php 
if ( $_SESSION['LIBELLE_ROLE'] == "" ) {
  redirect('login');
  }

if (isset($_POST['verifier'])) {

  
    $ID_ANNEE_SCOLARITE = htmlspecialchars($_POST['annee']);
    $id_versement = htmlspecialchars($_POST['id_versement']);
    $id_section = htmlspecialchars($_POST['id_section']);

   
    if (!empty($_POST['annee']) AND !empty($_POST['id_versement']) AND !empty($_POST['id_section']) ) 
{
   if ($id_versement==11) {

        $resul= evenement::VERSEMENT_EVENEMENT_FRAIS($id_section,$ID_ANNEE_SCOLARITE);
        $total = evenement:: VERSEMENT_EVENEMENT_COUNT_FRAIS($id_section,$ID_ANNEE_SCOLARITE);

   }elseif ($id_versement==10) {

        $resul= evenement::VERSEMENT_EVENEMENT_FOURNITURE($id_section,$ID_ANNEE_SCOLARITE);
        $total = evenement:: VERSEMENT_EVENEMENT_COUNT_FOURNITURE($id_section,$ID_ANNEE_SCOLARITE);

   }else {
    
        $resul= paiement::LISTE_VERSEMENT_ANNEE_SCOLAIRE($ID_ANNEE_SCOLARITE,$id_versement,$id_section);
        $total = paiement:: LISTE_VERSEMENT_ANNEE_SCOLAIRE_SOMME($ID_ANNEE_SCOLARITE,$id_versement,$id_section);
       
   }
 
  
}else{
 $erreur = "Remplissez les Champs !!!";

}

}

$ID_ANNEE = anneeScolaire::ID_ANNEE();
$ID_SECTION = section::LISTE_SECTION();
$ID_VERSEMENT = versement::LISTE_VERSEMENT();

$ECOLE = ecole::ECOLE_INFO();