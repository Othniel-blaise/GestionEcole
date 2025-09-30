<?php
 //recuperation
 // echo '<pre>';
  //die(var_dump($resultats));

    // Créer nouveau PDF
    $pdf = new TCPDF(PDF_PAGE_ORIENTATION, PDF_UNIT, PDF_PAGE_FORMAT, true, 'UTF-8', false);

    // set document information
    $pdf->SetCreator(PDF_CREATOR);
    $pdf->SetAuthor('N\'DAH CONSTANT');
    $pdf->SetTitle($eleve[0]["NOM"]);



    $pdf->SetFont("Times", '', 11);
    // remove default header/footer
    $pdf->setPrintHeader(false);
    $pdf->setPrintFooter(false);

    $pdf->AddPage();

    // La facture

    if (!isset($_SESSION['post']))
    {
        $fiche = '
        <style type="text/css">
            img
            {
                width: 800%;
            }
            p{
                
                font-size: 10px;
            }
            tr, td
            {
                HEIGHT="90";
                line-height: 20px;
            }
            td
            {
                HEIGHT="90";
            }
        
        </style>
        
        <page backtop="10mm" backleft="10mm" backright="10mm" backbottom="10mm">
        
        <table  align="left">
        <tr>
        <td><img style="width:100px; height:90px;" src="'.$ECOLE[0]["LOGO"].'" ></td>
        <td align="center" colspan="3" style="font-size:15px; color:;"> SUIVI DE PAIEMENT <br><br></td>
        <td align="center"><img src="assets/img/img.jpg" ></td>
    </tr><br>

    <tr>
                <td>Matricule Ecole  :</td>
                <td colspan="2">'.($eleve[0]["MATRICULE_ECOLE"]).'</td>
            
            </tr>

    <tr>
                    <td>Nom  :</td>
                    <td colspan="2">'.mb_strtoupper($eleve[0]["NOM"]).'</td>
                   
                
                </tr>
                <tr>
                    <td>Prenoms :</td>
                    <td colspan="2">'.mb_strtoupper($eleve[0]["PRENOM"]).'</td>
                    <td rowspan="5"  align="right" ><img style="width:100px; height:90px;" src="'.$eleve[0]["PHOTO"].'"></td>
                </tr>
                <tr>
                    <td>Sexe :</td>
                    <td>'.mb_strtoupper($eleve[0]["SEXE"]).'</td>
                    
                </tr>
                <tr>
                    <td>Date de Naissance :</td>
                    <td>'.date('d/m/Y',strtotime($eleve[0]["DATE_NAISSANCE"] )).'</td>
                    
                </tr>
                <tr>
                    <td>Lieu de Naissance :</td>
                    <td>'.mb_strtoupper($eleve[0]["LIEU_NAISSANCE"], 'UTF8').'</td>
                    
                </tr>

                <tr>
                <td>Classe :</td>
                <td>'.mb_strtoupper($eleve[0]["LIBELLE_SECTION"], 'UTF8').'</td>
                
            </tr>
   
        </table>    

        <table class="table table-hover right-divider hidden-sm hidden-xs">
        <hr>
        <thead>
          <tr>
            <th>VERSEMENTS</th>
            <th>DATE</th>
            <th>MONTANT</th>
          </tr>
         
        </thead>
   
        <tbody>
        <?php
    foreach($eleve as $ligne) {
  ?>
  
    <tr >
    <td>'.$resultats[0]["LIBELLE_TYPE_VERSEMENT"].'</td>
    <td>'.$resultats[0]["DATE_PAIEMENT"].'</td>
    <td>'.$resultats[0]["MONTANT_PAIEMENT"].'</td>
    </tr>
    
    <tr >
    <td>'.$resultats[1]["LIBELLE_TYPE_VERSEMENT"].'</td>
    <td>'.$resultats[1]["DATE_PAIEMENT"].'</td>
    <td>'.$resultats[1]["MONTANT_PAIEMENT"].'</td>
    </tr>
    <tr >
    <td>'.$resultats[2]["LIBELLE_TYPE_VERSEMENT"].'</td>
    <td>'.$resultats[2]["DATE_PAIEMENT"].'</td>
    <td>'.$resultats[2]["MONTANT_PAIEMENT"].'</td>
    </tr>
    <tr >
    <td>'.$resultats[3]["LIBELLE_TYPE_VERSEMENT"].'</td>
    <td>'.$resultats[3]["DATE_PAIEMENT"].'</td>
    <td>'.$resultats[3]["MONTANT_PAIEMENT"].'</td>
    </tr>
    <tr >
    <td>'.$resultats[4]["LIBELLE_TYPE_VERSEMENT"].'</td>
    <td>'.$resultats[4]["DATE_PAIEMENT"].'</td>
    <td>'.$resultats[4]["MONTANT_PAIEMENT"].'</td>
    </tr>
    <tr >
    <td>'.$resultats[5]["LIBELLE_TYPE_VERSEMENT"].'</td>
    <td>'.$resultats[5]["DATE_PAIEMENT"].'</td>
    <td>'.$resultats[5]["MONTANT_PAIEMENT"].'</td>
    </tr>
    <tr >
    <td>'.$resultats[6]["LIBELLE_TYPE_VERSEMENT"].'</td>
    <td>'.$resultats[6]["DATE_PAIEMENT"].'</td>
    <td>'.$resultats[6]["MONTANT_PAIEMENT"].'</td>
    </tr>
    <tr >
    <td>'.$resultats[7]["LIBELLE_TYPE_VERSEMENT"].'</td>
    <td>'.$resultats[7]["DATE_PAIEMENT"].'</td>
    <td>'.$resultats[7]["MONTANT_PAIEMENT"].'</td>
    </tr>
    <tr >
    <td>'.$resultats[8]["LIBELLE_TYPE_VERSEMENT"].'</td>
    <td>'.$resultats[8]["DATE_PAIEMENT"].'</td>
    <td>'.$resultats[8]["MONTANT_PAIEMENT"].'</td>
    </tr>
    <?php } ?>
        </tbody>
      </table>
      <table class="table table-hover right-divider hidden-sm hidden-xs">
      <tr >
      <td></td>
      <td><span align="rigth" style="font-size:15px; color:;"><i>Total :
      </i></span></td>
      <td><span  style="font-size:15px; color:;"><i>'.($montant[0]['montant']). ' CFA
      </i></span></td>
      </tr>
      <tr >
      <td></td>
      <td><span align="rigth" style="font-size:15px; color:;"><i>Reste :
      </i></span></td>
      <td><span  style="font-size:15px; color:;"><i>'.($eleve[0]["SCOLARITE"] + $eleve[0]["ANNEXE"]- $montant[0]['montant']). ' CFA
      </i></span></td>
      </tr>
    </table>

      <div>
      <p align="center"><i>'.mb_strtoupper($ECOLE[0]["NOM_ECOLE"], 'UTF-8').'
      </i></p>
      <table>
     

      <tr>
      <td colspan="3"  align="rigth">Fait à Abidjan le ' .date('d/m/Y').'</td>
     </tr>
      </table>
        </page>    
    ';
    }
    else
    {
        $fiche = "<h1>Erreur 404</h1>";
    }

    // Output the HTML content
    $pdf->writeHTML($fiche, true, false, true, false, '');

    $pdf->lastPage();


    ob_clean();
    ///die($pdf->Output($file, 'I'));

    $pdf->Output('ETAT', 'I');

