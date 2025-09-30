<?php include('includes/header.php') ?>
 <section id="main-content">
      <section class="wrapper">
        
        <!-- INLINE FORM ELELEMNTS -->
        <div class="row mt">
          <div class="col-lg-12">
          
            <div class="form-panel">
            <h1>AJOUT D'UN NOUVEAU ELEVE</h1>
              <h4 class="mb"><i class="fa fa-angle-right"></i> INFORMATION SUR L'ENFANT</h4>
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
                  <div class="col-sm-3 mb-3 mb-sm-0">
                      <label for="id_section">Niveau <span style="color: red">*</span></label>
                      
                      <select class="form-control" id="el_section" name="el_section" palceholder="">
                      <option value="">Choisissez le Niveau</option>
                        <?php foreach ($ID_SECTION as $key => $section): ?>
                              <option value="<?=$section['ID_SECTION']?>"><?=$section['LIBELLE_SECTION']?></option>
                      <?php endforeach ?>
                      </select>   
                    </div>
                <div class="col-sm-3 mb-3 mb-sm-0">
                    <label for="el_an_sco">Année Scolaire <span style="color: red">*</span></label>
                     <select class="form-control" id="el_an_sco" name="el_an_sco" palceholder="">
                      <option value="">Choisissez l'année scolaire</option>
                       <?php foreach ($ID_ANNEE as $key => $annee): ?>
                            <option value="<?=$annee['ID_ANNEE_SCOLARITE']?>"><?=$annee['LIBELLE_ANNEE_SCOLAIRE']?></option>
                     <?php endforeach ?>
                     </select>   
                  </div>
                  <div class="col-sm-3 mb-3 mb-sm-0">
                    <label for="el_photo">Matricule DSPS<span style="color: red">*</span></label>
                    <input type="text" class="form-control" id="el_matricule" name="el_matricule" placeholder="" value="<?php if(isset($MATRICULE_ELEVE)) { echo $MATRICULE_ELEVE; }?>">
                  </div>
                  <div class="col-sm-3 mb-3 mb-sm-0">
                    <label for="el_matricule_ecole">Matricule Ecole<span style="color: red">*</span></label>
                    <input type="text" class="form-control" id="el_matricule_ecole" name="el_matricule_ecole" placeholder="" value="<?php if(isset($MATRICULE_ECOLE)) { echo $MATRICULE_ECOLE; }?>">
                  </div>

                </div>

                <div class="form-group row">
                  <div class="col-sm-4 mb-3 mb-sm-0">
                    <label for="el_nom">Nom<span style="color: red">*</span> </label>
                    <input type="text" class="form-control" id="el_nom" name="el_nom" value="<?php if(isset($NOM)) { echo $NOM; }?>">
                  </div>
                  <div class="col-sm-4 mb-3 mb-sm-0">
                    <label for="el_prenom">Prénom<span style="color: red">*</span></label>
                    <input type="text" class="form-control" id="el_prenom" name="el_prenom" placeholder="" value="<?php if(isset($PRENOM)) { echo $PRENOM; }?>">
                  </div>
                  <div class="col-sm-4">
                    <label for="el_date">Date De Naissance<span style="color: red">*</span> </label>
                    <input type="date" class="form-control " id="el_date" name="el_date"placeholder="" value="<?php if(isset($DATE_NAISSANCE)) { echo $DATE_NAISSANCE; }?>">
                  </div>
                </div>
                 <div class="form-group row">
                  <div class="col-sm-3 mb-3 mb-sm-0">
                    <label for="el_lieu">Lieu De Naissance<span style="color: red">*</span> </label>
                    <input type="text" class="form-control" id="el_lieu" name="el_lieu" value="<?php if(isset($LIEU_NAISSANCE)) { echo $LIEU_NAISSANCE; }?>">
                  </div>
                  <div class="col-sm-3 mb-3 mb-sm-0">
                    <label for="el_numero_acte">Numéro d'acte de Naissance<span style="color: red">*</span> </label>
                    <input type="text" class="form-control" id="el_numero_acte" name="el_numero_acte" value="<?php if(isset($NUMERO_ACTE)) { echo $NUMERO_ACTE; }?>">
                  </div>
                  <div class="col-sm-3 mb-3 mb-sm-0">
                    <label for="el_sexe">Sexe <span style="color: red">*</span></label>
                     <select class="form-control" id="el_sexe" name="el_sexe" palceholder="">
                       <option value="M" >Masculin</option>
                       <option value="F" >Feminin</option>
                     </select>   
                  </div>
                  <div class="col-sm-3"> 
                    <label for="el_nationalite">Nationalité<span style="color: red">*</span> </label>
                    <select class="form-control" id="el_nationalite" name="el_nationalite" palceholder="">
                      <option value="">Choisissez la Nationalité</option>
                        <option value="Ivoirienne">Ivoirienne</option>
                        <option value="Etrangère">Etrangère</option>
                      </select> 
                  </div>
                </div>
                <div class="form-group row">
                <div class="col-sm-6 mb-3 mb-sm-0">
                    <label for="el_frere">Précissez la Nationalité Etrangère </label>
                    <input type="text" class="form-control" id="nation_etran" min="0"  name="nation_etran" value="<?php if(isset($NATION_ETRAN)) { echo $NATION_ETRAN; }?>">
                  </div>
                   
                  <div class="col-sm-6">
                    <label for="el_entree">Année de la première entrée à l'ecole<span style="color: red"></span></label>
                    <input type="text" class="form-control " id="el_entree" name="el_entree"placeholder="" value="<?php if(isset($PREMIERE_ENTREE)) { echo $PREMIERE_ENTREE; }?>">
                  </div>
                </div>

                <div class="form-group row">
                  <div class="col-sm-6 mb-3 mb-sm-0">
                    <label for="el_residence">Lieu de Résidence<span style="color: red">*</span> </label>
                    <input type="text" class="form-control" id="el_residence" name="el_residence" value="<?php if(isset($RESIDENCE)) { echo $RESIDENCE; }?>">
                  </div>
                 

                <div class="col-sm-6 mb-3 mb-sm-0">
                    <label for="el_photo">Photo de Profil</label>
                    <input type="file" class="form-control" id="el_photo" name="el_photo" placeholder="" value="<?php if(isset($DATE_CREATION)) { echo $DATE_CREATION; }?>">
                 </div>
                </div>

                <h4 class="mb"><i class="fa fa-angle-right"></i> INFORMATION SUR LES PARENTS & LA SALLE</h4>
                <div class="form-group row">
                  <div class="col-sm-4 mb-3 mb-sm-0">
                    <label for="el_pere">Père: Nom & Prénom <span style="color: red">*</span></label>
                     <select class="form-control" id="pere" name="el_pere" palceholder="">
                     <option value="">Choisissez Le Père</option>
                       <?php foreach ($ID_PERE as $key => $pere): ?>
                            <option value="<?=$pere['ID_PERE']?>"><?=$pere['PER_NOM']." ".$pere['PER_PRENOM']?></option>
                     <?php endforeach ?>
                     </select>   
                  </div>
                  <div class="col-sm-4 mb-3 mb-sm-0">
                    <label for="el_mere">Mère: Nom & Prénom <span style="color: red">*</span></label>
                     <select class="form-control" id="el_mere" name="el_mere" palceholder="">
                     <option value="">Choisissez La Mère</option>
                       <?php foreach ($ID_MERE as $key => $mere): ?>
                            <option value="<?=$mere['ID_MERE']?>"><?=$mere['MER_NOM']." ".$mere['MER_PRENOM']?></option>
                     <?php endforeach ?>
                     </select>   
                  </div>
                  <div class="col-sm-4 mb-3 mb-sm-0">
                    <label for="salle">Salle <span style="color: red"></span></label>
                     <select class="form-control" id="salle" name="salle" palceholder="">
                     <option value="">Choisissez La Salle</option>
                       <?php foreach ($ID_SALLE as $key => $salle): ?>
                            <option value="<?=$salle['ID_SALLE']?>"><?=$salle['LIBELLE_SALLE']?></option>
                     <?php endforeach ?>
                     </select>   
                  </div>
                </div>

               <div>
                <button type="submit" name="ajoutEleve" id="ajoutEleve" class="btn btn-theme">Envoyer </button>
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