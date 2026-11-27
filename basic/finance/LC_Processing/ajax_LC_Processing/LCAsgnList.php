
<?php 
require_once('../../../config.php'); 
require_once('../../../auth.php'); 

$sessionid=$_SESSION['ERP_SESS_ID'];$today_date = date("Y-m-d");
$i=0; $lc_asgn_arr=array();

$first_approve=array('43');//samarendra
$second_approve=array('584');//prabodh

if( in_array($sessionid, $first_approve) || in_array($sessionid, $second_approve) )
{
  $where='';

  if ( in_array($sessionid, $first_approve) ) 
  {
    $where.="Lcasgn.aprv_status='0'";
  }

  if ( in_array($sessionid, $second_approve) ) 
  {
    $where.="Lcasgn.aprv_status='1'";
  }

}

if ( $_POST['tab_type']=='all_list' ) 
{
  $result = mysqli_query($con,"SELECT Lcasgn.*,  Org.`organisation`, Lce.`lcnum`, Lce.`limits_type`, LmtEntryType.`fin_lclimit_id`, LmtEntryType.`limits`, LmtEntryType.`account_no`, LmtEntryType.`fin_bankacc_id`, LmtEntryType.`sanc_id_name`, LoanSanc.`sanc_id`, LoanSanc.`fin_inst_type`, LoanSanc.`bank_nbfc_id`, LoanSanc.`do_exp`, Supplier.`supplier_name`, Emp.`fullname`
                            FROM `fin_lcasgn` Lcasgn
                            LEFT JOIN `prj_organisation` Org ON Lcasgn.`orgid`= Org.`id`
                            LEFT JOIN `fin_lce` Lce ON (Lcasgn.`lcnumid`= Lce.`id` AND Lcasgn.`bnkid`=Lce.`issuebank`)
                            LEFT JOIN `lclimitentry_type` LmtEntryType ON (Lce.`issuebank`= LmtEntryType.`fin_lclimit_id` AND Lce.`limits_type`=LmtEntryType.`limits`)
                            LEFT JOIN `fin_loan_sanction` LoanSanc ON (LmtEntryType.`sanc_id_name`= LoanSanc.`sanc_id` AND LoanSanc.`finaldd_status`='1')
                            LEFT JOIN `prj_supplier` Supplier ON (Lcasgn.`splrid`=Supplier.`id`)
                            LEFT JOIN `mstr_emp` Emp ON (Lcasgn.`created_by`=Emp.`id`)
                            WHERE LoanSanc.`id` IN (SELECT MAX(id) FROM fin_loan_sanction WHERE finaldd_status='1' GROUP BY sanc_id) ORDER BY Lcasgn.`lcnumid` DESC");
}

if ( $_POST['tab_type']=='myrequest_list' ) 
{
  $result = mysqli_query($con,"SELECT Lcasgn.*,  Org.`organisation`, Lce.`lcnum`, Lce.`limits_type`, LmtEntryType.`fin_lclimit_id`, LmtEntryType.`limits`, LmtEntryType.`account_no`, LmtEntryType.`fin_bankacc_id`, LmtEntryType.`sanc_id_name`, LoanSanc.`sanc_id`, LoanSanc.`fin_inst_type`, LoanSanc.`bank_nbfc_id`, LoanSanc.`do_exp`, Supplier.`supplier_name`, Emp.`fullname`
                            FROM `fin_lcasgn` Lcasgn
                            LEFT JOIN `prj_organisation` Org ON Lcasgn.`orgid`= Org.`id`
                            LEFT JOIN `fin_lce` Lce ON (Lcasgn.`lcnumid`= Lce.`id` AND Lcasgn.`bnkid`=Lce.`issuebank`)
                            LEFT JOIN `lclimitentry_type` LmtEntryType ON (Lce.`issuebank`= LmtEntryType.`fin_lclimit_id` AND Lce.`limits_type`=LmtEntryType.`limits`)
                            LEFT JOIN `fin_loan_sanction` LoanSanc ON (LmtEntryType.`sanc_id_name`= LoanSanc.`sanc_id` AND LoanSanc.`finaldd_status`='1')
                            LEFT JOIN `prj_supplier` Supplier ON (Lcasgn.`splrid`=Supplier.`id`)
                            LEFT JOIN `mstr_emp` Emp ON (Lcasgn.`created_by`=Emp.`id`)
                            WHERE LoanSanc.`id` IN (SELECT MAX(id) FROM fin_loan_sanction WHERE finaldd_status='1' GROUP BY sanc_id) AND Lcasgn.`created_by`='".$sessionid."' ORDER BY Lcasgn.`lcnumid` DESC");
}

if ( $_POST['tab_type']=='pending_list' ) 
{
  $result = mysqli_query($con,"SELECT Lcasgn.*,  Org.`organisation`, Lce.`lcnum`, Lce.`limits_type`, LmtEntryType.`fin_lclimit_id`, LmtEntryType.`limits`, LmtEntryType.`account_no`, LmtEntryType.`fin_bankacc_id`, LmtEntryType.`sanc_id_name`, LoanSanc.`sanc_id`, LoanSanc.`fin_inst_type`, LoanSanc.`bank_nbfc_id`, LoanSanc.`do_exp`, Supplier.`supplier_name`, Emp.`fullname`
                            FROM `fin_lcasgn` Lcasgn
                            LEFT JOIN `prj_organisation` Org ON Lcasgn.`orgid`= Org.`id`
                            LEFT JOIN `fin_lce` Lce ON (Lcasgn.`lcnumid`= Lce.`id` AND Lcasgn.`bnkid`=Lce.`issuebank`)
                            LEFT JOIN `lclimitentry_type` LmtEntryType ON (Lce.`issuebank`= LmtEntryType.`fin_lclimit_id` AND Lce.`limits_type`=LmtEntryType.`limits`)
                            LEFT JOIN `fin_loan_sanction` LoanSanc ON (LmtEntryType.`sanc_id_name`= LoanSanc.`sanc_id` AND LoanSanc.`finaldd_status`='1')
                            LEFT JOIN `prj_supplier` Supplier ON (Lcasgn.`splrid`=Supplier.`id`)
                            LEFT JOIN `mstr_emp` Emp ON (Lcasgn.`created_by`=Emp.`id`)
                            WHERE LoanSanc.`id` IN (SELECT MAX(id) FROM fin_loan_sanction WHERE finaldd_status='1' GROUP BY sanc_id) AND ".$where." ORDER BY Lcasgn.`lcnumid` DESC");
}

if ( $_POST['tab_type']=='recheck_list' ) 
{
  $result = mysqli_query($con,"SELECT Lcasgn.*,  Org.`organisation`, Lce.`lcnum`, Lce.`limits_type`, LmtEntryType.`fin_lclimit_id`, LmtEntryType.`limits`, LmtEntryType.`account_no`, LmtEntryType.`fin_bankacc_id`, LmtEntryType.`sanc_id_name`, LoanSanc.`sanc_id`, LoanSanc.`fin_inst_type`, LoanSanc.`bank_nbfc_id`, LoanSanc.`do_exp`, Supplier.`supplier_name`, Emp.`fullname`
                            FROM `fin_lcasgn` Lcasgn
                            LEFT JOIN `prj_organisation` Org ON Lcasgn.`orgid`= Org.`id`
                            LEFT JOIN `fin_lce` Lce ON (Lcasgn.`lcnumid`= Lce.`id` AND Lcasgn.`bnkid`=Lce.`issuebank`)
                            LEFT JOIN `lclimitentry_type` LmtEntryType ON (Lce.`issuebank`= LmtEntryType.`fin_lclimit_id` AND Lce.`limits_type`=LmtEntryType.`limits`)
                            LEFT JOIN `fin_loan_sanction` LoanSanc ON (LmtEntryType.`sanc_id_name`= LoanSanc.`sanc_id` AND LoanSanc.`finaldd_status`='1')
                            LEFT JOIN `prj_supplier` Supplier ON (Lcasgn.`splrid`=Supplier.`id`)
                            LEFT JOIN `mstr_emp` Emp ON (Lcasgn.`created_by`=Emp.`id`)
                            WHERE LoanSanc.`id` IN (SELECT MAX(id) FROM fin_loan_sanction WHERE finaldd_status='1' GROUP BY sanc_id) AND
                             Lcasgn.`created_by`='".$sessionid."' AND Lcasgn.aprv_status IN ('3','4','6') ORDER BY Lcasgn.`lcnumid` DESC");
}

if($result->num_rows > 0)
{
  while($fetch= mysqli_fetch_object($result))
  {
    $i++;

    if($fetch->fin_inst_type=='NBFC/Others')
    {
      $nbfcqr = mysqli_query($con, "SELECT * FROM `fin_nbfc` WHERE `id`=".$fetch->bank_nbfc_id." AND `status`='1'");
      $gtnbfc = mysqli_fetch_object($nbfcqr);
      $institutename= $gtnbfc->nbfcname;
    }

    if($fetch->fin_inst_type=='Bank')
    {
      $bnknameqry=mysqli_query($con,"SELECT * FROM `fin_bankname` WHERE `id`=".$fetch->bank_nbfc_id);
      $getbnkname = mysqli_fetch_object($bnknameqry);
      $institutename= $getbnkname->bankname;
    }

    if ($fetch->account_no!='') 
    {
      $account_no=$fetch->account_no;
    }
    else
    {
      $bank_account = mysqli_query($con,"SELECT * FROM `fin_bankaccount` WHERE orgid='".$fetch->orgid."' AND id='".$fetch->fin_bankacc_id."' AND `status`='1' ORDER BY `accnm` ASC");
      $getbnk_acc = mysqli_fetch_object($bank_account);
      $account_name=$getbnk_acc->accnm;
      $account_no=$getbnk_acc->accntnum. "(".$account_name.")";
    }

    if($fetch->aprv_status=='0')
    { 
      $status='Raised';
      $color='color:brown';
    }

    if($fetch->aprv_status=='1')
    { 
      $status='1st Stage Approved';
      $color='color:blue';
    }

    if($fetch->aprv_status=='2')
    {
      $status='2nd Stage Approved';
      $color='color:#6e00ff';
    }

    if($fetch->aprv_status=='3')
    { 
      $status='1st Stage Recheck';
      $color='color:green';
    }

    if($fetch->aprv_status=='4')
    { 
      $status='2nd Stage Recheck';
      $color='color:#ff8100';
    }

    if($fetch->aprv_status=='5')
    { 
      $status='1st Stage Cancel';
      $color='color:#ff8100';
    }

    if($fetch->aprv_status=='6')
    { 
      $status='2nd Stage Cancel';
      $color='color:#ff8100';
    }

    if ( $fetch->do_exp >= $today_date) 
    {
      $show="<br><b style='color:blue;'>(Live Loan Limit)</b>";

    } 
    else
    {
      $show="<br><b style='color:red;'>(Expired Loan Limit)</b>";
    } 

    if ( ($fetch->created_by)==$sessionid )
    {
      $edit_html=( ($fetch->aprv_status=='0') || ($fetch->aprv_status=='3') || ($fetch->aprv_status=='4') ) ? '<a href="lcasgnentry.php?lcnumid='.$fetch->lcnumid.'&id='.$fetch->id.'" style="text-decoration:none;" class="btn btn-warning btn-xs"><b>Edit</b></a>' : '';
    }
    else
    {
      $edit_html='';
    }

    $lc_asgn_arr[] = array(
      "cont_num"=>$i,
      "lcname"=>$fetch->lcnum,
      "organisation"=>$fetch->organisation,
      "limits_type"=>$fetch->limits_type,
      "bankname"=>$institutename,
      "account_no"=>$account_no,
      "supplier_name"=>$fetch->supplier_name,
      "sanc_id"=>$fetch->sanc_id_name.$show,
      "status"=>'<span style='.$color.'><b>'.$status.'</b></span>',
      "created_by"=>$fetch->fullname,
      "action_html"=>'<a href="lcasgnview.php?lcnumid='.$fetch->lcnumid.'&id='.$fetch->id.'" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>View</b></a>'.$edit_html,
    );

  }
}

echo json_encode($lc_asgn_arr);

?>





