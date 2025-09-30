<?php include('includes/header.php') ?>
 <section id="main-content">
      <section class="wrapper">
        
        <!-- INLINE FORM ELELEMNTS -->
        <div class="row mt">
          <div class="col-lg-12">
           
            <div class="form-panel">
            <h1>MODIFICATION D'UNE SALLE </h1>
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
                  <div class="col-sm-4">
                    <label for="salle ">Nom De Salle<span style="color: red">*</span></label>
                    <input type="text" class="form-control " id="salle" name="salle" placeholder="" min="2020" value="<?=$salle->LIBELLE_SALLE ?>">
                  </div>
                  <div class="col-sm-4">
                    <label for="enseignant ">Nom & Prénoms enseignant(e)<span style="color: red">*</span></label>
                    <input type="text" class="form-control " id="enseignant" name="enseignant" placeholder="" min="2020" value="<?=$salle->ENSEIGNANT ?>">
                  </div>
                  <div class="col-sm-4">
                    <label for="contact ">Contact<span style="color: red">*</span></label>
                    <input type="text" class="form-control " id="" name="contact" placeholder="" min="2020" value="<?=$salle->CONTACT ?>">
                  </div>
                </div>
               <div>
                <button type="submit" name="modifSalle" id="ajoutSalle" class="btn btn-theme">Modifier </button>
              </div>
              </form>
            </div>
          </div>
          <!-- /col-lg-12 -->
        </div>
      <!-- /wrapper -->
    </section>

<?php include('includes/footer.php') ?>