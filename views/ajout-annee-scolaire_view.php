<?php include('includes/header.php') ?>
 <section id="main-content">
      <section class="wrapper">
        
        <!-- INLINE FORM ELELEMNTS -->
        <div class="row mt">
          <div class="col-lg-12">
           
            <div class="form-panel">
            <h1>AJOUT D'UNE NOUVELLE ANNEE SCOLAIRE</h1>
               <form class="user" method="post" enctype="multipart/form-data">
                <h2>Inserez que les années</h2>
                <div class="form-group row">
                  <div class="col-sm-4 mb-3 mb-sm-0">
                    <label for="date_debut">Début de L'année <span style="color: red">*</span></label>
                    <input type="number" class="form-control" id="date_debut" name="date_debut" placeholder="" min="2020"  value="<?php if(isset($DATE_CREATION)) { echo $DATE_CREATION; }?>">
                  </div>
                  <div class="col-sm-4">
                    <label for="date_fin ">Fin de L'année <span style="color: red">*</span></label>
                    <input type="number" class="form-control " id="date_fin" name="date_fin"placeholder="" min="2020" value="<?php if(isset($NUM_DACPH)) { echo $NUM_DACPH; }?>">
                  </div>
                </div>
               <div>
                <button type="submit" name="ajoutAnnee" id="ajoutAnnee" class="btn btn-theme">Envoyer </button>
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