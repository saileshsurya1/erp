<?php require_once('../../../config.php'); ?>
<?php  
/*::Page Nomenclature::

# Module Name: Finance Module <Module name for which is it used>
# Page Name: get_lcr_dtls.php <self page name>
# About Page: This page is used to get lcr details for lc entry ajax page.
# Creation By: Sambit Kumar Pati <who created the page>
# Creation Date: 2021-09-08 <page creation date>
# Modification By: trupti <who recently modified this page>
# Modification Date: 24/5/2022 <page modification date>
# Linked Page(s): lcentry.php,   <pages name that link with this page>
# Database Tables: fin_lcr , prj_organisation , prj_supplier , fin_bank <tables name that link with this page>
*/
?>

<?php
if( isset($_POST['issuebank']) && isset($_POST['orgid']) && isset($_POST['limit_type']) )
{
  $tdatel= date('Y-m-d');
  $lclimit_type_id=$_POST['limit_type'];//limits type from lclimitentry_type
  $issuebank = $_POST['issuebank']; //LC limit ID from fin_lclimit
  $sanc_id = $_POST['sanc_id'];
  $rcrdid = $_POST['rcrdid'];
  
  // get paid amount 
  $paid_query = mysqli_query($con, "SELECT SUM(x.invcamnt) AS total_paid FROM fin_lce AS z INNER JOIN fin_lcasgn AS y ON z.id = y.lcnumid INNER JOIN fin_lcasgn_dtls AS x ON y.id = x.lcasgnid WHERE z.`sanc_id`='$sanc_id' AND y.aprv_status = '2' AND x.aprv_status = '2' AND x.paid_status = '1' AND z.aprv_status = '2'");
  $paid_query_amnt = mysqli_fetch_object($paid_query);
  $total_paid = $paid_query_amnt-> total_paid;

  //get account no., lc limit amount,
  $lclimit_type = mysqli_query($con, "SELECT X.*, Y.orgid 
                  FROM `lclimitentry_type` AS X 
                  LEFT JOIN `fin_lclimit` AS Y ON X.fin_lclimit_id=Y.id
                  WHERE X.`limits`='".$lclimit_type_id."' AND X.`sanc_id_name`='".$sanc_id."' ORDER BY X.`id` DESC LIMIT 1");
  if($lclimit_type->num_rows > 0)
  {
    $row_lclimit_type = mysqli_fetch_object($lclimit_type);
    // echo "<pre>";print_r($row_lclimit_type );
    
    if ($row_lclimit_type->account_no!='') 
    {
      $account_no=$row_lclimit_type->account_no;
    }
    else
    {
      $bank_account = mysqli_query($con,"SELECT * FROM `fin_bankaccount` WHERE orgid='".$_POST['orgid']."' AND id='".$row_lclimit_type->fin_bankacc_id."' AND `status`='1' ORDER BY `accnm` ASC");
      $getbnk_acc = mysqli_fetch_object($bank_account);
      $account_name=$getbnk_acc->accnm;
      $account_no=$getbnk_acc->accntnum;

      echo "(".$account_name.")";
    }



    /*get lc_limit
    ***************/
    if ( $row_lclimit_type->limit_type=='primary_limit' && $row_lclimit_type->limits=='LC' ) 
    {
      $lc_limit= mysqli_query($con, "SELECT * FROM `fin_loan_type` WHERE `loan_sanc_id`='".$row_lclimit_type->sanction_id."' AND `loan_type`='LC' ");
      $res_lc_limit = mysqli_fetch_object($lc_limit);

      $limits=$res_lc_limit->loan_limit;
    }

    if ( $row_lclimit_type->limit_type=='sub_limit' ) 
    {
      if ($row_lclimit_type->limits=='WCDL') 
      {
        $wcdl_limit= mysqli_query($con, "SELECT * FROM `fin_loan_type_wcdl_lc` WHERE `loan_sanc_id`='".$row_lclimit_type->sanction_id."' ");
        $res_wcdl_limit = mysqli_fetch_object($wcdl_limit);

        $limits=$res_wcdl_limit->wcdl_lc_limit;
      }

      if ($row_lclimit_type->limits=='CC') 
      {
        $cc_limit= mysqli_query($con, "SELECT * FROM `fin_loan_type_cc_lc` WHERE `loan_sanc_id`='".$row_lclimit_type->sanction_id."' ");
        $res_cc_limit = mysqli_fetch_object($cc_limit);

        $limits=$res_cc_limit->cc_lc_limit;
      }

      if ($row_lclimit_type->limits=='BG') 
      {
        $bg_limit= mysqli_query($con, "SELECT * FROM `fin_loan_type_bg_lc` WHERE `loan_sanc_id`='".$row_lclimit_type->sanction_id."' ");
        $res_bg_limit = mysqli_fetch_object($bg_limit);

        $limits=$res_bg_limit->bg_lc_limit;
      }
    }

    /*get limit used
    *****************/
    $fin_lce = mysqli_query($con, "SELECT SUM(`amnt`) AS tot_limit_used FROM `fin_lce` WHERE `sanc_id`='$sanc_id' AND `limits_type`='".$row_lclimit_type->limits."' AND status='1' AND aprv_status IN ('2') AND id != '$rcrdid' ");
    $res_fin_lce = mysqli_fetch_object($fin_lce);

    if ($row_lclimit_type->limits=='WCDL' || $row_lclimit_type->limits=='CC' || $row_lclimit_type->limits=='LC' || $row_lclimit_type->limits=='BG') 
    {
      if ( $res_fin_lce->tot_limit_used !='' ) 
      {
        $tot_LC_limit_used=$res_fin_lce->tot_limit_used;
      }
      else
      {
        $tot_LC_limit_used=0;
      }
    }

    /*get processed limit
    **********************/
    $processed_limit= mysqli_query($con, "SELECT SUM(amnt) AS Processed_amnt FROM `fin_lce` WHERE `sanc_id`='$sanc_id' AND `limits_type`='".$row_lclimit_type->limits."' AND status='1' AND aprv_status IN ('0','1','3','4') AND id != '$rcrdid' "); //0=raised, 1=1st approve, 3 and 4=recheck'
    $res_process_amnt = mysqli_fetch_object($processed_limit);
    if ($res_process_amnt->Processed_amnt!='') 
    {
      $Processed_amnt= $res_process_amnt->Processed_amnt;
    }
    else
    {
      $Processed_amnt=0;
    }
    
    /*get available limit
    **********************/
    $pmary_limit_amnt=mysqli_query($con, "SELECT * FROM `fin_loan_type` WHERE `loan_sanc_id`='".$row_lclimit_type->sanction_id."' AND `loan_type`='".$row_lclimit_type->limits."' ");
    $res_pmary_limit_amnt = mysqli_fetch_object($pmary_limit_amnt);

    //for WCDL or CC
    if ( $row_lclimit_type->limits=='WCDL' || $row_lclimit_type->limits=='CC' ) 
    {

      $fin_bank_acc=mysqli_query($con, "SELECT * FROM `fin_bankaccount` WHERE `accntnum`='".$account_no."' AND `acc_type` = '2'");
      $res_fin_bank_acc = mysqli_fetch_object($fin_bank_acc);

      if ($fin_bank_acc->num_rows>0) 
      {
        $open_bal = $res_fin_bank_acc->accamount;

        $get_running_bal=mysqli_query($con, "SELECT x.* ,y.transac_amt 
                          FROM `fin_payment_entry` AS x
                          LEFT JOIN `fin_banking_imports` AS y ON x.`bnkimprt_id`=y.`id`
                          WHERE  x.`pay_approval_stat`='2' AND x.`bankacc_id`='".$res_fin_bank_acc->id."' ORDER BY x.id ASC");

        $final_run_bal=0;
        while ( $res_running_bal = mysqli_fetch_object($get_running_bal) ) 
        {
          $transanc_amnt=$res_running_bal->transac_amt;

          if ( $res_running_bal->trnsc_type == "Credit" ) 
          {
            $final_run_bal = $open_bal + $transanc_amnt;
          }
          else
          {
            $final_run_bal = $open_bal - $transanc_amnt; 
          }
          $open_bal = $final_run_bal;
        }

        $check_bal=0;
        if ($final_run_bal < 0) //final running balance is -ve
        {
          $check_bal=($res_pmary_limit_amnt->loan_limit)+($final_run_bal); //primarylimit amount-running bal
        }

        if ($final_run_bal >= 0) //final running balance is +ve
        {
          $check_bal=($res_pmary_limit_amnt->loan_limit)-($final_run_bal); //primarylimit amount-running bal
        }
        
        $cc_lc_available = $limits-( $tot_LC_limit_used + $Processed_amnt );

        if ( $check_bal >= $cc_lc_available ) 
        {
          $available_limit = $cc_lc_available; //LC limit of CC/WCDL
        }
        if($row_lclimit_type->limits=='CC'){
            if ( $check_bal < $cc_lc_available )
            {
              // if ($check_bal==0) 
              // {
              //   $available_limit = $cc_lc_available;
              // }
              if($check_bal <= 0)
              {
                $available_limit = 0;
              }
              else
              {
                 //$available_limit=$check_bal+$total_paid; //LC limit of CC
                $available_limit=$limits-$check_bal; //LC limit of CC
              }
            }
        }else{
            if($check_bal <= 0)
            {
             $available_limit = 0;
            }
            else
            {
             $available_limit=$open_bal; //LC limit of WCDL
            }
        }


      }
      else
      {
        $available_limit= "Bank Account Not Added"; //yet the account need to be added
      }
    }

    //for LC
    if ( $row_lclimit_type->limits=='LC' ) 
    {
      $lc_avail_bal=$limits-($tot_LC_limit_used + $Processed_amnt)+$total_paid;
      $available_limit=$lc_avail_bal;
    }

    //for BG
    if ( $row_lclimit_type->limits=='BG' ) 
    {
      /*get BG Used Amount
      =========================*/
      $BG_used_limit = mysqli_query($con, "SELECT SUM(`bg_amnt`) AS BG_used_limit FROM `fin_bgdtls` WHERE   `status` IN ('1') AND `orgnstion`='".$row_lclimit_type->orgid."' AND  `sanction_name`='".$row_lclimit_type->sanc_id_name."' AND bg_encashed = '0' ");  //2=2nd approve, 3=used, 5=enchased
      $result_BG_used_limit= mysqli_fetch_object($BG_used_limit);

      /*get BG Processed Amount
      =========================*/
      $processed_limit_BG = mysqli_query($con, "SELECT SUM(`bg_amnt`) AS processed_limit FROM `fin_bgdtls` WHERE  `status` IN ('0', '2', '4','3') AND `orgnstion`='".$row_lclimit_type->orgid."' AND  `sanction_name`='".$row_lclimit_type->sanc_id_name."' AND bg_encashed = '0' ORDER BY `id` DESC");
      $result_processed_limit_BG = mysqli_fetch_object($processed_limit_BG);

      if ( $result_processed_limit_BG->processed_limit =='' ) 
      {
        $result_processed_limit_BG->processed_limit = 0;
      }
      
      $bg_avail_bal=($res_pmary_limit_amnt->loan_limit)-($tot_LC_limit_used + $Processed_amnt + ($result_BG_used_limit->BG_used_limit) + ($result_processed_limit_BG->processed_limit) );

      $bg_lc_avail= $limits-($tot_LC_limit_used + $Processed_amnt)+$total_paid;

      if ( $bg_avail_bal >= $bg_lc_avail ) 
      {
        $available_limit = $bg_lc_avail;
      }
      else
      {
        $available_limit = $bg_avail_bal;
      }

    }
    
    //echo $account_no."*".$limits."*".$tot_limit_used."*".floatval(preg_replace('/[^\d.]/', '', $available_limit));
    echo $account_no."*".$limits."*".$tot_LC_limit_used."*".$available_limit."*".$Processed_amnt;
    
  }
}
?>