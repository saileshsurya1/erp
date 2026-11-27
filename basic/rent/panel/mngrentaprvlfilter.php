<?php
require_once('../../auth.php');
include("../../config.php");
$output = '';
if ($_POST['from_date'] != '' || $_POST['to_date'] != '' || $_POST['rntcd'] != '' || $_POST['req_no_rt_by'] != '' || $_POST['projectnm'] != '' || $_POST['subproject'] != '' || $_POST['rent_type'] != '' || $_POST['purpose'] != '' || $_POST['owner_id'] != '' || $_POST['rntrt'] != '' || $_POST['mode'] != '') {
  $sess_id = $_POST['sess_id'];
  $rntcd = $_POST['rntcd'];
  $req_no_rt_by = $_POST['req_no_rt_by'];
  $projectnm = $_POST['projectnm'];
  $subproject = $_POST['subproject'];
  $rent_type = $_POST['rent_type'];
  $purpose = $_POST['purpose'];
  $owner_id = $_POST['owner_id'];
  $rntrt = $_POST['rntrt'];
  $mode = $_POST['mode'];
  $from_date = $_POST['from_date'];
  $to_date = $_POST['to_date'];
  $currentstatus = $_POST['currentstatus'];
  $whrcon=""; 
  if ($_POST['rntcd']) {
  $rntcd = $_POST['rntcd'];
  $whrcon .=" AND x.req_no_rt='".$rntcd."' ";
  }
  if ($_POST['req_no_rt_by']) {
  $req_no_rt_by = $_POST['req_no_rt_by'];
  $whrcon .=" AND x.req_no_rt_by='".$req_no_rt_by."' ";
  }
  if ($_POST['projectnm']) {
    $projectnm = $_POST['projectnm'];
    $whrcon .=" AND x.prj_id='".$projectnm."' ";
  }
  if ($_POST['subproject']) {
    $subproject = $_POST['subproject'];
    $whrcon .=" AND x.sub_prj_id='".$subproject."' ";
  }
  if ($_POST['rent_type']) {
    $rent_type = $_POST['rent_type'];
    $whrcon .=" AND x.rent_type='".$rent_type."' ";
  }
  if ($_POST['purpose']) {
    $purpose = $_POST['purpose'];
    $whrcon .=" AND x.purpose='".$purpose."' ";
  }
  if ($_POST['owner_id']) {
    $owner_id = $_POST['owner_id'];
    $whrcon .=" AND x.owner_id='".$owner_id."' ";
  }
  if ($_POST['rntrt']) {
    $rntrt = $_POST['rntrt'];
    $whrcon .=" AND x.rate LIKE '%".$rntrt."%' ";
  }
  if ($_POST['mode']) {
    $mode = $_POST['mode'];
    $whrcon .=" AND x.mode LIKE '%".$mode."%' ";
  }
  if ($_POST['from_date'] && $_POST['to_date']) {
    $date1 = date("Y-m-d", strtotime($_POST['from_date']));
    $date2 = date("Y-m-d", strtotime($_POST['to_date']));
    $whrcon .="  AND DATE(x.`created_on`) BETWEEN '$date1' AND '$date2' ";
  }

  if ($currentstatus == '1') {
    $result = mysqli_query($con,"SELECT x.*,y.pname,z.spname,a.fullname FROM rent_approval x,prj_project y,prj_subproject z,mstr_emp a WHERE x.prj_id = y.id AND x.req_no_rt_by=a.id  AND x.sub_prj_id=z.id AND x.`no_of_stgs`=x.`current_no_of_stages` ".$whrcon." ORDER BY x.id DESC");
  }
  if ($currentstatus == '2') {
    $result = mysqli_query($con,"SELECT x.*,y.pname,z.spname,a.fullname FROM rent_approval x,prj_project y,prj_subproject z,mstr_emp a WHERE x.prj_id = y.id AND x.req_no_rt_by=a.id  AND x.sub_prj_id=z.id AND x.`cncl_flag` = '1' AND x.`cncl_by_id` = '$sess_id' AND x.`rejc_flag` = '0' ".$whrcon." ORDER BY x.id DESC ");
  }
  if ($currentstatus == '3') {
    $result = mysqli_query($con,"SELECT x.*,y.pname,z.spname,a.fullname FROM rent_approval x,prj_project y,prj_subproject z,mstr_emp a WHERE x.prj_id = y.id AND x.req_no_rt_by=a.id  AND x.sub_prj_id=z.id AND x.`rejc_flag` = '1' AND x.`rejc_by_id` = '$sess_id' ".$whrcon." ORDER BY x.id DESC ");
  }
  if ($currentstatus == '0') {
	$result = mysqli_query($con,"SELECT x.*,y.`pname`,z.`spname`,a.`fullname` FROM `rent_approval` x,`prj_project` y,`prj_subproject` z,`mstr_emp` a,`mstr_rate_rqst_stg_aaprvl` b,`mstr_rate_rqst_type` c WHERE x.`prj_id` = y.`id` AND x.`prj_type`=c.`id` AND x.`req_no_rt_by`=a.`id`  AND x.`sub_prj_id`=z.`id` AND b.`stage_nm`= x.`next_stage` AND b.`apprvl_emp_id`='$sess_id' AND b.`unique_id`=c.`unique_id` AND x.`cncl_flag` = '0' AND x.`rejc_flag` = '0' ".$whrcon." ORDER BY x.`id` DESC");
  }
  if ($currentstatus == '10') {
    $result = mysqli_query($con,"SELECT x.*,y.`pname`,z.`spname`,a.`fullname` FROM rent_approval x,prj_project y,prj_subproject z,mstr_emp a WHERE x.`prj_id` = y.`id` AND x.`req_no_rt_by`=a.`id` AND x.`sub_prj_id`=z.`id` ".$whrcon." ORDER BY x.`id` DESC");
  }
  
  
  $total_results = mysqli_num_rows($result);
  if ($total_results) {
  $i = 1;
  $output .= '<table class="table table-striped table-bordered" id="data_Tbl"><thead><th class="sn sorting">Sl. No.</th><th class="text-center rentcd sorting">Dt.</th><th class="text-center rentrate sorting">Req No.</th><th class="text-center owner sorting">Req By</th><th class="text-center orgnstn sorting">Project</th><th class="text-center project sorting">Sub Project</th><th class="text-center subproject sorting">Type</th><th class="text-center rntstdt sorting">Purpose</th><th class="text-center rntstdt sorting">Owner</th><th class="text-center rntenddt sorting">Rent Rate</th><th class="text-center crtdby sorting">Mode</th><th class="text-center crtdon sorting">Status</th><th>Operation</th></thead><tbody>';
  while ($fetch = mysqli_fetch_object($result)) {
   $sqlsubprj=mysqli_query($con,"SELECT `companynm` FROM `prj_creditor` where id='$fetch->owner_id'");
    $fetchsubprj=mysqli_fetch_object($sqlsubprj);
    $date = $fetch->created_on;
    $dt = new DateTime($date);
    $nwdt = $dt->format('Y-m-d');

    $rate = "Rs ".number_format($fetch->rate, 2);

    if($fetch->cncl_flag == 1) {
    $status = "Cancelled"; 
    } else {
    $status = $fetch->current_stage; 
    }
	if($fetch->cncl_flag == 1) {
	  $with = '<span style="color:red">Cancelled By </b>'; 
	  $cempdetails = mysqli_query($con, "SELECT `fullname` FROM `mstr_emp` WHERE `id`='".$fetch->cncl_by_id."'");
	  $cempfuldeta = mysqli_fetch_object($cempdetails);
	  $sts = $cempfuldeta->fullname;
	}
	else if($fetch->rejc_flag == 1) {
	  $with = '<span style="color:red">Rejected By </b>'; 
	  $cempdetails = mysqli_query($con, "SELECT `fullname` FROM `mstr_emp` WHERE `id`='".$fetch->rejc_by_id."'");
	  $cempfuldeta = mysqli_fetch_object($cempdetails);
	  $sts = $cempfuldeta->fullname;
	} else {
	  if ($fetch->current_stage=="Stage 2") {
		$with = '<span style="color:green"><b>Approved</b></span';
	  }else{
	  $r_uniquedetails = mysqli_query($con,"SELECT `unique_id` FROM `mstr_rate_rqst_type` WHERE `prj_type` = 'RENT'");
	  $unique_id = mysqli_fetch_object($r_uniquedetails);

	  $splrsql = mysqli_query($con, "SELECT x.*, y.fullname FROM `mstr_rate_rqst_stg_aaprvl` x, `mstr_emp` y WHERE x.`apprvl_emp_id`=y.`id` AND x.`unique_id`='".$unique_id->unique_id."' AND x.`stage_nm`='$fetch->next_stage' ORDER BY x.`id` ASC");
	  $empdeta = mysqli_fetch_object($splrsql);

	  $empdetails = mysqli_query($con, "SELECT `fullname` FROM `mstr_emp` WHERE `id`='".$empdeta->apprvl_emp_id."'");
	  $empfuldeta = mysqli_fetch_object($empdetails);
	  
		 $with = '<span style="color:blue">Pending with </b>'; 
			$sts = $empfuldeta->fullname;
	  }
	} 
	if($fetch->rejc_flag == 1 && $fetch->req_no_rt_by == $_SESSION['ERP_SESS_ID']|| $fetch->cncl_flag == 0 && $fetch->apprval_flag == 0 && $fetch->current_no_of_stages == 0 && $fetch->req_no_rt_by == $_SESSION['ERP_SESS_ID']) {
		$operation1 = "<a href='add_rent_apprvl.php?id=$fetch->id' class='btn btn-warning btn-xs text-decoration-none'><b>Edit</b></a>&nbsp;";
	} else{
		$operation1 = "";
	}		

    $operation = "<a href='vw_rent_aprvl.php?id=$fetch->id' class='btn btn-primary btn-xs text-decoration-none'><b>View</b></a>&nbsp;";
	if($fetch->rejc_flag == 1 && $fetch->req_no_rt_by == $_SESSION['ERP_SESS_ID']|| $fetch->cncl_flag == 0 && $fetch->apprval_flag == 0 && $fetch->current_no_of_stages == 0 && $fetch->req_no_rt_by == $_SESSION['ERP_SESS_ID']) {
		
		
	}
    if ($fetch->status == 1) {
      $operation2 = "<a href='javascript:void(0)' class='btn btn-warning btn-xs text-decoration-none' onclick='updateStatusActive($fetch->id,$fetch->status)' ><b>Inctive</b></a>&nbsp;";
    }else{
      $operation2 = "<a href='javascript:void(0)' class='btn btn-success btn-xs text-decoration-none' onclick='updateStatusActive($fetch->id,$fetch->status)' ><b>Active</b></a>&nbsp;";
    }

      $output .= '<tr><td>' . $i . '</td><td>' . $nwdt . '</td><td>' . $fetch->req_no_rt . '</td><td>' . $fetch->fullname . '</td><td>' . $fetch->pname . '</td><td>' . $fetch->spname . '</td><td>' . $fetch->rent_type . '</td><td>' . $fetch->purpose . '</td><td>' . $fetchsubprj->companynm . '</td><td>' . $rate . '</td><td>' . $fetch->mode . '</td><td>' . $with . ''. $sts . '</td>
      <td>'. $operation . ''. $operation1 . ''. $operation2 . '</td>';
      $output .= '</td></tr>';
      $i++;
    }
  $output .= '</tbody></table>';
} else {
  $output .= '<table class="table table-striped table-bordered" id="data_Tbl"><thead><th class="sn sorting">Sl. No.</th><th class="text-center rentcd sorting">Dt.</th><th class="text-center rentrate sorting">Req No.</th><th class="text-center owner sorting">Req By</th><th class="text-center orgnstn sorting">Project</th><th class="text-center project sorting">Sub Project</th><th class="text-center subproject sorting">Type</th><th class="text-center rntstdt sorting">Purpose</th><th class="text-center rntstdt sorting">Owner</th><th class="text-center rntenddt sorting">Rent Rate</th><th class="text-center crtdby sorting">Mode</th><th class="text-center crtdon sorting">Status</th><th>Operation</th></thead><tbody>';
}
  echo $output;
} else {
  echo 5;
}
