<?php
require_once('../../config.php');
$filename = 'Manage_rent_aprvl.csv';
$file = fopen($filename, 'w');
$column_headers = array("Sl.No.","Dt","Req No","Req By","Project","Sub Project","Type","Purpose","Owner","Rent Rate","Mode");
fputcsv($file, $column_headers);
$tabid = $_GET['id'];
$sess_id = $_GET['sess_id'];
// CONDITION
if ($_GET['from_date'] != '' || $_GET['to_date'] != '' || $_GET['rntcd'] != '' || $_GET['req_no_rt_by'] != '' || $_GET['projectnm'] != '' || $_GET['subproject'] != '' || $_GET['rent_type'] != '' || $_GET['purpose'] != '' || $_GET['owner_id'] != '' || $_GET['rntrt'] != '' || $_GET['mode'] != '') {

    $from_date = mysqli_real_escape_string($con, $_GET['from_date']);
    $to_date = mysqli_real_escape_string($con, $_GET['to_date']);
    $rntcd = mysqli_real_escape_string($con, $_GET['rntcd']);
    $req_no_rt_by = mysqli_real_escape_string($con, $_GET['req_no_rt_by']);
    $projectnm = mysqli_real_escape_string($con, $_GET['projectnm']);
    $subproject = mysqli_real_escape_string($con, $_GET['subproject']);
    $rent_type = mysqli_real_escape_string($con, $_GET['rent_type']);
    $purpose = mysqli_real_escape_string($con, $_GET['purpose']);
    $owner_id = mysqli_real_escape_string($con, $_GET['owner_id']);
    $rntrt = mysqli_real_escape_string($con, $_GET['rntrt']);
    $mode = mysqli_real_escape_string($con, $_GET['mode']);

    if ($_GET['rntcd']) {
    $rntcd = $_GET['rntcd'];
    $whrcon .=" AND x.req_no_rt='".$rntcd."' ";
    }
    if ($_GET['req_no_rt_by']) {
    $req_no_rt_by = $_GET['req_no_rt_by'];
    $whrcon .=" AND x.req_no_rt_by='".$req_no_rt_by."' ";
    }
    if ($_GET['projectnm']) {
    $projectnm = $_GET['projectnm'];
    $whrcon .=" AND x.prj_id='".$projectnm."' ";
    }
    if ($_GET['subproject']) {
    $subproject = $_GET['subproject'];
    $whrcon .=" AND x.sub_prj_id='".$subproject."' ";
    }
    if ($_GET['rent_type']) {
    $rent_type = $_GET['rent_type'];
    $whrcon .=" AND x.rent_type='".$rent_type."' ";
    }
    if ($_GET['purpose']) {
    $purpose = $_GET['purpose'];
    $whrcon .=" AND x.purpose='".$purpose."' ";
    }
    if ($_GET['owner_id']) {
    $owner_id = $_GET['owner_id'];
    $whrcon .=" AND x.owner_id='".$owner_id."' ";
    }
    if ($_GET['rntrt']) {
    $rntrt = $_GET['rntrt'];
    $whrcon .=" AND x.rate LIKE '%".$rntrt."%' ";
    }
    if ($_GET['mode']) {
    $mode = $_GET['mode'];
    $whrcon .=" AND x.mode LIKE '%".$mode."%' ";
    }
    if ($_GET['from_date'] && $_GET['to_date']) {
    $date1 = date("Y-m-d", strtotime($_GET['from_date']));
    $date2 = date("Y-m-d", strtotime($_GET['to_date']));
    $whrcon .="  AND DATE(x.`created_on`) BETWEEN '$date1' AND '$date2' ";
    }

  if ($tabid == '1') {
    $result = mysqli_query($con,"SELECT x.*,y.`pname`,z.`spname`,a.`fullname` FROM rent_approval x,prj_project y,prj_subproject z,mstr_emp a WHERE x.`prj_id` = y.`id` AND x.`req_no_rt_by`=a.`id` AND x.`sub_prj_id`=z.`id` AND x.`no_of_stgs`=x.`current_no_of_stages` ".$whrcon." ORDER BY x.`id` DESC");
  }
  if ($tabid == '0') {
	$result = mysqli_query($con,"SELECT x.*,y.`pname`,z.`spname`,a.`fullname` FROM `rent_approval` x,`prj_project` y,`prj_subproject` z,`mstr_emp` a,`mstr_rate_rqst_stg_aaprvl` b,`mstr_rate_rqst_type` c WHERE x.`prj_id` = y.`id` AND x.`prj_type`=c.`id` AND x.`req_no_rt_by`=a.`id`  AND x.`sub_prj_id`=z.`id` AND b.`stage_nm`= x.`next_stage` AND b.`apprvl_emp_id`='$sess_id' AND b.`unique_id`=c.`unique_id` AND x.`cncl_flag` = '0' AND x.`rejc_flag` = '0' ".$whrcon." ORDER BY x.`id` DESC");
  }
  if ($tabid == '2') {
    $result = mysqli_query($con,"SELECT x.*,y.pname,z.spname,a.fullname FROM rent_approval x,prj_project y,prj_subproject z,mstr_emp a WHERE x.prj_id = y.id AND x.req_no_rt_by=a.id  AND x.sub_prj_id=z.id AND x.`cncl_flag` = '1' AND x.`cncl_by_id` = '$sess_id' ".$whrcon." ORDER BY x.id DESC ");
  }
  if ($tabid == '3') {
    $result = mysqli_query($con,"SELECT x.*,y.pname,z.spname,a.fullname FROM rent_approval x,prj_project y,prj_subproject z,mstr_emp a WHERE x.prj_id = y.id AND x.req_no_rt_by=a.id  AND x.sub_prj_id=z.id AND x.`rejc_flag` = '1' AND x.`rejc_by_id` = '$sess_id' ".$whrcon." ORDER BY x.id DESC ");
  }
  if ($tabid == '10') {
    $result = mysqli_query($con,"SELECT x.*,y.`pname`,z.`spname`,a.`fullname` FROM rent_approval x,prj_project y,prj_subproject z,mstr_emp a WHERE x.`prj_id` = y.`id` AND x.`req_no_rt_by`=a.`id` AND x.`sub_prj_id`=z.`id` ".$whrcon." ORDER BY x.`id` DESC");
  }
}else{
  if ($tabid == '1') {
    $result = mysqli_query($con,"SELECT x.*,y.`pname`,z.`spname`,a.`fullname` FROM rent_approval x,prj_project y,prj_subproject z,mstr_emp a WHERE x.`prj_id` = y.`id` AND x.`req_no_rt_by`=a.`id` AND x.`sub_prj_id`=z.`id` AND x.`no_of_stgs`=x.`current_no_of_stages` ORDER BY x.`id` DESC");
  }
  if ($tabid == '2') {
    $result = mysqli_query($con,"SELECT x.*,y.pname,z.spname,a.fullname FROM rent_approval x,prj_project y,prj_subproject z,mstr_emp a WHERE x.prj_id = y.id AND x.req_no_rt_by=a.id  AND x.sub_prj_id=z.id AND x.`cncl_flag`= '1' ORDER BY x.id DESC ");
  }
  if ($tabid == '0') {
	$result = mysqli_query($con,"SELECT x.*,y.`pname`,z.`spname`,a.`fullname` FROM `rent_approval` x,`prj_project` y,`prj_subproject` z,`mstr_emp` a,`mstr_rate_rqst_stg_aaprvl` b,`mstr_rate_rqst_type` c WHERE x.`prj_id` = y.`id` AND x.`prj_type`=c.`id` AND x.`req_no_rt_by`=a.`id`  AND x.`sub_prj_id`=z.`id` AND b.`stage_nm`= x.`next_stage` AND b.`apprvl_emp_id`='$sess_id' AND b.`unique_id`=c.`unique_id` AND x.`cncl_flag` = '0' AND x.`rejc_flag` = '0' ORDER BY x.`id` DESC");
  }
  if ($tabid == '10') {
    $result = mysqli_query($con,"SELECT x.*,y.`pname`,z.`spname`,a.`fullname` FROM rent_approval x,prj_project y,prj_subproject z,mstr_emp a WHERE x.`prj_id` = y.`id` AND x.`req_no_rt_by`=a.`id` AND x.`sub_prj_id`=z.`id` ORDER BY x.`id` DESC");
  }
}
$total_results = mysqli_num_rows($result);
if ($total_results == 0) // Set For Record Not Found 
{
    $Error_message = "NO RECORDS FOUND.";
}
$sl = 1;
while ($fetch = mysqli_fetch_object($result)) {
$sqlsubprj=mysqli_query($con,"SELECT `companynm` FROM `prj_creditor` where id='$fetch->owner_id'");
    $fetchsubprj=mysqli_fetch_object($sqlsubprj);
    $date = $fetch->created_on;
    $dt = new DateTime($date);
    $nwdt = $dt->format('Y-m-d');
    $data = array($sl,$nwdt,$fetch->req_no_rt,$fetch->fullname,$fetch->pname,$fetch->spname,$fetch->rent_type,$fetch->purpose,$fetchsubprj->companynm,$fetch->rate,$fetch->mode);
    fputcsv($file, $data);
    $sl++;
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
?>