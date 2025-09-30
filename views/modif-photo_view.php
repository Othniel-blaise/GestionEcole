<?php include('includes/header.php') ?>
 <section id="main-content">
      <section class="wrapper">
        
        <!-- INLINE FORM ELELEMNTS -->
        <div class="row mt">
          <div class="col-lg-12">
            <div class="form-panel">
               <form class="user" method="post" enctype="multipart/form-data">
                <h2>Modification Photo de Profil</h2>
                <div class="form-group row">
                <div class="col-sm-4">
                    <label for=" "> Nom et Prenom <span style="color: red"></span></label>
                    <input type="text" disabled class="form-control " id="" name=""placeholder="" value="<?=$eleve->NOM." ".$eleve->PRENOM ?>">
                  </div>
                  <div class="col-sm-4">
                    <label for="avatar ">Choisissez la Photo <span style="color: red">*</span></label>
                    <input type="file" class="form-control " id="avatar" name="avatar"placeholder="" value="<?php if(isset($NUM_DACPH)) { echo $NUM_DACPH; }?>">
                  </div>
                </div>
               <div>
                <button type="submit" name="modifyPhoto" id="modifyPhoto" class="btn btn-theme">Modifier </button>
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