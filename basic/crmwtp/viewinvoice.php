<?php require_once('../config.php');

ob_start();

require_once('fpdf17/fpdf.php');?>



<?php

if(isset($_GET['id'])){



$id = $_GET['id'];



$qry = mysqli_query($con, "SELECT x.*,y.`custmr_name`,z.`sname`,a.`distname` FROM `crmwtp_proforma_invoice` x , `crmwtp_enquiry` y,`crmwtp_state` z,`crmwtp_district` a WHERE x.`customer_id`= y.`id` AND x.`state_id`=z.`id` AND x.`dist_id`=a.`id` AND x.`status`='1' AND x.`id`='$id'");





$_SESSION['fetch'] = mysqli_fetch_object($qry);

$invc = $_SESSION['fetch']->invce_no;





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

      $this->Cell(30,5,$_SESSION['fetch']->cmpny_nme,0,0,'C');

      

      $this->Ln(6); 



      $this->SetFont('Arial','',7);

      // Move to the right

      $adrs=$_SESSION['fetch']->compny_addrss;

        $this->WordWrap($adrs,200);

            $this->Write(4,$adrs);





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

$pdf->Cell(20,3,'Name :');

$pdf->SetFont('Arial','',7);

$pdf->Cell(40,3,$_SESSION['fetch']->custmr_name,'');

$pdf->Cell(60,3);



$pdf->SetFont('Arial','B',8);

$pdf->Cell(30,3,'Invoice Date :');

$pdf->SetFont('Arial','',7);

$pdf->Cell(40,3,$_SESSION['fetch']->invce_date,'');

$pdf->Cell(120,3);







$pdf->Ln(3);

$pdf->Cell(0,0,'__________________________________________________________________________________________________________________________________________________',0,0,'C');

$pdf->Ln(3);



$pdf->SetFont('Arial','B',8);

$pdf->Cell(20,3,'Invoice No. :');

$pdf->SetFont('Arial','',7);

$pdf->Cell(40,3,$_SESSION['fetch']->invce_no,'');

$pdf->Cell(60,3);



 $pdf->SetFont('Arial','B',8);

 $pdf->Cell(30,3,'NIT No. :');

 $pdf->SetFont('Arial','',7);

 $pdf->Cell(40,3,$_SESSION['fetch']->nit_no,'');

 $pdf->Cell(120,3);







$pdf->Ln(3);

$pdf->Cell(0,0,'__________________________________________________________________________________________________________________________________________________',0,0,'C');

$pdf->Ln(3);



$pdf->SetFont('Arial','B',8);

$pdf->Cell(20,3,'GR No. :');

$pdf->SetFont('Arial','',7);

$pdf->Cell(40,3,$_SESSION['fetch']->gr_no,'');

$pdf->Cell(60,3);



 $pdf->SetFont('Arial','B',8);

 $pdf->Cell(30,3,'Letter No. :');

 $pdf->SetFont('Arial','',7);

 $pdf->Cell(40,3,$_SESSION['fetch']->lettr_no,'');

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

$pdf->MultiCell(70,3,$_SESSION['fetch']->bill_addrss,'');  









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

$pdf->MultiCell(70,3,$_SESSION['fetch']->ship_addrss,'');  

$pdf->ln(10);



   

$pdf->Cell(0,0,'__________________________________________________________________________________________________________________________________________________',0,0,'C');





$pdf->Ln(3);





$pdf->SetFont('Arial','B',7);

$pdf->Cell(35,3,'Description');

$pdf->Cell(15,3,'HSN');

$pdf->Cell(18,3,'Order(qnty)');

$pdf->Cell(20,3,'Weight(P.M.)');

$pdf->Cell(20,3,'Weight(Totl)');

$pdf->Cell(15,3,'Rate');

$pdf->Cell(15,3,'Amount');

$pdf->Cell(15,3,'Transport');

$pdf->Cell(15,3,'Gross');

$pdf->Cell(14,3,'GST');

$pdf->Cell(20,3,'Total');



$pdf->Ln();

$pdf->SetFont('Arial','',7);

$pdf->Cell(0,0,'__________________________________________________________________________________________________________________________________________________',0,0,'C');

  

$pdf->Ln(3);



$sql_details=mysqli_query($con,"SELECT x.*,y.`model_name` FROM `crmwtp_proforma_invoice_products` x,`crmwtp_product_details` y WHERE x.`invce_modl_id`=y.`id` AND x.`unique_id`=".$_SESSION['fetch']->unique_id." ");

$i=0;

while($row=mysqli_fetch_object($sql_details))

      {

  $i++;

  

$pdf->SetFont('Arial','',6);





$current_y = $pdf->GetY();

$current_x = $pdf->GetX();  

$modl=$row->model_name;

$pdf->WordWrap($modl,50);

$pdf->Write(3,$modl);

$pdf->SetXY($current_x + 35, $current_y);

$pdf->Cell(15,4,$row->hsn);  

$pdf->Cell(18,4,$row->ordr_qnty);

$pdf->Cell(20,4,$row->wt_pr_mtr);

$pdf->Cell(20,4,$row->wt_in_totl);

$pdf->Cell(15,4,$row->rate);

$pdf->Cell(15,4,$row->amnt);

$pdf->Cell(15,4,$row->transport);

$pdf->Cell(15,4,$row->grs_amnt);

$pdf->Cell(14,4,$row->gst);

$pdf->Cell(20,4,$row->totl_amnt);



$pdf->Ln(6);



  

    }

  

$pdf->Cell(0,0,'__________________________________________________________________________________________________________________________________________________________________________',0,0,'C');

$pdf->Ln(3);





$pdf->Cell(123);

$pdf->SetFont('Arial','',6);

$pdf->Cell(15,4,$_SESSION['fetch']->calc_amnt);

$pdf->Cell(15,4,$_SESSION['fetch']->totl_trnsprt);

$pdf->Cell(15,4,$_SESSION['fetch']->totl_grs);

$pdf->Cell(13,4,$_SESSION['fetch']->totl_gst);

$pdf->Cell(15,4,$_SESSION['fetch']->amnt_in_totl);



$pdf->Ln(3);

$pdf->Cell(0,0,'__________________________________________________________________________________________________________________________________________________________________________',0,0,'C');

$pdf->Ln(3);



$pdf->SetFont('Arial','B',8);

$pdf->Cell(35,4,'Terms and Conditions: ');

$pdf->Ln(5);

$pdf->SetFont('Arial','',7);

$pdf->Cell(130,4,'1. Delayed Payment Shall Be Charged @ 24% Per Annum.');

$pdf->Ln(3);

$pdf->Cell(130,4,'2. Goods Once Sold Cannot Be Taken Back.');

$pdf->Ln(3);

$pdf->Cell(130,4,'3. A Sum Of 25% Of Order Value Need To Be Paid As Advance.');

$pdf->Ln(3);

$pdf->Cell(130,4,'4. Rest Total Invoice Payment Has To Be Paid Before Despatch Of Full Load Veichle.');

$pdf->Ln(3);

$pdf->Cell(130,4,'5. Transport For FRP Vessel Will Be To Pay Or 2600 Per Vessel Till March-2020.');

$pdf->Ln(10);



$pdf->SetFont('Arial','B',8);

$pdf->Cell(20,3,'');

$pdf->SetFont('Arial','',7);

$pdf->Cell(110,3,'');

$pdf->SetFont('Arial','B',8);

$pdf->Cell(20,3,'');

$pdf->SetFont('Arial','',7);

$pdf->Cell(30,3,'For'.' '.$_SESSION['fetch']->cmpny_nme,'');









 $pdf->ln(6);

// $pdf->Cell(0,0,'__________________________________________________________________________________________________________________________________________________',0,0,'C');



$pdf->Ln(5);





$pdf->SetFont('Arial','B',8);

$pdf->Cell(20,3,'');

$pdf->SetFont('Arial','',7);

$pdf->Cell(110,3,'');

$pdf->SetFont('Arial','B',8);

$pdf->Cell(20,3,'');

$pdf->SetFont('Arial','B',8);

$pdf->Cell(30,3,'Authorised Signatory','');





$pdf->Output('Po_format/po-'.$invc.'.pdf','I');

ob_end_flush();

}

?>