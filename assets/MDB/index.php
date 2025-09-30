<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <meta http-equiv="x-ua-compatible" content="ie=edge">
  <title>Material Design for Bootstrap</title>
  <!-- MDB icon -->
  <link rel="icon" href="img/mdb-favicon.ico" type="image/x-icon">
  <!-- Font Awesome -->
  <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.11.2/css/all.css">
  <!-- Google Fonts Roboto -->
  <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Roboto:300,400,500,700&display=swap">
  <!-- Bootstrap core CSS -->
  <link rel="stylesheet" href="assets/MDB/css/bootstrap.min.css">
  <!-- Material Design Bootstrap -->
  <link rel="stylesheet" href="assets/MDB/css/mdb.min.css">
  <!-- Your custom styles (optional) -->
  <link rel="stylesheet" href="assets/MDB/css/style.css">
  <!-- MDBootstrap Datatables  -->
<link href="assets/MDB/css/addons/datatables.min.css" rel="stylesheet">
</head>
<body>
  <table id="dtBasicExample" class="table table-striped table-bordered table-sm" cellspacing="0" width="100%">
    <thead>
      <tr>
        <th>Photo</th>
        <th>Nom & Prenom</th>
          
         <th>Contact</th>
        <th>Date de Naissance</th>
        <th>Categorie</th>
        <th>Branche Catégorie</th>
        <th>Ethnie</th>
        <th>Sexe</th>
        <th>Nom du Pere</th>
        <th>Nom de La Mere</th>
        <th>Etat Physique</th>
        <th>Position Geographique</th>
        <th>Profil</th>
        <th>Action</th>
      </tr>
    </thead>
    <tfoot>
      <tr>
        <th>Photo</th>
        <th>Nom & Prenom </th>
        
        <th>Contact</th>
        <th>Date de Naissance</th>
        <th>Categorie</th>
        <th>Branche Catégorie</th>
        <th>Ethnie</th>
        <th>Sexe</th>
        <th>Nom du Pere</th>
        <th>Nom de La Mere</th>
        <th>Etat Physique</th>
        <th>Position Geographique</th>
        <th>Profil</th>
                            
        <th></th>
      </tr>
    </tfoot>
    <tbody>
     <?php
foreach($resultats as $ligne) {
?>
<tr >
<td><img src="<?= $ligne['PHOTO'] ?>" style="width: 50px; height:50px; border: raduis 2px;" alt="PHOTO"></td>
<td align="center"><?= $ligne['NOM']  ." ".  $ligne['PRENOM'] ?></td>
 
<td><?= $ligne['CONTACT'] ?></td>
<td align="center"><?= $ligne['DATE_NAISSANCE'] ?></td>
<td align="center"><?= $ligne['CATEGORIE'] ?></td>
<td align="center"><?= $ligne['BRANCHE_CATE'] ?></td>
<td align="center"><?= $ligne['ETHNIE'] ?></td>
<td align="center"><?= $ligne['SEXE'] ?></td>
<td align="center"><?= $ligne['NOM_PERE'] ?></td>
<td align="center"><?= $ligne['NOM_MERE'] ?></td>
<td align="center"><?= $ligne['ETAT_PHYSIQUE'] ?></td>
<td align="center"><?= $ligne['POSITION_GEO'] ?></td>
<td align="center"><a href="profil-fidele" ><i style="color:aqua;" class="fa fa-user"></i></a></td>
 
 
<th>
  <a  href="modif-fidele?IDENTIFIANT=<?=$ligne['IDENTIFIANT']?>" ><i style="color: green;" class="fa fa-edit"></i></a>
  <a href="?deleteTA=<?=$ligne['IDENTIFIANT']?>" ><i style="color: red;" class="fa fa-trash"></i></a>
</th>
</tr>
<?php } ?>
    </tbody>
  </table>

  <!-- jQuery -->
  <script type="text/javascript" src="js/jquery.min.js"></script>
  <!-- Bootstrap tooltips -->
  <script type="text/javascript" src="js/popper.min.js"></script>
  <!-- Bootstrap core JavaScript -->
  <script type="text/javascript" src="js/bootstrap.min.js"></script>
  <!-- MDB core JavaScript -->
  <script type="text/javascript" src="js/mdb.min.js"></script>
  <!-- MDBootstrap Datatables  -->
<script type="text/javascript" src="js/addons/datatables.min.js"></script>
  <!-- Your custom scripts (optional) -->
  <script >
    $(document).ready(function () 
    {
      $('#dtBasicExample').DataTable();
      $('.dataTables_length').addClass('bs-select');
    });
  </script>

</body>
</html>
