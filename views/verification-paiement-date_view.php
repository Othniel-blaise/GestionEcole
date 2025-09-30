<?php include('includes/header.php') ?>
 <section id="main-content">
      <section class="wrapper">
        
        <!-- INLINE FORM ELELEMNTS -->
        <div class="row mt">
          <div class="col-lg-12">
            <div class="form-panel">
            <h1>VERIFICATION PAR DATE</h1>
               <form class="user" method="post" enctype="multipart/form-data">
               
                <div class="form-group row">
                  <div class="col-sm-2 mb-3 mb-sm-0">
                    <label for="date_debut">Début de La Date <span style="color: red">*</span></label>
                    <input type="date" class="form-control" id="date_debut" name="date_debut" placeholder="" value="<?php if(isset($DATE_CREATION)) { echo $DATE_CREATION; }?>">
                  </div>
                  <div class="col-sm-2">
                    <label for="date_fin ">Fin de La Date <span style="color: red">*</span></label>
                    <input type="date" class="form-control " id="date_fin" name="date_fin"placeholder="" value="<?php if(isset($NUM_DACPH)) { echo $NUM_DACPH; }?>">
                  </div>
                  <div class="col-sm-2 mb-3 mb-sm-0">
                    <label for="id_section">Section <span style="color: red">*</span></label>
                     <select class="form-control" id="id_section" name="id_section" palceholder="">
                       <?php foreach ($ID_SECTION as $key => $section): ?>
                            <option value="<?=$section['ID_SECTION']?>"><?=$section['LIBELLE_SECTION']?></option>
                     <?php endforeach ?>
                     </select>   
                  </div>
                  <div class="col-sm-3 mb-3 mb-sm-0">
                    <label for="id_versement">Versement <span style="color: red">*</span></label>
                     <select class="form-control" id="id_versement" name="id_versement" palceholder="">
                       <?php foreach ($ID_VERSEMENT as $key => $versement): ?>
                            <option value="<?=$versement['ID_VERSEMENT']?>"><?=$versement['LIBELLE_TYPE_VERSEMENT']?></option>
                     <?php endforeach ?>
                     </select>   
                  </div>

                  <div class="col-sm-2">
                  <label for=""> </label>
                  <input type="submit"  class="btn btn-theme btn-user btn-block" name="verifier" value="VERIFIER">
                  </div>  


                </div>
           
              </form>

      <table id="dtBasicExample" class="table table-hover right-divider hidden-sm hidden-xs">
        <thead>
        <tr>
        <th>Nom & Prénom</th>
          <th>Section</th>
          <th>Versement</th>
          <th>Montant</th>
          <th>Date Paiement</th>
          <th>Année Scolaire</th>
        </tr>
        </thead>
        <tbody>
          <?php if ($size) : ?>
            <?php foreach($resultats as $ligne) { ?>
            <tr>
            <td><?= $ligne['NOM']." ".$ligne['PRENOM'] ?></td>
            <td><?= $ligne['LIBELLE_SECTION'] ?></td>
            <td><?= $ligne['LIBELLE_TYPE_VERSEMENT'] ?></td>
            <td><?= number_format($ligne['MONTANT_PAIEMENT'],0,'','.')?></td>
            <td><?= date('d/m/Y',strtotime($ligne['DATE_PAIEMENT']))?></td> 
            <td><?= $ligne['LIBELLE_ANNEE_SCOLAIRE'] ?></td> 
            </tr>
            <?php } ?>
          <?php endif; ?>

          <?php if (!$size) : ?>
            <span style="color: red">*Aucun enregistrement trouvé</span>
          <?php endif; ?>
        </tbody>
      </table>
      <h3><?= number_format($total[0]['total'],0,'','.')." CFA"?></h3>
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