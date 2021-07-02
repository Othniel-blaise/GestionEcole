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
              <tr>
              <td><?php echo $ligne['ID_ROLE'] ?></td>
              <td>
                <?php echo $ligne['LIBELLE_ROLE'] ?>
              </td>
              <th><center>
                <a href="?delete1=<?=$ligne['ID_ROLE']?>" ><i style="color: red;" class="fa fa-trash"></i></a>
              </center></th>
            </tr>
            <?php } ?>
                  </tbody>
                </table>
                <hr>
                <form method="post">
                 <div class="form-group row">
                  <div class="col-sm-4 mb-3 mb-sm-0">
                    <input type="text" class="form-control" id="nom_role" name="nom_role" placeholder="RÔLE">
                  </div>
                  <div class="col-sm-3 mb-2 mb-sm-0">
                  <input type="submit"  class="btn btn-primary btn-user btn-block" name="AjoutRole" value="AJOUTER">
                  </div>
                   <div class="col-sm-5 mb-3 mb-sm-0">
                  <h5  class="btn btn btn-user btn-block">

                        <?php 
                            if (isset($successR)) 
                            {
                            echo'<div class="text text-success">'.$successR."</div>"   ;
                            }
                            if (isset($erreurR)) 
                            {
                              echo'<div class="text text-danger">'.$erreurR."</div>"   ;
                             }
                        ?></h5>
                  </div>
            </div>
            </form>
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
                <a href="?delete2=<?=$ligne['ID_DIRECTION']?>" ><i style="color: red;" class="fa fa-trash"></i></a>
              </center></th>
            </tr>
            <?php } ?>
                  </tbody>
                </table>
                <hr>
                <form method="post">
                 <div class="form-group row">
                  <div class="col-sm-4 mb-3 mb-sm-0">
                    <input type="text" class="form-control" id="nom_direction" name="nom_direction" placeholder="DIRECTION">
                  </div>
                  <div class="col-sm-3 mb-2 mb-sm-0">
                  <input type="submit"  class="btn btn-primary btn-user btn-block" name="AjoutDirection" value="AJOUTER">
                  </div>
                   <div class="col-sm-5 mb-3 mb-sm-0">
                  <h5  class="btn btn btn-user btn-block">

                        <?php 
                            if (isset($successD)) 
                            {
                            echo'<div class="text text-success">'.$successD."</div>"   ;
                            }
                            if (isset($erreurD)) 
                            {
                              echo'<div class="text text-danger">'.$erreurD."</div>"   ;
                             }
                        ?></h5>
                  </div>
            </div>
            </form>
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
                <a href="?delete3=<?=$ligne['ID_FONCTION']?>" ><i style="color: red;" class="fa fa-trash"></i></a>
              </center></th>
            </tr>
            <?php } ?>
                  </tbody>
                </table>
                <hr>
                  <form method="post">
                 <div class="form-group row">
                  <div class="col-sm-4 mb-3 mb-sm-0">
                    <input type="text" class="form-control" id="nom_fonction" name="nom_fonction" placeholder="FONCTION">
                  </div>
                  <div class="col-sm-3 mb-2 mb-sm-0">
                  <input type="submit"  class="btn btn-primary btn-user btn-block" name="AjoutFonction" value="AJOUTER">
                  </div>
                   <div class="col-sm-5 mb-3 mb-sm-0">
                  <h5  class="btn btn btn-user btn-block">

                        <?php 
                            if (isset($successF)) 
                            {
                            echo'<div class="text text-success">'.$successF."</div>"   ;
                            }
                            if (isset($erreurF)) 
                            {
                              echo'<div class="text text-danger">'.$erreurF."</div>"   ;
                             }
                        ?></h5>
                  </div>
            </div>
            </form>
              </div>
            </div>

          </div>

        </div>

<?php include('includes/footer.php')?>