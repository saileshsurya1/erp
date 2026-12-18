<?php
require_once('../../config.php');
$filename = 'Manage_rent_aprvl.csv';
$file = fopen($filename, 'w');
$column_headers = array("Sl.No.","Dt","Req No","Req By","Project","Sub Project","Type","Purpose","Owner","Rent Rate","Mode");
fputcsv($file, $column_headers);
$tabid = $_GET['id'];
$sess_id = $_GET['sess_id'];
// CONDITION
  if ($tabid == '1') {
    $result = mysqli_query($con,"SELECT x.*,y.`pname`,z.`spname`,a.`fullname` FROM rent_approval x,prj_project y,prj_subproject z,mstr_emp a WHERE x.`prj_id` = y.`id` AND x.`req_no_rt_by`=a.`id` AND x.`sub_prj_id`=z.`id` AND x.`no_of_stgs`=x.`current_no_of_stages` ORDER BY x.`id` DESC");
  }
  if ($tabid == '2') {
    $result = mysqli_query($con,"SELECT x.*,y.pname,z.spname,a.fullname FROM rent_approval x,prj_project y,prj_subproject z,mstr_emp a WHERE x.prj_id = y.id AND x.req_no_rt_by=a.id  AND x.sub_prj_id=z.id AND x.`cncl_flag`= '1' AND x.`cncl_by_id` = '$sess_id' ORDER BY x.id DESC ");
  }
  if ($tabid == '3') {
    $result = mysqli_query($con,"SELECT x.*,y.pname,z.spname,a.fullname FROM rent_approval x,prj_project y,prj_subproject z,mstr_emp a WHERE x.prj_id = y.id AND x.req_no_rt_by=a.id  AND x.sub_prj_id=z.id AND x.`rejc_flag` = '1' AND x.`rejc_by_id` = '$sess_id' ORDER BY x.id DESC ");
  }
  if ($tabid == '0') {
	$result = mysqli_query($con,"SELECT x.*,y.`pname`,z.`spname`,a.`fullname` FROM `rent_approval` x,`prj_project` y,`prj_subproject` z,`mstr_emp` a,`mstr_rate_rqst_stg_aaprvl` b,`mstr_rate_rqst_type` c WHERE x.`prj_id` = y.`id` AND x.`prj_type`=c.`id` AND x.`req_no_rt_by`=a.`id`  AND x.`sub_prj_id`=z.`id` AND b.`stage_nm`= x.`next_stage` AND b.`apprvl_emp_id`='$sess_id' AND b.`unique_id`=c.`unique_id` AND x.`cncl_flag` = '0' AND x.`rejc_flag` = '0' ORDER BY x.`id` DESC");
  }
  if ($tabid == '10') {
    $result = mysqli_query($con,"SELECT x.*,y.`pname`,z.`spname`,a.`fullname` FROM rent_approval x,prj_project y,prj_subproject z,mstr_emp a WHERE x.`prj_id` = y.`id` AND x.`req_no_rt_by`=a.`id` AND x.`sub_prj_id`=z.`id` ORDER BY x.`id` DESC");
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