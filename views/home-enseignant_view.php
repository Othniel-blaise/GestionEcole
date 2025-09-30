<?php include('includes/header.php')?>
    <!--main content start-->
    <section id="main-content">
      <section class="wrapper">
        <div class="row">
          <div class="col-lg-9 main-chart">
            <!--CUSTOM CHART START -->
            
            <div class="chart">
            <h2 style="font-size: 38px;">ANNEE SCOLAIRE : <b><?php echo scolaire(); ?></b></h2>
            <h2 style="font-size: 78px;">TABLEAU DE BORD <br> <b >"<span style="color: orange;">ENSEIGNANT</span>"</b></h2>
            </div>
       
           <table class="table table-hover right-divider hidden-sm hidden-xs">
                <hr>
                <thead>
                  <tr>
	                <th style= "text-align: center; vertical-align: middle; "></th>
                   <th style= "text-align: center; vertical-align: middle; ">Salaire</th>
                    <th style= "text-align: center; vertical-align: middle; ">Avance</th>
                    <th style= "text-align: center; vertical-align: middle; ">Déduction</th>
                    <th style= "text-align: center; vertical-align: middle; ">Prime</th>
		                <th style= "text-align: center; vertical-align: middle; ">Bonus</th>
                  </tr>
                </thead>
                <tbody>
                
            <tr >  
              <td style= "text-align: center; vertical-align: middle; ">Montant Total</td>
              <td style= "text-align: center; vertical-align: middle; " colspan="2"><?= $total_salaire[0]['annuel']." CFA"?></td>
              <td style= "text-align: center; vertical-align: middle; ">XXX</td>
              <td style= "text-align: center; vertical-align: middle; ">XXX</td>
              <td style= "text-align: center; vertical-align: middle; ">XXX</td>
            </tr>
            <tr >  
              <td style= "text-align: center; vertical-align: middle; ">Montant Payé</td>
              <td style= "text-align: center; vertical-align: middle; "><?= $salaire[0]['salaire']." CFA"?></td>
              <td style= "text-align: center; vertical-align: middle; "><?= $avance[0]['avance']." CFA"?></td>
              <td style= "text-align: center; vertical-align: middle; "><?= $deduction[0]['deduction']." CFA"?></td>
              <td style= "text-align: center; vertical-align: middle; "><?= $prime[0]['prime']." CFA"?></td>
              <td style= "text-align: center; vertical-align: middle; "><?= $bonus[0]['bonus']." CFA"?></td>
            </tr>
            <tr >  
              <td style= "text-align: center; vertical-align: middle; ">Reste</td>
              <td style= "text-align: center; vertical-align: middle; " colspan="2"><?= $total_salaire[0]['annuel']-($salaire[0]['salaire']+ $avance[0]['avance'])." CFA"?></td>
              <td style= "text-align: center; vertical-align: middle; ">XXX</td>
              <td style= "text-align: center; vertical-align: middle; ">XXX</td>
              <td style= "text-align: center; vertical-align: middle; ">XXX</td>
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
                  <div id="my-calendar"> <?php echo dateDuJour(); ?></div>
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