<?php

if ( $_SESSION['LIBELLE_ROLE'] == "" ) {
    redirect('autorisation');
    }
 $resultats  = Bureau::GetAllMembreBureauAll();


 ?>