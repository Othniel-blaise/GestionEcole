<?php include('includes/header.php') ?>
 <section id="main-content">
      <section class="wrapper">
        
        <!-- INLINE FORM ELELEMNTS -->
        <div class="row mt">
          <div class="col-lg-12">
            <div class="form-panel">
            <h1>VERIFICATION PAR MOIS SALAIRE</h1>
               <form class="user" method="post" enctype="multipart/form-data">
               
                <div class="form-group row">
                <div class="col-sm-4 mb-3 mb-sm-0">
                    <label for="id_mois">Mois <span style="color: red">*</span></label>
                     <select class="form-control" id="id_mois" name="id_mois" palceholder="">
                     <option value="">--- Choisissez Le Mois ---</option>
                       <?php foreach ($ID_MOIS as $key => $mois): ?>
                            <option value="<?=$mois['ID_MOIS']?>"><?=$mois['LIBELLE_MOIS']?></option>
                     <?php endforeach ?>
                     <option value="Tous">Tous</option>
                     </select>   
                  </div>
                  
                  <div class="col-sm-4 mb-3 mb-sm-0">
                    <label for="id_annee">Année Scolaire <span style="color: red">*</span></label>
                     <select class="form-control" id="id_annee" name="id_annee" palceholder="">
                     <option value="">--- Choisissez L'année Scolaire ---</option>
                       <?php foreach ($ID_ANNEE as $key => $annee): ?>
                            <option value="<?=$annee['ID_ANNEE_SCOLARITE']?>"><?=$annee['LIBELLE_ANNEE_SCOLAIRE']?></option>
                     <?php endforeach ?>
                     </select>   
                  </div>

                  <div class="col-sm-4">
                  <label for=""> </label>
                  <input type="submit"  class="btn btn-theme btn-user btn-block" name="verifier" value="VERIFIER">
                  </div>  


                </div>
           
              </form>

      <table id="dtBasicExample" class="table table-hover right-divider hidden-sm hidden-xs">
      <h3> Salaire <?= $total[0]['salaire']." CFA"?> / Déduction <?= $deduction[0]['deduction']." CFA"?></h3>
        <thead>
        <tr>
                    <th>Nom & Prénoms</th>
                    <th>Mois</th>
                    <th>Date </th>
                    <th>Salaire Reçu</th>
                    <th>Déduction</th>
                  </tr>
        </thead>
        <tbody>
          
            <?php foreach($resultats as $ligne) { ?>
                <tr >
              <td><?= $ligne['NOM_ENS']." ".$ligne['PRENOM_ENS'] ?></td>
              <td><?= $ligne['LIBELLE_MOIS']?></td>
              <td><?= date('d/m/Y',strtotime($ligne['DATE_SALAIRE'])) ?></td>
              <td><?= $ligne['MONTANT_SALAIRE']?></td>
              <td><?= $ligne['DEDUCTION_SALAIRE']?></td>
              
            </tr>
            <?php } ?>
         

        </tbody>
      </table>
     
            </div>
          </div>
          <!-- /col-lg-12 -->
        </div>
                      <?php 
             if (isset($erreur)) {
                echo'<div class="alert alert-danger">'.$erreur."</div>"   ;
              }
                           if (isset($success)) {
                echo'<div class="alert alert-success">'.$success."</div>"   ;
              }
           ?>
      </section>
      <!-- /wrapper -->
    </section>

<?php include('includes/footer1.php') ?>