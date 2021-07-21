<?php

include('includes/header.php');
 ?>

        <!-- Begin Page Content -->
        <div class="container-fluid">

          <!-- Page Heading -->
          <h1 class="h3 mb-2 text-gray-800">LA TABLE DES MEMBRES DU BUREAU EXECUTIF</h1>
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
                      <th>Poste</th>
                      <th>Nom</th>
                      <th>Prénom</th>
                      <th>Contact</th>
                      <th>Email</th>
                    </tr>
                  </thead>
                  <tfoot>
                    <tr>
                    <th>Structure</th>
                      <th>Poste</th>
                      <th>Nom</th>
                      <th>Prénom</th>
                      <th>Contact</th>
                      <th>Email</th>
                    </tr>
                  </tfoot>
                  <tbody>
                   <?php
            foreach($resultats as $ligne) {
          ?>
            <tr >
              <td><?= $ligne['NOM_ASSOCIATION'] ?></td>
              <td><?= $ligne['LIBELLE_POSTE'] ?></td>
              <td><?= $ligne['NOM_MEMBRE'] ?></td>
              <td><?= $ligne['PRENOM_MEMBRE'] ?></td> 
              <td><?= $ligne['CONTACT_MEMBRE'] ?></td> 
              <td><?= $ligne['EMAIL'] ?></td>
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