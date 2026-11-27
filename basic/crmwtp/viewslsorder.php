<?php require_once('../config.php');
ob_start();
require_once('fpdf17/fpdf.php');?>

<?php
if(isset($_GET['id'])){

$id = $_GET['id'];

$qry = mysqli_query($con, "SELECT x.*,z.`cmpny_nme`,z.`compny_addrss`,z.`bill_addrss`,z.`mob_no`,z.`email`,z.`ship_addrss`,a.`custmr_name`,b.`sname`,c.`distname`,d.`fullname` FROM `crmwtp_sales_order` x, `crmwtp_payment_entry` y,`crmwtp_proforma_invoice` z,`crmwtp_enquiry` a,`crmwtp_state` b,`crmwtp_district` c,`mstr_emp` d WHERE x.`amnt_id`=y.`id` AND y.`inv_id` = z.`id` AND x.`customer_id`=a.`id` AND a.`createdby_id`=d.`id` AND z.`state_id` =b.`id` AND z.`dist_id`=c.`id` AND x.`id`='$id'");


$_SESSION['fetch'] = mysqli_fetch_object($qry);
 $sls = $_SESSION['fetch']->so_no ;
 $status = $_SESSION['fetch']->so_status ;


class PDF extends FPDF
{
  // Page header
  function Header()
  {

    $this->Rect(5, 5, 200, 287, 'D');
    if ( $this->PageNo() == 1 ) {
      // Arial bold 15
      $this->SetFont('Arial','B',13);
      // Move to the right
      $this->Cell(80);
      // Title
      $this->Cell(30,5,'SALES ORDER'.'  '.$_SESSION['fetch']->cmpny_nme,0,0,'C');
      
      $this->Ln(6); 

    


    $this->Ln(3);
    $this->SetFont('Arial','',7);
    $this->Cell(0,0,'_________________________________________________________________________________________________________________________________________________',0,0,'C');


   
    // Line break
    if ( $this->PageNo() == 2 || $this->PageNo() == 3) {  
        $this->Ln(25);
    } else{
      $this->Ln(3);
    }
    }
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

  function WordWrap(&$text, $maxwidth)
{
  $text = trim($text);
  if ($text==='')
    return 0;
  $space = $this->GetStringWidth(' ');
  $lines = explode("\n", $text);
  $text = '';
  $count = 0;

  foreach ($lines as $line)
  {
    $words = preg_split('/ +/', $line);
    $width = 0;

    foreach ($words as $word)
    {
      $wordwidth = $this->GetStringWidth($word);
      if ($wordwidth > $maxwidth)
      {
        // Word is too long, we cut it
        for($i=0; $i<strlen($word); $i++)
        {
          $wordwidth = $this->GetStringWidth(substr($word, $i, 1));
          if($width + $wordwidth <= $maxwidth)
          {
            $width += $wordwidth;
            $text .= substr($word, $i, 1);
          }
          else
          {
            $width = $wordwidth;
            $text = rtrim($text)."\n".substr($word, $i, 1);
            $count++;
          }
        }
      }
      elseif($width + $wordwidth <= $maxwidth)
      {
        $width += $wordwidth + $space;
        $text .= $word.' ';
      }
      else
      {
        $width = $wordwidth + $space;
        $text = rtrim($text)."\n".$word.' ';
        $count++;
      }
    }
    $text = rtrim($text)."\n";
    $count++;
  }
  $text = rtrim($text);
  return $count;
}
}



$pdf = new PDF();
 $pdf->AliasNbPages(); 
 $pdf->AddPage();


 $pdf->SetFont('Arial','B',8);
$pdf->Cell(20,3,'Company Details :');

$pdf->Ln(3);
$pdf->Cell(0,0,'_______________________________________________________________________________________________________________________________',0,0,'C');
$pdf->Ln(6);


$pdf->SetFont('Arial','',7);
$pdf->Cell(70,3,$_SESSION['fetch']->cmpny_nme,'');

$pdf->Ln(6);


$pdf->SetFont('Arial','',7);

$adrss =$_SESSION['fetch']->compny_addrss;
$pdf->WordWrap($adrss,200);
$pdf->Write(3,$adrss);





$pdf->Ln(3);
 $pdf->Cell(0,0,'__________________________________________________________________________________________________________________________________________________',0,0,'C');
 $pdf->Ln(3);

 $pdf->SetFont('Arial','B',8);
$pdf->Cell(30,3,'Customer Name :');
 $pdf->SetFont('Arial','',7);
 $pdf->Cell(40,3,$_SESSION['fetch']->custmr_name,'');
 $pdf->Cell(60,3);

$pdf->SetFont('Arial','B',8);
$pdf->Cell(30,3,'SO No. :');
$pdf->SetFont('Arial','',7);
$pdf->Cell(40,3,$_SESSION['fetch']->so_no,'');
 $pdf->Cell(120,3);



$pdf->Ln(3);
$pdf->Cell(0,0,'__________________________________________________________________________________________________________________________________________________',0,0,'C');
 $pdf->Ln(3);

$pdf->SetFont('Arial','B',8);
 $pdf->Cell(30,3,'SO Date :');
 $pdf->SetFont('Arial','',7);
 $pdf->Cell(40,3,$_SESSION['fetch']->so_date,'');
$pdf->Cell(60,3);

 $pdf->SetFont('Arial','B',8);
 $pdf->Cell(30,3,'Despatch Through :');
 $pdf->SetFont('Arial','',7);
 $pdf->Cell(40,3,$_SESSION['fetch']->dsptch_thro,'');
 $pdf->Cell(120,3);



$pdf->Ln(3);
$pdf->Cell(0,0,'__________________________________________________________________________________________________________________________________________________',0,0,'C');
$pdf->Ln(3);

$pdf->SetFont('Arial','B',8);
$pdf->Cell(20,3,'Billing Address :');

$pdf->Ln(3);
$pdf->Cell(0,0,'_______________________________________________________________________________________________________________________________',0,0,'C');
$pdf->Ln(3);

$pdf->SetFont('Arial','',7);
$bill_adrss =$_SESSION['fetch']->bill_addrss;
$pdf->WordWrap($bill_adrss,100);
$pdf->Write(3,$bill_adrss);

 




$pdf->ln(10);

$pdf->SetFont('Arial','B',8);
$pdf->Cell(20,3,'Mobile No. :');
$pdf->SetFont('Arial','',7);
$pdf->Cell(110,3,$_SESSION['fetch']->mob_no,'');
$pdf->SetFont('Arial','B',8);
$pdf->Cell(20,3,'Email :');
$pdf->SetFont('Arial','',7);
$pdf->Cell(30,3,$_SESSION['fetch']->email,'');


$pdf->ln(10);

$pdf->SetFont('Arial','B',8);
$pdf->Cell(20,3,'State :');
$pdf->SetFont('Arial','',7);
$pdf->Cell(110,3,$_SESSION['fetch']->sname,'');
$pdf->SetFont('Arial','B',8);
$pdf->Cell(20,3,'District :');
$pdf->SetFont('Arial','',7);
$pdf->Cell(30,3,$_SESSION['fetch']->distname,'');

$pdf->ln(6);


   
$pdf->Cell(0,0,'__________________________________________________________________________________________________________________________________________________',0,0,'C');

$pdf->Ln(3);

$pdf->SetFont('Arial','B',8);
$pdf->Cell(20,3,'Shipping Address (If Different):');


$pdf->Ln(3);
$pdf->Cell(0,0,'_______________________________________________________________________________________________________________________________',0,0,'C');
$pdf->Ln(3);

$pdf->SetFont('Arial','',7);

$ship_adrss =$_SESSION['fetch']->ship_addrss;
$pdf->WordWrap($ship_adrss,100);
$pdf->Write(3,$ship_adrss);
 
$pdf->ln(10);

   
$pdf->Cell(0,0,'__________________________________________________________________________________________________________________________________________________',0,0,'C');


$pdf->Ln(3);


$pdf->SetFont('Arial','B',7);
$pdf->Cell(60,3,'Description');
$pdf->Cell(30,3,'Order(qnty)');

$pdf->Cell(30,3,'Rate');
$pdf->Cell(28,3,'Amount');

$pdf->Cell(26,3,'GST');
$pdf->Cell(30,3,'Total');

$pdf->Ln();
$pdf->SetFont('Arial','',7);
$pdf->Cell(0,0,'__________________________________________________________________________________________________________________________________________________',0,0,'C');
  
$pdf->Ln(3);

 $sql_details=mysqli_query($con,"SELECT x.*,y.`model_name` FROM `crmwtp_sales_order_products` x,`crmwtp_product_details` y WHERE x.`paymnt_modl_id`=y.`id` AND x.`unique_id`=".$_SESSION['fetch']->unique_id." ");
$i=0;
while($row=mysqli_fetch_object($sql_details))
      {
  $i++;
  
$pdf->SetFont('Arial','',7);


$current_y = $pdf->GetY();
$current_x = $pdf->GetX();  
$modl=$row->model_name;
$pdf->WordWrap($modl,60);
$pdf->Write(3,$modl);
$pdf->SetXY($current_x + 60, $current_y);
 
$pdf->Cell(30,4,$row->ordr_qnty);

$pdf->Cell(30,4,$row->rate);
$pdf->Cell(28,4,$row->amnt);

$pdf->Cell(26,4,$row->gst);
$pdf->Cell(30,4,$row->totl_amnt);

$pdf->Ln(6);

  
    }
  
$pdf->Cell(0,0,'_________________________________________________________________________________________________________________________________________________',0,0,'C');

$pdf->Ln(3);


$pdf->Cell(120);
$pdf->SetFont('Arial','',7);
$pdf->Cell(28,4,$_SESSION['fetch']->calc_amnt);
$pdf->Cell(26,4,$_SESSION['fetch']->totl_gst);
$pdf->Cell(30,4,$_SESSION['fetch']->amnt_in_totl);

$pdf->Ln(3);
$pdf->Cell(0,0,'_________________________________________________________________________________________________________________________________________________',0,0,'C');

$pdf->Ln(3);

$pdf->Cell(120);
$pdf->SetFont('Arial','B',7);
$pdf->Cell(56,4,'Round Off Amount :');
$pdf->SetFont('Arial','',7);
$pdf->Cell(30,4,$_SESSION['fetch']->rndf_amnt);

$pdf->Ln(3);
$pdf->Cell(0,0,'_________________________________________________________________________________________________________________________________________________',0,0,'C');
$pdf->Ln(3);

$pdf->Cell(120);
$pdf->SetFont('Arial','B',7);
$pdf->Cell(54,4,'Grand Total Amount :');
$pdf->SetFont('Arial','',7);
$pdf->Cell(30,4,$_SESSION['fetch']->grnd_totl_amnt);

$pdf->Ln(3);
$pdf->Cell(0,0,'_________________________________________________________________________________________________________________________________________________',0,0,'C');
$pdf->Ln(3);



$pdf->SetFont('Arial','B',8);
$pdf->Cell(35,4,'Other Terms and Conditions: ');
$pdf->Ln(5);
$pdf->SetFont('Arial','',8);
$pdf->Cell(130,4,'. Atotal Sum Of Rs.'.'  '.$_SESSION['fetch']->grnd_totl_amnt.'  '.'Received, So Please Send ASAP.');
$pdf->Ln(3);






 $pdf->ln(6);
$pdf->Cell(0,0,'_______________________________________________________________________________________________________________________________',0,0,'C');

$pdf->Ln(5);



 $pdf->SetFont('Arial','B',8);
 $pdf->Cell(30,3,'Prepaired By :');
 $pdf->SetFont('Arial','',7);
 $pdf->Cell(40,3,$_SESSION['fetch']->fullname,'');
$pdf->Cell(60,3);
 
 if($status == 'Pending'){
 $pdf->SetFont('Arial','B',8);
 $pdf->Cell(30,3,'Stastus :');
 $pdf->SetFont('Arial','',7);
 $pdf->Cell(40,3,$status,'');
 $pdf->Cell(120,3);
}

else {

  $approve_sql=mysqli_query($con,"SELECT fullname FROM mstr_emp WHERE id=".$_SESSION['fetch']->approved_by_id." ");

$approve_ftch=mysqli_fetch_object($approve_sql);
 $pdf->SetFont('Arial','B',8);
 $pdf->Cell(30,3,'Approved By :');
 $pdf->SetFont('Arial','',7);
 $pdf->Cell(40,3,$approve_ftch->fullname,'');
 $pdf->Cell(120,3);
}
$pdf->Output('So_format/po-'.$sls.'.pdf','I');
ob_end_flush();
}
?>