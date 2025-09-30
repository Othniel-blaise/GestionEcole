<?php include('includes/header.php') ?>
 <section id="main-content">
     
      <section class="wrapper">
      
        <!-- INLINE FORM ELELEMNTS -->
        <div class="row mt">
          <div class="col-lg-12">
            <div class="content-panel">
            <h1>LISTE DES MERES</h1>
            <div style="padding:10px;";>
                <button class="btn btn-theme"><a href="ajout-mere">Retour</a> </button>
              </div>
            <table id="dtBasicExample" class="table table-hover right-divider hidden-sm hidden-xs">
                <hr>
                <thead>
                  <tr>
                  <th>N°</th>
                    <th>Nom & Prénom</th>
                    <th>Nationalité</th>
                    <th>Contact</th>
                    <th>Profession</th>
                    <th>Résidence</th>
                    <th>Modifier</th>
                    <th>Supprimer</th>
                  </tr>
                </thead>
                <tbody>
                <?php
                $i=1;
            foreach($resultats as $ligne) {
          ?>
            <tr >
            <td><?= $i++ ?></td>
            <td><?= $ligne['MER_NOM']." ".$ligne['MER_PRENOM'] ?></td>
              <td><?= $ligne['MER_NATIONALITE'] ?></td>
              <td><?= $ligne['MER_CONTACT'] ?></td>
              <td><?= $ligne['MER_PROFESSION'] ?></td>
              <td><?= $ligne['MER_RESIDENCE'] ?></td>
            
              <td style="text-align:center;">
               <a  href="modif-mere?ID_MERE=<?=$ligne['ID_MERE']?>" ><i style="color: blue;" class="fa fa-edit"></i></a>
              </td>
              <td style="text-align:center;">
               <a  href="?ID_MERE=<?=$ligne['ID_MERE']?>" ><i style="color: red;" class="fa fa-trash"></i></a>
              </td>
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