<?php

include('includes/header.php');
 ?>

        <!-- Begin Page Content -->
        <div class="container-fluid">

          <!-- Page Heading -->
          <h1 class="h3 mb-2 text-gray-800">LA TABLE DES ASSOCIATIONS : DOMAINES </h1>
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
                      <th>Domaine</th>
                      <th>Adherent</th>
                      <th>Activité</th>
                      <th>Num Dacph</th>
                    </tr>
                  </thead>
                  <tfoot>
                    <tr>
                    <th>Structure</th>
                      <th>Domaine</th>
                      <th>Adherent</th>
                      <th>Activité</th>
                      <th>Num Dacph</th>
                    </tr>
                  </tfoot>
                  <tbody>
                   <?php
            foreach($resultats as $ligne) {
          ?>
            <tr >
              <td><?= $ligne['nom'] ?></td>
              <td><?= $ligne['lib_domaine'] ?></td>
              <td><?= $ligne['adherent'] ?></td>
              <td><?= $ligne['activite'] ?></td> 
              <td><?= $ligne['dacph'] ?></td> 
              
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