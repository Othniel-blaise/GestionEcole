<?php include('includes/header.php')?>

<div class="container">

    <div class="card o-hidden border-0 shadow-lg my-5">
      <div class="card-body p-0">
        <!-- Nested Row within Card Body -->
        <div class="row">
          <div class="col-lg-1 d-none d-lg-block">
          </div>
          <div class="col-lg-10">
            <div class="p-5">
              <div class="text-center">
                <h1 class="h4 text-gray-900 mb-4">AJOUT MULTIPLE DES MEMBRES DU BUREAU D'UNE ASSOCIATION</h1>
                <h1 class="h6 text-gray-900 mb-4">CONSIGNES</h1>
                <div class="table-responsive">
                <table class="table table-bordered" id="" width="100%" cellspacing="0">
                  <thead>
                    <tr>
                      <th>ID</th>
                      <th>LIBELLE</th>
                    </tr>
                  </thead>
                  <tbody>
                   <?php
            foreach($resultats_poste as $ligne) {
          ?>
              <tr>
              <td><?php echo $ligne['ID_POSTE'] ?></td>
              <td>
                <?php echo $ligne['LIBELLE_POSTE'] ?>
              </td>
            </tr>
            <?php } ?>
                  </tbody>
                </table>
                <hr>
              </div>
              </div>
              <form class="user" method="post">
                <div class="form-group row">
                  <div class="col-sm-3 mb-3 mb-sm-0">
                    <label for="nom_user">ID ASSOCIATION </label>
                    <input type="text" class="form-control" id="nom_user" name="nom_user" placeholder="" value="<?php if(isset($nom_user)) { echo $nom_user; }?>">
                  </div>
                  <div class="col-sm-8 mb-3 mb-sm-0">
                    <label for="prenom_user">FICHIER EXCEL</label>
                    <input type="file" class="form-control" id="prenom_user" name="prenom_user" placeholder="" value="<?php if(isset($prenom_user)) { echo $prenom_user; }?>">
                  </div>
                </div>
                <input type="submit"  class="btn btn-primary btn-user btn-block" name="formInscription" value="Aouter">
              </form>
              <hr>
                        <?php 
                            if (isset($success)) 
                            {
                            echo'<div class="alert alert-success">'.$success."</div>"   ;
                            }
                            if (isset($erreur)) 
                            {
                              echo'<div class="alert alert-danger">'.$erreur."</div>"   ;
                             }
                        ?>
            </div>
          </div>
        </div>
      </div>
    </div>

  </div>

<?php include('includes/footer.php')?>