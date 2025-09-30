<?php include('includes/header.php') ?>
 <section id="main-content">
      <section class="wrapper">
        
        <!-- INLINE FORM ELELEMNTS -->
        <div class="row mt">
          <div class="col-lg-12">
            <div class="form-panel">
            <h1>MODIFICATION DES INFORMATIONS SUR LA PRIME </h1>
               <form class="user" method="post" enctype="multipart/form-data">
                    <div class="form-group row">

                            <div class="col-sm-4 mb-3 mb-sm-0">
                                <label for="date_p"><h4>Date Prime</h4></label>
                                <input type="date" class="form-control" name="date_p" id="date_p" value="<?=$ID_PRIME->DATE_PRIME ?>">           
                            </div>

                            <div class="col-sm-4 mb-3 mb-sm-0">
                                    <label for="lib_dedu"><h4>Libelle</h4></label>
                                    <input type="text" class="form-control" min="0" name="lib_dedu" palceholder="0" id="lib_dedu" value="<?=$ID_PRIME->INFO ?>" >
                            </div>

                            <div class="col-sm-4">
                                    <label for="montant_p"><h4>Montant Prime</h4></label>
                                    <input type="number"  class="form-control" name="montant_p" id="montant_p" value="<?=$ID_PRIME->MONTANT_PRIME ?>" >
                            </div>

                    </div>
                 
               
                <button type="submit" name="modifPrime" id="modifPrime" class="btn btn-theme">Modifier </button>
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