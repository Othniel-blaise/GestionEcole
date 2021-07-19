<?php
if ( $_SESSION['LIBELLE_ROLE'] == "" ) {
    redirect('autorisation');
    }

 $resultats  = association::LISTE_ASSOCIATION_DOMAINE();

 ?>
