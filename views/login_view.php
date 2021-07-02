<!DOCTYPE html>
<html lang="fr">

<head>

  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">

  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <meta name="description" content="">
  <meta name="author" content="">

  <title>MPB-DACSPH - Login</title>

  <!-- Custom fonts for this template-->
  <link href="assets/vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
  <link href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i" rel="stylesheet">

  <!-- Custom styles for this template-->
  <link href="assets/css/sb-admin-2.css" rel="stylesheet">

</head>

<body class="bg-gradient-primary">

  <div class="container">

    <!-- Outer Row -->
    <div class="row justify-content-center">

      <div class="col-xl-10 col-lg-12 col-md-9">

        <div class="card o-hidden border-0 shadow-lg my-5">
          <div class="card-body p-0">
            <!-- Nested Row within Card Body -->
            <div class="row">
              <div class="col-lg-5 d-none d-lg-block bg-login-image"></div>
              <div class="col-lg-7">
                <div class="p-5">
                  <div class="text-center">
                    <h1 class="h4 text-gray-900 mb-4">BIENVENU SUR GAAMPB <img width="130px" src="assets/fichier/images/logoPort-bouetSoleil.gif"></h1>
                  </div>
                  <form class="user" method="post">
                    <div class="form-group">
                      <input type="text" class="form-control form-control-user" id="nom_user_con" name="nom_user_con" aria-describedby="emailHelp" placeholder="Nom UtIlisateur" value="<?php if(isset($nom_user_con)) { echo $nom_user_con; }?>">
                    </div>
                    <div class="form-group">
                      <input type="password" class="form-control form-control-user" id="mot_de_passe_con" name="mot_de_passe_con" placeholder="Mot de Passe">
                    </div>
                    <input type="submit"  class="btn btn-primary btn-user btn-block" name="formConnect" value="Se Connecter">
                    <hr>
                  </form>
                  <div class="text-center">
                    <span style="color: red" class="" href="#"></span>
                  </div>
                                       <?php 
                          if (isset($erreur)) {
                        echo'<div class="alert alert-danger">'.$erreur."</div>"   ;
                           }
                          ?>
                  <div class="text-center">
                    <span class="small" href="#"></span>
                  </div>
                  <hr>
                  <div class="text-center">
                    <span style="color: red" class="" href="#">Pour une vie associative plus dynamique <br>  à Port-Bouët</span>
                  </div>                  
                </div>
              </div>
            </div>
          </div>
        </div>

      </div>

    </div>

  </div>

  <!-- Bootstrap core JavaScript-->
  <script src="assets/vendor/jquery/jquery.min.js"></script>
  <script src="assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>

  <!-- Core plugin JavaScript-->
  <script src="assets/vendor/jquery-easing/jquery.easing.min.js"></script>

  <!-- Custom scripts for all pages-->
  <script src="js/sb-admin-2.min.js"></script>

</body>

</html>
