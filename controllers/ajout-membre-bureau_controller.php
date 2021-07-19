<?php 
if ($_SESSION['LIBELLE_ROLE'] != "Admin" AND $_SESSION['LIBELLE_ROLE'] != "Utilisateur") {
    redirect('login');
  }
if (isset($_POST['ajoutMembre'])) {
	
	$erreur = "Bienvenu";
}
$listeDesPostes = Poste::LISTE_POSTE();

 ?>