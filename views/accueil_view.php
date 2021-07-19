
<?php include('includes/header.php')?>

<div class="container">

    <div class="card o-hidden border-0 shadow-lg my-5">
      <div class="card-body p-2">
        <!-- Nested Row within Card Body -->
        <div class="row">
          <div class="col-lg-1 d-none d-lg-block">
          </div>
          <div class="col-lg-10">
            <div class="p-5">
              <div class="text-center">
                <h1 class="h1 text-gray-900 mb-4">
                TABLEAU DE BORD DU LOGICIEL DE GESTION DES ASSOCIATIONS AFFILIEES <br> A LA MAIRIE DE PORT-BOUËT <br><i class="fas fa-handshake fa-2x text-gray-300"></i></h1>
              </div>
            </div>
             <div class="row">

            <div class="col-xl-3 col-md-6 mb-4">
              <div class="card border-left-primary  shadow h-100 py-2">
                <div class="card-body">
                  <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                     <a href="liste-association"> <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">NOMBRE D'ASSOCIATION</div></a>
                      <div class="h5 mb-0 font-weight-bold text-gray-800"><?= $nombreAssociation[0]['nbrAssociation'] ?></div>
                    </div>
                    <div class="col-auto">
                      <i class="fas fa-clipboard-list fa-2x text-gray-300"></i>
                    </div>
                  </div>
                </div>
              </div>
            </div>
            <div class="col-xl-3 col-md-6 mb-4">
              <div class="card border-left-info shadow h-100 py-2">
                <div class="card-body">
                  <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                     <a href="liste-declare"><div class="text-xs font-weight-bold text-info text-uppercase mb-1">ASSOCIATION DECLAREE</div></a>
                      <div class="row no-gutters align-items-center">
                        <div class="col-auto">
                          <div class="h5 mb-0 mr-3 font-weight-bold text-gray-800"><?= $nombreDeclare[0]['nombre'] ?></div>
                        </div>
                        <div class="col">
                          <div class="progress progress-sm mr-2">
                            <div class="progress-bar bg-info" role="progressbar" style="width: <?= $pdeclare ?>%" aria-valuenow="50" aria-valuemin="0" aria-valuemax="100"></div>
                          </div>
                        </div>
                      </div>
                    </div>
                    <div class="col-auto">
                      <i class="fas fa-handshake fa-2x text-gray-300"></i>
                    </div>
                  </div>
                </div>
              </div>
            </div>
           <div class="col-xl-3 col-md-6 mb-4">
              <div class="card border-left-warning shadow h-100 py-2">
                <div class="card-body">
                  <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                      <a href="liste-non-declare"><div class="text-xs font-weight-bold text-warning text-uppercase mb-1">ASSOCIATION NON DECLAREE</div></a>
                      <div class="row no-gutters align-items-center">
                        <div class="col-auto">
                          <div class="h5 mb-0 mr-3 font-weight-bold text-gray-800"><?= $nombreNonDeclare[0]['nombre'] ?></div>
                        </div>
                        <div class="col">
                          <div class="progress progress-sm mr-2">
                            <div class="progress-bar bg-warning" role="progressbar" style="width: <?= $pnondeclare ?>%" aria-valuenow="50" aria-valuemin="0" aria-valuemax="100"></div>
                          </div>
                        </div>
                      </div>
                    </div>
                    <div class="col-auto">
                      <i class="fas fa-list-ol fa-2x text-gray-300"></i>
                    </div>
                  </div>
                </div>
              </div>
            </div>
            <!-- Earnings (Monthly) Card Example -->
            <div class="col-xl-3 col-md-6 mb-4">
              <div class="card border-left-success shadow h-100 py-2">
                <div class="card-body">
                  <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                      <a href="liste-ong"><div class="text-xs font-weight-bold text-success text-uppercase mb-1">ASSOCIATIONS ONG</div></a>
                      <div class="h5 mb-0 font-weight-bold text-gray-800"><?= $nombreONG[0]['nombre'] ?></div>
                    </div>
                    <div class="col-auto">
                      <i class="fas fa-heart fa-2x text-gray-300"></i>
                    </div>
                  </div>
                </div>
              </div>
            </div>

            <!-- Earnings (Monthly) Card Example -->
            <div class="col-xl-3 col-md-6 mb-4">
              <div class="card border-left-primary shadow h-100 py-2">
                <div class="card-body">
                  <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                     <a href="liste-mixte"> <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">ASSOCIATIONS MIXTES</div></a>
                      <div class="h5 mb-0 font-weight-bold text-gray-800"><?= $nombreMIXTE[0]['nombre'] ?></div> 
                    </div>
                    <div class="col-auto">
                      <i class="fas fa-male fa-2x text-gray-300"></i>
                      <i class="fas fa-female fa-2x text-gray-300"></i>
                    </div>
                  </div>
                </div>
              </div>
            </div>

            <!-- Pending Requests Card Example -->
            <div class="col-xl-3 col-md-6 mb-4">
              <div class="card border-left-info shadow h-100 py-2">
                <div class="card-body">
                  <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                      <a href="liste-feminine"><div class="text-xs font-weight-bold text-info text-uppercase mb-1">ASSOCIATIONS FEMINIMES</div></a>
                      <div class="h5 mb-0 font-weight-bold text-gray-800"><?= $nombreFEMININE[0]['nombre'] ?></div>
                    </div>
                    <div class="col-auto">
                      <i class="fas fa-female fa-2x text-gray-300"></i>
                       <i class="fas fa-female fa-2x text-gray-300"></i>
                    </div>
                  </div>
                </div>
              </div>
            </div>

            <div class="col-xl-3 col-md-6 mb-4">
              <div class="card border-left-warning shadow h-100 py-2">
                <div class="card-body">
                  <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                      <a href="liste-mutuelle"><div class="text-xs font-weight-bold text-warning text-uppercase mb-1">ASSOCIATIONS MUTUELLE</div></a>
                      <div class="h5 mb-0 font-weight-bold text-gray-800"><?= $nombreMUTUELLE[0]['nombre'] ?></div>
                    </div>
                    <div class="col-auto">
                      <i class="fas fa-female fa-2x text-gray-300"></i>
                       <i class="fas fa-female fa-2x text-gray-300"></i>
                    </div>
                  </div>
                </div>
              </div>
            </div>

            <div class="col-xl-3 col-md-6 mb-4">
              <div class="card border-left-success shadow h-100 py-2">
                <div class="card-body">
                  <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                     <a href="liste-social"> <div class="text-xs font-weight-bold text-success text-uppercase mb-1">DOMAINE : SOCIAL</div></a>
                      <div class="h5 mb-0 font-weight-bold text-gray-800"><?= $nombreSOCIAL[0]['nombre'] ?></div>
                    </div>
                    <div class="col-auto">
                      <i class="fas fa-question fa-2x text-gray-300"></i>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
            </div>
          </div>
        </div>
      </div>
    </div>

  </div>

<?php include('includes/footer.php')?>