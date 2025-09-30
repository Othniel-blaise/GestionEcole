
<!DOCTYPE html>
<html lang="fr">

<head>
<style type="text/css">
  .close{
    width:20px;
    height: 20px;
    position: absolute;
    top:-15px;
    right: -15px;
    background: #000;
  }
</style>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="">
  <meta name="author" content="Dashboard">
  <link rel="icon" href="<?=$ECOLE[0]["LOGO"] ?>" type="image/jpg">
  <meta name="keyword" content="Dashboard, Bootstrap, Admin, Template, Theme, Responsive, Fluid, Retina">
  <title>GestEcole </title>

  <!-- Favicons -->
  <link href="img/favicon.png" rel="icon">
  <link href="img/apple-touch-icon.png" rel="apple-touch-icon">

  <!-- Bootstrap core CSS -->
  <link href="assets/lib/bootstrap/css/bootstrap.min.css" rel="stylesheet">
  <!--external css-->
  <link href="assets/lib/font-awesome/css/font-awesome.css" rel="stylesheet" />
  <link rel="stylesheet" type="text/css" href="assets/css/zabuto_calendar.css">
  <link rel="stylesheet" type="text/css" href="assets/lib/gritter/css/jquery.gritter.css" />
  <!-- Custom styles for this template -->
  <link href="assets/css/style.css" rel="stylesheet">
  <link href="assets/css/style-responsive.css" rel="stylesheet">
  <script src="assets/lib/chart-master/Chart.js"></script>
<link href="assets/MDB/css/addons/datatables.min.css" rel="stylesheet">
</head>

