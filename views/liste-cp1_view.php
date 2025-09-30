<?php include('includes/header.php') ?>
 <section id="main-content">
      <section class="wrapper">
        
        <!-- INLINE FORM ELELEMNTS -->
        <div class="row mt">
          <div class="col-lg-12">
            <div class="content-panel">
            <h1>LISTE DES ELEVES DE LA CLASSE DE CP1</h1>
            <table id="dtBasicExample" class="table table-hover right-divider hidden-sm hidden-xs">
                <hr>
                <thead>
                  <tr>
                  <th>N°</th>
                    <th>Nom & Prénom</th>
                    <th>Date de Naissance</th>
                    <th>Lieu de Naissance</th>
                    <th>Sexe</th>
                    <th>Classe</th>
                    <th>Dernière Année Scolaire</th>
                  </tr>
                </thead>
                <tbody>
                <?php
                $i=1;
            foreach($resultats as $ligne) {
          ?>
            <tr ><a  href="profil-eleve?ID_ELEVE=<?=$ligne['ID_ELEVE']?>" >
            <td><?= $i++ ?></td>
            <td><?= $ligne['NOM']." ".$ligne['PRENOM'] ?></td>
              <td><?=  date('d/m/Y',strtotime($ligne['DATE_NAISSANCE'])) ?></td>
              <td><?= $ligne['LIEU_NAISSANCE']?></td>
              <td><?= $ligne['SEXE']?></td>
              <td><?= $ligne['LIBELLE_SECTION'] ?></td>
              <td><?= $ligne['LIBELLE_ANNEE_SCOLAIRE'] ?></td>
           </a></tr>
            <?php } ?>
                </tbody>
              </table>
              
                  <a  href="pdf-cp1" target="_blank" style="margin-left: 35px; margin-bottom:35px;" type="submit" name="modifEcole" id="modifEcole" class="btn btn-success btn-sm"><i class="fa fa-print"></i> Imprimer </a>
                  
          </div>
            </div>
            
        </div>
        
                  
                  
      </section>
      
      <!-- /wrapper -->
    </section>

<?php include('includes/footer1.php') ?>