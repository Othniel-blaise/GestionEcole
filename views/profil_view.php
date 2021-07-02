<?php include('includes/header.php')?>

<div class="container">

    <div class="card o-hidden border-0 shadow-lg my-5">
      <div class="card-body p-0">
        <!-- Nested Row within Card Body -->
        <div class="row">
          <div class="col-lg-1 d-none d-lg-block">
          </div>
          <div class="col-lg-10">
            <div class="p-5">
              <div class="text-center">
                <h1 class="h4 text-gray-900 mb-4"><u>Mon Profil</u></h1>
              </div>
              <div align="center">
                     <img class="img-profile rounded-circle " src="<?php echo $_SESSION['PHOTO_USER'] ?>" width="130" height="130"><br>
                    NOM : <?php echo strtoupper($_SESSION['NOM_USER']) ?><br>
                    PRENOM : <?php echo strtoupper($_SESSION['PRENOM_USER']) ?><br>
                    N° TELEPHONE : (+225) <?php echo $_SESSION['NUMERO_USER'] ?><br>
                    EMAIL : <?php echo $_SESSION['EMAIL_USER'] ?><br>
                    MATRICULE : <?php echo $_SESSION['MATRICULE_USER'] ?><br>
                    LOGIN : <?php echo $_SESSION['LOGIN_USER'] ?><br>
                    RÔLE : <?php echo $_SESSION['LIBELLE_ROLE'] ?><br>
                    FONCTION : <?php echo $_SESSION['LIBELLE_FONCTION'] ?><br>
                    DIRECTION : <?php echo $_SESSION['LIBELLE_DIRECTION'] ?><br><br>
                    <a href="modification-utilisateur?id_user=<?=$_SESSION['ID_USER']?>" class="btn btn-primary btn-user">Modifier mon compte</a><br><br>
            </div>
            </div>
          </div>
        </div>
      </div>
    </div>

  </div>

<?php include('includes/footer.php')?>