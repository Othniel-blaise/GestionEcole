<?php
if ( $_SESSION['LIBELLE_ROLE'] == "" ) {
    redirect('login');
    }

    $ECOLE = ecole::ECOLE_INFO();