<?php include('includes/header.php') ?>
 <section id="main-content">
      <section class="wrapper">
        
        <!-- INLINE FORM ELELEMNTS -->
        <div class="row mt">
          <div class="col-lg-12">
            <div class="form-panel">
            <h1>AJOUT D'UNE SECTION</h1>
               <form class="user" method="post" enctype="multipart/form-data">
                <div class="form-group row">
                  <div class="col-sm-6 mb-3 mb-sm-0">
                    <label for="lib_section">Nom De la Section <span style="color: red">*</span> </label>
                    <input type="text" class="form-control" id="lib_section" name="lib_section" value="<?php if(isset($NOM_ASSOCIATION)) { echo $NOM_ASSOCIATION; }?>">
                  </div>
                  
                  <div class="col-sm-6">
                    <label for="scolarite">Montant Scolarité</label>
                    <input type="number" class="form-control " id="scolarite" name="scolarite"placeholder="" value="<?php if(isset($NUM_DACPH)) { echo $NUM_DACPH; }?>">
                  </div>
                </div>
                <div class="form-group row">
                  <div class="col-sm-4 mb-3 mb-sm-0">
                    <label for="nom_ensei">Nom de L'enseignante<span style="color: red">*</span> </label>
                    <input type="text" class="form-control" id="nom_ensei" name="nom_ensei" value="<?php if(isset($NOM_ASSOCIATION)) { echo $NOM_ASSOCIATION; }?>">
                  </div>
                  <div class="col-sm-4 mb-3 mb-sm-0">
                    <label for="prenom_ensei">Prénom de L'enseignante<span style="color: red">*</span></label>
                    <input type="text" class="form-control" id="prenom_ensei" name="prenom_ensei" placeholder="" value="<?php if(isset($DATE_CREATION)) { echo $DATE_CREATION; }?>">
                  </div>
                  <div class="col-sm-4">
                    <label for="numero_ensei">Numéro de L'enseignante</label>
                    <input type="tel" class="form-control " id="numero_ensei" name="numero_ensei"placeholder="" value="<?php if(isset($NUM_DACPH)) { echo $NUM_DACPH; }?>">
                  </div>
                </div>
               <div>
                <button type="submit" name="ajoutSection" id="ajoutSection" class="btn btn-theme">Envoyer </button>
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