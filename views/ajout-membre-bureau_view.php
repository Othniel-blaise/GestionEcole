<?php include('includes/header.php')?>

<div class="container">

    <div class="card o-hidden border-0 shadow-lg my-5">
      <div class="card-body p-0">
        <!-- Nested Row within Card Body -->
        <div class="row d-flex justify-content-center">
          <div class="col-lg-12">
            
            <button id="Array_name" class=" add_fields bg-danger form-control col-sm-4 mb-3 mb-sm-0" style="position: fixed;  left: 180vh; z-index: 10; top: 25vh; width: 50px;">+</button>
          
            <div class="p-5">
              <div class="text-center">
                <h1 class="h4 text-gray-900 mb-4">Ajouter un ou plusieurs Membre(s) du Bureau</h1>
              </div>  
              <form class="user" method="post">
              <div class="wrapper">
                <div class="form-group row">
                  <div class="col-sm-4 mb-3 mb-sm-0">
                    <label for="id_association">ID Association </label>
                    <input type="text" class="form-control" id="id_association" name="id_association" placeholder="" value="<?php if(isset($nom_user)) { echo $nom_user; }?>">
                  </div>
                  <div class="col-sm-4 mb-3 mb-sm-0">
                    <label for="prenom_user">Nom</label>
                    <input type="text" class="form-control" id="prenom_user" name="prenom_user" placeholder="" value="<?php if(isset($prenom_user)) { echo $prenom_user; }?>">
                  </div>
                  <div class="col-sm-4">
                    <label for="matricule_user">Prénom</label>
                    <input type="text" class="form-control " id="matricule_user" name="matricule_user"placeholder="" value="<?php 
                    if(isset($matricule_user)) { echo $matricule_user; }?>">
                  </div>
                </div>
                <div class="form-group row">
                  <div class="col-sm-4">
                    <label for="numero_user">Numéro de Téléphone</label>
                    <input type="tel" class="form-control " id="numero_user" name="numero_user" placeholder="" value="<?php if(isset($numero_user)) { echo $numero_user; }?>">
                  </div>
                  <div class="col-sm-8 mb-3 mb-sm-0">
                    <label for="nom_user">Email</label>
                    <input type="email" class="form-control " id="email_user" name="email_user" placeholder="" value="<?php if(isset($email_user)) { echo $email_user; }?>">
                  </div>
                  
                </div>
                <div class="form-group row">
                  <div class="col-sm-4 mb-3 mb-sm-0">
                    <label for="id_fonction">Poste</label>
                    <select class="form-control" id="id_fonction" name="id_fonction" palceholder="Fonction">
                      <option value=""></option>
                     <?php foreach ($listeDesPostes as $key => $Poste): ?>
                            <option value="<?=$Poste['ID_POSTE']?>"><?=$Poste['LIBELLE_POSTE']?></option>
                     <?php endforeach ?>
                
                  </select>
                  </div>
                  <div class="col-sm-4 mb-3 mb-sm-0">
                    <label for="nom_user">Photo</label>
                    <input type="file" class="form-control " id="email_user" name="email_user" placeholder="" value="">
                  </div>
                </div>
              </div>
                <input type="submit"  class="btn btn-primary btn-user btn-block" name="ajoutMembre" value="Créer un Compte">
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

  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.3.1/jquery.min.js">
</script>

    <script>
        
        $(document).ready(function() 
        {
            var max_fields = 5; 
            var wrapper    = $(".wrapper"); 
            var add_button = $(".add_fields"); 
            var x = 1; 
        
            //appel cette function au click 
            $(add_button).click(function(e)
            {
                e.preventDefault();

                //verifier max input
                if(x < max_fields)
                { 
                    x++; //input increment
                    //ajout input
                    $(wrapper).append('<hr><h5>Membre '+x+'</h1><div class="form-group row"> <div class="col-sm-4 mb-3 mb-sm-0"> <label for="id_association">ID Association </label><input type="text" class="form-control" id="id_association" name="id_association'+x+'" placeholder="" value="<?php if(isset($id_association)) { echo $nom_user; }?>"> </div><div class="col-sm-4 mb-3 mb-sm-0"> <label for="nom_user">Nom </label><input type="text" class="form-control" id="nom_user" name="nom_user" placeholder="" value="<?php if(isset($nom_user)) { echo $nom_user; }?>"> </div><div class="col-sm-4 mb-3 mb-sm-0"> <label for="nom_user">ID Association </label><input type="text" class="form-control" id="nom_user" name="nom_user" placeholder="" value="<?php if(isset($nom_user)) { echo $nom_user; }?>"> </div></div><div class="form-group row"> <div class="col-sm-4 mb-3 mb-sm-0"> <label for="nom_user">ID Association </label><input type="text" class="form-control" id="nom_user" name="nom_user" placeholder="" value="<?php if(isset($nom_user)) { echo $nom_user; }?>"> </div><div class="col-sm-8 mb-3 mb-sm-0"> <label for="nom_user">Nom </label><input type="text" class="form-control" id="nom_user" name="nom_user" placeholder="" value="<?php if(isset($nom_user)) { echo $nom_user; }?>"></div></div><div class="form-group row"><div class="col-sm-4 mb-3 mb-sm-0"><label for="id_fonction">Poste</label><select class="form-control" id="id_fonction" name="id_fonction" palceholder="Fonction"><option value=""></option><?php foreach ($listeDesPostes as $key => $Poste): ?>
                            <option value="<?=$Poste['ID_POSTE']?>"><?=$Poste['LIBELLE_POSTE']?></option><?php endforeach ?></select></div><div class="col-sm-4 mb-3 mb-sm-0"><label for="nom_user">Photo</label><input type="file" class="form-control " id="email_user" name="email_user" placeholder="" value=""></div></div>');
                }
                else{
                    alert("Vous pouvez effectuer au maximum 5 enregistrements")
                }
            });  
        });
    </script>

<?php include('includes/footer.php')?>