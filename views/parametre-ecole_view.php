<?php include('includes/header.php') ?>
 <section id="main-content">
      <section class="wrapper">

          <!-- DEBUT -->
          <div class="col-lg-12">
            <div class="row content-panel">
            <h1 style="text-align:center;">PARAMETRE ECOLE</h1>
              <div class="col-md-8 profile-text mt mb ">
    
               <form class="user" method="post" enctype="multipart/form-data">

                <div class="form-group row">
                  <div class="col-sm-6 mb-3 mb-sm-0">
                    <label for="intitule">Intitulé<span style="color: red">*</span> </label>
                    <input type="text" class="form-control" id="intitule" name="intitule" value="<?=$ecole->GROUPE_ECOLE ?>">
                  </div>
                  <div class="col-sm-6 mb-3 mb-sm-0">
                    <label for="nom">Nom de L'école<span style="color: red">*</span></label>
                    <input type="text" class="form-control" id="nom" name="nom" placeholder="" value="<?=$ecole->NOM_ECOLE ?>">
                  </div>
                 
                </div>
                 <div class="form-group row">
                 
                  <div class="col-sm-6">
                    <label for="tel">Contact <span style="color: red">*</span></label>
                    <input type="text" class="form-control " id="tel" name="tel"placeholder="" value="<?=$ecole->TEL_ECOLE ?>">
                  </div>
                  <div class="col-sm-6 mb-3 mb-sm-0">
                    <label for="directeur">Directeur<span style="color: red">*</span></label>
                    <input type="text" class="form-control" id="directeur" name="directeur" placeholder="" value="<?=$ecole->DIRECTEUR_ECOLE ?>">
                  </div>
                   
                </div>
                <div class="form-group row">
                 
                  <div class="col-sm-6 mb-3 mb-sm-0">
                    <label for="geo">Situation Géographique<span style="color: red">*</span></label>
                    <textarea type="text" class="form-control"  rows="4" id="geo" name="geo" placeholder="" value="<?=$ecole->GEOGRAPHIQUE_ECOLE ?>"><?=$ecole->GEOGRAPHIQUE_ECOLE ?></textarea>
                  </div>
                  <div class="col-sm-6">
                    <label for="message">Message</label>
                    <textarea type="text" class="form-control " rows="4" id="message" name="message"placeholder="" value="<?=$ecole->MESSAGE_ECOLE ?>"><?=$ecole->MESSAGE_ECOLE ?></textarea>
                  </div>
                  
                  
                </div>
                <div class="form-group row">
                <div class="col-sm-6">
                  <button type="submit" name="modifEcole" id="modifEcole" class="btn btn-success btn-lg">Valider </button>
                  </div>
                </div>
              </div>
              <div class="col-md-4 centered">
                <div class="profile-pic">
                  <p><img style="height: 156;" src="<?=$ecole->LOGO ?>" class="img-circle"></p>
                  
                </div>

                <div >
                    <input type="file" class="form-control" id="logo" name="logo" placeholder="">
              </div>

              </form>
              </div>
              <!-- /col-md-4 -->
              
            </div>
            <!-- /row -->
            
          </div>
          <!-- FIN -->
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