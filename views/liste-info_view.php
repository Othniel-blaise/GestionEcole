<?php include('includes/header.php')?>

<div class="container-fluid">

          <!-- DataTales Example -->
          <div class="card shadow mb-4">
            <div class="card-header py-3">
              <h6 class="m-0 font-weight-bold text-primary">LISTE DES RÔLES</h6>
            </div>
            <div class="card-body">
              <div class="table-responsive">
                <table class="table table-bordered" id="" width="100%" cellspacing="0">
                  <thead>
                    <tr>
                      <th>ID</th>
                      <th>LIBELLE</th>
                      <th>ACTION</th>
                    </tr>
                  </thead>
                  <tbody>
                   <?php
            foreach($resultats_role as $ligne) {
          ?>
            <tr >
              <td><?php echo $ligne['ID_ROLE'] ?></td>
              <td><?php echo $ligne['LIBELLE_ROLE'] ?></td>
              <th><center>
                <a href="admin-modifier-utilisateur?id=<?=$ligne['id']?>" ><i style="color: green;" class="fa fa-edit"></i></a>
                <a href="?delete=<?=$ligne['ID_USER']?>" ><i style="color: red;" class="fa fa-trash"></i></a>
              </center></th>
            </tr>
            <?php } ?>
                  </tbody>
                </table>
                <hr>
                 <div class="form-group row">
                  <div class="col-sm-4 mb-3 mb-sm-0">
                    <input type="text" class="form-control" id="" name="" placeholder="RÔLE">
                  </div>
                  <div class="col-sm-3 mb-2 mb-sm-0">
                  <input type="submit"  class="btn btn-primary btn-user btn-block" name="Ajouter-role" value="AJOUTER">
                  </div>
            </div>
              </div>
            </div>
          </div>

        </div>
        <!-- /.container-fluid -->
      <div class="container-fluid">

          <!-- Page Heading -->
          <div class="card shadow mb-4">
            <div class="card-header py-3">
              <h6 class="m-0 font-weight-bold text-primary">LISTE DES DIRECTIONS</h6>
            </div>
            <div class="card-body">
              <div class="table-responsive">
                <table class="table table-bordered" id="" width="100%" cellspacing="0">
                  <thead>
                    <tr>
                      <th>ID </th>
                      <th>LIBELLE</th>
                      <th>ACTION</th>
                    </tr>
                  </thead>
                  <tbody>
                   <?php
            foreach($resultats_Direction as $ligne) {
          ?>
            <tr >
              <td><?php echo $ligne['ID_DIRECTION'] ?></td>
              <td><?php echo $ligne['LIBELLE_DIRECTION'] ?></td>
              <th><center>
                <a href="admin-modifier-utilisateur?id=<?=$ligne['id']?>" ><i style="color: green;" class="fa fa-edit"></i></a>
                <a href="?delete=<?=$ligne['ID_USER']?>" ><i style="color: red;" class="fa fa-trash"></i></a>
              </center></th>
            </tr>
            <?php } ?>
                  </tbody>
                </table>
                <hr>
                 <div class="form-group row">
                  <div class="col-sm-4 mb-3 mb-sm-0">
                    <input type="text" class="form-control" id="" name="" placeholder="DIRECTION">
                  </div>
                  <div class="col-sm-3 mb-2 mb-sm-0">
                  <input type="submit"  class="btn btn-primary btn-user btn-block" name="" value="AJOUTER">
                  </div>
            </div>
              </div>
            </div>
          </div>

        </div>
        <!-- /.container-fluid -->
         <div class="container-fluid">

          <!-- Page Heading -->
          <div class="card shadow mb-4">
            <div class="card-header py-3">
              <h6 class="m-0 font-weight-bold text-primary">LISTE DES FONCTIONS</h6>
            </div>
            <div class="card-body">
              <div class="table-responsive">
                <table class="table table-bordered" id="" width="100%" cellspacing="0">
                  <thead>
                    <tr>
                      <th>ID </th>
                      <th>LIBELLE</th>
                      <th>ACTION</th>
                    </tr>
                  </thead>
                  <tbody>
                   <?php
            foreach($resultats_Fonction as $ligne) {
          ?>
            <tr >
              <td><?php echo $ligne['ID_FONCTION'] ?></td>
              <td><?php echo $ligne['LIBELLE_FONCTION'] ?></td>
              <th><center>
                <a href="admin-modifier-utilisateur?id=<?=$ligne['id']?>" ><i style="color: green;" class="fa fa-edit"></i></a>
                <a href="?delete=<?=$ligne['ID_USER']?>" ><i style="color: red;" class="fa fa-trash"></i></a>
              </center></th>
            </tr>
            <?php } ?>
                  </tbody>
                </table>
                <hr>
                 <div class="form-group row">
                  <div class="col-sm-4 mb-3 mb-sm-0">
                    <input type="text" class="form-control" id="" name="" placeholder="FONCTION">
                  </div>
                  <div class="col-sm-3 mb-2 mb-sm-0">
                  <input type="submit"  class="btn btn-primary btn-user btn-block" name="" value="AJOUTER">
                  </div>
            </div>
              </div>
            </div>

          </div>

        </div>

<?php include('includes/footer.php')?>