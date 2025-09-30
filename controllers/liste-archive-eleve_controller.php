<?php

if ( $_SESSION['LIBELLE_ROLE'] == "" ) {
    redirect('login');
    }

    if (isset($_GET['ID_ELEVE_STATUT'])) {

        $ID_ELEVE = $_GET['ID_ELEVE_STATUT'];
        $ETAT = eleve::INFO_ELEVE($ID_ELEVE);
            //debug($ETAT);
        if ($ETAT[0]["STATUT"]==1) {

            $VALEUR = 0;
        }else {
            $VALEUR = 1;
        }
    
        eleve::MODIF_STATUT($VALEUR,$ID_ELEVE);
        redirect("liste-archive-eleve");
        
    
       }
       
// delete eleve avec date de depart
if (isset($_GET['ID_ELEVE'])) {
    $ID_ELEVE = $_GET['ID_ELEVE'];
    $resultats = eleve::deleteOneEleve($_GET['ID_ELEVE']);
    $DATE_DEPART = date('Y-m-d') ;
    
    redirect("liste-archive-eleve");
   }

   //reinscription en classe sup
   if (isset($_GET['IDELEVE'])) {
    $id_eleve = htmlspecialchars($_GET['IDELEVE']);
    $id_section = eleve::SECTION_ELEVE($id_eleve);
    $IDSECTION =$id_section[0]['ID_SECTION']+1;
    $annee = anneeScolaire::LISTE_ANNEE();
    if ($id_section  = 6) {
    $erreur ="La Section est terminée";
    redirect("liste-eleve");
    }
    eleve::REISCRIPTION($IDSECTION,$annee[0]["ID_ANNEE_SCOLARITE"],$id_eleve);
    redirect("liste-archive-eleve");

   }

   // reinscription restant dans la même classe
   if (isset($_GET['IDELEVER'])) {
    $id_eleve = htmlspecialchars($_GET['IDELEVER']);
    $id_section = eleve::SECTION_ELEVE($id_eleve);
    $annee = anneeScolaire::LISTE_ANNEE();
    eleve::REISCRIPTION($id_section[0]["ID_SECTION"],$annee[0]["ID_ANNEE_SCOLARITE"],$id_eleve);
    redirect("liste-archive-eleve");
   }
       $resultats = eleve::LISTE_ELEVE_TOUS_ARCHIVE();


       $ECOLE = ecole::ECOLE_INFO();