<?php include('includes/header.php') ?>
 <section id="main-content">
      <section class="wrapper">
        
        <!-- INLINE FORM ELELEMNTS -->
        <div class="row mt">
          <div class="col-lg-12">
            <div class="form-panel">
              <h4 class="mb"><i class="fa fa-angle-right"></i> MODIFICATION DES INFORMATIONS SUR UN PERE</h4>
               <form class="user" method="post" enctype="multipart/form-data">

                <div class="form-group row">
                  <div class="col-sm-6 mb-3 mb-sm-0">
                    <label for="per_nom">Nom<span style="color: red">*</span> </label>
                    <input type="text" class="form-control" id="per_nom" name="per_nom" value="<?=$pere->PER_NOM ?>">
                  </div>
                  <div class="col-sm-6 mb-3 mb-sm-0">
                    <label for="per_prenom">Prénom<span style="color: red">*</span></label>
                    <input type="text" class="form-control" id="per_prenom" name="per_prenom" placeholder="" value="<?=$pere->PER_PRENOM ?>">
                  </div>
                 
                </div>
                 <div class="form-group row">
                 
                  <div class="col-sm-6">
                    <label for="per_nationalite">Nationalité </label>
                    <input type="text" class="form-control " id="per_nationalite" name="per_nationalite"placeholder="" value="<?=$pere->PER_NATIONALITE ?>">
                  </div>
                  <div class="col-sm-6 mb-3 mb-sm-0">
                    <label for="per_residence">Lieu de Résidence<span style="color: red">*</span></label>
                    <input type="text" class="form-control" id="per_residence" name="per_residence" placeholder="" value="<?=$pere->PER_RESIDENCE ?>">
                  </div>
                   
                </div>
                <div class="form-group row">
                 
                  <div class="col-sm-6 mb-3 mb-sm-0">
                    <label for="per_contact">Contact Téléphonique<span style="color: red">*</span></label>
                    <input type="text" class="form-control" id="per_contact" name="per_contact" placeholder="" value="<?=$pere->PER_CONTACT ?>">
                  </div>
                  <div class="col-sm-6">
                    <label for="per_profession">Profession</label>
                    <input type="text" class="form-control " id="per_profession" name="per_profession"placeholder="" value="<?=$pere->PER_PROFESSION?>">
                  </div>
                   
                </div>
              
               <div >
                <button type="submit" name="modifPere" id="modifPere" class="btn btn-theme">Modifier </button>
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