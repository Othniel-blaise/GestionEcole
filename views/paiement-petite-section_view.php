<?php include('includes/header.php') ?>
 <section id="main-content">
      <section class="wrapper">
        
        <!-- INLINE FORM ELELEMNTS -->
        <div class="row mt">
          <div class="col-lg-12">
            <div class="content-panel">
            <h1 >VERSEMENT PETITE SECTION</h1>
            <table id="dtBasicExample" class="table table-hover right-divider hidden-sm hidden-xs">
                <hr>
                <thead>
                  <tr>
                    <th>Nom & Prénom</th>
                    <th>Date de Naissance</th>
                    <th>Section</th>
                    <th>Sexe</th>
                    <th>Profil</th>
                  </tr>
                </thead>
                <tbody>
                <?php
            foreach($resultats as $ligne) {
          ?>
            <tr >
            <td><?= $ligne['NOM']." ".$ligne['PRENOM'] ?></td>
              <td><?= date('d/m/Y',strtotime($ligne['DATE_NAISSANCE'])) ?></td>
              <td><?= $ligne['LIBELLE_SECTION'] ?></td>
              <td><?= $ligne['SEXE']?></td>
             <td >
               <a  href="profil-eleve?ID_ELEVE=<?=$ligne['ID_ELEVE']?>" ><i style="color: green;" class="fa fa-user"></i></a>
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