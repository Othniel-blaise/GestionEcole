<?php

include('includes/header.php');
 ?>

        <!-- Begin Page Content -->
        <div class="container-fluid">

          <!-- Page Heading -->
          <h1 class="h3 mb-2 text-gray-800">LA TABLE DES UTILISATEURS</h1>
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
                      <th>Nom</th>
                      <th>Prénom</th>
                      <th>Email</th>
                      <th>Contact</th>
                      <th>Pseudo</th>
                      <th>Matricule</th>
                      <th>Rôle</th>
                      <th>Fonction</th>
                      <th>Action</th>
                    </tr>
                  </thead>
                  <tfoot>
                    <tr>
                      <th>Nom</th>
                      <th>Prénom</th>
                      <th>Email</th>
                      <th>Contact</th>
                      <th>Pseudo</th>
                      <th>Matricule</th>
                      <th>Rôle</th>
                      <th>Fonction</th>
                      <th></th>
                    </tr>
                  </tfoot>
                  <tbody>
                   <?php
            foreach($resultats as $ligne) {
          ?>
            <tr >
              <td><?= $ligne['NOM_USER'] ?></td>
              <td><?= $ligne['PRENOM_USER'] ?></td>
              <td><?= $ligne['EMAIL_USER'] ?></td>
              <td><?= $ligne['NUMERO_USER'] ?></td>
              <td><?= $ligne['LOGIN_USER'] ?></td> 
              <td><?= $ligne['MATRICULE_USER'] ?></td> 
              <td><?= $ligne['LIBELLE_ROLE'] ?></td>
              <td><?= $ligne['LIBELLE_FONCTION'] ?></td>
              <th>
                <a href="modification-utilisateur-admin?id_user=<?=$ligne['ID_USER']?>" ><i style="color: green;" class="fa fa-edit"></i></a>
                <a href="forgot-password?id_user=<?=$ligne['ID_USER']?>" ><i style="color: orange;" class="fa fa-key"></i></a>
                <a href="?delete=<?=$ligne['ID_USER']?>" ><i style="color: red;" class="fa fa-trash"></i></a>
                <a href="pdf" ><i style="color: blue;" class="fa fa-print"></i></a>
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