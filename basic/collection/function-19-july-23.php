<?php 
require_once('../auth.php'); 
require_once('../config.php'); 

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
  $sqlqry = mysqli_query($con,"select $scrchfld from $table where $tblcndtion='$srchcndtn' and $tblcndtion2='$srchcndtn2' and $tblcndtion3='$srchcndtn3' ") or die(mysqli_error($con));
   while ($fetchs = mysqli_fetch_object($sqlqry)) 
   {
     $returnfld = $fetchs->$scrchfld;
   }
   return $returnfld;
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

//For get Emp name
function getEmpName($con,$empid)
{
  $splyqr = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`='$empid' and `status`='1' ");
    $fthst = mysqli_fetch_object($splyqr);
  return $fthst->fullname;
}
//For get joborder type
function getStatus($stts)
{
  if($stts==0){ $status= "<b style='color:orange;'>Pending</b>";} else if($stts==1){ $status= "<b style='color:orange;'>Passed</b>";} else if($stts==2){ $status= "<b style='color:green;'>Approved</b>";}else if($stts==3){ $status= "<b style='color:red;'>Rejected</b>";}else if($stts==4){ $status= "<b style='color:orange;'>Recheck</b>";}
  return $status;
}

function collection_approver($con){

    $all_approver = array();

    $head_query = "SELECT hesr.id, hesr.ref_id, hesr.emp_name, hesr.department_id, hesr.dept_head, hesr.hierarchy_level, emp.id AS empid, emp.mstr_ref_id, emp.fullname 
      FROM hr_employee_service_register AS hesr ";

    $where_first = "AND emp.status='1' AND hesr.department_id='2' AND hesr.hierarchy_level='0' AND emp.id=23";
    $where_secnd = "AND emp.status='1' AND hesr.department_id='2' AND hesr.hierarchy_level='1' AND emp.id=584";
    $whr_inv_updt = "AND emp.status='1' AND hesr.department_id='9' AND hesr.hierarchy_level='1' AND emp.id=72";

    $first_head = mysqli_query($con,$head_query." LEFT JOIN mstr_emp AS emp ON hesr.emp_name = emp.id WHERE hesr.ref_id = 0 ".$where_first." UNION (".$head_query." LEFT JOIN mstr_emp AS emp ON hesr.ref_id = emp.mstr_ref_id WHERE hesr.ref_id <> 0  ".$where_first.") "); // hesr.ref_id = 0 (old employee) hesr.ref_id != 0 (new)

    $secnd_head = mysqli_query($con,$head_query." LEFT JOIN mstr_emp AS emp ON hesr.emp_name = emp.id WHERE hesr.ref_id = 0 ".$where_secnd." UNION (".$head_query." LEFT JOIN mstr_emp AS emp ON hesr.ref_id = emp.mstr_ref_id WHERE hesr.ref_id <> 0  ".$where_secnd.") ");

    $invupdt_head = mysqli_query($con,$head_query." LEFT JOIN mstr_emp AS emp ON hesr.emp_name = emp.id WHERE hesr.ref_id = 0 ".$whr_inv_updt." UNION (".$head_query." LEFT JOIN mstr_emp AS emp ON hesr.ref_id = emp.mstr_ref_id WHERE hesr.ref_id <> 0  ".$whr_inv_updt.") ");


    foreach ($first_head as $key => $first_approve) {

        $all_approver['first_approver']['id'] = $first_approve['empid'];
        $all_approver['first_approver']['fullname'] = $first_approve['fullname'];
    }
    // print_r($first_approver);

    foreach ($secnd_head as $key => $secnd_approve) {

      $all_approver['second_approver']['id'] = $secnd_approve['empid'];
      $all_approver['second_approver']['fullname'] = $secnd_approve['fullname'];

    }

    // print_r($second_approver);

    $third_approver = array("1");

    foreach ($third_approver as $key => $final_approve) {

        $final_apv_name = getEmpName($con,$final_approve);

        $all_approver['third_approver']['id'] = $final_approve;
        $all_approver['third_approver']['fullname'] = $final_apv_name;

    }

    foreach ($invupdt_head as $key => $invupdt) {

        $all_approver['inv_update']['id'] = $invupdt['empid'];
        $all_approver['inv_update']['fullname'] = $invupdt['fullname'];
    }

    return $all_approver;
}

?>