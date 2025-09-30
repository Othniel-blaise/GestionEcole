<?php include('includes/header.php') ?>
 <section id="main-content">
      <section class="wrapper">
      
        <!-- INLINE FORM ELELEMNTS -->
        <div class="row mt">
          <div class="col-lg-12">
            <div class="form-panel">
            <h1>VERIFICATION </h1>
            <?php 
             if (isset($erreur)) {
                echo'<div class="alert alert-danger">'.$erreur."</div>"   ;
              }
                           if (isset($success)) {
                echo'<div class="alert alert-success">'.$success."</div>"   ;
              }
           ?>
               <form class="user" method="post" enctype="multipart/form-data">
                
                <div class="form-group row">
                <div class="col-sm-4 mb-3 mb-sm-0">
                   
         
                    <input type="text" class="form-control" id="eleve" name="eleve" placeholder="Matricule Ecole De L'élève" value="<?php if(isset($MATRICULE_ECOLE)) { echo $MATRICULE_ECOLE; }?>">  
                </div>
                <div class="col-sm-4 mb-3 mb-sm-0">
                   
                     <select class="form-control" id="annee" name="annee" palceholder="">
                     <option value="">CHOISISSEZ L'ANNEE SCOLAIRE</option>
                       <?php foreach ($ID_ANNEE as $key => $annee): ?>
                            <option value="<?=$annee['ID_ANNEE_SCOLARITE']?>"><?=$annee['LIBELLE_ANNEE_SCOLAIRE']?></option>
                     <?php endforeach ?>
                     </select>   
                  </div>
                  <div class="col-sm-4">
                    <input type="submit" name="verifier" id="verifier" class="btn btn-theme" value="VERIFIER">
                  </div>
                </div>
               <div>
              </form>

              <table class="table table-bordered" id="" width="100%" cellspacing="0">
        <thead>
        <tr>
          <th>Versement</th>
          <th>Montant</th>
          <th>Date Paiement</th>
        </tr>
        </thead>
        <tbody>
            <?php foreach($resul as $ligne) { ?>
            <tr>
            <td><?= $ligne['LIBELLE_TYPE_VERSEMENT'] ?></td>
            <td><?=number_format($ligne['MONTANT_PAIEMENT'],0,'','.')." CFA"?></td>
            <td><?= date('d-m-Y',strtotime($ligne['DATE_PAIEMENT'] ))?></td>
            </tr>
            <?php } ?>
        </tbody>
        <?= "NOM & PRENOMS : ".$ligne["NOM"]." ".$ligne['PRENOM']."  /"."ANNEE SCOLAIRE : ".$ligne["LIBELLE_ANNEE_SCOLAIRE"] ?>
        <h3><?= number_format($total[0]['total'],0,'','.')." CFA"?></h3>
      </table>
            </div>
          </div>
          <!-- /col-lg-12 -->
        </div>
                      
      </section>
      <!-- /wrapper -->
    </section>

<?php include('includes/footer.php') ?>