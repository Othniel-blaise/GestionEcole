<?php include('includes/header.php') ?>
 <section id="main-content">
      <section class="wrapper">
        
        <!-- INLINE FORM ELELEMNTS -->
        <div class="row mt">
          <div class="col-lg-12">
            <div class="form-panel">
            <h1>AUTRES VERSEMENTS DE L'ANNEE <?php echo scolaire() ?></h1>
               <form class="user" method="post" enctype="multipart/form-data">
               
                <div class="form-group row">
                
                <div class="col-sm-4 mb-3 mb-sm-0">
                  <label for="evenement">Choix <span style="color: red">*</span></label>
                     <select class="form-control" id="evenement" name="evenement" palceholder="">
                     <option value="">---Choisissez---</option>
                       <?php foreach ($ID_EVENEMENT as $key => $versement): ?>
                            <option value="<?=$versement['ID_TYPE_EVE']?>"><?=$versement['LIBELLE_TYPE_EVE']?></option>
                     <?php endforeach ?>
                     </select>   
                  </div>
                  <div class="col-sm-4 mb-3 mb-sm-0">
                    <label for="id_section">Classe <span style="color: red">*</span></label>
                     <select class="form-control" id="id_section" name="id_section" palceholder="">
                      <option value="">---Choisissez---</option>
                       <?php foreach ($ID_SECTION as $key => $section): ?>
                            <option value="<?=$section['ID_SECTION']?>"><?=$section['LIBELLE_SECTION']?></option>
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
        <thead>
        <tr>
        <th>Nom & Prénom</th>
          <th>Classe</th>
          <th>Prestation</th>
          <th>Montant</th>
          <th>Date Paiement</th>
          <th>Année Scolaire</th>
          <th></th>
        </tr>
        </thead>
        <tbody>
          <?php if ($size) : ?>
            <?php foreach($resultats as $ligne) { ?>
            <tr>
            <td><?= $ligne['NOM']." ".$ligne['PRENOM'] ?></td>
            <td><?= $ligne['LIBELLE_SECTION'] ?></td>
            <td><?= $ligne['LIBELLE_TYPE_EVE'] ?></td>
            <td><?= $ligne['MONTANT_EVE']." CFA"?></td>
            <td><?= $ligne['DATE_INSCRIPTION'] ?></td> 
            <td><?= $ligne['LIBELLE_ANNEE_SCOLAIRE'] ?></td> 
            <td style= "text-align: center; vertical-align: middle; ">

               <a  href="?ID_EVE=<?=$ligne['ID_EVE']?>" ><i style="color: red;" class="fa fa-trash"></i></a>------
               
		<a  href="modif-activite?ID_EVE=<?= $ligne['ID_EVE']?>&ID_ELEVE_DELETE=<?=$ligne['ID_ELEVE']?>" ><i style="color: blue;" class="fa fa-edit"></i></a>

            </td>
            </tr>
            <?php } ?>
          <?php endif; ?>

          <?php if (!$size) : ?>
            <span style="color: red">*Aucun enregistrement trouvé</span>
          <?php endif; ?>
        </tbody>
      </table>
      <h3><?= $total[0]['total']." CFA"?></h3>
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