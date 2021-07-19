<?php include('includes/header.php')?>

<div class="container">

    <div class="card o-hidden border-0 shadow-lg my-5">
      <div class="card-body p-0">
        <!-- Nested Row within Card Body -->
        <div class="row">
          <div class="col-lg-0 d-none d-lg-block">
          </div>
          <div class="col-lg-12">
            <div class="p-5">
              <div class="text-center">
                <h1 class="h4 text-gray-900 mb-4">RECHERCHE D'ASSISTANCE</h1>
              </div>
              <form class="user" method="post">
                <div class="form-group row">
                  <div class="col-sm-4">
                    <label for="date_debut">DE :</label>
                    <input type="date" class="form-control " id="date_debut" name="date_debut" placeholder="" value="<?php if(isset($_POST['date_debut'])) { echo $_POST['date_debut']; }?>">
                  </div>
                  <div class="col-sm-4">
                    <label for="date_fin">A :</label>
                    <input type="date" class="form-control " id="date_fin" name="date_fin" placeholder="" value="<?php if(isset($_POST['date_fin'])) { echo $_POST['date_fin']; }?>">
                  </div>
                  <div class="col-sm-4">
                    <label for=""></label>
                    <input type="submit"  class="btn btn-primary btn-user btn-block " name="recherche" value="RECHERCHE">
                  </div>
                </div>
               
              </form>
              <table class="table table-bordered" id="" width="100%" cellspacing="0">
                  <thead>
                    <tr>
                    <th>Structure</th>
                      <th>Type assistance</th>
                      <th>Valeur</th>
                      <th>Date</th>
                      <th>Libelle</th>
                    </tr>
                  </thead>
                  <tbody>
                        <?php if ($size) : ?>
                          <?php foreach($assistance as $ligne) { ?>
                          <tr>
                          <td><?= $ligne['NOM_ASSOCIATION'] ?></td>
                          <td><?= $ligne['LIBELLE_TYPE_ASSISTANCE'] ?></td>
                          <td><?= $ligne['VALEUR_ASSISTANCE']." "."CFA" ?></td>
                          <td><?= date('d-m-Y',strtotime($ligne['DATE_ASSISTANCE'] ))?></td>
                          <td><?= $ligne['LIBELLE_ASSISTANCE'] ?></td> 
                          </tr>
                          <?php } ?>
                        <?php endif; ?>

                        <?php if (!$size) : ?>
                          <span style="color: red">*Aucun enregistrement trouvé</span>
                        <?php endif; ?>
                    </tbody>
                </table>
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