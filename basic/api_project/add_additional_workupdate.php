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
    $choose_mats         = $data->choose_mats;
    $site_issues         = $data->site_issues;
    $local_lbr          = $data->local_lbr;

    $sid                = $data->sid;
    $did                = $data->did;
    $bid                = $data->bid;
    $gpid               = $data->gpid;
    $vid                = $data->vid;
    $hid                = $data->hid;
    $image              = $data->image;

    


    $sql1="SELECT * FROM mstr_emp WHERE id ='$user_id' AND auth_key ='$auth'";
    $result1 = mysqli_query($con,$sql1); 
    $count1= mysqli_num_rows($result1);
    if($count1 > 0){ 

        //  `main_sitereports` Table Insert
        $queryd = "INSERT INTO `prj_dpr_work` (`report_submit_by`, `dpr_value`, `remarks`, `created_on`, `status`, `unique_id`) VALUES ('$user_id', '$dpr_value',  '$remarks', '$created_on', '1', '$random')";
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
                $did = $project_names[$j]->did;
                $bid = $project_names[$j]->bid;
                $gid = $project_names[$j]->gid;
                $vid = $project_names[$j]->vid;
                $habitat = $project_names[$j]->habitat;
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
                $inssub = mysqli_query($con, "INSERT INTO `prj_dpr_subwork` (`project_name`, `sub_prj_id`,`did`,`bid`,`gid`,`vid`,`habitat`, `total_unit`, `cmplt_unit`, `wrkng_unit`, `sub_work`, `vendor_name`,`jo_no`, `no_of_labour`, `work_value`, `work_percent`, `habi_work_percent`,`activity`, `cmpl_dt`, `work_remark`, `unique_id`, `status`, `created_on`) VALUES ('$project_name', '$sp_id', '$did','$bid','$gid','$vid','$habitat', '$total_unit', '$cmplt_unit', '$wrkng_unit', '$sub_work', '$vendor_name','$jo_no', '$no_of_labour', '$work_value', '$work_percent','$habi_work_percent', '$activity', '$cmpl_dt', '$work_remark', '$random', '1', '$created_on') ");
			    $lstid=mysqli_insert_id($con);

                    //image 
                     
                            
                // $count = count($image);
                // for($i=0;$i<$count;$i++){
                //     $fileBase = base64_decode($image[$i]->file);
                //     $siteFile           = $folderPath .'sitepic/'. time() . '.png';
                //     $siteFileName       = time() . '.png';
                //     file_put_contents($siteFile, $fileBase);
                    
                    $file_name3File64    = base64_decode($data->file);
                    $file_name3File      = $folderPath .'sitepic/'. time() . '.png';
                    $file_name3FileName  = time() . '.png';
                    file_put_contents($file_name1File, $file_name1File64);
            
                    $insert = mysqli_query($con,"INSERT INTO `prj_dpr_sitepic`(`project_name`,`site_name`,`site_pic`, `created_on`,`unique_id`,`status`) VALUES ('$project_name','$habitat','$file_name3FileName','$created_on','$random','1')");
                            
                //}
                            
                         

            if(isset($choose_mats)){
                $nm = count($choose_mats);
                
                    for ($i=0; $i <$nm ; $i++) { 
    
                        $numat = $choose_mats[$i]->choose_mat;
                        $material_name = mysqli_real_escape_string($con, $choose_mats[$i]->material_name.$numat);
                        $uom = mysqli_real_escape_string($con, $choose_mats[$i]->uom.$numat);
                        $used_quantity = mysqli_real_escape_string($con, $choose_mats[$i]->used_quantity.$numat);
                        $quantity_dmg = mysqli_real_escape_string($con, $choose_mats[$i]->quantity_dmg.$numat);
                        $theft_qty = mysqli_real_escape_string($con, $choose_mats[$i]->theft_qty.$numat);
                        $pndng_qty = mysqli_real_escape_string($con, $choose_mats[$i]->pndng_qty.$numat);
                        $new_query = "INSERT INTO `prj_dpr_material` (`sub_work`,`material_name`, `uom`, `used_quantity`, `quantity_dmg`, `theft_qty`, `pndng_qty`, `unique_id`, `status`, `created_on`) VALUES ('$sub_work','$material_name', '$uom', '$used_quantity', '$quantity_dmg', '$theft_qty', '$pndng_qty', '$random', '1', '$created_on')"; 
    
                        $new_sql = mysqli_query($con, $new_query);
    
    
                    }
                }
            }
            $issue = count($site_issues);
            for($k=0; $k<$issue;$k++){
    
                $issues = $site_issues[$k]->issues;

                if($issues != 'noissue'){
                    $site_issue = mysqli_real_escape_string($con, $site_issues[$k]->site_issue);
                }else{
                    $site_issue = '';
                }

                $new_issue = mysqli_query($con, "INSERT INTO `prj_dpr_site_issue` (`issues`,`site_issue`, `unique_id`, `status`, `created_on`) VALUES ('$issues', '$site_issue', '$random', '1', '$created_on') ");
            }
        }

        if(isset($local_lbr)){

            $cnt = count($local_lbr);
    
            for($i=0;$i<$cnt;$i++){
    
                $head_labour = $local_lbr[$i]->head_labour;
                $lbr_cntct_no = $local_lbr[$i]->lbr_cntct_no;
                $lbr_qty = $local_lbr[$i]->lbr_qty;
                $lbr_amt = $local_lbr[$i]->lbr_amt;
                $lbr_remarks = $local_lbr[$i]->lbr_remarks;
                $lbr_pndng = $local_lbr[$i]->lbr_pndng;

                $lbr_ins = mysqli_query($con, "INSERT INTO `prj_dpr_labour` (`head_labour`, `lbr_cntct_no`, `lbr_qty`, `lbr_amt`, `lbr_remarks`, `lbr_pndng`, `unique_id`, `status`, `created_on`) VALUES ('$head_labour', '$lbr_cntct_no', '$lbr_qty', '$lbr_amt', '$lbr_remarks', '$lbr_pndng', '$random', '1', '$created_on') ");
            }
         }

         $fuel_amount             = $data->fuel_amount;
         $distance_fuel           = $data->distance_fuel;
         $distance_from           = $data->distance_from;
         $distance_to             = $data->distance_to;
         $auto_amount             = $data->auto_amount;
         $distance_auto           = $data->distance_auto;
         $auto_distance_from      = $data->auto_distance_from;
         $auto_distance_to        = $data->auto_distance_to;
         $labour_no               = $data->labour_no;
         $labour_amount           = $data->labour_amount;
         $local_material_details  = $data->local_material_details;
         $local_material_qty      = $data->local_material_qty;
         $local_material_amt      = $data->local_material_amt;
         $other_details           = $data->other_details;
         $other_amount            = $data->other_amount;


        $file_name1File64    = base64_decode($data->file_name1);
        $file_name1File      = $folderPath .'local_material_receipt/'. time() . '.png';
        $file_name1FileName  = time() . '.png';
        file_put_contents($file_name1File, $file_name1File64);

        $file_name2File64    = base64_decode($data->file_name2);
        $file_name2File      = $folderPath .'other_receipt/'. time() . '.png';
        $file_name2FileName  = time() . '.png';
        file_put_contents($file_name2File, $file_name2File64);


        $queryexp = "INSERT INTO `prj_dpr_expense` (`fuel_amount`,`distance_fuel`,`distance_from`,`distance_to`,`auto_amount`,`distance_auto`,`auto_distance_from`,`auto_distance_to`,`labour_no`,`labour_amount`,`local_material_details`,`local_material_qty`,`local_material_amt`,`local_material_file`,`other_details`,`other_amount`, `other_file`, `created_on`, `status`, `unique_id`) VALUES ('$fuel_amount','$distance_fuel','$distance_from','$distance_to','$auto_amount','$distance_auto','$auto_distance_from','$auto_distance_to','$labour_no','$labour_amount','$local_material_details','$local_material_qty','$local_material_amt', '$file_name1FileName','$other_details','$other_amount', '$file_name2FileName', '$created_on', '1', '$random')";

		$sqlexp = mysqli_query($con , $queryexp);

        $pm = count($pmids);
		for($l=0;$l<$pm;$l++){

            $pmid = $pmids[$l]->pmid;

			$approveins = mysqli_query($con,"INSERT INTO `prj_dpr_approval` (`unique_id`, `pmid`, `approve`, `created_on`, `status`) VALUES ('$random', '$pmid', '0', '$created_on', '1')");
		}
		//Raise status update
		$squeryl = mysqli_query($con,"INSERT INTO `prj_dpr_aprrove`(`prjm_id`,`dtlmsg`,`approve_by`,approve_date,status) VALUES ('$random','raised','$user_id','$created_on','0')");



        $result['status'] = "200";
        $result['message'] = "Credential Matched.";
        $result['up'] = $up;
        $result['query'] = $insert;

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