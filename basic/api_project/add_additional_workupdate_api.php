<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");
 
include_once '../config.php';
 
$data = json_decode(file_get_contents("php://input") );

if(!empty($data->user_id) && !empty($data->auth)){    

    
    $user_id            = $data->user_id;
    $auth               = $data->auth; 
    $unique_id          = time();
    $created_on         = date('Y-m-d h:i:sa');
    $folderPath         = "../project/panel/";
    $remarks            = $data->remarks;
    $dpr_value          = $data->dpr_value;
    $random             = date("Ymdhis");

    $pmids               = $data->pmids;
    $project_names       = $data->project_names;



    $sql1="SELECT * FROM mstr_emp WHERE id ='$user_id' AND auth_key ='$auth'";
    $result1 = mysqli_query($con,$sql1); 
    $count1= mysqli_num_rows($result1);
    if($count1 > 0){ 

        //  `main_sitereports` Table Insert
             $queryd = "INSERT INTO `prj_adj_job_dpr_work` (`report_submit_by`, `dpr_value`, `remarks`, `created_on`, `status`, `unique_id`) VALUES ('$user_id', '$dpr_value',  '$remarks', '$created_on', '0', '$random')";
	        $sqld = mysqli_query($con , $queryd);


        $pmngr = count($pmids);

        for($n=0;$n<$pmngr;$n++){
            $pmid = $pmids[$n]->pmid;
            $query = "INSERT INTO `prj_dpr_pm` (`pmid`, `created_on`, `status`, `unique_id`) VALUES ('$pmid', '$created_on', '1', '$random')";
            $sql = mysqli_query($con , $query);
        }

        if ($sql) {
            $sub = count($project_names);
		    for($j=0;$j<$sub;$j++){
                $project_name = $project_names[$j]->project_name;
                $sp_id = $project_names[$j]->sp_id;
                $total_unit = $project_names[$j]->total_unit;
                $wrkng_unit = $project_names[$j]->wrkng_unit;
                $sub_work = $project_names[$j]->sub_work;
                $vendor_name = $project_names[$j]->vendor_name;
                $jo_no = $project_names[$j]->jo_no;
                $no_of_labour = mysqli_real_escape_string($con, $project_names[$j]->no_of_labour);
                $work_value = mysqli_real_escape_string($con, $project_names[$j]->work_value);
                $work_percent = mysqli_real_escape_string($con, $project_names[$j]->work_percent);
                $habi_work_percent = mysqli_real_escape_string($con, $project_names[$j]->totalwork_percent);
                $work_remark = mysqli_real_escape_string($con, $project_names[$j]->work_remark);
                $activity = $project_names[$j]->activity;

                if($activity == 'Completed'){
                    $cmpl_dt = date('Y-m-d H:i:s');
                    $cmplt_unit = $wrkng_unit;
                }else{
                    $cmpl_dt = '';
                    $cmplt_unit = '0';
                }
                $inssub = mysqli_query($con, "INSERT INTO `prj_adj_job_subwork` (`project_name`, `sub_prj_id`, `total_unit`, `cmplt_unit`, `wrkng_unit`, `sub_work`, `vendor_name`,`jo_no`, `no_of_labour`, `work_value`, `work_percent`, `habi_work_percent`,`activity`, `cmpl_dt`, `work_remark`, `unique_id`, `status`, `created_on`) VALUES ('$project_name', '$sp_id', '$total_unit', '$cmplt_unit', '$wrkng_unit', '$sub_work', '".trim($vendor_name)."','$jo_no', '$no_of_labour', '$work_value', '$work_percent','$habi_work_percent', '$activity', '$cmpl_dt', '$work_remark', '$random', '1', '$created_on') ");
			    $lstid=mysqli_insert_id($con);

                    
                    $file_name3File64    = base64_decode($data->file);
                    $file_name3File      = $folderPath .'sitepic/'. time() . '.png';
                    $file_name3FileName  = time() . '.png';
                    file_put_contents($file_name3File, $file_name3File64);
            
                    $insert = mysqli_query($con,"INSERT INTO `prj_adj_job_sitepic`(`project_name`,`site_name`,`site_pic`, `created_on`,`unique_id`,`status`) VALUES ('$project_name','$sub_work','$file_name3FileName','$created_on','$random','1')");
                            
                //}
                            

            }

        }

        $pm = count($pmids);
		for($l=0;$l<$pm;$l++){
            $pmid = $pmids[$l]->pmid;
			$approveins = mysqli_query($con,"INSERT INTO `prj_dpr_approval` (`unique_id`, `pmid`, `approve`, `created_on`, `status`) VALUES ('$random', '$pmid', '0', '$created_on', '1')");
		}



        $result['status'] = "200";
        $result['message'] = "Credential Matched.";
        $result['query'] = $queryd;

    }else{
        http_response_code(401);
        $result['status'] = "401";
        $result['message'] = "Credential mis Matched.";    
    }
    
    
}else{      
    $result['status'] = "400";
    $result['message'] = "Data is incomplete.";
}

echo json_encode($result);

?>