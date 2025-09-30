<?php include('includes/header.php') ?>
 <section id="main-content">
      <section class="wrapper">
        
        <!-- INLINE FORM ELELEMNTS -->
        <div class="row mt">
          <div class="col-lg-12">
            <div class="form-panel">
               <form class="user" method="post" enctype="multipart/form-data">
                <h2>VERIFICATION ANNUELLE</h2>
                <div class="form-group row">
                <div class="col-sm-3 mb-3 mb-sm-0">
                    <label for="id_section">Section <span style="color: red">*</span></label>
                     <select class="form-control" id="id_section" name="id_section" palceholder="">
                       <?php foreach ($ID_SECTION as $key => $section): ?>
                            <option value="<?=$section['ID_SECTION']?>"><?=$section['LIBELLE_SECTION']?></option>
                     <?php endforeach ?>
                     </select>   
                  </div>
                  <div class="col-sm-3 mb-3 mb-sm-0">
                    <label for="id_annee">Année Scolaire <span style="color: red">*</span></label>
                     <select class="form-control" id="id_annee" name="id_annee" palceholder="">
                       <?php foreach ($ID_ANNEE as $key => $annee): ?>
                            <option value="<?=$annee['ID_ANNEE_SCOLARITE']?>"><?=$annee['LIBELLE_ANNEE_SCOLAIRE']?></option>
                     <?php endforeach ?>
                     </select>   
                  </div>
                  <div class="col-sm-3 mb-3 mb-sm-0">
                    <label for="seuil">Montant  (Annexe, Inscription & Scolarité)<span style="color: red">*</span></label>
                     <input type="text" name="seuil" class="form-control">  
                  </div>
                </div>
               <div>
                <button type="submit" name="defaut" id="defaut" class="btn btn-theme">Verifier </button>
              </div>
              </form>
              <h1>VERSEMENT</h1>
              <table id="dtBasicExample" class="table table-hover right-divider hidden-sm hidden-xs">
                <hr>
                <thead>
                  <tr>
                    <th>Nom & Prénom</th>
                    <th>Sexe</th>
                    <th>Père</th>
                    <th>Contact Père</th>
                    <th>Mère</th>
                    <th>Contact Mère</th>
                    <th>Montant Payé</th>
                    <th>Montant Restant</th>
                  </tr>
                </thead>
                <tbody>
                <?php
            foreach($resultat as $ligne) {
          ?>
            <tr >
            <td><?= $ligne['NOM']." ".$ligne['PRENOM'] ?></td>
              <td><?= $ligne['SEXE'] ?></td>
              <td><?= $ligne['PER_NOM']." ".$ligne['PER_PRENOM'] ?></td>
              <td><?= $ligne['PER_CONTACT']?></td>
              <td><?= $ligne['MER_NOM']." ".$ligne['MER_PRENOM'] ?></td>
              <td><?= $ligne['MER_CONTACT']?></td>
              <td  class="btn btn-sm btn btn-warning" ><?= $ligne['montant_total']?></td>
              <td style= "text-align: center; vertical-align: middle; "> <?php if ( $SEUIL - $ligne['montant_total']==0) {
              
              echo'<button class="btn btn-sm btn btn-success">'.$SEUIL - $ligne['montant_total']."</button>";
             } else {
           
              echo'<button class="btn btn-sm btn btn-danger">'.$SEUIL - $ligne['montant_total']."</button>";
             }?></td>
            </tr>
            <?php } ?>
                </tbody>
              </table>
              <button class="btn btn-sm btn btn-success"><h1><?=$total[0]['montant_total']." CFA" ?></h1></button>
              <hr>
              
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