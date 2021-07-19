<!DOCTYPE html>
<html lang="fr">

<head>

  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <link rel="icon" href="assets/fichier/images/Logo.png" type="image/png">
  <meta name="description" content="">
  <meta name="author" content="">

  <title>DACSPH-MPB</title>

  <!-- Custom fonts for this template -->
  <link href="assets/vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
  <link href="assets/https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i" rel="stylesheet">

  <!-- Custom styles for this template -->
  <link href="assets/css/sb-admin-2.css" rel="stylesheet">

  <!-- Custom styles for this page -->
  <link href="assets/vendor/datatables/dataTables.bootstrap4.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />

</head>

<body id="page-top">

  <!-- Page Wrapper -->
  <div id="wrapper">

    <!-- Sidebar -->
    <ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion" id="accordionSidebar">

      <!-- Sidebar - Brand -->
      <a class="sidebar-brand d-flex align-items-center justify-content-center" href="accueil">
        <div class="sidebar-brand-icon rotate-n-15">
          <i class="fas fa-cloud-sun"></i>
        </div>
        <div class="sidebar-brand-text mx-3">DACSPH <br><span class="small">Mairie de <br>Port-Bouet</span></div>
      </a>

      <!-- Divider -->
      <hr class="sidebar-divider my-0">

      <!-- Nav Item - Dashboard -->
      <li class="nav-item">
        <a class="nav-link" href="accueil">
          <i class="fas fa-fw fa-tachometer-alt"></i>
          <span>Tableau de bord</span></a>
      </li>
      <?php if ( $_SESSION['LIBELLE_ROLE'] == "Admin"): ?>
      <div class="sidebar-heading">
        ESPACE ADMIN
      </div>
      <li class="nav-item">
        <a class="nav-link" href="register">
          <i class="fas fa-fw fa-user"></i>
          <span>Ajouter un Utilisateur</span></a>
      </li>
      <li class="nav-item">
        <a class="nav-link" href="liste-utilisateur">
          <i class="fas fa-fw fa-list"></i>
          <span>Liste des Utilisateurs</span></a>
      </li>
      <li class="nav-item">
        <a class="nav-link" href="util">
          <i class="fas fa-fw fa-wrench"></i>
          <span>Utilitées</span></a>
      </li>
      <?php endif ?>  <!--Menu Admin-->
      <!-- Divider -->
      <hr class="sidebar-divider">

      <!-- Heading -->
      <div class="sidebar-heading">
        Espace Association
      </div>
      <?php if ( $_SESSION['LIBELLE_ROLE'] == "Utilisateur" OR $_SESSION['LIBELLE_ROLE'] == "Admin"): ?>
      <li class="nav-item">
        <a class="nav-link" href="ajout-association">
          <i class="fas fa-fw fa-handshake"></i>
          <span>Ajouter une Association</span></a>
      </li>
      <?php endif ?> 
      <li class="nav-item">
        <a class="nav-link" href="liste-association">
          <i class="fas fa-fw fa-list"></i>
          <span>Liste des Associations</span></a>
      </li>

      <li class="nav-item">
        <a class="nav-link" href="liste-document">
          <i class="fas fa-fw fa-folder-open"></i>
          <span>Documents</span></a>
      </li>

      <!-- Nav Item - Pages Collapse Menu -->
      <li class="nav-item">
        <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseTwo" aria-expanded="true" aria-controls="collapseTwo">
          <i class="fas fa-fw fa-search"></i>
          <span>Recherche</span>
        </a>
        <div id="collapseTwo" class="collapse" aria-labelledby="headingTwo" data-parent="#accordionSidebar">
          <div class="bg-white py-2 collapse-inner rounded">
            <h6 class="collapse-header">RECHERCHE PAR :</h6>
            <a class="collapse-item" href="recherche-domaine">Domaine</a>
            <a class="collapse-item" href="recherche-localite">Localité</a>
            <a class="collapse-item" href="recherche-type-association">Type Association</a>
            <a class="collapse-item" href="recherche-multiple">Multiple</a>
          </div>
        </div>
      </li>

      <!-- Nav Item - Utilities Collapse Menu -->
      <li class="nav-item">
        <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseUtilities" aria-expanded="true" aria-controls="collapseUtilities">
          <i class="fas fa-fw fa-wrench"></i>
          <span>Activités</span>
        </a>
        <div id="collapseUtilities" class="collapse" aria-labelledby="headingUtilities" data-parent="#accordionSidebar">
          <div class="bg-white py-2 collapse-inner rounded">
            <h6 class="collapse-header">ASSISTANCE :</h6>
            <?php if ( $_SESSION['LIBELLE_ROLE'] == "Admin" OR $_SESSION['LIBELLE_ROLE'] == "Utilisateur"): ?>
            <a class="collapse-item" href="ajout-assistance">Ajout</a>
            <?php endif ?>
            <a class="collapse-item" href="liste-assistance">Liste</a>
            <a class="collapse-item" href="recherche-assistance">Recherche</a>
            <h6 class="collapse-header">EVENEMENT :</h6>
            <?php if ( $_SESSION['LIBELLE_ROLE'] == "Admin" OR $_SESSION['LIBELLE_ROLE'] == "Utilisateur"): ?>
            <a class="collapse-item" href="ajout-evenement">Ajout</a>
            <?php endif ?>
            <a class="collapse-item" href="evenement-participer">Liste</a>
            <?php if ( $_SESSION['LIBELLE_ROLE'] == "Admin" OR $_SESSION['LIBELLE_ROLE'] == "Utilisateur"): ?>
            <a class="collapse-item" href="ajout-participer">Associer un évènement</a>
            <?php endif ?>
            <a class="collapse-item" href="recherche-evenement">Recherche</a>
            <h6 class="collapse-header">Formation :</h6>
            <?php if ( $_SESSION['LIBELLE_ROLE'] == "Admin" OR $_SESSION['LIBELLE_ROLE'] == "Utilisateur"): ?>
            <a class="collapse-item" href="ajout-formation">Ajout</a>
            <?php endif ?>
            <a class="collapse-item" href="formation-suivie">Liste</a>
            <?php if ( $_SESSION['LIBELLE_ROLE'] == "Admin" OR $_SESSION['LIBELLE_ROLE'] == "Utilisateur"): ?>
            <a class="collapse-item" href="ajout-suivre">Associer une formation</a>
            <?php endif ?>
            <a class="collapse-item" href="recherche-formation">Recherche</a>
          </div>
        </div>
      </li>

      <!-- Divider -->
      <hr class="sidebar-divider">

      <!-- Heading -->
      <div class="sidebar-heading">
        Espace Membres
      </div>

      <!-- Nav Item - Pages Collapse Menu -->
      <li class="nav-item">
        <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapsePages" aria-expanded="true" aria-controls="collapsePages">
          <i class="fas fa-fw fa-users"></i>
          <span>Membres</span>
        </a>
        <div id="collapsePages" class="collapse" aria-labelledby="headingPages" data-parent="#accordionSidebar">
          <div class="bg-white py-2 collapse-inner rounded">
          <?php if ( $_SESSION['LIBELLE_ROLE'] == "Admin" OR
           $_SESSION['LIBELLE_ROLE'] == "Utilisateur"): ?>
            <h6 class="collapse-header">Ajouter un membre</h6>
            <a class="collapse-item" href="ajout-bureau">Du Bureau</a>
            <a class="collapse-item" href="ajout-fondateur">Fondateurs</a>
            <a class="collapse-item" href="ajout-commissaire">Au Commissaires Comptes</a>
            <?php endif ?>
            <div class="collapse-divider"></div>
            <h6 class="collapse-header">Liste des membres:</h6>
            <a class="collapse-item" href="liste-bureau">Du Bureau</a>
            <a class="collapse-item" href="liste-fondateur">Fondateurs</a>
            <a class="collapse-item" href="liste-commissaire">Commissaires Comptes</a>
          </div>
        </div>
      </li>

      <!-- Divider -->
      <hr class="sidebar-divider d-none d-md-block">

      <!-- Sidebar Toggler (Sidebar) -->
      <div class="text-center d-none d-md-inline">
        <button class="rounded-circle border-0" id="sidebarToggle"></button>
      </div>

    </ul>
    <!-- End of Sidebar -->

    <!-- Content Wrapper -->
    <div id="content-wrapper" class="d-flex flex-column">

      <!-- Main Content -->
      <div id="content">

        <!-- Topbar -->
        <nav class="navbar navbar-expand navbar-light bg-white topbar mb-4 static-top shadow">

          <!-- Sidebar Toggle (Topbar) -->
          <button id="sidebarToggleTop" class="btn btn-link d-md-none rounded-circle mr-3">
            <i class="fa fa-bars"></i>
          </button>

          <!-- Topbar Search -->
          <form class="d-none d-sm-inline-block form-inline mr-auto ml-md-3 my-2 my-md-0 mw-100 navbar-search">
            <div class="input-group">
              <input type="text" class="form-control bg-light border-0 small" placeholder="Recherche" aria-label="Search" aria-describedby="basic-addon2">
              <div class="input-group-append">
                <button class="btn btn-primary" type="button">
                  <i class="fas fa-search fa-sm"></i>
                </button>
              </div>
            </div>
          </form>

          <!-- Topbar Navbar -->
          <ul class="navbar-nav ml-auto">

            <!-- Nav Item - Search Dropdown (Visible Only XS) -->
            <li class="nav-item dropdown no-arrow d-sm-none">
              <a class="nav-link dropdown-toggle" href="#" id="searchDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                <i class="fas fa-search fa-fw"></i>
              </a>
              <!-- Dropdown - Messages -->
              <div class="dropdown-menu dropdown-menu-right p-3 shadow animated--grow-in" aria-labelledby="searchDropdown">
                <form class="form-inline mr-auto w-100 navbar-search">
                  <div class="input-group">
                    <input type="text" class="form-control bg-light border-0 small" placeholder="Search for..." aria-label="Search" aria-describedby="basic-addon2">
                    <div class="input-group-append">
                      <button class="btn btn-primary" type="button">
                        <i class="fas fa-search fa-pulse fa-sm"></i>
                      </button>
                    </div>
                  </div>
                </form>
              </div>
            </li>
            <div class="topbar-divider d-none d-sm-block"></div>

            <!-- Nav Item - User Information -->
            <li class="nav-item dropdown no-arrow">
              <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
               <span class="mr-2 d-none d-lg-inline text-gray-600 small"><?= strtoupper($_SESSION['PRENOM_USER']." ".$_SESSION['NOM_USER']) ?></span>
                <img class="img-profile rounded-circle"src="<?php echo $_SESSION['PHOTO_USER'] ?>">
              </a>
              <!-- Dropdown - User Information -->
              <div class="dropdown-menu dropdown-menu-right shadow animated--grow-in" aria-labelledby="userDropdown">
                <a class="dropdown-item" href="Profil">
                  <i class="fas fa-user fa-pulse fa-sm fa-fw mr-2"></i>
                  Profil
                </a>
                <a class="dropdown-item" href="modification-utilisateur?id_user=<?=$_SESSION['ID_USER']?>">
                <i class="fas fa-cog fa-pulse"></i>
                  Paramètres
                </a>
                <a class="dropdown-item" href="modify-password?id_user=<?=$_SESSION['ID_USER']?>">
                  <i class="fas fa-edit fa-pulse fa-sm fa-fw mr-2 "></i>
                  Changement du mot de passe
                </a>
                <a class="dropdown-item" href="modify-photo?id_user=<?= $_SESSION['ID_USER']?>">
                  <i class="fas fa-images fa-pulse fa-sm fa-fw mr-2 "></i>
                  Modifier la Photo de Profil
                </a>
                <div class="dropdown-divider"></div>
                <a class="dropdown-item" href="#" data-toggle="modal" data-target="#logoutModal">
                  <i class="fas fa-sign-out-alt fa-pulse fa-pulse fa-sm fa-fw mr-2 "></i>
                  Se déconnecter
                </a>
              </div>
            </li>

          </ul>

        </nav>