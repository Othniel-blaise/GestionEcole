<?php include('includes/header.php') ?>
 <section id="main-content">
      <section class="wrapper">
        
        <!-- INLINE FORM ELELEMNTS -->
        <div class="row mt">
          <div class="col-lg-12">
          
            <div class="form-panel">
            <h1>MODIFICATION DES INFORMATIONS</h1>
              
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
                  <div class="col-sm-6 mb-3 mb-sm-0">
                      <label for="id_section">Niveau <span style="color: red">*</span></label>
                      
                      <select class="form-control" id="el_section" name="el_section" palceholder="">
                      <option value="">Choisissez le Niveau</option>
                        <?php foreach ($ID_SECTION as $key => $section): ?>
                              <option <?= ($eleve->ID_SECTION==$section['ID_SECTION']) ? 'selected':'' ?> value="<?=$section['ID_SECTION']?>"><?=$section['LIBELLE_SECTION']?></option>
                      <?php endforeach ?>
                      </select>   
                    </div>
                <div class="col-sm-6 mb-3 mb-sm-0">
                    <label for="el_an_sco">Année Scolaire <span style="color: red">*</span></label>
                     <select class="form-control" id="el_an_sco" name="el_an_sco" palceholder="">
                      <option value="">Choisissez l'année scolaire</option>
                       <?php foreach ($ID_ANNEE as $key => $annee): ?>
                            <option  <?= ($annee['ID_ANNEE_SCOLARITE']== $eleve->ID_ANNEE_SCOLARITE) ? 'selected':'' ?> value="<?=$annee['ID_ANNEE_SCOLARITE']?>"><?=$annee['LIBELLE_ANNEE_SCOLAIRE']?></option>
                     <?php endforeach ?>
                     </select>   
                  </div>

                </div>
                 <div class="form-group row">
                  <div class="col-sm-4 mb-3 mb-sm-0">
                    <label for="el_photo">Matricule DSPS<span style="color: red">*</span></label>
                    <input type="text" class="form-control" id="el_matricule" name="el_matricule" placeholder="" value="<?=$eleve->MATRICULE_ELEVE ?>">
                  </div>
                  <div class="col-sm-4 mb-3 mb-sm-0">
                    <label for="el_matricule_ecole">Matricule Ecole<span style="color: red">*</span></label>
                    <input type="text" class="form-control" id="el_matricule_ecole" name="el_matricule_ecole" placeholder="" value="<?=$eleve->MATRICULE_ECOLE ?>">
                  </div>
                  <div class="col-sm-4 mb-3 mb-sm-0">
                    <label for="el_nom">Nom<span style="color: red">*</span> </label>
                    <input type="text" class="form-control" id="el_nom" name="el_nom" value="<?=$eleve->NOM ?>">
                  </div>
                </div>

                <div class="form-group row">
                  
                  <div class="col-sm-4 mb-3 mb-sm-0">
                    <label for="el_prenom">Prénom<span style="color: red">*</span></label>
                    <input type="text" class="form-control" id="el_prenom" name="el_prenom" placeholder="" value="<?=$eleve->PRENOM ?>">
                  </div>
                  <div class="col-sm-4">
                    <label for="el_date">Date De Naissance<span style="color: red">*</span> </label>
                    <input type="date" class="form-control " id="el_date" name="el_date"placeholder="" value="<?=$eleve->DATE_NAISSANCE ?>">
                  </div>

                  <div class="col-sm-4 mb-3 mb-sm-0">
                    <label for="el_lieu">Lieu De Naissance<span style="color: red">*</span> </label>
                    <input type="text" class="form-control" id="el_lieu" name="el_lieu" value="<?=$eleve->LIEU_NAISSANCE ?>">
                  </div>
                </div>
                 <div class="form-group row">
                  <div class="col-sm-4 mb-3 mb-sm-0">
                    <label for="el_numero_acte">Numéro d'acte de Naissance<span style="color: red">*</span> </label>
                    <input type="text" class="form-control" id="el_numero_acte" name="el_numero_acte" value="<?=$eleve->NUMERO_ACTE ?>">
                  </div>
                  <div class="col-sm-4 mb-3 mb-sm-0">
                    <label for="el_sexe">Sexe <span style="color: red">*</span></label>
                     <select class="form-control" id="el_sexe" name="el_sexe" palceholder="">
                       <option <?= ($eleve->SEXE == 'M') ? 'selected':'' ?> value="M" >Masculin</option>
                       <option <?= ($eleve->SEXE == 'F') ? 'selected':'' ?> value="F" >Feminin</option>
                     </select>   
                  </div>
                  <div class="col-sm-4"> 
                    <label for="el_nationalite">Nationalité<span style="color: red">*</span> </label>
                    <select class="form-control" id="el_nationalite" name="el_nationalite" palceholder="">
                        <option value="">Choisissez la Nationalité</option>
                        <option <?= ($eleve->NATIONALITE == 'Ivoirienne') ? 'selected':'' ?> value="Ivoirienne">Ivoirienne</option>
                        <option <?= ($eleve->NATIONALITE == 'Etrangère') ? 'selected':'' ?> value="Etrangère">Etrangère</option>
                      </select> 
                  </div>
                </div>
                <div class="form-group row">
                  <div class="col-sm-4">
                    <label for="el_entree">Année de la première entrée à l'ecole<span style="color: red"></span></label>
                    <input type="text" class="form-control " id="el_entree" name="el_entree"placeholder="" value="<?=$eleve->PREMIERE_ENTREE ?>">
                  </div>
           
                  <div class="col-sm-4 mb-3 mb-sm-0">
                    <label for="el_residence">Lieu de Résidence<span style="color: red">*</span> </label>
                    <input type="text" class="form-control" id="el_residence" name="el_residence" value="<?=$eleve->RESIDENCE ?>">
                  </div>
                  <div class="col-sm-4 mb-3 mb-sm-0">
                    <label for="el_residence">Précissez la Nationalité Etrangère<span style="color: red">*</span> </label>
                    <input type="text" class="form-control" id="nation_etran" name="nation_etran" value="<?=$eleve->NATION_ETRAN ?>">
                  </div>
               
                </div>

                <h4 class="mb"><i class="fa fa-angle-right"></i> INFORMATION SUR LES PARENTS & SALLE</h4>
                <div class="form-group row">
                  <div class="col-sm-4 mb-3 mb-sm-0">
                    <label for="el_pere">Père: Nom & Prénom <span style="color: red">*</span></label>
                     <select class="form-control" id="pere" name="el_pere" palceholder="">
                     <option value="">Choisissez Le Père</option>
                       <?php foreach ($ID_PERE as $key => $pere): ?>
                            <option <?= ($eleve->ID_PERE==$pere['ID_PERE']) ? 'selected':'' ?> value="<?=$pere['ID_PERE']?>"><?=$pere['PER_NOM']." ".$pere['PER_PRENOM']?></option>
                     <?php endforeach ?>
                     </select>   
                  </div>
                  <div class="col-sm-4 mb-3 mb-sm-0">
                    <label for="el_mere">Mère: Nom & Prénom <span style="color: red">*</span></label>
                     <select class="form-control" id="el_mere" name="el_mere" palceholder="">
                     <option value="">Choisissez La Mère</option>
                       <?php foreach ($ID_MERE as $key => $mere): ?>
                            <option <?= ($eleve->ID_MERE==$mere['ID_MERE']) ? 'selected':'' ?> value="<?=$mere['ID_MERE']?>"><?=$mere['MER_NOM']." ".$mere['MER_PRENOM']?></option>
                     <?php endforeach ?>
                     </select>   
                  </div>

                  <div class="col-sm-4 mb-3 mb-sm-0">
                    <label for="salle">Salle <span style="color: red">*</span></label>
                     <select class="form-control" id="salle" name="salle" palceholder="">
                     <option value="">Choisissez La Salle</option>
                       <?php foreach ($ID_SALLE as $key => $salle): ?>
                            <option <?= ($eleve->SALLE==$salle['ID_SALLE']) ? 'selected':'' ?> value="<?=$salle['ID_SALLE']?>"><?=$salle['LIBELLE_SALLE']?></option>
                     <?php endforeach ?>
                     </select>   
                  </div>
                </div>

               <div>
                <button type="submit" name="modifEleve" id="modifEleve" class="btn btn-theme">Envoyer </button>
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