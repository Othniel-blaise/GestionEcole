<?php

if ($_SESSION['LIBELLE_ROLE'] != "Admin") {
    redirect('autorisation');
  }
 $resultats  = Association::LISTE_ASSOCIATION_ONG();

