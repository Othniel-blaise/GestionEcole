<?php include('includes/header.php') ?>
 <section id="main-content">
      <section class="wrapper">
        
        <!-- INLINE FORM ELELEMNTS -->
        <div class="row mt">
          <div class="col-lg-12">
          
            <div class="form-panel">
            <h1>AJOUT D'UN NOUVEAU ENSEIGNANT</h1>
              <h4 class="mb"><i class="fa fa-angle-right"></i> INFORMATION SUR L'ENSEIGNANT</h4>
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
                    <label for="ens_nom">Nom<span style="color: red">*</span> </label>
                    <input type="text" class="form-control" id="ens_nom" name="ens_nom" value="">
                  </div>
                  <div class="col-sm-4 mb-3 mb-sm-0">
                    <label for="ens_prenom">Prénom<span style="color: red">*</span></label>
                    <input type="text" class="form-control" id="ens_prenom" name="ens_prenom" placeholder="" value="">
                  </div>
                  <div class="col-sm-4">
                    <label for="mat_ens">Matricule Enseignant<span style="color: red">*</span> </label>
                    <input type="text" class="form-control " id="mat_ens" name="mat_ens"placeholder="" value="">
                  </div>
                </div>
                 <div class="form-group row">
                  <div class="col-sm-3 mb-3 mb-sm-0">
                    <label for="nbre_enf">Nombre d'enfant<span style="color: red">*</span> </label>
                    <input type="text" class="form-control" id="nbre_enf" name="nbre_enf" value="">
                  </div>
                  <div class="col-sm-3 mb-3 mb-sm-0">
                    <label for="num_cnps">Numéro CNPS<span style="color: red">*</span> </label>
                    <input type="text" class="form-control" id="num_cnps" name="num_cnps" value="">
                  </div>
                  <div class="col-sm-3 mb-3 mb-sm-0">
                    <label for="fonction">Fonction <span style="color: red">*</span></label>
                     <select class="form-control" id="fonction" name="fonction" palceholder="">
                       <option value="Instituteur" >Instituteur</option>
                       <option value="Institutrice" >Institutrice</option>
                     </select>   
                  </div>
                  <div class="col-sm-3 mb-3 mb-sm-0">
                      <label for="id_section">Classe<span style="color: red">*</span></label>
                      
                      <select class="form-control" id="el_section" name="el_section" palceholder="">
                      <option value="">Choisissez le Niveau</option>
                        <?php foreach ($ID_SECTION as $key => $section): ?>
                              <option value="<?=$section['LIBELLE_SECTION']?>"><?=$section['LIBELLE_SECTION']?></option>
                      <?php endforeach ?>
                      </select>   
                    </div>
                  
                </div>
                <div class="form-group row">

                <div class="col-sm-4"> 
                    <label for="montant_men">Montant Mensuel<span style="color: red">*</span> </label>
                    <input type="text" class="form-control" id="montant_men" name="montant_men" value="">
                  </div>
                        <div class="col-sm-4"> 
                            <label for="montant_an">Montant Annuel<span style="color: red">*</span> </label>
                            <input type="text" class="form-control" id="montant_an" name="montant_an" value="">
                        </div>
                        
                    
                         
                        <div class="col-sm-4 mb-3 mb-sm-0">
                            <label for="famille">Situation Familiale <span style="color: red">*</span></label>
                            <select class="form-control" id="famille" name="famille" palceholder="">
                            <option value="Mairé(e)" >Mairé(e)</option>
                            <option value="Divorcé(e)" >Divorcé(e)</option>
                            <option value="Pacsé(e)" >Pacsé(e)</option>
                            <option value="Séparé(e)" >Séparé(e)</option>
                            <option value="Séparé(e)" >Célibataire</option>
                            <option value="Veuf/veuve" >Veuf/veuve</option>
                            
                            </select>   
                        </div>
                </div>
                <div class="form-group row">
                  <div class="col-sm-4 mb-3 mb-sm-0">
                    <label for="num_tel">Numéro de Téléphone<span style="color: red">*</span> </label>
                    <input type="text" class="form-control" id="num_tel" name="num_tel" value="">
                  </div>
                 

                <div class="col-sm-4 mb-3 mb-sm-0">
                    <label for="en_photo">Photo de Profil</label>
                    <input type="file" class="form-control" id="en_photo" name="en_photo" placeholder="" value="">
                 </div>
                 <div class="col-sm-4 mb-3 mb-sm-0">
                    <label for="année">Année d'entrée</label>
                    <input type="date" class="form-control" id="année" name="année" placeholder="" value="">
                 </div>
                </div>

                
               <div>
                <button type="submit" name="ajoutEnsei" id="ajoutEnsei" class="btn btn-theme">Envoyer </button>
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