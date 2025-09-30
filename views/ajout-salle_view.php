<?php include('includes/header.php') ?>
 <section id="main-content">
      <section class="wrapper">
        
        <!-- INLINE FORM ELELEMNTS -->
        <div class="row mt">
          <div class="col-lg-12">
           
            <div class="form-panel">
            <h1>AJOUT D'UNE NOUVELLE SALLE </h1>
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
                    <input type="text" class="form-control " id="salle" name="salle" placeholder="" min="2020" value="<?php if(isset($NUM_DACPH)) { echo $NUM_DACPH; }?>">
                  </div>
                  <div class="col-sm-4">
                    <label for="enseignant ">Nom & Prénoms de L'enseignant(e)<span style="color: red">*</span></label>
                    <input type="text" class="form-control " id="enseignant" name="enseignant" placeholder=""  value="<?php if(isset($NUM_DACPH)) { echo $NUM_DACPH; }?>">
                  </div>
                  <div class="col-sm-4">
                    <label for="contact">Contact de L'enseignant(e)<span style="color: red">*</span></label>
                    <input type="text" class="form-control " id="" name="contact" placeholder="" value="<?php if(isset($NUM_DACPH)) { echo $NUM_DACPH; }?>">
                  </div>
                </div>
               <div>
                <button type="submit" name="ajoutSalle" id="ajoutSalle" class="btn btn-theme">Ajouter </button>
              </div>
              </form>
            </div>
          </div>
          <!-- /col-lg-12 -->
        </div>


        <div class="row mt">
          <div class="col-lg-12">
            <div class="content-panel">
            <h1>LISTE DES DIFFERENTES CLASSES</h1>
            <table id="dtBasicExample" class="table table-hover right-divider hidden-sm hidden-xs">
                <hr>
                <thead>
                  <tr>
                  <th>N°</th>
                    <th>Nom de La Salle</th>
                    <th>Enseignant(e)</th>
                    <th>Contact</th>
                    <th>Actions</th>
                  </tr>
                </thead>
                <tbody>
                <?php
                $i=1;
            foreach($resultats as $ligne) {
          ?>
            <tr >
              
            <td><?= $i++ ?></td>
              <td><?= $ligne['LIBELLE_SALLE'] ?></td>
              <td><?= $ligne['ENSEIGNANT'] ?></td>
              <td><?= $ligne['CONTACT'] ?></td>
              <td >
                        <a  href="modif-salle?ID_SALLE=<?=$ligne['ID_SALLE']?>" ><i style="color: blue;" class="fa fa-edit"></i></a>---
                        <a  href="?ID_SALLE=<?=$ligne['ID_SALLE']?>" ><i style="color: red;" class="fa fa-trash"></i></a>
                       </td>
            </tr>
            <?php } ?>
                </tbody>
              </table>
             
            </div>
          </div>
        </div>
                      
      </section>
      <!-- /wrapper -->
    </section>

<?php include('includes/footer.php') ?>