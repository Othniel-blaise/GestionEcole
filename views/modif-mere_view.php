<?php include('includes/header.php') ?>
 <section id="main-content">
      <section class="wrapper">
        
        <!-- INLINE FORM ELELEMNTS -->
        <div class="row mt">
          <div class="col-lg-12">
            <div class="form-panel">
              <h4 class="mb"><i class="fa fa-angle-right"></i> MODIFICATION DES INFORMATIONS SUR LA MERE</h4>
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
                  <div class="col-sm-6 mb-3 mb-sm-0">
                    <label for="mer_nom">Nom<span style="color: red">*</span> </label>
                    <input type="text" class="form-control" id="mer_nom" name="mer_nom" value="<?=$mere->MER_NOM ?>">
                  </div>
                  <div class="col-sm-6 mb-3 mb-sm-0">
                    <label for="mer_prenom">Prénom<span style="color: red">*</span></label>
                    <input type="text" class="form-control" id="mer_prenom" name="mer_prenom" placeholder="" value="<?=$mere->MER_PRENOM ?>">
                  </div>
                   
                </div>
                 <div class="form-group row">
              
                  <div class="col-sm-6">
                    <label for="mer_nationalite">Nationalité </label>
                    <input type="text" class="form-control " id="mer_nationalite" name="mer_nationalite"placeholder="" value="<?=$mere->MER_NATIONALITE ?>">
                  </div>
                  <div class="col-sm-6 mb-3 mb-sm-0">
                    <label for="mer_residence">Lieu de Résidence<span style="color: red">*</span></label>
                    <input type="text" class="form-control" id="mer_residence" name="mer_residence" placeholder="" value="<?=$mere->MER_RESIDENCE ?>">
                  </div>
                </div>
                <div class="form-group row">
                  <div class="col-sm-6 mb-3 mb-sm-0">
                    <label for="mer_contact">Contact Téléphonique<span style="color: red">*</span></label>
                    <input type="text" class="form-control" id="mer_contact" name="mer_contact" placeholder="" value="<?=$mere->MER_CONTACT ?>">
                  </div>
                  <div class="col-sm-6">
                    <label for="mer_profession">Profession</label>
                    <input type="text" class="form-control " id="mer_profession" name="mer_profession"placeholder="" value="<?=$mere->MER_PROFESSION ?>">
                  </div>
                   
                </div>
               
               <div >
                <button type="submit" name="ajoutMere" id="ajoutCompte" class="btn btn-theme">Envoyer </button>
              </div>
              </form>
            </div>
          </div>
          <!-- /col-lg-12 -->
        </div>
                      
      </section>
      <!-- /wrapper -->
    </section>

<?php include('includes/footer.php') ?>