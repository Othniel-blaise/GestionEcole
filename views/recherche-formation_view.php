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
                <h1 class="h4 text-gray-900 mb-4">RECHERCHE DE FORMATION</h1>
              </div>
              <form class="user" method="post">
                <div class="form-group row">
                  <div class="col-sm-4">
                    <label for="date_debut">DE :</label>
                    <input type="date" class="form-control " id="date_debut" name="date_debut" placeholder="" value="<?php if(isset($numero_user)) { echo $numero_user; }?>">
                  </div>
                  <div class="col-sm-4">
                    <label for="date_fin">A :</label>
                    <input type="date" class="form-control " id="date_fin" name="date_fin" placeholder="" value="<?php if(isset($numero_user)) { echo $numero_user; }?>">
                  </div>
                  <div class="col-sm-4">
                    <label for=""></label>
                    <input type="submit"  class="btn btn-primary btn-user btn-block " name="recherche" value="RECHERCHE">
                  </div>
                </div>
               
              </form>
              <hr>
                        <?php 
                            if (isset($success)) 
                            {
                            echo'<div class="alert alert-success">'.$success."</div>"   ;
                            }
                            if (isset($erreur)) 
                            {
                              echo'<div class="alert alert-danger">'.$erreur."</div>"   ;
                             }
                        ?>
            </div>
          </div>
        </div>
      </div>
    </div>

  </div>

<?php include('includes/footer.php')?>