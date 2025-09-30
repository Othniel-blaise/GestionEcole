<?php include('includes/header.php') ?>
 <section id="main-content">
      <section class="wrapper">
      
        <!-- INLINE FORM ELELEMNTS -->
        <div class="row mt">
          <div class="col-lg-12">
            <div class="form-panel">
            <h1>VERIFICATION PAR ANNEE SCOLAIRE</h1>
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
                <div class="col-sm-3 mb-3 mb-sm-0">
                   
                     <select class="form-control" id="annee" name="annee" palceholder="">
                     <option value="">CHOISISSEZ L'ANNEE SCOLAIRE</option>
                       <?php foreach ($ID_ANNEE as $key => $annee): ?>
                            <option value="<?=$annee['ID_ANNEE_SCOLARITE']?>"><?=$annee['LIBELLE_ANNEE_SCOLAIRE']?></option>
                     <?php endforeach ?>
                     </select>   
                  </div>
                  <div class="col-sm-3 mb-3 mb-sm-0">
                          
                     <select class="form-control" id="id_section" name="id_section" palceholder="">
                            <option value="">Choisissez La Section</option>
                       <?php foreach ($ID_SECTION as $key => $section): ?>
                            <option value="<?=$section['ID_SECTION']?>"><?=$section['LIBELLE_SECTION']?></option>
                     <?php endforeach ?>
                     </select>   
                  </div>
                  <div class="col-sm-3 mb-3 mb-sm-0">
                            
                     <select class="form-control" id="id_versement" name="id_versement" palceholder="">
                             <option value="">Choisissez Le Type de Versement</option>
                             <option value="10">Fournitures Scolaires</option>
                             <option value="11">Droit D'examen</option>
                       <?php foreach ($ID_VERSEMENT as $key => $versement): ?>
                            <option value="<?=$versement['ID_VERSEMENT']?>"><?=$versement['LIBELLE_TYPE_VERSEMENT']?></option>
                     <?php endforeach ?>
                     </select>   
                  </div>
                  
                  <div class="col-sm-3">
                    <input type="submit" name="verifier" id="verifier" class="btn btn-theme" value="VERIFIER">
                  </div>
                </div>
               <div>
              </form>

              <table class="table table-bordered" id="" width="100%" cellspacing="0">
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
            <?php foreach($resul as $ligne) { ?>
            <tr>
            <td><?= $ligne["NOM"]." ".$ligne['PRENOM'] ?></td>
            <td><?= $ligne['LIBELLE_SECTION'] ?></td>
            <td><?php if ($id_versement != 10 AND $id_versement != 11) {
              echo $ligne['LIBELLE_TYPE_VERSEMENT'];
            } else {
              echo $ligne['LIBELLE_TYPE_EVE'];
            } ?></td>
            <td><?php if ($id_versement != 10 AND $id_versement != 11) {
                echo number_format($ligne['MONTANT_PAIEMENT'],0,'','.')." CFA";
            }else {
                echo number_format($ligne['MONTANT_EVE'],0,'','.')." CFA" ;
            } ?></td>
            <td><?php if ($id_versement != 10 AND $id_versement != 11) {
              echo  date('d-m-Y',strtotime($ligne['DATE_PAIEMENT'] ));
            } else {
             echo date('d-m-Y',strtotime($ligne['DATE_INSCRIPTION'] ));
            } ?></td>
            <td><?= $ligne['LIBELLE_ANNEE_SCOLAIRE'] ?></td> 
            </tr>
            <?php } ?>
        </tbody>
        <h1><?=number_format($total[0]['total'],0,'','.')." CFA" ?></h1>
      </table>
            </div>
          </div>
          <!-- /col-lg-12 -->
        </div>
                      
      </section>
      <!-- /wrapper -->
    </section>

<?php include('includes/footer.php') ?>