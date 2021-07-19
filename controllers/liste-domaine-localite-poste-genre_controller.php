<?php 
if ( $_SESSION['LIBELLE_ROLE'] == "" ) {
   redirect('autorisation');
   }
if (isset($_GET['deleteD'])) {

 Domaine::SUPPRIMER_DOMAINE($_GET['deleteD']);
 redirect('liste-domaine-localite-poste-genre');

}
 $resultats_domaine  = Domaine::LISTE_DOMAINE();

  if (isset($_POST['AjoutDomaine'])) {

      $nom_domaine = htmlspecialchars($_POST['nom_domaine']);

     if (!empty($_POST['nom_domaine']) ) 
     {
      Domaine::AjoutDomaine($nom_domaine);
      $successD = "Ajouté avec success !!!";
      redirect('liste-domaine-localite-poste-genre');
     }else{

        $erreurD = "Tous les champs doivent être remplis !!!";
     
     }
     
}

if (isset($_GET['deleteL'])) {

 Localite::SUPPRIMER_LOCALITE($_GET['deleteL']);
 redirect('liste-domaine-localite-poste-genre');

}
 $resultats_localite  = Localite::LISTE_LOCALITE();

  if (isset($_POST['AjoutLocalite'])) {

      $nom_localite = htmlspecialchars($_POST['nom_localite']);

     if (!empty($_POST['nom_localite']) ) 
     {
      Localite::AJOUT_LOCALITE($nom_localite);
      $successL = "Ajouté avec success !!!";
      redirect('liste-domaine-localite-poste-genre');
     }else{

        $erreurL = "Tous les champs doivent être remplis !!!";
     
     }
     
}

if (isset($_GET['deleteG'])) {

 Genre::SUPPRIMER_GENRE($_GET['deleteG']);
 redirect('liste-domaine-localite-poste-genre');

}
 $resultats_genre  = Genre::LISTE_GENRE();

  if (isset($_POST['AjoutGenre'])) {

      $nom_genre= htmlspecialchars($_POST['nom_genre']);

     if (!empty($_POST['nom_genre']) ) 
     {
      Genre::AjoutGENRE($nom_genre);
      $successG = "Ajouté avec success !!!";
      redirect('liste-domaine-localite-poste-genre');
     }else{

        $erreurG = "Tous les champs doivent être remplis !!!";
     
     }
     
}

if (isset($_GET['deleteP'])) {

 Poste::SUPPRIMER_POSTE($_GET['deleteP']);
 redirect('liste-domaine-localite-poste-genre');

}
 $resultats_poste  = Poste::LISTE_POSTE();

  if (isset($_POST['AjoutPoste'])) {

      $nom_poste= htmlspecialchars($_POST['nom_poste']);

     if (!empty($_POST['nom_poste']) ) 
     {
      Poste::AjoutPOSTE($nom_poste);
      $successP = "Ajouté avec success !!!";
      redirect('liste-domaine-localite-poste-genre');
     }else{

        $erreurP = "Tous les champs doivent être remplis !!!";
     
     }
     
}

if (isset($_GET['deleteTA'])) {

 TypeAssociation::SUPPRIMER_TYPE_ASSOCIATION($_GET['deleteTA']);
 redirect('liste-domaine-localite-poste-genre');

}
 $resultats_type_association  = TypeAssociation::LISTE_TYPE_ASSOCIATION();

  if (isset($_POST['AjoutTypeAssociation'])) {

      $nom_type_association= htmlspecialchars($_POST['nom_type_association']);

     if (!empty($_POST['nom_type_association']) ) 
     {
      TypeAssociation::AjoutTYPE_ASSOCIATION($nom_type_association);
      $successTA = "Ajouté avec success !!!";
      redirect('liste-domaine-localite-poste-genre');
     }else{

        $erreurTA = "Tous les champs doivent être remplis !!!";
     
     }
     
}


if (isset($_GET['deleteTD'])) {

 TypeDocument::SUPPRIMER_TYPE_DOCUMENT($_GET['deleteTD']);
 redirect('liste-domaine-localite-poste-genre');

}
 $resultats_type_document  = TypeDocument::LISTE_TYPE_DOCUMENT();

  if (isset($_POST['AjoutTypeDocument'])) {

      $nom_type_document= htmlspecialchars($_POST['nom_type_document']);

     if (!empty($_POST['nom_type_document']) ) 
     {
      TypeDocument::AjoutTYPE_DOCUMENT($nom_type_document);
      $successTD = "Ajouté avec success !!!";
      redirect('liste-domaine-localite-poste-genre');
     }else{

        $erreurTD = "Tous les champs doivent être remplis !!!";
     
     }
     
}

?>