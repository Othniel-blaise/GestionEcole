<?php include('includes/header.php') ?>
 <section id="main-content">
      <section class="wrapper">
        
        <!-- INLINE FORM ELELEMNTS -->
        <div class="row mt">
          <div class="col-lg-12">
            <div class="form-panel">
               <form class="user" method="post" enctype="multipart/form-data">
                <h2>Modification de votre Mot de Passe</h2>
                <div class="form-group row">
                  <div class="col-sm-4 mb-3 mb-sm-0">
                    <label for="ancien_mot_de_passe">Ancien Mon de Passe<span style="color: red">*</span></label>
                    <input type="password" class="form-control" id="ancien_mot_de_passe" name="ancien_mot_de_passe" placeholder="" value="<?php if(isset($DATE_CREATION)) { echo $DATE_CREATION; }?>">
                  </div>
                  <div class="col-sm-4">
                    <label for="nouveau_mot_de_passe ">Nouveau Mon de Passe<span style="color: red">*</span></label>
                    <input type="password" class="form-control " id="nouveau_mot_de_passe" name="nouveau_mot_de_passe"placeholder="" value="<?php if(isset($NUM_DACPH)) { echo $NUM_DACPH; }?>">
                  </div>
                </div>
               <div>
                <button type="submit" name="modifyMdp" id="modifyMdp" class="btn btn-theme">Modifier </button>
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