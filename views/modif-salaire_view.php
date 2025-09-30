<?php include('includes/header.php') ?>
 <section id="main-content">
      <section class="wrapper">
        
        <!-- INLINE FORM ELELEMNTS -->
        <div class="row mt">
          <div class="col-lg-12">
            <div class="form-panel">
            <h1>MODIFICATION DES INFORMATIONS SUR UN SALAIRE</h1>
               <form class="user" method="post" enctype="multipart/form-data">
                <div class="form-group row">
                  <div class="col-sm-4 mb-3 mb-sm-0">
                
                     <label for="date_s"><h4>Date Paiement</h4></label>
                    <input type="date" class="form-control" name="date_s" id="date_s" value="<?=$ID_SALAIRE->DATE_SALAIRE ?>">
                            
                  </div>
                  <div class="col-sm-4 mb-3 mb-sm-0">
                  <label for="caresse"><h4>Mois</h4></label>
                                        
                    <select class="form-control" id="mois" name="mois" palceholder="">
                    <option value="">----------------------</option>
                    <?php foreach ($ID_MOIS as $key => $mois): ?>
                    <option <?= ($ID_SALAIRE->ID_MOIS == $mois['ID_MOIS'] ) ? 'selected':'' ?> value="<?=$mois['ID_MOIS']?>"><?=$mois['LIBELLE_MOIS']?></option>
                    <?php endforeach ?>
                    </select>
                  </div>
                  <div class="col-sm-4">
                  <label for="montant_s"><h4>Montant Salaire</h4></label>
                    <input type="number"  class="form-control" name="montant_s" id="montant_s" value="<?=$ID_SALAIRE->MONTANT_SALAIRE ?>" >
                  </div>
                </div>
                <div class="form-group row">
                  <div class="col-sm-4 mb-3 mb-sm-0">
                  <label for="deduction"><h3>Déduction du Montant</h3></label>
                    <input type="number" class="form-control" min="0" name="deduction" palceholder="0" id="deduction" value="<?=$ID_SALAIRE->DEDUCTION_SALAIRE ?>" >
                  </div>
                  <div class="col-sm-8 mb-3 mb-sm-0">
                  <label for="lib_dedu"><h3>Libelle</h3></label>
                    <input type="text" class="form-control" min="0" name="lib_dedu" palceholder="0" id="lib_dedu" value="<?=$ID_SALAIRE->LIBELLE_DEDUCTION ?>" >
                  </div>
                </div>
               <div>
                <button type="submit" name="modifSalaire" id="modifSalaire" class="btn btn-theme">Modifier </button>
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