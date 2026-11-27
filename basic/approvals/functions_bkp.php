<?php 
  error_reporting(0);
  // Finance Section
  // Finance Payment Request by gayatri
  function splrPayReq($con,$sessionid) {
    $splrsql = mysqli_query($con, "SELECT x.*,y.empnm FROM `fin_all_pay_request` x, `fin_payaprv_emp_supplier` y WHERE x.`request_for`='Supplier' AND x.`amt_range_id`=y.`amtid` AND x.`nxt_aprvl_stage`=y.`stage` AND (x.`payreq_status`='1' OR x.`payreq_status`='2' )AND y.`empnm`='$sessionid'");
    $splrpayreqs = mysqli_num_rows($splrsql);

    return $splrpayreqs;
  }
  function splrholdReq($con,$sessionid) {
    $splrsql = mysqli_query($con, "SELECT x.*,y.empnm FROM `fin_all_pay_request` x, `fin_payaprv_emp_supplier` y WHERE x.`request_for`='Supplier' AND x.`amt_range_id`=y.`amtid` AND x.`nxt_aprvl_stage`=y.`stage` AND (x.`payreq_status`='4' OR x.`payreq_status`='5')AND y.`empnm`='$sessionid'");
    $splrholdreqs = mysqli_num_rows($splrsql);

    return $splrholdreqs;
  }
  function vndrPayReq($con,$sessionid) {
    $vndrsql = mysqli_query($con, "SELECT x.*,y.empnm FROM `fin_all_pay_request` x, `fin_payaprv_emp_vendor` y WHERE x.`request_for`='Vendor' AND x.`amt_range_id`=y.`amtid` AND x.`nxt_aprvl_stage`=y.`stage`  AND (x.`payreq_status`='1' OR x.`payreq_status`='2') AND y.`empnm`='$sessionid'");
    $vndrpayreqs = mysqli_num_rows($vndrsql);

    return $vndrpayreqs;
  }
  function vndrholdReq($con,$sessionid) {
    $vndrsql = mysqli_query($con, "SELECT x.*,y.empnm FROM `fin_all_pay_request` x, `fin_payaprv_emp_vendor` y WHERE x.`request_for`='Vendor' AND x.`amt_range_id`=y.`amtid` AND x.`nxt_aprvl_stage`=y.`stage` AND (x.`payreq_status`='4' OR x.`payreq_status`='5') AND y.`empnm`='$sessionid'");
    $vndrpayreqs = mysqli_num_rows($vndrsql);

    return $vndrpayreqs;
  }
  function trnsPayReq($con,$sessionid) {
    $trnsql = mysqli_query($con, "SELECT x.*,y.empnm FROM `fin_all_pay_request` x, `fin_payaprv_emp_transporter` y WHERE x.`request_for`='Transporter' AND x.`amt_range_id`=y.`amtid` AND x.`nxt_aprvl_stage`=y.`stage` AND x.`payreq_status`!='6' AND y.`empnm`='$sessionid'");
    $trnspayreqs = mysqli_num_rows($trnsql);

    return $trnspayreqs;
  }

  function trnsholdReq($con,$sessionid) {
    $trnsql = mysqli_query($con, "SELECT x.*,y.empnm FROM `fin_all_pay_request` x, `fin_payaprv_emp_transporter` y WHERE x.`request_for`='Transporter' AND x.`amt_range_id`=y.`amtid` AND x.`nxt_aprvl_stage`=y.`stage` AND (x.`payreq_status`='4' OR x.`payreq_status`='5') AND y.`empnm`='$sessionid'");
    $trnspayreqs = mysqli_num_rows($trnsql);

    return $trnspayreqs;
  }

  function gstPayReq($con,$sessionid) {
    $gstsql = mysqli_query($con, "SELECT x.*,y.empnm FROM `fin_all_pay_request` x, `fin_payaprv_emp_gst` y WHERE x.`request_for`='GST' AND x.`amt_range_id`=y.`amtid` AND x.`nxt_aprvl_stage`=y.`stage` AND x.`payreq_status`!='6' AND y.`empnm`='$sessionid'");
    $gstpayreqs = mysqli_num_rows($gstsql);

    return $gstpayreqs;
  }

  function gstholdReq($con,$sessionid) {
    $gstsql = mysqli_query($con, "SELECT x.*,y.empnm FROM `fin_all_pay_request` x, `fin_payaprv_emp_gst` y WHERE x.`request_for`='GST' AND x.`amt_range_id`=y.`amtid` AND x.`nxt_aprvl_stage`=y.`stage` AND (x.`payreq_status`='4' OR x.`payreq_status`='5') AND y.`empnm`='$sessionid'");
    $gstpayreqs = mysqli_num_rows($gstsql);

    return $gstpayreqs;
  }

  function wdPayReq($con,$sessionid) {
    $wdsql = mysqli_query($con, "SELECT x.*,y.empnm FROM `fin_all_pay_request` x, `fin_payaprv_emp_withdraw` y WHERE x.`request_for`='Withdraw' AND x.`amt_range_id`=y.`amtid` AND x.`nxt_aprvl_stage`=y.`stage` AND x.`payreq_status`!='6' AND y.`empnm`='$sessionid'");
    $wdpayreqs = mysqli_num_rows($wdsql);

    return $wdpayreqs;
  }

  function wdholdReq($con,$sessionid) {
    $wdsql = mysqli_query($con, "SELECT x.*,y.empnm FROM `fin_all_pay_request` x, `fin_payaprv_emp_withdraw` y WHERE x.`request_for`='Withdraw' AND x.`amt_range_id`=y.`amtid` AND x.`nxt_aprvl_stage`=y.`stage` AND (x.`payreq_status`='4' OR x.`payreq_status`='5') AND y.`empnm`='$sessionid'");
    $wdpayreqs = mysqli_num_rows($wdsql);

    return $wdpayreqs;
  }

  function cltnPayReq($con,$sessionid) {
    $cltnsql = mysqli_query($con, "SELECT x.*,y.empnm FROM `fin_all_pay_request` x, `fin_payaprv_emp_collection` y WHERE x.`request_for`='Collection' AND x.`amt_range_id`=y.`amtid` AND x.`nxt_aprvl_stage`=y.`stage` AND x.`payreq_status`!='6' AND y.`empnm`='$sessionid'");
    $cltnpayreqs = mysqli_num_rows($cltnsql);

    return $cltnpayreqs;
  }

  function cltnholdReq($con,$sessionid) {
    $cltnsql = mysqli_query($con, "SELECT x.*,y.empnm FROM `fin_all_pay_request` x, `fin_payaprv_emp_collection` y WHERE x.`request_for`='Collection' AND x.`amt_range_id`=y.`amtid` AND x.`nxt_aprvl_stage`=y.`stage` AND (x.`payreq_status`='4' OR x.`payreq_status`='5') AND y.`empnm`='$sessionid'");
    $cltnpayreqs = mysqli_num_rows($cltnsql);

    return $cltnpayreqs;
  }

  function rentPayReq($con,$sessionid) {
    $rentsql = mysqli_query($con, "SELECT x.*,y.empnm FROM `fin_all_pay_request` x, `fin_payaprv_emp_rent` y WHERE x.`request_for`='Rent' AND x.`amt_range_id`=y.`amtid` AND x.`nxt_aprvl_stage`=y.`stage` AND x.`payreq_status`!='6' AND y.`empnm`='$sessionid'");
    $rentpayreqs = mysqli_num_rows($rentsql);

    return $rentpayreqs;
  }
  function rentholdReq($con,$sessionid) {
    $rentsql = mysqli_query($con, "SELECT x.*,y.empnm FROM `fin_all_pay_request` x, `fin_payaprv_emp_rent` y WHERE x.`request_for`='Rent' AND x.`amt_range_id`=y.`amtid` AND x.`nxt_aprvl_stage`=y.`stage` AND (x.`payreq_status`='4' OR x.`payreq_status`='5') AND y.`empnm`='$sessionid'");
    $rentpayreqs = mysqli_num_rows($rentsql);

    return $rentpayreqs;
  }

  function othrPayReq($con,$sessionid) {
    $paystat = "(x.`payreq_status`!='4' AND x.`payreq_status`!='5' AND x.`payreq_status`!='6')";
    $othrsql = mysqli_query($con, "SELECT x.*,y.empnm FROM `fin_all_pay_request` x, `fin_payaprv_emp_others` y WHERE x.`request_for`='Others' AND x.`amt_range_id`=y.`amtid` AND x.`nxt_aprvl_stage`=y.`stage` AND x.`payreq_status`!='6' AND y.`empnm`='$sessionid'");
    $othrpayreqs = mysqli_num_rows($othrsql);

    return $othrpayreqs;
  }

  function othrholdReq($con,$sessionid) {
    $othrsql = mysqli_query($con, "SELECT x.*,y.empnm FROM `fin_all_pay_request` x, `fin_payaprv_emp_others` y WHERE x.`request_for`='Others' AND x.`amt_range_id`=y.`amtid` AND x.`nxt_aprvl_stage`=y.`stage` AND (x.`payreq_status`='4' OR x.`payreq_status`='5') AND y.`empnm`='$sessionid'");
    $othrpayreqs = mysqli_num_rows($othrsql);

    return $othrpayreqs;
  }
  // Finance Payment Request by gayatri end
  function cheque_req_pending($con,$sessionid) {
    $result = mysqli_query($con,"SELECT x.dept_head,x.emp_id, y.* FROM `mstr_emp_type` x, `chq_rqentry` y WHERE x.emp_id = y.enteredby AND `aprvl_status`='0' AND  x.`dept_head`='$sessionid'");
    $count = mysqli_num_rows($result);
    if ($count>0) {
    $first_apv_id = $sessionid;
    }
    $secnd_apv_id = array('1');
    $third_apv_id = array('43');
    $sid=$sessionid;
    if($sid==$first_apv_id)
    {
      $qry = mysqli_query($con,"SELECT x.dept_head,x.emp_id, y.* FROM `mstr_emp_type` x, `chq_rqentry` y WHERE x.emp_id = y.enteredby AND `aprvl_status`='0' AND  x.`dept_head`='$first_apv_id'");
    $result = mysqli_num_rows($qry);
    return $result;
    }
    else if(in_array($sid, $secnd_apv_id))
    {
      $qry = mysqli_query($con,"SELECT x.dept_head,x.emp_id, y.* FROM `mstr_emp_type` x, `chq_rqentry` y WHERE x.emp_id = y.enteredby AND `aprvl_status`='1'");
      $result = mysqli_num_rows($qry);
      return $result;
    }
    else if(in_array($sid, $third_apv_id))
    {
      $qry = mysqli_query($con,"SELECT x.dept_head,x.emp_id, y.* FROM `mstr_emp_type` x, `chq_rqentry` y WHERE x.emp_id = y.enteredby AND `aprvl_status`='2'");
      $result = mysqli_num_rows($qry);
      return $result;
    }
    else
    {
      return 0;
    }
    $fetch=mysqli_fetch_object($result);
    return $fetch->chqreq;
  }

  function work_cap_pending($con,$sessionid) {
    $first_apv_id = array('43');
    $secnd_apv_id = array('8');
    $sid=$sessionid;
    if(in_array($sid, $first_apv_id))
    {
      $result = mysqli_query($con,"SELECT COUNT(*) AS wcp FROM `fin_work_capital` WHERE `firstg_apv`='0' AND `scndstg_apv`='0' AND `status`='1' ORDER BY `id` DESC");
    }
    if(in_array($sid, $secnd_apv_id))
    {
      $result = mysqli_query($con,"SELECT COUNT(*) AS wcp FROM `fin_work_capital` WHERE `firstg_apv`='1' AND `scndstg_apv`='0' AND `status`='1' ORDER BY `id` DESC");
    }
    // else
    // {
    //   return 0;
    // }
    $fetch=mysqli_fetch_object($result);
    return $fetch->wcp;
  }

  

  // payment Request requedst by gayatri
  function totalPayReq($con,$sessionid) {
    $splreqs = splrPayReq($con,$sessionid);
    $vndreqs = vndrPayReq($con,$sessionid);
    $trnsreqs = trnsPayReq($con,$sessionid);
    $gstreqs = gstPayReq($con,$sessionid);
    $wdreqs = wdPayReq($con,$sessionid);
    $cltnreqs = cltnPayReq($con,$sessionid);
    $rentreqs = rentPayReq($con,$sessionid);
    $othrreqs = othrPayReq($con,$sessionid);

    $totalpayreqs = $splreqs + $vndreqs + $trnsreqs + $gstreqs + $wdreqs + $cltnreqs + $rentreqs + $othrreqs;

    return $totalpayreqs;
  }
  // payment hold requedst by gayatri
  function totalholdReq($con,$sessionid) {
    $splreqs = splrholdReq($con,$sessionid);
    $vndreqs = vndrholdReq($con,$sessionid);
    $trnsreqs = trnsholdReq($con,$sessionid);
    $gstreqs = gstholdReq($con,$sessionid);
    $wdreqs = wdholdReq($con,$sessionid);
    $cltnreqs = cltnholdReq($con,$sessionid);
    $rentreqs = rentholdReq($con,$sessionid);
    $othrreqs = othrholdReq($con,$sessionid);

    $totalholdreqs = $splreqs + $vndreqs + $trnsreqs + $gstreqs + $wdreqs + $cltnreqs + $rentreqs + $othrreqs;

    return $totalholdreqs;
  }
  
  # Term Loan Added by Amit on 25/05/2022
  function pendingTermLoan($con,$sessionid)
  {
    $first_apv_id = array('43');
    //$secnd_apv_id = array('8');
    $sid = $sessionid;

    if(in_array($sid, $first_apv_id)){
      $result = mysqli_query($con,"SELECT COUNT(*) AS totalpending FROM `fin_loan_master` WHERE `approvalstatus`='0' AND `status`='1' ORDER BY `id` DESC");
    }
    else{
      return 0;
    }
    $fetch = mysqli_fetch_object($result);
    return $fetch->totalpending;
  }
  // End of Finance Payment Request

  //start by banita
    function limit_sanc_pending($con,$sessionid) {
      $first_apv_id = array('43');
      $secnd_apv_id = array('13');
      $sid=$sessionid;
      if(in_array($sid, $first_apv_id))
      {
        $result = mysqli_query($con,"SELECT COUNT(*) AS wcp FROM `fin_loan_sanction` WHERE `firstg_apv`='0' AND `scndstg_apv`='0' AND `status`='1' ORDER BY `id` DESC");
      }
      else if(in_array($sid, $secnd_apv_id))
      {
        $result = mysqli_query($con,"SELECT COUNT(*) AS wcp FROM `fin_loan_sanction` WHERE `firstg_apv`='1' AND `scndstg_apv`='0' AND `status`='1' ORDER BY `id` DESC");
      }
      else
      {
        return 0;
      }
      $fetch=mysqli_fetch_object($result);
      return $fetch->wcp;
    }
  //end

  // Finance Cheque Processing
  function chqRqstPendings($con,$adtn) {
    $erpidsession = $_SESSION['ERP_SESS_ID'];
    $adtn=''; 
    $getdtls = mysqli_query($con, "SELECT deparment_hed FROM `chq_rqentry` WHERE `status`='1' ");
    while($ftch_depthed = mysqli_fetch_object($getdtls)){

      $dept_headapvl = $ftch_depthed->deparment_hed; 
      ///// Department Head Approval --1st stage approval
      if ($erpidsession == $dept_headapvl) { 
        $adtn=" AND x.`aprvl_status`= '0' AND x.`deparment_hed`='$erpidsession'";
      }
    }
    ///// Department Head Approval --1st stage approval

    $finempid = array("1"); // kk sir = 216 --2nd stage approval
    $finhdid = array("43"); //43=samarendra sangram sir -- 3rd stage approval
    if (in_array($_SESSION['ERP_SESS_ID'], $finempid)) {
      $adtn=" AND x.`aprvl_status`= '1' ";
    }
    if (in_array($_SESSION['ERP_SESS_ID'], $finhdid)) {
      $adtn=" AND x.`aprvl_status`= '2' ";
    }
    $result = mysqli_query($con,"SELECT x.*,y.`fullname` FROM `chq_rqentry` x LEFT JOIN `mstr_emp` y ON y.`id`= x.`enteredby` WHERE x.`holdstatus`='0' ".$adtn." ORDER BY x.`id` DESC ");
   
    if($adtn!='') {
      $total_results = mysqli_num_rows($result);
    } else {
      $total_results = 0;
    } 
    return $total_results;
  }

  function chqRqstHolds($con,$adtn) {
    $sessid = $_SESSION['ERP_SESS_ID'];
    $rslt = mysqli_query($con,"SELECT x.*,y.`fullname` FROM `chq_rqentry` x,`mstr_emp` y WHERE x.`enteredby`=y.`id` AND x.`holdstatus`='1' AND ($sessid = 327 || $sessid = 328 || $sessid = 18 || $sessid = 281 || $sessid = 74 || $sessid = 13 || $sessid = 8 || $sessid = 216) ".$adtn." ORDER BY x.`id` DESC");
    $ttl_results = mysqli_num_rows($rslt);
    return $ttl_results;
  }

  function totalChqRqst($con,$adtn) {
      $chqpndg = chqRqstPendings($con,$adtn);
    $chqhold = chqRqstHolds($con,$adtn);

    $totalchqrqst = $chqpndg;

    return $chqpndg;
  }

  // function chqEntLive($con) {
  //   $result = mysqli_query($con,"SELECT x.*,y.`chquniqnm`,z.`bnkname`,a.`dept_name`, b.`fullname` FROM `chqissueentry` x,`chq_rqentry` y,`fin_bank` z,`hr_department` a,`mstr_emp` b   WHERE x.`reqno`=y.`id` and x.`issuebank`=z.`id` and x.`dprtmnt`=a.`id` and x.`status`='1' and x.`created_by`=b.`id` and x.`approvestatus`='0'  order by x.`id` desc");
  //   $counts = mysqli_num_rows($result);

  //   return $counts;
  // }

  function chqEntRchk($con,$sessionid) {
    $result = mysqli_query($con,"SELECT * FROM `chqissueentry` WHERE status='1' AND  approvestatus= '5' and created_by = '$sessionid' ");
    $total_cnt = mysqli_num_rows($result);

    return $total_cnt;
  }

  function chqEntMyAcptChq($con,$sessionid) {
    $pdate = date('Y-m-d');
    $adtn="";
    $allpendid = array("43");
    $finhdid = array("43","87","20");    // Financial Dept Approval IDs
    // Sambit = 328  Aurobinda sir=13  Jems sir=8 43=samarendra sangram sir Lalit Kumar Barik = 216
    if (in_array($_SESSION['ERP_SESS_ID'], $finhdid)) {
      $adtn=1;
    }
    if (in_array($_SESSION['ERP_SESS_ID'], $allpendid)) {
      $result = mysqli_query($con,"SELECT x.*,y.`chquniqnm`,z.`bankname`,a.`dept_name`, b.`fullname`, c.`no_ofchq` FROM `chqissueentry` x,`chq_rqentry` y,`fin_bankname` z,`hr_department` a,`mstr_emp` b,`chq_bkno_list` c WHERE x.`reqno`=y.`id` and x.`issuebank`=z.`id` and x.`dprtmnt`=a.`id` and x.`status`='1' and x.`created_by`=b.`id` and x.`chqno`=c.`id` and x.`approvestatus` IN ('0', '6', '7') order by x.`id` DESC ");
      $total_results = mysqli_num_rows($result);
    }
    else{
      $result = mysqli_query($con,"SELECT x.*,y.`chquniqnm`,z.`bankname`,a.`dept_name`, b.`fullname`, c.`no_ofchq` FROM `chqissueentry` x,`chq_rqentry` y,`fin_bankname` z,`hr_department` a,`mstr_emp` b,`chq_bkno_list` c WHERE x.`reqno`=y.`id` and x.`issuebank`=z.`id` and x.`dprtmnt`=a.`id` and x.`status`='1' and x.`created_by`=b.`id` and x.`chqno`=c.`id` and x.`created_by`='$sessionid' and x.`approvestatus` IN ('0', '6', '7') order by x.`id` desc");
      $total_results = mysqli_num_rows($result);
    }
    return $total_results;
  }

  function totalChqEntry($con,$sessionid) {
    // $chqelive = chqEntLive($con);
    $chqerchk = chqEntRchk($con,$sessionid);
    $chqemacq = chqEntMyAcptChq($con,$sessionid);

    $totalchqentry = $chqerchk + $chqemacq;

    return $totalchqentry;
  }

  function chqAsgnPdng($con,$pndngassign_status) {
    $pndngassign_status='';
      $assignassign_status="";
      $recheckid="";
      $fstadm_apvlstg = array("52");
      $get_purchs_hdid= mysqli_query($con, "SELECT ref_id, emp_name FROM `hr_employee_service_register` WHERE `department_id`='10' AND `hierarchy_level`='1' ");
      while($ftch_purchs_hdid = mysqli_fetch_object($get_purchs_hdid)){
        if($ftch_purchs_hdid->ref_id=='0'){
          $get_prhedempid= mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`='$ftch_purchs_hdid->emp_name' AND status='1' ");
          $ftch_prhedempid = mysqli_fetch_object($get_prhedempid);
          $purchase_hedid = $ftch_prhedempid->id;

        }else{
          $get_prhed_msempid= mysqli_query($con, "SELECT * FROM `mstr_emp_type` WHERE `emp_id`='$ftch_purchs_hdid->ref_id' AND status='1' ");
          $ftch_prhed_msempid = mysqli_fetch_object($get_prhedempid);
           $purchase_hedid = $ftch_prhed_msempid->emp_id;
        }
      } 

      if (in_array($_SESSION['ERP_SESS_ID'], $fstadm_apvlstg)) {
        $pndngassign_status="0";
        $assignassign_status="AND (x.assign_status='1')";
        $recheckid="4";
      }
      else if ($_SESSION['ERP_SESS_ID']==$purchase_hedid) {
        $pndngassign_status="1";
        $assignassign_status="AND x.assign_status='2'";
      }           
    $result = mysqli_query($con,"SELECT COUNT(id) as total_pending FROM `chqissueentry` WHERE `status`='1' AND `prps_rl_nm`='1' AND `approvestatus`='1' AND `recvdstatus`='2' AND `assign_status`='$pndngassign_status' order by `id` DESC ");
    $totalcnts = mysqli_fetch_object($result);
    return $totalcnts->total_pending;
  }

  function chqAsgnRchk($con,$recheckid) {
    $result = mysqli_query($con,"SELECT y.`chquniqnm`,x.*,z.`bnkname`,a.`dept_name`, b.`fullname` FROM `chqissueentry` x,`chq_rqentry` y,`fin_bank` z,`hr_department` a,`mstr_emp` b   WHERE x.`reqno`=y.`id` AND x.`issuebank`=z.`id` AND x.`dprtmnt`=a.`id` AND x.`status`='1' AND x.`created_by`=b.`id` AND x.`prps_rl_nm`='1' AND x.`approvestatus`='0' AND x.`recvdstatus`='2' AND x.`assign_status`='$recheckid' order by x.`id` desc");
    $totalcnts = mysqli_num_rows($result);

    return $totalcnts;
  }

  function totalChqAsgn($con,$pndngassign_status,$recheckid) {
    $pngnchq = chqAsgnPdng($con,$pndngassign_status);
    $rchks = chqAsgnRchk($con,$recheckid);

    $ttlchqasgn = $pngnchq + $rchks;

    return $ttlchqasgn;
  }

  function totalChqbook($con,$sessionid) {
    $result = mysqli_query($con,"SELECT x.*,a.`bankname`,b.`fullname`,c.`organisation` as orgstn, d.accnum FROM `chq_bkentry` x, `fin_bankname` a,`mstr_emp` b ,prj_organisation c,`fin_bank` d WHERE x.`orgs`=c.`id` AND x.`status`='1' AND x.`createdby`=b.`id` AND x.`banknm`=a.`id` AND x.`bankacno`=d.`id` AND x.`apvl_status`='0' ORDER BY x.`id` DESC ");
    $totalchkbookcnts = mysqli_num_rows($result);
    return $totalchkbookcnts;
  }

  function totalRejChq($con,$sessionid) {
    $result = mysqli_query($con,"SELECT x.*,b.`fullname`,c.`organisation` as orgstn, a.`no_ofchq`, d.`chkbk_no`, y.`bankname`, z.accnum FROM `chq_rejectdtls` x,`mstr_emp` b ,`prj_organisation` c, `chq_bkno_list` a, `chq_bkentry` d, `fin_bankname` y,`fin_bank` z WHERE x.`orgnm`=c.`id` AND x.`status`='1' AND x.`createdby`=b.`id` AND x.`chq_no`=a.`id` AND x.`chqbk_no`=d.`id` AND x.`bankname`=y.`id` AND x.`bank_acno`=z.`id` AND x.`apvlstatus`='0' ORDER BY x.`id` DESC ");
    $totalrejchkbookcnts = mysqli_num_rows($result);
    return $totalrejchkbookcnts;
  }

  function totalChqProcessing($con,$adtn,$sessionid,$pndngassign_status,$recheckid) {
    $chqrst = chqRqstPendings($con,$sessionid);
    $chqentry = totalChqEntry($con,$sessionid);
    $chqasgn = totalChqAsgn($con,$pndngassign_status,$recheckid);
    if ($sessionid=="43") {
      $chqbook = totalChqbook($con,$sessionid);
      $rejchqbook = totalRejChq($con,$sessionid);
    }else{
      $chqbook = 0;
      $rejchqbook = 0;
    }
    $chqproc = $chqrst + $chqentry + $chqasgn + $chqbook + $rejchqbook;

    return $chqproc;
  }
  // End of Finance Cheque Processing

  // LC Processing Start
  function lcReqPend($con,$adttn) {
    $sesid = $_SESSION['ERP_SESS_ID'];
    $pndqr = mysqli_query($con,"SELECT x.* , y.`organisation`, z.`supplier_name`, a.`pname`, c.`fullname` FROM `fin_lcr` x,`prj_organisation` y,`prj_supplier` z ,`prj_project` a,`mstr_emp` c WHERE x.`org`=y.`id` and x.`status`='1' and x.`party`=z.`id` and x.`pr_id`=a.`id` and x.`enter_by`=c.`id` AND x.`hold_status`='0' AND ($sesid = 327 || $sesid = 328 || $sesid = 18 || $sesid = 281 || $sesid = 74 || $sesid = 13 || $sesid = 8 || $sesid = 216 || $sesid = 89 || $sesid = 395 || $sesid = 338) ".$adttn." ORDER BY x.`id` DESC");

    $ttl_lcreqpnd = mysqli_num_rows($pndqr);

    return $ttl_lcreqpnd;
  }

  function lcReqHold($con,$sessionid,$myhold) {
    $holdqr = mysqli_query($con,"SELECT x.*,y.`organisation`,z.`supplier_name`,a.`pname`,c.`fullname` from fin_lcr x ,`prj_organisation` y,`prj_supplier` z ,`prj_project` a,`mstr_emp` c , fin_lcr_req_aprv d where x.`org`=y.`id` and x.`status`='1' and x.`party`=z.`id` AND x.`pr_id`=a.`id` AND x.`enter_by`=c.`id` and x.`hold_status`='1' and d.`holdonstatus`='1' and d.`lc_rq_id` = x.`id` and d.`aprvr_id`='$sessionid' ".$myhold." ORDER BY x.`id` DESC");

    $ttl_lcreqhold = mysqli_num_rows($holdqr);

    return $ttl_lcreqhold;
  }

  function lcReqRchk($con,$sessionid) {
    $rchkqr = mysqli_query($con,"SELECT x.*,y.`organisation`,z.`supplier_name`,a.`pname`,c.`fullname` FROM `fin_lcr` x,`prj_organisation` y,`prj_supplier` z ,`prj_project` a,`mstr_emp` c WHERE x.`org`=y.`id` and x.`status`='1' and x.`party`=z.`id` and x.`pr_id`=a.`id` and x.`enter_by`=c.`id` and x.`created_by`='$sessionid' and x.`recheck_status`='1'  ORDER BY x.`id` DESC");
                
    $ttl_lcreqrchk = mysqli_num_rows($rchkqr);

    return $ttl_lcreqrchk;
  }

  function totalLcReq($con,$adttn,$sessionid,$myhold) {
    $lcpndreq = lcReqPend($con,$adttn);
    $lcholdreq = lcReqHold($con,$sessionid,$myhold);
    $lcrchkreq = lcReqRchk($con,$sessionid);

    $lcrqsts = $lcpndreq + $lcholdreq + $lcrchkreq;

    return $lcrqsts;
  }

  function lcEntryLive($con) {
    $lceliveqr = mysqli_query($con,"SELECT x.*, b.`bnkname`, b.`accnum`,  y.`organisation`, z.`supplier_name`, a.`lcrno`, c.`fullname` FROM `fin_lce` x,`fin_lcr` a,`prj_supplier` z,`prj_organisation` y,`fin_bank` b,`mstr_emp` c  WHERE x.`lcrreqnum`=a.`id` and x.`partyid`=z.`id` and x.`orgid`=y.`id` and x.`accnoid`=b.`id` and x.`created_by`= c.`id` and x.`status`='1' AND x.`aprv_status`='0' ORDER BY x.`id` DESC");
    $ttl_lcentlv = mysqli_num_rows($lceliveqr); 

    return $ttl_lcentlv;
  }

  function totalLcProcessing($con,$adttn,$sessionid,$myhold) {
    $lcreqs = totalLcReq($con,$adttn,$sessionid,$myhold);
    $lcents = lcEntryLive($con);

    $lcproc = $lcreqs + $lcents;

    return $lcproc;
  }

  function finRequests($con,$sessionid,$adtn,$pndngassign_status,$recheckid,$adttn,$myhold) {
    $payreqs = totalPayReq($con,$sessionid);
    $paymentholdreqs = totalholdReq($con,$sessionid);
    $chqprocs = totalChqProcessing($con,$adtn,$sessionid,$pndngassign_status,$recheckid);
    $lcprocs = totalLcProcessing($con,$adttn,$sessionid,$myhold);
    $work_cap_pending = work_cap_pending($con,$sessionid);
    $totalAdjPend = totalAdjPend($con,$sessionid);
    $pnd_dn_cnt = pnd_dn_cnt($con,$sessionid);
    $pnd_cn_cnt = pnd_cn_cnt($con,$sessionid);
    $totalsecurity = totalsecurity($con,$sessionid);//Added by gayatri
    $termloan_pending = pendingTermLoan($con,$sessionid); //Added by Amit
    $limit_sanc_pending = limit_sanc_pending($con,$sessionid); //Added by banita
   // $cheque_req_pending = cheque_req_pending($con,$sessionid);
    $allfinaprvls = $payreqs + $chqprocs + $lcprocs+$work_cap_pending+$totalAdjPend+$pnd_dn_cnt+$pnd_cn_cnt+$termloan_pending+$limit_sanc_pending + $totalsecurity +$paymentholdreqs;

    return $allfinaprvls;

  }

  function totalAdjPend($con,$sessionid){
      $sid=$sessionid;
      $empId = array('74');
      if(in_array($sid, $empId)){
          $expqry = mysqli_query($con,"SELECT COUNT(id) AS cnt FROM adjustment_entry WHERE status=0");
      }     
      $fetch=mysqli_fetch_object($expqry);
      $cnt=$fetch->cnt;
      return $cnt;
  }

  function pnd_dn_cnt($con,$sessionid){
      $sid=$sessionid;
      $empId = array('43');
      $empId1 = array('13');
      if(in_array($sid, $empId)){
          $expqry = mysqli_query($con,"SELECT COUNT(id) AS cnt FROM debit_notes WHERE status=-1");
      }
      else if(in_array($sid, $empId1)){
          $expqry = mysqli_query($con,"SELECT COUNT(id) AS cnt FROM debit_notes WHERE status=2");
      }        
      $fetch=mysqli_fetch_object($expqry);
      $cnt=$fetch->cnt;
      return $cnt;
  }

  function pnd_cn_cnt($con,$sessionid){
      $sid=$sessionid;
      $empId = array('43');
      $empId1 = array('13');
      if(in_array($sid, $empId)){
          $expqry = mysqli_query($con,"SELECT COUNT(id) AS cnt FROM credit_notes WHERE status=-1");
      }
      else if(in_array($sid, $empId1)){
          $expqry = mysqli_query($con,"SELECT COUNT(id) AS cnt FROM credit_notes WHERE status=2");
      }        
      $fetch=mysqli_fetch_object($expqry);
      $cnt=$fetch->cnt;
      return $cnt;
  }

  // End of Finance Section
  //===========rent module============================
  function rentRequests($con,$sessionid) {
    $rentreqs = totalrentReq($con,$sessionid);
    $rentdetails = totalrentdetails($con,$sessionid);
    $allrentaprvls = $rentreqs + $rentdetails;
    return $allrentaprvls;
  }
  function totalrentReq($con,$sessionid) {
    $prsn_id = $_SESSION['ERP_SESS_ID'];
     $fetch = mysqli_query($con,"SELECT x.*,y.`pname`,z.`spname`,a.`fullname` FROM `rent_approval` x,`prj_project` y,`prj_subproject` z,`mstr_emp` a,`mstr_rate_rqst_stg_aaprvl` b,`mstr_rate_rqst_type` c WHERE x.`prj_id` = y.`id` AND x.`prj_type`=c.`id` AND x.`req_no_rt_by`=a.`id`  AND x.`sub_prj_id`=z.`id` AND x.`status`='1' AND b.`stage_nm`= x.`next_stage` AND b.`apprvl_emp_id`='$prsn_id' AND b.`unique_id`=c.`unique_id` AND x.`cncl_flag` = '0' ORDER BY x.`id` DESC");
    $othrrentreqs = mysqli_num_rows($fetch);
    return $othrrentreqs;
  }
  function totalrentdetails($con,$sessionid) {
    $query = mysqli_query($con,"SELECT x.*,y.`companynm`,z.`organisation`,a.`pname`,b.`spname`,c.`fullname` FROM `rent_entry_details_refernce` x,`prj_creditor` y,`prj_organisation` z,`prj_project` a,`prj_subproject` b,`mstr_emp` c WHERE x.`owner_id`=y.`id` AND x.`sp_id`=b.`id` AND x.`org_id`=z.`id` AND x.`prj_id`=a.`id` AND x.`created_by`=c.`id` AND x.`status`='1' AND `ent_status`='0' ");
    $othrrentdeta = mysqli_num_rows($query);
    return $othrrentdeta;
  }
  //end of rent module=============================

//=================expense module===============
    function pnd_expbill_cnt($con,$sessionid){
        $sid=$sessionid;
        $empId = array('72','74','287');
        $empId1 = array('18');
        if(in_array($sid, $empId)){
            $expqry = mysqli_query($con,"SELECT COUNT(id) AS cnt FROM exp_suplr_bill_entry WHERE status='0'");
        }
        else if(in_array($sid, $empId1)){
            $expqry = mysqli_query($con,"SELECT COUNT(id) AS cnt FROM exp_suplr_bill_entry WHERE status='2'");
        }        
        $fetch=mysqli_fetch_object($expqry);
        $cnt=$fetch->cnt;
        return $cnt;
    }
    function cntTotPenExp($con,$sessionid){
        $cntPenExp = cntPendExp($con,$sessionid)+cntPenExPmt($con,$sessionid)+cntHoldExPmt($con,$sessionid)+pnd_expbill_cnt($con,$sessionid);
        return $cntPenExp;
    }
    function cntTotPenExpPmt($con,$sessionid){
        $cntPenExppmt = cntPenExPmt($con,$sessionid)+cntHoldExPmt($con,$sessionid);
        return $cntPenExppmt;
    }
    //journal
    function cntPendExp($con,$sessionid) {
        $cmm_emp = array('287','548');//287:pabitraks, 548:dasarathi pradhan
        $cmm_hd = array('72');//72:srimanta, 
        $fin_emp = array('541','528');//541: manoj ojha, 528:snigdha(9583292083)
        $fin_hd = array('18');//18:sisirkumar
        $sid=$sessionid;

        //proj_cord 
        $prjcordres = mysqli_query($con,"SELECT DISTINCT(a.empprjcord) AS prj_co FROM exp_journal_entry a LEFT JOIN exp_journal_approval b ON a.id=b.journal_id WHERE a.apprvl_stg='1' AND a.finl_aprvl='0' AND a.status='1' AND b.pro_co_status='0' AND a.empprjcord=$sid");
        $prjcordrec=mysqli_fetch_object($prjcordres);
        $prj_co=$prjcordrec->prj_co;

        //Dept head
        $depthdres = mysqli_query($con,"SELECT DISTINCT(a.empdepthd) AS dept_head FROM exp_journal_entry a LEFT JOIN exp_journal_approval b ON a.id=b.journal_id WHERE a.apprvl_stg='2' AND a.finl_aprvl='0' AND a.status='1' AND b.pro_co_status='1' AND b.depthd_status='0' AND a.empdepthd=$sid");
        $dephdrec=mysqli_fetch_object($depthdres);
        $dept_head=$dephdrec->dept_head;

        //$prjcordres = mysqli_query($con,"SELECT DISTINCT(b.prj_co) AS prj_co FROM exp_journal_entry a LEFT JOIN mstr_emp_type b ON a.employee_name=b.emp_id WHERE a.apprvl_stg='1' AND a.finl_aprvl='0' AND a.status='1' AND b.prj_co=$sid");
        //$depthdres = mysqli_query($con,"SELECT DISTINCT(b.dept_head) AS dept_head FROM exp_journal_entry a LEFT JOIN mstr_emp_type b ON a.employee_name=b.emp_id WHERE a.apprvl_stg='2' AND a.finl_aprvl='0' AND a.status='1' AND b.dept_head=$sid");

        $cnt=0;
        if($sid==$prj_co){
            $expqry = mysqli_query($con,"SELECT COUNT(a.id) AS cnt FROM exp_journal_entry a LEFT JOIN exp_journal_approval b ON a.id=b.journal_id WHERE a.apprvl_stg='1' AND a.finl_aprvl='0' AND a.status='1' AND b.pro_co_status='0' AND a.empprjcord=$sid");
            $fetch=mysqli_fetch_object($expqry);
            $cnt+=$fetch->cnt;
            //echo"<br>prjco_count=".$cnt;
        }
        if($sid==$dept_head){
            $expqry = mysqli_query($con,"SELECT COUNT(a.id) AS cnt FROM exp_journal_entry a LEFT JOIN exp_journal_approval b ON a.id=b.journal_id WHERE a.apprvl_stg='2' AND a.finl_aprvl='0' AND a.status='1' AND b.pro_co_status='1' AND b.depthd_status='0' AND a.empdepthd=$sid");
            $fetch=mysqli_fetch_object($expqry);
            $cnt+=$fetch->cnt;
            //echo"<br>dephd_count=".$cnt;
        }
        if(in_array($sid, $cmm_emp)){
            $expqry = mysqli_query($con,"SELECT COUNT(id) AS cnt FROM `exp_journal_entry` WHERE `apprvl_stg`='3' AND `finl_aprvl`='0' AND `status`='1'");
            $fetch=mysqli_fetch_object($expqry);
            $cnt+=$fetch->cnt;
            //echo"<br>cmemp_count=".$cnt;
        }
        if(in_array($sid, $cmm_hd)){
            $expqry = mysqli_query($con,"SELECT COUNT(id) AS cnt FROM `exp_journal_entry` WHERE `apprvl_stg`='4' AND `finl_aprvl`='0' AND `status`='1'");
            $fetch=mysqli_fetch_object($expqry);
            $cnt+=$fetch->cnt;
            //echo"<br>cmhd_count=".$cnt;
        }
        if(in_array($sid, $fin_emp)){
            $expqry = mysqli_query($con,"SELECT COUNT(id) AS cnt FROM `exp_journal_entry` WHERE `apprvl_stg`='5' AND `finl_aprvl`='0' AND `status`='1'");
            $fetch=mysqli_fetch_object($expqry);
            $cnt=$fetch->cnt;
            //echo"<br>finemp_count=".$cnt;
        }
        if(in_array($sid, $fin_hd)){
            $expqry = mysqli_query($con,"SELECT COUNT(id) AS cnt FROM `exp_journal_entry` WHERE `apprvl_stg`='6' AND `finl_aprvl`='0' AND `status`='1'");
            $fetch=mysqli_fetch_object($expqry);
            $cnt+=$fetch->cnt;
            //echo"<br>finhd_count=".$cnt;
        }//else{ $cnt=0; }
        //exit();
        return $cnt;
    }

    //payment
    function cntPenExPmt($con,$sessionid) {
        // $cmm_emp = array('72','287','548','385');//72:srimanta, 287:pabitraks, 548:dasarathi pradhan, 385:manishs
        // $cmm_hd = array('18');//18:sisirkumar
        // $fin_emp = array('541');//281:bikashm, 541: manoj ojha
        // $fin_hd = array('13','43');//13:aurobindam, 43:samarendra
        $sid=$sessionid;
        $exppmtqry = mysqli_query($con, "SELECT COUNT(x.id) AS cnt FROM exp_payment_request x,exp_pyrq_payaprv_emp z WHERE x.is_approve_show!='3' AND x.is_approve_show!='4' AND x.is_approve_show!='5' AND x.is_approve_show!='6' AND z.pyrq_amtid=x.amt_range_id AND x.nxt_aprvl_stage=z.pyrq_stage AND z.pyrq_empnm=$sid");
        $fetch=mysqli_fetch_object($exppmtqry);
        $cnt=$fetch->cnt;
        return $cnt;
    }
    function cntHoldExPmt($con,$sessionid) {
        $sid=$sessionid;
        $exppmtqry = mysqli_query($con, "SELECT COUNT(x.id) AS cnt FROM exp_payment_request x,exp_pyrq_payaprv_emp z WHERE z.pyrq_amtid=x.amt_range_id AND x.nxt_aprvl_stage=z.pyrq_stage AND z.pyrq_empnm=$sid AND (x.is_approve_show='4' OR x.is_approve_show='5')");
        $fetch=mysqli_fetch_object($exppmtqry);
        $cnt=$fetch->cnt;
        return $cnt;
    }
//=================expense module===============
        

  // start collection section

  function bill_print($con,$bill_approve){

  $get_result = mysqli_query($con,"SELECT * FROM prj_billprint WHERE ".$bill_approve." ORDER BY `id` DESC");
  $get_billtotal = mysqli_num_rows($get_result);
  return $get_billtotal;
  }
  function cmc_bill_print($con,$bill_approve){
  $get_cmcresult = mysqli_query($con,"SELECT * FROM coll_cmc_billprint WHERE ".$bill_approve." ORDER BY `id` DESC");
  $get_cmcbilltotal = mysqli_num_rows($get_cmcresult);
  return $get_cmcbilltotal;
  }
  function collected_coll($con,$bill_approve_ded){
   $get_coll = mysqli_query($con,"SELECT x.*,y.dated,y.bill_type,y.client_name,z.amount AS d_amt,x.amount FROM coll_collection_deduction x,prj_billprint y,coll_collection c,coll_cllt_deduction z WHERE x.bill_id=y.id AND x.deduct_id = z.id AND z.unique_id=c.unique_id AND c.bill_id=y.id AND ".$bill_approve_ded."");
   $get_colltotal = mysqli_num_rows($get_coll);
   return $get_colltotal;
  } 

   function cmc_collected_coll($con,$bill_approve_ded){

    $get_cmccoll = mysqli_query($con,"SELECT x.*,y.dated,y.bill_type,y.client_name,z.amount AS d_amt,x.amount FROM cmc_coll_collection_deduction x,coll_cmc_billprint y,cmc_coll_collection c,cmc_coll_cllt_deduction z WHERE x.bill_id=y.id AND x.deduct_id = z.id AND z.unique_id=c.unique_id AND c.bill_id=y.id AND ".$bill_approve_ded." ");
     $get_cmccolltotal = mysqli_num_rows($get_cmccoll);
   return $get_cmccolltotal;
  }

   function collected_gstcoll($con,$bill_approve_ded){

      $gst_coll = mysqli_query($con,"SELECT x.*,y.dated,y.bill_type,y.client_name,z.amount AS d_amt,x.amount FROM coll_gst_collection_deduction x,prj_billprint y,coll_collection c,coll_cllt_deduction z WHERE x.bill_id=y.id AND x.deduct_id = z.id AND z.unique_id=c.unique_id AND c.bill_id=y.id AND ".$bill_approve_ded." ");
      $gst_colltotal = mysqli_num_rows($gst_coll);
      return $gst_colltotal;
   
  }
   function cmc_collected_gstcoll($con,$bill_approve_ded){

     $cmcgst_coll = mysqli_query($con,"SELECT x.*,y.dated,y.bill_type,y.client_name,z.amount AS d_amt,x.amount FROM cmc_coll_gst_collection_deduction x,coll_cmc_billprint y,cmc_coll_collection c,cmc_coll_cllt_deduction z WHERE x.bill_id=y.id AND x.deduct_id = z.id AND z.unique_id=c.unique_id AND c.bill_id=y.id AND ".$bill_approve_ded." "); 
     $cmcgst_colltotal = mysqli_num_rows($cmcgst_coll);
      return $cmcgst_colltotal;
  }

  function collected_tdscoll($con,$bill_approve_ded){
    $tds_coll = mysqli_query($con,"SELECT x.*,y.dated,y.bill_type,y.client_name,z.amount AS d_amt,x.amount FROM coll_tds_collection_deduction x,prj_billprint y,coll_collection c,coll_cllt_deduction z WHERE x.bill_id=y.id AND x.deduct_id = z.id AND z.unique_id=c.unique_id AND c.bill_id=y.id AND ".$bill_approve_ded." ");
     $tds_colltotal = mysqli_num_rows($tds_coll);
      return $tds_colltotal;
   
  }
  function cmc_collected_tdscoll($con,$bill_approve_ded){
   
    $cmctds_coll = mysqli_query($con,"SELECT x.*,y.dated,y.bill_type,y.client_name,z.amount AS d_amt,x.amount FROM cmc_coll_tds_collection_deduction x,coll_cmc_billprint y,cmc_coll_collection c,cmc_coll_cllt_deduction z WHERE x.bill_id=y.id AND x.deduct_id = z.id AND z.unique_id=c.unique_id AND c.bill_id=y.id AND ".$bill_approve_ded." ");
     $cmctds_colltotal = mysqli_num_rows($cmctds_coll);
      return $cmctds_colltotal;
  }
  
  function colltotalpending($con,$bill_approve,$bill_approve_ded)
  {

      $bill_print = bill_print($con,$bill_approve);
      $cmc_bill_print = cmc_bill_print($con,$bill_approve);
      $collected_coll = collected_coll($con,$bill_approve_ded);
      $cmc_collected_coll = cmc_collected_coll($con,$bill_approve_ded);
      $collected_gstcoll = collected_gstcoll($con,$bill_approve_ded);
      $cmc_collected_gstcoll = cmc_collected_gstcoll($con,$bill_approve_ded);
      $collected_tdscoll = collected_tdscoll($con,$bill_approve_ded);
      $cmc_collected_tdscoll = cmc_collected_tdscoll($con,$bill_approve_ded);
      $gettotalpending = $bill_print+$cmc_bill_print+$collected_coll+$collected_gstcoll+$collected_tdscoll+$cmc_collected_coll+$cmc_collected_gstcoll+ $cmc_collected_tdscoll ; 
      return  $gettotalpending;

  }

  // End of collection Section......

// project section start 
function job_order($con,$jobapp){
  
  $getjobres = mysqli_query($con,"SELECT * FROM prj_joborder_req WHERE  status='1' and ".$jobapp." ORDER BY `id` DESC");
  $get_jobt = mysqli_num_rows($getjobres);
  return $get_jobt;

  }
  
  function job_ordercan($con){

 $fstapp = array("18");
  $sendapp = array("1"); 

  $session_id = $_SESSION['ERP_SESS_ID'];

if(in_array($session_id, $fstapp)){
$result = mysqli_query($con,"select * from prj_joborder_req where first_stage_approve='1' and second_stage_approve='1' and jon!='' and jo_status=0 and  jon_cancel_first_stage='0' and jon_cancel_sec_stage='0' and  raise_reqs!='0'"); 
 $get_jobc = mysqli_num_rows($result);
 return $get_jobc;

}
else if(in_array($session_id, $sendapp)){
$result = mysqli_query($con,"select * from prj_joborder_req where first_stage_approve='1' and second_stage_approve='1' and jon!='' and jo_status=0 and jon_cancel_first_stage='1' and jon_cancel_sec_stage='0' and  raise_reqs!='0'"); 
 $get_jobc = mysqli_num_rows($result);
  return $get_jobc;
}
}

function draw($con,$drawapp){
  
  $getjobres = mysqli_query($con,"SELECT * FROM prj_drawing_apv WHERE  status='1' and ".$drawapp." ORDER BY `id` DESC");
  $get_jobt = mysqli_num_rows($getjobres);
  return $get_jobt;

  }
  
function bms($con){
  $fstapp = array("16");
  $sendapp = array("202"); 

  $session_id = $_SESSION['ERP_SESS_ID'];
  
  if(in_array($session_id, $fstapp)){
  $getbms = mysqli_query($con,"SELECT x.*,y.pname,x.id as tid FROM `prj_manpower_tow` x , `prj_project` y WHERE x.project_id = y.id AND y.`ptype` IN ('EPC','Corporate') AND x.status='1' AND x.first_stage_aprrove='0' AND x.sec_stage_approve='0' ORDER BY x.`id`");
  $get_bmst = mysqli_num_rows($getbms);

  return $get_bmst;
  }
  else if(in_array($session_id, $sendapp)){
  $getbms = mysqli_query($con,"SELECT x.*,y.pname,x.id as tid FROM `prj_manpower_tow` x , `prj_project` y WHERE x.project_id = y.id AND y.`ptype` IN ('EPC','Corporate') AND x.status='1' AND x.first_stage_aprrove='1' AND x.sec_stage_approve='0' ORDER BY x.`id`");

$get_bmst = mysqli_num_rows($getbms);
  return $get_bmst;
 }

 }


 function subbms($con){
  $fstapp = array("16");
  $sendapp = array("202"); 

  $session_id = $_SESSION['ERP_SESS_ID'];
  
  if(in_array($session_id, $fstapp)){
  $getbms = mysqli_query($con,"SELECT x.*,y.pname,x.id as tid FROM `prj_manpower_tow` x , `prj_project` y,prj_sub_bms z  WHERE x.project_id = y.id AND y.`ptype` IN ('EPC','Corporate') AND x.status='1'  AND x.project_id = z.project_id AND x.sproject_id = z.sproject_id AND x.first_stage_aprrove='1' AND x.sec_stage_approve='1' AND x.sub_first_stage_aprrove='0' AND x.sub_sec_stage_approve='0' group by  z.sproject_id ORDER BY x.`id`");
  $get_bmst = mysqli_num_rows($getbms);
  return $get_bmst;
  }
  else if(in_array($session_id, $sendapp)){
   $getbms = mysqli_query($con,"SELECT x.*,y.pname,x.id as tid FROM `prj_manpower_tow` x , `prj_project` y,prj_sub_bms z  WHERE x.project_id = y.id AND y.`ptype` IN ('EPC','Corporate') AND x.status='1'  AND x.project_id = z.project_id AND x.sproject_id = z.sproject_id AND x.first_stage_aprrove='1' AND  x.sec_stage_approve='1' AND x.sub_first_stage_aprrove='1' AND x.sub_sec_stage_approve='0' group by  z.sproject_id ORDER BY x.`id`");
  $get_bmst = mysqli_num_rows($getbms);
  return $get_bmst;
 }

 }

function epsreq($con){
$session_id = $_SESSION['ERP_SESS_ID'];
$epsID = array("1","2","215","216","219","203","90","16","226","83","74");
if(in_array($session_id, $epsID)){

    $get_ress = mysqli_query($con,"SELECT x.* FROM `prj_requisition` x, `prj_req_approval` a WHERE x.unique_id = a.unique_id AND a.approve = '0' AND x.`project_type` = 'EPC' AND x.status='1'");
    $epsreqtotal = mysqli_num_rows($get_ress);
    return $epsreqtotal;
    }
    else{
      return 0;
    }
}

function ofcreq($con){
$session_id = $_SESSION['ERP_SESS_ID'];
$offID = array("1","2","215","216","219","203","90","16","226","83","74");
if(in_array($session_id, $offID)){
    $get_reso = mysqli_query($con,"SELECT x.* FROM `prj_requisition` x, `prj_req_approval` a WHERE x.unique_id = a.unique_id AND a.approve = '0' AND x.`project_type` = 'Office' AND x.status='1'");
    $ofcreqtotal = mysqli_num_rows($get_reso);
    return $ofcreqtotal;
    }
    else{
      return 0;
    }
}

function proc($con){
    $sumtotal = epsreq($con)+ofcreq($con);
    return $sumtotal;
    }



 
 function vendr($con){

  $fstapp = array("90");
  $sendapp = array("16"); 

  $session_id = $_SESSION['ERP_SESS_ID'];
  
  if(in_array($session_id, $fstapp)){
  $getvend = mysqli_query($con,"SELECT * FROM `prj_rate_rqst_prjct` WHERE `stg1_approve` = '0' AND `stg2_approve` = '0'AND `status` = '1' ORDER BY `id` DESC");
  $getvendt = mysqli_num_rows($getvend);
  return $getvendt;
  }
  else if(in_array($session_id, $sendapp)){
   $getvend = mysqli_query($con,"SELECT *  FROM `prj_rate_rqst_prjct` WHERE `stg1_approve` = '1' AND `stg2_approve` = '0'AND `status` = '1' ORDER BY `id` DESC");
  $getvendt = mysqli_num_rows($getvend);
  return $getvendt;
 }

 }

 function vendorapp($con){
  $fstapp = array("1");
  $session_id = $_SESSION['ERP_SESS_ID'];
  if(in_array($session_id, $fstapp)){
  $getvendor = mysqli_query($con,"SELECT x.*,y.vendor_name FROM `prj_credit_lmt_vndr` x , `prj_vendor` y WHERE x.vndr_id = y.id AND x.status ='1' AND x.`is_approve` = '0' ORDER BY x.`id` DESC");
  $getvendort = mysqli_num_rows($getvendor);
  return $getvendort;
  }
 }

function supplyapp($con){
  $fstapp = array("1");
  $session_id = $_SESSION['ERP_SESS_ID'];
  if(in_array($session_id, $fstapp)){
  $getsupply = mysqli_query($con,"SELECT x.*,y.supplier_name FROM `prj_credit_lmt_suplr` x , `prj_supplier` y WHERE x.suplr_id = y.id AND x.status ='1' AND x.`is_approve` = '0' ORDER BY x.`id` DESC");
  $getsupplyt = mysqli_num_rows($getsupply);
  return $getsupplyt;
  }
 }

 function employe($con){
  $fstapp = array("1");
  $session_id = $_SESSION['ERP_SESS_ID'];
  if(in_array($session_id, $fstapp)){
  $getemploye = mysqli_query($con,"SELECT x.*,y.fullname FROM `prj_credit_lmt_empl` x , `mstr_emp` y WHERE x.emplr_id = y.id AND x.status ='1' AND x.`is_approve` = '0' ORDER BY x.`id` DESC");
  $getemployet = mysqli_num_rows($getemploye);
  return $getemployet;
  }
 }

 function other($con){
  $fstapp = array("1");
  $session_id = $_SESSION['ERP_SESS_ID'];
  if(in_array($session_id, $fstapp)){
  $geteother = mysqli_query($con,"SELECT * FROM `prj_credit_lmt_othr` WHERE status ='1' AND `is_approve` = '0' ORDER BY `id` DESC");
  $geteothert = mysqli_num_rows($geteother);
  return $geteothert;
  }
 }
function criditlimit($con){
  $crlimit = vendorapp($con)+supplyapp($con)+employe($con)+other($con);
  return $crlimit;
  }
  function villqty($con){
  $total_results=0;    
    if($_SESSION['ERP_SESS_ID'] == '16') {  
    $test2 = "SELECT x.pname,y.*,a.spname FROM `prj_project` x , `prj_village_qty` y, `prj_village_qty_detail` z, `prj_subproject` a WHERE x.id = y.project_id  AND y.`subprj_id` = a.`id` AND z.prj_vill_id=y.id AND y.status ='1' AND y.first_stage_aprrove='0' AND y.second_stage_aprrove='0'     GROUP by z.prj_vill_id ORDER BY y.`id` DESC";
    $result = mysqli_query($con,$test2); // Modified later
    $total_results = mysqli_num_rows($result);
    }elseif ($_SESSION['ERP_SESS_ID'] == '202') {
    $test2 = "SELECT x.pname,y.*,a.spname FROM `prj_project` x , `prj_village_qty` y, `prj_village_qty_detail` z, `prj_subproject` a WHERE x.id = y.project_id  AND y.`subprj_id` = a.`id` AND z.prj_vill_id=y.id AND y.status ='1' AND y.first_stage_aprrove='1' AND y.second_stage_aprrove='0'     GROUP by z.prj_vill_id ORDER BY y.`id` DESC";
    $result = mysqli_query($con,$test2); // Modified later
    $total_results = mysqli_num_rows($result);
    }
return $total_results;
}
function prjvaluation($con){
   $total_results=0;   
  if($_SESSION['ERP_SESS_ID'] == '16') { 
      $test = "SELECT x.*,y.`pname`,z.`spname` FROM `prj_valuation` x, `prj_project` y, `prj_subproject` z WHERE x.`project_id` = y.`id` AND x.`subprj_id` = z.`id` AND x.`status` = '1' AND x.first_stage_aprrove='0' AND x.second_stage_aprrove='0'  ORDER BY x.`id` DESC";
      $result = mysqli_query($con,$test); // Modified later
       $total_results = mysqli_num_rows($result);
      }elseif ($_SESSION['ERP_SESS_ID'] == '202') {
       $test = "SELECT x.*,y.`pname`,z.`spname` FROM `prj_valuation` x, `prj_project` y, `prj_subproject` z WHERE x.`project_id` = y.`id` AND x.`subprj_id` = z.`id` AND x.`status` = '1' AND x.first_stage_aprrove='1' AND x.second_stage_aprrove='0' ORDER BY x.`id` DESC";
       $result = mysqli_query($con,$test); // Modified later
       $total_results = mysqli_num_rows($result);

      }
return $total_results;
}
function matreqst($con){
  $slq2=mysqli_query($con,"SELECT y.id as empID FROM hr_employee_service_register x, mstr_emp y , hr_location z WHERE ref_id = 0 AND x.emp_name = y.id AND x.`location_id`=z.`id` AND y.status='1' AND x.department_id='6' AND z.`loc_type`='office'  UNION (SELECT y.id as empID FROM hr_employee_service_register x, mstr_emp y, hr_location z WHERE ref_id <> 0 AND y.mstr_ref_id = x.ref_id AND x.`location_id`=z.`id` AND y.status='1' AND x.department_id='6' AND z.`loc_type`='office')");
        while($rows=mysqli_fetch_assoc($slq2)){
         $entryemp[]  = $rows['empID'];
         }

  $total_results=0;  
    if (in_array($_SESSION['ERP_SESS_ID'], $entryemp)) 
      {
        $result = mysqli_query($con,"SELECT x.`id`, x.`req_no`,x.`date_req`, y.`pname`,z.`spname`, c.`sub_bms`, d.`fullname`, e.`vendor_name`, f.`inventory_name`,x.`created_on`,x.`first_stage_aprrove` FROM `prj_material_rqst` x, `prj_project` y, `prj_subproject` z, `prj_sub_bms` c, `mstr_emp` d, `prj_vendor` e, `prj_inventory` f WHERE x.`prj_id` = y.`id` AND x.`bms` = c.`id` AND x.`sp_id` = z.`id` AND x.`req_by` = d.`id` AND x.`vndr_id` = e.`id` AND x.`godown` = f.`id` AND x.`first_stage_aprrove`='0' ORDER BY x.`created_on`");
        $total_results = mysqli_num_rows($result);
      }
return $total_results;
}
function matissue($con){
  $entryemp=[];
  $get_appv = mysqli_query($con,"SELECT * FROM prj_mtrl_issue");
   while($appvstatus = mysqli_fetch_object($get_appv))
   {
    $app_first  = $appvstatus->first_stage_aprrove;
    $rcvd_by  = $appvstatus->rcvd_by;
    $entryemp[]=$rcvd_by;
   }
    

  $total_results=0;  
    if (in_array($_SESSION['ERP_SESS_ID'], $entryemp)) 
      {
        $result = mysqli_query($con,"SELECT x.`id`, x.`min_no`,x.`created_on`, y.`pname`,z.`spname`, e.`vendor_name`, f.`inventory_name` ,x.`first_stage_aprrove` FROM `prj_mtrl_issue` x, `prj_project` y, `prj_subproject` z, `prj_vendor` e, `prj_inventory` f WHERE x.`prj_id` = y.`id` AND x.`sp_id` = z.`id` AND x.`vndr_nm` = e.`id` AND x.`godown` = f.`id` AND x.`first_stage_aprrove`='0' ORDER BY x.`created_on`");
        $total_results = mysqli_num_rows($result);
      }
return $total_results;
}
function matrtn_godown($con){
  $entryemp=[];

     $get_appv = mysqli_query($con,"SELECT * FROM prj_inventory ");
     while($appvstatus = mysqli_fetch_object($get_appv))
   {
    $godown_incharge  = $appvstatus->godown_incharge;
    $entryemp[]=$godown_incharge;
   }

  $total_results=0;  
    if (in_array($_SESSION['ERP_SESS_ID'], $entryemp)) 
      {
         $result = mysqli_query($con,"SELECT x.`pmr_no`,x.`date_req`, y.`pname`,z.`spname`, d.`fullname`, e.`vendor_name`, f.`sub_bms`,x.`first_stage_aprrove` FROM `prj_mtrl_rtrn_gdwn` x, `prj_project` y, `prj_subproject` z, `mstr_emp` d, `prj_vendor` e, `prj_sub_bms` f, prj_inventory inv WHERE x.`prj_id` = y.`id` AND x.`sp_id` = z.`id` AND x.`vndr_id` = e.`id` AND x.`bms` = f.`id` AND x.`rspn_by_id` = d.`id`  AND x.`first_stage_aprrove`='0' AND x.`godown_id`=inv.`id` AND inv.`godown_incharge`='".$_SESSION['ERP_SESS_ID']."' ORDER BY x.`created_on`");
       
        $total_results = mysqli_num_rows($result);
      }
return $total_results;
}
function matrtn_sup($con){
  $entryemp=[];
  $get_appv = mysqli_query($con,"SELECT y.id as empID, y.fullname as name FROM hr_employee_service_register x, mstr_emp y , hr_location z WHERE ref_id = 0 AND x.emp_name = y.id AND x.`location_id`=z.`id` AND y.status='1' AND x.department_id='10' AND z.`loc_type`='office'  UNION (SELECT y.id as empID, x.emp_name as name FROM hr_employee_service_register x, mstr_emp y, hr_location z WHERE ref_id <> 0 AND y.mstr_ref_id = x.ref_id AND x.`location_id`=z.`id` AND y.status='1' AND x.department_id='10' AND z.`loc_type`='office')");
   while($appvstatus = mysqli_fetch_object($get_appv))
   {
    $rcvd_by  = $appvstatus->empID;
    $entryemp[]=$rcvd_by;
   }
    

  $total_results=0;  
    if (in_array($_SESSION['ERP_SESS_ID'], $entryemp)) 
      {
        $result = mysqli_query($con,"SELECT x.*, d.`fullname`, e.`supplier_name` FROM `prj_mtrl_rtrn_splr` x, `mstr_emp` d, `prj_supplier` e WHERE x.`created_by` = d.`id` AND x.`suplr_id` = e.`id`  AND x.`first_stage_aprrove`='0'  ORDER BY x.`smrn_no` DESC");
        $total_results = mysqli_num_rows($result);
      }
return $total_results;
}
function matstore_dispatch($con){
    $entryemp=[];

  $get_appv = mysqli_query($con,"SELECT * FROM prj_inventory ");
   while($appvstatus = mysqli_fetch_object($get_appv))
   {
    $godown_incharge  = $appvstatus->godown_incharge;
    $entryemp[]=$godown_incharge;
   }
    

  $total_results=0;  
    if (in_array($_SESSION['ERP_SESS_ID'], $entryemp)) 
      {
        $result = mysqli_query($con,"SELECT x.*, d.`fullname`,y.`inventory_name` FROM `prj_str_dsptch` x, `mstr_emp` d, `prj_inventory` y WHERE x.`req_by_id` = d.`id` AND x.`frm_str` = y.`id` and x.`aprv_status`='0' AND (x.`first_stage_aprrove`='0' OR x.`second_stage_aprrove`='0') ORDER BY x.`req_no` DESC");
        $total_results = mysqli_num_rows($result);
      }
      else{

      }
return $total_results;
}

function projtotall($con,$jobapp,$drawapp){
$job_order = job_order($con,$jobapp);
$job_ordercan =job_ordercan($con);
$bms = bms($con);
$subbms = subbms($con);
$epsreq = epsreq($con);
$ofcreq = ofcreq($con);

$proc  = $ofcreq+$epsreq;
$vendr = vendr($con);
$draw = draw($con,$drawapp);
$creditl = criditlimit($con);
$villqty = villqty($con);
$prjvaluation = prjvaluation($con);
$matreqst = matreqst($con);
$matissue = matissue($con);

$matgodown = matrtn_godown($con);
$matsupplier = matrtn_sup($con);
$matstore_dispatch = matstore_dispatch($con);

$getprotot = $job_order+$bms+$subbms+$proc+$vendr+$draw+$creditl+$villqty+$prjvaluation+$matreqst+$job_ordercan+$matissue+$matgodown+$matsupplier+$matstore_dispatch;
return  $getprotot;
}
 //End of project section
 
// HR section starts here.....

//Fetching department and access type.
function emp_details($con,$sessionid){

  $qry = mysqli_query($con,"SELECT mstr_ref_id FROM mstr_emp WHERE id='$sessionid'");

  $res = mysqli_fetch_object($qry);
  $m_ref = $res->mstr_ref_id;
  if($m_ref == 0){

   $ftchmstrdata = mysqli_query($con,"SELECT y.department_id, y.location_id, y.hierarchy_level, y.access_type, y.reporting_person, k.loc_type FROM mstr_emp x, hr_employee_service_register y, hr_department z, hr_location k WHERE x.id=y.emp_name AND y.department_id= z.id AND y.location_id=k.id AND x.id='$sessionid'");
                                                   
               
   } else {

   $ftchmstrdata = mysqli_query($con,"SELECT y.department_id, y.location_id, y.hierarchy_level, y.access_type, y.reporting_person, k.loc_type FROM mstr_emp x, hr_employee_service_register y, hr_department z, hr_location k WHERE x.mstr_ref_id=y.ref_id AND y.department_id= z.id AND y.location_id=k.id AND y.ref_id='$m_ref'");
                                                       
    }
   $afmstrdata =mysqli_fetch_object($ftchmstrdata);

      $loc_id = $afmstrdata->location_id;
      $loc_type = $afmstrdata->loc_type;
      $dept_id = $afmstrdata->department_id;
      $hlevel = $afmstrdata->hierarchy_level;
      $ftchfrmsrvcsite = mysqli_query($con, "SELECT y.id FROM  hr_employee_service_register y WHERE y.reporting_person='$sessionid'");
      $mstrdatasite =mysqli_num_rows($ftchfrmsrvcsite);
   $emp_dtl = array($loc_id,$loc_type,$dept_id,$hlevel, $mstrdatasite);

  return $emp_dtl;
  }
            $result = emp_details($con,$sessionid);
            $loc_ids =$result[0];
            $loc_typs =$result[1];
            $depts = $result[2];
            $h_levels =$result[3];
            $repo_prsns =$result[4];
	 
//ADDED BY SMITA.... START 
function ttl_odaprv($con,$sessionid)
	{
		if(isset($sessionid)){
		$cntpendingaprv = mysqli_query($con,"SELECT h.* FROM `hr_outstation_duty` h, `hr_employee_service_register` r, `mstr_emp` m WHERE r.ref_id = m.`mstr_ref_id` AND r.`id`=h.`emp_srvc_reg_id` AND m.`id`=h.`p_name` AND r.`reporting_person`='$sessionid' AND h.`od_status`='Pending'");
		//echo "SELECT COUNT(*) as cnt FROM `hr_outstation_duty` h, `hr_employee_service_register` r, `mstr_emp` m WHERE r.ref_id = m.`mstr_ref_id` AND r.`id`=h.`emp_srvc_reg_id` AND m.`id`=h.`p_name` AND r.`reporting_person`='$sessionid' AND h.`od_status`='Pending'";
		$pendingaprvrwcnt = mysqli_num_rows($cntpendingaprv);
		} else {
		$pendingaprvrwcnt = 0;	
		}
		return $pendingaprvrwcnt;		
	}
function ttl_outodaprv($con,$sessionid)
	{
		if(isset($sessionid)){
		$cntpendingaprvoutod = mysqli_query($con,"SELECT h.* FROM `hr_outstation_duty` h, `hr_employee_service_register` r, `mstr_emp` m WHERE r.ref_id = m.`mstr_ref_id` AND r.`id`=h.`emp_srvc_reg_id` AND m.`id`=h.`p_name` AND r.`reporting_person`='$sessionid' AND h.`outtime_status`='Pending'");
		//echo "SELECT COUNT(*) as cnt FROM `hr_outstation_duty` h, `hr_employee_service_register` r, `mstr_emp` m WHERE r.ref_id = m.`mstr_ref_id` AND r.`id`=h.`emp_srvc_reg_id` AND m.`id`=h.`p_name` AND r.`reporting_person`='$sessionid' AND h.`od_status`='Pending'";
		$pendingaprvrwcntoutod = mysqli_num_rows($cntpendingaprvoutod);
		} else {
		$pendingaprvrwcntoutod = 0;	
		}
		return $pendingaprvrwcntoutod;		
	}	
function ttl_odleaveaprv($con,$sessionid)
	{
		if(isset($sessionid)){
		$cntpendingaprvcl = mysqli_query($con,"SELECT x.*, y.fullname, k.dept_name, l.lname, h.is_apprv FROM `hr_outstation_duty` x, `hr_employee_service_register` g, `mstr_emp` y,`hr_department` k,`hr_location` l,hr_outstation_duty_addnl_cl h WHERE g.`reporting_person` = '$sessionid' AND x.p_name=y.id AND x.dept_id=k.id AND g.id = x.emp_srvc_reg_id AND x.location_id=l.id AND x.status='1' AND  x.additional_cl = 'Yes' AND  h.row_id=x.id AND h.is_apprv ='0' AND tl_apprv_cl='Pending' AND hr_apprv_cl='Pending' GROUP BY x.id");
		//echo "SELECT COUNT(*) as cnt FROM `hr_outstation_duty` h, `hr_employee_service_register` r, `mstr_emp` m WHERE r.ref_id = m.`mstr_ref_id` AND r.`id`=h.`emp_srvc_reg_id` AND m.`id`=h.`p_name` AND r.`reporting_person`='$sessionid' AND h.`od_status`='Pending'";
		$pendingaprvrwcntcl = mysqli_num_rows($cntpendingaprvcl);
		} else {
		$pendingaprvrwcntcl = 0;	
		}
		return $pendingaprvrwcntcl;		
	}
function ttl_odleaveaprvhr($con,$sessionid)
	{
		if(isset($sessionid)){
		$cntpendingaprvclhr = mysqli_query($con,"SELECT x.*, y.fullname, k.dept_name, l.lname, h.is_apprv FROM `hr_outstation_duty` x,`mstr_emp` y,`hr_department` k,`hr_location` l, hr_outstation_duty_addnl_cl h WHERE x.p_name=y.id AND x.dept_id=k.id AND x.location_id=l.id AND x.status='1' AND x.additional_cl = 'Yes' AND h.row_id=x.id AND h.is_apprv ='1' AND h.hr_apprv_cl='Pending' AND h.tl_apprv_cl='TL Approved' GROUP BY x.id");
		//echo "SELECT COUNT(*) as cnt FROM `hr_outstation_duty` h, `hr_employee_service_register` r, `mstr_emp` m WHERE r.ref_id = m.`mstr_ref_id` AND r.`id`=h.`emp_srvc_reg_id` AND m.`id`=h.`p_name` AND r.`reporting_person`='$sessionid' AND h.`od_status`='Pending'";
		$pendingaprvrwcntclhr = mysqli_num_rows($cntpendingaprvclhr);
		} else {
		$pendingaprvrwcntclhr = 0;	
		}
		return $pendingaprvrwcntclhr;		
	}
function ttl_manpreqaprv($con,$sessionid){
	if(isset($sessionid)){
		$cntpendingaprvmanp = mysqli_query($con,"SELECT * FROM `hr_manpower_requisition` WHERE apprv_status = 'Pending'");
		//echo "SELECT COUNT(*) as cnt FROM `hr_outstation_duty` h, `hr_employee_service_register` r, `mstr_emp` m WHERE r.ref_id = m.`mstr_ref_id` AND r.`id`=h.`emp_srvc_reg_id` AND m.`id`=h.`p_name` AND r.`reporting_person`='$sessionid' AND h.`od_status`='Pending'";
		$pendingaprvrwcntmanp = mysqli_num_rows($cntpendingaprvmanp);
		} else {
		$pendingaprvrwcntmanp = 0;	
		}
		return $pendingaprvrwcntmanp;
}	
function ttl_onboardaprv($con,$sessionid){
	if(isset($sessionid)){
	$cntpendingaprvonboard = mysqli_query($con,"SELECT x.*, y.creation_date, z.lname FROM hr_onboarding_cvshortlisting_walkin_merge x, hr_onboarding_raise_request y, hr_location z WHERE x.`status`='1' AND x.loctn = z.id AND y.row_id = x.id AND x.`req_raise`='Completed' AND x.`apprv_status`='Pending' ORDER BY id DESC");
	$pendingonboardingaprv = mysqli_num_rows($cntpendingaprvonboard);
	} else {
	$pendingonboardingaprv = 0;	
	}
   return $pendingonboardingaprv;	
}
function ttl_lvassignaprv($con,$sessionid){
	if(isset($sessionid)){
	$cntpendingaprvlvassign = mysqli_query($con,"SELECT w.*, x.lname, z.dept_name FROM `hr_employee_service_register_demo` w, `hr_location` x, `hr_department` z WHERE z.`id` = w.`department_id` AND x.`id` = w.`location_id` AND w.`emp_srvc_reg_update`= '1' AND w.`status`='1' AND w.`apprv_rcnt_status` = 'Pending' AND `addnl_lst_wrking_dt`='0000-00-00'  ORDER BY id");
	$pendinglvassignaprvl = mysqli_num_rows($cntpendingaprvlvassign);
	} else {
	$pendinglvassignaprvl = 0;	
	}
   return $pendinglvassignaprvl;
}
function ttl_promotion($con,$sessionid){
	if(in_array($_SESSION['ERP_SESS_ID'], array("312","24"))){
	$promotionresult = mysqli_query($con,"SELECT w.*, o.organisation, x.lname, z.dept_name FROM `hr_employee_service_register_demo_promot` w, `hr_location` x, `hr_department` z, `prj_organisation` o WHERE z.`id` = w.`department_id` AND w.`org_nm` = o.`id` AND x.`id` = w.`location_id` AND w.`emp_srvc_reg_update`= '1' AND w.`status`='1' AND promo_last_status_hr='Pending' AND `addnl_lst_wrking_dt`='0000-00-00'");
	$promotionresultcnt = mysqli_num_rows($promotionresult);
	}
	if($_SESSION['ERP_SESS_ID']== '1'){
	$promotionresult = mysqli_query($con,"SELECT w.*, x.lname, z.dept_name, o.organisation FROM `hr_employee_service_register_demo_promot` w, `hr_location` x, `hr_department` z, `prj_organisation`o WHERE z.`id` = w.`department_id` AND x.`id` = w.`location_id` AND w.`org_nm`=o.`id` AND w.`emp_srvc_reg_update`= '1' AND w.`status`='1' AND promo_last_status_hr='HR Approved' AND promo_last_status_sadmin='Pending' AND `addnl_lst_wrking_dt`='0000-00-00'");
	$promotionresultcnt = mysqli_num_rows($promotionresult);	
	}
	return $promotionresultcnt;
}
function ttl_increment($con,$sessionid){
	if(in_array($_SESSION['ERP_SESS_ID'], array("312","24"))){
	$incrementresult = mysqli_query($con,"SELECT w.*, x.lname, z.dept_name FROM `hr_employee_service_register_increment` w, `hr_location` x, `hr_department` z WHERE z.`id` = w.`department_id` AND x.`id` = w.`location_id` AND w.`emp_srvc_reg_update`= '1' AND w.`status`='1' AND inc_last_status_hr='Pending'");
	$incrementresultcnt = mysqli_num_rows($incrementresult);
	}
	if($_SESSION['ERP_SESS_ID']== '1'){
	$incrementresult = mysqli_query($con,"SELECT w.*, x.lname, z.dept_name FROM `hr_employee_service_register_increment` w, `hr_location` x, `hr_department` z WHERE z.`id` = w.`department_id` AND x.`id` = w.`location_id` AND w.`emp_srvc_reg_update`= '1' AND w.`status`='1' AND inc_last_status_hr='HR Approved' AND inc_last_status_sadmin='Pending' AND `addnl_lst_wrking_dt`='0000-00-00'");
	$incrementresultcnt = mysqli_num_rows($incrementresult);	
	}
	return $incrementresultcnt;
}
function ttl_transfer($con,$sessionid){
	if(in_array($_SESSION['ERP_SESS_ID'], array("312","24"))){
	$transferresult = mysqli_query($con,"SELECT w.*, o.organisation, x.lname, z.dept_name FROM `hr_employee_service_register_demo_transfer` w, `hr_location` x, `hr_department` z, `prj_organisation` o WHERE z.`id` = w.`department_id` AND w.`org_nm` = o.`id` AND x.`id` = w.`location_id` AND w.`emp_srvc_reg_update`= '1' AND w.`status`='1' AND transfer_last_status_hr='Pending' AND `addnl_lst_wrking_dt`='0000-00-00'");
	$transferresultcnt = mysqli_num_rows($transferresult);
	}
	if($_SESSION['ERP_SESS_ID']== '1'){
	$transferresult = mysqli_query($con,"SELECT w.*, x.lname, z.dept_name, o.organisation FROM `hr_employee_service_register_demo_transfer` w, `hr_location` x, `hr_department` z, `prj_organisation`o WHERE z.`id` = w.`department_id` AND x.`id` = w.`location_id` AND w.`org_nm`=o.`id` AND w.`emp_srvc_reg_update`= '1' AND w.`status`='1' AND transfer_last_status_hr='HR Approved' AND transfer_last_status_sadmin='Pending' AND `addnl_lst_wrking_dt`='0000-00-00'");
	$transferresultcnt = mysqli_num_rows($transferresult);	
	}
	return $transferresultcnt;
}
function ttl_taxdeduct($con,$sessionid){
	if(in_array($_SESSION['ERP_SESS_ID'], array("312","74"))){
	$taxdeductresult = mysqli_query($con,"SELECT x.*, y.sname, z.subtypenm, a.fullname FROM `hr_tax_deduction_master_basic_info` x,`prj_state` y,`fin_grouping_subtype` z, `mstr_emp` a WHERE x.state=y.id AND x.subtype=z.id AND x.status='1' AND x.created_by=a.id AND x.`approve_status`='0'");
	$taxdeductresultcnt = mysqli_num_rows($taxdeductresult);
	}
	return $taxdeductresultcnt;
}						
//ADDED BY SMITA.... END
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
    
function ttl_salaryadv($con,$depts,$sessionid,$h_levels,$supadm)
          {
                  if($depts == '2' && $h_levels == 1){
                        $salaryadvresult = mysqli_query($con,"SELECT x.*, y.fullname, z.organisation, k.dept_name, l.lname FROM `hr_earlysalary_request` x, `mstr_emp` y, `prj_organisation` z, `hr_department` k,`hr_location` l WHERE (x.fullname_id=y.id AND x.org_id=z.id AND x.dept_id=k.id AND x.l_id=l.id AND hr_appr = '3' AND f_appr ='0') OR (x.fullname_id=y.id AND x.org_id=z.id AND x.dept_id=k.id AND x.l_id=l.id AND tl_appr='0' AND x.dept_id ='$depts') ORDER BY x.id DESC");
                        $salaryadvresultrw = mysqli_num_rows($salaryadvresult);
                      }
                  else if($depts == 11){
                        $salaryadvresult = mysqli_query($con,"SELECT x.*, y.fullname, z.organisation, k.dept_name, l.lname FROM `hr_earlysalary_request` x, `mstr_emp` y, `prj_organisation` z, `hr_department` k,`hr_location` l WHERE (x.fullname_id=y.id AND x.org_id=z.id AND x.dept_id=k.id AND x.l_id=l.id AND sa_appr = '2' AND hr_appr ='0') OR (x.fullname_id=y.id AND x.org_id=z.id AND x.dept_id=k.id AND x.l_id=l.id AND tl_appr='0' AND x.dept_id ='$depts') ORDER BY x.id DESC");
                        $salaryadvresultrw = mysqli_num_rows($salaryadvresult);
                     }
                  else if(in_array($sessionid, $supadm)){
                        $salaryadvresult = mysqli_query($con,"SELECT x.*, y.fullname, z.organisation, k.dept_name, l.lname FROM `hr_earlysalary_request` x, `mstr_emp` y, `prj_organisation` z, `hr_department` k,`hr_location` l WHERE x.fullname_id=y.id AND x.org_id=z.id AND x.dept_id=k.id AND x.l_id=l.id AND tl_appr = '1' AND sa_appr ='0' ORDER BY x.id DESC");
                        $salaryadvresultrw = mysqli_num_rows($salaryadvresult);
        
                     } 
                  else if($h_levels == 1){
                        $salaryadvresult = mysqli_query($con , "SELECT x.*, y.fullname, z.organisation, k.dept_name, l.lname FROM `hr_earlysalary_request` x, `mstr_emp` y, `prj_organisation` z, `hr_department` k,`hr_location` l WHERE  x.dept_id = '$depts' AND x.fullname_id=y.id AND x.org_id=z.id AND x.dept_id=k.id AND x.l_id=l.id AND  tl_appr='0' ORDER BY x.id DESC");
                        $salaryadvresultrw = mysqli_num_rows($salaryadvresult);
                     }
                  else{
                         $salaryadvresultrw=0;
                      }
               return $salaryadvresultrw;
          } 
function ttl_assetfin($con,$depts,$sessionid,$h_levels,$supadm)
          {
                 if($depts == '2' && $h_levels == 1){
                        $assetxyzresult = mysqli_query($con,"SELECT x.*, y.fullname, z.organisation, k.dept_name, l.lname FROM `hr_assetfinance_request` x, `mstr_emp` y, `prj_organisation` z, `hr_department` k,`hr_location` l WHERE (x.name_id=y.id AND x.org_id=z.id AND x.dept_id=k.id AND x.loc_id=l.id AND hr_appr = '3' AND f_appr ='0') OR (x.name_id=y.id AND x.org_id=z.id AND x.dept_id=k.id AND x.loc_id=l.id AND tl_appr='0' AND x.dept_id ='$depts') ORDER BY x.id DESC");
        
                        $assetxyz = mysqli_num_rows($assetxyzresult);
                      }
                  else if($depts == 11){
                        $assetxyzresult = mysqli_query($con,"SELECT x.*, y.fullname, z.organisation, k.dept_name, l.lname FROM `hr_assetfinance_request` x, `mstr_emp` y, `prj_organisation` z, `hr_department` k,`hr_location` l WHERE (x.name_id=y.id AND x.org_id=z.id AND x.dept_id=k.id AND x.loc_id=l.id AND sa_appr = '2' AND hr_appr ='0') OR (x.name_id=y.id AND x.org_id=z.id AND x.dept_id=k.id AND x.loc_id=l.id AND tl_appr='0' AND x.dept_id ='$depts') ORDER BY x.id DESC");
                        $assetxyz = mysqli_num_rows($assetxyzresult);
                     }
                  else if(in_array($sessionid, $supadm)){
                        $assetxyzresult = mysqli_query($con,"SELECT x.*, y.fullname, z.organisation, k.dept_name, l.lname FROM `hr_assetfinance_request` x, `mstr_emp` y, `prj_organisation` z, `hr_department` k,`hr_location` l WHERE x.name_id=y.id AND x.org_id=z.id AND x.dept_id=k.id AND x.loc_id=l.id AND tl_appr = '1' AND sa_appr ='0' ORDER BY x.id DESC");
                        $assetxyz = mysqli_num_rows($assetxyzresult);
        
                     } 
                  else if($h_levels == 1){
                        $assetxyzresult = mysqli_query($con , "SELECT x.*, y.fullname, z.organisation, k.dept_name, l.lname FROM `hr_assetfinance_request` x, `mstr_emp` y, `prj_organisation` z, `hr_department` k,`hr_location` l WHERE  x.dept_id = '$depts' AND x.name_id=y.id AND x.org_id=z.id AND x.dept_id=k.id AND x.loc_id=l.id AND  tl_appr='0' ORDER BY x.id DESC");
                        $assetxyz = mysqli_num_rows($assetxyzresult);
                     }
                  else{
                         $assetxyz = 0;
                      }
               return $assetxyz;
          } 
function ttl_otherdduc($con,$sessionid)
          {
                /*$xyzo = 0;
           
                 if($depts == '2' && $h_levels == 1)
		             {
                           $sql1 = mysqli_query($con,"SELECT `id`, `deduction_type`, `status` FROM `hr_mstr_deductions` WHERE status='1' ");
                                    $ttl_othdduc = 0;
                                    while($fetch1 = mysqli_fetch_object($sql1)){
                                        
                                    $othrdduc = mysqli_query($con,"SELECT SUM(x.amount) as amount, SUM(x.verified_amount) as verified_amount, SUM(x.appr_amount) as appr_amount, COUNT(*) as noof_emp, x.deduction_id, x.month, x.org_id, x.loc_id, x.created_on, x.appr_status, y.lname, z.organisation FROM hr_monthly_deduction x, hr_location y, prj_organisation z WHERE (x.appr_status='0' OR x.appr_status='2') AND x.deduction_id = '$fetch1->id' AND x.loc_id = y.id AND x.org_id = z.id GROUP BY x.loc_id, x.org_id, x.month ORDER BY x.month DESC");
                                    $othrdduccount = mysqli_num_rows($othrdduc);
                                    $ttl_othdduc = $ttl_othdduc+$othrdduccount ;
                                    }
                            $xyzo=$ttl_othdduc;
                     }
                  else if($depts == '11'){
                      $sql1 = mysqli_query($con,"SELECT `id`, `deduction_type`, `status` FROM `hr_mstr_deductions` WHERE status='1' ");
                      $ttl_othdduc = 0;
                                    while($fetch1 = mysqli_fetch_object($sql1)){
                                               $othdduc = 0;            
                                    $othrdduc = mysqli_query($con,"SELECT SUM(x.amount) as amount, SUM(x.verified_amount) as verified_amount, SUM(x.appr_amount) as appr_amount, COUNT(*) as noof_emp, x.deduction_id, x.month, x.org_id, x.loc_id, x.created_on, x.appr_status, y.lname, z.organisation FROM hr_monthly_deduction x, hr_location y, prj_organisation z WHERE x.appr_status='1' AND x.deduction_id = '$fetch1->id' AND x.loc_id = y.id AND x.org_id = z.id GROUP BY x.loc_id, x.org_id, x.month ORDER BY x.month DESC ");
                                    $othrdduccount = mysqli_num_rows($othrdduc);
                                    
                                    $ttl_othdduc = $ttl_othdduc+$othrdduccount ;
                                    
                                    }
                      $xyzo=$ttl_othdduc;
                  }
    */
    
    
                if($sessionid == '18'){

				                 $result2 = mysqli_query($con,"SELECT x.uniqueid,x.approval_status FROM hr_monthly_deduction x WHERE x.approval_status IN ('0','4')");
               
                     
                                          }
                else if($sessionid == '43'){
				                 $result2 = mysqli_query($con,"SELECT x.uniqueid,x.approval_status FROM hr_monthly_deduction x WHERE x.approval_status IN ('3')");
                                          }
                else if($sessionid == '584'){
				                  $result2 = mysqli_query($con,"SELECT x.uniqueid,x.approval_status FROM hr_monthly_deduction x WHERE x.approval_status IN ('1')");
                                          }
    
                  $xyzo = mysqli_num_rows($result2);
    
    
    
    
    
    
    
                
               return $xyzo;
          } 

function ttl_leaveapp($con,$sessionid)
          {
                      
                 
                     
                      $sql_ftchlvapp = mysqli_query($con,"SELECT x.* FROM hr_leave_app x, hr_employee_service_register y WHERE x.srvc_id=y.id AND x.first_approve_status='0' AND x.reapply_status ='0' AND x.cncl_status NOT IN ('1','2') AND y.reporting_person='$sessionid' ORDER BY x.id DESC");
                      $sql_ftchlvapprw = mysqli_num_rows($sql_ftchlvapp);
                  
              return $sql_ftchlvapprw;
          }   
function ttl_leavecan($con,$sessionid)
          {
                    
                      $sql_ftchlvcan = mysqli_query($con,"SELECT DISTINCT x.* FROM hr_leave_cancel x, hr_leave_app y, hr_employee_service_register z WHERE x.lv_app_req=y.req_no AND x.first_approve_status='0' AND x.self_cnl_status !='1' AND y.cncl_status NOT IN('2') AND y.srvc_id=z.id AND z.reporting_person='$sessionid'");
                      $sql_ftchlvcanrw = mysqli_num_rows($sql_ftchlvcan);
                  
              return $sql_ftchlvcanrw;
          } 
function ttl_attendance($con,$depts,$h_levels)
          {
            if($h_levels == '1' && $depts != 11)
                    {
                     
                      $pndngatt = mysqli_query($con,"SELECT * FROM hr_attendance_mstr WHERE dept='$depts' AND ((in_status='2' AND in_app_status='0') OR ((out_status='2' AND out_app_status='0') AND (in_app_status='1' OR in_app_status='3')))");
                      $pndngattrw = mysqli_num_rows($pndngatt);
                    
                    }
             else if($depts == 11){
                    if($h_levels == '1' && $depts == '11'){
                              $pndngatt = mysqli_query($con,"SELECT x.*, y.dept_name FROM hr_attendance_mstr x, hr_department y WHERE x.dept=y.id AND ((x.in_status='2' AND x.in_app_status='0'AND x.dept='11') OR (x.out_status='2' AND x.out_app_status='0'AND x.dept='11') OR (x.in_status='2' AND x.in_app_status='2') OR (x.out_status='2' AND x.out_app_status='2'))");
                              $pndngattrw = mysqli_num_rows($pndngatt);
                          }
                    else{
                             $pndngatt = mysqli_query($con,"SELECT x.*, y.dept_name FROM hr_attendance_mstr x, hr_department y WHERE x.dept=y.id AND ((x.in_status='2' AND x.in_app_status='2') OR (x.out_status='2' AND x.out_app_status='2'))");
                             $pndngattrw = mysqli_num_rows($pndngatt);
                        }
                 
                 }
            else {
                           $pndngattrw = 0;
                 }
    
               return $pndngattrw;
          } 
function ttl_resignation($con,$sessionid)
          {
                 
                      $sql_ftchresig = mysqli_query($con,"SELECT x.*, y.fullname, k.dept_name, l.lname FROM `fin_fnf` x, `mstr_emp` y, `hr_employee_service_register` z, `hr_department` k, `hr_location` l,`hr_fin_fnf_appr` m WHERE x.`emp`=y.`id` AND x.srvc_reg_id=z.id AND z.department_id = k.id AND z.location_id=l.id AND x.id=m.fin_fnf_id AND m.`appr_status`='0' order by x.`created_on` DESC");
                      $sql_ftchresigrw = mysqli_num_rows($sql_ftchresig);
                  
              return $sql_ftchresigrw;
          }  
function ttl_hr($con,$depts,$sessionid,$loc_typs,$h_levels,$repo_prsns,$supadm,$loc_ids)
          {
			//ADDED BY SMITA...START
		    $odpending = ttl_odaprv($con,$sessionid);
			$outodpending = ttl_outodaprv($con,$sessionid);
			$odleavepending = ttl_odleaveaprv($con,$sessionid);
			if($_SESSION['ERP_SESS_ID'] == '24' || $_SESSION['ERP_SESS_ID'] == '312'){
			$odleavependinghr = ttl_odleaveaprvhr($con,$sessionid);
			} else {
			$odleavependinghr=0;	
			}
			$manpaprvpending =	ttl_manpreqaprv($con,$sessionid);
			
			if($_SESSION['ERP_SESS_ID'] == '1' || $_SESSION['ERP_SESS_ID'] == '312'){
			$onboardingpendingaprv = ttl_onboardaprv($con,$sessionid);
			} else {
			$onboardingpendingaprv = 0;	
			}
			
			if($_SESSION['ERP_SESS_ID'] == '24' || $_SESSION['ERP_SESS_ID'] == '312'){
			$lvassignpendingaprv = ttl_lvassignaprv($con,$sessionid);
			} else {
			$lvassignpendingaprv = 0;	
			}
			$ttlpromotioncntval = ttl_promotion($con,$sessionid);
			$ttlincrementcntval =  ttl_increment($con,$sessionid);
			$ttltransfercntval	=  ttl_transfer($con,$sessionid);
			$ttltaxdeductioncntval	=  ttl_taxdeduct($con,$sessionid);
			//ADDED BY SMITA...END  
            $lnadv =ttl_loanadv($con,$depts,$sessionid,$h_levels,$supadm);
            $saladv = ttl_salaryadv($con,$depts,$sessionid,$h_levels,$supadm);
            $asetfin = ttl_assetfin($con,$depts,$sessionid,$h_levels,$supadm);
            $othrdducn = ttl_otherdduc($con,$sessionid);
            $lvapply = ttl_leaveapp($con,$sessionid);
            $lvcancel = ttl_leavecan($con,$sessionid);
            $attendanceapr = ttl_attendance($con,$depts,$h_levels);
            $resignation = ttl_resignation($con,$sessionid);
            $ttlhr = $lnadv+$saladv+$asetfin+$othrdducn+$lvapply+$lvcancel+$attendanceapr+$odpending+$outodpending+$odleavepending+$odleavependinghr+$manpaprvpending+$onboardingpendingaprv+$lvassignpendingaprv+$ttlpromotioncntval+$ttlincrementcntval+$ttltransfercntval+$ttltaxdeductioncntval+$resignation;
               return $ttlhr;
          } 
function ReportingorNot($con,$sessionid)
{
    //Fetching data for dynamic access.

$fetchdatareport = mysqli_query($con,"SELECT COUNT(*) as num FROM hr_employee_service_register WHERE reporting_person='$sessionid'");
$fetchdatareportrs = mysqli_fetch_object($fetchdatareport);
    return $fetchdatareportrs->num;

}
//HR Section Ends Here...........

//Start of Tender Section......
  
  function tendRequests($con,$sessionid) {
    $searchs = allTendSearchingReq($con,$sessionid);
    $techbids = allTendTechBiddingReq($con,$sessionid);
  $costs = allTendCostingReq($con,$sessionid);
    $tests = allTendTestingReq($con,$sessionid);

    $alltendaprvls = $searchs + $techbids + $costs + $tests;
    if($alltendaprvls!=0){return $alltendaprvls;}

    

  }
  function allTendSearchingReq($con,$sessionid) {
    
  $sql = mysqli_query($con, "SELECT x.*, x.id as srchid, y.* FROM `tend_searching` x, `tend_final_approval` y WHERE x.`tndrnum`=y.`tndrnum` AND y.`fmtype`='Searching' AND x.`id`=y.`fmid` AND x.`approval_stage`=y.`aprvlstg` AND x.`final_approval`='0'  AND y.`empid`='$sessionid' AND x.`status`='1' ORDER BY x.`id` DESC");
    $totaltendsearchreqs = mysqli_num_rows($sql);

    
    if($totaltendsearchreqs!=0){return $totaltendsearchreqs;}
  }
  
  function allTendTechBiddingReq($con,$sessionid) {
    
  $sql = mysqli_query($con, "SELECT x.*, x.id as tbdid, y.* FROM `tend_techbid` x, `tend_final_approval` y WHERE x.`tndrnum`=y.`tndrnum` AND y.`fmtype`='Tech Bidding' AND x.`id`=y.`fmid` AND x.`approval_stage`=y.`aprvlstg` AND (x.`final_approval`='0' OR x.`final_approval`='1') AND y.`status`='0' AND y.`empid`='$sessionid' AND x.`status`='1' ORDER BY x.`created_on` DESC");
    $totaltendtechbidreqs = mysqli_num_rows($sql);
    if($totaltendtechbidreqs!=0){return $totaltendtechbidreqs;}
    
  }
  function allTendCostingReq($con,$sessionid) {
    
  $sql = mysqli_query($con, "SELECT x.*, x.id as cstid, y.* FROM `tend_costing` x, `tend_final_approval` y WHERE x.`tndrnum`=y.`tndrnum` AND y.`fmtype`='Costing' AND x.`id`=y.`fmid` AND x.`approval_stage`=y.`aprvlstg` AND x.`final_approval`='0' AND y.`status`='0' AND y.`empid`='$sessionid' AND x.`status`='1' ORDER BY x.`created_on` DESC");
    $totaltendcostreqs = mysqli_num_rows($sql);
    if($totaltendcostreqs!=0){return $totaltendcostreqs;}
    
  }
  function allTendTestingReq($con,$sessionid) {
    
  $sql = mysqli_query($con, "SELECT x.*, x.id as tstid, y.* FROM `tend_testing` x, `tend_final_approval` y, `tend_techbid` z WHERE x.`tndrnum`=y.`tndrnum` AND y.`fmtype`='Testing' AND x.`id`=y.`fmid` AND x.`approval_stage`=y.`aprvlstg` AND x.`final_approval`='0' AND y.`status`='0' AND y.`empid`='$sessionid' AND x.`status`='1' AND  x.`unique_code`=z.`unique_code` ORDER BY x.`created_on` DESC");
    $totaltendtestreqs = mysqli_num_rows($sql);
    if($totaltendtestreqs!=0){return $totaltendtestreqs;}
    
  }
  //End of Tender Section......

//Start of NBI Section......
  
          function nbiRequests($con,$sessionid) {
            $searchs = allnbiSearchingReq($con,$sessionid);
            $techbids = allnbiTechBiddingReq($con,$sessionid);
            $costs = allnbiCostingReq($con,$sessionid);
            $tests = allnbiTestingReq($con,$sessionid);
        
            $allnbiaprvls = $searchs + $techbids + $costs + $tests;
          if($allnbiaprvls!=0){return $allnbiaprvls;}
            
        
          }

          function allnbiSearchingReq($con,$sessionid) {
    
            $sql = mysqli_query($con, "SELECT x.*, x.id as srchid, y.* FROM `nbi_searching` x, `nbi_final_approval` y WHERE x.`nbinum`=y.`nbinum` AND y.`fmtype`='Searching' AND x.`id`=y.`fmid` AND x.`approval_stage`=y.`aprvlstg` AND x.`final_approval`='0'  AND y.`empid`='$sessionid' AND x.`status`='1' ORDER BY x.`id` DESC");
              $totaltendsearchreqs = mysqli_num_rows($sql);
          if($totaltendsearchreqs!=0){return $totaltendsearchreqs;}
              
            }
            
            function allnbiTechBiddingReq($con,$sessionid) {
              
            $sql = mysqli_query($con, "SELECT x.*, x.id as tbdid, y.* FROM `nbi_techbid` x, `nbi_final_approval` y WHERE x.`nbinum`=y.`nbinum` AND y.`fmtype`='Tech Bidding' AND x.`id`=y.`fmid` AND x.`approval_stage`=y.`aprvlstg` AND (x.`final_approval`='0' OR x.`final_approval`='1') AND y.`status`='0' AND y.`empid`='$sessionid' AND x.`status`='1' ORDER BY x.`created_on` DESC");
              $totaltendtechbidreqs = mysqli_num_rows($sql);
          if($totaltendtechbidreqs!=0){return $totaltendtechbidreqs;}
              
            }
            function allnbiCostingReq($con,$sessionid) {
              
            $sql = mysqli_query($con, "SELECT x.*, x.id as cstid, y.* FROM `nbi_costing` x, `nbi_final_approval` y WHERE x.`nbinum`=y.`nbinum` AND y.`fmtype`='Costing' AND x.`id`=y.`fmid` AND x.`approval_stage`=y.`aprvlstg` AND x.`final_approval`='0' AND y.`status`='0' AND y.`empid`='$sessionid' AND x.`status`='1' ORDER BY x.`created_on` DESC");
              $totaltendcostreqs = mysqli_num_rows($sql);
          if($totaltendcostreqs!=0){return $totaltendcostreqs;}
              
            }
            function allnbiTestingReq($con,$sessionid) {
              
            $sql = mysqli_query($con, "SELECT x.*, x.id as tstid, y.* FROM `nbi_testing` x, `nbi_final_approval` y, `nbi_techbid` z WHERE x.`nbinum`=y.`nbinum` AND y.`fmtype`='Testing' AND x.`id`=y.`fmid` AND x.`approval_stage`=y.`aprvlstg` AND x.`final_approval`='0' AND y.`status`='0' AND y.`empid`='$sessionid' AND x.`status`='1' AND  x.`unique_code`=z.`unique_code` ORDER BY x.`created_on` DESC");
              $totaltendtestreqs = mysqli_num_rows($sql);
          if($totaltendtestreqs!=0){return $totaltendtestreqs;}
              
            }

  //End of NBI Section......

         //Start of Purchase Section......
  
  function purRequests($con,$sessionid) {
    $ratereq = allPurRateReq($con,$sessionid);
    $cs = allPurCsReq($con,$sessionid);
  $poterm = allPurPoTermReq($con,$sessionid);
    

    $allpuraprvls = $ratereq + $cs + $poterm;
if($allpuraprvls!=0){return $allpuraprvls;}
              
    

  }
  function allPurRateReq($con,$sessionid) { 

  $result = mysqli_query($con,"SELECT x.* FROM `pur_rate_request` x,`prj_project`y,`mstr_emp` z,`mstr_rate_rqst_type` a,`mstr_rate_rqst_stg_aaprvl` b WHERE x.`prj_id`=y.`id` AND x.`req_rr_by_id`=z.`id` AND x.`status`='1' AND a.`unique_id`=b.`unique_id` AND x.`prj_type`=a.`id` AND b.`stage_nm`=x.`next_stage` AND b.`apprvl_emp_id`='$sessionid' AND x.`cncl_flag`= '0' ORDER BY x.`id` DESC");

     
    
  
    $totalpurratereqs = mysqli_num_rows($result);
if($totalpurratereqs!=0){return $totalpurratereqs;}
   
  }
  
  function allPurCsReq($con,$sessionid) {

    $result = mysqli_query($con,"SELECT x.*,y.`pname` FROM `prj_cs_approval` x, `prj_project` y  WHERE x.`prjct_id`=y.`id` AND x.`status`='1' ORDER BY x.`id` DESC");
    $totalpurcsreqs = 0;
    while ($fetch=mysqli_fetch_object($result)) {
    if(($fetch->canceled_flag != 1 && $fetch->apprval_flag == 1 && ($sessionid == 16) ) || ($fetch->canceled_flag != 1 && $fetch->apprval_flag == 2 && ($sessionid == 18 || $sessionid==74) ) || ($fetch->canceled_flag != 1 && $fetch->apprval_flag == 3 && ($sessionid == 202 || $sessionid==74) ) )    {
 
    $totalpurcsreqs = $totalpurcsreqs + 1;
  }
}
    
    if($totalpurcsreqs!=0){return $totalpurcsreqs;}
  }
  function allPurPoTermReq($con,$sessionid) {
    
  

    $totalpurpotermreqs = 0;

    $result = mysqli_query($con,"SELECT x.*,y.`pname`,DATE(x.created_on) as cdate,a.`supplier_name`,b.`rfrnce` FROM `pur_po_terms` x, `prj_project` y,`prj_supplier` a,`prj_quotation` b WHERE x.`prj_id` = y.`id` AND x.`quotn_id` = b.`quote_no`  AND x.`supl_name`=a.`id`  AND x.`status` = '1' ORDER BY x.`created_on` DESC");
    
    while ($fetch=mysqli_fetch_object($result)) {
    
    if(($fetch->stg1_approve == '0' && $sessionid == 52 ) || ($fetch->stg2_approve == '0' && $fetch->stg1_approve == '1' && $sessionid == 16 ) || ($fetch->final_approve == '0' && $fetch->stg2_approve == '1' && ($sessionid == 13 || $sessionid==18) ) )    {
      $totalpurpotermreqs++;
      
    }
  }

if($totalpurpotermreqs!=0){return $totalpurpotermreqs;}
  }
  
  //End of Purchase Section......

//CRMWTP Section start
          
 function so_entry($con){
  $session_id = $_SESSION['ERP_SESS_ID'];
  $soappid = array("2","74","316","272","280","337","19","33","35","34","70","292","397","6"); 
    if(in_array($session_id, $soappid)){
    $get_result = mysqli_query($con,"SELECT * FROM crmwtp_po_details WHERE po_status='0' ORDER BY `id` DESC");
    $get_billtotal = mysqli_num_rows($get_result);
    return $get_billtotal;
    }
    else{
      return 0;
    }
  }
  function do_entry($con){
  $session_id = $_SESSION['ERP_SESS_ID'];
  $soappid = array( "2","215","216","74","13","316","219","528","8","352"); 
    if(in_array($session_id, $soappid)){
    $get_result = mysqli_query($con,"SELECT * FROM crmwtp_solist WHERE so_status='0' ORDER BY `id` DESC");
    $get_billtotal = mysqli_num_rows($get_result);
    return $get_billtotal;
    }
    else{
      return 0;
    }
  }
  function collctn($con){
  $session_id = $_SESSION['ERP_SESS_ID'];
  $soappid = array( "2","215","216","74","316","219","8","43","352"); 
    if(in_array($session_id, $soappid)){
    $get_result = mysqli_query($con,"SELECT * FROM crmwtp_collection_list WHERE finance_status='0' ORDER BY `id` DESC");
    $get_billtotal = mysqli_num_rows($get_result);
    return $get_billtotal;
    }
    else{
      return 0;
    }
  }

function dsptch($con){
  $session_id = $_SESSION['ERP_SESS_ID'];
  $empappfacID = array( "2","215","216","74","316","219","352","351","13","528");
  $sql=mysqli_query($con,"SELECT factory_incharge FROM crmwtp_factory ");
  while($row=mysqli_fetch_object($sql))
  {
  array_push($empappfacID, $row->factory_incharge);
  }

  $soappid = array( "2","215","216","74","13","316","219","528","352"); 
    if(in_array($session_id, $soappid)){
    $get_result = mysqli_query($con,"SELECT * FROM crmwtp_dispatch_details WHERE dispatch_status='0' ORDER BY `id` DESC");
    $get_billtotal = mysqli_num_rows($get_result);
    return $get_billtotal;
    }
    else if(in_array($session_id, $empappfacID)){
       $get_result = mysqli_query($con,"SELECT * FROM crmwtp_dispatch_details WHERE dispatch_status='1' ORDER BY `id` DESC");
        $get_billtotal = mysqli_num_rows($get_result);
        return $get_billtotal;
    }
    else{
      return 0;
    }
  }

function crmwtp_totalpending($con,$bill_approve,$bill_approve_ded)
  {

      $so_entry = so_entry($con);
      $collctn = collctn($con);
      $do_entry = do_entry($con);
      $dsptch = dsptch($con);
      
      $gettotalpending = $so_entry+$collctn+$do_entry+$dsptch ; 
      return  $gettotalpending;

  }

//CRMWTP Section End
//security type
  function totalsecurity($con,$sessionid) {
    $fdreqs = totalfdrecord($con,$sessionid);
    $ddreqs = totalddrecord($con,$sessionid);
    $bgreqs = totalbgrecord($con,$sessionid);
    $emdreqs = totalemdrecord($con,$sessionid);
    $cpbgreqs = totalcpbgrecord($con,$sessionid);
    $spbgreqs = totalspbgrecord($con,$sessionid);
    $apsreqs = totalapsrecord($con,$sessionid);
    $tolsec = $fdreqs + $ddreqs +$bgreqs + $emdreqs + $cpbgreqs + $spbgreqs + $apsreqs ;
    return $tolsec;
  }
  function totalfdrecord($con,$sessionid) {
    $first_apv_id = array('20');
    $secnd_apv_id = array('43');
    $sid=$sessionid;
    if(in_array($sid, $first_apv_id))
    {
      $today = date("Y-m-d");
      $result = mysqli_query($con,"SELECT COUNT(*) AS fd FROM `fin_fddtls` WHERE  `status`='0' And fdexpr_date > $today  ORDER BY `id` DESC");
    }
    else if(in_array($sid, $secnd_apv_id))
    {
      $today = date("Y-m-d");
      $result = mysqli_query($con,"SELECT COUNT(*) AS fd FROM `fin_fddtls` WHERE  `status`='1' And fdexpr_date > $today  ORDER BY `id` DESC");
    }
    else
    {
      return 0;
    }
    $fetch=mysqli_fetch_object($result);
    return $fetch->fd;
  }
  function totalddrecord($con,$sessionid) {
    $first_apv_id = array('20');
    $secnd_apv_id = array('43');
    $sid=$sessionid;
    if(in_array($sid, $first_apv_id))
    {
      $today = date("Y-m-d");
      $result = mysqli_query($con,"SELECT COUNT(*) AS dd FROM `fin_ddtls` WHERE  `status`='0' And ddexpr_date > $today  ORDER BY `id` DESC");
    }
    else if(in_array($sid, $secnd_apv_id))
    {
      $today = date("Y-m-d");
      $result = mysqli_query($con,"SELECT COUNT(*) AS dd FROM `fin_ddtls` WHERE  `status`='1' And ddexpr_date > $today  ORDER BY `id` DESC");
    }
    else
    {
      return 0;
    }
    $fetch=mysqli_fetch_object($result);
    return $fetch->dd;
  }
  function totalbgrecord($con,$sessionid) {
    $first_apv_id = array('20');
    $secnd_apv_id = array('43');
    $sid=$sessionid;
    if(in_array($sid, $first_apv_id))
    {
      $today = date("Y-m-d");
      $result = mysqli_query($con,"SELECT COUNT(*) AS bg FROM `fin_bgdtls` WHERE  `status`='0' And bgexpr_dt > $today  ORDER BY `id` DESC");
    }
    else if(in_array($sid, $secnd_apv_id))
    {
      $today = date("Y-m-d");
      $result = mysqli_query($con,"SELECT COUNT(*) AS bg FROM `fin_bgdtls` WHERE  `status`='1' And bgexpr_dt > $today  ORDER BY `id` DESC");
    }
    else
    {
      return 0;
    }
    $fetch=mysqli_fetch_object($result);
    return $fetch->bg;
  }
  function totalemdrecord($con,$sessionid) {
    $first_apv_id = array('20');
    $secnd_apv_id = array('43');
    $sid=$sessionid;
    if(in_array($sid, $first_apv_id))
    {
      $today = date("Y-m-d");
      $result = mysqli_query($con,"SELECT COUNT(*) AS emd FROM `fin_emddtls` WHERE  `status`='0'  ORDER BY `id` DESC");
    }
    else if(in_array($sid, $secnd_apv_id))
    {
      $today = date("Y-m-d");
      $result = mysqli_query($con,"SELECT COUNT(*) AS emd FROM `fin_emddtls` WHERE  `status`='1'  ORDER BY `id` DESC");
    }
    else
    {
      return 0;
    }
    $fetch=mysqli_fetch_object($result);
    return $fetch->emd;
  }
  function totalcpbgrecord($con,$sessionid) {
    $first_apv_id = array('20');
    $secnd_apv_id = array('43');
    $sid=$sessionid;
    if(in_array($sid, $first_apv_id))
    {
      $today = date("Y-m-d");
      $result = mysqli_query($con,"SELECT COUNT(*) AS cpbg FROM `fin_cpbgdtls` WHERE  `status`='0'  ORDER BY `id` DESC");
    }
    else if(in_array($sid, $secnd_apv_id))
    {
      $today = date("Y-m-d");
      $result = mysqli_query($con,"SELECT COUNT(*) AS cpbg FROM `fin_cpbgdtls` WHERE  `status`='1'  ORDER BY `id` DESC");
    }
    else
    {
      return 0;
    }
    $fetch=mysqli_fetch_object($result);
    return $fetch->cpbg;
  }
  function totalspbgrecord($con,$sessionid) {
    $first_apv_id = array('20');
    $secnd_apv_id = array('43');
    $sid=$sessionid;
    if(in_array($sid, $first_apv_id))
    {
      $today = date("Y-m-d");
      $result = mysqli_query($con,"SELECT COUNT(*) AS spbg FROM `fin_spbgdtls` WHERE  `status`='0'  ORDER BY `id` DESC");
    }
    else if(in_array($sid, $secnd_apv_id))
    {
      $today = date("Y-m-d");
      $result = mysqli_query($con,"SELECT COUNT(*) AS spbg FROM `fin_spbgdtls` WHERE  `status`='1'  ORDER BY `id` DESC");
    }
    else
    {
      return 0;
    }
    $fetch=mysqli_fetch_object($result);
    return $fetch->spbg;
  }
  function totalapsrecord($con,$sessionid) {
    $first_apv_id = array('20');
    $secnd_apv_id = array('43');
    $sid=$sessionid;
    if(in_array($sid, $first_apv_id))
    {
      $today = date("Y-m-d");
      $result = mysqli_query($con,"SELECT COUNT(*) AS aps FROM `fin_apsdtls` WHERE  `status`='0'  ORDER BY `id` DESC");
    }
    else if(in_array($sid, $secnd_apv_id))
    {
      $today = date("Y-m-d");
      $result = mysqli_query($con,"SELECT COUNT(*) AS aps FROM `fin_apsdtls` WHERE  `status`='1'  ORDER BY `id` DESC");
    }
    else
    {
      return 0;
    }
    $fetch=mysqli_fetch_object($result);
    return $fetch->aps;
  }
  //----------Starting of maintenance module----------.
 function procrequest($con,$sessionid){
     if($sessionid == '89')
              {
                    
                $result = mysqli_query($con,"SELECT * FROM `main_pr_req` WHERE `approval`='0' AND `status`='1' ORDER BY id DESC"); 
            }
     else if($sessionid == '16' || $sessionid == '202')
                 {
                    
                $result = mysqli_query($con,"SELECT * FROM `main_pr_req` WHERE `approval`='1' AND `status`='1' ORDER BY id DESC"); 
            }
     $rowcount = mysqli_num_rows($result);
     return $rowcount;
     
     
 }
//----------Ending of maintenance module------------.
//----------Starting of asset module----------.
 function procrequestAsset($con,$sessionid){
            
          
            $resultprocreq = mysqli_query($con,"SELECT * FROM aset_pr_req_to WHERE req_to = '$sessionid' AND status ='0'");
       
            $rowcountassetproc = mysqli_num_rows($resultprocreq);
            return $rowcountassetproc;
     
     
 }
function mainrequestAsset($con,$sessionid){
    
                $resultmainreq = mysqli_query($con,"SELECT x.id as xid,x.status as xstatus,x.date as xdate ,y.*,z.fullname  FROM aset_req_details x, aset_req_to y , mstr_emp z WHERE x.id = y.req_id AND y.status = '0' AND x.status = '0' AND y.req_to = '$sessionid' AND x.req_by = z.id GROUP BY x.asset_req_no ORDER BY x.id "); 
     
     $rowcountassetmain = mysqli_num_rows($resultmainreq);
     return $rowcountassetmain;
     
     
 }
function totalAsset($con,$sessionid)
{
    $proc = procrequestAsset($con,$sessionid);
    $main = mainrequestAsset($con,$sessionid);
    $total = $proc+$main;
    return $total; 
}
//----------Ending of asset module------------.

//Letter start  By souvik
function HRPandingLetter($con,$sessionid){    
  $sql = "SELECT * FROM ltr_details WHERE dept_head = '$sessionid' AND letter_status ='0'";
  $ResultLetterHR = mysqli_query($con,$sql);
  $CountHR = mysqli_num_rows($ResultLetterHR);
  return $CountHR;
}
function OtherPandingLetter($con,$sessionid){    
  $sql = "SELECT * FROM ltr_other_details WHERE dept_head = '$sessionid' AND letter_status ='0'";
  $ResultLetterOther = mysqli_query($con,$sql);
  $CountOther = mysqli_num_rows($ResultLetterOther);
  return $CountOther;
}
//letter end
?>