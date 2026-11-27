<?php
require_once('../../auth.php');
require_once('../../config.php');
include('../../approvalmatrixfunction.php');
$sessionid = $_SESSION['ERP_SESS_ID'];
//======================================================================================
# Module Name: Finance Module
# Page Name: ALL paymnet request. By Sreedhar Panigrahi
# About Page: This page is used for All payment request php pagination.
# Creation By: Sreedhar Panigrahi
# Creation Date: 19-10-2023
# Modification By: Sreedhar Panigrahi
# Modification Date: 19-10-2023 
# Database Tables: 
//======================================================================================
header("Content-type: text/csv");
header("Content-Disposition: attachment; filename=project_dpr_list.csv");
header("Pragma: no-cache");
header("Expires: 0");
$output = fopen("php://output", "w");

if (session_id() == "") {
      session_start();
}
$query = $_POST['query'];
$caltype = $_POST['caltype'];

$stme12 = mysqli_query($con, $query);
$total_data = mysqli_fetch_row($stme12);

function shownamefromidAlt($con, $fieldname, $table, $where)
{
      $qry = "SELECT $fieldname FROM $table WHERE $where ";
      $result = $con->query($qry);
      if ($result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                  $fieldname = $row[$fieldname];
            }
            return $fieldname;
      }
}
$url = "finance/pfr/pfrapproval.php";
$menuid = getMenuById($con, $url);

