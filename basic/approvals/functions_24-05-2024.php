<?php
  error_reporting(0);
  // Finance Section
  // Finance Payment Request by gayatrii
  function splrPayReq($con,$sessionid) {
      $url = 'finance/payapproval_supplier.php';
      $getmenuid = mysqli_query($con, "SELECT * FROM master_menu WHERE menu_link LIKE '".$url."'");
      $getmenid = mysqli_fetch_object($getmenuid);
      $menuid = $getmenid->id;
      $approvalmatrix = mysqli_query($con, "SELECT * FROM module_approval_matrix WHERE  menu_id = '".$menuid."'");
      $approvaldetails = mysqli_fetch_object($approvalmatrix);
      $parentid = $approvaldetails->id;
      $search_stage = mysqli_query($con, "SELECT * FROM module_approval_matrix_details WHERE parent_id = '$parentid'");
      $totalapprovalstage = mysqli_num_rows($search_stage);

      $sql = "select s.id as mainparentid,s.menu_id as menuid,m.id as detailstableid,m.stage_no as stage_no,d.id as employeetableid,d.emp_id as employeeid from module_approval_matrix s right join module_approval_matrix_details m on s.id = m.parent_id inner join module_approval_employee_details d on d.parent_id = m.id where s.menu_id = '".$menuid."' AND d.emp_id = '".$sessionid."'";
      $res3 = mysqli_query($con, $sql);
      $count = mysqli_num_rows($res3);
      if($count>0){
        $res = mysqli_query($con, $sql);
        $stage_details = mysqli_fetch_object($res);
        $stage_no = $stage_details->stage_no;
        if($stage_no == 1){
          $stagevalue = 0;
          $sql2 = "SELECT x.* FROM fin_all_pay_request x WHERE (x.payreq_status='0' OR x.payreq_status='2') AND x.request_for='Supplier'  AND x.current_aprvl_stage = ".$stagevalue." ORDER BY x.id Desc";
      }elseif($stage_no == 0){
          $stagevalue = $totalapprovalstage - 1;
          $sql2 = "SELECT x.* FROM fin_all_pay_request x WHERE (x.payreq_status='0' OR x.payreq_status='2') AND x.request_for='Supplier'  AND (x.current_aprvl_stage = '".$stagevalue."') or (x.stage_no > '".$stagevalue."' AND x.payreq_status='2') ORDER BY x.id Desc";
      }else{
          $stagevalue = $stage_no - 1;
          $sql2 = "SELECT x.* FROM fin_all_pay_request x WHERE (x.payreq_status='0' OR x.payreq_status='2') AND x.request_for='Supplier'  AND x.current_aprvl_stage = ".$stagevalue." ORDER BY x.id Desc";
      }
        $res2 = mysqli_query($con, $sql2);
        $splrpayreqs = mysqli_num_rows($res2);
        return $splrpayreqs;
      }else{
        return 0;
      }
  }
  function splrholdReq($con,$sessionid) {
     $url = 'finance/payapproval_supplier.php';
      $getmenuid = mysqli_query($con, "SELECT * FROM master_menu WHERE menu_link LIKE '".$url."'");
      $getmenid = mysqli_fetch_object($getmenuid);
      $menuid = $getmenid->id;
      $approvalmatrix = mysqli_query($con, "SELECT * FROM module_approval_matrix WHERE  menu_id = '".$menuid."'");
      $approvaldetails = mysqli_fetch_object($approvalmatrix);
      $parentid = $approvaldetails->id;
      $search_stage = mysqli_query($con, "SELECT * FROM module_approval_matrix_details WHERE parent_id = '$parentid'");
      $totalapprovalstage = mysqli_num_rows($search_stage);
      $sql = "select s.id as mainparentid,s.menu_id as menuid,m.id as detailstableid,m.stage_no as stage_no,d.id as employeetableid,d.emp_id as employeeid from module_approval_matrix s right join module_approval_matrix_details m on s.id = m.parent_id inner join module_approval_employee_details d on d.parent_id = m.id where s.menu_id = '".$menuid."' AND d.emp_id = '".$sessionid."'";
      $res3 = mysqli_query($con, $sql);
      $count = mysqli_num_rows($res3);
      if($count>0){
        $res = mysqli_query($con, $sql);
        $stage_details = mysqli_fetch_object($res);
        $stage_no = $stage_details->stage_no;
        if($stage_no == 1){
          $stagevalue = 0;
          $sql2 = "SELECT x.* FROM fin_all_pay_request x WHERE (x.payreq_status='4') AND x.request_for='Supplier'  AND x.current_aprvl_stage = ".$stagevalue." ORDER BY x.id Desc";
      }elseif($stage_no == 0){
          $stagevalue = $totalapprovalstage - 1;
          $sql2 = "SELECT x.* FROM fin_all_pay_request x WHERE (x.payreq_status='4') AND x.request_for='Supplier'  AND (x.current_aprvl_stage = '".$stagevalue."') or (x.stage_no > '".$stagevalue."' AND x.payreq_status='2') ORDER BY x.id Desc";
      }else{
          $stagevalue = $stage_no - 1;
          $sql2 = "SELECT x.* FROM fin_all_pay_request x WHERE (x.payreq_status='4') AND x.request_for='Supplier'  AND x.current_aprvl_stage = ".$stagevalue." ORDER BY x.id Desc";
      }
        $res2 = mysqli_query($con, $sql2);
       $splrholdreqs = mysqli_num_rows($res2);
       return $splrholdreqs;
      }else{
        return 0;
      }
  }
  function vndrPayReq($con,$sessionid) {
    /*$url = 'finance/payapproval_vendor.php';
      $getmenuid = mysqli_query($con, "SELECT * FROM `master_menu` WHERE menu_link LIKE '".$url."'");
      $getmenid = mysqli_fetch_object($getmenuid);
      $menuid = $getmenid->id;
      $sql = "select s.`id` as mainparentid,s.`menu_id` as menuid,m.`id` as detailstableid,m.stage_no as stage_no,d.`id` as employeetableid,d.emp_id as employeeid from module_approval_matrix s right join module_approval_matrix_details m on s.id = m.parent_id inner join module_approval_employee_details d on d.parent_id = m.id where s.menu_id = '".$menuid."' AND d.emp_id = '".$sessionid."'";
      $res3 = mysqli_query($con, $sql);
      $count = mysqli_num_rows($res3);
      if($count>0){
        $res = mysqli_query($con, $sql);
        $stage_details = mysqli_fetch_object($res);
        $stage_no = $stage_details->stage_no;
        if($stage_no != 0){
          $sql2 = "SELECT x.* FROM `fin_all_pay_request` x WHERE (x.`payreq_status`='0' OR x.`payreq_status`='2') AND x.`request_for`='Vendor'  AND x.`nxt_aprvl_stage`= ".$stage_no." ORDER BY x.`id` Desc";
        }else{
          $sql2 = "SELECT x.* FROM `fin_all_pay_request` x WHERE (x.`payreq_status`='0' OR x.`payreq_status`='2') AND x.`request_for`='Vendor'  AND x.`nxt_aprvl_stage`= x.`total_aprv_stage` ORDER BY x.`id` Desc";
        }
        $res2 = mysqli_query($con, $sql2);
       $vndrpayreqs = mysqli_num_rows($res2);
       return $vndrpayreqs;
      }else{
        return 0;
      }*/
      $url = "finance/payapproval_vendor.php";
      $menuid = getMenuById($con, $url);
      $table = 'fin_all_pay_request';  // main table
      $field = 'payreq_status'; // main table approval status filed name
      $field2 = 'current_aprvl_stage'; // main table curent approval status filed name
      $crt_empid= 'stat_msg_by';  // creator employee id   // not necessarily
      $historytable='fin_payreq_aprvl_msg';  // history table name 

      $ld = gettotal_pendingcount($con,$table,$field,$field2,$menuid,'',$crt_empid,$historytable);
      return $ld[0];
  }
  function vndrholdReq($con,$sessionid) {
    $url = 'finance/payapproval_vendor.php';
      $getmenuid = mysqli_query($con, "SELECT * FROM `master_menu` WHERE menu_link LIKE '".$url."'");
      $getmenid = mysqli_fetch_object($getmenuid);
      $menuid = $getmenid->id;
      $sql = "select s.`id` as mainparentid,s.`menu_id` as menuid,m.`id` as detailstableid,m.stage_no as stage_no,d.`id` as employeetableid,d.emp_id as employeeid from module_approval_matrix s right join module_approval_matrix_details m on s.id = m.parent_id inner join module_approval_employee_details d on d.parent_id = m.id where s.menu_id = '".$menuid."' AND d.emp_id = '".$sessionid."'";
      $res3 = mysqli_query($con, $sql);
      $count = mysqli_num_rows($res3);
      if($count>0){
        $res = mysqli_query($con, $sql);
        $stage_details = mysqli_fetch_object($res);
        $stage_no = $stage_details->stage_no;
        if($stage_no != 0){
          $sql2 = "SELECT x.* FROM `fin_all_pay_request` x WHERE (x.`payreq_status`='4' OR x.`payreq_status`='5') AND x.`request_for`='Vendor'  AND x.`nxt_aprvl_stage`= ".$stage_no." ORDER BY x.`id` Desc";
        }else{
          $sql2 = "SELECT x.* FROM `fin_all_pay_request` x WHERE (x.`payreq_status`='4' OR x.`payreq_status`='5') AND x.`request_for`='Vendor'  AND x.`nxt_aprvl_stage`= x.`total_aprv_stage` ORDER BY x.`id` Desc";
        }
        $res2 = mysqli_query($con, $sql2);
       $vndrpayreqs = mysqli_num_rows($res2);
        return $vndrpayreqs;
      }else{
        return 0;
      }
  }
  function trnsPayReq($con,$sessionid) {
    $url = 'finance/payapproval_transporter.php';
    $getmenuid = mysqli_query($con, "SELECT * FROM `master_menu` WHERE menu_link LIKE '".$url."'");
    $getmenid = mysqli_fetch_object($getmenuid);
    $menuid = $getmenid->id;
    $sql = "select s.`id` as mainparentid,s.`menu_id` as menuid,m.`id` as detailstableid,m.stage_no as stage_no,d.`id` as employeetableid,d.emp_id as employeeid from module_approval_matrix s right join module_approval_matrix_details m on s.id = m.parent_id inner join module_approval_employee_details d on d.parent_id = m.id where s.menu_id = '".$menuid."' AND d.emp_id = '".$sessionid."'";
    $res3 = mysqli_query($con, $sql);
    $count = mysqli_num_rows($res3);
    if($count>0){
      $res = mysqli_query($con, $sql);
      $stage_details = mysqli_fetch_object($res);
      $stage_no = $stage_details->stage_no;
      if($stage_no != 0){
        $sql2 = "SELECT x.* FROM `fin_all_pay_request` x WHERE (x.`payreq_status`='0' OR x.`payreq_status`='2') AND x.`request_for`='Transport'  AND x.`nxt_aprvl_stage`= ".$stage_no." ORDER BY x.`id` Desc";
      }else{
        $sql2 = "SELECT x.* FROM `fin_all_pay_request` x WHERE (x.`payreq_status`='0' OR x.`payreq_status`='2') AND x.`request_for`='Transport'  AND x.`nxt_aprvl_stage`= x.`total_aprv_stage` ORDER BY x.`id` Desc";
      }
      $res2 = mysqli_query($con, $sql2);
     $trnspayreqs = mysqli_num_rows($res2);
     return $trnspayreqs;
    }else{
      return 0;
    }
  }

  function trnsholdReq($con,$sessionid) {
    $url = 'finance/payapproval_transporter.php';
      $getmenuid = mysqli_query($con, "SELECT * FROM `master_menu` WHERE menu_link LIKE '".$url."'");
      $getmenid = mysqli_fetch_object($getmenuid);
      $menuid = $getmenid->id;
      $sql = "select s.`id` as mainparentid,s.`menu_id` as menuid,m.`id` as detailstableid,m.stage_no as stage_no,d.`id` as employeetableid,d.emp_id as employeeid from module_approval_matrix s right join module_approval_matrix_details m on s.id = m.parent_id inner join module_approval_employee_details d on d.parent_id = m.id where s.menu_id = '".$menuid."' AND d.emp_id = '".$sessionid."'";
      $res3 = mysqli_query($con, $sql);
      $count = mysqli_num_rows($res3);
      if($count>0){
        $res = mysqli_query($con, $sql);
        $stage_details = mysqli_fetch_object($res);
        $stage_no = $stage_details->stage_no;
        if($stage_no != 0){
          $sql2 = "SELECT x.* FROM `fin_all_pay_request` x WHERE (x.`payreq_status`='4') AND x.`request_for`='Transport'  AND x.`nxt_aprvl_stage`= ".$stage_no." ORDER BY x.`id` Desc";
        }else{
          $sql2 = "SELECT x.* FROM `fin_all_pay_request` x WHERE (x.`payreq_status`='4') AND x.`request_for`='Transport'  AND x.`nxt_aprvl_stage`= x.`total_aprv_stage` ORDER BY x.`id` Desc";
        }
        $res2 = mysqli_query($con, $sql2);
       $trnspayreqs = mysqli_num_rows($res2);
        return $trnspayreqs;
      }else{
        return 0;
      }
  }

  function gstPayReq($con,$sessionid) {
    $url = 'finance/payapproval_gst.php';
    $getmenuid = mysqli_query($con, "SELECT * FROM `master_menu` WHERE menu_link LIKE '".$url."'");
    $getmenid = mysqli_fetch_object($getmenuid);
    $menuid = $getmenid->id;
    $sql = "select s.`id` as mainparentid,s.`menu_id` as menuid,m.`id` as detailstableid,m.stage_no as stage_no,d.`id` as employeetableid,d.emp_id as employeeid from module_approval_matrix s right join module_approval_matrix_details m on s.id = m.parent_id inner join module_approval_employee_details d on d.parent_id = m.id where s.menu_id = '".$menuid."' AND d.emp_id = '".$sessionid."'";
    $res3 = mysqli_query($con, $sql);
    $count = mysqli_num_rows($res3);
    if($count>0){
      $res = mysqli_query($con, $sql);
      $stage_details = mysqli_fetch_object($res);
      $stage_no = $stage_details->stage_no;
      if($stage_no != 0){
        $sql2 = "SELECT x.* FROM `fin_all_pay_request` x WHERE (x.`payreq_status`='0' OR x.`payreq_status`='2') AND x.`request_for`='GST'  AND x.`nxt_aprvl_stage`= ".$stage_no." ORDER BY x.`id` Desc";
      }else{
        $sql2 = "SELECT x.* FROM `fin_all_pay_request` x WHERE (x.`payreq_status`='0' OR x.`payreq_status`='2') AND x.`request_for`='GST'  AND x.`nxt_aprvl_stage`= x.`total_aprv_stage` ORDER BY x.`id` Desc";
      }
      $res2 = mysqli_query($con, $sql2);
     $gstpayreqs = mysqli_num_rows($res2);
     return $gstpayreqs;
    }else{
      return 0;
    }
  }

  function gstholdReq($con,$sessionid) {
    $url = 'finance/payapproval_gst.php';
    $getmenuid = mysqli_query($con, "SELECT * FROM `master_menu` WHERE menu_link LIKE '".$url."'");
    $getmenid = mysqli_fetch_object($getmenuid);
    $menuid = $getmenid->id;
    $sql = "select s.`id` as mainparentid,s.`menu_id` as menuid,m.`id` as detailstableid,m.stage_no as stage_no,d.`id` as employeetableid,d.emp_id as employeeid from module_approval_matrix s right join module_approval_matrix_details m on s.id = m.parent_id inner join module_approval_employee_details d on d.parent_id = m.id where s.menu_id = '".$menuid."' AND d.emp_id = '".$sessionid."'";
    $res3 = mysqli_query($con, $sql);
    $count = mysqli_num_rows($res3);
    if($count>0){
      $res = mysqli_query($con, $sql);
      $stage_details = mysqli_fetch_object($res);
      $stage_no = $stage_details->stage_no;
      if($stage_no != 0){
        $sql2 = "SELECT x.* FROM `fin_all_pay_request` x WHERE (x.`payreq_status`='4') AND x.`request_for`='GST'  AND x.`nxt_aprvl_stage`= ".$stage_no." ORDER BY x.`id` Desc";
      }else{
        $sql2 = "SELECT x.* FROM `fin_all_pay_request` x WHERE (x.`payreq_status`='4') AND x.`request_for`='GST'  AND x.`nxt_aprvl_stage`= x.`total_aprv_stage` ORDER BY x.`id` Desc";
      }
      $res2 = mysqli_query($con, $sql2);
     $gstpayreqs = mysqli_num_rows($res2);
      return $gstpayreqs;
    }else{
      return 0;
    }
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
    $sid = $sessionid;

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
    $fetch = mysqli_fetch_object($result);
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
  // payment Assign requedst by gayatri
  function totalassignReq($con,$sessionid) {
    $initialassign = paymentinitialassign($con,$sessionid);
    $confirmation = paymenticonfirmation($con,$sessionid);

    $totalassignReq = $initialassign + $confirmation;

    return $totalassignReq;
  }
  function paymentinitialassign($con,$sessionid) {
    $first_apv_id = array('20','87');
    $sid = $sessionid;
    if(in_array($sid, $first_apv_id)){
      $result = mysqli_query($con,"SELECT COUNT(*) AS totalpending FROM `fin_banking_imports` x, `fin_statement_preview` y WHERE x.`preview_id`=y.`id` AND y.`status`='1' AND x.`is_pay_aprvd`='0' ORDER BY x.`id` Desc");
    }else{
      return 0;
    }
    $fetch = mysqli_fetch_object($result);
    return $fetch->totalpending;
  }
  function paymenticonfirmation($con,$sessionid) {
    $first_apv_id = array('43','584','1');
    $sid = $sessionid;
    if(in_array($sid, $first_apv_id)){
      $result = mysqli_query($con,"SELECT COUNT(*) AS totalpending FROM `fin_payment_entry` x, `fin_banking_imports` y, `fin_statement_preview` z WHERE x.`bnkimprt_id`=y.`id` AND x.`statement_id`=z.`id` AND x.`pay_approval_stat`='1' AND z.`status`='1' ORDER BY y.`transac_dt` ASC");
    }else{
      return 0;
    }
    $fetch = mysqli_fetch_object($result);
    return $fetch->totalpending;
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

  # Add Operator Added by Amit on 25/08/2022
  function pendingAddOptr($con,$sessionid)
  {
    $first_apv_id = array('89');
    $secnd_apv_id = array('1');
    $sid = $sessionid;

    if(in_array($sid, $first_apv_id)){
      $result = mysqli_query($con, "SELECT COUNT(*) AS totalpending FROM `prj_optr_master` WHERE `approvalstatus`='0' AND `holdstatus`='0' AND `status`='1' ORDER BY `id` DESC");
    }

    else if(in_array($sid, $secnd_apv_id))
    {
      $result = mysqli_query($con, "SELECT COUNT(*) AS totalpending FROM `prj_optr_master` WHERE `approvalstatus`='1' AND `holdstatus`='0' AND `status`='1' ORDER BY `id` DESC");
    }
    else{
      return 0;
    }

    $fetch = mysqli_fetch_object($result);
    return $fetch->totalpending;
  }

  # Add Operator Rate by Amit on 25/08/2022
  function pendingOptrRate($con,$sessionid)
  {
    $first_apv_id = array('89');
    $secnd_apv_id = array('1');
    $sid = $sessionid;

    if(in_array($sid, $first_apv_id)){
      $result = mysqli_query($con,"SELECT COUNT(*) AS totalpending FROM `prj_optr_rate` WHERE `aprvstatus`='0' AND `status`='1' ORDER BY `id` DESC");
    }

    else if(in_array($sid, $secnd_apv_id))
    {
      $result = mysqli_query($con,"SELECT COUNT(*) AS totalpending FROM `prj_optr_rate` WHERE `aprvstatus`='1' AND `status`='1' ORDER BY `id` DESC");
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
   $arr_dept_head=array('82'); //1st approver (sumitk)
    $second_approver = array("1"); //2nd approver (kamlesh)
    $third_approver = array("43"); //3rd approver (samarendra)
    $where_pending = '';
    if ( in_array($sessionid, $arr_dept_head) )
    {
    $where_pending.="aprv_status='0'";
    }

    if ( in_array($sessionid, $second_approver) )
    {
    $where_pending.="aprv_status='1'";
    }

    if ( in_array($sessionid, $third_approver) )
    {
    $where_pending.="aprv_status='2'";
    }

    $pending_lcr_request = mysqli_query($con,"SELECT COUNT(id) AS pending_lcr FROM fin_lcr WHERE ".$where_pending." ");
    //echo "SELECT COUNT(id) AS pending_lcr FROM fin_lcr WHERE ".$where_pending." ";
    $fetch_pend_lcr_req = mysqli_fetch_object($pending_lcr_request);

    return $fetch_pend_lcr_req->pending_lcr;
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
    //$lcholdreq = lcReqHold($con,$sessionid,$myhold);
    //$lcrchkreq = lcReqRchk($con,$sessionid);

    //$lcrqsts = $lcpndreq + $lcholdreq + $lcrchkreq;
    $lcrqsts = $lcpndreq;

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
    $paymentassign = totalassignReq($con,$sessionid);
    // $chqprocs = totalChqProcessing($con,$adtn,$sessionid,$pndngassign_status,$recheckid);
    // $lcprocs = totalLcProcessing($con,$sessionid);
    $work_cap_pending = work_cap_pending($con,$sessionid);
    $totalAdjPend = totalAdjPend($con,$sessionid);
    $totalVendInvRechkReq = totalVendInvRechkReq($con,$sessionid);
    $totalVendInvPend = totalVendInvPend($con,$sessionid);
    $pnd_dn_cnt = pnd_dn_cnt($con,$sessionid);
    $pnd_cn_cnt = pnd_cn_cnt($con,$sessionid);
    $totalsecurity = totalsecurity($con,$sessionid);//gayatri
    $pfrreport = pfrtotalpending($con,$sessionid); // Sreedhar Panigrahi 
    $supinvreport = supinvtotalpending($con,$sessionid); // Sreedhar Panigrahi 
    $termloan_pending = pendingTermLoan($con,$sessionid); //Amit
    $addoptr_pending = pendingAddOptr($con,$sessionid); // Amit
    $optrrate_pending = pendingOptrRate($con,$sessionid); //Amit
    $limit_sanc_pending = limit_sanc_pending($con,$sessionid); //Added by banita
    $charity = charity($con,$sessionid); //Added by Subhankar
    $fooding = fooding($con,$sessionid); //Added by gayatri
    $creditlimit = creditlimitcount($con,$sessionid);
    $bankingapproval = bankingapproval($con,$sessionid);
    $allfinaprvls = $payreqs + $work_cap_pending + $totalAdjPend + $totalVendInvPend + $totalVendInvRechkReq + $pnd_dn_cnt + $pnd_cn_cnt + $termloan_pending + $addoptr_pending + $optrrate_pending + $limit_sanc_pending + $totalsecurity +$paymentholdreqs +$paymentassign + $charity + $fooding +$supinvreport + $pfrreport+$creditlimit+$bankingapproval;

    return $allfinaprvls;

  }
  //Sreedhar Code 
  function pfrtotalpending($con, $sessionid){
      $url = "finance/pfr/pfrapproval.php";
      $menuid = getMenuById($con, $url);
      $table = 'pfr';  // main table
      $field = 'apv_status'; // main table approval status filed name
      $field2 = 'current_aprvl_stage'; // main table curent approval status filed name
      $crt_empid= 'res_person';  // creator employee id   // not necessarily
      $historytable='pfr_history';  // history table name 

      $ld = gettotal_pendingcount($con,$table,$field,$field2,$menuid,'',$crt_empid,$historytable);
      return $ld[0];
  } 
  function supinvtotalpending($con, $sessionid){
      $url = "finance/supplierAll/mngsplrinvproc.php";
      $menuid = getMenuById($con, $url);
      $table = 'fin_inv_proc_supplier';  // main table
      $field = 'apv_status'; // main table approval status filed name
      $field2 = 'curent_aprvl_stage'; // main table curent approval status filed name
      $crt_empid= 'created_by';  // creator employee id   // not necessarily
      $historytable='fin_inv_proc_supplier_history';  // history table name 

      $ld = gettotal_pendingcount($con,$table,$field,$field2,$menuid,'',$crt_empid,$historytable);
      return $ld[0];
  } 
  function totalAdjPend($con,$sessionid){
      $sid=$sessionid;
      $empId = array('1');//kksir
      //$empId = array('584');//prabodha
      $empId1 = array('18');

      if(in_array($sid, $empId)){
          $expqry = mysqli_query($con,"SELECT COUNT(id) AS cnt from adjustment_entry where status=3");
          $fetch=mysqli_fetch_object($expqry);
          $cnt=$fetch->cnt;
      }else if(in_array($sid, $empId1)){
          $expqry = mysqli_query($con,"SELECT COUNT(id) AS cnt from adjustment_entry where status=0");
          $fetch=mysqli_fetch_object($expqry);
          $cnt=$fetch->cnt;
      }else{
          $cnt=0;
      }
      return $cnt;
  }
  function totalVendInvPend($con,$sessionid){
    $url = "finance/VendorAll/VendorInvApv.php";
    $menuid = getMenuById($con, $url);

    $table = 'fin_voucher';  // main table
    $field = 'status'; // main table approval status filed name
    $field2 = 'stageNo'; // main table curent approval status filed name
    $crt_empid= 'empcode';  // creator employee id   // not necessarily
    $historytable='fin_voucher_history';  // history table name 

    $ld = gettotal_pendingcount($con,$table,$field,$field2,$menuid,'',$crt_empid,$historytable);
    return $ld[0];
  }
  function creditlimitcount($con, $sessionid){
    $jobcrlimitpendcount = jobcrlimitpendcount($con, $sessionid);
    $overallcrlimitpendcount = 0;
    $tottal = $jobcrlimitpendcount + $overallcrlimitpendcount;
    return $tottal;
  }
  function jobcrlimitpendcount ($con, $sessionid){
      $url = "finance/CreditLimit/vw_credit_limit_req.php";
      $menuid = getMenuById($con, $url);
      $table = 'prj_credit_lmt_vndr';  // main table
      $field = 'status'; // main table approval status filed name
      $field2 = 'stage'; // main table curent approval status filed name
      $crt_empid= 'created_by';  // creator employee id   // not necessarily
      $historytable='prj_credit_lmt_vndr_approve';  // history table name 
      $typefield = "credit_type";
      $typevalue = "Joborder";
      $ld = gettotal_pendingcount($con,$table,$field,$field2,$menuid,'',$crt_empid,$historytable,$typefield,$typevalue);
      return $ld[0];
      
   
  }

   function totalVendInvRechkReq($con,$sessionid){
    $expqry = mysqli_query($con,"SELECT COUNT(a.id) AS cnt FROM fin_voucher a WHERE a.status='3' AND a.empcode=$sessionid");
    $fetch=mysqli_fetch_object($expqry);
    $cnt=$fetch->cnt;
    return $cnt;
  }

  function totalVendInvcnt($con,$sessionid){
      $totalVendInvPend=totalVendInvPend($con,$sessionid);
      $totalVendInvRechkReq=totalVendInvRechkReq($con,$sessionid);
      $totalres = $totalVendInvPend + $totalVendInvRechkReq;
      return $totalres;
  }

  function pnd_dn_cnt($con,$sessionid){
      $sid=$sessionid;
      $empId = array('541');//manoj ojha
      $empId1 = array('18');//sisir kumar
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
      $empId1 = array('18');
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
  //===========Master Bank Account module============================
  function ttlpendbnkacc($con,$sessionid) {
    $sid=$sessionid;
    $empId = array('43');
    $empId1 = array('1');
    if(in_array($sid, $empId)){
        $expquery = mysqli_query($con,"SELECT COUNT(id) AS cnt FROM fin_bank WHERE status = '0'");
    }else if(in_array($sid, $empId1)){
        $expquery = mysqli_query($con,"SELECT COUNT(id) AS cnt FROM fin_bank WHERE status = '2'");
    }
    $fetch=mysqli_fetch_object($expquery);
    $cnt=$fetch->cnt;
    return $cnt;
  }
  // End of Master Section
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
    function totalrentdetails($con,$sessionid){
     
      $url            = "rent/panel/mng_rent_dtls.php"; 
      $menuid         =  getMenuById($con, $url);
      $table          = 'rent_entry_details';
      $field          = 'ent_status';
      $field2         = 'stage_no';
      $crt_empid      = 'created_by';
      $historytable   ='rent_details_approval_history';
      $ld             = gettotal_pendingcount($con,$table,$field,$field2,$menuid,'',$crt_empid,$historytable);
      return $ld[0];
    }
  //end of rent module=============================
//===========Hitomi module by gayatri============================
  function hitomiRequests($con,$sessionid) {
    $hitomiassignedtome = totalhitomiassignedtome($con,$sessionid);
    $hitomiassignedbyme = totalhitomiassignedbyme($con,$sessionid);
    $hitomifinalcomplete = totalhitomifinalcomplete($con,$sessionid);
    $allhitomi = $hitomiassignedtome + $hitomiassignedbyme + $hitomifinalcomplete;
    return $allhitomi;
  }
  function totalhitomiassignedtome($con,$sessionid) {
    $empid = $_SESSION['ERP_SESS_ID'];
    $fetch = mysqli_query($con,"SELECT x.hi_id FROM hi_tomi_details x, hi_tomi_resperson_data a WHERE  x.hi_id = a.hir_parentid AND a.hir_respersonid = '$empid' AND x.hi_status IN ('0','4')");
    $othrasstomereqs = mysqli_num_rows($fetch);
    return $othrasstomereqs;
  }
  function totalhitomiassignedbyme($con,$sessionid) {
    $empid = $_SESSION['ERP_SESS_ID'];
    $qhitom = mysqli_query($con,"SELECT hi_id FROM hi_tomi_details  WHERE  hi_status IN ('0','4') AND hi_raname = '$empid'");
    $othrassbymereqs = mysqli_num_rows($qhitom);
    return $othrassbymereqs;
  }
  function totalhitomifinalcomplete($con,$sessionid) {
    $empid = $_SESSION['ERP_SESS_ID'];
    $qhitom = mysqli_query($con,"SELECT hi_id FROM hi_tomi_details  WHERE  hi_status = '2' AND hi_raname = '$empid'");
    $othrfincompreqs = mysqli_num_rows($qhitom);
    return $othrfincompreqs;
  }
//end of Hitomi module=============================
//=================expense module===============
    function pnd_expbill_cnt($con,$sessionid){
      $url          = "expense/panel/billlist.php";
      $menuid       =  getMenuById($con, $url);
      $table        = 'exp_suplr_bill_entry';
      $field        = 'status';
      $field2       = 'stage_no';
      $crt_empid    = 'created_by';
      $historytable = 'exp_suplr_bill_entry_history_table';
      $ld           = gettotal_pendingcount($con,$table,$field,$field2,$menuid,'',$crt_empid,$historytable);
      return $ld[0];
    }
    function cntTotPenExp($con,$sessionid){
        $cntPenExp = totJournalExp($con,$sessionid)+cntPenExPmt($con,$sessionid)+cntHoldExPmt($con,$sessionid)+pnd_expbill_cnt($con,$sessionid);
        return $cntPenExp;
    }
    function cntTotPenExpPmt($con,$sessionid){
        $cntPenExppmt = cntPenExPmt($con,$sessionid)+cntHoldExPmt($con,$sessionid);
        return $cntPenExppmt;
    }
      function totJournalExp($con,$sessionid){
          $cntPenExppmt = cntPendExp($con,$sessionid)+cntRecheckExp($con,$sessionid);
          return $cntPenExppmt;
      }
    //journal
    function cntPendExp($con,$sessionid) {
        $cmm_emp = array('536');//287:pabitraks, 548:dasarathi pradhan
        $sid=$sessionid;
		if (in_array($sid, $cmm_emp)) {
          $adtn=" OR (y.`depthd_status`='1' AND y.`comm_emp_status`='0') ";
		}
        $cnt=0;
          $jexpqry = mysqli_query($con,"SELECT x.* FROM `exp_journal_entry` x ,`exp_journal_approval` y , `mstr_emp_type` z WHERE x.`employee_name`=z.`emp_id` AND x.`finl_aprvl`='0' AND x.`status`='1' AND z.`status`='1' AND x.`id`= y.`journal_id` AND ( ( y.`pro_co_status`='0' AND $sid=z.`prj_co` AND z.`emp_type`='0') or ( y.`depthd_status`='0' AND y.`pro_co_status`='1' AND $sid=z.`dept_head` AND z.`emp_type`='0' ) or ( y.`depthd_status`='0' AND $sid=z.`dept_head` AND z.`emp_type`='1') ".$adtn.") ORDER BY x.`id` desc");
          $cnt = mysqli_num_rows($jexpqry); 
          return $cnt;
    }
      function cntRecheckExp($con,$sessionid) {
          $sid=$sessionid;

          $exppmtqry = mysqli_query($con, "SELECT COUNT(id) AS cnt FROM `exp_journal_entry` WHERE `finl_aprvl`='3' AND `status`='1' AND `entered_by`='$sid'");
          $fetch=mysqli_fetch_object($exppmtqry);
          $cnt=$fetch->cnt;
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

  function collection_approver($con,$sessionid)
  {
    $all_approver = array();

    $where_fin = "status='1' AND id='910'";
    $where_com = "status='1' AND (id='584' OR id='910')";
    $where_final = "status='1' AND (id='1' OR id='12')";

    $fin_head = mysqli_query($con,"SELECT * FROM mstr_emp WHERE $where_fin"); // hesr.ref_id = 0 (old employee) hesr.ref_id != 0 (new)

    foreach ($fin_head as $key => $fin_approve) 
    {
      $all_approver['first_approver'][] = $fin_approve['id'];
    }
    // print_r($first_approver);

    $comm_head = mysqli_query($con,"SELECT * FROM mstr_emp WHERE $where_com");

    foreach ($comm_head as $key => $comm_approve) 
    {
      $all_approver['second_approver'][] = $comm_approve['id'];
    }
    // print_r($second_approver);

    $final_apr = mysqli_query($con,"SELECT * FROM mstr_emp WHERE $where_final");
    $third_approver = array();
    foreach ($final_apr as $key => $final_approve) 
    {

        $all_approver['third_approver'][] = $final_approve['id'];
    }

    return $all_approver;
  }
  
  function pmnt_assign_approver($con,$sessionid)
  {
    $pmnt_assign_appr = array();


    $where_fin = "status='1' AND id='94'";
    $where_com = "status='1' AND id='89'";
    $where_final = "status='1' AND (id='1' OR id='765')";

    $fin_head = mysqli_query($con,"SELECT * FROM mstr_emp WHERE $where_fin"); // hesr.ref_id = 0 (old employee) hesr.ref_id != 0 (new)

    foreach ($fin_head as $key => $fin_approve) 
    {
      $pmnt_assign_appr['first_approver'][] = $fin_approve['id'];
    }
    // print_r($first_approver);

    $comm_head = mysqli_query($con,"SELECT * FROM mstr_emp WHERE $where_com");

    foreach ($comm_head as $key => $comm_approve) 
    {
      $pmnt_assign_appr['second_approver'][] = $comm_approve['id'];
    }
    // print_r($second_approver);

    $final_apr = mysqli_query($con,"SELECT * FROM mstr_emp WHERE $where_final");
    $third_approver = array();
    foreach ($final_apr as $key => $final_approve) 
    {

        $pmnt_assign_appr['third_approver'][] = $final_approve['id'];
    }

    return $pmnt_assign_appr;
  }
  
  function bpr_PI_pending($con,$sessionid){

    $collec_apprv = collection_approver($con,$sessionid);
    $where_sts = '';

    if ( in_array($sessionid, $collec_apprv['first_approver']) ) 
    {
        $where_sts .= "WHERE (approve_status='0' OR approve_status='7') AND inv_no=''";
    }

    if ( in_array($sessionid, $collec_apprv['second_approver']) ) 
    {
        $where_sts .= "WHERE approve_status='1' ";                                        
    }

    if ( in_array($sessionid, $collec_apprv['third_approver']) ) 
    {
        $where_sts .= "WHERE approve_status='4' ";
    }



    $get_result = mysqli_query($con,"SELECT * FROM prj_billprint  ".$where_sts." ORDER BY `id` DESC");
    $get_billtotal = mysqli_num_rows($get_result);
    return $get_billtotal;

  }

   function bpr_EI_pending($con,$sessionid){

    $collec_apprv = collection_approver($con,$sessionid);
    $where_sts = '';

    if ( in_array($sessionid, $collec_apprv['first_approver']) ) 
    {
        $where_sts .= "WHERE approve_status='0' OR (approve_status='7' AND EI_inv_no='')";
    }

    if ( in_array($sessionid, $collec_apprv['second_approver']) ) 
    {
        $where_sts .= "WHERE approve_status='1' ";                                        
    }

    if ( in_array($sessionid, $collec_apprv['third_approver']) ) 
    {
        $where_sts .= "WHERE approve_status='4' ";
    }

    $get_result = mysqli_query($con,"SELECT * FROM prj_billprint_ei  ".$where_sts." ORDER BY id DESC");
    $get_billtotal = mysqli_num_rows($get_result);
    return $get_billtotal;

  }


  function bill_print($con,$sessionid){
    $bill_print_pi = bpr_PI_pending($con,$sessionid);
    $bill_print_ei = bpr_EI_pending($con,$sessionid);

    $gettotalpending = $bill_print_pi+$bill_print_ei; 

    return  $gettotalpending;

  }
  
  function cmc_bill_print_pi($con,$sessionid){
    $collec_apprv = collection_approver($con,$sessionid);
    $where_sts = '';
    if ( in_array($sessionid, $collec_apprv['first_approver']) ) 
    {
        $where_sts .= "WHERE approve_status='0' || (approve_status='7' AND inv_no='') AND bill_type='PI'";
    }
    if ( in_array($sessionid, $collec_apprv['second_approver']) ) 
    {
        $where_sts .= "WHERE approve_status='1' AND bill_type='PI'";
    }
    if ( in_array($sessionid, $collec_apprv['third_approver']) ) 
    {
        $where_sts .= "WHERE approve_status='4' AND bill_type='PI'";
    }
    $get_cmcresult = mysqli_query($con,"SELECT * FROM coll_cmc_billprint ".$where_sts." ORDER BY id DESC");

    $get_cmcbilltotal_pi = mysqli_num_rows($get_cmcresult);

    return $get_cmcbilltotal_pi;

  }

  function cmc_bill_print_ei($con,$sessionid){
    $collec_apprv = collection_approver($con,$sessionid);
    $where_sts = '';
    if ( in_array($sessionid, $collec_apprv['first_approver']) ) 
    {
        $where_sts .= "WHERE approve_status='0' || (approve_status='7' AND EI_inv_no='')";
    }
    if ( in_array($sessionid, $collec_apprv['second_approver']) ) 
    {
        $where_sts .= "WHERE approve_status='1' ";  
    }
    if ( in_array($sessionid, $collec_apprv['third_approver']) )
    {
        $where_sts .= "WHERE approve_status='4' ";
    }

    $get_cmcresult = mysqli_query($con,"SELECT * FROM coll_cmc_billprint_ei ".$where_sts."  ORDER BY id DESC");

    $get_cmcbilltotal_ei = mysqli_num_rows($get_cmcresult);

    return $get_cmcbilltotal_ei;

  }



  function cmc_bill_print($con,$sessionid){
    $cmc_bill_print_pi = cmc_bill_print_pi($con,$sessionid);
    $cmc_bill_print_ei = cmc_bill_print_ei($con,$sessionid);
    $gettotalpending = $cmc_bill_print_pi+$cmc_bill_print_ei; 

    return  $gettotalpending;

  }
  
  function deduction_map_EI_pending($con,$sessionid){
    $pmnt_assign_approver = pmnt_assign_approver($con,$sessionid);
    $where_sts = '';
    if ( in_array($sessionid, $pmnt_assign_approver['first_approver']) ) 
    {
        $where_sts .= " AND PEC.collection_approve='0' AND PEC.coll_appr_sts='1' ";
    }

    if ( in_array($sessionid, $pmnt_assign_approver['second_approver']) ) 
    {
        $where_sts .= " AND PEC.collection_approve='1' AND PEC.coll_appr_sts='1' ";
    }

    if ( in_array($sessionid, $pmnt_assign_approver['third_approver']) )
    {
        $where_sts .= " AND PEC.collection_approve='4' AND PEC.coll_appr_sts='1' ";
    }

    $paid_client = mysqli_query($con,"SELECT PEC.* 
                        FROM fin_payment_entry_collection AS PEC
                        LEFT JOIN fin_payment_entry AS fin_PE ON fin_PE.id=PEC.payent_id
                        WHERE fin_PE.pay_approval_stat='2' AND PEC.debtor_typ='12' ".$where_sts."
                        ORDER BY PEC.id DESC");
    $get_paid_client = mysqli_num_rows($paid_client);
    return $get_paid_client;
  }
  
  function collectiondpr($con,$sessionid){
    $ftchmstrdata = mysqli_query($con,"SELECT y.id as empID, y.fullname as name,z.loc_type FROM hr_employee_service_register x, mstr_emp y,hr_location z WHERE x.ref_id = 0 AND x.emp_name = y.id AND y.status='1' AND x.department_id='8' AND x.location_id=z.id AND z.loc_type='office' UNION (SELECT y.id as empID, x.emp_name as name,z.loc_type FROM hr_employee_service_register x, mstr_emp y,hr_location z WHERE x.ref_id <> 0 AND y.mstr_ref_id = x.ref_id AND y.status='1' AND x.department_id='8' AND x.location_id=z.id AND z.loc_type='office')");
    while($rows = mysqli_fetch_object($ftchmstrdata))
    {
    $get_data[] = $rows->empID;
    } 
    if(in_array($sessionid,$get_data))
        {
        $result = mysqli_query($con,"SELECT * FROM `coll_dpr` WHERE `by_Approve_ID`='' AND `status`!='2' GROUP BY `dpr_date`,`created_by` ORDER BY `id` DESC"); 
        }
     $rowcount = mysqli_num_rows($result);
     return $rowcount;

   }
  
  function collectiondprprblm($con,$sessionid){ 
    $ftchmstrdata = mysqli_query($con,"SELECT y.id as empID, y.fullname as name,z.loc_type FROM hr_employee_service_register x, mstr_emp y,hr_location z WHERE x.ref_id = 0 AND x.emp_name = y.id AND y.status='1' AND x.department_id='8' AND x.location_id=z.id AND z.loc_type='office' UNION (SELECT y.id as empID, x.emp_name as name,z.loc_type FROM hr_employee_service_register x, mstr_emp y,hr_location z WHERE x.ref_id <> 0 AND y.mstr_ref_id = x.ref_id AND y.status='1' AND x.department_id='8' AND x.location_id=z.id AND z.loc_type='office')");
    while($rows = mysqli_fetch_object($ftchmstrdata))
    {
    $get_data[] = $rows->empID;
    }   
    if(in_array($sessionid,$get_data))
       {     
        $result = mysqli_query($con,"SELECT coll_dpr.*,coll_dpr.id as xid,coll_dpr_problem.*,coll_dpr_prblm_dtls.*,coll_dpr_problem.id as prblmid,coll_dpr_problem.status as sstatus FROM coll_dpr  LEFT JOIN coll_dpr_problem ON coll_dpr.id = coll_dpr_problem.dpr_id LEFT JOIN coll_dpr_prblm_dtls ON coll_dpr.id = coll_dpr_prblm_dtls.dpr_id WHERE `coll_dpr`.`prjproblemss`!='' AND coll_dpr_problem.status='0' GROUP BY coll_dpr.dpr_date, coll_dpr.created_on ORDER BY coll_dpr.dpr_date DESC"); 
       }elseif($sessionid){
        $result = mysqli_query($con,"SELECT * FROM `coll_dpr_problem`  WHERE status='2' AND raised_by='".$sessionid."' GROUP BY dpr_id ORDER BY created_on DESC"); 
       }
     $rowcount = mysqli_num_rows($result);
     return $rowcount;
    } 
   
    function collectiondprallpending($con,$sessionid){
      $sumtotals = collectiondpr($con,$sessionid)+collectiondprprblm($con,$sessionid);
      return $sumtotals;
    }
  
 function colltotalpending($con,$sessionid)
  {
    $collec_apprv = collection_approver($con,$sessionid);
    $pmnt_assign_apprv = pmnt_assign_approver($con,$sessionid);

    $bill_print = 0;
    $cmc_bill_print = 0;
    $deduction_map_EI = 0;
    $gettotalpending = 0;

    if ( in_array($sessionid, $collec_apprv['first_approver']) ) 
    {
        $bill_print = bill_print($con,$sessionid);

        $cmc_bill_print = cmc_bill_print($con,$sessionid);
    }

    if ( in_array($sessionid, $collec_apprv['second_approver']) ) 
    {
        $bill_print = bill_print($con,$sessionid);

        $cmc_bill_print = cmc_bill_print($con,$sessionid);                                        
    }

    if ( in_array($sessionid, $collec_apprv['third_approver']) ) 
    {
        $bill_print = bill_print($con,$sessionid);

        $cmc_bill_print = cmc_bill_print($con,$sessionid);
    }

    

    if ( in_array($sessionid, $pmnt_assign_apprv['first_approver']) ) 
    {
        $deduction_map_EI = deduction_map_EI_pending($con,$sessionid);
    }

    if ( in_array($sessionid, $pmnt_assign_apprv['second_approver']) ) 
    {
        $deduction_map_EI = deduction_map_EI_pending($con,$sessionid);
    }

    if ( in_array($sessionid, $pmnt_assign_apprv['third_approver']) )
    {
        $deduction_map_EI = deduction_map_EI_pending($con,$sessionid);
    }

    $collectiondpr=collectiondprallpending($con,$sessionid);

    $gettotalpending = $bill_print+$cmc_bill_print+$deduction_map_EI+$collectiondpr;

    return  $gettotalpending;
  }

  // End of collection Section......

// project section start
 function order($con){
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

 }

 function venderassign($con){
  $fstapp = array("90");
  $sendapp = array("202","53","16");

  $session_id = $_SESSION['ERP_SESS_ID'];

  if(in_array($session_id, $fstapp)){
  $getvassign = mysqli_query($con,"SELECT x.*, y.`pname`,z.`id` as ord,a.`spname`,b.vendor_name FROM `prj_vendor_assign` x, `prj_order` z, `prj_project` y, `prj_subproject` a,`prj_vendor` b WHERE  z.`id` = x.project_id AND z.`project_name` = y.`id` AND x.`spj_id` = a.`id` AND x.`vendor_id`=b.`id` AND x.first_stage_aprrove='0' AND x.second_stage_aprrove='0'  ORDER BY x.`id` DESC");
  $get_vanass = mysqli_num_rows($getvassign);
  return $get_vanass;
  }
  else if(in_array($session_id, $sendapp)){
  $getvassign = mysqli_query($con,"SELECT x.*, y.`pname`,z.`id` as ord,a.`spname`,b.vendor_name FROM `prj_vendor_assign` x, `prj_order` z, `prj_project` y, `prj_subproject` a,`prj_vendor` b WHERE  z.`id` = x.project_id AND z.`project_name` = y.`id` AND x.`spj_id` = a.`id` AND x.`vendor_id`=b.`id` AND x.first_stage_aprrove='1' AND x.second_stage_aprrove='0'   ORDER BY x.`id` DESC");

  $get_vanass = mysqli_num_rows($getvassign);
  return $get_vanass;
 }
 }

 function bomapproval($con){
  $fstapp = array("16");
  $sendapp = array("1");

  $session_id = $_SESSION['ERP_SESS_ID'];

  if(in_array($session_id, $fstapp)){
  $getboma = mysqli_query($con,"SELECT x.`pname`,a.`spname`,z.`created_on`,z.`id`,z.first_aprv_status,z.second_aprv_status FROM `prj_project` x , `prj_order` y, `prj_bill_material` z, `prj_subproject` a WHERE z.`project_name` = y.`id` AND y.`project_name` = x.`id` AND z.`sub_id` = a.`id` AND z.`status` ='1' AND z.`purchase_status` = '1' AND z.`first_aprv_status` = '0' AND z.`second_aprv_status` = '0' ORDER BY z.`id` DESC");
  $get_bomapp = mysqli_num_rows($getboma);
  return $get_bomapp;
  }
  else if(in_array($session_id, $sendapp)){
  $getboma = mysqli_query($con,"SELECT x.`pname`,a.`spname`,z.`created_on`,z.`id`,z.first_aprv_status,z.second_aprv_status FROM `prj_project` x , `prj_order` y, `prj_bill_material` z, `prj_subproject` a WHERE z.`project_name` = y.`id` AND y.`project_name` = x.`id` AND z.`sub_id` = a.`id` AND z.`status` ='1' AND z.`purchase_status` = '1' AND z.`first_aprv_status` = '1' AND z.`second_aprv_status` = '0' ORDER BY z.`id` DESC");

  $get_bomapp = mysqli_num_rows($getboma);
  return $get_bomapp;
 }
 }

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

  $getbms = mysqli_query($con,"SELECT x.*,y.pname,x.id as tid FROM `prj_manpower_tow` x , `prj_project` y WHERE x.project_id = y.id AND y.`ptype` IN ('EPC','Corporate','RESCO') AND x.status='1' AND x.first_stage_aprrove='0' AND x.sec_stage_approve='0' ORDER BY x.`id`");
   $get_bmst = mysqli_num_rows($getbms);

  return $get_bmst;
  }
  else if(in_array($session_id, $sendapp)){
  $getbms = mysqli_query($con,"SELECT x.*,y.pname,x.id as tid FROM `prj_manpower_tow` x , `prj_project` y WHERE x.project_id = y.id AND y.`ptype` IN ('EPC','Corporate','RESCO') AND x.status='1' AND x.first_stage_aprrove='1' AND x.sec_stage_approve='0' ORDER BY x.`id`");

$get_bmst = mysqli_num_rows($getbms);
  return $get_bmst;
 }

 }

 function localpur($con){
  $fstapp = array("90","615","624");
  $sendapp = array("1");

  $session_id = $_SESSION['ERP_SESS_ID'];

  if(in_array($session_id, $fstapp)){

  $getloc = mysqli_query($con,"SELECT x.*,y.fullname,z.pname,c.spname FROM `prj_local_purchase` x, `mstr_emp` y, `prj_project` z,  `prj_order` b, `prj_subproject` c WHERE x.placed_by = y.id AND x.project_name = b.id AND b.project_name = z.id AND x.sp_id = c.id  AND x.`project_type` = 'EPC' AND x.status='1' AND  x.first_stage_aprrove='0' AND x.second_stage_aprrove='0' ORDER BY x.`id`");
   $getlocp = mysqli_num_rows($getloc);

  return $getlocp;
  }
  else if(in_array($session_id, $sendapp)){
  $getloc = mysqli_query($con,"SELECT x.*,y.fullname,z.pname,c.spname FROM `prj_local_purchase` x, `mstr_emp` y, `prj_project` z,  `prj_order` b, `prj_subproject` c WHERE x.placed_by = y.id AND x.project_name = b.id AND b.project_name = z.id AND x.sp_id = c.id  AND x.`project_type` = 'EPC' AND x.status='1' AND x.first_stage_aprrove='1' AND x.second_stage_aprrove='0' ORDER BY x.`id`");

$getlocp = mysqli_num_rows($getloc);
  return $getlocp;
 }

 }



 function subbms($con){
  $fstapp = array("16");
  $sendapp = array("202");

  $session_id = $_SESSION['ERP_SESS_ID'];

  if(in_array($session_id, $fstapp)){
  $getbms = mysqli_query($con,"SELECT x.*,y.pname,x.id as tid FROM `prj_manpower_tow` x , `prj_project` y,prj_sub_bms z  WHERE x.project_id = y.id AND y.`ptype` IN ('EPC','Corporate','RESCO') AND x.status='1'  AND x.project_id = z.project_id AND x.sproject_id = z.sproject_id AND x.first_stage_aprrove='1' AND x.sec_stage_approve='1' AND x.sub_first_stage_aprrove='0' AND x.sub_sec_stage_approve='0' group by  z.sproject_id ORDER BY x.`id`");
  $get_bmst = mysqli_num_rows($getbms);
  return $get_bmst;
  }
  else if(in_array($session_id, $sendapp)){
   $getbms = mysqli_query($con,"SELECT x.*,y.pname,x.id as tid FROM `prj_manpower_tow` x , `prj_project` y,prj_sub_bms z  WHERE x.project_id = y.id AND y.`ptype` IN ('EPC','Corporate','RESCO') AND x.status='1'  AND x.project_id = z.project_id AND x.sproject_id = z.sproject_id AND x.first_stage_aprrove='1' AND  x.sec_stage_approve='1' AND x.sub_first_stage_aprrove='1' AND x.sub_sec_stage_approve='0' group by  z.sproject_id ORDER BY x.`id`");
  $get_bmst = mysqli_num_rows($getbms);
  return $get_bmst;
 }

 }

function epsreq($con){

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
      $menuurl="project/panel/Requisition/epc_reqlist_aproval.php";
      $menuid=getMenuById($con,$menuurl);
      $query = "SELECT x.`id`,x.`sp_id`,x.`placed_by`, y.`pname`,z.`spname`, c.`sub_bms`,c.`alias_name`,a.`approve`,y.id as pid,a.`current_stage`,m.`fullname` FROM `prj_requisition` x, `prj_req_approval` a, `prj_project` y, `prj_subproject` z, `prj_order` b, `prj_sub_bms` c, `mstr_emp` m WHERE x.`unique_id` = a.`unique_id` AND x.`project_name` = b.`id` AND x.`sub_work` = c.`id` AND b.`project_name` = y.`id` AND x.`sp_id` = z.`id` AND x.placed_by = m.id AND x.`project_type` = 'EPC' AND a.`approve` IN ('0','2') ORDER BY x.`id` DESC";
      $result = mysqli_query($con,$query);
      $cntapprvrs = 0;
      while($fetchp=mysqli_fetch_object($result)){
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
        //if (in_array($sessionid, $approvers_array) && ($approve == 0 || $approve == 2)) {
        if (in_array($sessionid, $approvers_array)) {
          //$cntapprvrs += count($approvers_array);
          $cntapprvrs++;
        }
        
        
      }
      return $cntapprvrs;
}

function ofcreq($con){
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
      $menuurl="project/panel/Requisition/ofc_req_approve.php"; //- office requisition list page
      $menuid=getMenuById($con,$menuurl);
      $query = "SELECT x.`unique_id`,x.`reqno`,x.`req_date`,x.`id` as req_id, y.`pname`,z.`spname`, c.`sub_bms`,a.`approve`,y.id as pid,a.`current_stage`,x.`sp_id`,x.`created_on`,x.placed_by FROM `prj_requisition` x, `prj_req_approval` a, `prj_project` y, `prj_subproject` z, `prj_sub_bms` c WHERE x.`unique_id` = a.`unique_id` AND x.`sub_work` = c.`id` AND x.`project_name` = y.`id` AND x.`sp_id` = z.`id` AND a.`approve` IN ('0','2') AND x.`project_type` = 'Office' ORDER BY x.`created_on` DESC";
      $result = mysqli_query($con,$query);
      $cntapprvrs = 0;
      while($fetchp=mysqli_fetch_object($result)){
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

function proc($con){
    $sumtotal = epsreq($con)+ofcreq($con);
    return $sumtotal;
}

///===ORDER RECEIPT UPDATE start======
function orderRrecipt_pending($con){
    $sessionid = $_SESSION['ERP_SESS_ID'];
    $menuurl='project/panel/mange_orderRececipt/pending_orderRecipt_updt.php';
    $menuid=getMenuById($con,$menuurl);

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
    while($fetch = $statement->fetch_object()){
        $main_id = $fetch->id;
        $project_id = $fetch->prj_id;
        $sub_project_id= $fetch->subprj_id;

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
        }else {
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
        $approver =  checkbutton($con, $menuid, $stage_no, $approval_status, $project_id, $sub_project_id, $deptid, "", $histrytable='', $history_fornid='', $main_id='', $histry_apvlid='', $histry_act_status='', $created_by);

        $approvers_array = explode(",", $approver);
        if (in_array($sessionid, $approvers_array) && ($approval_status == 0 || $approval_status == 2)) {
            $cntapprvrs ++;
        }
        
    }
    return $cntapprvrs;
}

function orderRrecipt_hold($con){
    $sessionid=$_SESSION['ERP_SESS_ID']; 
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
function orderRreciptUpdate($con){
    $all_cunt = orderRrecipt_pending($con)+orderRrecipt_hold($con);
    return $all_cunt;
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

    function adtnlvendr($con){

      $fstapp = array("90");
      $sendapp = array("16");

      $session_id = $_SESSION['ERP_SESS_ID'];

      if(in_array($session_id, $fstapp)){
          $getvend = mysqli_query($con,"SELECT * FROM `prj_adtnl_rate_rqst` WHERE `stg1_approve` = '0' AND `stg2_approve` = '0'AND `status` = '1' ORDER BY `id` DESC");
          $getvendt = mysqli_num_rows($getvend);
          return $getvendt;
      }
  else if(in_array($session_id, $sendapp)){
   $getvend = mysqli_query($con,"SELECT *  FROM `prj_adtnl_rate_rqst` WHERE `stg1_approve` = '1' AND `stg2_approve` = '0'AND `status` = '1' ORDER BY `id` DESC");
  $getvendt = mysqli_num_rows($getvend);
  return $getvendt;
 }

 }
 function rglrvendr($con){

  $fstapp = array("90");
  $sendapp = array("16");

  $session_id = $_SESSION['ERP_SESS_ID'];

  if(in_array($session_id, $fstapp)){
  $getvend = mysqli_query($con,"SELECT * FROM `prj_rate_rqst_regular` WHERE `stg1_approve` = '0' AND `stg2_approve` = '0'AND `status` = '1' ORDER BY `id` DESC");
  $getvendt = mysqli_num_rows($getvend);
  return $getvendt;
  }
  else if(in_array($session_id, $sendapp)){
   $getvend = mysqli_query($con,"SELECT *  FROM `prj_rate_rqst_regular` WHERE `stg1_approve` = '1' AND `stg2_approve` = '0'AND `status` = '1' ORDER BY `id` DESC");
  $getvendt = mysqli_num_rows($getvend);
  return $getvendt;
 }

 }
 function vendor($con){
    $sumtotals = rglrvendr($con)+adtnlvendr($con);
    return $sumtotals;
}

 function vendorapp($con){
 $fstapp = array("82");
  $sendapp = array("1");
  $session_id = $_SESSION['ERP_SESS_ID'];
  if(in_array($session_id, $fstapp)){
  $getvendor = mysqli_query($con,"SELECT x.*,y.vendor_name FROM `prj_credit_lmt_vndr` x , `prj_vendor` y WHERE x.vndr_id = y.id AND x.status ='1' AND x.`is_approve` = '0' AND x.`second_is_approve` = '0' ORDER BY x.`id` DESC");
  $getvendort = mysqli_num_rows($getvendor);
  return $getvendort;
  }
  else if(in_array($session_id, $sendapp)){
  $getvendor = mysqli_query($con,"SELECT x.*,y.vendor_name FROM `prj_credit_lmt_vndr` x , `prj_vendor` y WHERE x.vndr_id = y.id AND x.status ='1' AND x.`is_approve` = '1' AND x.`second_is_approve` = '0' ORDER BY x.`id` DESC");
  $getvendort = mysqli_num_rows($getvendor);
  return $getvendort;
  }
 }

function supplyapp($con){
 $fstapp = array("82");
  $sendapp = array("1");
    $session_id = $_SESSION['ERP_SESS_ID'];
  if(in_array($session_id, $fstapp)){
  $getsupply = mysqli_query($con,"SELECT x.*,y.supplier_name FROM `prj_credit_lmt_suplr` x , `prj_supplier` y WHERE x.suplr_id = y.id AND x.status ='1' AND x.`is_approve` = '0' AND  x.`second_is_approve` = '0' ORDER BY x.`id` DESC");
  $getsupplyt = mysqli_num_rows($getsupply);
  return $getsupplyt;
  }
  else if(in_array($session_id, $sendapp)){
  $getsupply = mysqli_query($con,"SELECT x.*,y.supplier_name FROM `prj_credit_lmt_suplr` x , `prj_supplier` y WHERE x.suplr_id = y.id AND x.status ='1' AND x.`is_approve` = '1' AND  x.`second_is_approve` = '0' ORDER BY x.`id` DESC");
  $getsupplyt = mysqli_num_rows($getsupply);
  return $getsupplyt;
  }
 }

 function employe($con){
  $fstapp = array("82");
  $sendapp = array("1");
  $session_id = $_SESSION['ERP_SESS_ID'];
  if(in_array($session_id, $fstapp)){
  $getemploye = mysqli_query($con,"SELECT * FROM `prj_credit_lmt_empl` WHERE status ='1' AND `is_approve` = '0' AND `second_is_approve` = '0' GROUP BY `unique_id`  ORDER BY `id` DESC");
  $getemployet = mysqli_num_rows($getemploye);
  return $getemployet;
  }
  if(in_array($session_id, $sendapp)){
  $getemploye = mysqli_query($con,"SELECT * FROM `prj_credit_lmt_empl`  WHERE status ='1' AND `is_approve` = '1' AND `second_is_approve` = '0' GROUP BY `unique_id` ORDER BY `id` DESC");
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
  $crlimit = vendorapp($con)+supplyapp($con)+employe($con);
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
        $result = mysqli_query($con,"SELECT x.`id`, x.`req_no`,x.`date_req`, y.`pname`,z.`spname`, c.`sub_bms`, d.`fullname`, e.`vendor_name`, f.`inventory_name`,x.`created_on`,x.`first_stage_aprrove` FROM `prj_material_rqst` x, `prj_project` y, `prj_subproject` z, `prj_sub_bms` c, `mstr_emp` d, `prj_vendor` e, `prj_inventory` f WHERE x.`prj_id` = y.`id` AND x.`bms` = c.`id` AND x.`sp_id` = z.`id` AND x.`req_by` = d.`id` AND x.`vndr_id` = e.`id` AND x.`godown` = f.`id` AND x.`first_stage_aprrove`='0' ORDER BY x.`created_on` DESC");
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
        $result = mysqli_query($con,"SELECT x.`id`, x.`min_no`,x.`created_on`, y.`pname`,z.`spname`, e.`vendor_name`, f.`inventory_name` ,x.`first_stage_aprrove` FROM `prj_mtrl_issue` x, `prj_project` y, `prj_subproject` z, `prj_vendor` e, `prj_inventory` f WHERE x.`prj_id` = y.`id` AND x.`sp_id` = z.`id` AND x.`vndr_nm` = e.`id` AND x.`godown` = f.`id` AND x.`first_stage_aprrove`='0' AND x.`rcvd_by`='".$_SESSION['ERP_SESS_ID']."' ORDER BY x.`created_on` DESC");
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
         $result = mysqli_query($con,"SELECT x.`pmr_no`,x.`date_req`, y.`pname`,z.`spname`, d.`fullname`, e.`vendor_name`, f.`sub_bms`,x.`first_stage_aprrove` FROM `prj_mtrl_rtrn_gdwn` x, `prj_project` y, `prj_subproject` z, `mstr_emp` d, `prj_vendor` e, `prj_sub_bms` f, prj_inventory inv WHERE x.`prj_id` = y.`id` AND x.`sp_id` = z.`id` AND x.`vndr_id` = e.`id` AND x.`bms` = f.`id` AND x.`rspn_by_id` = d.`id`  AND x.`first_stage_aprrove`='0' AND x.`godown_id`=inv.`id` AND inv.`godown_incharge`='".$_SESSION['ERP_SESS_ID']."' ORDER BY x.`created_on` DESC");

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
function projectdpr($con) {
  $sum= 0;
 $data_forpm = mysqli_query($con, "SELECT d.`fullname`, p.`project_manager` as pmID,r.* FROM `mstr_emp` d, `prj_project` a, `prj_subproject` c ,`prj_manpower` p, `prj_order` q,`prj_dpr` r  WHERE   p.`prj_id` = q.`id`  AND p.`project_manager` = d.`id` AND q.`project_name` = a.`id` AND p.`project_manager`='".$_SESSION['ERP_SESS_ID']."' AND a.`id`=r.`projectID` AND r.`status`='0' GROUP BY r.`created_by`,r.`dpr_date`,p.`project_manager`");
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
      $getdatadetls = mysqli_query($con, "SELECT d.`fullname`, p.`project_manager` as pmID,r.* FROM `mstr_emp` d, `prj_project` a, `prj_subproject` c ,`prj_manpower` p, `prj_order` q,`prj_dpr` r  WHERE   p.`prj_id` = q.`id`  AND p.`project_manager` = d.`id` AND q.`project_name` = a.`id` AND p.`project_manager`='".$_SESSION['ERP_SESS_ID']."' AND a.`id`=r.`projectID` AND r.`status`='0' GROUP BY r.`created_by`,r.`dpr_date`,p.`project_manager`");
        $total_results = mysqli_num_rows($getdatadetls);
    } 
    if (in_array($_SESSION['ERP_SESS_ID'], $get_data)) {
        $result = mysqli_query($con, "SELECT * FROM `prj_dpr` WHERE `by_Approve_ID`='' AND `status`='4' GROUP BY `dpr_date`,`created_by` ORDER BY `id` DESC");
        $total_resultss = mysqli_num_rows($result);
    }

     $sum=$total_resultss+$total_results;
     return $sum;
}
function projectdprprblm($con,$sessionid){ 

$ftchmstrdata = mysqli_query($con,"SELECT y.id as empID, y.fullname as name,z.loc_type FROM hr_employee_service_register x, mstr_emp y,hr_location z WHERE x.ref_id = 0 AND x.emp_name = y.id AND y.status='1' AND x.department_id='6' AND x.location_id=z.id AND z.loc_type='office' UNION (SELECT y.id as empID, x.emp_name as name,z.loc_type FROM hr_employee_service_register x, mstr_emp y,hr_location z WHERE x.ref_id <> 0 AND y.mstr_ref_id = x.ref_id AND y.status='1' AND x.department_id='6' AND x.location_id=z.id AND z.loc_type='office')");
while($rows = mysqli_fetch_object($ftchmstrdata))
{
$get_data[] = $rows->empID;
}   
 if(in_array($_SESSION['ERP_SESS_ID'],$get_data))
       {     
        $result = mysqli_query($con,"SELECT prj_dpr.*,prj_dpr.id as xid,prj_dpr_problem.*,prj_dpr_prblm_dtls.*,prj_dpr_problem.id as prblmid,prj_dpr_problem.status as sstatus FROM prj_dpr  LEFT JOIN prj_dpr_problem ON prj_dpr.id = prj_dpr_problem.dpr_id LEFT JOIN prj_dpr_prblm_dtls ON prj_dpr.id = prj_dpr_prblm_dtls.dpr_id WHERE `prj_dpr`.`prjproblems`!='' AND prj_dpr_problem.status='0' GROUP BY prj_dpr.dpr_date, prj_dpr.created_on ORDER BY prj_dpr.dpr_date DESC"); 
       }
     $rowcount = mysqli_num_rows($result);
     return $rowcount;
   } 
 function projectdprallpending($con){
    $sumtotals = projectdpr($con,$sessionid)+projectdprprblm($con,$sessionid);
    return $sumtotals;
    }

 function projectadjwork($con) {  /// clients 28-06-23
$url = "project/panel/all_approval_job_order_list.php";
$getmenuid = mysqli_query($con, "SELECT * FROM master_menu WHERE menu_link LIKE '".$url."'");
$getmenid = mysqli_fetch_object($getmenuid);
$menuid = $getmenid->id;
$approvalmatrix = mysqli_query($con, "SELECT * FROM module_approval_matrix WHERE  menu_id = '".$menuid."'");
$approvaldetails = mysqli_fetch_object($approvalmatrix);
$parentid = $approvaldetails->id;
$search_stage = mysqli_query($con, "SELECT * FROM module_approval_matrix_details WHERE parent_id = '$parentid'");
$totalapprovalstage = mysqli_num_rows($search_stage);
$total =  gettotal_pendingcount($con,'prj_adj_job_dpr_work','status','currentapprovalstage',$menuid,$_SESSION['ERP_SESS_ID'],'','','','subprj_id');
return $total[0];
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
$adtnlvendr=adtnlvendr($con);
$rglrvendr=rglrvendr($con);
$vndrrr=$adtnlvendr+$rglrvendr;
$draw = draw($con,$drawapp);
$creditl = criditlimit($con);
$villqty = villqty($con);
$prjvaluation = prjvaluation($con);
$matreqst = matreqst($con);
$matissue = matissue($con);

$matgodown = matrtn_godown($con);
$matsupplier = matrtn_sup($con);
$matstore_dispatch = matstore_dispatch($con);
$orderdetails = order($con);
$venderassign =venderassign($con);
$bomapproval = bomapproval($con);
$localpur = localpur($con);
$projectdprallpending=projectdprallpending($con);
$projectadjwork=projectadjwork($con);

$orderRrecipt_pen = orderRrecipt_pending($con); // --order receipt update pending
$orderRrecipt_hold1 = orderRrecipt_hold($con);// --order receipt update hold 
$orderRreciptUpdt_all = $orderRrecipt_pen+$orderRrecipt_hold1;

$getprotot = $job_order+$bms+$subbms+$proc+$vendr+$projectdprallpending+$adtnlvendr+$rglrvendr+$draw+$creditl+$villqty+$prjvaluation+$matreqst+$job_ordercan+$matissue+$matgodown+$matsupplier+$matstore_dispatch+$orderdetails+$venderassign+$bomapproval+$localpur+$projectadjwork+$orderRreciptUpdt_all;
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


  //code to check attendance processing of a month.....start
												    $ftchatdmonth = mysqli_query($con,"SELECT id,fyear, fmonth FROM hr_attendance_appr_details WHERE (hr_actn='0' OR hr_actn='1') AND (f_actn='0' OR f_actn='1') AND (m_actn='0' OR m_actn='1') ORDER BY id DESC LIMIT 1");
													$ftchatdmonthrw = mysqli_num_rows($ftchatdmonth);
													$ftchatdmonthrs = mysqli_fetch_object($ftchatdmonth);

													if($ftchatdmonthrw > 0 && $ftchatdmonthrs->id != NULL && $ftchatdmonthrs->fyear != NULL && $ftchatdmonthrs->fmonth !=NULL )
                                                        {
														$month = $ftchatdmonthrs->fyear.'-'.$ftchatdmonthrs->fmonth;
														//echo $month;
													$date = new DateTime($month);
													$date->modify('first day of next month');


														$ldt = $date->format('Y-m-d');
													}
													else{
														$ldt = '2020-12-31';
													}



   $emp_dtl = array($loc_id,$loc_type,$dept_id,$hlevel, $mstrdatasite,$ldt);

  return $emp_dtl;
  }
            $result = emp_details($con,$sessionid);
            $loc_ids =$result[0];
            $loc_typs =$result[1];
            $depts = $result[2];
            $h_levels =$result[3];
            $repo_prsns =$result[4];
            $ldtt =$result[5];


//ADDED BY SMITA.... START
function ttl_odaprv($con,$sessionid)
	{
		if(isset($sessionid)){
		$cntpendingaprv = mysqli_query($con,"SELECT h.*, m.fullname, k.dept_name, l.lname FROM `hr_employee_service_register` r, `hr_outstation_duty` h, `mstr_emp` m, `hr_department` k, `hr_location` l WHERE r.ref_id = m.`mstr_ref_id` AND r.`id`=h.`emp_srvc_reg_id` AND m.`id`=h.`p_name` AND h.dept_id=k.id AND h.location_id=l.id AND date(h.intime) > (SELECT (IF ((SELECT COUNT(*) FROM `hr_attendance_monthly_details`a, `hr_attendance_appr_details` b WHERE a.unique_id=b.hamd_req_id AND a.`mstr_id`=h.`p_name` GROUP BY b.hamd_req_id DESC LIMIT 1)>0, (SELECT LAST_DAY(CONCAT(a.`pyear`,'-',a.`pmonth`,'-01')) AS dater FROM `hr_attendance_monthly_details`a, `hr_attendance_appr_details` b WHERE a.unique_id=b.hamd_req_id AND a.`mstr_id`=h.`p_name` GROUP BY b.hamd_req_id ORDER BY b.id DESC LIMIT 1), ('2021-01-01') ))AS ldt) AND r.`reporting_person`='$sessionid' AND h.`od_status`='Pending'");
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
		$cntpendingaprvoutod = mysqli_query($con,"SELECT h.*, m.fullname, k.dept_name, l.lname FROM `hr_employee_service_register` r, `hr_outstation_duty` h, `mstr_emp` m, `hr_department` k, `hr_location` l  WHERE r.ref_id = m.`mstr_ref_id` AND r.`id`=h.`emp_srvc_reg_id` AND m.`id`=h.`p_name` AND h.dept_id=k.id AND h.location_id=l.id AND date(h.intime) > (SELECT
 (IF
  ((SELECT COUNT(*) FROM `hr_attendance_monthly_details`a, `hr_attendance_appr_details` b WHERE a.unique_id=b.hamd_req_id AND a.`mstr_id`=h.`p_name` GROUP BY b.hamd_req_id DESC LIMIT 1)>0,
   (SELECT LAST_DAY(CONCAT(a.`pyear`,'-',a.`pmonth`,'-01')) AS dater FROM `hr_attendance_monthly_details`a, `hr_attendance_appr_details` b WHERE a.unique_id=b.hamd_req_id AND a.`mstr_id`=h.`p_name` GROUP BY b.hamd_req_id ORDER BY b.id DESC LIMIT 1),
   ('2021-01-01')
  ))AS ldt) AND r.`reporting_person`='$sessionid' AND h.`outtime_status`='Pending'");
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
		$cntpendingaprvcl = mysqli_query($con,"SELECT x.*, y.fullname, k.dept_name, l.lname, h.is_apprv FROM `hr_outstation_duty` x, `hr_employee_service_register` g, `mstr_emp` y,`hr_department` k,`hr_location` l,`hr_outstation_duty_addnl_cl` h WHERE g.`reporting_person` = '$sessionid' AND x.p_name=y.id AND x.dept_id=k.id AND g.id = x.emp_srvc_reg_id AND x.location_id=l.id  AND  h.row_id=x.id AND date(x.intime) > (SELECT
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
function ttl_odleaveaprvhr($con,$sessionid)
	{
		if(isset($sessionid)){
		$cntpendingaprvclhr = mysqli_query($con,"SELECT x.*, y.fullname, k.dept_name, l.lname, h.is_apprv FROM `hr_outstation_duty` x,`mstr_emp` y,`hr_department` k,`hr_location` l, hr_outstation_duty_addnl_cl h WHERE x.p_name=y.id AND x.dept_id=k.id AND x.location_id=l.id AND h.row_id=x.id AND date(x.(intime)) >(SELECT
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
// 		$cntpendingaprvmanp = mysqli_query($con,"SELECT x.*, y.dept_name FROM `hr_manpower_requisition` x, `hr_department` y WHERE x.`dept_id` = y.`id` AND x.apprv_status = 'Pending' AND x.aprove_stage = 0");
// 		//echo "SELECT COUNT(*) as cnt FROM `hr_outstation_duty` h, `hr_employee_service_register` r, `mstr_emp` m WHERE r.ref_id = m.`mstr_ref_id` AND r.`id`=h.`emp_srvc_reg_id` AND m.`id`=h.`p_name` AND r.`reporting_person`='$sessionid' AND h.`od_status`='Pending'";
// 		$pendingaprvrwcntmanp = mysqli_num_rows($cntpendingaprvmanp);
// 		} else {
// 		$pendingaprvrwcntmanp = 0;
// 		}
// 		return $pendingaprvrwcntmanp;
// }

 // Added by Sanjay (Start)
function ttl_manpreqaprv($con,$sessionid){
   $url = 'hr/managemanpower_approvallist_new.php';
   $menuid = getMenuById($con,$url);
   $cntpendingaprvmanp = gettotal_pendingcount($con,'hr_manpower_requisition','apprv_status','aprove_stage',$menuid,'','req_meb_id','hr_manpowerreq_message');
    $pendingaprvrwcntmanp = $cntpendingaprvmanp[0];
    return $pendingaprvrwcntmanp;
}

function ttl_cancelmanpreqaprv($con,$sessionid){
   $url = 'hr/recruiter_assignment.php';
   $menuid = getMenuById($con,$url);
   $cntcancelpendingaprvmanp = gettotal_pendingcount($con,'manpower_recruiter_assignment','cancel_aprval_status','stage_no',$menuid,'','cancel_by','mnpwr_recruiter_assn_hstry');
    $cancelpendingaprvrwcntmanp = $cntcancelpendingaprvmanp[0];

    return $cancelpendingaprvrwcntmanp;
}
 // Added by Sanjay (End)


function ttl_manpreqaprv2($con,$sessionid){
  if($sessionid == '1'){
		$cntpendingaprvmanp = mysqli_query($con,"SELECT x.*, y.dept_name FROM `hr_manpower_requisition` x, `hr_department` y WHERE x.`dept_id` = y.`id` AND x.apprv_status = 'Pending' AND x.aprove_stage = 1");
		//echo "SELECT COUNT(*) as cnt FROM `hr_outstation_duty` h, `hr_employee_service_register` r, `mstr_emp` m WHERE r.ref_id = m.`mstr_ref_id` AND r.`id`=h.`emp_srvc_reg_id` AND m.`id`=h.`p_name` AND r.`reporting_person`='$sessionid' AND h.`od_status`='Pending'";
		$pendingaprvrwcntmanp = mysqli_num_rows($cntpendingaprvmanp);
		} else {
		$pendingaprvrwcntmanp = 0;
		}
		return $pendingaprvrwcntmanp;
}
function ttl_manpreqaprvtotal($con,$sessionid){
	if(isset($sessionid)){
		$cntpendingaprvmanp2 = mysqli_query($con,"SELECT x.*, y.dept_name FROM `hr_manpower_requisition` x, `hr_department` y WHERE x.`dept_id` = y.`id` AND x.apprv_status = 'Pending' AND x.aprove_stage = 1");
		$pendingaprvrwcntmanp2 = mysqli_num_rows($cntpendingaprvmanp2);
    $cntpendingaprvmanp1 = mysqli_query($con,"SELECT x.*, y.dept_name FROM `hr_manpower_requisition` x, `hr_department` y WHERE x.`dept_id` = y.`id` AND x.apprv_status = 'Pending' AND x.aprove_stage = 0");
		$pendingaprvrwcntmanp1 = mysqli_num_rows($cntpendingaprvmanp1);
    $total = $pendingaprvrwcntmanp2 + $pendingaprvrwcntmanp1;
		} else {
		$total = 0;
		}
		return $total;
}
function ttl_jd1($con,$sessionid){
	if($sessionid == '24'){
		$cntpendingaprvmanp = mysqli_query($con,"SELECT x.*,y.`lname`,z.dept_name FROM `hr_job_description` x , `hr_location` y, `hr_department` z,`hr_manpower_requisition` h WHERE x.`job_loc` = y.`id` and x.`department` = z.`id` AND x.`status`='1'
    AND h.is_job_des_added = 'Pending' AND h.id = x.mnpwr_req_id AND x.status_for_approve = 0 AND x.stage_approve = 0");
		$pendingaprvrwcntmanp = mysqli_num_rows($cntpendingaprvmanp);
		} else {
		$pendingaprvrwcntmanp = 0;
		}
		return $pendingaprvrwcntmanp;
}
function ttl_jd2($con,$sessionid){
	if($sessionid == '1'){
		$cntpendingaprvmanp = mysqli_query($con,"SELECT x.*,y.`lname`,z.dept_name FROM `hr_job_description` x , `hr_location` y, `hr_department` z,`hr_manpower_requisition` h WHERE x.`job_loc` = y.`id` and x.`department` = z.`id` AND x.`status`='1'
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
function ttl_jdtotal($con,$sessionid){
  $url = 'hr/JD/manage_jd.php';
    $menuid = getMenuById($con,$url);
    $cntpendingaprvmanp = gettotal_pendingcount($con,'hr_job_description','status_for_approve','stage_approve',$menuid,'','created_by','hr_jd_action_msg');
                                    
    $pendingaprvrwcntmanp = $cntpendingaprvmanp[0];
    
    return $pendingaprvrwcntmanp;
}
 // Added by Sanjay (End)

function ttl_onboardaprv($con,$sessionid){
	if($_SESSION['ERP_SESS_ID']== '24'){
  	$cntpendingaprvonboard = mysqli_query($con,"SELECT x.*, y.creation_date, y.apprv_status AS aprvl, y.apprv_status2, z.lname FROM hr_onboarding_cvshortlisting_walkin_merge x, hr_onboarding_raise_request y, hr_location z WHERE x.`status`='1' AND x.loctn = z.id AND y.row_id = x.id AND x.`req_raise`='Completed' AND y.`apprv_status`='Pending'");
  	$pendingonboardingaprv = mysqli_num_rows($cntpendingaprvonboard);
	}
	if($_SESSION['ERP_SESS_ID']== '1'){
    //echo "SELECT x.*, y.creation_date, y.apprv_status AS aprvl, y.apprv_status2, z.lname FROM hr_onboarding_cvshortlisting_walkin_merge x, hr_onboarding_raise_request y, hr_location z WHERE x.`status`='1' AND x.loctn = z.id AND y.row_id = x.id AND x.`req_raise`='Completed' AND y.`apprv_status`='Approved' AND y.`apprv_status2`='Pending'";

  	//$cntpendingaprvonboard = mysqli_query($con,"SELECT x.*, y.creation_date, y.apprv_status AS aprvl, y.apprv_status2, z.lname FROM hr_onboarding_cvshortlisting_walkin_merge x, hr_onboarding_raise_request y, hr_location z WHERE x.`status`='1' AND x.loctn = z.id AND y.row_id = x.id AND x.`req_raise`='Completed' AND y.`apprv_status`='Approved' AND y.`apprv_status2`='Pending'");

    $cntpendingaprvonboard = mysqli_query($con,"SELECT x.*, y.creation_date, y.apprv_status AS aprvl, y.apprv_status2, z.lname FROM hr_onboarding_cvshortlisting_walkin_merge x, hr_onboarding_raise_request y, hr_location z WHERE x.`status`='1' AND x.loctn = z.id AND y.row_id = x.id AND (x.`apprv_status`='Pending')");
    $pendingonboardingaprv = mysqli_num_rows($cntpendingaprvonboard);
	}
  return $pendingonboardingaprv;
}

function ttl_lvassignaprv($con,$sessionid){
	if(isset($sessionid)){
	 $cntpendingaprvlvassign = mysqli_query($con,"SELECT w.*, x.lname, z.dept_name FROM `hr_employee_service_register_demo` w, `hr_location` x, `hr_department` z WHERE z.`id` = w.`department_id` AND x.`id` = w.`location_id` AND w.`emp_srvc_reg_update`= '1' AND w.`status`='1' AND w.`apprv_rcnt_status` = 'Pending' AND `addnl_lst_wrking_dt`='0000-00-00'  ORDER BY id");
	 $pendinglvassignaprvl = mysqli_num_rows($cntpendingaprvlvassign);
	}
  else {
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
    $url = 'hr/increment_allrequest.php?apprv=1';
    $menuid = getMenuById($con, $url);
    $maintable = "hr_assignment_promotion_archive_new";
    $field = "status_action";
    $field2 = "stage_no";
    $incrementresultcnt = gettotal_pendingcount($con,$maintable,$field,$field2,$menuid,$sessionid);
	return $incrementresultcnt[0];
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
function ttl_fullnfinal($con,$sessionid){

 $fullnfinalresult = '';
 $unionJoinSql = '';

   $hrID = array("24"); //--------------------- Setting Up the user id's for HR.
  if (in_array($_SESSION['ERP_SESS_ID'], $hrID)) {



    $fullnfinalresult .= "(SELECT x.*, a.`fullname`, k.`dept_name`,l.`lname` FROM  `hr_department` k, `hr_location` l,(SELECT k.`id`, k.`fullname`, z.`department_id`, z.`location_id` FROM `hr_employee_service_register` z, `mstr_emp` k WHERE z.`ref_id` = 0 AND z.`emp_name` = k.`id` UNION ALL SELECT k.`id`, k.`fullname`,z.`department_id`, z.`location_id` FROM `hr_employee_service_register` z, `mstr_emp` k WHERE z.`ref_id` <> 0 AND k.`mstr_ref_id` = z.`ref_id` ) AS a, `fin_fnf` x  LEFT JOIN `hr_fnf_hrentry` m ON x.`id`=m.`resig_id` WHERE x.`emp`=a.`id` AND a.`department_id` = k.`id` AND a.`location_id`=l.`id` AND x.`closing_status`='0' AND (m.`hr_clearance`='no' OR m.`hr_clearance` is null)  ORDER BY `created_on` DESC)";

      //echo mysqli_error($con);

    $unionJoinSql = 'yes';

  }


  $fullnfinalresult1 = mysqli_query($con,"SELECT y.`id` as empID FROM `hr_employee_service_register` x, `mstr_emp` y WHERE x.`ref_id` = 0 AND x.`emp_name`= y.`id` AND y.`status`='1' AND x.`hierarchy_level`='1' UNION ALL SELECT y.`id` as empID FROM `hr_employee_service_register` x, `mstr_emp` y WHERE x.`ref_id` <> 0 AND y.`mstr_ref_id` = x.`ref_id` AND y.`status`='1' AND x.`hierarchy_level`='1'");

  while($prfq1=mysqli_fetch_object($fullnfinalresult1)){
$deptIDs[] = $prfq1->empID;


        }

  if (in_array($_SESSION['ERP_SESS_ID'], $deptIDs)) {
   $empIDs = $_SESSION['ERP_SESS_ID'];

     if($unionJoinSql == 'yes'){ $fullnfinalresult .= ' UNION ALL ';}


          $fullnfinalresult .= "(SELECT x.*, a.`fullname`, k.`dept_name`,l.`lname` FROM  `hr_department` k, `hr_location` l,(SELECT k.`id`, k.`fullname`, z.`department_id`, z.`location_id` FROM `hr_employee_service_register` z, `mstr_emp` k WHERE z.`ref_id` = 0 AND z.`emp_name` = k.`id` AND z.`dept_head` = '$empIDs' UNION ALL SELECT k.`id`, k.`fullname`,z.`department_id`, z.`location_id` FROM `hr_employee_service_register` z, `mstr_emp` k WHERE z.`ref_id` <> 0 AND k.`mstr_ref_id` = z.`ref_id` AND z.`dept_head` = '$empIDs') AS a, `fin_fnf` x  LEFT JOIN `hr_fnf_deptentry` m ON x.`id`=m.`resig_id` WHERE x.`emp`=a.`id` AND a.`department_id` = k.`id` AND a.`location_id`=l.`id` AND x.`closing_status`='0' AND (m.`dept_clearance`='no' OR m.`dept_clearance` is null)  ORDER BY `created_on` DESC)";

         $unionJoinSql = 'yes';

  }
$adminID = array("55"); //--------------------- Setting Up the user id's for Admin.
  if (in_array($_SESSION['ERP_SESS_ID'], $adminID)) {

   if($unionJoinSql == 'yes'){ $fullnfinalresult .= ' UNION ALL ';}

    $fullnfinalresult .= "(SELECT x.*, a.`fullname`, k.`dept_name`,l.`lname` FROM  `hr_department` k, `hr_location` l,(SELECT k.`id`, k.`fullname`, z.`department_id`, z.`location_id` FROM `hr_employee_service_register` z, `mstr_emp` k WHERE z.`ref_id` = 0 AND z.`emp_name` = k.`id` UNION ALL SELECT k.`id`, k.`fullname`,z.`department_id`, z.`location_id` FROM `hr_employee_service_register` z, `mstr_emp` k WHERE z.`ref_id` <> 0 AND k.`mstr_ref_id` = z.`ref_id` ) AS a, `fin_fnf` x  LEFT JOIN `hr_fnf_adminentry` m ON x.`id`=m.`resig_id` WHERE x.`emp`=a.`id` AND a.`department_id` = k.`id` AND a.`location_id`=l.`id` AND x.`closing_status`='0' AND (m.`admin_clearance`='no' OR m.`admin_clearance` is null)  ORDER BY `created_on` DESC)";
     $unionJoinSql = 'yes';

  }
$financeID = array("584"); //--------------------- Setting Up the user id's for Finance.
  if (in_array($_SESSION['ERP_SESS_ID'], $financeID)) {

   if($unionJoinSql == 'yes'){ $fullnfinalresult .= ' UNION ALL ';}

    $fullnfinalresult .= "(SELECT x.*, a.`fullname`, k.`dept_name`,l.`lname` FROM  `hr_department` k, `hr_location` l,(SELECT k.`id`, k.`fullname`, z.`department_id`, z.`location_id` FROM `hr_employee_service_register` z, `mstr_emp` k WHERE z.`ref_id` = 0 AND z.`emp_name` = k.`id` UNION ALL SELECT k.`id`, k.`fullname`,z.`department_id`, z.`location_id` FROM `hr_employee_service_register` z, `mstr_emp` k WHERE z.`ref_id` <> 0 AND k.`mstr_ref_id` = z.`ref_id` ) AS a, `fin_fnf` x  LEFT JOIN `hr_fnf_financeentry` m ON x.`id`=m.`resig_id` WHERE x.`emp`=a.`id` AND a.`department_id` = k.`id` AND a.`location_id`=l.`id` AND x.`closing_status`='0' AND (m.`fin_clearance`='no' OR m.`fin_clearance` is null)  ORDER BY `created_on` DESC)";

      $unionJoinSql = 'yes';
  }

 $supadminID = array("1","12","42"); //--------------------- Setting Up the user id's for Super Admin.
  if (in_array($_SESSION['ERP_SESS_ID'], $supadminID)) {

   if($unionJoinSql == 'yes'){ $fullnfinalresult .= ' UNION ALL ';}

        $fullnfinalresult .= "(SELECT x.*, a.`fullname`, k.`dept_name`,l.`lname` FROM  `hr_department` k, `hr_location` l,(SELECT k.`id`, k.`fullname`, z.`department_id`, z.`location_id` FROM `hr_employee_service_register` z, `mstr_emp` k WHERE z.`ref_id` = 0 AND z.`emp_name` = k.`id` UNION ALL SELECT k.`id`, k.`fullname`,z.`department_id`, z.`location_id` FROM `hr_employee_service_register` z, `mstr_emp` k WHERE z.`ref_id` <> 0 AND k.`mstr_ref_id` = z.`ref_id` ) AS a, `fin_fnf` x  LEFT JOIN `hr_fnf_hrentry` m ON x.`id`=m.`resig_id` LEFT JOIN `hr_fnf_deptentry` n ON x.id=n.`resig_id` LEFT JOIN `hr_fnf_adminentry` o ON x.`id`=o.`resig_id` LEFT JOIN `hr_fnf_financeentry` p ON x.`id`=p.`resig_id` LEFT JOIN `hr_fnf_supadmentry` q ON x.`id`=q.`resig_id` WHERE x.`emp`=a.`id` AND a.`department_id` = k.`id` AND a.`location_id`=l.`id` AND x.`closing_status`='0' AND m.hr_clearance='yes' AND n.dept_clearance='yes' AND o.admin_clearance='yes' AND p.fin_clearance='yes' AND (q.sa_clearance='no' OR q.sa_clearance is null) ORDER BY `created_on` DESC)";

  }

  $fullnfinalresult = 'SELECT u.* FROM ('.$fullnfinalresult.') AS u GROUP BY u.`emp`';
  $fullnfinalqry = mysqli_query($con,$fullnfinalresult);
  $fullnfinalresultcnt = mysqli_num_rows($fullnfinalqry);
  return $fullnfinalresultcnt;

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
function ttl_otherdduc($con,$sessionid) {
    $cntapprvrs = 0;
    $sql1 = mysqli_query($con, "SELECT id, deduction_type, status FROM hr_mstr_deductions ");
    while ($fetch1 = mysqli_fetch_object($sql1)) {
       $sessionid = $_SESSION['ERP_SESS_ID'];
       $menuurl='hr/deduction_new/mng_deduction_statement.php';
       $menuid=getMenuById($con,$menuurl);

       $query = "SELECT x.id,x.uniqueid,x.org_id,x.raise_prsn,x.month,x.loc_id,x.deduction_id,x.approval_status,x.approval_stage,k.lname,l.organisation,y.amount,y.rchk_amount,y.verified_amount,y.appr_amount,z.fullname FROM hr_monthly_deduction_test x, hr_monthly_deduction_list_test y, hr_location k, prj_organisation l, mstr_emp z WHERE x.uniqueid=y.uniqueid AND x.loc_id=k.id AND x.org_id=l.id AND x.deduction_id = '$fetch1->id' AND (x.approval_status= '0' OR x.approval_status= '2') AND x.raise_prsn=z.id GROUP BY x.uniqueid ORDER BY x.id DESC";

        $result = mysqli_query($con,$query);
        while($fetchp=mysqli_fetch_object($result)){
          $approve = $fetchp->approval_status;
          $placed_by = $fetchp->raise_prsn;
          $deptid = getdeptid($con, $placed_by); //-department id
          $histrytable = "prj_req_aprrove";
          $history_fornid = "prjm_id";
          $maintbl_id = $fetchp->uniqueid; // - main table id
          $histry_apvlid = "approve_by"; //= history table id apprval id
          $histry_act_status = 'status'; //= history table status column name
          $approver =  checkbutton($con, $menuid, $fetchp->approval_stage, $approve, "", "", $deptid, "", $histrytable='', $history_fornid='', $maintbl_id='', $histry_apvlid='', $histry_act_status='', $placed_by);
          $approvers_array = explode(",", $approver);
          if (in_array($sessionid, $approvers_array) && ($approve == 0 || $approve == 2)) {
            $cntapprvrs ++;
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

function ttl_leaveapp($con,$sessionid) {
  $sessionid = $_SESSION['ERP_SESS_ID'];
  $maintable = "hr_leave_app";
  $histrytable = "hr_leave_app_history";
  $status = "first_approve_status";
  $stage = "stage";
  $created_by = "created_by";
  $url = "hr/leave/leave_apply_list_all.php";
  $menuid = getMenuById($con, $url);
  $pending_count = gettotal_pendingcount($con, $maintable, $status, $stage, $menuid, '', $created_by, $histrytable);

  if ($pending_count[0] > 0) {
      $pcount = $pending_count[0];
  } else {
      $pcount = 0;
      
  }
$result_Hold = mysqli_query($con, "SELECT x.*,x.id as x_id,z.`fullname`, y.`id`, y.`lname` FROM `hr_leave_app` x,`mstr_emp` z ,`hr_location` y WHERE x.`name` = z.`id` AND x.`location`= y.`id` AND x.`first_approve_status`='4'AND x.`appr_by` = '$sessionid'");
  $total_Hold = mysqli_num_rows($result_Hold);


 $total=$pcount+$total_Hold;

 return $total;


}

function ttl_leavecan($con,$sessionid)
{
    $sessionid = $_SESSION['ERP_SESS_ID'];
    $maintable = "hr_leave_cancel";
    $histrytable = "hr_leave_cancel_history";
    $status = "first_approve_status";
    $stage = "stage";
    $created_by = "created_by";
    $url = "hr/leave/leave_cancel_list_all.php";
    $menuid = getMenuById($con, $url);
    $pending_count = gettotal_pendingcount($con, $maintable, $status, $stage, $menuid, '', $created_by, $histrytable);
    if ($pending_count[0] > 0) {
        $pcount = $pending_count[0];
    } else {
        $pcount = 0;
    }
    $result_Hold = mysqli_query($con, "SELECT a.*,x.`lv_app_req`,x.`self_cnl_status`,x.`first_approve_status` AS first ,x.`created_by`,x.id as x_id,z.`fullname`, y.`id`, y.`lname` FROM `hr_leave_cancel` x,`hr_leave_app` a,`mstr_emp` z ,`hr_location` y WHERE  x.`lv_app_req`=a.`req_no` AND x.`created_by` = z.`id` AND a.`location`= y.`id`AND x.`first_approve_status`='4'AND x.`appr_by` = '$sessionid'");
    $total_Hold = mysqli_num_rows($result_Hold);
    $total=$pcount+$total_Hold;
    return $total;
}

function ttl_attendance($con,$depts,$h_levels,$repo_prsns,$sessionid,$ldtt)
          {

               $superadmin = array("42");
                if(in_array($_SESSION['ERP_SESS_ID'], $superadmin)){

                      $pndngatt = mysqli_query($con,"SELECT x.id FROM hr_attendance_mstr x, hr_department y, mstr_emp z, hr_employee_service_register k WHERE x.mstr_emp_id=z.id AND x.dept=y.id AND x.srvc_reg_id=k.id AND x.pdate > (SELECT IFNULL((SELECT LAST_DAY(CONCAT(`pyear`,'-',`pmonth`,'-','01')) as date FROM `hr_attendance_monthly_details` WHERE hr_attendance_monthly_details.mstr_id = x.mstr_emp_id ORDER BY date DESC LIMIT 1 ),'2023-01-01') AS date) AND (SELECT hr_employee_service_register.reporting_person FROM hr_employee_service_register WHERE hr_employee_service_register.id = x.srvc_reg_id) = '$sessionid' AND ((x.in_status='2' AND x.in_app_status='0') OR (x.out_status='2' AND x.out_app_status='0' AND (x.in_app_status='1' OR x.in_app_status='2' OR x.in_app_status='3')))
UNION 
SELECT x.id FROM hr_attendance_mstr x, hr_department y, mstr_emp z, hr_employee_service_register k WHERE x.mstr_emp_id=z.id AND x.dept=y.id AND x.srvc_reg_id=k.id AND x.pdate > (SELECT IFNULL((SELECT LAST_DAY(CONCAT(`pyear`,'-',`pmonth`,'-','01')) as date FROM `hr_attendance_monthly_details` WHERE hr_attendance_monthly_details.mstr_id = x.mstr_emp_id ORDER BY date DESC LIMIT 1 ),'2023-01-01') AS date) AND ((x.in_status='2' AND x.in_app_status='2') OR (x.out_status='2' AND x.out_app_status='2'))");

                      $pndngattrw = mysqli_num_rows($pndngatt);
                    }
               else if($repo_prsns > 0)
                    {

                      $pndngatt = mysqli_query($con,"SELECT x.id FROM hr_attendance_mstr x, hr_department y, mstr_emp z, hr_employee_service_register k WHERE x.mstr_emp_id=z.id AND x.dept=y.id AND x.srvc_reg_id=k.id AND x.pdate > (SELECT IFNULL((SELECT LAST_DAY(CONCAT(`pyear`,'-',`pmonth`,'-','01')) as date FROM `hr_attendance_monthly_details` WHERE hr_attendance_monthly_details.mstr_id = x.mstr_emp_id ORDER BY date DESC LIMIT 1 ),'2023-01-01') AS date) AND (SELECT hr_employee_service_register.reporting_person FROM hr_employee_service_register WHERE hr_employee_service_register.id = x.srvc_reg_id) = '$sessionid' AND ((x.in_status='2' AND x.in_app_status='0') OR (x.out_status='2' AND x.out_app_status='0' AND (x.in_app_status='1' OR x.in_app_status='2' OR x.in_app_status='3'))) ORDER BY x.id DESC");

                      $pndngattrw = mysqli_num_rows($pndngatt);

                    }
              else{
                           $pndngattrw = 0;
                   }

               return $pndngattrw;
          }
function ttl_resignation($con,$sessionid,$depts,$h_levels)
          {
                 if($h_levels == '1' && $depts == '11'){
                      $sql_ftchresig = mysqli_query($con,"SELECT x.*, y.fullname, k.dept_name, l.lname FROM `fin_fnf` x, `mstr_emp` y, `hr_employee_service_register` z, `hr_department` k, `hr_location` l,`hr_fin_fnf_appr` m WHERE x.`emp`=y.`id` AND x.srvc_reg_id=z.id AND z.department_id = k.id AND z.location_id=l.id AND x.id=m.fin_fnf_id AND m.`appr_status`='0' order by x.`created_on` DESC");
                      $sql_ftchresigrw = mysqli_num_rows($sql_ftchresig);
                 }

              return $sql_ftchresigrw;
          }
function ttl_attendanceprocessing($con,$depts,$h_levels)
          {
        $sesid = array("1","42","12");
            if($depts == 11 && $h_levels == 1)
                {
                      $result = mysqli_query($con,"select MAX(id),fyear,fmonth,l_id,l_type,hr_actn,f_actn,m_actn,hr_msg,f_msg,m_msg,hrmsg_on,fmsg_on,mmsg_on,hrmsg_by,fmsg_by,mmsg_by from hr_attendance_appr_details WHERE (hr_actn='0' AND f_actn='0' AND m_actn='0') GROUP BY hamd_req_id order by id desc LIMIT 1");
                       //echo "select MAX(id),fyear,fmonth,l_id,l_type,hr_actn,f_actn,m_actn,hr_msg,f_msg,m_msg,hrmsg_on,fmsg_on,mmsg_on,hrmsg_by,fmsg_by,mmsg_by from hr_attendance_appr_details WHERE (hr_actn='0' AND f_actn='0' AND m_actn='0') GROUP BY hamd_req_id order by id desc LIMIT 1";
                        //echo mysqli_error($con);
                       $attprocessingcount = mysqli_num_rows($result);

                 }
                   //Condition for Finance.
            else if($depts == 2 && $h_levels == 1)
                 {

                       //$result = mysqli_query($con,"select * from (select MAX(id) from hr_attendance_appr_details WHERE (hr_actn='1' OR f_actn='0' OR m_actn='0') order by hamd_req_id,id desc LIMIT 1) x group by hamd_req_id");
                       $result = mysqli_query($con,"select MAX(id),fyear,fmonth,l_id,l_type,hr_actn,f_actn,m_actn,hr_msg,f_msg,m_msg,hrmsg_on,fmsg_on,mmsg_on,hrmsg_by,fmsg_by,mmsg_by from hr_attendance_appr_details WHERE (hr_actn='1' AND f_actn='0' AND m_actn='0') GROUP BY hamd_req_id order by id desc LIMIT 1");
                        //echo "select MAX(id),fyear,fmonth,l_id,l_type,hr_actn,f_actn,m_actn,hr_msg,f_msg,m_msg,hrmsg_on,fmsg_on,mmsg_on,hrmsg_by,fmsg_by,mmsg_by from hr_attendance_appr_details WHERE (hr_actn='1' AND f_actn='0' AND m_actn='0') GROUP BY hamd_req_id order by id desc LIMIT 1";
                        $attprocessingcount = mysqli_num_rows($result);
                    }
                   //Condition for Super Admin.

            else if(in_array($_SESSION['ERP_SESS_ID'], $sesid))
                     {
                    //$result = mysqli_query($con,"select * from (select MAX(id) from hr_attendance_appr_details WHERE (hr_actn='1' OR f_actn='1' OR m_actn='0') order by hamd_req_id,id desc LIMIT 1) x group by hamd_req_id");
                    $result = mysqli_query($con,"select MAX(id),fyear,fmonth,l_id,l_type,hr_actn,f_actn,m_actn,hr_msg,f_msg,m_msg,hrmsg_on,fmsg_on,mmsg_on,hrmsg_by,fmsg_by,mmsg_by from hr_attendance_appr_details WHERE (hr_actn='1' AND f_actn='1' AND m_actn='0') GROUP BY hamd_req_id order by id desc LIMIT 1");
                    //echo '3';
                    $attprocessingcount = mysqli_num_rows($result);
                      }
             else{
                 $attprocessingcount = 0;
             }
               return $attprocessingcount;
          }

function ttl_salaryprocessing($con,$sessionid)
          {
        if (in_array($_SESSION['ERP_SESS_ID'], array('584')))

        {



                                            $penresult = mysqli_query($con,"SELECT * FROM `hr_employee_salary_processing` WHERE `status` = '1' AND `f_appr` = '0'");

         }
         else if (in_array($_SESSION['ERP_SESS_ID'], array('1','42')))

        {



                                            $penresult = mysqli_query($con,"SELECT * FROM `hr_employee_salary_processing` WHERE `status` = '1' AND `f_appr` = '2'");

         }

else if (in_array($_SESSION['ERP_SESS_ID'], array('24')))

        {



                                            $penresult = mysqli_query($con,"SELECT * FROM `hr_employee_salary_processing` WHERE `status` = '1' AND `f_appr` = '1'");

         }

      $salprocessingcount = mysqli_num_rows($penresult);

               return $salprocessingcount;
          }

function ttl_hr($con,$depts,$sessionid,$loc_typs,$h_levels,$repo_prsns,$supadm,$loc_ids,$ldtt)
          {
      			//ADDED BY SMITA...START edit by SUBHANKAR TRIPATHY
      		  $odpending = ttl_odaprv($con,$sessionid);
      			$outodpending = ttl_outodaprv($con,$sessionid);
      			$odleavepending = ttl_odleaveaprv($con,$sessionid);
      			$arrearattpending = arrearattpending($con,$sessionid);
            $wfhappending = wfhappending($con,$sessionid);
            $wfhrecappending = wfhrecappending($con,$sessionid);

      			if($_SESSION['ERP_SESS_ID'] == '24' || $_SESSION['ERP_SESS_ID'] == '312'){
      			 $odleavependinghr = ttl_odleaveaprvhr($con,$sessionid);
      			}
            else {
      			 $odleavependinghr = 0;
      			}
      			// $manpaprvpending =	ttl_manpreqaprv($con,$sessionid);

                //***** Satya
                  $jd_total =  ttl_jdtotal($con,$sessionid);
                  $manpaprvpending =  ttl_manpreqaprv($con,$sessionid);
                  $cancelmanpaprvpending = ttl_cancelmanpreqaprv($con,$sessionid);
                //***** Satya
                

      			if($_SESSION['ERP_SESS_ID'] == '1' || $_SESSION['ERP_SESS_ID'] == '24'){
        			$onboardingpendingaprv = ttl_onboardaprv($con,$sessionid);
            //   $manpaprvpending =	ttl_manpreqaprvtotal($con,$sessionid);
            //   $jd_total =	ttl_jdtotal($con,$sessionid);
      			}
            else{
      			 $onboardingpendingaprv = 0;
      			}
            /*
            if($_SESSION['ERP_SESS_ID'] == '24'){
              $manpaprvpending1 =	ttl_manpreqaprv($con,$sessionid);
              $manpaprvpending2 =	ttl_jd1($con,$sessionid);
              $manpaprvpending = $manpaprvpending1 + $manpaprvpending2;
            }
            else {
              $manpaprvpending = 0;
            }

            if($_SESSION['ERP_SESS_ID'] == '1'){
              $jd_total1 =	ttl_manpreqaprv2($con,$sessionid);
              $jd_total2 =	ttl_jd2($con,$sessionid);
              $jd_total = $jd_total1 + $jd_total2;
            }
            else {
              $jd_total = 0;
            }
            */

			      if($_SESSION['ERP_SESS_ID'] == '24' || $_SESSION['ERP_SESS_ID'] == '312'){
			       $lvassignpendingaprv = ttl_lvassignaprv($con,$sessionid);
			      }
            else {
			       $lvassignpendingaprv = 0;
			      }

      			$ttlpromotioncntval = ttl_promotion($con,$sessionid);
      			$ttlincrementcntval =  ttl_increment($con,$sessionid);
      			$ttltransfercntval	=  ttl_transfer($con,$sessionid);
      			$ttltaxdeductioncntval	=  ttl_taxdeduct($con,$sessionid);
            $ttlfullnfinalcntval  =  ttl_fullnfinal($con,$sessionid);

      			//ADDED BY SMITA...END
            $lnadv = ttl_loanadv($con,$depts,$sessionid,$h_levels,$supadm);
            $saladv = ttl_salaryadv($con,$depts,$sessionid,$h_levels,$supadm);
            $asetfin = ttl_assetfin($con,$depts,$sessionid,$h_levels,$supadm);
            $othrdducn = ttl_otherdduc($con,$sessionid);
            $lvapply = ttl_leaveapp($con,$sessionid);
            $lvcancel = ttl_leavecan($con,$sessionid);
            $attendanceapr = ttl_attendance($con,$depts,$h_levels,$repo_prsns,$sessionid,$ldtt);
            $resignation = ttl_resignation($con,$sessionid,$depts,$h_levels);
            $attprocessing = ttl_attendanceprocessing($con,$depts,$h_levels);
            $salprocessing = ttl_salaryprocessing($con,$sessionid);

            $ttlhr = $lnadv+$saladv+$asetfin+$othrdducn+$lvapply+$lvcancel+$attendanceapr+$odpending+$outodpending+$odleavepending+$odleavependinghr+$manpaprvpending+$cancelmanpaprvpending+$onboardingpendingaprv+$lvassignpendingaprv+$ttlpromotioncntval+$ttlincrementcntval+$ttltransfercntval+$ttltaxdeductioncntval+$resignation+$attprocessing+$jd_total+$salprocessing+$ttlfullnfinalcntval+$arrearattpending+$wfhappending+$wfhrecappending;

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
    $orderentry = orderentrycount($con,$sessionid);

    $alltendaprvls = $searchs + $techbids + $costs + $tests + $orderentry;
    if($alltendaprvls!=0){return $alltendaprvls;}



  }
  function allTendSearchingReq($con,$sessionid) {

  $sql = mysqli_query($con, "SELECT x.*, x.id as srchid, y.* FROM `tend_searching` x, `tend_final_approval` y WHERE x.`tndrnum`=y.`tndrnum` AND y.`fmtype`='Searching' AND x.`id`=y.`fmid` AND x.`approval_stage`=y.`aprvlstg` AND x.`final_approval`='0'  AND y.`empid`='$sessionid' AND x.`status`='1' ORDER BY x.`id` DESC");
    $totaltendsearchreqs = mysqli_num_rows($sql);


    if($totaltendsearchreqs!=0){return $totaltendsearchreqs;}
  }

  function allTendTechBiddingReq($con,$sessionid) {
    $apprvqr = mysqli_query($con,"SELECT * FROM `tend_approval_matrix` WHERE `aprv_form`='Tech Bidding' AND `status`='1'");
    $getemp = mysqli_fetch_object($apprvqr);
    if($getemp->thstgemp != $_SESSION['ERP_SESS_ID']){
      $sql = mysqli_query($con,"SELECT x.*, x.id as tbdid, y.* FROM `tend_techbid` x, `tend_final_approval` y,`mstr_emp` m WHERE x.`tndrnum`=y.`tndrnum` AND y.`fmtype`='Tech Bidding' AND m.`id` = x.`bidengg` AND x.`id`=y.`fmid` AND x.`approval_stage`=y.`aprvlstg` AND x.`bid_status` !='2'  AND(x.`final_approval`='0' OR x.`final_approval`='1') AND x.`approval_stage` != '4' AND y.`status`='0' AND y.`empid`='$sessionid' AND x.`status`='1' AND m.`status` = '1' ORDER BY x.`created_on` DESC");

      } else{
          // This will show only 3rd stage and bid pending stage to k.k sir
      	$sql = mysqli_query($con,"SELECT x.*, x.id as tbdid, y.* FROM `tend_techbid` x, `tend_final_approval` y,`mstr_emp` m WHERE x.`tndrnum`=y.`tndrnum` AND y.`fmtype`='Tech Bidding' AND m.`id` = x.`bidengg` AND x.`id`=y.`fmid` AND x.`approval_stage`= y.`aprvlstg`  AND x.`bid_status` !='2'  AND (x.`final_approval`='0' OR x.`final_approval`='1') AND y.`aprvlstg` IN ('3','4') AND (y.`status`='0') AND y.`empid`='$sessionid' AND x.`status`='1' AND m.`status` = '1' ORDER BY x.`created_on` DESC");

      }
  // $sql = mysqli_query($con, "SELECT x.*, x.id as tbdid, y.* FROM `tend_techbid` x, `tend_final_approval` y WHERE x.`tndrnum`=y.`tndrnum` AND y.`fmtype`='Tech Bidding' AND x.`id`=y.`fmid` AND x.`approval_stage`=y.`aprvlstg` AND (x.`final_approval`='0' OR x.`final_approval`='1') AND y.`status`='0' AND y.`empid`='$sessionid' AND x.`status`='1' ORDER BY x.`created_on` DESC");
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
  function orderentrycount($con,$sessionid){
    $status_acess_loi = mysqli_query($con, "SELECT * FROM `tend_approval_matrix` WHERE `aprv_form` = 'Order Entry LOI'");
    $loi_acess=mysqli_fetch_object($status_acess_loi);

    $status_acess_loa = mysqli_query($con, "SELECT * FROM `tend_approval_matrix` WHERE `aprv_form` = 'Order Entry LOA'");
    $loa_acess=mysqli_fetch_object($status_acess_loa);

    $status_acess_ga = mysqli_query($con, "SELECT * FROM `tend_approval_matrix` WHERE `aprv_form` = 'Order Entry Agreement'");
    $ag_acess=mysqli_fetch_object($status_acess_ga);

    if(in_array($sessionid, array("$loi_acess->frstgemp","$loi_acess->scstgemp","$loi_acess->thstgemp","$loa_acess->frstgemp","$loa_acess->scstgemp","$loa_acess->thstgemp","$ag_acess->frstgemp","$ag_acess->scstgemp","$ag_acess->thstgemp"))){
    $sql = "SELECT * FROM tend_orderentry WHERE status != '1'";
    $result = mysqli_query($con,$sql);
    $orderentry = mysqli_num_rows($result);
    return $orderentry;
    }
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

  //$result = mysqli_query($con,"SELECT x.* FROM `pur_rate_request` x,`prj_project`y,`mstr_emp` z,`mstr_rate_rqst_type` a,`mstr_rate_rqst_stg_aaprvl` b WHERE x.`prj_id`=y.`id` AND x.`req_rr_by_id`=z.`id` AND x.`status`='1' AND a.`unique_id`=b.`unique_id` AND x.`prj_type`=a.`id` AND b.`stage_nm`=x.`next_stage` AND b.`apprvl_emp_id`='$sessionid' AND x.`cncl_flag`= '0' ORDER BY x.`id` DESC");
  
  $result =  mysqli_query($con,"SELECT x.`id` FROM `pur_rate_request` x,`prj_project` y,`mstr_emp` z,`mstr_rate_rqst_type` a,`mstr_rate_rqst_stg_aaprvl` b WHERE x.`prj_id`=y.`id` AND x.`req_rr_by_id`=z.`id` AND x.`status`='1' AND a.`unique_id`=b.`unique_id` AND x.`prj_type`=a.`id` AND IF(x.`current_stage` = 'Revised', x.`req_rr_by_id`='$sessionid', b.`stage_nm`=x.`next_stage` AND b.`apprvl_emp_id`='$sessionid') AND x.`cncl_flag`= '0' AND  x.`no_of_stgs` <> x.`current_no_of_stages` GROUP BY x.`req_no_rr`");




    $totalpurratereqs = mysqli_num_rows($result);
if($totalpurratereqs!=0){return $totalpurratereqs;}

  }

  function allPurCsReq($con,$sessionid) {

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
    $totalpurcsreqs = gettotal_pendingcount($con,$maintable,$field,$field2,$menuid);
	return $totalpurcsreqs[0];
  
  }
  function allPurPoTermReq($con,$sessionid) {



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
    $totalpurpotermreqs = gettotal_pendingcount($con,$maintable,$field,$field2,$menuid);
	return $totalpurpotermreqs[0];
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
function so_entry($con){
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
    $total=$pcount+$total_Hold;
    return $total;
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

  function addinv($con){
    $session_id = $_SESSION['ERP_SESS_ID'];
    $soappid = array( "215","216","74","18","219","528","8","352","611");
      if(in_array($session_id, $soappid)){
      $get_result = mysqli_query($con,"SELECT * FROM crmwtp_dispatch_details WHERE dispatch_status='0' AND direct_invoice_id != '0' ORDER BY `id` DESC");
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
      $invoice = addinv($con);

      $gettotalpending = $so_entry+$collctn+$do_entry+$dsptch+$invoice ;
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
  function totalddrecord($con,$sessionid) {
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
      $historytable   ='fin_bg_enquiry_msgs';
      $ld             = gettotal_pendingcount($con,$table,$field,$field2,$menuid,'',$bg_empid,$historytable);
      return $ld[0];
    
    }


// added by rakesh 08/04/24
function totalemdrecord($con, $sessionid)
{
  $url = "finance/security/allemd.php";
  $menuid         =  getMenuById($con, $url);
  $table          = 'fin_emddtls';
  $field          = 'status';
  $field2         = 'stage_no';
  $sub_prjvar     = '';
  $emd_empid      = 'created_by';
  $historytable   ='fin_emd_enquiry_msgs';
  $ld             = gettotal_pendingcount($con,$table,$field,$field2,$menuid,$sub_prjvar,$emd_empid,$historytable);
  return $ld[0];
}
//end by rakesh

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
 
   function maintenancedpr($con,$sessionid){ 
$ftchmstrdata = mysqli_query($con,"SELECT y.id as empID, y.fullname as name,z.loc_type FROM hr_employee_service_register x, mstr_emp y,hr_location z WHERE x.ref_id = 0 AND x.emp_name = y.id AND y.status='1' AND x.department_id='7' AND x.location_id=z.id AND z.loc_type='office' UNION (SELECT y.id as empID, x.emp_name as name,z.loc_type FROM hr_employee_service_register x, mstr_emp y,hr_location z WHERE x.ref_id <> 0 AND y.mstr_ref_id = x.ref_id AND y.status='1' AND x.department_id='7' AND x.location_id=z.id AND z.loc_type='office')");
while($rows = mysqli_fetch_object($ftchmstrdata))
{
$get_data[] = $rows->empID;
}   
 if(in_array($_SESSION['ERP_SESS_ID'],$get_data))
       {     
        $result = mysqli_query($con,"SELECT * FROM `main_dpr`  WHERE status='0' GROUP BY pdate , created_by ORDER BY pdate DESC"); 
       }
     $rowcount = mysqli_num_rows($result);
     return $rowcount;
   } 
function maintenancedprprblm($con,$sessionid){ 
$ftchmstrdata = mysqli_query($con,"SELECT y.id as empID, y.fullname as name,z.loc_type FROM hr_employee_service_register x, mstr_emp y,hr_location z WHERE x.ref_id = 0 AND x.emp_name = y.id AND y.status='1' AND x.department_id='7' AND x.location_id=z.id AND z.loc_type='office' UNION (SELECT y.id as empID, x.emp_name as name,z.loc_type FROM hr_employee_service_register x, mstr_emp y,hr_location z WHERE x.ref_id <> 0 AND y.mstr_ref_id = x.ref_id AND y.status='1' AND x.department_id='7' AND x.location_id=z.id AND z.loc_type='office')");
while($rows = mysqli_fetch_object($ftchmstrdata))
{
$get_data[] = $rows->empID;
}   
 if(in_array($_SESSION['ERP_SESS_ID'],$get_data))
       {     
        $result = mysqli_query($con,"SELECT main_dpr.*,main_dpr.id as xid,main_dpr_problem.*,main_dpr_prblm_dtls.*,main_dpr_problem.id as prblmid,main_dpr_problem.status as sstatus FROM main_dpr  LEFT JOIN main_dpr_problem ON main_dpr.id = main_dpr_problem.dpr_id LEFT JOIN main_dpr_prblm_dtls ON main_dpr.id = main_dpr_prblm_dtls.dpr_id WHERE `main_dpr`.`prjproblemss`!='' AND main_dpr_problem.status='0' GROUP BY main_dpr.pdate, main_dpr.created_on ORDER BY main_dpr.pdate DESC"); 
       }elseif($_SESSION['ERP_SESS_ID']){
        $result = mysqli_query($con,"SELECT * FROM `main_dpr_problem`  WHERE status='2' AND raised_by='".$_SESSION['ERP_SESS_ID']."' GROUP BY dpr_id ORDER BY created_on DESC"); 
       }
     $rowcount = mysqli_num_rows($result);
     return $rowcount;
   } 
 function maindprallpending($con){
    $sumtotals = maintenancedpr($con)+maintenancedprprblm($con);
    return $sumtotals;
    }
 function maintenancee($con,$sessionid){
    $smttl = procrequest($con,$sessionid)+maindprallpending($con,$sessionid);
    return $smttl;
 }
//----------Ending of maintenance module------------.
 //----------Starting of Salesdpr module----------.
 function salesdpr($con,$sessionid){
     if($sessionid == '6')
              {

                $result = mysqli_query($con,"SELECT * FROM `additional_dpr` WHERE `status`='0' ORDER BY pdate DESC");
            }
     $rowcount = mysqli_num_rows($result);
     return $rowcount;


 }
  function salesdprprblm($con,$sessionid){ 
$session_id = $_SESSION['ERP_SESS_ID'];
  $salesdprid = array("6","12");
 if(in_array($_SESSION['ERP_SESS_ID'],$salesdprid))
       {     
        $result = mysqli_query($con,"SELECT additional_dpr.*,additional_dpr.id as xid,additional_dpr_problem.*,additional_dpr_prblm_dtls.*,additional_dpr_problem.id as prblmid,additional_dpr_problem.status as sstatus FROM additional_dpr  LEFT JOIN additional_dpr_problem ON additional_dpr.id = additional_dpr_problem.dpr_id LEFT JOIN additional_dpr_prblm_dtls ON additional_dpr.id = additional_dpr_prblm_dtls.dpr_id WHERE `additional_dpr`.`prjproblemss`!='' AND additional_dpr_problem.status='0' GROUP BY additional_dpr.pdate, additional_dpr.created_on ORDER BY additional_dpr.pdate DESC"); 
       }elseif($_SESSION['ERP_SESS_ID']){
        $result = mysqli_query($con,"SELECT * FROM `additional_dpr_problem`  WHERE status='2' AND raised_by='".$_SESSION['ERP_SESS_ID']."' GROUP BY dpr_id ORDER BY created_on DESC"); 
       }
     $rowcount = mysqli_num_rows($result);
     return $rowcount;
   } 
 function SALES($con,$sessionid){
    $smttl = salesdpr($con,$sessionid)+salesdprprblm($con,$sessionid);
    return $smttl;
    }
 
   //----------Ending of Salesdpr module----------.
//----------Starting of asset module----------.
//  Added by kalyani start
// function fieldrequestAsset($con,$sessionid){

//    $resultfieldreq = mysqli_query($con, "SELECT x.*,y.subtypenm FROM `aset_feild_entry` x, `fin_grouping_subtype` y WHERE x.`sub_type_id` = y.`id` and x.`status`='3' ");

//    $rowcountfieldreq = mysqli_num_rows($resultfieldreq);
//    return $rowcountfieldreq;

// }
function stockentrrequestAsset($con,$sessionid){
  $resultstockreq = mysqli_query($con, "SELECT * FROM aset_stock_entry WHERE status = '3' AND `asset_type` = 'User' ");

  $rowcountstock = mysqli_num_rows($resultstockreq);
  return $rowcountstock;
}
// function itemrequestAsset($con,$sessionid){

//   $resultitemreq = mysqli_query($con, "SELECT x.*,y.subtypenm FROM `aset_item_creation` x, `fin_grouping_subtype` y WHERE x.`sub_type` = y.`id` AND x.`status`='0' AND x.`stage`='0' ORDER BY x.`id` DESC ");
//             // $resultprocreq = mysqli_query($con,"SELECT * FROM aset_pr_req_to WHERE req_to = '$sessionid' AND status ='0'");

//             $rowcountitemproc = mysqli_num_rows($resultitemreq);
//             return $rowcountitemproc;
//  }



function itemrequestAsset($con,$sessionid) {
      $url = 'asset/asset_panel/asset_listing.php';
      $menuid = getMenuById($con, $url);
      $totl = gettotal_pendingcount($con,'aset_item_creation','status','aprvl_stage',$menuid,'','created_by','aset_item_msg_dtls');
  $count = $totl[0];
  return $count;
}
function fieldrequestAsset($con,$sessionid) {
      $url = 'asset/asset_panel/asset_field_appr.php';
      $menuid = getMenuById($con, $url);
      $totl = gettotal_pendingcount($con,'aset_feild_entry','status','aprvl_stage',$menuid,'','created_by','aset_feild_msg_dtls');

  $count = $totl[0];
  return $count;
}

function stockrequestAsset($con,$sessionid) {
  $url = 'asset/asset_panel/stock_list_appr.php';
  $menuid = getMenuById($con, $url);
  $totl = gettotal_pendingcount($con,'aset_stock_entry','status','stage',$menuid,'','created_by','asset_stock_entry_msg_dtls');
  $count = $totl[0];
  return $count;
}
function procrequestAsset($con,$sessionid) {
  $url = 'asset/asset_panel/procurement_list.php';
  $menuid = getMenuById($con, $url);
  $totl = gettotal_pendingcount($con,'aset_pr','status','stage_no',$menuid,'','created_by','aset_pr_req_to');
  $count = $totl[0];
  return $count;
}
function stockassignAsset($con,$sessionid) {
  $url = 'asset/asset_panel/stock_assign.php';
  $menuid = getMenuById($con, $url);
  $totl = gettotal_pendingcount($con,'aset_stock_assaignment','appr_status','stage',$menuid,'','created_by','aset_stock_assign_msg_dtls');

  $count = $totl[0];
  return $count;
}
function stockassgnrequestAsset($con,$sessionid){
    $emp_id = $_SESSION['ERP_SESS_ID'];
    // for 2nd stage approval by dept head start
    $aprvr_dept_qry = mysqli_query($con,"SELECT department_id FROM hr_employee_service_register WHERE `emp_name`='$emp_id'");
    $aprvr_dept_id = mysqli_fetch_object($aprvr_dept_qry);
    // for 2nd stage approval by dept head end

    $aprvl_matrix = mysqli_query($con,"SELECT  * FROM asset_approval_matrix WHERE `aprv_form`='Stock Assignment'");
    $aprvl_matrix_first_aprvr = mysqli_fetch_object($aprvl_matrix);

    $output = array();
    if ($emp_id == $aprvl_matrix_first_aprvr->frstgemp) {
        $pend_data_qry = "SELECT x.*,x.id as xid, y.*, y.id as yid FROM aset_stock_entry  x, vw_aset_stock_assaignment y ,hr_employee_service_register z, mstr_emp k WHERE z.ref_id = 0 AND z.emp_name = k.id AND y.assaign_to = k.id  AND  x.auto_serial = y.asset_no AND y.status = '3' GROUP BY x.auto_serial UNION (SELECT x.*,x.id as xid, y.*, y.id as yid FROM aset_stock_entry  x, vw_aset_stock_assaignment y ,hr_employee_service_register z, mstr_emp k WHERE z.ref_id <> 0 AND k.mstr_ref_id = z.ref_id AND y.assaign_to = k.id  AND  x.auto_serial = y.asset_no AND y.status = '3' GROUP BY x.auto_serial)";
        $resultstockasgnmt = mysqli_query($con,$pend_data_qry);

        // while ($pending_all_data = mysqli_fetch_object($pend_data_row)) {
        //     $output[] = $pending_all_data;
        // }
        $rowcountstockasgnmt = mysqli_num_rows($resultstockasgnmt);
        return $rowcountstockasgnmt;
    }
 }
 function stocrecAsset($con,$sessionid){
  $aprvl_matrix = mysqli_query($con,"SELECT  * FROM asset_approval_matrix WHERE `aprv_form`='Recovery'");
  $aprvl_matrix_first_aprvr = mysqli_fetch_object($aprvl_matrix);
  $dept_head_qry = "SELECT y.id as empID,x.department_id FROM hr_employee_service_register x, mstr_emp y WHERE x.ref_id = 0 AND x.emp_name= y.id AND y.status='1' AND x.hierarchy_level='1' UNION ALL SELECT y.id as empID,x.department_id FROM hr_employee_service_register x, mstr_emp y WHERE x.ref_id <> 0 AND y.mstr_ref_id = x.ref_id AND y.status='1' AND x.hierarchy_level='1'";
  $dept_head_id_row = mysqli_query($con,$dept_head_qry);




  if ($_SESSION['ERP_SESS_ID'] == '55') {
      $pend_data_qry = "SELECT x.*,x.id as xid, y.*, y.id as yid,k.fullname FROM aset_stock_entry  x, aset_recovery y ,hr_employee_service_register z, mstr_emp k WHERE z.ref_id = 0 AND z.emp_name = k.id AND  x.auto_serial = y.asset_no AND y.recovered_from = k.id AND y.status = '2' GROUP BY x.auto_serial UNION (SELECT x.*,x.id as xid, y.*, y.id as yid,k.fullname FROM aset_stock_entry  x, aset_recovery y ,hr_employee_service_register z, mstr_emp k WHERE z.ref_id <> 0 AND k.mstr_ref_id = z.ref_id AND  x.auto_serial = y.asset_no AND y.recovered_from = k.id AND y.status = '2' GROUP BY x.auto_serial)";
      // echo $pend_data_qry;
      $pend_data_row = mysqli_query($con,$pend_data_qry);

      $rowcountstockrec = mysqli_num_rows($pend_data_row);
            return $rowcountstockrec;


  }else {
    while($dept_head_id = mysqli_fetch_object($dept_head_id_row)){
      if($dept_head_id->empID == $_SESSION['ERP_SESS_ID']){
        $department_id=  $dept_head_id->department_id;
        $pend_data_qry = "SELECT x.*,x.id as xid, y.*, y.id as yid,k.fullname FROM aset_stock_entry  x, aset_recovery y ,hr_employee_service_register z, mstr_emp k WHERE z.ref_id = 0 AND z.emp_name = k.id AND y.recovered_from = k.id AND z.department_id='$department_id' AND  x.auto_serial = y.asset_no AND y.status = '3' GROUP BY x.auto_serial UNION (SELECT x.*,x.id as xid, y.*, y.id as yid,k.fullname FROM aset_stock_entry  x, aset_recovery y ,hr_employee_service_register z, mstr_emp k WHERE z.ref_id <> 0 AND k.mstr_ref_id = z.ref_id AND y.recovered_from = k.id AND z.department_id='$department_id' AND  x.auto_serial = y.asset_no AND y.status = '3' GROUP BY x.auto_serial)";
        // echo $pend_data_qry;
        $pend_data_row = mysqli_query($con,$pend_data_qry);
        $rowcountstockrec = mysqli_num_rows($pend_data_row);
        return $rowcountstockrec;
      }
    }

  }
 }
//  Added by kalyani end
 /*
 function procrequestAsset($con,$sessionid){

    // echo "SELECT * FROM aset_pr_req_to WHERE req_to = '$sessionid' AND status ='0'";
      $resultprocreq = mysqli_query($con,"SELECT * FROM aset_pr_req_to WHERE req_to = '$sessionid' AND status ='0'");

      $rowcountassetproc = mysqli_num_rows($resultprocreq);
      return $rowcountassetproc;
 }
 */
 
 /*
function mainrequestAsset($con,$sessionid){

    $resultmainreq = mysqli_query($con,"SELECT x.id as xid,x.status as xstatus,x.date as xdate ,y.*,z.fullname  FROM aset_req_details x, aset_req_to y , mstr_emp z WHERE x.id = y.req_id AND y.status = '0' AND x.status = '0' AND y.req_to = '$sessionid' AND x.req_by = z.id GROUP BY x.asset_req_no ORDER BY x.id ");

     $rowcountassetmain = mysqli_num_rows($resultmainreq);
     return $rowcountassetmain;

 }
 */
 
function mainrequestAsset($con,$sessionid) {
  $url = 'asset/asset_panel/maintenance_list.php';
  $menuid = getMenuById($con, $url);
  $totl = gettotal_pendingcount($con,'aset_req_details','appr_status','stage_no',$menuid,'','req_by','aset_req_to');
  $count = $totl[0];
  return $count;
}

function recovrequestAsset($con,$sessionid) {
  $url = 'asset/asset_panel/recovery_list.php';
  $menuid = getMenuById($con, $url);
  $totl = gettotal_pendingcount($con,'aset_recovery','appr_status','stage_no',$menuid,'','recovered_by','aset_recovery_msg_dtls');
  $count = $totl[0];
  return $count;
}

function insurancerequestAsset($con,$sessionid) { // 06-04-2024
  $url = 'asset/asset_panel/insurance_list.php';
  $menuid = getMenuById($con, $url);
  $totl = gettotal_pendingcount($con,'aset_update_ins','appr_status','stage',$menuid,'','updated_by','aset_update_ins_msg');
  $count = $totl[0];
  return $count;
}

function pollutionrequestAsset($con,$sessionid) {
  $url = 'asset/asset_panel/pollution_list.php';
  $menuid = getMenuById($con, $url);
  $totl = gettotal_pendingcount($con,'aset_poc_update','appr_status','stage',$menuid,'','updated_by','aset_update_poc_msg');
  $count = $totl[0];
  return $count;
}
 
function totalAsset($con,$sessionid)
{
  // SELECT y.id as empID FROM hr_employee_service_register x, mstr_emp y WHERE x.ref_id = 0 AND x.emp_name= y.id AND y.status='1' AND x.hierarchy_level='1' UNION ALL SELECT y.id as empID FROM hr_employee_service_register x, mstr_emp y WHERE x.ref_id <> 0 AND y.mstr_ref_id = x.ref_id AND y.status='1' AND x.hierarchy_level='1'

  $resultdeptheadid = mysqli_query($con,"SELECT y.id as empID FROM hr_employee_service_register x, mstr_emp y WHERE x.ref_id = 0 AND x.emp_name= y.id AND y.status='1' AND x.hierarchy_level='1' UNION ALL SELECT y.id as empID FROM hr_employee_service_register x, mstr_emp y WHERE x.ref_id <> 0 AND y.mstr_ref_id = x.ref_id AND y.status='1' AND x.hierarchy_level='1'");
  $dept_head_id_arr = array();
  while ($depthead_id =mysqli_fetch_object($resultdeptheadid)) {
    $dept_head_id_arr[] = $depthead_id->empID;
  }

    // $emp_id = $_SESSION['ERP_SESS_ID'];
     //$proc = procrequestAsset($con,$sessionid);
     //$main = mainrequestAsset($con,$sessionid);
    // $field_count = fieldrequestAsset($con,$sessionid);
    // $stockentr_count = stockentrrequestAsset($con,$sessionid);
    $item_count  = itemrequestAsset($con,$sessionid);
    $field_count = fieldrequestAsset($con,$sessionid);
     $stock_count = stockrequestAsset($con,$sessionid);
     $stock_assign_count = stockassignAsset($con,$sessionid);
     $procurement_count = procrequestAsset($con,$sessionid);
     $maintenance_count = mainrequestAsset($con,$sessionid);
     $recovery_count = recovrequestAsset($con,$sessionid);
     $insurance_count = insurancerequestAsset($con,$sessionid);
    $pollution_count = pollutionrequestAsset($con,$sessionid);
    // $stockassgncount = stockassgnrequestAsset($con,$sessionid);
    // $stockreccount = stocrecAsset($con,$sessionid);
      //$total = $item_count+$proc+$main;
       $total = $item_count + $field_count + $stock_count + $stock_assign_count + $procurement_count + $maintenance_count + $recovery_count + $insurance_count + $pollution_count;
    return $total;
}
//----------Ending of asset module------------.

//Letter start  By souvik
function HRPandingLetter($con,$sessionid){
  $CountHR = $flag = 0;
  $ltr_typ = "Issued";
  $query= mysqli_query($con,"SELECT x.*, y.fullname as lettr_to_nm,(select y.fullname from  mstr_emp y  WHERE y.id = x.letter_by) as letr_by_nm FROM ltr_details x,mstr_emp y  WHERE y.id = x.letter_to AND x.`letter_type`='$ltr_typ' AND x.`status`='1' AND x.department='11' ORDER BY x.`id` DESC");
    while($fetch=mysqli_fetch_object($query)){
      $dept_hd = $fetch->dept_head;
      $apprvl_emp = $sessionid;
      $sign = $fetch->signing_auth;
      $department = $fetch->department;

      $sql_l   = "SELECT * FROM ltr_issu_approver WHERE approver_stage = '$fetch->letter_stage' AND approver_stat=1";
      $query_l = mysqli_query($con,$sql_l);
      $count_l = mysqli_num_rows($query_l);
      $flag = 0;
      if($count_l > 0)
      {
        while($fetch_l = mysqli_fetch_object($query_l))
        {
          $approver_name = $fetch_l->approver_name;
          if($approver_name == $apprvl_emp)
          {
            $flag = $flag+1;
          }
          else{
            $flag = $flag+0;
          }
        }
      }
      else{
        $flag = 0;
      }



      if(($fetch->letter_status == 0 && $flag != 0 ) || ($fetch->letter_status == 1 && $sign == $apprvl_emp )){
        $CountHR = $CountHR + 1;
      }
    }

  return $CountHR;
}
function OtherPandingLetter($con,$sessionid){
  $CountOther = $flag = 0;
  $query= mysqli_query($con,"SELECT * FROM ltr_other_details");
  //$query= mysqli_query($con,"SELECT x.*, y.fullname  FROM ltr_other_details x,mstr_emp y  WHERE  x.`letter_type`='$ltr_typ' AND y.id = x.letter_by AND x.`status`='1' ORDER BY x.`id` DESC");
    while($fetch=mysqli_fetch_object($query)){
      $dept_hd = $fetch->dept_head;
      $apprvl_emp = $sessionid;
      $sign = $fetch->signing_auth;
      $department = $fetch->department;

      $sql_l   = "SELECT * FROM ltr_issu_approver WHERE approver_stage = '$fetch->letter_stage' AND approver_stat=1";
      $query_l = mysqli_query($con,$sql_l);
      $count_l = mysqli_num_rows($query_l);
      $flag = 0;
      if($count_l > 0)
      {
        while($fetch_l = mysqli_fetch_object($query_l))
        {
          $approver_name = $fetch_l->approver_name;
          if($approver_name == $apprvl_emp)
          {
            $flag = $flag+1;
          }
          else{
            $flag = $flag+0;
          }
        }
      }
      else{
        $flag = 0;
      }



      if(($fetch->letter_status == 0 && $flag != 0 ) || ($fetch->letter_status == 1 && $sign == $apprvl_emp )){
      $CountOther = $CountOther + 1;
      }
    }
  return $CountOther;
}

function ReceivedLetter($con,$sessionid){
  $where = "y.`id` = x.`entered_by` AND x.`organisation`=p.`id`  AND x.`department`= a.`id` AND x.`letter_status`= '2' ";

  $sql = "SELECT DISTINCT(x.`id`),x.`entered_by`,x.`date`,x.`organisation`,x.`department`,x.`letter_type`,x.`letter_no`,x.`letter_date`,x.`sender`,
  x.`subject`,x.`letter_priority`,x.`attachment`,x.`received_through`,x.`docket_no`,x.`received_by`,x.`received_date`,x.`assign_to`,x.`comments`,
  x.`notes`,x.`letter_status`,x.`comptdt`, x.`created_on` , x.`status`, y.`fullname` ,p.`organisation` as o_nm, a.`dept_name` FROM
  recv_ltr_dtls x ,mstr_emp y,prj_organisation p , hr_department a  WHERE ".$where." ORDER BY x.`id` DESC";


  $result = mysqli_query($con,$sql);

  $count = 0;
  while($fetch222=mysqli_fetch_object($result)){
    $sql2 = "SELECT `dept_head` FROM `hr_employee_service_register` WHERE `department_id` = $fetch222->department limit 1";
    $query2 = mysqli_query($con,$sql2);
    while($fetch2=mysqli_fetch_object($query2)){
      $dept_head = $fetch2->dept_head;
    }
    if($dept_head == $_SESSION['ERP_SESS_ID']){
      $count  =  $count+1;
    }
  }
  return $count;
}

function TotalLtr($con,$sessionid){
  $HRPandingLetter = HRPandingLetter($con,$sessionid);
  $OtherPandingLetter = OtherPandingLetter($con,$sessionid);
  $ReceivedLetter = ReceivedLetter($con,$sessionid);

  $count = $HRPandingLetter+$OtherPandingLetter+$ReceivedLetter;
  return $count;
}


function LtrSender($con,$sessionid){
  if($sessionid == '605' || $sessionid == '1'){
  $sql = "SELECT * FROM ltr_issu_sender WHERE sender_stat = '0'";
  $result = mysqli_query($con,$sql);
  $count = mysqli_num_rows($result);
  return $count;
  }
}
function LtrApprover($con,$sessionid){
  if($sessionid == '605' || $sessionid == '1'){
  $sql = "SELECT * FROM ltr_issu_approver WHERE approver_stat = '0'";
  $result = mysqli_query($con,$sql);
  $count = mysqli_num_rows($result);
  return $count;
  }
}
function LtrSignatory($con,$sessionid){
  if($sessionid == '605' || $sessionid == '1'){
  $sql = "SELECT * FROM ltr_issu_signatory WHERE signatory_stat = '0'";
  $result = mysqli_query($con,$sql);
  $count = mysqli_num_rows($result);
  return $count;
  }
}
function LtrAssigner($con,$sessionid){
  if($sessionid == '605' || $sessionid == '1'){
  $sql = "SELECT * FROM ltr_recv_ltr_assigner WHERE status = '0'";
  $result = mysqli_query($con,$sql);
  $count = mysqli_num_rows($result);
  return $count;
  }
}
function categoryms($con,$sessionid){
  if($sessionid == '594'){
  $sql = "SELECT * FROM prj_category WHERE status = '0'";
  $result = mysqli_query($con,$sql);
  $count = mysqli_num_rows($result);
  return $count;
  }else if($sessionid == '82'){
  $sql = "SELECT * FROM prj_category WHERE status = '1'";
  $result = mysqli_query($con,$sql);
  $count = mysqli_num_rows($result);
  return $count;
  }
}
function subcategoryms($con,$sessionid){
  if($sessionid == '594'){
  $sql = "SELECT * FROM prj_subcategory WHERE status = '0'";
  $result = mysqli_query($con,$sql);
  $count = mysqli_num_rows($result);
  return $count;
  }else if($sessionid == '82'){
  $sql = "SELECT * FROM prj_subcategory WHERE status = '1'";
  $result = mysqli_query($con,$sql);
  $count = mysqli_num_rows($result);
  return $count;
  }

}
function groupms($con,$sessionid){
  if($sessionid == '594'){
  $sql = "SELECT * FROM prj_group WHERE status = '0'";
  $result = mysqli_query($con,$sql);
  $count = mysqli_num_rows($result);
  return $count;
  }else if($sessionid == '82'){
  $sql = "SELECT * FROM prj_group WHERE status = '1'";
  $result = mysqli_query($con,$sql);
  $count = mysqli_num_rows($result);
  return $count;
  }

}
function subgroupms($con,$sessionid){
  if($sessionid == '594'){
  $sql = "SELECT * FROM prj_subgroup WHERE status = '0'";
  $result = mysqli_query($con,$sql);
  $count = mysqli_num_rows($result);
  return $count;
  }else if($sessionid == '82'){
    $sql = "SELECT * FROM prj_subgroup WHERE status = '1'";
    $result = mysqli_query($con,$sql);
  $count = mysqli_num_rows($result);
  return $count;
  }

}
function materiams($con,$sessionid){
  if($sessionid == '594'){
  $sql = "SELECT * FROM prj_materia WHERE status = '0'";
  $result = mysqli_query($con,$sql);
  $count = mysqli_num_rows($result);
  return $count;
  }else if($sessionid == '82'){
    $sql = "SELECT * FROM prj_materia WHERE status = '1'";
    $result = mysqli_query($con,$sql);
  $count = mysqli_num_rows($result);
  return $count;
  }

}

// Created by Puja for the count of Total count approval for the Project pending
function TotalPenPrjCount($con, $sessionid){

  $url = "master/manage_project/mngproject.php";
  $menuid = getMenuById($con, $url);
  $maintable = "prj_project";
  $histrytable = "prj_project_apvl_histry";
  $mainstatus = "status"; //= main table where store approval status 
  $mainstage = "stage_no"; //= main table
  $maincreated_by = "created_by";

  $pending_count = gettotal_pendingcount($con, $maintable, $mainstatus, $mainstage, $menuid, '', $maincreated_by, $histrytable);
 
  if($pending_count[0] > 0) {
    $totl_pcunt = $pending_count[0];
  }else{
    $totl_pcunt= 0;
  }
  return $totl_pcunt;
}
// end of puja Cration for Project funcation for pending approvals
//== master manage Sub-Project Created by Puja start
function TotalPenSubPrjCount($con, $sessionid){

  $url = "master/manage_project/mngsubproject.php";
  $menuid = getMenuById($con, $url);
  $maintable = "prj_subproject";
  $histrytable = "prj_subproject_apvl_histry"; // - history table 
  $mainstatus = "status"; //= main table where store approval status 
  $mainstage = "stage_no"; //= main table
  $maincreated_by = "created_by";

  $pending_count = gettotal_pendingcount($con, $maintable, $mainstatus, $mainstage, $menuid, '', $maincreated_by, $histrytable);
 
  if($pending_count[0] > 0) {
    $totl_subpcunt = $pending_count[0];
  }else{
    $totl_subpcunt= 0;
  }
  return $totl_subpcunt;
}
// end master manage Sub-Project Created by Puja

function TotalprojectApproval($con,$sessionid){
  $categoryms = categoryms($con,$sessionid);
  $subcategoryms = subcategoryms($con,$sessionid);
  $groupms = groupms($con,$sessionid);
  $subgroupms = subgroupms($con,$sessionid);
  $materiams = materiams($con,$sessionid);
  $projct_cunt = TotalPenPrjCount($con,$sessionid);
  $subprojct_cunt = TotalPenSubPrjCount($con,$sessionid);
  $count = $categoryms+$subcategoryms+$groupms+$subgroupms+$materiams+$projct_cunt+$subprojct_cunt;
  return $count;
}

function TotalLtrApproval($con,$sessionid){
  $LtrSender = LtrSender($con,$sessionid);
  $LtrApprover = LtrApprover($con,$sessionid);
  $LtrSignatory = LtrSignatory($con,$sessionid);
  $LtrAssigner = LtrAssigner($con,$sessionid);

  $count = $LtrSender+$LtrApprover+$LtrSignatory+$LtrAssigner;
  return $count;
}
//letter end


//===================== start resco module =======================//
  function Alltotal_of_resco_cunt($con,$sessionid) {
    $procreqs = totalprocmntReq($con,$sessionid);
    $value_ation = totalevaluetn($con,$sessionid);
    $add_unt = total_unt($con,$sessionid);
    $devic_dtl = total_devic($con,$sessionid);
    $client_dtl = total_client($con,$sessionid);
    $component_dtl = total_component($con,$sessionid);
    $bill_dtl = total_bill($con,$sessionid);
    $rescodpr = rescodprallpending($con,$sessionid);
    $allrentaprvls = $procreqs + $value_ation + $add_unt + $devic_dtl + $client_dtl + $component_dtl+$bill_dtl+$rescodpr;
    //$allrentaprvls = $procreqs;
    return $allrentaprvls;
  }
  function rescodpr($con,$sessionid){
    $ftchmstrdata = mysqli_query($con,"SELECT y.id as empID, y.fullname as name,z.loc_type FROM hr_employee_service_register x, mstr_emp y,hr_location z WHERE x.ref_id = 0 AND x.emp_name = y.id AND y.status='1' AND x.department_id='19' AND x.location_id=z.id AND z.loc_type='office' UNION (SELECT y.id as empID, x.emp_name as name,z.loc_type FROM hr_employee_service_register x, mstr_emp y,hr_location z WHERE x.ref_id <> 0 AND y.mstr_ref_id = x.ref_id AND y.status='1' AND x.department_id='19' AND x.location_id=z.id AND z.loc_type='office')");
    while($rows = mysqli_fetch_object($ftchmstrdata)){
      $get_datas[] = $rows->empID;
    }
    if(in_array($_SESSION['ERP_SESS_ID'],$get_datas)){
      $result = mysqli_query($con,"SELECT rescoID FROM `resco_dpr` WHERE `by_Approve_ID`='' AND `status`!='2' GROUP BY `rdate`,`adminId` ORDER BY `rescoID` DESC");
    }
    $rowcount = mysqli_num_rows($result);
    return $rowcount;
  }
  function rescodprprblm($con,$sessionid){ 
    $ftchmstrdata = mysqli_query($con,"SELECT y.id as empID, y.fullname as name,z.loc_type FROM hr_employee_service_register x, mstr_emp y,hr_location z WHERE x.ref_id = 0 AND x.emp_name = y.id AND y.status='1' AND x.department_id='19' AND x.location_id=z.id AND z.loc_type='office' UNION (SELECT y.id as empID, x.emp_name as name,z.loc_type FROM hr_employee_service_register x, mstr_emp y,hr_location z WHERE x.ref_id <> 0 AND y.mstr_ref_id = x.ref_id AND y.status='1' AND x.department_id='19' AND x.location_id=z.id AND z.loc_type='office')");
    while($rows = mysqli_fetch_object($ftchmstrdata)){
      $get_data[] = $rows->empID;
    }   
    if(in_array($_SESSION['ERP_SESS_ID'],$get_data)){     
      $result = mysqli_query($con,"SELECT resco_dpr.rescoID as xid,resco_dpr_problem.id,resco_dpr_prblm_dtls.id,resco_dpr_problem.id as prblmid,resco_dpr_problem.status as sstatus FROM resco_dpr  LEFT JOIN resco_dpr_problem ON resco_dpr.rescoID = resco_dpr_problem.dpr_id LEFT JOIN resco_dpr_prblm_dtls ON resco_dpr.rescoID = resco_dpr_prblm_dtls.dpr_id WHERE resco_dpr.prjproblemss!='' AND resco_dpr_problem.status='0' GROUP BY resco_dpr.rdate, resco_dpr.created_date ORDER BY resco_dpr.rdate DESC"); 
    }elseif($_SESSION['ERP_SESS_ID']){
      $result = mysqli_query($con,"SELECT id FROM `resco_dpr_problem`  WHERE status='2' AND raised_by='".$_SESSION['ERP_SESS_ID']."' GROUP BY dpr_id ORDER BY created_on DESC"); 
    }
    $rowcount = mysqli_num_rows($result);
    return $rowcount;
  } 
  function rescodprallpending($con,$sessionid){
    $sumtotals = rescodprprblm($con,$sessionid)+rescodpr($con,$sessionid);
    return $sumtotals;
  }
  function totalprocmntReq($con,$sessionid) {  /// procurment request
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
  }
  function totalevaluetn($con,$sessionid) {  // value evaluation
    $fstapp = array("489","615");  // deepika biswal , 615- jogasish barik 
    $session_id = $_SESSION['ERP_SESS_ID'];
    if(in_array($session_id, $fstapp)){
      $get_val = mysqli_query($con,"SELECT id FROM resco_valuation_add WHERE status = '1' AND apvl_status='0' ORDER BY id DESC");
      $get_val_atn = mysqli_num_rows($get_val);
      //return $get_val_atn;
    }
    else{
      $get_val_atn = 0;
    }
    return $get_val_atn;
  }
  function total_unt($con,$sessionid) {  // add unit
    $fstapp = array("489","615"); //489-deepika biswal 615-jogashish sir
    $session_id = $_SESSION['ERP_SESS_ID'];
    if(in_array($session_id, $fstapp)){
      $get_unt = mysqli_query($con,"SELECT id FROM resco_prjdetails WHERE status = '1' AND apvl_status='0' ORDER BY id DESC");
      $get_add_unt = mysqli_num_rows($get_unt);

    }
    else{
      $get_add_unt = 0;
    }
    return $get_add_unt;
  }
  function total_devic($con,$sessionid) {  /// device
    $fstapp = array("489");  // deepika biswal
    $sendapp = array("615"); //615=jogasish sir
    $session_id = $_SESSION['ERP_SESS_ID'];
    if(in_array($session_id, $fstapp)){
      $get_apvl = mysqli_query($con,"SELECT id FROM `resco_device_details` WHERE `status` = '1' AND `apval_status` IN ('0') ORDER BY id DESC");
      $get_devic = mysqli_num_rows($get_apvl);
      //return $get_procreq;
    }else if(in_array($session_id, $sendapp)){
      $get_apvl = mysqli_query($con,"SELECT id FROM `resco_device_details` WHERE `status` = '1' AND `apval_status` IN ('1') ORDER BY id DESC ");
      $get_devic = mysqli_num_rows($get_apvl);
      //return $get_procreq;
    }
    else{
      $get_devic = 0;
    }
    return $get_devic;
  }
  function total_client($con,$sessionid) {  /// clients 28-06-23
    $url = 'resco/resco_panel/clientlist.php';
    $getmenuid = mysqli_query($con, "SELECT id FROM master_menu WHERE menu_link LIKE '".$url."'");
    $getmenid = mysqli_fetch_object($getmenuid);
    $menuid = $getmenid->id;
    $total =  gettotal_pendingcount($con,'resco_add_client','apval_status','currentapprovalstage',$menuid,'subprj_id','created_by','resco_add_client_apvl');
    if($total[0] > 0){
      $get_totalclint = $total[0];
    }else{
      $get_totalclint = 0;
    }
    return $get_totalclint;
    //return $total[0];
  }
  function total_component($con,$sessionid) {  /// components
    $fstapp = array("615","89"); //89=ajeet kumar singh, 615=jogasish sir
    $sendapp = array("489"); //489=deepika biswal
    $session_id = $_SESSION['ERP_SESS_ID'];
    if(in_array($session_id, $fstapp)){
      $get_apvl = mysqli_query($con,"SELECT id FROM `resco_add_components` WHERE `status` = '1' AND `apval_status` IN ('0') ORDER BY id DESC");
      $get_devic = mysqli_num_rows($get_apvl);
      //return $get_procreq;
    }
    else if(in_array($session_id, $sendapp)){
      $get_apvl = mysqli_query($con,"SELECT id FROM `resco_add_components` WHERE `status` = '1' AND `apval_status` IN ('1') ORDER BY id DESC ");
      $get_devic = mysqli_num_rows($get_apvl);
      //return $get_procreq;
    }
    else{
      $get_devic = 0;
    }
    return $get_devic;
  }
  function total_bill($con,$sessionid) {  /// billing
    $fstapp = array("94"); //94=Arun indeer 
    $sendapp = array("765"); //765=Manoranjan Patra 
    $session_id = $_SESSION['ERP_SESS_ID'];
    if(in_array($session_id, $fstapp)){
      $get_apvl = mysqli_query($con,"SELECT id FROM `resco_bill_unitvalu_invice` WHERE `status` = '1' AND `apval_status` IN ('0') ORDER BY id DESC");
      $get_devic = mysqli_num_rows($get_apvl);
      //return $get_procreq;
    }
    else if(in_array($session_id, $sendapp)){
      $get_apvl = mysqli_query($con,"SELECT id FROM `resco_bill_unitvalu_invice` WHERE `status` = '1' AND `apval_status` IN ('2') ORDER BY id DESC");
      $get_devic = mysqli_num_rows($get_apvl);
      //return $get_procreq;
    }
    else{
      $get_devic = 0;
    }
    return $get_devic;
  }
  //===================== end resco module =======================//



//TeleCaller Start
function total_telecaller($con,$sessionid){
  if($sessionid == '272'){
  $sql = "SELECT * FROM main_add_official_contacts WHERE status = '2'";
  $result = mysqli_query($con,$sql);
  $telecaller = mysqli_num_rows($result);
  return $telecaller;
  }
}
// end TeleCaller


function TotalMaster($con,$sessionid){
  $ttlpendbnkacc = ttlpendbnkacc($con,$sessionid);
  $TotalLtrApproval = TotalLtrApproval($con,$sessionid);
  $TotalprojectApproval = TotalprojectApproval($con,$sessionid);
  $totalBeneficiaryAppr= TotalPenBeniCount($con,$sessionid);// Sreedhar CREATED FOR BENEFICIARY
  $totallocalsupplierappr= TotalSupplierCount($con,$sessionid);//Created by Chetan for local supplier
  $totalarrearmsterappr = ttlpendarrear($con,$sessionid);//arrear master by chinmayee
  $totalgodownmsterappr = ttlpendgodown($con,$sessionid);
  $totallocationapprcount = TotalLocationCount($con,$sessionid);//Created by Chetan for mange location
  $TotalorgCount          = TotalorgCount($con, $sessionid);
  $TotalbankCount         = TotalbankCount($con, $sessionid); 
  $Totalcustomerapprvl = customerpendingcount($con, $sessionid);
  $total_pending_creditor = TotalcreditorApproval($con, $sessionid);
  $totalmstrhrapprcount= master_hr_TotalCount($con,$sessionid);
  $count = $TotalLtrApproval+$ttlpendbnkacc+$TotalprojectApproval+$totalBeneficiaryAppr+$totalarrearmsterappr+$totallocationapprcount+$TotalorgCount+$TotalbankCount + $Totalcustomerapprvl + $total_pending_creditor + $totalmstrhrapprcount+$totalgodownmsterappr;
  return $count;
}
//manage location created by Chetan
function TotalLocationCount($con,$sessionid){
    $mngstate = mngstate($con,$sessionid);
    $mngdistrict = mngdistrict($con,$sessionid);
    $mngblock = mngblock($con,$sessionid);
    $mnggrnpyt = mnggrnpyt($con,$sessionid);
    $mngvillage = mngvillage($con,$sessionid);
    $count = $mngstate+$mngdistrict+$mngblock+$mnggrnpyt+$mngvillage;
    return $count;
}
// Manage location(state,district,block,gramapanchayat) created by chetan
function mngstate($con,$sessionid){
  $url = "master/manage_location/mngstate.php";
  $menuid = getMenuById($con, $url);
  $table = 'prj_state';
  $field = 'status';
  $field2 = 'stage_no';
  $crt_empid= 'created_by';
  $historytable='prj_state_history_details';
  $ld = gettotal_pendingcount($con,$table,$field,$field2,$menuid,'',$crt_empid,$historytable);
  return $ld[0];
}
function mngdistrict($con,$sessionid){
  $url = "master/manage_location/mngdistrict.php";
  $menuid = getMenuById($con, $url);
  $table = 'prj_district';
  $field = 'status';
  $field2 = 'stage_no';
  $crt_empid= 'created_by';
  $historytable='prj_district_history_details';
  $ld = gettotal_pendingcount($con,$table,$field,$field2,$menuid,'',$crt_empid,$historytable);
  return $ld[0];
}
function mngblock($con,$sessionid){
  $url = "master/manage_location/mngblock.php";
  $menuid = getMenuById($con, $url);
  $table = 'prj_block';
  $field = 'status';
  $field2 = 'stage_no';
  $crt_empid= 'created_by';
  $historytable='prj_block_history_details';
  $ld = gettotal_pendingcount($con,$table,$field,$field2,$menuid,'',$crt_empid,$historytable);
  return $ld[0];
}
function mnggrnpyt($con,$sessionid){
  $url = "master/manage_location/mnggpanchayat.php";
  $menuid = getMenuById($con, $url);
  $table = 'prj_gpanchayat';
  $field = 'status';
  $field2 = 'stage_no';
  $crt_empid= 'created_by';
  $historytable='prj_gpanchayat_history_details';
  $ld = gettotal_pendingcount($con,$table,$field,$field2,$menuid,'',$crt_empid,$historytable);
  return $ld[0];
}
function mngvillage($con,$sessionid){
  $url = "master/manage_location/mngvillage.php";
  $menuid = getMenuById($con, $url);
  $table = 'prj_village';
  $field = 'status';
  $field2 = 'stage_no';
  $crt_empid= 'created_by';
  $historytable='prj_village_history_details';
  $ld = gettotal_pendingcount($con,$table,$field,$field2,$menuid,'',$crt_empid,$historytable);
  return $ld[0];
}
// mange location function end
//Manage Bank.........
Function TotalbankCount($con,$sessionid){
    $url          = "master_fin/manageBank/mng_bankname.php";
    $menuid       =  getMenuById($con, $url);;
    $table        = 'fin_bankname';
    $field        = 'status';
    $field2       = 'stage_no';
    $crt_empid    = 'created_by';
    $historytable = 'fin_bank_history_details';
    $ld           = gettotal_pendingcount($con,$table,$field,$field2,$menuid,'',$crt_empid,$historytable);
    return $ld[0];
}
//Manage Organisation..........
function TotalorgCount($con,$sessionid){
 
  $url            = "master_fin/mngorganization/mngorg.php"; 
  $menuid         =  getMenuById($con, $url);
  $table          = 'prj_organisation';
  $field          = 'status';
  $field2         = 'stage_no';
  $crt_empid      = 'created_by';
  $historytable   ='prj_organization_history_details';
  $ld             = gettotal_pendingcount($con,$table,$field,$field2,$menuid,'',$crt_empid,$historytable);
  return $ld[0];
}
// Total pending count in local supplier used dynamicaliy created by Chetan
function TotalSupplierCount($con,$sessionid){
  $url = "master_fin/manage_local_supplier/mnglclsuplr.php";
  $menuid = getMenuById($con, $url);
  $table = 'fin_local_supplier';
  $field = 'isapprove';
  $field2 = 'stage_no';
  $crt_empid= 'created_by';
  $historytable='fin_local_supplier_history_details';
  $ld = gettotal_pendingcount($con,$table,$field,$field2,$menuid,'',$crt_empid,$historytable);
  return $ld[0];
}
// End of pending count in local supplier
function customerpendingcount($con, $sessionid)
{
  $url            = "finance/security/allbg.php";
  $menuid         =  getMenuById($con, $url);
  $table          = 'fin_customers';
  $field          = 'cust_status';
  $field2         = 'stage_no';
  $bg_empid      = 'created_by';
  $historytable   ='fin_customers_history_details';
  $ld             = gettotal_pendingcount($con,$table,$field,$field2,$menuid,'',$bg_empid,$historytable);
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
function TotalPenBeniCount($con, $sessionid){

  $url = "master_fin/beneficiary/beneficiary_acuntlist.php";
  $menuid = getMenuById($con, $url);
  $maintable = "fin_beneficiary_accuntdtls";
  $histrytable = "fin_beneficiary_accunt_apvl";
  $mainstatus = "apvl_status"; //= main table
  $mainstage = "stage_no"; //= main table
  $maincreated_by = "created_by";

  $pending_count = gettotal_pendingcount($con, $maintable, $mainstatus, $mainstage, $menuid, '', $maincreated_by, $histrytable);
  if($pending_count[0] > 0) {
    return $pending_count[0];
  }else{
    return 0;
  }
}
// end of Sreeedhar Cration for beneficiary funcation for pending approvals
// charity start
function charity($con,$sessionid){
  if($sessionid == '43'){
  $sql = "SELECT * FROM fin_charity_details WHERE status = 0";
  $result = mysqli_query($con,$sql);
  $count = mysqli_num_rows($result);
  return $count;
  }else if($sessionid == '1'){
  $sql = "SELECT * FROM fin_charity_details WHERE status = 2";
  $result = mysqli_query($con,$sql);
  $count = mysqli_num_rows($result);
  return $count;
  }
}
// charity end
// fooding start
function fooding($con,$sessionid){

  $url    = 'finance/foodingrates/mngfoodexpense.php';
  $menuid = getMenuById($con, $url); // provide menu id
  $table  = 'fin_food_expense_details';
  $field  = 'status';
  $field2 = 'currentapprovalstage';
  $emp_id = $sessionid;
  $earray = gettotal_pendingcount($con,$table,$field,$field2,$menuid,$emp_id,'','','','','');
  $count  = $earray[0];
  return $count;

}
// fooding end
// Banking approval start
function bankingapproval($con,$sessionid){
   $finance_req = fin_bank_approval($con,$sessionid);
    $expense_req = exp_bank_approval($con,$sessionid);
    $totalbankpayreqs = $finance_req + $expense_req;
    return $totalbankpayreqs;
  }
function fin_bank_approval($con,$sessionid){
    $sql1=mysqli_query($con,"SELECT `first_approver`,`sec_approver`,`third_approver`,`repayment_apprv` FROM`fin_payment_reqst_aprv` WHERE id='1'");
    $fetchqapprv1=mysqli_fetch_object($sql1);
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
    if($sessionid == $frstappvid){
     $sql = "SELECT x.id as reqid, x.payreqdt, x.reqbyid, x.reqby, x.payreqfor, x.final_approved_date, x.status, y.fullname, z.id AS zid, z.pay_request_id, z.organisation_id, z.payreq_by_id, z.is_multiple_prnum, z.pr_num, z.payreq_dt, z.request_for, z.rqst_for_form_id, z.party_name, z.order_num, z.sub_prj, z.bms, z.payreq_amt, z.amt_range_id, z.amt_type, z.payreq_status, z.payment_status, z.bank_payment_sts, s.status, p.othrhead, p.prtclr,fa.id asfaid,fa.reqaprvlmsg,fa.payreq_status,fa.stat_msg_by,fa.created_on AS finaldt FROM `fin_payment_request` x, `mstr_emp` y, `fin_all_pay_request` z LEFT JOIN prj_organisation s ON (s.id = z.organisation_id) LEFT JOIN fin_payment_request_others p ON (z.pay_request_id = p.payreq_id) LEFT JOIN fin_payreq_aprvl_msg fa ON (z.pay_request_id = fa.payreqid) WHERE x.`reqbyid`=y.`id` AND x.`id`=z.`pay_request_id` AND x.`status`='1' AND z.`payreq_status` = '1' AND fa.stat_msg_by ='43' AND fa.created_on >='2023-01-01' AND z.bank_payment_sts ='0'";
        $result = mysqli_query($con, $sql);
        $count = mysqli_num_rows($result);
    }
    if($sessionid == $secondappvid){
      $sql = "SELECT x.id as reqid, x.payreqdt, x.reqbyid, x.reqby, x.payreqfor, x.final_approved_date, x.status, y.fullname, z.id AS zid, z.pay_request_id, z.organisation_id, z.payreq_by_id, z.is_multiple_prnum, z.pr_num, z.payreq_dt, z.request_for, z.rqst_for_form_id, z.party_name, z.order_num, z.sub_prj, z.bms, z.payreq_amt, z.amt_range_id, z.amt_type, z.payreq_status, z.payment_status, z.bank_payment_sts, s.status, p.othrhead, p.prtclr,fa.id asfaid,fa.reqaprvlmsg,fa.payreq_status,fa.stat_msg_by,fa.created_on AS finaldt FROM `fin_payment_request` x, `mstr_emp` y, `fin_all_pay_request` z LEFT JOIN prj_organisation s ON (s.id = z.organisation_id) LEFT JOIN fin_payment_request_others p ON (z.pay_request_id = p.payreq_id) LEFT JOIN fin_payreq_aprvl_msg fa ON (z.pay_request_id = fa.payreqid) WHERE x.`reqbyid`=y.`id` AND x.`id`=z.`pay_request_id` AND x.`status`='1' AND z.`payreq_status` = '1' AND fa.stat_msg_by ='43' AND fa.created_on >='2023-01-01' AND z.bank_payment_sts ='2'";
      $result = mysqli_query($con, $sql);
      $count = mysqli_num_rows($result);
    }
    if($sessionid == $thirdappvid){
      $sql = "SELECT x.id as reqid, x.payreqdt, x.reqbyid, x.reqby, x.payreqfor, x.final_approved_date, x.status, y.fullname, z.id AS zid, z.pay_request_id, z.organisation_id, z.payreq_by_id, z.is_multiple_prnum, z.pr_num, z.payreq_dt, z.request_for, z.rqst_for_form_id, z.party_name, z.order_num, z.sub_prj, z.bms, z.payreq_amt, z.amt_range_id, z.amt_type, z.payreq_status, z.payment_status, z.bank_payment_sts, s.status, p.othrhead, p.prtclr,fa.id asfaid,fa.reqaprvlmsg,fa.payreq_status,fa.stat_msg_by,fa.created_on AS finaldt FROM `fin_payment_request` x, `mstr_emp` y, `fin_all_pay_request` z LEFT JOIN prj_organisation s ON (s.id = z.organisation_id) LEFT JOIN fin_payment_request_others p ON (z.pay_request_id = p.payreq_id) LEFT JOIN fin_payreq_aprvl_msg fa ON (z.pay_request_id = fa.payreqid) WHERE x.`reqbyid`=y.`id` AND x.`id`=z.`pay_request_id` AND x.`status`='1' AND z.`payreq_status` = '1' AND fa.stat_msg_by ='43' AND fa.created_on >='2023-01-01' AND z.bank_payment_sts ='3'";
      $result = mysqli_query($con, $sql);
      $count = mysqli_num_rows($result);
    }
    if($sessionid == $repayappvid){
      $sql = "SELECT x.id as reqid, x.payreqdt, x.reqbyid, x.reqby, x.payreqfor, x.final_approved_date, x.status, y.fullname, z.id AS zid, z.pay_request_id, z.organisation_id, z.payreq_by_id, z.is_multiple_prnum, z.pr_num, z.payreq_dt, z.request_for, z.rqst_for_form_id, z.party_name, z.order_num, z.sub_prj, z.bms, z.payreq_amt, z.amt_range_id, z.amt_type, z.payreq_status, z.payment_status, z.bank_payment_sts, s.status, p.othrhead, p.prtclr,fa.id asfaid,fa.reqaprvlmsg,fa.payreq_status,fa.stat_msg_by,fa.created_on AS finaldt FROM `fin_payment_request` x, `mstr_emp` y, `fin_all_pay_request` z LEFT JOIN prj_organisation s ON (s.id = z.organisation_id) LEFT JOIN fin_payment_request_others p ON (z.pay_request_id = p.payreq_id) LEFT JOIN fin_payreq_aprvl_msg fa ON (z.pay_request_id = fa.payreqid) WHERE x.`reqbyid`=y.`id` AND x.`id`=z.`pay_request_id` AND x.`status`='1' AND z.`payreq_status` = '1' AND fa.stat_msg_by ='43' AND fa.created_on >='2023-01-01' AND (z.bank_payment_sts ='4' OR z.bank_payment_sts ='5' OR z.bank_payment_sts ='6')";
      $result = mysqli_query($con, $sql);
      $count = mysqli_num_rows($result);
    }
  return $count;
}
function exp_bank_approval($con,$sessionid){
    $sql1=mysqli_query($con,"SELECT `first_approver`,`sec_approver`,`third_approver`,`repayment_apprv` FROM`fin_payment_reqst_aprv` WHERE id='1'");
    $fetchqapprv1=mysqli_fetch_object($sql1);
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
    if($sessionid == $frstappvid){
      $sql = "SELECT x.`id`, x.`req_by`, x.`req_by_emp_code`, x.`req_no`, x.`req_time`, x.`req_for_emp_code`, x.`purpose`, x.`sub_project_id`, x.`bill_milestone`, x.`is_approve_show`, x.`total_amount`, x.`created_on`, x.`amt_range_id`, x.`nxt_aprvl_stage`, x.`created_by`, x.`bank_payment_sts`,ap.created_on AS apprvdt, a.`fullname`, cr.`fullname` as cr_full,b.`pname`, psp.`spname` FROM `exp_payment_request` x JOIN `exp_pyrq_aprvl_rcrd` ap ON x.`id` = ap.`exp_pyrq_id` JOIN `mstr_emp` cr ON x.`req_for` = cr.`id` JOIN `mstr_emp` a ON x.`req_by` = a.`id` JOIN `prj_project` b ON x.`project_id` = b.`id` LEFT JOIN `prj_subproject` psp ON x.`sub_project_id` = psp.`id` WHERE x.`status` = '1' AND x.`is_approve_show` ='3' AND ap.`aprvr_id`='43' AND ap.created_on >='2023-01-01' AND x.bank_payment_sts ='0'";

      $result = mysqli_query($con, $sql);
      $count = mysqli_num_rows($result);
    }
    if($sessionid == $secondappvid){
    $sql = "SELECT x.`id`, x.`req_by`, x.`req_by_emp_code`, x.`req_no`, x.`req_time`, x.`req_for_emp_code`, x.`purpose`, x.`sub_project_id`, x.`bill_milestone`, x.`is_approve_show`, x.`total_amount`, x.`created_on`, x.`amt_range_id`, x.`nxt_aprvl_stage`, x.`created_by`, x.`bank_payment_sts`,ap.created_on AS apprvdt, a.`fullname`, cr.`fullname` as cr_full,b.`pname`, psp.`spname` FROM `exp_payment_request` x JOIN `exp_pyrq_aprvl_rcrd` ap ON x.`id` = ap.`exp_pyrq_id` JOIN `mstr_emp` cr ON x.`req_for` = cr.`id` JOIN `mstr_emp` a ON x.`req_by` = a.`id` JOIN `prj_project` b ON x.`project_id` = b.`id` LEFT JOIN `prj_subproject` psp ON x.`sub_project_id` = psp.`id` WHERE x.`status` = '1' AND x.`is_approve_show` ='3' AND ap.`aprvr_id`='43' AND ap.created_on >='2023-01-01' AND x.bank_payment_sts ='2'";
      $result = mysqli_query($con, $sql);
      $count = mysqli_num_rows($result);

    }
    if($sessionid == $thirdappvid){
    $sql = "SELECT x.`id`, x.`req_by`, x.`req_by_emp_code`, x.`req_no`, x.`req_time`, x.`req_for_emp_code`, x.`purpose`, x.`sub_project_id`, x.`bill_milestone`, x.`is_approve_show`, x.`total_amount`, x.`created_on`, x.`amt_range_id`, x.`nxt_aprvl_stage`, x.`created_by`, x.`bank_payment_sts`,ap.created_on AS apprvdt, a.`fullname`, cr.`fullname` as cr_full,b.`pname`, psp.`spname` FROM `exp_payment_request` x JOIN `exp_pyrq_aprvl_rcrd` ap ON x.`id` = ap.`exp_pyrq_id` JOIN `mstr_emp` cr ON x.`req_for` = cr.`id` JOIN `mstr_emp` a ON x.`req_by` = a.`id` JOIN `prj_project` b ON x.`project_id` = b.`id` LEFT JOIN `prj_subproject` psp ON x.`sub_project_id` = psp.`id` WHERE x.`status` = '1' AND x.`is_approve_show` ='3' AND ap.`aprvr_id`='43' AND ap.created_on >='2023-01-01' AND x.bank_payment_sts ='3'";
      $result = mysqli_query($con, $sql);
      $count = mysqli_num_rows($result);

    }
    if($sessionid == $repayappvid){
      $sql = "SELECT x.`id`, x.`req_by`, x.`req_by_emp_code`, x.`req_no`, x.`req_time`, x.`req_for_emp_code`, x.`purpose`, x.`sub_project_id`, x.`bill_milestone`, x.`is_approve_show`, x.`total_amount`, x.`created_on`, x.`amt_range_id`, x.`nxt_aprvl_stage`, x.`created_by`, x.`bank_payment_sts`,ap.created_on AS apprvdt, a.`fullname`, cr.`fullname` as cr_full,b.`pname`, psp.`spname` FROM `exp_payment_request` x JOIN `exp_pyrq_aprvl_rcrd` ap ON x.`id` = ap.`exp_pyrq_id` JOIN `mstr_emp` cr ON x.`req_for` = cr.`id` JOIN `mstr_emp` a ON x.`req_by` = a.`id` JOIN `prj_project` b ON x.`project_id` = b.`id` LEFT JOIN `prj_subproject` psp ON x.`sub_project_id` = psp.`id` WHERE x.`status` = '1' AND x.`is_approve_show` ='3' AND ap.`aprvr_id`='43' AND ap.created_on >='2023-01-01' AND (x.bank_payment_sts ='4' OR x.bank_payment_sts ='5' OR x.bank_payment_sts ='6')";
      $result = mysqli_query($con, $sql);
      $count = mysqli_num_rows($result);
    }
  return $count;

}
// Banking approval

//master hr  start..
function master_hr_TotalCount($con,$sessionid){
    $mngplace = mngplace($con,$sessionid);
    $holiday = holiday($con,$sessionid);
    $count = $mngplace+$holiday;
    return $count;
}

// Manage place 
function mngplace($con,$sessionid){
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


   $total=$pcount+$total_Hold;

   return $total;
 
}
// manage place end

// holiday master
function holiday($con,$sessionid){
    $sessionid = $_SESSION['ERP_SESS_ID'];
    $maintable = "hr_holidays";
    $histrytable = "hr_holidays_history";
    $status = "app_status";
    $stage = "stage";
    $created_by = "created_by";
    $url = "master_hr/holidays/holiday_master_all.php";
    $menuid = getMenuById($con, $url);
    $pending_count = gettotal_pendingcount($con, $maintable, $status, $stage, $menuid, '', $created_by, $histrytable);

    if ($pending_count[0] > 0) {
        $pcount = $pending_count[0];
    } else {
        $pcount = 0;
        
    } 
  $result_Hold = mysqli_query($con, "SELECT x.*,x.id as x_id,z.`fullname`, y.`action_by`, p.`lname` FROM `hr_holidays` x JOIN `mstr_emp` z ON x.`created_by` = z.`id` JOIN `hr_location` p ON x.`office` = p.`id` JOIN (SELECT `lo_id`, MAX(`created_on`) AS max_created_on FROM `hr_holidays_history` GROUP BY `lo_id`) latest_y ON x.`id`=latest_y.`lo_id` JOIN `hr_holidays_history` y ON x.`id` = y.`lo_id` AND latest_y.`max_created_on` = y.`created_on` WHERE x.`app_status` = '4' AND y.`action_by` = '$sessionid'");
    $total_Hold = mysqli_num_rows($result_Hold);


   $total=$pcount+$total_Hold;

   return $total;
 
}
// holiday master end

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
function arrearattpending($con,$sessionid) {
  $url    = 'hr/arrear/mngarrear.php';
  $menuid = getMenuById($con, $url);
  $totl   = gettotal_pendingcount($con,'hr_arrear_enrty','status','stage_no',$menuid,'','created_by','hr_arrear_message');
  $count  = $totl[0];
  return $count;
}
function wfhappending($con,$sessionid) {
  $url    = 'hr/WFH/hr_wfh_list.php';
  $menuid = getMenuById($con, $url);
  $totl   = gettotal_pendingcount($con,'hr_wfh_emp_details','status','stage',$menuid,'','created_by',' hr_wfh_msg_details');
  $count  = $totl[0];
  return $count;
}
function wfhrecappending($con,$sessionid) {
  $url    = 'hr/WFH/hr_wfh_list.php';
  $menuid = getMenuById($con, $url);
  $totl   = gettotal_pendingcount($con,' hr_wfh_emp_details','reconcile_status','reconcile_stage',$menuid,'','created_by',' hr_wfh_reconcile_msg');
  $count  = $totl[0];
  return $count;
}
function ttlpendarrear($con,$sessionid) {
  $url    = 'master_hr/arrear/arrear_list.php';
  $menuid = getMenuById($con, $url);
  $totl   = gettotal_pendingcount($con,' hr_arrear_mstr','status','stage_no',$menuid,'','created_by','  hr_arrear_mstr_dtls');
  $count  = $totl[0];
  return $count;
}
function ttlpendgodown($con,$sessionid) {
  $url    = 'master/manage_godown/pendinggodown.php';
  $menuid = getMenuById($con, $url);
  $totl   = gettotal_pendingcount($con,' prj_inventory','appr_status','stage',$menuid,'','created_by','  prj_inventory_histry');
  $count  = $totl[0];
  return $count;
}

//===========general approval STARTS gHere============================
  function TotalGenAprvl($con,$sessionid) {
    $genaprvlpend = genaprvlpend($con,$sessionid);
    
    $allgeneral = $genaprvlpend ;
    return $allgeneral;
  }
  function genaprvlpend($con,$sessionid) {
    $sessionid = $_SESSION['ERP_SESS_ID'];
     $url = 'general_approval/approval_panel/pending_gen_apprvl.php';
     $menuid = getMenuById($con,$url);
     $totl = gettotal_pendingcount($con,'general_entry','status','stage',$menuid,'','req_by','general_histry');

  $count = $totl[0];

 $ssesionid = $_SESSION['ERP_SESS_ID'];
 $result = mysqli_query($con,"SELECT x.*,x.id as xid,y.id,y.pname,z.id,z.spname,w.id,w.organisation,a.id,a.fullname,b.id,b.parent_id,b.mstr_type_value FROM general_entry x JOIN prj_project y ON x.project=y.id JOIN prj_subproject z ON x.sub_project=z.id JOIN prj_organisation w ON x.organization_id=w.id JOIN mstr_emp a ON x.responsible_person=a.id JOIN master_type_dtls b ON x.purpose=b.id JOIN (SELECT gen_id, MAX(created_on) AS max_time FROM general_histry GROUP BY gen_id) latest_c ON x.id = latest_c.gen_id JOIN general_histry c ON x.id = c.gen_id AND latest_c.max_time = c.created_on WHERE x.status = '4' AND (x.req_by = '$ssesionid' OR c.approved_by = '$ssesionid') AND b.parent_id=29");
    $total_results = mysqli_num_rows($result);
  return $count + $total_results;
}


//general approval ENDS gHere=============================
?>