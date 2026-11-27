<?php
function Get_menu_id($con,$menuurl){//get menu id from url
  $getmenuid = mysqli_query($con, "SELECT * FROM `master_menu` WHERE menu_link LIKE '".$menuurl."'");
  $getmenid = mysqli_fetch_object($getmenuid);
  $menuid = $getmenid->id;
  return $menuid;
}
function Get_inputter_download($con,$sessionid,$session_menu){
	$sql1=mysqli_query($con,"SELECT x.* ,y.label as label,y.category as emp_cat,z.emp_id as hr_emp_id FROM module_inputter_matrix x,module_inputter_matrix_details y,module_inputter_employee_details z WHERE y.parent_id=x.id AND z.main_parent_id=x.id AND y.id=z.parent_id AND x.status='1' AND x.menu_id='$session_menu' AND y.label='Download' AND z.emp_id='$sessionid'");
	$fetch_num=mysqli_num_rows($sql1);
	if($fetch_num>0){
		$fetch_row=mysqli_fetch_object($sql1);
		$inputter_id=$fetch_row->id;
		return array($inputter_id,$fetch_num);
	}else{
		return array(0,0);
	}
	
}

function Gettotal_stage($con,$menuid){
  $approval_sqry = mysqli_query($con, "SELECT * FROM module_approval_matrix WHERE menu_id = '" . $menuid . "'");
  $getapproval = mysqli_fetch_object($approval_sqry);
  $parent_id = $getapproval->id;

  $getparentid = mysqli_query($con, "SELECT * FROM module_approval_employee_details WHERE main_parent_id = '$parent_id'");
  $fetchparentid = mysqli_fetch_object($getparentid);
  //echo "SELECT * FROM module_approval_matrix_details WHERE id = '" . $fetchparentid->parent_id . "'";
  $approval_sqrydtls = mysqli_query($con, "SELECT * FROM module_approval_matrix_details WHERE parent_id = '" .$parent_id . "'");
  $getapprovaldtls = mysqli_num_rows($approval_sqrydtls);

  return $getapprovaldtls;
}

function checkholdlist($con,$f_id,$appr_menu_id){
	$todaysDate=date('Y-m-d');
	$sq1="SELECT * FROM master_hold_details WHERE table_id='$f_id' AND menuid='$appr_menu_id' AND status='0' AND release_date>'$todaysDate'";
  $hold_sql=mysqli_query($con,$sq1);
  $hold_fetch_num=mysqli_num_rows($hold_sql);
  if($hold_fetch_num>0){
  	return 1;
  }else{
  	
  	return 2;
  }
  
}

?>