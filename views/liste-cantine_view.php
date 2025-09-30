<?php include('includes/header.php') ?>
 <section id="main-content">
      <section class="wrapper">
        
        <!-- INLINE FORM ELELEMNTS -->
        <div class="row mt">
          <div class="col-lg-12">
            <div class="content-panel">
            <h1>CANTINES</h1>
            <table id="dtBasicExample" class="table table-hover right-divider hidden-sm hidden-xs">
            <h3><?=$total[0]['total']." CFA" ?></h3>
                <hr>
                <thead>
                  <tr>
                  <th>N°</th>
                    <th>Nom & Prénom</th>
                    <th>Classe</th>
                    <th>Mois</th>
                    <th>Date</th>
                    <th>Montant</th>
                    
                  </tr>
                </thead>
                <tbody>
                <?php
                $i=1;
            foreach($resultats as $ligne) {
          ?>
            <tr >
            <td ><?= $i++ ?></td>
              <td><?= $ligne['NOM']." ".$ligne['PRENOM'] ?></td>
              <td><?= $ligne['LIBELLE_SECTION']?></td>
              <td><?= $ligne['LIBELLE_MOIS']?></td>
              <td><?= date('d/m/Y',strtotime($ligne['DATE_CANTINE'])) ?></td>
              <td><?= $ligne['MONTANT_CANTINE']?></td>
              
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