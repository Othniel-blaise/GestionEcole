<?php include('includes/header.php') ?>
 <section id="main-content">
      <section class="wrapper">
        
        <!-- INLINE FORM ELELEMNTS -->
        <div class="row mt">
          <div class="col-lg-12">
            <div class="form-panel">
            <h1>MODIFICATION DES INFORMATIONS SUR UNE SECTION</h1>
               <form class="user" method="post" enctype="multipart/form-data">
                <div class="form-group row">
                  <div class="col-sm-3 mb-3 mb-sm-0">
                    <label for="lib_section">Nom De la Section <span style="color: red">*</span> </label>
                    <input type="text" class="form-control" id="lib_section" name="lib_section" value="<?=$section->LIBELLE_SECTION ?>">
                  </div>
                  
                  <div class="col-sm-3">
                    <label for="scolarite">Montant Scolarité</label>
                    <input type="number" class="form-control " id="scolarite" name="scolarite"placeholder="" value="<?=$section->SCOLARITE ?>">
                  </div>

		            <div class="col-sm-3">
                    <label for="annexe">Annexes & Inscription</label>
                    <input type="number" class="form-control " id="annexe" name="annexe"placeholder="" value="<?=$section->ANNEXE ?>">
                  </div>
                  <div class="col-sm-3">
                    <label for="droit">Droit d'examen (CM2)</label>
                    <input type="number" class="form-control " id="droit" name="droit"placeholder="" value="<?=$section->DROIT_EXAMEN ?>">
                  </div>
                </div>
                <div class="form-group row">
                  <div class="col-sm-3 mb-3 mb-sm-0">
                    <label for="nom_ensei">Nom de L'enseignant(e)<span style="color: red">*</span> </label>
                    <input type="text" class="form-control" id="nom_ensei" name="nom_ensei" value="<?=$section->NOM_ENSEI ?>">
                  </div>
                  <div class="col-sm-4 mb-3 mb-sm-0">
                    <label for="prenom_ensei">Prénom de L'enseignant(e)<span style="color: red">*</span></label>
                    <input type="text" class="form-control" id="prenom_ensei" name="prenom_ensei" placeholder="" value="<?=$section->PRENOM_ENSEI ?>">
                  </div>
                  <div class="col-sm-4">
                    <label for="numero_ensei">Numéro de L'enseignant(e)</label>
                    <input type="tel" class="form-control " id="numero_ensei" name="numero_ensei"placeholder="" value="<?=$section->CONTACT_ENSEI ?>">
                  </div>
                </div>
               <div>
                <button type="submit" name="modifSection" id="modifSection" class="btn btn-theme">Envoyer </button>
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