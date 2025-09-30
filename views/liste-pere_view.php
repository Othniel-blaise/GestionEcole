<?php include('includes/header.php') ?>
 <section id="main-content">
      <section class="wrapper">
        
        <!-- INLINE FORM ELELEMNTS -->
        <div class="row mt">
          <div class="col-lg-12">
            <div class="content-panel">
            <h1>LISTE DES PERES</h1>
            <div style="padding:10px;"; >
                <button class="btn btn-theme"><a href="ajout-pere">Retour</a> </button>
              </div>
            <table id="dtBasicExample"class="table table-hover right-divider hidden-sm hidden-xs">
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
            <td><?= $ligne['PER_NOM']." ".$ligne['PER_PRENOM'] ?></td>
              <td><?= $ligne['PER_NATIONALITE'] ?></td>
              <td><?= $ligne['PER_CONTACT'] ?></td>
              <td><?= $ligne['PER_PROFESSION'] ?></td>
              <td><?= $ligne['PER_RESIDENCE'] ?></td>
            
              <td style="text-align:center;">
               <a  href="modif-pere?ID_PERE=<?=$ligne['ID_PERE']?>" ><i style="color: blue;" class="fa fa-edit"></i></a>
              </td>
              <td style="text-align:center;">
               <a  href="?ID_PERE=<?=$ligne['ID_PERE']?>" ><i style="color: red;" class="fa fa-trash"></i></a>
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