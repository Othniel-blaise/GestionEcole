<?php include('includes/header.php') ?>
 <section id="main-content">
      <section class="wrapper">
        
        <!-- INLINE FORM ELELEMNTS -->
        <div class="row mt">
          <div class="col-lg-12">
            <div class="content-panel">
            <h1>LISTE DES CLASSES</h1>
            <table id="dtBasicExample" class="table table-hover right-divider hidden-sm hidden-xs">
                <hr>
                <thead>
                  <tr>
                  <th>N°</th>
                    <th>Section</th>
                    <th>Montant Scolarite</th>
                    <th>Annexe & Inscription </th>
                    <th>Modifier</th>
                  </tr>
                </thead>
                <tbody>
                <?php
            foreach($resultats as $ligne) {
          ?>
            <tr >
              <td><?= $ligne['ID_SECTION'] ?></td>
              <td><?= $ligne['LIBELLE_SECTION'] ?></td>
              <td><?= $ligne['SCOLARITE']?></td>
              <td><?= $ligne['ANNEXE']?></td>
              <td style="text-align:center;">
               <a  href="modif-section?ID_SECTION=<?=$ligne['ID_SECTION']?>" ><i style="color: blue;" class="fa fa-edit"></i></a>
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