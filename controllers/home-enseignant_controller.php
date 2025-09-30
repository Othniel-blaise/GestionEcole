<?php
$total_salaire = enseignant::TOTAL_ANNUEL();
$salaire = salaire :: TOTAL_SALAIRE();
$avance = avance::TOTAL_AVANCE();
$deduction = salaire::TOTAL_DEDUCTION();
$bonus = bonus::TOTAL_BONUS();
$prime = prime::TOTAL_PRIME();


$ECOLE = ecole::ECOLE_INFO();