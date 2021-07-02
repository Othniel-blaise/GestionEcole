<?php include('includes/header.php')?>

<div class="container-fluid">

          <!-- DataTales Example -->
          <div class="card shadow mb-4">
            <div class="card-header py-3">
              <h6 class="m-0 font-weight-bold text-primary">LISTE DES DOMAINES</h6>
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
            foreach($resultats_domaine as $ligne) {
          ?>
              <tr>
              <td><?php echo $ligne['ID_DOMAINE'] ?></td>
              <td>
                <?php echo $ligne['LIBELLE_DOMAINE'] ?>
              </td>
              <th><center>
                <a href="?deleteD=<?=$ligne['ID_DOMAINE']?>" ><i style="color: red;" class="fa fa-trash"></i></a>
              </center></th>
            </tr>
            <?php } ?>
                  </tbody>
                </table>
                <hr>
                <form method="post">
                 <div class="form-group row">
                  <div class="col-sm-4 mb-3 mb-sm-0">
                    <input type="text" class="form-control" id="nom_domaine" name="nom_domaine" placeholder="DOMAINE">
                  </div>
                  <div class="col-sm-3 mb-2 mb-sm-0">
                  <input type="submit"  class="btn btn-primary btn-user btn-block" name="AjoutDomaine" value="AJOUTER">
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


          <div class="card shadow mb-4">
            <div class="card-header py-3">
              <h6 class="m-0 font-weight-bold text-primary">TYPES DES ASSOCIATIONS</h6>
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
            foreach($resultats_type_association as $ligne) {
          ?>
              <tr>
              <td><?php echo $ligne['ID_TYPE_ASSOCIATION'] ?></td>
              <td>
                <?php echo $ligne['LIBELLE_TYPE_ASSOCIATION'] ?>
              </td>
              <th><center>
                <a href="?deleteTA=<?=$ligne['ID_TYPE_ASSOCIATION']?>" ><i style="color: red;" class="fa fa-trash"></i></a>
              </center></th>
            </tr>
            <?php } ?>
                  </tbody>
                </table>
                <hr>
                <form method="post">
                 <div class="form-group row">
                  <div class="col-sm-4 mb-3 mb-sm-0">
                    <input type="text" class="form-control" id="nom_type_association" name="nom_type_association" placeholder="TYPES ASSOCIATIONS">
                  </div>
                  <div class="col-sm-3 mb-2 mb-sm-0">
                  <input type="submit"  class="btn btn-primary btn-user btn-block" name="AjoutTypeAssociation" value="AJOUTER">
                  </div>
                   <div class="col-sm-5 mb-3 mb-sm-0">
                  <h5  class="btn btn btn-user btn-block">

                        <?php 
                            if (isset($successTA)) 
                            {
                            echo'<div class="text text-success">'.$successTA."</div>"   ;
                            }
                            if (isset($erreurTA)) 
                            {
                              echo'<div class="text text-danger">'.$erreurTA."</div>"   ;
                             }
                        ?></h5>
                  </div>
            </div>
            </form>
              </div>
            </div>
          </div>

           <div class="card shadow mb-4">
            <div class="card-header py-3">
              <h6 class="m-0 font-weight-bold text-primary">LISTE DES LOCALITES</h6>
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
            foreach($resultats_localite as $ligne) {
          ?>
              <tr>
              <td><?php echo $ligne['ID_LOCALITE'] ?></td>
              <td>
                <?php echo $ligne['LIBELLE_LOCALITE'] ?>
              </td>
              <th><center>
                <a href="?deleteL=<?=$ligne['ID_LOCALITE']?>" ><i style="color: red;" class="fa fa-trash"></i></a>
              </center></th>
            </tr>
            <?php } ?>
                  </tbody>
                </table>
                <hr>
                <form method="post">
                 <div class="form-group row">
                  <div class="col-sm-4 mb-3 mb-sm-0">
                    <input type="text" class="form-control" id="nom_localite" name="nom_localite" placeholder="LOCALITE">
                  </div>
                  <div class="col-sm-3 mb-2 mb-sm-0">
                  <input type="submit"  class="btn btn-primary btn-user btn-block" name="AjoutLocalite" value="AJOUTER">
                  </div>
                   <div class="col-sm-5 mb-3 mb-sm-0">
                  <h5  class="btn btn btn-user btn-block">

                        <?php 
                            if (isset($successL)) 
                            {
                            echo'<div class="text text-success">'.$successL."</div>"   ;
                            }
                            if (isset($erreurL)) 
                            {
                              echo'<div class="text text-danger">'.$erreurL."</div>"   ;
                             }
                        ?></h5>
                  </div>
            </div>
            </form>
              </div>
            </div>
          </div>


          <div class="card shadow mb-4">
            <div class="card-header py-3">
              <h6 class="m-0 font-weight-bold text-primary">TYPES DES DOCUMENTS</h6>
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
            foreach($resultats_type_document as $ligne) {
          ?>
              <tr>
              <td><?php echo $ligne['ID_TYPE_DOCUMENT'] ?></td>
              <td>
                <?php echo $ligne['LIBELLE_TYPE_DOCUMENT'] ?>
              </td>
              <th><center>
                <a href="?deleteTD=<?=$ligne['ID_TYPE_DOCUMENT']?>" ><i style="color: red;" class="fa fa-trash"></i></a>
              </center></th>
            </tr>
            <?php } ?>
                  </tbody>
                </table>
                <hr>
                <form method="post">
                 <div class="form-group row">
                  <div class="col-sm-4 mb-3 mb-sm-0">
                    <input type="text" class="form-control" id="nom_type_association" name="nom_type_document" placeholder="TYPES DOCUMENTS">
                  </div>
                  <div class="col-sm-3 mb-2 mb-sm-0">
                  <input type="submit"  class="btn btn-primary btn-user btn-block" name="AjoutTypeDocument" value="AJOUTER">
                  </div>
                   <div class="col-sm-5 mb-3 mb-sm-0">
                  <h5  class="btn btn btn-user btn-block">

                        <?php 
                            if (isset($successTD)) 
                            {
                            echo'<div class="text text-success">'.$successTD."</div>"   ;
                            }
                            if (isset($erreurTD)) 
                            {
                              echo'<div class="text text-danger">'.$erreurTD."</div>"   ;
                             }
                        ?></h5>
                  </div>
            </div>
            </form>
              </div>
            </div>
          </div>

           <div class="card shadow mb-4">
            <div class="card-header py-3">
              <h6 class="m-0 font-weight-bold text-primary">LISTE DES POSTES DE BUREAU</h6>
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
            foreach($resultats_poste as $ligne) {
          ?>
              <tr>
              <td><?php echo $ligne['ID_POSTE'] ?></td>
              <td>
                <?php echo $ligne['LIBELLE_POSTE'] ?>
              </td>
              <th><center>
                <a href="?deleteP=<?=$ligne['ID_POSTE']?>" ><i style="color: red;" class="fa fa-trash"></i></a>
              </center></th>
            </tr>
            <?php } ?>
                  </tbody>
                </table>
                <hr>
                <form method="post">
                 <div class="form-group row">
                  <div class="col-sm-4 mb-3 mb-sm-0">
                    <input type="text" class="form-control" id="nom_poste" name="nom_poste" placeholder="POSTE">
                  </div>
                  <div class="col-sm-3 mb-2 mb-sm-0">
                  <input type="submit"  class="btn btn-primary btn-user btn-block" name="AjoutPoste" value="AJOUTER">
                  </div>
                   <div class="col-sm-5 mb-3 mb-sm-0">
                  <h5  class="btn btn btn-user btn-block">

                        <?php 
                            if (isset($successP)) 
                            {
                            echo'<div class="text text-success">'.$successP."</div>"   ;
                            }
                            if (isset($erreurP)) 
                            {
                              echo'<div class="text text-danger">'.$erreurP."</div>"   ;
                             }
                        ?></h5>
                  </div>
            </div>
            </form>
              </div>
            </div>
          </div>

           <div class="card shadow mb-4">
            <div class="card-header py-3">
              <h6 class="m-0 font-weight-bold text-primary">LISTE DES GENRES</h6>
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
            foreach($resultats_genre as $ligne) {
          ?>
              <tr>
              <td><?php echo $ligne['ID_GENRE'] ?></td>
              <td>
                <?php echo $ligne['LIBELLE_GENRE'] ?>
              </td>
              <th><center>
                <a href="?deleteG=<?=$ligne['ID_GENRE']?>" ><i style="color: red;" class="fa fa-trash"></i></a>
              </center></th>
            </tr>
            <?php } ?>
                  </tbody>
                </table>
                <hr>
                <form method="post">
                 <div class="form-group row">
                  <div class="col-sm-4 mb-3 mb-sm-0">
                    <input type="text" class="form-control" id="nom_genre" name="nom_genre" placeholder="GENRE">
                  </div>
                  <div class="col-sm-3 mb-2 mb-sm-0">
                  <input type="submit"  class="btn btn-primary btn-user btn-block" name="AjoutGenre" value="AJOUTER">
                  </div>
                   <div class="col-sm-5 mb-3 mb-sm-0">
                  <h5  class="btn btn btn-user btn-block">

                        <?php 
                            if (isset($successG)) 
                            {
                            echo'<div class="text text-success">'.$successG."</div>"   ;
                            }
                            if (isset($erreurG)) 
                            {
                              echo'<div class="text text-danger">'.$erreurG."</div>"   ;
                             }
                        ?></h5>
                  </div>
            </div>
            </form>
              </div>
            </div>
          </div>

          <div class="card shadow mb-4">
            <div class="card-header py-3">
              <h6 class="m-0 font-weight-bold text-primary">LISTE DES GENRES</h6>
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
            foreach($resultats_genre as $ligne) {
          ?>
              <tr>
              <td><?php echo $ligne['ID_GENRE'] ?></td>
              <td>
                <?php echo $ligne['LIBELLE_GENRE'] ?>
              </td>
              <th><center>
                <a href="?deleteG=<?=$ligne['ID_GENRE']?>" ><i style="color: red;" class="fa fa-trash"></i></a>
              </center></th>
            </tr>
            <?php } ?>
                  </tbody>
                </table>
                <hr>
                <form method="post">
                 <div class="form-group row">
                  <div class="col-sm-4 mb-3 mb-sm-0">
                    <input type="text" class="form-control" id="nom_genre" name="nom_genre" placeholder="GENRE">
                  </div>
                  <div class="col-sm-3 mb-2 mb-sm-0">
                  <input type="submit"  class="btn btn-primary btn-user btn-block" name="AjoutGenre" value="AJOUTER">
                  </div>
                   <div class="col-sm-5 mb-3 mb-sm-0">
                  <h5  class="btn btn btn-user btn-block">

                        <?php 
                            if (isset($successG)) 
                            {
                            echo'<div class="text text-success">'.$successG."</div>"   ;
                            }
                            if (isset($erreurG)) 
                            {
                              echo'<div class="text text-danger">'.$erreurG."</div>"   ;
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