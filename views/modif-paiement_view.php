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
                    <label for="versement">Type de Versement <span style="color: red">*</span></label>
                     <select class="form-control" id="versement" name="versement" palceholder="">
                       <?php foreach ($ID_VERSEMENT as $key => $versement): ?>
                            <option <?= ($versement['ID_VERSEMENT']==$ID_PAIEMENT->ID_VERSEMENT) ? 'selected':'' ?> value="<?=$versement['ID_VERSEMENT']?>"><?=$versement['LIBELLE_TYPE_VERSEMENT']?></option>
                     <?php endforeach ?>
                     </select>   
                  </div>
                  <div class="col-sm-4 mb-3 mb-sm-0">
                    <label for="date_paiement">Date de Paiement<span style="color: red">*</span></label>
                    <input type="date" class="form-control" id="date_paiement" name="date_paiement" placeholder="" value="<?=$ID_PAIEMENT->DATE_PAIEMENT ?>">
                  </div>
                  <div class="col-sm-4">
                    <label for="nouveau_montant ">Nouveau Montant<span style="color: red">*</span></label>
                    <input type="text" class="form-control " id="nouveau_montant" name="nouveau_montant"placeholder="" value="<?=$ID_PAIEMENT->MONTANT_PAIEMENT ?>">
                  </div>
                </div>
               <div>
                <button type="submit" name="modifyPaiement" id="modifyPaiement" class="btn btn-theme">Modifier </button>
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