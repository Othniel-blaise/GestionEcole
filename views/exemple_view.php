<?php
//debug($ECOLE);
    $pdf = new TCPDF(PDF_PAGE_ORIENTATION, PDF_UNIT, PDF_PAGE_FORMAT, true, 'UTF-8', false);
    $PDF_HEADER_LOGO = ($ECOLE[0]['LOGO']);//any image file. check correct path.
    $PDF_HEADER_LOGO_WIDTH = "20";
    $PDF_HEADER_TITLE = ($ECOLE[0]['GROUPE_ECOLE'])." ". ($ECOLE[0]['NOM_ECOLE']);
    $PDF_HEADER_STRING = " ";
    $pdf->SetHeaderData($PDF_HEADER_LOGO, $PDF_HEADER_LOGO_WIDTH, $PDF_HEADER_TITLE, $PDF_HEADER_STRING);
    $pdf ->SetTitle('Liste Ce1');

    $pdf ->AddPage();   
    $fiche ='<h1 style = "text-align:center;"><u> LISTE DES ELEVES DE CE1</u></h1><h6>' .date('d/m/Y').'</h6>';
   // $fiche ='<h1 style = "text-align:center;">'.$ECOLE[0]['NOM_ECOLE'].'</h1>';


   $fiche .='<table border="1" cellpadding="1">

   <tr>
   <td><img style="width:100px; height:90px;" src="'.$ECOLE[0]["LOGO"].'" ></td>
   <td align="center" colspan="3" style="font-size:15px; color:;"> SUIVI DE PAIEMENT <br><br></td>
   <td align="center"><img src="assets/img/img.jpg" ></td>
</tr><br>
  <tbody>';
          $i = 1;
          foreach ($resultats as $key => $ligne)
          {

            $fiche.=' <tr>
            <td style = "text-align:center; width:25px; vertical-align: middle">'.$i++.'</td>
            <td style = "text-align:center; width:130px; vertical-align: middle">'.$ligne['NOM'].'</td>
            <td style = "text-align:center; width:250px; vertical-align: middle">'.$ligne['PRENOM'].'</td>
            <td style = "text-align:center;">'.date('d/m/Y',strtotime($ligne['DATE_NAISSANCE'])).'</td>
            <td style = "text-align:center; width:40px; vertical-align: middle">'.$ligne['SEXE'].'</td>
                          
                      
            </tr>';
          }

  $fiche .='</tbody>
             </table>'; 
             
    $fiche .='<table border="1" cellpadding="1">

    <thead>
    <tr  bgcolor="ffffaa">
      <th style = "text-align:center; width:25px; vertical-align: middle">N°</th>
      <th style = "text-align:center; width:130px; vertical-align: middle">NOM</th>
      <th style = "text-align:center; width:250px; vertical-align: middle">PRENOMS</th>
      <th style = "text-align:center;">DATE NAIS </th>
      <th style = "text-align:center; width:40px; vertical-align: middle">SEXE</th>
    </tr>
  </thead>
  <tbody>';
          $i = 1;
          foreach ($resultats as $key => $ligne)
          {

            $fiche.=' <tr>
            <td style = "text-align:center; width:25px; vertical-align: middle">'.$i++.'</td>
            <td style = "text-align:center; width:130px; vertical-align: middle">'.$ligne['NOM'].'</td>
            <td style = "text-align:center; width:250px; vertical-align: middle">'.$ligne['PRENOM'].'</td>
            <td style = "text-align:center;">'.date('d/m/Y',strtotime($ligne['DATE_NAISSANCE'])).'</td>
            <td style = "text-align:center; width:40px; vertical-align: middle">'.$ligne['SEXE'].'</td>
                          
                      
            </tr>';
          }

  $fiche .='</tbody>
             </table>'; 

    // Output the HTML content
    $pdf->writeHTML($fiche);

   $pdf->Output('home_view', 'I');
