<?php require_once('../config.php'); ?>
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
  $lclimit_type_id=$_POST['limit_type'];//limits type from lclimitentry_type
  $issuebank = $_POST['issuebank']; //LC limit ID from fin_lclimit

  //get account no., lc limit amount,
  $lclimit_type = mysqli_query($con, "SELECT * FROM `lclimitentry_type`  WHERE `limits`='".$lclimit_type_id."' AND `fin_lclimit_id`='".$issuebank."' ");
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

    //get lc_limit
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

    //get limit used
    $fin_lce = mysqli_query($con, "SELECT SUM(x.amnt) as tot_limit_used, b.`bnkname`,b.`accnum` FROM `fin_lce` x,`fin_bank` b WHERE x.`accnoid`=b.`id` AND (x.aprv_status ='0' OR x.aprv_status ='1') AND b.accnum='".$account_no."' ");
    $res_fin_lce = mysqli_fetch_object($fin_lce);
    if ( $fin_lce->num_rows > 0 ) 
    {
      $tot_limit_used=number_format($res_fin_lce->tot_limit_used,2);
    }
    else
    {
      $tot_limit_used=number_format(0,2);
    }

    //get available limit

    //for WCDL or CC
    if ( $row_lclimit_type->limits=='WCDL' || $row_lclimit_type->limits=='CC' ) 
    {
      $pmary_limit_amnt=mysqli_query($con, "SELECT * FROM `fin_loan_type` WHERE `loan_sanc_id`='".$row_lclimit_type->sanction_id."' AND `loan_type`='".$row_lclimit_type->limits."' ");
      $res_pmary_limit_amnt = mysqli_fetch_object($pmary_limit_amnt);

      $fin_bank_acc=mysqli_query($con, "SELECT * FROM `fin_bankaccount` WHERE `accntnum`='".$account_no."'");
      $res_fin_bank_acc = mysqli_fetch_object($fin_bank_acc);

      if ($fin_bank_acc->num_rows>0) 
      {
        $open_bal = $res_fin_bank_acc->accamount;

        $running_bal=mysqli_query($con, "SELECT  SUM(y.transac_amt) AS total_transac_amt  FROM `fin_payment_entry` x, `fin_banking_imports` y WHERE x.`bnkimprt_id`=y.`id` AND x.`pay_approval_stat`='2' AND x.`bankacc_id`='".$res_fin_bank_acc->id."' ORDER BY y.`transac_dt` ASC");
        $res_running_bal = mysqli_fetch_object($running_bal);
        
        $cb=$open_bal-($res_running_bal->total_transac_amt);

        $avail_bal=($res_pmary_limit_amnt->loan_limit)+($cb); //primarylimit amount-running bal
        if ($avail_bal >= $limits) 
        {
          $available_limit=number_format($limits,2); //sub limit
        }
        else
        {
          $available_limit= number_format( abs($avail_bal),2);
        }
      }
      else
      {
        $available_limit= number_format(0,2);
      }
    }

    //for LC
    if ( $row_lclimit_type->limits=='LC' ) 
    {
      $lc_avail_bal=$limits-$tot_limit_used;
      $available_limit= number_format($lc_avail_bal,2);
    }

    //for BG
    if ( $row_lclimit_type->limits=='BG' ) 
    {
      $available_limit= "N/A";
    }
    
    echo $account_no."*".$limits."*".$tot_limit_used."*".floatval(preg_replace('/[^\d.]/', '', $available_limit));
    
  }
}
?>