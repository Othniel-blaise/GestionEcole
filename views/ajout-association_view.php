<?php include('includes/header.php')?>

<div class="container">

    <div class="card o-hidden border-0 shadow-lg my-5">
      <div class="card-body p-0">
        <!-- Nested Row within Card Body -->
        <div class="row">
          <div class="col-lg-1 d-none d-lg-block">
          </div>
          <div class="col-lg-10">
            <div class="p-3">
              
              <form class="user" method="post" enctype="multipart/form-data">
              <?php 
                            if (isset($success)) 
                            {
                            echo'<div class="alert alert-success">'.$success."</div>"   ;
                            }
                            if (isset($erreur)) 
                            {
                              echo'<div class="alert alert-danger">'.$erreur."</div>"   ;
                             }
                        ?>
              	<h1 class="h6 text-gray-900 mb-4 tex-center">INFORMATIONS SUR L'ASSOCIATION</h1>
                <div class="form-group row">
                  <div class="col-sm-4 mb-3 mb-sm-0">
                    <label for="nom_structure">Nom de la Structure <span style="color: red">*</span> </label>
                    <input type="text" class="form-control" id="nom_structure" name="nom_structure" placeholder="" value="<?php if(isset($NOM_ASSOCIATION)) { echo $NOM_ASSOCIATION; }?>">
                  </div>
                  <div class="col-sm-4 mb-3 mb-sm-0">
                    <label for="date_creation">Date de Création <span style="color: red">*</span></label>
                    <input type="date" class="form-control" id="date_creation" name="date_creation" placeholder="" value="<?php if(isset($DATE_CREATION)) { echo $DATE_CREATION; }?>">
                  </div>
                  <div class="col-sm-4">
                    <label for="numero_dacph">Numéro DACPH <span style="color: red">*</span></label>
                    <input type="text" class="form-control " id="numero_dacph" name="numero_dacph"placeholder="" value="<?php if(isset($NUM_DACPH)) { echo $NUM_DACPH; }?>">
                  </div>
                </div>

                <div class="form-group row">
                  <div class="col-sm-4">
                    <label for="num_recepise">N°Agrément ou Récépissé <span style="color: red">*</span></label>
                    <input type="text" class="form-control " id="num_recepise" name="num_recepise"placeholder="" value="<?php if(isset($NUM_RECEPISE)) { echo $NUM_RECEPISE; }?>">
                  </div>
                  <div class="col-sm-4 mb-3 mb-sm-0">
                    <label for="sigle">Sigle</label>
                    <input type="text" class="form-control" id="sigle" name="sigle" placeholder="" value="<?php if(isset($SIGLE_ASSOCIATION)) { echo $SIGLE_ASSOCIATION; }?>">
                  </div>
                  <div class="col-sm-4 mb-3 mb-sm-0">
                    <label for="localite">Localisation du Siège <span style="color: red">*</span></label>
                    <select class="form-control" id="localite" name="localite" palceholder="localite">
                      <option value="">---Choisir---</option>
                     <?php foreach ($listeDesLocalites as $key => $Localite): ?>
                            <option value="<?=$Localite['CODE_LOCALITE']?>"><?=$Localite['LIBELLE_LOCALITE']?></option>
                     <?php endforeach ?>
                
                  </select>
                  </div>
                  
                </div>
                <div class="form-group row">
                  <div class="col-sm-8 mb-3 mb-sm-0">
                    <label for="code_domaine">Domaine Intervention <span style="color: red">*</span></label>
                    <select class="form-control select-domaine" id="code_domaine" name="code_domaine[]" palceholder="Domaines" multiple="multiple">
                     <?php foreach ($listeDesDomaines as $key => $Domaine): ?>
                            <option value="<?=$Domaine['CODE_DOMAINE']?>"><?=$Domaine['LIBELLE_DOMAINE']?></option>
                     <?php endforeach ?>
                
                  </select>
                  </div>
                  <div class="col-sm-4">
                    <label for="nb_adherent">Nombre d'Adhérents <span style="color: red">*</span></label>
                    <input type="Number" class="form-control " min="1" id="nb_adherent" name="nb_adherent"placeholder="" value="<?php if(isset($NB_ADHERENT)) { echo $NB_ADHERENT; }?>">
                  </div>
                </div>
                <div class="form-group row">
                  <div class="col-sm-4 mb-3 mb-sm-0">
                    <label for="id_fonction">Type d'association<span style="color: red">*</span></label>
                    <select class="form-control" id="type_association" name="type_association" palceholder="">
                      <option value="">---Choisir---</option>
                     <?php foreach ($listeTypeAssociation as $key => $association): ?>
                            <option value="<?=$association['CODE_TYPE_ASSOCIATION']?>"><?=$association['LIBELLE_TYPE_ASSOCIATION']?></option>
                     <?php endforeach ?>
                
                  </select>
                  </div>
                  <div class="col-sm-4 mb-3 mb-sm-0">
                    <label for="genre">Genre<span style="color: red">*</span></label>
                    <select class="form-control" id="genre" name="genre" palceholder="">
                      <option value="">---Choisir---</option>
                     <?php foreach ($listeGenre as $key => $Genre): ?>
                            <option value="<?=$Genre['CODE_GENRE']?>"><?=$Genre['LIBELLE_GENRE']?></option>
                     <?php endforeach ?>
                
                  </select>
                  </div>
                  <div class="col-sm-4 mb-3 mb-sm-0">
                    <label for="objectifs">Objectifs visés <span style="color: red">*</span></label>
                    <textarea class="form-control" name="objectifs" rows="1"  value="<?php if(isset($OBJECTIF)) { echo $OBJECTIF; }?>"></textarea>
                  </div>
                </div>
                <div class="form-group row">
                  <div class="col-sm-4 mb-3 mb-sm-0">
                    <label for="financement">Source de Financement <span style="color: red">*</span> </label>
                    <textarea class="form-control" name="financement" rows="1" ><?php if(isset($FINANCEMENT)) { echo $FINANCEMENT; }?></textarea>
                  </div>
                  <div class="col-sm-4 mb-3 mb-sm-0">
                    <label for="activite">Activités Phares <span style="color: red">*</span></label>
                    <textarea class="form-control" name="activite" rows="1"  > <?php if(isset($ACTIVITE_PHARE)) { echo $ACTIVITE_PHARE; }?></textarea>
                  </div>
                  <div class="col-sm-4 mb-3 mb-sm-0">
                    <label for="raison">Raison Sociale <span style="color: red">*</span></label>
                    <textarea class="form-control" name="raison" rows="1" ><?php if(isset($RAISON_SOCIALE)) { echo $RAISON_SOCIALE; }?></textarea>
                  </div>
                </div>
                  <h4 class="h6 text-gray-900 mb-4 tex-center">DOCUMENTS</h4>
                  <h4 class="h6 text-gray-900 mb-4 tex-center"><u><b>Création d'une association</b></u></h4>
                <div class="form-group row">
                  <div class="col-sm-6 mb-3 mb-sm-0">
                    <label for="bureau">Membres du Bureau Exécutif   <span style="color: red">*</span> </label>
                    <input type="file" class="form-control-file" id="bureau" name="bureau" placeholder="">
                  </div>
                  <div class="col-sm-6 mb-3 mb-sm-0">
                    <label for="fondateur">Membres Fondateurs <span style="color: red">*</span></label>
                    <input type="file" class="form-control-file" id="fondateur" name="fondateur" placeholder="">
                  </div>
                </div>
                <div class="form-group row">
                  <div class="col-sm-6 mb-3 mb-sm-0">
                    <label for="commissaire">Commissaires aux Comptes <span style="color: red">*</span></label>
                    <input type="file" class="form-control-file" id="commissaire" name="commissaire" placeholder="">
                  </div>
                  <div class="col-sm-6 mb-3 mb-sm-0">
                    <label for="verbal">Procès Verbal A.G <span style="color: red">*</span></label>
                    <input type="file" class="form-control-file" id="verbal" name="verbal" placeholder="">
                  </div>
                </div>
                <h4 class="h6 text-gray-900 mb-4 tex-center"><u><b>Formalisation d'une association</b></u></h4>
                <div class="form-group row">
                  <div class="col-sm-6 mb-3 mb-sm-0">
                    <label for="reglement">Statuts & Règlement</label>
                    <input type="file" class="form-control-file" id="reglement" name="reglement" placeholder="" >
                  </div>
                  <div class="col-sm-6 mb-3 mb-sm-0">
                    <label for="recepise">Récépissé du Ministère</label>
                    <input type="file" class="form-control-file" id="recepise" name="recepise" placeholder="">
                  </div>
                </div>
                <div class="form-group row">
                  <div class="col-sm-6 mb-3 mb-sm-0">
                    <label for="election">Procés Verbal d'Election</label>
                    <input type="file" class="form-control-file" id="election" name="election" placeholder="" >
                  </div>
                </div>
                <h4 class="h6 text-gray-900 mb-4 tex-center">ESPACE MEMBRE</h4>
                  <h4 class="h6 text-gray-900 mb-4 tex-center"><u><b>Président</b></u></h4>
                <div class="form-group row">
                  <div class="col-sm-4 mb-3 mb-sm-0">
                    <label for="nomp">Nom <span style="color: red">*</span></label>
                    <input type="text" class="form-control" id="nomp" name="nomp" placeholder="" value="<?php if(isset($NOM_MEMBREP)) { echo $NOM_MEMBREP; }?>">
                  </div>
                  <div class="col-sm-4">
                    <label for="prenomp">Prénom <span style="color: red">*</span></label>
                    <input type="text" class="form-control " id="prenomp" name="prenomp"placeholder="" value="<?php 
                    if(isset($PRENOM_MEMBREP)) { echo $PRENOM_MEMBREP; }?>">
                  </div>
                  <div class="col-sm-4">
                    <label for="nump">Numéro de Téléphone <span style="color: red">*</span></label>
                    <input type="tel" class="form-control " id="nump" name="nump" placeholder="" value="<?php if(isset($CONTACT_MEMBREP)) { echo $CONTACT_MEMBREP; }?>">
                  </div>
                </div>
                <div class="form-group row">
                  
                  <div class="col-sm-4 mb-3 mb-sm-0">
                    <label for="emailp">Email</label>
                    <input type="email" class="form-control " id="emailp" name="emailp" placeholder="" value="<?php if(isset($EMAILP)) { echo $EMAILP; }?>">
                  </div>
                  <div class="col-sm-8 mb-3 mb-sm-0">
                    <label for="photop">Photo de profil <span style="color: red">*</span></label>
                    <input type="file" class="form-control " id="photop" name="photop" placeholder="" value="">
                  </div>
                  
                </div>
                <h4 class="h6 text-gray-900 mb-4 tex-center"><u><b>Secrétaire</b></u></h4>
                <div class="form-group row">
                  <div class="col-sm-4 mb-3 mb-sm-0">
                    <label for="nom_se">Nom <span style="color: red">*</span></label>
                    <input type="text" class="form-control" id="nom_se" name="nom_se" placeholder="" value="<?php if(isset($NOM_MEMBRES)) { echo $NOM_MEMBRES; }?>">
                  </div>
                  <div class="col-sm-4">
                    <label for="prenom_se">Prénom <span style="color: red">*</span></label>
                    <input type="text" class="form-control " id="prenom_se" name="prenom_se"placeholder="" value="<?php if(isset($PRENOM_MEMBRES)) { echo $PRENOM_MEMBRES; }?>">
                  </div>
                  <div class="col-sm-4">
                    <label for="num_se">Numéro de Téléphone <span style="color: red">*</span></label>
                    <input type="tel" class="form-control " id="num_se" name="num_se" placeholder="" value="<?php if(isset($CONTACT_MEMBRES)) { echo $CONTACT_MEMBRES; }?>">
                  </div>
                </div>
                <div class="form-group row">
                  
                  <div class="col-sm-4 mb-3 mb-sm-0">
                    <label for="email_se">Email</label>
                    <input type="email" class="form-control " id="email_se" name="email_se" placeholder="" value="<?php if(isset($EMAILS)) { echo $EMAILS; }?>">
                  </div>
                </div>
              </div>
              <div>

                <input type="submit"  class="btn btn-primary btn-user btn-block" name="AjoutAssociation" value="Ajouter ">
                </div>
              </form>
              <hr>
<div></div>
            </div>
          </div>
        </div>
      </div>
    </div>

  </div>

<?php include('includes/footer.php')?>

<script>
$(document).ready(function() {
    $('.select-domaine').select2({
        maximumSelectionLength: 5,
        language: "fr"
    });
});
</script>