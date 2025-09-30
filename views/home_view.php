   <?php include('includes/header.php')?>
    <!--main content start-->
    <section id="main-content">
      <section class="wrapper">
        <div class="row">
          <div class="col-lg-9 main-chart">
            <!--CUSTOM CHART START -->
            
            <div class="chart">
            <h2 style="font-size: 38px;">ANNEE SCOLAIRE : <b><?php echo scolaire(); ?></b></h2>
            <h2 style="font-size: 38px; color:red;"><?php echo info(); ?></h2>
             <h2 style="font-size: 78px;"><?=$ECOLE[0]["GROUPE_ECOLE"] ?> <br> <b >~~<span style="color: orange;"><?=$ECOLE[0]["NOM_ECOLE"] ?></span>~~</b></h2>
            </div>
            <!--custom chart end-->
            <div class="border-head">
              <h3  style="color: #1c9ca7;font-size: 40px;">ESPACE MATERNELLE</h3>
            </div>
            <div class="row mt">
              <!-- SERVER STATUS PANELS -->
              <div class="col-md-4 col-sm-4 mb">
                <div class="grey-panel pn donut-chart">
                  <div class="grey-header">
                    <h5>Effectif Petite Section</h5>
                  </div>
                  <canvas id="serverstatus01" height="120" width="120"></canvas>
                  <script>
                    var doughnutData = [{
                        value: <?= $GARCON_PETITE[0]['nombre'] ?>,
                        color: "#FF6B6B"
                      },
                      {
                        value: <?= $FILLE_PETITE[0]['nombre'] ?>,
                        color: "#fdfdfd"
                      }
                    ];
                    var myDoughnut = new Chart(document.getElementById("serverstatus01").getContext("2d")).Doughnut(doughnutData);
                  </script>
                  <div class="row" >
                    <div class="col-sm-6 col-xs-6 goleft ">
                      <h4>Garçon : <?= $GARCON_PETITE[0]['nombre'] ?><br/>Fille : <?= $FILLE_PETITE[0]['nombre'] ?> <br> Total: <?= $GARCON_PETITE[0]['nombre']+$FILLE_PETITE[0]['nombre'] ?></h4>
                    </div>
                  </div>
                </div>
                <!-- /grey-panel -->
              </div>
              <!-- /col-md-4-->
              <div class="col-md-4 col-sm-4 mb">
                <div class="darkblue-panel pn">
                  <div class="darkblue-header">
                    <h5>Effectif Moyenne Section</h5>
                  </div>
                  <canvas id="serverstatus02" height="120" width="120"></canvas>
                  <script>
                    var doughnutData = [{
                        value: <?= $GARCON_MOYENNE[0]['nombre'] ?>,
                        color: "#1c9ca7"
                      },
                      {
                        value: <?= $FILLE_MOYENNE[0]['nombre'] ?>,
                        color: "#f68275"
                      }
                    ];
                    var myDoughnut = new Chart(document.getElementById("serverstatus02").getContext("2d")).Doughnut(doughnutData);
                  </script>
                  <footer>
                    <div class="row" >
                    <div class="col-sm-6 col-xs-6 goleft ">
                       <h4>Garçon : <?= $GARCON_MOYENNE[0]['nombre'] ?><br/>Fille : <?= $FILLE_MOYENNE[0]['nombre'] ?> <br> Total: <?= $GARCON_MOYENNE[0]['nombre']+$FILLE_MOYENNE[0]['nombre'] ?></h4>
                    </div>
                  </div>
                  </footer>
                </div>
                <!--  /darkblue panel -->
                
              </div>
              
              <!-- /col-md-4 -->
              <div class="col-md-4 col-sm-4 mb">
                <div class="green-panel pn">
                  <div class="green-header">
                    <h5>Effectif Grande Section</h5>
                  </div>
                  <canvas id="serverstatus03" height="120" width="120"></canvas>
                  <script>
                    var doughnutData = [{
                        value: <?= $GARCON_GRANDE[0]['nombre'] ?>,
                        color: "#2b2b"
                      },
                      {
                        value: <?= $FILLE_GRANDE[0]['nombre'] ?>,
                        color: "#2bd"
                      }
                    ];
                    var myDoughnut = new Chart(document.getElementById("serverstatus03").getContext("2d")).Doughnut(doughnutData);
                  </script>
                  <div class="row" >
                    <div class="col-sm-6 col-xs-6 goleft ">
                    <h4>Garçon : <?= $GARCON_GRANDE[0]['nombre'] ?><br/>Fille : <?= $FILLE_GRANDE[0]['nombre'] ?> <br> Total: <?= $GARCON_GRANDE[0]['nombre']+$FILLE_GRANDE[0]['nombre'] ?></h4>
                    </div>
                  </div>
                </div>
              </div>
              <!-- /col-md-4 -->
            </div>
            
            <h4 style="margin-left: 10px; background:orange; color:white;">Scolarité :  <?= $total_maternelle[0]['total']." CFA"?>; Frais Annexes & Inscription : <?= $totalAnnexe_maternelle[0]['total']." CFA"?> ; Fournitures : <?= $totalFourniture_maternelle[0]['total']." CFA"?></h4>
           
           <table class="table table-hover right-divider hidden-sm hidden-xs">
                           <hr>
                           <thead>
                             <tr>
                             <th style= "text-align: center; vertical-align: middle; "></th>
                              <th style= "text-align: center; vertical-align: middle; ">Scolarite</th>
                               <th style= "text-align: center; vertical-align: middle; ">Annexe & Inscription</th>
                               <th style= "text-align: center; vertical-align: middle; ">Fourniture</th>
                               <th style= "text-align: center; vertical-align: middle; ">Cantine</th>
                            
                             </tr>
                           </thead>
                           <tbody>
                           
                       <tr >  
                         <td style= "text-align: center; vertical-align: middle; ">Montant Total</td>
                         <td style= "text-align: center; vertical-align: middle; "><?= number_format($totalAnneeScolarite_maternelle[0]['total'],0,'','.')." CFA"?></td>
                         <td style= "text-align: center; vertical-align: middle; "><?= number_format($totalAnneeAnnexe_maternelle[0]['total'],0,'','.')." CFA"?></td>
                         <td style= "text-align: center; vertical-align: middle; ">XXX CFA</td>
                         <td style= "text-align: center; vertical-align: middle; ">XXX CFA</td>
                    
                       </tr>
                       <tr >  
                         <td style= "text-align: center; vertical-align: middle; ">Versement</td>
                         <td style= "text-align: center; vertical-align: middle; "><?= number_format($total_maternelle[0]['total'],0,'','.')." CFA"?></td>
                         <td style= "text-align: center; vertical-align: middle; "><?= number_format($totalAnnexe_maternelle[0]['total'],0,'','.')." CFA"?></td>
                         <td style= "text-align: center; vertical-align: middle; "><?= number_format($totalFourniture_maternelle[0]['total'],0,'','.')." CFA"?></td>
                         <td style= "text-align: center; vertical-align: middle; "><?= number_format($totalCantine_maternelle[0]['total'],0,'','.')." CFA"?></td>
                         
                       </tr>
                       <tr >  
                         <td style= "text-align: center; vertical-align: middle; ">Reste</td>
                         <td style= "text-align: center; vertical-align: middle; "><?= number_format($totalAnneeScolarite_maternelle[0]['total']-$total_maternelle[0]['total'],0,'','.')." CFA"?></td>
                         <td style= "text-align: center; vertical-align: middle; "><?= number_format($totalAnneeAnnexe_maternelle[0]['total']-$totalAnnexe_maternelle[0]['total'],0,'','.')." CFA"?></td>
                         <td style= "text-align: center; vertical-align: middle; ">XXX CFA</td>
                         <td style= "text-align: center; vertical-align: middle; ">XXX CFA</td>
                
                       </tr>
                           </tbody>
                         </table>
            <div class="border-head">
              <h3 style="color: #1c9ca7;font-size: 40px;">ESPACE PRIMAIRE</h3>
            </div>
            
            <div class="row mt">
              <!-- SERVER STATUS PANELS -->
              <div class="col-md-4 col-sm-4 mb">
                <div class="grey-panel pn donut-chart">
                  <div class="grey-header">
                    <h5>Effectif CP1</h5>
                  </div>
                      
                  <div class="row" >
                    <div class="col-sm-6 col-xs-6 goleft ml-20 ">
                      <button type="submit" name="listeInactive" id="listeInactive" class=" btn btn-sm btn btn-danger">Garçons : <b><?= $GARCON_CP1[0]['nombre'] ?></b> | Filles : <b> <?= $FILLE_CP1[0]['nombre'] ?></b></button><br><br>
                      <button type="submit" name="listeInactive" id="listeInactive" class=" btn btn-sm btn btn-info">Total : <b><?= $GARCON_CP1[0]['nombre'] + $FILLE_CP1[0]['nombre']  ?> </b></button><br><br>
                      <button type="submit" name="listeInactive" id="listeInactive" class=" btn btn-sm btn btn-success"> Garçon : Nationalité { Ivoiriens : <b><?= $IVOIRIEN_GARCON_CP1[0]['nombre'] ?></b> | Etrangers : <b><?= $ETRANGER_GARCON_CP1[0]['nombre'] ?></b> }</button><br><br>
                      <button type="submit" name="listeInactive" id="listeInactive" class=" btn btn-sm btn btn-warning"> Fille : Nationalité { Ivoiriennes : <b><?= $IVOIRIEN_FILLE_CP1[0]['nombre'] ?></b> | Etrangère : <b><?= $ETRANGER_FILLE_CP1[0]['nombre'] ?></b> }</button>
                    </div>
                  </div>
                </div>
                <!-- /grey-panel -->
              </div>
              <!-- /col-md-4-->
              <div class="col-md-4 col-sm-4 mb">
                <div class="grey-panel pn donut-chart">
                  <div class="grey-header">
                    <h5>Effectif CP2</h5>
                  </div>
                      
                  <div class="row" >
                    <div class="col-sm-6 col-xs-6 goleft ml-20 ">
                      <button type="submit" name="listeInactive" id="listeInactive" class=" btn btn-sm btn btn-danger">Garçons : <b><?= $GARCON_CP2[0]['nombre'] ?></b> | Filles : <b> <?= $FILLE_CP2[0]['nombre'] ?></b></button><br><br>
                      <button type="submit" name="listeInactive" id="listeInactive" class=" btn btn-sm btn btn-info">Total : <b><?= $GARCON_CP2[0]['nombre'] + $FILLE_CP2[0]['nombre']  ?> </b></button><br><br>
                      <button type="submit" name="listeInactive" id="listeInactive" class=" btn btn-sm btn btn-success"> Garçon : Nationalité { Ivoiriens : <b><?= $IVOIRIEN_GARCON_CP2[0]['nombre'] ?></b> | Etrangers : <b><?= $ETRANGER_GARCON_CP2[0]['nombre'] ?></b> }</button><br><br>
                      <button type="submit" name="listeInactive" id="listeInactive" class=" btn btn-sm btn btn-warning"> Fille : Nationalité { Ivoiriennes : <b><?= $IVOIRIEN_FILLE_CP2[0]['nombre'] ?></b> | Etrangère : <b><?= $ETRANGER_FILLE_CP2[0]['nombre'] ?></b> }</button>
                    </div>
                  </div>
                </div>
                <!-- /grey-panel -->
              </div>
              <!-- /col-md-4 -->
              <div class="col-md-4 col-sm-4 mb">
                <div class="grey-panel pn donut-chart">
                  <div class="grey-header">
                    <h5>Effectif CE1</h5>
                  </div>
                      
                  <div class="row" >
                    <div class="col-sm-6 col-xs-6 goleft ml-20 ">
                      <button type="submit" name="listeInactive" id="listeInactive" class=" btn btn-sm btn btn-danger">Garçons : <b><?= $GARCON_CE1[0]['nombre'] ?></b> | Filles : <b> <?= $FILLE_CE1[0]['nombre'] ?></b></button><br><br>
                      <button type="submit" name="listeInactive" id="listeInactive" class=" btn btn-sm btn btn-info">Total : <b><?= $GARCON_CE1[0]['nombre'] + $FILLE_CE1[0]['nombre']  ?> </b></button><br><br>
                      <button type="submit" name="listeInactive" id="listeInactive" class=" btn btn-sm btn btn-success"> Garçon : Nationalité { Ivoiriens : <b><?= $IVOIRIEN_GARCON_CE1[0]['nombre'] ?></b> | Etrangers : <b><?= $ETRANGER_GARCON_CE1[0]['nombre'] ?></b> }</button><br><br>
                      <button type="submit" name="listeInactive" id="listeInactive" class=" btn btn-sm btn btn-warning"> Fille : Nationalité { Ivoiriennes : <b><?= $IVOIRIEN_FILLE_CE1[0]['nombre'] ?></b> | Etrangère : <b><?= $ETRANGER_FILLE_CE1[0]['nombre'] ?></b> }</button>
                    </div>
                  </div>
                </div>
                <!-- /grey-panel -->
              </div>
              <!-- /col-md-4 -->
            </div>

            <div class="row mt">
              <!-- SERVER STATUS PANELS -->
              <div class="col-md-4 col-sm-4 mb">
                <div class="grey-panel pn donut-chart">
                  <div class="grey-header">
                    <h5>Effectif CE2</h5>
                  </div>
                      
                  <div class="row" >
                    <div class="col-sm-6 col-xs-6 goleft ml-20 ">
                    <button type="submit" name="listeInactive" id="listeInactive" class=" btn btn-sm btn btn-danger">Garçons : <b><?= $GARCON_CE2[0]['nombre'] ?></b> | Filles : <b> <?= $FILLE_CE2[0]['nombre'] ?></b></button><br><br>
                      <button type="submit" name="listeInactive" id="listeInactive" class=" btn btn-sm btn btn-info">Total : <b><?= $GARCON_CE2[0]['nombre'] + $FILLE_CE2[0]['nombre']  ?> </b></button><br><br>
                      <button type="submit" name="listeInactive" id="listeInactive" class=" btn btn-sm btn btn-success"> Garçon : Nationalité { Ivoiriens : <b><?= $IVOIRIEN_GARCON_CE2[0]['nombre'] ?></b> | Etrangers : <b><?= $ETRANGER_GARCON_CE2[0]['nombre'] ?></b> }</button><br><br>
                      <button type="submit" name="listeInactive" id="listeInactive" class=" btn btn-sm btn btn-warning"> Fille : Nationalité { Ivoiriennes : <b><?= $IVOIRIEN_FILLE_CE2[0]['nombre'] ?></b> | Etrangère : <b><?= $ETRANGER_FILLE_CE2[0]['nombre'] ?></b> }</button>
                    </div>
                  </div>
                </div>
                <!-- /grey-panel -->
              </div>
              <!-- /col-md-4-->
              <div class="col-md-4 col-sm-4 mb">
                <div class="grey-panel pn donut-chart">
                  <div class="grey-header">
                    <h5>Effectif CM1</h5>
                  </div>
                      
                  <div class="row" >
                    <div class="col-sm-6 col-xs-6 goleft ml-20 ">
                    <button type="submit" name="listeInactive" id="listeInactive" class=" btn btn-sm btn btn-danger">Garçons : <b><?= $GARCON_CM1[0]['nombre'] ?></b> | Filles : <b> <?= $FILLE_CM1[0]['nombre'] ?></b></button><br><br>
                      <button type="submit" name="listeInactive" id="listeInactive" class=" btn btn-sm btn btn-info">Total : <b><?= $GARCON_CM1[0]['nombre'] + $FILLE_CM1[0]['nombre']  ?> </b></button><br><br>
                      <button type="submit" name="listeInactive" id="listeInactive" class=" btn btn-sm btn btn-success"> Garçon : Nationalité { Ivoiriens : <b><?= $IVOIRIEN_GARCON_CM1[0]['nombre'] ?></b> | Etrangers : <b><?= $ETRANGER_GARCON_CM1[0]['nombre'] ?></b> }</button><br><br>
                      <button type="submit" name="listeInactive" id="listeInactive" class=" btn btn-sm btn btn-warning"> Fille : Nationalité { Ivoiriennes : <b><?= $IVOIRIEN_FILLE_CM1[0]['nombre'] ?></b> | Etrangère : <b><?= $ETRANGER_FILLE_CM1[0]['nombre'] ?></b> }</button>
                    </div>
                  </div>
                </div>
                <!-- /grey-panel -->
              </div>
              <!-- /col-md-4 -->
              <div class="col-md-4 col-sm-4 mb">
                <div class="grey-panel pn donut-chart">
                  <div class="grey-header">
                    <h5>Effectif CM2</h5>
                  </div>
                      
                  <div class="row" >
                    <div class="col-sm-6 col-xs-6 goleft ml-20 ">
                    <button type="submit" name="listeInactive" id="listeInactive" class=" btn btn-sm btn btn-danger">Garçons : <b><?= $GARCON_CM2[0]['nombre'] ?></b> | Filles : <b> <?= $FILLE_CM2[0]['nombre'] ?></b></button><br><br>
                      <button type="submit" name="listeInactive" id="listeInactive" class=" btn btn-sm btn btn-info">Total : <b><?= $GARCON_CM2[0]['nombre'] + $FILLE_CM2[0]['nombre']  ?> </b></button><br><br>
                      <button type="submit" name="listeInactive" id="listeInactive" class=" btn btn-sm btn btn-success"> Garçon : Nationalité { Ivoiriens : <b><?= $IVOIRIEN_GARCON_CM2[0]['nombre'] ?></b> | Etrangers : <b><?= $ETRANGER_GARCON_CM2[0]['nombre'] ?></b> }</button><br><br>
                      <button type="submit" name="listeInactive" id="listeInactive" class=" btn btn-sm btn btn-warning"> Fille : Nationalité { Ivoiriennes : <b><?= $IVOIRIEN_FILLE_CM2[0]['nombre'] ?></b> | Etrangère : <b><?= $ETRANGER_FILLE_CM2[0]['nombre'] ?></b> }</button>
                    </div>
                  </div>
                </div>
                <!-- /grey-panel -->
              </div>
              <!-- /col-md-4 -->
            </div>
            <!-- /row -->

              <h4 style="margin-left: 10px; background:orange; color:white;">Scolarité :  <?= $total[0]['total']." CFA"?>; Frais Annexes & Inscription : <?= $totalAnnexe[0]['total']." CFA"?> ; Fournitures : <?= $totalFourniture[0]['total']." CFA"?></h4>
           
