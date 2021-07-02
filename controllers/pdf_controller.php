<?php
require('fpdf/fpdf.php');
class myPDF extends FPDF
{
    function header(){
        $this->Image('Logo.png',30,6,30);
        $this->Image('2.jpg',165,50,25);
        $this->SetFont('Times','B',6);
        $this->Cell(70,65,'COMMUNE DE PORT BOUËT',0,0,'C');
        $this->Ln(3);
        $this->Cell(70,65,'-------------------------------',0,0,'C');
        $this->Ln(3);
        $this->Cell(70,65,'DIRECTION DES ACTIVITES CULTURELLES ET DE',0,0,'C');
        $this->Ln(3);
        $this->Cell(70,65,'PROMOTION HUMAINE (DACPH)',0,0,'C');
        $this->Cell(200,4,'REPUBLIQUE DE COTE DIVOIRE',0,0,'C');
        $this->Ln(3);
        $this->Cell(340,4,'---------------------------------',0,0,'C');
        $this->Ln(3);
        $this->Cell(340,4,'UNION-DISCIPLINE-TRAVAIL',0,0,'C');
        $this->Ln(15);
        $this->SetFont('Times','B',9);
        $this->Cell(330,4,'Fait à Port-Bouët le : 22/07/2021',0,0,'C');
        $this->Ln(30);
        $this->SetFont('Times','U',17);
        $this->Cell(130,4,'FICHE IDENTIFICATION D UNE ASSOCIATION',0,0,'C');
        $this->Ln(20);
        $this->SetFont('Times','',12);
        $this->Cell(29,4,'Identifiant :',0,0,'C');
        $this->Cell(20 ,4,'',0,0,'C');
        $this->Ln(10);
        $this->Cell(40,4,'Nom de structure :',0,0,'C');
        $this->Cell(140,4,'',0,0,'C');
        $this->Ln(10);
        $this->Cell(43,4,'Date de création :',0,0,'C');
        $this->Cell(25,4,'',0,0,'C');
        $this->Ln(10);;
        $this->Cell(76,4,'Numéro agrement ou récipissé :',0,0,'C');
        $this->Cell(75,4,'',0,0,'C');
        $this->Ln(10);
        $this->Cell(45,4,'Numéro DACPH :',0,0,'C');
        $this->Cell(75,4,'',0,0,'C');
        $this->Ln(10);
        $this->Cell(47,4,'Domaine intervention:',0,0,'C');
        $this->Cell(100,4,'',0,0,'C');
        $this->Ln(10);
        $this->Cell(47,4,'Localisation du siege:',0,0,'C');
        $this->Cell(75,4,'',0,0,'C');
        $this->Ln(10);
        $this->Cell(46,4,'Nombre dadherents :',0,0,'C');
        $this->Cell(50,4,'',0,0,'C');
        $this->Ln(10);
        $this->Cell(37,4,'Objectifs vises :',0,0,'C');
        $this->Cell(75,4,'',0,0,'C');
        $this->Ln(10);
        $this->Cell(52,4,'Sources de financement :',0,0,'C');
        $this->Cell(85,4,'',0,0,'C');
        $this->Ln(10);
        $this->Cell(39,4,'Activites phares :',0,0,'C');
        $this->Cell(85,4,'',0,0,'C');
        $this->Ln(10);
        $this->Cell(38,4,'Raison Sociale :',0,0,'C');
        $this->Cell(85,4,'',0,0,'C');
        $this->Ln(10);
        $this->Cell(42,4,'Nom du president :',0,0,'C');
        $this->Cell(85,4,'',0,0,'C');
        $this->Ln(10);
        $this->Cell(25,4,'Contact :',0,0,'C');
        $this->Cell(40,4,'',0,0,'C');
        $this->Cell(45,4,'',0,0,'C');
        $this->Ln(10);
        $this->Cell(23,4,'Email :',0,0,'C');
        $this->Cell(85,4,'',0,0,'C');
        $this->Ln(10);
        $this->Cell(42,4,'Nom du secretaire :',0,0,'C');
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
    $this->SetFont('times','I',10);
    // Numéro de page
    $this->Cell(0,10,'Pour une vie associative plus dynamique à Port-Bouët',0,0,'C');
}
}


$pdf = new myPDF();
$pdf->AliasNbPages();
$pdf->AddPage();
$pdf->Output();

?>