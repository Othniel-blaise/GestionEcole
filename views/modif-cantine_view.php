<?php include('includes/header.php') ?>
 <section id="main-content">
      <section class="wrapper">
        
        <!-- INLINE FORM ELELEMNTS -->
        <div class="row mt">
          <div class="col-lg-12">
            <div class="form-panel">
               <form class="user" method="post" enctype="multipart/form-data">
                <h2>Modification d'un montant</h2>
                <div class="form-group row">

                  <div class="col-sm-4 mb-3 mb-sm-0">
                  <label for="mois">Mois <span style="color: red">*</span></label>
                  
                     <select class="form-control" id="mois" name="mois" palceholder="">
                     <option value="">----------------------</option>
                       <?php foreach ($ID_MOIS as $key => $mois): ?>
                            <option <?= ($mois['ID_MOIS']==$ID_CANTINE->ID_MOIS) ? 'selected':'' ?> value="<?=$mois['ID_MOIS']?>"><?=$mois['LIBELLE_MOIS']?></option>
                     <?php endforeach ?>
                     </select>   
                  </div>
                  <div class="col-sm-4 mb-3 mb-sm-0">
                    <label for="date_cantine">Date de Paiement<span style="color: red">*</span></label>
                    <input type="date" class="form-control" id="date_cantine" name="date_cantine" placeholder="" value="<?=$ID_CANTINE->DATE_CANTINE ?>">
                  </div>
                  <div class="col-sm-4">
                    <label for="nouveau_montant ">Montant<span style="color: red">*</span></label>
                    <input type="text" class="form-control " id="nouveau_montant" name="nouveau_montant"placeholder="" value="<?=$ID_CANTINE->MONTANT_CANTINE ?>">
                  </div>
                </div>
               <div>
                <button type="submit" name="modifyCantine" id="modifyCantine" class="btn btn-theme">Modifier </button>
              </div>
              </form>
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