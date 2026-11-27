<?php 
require_once('../../auth.php'); 
require_once('../../config.php'); 

function getDtls($con , $scrchfld , $table , $tblcndtion , $srchcndtn)
{
	$sqlqry = mysqli_query($con,"select $scrchfld from $table where $tblcndtion='$srchcndtn'") or die(mysqli_error($con));
	 while ($fetchs = mysqli_fetch_object($sqlqry)) 
	 {
		 $returnfld = $fetchs->$scrchfld;
	 }
	 return $returnfld;
}

function getDtls2($con , $scrchfld , $table , $tblcndtion , $srchcndtn, $tblcndtion1 , $srchcndtn1)
{
  $sqlqry = mysqli_query($con,"select $scrchfld from $table where $tblcndtion='$srchcndtn' and $tblcndtion1='$srchcndtn1' ") or die(mysqli_error($con));
   while ($fetchs = mysqli_fetch_object($sqlqry)) 
   {
     $returnfld = $fetchs->$scrchfld;
   }
   return $returnfld;
}

function getDtls1($con , $scrchfld , $table , $tblcndtion , $srchcndtn, $tblcndtion2 , $srchcndtn2 , $tblcndtion3 , $srchcndtn3 )
{
  $sql="select $scrchfld from $table where $tblcndtion='$srchcndtn' and $tblcndtion2='$srchcndtn2' and $tblcndtion3='$srchcndtn3' ";
  $sqlqry = mysqli_query($con,$sql) or die(mysqli_error($con));
  $returnfld ="";
   while ($fetchs = mysqli_fetch_object($sqlqry)) 
   {
    $returnfld = $fetchs->$scrchfld;
   }
  if($returnfld!=""){
  $returnval=$returnfld;
  }else{
  $returnval="";

  }
  return $returnval;
}

function AmountInWords($amount)
{
   $amount_after_decimal = round($amount - ($num = floor($amount)), 2) * 100;
   // Check if there is any number after decimal
   $amt_hundred = null;
   $count_length = strlen($num);
   $x = 0;
   $string = array();
   $change_words = array(0 => '', 1 => 'One', 2 => 'Two',
     3 => 'Three', 4 => 'Four', 5 => 'Five', 6 => 'Six',
     7 => 'Seven', 8 => 'Eight', 9 => 'Nine',
     10 => 'Ten', 11 => 'Eleven', 12 => 'Twelve',
     13 => 'Thirteen', 14 => 'Fourteen', 15 => 'Fifteen',
     16 => 'Sixteen', 17 => 'Seventeen', 18 => 'Eighteen',
     19 => 'Nineteen', 20 => 'Twenty', 30 => 'Thirty',
     40 => 'Forty', 50 => 'Fifty', 60 => 'Sixty',
     70 => 'Seventy', 80 => 'Eighty', 90 => 'Ninety');
    $here_digits = array('', 'Hundred','Thousand','Lakh', 'Crore');
    while( $x < $count_length ) {
      $get_divider = ($x == 2) ? 10 : 100;
      $amount = floor($num % $get_divider);
      $num = floor($num / $get_divider);
      $x += $get_divider == 10 ? 1 : 2;
      if ($amount) {
       $add_plural = (($counter = count($string)) && $amount > 9) ? 's' : null;
       $amt_hundred = ($counter == 1 && $string[0]) ? ' and ' : null;
       $string [] = ($amount < 21) ? $change_words[$amount].' '. $here_digits[$counter]. $add_plural.' 
       '.$amt_hundred:$change_words[floor($amount / 10) * 10].' '.$change_words[$amount % 10]. ' 
       '.$here_digits[$counter].$add_plural.' '.$amt_hundred;
        }
   else $string[] = null;
   }
   $implode_to_Rupees = implode('', array_reverse($string));
   $get_paise = ($amount_after_decimal > 0) ? "And " . ($change_words[$amount_after_decimal / 10] . " 
   " . $change_words[$amount_after_decimal % 10]) . ' Paise' : '';
   return ($implode_to_Rupees ? $implode_to_Rupees . 'Rupees ' : '') . $get_paise;
}

//company wise Odisha address

function getCompanyAddressOd($con,$org_id)
  {
    $splyqr = mysqli_query($con, "SELECT * FROM `pur_address` WHERE `org_id`='$org_id' and `addrss_type`='Billing Address' and `sid`='20'");
    $fthst = mysqli_fetch_object($splyqr);
    return $fthst->addrs_1.' '.$fthst->addrs_2.' '.$fthst->addrs_3;
  }
//For get joborder type
function getJoborderType($joborder_type)
{
  if($joborder_type==1){ $jobtype= 'Job Order';} else if($joborder_type==2){ $jobtype= 'Rate Contract';} else if($joborder_type==3){ $jobtype= 'Aditional Job order';}
  return $jobtype;
}

// get date format
function getDateFormat($con){
    $splyqr = mysqli_query($con, "SELECT `value` FROM site_setting_tbl WHERE code='df' ");
    $fthst = mysqli_fetch_object($splyqr);
   return $fthst->value;   
}


?>