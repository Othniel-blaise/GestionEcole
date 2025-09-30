<?php include('includes/header.php') ?>
 <section id="main-content">
      <section class="wrapper">
        
        <!-- INLINE FORM ELELEMNTS -->
        <div class="row mt">
          <div class="col-lg-12">
            <div class="content-panel">
            <h1>LISTE DES ANNEE SCOLAIRE</h1>
            <table class="table table-hover right-divider hidden-sm hidden-xs">
                <hr>
                <thead>
                  <tr>
                    <th>Code</th>
                    <th>Année Scolaire</th>
                  </tr>
                </thead>
                <tbody>
                <?php
            foreach($resultats as $ligne) {
          ?>
            <tr >
            <td><?= $ligne['ID_ANNEE_SCOLARITE']?></td>
              <td><?= $ligne['LIBELLE_ANNEE_SCOLAIRE'] ?></td>
             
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

<?php include('includes/footer.php') ?>