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
              
              <form class="user" method="post">
              	<h1 class="h6 text-gray-900 mb-4 tex-center">INFORMATIONS SUR L'ASSOCIATION</h1>
                <div class="form-group row">
                  <div class="col-sm-4 mb-3 mb-sm-0">
                    <label for="nom_user">Nom de la Structure <span style="color: red">*</span> </label>
                    <input type="text" class="form-control" id="nom_user" name="nom_user" placeholder="" value="">
                  </div>
                  <div class="col-sm-4 mb-3 mb-sm-0">
                    <label for="prenom_user">Date de Création <span style="color: red">*</span></label>
                    <input type="date" class="form-control" id="prenom_user" name="prenom_user" placeholder="" value="<?php if(isset($prenom_user)) { echo $prenom_user; }?>">
                  </div>
                  <div class="col-sm-4">
                    <label for="matricule_user">Numéro DACPH <span style="color: red">*</span></label>
                    <input type="text" class="form-control " id="matricule_user" name="matricule_user"placeholder="" value="<?php if(isset($matricule_user)) { echo $matricule_user; }?>">
                  </div>
                </div>
                <div class="form-group row">
                  <div class="col-sm-4">
                    <label for="matricule_user">N°Agrément ou Récépissé <span style="color: red">*</span></label>
                    <input type="text" class="form-control " id="matricule_user" name="matricule_user"placeholder="" value="<?php if(isset($matricule_user)) { echo $matricule_user; }?>">
                  </div>
                  <div class="col-sm-4 mb-3 mb-sm-0">
                    <label for="prenom_user">Sigle</label>
                    <input type="text" class="form-control" id="prenom_user" name="prenom_user" placeholder="" value="<?php if(isset($prenom_user)) { echo $prenom_user; }?>">
                  </div>
                  <div class="col-sm-4 mb-3 mb-sm-0">
                    <label for="id_fonction">Domaine Intervention <span style="color: red">*</span></label>
                    <select class="form-control select-domaine" id="id_fonction" name="id_fonction[]" palceholder="Fonction" multiple="multiple">
                      <option value=""></option>
                     <?php foreach ($listeDesDomaines as $key => $Domaine): ?>
                            <option value="<?=$Domaine['ID_DOMAINE']?>"><?=$Domaine['LIBELLE_DOMAINE']?></option>
                     <?php endforeach ?>
                
                  </select>
                  </div>
                </div>
                <div class="form-group row">
                  <div class="col-sm-4 mb-3 mb-sm-0">
                    <label for="id_fonction">Localisation du Siège <span style="color: red">*</span></label>
                    <select class="form-control" id="id_fonction" name="id_fonction" palceholder="Fonction">
                      <option value=""></option>
                     <?php foreach ($listeDesLocalites as $key => $Localite): ?>
                            <option value="<?=$Localite['ID_LOCALITE']?>"><?=$Localite['LIBELLE_LOCALITE']?></option>
                     <?php endforeach ?>
                
                  </select>
                  </div>
                  <div class="col-sm-4">
                    <label for="matricule_user">Nombre d'Adhérents <span style="color: red">*</span></label>
                    <input type="Number" class="form-control " id="matricule_user" name="matricule_user"placeholder="" value="<?php if(isset($matricule_user)) { echo $matricule_user; }?>">
                  </div>

                  <div class="col-sm-4 mb-3 mb-sm-0">
                    <label for="prenom_user">Objectifs Visés <span style="color: red">*</span></label>
                    <textarea class="form-control" name="" rows="1"  ></textarea>
                  </div>
                </div>
                <div class="form-group row">
                  <div class="col-sm-4 mb-3 mb-sm-0">
                    <label for="nom_user">Source de Financement <span style="color: red">*</span> </label>
                    <textarea class="form-control" name="" rows="1"  ></textarea>
                  </div>
                  <div class="col-sm-4 mb-3 mb-sm-0">
                    <label for="prenom_user">Activités Phares <span style="color: red">*</span></label>
                    <textarea class="form-control" name="" rows="1"  ></textarea>
                  </div>
                  <div class="col-sm-4 mb-3 mb-sm-0">
                    <label for="prenom_user">Raison Sociale <span style="color: red">*</span></label>
                    <textarea class="form-control" name="" rows="1"  ></textarea>
                  </div>
                </div>
                  <h4 class="h6 text-gray-900 mb-4 tex-center">DOCUMENTS</h4>
                  <h4 class="h6 text-gray-900 mb-4 tex-center"><u><b>Création d'une association</b></u></h4>
                <div class="form-group row">
                  <div class="col-sm-6 mb-3 mb-sm-0">
                    <label for="nom_user">Membres du Bureau <span style="color: red">*</span> </label>
                    <input type="file" class="form-control-file" id="nom_user" name="nom_user" placeholder="" value="<?php if(isset($nom_user)) { echo $nom_user; }?>">
                  </div>
                  <div class="col-sm-6 mb-3 mb-sm-0">
                    <label for="prenom_user">Membres Fondateurs <span style="color: red">*</span></label>
                    <input type="file" class="form-control-file" id="prenom_user" name="prenom_user" placeholder="" value="<?php if(isset($prenom_user)) { echo $prenom_user; }?>">
                  </div>
                </div>
                <div class="form-group row">
                  <div class="col-sm-6 mb-3 mb-sm-0">
                    <label for="nom_user">Commissariat aux Compte <span style="color: red">*</span></label>
                    <input type="file" class="form-control-file" id="nom_user" name="nom_user" placeholder="" value="<?php if(isset($nom_user)) { echo $nom_user; }?>">
                  </div>
                  <div class="col-sm-6 mb-3 mb-sm-0">
                    <label for="prenom_user">Procès Verbal A.G <span style="color: red">*</span></label>
                    <input type="file" class="form-control-file" id="prenom_user" name="prenom_user" placeholder="" value="<?php if(isset($prenom_user)) { echo $prenom_user; }?>">
                  </div>
                </div>
                <h4 class="h6 text-gray-900 mb-4 tex-center"><u><b>Formalisation d'une association</b></u></h4>
                <div class="form-group row">
                  <div class="col-sm-6 mb-3 mb-sm-0">
                    <label for="nom_user">Statuts & Règlement</label>
                    <input type="file" class="form-control-file" id="nom_user" name="nom_user" placeholder="" value="<?php if(isset($nom_user)) { echo $nom_user; }?>">
                  </div>
                  <div class="col-sm-6 mb-3 mb-sm-0">
                    <label for="prenom_user">Récépissé du Ministère</label>
                    <input type="file" class="form-control-file" id="prenom_user" name="prenom_user" placeholder="" value="<?php if(isset($prenom_user)) { echo $prenom_user; }?>">
                  </div>
                </div>
                <div class="form-group row">
                  <div class="col-sm-6 mb-3 mb-sm-0">
                    <label for="nom_user">Procés Verbal d'Election</label>
                    <input type="file" class="form-control-file" id="nom_user" name="nom_user" placeholder="" value="<?php if(isset($nom_user)) { echo $nom_user; }?>">
                  </div>
                </div>
                <h4 class="h6 text-gray-900 mb-4 tex-center">ESPACE MEMBRE</h4>
                  <h4 class="h6 text-gray-900 mb-4 tex-center"><u><b>Président</b></u></h4>
                <div class="form-group row">
                  <div class="col-sm-4 mb-3 mb-sm-0">
                    <label for="prenom_user">Nom</label>
                    <input type="text" class="form-control" id="prenom_user" name="prenom_user" placeholder="" value="<?php if(isset($prenom_user)) { echo $prenom_user; }?>">
                  </div>
                  <div class="col-sm-4">
                    <label for="matricule_user">Prénom</label>
                    <input type="text" class="form-control " id="matricule_user" name="matricule_user"placeholder="" value="<?php 
                    if(isset($matricule_user)) { echo $matricule_user; }?>">
                  </div>
                  <div class="col-sm-4">
                    <label for="numero_user">Numéro de Téléphone</label>
                    <input type="tel" class="form-control " id="numero_user" name="numero_user" placeholder="" value="<?php if(isset($numero_user)) { echo $numero_user; }?>">
                  </div>
                </div>
                <div class="form-group row">
                  
                  <div class="col-sm-4 mb-3 mb-sm-0">
                    <label for="nom_user">Email</label>
                    <input type="email" class="form-control " id="email_user" name="email_user" placeholder="" value="<?php if(isset($email_user)) { echo $email_user; }?>">
                  </div>
                  <div class="col-sm-4 mb-3 mb-sm-0">
                    <label for="id_fonction">Poste</label>
                    <select class="form-control" id="id_fonction" name="id_fonction" palceholder="Fonction">
                      <option value=""></option>
                     <?php foreach ($listeDesPostes as $key => $Poste): ?>
                            <option value="<?=$Poste['ID_POSTE']?>"><?=$Poste['LIBELLE_POSTE']?></option>
                     <?php endforeach ?>
                
                  </select>
                  </div>
                  <div class="col-sm-4 mb-3 mb-sm-0">
                    <label for="nom_user">Photo</label>
                    <input type="file" class="form-control " id="email_user" name="email_user" placeholder="" value="">
                  </div>
                  
                </div>
                <h4 class="h6 text-gray-900 mb-4 tex-center"><u><b>Secrétaire</b></u></h4>
                <div class="form-group row">
                  <div class="col-sm-4 mb-3 mb-sm-0">
                    <label for="prenom_user">Nom</label>
                    <input type="text" class="form-control" id="prenom_user" name="prenom_user" placeholder="" value="<?php if(isset($prenom_user)) { echo $prenom_user; }?>">
                  </div>
                  <div class="col-sm-4">
                    <label for="matricule_user">Prénom</label>
                    <input type="text" class="form-control " id="matricule_user" name="matricule_user"placeholder="" value="<?php 
                    if(isset($matricule_user)) { echo $matricule_user; }?>">
                  </div>
                  <div class="col-sm-4">
                    <label for="numero_user">Numéro de Téléphone</label>
                    <input type="tel" class="form-control " id="numero_user" name="numero_user" placeholder="" value="<?php if(isset($numero_user)) { echo $numero_user; }?>">
                  </div>
                </div>
                <div class="form-group row">
                  
                  <div class="col-sm-4 mb-3 mb-sm-0">
                    <label for="nom_user">Email</label>
                    <input type="email" class="form-control " id="email_user" name="email_user" placeholder="" value="<?php if(isset($email_user)) { echo $email_user; }?>">
                  </div>
                  <div class="col-sm-4 mb-3 mb-sm-0">
                    <label for="id_fonction">Poste</label>
                    <select class="form-control" id="id_fonction" name="id_fonction" palceholder="Fonction">
                      <option value=""></option>
                     <?php foreach ($listeDesPostes as $key => $Poste): ?>
                            <option value="<?=$Poste['ID_POSTE']?>"><?=$Poste['LIBELLE_POSTE']?></option>
                     <?php endforeach ?>
                
                  </select>
                  </div>
                  
                </div>
              </div>
              <div>

                <input type="submit"  class="btn btn-primary btn-user btn-block" name="formInscription" value="Ajouter ">
                </div>
              </form>
              <hr>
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
        maximumSelectionLength: 3,
        language: "fr"
    });
});
</script>