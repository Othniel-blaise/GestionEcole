<?php

include('includes/header.php');
 ?>

<div class="container-fluid">

    <!-- DataTales Example -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">RECHERCHE PAR DOMAINE</h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <form method="post">
                    <div class="form-group row">
                        <div class="col-sm-4">
                            <select class="form-control" id="CODE_DOMAINE" name="CODE_DOMAINE" palceholder="">
                                <option value="">---Choisir---</option>
                                <?php foreach ($listeDesDomaine as $key => $domaine): ?>
                                <option value="<?=$domaine['CODE_DOMAINE']?>"><?=$domaine['LIBELLE_DOMAINE']?></option>
                                <?php endforeach ?>
                            </select>
                        </div>
                        <div class="col-sm-3 mb-2 mb-sm-0">
                            <input type="submit" class="btn btn-primary btn-user btn-block" name="recherche"
                                value="RECHERCHER">
                        </div>
                        <div class="col-sm-5 mb-3 mb-sm-0">
                        </div>
                    </div>
                </form>
                <table class="table table-bordered" id="" width="100%" cellspacing="0">
                    <thead>
                        <tr>
                            <th>STRUCTURE</th>
                            <th>PRESIDENT</th>
                            <th>NUMERO</th>
                            <th>EMAIL</th>
                            <th>DATE CREATION</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($size) : ?>
                          <?php foreach($association as $ligne) { ?>
                          <tr>
                              <td><?= $ligne['association'] ?></td>
                              <td><?= $ligne['membre']." ".$ligne['prenom'] ?></td>
                              <td><?= $ligne['contact'] ?></td>
                              <td><?= $ligne['mail'] ?></td>
                              <td><?= $ligne['date'] ?>
                              </td>
                          </tr>
                          <?php } ?>
                        <?php endif; ?>

                        <?php if (!$size) : ?>
                          <span style="color: red">*Aucun enregistrement trouvé</span>
                        <?php endif; ?>
                    </tbody>
                </table>
                <hr>

            </div>
        </div>
    </div>

</div>

<?php include('includes/footer.php')?>