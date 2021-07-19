<?php
if ( $_SESSION['LIBELLE_ROLE'] == "" ) {
    redirect('autorisation');
    }
 $resultats  = Assistance::GetAllAssistanceInfo();
 $somme = Assistance:: SOMME_ASSISTANCE();

 ?>