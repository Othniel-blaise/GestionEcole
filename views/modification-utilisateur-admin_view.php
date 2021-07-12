<?php include('includes/header.php')?>

<div class="container">

    <div class="card o-hidden border-0 shadow-lg my-5">
      <div class="card-body p-0">
        <!-- Nested Row within Card Body -->
        <div class="row">
          <div class="col-lg-1 d-none d-lg-block">
          </div>
          <div class="col-lg-10">
            <div class="p-5">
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
              <div class="text-center">
                <h1 class="h4 text-gray-900 mb-4">Modification du compte</h1>
              </div>
              <form class="user" method="post">
                <div class="form-group row">
                  <div class="col-sm-4 mb-3 mb-sm-0">
                    <label for="nom_user">Nom</label>
                    <input type="text" class="form-control" id="nom_user" name="nom_user" placeholder="Nom" value="<?=$utilisateur->NOM_USER?>">
                  </div>
                  <div class="col-sm-4 mb-3 mb-sm-0">
                    <label for="prenom_user">Prénom</label>
                    <input type="text" class="form-control" id="prenom_user" name="prenom_user" placeholder="Prénom" value="<?=$utilisateur->PRENOM_USER?>">
                  </div>
                  <div class="col-sm-4">
                    <label for="matricule_user">Matricule</label>
                    <input type="text" disabled="disabled" class="form-control " id="matricule_user" name="matricule_user"placeholder="" value="<?=$utilisateur->MATRICULE_USER?>">
                  </div>
                </div>
                <div class="form-group row">
                  <div class="col-sm-8 mb-3 mb-sm-0">
                    <label for="email_user">Email</label>
                    <input type="email" class="form-control " id="email_user" name="email_user" placeholder="" value="<?=$utilisateur->EMAIL_USER?>">
                  </div>
                  <div class="col-sm-4">
                    <label for="numero_user">Numéro Téléphone</label>
                    <input type="text" class="form-control " id="numero_user" name="numero_user" placeholder="" value="<?=$utilisateur->NUMERO_USER?>">
                  </div>
                </div>
                <div class="form-group row">
                  <div class="col-sm-4 mb-3 mb-sm-0">
                    <label for="id_fonction">Fonction</label>
                    <select class="form-control" id="id_fonction" name="id_fonction" palceholder="Fonction">
                     <option  value=""></option>
                     <?php foreach ($listeDesFonctions as $key => $fonction): ?>
                            <option value="<?=$fonction['ID_FONCTION']?>"><?=$fonction['LIBELLE_FONCTION']?></option>
                     <?php endforeach ?>
                
                  </select>
                  </div>
                  <div class="col-sm-4">
                    <label for="id_direction">Direction</label>
                    <select class="form-control" id="id_direction" name="id_direction" palceholder="">
                     <option  value=""></option>
                     <?php foreach ($listeDesDirections as $key => $direction): ?>
                            <option value="<?=$direction['ID_DIRECTION']?>"><?=$direction['LIBELLE_DIRECTION']?></option>
                     <?php endforeach ?> 
                   </select>
                  </div>
                  <div class="col-sm-4">
                    <label for="id_sexe">Sexe</label>
                    <select class="form-control" id="id_sexe" name="id_sexe" palceholder="Sexe">
                     <option  value=""></option>
                     <?php foreach ($listeDesGenre as $key => $genre): ?>
                            <option value="<?=$genre['CODE_GENRE']?>"><?=$genre['LIBELLE_GENRE']?></option>
                     <?php endforeach ?>
                
                  </select>
                  </div>
                </div>
                <div class="form-group row">
                  <div class="col-sm-4 mb-3 mb-sm-0">
                    <label for="login_user">Pseudo</label>
                    <input type="text" disabled="disabled" class="form-control" id="login_user" name="login_user" placeholder="" value="<?=$utilisateur->LOGIN_USER?>">
                  </div>
                  <div class="col-sm-4">
                    <label for="id_role">Rôle</label>
                    <select class="form-control" id="id_role" name="id_role" palceholder="role">
                     <option  value=""></option>
                     <?php foreach ($listeDesRoles as $key => $role): ?>
                            <option value="<?=$role['ID_ROLE']?>"><?=$role['LIBELLE_ROLE']?></option>
                     <?php endforeach ?> 
                   </select>
                  </div>
                </div>
                <div class="form-group row">
                  <div class="col-sm-6 mb-3 mb-sm-0">
                  <input type="submit"  class="btn btn-primary btn-user btn-block" name="formInscription" value="Modifier mon Compte">
                  </div>
                  <div class="col-sm-6 mb-3 mb-sm-0">
                    <a href="accueil" class="btn btn-warning btn-user btn-block">Tableau de Bord</a>
                  </div>
                </div>
              </form>
              <hr>

            </div>
          </div>
        </div>
      </div>
    </div>

  </div>

<?php include('includes/footer.php')?>