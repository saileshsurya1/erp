<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");
 
include_once '../../config.php';
 
$data = json_decode(file_get_contents("php://input") );

if(!empty($data->user_id) && !empty($data->auth)){    

    
    $user_id            = $data->user_id;
    $auth               = $data->auth; 
    $unique_id          = time();
    $created_on         = date('Y-m-d h:i:sa');
    $folderPath         = "../../hitomi/";
    $hi_tools           = $data->hi_tools;
    $hi_pid             = $data->hi_pid;
    $hi_spid            = $data->hi_spid;
    $hi_raname          = $data->hi_raname;
    $hi_desc            = $data->hi_desc;
    $hid                = $data->hid;
    $hi_comment         = $data->hi_comment;
    $random             = date("Ymdhis");
    $hi_priority        = $data->hi_priority;
    $hi_duedate         = $data->hi_duedate;
    $hi_srcofhitomi     = $data->hi_srcofhitomi;

    $hi_rpnames         = $data->hi_rpnames;
    $project_names      = $data->project_names;
    $image              = $data->image;

    if ($hid != "") // Add query
    {
    $hid = mysqli_real_escape_string($con,$hid);
    if (!empty($hi_desc)) {
        $hi_desc = mysqli_real_escape_string($con,$hi_desc);
    } else {
        $hi_desc = 'N/A';
    }


    $sql1="SELECT * FROM mstr_emp WHERE id ='$user_id' AND auth_key ='$auth'";
    $result1 = mysqli_query($con,$sql1); 
    $count1= mysqli_num_rows($result1);
    if($count1 > 0){ 
                $eq = "SELECT * FROM `mstr_emp` WHERE `id`=".$hi_raname."";
                $efq = mysqli_query($con, $eq);
                $egq = mysqli_fetch_object($efq);
                $raisername = $egq->fullname;
                if($egq->mstr_ref_id == 0){
                $resultp = mysqli_query($con, "SELECT * FROM `hr_employee_service_register`   where emp_name = '$hi_raname'");
                }elseif($egq->mstr_ref_id != 0){
                $name = $egq->fullname;
                $resultp = mysqli_query($con, "SELECT * FROM `hr_employee_service_register`   where emp_name = '$name'");
                }
                $fetchp = mysqli_fetch_object($resultp);
                $hi_radept = $fetchp->department_id;
                $hi_ravhead = $fetchp->vertical_head;

            $query = "INSERT INTO `hi_tomi_details` (`hi_parentid`,`hi_key`,`hi_tools`, `hi_desc`, `hi_comment`, `hi_pid`, `hi_spid`, `hi_raname`, `hi_radept`, `hi_ravhead`, `hi_rpname`, `hi_rpdept`, `hi_rpvhead`, `hi_priority`, `hi_duedate`,`hi_lastupdatedt`,`hi_file`,`hi_srcofhitomi`,`hi_status`, `hi_created_on`, `hi_created_by`)VALUES ('$hid','','$hi_tools','$hi_desc', '','$hi_pid','$hi_spid', '$hi_raname','$hi_radept','$hi_ravhead', '','','', '$hi_priority','$hi_duedate','$created_on','','$hi_srcofhitomi','0','$created_on', '$user_id')";
            $sql = mysqli_query($con, $query);
            $id = $con->insert_id;
            $resultpv = mysqli_query($con, "SELECT * FROM  `mstr_emp`  WHERE id = '$user_id'");
            $fetchpv = mysqli_fetch_object($resultpv);
            $ename = $fetchpv->fullname;

            $resultd = mysqli_query($con, "SELECT * FROM hi_tomi_details WHERE hi_id = '$hid' ");
            $fetchd = mysqli_fetch_object($resultd);
            $hikey = $fetchd->hi_key;

            $msg = $ename . "Created a HI TOMI  Under - " . $hikey . "";
            $querys = "INSERT INTO `hitomi_action_msg`(`ha_id`, `ha_hid`,`ha_action`, `ha_status`, `ha_created_on`, `ha_created_by`) VALUES (NULL,'$id','$msg','0',' $created_on','$user_id')";
            $sqls = mysqli_query($con, $querys);
            $querys = "INSERT INTO `hitomi_action_msg`(`ha_id`, `ha_hid`,`ha_action`, `ha_status`, `ha_created_on`, `ha_created_by`) VALUES (NULL,'$hid','$msg','0',' $created_on','$user_id')";
            $sqls = mysqli_query($con, $querys);
            $num = rand(000, 999);
            $key = "HI_" . $id . "_" . $num;
            $querys = "UPDATE `hi_tomi_details` SET `hi_key`= '$key'  WHERE hi_id = '$id'";
            $sqls = mysqli_query($con, $querys);

        //  `main_sitereports` Table Insert
                // $file_name3File64    = base64_decode($data->hi_file);
                // $file_name3File      = $folderPath .'uploads/'. time() . '.png';
                // $file_name3FileName  = time() . '.png';
                // file_put_contents($file_name3File, $file_name3File64);

                // $queryf = "UPDATE `hi_tomi_details` SET `hi_file`= '$file_name3FileName'  WHERE hi_id = '$id'";
                // $sqlf = mysqli_query($con, $queryf);

                $count = count($image);
                for($i=0;$i<$count;$i++){
                    $file_name3File64 = base64_decode($image[$i]->file);
                    $file_type = $image[$i]->file_type;
                    if($file_type=="img"){
                        $file_name3File           = $folderPath .'uploads/'. time() .$i. '.png';
                        $file_name3FileName       = time() .$i. '.png';
                        file_put_contents($file_name3File, $file_name3File64);
                        $attachment[] = $file_name3FileName;
                    }
                    if($file_type=="pdf"){
                        $file_name3File           = $folderPath .'uploads/'. time() .$i. '.pdf';
                        $file_name3FileName       = time() .$i. '.pdf';
                        file_put_contents($file_name3File, $file_name3File64);
                        $attachment[] = $file_name3FileName;
                    }
                    if($file_type=="docx"){
                        $file_name3File           = $folderPath .'uploads/'. time() .$i. '.docx';
                        $file_name3FileName       = time() .$i. '.docx';
                        file_put_contents($file_name3File, $file_name3File64);
                        $attachment[] = $file_name3FileName;
                    }
                    if($file_type=="xlsx"){
                        $file_name3File           = $folderPath .'uploads/'. time() .$i. '.xlsx';
                        $file_name3FileName       = time() .$i. '.xlsx';
                        file_put_contents($file_name3File, $file_name3File64);
                        $attachment[] = $file_name3FileName;
                    }
                }
                $nfile = implode(",", $attachment);
                $queryf = "UPDATE `hi_tomi_details` SET `hi_file`= '$nfile'  WHERE hi_id = '$id'";
                $sqlf = mysqli_query($con, $queryf);


            $pmngr = count($hi_rpnames);
                for($n=0;$n<$pmngr;$n++){
                    $hi_rpname = $hi_rpnames[$n]->hi_rpname;
                    $queryr = "INSERT INTO `hi_tomi_resperson_data`(`hir_parentid`, `hir_key`, `hir_respersonid`, `hir_status`, `hir_created_on`, `hir_created_by`) VALUES ('$id','$key','$hi_rpname',0,'$created_on', '$user_id')";
                    $sqlr = mysqli_query($con, $queryr);
                }



        $result['status'] = "200";
        $result['message'] = "Credential Matched.";
        //$result['query'] = $queryr;

    }else{
        http_response_code(401);
        $result['status'] = "401";
        $result['message'] = "Credential mis Matched.";    
    }   
}    
}else{      
    $result['status'] = "400";
    $result['message'] = "Data is incomplete.";
}

echo json_encode($result);

?>