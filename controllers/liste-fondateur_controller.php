<?php
if ( $_SESSION['LIBELLE_ROLE'] == "" ) {
    redirect('autorisation');
    }
$resultats = Fondateur::GetAllMembreFondateurAll();