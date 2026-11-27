<?php
require_once('../../config.php');
$filename = 'Manage_rent.csv';
$file = fopen($filename, 'w');
$column_headers = array("Sl.No.","Rent Code","Rent Rate","Owner","Organisation","Project","Sub Project","Rent Start Date","Rent End Date","Requirement","Purpose","Payment Mode","Machine Type","shape","Created By","Created On");
fputcsv($file, $column_headers);
$tabid = $_GET['id'];
$sid = $_GET['sess_id'];
// CONDITION
if (($_GET['from_date'] != '' || $_GET['to_date'] != '' || $_GET['rntcd'] != '' || $_GET['rntrt'] != '' || $_GET['owner_id'] != '' || $_GET['org'] != '' || $_GET['projectnm'] != '' || $_GET['subproject'] != ''))  // For Search
{
    $from_date = mysqli_real_escape_string($con, $_GET['from_date']);
    $to_date = mysqli_real_escape_string($con, $_GET['to_date']);
    $rntcd = mysqli_real_escape_string($con, $_GET['rntcd']);
    $rntrt = mysqli_real_escape_string($con, $_GET['rntrt']);
    $owner_id = mysqli_real_escape_string($con, $_GET['owner_id']);
    $org = mysqli_real_escape_string($con, $_GET['org']);
    $projectnm = mysqli_real_escape_string($con, $_GET['projectnm']);
    $subproject = mysqli_real_escape_string($con, $_GET['subproject']);

    $whrcon=""; 
    if ($_GET['rntcd']) {
        $rntcd = $_GET['rntcd'];
        $whrcon .=" AND x.rent_code LIKE '%".$rntcd."%' ";
    }
    if ($_GET['rntrt']) {
        $rntrt = $_GET['rntrt'];
        $whrcon .=" AND x.rent_rate LIKE '%".$rntrt."%' ";
    }
    if ($_GET['owner_id']) {
        $owner_id = $_GET['owner_id'];
        $whrcon .=" AND x.owner_id='".$owner_id."' ";
    }
    if ($_GET['org']) {
        $org = $_GET['org'];
        $whrcon .=" AND x.org_id='".$org."' ";
    }
    if ($_GET['projectnm']) {
        $projectnm = $_GET['projectnm'];
        $whrcon .=" AND x.prj_id='".$projectnm."' ";
    }
    if ($_GET['subproject']) {
        $subproject = $_GET['subproject'];
        $whrcon .=" AND x.sp_id='".$subproject."' ";
    }
    if ($_GET['from_date'] && $_GET['to_date']) {
        $date1 = date("Y-m-d", strtotime($_GET['from_date']));
        $date2 = date("Y-m-d", strtotime($_GET['to_date']));
        $whrcon .="  AND DATE(x.`rent_end_dt`) BETWEEN '$date1' AND '$date2' ";
    }
    if ($tabid == '1') { 
		$result = mysqli_query($con,"SELECT x.*,y.`companynm`,z.`organisation`,a.`pname`,b.`spname`,c.`fullname` FROM `rent_entry_details` x,`prj_creditor` y,`prj_organisation` z,`prj_project` a,`prj_subproject` b,`mstr_emp` c WHERE x.`owner_id`=y.`id` AND x.`sp_id`=b.`id` AND x.`org_id`=z.`id` AND x.`prj_id`=a.`id` AND x.`created_by`=c.`id` AND x.`is_renew`='0' AND x.`ent_status`='1' AND (x.`rent_end_dt` > curdate()) ".$whrcon." order by x.`id` desc");
       
    }
    if ($tabid == '0') {
        $result = mysqli_query($con,"SELECT x.*,y.`companynm`,z.`organisation`,a.`pname`,b.`spname`,c.`fullname` FROM `rent_entry_details` x,`prj_creditor` y,`prj_organisation` z,`prj_project` a,`prj_subproject` b,`mstr_emp` c WHERE x.`owner_id`=y.`id` AND x.`sp_id`=b.`id` AND x.`org_id`=z.`id` AND x.`prj_id`=a.`id` AND x.`created_by`=c.`id` ".$whrcon." AND x.`is_renew`='0' AND x.`ent_status`='0' ORDER BY x.`id` desc ");
		
    }
    if ($tabid == '3') {
        $result = mysqli_query($con,"SELECT x.*,y.`companynm`,z.`organisation`,a.`pname`,b.`spname`,c.`fullname` FROM `rent_entry_details` x,`prj_creditor` y,`prj_organisation` z,`prj_project` a,`prj_subproject` b,`mstr_emp` c WHERE x.`owner_id`=y.`id` AND x.`sp_id`=b.`id` AND x.`org_id`=z.`id` AND x.`prj_id`=a.`id` AND x.`created_by`=c.`id` ".$whrcon." AND x.`is_renew`='0' AND x.`ent_status`='3' ORDER BY x.`id` desc ");
        
    }
    if ($tabid == '4') {
        $result = mysqli_query($con,"SELECT x.*,y.`companynm`,z.`organisation`,a.`pname`,b.`spname`,c.`fullname` FROM `rent_entry_details` x,`prj_creditor` y,`prj_organisation` z,`prj_project` a,`prj_subproject` b,`mstr_emp` c WHERE x.`owner_id`=y.`id` AND x.`sp_id`=b.`id` AND x.`org_id`=z.`id` AND x.`prj_id`=a.`id` AND x.`created_by`=c.`id` ".$whrcon." AND x.`is_renew`='0' AND x.`ent_status`='4' ORDER BY x.`id` desc ");
        
    }
    if ($tabid == '6') {
        $result = mysqli_query($con,"SELECT x.*,y.`companynm`,z.`organisation`,a.`pname`,b.`spname`,c.`fullname` FROM `rent_entry_details` x,`prj_creditor` y,`prj_organisation` z,`prj_project` a,`prj_subproject` b,`mstr_emp` c WHERE x.`owner_id`=y.`id` AND x.`sp_id`=b.`id` AND x.`org_id`=z.`id` AND x.`prj_id`=a.`id` AND x.`created_by`=c.`id` ".$whrcon." AND x.`is_renew`='0' AND x.`ent_status`='6' ORDER BY x.`id` desc ");
        
    }
    if ($tabid == '2') {
      $result = mysqli_query($con, "SELECT x.`id`,x.`rent_code`,x.`org_id`,x.`prj_id`,x.`sp_id`,x.`req_no`,x.`rent_rate`,`requirement`,`purpose`,`pay_mode`,`machine_type`,`shape`,x.`owner_id`,x.`rent_start_dt`,x.`rent_end_dt`,x.`created_by`,x.`created_on`,x.`status`,x.`ent_status` FROM `rent_entry_details` x WHERE (x.`rent_end_dt` < curdate() OR x.`rent_end_dt` between curdate() and DATE_ADD(CURDATE(), INTERVAL 60 DAY)) and  x.`created_by`='$sid' ".$whrcon." AND x.`is_renew`='0' order by x.`id` desc ");
    } 
	if ($tabid == '10') {
      $result = mysqli_query($con,"SELECT x.*,y.`companynm`,z.`organisation`,a.`pname`,b.`spname`,c.`fullname` FROM `rent_entry_details` x,`prj_creditor` y,`prj_organisation` z,`prj_project` a,`prj_subproject` b,`mstr_emp` c WHERE x.`owner_id`=y.`id` AND x.`sp_id`=b.`id` AND x.`org_id`=z.`id` AND x.`prj_id`=a.`id` AND x.`created_by`=c.`id` ".$whrcon." AND x.`is_renew`='0' ORDER BY x.`id` desc ");
    }
	

} else // For Normal
{
    if($tabid == '1'){
	$result = mysqli_query($con,"SELECT x.*,y.`companynm`,z.`organisation`,a.`pname`,b.`spname`,c.`fullname` FROM `rent_entry_details` x,`prj_creditor` y,`prj_organisation` z,`prj_project` a,`prj_subproject` b,`mstr_emp` c WHERE x.`owner_id`=y.`id` AND x.`sp_id`=b.`id` AND x.`org_id`=z.`id` AND x.`prj_id`=a.`id` AND x.`created_by`=c.`id` AND x.`is_renew`='0' AND x.`ent_status`='1' AND (x.`rent_end_dt` > curdate()) order by x.`id` desc");
  }
  if($tabid == '0'){
    $result = mysqli_query($con, "SELECT x.*,y.`companynm`,z.`organisation`,a.`pname`,b.`spname`,c.`fullname` FROM `rent_entry_details` x,`prj_creditor` y,`prj_organisation` z,`prj_project` a,`prj_subproject` b,`mstr_emp` c WHERE x.`owner_id`=y.`id` AND x.`sp_id`=b.`id` AND x.`org_id`=z.`id` AND x.`prj_id`=a.`id` AND x.`created_by`=c.`id` AND x.`is_renew`='0' AND x.`ent_status`='0' order by x.`id` DESC ");
  }
  if($tabid == '2'){
    $result = mysqli_query($con, "SELECT `id`,`rent_code`,`org_id`,`prj_id`,`sp_id`,`req_no`,`rent_rate`,`requirement`,`purpose`,`pay_mode`,`machine_type`,`shape`,`owner_id`,`rent_start_dt`,`rent_end_dt`,`created_by`,`created_on`,`status`,`ent_status` FROM `rent_entry_details` WHERE (`rent_end_dt` < curdate() OR `rent_end_dt` between curdate() AND DATE_ADD(CURDATE(), INTERVAL 30 DAY)) AND `created_by`='$sid' AND x.`is_renew`='0' order by `id` DESC ");
  }
  if ($tabid == '10') {
    $result = mysqli_query($con, "SELECT x.*,y.`companynm`,z.`organisation`,a.`pname`,b.`spname`,c.`fullname` FROM `rent_entry_details` x,`prj_creditor` y,`prj_organisation` z,`prj_project` a,`prj_subproject` b,`mstr_emp` c WHERE x.`owner_id`=y.`id` AND x.`sp_id`=b.`id` AND x.`org_id`=z.`id` AND x.`prj_id`=a.`id` AND x.`created_by`=c.`id` AND x.`is_renew`='0' order by x.`id` DESC ");
  }
}
$total_results = mysqli_num_rows($result);
if ($total_results == 0) // Set For Record Not Found 
{
    $Error_message = "NO RECORDS FOUND.";
}
$sl = 1;
while ($fetch = mysqli_fetch_object($result)) {
  if ($tabid == '2') {
      $sqlqwerty=mysqli_query($con,"SELECT companynm from `prj_creditor` where id='$fetch->owner_id'");
      $fetchqwerty=mysqli_fetch_object($sqlqwerty);
      $sqlorg=mysqli_query($con,"SELECT organisation from `prj_organisation` where id='$fetch->org_id'");
      $fetchorg=mysqli_fetch_object($sqlorg);
      $sqlprj=mysqli_query($con,"SELECT pname from `prj_project` where id='$fetch->prj_id'");
      $fetchprj=mysqli_fetch_object($sqlprj);
      $sqlsubprj=mysqli_query($con,"SELECT spname from `prj_subproject` where id='$fetch->sp_id'");
      $fetchsubprj=mysqli_fetch_object($sqlsubprj);
      $sqlemp=mysqli_query($con,"SELECT fullname from `mstr_emp` where id='$fetch->created_by'");
      $fetchemp=mysqli_fetch_object($sqlemp);
      $a = $fetch->rent_code;
      $b = number_format($fetch->rent_rate, 2);
      $c = $fetchqwerty->companynm;
      $d = $fetchorg->organisation;
      $e = $fetchprj->pname;
      $f = $fetchsubprj->spname;
      $g = $fetch->rent_start_dt;
      $h = $fetch->rent_end_dt;
      $i = $fetch->requirement;
      $j = $fetch->purpose;
      $k = $fetch->pay_mode;
      $l = $fetch->machine_type;
      $m = $fetch->shape;
      $n = $fetchemp->fullname;
      $o = $fetch->created_on;
    }else{
      $a = $fetch->rent_code;
      $b = number_format($fetch->rent_rate, 2);
      $c = $fetch->companynm;
      $d = $fetch->organisation;
      $e = $fetch->pname;
      $f = $fetch->spname;
      $g = $fetch->rent_start_dt;
      $h = $fetch->rent_end_dt;
      $i = $fetch->requirement;
      $j = $fetch->purpose;
      $k = $fetch->pay_mode;
      $l = $fetch->machine_type;
      $m = $fetch->shape;
      $n = $fetch->fullname;
      $o = $fetch->created_on;
    }
    $data = array($sl,$a,$b,$c,$d,$e,$f,$g,$h,$i,$j,$k,$l,$m,$n,$o);
    fputcsv($file, $data);
    $sl++;
}
// function getSubtypeName($con, $subtypeid)
// {

//     $sql = "Select * from `fin_grouping_subtype`  WHERE `status`='1' and  `id`=" . $subtypeid;
//     $res = mysqli_query($con, $sql);
//     $row = mysqli_fetch_object($res);
//     return $row->subtypenm;
// }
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