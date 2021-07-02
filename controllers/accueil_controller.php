<?php 

if ($_SESSION['LIBELLE_ROLE'] == "") {
  redirect('login');
} 

$nombreUser=utilisateur::nombreUtilisateur();

 ?>