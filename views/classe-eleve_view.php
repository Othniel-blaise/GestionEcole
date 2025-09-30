<?php include('includes/header.php') ?>
<section id="main-content">
    <section class="wrapper">
        
        <!-- INLINE FORM ELELEMNTS -->
        <div class="row mt">
          <div class="col-lg-12">
            <div class="form-panel">
                <div class="container">
                <div class="row mt-200" >
                        <div class="col-sm-4">
                            <a href="liste-petite-section" class="btn btn-warning btn-lg "><h1>PETITE SECTION</h1></a>
                        </div>
                        <div class="col-sm-4" >
                            <a href="liste-moyenne-section" class=""><h1>MOYENNE SECTION</h1></a>
                        </div>
                        <div class="col-sm-4">
                             <a href="liste-grande-section" class="btn btn-success btn-lg "><h1>GRANDE SECTION</h1></a>
                        </div>
                        
                    </div> <br><br><br><br>
                    <div class="row mt-200" >
                        <div class="col-sm-4">
                            <a href="liste-cp1" class="btn btn-warning btn-lg "><h1>CP1</h1></a>
                        </div>
                        <div class="col-sm-4" >
                            <a href="liste-cp2" class=""><h1>CP2</h1></a>
                        </div>
                        <div class="col-sm-4">
                             <a href="liste-ce1" class="btn btn-success btn-lg "><h1>CE1</h1></a>
                        </div>
                        
                    </div> <br><br><br><br>

                    <div class="row mt-200" >
                        <div class="col-sm-4">
                            <a href="liste-ce2" class="btn btn-warning btn-lg "><h1>CE2</h1></a>
                        </div>
                        <div class="col-sm-4" >
                            <a href="liste-cm1" class=""><h1>CM1</h1></a>
                        </div>
                        <div class="col-sm-4">
                             <a href="liste-cm2" class="btn btn-success btn-lg "><h1>CM2</h1></a>
                        </div>
                        
                    </div>

                </div>
                    
            </div>
        </div>
          
        </div>
        <div class="row mt">
          <div class="col-lg-12">
           
            <div class="form-panel">
            <h1>LISTE PAR SALLE</h1>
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
                      <label for="id_section">Niveau <span style="color: red">*</span></label>
                      
                      <select class="form-control" id="classe" name="classe" palceholder="">
                      <option value="">Choisissez le Niveau</option>
                        <?php foreach ($ID_SECTION as $key => $section): ?>
                              <option value="<?=$section['ID_SECTION']?>"><?=$section['LIBELLE_SECTION']?></option>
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
                <button type="submit" name="verifier" id="verifier" class="btn btn-theme">Verifier </button>
              </div>
              </form>
              <h1>LISTE DES ELEVES</h1>
          
            <table id="dtBasicExample" class="table table-hover right-divider hidden-sm hidden-xs">
                <hr>
                <thead>
                  <tr>
                  <th style= "text-align: center; vertical-align: middle; ">N°</th>
                  <th style= "text-align: center; vertical-align: middle; ">Photo</th>
                    <th style= "text-align: center; vertical-align: middle; ">Nom & Prénoms</th>
                    <th style= "text-align: center; vertical-align: middle; ">Date de Naissance</th>
                    <th style= "text-align: center; vertical-align: middle; ">Sexe</th>
                    <th style= "text-align: center; vertical-align: middle; ">Niveau</th>
                  </tr>
                </thead>
                <tbody>
                <?php
                $i=1;
            foreach($resultats as $ligne) {
          ?>
 <tr >
           <td style= "text-align: center; vertical-align: middle; "><?= $i++ ?></td>
            <td> <a  href="profil-eleve?ID_ELEVE=<?=$ligne['ID_ELEVE']?>" ><img src="<?= $ligne['PHOTO']?>" style="border-radius: 10%; width: 50px;
  height: 50px;" alt="Photo profil"></a></td>
            <td style= "text-align: center; vertical-align: middle; "><?= $ligne['NOM']." ".$ligne['PRENOM'] ?></td>
              <td style= "text-align: center; vertical-align: middle; "><?=  date('d/m/Y',strtotime($ligne['DATE_NAISSANCE'])) ?></td>
              <td style= "text-align: center; vertical-align: middle; "><?= $ligne['SEXE']?></td>
              <td style= "text-align: center; vertical-align: middle; "><?= $ligne['LIBELLE_SECTION'] ?></td>
              
             </tr> 
            <?php } ?>
                </tbody>
              </table>
              <a  href="pdf-salle?CLASSE=<?=$CLASSE?>&SALLE=<?=$SALLE?>" target="_blank" style="margin-left: 35px; margin-bottom:35px;" type="submit" name="modifEcole" id="modifEcole" class="btn btn-success btn-sm"><i class="fa fa-print"></i> Imprimer </a>
            </div>
            
          </div>

          
          <!-- /col-lg-12 -->
        </div>
    </section>
</section>

<?php include('includes/footer.php') ?>