<?php include('includes/header.php');

$now = new DateTime('now');
$end = new DateTime($eleve[0]["DATE_NAIS"]);
$date = $now->diff($end);
$resut= $date->y;

?>
 <section id="main-content">
      <section class="wrapper">
        
        <!-- INLINE FORM ELELEMNTS -->
       
          
      
           
        <div class="row">
  		<div class="col-sm-10" style="text-align: center; color: orange ; font-weight: 900;"><h1><?=mb_strtoupper($infoEnseignant[0]["NOM_ENS"]." ".$infoEnseignant[0]["PRENOM_ENS"], 'UTF-8')." "?></h1></div>
    	
    </div>
    <div class="row">
  		<div class="col-sm-3"><!--left col-->
              

      <div class="text-center">
        <img src="<?=$infoEnseignant[0]["PHOTO"]?> "class="img-circle" width="200" height="200" class="avatar img-circle img-thumbnail" alt="avatar">
        <h6>Modifier la Photo ...</h6>
        <form action="" method="post" enctype="multipart/form-data" >
        <input type="file" name="photo" class="text-center center-block file-upload"><br>
        <button class="btn btn-sm btn-warning" type="submit" name="modifPhoto"> <i class=""></i> Modifier</button>
        </form>
      </div></hr><br>
      <div class="panel panel-default">
            <div class="panel-heading">Reliquat</i></div>
            <div class="panel-body" style="color:red; font-weight: 900;"><?=$valeur?> FCFA</div>
          </div>
          <div class="panel panel-default">
            <div class="panel-heading">Salaire Restant</i></div>
            <div class="panel-body" style="color: green ; font-weight: 900;"><?=$infoEnseignant[0]["MONTANT_ANNUEL"]-$SALAIRE_AVANCE?> FCFA</div>
          </div>

        <div class="panel panel-default">
            <div class="panel-heading">Classe occupée</i></div>
            <div class="panel-body"><?=$infoEnseignant[0]["CLASSE"]?></div>
          </div>

          <div class="panel panel-default">
            <div class="panel-heading">Ancienneté <i class="fas fa-home"></i></div>
            <div class="panel-body"><?=date('d/m/Y',strtotime($infoEnseignant[0]["ANNEE_ENTRE"] ))." (".date('Y-m-d')-$infoEnseignant[0]["ANNEE_ENTRE"]." ans)"?></div>
          </div>
        
                
          
        </div><!--/col-3-->
    	<div class="col-sm-9">
            <ul class="nav nav-tabs">
                <li class="active"><a data-toggle="tab" href="#profil">Profil</a></li>
                <li><a data-toggle="tab" href="#salaire">Salaire</a></li>
                <li><a data-toggle="tab" href="#avance">Avance sur salaire</a></li>
                <li><a data-toggle="tab" href="#debit">Déduction</a></li>
                <li><a data-toggle="tab" href="#prime">Prime</a></li>
                <li><a data-toggle="tab" href="#bonus">Bonus</a></li>    
              </ul>
              
          <div class="tab-content">
            <div class="tab-pane active" id="profil">
                <hr>
                  <form class="form" action="" method="post" id="registrationForm">
                  <div class="form-group">
                          
                                    <div class="col-xs-4">
                                        <label for="matricule"><h4>Matricule</h4></label>
                                        <input type="text" class="form-control" name="matricule" id="matricule" value="<?=$infoEnseignant[0]["MATRICULE_ENS"]?>" >
                                    </div>
                                    <div class="col-xs-4">
                                        <label for="nom"><h4>Nom</h4></label>
                                        <input type="text" class="form-control" name="nom" id="nom" value="<?=$infoEnseignant[0]["NOM_ENS"]?>" >
                                    </div>
 
                    </div>

                    <div class="form-group">
                          
                                    <div class="col-xs-4">
                                        <label for="prenom"><h4>Prénoms</h4></label>
                                        <input type="text" class="form-control" name="prenom" id="prenom" value="<?=$infoEnseignant[0]["PRENOM_ENS"]?>" >
                                    </div>      
                    </div>

                    <div class="form-group">
                          
                                    <div class="col-xs-4">
                                        <label for="enfant"><h4>Nombre D'enfant</h4></label>
                                        <input type="number" min="0" class="form-control" name="enfant" id="enfant" value="<?=$infoEnseignant[0]["NBRE_ENFANTS"]?>" >
                                    </div>
                                    <div class="col-xs-4">
                                      <label for="fonction"><h4>Fonction </h4></label>
                                      <select class="form-control" id="fonction" name="fonction" palceholder="">
                                      <option value="" >------</option>
                                        <option <?= ($infoEnseignant[0]["FONCTION"] == 'Instituteur') ? 'selected':'' ?> value="Instituteur" >Instituteur</option>
                                        <option <?= ($infoEnseignant[0]["FONCTION"] == 'Institutrice') ? 'selected':'' ?> value="Institutrice" >Institutrice</option>
                                      </select>   
                                    </div>

                                    <div class="col-xs-4">
                                        <label for="entree"><h4>Date D'entrée</h4></label>
                                        <input type="date" class="form-control" name="entree" id="entree" value="<?=$infoEnseignant[0]["ANNEE_ENTRE"]?>" >
                                    </div>

                                    
                                
                                     
                            
                    </div>

                    <div class="form-group">
                          
                    <div class="col-xs-4">
                                        <label for="cnps"><h4>CNPS</h4></label>
                                        <input type="text" class="form-control" name="cnps" id="cnps" value="<?=$infoEnseignant[0]["NUMERO_CNPS"]?>" >
                                    </div>
                                    <div class="col-xs-4">
                                        <label for="mensuel"><h4>Montant Mensuel</h4></label>
                                        <input type="number" class="form-control" name="mensuel" id="mensuel" value="<?=$infoEnseignant[0]["MONTANT_MENSUEL"]?>" >
                                    </div>

                                                 
                            
                                  </div>

                                  <div class="form-group">
                          
                                    <div class="col-xs-4">
                                        <label for="annuel"><h4>Montant Annuel</h4></label>
                                        <input type="number" class="form-control" name="annuel" id="annuel" value="<?=$infoEnseignant[0]["MONTANT_ANNUEL"]?>" >
                                    </div>
                                    <div class="col-xs-4">
                                        <label for="tel"><h4>Téléphone</h4></label>
                                        <input type="text" class="form-control" name="tel" id="tel" value="<?=$infoEnseignant[0]["NUMERO_TEL"]?>" >
                                    </div>

                                    <div class="col-xs-4">
                                          <label for="famille"><h4>Situation Familiale </h4></label>
                                          <select class="form-control" id="famille" name="famille" palceholder="">
                                                <option value="">---------------------</option>
                                                <option <?= ($infoEnseignant[0]["SITUATION_FAMILIALE"] == 'Mairé(e)') ? 'selected':'' ?> value="Mairé(e)" >Mairé(e)</option>
                                                <option <?= ($infoEnseignant[0]["SITUATION_FAMILIALE"] == 'Divorcé(e)') ? 'selected':'' ?> value="Divorcé(e)" >Divorcé(e)</option>
                                                <option <?= ($infoEnseignant[0]["SITUATION_FAMILIALE"] == 'Pacsé(e)') ? 'selected':'' ?> value="Pacsé(e)" >Pacsé(e)</option>
                                                <option <?= ($infoEnseignant[0]["SITUATION_FAMILIALE"] == 'Séparé(e)') ? 'selected':'' ?> value="Séparé(e)" >Séparé(e)</option>
                                                <option <?= ($infoEnseignant[0]["SITUATION_FAMILIALE"] == 'Célibataire') ? 'selected':'' ?> value="Célibataire" >Célibataire</option>
                                                <option <?= ($infoEnseignant[0]["SITUATION_FAMILIALE"] == 'Veuf/veuve') ? 'selected':'' ?> value="Veuf/veuve" >Veuf/veuve</option>
                            
                                          </select>   
                                   </div>
                                   <div class="col-sm-4 mb-3 mb-sm-0">
                                    <label for="section"><h4>Classe</h4></label>
                                    
                                    <select class="form-control" id="section" name="section" palceholder="">
                                    <option value="">Choisissez le Niveau</option>
                                      <?php foreach ($ID_SECTION as $key => $section): ?>
                                            <option <option <?= ($infoEnseignant[0]["CLASSE"] == $section['LIBELLE_SECTION']) ? 'selected':'' ?> value="<?=$section['LIBELLE_SECTION']?>"><?=$section['LIBELLE_SECTION']?></option>
                                    <?php endforeach ?>
                                    </select>   
                                  </div>
                            
                                </div>  

                     
                      <div class="form-group">
                           <div class="col-xs-12">
                                <br>
                              	<button class="btn btn-sm btn-success" type="submit" name="modifEnseignant"><i class="glyphicon glyphicon-ok-sign"></i> Sauvegarder</button>
                               	<button class="btn btn-sm" type="reset"><i class="glyphicon glyphicon-repeat"></i> réinitialiser</button>
                            </div>
                      </div>
              	</form> <br><br>
                
                 
             </div>
             
             <div class="tab-pane" id="salaire">
                <h1>Paiement De Salaire  [ <?= $TOTAL_SALAIRE[0]['salaire'] ?> FCFA ]</h1>
             <form class="form" action="" method="post" id="registrationForm">
                  <div class="form-group">
                                     <div class="col-xs-4">
                                        <label for="date_s"><h4>Date Paiement</h4></label>
                                        <input type="date" class="form-control" name="date_s" id="date_s" value="" >
                                    </div>
                                    <div class="col-xs-4">
                                    
                                    <label for="caresse"><h4>Mois</h4></label>
                                        
                                            <select class="form-control" id="mois" name="mois" palceholder="">
                                            <option value="">----------------------</option>
                                            <?php foreach ($ID_MOIS as $key => $mois): ?>
                                                    <option value="<?=$mois['ID_MOIS']?>"><?=$mois['LIBELLE_MOIS']?></option>
                                            <?php endforeach ?>
                                            </select>   
                 
                                    </div>
                                    <div class="col-xs-4">
                                        <label for="montant_s"><h4>Montant Salaire</h4></label>
                                        <input type="number"  value="<?=$infoEnseignant[0]["MONTANT_MENSUEL"]?>" class="form-control" name="montant_s" id="montant_s" value="" >
                                    </div>      
                    </div><br><br>
                   

                    <div class="form-group">
                    
                                    <div class="col-xs-4">
                                        <label for="deduction"><h3>Déduction du Montant</h3></label>
                                        <input type="number" class="form-control" min="0" value="0" name="deduction" palceholder="0" id="deduction" value="<?=$eleve[0]["MATRICULE_ECOLE"]?>" >
                                    </div>

                                    <div class="col-xs-8">
                                        <label for="lib_dedu"><h3>Libelle</h3></label>
                                        <input type="text" class="form-control" min="0" name="lib_dedu" palceholder="0" id="lib_dedu" value="<?=$eleve[0]["MATRICULE_ECOLE"]?>" >
                                    </div>
                                     
                            
                    </div>
                      <div class="form-group">
                           <div class="col-xs-12">
                                <br>
                              	<button class="btn btn-sm btn-success" type="submit" name="ajoutSalaire"><i class="glyphicon glyphicon-ok-sign"></i> Valider</button>
                               	<button class="btn btn-sm" type="reset"><i class="glyphicon glyphicon-repeat"></i> Réinitialiser</button>
                            </div>
                      </div>
              	</form> <br><br>
                
               <h2></h2>
               
            
                      
                <table id="dtBasicExample" class="table table-hover right-divider hidden-sm hidden-xs">
              
                <thead>
                  <tr>
                  
                    <th style= "text-align: center; vertical-align: middle; ">Date</th>
                    <th style= "text-align: center; vertical-align: middle; ">Mois</th>
                    <th style= "text-align: center; vertical-align: middle; ">Montant Reçu</th>
                    <th style= "text-align: center; vertical-align: middle; ">Deduction</th>
                    <th style= "text-align: center; vertical-align: middle; ">Actions</th>
                  
                  </tr>
                </thead>
                <tbody>
                <?php
            foreach($resultats as $ligne) {
          ?>
            <tr >
              <td style= "text-align: center; vertical-align: middle; "><?=date('d/m/Y',strtotime($ligne['DATE_SALAIRE']))?></td>
              <td style= "text-align: center; vertical-align: middle; "><?= $ligne['LIBELLE_MOIS']?></td>
              <td style= "text-align: center; vertical-align: middle; "><?= $ligne['MONTANT_SALAIRE']?></td>
              <td style= "text-align: center; vertical-align: middle; "><?= $ligne['DEDUCTION_SALAIRE']?></td>
              <td style= "text-align: center; vertical-align: middle; " >
                 <a  href="modif-salaire?ID_SALAIRE=<?=$ligne['ID_SALAIRE']?>&ID_ENS=<?=$ligne['ID_ENS']?>" ><i style="color: blue;" class="fa fa-edit"></i></a>---
                 <a  href="?ID_SALAIRE_SUP=<?=$ligne['ID_SALAIRE']?>&ID_ENS_DELETE=<?=$ligne['ID_ENS']?>" ><i style="color: red;" class="fa fa-trash"></i></a>
              </td>
            </tr>
            <?php } ?>
                </tbody>
              </table>
              	
               
             </div>

             <div class="tab-pane" id="avance">
               
             <h1>Avance Sur Salaire  [ <?= $TOTAL_AVANCE[0]['avance'] ?> FCFA ]</h1> 
             <form class="form" action="" method="post" id="registrationForm">
                  <div class="form-group">
                                     <div class="col-xs-4">
                                        <label for="date_avance"><h4>Date Paiement</h4></label>
                                        <input type="date" class="form-control" name="date_avance" id="date_avance" value="<?=$eleve[0]["MATRICULE_ECOLE"]?>" >
                                    </div>
                                    <div class="col-xs-4">
                                    
                                    <label for="caresse"><h4>Mois</h4></label>
                                        
                                            <select class="form-control" id="mois" name="mois" palceholder="">
                                            <option value="">----------------------</option>
                                            <?php foreach ($ID_MOIS as $key => $mois): ?>
                                                    <option value="<?=$mois['ID_MOIS']?>"><?=$mois['LIBELLE_MOIS']?></option>
                                            <?php endforeach ?>
                                            </select>   
                 
                                    </div>
                                    <div class="col-xs-4">
                                        <label for="montant_avance"><h4>Montant</h4></label>
                                        <input type="number" class="form-control" name="montant_avance" id="montant_avance" value="<?=$eleve[0]["MATRICULE_ECOLE"]?>" >
                                    </div>

                                    <div class="col-xs-12">
                                        <label for="lib_avance"><h4>Libelle</h4></label>
                                        <input type="text" class="form-control" name="lib_avance" id="lib_avance" value="<?=$eleve[0]["MATRICULE_ECOLE"]?>" >
                                    </div>
                                     
                            
                    </div>
                      <div class="form-group">
                           <div class="col-xs-12">
                                <br>
                              	<button class="btn btn-sm btn-success" type="submit" name="ajout_avance"><i class="glyphicon glyphicon-ok-sign"></i> Valider</button>
                               	<button class="btn btn-sm" type="reset"><i class="glyphicon glyphicon-repeat"></i> Réinitialiser</button>
                            </div>
                      </div>
              	</form> <br><br>
                
               <h2></h2>
               
            
                      
                <table id="dtBasicExample" class="table table-hover right-divider hidden-sm hidden-xs">
              
                <thead>
                  <tr>
                  
                    <th style= "text-align: center; vertical-align: middle; ">Date</th>
                    <th style= "text-align: center; vertical-align: middle; ">Mois</th>
                    <th style= "text-align: center; vertical-align: middle; ">Montant</th>
                    <th style= "text-align: center; vertical-align: middle; ">Libelle</th>
                    <th style= "text-align: center; vertical-align: middle; ">Actions</th>
                  
                  </tr>
                </thead>
                <tbody>
                <?php
            foreach($avance as $ligne) {
          ?>
            <tr >
              <td style= "text-align: center; vertical-align: middle; "><?= $ligne['DATE_AVANCE']?></td>
              <td style= "text-align: center; vertical-align: middle; "><?= $ligne['LIBELLE_MOIS']?></td>
              <td style= "text-align: center; vertical-align: middle; "><?= $ligne['MONTANT_AVANCE']?></td>
              <td style= "text-align: center; vertical-align: middle; "><?= $ligne['INFO']?></td>
              <td style= "text-align: center; vertical-align: middle; " >
                 <a  href="modif-avance?ID_AVANCE=<?=$ligne['ID_AVANCE']?>&ID_ENS=<?=$ligne['ID_ENS']?>" ><i style="color: blue;" class="fa fa-edit"></i></a>---
                 <a  href="?ID_AVANCE_SUP=<?=$ligne['ID_AVANCE']?>&ID_ENS_DELETE=<?=$ligne['ID_ENS']?>" ><i style="color: red;" class="fa fa-trash"></i></a>
              </td>
            </tr>
            <?php } ?>
                </tbody>
              </table>
              	
               
             </div>

             <div class="tab-pane" id="debit">
               
               <h1>Déduction [ <?= $TOTAL_DEDUC[0]['deduction'] ?> FCFA ]</h1>
 
                        
                  <table id="dtBasicExample" class="table table-hover right-divider hidden-sm hidden-xs">
                
                  <thead>
                    <tr>
                    
                      <th style= "text-align: center; vertical-align: middle; ">Date</th>
                      <th style= "text-align: center; vertical-align: middle; ">Mois</th>
                      <th style= "text-align: center; vertical-align: middle; ">Montant</th>
                      <th style= "text-align: center; vertical-align: middle; ">Libelle</th>
                    
                    </tr>
                  </thead>
                  <tbody>
                  <?php
              foreach($deduction as $ligne) {
            ?>
              <tr >
                <td style= "text-align: center; vertical-align: middle; "><?= $ligne['DATE_SALAIRE']?></td>
                <td style= "text-align: center; vertical-align: middle; "><?= $ligne['LIBELLE_MOIS']?></td>
                <td style= "text-align: center; vertical-align: middle; "><?= $ligne['DEDUCTION_SALAIRE']?></td>
                <td style= "text-align: center; vertical-align: middle; "><?= $ligne['LIBELLE_DEDUCTION']?></td>
              </tr>
              <?php } ?>
                  </tbody>
                </table>
                    
                 
               </div>

               <div class="tab-pane" id="prime">
               
               <h1>Primes  [ <?= $TOTAL_PRIME[0]['prime'] ?> FCFA ]</h1>
               <form class="form" action="" method="post" id="registrationForm">
                    <div class="form-group">
                                       <div class="col-xs-6">
                                          <label for="date_prime"><h4>Date Paiement</h4></label>
                                          <input type="date" class="form-control" name="date_prime" id="date_prime" value="<?=$eleve[0]["MATRICULE_ECOLE"]?>" >
                                      </div>
                                      <div class="col-xs-6">
                                          <label for="montant_prime"><h4>Montant</h4></label>
                                          <input type="number" class="form-control" name="montant_prime" id="montant_prime" value="<?=$eleve[0]["MATRICULE_ECOLE"]?>" >
                                      </div>
                                      <div class="col-xs-12">
                                          <label for="libelle_prime"><h4>Libelle</h4></label>
                                          <input type="text" class="form-control" name="libelle_prime" id="libelle_prime" value="<?=$eleve[0]["MATRICULE_ECOLE"]?>" >
                                      </div>
                                  
                                       
                              
                      </div>
                        <div class="form-group">
                             <div class="col-xs-12">
                                  <br>
                                    <button class="btn btn-sm btn-success" type="submit" name="ajoutPrime"><i class="glyphicon glyphicon-ok-sign"></i> Valider</button>
                                     <button class="btn btn-sm" type="reset"><i class="glyphicon glyphicon-repeat"></i> Réinitialiser</button>
                              </div>
                        </div>
                    </form> <br><br>
                  
                 <h2></h2>
                 
              
                        
                  <table id="dtBasicExample" class="table table-hover right-divider hidden-sm hidden-xs">
                
                  <thead>
                    <tr>
                    
                      <th style= "text-align: center; vertical-align: middle; ">Date</th>
                      <th style= "text-align: center; vertical-align: middle; ">Montant</th>
                      <th style= "text-align: center; vertical-align: middle; ">Libelle</th>
                      <th style= "text-align: center; vertical-align: middle; ">Actions</th>
                    
                    </tr>
                  </thead>
                  <tbody>
                  <?php
              foreach($prime as $ligne) {
            ?>
              <tr >
                <td style= "text-align: center; vertical-align: middle; "><?= $ligne['DATE_PRIME']?></td>
                <td style= "text-align: center; vertical-align: middle; "><?= $ligne['MONTANT_PRIME']?></td>
                <td style= "text-align: center; vertical-align: middle; "><?= $ligne['INFO']?></td>
                <td style= "text-align: center; vertical-align: middle; " >
                 <a  href="modif-prime?ID_PRIME=<?=$ligne['ID_PRIME']?>&ID_ENS=<?=$ligne['ID_ENS']?>" ><i style="color: blue;" class="fa fa-edit"></i></a>---
                 <a  href="?ID_PRIME_SUP=<?=$ligne['ID_PRIME']?>&ID_ENS_DELETE=<?=$ligne['ID_ENS']?>" ><i style="color: red;" class="fa fa-trash"></i></a>
              </td>
              </tr>
              <?php } ?>
                  </tbody>
                </table>
                    
                 
               </div>

               <div class="tab-pane" id="bonus">
               
               <h1>Bonus [ <?= $TOTAL_BONUS[0]['bonus'] ?> FCFA ]</h1>
               <form class="form" action="" method="post" id="registrationForm">
                    <div class="form-group">
                                       <div class="col-xs-4">
                                          <label for="date_bonus"><h4>Date Paiement</h4></label>
                                          <input type="date" class="form-control" name="date_bonus" id="date_bonus" value="<?=$eleve[0]["MATRICULE_ECOLE"]?>" >
                                      </div>
                                      <div class="col-xs-4">
                                    
                                    <label for="caresse"><h4>Mois</h4></label>
                                        
                                            <select class="form-control" id="mois" name="mois" palceholder="">
                                            <option value="">----------------------</option>
                                            <?php foreach ($ID_MOIS as $key => $mois): ?>
                                                    <option value="<?=$mois['ID_MOIS']?>"><?=$mois['LIBELLE_MOIS']?></option>
                                            <?php endforeach ?>
                                            </select>   
                 
                                    </div>
                                      
                                      <div class="col-xs-4">
                                          <label for="valeur"><h4>Montant</h4></label>
                                          <input type="number" class="form-control" name="valeur" id="valeur" value="<?=$eleve[0]["MATRICULE_ECOLE"]?>" >
                                      </div>
  
                                      <div class="col-xs-12">
                                          <label for="lib_bonus"><h4>Libelle</h4></label>
                                          <input type="text" class="form-control" name="lib_bonus" id="lib_bonus" value="<?=$eleve[0]["MATRICULE_ECOLE"]?>" >
                                      </div>
                                       
                              
                      </div>
                        <div class="form-group">
                             <div class="col-xs-12">
                                  <br>
                                    <button class="btn btn-sm btn-success" type="submit" name="ajout_bonus"><i class="glyphicon glyphicon-ok-sign"></i> Valider</button>
                                     <button class="btn btn-sm" type="reset"><i class="glyphicon glyphicon-repeat"></i> Réinitialiser</button>
                              </div>
                        </div>
                    </form> <br><br>
                  
                 <h2></h2>
                 
              
                        
                  <table id="dtBasicExample" class="table table-hover right-divider hidden-sm hidden-xs">
                
                  <thead>
                    <tr>
                    
                      <th style= "text-align: center; vertical-align: middle; ">Date</th>
                      <th style= "text-align: center; vertical-align: middle; ">Mois</th>
                      <th style= "text-align: center; vertical-align: middle; ">Valeur</th>
                      <th style= "text-align: center; vertical-align: middle; ">Libelle</th>
                      <th style= "text-align: center; vertical-align: middle; ">Actions</th>
                    
                    </tr>
                  </thead>
                  <tbody>
                  <?php
              foreach($bonus as $ligne) {
            ?>
              <tr >
                <td style= "text-align: center; vertical-align: middle; "><?= $ligne['DATE_BONUS']?></td>
                <td style= "text-align: center; vertical-align: middle; "><?= $ligne['LIBELLE_MOIS']?></td>
                <td style= "text-align: center; vertical-align: middle; "><?= $ligne['MONTANT_BONUS']?></td>
                <td style= "text-align: center; vertical-align: middle; "><?= $ligne['INFO']?></td>
                <td style= "text-align: center; vertical-align: middle; " >
                 <a  href="modif-bonus?ID_BONUS=<?=$ligne['ID_BONUS']?>&ID_ENS=<?=$ligne['ID_ENS']?>" ><i style="color: blue;" class="fa fa-edit"></i></a>---
                 <a  href="?ID_BONUS_SUP=<?=$ligne['ID_BONUS']?>&ID_ENS_DELETE=<?=$ligne['ID_ENS']?>" ><i style="color: red;" class="fa fa-trash"></i></a>
              </td>
              </tr>
              <?php } ?>
                  </tbody>
                </table>
                    
                 
               </div>
             <!--/tab-pane-->
         
               
              </div><!--/tab-pane-->
          </div><!--/tab-content-->

        </div><!--/col-9-->
    </div><!--/row-->









<!--/JAVASCRISP-->
<script>

$(document).ready(function() {

    
    var readURL = function(input) {
        if (input.files && input.files[0]) {
            var reader = new FileReader();

            reader.onload = function (e) {
                $('.avatar').attr('src', e.target.result);
            }
    
            reader.readAsDataURL(input.files[0]);
        }
    }
    

    $(".file-upload").on('change', function(){
        readURL(this);
    });
});
</script>

            </div>
          
       
      </section>
      <!-- /wrapper -->
    </section>

<?php include('includes/footer.php') ?>