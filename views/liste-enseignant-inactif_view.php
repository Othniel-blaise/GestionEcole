<?php include('includes/header.php') ?>
 <section id="main-content">
      <section class="wrapper">
        
        <!-- INLINE FORM ELELEMNTS -->
        <div class="row mt">
          <div class="col-lg-12">
            <div class="content-panel">
            <h1>LISTE DES ENSEIGNANTS INACTIFS</h1>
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
                    <th style= "text-align: center; vertical-align: middle; ">Matricule de L'Enseignant</th>
                    <th style= "text-align: center; vertical-align: middle; ">Numéro de Téléphone</th>
                    <th style= "text-align: center; vertical-align: middle; ">Fonction</th>
                    <th style= "text-align: center; vertical-align: middle; ">Ancienneté</th>
                    <th style= "text-align: center; vertical-align: middle; ">CNPS</th>
                    <th style= "text-align: center; vertical-align: middle; ">Pdf Profil</th>
                    <th style= "text-align: center; vertical-align: middle; ">Modifier</th>
                    <th style= "text-align: center; vertical-align: middle; ">Activé</th>
                  </tr>
                </thead>
                <tbody>
                <?php
                $i=1;
            foreach($resultats as $ligne) {
          ?>
            <tr >
            <td style= "text-align: center; vertical-align: middle; "><?= $i++ ?></td>
            <td> <a  href="profil-enseignant?ID_ENS=<?=$ligne['ID_ENS']?>" ><img src="<?= $ligne['PHOTO']?>" style="border-radius: 10%; width: 50px;
  height: 50px;" alt="Photo profil"></a></td>
            <td style= "text-align: center; vertical-align: middle; "><?= $ligne['NOM_ENS']." ".$ligne['PRENOM_ENS'] ?></td>
              <td style= "text-align: center; vertical-align: middle; "><?=  $ligne['MATRICULE_ENS'] ?></td>
              <td style= "text-align: center; vertical-align: middle; "><?= $ligne['NUMERO_TEL']?></td>
              <td style= "text-align: center; vertical-align: middle; "><?= $ligne['FONCTION']?></td>
              <td style= "text-align: center; vertical-align: middle; "><?=date('d/m/Y',strtotime($ligne["ANNEE_ENTRE"] ))." (".date('Y-m-d')-$ligne["ANNEE_ENTRE"]." ans)"?></td>
              <td style= "text-align: center; vertical-align: middle; "><?= $ligne['NUMERO_CNPS'] ?></td>
              <td style= "text-align: center; vertical-align: middle; ">
              <a  href="pdf-profil?CODE_ELEVE=<?=$ligne['ID_ELEVE']?>" target="_blank" ><i style="color: green;" class="fa fa-print"></i></a>
              </td>
              <td style= "text-align: center; vertical-align: middle; ">
               <a  href="modif-eleve?CODE_ELEVE=<?=$ligne['ID_ELEVE']?>" ><i style="color: blue;" class="fa fa-edit"></i></a>
              </td>
              <th style= "text-align: center; vertical-align: middle; ">
                <a href="?ID_ENSEI_STATUT=<?=$ligne['ID_ENS']?>"><?php if ($ligne['STATUT']==0) {
                  echo '<i style="color: red;" class="fa fa-archive"></i>';
              }else{echo '<i style="color: green;" class="fa fa-times"></i>';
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