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
                    <h1 class="h4 text-gray-900 mb-2">Changement du mot de passe</h1>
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
                  <form class="user" method="post">
                    <div class="form-group">
                      <input type="Password" class="form-control form-control-user" id="ancien_mot_de_passe" name="ancien_mot_de_passe" placeholder="Ancien mot de passe">
                    </div>
                    <div class="form-group">
                      <input type="Password" class="form-control form-control-user" id="nouveau_mot_de_passe" name="nouveau_mot_de_passe"  placeholder="Nouveau mot de passe">
                    </div>
                    <div class="form-group">
                      <input type="Password" class="form-control form-control-user" id="confirmation_mot_de_passe" name="confirmation_mot_de_passe"placeholder="Confimation du Mot de passe">
                    </div>
                    <input type="submit"  class="btn btn-primary btn-user btn-block" name="modifyMdp" value="Réinitialiser le mot de passe">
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