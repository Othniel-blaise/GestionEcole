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
                  <h1 class="h4 text-gray-900 mb-4">AJOUT EVENEMENT</h1>
                </div>
                <form class="user" method="post">
                  <div class="form-group row">
                  <div class="col-sm-6 mb-3 mb-sm-0">
                      <label for="type_evenement">Type Evenement</label>
                      <select class="form-control" id="type_evenement" name="type_evenement" palceholder="">
                        <option value="">---choisir---</option>
                      <?php foreach ($listeTypeEvenement as $key => $ligne): ?>
                              <option value="<?=$ligne['CODE_TYPE_EVENEMENT']?>"><?=$ligne['LIBELLE_TYPE_EVENEMENT']?></option>
                      <?php endforeach ?>
                  
                    </select>
                    </div>
                    <div class="col-sm-6">
                      <label for="date">Date</label>
                      <input type="date" class="form-control " id="date" name="date" placeholder="" value="<?php if(isset($numero_user)) { echo $numero_user; }?>">
                    </div>
                  </div>
                  <div class="form-group row">
                  
                    <div class="col-sm-6">
                      <label for="nom_evenement">Nom Formation</label>
                      <input type="text" class="form-control " id="nom_evenement" name="nom_evenement" placeholder="" value="<?php if(isset($nom_evenement)) { echo $nom_evenement; }?>">
                    </div>
                    <div class="col-sm-6">
                      <label for="lib_evenement">Observation</label>
                      <input type="text" class="form-control " id="lib_evenement" name="lib_evenement" placeholder="" value="<?php if(isset($lib_evenement)) { echo $lib_evenement; }?>">
                    </div>
                  </div>
                  <div class="form-group row">
                    <div class="col-sm-12">
                      <label for="date"></label>
                      <input type="submit"  class="btn btn-primary btn-user btn-block " name="ajoutEvenement" value="AJOUTER">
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