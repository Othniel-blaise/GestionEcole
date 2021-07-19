<?php

if ( $_SESSION['LIBELLE_ROLE'] == "" ) {
    redirect('autorisation');
    }

 $resultats  = Evenement::GetAllevenementInfo();

 ?>