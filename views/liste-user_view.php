<?php include('includes/header.php') ?>
 <section id="main-content">
      <section class="wrapper">
        
        <!-- INLINE FORM ELELEMNTS -->
        <div class="row mt">
          <div class="col-lg-12">
            <div class="content-panel">
            <table id="dtBasicExample" class="table table-hover right-divider hidden-sm hidden-xs">
                <hr>
                <thead>
                  <tr>
                    <th>Nom & Prénom</th>
                    <th>Login</th>
                    <th>Modifier Le Mot De Passe</th>
                    <th>Supprimer</th>
                  </tr>
                </thead>
                <tbody>
                <?php
            foreach($resultats as $ligne) {
          ?>
            <tr >
            <td><?= $ligne['NOM_USER']." ".$ligne['PRENOM_USER'] ?></td>
              <td><?= $ligne['LOGIN_USER'] ?></td>
            
              <td >
               <a  href="modif-mot-de-passe-admin?id_user=<?= $ligne['ID_USER']?>" ><i style="color: blue;" class="fa fa-edit"></i></a>
              </td>
              <td>
               <a  href="?delete=<?=$ligne['ID_USER']?>" ><i style="color: red;" class="fa fa-trash"></i></a>
              </td>
            </tr>
            <?php } ?>
                </tbody>
              </table>
            </div>
          </div>
        </div>
      </section>
      <!-- /wrapper -->
    </section>

<?php include('includes/footer1.php') ?>