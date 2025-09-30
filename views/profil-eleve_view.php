 <?php include('includes/header.php') ?>
    <section id="main-content">
      <section class="wrapper site-min-height">
        <div class="row mt">
          <div class="col-lg-12">
            <div class="row content-panel">
            <h1 style="text-align:center;"> PROFIL DE <span style="color:#6666ff;"><?=mb_strtoupper($infoEleve[0]["NOM"]." ".$infoEleve[0]["PRENOM"])?></span> </h1>
              <div class="col-md-6 profile-text mt mb centered">
                <div class="right-divider hidden-sm hidden-xs">

                <h4><?=$infoEleve[0]["MATRICULE_ECOLE"]?></h4>
                  <h6>MATRICULE ECOLE</h6>
                <h4><?=$infoEleve[0]["MATRICULE_ELEVE"]?></h4>
                  <h6>MATRICULE ELEVE</h6>
                  <h4><?=mb_strtoupper($infoEleve[0]["NOM"]." ".$infoEleve[0]["PRENOM"])?></h4>
                  <h6>NOM & PRENOMS</h6>
		<h4><?=date('d/m/Y',strtotime($infoEleve[0]["DATE_NAISSANCE"] ))." (".date('Y-m-d')-$infoEleve[0]["DATE_NAISSANCE"]." ans)"?></h4>
		<h6>DATE NAISSANCE</h6>
  
                  <h4><?=mb_strtoupper($infoEleve[0]["LIBELLE_SECTION"])?></h4>
                  <h6>CLASSE</h6>
                  <h4><?=mb_strtoupper($salle[0]["LIBELLE_SALLE"])?></h4>
                  <h6>SALLE</h6>
                  <h4><?=mb_strtoupper($infoEleve[0]["NATIONALITE"]."  ".$infoEleve[0]["NATION_ETRAN"])?></h4>
                  <h6>NATIONALITE</h6>
                </div>
              </div>
              <div class="col-md-6 centered">
                <div class="profile-pic">
                  <p><img style="height: 256;" src="<?=$infoEleve[0]["PHOTO"]?>" class="img-circle"></p>
                  <p>
                    <a href="modif-photo?id_eleve=<?= $infoEleve[0]["ID_ELEVE"] ?>" class="btn "><i class="fa fa-edit"></i> Modifier</a>
                  </p>
                </div>
              </div>
              <!-- /col-md-4 -->
            </div>
            <!-- /row -->
          </div>
          <!-- /col-lg-12 -->
          <div class="col-lg-12 mt">
            <div class="row content-panel">
              <div class="panel-heading">
                <ul class="nav nav-tabs nav-justified">
                  <li class="active">
                    <a data-toggle="tab" href="#overview">PAIEMENT</a>
                  </li>
                  <li>
                    <a data-toggle="tab" href="#contact" class="contact-map">INFORMATION SUR L'ENFANT & PARENTS</a>
                  </li>
                  <li>
                    <a data-toggle="tab" href="#edit">AUTRES VERSEMENTS & CANTINES</a>
                  </li>
                </ul>
              </div>
              <!-- /panel-heading -->
              <div class="panel-body">
                <div class="tab-content">
                  <div id="overview" class="tab-pane active">
                    <div class="row">
                      <div class="col-md-6 detailed">
                      	<h4 class="mb"><i class="fa fa-angle-right"></i> AJOUTER UN PAIEMENT</h4>
                        <form action="" method="post">
                        	 <div class="form-group row">
                           <div class="col-sm-5 mb-3 mb-sm-0">
                    <label for="versement">Versement <span style="color: red">*</span></label>
                     <select class="form-control" id="versement" name="versement" palceholder="">
                     <option value="">--------------------------------</option>
                       <?php foreach ($ID_VERSEMENT as $key => $versement): ?>
                            <option value="<?=$versement['ID_VERSEMENT']?>"><?=$versement['LIBELLE_TYPE_VERSEMENT']?></option>
                     <?php endforeach ?>
                     </select>   
                  </div>
                  <div class="col-sm-3 mb-3 mb-sm-0">
                    <label for="montant">Montant <span style="color: red">*</span></label>
                    <input type="text" class="form-control" id="montant" name="montant" placeholder="" value="<?php if(isset($DATE_CREATION)) { echo $DATE_CREATION; }?>">
                  </div>
                  <div class="col-sm-4">
                    <label for="date_paiement">Date <span style="color: red">*</span></label>
                    <input type="date" class="form-control " id="date_paiement" name="date_paiement"placeholder="" value="<?php if(isset($NUM_DACPH)) { echo $NUM_DACPH; }?>">
                  </div>
                </div>
                 <button type="submit" name="ajoutPaiement" class="btn btn-theme"> Ajouter</button>
                  </form>
                  <div class="popup">
                <div class="popup-content">
                  <form>
                    <img src="assets/img/close.png" class="close">
                    <label>Montant</label>
                    <input type="number" name="" id="" class="form-control">
                    <label>Date</label>
                    <input type="Date" name="" id="" class="form-control">
                    <button class="btn" style="margin-top: 4px;">Modifier</button>
                  </form>
                </div>
                
                
              </div>
              
		
                  </div>
                  <div class="col-md-6">
                       
                      
                       <table class="table table-hover center-divider hidden-sm hidden-xs">
                         <hr>
                         <thead>
                           <tr>
                           <th> </th>
                             <th>Type de Versement</th>
                             <th>Date</th>
                             <th>Montant</th>
                             <th>Reçu</th>
                             <th><i style="color: blue;" class="fa fa-edit"></th>
			     <th><i style="color: red;" class="fa fa-trash"></th>
                           </tr>
                         </thead>
                         <tbody>
                         <?php
                         $i=1;
                     foreach($resultats as $ligne) {
                   ?>
                     <tr >
                     <td><?= $i++ ?></td>
                     <td><?= $ligne['LIBELLE_TYPE_VERSEMENT']?></td>
                       <td><?=date('d/m/Y',strtotime($ligne['DATE_PAIEMENT']))  ?></td>
                       <td><?= $ligne['MONTANT_PAIEMENT'] ?></td>
                       <td >
                        <a  href="recu?ID_PAIEMENT=<?=$ligne['ID_PAIEMENT']?>" target="_blank" ><i style="color: green;" class="fa fa-print"></i></a>
                       </td>
                      <td >
                        <a  href="modif-paiement?ID_PAIEMENT=<?=$ligne['ID_PAIEMENT']?>" ><i style="color: blue;" class="fa fa-edit"></i></a>
                       </td>
			<td >
			<a  href="?ID_PAIEMENT_DELETE=<?=$ligne['ID_PAIEMENT']?>&ID_ELEVE_DELETE=<?=$ligne['ID_ELEVE']?>" ><i style="color: red;" class="fa fa-trash"></i>
			</td>
                     </tr>
                     <?php } ?>
                         </tbody>
                       </table>
                       <table class="table  right-divider hidden-sm hidden-xs">
                         <hr>
                         <thead>
                           <tr>
                             <th>Scolarité</th>
                             <th>Scolarité Versée</th>
                             <th>Reste</th>
                           </tr>
                         </thead>
                         <tbody>
                           <tr>
                            <?php 
                            $scolarite= $infoEleve[0]["SCOLARITE"];
                            $annexes = $infoEleve[0]["FRAIS_ANNEXES"];
                            $versement = $montant[0]['montant'];
                            ?> 
                             <td><button class="btn btn-theme"> <?=  $scolarite ?></button></td>
                             <td><button class="btn btn-success"> <?= $versement ?></button></td>
                             <td><button class="btn btn-warning"> <?=$scolarite-$versement?></button></td>

                             <td><button class="btn">  <a  href="pdf?ID_ELEVE=<?= $infoEleve[0]["ID_ELEVE"] ?>" target="_blank" ><i style="color: blue;" class="fa fa-print"></i> Etat</a> </button></td>
                           </tr>
                         </tbody>
                       </table>
         
                    
         
             </div>
                    </div>
                    <!-- /OVERVIEW -->
                  </div>
                  <!-- /tab-pane -->
                  <div id="contact" class="tab-pane">
                    <div class="row">
                      <div class="col-md-6 right-divider hidden-sm hidden-xs">
                      	<h3><i class="fa fa-angle-right"></i>ELEVE</h3>
                        <div class="row">
                        	<div class="col-md-4">Nom : <br>	<?=strtoupper($infoEleve[0]["NOM"])?></div>
                        	<div class="col-md-4">Prénom : <br>	<?=strtoupper($infoEleve[0]["PRENOM"])?></div>
                        	<div class="col-md-4">Date de Naissance : <br>	<?=$infoEleve[0]["DATE_NAISSANCE"]?></div>
                        </div><br>	
                        <div class="row">
                        	<div class="col-md-4">Sexe  : <br><?=$infoEleve[0]["SEXE"]?></div>
                        	<div class="col-md-4">Nationalité : <br>	<?=$infoEleve[0]["NATIONALITE"]?></div>
                        	<div class="col-md-4">Numéro d'acte de Naissance : <br><?=$infoEleve[0]["NUMERO_ACTE"]?></div>
                        </div><br>	
                        <div class="row">
                        	<div class="col-md-4">Etrangère : <br><?=$infoEleve[0]["NATION_ETRAN"]?></div>
                          <div class="col-md-4">Première entrée à l'ecole : <br>	<?=$infoEleve[0]["PREMIERE_ENTREE"]?></div>
                        	<div class="col-md-4">Residence : <br><?=$infoEleve[0]["RESIDENCE"]?></div>
                        </div><br>	
                        
                        <div class="row">
                        	 
                        	<div class="col-md-4">Classe : <br>	<?=$infoEleve[0]["LIBELLE_SECTION"]?></div>
                        </div>
                      </div>
                      <!-- /col-md-6 -->
                      <div class="col-md-6 detailed">
                      	<h3>Père</h3>
                       <div class="row">
                        	<div class="col-md-4">Nom : <br>	<?=strtoupper($infoEleve[0]["PER_NOM"])?></div>
                        	<div class="col-md-4">Prénom : <br>	<?=strtoupper($infoEleve[0]["PER_PRENOM"])?></div>
                        	<div class="col-md-4">Nationalité : <br>	<?=$infoEleve[0]["PER_NATIONALITE"]?></div>
                        </div><br>
                     
                        <div class="row">
                          <div class="col-md-4">Résidence : <br>	<?=$infoEleve[0]["PER_RESIDENCE"]?></div>
                        	<div class="col-md-4">Contact : <br>	<?=$infoEleve[0]["PER_CONTACT"]?></div>
                        	<div class="col-md-4">Profession : <br><?=$infoEleve[0]["PER_PROFESSION"]?></div>
                        </div><br>
                       
                        <h3>Mère</h3>
                        <div class="row">
                        	<div class="col-md-4">Nom : <br>	<?=strtoupper($infoEleve[0]["MER_NOM"])?></div>
                        	<div class="col-md-4">Prénom : <br>	<?=strtoupper($infoEleve[0]["MER_PRENOM"])?></div>
                          <div class="col-md-4">Nationalité : <br>	<?=$infoEleve[0]["MER_NATIONALITE"]?></div>
                        </div><br>
                       
                        <div class="row">
                        <div class="col-md-4">Résidence : <br>	<?=$infoEleve[0]["MER_RESIDENCE"]?></div>
                        	<div class="col-md-4">Contact : <br>	<?=$infoEleve[0]["MER_CONTACT"]?></div>
                        	<div class="col-md-4">Profession : <br><?=$infoEleve[0]["MER_PROFESSION"]?></div>
                        </div><br>
                   
                      </div>
                      <!-- /col-md-6 -->
                    </div>
                    <!-- /row -->
                  </div>
                  <!-- /tab-pane -->
                  <div id="edit" class="tab-pane">
                    
                  
                  <div id="overview" class="tab-pane active">
                    <div class="row">
                      <div class="col-md-6 detailed">
                      <button class="btn btn-warning" style="margin-top: 4px;"> <a class="dropdown-item" href="#" data-toggle="modal" data-target="#logoutModal">
                  <i class="fas fa-sign-out-alt fa-pulse fa-pulse fa-sm fa-fw mr-2 "></i>
                Autres Versements
                </a>
                </button>
                        
                  <div class="popup">
                <div class="popup-content">
                  <form>
                    <img src="assets/img/close.png" class="close">
                    <label>Montant</label>
                    <input type="number" name="" id="" class="form-control">
                    <label>Date</label>
                    <input type="Date" name="" id="" class="form-control">
                    <button class="btn" style="margin-top: 4px;">Modifier</button>
                  </form>
                </div>
                
                
              </div>
              <hr>
              
		
		<h4>Autres versements</h4>
		<table class="table table-hover center-divider hidden-sm hidden-xs">
                        
                         <thead>
                           <tr>
                             <th>Prestation</th>
                             <th>Date</th>
                             <th>Montant</th>
			                      <th>Actions</th>
                           </tr>
                         </thead>
                         <tbody>
                         <?php
                     foreach($resultat as $ligne) {
                   ?>
                     <tr >
                     <td><?= $ligne['LIBELLE_TYPE_EVE']?></td>
                       <td><?=date('d/m/Y',strtotime($ligne['DATE_INSCRIPTION'] ))?></td>
                       <td><?= $ligne['MONTANT_EVE'] ?></td>
			<td style= "text-align: center; vertical-align: middle; ">

                        <a  href="?ID_EVE=<?=$ligne['ID_EVE']?>&ID_ELEVE_DELETE=<?=$ligne['ID_ELEVE']?>" ><i style="color: red;" class="fa fa-trash"></i></a>---
                        <a  href="modif-activite?ID_EVE=<?= $ligne['ID_EVE']?>&ID_ELEVE_DELETE=<?=$ligne['ID_ELEVE']?>" ><i style="color: blue;" class="fa fa-edit"></i></a>

                      </td>
                     </tr>
                     <?php } ?>
                         </tbody>
                       </table>
                  </div>
                  <div class="col-md-6">
                       
                      
                  <button  style="margin-left:100px;" class="btn btn-success" style="margin-top: 4px;"> <a class="dropdown-item" href="#" data-toggle="modal" data-target="#logoutModalCantine">
                  <i class="fas fa-sign-out-alt fa-pulse fa-pulse fa-sm fa-fw mr-2 "></i>
                   Cantines
                </a>
                </button>
    
         
                    <hr>
		<table class="table table-hover center-divider hidden-sm hidden-xs">
                <h4>Cantines</h4>
                     
                         <thead>
                           <tr>
                             <th>Mois</th>
                             <th>Date de Paiement</th>
                             <th>Montant</th>
                             <th>Actions</th>
                           </tr>
                         </thead>
                         <tbody>
                         <?php

                     foreach($cantine as $ligne) {
                      
                   ?>
                     <tr >
                     <td><?= $ligne['LIBELLE_MOIS']?></td>
                       <td><?=date('d/m/Y',strtotime($ligne['DATE_CANTINE'] ))?></td>
                       <td><?= $ligne['MONTANT_CANTINE'] ?></td>
                       <td >
                        <a  href="modif-cantine?ID_CANTINE=<?=$ligne['ID_CANTINE']?>" ><i style="color: blue;" class="fa fa-edit"></i></a>---
                        <a  href="?ID_CANTINE_SUP=<?=$ligne['ID_CANTINE']?>&ID_ELEVE_DELETE=<?=$ligne['ID_ELEVE']?>" ><i style="color: red;" class="fa fa-trash"></i></a>
                       </td>
                     </tr>
                     <?php } ?>
                         </tbody>
                       </table>
         
             </div>
                    </div>
                    <!-- /OVERVIEW -->
                  ---</div>
                    </div>
                    <!-- /row -->
                  </div>
                  <!-- /tab-pane -->
                </div>
                <!-- /tab-content -->
              </div>
              <!-- /panel-body -->
            </div>
            <!-- /col-lg-12 -->
          </div>
          <!-- /row -->
        </div>
        <!-- /container -->
      </section>
      <!-- /wrapper -->
    </section>
    <script type="text/javascript">
      document.getElementById("button").addEventListener("click", function(){
        document.querySelector("div.popup").style.display ="flex";
      })

      document.getElementById("button1").addEventListener("click", function(){
        document.querySelector("div.popup").style.display ="flex";
      })
    </script>
    <!-- /MAIN CONTENT -->
      <!-- /.container-fluid -->

      <div class="modal fade" id="logoutModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="exampleModalLabel">Effectuez un autre reglement</h5>
          <button class="close" type="button" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">×</span>
          </button>
        </div>
        <div class="modal-body">
          <form action="" method="post">
          <div class="form-group row">

          <div class="col-sm-6 mb-3 mb-sm-0">
                  <label for="evenement">ACTIVITE <span style="color: red">*</span></label>
                     <select class="form-control" id="evenement" name="evenement" palceholder="">
                       <?php foreach ($ID_EVENEMENT as $key => $versement): ?>
                            <option value="<?=$versement['ID_TYPE_EVE']?>"><?=$versement['LIBELLE_TYPE_EVE']?></option>
                     <?php endforeach ?>
                     </select>   
                  </div>
                  <div class="col-sm-6 mb-3 mb-sm-0">
                    <label for="montant_acti">MONTANT<span style="color: red">*</span> </label>
                    <input type="number" class="form-control" id="montant_acti" name="montant_acti" value="<?php if(isset($MER_NOM)) { echo $MER_NOM; }?>">
                  </div>

                 
                </div>
        
      </div>
        <div class="modal-footer">
          <button class="btn btn-secondary" type="button" data-dismiss="modal">Annuler</button>
          <button type="submit" name="ajoutActivite" class="btn btn-theme"> Valider</button>
        </div>
        </form>
      </div>
    </div>
  </div>


  <div class="modal fade" id="logoutModalCantine" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="exampleModalLabel">Paiement de Cantines</h5>
          <button class="close" type="button" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">×</span>
          </button>
        </div>
        <div class="modal-body">
          <form action="" method="post">
          <div class="form-group row">

                <div class="col-sm-4 mb-3 mb-sm-0">
                  <label for="evenement">Mois <span style="color: red">*</span></label>
                  
                     <select class="form-control" id="mois" name="mois" palceholder="">
                     <option value="">----------------------</option>
                       <?php foreach ($ID_MOIS as $key => $mois): ?>
                            <option value="<?=$mois['ID_MOIS']?>"><?=$mois['LIBELLE_MOIS']?></option>
                     <?php endforeach ?>
                     </select>   
                  </div>
                  <div class="col-sm-4 mb-3 mb-sm-0">
                    <label for="montant_cant">Date<span style="color: red">*</span> </label>
                    <input type="date" class="form-control" id="date_cantine" name="date_cantine" value="">
                  </div> 
                  <div class="col-sm-4 mb-3 mb-sm-0">
                    <label for="montant_cant">MONTANT<span style="color: red">*</span> </label>
                    <input type="number" class="form-control" id="montant_cantine" name="montant_cantine" value="">
                  </div>                
                </div>
        
      </div>
        <div class="modal-footer">
          <button class="btn btn-secondary" type="button" data-dismiss="modal">Annuler</button>
          <button type="submit" name="cantine" class="btn btn-theme"> Valider</button>
        </div>
        </form>
      </div>
    </div>
  </div>

      <?php include('includes/footer.php') ?>