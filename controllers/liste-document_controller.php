<?php

if ( $_SESSION['LIBELLE_ROLE'] == "" ) {
    redirect('autorisation');
    }
 $resultats  = Document::LISTE_FICHIER_INFO();