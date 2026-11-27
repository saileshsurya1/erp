<?php
require_once('../../config.php');


$filename = 'allregister_wrkngcptl.csv';
$file = fopen($filename, 'w');
$column_headers = array("Slno","ORGANISATION"," LOAN TYPE","INST TYPE","BANK NAME","SANCTION ID","LOAN AC NO","LOAN SUB TYPE","PRIMARY LIMIT","SANCTION AMOUNT","UTILIZED LIMIT","AVAILABLE LIMIT","RATE OF INT","CREATED BY","LOAN STATUS");
fputcsv($file, $column_headers);

// $btnid = $_GET['btnid'];
// $today = date("Y-m-d");
// $prepby = $_GET['prepby'];
// $date = $_GET['date'];
// $dept = $_GET['dept'];
// $state = $_GET['state'];
// $tender_no = $_GET['tender_no'];
// $date =  $_GET['date'];
// $orgnisation = $_GET['orgnisation'];
// $altbsurch = $_GET['altbsurch'];


// $search .= " AND  created_by LIKE '%$prepby%'  AND dept_emd LIKE '%$dept%' AND state_emd LIKE '%$state%' AND emd_tender_no LIKE '%$tender_no%' AND emdpreprd_dt LIKE '%$date%' AND orgnstion LIKE '%$orgnisation%'";
// $search_2 .= " AND  (created_by LIKE '%$altbsurch%'  OR dept_emd LIKE '%$altbsurch%' OR state_emd LIKE '%$altbsurch%' OR emd_tender_no LIKE '%$altbsurch%' OR emdpreprd_dt LIKE '%$altbsurch%' OR orgnstion LIKE '%$altbsurch%') ";


if($btnid == 'live' || $btnid == ''){    
    $result = mysqli_query($con, "SELECT x.*, y.* FROM `fin_loan_sanction` x, `fin_work_capital` y WHERE x.`org_id`= y.`org_id` AND x.`id`= y.`sanctnid`  AND y.`firstg_apv`='1' AND y.`scndstg_apv`='1' AND y.`status`='1'");   
}else if($btnid == 'closed'){
    $result = mysqli_query($con, "SELECT x.*, y.* FROM `fin_loan_sanction` x, `fin_work_capital` y WHERE x.`org_id`= y.`org_id` AND x.`id`= y.`sanctnid` AND  (y.`firstg_apv`='3' AND y.`scndstg_apv`='0') OR (y.`firstg_apv`='1' AND y.`scndstg_apv`='3') AND y.`status`='1' ");
}


$total_results = mysqli_num_rows($result);

if ($total_results == 0) // Set For Record Not Found
{
    $Error_message = "NO RECORDS FOUND.";
}

$i = 1;
while ($fetch = mysqli_fetch_object($result)) {

    if($pg_type == "live"){
        $status = "Live";
    }else if($pg_type == "closed"){
        $status = "Closed";
    }else{
        $status = "Live";
    }
    $slno =  $i;

    $getorg = mysqli_query($con, "SELECT `organisation` FROM `prj_organisation` WHERE `id`='$fetch->org_id' AND `status`='1'");
    $fthorg = mysqli_fetch_object($getorg);
    $org = $fthorg->organisation;
    
    $getcretby = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id` = '$fetch->created_by'");
    $ftch_crtby = mysqli_fetch_object($getcretby);
    $creator = $ftch_crtby->fullname;

    $primary_limit = mysqli_query($con, "SELECT * FROM `fin_loan_type` WHERE `loan_sanc_id`='$fetch->loan_sanc_ID' AND  loan_type='".$fetch->loansub_typ."' ");
    $res_primary_limit = mysqli_fetch_object($primary_limit);
    $get_bank_id = mysqli_query($con,"SELECT * FROM `fin_bankaccount` WHERE `accntnum` = '".$fetch->bnkaccno."' ");
    $ftch_bank_id = mysqli_fetch_object($get_bank_id);

    if ($get_bank_id->num_rows>0) 
    {
      $running_bal = mysqli_query($con, "SELECT P_Entry.*, Bnk_imprt.*, Stmt_prvw.* 
                      FROM `fin_payment_entry` AS P_Entry
                      LEFT JOIN `fin_banking_imports` AS Bnk_imprt ON P_Entry.`bnkimprt_id`=Bnk_imprt.`id`
                      LEFT JOIN `fin_statement_preview` AS Stmt_prvw ON P_Entry.`statement_id`=Stmt_prvw.`id` 
                      WHERE  P_Entry.`pay_approval_stat`='2' AND Stmt_prvw.`status`='1' AND Stmt_prvw.`bnkacc_id`='".$ftch_bank_id->id."' ORDER BY Bnk_imprt.`transac_dt` ASC");
      $curr_amt=0;
      $open_bal = $ftch_bank_id->accamount;

      while ($res_running_bal = mysqli_fetch_object($running_bal))
      {
        if ($res_running_bal->transac_type == "Credit") 
        {
          $curr_amt = $open_bal + $res_running_bal->transac_amt; 
          $open_bal = $curr_amt;
        }
        else 
        {
          $curr_amt = $open_bal - $res_running_bal->transac_amt; 
          $open_bal = $curr_amt;
        }
      }

      $utilized_limit = number_format( abs($curr_amt),2 ); 
    }
    else
    {
      $utilized_limit = "yet the account need to be added";
    }

    $available=0;
      if ($get_bank_id->num_rows>0) 
      {
        if ( $curr_amt <= 0 ) 
        {
          $available= ($res_primary_limit->loan_limit) + $curr_amt;
        }

        if ( $curr_amt > 0 ) 
        {
          $available=0;
        }
      }

      if( $available < 0 )
      {
        $available=0;
      }
      $loantype = $fetch->loantype ;
      $intitnfrom_typ = $fetch->intitnfrom_typ ;
      $bnkname = $fetch->bnkname ;
      $sanc_id = $fetch->sanc_id ;
      $bnkaccno = $fetch->bnkaccno ;
      $loansub_typ = $fetch->loansub_typ ;
      $loan_limit = $res_primary_limit->loan_limit ;
      $avlblmt = number_format( $available,2 ) ;
      $rtofintrst = $fetch->rtofintrst ;
      $sancamount = $fetch->sanc_amt;


    
  $data = array($slno,$org,$loantype,$intitnfrom_typ,$bnkname,$sanc_id,$bnkaccno,$loansub_typ,$loan_limit,$sancamount,$utilized_limit,$avlblmt,$rtofintrst,$creator,$status);
    fputcsv($file, $data);
    $i++;
}

fclose($file);
// Download
header("Content-Description: File Transfer");
header("Content-Disposition: attachment; filename=" . $filename);
header("Content-Type: application/csv");
header("Content-Type: text/html");

readfile($filename);

// deleting file
unlink($filename);
exit();

//}
