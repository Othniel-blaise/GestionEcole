<?php
 //recuperation
  //echo '<pre>';
  // die(var_dump($domaine));

    // Créer nouveau PDF
    $pdf = new TCPDF(PDF_PAGE_ORIENTATION, PDF_UNIT, PDF_PAGE_FORMAT, true, 'UTF-8', false);

    // set document information
    $pdf->SetCreator(PDF_CREATOR);
    $pdf->SetAuthor('N\'DAH CONSTANT');
    $pdf->SetTitle($infoEleve["NOM"]);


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
                HEIGHT="90";
                line-height: 25px;
            }
            td
            {
                HEIGHT="90";
            }
        
        </style>
        
        <page backtop="10mm" backleft="10mm" backright="10mm" backbottom="10mm">
        
        <table  align="left">
        <tr>
        <td><img style="width:100px; height:90px;"  src="'.$ECOLE[0]["LOGO"].'" ></td>
        <td align="center" style="font-size:15px;"><b> FICHE D\'IDENTIFICATION</b></td>
        <td><img src="assets/img/img.jpg" ></td>
    </tr>
  
    <tr>
                    <td align=""><b>ELEVE</b></td>
                </tr>
                <tr>
                <td>Matricule Ecole  :</td>
                <td colspan="2">'.($infoEleve[0]["MATRICULE_ECOLE"]).'</td>
                
            </tr>
                <tr>
                    <td>Nom :</td>
                    <td>'.mb_strtoupper($infoEleve[0]["NOM"], 'UTF-8').'</td>
                    <td rowspan="5"  align="center" ><img  width="110" height="120" src="'.$infoEleve[0]["PHOTO"].'"></td>
                </tr>
                <tr>
                    <td>Prénoms :</td>
                    <td>'.mb_strtoupper($infoEleve[0]["PRENOM"], 'UTF-8').'</td>
                    
                </tr>
                <tr>
                    <td>Date de Naissance :</td>
                    <td>'.date('d/m/Y',strtotime($infoEleve[0]["DATE_NAISSANCE"] )).'</td>
                    
                </tr>
                <tr>
                    <td>Lieu de Naissance :</td>
                    <td colspan="2">'.mb_strtoupper($infoEleve[0]["LIEU_NAISSANCE"], 'UTF-8').'</td>
                    
                </tr>
                <tr>
                <td>N° Acte de Naissance :</td>
                <td>'.mb_strtoupper($eleve[0]["NUMERO_ACTE"]).'</td>
                
            </tr>
                <tr>
                <td>Sexe :</td>
                <td>'.mb_strtoupper($infoEleve[0]["SEXE"], 'UTF-8').'</td>
                
            </tr>
                <tr>
                    <td>Nationalité :</td>
                    <td colspan="2">'.mb_strtoupper($infoEleve[0]["NATIONALITE"], 'UTF-8')." ".mb_strtoupper($infoEleve[0]["NATION_ETRAN"], 'UTF-8').'</td>
            
                 </tr>
                 <tr>
                    <td>Classe :</td>
                    <td colspan="2">'.mb_strtoupper($infoEleve[0]["LIBELLE_SECTION"], 'UTF-8').'</td>
            
                 </tr>
                 <tr>
                  
                    <td colspan="2"><b>PARENTS</b></td>
            
                 </tr>  
                 <tr>
                    <td align="center"><b>PERE</b></td>
                </tr>
               
                <tr>
                    <td>Nom et Prénoms :</td>
                    <td colspan="2">'.mb_strtoupper($infoEleve[0]["PER_NOM"], 'UTF-8').'  '.mb_strtoupper($infoEleve[0]["PER_PRENOM"], 'UTF-8').'</td>
                    
                </tr>
                <tr>
                    <td>Profession :</td>
                    <td colspan="2">'.mb_strtoupper($infoEleve[0]["PER_PROFESSION"], 'UTF-8').'</td>
                    
                    
                </tr>
                <tr>
                    <td>Lieu de residence :</td>
                    <td colspan="2">'.mb_strtoupper($infoEleve[0]["PER_RESIDENCE"], 'UTF-8').'</td>
                    
                    
                </tr>
            <tr>
            <td>Contact :</td>
            <td colspan="2">'.mb_strtoupper($infoEleve[0]["PER_CONTACT"], 'UTF-8').'</td>
            
        </tr>

        <tr>
                    <td align="center"><b>MERE</b></td>
                </tr>
               
                <tr>
                    <td>Nom et Prénoms :</td>
                    <td colspan="2">'.mb_strtoupper($infoEleve[0]["MER_NOM"], 'UTF-8').'  '.mb_strtoupper($infoEleve[0]["MER_PRENOM"], 'UTF-8').'</td>
                    
                </tr>
                <tr>
                    <td>Profession :</td>
                    <td colspan="2">'.mb_strtoupper($infoEleve[0]["MER_PROFESSION"], 'UTF-8').'</td>
                    
                    
                </tr>
                <tr>
                    <td>Lieu de residence :</td>
                    <td colspan="2">'.mb_strtoupper($infoEleve[0]["MER_RESIDENCE"], 'UTF-8').'</td>
                    
                    
                </tr>
            <tr>
            <td>Contact :</td>
            <td colspan="2">'.mb_strtoupper($infoEleve[0]["MER_CONTACT"], 'UTF-8').'</td>
            
        </tr>
           
            
        </table>
        <div><p align="center"><b><i>'.mb_strtoupper($ECOLE[0]["NOM_ECOLE"], 'UTF-8').'
        </i></b></p></div>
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


