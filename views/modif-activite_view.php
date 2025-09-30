<?php include('includes/header.php') ?>
 <section id="main-content">
      <section class="wrapper">
        
        <!-- INLINE FORM ELELEMNTS -->
        <div class="row mt">
          <div class="col-lg-12">
           
            <div class="form-panel">
            <h1>MODIFICATION D'UN MONTANT</h1>
               <form class="user" method="post" enctype="multipart/form-data">
                <div class="form-group row">
                  <div class="col-sm-4 mb-3 mb-sm-0">
                    <label for="">Nom & Prénoms <span style="color: red"></span></label>
                    <input disabled type="text" class="form-control" id="" name="" placeholder=""  value="<?= $evenement->NOM."  ".$evenement->PRENOM ?>">
                  </div>
                  <div class="col-sm-4">
                    <label for=" ">Ancien Montant <span style="color: red"></span></label>
                    <input type="number" disabled class="form-control " id="" name=""placeholder="" value="<?= $evenement->MONTANT_EVE ?>">
                  </div>

                  <div class="col-sm-4">
                    <label for="montant">Nouveau Montant <span style="color: red">*</span></label>
                    <input type="text" class="form-control " id="montant" name="montant" placeholder="">
                  </div>
                </div>
               <div>
                <button type="submit" name="modifMontant" id="modifMontant" class="btn btn-theme">Envoyer </button>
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