if ($caltype == '99') {
      if ($total_data > 0) {
            $i = $start + 1;
            fputcsv($output, array('Sl.No', 'Organisation Name', 'Project', 'Sub Project', 'Req. Dt.', 'Reqest Amount', 'Amount Assigned', 'Assignment Pending', 'PFR Time', 'Req. By', 'Responsible Person', 'Status', 'Status Details'));
            mysqli_data_seek($stme12, 0);

            while ($row = mysqli_fetch_assoc($stme12)) {
                  $dk = 0;
                  $pay_request_id = $row['pay_request_id'];
                  $payreq_dt = $row['payreq_dt'];
                  $org_id = $row['organisation_id'];
                  $orgn_name = $row['organisation']; //$db->ShowNamefromid("organisation", "prj_organisation", "id='$org_id'");
                  $prjid = $row['prjid'];
                  $project_name = $row['pname']; //$db->ShowNamefromid("pname", "prj_project", "id='$prjid'");
                  $subprj_id = $row['subprj_id'];
                  $sub_prj_name = $row['spname']; // $db->ShowNamefromid("spname", "prj_subproject", "id='$subprj_id'");
                  $payreq_amt = $row['payreq_amt'];
                  $pfr_comp_time = $row['pfr_comp_time'];
                  if ($pfr_comp_time != '') {
                        $pfr_comp_time = date('d-m-Y', strtotime($pfr_comp_time));
                  } else $pfr_comp_time = "Not Available";
                  $payreq_by_id = $row['payreq_by_id'];
                  $payreq_by_name = $row['rqstperson'];
                  $res_person_id = $row['res_person'];
                  if ($res_person_id != '') {
                        $squery = mysqli_query($con, "SELECT fullname FROM `mstr_emp` WHERE id = '$res_person_id'");
                        $sres = mysqli_fetch_assoc($squery);
                        $res_person_name = $sres['fullname'];
                  } else  $res_person_name = 'Not available';
                  $otherid = $row['otherid'];
                  $pr_num = $row['pr_num'];
                  $stat = $row['apv_status'];
                  if ($stat == "") {
                        $stat = 101;
                  }
                  $pfr_id = $row['pfrid'];
                  $date = date('d-m-Y', strtotime($payreq_dt));



                  if ($asignamnt = $row['total_amnt']) {
                        $assign = $asignamnt;
                  } else {
                        $assign = '0.00';
                  }
                  $dk = ($payreq_amt - $asignamnt);

                  $table = "pfr_history";
                  $fieldname = "pfr_id";
                  $refid = $pfr_id;
                  $refcolmn = "act_status";
                  if ($stat == 101) {
                        $status37 = 'Not Submitted';
                  } else if ($stat == 0) {
                        $status37 = 'Request Raised';
                  } else {
                        $table      = 'pfr_history';
                        $fieldname  = 'pfr_id';
                        $refid      =  $pfr_id;
                        $getfield   =  'remarks';
                        $refcolmn   = 'act_status';
                        $status37 = getstatus($con, $table, $fieldname, $refid, $getfield, $refcolmn);
                  }

                  $empid = $res_person_id;

                  $deptid = getdeptid($con, $empid);
                  $stage_no = $row['current_aprvl_stage'];
                  if ($stat == 101) {
                        $data = "Responsible Persion Assigned Details not Submittid yet ";
                  } else if ($stat == 0 || $stat == 2) {
                        $menuid               = $menuid;
                        $stage_no             = $stage_no;
                        $status               = $stat;
                        $project_id           = '';
                        $subproj_id           = '';
                        $dept_id              = $deptid;
                        $request_amount       = $payreq_amt;
                        $creat_by             = $res_person_id;
                        $dtlstable            = 'pfr_history';
                        $dtlsrefidcol         = 'pfr_id';
                        $dtlsapprovercol      = 'created_by';
                        $dtlsstatuscol        = 'act_status';
                        $tblid                = 'id';
                        $refid                = $pfr_id;
                        $stageColumnHistory   = 'stage_no';

                        $data = payliststatuswith($con, $menuid, $stage_no, $status, $project_id, $subproj_id, $dept_id, $request_amount, $creat_by, $dtlstable, $dtlsrefidcol, $dtlsapprovercol, $dtlsstatuscol, $tblid, $refid, $stageColumnHistory);
                  } else {
                        $table               = 'pfr_history';
                        $fieldname           = 'pfr_id';
                        $refid               = $pfr_id;
                        $stat                = $stat;
                        $getfield            = 'created_by';
                        $statusColumnHistory = 'act_status';

                        $data = statuswithother($con, $table, $fieldname, $refid, $stat, $getfield, $statusColumnHistory);
                  }

                  fputcsv($output, array(
                        $i,
                        $orgn_name,
                        $project_name,
                        $sub_prj_name,
                        $date,
                        $payreq_amt,
                        $assign,
                        $dk,
                        $pfr_comp_time,
                        $payreq_by_name,
                        $res_person_name,
                        $status37,
                        $data
                  ));

                  $i++;
            }
      } else {
            fputcsv($output, array('No Data Found please check with listing or Any Error Occurred'));
      }
} else if ($caltype == '999') {
      if ($total_data > 0) {
            $url = "finance/pfr/pfrapproval.php";
            $menuid = getMenuById($con, $url);
            $i = $start + 1;
            fputcsv($output, array('Sl.No', 'Organisation Name', 'Head', 'Payment to be Credit', 'Project', 'Sub Project', 'Req. Dt.', 'Reqest Amount', 'Amount Assigned', 'Assignment Pending', 'PFR Time', 'Req. By', 'Responsible Person', 'Status', 'Status Details'));
            mysqli_data_seek($stme12, 0);

            while ($row = mysqli_fetch_assoc($stme12)) {
                  $dk = 0;
                  $pay_request_id = $row['pay_request_id'];
                  $othrhead = $row['othrhead'];
                  $prtclr = $row['prtclr'];
                  $payreq_dt = $row['payreq_dt'];
                  $org_id = $row['organisation_id'];
                  $orgn_name = $row['organisation']; //$db->ShowNamefromid("organisation", "prj_organisation", "id='$org_id'");
                  $prjid = $row['prjid'];
                  $project_name = $row['pname']; //$db->ShowNamefromid("pname", "prj_project", "id='$prjid'");
                  $subprj_id = $row['subprj_id'];
                  $sub_prj_name = $row['spname']; // $db->ShowNamefromid("spname", "prj_subproject", "id='$subprj_id'");
                  $payreq_amt = $row['payreq_amt'];
                  $pfr_comp_time = $row['pfr_comp_time'];
                  if ($pfr_comp_time != '') {
                        $pfr_comp_time = date('d-m-Y', strtotime($pfr_comp_time));
                  } else $pfr_comp_time = "Not Available";
                  $payreq_by_id = $row['payreq_by_id'];
                  $payreq_by_name = $row['rqstperson'];
                  $res_person_id = $row['res_person'];
                  if ($res_person_id != '') {
                        $squery = mysqli_query($con, "SELECT fullname FROM `mstr_emp` WHERE id = '$res_person_id'");
                        $sres = mysqli_fetch_assoc($squery);
                        $res_person_name = $sres['fullname'];
                  } else  $res_person_name = 'Not available';
                  $otherid = $row['otherid'];
                  $pr_num = $row['pr_num'];
                  $stat = $row['apv_status'];
                  if ($stat == "") {
                        $stat = 101;
                  }
                  $sql32 = mysqli_query($con, "SELECT subtypenm FROM `fin_grouping_subtype` WHERE id = '$othrhead' ");
                  $result = mysqli_fetch_object($sql32);
                  $headname = $result->subtypenm;

                  if ($prtclr != 0) {
                        $sql = mysqli_query($con, "SELECT lnkwith, col_nm FROM fin_grouping_subtype WHERE id='$othrhead'");
                        $res = mysqli_fetch_object($sql);
                        $lnkwith = $res->lnkwith;
                        $col_nm = $res->col_nm;
                        $gtprtclr = mysqli_query($con, "SELECT id, $col_nm FROM $lnkwith WHERE id='$prtclr'");
                        $fthprtclr = mysqli_fetch_object($gtprtclr);
                        $paymentcredit = $fthprtclr->$col_nm;
                  }

                  $pfr_id = $row['pfrid'];
                  $date = date('d-m-Y', strtotime($payreq_dt));



                  if ($asignamnt = $row['total_amnt']) {
                        $assign = $asignamnt;
                  } else {
                        $assign = '0.00';
                  }
                  $dk = ($payreq_amt - $asignamnt);

                  $table = "pfr_history";
                  $fieldname = "pfr_id";
                  $refid = $pfr_id;
                  $refcolmn = "act_status";
                  if ($stat == 101) {
                        $status37 = 'Not Submitted';
                  } else if ($stat == 0) {
                        $status37 = 'Request Raised';
                  } else {
                        $getfield = "remarks";
                        $status37 = getstatus($con, $table, $fieldname, $refid, $getfield, $refcolmn);
                  }

                  $empid = $res_person_id;

                  $deptid = getdeptid($con, $empid);
                  $stage_no = $row['current_aprvl_stage'];
                  if ($stat == 101) {
                        $data = "Responsible Persion Assigned Details not Submittid yet ";
                  } else if ($stat == 0 || $stat == 2) {
                        $menuid               = $menuid;
                        $stage_no             = $stage_no;
                        $status               = $stat;
                        $project_id           = '';
                        $subproj_id           = '';
                        $dept_id              = $deptid;
                        $request_amount       = $payreq_amt;
                        $creat_by             = $res_person_id;
                        $dtlstable            = 'pfr_history';
                        $dtlsrefidcol         = 'pfr_id';
                        $dtlsapprovercol      = 'created_by';
                        $dtlsstatuscol        = 'act_status';
                        $tblid                = 'id';
                        $refid                = $pfr_id;
                        $stageColumnHistory   = 'stage_no';

                        $data = payliststatuswith($con, $menuid, $stage_no, $status, $project_id, $subproj_id, $dept_id, $request_amount, $creat_by, $dtlstable, $dtlsrefidcol, $dtlsapprovercol, $dtlsstatuscol, $tblid, $refid, $stageColumnHistory);
                  } else {
                        $table               = 'pfr_history';
                        $fieldname           = 'pfr_id';
                        $refid               = $pfr_id;
                        $stat                = $stat;
                        $getfield            = 'created_by';
                        $statusColumnHistory = 'act_status';

                        $data = statuswithother($con, $table, $fieldname, $refid, $stat, $getfield, $statusColumnHistory);
                  }

                  fputcsv($output, array(
                        $i,
                        $orgn_name,
                        $headname,
                        $paymentcredit,
                        $project_name,
                        $sub_prj_name,
                        $date,
                        $payreq_amt,
                        $assign,
                        $dk,
                        $pfr_comp_time,
                        $payreq_by_name,
                        $res_person_name,
                        $status37,
                        $data
                  ));

                  $i++;
            }
      } else {
            fputcsv($output, array('No Data Found please check with listing or Any Error Occurred'));
      }
}

fclose($output);