<body>
  <section id="container">
    <!-- **********************************************************************************************************************************************************
        TOP BAR CONTENT & NOTIFICATIONS
        *********************************************************************************************************************************************************** -->
    <!--header start-->
    <header class="header black-bg">
      <div class="sidebar-toggle-box">
        <div class="fa fa-bars tooltips" data-placement="right" data-original-title="Toggle Navigation"></div>
      </div>
      <!--logo start-->
      <a href="home" class="logo"><b style="color:yellow;">GestEcole</b></a>
      <!--logo end-->
      <div class="nav notify-row" id="top_menu">
        <!--  notification start -->
        <!--  notification end -->
      </div>
      <div class="top-menu">
        <ul class="nav pull-right top-menu">
          <li><a class="logout" href="logout">Se déconnecter</a></li>
        </ul>
      </div>
    </header>
    <!--header end-->
    <!-- **********************************************************************************************************************************************************
        MAIN SIDEBAR MENU
        *********************************************************************************************************************************************************** -->
    <!--sidebar start-->
    <aside>
      <div id="sidebar" class="nav-collapse ">
        <!-- sidebar menu start-->
        <ul class="sidebar-menu" id="nav-accordion">
          <p class="centered"><img height="150" src="<?=$ECOLE[0]["LOGO"] ?>" class="img-circle" width="140"></p>
          <li class="mt">
            <a class="active" href="home">
              <i class="fa fa-dashboard"></i>
              <span>TABLEAU DE BORD</span>
              </a>
          </li>
          <li class="sub-menu">
            <a href="javascript:;">
              <i class="fa fa-user"></i>
              <span>PARENTS</span>
              </a>
            <ul class="sub">
              <li><a href="ajout-pere">PÈRE</a></li>
              <li><a href="ajout-mere">MÈRE </a></li>
            </ul>
          </li>
          <li class="sub-menu">
            <a href="javascript:;">
              <i class="fa fa-desktop"></i>
              <span>ÉLÈVE</span>
              </a>
            <ul class="sub">
              <li><a href="ajout-eleve">AJOUTER UN ÉLÈVE</a></li>
              <li><a href="liste-eleve">LISTE DES ÉLÈVES</a></li>
              <li class="mt">
                <a class="" href="classe-eleve">
                  <i class="fa fa-user"></i>
                  <span>LISTE PAR CLASSE</span>
                  </a>
          </li>

            </ul>
          </li>
          
          <li class="sub-menu">
            <a href="javascript:;">
              <i class="fa fa-money"></i>
              <span>ESPACE PAIEMENT</span>
              </a><br>
            <ul class="sub">
              <li class="sub-menu">
                <a href="javascript:;">
                  <span>PAIEMENT</span>
                </a>
                <ul class="sub">
                  <li><a href="classe-paiement">CLASSE</a></li>
                  <li><a href="defaut-paiement">DEFAUT PAIEMENT</a></li>
                </ul>
              </li>
              <li><a href="paiement-annee-scolaire">PAIEMENT DE <?php echo scolaire(); ?> </a></li>
              <li><a href="verification-paiement-date">VERIFICATION PAR DATE</a></li>
              <li><a href="verification-annee-scolaire">PAIEMENT D'UNE ANNÉE</a></li>
              <li><a href="verification-reliquat">VERIFICATION RELIQUAT</a></li>
              <li><a href="verification-annuelle">VERIFICATION ANNUELLE</a></li>
	      <li><a href="veri-date-autre-verse">AUTRES VERSEMENTS DATE</a></li>
              <li><a href="verification-activite">AUTRES VERSEMENTS</a></li>
              <li><a href="defaut-autres">VERIFICATION AUTRES</a></li>
            </ul>
          </li>
          <li class="sub-menu">
              <a href="javascript:;">
                <i class="fa fa-user-circle"></i>
                <span>ESPACE ENSEIGNANT</span>
                </a>
              <ul class="sub">
                <li><a href="home-enseignant">T.BORD ENSEIGNANT</a></li>
                <li><a href="ajout-enseignant">AJOUT ENSEIGNANT</a></li>
                <li><a href="liste-enseignant">ENSEIGNANT ACTIF</a></li>
                <li><a href="recherche-salaire">RECHERCHE SALAIRE</a></li>
                <li><a href="recherche-date-salaire">RECHERCHE DATE SALAIRE</a></li>
                <li><a href="recherche-avance">RECHERCHE AVANCE</a></li>
                <li><a href="recherche-prime">RECHERCHE PRIME</a></li>
                <li><a href="recherche-bonus">RECHERCHE BONUS</a></li>
                <li><a href="liste-enseignant-inactif">ENSEIGNANT INACTIF</a></li>
                
              </ul>
            </li>
          <li class="sub-menu">
            <a href="javascript:;">
              <i class="fa fa-book"></i>
              <span>COMPTE</span>
              </a><br>
            <ul class="sub">
              <li class="sub-menu">
                <a href="modif-mot-de-passe?id_user=<?= $_SESSION['ID_USER']?>">
                  <span>MODIFIER MON MDP</span>
                </a>
              </li>
              <li class="sub-menu">
                <a href="liste-user">
                  <span>LISTE DES COMPTES</span>
                </a>
              </li>
              <li class="sub-menu">
                <a href="ajout-user">
                  <span>AJOUT COMPTE</span>
                </a>
              </li>
              
            </ul>
          </li>
	 <li class="sub-menu">
            <a href="javascript:;">
              <i class="fa fa-coffee"></i>
              <span>CANTINES</span>
              </a><br>
            <ul class="sub">
              <li class="sub-menu">
                <a href="liste-cantine">
                  <span>LISTE DES PAIEMENT</span>
                </a>
              </li>
              <li class="sub-menu">
                <a href="veri-cantine-mois">
                  <span>R. PAR MOIS</span>
                </a>
              </li>
              <li class="sub-menu">
                <a href="veri-cantine-date">
                  <span>R. PAR DATE</span>
                </a>
              </li>
              
            </ul>
          </li>
          <li class="sub-menu">
            <a href="javascript:;">
              <i class="fa fa-cogs"></i>
              <span>PARAMETRE</span>
              </a><br>
            <ul class="sub">
              <li class="sub-menu">
                <a href="liste-section">
                  <span>LISTE CLASSE</span>
                </a>
              </li>
              <li class="sub-menu">
                <a href="javascript:;">
                  <span>ANNEE SCOLAIRE</span>
                </a>
                <ul class="sub">
                  <li><a href="ajout-annee-scolaire">AJOUT ANNEE</a></li>
                  <li><a href="liste-anneesco">LISTE DE ANNEES</a></li>
                </ul>
              </li>
              <li class="sub-menu">
                <a href="parametre-ecole?ECOLE=1">
                  <span>ECOLE</span>
                </a>
              </li>
              <li class="sub-menu">
                <a href="ajout-salle">
                  <span>SALLE</span>
                </a>
              </li>
              <li class="sub-menu">
                <a href="liste-archive-eleve">
                  <span>ARCHIVE ELEVES</span>
                </a>
              </li>
              <li class="sub-menu">
                <a href="http://localhost/phpmyadmin/index.php?route=/database/export&db=bd_school" target="_bank">
                  <span>SAUVEGARDE BD</span>
                </a>
              </li>
            </ul>
          </li>
        </ul>
        <!-- sidebar menu end-->
      </div>
    </aside>