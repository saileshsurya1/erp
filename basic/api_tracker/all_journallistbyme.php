<?php require_once('../config.php');
require_once('checkauth.php');   //Auth key check exist or not
$response=array();
$response1=array();
 ?>
 <?php 
	 $enteredid = $_POST['user_id'];
	//Authntetic user or not
	$sql = "SELECT * FROM `exp_journal_entry` WHERE `status`='1'  and `entered_by`='$enteredid' ORDER BY `id` desc";
    $res = mysqli_query($con, $sql);
	if(mysqli_num_rows($res) > 0) 
	{	
		while($row = mysqli_fetch_array($res))
		{
			$empname=mysqli_query($con,"select fullname from `mstr_emp` where id = ".$row['entered_by']." and status='1'");
            $fetchempname=mysqli_fetch_array($empname);
			$qry=mysqli_query($con,"select fullname from `mstr_emp` where id = ".$row['employee_name']);
            $res1=mysqli_fetch_object($qry);
            if(mysqli_num_rows($qry) > 0){
            $prj_co=$res1->fullname;
            }else{
            $qry = mysqli_query($con,"SELECT `emp_name` FROM `hr_employee_service_register` WHERE id = ".$row['employee_name']);
            $res1 = mysqli_fetch_object($qry);
            $prj_co = $res1->emp_name;
            }
			if($row['apprvl_stg']=='1'){
                $status = 'Pending (Project Coordinator)'; 
				$labelcolor = '1';
            }else if($row['apprvl_stg']=='2' && $row['finl_aprvl']=='0'){
                $status = 'Pending (Department Head)';
				$labelcolor = '1';
            }else if($row['apprvl_stg']=='3' && $row['finl_aprvl']=='0'){
                $status = 'Pending (Commercial Employee)';
				$labelcolor = '1';
            }else if($row['apprvl_stg']=='4' && $row['finl_aprvl']=='0'){
               $status = 'Pending (Commercial Head)';
			   $labelcolor = '1';
            }else if($row['apprvl_stg']=='5' && $row['finl_aprvl']=='0'){
                $status = 'Pending (Financial Employee)';
				$labelcolor = '1';
            }else if($row['apprvl_stg']=='6' && $row['finl_aprvl']=='0'){
                $status = 'Pending (Financial Head)';
				$labelcolor = '1';
            }else if($row['finl_aprvl']=='1'){
                $status = 'Approved';
				$labelcolor = '2';
            }else if($row['finl_aprvl']=='2'){
                $status = 'Cancelled';
				$labelcolor = '3';
            }
			$crtd=$row['created_on'];
            if($row['apprvl_stg']=='1' || ($row['apprvl_stg']=='2' && $prj_co==0)){ $editable =1; } else { $editable =0; }
		$journal_list = array("ID" => $row['id'],"RefNo" => $row['ref_no'], "ExpenseDate" =>$row['dt'], "SheetNo" => $row['shtno'], "ExpenseFor" =>$prj_co, "TotalAmount" => $row['total_amount'], "EditExpense" => $editable, "Status" =>$status, "CreatedBy" =>$fetchempname['fullname'], "CreatedOn" =>date('Y-m-d',strtotime($crtd)), "StatusColor" => $labelcolor);
		array_push($response,$journal_list);
	    }
	    $response1['status']='success';
	    $response1['journal_list']=$response;
	}
	else{
		$response1['status'] = 'failed';
		$response1['message'] = 'Record not found';
 }
  echo json_encode($response1);
?>