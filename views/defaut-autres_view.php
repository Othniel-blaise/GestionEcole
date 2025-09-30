<?php include('includes/header.php') ?>
 <section id="main-content">
      <section class="wrapper">
        
        <!-- INLINE FORM ELELEMNTS -->
        <div class="row mt">
          <div class="col-lg-12">
            <div class="form-panel">
               <form class="user" method="post" enctype="multipart/form-data">
                <h2>VERIFICATION AUTRES VERSEMENTS</h2>
                <div class="form-group row">
                <div class="col-sm-3 mb-3 mb-sm-0">
                    <label for="id_section">Section <span style="color: red">*</span></label>
                     <select class="form-control" id="id_section" name="id_section" palceholder="">
                     <option value="">Choisissez la Classe</option>
                       <?php foreach ($ID_SECTION as $key => $section): ?>
                            <option value="<?=$section['ID_SECTION']?>"><?=$section['LIBELLE_SECTION']?></option>
                     <?php endforeach ?>
                     </select>   
                  </div>
                  <div class="col-sm-3 mb-3 mb-sm-0">
                    <label for="id_versement">Versement <span style="color: red">*</span></label>
                    
                     <select class="form-control" id="id_versement" name="id_versement" palceholder="">
                     <option value="">Choisissez le type d'evenement</option>
                       <?php foreach ($ID_VERSEMENT as $key => $versement): ?>
                            <option value="<?=$versement['ID_TYPE_EVE']?>"><?=$versement['LIBELLE_TYPE_EVE']?></option>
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
                    <label for="seuil">Montant Seuil <span style="color: red">*</span></label>
                     <input type="text" name="seuil" class="form-control">  
                  </div>
                </div>
               <div>
                <button type="submit" name="defaut" id="defaut" class="btn btn-theme">Verifier </button>
              </div>
              </form>
              <h1>A JOUR</h1>
              <table class="table table-hover ">
                
                <thead>
                  <tr>
                  <th>N°</th>
                  <th>Nom & Prénom</th>
                    <th>Sexe</th>
                    <th>Montant</th>
                    <th>Date de Paiement</th>
                    <th>Section</th>
                    <th>Versement</th>
                  </tr>
                </thead>
                <tbody>
                <?php
                $i=1;
            foreach($ajour as $ligne) {
          ?>
            <tr >
            <td><?= $i++ ?></td>
            <td><?= $ligne['NOM']." ".$ligne['PRENOM'] ?></td>
              <td><?= $ligne['SEXE'] ?></td>
              <td><?= $ligne['MONTANT_EVE'] ?></td>
              <td><?= $ligne['DATE_INSCRIPTION']?></td>
              <td><?= $ligne['LIBELLE_SECTION']?></td>
              <td><?= $ligne['LIBELLE_TYPE_EVE']?></td>
            </tr>
            <?php } ?>
                </tbody>
                <h1><?=$totalajour[0]['total']." CFA" ?></h1>
               
              </table>
              <hr>
              <h1>AVEC RELIQUAT</h1>
              <table class="table table-hover ">
               
                <thead>
                  <tr>
                    <th>N°</th>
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
                $i=1;
            foreach($reliquat as $ligne) {
          ?>
            <tr >
            <td><?= $i++ ?></td>
            <td><?= $ligne['NOM']." ".$ligne['PRENOM'] ?></td>
              <td><?= $ligne['SEXE'] ?></td>
              <td><?= $ligne['PER_NOM']." ".$ligne['PER_PRENOM'] ?></td>
              <td><?= $ligne['PER_CONTACT']?></td>
              <td><?= $ligne['MER_NOM']." ".$ligne['MER_PRENOM'] ?></td>
              <td><?= $ligne['MER_CONTACT']?></td>
              <td><?= $ligne['MONTANT_EVE']?></td>
              <td class="btn btn-sm btn btn-danger vertical-align: middle"><?= $SEUIL - $ligne['MONTANT_EVE']?></td>
            </tr>
            
            <?php } ?>
              
                </tbody>
                <h1><?=$totalreliquat[0]['total']." CFA" ?></h1>
              </table>
              <hr>
              <h1 style="color: green;">Total : <?=$totalreliquat[0]['total']+$totalajour[0]['total']." CFA" ?> </h1>
              <hr>
              <h1>EN RETARD</h1>
              <table class="table table-hover ">
               
                <thead>
                  <tr>
                    <th>N°</th>
                    <th>Nom & Prénom</th>
                    <th>Sexe</th>
                    <th>Père</th>
                    <th>Contact Père</th>
                    <th>Mère</th>
                    <th>Contact Mère</th>
                    
                  </tr>
                </thead>
                <tbody>
                <?php
                $i=1;
            foreach($resultat as $ligne) {
          ?>
            <tr >
            <td><?= $i++ ?></td>
            <td><?= $ligne['NOM']." ".$ligne['PRENOM'] ?></td>
              <td><?= $ligne['SEXE'] ?></td>
              <td><?= $ligne['PER_NOM']." ".$ligne['PER_PRENOM'] ?></td>
              <td><?= $ligne['PER_CONTACT']?></td>
              <td><?= $ligne['MER_NOM']." ".$ligne['MER_PRENOM'] ?></td>
              <td><?= $ligne['MER_CONTACT']?></td>
              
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

<?php include('includes/footer.php') ?>