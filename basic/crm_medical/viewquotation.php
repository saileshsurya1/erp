<?php 
require_once('../config.php');

if(isset($_GET['id'])){



$id = $_GET['id'];



$qry = mysqli_query($con, "SELECT x.*,y.`custmr_name`,z.`sname`,a.`distname` FROM `crmmed_quotation` x , `crmmed_enquiry` y,`crmwtp_state` z,`crmwtp_district` a WHERE x.`customer_id`= y.`id` AND x.`state_id`=z.`id` AND x.`dist_id`=a.`id` AND x.`status`='1' AND x.`id`='$id'");
 


$_SESSION['fetch'] = mysqli_fetch_object($qry);

$quot = $_SESSION['fetch']->quote_no;


ob_start();
require_once('fpdf17/fpdf.php');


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

$pdf->Cell(20,3,'Quotation No :');

$pdf->SetFont('Arial','',7);

$pdf->Cell(40,3,$_SESSION['fetch']->quote_no,'');

$pdf->Cell(60,3);



$pdf->SetFont('Arial','B',8);

$pdf->Cell(30,3,'Quotation Valid Till :');

$pdf->SetFont('Arial','',7);

$pdf->Cell(40,3,$_SESSION['fetch']->quote_val_dt,'');

$pdf->Cell(120,3);







$pdf->Ln(3);

$pdf->Cell(0,0,'__________________________________________________________________________________________________________________________________________________',0,0,'C');

$pdf->Ln(3);



$pdf->SetFont('Arial','B',8);

$pdf->Cell(20,3,'Address :');





$pdf->Ln(3);

$pdf->Cell(0,0,'_______________________________________________________________________________________________________________________________',0,0,'C');

$pdf->Ln(3);



$pdf->SetFont('Arial','',7);



$pdf->MultiCell(70,3,$_SESSION['fetch']->address,'');  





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

$pdf->Cell(20,3,'Email :');

$pdf->SetFont('Arial','',7);

$pdf->Cell(40,3,$_SESSION['fetch']->email,'');

$pdf->Cell(60,3);





$pdf->Ln();

$pdf->SetFont('Arial','',7);

$pdf->Cell(0,0,'__________________________________________________________________________________________________________________________________________________',0,0,'C');

  

$pdf->Ln(3);



$pdf->SetFont('Arial','B',8);

$pdf->Cell(20,3,'Phone :');

$pdf->SetFont('Arial','',7);

$pdf->Cell(40,3,$_SESSION['fetch']->phone,'');

$pdf->Cell(60,3);



$pdf->Ln(3);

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



$sql_details=mysqli_query($con,"SELECT x.*,y.`model_name` FROM `crmmed_quotation_products` x,`crmmed_product_details` y WHERE x.`qut_modl`=y.`id` AND x.`unique_id`=".$_SESSION['fetch']->unique_id." ");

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

$pdf->Cell(130,4,'- HDPE PIPE Rate Given On Meter Basis.');

$pdf->Ln(3);

$pdf->Cell(130,4,'- Loading Of Material In The Scope Of Surya.');

$pdf->Ln(3);

$pdf->Cell(130,4,'- Transpoting Will Be In The Scope Of Purchser/ Rs 11 Per KG To Bihar Any Destination For HDPE PIPE.');



$pdf->Ln(3);

$pdf->Cell(130,4,'- HDPE PIPE Of Order With Fittings Then No Extra Transport Will Charge For Fittings.');

$pdf->Ln(3);

$pdf->Cell(130,4,'- Unlaoding Of Material In The Scope Of Purchaser.');

$pdf->Ln(3);

$pdf->Cell(130,4,'- CIPET Inspection In The Scope Of Surya.');

$pdf->Ln(3);

$pdf->Cell(130,4,'- CIPET Inspection Will Take 10 To 15 days from receive of payment.');

$pdf->Ln(3);

$pdf->Cell(130,4,'- Structure Rate Included With GST And Transport To Any Destination Of Bihar Jurisdiction.');

$pdf->Ln(3);

$pdf->Cell(130,4,'- Structure Included With Nut Bolt.');

$pdf->Ln(3);

$pdf->Cell(130,4,'- Structure Installation Will Be In The Scope Of Purchaser.');

$pdf->Ln(3);

$pdf->Cell(130,4,'- Structure 1 Set Weight 4200 KG(Approx).');

$pdf->Ln(3);

$pdf->Cell(130,4,'- Structure Rate Included With GST And Transport To Any Destination Of Bihar Jurisdiction.');

$pdf->Ln(3);

$pdf->Cell(130,4,'- Water Tank Rate Included With GST And Transport(FOR).');

$pdf->Ln(3);

$pdf->Cell(130,4,'- Water Tank 2 Layer With ISI Approved.');

$pdf->Ln(3);

$pdf->Cell(130,4,'- Water Tank Weight 181 KG With ISI Approved.');

$pdf->Ln(3);

$pdf->Cell(130,4,'- Treatment 1 Unit Transportation For Rs 20000(Approx) Varies From Date Of Despatch.');

$pdf->Ln(3);

$pdf->Cell(130,4,'- If HDPE Fitting Ordered With HDPE PIPE Then No Extra Transport Will Be Charged, If Order Separtelly Then Transport Cost Will Be Extra.');

$pdf->Ln(6);



$pdf->SetFont('Arial','B',8);

$pdf->Cell(35,4,'Payment Term & Condition: ');

$pdf->Ln(5);

$pdf->SetFont('Arial','',7);

$pdf->Cell(130,4,'- 50% Advance And 50% Before Despatch Of Full Load Veichle Of Order Value (Negotiable).');

$pdf->Ln(5);



$pdf->Cell(0,0,'__________________________________________________________________________________________________________________________________________________',0,0,'C');

$pdf->Ln(5);



$pdf->SetFont('Arial','',8);

$pdf->Cell(35,4,'If You Have Any Questions Concerning This Quotation, Please Contact:-7440012130');



$pdf->Ln(10);

$pdf->Cell(130,4,'Thank You For Your Business!');

$pdf->Output('Po_format/po-'.$quot.'.pdf','I');
ob_end_flush(); 
}

?>