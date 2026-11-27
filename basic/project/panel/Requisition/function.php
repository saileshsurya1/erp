<?php 

require_once('../../../auth.php'); 

require_once('../../../config.php'); 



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
 if($joborder_type==1){ $jobtype= 'Job Order';} else if($joborder_type==2){ $jobtype= 'Rate Contract';} else if($joborder_type==3){ $jobtype= 'Aditional Job order';}else if($joborder_type==4){ $jobtype= 'Loose Type Job order';}else if($joborder_type==5){ $jobtype= 'Job Order without rate';}else if($joborder_type==6){ $jobtype= 'Aditional Job order without rate';}else if($joborder_type==7){ $jobtype= 'Loose Type Job order without rate';}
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

//For get Org name

function getOrgName($con,$orgid)

{

  $splyqr = mysqli_query($con, "SELECT * FROM `prj_organisation` WHERE `id`='$orgid' and `status`='1' ");

    $fthst = mysqli_fetch_object($splyqr);

  return $fthst->organisation;

}

//For stock calculation

 function get_godown_stock($con,$org_id,$godown_id,$material_id)
  {
    //Godown stock fetch
      $query_chk2="SELECT * FROM `prj_godown_stock` WHERE `godown_id`='$godown_id' AND `material_id`='$material_id'  and `org_id`='$org_id' and status='1' ";
      $result_chk2=mysqli_query($con , $query_chk2);
      $row_chk2=mysqli_fetch_object($result_chk2);
      $stock_qty=$row_chk2->stock_qty;

      //Issue pending qty
      $qry_isu = mysqli_query($con,"SELECT SUM(y.`issued_qty`) as isdqt FROM `prj_mtrl_issue` x, `prj_mtrl_issue_details` y WHERE x.`godown` = '$godown_id' AND x.`unique_id` = y.`unique_id` AND y.`matid` = '$material_id' AND x.`orgn_id`='$org_id' AND x.`first_stage_aprrove`='0'");
     $ftc_isu = mysqli_fetch_object($qry_isu);
     $issue_pend=$ftc_isu->isdqt;

     //store to store dispatch pending qty

     $pqt = mysqli_query($con,"SELECT SUM(y.`dsptch_qty`) as dqty FROM `prj_str_ttl` x, `prj_str_ttl_mat` y, prj_str_dsptch z WHERE x.`row_id` = z.`id` AND z.`orgn_id` = '$org_id' AND z.`frm_str`='$godown_id' AND x.`unique_id` = y.`unique_id` AND y.`mtrl_name` = '$material_id' AND (x.`first_stage_aprrove`='0' OR x.`second_stage_aprrove`='0') ");
      $ftpq = mysqli_fetch_object($pqt);
      $dis_pend=$ftpq->dqty;

      //Rtn to supplier stock pending
      $qry_isu = mysqli_query($con,"SELECT SUM(y.`rtrn_qty`) as rtrnd_qty FROM `prj_mtrl_rtrn_splr` x, `prj_suplr_rtrn_dtls` y WHERE x.`gdwn_id` = '$godown_id' AND x.`orgn_id`='$org_id' AND x.`unique_id` = y.`unique_id` AND y.`material_name` = '$material_id'  AND x.`first_stage_aprrove`='0'");
              $ftc_isu = mysqli_fetch_object($qry_isu);
      $supppend_qty=$ftc_isu->rtrnd_qty;

      $actual_stock=$stock_qty-($issue_pend+$dis_pend+$supppend_qty);

      return $actual_stock;
  }

  function get_vendor_stock($con,$org_id,$prj_id,$subprj_id,$bms_id,$vendor_id,$material_id)
  {

    //Vendor stock fetch
    $query_chk2="SELECT * FROM `prj_vendor_stock` WHERE  `material_id`='$material_id'  and `org_id`='$org_id' and `vendor_id`='$vendor_id' and prj_id='$prj_id' and `subprj_id`='$subprj_id'and `bms_id`='$bms_id' and status='1' ";
    $result_chk2=mysqli_query($con , $query_chk2);
    $row_chk2=mysqli_fetch_object($result_chk2);
    $stock_qty= $row_chk2->stock_qty;

    //Rtn to godown pending stock

    $sql_fetchs = mysqli_query($con,"SELECT SUM(y.`returned_qty`) as rtrnd_qty FROM `prj_mtrl_rtrn_gdwn` x, `prj_mtrl_rtrn_gdwn_dtl` y WHERE x.`prj_id` = '$prj_id' AND x.`sp_id`='$subprj_id' AND x.`bms`='$bms_id' AND x.`vndr_id`='$vendor_id' AND x.`orgn_id`='$org_id' AND x.`unique_id` = y.`unique_id` AND y.`mat_id` = '$material_id' and x.`first_stage_aprrove`='0'  ");
    $fetchs = mysqli_fetch_object($sql_fetchs);
    $rtrnd_qty=$fetchs->rtrnd_qty;

    //Dpr qty pending
     $sql_fetchs = mysqli_query($con,"SELECT SUM( y.`used_quantity`),SUM( y.`quantity_dmg`),SUM( y.`theft_qty`) FROM `prj_dpr_subwork` x, `prj_dpr_material` y,prj_dpr_approval a, prj_order z WHERE x.`project_name` = '$prj_id' AND x.`sub_prj_id`='$subprj_id' AND x.`sub_work`='$bms_id' AND x.`vendor_name`='$vendor_id' AND z.`orgn_id`='$org_id'  AND y.`material_name` = '$material_id' and a.`approve`='0' AND a.`unique_id`=x.`unique_id`  AND x.`unique_id` = y.`unique_id` AND  z.`project_name` = '$prj_id'  ");
     $fetchs = mysqli_fetch_object($sql_fetchs);
     $dpr_qty = $fetchs->used_quantity+$fetchs->quantity_dmg+$fetchs->theft_qty;

     $actual_stock=$stock_qty-($rtrnd_qty+$dpr_qty);
    return $actual_stock;


    
  }

//Total stage count
  function totalStage($con,$menuid)
  {
    $approval_sqry = mysqli_query($con,"SELECT * FROM module_approval_matrix WHERE menu_id = '".$menuid."'");
    $getapproval=mysqli_fetch_object($approval_sqry);
    $parent_id = $getapproval->id;
    $totalapproval = mysqli_query($con,"SELECT * FROM module_approval_matrix_details WHERE parent_id = '$parent_id'");
    $totalapprovalcount = mysqli_num_rows($totalapproval);
    return $totalapprovalcount;

  }


?>