<table class="table table-hover right-divider hidden-sm hidden-xs">
                <hr>
                <thead>
                  <tr>
	                <th style= "text-align: center; vertical-align: middle; "></th>
                   <th style= "text-align: center; vertical-align: middle; ">Scolarite</th>
                    <th style= "text-align: center; vertical-align: middle; ">Annexe & Inscription</th>
                    <th style= "text-align: center; vertical-align: middle; ">Fourniture</th>
		                <th style= "text-align: center; vertical-align: middle; ">Cantine</th>
                    <th style= "text-align: center; vertical-align: middle; ">Droit d'examen (CM2)</th>
                  </tr>
                </thead>
                <tbody>
                
            <tr >  
              <td style= "text-align: center; vertical-align: middle; ">Montant Total</td>
              <td style= "text-align: center; vertical-align: middle; "><?= number_format($totalAnneeScolarite[0]['total'],0,'','.')." CFA"?></td>
              <td style= "text-align: center; vertical-align: middle; "><?= number_format($totalAnneeAnnexe[0]['total'],0,'','.')." CFA"?></td>
              <td style= "text-align: center; vertical-align: middle; ">XXX CFA</td>
              <td style= "text-align: center; vertical-align: middle; ">XXX CFA</td>
              <td style= "text-align: center; vertical-align: middle; "><?= number_format($totalDroitAn,0,'','.')." CFA"?></td>
            </tr>
            <tr >  
              <td style= "text-align: center; vertical-align: middle; ">Versement</td>
              <td style= "text-align: center; vertical-align: middle; "><?= number_format($total[0]['total'],0,'','.')." CFA"?></td>
              <td style= "text-align: center; vertical-align: middle; "><?= number_format($totalAnnexe[0]['total'],0,'','.')." CFA"?></td>
              <td style= "text-align: center; vertical-align: middle; "><?= number_format($totalFourniture[0]['total'],0,'','.')." CFA"?></td>
              <td style= "text-align: center; vertical-align: middle; "><?= number_format($totalCantine[0]['total'],0,'','.')." CFA"?></td>
              <td style= "text-align: center; vertical-align: middle; "><?= number_format($totalDroit[0]['total'],0,'','.')." CFA"?></td>
            </tr>
            <tr >  
              <td style= "text-align: center; vertical-align: middle; ">Reste</td>
              <td style= "text-align: center; vertical-align: middle; "><?= number_format($totalAnneeScolarite[0]['total']-$total[0]['total'],0,'','.')." CFA"?></td>
              <td style= "text-align: center; vertical-align: middle; "><?= number_format($totalAnneeAnnexe[0]['total']-$totalAnnexe[0]['total'],0,'','.')." CFA"?></td>
              <td style= "text-align: center; vertical-align: middle; ">XXX CFA</td>
              <td style= "text-align: center; vertical-align: middle; ">XXX CFA</td>
              <td style= "text-align: center; vertical-align: middle; "><?= number_format($totalDroitAn-$totalDroit[0]['total'],0,'','.')." CFA"?></td>
            </tr>
                </tbody>
              </table>
            <!-- /row -->
          </div>
          <!-- /col-lg-9 END SECTION MIDDLE -->
          <!-- **********************************************************************************************************************************************************
              RIGHT SIDEBAR CONTENT
              *********************************************************************************************************************************************************** -->
          <div class="col-lg-3 ds">
            <!--COMPLETED ACTIONS DONUTS CHART-->
            <div class="donut-main">
              <h4>EFFECTIF TOTAL DE <?php echo scolaire(); ?> MATERNELLE</h4>
                     <button type="submit" name="listeInactive" id="listeInactive" class=" btn btn-sm btn btn-danger">Garçons : <b><?= $GARCON_PETITE[0]['nombre'] + $GARCON_MOYENNE[0]['nombre'] +$GARCON_GRANDE[0]['nombre']?></b> | Filles : <b> <?= $FILLE_PETITE[0]['nombre']+$FILLE_MOYENNE[0]['nombre']+$FILLE_GRANDE[0]['nombre']?></b></button><br><br>
                      <button type="submit" name="listeInactive" id="listeInactive" class=" btn btn-sm btn btn-info">Total : <b><?= $GARCON_PETITE[0]['nombre'] + $GARCON_MOYENNE[0]['nombre'] +$GARCON_GRANDE[0]['nombre']+ $FILLE_PETITE[0]['nombre']+$FILLE_MOYENNE[0]['nombre']+$FILLE_GRANDE[0]['nombre'] ?> </b></button><br><br>
                      <button type="submit" name="listeInactive" id="listeInactive" class=" btn btn-sm btn btn-success"> Garçon : Nationalité { Ivoiriens : <b><?= $IVOIRIEN_GARCON_PETITE[0]['nombre']+$IVOIRIEN_GARCON_MOYENNE[0]['nombre']+$IVOIRIEN_GARCON_GRANDE[0]['nombre'] ?></b> | Etrangers : <b><?= $ETRANGER_GARCON_PETITE[0]['nombre'] + $ETRANGER_GARCON_MOYENNE[0]['nombre']+$ETRANGER_GARCON_GRANDE[0]['nombre']?></b> }</button><br><br>
                      <button type="submit" name="listeInactive" id="listeInactive" class=" btn btn-sm btn btn-warning"> Fille : Nationalité { Ivoiriennes : <b><?= $IVOIRIEN_FILLE_PETITE[0]['nombre'] +$IVOIRIEN_FILLE_MOYENNE[0]['nombre']+$IVOIRIEN_FILLE_GRANDE[0]['nombre'] ?></b> | Etrangère : <b><?= $ETRANGER_FILLE_PETITE[0]['nombre'] +$ETRANGER_FILLE_MOYENNE[0]['nombre']+$ETRANGER_FILLE_GRANDE[0]['nombre']?></b> }</button>
            </div>
            <hr>
            <div class="donut-main">
              <h4>EFFECTIF TOTAL DE <?php echo scolaire(); ?> PRIMAIRE</h4>
                     <button type="submit" name="listeInactive" id="listeInactive" class=" btn btn-sm btn btn-danger">Garçons : <b><?= $GARCON_CP1[0]['nombre'] + $GARCON_CP2[0]['nombre'] +$GARCON_CE1[0]['nombre'] + $GARCON_CE2[0]['nombre']+$GARCON_CM1[0]['nombre']+$GARCON_CM2[0]['nombre'] ?></b> | Filles : <b> <?= $FILLE_CP1[0]['nombre']+$FILLE_CP2[0]['nombre']+$FILLE_CE1[0]['nombre']+$FILLE_CE2[0]['nombre']+$FILLE_CM1[0]['nombre']+$FILLE_CM2[0]['nombre'] ?></b></button><br><br>
                      <button type="submit" name="listeInactive" id="listeInactive" class=" btn btn-sm btn btn-info">Total : <b><?= $GARCON_CP1[0]['nombre'] + $GARCON_CP2[0]['nombre'] +$GARCON_CE1[0]['nombre'] + $GARCON_CE2[0]['nombre']+$GARCON_CM1[0]['nombre']+$GARCON_CM2[0]['nombre'] + $FILLE_CP1[0]['nombre']+$FILLE_CP2[0]['nombre']+$FILLE_CE1[0]['nombre']+$FILLE_CE2[0]['nombre']+$FILLE_CM1[0]['nombre']+$FILLE_CM2[0]['nombre'] ?> </b></button><br><br>
                      <button type="submit" name="listeInactive" id="listeInactive" class=" btn btn-sm btn btn-success"> Garçon : Nationalité { Ivoiriens : <b><?= $IVOIRIEN_GARCON_CP1[0]['nombre']+$IVOIRIEN_GARCON_CP2[0]['nombre']+$IVOIRIEN_GARCON_CE1[0]['nombre']+$IVOIRIEN_GARCON_CE2[0]['nombre']+$IVOIRIEN_GARCON_CM1[0]['nombre']+$IVOIRIEN_GARCON_CM2[0]['nombre'] ?></b> | Etrangers : <b><?= $ETRANGER_GARCON_CP1[0]['nombre'] + $ETRANGER_GARCON_CP2[0]['nombre']+$ETRANGER_GARCON_CE1[0]['nombre']+$ETRANGER_GARCON_CE2[0]['nombre']+$ETRANGER_GARCON_CM1[0]['nombre']+$ETRANGER_GARCON_CM2[0]['nombre']?></b> }</button><br><br>
                      <button type="submit" name="listeInactive" id="listeInactive" class=" btn btn-sm btn btn-warning"> Fille : Nationalité { Ivoiriennes : <b><?= $IVOIRIEN_FILLE_CP1[0]['nombre'] +$IVOIRIEN_FILLE_CP2[0]['nombre']+$IVOIRIEN_FILLE_CE1[0]['nombre']+$IVOIRIEN_FILLE_CE2[0]['nombre']+$IVOIRIEN_FILLE_CM1[0]['nombre']+$IVOIRIEN_FILLE_CM2[0]['nombre'] ?></b> | Etrangère : <b><?= $ETRANGER_FILLE_CP1[0]['nombre'] +$ETRANGER_FILLE_CP2[0]['nombre']+$ETRANGER_FILLE_CE1[0]['nombre']+$ETRANGER_FILLE_CE2[0]['nombre']+$ETRANGER_FILLE_CM1[0]['nombre']+$ETRANGER_FILLE_CM2[0]['nombre'] ?></b> }</button>
            </div>
            <hr>
            <div class="donut-main">
            <h4>TOTAL DE : <?php echo scolaire(); ?></h4>
            <button type="submit" name="listeInactive" id="listeInactive" class=" btn btn-sm btn btn-dark">Garçons : <b><?= $GARCON_CP1[0]['nombre'] + $GARCON_CP2[0]['nombre'] +$GARCON_CE1[0]['nombre'] + $GARCON_CE2[0]['nombre']+$GARCON_CM1[0]['nombre']+$GARCON_CM2[0]['nombre'] +$GARCON_PETITE[0]['nombre'] + $GARCON_MOYENNE[0]['nombre'] +$GARCON_GRANDE[0]['nombre']?></b> | Filles : <b> <?= $FILLE_PETITE[0]['nombre']+$FILLE_MOYENNE[0]['nombre']+$FILLE_GRANDE[0]['nombre']+$FILLE_CP1[0]['nombre']+$FILLE_CP2[0]['nombre']+$FILLE_CE1[0]['nombre']+$FILLE_CE2[0]['nombre']+$FILLE_CM1[0]['nombre']+$FILLE_CM2[0]['nombre']?></b></button><br><br>
           </div>
           
            <table class="table table-hover right-divider hidden-sm hidden-xs">
                     
                           <thead>
                             <tr>
                             <th style= "text-align: center; vertical-align: middle; "></th>
                              <th style= "text-align: center; vertical-align: middle; ">Scolarite</th>
                               <th style= "text-align: center; vertical-align: middle; ">Annexe & Inscription</th>
                          
      
                             </tr>
                           </thead>
                           <tbody>
                           
                       <tr >  
                       <?php $totalScolarite = $totalAnneeScolarite[0]['total'] + $totalAnneeScolarite_maternelle[0]['total']?>
                       <?php $totalAnnexe =$totalAnneeAnnexe[0]['total']+$totalAnneeAnnexe_maternelle[0]['total']?>
                         <td style= "text-align: center; vertical-align: middle; ">Total </td>
                         <td style= "text-align: center; vertical-align: middle; "><?=number_format($totalScolarite,0,'','.')." CFA"?></td>
                         <td style= "text-align: center; vertical-align: middle; "><?= number_format($totalAnnexe,0,'','.')." CFA"?></td>
                         
                         
                    
                       </tr>
                       <tr >  
                       <?php $totalScolariteVerse = $total[0]['total']+$total_maternelle[0]['total']?>
                       <?php $totalAnnexeVerse = $totalAnnexe[0]['total']+ $totalAnnexe_maternelle[0]['total']?>
                         <td style= "text-align: center; vertical-align: middle; ">Versement</td>
                         <td style= "text-align: center; vertical-align: middle; "><?= number_format($totalScolariteVerse,0,'','.')." CFA"?></td>
                         <td style= "text-align: center; vertical-align: middle; "><?=number_format($totalAnnexeVerse,0,'','.')." CFA"?></td>

                         
                       </tr>
                       <tr >  
                       <?php $totalScolariteReste = $totalAnneeScolarite[0]['total']+$totalAnneeScolarite_maternelle[0]['total']-$total[0]['total']-$total_maternelle[0]['total']?>
                       <?php $totalAnnexeReste = $totalAnneeAnnexe[0]['total'] + $totalAnneeAnnexe_maternelle[0]['total']-$totalAnnexe[0]['total']-$totalAnnexe_maternelle[0]['total']?>
                         <td style= "text-align: center; vertical-align: middle; ">Reste</td>
                         <td style= "text-align: center; vertical-align: middle; "><?= number_format($totalScolariteReste,0,'','.')." CFA"?></td>
                         <td style= "text-align: center; vertical-align: middle; "><?=number_format($totalAnnexeReste,0,'','.')." CFA"?></td>
                       
                
                       </tr>
                           </tbody>
                         </table>
            <div class="desc">
              <div class="thumb">
                <span class="badge bg-theme"><i class="fa fa-clock-o"></i></span>
              </div>
            <div id="calendar" class="mb">
              <div class="panel green-panel no-margin">
                <div class="panel-body">
                  <div id="date-popover" class="popover top" style="cursor: pointer; disadding: block; margin-left: 33%; margin-top: -50px; width: 175px;">
                    <div class="arrow"></div>
                    <h3 class="popover-title" style="disadding: none;"></h3>
                    <div id="date-popover-content" class="popover-content"></div>
                  </div>
                  <div id="my-calendar"><h3 style="font-size: 30px;"><?php echo dateDuJour(); ?></h3> </div>
                </div>
              </div>
            </div>
            <!-- / calendar -->
          </div>
          <!-- /col-lg-3 -->
        </div>
        <!-- /row -->
      </section>
    </section>
    <?php include('includes/footer.php')?>