<?php require_once('../../config.php');

require_once('../checkauth.php');   //Auth key check exist or not

$response=array();

$response1=array();
$result   =array();

 ?>

<?php 

if(isset($_POST['project_id']) && isset($_POST['subproject_id']) && isset($_POST['district_id']) && isset($_POST['block_id']) && isset($_POST['gp_id']) && isset($_POST['village_id']) && isset($_POST['habitat']) && isset($_POST['subbms'])&& isset($_POST['vendor_name']) && isset($_POST['jo_no'])){

     $pjd          = $_POST['project_id'];
     $spjd         = $_POST['subproject_id'];
     $bms_id       = $_POST['subbms'];
     $vendor_name  = $_POST['vendor_name'];
     $jo_no        = $_POST['jo_no'];
     $did          = $_POST['district_id'];
     $bid          = $_POST['block_id'];
     $gid          = $_POST['gp_id'];
     $vid          = $_POST['village_id'];
     $habitat      = $_POST['habitat'];

   
 $sln = mysqli_query($con,"SELECT x.`unique_id` FROM `prj_order` x, `prj_order_details` y WHERE x.`project_name` = $pjd AND x.`unique_id` = y.`unique_id` AND y.`sp_name` = $spjd ");
		$ftcn = mysqli_fetch_object($sln);

		//$slnqry = "SELECT qty FROM `prj_order_add` WHERE unique_id = '$ftcn->unique_id' AND habitatname ='$habitat'";
		$slnqry = "SELECT x.`work_percent` FROM `prj_dpr_subwork` x, `prj_dpr_approval` y  WHERE x.`project_name` = $pjd AND x.`sub_prj_id` = $spjd AND x.`did`='$did' AND x.`bid`='$bid'AND x.`gid`='$gid'AND x.`vid`='$vid'AND x.`habitat`='$habitat'AND x.`sub_work`='$bms_id'AND x.`vendor_name`='$vendor_name' AND x.`jo_no`='$jo_no' AND x.`unique_id` = y.`unique_id` AND y.`approve` = '0'";
		$sln1 = mysqli_query($con,$slnqry);
		$ftcn1 = mysqli_fetch_object($sln1);
        //echo mysqli_num_rows($sln1);        

if(mysqli_num_rows($sln1) > 0) 

	{
	   
      
			
			//alert message
			
			$sqllb = mysqli_query($con,"SELECT x.* FROM `prj_dpr_subwork` x, `prj_dpr_approval` y  WHERE x.`project_name` = $pjd AND x.`sub_prj_id` = $spjd AND x.`did`='$did' AND x.`bid`='$bid' AND x.`gid`='$gid'AND x.`vid`='$vid'AND x.`habitat`='$habitat'AND x.`sub_work`='$bms_id'AND x.`vendor_name`='$vendor_name' AND x.`jo_no`='$jo_no' AND x.`unique_id` = y.`unique_id` AND y.`approve` = '0'");
            
            $num=mysqli_num_rows($sqllb);
            if($num>0)
            {
            $fetc_wp = mysqli_fetch_object($sqllb);
  
            			$msg="Already Daily work update exist in this job order.Before work update ensure that prevoius work update is Approved or not!";
            
             } else{ 
                        $msg="!! Your prveous work update not approved yet,you can not update new one !!";
             }
			
			//alert message end
			$selb1 = "SELECT SUM(x.`work_value`) as wpvlu,SUM(x.`work_percent`) as work_percent FROM `prj_dpr_subwork` x, `prj_dpr_approval` y  WHERE x.`project_name` = $pjd AND x.`sub_prj_id` = $spjd AND x.`did`='$did' AND x.`bid`='$bid'AND x.`gid`='$gid'AND x.`vid`='$vid'AND x.`habitat`='$habitat'AND x.`sub_work`='$bms_id'AND x.`vendor_name`='$vendor_name' AND x.`jo_no`='$jo_no' AND x.`unique_id` = y.`unique_id` AND y.`approve` = '0'";
			$resb1 = mysqli_query($con,$selb1);
			$fetc1 = mysqli_fetch_object($resb1);
			$wrkval1=$fetc1->wpvlu;
			$wrkval2=$fetc1->work_percent;

	    $result['alert_msg']= $msg;
        $result['total_working_done']= $wrkval1;
	    $result['total_working_done_prcnt']= $wrkval2;

			array_push($response,$result);

		    $response1['status']='success';

		    $response1['unit_details_list']=$response;

	}else{

		$response1['status'] = 'failed';

		$response1['message'] = 'not found';
	}

}else{


       $response1['status'] = 'failed';

	 $response1['message'] = 'not found';

	}
					

 echo json_encode($response1);

?>