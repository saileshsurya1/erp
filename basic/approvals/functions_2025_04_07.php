<?php
error_reporting(0);
// Finance Section
// Finance Payment Request by gayatrii
function splrPayReq($con, $sessionid)
{
    $url = "finance/payapproval_supplier.php";
    $menuid = getMenuById($con, $url);
    $table = 'fin_all_pay_request';  // main table
    $field = 'payreq_status'; // main table approval status filed name
    $field2 = 'current_aprvl_stage'; // main table curent approval status filed name
    $crt_empid = 'payreq_by_id';  // creator employee id   // not necessarily
    $historytable = 'fin_payreq_aprvl_msg';  // history table name 
    $typefield = 'request_for';
    $typevalue = 'Supplier';
    $sub_prjvar='sub_prj';
    $dtlsrefidcol = "payreqid";
    $dtlsstatuscol = "payreq_status";
    $dtlsapprovercol ="stat_msg_by";
    $tblid = 'id';
    $amntfield = "payreq_amt";
    $stageColNmHistory = "reqaprvstg";
    //gettotal_pendingcount($con, $table, $field, $field2, $menuid, '', $crt_empid, $historytable);
    $ld = gettotal_pendingcount($con,$table,$field,$field2,$menuid,$sub_prjvar,$crt_empid,$historytable,$typefield,$typevalue,$historytable,$dtlsrefidcol,$dtlsapprovercol,$dtlsstatuscol,$tblid,$amntfield,$stageColNmHistory);
    return $ld[0];
}
function splrholdReq($con, $sessionid)
{
    $sql = "select a.* FROM `fin_all_pay_request` a LEFT JOIN fin_payreq_aprvl_msg w ON w.payreqid = a.pay_request_id where a.payreq_status='4' AND w.stat_msg_by = '".$sessionid."' AND w.payreq_status='4' AND a.request_for = 'Supplier'";
    $res3 = mysqli_query($con, $sql);
    $count = mysqli_num_rows($res3);
    return $count;
}
function vndrPayReq($con, $sessionid)
{
$url = "finance/payapproval_vendor.php";
  $menuid = getMenuById($con, $url);
  $table = 'fin_all_pay_request';  // main table
  $field = 'payreq_status'; // main table approval status filed name
  $field2 = 'current_aprvl_stage'; // main table curent approval status filed name
  $crt_empid = 'payreq_by_id';  // creator employee id   // not necessarily
  $historytable = 'fin_payreq_aprvl_msg';  // history table name 
  $typefield = 'request_for';
  $typevalue = 'Vendor';
  $sub_prjvar='sub_prj';
  $dtlsrefidcol = "allpayreqid";
  $dtlsstatuscol = "payreq_status";
  $dtlsapprovercol ="stat_msg_by";
  $tblid = 'id';
  $amntfield = "payreq_amt";
  $stageColNmHistory = "reqaprvstg";
  $ld = gettotal_pendingcount($con,$table,$field,$field2,$menuid,$sub_prjvar,$crt_empid,$historytable,$typefield,$typevalue,$historytable,$dtlsrefidcol,$dtlsapprovercol,$dtlsstatuscol,$tblid,$amntfield,$stageColNmHistory);

  return $ld[0];
}
function vndrholdReq($con, $sessionid)
{
    $sql = "select a.* FROM `fin_all_pay_request` a LEFT JOIN fin_payreq_aprvl_msg w ON w.payreqid = a.pay_request_id where a.payreq_status='4' AND w.stat_msg_by = '".$sessionid."' AND w.payreq_status='4' AND a.request_for = 'Vendor'";
    $res3 = mysqli_query($con, $sql);
    $count = mysqli_num_rows($res3);
    return $count;
}
 function trnsPayReq($con,$sessionid) {
    $url = "finance/payapproval_transporter.php";
    $menuid = getMenuById($con, $url);
    $table = 'fin_all_pay_request';  // main table
    $field = 'payreq_status'; // main table approval status filed name
    $field2 = 'current_aprvl_stage'; // main table curent approval status filed name
    $crt_empid = 'payreq_by_id';  // creator employee id   // not necessarily
    $historytable = 'fin_payreq_aprvl_msg';  // history table name 
    $typefield = 'request_for';
    $typevalue = 'Transporter';
    $sub_prjvar='sub_prj';
    $dtlsrefidcol = "payreqid";
    $dtlsstatuscol = "payreq_status";
    $dtlsapprovercol ="stat_msg_by";
    $tblid = 'pay_request_id';
    $amntfield = "payreq_amt";
    $stageColNmHistory = "reqaprvstg";
    $ld = gettotal_pendingcount($con,$table,$field,$field2,$menuid,$sub_prjvar,$crt_empid,$historytable,$typefield,$typevalue,$historytable,$dtlsrefidcol,$dtlsapprovercol,$dtlsstatuscol,$tblid,$amntfield,$stageColNmHistory);

    $count= $ld[0];
    return $count;
  }

function trnsholdReq($con, $sessionid)
{
    $sql = "select a.* FROM `fin_all_pay_request` a LEFT JOIN fin_payreq_aprvl_msg w ON w.payreqid = a.pay_request_id where a.payreq_status='4' AND w.stat_msg_by = '".$sessionid."' AND w.payreq_status='4' AND a.request_for = 'Test_Transport'";
    $res3 = mysqli_query($con, $sql);
    $count = mysqli_num_rows($res3);
    return $count;
}

/*function gstPayReq($con, $sessionid)
{
    $url = "finance/payapproval_gst.php";
    $menuid = getMenuById($con, $url);
    $table = 'fin_all_pay_request';  // main table
    $field = 'payreq_status'; // main table approval status filed name
    $field2 = 'current_aprvl_stage'; // main table curent approval status filed name
    $crt_empid = 'stat_msg_by';  // creator employee id   // not necessarily
    $historytable = 'fin_payreq_aprvl_msg';  // history table name 
    $typefield = request_for;
    $typevalue = GST;
    $sub_prjvar='';
    $ld = gettotal_pendingcount($con,$table,$field,$field2,$menuid,$sub_prjvar,$crt_empid,$historytable='',$typefield,$typevalue);
    return $ld[0];
}*/
function gstPayReq($con,$sessionid) {
    $url = "finance/payapproval_gst.php";
    $menuid = getMenuById($con, $url);
    $table = 'fin_all_pay_request';  // main table
    $field = 'payreq_status'; // main table approval status filed name
    $field2 = 'current_aprvl_stage'; // main table curent approval status filed name
    $crt_empid = 'payreq_by_id';  // creator employee id   // not necessarily
    $historytable = 'fin_payreq_aprvl_msg';  // history table name 
    $typefield = 'request_for';
    $typevalue = 'GST';
    $sub_prjvar='sub_prj';
    $dtlsrefidcol = "payreqid";
    $dtlsstatuscol = "payreq_status";
    $dtlsapprovercol ="stat_msg_by";
    $tblid = 'pay_request_id';
    $amntfield = "payreq_amt";
    $stageColNmHistory = "reqaprvstg";
    $ld = gettotal_pendingcount($con,$table,$field,$field2,$menuid,$sub_prjvar,$crt_empid,$historytable,$typefield,$typevalue,$historytable,$dtlsrefidcol,$dtlsapprovercol,$dtlsstatuscol,$tblid,$amntfield,$stageColNmHistory);

    $count= $ld[0];
    return $count;
  }
function gstholdReq($con,$sessionid) {
    $sql = "select a.* FROM `fin_all_pay_request` a LEFT JOIN fin_payreq_aprvl_msg w ON w.payreqid = a.pay_request_id where a.payreq_status='4' AND w.stat_msg_by = '".$sessionid."' AND w.payreq_status='4' AND a.request_for = 'GST'";
    $res3 = mysqli_query($con, $sql);
    $Hldcount = mysqli_num_rows($res3);
    return $Hldcount;
  }

    function wdPayReq($con,$sessionid) {
        $url = "finance/payapproval_withdraw.php";
        $menuid = getMenuById($con, $url);
        $table = 'fin_all_pay_request';  // main table
        $field = 'payreq_status'; // main table approval status filed name
        $field2 = 'current_aprvl_stage'; // main table curent approval status filed name
        $crt_empid = 'payreq_by_id';  // creator employee id   // not necessarily
        $historytable = 'fin_payreq_aprvl_msg';  // history table name 
        $typefield = 'request_for';
        $typevalue = 'Withdraw';
        $sub_prjvar='sub_prj';
        $dtlsrefidcol = "payreqid";
        $dtlsstatuscol = "payreq_status";
        $dtlsapprovercol ="stat_msg_by";
        $tblid = 'pay_request_id';
        $amntfield = "payreq_amt";
        $stageColNmHistory = "reqaprvstg";
        $ld = gettotal_pendingcount($con,$table,$field,$field2,$menuid,$sub_prjvar,$crt_empid,$historytable,$typefield,$typevalue,$historytable,$dtlsrefidcol,$dtlsapprovercol,$dtlsstatuscol,$tblid,$amntfield,$stageColNmHistory);
        $count= $ld[0];
        return $count;
    }
    function wdholdReq($con,$sessionid) {
        $sql = "select a.* FROM `fin_all_pay_request` a LEFT JOIN fin_payreq_aprvl_msg w ON w.payreqid = a.pay_request_id where a.payreq_status='4' AND w.stat_msg_by = '".$sessionid."' AND w.payreq_status='4' AND a.request_for = 'Withdraw'";
        $res3 = mysqli_query($con, $sql);
        $Hldcount = mysqli_num_rows($res3);
        return $Hldcount;
    }


function cltnPayReq($con,$sessionid) {
    $url = "finance/payapproval_collection.php";
    $menuid = getMenuById($con, $url);
    $table = 'fin_all_pay_request';  // main table
    $field = 'payreq_status'; // main table approval status filed name
    $field2 = 'current_aprvl_stage'; // main table curent approval status filed name
    $crt_empid = 'payreq_by_id';  // creator employee id   // not necessarily
    $historytable = 'fin_payreq_aprvl_msg';  // history table name 
    $typefield = 'request_for';
    $typevalue = 'Collection';
    $sub_prjvar='sub_prj';
    $dtlsrefidcol = "payreqid";
    $dtlsstatuscol = "payreq_status";
    $dtlsapprovercol ="stat_msg_by";
    $tblid = 'pay_request_id';
    $amntfield = "payreq_amt";
    $stageColNmHistory = "reqaprvstg";
    $ld = gettotal_pendingcount($con,$table,$field,$field2,$menuid,$sub_prjvar,$crt_empid,$historytable,$typefield,$typevalue,$historytable,$dtlsrefidcol,$dtlsapprovercol,$dtlsstatuscol,$tblid,$amntfield,$stageColNmHistory);

    $count= $ld[0];
    return $count;
  }

  function cltnholdReq($con,$sessionid) {
    $sql = "select a.* FROM `fin_all_pay_request` a LEFT JOIN fin_payreq_aprvl_msg w ON w.payreqid = a.pay_request_id where a.payreq_status='4' AND w.stat_msg_by = '".$sessionid."' AND w.payreq_status='4' AND a.request_for = 'Collection'";
    $res3 = mysqli_query($con, $sql);
    $Hldcount = mysqli_num_rows($res3);
    return $Hldcount;
  }

function rentPayReq($con, $sessionid)
{
    $url = "finance/payapproval_rent.php";
    $menuid = getMenuById($con, $url);
    $table = 'fin_all_pay_request';  // main table
    $field = 'payreq_status'; // main table approval status filed name
    $field2 = 'current_aprvl_stage'; // main table curent approval status filed name
    $crt_empid = 'stat_msg_by';  // creator employee id   // not necessarily
    $historytable = 'fin_payreq_aprvl_msg';  // history table name 
    $typefield = request_for;
    $typevalue = Rent;
    $sub_prjvar='';
    $ld = gettotal_pendingcount($con,$table,$field,$field2,$menuid,$sub_prjvar,$crt_empid,$historytable='',$typefield,$typevalue);
    return $ld[0];
}
function rentholdReq($con, $sessionid)
{
    $sql = "select a.* FROM `fin_all_pay_request` a LEFT JOIN fin_payreq_aprvl_msg w ON w.payreqid = a.pay_request_id where a.payreq_status='4' AND w.stat_msg_by = '".$sessionid."' AND w.payreq_status='4' AND a.request_for = 'Rent'";
    $res3 = mysqli_query($con, $sql);
    $count = mysqli_num_rows($res3);
    return $count;
}

function othrPayReq($con, $sessionid)
{
    $url = "finance/payapproval_others.php";
    $menuid = getMenuById($con, $url);
    $table = 'fin_all_pay_request';  // main table
    $field = 'payreq_status'; // main table approval status filed name
    $field2 = 'current_aprvl_stage'; // main table curent approval status filed name
    $crt_empid = 'stat_msg_by';  // creator employee id   // not necessarily
    $historytable = 'fin_payreq_aprvl_msg';  // history table name 
    $typefield = request_for;
    $typevalue = Others;
    $sub_prjvar='';
    $ld = gettotal_pendingcount($con,$table,$field,$field2,$menuid,$sub_prjvar,$crt_empid,$historytable='',$typefield,$typevalue);
    return $ld[0];
}

function othrholdReq($con, $sessionid)
{
    $sql = "select a.* FROM `fin_all_pay_request` a LEFT JOIN fin_payreq_aprvl_msg w ON w.payreqid = a.pay_request_id where a.payreq_status='4' AND w.stat_msg_by = '".$sessionid."' AND w.payreq_status='4' AND a.request_for = 'Others'";
    $res3 = mysqli_query($con, $sql);
    $count = mysqli_num_rows($res3);
    return $count;
}
// Finance Payment Request by gayatri end
function Bnk_excel_upload_pending($con, $sessionid)
{
    $first_apv_id = array('43');
    $sid = $sessionid;
    if (in_array($sid, $first_apv_id)) {
        $result = mysqli_query($con, "SELECT COUNT(*) AS bnkcount FROM `fin_statement_preview` x WHERE x.`status`='1' AND x.`is_approved`='0' ORDER BY x.`id` DESC");
    }
    $fetch = mysqli_fetch_object($result);
    return $fetch->bnkcount;
}
function cheque_req_pending($con, $sessionid)
{
    $result = mysqli_query($con, "SELECT x.dept_head,x.emp_id, y.* FROM `mstr_emp_type` x, `chq_rqentry` y WHERE x.emp_id = y.enteredby AND `aprvl_status`='0' AND  x.`dept_head`='$sessionid'");
    $count = mysqli_num_rows($result);
    if ($count > 0) {
        $first_apv_id = $sessionid;
    }
    $secnd_apv_id = array('1');
    $third_apv_id = array('43');
    $sid = $sessionid;
    if ($sid == $first_apv_id) {
        $qry = mysqli_query($con, "SELECT x.dept_head,x.emp_id, y.* FROM `mstr_emp_type` x, `chq_rqentry` y WHERE x.emp_id = y.enteredby AND `aprvl_status`='0' AND  x.`dept_head`='$first_apv_id'");
        $result = mysqli_num_rows($qry);
        return $result;
    } else if (in_array($sid, $secnd_apv_id)) {
        $qry = mysqli_query($con, "SELECT x.dept_head,x.emp_id, y.* FROM `mstr_emp_type` x, `chq_rqentry` y WHERE x.emp_id = y.enteredby AND `aprvl_status`='1'");
        $result = mysqli_num_rows($qry);
        return $result;
    } else if (in_array($sid, $third_apv_id)) {
        $qry = mysqli_query($con, "SELECT x.dept_head,x.emp_id, y.* FROM `mstr_emp_type` x, `chq_rqentry` y WHERE x.emp_id = y.enteredby AND `aprvl_status`='2'");
        $result = mysqli_num_rows($qry);
        return $result;
    } else {
        return 0;
    }
    $fetch = mysqli_fetch_object($result);
    return $fetch->chqreq;
}

function work_cap_pending($con, $sessionid)
{
    $first_apv_id = array('43');
    $secnd_apv_id = array('584');
    $sid = $sessionid;

    if (in_array($sid, $first_apv_id)) {
        $result = mysqli_query($con, "SELECT COUNT(*) AS wcp FROM `fin_work_capital` WHERE `firstg_apv`='0' AND `scndstg_apv`='0' AND `status`='1' ORDER BY `id` DESC");
    }
    if (in_array($sid, $secnd_apv_id)) {
        $result = mysqli_query($con, "SELECT COUNT(*) AS wcp FROM `fin_work_capital` WHERE `firstg_apv`='1' AND `scndstg_apv`='0' AND `status`='1' ORDER BY `id` DESC");
    }
    // else
    // {
    //   return 0;
    // }
    $fetch = mysqli_fetch_object($result);
    return $fetch->wcp;
}

// payment Request requedst by gayatri
function totalPayReq($con, $sessionid)
{
    $splreqs = splrPayReq($con, $sessionid);
    $vndreqs = vndrPayReq($con, $sessionid);
    $trnsreqs = trnsPayReq($con, $sessionid);
    $test_trnsreqs = test_trnsPayReq($con, $sessionid);
    $gstreqs = gstPayReq($con, $sessionid);
    $wdreqs = wdPayReq($con, $sessionid);
    $cltnreqs = cltnPayReq($con, $sessionid);
    $rentreqs = rentPayReq($con, $sessionid);
    $othrreqs = othrPayReq($con, $sessionid);
    $oprtr_cont = optrPayReq($con, $sessionid);
    $totalpayreqs = $splreqs + $vndreqs + $trnsreqs + $test_trnsreqs + $gstreqs + $wdreqs + $cltnreqs + $rentreqs + $othrreqs + $oprtr_cont;

    return $totalpayreqs;
}
// payment hold requedst by gayatri
function totalholdReq($con, $sessionid)
{
    $splreqs = splrholdReq($con, $sessionid);
    $vndreqs = vndrholdReq($con, $sessionid);
    $trnsreqs = trnsholdReq($con, $sessionid);
    $gstreqs = gstholdReq($con, $sessionid);
    $wdreqs = wdholdReq($con, $sessionid);
    $cltnreqs = cltnholdReq($con, $sessionid);
    $rentreqs = rentholdReq($con, $sessionid);
    $othrreqs = othrholdReq($con, $sessionid);
    $optrreqs = optrholdReq($con, $sessionid);
    $totalholdreqs = $splreqs + $vndreqs + $trnsreqs + $gstreqs + $wdreqs + $cltnreqs + $rentreqs + $othrreqs + $optrreqs;

    return $totalholdreqs;
}
function optrPayReq($con, $sessionid)
{
    $url = "finance/payapproval_operator.php";
    $menuid = getMenuById($con, $url);
    $maintable = 'fin_all_pay_request';  // main table
    $histrytable = "fin_payreq_aprvl_msg";
    $status = "payreq_status";
    $stage = "current_aprvl_stage";
    $created_by = "payreq_by_id";
    $pending_count = gettotal_pendingcount($con, $maintable, $status, $stage, $menuid, '', $created_by, $histrytable, 'request_for', 'Operator');
    if ($pending_count[0] > 0) {
        $pcount = $pending_count[0];
    } else {
        $pcount = 0;
    }
    return $pcount;
}
function optrholdReq($con, $sessionid)
{
    $sid = $sessionid;
    $qry1 = mysqli_query($con, "SELECT DISTINCT z.id FROM fin_all_pay_request z LEFT JOIN fin_payreq_aprvl_msg a ON (a.allpayreqid = z.id)  WHERE z.payreq_status = '4'  AND z.request_for = 'Operator' AND a.stat_msg_by = '$sid' ORDER BY z.id DESC");
    $tot_opt_data = mysqli_num_rows($qry1);
    if ($tot_opt_data > 0) {
        $op_pcount = $tot_opt_data;
    } else {
        $op_pcount = 0;
    }
    return $op_pcount;
}
// payment Assign requedst by gayatri
function totalassignReq($con, $sessionid)
{
    $initialassign = paymentinitialassign($con, $sessionid);
    $confirmation = paymenticonfirmation($con, $sessionid);

    $totalassignReq = $initialassign + $confirmation;

    return $totalassignReq;
}
function paymentinitialassign($con, $sessionid)
{
    $first_apv_id = array('20', '87');
    $sid = $sessionid;
    if (in_array($sid, $first_apv_id)) {
        $result = mysqli_query($con, "SELECT COUNT(*) AS totalpending FROM `fin_banking_imports` x, `fin_statement_preview` y WHERE x.`preview_id`=y.`id` AND y.`status`='1' AND x.`is_pay_aprvd`='0' ORDER BY x.`id` Desc");
    } else {
        return 0;
    }
    $fetch = mysqli_fetch_object($result);
    return $fetch->totalpending;
}
function paymenticonfirmation($con, $sessionid)
{
    $first_apv_id = array('43', '584', '1');
    $sid = $sessionid;
    if (in_array($sid, $first_apv_id)) {
        $result = mysqli_query($con, "SELECT COUNT(*) AS totalpending FROM `fin_payment_entry` x, `fin_banking_imports` y, `fin_statement_preview` z WHERE x.`bnkimprt_id`=y.`id` AND x.`statement_id`=z.`id` AND x.`pay_approval_stat`='1' AND z.`status`='1' ORDER BY y.`transac_dt` ASC");
    } else {
        return 0;
    }
    $fetch = mysqli_fetch_object($result);
    return $fetch->totalpending;
}

# Term Loan Added by Amit on 25/05/2022
function pendingTermLoan($con, $sessionid)
{
    $first_apv_id = array('43');
    //$secnd_apv_id = array('8');
    $sid = $sessionid;

    if (in_array($sid, $first_apv_id)) {
        $result = mysqli_query($con, "SELECT COUNT(*) AS totalpending FROM `fin_loan_master` WHERE `approvalstatus`='0' AND `status`='1' ORDER BY `id` DESC");
    } else {
        return 0;
    }
    $fetch = mysqli_fetch_object($result);
    return $fetch->totalpending;
}

# Add Operator Added by Amit on 25/08/2022
function pendingAddOptr($con, $sessionid)
{
    $first_apv_id = array('89');
    $secnd_apv_id = array('1');
    $sid = $sessionid;

    if (in_array($sid, $first_apv_id)) {
        $result = mysqli_query($con, "SELECT COUNT(*) AS totalpending FROM `prj_optr_master` WHERE `approvalstatus`='0' AND `holdstatus`='0' AND `status`='1' ORDER BY `id` DESC");
    } else if (in_array($sid, $secnd_apv_id)) {
        $result = mysqli_query($con, "SELECT COUNT(*) AS totalpending FROM `prj_optr_master` WHERE `approvalstatus`='1' AND `holdstatus`='0' AND `status`='1' ORDER BY `id` DESC");
    } else {
        return 0;
    }

    $fetch = mysqli_fetch_object($result);
    return $fetch->totalpending;
}

# Add Operator Rate by Amit on 25/08/2022
function pendingOptrRate($con, $sessionid)
{
    $first_apv_id = array('89');
    $secnd_apv_id = array('1');
    $sid = $sessionid;

    if (in_array($sid, $first_apv_id)) {
        $result = mysqli_query($con, "SELECT COUNT(*) AS totalpending FROM `prj_optr_rate` WHERE `aprvstatus`='0' AND `status`='1' ORDER BY `id` DESC");
    } else if (in_array($sid, $secnd_apv_id)) {
        $result = mysqli_query($con, "SELECT COUNT(*) AS totalpending FROM `prj_optr_rate` WHERE `aprvstatus`='1' AND `status`='1' ORDER BY `id` DESC");
    } else {
        return 0;
    }

    $fetch = mysqli_fetch_object($result);
    return $fetch->totalpending;
}

// End of Finance Payment Request

//start by banita
function limit_sanc_pending($con, $sessionid)
{
    $maintable = "fin_loan_sanction";
    $histrytable = "fin_loan_sanction_history_details";
    $status = "finaldd_status";
    $stage = "stage_no";
    $created_by = "created_by";
    $url = "finance/loan_sanction/loansanction.php";
    $menuid = getMenuById($con, $url);
    $pending_count = gettotal_pendingcount($con, $maintable, $status, $stage, $menuid, '', $created_by, $histrytable);
    if ($pending_count[0] > 0) {
        $pcount = $pending_count[0];
    } else {
        $pcount = 0;
    }
    return $pcount;
}
//end

//========= Finance Cheque Processing==========
    //---------- Cheque Request Start---------
        function chequeReq_Pending($con, $sessionid){
            $menulink_url = 'finance/cheque_Processing/mng_chqRequest/chequeRequest_apvr_List.php';
            $menuid = getMenuById($con,$menulink_url);// provide menu id
            $sessionid=$_SESSION['ERP_SESS_ID'];
            
            $sql = "select s.id as mainparentid,s.menu_id as menuid,m.id as detailstableid,m.is_parallel,m.stage_no as stage_no,d.id as employeetableid,d.emp_id as employeeid,m.min_amt,m.max_amt from module_approval_matrix s right join module_approval_matrix_details m on s.id = m.parent_id inner join module_approval_employee_details d on d.parent_id = m.id where s.menu_id = '" . $menuid . "' AND d.emp_id = '" . $sessionid . "'";
            $res = mysqli_query($con, $sql);
            $stage_details = mysqli_fetch_object($res);
            $stage_no = $stage_details->stage_no;
            $prllel_id = $stage_details->is_parallel;
            $min_amnt = $stage_details->min_amt;
            $max_amnt = $stage_details->max_amt;
            $totalapprovalstage =  getTotalapprovalstage($con, $menuid,$min_amnt,$max_amnt);
        
            if ($stage_no == 0) {
            
                if($prllel_id == '1'){
                    $stagevalue = $totalapprovalstage - 1;
                    $wherecon1 .=" AND x.`aprvl_status` IN ('0','2') AND (x.stage_no = '" . $stagevalue . "' OR x.stage_no < '" . $stagevalue . "')";
                }else{
                    $wherecon1 .=" AND x.`aprvl_status` IN ('0','2') ";
                }
            } else {  
                if($prllel_id == '1'){
                    $stagevalue = $stage_no - 1;
                    $stageval = $totalapprovalstage - 1;
                    $wherecon1 .=" AND x.`aprvl_status` IN ('0','2') AND (x.stage_no = '" . $stagevalue . "' OR x.stage_no = '" . $stageval . "')";
                }else{
                    
                    $wherecon1 .=" AND x.`aprvl_status` IN ('0','2') ";
                }       
            }
            $test = "SELECT x.`id`, x.`chquniqnm`, x.`propstyp`, x.`prpsnm`, x.`prjct`, x.`prtynm`, x.`prtyother`, x.`chqtyp`, x.`amount`, x.`created_by`,  x.`created_on`, x.`aprvl_status`,
                CASE 
                    WHEN x.`prjct` != 0 THEN p.`id` 
                    WHEN x.`prjct` = 0 AND x.`propstyp` = '1' THEN 
                        (SELECT GROUP_CONCAT(y.`id` ORDER BY y.`pname` ASC SEPARATOR ', ') 
                        FROM `chq_rqentry_apnd` a 
                        JOIN `prj_project` y ON a.`project` = y.`id` 
                        WHERE a.`chq_rqentryid` = x.`id`)
                    ELSE NULL 
                END AS `project_id`, 
                CASE 
                    WHEN x.`subprjct` != 0 AND x.`subprjct` IS NOT NULL THEN sp.`id`
                    WHEN x.`propstyp` = '1' THEN 
                        (SELECT GROUP_CONCAT(s.`id` ORDER BY s.`spname` ASC SEPARATOR ', ') 
                        FROM `chq_rqentry_apnd` b 
                        JOIN `prj_subproject` s ON b.`subprjId` = s.`id` 
                        WHERE b.`chq_rqentryid` = x.`id`)
                    ELSE NULL 
                END AS `subproject_id`
            FROM `chq_rqentry` x
            LEFT JOIN `prj_project` p ON x.`prjct` = p.`id`
            LEFT JOIN `prj_subproject` sp ON x.`subprjct` = sp.`id`   
            WHERE x.`status` = '1' $wherecon1";
            $result1 = mysqli_query($con, $test);
            $pend_cunt = 0;
            while ($fetch = mysqli_fetch_object($result1)) {
                $main_id       = $fetch->id;
                $amount        = $fetch->amount;
                $created_by    = $fetch->created_by;
                $aprvl_status  = $fetch->aprvl_status;
                $stage_no      = $fetch->stage_no;
                $deptid        = getdeptid($con, $created_by); //- department id 
                //- status with
                $main_id_name      = "id";
                $histrytable       = "chq_rqentry_aprvl"; //- history table 
                $history_fornid    = "chq_rqentry_id";
                $histry_apvlid     = "aprvr_id"; //= history table aproval_status by id
                $histry_act_status = 'aprvr_stg'; //= history table where aproval_status status store
                $histry_remrk      = "remarks"; //history table 
                $stagenocol        = "history_stage_no"; //- history table stage no
                $prj_id            = $fetch->project_id;
                $subprj_id         = $fetch->subproject_id;
        
                $approver_dtls = checkbutton($con, $menuid, $stage_no, $aprvl_status, $prj_id, $subprj_id, $deptid, $amount, $histrytable='', $history_fornid='', $main_id, $histry_apvlid='', $histry_act_status='', $created_by, $stagenocol);
                $approvers_array = explode(",", $approver_dtls);
                if(in_array($sessionid, $approvers_array)){
                    $pend_cunt++;
                }
            }
            return $pend_cunt;
            
        }
        //-- Cheque Request Hold 
        function chequeReq_Hold($con, $sessionid){
            $sessionid=$_SESSION['ERP_SESS_ID'];
            $hold= mysqli_query($con, "SELECT x.id FROM `chq_rqentry` x LEFT JOIN `chq_rqentry_aprvl` h ON x.id=h.chq_rqentry_id  WHERE x.`status`='1' AND x.`aprvl_status` ='4' AND h.`aprvr_stg` ='4' AND h.`aprvr_id`='$sessionid' ");
            $tot_hold = mysqli_num_rows($hold);
            return $tot_hold;
        }
        
        function totalChqRqst($con, $sessionid){
            $chequeReqPending = chequeReq_Pending($con, $sessionid);
            $chequeReqHold = chequeReq_Hold($con, $sessionid);
            
            $totalchqrqst = $chequeReqPending + $chequeReqHold;
        
            return $totalchqrqst;
        }
    //---------- Cheque Request end ---------
    
    //---------- Cheque Entry start---------
        //-Cheque Entry Pending 
        function chequeEntry_Pending($con, $sessionid){
            $menulink_url = 'finance/cheque_Processing/mng_chqSigning/chequeEntry_apvr_List.php';
            $menuid = getMenuById($con,$menulink_url);// provide menu id
            $sessionid=$_SESSION['ERP_SESS_ID'];
            
            $main_id_name        = "id"; //- main table primary id name
            $maintable           = 'chqissueentry'; //- main table name
            $main_tbl_apvlstatus = 'approvestatus'; //- main table approval status 
            $main_tbl_stage      = 'stage_no'; //- main table stage no 
            $sub_prjvar          = 'subprj_id'; //-main table subproject name
            $created_by          = "created_by"; //- main table created by 
            $amntfield           = "amount";  //-amount column in maintable 
            $histrytable         = "chq_issue_aprvl"; //- history table 
            $history_fornid      = "chq_issue_id"; //-history table foreign id
            $histry_apvlid       = "aprvr_id"; //= history table aproval_status by id
            $histry_act_status   = 'aprvr_stg'; //= history table where aproval_status status store
            $stagenocol          = "history_stage_no"; //- history table stage no
            $typefield           = ''; //- If we retrieve any type of data from the table, then we can use it. 
            $typevalue           = '';
        
            $pending_count = gettotal_pendingcount($con, $maintable, $main_tbl_apvlstatus, $main_tbl_stage, $menuid, $sub_prjvar, $created_by, $histrytable, $typefield, $typevalue,$histrytable,$history_fornid,$histry_apvlid,$histry_act_status,$main_id_name,$amntfield,$stagenocol);
            if ($pending_count[0] > 0) {
                $pend_cunt = $pending_count[0];
            } else {
                $pend_cunt = 0;
            }
            return $pend_cunt;
        }
        //--Cheque Entry Hold
        function chequeEntry_Hold($con, $sessionid){
            $sessionid=$_SESSION['ERP_SESS_ID'];
            $hold= mysqli_query($con, "SELECT x.id FROM `chqissueentry` x INNER JOIN `chq_rqentry` y ON x.`reqno`=y.`id` INNER JOIN `fin_bankname` z ON x.`issuebank`=z.`id` INNER JOIN `hr_department` a ON x.`dprtmnt`=a.`id` INNER JOIN `mstr_emp` m ON x.`created_by`=m.`id` INNER JOIN `chq_bkno_list` c ON x.`chqno`=c.`id` LEFT JOIN `chq_issue_aprvl` h ON x.id=h.chq_issue_id WHERE x.`status`='1' AND x.`approvestatus`='4' AND h.`aprvr_stg` ='4' AND h.`aprvr_id`='$sessionid'");
            $tot_hold = mysqli_num_rows($hold);
            return $tot_hold;
        }
        
        function totalChqEntry($con, $sessionid){
            $chqEntryPending = chequeEntry_Pending($con, $sessionid);
            $chqEntryHold    = chequeEntry_Hold($con, $sessionid);
        
            $totalchqentry =  $chqEntryPending + $chqEntryHold;
        
            return $totalchqentry;
        }
    //---------- Cheque Entry end---------

    //----------Cheque Acceptance pending Start----------
        function chqEntMyAcptChq($con, $sessionid){
            $menulink_url = 'finance/cheque_Processing/mng_chqAcceptance/cheque_pending_for_Acpt_List.php';
            $menuid       = getMenuById($con,$menulink_url);// provide menu id
            $sessionid    = $_SESSION['ERP_SESS_ID'];
            $pdate        = date('Y-m-d');  //--current date
            
            $queryData = "SELECT x.id FROM `chqissueentry` x LEFT JOIN `fin_payment_entry_chq` q ON x.id = q.chqno LEFT JOIN `fin_payment_entry` p ON p.id=q.payent_id  INNER JOIN `chq_rqentry` y ON x.`reqno` = y.`id` INNER JOIN `fin_bankname` z ON x.`issuebank` = z.`id` INNER JOIN `chq_bkno_list` c ON x.`chqno` = c.`id` WHERE x.`status` = '1' AND x.`rcvdby`='$sessionid' ";
    
       
            $accept  = mysqli_query($con, $queryData . " AND x.`approvestatus`='1' AND (x.`chequ_cncl_retrnType` = '0' OR x.`chequ_cncl_retrnType` IS NULL) AND x.`recvdstatus`='1' AND (x.chqtyp = '1' OR (x.chqtyp != '1' AND x.validupto >= '$pdate'))");
            
            $tot_accept    = mysqli_num_rows($accept);
            return $tot_accept;
        }
    //----------Cheque Acceptance pending End----------



function chqAsgnPdng($con, $pndngassign_status)
{
    $pndngassign_status = '';
    $assignassign_status = "";
    $recheckid = "";
    $fstadm_apvlstg = array("52");
    $get_purchs_hdid = mysqli_query($con, "SELECT ref_id, emp_name FROM `hr_employee_service_register` WHERE `department_id`='10' AND `hierarchy_level`='1' ");
    while ($ftch_purchs_hdid = mysqli_fetch_object($get_purchs_hdid)) {
        if ($ftch_purchs_hdid->ref_id == '0') {
            $get_prhedempid = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`='$ftch_purchs_hdid->emp_name' AND status='1' ");
            $ftch_prhedempid = mysqli_fetch_object($get_prhedempid);
            $purchase_hedid = $ftch_prhedempid->id;
        } else {
            $get_prhed_msempid = mysqli_query($con, "SELECT * FROM `mstr_emp_type` WHERE `emp_id`='$ftch_purchs_hdid->ref_id' AND status='1' ");
            $ftch_prhed_msempid = mysqli_fetch_object($get_prhedempid);
            $purchase_hedid = $ftch_prhed_msempid->emp_id;
        }
    }

    if (in_array($_SESSION['ERP_SESS_ID'], $fstadm_apvlstg)) {
        $pndngassign_status = "0";
        $assignassign_status = "AND (x.assign_status='1')";
        $recheckid = "4";
    } else if ($_SESSION['ERP_SESS_ID'] == $purchase_hedid) {
        $pndngassign_status = "1";
        $assignassign_status = "AND x.assign_status='2'";
    }
    $result = mysqli_query($con, "SELECT COUNT(id) as total_pending FROM `chqissueentry` WHERE `status`='1' AND `prps_rl_nm`='1' AND `approvestatus`='1' AND `recvdstatus`='2' AND `assign_status`='$pndngassign_status' order by `id` DESC ");
    $totalcnts = mysqli_fetch_object($result);
    return $totalcnts->total_pending;
}

function chqAsgnRchk($con, $recheckid)
{
    $result = mysqli_query($con, "SELECT y.`chquniqnm`,x.*,z.`bnkname`,a.`dept_name`, b.`fullname` FROM `chqissueentry` x,`chq_rqentry` y,`fin_bank` z,`hr_department` a,`mstr_emp` b   WHERE x.`reqno`=y.`id` AND x.`issuebank`=z.`id` AND x.`dprtmnt`=a.`id` AND x.`status`='1' AND x.`created_by`=b.`id` AND x.`prps_rl_nm`='1' AND x.`approvestatus`='0' AND x.`recvdstatus`='2' AND x.`assign_status`='$recheckid' order by x.`id` desc");
    $totalcnts = mysqli_num_rows($result);

    return $totalcnts;
}

function totalChqAsgn($con, $pndngassign_status, $recheckid)
{
    $pngnchq = chqAsgnPdng($con, $pndngassign_status);
    $rchks = chqAsgnRchk($con, $recheckid);

    $ttlchqasgn = $pngnchq + $rchks;

    return $ttlchqasgn;
}

function totalChqbook($con, $sessionid)
{
    $result = mysqli_query($con, "SELECT x.*,a.`bankname`,b.`fullname`,c.`organisation` as orgstn, d.accnum FROM `chq_bkentry` x, `fin_bankname` a,`mstr_emp` b ,prj_organisation c,`fin_bank` d WHERE x.`orgs`=c.`id` AND x.`status`='1' AND x.`createdby`=b.`id` AND x.`banknm`=a.`id` AND x.`bankacno`=d.`id` AND x.`apvl_status`='0' ORDER BY x.`id` DESC ");
    $totalchkbookcnts = mysqli_num_rows($result);
    return $totalchkbookcnts;
}

function totalRejChq($con, $sessionid)
{
    $result = mysqli_query($con, "SELECT x.*,b.`fullname`,c.`organisation` as orgstn, a.`no_ofchq`, d.`chkbk_no`, y.`bankname`, z.accnum FROM `chq_rejectdtls` x,`mstr_emp` b ,`prj_organisation` c, `chq_bkno_list` a, `chq_bkentry` d, `fin_bankname` y,`fin_bank` z WHERE x.`orgnm`=c.`id` AND x.`status`='1' AND x.`createdby`=b.`id` AND x.`chq_no`=a.`id` AND x.`chqbk_no`=d.`id` AND x.`bankname`=y.`id` AND x.`bank_acno`=z.`id` AND x.`apvlstatus`='0' ORDER BY x.`id` DESC ");
    $totalrejchkbookcnts = mysqli_num_rows($result);
    return $totalrejchkbookcnts;
}

function totalChqProcessing($con, $adtn, $sessionid, $pndngassign_status, $recheckid){
    $total_CheqReq_Pending  = totalChqRqst($con, $sessionid);
    $total_chqentry_Pending = totalChqEntry($con, $sessionid);
    $total_chqAcpt_Pending  = chqEntMyAcptChq($con, $sessionid);
    $chqasgn = totalChqAsgn($con, $pndngassign_status, $recheckid);
    if ($sessionid == "43") {
        $chqbook = totalChqbook($con, $sessionid);
        $rejchqbook = totalRejChq($con, $sessionid);
    } else {
        $chqbook = 0;
        $rejchqbook = 0;
    }
    $chqproc = $total_CheqReq_Pending  + $total_chqentry_Pending + $total_chqAcpt_Pending + $chqasgn + $chqbook + $rejchqbook;

    return $chqproc;
}
//================ End of Finance Cheque Processing

// LC Processing Start
function lcReqPend($con, $adttn)
{
    $arr_dept_head = array('82'); //1st approver (sumitk)
    $second_approver = array("1"); //2nd approver (kamlesh)
    $third_approver = array("43"); //3rd approver (samarendra)
    $where_pending = '';
    if (in_array($sessionid, $arr_dept_head)) {
        $where_pending .= "aprv_status='0'";
    }

    if (in_array($sessionid, $second_approver)) {
        $where_pending .= "aprv_status='1'";
    }

    if (in_array($sessionid, $third_approver)) {
        $where_pending .= "aprv_status='2'";
    }

    $pending_lcr_request = mysqli_query($con, "SELECT COUNT(id) AS pending_lcr FROM fin_lcr WHERE " . $where_pending . " ");
    //echo "SELECT COUNT(id) AS pending_lcr FROM fin_lcr WHERE ".$where_pending." ";
    $fetch_pend_lcr_req = mysqli_fetch_object($pending_lcr_request);

    return $fetch_pend_lcr_req->pending_lcr;
}

function lcReqHold($con, $sessionid, $myhold)
{
    $holdqr = mysqli_query($con, "SELECT x.*,y.`organisation`,z.`supplier_name`,a.`pname`,c.`fullname` from fin_lcr x ,`prj_organisation` y,`prj_supplier` z ,`prj_project` a,`mstr_emp` c , fin_lcr_req_aprv d where x.`org`=y.`id` and x.`status`='1' and x.`party`=z.`id` AND x.`pr_id`=a.`id` AND x.`enter_by`=c.`id` and x.`hold_status`='1' and d.`holdonstatus`='1' and d.`lc_rq_id` = x.`id` and d.`aprvr_id`='$sessionid' " . $myhold . " ORDER BY x.`id` DESC");

    $ttl_lcreqhold = mysqli_num_rows($holdqr);

    return $ttl_lcreqhold;
}

function lcReqRchk($con, $sessionid)
{
    $rchkqr = mysqli_query($con, "SELECT x.*,y.`organisation`,z.`supplier_name`,a.`pname`,c.`fullname` FROM `fin_lcr` x,`prj_organisation` y,`prj_supplier` z ,`prj_project` a,`mstr_emp` c WHERE x.`org`=y.`id` and x.`status`='1' and x.`party`=z.`id` and x.`pr_id`=a.`id` and x.`enter_by`=c.`id` and x.`created_by`='$sessionid' and x.`recheck_status`='1'  ORDER BY x.`id` DESC");

    $ttl_lcreqrchk = mysqli_num_rows($rchkqr);

    return $ttl_lcreqrchk;
}

function totalLcReq($con, $adttn, $sessionid, $myhold)
{
    $lcpndreq = lcReqPend($con, $adttn);
    //$lcholdreq = lcReqHold($con,$sessionid,$myhold);
    //$lcrchkreq = lcReqRchk($con,$sessionid);

    //$lcrqsts = $lcpndreq + $lcholdreq + $lcrchkreq;
    $lcrqsts = $lcpndreq;

    return $lcrqsts;
}

function lcEntryLive($con)
{
    $lceliveqr = mysqli_query($con, "SELECT x.*, b.`bnkname`, b.`accnum`,  y.`organisation`, z.`supplier_name`, a.`lcrno`, c.`fullname` FROM `fin_lce` x,`fin_lcr` a,`prj_supplier` z,`prj_organisation` y,`fin_bank` b,`mstr_emp` c  WHERE x.`lcrreqnum`=a.`id` and x.`partyid`=z.`id` and x.`orgid`=y.`id` and x.`accnoid`=b.`id` and x.`created_by`= c.`id` and x.`status`='1' AND x.`aprv_status`='0' ORDER BY x.`id` DESC");
    $ttl_lcentlv = mysqli_num_rows($lceliveqr);

    return $ttl_lcentlv;
}
//-Lc discount start -06-08-2024
function lc_discounting_pending($con)
{
    $menulink_url = 'finance/LC_Processing/lc_discount/lc_discunt_list_apvl.php';
    $menuid = getMenuById($con, $menulink_url); // provide menu id

    $maintable = 'fin_lc_discunt'; //- main table name
    $main_tbl_apvlstatus = 'aproval_status'; //- main table approval status 
    $main_tbl_stage = 'stage_no'; //- main table stage no 
    $sub_prjvar = ''; //-main table subproject name
    $created_by = "created_by"; //- main table created by 
    $histrytable = "fin_lc_discunt_history"; //- history table 
    $typefield = ''; //- If we retrieve any type of data from the table, then we can use it. 
    $typevalue = '';
    $pend_cunt = 0;
    $pending_count = gettotal_pendingcount($con, $maintable, $main_tbl_apvlstatus, $main_tbl_stage, $menuid, $sub_prjvar, $created_by, $histrytable, $typefield, $typevalue);
    if ($pending_count[0] > 0) {
        $pend_cunt = $pending_count[0];
    } else {
        $pend_cunt = 0;
    }
    return $pend_cunt;
}
function lc_discounting_hold($con)
{
    $sessionid = $_SESSION['ERP_SESS_ID'];
    $query1 = "SELECT `id` FROM `fin_lc_discunt` WHERE `status`='1' AND `created_by`='$sessionid' AND aproval_status='4' ";

    $statement1 = mysqli_query($con, $query1);
    $holdcount = mysqli_num_rows($statement1);
    return $holdcount;
}
function lc_discunting($con)
{
    $all_cunt = lc_discounting_pending($con) + lc_discounting_hold($con);
    return $all_cunt;
}
//-----lc discount end
function totalLcProcessing($con, $adttn, $sessionid, $myhold)
{
    $lcreqs = totalLcReq($con, $adttn, $sessionid, $myhold);
    $lcents = lcEntryLive($con);
    $total_lc_discunting = lc_discunting($con);

    $lcproc = $lcreqs + $lcents + $total_lc_discunting;

    return $lcproc;
}

function finRequests($con, $sessionid, $adtn, $pndngassign_status, $recheckid, $adttn, $myhold)
{
    $payreqs = totalPayReq($con, $sessionid);
    $paymentholdreqs = totalholdReq($con, $sessionid);
    $paymentassign = totalassignReq($con, $sessionid);
    // $chqprocs = totalChqProcessing($con,$adtn,$sessionid,$pndngassign_status,$recheckid);
    // $lcprocs = totalLcProcessing($con,$sessionid);
    $work_cap_pending = work_cap_pending($con, $sessionid);
    $totalAdjPend = totalAdjPend($con, $sessionid);
    $totalVendInvcnt = totalVendInvcnt($con, $sessionid); //sreedhar panigrahi
    $TransportInvCount = TransportInvCount($con, $sessionid); //sreedhar panigrahi
    $AdjustmentInvCount = AdjustmentInvCount($con, $sessionid); //sreedhar panigrahi
    $pnd_dn_cnt = pnd_dn_cnt($con, $sessionid);
    $pnd_cn_cnt = pnd_cn_cnt($con, $sessionid);
    $totalsecurity = totalsecurity($con, $sessionid); //gayatri
    $pfrreport = pfr_Tot_Count($con, $sessionid); // Sreedhar Panigrahi 
    
    // $supinvreport = supinvtotalpending($con, $sessionid); // Sreedhar Panigrahi 
    // $shsupSplrInvTot = shsupSplrInvTot($con, $sessionid); // Sreedhar Panigrahi
    $SupInv_ShsupSuplrInvTot = SupInv_ShsupSuplrInvTot($con, $sessionid);
    
    $termloan_pending = pendingTermLoan($con, $sessionid); //Amit
    $addoptr_pending = pendingAddOptr($con, $sessionid); // Amit
    $optrrate_pending = pendingOptrRate($con, $sessionid); //Amit
    $limit_sanc_pending = limit_sanc_pending($con, $sessionid); //Added by banita
    $charity = charity($con, $sessionid); //Added by Subhankar
    $fooding = fooding($con, $sessionid); //Added by gayatri
    $creditlimit = creditlimitcount($con, $sessionid); //Sreedhar Panigrahi
    $bankingapproval = bankingapproval($con, $sessionid);
    $totalGroupCount = TotalGroupCount($con, $sessionid);
    $newOperator = newoperatorPending($con, $sessionid); //Sreedhar Panigrahi 
    $Bnk_excel_upload_pending = Bnk_excel_upload_pending($con, $sessionid);
    $RXIL = totalrxildtls($con, $sessionid);
    $allfinaprvls = $SupInv_ShsupSuplrInvTot + $AdjustmentInvCount + $totalVendInvcnt + $TransportInvCount + $payreqs + $work_cap_pending + $totalAdjPend + $totalVendInvPend + $totalVendInvRechkReq + $pnd_dn_cnt + $pnd_cn_cnt + $termloan_pending + $addoptr_pending + $optrrate_pending + $limit_sanc_pending + $totalsecurity + $paymentholdreqs + $paymentassign + $charity + $fooding  + $pfrreport + $creditlimit + $bankingapproval + $totalGroupCount + $newOperator + $Bnk_excel_upload_pending + $RXIL;

    return $allfinaprvls;
}
//Sreedhar Code 
function creditlimitcount($con, $sessionid)
{ //Sreedhar Panigrahi
    $jobcrlimitpendcount = jobcrlimitpendcount($con, $sessionid);
    $projCrLim = projCrLimPending($con, $sessionid);
    $suplrCrLimt = suplrCrLimtPendCunt($con, $sessionid);
    $overallcrlimitpendcount = 0;
    $tottal = $projCrLim + $jobcrlimitpendcount + $overallcrlimitpendcount + $suplrCrLimt;
    return $tottal;
}
function jobcrlimitpendcount($con, $sessionid)
{
    $url = "finance/CreditLimit/vw_credit_limit_req.php";
    $menuid = getMenuById($con, $url);
    $table = 'prj_credit_lmt_vndr';  // main table
    $field = 'status'; // main table approval status filed name
    $field2 = 'stage'; // main table curent approval status filed name
    $crt_empid = 'created_by';  // creator employee id   // not necessarily
    $historytable = 'prj_credit_lmt_vndr_approve';  // history table name 
    $typefield = "credit_type";
    $typevalue = "Joborder";
    $ld = gettotal_pendingcount($con, $table, $field, $field2, $menuid, '', $crt_empid, $historytable, $typefield, $typevalue);
    return $ld[0];
}
function totalVendInvcnt($con, $sessionid)
{
    $totalVendInvPend = totalVendInvPend($con, $sessionid);
    $totalVendInvRechkReq = totalVendInvRechkReq($con, $sessionid);
    $totalres = $totalVendInvPend + $totalVendInvRechkReq;
    return $totalres;
}
function totalVendInvRechkReq($con, $sessionid)
{
    $expqry = mysqli_query($con, "SELECT COUNT(a.id) AS cnt FROM fin_voucher a WHERE a.status='3' AND a.empcode=$sessionid");
    $fetch = mysqli_fetch_object($expqry);
    $cnt = $fetch->cnt;
    return $cnt;
}
function totalVendInvPend($con, $sessionid)
{
    $url = "finance/VendorAll/VendorInvApv.php";
    $menuid = getMenuById($con, $url);

    $table = 'fin_voucher';  // main table
    $field = 'status'; // main table approval status filed name
    $field2 = 'stageNo'; // main table curent approval status filed name
    $crt_empid = 'empcode';  // creator employee id   // not necessarily
    $historytable = 'fin_voucher_history';  // history table name 

    $ld = gettotal_pendingcount($con, $table, $field, $field2, $menuid, '', $crt_empid, $historytable);
    return $ld[0];
}
function TransportInvCount($con, $sessionid)
{
    $totalTransInvPend = totalTransInvPend($con, $sessionid);
    $totalTransHold = totalTransHold($con, $sessionid);
    $totalres = $totalTransInvPend + $totalTransHold;
    return $totalres;

}
function totalTransInvPend($con, $sessionid){
    $url = "finance/TransportAll/TransportApvList.php";
    $menuid = getMenuById($con, $url);
    
    $pendingcaount = gettotal_pendingcount($con, 'transport_entry', 'status', 'stageNo', $menuid, 'subproj','empcode', 'transport_actn_history', '', '', 'transport_actn_history', 'trns_id', 'created_by', 'status', 'id','inv_tot_Amt','stageNo');
    $pendingcaount = $pendingcaount[0];
    return $pendingcaount;

}
function totalTransHold($con, $sessionid){
    $Holdck_list = mysqli_query($con, "SELECT COUNT(DISTINCT a.id) AS hold FROM transport_entry a LEFT JOIN transport_actn_history b ON (a.id = b.trns_id AND a.status = b.status AND a.stageNo = b.stageNo) WHERE a.status='4' AND b.created_by = '$sessionid'");
    $resultspf = mysqli_fetch_object($Holdck_list);
    $Holdist = $resultspf->hold;
    return $Holdist;
}
function AdjustmentInvCount($con, $sessionid)
{
    $totalAdjInvPend = totalAdjInvPend($con, $sessionid);
    $totalAdjHold = totalAdjHold($con, $sessionid);
    $totalres = $totalAdjInvPend + $totalAdjHold;
    return $totalres;

}
function totalAdjInvPend($con, $sessionid){
    
    $url = "finance/AdjustmentAll/adjustmentEntList.php";
    $menuid = getMenuById($con, $url);

    $pendingcaount = gettotal_pendingcount($con, 'adjustment_entry', 'status', 'stageNo', $menuid, '', 'empcode', 'adjustment_actn_history', '', '', 'adjustment_actn_history', 'adj_id', 'CreatedBy', 'status', 'id', 'InvAmount', 'stageNo');

    return  $pendingcaount[0];

}
function totalAdjHold($con, $sessionid){
    $Holdck_list = mysqli_query($con, "SELECT COUNT(DISTINCT a.id) AS hold FROM adjustment_entry a LEFT JOIN adjustment_actn_history b ON (a.id = b.adj_id AND a.MapCulmn = b.MapCulmn AND a.status = b.status) WHERE a.status='4' AND b.CreatedBy = '$sessionid'");
    $resultspf = mysqli_fetch_object($Holdck_list);
    $Holdist = $resultspf->hold;
    return $Holdist;
}


function pfr_Tot_Count($con, $sessionid)
{
    $ApprovePendingCount = pfrtotalpending($con, $sessionid);
    $myAssignPendingCount = pfrAssignPenCount($con, $sessionid);
    return ($ApprovePendingCount + $myAssignPendingCount);
}
function pfrAssignPenCount($con, $sessionid)
{
    $sql_my_pfr_assign = mysqli_query($con, "SELECT COUNT(x.id) as totPending FROM fin_all_pay_request a INNER JOIN fin_payment_request_others b ON (a.pay_request_id = b.payreq_id) INNER JOIN pfr x ON (b.id = x.fin_oth_req_id) WHERE a.payreq_status='1' AND b.res_person = '$sessionid' AND (x.apv_status IS NULL OR x.apv_status ='6' OR x.`is_sub` IS NULL)");
    if ($sql_my_pfr_assign) {
        $result = mysqli_fetch_assoc($sql_my_pfr_assign);
        return $result['totPending'];
    } else {
        return 0;
    }
}
function pfrtotalpending($con, $sessionid)
{
    $url = "finance/pfr/pfrapproval.php";
    $menuid = getMenuById($con, $url);
  
    $ld = gettotal_pendingcount($con,'pfr','apv_status','current_aprvl_stage',$menuid,'','res_person','pfr_history','','','pfr_history','pfr_id','created_by','act_status','id','total_amnt');
    return $ld[0];
}

function SupInv_ShsupSuplrInvTot($con,$sessionid){
    $supinvtotalpending = supinvtotalpending($con, $sessionid);
    $shsupSplrInvTot = shsupSplrInvTot($con, $sessionid);
    
    
    return ($supinvtotalpending + $shsupSplrInvTot) ;
}
function supinvtotalpending($con, $sessionid)
{
    $url = "finance/supplierAll/mngsplrinvproc.php";
    $menuid = getMenuById($con, $url);
    $table = 'fin_inv_proc_supplier';  // main table
    $field = 'apv_status'; // main table approval status filed name
    $field2 = 'curent_aprvl_stage'; // main table curent approval status filed name
    $crt_empid = 'created_by';  // creator employee id   // not necessarily
    $historytable = 'fin_inv_proc_supplier_history';  // history table name 

    $ld = gettotal_pendingcount($con, $table, $field, $field2, $menuid, '', $crt_empid, $historytable);
    return $ld[0];
}
function shsupSplrInvTot($con, $sessionid){
    $shortPending = shsupSplrInvPending($con,$sessionid);
    $shortHold = shsupSplrInvHold($con,$sessionid);
    return ($shortPending + $shortHold);
}
function shsupSplrInvPending($con, $sessionid)
{
    $url = "finance/supplierAll/Short_supply_supplier_entrylist.php";
    $menuid = getMenuById($con, $url);
    $table = 'fin_inv_proc_supplier_SHMRN';  // main table
    $field = 'status'; // main table approval status filed name
    $field2 = 'stageNo'; // main table curent approval status filed name
    $crt_empid = 'created_by';  // creator employee id   // not necessarily
    $historytable = 'fin_inv_proc_supplier_history_shmrn';  // history table name 
    $typefield = '';
    $typevalue = '';
    $sub_prjvar = 'sprj_id';
    $dtlsrefidcol = "shmrn_inv_id";
    $dtlsstatuscol = "status";
    $dtlsapprovercol = "created_by";
    $tblid = 'id';
    $amntfield = "totinvoiceAmnt";
    $stageColNmHistory = "stageNo";
    $ld = gettotal_pendingcount($con, $table, $field, $field2, $menuid, $sub_prjvar, $crt_empid, $historytable, $typefield, $typevalue, $historytable, $dtlsrefidcol, $dtlsapprovercol, $dtlsstatuscol, $tblid, $amntfield, $stageColNmHistory);
    return $ld[0];
}
function shsupSplrInvHold($con, $sessionid){
    $sqlquery = mysqli_query($con, "SELECT COUNT(x.id) as count FROM fin_inv_proc_supplier_SHMRN x INNER JOIN fin_inv_proc_supplier_history_shmrn y ON (x.id = y.shmrn_inv_id) where y.created_by = '$sessionid' AND x.status = '4' AND y.status ='4' ");
    $row = mysqli_fetch_assoc($sqlquery);
    $counthld = $row['count'];
    return $counthld;
}


function newoperatorPending($con, $sessionid)
{// Sreedhar code for New operator pending count
    $sql1 = '';
    if ($sessionid == 74) {
        $sql1 = "SELECT count(approvalstatus) as totpending FROM prj_optr_master WHERE approvalstatus='1' AND status='1'";
    } else if ($sessionid == 615) {
        $sql1 = "SELECT count(approvalstatus) as totpending FROM prj_optr_master WHERE approvalstatus='0' AND holdstatus='0' AND status='1'";
    }
    $result1 = mysqli_query($con, $sql1);
    $arrpendingdata = mysqli_fetch_object($result1);
    $pending = $arrpendingdata->totpending;
    if ($pending > 0) {
        return $pending;
    } else return 0;
}
function projCrLimPending($con, $sessionid)
{
    $pending = CrlimitSubprj($con, $sessionid);

    $Holdck_list = mysqli_query($con, "SELECT COUNT(a.id) AS hold FROM project_cr_limit a LEFT JOIN project_cr_limit_history b ON (a.id =b.ref_id) WHERE a. status = '4' AND b.approve_by ='$sessionid' AND b.status ='4'  ");
    $resultspf = mysqli_fetch_object($Holdck_list);
    $Holdist = $resultspf->hold;
    
    $totalcount = $pending + $Holdist ;
    return $totalcount ;
    
}
function CrlimitSubprj($con, $sessionid){
    $url = "finance/CreditLimit/ProjectCrL/projectCrList.php";
    $menuid = getMenuById($con, $url);
    $ld = gettotal_pendingcount($con, 'project_cr_limit', 'status', 'stageNo', $menuid, '', 'created_by', 'project_cr_limit_history', '', '', 'project_cr_limit_history', 'ref_id', 'approve_by', 'status', 'id');
    return $ld[0];
}

// End of Sreedhar funcation for Pending Count


//===Supplier Credit Limit -29-08-2024 by puja start===
function suplrCrLimt_pending($con)
{
    $sessionid = $_SESSION['ERP_SESS_ID'];
    $menulink_url = 'finance/Supplier_CreditLimit/Supplier_Cr_Limit/suplr_overall_apvrlist.php';
    $menuid = getMenuById($con, $menulink_url); // provide menu id
    $maintable ='prj_credit_lmt_suplr'; //- main table name
    $main_tbl_apvlstatus ='approve_status'; //- main table approval status 
    $main_tbl_stage ='stage_no'; //- main table stage no 
    $sub_prjvar =''; //-main table subproject name
    $created_by = "created_by"; //- main table created by 
    $histrytable = "prj_credit_lmt_suplr_approve"; //- history table 
    $typefield="credit_type"; //- If we retrieve any type of data from the table, then we can use it. 
    $typevalue="Overalllimt";
    $dtlstable = 'prj_credit_lmt_suplr_approve';
    $dtlsrefidcol = 'prjm_id';
    $dtlsapprovercol = 'approve_by';
    $dtlsstatuscol = 'status';
    $tblid = 'id';
    $amntfield = '';
    $stageColNmHistory ='apvl_stage';

    $pending_count = gettotal_pendingcount($con, $maintable, $main_tbl_apvlstatus, $main_tbl_stage, $menuid, $sub_prjvar, $created_by, $histrytable, $typefield, $typevalue,$dtlstable, $dtlsrefidcol, $dtlsapprovercol, $dtlsstatuscol, $tblid, $amntfield, $stageColNmHistory);

    if ($pending_count[0] > 0) {
        $pend_cunt = $pending_count[0];
    } else {
        $pend_cunt = 0;
    }
    return $pend_cunt;
}
function suplrCrLimt_hold($con)
{
    $sessionid = $_SESSION['ERP_SESS_ID'];
    $query1 = "SELECT id FROM `prj_credit_lmt_suplr` WHERE `status`='1' AND `credit_type`='Overalllimt' AND `approve_status`='4' AND `approved_by`='$sessionid'";

    $statement1 = mysqli_query($con, $query1);
    $holdcount = mysqli_num_rows($statement1);
    return $holdcount;
}
function suplrCrLimtPendCunt($con)
{
    $all_cunt = suplrCrLimt_pending($con) + suplrCrLimt_hold($con);
    return $all_cunt;
}
//===Supplier Credit Limit -29-08-2024 by puja end===

function totalAdjPend($con, $sessionid)
{
    $sid = $sessionid;
    $empId = array('1'); //kksir
    //$empId = array('584');//prabodha
    $empId1 = array('18');

    if (in_array($sid, $empId)) {
        $expqry = mysqli_query($con, "SELECT COUNT(id) AS cnt from adjustment_entry where status=3");
        $fetch = mysqli_fetch_object($expqry);
        $cnt = $fetch->cnt;
    } else if (in_array($sid, $empId1)) {
        $expqry = mysqli_query($con, "SELECT COUNT(id) AS cnt from adjustment_entry where status=0");
        $fetch = mysqli_fetch_object($expqry);
        $cnt = $fetch->cnt;
    } else {
        $cnt = 0;
    }
    return $cnt;
}

function pnd_dn_cnt($con, $sessionid)
{
    $sid = $sessionid;
    $empId = array('541'); //manoj ojha
    $empId1 = array('18'); //sisir kumar
    if (in_array($sid, $empId)) {
        $expqry = mysqli_query($con, "SELECT COUNT(id) AS cnt FROM debit_notes WHERE status=-1");
    } else if (in_array($sid, $empId1)) {
        $expqry = mysqli_query($con, "SELECT COUNT(id) AS cnt FROM debit_notes WHERE status=2");
    }
    $fetch = mysqli_fetch_object($expqry);
    $cnt = $fetch->cnt;
    return $cnt;
}

function pnd_cn_cnt($con, $sessionid)
{
    $sid = $sessionid;
    $empId = array('43');
    $empId1 = array('18');
    if (in_array($sid, $empId)) {
        $expqry = mysqli_query($con, "SELECT COUNT(id) AS cnt FROM credit_notes WHERE status=-1");
    } else if (in_array($sid, $empId1)) {
        $expqry = mysqli_query($con, "SELECT COUNT(id) AS cnt FROM credit_notes WHERE status=2");
    }
    $fetch = mysqli_fetch_object($expqry);
    $cnt = $fetch->cnt;
    return $cnt;
}
// Grouping Creadted by Chetan 

function TotalGroupCount($con, $sessionid)
{
    $mnghead = mnghead($con, $sessionid);
    $mnggroup = mnggroup($con, $sessionid);
    $mngsubgroup = mngsubgroup($con, $sessionid);
    $mngtype = mngtype($con, $sessionid);
    $mngsubtype = mngsubtype($con, $sessionid);
    $count = $mnghead + $mnggroup + $mngsubgroup + $mngtype + $mngsubtype;
    return $count;
}
// manage head
function mnghead($con, $sessionid)
{
    $url = "finance/grouping/mnghead.php";
    $menuid = getMenuById($con, $url);
    $table = 'fin_grouping_head';
    $field = 'status';
    $field2 = 'stage_no';
    $crt_empid = 'created_by';
    $historytable = 'fin_grouping_head_hstry_dtls';
    $ld = gettotal_pendingcount($con, $table, $field, $field2, $menuid, '', $crt_empid, $historytable);
    return $ld[0];
}
// manage group
function mnggroup($con, $sessionid)
{
    $url = "finance/grouping/mnggroup.php";
    $menuid = getMenuById($con, $url);
    $table = 'fin_grouping_group';
    $field = 'status';
    $field2 = 'stage_no';
    $crt_empid = 'created_by';
    $historytable = 'fin_grouping_group_hstry_dtls';
    $ld = gettotal_pendingcount($con, $table, $field, $field2, $menuid, '', $crt_empid, $historytable);
    return $ld[0];
}
// manage subgroup
function mngsubgroup($con, $sessionid)
{
    $url = "finance/grouping/mngsubgroup.php";
    $menuid = getMenuById($con, $url);
    $table = 'fin_grouping_subgroup';
    $field = 'status';
    $field2 = 'stage_no';
    $crt_empid = 'created_by';
    $historytable = 'fin_grouping_subgroup_hstry_dtls';
    $ld = gettotal_pendingcount($con, $table, $field, $field2, $menuid, '', $crt_empid, $historytable);
    return $ld[0];
}
// Manage type
function mngtype($con, $sessionid)
{
    $url = "finance/grouping/mngtype.php";
    $menuid = getMenuById($con, $url);
    $table = 'fin_grouping_type';
    $field = 'status';
    $field2 = 'stage_no';
    $crt_empid = 'created_by';
    $historytable = 'fin_grouping_type_hstry_dtls';
    $ld = gettotal_pendingcount($con, $table, $field, $field2, $menuid, '', $crt_empid, $historytable);
    return $ld[0];
}
//Manage Sub Type
function mngsubtype($con, $sessionid)
{
    $url = "finance/grouping/mngsubtype.php";
    $menuid = getMenuById($con, $url);
    $table = 'fin_grouping_subtype';
    $field = 'status';
    $field2 = 'stage_no';
    $crt_empid = 'created_by';
    $historytable = 'fin_grouping_subtype_hstry_dtls';
    $ld = gettotal_pendingcount($con, $table, $field, $field2, $menuid, '', $crt_empid, $historytable);
    return $ld[0];
}
// End of Finance Section
//===========Master Bank Account module============================
function ttlpendbnkacc($con,$sessionid) {
    $sessionid = $_SESSION['ERP_SESS_ID'];    

    $url = "master_fin/managebank_details/mngbankaccount.php";
    $menuid = getMenuById($con, $url);

    $result1 = mysqli_query($con, "SELECT x.*, y.lname, z.organisation, m.fullname,b.bankname FROM fin_bank x LEFT JOIN fin_location y ON x.location = y.id LEFT JOIN prj_organisation z ON x.orgname = z.id LEFT JOIN mstr_emp m ON x.created_by = m.id LEFT JOIN fin_bankname b ON x.nickname = b.id WHERE (x.status = '2' OR x.status = '0')");
    $i=1; 
    $pcount = 0;
    while ($fetch = mysqli_fetch_object($result1)){
        $stat = $fetch->status;
        $stage_no = $fetch->stage_no;
        $projectid= '';
        $subprjectid= '';
        $requestamt = '';

        $empid = $fetch->created_by;
        $deptid = getdeptid($con, $empid);
        $employeeid = getapprover($con, $menuid, $stage_no, $stat, $projectid, $subprjectid, $deptid, $requestamt, $empid);
        //$approver_array[] = $employeeid;
        $approver_values = explode(',', $employeeid);
        if (in_array($sessionid, $approver_values)){
            $pcount++;
        }
    }
      return $pcount;
}
// End of Master Section
//===========rent module============================
function rentRequests($con, $sessionid)
{
    $rentreqs = totalrentReq($con, $sessionid);
    $rentdetails = totalrentdetails($con, $sessionid);
    $allrentaprvls = $rentreqs + $rentdetails;
    return $allrentaprvls;
}
function totalrentReq($con, $sessionid)
{
    $empsessionid = $sessionid;
    $maintable = "rent_approval";
    $histrytable = "rent_apprvl_stgs";
    $status = "check_status";
    $stage = "stage_no";
    $created_by = "req_no_rt_by";
    $url = "rent/panel/mng_rent_apprvl.php";
    $menuid = getMenuById($con, $url);
    $emp_id = $sessionid;
    $subprjid = 'sub_prj_id';
    $dtlstable = "rent_apprvl_stgs";
    $dtlsrefidcol = "rent_req_id";
    $dtlsapprovercol = "approved_by";
    $dtlsstatuscol = "check_status";
    $tblid = 'id';
    $amntfield = 'rate';
    $stageColNmHistory = "stage_no";
    $pending_count = gettotal_pendingcount($con, $maintable, $status, $stage, $menuid, $subprjid, $created_by, $histrytable, '', '', $dtlstable, $dtlsrefidcol, $dtlsapprovercol, $dtlsstatuscol, $tblid, $amntfield,$stageColNmHistory);
    if ($pending_count[0] > 0) {
        $pcount = $pending_count[0];
    } else {
        $pcount = 0;
    }
    return $pcount;
}
function totalrentdetails($con, $sessionid)
{

    $url            = "rent/panel/mng_rent_dtls.php";
    $menuid         =  getMenuById($con, $url);
    $table          = 'rent_entry_details';
    $field          = 'ent_status';
    $field2         = 'stage_no';
    $crt_empid      = 'created_by';
    $historytable   = 'rent_details_approval_history';
    $ld             = gettotal_pendingcount($con, $table, $field, $field2, $menuid, '', $crt_empid, $historytable);
    return $ld[0];
}
//end of rent module=============================
//===========Hitomi module by gayatri============================
function hitomiRequests($con, $sessionid)
{
    $hitomiassignedtome = totalhitomiassignedtome($con, $sessionid);
    $hitomiassignedbyme = totalhitomiassignedbyme($con, $sessionid);
    $hitomifinalcomplete = totalhitomifinalcomplete($con, $sessionid);
    $allhitomi = $hitomiassignedtome + $hitomiassignedbyme + $hitomifinalcomplete;
    return $allhitomi;
}
function totalhitomiassignedtome($con, $sessionid)
{
    $empid = $_SESSION['ERP_SESS_ID'];
    $fetch = mysqli_query($con, "SELECT x.hi_id FROM hi_tomi_details x, hi_tomi_resperson_data a WHERE  x.hi_id = a.hir_parentid AND a.hir_respersonid = '$empid' AND x.hi_status IN ('0','4') AND a.hir_status = 0");
    $othrasstomereqs = mysqli_num_rows($fetch);
    return $othrasstomereqs;
}
function totalhitomiassignedbyme($con, $sessionid)
{
    $empid = $_SESSION['ERP_SESS_ID'];
    $qhitom = mysqli_query($con, "SELECT hi_id FROM hi_tomi_details  WHERE  hi_status IN ('0','4') AND hi_raname = '$empid'");
    $othrassbymereqs = mysqli_num_rows($qhitom);
    return $othrassbymereqs;
}
function totalhitomifinalcomplete($con, $sessionid)
{
    $empid = $_SESSION['ERP_SESS_ID'];
    $qhitom = mysqli_query($con, "SELECT hi_id FROM hi_tomi_details  WHERE  hi_status = '2' AND hi_raname = '$empid'");
    $othrfincompreqs = mysqli_num_rows($qhitom);
    return $othrfincompreqs;
}
//end of Hitomi module=============================
//=================expense module===============
function pnd_expbill_cnt($con, $sessionid)
{
    $url          = "expense/panel/billlist.php";
    $menuid       =  getMenuById($con, $url);
    $table        = 'exp_suplr_bill_entry';
    $field        = 'status';
    $field2       = 'stage_no';
    $crt_empid    = 'created_by';
    $historytable = 'exp_suplr_bill_entry_history_table';
    $ld           = gettotal_pendingcount($con, $table, $field, $field2, $menuid, '', $crt_empid, $historytable);
    return $ld[0];
}
function cntTotPenExp($con, $sessionid)
{
    $cntPenExp = totJournalExp($con, $sessionid) + cntPenExPmt($con, $sessionid) + cntHoldExPmt($con, $sessionid) + pnd_expbill_cnt($con, $sessionid) + TotalPaymentReQCount($con, $sessionid);
    return $cntPenExp;
}
function cntTotPenExpPmt($con, $sessionid)
{
    $cntPenExppmt = cntPenExPmt($con, $sessionid) + cntHoldExPmt($con, $sessionid);
    return $cntPenExppmt;
}
// total journal Expeense
function totJournalExp($con, $sessionid)
{
    $cntPenExppmt = cntPendExp($con, $sessionid) + cntRecheckExp($con, $sessionid);
    return $cntPenExppmt;
}
//journal
// function cntPendExp($con, $sessionid)   // This is Commented As this is wrong (Sreedhar #26-10-2024)
// {
//     $cmm_emp = array('536'); //287:pabitraks, 548:dasarathi pradhan
//     $sid = $sessionid;
//     if (in_array($sid, $cmm_emp)) {
//         $adtn = " OR (y.`depthd_status`='1' AND y.`comm_emp_status`='0') ";
//     }
//     $cnt = 0;
//     $jexpqry = mysqli_query($con, "SELECT x.* FROM `exp_journal_entry` x ,`exp_journal_approval` y , `mstr_emp_type` z WHERE x.`employee_name`=z.`emp_id` AND x.`finl_aprvl`='0' AND x.`status`='1' AND z.`status`='1' AND x.`id`= y.`journal_id` AND ( ( y.`pro_co_status`='0' AND $sid=z.`prj_co` AND z.`emp_type`='0') or ( y.`depthd_status`='0' AND y.`pro_co_status`='1' AND $sid=z.`dept_head` AND z.`emp_type`='0' ) or ( y.`depthd_status`='0' AND $sid=z.`dept_head` AND z.`emp_type`='1') " . $adtn . ") ORDER BY x.`id` desc");
//     $cnt = mysqli_num_rows($jexpqry);
//     return $cnt;
    
// }
function cntPendExp($con,$sessionid) {
      $sid=$sessionid;
      if ($sid == '1') {
        $expcnt = 0;
        $result1 = mysqli_query($con, "SELECT x.* FROM exp_journal_entry x, mstr_emp_type z, exp_journal_approval_new y
        WHERE x.employee_name = z.emp_id
            AND x.status = '1'
            AND z.status = '1'
            AND x.id = y.jrnl_id
            AND y.id =( SELECT MAX(id) FROM exp_journal_approval_new WHERE jrnl_id = x.id )
            AND (y.`aprvl_stg` = '9' OR x.finl_aprvl = '9' )");
        $expcnt = mysqli_num_rows($result1);

        $cnt = 0;
        $result = mysqli_query($con, "SELECT x.* FROM `exp_journal_entry` x, `exp_journal_approval` y, `mstr_emp_type` z
        WHERE x.`employee_name` = z.`emp_id`
            AND x.`finl_aprvl` = '9'
            AND x.`status` = '1'
            AND z.`status` = '1'
            AND x.`id` = y.`journal_id`
            AND y.final_apv_status = '0'
            AND y.`comm_emp_status`='1'
        ORDER BY x.`id` desc");
        $cnt = mysqli_num_rows($result);

        $tot = $cnt + $expcnt;
        return $tot;
    } else if ($sid=="740") {
        $expcnt=0;
        $expresult = mysqli_query($con,"SELECT x.`id`, z.id AS zid, z.emp_type, z.prj_co, z.dept_head,y.jrnl_id,y.action,y.aprvl_id,y.aprvl_stg, y.id AS yid FROM exp_journal_entry x , mstr_emp_type z , exp_journal_approval_new y WHERE x.organisation='5' AND x.employee_name=z.emp_id AND x.finl_aprvl='0' AND x.status='1' AND z.status='1' AND x.id= y.jrnl_id AND y.id=(SELECT MAX(id) FROM exp_journal_approval_new WHERE jrnl_id=x.id) AND (( y.aprvl_stg='0' AND z.emp_type='0' AND z.prj_co=$sid) OR ( y.aprvl_stg='1' AND z.emp_type='0' AND z.dept_head=$sid) OR (y.aprvl_stg='0' AND z.emp_type='1' AND z.dept_head=$sid) OR (y.aprvl_stg='1' AND z.emp_type='1' AND z.dept_head=$sid) OR ( y.aprvl_stg='2' AND $sid='740'))");
        $expcnt = mysqli_num_rows($expresult); 
        $cnt=0;
        $cmm_emp = array('740');
        if (in_array($sid, $cmm_emp)) {
          $adtn=" OR (y.depthd_status='1' AND y.comm_emp_status='0') ";
        }
        $jexpqry = mysqli_query($con,"SELECT x.`id` FROM exp_journal_entry x ,exp_journal_approval y , mstr_emp_type z WHERE x.organisation='5' AND  x.employee_name=z.emp_id AND x.finl_aprvl='0' AND x.status='1' AND z.status='1' AND x.id= y.journal_id AND ( ( y.pro_co_status='0' AND $sid=z.prj_co AND z.emp_type='0') or ( y.depthd_status='0' AND y.pro_co_status='1' AND $sid=z.dept_head AND z.emp_type='0' ) or ( y.depthd_status='0' AND $sid=z.dept_head AND z.emp_type='1') ".$adtn.") ORDER BY x.id desc");
        $cnt = mysqli_num_rows($jexpqry); 
        $tot = $cnt+$expcnt;
        return $tot;
      }else{
        $expcnt=0;
        $expresult = mysqli_query($con,"SELECT x.`id`, z.id AS zid, z.emp_type, z.prj_co, z.dept_head,y.jrnl_id,y.action,y.aprvl_id,y.aprvl_stg, y.id AS yid FROM exp_journal_entry x , mstr_emp_type z , exp_journal_approval_new y WHERE x.employee_name=z.emp_id AND x.finl_aprvl='0' AND x.status='1' AND z.status='1' AND x.id= y.jrnl_id AND y.id=(SELECT MAX(id) FROM exp_journal_approval_new WHERE jrnl_id=x.id) AND (( y.aprvl_stg='0' AND z.emp_type='0' AND z.prj_co=$sid) OR ( y.aprvl_stg='1' AND z.emp_type='0' AND z.dept_head=$sid) OR (y.aprvl_stg='0' AND z.emp_type='1' AND z.dept_head=$sid) OR (y.aprvl_stg='1' AND z.emp_type='1' AND z.dept_head=$sid) OR ( x.organisation!='5' AND  y.aprvl_stg='2' AND $sid='536'))");
        $expcnt = mysqli_num_rows($expresult); 
        $cnt=0;
        $cmm_emp = array('536');
        if (in_array($sid, $cmm_emp)) {
          $adtn=" OR ( x.organisation!='5' AND y.depthd_status='1' AND y.comm_emp_status='0') ";
        }
        $jexpqry = mysqli_query($con,"SELECT x.`id` FROM exp_journal_entry x ,exp_journal_approval y , mstr_emp_type z WHERE x.employee_name=z.emp_id AND x.finl_aprvl='0' AND x.status='1' AND z.status='1' AND x.id= y.journal_id AND ( ( y.pro_co_status='0' AND $sid=z.prj_co AND z.emp_type='0') or ( y.depthd_status='0' AND y.pro_co_status='1' AND $sid=z.dept_head AND z.emp_type='0' ) or ( y.depthd_status='0' AND $sid=z.dept_head AND z.emp_type='1') ".$adtn.") ORDER BY x.id desc");
        $cnt = mysqli_num_rows($jexpqry); 
        $tot = $cnt+$expcnt;
        return $tot;
      }
      
    }
function cntRecheckExp($con, $sessionid)
{
    $sid = $sessionid;

    $exppmtqry = mysqli_query($con, "SELECT COUNT(id) AS cnt FROM `exp_journal_entry` WHERE `finl_aprvl`='3' AND `status`='1' AND `entered_by`='$sid'");
    $fetch = mysqli_fetch_object($exppmtqry);
    $cnt = $fetch->cnt;
    return $cnt;
}
function TotalPaymentReQCount($con, $sessionid)
{
    $paymnt_req_by_me = paymnt_req_by_me($con);
    $infra_payment_req = infra_payment_req($con, $sessionid);
    $count = $paymnt_req_by_me + $infra_payment_req;
    return $count;
}

function paymnt_req_by_me($con)
{
    $sessionid = $_SESSION['ERP_SESS_ID'];
    // $maintable = "exp_payment_request";
    // $histrytable = "exp_pyrq_aprvl_rcrd";
    // $status = "is_approve_show";
    // $stage = "stg_count_progrs";
    // $subprojectid = "sub_project_id";
    // $created_by = "created_by";
    // $typefield = "pay_type";
    // $typevalue="Payment";

    $url = "expense/panel/payment_reqst_by_me/payreqbyme.php";
    $menuid = getMenuById($con, $url);
    
    $result1 = mysqli_query($con, "SELECT x.id,x.`is_approve_show`,x.stg_count_progrs,x.project_id,x.prj_org_id,x.sub_project_id,x.`total_amount`,x.created_by FROM `exp_payment_request` x INNER JOIN `mstr_emp` a ON x.`req_for` = a.`id` INNER JOIN `prj_project` b ON x.`project_id` = b.`id` INNER JOIN `prj_subproject` sp ON x.`sub_project_id` = sp.`id` INNER JOIN `prj_organisation` o ON x.`prj_org_id` = o.`id` WHERE (x.is_approve_show = '2' OR x.is_approve_show = '0')  AND o.`organisation` != 'Surya Infrastructure Pvt Ltd' ORDER BY x.`id` DESC");

    $i=1; 
    $pcount = 0;                                                  
    while ($fetch = mysqli_fetch_object($result1)){
        $stat = $fetch->is_approve_show;
        $stage_no = $fetch->stg_count_progrs;
        $projectid= $fetch->project_id;
        $subprjectid= $fetch->sub_project_id;
        $requestamt = $fetch->total_amount;
    
        $empid = $fetch->created_by;
        $deptid = getdeptid($con, $empid);
        $employeeid = getapprover($con, $menuid, $stage_no, $stat, $projectid, $subprjectid, $deptid, $requestamt, $empid);
        //$approver_array[] = $employeeid;
        $approver_values = explode(',', $employeeid);
        if (in_array($sessionid, $approver_values)){
            $pcount++;
        }
    }
    return $pcount;
}

function infra_payment_req($con, $sessionid)
{
    $sessionid = $_SESSION['ERP_SESS_ID'];
    // $maintable = "exp_payment_request";
    // $histrytable = "exp_pyrq_aprvl_rcrd";
    // $status = "is_approve_show";
    // $stage = "stg_count_progrs";
    // $subprojectid = "sub_project_id";
    // $created_by = "created_by";
    // $typefield = "pay_type";
    // $typevalue="Payment";

    $url = "expense/panel/payment_reqst_by_me/infrapayreqbyme.php";
    $menuid = getMenuById($con, $url);
    // $ld = gettotal_pendingcount($con, $maintable, $status, $stage, $menuid, $subprojectid, $created_by, $histrytable, $typefield, $typevalue);

    // 
    $result1 = mysqli_query($con, "SELECT x.id,x.is_approve_show,x.stg_count_progrs,x.project_id,x.prj_org_id,x.sub_project_id,x.total_amount,x.created_by FROM exp_payment_request x INNER JOIN mstr_emp a ON x.req_for = a.id INNER JOIN prj_project b ON x.project_id = b.id INNER JOIN prj_subproject sp ON x.sub_project_id = sp.id INNER JOIN prj_organisation o ON x.prj_org_id = o.id WHERE (x.is_approve_show = '2' OR x.is_approve_show = '0')  AND o.organisation = 'Surya Infrastructure Pvt Ltd' ORDER BY x.id DESC");

    $i=1; 
    $pcount = 0;                                                  
    while ($fetch = mysqli_fetch_object($result1)){
        $stat = $fetch->is_approve_show;
        $stage_no = $fetch->stg_count_progrs;
        $projectid= $fetch->project_id;
        $subprjectid= $fetch->sub_project_id;
        $requestamt = $fetch->total_amount;
    
        $empid = $fetch->created_by;
        $deptid = getdeptid($con, $empid);
        $employeeid = getapprover($con, $menuid, $stage_no, $stat, $projectid, $subprjectid, $deptid, $requestamt, $empid);
        //$approver_array[] = $employeeid;
        $approver_values = explode(',', $employeeid);
        if (in_array($sessionid, $approver_values)){
            $pcount++;
        }
    }
    return $pcount;
}

//payment
function cntPenExPmt($con, $sessionid)
{
    // $cmm_emp = array('72','287','548','385');//72:srimanta, 287:pabitraks, 548:dasarathi pradhan, 385:manishs
    // $cmm_hd = array('18');//18:sisirkumar
    // $fin_emp = array('541');//281:bikashm, 541: manoj ojha
    // $fin_hd = array('13','43');//13:aurobindam, 43:samarendra
    $sid = $sessionid;
    $exppmtqry = mysqli_query($con, "SELECT COUNT(x.id) AS cnt FROM exp_payment_request x,exp_pyrq_payaprv_emp z WHERE x.is_approve_show!='3' AND x.is_approve_show!='4' AND x.is_approve_show!='5' AND x.is_approve_show!='6' AND z.pyrq_amtid=x.amt_range_id AND x.nxt_aprvl_stage=z.pyrq_stage AND z.pyrq_empnm=$sid");
    $fetch = mysqli_fetch_object($exppmtqry);
    $cnt = $fetch->cnt;
    return $cnt;
}
function cntHoldExPmt($con, $sessionid)
{
    $sid = $sessionid;
    $exppmtqry = mysqli_query($con, "SELECT COUNT(x.id) AS cnt FROM exp_payment_request x,exp_pyrq_payaprv_emp z WHERE z.pyrq_amtid=x.amt_range_id AND x.nxt_aprvl_stage=z.pyrq_stage AND z.pyrq_empnm=$sid AND (x.is_approve_show='4' OR x.is_approve_show='5')");
    $fetch = mysqli_fetch_object($exppmtqry);
    $cnt = $fetch->cnt;
    return $cnt;
}
//=================expense module===============


// start collection section

function collection_approver($con, $sessionid)
{
    $all_approver = array();

    $where_fin = "status='1' AND (id='765' OR id='910')";
    $where_com = "status='1' AND (id='584' OR id='910')";
    $where_final = "status='1' AND (id='1' OR id='12')";

    $fin_head = mysqli_query($con, "SELECT * FROM mstr_emp WHERE $where_fin"); // hesr.ref_id = 0 (old employee) hesr.ref_id != 0 (new)

    foreach ($fin_head as $key => $fin_approve) {
        $all_approver['first_approver'][] = $fin_approve['id'];
    }
    // print_r($first_approver);

    $comm_head = mysqli_query($con, "SELECT * FROM mstr_emp WHERE $where_com");

    foreach ($comm_head as $key => $comm_approve) {
        $all_approver['second_approver'][] = $comm_approve['id'];
    }
    // print_r($second_approver);

    $final_apr = mysqli_query($con, "SELECT * FROM mstr_emp WHERE $where_final");
    $third_approver = array();
    foreach ($final_apr as $key => $final_approve) {

        $all_approver['third_approver'][] = $final_approve['id'];
    }

    return $all_approver;
}

function pmnt_assign_approver($con, $sessionid)
{
    $pmnt_assign_appr = array();


    $where_fin = "status='1' AND id='94'";
    $where_com = "status='1' AND id='89'";
    $where_final = "status='1' AND (id='1' OR id='765')";

    $fin_head = mysqli_query($con, "SELECT * FROM mstr_emp WHERE $where_fin"); // hesr.ref_id = 0 (old employee) hesr.ref_id != 0 (new)

    foreach ($fin_head as $key => $fin_approve) {
        $pmnt_assign_appr['first_approver'][] = $fin_approve['id'];
    }
    // print_r($first_approver);

    $comm_head = mysqli_query($con, "SELECT * FROM mstr_emp WHERE $where_com");

    foreach ($comm_head as $key => $comm_approve) {
        $pmnt_assign_appr['second_approver'][] = $comm_approve['id'];
    }
    // print_r($second_approver);

    $final_apr = mysqli_query($con, "SELECT * FROM mstr_emp WHERE $where_final");
    $third_approver = array();
    foreach ($final_apr as $key => $final_approve) {

        $pmnt_assign_appr['third_approver'][] = $final_approve['id'];
    }

    return $pmnt_assign_appr;
}

function bpr_PI_pending($con, $sessionid)
{

    $collec_apprv = collection_approver($con, $sessionid);
    $where_sts = '';


    if (in_array($sessionid, $collec_apprv['first_approver'])) {
        $where_sts .= "WHERE pi_type='0' AND (approve_status='0' OR (approve_status='7' AND inv_no=''))";
    }

    if (in_array($sessionid, $collec_apprv['second_approver'])) {
        if ($where_sts == '') {
            $where_sts .= "WHERE pi_type='0' AND approve_status='1' ";
        } else {
            $where_sts .= "OR approve_status='1' ";
        }
    }

    if (in_array($sessionid, $collec_apprv['third_approver'])) {
        if ($where_sts == '') {
            $where_sts .= "WHERE pi_type='0' AND approve_status='4' ";
        } else {
            $where_sts .= "OR approve_status='4' ";
        }
    }



    if (in_array($sessionid, $collec_apprv['first_approver']) || in_array($sessionid, $collec_apprv['second_approver']) || in_array($sessionid, $collec_apprv['third_approver'])) {

        $get_result = mysqli_query($con, "SELECT id FROM prj_billprint  " . $where_sts . " ORDER BY `id` DESC");
        $get_billtotal = mysqli_num_rows($get_result);
    } else {
        $get_billtotal = 0;
    }
    return $get_billtotal;
}

function bpr_EI_pending($con, $sessionid)
{

    $collec_apprv = collection_approver($con, $sessionid);
    $where_sts = '';

    if (in_array($sessionid, $collec_apprv['first_approver'])) {
        $where_sts .= "WHERE ei_type='0' AND (approve_status='0' OR (approve_status='7' AND EI_inv_no=''))";
    }

    if (in_array($sessionid, $collec_apprv['second_approver'])) {
        if ($where_sts == '') {
            $where_sts .= "WHERE ei_type='0' AND approve_status='1' ";
        } else {
            $where_sts .= "OR approve_status='1' ";
        }
    }

    if (in_array($sessionid, $collec_apprv['third_approver'])) {
        if ($where_sts == '') {
            $where_sts .= "WHERE ei_type='0' AND approve_status='4' ";
        } else {
            $where_sts .= "OR approve_status='4' ";
        }
    }

    if (in_array($sessionid, $collec_apprv['first_approver']) || in_array($sessionid, $collec_apprv['second_approver']) || in_array($sessionid, $collec_apprv['third_approver'])) {

        $get_result = mysqli_query($con, "SELECT id FROM prj_billprint_ei  " . $where_sts . " ORDER BY id DESC");
        $get_billtotal = mysqli_num_rows($get_result);
    } else {
        $get_billtotal = 0;
    }
    return $get_billtotal;
}

function bpr_dir_PI_pending($con, $sessionid)
{

    $collec_apprv = collection_approver($con, $sessionid);
    $where_sts = '';


    if (in_array($sessionid, $collec_apprv['first_approver'])) {
        $where_sts .= "WHERE pi_type!='0' AND (approve_status='0' OR (approve_status='7' AND inv_no=''))";
    }

    if (in_array($sessionid, $collec_apprv['second_approver'])) {
        if ($where_sts == '') {
            $where_sts .= "WHERE pi_type!='0' AND approve_status='1' ";
        } else {
            $where_sts .= "OR approve_status='1' ";
        }
    }

    if (in_array($sessionid, $collec_apprv['third_approver'])) {
        if ($where_sts == '') {
            $where_sts .= "WHERE pi_type!='0' AND approve_status='4' ";
        } else {
            $where_sts .= "OR approve_status='4' ";
        }
    }



    if (in_array($sessionid, $collec_apprv['first_approver']) || in_array($sessionid, $collec_apprv['second_approver']) || in_array($sessionid, $collec_apprv['third_approver'])) {

        $get_result = mysqli_query($con, "SELECT id FROM prj_billprint  " . $where_sts . " ORDER BY `id` DESC");
        $get_billtotal = mysqli_num_rows($get_result);
    } else {
        $get_billtotal = 0;
    }
    return $get_billtotal;
}

function bpr_dir_EI_pending($con, $sessionid)
{

    $collec_apprv = collection_approver($con, $sessionid);
    $where_sts = '';


    if (in_array($sessionid, $collec_apprv['first_approver'])) {
        $where_sts .= "WHERE ei_type!='0' AND (approve_status='0' OR (approve_status='7' AND EI_inv_no IS NULL))";
    }

    if (in_array($sessionid, $collec_apprv['second_approver'])) {
        if ($where_sts == '') {
            $where_sts .= "WHERE ei_type!='0' AND approve_status='1' ";
        } else {
            $where_sts .= "OR approve_status='1' ";
        }
    }

    if (in_array($sessionid, $collec_apprv['third_approver'])) {
        if ($where_sts == '') {
            $where_sts .= "WHERE ei_type!='0' AND approve_status='4' ";
        } else {
            $where_sts .= "OR approve_status='4' ";
        }
    }



    if (in_array($sessionid, $collec_apprv['first_approver']) || in_array($sessionid, $collec_apprv['second_approver']) || in_array($sessionid, $collec_apprv['third_approver'])) {

        $get_result = mysqli_query($con, "SELECT id FROM prj_billprint_ei  " . $where_sts . " ORDER BY `id` DESC");
        $get_billtotal = mysqli_num_rows($get_result);
    } else {
        $get_billtotal = 0;
    }
    return $get_billtotal;
}

function bill_followup_attach_pend($con, $sessionid)
{
    $menuurl = "collection/followup_attachment.php";
    $pending_array = get_pending_followup($con, 1, $menuurl);
    $pending_count = $pending_array[0];
    return $pending_count;
}

function bill_followup_attach_appr($con, $sessionid)
{
    $menuurl = "collection/followup_attachment.php";
    $pending_array = get_pending_followup($con, 1, $menuurl);
    $followup_pend = $pending_array[1];
    return $followup_pend;
}

function mailed_inf_pend($con, $sessionid)
{
    $menuurl = "collection/inv_mail_information.php";
    $pending_array = get_pending_followup($con, 2, $menuurl);
    $pending_count = $pending_array[0];
    return $pending_count;
}

function mailed_inf_appr($con, $sessionid)
{
    $menuurl = "collection/inv_mail_information.php";
    $pending_array = get_pending_followup($con, 2, $menuurl);
    $followup_pend = $pending_array[1];
    return $followup_pend;
}

function get_pending_followup($con, $typ, $menuurl)
{

    if ($typ == 1) {

        $pending_array = array();
        $pending_f_atchmnt = mysqli_query($con, "SELECT x.id,x.tdate,x.location,x.arrival_date,x.next_followup,x.inv_no,y.clear_date,z.status,z.stage_no,z.id as atch_id,z.attachment,y.created_date,z.created_by FROM coll_bill_followup x,coll_bill_followup_clear y,coll_followup_atchmnt z WHERE x.id=y.followup_id AND x.inv_no=y.inv_no AND y.id=z.clr_id AND z.status IN (0,2,4)");

        if ($pending_f_atchmnt->num_rows > 0) {
            $table = "coll_followup_atchmnt";
            $tblid = "id";
            $field = "status";
            $field2 = "stage_no";

            $gettable = 'followup_attch_appr';
            $colfield1 = 'attach_id';
            $colfield2 = "aprvr_id";
            $colfield3 = "approve_status";

            $fetch_f_attach = mysqli_fetch_object($pending_f_atchmnt);

            $menuid = getMenuById($con, $menuurl);
            $total_aprv_stage = getTotalapprovalstage($con, $menuid);
            $created_by = $fetch_f_attach->created_by;
            $creat_by = "created_by";
            $pending_array = gettotal_pendingcount($con, $table, $field, $field2, $menuid, "", $creat_by, $gettable, "", "", $gettable, $colfield1, $colfield2, $colfield3, $tblid, "");
        } else {
            $pending_array = array(0, 0);
        }
        return $pending_array;
    } elseif ($typ == 2) {

        $pending_array = array();
        $pending_f_atchmnt = mysqli_query($con, "SELECT id,on_date,mailed_by,created_by,attachment,mailed_form_id FROM coll_inv_mailed_inf WHERE `status` IN (0,2,4)");

        if ($pending_f_atchmnt->num_rows > 0) {
            $table = "coll_inv_mailed_inf";
            $tblid = "id";
            $field = "status";
            $field2 = "stage_no";

            $gettable = 'inv_copy_mailed_inf_appr';
            $colfield1 = 'inv_copy_inf_id';
            $historytb_apvlid = 'aprvr_id';
            $historytable_apvl_status = 'approve_status';
            $colfield2 = "aprvr_id";
            $colfield3 = "approve_status";

            $fetch_f_attach = mysqli_fetch_object($pending_f_atchmnt);

            $menuid = getMenuById($con, $menuurl);
            $total_aprv_stage = getTotalapprovalstage($con, $menuid);
            $created_by = $fetch_f_attach->created_by;
            $creat_by = "created_by";
            $pending_array = gettotal_pendingcount($con, $table, $field, $field2, $menuid, "", $creat_by, $gettable, "", "", $gettable, $colfield1, $colfield2, $colfield3, $tblid, "");
        } else {
            $pending_array = array(0, 0);
        }
        return $pending_array;
    } else {
        $pending_array = array(0, 0);
    }
}

function bill_print($con, $sessionid)
{
    $bill_print_pi = bpr_PI_pending($con, $sessionid);
    $bill_print_ei = bpr_EI_pending($con, $sessionid);
    $bill_dir_print_pi = bpr_dir_PI_pending($con, $sessionid);
    $bill_dir_print_ei = bpr_dir_EI_pending($con, $sessionid);

    $gettotalpending = $bill_print_pi + $bill_print_ei + $bill_dir_print_pi + $bill_dir_print_ei;

    return  $gettotalpending;
}



function cmc_bill_print_pi($con, $sessionid)
{
    $collec_apprv = collection_approver($con, $sessionid);
    $where_sts = '';
    if (in_array($sessionid, $collec_apprv['first_approver'])) {
        $where_sts .= "WHERE approve_status='0' || (approve_status='7' AND inv_no='') AND bill_type='PI'";
    }
    if (in_array($sessionid, $collec_apprv['second_approver'])) {
        $where_sts .= "WHERE approve_status='1' AND bill_type='PI'";
    }
    if (in_array($sessionid, $collec_apprv['third_approver'])) {
        $where_sts .= "WHERE approve_status='4' AND bill_type='PI'";
    }
    $get_cmcresult = mysqli_query($con, "SELECT * FROM coll_cmc_billprint " . $where_sts . " ORDER BY id DESC");

    $get_cmcbilltotal_pi = mysqli_num_rows($get_cmcresult);

    return $get_cmcbilltotal_pi;
}

function cmc_bill_print_ei($con, $sessionid)
{
    $collec_apprv = collection_approver($con, $sessionid);
    $where_sts = '';
    if (in_array($sessionid, $collec_apprv['first_approver'])) {
        $where_sts .= "WHERE approve_status='0' || (approve_status='7' AND EI_inv_no='')";
    }
    if (in_array($sessionid, $collec_apprv['second_approver'])) {
        $where_sts .= "WHERE approve_status='1' ";
    }
    if (in_array($sessionid, $collec_apprv['third_approver'])) {
        $where_sts .= "WHERE approve_status='4' ";
    }

    $get_cmcresult = mysqli_query($con, "SELECT * FROM coll_cmc_billprint_ei " . $where_sts . "  ORDER BY id DESC");

    $get_cmcbilltotal_ei = mysqli_num_rows($get_cmcresult);

    return $get_cmcbilltotal_ei;
}



function cmc_bill_print($con, $sessionid)
{
    $cmc_bill_print_pi = cmc_bill_print_pi($con, $sessionid);
    $cmc_bill_print_ei = cmc_bill_print_ei($con, $sessionid);
    $gettotalpending = $cmc_bill_print_pi + $cmc_bill_print_ei;

    return  $gettotalpending;
}

function deduction_map_EI_pending($con, $sessionid)
{
    $pmnt_assign_approver = pmnt_assign_approver($con, $sessionid);
    $where_sts = '';
    if (in_array($sessionid, $pmnt_assign_approver['first_approver'])) {
        $where_sts .= " AND PEC.collection_approve='0' AND PEC.coll_appr_sts='1' ";
    }

    if (in_array($sessionid, $pmnt_assign_approver['second_approver'])) {
        $where_sts .= " AND PEC.collection_approve='1' AND PEC.coll_appr_sts='1' ";
    }

    if (in_array($sessionid, $pmnt_assign_approver['third_approver'])) {
        $where_sts .= " AND PEC.collection_approve='4' AND PEC.coll_appr_sts='1' ";
    }

    $paid_client = mysqli_query($con, "SELECT PEC.* 
                        FROM fin_payment_entry_collection AS PEC
                        LEFT JOIN fin_payment_entry AS fin_PE ON fin_PE.id=PEC.payent_id
                        WHERE fin_PE.pay_approval_stat='2' AND PEC.debtor_typ='12' " . $where_sts . "
                        ORDER BY PEC.id DESC");
    $get_paid_client = mysqli_num_rows($paid_client);
    return $get_paid_client;
}

function collectiondpr($con, $sessionid)
{
    $ftchmstrdata = mysqli_query($con, "SELECT y.id as empID, y.fullname as name,z.loc_type FROM hr_employee_service_register x, mstr_emp y,hr_location z WHERE x.ref_id = 0 AND x.emp_name = y.id AND y.status='1' AND x.department_id='8' AND x.location_id=z.id AND z.loc_type='office' UNION (SELECT y.id as empID, x.emp_name as name,z.loc_type FROM hr_employee_service_register x, mstr_emp y,hr_location z WHERE x.ref_id <> 0 AND y.mstr_ref_id = x.ref_id AND y.status='1' AND x.department_id='8' AND x.location_id=z.id AND z.loc_type='office')");
    while ($rows = mysqli_fetch_object($ftchmstrdata)) {
        $get_data[] = $rows->empID;
    }
    if (in_array($sessionid, $get_data)) {
        $result = mysqli_query($con, "SELECT * FROM `coll_dpr` WHERE `by_Approve_ID`='' AND `status`!='2' GROUP BY `dpr_date`,`created_by` ORDER BY `id` DESC");
    }
    $rowcount = mysqli_num_rows($result);
    return $rowcount;
}

function collectiondprprblm($con, $sessionid)
{
    $ftchmstrdata = mysqli_query($con, "SELECT y.id as empID, y.fullname as name,z.loc_type FROM hr_employee_service_register x, mstr_emp y,hr_location z WHERE x.ref_id = 0 AND x.emp_name = y.id AND y.status='1' AND x.department_id='8' AND x.location_id=z.id AND z.loc_type='office' UNION (SELECT y.id as empID, x.emp_name as name,z.loc_type FROM hr_employee_service_register x, mstr_emp y,hr_location z WHERE x.ref_id <> 0 AND y.mstr_ref_id = x.ref_id AND y.status='1' AND x.department_id='8' AND x.location_id=z.id AND z.loc_type='office')");
    while ($rows = mysqli_fetch_object($ftchmstrdata)) {
        $get_data[] = $rows->empID;
    }
    if (in_array($sessionid, $get_data)) {
        $result = mysqli_query($con, "SELECT coll_dpr.*,coll_dpr.id as xid,coll_dpr_problem.*,coll_dpr_prblm_dtls.*,coll_dpr_problem.id as prblmid,coll_dpr_problem.status as sstatus FROM coll_dpr  LEFT JOIN coll_dpr_problem ON coll_dpr.id = coll_dpr_problem.dpr_id LEFT JOIN coll_dpr_prblm_dtls ON coll_dpr.id = coll_dpr_prblm_dtls.dpr_id WHERE `coll_dpr`.`prjproblemss`!='' AND coll_dpr_problem.status='0' GROUP BY coll_dpr.dpr_date, coll_dpr.created_on ORDER BY coll_dpr.dpr_date DESC");
    } elseif ($sessionid) {
        $result = mysqli_query($con, "SELECT * FROM `coll_dpr_problem`  WHERE status='2' AND raised_by='" . $sessionid . "' GROUP BY dpr_id ORDER BY created_on DESC");
    }
    $rowcount = mysqli_num_rows($result);
    return $rowcount;
}

function collectiondprallpending($con, $sessionid)
{
    $sumtotals = collectiondpr($con, $sessionid) + collectiondprprblm($con, $sessionid) + bill_followup_attach_pend($con, $sessionid) + mailed_inf_pend($con, $sessionid);
    return $sumtotals;
}

function colltotalpending($con, $sessionid)
{
    $collec_apprv = collection_approver($con, $sessionid);
    $pmnt_assign_apprv = pmnt_assign_approver($con, $sessionid);

    $bill_print = 0;
    $cmc_bill_print = 0;
    $deduction_map_EI = 0;
    $gettotalpending = 0;
    if (in_array($sessionid, $collec_apprv['first_approver']) || in_array($sessionid, $collec_apprv['second_approver']) ||  in_array($sessionid, $collec_apprv['third_approver'])) {
        $bill_print = bill_print($con, $sessionid);

        $cmc_bill_print = cmc_bill_print($con, $sessionid);

        $deduction_map_EI = deduction_map_EI_pending($con, $sessionid);
    }
    $collectiondpr = collectiondprallpending($con, $sessionid);

    $gettotalpending = $bill_print + $cmc_bill_print + $deduction_map_EI + $collectiondpr + bill_followup_attach_pend($con, $sessionid) + mailed_inf_pend($con, $sessionid);

    return  $gettotalpending;
}

// End of collection Section......

// project section start


function venderassign($con)
{
    $fstapp = array("90");
    $sendapp = array("202", "53", "16");

    $session_id = $_SESSION['ERP_SESS_ID'];

    if (in_array($session_id, $fstapp)) {
        $getvassign = mysqli_query($con, "SELECT x.*, y.`pname`,z.`id` as ord,a.`spname`,b.vendor_name FROM `prj_vendor_assign` x, `prj_order` z, `prj_project` y, `prj_subproject` a,`prj_vendor` b WHERE  z.`id` = x.project_id AND z.`project_name` = y.`id` AND x.`spj_id` = a.`id` AND x.`vendor_id`=b.`id` AND x.first_stage_aprrove='0' AND x.second_stage_aprrove='0'  ORDER BY x.`id` DESC");
        $get_vanass = mysqli_num_rows($getvassign);
        return $get_vanass;
    } else if (in_array($session_id, $sendapp)) {
        $getvassign = mysqli_query($con, "SELECT x.*, y.`pname`,z.`id` as ord,a.`spname`,b.vendor_name FROM `prj_vendor_assign` x, `prj_order` z, `prj_project` y, `prj_subproject` a,`prj_vendor` b WHERE  z.`id` = x.project_id AND z.`project_name` = y.`id` AND x.`spj_id` = a.`id` AND x.`vendor_id`=b.`id` AND x.first_stage_aprrove='1' AND x.second_stage_aprrove='0'   ORDER BY x.`id` DESC");

        $get_vanass = mysqli_num_rows($getvassign);
        return $get_vanass;
    }
}

function bomapproval($con)
{
    $fstapp = array("16", "482");
    $sendapp = array("1");

    $session_id = $_SESSION['ERP_SESS_ID'];

    if (in_array($session_id, $fstapp)) {
        $getboma = mysqli_query($con, "SELECT x.`pname`,a.`spname`,z.`created_on`,z.`id`,z.first_aprv_status,z.second_aprv_status FROM `prj_project` x , `prj_order` y, `prj_bill_material` z, `prj_subproject` a WHERE z.`project_name` = y.`id` AND y.`project_name` = x.`id` AND z.`sub_id` = a.`id` AND z.`status` ='1' AND z.`purchase_status` = '1' AND z.`first_aprv_status` = '0' AND z.`second_aprv_status` = '0' ORDER BY z.`id` DESC");
        $get_bomapp = mysqli_num_rows($getboma);
        return $get_bomapp;
    } else if (in_array($session_id, $sendapp)) {
        $getboma = mysqli_query($con, "SELECT x.`pname`,a.`spname`,z.`created_on`,z.`id`,z.first_aprv_status,z.second_aprv_status FROM `prj_project` x , `prj_order` y, `prj_bill_material` z, `prj_subproject` a WHERE z.`project_name` = y.`id` AND y.`project_name` = x.`id` AND z.`sub_id` = a.`id` AND z.`status` ='1' AND z.`purchase_status` = '1' AND z.`first_aprv_status` = '1' AND z.`second_aprv_status` = '0' ORDER BY z.`id` DESC");

        $get_bomapp = mysqli_num_rows($getboma);
        return $get_bomapp;
    }
}

function job_order($con, $jobapp)
{

    $app_pending= mysqli_query($con, "SELECT x.*, m.fullname, p.ptype, p.pname, pv.vendor_name, d.sub_proj_id, d.bm, GROUP_CONCAT(DISTINCT sp.spname ORDER BY sp.spname SEPARATOR ' , ') AS subprjname,o.`organisation`   FROM prj_joborder_req x LEFT JOIN mstr_emp m ON m.id = x.req_by LEFT JOIN prj_project p ON p.id = x.proj_id LEFT JOIN prj_vendor pv ON pv.id = x.vendor LEFT JOIN prj_joborder_req_dtls d ON d.uniqcode = x.uniqval LEFT JOIN prj_subproject sp ON sp.id = d.sub_proj_id LEFT JOIN `prj_organisation` o ON o.`id` = x.`orgn`   WHERE x.status = '1'  AND x.app_status IN ( '0','2')   GROUP BY x.uniqval  ORDER BY x.`id` DESC");
     $url = "project/panel/job_order_details/all_job_order_list.php?lo_type=pending";
     $menuid = getMenuById($con, $url);
     $pcount = 0;
     while ($fetch = mysqli_fetch_object($app_pending)) {
          $sessionid = $_SESSION['ERP_SESS_ID'];
          $stat = $fetch->app_status;
          $stage_no = $fetch->stage;
          $dt = $fetch->dt;
          $datefomat = getdateformat($con); //D-M-Y
          $dts = date($datefomat, strtotime($dt));
          $table = "prj_project_aprrove";
          $fieldname = "prjo_id";
          $refid = $fetch->id;
          $refcolmn = "app_status";
          $getfield = "stage_remark";
          $empid = $fetch->req_by;
          $deptid = getdeptid($con, $empid);
          $approver_array = array();
          $project_id = $fetch->proj_id;
          $subproj_id = $fetch->sub_proj_id;
          $request_amount ='';
          $hstg_nm = "stage_no";
          $dtlsapprovercol = "approve_by";
          // $employeeid = getapprover($con, $menuid, $stage_no, $stat, $project_id, $subproj_id, $deptid, $request_amount, $empid);
          $employeeid = getapprover($con, $menuid, $stage_no, $stat, $project_id, $subproj_id, $deptid, $request_amount, $empid , $table, $fieldname, $refid, $refcolmn, $hstg_nm,$dtlsapprovercol);
                       
          $approver_array[] = $employeeid;
          $approver_values = explode(',', $approver_array[0]);
           
            if (in_array($sessionid, $approver_values) ) {
                 $pcount++;
            }
     }
    $hold= mysqli_query($con, "SELECT x.id FROM prj_joborder_req x WHERE x.status='1' AND x.`app_status`='4' AND x.approve_by='$sessionid'");
   
    $total_hold = mysqli_num_rows($hold);
    $total_jo_pending=$pcount+$total_hold;
    return $total_jo_pending;
}
function job_orderrecheck($con) {
    $empid = $_SESSION['ERP_SESS_ID'];
    $result1 = mysqli_query($con, "SELECT mstr_emp.id as sessionid, prj_joborder_req.req_by FROM prj_joborder_req JOIN mstr_emp ON prj_joborder_req.req_by = mstr_emp.fullname WHERE (first_stage_approve = '2' OR second_stage_approve = '2') AND mstr_emp.id='$empid'");
        $session_data = mysqli_fetch_object($result1);
        $session_name = $session_data->req_by; 
        if ($empid) {
            $session_name = mysqli_real_escape_string($con, $session_name);
            $result2 = mysqli_query($con, "SELECT * FROM prj_joborder_req
                                           WHERE req_by = '$session_name' 
                                           AND (first_stage_approve = '2' OR second_stage_approve = '2')"); 
            $get_jobcrec = mysqli_num_rows($result2);
            return $get_jobcrec;
        }
    return 0;
}

function job_ordercan($con)
{

    $fstapp = array("18");
    $sendapp = array("1");

    $session_id = $_SESSION['ERP_SESS_ID'];

    if (in_array($session_id, $fstapp)) {
        $result = mysqli_query($con, "select * from prj_joborder_req where first_stage_approve='1' and second_stage_approve='1' and jon!='' and jo_status=0 and  jon_cancel_first_stage='0' and jon_cancel_sec_stage='0' and  raise_reqs!='0'");
        $get_jobc = mysqli_num_rows($result);
        return $get_jobc;
    } else if (in_array($session_id, $sendapp)) {
        $result = mysqli_query($con, "select * from prj_joborder_req where first_stage_approve='1' and second_stage_approve='1' and jon!='' and jo_status=0 and jon_cancel_first_stage='1' and jon_cancel_sec_stage='0' and  raise_reqs!='0'");
        $get_jobc = mysqli_num_rows($result);
        return $get_jobc;
    }
}

function draw($con, $drawapp)
{

    $getjobres = mysqli_query($con, "SELECT * FROM prj_drawing_apv WHERE  status='1' and " . $drawapp . " ORDER BY `id` DESC");
    $get_jobt = mysqli_num_rows($getjobres);
    return $get_jobt;
}

function bms($con)
{
    $fstapp = array("16");
    $sendapp = array("202");

    $session_id = $_SESSION['ERP_SESS_ID'];

    if (in_array($session_id, $fstapp)) {

        $getbms = mysqli_query($con, "SELECT x.*,y.pname,x.id as tid FROM `prj_manpower_tow` x , `prj_project` y WHERE x.project_id = y.id AND y.`ptype` IN ('EPC','Corporate','RESCO') AND x.status='1' AND x.first_stage_aprrove='0' AND x.sec_stage_approve='0' ORDER BY x.`id`");
        $get_bmst = mysqli_num_rows($getbms);

        return $get_bmst;
    } else if (in_array($session_id, $sendapp)) {
        $getbms = mysqli_query($con, "SELECT x.*,y.pname,x.id as tid FROM `prj_manpower_tow` x , `prj_project` y WHERE x.project_id = y.id AND y.`ptype` IN ('EPC','Corporate','RESCO') AND x.status='1' AND x.first_stage_aprrove='1' AND x.sec_stage_approve='0' ORDER BY x.`id`");

        $get_bmst = mysqli_num_rows($getbms);
        return $get_bmst;
    }
}

function localpur($con)
{
    $fstapp = array("90", "615", "624");
    $sendapp = array("1");

    $session_id = $_SESSION['ERP_SESS_ID'];

    if (in_array($session_id, $fstapp)) {

        $getloc = mysqli_query($con, "SELECT x.*,y.fullname,z.pname,c.spname FROM `prj_local_purchase` x, `mstr_emp` y, `prj_project` z,  `prj_order` b, `prj_subproject` c WHERE x.placed_by = y.id AND x.project_name = b.id AND b.project_name = z.id AND x.sp_id = c.id  AND x.`project_type` = 'EPC' AND x.status='1' AND  x.first_stage_aprrove='0' AND x.second_stage_aprrove='0' ORDER BY x.`id`");
        $getlocp = mysqli_num_rows($getloc);

        return $getlocp;
    } else if (in_array($session_id, $sendapp)) {
        $getloc = mysqli_query($con, "SELECT x.*,y.fullname,z.pname,c.spname FROM `prj_local_purchase` x, `mstr_emp` y, `prj_project` z,  `prj_order` b, `prj_subproject` c WHERE x.placed_by = y.id AND x.project_name = b.id AND b.project_name = z.id AND x.sp_id = c.id  AND x.`project_type` = 'EPC' AND x.status='1' AND x.first_stage_aprrove='1' AND x.second_stage_aprrove='0' ORDER BY x.`id`");

        $getlocp = mysqli_num_rows($getloc);
        return $getlocp;
    }
}



function subbms($con)
{
    $fstapp = array("16");
    $sendapp = array("202");

    $session_id = $_SESSION['ERP_SESS_ID'];

    if (in_array($session_id, $fstapp)) {
        $getbms = mysqli_query($con, "SELECT x.*,y.pname,x.id as tid FROM `prj_manpower_tow` x , `prj_project` y,prj_sub_bms z  WHERE x.project_id = y.id AND y.`ptype` IN ('EPC','Corporate','RESCO') AND x.status='1'  AND x.project_id = z.project_id AND x.sproject_id = z.sproject_id AND x.first_stage_aprrove='1' AND x.sec_stage_approve='1' AND x.sub_first_stage_aprrove='0' AND x.sub_sec_stage_approve='0' group by  z.sproject_id ORDER BY x.`id`");
        $get_bmst = mysqli_num_rows($getbms);
        return $get_bmst;
    } else if (in_array($session_id, $sendapp)) {
        $getbms = mysqli_query($con, "SELECT x.*,y.pname,x.id as tid FROM `prj_manpower_tow` x , `prj_project` y,prj_sub_bms z  WHERE x.project_id = y.id AND y.`ptype` IN ('EPC','Corporate','RESCO') AND x.status='1'  AND x.project_id = z.project_id AND x.sproject_id = z.sproject_id AND x.first_stage_aprrove='1' AND  x.sec_stage_approve='1' AND x.sub_first_stage_aprrove='1' AND x.sub_sec_stage_approve='0' group by  z.sproject_id ORDER BY x.`id`");
        $get_bmst = mysqli_num_rows($getbms);
        return $get_bmst;
    }
}

//==============EPC Requisition pending and hold start=============
function epc_req_pending($con)
{

    /* $appfirstid=array('226','16');
      $appsecondid=array('82','53');
      $appthirdid=array('1','12');
    if((in_array($session_id,$appfirstid))){
        $approve='0';
    }
    if((in_array($session_id,$appsecondid))){
        $approve='3';
    }
    if((in_array($session_id,$appthirdid))){
        $approve='4';
    }
    if(in_array($session_id,$appfirstid)||in_array($session_id,$appsecondid)||in_array($session_id,$appthirdid)){

    $get_ress = mysqli_query($con,"SELECT x.* FROM `prj_requisition` x, `prj_req_approval` a WHERE x.unique_id = a.unique_id AND a.approve = '$approve' AND x.`project_type` = 'EPC' AND x.status='1'");
    $epsreqtotal = mysqli_num_rows($get_ress);
    return $epsreqtotal;
    }
    else{
      return 0;
    }*/
    $sessionid = $_SESSION['ERP_SESS_ID'];
    $menuurl = "project/panel/Requisition/epc_reqlist_aproval.php";
    $menuid = getMenuById($con, $menuurl);
    $query = "SELECT x.`id`,x.`sp_id`,x.`placed_by`, y.`pname`,z.`spname`, c.`sub_bms`,c.`alias_name`,a.`approve`,y.id as pid,a.`current_stage`,m.`fullname` FROM `prj_requisition` x, `prj_req_approval` a, `prj_project` y, `prj_subproject` z, `prj_order` b, `prj_sub_bms` c, `mstr_emp` m WHERE x.`unique_id` = a.`unique_id` AND x.`project_name` = b.`id` AND x.`sub_work` = c.`id` AND b.`project_name` = y.`id` AND x.`sp_id` = z.`id` AND x.placed_by = m.id AND x.`project_type` = 'EPC' AND a.`approve` IN ('0','2') ORDER BY x.`id` DESC";
    $result = mysqli_query($con, $query);
    $cntapprvrs = 0;
    while ($fetchp = mysqli_fetch_object($result)) {
        $approve = $fetchp->approve;
        $placed_by = $fetchp->placed_by;
        $deptid = getdeptid($con, $placed_by); //-department id 
        $histrytable = "prj_req_aprrove";
        $history_fornid = "prjm_id";
        $maintbl_id = $fetchp->id; // - main table id
        $histry_apvlid = "approve_by"; //= history table id apprval id 
        $histry_act_status = 'status'; //= history table status column name
        $approver =  checkbutton($con, $menuid, $fetchp->current_stage, $approve, $fetchp->pid, $fetchp->sp_id, $deptid, "", $histrytable, $history_fornid, $maintbl_id, $histry_apvlid, $histry_act_status, $placed_by);
        $approvers_array = explode(",", $approver);
        //$cntapprvrs = count($approvers_array);
        if (in_array($sessionid, $approvers_array)) {
            //$cntapprvrs += count($approvers_array);
            $cntapprvrs++;
        }
    }
    return $cntapprvrs;
}
function epc_req_hold($con)
{
    $sessionid = $_SESSION['ERP_SESS_ID'];
    $query1 = "SELECT x.`id` FROM `prj_requisition` x, `prj_req_approval` a, `prj_project` y, `prj_subproject` z, `prj_order` b, `prj_sub_bms` c WHERE x.`unique_id` = a.`unique_id` AND x.`project_name` = b.`id` AND x.`sub_work` = c.`id` AND b.`project_name` = y.`id` AND x.`sp_id` = z.`id` AND x.`project_type` = 'EPC' AND a.`approve` IN ('4')  AND a.`approved_by`='$sessionid' ORDER BY x.`id` DESC";

    $statement1 = mysqli_query($con, $query1);
    $holdcount = mysqli_num_rows($statement1);
    return $holdcount;
}
function epcReq_pendHold_cunt($con)
{
    $all_cunt = epc_req_pending($con) + epc_req_hold($con);
    return $all_cunt;
}
//==============EPC Requisition pending and hold end=============
//==============Office Requisition pending and hold start=============
function office_req_pending($con)
{
    /*$session_id = $_SESSION['ERP_SESS_ID'];
    $offID = array("1","2","215","216","219","203","90","16","226","83","74");
    if(in_array($session_id, $offID)){
    $get_reso = mysqli_query($con,"SELECT x.* FROM `prj_requisition` x, `prj_req_approval` a WHERE x.unique_id = a.unique_id AND a.approve = '0' AND x.`project_type` = 'Office' AND x.status='1'");
    $ofcreqtotal = mysqli_num_rows($get_reso);
    return $ofcreqtotal;
    }
    else{
      return 0;
    }*/
    //--------
    $sessionid = $_SESSION['ERP_SESS_ID'];
    $menuurl = "project/panel/Requisition/ofc_req_approve.php"; //- office requisition list page
    $menuid = getMenuById($con, $menuurl);
    $query = "SELECT x.`unique_id`,x.`reqno`,x.`req_date`,x.`id` as req_id, y.`pname`,z.`spname`, c.`sub_bms`,a.`approve`,y.id as pid,a.`current_stage`,x.`sp_id`,x.`created_on`,x.placed_by FROM `prj_requisition` x, `prj_req_approval` a, `prj_project` y, `prj_subproject` z, `prj_sub_bms` c WHERE x.`unique_id` = a.`unique_id` AND x.`sub_work` = c.`id` AND x.`project_name` = y.`id` AND x.`sp_id` = z.`id` AND a.`approve` IN ('0','2') AND x.`project_type` = 'Office' ORDER BY x.`created_on` DESC";
    $result = mysqli_query($con, $query);
    $cntapprvrs = 0;
    while ($fetchp = mysqli_fetch_object($result)) {
        $approve = $fetchp->approve;
        $placed_by = $fetchp->placed_by;
        $deptid = getdeptid($con, $placed_by); //-department id 
        $histrytable = "prj_req_aprrove";
        $history_fornid = "prjm_id";
        $maintbl_id = $fetchp->req_id; // - main table id
        $histry_apvlid = "approve_by"; //= history table id apprval id 
        $histry_act_status = 'status'; //= history table status column name
        $approver =  checkbutton($con, $menuid, $fetchp->current_stage, $approve, $fetchp->pid, $fetchp->sp_id, $deptid, "", $histrytable, $history_fornid, $maintbl_id, $histry_apvlid, $histry_act_status, $placed_by);
        $approvers_array = explode(",", $approver);

        //if (in_array($sessionid, $approvers_array) && ($approve == 0 || $approve == 2)) {
        if (in_array($sessionid, $approvers_array)) {
            $cntapprvrs++;
        }
    }
    return $cntapprvrs;
}
function office_req_hold($con)
{
    $sessionid = $_SESSION['ERP_SESS_ID'];
    $query1 = "SELECT x.`id` FROM `prj_requisition` x, `prj_req_approval` a, `prj_project` y, `prj_subproject` z, `prj_sub_bms` c WHERE x.`unique_id` = a.`unique_id` AND x.`sub_work` = c.`id` AND x.`project_name` = y.`id` AND x.`sp_id` = z.`id` AND x.`project_type` = 'Office' AND a.`approve` IN ('4')  AND a.`approved_by`='$sessionid' ORDER BY x.`created_on` DESC";

    $statement1 = mysqli_query($con, $query1);
    $holdcount = mysqli_num_rows($statement1);
    return $holdcount;
}
function office_pendHold_cunt($con)
{
    $all_cunt = office_req_pending($con) + office_req_hold($con);
    return $all_cunt;
}
//==============Office Requisition pending and hold end=============
function proc($con)
{
    $sumtotal = epcReq_pendHold_cunt($con) + office_pendHold_cunt($con);
    return $sumtotal;
}
//==========Order Receipt start 01-06-2024 ==========
/*function order($con){
  $fstapp = array("90");
  $sendapp = array("202","53","16");

  $session_id = $_SESSION['ERP_SESS_ID'];

  if(in_array($session_id, $fstapp)){
    $getord = mysqli_query($con,"SELECT * FROM prj_order WHERE  status='1' and  first_stage_aprrove='0'and sec_stage_approve='0' ORDER BY `id` DESC");
    $get_order = mysqli_num_rows($getord);
    return $get_order;
  }
  else if(in_array($session_id, $sendapp)){
    $getord = mysqli_query($con,"SELECT * FROM prj_order WHERE  status='1' and  first_stage_aprrove='1'and sec_stage_approve='0' ORDER BY `id` DESC ");
    $get_order = mysqli_num_rows($getord);
    return $get_order;
 }

}*/
function order_Receipt_pending($con)
{

    $sessionid = $_SESSION['ERP_SESS_ID'];
    $menuurl = "project/panel/orderReceipt/view_orders.php"; //- Order Receipt list page
    $menuid = getMenuById($con, $menuurl);
    $sql_fetch = mysqli_query($con, "SELECT x.id, x.project_name, x.client_name,x.`apprv_stage`,x.approve_status,x.created_by,x.close_date, y.sp_name, p.pname,s.spname FROM `prj_order` x 
        INNER JOIN `prj_order_details` y ON x.`unique_id` = y.`unique_id` 
        LEFT JOIN `prj_project` p ON x.`project_name` = p.`id` 
        INNER JOIN `prj_subproject` s ON y.`sp_name` = s.`id`
        WHERE x.status ='1' AND x.`approve_status` IN ('0','2') ");
    $pending_cunt = 0;
    while ($fetch = mysqli_fetch_object($sql_fetch)) {
        $project_id = $fetch->project_name;
        $subprj_id = $fetch->sp_name;
        $main_id = $fetch->id;
        $created_by = $fetch->created_by;
        $status = $fetch->approve_status;
        $stage_no = $fetch->apprv_stage;
        $deptid = getdeptid($con, $created_by);
        $histrytable = "prj_orderdetail_aprrove";
        $history_fornid = "prod_id";
        $histry_apvlid = "approve_by"; //= history table id apprval id 
        $histry_act_status = 'approve_status'; //= history table status column name
        $histry_remrk = "remark"; //history table

        $approver =  checkbutton($con, $menuid, $stage_no, $status, $project_id, $subprj_id, $deptid, "", $histrytable, $history_fornid, $main_id, $histry_apvlid, $histry_act_status, $created_by);

        $approvers_array = explode(",", $approver);
        //print_r($approvers_array);
        //$cntapprvrs = count($approvers_array);

        if (in_array($sessionid, $approvers_array)) {
            $pending_cunt++;
        }
    }
    return $pending_cunt;
}
function order_Receipt_hold($con)
{
    $sessionid = $_SESSION['ERP_SESS_ID'];
    $query1 = "SELECT x.id FROM `prj_order` x 
                INNER JOIN `prj_order_details` y ON x.`unique_id` = y.`unique_id` 
                LEFT JOIN `prj_project` p ON x.`project_name` = p.`id` 
                INNER JOIN `prj_subproject` s ON y.`sp_name` = s.`id` 
                LEFT JOIN `fin_customers` f ON (x.`client_name`=f.`id` OR x.`client_name`=f.`companynm`) 
                WHERE x.status ='1' AND x.`approve_status`='4' AND x.`approv_by`='$sessionid'";

    $statement1 = mysqli_query($con, $query1);
    $holdcount = mysqli_num_rows($statement1);
    return $holdcount;
}
function order($con)
{
    $all_cunt = order_Receipt_pending($con) + order_Receipt_hold($con);
    return $all_cunt;
}
//==========Order Receipt end 01-06-2024 ==========
///===ORDER RECEIPT UPDATE start======
function orderRrecipt_pending($con)
{
    $sessionid = $_SESSION['ERP_SESS_ID'];
    $menuurl = 'project/panel/mange_orderRececipt/pending_orderRecipt_updt.php';
    $menuid = getMenuById($con, $menuurl);

    $query = "SELECT t.* FROM ( 
            (SELECT x.prj_order_id AS id, x.prj_id, x.client_id, x.subprj_id, p.pname, f.companynm,s.spname FROM `prj_order_update_dtls` x 
            LEFT JOIN `prj_project` p ON x.`prj_id` = p.`id` 
            INNER JOIN `prj_subproject` s ON x.`subprj_id` = s.`id` 
            LEFT JOIN `fin_customers` f ON x.`client_id`=f.`id` 
            WHERE x.status ='1' AND x.`approval_status` IN ('0','2')
            )
            UNION
            (SELECT x.prj_order_id AS id, x.prj_id, x.client_id, x.subprj_id, p.pname, f.companynm,s.spname FROM `prj_order_update_dtls_replecement` x 
            LEFT JOIN `prj_project` p ON x.`prj_id` = p.`id` 
            INNER JOIN `prj_subproject` s ON x.`subprj_id` = s.`id` 
            LEFT JOIN `fin_customers` f ON x.`client_id`=f.`id` 
            WHERE x.status ='1' AND x.`approval_status` IN ('0','2') 
            )
        ) AS t 
        ORDER BY t.`id` desc";
    $statement = mysqli_query($con, $query);
    $cntapprvrs = 0;
    while ($fetch = $statement->fetch_object()) {
        $main_id = $fetch->id;
        $project_id = $fetch->prj_id;
        $sub_project_id = $fetch->subprj_id;

        //- status with 
        $histrytable = "prj_order_updatedtls_apvl_histry"; //- history table 
        $history_fornid = "prj_order_id"; //- history table foreign id 
        //$maintbl_id = $main_id; // - main table id
        $histry_apvlid = "apvl_id"; //= history table approval by id
        $histry_act_status = 'approve_status'; //= history table where approval status store
        $histry_remrk = "remark"; //history table 

        $get_pend1 = mysqli_query($con, "SELECT COUNT(id) AS total_records FROM `prj_order_update_dtls` WHERE `prj_order_id`='$main_id' AND `approval_status` NOT IN('1', '6') ");
        $row = mysqli_fetch_object($get_pend1);
        $total_records = $row->total_records;

        if ($total_records > 0) {
            // Data exists in the second table
            $get_pend2 = mysqli_query($con, "SELECT approval_status, stage_no, created_by FROM `prj_order_update_dtls` WHERE `prj_order_id`='$main_id' ORDER BY id DESC LIMIT 1 ");
            $ftch_pend = mysqli_fetch_object($get_pend2);
            $approval_status = $ftch_pend->approval_status;
            $stage_no = $ftch_pend->stage_no;
            $created_by = $ftch_pend->created_by;
            $deptid = getdeptid($con, $created_by); //- department id 
        } else {
            //- third table data check 
            $get_pend1 = mysqli_query($con, "SELECT COUNT(id) AS total_records FROM `prj_order_update_dtls_replecement` WHERE `prj_order_id`='$main_id' AND approval_status!='1' ");
            $row = mysqli_fetch_object($get_pend1);
            $total_records = $row->total_records;
            if ($total_records > 0) {
                // Data exists in the second table
                $get_pend2 = mysqli_query($con, "SELECT approval_status, stage_no, created_by FROM `prj_order_update_dtls_replecement` WHERE `prj_order_id`='$main_id' AND approval_status!='6' ORDER BY id DESC LIMIT 1 ");
                $ftch_pend = mysqli_fetch_object($get_pend2);
                $approval_status = $ftch_pend->approval_status;
                $stage_no = $ftch_pend->stage_no;
                $created_by = $ftch_pend->created_by;
                $deptid = getdeptid($con, $created_by); //- department id 
            }
        }
        $approver =  checkbutton($con, $menuid, $stage_no, $approval_status, $project_id, $sub_project_id, $deptid, "", $histrytable, $history_fornid, $main_id, $histry_apvlid, $histry_act_status, $created_by);

        $approvers_array = explode(",", $approver);
        if (in_array($sessionid, $approvers_array) && ($approval_status == 0 || $approval_status == 2)) {
            $cntapprvrs++;
        }
    }
    return $cntapprvrs;
}

function orderRrecipt_hold($con)
{
    $sessionid = $_SESSION['ERP_SESS_ID'];
    $query1 = "SELECT t.* FROM ( 
            (SELECT x.prj_order_id AS id, x.prj_id, x.client_id, x.subprj_id, p.pname, f.companynm,s.spname FROM `prj_order_update_dtls` x 
            LEFT JOIN `prj_project` p ON x.`prj_id` = p.`id` 
            INNER JOIN `prj_subproject` s ON x.`subprj_id` = s.`id` 
            LEFT JOIN `fin_customers` f ON x.`client_id`=f.`id` 
            WHERE x.status ='1' AND x.`approval_status`='4' AND x.`approve_by`='$sessionid' 
            )
            UNION
            (SELECT x.prj_order_id AS id, x.prj_id, x.client_id, x.subprj_id, p.pname, f.companynm,s.spname FROM `prj_order_update_dtls_replecement` x 
            LEFT JOIN `prj_project` p ON x.`prj_id` = p.`id` 
            INNER JOIN `prj_subproject` s ON x.`subprj_id` = s.`id` 
            LEFT JOIN `fin_customers` f ON x.`client_id`=f.`id` 
            WHERE x.status ='1' AND x.`approval_status`='4' AND x.`approve_by`='$sessionid'  
            )
        ) AS t 
        ORDER BY t.`id` DESC";

    $statement1 = mysqli_query($con, $query1);
    $holdcount = mysqli_num_rows($statement1);
    return $holdcount;
}
function orderRreciptUpdate($con)
{
    $all_cunt = orderRrecipt_pending($con) + orderRrecipt_hold($con);
    return $all_cunt;
}
///===ORDER RECEIPT UPDATE end======

function vendr($con)
{

    
     $app_pending= mysqli_query($con, "SELECT x.*, y.`pname`, a.sp_id, z.`spname`, x.`unique_id` AS unq, m.fullname FROM `prj_rate_rqst_prjct` x JOIN `prj_project` y ON x.`prj_id` = y.`id` JOIN `prj_rate_rqst_sp` a ON x.`unique_id` = a.`unique_id` JOIN `prj_subproject` z ON a.`sp_id` = z.`id` JOIN `mstr_emp` m ON m.`id` = x.`created_by` WHERE x.`status` = '1' AND x.`app_status` IN ( '0','2') ");

    $url = "project/panel/vender_rate_rqst/all_vender_request_list.php?lo_type=pending";
    $menuid = getMenuById($con, $url);
    $pcount = 0;
     while ($fetch = mysqli_fetch_object($app_pending)) {
        //for data fetching...
          $sessionid = $_SESSION['ERP_SESS_ID'];
          $stat = $fetch->app_status;
          $stage_no = $fetch->stage;
          $dt = $fetch->dt;
          $datefomat = getdateformat($con); //D-M-Y
          $dts = date($datefomat, strtotime($dt));
          $table = "prj_raterqst_approve";
          $fieldname = "prjm_id";
          $refid = $fetch->id;
          $refcolmn = "app_status";
          $getfield = "stage_remark";
          $empid = $fetch->created_by;
          $deptid = getdeptid($con, $empid);
          $approver_array = array();
          $project_id = $fetch->prj_id;
          $subproj_id = $fetch->sp_id;
          $request_amount ='';
          $hstg_nm = "stage_no";
          $dtlsapprovercol = "approve_by";

          $employeeid = getapprover($con, $menuid, $stage_no, $stat, $project_id, $subproj_id, $deptid, $request_amount, $empid , $table, $fieldname, $refid, $refcolmn, $hstg_nm,$dtlsapprovercol);
                       
          $approver_array[] = $employeeid;
          $approver_values = explode(',', $approver_array[0]);
           
            if (in_array($sessionid, $approver_values) ) {
                 $pcount++;
            }
     }
    $hold = mysqli_query($con, "SELECT x.id FROM `prj_rate_rqst_prjct` x JOIN `prj_project` y ON x.`prj_id` = y.`id` JOIN `prj_rate_rqst_sp` a ON x.`unique_id` = a.`unique_id` JOIN `prj_subproject` z ON a.`sp_id` = z.`id` WHERE x.`status` = '1' AND x.`app_status`='4' AND x.approve_by='$sessionid'");
    $tot_hold = mysqli_num_rows($hold);

    return $pcount + $tot_hold;
    
    
}

function adtnlvendr($con)
{
 $sessionid = $_SESSION['ERP_SESS_ID'];
    $menulink_url = 'project/panel/adtnl_vndr_rqst/approval_vndr_rate_list.php';
    $menuid = getMenuById($con, $menulink_url); // provide menu id
      $table ='prj_adtnl_rate_rqst'; //- main table name
                                $tblid ='id'; //- main table id Column
                                $field ='approve'; //- main table approval status 
                                $field2 ='apprv_stage'; //- main table stage no 
                                $crt_empid = "created_by"; //- main table created by 
                                $historytable = "prj_adtnlraterqst_approve"; //- history table 
                                $dtlsrefidcol = "prjm_id"; //- history table parent id
                                $dtlsapprovercol = "approve_by"; //- history table approval id
                                $dtlsstatuscol = "status"; //- history table aproval status
                                $stageColNmHistory = "apvl_stage"; //- history table stage no
                                $typefield=''; //- If we retrieve any type of data from the table, then we can use it. 
                                $typevalue='';
                                $amntfield ='';
                                 $sub_prjvar ='subprj_id';
                                 $pending_count = gettotal_pendingcount($con, $table,$field,$field2,$menuid,$sub_prjvar,$crt_empid,$historytable, $typefield, $typevalue, $historytable, $dtlsrefidcol, $dtlsapprovercol,$dtlsstatuscol,$tblid,$amntfield,$stageColNmHistory);

                                if ($pending_count[0] > 0) {
                                    $pend_cunt = $pending_count[0];
                                } else {
                                    $pend_cunt = 0;
                                }
    return $pend_cunt; // Add this return statement
}
function rglrvendr($con)
{

    $fstapp = array("90");
    $sendapp = array("16");

    $session_id = $_SESSION['ERP_SESS_ID'];

    if (in_array($session_id, $fstapp)) {
        $getvend = mysqli_query($con, "SELECT * FROM `prj_rate_rqst_regular` WHERE `stg1_approve` = '0' AND `stg2_approve` = '0'AND `status` = '1' ORDER BY `id` DESC");
        $getvendt = mysqli_num_rows($getvend);
        return $getvendt;
    } else if (in_array($session_id, $sendapp)) {
        $getvend = mysqli_query($con, "SELECT *  FROM `prj_rate_rqst_regular` WHERE `stg1_approve` = '1' AND `stg2_approve` = '0'AND `status` = '1' ORDER BY `id` DESC");
        $getvendt = mysqli_num_rows($getvend);
        return $getvendt;
    }
}
function vendor($con)
{
    $sumtotals = rglrvendr($con) + adtnlvendr($con);
    return $sumtotals;
}

function vendorapp($con)
{
    $fstapp = array("82");
    $sendapp = array("1");
    $session_id = $_SESSION['ERP_SESS_ID'];
    if (in_array($session_id, $fstapp)) {
        $getvendor = mysqli_query($con, "SELECT x.*,y.vendor_name FROM `prj_credit_lmt_vndr` x , `prj_vendor` y WHERE x.vndr_id = y.id AND x.status ='1' AND x.`is_approve` = '0' AND x.`second_is_approve` = '0' ORDER BY x.`id` DESC");
        $getvendort = mysqli_num_rows($getvendor);
        return $getvendort;
    } else if (in_array($session_id, $sendapp)) {
        $getvendor = mysqli_query($con, "SELECT x.*,y.vendor_name FROM `prj_credit_lmt_vndr` x , `prj_vendor` y WHERE x.vndr_id = y.id AND x.status ='1' AND x.`is_approve` = '1' AND x.`second_is_approve` = '0' ORDER BY x.`id` DESC");
        $getvendort = mysqli_num_rows($getvendor);
        return $getvendort;
    }
}

function supplyapp($con)
{
    $fstapp = array("82");
    $sendapp = array("1");
    $session_id = $_SESSION['ERP_SESS_ID'];
    if (in_array($session_id, $fstapp)) {
        $getsupply = mysqli_query($con, "SELECT x.*,y.supplier_name FROM `prj_credit_lmt_suplr` x , `prj_supplier` y WHERE x.suplr_id = y.id AND x.status ='1' AND x.`is_approve` = '0' AND  x.`second_is_approve` = '0' ORDER BY x.`id` DESC");
        $getsupplyt = mysqli_num_rows($getsupply);
        return $getsupplyt;
    } else if (in_array($session_id, $sendapp)) {
        $getsupply = mysqli_query($con, "SELECT x.*,y.supplier_name FROM `prj_credit_lmt_suplr` x , `prj_supplier` y WHERE x.suplr_id = y.id AND x.status ='1' AND x.`is_approve` = '1' AND  x.`second_is_approve` = '0' ORDER BY x.`id` DESC");
        $getsupplyt = mysqli_num_rows($getsupply);
        return $getsupplyt;
    }
}

function employe($con)
{
    $fstapp = array("82");
    $sendapp = array("1");
    $session_id = $_SESSION['ERP_SESS_ID'];
    if (in_array($session_id, $fstapp)) {
        $getemploye = mysqli_query($con, "SELECT * FROM `prj_credit_lmt_empl` WHERE status ='1' AND `is_approve` = '0' AND `second_is_approve` = '0' GROUP BY `unique_id`  ORDER BY `id` DESC");
        $getemployet = mysqli_num_rows($getemploye);
        return $getemployet;
    }
    if (in_array($session_id, $sendapp)) {
        $getemploye = mysqli_query($con, "SELECT * FROM `prj_credit_lmt_empl`  WHERE status ='1' AND `is_approve` = '1' AND `second_is_approve` = '0' GROUP BY `unique_id` ORDER BY `id` DESC");
        $getemployet = mysqli_num_rows($getemploye);
        return $getemployet;
    }
}

function other($con)
{
    $fstapp = array("1");
    $session_id = $_SESSION['ERP_SESS_ID'];
    if (in_array($session_id, $fstapp)) {
        $geteother = mysqli_query($con, "SELECT * FROM `prj_credit_lmt_othr` WHERE status ='1' AND `is_approve` = '0' ORDER BY `id` DESC");
        $geteothert = mysqli_num_rows($geteother);
        return $geteothert;
    }
}
function criditlimit($con)
{
    $crlimit = vendorapp($con) + supplyapp($con) + employe($con);
    return $crlimit;
}
function villqty($con)
{
    $total_results = 0;
    if ($_SESSION['ERP_SESS_ID'] == '16') {
        $test2 = "SELECT x.pname,y.*,a.spname FROM `prj_project` x , `prj_village_qty` y, `prj_village_qty_detail` z, `prj_subproject` a WHERE x.id = y.project_id  AND y.`subprj_id` = a.`id` AND z.prj_vill_id=y.id AND y.status ='1' AND y.first_stage_aprrove='0' AND y.second_stage_aprrove='0'     GROUP by z.prj_vill_id ORDER BY y.`id` DESC";
        $result = mysqli_query($con, $test2); // Modified later
        $total_results = mysqli_num_rows($result);
    } elseif ($_SESSION['ERP_SESS_ID'] == '202') {
        $test2 = "SELECT x.pname,y.*,a.spname FROM `prj_project` x , `prj_village_qty` y, `prj_village_qty_detail` z, `prj_subproject` a WHERE x.id = y.project_id  AND y.`subprj_id` = a.`id` AND z.prj_vill_id=y.id AND y.status ='1' AND y.first_stage_aprrove='1' AND y.second_stage_aprrove='0'     GROUP by z.prj_vill_id ORDER BY y.`id` DESC";
        $result = mysqli_query($con, $test2); // Modified later
        $total_results = mysqli_num_rows($result);
    }
    return $total_results;
}
//===project valuation -27-08-2024 by puja start===
/*function prjvaluation($con)
    {
        $total_results = 0;
        if ($_SESSION['ERP_SESS_ID'] == '16') {
            $test = "SELECT x.*,y.`pname`,z.`spname` FROM `prj_valuation` x, `prj_project` y, `prj_subproject` z WHERE x.`project_id` = y.`id` AND x.`subprj_id` = z.`id` AND x.`status` = '1' AND x.first_stage_aprrove='0' AND x.second_stage_aprrove='0'  ORDER BY x.`id` DESC";
            $result = mysqli_query($con, $test); // Modified later
            $total_results = mysqli_num_rows($result);
        } elseif ($_SESSION['ERP_SESS_ID'] == '202') {
            $test = "SELECT x.*,y.`pname`,z.`spname` FROM `prj_valuation` x, `prj_project` y, `prj_subproject` z WHERE x.`project_id` = y.`id` AND x.`subprj_id` = z.`id` AND x.`status` = '1' AND x.first_stage_aprrove='1' AND x.second_stage_aprrove='0' ORDER BY x.`id` DESC";
            $result = mysqli_query($con, $test); // Modified later
            $total_results = mysqli_num_rows($result);
        }
        return $total_results;
    }*/
function prjValuation_pending($con)
{
    $sessionid = $_SESSION['ERP_SESS_ID'];
    $menulink_url = 'project/panel/manage_prjValuation/prj_valuation_apvrList.php';
    $menuid = getMenuById($con, $menulink_url); // provide menu id
    $maintable = 'prj_valuation'; //- main table name
    $main_tbl_apvlstatus = 'approve_status'; //- main table approval status 
    $main_tbl_stage = 'apprv_stage'; //- main table stage no 
    $sub_prjvar = 'subprj_id'; //-main table subproject name
    $created_by = "created_by"; //- main table created by 
    $histrytable = "prj_valuation_aprrove"; //- history table 
    $typefield = ''; //- If we retrieve any type of data from the table, then we can use it. 
    $typevalue = '';
     $tblid ='id'; //- main table id Column
     $history_fornid = "prjm_id";
     $histry_apvlid = "approve_by"; //= history table approve_status by id
     $histry_act_status = 'status'; //= history table where approve_status status store
      $histry_remrk = "remark"; //history table 
      $stagenocol = "apvl_stage"; //- history table stage no
    $pending_count = gettotal_pendingcount($con, $maintable, $main_tbl_apvlstatus, $main_tbl_stage, $menuid, $sub_prjvar, $created_by, $histrytable, $typefield, $typevalue,$histrytable,$history_fornid,$histry_apvlid,$histry_act_status,$tblid,$amntfield,$stagenocol);
    if ($pending_count[0] > 0) {
        $pend_cunt = $pending_count[0];
    } else {
        $pend_cunt = 0;
    }
    return $pend_cunt;
}
function prjValuation_hold($con)
{
    $sessionid = $_SESSION['ERP_SESS_ID'];
    $query1 = "SELECT id FROM `prj_valuation` WHERE `status`='1' AND `approve_status`='4' AND `approved_by`='$sessionid'";

    $statement1 = mysqli_query($con, $query1);
    $holdcount = mysqli_num_rows($statement1);
    return $holdcount;
}
function prjvaluation($con)
{
    $all_cunt = prjValuation_pending($con) + prjValuation_hold($con);
    return $all_cunt;
}
//===project valuation -27-08-2024 by puja end===
function matreqst($con)
{
    $slq2 = mysqli_query($con, "SELECT y.id as empID FROM hr_employee_service_register x, mstr_emp y , hr_location z WHERE ref_id = 0 AND x.emp_name = y.id AND x.`location_id`=z.`id` AND y.status='1' AND x.department_id='6' AND z.`loc_type`='office'  UNION (SELECT y.id as empID FROM hr_employee_service_register x, mstr_emp y, hr_location z WHERE ref_id <> 0 AND y.mstr_ref_id = x.ref_id AND x.`location_id`=z.`id` AND y.status='1' AND x.department_id='6' AND z.`loc_type`='office')");
    while ($rows = mysqli_fetch_assoc($slq2)) {
        $entryemp[]  = $rows['empID'];
    }

    $total_results = 0;
    if (in_array($_SESSION['ERP_SESS_ID'], $entryemp)) {
        $result = mysqli_query($con, "SELECT x.`id`, x.`req_no`,x.`date_req`, y.`pname`,z.`spname`, c.`sub_bms`, d.`fullname`, e.`vendor_name`, f.`inventory_name`,x.`created_on`,x.`first_stage_aprrove` FROM `prj_material_rqst` x, `prj_project` y, `prj_subproject` z, `prj_sub_bms` c, `mstr_emp` d, `prj_vendor` e, `prj_inventory` f WHERE x.`prj_id` = y.`id` AND x.`bms` = c.`id` AND x.`sp_id` = z.`id` AND x.`req_by` = d.`id` AND x.`vndr_id` = e.`id` AND x.`godown` = f.`id` AND x.`first_stage_aprrove`='0' ORDER BY x.`created_on` DESC");
        $total_results = mysqli_num_rows($result);
    }
    return $total_results;
}
function matissue($con)
{
    $entryemp = [];
    $get_appv = mysqli_query($con, "SELECT * FROM prj_mtrl_issue");
    while ($appvstatus = mysqli_fetch_object($get_appv)) {
        $app_first  = $appvstatus->first_stage_aprrove;
        $rcvd_by  = $appvstatus->rcvd_by;
        $entryemp[] = $rcvd_by;
    }


    $total_results = 0;
    if (in_array($_SESSION['ERP_SESS_ID'], $entryemp)) {
        $result = mysqli_query($con, "SELECT x.`id`, x.`min_no`,x.`created_on`, y.`pname`,z.`spname`, e.`vendor_name`, f.`inventory_name` ,x.`first_stage_aprrove` FROM `prj_mtrl_issue` x, `prj_project` y, `prj_subproject` z, `prj_vendor` e, `prj_inventory` f WHERE x.`prj_id` = y.`id` AND x.`sp_id` = z.`id` AND x.`vndr_nm` = e.`id` AND x.`godown` = f.`id` AND x.`first_stage_aprrove`='0' AND x.`rcvd_by`='" . $_SESSION['ERP_SESS_ID'] . "' ORDER BY x.`created_on` DESC");
        $total_results = mysqli_num_rows($result);
    }
    return $total_results;
}
function matrtn_godown($con)
{
    $entryemp = [];

    $get_appv = mysqli_query($con, "SELECT * FROM prj_inventory ");
    while ($appvstatus = mysqli_fetch_object($get_appv)) {
        $godown_incharge  = $appvstatus->godown_incharge;
        $entryemp[] = $godown_incharge;
    }

    $total_results = 0;
    if (in_array($_SESSION['ERP_SESS_ID'], $entryemp)) {
        $result = mysqli_query($con, "SELECT x.`pmr_no`,x.`date_req`, y.`pname`,z.`spname`, d.`fullname`, e.`vendor_name`, f.`sub_bms`,x.`first_stage_aprrove` FROM `prj_mtrl_rtrn_gdwn` x, `prj_project` y, `prj_subproject` z, `mstr_emp` d, `prj_vendor` e, `prj_sub_bms` f, prj_inventory inv WHERE x.`prj_id` = y.`id` AND x.`sp_id` = z.`id` AND x.`vndr_id` = e.`id` AND x.`bms` = f.`id` AND x.`rspn_by_id` = d.`id`  AND x.`first_stage_aprrove`='0' AND x.`godown_id`=inv.`id` AND inv.`godown_incharge`='" . $_SESSION['ERP_SESS_ID'] . "' ORDER BY x.`created_on` DESC");

        $total_results = mysqli_num_rows($result);
    }
    return $total_results;
}
function matrtn_sup($con)
{
    $entryemp = [];
    $get_appv = mysqli_query($con, "SELECT y.id as empID, y.fullname as name FROM hr_employee_service_register x, mstr_emp y , hr_location z WHERE ref_id = 0 AND x.emp_name = y.id AND x.`location_id`=z.`id` AND y.status='1' AND x.department_id='10' AND z.`loc_type`='office'  UNION (SELECT y.id as empID, x.emp_name as name FROM hr_employee_service_register x, mstr_emp y, hr_location z WHERE ref_id <> 0 AND y.mstr_ref_id = x.ref_id AND x.`location_id`=z.`id` AND y.status='1' AND x.department_id='10' AND z.`loc_type`='office')");
    while ($appvstatus = mysqli_fetch_object($get_appv)) {
        $rcvd_by  = $appvstatus->empID;
        $entryemp[] = $rcvd_by;
    }


    $total_results = 0;
    if (in_array($_SESSION['ERP_SESS_ID'], $entryemp)) {
        $result = mysqli_query($con, "SELECT x.*, d.`fullname`, e.`supplier_name` FROM `prj_mtrl_rtrn_splr` x, `mstr_emp` d, `prj_supplier` e WHERE x.`created_by` = d.`id` AND x.`suplr_id` = e.`id`  AND x.`first_stage_aprrove`='0'  ORDER BY x.`smrn_no` DESC");
        $total_results = mysqli_num_rows($result);
    }
    return $total_results;
}
function matstore_dispatch($con)
{
    $entryemp = [];

    $get_appv = mysqli_query($con, "SELECT * FROM prj_inventory ");
    while ($appvstatus = mysqli_fetch_object($get_appv)) {
        $godown_incharge  = $appvstatus->godown_incharge;
        $entryemp[] = $godown_incharge;
    }


    $total_results = 0;
    if (in_array($_SESSION['ERP_SESS_ID'], $entryemp)) {
        $result = mysqli_query($con, "SELECT x.*, d.`fullname`,y.`inventory_name` FROM `prj_str_dsptch` x, `mstr_emp` d, `prj_inventory` y WHERE x.`req_by_id` = d.`id` AND x.`frm_str` = y.`id` and x.`aprv_status`='0' AND (x.`first_stage_aprrove`='0' OR x.`second_stage_aprrove`='0') ORDER BY x.`req_no` DESC");
        $total_results = mysqli_num_rows($result);
    } else {
    }
    return $total_results;
}
function projectdpr($con)
{
    $sum = 0;
    $data_forpm = mysqli_query($con, "SELECT d.`fullname`, p.`project_manager` as pmID,r.* FROM `mstr_emp` d, `prj_project` a, `prj_subproject` c ,`prj_manpower` p, `prj_order` q,`prj_dpr` r  WHERE   p.`prj_id` = q.`id`  AND p.`project_manager` = d.`id` AND q.`project_name` = a.`id` AND p.`project_manager`='" . $_SESSION['ERP_SESS_ID'] . "' AND a.`id`=r.`projectID` AND r.`status`='0' GROUP BY r.`created_by`,r.`dpr_date`,p.`project_manager`");
    $get_pm_data = array();
    while ($rows_pmdata = mysqli_fetch_object($data_forpm)) {
        $get_pm_data[] = $rows_pmdata->pmID;
    }
    $ftchmstrdata = mysqli_query($con, "SELECT y.id as empID, y.fullname as name,z.loc_type FROM hr_employee_service_register x, mstr_emp y,hr_location z WHERE x.ref_id = 0 AND x.emp_name = y.id AND y.status='1' AND x.department_id='6' AND x.location_id=z.id AND z.loc_type='office' UNION (SELECT y.id as empID, x.emp_name as name,z.loc_type FROM hr_employee_service_register x, mstr_emp y,hr_location z WHERE x.ref_id <> 0 AND y.mstr_ref_id = x.ref_id AND y.status='1' AND x.department_id='6' AND x.location_id=z.id AND z.loc_type='office')");

    while ($rows = mysqli_fetch_object($ftchmstrdata)) {
        $get_data[] = $rows->empID;
    }

    if (in_array($_SESSION['ERP_SESS_ID'], $get_pm_data)) { // Check if session ID is equal to pmid
        //echo $pmid;
        $getdatadetls = mysqli_query($con, "SELECT d.`fullname`, p.`project_manager` as pmID,r.* FROM `mstr_emp` d, `prj_project` a, `prj_subproject` c ,`prj_manpower` p, `prj_order` q,`prj_dpr` r  WHERE   p.`prj_id` = q.`id`  AND p.`project_manager` = d.`id` AND q.`project_name` = a.`id` AND p.`project_manager`='" . $_SESSION['ERP_SESS_ID'] . "' AND a.`id`=r.`projectID` AND r.`status`='0' GROUP BY r.`created_by`,r.`dpr_date`,p.`project_manager`");
        $total_results = mysqli_num_rows($getdatadetls);
    }
    if (in_array($_SESSION['ERP_SESS_ID'], $get_data)) {
        $result = mysqli_query($con, "SELECT * FROM `prj_dpr` WHERE `by_Approve_ID`='' AND `status`='4' GROUP BY `dpr_date`,`created_by` ORDER BY `id` DESC");
        $total_resultss = mysqli_num_rows($result);
    }

    $sum = $total_resultss + $total_results;
    return $sum;
}
function projectdprprblm($con, $sessionid)
{

    $ftchmstrdata = mysqli_query($con, "SELECT y.id as empID, y.fullname as name,z.loc_type FROM hr_employee_service_register x, mstr_emp y,hr_location z WHERE x.ref_id = 0 AND x.emp_name = y.id AND y.status='1' AND x.department_id='6' AND x.location_id=z.id AND z.loc_type='office' UNION (SELECT y.id as empID, x.emp_name as name,z.loc_type FROM hr_employee_service_register x, mstr_emp y,hr_location z WHERE x.ref_id <> 0 AND y.mstr_ref_id = x.ref_id AND y.status='1' AND x.department_id='6' AND x.location_id=z.id AND z.loc_type='office')");
    while ($rows = mysqli_fetch_object($ftchmstrdata)) {
        $get_data[] = $rows->empID;
    }
    if (in_array($_SESSION['ERP_SESS_ID'], $get_data)) {
        $result = mysqli_query($con, "SELECT prj_dpr.*,prj_dpr.id as xid,prj_dpr_problem.*,prj_dpr_prblm_dtls.*,prj_dpr_problem.id as prblmid,prj_dpr_problem.status as sstatus FROM prj_dpr  LEFT JOIN prj_dpr_problem ON prj_dpr.id = prj_dpr_problem.dpr_id LEFT JOIN prj_dpr_prblm_dtls ON prj_dpr.id = prj_dpr_prblm_dtls.dpr_id WHERE `prj_dpr`.`prjproblems`!='' AND prj_dpr_problem.status='0' GROUP BY prj_dpr.dpr_date, prj_dpr.created_on ORDER BY prj_dpr.dpr_date DESC");
    }
    $rowcount = mysqli_num_rows($result);
    return $rowcount;
}
function projectdprallpending($con)
{
    $sumtotals = projectdpr($con, $sessionid) + projectdprprblm($con, $sessionid);
    return $sumtotals;
}

function projectadjwork($con)
{  
    
    $app_pending= mysqli_query($con, "SELECT x.*, pv.vendor_name AS vendname,p.id as pjid, p.pname, sp.spname,spbr.id as bmid, spbr.sub_bms,spbr.alias_name, m.fullname, r.fullname as resp, pdw.id as xid, pdw.app_status, pdw.stage, pdw.report_submit_by, pdw.created_on, pdw.approved_by FROM prj_adj_job_subwork x LEFT JOIN prj_adj_job_dpr_work pdw ON pdw.unique_id = x.unique_id LEFT JOIN mstr_emp m ON m.id = pdw.report_submit_by LEFT JOIN mstr_emp r ON r.id = x.resp_name LEFT JOIN prj_vendor pv ON pv.id = x.vendor_name LEFT JOIN prj_project p ON p.id = x.project_name LEFT JOIN prj_subproject sp ON sp.id = x.sub_prj_id LEFT JOIN prj_sub_bms_rate spbr ON spbr.id = x.sub_work  WHERE x.id != ''  AND pdw.app_status IN ( '0','2')  ORDER BY x.`id` DESC");

    $url = "project/panel/adtnl_wrk_updt/all_adtnl_wrk_list.php?lo_type=pending";
    $menuid = getMenuById($con, $url);
    $pcount = 0;
     while ($fetch = mysqli_fetch_object($app_pending)) {
        //for data fetching...
          $sessionid = $_SESSION['ERP_SESS_ID'];
          $stat = $fetch->app_status;
          $stage_no = $fetch->stage;
          $dt = $fetch->created_on;
          $datefomat = getdateformat($con); //D-M-Y
          $dts = date($datefomat, strtotime($dt));
          $table = "prj_dpr_approval_details";
          $fieldname = "adj_id";
          $refid = $fetch->xid;
          $refcolmn = "app_status";
          $getfield = "stage_remark";
          $empid = $fetch->report_submit_by;
          $deptid = getdeptid($con, $empid);
          $approver_array = array();
          $project_id = $fetch->project_name;
          $subproj_id = $fetch->sub_prj_id;
          $request_amount ='';
          $hstg_nm = "stage_no";
          $dtlsapprovercol = "approved_by";
          // $employeeid = getapprover($con, $menuid, $stage_no, $stat, $project_id, $subproj_id, $deptid, $request_amount, $empid);
          $employeeid = getapprover($con, $menuid, $stage_no, $stat, $project_id, $subproj_id, $deptid, $request_amount, $empid , $table, $fieldname, $refid, $refcolmn, $hstg_nm,$dtlsapprovercol);
                       
          $approver_array[] = $employeeid;
          $approver_values = explode(',', $approver_array[0]);
           
            if (in_array($sessionid, $approver_values) ) {
                 $pcount++;
            }
     }
    $hold= mysqli_query($con, "SELECT x.id, pdw.id as xid, pdw.app_status, pdw.stage, pdw.report_submit_by, pdw.created_on, pdw.approved_by FROM prj_adj_job_subwork x LEFT JOIN prj_adj_job_dpr_work pdw ON pdw.unique_id = x.unique_id WHERE x.id != ''  AND pdw.app_status = '4'  ORDER BY x.`id` DESC ");
    $total_hold = mysqli_num_rows($hold);
    $total_count=$pcount+$total_hold;
    return $total_count;
}
function wpreportpend($con, $sessionid)
{
    $sessionid = $_SESSION['ERP_SESS_ID'];
    $menulink_url = 'project/panel/work_update/wp_approver_list.php';
    $menuid = getMenuById($con, $menulink_url); // provide menu id
     $query = "SELECT DISTINCT x.*,p.*,x.id AS main_id FROM `prj_dpr_work` x INNER JOIN `prj_dpr_subwork` p ON x.`unique_id` = p.`unique_id` INNER JOIN `prj_dpr_aprrove` s ON x.`unique_id` = s.`prjm_id` WHERE x.`status`='1' AND x.`approve` IN ('0','2') AND x.having_wu='Yes' GROUP BY x.id ORDER BY x.`id` DESC";
                                      $result = mysqli_query($con,$query);
                                      $pendingcunt = 0;
                                      while($fetchp=mysqli_fetch_object($result)){
                                        $approve = $fetchp->approve;
                                        $placed_by = $fetchp->report_submit_by;
                                        $deptid = getdeptid($con, $placed_by); //-department id 
                                        $histrytable = "prj_dpr_aprrove";
                                        $history_fornid = "dpr_id";
                                        $maintbl_id = $fetchp->main_id; // - main table id
                                        $histry_apvlid = "approve_by"; //= history table id apprval id 
                                        $histry_act_status = 'status'; //= history table status column name
                                        $stgnm_hstry="apvl_stage";
                                        $approver =  checkbutton($con, $menuid, $fetchp->apprv_stage, $approve, $fetchp->project_name, $fetchp->sub_prj_id, $deptid, "", $histrytable, $history_fornid, $maintbl_id, $histry_apvlid, $histry_act_status, $placed_by,$stgnm_hstry);
                                        $approvers_array = explode(",", $approver);
                                        if (in_array($sessionid, $approvers_array)) {
                                          $pendingcunt++;
                                        }
                                      }
    return $pendingcunt; // Add this return statement
}
function wpreport_hold($con, $sessionid)
{
$sessionid = $_SESSION['ERP_SESS_ID'];
$query1 = "SELECT id FROM `prj_dpr_work` WHERE  `approve_status`='4' AND `approved_by`='$sessionid'";

$statement1 = mysqli_query($con, $query1);
$holdcount = mysqli_num_rows($statement1);
return $holdcount;
}
function wpreport($con, $sessionid) {
    $pending_count = wpreportpend($con, $sessionid); // This will return the correct count
    $hold_count = wpreport_hold($con, $sessionid); // This will return the correct hold count
    $all_cunt = $pending_count + $hold_count;
    return $all_cunt;
}
function projtotall($con, $jobapp, $drawapp)
{
    $job_order = job_order($con, $jobapp);
    $job_ordercan = job_ordercan($con);
    $bms = bms($con);
    $subbms = subbms($con);
    $epsreq = epcReq_pendHold_cunt($con);
    $ofcreq = office_pendHold_cunt($con);

    $proc  = $ofcreq + $epsreq;
    $vendr = vendr($con);
    $adtnlvendr = adtnlvendr($con);
    $rglrvendr = rglrvendr($con);
    $vndrrr = $adtnlvendr + $rglrvendr;
    $draw = draw($con, $drawapp);
    $creditl = criditlimit($con);
    $villqty = villqty($con);
    $prjvaluation = prjvaluation($con);
    $matreqst = matreqst($con);
    $matissue = matissue($con);

    $matgodown = matrtn_godown($con);
    $matsupplier = matrtn_sup($con);
    $matstore_dispatch = matstore_dispatch($con);
    $orderdetails = order($con);
    $venderassign = venderassign($con);
    $bomapproval = bomapproval($con);
    $localpur = localpur($con);
    $projectdprallpending = projectdprallpending($con);
    $projectadjwork = projectadjwork($con);
    $job_orderrecheck=job_orderrecheck($con);
    /*$orderRrecipt_pen = orderRrecipt_pending($con); // --order receipt update pending
    $orderRrecipt_hold1 = orderRrecipt_hold($con); // --order receipt update hold */
    $orderRreciptUpdt_all = orderRreciptUpdate($con);
    $wpreport=wpreport($con, $sessionid);
    $getprotot = $wpreport + $job_order + $bms + $subbms + $proc + $vendr + $projectdprallpending + $adtnlvendr + $rglrvendr + $draw + $creditl + $villqty + $prjvaluation + $matreqst + $job_ordercan + $matissue + $matgodown + $matsupplier + $matstore_dispatch + $orderdetails + $venderassign + $bomapproval + $localpur + $job_orderrecheck + $projectadjwork + $orderRreciptUpdt_all;
    return  $getprotot;
}
//End of project section

// HR section starts here.....

//Fetching department and access type.
function emp_details($con, $sessionid)
{

    $qry = mysqli_query($con, "SELECT mstr_ref_id FROM mstr_emp WHERE id='$sessionid'");

    $res = mysqli_fetch_object($qry);
    $m_ref = $res->mstr_ref_id;
    if ($m_ref == 0) {

        $ftchmstrdata = mysqli_query($con, "SELECT y.department_id, y.location_id, y.hierarchy_level, y.access_type, y.reporting_person, k.loc_type FROM mstr_emp x, hr_employee_service_register y, hr_department z, hr_location k WHERE x.id=y.emp_name AND y.department_id= z.id AND y.location_id=k.id AND x.id='$sessionid'");
    } else {

        $ftchmstrdata = mysqli_query($con, "SELECT y.department_id, y.location_id, y.hierarchy_level, y.access_type, y.reporting_person, k.loc_type FROM mstr_emp x, hr_employee_service_register y, hr_department z, hr_location k WHERE x.mstr_ref_id=y.ref_id AND y.department_id= z.id AND y.location_id=k.id AND y.ref_id='$m_ref'");
    }
    $afmstrdata = mysqli_fetch_object($ftchmstrdata);

    $loc_id = $afmstrdata->location_id;
    $loc_type = $afmstrdata->loc_type;
    $dept_id = $afmstrdata->department_id;
    $hlevel = $afmstrdata->hierarchy_level;
    $ftchfrmsrvcsite = mysqli_query($con, "SELECT y.id FROM  hr_employee_service_register y WHERE y.reporting_person='$sessionid'");
    $mstrdatasite = mysqli_num_rows($ftchfrmsrvcsite);


    //code to check attendance processing of a month.....start
    $ftchatdmonth = mysqli_query($con, "SELECT id,fyear, fmonth FROM hr_attendance_appr_details WHERE (hr_actn='0' OR hr_actn='1') AND (f_actn='0' OR f_actn='1') AND (m_actn='0' OR m_actn='1') ORDER BY id DESC LIMIT 1");
    $ftchatdmonthrw = mysqli_num_rows($ftchatdmonth);
    $ftchatdmonthrs = mysqli_fetch_object($ftchatdmonth);

    if ($ftchatdmonthrw > 0 && $ftchatdmonthrs->id != NULL && $ftchatdmonthrs->fyear != NULL && $ftchatdmonthrs->fmonth != NULL) {
        $month = $ftchatdmonthrs->fyear . '-' . $ftchatdmonthrs->fmonth;
        //echo $month;
        $date = new DateTime($month);
        $date->modify('first day of next month');


        $ldt = $date->format('Y-m-d');
    } else {
        $ldt = '2020-12-31';
    }



    $emp_dtl = array($loc_id, $loc_type, $dept_id, $hlevel, $mstrdatasite, $ldt);

    return $emp_dtl;
}
$result = emp_details($con, $sessionid);
$loc_ids = $result[0];
$loc_typs = $result[1];
$depts = $result[2];
$h_levels = $result[3];
$repo_prsns = $result[4];
$ldtt = $result[5];


//ADDED BY SMITA.... START
function ttl_odaprv($con, $sessionid)
{
    if (isset($sessionid)) {
        $cntpendingaprv = mysqli_query($con, "SELECT h.*, m.fullname, k.dept_name, l.lname FROM `hr_employee_service_register` r, `hr_outstation_duty` h, `mstr_emp` m, `hr_department` k, `hr_location` l WHERE r.ref_id = m.`mstr_ref_id` AND r.`id`=h.`emp_srvc_reg_id` AND m.`id`=h.`p_name` AND h.dept_id=k.id AND h.location_id=l.id AND date(h.intime) > (SELECT (IF ((SELECT COUNT(*) FROM `hr_attendance_monthly_details`a, `hr_attendance_appr_details` b WHERE a.unique_id=b.hamd_req_id AND a.`mstr_id`=h.`p_name` GROUP BY b.hamd_req_id DESC LIMIT 1)>0, (SELECT LAST_DAY(CONCAT(a.`pyear`,'-',a.`pmonth`,'-01')) AS dater FROM `hr_attendance_monthly_details`a, `hr_attendance_appr_details` b WHERE a.unique_id=b.hamd_req_id AND a.`mstr_id`=h.`p_name` GROUP BY b.hamd_req_id ORDER BY b.id DESC LIMIT 1), ('2021-01-01') ))AS ldt) AND r.`reporting_person`='$sessionid' AND h.`od_status`='Pending'");
        //echo "SELECT COUNT(*) as cnt FROM `hr_outstation_duty` h, `hr_employee_service_register` r, `mstr_emp` m WHERE r.ref_id = m.`mstr_ref_id` AND r.`id`=h.`emp_srvc_reg_id` AND m.`id`=h.`p_name` AND r.`reporting_person`='$sessionid' AND h.`od_status`='Pending'";
        $pendingaprvrwcnt = mysqli_num_rows($cntpendingaprv);
    } else {
        $pendingaprvrwcnt = 0;
    }
    return $pendingaprvrwcnt;
}
function ttl_outodaprv($con, $sessionid)
{
    // Create a DateTime object for the current date
    $current_date = new DateTime();
    
    // Modify the date to subtract 6 months
    $previous_date = $current_date->modify('-6 months');
    
    // Format the date as needed
    $prvusdate = $previous_date->format('Y-m-d');
    if (isset($sessionid)) {
        $cntpendingaprvoutod = mysqli_query($con, "SELECT h.*, m.fullname, k.dept_name, l.lname FROM `hr_employee_service_register` r, `hr_outstation_duty` h, `mstr_emp` m, `hr_department` k, `hr_location` l  WHERE r.ref_id = m.`mstr_ref_id` AND r.`id`=h.`emp_srvc_reg_id` AND m.`id`=h.`p_name` AND h.dept_id=k.id AND h.location_id=l.id AND date(h.intime) > (SELECT
 (IF
  ((SELECT COUNT(*) FROM `hr_attendance_monthly_details`a, `hr_attendance_appr_details` b WHERE a.unique_id=b.hamd_req_id AND a.`mstr_id`=h.`p_name` GROUP BY b.hamd_req_id DESC LIMIT 1)>0,
   (SELECT LAST_DAY(CONCAT(a.`pyear`,'-',a.`pmonth`,'-01')) AS dater FROM `hr_attendance_monthly_details`a, `hr_attendance_appr_details` b WHERE a.unique_id=b.hamd_req_id AND a.`mstr_id`=h.`p_name` GROUP BY b.hamd_req_id ORDER BY b.id DESC LIMIT 1),
   ('2021-01-01')
  ))AS ldt) AND r.`reporting_person`='$sessionid' AND h.`od_status`='Approved' AND h.`outtime_status`='Pending' AND date(h.`intime`) > '$prvusdate'");
        //echo "SELECT COUNT(*) as cnt FROM `hr_outstation_duty` h, `hr_employee_service_register` r, `mstr_emp` m WHERE r.ref_id = m.`mstr_ref_id` AND r.`id`=h.`emp_srvc_reg_id` AND m.`id`=h.`p_name` AND r.`reporting_person`='$sessionid' AND h.`od_status`='Pending'";
        $pendingaprvrwcntoutod = mysqli_num_rows($cntpendingaprvoutod);
    } else {
        $pendingaprvrwcntoutod = 0;
    }
    return $pendingaprvrwcntoutod;
}
function ttl_odleaveaprv($con, $sessionid)
{
    if (isset($sessionid)) {
        $cntpendingaprvcl = mysqli_query($con, "SELECT x.*, y.fullname, k.dept_name, l.lname, h.is_apprv FROM `hr_outstation_duty` x, `hr_employee_service_register` g, `mstr_emp` y,`hr_department` k,`hr_location` l,`hr_outstation_duty_addnl_cl` h WHERE g.`reporting_person` = '$sessionid' AND x.p_name=y.id AND x.dept_id=k.id AND g.id = x.emp_srvc_reg_id AND x.location_id=l.id  AND  h.row_id=x.id AND date(x.intime) > (SELECT
 (IF
  ((SELECT COUNT(*) FROM `hr_attendance_monthly_details`a, `hr_attendance_appr_details` b WHERE a.unique_id=b.hamd_req_id AND a.`mstr_id`=x.`p_name` GROUP BY b.hamd_req_id DESC LIMIT 1)>0,
   (SELECT LAST_DAY(CONCAT(a.`pyear`,'-',a.`pmonth`,'-01')) AS dater FROM `hr_attendance_monthly_details`a, `hr_attendance_appr_details` b WHERE a.unique_id=b.hamd_req_id AND a.`mstr_id`=x.`p_name` GROUP BY b.hamd_req_id ORDER BY b.id DESC LIMIT 1),
   ('2021-01-01')
  ))AS ldt) AND x.status='1' AND  x.additional_cl = 'Yes' AND h.is_apprv ='0' AND tl_apprv_cl='Pending' AND hr_apprv_cl='Pending' GROUP BY x.id");
        //echo "SELECT COUNT(*) as cnt FROM `hr_outstation_duty` h, `hr_employee_service_register` r, `mstr_emp` m WHERE r.ref_id = m.`mstr_ref_id` AND r.`id`=h.`emp_srvc_reg_id` AND m.`id`=h.`p_name` AND r.`reporting_person`='$sessionid' AND h.`od_status`='Pending'";
        $pendingaprvrwcntcl = mysqli_num_rows($cntpendingaprvcl);
    } else {
        $pendingaprvrwcntcl = 0;
    }
    return $pendingaprvrwcntcl;
}
function ttl_odleaveaprvhr($con, $sessionid)
{
    if (isset($sessionid)) {
        $cntpendingaprvclhr = mysqli_query($con, "SELECT x.*, y.fullname, k.dept_name, l.lname, h.is_apprv FROM `hr_outstation_duty` x,`mstr_emp` y,`hr_department` k,`hr_location` l, hr_outstation_duty_addnl_cl h WHERE x.p_name=y.id AND x.dept_id=k.id AND x.location_id=l.id AND h.row_id=x.id AND date((x.intime)) >(SELECT
 (IF
  ((SELECT COUNT(*) FROM `hr_attendance_monthly_details`a, `hr_attendance_appr_details` b WHERE a.unique_id=b.hamd_req_id AND a.`mstr_id`=x.`p_name` GROUP BY b.hamd_req_id DESC LIMIT 1)>0,
   (SELECT LAST_DAY(CONCAT(a.`pyear`,'-',a.`pmonth`,'-01')) AS dater FROM `hr_attendance_monthly_details`a, `hr_attendance_appr_details` b WHERE a.unique_id=b.hamd_req_id AND a.`mstr_id`=x.`p_name` GROUP BY b.hamd_req_id ORDER BY b.id DESC LIMIT 1),
   ('2021-01-01')
  ))AS ldt) AND x.status='1' AND x.additional_cl = 'Yes' AND h.is_apprv ='1' AND h.hr_apprv_cl='Pending' AND h.tl_apprv_cl='TL Approved' GROUP BY x.id");
        //echo "SELECT COUNT(*) as cnt FROM `hr_outstation_duty` h, `hr_employee_service_register` r, `mstr_emp` m WHERE r.ref_id = m.`mstr_ref_id` AND r.`id`=h.`emp_srvc_reg_id` AND m.`id`=h.`p_name` AND r.`reporting_person`='$sessionid' AND h.`od_status`='Pending'";
        $pendingaprvrwcntclhr = mysqli_num_rows($cntpendingaprvclhr);
    } else {
        $pendingaprvrwcntclhr = 0;
    }
    return $pendingaprvrwcntclhr;
}
//ADDED BY SUBHANKAR TRIPATHY.... START
// function ttl_manpreqaprv($con,$sessionid){
//   if($sessionid == '24'){
//    $cntpendingaprvmanp = mysqli_query($con,"SELECT x.*, y.dept_name FROM `hr_manpower_requisition` x, `hr_department` y WHERE x.`dept_id` = y.`id` AND x.apprv_status = 'Pending' AND x.aprove_stage = 0");
//    //echo "SELECT COUNT(*) as cnt FROM `hr_outstation_duty` h, `hr_employee_service_register` r, `mstr_emp` m WHERE r.ref_id = m.`mstr_ref_id` AND r.`id`=h.`emp_srvc_reg_id` AND m.`id`=h.`p_name` AND r.`reporting_person`='$sessionid' AND h.`od_status`='Pending'";
//    $pendingaprvrwcntmanp = mysqli_num_rows($cntpendingaprvmanp);
//    } else {
//    $pendingaprvrwcntmanp = 0;
//    }
//    return $pendingaprvrwcntmanp;
// }

// Added by Sanjay (Start)
function ttl_manpreqaprv($con, $sessionid)
{
    $url = 'hr/managemanpower_approvallist_new.php';
    $menuid = getMenuById($con, $url);
    $cntpendingaprvmanp = gettotal_pendingcount($con, 'hr_manpower_requisition', 'apprv_status', 'aprove_stage', $menuid, '', 'req_meb_id', 'hr_manpowerreq_message');
    $pendingaprvrwcntmanp = $cntpendingaprvmanp[0];
    return $pendingaprvrwcntmanp;
}

function ttl_cancelmanpreqaprv($con, $sessionid)
{
    $url = 'hr/recruiter_assignment.php';
    $menuid = getMenuById($con, $url);
    $cntcancelpendingaprvmanp = gettotal_pendingcount($con, 'manpower_recruiter_assignment', 'cancel_aprval_status', 'stage_no', $menuid, '', 'cancel_by', 'mnpwr_recruiter_assn_hstry');
    $cancelpendingaprvrwcntmanp = $cntcancelpendingaprvmanp[0];

    return $cancelpendingaprvrwcntmanp;
}
// Added by Sanjay (End)


function ttl_manpreqaprv2($con, $sessionid)
{
    if ($sessionid == '1') {
        $cntpendingaprvmanp = mysqli_query($con, "SELECT x.*, y.dept_name FROM `hr_manpower_requisition` x, `hr_department` y WHERE x.`dept_id` = y.`id` AND x.apprv_status = 'Pending' AND x.aprove_stage = 1");
        //echo "SELECT COUNT(*) as cnt FROM `hr_outstation_duty` h, `hr_employee_service_register` r, `mstr_emp` m WHERE r.ref_id = m.`mstr_ref_id` AND r.`id`=h.`emp_srvc_reg_id` AND m.`id`=h.`p_name` AND r.`reporting_person`='$sessionid' AND h.`od_status`='Pending'";
        $pendingaprvrwcntmanp = mysqli_num_rows($cntpendingaprvmanp);
    } else {
        $pendingaprvrwcntmanp = 0;
    }
    return $pendingaprvrwcntmanp;
}
function ttl_manpreqaprvtotal($con, $sessionid)
{
    if (isset($sessionid)) {
        $cntpendingaprvmanp2 = mysqli_query($con, "SELECT x.*, y.dept_name FROM `hr_manpower_requisition` x, `hr_department` y WHERE x.`dept_id` = y.`id` AND x.apprv_status = 'Pending' AND x.aprove_stage = 1");
        $pendingaprvrwcntmanp2 = mysqli_num_rows($cntpendingaprvmanp2);
        $cntpendingaprvmanp1 = mysqli_query($con, "SELECT x.*, y.dept_name FROM `hr_manpower_requisition` x, `hr_department` y WHERE x.`dept_id` = y.`id` AND x.apprv_status = 'Pending' AND x.aprove_stage = 0");
        $pendingaprvrwcntmanp1 = mysqli_num_rows($cntpendingaprvmanp1);
        $total = $pendingaprvrwcntmanp2 + $pendingaprvrwcntmanp1;
    } else {
        $total = 0;
    }
    return $total;
}
function ttl_jd1($con, $sessionid)
{
    if ($sessionid == '24') {
        $cntpendingaprvmanp = mysqli_query($con, "SELECT x.*,y.`lname`,z.dept_name FROM `hr_job_description` x , `hr_location` y, `hr_department` z,`hr_manpower_requisition` h WHERE x.`job_loc` = y.`id` and x.`department` = z.`id` AND x.`status`='1'
    AND h.is_job_des_added = 'Pending' AND h.id = x.mnpwr_req_id AND x.status_for_approve = 0 AND x.stage_approve = 0");
        $pendingaprvrwcntmanp = mysqli_num_rows($cntpendingaprvmanp);
    } else {
        $pendingaprvrwcntmanp = 0;
    }
    return $pendingaprvrwcntmanp;
}
function ttl_jd2($con, $sessionid)
{
    if ($sessionid == '1') {
        $cntpendingaprvmanp = mysqli_query($con, "SELECT x.*,y.`lname`,z.dept_name FROM `hr_job_description` x , `hr_location` y, `hr_department` z,`hr_manpower_requisition` h WHERE x.`job_loc` = y.`id` and x.`department` = z.`id` AND x.`status`='1'
    AND h.is_job_des_added = 'Pending' AND h.id = x.mnpwr_req_id AND x.status_for_approve = 0 AND x.stage_approve = 1");
        $pendingaprvrwcntmanp = mysqli_num_rows($cntpendingaprvmanp);
    } else {
        $pendingaprvrwcntmanp = 0;
    }
    return $pendingaprvrwcntmanp;
}
/*
function ttl_jdtotal($con,$sessionid){
  if(isset($sessionid)){
    $cntpendingaprvmanp2 = mysqli_query($con,"SELECT x.*,y.`lname`,z.dept_name FROM `hr_job_description` x , `hr_location` y, `hr_department` z,`hr_manpower_requisition` h WHERE x.`job_loc` = y.`id` and x.`department` = z.`id` AND x.`status`='1'
    AND h.is_job_des_added = 'Pending' AND h.id = x.mnpwr_req_id AND x.status_for_approve = 0 AND x.stage_approve = 0");
    $pendingaprvrwcntmanp2 = mysqli_num_rows($cntpendingaprvmanp2);
    $cntpendingaprvmanp1 = mysqli_query($con,"SELECT x.*,y.`lname`,z.dept_name FROM `hr_job_description` x , `hr_location` y, `hr_department` z,`hr_manpower_requisition` h WHERE x.`job_loc` = y.`id` and x.`department` = z.`id` AND x.`status`='1'
    AND h.is_job_des_added = 'Pending' AND h.id = x.mnpwr_req_id AND x.status_for_approve = 0 AND x.stage_approve = 1");
    $pendingaprvrwcntmanp1 = mysqli_num_rows($cntpendingaprvmanp1);
    $total = $pendingaprvrwcntmanp2 + $pendingaprvrwcntmanp1;
    } else {
    $total = 0;
    }
    return $total;
}
*/
// END SUBHANKAR TRIPATHY

// Added by Sanjay (Start)
function ttl_jdtotal($con, $sessionid)
{
    $url = 'hr/JD/manage_jd.php';
    $menuid = getMenuById($con, $url);
    $cntpendingaprvmanp = gettotal_pendingcount($con, 'hr_job_description', 'status_for_approve', 'stage_approve', $menuid, '', 'created_by', 'hr_jd_action_msg');

    $pendingaprvrwcntmanp = $cntpendingaprvmanp[0];

    return $pendingaprvrwcntmanp;
}
// Added by Sanjay (End)

/*function ttl_onboardaprv($con, $sessionid)
{
    if ($_SESSION['ERP_SESS_ID'] == '24') {
        $cntpendingaprvonboard = mysqli_query($con, "SELECT x.*, y.creation_date, y.apprv_status AS aprvl, y.apprv_status2, z.lname FROM hr_onboarding_cvshortlisting_walkin_merge x, hr_onboarding_raise_request y, hr_location z WHERE x.`status`='1' AND x.loctn = z.id AND y.row_id = x.id AND x.`req_raise`='Completed' AND y.`apprv_status`='Pending'");
        $pendingonboardingaprv = mysqli_num_rows($cntpendingaprvonboard);
    }
    if ($_SESSION['ERP_SESS_ID'] == '1') {
        //echo "SELECT x.*, y.creation_date, y.apprv_status AS aprvl, y.apprv_status2, z.lname FROM hr_onboarding_cvshortlisting_walkin_merge x, hr_onboarding_raise_request y, hr_location z WHERE x.`status`='1' AND x.loctn = z.id AND y.row_id = x.id AND x.`req_raise`='Completed' AND y.`apprv_status`='Approved' AND y.`apprv_status2`='Pending'";

        //$cntpendingaprvonboard = mysqli_query($con,"SELECT x.*, y.creation_date, y.apprv_status AS aprvl, y.apprv_status2, z.lname FROM hr_onboarding_cvshortlisting_walkin_merge x, hr_onboarding_raise_request y, hr_location z WHERE x.`status`='1' AND x.loctn = z.id AND y.row_id = x.id AND x.`req_raise`='Completed' AND y.`apprv_status`='Approved' AND y.`apprv_status2`='Pending'");

        $cntpendingaprvonboard = mysqli_query($con, "SELECT x.*, y.creation_date, y.apprv_status AS aprvl, y.apprv_status2, z.lname FROM hr_onboarding_cvshortlisting_walkin_merge x, hr_onboarding_raise_request y, hr_location z WHERE x.`status`='1' AND x.loctn = z.id AND y.row_id = x.id AND (x.`apprv_status`='Pending')");
        $pendingonboardingaprv = mysqli_num_rows($cntpendingaprvonboard);
    }
    return $pendingonboardingaprv;
}*/
function ttl_onboardaprv($con,$sessionid)
{
    $maintable = "hr_onboarding_raise_request";
    $histrytable = "hr_onboarding_raisereq_apprvl";
    $status = "app_status";
    $stage = "stage_no";
    $created_by = "created_by";
    $url = "hr/onboarding/onboarding_process_approval.php?tab_typ=pending";
    $menuid = getMenuById($con, $url);
    $pending_count = gettotal_pendingcount($con, $maintable, $status, $stage, $menuid, '', $created_by, $histrytable);

    if ($pending_count[0] > 0) {
        $pcount = $pending_count[0];
    } else {
        $pcount = 0;
    }
    $result_Hold = mysqli_query($con, "SELECT y.id FROM hr_onboarding_raise_request x JOIN hr_onboarding_cvshortlisting_walkin_merge y ON x.row_id=y.id JOIN hr_location z ON x.location=z.id JOIN prj_organisation k ON x.companyname = k.id JOIN (SELECT raise_tbl_id, MAX(action_date) AS max_time FROM hr_onboarding_raisereq_apprvl GROUP BY raise_tbl_id) latest_y ON x.id = latest_y.raise_tbl_id JOIN hr_onboarding_raisereq_apprvl l ON x.id = l.raise_tbl_id AND latest_y.max_time = l.action_date WHERE x.app_status = '4' AND l.action_by = '$sessionid' GROUP BY x.id");
    $total_Hold = mysqli_num_rows($result_Hold);


    $total = $pcount + $total_Hold;

    return $total;
}
function ttl_docvrfyaprv($con,$sessionid)
{
    $maintable = "hr_employee_service_register";
    $histrytable = "hr_employee_service_register_approval";
    $status = "app_status";
    $stage = "stage_no";
    $created_by = "verified_by";
    $url = "hr/doc_verification/pending_for_approval.php?tab_id=all";
    $menuid = getMenuById($con, $url);
    $pending_count = gettotal_pendingcount($con, $maintable, $status, $stage, $menuid, '', $created_by, $histrytable);

    if ($pending_count[0] > 0) {
        $pcount = $pending_count[0];
    } else {
        $pcount = 0;
    }
    $result_Hold = mysqli_query($con, "SELECT y.id FROM `hr_employee_service_register` y JOIN (SELECT srvc_reg_id, MAX(created_on) AS max_time FROM hr_employee_service_register_approval GROUP BY srvc_reg_id) latest_y ON y.id = latest_y.srvc_reg_id JOIN hr_employee_service_register_approval l ON y.id = l.srvc_reg_id AND latest_y.max_time = l.created_on WHERE y.app_status = '4' AND l.created_by = '$sessionid'");
    $total_Hold = mysqli_num_rows($result_Hold);


    $total = $pcount + $total_Hold;

    return $total;
}

function ttl_lvassignaprv($con, $sessionid)
{
    if (isset($sessionid)) {
        $cntpendingaprvlvassign = mysqli_query($con, "SELECT w.*, x.lname, z.dept_name FROM `hr_employee_service_register_demo` w, `hr_location` x, `hr_department` z WHERE z.`id` = w.`department_id` AND x.`id` = w.`location_id` AND w.`emp_srvc_reg_update`= '1' AND w.`status`='1' AND w.`apprv_rcnt_status` = 'Pending' AND `addnl_lst_wrking_dt`='0000-00-00'  ORDER BY id");
        $pendinglvassignaprvl = mysqli_num_rows($cntpendingaprvlvassign);
    } else {
        $pendinglvassignaprvl = 0;
    }
    return $pendinglvassignaprvl;
}

function ttl_promotion($con, $sessionid)
{
    if (in_array($_SESSION['ERP_SESS_ID'], array("312", "24"))) {
        $promotionresult = mysqli_query($con, "SELECT w.*, o.organisation, x.lname, z.dept_name FROM `hr_employee_service_register_demo_promot` w, `hr_location` x, `hr_department` z, `prj_organisation` o WHERE z.`id` = w.`department_id` AND w.`org_nm` = o.`id` AND x.`id` = w.`location_id` AND w.`emp_srvc_reg_update`= '1' AND w.`status`='1' AND promo_last_status_hr='Pending' AND `addnl_lst_wrking_dt`='0000-00-00'");
        $promotionresultcnt = mysqli_num_rows($promotionresult);
    }
    if ($_SESSION['ERP_SESS_ID'] == '1') {
        $promotionresult = mysqli_query($con, "SELECT w.*, x.lname, z.dept_name, o.organisation FROM `hr_employee_service_register_demo_promot` w, `hr_location` x, `hr_department` z, `prj_organisation`o WHERE z.`id` = w.`department_id` AND x.`id` = w.`location_id` AND w.`org_nm`=o.`id` AND w.`emp_srvc_reg_update`= '1' AND w.`status`='1' AND promo_last_status_hr='HR Approved' AND promo_last_status_sadmin='Pending' AND `addnl_lst_wrking_dt`='0000-00-00'");
        $promotionresultcnt = mysqli_num_rows($promotionresult);
    }
    return $promotionresultcnt;
}
function ttl_increment($con, $sessionid)
{
    $url = 'hr/increment_allrequest.php?apprv=1';
    $menuid = getMenuById($con, $url);
    $maintable = "hr_assignment_promotion_archive_new";
    $field = "status_action";
    $field2 = "stage_no";
    $incrementresultcnt = gettotal_pendingcount($con, $maintable, $field, $field2, $menuid, $sessionid);
    return $incrementresultcnt[0];
}
function ttl_transfer($con, $sessionid)
{
    if (in_array($_SESSION['ERP_SESS_ID'], array("312", "24"))) {
        $transferresult = mysqli_query($con, "SELECT w.*, o.organisation, x.lname, z.dept_name FROM `hr_employee_service_register_demo_transfer` w, `hr_location` x, `hr_department` z, `prj_organisation` o WHERE z.`id` = w.`department_id` AND w.`org_nm` = o.`id` AND x.`id` = w.`location_id` AND w.`emp_srvc_reg_update`= '1' AND w.`status`='1' AND transfer_last_status_hr='Pending' AND `addnl_lst_wrking_dt`='0000-00-00'");
        $transferresultcnt = mysqli_num_rows($transferresult);
    }
    if ($_SESSION['ERP_SESS_ID'] == '1') {
        $transferresult = mysqli_query($con, "SELECT w.*, x.lname, z.dept_name, o.organisation FROM `hr_employee_service_register_demo_transfer` w, `hr_location` x, `hr_department` z, `prj_organisation`o WHERE z.`id` = w.`department_id` AND x.`id` = w.`location_id` AND w.`org_nm`=o.`id` AND w.`emp_srvc_reg_update`= '1' AND w.`status`='1' AND transfer_last_status_hr='HR Approved' AND transfer_last_status_sadmin='Pending' AND `addnl_lst_wrking_dt`='0000-00-00'");
        $transferresultcnt = mysqli_num_rows($transferresult);
    }
    return $transferresultcnt;
}
function ttl_taxdeduct($con, $sessionid)
{
    if (in_array($_SESSION['ERP_SESS_ID'], array("312", "74"))) {
        $taxdeductresult = mysqli_query($con, "SELECT x.*, y.sname, z.subtypenm, a.fullname FROM `hr_tax_deduction_master_basic_info` x,`prj_state` y,`fin_grouping_subtype` z, `mstr_emp` a WHERE x.state=y.id AND x.subtype=z.id AND x.status='1' AND x.created_by=a.id AND x.`approve_status`='0'");
        $taxdeductresultcnt = mysqli_num_rows($taxdeductresult);
    }
    return $taxdeductresultcnt;
}
function ttl_fullnfinal($con, $sessionid)
{

    $fullnfinalresult = '';
    $unionJoinSql = '';

    $hrID = array("24"); //--------------------- Setting Up the user id's for HR.
    if (in_array($_SESSION['ERP_SESS_ID'], $hrID)) {



        $fullnfinalresult .= "(SELECT x.*, a.`fullname`, k.`dept_name`,l.`lname` FROM  `hr_department` k, `hr_location` l,(SELECT k.`id`, k.`fullname`, z.`department_id`, z.`location_id` FROM `hr_employee_service_register` z, `mstr_emp` k WHERE z.`ref_id` = 0 AND z.`emp_name` = k.`id` UNION ALL SELECT k.`id`, k.`fullname`,z.`department_id`, z.`location_id` FROM `hr_employee_service_register` z, `mstr_emp` k WHERE z.`ref_id` <> 0 AND k.`mstr_ref_id` = z.`ref_id` ) AS a, `fin_fnf` x  LEFT JOIN `hr_fnf_hrentry` m ON x.`id`=m.`resig_id` WHERE x.`emp`=a.`id` AND a.`department_id` = k.`id` AND a.`location_id`=l.`id` AND x.`closing_status`='0' AND (m.`hr_clearance`='no' OR m.`hr_clearance` is null)  ORDER BY `created_on` DESC)";

        //echo mysqli_error($con);

        $unionJoinSql = 'yes';
    }


    $fullnfinalresult1 = mysqli_query($con, "SELECT y.`id` as empID FROM `hr_employee_service_register` x, `mstr_emp` y WHERE x.`ref_id` = 0 AND x.`emp_name`= y.`id` AND y.`status`='1' AND x.`hierarchy_level`='1' UNION ALL SELECT y.`id` as empID FROM `hr_employee_service_register` x, `mstr_emp` y WHERE x.`ref_id` <> 0 AND y.`mstr_ref_id` = x.`ref_id` AND y.`status`='1' AND x.`hierarchy_level`='1'");

    while ($prfq1 = mysqli_fetch_object($fullnfinalresult1)) {
        $deptIDs[] = $prfq1->empID;
    }

    if (in_array($_SESSION['ERP_SESS_ID'], $deptIDs)) {
        $empIDs = $_SESSION['ERP_SESS_ID'];

        if ($unionJoinSql == 'yes') {
            $fullnfinalresult .= ' UNION ALL ';
        }


        $fullnfinalresult .= "(SELECT x.*, a.`fullname`, k.`dept_name`,l.`lname` FROM  `hr_department` k, `hr_location` l,(SELECT k.`id`, k.`fullname`, z.`department_id`, z.`location_id` FROM `hr_employee_service_register` z, `mstr_emp` k WHERE z.`ref_id` = 0 AND z.`emp_name` = k.`id` AND z.`dept_head` = '$empIDs' UNION ALL SELECT k.`id`, k.`fullname`,z.`department_id`, z.`location_id` FROM `hr_employee_service_register` z, `mstr_emp` k WHERE z.`ref_id` <> 0 AND k.`mstr_ref_id` = z.`ref_id` AND z.`dept_head` = '$empIDs') AS a, `fin_fnf` x  LEFT JOIN `hr_fnf_deptentry` m ON x.`id`=m.`resig_id` WHERE x.`emp`=a.`id` AND a.`department_id` = k.`id` AND a.`location_id`=l.`id` AND x.`closing_status`='0' AND (m.`dept_clearance`='no' OR m.`dept_clearance` is null)  ORDER BY `created_on` DESC)";

        $unionJoinSql = 'yes';
    }
    $adminID = array("55"); //--------------------- Setting Up the user id's for Admin.
    if (in_array($_SESSION['ERP_SESS_ID'], $adminID)) {

        if ($unionJoinSql == 'yes') {
            $fullnfinalresult .= ' UNION ALL ';
        }

        $fullnfinalresult .= "(SELECT x.*, a.`fullname`, k.`dept_name`,l.`lname` FROM  `hr_department` k, `hr_location` l,(SELECT k.`id`, k.`fullname`, z.`department_id`, z.`location_id` FROM `hr_employee_service_register` z, `mstr_emp` k WHERE z.`ref_id` = 0 AND z.`emp_name` = k.`id` UNION ALL SELECT k.`id`, k.`fullname`,z.`department_id`, z.`location_id` FROM `hr_employee_service_register` z, `mstr_emp` k WHERE z.`ref_id` <> 0 AND k.`mstr_ref_id` = z.`ref_id` ) AS a, `fin_fnf` x  LEFT JOIN `hr_fnf_adminentry` m ON x.`id`=m.`resig_id` WHERE x.`emp`=a.`id` AND a.`department_id` = k.`id` AND a.`location_id`=l.`id` AND x.`closing_status`='0' AND (m.`admin_clearance`='no' OR m.`admin_clearance` is null)  ORDER BY `created_on` DESC)";
        $unionJoinSql = 'yes';
    }
    $financeID = array("584"); //--------------------- Setting Up the user id's for Finance.
    if (in_array($_SESSION['ERP_SESS_ID'], $financeID)) {

        if ($unionJoinSql == 'yes') {
            $fullnfinalresult .= ' UNION ALL ';
        }

        $fullnfinalresult .= "(SELECT x.*, a.`fullname`, k.`dept_name`,l.`lname` FROM  `hr_department` k, `hr_location` l,(SELECT k.`id`, k.`fullname`, z.`department_id`, z.`location_id` FROM `hr_employee_service_register` z, `mstr_emp` k WHERE z.`ref_id` = 0 AND z.`emp_name` = k.`id` UNION ALL SELECT k.`id`, k.`fullname`,z.`department_id`, z.`location_id` FROM `hr_employee_service_register` z, `mstr_emp` k WHERE z.`ref_id` <> 0 AND k.`mstr_ref_id` = z.`ref_id` ) AS a, `fin_fnf` x  LEFT JOIN `hr_fnf_financeentry` m ON x.`id`=m.`resig_id` WHERE x.`emp`=a.`id` AND a.`department_id` = k.`id` AND a.`location_id`=l.`id` AND x.`closing_status`='0' AND (m.`fin_clearance`='no' OR m.`fin_clearance` is null)  ORDER BY `created_on` DESC)";

        $unionJoinSql = 'yes';
    }

    $supadminID = array("1", "12", "42"); //--------------------- Setting Up the user id's for Super Admin.
    if (in_array($_SESSION['ERP_SESS_ID'], $supadminID)) {

        if ($unionJoinSql == 'yes') {
            $fullnfinalresult .= ' UNION ALL ';
        }

        $fullnfinalresult .= "(SELECT x.*, a.`fullname`, k.`dept_name`,l.`lname` FROM  `hr_department` k, `hr_location` l,(SELECT k.`id`, k.`fullname`, z.`department_id`, z.`location_id` FROM `hr_employee_service_register` z, `mstr_emp` k WHERE z.`ref_id` = 0 AND z.`emp_name` = k.`id` UNION ALL SELECT k.`id`, k.`fullname`,z.`department_id`, z.`location_id` FROM `hr_employee_service_register` z, `mstr_emp` k WHERE z.`ref_id` <> 0 AND k.`mstr_ref_id` = z.`ref_id` ) AS a, `fin_fnf` x  LEFT JOIN `hr_fnf_hrentry` m ON x.`id`=m.`resig_id` LEFT JOIN `hr_fnf_deptentry` n ON x.id=n.`resig_id` LEFT JOIN `hr_fnf_adminentry` o ON x.`id`=o.`resig_id` LEFT JOIN `hr_fnf_financeentry` p ON x.`id`=p.`resig_id` LEFT JOIN `hr_fnf_supadmentry` q ON x.`id`=q.`resig_id` WHERE x.`emp`=a.`id` AND a.`department_id` = k.`id` AND a.`location_id`=l.`id` AND x.`closing_status`='0' AND m.hr_clearance='yes' AND n.dept_clearance='yes' AND o.admin_clearance='yes' AND p.fin_clearance='yes' AND (q.sa_clearance='no' OR q.sa_clearance is null) ORDER BY `created_on` DESC)";
    }

    $fullnfinalresult = 'SELECT u.* FROM (' . $fullnfinalresult . ') AS u GROUP BY u.`emp`';
    $fullnfinalqry = mysqli_query($con, $fullnfinalresult);
    $fullnfinalresultcnt = mysqli_num_rows($fullnfinalqry);
    return $fullnfinalresultcnt;
}
//ADDED BY SMITA.... END
/*
function ttl_loanadv($con,$depts,$sessionid,$h_levels,$supadm)
          {
                  if($depts == '2' && $h_levels == 1){
                        $loanadvresult = mysqli_query($con,"SELECT x.*, y.fullname, z.organisation, k.dept_name, l.lname FROM `hr_advanceloan_request` x, `mstr_emp` y, `prj_organisation` z, `hr_department` k,`hr_location` l WHERE (x.fullname_id=y.id AND x.org_id=z.id AND x.department_id=k.id AND x.location_id=l.id AND hr_app = '3' AND f_app ='0') OR (x.fullname_id=y.id AND x.org_id=z.id AND x.department_id=k.id AND x.location_id=l.id AND tl_app='0' AND x.department_id ='$depts') ORDER BY x.id DESC");
                        $loanadvresultrw = mysqli_num_rows($loanadvresult);
                      }
                  else if($depts == 11){
                        $loanadvresult = mysqli_query($con,"SELECT x.*, y.fullname, z.organisation, k.dept_name, l.lname FROM `hr_advanceloan_request` x, `mstr_emp` y, `prj_organisation` z, `hr_department` k,`hr_location` l WHERE (x.fullname_id=y.id AND x.org_id=z.id AND x.department_id=k.id AND x.location_id=l.id AND sa_app = '2' AND hr_app ='0') OR (x.fullname_id=y.id AND x.org_id=z.id AND x.department_id=k.id AND x.location_id=l.id AND tl_app='0' AND x.department_id ='$depts') ORDER BY x.id DESC");
                        $loanadvresultrw = mysqli_num_rows($loanadvresult);
                     }
                  else if(in_array($_SESSION['ERP_SESS_ID'], $supadm)){
                       $loanadvresult = mysqli_query($con,"SELECT x.*, y.fullname, z.organisation, k.dept_name, l.lname FROM `hr_advanceloan_request` x, `mstr_emp` y, `prj_organisation` z, `hr_department` k,`hr_location` l WHERE x.fullname_id=y.id AND x.org_id=z.id AND x.department_id=k.id AND x.location_id=l.id AND tl_app = '1' AND sa_app ='0' ORDER BY x.id DESC");
                        $loanadvresultrw = mysqli_num_rows($loanadvresult);

                     }
                  else if($h_levels == 1){
                        $loanadvresult = mysqli_query($con , "SELECT x.*, y.fullname, z.organisation, k.dept_name, l.lname FROM `hr_advanceloan_request` x, `mstr_emp` y, `prj_organisation` z, `hr_department` k,`hr_location` l WHERE  x.department_id = '$depts' AND x.fullname_id=y.id AND x.org_id=z.id AND x.department_id=k.id AND x.location_id=l.id AND  tl_app='0' ORDER BY x.id DESC");
                        $loanadvresultrw = mysqli_num_rows($loanadvresult);
                     }
                  else{
                         $loanadvresultrw = 0;
                      }
               return $loanadvresultrw;
          }
*/
function ttl_loanadv($con, $depts, $sessionid, $h_levels, $supadm)
{

    $sessionid = $_SESSION['ERP_SESS_ID'];
    $maintable = "hr_advanceloan_request";
    $histrytable = "hr_advanceloan_request_history";
    $status = "app_status";
    $stage = "stage";
    $created_by = "fullname_id";
    $url = "hr/loan_advance/loan_listing_approve_user.php?lo_type=pending";
    $menuid = getMenuById($con, $url);
    $pending_count = gettotal_pendingcount($con, $maintable, $status, $stage, $menuid, '', $created_by, $histrytable);

    if ($pending_count[0] > 0) {
        $pcount = $pending_count[0];
    } else {
        $pcount = 0;
    }
    $result_Hold = mysqli_query($con, "SELECT x.*, y.fullname, z.organisation, k.dept_name, l.lname FROM `hr_advanceloan_request` x,`mstr_emp` y,`prj_organisation` z,`hr_department` k,`hr_location` l WHERE x.fullname_id=y.id AND x.org_id=z.id AND x.department_id=k.id AND x.location_id=l.id AND x.app_status=4 AND x.appr_by = '$sessionid'");
    $total_Hold = mysqli_num_rows($result_Hold);


    $total = $pcount + $total_Hold;

    return $total;
}

function ttl_salaryadv($con, $depts, $sessionid, $h_levels, $supadm)
{
    if ($depts == '2' && $h_levels == 1) {
        $salaryadvresult = mysqli_query($con, "SELECT x.*, y.fullname, z.organisation, k.dept_name, l.lname FROM `hr_earlysalary_request` x, `mstr_emp` y, `prj_organisation` z, `hr_department` k,`hr_location` l WHERE (x.fullname_id=y.id AND x.org_id=z.id AND x.dept_id=k.id AND x.l_id=l.id AND hr_appr = '3' AND f_appr ='0') OR (x.fullname_id=y.id AND x.org_id=z.id AND x.dept_id=k.id AND x.l_id=l.id AND tl_appr='0' AND x.dept_id ='$depts') ORDER BY x.id DESC");
        $salaryadvresultrw = mysqli_num_rows($salaryadvresult);
    } else if ($depts == 11) {
        $salaryadvresult = mysqli_query($con, "SELECT x.*, y.fullname, z.organisation, k.dept_name, l.lname FROM `hr_earlysalary_request` x, `mstr_emp` y, `prj_organisation` z, `hr_department` k,`hr_location` l WHERE (x.fullname_id=y.id AND x.org_id=z.id AND x.dept_id=k.id AND x.l_id=l.id AND sa_appr = '2' AND hr_appr ='0') OR (x.fullname_id=y.id AND x.org_id=z.id AND x.dept_id=k.id AND x.l_id=l.id AND tl_appr='0' AND x.dept_id ='$depts') ORDER BY x.id DESC");
        $salaryadvresultrw = mysqli_num_rows($salaryadvresult);
    } else if (in_array($sessionid, $supadm)) {
        $salaryadvresult = mysqli_query($con, "SELECT x.*, y.fullname, z.organisation, k.dept_name, l.lname FROM `hr_earlysalary_request` x, `mstr_emp` y, `prj_organisation` z, `hr_department` k,`hr_location` l WHERE x.fullname_id=y.id AND x.org_id=z.id AND x.dept_id=k.id AND x.l_id=l.id AND tl_appr = '1' AND sa_appr ='0' ORDER BY x.id DESC");
        $salaryadvresultrw = mysqli_num_rows($salaryadvresult);
    } else if ($h_levels == 1) {
        $salaryadvresult = mysqli_query($con, "SELECT x.*, y.fullname, z.organisation, k.dept_name, l.lname FROM `hr_earlysalary_request` x, `mstr_emp` y, `prj_organisation` z, `hr_department` k,`hr_location` l WHERE  x.dept_id = '$depts' AND x.fullname_id=y.id AND x.org_id=z.id AND x.dept_id=k.id AND x.l_id=l.id AND  tl_appr='0' ORDER BY x.id DESC");
        $salaryadvresultrw = mysqli_num_rows($salaryadvresult);
    } else {
        $salaryadvresultrw = 0;
    }
    return $salaryadvresultrw;
}
function ttl_assetfin($con, $depts, $sessionid, $h_levels, $supadm)
{
    if ($depts == '2' && $h_levels == 1) {
        $assetxyzresult = mysqli_query($con, "SELECT x.*, y.fullname, z.organisation, k.dept_name, l.lname FROM `hr_assetfinance_request` x, `mstr_emp` y, `prj_organisation` z, `hr_department` k,`hr_location` l WHERE (x.name_id=y.id AND x.org_id=z.id AND x.dept_id=k.id AND x.loc_id=l.id AND hr_appr = '3' AND f_appr ='0') OR (x.name_id=y.id AND x.org_id=z.id AND x.dept_id=k.id AND x.loc_id=l.id AND tl_appr='0' AND x.dept_id ='$depts') ORDER BY x.id DESC");

        $assetxyz = mysqli_num_rows($assetxyzresult);
    } else if ($depts == 11) {
        $assetxyzresult = mysqli_query($con, "SELECT x.*, y.fullname, z.organisation, k.dept_name, l.lname FROM `hr_assetfinance_request` x, `mstr_emp` y, `prj_organisation` z, `hr_department` k,`hr_location` l WHERE (x.name_id=y.id AND x.org_id=z.id AND x.dept_id=k.id AND x.loc_id=l.id AND sa_appr = '2' AND hr_appr ='0') OR (x.name_id=y.id AND x.org_id=z.id AND x.dept_id=k.id AND x.loc_id=l.id AND tl_appr='0' AND x.dept_id ='$depts') ORDER BY x.id DESC");
        $assetxyz = mysqli_num_rows($assetxyzresult);
    } else if (in_array($sessionid, $supadm)) {
        $assetxyzresult = mysqli_query($con, "SELECT x.*, y.fullname, z.organisation, k.dept_name, l.lname FROM `hr_assetfinance_request` x, `mstr_emp` y, `prj_organisation` z, `hr_department` k,`hr_location` l WHERE x.name_id=y.id AND x.org_id=z.id AND x.dept_id=k.id AND x.loc_id=l.id AND tl_appr = '1' AND sa_appr ='0' ORDER BY x.id DESC");
        $assetxyz = mysqli_num_rows($assetxyzresult);
    } else if ($h_levels == 1) {
        $assetxyzresult = mysqli_query($con, "SELECT x.*, y.fullname, z.organisation, k.dept_name, l.lname FROM `hr_assetfinance_request` x, `mstr_emp` y, `prj_organisation` z, `hr_department` k,`hr_location` l WHERE  x.dept_id = '$depts' AND x.name_id=y.id AND x.org_id=z.id AND x.dept_id=k.id AND x.loc_id=l.id AND  tl_appr='0' ORDER BY x.id DESC");
        $assetxyz = mysqli_num_rows($assetxyzresult);
    } else {
        $assetxyz = 0;
    }
    return $assetxyz;
}
function ttl_otherdduc($con, $sessionid)
{
    $cntapprvrs = 0;
    $sql1 = mysqli_query($con, "SELECT id, deduction_type, status FROM hr_mstr_deductions ");
    while ($fetch1 = mysqli_fetch_object($sql1)) {
        $sessionid = $_SESSION['ERP_SESS_ID'];
        $menuurl = 'hr/deduction_new/mng_deduction_statement.php';
        $menuid = getMenuById($con, $menuurl);

        $query = "SELECT x.id,x.uniqueid,x.org_id,x.raise_prsn,x.month,x.loc_id,x.deduction_id,x.approval_status,x.approval_stage,k.lname,l.organisation,y.amount,y.rchk_amount,y.verified_amount,y.appr_amount,z.fullname FROM hr_monthly_deduction_test x, hr_monthly_deduction_list_test y, hr_location k, prj_organisation l, mstr_emp z WHERE x.uniqueid=y.uniqueid AND x.loc_id=k.id AND x.org_id=l.id AND x.deduction_id = '$fetch1->id' AND (x.approval_status= '0' OR x.approval_status= '2') AND x.raise_prsn=z.id GROUP BY x.uniqueid ORDER BY x.id DESC";

        $result = mysqli_query($con, $query);
        while ($fetchp = mysqli_fetch_object($result)) {
            $approve = $fetchp->approval_status;
            $placed_by = $fetchp->raise_prsn;
            $deptid = getdeptid($con, $placed_by); //-department id
            $histrytable = "prj_req_aprrove";
            $history_fornid = "prjm_id";
            $maintbl_id = $fetchp->uniqueid; // - main table id
            $histry_apvlid = "approve_by"; //= history table id apprval id
            $histry_act_status = 'status'; //= history table status column name
            $approver =  checkbutton($con, $menuid, $fetchp->approval_stage, $approve, "", "", $deptid, "", $histrytable = '', $history_fornid = '', $maintbl_id = '', $histry_apvlid = '', $histry_act_status = '', $placed_by);
            $approvers_array = explode(",", $approver);
            if (in_array($sessionid, $approvers_array) && ($approve == 0 || $approve == 2)) {
                $cntapprvrs++;
            }
        }
    }
    return $cntapprvrs;
}

// function ttl_leaveapp($con,$sessionid)
//           {



//                       $sql_ftchlvapp = mysqli_query($con,"SELECT x.* FROM hr_leave_app x, hr_employee_service_register y WHERE x.srvc_id=y.id AND x.from_date >
// (SELECT
//  (IF
//   ((SELECT COUNT(*) FROM `hr_attendance_monthly_details`a, `hr_attendance_appr_details` b WHERE a.unique_id=b.hamd_req_id AND a.`mstr_id`=x.`name` GROUP BY b.hamd_req_id DESC LIMIT 1)>0,
//   (SELECT LAST_DAY(CONCAT(a.`pyear`,'-',a.`pmonth`,'-01')) AS dater FROM `hr_attendance_monthly_details`a, `hr_attendance_appr_details` b WHERE a.unique_id=b.hamd_req_id AND a.`mstr_id`=x.`name` GROUP BY b.hamd_req_id ORDER BY b.id DESC LIMIT 1),
//   ('2021-01-01')
//   ))AS ldt) AND  x.first_approve_status='0' AND x.reapply_status ='0' AND x.cncl_status NOT IN ('1','2') AND y.reporting_person='$sessionid' ORDER BY x.id DESC");
//                       $sql_ftchlvapprw = mysqli_num_rows($sql_ftchlvapp);

//               return $sql_ftchlvapprw;
//           }

function ttl_leaveapp($con, $sessionid)
{
    $sessionid = $_SESSION['ERP_SESS_ID'];
    $maintable = "hr_leave_app";
    $histrytable = "hr_leave_app_history";
    $status = "first_approve_status";
    $stage = "stage";
    $created_by = "created_by";
    $url = "hr/leave/leave_apply_list_all.php";
    $menuid = getMenuById($con, $url);
    /*
    $pending_count = gettotal_pendingcount($con, $maintable, $status, $stage, $menuid, '', $created_by, $histrytable);
    if ($pending_count[0] > 0) {
        $pcount = $pending_count[0];
    } else {
        $pcount = 0;
    }
    */
    //-------------- 06-03-2025
    $res= mysqli_query($con, "SELECT x.*, x.id AS x_id, z.fullname AS c_name, m.fullname AS r_name, y.id, y.lname, d.dept_name, o.organisation FROM hr_leave_app x JOIN mstr_emp z ON x.name = z.id JOIN hr_location y ON x.location = y.id JOIN hr_employee_service_register r ON x.srvc_id = r.id JOIN hr_department d ON r.department_id = d.id JOIN mstr_emp m ON r.reporting_person = m.id JOIN prj_organisation o ON r.org_nm = o.id AND x.first_approve_status IN ( '0','2')");
    $sl = 0;
    while ($fetch = mysqli_fetch_object($res)) {
        $stat = $fetch->first_approve_status;
        $stage_no = $fetch->stage;
        $dt = $fetch->created_on;
        $datefomat = getdateformat($con); //D-M-Y
        $dts = date($datefomat, strtotime($dt));
        $table = "hr_leave_app_history";
        $fieldname = "lv_id";
        $refid = $fetch->x_id;
        $refcolmn = "app_status";
        $getfield = "stage_remark";
        $empid = $fetch->created_by;
        $deptid = getdeptid($con, $empid);
        $approver_array = array();
        $project_id = '';
        $subproj_id = '';
        $request_amount ='';
        $employeeid = getapprover($con, $menuid, $stage_no, $stat, $project_id, $subproj_id, $deptid, $request_amount, $empid);
        $approver_array[] = $employeeid;
        // if ($lo_type == 'pending'){
            if (in_array(545, $approver_array)) {
                array_push($approver_array, 42);
            }
            if (in_array(1, $approver_array)) {
                array_push($approver_array, 42);
            }
            if (in_array(1, $approver_array)) {
                array_push($approver_array, 895);
            }
            if (in_array(1, $approver_array)) {
                array_push($approver_array, 12);
            }
            $employees = implode(",", $approver_array);
            $approver_values = explode(',', $employees);
    
            if (in_array($sessionid, $approver_values)) {
                $sl++;
            }
        // }
    }
    $pcount = $sl;
    //-------------- 06-03-2025
    $result_Hold = mysqli_query($con, "SELECT x.*,x.id as x_id,z.`fullname`, y.`id`, y.`lname` FROM `hr_leave_app` x,`mstr_emp` z ,`hr_location` y WHERE x.`name` = z.`id` AND x.`location`= y.`id` AND x.`first_approve_status`='4'AND x.`appr_by` = '$sessionid'");
    $total_Hold = mysqli_num_rows($result_Hold);


    $total = $pcount + $total_Hold;

    return $total;
}

function ttl_leavecan($con, $sessionid)
{
    $sessionid = $_SESSION['ERP_SESS_ID'];
    $maintable = "hr_leave_cancel";
    $histrytable = "hr_leave_cancel_history";
    $status = "first_approve_status";
    $stage = "stage";
    $created_by = "created_by";
    $url = "hr/leave/leave_cancel_list_all.php";
    $menuid = getMenuById($con, $url);
    /*
    $pending_count = gettotal_pendingcount($con, $maintable, $status, $stage, $menuid, '', $created_by, $histrytable);
    if ($pending_count[0] > 0) {
        $pcount = $pending_count[0];
    } else {
        $pcount = 0;
    }
    */
    
    //-------------- 06-03-2025
    $res= mysqli_query($con, "SELECT a.*,x.`lv_app_req`,x.`self_cnl_status`,x.`first_approve_status` AS first ,x.`stage` AS cl_stage,x.`created_by`,x.`unique_id` as x_uni,x.id as x_id,z.`fullname`, y.`id`, y.`lname` FROM `hr_leave_cancel` x,`hr_leave_app` a,`mstr_emp` z ,`hr_location` y WHERE  x.`lv_app_req`=a.`req_no` AND x.`created_by` = z.`id` AND a.`location`= y.`id` AND x.`first_approve_status` IN ('0','2')");
    $sl = 0;
    while ($fetch = mysqli_fetch_object($res)) {
        $stat = $fetch->first;
        $stage_no = $fetch->cl_stage;
        $dt = $fetch->created_on;
        $datefomat = getdateformat($con); //D-M-Y
        $dts = date($datefomat, strtotime($dt));
        $table = "hr_leave_cancel_history";
        $fieldname = "lv_id";
        $refid = $fetch->x_id;
        $refcolmn = "app_status";
        $getfield = "stage_remark";
        $empid = $fetch->created_by;
        $deptid = getdeptid($con, $empid);
        $approver_array = array();
        $project_id = '';
        $subproj_id = '';
        $request_amount ='';
        $employeeid = getapprover($con, $menuid, $stage_no, $stat, $project_id, $subproj_id, $deptid, $request_amount, $empid);
        $approver_array[] = $employeeid;
        // if ($lo_type == 'pending'){
            if (in_array(1, $approver_array)) {
                array_push($approver_array, 42);
            }
            if (in_array(1, $approver_array)) {
                array_push($approver_array, 895);
            }
            if (in_array(1, $approver_array)) {
                array_push($approver_array, 12);
            }
            $employees = implode(",", $approver_array);
            $approver_values = explode(',', $employees);
            if (in_array($sessionid, $approver_values)) {
                $sl++;
            }
        // }
    }
    $pcount = $sl;
    //-------------- 06-03-2025

    $result_Hold = mysqli_query($con, "SELECT a.*,x.`lv_app_req`,x.`self_cnl_status`,x.`first_approve_status` AS first ,x.`created_by`,x.id as x_id,z.`fullname`, y.`id`, y.`lname` FROM `hr_leave_cancel` x,`hr_leave_app` a,`mstr_emp` z ,`hr_location` y WHERE  x.`lv_app_req`=a.`req_no` AND x.`created_by` = z.`id` AND a.`location`= y.`id`AND x.`first_approve_status`='4'AND x.`appr_by` = '$sessionid'");
    $total_Hold = mysqli_num_rows($result_Hold);
    $total = $pcount + $total_Hold;
    return $total;
}

/*function ttl_attendance($con, $depts, $h_levels, $repo_prsns, $sessionid, $ldtt)
{

    $superadmin = array("42");
    if (in_array($_SESSION['ERP_SESS_ID'], $superadmin)) {

        $pndngatt = mysqli_query($con, "SELECT x.id FROM hr_attendance_mstr x, hr_department y, mstr_emp z, hr_employee_service_register k WHERE x.mstr_emp_id=z.id AND x.dept=y.id AND x.srvc_reg_id=k.id AND x.pdate > (SELECT IFNULL((SELECT LAST_DAY(CONCAT(`pyear`,'-',`pmonth`,'-','01')) as date FROM `hr_attendance_monthly_details` WHERE hr_attendance_monthly_details.mstr_id = x.mstr_emp_id ORDER BY date DESC LIMIT 1 ),'2023-01-01') AS date) AND (SELECT hr_employee_service_register.reporting_person FROM hr_employee_service_register WHERE hr_employee_service_register.id = x.srvc_reg_id) IN('$sessionid','1') AND ((x.in_status='2' AND x.in_app_status='0') OR (x.out_status='2' AND x.out_app_status='0' AND (x.in_app_status='1' OR x.in_app_status='2' OR x.in_app_status='3')))
UNION 
SELECT x.id FROM hr_attendance_mstr x, hr_department y, mstr_emp z, hr_employee_service_register k WHERE x.mstr_emp_id=z.id AND x.dept=y.id AND x.srvc_reg_id=k.id AND x.pdate > (SELECT IFNULL((SELECT LAST_DAY(CONCAT(`pyear`,'-',`pmonth`,'-','01')) as date FROM `hr_attendance_monthly_details` WHERE hr_attendance_monthly_details.mstr_id = x.mstr_emp_id ORDER BY date DESC LIMIT 1 ),'2023-01-01') AS date) AND ((x.in_status='2' AND x.in_app_status='2') OR (x.out_status='2' AND x.out_app_status='2'))");

        $pndngattrw = mysqli_num_rows($pndngatt);
    } else if ($repo_prsns > 0) {

        $pndngatt = mysqli_query($con, "SELECT x.id FROM hr_attendance_mstr x, hr_department y, mstr_emp z, hr_employee_service_register k WHERE x.mstr_emp_id=z.id AND x.dept=y.id AND x.srvc_reg_id=k.id AND x.pdate > (SELECT IFNULL((SELECT LAST_DAY(CONCAT(`pyear`,'-',`pmonth`,'-','01')) as date FROM `hr_attendance_monthly_details` WHERE hr_attendance_monthly_details.mstr_id = x.mstr_emp_id ORDER BY date DESC LIMIT 1 ),'2023-01-01') AS date) AND (SELECT hr_employee_service_register.reporting_person FROM hr_employee_service_register WHERE hr_employee_service_register.id = x.srvc_reg_id) = '$sessionid' AND ((x.in_status='2' AND x.in_app_status='0') OR (x.out_status='2' AND x.out_app_status='0' AND (x.in_app_status='1' OR x.in_app_status='2' OR x.in_app_status='3'))) ORDER BY x.id DESC");

        $pndngattrw = mysqli_num_rows($pndngatt);
    } else {
        $pndngattrw = 0;
    }

    return $pndngattrw;
}*/
function ttl_attendance($con, $sessionid)
{
  $sessionid = $_SESSION['ERP_SESS_ID'];
  $menuurl='hr/attendance/hr_attendance_aprvl.php';
  $menuid=getMenuById($con,$menuurl);
  $lstmnthdt =(new DateTime('first day of last month'))->format('Y-m-d');
  $query = "SELECT m.*, z.dept_name, y.fullname, k.reporting_person, p.organisation FROM hr_attendance_mstr x, hr_department z, mstr_emp y, hr_employee_service_register k, hr_attendance_manual_mstr m, prj_organisation p WHERE m.mstr_emp_id=y.id AND p.id=k.org_nm AND x.dept=z.id AND m.srvc_reg_id=k.id AND m.pdate >= '$lstmnthdt' AND m.pdate > (SELECT IFNULL((SELECT LAST_DAY(CONCAT(a.pyear,'-',a.pmonth,'-','01')) as date FROM hr_attendance_monthly_details a, hr_attendance_appr_details b WHERE a.unique_id = b.hamd_req_id AND a.mstr_id = '" . $_SESSION['ERP_SESS_ID'] . "' AND b.m_actn='1' ORDER BY date DESC LIMIT 1),'2023-01-01') AS date) AND m.mstr_emp_id = x.mstr_emp_id AND m.pdate = x.pdate AND (((m.in_status='2' AND (m.in_app_status='0' OR m.in_app_status='2')) AND ((m.out_status ='1' OR m.out_status = '2' OR m.out_status='0') AND (m.out_app_status = '8' OR m.out_app_status = '0' OR m.out_app_status = '1')) ) OR (((m.in_status ='1' OR m.in_status = '2' OR m.in_status='0') AND (m.in_app_status = '8' OR m.in_app_status = '0' OR m.in_app_status = '6' OR m.in_app_status = '1')) AND (m.out_status='2' AND (m.out_app_status='0' OR m.out_app_status='2')))) ORDER BY m.`pdate` DESC";

  $result = mysqli_query($con,$query);
  $cntapprvrs = 0;

  while($fetchp=mysqli_fetch_object($result)){

    if ($fetchp->in_status == '2' && $fetchp->out_status == '2') {

      if ($fetchp->in_app_status == '6' && ($fetchp->out_app_status == '0' || $fetchp->out_app_status == '2')) {
          $stat = $fetchp->out_app_status;
          $stage = $fetchp->out_stage;
      }
      elseif ($fetchp->in_app_status == '8' || $fetchp->in_app_status == '1') {
          $stat = $fetchp->out_app_status;
          $stage = $fetchp->out_stage;
      } 
      elseif ($fetchp->in_app_status != '8' && $fetchp->in_app_status != '1') {
          $stat = $fetchp->in_app_status;
          $stage = $fetchp->in_stage;
      }

    } elseif ($fetchp->in_status == '2' && $fetchp->in_app_status != '') {
        $stat = $fetchp->in_app_status;
        $stage = $fetchp->in_stage;

    } elseif ($fetchp->out_status == '2' && $fetchp->out_app_status != '') {
        $stat = $fetchp->out_app_status;
        $stage = $fetchp->out_stage;
    }
    $raised_by = $fetchp->mstr_emp_id;
    $deptid = getdeptid($con, $raised_by);
    $prj_id=$subprj_id=$requestamt='';

    $approval_sqry = mysqli_query($con, "SELECT * FROM module_approval_matrix WHERE menu_id = '$menuid'");
    $getapproval = mysqli_fetch_object($approval_sqry);
    $parent_id = $getapproval->id;

    $approval_sqrydtls = mysqli_query($con, "SELECT * FROM module_approval_matrix_details WHERE parent_id = '$parent_id' AND stage_no > '$stage' ORDER BY stage_no ASC LIMIT 1");
    $getapprovaldtls = mysqli_fetch_object($approval_sqrydtls);
    $empdtls = [];

    if (isset($getapprovaldtls->emp_type) && $getapprovaldtls->emp_type == 'RA') {
      $splrsql = mysqli_query($con, "SELECT y.`auth_emp_id` FROM `hr_department` x, `module_set_reporting_auth` y WHERE y.`abbreviation`='$getapprovaldtls->emp_type' AND y.`auth_dept`=x.id AND y.`emp_id`='$raised_by' AND y.`auth_dept`='$deptid'");
      $emplid = [];
      foreach($splrsql as $value) {
          $emplid[] = $value['auth_emp_id'];
      }

      if (in_array(1, $emplid)) {
          array_push($emplid, 42);
      }

      $employeeid = implode(",", $emplid);
      $empdtls = explode(',', $employeeid);

    } elseif (isset($getapprovaldtls->emp_type) && $getapprovaldtls->emp_type !== 'RA') {

      $action_button_show = checkbutton($con,$menuid,$stage,$stat,'','',$deptid,'','','','','','',$raised_by);

      $empdtls = explode(',',$action_button_show);
    } else {

      $approval_sqrydtls = mysqli_query($con,"SELECT * FROM module_approval_matrix_details WHERE parent_id = '$parent_id' AND Stage_no = 0");
      $getapprovaldtls = mysqli_fetch_object($approval_sqrydtls);
      $dtlsparentid = $getapprovaldtls->id;
      $employeeid = [];
      if($getapprovaldtls->emp_type == 'IN'){

      $approval_empdtls = mysqli_query($con,"SELECT * FROM module_approval_employee_details WHERE parent_id = '$dtlsparentid'");

      $emplid = array();

      while ($row = mysqli_fetch_object($approval_empdtls)) {
          $emplid[] = $row->emp_id;
      }

      $employeeid[] = implode(",", $emplid);

      }else{
      $employeeid[] = getEmpIdAprv($con,$getapprovaldtls->emp_type,$project_id='',$subproj_id='',$deptid,$raised_by);    
      }
      if($getapprovaldtls->emp_type == 'RA' ){
          if (in_array(1, $employeeid)) {
            array_push($employeeid, 42);
          }
          $employees = implode(",", $employeeid);
          $empdtls = explode(',', $employees);
      } else { 
          $employees = implode(",", $employeeid);
          $empdtls = explode(',', $employees);
      }
    }
  
    if (in_array($sessionid, $empdtls) && ($stat == 0 || $stat == 2)) {
    $cntapprvrs ++;
    }
  }
 return $cntapprvrs;
}
function ttl_resignation($con, $sessionid, $depts, $h_levels)
{
    if ($h_levels == '1' && $depts == '11') {
        $sql_ftchresig = mysqli_query($con, "SELECT x.*, y.fullname, k.dept_name, l.lname FROM `fin_fnf` x, `mstr_emp` y, `hr_employee_service_register` z, `hr_department` k, `hr_location` l,`hr_fin_fnf_appr` m WHERE x.`emp`=y.`id` AND x.srvc_reg_id=z.id AND z.department_id = k.id AND z.location_id=l.id AND x.id=m.fin_fnf_id AND m.`appr_status`='0' order by x.`created_on` DESC");
        $sql_ftchresigrw = mysqli_num_rows($sql_ftchresig);
    }

    return $sql_ftchresigrw;
}
function ttl_attendanceprocessing($con, $depts, $h_levels)
{
    $sesid = array("1", "42", "12");
    if ($depts == 11 && $h_levels == 1) {
        $result = mysqli_query($con, "select MAX(id),fyear,fmonth,l_id,l_type,hr_actn,f_actn,m_actn,hr_msg,f_msg,m_msg,hrmsg_on,fmsg_on,mmsg_on,hrmsg_by,fmsg_by,mmsg_by from hr_attendance_appr_details WHERE (hr_actn='0' AND f_actn='0' AND m_actn='0') GROUP BY hamd_req_id order by id desc LIMIT 1");
        //echo "select MAX(id),fyear,fmonth,l_id,l_type,hr_actn,f_actn,m_actn,hr_msg,f_msg,m_msg,hrmsg_on,fmsg_on,mmsg_on,hrmsg_by,fmsg_by,mmsg_by from hr_attendance_appr_details WHERE (hr_actn='0' AND f_actn='0' AND m_actn='0') GROUP BY hamd_req_id order by id desc LIMIT 1";
        //echo mysqli_error($con);
        $attprocessingcount = mysqli_num_rows($result);
    }
    //Condition for Finance.
    else if ($depts == 2 && $h_levels == 1) {

        //$result = mysqli_query($con,"select * from (select MAX(id) from hr_attendance_appr_details WHERE (hr_actn='1' OR f_actn='0' OR m_actn='0') order by hamd_req_id,id desc LIMIT 1) x group by hamd_req_id");
        $result = mysqli_query($con, "select MAX(id),fyear,fmonth,l_id,l_type,hr_actn,f_actn,m_actn,hr_msg,f_msg,m_msg,hrmsg_on,fmsg_on,mmsg_on,hrmsg_by,fmsg_by,mmsg_by from hr_attendance_appr_details WHERE (hr_actn='1' AND f_actn='0' AND m_actn='0') GROUP BY hamd_req_id order by id desc LIMIT 1");
        //echo "select MAX(id),fyear,fmonth,l_id,l_type,hr_actn,f_actn,m_actn,hr_msg,f_msg,m_msg,hrmsg_on,fmsg_on,mmsg_on,hrmsg_by,fmsg_by,mmsg_by from hr_attendance_appr_details WHERE (hr_actn='1' AND f_actn='0' AND m_actn='0') GROUP BY hamd_req_id order by id desc LIMIT 1";
        $attprocessingcount = mysqli_num_rows($result);
    }
    //Condition for Super Admin.

    else if (in_array($_SESSION['ERP_SESS_ID'], $sesid)) {
        //$result = mysqli_query($con,"select * from (select MAX(id) from hr_attendance_appr_details WHERE (hr_actn='1' OR f_actn='1' OR m_actn='0') order by hamd_req_id,id desc LIMIT 1) x group by hamd_req_id");
        $result = mysqli_query($con, "select MAX(id),fyear,fmonth,l_id,l_type,hr_actn,f_actn,m_actn,hr_msg,f_msg,m_msg,hrmsg_on,fmsg_on,mmsg_on,hrmsg_by,fmsg_by,mmsg_by from hr_attendance_appr_details WHERE (hr_actn='1' AND f_actn='1' AND m_actn='0') GROUP BY hamd_req_id order by id desc LIMIT 1");
        //echo '3';
        $attprocessingcount = mysqli_num_rows($result);
    } else {
        $attprocessingcount = 0;
    }
    return $attprocessingcount;
}

function ttl_salaryprocessing($con, $sessionid)
{
    if (in_array($_SESSION['ERP_SESS_ID'], array('584'))) {



        $penresult = mysqli_query($con, "SELECT * FROM `hr_employee_salary_processing` WHERE `status` = '1' AND `f_appr` = '0'");
    } else if (in_array($_SESSION['ERP_SESS_ID'], array('1', '42'))) {



        $penresult = mysqli_query($con, "SELECT * FROM `hr_employee_salary_processing` WHERE `status` = '1' AND `f_appr` = '2'");
    } else if (in_array($_SESSION['ERP_SESS_ID'], array('24'))) {



        $penresult = mysqli_query($con, "SELECT * FROM `hr_employee_salary_processing` WHERE `status` = '1' AND `f_appr` = '1'");
    }

    $salprocessingcount = mysqli_num_rows($penresult);

    return $salprocessingcount;
}

function ttl_mnuf_attendance($con, $sessionid)
{


    $url = 'hr/mng_emp_attendance.php';
    $menuid = getMenuById($con, $url);
    $maintable = "hr_mnuf_attendance_processing";
    $field = "status_action";
    $field2 = "apprval_flag";
    $total_mnuf_attendance = gettotal_pendingcount($con, $maintable, $field, $field2, $menuid);
    return $total_mnuf_attendance[0];
}

function ReportingorNot($con, $sessionid)
{
    //Fetching data for dynamic access.

    $fetchdatareport = mysqli_query($con, "SELECT COUNT(*) as num FROM hr_employee_service_register WHERE reporting_person='$sessionid'");
    $fetchdatareportrs = mysqli_fetch_object($fetchdatareport);
    return $fetchdatareportrs->num;
}
function ttl_hr($con, $depts, $sessionid, $loc_typs, $h_levels, $repo_prsns, $supadm, $loc_ids, $ldtt)
{
    //ADDED BY SMITA...START edit by SUBHANKAR TRIPATHY
    $odpending = ttl_odaprv($con, $sessionid);
    $outodpending = ttl_outodaprv($con, $sessionid);
    $odleavepending = ttl_odleaveaprv($con, $sessionid);
    $arrearattpending = arrearattpending($con, $sessionid);
    $wfhappending = wfhappending($con, $sessionid);
    $wfhrecappending = wfhrecappending($con, $sessionid);
    $dprallpending = dprallpending($con, $sessionid);
    $dprcnclrelaxpending = dprcnclrelaxpending($con, $sessionid);
    $bonuspending = bonuspending($con, $sessionid);

    if ($_SESSION['ERP_SESS_ID'] == '24' || $_SESSION['ERP_SESS_ID'] == '312') {
        $odleavependinghr = ttl_odleaveaprvhr($con, $sessionid);
    } else {
        $odleavependinghr = 0;
    }
    // $manpaprvpending = ttl_manpreqaprv($con,$sessionid);

    //***** Satya
    $jd_total =  ttl_jdtotal($con, $sessionid);
    $manpaprvpending =  ttl_manpreqaprv($con, $sessionid);
    $cancelmanpaprvpending = ttl_cancelmanpreqaprv($con, $sessionid);
    //***** Satya


        $onboardingpendingaprv = ttl_onboardaprv($con, $sessionid);
        $docverification =  ttl_docvrfyaprv($con,$sessionid);
        
    /*
            if($_SESSION['ERP_SESS_ID'] == '24'){
              $manpaprvpending1 = ttl_manpreqaprv($con,$sessionid);
              $manpaprvpending2 = ttl_jd1($con,$sessionid);
              $manpaprvpending = $manpaprvpending1 + $manpaprvpending2;
            }
            else {
              $manpaprvpending = 0;
            }

            if($_SESSION['ERP_SESS_ID'] == '1'){
              $jd_total1 =  ttl_manpreqaprv2($con,$sessionid);
              $jd_total2 =  ttl_jd2($con,$sessionid);
              $jd_total = $jd_total1 + $jd_total2;
            }
            else {
              $jd_total = 0;
            }
            */

    if ($_SESSION['ERP_SESS_ID'] == '24' || $_SESSION['ERP_SESS_ID'] == '312') {
        $lvassignpendingaprv = ttl_lvassignaprv($con, $sessionid);
    } else {
        $lvassignpendingaprv = 0;
    }

    $ttlpromotioncntval = ttl_promotion($con, $sessionid);
    $ttlincrementcntval =  ttl_increment($con, $sessionid);
    $ttltransfercntval  =  ttl_transfer($con, $sessionid);
    $ttltaxdeductioncntval  =  ttl_taxdeduct($con, $sessionid);
    $ttlfullnfinalcntval  =  ttl_fullnfinal($con, $sessionid);

    //ADDED BY SMITA...END
    $lnadv = ttl_loanadv($con, $depts, $sessionid, $h_levels, $supadm);
    $saladv = ttl_salaryadv($con, $depts, $sessionid, $h_levels, $supadm);
    $asetfin = ttl_assetfin($con, $depts, $sessionid, $h_levels, $supadm);
    $othrdducn = ttl_otherdduc($con, $sessionid);
    $lvapply = ttl_leaveapp($con, $sessionid);
    $lvcancel = ttl_leavecan($con, $sessionid);
    $attendanceapr = ttl_attendance($con, $sessionid);
    $resignation = ttl_resignation($con, $sessionid, $depts, $h_levels);
    $attprocessing = ttl_attendanceprocessing($con, $depts, $h_levels);
    $salprocessing = ttl_salaryprocessing($con, $sessionid);
    $mnuf_attendance = ttl_mnuf_attendance($con, $sessionid);

    $ttlhr = $lnadv + $saladv + $asetfin + $othrdducn + $lvapply + $lvcancel + $attendanceapr + $odpending + $outodpending + $odleavepending + $odleavependinghr + $manpaprvpending + $cancelmanpaprvpending + $onboardingpendingaprv + $lvassignpendingaprv + $ttlpromotioncntval + $ttlincrementcntval + $ttltransfercntval + $ttltaxdeductioncntval + $resignation + $attprocessing + $jd_total + $salprocessing + $ttlfullnfinalcntval + $arrearattpending + $wfhappending + $wfhrecappending + $mnuf_attendance + $dprallpending + $bonuspending + $dprcnclrelaxpending +$docverification;

    return $ttlhr;
}

//HR Section Ends Here...........

//Start of Tender Section......

function tendRequests($con, $sessionid)
{
    $searchs = allTendSearchingReq($con, $sessionid);
    $techbids = allTendTechBiddingReq($con, $sessionid);
    $costs = allTendCostingReq($con, $sessionid);
    $tests = allTendTestingReq($con, $sessionid);
    $orderentry = orderentrycount($con, $sessionid);

    $alltendaprvls = $searchs + $techbids + $costs + $tests + $orderentry;
    if ($alltendaprvls != 0) {
        return $alltendaprvls;
    }
}
function allTendSearchingReq($con, $sessionid)
{

    $sql = mysqli_query($con, "SELECT x.*, x.id as srchid, y.* FROM `tend_searching` x, `tend_final_approval` y WHERE x.`tndrnum`=y.`tndrnum` AND y.`fmtype`='Searching' AND x.`id`=y.`fmid` AND x.`approval_stage`=y.`aprvlstg` AND x.`final_approval`='0'  AND y.`empid`='$sessionid' AND x.`status`='1' ORDER BY x.`id` DESC");
    $totaltendsearchreqs = mysqli_num_rows($sql);


    if ($totaltendsearchreqs != 0) {
        return $totaltendsearchreqs;
    }
}

function allTendTechBiddingReq($con, $sessionid)
{
    if ($_SESSION['ERP_SESS_ID'] == 42) {
        $qryp = "y.`empid`='1'";
    } else {
        $qryp = "y.`empid`= '$sessionid'";
    }
    $apprvqr = mysqli_query($con, "SELECT * FROM `tend_approval_matrix` WHERE `aprv_form`='Tech Bidding' AND `status`='1'");
    $getemp = mysqli_fetch_object($apprvqr);
    if ($getemp->thstgemp != $_SESSION['ERP_SESS_ID']) {
        $sql = mysqli_query($con, "SELECT x.*, x.id as tbdid, y.* FROM `tend_techbid` x, `tend_final_approval` y,`mstr_emp` m WHERE x.`tndrnum`=y.`tndrnum` AND y.`fmtype`='Tech Bidding' AND m.`id` = x.`bidengg` AND x.`id`=y.`fmid` AND x.`approval_stage`=y.`aprvlstg` AND x.`bid_status` !='2'  AND(x.`final_approval`='0' OR x.`final_approval`='1') AND x.`approval_stage` != '4' AND y.`status`='0' AND $qryp AND x.`status`='1' AND m.`status` = '1' ORDER BY x.`created_on` DESC");
    } else {
        // This will show only 3rd stage and bid pending stage to k.k sir
        $sql = mysqli_query($con, "SELECT x.*, x.id as tbdid, y.* FROM `tend_techbid` x, `tend_final_approval` y,`mstr_emp` m WHERE x.`tndrnum`=y.`tndrnum` AND y.`fmtype`='Tech Bidding' AND m.`id` = x.`bidengg` AND x.`id`=y.`fmid` AND x.`approval_stage`= y.`aprvlstg`  AND x.`bid_status` !='2'  AND (x.`final_approval`='0' OR x.`final_approval`='1') AND y.`aprvlstg` IN ('3','4') AND (y.`status`='0') AND $qryp AND x.`status`='1' AND m.`status` = '1' ORDER BY x.`created_on` DESC");
    }
    // $sql = mysqli_query($con, "SELECT x.*, x.id as tbdid, y.* FROM `tend_techbid` x, `tend_final_approval` y WHERE x.`tndrnum`=y.`tndrnum` AND y.`fmtype`='Tech Bidding' AND x.`id`=y.`fmid` AND x.`approval_stage`=y.`aprvlstg` AND (x.`final_approval`='0' OR x.`final_approval`='1') AND y.`status`='0' AND y.`empid`='$sessionid' AND x.`status`='1' ORDER BY x.`created_on` DESC");
    $totaltendtechbidreqs = mysqli_num_rows($sql);
    if ($totaltendtechbidreqs != 0) {
        return $totaltendtechbidreqs;
    }
}
function allTendCostingReq($con, $sessionid)
{
    if ($_SESSION['ERP_SESS_ID'] == 42) {
        $qryp = "y.`empid`='1'";
    } else {
        $qryp = "y.`empid`= '$sessionid'";
    }

    $sql = mysqli_query($con, "SELECT x.*, x.id as cstid, y.* FROM `tend_costing` x, `tend_final_approval` y WHERE x.`tndrnum`=y.`tndrnum` AND y.`fmtype`='Costing' AND x.`id`=y.`fmid` AND x.`approval_stage`=y.`aprvlstg` AND x.`final_approval`='0' AND y.`status`='0' AND $qryp AND x.`status`='1' ORDER BY x.`created_on` DESC");
    $totaltendcostreqs = mysqli_num_rows($sql);
    if ($totaltendcostreqs != 0) {
        return $totaltendcostreqs;
    }
}
function allTendTestingReq($con, $sessionid)
{
    if ($_SESSION['ERP_SESS_ID'] == 42) {
        $qryp = "y.`empid`='1'";
    } else {
        $qryp = "y.`empid`= '$sessionid'";
    }

    $sql = mysqli_query($con, "SELECT x.*, x.id as tstid, y.* FROM `tend_testing` x, `tend_final_approval` y, `tend_techbid` z WHERE x.`tndrnum`=y.`tndrnum` AND y.`fmtype`='Testing' AND x.`id`=y.`fmid` AND x.`approval_stage`=y.`aprvlstg` AND x.`final_approval`='0' AND y.`status`='0' AND $qryp AND x.`status`='1' AND  x.`unique_code`=z.`unique_code` ORDER BY x.`created_on` DESC");
    $totaltendtestreqs = mysqli_num_rows($sql);
    if ($totaltendtestreqs != 0) {
        return $totaltendtestreqs;
    }
}
function orderentrycount($con, $sessionid)
{
    $status_acess_loi = mysqli_query($con, "SELECT * FROM `tend_approval_matrix` WHERE `aprv_form` = 'Order Entry LOI'");
    $loi_acess = mysqli_fetch_object($status_acess_loi);

    $status_acess_loa = mysqli_query($con, "SELECT * FROM `tend_approval_matrix` WHERE `aprv_form` = 'Order Entry LOA'");
    $loa_acess = mysqli_fetch_object($status_acess_loa);

    $status_acess_ga = mysqli_query($con, "SELECT * FROM `tend_approval_matrix` WHERE `aprv_form` = 'Order Entry Agreement'");
    $ag_acess = mysqli_fetch_object($status_acess_ga);
    $sId = '';
    if ($loi_acess->thstgem == 1 || $loa_acess->thstgemp == 1 || $ag_acess->thstgemp == 1) {
        $sId = '42';
    }
    if (in_array($sessionid, array("$loi_acess->frstgemp", "$loi_acess->scstgemp", "$loi_acess->thstgemp", "$loa_acess->frstgemp", "$loa_acess->scstgemp", "$loa_acess->thstgemp", "$ag_acess->frstgemp", "$ag_acess->scstgemp", "$ag_acess->thstgemp", $sId))) {
        $sql = "SELECT * FROM tend_orderentry WHERE status != '1'";
        $result = mysqli_query($con, $sql);
        $orderentry = mysqli_num_rows($result);
        return $orderentry;
    }
}
//End of Tender Section......

//Start of NBI Section......

function nbiRequests($con, $sessionid)
{
    $searchs = allnbiSearchingReq($con, $sessionid);
    $techbids = allnbiTechBiddingReq($con, $sessionid);
    $costs = allnbiCostingReq($con, $sessionid);
    $tests = allnbiTestingReq($con, $sessionid);

    $allnbiaprvls = $searchs + $techbids + $costs + $tests;
    if ($allnbiaprvls != 0) {
        return $allnbiaprvls;
    }
}

function allnbiSearchingReq($con, $sessionid)
{

    $sql = mysqli_query($con, "SELECT x.*, x.id as srchid, y.* FROM `nbi_searching` x, `nbi_final_approval` y WHERE x.`nbinum`=y.`nbinum` AND y.`fmtype`='Searching' AND x.`id`=y.`fmid` AND x.`approval_stage`=y.`aprvlstg` AND x.`final_approval`='0'  AND y.`empid`='$sessionid' AND x.`status`='1' ORDER BY x.`id` DESC");
    $totaltendsearchreqs = mysqli_num_rows($sql);
    if ($totaltendsearchreqs != 0) {
        return $totaltendsearchreqs;
    }
}

function allnbiTechBiddingReq($con, $sessionid)
{

    $sql = mysqli_query($con, "SELECT x.*, x.id as tbdid, y.* FROM `nbi_techbid` x, `nbi_final_approval` y WHERE x.`nbinum`=y.`nbinum` AND y.`fmtype`='Tech Bidding' AND x.`id`=y.`fmid` AND x.`approval_stage`=y.`aprvlstg` AND (x.`final_approval`='0' OR x.`final_approval`='1') AND y.`status`='0' AND y.`empid`='$sessionid' AND x.`status`='1' ORDER BY x.`created_on` DESC");
    $totaltendtechbidreqs = mysqli_num_rows($sql);
    if ($totaltendtechbidreqs != 0) {
        return $totaltendtechbidreqs;
    }
}
function allnbiCostingReq($con, $sessionid)
{

    $sql = mysqli_query($con, "SELECT x.*, x.id as cstid, y.* FROM `nbi_costing` x, `nbi_final_approval` y WHERE x.`nbinum`=y.`nbinum` AND y.`fmtype`='Costing' AND x.`id`=y.`fmid` AND x.`approval_stage`=y.`aprvlstg` AND x.`final_approval`='0' AND y.`status`='0' AND y.`empid`='$sessionid' AND x.`status`='1' ORDER BY x.`created_on` DESC");
    $totaltendcostreqs = mysqli_num_rows($sql);
    if ($totaltendcostreqs != 0) {
        return $totaltendcostreqs;
    }
}
function allnbiTestingReq($con, $sessionid)
{

    $sql = mysqli_query($con, "SELECT x.*, x.id as tstid, y.* FROM `nbi_testing` x, `nbi_final_approval` y, `nbi_techbid` z WHERE x.`nbinum`=y.`nbinum` AND y.`fmtype`='Testing' AND x.`id`=y.`fmid` AND x.`approval_stage`=y.`aprvlstg` AND x.`final_approval`='0' AND y.`status`='0' AND y.`empid`='$sessionid' AND x.`status`='1' AND  x.`unique_code`=z.`unique_code` ORDER BY x.`created_on` DESC");
    $totaltendtestreqs = mysqli_num_rows($sql);
    if ($totaltendtestreqs != 0) {
        return $totaltendtestreqs;
    }
}

//End of NBI Section......

//Start of Purchase Section......

function purRequests($con, $sessionid)
{
    $ratereq = allPurRateReq($con, $sessionid);
    $cs = allPurCsReq($con, $sessionid);
    $poterm = allPurPoTermReq($con, $sessionid);
    $poreplan = ttl_poreplan($con, $sessionid);
    $mrn = allPurMrnReq($con,$sessionid);
    $poacceptance = allPurPoAcceptanceReq($con,$sessionid);
    $vendorassn = ttl_vendorassn($con,$sessionid);



    $allpuraprvls = $ratereq + $cs + $poterm + $poreplan + $mrn + $poacceptance + $vendorassn;
    if ($allpuraprvls != 0) {
        return $allpuraprvls;
    }
}
function totalRateReq($con, $sessionid)
{

    //$result = mysqli_query($con,"SELECT x.* FROM `pur_rate_request` x,`prj_project`y,`mstr_emp` z,`mstr_rate_rqst_type` a,`mstr_rate_rqst_stg_aaprvl` b WHERE x.`prj_id`=y.`id` AND x.`req_rr_by_id`=z.`id` AND x.`status`='1' AND a.`unique_id`=b.`unique_id` AND x.`prj_type`=a.`id` AND b.`stage_nm`=x.`next_stage` AND b.`apprvl_emp_id`='$sessionid' AND x.`cncl_flag`= '0' ORDER BY x.`id` DESC");

    //$result =  mysqli_query($con, "SELECT x.`id` FROM `pur_rate_request` x,`prj_project` y,`mstr_emp` z,`mstr_rate_rqst_type` a,`mstr_rate_rqst_stg_aaprvl` b WHERE x.`prj_id`=y.`id` AND x.`req_rr_by_id`=z.`id` AND x.`status`='1' AND a.`unique_id`=b.`unique_id` AND x.`prj_type`=a.`id` AND b.`stage_nm`=x.`next_stage` AND b.`apprvl_emp_id`='$sessionid' AND x.`cncl_flag`= '0' AND  x.`no_of_stgs` <> x.`current_no_of_stages` GROUP BY x.`req_no_rr`");

$url1 = "purchase/panel/pending_rate_rqst.php?id=1";
        $url3 = "purchase/panel/pending_rate_rqst.php?id=3";
        $url4 = "purchase/panel/pending_rate_rqst.php?id=4";
        $url5 = "purchase/panel/pending_rate_rqst.php?id=5";
        $url6 = "purchase/panel/pending_rate_rqst.php?id=6";
        $url7 = "purchase/panel/pending_rate_rqst.php?id=7";
        
        
                                $menuid1 = getMenuById($con, $url1);
                                $menuid3 = getMenuById($con, $url3);
                                $menuid4 = getMenuById($con, $url4);
                                $menuid5 = getMenuById($con, $url5);
                                $menuid6 = getMenuById($con, $url6);
                                $menuid7 = getMenuById($con, $url7);
                                $maintable = "pur_rate_request";
                                $field = "final_approve";
                                $field2 = "apprval_flag";
                                $historytable="pur_rate_request_apprvl";
                                $typefield = "prj_type";
                                $typevalue1='1';
                                $typevalue3='3';
                                $typevalue4='4';
                                $typevalue4='4';
                                $typevalue6='6';
                                $typevalue4='7';

                              
                                $cnt_pend1 = gettotal_pendingcount($con, $maintable, $field, $field2, $menuid1, '', 'req_rr_by_id', 'sp_id', $typefield, $typevalue1, $historytable, 'rate_req_id', 'approved_by', 'act_status','id','final_amount'); 
                                $cnt_pend3 = gettotal_pendingcount($con, $maintable, $field, $field2, $menuid3, '', 'req_rr_by_id', 'sp_id', $typefield, $typevalue3, $historytable, 'rate_req_id', 'approved_by', 'act_status','id','final_amount');
                                $cnt_pend4 = gettotal_pendingcount($con, $maintable, $field, $field2, $menuid4, '', 'req_rr_by_id', 'sp_id', $typefield, $typevalue4, $historytable, 'rate_req_id', 'approved_by', 'act_status','id','final_amount');
                                $cnt_pend5 = gettotal_pendingcount($con, $maintable, $field, $field2, $menuid5, '', 'req_rr_by_id', 'sp_id', $typefield, $typevalue5, $historytable, 'rate_req_id', 'approved_by', 'act_status','id','final_amount');
                                $cnt_pend6 = gettotal_pendingcount($con, $maintable, $field, $field2, $menuid6, '', 'req_rr_by_id', 'sp_id', $typefield, $typevalue6, $historytable, 'rate_req_id', 'approved_by', 'act_status','id','final_amount');
                                $cnt_pend7 = gettotal_pendingcount($con, $maintable, $field, $field2, $menuid7, '', 'req_rr_by_id', 'sp_id', $typefield, $typevalue7, $historytable, 'rate_req_id', 'approved_by', 'act_status','id','final_amount');
                                $totalpurratereqs = $cnt_pend1[0] + $cnt_pend3[0] + $cnt_pend4[0] + $cnt_pend5[0] + $cnt_pend6[0] + $cnt_pend7[0];


    //$totalpurratereqs = mysqli_num_rows($result);
    if ($totalpurratereqs != 0) {
        return $totalpurratereqs;
    }
}

function allPurRateReq($con,$sessionid){
    $ratereq = totalRateReq($con,$sessionid);
    $rechkratereq =totalRateRechkReq($con,$sessionid);
    $allpurratereq = $ratereq + $rechkratereq;

    if($allpurratereq!=0){return $allpurratereq;}
  }
  function totalRateRechkReq($con,$sessionid){
    $result2_qry = mysqli_query($con, "SELECT `id` FROM `pur_rate_request` WHERE `status`='1' AND `current_stage` = 'Rechecked' AND `req_rr_by_id`='$sessionid' AND `cncl_flag`= '0' AND `no_of_stgs` <> `current_no_of_stages` GROUP BY `req_no_rr`");
                  $allpurraterechkreq = mysqli_num_rows($result2_qry);
                  if($allpurraterechkreq!=0){return $allpurraterechkreq;}

  }

function totalCsReq($con, $sessionid)
{

    /*$result = mysqli_query($con,"SELECT x.*,y.`pname` FROM `prj_cs_approval` x, `prj_project` y  WHERE x.`prjct_id`=y.`id` AND x.`status`='1' ORDER BY x.`id` DESC");
    $totalpurcsreqs = 0;
    while ($fetch=mysqli_fetch_object($result)) {
    if(($fetch->canceled_flag != 1 && $fetch->apprval_flag == 1 && ($sessionid == 82) ) || ($fetch->canceled_flag != 1 && $fetch->apprval_flag == 2 && ($sessionid == 16 || $sessionid==202 || $sessionid==6 || $sessionid==74) ) || ($fetch->canceled_flag != 1 && $fetch->apprval_flag == 3 && ($sessionid == 1 || $sessionid == 12 || $sessionid==74) ) )    {

    $totalpurcsreqs = $totalpurcsreqs + 1;
    }
}

    if($totalpurcsreqs!=0){return $totalpurcsreqs;}*/
    $url = 'purchase/panel/comparison_statement_rqst.php';
    $menuid = getMenuById($con, $url);
    $maintable = "prj_cs_approval";
    $field = "status";
    $field2 = "apprval_flag";
    //$totalpurcsreqs = gettotal_pendingcount($con, $maintable, $field, $field2, $menuid);
    $totalpurcsreqs = gettotal_pendingcount($con,$maintable,$field,$field2,$menuid,'','raised_by_id','sp_id','','','prj_cs_approval_msg','rfq_no', 'prsn_id', 'act_status','rfq_no');
    return $totalpurcsreqs[0];
}
function allPurCsReq($con,$sessionid){
    $csreq = totalCsReq($con,$sessionid);
    $rechkcsreq =totalPurCsRechkReq($con,$sessionid);
    $allpurcsreq = $csreq + $rechkcsreq;

    if($allpurcsreq!=0){return $allpurcsreq;}
  }
  function totalPurCsRechkReq($con,$sessionid){
    $result3_qry =mysqli_query($con, "SELECT x.`id` FROM `prj_rfq` x, `prj_cs_approval` b, (SELECT `act_status`, `rfq_no` FROM `prj_cs_approval_msg` WHERE `id` IN (SELECT MAX(`id`) FROM `prj_cs_approval_msg` GROUP BY `rfq_no`)) c WHERE b.`rechecked_flag`='1' AND b.`canceled_flag` = '0' AND x.`rfq_no`=b.`rfq_no` AND c.`rfq_no` = x.`rfq_no` AND b.`raised_by_id` = '$sessionid'");
                                                $allpurcsrechkreq =mysqli_num_rows($result3_qry);
                                                if($allpurcsrechkreq!=0){return $allpurcsrechkreq;}

  }
function totalPoTermReq($con, $sessionid)
{



    /*$totalpurpotermreqs = 0;

    $result = mysqli_query($con,"SELECT x.*,y.`pname`,DATE(x.created_on) as cdate,a.`supplier_name`,b.`rfrnce` FROM `pur_po_terms` x, `prj_project` y,`prj_supplier` a,`prj_quotation` b WHERE x.`prj_id` = y.`id` AND x.`quotn_id` = b.`quote_no`  AND x.`supl_name`=a.`id`  AND x.`status` = '1' AND x.`recheck_flag` = '0' ORDER BY x.`created_on` DESC");

    while ($fetch=mysqli_fetch_object($result)) {

     if(($fetch->stg1_approve == '0' && ($sessionid == 16 || $sessionid == 6) ) || ($fetch->stg2_approve == '0' && $fetch->stg1_approve == '1' && $sessionid == 23 ) || ($fetch->final_approve == '0' && $fetch->stg2_approve == '1' && ($sessionid == 1 || $sessionid == 12 ) ) )    {
      $totalpurpotermreqs++;

    }
  }

if($totalpurpotermreqs!=0){return $totalpurpotermreqs;}*/
    $url = 'purchase/panel/view_po_terms.php';
    $menuid = getMenuById($con, $url);
    $maintable = "pur_po_terms";
    $field = "final_approve";
    $field2 = "apprval_flag";
    $historytable = "prj_po_term_approval_msg";
    $typefield = "status";
    $typevalue = "1";
    //$totalpurpotermreqs = gettotal_pendingcount($con,$maintable,$field,$field2,$menuid);
    //$totalpurpotermreqs = gettotal_pendingcount($con,$maintable,$field,$field2,$menuid,'',$sessionid,$historytable,$typefield,$typevalue);
    $totalpurpotermreqs = gettotal_pendingcount($con, $maintable, $field, $field2, $menuid, 'prj_id', 'maker_id', '', $typefield, $typevalue, $historytable, 'quote_no', 'prsn_id', 'act_status','quotn_id','po_amnt');
    
    return $totalpurpotermreqs[0];
}

function allPurPoTermReq($con,$sessionid){
    $potermreq = totalPoTermReq($con,$sessionid);
    $rechkpotermreq =totalPurPoTermRechkReq($con,$sessionid);
    $allpurpotermreq = $potermreq + $rechkpotermreq;
     if($allpurpotermreq!=0){return $allpurpotermreq;}
  }
  function totalPurPoTermRechkReq($con,$sessionid){
    $result2_qry = mysqli_query($con, "SELECT `id` FROM `pur_po_terms` WHERE  `maker_id` = '$sessionid' AND `recheck_flag` = '1'");
        $allpurpotermrechkreq =mysqli_num_rows($result2_qry);
        if($allpurpotermrechkreq!=0){return $allpurpotermrechkreq;}
  }
  function allPurPoAcceptanceReq($con,$sessionid) {    
    $url = 'purchase/panel/pend_po_acceptance.php';
    $menuid = getMenuById($con, $url);
    $maintable = "prj_po_order";
    $field = "po_acceptance_status";
    $field2 = "apprval_flag";
    $historytable="prj_po_term_approval_msg";
    $typefield = "status";
    $typevalue="1";
   //$totalpurpotermreqs = gettotal_pendingcount($con,$maintable,$field,$field2,$menuid,'','createdby_id',$historytable, $typefield,$typevalue);
   $totalpurpoacceptancereqs = gettotal_pendingcount($con,$maintable,$field,$field2,$menuid,'sp_id','uploaded_by','',$typefield,$typevalue,$historytable,'quote_no', 'prsn_id', 'act_status','id');
  return $totalpurpoacceptancereqs[0];
  } 

function ttl_poreplan($con, $sessionid)
{
    $url = 'purchase/panel/po_replan_approval.php';
    $menuid = getMenuById($con, $url);
    $cntpendingporeplan = gettotal_pendingcount($con, 'po_replan_amount', 'approval_status', 'approval_stage', $menuid, '', 'created_by', 'po_replan_amount_history');
    $pendingaprvporeplan = $cntpendingporeplan[0];
    return $pendingaprvporeplan;
}
function totalMrnReq($con,$sessionid) {    
    $url = 'purchase/panel/mngmrn.php';
    $menuid = getMenuById($con, $url);
    $maintable = "prj_mrn";
    $field = "final_approve";
    $field2 = "apprval_flag";
    $historytable="prj_mrn_updates";
    $typefield = "status";
    $typevalue="1";
   //$totalpurmrnreqs = gettotal_pendingcount($con,$maintable,$field,$field2,$menuid,'','createdby_id',$historytable, $typefield,$typevalue);
   $totalpurmrnreqs = gettotal_pendingcount($con,$maintable,$field,$field2,$menuid,'','createdby_id','',$typefield,$typevalue,$historytable,'unique_id', 'updt_by_id', 'act_status','id');
  return $totalpurmrnreqs[0];
  }
  function allPurMrnReq($con,$sessionid){
    $mrnreq = totalMrnReq($con,$sessionid);
    $rechkmrnreq =totalPurMrnRechkReq($con,$sessionid);
    $allpurmrnreq = $mrnreq + $rechkmrnreq;
     if($allpurmrnreq!=0){return $allpurmrnreq;}
  }
  function totalPurMrnRechkReq($con,$sessionid){
    $test_qry1 = mysqli_query($con, "SELECT x.`id` FROM `prj_mrn` x,`prj_inventory` y,`prj_supplier` z, `prj_dispatch` b WHERE x.`suplr_name_id` = z.`id` AND x.`godwn_id` = y.`id` AND x.`status`='1' AND x.`mrn_status` IN ('1') AND b.`ordr_dte` = x.`ordr_dt` AND x.`suplr_name_id` = b.`suplr_name_id` AND b.`inv_no`= x.`inv_no` AND (((y.`godown_keeper` = '$sessionid' OR y.`godown_mngr` = '$sessionid' OR y.`godown_incharge` = '$sessionid') AND x.`created_on` < '2023-12-16') OR (x.`rspnb_prsn_id` = '$sessionid' AND x.`created_on` > '2023-12-16'))");
    $allpurmrnrechkreq =mysqli_num_rows($test_qry1);
        if($allpurmrnrechkreq!=0){return $allpurmrnrechkreq;}

  }
  function ttl_vendorassn($con,$sessionid){
  $url = "purchase/panel/vendor_assessment/pending_vendor_assessments.php";
  $menuid = getMenuById($con,$url);
  $cntpendingvendorassn = gettotal_pendingcount($con,'pur_vendor_assessment','approval_status','approval_stage',$menuid,'','created_by','pur_vendor_assessments_history');
  $pendingaprvvendorassn = $cntpendingvendorassn[0];
  return $pendingaprvvendorassn;
}

//End of Purchase Section......

//CRMWTP Section start

/*
 function so_entry($con){
  $session_id = $_SESSION['ERP_SESS_ID'];
  $soappid = array("6","316");
  $soappid2 = array("12","316");
    if(in_array($session_id, $soappid)){
    $get_result = mysqli_query($con,"SELECT * FROM crmwtp_po_details WHERE po_status='0' ORDER BY `id` DESC");
    $get_billtotal = mysqli_num_rows($get_result);
    return $get_billtotal;
    }
    elseif(in_array($session_id, $soappid2))
    {
      $get_result = mysqli_query($con,"SELECT * FROM crmwtp_po_details WHERE po_status='3' ORDER BY `id` DESC");
    $get_billtotal = mysqli_num_rows($get_result);
    return $get_billtotal;
    }
    else{
      return 0;
    }
  }
  */
function so_entry($con)
{
    $sessionid = $_SESSION['ERP_SESS_ID'];
    $maintable = "crmwtp_po_details";
    $histrytable = "crmwtp_po_details_history";
    $status = "po_status";
    $stage = "stage";
    $created_by = "created_by";
    $url = "crmwtp/add_so_details.php";
    $menuid = getMenuById($con, $url);
    $pending_count = gettotal_pendingcount($con, $maintable, $status, $stage, $menuid, '', $created_by, $histrytable);

    if ($pending_count[0] > 0) {
        $pcount = $pending_count[0];
    } else {
        $pcount = 0;
    }

    $result_Hold = mysqli_query($con, "SELECT x.*, z.`fullname`, y.`action_by`,c.`companynm` ,o.`organisation` FROM `crmwtp_po_details` x JOIN `mstr_emp` z ON x.`created_by` = z.`id` JOIN `fin_customers` c ON c.`id` = x.`customer`JOIN `prj_organisation` o ON o.`id` = x.`organisation` JOIN ( SELECT `so_id`, MAX(`created_on`) AS max_created_on FROM `crmwtp_po_details_history` GROUP BY `so_id` ) latest_y ON x.`id` = latest_y.`so_id` JOIN `crmwtp_po_details_history` y ON x.`id` = y.`so_id` AND latest_y.`max_created_on` = y.`created_on` WHERE x.`po_status` = '4' AND o.`id` = x.`organisation` AND y.`action_by` = '$sessionid'");
    $total_Hold = mysqli_num_rows($result_Hold);

    // $total=$totl[0]+$total_Hold;
    //$total=$numRows+$total_Hold;
    $total = $pcount + $total_Hold;
    return $total;
}


function do_entry($con)
{
    $sessionid = $_SESSION['ERP_SESS_ID'];
    $maintable = "crmwtp_solist";
    $histrytable = "crmwtp_solist_history";
    $status = "so_status";
    $stage = "stage";
    $created_by = "created_by";
    $url = "crmwtp/do_details/approval_do_details.php?lo_type=pending";
    $menuid = getMenuById($con, $url);
    $pending_count = gettotal_pendingcount($con, $maintable, $status, $stage, $menuid, '', $created_by, $histrytable);

    if ($pending_count[0] > 0) {
        $pcount = $pending_count[0];
    } else {
        $pcount = 0;
    }

    $result_Hold = mysqli_query($con, "SELECT x.*,z.`fullname`,c.`companynm`,p.`ref_id`,f.`factory_name` FROM `crmwtp_solist` x,`mstr_emp` z,fin_customers c,crmwtp_po_details p,crmwtp_factory f WHERE x.`created_by`=z.`id` AND c.`id`=x.`customer_id` AND x.`customer_id`=p.`customer` AND x.`factory`=f.`id` AND x.`status`='1' AND p.`po_status`='1' AND x.`po_no`=p.`po_no` AND x.`so_status`='4' AND x.`approved_by` = '$sessionid'");
    $total_Hold = mysqli_num_rows($result_Hold);

    // $total=$totl[0]+$total_Hold;
    //$total=$numRows+$total_Hold;
    $total = $pcount + $total_Hold;
    return $total;
}
function collctn($con)
{
    $sessionid = $_SESSION['ERP_SESS_ID'];
    $maintable = "crmwtp_collection_list";
    $histrytable = "crmwtp_collection_list_history";
    $status = "finance_status";
    $stage = "stage";
    $created_by = "created_by";
    $url = "crmwtp/collection/pending_collection.php?lo_type=pending";
    $menuid = getMenuById($con, $url);
    $pending_count = gettotal_pendingcount($con, $maintable, $status, $stage, $menuid, '', $created_by, $histrytable);

    if ($pending_count[0] > 0) {
        $pcount = $pending_count[0];
    } else {
        $pcount = 0;
    }
    $result_Hold = mysqli_query($con, "SELECT x.*,z.`fullname`,c.`companynm`,f.`factory_name` FROM `crmwtp_collection_list` x,`mstr_emp` z,fin_customers c,crmwtp_factory f WHERE x.`created_by`=z.`id` AND c.`id`=x.`customer_id` AND x.`factory`=f.`id` AND x.`status`='1' AND x.`finance_status`='4' AND x.`approved_by_id` = '$sessionid'");
    $total_Hold = mysqli_num_rows($result_Hold);


    $total = $pcount + $total_Hold;

    return $total;
}



function dsptch($con){

    $sessionid = $_SESSION['ERP_SESS_ID'];
    $maintable = "crmwtp_dispatch_details";
    $histrytable = "crmwtp_dispatch_details_history";
    $status = "dispatch_status";
    $stage = "stage";
    $created_by = "created_by";
    $url = "crmwtp/do_factory/invoiceing_pending.php?lo_type=pending";
    $menuid = getMenuById($con, $url);
    $pending_count = gettotal_pendingcount($con, $maintable, $status, $stage, $menuid, '', $created_by, $histrytable);

    if ($pending_count[0] > 0) {
        $pcount = $pending_count[0];
    } else {
        $pcount = 0;
    }
     $result_Hold = mysqli_query($con, "SELECT x.*,z.`fullname` as fct_by,y.`fullname` as do_by,c.`companynm`,p.`ref_id`,p.`po_amount`,p.`po_date`,s.`id` as so_id,s.`so_no` as do_no,s.`so_date`,o.`organisation`  FROM `crmwtp_dispatch_details` x,`mstr_emp` z,`mstr_emp` y,fin_customers c,crmwtp_po_details p ,crmwtp_solist s,`prj_organisation` o WHERE x.`created_by`=z.`id` AND s.`created_by`=y.`id` AND c.`id`=x.`customer` AND x.`status`='1' and x.`so_no`=p.`ref_id`  AND s.`id`=x.`do_id` AND o.`id`=p.`organisation` AND x.`dispatch_status`='4' AND x.`approved_by_id` = '$sessionid'");
      $total_Hold = mysqli_num_rows($result_Hold);
     $total=$pcount+$total_Hold;
     return $total;
}

function addinv($con)
{
    $session_id = $_SESSION['ERP_SESS_ID'];
    $soappid = array("215", "216", "74", "18", "219", "528", "8", "352", "611");
    if (in_array($session_id, $soappid)) {
        $get_result = mysqli_query($con, "SELECT * FROM crmwtp_dispatch_details WHERE dispatch_status='0' AND direct_invoice_id != '0' ORDER BY `id` DESC");
        $get_billtotal = mysqli_num_rows($get_result);
        return $get_billtotal;
    } else {
        return 0;
    }
}

function crmwtp_totalpending($con, $bill_approve, $bill_approve_ded)
{

    $so_entry = so_entry($con);
    $collctn = collctn($con);
    $do_entry = do_entry($con);
    $dsptch = dsptch($con);
    $invoice = addinv($con);

    $gettotalpending = $so_entry + $collctn + $do_entry + $dsptch + $invoice;
    return  $gettotalpending;
}

//CRMWTP Section End



//security type
function totalsecurity($con, $sessionid)
{
    $fdreqs = totalfdrecord($con, $sessionid);
    $ddreqs = totalddrecord($con, $sessionid);
    $bgreqs = totalbgrecord($con, $sessionid);
    $emdreqs = totalemdrecord($con, $sessionid);
    $cpbgreqs = totalcpbgrecord($con, $sessionid);
    $spbgreqs = totalspbgrecord($con, $sessionid);
    $apsreqs = totalapsrecord($con, $sessionid);
    $tolsec = $fdreqs + $ddreqs + $bgreqs + $emdreqs + $cpbgreqs + $spbgreqs + $apsreqs;
    return $tolsec;
}

function totalfdrecord($con, $sessionid)
{
    $maintable = "fin_fddtls";
    $histrytable = "fin_fd_enquiry_msgs";
    $status = "status";
    $stage = "stage_no";
    $created_by = "created_by";
    $url = "finance/security/allfd.php";
    $menuid = getMenuById($con, $url);
    $pending_count = gettotal_pendingcount($con, $maintable, $status, $stage, $menuid, '', $created_by, $histrytable);
    if ($pending_count[0] > 0) {
        $pcount = $pending_count[0];
    } else {
        $pcount = 0;
    }
    return $pcount;
}
function totalddrecord($con, $sessionid)
{
    $maintable = "fin_ddtls";
    $histrytable = "fin_dd_enquiry_msgs";
    $status = "status";
    $stage = "stage_no";
    $created_by = "created_by";
    $url = "finance/security/alldd.php";
    $menuid = getMenuById($con, $url);
    $pending_count = gettotal_pendingcount($con, $maintable, $status, $stage, $menuid, '', $created_by, $histrytable);
    if ($pending_count[0] > 0) {
        $pcount = $pending_count[0];
    } else {
        $pcount = 0;
    }
    return $pcount;
}
function totalbgrecord($con, $sessionid)
{
    $url            = "finance/security/allbg.php";
    $menuid         =  getMenuById($con, $url);
    $table          = 'fin_bgdtls';
    $field          = 'status';
    $field2         = 'stage_no';
    $bg_empid      = 'created_by';
    $historytable   = 'fin_bg_enquiry_msgs';
    $ld             = gettotal_pendingcount($con, $table, $field, $field2, $menuid, '', $bg_empid, $historytable);
    return $ld[0];
}


// added by rakesh 08/04/24
function totalemdrecord($con, $sessionid)
{
    $url = "finance/security/emd_processing/allemd.php";
    $menuid = getMenuById($con, $url);
    $maintable = "fin_emddtls";
    $histrytable = "fin_emd_enquiry_msgs";
    $status = "status";
    $stage = "stage_no";
    $created_by = "created_by";
    $sub_prjvar = '';
    $typefield = "";
    $typevalue = "";
    $ld = gettotal_pendingcount($con, $maintable, $status, $stage, $menuid, $sub_prjvar, $created_by, $histrytable, $typefield, $typevalue);
    return $ld[0];
}
//end by rakesh

function totalcpbgrecord($con, $sessionid)
{
    // $first_apv_id = array('20');
    // $secnd_apv_id = array('43');
    // $sid=$sessionid;
    // if(in_array($sid, $first_apv_id))
    // {
    //   $today = date("Y-m-d");
    //   $result = mysqli_query($con,"SELECT COUNT(*) AS cpbg FROM `fin_cpbgdtls` WHERE  `status`='0'  ORDER BY `id` DESC");
    // }
    // else if(in_array($sid, $secnd_apv_id))
    // {
    //   $today = date("Y-m-d");
    //   $result = mysqli_query($con,"SELECT COUNT(*) AS cpbg FROM `fin_cpbgdtls` WHERE  `status`='1'  ORDER BY `id` DESC");
    // }
    // else
    // {
    //   return 0;
    // }
    // $fetch=mysqli_fetch_object($result);
    // return $fetch->cpbg;
    $url = "finance/security/cpbg_processing/allcpbg.php";
    $menuid = getMenuById($con, $url);
    $maintable = "fin_cpbgdtls";
    $histrytable = "fin_cpbg_enquiry_msgs";
    $status = "status";
    $stage = "stage_no";
    $created_by = "created_by";
    $sub_prjvar = '';
    $typefield = "";
    $typevalue = "";
    $ld = gettotal_pendingcount($con, $maintable, $status, $stage, $menuid, $sub_prjvar, $created_by, $histrytable, $typefield, $typevalue);
    return $ld[0];
}
function totalspbgrecord($con, $sessionid)
{
    $url = "finance/security/spbg_processing/allspbg.php";
    $menuid      =  getMenuById($con, $url);
    $maintable   = 'fin_spbgdtls';
    $status      = 'status';
    $stage       = 'stage_no';
    $sub_prjvar  = '';
    $created_by  = 'created_by';
    $histrytable = 'fin_spbg_enquiry_msgs';
    $typefield   = "";
    $typevalue   = "";
    $ld          = gettotal_pendingcount($con, $maintable, $status, $stage, $menuid, $sub_prjvar, $created_by, $histrytable, $typefield, $typevalue);
    return $ld[0];
}
function totalapsrecord($con, $sessionid)
{
    $sessionid = $_SESSION['ERP_SESS_ID'];
    $maintable = "fin_apsdtls";
    $histrytable = "fin_aps_enquiry_msgs";
    $status = "status";
    $stage = "stage_no";
    $created_by = "created_by";
    $url = "finance/security/APS/allaps.php";
    $menuid = getMenuById($con, $url);
    $pending_count = gettotal_pendingcount($con, $maintable, $status, $stage, $menuid, '', $created_by, $histrytable);
    if ($pending_count[0] > 0) {
        $pcount = $pending_count[0];
    } else {
        $pcount = 0;
    }
    return $pcount;
}

//----------Starting of RXIL ----------.
    function totalrxildtls($con,$sessionid) {
        $bnklmt = totalbnklmtdtls($con,$sessionid);
        $fncrdtls = totalfincerdtls($con,$sessionid);
        $discounting = discounting($con,$sessionid);
        $bnkupdate = bnkupdate($con,$sessionid);
        $tolsec = $bnklmt + $fncrdtls +$discounting + $bnkupdate;
        return $tolsec;
    }

    function totalbnklmtdtls($con,$sessionid) {
       $sessionid = $_SESSION['ERP_SESS_ID'];
       $url = 'finance/RXIL/bank_limit/mng_bnk_limit.php';
       $menuid = getMenuById($con,$url);
       $table = "fin_rxil_bnk_limit";
       $field = "status";
       $field2 = "stage_no";
       $sub_prjvar = '';
       $crt_empid = "created_by";
       $historytable = "fin_rxil_bnk_limit_histry";
       $typefield = '';
       $typevalue = '';
       $dtlstable="fin_rxil_bnk_limit_histry";
       $dtlsrefidcol = "bnk_lmt_id";
       $dtlsapprovercol = "approved_by";
       $dtlsstatuscol = "app_status";
       $tblid = 'id';
       $amntfield = 'limit_val';
       $stageColNmHistory = "stage_no";
       $totl = gettotal_pendingcount($con,$table,$field,$field2,$menuid,$sub_prjvar,$crt_empid,$historytable,$typefield,$typevalue,$dtlstable,$dtlsrefidcol,$dtlsapprovercol,$dtlsstatuscol,$tblid,$amntfield,$stageColNmHistory);
         
      if ($totl[0] > 0) {
          $pcount = $totl[0];
      } else {
          $pcount = 0;
      }
    
      $discount_hold = mysqli_query($con,"SELECT x.*,x.`id` as xid,y.`id`,y.`bankname`,b.`id`,b.`fullname`,c.`organisation` FROM `fin_rxil_bnk_limit` x JOIN `fin_bankname` y ON x.`bank_id`=y.`id` JOIN `mstr_emp` b ON x.`created_by`=b.`id` JOIN `prj_organisation` c ON x.`orgnz_id`=c.`id` JOIN (SELECT `bnk_lmt_id`, MAX(created_on) AS max_time FROM `fin_rxil_bnk_limit_histry` GROUP BY `bnk_lmt_id`) latest_d ON x.`id` = latest_d.`bnk_lmt_id` JOIN `fin_rxil_bnk_limit_histry` d ON x.`id` = d.`bnk_lmt_id` AND latest_d.max_time = d.`created_on` WHERE x.`status` = '4' AND d.`approved_by` = '$sessionid' ORDER BY x.id DESC");
      $tatal_discout_hold = mysqli_num_rows($discount_hold);
      return $pcount + $tatal_discout_hold;
    }
    function totalfincerdtls($con,$sessionid) {
           $sessionid = $_SESSION['ERP_SESS_ID'];
           $url = 'finance/RXIL/financer/mng_financer.php';
           $menuid = getMenuById($con,$url);
           $table = "fin_rxil_financer";
           $field = "status";
           $field2 = "stage_no";
           $sub_prjvar = '';
           $crt_empid = "created_by";
           $historytable = "fin_rxil_financer_histry";
           $typefield = '';
           $typevalue = '';
           $dtlstable="fin_rxil_financer_histry";
           $dtlsrefidcol = "financer_id";
           $dtlsapprovercol = "approved_by";
           $dtlsstatuscol = "app_status";
           $tblid = 'id';
           $amntfield = 'total_amount';
           $stageColNmHistory = "stage_no";
           $totl = gettotal_pendingcount($con,$table,$field,$field2,$menuid,$sub_prjvar,$crt_empid,$historytable,$typefield,$typevalue,$dtlstable,$dtlsrefidcol,$dtlsapprovercol,$dtlsstatuscol,$tblid,$amntfield,$stageColNmHistory);
            if ($totl[0] > 0) {
                $pcount = $totl[0];
            } else {
                $pcount = 0;
            }
            $discount_hold = mysqli_query($con,"SELECT x.*,x.`id` as xid,y.`id`,y.`companynm`,b.`id`,b.`fullname`,c.`organisation` FROM `fin_rxil_financer` x JOIN `prj_creditor` y ON x.`financer_id`=y.`id` JOIN `mstr_emp` b ON x.`created_by`=b.`id` JOIN `prj_organisation` c ON x.`orgnz_id`=c.`id` JOIN (SELECT `financer_id`, MAX(created_on) AS max_time FROM `fin_rxil_financer_histry` GROUP BY `financer_id`) latest_d ON x.`id` = latest_d.`financer_id` JOIN `fin_rxil_financer_histry` d ON x.`id` = d.`financer_id` AND latest_d.max_time = d.`created_on` WHERE x.`status` = '4' AND d.`approved_by` = '$sessionid' ORDER BY x.id DESC");
           $tatal_discout_hold = mysqli_num_rows($discount_hold);
            return $pcount + $tatal_discout_hold;
    }
    function discounting($con,$sessionid){
    
     $sessionid = $_SESSION['ERP_SESS_ID'];
     $url = 'finance/RXIL/discounting/pending_discounting.php';
     $menuid = getMenuById($con,$url);
     $table = "fin_rxil_discounting";
     $field = "status";
     $field2 = "stage";
     $sub_prjvar = '';
     $crt_empid = "created_by";
     $historytable = "fin_rxil_discounting_history";
     $typefield = '';
     $typevalue = '';
     $dtlstable="fin_rxil_discounting_history";
     $dtlsrefidcol = "discounting_id";
     $dtlsapprovercol = "approved_by";
     $dtlsstatuscol = "app_status";
     $tblid = 'id';
     $amntfield = "request_amount";
     $stageColNmHistory = "stage_no";
     $totl = gettotal_pendingcount($con,$table,$field,$field2,$menuid,$sub_prjvar,$crt_empid,$historytable,$typefield,$typevalue,$dtlstable,$dtlsrefidcol,$dtlsapprovercol,$dtlsstatuscol,$tblid,$amntfield,$stageColNmHistory);
      $count  = $totl[0];
    
      $discount_hold = mysqli_query($con,"SELECT x.*,x.`id` as xid,y.`id`,y.`organisation`,a.`id`,a.`subtypenm`,b.`id`,b.`fullname` FROM `fin_rxil_discounting` x JOIN `prj_organisation` y ON x.`organ_id`=y.`id` JOIN `mstr_emp` b ON x.`created_by`=b.`id` JOIN `fin_grouping_subtype` a ON x.`finacer_id` = a.`id` JOIN (SELECT `discounting_id`, MAX(created_on) AS max_time FROM `fin_rxil_discounting_history` GROUP BY `discounting_id`) latest_c ON x.`id` = latest_c.`discounting_id` JOIN `fin_rxil_discounting_history` c ON x.`id` = c.`discounting_id` AND latest_c.max_time = c.`created_on` WHERE x.`status` = '4' AND (x.`created_by` = '$sessionid' OR c.`approved_by` = '$sessionid') ORDER BY x.id DESC");
      $tatal_discout_hold = mysqli_num_rows($discount_hold);
    
      return $count + $tatal_discout_hold;
    }
    function bnkupdate($con,$sessionid){
     $sessionid = $_SESSION['ERP_SESS_ID'];
     $url = 'finance/RXIL/banker_update/pending_bnk_update.php';
     $menuid = getMenuById($con,$url);
     $table = "fin_rxil_bankerupdate";
     $field = "status";
     $field2 = "stage";
     $sub_prjvar = '';
     $crt_empid = "created_by";
     $historytable = "fin_rxil_bankerupdate_histry";
     $typefield = '';
     $typevalue = '';
     $dtlstable="fin_rxil_bankerupdate_histry";
     $dtlsrefidcol = "bankerupdate_id";
     $dtlsapprovercol = "approved_by";
     $dtlsstatuscol = "app_status";
     $tblid = 'id';
     $amntfield = 'value';
     $stageColNmHistory = "stage_no";
     $totl = gettotal_pendingcount($con,$table,$field,$field2,$menuid,$sub_prjvar,$crt_empid,$historytable,$typefield,$typevalue,$dtlstable,$dtlsrefidcol,$dtlsapprovercol,$dtlsstatuscol,$tblid,$amntfield,$stageColNmHistory);
    
     $count  = $totl[0];
    
     $bnkupdate_hold = mysqli_query($con,"SELECT x.*,x.`id` as xid,y.`id`,y.`bankname`,a.`id`,a.`subtypenm`,b.`id`,b.`fullname` FROM `fin_rxil_bankerupdate` x JOIN `fin_bankname` y ON x.`bank_id`=y.`id` JOIN `mstr_emp` b ON x.`created_by`=b.`id` JOIN `fin_grouping_subtype` a ON x.`financer_id` = a.`id` JOIN (SELECT `bankerupdate_id`, MAX(created_on) AS max_time FROM `fin_rxil_bankerupdate_histry` GROUP BY `bankerupdate_id`) latest_c ON x.`id` = latest_c.`bankerupdate_id` JOIN `fin_rxil_bankerupdate_histry` c ON x.`id` = c.`bankerupdate_id` AND latest_c.max_time = c.`created_on` WHERE x.`status` = '4' AND c.`approved_by` = '$sessionid' ORDER BY x.id DESC");
      $tatal_bnkupdate_hold = mysqli_num_rows($bnkupdate_hold);
    
      return $count + $tatal_bnkupdate_hold;
    }
    
//----------END of RXIL----------.
//----------Starting of maintenance module----------.
function procrequest($con, $sessionid)
{
    if ($sessionid == '89') {

        $result = mysqli_query($con, "SELECT * FROM `main_pr_req` WHERE `approval`='0' AND `status`='1' ORDER BY id DESC");
    } else if ($sessionid == '16' || $sessionid == '202') {

        $result = mysqli_query($con, "SELECT * FROM `main_pr_req` WHERE `approval`='1' AND `status`='1' ORDER BY id DESC");
    }
    $rowcount = mysqli_num_rows($result);
    return $rowcount;
}

function maintenancedpr($con, $sessionid)
{
    $ftchmstrdata = mysqli_query($con, "SELECT y.id as empID, y.fullname as name,z.loc_type FROM hr_employee_service_register x, mstr_emp y,hr_location z WHERE x.ref_id = 0 AND x.emp_name = y.id AND y.status='1' AND x.department_id='7' AND x.location_id=z.id AND z.loc_type='office' UNION (SELECT y.id as empID, x.emp_name as name,z.loc_type FROM hr_employee_service_register x, mstr_emp y,hr_location z WHERE x.ref_id <> 0 AND y.mstr_ref_id = x.ref_id AND y.status='1' AND x.department_id='7' AND x.location_id=z.id AND z.loc_type='office')");
    while ($rows = mysqli_fetch_object($ftchmstrdata)) {
        $get_data[] = $rows->empID;
    }
    if (in_array($_SESSION['ERP_SESS_ID'], $get_data)) {
        $result = mysqli_query($con, "SELECT * FROM `main_dpr`  WHERE status='0' GROUP BY pdate , created_by ORDER BY pdate DESC");
    }
    $rowcount = mysqli_num_rows($result);
    return $rowcount;
}
function maintenancedprprblm($con, $sessionid)
{
    $ftchmstrdata = mysqli_query($con, "SELECT y.id as empID, y.fullname as name,z.loc_type FROM hr_employee_service_register x, mstr_emp y,hr_location z WHERE x.ref_id = 0 AND x.emp_name = y.id AND y.status='1' AND x.department_id='7' AND x.location_id=z.id AND z.loc_type='office' UNION (SELECT y.id as empID, x.emp_name as name,z.loc_type FROM hr_employee_service_register x, mstr_emp y,hr_location z WHERE x.ref_id <> 0 AND y.mstr_ref_id = x.ref_id AND y.status='1' AND x.department_id='7' AND x.location_id=z.id AND z.loc_type='office')");
    while ($rows = mysqli_fetch_object($ftchmstrdata)) {
        $get_data[] = $rows->empID;
    }
    if (in_array($_SESSION['ERP_SESS_ID'], $get_data)) {
        $result = mysqli_query($con, "SELECT main_dpr.*,main_dpr.id as xid,main_dpr_problem.*,main_dpr_prblm_dtls.*,main_dpr_problem.id as prblmid,main_dpr_problem.status as sstatus FROM main_dpr  LEFT JOIN main_dpr_problem ON main_dpr.id = main_dpr_problem.dpr_id LEFT JOIN main_dpr_prblm_dtls ON main_dpr.id = main_dpr_prblm_dtls.dpr_id WHERE `main_dpr`.`prjproblemss`!='' AND main_dpr_problem.status='0' GROUP BY main_dpr.pdate, main_dpr.created_on ORDER BY main_dpr.pdate DESC");
    } elseif ($_SESSION['ERP_SESS_ID']) {
        $result = mysqli_query($con, "SELECT * FROM `main_dpr_problem`  WHERE status='2' AND raised_by='" . $_SESSION['ERP_SESS_ID'] . "' GROUP BY dpr_id ORDER BY created_on DESC");
    }
    $rowcount = mysqli_num_rows($result);
    return $rowcount;
}
function maindprallpending($con)
{
    $sumtotals = maintenancedpr($con) + maintenancedprprblm($con);
    return $sumtotals;
}
function maintenancee($con, $sessionid)
{
    $smttl = procrequest($con, $sessionid) + maindprallpending($con, $sessionid);
    return $smttl;
}
//----------Ending of maintenance module------------.
//----------Starting of Salesdpr module----------.
function salesdpr($con, $sessionid)
{
    if (in_array($sessionid, [6, 12, 835])) {
        $result = mysqli_query($con, "SELECT * FROM `additional_dpr` WHERE (`by_Approve_ID` IS NULL OR `by_Approve_ID` = '') AND `status` = '0' GROUP BY `pdate`, `created_by` ORDER BY `pdate` DESC");
    }
    $rowcount = mysqli_num_rows($result);
    return $rowcount;
}
function salesdprprblm($con, $sessionid)
{
    $session_id = $_SESSION['ERP_SESS_ID'];
    $salesdprid = array("6", "554");
    if (in_array($_SESSION['ERP_SESS_ID'], $salesdprid)) {
        $result = mysqli_query($con, "SELECT additional_dpr.*,additional_dpr.id as xid,additional_dpr_problem.*,additional_dpr_prblm_dtls.*,additional_dpr_problem.id as prblmid,additional_dpr_problem.status as sstatus FROM additional_dpr  LEFT JOIN additional_dpr_problem ON additional_dpr.id = additional_dpr_problem.dpr_id LEFT JOIN additional_dpr_prblm_dtls ON additional_dpr.id = additional_dpr_prblm_dtls.dpr_id WHERE `additional_dpr`.`prjproblemss`!='' AND additional_dpr_problem.status='0' GROUP BY additional_dpr.pdate, additional_dpr.created_on ORDER BY additional_dpr.pdate DESC");
    } elseif ($_SESSION['ERP_SESS_ID']) {
        $result = mysqli_query($con, "SELECT * FROM `additional_dpr_problem`  WHERE status='2' AND raised_by='" . $_SESSION['ERP_SESS_ID'] . "' GROUP BY dpr_id ORDER BY created_on DESC");
    }
    $rowcount = mysqli_num_rows($result);
    return $rowcount;
}
function SALES($con, $sessionid)
{
    $smttl = salesdpr($con, $sessionid) + salesdprprblm($con, $sessionid);
    return $smttl;
}

//----------Ending of Salesdpr module----------.
//----------Starting of SPECIAL CASE module----------.
function specialcasedpr($con, $sessionid)
{
$sessionid = $_SESSION['ERP_SESS_ID'];
    $menulink_url = 'DPR_special_case/approval_dpr.php';
    $menuid = getMenuById($con, $menulink_url); // provide menu id
    $maintable = 'special_case_dpr'; //- main table name
    $maintable_ID = 'id'; //- main table id Column
    $main_tbl_apvlstatus = 'approve_status'; //- main table approval status 
    $main_tbl_stage = 'stage_no'; //- main table stage no 
    $created_by = "created_by"; //- main table created by 
    $histrytable = "special_case_dpr_history"; //- history table 
    $histrytable_ForeignId = "spcldpr_ref_id"; //- history table parent id
    $histrytable_aprovlid = "approve_by"; //- history table approval id
    $histrytable_apvlstatus = "status"; //- history table approval status
    $histrytable_stgNo = "apvl_stage"; //- history table stage no
    $typefield = ''; //- If we retrieve any type of data from the table, then we can use it. 
    $typevalue = '';
    $request_Amount = '';
    $sub_prjvar = '';
    $pending_count = gettotal_pendingcount($con, $maintable, $main_tbl_apvlstatus, $main_tbl_stage, $menuid, $sub_prjvar, $created_by, $histrytable, $typefield, $typevalue, $histrytable_ForeignId, $histrytable_aprovlid, $histrytable_apvlstatus, $maintable_ID, $request_Amount, $histrytable_stgNo);
    if ($pending_count[0] > 0) {
        $pend_cunt = $pending_count[0];
    } else {
        $pend_cunt = 0;
    }
    return $pend_cunt; // Add this return statement
}
function special_case_dpr_hold($con, $sessionid)
{
$sessionid = $_SESSION['ERP_SESS_ID'];
$query1 = "SELECT id FROM `special_case_dpr` WHERE  `approve_status`='4' AND `approved_by`='$sessionid'";

$statement1 = mysqli_query($con, $query1);
$holdcount = mysqli_num_rows($statement1);
return $holdcount;
}
function Total_special_case_dpr($con, $sessionid) {
    $pending_count = specialcasedpr($con, $sessionid); // This will return the correct count
    $hold_count = special_case_dpr_hold($con, $sessionid); // This will return the correct hold count
    $all_cunt = $pending_count + $hold_count;
    return $all_cunt;
}
function specialcasedprprblm($con, $sessionid)
{
    $session_id = $_SESSION['ERP_SESS_ID'];
    $specialcasedprid = array("1", "554");
    if (in_array($_SESSION['ERP_SESS_ID'], $specialcasedprid)) {
        $result = mysqli_query($con, "SELECT special_case_dpr.*,special_case_dpr.id as xid,special_case_dpr_problem.*,special_case_dpr_prblm_dtls.*,special_case_dpr_problem.id as prblmid,special_case_dpr_problem.status as sstatus FROM special_case_dpr  LEFT JOIN special_case_dpr_problem ON special_case_dpr.id = special_case_dpr_problem.dpr_id LEFT JOIN special_case_dpr_prblm_dtls ON special_case_dpr.id = special_case_dpr_prblm_dtls.dpr_id WHERE `special_case_dpr`.`prjproblemss`!='' AND special_case_dpr_problem.status='0' GROUP BY special_case_dpr.pdate, special_case_dpr.created_on ORDER BY special_case_dpr.pdate DESC");
    } elseif ($_SESSION['ERP_SESS_ID']) {
        $result = mysqli_query($con, "SELECT * FROM `special_case_dpr_problem`  WHERE status='2' AND raised_by='" . $_SESSION['ERP_SESS_ID'] . "' GROUP BY dpr_id ORDER BY created_on DESC");
    }
    $rowcount = mysqli_num_rows($result);
    return $rowcount;
}
function specialcase($con, $sessionid)
{
    $smttl = Total_special_case_dpr($con, $sessionid) + specialcasedprprblm($con, $sessionid);
    return $smttl;
}

//----------Ending of SPECIAL CASE module----------.
function itemrequestAsset($con, $sessionid)
{
    $url = 'asset/asset_panel/asset_listing.php';
    $menuid = getMenuById($con, $url);
    $totl = gettotal_pendingcount($con, 'aset_item_creation', 'status', 'aprvl_stage', $menuid, '', 'created_by', 'aset_item_msg_dtls');
    $count = $totl[0];
    return $count;
}
function fieldrequestAsset($con, $sessionid)
{
    $url = 'asset/asset_panel/asset_field_appr.php';
    $menuid = getMenuById($con, $url);
    $totl = gettotal_pendingcount($con, 'aset_feild_entry', 'status', 'aprvl_stage', $menuid, '', 'created_by', 'aset_feild_msg_dtls');

    $count = $totl[0];
    return $count;
}
function stockrequestAsset($con, $sessionid)
{
    $url = 'asset/asset_panel/stock_entry/stock_list_appr.php';
    $menuid = getMenuById($con, $url);
    $totl = gettotal_pendingcount($con, 'aset_stock_entry', 'status', 'stage', $menuid, '', 'created_by', 'asset_stock_entry_msg_dtls');
    $count = $totl[0];
    return $count;
}
function procrequestAsset($con, $sessionid)
{
    $url = 'asset/asset_panel/procurement/procurement_list.php';
    $menuid = getMenuById($con, $url);
    $totl = gettotal_pendingcount($con, 'aset_pr', 'status', 'stage_no', $menuid, '', 'req_by', 'aset_pr_req_to');
    $count = $totl[0];

    $emp_id = $_SESSION['ERP_SESS_ID'];
    $result = mysqli_query($con, "SELECT x.*,x.status as xstatus, x.stage_no as xstage, x.id as xid,y.*,y.id as yid,z.fullname,w.name ,v.id,v.pname,u.aset_name,u.last_id,b.id,b.spname FROM aset_pr as x JOIN mstr_emp as z on x.req_by = z.id JOIN aset_pr_detail as u on x.id = u.last_id JOIN aset_item_creation as w on u.aset_name = w.id JOIN prj_project as v on x.project = v.id JOIN prj_subproject b on x.sub_prj = b.id JOIN (SELECT pr_id, MAX(time) AS max_time FROM aset_pr_req_to GROUP BY pr_id) latest_y ON x.id = latest_y.pr_id JOIN aset_pr_req_to y ON x.id = y.pr_id AND latest_y.max_time = y.time WHERE x.status = '4' AND (x.req_by = $emp_id OR y.req_by = $emp_id) GROUP BY x.aset_pr_no ORDER BY x.id DESC");
    $total_results = mysqli_num_rows($result);

    return $count + $total_results;
}
function stockassignAsset($con, $sessionid)
{
    $sessionid = $_SESSION['ERP_SESS_ID'];
    $url = 'asset/asset_panel/stock_assignment/stock_assign.php';
    $menuid = getMenuById($con, $url);
    $totl = gettotal_pendingcount($con, 'aset_stock_assaignment', 'appr_status', 'stage', $menuid, '', 'created_by', 'aset_stock_assign_msg_dtls');
    $count = $totl[0];

    return $count;
}
function mainrequestAsset($con, $sessionid)
{
    $url = 'asset/asset_panel/maintenance/maintenance_list.php';
    $menuid = getMenuById($con, $url);
    $totl = gettotal_pendingcount($con, 'aset_req_details', 'appr_status', 'stage_no', $menuid, '', 'req_by', 'aset_req_to');
    $count = $totl[0];

    $sessionid = $_SESSION['ERP_SESS_ID'];
    $result = mysqli_query($con, "SELECT x.*,x.id as xid,x.appr_status as xstatus,x.created_on as xdate ,x.req_by as xreqby,y.*,z.fullname,w.* FROM aset_req_details x JOIN mstr_emp z ON x.req_by = z.id JOIN aset_stock_entry w ON x.asset_id = w.auto_serial JOIN (SELECT req_id, MAX(date) AS max_date FROM aset_req_to GROUP BY req_id) latest_y ON x.id = latest_y.req_id JOIN aset_req_to y ON x.id = y.req_id AND latest_y.max_date = y.date WHERE x.appr_status = '4' AND (x.req_by = $sessionid OR y.req_by = $sessionid) GROUP BY x.asset_req_no ORDER BY x.id DESC");
    $total_results = mysqli_num_rows($result);

    return $count + $total_results;
}
function recovrequestAsset($con, $sessionid)
{
    $url = 'asset/asset_panel/recovery/recovery_list.php';
    $menuid = getMenuById($con, $url);
    $totl = gettotal_pendingcount($con, 'aset_recovery', 'appr_status', 'stage_no', $menuid, '', 'recovered_by', 'aset_recovery_msg_dtls');
    $count = $totl[0];
    return $count;
}

function insurancerequestAsset($con, $sessionid)
{
    $url = 'asset/asset_panel/insurance/insurance_list.php';
    $menuid = getMenuById($con, $url);
    $totl = gettotal_pendingcount($con, 'aset_update_ins', 'appr_status', 'stage', $menuid, '', 'updated_by', 'aset_update_ins_msg');
    $count = $totl[0];

    $sessionid = $_SESSION['ERP_SESS_ID'];
    $result = mysqli_query($con, "SELECT a.id as aid FROM aset_stock_assaignment x JOIN aset_stock_entry y ON x.asset_no = y.auto_serial JOIN aset_stock_entry_vechile z ON y.id = z.name_id JOIN aset_update_ins a ON a.name_id = y.id JOIN (SELECT ins_id, MAX(created_on) AS max_date FROM aset_update_ins_msg GROUP BY ins_id) latest_b ON a.id = latest_b.ins_id JOIN aset_update_ins_msg b ON a.id = b.ins_id AND latest_b.max_date = b.created_on WHERE a.appr_status = '4' AND b.approved_by = $sessionid GROUP BY a.name_id ORDER BY y.auto_serial DESC");

    $total_results = mysqli_num_rows($result);
    return $count + $total_results;
}

function pollutionrequestAsset($con, $sessionid)
{
    $url = 'asset/asset_panel/pollution/pollution_list.php';
    $menuid = getMenuById($con, $url);
    $totl = gettotal_pendingcount($con, 'aset_poc_update', 'appr_status', 'stage', $menuid, '', 'updated_by', 'aset_update_poc_msg');
    $count = $totl[0];

    $result = mysqli_query($con, "SELECT a.id as aid FROM aset_stock_assaignment x JOIN aset_stock_entry y ON x.asset_no = y.auto_serial JOIN aset_stock_entry_vechile z ON y.id = z.name_id JOIN aset_poc_update a ON a.name_id = y.id JOIN (SELECT poc_id, MAX(created_on) AS max_date FROM aset_update_poc_msg GROUP BY poc_id) latest_b ON a.id = latest_b.poc_id JOIN aset_update_poc_msg b ON a.id = b.poc_id AND latest_b.max_date = b.created_on WHERE a.appr_status = '4' AND (a.updated_by = $sessionid OR b.approved_by = $sessionid)  ORDER BY y.auto_serial DESC");
    $total_results = mysqli_num_rows($result);
    return $count + $total_results;
}
function totalAsset($con, $sessionid)
{
    // SELECT y.id as empID FROM hr_employee_service_register x, mstr_emp y WHERE x.ref_id = 0 AND x.emp_name= y.id AND y.status='1' AND x.hierarchy_level='1' UNION ALL SELECT y.id as empID FROM hr_employee_service_register x, mstr_emp y WHERE x.ref_id <> 0 AND y.mstr_ref_id = x.ref_id AND y.status='1' AND x.hierarchy_level='1'

    $resultdeptheadid = mysqli_query($con, "SELECT y.id as empID FROM hr_employee_service_register x, mstr_emp y WHERE x.ref_id = 0 AND x.emp_name= y.id AND y.status='1' AND x.hierarchy_level='1' UNION ALL SELECT y.id as empID FROM hr_employee_service_register x, mstr_emp y WHERE x.ref_id <> 0 AND y.mstr_ref_id = x.ref_id AND y.status='1' AND x.hierarchy_level='1'");
    $dept_head_id_arr = array();
    while ($depthead_id = mysqli_fetch_object($resultdeptheadid)) {
        $dept_head_id_arr[] = $depthead_id->empID;
    }

    $item_count  = itemrequestAsset($con, $sessionid);
    $field_count = fieldrequestAsset($con, $sessionid);
    $stock_count = stockrequestAsset($con, $sessionid);
    $stock_assign_count = stockassignAsset($con, $sessionid);
    $procurement_count = procrequestAsset($con, $sessionid);
    $maintenance_count = mainrequestAsset($con, $sessionid);
    $recovery_count = recovrequestAsset($con, $sessionid);
    $insurance_count = insurancerequestAsset($con, $sessionid);
    $pollution_count = pollutionrequestAsset($con, $sessionid);

    $total = $item_count + $field_count + $stock_count + $stock_assign_count + $procurement_count + $maintenance_count + $recovery_count + $insurance_count + $pollution_count;
    return $total;
}
//----------Ending of asset module------------.

//Letter start  By souvik
function HRPandingLetter($con, $sessionid)
{
    $CountHR = $flag = 0;
    $ltr_typ = "Issued";
    $query = mysqli_query($con, "SELECT x.*, y.fullname as lettr_to_nm,(select y.fullname from  mstr_emp y  WHERE y.id = x.letter_by) as letr_by_nm FROM ltr_details x,mstr_emp y  WHERE y.id = x.letter_to AND x.`letter_type`='$ltr_typ' AND x.`status`='1' AND x.department='11' ORDER BY x.`id` DESC");
    while ($fetch = mysqli_fetch_object($query)) {
        $dept_hd = $fetch->dept_head;
        $apprvl_emp = $sessionid;
        $sign = $fetch->signing_auth;
        $department = $fetch->department;

        $sql_l   = "SELECT * FROM ltr_issu_approver WHERE approver_stage = '$fetch->letter_stage' AND approver_stat=1";
        $query_l = mysqli_query($con, $sql_l);
        $count_l = mysqli_num_rows($query_l);
        $flag = 0;
        if ($count_l > 0) {
            while ($fetch_l = mysqli_fetch_object($query_l)) {
                $approver_name = $fetch_l->approver_name;
                if ($approver_name == $apprvl_emp) {
                    $flag = $flag + 1;
                } else {
                    $flag = $flag + 0;
                }
            }
        } else {
            $flag = 0;
        }



        if (($fetch->letter_status == 0 && $flag != 0) || ($fetch->letter_status == 1 && $sign == $apprvl_emp)) {
            $CountHR = $CountHR + 1;
        }
    }

    return $CountHR;
}
function OtherPandingLetter($con, $sessionid)
{
    $CountOther = $flag = 0;
    $query = mysqli_query($con, "SELECT * FROM ltr_other_details");
    //$query= mysqli_query($con,"SELECT x.*, y.fullname  FROM ltr_other_details x,mstr_emp y  WHERE  x.`letter_type`='$ltr_typ' AND y.id = x.letter_by AND x.`status`='1' ORDER BY x.`id` DESC");
    while ($fetch = mysqli_fetch_object($query)) {
        $dept_hd = $fetch->dept_head;
        $apprvl_emp = $sessionid;
        $sign = $fetch->signing_auth;
        $department = $fetch->department;

        $sql_l   = "SELECT * FROM ltr_issu_approver WHERE approver_stage = '$fetch->letter_stage' AND approver_stat=1";
        $query_l = mysqli_query($con, $sql_l);
        $count_l = mysqli_num_rows($query_l);
        $flag = 0;
        if ($count_l > 0) {
            while ($fetch_l = mysqli_fetch_object($query_l)) {
                $approver_name = $fetch_l->approver_name;
                if ($approver_name == $apprvl_emp) {
                    $flag = $flag + 1;
                } else {
                    $flag = $flag + 0;
                }
            }
        } else {
            $flag = 0;
        }



        if (($fetch->letter_status == 0 && $flag != 0) || ($fetch->letter_status == 1 && $sign == $apprvl_emp)) {
            $CountOther = $CountOther + 1;
        }
    }
    return $CountOther;
}

function ReceivedLetter($con, $sessionid)
{
    $where = "y.`id` = x.`entered_by` AND x.`organisation`=p.`id`  AND x.`department`= a.`id` AND x.`letter_status`= '2' ";

    $sql = "SELECT DISTINCT(x.`id`),x.`entered_by`,x.`date`,x.`organisation`,x.`department`,x.`letter_type`,x.`letter_no`,x.`letter_date`,x.`sender`,
  x.`subject`,x.`letter_priority`,x.`attachment`,x.`received_through`,x.`docket_no`,x.`received_by`,x.`received_date`,x.`assign_to`,x.`comments`,
  x.`notes`,x.`letter_status`,x.`comptdt`, x.`created_on` , x.`status`, y.`fullname` ,p.`organisation` as o_nm, a.`dept_name` FROM
  recv_ltr_dtls x ,mstr_emp y,prj_organisation p , hr_department a  WHERE " . $where . " ORDER BY x.`id` DESC";


    $result = mysqli_query($con, $sql);

    $count = 0;
    while ($fetch222 = mysqli_fetch_object($result)) {
        $sql2 = "SELECT `dept_head` FROM `hr_employee_service_register` WHERE `department_id` = $fetch222->department limit 1";
        $query2 = mysqli_query($con, $sql2);
        while ($fetch2 = mysqli_fetch_object($query2)) {
            $dept_head = $fetch2->dept_head;
        }
        if ($dept_head == $_SESSION['ERP_SESS_ID']) {
            $count  =  $count + 1;
        }
    }
    return $count;
}

function TotalLtr($con, $sessionid)
{
    $HRPandingLetter = HRPandingLetter($con, $sessionid);
    $OtherPandingLetter = OtherPandingLetter($con, $sessionid);
    $ReceivedLetter = ReceivedLetter($con, $sessionid);

    $count = $HRPandingLetter + $OtherPandingLetter + $ReceivedLetter;
    return $count;
}


function LtrSender($con, $sessionid)
{
    if ($sessionid == '605' || $sessionid == '1') {
        $sql = "SELECT * FROM ltr_issu_sender WHERE sender_stat = '0'";
        $result = mysqli_query($con, $sql);
        $count = mysqli_num_rows($result);
        return $count;
    }
}
function LtrApprover($con, $sessionid)
{
    if ($sessionid == '605' || $sessionid == '1') {
        $sql = "SELECT * FROM ltr_issu_approver WHERE approver_stat = '0'";
        $result = mysqli_query($con, $sql);
        $count = mysqli_num_rows($result);
        return $count;
    }
}
function LtrSignatory($con, $sessionid)
{
    if ($sessionid == '605' || $sessionid == '1') {
        $sql = "SELECT * FROM ltr_issu_signatory WHERE signatory_stat = '0'";
        $result = mysqli_query($con, $sql);
        $count = mysqli_num_rows($result);
        return $count;
    }
}
function LtrAssigner($con, $sessionid)
{
    if ($sessionid == '605' || $sessionid == '1') {
        $sql = "SELECT * FROM ltr_recv_ltr_assigner WHERE status = '0'";
        $result = mysqli_query($con, $sql);
        $count = mysqli_num_rows($result);
        return $count;
    }
}
function categoryms($con, $sessionid)
{
    if ($sessionid == '594') {
        $sql = "SELECT * FROM prj_category WHERE status = '0'";
        $result = mysqli_query($con, $sql);
        $count = mysqli_num_rows($result);
        return $count;
    } else if ($sessionid == '82') {
        $sql = "SELECT * FROM prj_category WHERE status = '1'";
        $result = mysqli_query($con, $sql);
        $count = mysqli_num_rows($result);
        return $count;
    }
}
function subcategoryms($con, $sessionid)
{
    if ($sessionid == '594') {
        $sql = "SELECT * FROM prj_subcategory WHERE status = '0'";
        $result = mysqli_query($con, $sql);
        $count = mysqli_num_rows($result);
        return $count;
    } else if ($sessionid == '82') {
        $sql = "SELECT * FROM prj_subcategory WHERE status = '1'";
        $result = mysqli_query($con, $sql);
        $count = mysqli_num_rows($result);
        return $count;
    }
}
function groupms($con, $sessionid)
{
    if ($sessionid == '594') {
        $sql = "SELECT * FROM prj_group WHERE status = '0'";
        $result = mysqli_query($con, $sql);
        $count = mysqli_num_rows($result);
        return $count;
    } else if ($sessionid == '82') {
        $sql = "SELECT * FROM prj_group WHERE status = '1'";
        $result = mysqli_query($con, $sql);
        $count = mysqli_num_rows($result);
        return $count;
    }
}
function subgroupms($con, $sessionid)
{
    if ($sessionid == '594') {
        $sql = "SELECT * FROM prj_subgroup WHERE status = '0'";
        $result = mysqli_query($con, $sql);
        $count = mysqli_num_rows($result);
        return $count;
    } else if ($sessionid == '82') {
        $sql = "SELECT * FROM prj_subgroup WHERE status = '1'";
        $result = mysqli_query($con, $sql);
        $count = mysqli_num_rows($result);
        return $count;
    }
}
function materiams($con, $sessionid)
{
    if ($sessionid == '594') {
        $sql = "SELECT * FROM prj_materia WHERE status = '0'";
        $result = mysqli_query($con, $sql);
        $count = mysqli_num_rows($result);
        return $count;
    } else if ($sessionid == '82') {
        $sql = "SELECT * FROM prj_materia WHERE status = '1'";
        $result = mysqli_query($con, $sql);
        $count = mysqli_num_rows($result);
        return $count;
    }
}

// Created by Puja for the count of Total count approval for the Project pending
function TotalPenPrjCount($con, $sessionid)
{

    $url = "master/manage_project/mngproject.php";
    $menuid = getMenuById($con, $url);
    $maintable = "prj_project";
    $histrytable = "prj_project_apvl_histry";
    $mainstatus = "status"; //= main table where store approval status 
    $mainstage = "stage_no"; //= main table
    $maincreated_by = "created_by";

    $pending_count = gettotal_pendingcount($con, $maintable, $mainstatus, $mainstage, $menuid, '', $maincreated_by, $histrytable);

    if ($pending_count[0] > 0) {
        $totl_pcunt = $pending_count[0];
    } else {
        $totl_pcunt = 0;
    }
    return $totl_pcunt;
}
// end of puja Cration for Project funcation for pending approvals
//== master manage Sub-Project Created by Puja start
function TotalPenSubPrjCount($con, $sessionid)
{

    $url = "master/manage_project/mngsubproject.php";
    $menuid = getMenuById($con, $url);
    $maintable = "prj_subproject";
    $histrytable = "prj_subproject_apvl_histry"; // - history table 
    $mainstatus = "status"; //= main table where store approval status 
    $mainstage = "stage_no"; //= main table
    $maincreated_by = "created_by";

    $pending_count = gettotal_pendingcount($con, $maintable, $mainstatus, $mainstage, $menuid, '', $maincreated_by, $histrytable);

    if ($pending_count[0] > 0) {
        $totl_subpcunt = $pending_count[0];
    } else {
        $totl_subpcunt = 0;
    }
    return $totl_subpcunt;
}
// end master manage Sub-Project Created by Puja


function ttlpendgodown($con,$sessionid) {
  $url    = 'master/manage_godown/pendinggodown.php';
  $menuid = getMenuById($con, $url);
  $totl   = gettotal_pendingcount($con, 'prj_inventory','status','stage',$menuid,'','created_by','prj_inventory_histry');
  $count  = $totl[0];
  
  $ssesionid = $_SESSION['ERP_SESS_ID'];
  $hold_qry = mysqli_query($con,"SELECT x.*,x.id as xid,y.id,y.fullname as created,a.id,a.fullname,b.id,b.fullname,c.id,c.fullname,z.id,z.parent_name,z.mstr_type_name FROM prj_inventory x JOIN mstr_emp y ON x.created_by=y.id JOIN mstr_emp a ON x.godown_incharge=a.id JOIN mstr_emp b ON x.godown_mngr=b.id JOIN mstr_emp c ON x.godown_keeper=c.id JOIN master_type_dtls z ON x.godown_type=z.id JOIN (SELECT inventory_id, MAX(created_on) AS max_time FROM prj_inventory_histry GROUP BY inventory_id) latest_d ON x.id = latest_d.inventory_id JOIN prj_inventory_histry d ON x.id = d.inventory_id AND latest_d.max_time = d.created_on WHERE x.status = '4' AND (x.created_by = '$sessionid' OR d.approved_by = '$sessionid') AND z.parent_name='master-godowntype' ORDER BY x.`id` DESC");

  $hold_count = mysqli_num_rows($hold_qry);

  return $count + $hold_count;
}



function TotalprojectApproval($con, $sessionid)
{
    $categoryms = categoryms($con, $sessionid);
    $subcategoryms = subcategoryms($con, $sessionid);
    $groupms = groupms($con, $sessionid);
    $subgroupms = subgroupms($con, $sessionid);
    $materiams = materiams($con, $sessionid);
    $projct_cunt = TotalPenPrjCount($con, $sessionid);
    $subprojct_cunt = TotalPenSubPrjCount($con, $sessionid);
    $totalgodownmsterappr = ttlpendgodown($con,$sessionid);
    $count = $categoryms + $subcategoryms + $groupms + $subgroupms + $materiams + $projct_cunt + $subprojct_cunt + $totalgodownmsterappr;
    return $count;
}

function TotalLtrApproval($con, $sessionid)
{
    $LtrSender = LtrSender($con, $sessionid);
    $LtrApprover = LtrApprover($con, $sessionid);
    $LtrSignatory = LtrSignatory($con, $sessionid);
    $LtrAssigner = LtrAssigner($con, $sessionid);

    $count = $LtrSender + $LtrApprover + $LtrSignatory + $LtrAssigner;
    return $count;
}
//letter end


//===================== start resco module =======================//
function Alltotal_of_resco_cunt($con, $sessionid)
{
    $procreqs = totalprocmntReq($con, $sessionid);
    $value_ation = totalevaluetn($con, $sessionid);
    $add_unt = total_unt($con, $sessionid);
    $devic_dtl = total_devic($con, $sessionid);
    $client_dtl = total_client($con, $sessionid);
    $component_dtl = total_component($con, $sessionid);
    $bill_dtl = total_bill($con, $sessionid);
    $rescodpr = rescodprallpending($con, $sessionid);
    $allrentaprvls = $procreqs + $value_ation + $add_unt + $devic_dtl + $client_dtl + $component_dtl + $bill_dtl + $rescodpr;
    //$allrentaprvls = $procreqs;
    return $allrentaprvls;
}
function rescodpr($con, $sessionid)
{
    $ftchmstrdata = mysqli_query($con, "SELECT y.id as empID, y.fullname as name,z.loc_type FROM hr_employee_service_register x, mstr_emp y,hr_location z WHERE x.ref_id = 0 AND x.emp_name = y.id AND y.status='1' AND x.department_id='19' AND x.location_id=z.id AND z.loc_type='office' UNION (SELECT y.id as empID, x.emp_name as name,z.loc_type FROM hr_employee_service_register x, mstr_emp y,hr_location z WHERE x.ref_id <> 0 AND y.mstr_ref_id = x.ref_id AND y.status='1' AND x.department_id='19' AND x.location_id=z.id AND z.loc_type='office')");
    while ($rows = mysqli_fetch_object($ftchmstrdata)) {
        $get_datas[] = $rows->empID;
    }
    if (in_array($_SESSION['ERP_SESS_ID'], $get_datas)) {
        $result = mysqli_query($con, "SELECT rescoID FROM `resco_dpr` WHERE `by_Approve_ID`='' AND `status`!='2' GROUP BY `rdate`,`adminId` ORDER BY `rescoID` DESC");
    }
    $rowcount = mysqli_num_rows($result);
    return $rowcount;
}
function rescodprprblm($con, $sessionid)
{
    $ftchmstrdata = mysqli_query($con, "SELECT y.id as empID, y.fullname as name,z.loc_type FROM hr_employee_service_register x, mstr_emp y,hr_location z WHERE x.ref_id = 0 AND x.emp_name = y.id AND y.status='1' AND x.department_id='19' AND x.location_id=z.id AND z.loc_type='office' UNION (SELECT y.id as empID, x.emp_name as name,z.loc_type FROM hr_employee_service_register x, mstr_emp y,hr_location z WHERE x.ref_id <> 0 AND y.mstr_ref_id = x.ref_id AND y.status='1' AND x.department_id='19' AND x.location_id=z.id AND z.loc_type='office')");
    while ($rows = mysqli_fetch_object($ftchmstrdata)) {
        $get_data[] = $rows->empID;
    }
    if (in_array($_SESSION['ERP_SESS_ID'], $get_data)) {
        $result = mysqli_query($con, "SELECT resco_dpr.rescoID as xid,resco_dpr_problem.id,resco_dpr_prblm_dtls.id,resco_dpr_problem.id as prblmid,resco_dpr_problem.status as sstatus FROM resco_dpr  LEFT JOIN resco_dpr_problem ON resco_dpr.rescoID = resco_dpr_problem.dpr_id LEFT JOIN resco_dpr_prblm_dtls ON resco_dpr.rescoID = resco_dpr_prblm_dtls.dpr_id WHERE resco_dpr.prjproblemss!='' AND resco_dpr_problem.status='0' GROUP BY resco_dpr.rdate, resco_dpr.created_date ORDER BY resco_dpr.rdate DESC");
    } elseif ($_SESSION['ERP_SESS_ID']) {
        $result = mysqli_query($con, "SELECT id FROM `resco_dpr_problem`  WHERE status='2' AND raised_by='" . $_SESSION['ERP_SESS_ID'] . "' GROUP BY dpr_id ORDER BY created_on DESC");
    }
    $rowcount = mysqli_num_rows($result);
    return $rowcount;
}
function rescodprallpending($con, $sessionid)
{
    $sumtotals = rescodprprblm($con, $sessionid) + rescodpr($con, $sessionid);
    return $sumtotals;
}
///---- procurment request
/*function totalprocmntReq($con,$sessionid) {  /// procurment request
    $fstapp = array("89"); //89-ajeet kumar singh
    $sendapp = array("1","12"); // 1 kk sir//12 akhilesh sir
    $session_id = $_SESSION['ERP_SESS_ID'];
    if(in_array($session_id, $fstapp)){
      $get_apvl = mysqli_query($con,"SELECT id FROM resco_pr_req WHERE status = '1' AND approval='0' ORDER BY id DESC");
      $get_procreq = mysqli_num_rows($get_apvl);
    }
    else if(in_array($session_id, $sendapp)){
      $get_apvl = mysqli_query($con,"SELECT id FROM resco_pr_req WHERE status = '1' AND approval='1' ORDER BY id DESC ");
      $get_procreq = mysqli_num_rows($get_apvl);
    }
    else{
      $get_procreq = 0;
    }
    return $get_procreq;
    }*/
function resco_procrmnt_pending($con)
{
    $sessionid = $_SESSION['ERP_SESS_ID'];
    $menulink_url = 'resco/resco_panel/mng_procurment/req_approver_list.php';
    $menuid = getMenuById($con, $menulink_url); // provide menu id
    $query = "SELECT x.`id`,x.`project_id`,x.`subprj_id`,x.`placed_by`,x.`approval`,x.`apprv_stage` FROM `resco_pr_req` x WHERE x.`status`='1' AND x.`approval` IN ('0','2') ORDER BY x.id DESC";
    $result = mysqli_query($con, $query);
    $cntapprvrs = 0;
    while ($fetchp = mysqli_fetch_object($result)) {
        $project_id = $fetchp->project_id;
        $subprj_id = $fetchp->subprj_id;
        $main_id = $fetchp->id;
        $placed_by = $fetchp->placed_by;
        $approval = $fetchp->approval;
        $stage_no = $fetchp->apprv_stage;
        $deptid = getdeptid($con, $placed_by); //- dipartment id
        //- status with
        $histrytable = "resco_pr_req_history"; //- history table 
        $history_fornid = "rel_id";
        //$maintbl_id = $main_id; // - main table id
        $histry_apvlid = "approve_by"; //= history table approval by id
        $histry_act_status = 'status'; //= history table where approval status store
        $histry_remrk = "remark"; //history table 
        $stagenocol = "apvl_stage"; //- history table stage no

        $approver = checkbutton($con, $menuid, $stage_no, $approval, $project_id, $subprj_id, $deptid, "", $histrytable, $history_fornid, $main_id, $histry_apvlid, $histry_act_status, $placed_by);
        $approvers_array = explode(",", $approver);
        if (in_array($sessionid, $approvers_array)) {
            //$cntapprvrs += count($approvers_array);
            $cntapprvrs++;
        }
    }
    return $cntapprvrs;
}
function resco_procrmnt_hold($con)
{
    $sessionid = $_SESSION['ERP_SESS_ID'];
    $query1 = "SELECT id FROM `resco_pr_req` WHERE `status`='1' AND `approval`='4' AND `approved_by`='$sessionid'";

    $statement1 = mysqli_query($con, $query1);
    $holdcount = mysqli_num_rows($statement1);
    return $holdcount;
}
function totalprocmntReq($con)
{
    $all_cunt = resco_procrmnt_pending($con) + resco_procrmnt_hold($con);
    return $all_cunt;
}
function totalevaluetn($con, $sessionid)
{  // value evaluation
    $fstapp = array("489", "615");  // deepika biswal , 615- jogasish barik 
    $session_id = $_SESSION['ERP_SESS_ID'];
    if (in_array($session_id, $fstapp)) {
        $get_val = mysqli_query($con, "SELECT id FROM resco_valuation_add WHERE status = '1' AND apvl_status='0' ORDER BY id DESC");
        $get_val_atn = mysqli_num_rows($get_val);
        //return $get_val_atn;
    } else {
        $get_val_atn = 0;
    }
    return $get_val_atn;
}
function total_unt($con, $sessionid)
{  // add unit
    $fstapp = array("489", "615"); //489-deepika biswal 615-jogashish sir
    $session_id = $_SESSION['ERP_SESS_ID'];
    if (in_array($session_id, $fstapp)) {
        $get_unt = mysqli_query($con, "SELECT id FROM resco_prjdetails WHERE status = '1' AND apvl_status='0' ORDER BY id DESC");
        $get_add_unt = mysqli_num_rows($get_unt);
    } else {
        $get_add_unt = 0;
    }
    return $get_add_unt;
}
function total_devic($con, $sessionid)
{  /// device
    $fstapp = array("489");  // deepika biswal
    $sendapp = array("615"); //615=jogasish sir
    $session_id = $_SESSION['ERP_SESS_ID'];
    if (in_array($session_id, $fstapp)) {
        $get_apvl = mysqli_query($con, "SELECT id FROM `resco_device_details` WHERE `status` = '1' AND `apval_status` IN ('0') ORDER BY id DESC");
        $get_devic = mysqli_num_rows($get_apvl);
        //return $get_procreq;
    } else if (in_array($session_id, $sendapp)) {
        $get_apvl = mysqli_query($con, "SELECT id FROM `resco_device_details` WHERE `status` = '1' AND `apval_status` IN ('1') ORDER BY id DESC ");
        $get_devic = mysqli_num_rows($get_apvl);
        //return $get_procreq;
    } else {
        $get_devic = 0;
    }
    return $get_devic;
}
function total_client($con, $sessionid)
{  /// clients 28-06-23
    $url = 'resco/resco_panel/clientlist.php';
    $getmenuid = mysqli_query($con, "SELECT id FROM master_menu WHERE menu_link LIKE '" . $url . "'");
    $getmenid = mysqli_fetch_object($getmenuid);
    $menuid = $getmenid->id;
    $total =  gettotal_pendingcount($con, 'resco_add_client', 'apval_status', 'currentapprovalstage', $menuid, 'subprj_id', 'created_by', 'resco_add_client_apvl');
    if ($total[0] > 0) {
        $get_totalclint = $total[0];
    } else {
        $get_totalclint = 0;
    }
    return $get_totalclint;
    //return $total[0];
}
function total_component($con, $sessionid)
{  /// components
    $fstapp = array("615", "89"); //89=ajeet kumar singh, 615=jogasish sir
    $sendapp = array("489"); //489=deepika biswal
    $session_id = $_SESSION['ERP_SESS_ID'];
    if (in_array($session_id, $fstapp)) {
        $get_apvl = mysqli_query($con, "SELECT id FROM `resco_add_components` WHERE `status` = '1' AND `apval_status` IN ('0') ORDER BY id DESC");
        $get_devic = mysqli_num_rows($get_apvl);
        //return $get_procreq;
    } else if (in_array($session_id, $sendapp)) {
        $get_apvl = mysqli_query($con, "SELECT id FROM `resco_add_components` WHERE `status` = '1' AND `apval_status` IN ('1') ORDER BY id DESC ");
        $get_devic = mysqli_num_rows($get_apvl);
        //return $get_procreq;
    } else {
        $get_devic = 0;
    }
    return $get_devic;
}
function total_bill($con, $sessionid)
{  /// billing
    $fstapp = array("94"); //94=Arun indeer 
    $sendapp = array("765"); //765=Manoranjan Patra 
    $session_id = $_SESSION['ERP_SESS_ID'];
    if (in_array($session_id, $fstapp)) {
        $get_apvl = mysqli_query($con, "SELECT id FROM `resco_bill_unitvalu_invice` WHERE `status` = '1' AND `apval_status` IN ('0') ORDER BY id DESC");
        $get_devic = mysqli_num_rows($get_apvl);
        //return $get_procreq;
    } else if (in_array($session_id, $sendapp)) {
        $get_apvl = mysqli_query($con, "SELECT id FROM `resco_bill_unitvalu_invice` WHERE `status` = '1' AND `apval_status` IN ('2') ORDER BY id DESC");
        $get_devic = mysqli_num_rows($get_apvl);
        //return $get_procreq;
    } else {
        $get_devic = 0;
    }
    return $get_devic;
}
//===================== end resco module =======================//



//TeleCaller Start
function total_telecaller($con, $sessionid)
{
    if ($sessionid == '272') {
        $sql = "SELECT * FROM main_add_official_contacts WHERE status = '2'";
        $result = mysqli_query($con, $sql);
        $telecaller = mysqli_num_rows($result);
        return $telecaller;
    }
}
// end TeleCaller


function TotalMaster($con, $sessionid)
{
    $ttlpendbnkacc = ttlpendbnkacc($con, $sessionid);
    $TotalLtrApproval = TotalLtrApproval($con, $sessionid);
    $TotalprojectApproval = TotalprojectApproval($con, $sessionid);
    $totalBeneficiaryAppr = TotalPenBeniCount($con, $sessionid); // Sreedhar CREATED FOR BENEFICIARY
    $totallocalsupplierappr = TotalSupplierCount($con, $sessionid); //Created by Chetan for local supplier
    $totalarrearmsterappr = ttlpendarrear($con, $sessionid); //arrear master by chinmayee
    // $totalgodownmsterappr = ttlpendgodown($con, $sessionid);
    $totallocationapprcount = TotalLocationCount($con, $sessionid); //Created by Chetan for mange location
    $TotalorgCount          = TotalorgCount($con, $sessionid);
    $TotalbankCount         = TotalbankCount($con, $sessionid);
    $Totalcustomerapprvl = customerpendingcount($con, $sessionid);
    $total_pending_creditor = TotalcreditorApproval($con, $sessionid);
    $total_pending_policy = TotalpolicyApproval($con, $sessionid);
    $total_pending_quality = TotalqualityApproval($con, $sessionid);
    $totalmstrhrapprcount = master_hr_TotalCount($con, $sessionid);
    $Totalmeeting = ttl_meet($con, $sessionid);
    $dpraprrelaxpending = dpraprrelaxpending($con, $sessionid);
    $ttllegal=Totallegal($con, $sessionid);
    $count = $TotalLtrApproval + $ttlpendbnkacc + $TotalprojectApproval + $totalBeneficiaryAppr + $totalarrearmsterappr + $totallocationapprcount + $TotalorgCount + $TotalbankCount + $Totalcustomerapprvl + $total_pending_creditor + $totalmstrhrapprcount + $totalgodownmsterappr + $Totalmeeting+$total_pending_policy+$total_pending_quality+$dpraprrelaxpending+$ttllegal;
    return $count;
}
//manage Policy created by rakesh
function TotalpolicyApproval($con, $sessionid)
{
  $maintable = "fin_policy_details";
  $histrytable = "fin_policy_history_details";
  $status = "status";
  $stage = "stage_no";
  $created_by = "created_by";
  $url = "master/master_policy/policy_approval.php?policy_type=pending";
  $menuid = getMenuById($con, $url);
  $pending_count = gettotal_pendingcount($con, $maintable, $status, $stage, $menuid, '', $created_by, $histrytable);
  return $pending_count[0];
}
//end of coding 

//added by rakesh dt: 12/08/24
function TotalqualityApproval($con, $sessionid)
{
  $maintable = "fin_quality_details";
  $histrytable = "fin_quality_history_details";
  $status = "status";
  $stage = "stage_no";
  $created_by = "created_by";
  $url = "master/master_quality/quality_approval.php?quality_type=pending";
  $menuid = getMenuById($con, $url);
  $pending_count = gettotal_pendingcount($con, $maintable, $status, $stage, $menuid, '', $created_by, $histrytable);
  return $pending_count[0];
}
//end manage Policy created by rakesh
//manage location created by Chetan
function TotalLocationCount($con, $sessionid)
{
    $mngstate = mngstate($con, $sessionid);
    $mngdistrict = mngdistrict($con, $sessionid);
    $mngblock = mngblock($con, $sessionid);
    $mnggrnpyt = mnggrnpyt($con, $sessionid);
    $mngvillage = mngvillage($con, $sessionid);
    $count = $mngstate + $mngdistrict + $mngblock + $mnggrnpyt + $mngvillage;
    return $count;
}
// Manage location(state,district,block,gramapanchayat) created by chetan
function mngstate($con, $sessionid)
{
    $url = "master/manage_location/mngstate.php";
    $menuid = getMenuById($con, $url);
    $table = 'prj_state';
    $field = 'status';
    $field2 = 'stage_no';
    $crt_empid = 'created_by';
    $historytable = 'prj_state_history_details';
    $ld = gettotal_pendingcount($con, $table, $field, $field2, $menuid, '', $crt_empid, $historytable);
    return $ld[0];
}
function mngdistrict($con, $sessionid)
{
    $url = "master/manage_location/mngdistrict.php";
    $menuid = getMenuById($con, $url);
    $table = 'prj_district';
    $field = 'status';
    $field2 = 'stage_no';
    $crt_empid = 'created_by';
    $historytable = 'prj_district_history_details';
    $ld = gettotal_pendingcount($con, $table, $field, $field2, $menuid, '', $crt_empid, $historytable);
    return $ld[0];
}
function mngblock($con, $sessionid)
{
    $url = "master/manage_location/mngblock.php";
    $menuid = getMenuById($con, $url);
    $table = 'prj_block';
    $field = 'status';
    $field2 = 'stage_no';
    $crt_empid = 'created_by';
    $historytable = 'prj_block_history_details';
    $ld = gettotal_pendingcount($con, $table, $field, $field2, $menuid, '', $crt_empid, $historytable);
    return $ld[0];
}
function mnggrnpyt($con, $sessionid)
{
    $url = "master/manage_location/mnggpanchayat.php";
    $menuid = getMenuById($con, $url);
    $table = 'prj_gpanchayat';
    $field = 'status';
    $field2 = 'stage_no';
    $crt_empid = 'created_by';
    $historytable = 'prj_gpanchayat_history_details';
    $ld = gettotal_pendingcount($con, $table, $field, $field2, $menuid, '', $crt_empid, $historytable);
    return $ld[0];
}
function mngvillage($con, $sessionid)
{
    $url = "master/manage_location/mngvillage.php";
    $menuid = getMenuById($con, $url);
    $table = 'prj_village';
    $field = 'status';
    $field2 = 'stage_no';
    $crt_empid = 'created_by';
    $historytable = 'prj_village_history_details';
    $ld = gettotal_pendingcount($con, $table, $field, $field2, $menuid, '', $crt_empid, $historytable);
    return $ld[0];
}
// mange location function end
//Manage Bank.........
function TotalbankCount($con, $sessionid)
{
    $url          = "master_fin/manageBank/mng_bankname.php";
    $menuid       =  getMenuById($con, $url);;
    $table        = 'fin_bankname';
    $field        = 'status';
    $field2       = 'stage_no';
    $crt_empid    = 'created_by';
    $historytable = 'fin_bank_history_details';
    $ld           = gettotal_pendingcount($con, $table, $field, $field2, $menuid, '', $crt_empid, $historytable);
    return $ld[0];
}
//Manage Organisation..........
function TotalorgCount($con, $sessionid)
{

    $url            = "master_fin/mngorganization/mngorg.php";
    $menuid         =  getMenuById($con, $url);
    $table          = 'prj_organisation';
    $field          = 'status';
    $field2         = 'stage_no';
    $crt_empid      = 'created_by';
    $historytable   = 'prj_organization_history_details';
    $ld             = gettotal_pendingcount($con, $table, $field, $field2, $menuid, '', $crt_empid, $historytable);
    return $ld[0];
}
// Total pending count in local supplier used dynamicaliy created by Chetan
function TotalSupplierCount($con, $sessionid)
{
    $url = "master_fin/manage_local_supplier/mnglclsuplr.php";
    $menuid = getMenuById($con, $url);
    $table = 'fin_local_supplier';
    $field = 'isapprove';
    $field2 = 'stage_no';
    $crt_empid = 'created_by';
    $historytable = 'fin_local_supplier_history_details';
    $ld = gettotal_pendingcount($con, $table, $field, $field2, $menuid, '', $crt_empid, $historytable);
    return $ld[0];
}
// End of pending count in local supplier
function customerpendingcount($con, $sessionid)
{
    $url = "master_fin/customer/mngcustomer.php";
    $menuid         =  getMenuById($con, $url);
    $table          = 'fin_customers';
    $field          = 'cust_status';
    $field2         = 'stage_no';
    $bg_empid      = 'created_by';
    $historytable   = 'fin_customers_history_details';
    $ld             = gettotal_pendingcount($con, $table, $field, $field2, $menuid, '', $bg_empid, $historytable);
    return $ld[0];
}
function pending_crdtr_supplier($con, $sessionid)
{
    $sessionid = $_SESSION['ERP_SESS_ID'];
    $maintable = "prj_supplier";
    $histrytable = "prj_creditor_history_details";
    $status = "sup_status";
    $stage = "stage_no";
    $created_by = "created_by";
    $url = "master/creditor/mngcreditor.php";
    $menuid = getMenuById($con, $url);
    $pending_count = gettotal_pendingcount($con, $maintable, $status, $stage, $menuid, '', $created_by, $histrytable);
    return $pending_count[0];
}
function pending_crdtr_vendor($con, $sessionid)
{
    $sessionid = $_SESSION['ERP_SESS_ID'];
    $maintable = "prj_vendor";
    $histrytable = "fin_creditor_history_details";
    $status = "vendor_status";
    $stage = "stage_no";
    $created_by = "created_by";
    $url = "master/creditor/mngcreditor.php";
    $menuid = getMenuById($con, $url);

    //for pending count
    $pending_count = gettotal_pendingcount($con, $maintable, $status, $stage, $menuid, '', $created_by, $histrytable);
    return $pending_count[0];
}
function pending_crdtr_transport($con, $sessionid)
{
    $sessionid = $_SESSION['ERP_SESS_ID'];
    $maintable = "prj_transport";
    $histrytable = "prj_creditor_history_details";
    $status = "tport_status";
    $stage = "stage_no";
    $created_by = "created_by";
    $url = "master/creditor/mngcreditor.php";
    $menuid = getMenuById($con, $url);
    $pending_count = gettotal_pendingcount($con, $maintable, $status, $stage, $menuid, '', $created_by, $histrytable);
    return $pending_count[0];
}
function pending_crdtr_other($con, $sessionid)
{
    $sessionid = $_SESSION['ERP_SESS_ID'];
    $maintable = "prj_creditor";
    $histrytable = "prj_creditor_history_details";
    $status = "cred_status";
    $stage = "stage_no";
    $created_by = "created_by";
    $url = "master/creditor/mngcreditor.php";
    $menuid = getMenuById($con, $url);
    $pending_count = gettotal_pendingcount($con, $maintable, $status, $stage, $menuid, '', $created_by, $histrytable);
    return $pending_count[0];
}

function TotalcreditorApproval($con, $sessionid)
{
    $pending_supplier = pending_crdtr_supplier($con, $sessionid);
    $pending_vendor = pending_crdtr_vendor($con, $sessionid);
    $pending_transport = pending_crdtr_transport($con, $sessionid);
    $pending_other = pending_crdtr_other($con, $sessionid);
    $count = $pending_supplier + $pending_vendor + $pending_transport + $pending_other;
    return $count;
}
// Created by Sreedhar panigrahi for the count of Total count approval for the beneficiary pending
function TotalPenBeniCount($con, $sessionid)
{

    $url = "master_fin/beneficiary/beneficiary_acuntlist.php";
    $menuid = getMenuById($con, $url);
    $maintable = "fin_beneficiary_accuntdtls";
    $histrytable = "fin_beneficiary_accunt_apvl";
    $mainstatus = "apvl_status"; //= main table
    $mainstage = "stage_no"; //= main table
    $maincreated_by = "created_by";

    $pending_count = gettotal_pendingcount($con, $maintable, $mainstatus, $mainstage, $menuid, '', $maincreated_by, $histrytable);
    if ($pending_count[0] > 0) {
        return $pending_count[0];
    } else {
        return 0;
    }
}
// end of Sreeedhar Cration for beneficiary funcation for pending approvals
// charity start
function charity($con, $sessionid)
{
    if ($sessionid == '43') {
        $sql = "SELECT * FROM fin_charity_details WHERE status = 0";
        $result = mysqli_query($con, $sql);
        $count = mysqli_num_rows($result);
        return $count;
    } else if ($sessionid == '1') {
        $sql = "SELECT * FROM fin_charity_details WHERE status = 2";
        $result = mysqli_query($con, $sql);
        $count = mysqli_num_rows($result);
        return $count;
    }
}
// charity end
// fooding start
function fooding($con, $sessionid)
{

    $url    = 'finance/foodingrates/mngfoodexpense.php';
    $menuid = getMenuById($con, $url); // provide menu id
    $table  = 'fin_food_expense_details';
    $field  = 'status';
    $field2 = 'currentapprovalstage';
    $emp_id = $sessionid;

    $tblid = 'id';
    $dtlstable = "fin_food_expense_approval_details"; //details table name
    $dtlsrefidcol = "food_rate_id"; // parent id coulmn name in details table
    $dtlsapprovercol = "approved_by"; //to fetch approved by id from details table
    $dtlsstatuscol = "approved_status";
    $earray = gettotal_pendingcount($con, $table, $field, $field2, $menuid, '', $emp_id, '', '', '', $dtlstable, $dtlsrefidcol, $dtlsapprovercol, $dtlsstatuscol, $tblid);
    $count  = $earray[0];
    return $count;
}
// fooding end
// Banking approval start
function bankingapproval($con, $sessionid)
{
    $finance_req = fin_bank_approval($con, $sessionid);
    $expense_req = exp_bank_approval($con, $sessionid);
    $totalbankpayreqs = $finance_req + $expense_req;
    return $totalbankpayreqs;
}
function fin_bank_approval($con, $sessionid)
{
    $sql1 = mysqli_query($con, "SELECT `first_approver`,`sec_approver`,`third_approver`,`repayment_apprv` FROM`fin_payment_reqst_aprv` WHERE id='1'");
    $fetchqapprv1 = mysqli_fetch_object($sql1);
    $fetchqapprv1->first_approver;
    $first = explode(",", $fetchqapprv1->first_approver);

    $fetchqapprv1->sec_approver;
    $second = explode(",", $fetchqapprv1->sec_approver);

    $fetchqapprv1->third_approver;
    $third = explode(",", $fetchqapprv1->third_approver);

    $fetchqapprv1->third_approver;
    $repay = explode(",", $fetchqapprv1->repayment_apprv);

    if (in_array($sessionid, $first)) {
        $frstappvid = $sessionid;
    }
    if (in_array($sessionid, $second)) {
        $secondappvid = $sessionid;
    }
    if (in_array($sessionid, $third)) {
        $thirdappvid = $sessionid;
    }
    if (in_array($sessionid, $repay)) {
        $repayappvid = $sessionid;
    }
    if ($sessionid == $frstappvid) {
        $sql = "SELECT x.id as reqid, x.payreqdt, x.reqbyid, x.reqby, x.payreqfor, x.final_approved_date, x.status, y.fullname, z.id AS zid, z.pay_request_id, z.organisation_id, z.payreq_by_id, z.is_multiple_prnum, z.pr_num, z.payreq_dt, z.request_for, z.rqst_for_form_id, z.party_name, z.order_num, z.sub_prj, z.bms, z.payreq_amt, z.amt_range_id, z.amt_type, z.payreq_status, z.payment_status, z.bank_payment_sts, s.status, p.othrhead, p.prtclr,fa.id asfaid,fa.reqaprvlmsg,fa.payreq_status,fa.stat_msg_by,fa.created_on AS finaldt FROM `fin_payment_request` x, `mstr_emp` y, `fin_all_pay_request` z LEFT JOIN prj_organisation s ON (s.id = z.organisation_id) LEFT JOIN fin_payment_request_others p ON (z.pay_request_id = p.payreq_id) LEFT JOIN fin_payreq_aprvl_msg fa ON (z.pay_request_id = fa.payreqid) WHERE x.`reqbyid`=y.`id` AND x.`id`=z.`pay_request_id` AND x.`status`='1' AND z.`payreq_status` = '1' AND fa.stat_msg_by ='43' AND fa.created_on >='2023-01-01' AND z.bank_payment_sts ='0'";
        $result = mysqli_query($con, $sql);
        $count = mysqli_num_rows($result);
    }
    if ($sessionid == $secondappvid) {
        $sql = "SELECT x.id as reqid, x.payreqdt, x.reqbyid, x.reqby, x.payreqfor, x.final_approved_date, x.status, y.fullname, z.id AS zid, z.pay_request_id, z.organisation_id, z.payreq_by_id, z.is_multiple_prnum, z.pr_num, z.payreq_dt, z.request_for, z.rqst_for_form_id, z.party_name, z.order_num, z.sub_prj, z.bms, z.payreq_amt, z.amt_range_id, z.amt_type, z.payreq_status, z.payment_status, z.bank_payment_sts, s.status, p.othrhead, p.prtclr,fa.id asfaid,fa.reqaprvlmsg,fa.payreq_status,fa.stat_msg_by,fa.created_on AS finaldt FROM `fin_payment_request` x, `mstr_emp` y, `fin_all_pay_request` z LEFT JOIN prj_organisation s ON (s.id = z.organisation_id) LEFT JOIN fin_payment_request_others p ON (z.pay_request_id = p.payreq_id) LEFT JOIN fin_payreq_aprvl_msg fa ON (z.pay_request_id = fa.payreqid) WHERE x.`reqbyid`=y.`id` AND x.`id`=z.`pay_request_id` AND x.`status`='1' AND z.`payreq_status` = '1' AND fa.stat_msg_by ='43' AND fa.created_on >='2023-01-01' AND z.bank_payment_sts ='2'";
        $result = mysqli_query($con, $sql);
        $count = mysqli_num_rows($result);
    }
    if ($sessionid == $thirdappvid) {
        $sql = "SELECT x.id as reqid, x.payreqdt, x.reqbyid, x.reqby, x.payreqfor, x.final_approved_date, x.status, y.fullname, z.id AS zid, z.pay_request_id, z.organisation_id, z.payreq_by_id, z.is_multiple_prnum, z.pr_num, z.payreq_dt, z.request_for, z.rqst_for_form_id, z.party_name, z.order_num, z.sub_prj, z.bms, z.payreq_amt, z.amt_range_id, z.amt_type, z.payreq_status, z.payment_status, z.bank_payment_sts, s.status, p.othrhead, p.prtclr,fa.id asfaid,fa.reqaprvlmsg,fa.payreq_status,fa.stat_msg_by,fa.created_on AS finaldt FROM `fin_payment_request` x, `mstr_emp` y, `fin_all_pay_request` z LEFT JOIN prj_organisation s ON (s.id = z.organisation_id) LEFT JOIN fin_payment_request_others p ON (z.pay_request_id = p.payreq_id) LEFT JOIN fin_payreq_aprvl_msg fa ON (z.pay_request_id = fa.payreqid) WHERE x.`reqbyid`=y.`id` AND x.`id`=z.`pay_request_id` AND x.`status`='1' AND z.`payreq_status` = '1' AND fa.stat_msg_by ='43' AND fa.created_on >='2023-01-01' AND z.bank_payment_sts ='3'";
        $result = mysqli_query($con, $sql);
        $count = mysqli_num_rows($result);
    }
    if ($sessionid == $repayappvid) {
        $sql = "SELECT x.id as reqid, x.payreqdt, x.reqbyid, x.reqby, x.payreqfor, x.final_approved_date, x.status, y.fullname, z.id AS zid, z.pay_request_id, z.organisation_id, z.payreq_by_id, z.is_multiple_prnum, z.pr_num, z.payreq_dt, z.request_for, z.rqst_for_form_id, z.party_name, z.order_num, z.sub_prj, z.bms, z.payreq_amt, z.amt_range_id, z.amt_type, z.payreq_status, z.payment_status, z.bank_payment_sts, s.status, p.othrhead, p.prtclr,fa.id asfaid,fa.reqaprvlmsg,fa.payreq_status,fa.stat_msg_by,fa.created_on AS finaldt FROM `fin_payment_request` x, `mstr_emp` y, `fin_all_pay_request` z LEFT JOIN prj_organisation s ON (s.id = z.organisation_id) LEFT JOIN fin_payment_request_others p ON (z.pay_request_id = p.payreq_id) LEFT JOIN fin_payreq_aprvl_msg fa ON (z.pay_request_id = fa.payreqid) WHERE x.`reqbyid`=y.`id` AND x.`id`=z.`pay_request_id` AND x.`status`='1' AND z.`payreq_status` = '1' AND fa.stat_msg_by ='43' AND fa.created_on >='2023-01-01' AND (z.bank_payment_sts ='4' OR z.bank_payment_sts ='5' OR z.bank_payment_sts ='6')";
        $result = mysqli_query($con, $sql);
        $count = mysqli_num_rows($result);
    }
    return $count;
}
function exp_bank_approval($con, $sessionid)
{
    $sql1 = mysqli_query($con, "SELECT `first_approver`,`sec_approver`,`third_approver`,`repayment_apprv` FROM`fin_payment_reqst_aprv` WHERE id='1'");
    $fetchqapprv1 = mysqli_fetch_object($sql1);
    $fetchqapprv1->first_approver;
    $first = explode(",", $fetchqapprv1->first_approver);

    $fetchqapprv1->sec_approver;
    $second = explode(",", $fetchqapprv1->sec_approver);

    $fetchqapprv1->third_approver;
    $third = explode(",", $fetchqapprv1->third_approver);

    $fetchqapprv1->third_approver;
    $repay = explode(",", $fetchqapprv1->repayment_apprv);

    if (in_array($sessionid, $first)) {
        $frstappvid = $sessionid;
    }
    if (in_array($sessionid, $second)) {
        $secondappvid = $sessionid;
    }
    if (in_array($sessionid, $third)) {
        $thirdappvid = $sessionid;
    }
    if (in_array($sessionid, $repay)) {
        $repayappvid = $sessionid;
    }
    if ($sessionid == $frstappvid) {
        $sql = "SELECT x.`id`, x.`req_by`, x.`req_by_emp_code`, x.`req_no`, x.`req_time`, x.`req_for_emp_code`, x.`purpose`, x.`sub_project_id`, x.`bill_milestone`, x.`is_approve_show`, x.`total_amount`, x.`created_on`, x.`amt_range_id`, x.`nxt_aprvl_stage`, x.`created_by`, x.`bank_payment_sts`,ap.created_on AS apprvdt, a.`fullname`, cr.`fullname` as cr_full,b.`pname`, psp.`spname` FROM `exp_payment_request` x JOIN `exp_pyrq_aprvl_rcrd` ap ON x.`id` = ap.`exp_pyrq_id` JOIN `mstr_emp` cr ON x.`req_for` = cr.`id` JOIN `mstr_emp` a ON x.`req_by` = a.`id` JOIN `prj_project` b ON x.`project_id` = b.`id` LEFT JOIN `prj_subproject` psp ON x.`sub_project_id` = psp.`id` WHERE x.`status` = '1' AND x.`is_approve_show` ='3' AND ap.`aprvr_id`='43' AND ap.created_on >='2023-01-01' AND x.bank_payment_sts ='0'";

        $result = mysqli_query($con, $sql);
        $count = mysqli_num_rows($result);
    }
    if ($sessionid == $secondappvid) {
        $sql = "SELECT x.`id`, x.`req_by`, x.`req_by_emp_code`, x.`req_no`, x.`req_time`, x.`req_for_emp_code`, x.`purpose`, x.`sub_project_id`, x.`bill_milestone`, x.`is_approve_show`, x.`total_amount`, x.`created_on`, x.`amt_range_id`, x.`nxt_aprvl_stage`, x.`created_by`, x.`bank_payment_sts`,ap.created_on AS apprvdt, a.`fullname`, cr.`fullname` as cr_full,b.`pname`, psp.`spname` FROM `exp_payment_request` x JOIN `exp_pyrq_aprvl_rcrd` ap ON x.`id` = ap.`exp_pyrq_id` JOIN `mstr_emp` cr ON x.`req_for` = cr.`id` JOIN `mstr_emp` a ON x.`req_by` = a.`id` JOIN `prj_project` b ON x.`project_id` = b.`id` LEFT JOIN `prj_subproject` psp ON x.`sub_project_id` = psp.`id` WHERE x.`status` = '1' AND x.`is_approve_show` ='3' AND ap.`aprvr_id`='43' AND ap.created_on >='2023-01-01' AND x.bank_payment_sts ='2'";
        $result = mysqli_query($con, $sql);
        $count = mysqli_num_rows($result);
    }
    if ($sessionid == $thirdappvid) {
        $sql = "SELECT x.`id`, x.`req_by`, x.`req_by_emp_code`, x.`req_no`, x.`req_time`, x.`req_for_emp_code`, x.`purpose`, x.`sub_project_id`, x.`bill_milestone`, x.`is_approve_show`, x.`total_amount`, x.`created_on`, x.`amt_range_id`, x.`nxt_aprvl_stage`, x.`created_by`, x.`bank_payment_sts`,ap.created_on AS apprvdt, a.`fullname`, cr.`fullname` as cr_full,b.`pname`, psp.`spname` FROM `exp_payment_request` x JOIN `exp_pyrq_aprvl_rcrd` ap ON x.`id` = ap.`exp_pyrq_id` JOIN `mstr_emp` cr ON x.`req_for` = cr.`id` JOIN `mstr_emp` a ON x.`req_by` = a.`id` JOIN `prj_project` b ON x.`project_id` = b.`id` LEFT JOIN `prj_subproject` psp ON x.`sub_project_id` = psp.`id` WHERE x.`status` = '1' AND x.`is_approve_show` ='3' AND ap.`aprvr_id`='43' AND ap.created_on >='2023-01-01' AND x.bank_payment_sts ='3'";
        $result = mysqli_query($con, $sql);
        $count = mysqli_num_rows($result);
    }
    if ($sessionid == $repayappvid) {
        $sql = "SELECT x.`id`, x.`req_by`, x.`req_by_emp_code`, x.`req_no`, x.`req_time`, x.`req_for_emp_code`, x.`purpose`, x.`sub_project_id`, x.`bill_milestone`, x.`is_approve_show`, x.`total_amount`, x.`created_on`, x.`amt_range_id`, x.`nxt_aprvl_stage`, x.`created_by`, x.`bank_payment_sts`,ap.created_on AS apprvdt, a.`fullname`, cr.`fullname` as cr_full,b.`pname`, psp.`spname` FROM `exp_payment_request` x JOIN `exp_pyrq_aprvl_rcrd` ap ON x.`id` = ap.`exp_pyrq_id` JOIN `mstr_emp` cr ON x.`req_for` = cr.`id` JOIN `mstr_emp` a ON x.`req_by` = a.`id` JOIN `prj_project` b ON x.`project_id` = b.`id` LEFT JOIN `prj_subproject` psp ON x.`sub_project_id` = psp.`id` WHERE x.`status` = '1' AND x.`is_approve_show` ='3' AND ap.`aprvr_id`='43' AND ap.created_on >='2023-01-01' AND (x.bank_payment_sts ='4' OR x.bank_payment_sts ='5' OR x.bank_payment_sts ='6')";
        $result = mysqli_query($con, $sql);
        $count = mysqli_num_rows($result);
    }
    return $count;
}
// Banking approval

//master hr  start..
function master_hr_TotalCount($con, $sessionid)
{
    $mngplace = mngplace($con, $sessionid);
    $holiday = holiday($con, $sessionid);
    $addholiday = addholiday($con, $sessionid);
    $role_resp = role_resp($con, $sessionid);
    $mng_dep = mng_dep($con, $sessionid);
    $mstrbonus = mstrbonus($con, $sessionid);
    $mstrweekoff = mstrweekoff($con, $sessionid);
    $mstrtimeline = mstrtimeline($con, $sessionid);
    $editrole_resp = editrole_resp($con, $sessionid);
    $count = $mngplace + $holiday + $addholiday + $role_resp + $editrole_resp + $mng_dep + $mstrbonus + $mstrweekoff + $mstrtimeline;
    return $count;
}

// Manage place 
function mngplace($con, $sessionid)
{
    $sessionid = $_SESSION['ERP_SESS_ID'];
    $maintable = "hr_location";
    $histrytable = "hr_location_history";
    $status = "app_status";
    $stage = "stage";
    $created_by = "created_by";
    $url = "master_hr/new_mngloc.php?lo_type=all";
    $menuid = getMenuById($con, $url);
    $pending_count = gettotal_pendingcount($con, $maintable, $status, $stage, $menuid, '', $created_by, $histrytable);
    if ($pending_count[0] > 0) {
        $pcount = $pending_count[0];
    } else {
        $pcount = 0;
    }

    $result_Hold = mysqli_query($con, "SELECT x.*, z.`fullname`, y.`action_by` FROM `hr_location` x JOIN `mstr_emp` z ON x.`created_by` = z.`id` JOIN (SELECT `lo_id`, MAX(`created_on`) AS max_created_on FROM `hr_location_history` GROUP BY `lo_id`) latest_y ON x.`id` = latest_y.`lo_id` JOIN `hr_location_history` y ON x.`id` = y.`lo_id` AND latest_y.`max_created_on` = y.`created_on` WHERE x.`app_status` = '4' AND y.`action_by` = '$sessionid'");
    $total_Hold = mysqli_num_rows($result_Hold);


    $total = $pcount + $total_Hold;

    return $total;
}
// manage place end

//manage department start
function mng_dep($con, $sessionid)
{
    $sessionid = $_SESSION['ERP_SESS_ID'];
    $maintable = "hr_department";
    $histrytable = "hr_department_msg_dtls";
    $status = "app_status";
    $stage = "stage";
    $created_by = "created_by";
    $url = "master_hr/department/approval_mngdept.php?dept_type=pending";
    $menuid = getMenuById($con, $url);
    $pending_count = gettotal_pendingcount($con, $maintable, $status, $stage, $menuid, '', $created_by, $histrytable);

    if ($pending_count[0] > 0) {
        $pcount = $pending_count[0];
    } else {
        $pcount = 0;
    }

    $result_Hold = mysqli_query($con, "SELECT x.*, z.`fullname`, y.`action_by` FROM `hr_department` x JOIN `mstr_emp` z ON x.`created_by` = z.`id` JOIN (SELECT `dept_id`, MAX(`created_on`) AS max_created_on FROM `hr_department_msg_dtls` GROUP BY `dept_id`) latest_y ON x.`id` = latest_y.`dept_id` JOIN `hr_department_msg_dtls` y ON x.`id` = y.`dept_id` AND latest_y.`max_created_on` = y.`created_on` WHERE x.`app_status` = '4' AND y.`action_by` = '$sessionid'");
    $total_Hold = mysqli_num_rows($result_Hold);


    $total = $pcount + $total_Hold;

    return $total;
}
//manage department end

//Master-Bonus Start
function mstrbonus($con, $sessionid)
{
    $sessionid = $_SESSION['ERP_SESS_ID'];
    $maintable = "hr_bonus";
    $histrytable = "hr_bonus_history";
    $status = "b_status";
    $stage = "stage_no";
    $created_by = "created_by";
    $url = "master_hr/bonus/add_bonus_list.php";
    $menuid = getMenuById($con, $url);
    $pending_count = gettotal_pendingcount($con, $maintable, $status, $stage, $menuid, '', $created_by, $histrytable);

    if ($pending_count[0] > 0) {
        $pcount = $pending_count[0];
    } else {
        $pcount = 0;
    }

    return $pcount;
}
//Master-Bonus End
//Master-Weekoff Start
function mstrweekoff($con, $sessionid)
{
    $sessionid = $_SESSION['ERP_SESS_ID'];
    $maintable = "hr_weekoff";
    $histrytable = "hr_weekoff_history";
    $status = "status";
    $stage = "stage";
    $created_by = "created_by";
    $url = "master_hr/week_off/week_off_all_list.php";
    $menuid = getMenuById($con, $url);
    $pending_count = gettotal_pendingcount($con, $maintable, $status, $stage, $menuid, '', $created_by, $histrytable);
    if ($pending_count[0] > 0) {
        $pcount = $pending_count[0];
    } else {
        $pcount = 0;
    }
    return $pcount;
}
//Master-Weekoff End
//Emp_Time_Line Start
function mstrtimeline($con, $sessionid)
{
    $sessionid = $_SESSION['ERP_SESS_ID'];
    $maintable = "hr_time_line";
    $histrytable = "hr_time_line_history";
    $status = "status";
    $stage = "stage";
    $created_by = "created_by";
    $url = "master_hr/time_line/time_line_all_list.php";
    $menuid = getMenuById($con, $url);
    $pending_count = gettotal_pendingcount($con, $maintable, $status, $stage, $menuid, '', $created_by, $histrytable);
    if ($pending_count[0] > 0) {
        $pcount = $pending_count[0];
    } else {
        $pcount = 0;
    }
    return $pcount;
}
//Emp_Time_Line End

// holiday master
function holiday($con, $sessionid)
{
    $sessionid = $_SESSION['ERP_SESS_ID'];
    $maintable = "hr_holidays";
    $histrytable = "hr_common_holidays_history";
    $status = "comm_app_status";
    $stage = "comm_stage";
    $created_by = "comm_created_by";
    $url = "master_hr/holidays/pending_common_holiday.php?lo_type=pending";
    $menuid = getMenuById($con, $url);
    $pending_count = gettotal_pendingcount($con, $maintable, $status, $stage, $menuid, '', $created_by, $histrytable);

    if ($pending_count[0] > 0) {
        $pcount = $pending_count[0];
    } else {
        $pcount = 0;
    }
    $result_Hold = mysqli_query($con, "SELECT x.*,x.id as x_id, z.`fullname`, y.`id`, y.`lname` FROM `hr_holidays` x,`mstr_emp` z ,`hr_location` y WHERE x.`comm_created_by` = z.`id` AND x.`office`= y.`id`AND x.`comm_app_status`='4' AND x.`holiday_status`= 1 AND x.`comm_action_by` = '$sessionid'");
    $total_Hold = mysqli_num_rows($result_Hold);


    $total = $pcount + $total_Hold;

    return $total;
}

function addholiday($con, $sessionid)
{
    $sessionid = $_SESSION['ERP_SESS_ID'];
    $maintable = "hr_holidays";
    $histrytable2 = "hr_additional_holidays_history";
    $status2 = "add_app_status";
    $stage2 = "add_stage";
    $created_by2 = "add_created_by";
    $url2 = "master_hr/holidays/holiday_master_all.php";
    $menuid2 = getMenuById($con, $url2);
    $pending_count2 = gettotal_pendingcount($con, $maintable, $status2, $stage2, $menuid2, '', $created_by2, $histrytable2);

    if ($pending_count2[0] > 0) {
        $pcount = $pending_count2[0];
    } else {
        $pcount = 0;
    }
    $result_Hold = mysqli_query($con, "SELECT x.*,x.id as x_id, z.`fullname`, y.`id`, y.`lname` FROM `hr_holidays` x,`mstr_emp` z ,`hr_location` y WHERE x.`add_created_by` = z.`id` AND x.`office`= y.`id`AND x.`add_app_status`='4' AND x.`holiday_status`= 2 AND x.`add_action_by` = '$sessionid'");
    $total_Hold = mysqli_num_rows($result_Hold);


    $total = $pcount + $total_Hold;

    return $total;
}
// holiday master end


// Role & Responsibility Start
function role_resp($con, $sessionid)
{
    $sessionid = $_SESSION['ERP_SESS_ID'];
    $maintable = "hr_emp_role";
    $histrytable = "hr_emp_role_history";
    $status = "app_status";
    $stage = "stage";
    $created_by = "created_by";
    $url = "master_hr/roles_resp/pending_roles_resp.php?lo_type=pending";
    $menuid = getMenuById($con, $url);
    $pending_count = gettotal_pendingcount($con, $maintable, $status, $stage, $menuid, '', $created_by, $histrytable);

    if ($pending_count[0] > 0) {
        $pcount = $pending_count[0];
    } else {
        $pcount = 0;
    }
    $result_Hold = mysqli_query($con, "SELECT x.*, x.id as x_id, p.`pname`, s.`spname`, o.`organisation`, d.`dept_name`, a.`fullname` as emp_name, b.`fullname` as c_by, u.`unit_name` FROM `hr_emp_role` x INNER JOIN `prj_project` p ON x.`prj_id`= p.`id` INNER JOIN `prj_subproject` s ON x.`sub_prj`= s.`id` INNER JOIN `prj_organisation` o ON x.`org_id`= o.`id` INNER JOIN `mstr_emp` a ON x.`emp_id`= a.`id` INNER JOIN `mstr_emp` b ON x.`created_by`= b.`id` INNER JOIN `hr_department` d ON x.`dep_id`= d.`id` LEFT JOIN `module_bsns_unit` u ON x.`bu_name`= u.`id` WHERE x.`app_status`='4' AND x.`action_by` = '$sessionid'");
    $total_Hold = mysqli_num_rows($result_Hold);


    $total = $pcount + $total_Hold;

    return $total;
}

function editrole_resp($con, $sessionid)
{
    $sessionid = $_SESSION['ERP_SESS_ID'];
    $maintable = "hr_emp_role_editted";
    $histrytable = "hr_emp_role_history";
    $status = "app_status";
    $stage = "stage";
    $created_by = "created_by";
    $url = "master_hr/roles_resp/pending_roles_resp.php?lo_type=pending";
    $menuid = getMenuById($con, $url);
    $pending_count = gettotal_pendingcount($con, $maintable, $status, $stage, $menuid, '', $created_by, $histrytable);

    if ($pending_count[0] > 0) {
        $pcount = $pending_count[0];
    } else {
        $pcount = 0;
    }
    $result_Hold = mysqli_query($con, "SELECT x.*, x.id as x_id, p.`pname`, s.`spname`, o.`organisation`, d.`dept_name`, a.`fullname` as emp_name, b.`fullname` as c_by, u.`unit_name` FROM `hr_emp_role_editted` x INNER JOIN `prj_project` p ON x.`prj_id`= p.`id` INNER JOIN `prj_subproject` s ON x.`sub_prj`= s.`id` INNER JOIN `prj_organisation` o ON x.`org_id`= o.`id` INNER JOIN `mstr_emp` a ON x.`emp_id`= a.`id` INNER JOIN `mstr_emp` b ON x.`created_by`= b.`id` INNER JOIN `hr_department` d ON x.`dep_id`= d.`id` LEFT JOIN `module_bsns_unit` u ON x.`bu_name`= u.`id` WHERE x.`app_status`='4' AND x.`edit_id`!=0 AND x.`action_by` = '$sessionid'");
    $total_Hold = mysqli_num_rows($result_Hold);


    $total = $pcount + $total_Hold;

    return $total;
}
// Role & Responsibility End

// master hr end...


// ===========target Vs achivemnt by sreedhar===========
function totalTargetpen($con, $sessionid)
{
    $sql99 = mysqli_query($con, "SELECT DISTINCT a.reporting_person FROM mstr_emp b LEFT JOIN hr_employee_service_register a ON ((a.ref_id=0 AND a.emp_name=b.id) OR (a.ref_id!=0 AND b.mstr_ref_id = a.ref_id)) WHERE a.reporting_person!=0 AND b.status='1' AND b.id IN(SELECT emp_id FROM target )");
    if (mysqli_num_rows($sql99)) {
        while ($ress = mysqli_fetch_assoc($sql99)) {
            $repemp[] = $ress['reporting_person'];
        }
    }
    //echo"<br>sessionid=".$sessionid;
    if (in_array($sessionid, $repemp)) {

        $sql = "SELECT a.id,a.tar_no,a.emp_id,a.tar_cat,a.status,a.supervisor,a.created as tr_created,b.fullname,SUM(c.frequency) as frequency,SUM(c.amnt) as amnt,SUM(c.qnty) as qnty,SUM(c.tat) as tat FROM target a LEFT JOIN mstr_emp b ON a.emp_id=b.id LEFT JOIN target_dtls c ON c.tar_id=a.id  LEFT JOIN hr_employee_service_register f ON ((f.ref_id=0 AND f.emp_name=a.emp_id) OR (f.ref_id!=0 AND b.mstr_ref_id = f.ref_id)) LEFT JOIN hr_department g ON g.id=f.department_id where (a.emp_id=$sessionid OR f.reporting_person=$sessionid) AND a.tar_no IS NOT NULL AND a.status=0 GROUP BY a.tar_no DESC";
        $result = mysqli_query($con, $sql);
        $count = mysqli_num_rows($result);
        return $count;
    } else return 0;
}
function totalAchpen($con, $sessionid)
{
    $finalapvemp[] = 1;

    $sql99 = mysqli_query($con, "SELECT DISTINCT a.reporting_person FROM mstr_emp b LEFT JOIN hr_employee_service_register a ON ((a.ref_id=0 AND a.emp_name=b.id) OR (a.ref_id!=0 AND b.mstr_ref_id = a.ref_id)) WHERE a.reporting_person!=0 AND b.status='1' AND b.id IN(SELECT emp_id FROM target WHERE id IN(SELECT tar_id FROM target_achieved))");
    if (mysqli_num_rows($sql99)) {
        while ($ress = mysqli_fetch_assoc($sql99)) {
            $repemp[] = $ress['reporting_person'];
        }
    }
    if (in_array($sessionid, $repemp)) { //Reporting person login

        $sql = "SELECT b.*,a.emp_id FROM target_achieved b RIGHT JOIN target a ON a.id=b.tar_id LEFT JOIN mstr_emp c ON a.emp_id=c.id LEFT JOIN hr_employee_service_register f ON ((f.ref_id=0 AND f.emp_name=a.emp_id) OR (f.ref_id!=0 AND c.mstr_ref_id = f.ref_id)) LEFT JOIN hr_department g ON g.id=f.department_id where (a.emp_id=$sessionid OR f.reporting_person=$sessionid) AND b.id IS NOT NULL AND b.status=0 GROUP BY a.tar_no desc";

        $result = mysqli_query($con, $sql);
        $count = mysqli_num_rows($result);
        return $count;
    }
    if (in_array($sessionid, $finalapvemp)) { //mngmt login

        $sql = "SELECT b.*,a.emp_id FROM target_achieved b RIGHT JOIN target a ON a.id=b.tar_id LEFT JOIN mstr_emp c ON a.emp_id=c.id LEFT JOIN hr_employee_service_register f ON ((f.ref_id=0 AND f.emp_name=a.emp_id) OR (f.ref_id!=0 AND c.mstr_ref_id = f.ref_id)) LEFT JOIN hr_department g ON g.id=f.department_id where b.status=2 AND b.id IS NOT NULL  GROUP BY a.tar_no desc";

        $result = mysqli_query($con, $sql);
        $count = mysqli_num_rows($result);
        return $count;
    }
}
function totalTarVsAch($con, $sessionid)
{
    $totalTargetpen = totalTargetpen($con, $sessionid);
    $totalAchpen    = totalAchpen($con, $sessionid);
    $count          = $totalTargetpen + $totalAchpen;
    return $count;
}

// ===========target Vs achivemnt by sreedhar===========
function arrearattpending($con, $sessionid)
{
    $url    = 'hr/arrear/mngarrear.php';
    $menuid = getMenuById($con, $url);
    $totl   = gettotal_pendingcount($con, 'hr_arrear_enrty', 'status', 'stage_no', $menuid, '', 'created_by', 'hr_arrear_message');
    $count  = $totl[0];
    return $count;
}
function wfhappending($con, $sessionid)
{
    $url    = 'hr/WFH/hr_wfh_list.php';
    $menuid = getMenuById($con, $url);
    $totl   = gettotal_pendingcount($con, 'hr_wfh_emp_details', 'status', 'stage', $menuid, '', 'created_by', ' hr_wfh_msg_details');
    $count  = $totl[0];
    return $count;
}
function wfhrecappending($con, $sessionid)
{
    $url    = 'hr/WFH/hr_wfh_list.php';
    $menuid = getMenuById($con, $url);
    $totl   = gettotal_pendingcount($con, ' hr_wfh_emp_details', 'reconcile_status', 'reconcile_stage', $menuid, '', 'created_by', ' hr_wfh_reconcile_msg');
    $count  = $totl[0];
    return $count;
}

function dprallpending($con, $sessionid)
{
    $sessionid = $_SESSION['ERP_SESS_ID'];
    $maintable = "hr_emp_dpr";
    $histrytable = "hr_emp_dpr_history";
    $status = "app_status";
    $stage = "stage";
    $created_by = "created_by";
    $url = "hr/dpr_all/approval_dpr.php?lo_type=pending";
    $menuid = getMenuById($con, $url);
    /*
    $pending_count = gettotal_pendingcount($con, $maintable, $status, $stage, $menuid, '', $created_by, $histrytable);

    if ($pending_count[0] > 0) {
        $pcount = $pending_count[0];
    } else {
        $pcount = 0;
    }
    */
    //-----------06-03-2025 Start
    $res= mysqli_query($con, "SELECT x.*, x.id as x_id, p.`pname`, s.`spname`, o.`organisation`, d.`dept_name`, a.`fullname` as emp_name, b.`fullname` as c_by, u.`unit_name` FROM `hr_emp_dpr` x INNER JOIN `hr_emp_role` y ON x.`role_id`= y.`unique_id` INNER JOIN `prj_project` p ON y.`prj_id`= p.`id` INNER JOIN `prj_subproject` s ON y.`sub_prj`= s.`id` INNER JOIN `prj_organisation` o ON y.`org_id`= o.`id` INNER JOIN `mstr_emp` a ON x.`emp_id`= a.`id` INNER JOIN `mstr_emp` b ON x.`created_by`= b.`id` INNER JOIN `hr_department` d ON y.`dep_id`= d.`id` LEFT JOIN `module_bsns_unit` u ON y.`bu_name`= u.`id` WHERE x.`app_status` IN ( '0','2')");
    $sl = 0;
    while ($fetch = mysqli_fetch_object($res)) {
        $stat = $fetch->app_status;
        $stage_no = $fetch->stage;
        $dt = $fetch->created_on;
        $datefomat = getdateformat($con); //D-M-Y
        $dts = date($datefomat, strtotime($dt));
        $table = "hr_emp_dpr_history";
        $fieldname = "dpr_id";
        $refid = $fetch->x_id;
        $refcolmn = "app_status";
        $getfield = "stage_remark";
        $empid = $fetch->created_by;
        $deptid = getdeptid($con, $empid);
        $approver_array = array();
        $project_id = '';
        $subproj_id = '';
        $request_amount ='';
        $employeeid = getapprover($con, $menuid, $stage_no, $stat, $project_id, $subproj_id, $deptid, $request_amount, $empid);
        $approver_array[] = $employeeid;
        // if ($lo_type == 'pending'){
            //---------New Added
            if (in_array(1, $approver_array)) {
                array_push($approver_array, 42);
            }
            if (in_array(1, $approver_array)) {
                array_push($approver_array, 895);
            }
            if (in_array(1, $approver_array)) {
                array_push($approver_array, 12);
            }
            $employees = implode(",", $approver_array);
            $approver_values = explode(',', $employees);
            //---------New Added
            if (in_array($sessionid, $approver_values)) {
                $sl++;
            }
        // }
    }
    $pcount = $sl;
    //-----------06-03-2025 End
    $result_Hold = mysqli_query($con, "SELECT x.*, x.id as x_id, p.`pname`, s.`spname`, o.`organisation`, d.`dept_name`, a.`fullname` as emp_name, b.`fullname` as c_by, u.`unit_name` FROM `hr_emp_dpr` x INNER JOIN `hr_emp_role` y ON x.`role_id`= y.`unique_id` INNER JOIN `prj_project` p ON y.`prj_id`= p.`id` INNER JOIN `prj_subproject` s ON y.`sub_prj`= s.`id` INNER JOIN `prj_organisation` o ON y.`org_id`= o.`id` INNER JOIN `mstr_emp` a ON x.`emp_id`= a.`id` INNER JOIN `mstr_emp` b ON x.`created_by`= b.`id` INNER JOIN `hr_department` d ON y.`dep_id`= d.`id` LEFT JOIN `module_bsns_unit` u ON y.`bu_name`= u.`id` WHERE x.`app_status`='4' AND x.`action_by` = '$sessionid'");
    $total_Hold = mysqli_num_rows($result_Hold);
    $total = $pcount + $total_Hold;
    return $total;
}


function dpraprrelaxpending($con, $sessionid)
{
    $sessionid = $_SESSION['ERP_SESS_ID'];
    $maintable = "hr_dpr_emp_main";
    $histrytable = "hr_dpr_emp_main_history";
    $status = "status";
    $stage = "stage";
    $created_by = "created_by";
    $url = "master_hr/dpr_relax/dpr_emp_all_list.php";
    $menuid = getMenuById($con, $url);
    $pending_count = gettotal_pendingcount($con, $maintable, $status, $stage, $menuid, '', $created_by, $histrytable);

    if ($pending_count[0] > 0) {
        $pcount = $pending_count[0];
    } else {
        $pcount = 0;
    }
    $result_Hold = mysqli_query($con, "SELECT * FROM hr_dpr_emp_main WHERE created_on<>'0000-00-00 00:00:00' AND status = '4' AND id IN (SELECT main_dpr_id FROM hr_dpr_emp_main_history WHERE action_by = '$sessionid' ORDER BY id DESC)");
    $total_Hold = mysqli_num_rows($result_Hold);
    $total = $pcount + $total_Hold;
    return $total;
}

function dprcnclrelaxpending($con, $sessionid)
{
    $sessionid = $_SESSION['ERP_SESS_ID'];
    $maintable = "hr_dpr_emp_cancel";
    $histrytable = "hr_dpr_emp_cancel_history";
    $status = "status";
    $stage = "stage";
    $created_by = "created_by";
    $url = "master_hr/dpr_relax/dpr_emp_all_list.php";
    $menuid = getMenuById($con, $url);
    $pending_count = gettotal_pendingcount($con, $maintable, $status, $stage, $menuid, '', $created_by, $histrytable);

    if ($pending_count[0] > 0) {
        $pcount = $pending_count[0];
    } else {
        $pcount = 0;
    }
    $result_Hold = mysqli_query($con, "SELECT * FROM hr_dpr_emp_cancel WHERE created_on<>'0000-00-00 00:00:00' AND status = '4' AND id IN (SELECT cancel_dpr_id FROM hr_dpr_emp_cancel_history WHERE action_by = '$sessionid' ORDER BY id DESC)");
    $total_Hold = mysqli_num_rows($result_Hold);
    $total = $pcount + $total_Hold;
    return $total;
}


function bonuspending($con, $sessionid)
{
    $sessionid = $_SESSION['ERP_SESS_ID'];
    $maintable = "hr_bonus_request";
    $histrytable = "hr_bonus_request_history";
    $status = "b_status";
    $stage = "stage_no";
    $created_by = "created_by";
    $url = "hr/bonus/add_bonus_request_list.php";
    $menuid = getMenuById($con, $url);
    $pending_count = gettotal_pendingcount($con, $maintable, $status, $stage, $menuid, '', $created_by, $histrytable);

    if ($pending_count[0] > 0) {
        $pcount = $pending_count[0];
    } else {
        $pcount = 0;
    }
    // $result_Hold = mysqli_query($con, "SELECT a.id as ids,a.created_on as created_at,a.*,b.*,c.*,c.id as empIds,d.*,d.id as orgId FROM hr_bonus_request a, master_type_dtls b, mstr_emp c, prj_organisation d WHERE a.b_type=b.mstr_type_value AND a.created_by=c.id AND a.org_id=d.id AND a.b_id IN (SELECT id FROM `hr_bonus` WHERE b_status=1) AND (a.b_status='0' || a.b_status='2')");
    // $total_Hold = mysqli_num_rows($result_Hold);
    // $total = $pcount + $total_Hold;
    return $pcount;
}


function ttlpendarrear($con, $sessionid)
{
    $url    = 'master_hr/arrear/arrear_list.php';
    $menuid = getMenuById($con, $url);
    $totl   = gettotal_pendingcount($con, ' hr_arrear_mstr', 'status', 'stage_no', $menuid, '', 'created_by', '  hr_arrear_mstr_dtls');
    $count  = $totl[0];
    return $count;
}

/*
function ttlpendgodown($con, $sessionid)
{
    $url    = 'master/manage_godown/pendinggodown.php';
    $menuid = getMenuById($con, $url);
    $totl   = gettotal_pendingcount($con, ' prj_inventory', 'appr_status', 'stage', $menuid, '', 'created_by', '  prj_inventory_histry');
    $count  = $totl[0];

    $ssesionid = $_SESSION['ERP_SESS_ID'];
    $hold_qry = mysqli_query($con, "SELECT x.*,x.id as xid,y.id,y.fullname as created,a.id,a.fullname,b.id,b.fullname,c.id,c.fullname FROM prj_inventory x JOIN mstr_emp y ON x.created_by=y.id JOIN mstr_emp a ON x.godown_incharge=a.id JOIN mstr_emp b ON x.godown_mngr=b.id JOIN mstr_emp c ON x.godown_keeper=c.id JOIN (SELECT inventory_id, MAX(created_on) AS max_time FROM prj_inventory_histry GROUP BY inventory_id) latest_d ON x.id = latest_d.inventory_id JOIN prj_inventory_histry d ON x.id = d.inventory_id AND latest_d.max_time = d.created_on WHERE x.appr_status = '4' AND (x.created_by = '$sessionid' OR d.approved_by = '$sessionid') ORDER BY x.`id` DESC");

    $hold_count = mysqli_num_rows($hold_qry);

    return $count + $hold_count;
}
*/

//===========general approval STARTS gHere============================
function TotalGenAprvl($con, $sessionid)
{
    $genaprvlpend = genaprvlpend($con, $sessionid);

    $allgeneral = $genaprvlpend;
    return $allgeneral;
}
function genaprvlpend($con, $sessionid)
{
    $sessionid = $_SESSION['ERP_SESS_ID'];
    $url = 'general_approval/approval_panel/pending_gen_apprvl.php';
    $menuid = getMenuById($con, $url);
    $totl = gettotal_pendingcount($con, 'general_entry', 'status', 'stage', $menuid, '', 'req_by', 'general_histry');

    $count = $totl[0];

    $ssesionid = $_SESSION['ERP_SESS_ID'];
    $result = mysqli_query($con, "SELECT x.*,x.id as xid,y.id,y.pname,z.id,z.spname,w.id,w.organisation,a.id,a.fullname,b.id,b.parent_id,b.mstr_type_value FROM general_entry x JOIN prj_project y ON x.project=y.id JOIN prj_subproject z ON x.sub_project=z.id JOIN prj_organisation w ON x.organization_id=w.id JOIN mstr_emp a ON x.responsible_person=a.id JOIN master_type_dtls b ON x.purpose=b.id JOIN (SELECT gen_id, MAX(created_on) AS max_time FROM general_histry GROUP BY gen_id) latest_c ON x.id = latest_c.gen_id JOIN general_histry c ON x.id = c.gen_id AND latest_c.max_time = c.created_on WHERE x.status = '4' AND (x.req_by = '$ssesionid' OR c.approved_by = '$ssesionid') AND b.parent_id=29");
    $total_results = mysqli_num_rows($result);
    return $count + $total_results;
}


//general approval ENDS gHere=============================
//===========IT Development STARTS Here============================

function notassignpend($con, $sessionid)
{
    $assetID = ["74", "545", "579", "809"];
    if (in_array($_SESSION["ERP_SESS_ID"], $assetID)) {
        $result = mysqli_query($con, "SELECT x.*,x.id as xid,x.status as xstatus,x.task_id as xtaskId,a.id,a.fullname,b.id,b.fullname,c.id,c.fullname,y.id,y.menu_nme,y.parent_id,z.id,z.menu_nme,d.task_id,d.messgae_by FROM it_dev_task_create as x LEFT JOIN mstr_emp as a ON x.assigned_by=a.id LEFT JOIN mstr_emp as b ON x.assigned_to=b.id LEFT JOIN mstr_emp as c ON x.reporter=c.id LEFT JOIN it_dev_complain_message as d ON x.id=d.task_id LEFT JOIN master_menu as y ON x.modul=y.id LEFT JOIN master_menu as z ON x.sub_modul=z.id WHERE x.type=1 AND x.status='5' GROUP BY x.task_id ORDER BY x.id DESC");
        $notassignpend = mysqli_num_rows($result);

        return $notassignpend;
    }
}
function mypend($con, $sessionid)
{
    $sessionid = $_SESSION['ERP_SESS_ID'];
    $result1 = mysqli_query($con, "SELECT x.*,x.id as xid,x.status as xstatus,x.task_id as xtaskId,a.id,a.fullname,b.id,b.fullname,c.id,c.fullname,y.id,y.menu_nme,y.parent_id,z.id,z.menu_nme,d.task_id,d.messgae_by FROM it_dev_task_create as x LEFT JOIN mstr_emp as a ON x.assigned_by=a.id LEFT JOIN mstr_emp as b ON x.assigned_to=b.id LEFT JOIN mstr_emp as c ON x.reporter=c.id LEFT JOIN it_dev_complain_message as d ON x.id=d.task_id LEFT JOIN master_menu as y ON x.modul=y.id LEFT JOIN master_menu as z ON x.sub_modul=z.id WHERE x.type=1 AND x.assigned_to = $sessionid AND (x.status ='5' OR x.status ='6' OR x.status ='7' OR x.status ='8' OR x.status ='9' OR x.status = '2') GROUP BY x.task_id ORDER BY x.id DESC");
    $mypend = mysqli_num_rows($result1);

    return $mypend;
}
function pendverify($con, $sessionid)
{
    $assetID = ["74", "545", "579", "809"];
    if (in_array($_SESSION["ERP_SESS_ID"], $assetID)) {
        $result = mysqli_query($con, "SELECT x.*,x.id as xid,x.status as xstatus,x.task_id as xtaskId,a.id,a.fullname,b.id,b.fullname,c.id,c.fullname,y.id,y.menu_nme,y.parent_id,z.id,z.menu_nme,d.task_id,d.messgae_by FROM it_dev_task_create as x LEFT JOIN mstr_emp as a ON x.assigned_by=a.id LEFT JOIN mstr_emp as b ON x.assigned_to=b.id LEFT JOIN mstr_emp as c ON x.reporter=c.id LEFT JOIN it_dev_complain_message as d ON x.id=d.task_id LEFT JOIN master_menu as y ON x.modul=y.id LEFT JOIN master_menu as z ON x.sub_modul=z.id WHERE x.type=1 AND x.status='10' GROUP BY x.task_id ORDER BY x.`id` DESC");

        $total_results = mysqli_num_rows($result);
    }

    $session_id = $_SESSION['ERP_SESS_ID'];
    $result1 = mysqli_query($con, "SELECT x.*,x.id as xid,x.status as xstatus,x.task_id as xtaskId,a.id,a.fullname,b.id,b.fullname,c.id,c.fullname,y.id,y.menu_nme,y.parent_id,z.id,z.menu_nme,d.task_id,d.messgae_by FROM it_dev_task_create as x LEFT JOIN mstr_emp as a ON x.assigned_by=a.id LEFT JOIN mstr_emp as b ON x.assigned_to=b.id LEFT JOIN mstr_emp as c ON x.reporter=c.id LEFT JOIN it_dev_complain_message as d ON x.id=d.task_id LEFT JOIN master_menu as y ON x.modul=y.id LEFT JOIN master_menu as z ON x.sub_modul=z.id WHERE x.type=1 AND x.status='12' AND x.assigned_by=$session_id GROUP BY x.task_id ORDER BY x.`id` DESC");
    $total_results1 = mysqli_num_rows($result1);

    return $total_results + $total_results1;
}

function TotalErpcomplain($con, $sessionid)
{
    $notassignpend = notassignpend($con, $sessionid);
    $mypend = mypend($con, $sessionid);
    $pendverify = pendverify($con, $sessionid);

    $allcomplain = $notassignpend + $mypend + $pendverify;
    return $allcomplain;
}

function notassignbackend($con,$sessionid) {
    $assetID = ["74", "545", "579", "809"];
    if (in_array($_SESSION["ERP_SESS_ID"], $assetID)) {
    $result = mysqli_query($con,"SELECT x.id,x.task_id,x.type,e.task_id,e.status from it_dev_task_create x,it_dev_bcrc_details e WHERE x.type=2 AND x.id=e.task_id AND x.status='5' AND e.status NOT IN (6, 0, 2, 3, 4) AND x.task_id LIKE '%BC%' GROUP BY x.task_id ORDER BY x.`id` DESC");

      $notassignbackend = mysqli_num_rows($result);

      return $notassignbackend;
    }
  }
  function pendverifybackend($con,$sessionid) {  
     $sessionid = $_SESSION['ERP_SESS_ID'];
     $url = 'it_development/bcrc_request/bcrc_all_request.php';
     $menuid = getMenuById($con,$url);
     $totl = gettotal_pendingcount($con,'it_dev_bcrc_details','status','stage',$menuid,'','created_by','it_dev_bcrc_message');

    $count = $totl[0];

    $ssesionid = $_SESSION['ERP_SESS_ID'];
    $result = mysqli_query($con, "SELECT COUNT(*) AS total_rows FROM it_dev_task_create x LEFT JOIN it_dev_bcrc_details e ON x.id = e.task_id LEFT JOIN (SELECT task_id, MAX(created_on) AS max_created_on FROM it_dev_bcrc_message GROUP BY task_id) latest_y ON e.task_id = latest_y.task_id LEFT JOIN it_dev_bcrc_message d ON e.task_id = d.task_id AND latest_y.max_created_on = d.created_on WHERE e.status = '4' AND d.messgae_by = '$sessionid' AND x.task_id LIKE '%BC%' GROUP BY x.task_id ORDER BY x.`id` DESC");

   $total_results = mysqli_fetch_object($result)->total_rows;

    return $count + $total_results;
}
function mybackend($con,$sessionid) {
  $sessionid = $_SESSION['ERP_SESS_ID'];
  $result = mysqli_query($con,"SELECT x.id,x.task_id,x.type,x.status,x.assigned_to from it_dev_task_create x WHERE x.type=2 AND x.assigned_to = $sessionid AND (x.status ='5' OR x.status ='6' OR x.status ='7' OR x.status ='8' OR x.status ='9' OR x.status = '2') AND x.task_id LIKE '%BC%' GROUP BY x.task_id ORDER BY x.`id` DESC");
    $mybackend = mysqli_num_rows($result);

    return $mybackend;
  }
function backendverify($con,$sessionid) {  
  $assetID = ["74", "545", "579", "809"];
  if (in_array($_SESSION["ERP_SESS_ID"], $assetID)) {
      $result = mysqli_query($con,"SELECT x.id,x.task_id,x.type,x.status from it_dev_task_create x WHERE x.type=2 AND x.status ='10' AND x.task_id LIKE '%BC%' GROUP BY x.task_id ORDER BY x.`id` DESC");
 
       $total_results = mysqli_num_rows($result);
   }

   $session_id = $_SESSION['ERP_SESS_ID'];
   $result1 = mysqli_query($con,"SELECT x.id,x.task_id,x.type,x.status from it_dev_task_create x WHERE x.type=2 AND x.assigned_by=$session_id AND x.status='12' AND x.task_id LIKE '%BC%' GROUP BY x.task_id ORDER BY x.`id` DESC");
    $total_results1 = mysqli_num_rows($result1);

    $abc1 = $total_results + $total_results1;
    
    return $abc1;
}
  function TotalBackendchange($con,$sessionid) {
    $notassignbackend = notassignbackend($con,$sessionid);
    $pendverifybackend = pendverifybackend($con,$sessionid);
    $mybackend = mybackend($con,$sessionid);
    $backendverify = backendverify($con,$sessionid);
    
    $allbackend = $notassignbackend + $pendverifybackend + $mybackend + $backendverify;
    return $allbackend;
  }

function notassignright($con,$sessionid) {
    $assetID = ["74", "545", "579", "809"];
    if (in_array($_SESSION["ERP_SESS_ID"], $assetID)) {
    $result = mysqli_query($con,"SELECT x.id,x.task_id,x.type,e.task_id,e.status from it_dev_task_create x,it_dev_rc_details e WHERE x.type=2 AND x.id=e.task_id AND x.status='5' AND e.status NOT IN (6, 0, 2, 3, 4) AND x.task_id LIKE '%RC%' GROUP BY x.task_id ORDER BY x.`id` DESC");

      $notassignright = mysqli_num_rows($result);

      return $notassignright;
    }
  }
  function pendverifyright($con,$sessionid) {  
     $sessionid = $_SESSION['ERP_SESS_ID'];
     $url = 'it_development/right_change/rc_approval_request.php';
     $menuid = getMenuById($con,$url);
     $totl = gettotal_pendingcount($con,'it_dev_rc_details','status','stage',$menuid,'','created_by','it_dev_rc_message');

  $count = $totl[0];

  $ssesionid = $_SESSION['ERP_SESS_ID'];
  $result = mysqli_query($con, "SELECT COUNT(*) AS total_rows FROM it_dev_task_create x LEFT JOIN it_dev_rc_details e ON x.id = e.task_id LEFT JOIN (SELECT task_id, MAX(created_on) AS max_created_on FROM it_dev_rc_message GROUP BY task_id) latest_y ON e.task_id = latest_y.task_id LEFT JOIN it_dev_rc_message d ON e.task_id = d.task_id AND latest_y.max_created_on = d.created_on WHERE e.status = '4' AND d.messgae_by = '$sessionid' AND x.task_id LIKE '%RC%' GROUP BY x.task_id ORDER BY x.`id` DESC");

 $total_results = mysqli_fetch_object($result)->total_rows;

  return $count + $total_results;
}
function myright($con,$sessionid) {
  $sessionid = $_SESSION['ERP_SESS_ID'];
  $result = mysqli_query($con,"SELECT x.id,x.task_id,x.type,x.status,x.assigned_to from it_dev_task_create x WHERE x.type=2 AND x.assigned_to = $sessionid AND (x.status ='5' OR x.status ='6' OR x.status ='7' OR x.status ='8' OR x.status ='9' OR x.status = '2') AND x.task_id LIKE '%RC%' GROUP BY x.task_id ORDER BY x.`id` DESC");
    $myright = mysqli_num_rows($result);

    return $myright;
  }
function rightverify($con,$sessionid) {  
  $assetID = ["74", "545", "579", "809"];
  if (in_array($_SESSION["ERP_SESS_ID"], $assetID)) {
      $result = mysqli_query($con,"SELECT x.id,x.task_id,x.type,x.status from it_dev_task_create x WHERE x.type=2 AND x.status ='10' AND x.task_id LIKE '%RC%' GROUP BY x.task_id ORDER BY x.`id` DESC");
 
       $total_results = mysqli_num_rows($result);
   }

   $session_id = $_SESSION['ERP_SESS_ID'];
   $result1 = mysqli_query($con,"SELECT x.id,x.task_id,x.type,x.status from it_dev_task_create x WHERE x.type=2 AND x.assigned_by=$session_id AND x.status='12' AND x.task_id LIKE '%RC%' GROUP BY x.task_id ORDER BY x.`id` DESC");
    $total_results1 = mysqli_num_rows($result1);

    $abc1 = $total_results + $total_results1;
    
    return $abc1;
}
  function TotalRightchange($con,$sessionid) {
    $notassignright = notassignright($con,$sessionid);
    $pendverifyright = pendverifyright($con,$sessionid);
    $myright = myright($con,$sessionid);
    $rightverify = rightverify($con,$sessionid);
    
    $allright = $notassignright + $pendverifyright + $myright + $rightverify;
    return $allright;
  }

function TotalErptable($con, $sessionid)
{
    $sessionid = $_SESSION['ERP_SESS_ID'];
    $url = 'it_development/erp_tables/table_list_pending.php';
    $menuid = getMenuById($con, $url);
    $totl = gettotal_pendingcount($con, 'it_dev_erp_table', 'status', 'stage', $menuid, '', 'req_by', 'it_dev_erp_table_message');

    $count = $totl[0];

    $ssesionid = $_SESSION['ERP_SESS_ID'];
    $result = mysqli_query($con, "SELECT x.id as xid,x.status,x.req_by,a.id,a.fullname FROM it_dev_erp_table x JOIN mstr_emp a ON x.req_by=a.id JOIN (SELECT erp_table_id, MAX(created_on) AS max_time FROM it_dev_erp_table_message GROUP BY erp_table_id) latest_c ON x.id = latest_c.erp_table_id JOIN it_dev_erp_table_message c ON x.id = c.erp_table_id AND latest_c.max_time = c.created_on WHERE x.status = '4' AND c.approved_by = '$sessionid' ORDER BY x.id DESC");
    $total_results = mysqli_num_rows($result);
    return $count + $total_results;
}
function reporteraction($con,$sessionid) {
  $ssesionid = $_SESSION['ERP_SESS_ID'];
  $result = mysqli_query($con,"SELECT x.*,y.id as yid,y.fullname as assignee,z.id as zid,z.fullname as zreporter FROM it_dev_task_create x,mstr_emp y,mstr_emp z WHERE x.assigned_to=y.id AND x.reporter=z.id AND x.type='0' AND x.status = '5' AND x.reporter = '".$_SESSION['ERP_SESS_ID']."' ORDER BY x.id DESC");
    $reporterpend = mysqli_num_rows($result);

    return $reporterpend;
  }
  function cooraction($con,$sessionid) {  
   $assetID = ["74", "545", "579", "809"];
    if (in_array($_SESSION["ERP_SESS_ID"], $assetID)) {
    $result1 = mysqli_query($con,"SELECT x.id FROM it_dev_task_create x WHERE x.type=0 AND (x.status = '7' OR x.status = '12' OR x.status = '18') ORDER BY x.id DESC"); 
    $coorpend = mysqli_num_rows($result1);

    return $coorpend;
}
}
function testeraction($con,$sessionid) {
      $sess_id = $_SESSION['ERP_SESS_ID'];  
      $result = mysqli_query($con,"SELECT x.*,y.id as yid,y.fullname as assignee,z.id as zid,z.fullname as zreporter,a.task_id as ataskid,a.tester_id FROM it_dev_task_create x,mstr_emp y,mstr_emp z,it_dev_task_test_assign a WHERE x.id = a.task_id AND x.assigned_to=y.id AND x.reporter=z.id AND x.type=0 AND (x.status = '9' OR x.status = '15' OR x.status = '14' OR x.status = '10' OR x.status = '19' OR x.status = '16' OR x.status = '13') AND a.tester_id = '$sess_id' AND a.tester_id IN (SELECT tester_id FROM it_dev_task_test_assign WHERE task_id = x.id AND flag = 1 AND completed_status=0 ORDER BY id DESC) GROUP BY x.task_id ORDER BY x.`id` DESC");
      $total_results = mysqli_num_rows($result);
       return $total_results;
   }

function Totaltask($con,$sessionid) {
    $reporteraction = reporteraction($con,$sessionid);
    $cooraction = cooraction($con,$sessionid);
    $testeraction = testeraction($con,$sessionid);
    
    $alltask = $reporteraction + $cooraction + $testeraction;
    return $alltask;
  }
function Totalcomplain($con, $sessionid)
{
    $complain = TotalErpcomplain($con, $sessionid);
    $backend = TotalBackendchange($con, $sessionid);
    $erp_table = TotalErptable($con, $sessionid);
    $right_change = TotalRightchange($con,$sessionid);
    $task_details = Totaltask($con,$sessionid);

    $allcomplainbackend = $complain + $backend + $erp_table + $right_change + $task_details;
    return $allcomplainbackend;
}
//IT Development  ENDS Here=============================
function ttl_meet($con, $sessionid)
{
    $url = "master/meeting/meeting_approval.php";
    $menuid = getMenuById($con, $url);
    $cntpendingmeet = gettotal_pendingcount($con, 'master_meeting', 'approval_status', 'approval_stage', $menuid, '', 'created_by', 'master_meeting_history');
    $pendingaprvmeet = $cntpendingmeet[0];
    return $pendingaprvmeet;
}
//======DD CRM Start===============
function Totalddcrm($con, $sessionid){
    $getchngDistibtrTotal = chngDistibtrTotal($con,$sessionid);
    $getchngDistibtrBulkTotal = chngDistibtrBulkTotal($con,$sessionid);
    $expricelist = TotalExpricelist($con, $sessionid);
    $exspclricelist = TotalspclExpricelist($con, $sessionid);
    $exforricelist = TotalforExpricelist($con, $sessionid);
    $catmat = Totalmatcatlist($con, $sessionid);
    $totdiscount = Totaldiscountlist($con, $sessionid);
    $totalcollection = Totalcollectionlist($con, $sessionid);
    $getquotationTotal = quotationTotal($con, $sessionid);
    $getPITotal = PITotal($con, $sessionid);
    $getDlrToDistibtr_Total = DlrToDistibtr_Total($con, $sessionid);
    $getcomplainTyp_Total = complainTyp_Total($con, $sessionid);
    $ttl_ddcrm_so_details = ttl_ddcrm_so_details($con, $sessionid);
    $ttl_ddcrm_do_details = ttl_ddcrm_do_details($con, $sessionid);
    $ttl_ddcrm_dofactory_details = ttl_ddcrm_dofactory_details($con, $sessionid);
    
    $allddcrmaprvls = $getchngDistibtrTotal + $getchngDistibtrBulkTotal + $expricelist + $exspclricelist + $catmat + $exforricelist + $totdiscount+$totalcollection +$getquotationTotal + $getPITotal + $getDlrToDistibtr_Total + $getcomplainTyp_Total + $ttl_ddcrm_so_details+ $ttl_ddcrm_do_details + $ttl_ddcrm_dofactory_details;
    
    return $allddcrmaprvls;
}
//-- change distributer start ----
function chngDistibtr_forPend($con){
    $menulink_url = 'dd_crm/panel/mange_changDistributor/chngDistibrReq_apvr_list.php';
    $menuid = getMenuById($con,$menulink_url);// provide menu id
    $sessionid=$_SESSION['ERP_SESS_ID']; 

    $maintable ='dd_changedistributor'; //- main table name
    $main_tbl_apvlstatus ='aproval_status'; //- main table approval status 
    $main_tbl_stage ='stage_no'; //- main table stage no 
    $sub_prjvar =''; //-main table subproject name
    $created_by = "created_by"; //- main table created by 
    $histrytable = "dd_changedistributor_history"; //- history table 
    $typefield='chngdistributr_type'; //- If we retrieve any type of data from the table, then we can use it. 
    $typevalue='1';

    $pending_count = gettotal_pendingcount($con, $maintable, $main_tbl_apvlstatus, $main_tbl_stage, $menuid, $sub_prjvar, $created_by, $histrytable, $typefield, $typevalue);
    if ($pending_count[0] > 0) {
        $pend_cunt = $pending_count[0];
    } else {
        $pend_cunt = 0;
    }
    return $pend_cunt;

}
function chngDistibtr_hold($con){
    
    $sessionid=$_SESSION['ERP_SESS_ID']; 

    $holdcount = mysqli_query($con, "SELECT id FROM `dd_changedistributor` WHERE `status`='1' AND `aproval_status`='4' AND `approved_by`='$sessionid' AND `chngdistributr_type`='1' ");
    $apprvholdcount = mysqli_num_rows($holdcount);
    return $apprvholdcount;

}
function chngDistibtrTotal($con){
    $all_cunt = chngDistibtr_forPend($con) + chngDistibtr_hold($con);
    return $all_cunt;
}
//-- change distributor end---
//-- change distributer Bulk start ----
function chngDistibtrBulk_forPend($con){
    $menulink_url = 'dd_crm/panel/mange_changDistributor/chngDistibrReq_apvr_list.php';
    $menuid = getMenuById($con,$menulink_url);// provide menu id
    $sessionid=$_SESSION['ERP_SESS_ID']; 

    $maintable ='dd_changedistributor'; //- main table name
    $main_tbl_apvlstatus ='aproval_status'; //- main table approval status 
    $main_tbl_stage ='stage_no'; //- main table stage no 
    $sub_prjvar =''; //-main table subproject name
    $created_by = "created_by"; //- main table created by 
    $histrytable = "dd_changedistributor_history"; //- history table 
    $typefield='chngdistributr_type'; //- If we retrieve any type of data from the table, then we can use it. 
    $typevalue='2';

    $pending_count = gettotal_pendingcount($con, $maintable, $main_tbl_apvlstatus, $main_tbl_stage, $menuid, $sub_prjvar, $created_by, $histrytable, $typefield, $typevalue);
    if ($pending_count[0] > 0) {
        $pend_cunt = $pending_count[0];
    } else {
        $pend_cunt = 0;
    }
    return $pend_cunt;

}
function chngDistibtrBulk_hold($con){
    
    $sessionid=$_SESSION['ERP_SESS_ID']; 

    $holdcount = mysqli_query($con, "SELECT id FROM `dd_changedistributor` WHERE `status`='1' AND `aproval_status`='4' AND `approved_by`='$sessionid' AND `chngdistributr_type`='2' ");
    $apprvholdcount = mysqli_num_rows($holdcount);
    return $apprvholdcount;

}
function chngDistibtrBulkTotal($con){
    $all_cunt = chngDistibtrBulk_forPend($con) + chngDistibtrBulk_hold($con);
    return $all_cunt;
}
//-- change distributor Bulk end---
//-- exprice list start---
function expricelist_forPend($con)
{
    $menulink_url = 'dd_crm/panel/pricelist.php';
    $menuid = getMenuById($con,$menulink_url);// provide menu id
    $sessionid=$_SESSION['ERP_SESS_ID']; 

    $maintable ='dd_crmwtp_price_list'; //- main table name
    $main_tbl_apvlstatus ='apprv_status'; //- main table approval status 
    $main_tbl_stage ='stage_no'; //- main table stage no 
    $sub_prjvar =''; //-main table subproject name
    $created_by = "requested_by"; //- main table created by 
    $histrytable = "dd_crmwtp_price_list_history"; //- history table 
    $typefield=''; //- If we retrieve any type of data from the table, then we can use it. 
    $typevalue='';
    //$tblid = "id";
 
    $pending_count = gettotal_pendingcount($con, $maintable, $main_tbl_apvlstatus, $main_tbl_stage, $menuid, $sub_prjvar, $created_by, $histrytable, $typefield, $typevalue);
 
    if ($pending_count[0] > 0) {
       $pend_cunt = $pending_count[0];
    } else {
       $pend_cunt = 0;
    }
    return $pend_cunt;

}
function expricelist_hold($con)
{
    $sessionid=$_SESSION['ERP_SESS_ID']; 

    $holdcount = mysqli_query($con, "SELECT a.* FROM dd_crmwtp_price_list as a LEFT JOIN dd_crmwtp_price_list_details as d on a.id = d.price_request_id LEFT JOIN mstr_emp as e on e.id = a.requested_by LEFT JOIN mstr_emp as emp on emp.id = d.created_by WHERE a.apprv_status = '4' AND d.created_by ='" . $sessionid . "' GROUP BY a.id DESC ");
    $apprvholdcount = mysqli_num_rows($holdcount);
    return $apprvholdcount;

}
function TotalExpricelist($con){
    $all_cunt = expricelist_forPend($con) + expricelist_hold($con);
    return $all_cunt;
}
//-- exprice list end---

//--special exprice list start---
function spclexpricelist_forPend($con)
{
    $menulink_url = 'dd_crm/panel/specialpricelist.php';
    $menuid = getMenuById($con,$menulink_url);// provide menu id
    $sessionid=$_SESSION['ERP_SESS_ID']; 

    $maintable ='dd_crmwtp_spcl_ex_price_list'; //- main table name
    $main_tbl_apvlstatus ='apprv_status'; //- main table approval status 
    $main_tbl_stage ='stage_no'; //- main table stage no 
    $sub_prjvar =''; //-main table subproject name
    $created_by = "requested_by"; //- main table created by 
    $histrytable = "dd_crmwtp_spcl_ex_price_list_history"; //- history table 
    $typefield=''; //- If we retrieve any type of data from the table, then we can use it. 
    $typevalue='';
    //$tblid = "id";
    
 
    $pending_count = gettotal_pendingcount($con, $maintable, $main_tbl_apvlstatus, $main_tbl_stage, $menuid, $sub_prjvar, $created_by, $histrytable, $typefield, $typevalue);
 
    if ($pending_count[0] > 0) {
       $pend_cunt = $pending_count[0];
    } else {
       $pend_cunt = 0;
    }
    return $pend_cunt;

}
function spclexpricelist_hold($con)
{
    $sessionid=$_SESSION['ERP_SESS_ID']; 

    $holdcount = mysqli_query($con, "SELECT a.* FROM dd_crmwtp_spcl_ex_price_list as a LEFT JOIN dd_crmwtp_spcl_ex_price_list_details as d on a.id = d.price_request_id LEFT JOIN mstr_emp as e on e.id = a.requested_by LEFT JOIN mstr_emp as emp on emp.id = d.created_by WHERE a.apprv_status = '4' AND d.created_by ='" . $sessionid . "' GROUP BY a.id DESC ");
    $apprvholdcount = mysqli_num_rows($holdcount);
    return $apprvholdcount;

}
function TotalspclExpricelist($con){
    $all_cunt = spclexpricelist_forPend($con) + spclexpricelist_hold($con);
    return $all_cunt;
}
//--special exprice list end---
//--for exprice list start---
function forexpricelist_forPend($con)
{
    $menulink_url = 'dd_crm/panel/forpricelist.php';
    $menuid = getMenuById($con,$menulink_url);// provide menu id
    $sessionid=$_SESSION['ERP_SESS_ID']; 

    $maintable ='dd_crmwtp_for_ex_price_list'; //- main table name
    $main_tbl_apvlstatus ='apprv_status'; //- main table approval status 
    $main_tbl_stage ='stage_no'; //- main table stage no 
    $sub_prjvar =''; //-main table subproject name
    $created_by = "requested_by"; //- main table created by 
    $histrytable = "dd_crmwtp_for_ex_price_list_history"; //- history table 
    $typefield=''; //- If we retrieve any type of data from the table, then we can use it. 
    $typevalue='';
    //$tblid = "id";
 
    $pending_count = gettotal_pendingcount($con, $maintable, $main_tbl_apvlstatus, $main_tbl_stage, $menuid, $sub_prjvar, $created_by, $histrytable, $typefield, $typevalue);
 
    if ($pending_count[0] > 0) {
       $pend_cunt = $pending_count[0];
    } else {
       $pend_cunt = 0;
    }
    return $pend_cunt;

}
function forexpricelist_hold($con)
{
    $sessionid=$_SESSION['ERP_SESS_ID']; 

    $holdcount = mysqli_query($con, "SELECT a.* FROM dd_crmwtp_for_ex_price_list as a LEFT JOIN dd_crmwtp_for_ex_price_list_details as d on a.id = d.price_request_id LEFT JOIN mstr_emp as e on e.id = a.requested_by LEFT JOIN mstr_emp as emp on emp.id = d.created_by WHERE a.apprv_status = '4' AND d.created_by ='" . $sessionid . "' GROUP BY a.id DESC ");
    $apprvholdcount = mysqli_num_rows($holdcount);
    return $apprvholdcount;

}
function TotalforExpricelist($con){
    $all_cunt = forexpricelist_forPend($con) + forexpricelist_hold($con);
    return $all_cunt;
}
//--for exprice list end---
//- for material details----
function matcat_Pend($con)
{
    $menulink_url = 'dd_crm/panel/mtrl_ctgrstn.php';
    $menuid = getMenuById($con,$menulink_url);// provide menu id
    $sessionid=$_SESSION['ERP_SESS_ID']; 

    $maintable ='dd_material_cat'; //- main table name
    $main_tbl_apvlstatus ='apprv_status'; //- main table approval status 
    $main_tbl_stage ='stage_no'; //- main table stage no 
    $sub_prjvar =''; //-main table subproject name
    $created_by = "requested_by"; //- main table created by 
    $histrytable = "dd_material_cat_history"; //- history table 
    $typefield=''; //- If we retrieve any type of data from the table, then we can use it. 
    $typevalue='';
    //$tblid = "id";
 
    $pending_count = gettotal_pendingcount($con, $maintable, $main_tbl_apvlstatus, $main_tbl_stage, $menuid, $sub_prjvar, $created_by, $histrytable, $typefield, $typevalue,'','','','',$tblid,'');
 
    if ($pending_count[0] > 0) {
       $pend_cunt = $pending_count[0];
    } else {
       $pend_cunt = 0;
    }
    return $pend_cunt;

}
function matcat_hold($con)
{
    $sessionid=$_SESSION['ERP_SESS_ID']; 

    $holdcount = mysqli_query($con, "SELECT a.* FROM dd_material_cat as a WHERE a.apprv_status = '4' AND a.created_by ='" . $sessionid . "' ORDER BY a.id DESC ");
    $apprvholdcount = mysqli_num_rows($holdcount);
    return $apprvholdcount;

}
function Totalmatcatlist($con){
    $all_cunt = matcat_Pend($con) + matcat_hold($con);
    return $all_cunt;
}


function Totaldiscountlist($con, $sessionid)
{
    $discountlist = discountlist($con, $sessionid);
    $alldiscountlist = $discountlist;
    return $alldiscountlist;
}
function discount_Pend($con)
{
    $menulink_url = 'dd_crm/panel/discountlist.php';
    $menuid = getMenuById($con,$menulink_url);// provide menu id
    $sessionid=$_SESSION['ERP_SESS_ID']; 

    $maintable ='dd_crmwtp_discount_list'; //- main table name
    $main_tbl_apvlstatus ='apprv_status'; //- main table approval status 
    $main_tbl_stage ='stage_no'; //- main table stage no 
    $sub_prjvar =''; //-main table subproject name
    $created_by = "requested_by"; //- main table created by 
    $histrytable = "dd_crmwtp_discount_list_history"; //- history table 
    $typefield=''; //- If we retrieve any type of data from the table, then we can use it. 
    $typevalue='';
    $tblid = "id";
    $url = 'dd_crm/panel/discountlist.php';
    $menuid = getMenuById($con, $url);
 
    $pending_count = gettotal_pendingcount($con, $maintable, $main_tbl_apvlstatus, $main_tbl_stage, $menuid, $sub_prjvar, $created_by, $histrytable, $typefield, $typevalue,'','','','',$tblid,'');
 
    if ($pending_count[0] > 0) {
       $pend_cunt = $pending_count[0];
    } else {
       $pend_cunt = 0;
    }
    return $pend_cunt;

}
function discount_hold($con)
{
    $sessionid=$_SESSION['ERP_SESS_ID']; 

    $holdcount = mysqli_query($con, "SELECT x.id
            FROM dd_crmwtp_discount_list x
            JOIN dd_category y ON x.category_id = y.id
            JOIN mstr_emp z ON x.requested_by = z.id
            JOIN master_type b ON x.b_type = b.id
            JOIN (
                SELECT h1.parent_id, h1.id
                FROM dd_crmwtp_discount_list_history h1
                WHERE h1.created_by = '$sessionid'
                AND h1.id = (
                    SELECT MAX(h2.id) 
                    FROM dd_crmwtp_discount_list_history h2 
                    WHERE h2.parent_id = h1.parent_id
                )
            ) latest_history ON latest_history.parent_id = x.id
            JOIN dd_crmwtp_discount_list_history h ON h.id = latest_history.id
            WHERE x.apprv_status = '4' ORDER BY x.id DESC");
    $apprvholdcount = mysqli_num_rows($holdcount);
    return $apprvholdcount;

}
function discountlist($con){
    $all_cunt =discount_Pend($con) + discount_hold($con);
    return $all_cunt;
}
//-- Quotation start ----
function quotation_forPend($con){
    $menulink_url = 'dd_crm/panel/mangeQuotation/quotation_apvr_list.php';
    $menuid = getMenuById($con,$menulink_url);// provide menu id
    $sessionid=$_SESSION['ERP_SESS_ID']; 

    $maintable ='dd_crmwtp_quotation_list'; //- main table name
    $main_tbl_apvlstatus ='aproval_status'; //- main table approval status 
    $main_tbl_stage ='stage_no'; //- main table stage no 
    $sub_prjvar =''; //-main table subproject name
    $created_by = "created_by"; //- main table created by 
    $histrytable = "dd_crmwtp_quotation_list_history"; //- history table 
    $typefield='type'; //- If we retrieve any type of data from the table, then we can use it. 
    $typevalue='1';

    $pending_count = gettotal_pendingcount($con, $maintable, $main_tbl_apvlstatus, $main_tbl_stage, $menuid, $sub_prjvar, $created_by, $histrytable, $typefield, $typevalue);
    if ($pending_count[0] > 0) {
        $pend_cunt = $pending_count[0];
    } else {
        $pend_cunt = 0;
    }
    return $pend_cunt;

}
function quotation_hold($con){
    
    $sessionid=$_SESSION['ERP_SESS_ID']; 

    $holdcount = mysqli_query($con, "SELECT id FROM `dd_crmwtp_quotation_list` WHERE `status`='1' AND `aproval_status`='4' AND `type`='1' AND `approved_by`='$sessionid' ");
    $apprvholdcount = mysqli_num_rows($holdcount);
    return $apprvholdcount;

}
function quotationTotal($con){
    $all_cunt = quotation_forPend($con) + quotation_hold($con);
    return $all_cunt;
}
//-- Quotation end---

//---ollection List Start

function Totalcollectionlist($con, $sessionid)
{
    $discountlist = collectionlist($con, $sessionid);
    $alldiscountlist = $discountlist;
    return $alldiscountlist;
}
function collection_Pend($con)
{
    $menulink_url = 'dd_crm/panel/collection/pending_collection.php?lo_type=pending';
    $menuid = getMenuById($con,$menulink_url);// provide menu id
    $sessionid=$_SESSION['ERP_SESS_ID']; 

    $maintable ='dd_crmwtp_collection_list'; //- main table name
    $main_tbl_apvlstatus ='finance_status'; //- main table approval status 
    $main_tbl_stage ='stage'; //- main table stage no 
    $sub_prjvar =''; //-main table subproject name
    $created_by = "created_by"; //- main table created by 
    $histrytable = "dd_crmwtp_collection_list_history"; //- history table 
    $typefield=''; //- If we retrieve any type of data from the table, then we can use it. 
    $typevalue='';
    $tblid = "id";
    $url = 'dd_crm/panel/collection/pending_collection.php?lo_type=pending';
    $menuid = getMenuById($con, $url);
 
    $pending_count = gettotal_pendingcount($con, $maintable, $main_tbl_apvlstatus, $main_tbl_stage, $menuid, $sub_prjvar, $created_by, $histrytable, $typefield, $typevalue,'','','','',$tblid,'');
 
    if ($pending_count[0] > 0) {
       $pend_cunt = $pending_count[0];
    } else {
       $pend_cunt = 0;
    }
    return $pend_cunt;

}
function collection_hold($con)
{
    $sessionid=$_SESSION['ERP_SESS_ID']; 

    $holdcount = mysqli_query($con, "SELECT x.*,z.`fullname`,c.`companynm`,f.`factory_name` FROM `dd_crmwtp_collection_list` x,`mstr_emp` z,fin_customers c,crmwtp_factory f WHERE x.`created_by`=z.`id` AND c.`id`=x.`customer_id` AND x.`factory`=f.`id` AND x.`status`='1' AND x.`finance_status`='4' AND x.`approved_by_id` = '$sessionid'");
    $apprvholdcount = mysqli_num_rows($holdcount);
    return $apprvholdcount;

}
function collectionlist($con){
    $all_cunt =collection_Pend($con) + collection_hold($con);
    return $all_cunt;
}
//---DD CRM SO,DO,DO Factory-- Start---
function ttl_ddcrm_so_details($con,$sessionid) {
  $sessionid = $_SESSION['ERP_SESS_ID'];
  $maintable = "dd_crmwtp_po_details";
  $histrytable = "dd_crmwtp_po_details_history";
  $status = "po_status";
  $stage = "stage";
  $created_by = "created_by";
  $url = "dd_crm/panel/so_details/pending_so_list.php?lo_type=pending";
  $typefield = ""; 
  $typevalue ="";
  $menuid = getMenuById($con, $url);
  $pending_count = gettotal_pendingcount($con, $maintable, $status, $stage, $menuid, '', $created_by, $histrytable,$typefield,$typevalue);

  if ($pending_count[0] > 0) {
      $pcount = $pending_count[0];
  } else {
      $pcount = 0;
  }
    $hold = mysqli_query($con, "SELECT x.*,z.`fullname`,c.`companynm`,o.`organisation` FROM `dd_crmwtp_po_details` x,`mstr_emp` z, `fin_customers` c,`prj_organisation` o WHERE x.`created_by`=z.`id` AND c.`id`=x.`customer` AND o.`id`=x.`organisation` AND x.`po_status`='4' AND x.`approved_by_id` = '$sessionid' ");
    $tot_hold = mysqli_num_rows($hold);

    return $pcount + $tot_hold;
}
function ttl_ddcrm_do_details($con,$sessionid) {
  $sessionid = $_SESSION['ERP_SESS_ID'];
  $maintable = "dd_crmwtp_solist";
  $histrytable = "dd_crmwtp_solist_history";
  $status = "so_status";
  $stage = "stage";
  $created_by = "created_by";
  $url = "dd_crm/panel/do_details/approval_do_details.php?lo_type=pending";
  $menuid = getMenuById($con, $url);
  $pending_count = gettotal_pendingcount($con, $maintable, $status, $stage, $menuid, '', $created_by, $histrytable);

  if ($pending_count[0] > 0) {
      $pcount = $pending_count[0];
  } else {
      $pcount = 0;
  } 
    $hold = mysqli_query($con, "SELECT x.*,z.`fullname`,c.`companynm`,p.`ref_id`,f.`factory_name` FROM `dd_crmwtp_solist` x,`mstr_emp` z,fin_customers c,dd_crmwtp_po_details p,crmwtp_factory f WHERE x.`created_by`=z.`id` AND c.`id`=x.`customer_id` AND x.`customer_id`=p.`customer` AND x.`factory`=f.`id` AND x.`status`='1' AND p.`po_status`='1' AND x.`po_no`=p.`po_no` AND x.`so_status`='4' AND x.`approved_by` = '$sessionid'");
    $tot_hold = mysqli_num_rows($hold);

    return $pcount + $tot_hold;
}
function ttl_ddcrm_dofactory_details($con,$sessionid) {
  $sessionid = $_SESSION['ERP_SESS_ID'];
  $maintable = "dd_crmwtp_dispatch_details";
  $histrytable = "dd_crmwtp_dispatch_details_history";
  $status = "dispatch_status";
  $stage = "stage";
  $created_by = "created_by";
  $url = "dd_crm/panel/do_factory/invoiceing_pending.php?lo_type=pending";
  $menuid = getMenuById($con, $url);
  $pending_count = gettotal_pendingcount($con, $maintable, $status, $stage, $menuid, '', $created_by, $histrytable);

  if ($pending_count[0] > 0) {
      $pcount = $pending_count[0];
  } else {
      $pcount = 0;
  }
    $hold = mysqli_query($con, "SELECT x.*,z.`fullname` as fct_by,y.`fullname` as do_by,c.`companynm`,p.`ref_id`,p.`po_amount`,p.`po_date`,s.`id` as so_id,s.`so_no` as do_no,s.`so_date`,o.`organisation`  FROM `dd_crmwtp_dispatch_details` x,`mstr_emp` z,`mstr_emp` y,fin_customers c,dd_crmwtp_po_details p ,dd_crmwtp_solist s,`prj_organisation` o WHERE x.`created_by`=z.`id` AND s.`created_by`=y.`id` AND c.`id`=x.`customer` AND x.`status`='1' and x.`so_no`=p.`ref_id`  AND s.`id`=x.`do_id` AND o.`id`=p.`organisation` AND x.`dispatch_status`='4' AND x.`approved_by_id` = '$sessionid'");
    $tot_hold = mysqli_num_rows($hold);

    return $pcount + $tot_hold;
}
//---DD CRM SO,DO,DO Factory-- END---
//---PI Start---
function PITotal($con){
    $menulink_url = 'dd_crm/panel/mangePI/pi_convertDtls_apvrList.php';
    $menuid = getMenuById($con,$menulink_url);// provide menu id
    $sessionid=$_SESSION['ERP_SESS_ID'];
    
    $query = "SELECT x.*,y.`companynm` AS `customer_name`, 
                    y.`prmcontnm`,o.`organisation` AS org, m.`fullname` AS `processBYNam` FROM `dd_crmwtp_po_details` x
                    LEFT JOIN 
                    `fin_customers` y ON x.`customer` = y.`id`
                    LEFT JOIN 
                        `mstr_emp` m ON x.processed_by=m.id 
                    LEFT JOIN 
                    `prj_organisation` o ON x.`organisation` = o.`id`

                    WHERE x.`po_status`='1' AND x.`pi_no`!='' AND x.`pi_status`IN ( '0','2') ORDER BY x.`id` DESC";
    $result = mysqli_query($con,$query);
    $pendingcunt = 0;
    while($fetchp=mysqli_fetch_object($result)){
        $main_id = $fetchp->id;
        $pi_status = $fetchp->pi_status;
        $pi_stage_no = $fetchp->pi_stage_no;
        $processedById = $fetchp->processed_by;
        $deptid = getdeptid($con, $processedById); //- department id 

        $histrytable = "dd_crmwtp_po_details_pi_history"; //- history table 
        $history_fornid = "po_id";
        //$maintbl_id = $main_id; // - main table id
        $histry_apvlid = "approved_by"; //= history table aproval_status by id
        $histry_act_status = 'status'; //= history table where aproval_status status store
        $histry_remrk = "remark"; //history table 
        $stagenocol = "apvl_stage"; //- history table stage no

        $prj_id = '';
        $subprj_id= '';
        $request_amount ='';
        $approver =  checkbutton($con, $menuid, $pi_stage_no, $pi_status, $prj_id, $subprj_id, $deptid, $request_amount, $histrytable='', $history_fornid='', $main_id, $histry_apvlid='', $histry_act_status='', $processedById);
        $approvers_array = explode(",", $approver);
        //$pendingcunt = count($approvers_array);
        if (in_array($sessionid, $approvers_array)) {
            //$pendingcunt += count($approvers_array);
            $pendingcunt++;
        }
    }
    return $pendingcunt;
}
//---PI End---
//---Dealer To Distributor Conversion start---
function DlrToDistibtr_Total($con){
    $menulink_url = 'dd_crm/panel/manage_DealerToDistbtrConvrsion/dlr_dstrbtr_vs.php';
    $menuid = getMenuById($con,$menulink_url);// provide menu id
    $sessionid=$_SESSION['ERP_SESS_ID']; 

    $maintable ='rtl_dlr_to_dtrbtr'; //- main table name
    $main_tbl_apvlstatus ='apprv_status'; //- main table approval status 
    $main_tbl_stage ='stage_no'; //- main table stage no 
    $sub_prjvar =''; //-main table subproject name
    $created_by = "created_by"; //- main table created by 
    $histrytable = "rtl_dlr_to_dtrbtr_history"; //- history table 
    $typefield=''; //- If we retrieve any type of data from the table, then we can use it. 
    $typevalue='';
    $tblid = "id";
    $url= "dd_crm/panel/manage_DealerToDistbtrConvrsion/dlr_dstrbtr_vs.php";
    $menuid = getMenuById($con, $url);

    $pending_count = gettotal_pendingcount($con, $maintable, $main_tbl_apvlstatus, $main_tbl_stage, $menuid, $sub_prjvar, $created_by, $histrytable, $typefield, $typevalue,'','','','',$tblid,'');
    if ($pending_count[0] > 0) {
        $pend_cunt = $pending_count[0];
    } else {
        $pend_cunt = 0;
    }
    return $pend_cunt;

}
//---Dealer To Distributor Conversion End---
//--Complain Type Start----------
function complainTyp_Total($con){
    $page_url = "dd_crm/panel/manage_complainMstr/complain_aprovrList.php"; //- user Get notification
    $menuid = getMenuById($con,$page_url);// provide menu id
    $sessionid=$_SESSION['ERP_SESS_ID'];

    $maintable ='dd_mstr_complaintype'; //- main table name
    $maintable_ID ='id'; //- main table id Column
    $main_tbl_apvlstatus ='approval_status'; //- main table approval status 
    $main_tbl_stage ='stage_no'; //- main table stage no 
    $sub_prjvar =''; //-main table subproject name
    $created_by = "created_by"; //- main table created by 
    $histrytable = "dd_mstr_complaintype_history"; //- history table 
    $histrytable_ForeignId = "parent_Id"; //- history table parent id
    $histrytable_aprovlid = "approved_by"; //- history table approval id
    $histrytable_apvlstatus = "status"; //- history table aproval status
    $histrytable_stgNo = "stage_no"; //- history table stage no
    $typefield=''; //- If we retrieve any type of data from the table, then we can use it. 
    $typevalue='';
    $request_Amount ='';

    $pending_count = gettotal_pendingcount($con, $maintable, $main_tbl_apvlstatus, $main_tbl_stage, $menuid, $sub_prjvar, $created_by, $histrytable, $typefield, $typevalue,$histrytable,$histrytable_ForeignId,$histrytable_aprovlid,$histrytable_apvlstatus,$maintable_ID,$request_Amount,$histrytable_stgNo);
    if ($pending_count[0] > 0) {
        $pend_cunt = $pending_count[0];
    } else {
        $pend_cunt = 0;
    }
    return $pend_cunt;

}
//--Complain Type end----------


//======DD CRM end===============
//added by rakesh dt: 06/09/24
function TotalPenalty($con, $sessionid)
{
  $TotalpenaltyApproval = ttlpenaltyApproval($con, $sessionid);
  $count = $TotalpenaltyApproval ;
  return $count;
}

function ttlpenaltyApproval($con, $sessionid)
{
  $maintable = "prj_penalty_dtls";
  $histrytable = "prj_penalty_history_dtls";
  $status = "status";
  $stage = "stage_no";
  $created_by = "created_by";
  $url = "penalty/approve_penalty.php?penalty_type=pending";
  $menuid = getMenuById($con, $url);
  $pending_count = gettotal_pendingcount($con, $maintable, $status, $stage, $menuid, '', $created_by, $histrytable);
  return $pending_count[0];
}

function Totalwaveoff($con, $sessionid)
{
  $TotalwaveoffApproval = ttlwaveoffApproval($con, $sessionid);
  $count = $TotalwaveoffApproval;
  return $count;
}
function ttlwaveoffApproval($con, $sessionid)
{
  $maintable = "prj_waveoff";
  $histrytable = "prj_waveoff_history_dtls";
  $status = "status";
  $stage = "stage_no";
  $created_by = "created_by";
  $url = "wave_off/approve_waveoff.php?waveoff_type=pending";
  $menuid = getMenuById($con, $url);
  $pending_count = gettotal_pendingcount($con, $maintable, $status, $stage, $menuid, '', $created_by, $histrytable);
  return $pending_count[0];
}
//end of coding
//============== Insurance Module ===============

function cntTotPenInsc($con,$sessionid){
  $cntTotPenInsc = TotalMngDepenCount($con,$sessionid)+TotalHealthCount($con,$sessionid);
  return $cntTotPenInsc;
}

function TotalMngDepenCount($con,$sessionid){
  $mng_depn_mstr = mng_depn_mstr($con,$sessionid);
  $count = $mng_depn_mstr ;
  return $count;
}

function mng_depn_mstr($con,$sessionid)
{
    $sessionid = $_SESSION['ERP_SESS_ID'];

    $url = "master/insurance/mng_dependent_mstr.php";
    $menuid = getMenuById($con, $url);
    
    $result1 = mysqli_query($con, "SELECT x.`id`,x.`unique_id`, x.`emp_id`, x.`dept_id`, x.`location`, x.`join_dt`, x.`remark`, x.`created_on`, x.`created_by`, x.`status`, x.`stage_no`,x.approved_by, m.`fullname` AS employee_fullname,c.`fullname` AS created_by_fullname  FROM `insurance_dependent_master` AS x INNER JOIN `mstr_emp` m ON x.`emp_id` = m.`id` INNER JOIN `mstr_emp` c ON x.`created_by` = c.`id` WHERE (x.status = '2' OR x.status = '0')");
    $i=1; 
    $pcount = 0;
    while ($fetch = mysqli_fetch_object($result1)){
        $stat = $fetch->status;
        $stage_no = $fetch->stage_no;
        $projectid= '';
        $subprjectid= '';
        $requestamt = '';

        $empid = $fetch->created_by;
        $deptid = getdeptid($con, $empid);
        $employeeid = getapprover($con, $menuid, $stage_no, $stat, $projectid, $subprjectid, $deptid, $requestamt, $empid);
        //$approver_array[] = $employeeid;
        $approver_values = explode(',', $employeeid);
        if (in_array($sessionid, $approver_values)){
            $pcount++;
        }
    }
    return $pcount;
}
function TotalHealthCount($con,$sessionid){
  $mnghealth_insurance = mnghealth_insurance($con,$sessionid);
  $count = $mnghealth_insurance ;
  return $count;
}
function mnghealth_insurance($con,$sessionid){
  $sessionid = $_SESSION['ERP_SESS_ID'];    

    $url = "master/insurance/mng_health_ince.php";	
    $menuid = getMenuById($con, $url);

    $result1 = mysqli_query($con, "SELECT x.`id`, x.`unique_id`, x.`ins_whol_fm`, x.`ins_indv_fm`, x.`prem_whol_fm`, x.`emply_id`, x.`emp_org_nm`, x.`emp_ctc`, x.`incs_pers`, x.`inc_compy_nm`, x.`incs_num`, x.`incs_st_dt`, x.`incs_exp_dt`, x.`incs_amnt`, x.`tot_noemi`, x.`schl_prem`, x.`emi_prem`, x.`tot_incsprem`, x.`main_remark`, x.`numof_insuper`, x.`total_prem_amnt`, x.`total_insured_amnt`, x.`crated_by`, x.`created_on`, x.`status`, x.`stage_no`, x.`approve_by`, x.`remark`,m.`fullname` AS employee_fullname,c.`fullname` AS created_by_fullnamed FROM `health_insurance` AS x INNER JOIN `mstr_emp` m ON x.`emply_id` = m.`id` INNER JOIN `mstr_emp` c ON x.`crated_by` = c.`id`  WHERE (x.status = '2' OR x.status = '0')");
    $i=1; 
    $pcount = 0;
    while ($fetch = mysqli_fetch_object($result1)){
        $stat = $fetch->status;
        $stage_no = $fetch->stage_no;
        $projectid= '';
        $subprjectid= '';
        $requestamt = '';

        $empid = $fetch->crated_by;
        $deptid = getdeptid($con, $empid);
        $employeeid = getapprover($con, $menuid, $stage_no, $stat, $projectid, $subprjectid, $deptid, $requestamt, $empid);
        //$approver_array[] = $employeeid;
        $approver_values = explode(',', $employeeid);
        if (in_array($sessionid, $approver_values)){
            $pcount++;
        }
    }
    return $pcount;
}

//============== Insurance Module End ============
//============== Meeting Module ===============
function cntTotPenMeet($con,$sessionid){
  $cntTotPenMeet = TotalMngSchlMeetCount($con,$sessionid);
  return $cntTotPenMeet;
}
function TotalMngSchlMeetCount($con,$sessionid){
  $mng_schlmeet = mng_schlmeet($con,$sessionid);
  $count = $mng_schlmeet ;
  return $count;
}
function mng_schlmeet($con,$sessionid)
{
  $sessionid = $_SESSION['ERP_SESS_ID'];    

  $url = "meeting/meeting_creation/mng_schedule_meeting.php";
  $menuid = getMenuById($con, $url);

  $result1 = mysqli_query($con, "SELECT x.`id`, x.`meeting_name`, x.`meeting_no`, x.`meeting_topic`, x.`meeting_start_date`, x.`meeting_end_date`, x.`meeting_act_st_dt`, x.`meeting_act_end_dt`, x.`meeting_mode`, x.`meeting_place`, x.`meeting_link`, x.`meeting_agenda`, x.`meeting_host`, x.`planed_noof_attendies`, x.`act_noof_ attendies`, x.`created_on`, x.`created_by`, x.`status`, x.`stage_no`, x.`meeting_status`, x.`approved_by`, x.`meeting_remark`,m.`fullname` AS employee_fullname,c.`fullname` AS created_by_fullnamed FROM `schedule_meeting` AS x INNER JOIN `mstr_emp` m ON x.`meeting_host` = m.`id` INNER JOIN `mstr_emp` c ON x.`created_by` = c.`id`  WHERE (x.status = '2' OR x.status = '0')");
  $i=1; 
  $pcount = 0;
  while ($fetch = mysqli_fetch_object($result1)){
      $stat = $fetch->status;
      $stage_no = $fetch->stage_no;
      $projectid= '';
      $subprjectid= '';
      $requestamt = '';

      $empid = $fetch->created_by;
      $deptid = getdeptid($con, $empid);
      $employeeid = getapprover($con, $menuid, $stage_no, $stat, $projectid, $subprjectid, $deptid, $requestamt, $empid);
      //$approver_array[] = $employeeid;
      $approver_values = explode(',', $employeeid);
      if (in_array($sessionid, $approver_values)){
          $pcount++;
      }
  }
    return $pcount;
}

//============== Meeting Module End ===============
//============= Legal Module start ==============
//-  Count for All ----
function Totallegal($con, $sessionid){
    $TotalpartyApproval = ttl_party_Approval($con, $sessionid);
    $TotalcourtApproval = ttl_court_Approval($con, $sessionid);
    $TotallawyerApproval = ttl_lawyr_Approval($con, $sessionid);
    $TotalcrtcaseApproval = Total_crtcase($con, $sessionid);
    $TotalwtnssApproval = ttl_wtnss_Approval($con, $sessionid);
    $count = $TotalpartyApproval + $TotalcourtApproval + $TotallawyerApproval+$TotalcrtcaseApproval + $TotalwtnssApproval ;
    return $count;
}

//- create party 
function ttl_party_Approval($con, $sessionid){
    $maintable         = "leg_create_party";
    $histrytable       = "leg_create_party_history_dtls";
    $field             = "status";
    $field2            = "stage_no";
    $sub_prjvar        = "";
    $created_by        = "created_by";
    $url               = "master/legal/create_party/approve_party_type.php?create_type=pending";
    $menuid            = getMenuById($con, $url);
    $typefield         = "";
    $typevalue         = "";
    $dtlsrefidcol      = "crt_prty_id";
    $dtlsapprovercol   = "created_by";
    $dtlsstatuscol     = "check_status";
    $tblid             = "id";
    $amntfield         = '';
    $stageColNmHistory = "stage_no";
    $ld = gettotal_pendingcount($con, $maintable, $field, $field2, $menuid, $sub_prjvar, $created_by, $histrytable, $typefield, $typevalue, $histrytable, $dtlsrefidcol, $dtlsapprovercol, $dtlsstatuscol, $tblid, $amntfield, $stageColNmHistory);
    return $ld[0];
}
//- create court
function ttl_court_Approval($con, $sessionid){
      $maintable         = "leg_create_court";
      $histrytable       = "leg_create_court_history_dtls";
      $field             = "status";
      $field2            = "stage_no";
      $sub_prjvar        = "";
      $created_by        = "created_by";
      $url               = "master/legal/create_court/approve_court_type.php?court_type=pending";
      $menuid            = getMenuById($con, $url);
      $typefield         = "";
      $typevalue         = "";
      $dtlsrefidcol      = "crt_court_id";
      $dtlsapprovercol   = "created_by";
      $dtlsstatuscol     = "check_status";
      $tblid             = "id";
      $amntfield         = '';
      $stageColNmHistory = "stage_no";
      $ld = gettotal_pendingcount($con, $maintable, $field, $field2, $menuid, $sub_prjvar, $created_by, $histrytable, $typefield, $typevalue, $histrytable, $dtlsrefidcol, $dtlsapprovercol, $dtlsstatuscol, $tblid, $amntfield, $stageColNmHistory);
      return $ld[0];
}
//- create lawyer
function ttl_lawyr_Approval($con, $sessionid){
      $maintable         = "leg_create_lawyer";
      $histrytable       = "leg_lawyer_history_dtls";
      $field             = "status";
      $field2            = "stage_no";
      $sub_prjvar        = "";
      $created_by        = "created_by";
      $url               = "master/legal/create_lawyer/lawyer_apprvl.php?lawyr_type=pending";
      $menuid            = getMenuById($con, $url);
      $typefield         = "";
      $typevalue         = "";
      $dtlsrefidcol      = "crt_lawyr_id";
      $dtlsapprovercol   = "created_by";
      $dtlsstatuscol     = "check_status";
      $tblid             = "id";
      $amntfield         = '';
      $stageColNmHistory = "stage_no";
      $ld = gettotal_pendingcount($con, $maintable, $field, $field2, $menuid, $sub_prjvar, $created_by, $histrytable, $typefield, $typevalue, $histrytable, $dtlsrefidcol, $dtlsapprovercol, $dtlsstatuscol, $tblid, $amntfield, $stageColNmHistory);
      return $ld[0];
}
//- Crete case 
function create_case_pending($con, $sessionid) {
    $sessionid = $_SESSION['ERP_SESS_ID'];
    $menulink_url = 'master/legal/create_case/create_case_ForApproval.php';
    $menuid = getMenuById($con, $menulink_url); // provide menu id
    $maintable = 'leg_create_case_dtl'; //- main table name
    $maintable_ID = 'id'; //- main table id Column
    $main_tbl_apvlstatus = 'approve_status'; //- main table approval status 
    $main_tbl_stage = 'apprv_stage'; //- main table stage no 
    $created_by = "created_by"; //- main table created by 
    $histrytable = "leg_create_history_dtl"; //- history table 
    $histrytable_ForeignId = "create_ref_id"; //- history table parent id
    $histrytable_aprovlid = "approve_by"; //- history table approval id
    $histrytable_apvlstatus = "status"; //- history table approval status
    $histrytable_stgNo = "apvl_stage"; //- history table stage no
    $typefield = ''; //- If we retrieve any type of data from the table, then we can use it. 
    $typevalue = '';
    $request_Amount = '';
    $sub_prjvar = '';
    $pending_count = gettotal_pendingcount($con, $maintable, $main_tbl_apvlstatus, $main_tbl_stage, $menuid, $sub_prjvar, $created_by, $histrytable, $typefield, $typevalue, $histrytable, $histrytable_ForeignId, $histrytable_aprovlid, $histrytable_apvlstatus, $maintable_ID, $request_Amount, $histrytable_stgNo);
    if ($pending_count[0] > 0) {
        $pend_cunt = $pending_count[0];
    } else {
        $pend_cunt = 0;
    }
    return $pend_cunt; // Add this return statement
}

function create_case_hold($con, $sessionid)
{
$sessionid = $_SESSION['ERP_SESS_ID'];
$query1 = "SELECT id FROM `leg_create_case_dtl` WHERE  `approve_status`='4' AND `approved_by`='$sessionid'";

$statement1 = mysqli_query($con, $query1);
$holdcount = mysqli_num_rows($statement1);
return $holdcount;
}
function Total_crtcase($con, $sessionid) {
    $pending_count = create_case_pending($con, $sessionid); // This will return the correct count
    $hold_count = create_case_hold($con, $sessionid); // This will return the correct hold count
    $all_cunt = $pending_count + $hold_count;
    return $all_cunt;
}

//--- Create witness
function ttl_wtnss_Approval($con, $sessionid){
    $maintable         = "leg_crt_witness";
    $histrytable       = "leg_crt_wtnss_history_dtls";
    $field             = "status";
    $field2            = "stage_no";
    $sub_prjvar        = "";
    $created_by        = "created_by";
    $url               = "master/legal/create_witness/wtnss_apprvl.php?wtness_type=pending";
    $menuid            = getMenuById($con, $url);
    $typefield         = "";
    $typevalue         = "";
    $dtlsrefidcol      = "crt_wtnss_id";
    $dtlsapprovercol   = "created_by";
    $dtlsstatuscol     = "check_status";
    $tblid             = "id";
    $amntfield         = '';
    $stageColNmHistory = "stage_no";
    $ld = gettotal_pendingcount($con, $maintable, $field, $field2, $menuid, $sub_prjvar, $created_by, $histrytable, $typefield, $typevalue, $histrytable, $dtlsrefidcol, $dtlsapprovercol, $dtlsstatuscol, $tblid, $amntfield, $stageColNmHistory);
    return $ld[0];
}
//==============Legal Module End ==============

//===========Audit Start===========
function TotalAuditData($con, $sessionid){
    $TotalreplyAudit = ttl_replyAudit_Approval($con, $sessionid);
    $TotalAuditConfmation = ttl_AuditrConfmation_Approval($con, $sessionid);
    $TotalMangmntConfirmation = ttl_MangmntConfirmation_Approval($con, $sessionid);;
    $count = $TotalreplyAudit + $TotalAuditConfmation + $TotalMangmntConfirmation ;
    return $count;
}
function ttl_MangmntConfirmation_Approval($con, $sessionid){
    $sessionid = $_SESSION['ERP_SESS_ID'];
    $maintable = "adt_audit";
    $histrytable = "adt_audit_history";
    $status = "app_status";
    $stage = "stage";
    $created_by = "created_by";
    $url = "audit/manage_audit/management_cnf_list.php?lo_type=mng_pending";
    $menuid = getMenuById($con, $url);
    $pending_count = gettotal_pendingcount($con, $maintable, $status, $stage, $menuid, '', $created_by, $histrytable);

    if ($pending_count[0] > 0) {
        $pcount = $pending_count[0];
    } else {
        $pcount = 0;
    }
     return $pcount;

}


function ttl_AuditrConfmation_Approval($con, $sessionid){
    $sessionid =$_SESSION['ERP_SESS_ID'];
    $my_audit= mysqli_query($con, "SELECT x.id, GROUP_CONCAT(y.fullname SEPARATOR ' || ') AS resperson_names, z.dept_name ,c.fullname as c_by FROM `adt_audit` x LEFT JOIN `mstr_emp` y ON FIND_IN_SET(y.id, x.resperson) > 0 LEFT JOIN `hr_department` z ON x.`deptnm` = z.`id` LEFT JOIN `mstr_emp` c ON x.`created_by` = c.`id` WHERE x.`created_by` = '$sessionid' AND x.`status` = '1' AND x.audit_status = '2' GROUP BY x.id ");
    $tot_my_audit = mysqli_num_rows($my_audit);
    return $tot_my_audit;

}

function ttl_replyAudit_Approval($con, $sessionid){
    $sessionid =$_SESSION['ERP_SESS_ID'];
    $my_reply_pending= mysqli_query($con, "SELECT x.id, GROUP_CONCAT(y.fullname SEPARATOR ' , ') AS resperson_names, z.dept_name, c.fullname as c_by FROM `adt_audit` x LEFT JOIN `mstr_emp` y ON FIND_IN_SET(y.id, x.resperson) > 0 LEFT JOIN `hr_department` z ON x.`deptnm` = z.`id` LEFT JOIN `mstr_emp` c ON x.`created_by` = c.`id` WHERE FIND_IN_SET('$sessionid', x.resperson) > 0 AND x.`audit_status`IN ('0','3') AND x.`status` = '1' GROUP BY x.id ");
    $tot_my_reply_pending = mysqli_num_rows($my_reply_pending);
    return $tot_my_reply_pending;
}

//===========Audit End===========
