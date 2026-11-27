<?php
function Set_status_approval_details($con,$status_table,$appr_dtl_table,$approve_culumn,$updt_status,$set_string,$condition_string,$details_string,$sessionid){
	$entry_date=date('Y-m-d');
	if($status_table!="" && $approve_culumn!=""){
	$querydt = "UPDATE `$status_table` SET `$approve_culumn`='$updt_status', $set_string WHERE $condition_string";
  	$sqldt = mysqli_query($con, $querydt);
	}
	if($sqldt){
		$sql="INSERT INTO $appr_dtl_table $details_string";
		$qry=mysqli_query($con,$sql);

		if($qry){
			return 1;
		}else{
			return 2;
		}
	}else{
		return 2;
	}
	
}

function Set_status_hold_details($con,$status_table,$hold_table,$approve_culumn,$appr_dtl_table,$updt_status,$set_string,$condition_string,$details_string,$history_string,$sessionid){
	$entry_date=date('Y-m-d');
	if($status_table!="" && $approve_culumn!=""){
	$querydt = "UPDATE `$status_table` SET `$approve_culumn`='$updt_status', $set_string WHERE $condition_string";
  	$sqldt = mysqli_query($con, $querydt);
	}

    if($sqldt){

	$sql="INSERT INTO $hold_table $details_string";
	$qry=mysqli_query($con,$sql);
	$sql1="INSERT INTO $appr_dtl_table $history_string";
	$qry1=mysqli_query($con,$sql1);

		if($qry){
			return 1;
		}else{
			return 2;
		}
	}else{
		return 2;
	}
}

function Set_status_release_details($con,$f_id,$status_table,$hold_table,$approve_culumn,$appr_dtl_table,$updt_status,$set_string,$condition_string,$history_string,$sessionid){

	$da_sql=mysqli_query($con,"SELECT * FROM $status_table WHERE $condition_string");
	$da_fetch_row=mysqli_fetch_object($da_sql);
	$stage_no=$da_fetch_row->stage_no;
	$entry_date=date('Y-m-d');

	if($stage_no==0){
	$querydt = "UPDATE `$status_table` SET `$approve_culumn`='0',$set_string WHERE $condition_string";
	}else{
	$querydt = "UPDATE `$status_table` SET `$approve_culumn`='2',$set_string WHERE $condition_string";	
	}
  	$sqldt = mysqli_query($con, $querydt);

  	$querydt1 = "UPDATE `$hold_table` SET `status`='1' WHERE table_id = " . $f_id . "";
  	$sqldt1 = mysqli_query($con, $querydt1);

  	$sql1="INSERT INTO $appr_dtl_table $history_string";
	$qry1=mysqli_query($con,$sql1);

	if($sqldt1){
		return 1;
	}else{
		return 2;
	}
	
}

function Set_status_intimation_details($con,$f_id,$status_table,$intimation_table,$sessionid,$menuid,$msg){

	$da_sql=mysqli_query($con,"SELECT * FROM $status_table WHERE id = " . $f_id . "");
	$da_fetch_row=mysqli_fetch_object($da_sql);
	$stage_no=$da_fetch_row->stage_no;
	$entry_date=date('Y-m-d');
	
  	$sql="INSERT INTO $intimation_table (status_table,table_id,intimation_by,message,menuid,intimation_date)VALUES('$status_table','$f_id','$sessionid','$msg','$menuid','$entry_date')";
	$qry=mysqli_query($con,$sql);

	if($qry){
		return 1;
	}else{
		return 2;
	}
	
}

