<?php 
require_once("../connect.php");
require_once("../auth.php");
?>

<?php
$id=@$_GET['id'];
$sql=mysql_query("select * from `tbl_invoice` where `id`=$id and `active_state`='active'");
$fetch=mysql_fetch_array($sql);

$bldt=date('d-m-Y',strtotime($fetch['billdt']));

require('fpdf17/fpdf.php');

class PDF extends FPDF
{
// Page header
function Header()
{
    // Logo
    $this->Image('logo.png',15,8,45);
	
    // Arial bold 15
    $this->SetFont('Arial','B',13);
    // Move to the right
    $this->Cell(80);
	//$this->SetDrawColor(228,240,12);
    //$this->SetFillColor(97,40,212);
   // $this->SetTextColor(228,240,12);
    // Title
    $this->Cell(30,5,'INVOICE',1,0,'C');
	
	$this->SetFont('Arial','B',7);
	$this->Cell(70,3,'42A D. D. Khanna Road',0,0,'R');
	$this->Ln(); 
	$this->Cell(180,3,'Kolkata 700 054, West Bengal, India',0,0,'R');
	$this->Ln(); 
	$this->Cell(180,3,'Phone :(033) 2364 9000',0,0,'R');
	$this->Ln(); 
	$this->Cell(180,3,'Fax :(033) 2364 9009',0,0,'R');
	$this->Ln(); 
	$this->Cell(180,3,'Email :mail@biswajitsarkar.com',0,0,'R');
	$this->Ln(); 
	$this->Cell(180,3,'Visit :www.biswajitsarkar.com',0,0,'R');
	// Line break
	
    $this->Ln(20);
	
	
	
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
$pdf->SetFont('Arial','',8);
//$pdf->SetTextColor(228,240,12);

$pdf->Cell(25,3,'BILL NO. :');
$pdf->Cell(30,3,$fetch['billno']);

	$pdf->Ln(); 
$pdf->Cell(25,3,'BILL DATE :');
$pdf->Cell(30,3,$bldt);

	$pdf->Ln();
	
$pdf->Cell(25,3,'BILL REF. :');
$pdf->Cell(30,3,$fetch['billref']);


	$pdf->Ln();
	
$pdf->Cell(30,3,'- - - - - - - - - - - - - - - - - - - - - - - - - - - - - - - - - - - - - - - - - - - - - - - - - - - - - - - - -');
	
   $pdf->Ln();

$pdf->Cell(25,3,'CLIENT NAME :');
$pdf->Cell(30,3,$fetch['cname']);

	$pdf->Ln(); 
$pdf->Cell(25,3,'ADDRESS :');
$pdf->MultiCell(65,3,$fetch['caddr']." ".$fetch['ccity']." ".$fetch['cpin']." ".$fetch['cstate']." ".$fetch['ccountry']);

	$pdf->Ln();
/*
$pdf->Cell(25,3,'City : ');
$pdf->Cell(40,3,$fetch['ccity']);

$pdf->Cell(20,3,'Pin : ');
$pdf->Cell(30,3,$fetch['cpin']);

	$pdf->Ln();	
	
$pdf->Cell(25,3,'State : ');
$pdf->Cell(40,3,$fetch['cstate']);	

$pdf->Cell(20,3,'Country : ');
$pdf->Cell(30,3,$fetch['ccountry']);
	$pdf->Ln();		
*/	
$pdf->Cell(30,3,'- - - - - - - - - - - - - - - - - - - - - - - - - - - - - - - - - - - - - - - - - - - - - - - - - - - - - - - - -');
	
   $pdf->Ln();
	
$pdf->Cell(25,3,'ASSOCIATE NAME :');
$pdf->Cell(30,3,$fetch['aname']);

	$pdf->Ln(); 
$pdf->Cell(25,3,'ADDRESS :');
$pdf->MultiCell(65,3,$fetch['aaddr']." ".$fetch['acity']." ".$fetch['apin']." ".$fetch['astate']." ".$fetch['acountry']);

	$pdf->Ln();
/*
$pdf->Cell(25,3,'City : ');
$pdf->Cell(40,3,$fetch['acity']);

$pdf->Cell(20,3,'Pin : ');
$pdf->Cell(30,3,$fetch['apin']);

	$pdf->Ln();	
	
$pdf->Cell(25,3,'State : ');
$pdf->Cell(40,3,$fetch['astate']);	

$pdf->Cell(20,3,'Country : ');
$pdf->Cell(30,3,$fetch['acountry']);

	$pdf->Ln();			
*/
	
$pdf->Cell(30,3,'- - - - - - - - - - - - - - - - - - - - - - - - - - - - - - - - - - - - - - - - - - - - - - - - - - - - - - - - -');
	
   $pdf->Ln();
  
   
$pdf->Cell(30,4,'___________________________________________________________________________________________________________________');
   $pdf->Ln();
$pdf->Cell(10,3,'Slno.');	
$pdf->Cell(60,3,'Product');	
$pdf->Cell(70,3,'Description');	
$pdf->Cell(15,3,'Qnty.');	
$pdf->Cell(15,3,'Price');	
$pdf->Cell(10,3,'Amount');	
	$pdf->Ln();
$pdf->Cell(30,4,'___________________________________________________________________________________________________________________');
	
	$pdf->Ln();
	
	
	
//Details from `tbl_invoice_details`
	
	
$sql_details=mysql_query("select * from `tbl_invoice_details` where `client_code`=".$fetch['client_code']." AND `billno`='".$fetch['billno']."'");
$i=0;
while($row=mysql_fetch_array($sql_details))
      {
	$i++;
	
	
$pdf->Cell(10,4,$i);

$current_y = $pdf->GetY();
$current_x = $pdf->GetX();	
$pdf->MultiCell(50,3,$row['product']);	
$pdf->SetXY($current_x + 60, $current_y);

$current_y = $pdf->GetY();
$current_x = $pdf->GetX();
$pdf->MultiCell(65,3,$row['description']);
$pdf->SetXY($current_x + 72, $current_y);
$pdf->Cell(10,4,$row['qnty']);	
$pdf->Cell(15,4,$row['amount']);	
$pdf->Cell(15,4,$row['totalprice']);	
	$pdf->Ln();
    $pdf->Ln();
	$pdf->Ln();
	
	  } 
	  

//End Details	
	
	
	
	
$pdf->Cell(30,4,'___________________________________________________________________________________________________________________');
	
$pdf->Ln();	
$pdf->Ln();	
$pdf->SetFont('Arial','B',8);
$pdf->Cell(134,3,'No TDS should be deducted on Government Fees');
$pdf->SetFont('Arial','',8);	
$pdf->Cell(29,3,'Total:');
$pdf->Cell(30,3,'Rs.'.$fetch['subtotal']);	
$pdf->Ln();	

$pdf->Ln();	
$pdf->SetFont('Arial','B',8);
$pdf->Cell(134,3,'PAN:   ANHPS8381C');
$pdf->SetFont('Arial','',8);	
$pdf->Cell(29,5,'Discount:');	
$pdf->Cell(30,5,'Rs.'.$fetch['discount']);
	
$pdf->Ln();	
$pdf->Cell(134,3,'');	
$pdf->Cell(29,5,'Net Total:');	
$pdf->Cell(30,5,'Rs.'.$fetch['nettotal']);

$pdf->Ln();	
$pdf->Cell(134,3,'');
$pdf->Cell(29,5,'Amount Paid:');	
$pdf->Cell(30,5,'Rs.'.$fetch['amountpaid']);

$pdf->Ln();	
$pdf->Cell(134,3,'');
$pdf->Cell(29,5,'Net Due:');	
$pdf->Cell(30,5,'Rs.'.$fetch['amountdue']);

$pdf->Ln();
$pdf->Cell(30,4,'___________________________________________________________________________________________________________________');
$pdf->Ln();	
$pdf->Ln();	
$pdf->Ln();
$pdf->Ln();
$pdf->Cell(35);	
$pdf->SetFont('Arial','',8);
$pdf->Cell(80,5,"Customer's Signature with Seal");
$pdf->Cell(80,5,"Authorised Signatory");
$pdf->Ln();
$pdf->Cell(120);
$pdf->SetFont('Arial','B',8);
$pdf->Cell(80,5,"for Biswajit Sarkar");
$pdf->Ln();
$pdf->Ln();

$pdf->Cell(30,4,'_____________________________________________________________________________________________________________');
$pdf->Ln();
$pdf->Cell(30);	
$pdf->SetFont('Arial','B',8);
$pdf->Cell(70,5,"National Bank Details");
$pdf->Cell(70,5,"International Bank Details");
$pdf->Ln();
$pdf->Cell(30,4,'_____________________________________________________________________________________________________________');
$pdf->Ln();

$pdf->Ln();
$pdf->Ln();
$pdf->SetFont('Arial','',8);
$pdf->Cell(80,3,"State Bank of India");
$pdf->Cell(80,3,"Hong Kong Shanghai Banking Corporation Limited");	
$pdf->Ln();

$pdf->Cell(80,3,"Account Holder : Biswajit Sarkar");
$pdf->Cell(80,3,"Account Holder : Biswajit Sarkar");	
$pdf->Ln();

$pdf->Cell(80,3,"Branch : Narkeldanga");
$pdf->Cell(80,3,"Branch BBD Bag Kolkata West Bengal India");
$pdf->Ln();

$pdf->Cell(80,3,"Account No.11166063981");
$pdf->Cell(80,3,"Account No. 031074198006");
$pdf->Ln();

$pdf->Cell(80,3,"Branch Code No. 1580");
$pdf->Cell(80,3,"Swift Code HSBCINBB");
$pdf->Ln();

$pdf->Cell(80,3,"IFSC Code SBIN0001580");
$pdf->Cell(80,3,"IFSC HSBC 0700004");
$pdf->Ln();

$pdf->Cell(80,3,"");
$pdf->Cell(80,3,"MICR Code 700039004");
$pdf->Ln();

//$pdf->Output('invoice-('.$fetch["billno"].')-('.$fetch['billdt'].').pdf','F');
//$pdf->Output('invoice.pdf','F');
$billno = str_replace("/", "-", $fetch['billno']);    
$pdf->Output('invoices/invoice-'.$billno.'.pdf','I');

?>



