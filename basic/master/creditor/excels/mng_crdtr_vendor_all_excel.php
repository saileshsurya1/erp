<?php
require_once('../../../config.php');
require_once('../../../auth.php');
include_once('../../../approvalmatrixfunction.php');
if (session_id() == "") {
  session_start();
}
$sessionid = $_SESSION['ERP_SESS_ID'];
$filename = 'mng_crdtr_vendor_excel.csv';
$file = fopen($filename, 'w');
$column_headers = array("Sl.No.", "Primary Contact", "Company Name", "Sub Type", "Customer Phone Number", "GST Treatment", "Created By", "Created On", "Login ID", "Customer Type", "Type", "Customer Email", "Designation", "Department", "Website", "Place Of Supply", "Tax Preference", "Exemption Reason", "GSTIN / UIN", "PAN", "TAN", "Billing Attention", "Billing Country", "Billing Address", "Billing City", "Billing State", "Billing Zip", "Billing Phone", "Billing Fax", "Shipping Attention", "Shipping Country", "Shipping Address", "Shipping City", "Shipping State", "Shipping Zip Code", "Shipping Phone", "Shipping Fax", "Status", "Status Details");
fputcsv($file, $column_headers);
$query = $_POST['query'];
$pageName = $_POST['pageName'];
$vendr_type = $_POST['vendr_type'];
$_SESSION['pgNum'] = $page;
$_SESSION['vendr_type'] = $vendr_type;
$statement = mysqli_query($con, $query);
$total_data = mysqli_num_rows($statement);
$data = "";
if ($pageName == "mng_crdtr_vendor") {
  $url = "master/creditor/mngcreditor.php";
  $menuid = getMenuById($con, $url);

  if ($total_data > 0) {
    $i = 1;

    while ($fetch = mysqli_fetch_object($statement)) {
      $stat = $fetch->vendor_status;
      $stage_no = $fetch->stage_no;
      $dt1 = $fetch->created_on;
      $datefomat = getdateformat($con); //D-M-Y
      $dts = date($datefomat, strtotime($dt1));
      $table = "prj_creditor_history_details";
      $fieldname = "parent_id";
      $refid = $fetch->id;
      $refcolmn = "act_status";
      $empid = $fetch->created_by;
      $deptid = getdeptid($con, $empid);
      $project_id = '';
      $subproj_id = '';
      $request_amount = '';
      $approver_array = [];
      $employeeid = getapprover($con, $menuid, $stage_no, $stat, '', '', $deptid, '', $empid);
      $approver_array[] = $employeeid;

      $stage_nm = 'stage_no';
      $getfield_id = 'created_by';
      $orgn_id = '';
      $group_id_nm = '';
      $group_id = '';
      $maintable = '';
      $maintable_status = '';
      $maintable_stage = '';

      if ($stat == 0) {
        $status = 'Request Raised';
        $color = 'color:orange';
      } else {
        $getfield = "remarks";
        $status = getstatus($con, $table, $fieldname, $refid, $getfield, $refcolmn);
        $color = 'color:green';
      }
      if ($stat == 0 || $stat == 2) {
        $data = payliststatuswith($con, $menuid, $stage_no, $stat, $project_id, $subproj_id, $deptid, $request_amount, $empid, $table, $fieldname, $getfield_id, $refcolmn, 'id', $refid, $stage_nm, $orgn_id, $group_id_nm, $group_id, $maintable, $maintable_status, $maintable_stage);
        $color1 = 'color:Red';
      } else {
        $data = statuswithother($con, 'prj_creditor_history_details', 'parent_id', $fetch->id, $stat, 'created_by');
        $color1 = 'color:Green';
      }
      if ($vendr_type == 'pending') {
        $approver_values = explode(',', $approver_array[0]);
        if (in_array($sessionid, $approver_values)) {
          $data = array($i, "ErpVen_" . $refid, $fetch->contact_name, $fetch->vendor_name, $fetch->subtypenm, $fetch->vendor_contact, $fetch->gsttreat, getAllemployeedetails($con, $fetch->created_by, true), $fetch->created_on, $fetch->login_id, $fetch->cstmrtype, $fetch->typenm, $fetch->vendor_mail, $fetch->desgn, $fetch->dprtmnt, $fetch->website, $fetch->supplyplace, $fetch->taxprefer, $fetch->exmrsn, $fetch->tin_no, $fetch->vendor_pan, $fetch->vendor_tan, $fetch->bilattn, $fetch->bilcntry, $fetch->vendor_address, $fetch->bilcity, $fetch->bilstate, $fetch->pin, $fetch->bilphone, $fetch->bilfax, $fetch->shpattn, $fetch->shpcntry, $fetch->shpadd, $fetch->shpcity, $fetch->shpstate, $fetch->shpzip, $fetch->shpphone, $fetch->shpfax, $status, $data);
          fputcsv($file, $data);
          $i++;
        }
      } else {
        $data = array($i, "ErpVen_" . $refid, $fetch->contact_name, $fetch->vendor_name, $fetch->subtypenm, $fetch->vendor_contact, $fetch->gsttreat, getAllemployeedetails($con, $fetch->created_by, true), $fetch->created_on, $fetch->login_id, $fetch->cstmrtype, $fetch->typenm, $fetch->vendor_mail, $fetch->desgn, $fetch->dprtmnt, $fetch->website, $fetch->supplyplace, $fetch->taxprefer, $fetch->exmrsn, $fetch->tin_no, $fetch->vendor_pan, $fetch->vendor_tan, $fetch->bilattn, $fetch->bilcntry, $fetch->vendor_address, $fetch->bilcity, $fetch->bilstate, $fetch->pin, $fetch->bilphone, $fetch->bilfax, $fetch->shpattn, $fetch->shpcntry, $fetch->shpadd, $fetch->shpcity, $fetch->shpstate, $fetch->shpzip, $fetch->shpphone, $fetch->shpfax, $status, $data);
        fputcsv($file, $data);
        $i++;
      }
    }
  }
}

fclose($file);
header("Content-Description: File Transfer");
header("Content-Disposition: attachment; filename=" . $filename);
header("Content-Type: application/csv");
header("Content-Type: text/html");
readfile($filename);
unlink($filename);
exit();
