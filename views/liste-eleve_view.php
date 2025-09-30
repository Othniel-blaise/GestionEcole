<?php include('includes/header.php') ?>
 <section id="main-content">
      <section class="wrapper">
        
        <!-- INLINE FORM ELELEMNTS -->
        <div class="row mt">
          <div class="col-lg-12">
            <div class="content-panel">
            <h1>LISTE DES ELEVES</h1>
            <?php 
             if (isset($erreur)) {
                echo'<div class="alert alert-danger">'.$erreur."</div>"   ;
              }
           ?>
            <table id="dtBasicExample" class="table table-hover right-divider hidden-sm hidden-xs">
                <hr>
                <thead>
                  <tr>
                  <th style= "text-align: center; vertical-align: middle; ">N°</th>
                  <th style= "text-align: center; vertical-align: middle; ">Photo</th>
                    <th style= "text-align: center; vertical-align: middle; ">Nom & Prénom</th>
                    <th style= "text-align: center; vertical-align: middle; ">Date de Naissance</th>
                    <th style= "text-align: center; vertical-align: middle; ">Lieu de Naissance</th>
                    <th style= "text-align: center; vertical-align: middle; ">Sexe</th>
                    <th style= "text-align: center; vertical-align: middle; ">Section</th>
                    <th style= "text-align: center; vertical-align: middle; ">Dernière Année Scolaire</th>
                    <th style= "text-align: center; vertical-align: middle; ">Classe Superieure</th>
                    <th style= "text-align: center; vertical-align: middle; ">Redouble</th>
                    <th style= "text-align: center; vertical-align: middle; ">Modifier</th>
                    <th style= "text-align: center; vertical-align: middle; ">Desactivé</th>
                  </tr>
                </thead>
                <tbody>
                <?php
                $i=1;
            foreach($resultats as $ligne) {
          ?>
 <tr >
           <td style= "text-align: center; vertical-align: middle; "><?= $i++ ?></td>
            <td> <a  href="profil-eleve?ID_ELEVE=<?=$ligne['ID_ELEVE']?>" ><img src="<?= $ligne['PHOTO']?>" style="border-radius: 10%; width: 50px;
  height: 50px;" alt="Photo profil"></a></td>
            <td style= "text-align: center; vertical-align: middle; "><?= $ligne['NOM']." ".$ligne['PRENOM'] ?></td>
              <td style= "text-align: center; vertical-align: middle; "><?=  date('d/m/Y',strtotime($ligne['DATE_NAISSANCE'])) ?></td>
              <td style= "text-align: center; vertical-align: middle; "><?= $ligne['LIEU_NAISSANCE']?></td>
              <td style= "text-align: center; vertical-align: middle; "><?= $ligne['SEXE']?></td>
              <td style= "text-align: center; vertical-align: middle; "><?= $ligne['LIBELLE_SECTION'] ?></td>
              <td style= "text-align: center; vertical-align: middle; "><?= $ligne['LIBELLE_ANNEE_SCOLAIRE'] ?></td>
             <td style= "text-align: center; vertical-align: middle; ">
               <a  href="?IDELEVE=<?=$ligne['ID_ELEVE']?>" ><i style="color: green;" class="fa fa-arrow-right"></i></a>
              </td>
              <td style= "text-align: center; vertical-align: middle; ">
               <a  href="?IDELEVER=<?=$ligne['ID_ELEVE']?>" ><i style="color: red;" class="fa fa-arrow-right"></i></a>
              </td>
              <td style= "text-align: center; vertical-align: middle; ">
              <a  href="pdf-profil?CODE_ELEVE=<?=$ligne['ID_ELEVE']?>" target="_blank" ><i style="color: green;" class="fa fa-print"></i></a> ---
               <a  href="modif-eleve?CODE_ELEVE=<?=$ligne['ID_ELEVE']?>" ><i style="color: blue;" class="fa fa-edit"></i></a>
              </td>
              <th style= "text-align: center; vertical-align: middle; ">
                <a href="?ID_ELEVE_STATUT=<?=$ligne['ID_ELEVE']?>" ><?php if ($ligne['STATUT']==0) {
                  echo '<i style="color: red;" class="fa fa-archive"></i>';
              }else{echo '<i style="color: red;" class="fa fa-times"></i>';
              } ?></i></a>
             </th>
              
            </tr> 
            <?php } ?>
                </tbody>
              </table>
            </div>
          </div>
        </div>
      </section>
      <!-- /wrapper -->
    </section>

<?php include('includes/footer1.php') ?>