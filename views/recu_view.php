<?php
 //recuperation
  //echo '<pre>';
  // die(var_dump($domaine));

    // Créer nouveau PDF
    $pdf = new TCPDF(PDF_PAGE_ORIENTATION, PDF_UNIT, PDF_PAGE_FORMAT, true, 'UTF-8', false);

    // set document information
    $pdf->SetCreator(PDF_CREATOR);
    $pdf->SetAuthor('N\'DAH CONSTANT');
    $pdf->SetTitle($President["MATRICULE_ELEVE"]);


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
                width: 1000%;
            }
            p{
                font-size: 10px;
            }
            tr, td
            {
                HEIGHT="100";
                line-height: 20px;
            }
            td
            {
                HEIGHT="90";
            }
        
        </style>
        
        <page backtop="5mm" backleft="5mm" backright="5mm" backbottom="5mm">
        <table  align="left"  style="border:2px solid black; ">
        <tr>
        <td><img src="'.$ECOLE[0]["LOGO"].'" ></td>
        <td align="center" colspan="3" style="font-size:20px; color:;"> REÇU DE PAIEMENT <br><u  style="color:black;">'.mb_strtoupper($ECOLE[0]["GROUPE_ECOLE"], 'UTF-8')." ".mb_strtoupper($ECOLE[0]["NOM_ECOLE"], 'UTF-8').'</u><br><span style="font-size:15px; color:;">Année Scolaire : '.strtoupper($eleve[0]["LIBELLE_ANNEE_SCOLAIRE"]).'</span></td>
        <td align="center"><img src="assets/img/img.jpg" ></td>
    </tr>
    <tr>
    
</tr>
<tr>
<td></td>

</tr>
            <tr>
                <td>Matricule Ecole  :</td>
                <td colspan="2">'.($eleve[0]["MATRICULE_ECOLE"]).'</td>
            
            </tr>
<tr>
                <td>Nom  :</td>
                <td colspan="2">'.mb_strtoupper($eleve[0]["NOM"]).'</td>
                <td style="border:2px solid black" align="right">Reçu N° : 000'.($eleve[0]["ID_PAIEMENT"]).'</td>
            
            </tr>
            <tr>
                <td>Prenoms :</td>
                <td colspan="3">'.mb_strtoupper($eleve[0]["PRENOM"]).'</td>
               
            </tr>
            <tr>
                <td>Classe :</td>
                <td colspan="3">'.mb_strtoupper($eleve[0]["LIBELLE_SECTION"]).'</td>
               
            </tr>
            <tr>
                <td>Sexe :</td>
                <td>'.mb_strtoupper($eleve[0]["SEXE"]).'</td>
               
                <td  colspan="2" align="right">Signature et Cachet</td>
            </tr>
            
            <tr>
            <td>Montant versé:</td>
            <td>'.($eleve[0]['MONTANT_PAIEMENT']).' CFA</td>
            
            
        </tr>
        <tr>
            <td>Prestation:</td>
            <td colspan="2">'.mb_strtoupper($eleve[0]["LIBELLE_TYPE_VERSEMENT"]).'</td>   
        </tr>
        <tr>
        
        <td colspan="2">Fait à Abidjan le, '.date('d/m/Y',strtotime($eleve[0]['DATE_PAIEMENT'] )).'</td>   
    </tr>
        </table><br>
       <hr>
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

    $pdf->Output('Fiche Identification', 'I');


