<?php include('includes/header.php')?>

<div class="container-fluid">

          <!-- DataTales Example -->
          <div class="card shadow mb-4">
            <div class="card-header py-3">
              <h6 class="m-0 font-weight-bold text-primary">TYPE ASSISTANCE</h6>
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
            foreach($resultats_assistance as $ligne) {
          ?>
              <tr>
              <td><?php echo $ligne['CODE_TYPE_ASSISTANCE'] ?></td>
              <td>
                <?php echo $ligne['LIBELLE_TYPE_ASSISTANCE'] ?>
              </td>
              <th><center>
                <a href="?delete1=<?=$ligne['CODE_TYPE_ASSISTANCE']?>" ><i style="color: red;" class="fa fa-trash"></i></a>
              </center></th>
            </tr>
            <?php } ?>
                  </tbody>
                </table>
                <hr>
                <form method="post">
                 <div class="form-group row">
                  <div class="col-sm-4 mb-3 mb-sm-0">
                    <input type="text" class="form-control" id="Type_assistance" name="Type_assistance" placeholder="TYPE ASSISTANCE">
                  </div>
                  <div class="col-sm-3 mb-2 mb-sm-0">
                  <input type="submit"  class="btn btn-primary btn-user btn-block" name="AjoutTypeAssistance" value="AJOUTER">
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
              <h6 class="m-0 font-weight-bold text-primary">TYPE EVENEMENT</h6>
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
            foreach($resultats_evenement as $ligne) {
          ?>
            <tr >
              <td><?php echo $ligne['CODE_TYPE_EVENEMENT'] ?></td>
              <td><?php echo $ligne['LIBELLE_TYPE_EVENEMENT'] ?></td>
              <th><center>
                <a href="?delete2=<?=$ligne['CODE_TYPE_EVENEMENT']?>" ><i style="color: red;" class="fa fa-trash"></i></a>
              </center></th>
            </tr>
            <?php } ?>
                  </tbody>
                </table>
                <hr>
                <form method="post">
                 <div class="form-group row">
                  <div class="col-sm-4 mb-3 mb-sm-0">
                    <input type="text" class="form-control" id="type_evenement" name="type_evenement" placeholder="TYPE EVENEMENT">
                  </div>
                  <div class="col-sm-3 mb-2 mb-sm-0">
                  <input type="submit"  class="btn btn-primary btn-user btn-block" name="ajoutTypeEvenement" value="AJOUTER">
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
              <h6 class="m-0 font-weight-bold text-primary">TYPE FORMATION</h6>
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
            foreach($resultats_Formation as $ligne) {
          ?>
            <tr >
              <td><?php echo $ligne['CODE_TYPE_FORMATION'] ?></td>
              <td><?php echo $ligne['LIBELLE_TYPE_FORMATION'] ?></td>
              <th><center>
                <a href="?delete3=<?=$ligne['CODE_TYPE_FORMATION']?>" ><i style="color: red;" class="fa fa-trash"></i></a>
              </center></th>
            </tr>
            <?php } ?>
                  </tbody>
                </table>
                <hr>
                  <form method="post">
                 <div class="form-group row">
                  <div class="col-sm-4 mb-3 mb-sm-0">
                    <input type="text" class="form-control" id="nom_formation" name="nom_formation" placeholder="TYPE FORMATION">
                  </div>
                  <div class="col-sm-3 mb-2 mb-sm-0">
                  <input type="submit"  class="btn btn-primary btn-user btn-block" name="AjoutFormation" value="AJOUTER">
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