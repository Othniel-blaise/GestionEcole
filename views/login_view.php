<!DOCTYPE html>
<html lang="fr">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="">
  <link rel="icon" href="assets/img/im5.jpg" type="image/jpg">
  <meta name="author" content="Dashboard">
  <meta name="keyword" content="Dashboard, Bootstrap, Admin, Template, Theme, Responsive, Fluid, Retina">
  <title>GestEcole</title>

  <!-- Favicons -->
  <link href="img/favicon.png" rel="icon">
  <link href="img/apple-touch-icon.png" rel="apple-touch-icon">

  <!-- Bootstrap core CSS -->
  <link href="assets/lib/bootstrap/css/bootstrap.min.css" rel="stylesheet">
  <!--external css-->
  <link href="assets/lib/font-awesome/css/font-awesome.css" rel="stylesheet" />
  <!-- Custom styles for this template -->
  <link href="assets/css/style.css" rel="stylesheet">
  <link href="assets/css/style-responsive.css" rel="stylesheet">
  
</head>

<body>
  <div id="login-page">
    <div class="container">
      <form class="form-login" action="" method="POST">
        <h2 class="form-login-heading">Se connecter</h2>
        <div class="login-wrap">
          <input type="text" id="nom_user_con" name="nom_user_con" class="form-control" placeholder="LOGIN" autofocus required="">
          <br>
          <input type="password" class="form-control" id="mot_de_passe_con" name="mot_de_passe_con" placeholder="Mot de passe" required=""><br>
          <button class="btn btn-theme btn-block" name="formConnect" type="submit"><i class="fa fa-lock"></i>&nbsp;&nbsp;Connexion</button>
          
          <?php 
          //$date =$ECOLE[0]["DATE_REABON"]-date('Y-m-d');
          $firstDate  = new DateTime(date('Y-m-d'));
          $secondDate = new DateTime($ECOLE[0]["DATE_REABON"]);
          $date = $firstDate->diff($secondDate);
        
             if ( $date->d <= 10 AND $ECOLE[0]['TYPE'] <= 2 AND $ECOLE[0]["DATE_REABON"] < date('Y-m-d') ) {
                echo'<h4 class="alert" style= "color:red;"><b>'."IL VOUS RESTE ".$date->d." JOUR(S) POUR VOUS REABONNER"."</b></h4>"   ;
              }
           ?>
          <hr>
          <?php 
             if (isset($erreur)) {

                echo'<div class="alert alert-danger">'.$erreur."</div>" ;
              }
           ?>
          <div class="registration">
          <?=$ECOLE[0]["NOM_ECOLE"] ?><br/>
          </div>
        </div>
      </form>
    </div>
  </div>
  <!-- js placed at the end of the document so the pages load faster -->
  <script src="assets/lib/jquery/jquery.min.js"></script>
  <script src="assets/lib/bootstrap/js/bootstrap.min.js"></script>
  <!--BACKSTRETCH-->
  <!-- You can use an image of whatever size. This script will stretch to fit in any screen size.-->
  <script type="text/javascript" src="assets/lib/jquery.backstretch.min.js"></script>
  <script>
    $.backstretch("assets/img/4.png", {
      speed: 500
    });
  </script>
</body>

</html>
