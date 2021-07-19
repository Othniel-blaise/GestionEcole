<?php

include('includes/header.php');
 ?>

        <!-- Begin Page Content -->
        <div class="container-fluid">

          <!-- Page Heading -->
          <h1 class="h3 mb-2 text-gray-800">LA TABLE DES FORMATIONS SUIVIES</h1>
          <!-- DataTales Example -->
          <div class="card shadow mb-4">
            <div class="card-header py-3">
              <h6 class="m-0 font-weight-bold text-primary"></h6>
            </div>
            <div class="card-body">
              <div class="table-responsive">
                <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                  <thead>
                    <tr>
                    <th>Structure</th>
                      <th>Evenement</th>
                      <th>Libelle</th>
                      <th>Type Evenement</th>
                      <th>Date</th>
                    </tr>
                  </thead>
                  <tfoot>
                    <tr>
                      <th>Structure</th>
                      <th>Formation</th>
                      <th>Libelle</th>
                      <th>Type Formation</th>
                      <th>Date</th>
                      
                    </tr>
                  </tfoot>
                  <tbody>
                   <?php
            foreach($resultats as $ligne) {
          ?>
            <tr >
              <td><?= $ligne['NOM_ASSOCIATION'] ?></td>
              <td><?= $ligne['NOM_EVENEMENT'] ?></td>
              <td><?= $ligne['LIBELLE_EVENEMENT'] ?></td>
              <td><?= $ligne['LIBELLE_TYPE_EVENEMENT'] ?></td>
              <td><?= $ligne['DATE_EVENEMENT'] ?></td>
            </tr>
            <?php } ?>
                  </tbody>
                </table>
              </div>
            </div>
          </div>

        </div>
        <!-- /.container-fluid -->

      </div>
      <!-- End of Main Content -->

     <?php include('includes/footer.php')?>