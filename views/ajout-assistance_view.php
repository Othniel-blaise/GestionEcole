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
              <div class="text-center">
                <h1 class="h4 text-gray-900 mb-4">ASSISTANCE</h1>
              </div>
              <form class="user" method="post">
                <div class="form-group row">
                <div class="col-sm-8 mb-3 mb-sm-0">
                    <label for="id_fonction">Bénéficiant</label>
                    <select class="form-control" id="association" name="association" palceholder="Fonction">
                      <option value="">---choisir---</option>
                     <?php foreach ($listeAssociation as $key => $association): ?>
                            <option value="<?=$association['CODE_ASSOCIATION']?>"><?=$association['NOM_ASSOCIATION']?></option>
                     <?php endforeach ?>
                
                  </select>
                  </div>
                  <div class="col-sm-4 mb-3 mb-sm-0">
                    <label for="id_fonction">Type assistance</label>
                    <select class="form-control" id="type_assistance" name="type_assistance" palceholder="">
                      <option value="">---choisir---</option>
                     <?php foreach ($listeTypeAssistance as $key => $ligne): ?>
                            <option value="<?=$ligne['CODE_TYPE_ASSISTANCE']?>"><?=$ligne['LIBELLE_TYPE_ASSISTANCE']?></option>
                     <?php endforeach ?>
                
                  </select>
                  </div>
                </div>
                <div class="form-group row">
                  <div class="col-sm-4 mb-3 mb-sm-0">
                    <label for="valeur">Valeur</label>
                    <input type="text" class="form-control " id="valeur" name="valeur" placeholder="" value="<?php if(isset($email_user)) { echo $email_user; }?>">
                  </div>
                  <div class="col-sm-4">
                    <label for="date">Date</label>
                    <input type="date" class="form-control " id="date" name="date" placeholder="" value="<?php if(isset($numero_user)) { echo $numero_user; }?>">
                  </div>
                  <div class="col-sm-4">
                    <label for="lib_assistance">Observation</label>
                    <input type="text" class="form-control " id="lib_assistance" name="lib_assistance" placeholder="" value="<?php if(isset($numero_user)) { echo $numero_user; }?>">
                  </div>
                </div>
                <div class="form-group row">
                  <div class="col-sm-12">
                    <label for="date"></label>
                    <input type="submit"  class="btn btn-primary btn-user btn-block " name="ajoutAssistance" value="AJOUTER">
                  </div>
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