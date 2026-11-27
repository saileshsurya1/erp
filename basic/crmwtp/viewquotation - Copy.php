<?php require_once('../config.php');
require_once('fpdf17/fpdf.php');
?>


<?php
if(isset($_GET['id'])){

$id = $_GET['id'];

$qry = mysqli_query($con, "SELECT x.*,y.`custmr_name`,z.`sname`,a.`distname` FROM `crmwtp_quotation` x , `crmwtp_enquiry` y,`crmwtp_state` z,`crmwtp_district` a WHERE x.`customer_id`= y.`id` AND x.`state_id`=z.`id` AND x.`dist_id`=a.`id` AND x.`status`='1' AND x.`id`='$id'");


$_SESSION['fetch'] = mysqli_fetch_object($qry);
$quot = $_SESSION['fetch']->quote_no;


class PDF extends FPDF
{
  // Page header
  function Header()
  {

    $this->Rect(5, 5, 200, 287, 'D');
    //if ( $this->PageNo() == 1 ) {
      // Arial bold 15
      $this->SetFont('Arial','B',13);
      // Move to the right
      $this->Cell(80);
      // Title
      $this->Cell(30,5,$_SESSION['fetch']->cmpny_nme,0,0,'C');
      
      $this->Ln(4); 



  


    $this->Ln(3);
    $this->SetFont('Arial','',7);
    $this->Cell(0,0,'_________________________________________________________________________________________________________________________________________________',0,0,'C');


   

    
    
    // Line break
    if ( $this->PageNo() == 2 || $this->PageNo() == 3) {  
        $this->Ln(25);
    } else{
      $this->Ln(3);
    }
    //}
  }

  // Page footer
  function Footer()
  {
      // Position at 1.5 cm from bottom
      $this->SetY(-15);
      // Arial italic 8
      $this->SetFont('Arial','I',8);
      // Page number
      $this->Cell(0,10,'Page '.$this->PageNo().'/{nb}',0,0,'C');
  }
}


// Instanciation of inherited class
$pdf = new PDF();
$pdf->AliasNbPages(); //Defines an alias for the total number of pages at the Footer.
$pdf->AddPage();

$pdf->SetFont('Arial','B',8);
$pdf->Cell(20,3,'Name :');
$pdf->SetFont('Arial','',7);
$pdf->Cell(40,3,$_SESSION['fetch']->custmr_name,'');
$pdf->Cell(60,3);

$pdf->SetFont('Arial','B',8);
$pdf->Cell(30,3,'Quotation Date :');
$pdf->SetFont('Arial','',7);
$pdf->Cell(40,3,$_SESSION['fetch']->quote_date,'');
$pdf->Cell(120,3);



$pdf->Ln(3);
$pdf->Cell(0,0,'__________________________________________________________________________________________________________________________________________________',0,0,'C');
$pdf->Ln(3);

$pdf->SetFont('Arial','B',8);
$pdf->Cell(20,3,'At/Po :');
$pdf->SetFont('Arial','',7);
$pdf->Cell(40,3,$_SESSION['fetch']->address,'');
$pdf->Cell(60,3);

$pdf->SetFont('Arial','B',8);
$pdf->Cell(30,3,'Quotation No :');
$pdf->SetFont('Arial','',7);
$pdf->Cell(40,3,$_SESSION['fetch']->quote_no,'');
$pdf->Cell(120,3);



$pdf->Ln(3);
$pdf->Cell(0,0,'__________________________________________________________________________________________________________________________________________________',0,0,'C');
$pdf->Ln(3);

$pdf->SetFont('Arial','B',8);
$pdf->Cell(20,3,'State :');
$pdf->SetFont('Arial','',7);
$pdf->Cell(40,3,$_SESSION['fetch']->sname,'');
$pdf->Cell(60,3);




$pdf->Ln(3);
$pdf->Cell(0,0,'__________________________________________________________________________________________________________________________________________________',0,0,'C');
$pdf->Ln(3);


$pdf->SetFont('Arial','B',8);
$pdf->Cell(20,3,'District :');
$pdf->SetFont('Arial','',7);
$pdf->Cell(40,3,$_SESSION['fetch']->distname,'');
$pdf->Cell(60,3);



$pdf->Ln(3);
$pdf->Cell(0,0,'__________________________________________________________________________________________________________________________________________________',0,0,'C');
$pdf->Ln(3);


$pdf->SetFont('Arial','B',8);
$pdf->Cell(20,3,'Email :');
$pdf->SetFont('Arial','',7);
$pdf->Cell(40,3,$_SESSION['fetch']->email,'');
$pdf->Cell(60,3);





$pdf->Ln(3);
$pdf->Cell(0,0,'__________________________________________________________________________________________________________________________________________________',0,0,'C');
$pdf->Ln(3);

$pdf->SetFont('Arial','B',8);
$pdf->Cell(20,3,'Phone :');
$pdf->SetFont('Arial','',7);
$pdf->Cell(40,3,$_SESSION['fetch']->phone,'');
$pdf->Cell(60,3);

$pdf->SetFont('Arial','B',8);
$pdf->Cell(30,3,'Quotation Valid Till :');
$pdf->SetFont('Arial','',7);
$pdf->Cell(40,3,$_SESSION['fetch']->quote_val_dt,'');
$pdf->Cell(120,3);



$pdf->Ln(3);
$pdf->Cell(0,0,'__________________________________________________________________________________________________________________________________________________',0,0,'C');
$pdf->Ln(3);
       
$pdf->Output('Po_format/po-'.$quot.'.pdf','I');

}
?>

