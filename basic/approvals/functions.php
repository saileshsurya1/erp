<?php
// Finance Section
// Finance Payment Request by gayatrii
function splrPayReq($con, $sessionid)
{
      $url = "finance/Pending_apvl_payReq/Supplier_payRequest.php";
      $menuid = getMenuById($con, $url);
      $table = 'fin_all_pay_request';  // main table
      $field = 'payreq_status'; // main table approval status filed name
      $field2 = 'current_aprvl_stage'; // main table curent approval status filed name
      $crt_empid = 'payreq_by_id';  // creator employee id   // not necessarily
      $historytable = 'fin_payreq_aprvl_msg';  // history table name 
      $typefield = 'request_for';
      $typevalue = 'Supplier';
      $sub_prjvar = 'sub_prj';
      $dtlsrefidcol = "allpayreqid";
      $dtlsstatuscol = "payreq_status";
      $dtlsapprovercol = "stat_msg_by";
      $tblid = 'id';
      $amntfield = "payreq_amt";
      $stageColNmHistory = "reqaprvstg";
      $orgnist = "organisation_id";
      $group_id = "group_id";
      $ld = gettotal_pendingcount($con, $table, $field, $field2, $menuid, $sub_prjvar, $crt_empid, $historytable, $typefield, $typevalue, $historytable, $dtlsrefidcol, $dtlsapprovercol, $dtlsstatuscol, $tblid, $amntfield, $stageColNmHistory, $orgnist, $group_id);

    
    return $ld[0];
}
function splrholdReq($con, $sessionid)
{
    $sql = "select a.* FROM `fin_all_pay_request` a LEFT JOIN fin_payreq_aprvl_msg w ON w.payreqid = a.pay_request_id where a.payreq_status='4' AND w.stat_msg_by = '" . $sessionid . "' AND w.payreq_status='4' AND a.request_for = 'Supplier'";
    $res3 = mysqli_query($con, $sql);
    $count = mysqli_num_rows($res3);
    return $count;
}


function ddPayReq($con, $sessionid)
{
    $url = "finance/payment/ddPayment/pending_payment_request_dd.php";
    $menuid = getMenuById($con, $url);
    $table = 'fin_all_pay_request';  // main table
    $field = 'payreq_status'; // main table approval status filed name
    $field2 = 'current_aprvl_stage'; // main table curent approval status filed name
    $crt_empid = 'payreq_by_id';  // creator employee id   // not necessarily
    $historytable = 'fin_payreq_aprvl_msg';  // history table name 
    $typefield = 'request_for';
    $typevalue = 'dd';
    $sub_prjvar = 'sub_prj';
    $dtlsrefidcol = "payreqid";
    $dtlsstatuscol = "payreq_status";
    $dtlsapprovercol = "stat_msg_by";
    $tblid = 'id';
    $amntfield = "payreq_amt";
    $stageColNmHistory = "reqaprvstg";
    
    $ld = gettotal_pendingcount($con, $table, $field, $field2, $menuid, $sub_prjvar, $crt_empid, $historytable, $typefield, $typevalue, $historytable, $dtlsrefidcol, $dtlsapprovercol, $dtlsstatuscol, $tblid, $amntfield, $stageColNmHistory);
    return $ld[0];
}

function ddholdReq($con, $sessionid)
{
    $sql = "select a.* FROM `fin_all_pay_request` a LEFT JOIN fin_payreq_aprvl_msg w ON w.payreqid = a.pay_request_id where a.payreq_status='4' AND w.stat_msg_by = '" . $sessionid . "' AND w.payreq_status='4' AND a.request_for = 'dd' ";
    $res3 = mysqli_query($con, $sql);
    $count = mysqli_num_rows($res3);
    return $count;
} 
 

function vndrPayReq($con, $sessionid)
{
    $url = "finance/Pending_apvl_payReq/Vendor_payRequest.php";
    $menuid = getMenuById($con, $url);
    
    $table = 'fin_all_pay_request';  // main table
    $field = 'payreq_status'; // main table approval status filed name
    $field2 = 'current_aprvl_stage'; // main table curent approval status filed name
    $crt_empid = 'payreq_by_id';  // creator employee id   // not necessarily
    $historytable = 'fin_payreq_aprvl_msg';  // history table name 
    $typefield = 'request_for';
    $typevalue = 'Vendor';
    $sub_prjvar = 'sub_prj';
    $dtlsrefidcol = "allpayreqid";
    $dtlsstatuscol = "payreq_status";
    $dtlsapprovercol = "stat_msg_by";
    $tblid = 'id';
    $amntfield = "payreq_amt";
    $stageColNmHistory = "reqaprvstg";
    $group_id = "group_id";
    $orgnist = "organisation_id";
    $ld = gettotal_pendingcount($con, $table, $field, $field2, $menuid, $sub_prjvar, $crt_empid, $historytable, $typefield, $typevalue, $historytable, $dtlsrefidcol, $dtlsapprovercol, $dtlsstatuscol, $tblid, $amntfield, $stageColNmHistory,$orgnist,$group_id);

    return $ld[0];
}
function vndrholdReq($con, $sessionid)
{
    $sql = "select a.* FROM `fin_all_pay_request` a LEFT JOIN fin_payreq_aprvl_msg w ON w.payreqid = a.pay_request_id where a.payreq_status='4' AND w.stat_msg_by = '" . $sessionid . "' AND w.payreq_status='4' AND a.request_for = 'Vendor'";
    $res3 = mysqli_query($con, $sql);
    $count = mysqli_num_rows($res3);
    return $count;
}
function trnsPayReq($con, $sessionid)
{
    $url = "finance/Pending_apvl_payReq/Transporter_pending_apvl/Transport_payRequest.php";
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
    $tblid = 'payreqid';
    $amntfield = "payreq_amt";
    $stageColNmHistory = "reqaprvstg";
    $orgnid_nm = "organisation_id";
    $group_id_nm = "group_id";
    $ld = gettotal_pendingcount($con,$table,$field,$field2,$menuid,$sub_prjvar,$crt_empid,$historytable,$typefield,$typevalue,$historytable,$dtlsrefidcol,$dtlsapprovercol,$dtlsstatuscol,$tblid,$amntfield,$stageColNmHistory,$orgnid_nm,$group_id_nm);
                        

    $count = $ld[0];
    return $count;
}

function test_trnsPayReq($con, $sessionid)
{
    $url = "finance/Pending_apvl_payReq/Transporter_pending_apvl/Transport_payRequest.php";
    $menuid = getMenuById($con, $url);
    $table = 'fin_all_pay_request';  // main table
    $field = 'payreq_status'; // main table approval status filed name
    $field2 = 'current_aprvl_stage'; // main table curent approval status filed name
    $crt_empid = 'payreq_by_id';  // creator employee id   // not necessarily
    $historytable = 'fin_payreq_aprvl_msg';  // history table name 
    $typefield = 'request_for';
    $typevalue = 'Test_Transporter';
    $sub_prjvar = 'sub_prj';
    $dtlsrefidcol = "payreqid";
    $dtlsstatuscol = "payreq_status";
    $dtlsapprovercol = "stat_msg_by";
    $tblid = 'id';
    $amntfield = "payreq_amt";
    $stageColNmHistory = "reqaprvstg";
    $ld = gettotal_pendingcount($con, $table, $field, $field2, $menuid, $sub_prjvar, $crt_empid, $historytable, $typefield, $typevalue, $historytable, $dtlsrefidcol, $dtlsapprovercol, $dtlsstatuscol, $tblid, $amntfield, $stageColNmHistory);

    $count = $ld[0];
    return $count;
}

function trnsholdReq($con, $sessionid)
{
    $sql = "select a.* FROM `fin_all_pay_request` a LEFT JOIN fin_payreq_aprvl_msg w ON w.payreqid = a.pay_request_id where a.payreq_status='4' AND w.stat_msg_by = '" . $sessionid . "' AND w.payreq_status='4' AND a.request_for = 'Test_Transport'";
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
function gstPayReq($con, $sessionid)
{
    $url = "finance/Pending_apvl_payReq/Gst_pending_apvl/Gst_payRequest.php";
    $menuid = getMenuById($con, $url);
    $table = 'fin_all_pay_request';  // main table
    $field = 'payreq_status'; // main table approval status filed name
    $field2 = 'current_aprvl_stage'; // main table curent approval status filed name
    $crt_empid = 'payreq_by_id';  // creator employee id   // not necessarily
    $historytable = 'fin_payreq_aprvl_msg';  // history table name 
    $typefield = 'request_for';
    $typevalue = 'GST';
    $sub_prjvar = 'sub_prj';
    $dtlsrefidcol = "payreqid";
    $dtlsstatuscol = "payreq_status";
    $dtlsapprovercol = "stat_msg_by";
    $tblid = 'pay_request_id';
    $amntfield = "payreq_amt";
    $stageColNmHistory = "reqaprvstg";
    $ld = gettotal_pendingcount($con, $table, $field, $field2, $menuid, $sub_prjvar, $crt_empid, $historytable, $typefield, $typevalue, $historytable, $dtlsrefidcol, $dtlsapprovercol, $dtlsstatuscol, $tblid, $amntfield, $stageColNmHistory);

    $count = $ld[0];
    return $count;
}
function gstholdReq($con, $sessionid)
{
    $sql = "select a.* FROM `fin_all_pay_request` a LEFT JOIN fin_payreq_aprvl_msg w ON w.payreqid = a.pay_request_id where a.payreq_status='4' AND w.stat_msg_by = '" . $sessionid . "' AND w.payreq_status='4' AND a.request_for = 'GST'";
    $res3 = mysqli_query($con, $sql);
    $Hldcount = mysqli_num_rows($res3);
    return $Hldcount;
}

function wdPayReq($con, $sessionid)
{
    $url = "finance/Pending_apvl_payReq/Withdraw_pending_apvl/Withdraw_payRequest.php";
    $menuid = getMenuById($con, $url);
    $table = 'fin_all_pay_request';  // main table
    $field = 'payreq_status'; // main table approval status filed name
    $field2 = 'current_aprvl_stage'; // main table curent approval status filed name
    $crt_empid = 'payreq_by_id';  // creator employee id   // not necessarily
    $historytable = 'fin_payreq_aprvl_msg';  // history table name 
    $typefield = 'request_for';
    $typevalue = 'Withdraw';
    $sub_prjvar = 'sub_prj';
    $dtlsrefidcol = "payreqid";
    $dtlsstatuscol = "payreq_status";
    $dtlsapprovercol = "stat_msg_by";
    $tblid = 'pay_request_id';
    $amntfield = "payreq_amt";
    $stageColNmHistory = "reqaprvstg";
    $ld = gettotal_pendingcount($con, $table, $field, $field2, $menuid, $sub_prjvar, $crt_empid, $historytable, $typefield, $typevalue, $historytable, $dtlsrefidcol, $dtlsapprovercol, $dtlsstatuscol, $tblid, $amntfield, $stageColNmHistory);
    $count = $ld[0];
    return $count;
}
function wdholdReq($con, $sessionid)
{
    $sql = "select a.* FROM `fin_all_pay_request` a LEFT JOIN fin_payreq_aprvl_msg w ON w.payreqid = a.pay_request_id where a.payreq_status='4' AND w.stat_msg_by = '" . $sessionid . "' AND w.payreq_status='4' AND a.request_for = 'Withdraw'";
    $res3 = mysqli_query($con, $sql);
    $Hldcount = mysqli_num_rows($res3);
    return $Hldcount;
}


function cltnPayReq($con, $sessionid)
{
    $url = "finance/Pending_apvl_payReq/Collection_pending_apvl/Collection_payRequest.php";
    $menuid = getMenuById($con, $url);
    $table = 'fin_all_pay_request';  // main table
    $field = 'payreq_status'; // main table approval status filed name
    $field2 = 'current_aprvl_stage'; // main table curent approval status filed name
    $crt_empid = 'payreq_by_id';  // creator employee id   // not necessarily
    $historytable = 'fin_payreq_aprvl_msg';  // history table name 
    $typefield = 'request_for';
    $typevalue = 'Collection';
    $sub_prjvar = 'sub_prj';
    $dtlsrefidcol = "payreqid";
    $dtlsstatuscol = "payreq_status";
    $dtlsapprovercol = "stat_msg_by";
    $tblid = 'pay_request_id';
    $amntfield = "payreq_amt";
    $stageColNmHistory = "reqaprvstg";
    $ld = gettotal_pendingcount($con, $table, $field, $field2, $menuid, $sub_prjvar, $crt_empid, $historytable, $typefield, $typevalue, $historytable, $dtlsrefidcol, $dtlsapprovercol, $dtlsstatuscol, $tblid, $amntfield, $stageColNmHistory);

    $count = $ld[0];
    return $count;
}

function cltnholdReq($con, $sessionid)
{
    $sql = "select a.* FROM `fin_all_pay_request` a LEFT JOIN fin_payreq_aprvl_msg w ON w.payreqid = a.pay_request_id where a.payreq_status='4' AND w.stat_msg_by = '" . $sessionid . "' AND w.payreq_status='4' AND a.request_for = 'Collection'";
    $res3 = mysqli_query($con, $sql);
    $Hldcount = mysqli_num_rows($res3);
    return $Hldcount;
}

function rentPayReq($con, $sessionid)
{
    $url = "finance/Pending_apvl_payReq/Rent_pending_apvl/Rent_payRequest.php";
    $menuid = getMenuById($con, $url);
    $table = 'fin_all_pay_request';  // main table
    $field = 'payreq_status'; // main table approval status filed name
    $field2 = 'current_aprvl_stage'; // main table curent approval status filed name
    $crt_empid = 'payreq_by_id';  // creator employee id   // not necessarily
    $historytable = 'fin_payreq_aprvl_msg';  // history table name 
    $typefield = 'request_for';
    $typevalue = 'Rent';
    $sub_prjvar = 'sub_prj';
    $dtlsrefidcol = "payreqid";
    $dtlsstatuscol = "payreq_status";
    $dtlsapprovercol = "stat_msg_by";
    $tblid = 'pay_request_id';
    $amntfield = "payreq_amt";
    $stageColNmHistory = "reqaprvstg";
    // $ld = gettotal_pendingcount($con, $table, $field, $field2, $menuid, $sub_prjvar, $crt_empid, $historytable, $typefield, $typevalue, $historytable, $dtlsrefidcol, $dtlsapprovercol, $dtlsstatuscol, $tblid, $amntfield, $stageColNmHistory);
    $ld = 0;

    $count = $ld[0];
    return $count;
}
function rentholdReq($con, $sessionid)
{
    $sql = "select a.* FROM `fin_all_pay_request` a LEFT JOIN fin_payreq_aprvl_msg w ON w.payreqid = a.pay_request_id where a.payreq_status='4' AND w.stat_msg_by = '" . $sessionid . "' AND w.payreq_status='4' AND a.request_for = 'Rent'";
    $res3 = mysqli_query($con, $sql);
    $Hldcount = mysqli_num_rows($res3);
    return $Hldcount;
}
function AdrentPayReq($con, $sessionid)
{
      $url                = "finance/Pending_apvl_payReq/payapproval_AdvanceRent.php"; //1
      $menuid             = getMenuById($con, $url);                   //2
      $table              = 'fin_all_pay_request';  // main table
      $field              = 'payreq_status'; // main table approval status filed name
      $field2             = 'current_aprvl_stage'; // main table curent approval status filed name
      $crt_empid          = 'payreq_by_id';  // creator employee id   // not necessarily
      $historytable       = 'fin_payreq_aprvl_msg';  // history table name 
      $typefield          = 'request_for';
      $typevalue          = 'Advance Rent';                                      //9
      $sub_prjvar         = '';                                  //10
      $dtlsrefidcol       = "allpayreqid";                             //11
      $dtlsstatuscol      = "payreq_status";                                  //12
      $dtlsapprovercol    = "stat_msg_by";                               //13
      $tblid              = 'id';
      $amntfield          = "payreq_amt";
      $stageColNmHistory  = "reqaprvstg";                               //16
      $orgColmnNme        = "organisation_id";                                   //17


      $ld = gettotal_pendingcount($con, $table, $field, $field2, $menuid, $sub_prjvar, $crt_empid, $historytable, $typefield, $typevalue, $historytable, $dtlsrefidcol, $dtlsapprovercol, $dtlsstatuscol, $tblid, $amntfield, $stageColNmHistory, $orgColmnNme);
      $penatvCount = $ld[0];
      if ($penatvCount == '') $penatvCount = 0;
      return $penatvCount;
}
function AdrentholdReq($con, $sessionid)
{
      $hldatvCount = mysqli_query($con, "SELECT DISTINCT(a.id), a.* FROM `fin_all_pay_request` a LEFT JOIN fin_payreq_aprvl_msg w ON w.payreqid = a.pay_request_id where a.payreq_status='4' AND w.stat_msg_by = '" . $sessionid . "' AND w.payreq_status='4' AND a.request_for = 'Advance Rent' ");
      $myHoldCount = 0;
      if ($hldatvCount && mysqli_num_rows($hldatvCount) > 0) {
            $myHoldCount = mysqli_num_rows($hldatvCount);
      }
      return $myHoldCount;
}

function othrPayReq($con, $sessionid)
{
     $url = "finance/Pending_apvl_payReq/Security_pending_apvl/Security_payRequest.php";
     $menuid = getMenuById($con, $url);
     $table = 'fin_all_pay_request';  // main table
     $field = 'payreq_status'; // main table approval status filed name
     $field2 = 'current_aprvl_stage'; // main table curent approval status filed name
     $crt_empid = 'payreq_by_id';  // creator employee id   // not necessarily
     $historytable = 'fin_payreq_aprvl_msg';  // history table name 
     $typefield = 'request_for';
     $typevalue = 'Others';
     $sub_prjvar = 'sub_prj';
     $dtlsrefidcol = "payreqid";
     $dtlsstatuscol = "payreq_status";
     $dtlsapprovercol = "stat_msg_by";
     $tblid = 'pay_request_id';
     $amntfield = "payreq_amt";
     $stageColNmHistory = "reqaprvstg";
     $orgnid_nm = "organisation_id";
     $condition = " AND payment_type = '1'";
     $condition1 = " AND payment_type = '1'";
                     
                     
     $ld = gettotal_otherpaymentcount($con, $table, $field, $field2, $menuid, $sub_prjvar, $crt_empid, $historytable, $typefield, $typevalue, $historytable, $dtlsrefidcol, $dtlsapprovercol, $dtlsstatuscol, $tblid, $amntfield, $stageColNmHistory, $orgnid_nm,$condition);

    $count = $ld[0];
    return $count;
}

function securityPayReq($con, $sessionid)
{
     $url = "finance/Pending_apvl_payReq/Security_pending_apvl/Security_payRequest.php";
     $menuid = getMenuById($con, $url);
     $table = 'fin_all_pay_request';  // main table
     $field = 'payreq_status'; // main table approval status filed name
     $field2 = 'current_aprvl_stage'; // main table curent approval status filed name
     $crt_empid = 'payreq_by_id';  // creator employee id   // not necessarily
     $historytable = 'fin_payreq_aprvl_msg';  // history table name 
     $typefield = 'request_for';
     $typevalue = 'Others';
     $sub_prjvar = 'sub_prj';
     $dtlsrefidcol = "payreqid";
     $dtlsstatuscol = "payreq_status";
     $dtlsapprovercol = "stat_msg_by";
     $tblid = 'pay_request_id';
     $amntfield = "payreq_amt";
     $stageColNmHistory = "reqaprvstg";
     $orgnid_nm = "organisation_id";
     $condition = " AND payment_type = '2'";
     $condition1 = " AND payment_type = '2'";
                     
                     
     $ld = gettotal_otherpaymentcount($con, $table, $field, $field2, $menuid, $sub_prjvar, $crt_empid, $historytable, $typefield, $typevalue, $historytable, $dtlsrefidcol, $dtlsapprovercol, $dtlsstatuscol, $tblid, $amntfield, $stageColNmHistory, $orgnid_nm,$condition);

    $count = $ld[0];
    return $count;
}

function othrholdReq($con, $sessionid)
{
    $othrsql = mysqli_query($con, "select a.* FROM `fin_all_pay_request` a LEFT JOIN fin_payreq_aprvl_msg w ON w.payreqid = a.pay_request_id where a.payreq_status='4' AND w.stat_msg_by = '" . $sessionid . "' AND w.payreq_status='4' AND a.request_for = 'Others' AND a.payment_type = '1'");
    $othrpayreqs = mysqli_num_rows($othrsql);

    return $othrpayreqs;
}

function securityholdReq($con, $sessionid)
{
    $othrsql = mysqli_query($con, "select a.* FROM `fin_all_pay_request` a LEFT JOIN fin_payreq_aprvl_msg w ON w.payreqid = a.pay_request_id where a.payreq_status='4' AND w.stat_msg_by = '" . $sessionid . "' AND w.payreq_status='4' AND a.request_for = 'Others' AND a.payment_type = '2'");
    $othrpayreqs = mysqli_num_rows($othrsql);

    return $othrpayreqs;
}
//-patty cash request 
function pattycashRequest_Pending($con, $sessionid){
    $url               = "finance/payment/pattycash/pattycash_payment_list.php?lo_type=pending";
    $menuid            = getMenuById($con, $url);
    $table             = 'fin_patty_cash_request'; //- main table name
    $tblid             = 'id'; //- main table id Column
    $field             = 'patty_pay_appr_status'; //- main table approval status 
    $field2            = 'patty_pay_stageno'; //- main table stage no 
    $crt_empid         = "created_by"; //- main table created by 
    $historytable      = "fin_patty_cash_request_approval"; //- history table 
    $dtlsrefidcol      = "patty_pay_id"; //- history table parent id
    $dtlsapprovercol   = "act_prsn"; //- history table approval id
    $dtlsstatuscol     = "appr_status"; //- history table aproval status
    $stageColNmHistory = "stage_no"; //- history table stage no
    $typefield         = ''; //- If we retrieve any type of data from the table, then we can use it. 
    $typevalue         = '';
    $amntfield         = 'req_amount';
    $sub_prjvar        = 'subprj_id';
    $orgnid_nm         = 'org_id';
    $group_id_nm       = "group_id";
    $pending_count = gettotal_pendingcount($con, $table,$field,$field2,$menuid,$sub_prjvar,$crt_empid,$historytable, $typefield, $typevalue, $historytable, $dtlsrefidcol, $dtlsapprovercol,$dtlsstatuscol,$tblid,$amntfield,$stageColNmHistory,$orgnid_nm, $group_id_nm);
    
    if ($pending_count[0] > 0) {
        $pend_cunt = $pending_count[0];
    } else {
        $pend_cunt = 0;
    }
    return $pend_cunt;
}
function PattycashRequest_Hold($con, $sessionid){
        $hold = mysqli_query($con, "SELECT x.* FROM  fin_patty_cash_request x WHERE x.patty_pay_appr_status = '4' AND  x.patty_pay_approve_by='$sessionid'  ORDER BY x.`id` DESC");
        $tot_hold = mysqli_num_rows($hold);
        return $tot_hold;
}

// Finance Payment Request by gayatri end
//---------- patty cash account mapping approval start---------
//-patty cash account mapping
function pattycashaccmap_Pending($con, $sessionid){
    $url               = "finance/patty_acc_mapping/all_patty_request_list.php?lo_type=pending";
    $menuid            = getMenuById($con, $url);
    $table             = 'fin_patty_cash'; //- main table name
    $tblid             = 'id'; //- main table id Column
    $field             = 'patty_appr_status'; //- main table approval status 
    $field2            = 'patty_stage_no'; //- main table stage no 
    $crt_empid         = "created_by"; //- main table created by 
    $historytable      = "fin_patty_cash_approval"; //- history table 
    $dtlsrefidcol      = "patty_id"; //- history table parent id
    $dtlsapprovercol   = "act_prsn"; //- history table approval id
    $dtlsstatuscol     = "appr_status"; //- history table aproval status
    $stageColNmHistory = "stage_no"; //- history table stage no
    $typefield         = ''; //- If we retrieve any type of data from the table, then we can use it. 
    $typevalue         = '';
    $amntfield         = '';
    $sub_prjvar        = 'subprj_id';
    $orgnid_nm         = 'org_id';
    $group_id_nm       = "group_id"; 
    
    $pending_count = gettotal_pendingcount($con, $table,$field,$field2,$menuid,$sub_prjvar,$crt_empid,$historytable, $typefield, $typevalue, $historytable, $dtlsrefidcol, $dtlsapprovercol,$dtlsstatuscol,$tblid,$amntfield,$stageColNmHistory,$orgnid_nm, $group_id_nm);
    
    if ($pending_count[0] > 0) {
        $pend_cunt = $pending_count[0];
    } else {
        $pend_cunt = 0;
    }
    return $pend_cunt;
}
//--patty cash account mapping Hold
function PattycashAccmap_Hold($con, $sessionid)
{
    $sessionid = $_SESSION['ERP_SESS_ID'];
    $hold = mysqli_query($con, "SELECT x.* FROM fin_patty_cash x WHERE x.patty_appr_status = '4' AND  x.patty_approve_by='$sessionid'  ORDER BY x.`id` DESC");
    $tot_hold = mysqli_num_rows($hold);
    return $tot_hold;
}

function totalpattycashaccmap_apvl($con, $sessionid)
{
    $pattycashaccmap_Pending = pattycashaccmap_Pending($con, $sessionid);
    $PattycashAccmap_Hold    = PattycashAccmap_Hold($con, $sessionid);

    $totalPattycashAccmap =  $pattycashaccmap_Pending + $PattycashAccmap_Hold;

    return $totalPattycashAccmap;
}
//---------- patty cash account mapping approval end---------
//----------fnf offline payment approval start---------
   
function fnf_offlinepayment_Pending($con, $sessionid){
    
    $url               = 'finance/bank_payment/fnf_manualproces/all_fnfmanualpay_list.php?lo_type=pending';
    $menuid            =  getMenuById($con, $url);
    $table             = 'hr_fnf_settlements'; //- main table name
    $tblid             = 'id'; //- main table id Column
    $field             = 'banking_status'; //- main table approval status 
    $field2            = 'bank_stage'; //- main table stage no 
    $crt_empid         = "emp_id"; //- main table created by 
    $historytable      = "fin_manualpro_fnf_approvalhis"; //- history table 
    $dtlsrefidcol      = "manualfnf_id"; //- history table parent id
    $dtlsapprovercol   = "act_prsn"; //- history table approval id
    $dtlsstatuscol     = "appr_status"; //- history table aproval status
    $stageColNmHistory = "stage_no"; //- history table stage no
    $typefield         ='settlement_app_status'; //- If we retrieve any type of data from the table, then we can use it. 
    $typevalue         ='1';
    $amntfield         = 'finance_amount';
    $sub_prjvar        = 'subproject_id';
    $orgnid_nm         = 'organization_id';
    $group_id_nm       = "group_id";
    
    $pending_count = gettotal_pendingcount($con, $table,$field,$field2,$menuid,$sub_prjvar,$crt_empid,$historytable, $typefield, $typevalue, $historytable, $dtlsrefidcol, $dtlsapprovercol,$dtlsstatuscol,$tblid,$amntfield,$stageColNmHistory,$orgnid_nm, $group_id_nm);
    
    if ($pending_count[0] > 0) {
        $pend_cunt = $pending_count[0];
    } else {
        $pend_cunt = 0;
    }
    return $pend_cunt;
}
//--fnf offline payment  Hold
function fnf_offlinepayment_Hold($con, $sessionid)
{
    $sessionid = $_SESSION['ERP_SESS_ID'];
    $hold      = mysqli_query($con, "SELECT x.id FROM hr_fnf_settlements x  WHERE x.banking_status ='4' AND x.bank_approveby='$sessionid' ORDER BY x.`id` DESC");
    $tot_hold  = mysqli_num_rows($hold);
    return $tot_hold;
}

function total_fnf_offlinepayment_apvl($con, $sessionid)
{
    $fnf_offlinepayment_Pending  = fnf_offlinepayment_Pending($con, $sessionid);
    $fnf_offlinepayment_Hold     = fnf_offlinepayment_Hold($con, $sessionid);

    $totalfnf_offlinepayment =  $fnf_offlinepayment_Pending + $fnf_offlinepayment_Hold;

    return $totalfnf_offlinepayment;
}
    //---------- fnf offline payment  approval end---------
// payment reassign 
function pmntrqst_Pending($con, $sessionid)
{
    $menulink_url        = 'finance/payment/payment_reassign/apprve_pmnt_reassgn.php?pmnt_type=pending';
    $menuid              = getMenuById($con, $menulink_url); // provide menu id
    $sessionid           = $_SESSION['ERP_SESS_ID'];
    //---pending count 
    $main_id_name        = "id"; //- main table primary id name
    $maintable           = 'fin_payment_reassgn'; //- main table name
    $main_tbl_apvlstatus = 'approve_status'; //- main table approval status 
    $main_tbl_stage      = 'stage_no'; //- main table stage no 
    $sub_prjvar          = 'sbprjct_id'; //-main table subproject name
    $created_by          = "request_by"; //- main table created by 
    $amntfield           = "reqst_amnt";  //-amount column in maintable 
    $histrytable         = "fin_payment_reassgn_hstry_dtls"; //- history table 
    $history_fornid      = "payment_id"; //-history table foreign id
    $histry_apvlid       = "approve_by"; //= history table aproval_status by id
    $histry_act_status   = 'check_status'; //= history table where aproval_status status store
    $stagenocol          = "stage_no"; //- history table stage no
    $typefield           = ''; //- If we retrieve any type of data from the table, then we can use it. 
    $typevalue           = '';
    $orgId               = 'org_id'; //- main table orgnisation column name

    $pending_count = gettotal_pendingcount($con, $maintable, $main_tbl_apvlstatus, $main_tbl_stage, $menuid, $sub_prjvar, $created_by, $histrytable, $typefield, $typevalue, $histrytable, $history_fornid, $histry_apvlid, $histry_act_status, $main_id_name, $amntfield, $stagenocol, $orgId);
    if ($pending_count[0] > 0) {
        $pend_cunt = $pending_count[0];
    } else {
        $pend_cunt = 0;
    }
    return $pend_cunt;
}
//-- Hold
function pmntrqst_Hold($con, $sessionid)
{
    $sessionid = $_SESSION['ERP_SESS_ID'];

    $result1 =  mysqli_query($con, "SELECT DISTINCT x.`id` FROM `fin_payment_reassgn` x LEFT JOIN `fin_all_pay_request` a ON x.`order_no` = a.`id` LEFT JOIN `fin_bankaccount` f ON x.`assgn_bnk_acnm` = f.`id` LEFT JOIN `mstr_emp` c ON c.`id` = x.`request_by` LEFT JOIN `prj_project` h ON h.`id` = a.`project_id` LEFT JOIN `prj_subproject` i ON i.`id` = a.`sub_prj` LEFT JOIN `prj_organisation` o ON o.`id` = x.`org_id` LEFT JOIN `prj_supplier` AS s ON x.`reqst_prsn_id` = s.`id` LEFT JOIN `prj_vendor` AS v ON x.`reqst_prsn_id` = v.`id` LEFT JOIN `prj_transport` AS t ON x.`reqst_prsn_id` = t.`id` LEFT JOIN `prj_creditor` AS cr ON x.`reqst_prsn_id` = cr.`id` LEFT JOIN `fin_payment_reassgn_hstry_dtls` as g on x.`id` = g.`payment_id` WHERE x.`approve_status` = '4' AND g.`check_status` ='4' AND g.`approve_by` ='" . $sessionid . "' ");
    $tot_hold = mysqli_num_rows($result1);
    if(!$tot_hold){
      return 0;
    }else{
      return $tot_hold;
    }
}

function totalpmntreassgn($con, $sessionid)
{
    $reassgnrqstPending = pmntrqst_Pending($con, $sessionid);
    $reassgnrqstHold    = pmntrqst_Hold($con, $sessionid);

    $totalpmntreassgn =  $reassgnrqstPending + $reassgnrqstHold;

    return $totalpmntreassgn;
}
// bank payment excel upload section
function Bnk_excel_upload_pending($con, $sessionid)
{
    $url = "finance/bankassign/mngbankacc.php";
    $menuid = getMenuById($con, $url);
    $table = 'fin_statement_preview';  // main table
    $field = 'is_approved'; // main table approval status filed name
    $field2 = 'current_aprvl_stage'; // main table curent approval status filed name
    $crt_empid = 'upload_by';  // creator employee id   // not necessarily
    $historytable = 'bnkimp_req_aprvl_msg';  // history table name 
    $typefield = '';
    $typevalue = '';
    $sub_prjvar = '';
    $dtlsrefidcol = "request_id";
    $dtlsstatuscol = "req_status";
    $dtlsapprovercol = "stat_msg_by";
    $tblid = 'id';
    $amntfield = "";
    $stageColNmHistory = "reqaprvstg";
    $orgid_nm = 'orgnstn_id';
    $ld = gettotal_pendingcount($con, $table, $field, $field2, $menuid, $sub_prjvar, $crt_empid, $historytable, $typefield, $typevalue, $historytable, $dtlsrefidcol, $dtlsapprovercol, $dtlsstatuscol, $tblid, $amntfield, $stageColNmHistory, $orgid_nm);
    $count = $ld[0];
    return $count;
}


function creditorblacklistingcount($con, $sessionid)
{
    $table             = 'fin_creditor_blacklisting'; //main table name
    $field             = 'apv_status'; //main table status name
    $field2            = 'stage_no'; //main stage number name
    $url               = "master_fin/Manage_Creditor_Blacklisting/pending_creditor_blacklisting.php?type=1";
    $menuid            =  getMenuById($con, $url); //menu id
    $sub_prjvar        = 'subprj_id'; //sub project
    $crt_empid         = 'created_by'; //created by
    $historytable      = 'fin_creditor_blacklisting_history'; //history table
    $typefield         = 'blk_unblk_type';
    $typevalue         =  1;
    $dtlstable         =  $historytable; // history table name
    $dtlsrefidcol      = 'parent_id'; // history table parent id
    $dtlsapprovercol   = 'approve_by'; //approver id column name
    $dtlsstatuscol     = 'status'; // status column name from history table
    $tblid             = 'id'; // primary key name of main table
    $amntfield         = ''; //amount column name in main table
    $stageColNmHistory = 'stage'; //history table stage column name
    $org               = 'org_id'; //organissation
    $group_id_name     = 'group_id'; //group id column name in history table
    $pending = gettotal_pendingcount($con, $table, $field, $field2, $menuid, $sub_prjvar, $crt_empid, $historytable, $typefield, $typevalue, $dtlstable, $dtlsrefidcol, $dtlsapprovercol, $dtlsstatuscol, $tblid, $amntfield, $stageColNmHistory, $org, $group_id_name);
    $pendingcount = $pending[0];
    return $pendingcount;
}

function creditorwhitelistingcount($con, $sessionid)
{
    $table             = 'fin_creditor_blacklisting'; //main table name
    $field             = 'apv_status'; //main table status name
    $field2            = 'stage_no'; //main stage number name
    $url               = "master_fin/Manage_Creditor_Blacklisting/pending_creditor_blacklisting.php?type=2";
    $menuid            =  getMenuById($con, $url); //menu id
    $sub_prjvar        = 'subprj_id'; //sub project
    $crt_empid         = 'created_by'; //created by
    $historytable      = 'fin_creditor_blacklisting_history'; //history table
    $typefield         = 'blk_unblk_type';
    $typevalue         =  2;
    $dtlstable         =  $historytable; // history table name
    $dtlsrefidcol      = 'parent_id'; // history table parent id
    $dtlsapprovercol   = 'approve_by'; //approver id column name
    $dtlsstatuscol     = 'status'; // status column name from history table
    $tblid             = 'id'; // primary key name of main table
    $amntfield         = ''; //amount column name in main table
    $stageColNmHistory = 'stage'; //history table stage column name
    $org               = 'org_id'; //organissation
    $group_id_name     = 'group_id'; //group id column name in history table
    $pending = gettotal_pendingcount($con, $table, $field, $field2, $menuid, $sub_prjvar, $crt_empid, $historytable, $typefield, $typevalue, $dtlstable, $dtlsrefidcol, $dtlsapprovercol, $dtlsstatuscol, $tblid, $amntfield, $stageColNmHistory, $org, $group_id_name);
    $pendingcount = $pending[0];
    return $pendingcount;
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
    if(!$result){
        return 0;
    }
    $fetch = mysqli_fetch_object($result);
    return $fetch->wcp;
}

// payment Request requedst by gayatri
function totalPayReq($con, $sessionid)
{
    $splreqs = splrPayReq($con, $sessionid);
    $ddreqs = ddPayReq($con, $sessionid);
    $vndreqs = vndrPayReq($con, $sessionid);
    $trnsreqs = trnsPayReq($con, $sessionid);
    $test_trnsreqs = test_trnsPayReq($con, $sessionid);
    $gstreqs = gstPayReq($con, $sessionid);
    $wdreqs = wdPayReq($con, $sessionid);
    $cltnreqs = cltnPayReq($con, $sessionid);
    $rentreqs = rentPayReq($con, $sessionid);
    $Adrentreqs = AdrentPayReq($con, $sessionid);
    $othrreqs = othrPayReq($con, $sessionid);
    $securityreqs = securityPayReq($con, $sessionid);
    $oprtr_cont = optrPayReq($con, $sessionid);
    $pattycashRequest_Pending = pattycashRequest_Pending($con, $sessionid);
    $internal_fund = int_fnd_transfer_pending($con, $sessionid);
    $totalpayreqs = $Adrentreqs +  $splreqs + $vndreqs + $trnsreqs + $test_trnsreqs + $gstreqs + $wdreqs + $cltnreqs + $rentreqs + $othrreqs + $oprtr_cont + $internal_fund + $pattycashRequest_Pending + $ddreqs + $securityreqs;

    return $totalpayreqs;
}

// payment hold requedst by gayatri
function totalholdReq($con, $sessionid)
{
    $splreqs = splrholdReq($con, $sessionid);
    $ddreqs = ddholdReq($con, $sessionid);
    $vndreqs = vndrholdReq($con, $sessionid);
    $trnsreqs = trnsholdReq($con, $sessionid);
    $gstreqs = gstholdReq($con, $sessionid);
    $wdreqs = wdholdReq($con, $sessionid);
    $cltnreqs = cltnholdReq($con, $sessionid);
    $rentreqs = rentholdReq($con, $sessionid);
    $Adrentreqs = rentholdReq($con, $sessionid);
    $othrreqs = othrholdReq($con, $sessionid);
    $securityreqs = securityholdReq($con, $sessionid);
    $PattycashRequest_Hold    = PattycashRequest_Hold($con, $sessionid);
    $optrreqs = optrholdReq($con, $sessionid);
    $internal_fund = int_fnd_transfer_hold($con, $sessionid);
    $totalholdreqs = $Adrentreqs + $splreqs + $vndreqs + $trnsreqs + $gstreqs + $wdreqs + $cltnreqs + $rentreqs + $othrreqs + $optrreqs + $internal_fund + $PattycashRequest_Hold + $ddreqs + $securityreqs;

    return $totalholdreqs;
}
function optrPayReq($con, $sessionid)
{
    $url = "finance/Pending_apvl_payReq/Operator_payRequest.php";
    $menuid = getMenuById($con, $url);
    $maintable = 'fin_all_pay_request';  // main table
    $histrytable = "fin_payreq_aprvl_msg";
    $status = "payreq_status";
    $stage = "current_aprvl_stage";
    $created_by = "payreq_by_id";
    $pending_count = gettotal_pendingcount($con, $maintable, $status, $stage, $menuid, 'sub_prj', $created_by, $histrytable, 'request_for', 'Operator', $histrytable, 'allpayreqid', 'stat_msg_by', 'payreq_status', 'id', 'payreq_amt', 'reqaprvstg', 'organisation_id', 'group_id');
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
    $qry1 = mysqli_query($con, "SELECT DISTINCT z.id FROM fin_all_pay_request z INNER JOIN fin_payreq_aprvl_msg a ON (a.payreqid = z.pay_request_id AND a.payreq_status = '4') WHERE z.payreq_status = '4' AND z.request_for = 'Operator' AND a.stat_msg_by = '$sid' ORDER BY z.id DESC");
    $tot_opt_data = mysqli_num_rows($qry1);
    if ($tot_opt_data > 0) {
        $op_pcount = $tot_opt_data;
    } else {
        $op_pcount = 0;
    }
    return $op_pcount;
}
function int_fnd_transfer_pending($con, $sessionid)
{
    $url = "finance/payment/inbnk_fund_transefer/payapproval_internal_fund_transfer.php";
    $menuid = getMenuById($con, $url);
    $table             = 'internal_fund_transfer';
    $field             = 'approval_status';
    $field2            = 'current_aprvl_stage';
    $crt_empid         = 'created_by';
    $historytable      = 'internal_fund_aprvl_msg';
    $typefield         = 'status';
    $typevalue         = '1';
    $sub_prjvar        = 'subprjId';
    $dtlsrefidcol      = "request_id";
    $dtlsstatuscol     = "req_status";
    $dtlsapprovercol   = "stat_msg_by";
    $tblid             = 'id';
    $amntfield         = '';
    $stageColNmHistory = "reqaprvstg";
    $orgid_nm          = 'org_id';
    $group_id_nm       = '';
    $childtable        = 'internal_fund_transfer_details';
    $child_parentcol   = 'parent_id';
    $child_subprjcol   = 'subprjId';
    $child_orgcol      = 'org_id';
    $child_typecol     = 'type';
    $child_typeval     = 'FROM';
    // start
    $subprj_id_arr = array();
    $emp_id = $sessionid;

    $whereCondition = "($field = '2' OR $field = '0')";
    if ($typefield != "" && $typevalue != "") {
        $whereCondition .= " AND $typefield = '$typevalue'";
    }

    $approval_sqrydtls = mysqli_query($con, "SELECT * FROM $table WHERE $whereCondition");
    $numchk = mysqli_num_rows($approval_sqrydtls);
    $k = 0;
    $c_stsge = 0;

    if ($numchk > 0) {
        while ($getapprovaldtls = mysqli_fetch_object($approval_sqrydtls)) {
            $refid = $getapprovaldtls->$tblid;
            $subprj_id = "";
            $prj_id = "";
            $orgn_id = "";
            $request_amount = ($amntfield != "" && isset($getapprovaldtls->$amntfield)) ? $getapprovaldtls->$amntfield : "";

            // fetch child info
            if ($childtable != "" && $child_parentcol != "" && $child_subprjcol != "" && $child_orgcol != "" && $child_typecol != "" && $child_typeval != "") {
                $childQry = mysqli_query($con, "
                    SELECT $child_subprjcol AS subprjId, $child_orgcol AS org_id 
                    FROM $childtable 
                    WHERE $child_parentcol = '$refid' AND $child_typecol = '$child_typeval' 
                    LIMIT 1
                ");
                if ($childRow = mysqli_fetch_object($childQry)) {
                    $subprj_id = $childRow->subprjId;
                    $orgn_id = $childRow->org_id;

                    $prj_sql = mysqli_query($con, "SELECT pid FROM prj_subproject WHERE id='$subprj_id' LIMIT 1");
                    $prj_res = mysqli_fetch_object($prj_sql);
                    if ($prj_res) {
                        $prj_id = $prj_res->pid;
                    }
                }
            }

            $stage_no = $getapprovaldtls->$field2;
            $apval_status = $getapprovaldtls->$field;

            // approval matrix
            $approval_sqry = mysqli_query($con, "SELECT id, financial_status, cash_range_req FROM module_approval_matrix WHERE menu_id = '$menuid'");
            $getapproval = mysqli_fetch_object($approval_sqry);
            $parent_id = $getapproval->id;
            $financial_status = $getapproval->financial_status;
            $cash_range = $getapproval->cash_range_req;

            if ($financial_status == '1' && $cash_range == '1') {
                $amountQry = mysqli_query($con, "SELECT emp_type, is_parallel FROM module_approval_matrix_details WHERE '$request_amount' BETWEEN min_amt AND max_amt AND parent_id = '$parent_id' AND stage_no > '$stage_no' ORDER BY stage_no ASC LIMIT 1");
                if (mysqli_num_rows($amountQry) == 0) {
                    $amountQry = mysqli_query($con, "SELECT emp_type, is_parallel FROM module_approval_matrix_details WHERE '$request_amount' BETWEEN min_amt AND max_amt AND parent_id = '$parent_id' AND stage_no = '0' LIMIT 1");
                }
            } else {
                $amountQry = mysqli_query($con, "SELECT emp_type, is_parallel FROM module_approval_matrix_details WHERE parent_id = '$parent_id' AND stage_no > '$stage_no' ORDER BY stage_no ASC LIMIT 1");
                if (mysqli_num_rows($amountQry) == 0) {
                    $amountQry = mysqli_query($con, "SELECT emp_type, is_parallel FROM module_approval_matrix_details WHERE parent_id = '$parent_id' AND stage_no = '0' LIMIT 1");
                }
            }

            $getapproval_final = mysqli_fetch_object($amountQry);
            $dtls_emp_type = $getapproval_final->emp_type;
            $dtls_is_aprallel = $getapproval_final->is_parallel;

            $dept_id = '';
            $creat_by = ($crt_empid != "" && isset($getapprovaldtls->$crt_empid)) ? $getapprovaldtls->$crt_empid : '';

            if (in_array($dtls_emp_type, array('JP', 'SP', 'CP')) && $creat_by != '') {
                $dept_id = getdeptid($con, $creat_by);
            }

            if ($dtls_emp_type == "SP") {
                $where = "$dtlsrefidcol = '$refid' ORDER BY `$tblid` DESC LIMIT 1";
                $group_id = getResult($con, $group_id_nm, $historytable, $where);
            }

            $approvar = getapprover(
                $con,
                $menuid,
                $stage_no,
                $apval_status,
                $prj_id,
                $subprj_id,
                $dept_id,
                $request_amount,
                $creat_by,
                $historytable,
                $dtlsrefidcol,
                $refid,
                $dtlsstatuscol,
                $stageColNmHistory,
                $dtlsapprovercol,
                ($orgn_id != "" ? $orgn_id : ""),
                ($group_id_nm != "" ? $group_id_nm : ""),
                (isset($group_id) ? $group_id : "")
            );

            $appr_arr = explode(",", $approvar);
            if (in_array($emp_id, $appr_arr)) {
                $totalstage = getTotalapprovalstage($con, $menuid);
                $cond_stage = $totalstage - 1;
                $c_stsge = ($stage_no == $cond_stage) ? $cond_stage : $stage_no;

                $subprj_id_arr[] = $subprj_id;
                $k++;

                if (in_array($dtls_is_aprallel, array('1', '2', '3', '4'))) {
                    $addCond = ($stageColNmHistory != "") ? " AND $stageColNmHistory = $stage_no" : '';
                    $grpCond = ($dtls_is_aprallel == '3' && $group_id_nm != "") ? " AND $group_id_nm = '$group_id'" : '';
                    $statuses = array('1' => '99', '2' => '92', '3' => '91', '4' => '97');
                    $sts = $statuses[$dtls_is_aprallel];

                    $approval_count = mysqli_query(
                        $con,
                        "SELECT id FROM $historytable WHERE $dtlsrefidcol = '$refid'
                         AND $dtlsapprovercol = '$emp_id' AND $dtlsstatuscol IN ('$sts','1','2')
                         $addCond $grpCond"
                    );

                    if (mysqli_num_rows($approval_count) > 0) {
                        $k--;
                    }
                }
            }
        }
    }

    $totpen_count = $k;
    return $totpen_count;
}
function int_fnd_transfer_hold($con, $sessionid)
{
    $sql_infnd = "SELECT z.* FROM internal_fund_transfer z LEFT JOIN internal_fund_aprvl_msg a ON (a.request_id = z.id)  WHERE z.status = '1' AND z.approval_status = '4' AND a.stat_msg_by = '$sessionid' AND a.req_status='4'";
    $res_infhld = mysqli_query($con, $sql_infnd);
    $Hldcount = mysqli_num_rows($res_infhld);
    return $Hldcount;
}
// payment Assign requedst by gayatri
function totalassignReq($con, $sessionid)
{
    $initialassign = paymentinitialassign($con, $sessionid);
    $confirmation = paymenticonfirmation($con, $sessionid);
    $manualMtchPayAssign = totalPayManualMatch_apvl($con, $sessionid);

    $totalassignReq = $initialassign + $confirmation + $manualMtchPayAssign;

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
    $url = "finance/bankassign/confirmation_approval.php";
    $menuid = getMenuById($con, $url);
    $table = 'fin_payment_entry';
    $field = 'confirmation_status';
    $field2 = 'confirmation_stage';
    $crt_empid = 'frst_apprv';
    $historytable = 'payment_assign_cnfm_htry';
    $typefield = 'pay_approval_stat';
    $typevalue = '1';
    $sub_prjvar = '';
    $dtlsrefidcol = "parent_id";
    $dtlsstatuscol = "status";
    $dtlsapprovercol = "stat_msg_by";
    $tblid = 'id';
    $amntfield = "";
    $stageColNmHistory = "aprvstg";
    $orgid_nm = '';
    $ld = gettotal_pendingcount($con, $table, $field, $field2, $menuid, $sub_prjvar, $crt_empid, $historytable, $typefield, $typevalue, $historytable, $dtlsrefidcol, $dtlsapprovercol, $dtlsstatuscol, $tblid, $amntfield, $stageColNmHistory, $orgid_nm);
    $count = $ld[0];
    return $count;
}

function PayManualMatch_Pending($con, $sessionid){
        
        $url               = "finance/bankassign/manual_match_bankassign/manual_payment_report_list.php?lo_type=pending_all";
        $menuid            = getMenuById($con, $url);
        $table             = 'fin_manual_payment'; //- main table name
        $tblid             = 'id'; //- main table id Column
        $field             = 'manualpay_appr_status'; //- main table approval status 
        $field2            = 'manual_stage_no'; //- main table stage no 
        $crt_empid         = "manualpay_create_by"; //- main table created by 
        $historytable      = "fin_manual_payment_approval"; //- history table 
        $dtlsrefidcol      = "manualpay_id"; //- history table parent id
        $dtlsapprovercol   = "act_prsn"; //- history table approval id
        $dtlsstatuscol     = "appr_status"; //- history table aproval status
        $stageColNmHistory = "stage_no"; //- history table stage no
        $typefield         = ''; //- If we retrieve any type of data from the table, then we can use it. 
        $typevalue         = '';
        $amntfield         = 'amount';
        $sub_prjvar        = 'sub_id';
        $orgnid_nm         = 'org_id';
        $group_id_nm       = "group_id";
        
        $pending_count = gettotal_pendingcount($con, $table,$field,$field2,$menuid,$sub_prjvar,$crt_empid,$historytable, $typefield, $typevalue, $historytable, $dtlsrefidcol, $dtlsapprovercol,$dtlsstatuscol,$tblid,$amntfield,$stageColNmHistory,$orgnid_nm, $group_id_nm);
        
        if ($pending_count[0] > 0) {
            $pend_cunt = $pending_count[0];
        } else {
            $pend_cunt = 0;
        }
        return $pend_cunt;
    }
    //--payment assign manual match  Hold
function PayManualMatch_Hold($con, $sessionid)
{
    $sessionid = $_SESSION['ERP_SESS_ID'];
    $hold = mysqli_query($con, "SELECT x.* FROM fin_manual_payment x WHERE x.manualpay_appr_status = '4' AND  x.manualpay_approve_by='$sessionid'  ORDER BY x.`id` DESC");
    $tot_hold = mysqli_num_rows($hold);
    return $tot_hold;
}

function totalPayManualMatch_apvl($con, $sessionid)
{
    $PayManualMatch_Pending = PayManualMatch_Pending($con, $sessionid);
    $PayManualMatch_Hold    = PayManualMatch_Hold($con, $sessionid);

    $totalPayManualMatch =  $PayManualMatch_Pending + $PayManualMatch_Hold;

    return $totalPayManualMatch;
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
    $sessionid = $_SESSION['ERP_SESS_ID'];
    $url = 'finance/addoperator/operator_pending.php';
    $menuid = getMenuById($con, $url);
    $table = "prj_optr_master";
    $field = "approvalstatus";
    $field2 = "stage_no";
    $sub_prjvar = 'subprjid';
    $crt_empid = "enteredby";
    $historytable = "prj_optr_approval_details";
    $typefield = '';
    $typevalue = '';
    $dtlstable = "prj_optr_approval_details";
    $dtlsrefidcol = "optrid";
    $dtlsapprovercol = "approvedby";
    $dtlsstatuscol = "approvalstatus";
    $tblid = 'operatorid';
    $amntfield = '';
    $stageColNmHistory = "stage_no";
    $orgnid_nm = "orgid";
    $totl = gettotal_pendingcount($con, $table, $field, $field2, $menuid, $sub_prjvar, $crt_empid, $historytable, $typefield, $typevalue, $dtlstable, $dtlsrefidcol, $dtlsapprovercol, $dtlsstatuscol, $tblid, $amntfield, $stageColNmHistory);

    $count = $totl[0];

    $result = mysqli_query($con, "SELECT x.`id` FROM `prj_optr_master` x JOIN `prj_optr_prjdetails` d ON x.`id`=d.`optrmstrid` JOIN `prj_project` y ON d.`prjid`=y.`id` JOIN `prj_subproject` z ON d.`subprjid`=z.`id` JOIN `prj_state` a ON d.`stateid` = a.`id` JOIN `prj_district` b ON d.`distid` = b.`id` JOIN `prj_block` c ON d.`blockid` = c.`id` JOIN `prj_village` h ON d.`villageid` = h.`id` JOIN `prj_gpanchayat` i ON d.`gpid` = i.`id` JOIN `prj_order_add` f ON d.`habitatid` = f.`id` JOIN `mstr_emp` g ON x.`enteredby` = g.`id` JOIN `prj_optr_approval_details` e ON x.`operatorid` = e.`optrid` WHERE x.`approvalstatus` = '4' AND e.`approvedby` = '$sessionid'");
    $total_results = mysqli_num_rows($result);
    return $count + $total_results;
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
function chequeReq_Pending($con, $sessionid)
{
    $menulink_url = 'finance/cheque_Processing/mng_chqRequest/chequeRequest_apvr_List.php';
    $menuid = getMenuById($con, $menulink_url); // provide menu id
    $sessionid = $_SESSION['ERP_SESS_ID'];

    $sql = "select s.id as mainparentid,s.menu_id as menuid,m.id as detailstableid,m.is_parallel,m.stage_no as stage_no,d.id as employeetableid,d.emp_id as employeeid,m.min_amt,m.max_amt from module_approval_matrix s right join module_approval_matrix_details m on s.id = m.parent_id inner join module_approval_employee_details d on d.parent_id = m.id where s.menu_id = '" . $menuid . "' AND d.emp_id = '" . $sessionid . "'";
    $res = mysqli_query($con, $sql);
    $stage_details = mysqli_fetch_object($res);
    $stage_no = $stage_details->stage_no;
    $prllel_id = $stage_details->is_parallel;
    $min_amnt = $stage_details->min_amt;
    $max_amnt = $stage_details->max_amt;
    $totalapprovalstage =  getTotalapprovalstage($con, $menuid, $min_amnt, $max_amnt);

    if ($stage_no == 0) {

        if ($prllel_id == '1') {
            $stagevalue = $totalapprovalstage - 1;
            $wherecon1 .= " AND x.`aprvl_status` IN ('0','2') AND (x.stage_no = '" . $stagevalue . "' OR x.stage_no < '" . $stagevalue . "')";
        } else {
            $wherecon1 .= " AND x.`aprvl_status` IN ('0','2') ";
        }
    } else {
        if ($prllel_id == '1') {
            $stagevalue = $stage_no - 1;
            $stageval = $totalapprovalstage - 1;
            // $wherecon1 .=" AND x.`aprvl_status` IN ('0','2') AND (x.stage_no = '" . $stagevalue . "' OR x.stage_no = '" . $stageval . "')";
            $wherecon1 .= " AND x.`aprvl_status` IN ('0','2') ";
        } else {

            $wherecon1 .= " AND x.`aprvl_status` IN ('0','2') ";
        }
    }
    $test = "SELECT x.`id`,x.organisation AS orgId, x.`chquniqnm`, x.`propstyp`, x.`prpsnm`, x.`prjct`, x.`prtynm`, x.`prtyother`, x.`chqtyp`, x.`amount`, x.`created_by`,  x.`created_on`, x.`aprvl_status`,x.`stage_no`,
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
        $orgId         = $fetch->orgId;
        $created_by    = $fetch->created_by;
        $aprvl_status  = $fetch->aprvl_status;
        $stage_no      = $fetch->stage_no;
        $deptid      = getdeptid($con, $created_by); //- department id 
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

        $approver_dtls = checkbutton($con, $menuid, $stage_no, $aprvl_status, $prj_id, $subprj_id, $deptid, $amount, $histrytable, $history_fornid, $main_id, $histry_apvlid, $histry_act_status, $created_by, $stagenocol, $orgId);
        $approvers_array = explode(",", $approver_dtls);
        if (in_array($sessionid, $approvers_array)) {
            $pend_cunt++;
        }
    }
    return $pend_cunt;
}
//-- Cheque Request Hold 
function chequeReq_Hold($con, $sessionid)
{
    $sessionid = $_SESSION['ERP_SESS_ID'];
    $hold = mysqli_query($con, "SELECT x.id FROM `chq_rqentry` x LEFT JOIN `chq_rqentry_aprvl` h ON x.id=h.chq_rqentry_id  WHERE x.`status`='1' AND x.`aprvl_status` ='4' AND h.`aprvr_stg` ='4' AND h.`aprvr_id`='$sessionid' ");
    $tot_hold = mysqli_num_rows($hold);
    return $tot_hold;
}

function totalChqRqst($con, $sessionid)
{
    $chequeReqPending = chequeReq_Pending($con, $sessionid);
    $chequeReqHold = chequeReq_Hold($con, $sessionid);

    $totalchqrqst = $chequeReqPending + $chequeReqHold;

    return $totalchqrqst;
}
//---------- Cheque Request end ---------

//---------- Cheque Entry start---------
//-Cheque Entry Pending 
function chequeEntry_Pending($con, $sessionid)
{
    $menulink_url = 'finance/cheque_Processing/mng_chqSigning/chequeEntry_apvr_List.php';
    $menuid = getMenuById($con, $menulink_url); // provide menu id
    $sessionid = $_SESSION['ERP_SESS_ID'];
    //---pending count 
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
    $orgId               = 'organisation'; //- main table orgnisation column name

    $pending_count = gettotal_pendingcount($con, $maintable, $main_tbl_apvlstatus, $main_tbl_stage, $menuid, $sub_prjvar, $created_by, $histrytable, $typefield, $typevalue, $histrytable, $history_fornid, $histry_apvlid, $histry_act_status, $main_id_name, $amntfield, $stagenocol, $orgId);
    if ($pending_count[0] > 0) {
        $pend_cunt = $pending_count[0];
    } else {
        $pend_cunt = 0;
    }
    return $pend_cunt;
}
//--Cheque Entry Hold
function chequeEntry_Hold($con, $sessionid)
{
    $sessionid = $_SESSION['ERP_SESS_ID'];
    $hold = mysqli_query($con, "SELECT x.id FROM `chqissueentry` x INNER JOIN `chq_rqentry` y ON x.`reqno`=y.`id` INNER JOIN `fin_bankname` z ON x.`issuebank`=z.`id` INNER JOIN `hr_department` a ON x.`dprtmnt`=a.`id` INNER JOIN `mstr_emp` m ON x.`created_by`=m.`id` INNER JOIN `chq_bkno_list` c ON x.`chqno`=c.`id` LEFT JOIN `chq_issue_aprvl` h ON x.id=h.chq_issue_id WHERE x.`status`='1' AND x.`approvestatus`='4' AND h.`aprvr_stg` ='4' AND h.`aprvr_id`='$sessionid'");
    $tot_hold = mysqli_num_rows($hold);
    return $tot_hold;
}

function totalChqEntry($con, $sessionid)
{
    $chqEntryPending = chequeEntry_Pending($con, $sessionid);
    $chqEntryHold    = chequeEntry_Hold($con, $sessionid);

    $totalchqentry =  $chqEntryPending + $chqEntryHold;

    return $totalchqentry;
}
//---------- Cheque Entry end---------

//----------Cheque Acceptance pending Start----------
function chqEntMyAcptChq($con, $sessionid)
{
    $menulink_url = 'finance/cheque_Processing/mng_chqAcceptance/cheque_pending_for_Acpt_List.php';
    $menuid       = getMenuById($con, $menulink_url); // provide menu id
    $sessionid    = $_SESSION['ERP_SESS_ID'];
    $pdate        = date('Y-m-d');  //--current date

    $queryData = "SELECT x.id FROM `chqissueentry` x LEFT JOIN `fin_payment_entry_chq` q ON x.id = q.chqno LEFT JOIN `fin_payment_entry` p ON p.id=q.payent_id  INNER JOIN `chq_rqentry` y ON x.`reqno` = y.`id` INNER JOIN `fin_bankname` z ON x.`issuebank` = z.`id` INNER JOIN `chq_bkno_list` c ON x.`chqno` = c.`id` WHERE x.`status` = '1' AND x.`rcvdby`='$sessionid' ";


    //$accept  = mysqli_query($con, $queryData . " AND x.`approvestatus`='1' AND (x.`chequ_cncl_retrnType` = '0' OR x.`chequ_cncl_retrnType` IS NULL) AND x.`recvdstatus`='1' AND (x.chqtyp = '1' OR (x.chqtyp != '1' AND x.validupto >= '$pdate'))");
    $accept  = mysqli_query($con, $queryData . " AND x.`approvestatus`='1' AND (x.`chequ_cncl_retrnType` = '0' OR x.`chequ_cncl_retrnType` IS NULL) AND x.`recvdstatus`='1' AND (x.validupto = '0000-00-00' OR x.validupto >= '$pdate')");

    $tot_accept    = mysqli_num_rows($accept);
    return $tot_accept;
}
//----------Cheque Acceptance pending End----------
//----------Cheque Return/Cancel Start----------
//-Cheque Return/Cancel Pending 
function chequeCnclRtrn_Pending($con, $sessionid)
{
    $menulink_url = 'finance/cheque_Processing/mng_chqCncl_Rtrn/cheque_cnclRtrn_Apvr_List.php';
    $menuid       = getMenuById($con, $menulink_url); // provide menu id
    $sessionid    = $_SESSION['ERP_SESS_ID'];

    $sql = "select s.id as mainparentid,s.menu_id as menuid,m.id as detailstableid,m.is_parallel,m.stage_no as stage_no,d.id as employeetableid,d.emp_id as employeeid,m.min_amt,m.max_amt from module_approval_matrix s right join module_approval_matrix_details m on s.id = m.parent_id inner join module_approval_employee_details d on d.parent_id = m.id where s.menu_id = '" . $menuid . "' AND d.emp_id = '" . $sessionid . "'";
    $res = mysqli_query($con, $sql);
    $stage_details = mysqli_fetch_object($res);
    $stage_no = $stage_details->stage_no;
    $prllel_id = $stage_details->is_parallel;
    $min_amnt = $stage_details->min_amt;
    $max_amnt = $stage_details->max_amt;
    $totalapprovalstage =  getTotalapprovalstage($con, $menuid, $min_amnt, $max_amnt);

    if ($stage_no == 0) {

        if ($prllel_id == '1') {
            $stagevalue = $totalapprovalstage - 1;
            $conditionData .= " AND x.`canclRetrn_aproval_stats` IN ('0','2') AND (x.canclRetrn_stage_no = '" . $stagevalue . "' OR x.canclRetrn_stage_no < '" . $stagevalue . "')";
        } else {
            $conditionData .= " AND x.`canclRetrn_aproval_stats` IN ('0','2') ";
        }
    } else {
        if ($prllel_id == '1') {
            $stagevalue = $stage_no - 1;
            $stageval = $totalapprovalstage - 1;
            // $conditionData .=" AND x.`approvestatus` IN ('0','2') AND (x.stage_no = '" . $stagevalue . "' OR x.stage_no = '" . $stageval . "')";
            $conditionData .= " AND x.`canclRetrn_aproval_stats` IN ('0','2') ";
        } else {

            $conditionData .= " AND x.`canclRetrn_aproval_stats` IN ('0','2') ";
        }
    }
    $wherecon1 .= " AND x.`chq_cncl_rtrn_typeReq`='1' $conditionData AND NOT EXISTS (
                        SELECT p.`id`, p.`pay_approval_stat`, q.`payent_id`, q.`chqno` 
                        FROM `fin_payment_entry` p, `fin_payment_entry_chq` q 
                        WHERE p.id = q.payent_id 
                        AND p.pay_approval_stat = '2' 
                        AND q.chqno = x.id
                    )";
    $test = "SELECT x.*,x.organisation AS orgId,y.`chquniqnm`, p.pay_approval_stat,q.payent_id, q.chqno AS finPaymntEntyChq, CASE 
        WHEN x.prps_typ = 0 THEN x.party_other_nm ELSE s.supplier_name  END AS party_name FROM `chqissueentry` x 
                LEFT JOIN `fin_payment_entry_chq` q ON x.id = q.chqno 
                LEFT JOIN `fin_payment_entry` p ON p.id=q.payent_id 
                INNER JOIN `chq_rqentry` y ON x.`reqno`=y.`id`  
                LEFT JOIN `prj_supplier` s ON x.party_rl_nm = s.id AND s.status = '1' 
                WHERE x.`status`='1' AND x.`approvestatus`='1' $wherecon1";
    $result1 = mysqli_query($con, $test);
    $pend_cunt = 0;
    while ($fetch = mysqli_fetch_object($result1)) {
        $main_id       = $fetch->id;
        $amount        = $fetch->amount;
        $orgId         = $fetch->orgId;
        $prj_id        = $fetch->prj_id;
        $subprj_id     = $fetch->subprj_id;

        //--cheque retuen or cancle approve
        $canclRetrn_aproval_stats = $fetch->canclRetrn_aproval_stats;
        $canclRetrn_stage_no      = $fetch->canclRetrn_stage_no;  //- stage no of return/cancel 
        $chq_cncl_rtrn_typeReq    = $fetch->chq_cncl_rtrn_typeReq;  //- 1-Return/Cancel Type Request, 0 or null- not requested

        //-cheque return aur cancle type  1-Return Type Request, 2- Cancel Type Request
        $chequ_cncl_retrnType     = $fetch->chequ_cncl_retrnType;
        $cncl_rtrn_raisedby       = $fetch->cncl_rtrn_raisedby; //-cancel return raised by id
        $cncl_rtrn_raisedDt       = ($fetch->cncl_rtrn_raisedDt != '') ? date('d-m-Y H:i:s', strtotime($fetch->cncl_rtrn_raisedDt)) : '';
        $deptid                   = getdeptid($con, $cncl_rtrn_raisedby); //- department id 

        //- status with
        $main_id_name      = "id";
        $histrytable       = "chq_issue_cnclrtrn_history"; //- history table 
        $history_fornid    = "chq_issue_id";
        $histry_apvlid     = "aprvr_id"; //= history table aproval_status by id
        $histry_act_status = 'aprvr_status'; //= history table where aproval_status status store
        $histry_remrk      = "remarks"; //history table 
        $stagenocol        = "history_stage_no"; //- history table stage no

        //---get pending ---
        $approver_dtls = checkbutton($con, $menuid, $canclRetrn_stage_no, $canclRetrn_aproval_stats, $prj_id, $subprj_id, $deptid, $amount, $histrytable, $history_fornid, $main_id, $histry_apvlid, $histry_act_status, $cncl_rtrn_raisedby, $stagenocol, $orgId);
        $approvers_array = explode(",", $approver_dtls);
        if (in_array($sessionid, $approvers_array)) {
            $pend_cunt++;
        }
    }
    return $pend_cunt;
}
//-Cheque Return/Cancel Hold 
function chequeCnclRtrn_Hold($con, $sessionid)
{
    $sessionid = $_SESSION['ERP_SESS_ID'];
    $queryData = "SELECT x.id FROM `chqissueentry` x LEFT JOIN `fin_payment_entry_chq` q ON x.id = q.chqno LEFT JOIN `fin_payment_entry` p ON p.id=q.payent_id  INNER JOIN `chq_rqentry` y ON x.`reqno` = y.`id` INNER JOIN `fin_bankname` z ON x.`issuebank` = z.`id` INNER JOIN `chq_bkno_list` c ON x.`chqno` = c.`id` WHERE x.`status` = '1' ";

    $hold   = mysqli_query($con, $queryData . " AND x.`approvestatus`='1' AND x.`canclRetrn_aprovBy` = '$sessionid' AND x.`canclRetrn_aproval_stats`='4' AND NOT EXISTS (
                                SELECT p.`id`, p.`pay_approval_stat`, q.`payent_id`, q.`chqno` 
                                FROM `fin_payment_entry` p, `fin_payment_entry_chq` q 
                                WHERE p.id = q.payent_id 
                                AND p.pay_approval_stat = '2' 
                                AND q.chqno = x.id
                            )");

    $tot_hold      = mysqli_num_rows($hold);
    return $tot_hold;
}

function totalchequeCnclRtrn($con, $sessionid)
{
    $chequeCnclRtrnPending = chequeCnclRtrn_Pending($con, $sessionid);
    $chequeCnclRtrnHold    = chequeCnclRtrn_Hold($con, $sessionid);

    $TotalchequeCnclRtrn   =  $chequeCnclRtrnPending + $chequeCnclRtrnHold;

    return $TotalchequeCnclRtrn;
}
//----------Cheque Return/Cancel end----------
//----------Cheque Book Entry Start--------
//-Cheque Book Entry Pending 
function chequeBookEntry_Pending($con, $sessionid)
{
    $menulink_url = 'finance/cheque_Processing/mng_chqBookEntry/cheq_bkentry_apvr_list.php';
    $menuid = getMenuById($con, $menulink_url); // provide menu id
    $sessionid = $_SESSION['ERP_SESS_ID'];
    //---pending count 
    /*$main_id_name        = "id"; //- main table primary id name
    $maintable           = 'chq_bkentry'; //- main table name
    $main_tbl_apvlstatus = 'apvl_status'; //- main table approval status 
    $main_tbl_stage      = 'stage_no'; //- main table stage no 
    $sub_prjvar          = ''; //-main table subproject name
    $created_by          = "createdby"; //- main table created by 
    $amntfield           = "";  //-amount column in maintable 
    $histrytable         = "chq_bkentry_history"; //- history table 
    $history_fornid      = "chq_bkentry_id"; //-history table foreign id
    $histry_apvlid       = "aprvr_id"; //= history table approved by id
    $histry_act_status   = 'approval_status'; //= history table where aproval_status status store
    $stagenocol          = "history_stage_no"; //- history table stage no
    $typefield           = ''; //- If we retrieve any type of data from the table, then we can use it. 
    $typevalue           = '';
    $orgId               = 'orgs'; //- main table orgnisation column name

    $pending_count = gettotal_pendingcount($con, $maintable, $main_tbl_apvlstatus, $main_tbl_stage, $menuid, $sub_prjvar, $created_by, $histrytable, $typefield, $typevalue, $histrytable, $history_fornid, $histry_apvlid, $histry_act_status, $main_id_name, $amntfield, $stagenocol, $orgId);
    if ($pending_count[0] > 0) {
        $pend_cunt = $pending_count[0];
    } else {
        $pend_cunt = 0;
    }*/
    $sql = "select s.id as mainparentid,s.menu_id as menuid,m.id as detailstableid,m.is_parallel,m.stage_no as stage_no,d.id as employeetableid,d.emp_id as employeeid,m.min_amt,m.max_amt from module_approval_matrix s right join module_approval_matrix_details m on s.id = m.parent_id inner join module_approval_employee_details d on d.parent_id = m.id where s.menu_id = '" . $menuid . "' AND d.emp_id = '" . $sessionid . "'";
    $res = mysqli_query($con, $sql);
    $stage_details = mysqli_fetch_object($res);
    $stage_no = $stage_details->stage_no;
    $prllel_id = $stage_details->is_parallel;
    $min_amnt = $stage_details->min_amt;
    $max_amnt = $stage_details->max_amt;
    $totalapprovalstage =  getTotalapprovalstage($con, $menuid, $min_amnt, $max_amnt);

    if ($stage_no == 0) {

        if ($prllel_id == '1') {
            $stagevalue = $totalapprovalstage - 1;
            $wherecon1 .= " AND x.`apvl_status` IN ('0','2') AND (x.stage_no = '" . $stagevalue . "' OR x.stage_no < '" . $stagevalue . "')";
        } else {
            $wherecon1 .= " AND x.`apvl_status` IN ('0','2') ";
        }
    } else {
        if ($prllel_id == '1') {
            $stagevalue = $stage_no - 1;
            $stageval = $totalapprovalstage - 1;
            // $wherecon1 .=" AND x.`approvestatus` IN ('0','2') AND (x.stage_no = '" . $stagevalue . "' OR x.stage_no = '" . $stageval . "')";
            $wherecon1 .= " AND x.`apvl_status` IN ('0','2') ";
        } else {

            $wherecon1 .= " AND x.`apvl_status` IN ('0','2') ";
        }
    }
    $test = "SELECT x.`id`, x.`orgs`, x.`createdby`, x.`apvl_status`, x.`stage_no` FROM `chq_bkentry` x WHERE x.`status`='1' $wherecon1 ORDER BY x.`id` DESC";
    $result1 = mysqli_query($con, $test);
    $pend_cunt = 0;
    while ($fetch = mysqli_fetch_object($result1)) {
        $main_id       = $fetch->id;
        $orgId         = $fetch->orgs;
        $createdby     = $fetch->createdby;
        $apvl_status   = $fetch->apvl_status;
        $stage_no      = $fetch->stage_no;

        $prj_id        = '';
        $subprj_id     = '';
        $reqamount     = '';
        $deptid        = getdeptid($con, $createdby); //- department id 

        //- status with
        $main_id_name      = "id";
        $histrytable       = "chq_bkentry_history"; //- history table 
        $history_fornid    = "chq_bkentry_id";
        $histry_apvlid     = "aprvr_id"; //= history table aproval_status by id
        $histry_act_status = 'approval_status'; //= history table where aproval_status status store
        $histry_remrk      = "remarks"; //history table 
        $stagenocol        = "history_stage_no"; //- history table stage no

        //---get pending ---
        $approver_dtls = checkbutton($con, $menuid, $stage_no, $apvl_status, $prj_id, $subprj_id, $deptid, $reqamount, $histrytable, $history_fornid, $main_id, $histry_apvlid, $histry_act_status, $createdby, $stagenocol, $orgId);
        $approvers_array = explode(",", $approver_dtls);
        if (in_array($sessionid, $approvers_array)) {
            $pend_cunt++;
        }
    }
    return $pend_cunt;
}
//--Cheque Entry Hold
function chequeBookEntry_Hold($con, $sessionid)
{
    $sessionid = $_SESSION['ERP_SESS_ID'];
    $hold = mysqli_query($con, "SELECT id FROM `chq_bkentry` WHERE `status`='1' AND `apvl_status`='4' AND aprovl_by='$sessionid'");
    $tot_hold = mysqli_num_rows($hold);
    return $tot_hold;
}

function totalChqBookEntry($con, $sessionid)
{
    $chqBookEntryPending = chequeBookEntry_Pending($con, $sessionid);
    $chqBookEntryHold    = chequeBookEntry_Hold($con, $sessionid);

    $totalchqBookentry   =  $chqBookEntryPending + $chqBookEntryHold;

    return $totalchqBookentry;
}
//----------Cheque Book Entry end----------

//----------Reject Cheque Book Start--------
//-Reject Cheque Book Pending 
function Reject_chequeBook_Pending($con, $sessionid)
{
    $menulink_url = 'finance/cheque_Processing/mng_rejectCheque/reject_chq_Apvr_list.php';
    $menuid = getMenuById($con, $menulink_url); // provide menu id
    $sessionid = $_SESSION['ERP_SESS_ID'];

    $main_id_name        = "id"; //- main table primary id name
    $maintable           = 'chq_rejectdtls'; //- main table name
    $main_tbl_apvlstatus = 'apvlstatus'; //- main table approval status 
    $main_tbl_stage      = 'stage_no'; //- main table stage no 
    $sub_prjvar          = ''; //-main table subproject name
    $created_by          = "createdby"; //- main table created by 
    $amntfield           = "";  //-amount column in maintable 
    $histrytable         = "chq_rejectdtls_history"; //- history table 
    $history_fornid      = "chq_reject_id"; //-history table foreign id
    $histry_apvlid       = "aprvr_id"; //= history table approved by id
    $histry_act_status   = 'approval_status'; //= history table where aproval_status status store
    $stagenocol          = "history_stage_no"; //- history table stage no
    $typefield           = ''; //- If we retrieve any type of data from the table, then we can use it. 
    $typevalue           = '';
    $orgId               = 'orgnm'; //- main table orgnisation column name
    $group_id_nm         = '';

    $pending_count = gettotal_pendingcount($con, $maintable, $main_tbl_apvlstatus, $main_tbl_stage, $menuid, $sub_prjvar, $created_by, $histrytable, $typefield, $typevalue, $histrytable, $history_fornid, $histry_apvlid, $histry_act_status, $main_id_name, $amntfield, $stagenocol, $orgId);
    if ($pending_count[0] > 0) {
        $pend_cunt = $pending_count[0];
    } else {
        $pend_cunt = 0;
    }

    return $pend_cunt;
}
//--Cheque Entry Hold
function Reject_chequeBook_Hold($con, $sessionid)
{
    $sessionid = $_SESSION['ERP_SESS_ID'];
    $hold = mysqli_query($con, "SELECT id FROM `chq_rejectdtls` WHERE `status`='1' AND `apvlstatus`='4' AND aprovalby='$sessionid'");
    $tot_hold = mysqli_num_rows($hold);
    return $tot_hold;
}

function total_Reject_ChqBook($con, $sessionid)
{
    $rejct_chqBookPending = Reject_chequeBook_Pending($con, $sessionid);
    $rejct_chqBookHold    = Reject_chequeBook_Hold($con, $sessionid);

    $total_rejct_chqBook  =  $rejct_chqBookPending + $rejct_chqBookHold;

    return $total_rejct_chqBook;
}
//----------Reject Cheque Book end----------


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


function totalChqProcessing($con, $adtn, $sessionid, $pndngassign_status, $recheckid)
{
    $total_CheqReq_Pending         = totalChqRqst($con, $sessionid);
    $total_chqentry_Pending        = totalChqEntry($con, $sessionid);
    $total_chqAcpt_Pending         = chqEntMyAcptChq($con, $sessionid);
    $total_chequeCnclRtrn_Pending  = totalchequeCnclRtrn($con, $sessionid);
    $total_ChqBookEntry_Pending    = totalChqBookEntry($con, $sessionid);
    $total_Reject_ChqBook_Pending  = total_Reject_ChqBook($con, $sessionid);

    $chqasgn = totalChqAsgn($con, $pndngassign_status, $recheckid);

    //$chqproc = $total_CheqReq_Pending  + $total_chqentry_Pending + $total_chqAcpt_Pending + $total_chequeCnclRtrn_Pending + $chqasgn + $chqbook + $rejchqbook;
    $chqproc = $total_CheqReq_Pending  + $total_chqentry_Pending + $total_chqAcpt_Pending + $total_chequeCnclRtrn_Pending + $total_ChqBookEntry_Pending + $total_Reject_ChqBook_Pending + $chqasgn;

    return $chqproc;
}
//================ End of Finance Cheque Processing

//==============Single Bank Upload start
    //---------- single bank upload approval start---------
    //-single bank Pending 
    function siglBnkUpld_Pending($con, $sessionid){
        $url               = "finance/payment/single_bank_upload/all_bank_upload_list.php?lo_type=pending";
        $menuid            = getMenuById($con, $url);
        $sessionid         = $_SESSION['ERP_SESS_ID'];
        
        $table             = 'single_statement_main_details'; //- main table name
        $tblid             = 'id'; //- main table id Column
        $field             = 'bank_statement_app_status'; //- main table approval status 
        $field2            = 'bank_statemen_stage_no'; //- main table stage no 
        $crt_empid         = "created_by"; //- main table created by 
        $historytable      = "single_statement_details_history"; //- history table 
        $dtlsrefidcol      = "single_statement_id"; //- history table parent id
        $dtlsapprovercol   = "act_prsn"; //- history table approval id
        $dtlsstatuscol     = "appr_status"; //- history table aproval status
        $stageColNmHistory = "stage_no"; //- history table stage no
        $typefield         = ''; //- If we retrieve any type of data from the table, then we can use it. 
        $typevalue         = '';
        $amntfield         = 'amount';
        $sub_prjvar        = 'subproject_id';
        $orgnid_nm         = 'organization_id';
        $group_id_nm       = "group_id"; 
        
        $pending_count = gettotal_pendingcount($con, $table,$field,$field2,$menuid,$sub_prjvar,$crt_empid,$historytable, $typefield, $typevalue, $historytable, $dtlsrefidcol, $dtlsapprovercol,$dtlsstatuscol,$tblid,$amntfield,$stageColNmHistory,$orgnid_nm, $group_id_nm);
        
        if ($pending_count[0] > 0) {
            $pend_cunt = $pending_count[0];
        } else {
            $pend_cunt = 0;
        }
        return $pend_cunt;
    }
    //--single bank Hold
    function siglBnkUpld_Hold($con, $sessionid)
    {
        $sessionid = $_SESSION['ERP_SESS_ID'];
        $hold = mysqli_query($con, "SELECT x.* FROM single_statement_main_details x WHERE x.bank_statement_app_status = '4' AND  x.bank_statemen_approve_by='$sessionid'  ORDER BY x.`id` DESC");
        $tot_hold = mysqli_num_rows($hold);
        return $tot_hold;
    }
    
    function totalsiglBnkUpld_apvl($con, $sessionid)
    {
        $siglBnkUpldPending = siglBnkUpld_Pending($con, $sessionid);
        $siglBnkUpldHold    = siglBnkUpld_Hold($con, $sessionid);
    
        $totalsiglBnkUpld =  $siglBnkUpldPending + $siglBnkUpldHold;
    
        return $totalsiglBnkUpld;
    }
    //---------- single bank upload approval end---------
    //---------- manual matching start---------
    //-manual matching Pending 
    function manualMatch_Pending($con, $sessionid){
        $sessionid         = $_SESSION['ERP_SESS_ID'];
        
        $url               = "finance/payment/single_bank_upload/manual_match_report_list.php?lo_type=all_pending";
        $menuid            = getMenuById($con, $url);
        $table             = 'single_manual_statement'; //- main table name
        $tblid             = 'id'; //- main table id Column
        $field             = 'manual_appr_status'; //- main table approval status 
        $field2            = 'manual_stage_no'; //- main table stage no 
        $crt_empid         = "manual_created_by"; //- main table created by 
        $historytable      = "single_manual_statement_history"; //- history table 
        $dtlsrefidcol      = "manual_id"; //- history table parent id
        $dtlsapprovercol   = "act_prsn"; //- history table approval id
        $dtlsstatuscol     = "appr_status"; //- history table aproval status
        $stageColNmHistory = "stage_no"; //- history table stage no
        $typefield         = ''; //- If we retrieve any type of data from the table, then we can use it. 
        $typevalue         = '';
        $amntfield         = 'amount';
        $sub_prjvar        = 'subproject_id';
        $orgnid_nm         = 'org_id';
        $group_id_nm       = "group_id";
        
        $pending_count = gettotal_pendingcount($con, $table,$field,$field2,$menuid,$sub_prjvar,$crt_empid,$historytable, $typefield, $typevalue, $historytable, $dtlsrefidcol, $dtlsapprovercol,$dtlsstatuscol,$tblid,$amntfield,$stageColNmHistory,$orgnid_nm, $group_id_nm);
        
        if ($pending_count[0] > 0) {
            $pcount = $pending_count[0];
        } else {
            $pcount = 0;
        }
        return $pend_cunt;
    }
    //--manual matching Hold
    function manualMatch_Hold($con, $sessionid)
    {
        $sessionid = $_SESSION['ERP_SESS_ID'];
        $hold = mysqli_query($con, "SELECT x.manual_appr_status FROM single_manual_statement x WHERE x.manual_appr_status = '4' AND  x.manual_approve_by='$sessionid'  ORDER BY x.`id` DESC");
        $tot_hold = mysqli_num_rows($hold);
        return $tot_hold;
    }
    
    function totalmanualMatch($con, $sessionid)
    {
        $manualMatchPending = manualMatch_Pending($con, $sessionid);
        $manualMatchHold    = manualMatch_Hold($con, $sessionid);
    
        $totalmanualMatch =  $manualMatchPending + $manualMatchHold;
    
        return $totalmanualMatch;
    }
    //---------- manual matching end---------
    
    function Alltotal_siglBnkUpload($con, $sessionid)
    {
        $totalsiglBnkUpld_apvl = totalsiglBnkUpld_apvl($con, $sessionid);
        $totalmanualMatch      = totalmanualMatch($con, $sessionid);
    
        $totalSinglBnkUpload =  $totalsiglBnkUpld_apvl + $totalmanualMatch;
    
        return $totalSinglBnkUpload;
    }
//==============Single Bank Upload end 

// LC Processing Start
function lcReqPend($con, $sessionid)
{
    $sessionid = $_SESSION['ERP_SESS_ID'];
    $maintable = "fin_lcr";
    $histrytable = "fin_lcr_req_aprv";
    $dtlstable = "fin_lcr_req_aprv";
    $status = "aprv_status";
    $stage = "stage_no";
    $created_by = "created_by";
    $tblid = 'id';
    $dtlsrefidcol = "lc_rq_id";
    $dtlsstatuscol = "check_status";
    $dtlsapprovercol = "aprvr_id";
    $url = "finance/LC_Processing/LC_Request/pending_lcreqlist.php";
    $menuid = getMenuById($con, $url);
    $emp_id = $sessionid;
    $amntfield = "amntt";
    $stageColNmHistory = "aprvr_stg";
    $orgnist = "org";
    $sub_prj_id = "spr_id";
    $group_id = "group_id";
    $pending_count = gettotal_pendingcount($con, $maintable, $status, $stage, $menuid, $sub_prj_id, $created_by, $histrytable, '', '', $dtlstable, $dtlsrefidcol, $dtlsapprovercol, $dtlsstatuscol, $tblid, $amntfield, $stageColNmHistory, $orgnist, $group_id);
    
        if ($pending_count[0] > 0) {
            $pend_cunt = $pending_count[0];
        } else {
            $pend_cunt = 0;
        }
        return $pend_cunt;
}

function lcReqHold($con, $sessionid)
{

    $hold_lcr = mysqli_query($con, "SELECT COUNT(a.id) AS myhold_lcr FROM fin_lcr as a INNER JOIN fin_lcr_req_aprv as b ON a.id = b.lc_rq_id where a.aprv_status = 4 AND b.check_status = 4 AND b.aprvr_id = '" . $sessionid . "' ");

    $ttl_lcreqhold = mysqli_num_rows($hold_lcr);

    return $ttl_lcreqhold;
}

function lcReqRchk($con, $sessionid)
{
    $rchkqr = mysqli_query($con, "SELECT x.*,y.`organisation`,z.`supplier_name`,a.`pname`,c.`fullname` FROM `fin_lcr` x,`prj_organisation` y,`prj_supplier` z ,`prj_project` a,`mstr_emp` c WHERE x.`org`=y.`id` and x.`status`='1' and x.`party`=z.`id` and x.`pr_id`=a.`id` and x.`enter_by`=c.`id` and x.`created_by`='$sessionid' and x.`recheck_status`='1'  ORDER BY x.`id` DESC");

    $ttl_lcreqrchk = mysqli_num_rows($rchkqr);

    return $ttl_lcreqrchk;
}

function totalLcReq($con, $sessionid)
{
    $lcpndreq = lcReqPend($con, $sessionid);
    $lcholdreq = lcReqHold($con, $sessionid);
    //$lcrchkreq = lcReqRchk($con,$sessionid);

    //$lcrqsts = $lcpndreq + $lcholdreq + $lcrchkreq;
    $lcrqsts = $lcpndreq;

    return $lcrqsts;
}

function lcEntryLive($con, $sessionid)
{
    $first_approver  = ['43', '802'];
    $second_approver = ['584', '520'];

    if (in_array($sessionid, $first_approver)) {
        $status = 0;
    } elseif (in_array($sessionid, $second_approver)) {
        $status = 1;
    } else {
        return 0;
    }

    $query = "SELECT id
              FROM fin_lce
              WHERE aprv_status='$status'";

    $result = mysqli_query($con, $query);

    return mysqli_num_rows($result);
}
function lc_assign($con, $sessionid)
{
    $first_approve = array('43', '802'); //samarendra
    $second_approve = array('584', '520'); //prabodh
    $where_pending = '';
    if (in_array($sessionid, $first_approve) || in_array($sessionid, $second_approve)) {
        $where_pending = '';
        if (in_array($sessionid, $first_approve)) {
            $where_pending .= "aprv_status='0'";
        }

        if (in_array($sessionid, $second_approve)) {
            $where_pending .= "aprv_status='1'";
        }

        $pending_list = mysqli_query($con, "SELECT id AS pen38cnt FROM fin_lcasgn WHERE " . $where_pending . " ");
        $resultsp3 = mysqli_num_rows($pending_list);
        if ($resultsp3 == 0) {
            $resultsp3 = 0;
        } else {
            $resultsp3 = $resultsp3;
        }
        return $resultsp3;
    }
}
//-Lc discount start -06-08-2024
function lc_discounting_pending($con, $sessionid)
{
    $menulink_url = 'finance/LC_Processing/lc_discount/lc_discunt_list_apvl.php';
    $menuid = getMenuById($con, $menulink_url); // provide menu id
    $sessionid = $_SESSION['ERP_SESS_ID'];

    $main_id_name        = "id"; //- main table primary id name
    $maintable           = 'fin_lc_discunt'; //- main table name
    $main_tbl_apvlstatus = 'aproval_status'; //- main table approval status 
    $main_tbl_stage      = 'stage_no'; //- main table stage no 
    $sub_prjvar          = 'subprj_id'; //-main table subproject name
    $created_by          = "created_by"; //- main table created by 
    $histrytable         = "fin_lc_discunt_history"; //- history table 
    $history_fornid      = "lc_discunt_id"; //-history table foreign id
    $histry_apvlid       = "approve_by"; //= history table aproval_status by id
    $histry_act_status   = 'status'; //= history table where aproval_status status store
    $stagenocol          = "apvl_stage"; //- history table stage no
    $typefield           = ''; //- If we retrieve any type of data from the table, then we can use it. 
    $typevalue           = '';
    $org_id              = 'org_id'; //- main table orgnisation column name

    $pending_count = gettotal_pendingcount($con, $maintable, $main_tbl_apvlstatus, $main_tbl_stage, $menuid, $sub_prjvar, $created_by, $histrytable, $typefield, $typevalue, $histrytable, $history_fornid, $histry_apvlid, $histry_act_status, $main_id_name, $amntfield, $stagenocol, $org_id);
    if ($pending_count[0] > 0) {
        $pend_cunt = $pending_count[0];
    } else {
        $pend_cunt = 0;
    }
    return $pend_cunt;
}
function lc_discounting_hold($con, $sessionid)
{
    $sessionid = $_SESSION['ERP_SESS_ID'];
    $query1 = "SELECT `id` FROM `fin_lc_discunt` WHERE `status`='1' AND `approved_by`='$sessionid' AND aproval_status='4'";

    $statement1 = mysqli_query($con, $query1);
    $holdcount = mysqli_num_rows($statement1);
    return $holdcount;
}
function lc_discunting($con, $sessionid)
{
    $all_cunt = lc_discounting_pending($con, $sessionid) + lc_discounting_hold($con, $sessionid);
    return $all_cunt;
}
//-----lc discount end
//function totalLcProcessing($con, $adttn, $sessionid, $myhold)
function totalLcProcessing($con, $sessionid)
{
    $lcreqs = totalLcReq($con, $sessionid);
    $lcents = lcEntryLive($con, $sessionid);
    $assign_cnts = lc_assign($con, $sessionid);
    $total_lc_discunting = lc_discunting($con, $sessionid);

    $lcproc = $lcreqs + $lcents + $assign_cnts + $total_lc_discunting;

    return $lcproc;
}

function finRequests($con, $sessionid, $adtn, $pndngassign_status, $recheckid, $adttn, $myhold)
{
    $payreqs = totalPayReq($con, $sessionid);
    $paymentholdreqs = totalholdReq($con, $sessionid);
    $paymentassign = totalassignReq($con, $sessionid);
    // $chqprocs = totalChqProcessing($con,$adtn,$sessionid,$pndngassign_status,$recheckid);
    $lcprocs = totalLcProcessing($con, $sessionid);
    $work_cap_pending = work_cap_pending($con, $sessionid);

    $totalAdjPend = totalAdjPend($con, $sessionid); // Sreedhar panigrahi
    $totalVendInvcnt = totalVendInvcnt($con, $sessionid); //sreedhar panigrahi
    $TransportInvCount = TransportInvCount($con, $sessionid); //sreedhar panigrahi
    $AdjustmentInvCount = AdjustmentInvCount($con, $sessionid); //sreedhar panigrahi
    $creditlimit = creditlimitcount($con, $sessionid); //Sreedhar Panigrahi
    $pfrreport = pfr_Tot_Count($con, $sessionid); // Sreedhar Panigrahi 
    $directDebitPay = directDebitPayCount($con, $sessionid); // Sreedhar Panigrahi 
    $newOperator = newoperatorPending($con, $sessionid); //Sreedhar Panigrahi 
    // $supinvreport = supinvtotalpending($con, $sessionid); // Sreedhar Panigrahi 
    // $shsupSplrInvTot = shsupSplrInvTot($con, $sessionid); // Sreedhar Panigrahi
    $SupInv_ShsupSuplrInvTot = SupInv_ShsupSuplrInvTot($con, $sessionid); // sreedhar panigrahi
    $totRevmapping = TotalRevMapping($con, $sessionid); // sreedhar panigrahi


    $pnd_dn_cnt = pnd_dn_cnt($con, $sessionid);
    $pnd_cn_cnt = pnd_cn_cnt($con, $sessionid);
    $totalsecurity = totalsecurity($con, $sessionid); //gayatri

    $termloan_pending = pendingTermLoan($con, $sessionid); //Amit
    $addoptr_pending = pendingAddOptr($con, $sessionid); // Amit
    $optrrate_pending = pendingOptrRate($con, $sessionid); //Amit
    $limit_sanc_pending = limit_sanc_pending($con, $sessionid); //Added by banita
    $charity = charity($con, $sessionid); //Added by Subhankar
    $fooding = fooding($con, $sessionid); //Added by gayatri
    $bankingapproval = bankingapproval($con, $sessionid);
    $total_payment_release_Count = payment_release_Count($con, $sessionid); //--Realease count
    $total_virtual_crdit_Count = virtual_credit_mapping($con, $sessionid); //--Virtual credit mapping
    $totalGroupCount = TotalGroupCount($con, $sessionid);
    $Bnk_excel_upload_pending = Bnk_excel_upload_pending($con, $sessionid);
    $RXIL = totalrxildtls($con, $sessionid);
    $totalpmntreassgn = totalpmntreassgn($con, $sessionid);
    $ledgerlinking = ledgerlinkingcount($con, $sessionid);//- Ledger Linking
    $Alltotal_siglBnkUpload = Alltotal_siglBnkUpload($con, $sessionid);//- Single Bank Upload
    $stmt_withoutchng   = stmt_withoutchange_colunt($con, $sessionid);
    $stmt_withchng      = stmt_withchange_colunt($con, $sessionid);
    $gstTotal      = Alltotal_gstInputOutput($con, $sessionid);
    
    //Added by Shiva---------------
    $credit_mapping_statement = credit_mapping_statement($con, $sessionid);
    $Statementmapping = Statementmapping($con, $sessionid);
    
    
    $allfinaprvls = $gstTotal + $directDebitPay + $totRevmapping + $SupInv_ShsupSuplrInvTot + $AdjustmentInvCount + $totalVendInvcnt + $TransportInvCount + $payreqs + $work_cap_pending + $totalAdjPend + $totalVendInvPend + $totalVendInvRechkReq + $pnd_dn_cnt + $pnd_cn_cnt + $termloan_pending + $addoptr_pending + $optrrate_pending + $limit_sanc_pending + $totalsecurity + $paymentholdreqs + $paymentassign + $charity + $fooding  + $pfrreport + $creditlimit + $bankingapproval + $totalGroupCount + $newOperator + $Bnk_excel_upload_pending + $RXIL + $totalpmntreassgn + $lcprocs + $ledgerlinking + $Alltotal_siglBnkUpload + $stmt_withoutchng + $stmt_withchng + $total_payment_release_Count + $total_virtual_crdit_Count + $credit_mapping_statement + $Statementmapping;

    return $allfinaprvls;
}

//---------- gst input output  approval start---------
function GstInputOutput_Pending($con, $sessionid){
    $url               = "finance/gst_input/all_gst_inout_list.php?lo_type=pending";
    $menuid            = getMenuById($con, $url);
    $table             = 'fin_gst_inout';  //- main table name
    $tblid             = 'id'; //- main table id Column
    $field             = 'gst_appr_status'; //- main table approval status 
    $field2            = 'gst_stage_no'; //- main table stage no 
    $crt_empid         = "created_by"; //- main table created by 
    $historytable      = "fin_gst_inout_approval"; //- history table 
    $dtlsrefidcol      = "gst_inout_id"; //- history table parent id
    $dtlsapprovercol   = "act_prsn"; //- history table approval id
    $dtlsstatuscol     = "appr_status"; //- history table aproval status
    $stageColNmHistory = "stage_no"; //- history table stage no
    $typefield         = ''; //- If we retrieve any type of data from the table, then we can use it. 
    $typevalue         = '';
    $amntfield         = '';
    $sub_prjvar        = 'subproject_id';
    $orgnid_nm         = 'org_id';
    $group_id_nm       = "group_id"; 
    
    $pending_count = gettotal_pendingcount($con, $table,$field,$field2,$menuid,$sub_prjvar,$crt_empid,$historytable, $typefield, $typevalue, $historytable, $dtlsrefidcol, $dtlsapprovercol,$dtlsstatuscol,$tblid,$amntfield,$stageColNmHistory,$orgnid_nm, $group_id_nm);
    
    if ($pending_count[0] > 0) {
        $pend_cunt = $pending_count[0];
    } else {
        $pend_cunt = 0;
    }
    return $pend_cunt;
}
//--single bank Hold
function GstInputOutput_Hold($con, $sessionid)
{
    $sessionid = $_SESSION['ERP_SESS_ID'];
    $hold = mysqli_query($con, "SELECT x.* FROM fin_gst_inout x WHERE x.gst_appr_status = '4' AND  x.gst_approve_by='$sessionid'  ORDER BY x.`id` DESC");
    $tot_hold = mysqli_num_rows($hold);
    return $tot_hold;
}

function totalGstInputOutput_apvl($con, $sessionid)
{
    $GstInputOutputPending = GstInputOutput_Pending($con, $sessionid);
    $GstInputOutputHold    = GstInputOutput_Hold($con, $sessionid);

    $totalGstInputOut =  $GstInputOutputPending + $GstInputOutputHold;

    return $totalGstInputOut;
}

//---------- gstin/out approval end---------

function GstManualAssignmnet_Pending($con, $sessionid){
    $sessionid         = $_SESSION['ERP_SESS_ID'];
    
    $url               = "finance/gst_assignment/all_gstmanual_list.php?lo_type=pending";
    $menuid            = getMenuById($con, $url);
    $table             = 'fin_manual_erpgst'; //- main table name
    $tblid             = 'id'; //- main table id Column
    $field             = 'manual_gst_appr_status'; //- main table approval status 
    $field2            = 'manual_gst_stageno'; //- main table stage no 
    $crt_empid         = "created_by"; //- main table created by 
    $historytable      = "fin_manual_erpgst_histry"; //- history table 
    $dtlsrefidcol      = "gst_manual_id"; //- history table parent id
    $dtlsapprovercol   = "act_prsn"; //- history table approval id
    $dtlsstatuscol     = "appr_status"; //- history table aproval status
    $stageColNmHistory = "stage_no"; //- history table stage no
    $typefield         = ''; //- If we retrieve any type of data from the table, then we can use it. 
    $typevalue         = '';
    $amntfield         = '';
    $sub_prjvar        = 'subproject_id';
    $orgnid_nm         = 'org_id';
    $group_id_nm       = "group_id";

    $pending_count = gettotal_pendingcount($con, $table,$field,$field2,$menuid,$sub_prjvar,$crt_empid,$historytable, $typefield, $typevalue, $historytable, $dtlsrefidcol, $dtlsapprovercol,$dtlsstatuscol,$tblid,$amntfield,$stageColNmHistory,$orgnid_nm ,$group_id_nm);

    if ($pending_count[0] > 0) {
        $pcount = $pending_count[0];
    } else {
        $pcount = 0;
    }
}
//--manual matching gst Hold
function GstManualAssignmnet_Hold($con, $sessionid)
{
    $sessionid = $_SESSION['ERP_SESS_ID'];
    $hold = mysqli_query($con, "SELECT x.manual_gst_appr_status FROM fin_manual_erpgst x WHERE x.manual_gst_appr_status = '4' AND  x.manual_gst_approveby='$sessionid'  ORDER BY x.`id` DESC");
    $tot_hold = mysqli_num_rows($hold);
    return $tot_hold;
}

function totalGstManualAssignmnet($con, $sessionid)
{
    $GstManualAssignmnetPending = GstManualAssignmnet_Pending($con, $sessionid);
    $GstManualAssignmnetHold    = GstManualAssignmnet_Hold($con, $sessionid);

    $totalGstManualAssignmnet =  $GstManualAssignmnetPending + $GstManualAssignmnetHold;

    return $totalGstManualAssignmnet;
}
//---------- manual matching gst end---------

function Alltotal_gstInputOutput($con, $sessionid)
{
    $totalGstInputOutput_apvl = totalGstInputOutput_apvl($con, $sessionid);
    $totalGstManualAssignmnet = totalGstManualAssignmnet($con, $sessionid);

    $totalmanualassignment =  $totalGstInputOutput_apvl + $totalGstManualAssignmnet;

    return $totalmanualassignment;
}


//--Ledger Linking
function ledgerlinkingcount($con, $sessionid)
{
    $table             = 'fin_ledger_linking';
    $field             = 'status';
    $field2            = 'stage';
    $url               = "finance/Ledger_Linking/ledger_linking_approval.php";
    $menuid            =  getMenuById($con, $url);
    $sub_prjvar        = 'subprj_id';
    $crt_empid         = 'created_by';
    $historytable      = 'fin_ledger_linking_history';
    $typefield         = '';
    $typevalue         = '';
    $dtlstable         =  $historytable;
    $dtlsrefidcol      = 'parent_id';
    $dtlsapprovercol   = 'approve_by';
    $dtlsstatuscol     = 'status';
    $tblid             = 'id';
    $amntfield         = '';
    $stageColNmHistory = 'stage';
    $org               = 'org_id';

    // $pending = gettotal_pendingcount($con, $table, $field, $field2, $menuid, $sub_prjvar, $crt_empid, $historytable, $typefield, $typevalue, $dtlstable, $dtlsrefidcol, $dtlsapprovercol, $dtlsstatuscol, $tblid, $amntfield, $stageColNmHistory, $org);
    // $pendingcount = $pending[0];
    return 0;
}
function stmt_withoutchange_colunt($con, $sessionid)
{
    $table             = 'fin_coll_stmt_map'; //main table name
    $field             = 'apv_status'; //main table status name
    $field2            = 'stage'; //main stage number name
    $url               =  "finance/bank_payment/collection/pending_statement.php"; //menu url
    $menuid            =  getMenuById($con, $url); //menu id
    $sub_prjvar        = 'subprj_id'; //sub project
    $crt_empid         = 'created_by'; //created by
    $historytable      = 'fin_coll_stmt_map_hstry'; //history table
    $typefield         = 'type';
    $typevalue         = '0';
    $dtlstable         = $historytable; // history table name
    $dtlsrefidcol      = 'parent_id'; // history table parent id
    $dtlsapprovercol   = 'approve_by'; //approver id column name
    $dtlsstatuscol     = 'hstry_status'; // status column name from history table
    $tblid             = 'id'; // primary key name of main table
    $amntfield         = 'amount'; //amount column name in main table
    $stageColNmHistory = 'hstry_stage'; //history table stage column name
    $org               = 'org_id'; //organissation
    $group_id_name     = 'group_id'; //group id column name in history table

    $pending_wthoutchng      = gettotal_pendingcount($con, $table, $field, $field2, $menuid, $sub_prjvar, $crt_empid, $historytable, $typefield, $typevalue, $dtlstable, $dtlsrefidcol, $dtlsapprovercol, $dtlsstatuscol, $tblid, $amntfield, $stageColNmHistory, $org, $group_id_name);
    $pendingcount_wthoutchng = $pending_wthoutchng[0];
    return $pendingcount_wthoutchng;
}

function stmt_withchange_colunt($con, $sessionid)
{
    $table             = 'fin_coll_stmt_map'; //main table name
    $field             = 'apv_status'; //main table status name
    $field2            = 'stage'; //main stage number name
    $url               =  "finance/bank_payment/collection/my_statement.php"; //menu url
    $menuid            =  getMenuById($con, $url); //menu id
    $sub_prjvar        = 'subprj_id'; //sub project
    $crt_empid         = 'created_by'; //created by
    $historytable      = 'fin_coll_stmt_map_hstry'; //history table
    $typefield         = 'type';
    $typevalue         = '1';
    $dtlstable         = $historytable; // history table name
    $dtlsrefidcol      = 'parent_id'; // history table parent id
    $dtlsapprovercol   = 'approve_by'; //approver id column name
    $dtlsstatuscol     = 'hstry_status'; // status column name from history table
    $tblid             = 'id'; // primary key name of main table
    $amntfield         = 'amount'; //amount column name in main table
    $stageColNmHistory = 'hstry_stage'; //history table stage column name
    $org               = 'org_id'; //organissation
    $group_id_name     = 'group_id'; //group id column name in history table

    $pending_wthchng      = gettotal_pendingcount($con, $table, $field, $field2, $menuid, $sub_prjvar, $crt_empid, $historytable, $typefield, $typevalue, $dtlstable, $dtlsrefidcol, $dtlsapprovercol, $dtlsstatuscol, $tblid, $amntfield, $stageColNmHistory, $org, $group_id_name);
    $pendingcount_wthchng = $pending_wthchng[0];
    return $pendingcount_wthchng;
}
//Sreedhar Code 
function directDebitPayCount($con, $sessionid)
{
    $url = "finance/DirectPayment/directPaylist.php";
    $menuid = getMenuById($con, $url);
    $table = 'fin_direct_payments';  // main table
    $field = 'status'; // main table approval status filed name
    $field2 = 'stageNo'; // main table curent approval status filed name
    $crt_empid = 'createdBy';  // creator employee id   // not necessarily
    $historytable = 'fin_direct_payments_his';  // history table name 
    $typefield = '';
    $typevalue = '';
    $sub_prjvar = 'sprjId';
    $dtlsrefidcol = "directPayid";
    $dtlsstatuscol = "status";
    $dtlsapprovercol = "createdBy";
    $tblid = 'id';
    $amntfield = "reqAmount";
    $stageColNmHistory = "stageNo";
    $orgColmnNme        = "orgId";
    // $ld = gettotal_pendingcount($con, $table, $field, $field2, $menuid, $sub_prjvar, $crt_empid, $historytable, $typefield, $typevalue, $historytable, $dtlsrefidcol, $dtlsapprovercol, $dtlsstatuscol, $tblid, $amntfield, $stageColNmHistory, $orgColmnNme);
    // return $ld[0];
    return 0;
}
function creditlimitcount($con, $sessionid)
{ //Sreedhar Panigrahi
    $jobcrlimitpendcount = jobcrlimitpendcount($con, $sessionid);
    $projCrLim = projCrLimPending($con, $sessionid);
    $suplrCrLimt = suplrCrLimtPendCunt($con, $sessionid);
    $emplyCrLimt = emplyCrLimtPendCunt($con, $sessionid);
    $emplyCrLimtOverall = emplyCrLimtOverallPendCunt($con, $sessionid);
    $vndrCrLimtOverall      = vndrCrLimtOverallPendCunt($con, $sessionid);
    $Trnsport_CrLimit = trnsportCrLimtPendCount($con, $sessionid);
    $overallcrlimitpendcount = 0;
    $tottal = $projCrLim + $jobcrlimitpendcount + $overallcrlimitpendcount + $suplrCrLimt + $emplyCrLimt + $emplyCrLimtOverall + $vndrCrLimtOverall + $Trnsport_CrLimit;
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
function totalTransInvPend($con, $sessionid)
{
    $url = "finance/TransportAll/TransportApvList.php";
    $menuid = getMenuById($con, $url);

    $pendingcaount = gettotal_pendingcount($con, 'transport_entry', 'status', 'stageNo', $menuid, 'subproj', 'empcode', 'transport_actn_history', '', '', 'transport_actn_history', 'trns_id', 'created_by', 'status', 'id', 'inv_tot_Amt', 'stageNo');
    $pendingcaount = $pendingcaount[0];
    return $pendingcaount;
}
function totalTransHold($con, $sessionid)
{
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
function totalAdjInvPend($con, $sessionid)
{

    $url = "finance/AdjustmentAll/adjustmentEntList.php";
    $menuid = getMenuById($con, $url);

    $pendingcaount = gettotal_pendingcount($con, 'adjustment_entry', 'status', 'stageNo', $menuid, '', 'empcode', 'adjustment_actn_history', '', '', 'adjustment_actn_history', 'adj_id', 'CreatedBy', 'status', 'id', 'InvAmount', 'stageNo');

    return  $pendingcaount[0];
}
function totalAdjHold($con, $sessionid)
{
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

    $ld = gettotal_pendingcount($con, 'pfr', 'apv_status', 'current_aprvl_stage', $menuid, '', 'res_person', 'pfr_history', '', '', 'pfr_history', 'pfr_id', 'created_by', 'act_status', 'id', 'total_amnt');
    return $ld[0];
}

function SupInv_ShsupSuplrInvTot($con, $sessionid)
{
    $supinvtotalpending = supinvtotalpending($con, $sessionid);
    $shsupSplrInvTot = shsupSplrInvTot($con, $sessionid);

    return ($supinvtotalpending + $shsupSplrInvTot);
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
function shsupSplrInvTot($con, $sessionid)
{
    $shortPending = shsupSplrInvPending($con, $sessionid);
    $shortHold = shsupSplrInvHold($con, $sessionid);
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
function shsupSplrInvHold($con, $sessionid)
{
    $sqlquery = mysqli_query($con, "SELECT COUNT(x.id) as count FROM fin_inv_proc_supplier_SHMRN x INNER JOIN fin_inv_proc_supplier_history_shmrn y ON (x.id = y.shmrn_inv_id) where y.created_by = '$sessionid' AND x.status = '4' AND y.status ='4' ");
    $row = mysqli_fetch_assoc($sqlquery);
    $counthld = $row['count'];
    return $counthld;
}

function TotalRevMapping($con, $sessionid)
{
    return (revMapping($con, $sessionid) + NotReqrevMapping($con, $sessionid));
}

function revMapping($con, $sessionid)
{
    $shortPending = revMappingPen($con, $sessionid);
    $shortHold = revMappingHld($con, $sessionid);
    return ($shortPending + $shortHold);
}

function NotReqrevMapping($con, $sessionid)
{
    $shortPending = NotReqrevMappingPen($con, $sessionid);
    $shortHold = NotReqrevMappingHld($con, $sessionid);
    return ($shortPending + $shortHold);
}

function NotReqrevMappingPen($con, $sessionid)
{
    $url = "finance/reverseMaping/reverse_mapNotRqFormApvlList.php";
    $menuid = getMenuById($con, $url);
    $table = 'fin_reversMappingsp';  // main table
    $field = 'status'; // main table approval status filed name
    $field2 = 'stageNo'; // main table curent approval status filed name
    $crt_empid = 'createdBy';  // creator employee id   // not necessarily
    $historytable = 'fin_reversMappingsp_history';  // history table name 
    $typefield = 'isRequired';
    $typevalue = '0';
    $sub_prjvar = 'subprj_id';
    $dtlsrefidcol = "revmapId";
    $dtlsstatuscol = "status";
    $dtlsapprovercol = "CreatedBy";
    $tblid = 'id';
    $amntfield = "payreq_amt";
    $stageColNmHistory = "stageNo";
    $ld = gettotal_pendingcount($con, $table, $field, $field2, $menuid, $sub_prjvar, $crt_empid, $historytable, $typefield, $typevalue, $historytable, $dtlsrefidcol, $dtlsapprovercol, $dtlsstatuscol, $tblid, $amntfield, $stageColNmHistory);
    return $ld[0];
}

function revMappingPen($con, $sessionid)
{
    $url = "finance/reverseMaping/OthpayReversemapList.php";
    $menuid = getMenuById($con, $url);
    $table = 'fin_reversMappingsp';  // main table
    $field = 'status'; // main table approval status filed name
    $field2 = 'stageNo'; // main table curent approval status filed name
    $crt_empid = 'createdBy';  // creator employee id   // not necessarily
    $historytable = 'fin_reversMappingsp_history';  // history table name 
    $typefield = 'isRequired';
    $typevalue = '1';
    $sub_prjvar = 'subprj_id';
    $dtlsrefidcol = "revmapId";
    $dtlsstatuscol = "status";
    $dtlsapprovercol = "CreatedBy";
    $tblid = 'id';
    $amntfield = "payreq_amt";
    $stageColNmHistory = "stageNo";
    $ld = gettotal_pendingcount($con, $table, $field, $field2, $menuid, $sub_prjvar, $crt_empid, $historytable, $typefield, $typevalue, $historytable, $dtlsrefidcol, $dtlsapprovercol, $dtlsstatuscol, $tblid, $amntfield, $stageColNmHistory);
    return $ld[0];
}
function revMappingHld($con, $sessionid)
{

    $sqlquery = mysqli_query($con, "SELECT COUNT(x.id) as count FROM fin_reversMappingsp x INNER JOIN fin_reversMappingsp_history y ON (x.id = y.revmapId) WHERE x.status ='4' AND x.isRequired = '1' AND y.status='4' AND y.CreatedBy ='$sessionid' ");
    $row = mysqli_fetch_assoc($sqlquery);
    $counthld = $row['count'];
    return $counthld;
}
function NotReqrevMappingHld($con, $sessionid)
{

    $sql = "SELECT COUNT(x.id) AS cnt  FROM fin_reversMappingsp x  INNER JOIN fin_reversMappingsp_history y ON x.id = y.revmapId  WHERE x.status = '4' AND x.isRequired = '0' AND y.status = '4' AND y.CreatedBy = '$sessionid'";
    $result = mysqli_query($con, $sql);
    if ($result && $row = mysqli_fetch_assoc($result)) {
        return $row['cnt'];
    }
}


function newoperatorPending($con, $sessionid)
{ // Sreedhar code for New operator pending count
    $sql1 = '';
    // if ($sessionid == 74) {
    //     $sql1 = "SELECT count(approvalstatus) as totpending FROM prj_optr_master WHERE approvalstatus='1' AND status='1'";
    // } else if ($sessionid == 615) {
    //     $sql1 = "SELECT count(approvalstatus) as totpending FROM prj_optr_master WHERE approvalstatus='0' AND holdstatus='0' AND status='1'";
    // }
    // $result1 = mysqli_query($con, $sql1);
    // $arrpendingdata = mysqli_fetch_object($result1);
    // $pending = $arrpendingdata->totpending;
    // if ($pending > 0) {
    //     return $pending;
    // } else {
    //     return 0; 
        
    // }
    return 0;
}
function projCrLimPending($con, $sessionid)
{
    $pending = CrlimitSubprj($con, $sessionid);

    $Holdck_list = mysqli_query($con, "SELECT COUNT(a.id) AS hold FROM project_cr_limit a LEFT JOIN project_cr_limit_history b ON (a.id =b.ref_id) WHERE a. status = '4' AND b.approve_by ='$sessionid' AND b.status ='4'  ");
    $resultspf = mysqli_fetch_object($Holdck_list);
    $Holdist = $resultspf->hold;

    $totalcount = $pending + $Holdist;
    return $totalcount;
}
function CrlimitSubprj($con, $sessionid)
{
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
    $menulink_url = 'finance/Supplier_CreditLimit/suplr_overall_apvrlist.php';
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
    $amntfield = 'suplr_amount';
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
// transporter Credit limit start
function trnsportCrLimt_pending($con)
{
    
    $url               = "finance/CreditLimit/TransportCrL/TransportCrList.php?page_type=pending";
    $menuid            = getMenuById($con, $url);
    $table             = 'fin_transport_credit_lmt'; //- main table name
    $tblid             = 'id'; //- main table id Column
    $field             = 'approve_status'; //- main table approval status 
    $field2            = 'stage_no'; //- main table stage no 
    $crt_empid         = "created_by"; //- main table created by 
    $historytable      = "fin_transport_credit_lmt_histry"; //- history table 
    $dtlsrefidcol      = "trnsprt_crdt_lmt_id"; //- history table parent id
    $dtlsapprovercol   = "approve_by"; //- history table approval id
    $dtlsstatuscol     = "aprv_status"; //- history table aproval status
    $stageColNmHistory = "stage_no"; //- history table stage no
    $typefield         = ''; //- If we retrieve any type of data from the table, then we can use it. 
    $typevalue         = '';
    $amntfield         = 'trnsprt_crdt_lmt_amnt';
    $sub_prjvar        = 'sub_prj_id';
    $orgnid_nm         = 'org_id';
    $group_id          = "group_id";
    
    $pending_count = gettotal_pendingcount($con, $table,$field,$field2,$menuid,$sub_prjvar,$crt_empid,$historytable, $typefield, $typevalue, $historytable, $dtlsrefidcol, $dtlsapprovercol,$dtlsstatuscol,$tblid,$amntfield,$stageColNmHistory,$orgnid_nm,$group_id);
    
    if ($pending_count[0] > 0) {
        $pend_cunt = $pending_count[0];
    } else {
        $pend_cunt = 0;
    }
    return $pend_cunt;
}

function trnsportCrLimt_hold($con)
{
    $sessionid = $_SESSION['ERP_SESS_ID'];
    $query1 = "SELECT x.approve_status FROM fin_transport_credit_lmt x WHERE x.approve_status = '4' AND  x.final_approved_by='$sessionid'  ORDER BY x.`id` DESC";

    $statement1 = mysqli_query($con, $query1);
    $holdcount = mysqli_num_rows($statement1);
    return $holdcount;
}
function trnsportCrLimt_recheck($con)
{
    $sessionid = $_SESSION['ERP_SESS_ID'];
    $query1 = "SELECT x.approve_status FROM fin_transport_credit_lmt x WHERE x.approve_status = '3' AND  x.created_by='$sessionid'  ORDER BY x.`id` DESC";

    $statement1 = mysqli_query($con, $query1);
    $rechcekcount = mysqli_num_rows($statement1);
    return $rechcekcount;
}
function trnsportCrLimtPendCount($con,$sessionid)
{
    $all_count = trnsportCrLimt_pending($con) + trnsportCrLimt_hold($con) + trnsportCrLimt_recheck($con);
    return $all_count;
}
// transort credit limit end
function emplyCrLimtPendCunt($con, $sessionid)
{

    $table             = 'prj_credit_lmt_empl';
    $field             = 'apv_status';
    $field2            = 'stage_no';
    $url               = "finance/CreditLimit/EmployeeCrL/employeecrlist.php";
    $menuid            =  getMenuById($con, $url);
    $sub_prjvar        = '';
    $crt_empid         = 'created_by';
    $historytable      = 'prj_credit_lmt_empl_approve';
    $typefield         = 'type';
    $typevalue         = '0';
    $dtlsrefidcol      = 'prjm_id';
    $dtlsapprovercol   = 'approve_by';
    $dtlsstatuscol     = 'status';
    $tblid             = 'id';
    $amntfield         = 'crdt_amt_spcl';
    $stageColNmHistory = 'stage_no';
    $org               = '';

    $pending = gettotal_pendingcount($con, $table, $field, $field2, $menuid, $sub_prjvar, $crt_empid, $historytable, $typefield, $typevalue, $historytable, $dtlsrefidcol, $dtlsapprovercol, $dtlsstatuscol, $tblid, $amntfield, $stageColNmHistory, $org);
    $pendingcount = $pending[0];
    return $pendingcount;
}

function emplyCrLimtOverallPendCunt($con, $sessionid)
{
    $table             = 'prj_credit_lmt_empl';
    $field             = 'apv_status';
    $field2            = 'stage_no';
    $url               = "finance/CreditLimit/EmployeeCrL/employeecrlist.php";
    $menuid            =  getMenuById($con, $url);
    $sub_prjvar        = '';
    $crt_empid         = 'created_by';
    $historytable      = 'prj_credit_lmt_empl_approve';
    $typefield         = 'type';
    $typevalue         = '1';
    $dtlsrefidcol      = 'prjm_id';
    $dtlsapprovercol   = 'approve_by';
    $dtlsstatuscol     = 'status';
    $tblid             = 'id';
    $amntfield         = 'crdt_amt_spcl';
    $stageColNmHistory = 'stage_no';
    $org               = '';

    $pending = gettotal_pendingcount($con, $table, $field, $field2, $menuid, $sub_prjvar, $crt_empid, $historytable, $typefield, $typevalue, $historytable, $dtlsrefidcol, $dtlsapprovercol, $dtlsstatuscol, $tblid, $amntfield, $stageColNmHistory, $org);
    $pendingcount = $pending[0];
    return $pendingcount;
}

function vndrCrLimtOverallPendCunt($con, $sessionid)
{
    $table             = 'prj_credit_lmt_vndr';
    $field             = 'status';
    $field2            = 'stage';
    $url               = "finance/CreditLimit/VendorCrl/vw_my_credit_limit_req_overall.php";
    $menuid            =  getMenuById($con, $url);
    $sub_prjvar        = '';
    $crt_empid         = 'created_by';
    $historytable      = 'prj_credit_lmt_vndr_approve';
    $typefield         = 'credit_type';
    $typevalue         = 'Overalllimt';
    $dtlstable         =  $historytable;
    $dtlsrefidcol      = 'prjm_id';
    $dtlsapprovercol   = 'approve_by';
    $dtlsstatuscol     = 'status';
    $tblid             = 'id';
    $amntfield         = 'vendor_amount';
    $stageColNmHistory = 'stage';
    $org               = '';

    $pending = gettotal_pendingcount($con, $table, $field, $field2, $menuid, $sub_prjvar, $crt_empid, $historytable, $typefield, $typevalue, $dtlstable, $dtlsrefidcol, $dtlsapprovercol, $dtlsstatuscol, $tblid, $amntfield, $stageColNmHistory, $org);
    $pendingcount = $pending[0];
    return $pendingcount;
}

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
    if(!$expqry){
        return 0;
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
    if(!$expqry){
        return 0;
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
function ttlpendbnkacc($con, $sessionid)
{
    $sessionid = $_SESSION['ERP_SESS_ID'];

    $url = "master_fin/managebank_details/mngbankaccount.php";
    $menuid = getMenuById($con, $url);

    $result1 = mysqli_query($con, "SELECT x.*, y.lname, z.organisation, m.fullname,b.bankname FROM fin_bank x LEFT JOIN fin_location y ON x.location = y.id LEFT JOIN prj_organisation z ON x.orgname = z.id LEFT JOIN mstr_emp m ON x.created_by = m.id LEFT JOIN fin_bankname b ON x.nickname = b.id WHERE (x.status = '2' OR x.status = '0')");
    $i = 1;
    $pcount = 0;
    while ($fetch = mysqli_fetch_object($result1)) {
        $stat = $fetch->status;
        $stage_no = $fetch->stage_no;
        $projectid = '';
        $subprjectid = '';
        $requestamt = '';

        $empid = $fetch->created_by;
        $deptid = getdeptid($con, $empid);
        $employeeid = getapprover($con, $menuid, $stage_no, $stat, $projectid, $subprjectid, $deptid, $requestamt, $empid);
        //$approver_array[] = $employeeid;
        $approver_values = explode(',', $employeeid);
        if (in_array($sessionid, $approver_values)) {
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
    $orgnist = "orgnist";
    $group_id = "group_id";

    $pending_count = gettotal_pendingcount($con, $maintable, $status, $stage, $menuid, $subprjid, $created_by, $histrytable, '', '', $dtlstable, $dtlsrefidcol, $dtlsapprovercol, $dtlsstatuscol, $tblid, $amntfield, $stageColNmHistory, $orgnist, $group_id);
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
    $crt_empid      = 'ent_status_by';
    $historytable   = 'rent_details_approval_history';
    //$ld             = gettotal_pendingcount($con, $table, $field, $field2, $menuid, 'sp_id', $crt_empid, $historytable, $typefield = "", $typevalue = "", $historytable, "parent_id", "created_by", "approve_status", "id", "rent_rate",'stage_no', 'org_id', $group_id_nm = '');
    $ld = 0;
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
function cntPendExp($con, $sessionid)
{
    $sid = $sessionid;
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
    } else if ($sid == "740") {
        $expcnt = 0;
        $expresult = mysqli_query($con, "SELECT x.`id`, z.id AS zid, z.emp_type, z.prj_co, z.dept_head,y.jrnl_id,y.action,y.aprvl_id,y.aprvl_stg, y.id AS yid FROM exp_journal_entry x , mstr_emp_type z , exp_journal_approval_new y WHERE x.organisation='5' AND x.employee_name=z.emp_id AND x.finl_aprvl='0' AND x.status='1' AND z.status='1' AND x.id= y.jrnl_id AND y.id=(SELECT MAX(id) FROM exp_journal_approval_new WHERE jrnl_id=x.id) AND (( y.aprvl_stg='0' AND z.emp_type='0' AND z.prj_co=$sid) OR ( y.aprvl_stg='1' AND z.emp_type='0' AND z.dept_head=$sid) OR (y.aprvl_stg='0' AND z.emp_type='1' AND z.dept_head=$sid) OR (y.aprvl_stg='1' AND z.emp_type='1' AND z.dept_head=$sid) OR ( y.aprvl_stg='2' AND $sid='740'))");
        $expcnt = mysqli_num_rows($expresult);
        $cnt = 0;
        $cmm_emp = array('740');
        if (in_array($sid, $cmm_emp)) {
            $adtn = " OR (y.depthd_status='1' AND y.comm_emp_status='0') ";
        }
        $jexpqry = mysqli_query($con, "SELECT x.`id` FROM exp_journal_entry x ,exp_journal_approval y , mstr_emp_type z WHERE x.organisation='5' AND  x.employee_name=z.emp_id AND x.finl_aprvl='0' AND x.status='1' AND z.status='1' AND x.id= y.journal_id AND ( ( y.pro_co_status='0' AND $sid=z.prj_co AND z.emp_type='0') or ( y.depthd_status='0' AND y.pro_co_status='1' AND $sid=z.dept_head AND z.emp_type='0' ) or ( y.depthd_status='0' AND $sid=z.dept_head AND z.emp_type='1') " . $adtn . ") ORDER BY x.id desc");
        $cnt = mysqli_num_rows($jexpqry);
        $tot = $cnt + $expcnt;
        return $tot;
    } else {
        $expcnt = 0;
        $expresult = mysqli_query($con, "SELECT x.`id`, z.id AS zid, z.emp_type, z.prj_co, z.dept_head,y.jrnl_id,y.action,y.aprvl_id,y.aprvl_stg, y.id AS yid FROM exp_journal_entry x , mstr_emp_type z , exp_journal_approval_new y WHERE x.employee_name=z.emp_id AND x.finl_aprvl='0' AND x.status='1' AND z.status='1' AND x.id= y.jrnl_id AND y.id=(SELECT MAX(id) FROM exp_journal_approval_new WHERE jrnl_id=x.id) AND (( y.aprvl_stg='0' AND z.emp_type='0' AND z.prj_co=$sid) OR ( y.aprvl_stg='1' AND z.emp_type='0' AND z.dept_head=$sid) OR (y.aprvl_stg='0' AND z.emp_type='1' AND z.dept_head=$sid) OR (y.aprvl_stg='1' AND z.emp_type='1' AND z.dept_head=$sid) OR ( x.organisation!='5' AND  y.aprvl_stg='2' AND $sid='536'))");
        $expcnt = mysqli_num_rows($expresult);
        $cnt = 0;
        $cmm_emp = array('536');
        if (in_array($sid, $cmm_emp)) {
            $adtn = " OR ( x.organisation!='5' AND y.depthd_status='1' AND y.comm_emp_status='0') ";
        }
        $jexpqry = mysqli_query($con, "SELECT x.`id` FROM exp_journal_entry x ,exp_journal_approval y , mstr_emp_type z WHERE x.employee_name=z.emp_id AND x.finl_aprvl='0' AND x.status='1' AND z.status='1' AND x.id= y.journal_id AND ( ( y.pro_co_status='0' AND $sid=z.prj_co AND z.emp_type='0') or ( y.depthd_status='0' AND y.pro_co_status='1' AND $sid=z.dept_head AND z.emp_type='0' ) or ( y.depthd_status='0' AND $sid=z.dept_head AND z.emp_type='1') " . $adtn . ") ORDER BY x.id desc");
        $cnt = mysqli_num_rows($jexpqry);
        $tot = $cnt + $expcnt;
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

    $i = 1;
    $pcount = 0;
    while ($fetch = mysqli_fetch_object($result1)) {
        $stat = $fetch->is_approve_show;
        $stage_no = $fetch->stg_count_progrs;
        $projectid = $fetch->project_id;
        $subprjectid = $fetch->sub_project_id;
        $requestamt = $fetch->total_amount;

        $empid = $fetch->created_by;
        $deptid = getdeptid($con, $empid);
        $histry_dtls = 'exp_pyrq_aprvl_rcrd';
        $refcol_nm = 'exp_pyrq_id';
        $rec_id = $fetch->id;
        $stscolmn = 'approve_status';
        $hstg_nm = 'aprvl_stg';
        $dtlsapprovercol = 'aprvl_stg';
        $orgn_id = $fetch->prj_org_id;
        $group_id_nm = 'group_id';
        $tblid = 'id';
        $where = "$refcol_nm = '$rec_id' ORDER BY `$tblid` DESC LIMIT 1";
        $group_id = getDbResult($con,$group_id_nm , $histry_dtls, $where);
        
        $employeeid = getapprover($con, $menuid, $stage_no, $stat, $projectid, $subprjectid, $deptid, $requestamt, $empid,$histry_dtls,$refcol_nm,$rec_id,$stscolmn,$hstg_nm,$dtlsapprovercol,$orgn_id,$group_id_nm,$group_id );
        //$approver_array[] = $employeeid;
        $approver_values = explode(',', $employeeid);
        if (in_array($sessionid, $approver_values)) {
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

    $i = 1;
    $pcount = 0;
    while ($fetch = mysqli_fetch_object($result1)) {
        $stat = $fetch->is_approve_show;
        $stage_no = $fetch->stg_count_progrs;
        $projectid = $fetch->project_id;
        $subprjectid = $fetch->sub_project_id;
        $requestamt = $fetch->total_amount;

        $empid = $fetch->created_by;
        $deptid = getdeptid($con, $empid);
        $employeeid = getapprover($con, $menuid, $stage_no, $stat, $projectid, $subprjectid, $deptid, $requestamt, $empid);
        //$approver_array[] = $employeeid;
        $approver_values = explode(',', $employeeid);
        if (in_array($sessionid, $approver_values)) {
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

//---------- Bill Print (EI and PI) start---------
// -pending
function bill_printEI_PI_pend($con, $sessionid)
{
    $menulink_url = 'collection/mng_bilPrint_EiPi/bilPrint_eipiApr_list.php';
    $menuid       = getMenuById($con, $menulink_url); // provide menu id
    $sessionid = $_SESSION['ERP_SESS_ID'];
    //---pending count 
    $main_id_name        = "id"; //- main table primary id name
    $maintable           = 'prj_billprint'; //- main table name
    $main_tbl_apvlstatus = 'dynamic_aproval_stat'; //- main table approval status 
    $main_tbl_stage      = 'stage_no'; //- main table stage no 
    $sub_prjvar          = 'sp_id'; //-main table subproject name
    $created_by          = "prprd_by_id"; //- main table created by 
    $amntfield           = "";  //-amount column in maintable 
    $histrytable         = "coll_billprint_aprv"; //- history table 
    $history_fornid      = "bilprnt_id"; //-history table foreign id
    $histry_apvlid       = "aprvr_id"; //= history table approved by id
    $histry_act_status   = 'aprvr_stg'; //= history table where aproval_status status store
    $stagenocol          = "history_stage_no"; //- history table stage no
    $typefield           = 'pi_type'; //- If we retrieve any type of data from the table, then we can use it. 
    $typevalue           = '0';
    $orgId               = 'orgn'; //- main table orgnisation column name
    $group_id_nm         = '';

    $pending_count = gettotal_pendingcount($con, $maintable, $main_tbl_apvlstatus, $main_tbl_stage, $menuid, $sub_prjvar, $created_by, $histrytable, $typefield, $typevalue, $histrytable, $history_fornid, $histry_apvlid, $histry_act_status, $main_id_name, $amntfield, $stagenocol, $orgId);
    if ($pending_count[0] > 0) {
        $pend_cunt = $pending_count[0];
    } else {
        $pend_cunt = 0;
    }
    return $pend_cunt;
}
// -Hold
function bill_printEI_PI_hold($con, $sessionid)
{
    $sessionid = $_SESSION['ERP_SESS_ID'];
    $hold = mysqli_query($con, "SELECT x.id FROM `prj_billprint` x JOIN coll_billprint_aprv h ON h.bilprnt_id = x.id AND h.aprvr_stg = '4' AND h.aprvr_id = '$sessionid' WHERE x.dynamic_aproval_stat = '4' AND x.`pi_type`='0'");
    $tot_hold = mysqli_num_rows($hold);
    return $tot_hold;
}
function total_bill_printEI_PI($con, $sessionid)
{
    $bill_printEI_PI_Pending = bill_printEI_PI_pend($con, $sessionid);
    $bill_printEI_PI_Hold    = bill_printEI_PI_hold($con, $sessionid);

    $totalbill_printEI_PI =  $bill_printEI_PI_Pending + $bill_printEI_PI_Hold;
    return $totalbill_printEI_PI;
}
//--After Approval Invoice Pending 
function PI_Invoice_pending($con, $sessionid)
{
    $sessionid = $_SESSION['ERP_SESS_ID'];
    $invPend = mysqli_query($con, "SELECT id FROM `prj_billprint` WHERE `pi_type`='0' AND (inv_no IS NULL OR TRIM(inv_no)='') AND `dynamic_aproval_stat`='1' AND `stage_no`='11' AND `apvrl_stsBy_Id`='$sessionid'");
    $tot_invPend = mysqli_num_rows($invPend);
    return $tot_invPend;
}
function total_PIandEI_Detls($con, $sessionid)
{
    $total_bill_printEI_PI = total_bill_printEI_PI($con, $sessionid);
    $PI_Invoice_pending    = PI_Invoice_pending($con, $sessionid);
     $direct_PI    = direct_PI($con, $sessionid);
      $direct_PI_invoice    = direct_PI_invoice($con, $sessionid);

    $total_PI_detls =  $total_bill_printEI_PI + $PI_Invoice_pending+$direct_PI+$direct_PI_invoice;
    return $total_PI_detls;
}
//---------- Bill Print (EI and PI) End---------
//Direct PI EI
function direct_PI($con, $sessionid)
{
    $url = "collection/direct_pi_ei/all_pibill_print_list.php?lo_type=pending";
      $menuid = getMenuById($con, $url);
      // $pcount = 0;
      //---pending count 
      $main_id_name        = "id"; //- main table primary id name
      $maintable           = 'prj_billprint'; //- main table name
      $main_tbl_apvlstatus = 'dynamic_aproval_stat'; //- main table approval status 
      $main_tbl_stage      = 'stage_no'; //- main table stage no 
      $sub_prjvar          = 'sp_id'; //-main table subproject name
      $created_by          = "prprd_by_id"; //- main table created by 
      $amntfield           = "";  //-amount column in maintable 
      $histrytable         = "coll_billprint_aprv"; //- history table 
      $history_fornid      = "bilprnt_id"; //-history table foreign id
      $histry_apvlid       = "aprvr_id"; //= history table approved by id
      $histry_act_status   = 'aprvr_stg'; //= history table where aproval_status status store
      $stagenocol          = "history_stage_no"; //- history table stage no
      $typefield           = 'pi_type'; //- If we retrieve any type of data from the table, then we can use it. 
      $typevalue           = '1';
      $orgId               = 'orgn'; //- main table orgnisation column name
      $group_id_nm         = '';
      
      $pending_count = gettotal_pendingcount($con, $maintable, $main_tbl_apvlstatus, $main_tbl_stage, $menuid, $sub_prjvar, $created_by, $histrytable, $typefield, $typevalue,$histrytable,$history_fornid,$histry_apvlid,$histry_act_status,$main_id_name,$amntfield,$stagenocol,$orgId);
      if ($pending_count[0] > 0) {
          $pcount = $pending_count[0];
      } else {
          $pcount = 0;
      }
      $hold = mysqli_query($con, "SELECT x.id FROM prj_billprint AS x WHERE x.pi_type='1' AND x.`dynamic_aproval_stat`='4' AND x.apvrl_stsBy_Id='$sessionid'");
       $total_hold = mysqli_num_rows($hold);
       return $pcount+$total_hold;
}
function direct_PI_invoice($con, $sessionid)
{
    $inv_entry = mysqli_query($con, "SELECT x.id FROM prj_billprint AS x WHERE x.pi_type='1' AND x.`dynamic_aproval_stat`='1' AND (inv_no='' OR inv_no IS NULL) ");
    $inv_count = 0;

    if (!$inv_entry) {
        // echo "Query error: " . mysqli_error($con);
        return 0;
    }

    while ($fetch = mysqli_fetch_object($inv_entry)) {
        $sessionid    = $_SESSION['ERP_SESS_ID'];
        $created_by   = $fetch->prprd_by_id;
        $url          = 'collection/direct_pi_ei/all_pibill_print_list.php?lo_type=pending';
        $menuid       = getMenuById($con, $url);
        $project_id   = $fetch->project_id;
        $subproj_id   = $fetch->sp_id;
        $deptid       = getdeptid($con, $created_by);
        $request_amount = '';
        $gettable     = "coll_billprint_aprv";
        $colfield1    = "bilprnt_id";
        $refdata1     = $fetch->id;   // FIXED: was $id (undefined variable)
        $colfield2    = "aprvr_id";   // action by of history
        $colfield3    = "aprvr_stg";  // status of history
        $stageColumnHistory = "history_stage_no";
        $org_id       = $fetch->orgn;
        $stage        = '0';
        $status       = '0';

        $invoice_entry_show = checkbutton($con, $menuid, $stage, $status, $project_id, $subproj_id, $deptid, $request_amount, $gettable, $colfield1, $refdata1, $colfield2, $colfield3, $created_by, $stageColumnHistory, $org_id);

        $first_approver = explode(',', $invoice_entry_show);

        if (in_array($sessionid, $first_approver) && $fetch->inv_no == '') {
            $inv_count++;
        }
    }

    return $inv_count;
}
function direct_PI_EI_conv($con, $sessionid)
{
   $url = "collection/direct_pi_ei_convrt/all_eibill_print_list.php?lo_type=pending";
      $menuid = getMenuById($con, $url);
      // $pcount = 0;
      //---pending count 
      $main_id_name        = "id"; //- main table primary id name
      $maintable           = 'prj_billprint_ei'; //- main table name
      $main_tbl_apvlstatus = 'dynamic_aproval_stat'; //- main table approval status 
      $main_tbl_stage      = 'stage_no'; //- main table stage no 
      $sub_prjvar          = 'sp_id'; //-main table subproject name
      $created_by          = "prprd_by_id"; //- main table created by 
      $amntfield           = "";  //-amount column in maintable 
      $histrytable         = "coll_billprint_aprv"; //- history table 
      $history_fornid      = "ei_id"; //-history table foreign id
      $histry_apvlid       = "aprvr_id"; //= history table approved by id
      $histry_act_status   = 'aprvr_stg'; //= history table where aproval_status status store
      $stagenocol          = "history_stage_no"; //- history table stage no
      $typefield           = 'ei_type'; //- If we retrieve any type of data from the table, then we can use it. 
      $typevalue           = '1';
      $orgId               = 'org_id'; //- main table orgnisation column name
      $group_id_nm         = '';
      
      $pending_count = gettotal_pendingcount($con, $maintable, $main_tbl_apvlstatus, $main_tbl_stage, $menuid, $sub_prjvar, $created_by, $histrytable, $typefield, $typevalue,$histrytable,$history_fornid,$histry_apvlid,$histry_act_status,$main_id_name,$amntfield,$stagenocol,$orgId);
      if ($pending_count[0] > 0) {
          $pcount = $pending_count[0];
      } else {
          $pcount = 0;
      }
      $hold = mysqli_query($con, "SELECT x.id FROM prj_billprint_ei AS x WHERE ei_type IN ('1','2') AND x.`dynamic_aproval_stat`='4' AND x.apvrl_stsBy_Id='$sessionid'");
      $total_hold = mysqli_num_rows($hold);
      return $pcount+$total_hold;
}
function direct_PI_EI_conv_invoice($con, $sessionid)
{
   return 0; 
}
//---------- PI To EI Conversion start---------
// -pending
function PI_tO_EIConvrsn_pend($con, $sessionid)
{
    $menulink_url = 'collection/mng_PI_to_EI_conversion/pitoei_convrsn_apvr_list.php';
    $menuid       = getMenuById($con, $menulink_url); // provide menu id
    $sessionid = $_SESSION['ERP_SESS_ID'];
    //---pending count 
    $main_id_name        = "id"; //- main table primary id name
    $maintable           = 'prj_billprint_ei'; //- main table name
    $main_tbl_apvlstatus = 'dynamic_aproval_stat'; //- main table approval status 
    $main_tbl_stage      = 'stage_no'; //- main table stage no 
    $sub_prjvar          = 'sp_id'; //-main table subproject name
    $created_by          = "prprd_by_id"; //- main table created by 
    $amntfield           = "";  //-amount column in maintable 
    $histrytable         = "coll_ei_aprv"; //- history table 
    $history_fornid      = "ei_id"; //-history table foreign id
    $histry_apvlid       = "aprvr_id"; //= history table approved by id
    $histry_act_status   = 'aprvr_stg'; //= history table where aproval_status status store
    $stagenocol          = "history_stage_no"; //- history table stage no
    $typefield           = 'ei_type'; //- If we retrieve any type of data from the table, then we can use it. 
    $typevalue           = '0';
    $orgId               = 'org_id'; //- main table orgnisation column name
    $group_id_nm         = '';

    $pending_count = gettotal_pendingcount($con, $maintable, $main_tbl_apvlstatus, $main_tbl_stage, $menuid, $sub_prjvar, $created_by, $histrytable, $typefield, $typevalue, $histrytable, $history_fornid, $histry_apvlid, $histry_act_status, $main_id_name, $amntfield, $stagenocol, $orgId);
    if ($pending_count[0] > 0) {
        $pend_cunt = $pending_count[0];
    } else {
        $pend_cunt = 0;
    }
    return $pend_cunt;
}
// -Hold
function PI_tO_EIConvrsn_hold($con, $sessionid)
{
    $sessionid = $_SESSION['ERP_SESS_ID'];
    $hold = mysqli_query($con, "SELECT x.id FROM `prj_billprint_ei` x JOIN coll_ei_aprv h ON h.ei_id = x.id AND h.aprvr_stg = '4' AND h.aprvr_id = '$sessionid' WHERE x.dynamic_aproval_stat = '4' AND x.`ei_type`='0'");
    $tot_hold = mysqli_num_rows($hold);
    return $tot_hold;
}
function total_PI_tO_EIConvrsn($con, $sessionid)
{
    $PI_tO_EIConvrsn_Pending = PI_tO_EIConvrsn_pend($con, $sessionid);
    $PI_tO_EIConvrsn_Hold    = PI_tO_EIConvrsn_hold($con, $sessionid);

    $totalPI_tO_EIConvrsn =  $PI_tO_EIConvrsn_Pending + $PI_tO_EIConvrsn_Hold;
    return $totalPI_tO_EIConvrsn;
}

//--After Approval Invoice Pending 
function Invoice_pending($con, $sessionid)
{
    $sessionid = $_SESSION['ERP_SESS_ID'];
    $invPend = mysqli_query($con, "SELECT x.`id` FROM `prj_billprint_ei` x  WHERE x.`ei_type`='0' AND (x.`EI_inv_no` IS NULL OR TRIM(x.`EI_inv_no`)='') AND x.`dynamic_aproval_stat`='1' AND x.`stage_no`='11' AND x.`apvrl_stsBy_Id`='$sessionid'");
    $tot_invPend = mysqli_num_rows($invPend);
    return $tot_invPend;
}
function total_EIDetls($con, $sessionid)
{
    $total_PI_tO_EIConvrsn = total_PI_tO_EIConvrsn($con, $sessionid);
    $Invoice_pending     = Invoice_pending($con, $sessionid);
    $direct_PI_EI_conv   = direct_PI_EI_conv($con, $sessionid);
    $direct_PI_EI_conv_invoice  = direct_PI_EI_conv_invoice($con, $sessionid);
    $total_EI_detls =  $total_PI_tO_EIConvrsn + $Invoice_pending+$direct_PI_EI_conv+$direct_PI_EI_conv_invoice;
    return $total_EI_detls;
}

//---------- Bill Print (EI and PI) End---------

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
    $get_data = [];

    $ftchmstrdata = mysqli_query($con, "SELECT y.id as empID, y.fullname as name, z.loc_type 
        FROM hr_employee_service_register x, mstr_emp y, hr_location z 
        WHERE x.ref_id = 0 AND x.emp_name = y.id AND y.status='1' AND x.department_id='8' 
          AND x.location_id=z.id AND z.loc_type='office' 
        UNION 
        (SELECT y.id as empID, x.emp_name as name, z.loc_type 
         FROM hr_employee_service_register x, mstr_emp y, hr_location z 
         WHERE x.ref_id <> 0 AND y.mstr_ref_id = x.ref_id AND y.status='1' AND x.department_id='8' 
           AND x.location_id=z.id AND z.loc_type='office')");

    if ($ftchmstrdata) {
        while ($rows = mysqli_fetch_object($ftchmstrdata)) {
            $get_data[] = $rows->empID;
        }
    }

    if (!in_array($sessionid, $get_data)) {
        return 0;
    }

    $result = mysqli_query($con, "SELECT * FROM `coll_dpr` 
        WHERE `by_Approve_ID`='' AND `status`!='2' 
        GROUP BY `dpr_date`, `created_by` 
        ORDER BY `id` DESC");

    if (!$result) {
        // echo "Query error: " . mysqli_error($con);
        return 0;
    }

    return mysqli_num_rows($result);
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
    $bill_printEI_PI_Total = total_PIandEI_Detls($con, $sessionid);
    $EIDetls_Total = total_EIDetls($con, $sessionid); //-EI+Invoice Pending
    $collec_apprv = collection_approver($con, $sessionid);
    $pmnt_assign_apprv = pmnt_assign_approver($con, $sessionid);
    $total_PIandEI_Detls=total_PIandEI_Detls($con, $sessionid);
    $total_EIDetls=total_EIDetls($con, $sessionid);
    //$bill_print = 0;
    $cmc_bill_print = 0;
    $deduction_map_EI = 0;
    $gettotalpending = 0;
    if (in_array($sessionid, $collec_apprv['first_approver']) || in_array($sessionid, $collec_apprv['second_approver']) ||  in_array($sessionid, $collec_apprv['third_approver'])) {
        $bill_print = bill_print($con, $sessionid);

        $cmc_bill_print = cmc_bill_print($con, $sessionid);

        $deduction_map_EI = deduction_map_EI_pending($con, $sessionid);
    }
    $collectiondpr = collectiondprallpending($con, $sessionid);

    $gettotalpending = $total_PIandEI_Detls+$total_EIDetls+$bill_printEI_PI_Total + $EIDetls_Total + $cmc_bill_print + $deduction_map_EI + $collectiondpr + bill_followup_attach_pend($con, $sessionid) + mailed_inf_pend($con, $sessionid);

    return  $gettotalpending;
}

// End of collection Section......

// project section start


/*function venderassign($con)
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
}*/
//-----Vender Assign Start---
//- Pending 
function vendor_Assign_Pending($con, $sessionid)
{
    $menulink_url        = "project/panel/mng_vndr_assign/view_vendorassign_approve.php?vndr_type=pending";
    $menuid              = getMenuById($con, $menulink_url); // provide menu id
    $sessionid           = $_SESSION['ERP_SESS_ID'];
    //---pending count 
    $main_id_name        = "id"; //- main table primary id name
    $maintable           = 'prj_vendor_assign'; //- main table name
    $main_tbl_apvlstatus = 'approval_status'; //- main table approval status 
    $main_tbl_stage      = 'stage_no'; //- main table stage no 
    $sub_prjvar          = 'spj_id'; //-main table subproject name
    $created_by          = "created_by"; //- main table created by 
    $amntfield           = "";  //-amount column in maintable 
    $histrytable         = "prj_vendor_aprrove"; //- history table 
    $history_fornid      = "prjm_id"; //-history table foreign id
    $histry_apvlid       = "approve_by"; //= history table aproval_status by id
    $histry_act_status   = 'status'; //= history table where aproval_status status store
    $stagenocol          = "stage_no"; //- history table stage no
    $typefield           = ''; //- If we retrieve any type of data from the table, then we can use it. 
    $typevalue           = '';
    $orgId               = 'orgn_id'; //- main table orgnisation column name

    $pending_count = gettotal_pendingcount($con, $maintable, $main_tbl_apvlstatus, $main_tbl_stage, $menuid, $sub_prjvar, $created_by, $histrytable, $typefield, $typevalue, $histrytable, $history_fornid, $histry_apvlid, $histry_act_status, $main_id_name, $amntfield, $stagenocol, $orgId);
    if ($pending_count[0] > 0) {
        $pend_cunt = $pending_count[0];
    } else {
        $pend_cunt = 0;
    }
    return $pend_cunt;
}
//-- Hold
function vendrassgn_Hold($con, $sessionid)
{
    $sessionid = $_SESSION['ERP_SESS_ID'];

    $sql = "SELECT x.id 
            FROM prj_vendor_assign as x 
            LEFT JOIN prj_vendor_aprrove as d ON x.id = d.prjm_id 
            JOIN `prj_order` z ON z.`id` = x.`project_id` 
            JOIN `prj_project` y ON z.`project_name` = y.`id` 
            JOIN `prj_subproject` a ON x.`spj_id` = a.`id` 
            JOIN `prj_vendor` b ON x.`vendor_id` = b.`id` 
            JOIN `mstr_emp` AS f ON x.`created_by` = f.`id` 
            JOIN `prj_organisation` o ON o.`id` = z.`orgn_name` 
            WHERE x.`approval_status` = '4' 
              AND d.`status` = '4' 
              AND d.`approve_by` = '" . $sessionid . "'";

    $result1 = mysqli_query($con, $sql);

    if (!$result1) {
        // echo "Query error: " . mysqli_error($con);
        return 0;
    }

    return mysqli_num_rows($result1);
}
function venderassign($con, $sessionid)
{
    $venderassignPending = vendor_Assign_Pending($con, $sessionid);
    $vendrassgnHold    = vendrassgn_Hold($con, $sessionid);

    $totalvendrassgn =  $venderassignPending + $vendrassgnHold;

    return $totalvendrassgn;
}
//-----Vender Assign End---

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

    $app_pending = mysqli_query($con, "SELECT x.*, m.fullname, p.ptype, p.pname, pv.vendor_name, d.sub_proj_id, d.bm, GROUP_CONCAT(DISTINCT sp.spname ORDER BY sp.spname SEPARATOR ' , ') AS subprjname,o.`organisation`   FROM prj_joborder_req x LEFT JOIN mstr_emp m ON m.id = x.req_by LEFT JOIN prj_project p ON p.id = x.proj_id LEFT JOIN prj_vendor pv ON pv.id = x.vendor LEFT JOIN prj_joborder_req_dtls d ON d.uniqcode = x.uniqval LEFT JOIN prj_subproject sp ON sp.id = d.sub_proj_id LEFT JOIN `prj_organisation` o ON o.`id` = x.`orgn`   WHERE x.status = '1'  AND x.app_status IN ( '0','2')   GROUP BY x.uniqval  ORDER BY x.`id` DESC");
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
        $request_amount = '';
        $hstg_nm = "stage_no";
        $dtlsapprovercol = "approve_by";
        // $employeeid = getapprover($con, $menuid, $stage_no, $stat, $project_id, $subproj_id, $deptid, $request_amount, $empid);
        $employeeid = getapprover($con, $menuid, $stage_no, $stat, $project_id, $subproj_id, $deptid, $request_amount, $empid, $table, $fieldname, $refid, $refcolmn, $hstg_nm, $dtlsapprovercol);

        $approver_array[] = $employeeid;
        $approver_values = explode(',', $approver_array[0]);

        if (in_array($sessionid, $approver_values)) {
            $pcount++;
        }
    }
    $hold = mysqli_query($con, "SELECT x.id FROM prj_joborder_req x WHERE x.status='1' AND x.`app_status`='4' AND x.approve_by='$sessionid'");

    $total_hold = mysqli_num_rows($hold);
    $total_jo_pending = $pcount + $total_hold;
    return $total_jo_pending;
}
// function job_orderrecheck($con)
// {
//     $empid = $_SESSION['ERP_SESS_ID'];
//     $result1 = mysqli_query($con, "SELECT mstr_emp.id as sessionid, prj_joborder_req.req_by FROM prj_joborder_req JOIN mstr_emp ON prj_joborder_req.req_by = mstr_emp.fullname WHERE (first_stage_approve = '2' OR second_stage_approve = '2') AND mstr_emp.id='$empid'");
//     $session_data = mysqli_fetch_object($result1);
//     $session_name = $session_data->req_by;
//     if ($empid) {
//         $session_name = mysqli_real_escape_string($con, $session_name);
//         $result2 = mysqli_query($con, "SELECT * FROM prj_joborder_req
//                                           WHERE req_by = '$session_name' 
//                                           AND (first_stage_approve = '2' OR second_stage_approve = '2')");
//         $get_jobcrec = mysqli_num_rows($result2);
//         return $get_jobcrec;
//     }
//     return 0;
// }

function job_ordercan($con)
{
    $sessionid = $_SESSION['ERP_SESS_ID'];
    $menulink_url = 'project/panel/jo_cancel/approvaldetail_list_of_jo.php';
    $menuid = getMenuById($con, $menulink_url); // provide menu id
    $table = 'prj_joborder_cancel_req'; //- main table name
    $tblid = 'id'; //- main table id Column
    $field = 'app_status'; //- main table approval status 
    $field2 = 'stage'; //- main table stage no 
    $crt_empid = "raise_reqsby"; //- main table created by 
    $historytable = "jon_cancel_aprrove"; //- history table 
    $dtlsrefidcol = "jon_id"; //- history table parent id
    $dtlsapprovercol = "approve_by"; //- history table approval id
    $dtlsstatuscol = "status"; //- history table aproval status
    $stageColNmHistory = "apvl_stage"; //- history table stage no
    $typefield = ''; //- If we retrieve any type of data from the table, then we can use it. 
    $typevalue = '';
    $amntfield = '';
    $sub_prjvar = 'subprj_id';
    $orgnid = 'orgn_id';
    $pending_count = gettotal_pendingcount($con, $table, $field, $field2, $menuid, $sub_prjvar, $crt_empid, $historytable, $typefield, $typevalue, $historytable, $dtlsrefidcol, $dtlsapprovercol, $dtlsstatuscol, $tblid, $amntfield, $stageColNmHistory, $orgnid);

    if ($pending_count[0] > 0) {
        $pend_cunt = $pending_count[0];
    } else {
        $pend_cunt = 0;
    }
    return $pend_cunt; // Add this return statement
    // $fstapp = array("18");
    // $sendapp = array("1");

    // $session_id = $_SESSION['ERP_SESS_ID'];

    // if (in_array($session_id, $fstapp)) {
    //     $result = mysqli_query($con, "select * from prj_joborder_req where first_stage_approve='1' and second_stage_approve='1' and jon!='' and jo_status=0 and  jon_cancel_first_stage='0' and jon_cancel_sec_stage='0' and  raise_reqs!='0'");
    //     $get_jobc = mysqli_num_rows($result);
    //     return $get_jobc;
    // } else if (in_array($session_id, $sendapp)) {
    //     $result = mysqli_query($con, "select * from prj_joborder_req where first_stage_approve='1' and second_stage_approve='1' and jon!='' and jo_status=0 and jon_cancel_first_stage='1' and jon_cancel_sec_stage='0' and  raise_reqs!='0'");
    //     $get_jobc = mysqli_num_rows($result);
    //     return $get_jobc;
    // }
}

// function draw($con, $drawapp)
// {
//     $sql = "SELECT * FROM prj_drawing_apv WHERE status='1' AND $drawapp ORDER BY id DESC";

//     $getjobres = mysqli_query($con, $sql);

//     if (!$getjobres) {
//         die(mysqli_error($con));
//     }

//     return mysqli_num_rows($getjobres);
// }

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

// ----- Additional BMS pending------
function additional_bms_pend($con, $sessionid) {
    $menulink_url = 'master/additional_bms/add_bms_aprvl_list.php';
    $menuid = getMenuById($con, $menulink_url); // provide menu id
    $sessionid = $_SESSION['ERP_SESS_ID'];
    //---pending count 
    $table = 'prj_manpower_tow_rate'; //- main table name
    $tblid = 'id'; //- main table id Column
    $field = 'sec_stage_approve'; //- main table approval status 
    $field2 = 'stage_no'; //- main table stage no 
    $crt_empid = "created_by"; //- main table created by 
    $historytable = "prj_bms_aprrove_rate"; //- history table 
    $dtlsrefidcol = "prjm_id"; //- history table parent id
    $dtlsapprovercol = "approve_by"; //- history table approval id
    $dtlsstatuscol = "status"; //- history table aproval status
    $stageColNmHistory = "stage"; //- history table stage no
    //$typefield='having_wu'; //- If we retrieve any type of data from the table, then we can use it. 
    $typefield = "";
    $typevalue = '';
    $amntfield = '';
    $sub_prjvar = 'sproject_id';
    $orgnid = 'org_id';
    $group_id_name = 'group_id';
    $pending_count = gettotal_pendingcount($con, $table, $field, $field2, $menuid, $sub_prjvar, $crt_empid, $historytable, $typefield, $typevalue, $historytable, $dtlsrefidcol, $dtlsapprovercol, $dtlsstatuscol, $tblid, $amntfield, $stageColNmHistory, $orgnid,$group_id_name);

    if ($pending_count[0] > 0) {
        $pend_cunt = $pending_count[0];
    } else {
        $pend_cunt = 0;
        
    }
    return $pend_cunt;
}
// ----- Additional BMS hold------
function addditional_bms_hold($con, $sessionid) {
    $sessionid = $_SESSION['ERP_SESS_ID'];
    $hold = mysqli_query($con, "SELECT id FROM prj_manpower_tow_rate WHERE `approval_by` = '$sessionid' AND `sec_stage_approve` = '4'");
    $tot_hold = mysqli_num_rows($hold);
    return $tot_hold;  
}
function total_additional_bms($con, $sessionid)
{
    $add_bmsPending = additional_bms_pend($con, $sessionid);
    $add_bmsHold    = addditional_bms_hold($con, $sessionid);

    $totaladd_bms =  $add_bmsPending + $add_bmsHold;
    return $totaladd_bms;
}


// ----- Additional Sub BMS pending------
function additional_subbms_pend($con, $sessionid) {
    $menulink_url = 'master/additional_subbms/add_subbms_aprvl_list.php';
    $menuid = getMenuById($con, $menulink_url); // provide menu id
    $sessionid = $_SESSION['ERP_SESS_ID'];
    //---pending count 
    $table = 'prj_manpower_tow_rate'; //- main table name
    $tblid = 'id'; //- main table id Column
    $field = 'sub_sec_stage_approve'; //- main table approval status 
    $field2 = 'sub_stage_no'; //- main table stage no 
    $crt_empid = "created_by"; //- main table created by 
    $historytable = "prj_subbms_aprrove_rate"; //- history table 
    $dtlsrefidcol = "prjm_id"; //- history table parent id
    $dtlsapprovercol = "approve_by"; //- history table approval id
    $dtlsstatuscol = "status"; //- history table aproval status
    $stageColNmHistory = "stage"; //- history table stage no
    //$typefield='having_wu'; //- If we retrieve any type of data from the table, then we can use it. 
    $typefield = "";
    $typevalue = '';
    $amntfield = '';
    $sub_prjvar = 'sproject_id';
    $orgnid = 'org_id';
    $group_id_name = 'group_id';
    $pending_count = gettotal_pendingcount($con, $table, $field, $field2, $menuid, $sub_prjvar, $crt_empid, $historytable, $typefield, $typevalue, $historytable, $dtlsrefidcol, $dtlsapprovercol, $dtlsstatuscol, $tblid, $amntfield, $stageColNmHistory, $orgnid,$group_id_name);

    if ($pending_count[0] > 0) {
        $pend_cunt = $pending_count[0];
    } else {
        $pend_cunt = 0;
        
    }
    return $pend_cunt;
}
// ----- Additional BMS hold------
function addditional_subbms_hold($con, $sessionid) {
    $sessionid = $_SESSION['ERP_SESS_ID'];
    $hold = mysqli_query($con, "SELECT id FROM prj_manpower_tow_rate WHERE `sub_approval_by` = '$sessionid' AND `sub_sec_stage_approve` = '4'");
    $tot_hold = mysqli_num_rows($hold);
    return $tot_hold;  
}
function total_additional_subbms($con, $sessionid)
{
    $add_subbmsPending = additional_subbms_pend($con, $sessionid);
    $add_subbmsHold    = addditional_subbms_hold($con, $sessionid);

    $totaladd_subbms =  $add_subbmsPending + $add_subbmsHold;
    return $totaladd_subbms;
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


    $app_pending = mysqli_query($con, "SELECT x.*, y.`pname`, a.sp_id, z.`spname`, x.`unique_id` AS unq, m.fullname FROM `prj_rate_rqst_prjct` x JOIN `prj_project` y ON x.`prj_id` = y.`id` JOIN `prj_rate_rqst_sp` a ON x.`unique_id` = a.`unique_id` JOIN `prj_subproject` z ON a.`sp_id` = z.`id` JOIN `mstr_emp` m ON m.`id` = x.`created_by` WHERE x.`status` = '1' AND x.`app_status` IN ( '0','2') ");

    $url = "project/panel/vender_rate_rqst/all_vender_request_list.php?lo_type=pending";
    $menuid = getMenuById($con, $url);
    $pcount = 0;
    while ($fetch = mysqli_fetch_object($app_pending)) {
        //for data fetching...
        $sessionid = $_SESSION['ERP_SESS_ID'];
        $stat = $fetch->app_status;
        $stage_no = $fetch->stage;
        $dt = trim((string)$fetch->dt);
        $datefomat = getdateformat($con); //D-M-Y
        if (
            $dt !== '' &&
            $dt !== '0000-00-00' &&
            $dt !== '0000-00-00 00:00:00'
        ) {
            $timestamp = strtotime($dt);
        
            if ($timestamp !== false) {
                $dts = date($datefomat, $timestamp);
            } else {
                $dts = '';
            }
        } else {
            $dts = '';
        }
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
        $request_amount = '';
        $hstg_nm = "stage_no";
        $dtlsapprovercol = "approve_by";

        $employeeid = getapprover($con, $menuid, $stage_no, $stat, $project_id, $subproj_id, $deptid, $request_amount, $empid, $table, $fieldname, $refid, $refcolmn, $hstg_nm, $dtlsapprovercol);

        $approver_array[] = $employeeid;
        $approver_values = explode(',', $approver_array[0]);

        if (in_array($sessionid, $approver_values)) {
            $pcount++;
        }
    }
    $hold = mysqli_query($con, "SELECT x.id FROM `prj_rate_rqst_prjct` x JOIN `prj_project` y ON x.`prj_id` = y.`id` JOIN `prj_rate_rqst_sp` a ON x.`unique_id` = a.`unique_id` JOIN `prj_subproject` z ON a.`sp_id` = z.`id` WHERE x.`status` = '1' AND x.`app_status`='4' AND x.approve_by='$sessionid'");
    $tot_hold = mysqli_num_rows($hold);

    return 0;
}

function adtnlvendr($con)
{
    $sessionid = $_SESSION['ERP_SESS_ID'];
    $menulink_url = 'project/panel/adtnl_vndr_rqst/approval_vndr_rate_list.php';
    $menuid = getMenuById($con, $menulink_url); // provide menu id
    $table = 'prj_adtnl_rate_rqst'; //- main table name
    $tblid = 'id'; //- main table id Column
    $field = 'approve'; //- main table approval status 
    $field2 = 'apprv_stage'; //- main table stage no 
    $crt_empid = "created_by"; //- main table created by 
    $historytable = "prj_adtnlraterqst_approve"; //- history table 
    $dtlsrefidcol = "prjm_id"; //- history table parent id
    $dtlsapprovercol = "approve_by"; //- history table approval id
    $dtlsstatuscol = "status"; //- history table aproval status
    $stageColNmHistory = "apvl_stage"; //- history table stage no
    $typefield = ''; //- If we retrieve any type of data from the table, then we can use it. 
    $typevalue = '';
    $amntfield = '';
    $sub_prjvar = 'subprj_id';
    $pending_count = gettotal_pendingcount($con, $table, $field, $field2, $menuid, $sub_prjvar, $crt_empid, $historytable, $typefield, $typevalue, $historytable, $dtlsrefidcol, $dtlsapprovercol, $dtlsstatuscol, $tblid, $amntfield, $stageColNmHistory);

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

// function vendorapp($con)
// {
//     $fstapp = array("82");
//     $sendapp = array("1");
//     $session_id = $_SESSION['ERP_SESS_ID'];
//     if (in_array($session_id, $fstapp)) {
//         $getvendor = mysqli_query($con, "SELECT x.*,y.vendor_name FROM `prj_credit_lmt_vndr` x , `prj_vendor` y WHERE x.vndr_id = y.id AND x.status ='1' AND x.`is_approve` = '0' AND x.`second_is_approve` = '0' ORDER BY x.`id` DESC");
//         $getvendort = mysqli_num_rows($getvendor);
//         return $getvendort;
//     } else if (in_array($session_id, $sendapp)) {
//         $getvendor = mysqli_query($con, "SELECT x.*,y.vendor_name FROM `prj_credit_lmt_vndr` x , `prj_vendor` y WHERE x.vndr_id = y.id AND x.status ='1' AND x.`is_approve` = '1' AND x.`second_is_approve` = '0' ORDER BY x.`id` DESC");
//         $getvendort = mysqli_num_rows($getvendor);
//         return $getvendort;
//     }
// }

// function supplyapp($con)
// {
//     $fstapp = array("82");
//     $sendapp = array("1");
//     $session_id = $_SESSION['ERP_SESS_ID'];
//     if (in_array($session_id, $fstapp)) {
//         $getsupply = mysqli_query($con, "SELECT x.*,y.supplier_name FROM `prj_credit_lmt_suplr` x , `prj_supplier` y WHERE x.suplr_id = y.id AND x.status ='1' AND x.`is_approve` = '0' AND  x.`second_is_approve` = '0' ORDER BY x.`id` DESC");
//         $getsupplyt = mysqli_num_rows($getsupply);
//         return $getsupplyt;
//     } else if (in_array($session_id, $sendapp)) {
//         $getsupply = mysqli_query($con, "SELECT x.*,y.supplier_name FROM `prj_credit_lmt_suplr` x , `prj_supplier` y WHERE x.suplr_id = y.id AND x.status ='1' AND x.`is_approve` = '1' AND  x.`second_is_approve` = '0' ORDER BY x.`id` DESC");
//         $getsupplyt = mysqli_num_rows($getsupply);
//         return $getsupplyt;
//     }
// }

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
   // $crlimit = vendorapp($con) + supplyapp($con) + employe($con);
    return 0;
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
    $tblid = 'id'; //- main table id Column
    $history_fornid = "prjm_id";
    $histry_apvlid = "approve_by"; //= history table approve_status by id
    $histry_act_status = 'status'; //= history table where approve_status status store
    $histry_remrk = "remark"; //history table 
    $stagenocol = "apvl_stage"; //- history table stage no
    $pending_count = gettotal_pendingcount($con, $maintable, $main_tbl_apvlstatus, $main_tbl_stage, $menuid, $sub_prjvar, $created_by, $histrytable, $typefield, $typevalue, $histrytable, $history_fornid, $histry_apvlid, $histry_act_status, $tblid, $amntfield, $stagenocol);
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
function matissue($con, $sessionid)
{
    $query = "SELECT * FROM (SELECT x.*, y.pname, z.spname, e.vendor_name, f.inventory_name FROM prj_mtrl_issue x INNER JOIN prj_project y ON x.prj_id = y.id INNER JOIN prj_subproject z ON x.sp_id = z.id INNER JOIN prj_vendor e ON x.vndr_nm = e.id INNER JOIN prj_inventory f ON x.godown = f.id WHERE x.first_stage_aprrove='0' AND x.rcvd_by='$sessionid') AS X";
        $result = mysqli_query($con, $query);
        if (!$result) {
            echo "Query error: " . mysqli_error($con);
            return 0;
        }
        return mysqli_num_rows($result);
}
    function matrtn_godown($con, $sessionid)
    {
        $entryemp = [];
        $slq2 = mysqli_query($con, "SELECT a.godown_incharge AS empID FROM prj_mtrl_rtrn_gdwn x INNER JOIN prj_inventory a ON a.id = x.godown_id WHERE x.first_stage_aprrove = 0");
    
        if ($slq2 && mysqli_num_rows($slq2) > 0) {
            while ($rows = mysqli_fetch_assoc($slq2)) {
                $entryemp[] = $rows['empID'];
            }
        }
    
        if (!in_array($sessionid, $entryemp)) {
            // session id isn't an eligible godown incharge — nothing to count
            return 0;
        }
    
        $query = "SELECT * FROM (
                    SELECT x.id, x.pmr_no, x.date_req, x.prj_id, x.sp_id, x.rspn_by_id, x.vndr_id, x.bms,
                           y.pname, z.spname, d.fullname, e.vendor_name, f.sub_bms,
                           x.first_stage_aprrove, x.created_on
                    FROM prj_mtrl_rtrn_gdwn x
                    INNER JOIN prj_project y ON x.prj_id = y.id
                    INNER JOIN prj_subproject z ON x.sp_id = z.id
                    INNER JOIN mstr_emp d ON x.rspn_by_id = d.id
                    INNER JOIN prj_vendor e ON x.vndr_id = e.id
                    INNER JOIN prj_sub_bms f ON x.bms = f.id
                    INNER JOIN prj_inventory a ON x.godown_id = a.id
                    WHERE x.first_stage_aprrove = 0 AND a.godown_incharge = '$sessionid'
                  ) AS X
                  WHERE 1=1";
    
        $result = mysqli_query($con, $query);
        if (!$result) {
            // echo "Query error: " . mysqli_error($con);
            return 0;
        }
    
        return mysqli_num_rows($result);
    }
// function matrtn_sup($con,$sessionid)
// {
//     $maintable = "prj_mtrl_rtn_supp_svp";
//     $field = 'appr_stat';
//     $field2 = 'stage';
//     $url = "inventory/Material-Return-To-Supplier/vw_mtrl_rtrn.php";
//     $menuid = getMenuById($con, $url);
//     $sub_prjvar = '';
//     $created_by = 'created_by';
//     $histrytable = "prj_rtrn_supp_trail_svp";
//     $typefield = '';
//     $typevalue = '';
//     $dtlstable = "prj_rtrn_supp_trail_svp";
//     $dtlsrefidcol = 'req_id';
//     $dtlsapprovercol = 'approve_by';
//     $dtlsstatuscol = 'status';
//     $tblid = 'id';
//     $amntfield = 'final_amnt';
//     $stageColNmHistory = 'stage';
//     $orgnid_nm = 'orgId';
//     $group_id_nm = 'group_id';

//     $pending_count = gettotal_pendingcount($con, $maintable, $field, $field2, $menuid, $sub_prjvar, $created_by, $histrytable, $typefield, $typevalue, $histrytable, $dtlsrefidcol, $dtlsapprovercol, $dtlsstatuscol, $tblid, $amntfield, $stageColNmHistory, $orgnid_nm, $group_id_nm);
//     //print_r($pending_count);
//     if ($pending_count[0] > 0) {
//         $pcount = $pending_count[0];
//     } else {
//         $pcount = 0;
//     }
//     return $pcount;
// }
// function mypendingreccount($con, $sessionid){
//     $query = "SELECT * FROM (SELECT x.*, y.organisation, z.inventory_name, s.supplier_name, p.fullname FROM prj_mtrl_rtn_supp_svp x INNER JOIN prj_organisation y ON x.orgId = y.id INNER JOIN prj_inventory z ON x.gdwnId = z.id INNER JOIN prj_supplier s ON x.suplrId = s.id INNER JOIN mstr_emp p ON x.created_by = p.id) AS X WHERE 1=1 AND X.appr_stat = '3' AND X.approve_by = '$sessionid'";
//     $result = mysqli_query($con, $query);
//     if (!$result) {
//         return 0;
//     }
//     return mysqli_num_rows($result);
// }
// function mypendinghldcount($con, $sessionid){
//     $query = "SELECT * FROM (SELECT x.*, y.organisation, z.inventory_name, s.supplier_name, p.fullname FROM prj_mtrl_rtn_supp_svp x INNER JOIN prj_organisation y ON x.orgId = y.id INNER JOIN prj_inventory z ON x.gdwnId = z.id INNER JOIN prj_supplier s ON x.suplrId = s.id INNER JOIN mstr_emp p ON x.created_by = p.id) AS X WHERE 1=1 AND X.appr_stat = '4' AND X.approve_by = '$sessionid'";
//     $result = mysqli_query($con, $query);
//     if (!$result) {
//         return 0;
//     }
//     return mysqli_num_rows($result);
// }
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
    $get_data = [];

    $ftchmstrdata = mysqli_query($con, "SELECT y.id as empID, y.fullname as name, z.loc_type 
        FROM hr_employee_service_register x, mstr_emp y, hr_location z 
        WHERE x.ref_id = 0 AND x.emp_name = y.id AND y.status='1' AND x.department_id='6' 
          AND x.location_id=z.id AND z.loc_type='office' 
        UNION 
        (SELECT y.id as empID, x.emp_name as name, z.loc_type 
         FROM hr_employee_service_register x, mstr_emp y, hr_location z 
         WHERE x.ref_id <> 0 AND y.mstr_ref_id = x.ref_id AND y.status='1' AND x.department_id='6' 
           AND x.location_id=z.id AND z.loc_type='office')");

    if ($ftchmstrdata) {
        while ($rows = mysqli_fetch_object($ftchmstrdata)) {
            $get_data[] = $rows->empID;
        }
    }

    if (!in_array($_SESSION['ERP_SESS_ID'], $get_data)) {
        // session id not eligible — nothing to count
        return 0;
    }

    $result = mysqli_query($con, "SELECT prj_dpr.*, prj_dpr.id as xid, prj_dpr_problem.*, prj_dpr_prblm_dtls.*, 
            prj_dpr_problem.id as prblmid, prj_dpr_problem.status as sstatus 
        FROM prj_dpr  
        LEFT JOIN prj_dpr_problem ON prj_dpr.id = prj_dpr_problem.dpr_id 
        LEFT JOIN prj_dpr_prblm_dtls ON prj_dpr.id = prj_dpr_prblm_dtls.dpr_id 
        WHERE `prj_dpr`.`prjproblems`!='' AND prj_dpr_problem.status='0' 
        GROUP BY prj_dpr.dpr_date, prj_dpr.created_on 
        ORDER BY prj_dpr.dpr_date DESC");

    if (!$result) {
        // echo "Query error: " . mysqli_error($con);
        return 0;
    }

    return mysqli_num_rows($result);
}
function projectdprallpending($con)
{
    $sumtotals = projectdpr($con, $sessionid) + projectdprprblm($con, $sessionid);
    return $sumtotals;
}
function D2Cjo_pend($con, $sessionid) {
    $menulink_url = 'project/panel/D2C_wrk_updt/D2C_wrk_updt_all.php?lo_type=pending';
    $menuid = getMenuById($con, $menulink_url); // provide menu id
    $sessionid = $_SESSION['ERP_SESS_ID'];
    //---pending count 
    $table = 'prj_d2c_dpr_work'; //- main table name
    $tblid = 'id'; //- main table id Column
    $field = 'app_status'; //- main table approval status 
    $field2 = 'stage'; //- main table stage no 
    $crt_empid = "report_submit_by"; //- main table created by 
    $historytable = "prj_d2c_dpr_approval"; //- history table 
    $dtlsrefidcol = "adj_id"; //- history table parent id
    $dtlsapprovercol = "approved_by"; //- history table approval id
    $dtlsstatuscol = "app_status"; //- history table aproval status
    $stageColNmHistory = "stage_no"; //- history table stage no
    //$typefield='having_wu'; //- If we retrieve any type of data from the table, then we can use it. 
    $typefield = "";
    $typevalue = '';
    $amntfield = '';
    $sub_prjvar = 'spj_id';
    $orgnid = 'org_id';
    $group_id_name = 'group_id';
    $pending_count = gettotal_pendingcount($con, $table, $field, $field2, $menuid, $sub_prjvar, $crt_empid, $historytable, $typefield, $typevalue, $historytable, $dtlsrefidcol, $dtlsapprovercol, $dtlsstatuscol, $tblid, $amntfield, $stageColNmHistory, $orgnid,$group_id_name);

    if ($pending_count[0] > 0) {
        $pend_cunt = $pending_count[0];
    } else {
        $pend_cunt = 0;
        
    }
    return $pend_cunt;
}

// function D2Cjo_hold($con, $sessionid) {
//     $sessionid = $_SESSION['ERP_SESS_ID'];
//     $hold = mysqli_query($con, "SELECT id FROM prj_d2c_dpr_work WHERE `approval_by` = '$sessionid' AND `app_status` = '4'");
//     $tot_hold = mysqli_num_rows($hold);
//     return $tot_hold;  
// }
function projectD2Cwork($con, $sessionid)
{
    $d2cPending = D2Cjo_pend($con, $sessionid);
    //$d2cHold    = D2Cjo_hold($con, $sessionid);

    $totalhold =  $d2cPending ;
    return $totalhold;
}
function projectadjwork($con)
{

    $app_pending = mysqli_query($con, "SELECT x.*, pv.vendor_name AS vendname,p.id as pjid, p.pname, sp.spname,spbr.id as bmid, spbr.sub_bms,spbr.alias_name, m.fullname, r.fullname as resp, pdw.id as xid, pdw.app_status, pdw.stage, pdw.report_submit_by, pdw.created_on, pdw.approved_by FROM prj_adj_job_subwork x LEFT JOIN prj_adj_job_dpr_work pdw ON pdw.unique_id = x.unique_id LEFT JOIN mstr_emp m ON m.id = pdw.report_submit_by LEFT JOIN mstr_emp r ON r.id = x.resp_name LEFT JOIN prj_vendor pv ON pv.id = x.vendor_name LEFT JOIN prj_project p ON p.id = x.project_name LEFT JOIN prj_subproject sp ON sp.id = x.sub_prj_id LEFT JOIN prj_sub_bms_rate spbr ON spbr.id = x.sub_work  WHERE x.id != ''  AND pdw.app_status IN ( '0','2')  ORDER BY x.`id` DESC");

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
        $request_amount = '';
        $hstg_nm = "stage_no";
        $dtlsapprovercol = "approved_by";
        // $employeeid = getapprover($con, $menuid, $stage_no, $stat, $project_id, $subproj_id, $deptid, $request_amount, $empid);
        $employeeid = getapprover($con, $menuid, $stage_no, $stat, $project_id, $subproj_id, $deptid, $request_amount, $empid, $table, $fieldname, $refid, $refcolmn, $hstg_nm, $dtlsapprovercol);

        $approver_array[] = $employeeid;
        $approver_values = explode(',', $approver_array[0]);

        if (in_array($sessionid, $approver_values)) {
            $pcount++;
        }
    }
    $hold = mysqli_query($con, "SELECT x.id, pdw.id as xid, pdw.app_status, pdw.stage, pdw.report_submit_by, pdw.created_on, pdw.approved_by FROM prj_adj_job_subwork x LEFT JOIN prj_adj_job_dpr_work pdw ON pdw.unique_id = x.unique_id WHERE x.id != ''  AND pdw.app_status = '4'  ORDER BY x.`id` DESC ");
    $total_hold = mysqli_num_rows($hold);
    $total_count = $pcount + $total_hold;
    return $total_count;
}
function wpreport($con){
    $sessionid = $_SESSION['ERP_SESS_ID'];
    $menulink_url = 'project/panel/work_update/wp_approver_list.php';
    $menuid = getMenuById($con, $menulink_url); // provide menu id
    $query = "SELECT DISTINCT x.apprv_stage,x.approve,x.report_submit_by,p.project_name,p.sub_prj_id,x.id AS main_id FROM `prj_dpr_work` x INNER JOIN `prj_dpr_subwork` p ON x.`unique_id` = p.`unique_id` INNER JOIN `prj_dpr_aprrove` s ON x.`unique_id` = s.`prjm_id` AND x.id=s.dpr_id WHERE x.`status`='1' AND x.`approve` IN ('0','2') AND x.having_wu='Yes' GROUP BY x.id ORDER BY x.`id` DESC";
    $result = mysqli_query($con, $query);
    $pendingcunt = 0;
 while ($fetchp = mysqli_fetch_object($result)) {
        $approve = $fetchp->approve;
        $placed_by = $fetchp->report_submit_by;
        $deptid = getdeptid($con, $placed_by); //-department id 
        $histrytable = "prj_dpr_aprrove";
        $history_fornid = "dpr_id";
        $maintbl_id = $fetchp->main_id; // - main table id
        $histry_apvlid = "approve_by"; //= history table id apprval id 
        $histry_act_status = 'status'; //= history table status column name
        $stgnm_hstry = "apvl_stage";
        $approver = getapprover($con, $menuid,$fetchp->apprv_stage,$approve,$fetchp->project_name,$fetchp->sub_prj_id,$deptid,"",$placed_by,$histrytable,$history_fornid,$maintbl_id,$histry_act_status,$stgnm_hstry,$histry_apvlid);
        $approvers_array = explode(",", $approver);
        if (in_array($sessionid, $approvers_array)) {
            $pendingcunt++;
        }
    }
    return $pendingcunt; // Add this return statement
    //return 0;
   }
function unblock_jo($con, $sessionid)
{
    $app_pending = mysqli_query($con, "SELECT x.*, mt.jondt, mt.dt, mt.uniqval, mt.ref_expcted_date, mt.job_req_no, mt.joborder_type, mt.orgn, mt.proj_id, m.fullname, p.ptype, p.pname, pv.vendor_name, d.sub_proj_id, d.bm, GROUP_CONCAT(DISTINCT sp.spname ORDER BY sp.spname SEPARATOR ' , ') AS subprjname, o.organisation 
    FROM prj_joborder_req_block x 
    LEFT JOIN prj_joborder_req mt ON mt.jon = x.jon AND mt.id = x.joborder_id  
    LEFT JOIN mstr_emp m ON m.id = x.unblock_created_by 
    LEFT JOIN prj_project p ON p.id = mt.proj_id 
    LEFT JOIN prj_vendor pv ON pv.id = mt.vendor 
    LEFT JOIN prj_joborder_req_dtls d ON d.uniqcode = mt.uniqval 
    LEFT JOIN prj_subproject sp ON sp.id = d.sub_proj_id 
    LEFT JOIN prj_organisation o ON o.id = mt.orgn 
    WHERE x.jon != '' AND x.req_type='UNBLOCK' AND x.unblock_app_status IN ('0','2')  
    GROUP BY mt.uniqval 
    ORDER BY x.id DESC");

    $url = "project/panel/job_order_details/unblock_jo/all_unblock_jo_list.php?lo_type=pending";
    $menuid = getMenuById($con, $url);
    $pcount = 0;

    while ($fetch = mysqli_fetch_object($app_pending)) {
        // Overwriting passed param — you may want to fix this
        $sessionid = $_SESSION['ERP_SESS_ID'];

        $stat = $fetch->unblock_app_status;
        $stage_no = $fetch->unblock_stage;
        $dt = $fetch->unblock_created_on;
        $datefomat = getdateformat($con);
        $dts = date($datefomat, strtotime($dt));

        $table = "prj_joborder_req_block_history";
        $fieldname = "prjo_id";
        $refid = $fetch->id;
        $refcolmn = "app_status";
        $getfield = "stage_remark";
        $empid = $fetch->unblock_created_by;
        $deptid = getdeptid($con, $empid);
        $project_id = $fetch->proj_id;
        $subproj_id = $fetch->sub_proj_id;
        $request_amount = '';
        $hstg_nm = "stage_no";
        $dtlsapprovercol = "approve_by";
        $org_id = $fetch->orgn;

        $employeeid = getapprover($con, $menuid, $stage_no, $stat, $project_id, $subproj_id, $deptid, $request_amount, $empid, $table, $fieldname, $refid, $refcolmn, $hstg_nm, $dtlsapprovercol, $org_id);

        $approver_array[] = $employeeid;
        $approver_values = explode(',', $approver_array[0]);

        if (in_array($sessionid, $approver_values)) {
            $pcount++;
        }
    }

    // $hold = mysqli_query($con, "SELECT x.id FROM prj_joborder_req_block x WHERE x.jon != '' AND x.req_type='UNBLOCK' AND x.unblock_app_status='4' AND x.unblock_approve_by='$sessionid'");
    // $total_hold = mysqli_num_rows($hold);

    $total_jo_pending = $pcount;

    return $total_jo_pending;
}
function block_jo($con, $sessionid)
{
    $app_pending = mysqli_query($con, "
    SELECT 
        x.*, mt.jondt, mt.dt, mt.uniqval, mt.ref_expcted_date, mt.job_req_no, 
        mt.joborder_type, mt.orgn, mt.proj_id, 
        m.fullname, p.ptype, p.pname, 
        pv.vendor_name, d.sub_proj_id, d.bm, 
        GROUP_CONCAT(DISTINCT sp.spname ORDER BY sp.spname SEPARATOR ' , ') AS subprjname,
        o.organisation 
    FROM 
        prj_joborder_req_block x 
        LEFT JOIN prj_joborder_req mt ON mt.jon = x.jon AND mt.id = x.joborder_id  
        LEFT JOIN mstr_emp m ON m.id = x.block_created_by 
        LEFT JOIN prj_project p ON p.id = mt.proj_id 
        LEFT JOIN prj_vendor pv ON pv.id = mt.vendor 
        LEFT JOIN prj_joborder_req_dtls d ON d.uniqcode = mt.uniqval 
        LEFT JOIN prj_subproject sp ON sp.id = d.sub_proj_id 
        LEFT JOIN prj_organisation o ON o.id = mt.orgn 
    WHERE 
        x.jon != '' 
        AND x.req_type = 'BLOCK'  
        AND x.block_app_status IN ('0','2') 
    GROUP BY 
        mt.uniqval  
    ORDER BY 
        x.id DESC
");

    $url = "project/panel/job_order_details/block_jo/all_block_jo_list.php?lo_type=pending";
    $menuid = getMenuById($con, $url);

    $pcount = 0;
    $sessionid = $_SESSION['ERP_SESS_ID'];
    $dateFormat = getdateformat($con); // e.g., D-M-Y

    while ($fetch = mysqli_fetch_object($app_pending)) {
        $status = $fetch->block_app_status;
        $stage_no = $fetch->block_stage;
        $created_on = date($dateFormat, strtotime($fetch->block_created_on));
        $project_id = $fetch->proj_id;
        $subproj_id = $fetch->sub_proj_id;
        $empid = $fetch->block_created_by;
        $deptid = getdeptid($con, $empid);
        $org_id = $fetch->orgn;

        // Approval Matrix Info
        $table = "prj_joborder_req_block_history";
        $fieldname = "prjo_id";
        $refid = $fetch->id;
        $refcolmn = "app_status";
        $hstg_nm = "stage_no";
        $dtlsapprovercol = "approve_by";
        $request_amount = ''; // not used

        $approvers = getapprover(
            $con,
            $menuid,
            $stage_no,
            $status,
            $project_id,
            $subproj_id,
            $deptid,
            $request_amount,
            $empid,
            $table,
            $fieldname,
            $refid,
            $refcolmn,
            $hstg_nm,
            $dtlsapprovercol,
            $org_id
        );

        $approver_ids = explode(',', $approvers);
        if (in_array($sessionid, $approver_ids)) {
            $pcount++;
        }
        $total_jo_pending = $pcount;

        return $total_jo_pending;
    }
}
// ----- project basematerial pending------
function basematerial_pend($con, $sessionid)
{
    $menulink_url = 'project/panel/mng_basematerial/prj_mtrl_apprv_list.php';
    $menuid = getMenuById($con, $menulink_url); // provide menu id
    $sessionid = $_SESSION['ERP_SESS_ID'];
    //---pending count 
    $table = 'prj_basematerial'; //- main table name
    $tblid = 'id'; //- main table id Column
    $field = 'apval_status'; //- main table approval status 
    $field2 = 'stage_no'; //- main table stage no 
    $crt_empid = "created_by"; //- main table created by 
    $historytable = "prj_basematerial_hist"; //- history table 
    $dtlsrefidcol = "bsmtrl_id"; //- history table parent id
    $dtlsapprovercol = "apprvl_by"; //- history table approval id
    $dtlsstatuscol = "apv_status"; //- history table aproval status
    $stageColNmHistory = "apprv_stage"; //- history table stage no
    //$typefield='having_wu'; //- If we retrieve any type of data from the table, then we can use it. 
    $typefield = "";
    $typevalue = '';
    $amntfield = '';
    $sub_prjvar = 'subprj_id';
    $orgnid = 'orgn_id';
    $pending_count = gettotal_pendingcount($con, $table, $field, $field2, $menuid, $sub_prjvar, $crt_empid, $historytable, $typefield, $typevalue, $historytable, $dtlsrefidcol, $dtlsapprovercol, $dtlsstatuscol, $tblid, $amntfield, $stageColNmHistory, $orgnid);

    if ($pending_count[0] > 0) {
        $pend_cunt = $pending_count[0];
    } else {
        $pend_cunt = 0;
    }
    return $pend_cunt;
}
// ----- project material pending------
function basematerial_hold($con, $sessionid)
{
    $sessionid = $_SESSION['ERP_SESS_ID'];
    $hold = mysqli_query($con, "SELECT id FROM prj_basematerial WHERE status = '1' AND `approval_by` = '$sessionid' AND `apval_status` = '4'");
    $tot_hold = mysqli_num_rows($hold);
    return $tot_hold;
}
function total_mtrl($con, $sessionid)
{
    $materialPending = basematerial_pend($con, $sessionid);
    $materialHold    = basematerial_hold($con, $sessionid);

    $totalbasematerial =  $materialPending + $materialHold;
    return $totalbasematerial;
}
// ----- project assignment material pending------
function assignmaterial_pend($con, $sessionid) {
     $menulink_url = 'project/panel/material_assignment/mtrl_assign_apprv_list.php';
    $menuid = getMenuById($con, $menulink_url); // provide menu id
    $sessionid = $_SESSION['ERP_SESS_ID'];
    //---pending count 
    $table = 'prj_assign_mtrl'; //- main table name
    $tblid = 'id'; //- main table id Column
    $field = 'apval_status'; //- main table approval status 
    $field2 = 'stage_no'; //- main table stage no 
    $crt_empid = "created_by"; //- main table created by 
    $historytable = "prj_assign_mtrl_hist"; //- history table 
    $dtlsrefidcol = "mtrl_id"; //- history table parent id
    $dtlsapprovercol = "aprvl_by"; //- history table approval id
    $dtlsstatuscol = "apvl_status"; //- history table aproval status
    $stageColNmHistory = "aprvl_stage"; //- history table stage no
    //$typefield='having_wu'; //- If we retrieve any type of data from the table, then we can use it. 
    $typefield = "";
    $typevalue = '';
    $amntfield = '';
    $sub_prjvar = 'subprj_id';
    $orgnid = 'orgn_id';
    $pending_count = gettotal_pendingcount($con, $table, $field, $field2, $menuid, $sub_prjvar, $crt_empid, $historytable, $typefield, $typevalue, $historytable, $dtlsrefidcol, $dtlsapprovercol, $dtlsstatuscol, $tblid, $amntfield, $stageColNmHistory, $orgnid);

    if ($pending_count[0] > 0) {
        $pend_cunt = $pending_count[0];
    } else {
        $pend_cunt = 0;
        
    }
    return $pend_cunt;
}
// ----- project materialassignment pending------
function assignmaterial_hold($con, $sessionid) {
    $sessionid = $_SESSION['ERP_SESS_ID'];
    $hold = mysqli_query($con, "SELECT id FROM prj_assign_mtrl WHERE status = '1' AND `approval_by` = '$sessionid' AND `apval_status` = '4'");
    $tot_hold = mysqli_num_rows($hold);
    return $tot_hold;  
}
function total_assignmtrl($con, $sessionid)
{
    $assignmtrlPending = assignmaterial_pend($con, $sessionid);
    $assignmtrlHold    = assignmaterial_hold($con, $sessionid);

    $totalassignmaterial =  $assignmtrlPending + $assignmtrlHold;
    return $totalassignmaterial;
}

function editmaterial_pend($con, $sessionid) {
     $menulink_url = 'project/panel/material_assignment/mtrl_assign_apprv_list.php';
    $menuid = getMenuById($con, $menulink_url); // provide menu id
    $sessionid = $_SESSION['ERP_SESS_ID'];
    //---pending count 
    $table = 'prj_edt_assign_mtrl'; //- main table name
    $tblid = 'id'; //- main table id Column
    $field = 'apval_status'; //- main table approval status 
    $field2 = 'stage_no'; //- main table stage no 
    $crt_empid = "created_by"; //- main table created by 
    $historytable = "prj_assign_mtrl_hist"; //- history table 
    $dtlsrefidcol = "edit_mtrl_id"; //- history table parent id
    $dtlsapprovercol = "aprvl_by"; //- history table approval id
    $dtlsstatuscol = "apvl_status"; //- history table aproval status
    $stageColNmHistory = "aprvl_stage"; //- history table stage no
    //$typefield='having_wu'; //- If we retrieve any type of data from the table, then we can use it. 
    $typefield = "";
    $typevalue = '';
    $amntfield = '';
    $sub_prjvar = 'subprj_id';
    $orgnid = 'orgn_id';
    $pending_count_edt = gettotal_pendingcount($con, $table, $field, $field2, $menuid, $sub_prjvar, $crt_empid, $historytable, $typefield, $typevalue, $historytable, $dtlsrefidcol, $dtlsapprovercol, $dtlsstatuscol, $tblid, $amntfield, $stageColNmHistory, $orgnid);

    if ($pending_count_edt[0] > 0) {
        $pend_cunt_edt = $pending_count_edt[0];
    } else {
        $pend_cunt_edt = 0;
        
    }
    return $pend_cunt_edt;
}
function editmaterial_hold($con, $sessionid) {
    $sessionid = $_SESSION['ERP_SESS_ID'];
    $hold = mysqli_query($con, "SELECT id FROM prj_edt_assign_mtrl WHERE status = '1' AND `approval_by` = '$sessionid' AND `apval_status` = '4'");
    $tot_hold = mysqli_num_rows($hold);
    return $tot_hold;  
}
function total_editassignmtrl($con, $sessionid)
{
    $editmtrlPending = editmaterial_pend($con, $sessionid);
    $editmtrlHold    = editmaterial_hold($con, $sessionid);

    $totaleditmaterial =  $editmtrlPending + $editmtrlHold;
    return $totaleditmaterial;
}
// ----- project jo acceptance pending------
function joacept_pend($con, $sessionid) {
    $menulink_url = 'project/panel/job_order_details/jo_acceptance/jo_acceptance_aprvl_list.php';
    $menuid = getMenuById($con, $menulink_url); // provide menu id
    $sessionid = $_SESSION['ERP_SESS_ID'];
    //---pending count 
    $table = 'prj_jo_aceptnc'; //- main table name
    $tblid = 'id'; //- main table id Column
    $field = 'apval_status'; //- main table approval status 
    $field2 = 'stage_no'; //- main table stage no 
    $crt_empid = "created_by"; //- main table created by 
    $historytable = "prj_jo_aceptnc_hist"; //- history table 
    $dtlsrefidcol = "joaccept_id"; //- history table parent id
    $dtlsapprovercol = "apprvl_by"; //- history table approval id
    $dtlsstatuscol = "apv_status"; //- history table aproval status
    $stageColNmHistory = "apprv_stage"; //- history table stage no
    //$typefield='having_wu'; //- If we retrieve any type of data from the table, then we can use it. 
    $typefield = "";
    $typevalue = '';
    $amntfield = '';
    $sub_prjvar = 'sprj_id';
    $orgnid = 'org_id';
    $group_id_name = 'group_id';
    $pending_count = gettotal_pendingcount($con, $table, $field, $field2, $menuid, $sub_prjvar, $crt_empid, $historytable, $typefield, $typevalue, $historytable, $dtlsrefidcol, $dtlsapprovercol, $dtlsstatuscol, $tblid, $amntfield, $stageColNmHistory, $orgnid,$group_id_name);

    if ($pending_count[0] > 0) {
        $pend_cunt = $pending_count[0];
    } else {
        $pend_cunt = 0;
        
    }
    return $pend_cunt;
}

// ----- project Manpower Assignment pending------
function manpwr_asign($con, $sessionid) {
    $maintable = "prj_manpower_temp";
    $field = 'status';
    $field2 = 'stage';
    $url = "project/panel/manpower_assignment/mypnd_manpwr_asign.php";
    $menuid = getMenuById($con, $url);
    $sub_prjvar = 'sub_prj';
    $created_by = 'created_by';
    $histrytable = "prj_manpwr_hist_temp";
    $typefield = '';
    $typevalue = '';
    $dtlstable = "prj_manpwr_hist_temp";
    $dtlsrefidcol = 'par_id';
    $dtlsapprovercol = 'created_by';
    $dtlsstatuscol = 'status';
    $tblid = 'id';
    $amntfield = '';
    $stageColNmHistory = 'stage';
    $orgnid_nm = 'orgn_name';
    $group_id_nm = 'group_id';

    $pending_count = gettotal_pendingcount($con, $maintable, $field, $field2, $menuid, $sub_prjvar, $created_by, $histrytable, $typefield, $typevalue, $histrytable, $dtlsrefidcol, $dtlsapprovercol, $dtlsstatuscol, $tblid, $amntfield, $stageColNmHistory, $orgnid_nm, $group_id_nm);

    if ($pending_count[0] > 0) {
        $pcount = $pending_count[0];
    } else {
        $pcount = 0;
    }


    $query = "SELECT pm.*, y.id AS order_id, y.unique_id AS order_unique_id, y.project_name, y.orgn_name, y.pono, y.loa_date, y.received_date, y.close_date, x.pname, z.sp_name, a.spname, pm_emp.fullname AS project_manager_name, pc_emp.fullname AS project_coordinator_name, se_emp.fullname AS site_employee_name, cl_emp.fullname AS coordination_lead_name, hocp_emp.fullname AS hocp_name, crt_emp.fullname AS crt_by_name FROM prj_manpower_temp pm INNER JOIN (SELECT prj_id, MAX(id) AS latest_id FROM prj_manpower_temp GROUP BY prj_id) latest ON pm.prj_id = latest.prj_id AND pm.id = latest.latest_id INNER JOIN prj_order y ON pm.prj_id = y.id INNER JOIN prj_project x ON x.id = y.project_name INNER JOIN prj_order_details z ON y.unique_id = z.unique_id INNER JOIN prj_subproject a ON z.sp_name = a.id LEFT JOIN mstr_emp pm_emp ON pm.project_manager = pm_emp.id LEFT JOIN mstr_emp crt_emp ON pm.created_by = crt_emp.id LEFT JOIN mstr_emp pc_emp ON pm.project_crdntr = pc_emp.id LEFT JOIN mstr_emp se_emp ON pm.site_empl = se_emp.id LEFT JOIN mstr_emp cl_emp ON pm.crdntr_lead = cl_emp.id LEFT JOIN mstr_emp hocp_emp ON pm.hocp = hocp_emp.id WHERE y.status = '1' AND y.approve_status = '1' AND pm.approved_by = '$sessionid' AND  pm.status = '4'";
    $result = mysqli_query($con, $query);
    $hld = mysqli_num_rows($result);
    return $pcount + $hld; 
}

    

   

// ----- project jo acceptance hold------
function joacept_hold($con, $sessionid) {
    $sessionid = $_SESSION['ERP_SESS_ID'];
    $hold = mysqli_query($con, "SELECT id FROM prj_jo_aceptnc WHERE status = '1' AND `approval_by` = '$sessionid' AND `apval_status` = '4'");
    $tot_hold = mysqli_num_rows($hold);
    return $tot_hold;  
}
function total_joacceptance($con, $sessionid)
{
    $joacceptancePending = joacept_pend($con, $sessionid);
    $joacceptanceHold    = joacept_hold($con, $sessionid);

    $totaljoaceptance =  $joacceptancePending;
    return $totaljoaceptance;
}



function projtotall($con, $jobapp)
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
    //$draw = draw($con, $drawapp);
    $creditl = criditlimit($con);
    $villqty = villqty($con);
    $prjvaluation = prjvaluation($con);
    $matreqst = matreqst($con);
    $matissue = matissue($con, $sessionid);

    $matgodown = matrtn_godown($con,$sessionid);
    //$matsupplier = matrtn_sup($con,$sessionid) + mypendingreccount($con, $sessionid) + mypendinghldcount($con, $sessionid);
    $matstore_dispatch = matstore_dispatch($con);
    $orderdetails = order($con);
    $venderassign = venderassign($con, $sessionid);
    $bomapproval = bomapproval($con);
    $localpur = localpur($con);
    $projectdprallpending = projectdprallpending($con);
    $projectadjwork = projectadjwork($con);
    $projectD2Cwork =projectD2Cwork($con,$sessionid);
   // $job_orderrecheck = job_orderrecheck($con);
    $unblock_jo = unblock_jo($con, $sessionid);
    $block_jo = block_jo($con, $sessionid);
    $total_mtrl = total_mtrl($con, $sessionid);
    $orderRreciptUpdt_all = orderRreciptUpdate($con);
    $wpreport = wpreport($con, $sessionid);
    $total_assignmtrl = total_assignmtrl($con, $sessionid);
    $total_editassignmtrl = total_editassignmtrl($con, $sessionid);
    $total_joacceptance = total_joacceptance($con, $sessionid);
    $manpwr_asign = manpwr_asign($con, $sessionid);
   $total_additional_subbms = total_additional_subbms($con, $sessionid);
   $total_additional_bms = total_additional_bms($con, $sessionid);
    $getprotot = $projectD2Cwork+$wpreport + $job_order + $bms + $subbms + $proc + $vendr + $projectdprallpending + $adtnlvendr + $rglrvendr +  $creditl + $villqty + $prjvaluation + $matreqst + $job_ordercan + $matissue + $matgodown + $matstore_dispatch + $orderdetails + $venderassign + $bomapproval + $localpur  + $projectadjwork + $orderRreciptUpdt_all + $unblock_jo + $block_jo + $total_mtrl + $total_assignmtrl+$total_editassignmtrl+$total_joacceptance+$manpwr_asign+$total_additional_bms+$total_additional_subbms;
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
   /* $url = 'hr/managemanpower_approvallist_new.php';
    $menuid = getMenuById($con, $url);
    $cntpendingaprvmanp = gettotal_pendingcount($con, 'hr_manpower_requisition', 'apprv_status', 'aprove_stage', $menuid, '', 'req_meb_id', 'hr_manpowerreq_message');
    $pendingaprvrwcntmanp = $cntpendingaprvmanp[0];*/
    $pendingaprvrwcntmanp=0;//This assignment due to dev server merge issue with dynamic approval.the upper sections are updated soon.
    return $pendingaprvrwcntmanp;
}

function ttl_cancelmanpreqaprv($con, $sessionid)
{
    /*$url = 'hr/recruiter_assignment.php';
    $menuid = getMenuById($con, $url);
    $cntcancelpendingaprvmanp = gettotal_pendingcount($con, 'manpower_recruiter_assignment', 'cancel_aprval_status', 'stage_no', $menuid, '', 'cancel_by', 'mnpwr_recruiter_assn_hstry');
    $cancelpendingaprvrwcntmanp = $cntcancelpendingaprvmanp[0];*/
$cancelpendingaprvrwcntmanp=0;//This assignment due to dev server merge issue with dynamic approval.the upper sections are updated soon.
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
function ttl_onboardaprv($con, $sessionid)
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
function ttl_docvrfyaprv($con, $sessionid)
{
    $maintable = "hr_employee_service_register";
    $histrytable = "hr_employee_service_register_approval";
    $status = "app_status";
    $stage = "stage_no";
    $created_by = "verified_by";
    $url = "hr/doc_verification/pending_for_approval.php?tab_id=pending";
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
    $url = "hr/pti_assignment/increment_allrequest.php?apprv=1&form_type=P";
    $menuid = getMenuById($con, $url);
    $table = "hr_assignment_promotion_archive_new";                                /// main table name
    $field = "status_action";                                                      /////  main table status
    $field2 = "stage_no";                                                          ///// main table stage no
    $subproj_id = "subprj_id";                                                     ///// main table sub project
    $raised_by = "created_by";                                                     /////  main table raised by idt;
    $histtable = "hr_assignment_promotion_archive_history_details";                /// history table
    $typefield = "";
    $typevalue = "";
    $dtlstable = $histtable;                                                      /// history table
    $dtlsrefidcol = "pti_id";                                                    /// parent id column name in details table
    $dtlsapprovercol = "created_by";                                             //// approver id colunm name in history table
    $dtlsstatuscol  = "act_status";                                              ///// history table status colunm name
    $tblid = "id";                                                               ///// main table primary key
    $amntfield = "";
    $stageColNmHistory = "act_stageno";
    $orgnid_nm = "org_nm";
    $group_id_col = "group_id";

    $total_results_pending = gettotal_pendingcount($con, $table, $field, $field2, $menuid, $subproj_id, $raised_by, $histtable, $typefield, $typevalue, $dtlstable, $dtlsrefidcol, $dtlsapprovercol, $dtlsstatuscol, $tblid, $amntfield, $stageColNmHistory, $orgnid_nm,$group_id_col);

    return $total_results_pending[0];
}
function ttl_promowthtrans($con, $sessionid)
{
   $url = "hr/pti_assignment/increment_allrequest.php?apprv=1&form_type=PT";
    $menuid = getMenuById($con, $url);
    $table = "hr_assignment_promotion_archive_new";                                /// main table name
    $field = "status_action";                                                      /////  main table status
    $field2 = "stage_no";                                                          ///// main table stage no
    $subproj_id = "subprj_id";                                                     ///// main table sub project
    $raised_by = "created_by";                                                     /////  main table raised by idt;
    $histtable = "hr_assignment_promotion_archive_history_details";                /// history table
    $typefield = "";
    $typevalue = "";
    $dtlstable = $histtable;                                                      /// history table
    $dtlsrefidcol = "pti_id";                                                    /// parent id column name in details table
    $dtlsapprovercol = "created_by";                                             //// approver id colunm name in history table
    $dtlsstatuscol  = "act_status";                                              ///// history table status colunm name
    $tblid = "id";                                                               ///// main table primary key
    $amntfield = "";
    $stageColNmHistory = "act_stageno";
    $orgnid_nm = "org_nm";
    $group_id_col = "group_id";

    $total_results_pending = gettotal_pendingcount($con, $table, $field, $field2, $menuid, $subproj_id, $raised_by, $histtable, $typefield, $typevalue, $dtlstable, $dtlsrefidcol, $dtlsapprovercol, $dtlsstatuscol, $tblid, $amntfield, $stageColNmHistory, $orgnid_nm,$group_id_col);

    return $total_results_pending[0];
}
function ttl_transfer($con, $sessionid)
{
     $url = "hr/pti_assignment/increment_allrequest.php?apprv=1&form_type=T";
    $menuid = getMenuById($con, $url);
    $table = "hr_assignment_promotion_archive_new";                                /// main table name
    $field = "status_action";                                                      /////  main table status
    $field2 = "stage_no";                                                          ///// main table stage no
    $subproj_id = "subprj_id";                                                     ///// main table sub project
    $raised_by = "created_by";                                                     /////  main table raised by idt;
    $histtable = "hr_assignment_promotion_archive_history_details";                /// history table
    $typefield = "";
    $typevalue = "";
    $dtlstable = $histtable;                                                      /// history table
    $dtlsrefidcol = "pti_id";                                                    /// parent id column name in details table
    $dtlsapprovercol = "created_by";                                             //// approver id colunm name in history table
    $dtlsstatuscol  = "act_status";                                              ///// history table status colunm name
    $tblid = "id";                                                               ///// main table primary key
    $amntfield = "";
    $stageColNmHistory = "act_stageno";
    $orgnid_nm = "org_nm";
    $group_id_col = "group_id";

    $total_results_pending = gettotal_pendingcount($con, $table, $field, $field2, $menuid, $subproj_id, $raised_by, $histtable, $typefield, $typevalue, $dtlstable, $dtlsrefidcol, $dtlsapprovercol, $dtlsstatuscol, $tblid, $amntfield, $stageColNmHistory, $orgnid_nm,$group_id_col);

    return $total_results_pending[0];
}
function ttl_pti($con, $sessionid)
{
    $url = "hr/pti_assignment/increment_allrequest1.php?apprv=1";
    $menuid = getMenuById($con, $url);
    $table = "hr_assignment_promotion_archive_new";                                /// main table name
    $field = "status_action";                                                      /////  main table status
    $field2 = "stage_no";                                                          ///// main table stage no
    $subproj_id = "subprj_id";                                                     ///// main table sub project
    $raised_by = "created_by";                                                     /////  main table raised by idt;
    $histtable = "hr_assignment_promotion_archive_history_details";                /// history table
    $typefield = "";
    $typevalue = "";
    $dtlstable = $histtable;                                                      /// history table
    $dtlsrefidcol = "pti_id";                                                    /// parent id column name in details table
    $dtlsapprovercol = "created_by";                                             //// approver id colunm name in history table
    $dtlsstatuscol  = "act_status";                                              ///// history table status colunm name
    $tblid = "id";                                                               ///// main table primary key
    $amntfield = "";
    $stageColNmHistory = "act_stageno";
    $orgnid_nm = "org_nm";
    $group_id_col = "group_id";

    $total_results_pending = gettotal_pendingcount($con, $table, $field, $field2, $menuid, $subproj_id, $raised_by, $histtable, $typefield, $typevalue, $dtlstable, $dtlsrefidcol, $dtlsapprovercol, $dtlsstatuscol, $tblid, $amntfield, $stageColNmHistory, $orgnid_nm,$group_id_col);

    return $total_results_pending[0];
}
function ttl_pticnt($con, $sessionid)
{
    $ttlprmtn = ttl_promotion($con, $sessionid);
    $promowthtrns = ttl_promowthtrans($con, $sessionid);
    $trans = ttl_transfer($con, $sessionid);
    $pti = ttl_pti($con, $sessionid);

    return $ttlprmtn + $promowthtrns + $trans + $pti;
}

function ttl_taxdeduct($con, $sessionid)
{
    if (in_array($_SESSION['ERP_SESS_ID'], array("312", "74"))) {
        $taxdeductresult = mysqli_query($con, "SELECT x.*, y.sname, z.subtypenm, a.fullname FROM `hr_tax_deduction_master_basic_info` x,`prj_state` y,`fin_grouping_subtype` z, `mstr_emp` a WHERE x.state=y.id AND x.subtype=z.id AND x.status='1' AND x.created_by=a.id AND x.`approve_status`='0'");
        $taxdeductresultcnt = mysqli_num_rows($taxdeductresult);
    }
    return $taxdeductresultcnt;
}
function ttl_loanadv($con, $depts, $sessionid, $h_levels, $supadm)
{
/*
    $sessionid = $_SESSION['ERP_SESS_ID'];
    $maintable = "hr_advanceloan_request";
    $histrytable = "hr_advanceloan_request_history";
    $status = "app_status";
    $stage = "stage";
    $created_by = "fullname_id";
    $url = "hr/loan_advance/loan_listing_approve_user.php?lo_type=pending";
    $menuid = getMenuById($con, $url);
    $pending_count = gettotal_pendingcount($con, $maintable, $status, $stage, $menuid, '', $created_by, $histrytable,'','','','','','','','','','','');
    //gettotal_pendingcount($con, $table, $field, $field2, $menuid, $sub_prjvar = '', $crt_empid = '', $historytable = '', $typefield = "", $typevalue = "", $dtlstable = "", $dtlsrefidcol = "", $dtlsapprovercol = "", $dtlsstatuscol = "", $tblid = "", $amntfield = "", $amntfield = '', $orgnid_nm = '', $group_id_nm = '')

    if ($pending_count[0] > 0) {
        $pcount = $pending_count[0];
    } else {
        $pcount = 0;
    }
    $result_Hold = mysqli_query($con, "SELECT x.*, y.fullname, z.organisation, k.dept_name, l.lname FROM `hr_advanceloan_request` x,`mstr_emp` y,`prj_organisation` z,`hr_department` k,`hr_location` l WHERE x.fullname_id=y.id AND x.org_id=z.id AND x.department_id=k.id AND x.location_id=l.id AND x.app_status=4 AND x.appr_by = '$sessionid'");
    $total_Hold = mysqli_num_rows($result_Hold);


    $total = $pcount + $total_Hold;
*/
    return 0;
}

function ttl_salaryadv($con, $sessionid)
{
  
                        $url               = "hr/salary_advance/hr_earlysalary_approval.php?tab=pending";
                        $menuid            = getMenuById($con, $url);
                        $table             = "hr_earlysalary_request";                            /// main table name
                        $field             = "appr_status";                                       /////  main table status
                        $field2            = "appr_stage";                                        ///// main table stage no
                        $subproj_id        = "subj_id";                                           ///// main table sub project
                        $raised_by         = "fullname_id";                                       /////  main table raised by idt;
                        $histtable         = "hr_earlysalary_history";                             /// history table
                        $typefield         = "";
                        $typevalue         = "";
                        // $dtlstable         = "hr_earlysalary_history";                             /// history table
                        $dtlsrefidcol      = "earlysalary_id";                                    /// parent id column name in details table
                        $dtlsapprovercol   = "created_by";                                         //// approver id colunm name in history table
                        $dtlsstatuscol     = "app_status";                                        ///// history table status colunm name
                        $tblid             = "id";                                                  ///// main table primary key
                        $amntfield         = "esal_amount";
                        $stageColNmHistory = "app_stageno";
                        $orgnid_nm         = "org_id";
                        $group_id_col      = "group_id";

                        $total_results_pending = gettotal_pendingcount($con, $table, $field, $field2, $menuid, $subproj_id, $raised_by, $histtable, $typefield, $typevalue, $histtable, $dtlsrefidcol, $dtlsapprovercol, $dtlsstatuscol, $tblid, $amntfield, $stageColNmHistory, $orgnid_nm, $group_id_col);

                        if ($total_results_pending[0] > 0) {
                           $pend_cunt = $total_results_pending[0];
                        } else {
                           $pend_cunt = 0;
                        }
    return $pend_cunt;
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
        $url = "hr/deduction/manage_deduction.php?mstr_id=1";
        $menuid = getMenuById($con, $url);

        $query = "SELECT x.id,x.uniqueid,x.org_id,x.raise_prsn,x.month,x.loc_id,x.deduction_id,x.approval_status,x.approval_stage,x.project,x.sub_project,k.lname,l.organisation,y.amount,y.rchk_amount,y.verified_amount,y.appr_amount,z.fullname FROM hr_monthly_deduction x, hr_monthly_deduction_list y, hr_location k, prj_organisation l, mstr_emp z WHERE x.uniqueid=y.uniqueid AND x.loc_id=k.id AND x.org_id=l.id AND x.deduction_id = '$fetch1->id' AND (x.approval_status= '0' OR x.approval_status= '2') AND x.raise_prsn=z.id GROUP BY x.uniqueid ORDER BY x.id DESC";

        $result = mysqli_query($con, $query);
        while ($fetchp = mysqli_fetch_object($result)) {
            $stage_no = $fetchp->approval_stage;
            $stat = $fetchp->approval_status;
            $project_id = $fetchp->project;
            $subproject_id = $fetchp->sub_project;
            $created_by = $fetchp->raise_prsn;
            $deptid = getdeptid($con, $created_by);
            $requestamt = '';
            $histry_dtls = "hr_deduction_history";
            $refcol_nm = "monthly_deduc_id";
            $rec_id = $fetchp->id;
            $stscolmn = "approval_status";
            $hstg_nm = "approval_stage";
            $dtlsapprovercol = "raise_prsn";
            $orgn_id = $fetchp->org_id;
            $group_id_col = "group_id";
            $where = "$refcol_nm = '$rec_id' ORDER BY id DESC LIMIT 1";
            $group_id_value = getDbResult($con, $group_id_col, $histry_dtls, $where);

            $approver = getapprover($con, $menuid, $stage_no, $stat, $project_id, $subproject_id, $deptid, $requestamt, $created_by, $histry_dtls, $refcol_nm, $rec_id, $stscolmn, $hstg_nm, $dtlsapprovercol, $orgn_id, $group_id_col, $group_id_value);
            $approvers_array = explode(",", $approver);
            if (in_array($sessionid, $approvers_array) && ($stat == 0 || $stat == 2)) {
                $cntapprvrs++;
            }
        }
    }
    return $cntapprvrs;
}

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
    $res = mysqli_query($con, "SELECT x.*, x.id AS x_id, z.fullname AS c_name, m.fullname AS r_name, y.id, y.lname, d.dept_name, o.organisation FROM hr_leave_app x JOIN mstr_emp z ON x.name = z.id JOIN hr_location y ON x.location = y.id JOIN hr_employee_service_register r ON x.srvc_id = r.id JOIN hr_department d ON r.department_id = d.id JOIN mstr_emp m ON r.reporting_person = m.id JOIN prj_organisation o ON r.org_nm = o.id AND x.first_approve_status IN ( '0','2')");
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
        $request_amount = '';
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
    $res = mysqli_query($con, "SELECT a.*,x.`lv_app_req`,x.`self_cnl_status`,x.`first_approve_status` AS first ,x.`stage` AS cl_stage,x.`created_by`,x.`unique_id` as x_uni,x.id as x_id,z.`fullname`, y.`id`, y.`lname` FROM `hr_leave_cancel` x,`hr_leave_app` a,`mstr_emp` z ,`hr_location` y WHERE  x.`lv_app_req`=a.`req_no` AND x.`created_by` = z.`id` AND a.`location`= y.`id` AND x.`first_approve_status` IN ('0','2')");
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
        $request_amount = '';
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

function ttl_attendance($con, $sessionid)
{
    $sessionid = $_SESSION['ERP_SESS_ID'];
    $menuurl = 'hr/attendance/hr_attendance_aprvl.php';
    $menuid = getMenuById($con, $menuurl);
    $lstmnthdt = (new DateTime('first day of last month'))->format('Y-m-d');
    $query = "SELECT m.*, z.dept_name, y.fullname, k.reporting_person, p.organisation FROM hr_attendance_mstr x, hr_department z, mstr_emp y, hr_employee_service_register k, hr_attendance_manual_mstr m, prj_organisation p WHERE m.mstr_emp_id=y.id AND p.id=k.org_nm AND x.dept=z.id AND m.srvc_reg_id=k.id AND m.pdate >= '$lstmnthdt' AND m.pdate > (SELECT IFNULL((SELECT LAST_DAY(CONCAT(a.pyear,'-',a.pmonth,'-','01')) as date FROM hr_attendance_monthly_details a, hr_attendance_appr_details b WHERE a.unique_id = b.hamd_req_id AND a.mstr_id = '" . $_SESSION['ERP_SESS_ID'] . "' AND b.m_actn='1' ORDER BY date DESC LIMIT 1),'2023-01-01') AS date) AND m.mstr_emp_id = x.mstr_emp_id AND m.pdate = x.pdate AND (((m.in_status='2' AND (m.in_app_status='0' OR m.in_app_status='2')) AND ((m.out_status ='1' OR m.out_status = '2' OR m.out_status='0') AND (m.out_app_status = '8' OR m.out_app_status = '0' OR m.out_app_status = '1')) ) OR (((m.in_status ='1' OR m.in_status = '2' OR m.in_status='0') AND (m.in_app_status = '8' OR m.in_app_status = '0' OR m.in_app_status = '6' OR m.in_app_status = '1')) AND (m.out_status='2' AND (m.out_app_status='0' OR m.out_app_status='2')))) ORDER BY m.`pdate` DESC";

    $result = mysqli_query($con, $query);
    $cntapprvrs = 0;

    while ($fetchp = mysqli_fetch_object($result)) {

        if ($fetchp->in_status == '2' && $fetchp->out_status == '2') {

            if ($fetchp->in_app_status == '6' && ($fetchp->out_app_status == '0' || $fetchp->out_app_status == '2')) {
                $stat = $fetchp->out_app_status;
                $stage = $fetchp->out_stage;
            } elseif ($fetchp->in_app_status == '8' || $fetchp->in_app_status == '1') {
                $stat = $fetchp->out_app_status;
                $stage = $fetchp->out_stage;
            } elseif ($fetchp->in_app_status != '8' && $fetchp->in_app_status != '1') {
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
        $prj_id = $subprj_id = $requestamt = '';

        $approval_sqry = mysqli_query($con, "SELECT * FROM module_approval_matrix WHERE menu_id = '$menuid'");
        $getapproval = mysqli_fetch_object($approval_sqry);
        $parent_id = $getapproval->id;

        $approval_sqrydtls = mysqli_query($con, "SELECT * FROM module_approval_matrix_details WHERE parent_id = '$parent_id' AND stage_no > '$stage' ORDER BY stage_no ASC LIMIT 1");
        $getapprovaldtls = mysqli_fetch_object($approval_sqrydtls);
        $empdtls = [];

        if (isset($getapprovaldtls->emp_type) && $getapprovaldtls->emp_type == 'RA') {
            $splrsql = mysqli_query($con, "SELECT y.`auth_emp_id` FROM `hr_department` x, `module_set_reporting_auth` y WHERE y.`abbreviation`='$getapprovaldtls->emp_type' AND y.`auth_dept`=x.id AND y.`emp_id`='$raised_by' AND y.`auth_dept`='$deptid'");
            $emplid = [];
            foreach ($splrsql as $value) {
                $emplid[] = $value['auth_emp_id'];
            }

            if (in_array(1, $emplid)) {
                array_push($emplid, 42);
            }

            $employeeid = implode(",", $emplid);
            $empdtls = explode(',', $employeeid);
        } elseif (isset($getapprovaldtls->emp_type) && $getapprovaldtls->emp_type !== 'RA') {

            $action_button_show = checkbutton($con, $menuid, $stage, $stat, '', '', $deptid, '', '', '', '', '', '', $raised_by);

            $empdtls = explode(',', $action_button_show);
        } else {

            $approval_sqrydtls = mysqli_query($con, "SELECT * FROM module_approval_matrix_details WHERE parent_id = '$parent_id' AND Stage_no = 0");
            $getapprovaldtls = mysqli_fetch_object($approval_sqrydtls);
            $dtlsparentid = $getapprovaldtls->id;
            $employeeid = [];
            if ($getapprovaldtls->emp_type == 'IN') {

                $approval_empdtls = mysqli_query($con, "SELECT * FROM module_approval_employee_details WHERE parent_id = '$dtlsparentid'");

                $emplid = array();

                while ($row = mysqli_fetch_object($approval_empdtls)) {
                    $emplid[] = $row->emp_id;
                }

                $employeeid[] = implode(",", $emplid);
            } else {
                $employeeid[] = getEmpIdAprv($con, $getapprovaldtls->emp_type, $project_id = '', $subproj_id = '', $deptid, $raised_by);
            }
            if ($getapprovaldtls->emp_type == 'RA') {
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
            $cntapprvrs++;
        }
    }
    return $cntapprvrs;
}
function ttl_resignation($con, $sessionid)
{
    $url = "hr/resignation/all_rasignation_list.php?lo_type=pending";
    $menuid = getMenuById($con, $url);
    $table = 'fin_fnf'; //- main table name
    $tblid = 'id'; //- main table id Column
    $field = 'reg_app_status'; //- main table approval status 
    $field2 = 'reg_stage_no'; //- main table stage no 
    $crt_empid = "reg_created_by"; //- main table created by 
    $historytable = "hr_fin_fnf_appr"; //- history table 
    $dtlsrefidcol = "fin_fnf_id"; //- history table parent id
    $dtlsapprovercol = "act_prsn"; //- history table approval id
    $dtlsstatuscol = "appr_status"; //- history table aproval status
    $stageColNmHistory = "stage_no"; //- history table stage no
    $typefield = ''; //- If we retrieve any type of data from the table, then we can use it. 
    $typevalue = '';
    $amntfield = '';
    $sub_prjvar = 'subprj_id';
    $orgnid_nm = 'organization_id';

    $pending_count = gettotal_pendingcount($con, $table, $field, $field2, $menuid, $sub_prjvar, $crt_empid, $historytable, $typefield, $typevalue, $historytable, $dtlsrefidcol, $dtlsapprovercol, $dtlsstatuscol, $tblid, $amntfield, $stageColNmHistory, $orgnid_nm);

    if ($pending_count[0] > 0) {
        $pcount = $pending_count[0];
    } else {
        $pcount = 0;
    }

    $total_pending = $pcount;


    return $total_pending;
}
function fnf($con,$sessionid){
     $url = "hr/fnf/fnf_manage/all_fnf_list.php?lo_type=approval_pending";
        $menuid = getMenuById($con, $url);
        $table             ='hr_fnf_settlements'; //- main table name
        $tblid             ='id'; //- main table id Column
        $field             ='settlement_app_status'; //- main table approval status 
        $field2            ='settlement_stage_no'; //- main table stage no 
        $crt_empid         = "emp_id"; //- main table created by 
        $historytable      = "hr_fnf_settlements_approval"; //- history table 
        $dtlsrefidcol      = "settlements_id"; //- history table parent id
        $dtlsapprovercol   = "act_prsn"; //- history table approval id
        $dtlsstatuscol     = "appr_status"; //- history table aproval status
        $stageColNmHistory = "stage_no"; //- history table stage no
        $typefield         =''; //- If we retrieve any type of data from the table, then we can use it. 
        $typevalue         ='';
        $amntfield         ='';
        $sub_prjvar        ='subproject_id';
        $orgnid_nm         = 'organization_id';
        $group_id_nm       = "group_id";


          $pending_count = gettotal_pendingcount($con, $table,$field,$field2,$menuid,$sub_prjvar,$crt_empid,$historytable, $typefield, $typevalue, $historytable, $dtlsrefidcol, $dtlsapprovercol,$dtlsstatuscol,$tblid,$amntfield,$stageColNmHistory,$orgnid_nm, $group_id_nm);

        if ($pending_count[0] > 0) {
            $pcount = $pending_count[0];
        } else {
            $pcount = 0;
        }
       $total_pending = $pcount;
      return $total_pending;
}

function mng_noc($con,$sessionid){
    //Checking session id is DH or not..
/*$checkDH = mysqli_query($con,"SELECT y.id,y.`head_name` FROM `hr_department` x, `module_set_position` y WHERE x.`id`=y.`position` and y.`abbreviation`='DH' AND y.`head_name`='$sessionid'");
$checkDHrw = mysqli_num_rows($checkDH);
if($checkDHrw>0){*/
    $depthead_id=(int)$sessionid;
/*}
*/
  $allowed_dept_users    = [2,427,74];
  $allowed_dept_users[] = $depthead_id;
  $allowed_account_users = [2,43,74,427]; 
  $allowed_mngment_users = [427,1,579,7,74]; 
  $allowed_hr_users      = [427,579,1,7,74];
  
  $current_user = (int)$sessionid;

$conditions = [];

if (in_array($current_user, $allowed_dept_users)) {
    $conditions[] = "(UPPER(TRIM(x.dept_clearance_status)) IN ('NA','') AND y.dept_head = '$current_user')";
}

if (in_array($current_user, $allowed_mngment_users)) {
    $conditions[] = "(UPPER(TRIM(x.man_clearance_status)) IN ('NA',''))";
}

if (in_array($current_user, $allowed_account_users)) {
    $conditions[] = "(UPPER(TRIM(x.acc_clearance_status)) IN ('NA',''))";
}

if (in_array($current_user, $allowed_hr_users)) {
    $conditions[] = "(UPPER(TRIM(x.hr_clearance_status)) IN ('NA',''))";
}
$cond1 = " AND x.reg_app_status = '1' AND x.closing_status NOT IN('2','3','9') AND (h.created_by IS NULL OR h.created_by = '')";
if (!empty($conditions)) {

    $final_condition = "AND (" . implode(" OR ", $conditions) . ")" . $cond1;

} else {

    $final_condition = $cond1;
}
$mng_mypending_total = 0;
if (!empty($conditions)) {

      $pending_sql = "
        SELECT x.id
        FROM fin_fnf x
        LEFT JOIN hr_fnf_settlements h 
            ON h.emp_id = x.emp LEFT JOIN `hr_employee_service_register` y ON x.`srvc_reg_id`=y.`id`
        WHERE 1 $final_condition  GROUP BY x.emp ORDER BY x.`id` DESC";

    $pending_rs = mysqli_query($con, $pending_sql);

    if ($pending_rs) {
        $pending_row = mysqli_num_rows($pending_rs);
        $mng_mypending_total = (int)$pending_row;
    }
    else{
    $mng_mypending_total=0;
}
}else{
    $mng_mypending_total=0;
}


      return $mng_mypending_total;
}
function ttl_regext($con, $sessionid)
{

    $url = "hr/resignation/all_extension_list.php?lo_type=pending";
    $menuid = getMenuById($con, $url);
    $table = 'fin_fnf'; //- main table name
    $tblid = 'id'; //- main table id Column
    $field = 'extn_app_status'; //- main table approval status 
    $field2 = 'extn_stage_no'; //- main table stage no 
    $crt_empid = "extn_created_by"; //- main table created by 
    $historytable = "hr_fin_extension_appr"; //- history table 
    $dtlsrefidcol = "fin_fnf_id"; //- history table parent id
    $dtlsapprovercol = "act_prsn"; //- history table approval id
    $dtlsstatuscol = "appr_status"; //- history table aproval status
    $stageColNmHistory = "stage_no"; //- history table stage no
    $typefield = ''; //- If we retrieve any type of data from the table, then we can use it. 
    $typevalue = '';
    $amntfield = '';
    $sub_prjvar = 'subprj_id';
    $orgnid_nm = 'organization_id';

    $pending_count = gettotal_pendingcount($con, $table, $field, $field2, $menuid, $sub_prjvar, $crt_empid, $historytable, $typefield, $typevalue, $historytable, $dtlsrefidcol, $dtlsapprovercol, $dtlsstatuscol, $tblid, $amntfield, $stageColNmHistory, $orgnid_nm);

    if ($pending_count[0] > 0) {
        $pcount = $pending_count[0];
    } else {
        $pcount = 0;
    }

    $total_pending = $pcount;


    return $total_pending;
}
function ttl_regwith($con, $sessionid)
{
    $url = "hr/resignation/all_withdrawal_list.php?lo_type=pending";
    $menuid = getMenuById($con, $url);
    $table = 'fin_fnf'; //- main table name
    $tblid = 'id'; //- main table id Column
    $field = 'withdr_app_status'; //- main table approval status 
    $field2 = 'withdr_stage_no'; //- main table stage no 
    $crt_empid = "withdr_created_by"; //- main table created by 
    $historytable = "hr_fin_withdraw_appr"; //- history table 
    $dtlsrefidcol = "fin_fnf_id"; //- history table parent id
    $dtlsapprovercol = "act_prsn"; //- history table approval id
    $dtlsstatuscol = "appr_status"; //- history table aproval status
    $stageColNmHistory = "stage_no"; //- history table stage no
    $typefield = ''; //- If we retrieve any type of data from the table, then we can use it. 
    $typevalue = '';
    $amntfield = '';
    $sub_prjvar = 'subprj_id';
    $orgnid_nm = 'organization_id';

    $pending_count = gettotal_pendingcount($con, $table, $field, $field2, $menuid, $sub_prjvar, $crt_empid, $historytable, $typefield, $typevalue, $historytable, $dtlsrefidcol, $dtlsapprovercol, $dtlsstatuscol, $tblid, $amntfield, $stageColNmHistory, $orgnid_nm);

    if ($pending_count[0] > 0) {
        $pcount = $pending_count[0];
    } else {
        $pcount = 0;
    }


    return $total_pending;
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
        $salprocessingcount = mysqli_num_rows($penresult);
    } else if (in_array($_SESSION['ERP_SESS_ID'], array('1', '42'))) {



        $penresult = mysqli_query($con, "SELECT * FROM `hr_employee_salary_processing` WHERE `status` = '1' AND `f_appr` = '2'");
        $salprocessingcount = mysqli_num_rows($penresult);
    } else if (in_array($_SESSION['ERP_SESS_ID'], array('24'))) {



        $penresult = mysqli_query($con, "SELECT * FROM `hr_employee_salary_processing` WHERE `status` = '1' AND `f_appr` = '1'");
        $salprocessingcount = mysqli_num_rows($penresult);
    }else{
        $salprocessingcount = 0;
    }

    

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
function ttl_arrearonsalary($con)
{
    if (in_array($_SESSION['ERP_SESS_ID'], array('584'))) {
        $penresult = mysqli_query($con, "SELECT COUNT(id) AS num FROM `hr_employee_salary_arrear_processing` WHERE `status` = '1' AND `f_appr` = '0'");
        $penfetch = mysqli_fetch_object($penresult);
        $ttlas = $penfetch->num;
    } else if (in_array($_SESSION['ERP_SESS_ID'], array('1', '42', '12', '895'))) {
        $penresult = mysqli_query($con, "SELECT COUNT(id) AS num FROM `hr_employee_salary_arrear_processing` WHERE `status` = '1' AND `f_appr` = '2'");
        $penfetch = mysqli_fetch_object($penresult);
        $ttlas = $penfetch->num;
    } else if (in_array($_SESSION['ERP_SESS_ID'], array('24'))) {
        $penresult = mysqli_query($con, "SELECT COUNT(id) AS num FROM `hr_employee_salary_arrear_processing` WHERE `status` = '1' AND `f_appr` = '1'");
        $penfetch = mysqli_fetch_object($penresult);
        $ttlas = $penfetch->num;
    } else {
        $ttlas = 0;
    }

    return $ttlas;
}
function empbasicdtls($con, $sessionid)
{
    $url = "hr/basic_details/hr_basic_details_apprvl.php?lo_type=pending";
    $menuid = getMenuById($con, $url);
    $table = "hr_basic_details";              /// main table name
    $field = "app_status";              /////  main table status
    $field2 = "stage_no";           ///// main table stage no
    $subproj_id = "sub_project";        ///// main table sub project
    $raised_by = "created_by";           /////  main table raised by idt;
    $histtable = "hr_basic_details_hist";     /// history table
    $typefield = "";
    $typevalue = "";
    $dtlstable = "hr_basic_details_hist";      /// history table
    $dtlsrefidcol = "basic_details_id";            /// parent id column name in details table
    $dtlsapprovercol = "created_by";       //// approver id colunm name in history table
    $dtlsstatuscol  = "appvr_status";        ///// history table status colunm name
    $tblid = "id";                         ///// main table primary key
    $amntfield = "";
    $stageColNmHistory = "stage_no";
    $orgnid_nm = "oraganization";
    $group_id_col       = "group_id";

    $total_results_pending = gettotal_pendingcount($con, $table, $field, $field2, $menuid, $subproj_id, $raised_by, $histtable, $typefield, $typevalue, $dtlstable, $dtlsrefidcol, $dtlsapprovercol, $dtlsstatuscol, $tblid, $amntfield, $stageColNmHistory, $orgnid_nm,$group_id_col);

    return $total_results_pending[0];
}
function empedudtls($con, $sessionid)
{

    $url = "hr/educational_details/hr_eduactional_details_apprvl.php?lo_type=pending";
    $menuid = getMenuById($con, $url);
    $table = "hr_educational_details";              /// main table name
    $field = "app_status";              /////  main table status
    $field2 = "stage_no";           ///// main table stage no
    $subproj_id = "sub_project";        ///// main table sub project
    $raised_by = "created_by";           /////  main table raised by idt;
    $histtable = "hr_educational_details_hist";     /// history table
    $typefield = "";
    $typevalue = "";
    $dtlstable = "hr_educational_details_hist";      /// history table
    $dtlsrefidcol = "educational_details_id";            /// parent id column name in details table
    $dtlsapprovercol = "created_by";       //// approver id colunm name in history table
    $dtlsstatuscol  = "apprv_status";        ///// history table status colunm name
    $tblid = "id";                         ///// main table primary key
    $amntfield = "";
    $stageColNmHistory = "stage_no";
    $orgnid_nm = "oraganization";
    $group_id_col       = "group_id";

    $total_results_pending = gettotal_pendingcount($con, $table, $field, $field2, $menuid, $subproj_id, $raised_by, $histtable, $typefield, $typevalue, $dtlstable, $dtlsrefidcol, $dtlsapprovercol, $dtlsstatuscol, $tblid, $amntfield, $stageColNmHistory, $orgnid_nm,$group_id_col);

    return $total_results_pending[0];
}
function empsatudtls($con, $sessionid)
{

    $url = "hr/statutory_details/hr_statutory_details_apprvl.php?lo_type=pending";
    $menuid = getMenuById($con, $url);
    $table = "hr_statutory_details";              /// main table name
    $field = "app_status";              /////  main table status
    $field2 = "stage_no";           ///// main table stage no
    $subproj_id = "sub_project";        ///// main table sub project
    $raised_by = "created_by";           /////  main table raised by idt;
    $histtable = "hr_statutory_details_hist";     /// history table
    $typefield = "";
    $typevalue = "";
    $dtlstable = $histtable;      /// history table
    $dtlsrefidcol = "main_table_id";            /// parent id column name in details table
    $dtlsapprovercol = "created_by";       //// approver id colunm name in history table
    $dtlsstatuscol  = "appvr_status";        ///// history table status colunm name
    $tblid = "id";                         ///// main table primary key
    $amntfield = "";
    $stageColNmHistory = "stage_no";
    $orgnid_nm = "organisation";
    $group_id_col       = "group_id";

    $total_results_pending = gettotal_pendingcount($con, $table, $field, $field2, $menuid, $subproj_id, $raised_by, $histtable, $typefield, $typevalue, $dtlstable, $dtlsrefidcol, $dtlsapprovercol, $dtlsstatuscol, $tblid, $amntfield, $stageColNmHistory, $orgnid_nm,$group_id_col);

    return $total_results_pending[0];
}
function manualidblock($con, $sessionid){
    $sessionid = $_SESSION['ERP_SESS_ID'];
                              $url = "hr/blocking/approve_manual_blocking.php?lo_type=pending";
                              $menuid = getMenuById($con, $url);
                              $table = "hr_manual_blocking";              /// main table name
                              $field = "app_status";              /////  main table status
                              $field2 = "stage_no";           ///// main table stage no
                              $subproj_id = "sprj_id";        ///// main table sub project
                              $raised_by = "created_by";           /////  main table raised by idt;
                              $histtable = "hr_manual_blocking_his";     /// history table
                              $typefield = "";
                              $typevalue = "";
                              $dtlstable = $histtable;      /// history table
                              $dtlsrefidcol = "parent_id";            /// parent id column name in details table
                              $dtlsapprovercol = "created_by";       //// approver id colunm name in history table
                              $dtlsstatuscol  = "app_status";        ///// history table status colunm name
                              $tblid = "id";                         ///// main table primary key
                              $amntfield = "";
                              $stageColNmHistory = "stage_no";
                              $orgnid_nm = "org_id";
                              $group_id_col         = "group_id";
                                $where = "$dtlsrefidcol = '$id' ORDER BY id DESC LIMIT 1";
                                //$group_id = getDbResult($con,$group_id_col, $histtable, $where);
                                $group_id =1;

                              $total_results_pending = gettotal_pendingcount($con, $table, $field, $field2, $menuid, $subproj_id, $raised_by, $histtable, $typefield, $typevalue, $dtlstable, $dtlsrefidcol, $dtlsapprovercol, $dtlsstatuscol, $tblid, $amntfield, $stageColNmHistory, $orgnid_nm,$stageColNmHistory,$group_id_col,$group_id);

                              if ($total_results_pending[0] > 0) {
                                 $pend_cunt = $total_results_pending[0];
                              } else {
                                 $pend_cunt = 0;
                              }
                              return $pend_cunt;
}

function manualidunblock($con, $sessionid){
    $sessionid = $_SESSION['ERP_SESS_ID'];
                              $url = "hr/blocking/approve_manual_unblocking.php?lo_type=pending";
                              $menuid = getMenuById($con, $url);
                              $table = "hr_manual_unblocking";              /// main table name
                              $field = "app_status";              /////  main table status
                              $field2 = "stage_no";           ///// main table stage no
                              $subproj_id = "sprj_id";        ///// main table sub project
                              $raised_by = "created_by";           /////  main table raised by idt;
                              $histtable = "hr_manual_unblocking_hist";     /// history table
                              $typefield = "";
                              $typevalue = "";
                              $dtlstable = $histtable;      /// history table
                              $dtlsrefidcol = "parent_id";            /// parent id column name in details table
                              $dtlsapprovercol = "created_by";       //// approver id colunm name in history table
                              $dtlsstatuscol  = "app_status";        ///// history table status colunm name
                              $tblid = "id";                         ///// main table primary key
                              $amntfield = "";
                              $stageColNmHistory = "stage_no";
                              $orgnid_nm = "org_id";
                              $group_id_col         = "group_id";
                                $where = "$refidcol = '$id' ORDER BY id DESC LIMIT 1";
                                //$group_id = getDbResult($con,$group_id_col , $details_table, $where);
                                $group_id = 1;

                              $total_results_pending = gettotal_pendingcount($con, $table, $field, $field2, $menuid, $subproj_id, $raised_by, $histtable, $typefield, $typevalue, $dtlstable, $dtlsrefidcol, $dtlsapprovercol, $dtlsstatuscol, $tblid, $amntfield, $stageColNmHistory, $orgnid_nm,$stageColNmHistory,$group_id_col,$group_id);

                              if ($total_results_pending[0] > 0) {
                                 $pend_cunt = $total_results_pending[0];
                              } else {
                                 $pend_cunt = 0;
                              }
                              return $pend_cunt;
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
    $dprallpending_ics = dprallpending_ics($con, $sessionid);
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
    $docverification =  ttl_docvrfyaprv($con, $sessionid);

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

    $ttlpticntval = ttl_pticnt($con, $sessionid);
    $ttltaxdeductioncntval  =  ttl_taxdeduct($con, $sessionid);
    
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
    $ttlarrearonsalary = ttl_arrearonsalary($con);
    $ttlresgext = ttl_regext($con, $sessionid);
    $ttlresgwth = ttl_regwith($con, $sessionid);
    $ttlempbscdtl = empbasicdtls($con, $sessionid);
    $ttlempedudtl = empedudtls($con, $sessionid);
    $ttlempsatudtl = empsatudtls($con, $sessionid);
    $manualidblock = manualidblock($con, $sessionid);
    $manualidunblock = manualidunblock($con, $sessionid);
    $fnfcunt = fnf($con,$sessionid);
    $noccunt = mng_noc($con,$sessionid);
    $ttl_fnf = $fnfcunt + $noccunt;

    $ttlhr = $lnadv + $saladv + $asetfin + $othrdducn + $lvapply + $lvcancel + $attendanceapr + $odpending + $outodpending + $odleavepending + $odleavependinghr + $manpaprvpending + $cancelmanpaprvpending + $onboardingpendingaprv + $lvassignpendingaprv + $ttlpticntval + $ttltaxdeductioncntval + $resignation + $attprocessing + $jd_total + $salprocessing  + $arrearattpending + $wfhappending + $wfhrecappending + $mnuf_attendance + $dprallpending +$dprallpending_ics + $bonuspending + $dprcnclrelaxpending + $docverification + $ttlarrearonsalary + $ttlresgext + $ttlresgwth + $ttlempbscdtl + $ttlempedudtl + $ttlempsatudtl+$manualidblock+$manualidunblock+$ttl_fnf;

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
    $mrn = allPurMrnReq($con, $sessionid);
    $smrn = totalShotSupplyMrnReq($con, $sessionid);
    $poacceptance = allPurPoAcceptanceReq($con, $sessionid);
    $lcdraft = allPurLcDraftReq($con, $sessionid);
    $vendorassn = ttl_vendorassn($con, $sessionid);
    $pocnclrqst = totalpocnclrqst($con, $sessionid);
    $poblockrqst = totalpoblockrqst($con, $sessionid);
    $pounblockrqst = totalpounblockrqst($con, $sessionid);



    $allpuraprvls = $ratereq + $cs + $poterm + $poreplan + $mrn + $smrn + $poacceptance + $vendorassn + $pocnclrqst + $poblockrqst + $pounblockrqst;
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
    $historytable = "pur_rate_request_apprvl";
    $typefield = "prj_type";
    $typevalue1 = '1';
    $typevalue3 = '3';
    $typevalue4 = '4';
    $typevalue5 = '5';
    $typevalue6 = '6';
    $typevalue7 = '7';


    $cnt_pend1 = gettotal_pendingcount($con, $maintable, $field, $field2, $menuid1, 'sub_prjct', 'req_rr_by_id', $historytable, $typefield, $typevalue1, $historytable, 'rate_req_id', 'approved_by', 'act_status', 'id', 'final_amount', 'stage_no','organisation','group_id');
    $cnt_pend3 = gettotal_pendingcount($con, $maintable, $field, $field2, $menuid3, 'sub_prjct', 'req_rr_by_id', $historytable, $typefield, $typevalue3, $historytable, 'rate_req_id', 'approved_by', 'act_status', 'id', 'final_amount', 'stage_no','organisation','group_id');
    $cnt_pend4 = gettotal_pendingcount($con, $maintable, $field, $field2, $menuid4, 'sub_prjct', 'req_rr_by_id', $historytable, $typefield, $typevalue4, $historytable, 'rate_req_id', 'approved_by', 'act_status', 'id', 'final_amount', 'stage_no','organisation','group_id');
    $cnt_pend5 = gettotal_pendingcount($con, $maintable, $field, $field2, $menuid5, 'sub_prjct', 'req_rr_by_id', $historytable, $typefield, $typevalue5, $historytable, 'rate_req_id', 'approved_by', 'act_status', 'id', 'final_amount', 'stage_no','organisation','group_id');
    $cnt_pend6 = gettotal_pendingcount($con, $maintable, $field, $field2, $menuid6, 'sub_prjct', 'req_rr_by_id', $historytable, $typefield, $typevalue6, $historytable, 'rate_req_id', 'approved_by', 'act_status', 'id', 'final_amount', 'stage_no','organisation','group_id');
    $cnt_pend7 = gettotal_pendingcount($con, $maintable, $field, $field2, $menuid7, 'sub_prjct', 'req_rr_by_id', $historytable, $typefield, $typevalue7, $historytable, 'rate_req_id', 'approved_by', 'act_status', 'id', 'final_amount', 'stage_no','organisation','group_id');
    $totalpurratereqs = $cnt_pend1[0] + $cnt_pend3[0] + $cnt_pend4[0] + $cnt_pend5[0] + $cnt_pend6[0] + $cnt_pend7[0];


    //$totalpurratereqs = mysqli_num_rows($result);
    if ($totalpurratereqs != 0) {
        return $totalpurratereqs;
    }
}

function allPurRateReq($con, $sessionid)
{
    $ratereq = totalRateReq($con, $sessionid);
    $rechkratereq = totalRateRechkReq($con, $sessionid);
    $allpurratereq = $ratereq + $rechkratereq;

    if ($allpurratereq != 0) {
        return $allpurratereq;
    }
}
function totalRateRechkReq($con, $sessionid)
{
    $result2_qry = mysqli_query($con, "SELECT `id` FROM `pur_rate_request` WHERE `status`='1' AND `current_stage` = 'Rechecked' AND `req_rr_by_id`='$sessionid' AND `cncl_flag`= '0' AND `no_of_stgs` <> `current_no_of_stages` GROUP BY `req_no_rr`");
    $allpurraterechkreq = mysqli_num_rows($result2_qry);
    if ($allpurraterechkreq != 0) {
        return $allpurraterechkreq;
    }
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
    //$totalpurcsreqs = gettotal_pendingcount($con, $maintable, $field, $field2, $menuid, '', 'raised_by_id', '', '', '', 'prj_cs_approval_msg', 'rfq_no', 'prsn_id', 'act_status');
    $totalpurcsreqs = gettotal_pendingcount($con, $maintable, $field, $field2, $menuid, 'sp_id', 'raised_by_id', 'prj_cs_approval_msg', '', '', 'prj_cs_approval_msg', 'rfq_no', 'prsn_id', 'act_status', 'rfq_no', '', 'cs_status','organisation','group_id');
    return $totalpurcsreqs[0];
}
function allPurCsReq($con, $sessionid)
{
    $csreq = totalCsReq($con, $sessionid);
    $rechkcsreq = totalPurCsRechkReq($con, $sessionid);
    $allpurcsreq = $csreq + $rechkcsreq;

    if ($allpurcsreq != 0) {
        return $allpurcsreq;
    }
}
function totalPurCsRechkReq($con, $sessionid)
{
    $result3_qry = mysqli_query($con, "SELECT x.`id` FROM `prj_rfq` x, `prj_cs_approval` b, (SELECT `act_status`, `rfq_no` FROM `prj_cs_approval_msg` WHERE `id` IN (SELECT MAX(`id`) FROM `prj_cs_approval_msg` GROUP BY `rfq_no`)) c WHERE b.`rechecked_flag`='1' AND b.`canceled_flag` = '0' AND x.`rfq_no`=b.`rfq_no` AND c.`rfq_no` = x.`rfq_no` AND b.`raised_by_id` = '$sessionid'");
    $allpurcsrechkreq = mysqli_num_rows($result3_qry);
    if ($allpurcsrechkreq != 0) {
        return $allpurcsrechkreq;
    }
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
    $totalpurpotermreqs = gettotal_pendingcount($con, $maintable, $field, $field2, $menuid, 'sp_id', 'maker_id', $historytable, $typefield, $typevalue, $historytable, 'quote_no', 'prsn_id', 'act_status','id','po_amnt','po_status','org_id','group_id');

    return $totalpurpotermreqs[0];
}

function allPurPoTermReq($con, $sessionid)
{
    $potermreq = totalPoTermReq($con, $sessionid);
    $rechkpotermreq = totalPurPoTermRechkReq($con, $sessionid);
    $allpurpotermreq = $potermreq + $rechkpotermreq;
    if ($allpurpotermreq != 0) {
        return $allpurpotermreq;
    }
}
function totalPurPoTermRechkReq($con, $sessionid)
{
    $result2_qry = mysqli_query($con, "SELECT `id` FROM `pur_po_terms` WHERE  `maker_id` = '$sessionid' AND `recheck_flag` = '1'");
    $allpurpotermrechkreq = mysqli_num_rows($result2_qry);
    if ($allpurpotermrechkreq != 0) {
        return $allpurpotermrechkreq;
    }
}
function allPurPoAcceptanceReq($con, $sessionid)
{
    $url = 'purchase/panel/pend_po_acceptance.php';
    $menuid = getMenuById($con, $url);
    $maintable = "prj_po_order";
    $field = "po_acceptance_status";
    $field2 = "apprval_flag";
    $historytable = "prj_po_term_approval_msg";
    $typefield = "status";
    $typevalue = "1";
    //$totalpurpotermreqs = gettotal_pendingcount($con,$maintable,$field,$field2,$menuid,'','createdby_id',$historytable, $typefield,$typevalue);
    $totalpurpoacceptancereqs = gettotal_pendingcount($con, $maintable, $field, $field2, $menuid, 'sp_id', 'uploaded_by', $historytable, $typefield, $typevalue, $historytable, 'quote_no', 'prsn_id', 'act_status', 'id', 'total_sum_all', 'po_acptnc_status', 'org_id','group_id');
    return $totalpurpoacceptancereqs[0];
}
function allPurLcDraftReq($con, $sessionid)
{
    $url = 'purchase/panel/approval_lc_draft.php';
    $menuid = getMenuById($con, $url);
    $maintable = "prj_po_order";
    $field = "lc_draft_status";
    $field2 = "lc_draft_apprval_flag";
    $historytable = "prj_lc_draft_approval_msg";
    $typefield = "";
    $typevalue = "";
    
    $totalpurlcdraftreqs = gettotal_pendingcount($con, $maintable, $field, $field2, $menuid, 'sp_id', 'lc_draft_uploaded_by', $historytable, $typefield, $typevalue, $historytable, 'quote_no', 'prsn_id', 'act_status', 'id', 'total_sum_all', 'lc_draft_status', 'org_id','group_id');
    return $totalpurlcdraftreqs[0];
}
function ttl_poreplan($con, $sessionid)
{
    $url = 'purchase/panel/po_replan_approval.php';
    $menuid = getMenuById($con, $url);
    $cntpendingporeplan = gettotal_pendingcount($con, 'po_replan_amount', 'approval_status', 'approval_stage', $menuid, '', 'created_by', 'po_replan_amount_history');
    $pendingaprvporeplan = $cntpendingporeplan[0];
    return $pendingaprvporeplan;
}
function totalMrnReq($con, $sessionid)
{
    $url = 'purchase/panel/mngmrn.php';
    $menuid = getMenuById($con, $url);
    $maintable = "prj_mrn";
    $field = "final_approve";
    $field2 = "apprval_flag";
    $historytable = "prj_mrn_updates";
    $typefield = "status";
    $typevalue = "1";
    //$totalpurmrnreqs = gettotal_pendingcount($con,$maintable,$field,$field2,$menuid,'','createdby_id',$historytable, $typefield,$typevalue);
    $totalpurmrnreqs = gettotal_pendingcount($con, $maintable, $field, $field2, $menuid, 'sp_id', 'createdby_id', $historytable, $typefield, $typevalue, $historytable, 'unique_id', 'updt_by_id', 'act_status', 'id', '', 'mrn_status','org_nm','group_id');
    return $totalpurmrnreqs[0];
}
function allPurMrnReq($con, $sessionid)
{
    $mrnreq = totalMrnReq($con, $sessionid);
    $rechkmrnreq = totalPurMrnRechkReq($con, $sessionid);
    $allpurmrnreq = $mrnreq + $rechkmrnreq;
    if ($allpurmrnreq != 0) {
        return $allpurmrnreq;
    }
}
function totalPurMrnRechkReq($con, $sessionid)
{
    $test_qry1 = mysqli_query($con, "SELECT x.`id` FROM `prj_mrn` x,`prj_inventory` y,`prj_supplier` z, `prj_dispatch` b WHERE x.`suplr_name_id` = z.`id` AND x.`godwn_id` = y.`id` AND x.`status`='1' AND x.`mrn_status` IN ('1') AND b.`ordr_dte` = x.`ordr_dt` AND x.`suplr_name_id` = b.`suplr_name_id` AND b.`inv_no`= x.`inv_no` AND (((y.`godown_keeper` = '$sessionid' OR y.`godown_mngr` = '$sessionid' OR y.`godown_incharge` = '$sessionid') AND x.`created_on` < '2023-12-16') OR (x.`rspnb_prsn_id` = '$sessionid' AND x.`created_on` > '2023-12-16'))");
    $allpurmrnrechkreq = mysqli_num_rows($test_qry1);
    if ($allpurmrnrechkreq != 0) {
        return $allpurmrnrechkreq;
    }
}
function totalShotSupplyMrnReq($con, $sessionid)
{
    $url = 'purchase/panel/mngshortsupplymrn.php';
    $menuid = getMenuById($con, $url);
    $maintable = "prj_smrn";
    $field = "final_approve";
    $field2 = "apprval_flag";
    $historytable = "prj_smrn_updates";
    $typefield = "smrn_status";
    $typevalue = "2";
    $totalpursmrnreqs = gettotal_pendingcount($con, $maintable, $field, $field2, $menuid, 'sp_id', 'created_by', $historytable, $typefield, $typevalue, $historytable, 'unique_id', 'updt_by_id', 'act_status', 'unique_id', "", 'smrn_status', 'org_id','group_id');
    return $totalpursmrnreqs[0];
}
function ttl_vendorassn($con, $sessionid)
{
    $url = "purchase/panel/vendor_assessment/pending_vendor_assessments.php";
    $menuid = getMenuById($con, $url);
    $cntpendingvendorassn = gettotal_pendingcount($con, 'pur_vendor_assessment', 'approval_status', 'approval_stage', $menuid, '', 'created_by', 'pur_vendor_assessments_history');
    $pendingaprvvendorassn = $cntpendingvendorassn[0];
    return $pendingaprvvendorassn;
}
//- Pending 
function allpocncl_Pending($con, $sessionid)
{
    $menulink_url        = 'purchase/panel/apprve_po_cancl_reqsts.php?po_cncl_type=pending';
    $menuid              = getMenuById($con, $menulink_url); // provide menu id
    $sessionid           = $_SESSION['ERP_SESS_ID'];
    //---pending count 
    $main_id_name        = "id"; //- main table primary id name
    $maintable           = 'prj_po_cancel_reqsts'; //- main table name
    $main_tbl_apvlstatus = 'approve_status'; //- main table approval status 
    $main_tbl_stage      = 'stage_no'; //- main table stage no 
    $sub_prjvar          = 'sprjct_id'; //-main table subproject name
    $created_by          = "request_by"; //- main table created by 
    $amntfield           = "ordr_val";  //-amount column in maintable 
    $histrytable         = "prj_po_cancel_reqsts_hstry_dtls"; //- history table 
    $history_fornid      = "po_cancel_id"; //-history table foreign id
    $histry_apvlid       = "approve_by"; //= history table aproval_status by id
    $histry_act_status   = 'check_status'; //= history table where aproval_status status store
    $stagenocol          = "stage_no"; //- history table stage no
    $typefield           = ''; //- If we retrieve any type of data from the table, then we can use it. 
    $typevalue           = '';
    $orgId               = 'orgn_id'; //- main table orgnisation column name
    $group_id            = 'group_id';

    $pending_count = gettotal_pendingcount($con, $maintable, $main_tbl_apvlstatus, $main_tbl_stage, $menuid, $sub_prjvar, $created_by, $histrytable, $typefield, $typevalue, $histrytable, $history_fornid, $histry_apvlid, $histry_act_status, $main_id_name, $amntfield, $stagenocol, $orgId,$group_id);
    if ($pending_count[0] > 0) {
        $pend_cunt = $pending_count[0];
    } else {
        $pend_cunt = 0;
    }
    return $pend_cunt;
}
//-- Hold
function allpocncl_Hold($con, $sessionid)
{
    $sessionid = $_SESSION['ERP_SESS_ID'];

    $result1 = mysqli_query($con, "SELECT DISTINCT e.*, y.`id` AS po_id, y.`po_type`, y.`po_no`, y.`uploaded_by`, y.`created_on`, y.`prj_id`, y.`sp_id`, y.`org_id`, y.`total_sum_all`, y.`supl_name`, z.`pname`, a.`fullname`, b.`supplier_name`, c.`organisation`, f.`spname`, i.fullname as creator FROM `prj_po_cancel_reqsts` e LEFT JOIN prj_po_order y ON e.po_order_id = y.id LEFT JOIN `pur_po_terms` x ON x.`quotn_id` = y.`quote_no` LEFT JOIN `prj_project` z ON y.`prj_id` = z.`id` LEFT JOIN `mstr_emp` i ON e.`request_by` = i.`id` LEFT JOIN `mstr_emp` a ON y.`uploaded_by` = a.`id` LEFT JOIN `prj_supplier` b ON y.`supl_name` = b.`id` LEFT JOIN `prj_organisation` c ON y.`org_id` = c.`id` LEFT JOIN `prj_subproject` f ON x.`sp_id` = f.`id` LEFT JOIN `prj_po_cancel_reqsts_hstry_dtls` as g on e.`id` = g.`po_cancel_id` WHERE e.`approve_status` = '4' AND g.`check_status` = '4' AND g.`approve_by` ='" . $sessionid . "'");
    $tot_hold = mysqli_num_rows($result1);
    return $tot_hold;
}

function totalpocnclrqst($con, $sessionid)
{
    $allpopcnclPending = allpocncl_Pending($con, $sessionid);
    $allpopcnclHold    = allpocncl_Hold($con, $sessionid);

    $totalpocnclrqst =  $allpopcnclPending + $allpopcnclHold;

    return $totalpocnclrqst;
}
function totalpoblockrqst($con, $sessionid)
{
    $menulink_url = 'purchase/panel/block/Po_block_approval.php';
    $menuid = getMenuById($con, $menulink_url); // provide menu id
    $table = 'po_approval_block_tbl'; //- main table name
    $tblid = 'id'; //- main table id Column
    $field = 'final_approval'; //- main table approval status 
    $field2 = 'approval_stage'; //- main table stage no 
    $crt_empid = "created_by"; //- main table created by 
    $historytable = "block_po_approval_history"; //- history table 
    $dtlsrefidcol = "rel_id"; //- history table parent id
    $dtlsapprovercol = "approve_by"; //- history table approval id
    $dtlsstatuscol = "status"; //- history table aproval status
    $stageColNmHistory = "apvl_stage"; //- history table stage no

    $typefield = "action_type";
    $typevalue = 'Block';
    $amntfield = 'po_value';
    $sub_prjvar = 'sub_prj_name';
    $orgnid = 'org_id';
    $pending_count = gettotal_pendingcount($con, $table, $field, $field2, $menuid, $sub_prjvar, $crt_empid, $historytable, $typefield, $typevalue, $historytable, $dtlsrefidcol, $dtlsapprovercol, $dtlsstatuscol, $tblid, $amntfield, $stageColNmHistory, $orgnid, 'group_id');

    if ($pending_count[0] > 0) {
        $totalpoblockrqst = $pending_count[0];
    } else {
        $totalpoblockrqst = 0;
    }
    return $totalpoblockrqst;
}

function totalpounblockrqst($con, $sessionid)
{
    $menulink_url = 'purchase/panel/unblock/Po_unblock_approval.php';
    $menuid = getMenuById($con, $menulink_url); // provide menu id
    $table = 'po_approval_block_unblock'; //- main table name
    $tblid = 'id'; //- main table id Column
    $field = 'final_approval'; //- main table approval status 
    $field2 = 'approval_stage'; //- main table stage no 
    $crt_empid = "created_by"; //- main table created by 
    $historytable = "block_unblock_po_approval_history"; //- history table 
    $dtlsrefidcol = "rel_id"; //- history table parent id
    $dtlsapprovercol = "approve_by"; //- history table approval id
    $dtlsstatuscol = "status"; //- history table aproval status
    $stageColNmHistory = "apvl_stage"; //- history table stage no

    $typefield = "action_type";
    $typevalue = 'Unblock';
    $amntfield = 'po_value';
    $sub_prjvar = 'sub_prj_name';
    $orgnid = 'org_id';
    $pending_count = gettotal_pendingcount($con, $table, $field, $field2, $menuid, $sub_prjvar, $crt_empid, $historytable, $typefield, $typevalue, $historytable, $dtlsrefidcol, $dtlsapprovercol, $dtlsstatuscol, $tblid, $amntfield, $stageColNmHistory, $orgnid,'group_id');

    if ($pending_count[0] > 0) {
        $totalpounblockrqst = $pending_count[0];
    } else {
        $totalpounblockrqst = 0;
    }
    return $totalpounblockrqst;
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



function dsptch($con)
{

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
    $total = $pcount + $total_Hold;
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
function totalrxildtls($con, $sessionid)
{
    $bnklmt = totalbnklmtdtls($con, $sessionid);
    $fncrdtls = totalfincerdtls($con, $sessionid);
    $discounting = discounting($con, $sessionid);
    $bnkupdate = bnkupdate($con, $sessionid);
    $tolsec = $bnklmt + $fncrdtls + $discounting + $bnkupdate;
    return $tolsec;
}

function totalbnklmtdtls($con, $sessionid)
{
    $sessionid = $_SESSION['ERP_SESS_ID'];
    $url = 'finance/RXIL/bank_limit/mng_bnk_limit.php';
    $menuid = getMenuById($con, $url);
    $table = "fin_rxil_bnk_limit";
    $field = "status";
    $field2 = "stage_no";
    $sub_prjvar = '';
    $crt_empid = "created_by";
    $historytable = "fin_rxil_bnk_limit_histry";
    $typefield = '';
    $typevalue = '';
    $dtlstable = "fin_rxil_bnk_limit_histry";
    $dtlsrefidcol = "bnk_lmt_id";
    $dtlsapprovercol = "approved_by";
    $dtlsstatuscol = "app_status";
    $tblid = 'id';
    $amntfield = 'limit_val';
    $stageColNmHistory = "stage_no";
    $totl = gettotal_pendingcount($con, $table, $field, $field2, $menuid, $sub_prjvar, $crt_empid, $historytable, $typefield, $typevalue, $dtlstable, $dtlsrefidcol, $dtlsapprovercol, $dtlsstatuscol, $tblid, $amntfield, $stageColNmHistory);

    if ($totl[0] > 0) {
        $pcount = $totl[0];
    } else {
        $pcount = 0;
    }

    $discount_hold = mysqli_query($con, "SELECT x.*,x.`id` as xid,y.`id`,y.`bankname`,b.`id`,b.`fullname`,c.`organisation` FROM `fin_rxil_bnk_limit` x JOIN `fin_bankname` y ON x.`bank_id`=y.`id` JOIN `mstr_emp` b ON x.`created_by`=b.`id` JOIN `prj_organisation` c ON x.`orgnz_id`=c.`id` JOIN (SELECT `bnk_lmt_id`, MAX(created_on) AS max_time FROM `fin_rxil_bnk_limit_histry` GROUP BY `bnk_lmt_id`) latest_d ON x.`id` = latest_d.`bnk_lmt_id` JOIN `fin_rxil_bnk_limit_histry` d ON x.`id` = d.`bnk_lmt_id` AND latest_d.max_time = d.`created_on` WHERE x.`status` = '4' AND d.`approved_by` = '$sessionid' ORDER BY x.id DESC");
    $tatal_discout_hold = mysqli_num_rows($discount_hold);
    return $pcount + $tatal_discout_hold;
}
function totalfincerdtls($con, $sessionid)
{
    $sessionid = $_SESSION['ERP_SESS_ID'];
    $url = 'finance/RXIL/financer/mng_financer.php';
    $menuid = getMenuById($con, $url);
    $table = "fin_rxil_financer";
    $field = "status";
    $field2 = "stage_no";
    $sub_prjvar = '';
    $crt_empid = "created_by";
    $historytable = "fin_rxil_financer_histry";
    $typefield = '';
    $typevalue = '';
    $dtlstable = "fin_rxil_financer_histry";
    $dtlsrefidcol = "financer_id";
    $dtlsapprovercol = "approved_by";
    $dtlsstatuscol = "app_status";
    $tblid = 'id';
    $amntfield = 'total_amount';
    $stageColNmHistory = "stage_no";
    $totl = gettotal_pendingcount($con, $table, $field, $field2, $menuid, $sub_prjvar, $crt_empid, $historytable, $typefield, $typevalue, $dtlstable, $dtlsrefidcol, $dtlsapprovercol, $dtlsstatuscol, $tblid, $amntfield, $stageColNmHistory);
    if ($totl[0] > 0) {
        $pcount = $totl[0];
    } else {
        $pcount = 0;
    }
    $discount_hold = mysqli_query($con, "SELECT x.*,x.`id` as xid,y.`id`,y.`companynm`,b.`id`,b.`fullname`,c.`organisation` FROM `fin_rxil_financer` x JOIN `prj_creditor` y ON x.`financer_id`=y.`id` JOIN `mstr_emp` b ON x.`created_by`=b.`id` JOIN `prj_organisation` c ON x.`orgnz_id`=c.`id` JOIN (SELECT `financer_id`, MAX(created_on) AS max_time FROM `fin_rxil_financer_histry` GROUP BY `financer_id`) latest_d ON x.`id` = latest_d.`financer_id` JOIN `fin_rxil_financer_histry` d ON x.`id` = d.`financer_id` AND latest_d.max_time = d.`created_on` WHERE x.`status` = '4' AND d.`approved_by` = '$sessionid' ORDER BY x.id DESC");
    $tatal_discout_hold = mysqli_num_rows($discount_hold);
    return $pcount + $tatal_discout_hold;
}
function discounting($con, $sessionid)
{

    $sessionid = $_SESSION['ERP_SESS_ID'];
    $url = 'finance/RXIL/discounting/pending_discounting.php';
    $menuid = getMenuById($con, $url);
    $table = "fin_rxil_discounting";
    $field = "status";
    $field2 = "stage";
    $sub_prjvar = '';
    $crt_empid = "created_by";
    $historytable = "fin_rxil_discounting_history";
    $typefield = '';
    $typevalue = '';
    $dtlstable = "fin_rxil_discounting_history";
    $dtlsrefidcol = "discounting_id";
    $dtlsapprovercol = "approved_by";
    $dtlsstatuscol = "app_status";
    $tblid = 'id';
    $amntfield = "request_amount";
    $stageColNmHistory = "stage_no";
    $totl = gettotal_pendingcount($con, $table, $field, $field2, $menuid, $sub_prjvar, $crt_empid, $historytable, $typefield, $typevalue, $dtlstable, $dtlsrefidcol, $dtlsapprovercol, $dtlsstatuscol, $tblid, $amntfield, $stageColNmHistory);
    $count  = $totl[0];

    $discount_hold = mysqli_query($con, "SELECT x.*,x.`id` as xid,y.`id`,y.`organisation`,a.`id`,a.`subtypenm`,b.`id`,b.`fullname` FROM `fin_rxil_discounting` x JOIN `prj_organisation` y ON x.`organ_id`=y.`id` JOIN `mstr_emp` b ON x.`created_by`=b.`id` JOIN `fin_grouping_subtype` a ON x.`finacer_id` = a.`id` JOIN (SELECT `discounting_id`, MAX(created_on) AS max_time FROM `fin_rxil_discounting_history` GROUP BY `discounting_id`) latest_c ON x.`id` = latest_c.`discounting_id` JOIN `fin_rxil_discounting_history` c ON x.`id` = c.`discounting_id` AND latest_c.max_time = c.`created_on` WHERE x.`status` = '4' AND (x.`created_by` = '$sessionid' OR c.`approved_by` = '$sessionid') ORDER BY x.id DESC");
    $tatal_discout_hold = mysqli_num_rows($discount_hold);

    return $count + $tatal_discout_hold;
}
function bnkupdate($con, $sessionid)
{
    $sessionid = $_SESSION['ERP_SESS_ID'];
    $url = 'finance/RXIL/banker_update/pending_bnk_update.php';
    $menuid = getMenuById($con, $url);
    $table = "fin_rxil_bankerupdate";
    $field = "status";
    $field2 = "stage";
    $sub_prjvar = '';
    $crt_empid = "created_by";
    $historytable = "fin_rxil_bankerupdate_histry";
    $typefield = '';
    $typevalue = '';
    $dtlstable = "fin_rxil_bankerupdate_histry";
    $dtlsrefidcol = "bankerupdate_id";
    $dtlsapprovercol = "approved_by";
    $dtlsstatuscol = "app_status";
    $tblid = 'id';
    $amntfield = 'value';
    $stageColNmHistory = "stage_no";
    $totl = gettotal_pendingcount($con, $table, $field, $field2, $menuid, $sub_prjvar, $crt_empid, $historytable, $typefield, $typevalue, $dtlstable, $dtlsrefidcol, $dtlsapprovercol, $dtlsstatuscol, $tblid, $amntfield, $stageColNmHistory);

    $count  = $totl[0];

    $bnkupdate_hold = mysqli_query($con, "SELECT x.*,x.`id` as xid,y.`id`,y.`bankname`,a.`id`,a.`subtypenm`,b.`id`,b.`fullname` FROM `fin_rxil_bankerupdate` x JOIN `fin_bankname` y ON x.`bank_id`=y.`id` JOIN `mstr_emp` b ON x.`created_by`=b.`id` JOIN `fin_grouping_subtype` a ON x.`financer_id` = a.`id` JOIN (SELECT `bankerupdate_id`, MAX(created_on) AS max_time FROM `fin_rxil_bankerupdate_histry` GROUP BY `bankerupdate_id`) latest_c ON x.`id` = latest_c.`bankerupdate_id` JOIN `fin_rxil_bankerupdate_histry` c ON x.`id` = c.`bankerupdate_id` AND latest_c.max_time = c.`created_on` WHERE x.`status` = '4' AND c.`approved_by` = '$sessionid' ORDER BY x.id DESC");
    $tatal_bnkupdate_hold = mysqli_num_rows($bnkupdate_hold);

    return $count + $tatal_bnkupdate_hold;
}

//----------END of RXIL----------.
//----------Starting of maintenance module----------.
function procrequest($con, $sessionid)
{
    $sessionid = $_SESSION['ERP_SESS_ID'];
    $menulink_url = 'maintenance/cmc_procurement/cmc_pr_approval.php';
    $menuid = getMenuById($con, $menulink_url); // provide menu id
    $table = 'main_pr_req'; //- main table name
    $tblid = 'id'; //- main table id Column
    $field = 'approved_status'; //- main table approval status 
    $field2 = 'apprv_stage'; //- main table stage no 
    $crt_empid = "placed_by"; //- main table created by 
    $historytable = "main_approval_accept"; //- history table 
    $dtlsrefidcol = "rel_id"; //- history table parent id
    $dtlsapprovercol = "approve_by"; //- history table approval id
    $dtlsstatuscol = "status"; //- history table aproval status
    $stageColNmHistory = "apvl_stage"; //- history table stage no
    $typefield = ''; //- If we retrieve any type of data from the table, then we can use it. 
    $typevalue = '';
    $amntfield = '';
    $sub_prjvar = 'subprj_id';
    $pending_count = gettotal_pendingcount($con, $table, $field, $field2, $menuid, $sub_prjvar, $crt_empid, $historytable, $typefield, $typevalue, $historytable, $dtlsrefidcol, $dtlsapprovercol, $dtlsstatuscol, $tblid, $amntfield, $stageColNmHistory);

    if ($pending_count[0] > 0) {
        $pend_cunt = $pending_count[0];
    } else {
        $pend_cunt = 0;
    }
    return $pend_cunt; // Add this return statement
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
function client_req($con, $sessionid)
{
    $sessionid = $_SESSION['ERP_SESS_ID'];
    $menulink_url = 'maintenance/cmc_client/client_approval.php';
    $menuid = getMenuById($con, $menulink_url); // provide menu id
    $table = 'main_client_add'; //- main table name
    $tblid = 'id'; //- main table id Column
    $field = 'approved_status'; //- main table approval status 
    $field2 = 'apprv_stage'; //- main table stage no 
    $crt_empid = "placed_by"; //- main table created by 
    $historytable = "main_client_aprrove"; //- history table 
    $dtlsrefidcol = "prjm_id"; //- history table parent id
    $dtlsapprovercol = "approve_by"; //- history table approval id
    $dtlsstatuscol = "status"; //- history table aproval status
    $stageColNmHistory = "apvl_stage"; //- history table stage no
    $typefield = ''; //- If we retrieve any type of data from the table, then we can use it. 
    $typevalue = '';
    $amntfield = '';
    $sub_prjvar = 'subprj_id';
    $pending_count = gettotal_pendingcount($con, $table, $field, $field2, $menuid, $sub_prjvar, $crt_empid, $historytable, $typefield, $typevalue, $historytable, $dtlsrefidcol, $dtlsapprovercol, $dtlsstatuscol, $tblid, $amntfield, $stageColNmHistory);

    if ($pending_count[0] > 0) {
        $pend_cunt = $pending_count[0];
    } else {
        $pend_cunt = 0;
    }
    return $pend_cunt; // Add this return statement
}

function cmc_value($con, $sessionid)
{
    $sessionid = $_SESSION['ERP_SESS_ID'];
    $menulink_url = 'maintenance/cmc_valuation/value_evaluation_approval.php';
    $menuid = getMenuById($con, $menulink_url); // provide menu id
    $table = 'main_valuation_add'; //- main table name
    $tblid = 'id'; //- main table id Column
    $field = 'approved_status'; //- main table approval status 
    $field2 = 'apprv_stage'; //- main table stage no 
    $crt_empid = "placed_by"; //- main table created by 
    $historytable = "main_valuation_aprrove"; //- history table 
    $dtlsrefidcol = "prjm_id"; //- history table parent id
    $dtlsapprovercol = "approve_by"; //- history table approval id
    $dtlsstatuscol = "status"; //- history table aproval status
    $stageColNmHistory = "apvl_stage"; //- history table stage no
    $typefield = ''; //- If we retrieve any type of data from the table, then we can use it. 
    $typevalue = '';
    $amntfield = '';
    $sub_prjvar = 'subprj_id';
    $pending_count = gettotal_pendingcount($con, $table, $field, $field2, $menuid, $sub_prjvar, $crt_empid, $historytable, $typefield, $typevalue, $historytable, $dtlsrefidcol, $dtlsapprovercol, $dtlsstatuscol, $tblid, $amntfield, $stageColNmHistory);

    if ($pending_count[0] > 0) {
        $pend_cunt = $pending_count[0];
    } else {
        $pend_cunt = 0;
    }
    return $pend_cunt; // Add this return statement
}

// ----- CMC Complain Assignment pending------
function cmccomp_assign($con, $sessionid) {
    $menulink_url = 'maintenance/manage_complaints/complain_assignment/approval_assignment.php';
    $menuid = getMenuById($con, $menulink_url); // provide menu id
    $sessionid = $_SESSION['ERP_SESS_ID'];
    //---pending count 
                    $table = 'main_comp_assignment';
                    $tblid = 'id';
                    $field = 'status';
                    $field2 = 'apprv_stage';
                    $created_by = "created_by";
                    $historytable = "main_comp_assignment_history";
                    $dtlsrefidcol = "assign_id";
                    $dtlsapprovercol = "approve_by";
                    $dtlsstatuscol = "status";
                    $stageColNmHistory = "apvl_stage";
                    $typefield = '';
                    $typevalue = '';
                    $amntfield = '';
                    $historytable12 = "main_comp_assignment_history";
                    $sub_prjvar = 'subprj_id';
                    $orgnid = 'orgnn_id';
                    $group_id = 'group_id';
 $pending_count = gettotal_pendingcount(
                                $con,
                                $table,
                                $field,
                                $field2,
                                $menuid,
                                $sub_prjvar,
                                $created_by,
                                $historytable,
                                $typefield,
                                $typevalue,
                                $historytable12,
                                $dtlsrefidcol,
                                $dtlsapprovercol,
                                $dtlsstatuscol,
                                $tblid,
                                $amntfield,
                                $stageColNmHistory,
                                $orgnid,
                                $group_id
                            );
    if ($pending_count[0] > 0) {
        $pend_cunt = $pending_count[0];
    } else {
        $pend_cunt = 0;
        
    }
    return $pend_cunt;
}
// ----- Site Report Approval Pending ------
function sitereport_pending($con, $sessionid) {
    $menulink_url = 'maintenance/manage_complaints/sitereport/approval_sitereport.php';
    $menuid = getMenuById($con, $menulink_url);
    $sessionid = $_SESSION['ERP_SESS_ID'];

    // Pending count config — mapped to main_sitereports tables
    $table             = 'main_sitereports';
    $tblid             = 'id';
    $field             = 'apprv_status';        // approval status column
    $field2            = 'apprv_stage';         // approval stage column
    $created_by        = 'empid';               // creator column (empid in sitereports)
    $historytable      = 'main_sitereports_history';
    $dtlsrefidcol      = 'sitereport_id';       // FK → main_sitereports.id
    $dtlsapprovercol   = 'approve_by';
    $dtlsstatuscol     = 'status';
    $stageColNmHistory = 'apvl_stage';
    $typefield         = '';
    $typevalue         = '';
    $amntfield         = '';
    $historytable12    = 'main_sitereports_history';
    $sub_prjvar        = 'sub_proj';            // sub project column in sitereports
    $orgnid            = '';                    // no org in sitereports
    $group_id          = 'group_id';

    $pending_count = gettotal_pendingcount(
        $con,
        $table,
        $field,
        $field2,
        $menuid,
        $sub_prjvar,
        $created_by,
        $historytable,
        $typefield,
        $typevalue,
        $historytable12,
        $dtlsrefidcol,
        $dtlsapprovercol,
        $dtlsstatuscol,
        $tblid,
        $amntfield,
        $stageColNmHistory,
        $orgnid,
        $group_id
    );

    if ($pending_count[0] > 0) {
        $pend_cunt = $pending_count[0];
    } else {
        $pend_cunt = 0;
    }

    return $pend_cunt;
}
// ----- CMC Project pending------
function cmcprj_pend($con, $sessionid) {
    $menulink_url = 'maintenance/cmc_project/cmc_prj_apprv_list.php';
    $menuid = getMenuById($con, $menulink_url); // provide menu id
    $sessionid = $_SESSION['ERP_SESS_ID'];
    //---pending count 
    $table = 'main_cmc_prj'; //- main table name
    $tblid = 'id'; //- main table id Column
    $field = 'apval_status'; //- main table approval status 
    $field2 = 'apval_stage'; //- main table stage no 
    $crt_empid = "create_by"; //- main table created by 
    $historytable = "main_cmc_approval"; //- history table 
    $dtlsrefidcol = "prjm_id"; //- history table parent id
    $dtlsapprovercol = "approve_by"; //- history table approval id
    $dtlsstatuscol = "status"; //- history table aproval status
    $stageColNmHistory = "stage_no"; //- history table stage no
    //$typefield='having_wu'; //- If we retrieve any type of data from the table, then we can use it. 
    $typefield = "";
    $typevalue = '';
    $amntfield = '';
    $sub_prjvar = 'subprj_id';
    $orgnid = 'organisation';
    $group_id_name = 'group_id';
    $pending_count = gettotal_pendingcount($con, $table, $field, $field2, $menuid, $sub_prjvar, $crt_empid, $historytable, $typefield, $typevalue, $historytable, $dtlsrefidcol, $dtlsapprovercol, $dtlsstatuscol, $tblid, $amntfield, $stageColNmHistory, $orgnid,$group_id_name);

    if ($pending_count[0] > 0) {
        $pend_cunt = $pending_count[0];
    } else {
        $pend_cunt = 0;
        
    }
    return $pend_cunt;
}
// ----- CMC Project hold------
function cmcprj_hold($con, $sessionid) {
    $sessionid = $_SESSION['ERP_SESS_ID'];
    $hold = mysqli_query($con, "SELECT id FROM main_cmc_prj WHERE status = '1' AND `approval_by` = '$sessionid' AND `apval_status` = '4'");
    $tot_hold = mysqli_num_rows($hold);
    return $tot_hold;  
}
function total_cmcprj($con, $sessionid)
{
    $cmcprjPending = cmcprj_pend($con, $sessionid);
    $cmcprjHold    = cmcprj_hold($con, $sessionid);

    $totalcmcprj =  $cmcprjPending + $cmcprjHold;
    return $totalcmcprj;
}

function maintenancee($con, $sessionid)
{
    $smttl = sitereport_pending($con, $sessionid) + procrequest($con, $sessionid) + maindprallpending($con, $sessionid) + client_req($con, $sessionid) + cmc_value($con, $sessionid) + total_cmcprj($con, $sessionid)+cmccomp_assign($con, $sessionid);
    return $smttl;
}
//----------Ending of maintenance module------------.
//----------Starting of Salesdpr module----------.
function salesdpr($con, $sessionid)
{
    $appfirstid     = array('12','835','909','1037','938','1627','1533','1447','1504');
    $app_final_appr = array('1','579');

    $isStage1Approver = in_array($sessionid, $appfirstid);
    $isFinalApprover  = in_array($sessionid, $app_final_appr);

    if (!$isStage1Approver && !$isFinalApprover) {
        return 0;
    }

    $count = 0;

    /* ---- Stage-1 pending: fresh DPRs, not yet approved at all ---- */
    if ($isStage1Approver) {
        $result1 = mysqli_query($con,
            "SELECT * FROM `additional_dpr`
             WHERE (`by_Approve_ID` IS NULL OR `by_Approve_ID` = '')
               AND `status` = '0'
             GROUP BY `pdate`, `created_by`
             ORDER BY `pdate` DESC");
        if ($result1) {
            $count += mysqli_num_rows($result1);
        }
    }

    /* ---- Final-stage pending: stage-1 done, waiting for final approval ---- */
    if ($isFinalApprover) {
        $result2 = mysqli_query($con,
            "SELECT * FROM `additional_dpr`
             WHERE `status` = '0'
               AND `approval_stage` = '1'
               AND `location_flag` = '1'
             GROUP BY `pdate`, `created_by`
             ORDER BY `pdate` DESC");
        if ($result2) {
            $count += mysqli_num_rows($result2);
        }
    }

    return $count;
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
function Total_special_case_dpr($con, $sessionid)
{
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
    $url = 'asset/asset_panel/procurement_new/procurement_apprvl.php';
    $menuid = getMenuById($con, $url);
    
    $table = "aset_pr";              /// main table name
    $field = "status";              /////  main table status
    $field2 = "stage_no";           ///// main table stage no
    $subproj_id = "sub_prj";        ///// main table sub project
    $raised_by = "req_by";     /////  main table raised by idt;
    $histtable = "aset_pr_req_to";     /// history table
    $typefield = "";
    $typevalue = "";
    $dtlstable = "aset_pr_req_to";      /// history table
    $dtlsrefidcol = "pr_id";            /// parent id column name in details table
    $dtlsapprovercol = "req_to";       //// approver id colunm name in history table
    $dtlsstatuscol  = "status";        ///// history table status colunm name
    $tblid = "id";              ///// main table primary key
    $amntfield = "amount";
    $stageColNmHistory = "stage_no";
    $orgnid_nm = "organization_id";
    $group_id_col = "group_id";

    
    $totl = gettotal_pendingcount($con, $table, $field, $field2, $menuid, $subproj_id, $raised_by, $histtable, $typefield, $typevalue, $dtlstable, $dtlsrefidcol, $dtlsapprovercol, $dtlsstatuscol, $tblid, $amntfield, $stageColNmHistory, $orgnid_nm, $group_id_col);
    $count = $totl[0];

    /*$emp_id = $_SESSION['ERP_SESS_ID'];
    $result = mysqli_query($con, "SELECT x.*,x.status as xstatus, x.stage_no as xstage, x.id as xid,y.*,y.id as yid,z.fullname,w.name ,v.id,v.pname,u.aset_name,u.last_id,b.id,b.spname FROM aset_pr as x JOIN mstr_emp as z on x.req_by = z.id JOIN aset_pr_detail as u on x.id = u.last_id JOIN aset_item_creation as w on u.aset_name = w.id JOIN prj_project as v on x.project = v.id JOIN prj_subproject b on x.sub_prj = b.id JOIN (SELECT pr_id, MAX(time) AS max_time FROM aset_pr_req_to GROUP BY pr_id) latest_y ON x.id = latest_y.pr_id JOIN aset_pr_req_to y ON x.id = y.pr_id AND latest_y.max_time = y.time WHERE x.status = '4' AND (x.req_by = $emp_id OR y.req_by = $emp_id) GROUP BY x.aset_pr_no ORDER BY x.id DESC");
    $total_results = mysqli_num_rows($result);*/

    //return $count + $total_results;
    return $count;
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
     $mainten_type = isset($_GET['mainten_type']) ? $_GET['mainten_type'] : 'pending';
                           $sessionid = $_SESSION['ERP_SESS_ID'];
                           $url = 'asset/asset_panel/maintenance_new/maintenance_appr.php?mainten_type=pending';
                           $menuid = getMenuById($con, $url);
                           $table = "aset_req_details";              /// main table name
                           $field = "appr_status";                    /////  main table status
                           $field2 = "stage_no";                     ///// main table stage no
                           $subproj_id = "sub_project";              ///// main table sub project
                           $raised_by = "req_by";                /////  main table raised by idt;
                           $histtable = "aset_req_to";           /// history table
                           $typefield = "";
                           $typevalue = "";
                           $dtlsrefidcol = "req_id";            /// parent id column name in details table
                           $dtlsapprovercol = "req_by";           //// approver id colunm name in history table
                           $dtlsstatuscol  = "app_status";        ///// history table status colunm name
                           $tblid = "id";                         ///// main table primary key
                           $amntfield = "total_amount";
                           $stageColNmHistory = "stage_no";
                           $orgnid_nm = "organization";
                           $group_id_col = "group_id";

                           $total_results_pending = gettotal_pendingcount($con, $table, $field, $field2, $menuid, $subproj_id, $raised_by, $histtable, $typefield, $typevalue, $histtable, $dtlsrefidcol, $dtlsapprovercol, $dtlsstatuscol, $tblid, $amntfield, $stageColNmHistory, $orgnid_nm, $group_id_col);
                           if ($total_results_pending[0] > 0) {
                              $pend_cunt = $total_results_pending[0];
                           } else {
                              $pend_cunt = 0;
                           }

    return $pend_cunt;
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
// function HRPandingLetter($con, $sessionid)
// {
//     $CountHR = $flag = 0;
//     $ltr_typ = "Issued";
//     $query = mysqli_query($con, "SELECT x.*, y.fullname as lettr_to_nm,(select y.fullname from  mstr_emp y  WHERE y.id = x.letter_by) as letr_by_nm FROM ltr_details x,mstr_emp y  WHERE y.id = x.letter_to AND x.`letter_type`='$ltr_typ' AND x.`status`='1' AND x.department='11' ORDER BY x.`id` DESC");
//     while ($fetch = mysqli_fetch_object($query)) {
//         $dept_hd = $fetch->dept_head;
//         $apprvl_emp = $sessionid;
//         $sign = $fetch->signing_auth;
//         $department = $fetch->department;

//         $sql_l   = "SELECT * FROM ltr_issu_approver WHERE approver_stage = '$fetch->letter_stage' AND approver_stat=1";
//         $query_l = mysqli_query($con, $sql_l);
//         $count_l = mysqli_num_rows($query_l);
//         $flag = 0;
//         if ($count_l > 0) {
//             while ($fetch_l = mysqli_fetch_object($query_l)) {
//                 $approver_name = $fetch_l->approver_name;
//                 if ($approver_name == $apprvl_emp) {
//                     $flag = $flag + 1;
//                 } else {
//                     $flag = $flag + 0;
//                 }
//             }
//         } else {
//             $flag = 0;
//         }



//         if (($fetch->letter_status == 0 && $flag != 0) || ($fetch->letter_status == 1 && $sign == $apprvl_emp)) {
//             $CountHR = $CountHR + 1;
//         }
//     }

//     return $CountHR;
// }
function HRPandingLetter($con, $sessionid)
{
    $apprvl_emp = $sessionid;

        $query = "SELECT * FROM (SELECT X.id, X.created_on, X.letter_type, X.signature_type, X.letter_no, X.branch_office, X.dept_head, X.signing_auth, X.salutation, X.subject, X.reference, X.kind_attention, X.through_proper_channel, X.body, X.status, X.letter_date, X.rcv_ltr, X.hitomi, X.ltr_incl_relation, X.ltr_modify, X.ltr_modify_by, X.modify_confirm, X.organisation, X.letter_category_type, X.letter_stage, X.letter_status, X.letter_to, X.department, X.letter_by, X.issued_to_ref, mstr_emp.fullname, prj_organisation.organisation AS org_name, hr_department.dept_name FROM ltr_other_details X INNER JOIN mstr_emp ON X.letter_by = mstr_emp.id INNER JOIN prj_organisation ON X.organisation = prj_organisation.id INNER JOIN hr_department ON X.department = hr_department.id WHERE X.modify_confirm = 'YES' AND ((X.letter_status = 0 AND EXISTS (SELECT 1 FROM ltr_issu_approver WHERE approver_stage = X.letter_stage AND approver_stat = 1 AND approver_name = '$apprvl_emp')) OR (X.letter_status = 1 AND X.signing_auth = '$apprvl_emp')) UNION ALL SELECT X.id, X.created_on, X.letter_type, X.signature_type, X.letter_no, X.branch_office, X.dept_head, X.signing_auth, X.salutation, X.subject, X.reference, X.kind_attention, X.through_proper_channel, X.body, X.status, X.letter_date, X.rcv_ltr, X.hitomi, X.ltr_incl_relation, X.ltr_modify, X.ltr_modify_by, X.modify_confirm, X.organisation, X.letter_category_type, X.letter_stage, X.letter_status, X.letter_to, X.department, X.letter_by, X.issued_to_ref, mstr_emp.fullname, prj_organisation.organisation AS org_name, hr_department.dept_name FROM ltr_details X INNER JOIN mstr_emp ON X.letter_by = mstr_emp.id INNER JOIN prj_organisation ON X.organisation = prj_organisation.id INNER JOIN hr_department ON X.department = hr_department.id WHERE X.modify_confirm = 'YES' AND ((X.letter_status = 0 AND EXISTS (SELECT 1 FROM ltr_issu_approver WHERE approver_stage = X.letter_stage AND approver_stat = 1 AND approver_name = '$apprvl_emp')) OR (X.letter_status = 1 AND X.signing_auth = '$apprvl_emp'))) AS X WHERE 1=1";

        $result = mysqli_query($con, $query);
    
        if (!$result) {
            echo "Query error: " . mysqli_error($con);
            return 0;
        }
    
        $CountHR = mysqli_num_rows($result);
        return $CountHR;
}
// function OtherPandingLetter($con, $sessionid)
// {
//     $CountOther = $flag = 0;
//     $query = mysqli_query($con, "SELECT * FROM ltr_other_details");
//     //$query= mysqli_query($con,"SELECT x.*, y.fullname  FROM ltr_other_details x,mstr_emp y  WHERE  x.`letter_type`='$ltr_typ' AND y.id = x.letter_by AND x.`status`='1' ORDER BY x.`id` DESC");
//     while ($fetch = mysqli_fetch_object($query)) {
//         $dept_hd = $fetch->dept_head;
//         $apprvl_emp = $sessionid;
//         $sign = $fetch->signing_auth;
//         $department = $fetch->department;

//         $sql_l   = "SELECT * FROM ltr_issu_approver WHERE approver_stage = '$fetch->letter_stage' AND approver_stat=1";
//         $query_l = mysqli_query($con, $sql_l);
//         $count_l = mysqli_num_rows($query_l);
//         $flag = 0;
//         if ($count_l > 0) {
//             while ($fetch_l = mysqli_fetch_object($query_l)) {
//                 $approver_name = $fetch_l->approver_name;
//                 if ($approver_name == $apprvl_emp) {
//                     $flag = $flag + 1;
//                 } else {
//                     $flag = $flag + 0;
//                 }
//             }
//         } else {
//             $flag = 0;
//         }



//         if (($fetch->letter_status == 0 && $flag != 0) || ($fetch->letter_status == 1 && $sign == $apprvl_emp)) {
//             $CountOther = $CountOther + 1;
//         }
//     }
//     return $CountOther;
// }
function OtherPandingLetter($con, $sessionid)
{
    $apprvl_emp = $sessionid;

        $query = "SELECT * FROM (SELECT X.id, X.created_on, X.letter_type, X.signature_type, X.letter_no, X.branch_office, X.dept_head, X.signing_auth, X.salutation, X.subject, X.reference, X.kind_attention, X.through_proper_channel, X.body, X.status, X.letter_date, X.rcv_ltr, X.hitomi, X.ltr_incl_relation, X.ltr_modify, X.ltr_modify_by, X.modify_confirm, X.organisation, X.letter_category_type, X.letter_stage, X.letter_status, X.letter_to, X.department, X.letter_by, X.issued_to_ref, mstr_emp.fullname, prj_organisation.organisation AS org_name, hr_department.dept_name FROM ltr_other_details X INNER JOIN mstr_emp ON X.letter_by = mstr_emp.id INNER JOIN prj_organisation ON X.organisation = prj_organisation.id INNER JOIN hr_department ON X.department = hr_department.id WHERE X.modify_confirm = 'YES' AND ((X.letter_status = 0 AND EXISTS (SELECT 1 FROM ltr_issu_approver WHERE approver_stage = X.letter_stage AND approver_stat = 1 AND approver_name = '$apprvl_emp')) OR (X.letter_status = 1 AND X.signing_auth = '$apprvl_emp')) UNION ALL SELECT X.id, X.created_on, X.letter_type, X.signature_type, X.letter_no, X.branch_office, X.dept_head, X.signing_auth, X.salutation, X.subject, X.reference, X.kind_attention, X.through_proper_channel, X.body, X.status, X.letter_date, X.rcv_ltr, X.hitomi, X.ltr_incl_relation, X.ltr_modify, X.ltr_modify_by, X.modify_confirm, X.organisation, X.letter_category_type, X.letter_stage, X.letter_status, X.letter_to, X.department, X.letter_by, X.issued_to_ref, mstr_emp.fullname, prj_organisation.organisation AS org_name, hr_department.dept_name FROM ltr_details X INNER JOIN mstr_emp ON X.letter_by = mstr_emp.id INNER JOIN prj_organisation ON X.organisation = prj_organisation.id INNER JOIN hr_department ON X.department = hr_department.id WHERE X.modify_confirm = 'YES' AND ((X.letter_status = 0 AND EXISTS (SELECT 1 FROM ltr_issu_approver WHERE approver_stage = X.letter_stage AND approver_stat = 1 AND approver_name = '$apprvl_emp')) OR (X.letter_status = 1 AND X.signing_auth = '$apprvl_emp'))) AS X WHERE 1=1";

        $result = mysqli_query($con, $query);
    
        if (!$result) {
            echo "Query error: " . mysqli_error($con);
            return 0;
        }
    
        $CountOther = mysqli_num_rows($result);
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

function PndIssueLetter($con, $sessionid)
{
    // $maintable = "ltr_req_details";
    // $histrytable = "ltr_hist_table";
    // $field = "req_tbl_status";
    // $field2 = "issue_stage";
    // $created_by = "created_by";
    // $url = "letter/panel/pending_issue_letter.php";
    // $menuid = getMenuById($con, $url);

    // $sub_prjvar = '';
    // $typefield = '';
    // $typevalue = '';
    // $dtlsrefidcol = "parent_id";
    // $dtlsapprovercol = "created_by";
    // $dtlsstatuscol = "approval_status";
    // $tblid = "id";
    // $amntfield = '';
    // $stageColNmHistory = "stage_no";
    // $orgnid_nm = '';
    // $pending_count = gettotal_pendingcount($con, $maintable, $field, $field2, $menuid, $sub_prjvar, $created_by, $histrytable, $typefield, $typevalue, $histrytable, $dtlsrefidcol, $dtlsapprovercol, $dtlsstatuscol, $tblid, $amntfield, $stageColNmHistory, $orgnid_nm);
    // if ($pending_count[0] > 0) {
    //     $pcount = $pending_count[0];
    // } else {
    //     $pcount = 0;
    // }

    // return $pcount;
    $pcount = 0;
    return $pcount;
}

function TotalLtr($con, $sessionid)
{
    $HRPandingLetter = HRPandingLetter($con, $sessionid);
    //$OtherPandingLetter = OtherPandingLetter($con, $sessionid);
    $ReceivedLetter = ReceivedLetter($con, $sessionid);
    $PndIssueLetter = PndIssueLetter($con, $sessionid);
    $count = $HRPandingLetter +  $ReceivedLetter + $PndIssueLetter;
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
// function categoryms($con, $sessionid)
// {
//     if ($sessionid == '594') {
//         $sql = "SELECT * FROM prj_category WHERE status = '0'";
//         $result = mysqli_query($con, $sql);
//         $count = mysqli_num_rows($result);
//         return $count;
//     } else if ($sessionid == '82') {
//         $sql = "SELECT * FROM prj_category WHERE status = '1'";
//         $result = mysqli_query($con, $sql);
//         $count = mysqli_num_rows($result);
//         return $count;
//     }
// }
function categoryms($con, $sessionid) {
    $menulink_url = 'master/mng_category/category_aprvl_list.php';
    $menuid = getMenuById($con, $menulink_url); // provide menu id
    $sessionid = $_SESSION['ERP_SESS_ID'];
    //---pending count 
    $table = 'prj_category'; //- main table name
    $tblid = 'id'; //- main table id Column
    $field = 'status'; //- main table approval status 
    $field2 = 'stage_no'; //- main table stage no 
    $crt_empid = "created_by"; //- main table created by 
    $historytable = "prj_category_message_history"; //- history table 
    $dtlsrefidcol = "parent_id"; //- history table parent id
    $dtlsapprovercol = "message_by"; //- history table approval id
    $dtlsstatuscol = "approve_status"; //- history table aproval status
    $stageColNmHistory = "stage"; //- history table stage no
    //$typefield='having_wu'; //- If we retrieve any type of data from the table, then we can use it. 
    $typefield = "";
    $typevalue = '';
    $amntfield = '';
    $sub_prjvar = 'sprj_id';
    $orgnid = 'org_id';
    $group_id_name = 'group_id';
    $pending_count = gettotal_pendingcount($con, $table, $field, $field2, $menuid, $sub_prjvar, $crt_empid, $historytable, $typefield, $typevalue, $historytable, $dtlsrefidcol, $dtlsapprovercol, $dtlsstatuscol, $tblid, $amntfield, $stageColNmHistory, $orgnid,$group_id_name);

    if ($pending_count[0] > 0) {
        $pend_cunt = $pending_count[0];
    } else {
        $pend_cunt = 0;
        
    }
    return $pend_cunt;
}
function subcategoryms($con, $sessionid) {
    $menulink_url = 'master/mng_subcategory/subcategory_aprvl_list.php';
    $menuid = getMenuById($con, $menulink_url); // provide menu id
    $sessionid = $_SESSION['ERP_SESS_ID'];
    //---pending count 
    $table = 'prj_subcategory'; //- main table name
    $tblid = 'id'; //- main table id Column
    $field = 'status'; //- main table approval status 
    $field2 = 'stage_no'; //- main table stage no 
    $crt_empid = "created_by"; //- main table created by 
    $historytable = "prj_subcategory_message_history"; //- history table 
    $dtlsrefidcol = "parent_id"; //- history table parent id
    $dtlsapprovercol = "message_by"; //- history table approval id
    $dtlsstatuscol = "approve_status"; //- history table aproval status
    $stageColNmHistory = "stage"; //- history table stage no
    //$typefield='having_wu'; //- If we retrieve any type of data from the table, then we can use it. 
    $typefield = "";
    $typevalue = '';
    $amntfield = '';
    $sub_prjvar = 'sprj_id';
    $orgnid = 'org_id';
    $group_id_name = 'group_id';
    $pending_count = gettotal_pendingcount($con, $table, $field, $field2, $menuid, $sub_prjvar, $crt_empid, $historytable, $typefield, $typevalue, $historytable, $dtlsrefidcol, $dtlsapprovercol, $dtlsstatuscol, $tblid, $amntfield, $stageColNmHistory, $orgnid,$group_id_name);

    if ($pending_count[0] > 0) {
        $pend_cunt = $pending_count[0];
    } else {
        $pend_cunt = 0;
        
    }
    return $pend_cunt;
}

function groupms($con, $sessionid) {
    $menulink_url = 'master/mng_group/group_aprvl_list.php';
    $menuid = getMenuById($con, $menulink_url); // provide menu id
    $sessionid = $_SESSION['ERP_SESS_ID'];
    //---pending count 
    $table = 'prj_group'; //- main table name
    $tblid = 'id'; //- main table id Column
    $field = 'status'; //- main table approval status 
    $field2 = 'stage_no'; //- main table stage no 
    $crt_empid = "created_by"; //- main table created by 
    $historytable = "prj_group_message_history"; //- history table 
    $dtlsrefidcol = "parent_id"; //- history table parent id
    $dtlsapprovercol = "message_by"; //- history table approval id
    $dtlsstatuscol = "approve_status"; //- history table aproval status
    $stageColNmHistory = "stage"; //- history table stage no
    //$typefield='having_wu'; //- If we retrieve any type of data from the table, then we can use it. 
    $typefield = "";
    $typevalue = '';
    $amntfield = '';
    $sub_prjvar = 'sprj_id';
    $orgnid = 'org_id';
    $group_id_name = 'group_id';
    $pending_count = gettotal_pendingcount($con, $table, $field, $field2, $menuid, $sub_prjvar, $crt_empid, $historytable, $typefield, $typevalue, $historytable, $dtlsrefidcol, $dtlsapprovercol, $dtlsstatuscol, $tblid, $amntfield, $stageColNmHistory, $orgnid,$group_id_name);

    if ($pending_count[0] > 0) {
        $pend_cunt = $pending_count[0];
    } else {
        $pend_cunt = 0;
        
    }
    return $pend_cunt;
}

function subgroupms($con, $sessionid) {
    $menulink_url = 'master/mng_subgroup/subgroup_aprvl_list.php';
    $menuid = getMenuById($con, $menulink_url); // provide menu id
    $sessionid = $_SESSION['ERP_SESS_ID'];
    //---pending count 
    $table = 'prj_subgroup'; //- main table name
    $tblid = 'id'; //- main table id Column
    $field = 'status'; //- main table approval status 
    $field2 = 'stage_no'; //- main table stage no 
    $crt_empid = "created_by"; //- main table created by 
    $historytable = "prj_subgroup_message_history"; //- history table 
    $dtlsrefidcol = "parent_id"; //- history table parent id
    $dtlsapprovercol = "message_by"; //- history table approval id
    $dtlsstatuscol = "approve_status"; //- history table aproval status
    $stageColNmHistory = "stage"; //- history table stage no
    //$typefield='having_wu'; //- If we retrieve any type of data from the table, then we can use it. 
    $typefield = "";
    $typevalue = '';
    $amntfield = '';
    $sub_prjvar = 'sprj_id';
    $orgnid = 'org_id';
    $group_id_name = 'group_id';
    $pending_count = gettotal_pendingcount($con, $table, $field, $field2, $menuid, $sub_prjvar, $crt_empid, $historytable, $typefield, $typevalue, $historytable, $dtlsrefidcol, $dtlsapprovercol, $dtlsstatuscol, $tblid, $amntfield, $stageColNmHistory, $orgnid,$group_id_name);

    if ($pending_count[0] > 0) {
        $pend_cunt = $pending_count[0];
    } else {
        $pend_cunt = 0;
        
    }
    return $pend_cunt;
}
// function materiams($con, $sessionid)
// {
//     if ($sessionid == '594') {
//         $sql = "SELECT * FROM prj_materia WHERE status = '0'";
//         $result = mysqli_query($con, $sql);
//         $count = mysqli_num_rows($result);
//         return $count;
//     } else if ($sessionid == '82') {
//         $sql = "SELECT * FROM prj_materia WHERE status = '1'";
//         $result = mysqli_query($con, $sql);
//         $count = mysqli_num_rows($result);
//         return $count;
//     }
// }
function mtrl_pend($con, $sessionid) {
    $menulink_url = 'master/manage_material/mtrl_aprvl_list.php';
    $menuid = getMenuById($con, $menulink_url); // provide menu id
    $sessionid = $_SESSION['ERP_SESS_ID'];
    //---pending count 
    $table = 'prj_material'; //- main table name
    $tblid = 'id'; //- main table id Column
    $field = 'status'; //- main table approval status 
    $field2 = 'stage_no'; //- main table stage no 
    $crt_empid = "created_by"; //- main table created by 
    $historytable = "prj_material_message_history"; //- history table 
    $dtlsrefidcol = "meterial_id"; //- history table parent id
    $dtlsapprovercol = "message_by"; //- history table approval id
    $dtlsstatuscol = "approve_status"; //- history table aproval status
    $stageColNmHistory = "stage"; //- history table stage no
    //$typefield='having_wu'; //- If we retrieve any type of data from the table, then we can use it. 
    $typefield = "";
    $typevalue = '';
    $amntfield = '';
    $sub_prjvar = 'sprj_id';
    $orgnid = 'org_id';
    $group_id_name = 'group_id';
    $pending_count = gettotal_pendingcount($con, $table, $field, $field2, $menuid, $sub_prjvar, $crt_empid, $historytable, $typefield, $typevalue, $historytable, $dtlsrefidcol, $dtlsapprovercol, $dtlsstatuscol, $tblid, $amntfield, $stageColNmHistory, $orgnid,$group_id_name);

    if ($pending_count[0] > 0) {
        $pend_cunt = $pending_count[0];
    } else {
        $pend_cunt = 0;
        
    }
    return $pend_cunt;
}
// ----- Material hold------
function mtrl_hold($con, $sessionid) {
    $sessionid = $_SESSION['ERP_SESS_ID'];
    $hold = mysqli_query($con, "SELECT id FROM prj_material WHERE `approval_by` = '$sessionid' AND `status` = '4'");
    $tot_hold = mysqli_num_rows($hold);
    return $tot_hold;  
}
function materiams($con, $sessionid)
{
    $mtrlPending = mtrl_pend($con, $sessionid);
    $mtrlHold    = mtrl_hold($con, $sessionid);

    $totalmtrl =  $mtrlPending + $mtrlHold;
    return $totalmtrl;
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

    // $pending_count = gettotal_pendingcount($con, $maintable, $mainstatus, $mainstage, $menuid, '', $maincreated_by, $histrytable);
$pending_count = 0;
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
    $tblid     = 'id'; //- main table id Column
    $mainstatus = "status"; //= main table where store approval status 
    $mainstage = "stage_no"; //= main table
    $maincreated_by = "created_by"; //= main table created by
    $histrytable = "prj_subproject_apvl_histry"; // - history table 
    $dtlsrefidcol = "subprjid"; //- history table parent id
    $dtlsapprovercol = "apvl_id"; //- history table approval id
    $dtlsstatuscol = "approve_status"; //- history table aproval status
    $stageColNmHistory = "apvl_stage"; //- history table stage no
    //$typefield='having_wu'; //- If we retrieve any type of data from the table, then we can use it. 
    $typefield = "";
    $typevalue = '';
    $amntfield = '';
    $sub_prjvar = 'id';
    $orgnid = '';
    $group_id_name = '';

    $pending_count = gettotal_pendingcount($con, $maintable, $mainstatus, $mainstage, $menuid, $sub_prjvar, $maincreated_by, $histrytable,$typefield,$typevalue,$histrytable,$dtlsrefidcol,$dtlsapprovercol,$dtlsstatuscol,$tblid,$amntfield,$stageColNmHistory,$orgnid,$group_id_name);

    if ($pending_count[0] > 0) {
        $totl_subpcunt = $pending_count[0];
    } else {
        $totl_subpcunt = 0;
    }
    //$totl_subpcunt = 0;
    return $totl_subpcunt;
}
// end master manage Sub-Project Created by Puja


function ttlpendgodown($con, $sessionid)
{
    $url    = 'master/manage_godown/pendinggodown.php';
    $menuid = getMenuById($con, $url);
    $totl   = gettotal_pendingcount($con, 'prj_inventory', 'status', 'stage', $menuid, '', 'created_by', 'prj_inventory_histry');
    $count  = $totl[0];

    $ssesionid = $_SESSION['ERP_SESS_ID'];
    $hold_qry = mysqli_query($con, "SELECT x.*,x.id as xid,y.id,y.fullname as created,a.id,a.fullname,b.id,b.fullname,c.id,c.fullname,z.id,z.parent_name,z.mstr_type_name FROM prj_inventory x JOIN mstr_emp y ON x.created_by=y.id JOIN mstr_emp a ON x.godown_incharge=a.id JOIN mstr_emp b ON x.godown_mngr=b.id JOIN mstr_emp c ON x.godown_keeper=c.id JOIN master_type_dtls z ON x.godown_type=z.id JOIN (SELECT inventory_id, MAX(created_on) AS max_time FROM prj_inventory_histry GROUP BY inventory_id) latest_d ON x.id = latest_d.inventory_id JOIN prj_inventory_histry d ON x.id = d.inventory_id AND latest_d.max_time = d.created_on WHERE x.status = '4' AND (x.created_by = '$sessionid' OR d.approved_by = '$sessionid') AND z.parent_name='master-godowntype' ORDER BY x.`id` DESC");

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
    $totalgodownmsterappr = ttlpendgodown($con, $sessionid);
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
    $get_datas = [];

    $ftchmstrdata = mysqli_query($con, "SELECT y.id as empID, y.fullname as name, z.loc_type 
        FROM hr_employee_service_register x, mstr_emp y, hr_location z 
        WHERE x.ref_id = 0 AND x.emp_name = y.id AND y.status='1' AND x.department_id='19' 
          AND x.location_id=z.id AND z.loc_type='office' 
        UNION 
        (SELECT y.id as empID, x.emp_name as name, z.loc_type 
         FROM hr_employee_service_register x, mstr_emp y, hr_location z 
         WHERE x.ref_id <> 0 AND y.mstr_ref_id = x.ref_id AND y.status='1' AND x.department_id='19' 
           AND x.location_id=z.id AND z.loc_type='office')");

    if ($ftchmstrdata) {
        while ($rows = mysqli_fetch_object($ftchmstrdata)) {
            $get_datas[] = $rows->empID;
        }
    }

    if (!in_array($_SESSION['ERP_SESS_ID'], $get_datas)) {
        return 0;
    }

    $result = mysqli_query($con, "SELECT rescoID FROM `resco_dpr` 
        WHERE `by_Approve_ID`='' AND `status`!='2' 
        GROUP BY `rdate`, `adminId` 
        ORDER BY `rescoID` DESC");

    if (!$result) {
        // echo "Query error: " . mysqli_error($con);
        return 0;
    }

    return mysqli_num_rows($result);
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
// function totalevaluetn($con, $sessionid)
// {  // value evaluation
//     $fstapp = array("489", "615");  // deepika biswal , 615- jogasish barik 
//     $session_id = $_SESSION['ERP_SESS_ID'];
//     if (in_array($session_id, $fstapp)) {
//         $get_val = mysqli_query($con, "SELECT id FROM resco_valuation_add WHERE status = '1' AND apvl_status='0' ORDER BY id DESC");
//         $get_val_atn = mysqli_num_rows($get_val);
//         //return $get_val_atn;
//     } else {
//         $get_val_atn = 0;
//     }
//     return $get_val_atn;
// }
// ----- Valuation pending------
function valuation_pend($con, $sessionid) {
    $menulink_url = 'resco/resco_panel/manage_valuation/valuation_aprvl_list.php';
    $menuid = getMenuById($con, $menulink_url); // provide menu id
    $sessionid = $_SESSION['ERP_SESS_ID'];
    //---pending count 
    $table = 'resco_valuation_add'; //- main table name
    $tblid = 'id'; //- main table id Column
    $field = 'apvl_status'; //- main table approval status 
    $field2 = 'stage_no'; //- main table stage no 
    $crt_empid = "created_by"; //- main table created by 
    $historytable = "resco_valuation_add_apvl"; //- history table 
    $dtlsrefidcol = "valutn_id"; //- history table parent id
    $dtlsapprovercol = "aprvr_id"; //- history table approval id
    $dtlsstatuscol = "status"; //- history table aproval status
    $stageColNmHistory = "stage"; //- history table stage no
    //$typefield='having_wu'; //- If we retrieve any type of data from the table, then we can use it. 
    $typefield = "";
    $typevalue = '';
    $amntfield = '';
    $sub_prjvar = 'subproject_id';
    $orgnid = 'org_nm';
    $group_id_name = 'group_id';
    $pending_count = gettotal_pendingcount($con, $table, $field, $field2, $menuid, $sub_prjvar, $crt_empid, $historytable, $typefield, $typevalue, $historytable, $dtlsrefidcol, $dtlsapprovercol, $dtlsstatuscol, $tblid, $amntfield, $stageColNmHistory, $orgnid,$group_id_name);

    if ($pending_count[0] > 0) {
        $pend_cunt = $pending_count[0];
    } else {
        $pend_cunt = 0;
        
    }
    return $pend_cunt;
}
// ----- valuation hold------
function valuation_hold($con, $sessionid) {
    $sessionid = $_SESSION['ERP_SESS_ID'];
    $hold = mysqli_query($con, "SELECT id FROM resco_valuation_add WHERE `approvl_by` = '$sessionid' AND `apvl_status` = '4'");
    $tot_hold = mysqli_num_rows($hold);
    return $tot_hold;  
}
function totalevaluetn($con, $sessionid)
{
    $valuationPending = valuation_pend($con, $sessionid);
    $valuationHold    = valuation_hold($con, $sessionid);

    $totalvaluation =  $valuationPending + $valuationHold;
    return $totalvaluation;
}
//---------- Resco Unit start---------
// -pending
function resco_prjunit_pend($con, $sessionid)
{
    $menulink_url = 'resco/resco_panel/mng_project_unit/prj_unit_apprv_list.php';
    $menuid = getMenuById($con, $menulink_url); // provide menu id
    $sessionid = $_SESSION['ERP_SESS_ID'];
    //---pending count 
    $table = 'resco_prjdetails'; //- main table name
    $tblid = 'id'; //- main table id Column
    $field = 'apvl_status'; //- main table approval status 
    $field2 = 'stage_no'; //- main table stage no 
    $crt_empid = "created_by"; //- main table created by 
    $historytable = "resco_addunit_appvl"; //- history table 
    $dtlsrefidcol = "addunt_id"; //- history table parent id
    $dtlsapprovercol = "aprovl_by"; //- history table approval id
    $dtlsstatuscol = "approval_status"; //- history table aproval status
    $stageColNmHistory = "apprv_stage"; //- history table stage no
    //$typefield='having_wu'; //- If we retrieve any type of data from the table, then we can use it. 
    $typefield = "";
    $typevalue = '';
    $amntfield = '';
    $sub_prjvar = 'subprj_id';
    $orgnid = 'org_id';
    $pending_count = gettotal_pendingcount($con, $table, $field, $field2, $menuid, $sub_prjvar, $crt_empid, $historytable, $typefield, $typevalue, $historytable, $dtlsrefidcol, $dtlsapprovercol, $dtlsstatuscol, $tblid, $amntfield, $stageColNmHistory, $orgnid);

    if ($pending_count[0] > 0) {
        $pend_cunt = $pending_count[0];
    } else {
        $pend_cunt = 0;
    }
    return $pend_cunt;
}
// -Hold
function resco_prjunit_hold($con, $sessionid)
{
    $sessionid = $_SESSION['ERP_SESS_ID'];
    $hold = mysqli_query($con, "SELECT id FROM resco_prjdetails WHERE status = '1' AND approvl_by = '$sessionid' AND `apvl_status` = '4'");
    $tot_hold = mysqli_num_rows($hold);
    return $tot_hold;
}
function total_unt($con, $sessionid)
{
    $rescoprjunitPending = resco_prjunit_pend($con, $sessionid);
    $rescoprjunitHold    = resco_prjunit_hold($con, $sessionid);

    $totalrescoprjunit =  $rescoprjunitPending + $rescoprjunitHold;
    return $totalrescoprjunit;
}
//---------- Resco Unit End---------


//---------- Resco Device start---------
//-Resco Device Pending 
function rescoDevice_Pending($con, $sessionid)
{
    $menulink_url = 'resco/resco_panel/mng_device/device_approval.php';
    $menuid = getMenuById($con, $menulink_url); // provide menu id
    $sessionid = $_SESSION['ERP_SESS_ID'];
    //---pending count 
    $main_id_name        = "id"; //- main table primary id name
    $maintable           = 'resco_device_details'; //- main table name
    $main_tbl_apvlstatus = 'apval_status'; //- main table approval status 
    $main_tbl_stage      = 'approval_stage'; //- main table stage no 
    $sub_prjvar          = 'sub_project'; //-main table subproject name
    $created_by          = "created_by"; //- main table created by 
    $amntfield           = "";  //-amount column in maintable 
    $histrytable         = "resco_device_detlsapvl"; //- history table 
    $history_fornid      = "devic_id"; //-history table foreign id
    $histry_apvlid       = "approve_by"; //= history table aproval_status by id
    $histry_act_status   = 'status'; //= history table where aproval_status status store
    $stagenocol          = "approvestage"; //- history table stage no
    $typefield           = ''; //- If we retrieve any type of data from the table, then we can use it. 
    $typevalue           = '';
    $orgId               = 'org_id'; //- main table orgnisation column name

    $pending_count = gettotal_pendingcount($con, $maintable, $main_tbl_apvlstatus, $main_tbl_stage, $menuid, $sub_prjvar, $created_by, $histrytable, $typefield, $typevalue, $histrytable, $history_fornid, $histry_apvlid, $histry_act_status, $main_id_name, $amntfield, $stagenocol, $orgId);
    if ($pending_count[0] > 0) {
        $pend_cunt = $pending_count[0];
    } else {
        $pend_cunt = 0;
    }
    return $pend_cunt;
}
//--Resco Client Hold
function rescoDevice_Hold($con, $sessionid)
{
    $sessionid = $_SESSION['ERP_SESS_ID'];
    $hold = mysqli_query($con, "SELECT id FROM resco_add_client WHERE status = '1' AND aproval_by = '$sessionid' AND `apval_status` = '4'");
    $tot_hold = mysqli_num_rows($hold);
    return $tot_hold;
}

function total_devic($con, $sessionid)
{
    $rescoDevicePending = rescoDevice_Pending($con, $sessionid);
    $rescoDeviceHold    = rescoDevice_Hold($con, $sessionid);

    $totalrescoDevice =  $rescoDevicePending + $rescoDeviceHold;

    return $totalrescoDevice;
}
//---------- Resco Device end---------

//---------- Resco Client start---------
//-Resco Client Pending 
function rescoClient_Pending($con, $sessionid)
{
    $menulink_url = 'resco/resco_panel/mng_client/client_approval.php';
    $menuid = getMenuById($con, $menulink_url); // provide menu id
    $sessionid = $_SESSION['ERP_SESS_ID'];
    //---pending count 
    $sql = "SELECT s.id as mainparentid,s.menu_id as menuid,m.id as detailstableid,m.is_parallel,m.stage_no as stage_no,d.id as employeetableid,d.emp_id as employeeid,m.min_amt,m.max_amt from module_approval_matrix s RIGHT JOIN module_approval_matrix_details m on s.id = m.parent_id INNER JOIN module_approval_employee_details d on d.parent_id = m.id WHERE s.menu_id = '" . $menuid . "' AND d.emp_id = '" . $sessionid . "'";
    $res = mysqli_query($con, $sql);
    $stage_details = mysqli_fetch_object($res);
    $stage_no = $stage_details->stage_no;
    $prllel_id = $stage_details->is_parallel;
    $min_amnt = $stage_details->min_amt;
    $max_amnt = $stage_details->max_amt;
    $totalapprovalstage =  getTotalapprovalstage($con, $menuid, $min_amnt, $max_amnt);

    if ($stage_no == 0) {

        if ($prllel_id == '1') {
            $stagevalue = $totalapprovalstage - 1;
            $wherecon1 .= " AND x.`apval_status` IN ('0','2') AND (x.currentapprovalstage = '" . $stagevalue . "' OR x.currentapprovalstage < '" . $stagevalue . "')";
        } else {
            $wherecon1 .= " AND x.`apval_status` IN ('0','2') ";
        }
    } else {
        if ($prllel_id == '1') {
            $stagevalue = $stage_no - 1;
            $stageval = $totalapprovalstage - 1;
            //$wherecon1 .= " AND x.`apval_status` IN ('0','2') AND (x.currentapprovalstage = '" . $stagevalue . "' OR x.currentapprovalstage = '" . $stageval . "')";
            $wherecon1 .= " AND x.`apval_status` IN ('0','2') ";
        } else {
            $wherecon1 .= " AND x.`apval_status` IN ('0','2') ";
        }
    }
    $test = "SELECT x.id AS main_id, x.created_by AS created_by_id, x.apval_status,x.currentapprovalstage, p.id AS project_id, p.ptype_org, sp.id AS subproject_id FROM resco_add_client x  
        LEFT JOIN prj_project p ON x.prj_id = p.id 
        LEFT JOIN prj_subproject sp ON x.subprj_id = sp.id
        LEFT JOIN `prj_organisation` o ON p.ptype_org = o.id WHERE x.status = '1' $wherecon1 ORDER BY x.`id` DESC";
    $result = mysqli_query($con, $test);
    $pend_cunt = 0;
    while ($fetchp = mysqli_fetch_object($result)) {
        $main_id = $fetchp->main_id;
        $org_id = $fetchp->ptype_org;
        $prj_id = $fetchp->project_id;
        $subprj_id = $fetchp->subproject_id;
        $created_by = $fetchp->created_by_id;
        $approve_status = $fetchp->apval_status;
        $stage_no = $fetchp->currentapprovalstage;
        $deptid = getdeptid($con, $created_by);
        $histrytable = "resco_add_client_apvl"; //- history table 
        $history_fornid = "clint_id";
        $histry_apvlid = "approve_by"; //= history table approve_status by id
        $histry_act_status = 'status'; //= history table where approve_status status store
        $histry_remrk = "remark"; //history table 
        $stagenocol = "approvedstage"; //- history table stage no
        $request_amount = "";
        $main_id_name = 'id';

        $approver = getapprover($con, $menuid, $stage_no, $approve_status, $prj_id, $subprj_id, $deptid, $request_amount, $created_by, $histrytable, $history_fornid, $main_id, $histry_act_status, $stagenocol, $histry_apvlid, $org_id);
        $approvers_array = explode(',', $approver);
        if (in_array($sessionid, $approvers_array)) {
            $pend_cunt++;
        }
    }
    return $pend_cunt;
}
//--Resco Client Hold
function rescoClient_Hold($con, $sessionid)
{
    $sessionid = $_SESSION['ERP_SESS_ID'];
    $hold = mysqli_query($con, "SELECT id FROM resco_add_client WHERE status = '1' AND aproval_by = '$sessionid' AND `apval_status` = '4'");
    $tot_hold = mysqli_num_rows($hold);
    return $tot_hold;
}

function total_client($con, $sessionid)
{
    $rescoClientPending = rescoClient_Pending($con, $sessionid);
    $rescoClientHold    = rescoClient_Hold($con, $sessionid);

    $totalrescoClient =  $rescoClientPending + $rescoClientHold;

    return $totalrescoClient;
}
//---------- Resco Client end---------
/*function total_client($con, $sessionid)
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
}*/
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
    $totalmstrpurapprcount = master_pur_TotalCount($con, $sessionid);
    $Totalmeeting = ttl_meet($con, $sessionid);
    $dpraprrelaxpending = dpraprrelaxpending($con, $sessionid);
    $ttllegal = Totallegal($con, $sessionid);
    $total_mng_opn_blnc = TotalOpnBlnc($con, $sessionid);
    $creditorblocking = creditorblockingcount($con, $sessionid); //-Creditor Blocking
    $creditorunblocking = creditorunblockingcount($con, $sessionid);
    $auto_blocking = creditor_customer_auto_blockingcount($con, $sessionid);
    $customerblocking   = customerblockingcount($con, $sessionid);
    $customerunblocking = customerunblockingcount($con, $sessionid);
    $TotalinventoryApproval = TotalinventoryApproval($con,$sessionid);
    $virtual_account    = virtual_account_count($con, $sessionid);
    $creditorblacklistingcount = creditorblacklistingcount($con, $sessionid);
    $creditorwhitelistingcount = creditorwhitelistingcount($con, $sessionid);
    $count = $virtual_account + $TotalLtrApproval + $ttlpendbnkacc + $TotalprojectApproval + $totalBeneficiaryAppr + $totalarrearmsterappr + $totallocationapprcount + $TotalorgCount + $TotalbankCount + $Totalcustomerapprvl + $total_pending_creditor + $totalmstrpurapprcount + $totalmstrhrapprcount + $totalgodownmsterappr + $Totalmeeting + $total_pending_policy + $total_pending_quality + $dpraprrelaxpending + $ttllegal + $total_mng_opn_blnc + $creditorblocking + $creditorunblocking + $auto_blocking + $customerblocking + $customerunblocking + $TotalinventoryApproval + $creditorwhitelistingcount + $creditorblacklistingcount;
    return $count;
}


//--Creditor Blocking--20-11-25 (santosh)
function virtual_account_count($con, $sessionid)
{
    $table             = 'fin_beneficiary_virtual_accuntdtls'; //main table name
    $field             = 'apvl_status'; //main table status name
    $field2            = 'stage_no'; //main stage number name
    $url               = "master_fin/virtual_account_addition/pending_virtual_account.php";
    $menuid            =  getMenuById($con, $url); //menu id
    $sub_prjvar        = 'subprj_id'; //sub project
    $crt_empid         = 'created_by'; //created by
    $historytable      = 'fin_beneficiary_virtual_accunt_apvl'; //history table
    $typefield         = '';
    $typevalue         = '';
    $dtlstable         = $historytable; // history table name
    $dtlsrefidcol      = 'benficary_acunt_id'; // history table parent id
    $dtlsapprovercol   = 'aprvl_id'; //approver id column name
    $dtlsstatuscol     = 'act_status'; // status column name from history table
    $tblid             = 'id'; // primary key name of main table
    $amntfield         = ''; //amount column name in main table
    $stageColNmHistory = 'aprvl_stage'; //history table stage column name
    $org               = 'org_id'; //organissation
    $group_id_name     = 'group_id'; //group id column name in history table

    $pending = gettotal_pendingcount($con, $table, $field, $field2, $menuid, $sub_prjvar, $crt_empid, $historytable, $typefield, $typevalue, $dtlstable, $dtlsrefidcol, $dtlsapprovercol, $dtlsstatuscol, $tblid, $amntfield, $stageColNmHistory, $org, $group_id_name);
    $pendingcount = $pending[0];
    return $pendingcount;
}


function creditorblockingcount($con, $sessionid)
{
    $table             = 'fin_creditor_blocking'; //main table name
    $field             = 'apv_status'; //main table status name
    $field2            = 'stage_no'; //main stage number name
    $url               = "master_fin/Manage_Creditor_Blocking/pending_creditor_blocking.php?type=1";
    $menuid            =  getMenuById($con, $url); //menu id
    $sub_prjvar        = 'subprj_id'; //sub project
    $crt_empid         = 'created_by'; //created by
    $historytable      = 'fin_creditor_blocking_history'; //history table
    $typefield         = 'blk_unblk_type';
    $typevalue         =  1;
    $dtlstable         =  $historytable; // history table name
    $dtlsrefidcol      = 'parent_id'; // history table parent id
    $dtlsapprovercol   = 'approve_by'; //approver id column name
    $dtlsstatuscol     = 'status'; // status column name from history table
    $tblid             = 'id'; // primary key name of main table
    $amntfield         = ''; //amount column name in main table
    $stageColNmHistory = 'stage'; //history table stage column name
    $org               = 'org_id'; //organissation

    $pending = gettotal_pendingcount($con, $table, $field, $field2, $menuid, $sub_prjvar, $crt_empid, $historytable, $typefield, $typevalue, $dtlstable, $dtlsrefidcol, $dtlsapprovercol, $dtlsstatuscol, $tblid, $amntfield, $stageColNmHistory, $org);
    $pendingcount = $pending[0];
    return $pendingcount;
}
function creditorunblockingcount($con, $sessionid)
{
    $table             = 'fin_creditor_blocking'; //main table name
    $field             = 'apv_status'; //main table status name
    $field2            = 'stage_no'; //main stage number name
    $url               = "master_fin/Manage_Creditor_Blocking/pending_creditor_blocking.php?type=0";
    $menuid            =  getMenuById($con, $url); //menu id
    $sub_prjvar        = 'subprj_id'; //sub project
    $crt_empid         = 'created_by'; //created by
    $historytable      = 'fin_creditor_blocking_history'; //history table
    $typefield         = 'blk_unblk_type';
    $typevalue         =  0;
    $dtlstable         =  $historytable; // history table name
    $dtlsrefidcol      = 'parent_id'; // history table parent id
    $dtlsapprovercol   = 'approve_by'; //approver id column name
    $dtlsstatuscol     = 'status'; // status column name from history table
    $tblid             = 'id'; // primary key name of main table
    $amntfield         = ''; //amount column name in main table
    $stageColNmHistory = 'stage'; //history table stage column name
    $org               = 'org_id'; //organissation

    $pending = gettotal_pendingcount($con, $table, $field, $field2, $menuid, $sub_prjvar, $crt_empid, $historytable, $typefield, $typevalue, $dtlstable, $dtlsrefidcol, $dtlsapprovercol, $dtlsstatuscol, $tblid, $amntfield, $stageColNmHistory, $org);
    $pendingcount = $pending[0];
    return $pendingcount;
}

function customerblockingcount($con, $sessionid)
{
    $table             = 'fin_customer_blocking'; //main table name
    $field             = 'apv_status'; //main table status name
    $field2            = 'stage_no'; //main stage number name
    $url               = "master_fin/Manage_Customer_Blocking/pending_customer_blocking.php?type=1";
    $menuid            =  getMenuById($con, $url); //menu id
    $sub_prjvar        = 'subprj_id'; //sub project
    $crt_empid         = 'created_by'; //created by
    $historytable      = 'fin_customer_blocking_history'; //history table
    $typefield         = 'blk_unblk_type';
    $typevalue         =  '1';
    $dtlstable         =  $historytable; // history table name
    $dtlsrefidcol      = 'parent_id'; // history table parent id
    $dtlsapprovercol   = 'approve_by'; //approver id column name
    $dtlsstatuscol     = 'status'; // status column name from history table
    $tblid             = 'id'; // primary key name of main table
    $amntfield         = ''; //amount column name in main table
    $stageColNmHistory = 'stage'; //history table stage column name
    $org               = 'org_id'; //organissation

    $pending = gettotal_pendingcount($con, $table, $field, $field2, $menuid, $sub_prjvar, $crt_empid, $historytable, $typefield, $typevalue, $dtlstable, $dtlsrefidcol, $dtlsapprovercol, $dtlsstatuscol, $tblid, $amntfield, $stageColNmHistory, $org);
    $pendingcount = $pending[0];
    return $pendingcount;
}
function customerunblockingcount($con, $sessionid)
{
    $table             = 'fin_customer_blocking'; //main table name
    $field             = 'apv_status'; //main table status name
    $field2            = 'stage_no'; //main stage number name
    $url               = "master_fin/Manage_Customer_Blocking/pending_customer_blocking.php?type=0";
    $menuid            =  getMenuById($con, $url); //menu id
    $sub_prjvar        = 'subprj_id'; //sub project
    $crt_empid         = 'created_by'; //created by
    $historytable      = 'fin_customer_blocking_history'; //history table
    $typefield         = 'blk_unblk_type';
    $typevalue         =  '0';
    $dtlstable         =  $historytable; // history table name
    $dtlsrefidcol      = 'parent_id'; // history table parent id
    $dtlsapprovercol   = 'approve_by'; //approver id column name
    $dtlsstatuscol     = 'status'; // status column name from history table
    $tblid             = 'id'; // primary key name of main table
    $amntfield         = ''; //amount column name in main table
    $stageColNmHistory = 'stage'; //history table stage column name
    $org               = 'org_id'; //organissation

    $pending = gettotal_pendingcount($con, $table, $field, $field2, $menuid, $sub_prjvar, $crt_empid, $historytable, $typefield, $typevalue, $dtlstable, $dtlsrefidcol, $dtlsapprovercol, $dtlsstatuscol, $tblid, $amntfield, $stageColNmHistory, $org);
    $pendingcount = $pending[0];
    return $pendingcount;
}

function creditor_customer_auto_blockingcount($con, $sessionid)
{
    $table             = 'fin_creditor_customer_auto_blocking'; //main table name
    $field             = 'apv_status'; //main table status name
    $field2            = 'stage_no'; //main stage number name
    $url               = "master_fin/ManageCreditorCustomerAutoBlocking/pending_auto_blocking.php";
    $menuid            =  getMenuById($con, $url); //menu id
    $sub_prjvar        = ''; //sub project
    $crt_empid         = 'created_by'; //created by
    $historytable      = 'fin_creditor_customer_auto_blocking_history'; //history table
    $typefield         = '';
    $typevalue         = '';
    $dtlstable         =  $historytable; // history table name
    $dtlsrefidcol      = 'parent_id'; // history table parent id
    $dtlsapprovercol   = 'approve_by'; //approver id column name
    $dtlsstatuscol     = 'status'; // status column name from history table
    $tblid             = 'id'; // primary key name of main table
    $amntfield         = ''; //amount column name in main table
    $stageColNmHistory = 'stage'; //history table stage column name
    $org               = ''; //organissation

    $pending = gettotal_pendingcount($con, $table, $field, $field2, $menuid, $sub_prjvar, $crt_empid, $historytable, $typefield, $typevalue, $dtlstable, $dtlsrefidcol, $dtlsapprovercol, $dtlsstatuscol, $tblid, $amntfield, $stageColNmHistory, $org);
    $pendingcount = $pending[0];
    return $pendingcount;
}

//Inventory Master Functions
function prj_crdlmt($con,$sessionid){
    $maintable = "invt_prj_crdlmt";
    $field = 'status';
    $field2 = 'stage';
    $url = "master/inventory/credit_limit/project_credit_limit/my_pending.php";
    $menuid = getMenuById($con, $url);
    $sub_prjvar = 'sub_prj_name';
    $created_by = 'created_by';
    $histrytable = "invt_prj_crdlmt_hist";
    $typefield = '';
    $typevalue = '';
    $dtlstable = "invt_prj_crdlmt_hist";
    $dtlsrefidcol = 'par_id';
    $dtlsapprovercol = 'created_by';
    $dtlsstatuscol = 'status';
    $tblid = 'id';
    $amntfield = '';
    $stageColNmHistory = 'stage';
    $orgnid_nm = 'orgn_name';
    $group_id_nm = 'group_id';

    $pending_count = gettotal_pendingcount($con, $maintable, $field, $field2, $menuid, $sub_prjvar, $created_by, $histrytable, $typefield, $typevalue, $histrytable, $dtlsrefidcol, $dtlsapprovercol, $dtlsstatuscol, $tblid, $amntfield, $stageColNmHistory, $orgnid_nm, $group_id_nm);

    if ($pending_count[0] > 0) {
        $pcount = $pending_count[0];
    } else {
        $pcount = 0;
    }
    return $pcount;
}


function bu_crdlmt($con,$sessionid){
    $maintable = "invt_bu_crdlmt";
    $field = 'status';
    $field2 = 'stage';
    $url = "master/inventory/credit_limit/bu_credit_limit/my_pending.php";
    $menuid = getMenuById($con, $url);
    $sub_prjvar = 'sub_prj_name';
    $created_by = 'created_by';
    $histrytable = "invt_bu_crdlmt_hist";
    $typefield = '';
    $typevalue = '';
    $dtlstable = "invt_bu_crdlmt_hist";
    $dtlsrefidcol = 'par_id';
    $dtlsapprovercol = 'created_by';
    $dtlsstatuscol = 'status';
    $tblid = 'id';
    $amntfield = '';
    $stageColNmHistory = 'stage';
    $orgnid_nm = 'orgn_name';
    $group_id_nm = 'group_id';

    $pending_count = gettotal_pendingcount($con, $maintable, $field, $field2, $menuid, $sub_prjvar, $created_by, $histrytable, $typefield, $typevalue, $histrytable, $dtlsrefidcol, $dtlsapprovercol, $dtlsstatuscol, $tblid, $amntfield, $stageColNmHistory, $orgnid_nm, $group_id_nm);

    if ($pending_count[0] > 0) {
        $pcount = $pending_count[0];
    } else {
        $pcount = 0;
    }
    return $pcount;
}

function mtrl_crdlmt($con,$sessionid){
    $maintable = "invt_mtrl_crdlmt";
    $field = 'status';
    $field2 = 'stage';
    $url = "master/inventory/credit_limit/mtrl_credit_limit/my_pending.php";
    $menuid = getMenuById($con, $url);
    $sub_prjvar = 'sub_prj_name';
    $created_by = 'created_by';
    $histrytable = "invt_mtrl_crdlmt_hist";
    $typefield = '';
    $typevalue = '';
    $dtlstable = "invt_mtrl_crdlmt_hist";
    $dtlsrefidcol = 'par_id';
    $dtlsapprovercol = 'created_by';
    $dtlsstatuscol = 'status';
    $tblid = 'id';
    $amntfield = '';
    $stageColNmHistory = 'stage';
    $orgnid_nm = 'orgn_name';
    $group_id_nm = 'group_id';

    $pending_count = gettotal_pendingcount($con, $maintable, $field, $field2, $menuid, $sub_prjvar, $created_by, $histrytable, $typefield, $typevalue, $histrytable, $dtlsrefidcol, $dtlsapprovercol, $dtlsstatuscol, $tblid, $amntfield, $stageColNmHistory, $orgnid_nm, $group_id_nm);

    if ($pending_count[0] > 0) {
        $pcount = $pending_count[0];
    } else {
        $pcount = 0;
    }
    return $pcount;
}

function org_crdlmt($con,$sessionid){
    $maintable = "invt_org_crdlmt";
    $field = 'status';
    $field2 = 'stage';
    $url = "master/inventory/credit_limit/org_credit_limit/my_pending.php";
    $menuid = getMenuById($con, $url);
    $sub_prjvar = 'sub_prj_name';
    $created_by = 'created_by';
    $histrytable = "invt_org_crdlmt_hist";
    $typefield = '';
    $typevalue = '';
    $dtlstable = "invt_org_crdlmt_hist";
    $dtlsrefidcol = 'par_id';
    $dtlsapprovercol = 'created_by';
    $dtlsstatuscol = 'status';
    $tblid = 'id';
    $amntfield = '';
    $stageColNmHistory = 'stage';
    $orgnid_nm = 'orgn_name';
    $group_id_nm = 'group_id';

    $pending_count = gettotal_pendingcount($con, $maintable, $field, $field2, $menuid, $sub_prjvar, $created_by, $histrytable, $typefield, $typevalue, $histrytable, $dtlsrefidcol, $dtlsapprovercol, $dtlsstatuscol, $tblid, $amntfield, $stageColNmHistory, $orgnid_nm, $group_id_nm);

    if ($pending_count[0] > 0) {
        $pcount = $pending_count[0];
    } else {
        $pcount = 0;
    }
    return $pcount;
}

function gdwn_crdlmt($con,$sessionid){
    $maintable = "invt_gdwn_crdlmt";
    $field = 'status';
    $field2 = 'stage';
    $url = "master/inventory/credit_limit/gdwn_credit_limit/my_pending.php";
    $menuid = getMenuById($con, $url);
    $sub_prjvar = 'sub_prj_name';
    $created_by = 'created_by';
    $histrytable = "invt_gdwn_crdlmt_hist";
    $typefield = '';
    $typevalue = '';
    $dtlstable = "invt_gdwn_crdlmt_hist";
    $dtlsrefidcol = 'par_id';
    $dtlsapprovercol = 'created_by';
    $dtlsstatuscol = 'status';
    $tblid = 'id';
    $amntfield = '';
    $stageColNmHistory = 'stage';
    $orgnid_nm = 'orgn_name';
    $group_id_nm = 'group_id';

    $pending_count = gettotal_pendingcount($con, $maintable, $field, $field2, $menuid, $sub_prjvar, $created_by, $histrytable, $typefield, $typevalue, $histrytable, $dtlsrefidcol, $dtlsapprovercol, $dtlsstatuscol, $tblid, $amntfield, $stageColNmHistory, $orgnid_nm, $group_id_nm);

    if ($pending_count[0] > 0) {
        $pcount = $pending_count[0];
    } else {
        $pcount = 0;
    }
    return $pcount;
}

function vndr_crdlmt($con,$sessionid){
    $maintable = "invt_vndr_crdlmt";
    $field = 'status';
    $field2 = 'stage';
    $url = "master/inventory/credit_limit/vndr_credit_limit/my_pending.php";
    $menuid = getMenuById($con, $url);
    $sub_prjvar = 'sub_prj_name';
    $created_by = 'created_by';
    $histrytable = "invt_vndr_crdlmt_hist";
    $typefield = '';
    $typevalue = '';
    $dtlstable = "invt_vndr_crdlmt_hist";
    $dtlsrefidcol = 'par_id';
    $dtlsapprovercol = 'created_by';
    $dtlsstatuscol = 'status';
    $tblid = 'id';
    $amntfield = '';
    $stageColNmHistory = 'stage';
    $orgnid_nm = 'orgn_name';
    $group_id_nm = 'group_id';

    $pending_count = gettotal_pendingcount($con, $maintable, $field, $field2, $menuid, $sub_prjvar, $created_by, $histrytable, $typefield, $typevalue, $histrytable, $dtlsrefidcol, $dtlsapprovercol, $dtlsstatuscol, $tblid, $amntfield, $stageColNmHistory, $orgnid_nm, $group_id_nm);

    if ($pending_count[0] > 0) {
        $pcount = $pending_count[0];
    } else {
        $pcount = 0;
    }
    return $pcount;
}

function zone_crdlmt($con,$sessionid){
    $maintable = "invt_zone_crdlmt";
    $field = 'status';
    $field2 = 'stage';
    $url = "master/inventory/credit_limit/zone_credit_limit/my_pending.php";
    $menuid = getMenuById($con, $url);
    $sub_prjvar = 'sub_prj_name';
    $created_by = 'created_by';
    $histrytable = "invt_zone_crdlmt_hist";
    $typefield = '';
    $typevalue = '';
    $dtlstable = "invt_zone_crdlmt_hist";
    $dtlsrefidcol = 'par_id';
    $dtlsapprovercol = 'created_by';
    $dtlsstatuscol = 'status';
    $tblid = 'id';
    $amntfield = '';
    $stageColNmHistory = 'stage';
    $orgnid_nm = 'orgn_name';
    $group_id_nm = 'group_id';

    $pending_count = gettotal_pendingcount($con, $maintable, $field, $field2, $menuid, $sub_prjvar, $created_by, $histrytable, $typefield, $typevalue, $histrytable, $dtlsrefidcol, $dtlsapprovercol, $dtlsstatuscol, $tblid, $amntfield, $stageColNmHistory, $orgnid_nm, $group_id_nm);

    if ($pending_count[0] > 0) {
        $pcount = $pending_count[0];
    } else {
        $pcount = 0;
    }
    return $pcount;
}

function seg_crdlmt($con,$sessionid){
    $maintable = "invt_seg_crdlmt";
    $field = 'status';
    $field2 = 'stage';
    $url = "master/inventory/credit_limit/seg_credit_limit/my_pending.php";
    $menuid = getMenuById($con, $url);
    $sub_prjvar = 'sub_prj_name';
    $created_by = 'created_by';
    $histrytable = "invt_seg_crdlmt_hist";
    $typefield = '';
    $typevalue = '';
    $dtlstable = "invt_seg_crdlmt_hist";
    $dtlsrefidcol = 'par_id';
    $dtlsapprovercol = 'created_by';
    $dtlsstatuscol = 'status';
    $tblid = 'id';
    $amntfield = '';
    $stageColNmHistory = 'stage';
    $orgnid_nm = 'orgn_name';
    $group_id_nm = 'group_id';

    $pending_count = gettotal_pendingcount($con, $maintable, $field, $field2, $menuid, $sub_prjvar, $created_by, $histrytable, $typefield, $typevalue, $histrytable, $dtlsrefidcol, $dtlsapprovercol, $dtlsstatuscol, $tblid, $amntfield, $stageColNmHistory, $orgnid_nm, $group_id_nm);

    if ($pending_count[0] > 0) {
        $pcount = $pending_count[0];
    } else {
        $pcount = 0;
    }
    return $pcount;
}

function TotalinventoryApproval($con,$sessionid){
    $prj_crdlmt = prj_crdlmt($con,$sessionid);
    $bu_crdlmt = bu_crdlmt($con,$sessionid);
    $mtrl_crdlmt = mtrl_crdlmt($con,$sessionid);
    $org_crdlmt = org_crdlmt($con,$sessionid);
    $gdwn_crdlmt = gdwn_crdlmt($con,$sessionid);
    $vndr_crdlmt = vndr_crdlmt($con,$sessionid);
    $zone_crdlmt = zone_crdlmt($con,$sessionid);
    $seg_crdlmt = seg_crdlmt($con,$sessionid);
    $count = $prj_crdlmt + $bu_crdlmt + $mtrl_crdlmt + $org_crdlmt + $gdwn_crdlmt + $vndr_crdlmt + $zone_crdlmt + $seg_crdlmt;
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
// function mngstate($con, $sessionid)
// {
//     $url = "master/manage_location/mngstate.php";
//     $menuid = getMenuById($con, $url);
//     $table = 'prj_state';
//     $field = 'status';
//     $field2 = 'stage_no';
//     $crt_empid = 'created_by';
//     $historytable = 'prj_state_history_details';
//     $ld = gettotal_pendingcount($con, $table, $field, $field2, $menuid, '', $crt_empid, $historytable);
//     return $ld[0];
// }
function state_pend($con, $sessionid) {
    $menulink_url = 'master/manage_location/manage_state/st_aprvl_list.php';
    $menuid = getMenuById($con, $menulink_url); // provide menu id
    $sessionid = $_SESSION['ERP_SESS_ID'];
    //---pending count 
    $table = 'prj_state'; //- main table name
    $tblid = 'id'; //- main table id Column
    $field = 'status'; //- main table approval status 
    $field2 = 'stage_no'; //- main table stage no 
    $crt_empid = "created_by"; //- main table created by 
    $historytable = "prj_state_history_details"; //- history table 
    $dtlsrefidcol = "parent_id"; //- history table parent id
    $dtlsapprovercol = "created_by"; //- history table approval id
    $dtlsstatuscol = "approve_status"; //- history table aproval status
    $stageColNmHistory = "stage_no"; //- history table stage no
    //$typefield='having_wu'; //- If we retrieve any type of data from the table, then we can use it. 
    $typefield = "";
    $typevalue = '';
    $amntfield = '';
    $sub_prjvar = 'sprj_id';
    $orgnid = 'org_id';
    $group_id_name = 'group_id';
    $pending_count = gettotal_pendingcount($con, $table, $field, $field2, $menuid, $sub_prjvar, $crt_empid, $historytable, $typefield, $typevalue, $historytable, $dtlsrefidcol, $dtlsapprovercol, $dtlsstatuscol, $tblid, $amntfield, $stageColNmHistory, $orgnid,$group_id_name);

    if ($pending_count[0] > 0) {
        $pend_cunt = $pending_count[0];
    } else {
        $pend_cunt = 0;
        
    }
    return $pend_cunt;
}
// ----- State hold------
function state_hold($con, $sessionid) {
    $sessionid = $_SESSION['ERP_SESS_ID'];
    $hold = mysqli_query($con, "SELECT id FROM prj_state WHERE `approval_by` = '$sessionid' AND `status` = '4'");
    $tot_hold = mysqli_num_rows($hold);
    return $tot_hold;  
}
function mngstate($con, $sessionid)
{
    $statePending = state_pend($con, $sessionid);
    $stateHold    = state_hold($con, $sessionid);

    $totalstate =  $statePending + $stateHold;
    return $totalstate;
}
// function mngdistrict($con, $sessionid)
// {
//     $url = "master/manage_location/mngdistrict.php";
//     $menuid = getMenuById($con, $url);
//     $table = 'prj_district';
//     $field = 'status';
//     $field2 = 'stage_no';
//     $crt_empid = 'created_by';
//     $historytable = 'prj_district_history_details';
//     $ld = gettotal_pendingcount($con, $table, $field, $field2, $menuid, '', $crt_empid, $historytable);
//     return $ld[0];
// }
function dist_pend($con, $sessionid) {
    $menulink_url = 'master/manage_location/manage_dist/dist_aprvl_list.php';
    $menuid = getMenuById($con, $menulink_url); // provide menu id
    $sessionid = $_SESSION['ERP_SESS_ID'];
    //---pending count 
    $table = 'prj_district'; //- main table name
    $tblid = 'id'; //- main table id Column
    $field = 'status'; //- main table approval status 
    $field2 = 'stage_no'; //- main table stage no 
    $crt_empid = "created_by"; //- main table created by 
    $historytable = "prj_district_history_details"; //- history table 
    $dtlsrefidcol = "parent_id"; //- history table parent id
    $dtlsapprovercol = "created_by"; //- history table approval id
    $dtlsstatuscol = "approve_status"; //- history table aproval status
    $stageColNmHistory = "stage_no"; //- history table stage no
    //$typefield='having_wu'; //- If we retrieve any type of data from the table, then we can use it. 
    $typefield = "";
    $typevalue = '';
    $amntfield = '';
    $sub_prjvar = 'sprj_id';
    $orgnid = 'org_id';
    $group_id_name = 'group_id';
    $pending_count = gettotal_pendingcount($con, $table, $field, $field2, $menuid, $sub_prjvar, $crt_empid, $historytable, $typefield, $typevalue, $historytable, $dtlsrefidcol, $dtlsapprovercol, $dtlsstatuscol, $tblid, $amntfield, $stageColNmHistory, $orgnid,$group_id_name);

    if ($pending_count[0] > 0) {
        $pend_cunt = $pending_count[0];
    } else {
        $pend_cunt = 0;
        
    }
    return $pend_cunt;
}
// ----- District hold------
function dist_hold($con, $sessionid) {
    $sessionid = $_SESSION['ERP_SESS_ID'];
    $hold = mysqli_query($con, "SELECT id FROM prj_district WHERE `approval_by` = '$sessionid' AND `status` = '4'");
    $tot_hold = mysqli_num_rows($hold);
    return $tot_hold;  
}
function mngdistrict($con, $sessionid)
{
    $distPending = dist_pend($con, $sessionid);
    $distHold    = dist_hold($con, $sessionid);

    $totaldist =  $distPending + $distHold;
    return $totaldist;
}

// function mngblock($con, $sessionid)
// {
//     $url = "master/manage_location/mngblock.php";
//     $menuid = getMenuById($con, $url);
//     $table = 'prj_block';
//     $field = 'status';
//     $field2 = 'stage_no';
//     $crt_empid = 'created_by';
//     $historytable = 'prj_block_history_details';
//     $ld = gettotal_pendingcount($con, $table, $field, $field2, $menuid, '', $crt_empid, $historytable);
//     return $ld[0];
// }
// ----- block pending------
function blk_pend($con, $sessionid) {
    $menulink_url = 'master/manage_location/manage_block/block_aprvl_list.php';
    $menuid = getMenuById($con, $menulink_url); // provide menu id
    $sessionid = $_SESSION['ERP_SESS_ID'];
    //---pending count 
    $table = 'prj_block'; //- main table name
    $tblid = 'id'; //- main table id Column
    $field = 'status'; //- main table approval status 
    $field2 = 'stage_no'; //- main table stage no 
    $crt_empid = "created_by"; //- main table created by 
    $historytable = "prj_block_history_details"; //- history table 
    $dtlsrefidcol = "parent_id"; //- history table parent id
    $dtlsapprovercol = "created_by"; //- history table approval id
    $dtlsstatuscol = "approve_status"; //- history table aproval status
    $stageColNmHistory = "stage_no"; //- history table stage no
    //$typefield='having_wu'; //- If we retrieve any type of data from the table, then we can use it. 
    $typefield = "";
    $typevalue = '';
    $amntfield = '';
    $sub_prjvar = 'sprj_id';
    $orgnid = 'org_id';
    $group_id_name = 'group_id';
    $pending_count = gettotal_pendingcount($con, $table, $field, $field2, $menuid, $sub_prjvar, $crt_empid, $historytable, $typefield, $typevalue, $historytable, $dtlsrefidcol, $dtlsapprovercol, $dtlsstatuscol, $tblid, $amntfield, $stageColNmHistory, $orgnid,$group_id_name);

    if ($pending_count[0] > 0) {
        $pend_cunt = $pending_count[0];
    } else {
        $pend_cunt = 0;
        
    }
    return $pend_cunt;
}
// ----- block hold------
function blk_hold($con, $sessionid) {
    $sessionid = $_SESSION['ERP_SESS_ID'];
    $hold = mysqli_query($con, "SELECT id FROM prj_block WHERE `approval_by` = '$sessionid' AND `status` = '4'");
    $tot_hold = mysqli_num_rows($hold);
    return $tot_hold;  
}
function mngblock($con, $sessionid)
{
    $blkPending = blk_pend($con, $sessionid);
    $blkHold    = blk_hold($con, $sessionid);

    $totalblk =  $blkPending + $blkHold;
    return $totalblk;
}

// ----- gp pending------
function gp_pend($con, $sessionid) {
    $menulink_url = 'master/manage_location/manage_gp/gp_aprvl_list.php';
    $menuid = getMenuById($con, $menulink_url); // provide menu id
    $sessionid = $_SESSION['ERP_SESS_ID'];
    //---pending count 
    $table = 'prj_gpanchayat'; //- main table name
    $tblid = 'id'; //- main table id Column
    $field = 'status'; //- main table approval status 
    $field2 = 'stage_no'; //- main table stage no 
    $crt_empid = "created_by"; //- main table created by 
    $historytable = "prj_gpanchayat_history_details"; //- history table 
    $dtlsrefidcol = "parent_id"; //- history table parent id
    $dtlsapprovercol = "created_by"; //- history table approval id
    $dtlsstatuscol = "approve_status"; //- history table aproval status
    $stageColNmHistory = "stage_no"; //- history table stage no
    //$typefield='having_wu'; //- If we retrieve any type of data from the table, then we can use it. 
    $typefield = "";
    $typevalue = '';
    $amntfield = '';
    $sub_prjvar = 'sprj_id';
    $orgnid = 'org_id';
    $group_id_name = 'group_id';
    $pending_count = gettotal_pendingcount($con, $table, $field, $field2, $menuid, $sub_prjvar, $crt_empid, $historytable, $typefield, $typevalue, $historytable, $dtlsrefidcol, $dtlsapprovercol, $dtlsstatuscol, $tblid, $amntfield, $stageColNmHistory, $orgnid,$group_id_name);

    if ($pending_count[0] > 0) {
        $pend_cunt = $pending_count[0];
    } else {
        $pend_cunt = 0;
        
    }
    return $pend_cunt;
}
// ----- gp hold------
function gp_hold($con, $sessionid) {
    $sessionid = $_SESSION['ERP_SESS_ID'];
    $hold = mysqli_query($con, "SELECT id FROM prj_gpanchayat WHERE `approval_by` = '$sessionid' AND `status` = '4'");
    $tot_hold = mysqli_num_rows($hold);
    return $tot_hold;  
}
function mnggrnpyt($con, $sessionid)
{
    $gpPending = gp_pend($con, $sessionid);
    $gpHold    = gp_hold($con, $sessionid);

    $totalgp =  $gpPending + $gpHold;
    return $totalgp;
}

// ----- village pending------
function vlg_pend($con, $sessionid) {
    $menulink_url = 'master/manage_location/manage_village/village_aprvl_list.php';
    $menuid = getMenuById($con, $menulink_url); // provide menu id
    $sessionid = $_SESSION['ERP_SESS_ID'];
    //---pending count 
    $table = 'prj_village'; //- main table name
    $tblid = 'id'; //- main table id Column
    $field = 'status'; //- main table approval status 
    $field2 = 'stage_no'; //- main table stage no 
    $crt_empid = "created_by"; //- main table created by 
    $historytable = "prj_village_history_details"; //- history table 
    $dtlsrefidcol = "parent_id"; //- history table parent id
    $dtlsapprovercol = "created_by"; //- history table approval id
    $dtlsstatuscol = "approve_status"; //- history table aproval status
    $stageColNmHistory = "stage_no"; //- history table stage no
    //$typefield='having_wu'; //- If we retrieve any type of data from the table, then we can use it. 
    $typefield = "";
    $typevalue = '';
    $amntfield = '';
    $sub_prjvar = 'sprj_id';
    $orgnid = 'org_id';
    $group_id_name = 'group_id';
    $pending_count = gettotal_pendingcount($con, $table, $field, $field2, $menuid, $sub_prjvar, $crt_empid, $historytable, $typefield, $typevalue, $historytable, $dtlsrefidcol, $dtlsapprovercol, $dtlsstatuscol, $tblid, $amntfield, $stageColNmHistory, $orgnid,$group_id_name);

    if ($pending_count[0] > 0) {
        $pend_cunt = $pending_count[0];
    } else {
        $pend_cunt = 0;
        
    }
    return $pend_cunt;
}
// ----- village hold------
function vlg_hold($con, $sessionid) {
    $sessionid = $_SESSION['ERP_SESS_ID'];
    $hold = mysqli_query($con, "SELECT id FROM prj_village WHERE `approval_by` = '$sessionid' AND `status` = '4'");
    $tot_hold = mysqli_num_rows($hold);
    return $tot_hold;  
}
function mngvillage($con, $sessionid)
{
    $vlgPending = vlg_pend($con, $sessionid);
    $vlgHold    = vlg_hold($con, $sessionid);

    $totalvlg =  $vlgPending + $vlgHold;
    return $totalvlg;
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
    $rent_bank_req = rent_bank_approval($con, $sessionid);
    $operator_bank_req = operator_bank_approval($con, $sessionid);
    $totalbankpayreqs = $finance_req + $expense_req + $rent_bank_req + $operator_bank_req;
    return $totalbankpayreqs;
}
function rent_bank_approval($con, $sessionid)
{
    $sql1 = mysqli_query($con, "SELECT first_approver,sec_approver,third_approver,repayment_apprv FROM`fin_payment_reqst_aprv` WHERE id='1'");
    $fetchqapprv1 = mysqli_fetch_object($sql1);
    $fetchqapprv1->first_approver;
    $first = explode(",", $fetchqapprv1->first_approver);

    $fetchqapprv1->sec_approver;
    $second = explode(",", $fetchqapprv1->sec_approver);

    $fetchqapprv1->third_approver;
    $third = explode(",", $fetchqapprv1->third_approver);

    $fetchqapprv1->repayment_apprv;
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
    if ($sessionid == $frstappvid || $sessionid == $repayappvid) {
        $pendcntresult1 = "SELECT rnt.id,rnt.rnt_rqst_num,z.pr_num FROM fin_all_pay_request z LEFT JOIN fin_payment_request_rent_details rnt ON z.pay_request_id = rnt.payreq_id WHERE z.payreq_status = '1' AND z.payreq_dt >= '2025-01-01' AND rnt.rnt_bank_payment_sts ='0' AND rnt.payment_status ='0' AND NOT EXISTS (SELECT 1 FROM fin_payment_entry p WHERE p.preqnum = rnt.rnt_rqst_num)";

        $statement = mysqli_query($con, $pendcntresult1);
        $total_pend_data = mysqli_num_rows($statement);
    }
    if ($sessionid == $secondappvid) {
        $sql = "SELECT rnt.id,rnt.rnt_rqst_num,z.pr_num FROM fin_all_pay_request z LEFT JOIN fin_payment_request_rent_details rnt ON z.pay_request_id = rnt.payreq_id WHERE z.payreq_status = '1' AND z.payreq_dt >= '2025-01-01' AND rnt.rnt_bank_payment_sts ='2' AND NOT EXISTS (SELECT 1 FROM fin_payment_entry p WHERE p.preqnum = rnt.rnt_rqst_num)";
        $result = mysqli_query($con, $sql);
        $total_pend_data = mysqli_num_rows($result);
    }
    if ($sessionid == $thirdappvid) {
        $sql = "SELECT rnt.id,rnt.rnt_rqst_num,z.pr_num FROM fin_all_pay_request z LEFT JOIN fin_payment_request_rent_details rnt ON z.pay_request_id = rnt.payreq_id WHERE z.payreq_status = '1' AND z.payreq_dt >= '2025-01-01' AND rnt.rnt_bank_payment_sts ='3' AND NOT EXISTS (SELECT 1 FROM fin_payment_entry p WHERE p.preqnum = rnt.rnt_rqst_num)";
        $result = mysqli_query($con, $sql);
        $total_pend_data = mysqli_num_rows($result);
    }
    return $total_pend_data;
}
function operator_bank_approval($con, $sessionid)
{
    $sql1 = mysqli_query($con, "SELECT first_approver,sec_approver,third_approver,repayment_apprv FROM`fin_payment_reqst_aprv` WHERE id='1'");
    $fetchqapprv1 = mysqli_fetch_object($sql1);
    $fetchqapprv1->first_approver;
    $first = explode(",", $fetchqapprv1->first_approver);

    $fetchqapprv1->sec_approver;
    $second = explode(",", $fetchqapprv1->sec_approver);

    $fetchqapprv1->third_approver;
    $third = explode(",", $fetchqapprv1->third_approver);

    $fetchqapprv1->repayment_apprv;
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
    if ($sessionid == $frstappvid || $sessionid == $repayappvid) {
        $pendcntresult1 = "SELECT opr.id,opr.rqstno,z.pr_num FROM fin_all_pay_request z LEFT JOIN prj_optr_payrqst opr ON z.pay_request_id = opr.pay_request_id WHERE z.payreq_status = '1' AND z.payreq_dt >= '2025-01-01' AND opr.opr_bank_payment_sts ='0' AND z.payment_status ='0' AND NOT EXISTS (SELECT 1 FROM fin_payment_entry p WHERE p.preqnum = opr.rqstno)";

        $statement = mysqli_query($con, $pendcntresult1);
        $total_pend_data = mysqli_num_rows($statement);
    }
    if ($sessionid == $secondappvid) {
        $sql = "SELECT opr.id,opr.rqstno,z.pr_num FROM fin_all_pay_request z LEFT JOIN prj_optr_payrqst opr ON z.pay_request_id = opr.pay_request_id WHERE z.payreq_status = '1' AND z.payreq_dt >= '2025-01-01' AND opr.opr_bank_payment_sts ='2' AND NOT EXISTS (SELECT 1 FROM fin_payment_entry p WHERE p.preqnum = opr.rqstno)";
        $result = mysqli_query($con, $sql);
        $total_pend_data = mysqli_num_rows($result);
    }
    if ($sessionid == $thirdappvid) {
        $sql = "SELECT opr.id,opr.rqstno,z.pr_num FROM fin_all_pay_request z LEFT JOIN prj_optr_payrqst opr ON z.pay_request_id = opr.pay_request_id WHERE z.payreq_status = '1' AND z.payreq_dt >= '2025-01-01' AND opr.opr_bank_payment_sts ='3' AND NOT EXISTS (SELECT 1 FROM fin_payment_entry p WHERE p.preqnum = opr.rqstno)";
        $result = mysqli_query($con, $sql);
        $total_pend_data = mysqli_num_rows($result);
    }
    return $total_pend_data;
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
//----Payment Release 06-06-2026 by Puja
function payment_release_Count($con, $sessionid)
{
    $menulink_url = 'finance/bank_payment/mng_releasePaymnt/expired_payment.php';
    $menuid       = getMenuById($con,$menulink_url);// provide menu id
    $sessionid    = $_SESSION['ERP_SESS_ID'];
    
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
        $conditionData .=" AND x.`aproval_status` IN ('0','2') AND (x.apvl_stage_no = '" . $stagevalue . "' OR x.apvl_stage_no < '" . $stagevalue . "')";
    }else{
        $conditionData .=" AND x.`aproval_status` IN ('0','2') ";
    }

    
    } else {  
        if($prllel_id == '1'){
            $stagevalue = $stage_no - 1;
            $stageval = $totalapprovalstage - 1;
            // $conditionData .=" AND x.`approvestatus` IN ('0','2') AND (x.stage_no = '" . $stagevalue . "' OR x.stage_no = '" . $stageval . "')";
            $conditionData .=" AND x.`aproval_status` IN ('0','2') ";
        }else{
            
            $conditionData .=" AND x.`aproval_status` IN ('0','2') ";
        }       
    }
    $wherecon1 .=" $conditionData AND NOT EXISTS (SELECT 1 FROM fin_payment_entry fpe WHERE fpe.preqnum = request_number AND fpe.`pay_approval_stat`='2')";

    $requestTypes  = ['Supplier', 'Vendor', 'Transporter', 'Rent', 'Operator', 'Others', 'Expense', 'HR'];
    $pendingCounts = [];
    
    foreach ($requestTypes as $type) {
        $pend_cunt = 0;

        $pendQuery = "SELECT x.`id`, x.`request_amount`, x.`apvl_stage_no`, x.`aproval_status`, x.`request_by` FROM fin_online_payment_details x  WHERE x.`request_for` = '$type' AND x.`expire_status` = '0' AND DATEDIFF(CURDATE(), STR_TO_DATE(x.`transaction_date`, '%Y-%m-%d')) <= 7 AND ( (x.debit_account IN ('61500200000013', '61500500000028') AND ( (x.pending_status = 'Rejected by Bank' AND x.status_code != 'S') OR (x.pending_status = 'Rejected by Bank' AND (x.status_code = '' OR x.status_code IS NULL))) ) OR (x.debit_account = '920030057733759' AND x.status_code = 'REJECTED') OR (x.`status_code` = 'J') ) $wherecon1";
        $pendResult = mysqli_query($con, $pendQuery);
        while ($fetch = mysqli_fetch_object($pendResult)) {

            $main_id       = $fetch->id;
            $request_amount= $fetch->request_amount;
            $orgId         = $fetch->organisation_id;
            $prj_id        = '';
            $subprj_id     = '';

            $apvl_stage_no  = $fetch->apvl_stage_no;
            $aproval_status = $fetch->aproval_status;
            $request_by     = $fetch->request_by;
            $deptid         = getdeptid($con, $request_by);


            //- status with
            $main_id_name      = "id";
            $histrytable       = "fin_all_payment_finapprv"; //- history table 
            $history_fornid    = "payreq_id"; //-- history table foreign id 
            $histry_apvlid     = "apprv_by"; //= history table aproval_status by id
            $histry_act_status = 'act_status'; //= history table where aproval_status status store
            $histry_remrk      = "remarks"; //history table 
            $stageColumnHistory= "act_stageno"; //- history table stage no
            $group_id_name     = 'group_id';   //-- history table column

            $where             = "$history_fornid = '$main_id' ORDER BY `id` DESC LIMIT 1";
            $group_id          = getDbResult($con, 'group_id', $histrytable, $where);

            $approverarray = [];
            $approver = getapprover($con, $menuid, $apvl_stage_no, $aproval_status, $prj_id, $subprj_id, $deptid, $request_amount, $request_by, $histrytable, $history_fornid, $main_id, $histry_act_status, $stageColumnHistory, $histry_apvlid, $orgId, $group_id_name, $group_id);
            if (strpos($approver, ',') !== false) {
                $approverarray = array_map('trim', explode(',', $approver));
            } else {
                $approverarray = [$approver];
            }

            if (in_array($sessionid, $approverarray)) {
                $pend_cunt++;
            }
            return $pend_cunt; // real count after checkbutton filter
        }
    }
}
//---------Virtual Credit Mapping 20-08-2026 by puja
function virtual_credit_mapping($con, $sessionid){
    //---For show map button dynamicaly -----
    $qry = mysqli_query($con, "SELECT employees FROM fin_payment_access WHERE payment = 'virtual assignment' AND type = '0'");
    $resultqry = mysqli_fetch_object($qry);
    $initial_approver = $resultqry->employees;
    $str = str_replace(' ', '', $initial_approver);
    $array = explode(',', $str);
    $inAppID = array_map('trim', $array);
    $virtual_credit_map = 0;
    if (in_array($sessionid, $inAppID)){
        $status_list_query = mysqli_query($con, "SELECT COUNT(CASE WHEN is_map = 0 THEN id END) AS pending_rows FROM bank_account_statement WHERE is_map = 0 AND txnType='C' AND txn_desc LIKE '%SIELZ%' AND NOT EXISTS (SELECT 1 FROM ( SELECT dscrptn AS match_value FROM fin_banking_imports UNION SELECT reference AS match_value FROM fin_banking_imports ) f WHERE f.match_value IN (txn_desc, txn_id) )");
        $status_list_result = mysqli_fetch_object($status_list_query);
        $virtual_credit_map = $status_list_result->pending_rows;
    }
    return $virtual_credit_map;
    /*$fstapp = array("489", "615"); //489-deepika biswal 615-jogashish sir
    $session_id = $_SESSION['ERP_SESS_ID'];
    if (in_array($session_id, $fstapp)) {
        $get_unt = mysqli_query($con, "SELECT id FROM resco_prjdetails WHERE status = '1' AND apvl_status='0' ORDER BY id DESC");
        $get_add_unt = mysqli_num_rows($get_unt);
    } else {
        $get_add_unt = 0;
    }
    return $get_add_unt;*/
}
//master purchase  start..
function master_pur_TotalCount($con, $sessionid)
{

    $mstrbilingaddress = mstrbillingaddress($con, $sessionid);

    $count = $mstrbilingaddress;
    return $count;
}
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
    $noticeperiod = noticeperiod($con, $sessionid);
    $count = $mngplace + $holiday + $addholiday + $role_resp + $editrole_resp + $mng_dep + $mstrbonus + $mstrweekoff + $mstrtimeline + $noticeperiod;
    return $count;
}
function mstrbillingaddress($con, $sessionid)
{
    $menulink_url = 'master/approve_mngaddress.php';
    $menuid = getMenuById($con, $menulink_url); // provide menu id
    $table = 'pur_address'; //- main table name
    $tblid = 'id'; //- main table id Column
    $field = 'final_approval'; //- main table approval status 
    $field2 = 'approval_stage'; //- main table stage no 
    $crt_empid = "created_by"; //- main table created by 
    $historytable = "pur_address_approval_history"; //- history table 
    $dtlsrefidcol = "rel_id"; //- history table parent id
    $dtlsapprovercol = "approve_by"; //- history table approval id
    $dtlsstatuscol = "status"; //- history table aproval status
    $stageColNmHistory = "apvl_stage"; //- history table stage no
    //$typefield='having_wu'; //- If we retrieve any type of data from the table, then we can use it. 
    $typefield = "";
    $typevalue = '';
    $amntfield = '';
    $sub_prjvar = 'subprj_id';
    $orgnid = 'org_id';
    $pending_count = gettotal_pendingcount($con, $table, $field, $field2, $menuid, $sub_prjvar, $crt_empid, $historytable, $typefield, $typevalue, $historytable, $dtlsrefidcol, $dtlsapprovercol, $dtlsstatuscol, $tblid, $amntfield, $stageColNmHistory, $orgnid,'group_id');

    if ($pending_count[0] > 0) {
        $pcount = $pending_count[0];
    } else {
        $pcount = 0;
    }
    return $pcount;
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
    //$pending_count = gettotal_pendingcount($con, $maintable, $status, $stage, $menuid, '', $created_by, $histrytable);
    $pending_count = 0;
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
    $status = "act_status";
    $stage = "stage_no";
    $created_by = "created_by";
    $url = "master_hr/bonus/add_bonus_list.php";
    $menuid = getMenuById($con, $url);

    $sql_count_allreq_a = mysqli_query($con, "SELECT a.id as ids,a.*,b.*,c.*,c.id as empIds FROM hr_bonus a, master_type_dtls b, mstr_emp c WHERE a.b_type=b.mstr_type_value AND a.created_by=c.id AND (a.b_status='0' || a.b_status='2') ORDER BY a.id DESC");
    $count_all_a = mysqli_num_rows($sql_count_allreq_a);
    // echo '<input type="hidden" id="count_rows_a_'.$num.'" value="'."$count_all_a".'">'; // with searching

    $count_aa = 0;
    while ($rows = mysqli_fetch_object($sql_count_allreq_a)) {
        $stageNo = $rows->stageNo;
        $statusVls = $rows->b_status;
        $empid = $rows->crtd_by;
        $departmentIds = getdeptid($con, $empid);
        $createdBy = $rows->created_by;
        //********Approved User Access
        // $getApproverList = getApproverList($con, $menuid, $stageNo);

        $histry_dtls = 'hr_bonus_history';
        $refcol_nm = 'bns_id';
        $rec_id = $rows->ids;
        $refcolmn = 'b_status';
        $stage_nm = 'stage_no';
        $getfield_id = 'created_by';
        $orgn_id = '';
        //$getApproverList = getapprover($con, $menuid, $stageNo, $statusVls, '', '', $departmentIds, '', $createdBy, $histry_dtls, $refcol_nm, $rec_id, $refcolmn, $stage_nm, $getfield_id, $orgn_id);
        $getApproverList = 0;
        if ($getApproverList == $sessionid) {
            $count_aa++;
        }
    }
    $pcount = $count_aa;


    /*
    $pending_count = gettotal_pendingcount($con, $maintable, $status, $stage, $menuid, '', $created_by, $histrytable);

    if ($pending_count[0] > 0) {
        $pcount = $pending_count[0];
    } else {
        $pcount = 0;
    }
    */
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
function noticeperiod($con, $sessionid)
{
    $url = "master_hr/noticeperiod/all_noticeperiod_list.php?lo_type=pending";
    $menuid = getMenuById($con, $url);
    $table = 'hr_notice_master'; //- main table name
    $tblid = 'id'; //- main table id Column
    $field = 'noticep_app_status'; //- main table approval status 
    $field2 = 'noticep_stage_no'; //- main table stage no 
    $crt_empid = "created_by"; //- main table created by 
    $historytable = "hr_notice_approval"; //- history table 
    $dtlsrefidcol = "notice_id"; //- history table parent id
    $dtlsapprovercol = "act_prsn"; //- history table approval id
    $dtlsstatuscol = "appr_status"; //- history table aproval status
    $stageColNmHistory = "stage_no"; //- history table stage no
    $typefield = ''; //- If we retrieve any type of data from the table, then we can use it. 
    $typevalue = '';
    $amntfield = '';
    $sub_prjvar = '';
    $orgnid_nm = '';

    $pending_count = gettotal_pendingcount($con, $table, $field, $field2, $menuid, $sub_prjvar, $crt_empid, $historytable, $typefield, $typevalue, $historytable, $dtlsrefidcol, $dtlsapprovercol, $dtlsstatuscol, $tblid, $amntfield, $stageColNmHistory, $orgnid_nm);

    if ($pending_count[0] > 0) {
        $pcount = $pending_count[0];
    } else {
        $pcount = 0;
    }
    $recheck = mysqli_query($con, "SELECT x.*, m.fullname AS c_by_name FROM hr_notice_master x LEFT JOIN mstr_emp m ON x.created_by = m.id WHERE x.`id`!= ''  AND x.noticep_app_status = '3' AND x.noticep_approve_by='$sessionid'  ORDER BY x.`id` DESC");
    $hold = mysqli_query($con, "SELECT x.*, m.fullname AS c_by_name FROM hr_notice_master x LEFT JOIN mstr_emp m ON x.created_by = m.id WHERE x.`id` != ''  AND x.noticep_app_status = '4'  AND x.noticep_approve_by='$sessionid'   ORDER BY x.`id` DESC");
    $total_recheck = mysqli_num_rows($recheck);
    $total_hold = mysqli_num_rows($hold);
    $total_pending = $pcount;
    $ttlnoticepndng = $total_pending + $total_hold + $total_recheck;
    return $ttlnoticepndng;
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
   /* $url    = 'hr/arrear/mngarrear.php';
    $menuid = getMenuById($con, $url);
    $totl   = gettotal_pendingcount($con, 'hr_arrear_enrty', 'status', 'stage_no', $menuid, '', 'created_by', 'hr_arrear_message');
    $count  = $totl[0];
    return $count;*/
    
    $url    = 'hr/arrear/mngarrear.php';
    $menuid = getMenuById($con, $url);
  //   $totl   = gettotal_pendingcount($con,'hr_arrear_enrty','status','stage_no',$menuid,'','created_by','hr_arrear_message');
  //----Original
  // $totl   = gettotal_pendingcount($con,'hr_arrear_enrty','status','stage_no',$menuid,'sub_prj_id','created_by','hr_arrear_message');
  // $count  = $totl[0];
  //----Original

  //----New on 13-11-2025
  $peding_stg = " AND (a.status = '0' OR a.status= '2')";
  $query = mysqli_query($con , "SELECT a.*,c.id as empIds,c.fullname,d.organisation,e.dept_name,f.id as serv_ID, d.id as og_id FROM hr_arrear_enrty a, mstr_emp c, prj_organisation d, hr_department e, hr_employee_service_register f WHERE a.emp_id=c.id AND a.org_id=d.id AND a.dep_id=e.id AND ((c.mstr_ref_id='0' AND c.id=f.emp_name) OR (c.mstr_ref_id<>'0' AND c.mstr_ref_id=f.ref_id)) $peding_stg ORDER BY `id` DESC");
  $cntVls = 0;
  while($fetch=mysqli_fetch_object($query)){
    $ids = $fetch->id;
    $og_id = $fetch->og_id;
    $empIds = $fetch->empIds;
    /*
    $date_chk = "SELECT x.id FROM hr_arrear_detail x, hr_employee_salary_processing y WHERE x.arrear_id='$ids' AND x.status<>'1' AND y.org_nm='$og_id' AND CONCAT(YEAR(x.date), '-', LPAD(MONTH(x.date), 2, '0'))=y.month AND y.status='1' AND y.id IN (SELECT unique_id FROM hr_employee_salary_report WHERE emp_id='$empIds')";
    $qryRun = mysqli_query($con, $date_chk);
    $numRows = mysqli_num_rows($qryRun);
    */
    
    //****** Saraly Restriction Start
    $arr_query = mysqli_query($con, "SELECT date FROM hr_arrear_detail WHERE arrear_id = '$ids' ORDER BY id DESC LIMIT 1");
    $arr_fetch=mysqli_fetch_object($arr_query);
    $arr_month_a = date('Y-m', strtotime($arr_fetch->date));
    $arr_month = date('Y-m', strtotime('+1 month', strtotime($arr_month_a)));
    $slry_query = mysqli_query($con, "SELECT * FROM hr_employee_salary_report a WHERE emp_id='$empIds' AND unique_id IN (SELECT id FROM hr_employee_salary_processing WHERE month>='$arr_month' AND status='1')");
    $numRows=mysqli_num_rows($slry_query);
    //****** Saraly Restriction End
    
    if($numRows==0){
      $empid = $fetch->serv_ID;
      $created_by = $fetch->created_by;
      $deptid = getdeptid($con,$created_by);
      $stage_no = $fetch->stage_no;
      $status = $fetch->status;
      $orgIds = $fetch->org_id;
      $prjIds = $fetch->prj_id;
      $sub_prjIds = $fetch->sub_prj_id;
      if($prjIds=='0'){
          $prjIds='';
      }
      if($sub_prjIds=='0'){
          $sub_prjIds='';
      }
      
      $amt='';
      $hrArrearMessage='hr_arrear_message';
      $arrearIds='arrear_id';
      $Ids='id';
      $empIds='emp_id';
      $statusVls='status';
      $stageNos='stage_no';
      
      //New Code for babita mam and diksha.....
                                            $approver_values = [];
                                            $request_amount = '';

                                              $approval_sqry = mysqli_query($con, "SELECT * FROM module_approval_matrix WHERE menu_id = '$menuid'");
                                              $getapproval = mysqli_fetch_object($approval_sqry);
                                              $parent_id = $getapproval->id;
                                              $approval_sqrydtls = mysqli_query($con, "SELECT * FROM module_approval_matrix_details WHERE parent_id = '$parent_id' AND stage_no > '$stage_no' ORDER BY stage_no ASC LIMIT 1");
                                              $getapprovaldtls = mysqli_fetch_object($approval_sqrydtls);
                                              $empdtls = [];
                                              
                                              if (isset($getapprovaldtls->emp_type) && $getapprovaldtls->emp_type == 'RA') {
                                                  $splrsql = mysqli_query($con, "SELECT y.`auth_emp_id` FROM `hr_department` x, `module_set_reporting_auth` y WHERE y.`abbreviation`='$getapprovaldtls->emp_type' AND y.`auth_dept`=x.id AND y.`emp_id`='$fetch->empIds' AND y.`auth_dept`='$deptid'");
                                                 // echo "SELECT y.`auth_emp_id` FROM `hr_department` x, `module_set_reporting_auth` y WHERE y.`abbreviation`='$getapprovaldtls->emp_type' AND y.`auth_dept`=x.id AND y.`emp_id`='$empIds' AND y.`auth_dept`='$deptid'";
                                                  $emplid = [];
                                                  foreach($splrsql as $value) {
                                                      $emplid[] = $value['auth_emp_id'];
                                                  }
                                                   //print_r($emplid);
                                                  if (in_array(1, $emplid)) {
                                                    array_push($emplid, 42, 895);
                                                    $employeeid = implode(",", $emplid);
                                                    $approver_values = explode(',', $employeeid);
                                        
                                                  } else {
                                                  $employeeid = getapprover($con, $menuid, $stage_no, $status, $prjIds, $sub_prjIds, $deptid, $request_amount, $fetch->empIds);
                                                  $approver_array[] = $employeeid;
                                                  $approver_values = explode(',', $approver_array[0]);
                                        
                                                  }
                                        
                                              } elseif(isset($getapprovaldtls->emp_type) && $getapprovaldtls->emp_type != 'RA') {
                                        
                                                  $employeeid = getapprover($con, $menuid, $stage_no, $status, $prjIds, $sub_prjIds, $deptid, $request_amount, $fetch->empIds);
                                                    $approver_array[] = $employeeid;
                                                    $approver_values = explode(',', $approver_array[0]);
                                              }
                                              else {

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
                                                  $employeeid[] = getEmpIdAprv($con,$getapprovaldtls->emp_type,$prjIds,$sub_prjIds,$deptid,$fetch->empIds);    
                                                  }
                                                  if($getapprovaldtls->emp_type == 'RA' ){
                                        
                                                    if (in_array(1, $employeeid)) {
                                                      array_push($employeeid, 42, 895);
                                                    }
                                                    $employees = implode(",", $employeeid);
                                                    $approver_values = explode(',', $employees);
                                                  }else{
                                                    $employees = implode(",", $employeeid);
                                                    $approver_values = explode(',', $employees);
                                                  }
                                              }

      /*$action_button_show = checkbutton($con,$menuid,$stage_no,$status,$prjIds,$sub_prjIds,$deptid,$amt,$hrArrearMessage,$arrearIds,$Ids,$empIds,$statusVls,$created_by,$stageNos,$orgIds);
      $empdtls = explode(',',$action_button_show);
      */
      // echo 'empdtls : '.$empdtls;
      
      if($status != '4' && $status != '3' && in_array($sessionid, $approver_values)){
        $cntVls++;
      }
    }
  }
  //----New on 13-11-2025
  $count  = $cntVls;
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
    $res = mysqli_query($con, "SELECT x.*, x.id as x_id, p.`pname`, s.`spname`, o.`organisation`, d.`dept_name`, a.`fullname` as emp_name, b.`fullname` as c_by, u.`unit_name` FROM `hr_emp_dpr` x INNER JOIN `hr_emp_role` y ON x.`role_id`= y.`unique_id` INNER JOIN `prj_project` p ON y.`prj_id`= p.`id` INNER JOIN `prj_subproject` s ON y.`sub_prj`= s.`id` INNER JOIN `prj_organisation` o ON y.`org_id`= o.`id` INNER JOIN `mstr_emp` a ON x.`emp_id`= a.`id` INNER JOIN `mstr_emp` b ON x.`created_by`= b.`id` INNER JOIN `hr_department` d ON y.`dep_id`= d.`id` LEFT JOIN `module_bsns_unit` u ON y.`bu_name`= u.`id` WHERE x.`app_status` IN ( '0','2')");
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
        $request_amount = '';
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

function dprallpending_ics($con, $sessionid)
{
    $app_pending = mysqli_query($con, "SELECT x.id FROM hr_emp_dpr_ics x WHERE x.id != '' AND x.app_status IN ( '0','2') AND x.bill_persn='$sessionid'");
      
    $hold = mysqli_query($con, "SELECT x.id FROM hr_emp_dpr_ics x WHERE x.id != '' AND x.`app_status`='4' AND x.action_by='$sessionid' AND x.bill_persn='$sessionid'");
      $total_pending = mysqli_num_rows($app_pending);
      $total_hold = mysqli_num_rows($hold);
    return $total_pending+$total_hold;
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

    $sql_count_allreq = mysqli_query($con, "SELECT a.id as ids,a.created_on as created_at,a.created_by as crtd_by,a.stage_no as stageNo,a.*,b.*,c.*,c.id as empIds,c.fullname as created_by_nm,d.*,d.id as orgId FROM hr_bonus_request a, master_type_dtls b, mstr_emp c, prj_organisation d WHERE a.b_type=b.mstr_type_value AND a.created_by=c.id AND a.org_id=d.id AND a.b_id IN (SELECT id FROM `hr_bonus` WHERE b_status=1) AND (a.b_status='0' || a.b_status='2') ORDER BY a.id DESC");
    $count_all = mysqli_num_rows($sql_count_allreq);

    $count_a = 0;
    while ($rows = mysqli_fetch_object($sql_count_allreq)) {
        $stageNo = $rows->stageNo;
        $statusVls = $rows->b_status;
        $empid = $rows->crtd_by;
        $departmentIds = getdeptid($con, $empid);
        $createdBy = $rows->created_by;
        //********Approved User Access
        $histry_dtls = 'hr_bonus_request_history';
        $refcol_nm = 'br_id';
        $rec_id = $rows->id;
        $refcolmn = 'b_status';
        $stage_nm = 'stage_no';
        $getfield_id = 'created_by';
        $orgn_id = $rows->org_id;

        $getApproverList = getapprover($con, $menuid, $stageNo, $statusVls, '', '', $departmentIds, '', $createdBy, $histry_dtls, $refcol_nm, $rec_id, $refcolmn, $stage_nm, $getfield_id, $orgn_id);
        if ($getApproverList == $sessionid) {
            $count_a++;
        }
    }
    $pcount = $count_a;

    /*
    $pending_count = gettotal_pendingcount($con, $maintable, $status, $stage, $menuid, '', $created_by, $histrytable);

    if ($pending_count[0] > 0) {
        $pcount = $pending_count[0];
    } else {
        $pcount = 0;
    }
    */

    // $result_Hold = mysqli_query($con, "SELECT a.id as ids,a.created_on as created_at,a.*,b.*,c.*,c.id as empIds,d.*,d.id as orgId FROM hr_bonus_request a, master_type_dtls b, mstr_emp c, prj_organisation d WHERE a.b_type=b.mstr_type_value AND a.created_by=c.id AND a.org_id=d.id AND a.b_id IN (SELECT id FROM `hr_bonus` WHERE b_status=1) AND (a.b_status='0' || a.b_status='2')");
    // $total_Hold = mysqli_num_rows($result_Hold);
    // $total = $pcount + $total_Hold;
    return $pcount;
}


function ttlpendarrear($con, $sessionid)
{
    $url    = 'master_hr/arrear/arrear_list.php';
    $menuid = getMenuById($con, $url);
    //$totl   = gettotal_pendingcount($con, ' hr_arrear_mstr', 'status', 'stage_no', $menuid, '', 'created_by', '  hr_arrear_mstr_dtls');
    $totl = 0;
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

function notassignbackend($con, $sessionid)
{
    $assetID = ["74", "545", "579", "809"];
    if (in_array($_SESSION["ERP_SESS_ID"], $assetID)) {
        $result = mysqli_query($con, "SELECT x.id,x.task_id,x.type,e.task_id,e.status from it_dev_task_create x,it_dev_bcrc_details e WHERE x.type=2 AND x.id=e.task_id AND x.status='5' AND e.status NOT IN (6, 0, 2, 3, 4) AND x.task_id LIKE '%BC%' GROUP BY x.task_id ORDER BY x.`id` DESC");

        $notassignbackend = mysqli_num_rows($result);

        return $notassignbackend;
    }
}
function pendverifybackend($con, $sessionid)
{
    $sessionid = $_SESSION['ERP_SESS_ID'];
    $url = 'it_development/bcrc_request/bcrc_all_request.php';
    $menuid = getMenuById($con, $url);
    $totl = gettotal_pendingcount($con, 'it_dev_bcrc_details', 'status', 'stage', $menuid, '', 'created_by', 'it_dev_bcrc_message');

    $count = $totl[0];

    $ssesionid = $_SESSION['ERP_SESS_ID'];
    $result = mysqli_query($con, "SELECT COUNT(*) AS total_rows FROM it_dev_task_create x LEFT JOIN it_dev_bcrc_details e ON x.id = e.task_id LEFT JOIN (SELECT task_id, MAX(created_on) AS max_created_on FROM it_dev_bcrc_message GROUP BY task_id) latest_y ON e.task_id = latest_y.task_id LEFT JOIN it_dev_bcrc_message d ON e.task_id = d.task_id AND latest_y.max_created_on = d.created_on WHERE e.status = '4' AND d.messgae_by = '$sessionid' AND x.task_id LIKE '%BC%' GROUP BY x.task_id ORDER BY x.`id` DESC");

    $total_results = mysqli_fetch_object($result)->total_rows;

    return $count + $total_results;
}
function mybackend($con, $sessionid)
{
    $sessionid = $_SESSION['ERP_SESS_ID'];
    $result = mysqli_query($con, "SELECT x.id,x.task_id,x.type,x.status,x.assigned_to from it_dev_task_create x WHERE x.type=2 AND x.assigned_to = $sessionid AND (x.status ='5' OR x.status ='6' OR x.status ='7' OR x.status ='8' OR x.status ='9' OR x.status = '2') AND x.task_id LIKE '%BC%' GROUP BY x.task_id ORDER BY x.`id` DESC");
    $mybackend = mysqli_num_rows($result);

    return $mybackend;
}
function backendverify($con, $sessionid)
{
    $assetID = ["74", "545", "579", "809"];
    if (in_array($_SESSION["ERP_SESS_ID"], $assetID)) {
        $result = mysqli_query($con, "SELECT x.id,x.task_id,x.type,x.status from it_dev_task_create x WHERE x.type=2 AND x.status ='10' AND x.task_id LIKE '%BC%' GROUP BY x.task_id ORDER BY x.`id` DESC");

        $total_results = mysqli_num_rows($result);
    }

    $session_id = $_SESSION['ERP_SESS_ID'];
    $result1 = mysqli_query($con, "SELECT x.id,x.task_id,x.type,x.status from it_dev_task_create x WHERE x.type=2 AND x.assigned_by=$session_id AND x.status='12' AND x.task_id LIKE '%BC%' GROUP BY x.task_id ORDER BY x.`id` DESC");
    $total_results1 = mysqli_num_rows($result1);

    $abc1 = $total_results + $total_results1;

    return $abc1;
}
function TotalBackendchange($con, $sessionid)
{
    $notassignbackend = notassignbackend($con, $sessionid);
    $pendverifybackend = pendverifybackend($con, $sessionid);
    $mybackend = mybackend($con, $sessionid);
    $backendverify = backendverify($con, $sessionid);

    $allbackend = $notassignbackend + $pendverifybackend + $mybackend + $backendverify;
    return $allbackend;
}

function notassignright($con, $sessionid)
{
    $assetID = ["74", "545", "579", "809"];
    if (in_array($_SESSION["ERP_SESS_ID"], $assetID)) {
        $result = mysqli_query($con, "SELECT x.id,x.task_id,x.type,e.task_id,e.status from it_dev_task_create x,it_dev_rc_details e WHERE x.type=2 AND x.id=e.task_id AND x.status='5' AND e.status NOT IN (6, 0, 2, 3, 4) AND x.task_id LIKE '%RC%' GROUP BY x.task_id ORDER BY x.`id` DESC");

        $notassignright = mysqli_num_rows($result);

        return $notassignright;
    }
}
function pendverifyright($con, $sessionid)
{
    $sessionid = $_SESSION['ERP_SESS_ID'];
    $url = 'it_development/right_change/rc_approval_request.php';
    $menuid = getMenuById($con, $url);
    $totl = gettotal_pendingcount($con, 'it_dev_rc_details', 'status', 'stage', $menuid, '', 'created_by', 'it_dev_rc_message');

    $count = $totl[0];

    $ssesionid = $_SESSION['ERP_SESS_ID'];
    $result = mysqli_query($con, "SELECT COUNT(*) AS total_rows FROM it_dev_task_create x LEFT JOIN it_dev_rc_details e ON x.id = e.task_id LEFT JOIN (SELECT task_id, MAX(created_on) AS max_created_on FROM it_dev_rc_message GROUP BY task_id) latest_y ON e.task_id = latest_y.task_id LEFT JOIN it_dev_rc_message d ON e.task_id = d.task_id AND latest_y.max_created_on = d.created_on WHERE e.status = '4' AND d.messgae_by = '$sessionid' AND x.task_id LIKE '%RC%' GROUP BY x.task_id ORDER BY x.`id` DESC");

    $total_results = mysqli_fetch_object($result)->total_rows;

    return $count + $total_results;
}
function myright($con, $sessionid)
{
    $sessionid = $_SESSION['ERP_SESS_ID'];
    $result = mysqli_query($con, "SELECT x.id,x.task_id,x.type,x.status,x.assigned_to from it_dev_task_create x WHERE x.type=2 AND x.assigned_to = $sessionid AND (x.status ='5' OR x.status ='6' OR x.status ='7' OR x.status ='8' OR x.status ='9' OR x.status = '2') AND x.task_id LIKE '%RC%' GROUP BY x.task_id ORDER BY x.`id` DESC");
    $myright = mysqli_num_rows($result);

    return $myright;
}
function rightverify($con, $sessionid)
{
    $assetID = ["74", "545", "579", "809"];
    if (in_array($_SESSION["ERP_SESS_ID"], $assetID)) {
        $result = mysqli_query($con, "SELECT x.id,x.task_id,x.type,x.status from it_dev_task_create x WHERE x.type=2 AND x.status ='10' AND x.task_id LIKE '%RC%' GROUP BY x.task_id ORDER BY x.`id` DESC");

        $total_results = mysqli_num_rows($result);
    }

    $session_id = $_SESSION['ERP_SESS_ID'];
    $result1 = mysqli_query($con, "SELECT x.id,x.task_id,x.type,x.status from it_dev_task_create x WHERE x.type=2 AND x.assigned_by=$session_id AND x.status='12' AND x.task_id LIKE '%RC%' GROUP BY x.task_id ORDER BY x.`id` DESC");
    $total_results1 = mysqli_num_rows($result1);

    $abc1 = $total_results + $total_results1;

    return $abc1;
}
function TotalRightchange($con, $sessionid)
{
    $notassignright = notassignright($con, $sessionid);
    $pendverifyright = pendverifyright($con, $sessionid);
    $myright = myright($con, $sessionid);
    $rightverify = rightverify($con, $sessionid);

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
function reporteraction($con, $sessionid)
{
    $ssesionid = $_SESSION['ERP_SESS_ID'];
    $result = mysqli_query($con, "SELECT x.*,y.id as yid,y.fullname as assignee,z.id as zid,z.fullname as zreporter FROM it_dev_task_create x,mstr_emp y,mstr_emp z WHERE x.assigned_to=y.id AND x.reporter=z.id AND x.type='0' AND x.status = '5' AND x.reporter = '" . $_SESSION['ERP_SESS_ID'] . "' ORDER BY x.id DESC");
    $reporterpend = mysqli_num_rows($result);

    return $reporterpend;
}
function cooraction($con, $sessionid)
{
    $assetID = ["74", "545", "579", "809"];
    if (in_array($_SESSION["ERP_SESS_ID"], $assetID)) {
        $result1 = mysqli_query($con, "SELECT x.id FROM it_dev_task_create x WHERE x.type=0 AND (x.status = '7' OR x.status = '12' OR x.status = '18') ORDER BY x.id DESC");
        $coorpend = mysqli_num_rows($result1);

        return $coorpend;
    }
}
function testeraction($con, $sessionid)
{
    $sess_id = $_SESSION['ERP_SESS_ID'];
    $result = mysqli_query($con, "SELECT x.*,y.id as yid,y.fullname as assignee,z.id as zid,z.fullname as zreporter,a.task_id as ataskid,a.tester_id FROM it_dev_task_create x,mstr_emp y,mstr_emp z,it_dev_task_test_assign a WHERE x.id = a.task_id AND x.assigned_to=y.id AND x.reporter=z.id AND x.type=0 AND (x.status = '9' OR x.status = '15' OR x.status = '14' OR x.status = '10' OR x.status = '19' OR x.status = '16' OR x.status = '13') AND a.tester_id = '$sess_id' AND a.tester_id IN (SELECT tester_id FROM it_dev_task_test_assign WHERE task_id = x.id AND flag = 1 AND completed_status=0 ORDER BY id DESC) GROUP BY x.task_id ORDER BY x.`id` DESC");
    $total_results = mysqli_num_rows($result);
    return $total_results;
}


function createrestriction($con, $sessionid)
{
    $lo_type            = isset($_GET['lo_type']) ? $_GET['lo_type'] : 'pending';
   $sessionid          = $_SESSION['ERP_SESS_ID'];
   $url                = "it_development/restriction/created_restriction/it_dev_create_restriction_apprvl.php?lo_type=pending";
   $menuid             = getMenuById($con, $url);
   $table              = "it_dev_restriction";                              /// main table name
   $field              = "app_status";                                     /////  main table status
   $field2             = "app_stage";                                       ///// main table stage no
   $subproj_id         = "subprj_id";                                      ///// main table sub project
   $raised_by          = "created_by";                                     /////  main table raised by idt;
   $histtable          = "it_dev_restriction_app_his";                    /// history table
   $typefield          = "";
   $typevalue          = "";
   $dtlstable          = "it_dev_restriction_app_his";                    /// history table
   $dtlsrefidcol       = "it_rest_id";                                    /// parent id column name in details table
   $dtlsapprovercol    = "created_by";                                     //// approver id colunm name in history table
   $dtlsstatuscol      = "appv_status";                                   ///// history table status colunm name
   $tblid              = "id";                                              ///// main table primary key
   $amntfield          = "";
   $stageColNmHistory  = "appv_stage";                                      ///// history table approval stage 
   $orgnid_nm          = "org_id";                                          ///// main table organisation
   $group_id_col       = "group_id";                                        ///// history table group_id colunm name

   $total_results_pending = gettotal_pendingcount($con, $table, $field, $field2, $menuid, $subproj_id, $raised_by, $histtable, $typefield, $typevalue, $dtlstable, $dtlsrefidcol, $dtlsapprovercol, $dtlsstatuscol, $tblid, $amntfield, $stageColNmHistory, $orgnid_nm, $group_id_col);

   if ($total_results_pending[0] > 0) {
      $pend_cunt = $total_results_pending[0];
   } else {
      $pend_cunt = 0;
   }
   return $pend_cunt;
}
function schedulerestriction($con, $sessionid)
{
    $lo_type            = isset($_GET['lo_type']) ? $_GET['lo_type'] : 'pending';
   $url                = "it_development/restriction/schedule_restriction/it_dev_schedule_approval.php?lo_type=pending";
   $menuid             = getMenuById($con, $url);
   $table              = "it_dev_resc_schedule";                              /// main table name
   $field              = "app_status";                                       /////  main table status
   $field2             = "app_stage";                                       ///// main table stage no
   $subproj_id         = "subprj_id";                                      ///// main table sub project
   $raised_by          = "created_by";                                     /////  main table raised by idt;
   $histtable          = "it_dev_schedule_app_hist";                       /// history table
   $typefield          = "";
   $typevalue          = "";
   $dtlstable          = $histtable;                                          /// history table
   $dtlsrefidcol       = "it_schedule_id";                                    /// parent id column name in details table
   $dtlsapprovercol    = "created_by";                                     //// approver id colunm name in history table
   $dtlsstatuscol      = "appv_status";                                   ///// history table status colunm name
   $tblid              = "id";                                              ///// main table primary key
   $amntfield          = "";
   $stageColNmHistory  = "appv_stage";                                      ///// history table approval stage 
   $orgnid_nm          = "org_id";                                          ///// main table organisation
   $group_id_col       = "group_id";                                        ///// history table group_id colunm name

   $total_results_pending = gettotal_pendingcount($con, $table, $field, $field2, $menuid, $subproj_id, $raised_by, $histtable, $typefield, $typevalue, $dtlstable, $dtlsrefidcol, $dtlsapprovercol, $dtlsstatuscol, $tblid, $amntfield, $stageColNmHistory, $orgnid_nm, $group_id_col);

   if ($total_results_pending[0] > 0) {
      $pend_cunt = $total_results_pending[0];
   } else {
      $pend_cunt = 0;
   }
   return $pend_cunt;
}
function testrestriction($con, $sessionid)
{
    $lo_type            = isset($_GET['lo_type']) ? $_GET['lo_type'] : 'pending';
   $url                = "it_development/restriction/test_restriction/it_dev_test_approval.php?lo_type=pending";
   $menuid             = getMenuById($con, $url);
   $table              = "it_dev_resc_test";                              /// main table name
   $field              = "app_status";                                       /////  main table status
   $field2             = "app_stage";                                       ///// main table stage no
   $subproj_id         = "subprj_id";                                      ///// main table sub project
   $raised_by          = "created_by";                                     /////  main table raised by idt;
   $histtable          = "it_dev_resc_test_app_hist";                       /// history table
   $typefield          = "";
   $typevalue          = "";
   $dtlsrefidcol       = "it_test_id";                                    /// parent id column name in details table
   $dtlsapprovercol    = "created_by";                                     //// approver id colunm name in history table
   $dtlsstatuscol      = "appv_status";                                   ///// history table status colunm name
   $tblid              = "id";                                              ///// main table primary key
   $amntfield          = "";
   $stageColNmHistory  = "apprv_stage";                                      ///// history table approval stage 
   $orgnid_nm          = "org_id";                                          ///// main table organisation
   $group_id_col       = "group_id";                                        ///// history table group_id colunm name

   $total_results_pending = gettotal_pendingcount($con, $table, $field, $field2, $menuid, $subproj_id, $raised_by, $histtable, $typefield, $typevalue, $histtable, $dtlsrefidcol, $dtlsapprovercol, $dtlsstatuscol, $tblid, $amntfield, $stageColNmHistory, $orgnid_nm, $group_id_col);

   if ($total_results_pending[0] > 0) {
      $pend_cunt = $total_results_pending[0];
   } else {
      $pend_cunt = 0;
   }
   return $pend_cunt;
}
function Totalrestriction($con, $sessionid)
{
    $ttlcrtrst = createrestriction($con, $sessionid);
    $ttlschdrst = schedulerestriction($con, $sessionid);
    $ttltstrst = testrestriction($con, $sessionid);
    $ttlrst = $ttlcrtrst + $ttlschdrst + $ttltstrst;
    return $ttlrst;
}
function Totaltask($con, $sessionid)
{
    $reporteraction = reporteraction($con, $sessionid);
    $cooraction = cooraction($con, $sessionid);
    $testeraction = testeraction($con, $sessionid);

    $alltask = $reporteraction + $cooraction + $testeraction;
    return $alltask;
}
function Totalcomplain($con, $sessionid)
{
    $complain = TotalErpcomplain($con, $sessionid);
    $backend = TotalBackendchange($con, $sessionid);
    $erp_table = TotalErptable($con, $sessionid);
    $right_change = TotalRightchange($con, $sessionid);
    $task_details = Totaltask($con, $sessionid);
    $ttlrestriction = Totalrestriction($con, $sessionid);

    $allcomplainbackend = $complain + $backend + $erp_table + $right_change + $task_details + $ttlrestriction;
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
function Totalddcrm($con, $sessionid)
{
    $getchngDistibtrTotal = chngDistibtrTotal($con, $sessionid);
    $getchngDistibtrBulkTotal = chngDistibtrBulkTotal($con, $sessionid);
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
    $creditlimit_debtor = creditlimit_debtor($con, $sessionid);
    $material_movement_mrn = material_movement_mrn($con, $sessionid);
    $rtl_prcrmnt_rqst = rtl_prcrmnt_rqst($con, $sessionid);
    $allddcrmaprvls = $getchngDistibtrTotal + $getchngDistibtrBulkTotal + $expricelist + $exspclricelist + $catmat + $exforricelist + $totdiscount + $totalcollection + $getquotationTotal + $getPITotal + $getDlrToDistibtr_Total + $getcomplainTyp_Total + $ttl_ddcrm_so_details + $ttl_ddcrm_do_details + $ttl_ddcrm_dofactory_details + $creditlimit_debtor + $material_movement_mrn + $rtl_prcrmnt_rqst;

    return $allddcrmaprvls;
}
//-- change distributer start ----
function chngDistibtr_forPend($con)
{
    $menulink_url = 'dd_crm/panel/mange_changDistributor/chngDistibrReq_apvr_list.php';
    $menuid = getMenuById($con, $menulink_url); // provide menu id
    $sessionid = $_SESSION['ERP_SESS_ID'];

    $maintable = 'dd_changedistributor'; //- main table name
    $main_tbl_apvlstatus = 'aproval_status'; //- main table approval status 
    $main_tbl_stage = 'stage_no'; //- main table stage no 
    $sub_prjvar = ''; //-main table subproject name
    $created_by = "created_by"; //- main table created by 
    $histrytable = "dd_changedistributor_history"; //- history table 
    $typefield = 'chngdistributr_type'; //- If we retrieve any type of data from the table, then we can use it. 
    $typevalue = '1';

    $pending_count = gettotal_pendingcount($con, $maintable, $main_tbl_apvlstatus, $main_tbl_stage, $menuid, $sub_prjvar, $created_by, $histrytable, $typefield, $typevalue);
    if ($pending_count[0] > 0) {
        $pend_cunt = $pending_count[0];
    } else {
        $pend_cunt = 0;
    }
    return $pend_cunt;
}
function chngDistibtr_hold($con)
{

    $sessionid = $_SESSION['ERP_SESS_ID'];

    $holdcount = mysqli_query($con, "SELECT id FROM `dd_changedistributor` WHERE `status`='1' AND `aproval_status`='4' AND `approved_by`='$sessionid' AND `chngdistributr_type`='1' ");
    $apprvholdcount = mysqli_num_rows($holdcount);
    return $apprvholdcount;
}
function chngDistibtrTotal($con)
{
    $all_cunt = chngDistibtr_forPend($con) + chngDistibtr_hold($con);
    return $all_cunt;
}
//-- change distributor end---

//-- debtor credit limit start--
function creditlimit_debtor($con)
{
    $table = 'ddcrm_credit_lmt_cust';
$field = 'status';
$field2 = 'stage';
$url = "dd_crm/panel/debitor_credit_limit/vw_approval_credit_limit_req_overall.php";
$menuid = getMenuById($con, $url);
$sub_prjvar = 'subproject_id';
$crt_empid = 'created_by';
$historytable = 'ddcrm_credit_lmt_cust_history';
$typefield = '';
$typevalue = '';
$dtlstable = 'ddcrm_credit_lmt_cust_history';
$dtlsrefidcol = 'rel_id';
$dtlsapprovercol = 'approve_by';
$dtlsstatuscol = 'status';
$tblid = 'id';
$amntfield = 'cust_amount';
$stageColNmHistory = 'stage';
$org = 'org_id';
$group_id = 'group_id';

$pending = gettotal_pendingcount($con, $table, $field, $field2, $menuid, $sub_prjvar, $crt_empid, $historytable, $typefield, $typevalue, $dtlstable, $dtlsrefidcol, $dtlsapprovercol, $dtlsstatuscol, $tblid, $amntfield, $stageColNmHistory, $org, $group_id);
    if ($pending[0] > 0) {
        $pend_cunt = $pending[0];
    } else {
        $pend_cunt = 0;
    }
    return $pend_cunt;
}
//---- debtor credit limit end----

//---- Material Movement MRN Start----
function material_movement_mrn($con, $sessionid)
{
$table = 'dd_dispatch_followup_mrn';
$field = 'status';
$field2 = 'stage';
$url = "dd_crm/panel/material_moment/mrn_acceptance/mrn_acceptance_approval.php";
$menuid = getMenuById($con, $url);
$sub_prjvar = 'subprj_id';
$crt_empid = 'created_by';
$historytable = 'dd_dispatch_followup_mrn_app_history';
$typefield = '';
$typevalue = '';
$dtlstable = 'dd_dispatch_followup_mrn_app_history';
$dtlsrefidcol = 'rel_id';
$dtlsapprovercol = 'approve_by';
$dtlsstatuscol = 'status';
$tblid = 'id';
$amntfield = '';
$stageColNmHistory = 'stage';
$org = 'org_id';
$group_id = 'group_id';

$pending = gettotal_pendingcount($con, $table, $field, $field2, $menuid, $sub_prjvar, $crt_empid, $historytable,
$typefield, $typevalue, $dtlstable, $dtlsrefidcol, $dtlsapprovercol, $dtlsstatuscol, $tblid, $amntfield,
$stageColNmHistory, $org, $group_id);

return $pending[0];
}
//---- Material Movement MRN End----

//---- Retail Procurement Request Start----
function rtl_prcrmnt_rqst($con, $sessionid)
{
$sessionid        = $_SESSION['ERP_SESS_ID'];
$maintable        = "rtl_procurement_rqst";
$historytable     = "rtl_procurement_rqst_dtls";
$histrytable      = "rtl_procurement_rqst_dtls";
$status           = "approve_status";
$stage            = "stage_no";
$crt_empid        = "request_by";
$url              = "dd_crm/panel/rtl_procurement_reqst/approve_procurement_reqst.php";
$menuid           = getMenuById($con, $url);
$sub_prjvar       = 'sub_project_id';
$dtlsrefidcol     = "rqst_id";
$hstry_created_by = "approve_by";
$dtlsstatuscol    = "check_status";
$typefield        = "";
$typevalue        = "";
$tblid            = 'id';
$amntfield        = "grand_total";
$orgnid_nm        = "org_name";
$stageColNmHstry  = 'stage_no';
$group_id         = 'group_id';
$pending_count    = gettotal_pendingcount($con, $maintable, $status, $stage, $menuid, $sub_prjvar, $crt_empid, $historytable, 
$typefield, $typevalue, $histrytable, $dtlsrefidcol, $hstry_created_by, $dtlsstatuscol, $tblid, $amntfield, $stageColNmHstry, 
$orgnid_nm, $group_id);

return $pending_count[0];

}
//---- Retail Procurement Request End----

//-- change distributer Bulk start ----
function chngDistibtrBulk_forPend($con)
{
    $menulink_url = 'dd_crm/panel/mange_changDistributor/chngDistibrReq_apvr_list.php';
    $menuid = getMenuById($con, $menulink_url); // provide menu id
    $sessionid = $_SESSION['ERP_SESS_ID'];

    $maintable = 'dd_changedistributor'; //- main table name
    $main_tbl_apvlstatus = 'aproval_status'; //- main table approval status 
    $main_tbl_stage = 'stage_no'; //- main table stage no 
    $sub_prjvar = ''; //-main table subproject name
    $created_by = "created_by"; //- main table created by 
    $histrytable = "dd_changedistributor_history"; //- history table 
    $typefield = 'chngdistributr_type'; //- If we retrieve any type of data from the table, then we can use it. 
    $typevalue = '2';

    $pending_count = gettotal_pendingcount($con, $maintable, $main_tbl_apvlstatus, $main_tbl_stage, $menuid, $sub_prjvar, $created_by, $histrytable, $typefield, $typevalue);
    if ($pending_count[0] > 0) {
        $pend_cunt = $pending_count[0];
    } else {
        $pend_cunt = 0;
    }
    return $pend_cunt;
}
function chngDistibtrBulk_hold($con)
{

    $sessionid = $_SESSION['ERP_SESS_ID'];

    $holdcount = mysqli_query($con, "SELECT id FROM `dd_changedistributor` WHERE `status`='1' AND `aproval_status`='4' AND `approved_by`='$sessionid' AND `chngdistributr_type`='2' ");
    $apprvholdcount = mysqli_num_rows($holdcount);
    return $apprvholdcount;
}
function chngDistibtrBulkTotal($con)
{
    $all_cunt = chngDistibtrBulk_forPend($con) + chngDistibtrBulk_hold($con);
    return $all_cunt;
}
//-- change distributor Bulk end---
//-- exprice list start---
function expricelist_forPend($con)
{
    $maintable = 'dd_crmwtp_price_list'; //- main table name
    $main_tbl_apvlstatus = 'apprv_status'; //- main table approval status 
    $main_tbl_stage = 'stage_no'; //- main table stage no 
    $sub_prjvar = ''; //-main table subproject name
    $created_by = "requested_by"; //- main table created by 
    $histrytable = "dd_crmwtp_price_list_history"; //- history table 
    $typefield = ''; //- If we retrieve any type of data from the table, then we can use it. 
    $typevalue = '';
    $tblid = "id";
    $url = 'dd_crm/panel/pricelist.php';
    $menuid = getMenuById($con, $url);

    $pending_count = gettotal_pendingcount($con, $maintable, $main_tbl_apvlstatus, $main_tbl_stage, $menuid, $sub_prjvar, $created_by, $histrytable, $typefield, $typevalue, '', '', '', '', $tblid, '');

    if ($pending_count[0] > 0) {
        $pend_cunt = $pending_count[0];
    } else {
        $pend_cunt = 0;
    }
    return $pend_cunt;
}
function expricelist_hold($con)
{
    $sessionid = $_SESSION['ERP_SESS_ID'];

    $holdcount = mysqli_query($con, "SELECT a.* FROM dd_crmwtp_price_list as a LEFT JOIN dd_crmwtp_price_list_details as d on a.id = d.price_request_id LEFT JOIN mstr_emp as e on e.id = a.requested_by LEFT JOIN mstr_emp as emp on emp.id = d.created_by WHERE a.apprv_status = '4' AND d.created_by ='" . $sessionid . "' GROUP BY a.id DESC ");
    $apprvholdcount = mysqli_num_rows($holdcount);
    return $apprvholdcount;
}
function TotalExpricelist($con)
{
    //$all_cunt = expricelist_forPend($con) + expricelist_hold($con);
    $all_cunt = expricelist_forPend($con);
    return $all_cunt;
}
//-- exprice list end---

//--special exprice list start---
function spclexpricelist_forPend($con)
{
    $menulink_url = 'dd_crm/panel/specialpricelist.php';
    $menuid = getMenuById($con, $menulink_url); // provide menu id
    $sessionid = $_SESSION['ERP_SESS_ID'];

    $maintable = 'dd_crmwtp_spcl_ex_price_list'; //- main table name
    $main_tbl_apvlstatus = 'apprv_status'; //- main table approval status 
    $main_tbl_stage = 'stage_no'; //- main table stage no 
    $sub_prjvar = ''; //-main table subproject name
    $created_by = "requested_by"; //- main table created by 
    $histrytable = "dd_crmwtp_spcl_ex_price_list_history"; //- history table 
    $typefield = ''; //- If we retrieve any type of data from the table, then we can use it. 
    $typevalue = '';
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
    $sessionid = $_SESSION['ERP_SESS_ID'];

    $holdcount = mysqli_query($con, "SELECT a.* FROM dd_crmwtp_spcl_ex_price_list as a LEFT JOIN dd_crmwtp_spcl_ex_price_list_details as d on a.id = d.price_request_id LEFT JOIN mstr_emp as e on e.id = a.requested_by LEFT JOIN mstr_emp as emp on emp.id = d.created_by WHERE a.apprv_status = '4' AND d.created_by ='" . $sessionid . "' GROUP BY a.id DESC ");
    $apprvholdcount = mysqli_num_rows($holdcount);
    return $apprvholdcount;
}
function TotalspclExpricelist($con)
{
    //$all_cunt = spclexpricelist_forPend($con) + spclexpricelist_hold($con);
    $all_cunt = spclexpricelist_forPend($con);
    return $all_cunt;
}
//--special exprice list end---
//--for exprice list start---
function forexpricelist_forPend($con)
{
    $menulink_url = 'dd_crm/panel/forpricelist.php';
    $menuid = getMenuById($con, $menulink_url); // provide menu id
    $sessionid = $_SESSION['ERP_SESS_ID'];

    $maintable = 'dd_crmwtp_for_ex_price_list'; //- main table name
    $main_tbl_apvlstatus = 'apprv_status'; //- main table approval status 
    $main_tbl_stage = 'stage_no'; //- main table stage no 
    $sub_prjvar = ''; //-main table subproject name
    $created_by = "requested_by"; //- main table created by 
    $histrytable = "dd_crmwtp_for_ex_price_list_history"; //- history table 
    $typefield = ''; //- If we retrieve any type of data from the table, then we can use it. 
    $typevalue = '';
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
    $sessionid = $_SESSION['ERP_SESS_ID'];

    $holdcount = mysqli_query($con, "SELECT a.* FROM dd_crmwtp_for_ex_price_list as a LEFT JOIN dd_crmwtp_for_ex_price_list_details as d on a.id = d.price_request_id LEFT JOIN mstr_emp as e on e.id = a.requested_by LEFT JOIN mstr_emp as emp on emp.id = d.created_by WHERE a.apprv_status = '4' AND d.created_by ='" . $sessionid . "' GROUP BY a.id DESC ");
    $apprvholdcount = mysqli_num_rows($holdcount);
    return $apprvholdcount;
}
function TotalforExpricelist($con)
{
    //$all_cunt = forexpricelist_forPend($con) + forexpricelist_hold($con);
    $all_cunt = forexpricelist_forPend($con);
    return $all_cunt;
}
//--for exprice list end---
//- for material details----
function matcat_Pend($con)
{
    $maintable = 'dd_material_cat'; //- main table name
    $main_tbl_apvlstatus = 'apprv_status'; //- main table approval status 
    $main_tbl_stage = 'stage_no'; //- main table stage no 
    $sub_prjvar = ''; //-main table subproject name
    $created_by = "created_by"; //- main table created by 
    $histrytable = "dd_material_cat_history"; //- history table 
    $typefield = ''; //- If we retrieve any type of data from the table, then we can use it. 
    $typevalue = '';
    $tblid = "id";
    $url = 'dd_crm/panel/mtrl_ctgrstn.php';
    $menuid = getMenuById($con, $url);

    $pending_count = gettotal_pendingcount($con, $maintable, $main_tbl_apvlstatus, $main_tbl_stage, $menuid, $sub_prjvar, $created_by, $histrytable, $typefield, $typevalue, '', '', '', '', $tblid, '');

    if ($pending_count[0] > 0) {
        $pend_cunt = $pending_count[0];
    } else {
        $pend_cunt = 0;
    }
    return $pend_cunt;
}
function matcat_hold($con)
{
    $sessionid = $_SESSION['ERP_SESS_ID'];

    $holdcount = mysqli_query($con, "SELECT a.* FROM dd_material_cat as a WHERE a.apprv_status = '4' AND a.created_by ='" . $sessionid . "' ORDER BY a.id DESC ");
    $apprvholdcount = mysqli_num_rows($holdcount);
    return $apprvholdcount;
}
function Totalmatcatlist($con)
{
    //$all_cunt = matcat_Pend($con) + matcat_hold($con);
    $all_cunt = matcat_Pend($con);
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
    $menuid = getMenuById($con, $menulink_url); // provide menu id
    $sessionid = $_SESSION['ERP_SESS_ID'];

    $maintable = 'dd_crmwtp_discount_list'; //- main table name
    $main_tbl_apvlstatus = 'apprv_status'; //- main table approval status 
    $main_tbl_stage = 'stage_no'; //- main table stage no 
    $sub_prjvar = ''; //-main table subproject name
    $created_by = "requested_by"; //- main table created by 
    $histrytable = "dd_crmwtp_discount_list_history"; //- history table 
    $typefield = ''; //- If we retrieve any type of data from the table, then we can use it. 
    $typevalue = '';
    $tblid = "id";
    $url = 'dd_crm/panel/discountlist.php';
    $menuid = getMenuById($con, $url);

    $pending_count = gettotal_pendingcount($con, $maintable, $main_tbl_apvlstatus, $main_tbl_stage, $menuid, $sub_prjvar, $created_by, $histrytable, $typefield, $typevalue, '', '', '', '', $tblid, '');

    if ($pending_count[0] > 0) {
        $pend_cunt = $pending_count[0];
    } else {
        $pend_cunt = 0;
    }
    return $pend_cunt;
}
function discount_hold($con)
{
    $sessionid = $_SESSION['ERP_SESS_ID'];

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
function discountlist($con)
{
    $all_cunt = discount_Pend($con) + discount_hold($con);
    return $all_cunt;
}
//-- Quotation start ----
function quotation_forPend($con)
{
    $menulink_url = 'dd_crm/panel/mangeQuotation/quotation_apvr_list.php';
    $menuid = getMenuById($con, $menulink_url); // provide menu id
    $sessionid = $_SESSION['ERP_SESS_ID'];

    $maintable = 'dd_crmwtp_quotation_list'; //- main table name
    $main_tbl_apvlstatus = 'aproval_status'; //- main table approval status 
    $main_tbl_stage = 'stage_no'; //- main table stage no 
    $sub_prjvar = ''; //-main table subproject name
    $created_by = "created_by"; //- main table created by 
    $histrytable = "dd_crmwtp_quotation_list_history"; //- history table 
    $typefield = 'type'; //- If we retrieve any type of data from the table, then we can use it. 
    $typevalue = '1';

    $pending_count = gettotal_pendingcount($con, $maintable, $main_tbl_apvlstatus, $main_tbl_stage, $menuid, $sub_prjvar, $created_by, $histrytable, $typefield, $typevalue);
    if ($pending_count[0] > 0) {
        $pend_cunt = $pending_count[0];
    } else {
        $pend_cunt = 0;
    }
    return $pend_cunt;
}
function quotation_hold($con)
{

    $sessionid = $_SESSION['ERP_SESS_ID'];

    $holdcount = mysqli_query($con, "SELECT id FROM `dd_crmwtp_quotation_list` WHERE `status`='1' AND `aproval_status`='4' AND `type`='1' AND `approved_by`='$sessionid' ");
    $apprvholdcount = mysqli_num_rows($holdcount);
    return $apprvholdcount;
}
function quotationTotal($con)
{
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
    $menuid = getMenuById($con, $menulink_url); // provide menu id
    $sessionid = $_SESSION['ERP_SESS_ID'];

    $maintable = 'dd_crmwtp_collection_list'; //- main table name
    $main_tbl_apvlstatus = 'finance_status'; //- main table approval status 
    $main_tbl_stage = 'stage'; //- main table stage no 
    $sub_prjvar = ''; //-main table subproject name
    $created_by = "created_by"; //- main table created by 
    $histrytable = "dd_crmwtp_collection_list_history"; //- history table 
    $typefield = ''; //- If we retrieve any type of data from the table, then we can use it. 
    $typevalue = '';
    $tblid = "id";
    $url = 'dd_crm/panel/collection/pending_collection.php?lo_type=pending';
    $menuid = getMenuById($con, $url);

    $pending_count = gettotal_pendingcount($con, $maintable, $main_tbl_apvlstatus, $main_tbl_stage, $menuid, $sub_prjvar, $created_by, $histrytable, $typefield, $typevalue, '', '', '', '', $tblid, '');

    if ($pending_count[0] > 0) {
        $pend_cunt = $pending_count[0];
    } else {
        $pend_cunt = 0;
    }
    return $pend_cunt;
}
function collection_hold($con)
{
    $sessionid = $_SESSION['ERP_SESS_ID'];

    $holdcount = mysqli_query($con, "SELECT x.*,z.`fullname`,c.`companynm`,f.`factory_name` FROM `dd_crmwtp_collection_list` x,`mstr_emp` z,fin_customers c,crmwtp_factory f WHERE x.`created_by`=z.`id` AND c.`id`=x.`customer_id` AND x.`factory`=f.`id` AND x.`status`='1' AND x.`finance_status`='4' AND x.`approved_by_id` = '$sessionid'");
    $apprvholdcount = mysqli_num_rows($holdcount);
    return $apprvholdcount;
}
function collectionlist($con)
{
    $all_cunt = collection_Pend($con) + collection_hold($con);
    return $all_cunt;
}
//---DD CRM SO,DO,DO Factory-- Start---
function ttl_ddcrm_so_details($con, $sessionid)
{
    $sessionid = $_SESSION['ERP_SESS_ID'];
    $maintable = "dd_crmwtp_po_details";
    $histrytable = "dd_crmwtp_po_details_history";
    $status = "po_status";
    $stage = "stage";
    $created_by = "created_by";
    $url = "dd_crm/panel/so_details/pending_so_list.php?lo_type=pending";
    $typefield = "";
    $typevalue = "";
    $menuid = getMenuById($con, $url);
    $pending_count = gettotal_pendingcount($con, $maintable, $status, $stage, $menuid, '', $created_by, $histrytable, $typefield, $typevalue);

    if ($pending_count[0] > 0) {
        $pcount = $pending_count[0];
    } else {
        $pcount = 0;
    }
    $hold = mysqli_query($con, "SELECT x.*,z.`fullname`,c.`companynm`,o.`organisation` FROM `dd_crmwtp_po_details` x,`mstr_emp` z, `fin_customers` c,`prj_organisation` o WHERE x.`created_by`=z.`id` AND c.`id`=x.`customer` AND o.`id`=x.`organisation` AND x.`po_status`='4' AND x.`approved_by_id` = '$sessionid' ");
    $tot_hold = mysqli_num_rows($hold);

    return $pcount + $tot_hold;
}
function ttl_ddcrm_do_details($con, $sessionid)
{
    $url = "dd_crm/panel/do_details/all_do_details_list.php?lo_type=pending";
      $menuid = getMenuById($con, $url);
      // $pcount = 0;
      //---pending count 
      $main_id_name        = "id"; //- main table primary id name
      $maintable           = 'dd_crmwtp_solist'; //- main table name
      $main_tbl_apvlstatus = 'so_status'; //- main table approval status 
      $main_tbl_stage      = 'stage'; //- main table stage no 
      $sub_prjvar          = ''; //-main table subproject name
      $created_by          = "created_by"; //- main table created by 
      $amntfield           = "";  //-amount column in maintable 
      $histrytable         = "dd_crmwtp_solist_history"; //- history table 
      $history_fornid      = "do_id"; //-history table foreign id
      $histry_apvlid       = "action_by"; //= history table approved by id
      $histry_act_status   = 'app_status'; //= history table where aproval_status status store
      $stagenocol          = "stage_no"; //- history table stage no
      $typefield           = ''; //- If we retrieve any type of data from the table, then we can use it. 
      $typevalue           = '';
      $orgId               = ''; //- main table orgnisation column name
      $group_id_nm       = "";
      
      $pending_count = gettotal_pendingcount($con, $maintable, $main_tbl_apvlstatus, $main_tbl_stage, $menuid, $sub_prjvar, $created_by, $histrytable, $typefield, $typevalue,$histrytable,$history_fornid,$histry_apvlid,$histry_act_status,$main_id_name,$amntfield,$stagenocol,$orgId,$group_id_nm);
      if ($pending_count[0] > 0) {
          $pcount = $pending_count[0];
      } else {
          $pcount = 0;
      }
    
    
    
      $hold = mysqli_query($con, "SELECT x.id FROM dd_crmwtp_solist AS x WHERE x.`so_status`='4' AND x.approved_by='$sessionid'");
      $tot_hold = mysqli_num_rows($hold);

    return $pcount + $tot_hold;
}
function ttl_ddcrm_dofactory_details($con, $sessionid)
{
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
function PITotal($con)
{
    $menulink_url = 'dd_crm/panel/mangePI/pi_convertDtls_apvrList.php';
    $menuid = getMenuById($con, $menulink_url);
    $sessionid = $_SESSION['ERP_SESS_ID'];

    $query = "SELECT x.*,y.`companynm` AS `customer_name`, 
                    y.`prmcontnm`,o.`organisation` AS org, m.`fullname` AS `processBYNam` FROM `dd_crmwtp_po_details` x
                    LEFT JOIN `fin_customers` y ON x.`customer` = y.`id`
                    LEFT JOIN `mstr_emp` m ON x.processed_by=m.id 
                    LEFT JOIN `prj_organisation` o ON x.`organisation` = o.`id`
                    WHERE x.`po_status`='1' AND x.`pi_no`!='' AND x.`pi_status`IN ( '0','2') ORDER BY x.`id` DESC";
    $result = mysqli_query($con, $query);

    // FIX: query fail hone par safe return
    if (!$result) {
        return 0;
    }

    $pendingcunt = 0;
    while ($fetchp = mysqli_fetch_object($result)) {
        $main_id = $fetchp->id;
        $pi_status = $fetchp->pi_status;
        $pi_stage_no = $fetchp->pi_stage_no;
        $processedById = $fetchp->processed_by;
        $deptid = getdeptid($con, $processedById);

        $histrytable = "dd_crmwtp_po_details_pi_history";
        $history_fornid = "po_id";
        $histry_apvlid = "approved_by";
        $histry_act_status = 'status';
        $histry_remrk = "remark";
        $stagenocol = "apvl_stage";

        $prj_id = '';
        $subprj_id = '';
        $request_amount = '';
        $approver = checkbutton($con, $menuid, $pi_stage_no, $pi_status, $prj_id, $subprj_id, $deptid, $request_amount, $histrytable, $history_fornid, $main_id, $histry_apvlid, $histry_act_status, $processedById);
        $approvers_array = explode(",", $approver);
        if (in_array($sessionid, $approvers_array)) {
            $pendingcunt++;
        }
    }
    return $pendingcunt;
}
//---PI End---
//---Dealer To Distributor Conversion start---
function DlrToDistibtr_Total($con)
{
    $menulink_url = 'dd_crm/panel/manage_DealerToDistbtrConvrsion/dlr_dstrbtr_vs.php';
    $menuid = getMenuById($con, $menulink_url); // provide menu id
    $sessionid = $_SESSION['ERP_SESS_ID'];

    $maintable = 'rtl_dlr_to_dtrbtr'; //- main table name
    $main_tbl_apvlstatus = 'apprv_status'; //- main table approval status 
    $main_tbl_stage = 'stage_no'; //- main table stage no 
    $sub_prjvar = ''; //-main table subproject name
    $created_by = "created_by"; //- main table created by 
    $histrytable = "rtl_dlr_to_dtrbtr_history"; //- history table 
    $typefield = ''; //- If we retrieve any type of data from the table, then we can use it. 
    $typevalue = '';
    $tblid = "id";
    $url = "dd_crm/panel/manage_DealerToDistbtrConvrsion/dlr_dstrbtr_vs.php";
    $menuid = getMenuById($con, $url);

    $pending_count = gettotal_pendingcount($con, $maintable, $main_tbl_apvlstatus, $main_tbl_stage, $menuid, $sub_prjvar, $created_by, $histrytable, $typefield, $typevalue, '', '', '', '', $tblid, '');
    if ($pending_count[0] > 0) {
        $pend_cunt = $pending_count[0];
    } else {
        $pend_cunt = 0;
    }
    return $pend_cunt;
}
//---Dealer To Distributor Conversion End---
//--Complain Type Start----------
function complainTyp_Total($con)
{
    $page_url = "dd_crm/panel/manage_complainMstr/complain_aprovrList.php"; //- user Get notification
    $menuid = getMenuById($con, $page_url); // provide menu id
    $sessionid = $_SESSION['ERP_SESS_ID'];

    $maintable = 'dd_mstr_complaintype'; //- main table name
    $maintable_ID = 'id'; //- main table id Column
    $main_tbl_apvlstatus = 'approval_status'; //- main table approval status 
    $main_tbl_stage = 'stage_no'; //- main table stage no 
    $sub_prjvar = ''; //-main table subproject name
    $created_by = "created_by"; //- main table created by 
    $histrytable = "dd_mstr_complaintype_history"; //- history table 
    $histrytable_ForeignId = "parent_Id"; //- history table parent id
    $histrytable_aprovlid = "approved_by"; //- history table approval id
    $histrytable_apvlstatus = "status"; //- history table aproval status
    $histrytable_stgNo = "stage_no"; //- history table stage no
    $typefield = ''; //- If we retrieve any type of data from the table, then we can use it. 
    $typevalue = '';
    $request_Amount = '';

    $pending_count = gettotal_pendingcount($con, $maintable, $main_tbl_apvlstatus, $main_tbl_stage, $menuid, $sub_prjvar, $created_by, $histrytable, $typefield, $typevalue, $histrytable, $histrytable_ForeignId, $histrytable_aprovlid, $histrytable_apvlstatus, $maintable_ID, $request_Amount, $histrytable_stgNo);
    if ($pending_count[0] > 0) {
        $pend_cunt = $pending_count[0];
    } else {
        $pend_cunt = 0;
    }
    return $pend_cunt;
}
//--Complain Type end----------


//======DD CRM end===============

//======DD CRM end===============

//======Factory CRM Start===============
function Totalfactorycrm($con, $sessionid)
{
    $factory_expricelist = factory_TotalExpricelist($con, $sessionid);
    $factory_exspclricelist = factory_TotalspclExpricelist($con, $sessionid);
    $factory_exforricelist = factory_TotalforExpricelist($con, $sessionid);
    $factory_totdiscount = factory_Totaldiscountlist($con, $sessionid);
    $factory_getquotationTotal = factory_quotationTotal($con, $sessionid);
    $factory_getPITotal = factory_PITotal($con, $sessionid);
    $factory_ttl_ddcrm_so_details = factory_ttl_ddcrm_so_details($con, $sessionid);
    $factory_ttl_ddcrm_do_details = factory_ttl_ddcrm_do_details($con, $sessionid);
    $factory_ttl_ddcrm_dofactory_details = factory_ttl_ddcrm_dofactory_details($con, $sessionid);
    $factory_allddcrmaprvls = $factory_expricelist + $factory_exspclricelist + $factory_exforricelist + $factory_totdiscount + $factory_getquotationTotal + $factory_getPITotal + $factory_ttl_ddcrm_so_details + $factory_ttl_ddcrm_do_details + $factory_ttl_ddcrm_dofactory_details;

    return $factory_allddcrmaprvls;
}

//-- Quotation start ----
function factory_quotation_forPend($con)
{
    $sessionid        = $_SESSION['ERP_SESS_ID'];
    $maintable        = "factorycrm_dd_crmwtp_quotation_list";
    $historytable     = "factorycrm_dd_crmwtp_quotation_list_history";
    $histrytable      = "factorycrm_dd_crmwtp_quotation_list_history";
    $status           = "aproval_status"; // main table
    $stage            = "stage_no";
    $crt_empid        = "created_by"; // main table
    $url              = "Factory_CRM/panel/mangeQuotation/quotation_apvr_list.php";
    $menuid           = getMenuById($con, $url);
    $sub_prjvar       = 'sub_project_id';
    $dtlsrefidcol     = "quote_id";
    $hstry_created_by = "approved_by"; // history table
    $dtlsstatuscol    = "status"; // history table
    $typefield        = "";
    $typevalue        = "";
    $tblid            = 'id';
    $amntfield        = "total_amount";
    $orgnid_nm        = "organisation_id";
    $stageColNmHstry  = 'apvl_stage'; // history table
    $group_id         = 'group_id';
    $pending_count    = gettotal_pendingcount($con, $maintable, $status, $stage, $menuid, $sub_prjvar, $crt_empid, $historytable, $typefield, $typevalue, $histrytable, $dtlsrefidcol, $hstry_created_by, $dtlsstatuscol, $tblid, $amntfield, $stageColNmHstry, $orgnid_nm, $group_id);
    if ($pending_count[0] > 0) {
        $pcount = $pending_count[0];
    } else {
        $pcount = 0;
    }
    return $pcount;
}
function factory_quotation_hold($con)
{

    $sessionid = $_SESSION['ERP_SESS_ID'];

    $holdcount = mysqli_query($con, "SELECT id FROM `factorycrm_dd_crmwtp_quotation_list` WHERE `status`='1' AND `aproval_status`='4' AND `type`='1' AND `approved_by`='$sessionid' ");
    $apprvholdcount = mysqli_num_rows($holdcount);
    return $apprvholdcount;
}
function factory_quotationTotal($con)
{
    $all_cunt = factory_quotation_forPend($con) + factory_quotation_hold($con);
    return $all_cunt;
}
//-- Quotation end---

//---PI Start---
function factory_PITotal($con)
{
    $sessionid = $_SESSION['ERP_SESS_ID'];
    $maintable = "factorycrm_dd_crmwtp_po_details";
    $histrytable = "factorycrm_dd_crmwtp_po_details_pi_history";
    $status = "po_status";
    $stage = "stage";
    $created_by = "created_by";
    $url = "Factory_CRM/panel/mangePI/pi_convertDtls_apvrList.php";
    $typefield = "";
    $typevalue = "";
    $dtlsrefidcol = "po_id";
    $dtlsapprovercol = "approved_by";
    $dtlsstatuscol = "status";
    $tblid = "id";
    $amntfield = "";
    $stageColNmHistory = "apvl_stage";
    $org = "organisation";
    $group_id = "group_id";
    $sub_prjvar = "subprj_id";
    $menuid = getMenuById($con, $url);

    $pending_count = gettotal_pendingcount($con, $maintable, $status, $stage, $menuid, $sub_prjvar, $created_by, $histrytable, $typefield, $typevalue, $histrytable, $dtlsrefidcol, $dtlsapprovercol, $dtlsstatuscol, $tblid, $amntfield, $stageColNmHistory, $org, $group_id);

    $pcount = ($pending_count[0] > 0) ? $pending_count[0] : 0;

    $hold = mysqli_query($con, "SELECT x.*,z.`fullname`,c.`companynm`,o.`organisation` FROM `factorycrm_dd_crmwtp_po_details` x,`mstr_emp` z, `fin_customers` c,`prj_organisation` o WHERE x.`created_by`=z.`id` AND c.`id`=x.`customer` AND o.`id`=x.`organisation` AND x.`po_status`='1' AND x.`pi_no`!='' AND x.`pi_status` IN ('0','2') AND x.`approved_by_id` = '$sessionid' ");
    $tot_hold = $hold ? mysqli_num_rows($hold) : 0;

    return $pcount + $tot_hold;
}
//---PI End---
//---Factory CRM SO,DO,DO Factory-- Start---
function factory_ttl_ddcrm_so_details($con, $sessionid)
{
    $sessionid = $_SESSION['ERP_SESS_ID'];
    $maintable = "factorycrm_dd_crmwtp_po_details";
    $histrytable = "factorycrm_dd_crmwtp_po_details_history";
    $status = "po_status";
    $stage = "stage";
    $created_by = "created_by";
    $url = "Factory_CRM/panel/so_details/pending_so_list.php?lo_type=pending";
    $typefield = "";
    $typevalue = "";
    $dtlsrefidcol = "so_id";
    $dtlsapprovercol = "action_by";
    $dtlsstatuscol = "app_status";
    $tblid = "id";
    $amntfield = "";
    $stageColNmHistory = "stage_no";
    $org = "organisation";
    $group_id = "group_id";
    $sub_prjvar = "subprj_id";
    $menuid = getMenuById($con, $url);

    $pending_count = gettotal_pendingcount($con, $maintable, $status, $stage, $menuid, $sub_prjvar, $created_by, $histrytable, $typefield, $typevalue, $histrytable, $dtlsrefidcol, $dtlsapprovercol, $dtlsstatuscol, $tblid, $amntfield, $stageColNmHistory, $org, $group_id);

    if ($pending_count[0] > 0) {
        $pcount = $pending_count[0];
    } else {
        $pcount = 0;
    }

    $hold = mysqli_query($con, "SELECT x.*,z.`fullname`,c.`companynm`,o.`organisation` FROM `factorycrm_dd_crmwtp_po_details` x,`mstr_emp` z, `fin_customers` c,`prj_organisation` o WHERE x.`created_by`=z.`id` AND c.`id`=x.`customer` AND o.`id`=x.`organisation` AND x.`po_status`='4' AND x.`approved_by_id` = '$sessionid' ");
    $tot_hold = mysqli_num_rows($hold);

    return $pcount + $tot_hold;
}

function factory_ttl_ddcrm_do_details($con, $sessionid)
{
    $sessionid = $_SESSION['ERP_SESS_ID'];
    $maintable = "factorycrm_dd_crmwtp_solist";
    $histrytable = "factorycrm_dd_crmwtp_solist_history";
    $status = "so_status";
    $stage = "stage";
    $created_by = "created_by";
    $url = "Factory_CRM/panel/do_details/approval_do_details.php?lo_type=pending";
    $typefield = "";
    $sub_prjvar = "sub_prj_id";
    $typevalue = "";
    $dtlsrefidcol = "do_id";
    $dtlsapprovercol = "action_by";
    $dtlsstatuscol = "app_status";
    $tblid = "id";
    $amntfield = "";
    $stageColNmHistory = "stage_no";
    $org = "org_id";
    $group_id = "group_id";
    $details_table = "factorycrm_dd_crmwtp_solist_history";
    $menuid = getMenuById($con, $url);

    $pending_count = gettotal_pendingcount($con, $maintable, $status, $stage, $menuid, $sub_prjvar, $created_by, $histrytable, $typefield, $typevalue, $details_table, $dtlsrefidcol, $dtlsapprovercol, $dtlsstatuscol, $tblid, $amntfield, $stageColNmHistory, $org, $group_id);

    if ($pending_count[0] > 0) {
        $pcount = $pending_count[0];
    } else {
        $pcount = 0;
    }

    $hold = mysqli_query($con, "SELECT x.*,z.`fullname`,c.`companynm`,p.`ref_id`,f.`factory_name` FROM `factorycrm_dd_crmwtp_solist` x,`mstr_emp` z,fin_customers c,factorycrm_dd_crmwtp_po_details p,crmwtp_factory f WHERE x.`created_by`=z.`id` AND c.`id`=x.`customer_id` AND x.`customer_id`=p.`customer` AND x.`factory`=f.`id` AND x.`status`='1' AND p.`po_status`='1' AND x.`po_no`=p.`po_no` AND x.`so_status`='4' AND x.`approved_by` = '$sessionid'");
    $tot_hold = mysqli_num_rows($hold);

    return $pcount + $tot_hold;
}

function factory_ttl_ddcrm_dofactory_details($con, $sessionid)
{
    $sessionid = $_SESSION['ERP_SESS_ID'];
    $maintable = "factorycrm_dd_crmwtp_dispatch_details";
    $histrytable = "factorycrm_dd_crmwtp_dispatch_details_history";
    $status = "dispatch_status";
    $stage = "stage";
    $created_by = "created_by";
    $url = "Factory_CRM/panel/do_factory/invoiceing_pending.php?lo_type=pending";
    $typefield = "";
    $typevalue = "";
    $dtlsrefidcol = "do_id";
    $dtlsapprovercol = "action_by";
    $dtlsstatuscol = "app_status";
    $tblid = "id";
    $amntfield = "challan_amount";
    $stageColNmHistory = "stage_no";
    $org = "orgn_id";
    $group_id = "group_id";
    $sub_prjvar = "sub_project_id";
    $menuid = getMenuById($con, $url);

    $pending_count = gettotal_pendingcount($con, $maintable, $status, $stage, $menuid, $sub_prjvar, $created_by, $histrytable, $typefield, $typevalue, $histrytable, $dtlsrefidcol, $dtlsapprovercol, $dtlsstatuscol, $tblid, $amntfield, $stageColNmHistory, $org, $group_id);

    if ($pending_count[0] > 0) {
        $pcount = $pending_count[0];
    } else {
        $pcount = 0;
    }

    $hold = mysqli_query($con, "SELECT x.*,z.`fullname` as fct_by,y.`fullname` as do_by,c.`companynm`,p.`ref_id`,p.`po_amount`,p.`po_date`,s.`id` as so_id,s.`so_no` as do_no,s.`so_date`,o.`organisation`  FROM `factorycrm_dd_crmwtp_dispatch_details` x,`mstr_emp` z,`mstr_emp` y,fin_customers c,factorycrm_dd_crmwtp_po_details p ,factorycrm_dd_crmwtp_solist s,`prj_organisation` o WHERE x.`created_by`=z.`id` AND s.`created_by`=y.`id` AND c.`id`=x.`customer` AND x.`status`='1' and x.`so_no`=p.`ref_id`  AND s.`id`=x.`do_id` AND o.`id`=p.`organisation` AND x.`dispatch_status`='4' AND x.`approved_by_id` = '$sessionid'");
    $tot_hold = mysqli_num_rows($hold);

    return $pcount + $tot_hold;
}
//---Factory CRM SO,DO,DO Factory-- End---

//-- exprice list start---
function factory_expricelist_forPend($con)
{
    $maintable = 'factorycrm_dd_crmwtp_price_list'; //- main table name
    $main_tbl_apvlstatus = 'apprv_status'; //- main table approval status 
    $main_tbl_stage = 'stage_no'; //- main table stage no 
    $sub_prjvar = 'sub_prj_id'; //-main table subproject name
    $created_by = "requested_by"; //- main table created by 
    $histrytable = "factorycrm_dd_crmwtp_price_list_history"; //- history table 
    $typefield = ''; //- If we retrieve any type of data from the table, then we can use it. 
    $typevalue = '';
    $tblid = "id";
    $url = 'Factory_CRM/panel/pricelist.php';
    $menuid = getMenuById($con, $url);

    $pending_count = gettotal_pendingcount($con, $maintable, $main_tbl_apvlstatus, $main_tbl_stage, $menuid, $sub_prjvar, $created_by, $histrytable, $typefield, $typevalue, $histrytable, 'parent_id', 'created_by', 'approve_status', $tblid, '', 'stage_no', 'org_id', 'group_id');


    if ($pending_count[0] > 0) {
        $pend_cunt = $pending_count[0];
    } else {
        $pend_cunt = 0;
    }
    return $pend_cunt;
}
function factory_expricelist_hold($con)
{
    $sessionid = $_SESSION['ERP_SESS_ID'];

    $holdcount = mysqli_query($con, "SELECT a.* FROM factorycrm_dd_crmwtp_price_list as a LEFT JOIN factorycrm_dd_crmwtp_price_list_details as d on a.id = d.price_request_id LEFT JOIN mstr_emp as e on e.id = a.requested_by LEFT JOIN mstr_emp as emp on emp.id = d.created_by WHERE a.apprv_status = '4' AND d.created_by ='" . $sessionid . "' GROUP BY a.id DESC ");
    $apprvholdcount = mysqli_num_rows($holdcount);
    return $apprvholdcount;
}
function factory_TotalExpricelist($con)
{
    //$all_cunt = expricelist_forPend($con) + expricelist_hold($con);
    $all_cunt = factory_expricelist_forPend($con);
    return $all_cunt;
}
//-- exprice list end---

//--special exprice list start---
function factory_spclexpricelist_forPend($con)
{
    $maintable = 'factorycrm_dd_crmwtp_spcl_ex_price_list'; //- main table name
    $main_tbl_apvlstatus = 'apprv_status'; //- main table approval status 
    $main_tbl_stage = 'stage_no'; //- main table stage no 
    $sub_prjvar = 'sub_prj_id'; //-main table subproject name
    $created_by = "requested_by"; //- main table created by 
    $histrytable = "factorycrm_dd_crmwtp_spcl_ex_price_list_history"; //- history table 
    $typefield = ''; //- If we retrieve any type of data from the table, then we can use it. 
    $typevalue = '';
    $tblid = "id";
    $url = 'Factory_CRM/panel/specialpricelist.php';
    $menuid = getMenuById($con, $url);


    $pending_count = gettotal_pendingcount($con, $maintable, $main_tbl_apvlstatus, $main_tbl_stage, $menuid, $sub_prjvar, $created_by, $histrytable, $typefield, $typevalue, $histrytable, 'parent_id', 'created_by', 'approve_status', $tblid, '', 'stage_no', 'org_id', 'group_id');


    if ($pending_count[0] > 0) {
        $pend_cunt = $pending_count[0];
    } else {
        $pend_cunt = 0;
    }
    return $pend_cunt;
}
function factory_spclexpricelist_hold($con)
{
    $sessionid = $_SESSION['ERP_SESS_ID'];

    $holdcount = mysqli_query($con, "SELECT a.* FROM factorycrm_dd_crmwtp_spcl_ex_price_list as a LEFT JOIN factorycrm_dd_crmwtp_spcl_ex_price_list_details as d on a.id = d.price_request_id LEFT JOIN mstr_emp as e on e.id = a.requested_by LEFT JOIN mstr_emp as emp on emp.id = d.created_by WHERE a.apprv_status = '4' AND d.created_by ='" . $sessionid . "' GROUP BY a.id DESC ");
    $apprvholdcount = mysqli_num_rows($holdcount);
    return $apprvholdcount;
}
function factory_TotalspclExpricelist($con)
{
    //$all_cunt = spclexpricelist_forPend($con) + spclexpricelist_hold($con);
    $all_cunt = factory_spclexpricelist_forPend($con);
    return $all_cunt;
}
//--special exprice list end---

//--for exprice list start---
function factory_forexpricelist_forPend($con)
{
    $maintable = 'factorycrm_dd_crmwtp_for_ex_price_list'; //- main table name
    $main_tbl_apvlstatus = 'apprv_status'; //- main table approval status 
    $main_tbl_stage = 'stage_no'; //- main table stage no 
    $sub_prjvar = 'sub_prj_id'; //-main table subproject name
    $created_by = "requested_by"; //- main table created by 
    $histrytable = "factorycrm_dd_crmwtp_for_ex_price_list_history"; //- history table 
    $typefield = ''; //- If we retrieve any type of data from the table, then we can use it. 
    $typevalue = '';
    $tblid = "id";
    $url = 'Factory_CRM/panel/forpricelist.php';
    $menuid = getMenuById($con, $url);


    $pending_count = gettotal_pendingcount($con, $maintable, $main_tbl_apvlstatus, $main_tbl_stage, $menuid, $sub_prjvar, $created_by, $histrytable, $typefield, $typevalue, $histrytable, 'parent_id', 'created_by', 'approve_status', $tblid, '', 'stage_no', 'org_id', 'group_id');


    if ($pending_count[0] > 0) {
        $pend_cunt = $pending_count[0];
    } else {
        $pend_cunt = 0;
    }
    return $pend_cunt;
}
function factory_forexpricelist_hold($con)
{
    $sessionid = $_SESSION['ERP_SESS_ID'];

    $holdcount = mysqli_query($con, "SELECT a.* FROM factorycrm_dd_crmwtp_for_ex_price_list as a LEFT JOIN factorycrm_dd_crmwtp_for_ex_price_list_details as d on a.id = d.price_request_id LEFT JOIN mstr_emp as e on e.id = a.requested_by LEFT JOIN mstr_emp as emp on emp.id = d.created_by WHERE a.apprv_status = '4' AND d.created_by ='" . $sessionid . "' GROUP BY a.id DESC ");
    $apprvholdcount = mysqli_num_rows($holdcount);
    return $apprvholdcount;
}
function factory_TotalforExpricelist($con)
{
    //$all_cunt = forexpricelist_forPend($con) + forexpricelist_hold($con);
    $all_cunt = factory_forexpricelist_forPend($con);
    return $all_cunt;
}
//--for exprice list end---

//--Discount list start---

function factory_Totaldiscountlist($con, $sessionid)
{
    $discountlist = factory_discountlist($con, $sessionid);
    $alldiscountlist = $discountlist;
    return $alldiscountlist;
}
function factory_discount_Pend($con)
{
    $sessionid        = $_SESSION['ERP_SESS_ID'];
    $maintable        = "factorycrm_dd_crmwtp_discount_list";
    $historytable     = "factorycrm_dd_crmwtp_discount_list_history";
    $histrytable      = "factorycrm_dd_crmwtp_discount_list_history";
    $status           = "apprv_status";
    $stage            = "stage_no";
    $crt_empid        = "requested_by";
    $url              = "Factory_CRM/panel/discountlist.php";
    $menuid           = getMenuById($con, $url);
    $sub_prjvar       = 'sub_project_id';
    $dtlsrefidcol     = "parent_id";
    $hstry_created_by = "created_by";
    $dtlsstatuscol    = "approve_status";
    $typefield        = "";
    $typevalue        = "";
    $tblid            = 'id';
    $amntfield        = "grand_total";
    $orgnid_nm        = "org_name";
    $stageColNmHstry  = 'stage_no';
    $group_id         = 'group_id';
    $pending_count    = gettotal_pendingcount($con, $maintable, $status, $stage, $menuid, $sub_prjvar, $crt_empid, $historytable, $typefield, $typevalue, $histrytable, $dtlsrefidcol, $hstry_created_by, $dtlsstatuscol, $tblid, $amntfield, $stageColNmHstry, $orgnid_nm, $group_id);
    if ($pending_count[0] > 0) {
        $pcount = $pending_count[0];
    } else {
        $pcount = 0;
    }
    return $pcount;
}
function factory_discount_hold($con)
{
    $sessionid = $_SESSION['ERP_SESS_ID'];

    $holdcount = mysqli_query($con, "SELECT x.id
            FROM factorycrm_dd_crmwtp_discount_list x
            JOIN dd_category y ON x.category_id = y.id
            JOIN mstr_emp z ON x.requested_by = z.id
            JOIN master_type b ON x.b_type = b.id
            JOIN (
                SELECT h1.parent_id, h1.id
                FROM factorycrm_dd_crmwtp_discount_list_history h1
                WHERE h1.created_by = '$sessionid'
                AND h1.id = (
                    SELECT MAX(h2.id) 
                    FROM factorycrm_dd_crmwtp_discount_list_history h2 
                    WHERE h2.parent_id = h1.parent_id
                )
            ) latest_history ON latest_history.parent_id = x.id
            JOIN factorycrm_dd_crmwtp_discount_list_history h ON h.id = latest_history.id
            WHERE x.apprv_status = '4' ORDER BY x.id DESC");
    $apprvholdcount = mysqli_num_rows($holdcount);
    return $apprvholdcount;
}
function factory_discountlist($con)
{
    $all_cunt = factory_discount_Pend($con) + factory_discount_hold($con);
    return $all_cunt;
}
//--Discount list start---

//======Factory CRM end===============

//added by rakesh dt: 06/09/24
function TotalPenalty($con, $sessionid)
{
    $TotalpenaltyApproval = ttlpenaltyApproval($con, $sessionid);
    $count = $TotalpenaltyApproval;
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

function cntTotPenInsc($con, $sessionid)
{
    $cntTotPenInsc = TotalMngDepenCount($con, $sessionid) + TotalHealthCount($con, $sessionid);
    return $cntTotPenInsc;
}

function TotalMngDepenCount($con, $sessionid)
{
    $mng_depn_mstr = mng_depn_mstr($con, $sessionid) + mng_depn_mstr_hold($con, $sessionid);
    $count = $mng_depn_mstr;
    return $count;
}

function mng_depn_mstr($con, $sessionid)
{
    $sessionid = $_SESSION['ERP_SESS_ID'];

    $url = "master_hr/insurance/mng_dependent_mstr.php";
    $menuid = getMenuById($con, $url);

    $result1 = mysqli_query($con, "SELECT x.`id`,x.`unique_id`, x.`emp_id`, x.`dept_id`, x.`location`, x.`join_dt`, x.`remark`, x.`created_on`, x.`created_by`, x.`status`, x.`stage_no`,x.approved_by, m.`fullname` AS employee_fullname,c.`fullname` AS created_by_fullname  FROM `insurance_dependent_master` AS x INNER JOIN `mstr_emp` m ON x.`emp_id` = m.`id` INNER JOIN `mstr_emp` c ON x.`created_by` = c.`id` WHERE (x.status = '2' OR x.status = '0')");
    $i = 1;
    $pcount = 0;
    while ($fetch = mysqli_fetch_object($result1)) {
        $stat = $fetch->status;
        $stage_no = $fetch->stage_no;
        $projectid = '';
        $subprjectid = '';
        $requestamt = '';

        $empid = $fetch->created_by;
        $deptid = getdeptid($con, $empid);
        $employeeid = getapprover($con, $menuid, $stage_no, $stat, $projectid, $subprjectid, $deptid, $requestamt, $empid);
        //$approver_array[] = $employeeid;
        $approver_values = explode(',', $employeeid);
        if (in_array($sessionid, $approver_values)) {
            $pcount++;
        }
    }
    return $pcount;
}
function mng_depn_mstr_hold($con, $sessionid)
{
    $sessionid = $_SESSION['ERP_SESS_ID'];
    $query1 = "SELECT id FROM `insurance_dependent_master` WHERE  `status`='4' AND `approved_by`='$sessionid'";

    $statement1 = mysqli_query($con, $query1);
    $holdcount = mysqli_num_rows($statement1);
    return $holdcount;
}
function TotalHealthCount($con, $sessionid)
{
    $mnghealth_insurance = mnghealth_insurance($con, $sessionid) + mnghealth_insurance_hold($con, $sessionid);
    $count = $mnghealth_insurance;
    return $count;
}
function mnghealth_insurance($con, $sessionid)
{
    $sessionid = $_SESSION['ERP_SESS_ID'];

    $url = "hr/insurance/mng_health_ince.php";
    $menuid = getMenuById($con, $url);

    $result1 = mysqli_query($con, "SELECT x.`id`, x.`unique_id`, x.`ins_whol_fm`, x.`ins_indv_fm`, x.`prem_whol_fm`, x.`emply_id`, x.`emp_org_nm`, x.`emp_ctc`, x.`incs_pers`, x.`inc_compy_nm`, x.`incs_num`, x.`incs_st_dt`, x.`incs_exp_dt`, x.`incs_amnt`, x.`tot_noemi`, x.`schl_prem`, x.`emi_prem`, x.`tot_incsprem`, x.`main_remark`, x.`numof_insuper`, x.`total_prem_amnt`, x.`total_insured_amnt`, x.`crated_by`, x.`created_on`, x.`status`, x.`stage_no`, x.`approve_by`, x.`remark`,m.`fullname` AS employee_fullname,c.`fullname` AS created_by_fullnamed FROM `health_insurance` AS x INNER JOIN `mstr_emp` m ON x.`emply_id` = m.`id` INNER JOIN `mstr_emp` c ON x.`crated_by` = c.`id`  WHERE (x.status = '2' OR x.status = '0')");
    $i = 1;
    $pcount = 0;
    while ($fetch = mysqli_fetch_object($result1)) {
        $stat = $fetch->status;
        $stage_no = $fetch->stage_no;
        $projectid = '';
        $subprjectid = '';
        $requestamt = '';

        $empid = $fetch->crated_by;
        $deptid = getdeptid($con, $empid);
        $employeeid = getapprover($con, $menuid, $stage_no, $stat, $projectid, $subprjectid, $deptid, $requestamt, $empid);
        //$approver_array[] = $employeeid;
        $approver_values = explode(',', $employeeid);
        if (in_array($sessionid, $approver_values)) {
            $pcount++;
        }
    }
    return $pcount;
}
function mnghealth_insurance_hold($con, $sessionid)
{
    $sessionid = $_SESSION['ERP_SESS_ID'];
    $query1 = "SELECT id FROM `health_insurance` WHERE  `status`='4' AND `approve_by`='$sessionid'";

    $statement1 = mysqli_query($con, $query1);
    $holdcount = mysqli_num_rows($statement1);
    return $holdcount;
}
//============== Insurance Module End ============
//============== Meeting Module ===============
function cntTotPenMeet($con, $sessionid)
{
    $cntTotPenMeet = TotalMngSchlMeetCount($con, $sessionid);
    return $cntTotPenMeet;
}
function TotalMngSchlMeetCount($con, $sessionid)
{
    $mng_schlmeet = mng_schlmeet($con, $sessionid);
    $count = $mng_schlmeet;
    return $count;
}
function mng_schlmeet($con, $sessionid)
{
    $sessionid = $_SESSION['ERP_SESS_ID'];

    $url = "meeting/meeting_creation/mng_schedule_meeting.php";
    $menuid = getMenuById($con, $url);

    $result1 = mysqli_query($con, "SELECT x.`id`, x.`meeting_name`, x.`meeting_no`, x.`meeting_topic`, x.`meeting_start_date`, x.`meeting_end_date`, x.`meeting_act_st_dt`, x.`meeting_act_end_dt`, x.`meeting_mode`, x.`meeting_place`, x.`meeting_link`, x.`meeting_agenda`, x.`meeting_host`, x.`planed_noof_attendies`, x.`act_noof_ attendies`, x.`created_on`, x.`created_by`, x.`status`, x.`stage_no`, x.`meeting_status`, x.`approved_by`, x.`meeting_remark`,m.`fullname` AS employee_fullname,c.`fullname` AS created_by_fullnamed FROM `schedule_meeting` AS x INNER JOIN `mstr_emp` m ON x.`meeting_host` = m.`id` INNER JOIN `mstr_emp` c ON x.`created_by` = c.`id`  WHERE (x.status = '2' OR x.status = '0')");
    $i = 1;
    $pcount = 0;
    while ($fetch = mysqli_fetch_object($result1)) {
        $stat = $fetch->status;
        $stage_no = $fetch->stage_no;
        $projectid = '';
        $subprjectid = '';
        $requestamt = '';

        $empid = $fetch->created_by;
        $deptid = getdeptid($con, $empid);
        $employeeid = getapprover($con, $menuid, $stage_no, $stat, $projectid, $subprjectid, $deptid, $requestamt, $empid);
        //$approver_array[] = $employeeid;
        $approver_values = explode(',', $employeeid);
        if (in_array($sessionid, $approver_values)) {
            $pcount++;
        }
    }
    return $pcount;
}

//============== Meeting Module End ===============
//============= Legal Module start ==============
//-  Count for All ----
function Totallegal($con, $sessionid)
{
    $TotalpartyApproval = ttl_party_Approval($con, $sessionid);
    $TotalcourtApproval = ttl_court_Approval($con, $sessionid);
    $TotallawyerApproval = ttl_lawyr_Approval($con, $sessionid);
    $TotalcrtcaseApproval = Total_crtcase($con, $sessionid);
    $TotalwtnssApproval = ttl_wtnss_Approval($con, $sessionid);
    $count = $TotalpartyApproval + $TotalcourtApproval + $TotallawyerApproval + $TotalcrtcaseApproval + $TotalwtnssApproval;
    return $count;
}

function TotalOpnBlnc($con, $sessionid)
{
    $table             = 'fin_opening_balance';
    $field             = 'apv_status';
    $field2            = 'stage_no';
    $url               = "master_fin/manage_opening_balance/mngopenbal.php";
    $menuid            =  getMenuById($con, $url);
    $sub_prjvar        = 'sprj_name';
    $crt_empid         = 'created_by';
    $historytable      = 'fin_opening_balance_history';
    $typefield         = '';
    $typevalue         = '';
    $dtlstable         = 'fin_opening_balance_history';
    $dtlsrefidcol      = 'parent_id';
    $dtlsapprovercol   = 'approved_by';
    $dtlsstatuscol     = 'status';
    $tblid             = 'id';
    $amntfield         = 'opnbalamt';
    $stageColNmHistory = 'stage_no';
    $org               = 'orgnsn';

    $pendingcount = gettotal_pendingcount($con, $table, $field, $field2, $menuid, $sub_prjvar, $crt_empid, $historytable, $typefield, $typevalue, $dtlstable, $dtlsrefidcol, $dtlsapprovercol, $dtlsstatuscol, $tblid, $amntfield, $stageColNmHistory, $org);
    return $pendingcount[0];
}

//- create party 
function ttl_party_Approval($con, $sessionid)
{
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
function ttl_court_Approval($con, $sessionid)
{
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
function ttl_lawyr_Approval($con, $sessionid)
{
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
function create_case_pending($con, $sessionid)
{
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
function Total_crtcase($con, $sessionid)
{
    $pending_count = create_case_pending($con, $sessionid); // This will return the correct count
    $hold_count = create_case_hold($con, $sessionid); // This will return the correct hold count
    $all_cunt = $pending_count + $hold_count;
    return $all_cunt;
}

//--- Create witness
function ttl_wtnss_Approval($con, $sessionid)
{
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
function TotalAuditData($con, $sessionid)
{
    $TotalraiseAudit = ttl_raiseAudit_Approval($con, $sessionid);
    $TotalreplyAudit = ttl_replyAudit_Approval($con, $sessionid);
    $TotalAuditConfmation = ttl_AuditrConfmation_Approval($con, $sessionid);
    $TotalMangmntConfirmation = ttl_MangmntConfirmation_Approval($con, $sessionid);;
    $count = $TotalraiseAudit + $TotalreplyAudit + $TotalAuditConfmation + $TotalMangmntConfirmation;
    return $count;
}
function ttl_MangmntConfirmation_Approval($con, $sessionid)
{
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


function format_count($con, $sessionid)
{

    $app_pending = mysqli_query($con, "SELECT x.*, a.fullname AS format_cby_name, a.designation, b.fullname AS created_by_name, mt.mstr_type_value, GROUP_CONCAT(d.dept_name ORDER BY d.dept_name SEPARATOR ', ') AS dept_names, total.total_count FROM raise_format_control x JOIN (SELECT r1.format_name, CASE WHEN r_latest.app_status = 6 AND r1_alt.id IS NOT NULL THEN r1_alt.id ELSE r_latest.id END AS chosen_id FROM (SELECT format_name, MAX(id) AS latest_id FROM raise_format_control GROUP BY format_name) r1 JOIN raise_format_control r_latest ON r1.latest_id = r_latest.id LEFT JOIN (SELECT format_name, MAX(id) AS id FROM raise_format_control WHERE app_status = 1 GROUP BY format_name) r1_alt ON r1_alt.format_name = r1.format_name AND r1_alt.id < r1.latest_id) ids ON x.id = ids.chosen_id LEFT JOIN (SELECT format_name, COUNT(*) AS total_count FROM raise_format_control GROUP BY format_name) total ON x.format_name = total.format_name INNER JOIN mstr_emp a ON x.format_cby = a.id INNER JOIN mstr_emp b ON x.created_by = b.id INNER JOIN master_type_dtls mt ON x.format_name = mt.id LEFT JOIN hr_department d ON FIND_IN_SET(d.id, x.format_used_dept) WHERE x.id != '' AND x.`app_status` IN ( '0','2') GROUP BY x.id ORDER BY x.`id` DESC");

    $url = "mng_format_control/all_format_control_list.php?lo_type=pending";
    $menuid = getMenuById($con, $url);
    $pcount = 0;
    while ($fetch = mysqli_fetch_object($app_pending)) {
        //for data fetching...
        $sessionid = $_SESSION['ERP_SESS_ID'];
        $stat = $fetch->app_status;
        $stage_no = $fetch->stage;
        $dt = $fetch->dt;
        $datefomat = getdateformat($con); //D-M-Y
        $dts = !empty($dt) ? date($datefomat, strtotime($dt)) : '';
        //$dts = date($datefomat, strtotime($dt));
        $table = "raise_format_control_history";
        $fieldname = "rfc_id";
        $refid = $fetch->id;
        $refcolmn = "app_status";
        $getfield = "stage_remark";
        $empid = $fetch->created_by;
        $deptid = getdeptid($con, $empid);
        $approver_array = array();
        $project_id = $fetch->prj_id;
        $subproj_id = $fetch->sp_id;
        $request_amount = '';
        $hstg_nm = "stage_no";
        $dtlsapprovercol = "approve_by";

        $employeeid = getapprover($con, $menuid, $stage_no, $stat, $project_id, $subproj_id, $deptid, $request_amount, $empid, $table, $fieldname, $refid, $refcolmn, $hstg_nm, $dtlsapprovercol);

        $approver_array[] = $employeeid;
        $approver_values = explode(',', $approver_array[0]);

        if (in_array($sessionid, $approver_values)) {
            $pcount++;
        }
    }

    $hold = mysqli_query($con, "SELECT x.*, a.fullname AS format_cby_name, a.designation, b.fullname AS created_by_name, mt.mstr_type_value, GROUP_CONCAT(d.dept_name ORDER BY d.dept_name SEPARATOR ', ') AS dept_names, total.total_count FROM raise_format_control x JOIN (SELECT r1.format_name, CASE WHEN r_latest.app_status = 6 AND r1_alt.id IS NOT NULL THEN r1_alt.id ELSE r_latest.id END AS chosen_id FROM (SELECT format_name, MAX(id) AS latest_id FROM raise_format_control GROUP BY format_name) r1 JOIN raise_format_control r_latest ON r1.latest_id = r_latest.id LEFT JOIN (SELECT format_name, MAX(id) AS id FROM raise_format_control WHERE app_status = 1 GROUP BY format_name) r1_alt ON r1_alt.format_name = r1.format_name AND r1_alt.id < r1.latest_id) ids ON x.id = ids.chosen_id LEFT JOIN (SELECT format_name, COUNT(*) AS total_count FROM raise_format_control GROUP BY format_name) total ON x.format_name = total.format_name INNER JOIN mstr_emp a ON x.format_cby = a.id INNER JOIN mstr_emp b ON x.created_by = b.id INNER JOIN master_type_dtls mt ON x.format_name = mt.id LEFT JOIN hr_department d ON FIND_IN_SET(d.id, x.format_used_dept) WHERE x.id != '' AND x.`app_status`='4' AND x.approve_by='$sessionid' GROUP BY x.id ORDER BY x.`id` DESC");

    $total_hold = mysqli_num_rows($hold);
    $total_pending = $pcount + $total_hold;
    return $total_pending;
}


function ttl_AuditrConfmation_Approval($con, $sessionid)
{
    $sessionid = $_SESSION['ERP_SESS_ID'];
    $my_audit = mysqli_query($con, "SELECT x.id, GROUP_CONCAT(y.fullname SEPARATOR ' || ') AS resperson_names, z.dept_name ,c.fullname as c_by FROM `adt_audit` x LEFT JOIN `mstr_emp` y ON FIND_IN_SET(y.id, x.resperson) > 0 LEFT JOIN `hr_department` z ON x.`deptnm` = z.`id` LEFT JOIN `mstr_emp` c ON x.`created_by` = c.`id` WHERE x.`created_by` = '$sessionid' AND x.`status` = '1' AND x.audit_status = '2' GROUP BY x.id ");
    $tot_my_audit = mysqli_num_rows($my_audit);
    return $tot_my_audit;
}

function ttl_replyAudit_Approval($con, $sessionid)
{
    $sessionid = $_SESSION['ERP_SESS_ID'];
    $my_reply_pending = mysqli_query($con, "SELECT x.id, GROUP_CONCAT(y.fullname SEPARATOR ' , ') AS resperson_names, z.dept_name, c.fullname as c_by FROM `adt_audit` x LEFT JOIN `mstr_emp` y ON FIND_IN_SET(y.id, x.resperson) > 0 LEFT JOIN `hr_department` z ON x.`deptnm` = z.`id` LEFT JOIN `mstr_emp` c ON x.`created_by` = c.`id` WHERE FIND_IN_SET('$sessionid', x.resperson) > 0 AND x.`audit_status`IN ('0','3') AND x.`status` = '1' GROUP BY x.id ");
    $tot_my_reply_pending = mysqli_num_rows($my_reply_pending);
    return $tot_my_reply_pending;
}
function ttl_raiseAudit_Approval($con, $sessionid)
{
    $app_pending = mysqli_query($con, "SELECT x.*, GROUP_CONCAT(y.fullname SEPARATOR ' || ') AS resperson_names, z.dept_name ,c.fullname as c_by FROM `adt_audit` x LEFT JOIN `mstr_emp` y ON FIND_IN_SET(y.id, x.resperson) > 0 LEFT JOIN `hr_department` z ON x.`deptnm` = z.`id` LEFT JOIN `mstr_emp` c ON x.`created_by` = c.`id` WHERE x.`status` = '1' AND x.raise_app_status IN ( '0','2') GROUP BY x.id ");

    $url = "audit/manage_audit/all_audit_list.php?lo_type=pending";
    $menuid = getMenuById($con, $url);
    $pcount = 0;
    while ($fetch = mysqli_fetch_object($app_pending)) {
        //for data fetching...
        $sessionid = $_SESSION['ERP_SESS_ID'];
        $stat = $fetch->raise_app_status;
        $stage_no = $fetch->raise_stage;
        $table = "adt_audit_raise_history";
        $fieldname = "adt_id";
        $refid = $fetch->id;
        $refcolmn = "raise_app_status";
        $getfield = "stage_remark";
        $empid = $fetch->created_by;
        $deptid = getdeptid($con, $empid);
        $approver_array = array();
        $project_id = $fetch->prj_id;
        $subproj_id = $fetch->sp_id;
        $request_amount = '';
        $hstg_nm = "stage_no";
        $dtlsapprovercol = "raise_action_by";

        $employeeid = getapprover($con, $menuid, $stage_no, $stat, $project_id, $subproj_id, $deptid, $request_amount, $empid, $table, $fieldname, $refid, $refcolmn, $hstg_nm, $dtlsapprovercol);

        $approver_array[] = $employeeid;
        $approver_values = explode(',', $approver_array[0]);

        if (in_array($sessionid, $approver_values)) {
            $pcount++;
        }
    }

    $hold = mysqli_query($con, "SELECT x.id, GROUP_CONCAT(y.fullname SEPARATOR ' || ') AS resperson_names, z.dept_name ,c.fullname as c_by FROM `adt_audit` x LEFT JOIN `mstr_emp` y ON FIND_IN_SET(y.id, x.resperson) > 0 LEFT JOIN `hr_department` z ON x.`deptnm` = z.`id` LEFT JOIN `mstr_emp` c ON x.`created_by` = c.`id` WHERE x.`status` = '1' AND x.raise_app_status = '4' AND x.raise_action_by='$sessionid' GROUP BY x.id ");

    $total_hold = mysqli_num_rows($hold);
    $total_pending_list = $pcount + $total_hold;
    return $total_pending_list;
}

//===========Audit End===========


//============Inventory Start==============
function mtrl_internal_rqst($con,$sessionid){
    $maintable = "prj_material_rqst";
    $field = 'first_stage_aprrove';
    $field2 = 'approval_stage';
    $url = "inventory/Material-Internal-Request/vw_material_pending.php";
    $menuid = getMenuById($con, $url);
    $sub_prjvar = 'sp_id';
    $created_by = 'req_by';
    $histrytable = "prj_material_rqst_aprrove";
    $typefield = '';
    $typevalue = '';
    $dtlstable = "prj_material_rqst_aprrove";
    $dtlsrefidcol = 'prjm_id';
    $dtlsapprovercol = 'approve_by';
    $dtlsstatuscol = 'status';
    $tblid = 'id';
    $amntfield = '';
    $stageColNmHistory = 'apvl_stage';
    $orgnid_nm = 'orgn_id';
    $group_id_nm = 'group_id';
    $pending_count = gettotal_pendingcount($con, $maintable, $field, $field2, $menuid, $sub_prjvar, $created_by, $histrytable, $typefield, $typevalue, $histrytable, $dtlsrefidcol, $dtlsapprovercol, $dtlsstatuscol, $tblid, $amntfield, $stageColNmHistory, $orgnid_nm, $group_id_nm);

    if ($pending_count[0] > 0) {
        $pcount = $pending_count[0];
    } else {
        $pcount = 0;
    }
    return $pcount;
}

function mtrl_issue($con,$sessionid){
    $query = "SELECT * FROM (SELECT x.*, y.pname, z.spname, e.vendor_name, f.inventory_name FROM prj_mtrl_issue x INNER JOIN prj_project y ON x.prj_id = y.id INNER JOIN prj_subproject z ON x.sp_id = z.id INNER JOIN prj_vendor e ON x.vndr_nm = e.id INNER JOIN prj_inventory f ON x.godown = f.id WHERE x.`first_stage_aprrove`='0' AND x.`rcvd_by`='$sessionid') AS X";
    $result = mysqli_query($con, $query);
    if (!$result) {
        echo "Query error: " . mysqli_error($con);
        return 0;
    }
    return mysqli_num_rows($result);
}

function mtrl_rtrn_gdwn($con,$sessionid){
    $entryemp = [];
    $query = "";
    $slq2 = mysqli_query($con,"SELECT a.godown_incharge AS empID FROM prj_mtrl_rtrn_gdwn x INNER JOIN prj_inventory a ON a.id = x.godown_id WHERE x.first_stage_aprrove = 0");
    if (mysqli_num_rows($slq2) > 0) {
        while($rows = mysqli_fetch_assoc($slq2)) {
            $entryemp[] = $rows['empID'];
        }
    }
    if (in_array($sessionid, $entryemp)) {
        $query = "SELECT * FROM (SELECT x.id, x.pmr_no, x.date_req, x.prj_id, x.sp_id, x.rspn_by_id, x.vndr_id, x.bms, y.pname, z.spname, d.fullname, e.vendor_name, f.sub_bms, x.first_stage_aprrove, x.created_on FROM prj_mtrl_rtrn_gdwn x INNER JOIN prj_project y ON x.prj_id = y.id INNER JOIN prj_subproject z ON x.sp_id = z.id INNER JOIN mstr_emp d ON x.rspn_by_id = d.id INNER JOIN prj_vendor e ON x.vndr_id = e.id INNER JOIN prj_sub_bms f ON x.bms = f.id INNER JOIN prj_inventory a ON x.godown_id = a.id WHERE x.first_stage_aprrove = 0 AND a.godown_incharge = '$sessionid') AS X WHERE 1=1";
    }
    if ($query == "") {
        return 0;
    }

    $result = mysqli_query($con, $query);
    if (!$result) {
        // echo "Query error: " . mysqli_error($con);
            return 0;
    }
    return mysqli_num_rows($result);
}

function mtrl_rtrn_suplr($con,$sessionid){
    $maintable = "prj_mtrl_rtn_supp_svp";
    $field = 'appr_stat';
    $field2 = 'stage';
    $url = "inventory/Material-Return-To-Supplier/vw_mtrl_rtrn.php";
    $menuid = getMenuById($con, $url);
    $sub_prjvar = '';
    $created_by = 'created_by';
    $histrytable = "prj_rtrn_supp_trail_svp";
    $typefield = '';
    $typevalue = '';
    $dtlstable = "prj_rtrn_supp_trail_svp";
    $dtlsrefidcol = 'req_id';
    $dtlsapprovercol = 'created_by';
    $dtlsstatuscol = 'status';
    $tblid = 'id';
    $amntfield = 'final_amnt';
    $stageColNmHistory = 'stage';
    $orgnid_nm = 'orgId';
    $group_id_nm = 'group_id';

    //$pending_count = gettotal_pendingcount($con, $maintable, $field, $field2, $menuid, $sub_prjvar, $created_by, $histrytable, $typefield, $typevalue, $histrytable, $dtlsrefidcol, $dtlsapprovercol, $dtlsstatuscol, $tblid, $amntfield, $stageColNmHistory, $orgnid_nm, $group_id_nm);
        
    // if ($pending_count[0] > 0) {
    //     $pcount = $pending_count[0];
    // } else {
    //     $pcount = 0;
    // }
    return 0;
}

function str_to_str_rqst($con,$sessionid){
    $maintable = "prj_str_dispatch_req_svp";
    $field = 'dispatchReq_stat';
    $field2 = 'stage';
    $url = "inventory/Store-To-Store-Request/mtrl_str_dsptch_req_my_pend.php";
    $menuid = getMenuById($con, $url);
    $sub_prjvar = 'dispatchReq_fromSubPrj';
    $created_by = 'dispatchReq_by';
    $histrytable = "prj_str_dispatch_req_stat_svp";
    $typefield = '';
    $typevalue = '';
    $dtlstable = "prj_str_dispatch_req_stat_svp";
    $dtlsrefidcol = 'dispReqStat_reqNo';
    $dtlsapprovercol = 'dispReqStat_by';
    $dtlsstatuscol = 'status';
    $tblid = 'dispatchReq_id';
    $amntfield = '';
    $stageColNmHistory = 'stage';
    $orgnid_nm = 'dispatchReq_fromOrg';
    $group_id_nm = 'group_id';

    // $pending_count = gettotal_pendingcount($con, $maintable, $field, $field2, $menuid, $sub_prjvar, $created_by, $histrytable, $typefield, $typevalue, $histrytable, $dtlsrefidcol, $dtlsapprovercol, $dtlsstatuscol, $tblid, $amntfield, $stageColNmHistory, $orgnid_nm, $group_id_nm);
    

    // if ($pending_count[0] > 0) {
    //     $pcount = $pending_count[0];
    // } else {
    //     $pcount = 0;
    // }
    return 0;
}

function str_to_str_dispt($con,$sessionid){
    $query = "SELECT * FROM (SELECT A.*, C.fullname, D.inventory_name AS FromStore, E.inventory_name AS ToStore, F.material_name, B.dispatchReq_toStr FROM prj_str_dispatch_issue_mtrl_svp A INNER JOIN prj_str_dispatch_req_svp B ON B.dispatchReq_id = A.dispatchIssueMtrl_reqNo INNER JOIN mstr_emp C ON C.id = B.dispatchReq_by AND B.dispatchReq_id = A.dispatchIssueMtrl_reqNo INNER JOIN prj_inventory D ON B.dispatchReq_fromStr = D.id AND B.dispatchReq_id = A.dispatchIssueMtrl_reqNo AND D.godown_incharge = '".$sessionid."' INNER JOIN prj_inventory E ON B.dispatchReq_toStr = E.id AND B.dispatchReq_id = A.dispatchIssueMtrl_reqNo INNER JOIN prj_material F ON A.dispatchIssueMtrl_reqMtrl = F.id) AS X";
    $result = mysqli_query($con, $query);
    if (!$result) {
        echo "Query error: " . mysqli_error($con);
        return 0;
    }
    return mysqli_num_rows($result);
}

function invt_asmbl($con,$sessionid){
    $maintable = "invt_assemble";
    $field = 'status';
    $field2 = 'stage';
    $url = "inventory/assemble/my_pend_assemble.php";
    $menuid = getMenuById($con, $url);
    $sub_prjvar = 'sub_prj_name';
    $created_by = 'created_by';
    $histrytable = "invt_assemble_hist";
    $typefield = '';
    $typevalue = '';
    $dtlstable = "invt_assemble_hist";
    $dtlsrefidcol = 'par_id';
    $dtlsapprovercol = 'created_by';
    $dtlsstatuscol = 'status';
    $tblid = 'id';
    $amntfield = '';
    $stageColNmHistory = 'stage';
    $orgnid_nm = 'orgn_name';
    $group_id_nm = 'group_id';

    $pending_count = gettotal_pendingcount($con, $maintable, $field, $field2, $menuid, $sub_prjvar, $created_by, $histrytable, $typefield, $typevalue, $histrytable, $dtlsrefidcol, $dtlsapprovercol, $dtlsstatuscol, $tblid, $amntfield, $stageColNmHistory, $orgnid_nm, $group_id_nm);

    if ($pending_count[0] > 0) {
        $pcount = $pending_count[0];
    } else {
        $pcount = 0;
    }
    return $pcount;
}

function invt_dsmbl($con,$sessionid){
    $maintable = "invt_disassemble";
    $field = 'status';
    $field2 = 'stage';
    $url = "inventory/deassemble/apvl_dsmbl_list.php";
    $menuid = getMenuById($con, $url);
    $sub_prjvar = 'sub_prj_name';
    $created_by = 'created_by';
    $histrytable = "invt_disassemble_hist";
    $typefield = '';
    $typevalue = '';
    $dtlstable = "invt_disassemble_hist";
    $dtlsrefidcol = 'par_id';
    $dtlsapprovercol = 'created_by';
    $dtlsstatuscol = 'status';
    $tblid = 'id';
    $amntfield = '';
    $stageColNmHistory = 'stage';
    $orgnid_nm = 'orgn_name';
    $group_id_nm = 'group_id';

    $pending_count = gettotal_pendingcount($con, $maintable, $field, $field2, $menuid, $sub_prjvar, $created_by, $histrytable, $typefield, $typevalue, $histrytable, $dtlsrefidcol, $dtlsapprovercol, $dtlsstatuscol, $tblid, $amntfield, $stageColNmHistory, $orgnid_nm, $group_id_nm);

    if ($pending_count[0] > 0) {
        $pcount = $pending_count[0];
    } else {
        $pcount = 0;
    }
    return $pcount;
}

function TotalInventoryData($con,$sessionid){
    $mtrl_internal_rqst_count = mtrl_internal_rqst($con,$sessionid);
    $mtrl_issue_count = mtrl_issue($con,$sessionid);
    $mtrl_rtrn_gdwn_count = mtrl_rtrn_gdwn($con,$sessionid);
    $mtrl_rtrn_suplr_count = mtrl_rtrn_suplr($con,$sessionid);
    $str_to_str_rqst_count = str_to_str_rqst($con,$sessionid);
    $str_to_str_dispt_count = str_to_str_dispt($con,$sessionid);
    $invt_asmbl_count = invt_asmbl($con,$sessionid);
    $invt_dsmbl_count = invt_dsmbl($con,$sessionid);

    $total_inventory_data = $mtrl_internal_rqst_count + $mtrl_issue_count + $mtrl_rtrn_gdwn_count + $mtrl_rtrn_suplr_count + $str_to_str_rqst_count + $str_to_str_dispt_count + $invt_asmbl_count + $invt_dsmbl_count;

    return $total_inventory_data;
}

//============Inventory End==============


//============Direct Customer Start==============

function customer_master($con,$sessionid){
    $maintable = "tbl_dc_customer";
    $field = 'status';
    $field2 = 'stage';
    $url = "direct_customer/customer_master/my_pending.php";
    $menuid = getMenuById($con, $url);
    $sub_prjvar = 'sub_prj_name';
    $created_by = 'created_by';
    $histrytable = "tbl_dc_customer_hist";
    $typefield = '';
    $typevalue = '';
    $dtlstable = "tbl_dc_customer_hist";
    $dtlsrefidcol = 'par_id';
    $dtlsapprovercol = 'created_by';
    $dtlsstatuscol = 'status';
    $tblid = 'id';
    $amntfield = '';
    $stageColNmHistory = 'stage';
    $orgnid_nm = 'orgn_name';
    $group_id_nm = 'group_id';

    $pending_count = gettotal_pendingcount($con, $maintable, $field, $field2, $menuid, $sub_prjvar, $created_by, $histrytable, $typefield, $typevalue, $histrytable, $dtlsrefidcol, $dtlsapprovercol, $dtlsstatuscol, $tblid, $amntfield, $stageColNmHistory, $orgnid_nm, $group_id_nm);

    if ($pending_count[0] > 0) {
        $pcount = $pending_count[0];
    } else {
        $pcount = 0;
    }
    return $pcount;
}

function chnl_prtnr_mstr($con,$sessionid){
    $maintable = "prj_vendor";
    $field = 'vendor_status';
    $field2 = 'stage_no';
    $url = "direct_customer/cp_master/my_pending.php";
    $menuid = getMenuById($con, $url);
    $sub_prjvar = 'sub_prj_name';
    $created_by = 'created_by';
    $histrytable = "tbl_dc_chnl_prtnr_hist";
    $typefield = 'vendor_type';
    $typevalue = 'Chnl_prtnr';
    $dtlstable = "tbl_dc_chnl_prtnr_hist";
    $dtlsrefidcol = 'par_id';
    $dtlsapprovercol = 'created_by';
    $dtlsstatuscol = 'status';
    $tblid = 'id';
    $amntfield = '';
    $stageColNmHistory = 'stage';
    $orgnid_nm = 'orgn_name';
    $group_id_nm = 'group_id';

    $pending_count = gettotal_pendingcount($con, $maintable, $field, $field2, $menuid, $sub_prjvar, $created_by, $histrytable, $typefield, $typevalue, $histrytable, $dtlsrefidcol, $dtlsapprovercol, $dtlsstatuscol, $tblid, $amntfield, $stageColNmHistory, $orgnid_nm, $group_id_nm);

    if ($pending_count[0] > 0) {
        $pcount = $pending_count[0];
    } else {
        $pcount = 0;
    }
    return $pcount;
}

function dir_cstmr_ordre($con,$sessionid){
    $maintable = "tbl_dc_order";
    $field = 'status';
    $field2 = 'stage';
    $url = "direct_customer/order/my_pending.php";
    $menuid = getMenuById($con, $url);
    $sub_prjvar = 'sub_prj_name';
    $created_by = 'created_by';
    $histrytable = "tbl_dc_order_hist";
    $typefield = '';
    $typevalue = '';
    $dtlstable = "tbl_dc_order_hist";
    $dtlsrefidcol = 'par_id';
    $dtlsapprovercol = 'created_by';
    $dtlsstatuscol = 'status';
    $tblid = 'id';
    $amntfield = '';
    $stageColNmHistory = 'stage';
    $orgnid_nm = 'orgn_name';
    $group_id_nm = 'group_id';

    $pending_count = gettotal_pendingcount($con, $maintable, $field, $field2, $menuid, $sub_prjvar, $created_by, $histrytable, $typefield, $typevalue, $histrytable, $dtlsrefidcol, $dtlsapprovercol, $dtlsstatuscol, $tblid, $amntfield, $stageColNmHistory, $orgnid_nm, $group_id_nm);

    if ($pending_count[0] > 0) {
        $pcount = $pending_count[0];
    } else {
        $pcount = 0;
    }
    return $pcount;
}

function bil_to_cstmr($con,$sessionid){
    $maintable = "tbl_dc_cast_billing";
    $field = 'status';
    $field2 = 'stage';
    $url = "direct_customer/customer_billing/my_pending.php";
    $menuid = getMenuById($con, $url);
    $sub_prjvar = 'sub_prj_name';
    $created_by = 'created_by';
    $histrytable = "tbl_dc_cast_billing_hist";
    $typefield = '';
    $typevalue = '';
    $dtlstable = "tbl_dc_cast_billing_hist";
    $dtlsrefidcol = 'par_id';
    $dtlsapprovercol = 'created_by';
    $dtlsstatuscol = 'status';
    $tblid = 'id';
    $amntfield = '';
    $stageColNmHistory = 'stage';
    $orgnid_nm = 'comp_name';
    $group_id_nm = 'group_id';

    $pending_count = gettotal_pendingcount($con, $maintable, $field, $field2, $menuid, $sub_prjvar, $created_by, $histrytable, $typefield, $typevalue, $histrytable, $dtlsrefidcol, $dtlsapprovercol, $dtlsstatuscol, $tblid, $amntfield, $stageColNmHistory, $orgnid_nm, $group_id_nm);

    if ($pending_count[0] > 0) {
        $pcount = $pending_count[0];
    } else {
        $pcount = 0;
    }
    return $pcount;
}

function dir_cstmr_crd_lmt($con,$sessionid){
    $maintable = "tbl_dc_crd_lmt";
    $field = 'status';
    $field2 = 'stage';
    $url = "direct_customer/credit_limit/my_pending.php";
    $menuid = getMenuById($con, $url);
    $sub_prjvar = 'sub_prj_name';
    $created_by = 'created_by';
    $histrytable = "tbl_dc_crd_lmt_hist";
    $typefield = '';
    $typevalue = '';
    $dtlstable = "tbl_dc_crd_lmt_hist";
    $dtlsrefidcol = 'par_id';
    $dtlsapprovercol = 'created_by';
    $dtlsstatuscol = 'status';
    $tblid = 'id';
    $amntfield = '';
    $stageColNmHistory = 'stage';
    $orgnid_nm = 'orgn_name';
    $group_id_nm = 'group_id';

    $pending_count = gettotal_pendingcount($con, $maintable, $field, $field2, $menuid, $sub_prjvar, $created_by, $histrytable, $typefield, $typevalue, $histrytable, $dtlsrefidcol, $dtlsapprovercol, $dtlsstatuscol, $tblid, $amntfield, $stageColNmHistory, $orgnid_nm, $group_id_nm);

    if ($pending_count[0] > 0) {
        $pcount = $pending_count[0];
    } else {
        $pcount = 0;
    }
    return $pcount;
}

function TotalDirectCustomerData($con,$sessionid){
    $customer_master = customer_master($con,$sessionid);
    $chnl_prtnr_mstr = chnl_prtnr_mstr($con,$sessionid);
    $dir_cstmr_ordre = dir_cstmr_ordre($con,$sessionid);
    $bil_to_cstmr = bil_to_cstmr($con,$sessionid);
    $dir_cstmr_crd_lmt = dir_cstmr_crd_lmt($con,$sessionid);

    $total_dir_cstmr_data = $customer_master + $chnl_prtnr_mstr + $dir_cstmr_ordre + $bil_to_cstmr + $dir_cstmr_crd_lmt;

    return $total_dir_cstmr_data;
}

//============Direct Customer End==============

//============PO AMENDMENT==============

function po_amendment($con,$sessionid){
    $menulink_url = 'amendment/po_amendment/po_amendment_approval.php';
    $menuid = getMenuById($con, $menulink_url);
    $main_id_name        = "id";
    $maintable           = 'po_amendment';
    $main_tbl_apvlstatus = 'apprv_status';
    $main_tbl_stage      = 'apprv_stage';
    $sub_prjvar          = 'sp_id';
    $created_by          = "created_by";
    $amntfield           = "total_sum_all";
    $histrytable         = "po_amendment_history";
    $history_fornid      = "amendment_id";
    $histry_apvlid       = "approve_by";
    $histry_act_status   = 'status';
    $stagenocol          = "apvl_stage";
    $typefield           = '';
    $typevalue           = '';
    $orgId               = 'org_id';
    $group_id_name       = 'group_id';

    $pending_count = gettotal_pendingcount(
        $con, $maintable, $main_tbl_apvlstatus, $main_tbl_stage,
        $menuid, $sub_prjvar, $created_by, $histrytable,
        $typefield, $typevalue, $histrytable, $history_fornid,
        $histry_apvlid, $histry_act_status, $main_id_name,
        $amntfield, $stagenocol, $orgId, $group_id_name
    );
      $pend_cunt = ($pending_count[0] > 0) ? $pending_count[0] : 0;
      return $pend_cunt;
}
function jo_amendment($con,$sessionid){
    $menulink_url = 'amendment/jo_amendment/jo_amendment_approval.php';
    $menuid = getMenuById($con, $menulink_url);
     $main_id_name        = "id";
    $maintable           = 'jo_amendment';
    $main_tbl_apvlstatus = 'apprv_status';
    $main_tbl_stage      = 'apprv_stage';
    $sub_prjvar          = 'sp_id';
    $created_by          = "created_by";
    $amntfield           = "total_sum_all";
    $histrytable         = "jo_amendment_history";
    $history_fornid      = "amendment_id";
    $histry_apvlid       = "approve_by";
    $histry_act_status   = 'status';
    $stagenocol          = "apvl_stage";
    $typefield           = '';
    $typevalue           = '';
    $orgId               = 'org_id';
    $group_id_name       = 'group_id';

    $pending_count = gettotal_pendingcount(
        $con, $maintable, $main_tbl_apvlstatus, $main_tbl_stage,
        $menuid, $sub_prjvar, $created_by, $histrytable,
        $typefield, $typevalue, $histrytable, $history_fornid,
        $histry_apvlid, $histry_act_status, $main_id_name,
        $amntfield, $stagenocol, $orgId, $group_id_name
    );
      $pend_cunt = ($pending_count[0] > 0) ? $pending_count[0] : 0;
      return $pend_cunt;
}
function amendment($con,$sessionid){
  $po_amendment = po_amendment($con,$sessionid);  
  $jo_amendment = jo_amendment($con,$sessionid);  
  $amd_total = $po_amendment+$jo_amendment;
  return $amd_total;
}


// ---------------added shiva credit mapping statement
function credit_mapping_statement($con, $sessionid){
    //---For show map button dynamicaly -----
    $qry = mysqli_query($con, "SELECT employees FROM fin_payment_access WHERE payment = 'Statement mapping' AND type = '0'");
    $resultqry = mysqli_fetch_object($qry);
    $initial_approver = $resultqry->employees;
    $str = str_replace(' ', '', $initial_approver);
    $array = explode(',', $str);
    $inAppID = array_map('trim', $array);
    $statement_credit_map = 0;
    if (in_array($sessionid, $inAppID)){
        $status_list_query = mysqli_query($con, "SELECT COUNT(CASE WHEN is_map = 0 THEN id END) AS pending_rows FROM bank_account_statement WHERE is_map = 0 AND txnType='C' AND txn_desc NOT LIKE '%SIELZ%' AND NOT EXISTS (SELECT 1 FROM ( SELECT dscrptn AS match_value FROM fin_banking_imports UNION SELECT reference AS match_value FROM fin_banking_imports ) f WHERE f.match_value IN (txn_desc, txn_id) )");
        $status_list_result = mysqli_fetch_object($status_list_query);
        $statement_credit_map = $status_list_result->pending_rows;
    }
    return $statement_credit_map;
   
}


function Statementmapping($con, $sessionid)
{
    $table             = 'fin_coll_stmt_map'; //main table name
    $field             = 'apv_status'; //main table status name
    $field2            = 'stage'; //main stage number name
    $menuid            =  getMenuById($con, "finance/bank_payment/statement_mapping/pending_statement.php"); //menu id
    $sub_prjvar        = 'subprj_id'; //sub project
    $crt_empid         = 'created_by'; //created by
    $historytable      = 'fin_coll_stmt_map_hstry'; //history table
    $typefield         = 'type';
    $typevalue         = '1';
    $dtlstable         = $historytable; // history table name
    $dtlsrefidcol      = 'parent_id'; // history table parent id
    $dtlsapprovercol   = 'approve_by'; //approver id column name
    $dtlsstatuscol     = 'hstry_status'; // status column name from history table
    $tblid             = 'id'; // primary key name of main table
    $amntfield         = 'txn_amt'; //amount column name in main table
    $stageColNmHistory = 'hstry_stage'; //history table stage column name
    $org               = 'org_id'; //organissation
    $group_id_name     = 'group_id'; //group id column name in history table

    $pending      = gettotal_pendingcount($con, $table, $field, $field2, $menuid, $sub_prjvar, $crt_empid, $historytable, $typefield, $typevalue, $dtlstable, $dtlsrefidcol, $dtlsapprovercol, $dtlsstatuscol, $tblid, $amntfield, $stageColNmHistory, $org, $group_id_name);
    $pendingcount = $pending[0];
    return $pendingcount;
}
//End------------------------------------