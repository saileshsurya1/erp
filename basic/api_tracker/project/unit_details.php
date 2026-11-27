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

		$sln1 = mysqli_query($con,"SELECT qty FROM `prj_order_add` WHERE unique_id = '$ftcn->unique_id' AND habitatname ='$habitat'");
		$ftcn1 = mysqli_fetch_object($sln1);
                  

if(mysqli_num_rows($sln1) > 0) 

	{
	   
      //echo "SELECT SUM(y.`qty`) as asqty FROM `prj_vendor_assign` x, `prj_vndr_bms_assign` y WHERE x.`vendor_id` = '$vid' AND x.`unique_id` = y.`unique_id` AND y.`habitat` = '$habitat' AND y.`bms` = '$bms_id' and x.`vendor_jo`='$jo_no'";

	        $sqlqry = "SELECT SUM(y.`qty`) as asqty FROM `prj_vendor_assign` x, `prj_vndr_bms_assign` y WHERE x.`vendor_id` = '$vendor_name' AND x.`unique_id` = y.`unique_id` AND y.`habitat` = '$habitat' AND y.`bms` = '$bms_id' and x.`vendor_jo`='$jo_no' ";
            $qry=mysqli_query($con,$sqlqry);
            $ftch_qry = mysqli_fetch_object($qry);

            $sqlqry2="SELECT SUM(wrkng_unit) as wrkunt FROM `prj_dpr_subwork` WHERE project_name = '$pjd' AND sub_prj_id = '$spjd' AND habitat = '$habitat' AND sub_work = '$bms_id' AND vendor_name = '$vendor_name' AND activity = 'Completed' ";
            $qry1 = mysqli_query($con,$sqlqry2);
            $ftch_qry1 = mysqli_fetch_object($qry1);
            
            $sln = mysqli_query($con,"SELECT x.`unique_id` FROM `prj_order` x, `prj_order_details` y WHERE x.`project_name` = $pjd AND x.`unique_id` = y.`unique_id` AND y.`sp_name` = $spjd ");
    		$ftcn = mysqli_fetch_object($sln);
    
    		$sln1 = mysqli_query($con,"SELECT qty FROM `prj_order_add` WHERE unique_id = '$ftcn->unique_id' AND habitatname = '$habitat'");
    		$ftcn1 = mysqli_fetch_object($sln1);
    		
//     		$selb = "SELECT y.`total`,y.`qty` FROM `prj_joborder_req` x, `prj_joborder_req_dtls` y WHERE x.`proj_id` = $pjd AND x.`vendor` = $vendor_name AND x.`uniqval` = y.`uniqcode` AND y.`sub_proj_id` = $spjd AND y.`bm` = $bms_id AND x.`first_stage_approve` = '1' AND x.`second_stage_approve` = '1'";
// 			$resb = mysqli_query($con,$selb);
// 			$fetc = mysqli_fetch_object($resb);
// 			$wrkval=$fetc->total;
			
			$selb1 = "SELECT SUM(x.`work_value`) as wpvlu,x.work_percent FROM `prj_dpr_subwork` x, `prj_dpr_approval` y  WHERE x.`project_name` = $pjd AND x.`sub_prj_id` = $spjd AND x.`did`='$did' AND x.`bid`='$bid'AND x.`gid`='$gid'AND x.`vid`='$vid'AND x.`habitat`='$habitat'AND x.`sub_work`='$bms_id'AND x.`vendor_name`='$vendor_name' AND x.`jo_no`='$jo_no' AND x.`unique_id` = y.`unique_id` AND y.`approve` = '0'";
			$resb1 = mysqli_query($con,$selb1);
			$fetc1 = mysqli_fetch_object($resb1);
			$wrkval1=$fetc1->wpvlu;
			$wrkval2=$fetc1->work_percent;
			
			//job order value start
			$rest = mysqli_query($con,"SELECT x.old_jono FROM `prj_joborder_req` x, `prj_joborder_req_dtls` y WHERE x.`proj_id` = $pjd AND x.`vendor` = $vendor_name AND x.`uniqval` = y.`uniqcode` AND y.`sub_proj_id` = $spjd AND y.`bm` = $bms_id AND x.`first_stage_approve` = '1' AND x.`second_stage_approve` = '1'");

		    $fetch_oldjo = mysqli_fetch_object($rest);


		    $oldjono = $fetch_oldjo->old_jono;


       if($oldjono!=""){
    
        $selb =mysqli_query($con,"SELECT a.`amount`,y.`gstval` FROM `prj_joborder_req` x, `prj_joborder_req_dtls` y,prj_temp_vendor_assign z,prj_tmp_vndr_all_assign a WHERE x.`proj_id` = $pjd AND x.`vendor` ='$vendor_name' AND x.`uniqval` = y.`uniqcode` AND y.`sub_proj_id` = $spjd AND y.`bm` = $bms_id AND x.`proj_id`=z.`project_id` AND x.`vendor`=z.vendor_id AND y.`sub_proj_id` = z.spj_id AND x.`job_req_no` = z.job_req_no AND z.unique_id = a.unique_id AND a.habitat='$habitat' AND a.bms='$bms_id' AND x.`first_stage_approve` = '1' AND x.`second_stage_approve` = '1'");
    			
    			$fetc = mysqli_fetch_object($selb);
    
    			if(isset($fetc->amount)){
    				$ttl =$fetc->amount;
    				$tqty = $fetc->gstval;
    
    				$rest = ($ttl+$tqty);
    				//echo $rest;
    			}else{
    				//echo "0";
    			}
    
    
           }
    
    	 else{
    			$selb = "SELECT y.`total`,y.`qty` FROM `prj_joborder_req` x, `prj_joborder_req_dtls` y WHERE x.`proj_id` = $pjd AND x.`vendor` = $vendor_name AND x.`uniqval` = y.`uniqcode` AND y.`sub_proj_id` = $spjd AND y.`bm` = $bms_id AND x.`first_stage_approve` = '1' AND x.`second_stage_approve` = '1'";
    
    			$resb = mysqli_query($con,$selb);
    			$fetc = mysqli_fetch_object($resb);
    
    			$qry = mysqli_query($con,"SELECT SUM(y.`qty`) as asqty FROM `prj_vendor_assign` x, `prj_vndr_bms_assign` y WHERE x.`vendor_id` = '$vendor_name' AND x.`unique_id` = y.`unique_id` AND y.`habitat` = '$habitat' AND y.`bms` = '$bms_id' ");
    
               $ftch_qry = mysqli_fetch_object($qry);
                 $qts = $ftch_qry->asqty;
    
    			if(isset($fetc->total)){
    				$ttl = $fetc->total;
    				$tqty = $fetc->qty;
    
    				$rest = ($ttl/$tqty)*$qts;
    				//echo $rest;
    			}else{
    				$rest= "0";
    			}
    		}
			
			//job order value end
		
			
            
            if(isset($ftch_qry->asqty)){
                $allqty = $ftch_qry->asqty;
                $unt_prc = number_format(100/$allqty,2);
            }else{
                $allqty = '0';
                $unt_prc = '0';
            }

            

            $unty = $ftch_qry1->wrkunt;
            $totalunit=$ftcn1->qty;
            $totnounit = (string)$totalunit;

            $mns = $allqty - $unty;
            $mnsp = (string)$mns;

           

	    $result['no_of_unit_left']= $mnsp;
	    $result['total_working_unit']= $totnounit;
	    $result['total_working_value']= $rest;
	    $result['total_working_done']= $wrkval1;
	    $result['total_working_done_prcnt']= $wrkval2;

			array_push($response,$result);

		    $response1['status']='success';

		    $response1['unit_details_list']=$response;

	}else{

		$response1['status'] = 'failed';

		$response1['message'] = 'unit not found';
	}

}else{


       $response1['status'] = 'failed';

	 $response1['message'] = 'unit not found';

	}
					

 echo json_encode($response1);

?>