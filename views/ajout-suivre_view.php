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
                <h1 class="h4 text-gray-900 mb-4">---- AJOUT D'UN PARTICIPANT A UNE FORMATION----</h1>
              </div>
              <form class="user" method="post">
                <div class="form-group row">
                <div class="col-sm-8 mb-3 mb-sm-0">
                    <label for="id_fonction">Participant</label>
                    <select class="form-control" id="association" name="association" palceholder="Fonction">
                      <option value="">---choisir---</option>
                     <?php foreach ($listeAssociation as $key => $association): ?>
                            <option value="<?=$association['CODE_ASSOCIATION']?>"><?=$association['NOM_ASSOCIATION']?></option>
                     <?php endforeach ?>
                
                  </select>
                  </div>
                  <div class="col-sm-4 mb-3 mb-sm-0">
                    <label for="formation">Formation</label>
                    <select class="form-control" id="formation" name="formation" palceholder="">
                      <option value="">---choisir---</option>
                     <?php foreach ($listeFormation as $key => $ligne): ?>
                            <option value="<?=$ligne['CODE_FORMATION']?>"><?=$ligne['NOM_FORMATION']?></option>
                     <?php endforeach ?>
                
                  </select>
                  </div>
                </div>
                <div class="form-group row">
                  <div class="col-sm-12">
                    <label for="date"></label>
                    <input type="submit"  class="btn btn-primary btn-user btn-block " name="ajoutSuivre" value="AJOUTER">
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