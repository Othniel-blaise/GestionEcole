<?php include('includes/header.php') ?>
 <section id="main-content">
      <section class="wrapper">
        
        <!-- INLINE FORM ELELEMNTS -->
        <div class="row mt">
          <div class="col-lg-12">
            <div class="form-panel">
            <h1>ESPACE PERE</h1>
              <div >
                <button  class="btn btn-theme"><a href="liste-pere">LISTE DES PARENTS : PERE</a> </button>
              </div>
              <?php 
             if (isset($erreur)) {
                echo'<div class="alert alert-danger">'.$erreur."</div>"   ;
              }
                           if (isset($success)) {
                echo'<div class="alert alert-success">'.$success."</div>"   ;
              }
           ?>
              <h4 class="mb"><i class="fa fa-angle-right"></i> INFORMATION SUR LE PERE</h4>
               <form class="user" method="post" enctype="multipart/form-data">

                <div class="form-group row">
                  <div class="col-sm-6 mb-3 mb-sm-0">
                    <label for="per_nom">Nom<span style="color: red">*</span> </label>
                    <input type="text" class="form-control" id="per_nom" name="per_nom" value="<?php if(isset($NOM_ASSOCIATION)) { echo $NOM_ASSOCIATION; }?>">
                  </div>
                  <div class="col-sm-6 mb-3 mb-sm-0">
                    <label for="per_prenom">Prénom<span style="color: red">*</span></label>
                    <input type="text" class="form-control" id="per_prenom" name="per_prenom" placeholder="" value="<?php if(isset($DATE_CREATION)) { echo $DATE_CREATION; }?>">
                  </div>
                </div>
                 <div class="form-group row">
                  
                  <div class="col-sm-6">
                    <label for="per_nationalite">Nationalité<span style="color: red">*</span> </label>
                    <input type="text" class="form-control " id="per_nationalite" name="per_nationalite"placeholder="" value="<?php if(isset($NUM_DACPH)) { echo $NUM_DACPH; }?>">
                  </div>
                  <div class="col-sm-6 mb-3 mb-sm-0">
                    <label for="per_residence">Lieu de Résidence<span style="color: red">*</span></label>
                    <input type="text" class="form-control" id="per_residence" name="per_residence" placeholder="" value="<?php if(isset($DATE_CREATION)) { echo $DATE_CREATION; }?>">
                  </div>
                  
                </div>
                <div class="form-group row">
                  
                  <div class="col-sm-6 mb-3 mb-sm-0">
                    <label for="per_contact">Contact Téléphonique<span style="color: red">*</span></label>
                    <input type="text" class="form-control" id="per_contact" name="per_contact" placeholder="" value="<?php if(isset($DATE_CREATION)) { echo $DATE_CREATION; }?>">
                  </div>
                  <div class="col-sm-6">
                    <label for="per_profession">Profession<span style="color: red">*</span></label>
                    <input type="text" class="form-control " id="per_profession" name="per_profession"placeholder="" value="<?php if(isset($NUM_DACPH)) { echo $NUM_DACPH; }?>">
                  </div>
                 
                </div>
               
               <div >
                <button type="submit" name="ajoutPere" id="ajoutPere" class="btn btn-theme">Envoyer </button>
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