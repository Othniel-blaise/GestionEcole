<?php
session_start();

require('fpdf/fpdf.php');
class myPDF extends FPDF
{
    
    function header(){
        $this->Image('Logo.png',30,6,30);
        $this->Image('3.jpg',165,50,25);
        $this->SetFont('Times','B',6);
        $this->Cell(70,65,utf8_decode(('COMMUNE DE PORT BOUËT')),0,0,'C');
        $this->Ln(3);
        $this->Cell(70,65,'-------------------------------',0,0,'C');
        $this->Ln(3);
        $this->Cell(70,65,utf8_decode('DIRECTION DES ACTIVITES CULTURELLES ET DE'),0,0,'C');
        $this->Ln(3);
        $this->Cell(70,65,utf8_decode('PROMOTION HUMAINE (DACPH)'),0,0,'C');
        $this->Cell(200,4,utf8_decode('REPUBLIQUE DE CÔTE DIVOIRE'),0,0,'C');
        $this->Ln(3);
        $this->Cell(340,4,'---------------------------------',0,0,'C');
        $this->Ln(3);
        $this->Cell(340,4,utf8_decode('UNION-DISCIPLINE-TRAVAIL'),0,0,'C');
        $this->Ln(15);
        $date = date('d-m-y');
        $this->SetFont('Times','B',9);
        $this->Cell(330,4,utf8_decode('Fait à Port-Bouët le : ').$date ,0,0,'C');
        $this->Ln(30);
        $this->SetFont('Times','U',17);
        $this->Cell(130,4,utf8_decode("FICHE IDENTIFICATION D'UNE ASSOCIATION"),0,0,'C');
        $this->Ln(15);

        $this->SetFont('Times','',12);
        $this->Cell(29,4,utf8_decode('Identifiant :').$infoAssociation[0]['CODE_SSOCIATION'],0,0,'C');
        $this->Cell(20 ,4,'',0,0,'C');
        $this->Ln(10);
        $this->Cell(40,4,utf8_decode('Nom de structure :'),0,0,'C');
        $this->Cell(140,4,'',0,0,'C');
        $this->Ln(10);
        $this->Cell(40,4,utf8_decode('Date de création :'),0,0,'C');
        $this->Cell(25,4,'',0,0,'C');
        $this->Ln(10);;
        $this->Cell(65,4,utf8_decode('Numéro agrement ou récipissé :'),0,0,'C');
        $this->Cell(75,4,'',0,0,'C');
        $this->Ln(10);
        $this->Cell(42,4,utf8_decode('Numéro DACPH :'),0,0,'C');
        $this->Cell(75,4,'',0,0,'C');
        $this->Ln(10);
        $this->Cell(47,4,utf8_decode('Domaine intervention:'),0,0,'C');
        $this->Cell(100,4,'',0,0,'C');
        $this->Ln(10);
        $this->Cell(47,4,utf8_decode('Localisation du siege:'),0,0,'C');
        $this->Cell(75,4,'',0,0,'C');
        $this->Ln(10);
        $this->Cell(46,4,utf8_decode('Nombre dadherents :'),0,0,'C');
        $this->Cell(50,4,'',0,0,'C');
        $this->Ln(10);
        $this->Cell(37,4,utf8_decode('Objectifs visés :'),0,0,'C');
        $this->Cell(75,4,'',0,0,'C');
        $this->Ln(10);
        $this->Cell(52,4,utf8_decode('Sources de financement :'),0,0,'C');
        $this->Cell(85,4,'',0,0,'C');
        $this->Ln(10);
        $this->Cell(39,4,utf8_decode('Activités phares :'),0,0,'C');
        $this->Cell(85,4,'',0,0,'C');
        $this->Ln(10);
        $this->Cell(38,4,utf8_decode('Raison Sociale :'),0,0,'C');
        $this->Cell(85,4,'',0,0,'C');
        $this->Ln(10);
        $this->Cell(42,4,utf8_decode('Nom du président :'),0,0,'C');
        $this->Cell(85,4,'',0,0,'C');
        $this->Ln(10);
        $this->Cell(25,4,utf8_decode('Contact :'),0,0,'C');
        $this->Cell(40,4,'',0,0,'C');
        $this->Cell(45,4,'',0,0,'C');
        $this->Ln(10);
        $this->Cell(23,4,utf8_decode('Email :'),0,0,'C');
        $this->Cell(85,4,'',0,0,'C');
        $this->Ln(10);
        $this->Cell(42,4,utf8_decode('Nom du secrétaire :'),0,0,'C');
        $this->Cell(85,4,'',0,0,'C');
        $this->Ln(10);
        $this->Cell(25,4,'Contact :',0,0,'C');
        $this->Cell(40,4,'',0,0,'C');
        $this->Cell(45,4,'',0,0,'C');
    
        
        
    }
    function Footer()
{
    // Positionnement à 1,5 cm du bas
    $this->SetY(-20);
    // Police Arial italique 8
    $this->SetFont('times','I',16);
    // Numéro de page
    $this->Cell(0,10,utf8_decode('Pour une vie associative plus dynamique à Port-Bouët'),0,0,'C');
}
}


$pdf = new myPDF();
$pdf->AliasNbPages();
$pdf->AddPage();
$pdf->Output(dest:'', name:'', isUTF8:true);

?>