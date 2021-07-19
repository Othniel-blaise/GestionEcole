<?php 
if ( $_SESSION['LIBELLE_ROLE'] == "" ) {
    redirect('autorisation');
    }
if (isset($_GET['delete'])) {

 Role::SUPPRIMER_ROLE($_GET['delete']);

}
 $resultats_role  = Role::LISTE_ROLE();

 ?>



<?php 

if (isset($_GET['delete'])) {

 Direction::SUPPRIMER_ROLE($_GET['delete']);

}
 $resultats_Direction  = Direction::LISTE_DIRECTION();

 ?>

<?php 

if (isset($_GET['delete'])) {

 Fonction::SUPPRIMER_FONCTION($_GET['delete']);

}
 $resultats_Fonction  = Fonction::LISTE_FONCTION();

 ?>