<?php include('includes/header.php')?>

  <div class="container">

    <!-- Outer Row -->
    <div class="row justify-content-center">

      <div class="col-xl-10 col-lg-12 col-md-9">

        <div class="card o-hidden border-0 shadow-lg my-5">
          <div class="card-body p-0">
            <!-- Nested Row within Card Body -->
            <div class="row">
              <div class="col-lg-5 d-none d-lg-block bg-password-image">
                
              </div>
              <div class="col-lg-6">
                <div class="p-5">
                  <div class="text-center">
                    <h1 class="h4 text-gray-900 mb-2">Changement du Photo de Profil</h1>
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
                  <form class="user" method="post" enctype="multipart/form-data">
                    <div class="form-group">
                      <label for="ancien_mot_de_passe">Choisir une Photo</label>
                      <input type="file" class="form-control form-control-user" id="avatar" name="avatar" placeholder="Ancien mot de passe">
                    </div>
                    <input type="submit"  class="btn btn-primary btn-user btn-block" name="modifyPhoto" value="Réinitialiser la Photo">
                  </form>
                  <hr>
                </div>
              </div>
            </div>
          </div>
        </div>

      </div>

    </div>

  </div>

<?php include('includes/footer.php')?>