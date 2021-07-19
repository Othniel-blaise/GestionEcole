<?php

include('includes/header.php');
 ?>

        <!-- Begin Page Content -->
        <div class="container-fluid">

          <!-- Page Heading -->
          <h1 class="h3 mb-2 text-gray-800">LA TABLE DES ASSOCIATIONS</h1>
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
                      <th>Identifiant</th>
                      <th>Structure</th>
                      <th>N°DACPH</th>
                      <th>Recepise</th>
                      <th>Adherents</th>
                      <th>Objectifs</th>
                      <th>Financement</th>
                      <th>Activité</th>
                      <th>Raison Sociale</th>
                      <th>F.I.A</th>
                    </tr>
                  </thead>
                  <tfoot>
                    <tr>
                    <th>Identifiant</th>
                      <th>Structure</th>
                      <th>N°DACPH</th>
                      <th>Recepise</th>
                      <th>Adherents</th>
                      <th>Objectifs</th>
                      <th>Financement</th>
                      <th>Activité</th>
                      <th>Raison Sociale</th>
                      <th>F.I.A</th>
                    </tr>
                  </tfoot>
                  <tbody>
                   <?php
            foreach($resultats as $ligne) {
          ?>
            <tr >
              <td><?= $ligne['CODE_ASSOCIATION'] ?></td>
              <td><?= $ligne['NOM_ASSOCIATION'] ?></td>
              <td><?= $ligne['NUM_DACPH'] ?></td>
              <td><?= $ligne['NUM_RECEPISE'] ?></td>
              <td><?= $ligne['NB_ADHERENT'] ?></td> 
              <td><?= $ligne['OBJECTIF'] ?></td> 
              <td><?= $ligne['FINANCEMENT'] ?></td>
              <td><?= $ligne['ACTIVITE_PHARE'] ?></td>
              <td><?= $ligne['RAISON_SOCIALE'] ?></td>
              <th>
                <a href="pdf?CODE_ASSOCIATION=<?=$ligne['CODE_ASSOCIATION']?>" target=“_blank” ><i style="color: blue;" class="fa fa-print"></i></a>
             </th>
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