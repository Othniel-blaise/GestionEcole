<?php include('includes/header.php') ?>
 <section id="main-content">
      <section class="wrapper">
        
        <!-- INLINE FORM ELELEMNTS -->
        <div class="row mt">
          <div class="col-lg-12">
            <div class="form-panel">
                <h3>Créer un Compte</h3>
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
                  <div class="col-sm-4 mb-3 mb-sm-0">
                    <label for="NOM_USER">Nom <span style="color: red">*</span> </label>
                    <input type="text" class="form-control" id="NOM_USER" name="NOM_USER" value="<?php if(isset($NOM_ASSOCIATION)) { echo $NOM_ASSOCIATION; }?>">
                  </div>
                  <div class="col-sm-4 mb-3 mb-sm-0">
                    <label for="PRENOM_USER">Prénom<span style="color: red">*</span></label>
                    <input type="Text" class="form-control" id="PRENOM_USER" name="PRENOM_USER" placeholder="" value="<?php if(isset($DATE_CREATION)) { echo $DATE_CREATION; }?>">
                  </div>
                  <div class="col-sm-4">
                    <label for="LOGIN_USER">Login<span style="color: red">*</span></label>
                    <input type="text" class="form-control " id="LOGIN_USER" name="LOGIN_USER"placeholder="" value="<?php if(isset($NUM_DACPH)) { echo $NUM_DACPH; }?>">
                  </div>
                </div>
                <div class="form-group row">
                <div class="col-sm-4 mb-3 mb-sm-0">
                    <label for="ID_ROLE">Rôle <span style="color: red">*</span></label>
                     <select class="form-control" id="ID_ROLE" name="ID_ROLE" palceholder="">
                       <?php foreach ($ROLE as $key => $role): ?>
                            <option value="<?=$role['ID_ROLE']?>"><?=$role['LIBELLE_ROLE']?></option>
                     <?php endforeach ?>
                     </select>   
                  </div>
                  <div class="col-sm-4 mb-3 mb-sm-0">
                    <label for="MDP_USER">Mot de Passe<span style="color: red">*</span></label>
                    <input type="password" class="form-control" id="MDP_USER" name="MDP_USER" placeholder="" value="<?php if(isset($DATE_CREATION)) { echo $DATE_CREATION; }?>">
                  </div>
                  <div class="col-sm-4">
                    <label for="CONFI_MDP">Confirmation Mot de Passe<span style="color: red">*</span></label>
                    <input type="password" class="form-control " id="CONFI_MDP" name="CONFI_MDP" placeholder="" value="<?php if(isset($NUM_DACPH)) { echo $NUM_DACPH; }?>">
                  </div>
                </div>
               <div>
                <button type="submit" name="ajoutUser" id="ajoutUser" class="btn btn-theme">Envoyer </button>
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