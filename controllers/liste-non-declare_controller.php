<?php

if ( $_SESSION['LIBELLE_ROLE'] == "" ) {
    redirect('autorisation');
    }
 $resultats  = Association::LISTE_ASSOCIATION_NON_DECLAREE();

