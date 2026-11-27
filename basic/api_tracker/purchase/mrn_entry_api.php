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
    $createdby_id       = $data->user_id;
    $auth               = $data->auth; 
   // $unique_id          = time();
    $created_on         = date('Y-m-d h:i:s');
    $mrn_dte            = date('Y-m-d');
    $folderPath         = "../../purchase/panel/";
    $id                 = $data->id;
    //$unique_id          = $data->unique_id;
    $mrn_status         = $data->mrn_status;
    $up_msg             = $data->up_msg;
    //$random             = date("Ymdhis");
    $ipaddress = $_SERVER['REMOTE_ADDR'];
    $mrn_matids         = $data->mrn_matids;
    //$project_names      = $data->project_names;
    $image              = $data->mrn_att;
    $image1              = $data->toll_att;
    $image2              = $data->other_att;
    $bu = $data->bu;
    $zone = $data->zone;
    $bu_head = $data->buhead;
    $zone_head = $data->zonehead; 
    $driver_nm = $data->person_name;
    $driver_dl = $data->driver_dl;
    $driver_contact = $data->driver_contact;
    $way_slip_wo_load = $data->without_load_att;
    $unloaded_vehicle = $data->unload_vehicle_att;
    $lr_attach = $data->lr_att;
    $loaded_vehicle = $data->load_vehicle_att;
    $store_space_after = $data->after_store_att;
    $way_slip_load = $data->with_load_att;
    $eway_bill = $data->ebill_att;
    $store_space_before = $data->before_store_att;


    $sql1="SELECT * FROM mstr_emp WHERE id ='$user_id' AND auth_key ='$auth'";
    $result1 = mysqli_query($con,$sql1); 
    $count1= mysqli_num_rows($result1);
    if($count1 > 0){ 
                if ($mrn_status == 0)

                {
      if($loaded_vehicle[0]->file){
        $loaded_vehicle64= base64_decode($loaded_vehicle[0]->file);
        $file_type4 = $loaded_vehicle[0]->file_type;
        $file_name4File = $folderPath .'uploads/toll_document/lv'. time() . '.'.$file_type4;
        $loaded_vehicle = 'lv'.time() . '.'.$file_type4;
        file_put_contents($file_name4File, $loaded_vehicle64);
        }else{
          $loaded_vehicle = '';  
        }
        
        if($unloaded_vehicle[0]->file){
        $unloaded_vehicle64=base64_decode($unloaded_vehicle[0]->file);
        $file_type5 = $unloaded_vehicle[0]->file_type;
        $file_name5File = $folderPath .'uploads/toll_document/ulv'. time() . '.'.$file_type5;
        $unloaded_vehicle = 'ulv'.time() . '.'.$file_type5;
        file_put_contents($file_name5File, $unloaded_vehicle64);
        }else{
          $unloaded_vehicle = '';  
        }
        
        if($store_space_before[0]->file){
        $store_space_before64=base64_decode($store_space_before[0]->file);
        $file_type6 = $store_space_before[0]->file_type;
        $file_name6File = $folderPath .'uploads/toll_document/ssb'. time() . '.'.$file_type6;
        $store_space_before = 'ssb'.time() . '.'.$file_type6;
        file_put_contents($file_name6File, $store_space_before64);
        }else{
          $store_space_before = '';  
        }
        
        if($store_space_after[0]->file){
        $store_space_after64=base64_decode($store_space_after[0]->file);
        $file_type7 = $store_space_after[0]->file_type;
        $file_name7File = $folderPath .'uploads/toll_document/ssa'. time() . '.'.$file_type7;
        $store_space_after = 'ssa'.time() . '.'.$file_type7;
        file_put_contents($file_name7File, $store_space_after64);
        }else{
          $store_space_after = '';  
        }
        
        if($way_slip_load[0]->file){
        $way_slip_load64=base64_decode($way_slip_load[0]->file);
        $file_type8 = $way_slip_load[0]->file_type;
        $file_name8File = $folderPath .'uploads/toll_document/wsl'. time() .'.'.$file_type8;
        $way_slip_load = 'wsl'.time() . '.'.$file_type8;
        file_put_contents($file_name8File, $way_slip_load64);
        }else{
          $way_slip_load = '';  
        }
        
        if($way_slip_wo_load[0]->file){
        $way_slip_wo_load64=base64_decode($way_slip_wo_load[0]->file);
        $file_type9 = $way_slip_wo_load[0]->file_type;
        $file_name9File = $folderPath .'uploads/toll_document/wswol'. time() . '.'.$file_type9;
        $way_slip_wo_load = 'wswol'.time() . '.'.$file_type9;
        file_put_contents($file_name9File, $way_slip_wo_load64);
        }else{
          $way_slip_wo_load = '';  
        }
        
        if($lr_attach[0]->file){
        $lr_attach64=base64_decode($lr_attach[0]->file);
        $file_type10 = $lr_attach[0]->file_type;
        $file_name10File = $folderPath .'uploads/toll_document/lr'. time() . '.'.$file_type10;
        $lr_attach = 'lr'.time() .'.'.$file_type10;
        file_put_contents($file_name10File, $lr_attach64);
        }else{
          $lr_attach = '';  
        }
        
        if($eway_bill[0]->file){
        $eway_bill64=base64_decode($eway_bill[0]->file);
        $file_type11 = $eway_bill[0]->file_type;
        $file_name11File = $folderPath .'uploads/toll_document/ewb'. time() . '.'.$file_type11;
        $eway_bill = 'ewb'.time() .$i. '.'.$file_type11;
        file_put_contents($file_name11File, $eway_bill64);
        }else{
          $eway_bill = '';  
        }
//echo "UPDATE `prj_mrn` SET  `loaded_vehicle` = '$loaded_vehicle', `unloaded_vehicle` = '$unloaded_vehicle', `store_space_before` = '$store_space_before', `store_space_after` = '$store_space_after', `way_slip_load` = '$way_slip_load', `way_slip_wo_load` = '$way_slip_wo_load', `lr_attach` = '$lr_attach', `eway_bill` = '$eway_bill' WHERE `id`=" . $id;
   
    $up_qry1 = mysqli_query($con, "UPDATE `prj_mrn` SET  `loaded_vehicle` = '$loaded_vehicle', `unloaded_vehicle` = '$unloaded_vehicle', `store_space_before` = '$store_space_before', `store_space_after` = '$store_space_after', `way_slip_load` = '$way_slip_load', `way_slip_wo_load` = '$way_slip_wo_load', `lr_attach` = '$lr_attach', `eway_bill` = '$eway_bill' WHERE `id`=" . $id);
    
                    $up_qry = mysqli_query($con, "UPDATE `prj_mrn` SET `mrn_dte`='$mrn_dte',`mrn_status`='2',`createdby_id` = '$createdby_id', `bu` = '$bu', `zone` = '$zone', `bu_head` = '$bu_head', `zone_head` = '$zone_head', `driver_nm` = '$driver_nm', `driver_dl` = '$driver_dl', `driver_contact` = '$driver_contact',`final_approve` = '0' WHERE `id`=" . $id);
                if ($up_qry)
                {
                    $mtid = count($mrn_matids);
                    for($n=0;$n<$mtid;$n++){
                        $mrn_matid = $mrn_matids[$n]->mat_id;
                        $mrn_uom = $mrn_matids[$n]->uom;
                        $mrn_qty_disp = $mrn_matids[$n]->qty_disp;
                        $mrn_qty_recv = $mrn_matids[$n]->qty_rcv;
                        $shrt_excs = $mrn_matids[$n]->qty_short;
                        $file_name3File64 = base64_decode($mrn_matids[$n]->matrl_attach);
                        $file_type = $mrn_matids[$n]->matrl_attach_type;
                    $file_name3File  = $folderPath .'uploads/toll_document/'. time() .$n. '.'.$file_type;
                    $file_name3FileName = time() .$n. '.'.$file_type;
                    file_put_contents($file_name3File, $file_name3File64);
                    $mtrl_pic_name = $file_name3FileName;

                        $qry = mysqli_query($con, "INSERT INTO `prj_mrn_material_received`(`mrn_matid`, `mrn_uom`, `mrn_qty_disp`, `mrn_qty_recv`, `shrt_excs`,`matrl_attach`, `unique_id`, `status`) VALUES ('$mrn_matid', '$mrn_uom', '$mrn_qty_disp', '$mrn_qty_recv', '$shrt_excs','$mtrl_pic_name', '$id', '1')");
                    }
                    $ins_up_qry = mysqli_query($con, "INSERT INTO `prj_mrn_updates`(`up_msg`, `updt_by_id`, `updt_dt`, `unique_id`,`act_status`, `remark`,`ip_address`) VALUES ('$up_msg', '$createdby_id', '$mrn_dte', '$id','10','','$ipaddress')");

                }

                $count = count($image);
                for($i=0;$i<$count;$i++){
                    $file_name3File64 = base64_decode($image[$i]->file);
                    $file_type = $image[$i]->file_type;
                    $file_name3File           = $folderPath .'mrn_attachment/'. time() .$i. '.'.$file_type;
                    $file_name3FileName       = time() .$i. '.'.$file_type;
                    file_put_contents($file_name3File, $file_name3File64);
                    $attachment[] = $file_name3FileName;
                    
                    $attach_qry = mysqli_query($con,"INSERT INTO `prj_mrn_attachment`(`mrn_id`,`mrn_attach`,`created_on`,`status`) VALUES ('$id','$file_name3FileName','$created_on', '1')");
                }
                $count1 = count($image1);
                for($j=0;$j<$count1;$j++){
                    $file_name3File64 = base64_decode($image1[$j]->file);
                    $file_type1 = $image1[$j]->file_type;
                    $file_name3File           = $folderPath .'uploads/toll_document/'. time() .$j. '.'.$file_type1;
                    $file_name3FileName       = time() .$j. '.'.$file_type1;
                    file_put_contents($file_name3File, $file_name3File64);
                    $attachment[] = $file_name3FileName;
                    
                    $attach_qry = mysqli_query($con,"INSERT INTO `prj_mrn_toll_attachment`(`mrn_id`,`toll_attach`,`created_on`) VALUES ('$id','$file_name3FileName','$created_on')");
                }
                $count2 = count($image2);
                for($k=0;$k<$count2;$k++){
                    $other_name = $image2[$k]->description;
                    $file_name3File64 = base64_decode($image2[$k]->file);
                    $file_type2 = $image2[$k]->file_type;
                    $file_name3File = $folderPath .'uploads/toll_document/'. time() .$k. '.'.$file_type2;
                    $file_name3FileName       = time() .$k. '.'.$file_type2;
                    file_put_contents($file_name3File, $file_name3File64);
                    $attachment[] = $file_name3FileName;
                    $attach_qry = mysqli_query($con,"INSERT INTO `prj_mrn_all_attachment`(`mrn_id`,`attach`,`name`) VALUES ('$id','$file_name3FileName','$other_name')");
                }
            }
            else if ($mrn_status == 1)
            {
                //echo "hii";
    
  /*  $bu = $data->bu;
    $zone = $data->zone;
    $bu_head = $data->bu_head;
    $zone_head = $data->zone_head; 
    $driver_nm = $data->driver_nm;
    $driver_dl = $data->driver_dl;
    $driver_contact = $data->driver_contact;*/
    
        if($loaded_vehicle[0]->file){
        $loaded_vehicle64= base64_decode($loaded_vehicle[0]->file);
        $file_type4 = $loaded_vehicle[0]->file_type;
        $file_name4File = $folderPath .'uploads/toll_document/lv'. time() . '.'.$file_type4;
        $loaded_vehicle = 'lv'.time() . '.'.$file_type4;
        file_put_contents($file_name4File, $loaded_vehicle64);
        $up_qry1 = mysqli_query($con, "UPDATE `prj_mrn` SET  `loaded_vehicle` = '$loaded_vehicle' WHERE `id`=" . $id);
        }
        
        if($unloaded_vehicle[0]->file){
        $unloaded_vehicle64=base64_decode($unloaded_vehicle[0]->file);
        $file_type5 = $unloaded_vehicle->file_type;
        $file_name5File = $folderPath .'uploads/toll_document/ulv'. time() . '.'.$file_type5;
        $unloaded_vehicle = 'ulv'.time() . '.'.$file_type5;
        file_put_contents($file_name5File, $unloaded_vehicle64);
        $up_qry1 = mysqli_query($con, "UPDATE `prj_mrn` SET   `unloaded_vehicle` = '$unloaded_vehicle' WHERE `id`=" . $id);
        }
        
        if($store_space_before[0]->file){
        $store_space_before64=base64_decode($store_space_before[0]->file);
        $file_type6 = $store_space_before[0]->file_type;
        $file_name6File = $folderPath .'uploads/toll_document/ssb'. time() . '.'.$file_type6;
        $store_space_before = 'ssb'.time() . '.'.$file_type6;
        file_put_contents($file_name6File, $store_space_before64);
        $up_qry1 = mysqli_query($con, "UPDATE `prj_mrn` SET   `store_space_before` = '$store_space_before' WHERE `id`=" . $id);
        }
        
        if($store_space_after[0]->file){
        $store_space_after64=base64_decode($store_space_after[0]->file);
        $file_type7 = $store_space_after[0]->file_type;
        $file_name7File = $folderPath .'uploads/toll_document/ssa'. time() . '.'.$file_type7;
        $store_space_after = 'ssa'.time() . '.'.$file_type7;
        file_put_contents($file_name7File, $store_space_after64);
        $up_qry1 = mysqli_query($con, "UPDATE `prj_mrn` SET `store_space_after` = '$store_space_after' WHERE `id`=" . $id);
        }
        
        if($way_slip_load[0]->file){
        $way_slip_load64=base64_decode($way_slip_load[0]->file);
        $file_type8 = $way_slip_load[0]->file_type;
        $file_name8File = $folderPath .'uploads/toll_document/wsl'. time() .'.'.$file_type8;
        $way_slip_load = 'wsl'.time() . '.'.$file_type8;
        file_put_contents($file_name8File, $way_slip_load64);
        $up_qry1 = mysqli_query($con, "UPDATE `prj_mrn` SET  `way_slip_load` = '$way_slip_load' WHERE `id`=" . $id);
        }
        
        if($way_slip_wo_load[0]->file){
        $way_slip_wo_load64=base64_decode($way_slip_wo_load[0]->file);
        $file_type9 = $way_slip_wo_load[0]->file_type;
        $file_name9File = $folderPath .'uploads/toll_document/wswol'. time() . '.'.$file_type9;
        $way_slip_wo_load = 'wswol'.time() . '.'.$file_type9;
        file_put_contents($file_name9File, $way_slip_wo_load64);
        $up_qry1 = mysqli_query($con, "UPDATE `prj_mrn` SET  `way_slip_wo_load` = '$way_slip_wo_load' WHERE `id`=" . $id);
        }
        
        if($lr_attach[0]->file){
        $lr_attach64=base64_decode($lr_attach[0]->file);
        $file_type10 = $lr_attach[0]->file_type;
        $file_name10File = $folderPath .'uploads/toll_document/lr'. time() . '.'.$file_type10;
        $lr_attach = 'lr'.time() .'.'.$file_type10;
        file_put_contents($file_name10File, $lr_attach64);
        $up_qry1 = mysqli_query($con, "UPDATE `prj_mrn` SET `lr_attach` = '$lr_attach' WHERE `id`=" . $id);
        }
        
        if($eway_bill[0]->file){
        $eway_bill64=base64_decode($eway_bill[0]->file);
        $file_type11 = $eway_bill[0]->file_type;
        $file_name11File = $folderPath .'uploads/toll_document/ewb'. time() . '.'.$file_type11;
        $eway_bill = 'ewb'.time() .$i. '.'.$file_type11;
        file_put_contents($file_name11File, $eway_bill64);
        $up_qry1 = mysqli_query($con, "UPDATE `prj_mrn` SET   `eway_bill` = '$eway_bill' WHERE `id`=" . $id);
        }

    //$up_qry1 = mysqli_query($con, "UPDATE `prj_mrn` SET  `loaded_vehicle` = '$loaded_vehicle', `unloaded_vehicle` = '$unloaded_vehicle', `store_space_before` = '$store_space_before', `store_space_after` = '$store_space_after', `way_slip_load` = '$way_slip_load', `way_slip_wo_load` = '$way_slip_wo_load', `lr_attach` = '$lr_attach', `eway_bill` = '$eway_bill' WHERE `id`=" . $id);

                $up_qry = mysqli_query($con, "UPDATE `prj_mrn` SET `mrn_status`='2', `final_approve` = '0', `driver_nm` = '$driver_nm', `driver_dl` = '$driver_dl', `driver_contact` = '$driver_contact',`remark`='Submitted' WHERE `id`=" . $id);

                if ($up_qry)
                {
                    $mtid = count($mrn_matids);
                    for($n=0;$n<$mtid;$n++){
                        $apndnw_id = $mrn_matids[$n]->apndnw_id;
                        $mrn_qty_recv = $mrn_matids[$n]->qty_rcv;
                        $shrt_excs = $mrn_matids[$n]->qty_short;
                        
                        $file_name3File64 = base64_decode($mrn_matids[$n]->matrl_attach);
                        $file_type = $mrn_matids[$n]->matrl_attach_type;
                    $file_name3File  = $folderPath .'uploads/toll_document/'. time() .$n. '.'.$file_type;
                    $file_name3FileName = time() .$n. '.'.$file_type;
                    file_put_contents($file_name3File, $file_name3File64);
                    $mtrl_pic_name = $file_name3FileName;

                        $qry = mysqli_query($con, "UPDATE `prj_mrn_material_received` SET `mrn_qty_recv`='$mrn_qty_recv',`shrt_excs`='$shrt_excs',`matrl_attach`='$mtrl_pic_name' WHERE `id`=" . $apndnw_id);
                    }
                    $ins_up_qry = mysqli_query($con, "INSERT INTO `prj_mrn_updates`(`up_msg`, `updt_by_id`, `updt_dt`, `unique_id`,`act_status`, `remark`,`ip_address`) VALUES ('$up_msg', '$createdby_id', '$mrn_dte', '$id','12','CHECKED','$ipaddress')");
                }
                $count = count($image);
                // for($i=0;$i<$count;$i++){
                //     $file_name3File64 = base64_decode($image[$i]->file);
                //     $file_name3File           = $folderPath .'mrn_attachment/'. time() .$i. '.png';
                //     $file_name3FileName       = time() .$i. '.png';
                //     file_put_contents($file_name3File, $file_name3File64);
                //     $attachment[] = $file_name3FileName;
                //     $attach_qry = mysqli_query($con,"INSERT INTO `prj_mrn_attachment`(`mrn_id`,`mrn_attach`,`created_on`,`status`) VALUES ('$id','$file_name3FileName','$created_on', '1')");
                // }
                for($i=0;$i<$count;$i++){
                    $file_name3File64 = base64_decode($image[$i]->file);
                    $file_type = $image[$i]->file_type;
                    
                    if($file_type=="pdf"){
                        $file_name3File           = $folderPath .'mrn_attachment/'. time() .$i. '.pdf';
                        $file_name3FileName       = time() .$i. '.pdf';
                        file_put_contents($file_name3File, $file_name3File64);
                        $attachment[] = $file_name3FileName;
                    }
                    else if($file_type=="docx"){
                        $file_name3File           = $folderPath .'mrn_attachment/'. time() .$i. '.docx';
                        $file_name3FileName       = time() .$i. '.docx';
                        file_put_contents($file_name3File, $file_name3File64);
                        $attachment[] = $file_name3FileName;
                    }
                    else if($file_type=="xlsx"){
                        $file_name3File           = $folderPath .'mrn_attachment/'. time() .$i. '.xlsx';
                        $file_name3FileName       = time() .$i. '.xlsx';
                        file_put_contents($file_name3File, $file_name3File64);
                        $attachment[] = $file_name3FileName;
                    }
                    else{
                        $file_name3File           = $folderPath .'mrn_attachment/'. time() .$i. '.png';
                        $file_name3FileName       = time() .$i. '.png';
                        file_put_contents($file_name3File, $file_name3File64);
                        $attachment[] = $file_name3FileName;
                    }
                $attach_qry = mysqli_query($con,"INSERT INTO `prj_mrn_attachment`(`mrn_id`,`mrn_attach`,`created_on`,`status`) VALUES ('$id','$file_name3FileName','$created_on', '1')");
                }
                $count1 = count($image1);
                for($j=0;$j<$count1;$j++){
                    $file_name3File64 = base64_decode($image1[$j]->file);
                    $file_type = $image1[$j]->file_type;
                    
                    if($file_type=="pdf"){
                        $file_name3File           = $folderPath .'uploads/toll_document/'. time() .$j. '.pdf';
                        $file_name3FileName       = time() .$j. '.pdf';
                        file_put_contents($file_name3File, $file_name3File64);
                        $attachment[] = $file_name3FileName;
                    }
                    else if($file_type=="docx"){
                        $file_name3File           = $folderPath .'uploads/toll_document/'. time() .$j. '.docx';
                        $file_name3FileName       = time() .$j. '.docx';
                        file_put_contents($file_name3File, $file_name3File64);
                        $attachment[] = $file_name3FileName;
                    }
                    else if($file_type=="xlsx"){
                        $file_name3File           = $folderPath .'uploads/toll_document/'. time() .$j. '.xlsx';
                        $file_name3FileName       = time() .$j. '.xlsx';
                        file_put_contents($file_name3File, $file_name3File64);
                        $attachment[] = $file_name3FileName;
                    }
                    else{
                        $file_name3File           = $folderPath .'uploads/toll_document/'. time() .$j. '.png';
                        $file_name3FileName       = time() .$i. '.png';
                        file_put_contents($file_name3File, $file_name3File64);
                        $attachment[] = $file_name3FileName;
                    }
                    $attach_qry = mysqli_query($con,"INSERT INTO `prj_mrn_toll_attachment`(`mrn_id`,`toll_attach`,`created_on`) VALUES ('$id','$file_name3FileName','$created_on')");
                }
                $count2 = count($image2);
                for($k=0;$k<$count2;$k++){
                    $other_name = $image2[$k]->other_name;
                    $file_name3File64 = base64_decode($image2[$k]->file);
                    $file_type = $image2[$k]->file_type;
                    
                    if($file_type=="pdf"){
                        $file_name3File           = $folderPath .'uploads/toll_document/'. time() .$k. '.pdf';
                        $file_name3FileName       = time() .$k. '.pdf';
                        file_put_contents($file_name3File, $file_name3File64);
                        $attachment[] = $file_name3FileName;
                    }
                    else if($file_type=="docx"){
                        $file_name3File           = $folderPath .'uploads/toll_document/'. time() .$k. '.docx';
                        $file_name3FileName       = time() .$k. '.docx';
                        file_put_contents($file_name3File, $file_name3File64);
                        $attachment[] = $file_name3FileName;
                    }
                    else if($file_type=="xlsx"){
                        $file_name3File           = $folderPath .'uploads/toll_document/'. time() .$k. '.xlsx';
                        $file_name3FileName       = time() .$k. '.xlsx';
                        file_put_contents($file_name3File, $file_name3File64);
                        $attachment[] = $file_name3FileName;
                    }
                    else{
                        $file_name3File           = $folderPath .'uploads/toll_document/'. time() .$k. '.png';
                        $file_name3FileName       = time() .$k. '.png';
                        file_put_contents($file_name3File, $file_name3File64);
                        $attachment[] = $file_name3FileName;
                    }
                    $attach_qry = mysqli_query($con,"INSERT INTO `prj_mrn_all_attachment`(`mrn_id`,`attach`,`name`) VALUES ('$id','$file_name3FileName','$other_name')");
                }
            }
                



        $result['status'] = "200";
        $result['message'] = "Credential Matched.";
        //$result['query'] = $queryr;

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