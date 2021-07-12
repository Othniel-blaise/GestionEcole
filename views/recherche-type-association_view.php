<?php

include('includes/header.php');
 ?>

<div class="container-fluid">

          <!-- DataTales Example -->
          <div class="card shadow mb-4">
            <div class="card-header py-3">
              <h6 class="m-0 font-weight-bold text-primary">RECHERCHE PAR LOCALITE</h6>
            </div>
            <div class="card-body">
              <div class="table-responsive">
              <form method="post">
                 <div class="form-group row">
                 <div class="col-sm-4">
                 <select class="form-control" id="id_fonction" name="id_fonction" palceholder="Fonction">
                      <option value="">Choisissez le type d'association</option>
                     <?php foreach ($listeDesTypeAssociation as $key => $type): ?>
                            <option value="<?=$type['CODE_TYPE_ASSOCIATION']?>"><?=$type['LIBELLE_TYPE_ASSOCIATION']?></option>
                     <?php endforeach ?>
                
                  </select>
                  </div>
                  <div class="col-sm-3 mb-2 mb-sm-0">
                  <input type="submit"  class="btn btn-primary btn-user btn-block" name="AjoutRole" value="RECHERCHER">
                  </div>
                   <div class="col-sm-5 mb-3 mb-sm-0">
                  </div>
            </div>
            </form>
                <table class="table table-bordered" id="" width="100%" cellspacing="0">
                  <thead>
                    <tr>
                      <th>STRUCTURE</th>
                      <th>LIBELLE</th>
                      <th>ACTION</th>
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

              </div>
            </div>
          </div>

        </div>

     <?php include('includes/footer.php')?>