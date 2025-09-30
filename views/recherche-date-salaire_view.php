<?php include('includes/header.php') ?>
 <section id="main-content">
      <section class="wrapper">
        
        <!-- INLINE FORM ELELEMNTS -->
        <div class="row mt">
          <div class="col-lg-12">
            <div class="form-panel">
            <h1>VERIFICATION PAR DATE SALAIRE</h1>
               <form class="user" method="post" enctype="multipart/form-data">
               
                <div class="form-group row">
                  <div class="col-sm-4 mb-3 mb-sm-0">
                    <label for="date_debut">Début de La Date <span style="color: red">*</span></label>
                    <input type="date" class="form-control" id="date_debut" name="date_debut" placeholder="" value="<?php if(isset($DATE_CREATION)) { echo $DATE_CREATION; }?>">
                  </div>
                  <div class="col-sm-4">
                    <label for="date_fin ">Fin de La Date <span style="color: red">*</span></label>
                    <input type="date" class="form-control " id="date_fin" name="date_fin"placeholder="" value="<?php if(isset($NUM_DACPH)) { echo $NUM_DACPH; }?>">
                  </div>
                  <div class="col-sm-3">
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