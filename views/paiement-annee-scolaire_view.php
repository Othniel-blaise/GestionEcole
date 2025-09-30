<?php include('includes/header.php') ?>
 <section id="main-content">
      <section class="wrapper">
        
        <!-- INLINE FORM ELELEMNTS -->
        <div class="row mt">
          <div class="col-lg-12">
            <div class="content-panel">
              <h1> LA LISTE DE TOUS LES PAIEMENTS DE L'ANNEE SCOLAIRE <?= scolaire(); ?></h1>
            <table id="dtBasicExample" class="table table-hover right-divider hidden-sm hidden-xs">
                <hr>
                <thead>
                  <tr>
                    <th>Nom & Prénom</th>
                    <th>Sexe</th>
                    <th>Section</th>
                    <th>Versement</th>
                    <th>Montant</th>
                    <th>Date Paiement</th>
                  </tr>
                </thead>
                <tbody>
                <?php
            foreach($resultats as $ligne) {
          ?>
            <tr >
            <td><?= $ligne['NOM']." ".$ligne['PRENOM'] ?></td>
              <td><?= $ligne['SEXE']?></td>
              <td><?= $ligne['LIBELLE_SECTION'] ?></td>
              <td><?= $ligne['LIBELLE_TYPE_VERSEMENT'] ?></td>
              <td><?= number_format($ligne['MONTANT_PAIEMENT'],0,'','.') ?></td>
              <td><?= date('d/m/Y',strtotime($ligne['DATE_PAIEMENT'])) ?></td>
            </tr>
            <?php } ?>
                </tbody>
              </table>
              <h3>Total : <?= $total[0]['total']." CFA"?></h3>
            </div>
          </div>
        </div>
      </section>
      <!-- /wrapper -->
    </section>

<?php include('includes/footer1.php') ?>