function Set_status_query_details($con,$f_id,$status_table,$query_table,$sessionid,$menuid,$msg,$query_to,$query_id){

	$da_sql=mysqli_query($con,"SELECT * FROM $status_table WHERE id = " . $f_id . "");
	$da_fetch_row=mysqli_fetch_object($da_sql);
	$stage_no=$da_fetch_row->stage_no;
	$entry_date=date('Y-m-d');
	$request_by=$da_fetch_row->request_by;

	if($query_id==""){
  	//$sql="INSERT INTO $query_table (status_table,table_id,query_to,query_by,menuid,query_date)VALUES('$status_table','$f_id','$query_to_id','$sessionid','$menuid','$entry_date')";
	$sql="INSERT INTO $query_table (status_table,table_id,query_by,menuid,query_date)VALUES('$status_table','$f_id','$sessionid','$menuid','$entry_date')";
	$qry=mysqli_query($con,$sql);
	$insrt_id=$con->insert_id;

	$cnt_query_to=count($query_to);
	//print_r($query_to);
	for($i=0;$i<$cnt_query_to;$i++){

		$query_to_id=$query_to[$i];

		
		
		$sql1="INSERT INTO master_query_conversation (query_id,query_to,query_by,message,entry_date,status)VALUES('$insrt_id','$query_to_id','$sessionid','$msg','$entry_date','1')";
		
		$qry1=mysqli_query($con,$sql1);

		}
	}else{
		$cnt_query_to=count($query_to);
		$update_sql=mysqli_query($con,"UPDATE master_query_conversation SET status='0' WHERE query_id='$query_id'");
		for($i=0;$i<$cnt_query_to;$i++){

		$query_to_id=$query_to[$i];
		if($request_by==$sessionid){
		$sql1="INSERT INTO master_query_conversation (query_id,query_to,query_by,message,entry_date,status)VALUES('$query_id','$query_to_id','$sessionid','$msg','$entry_date','1')";
		
		$qry1=mysqli_query($con,$sql1);

		}else{
		$sql1="INSERT INTO master_query_conversation (query_id,query_to,query_by,message,entry_date)VALUES('$query_id','$query_to_id','$sessionid','$msg','$entry_date')";
		
		$qry1=mysqli_query($con,$sql1);
		}
	}
	}
	return 1;
	
	
}

function Set_status_audit_details($con,$f_id,$status_table,$audit_table,$sessionid,$menuid,$msg,$audit_to,$audit_id){

	$da_sql=mysqli_query($con,"SELECT * FROM $status_table WHERE id = " . $f_id . "");
	$da_fetch_row=mysqli_fetch_object($da_sql);
	$stage_no=$da_fetch_row->stage_no;
	$entry_date=date('Y-m-d');
	$request_by=$da_fetch_row->request_by;

	
	

	if($audit_id==""){

	$cnt_audit_to=count($audit_to);
	//print_r($audit_to);
	for($i=0;$i<$cnt_audit_to;$i++){

		$query_to_id=$audit_to[$i];

		$sql="INSERT INTO $audit_table (status_table,table_id,audit_to,audit_by,menuid,audit_date)VALUES('$status_table','$f_id','$query_to_id','$sessionid','$menuid','$entry_date')";
		$qry=mysqli_query($con,$sql);
		$insrt_id=$con->insert_id;
		
		$sql1="INSERT INTO master_audit_conversation (audit_id,audit_to,audit_by,message_type,message,entry_date,status)VALUES('$insrt_id','$query_to_id','$sessionid','1','$msg','$entry_date','1')";
		
		$qry1=mysqli_query($con,$sql1);

		}
	}else{
		$cnt_audit_to=count($audit_to);
		$audit_sql=mysqli_query($con,"SELECT * FROM $audit_table WHERE id = " . $audit_id . "");
		$audit_fetch_row=mysqli_fetch_object($audit_sql);
		$audit_to_reply=$audit_fetch_row->audit_by;

		//echo "UPDATE master_audit_details SET status='1' WHERE id='$audit_id'";
		if($sessionid!=$audit_to_reply){
		$update_sql=mysqli_query($con,"UPDATE master_audit_details SET status='1' WHERE id='$audit_id'");
		}else{
		$update_sql=mysqli_query($con,"UPDATE master_audit_details SET status='0' WHERE id='$audit_id'");
		}

		$update_sql=mysqli_query($con,"UPDATE master_audit_conversation SET status='0' WHERE audit_id='$audit_id'");
		for($i=0;$i<$cnt_audit_to;$i++){

			$audit_to_id=$audit_to[$i];
			
			$sql1="INSERT INTO master_audit_conversation (audit_id,audit_to,audit_by,message_type,message,entry_date,status)VALUES('$audit_id','$audit_to_id','$sessionid','2','$msg','$entry_date','1')";
			
			$qry1=mysqli_query($con,$sql1);
			

			
		}
	}
	return 1;
	
	
}


?>