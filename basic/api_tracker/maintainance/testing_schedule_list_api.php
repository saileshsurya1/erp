<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");
 
include_once '../../config.php';
 
$data = json_decode(file_get_contents("php://input"));

if(!empty($data->user_id) && !empty($data->auth) ){    
    
    // AND a.`hir_respersonid` = '$empid' 
    
    $user_id = $data->user_id;
    $auth = $data->auth; 
    $response=array();
    $response2=array();
    $response7=array();

    $sql1="SELECT * FROM mstr_emp WHERE id ='$user_id' AND auth_key ='$auth'";
    $result1 = mysqli_query($con,$sql1); 
    $count1= mysqli_num_rows($result1);
    if($count1 > 0){ 

        $arr_admin = array("1","2","219","215","216","83","68","174","197","190","6","287","272","330","544","315","89","74","615","617","320");

        $assign_name = mysqli_query($con,"SELECT * FROM `mstr_emp` WHERE `id`='$user_id' AND `status` = '1'");
        if(mysqli_num_rows($assign_name)>0)
        {
        $fetch_name=mysqli_fetch_object($assign_name);
        $asigned_by= $fetch_name->fullname;
        }

        if (in_array($user_id, $arr_admin)) {
                
            $resultqry = mysqli_query($con,"SELECT x.*,x.id as xid,y.*,y.id as yid,z.*,z.unique_id as zunique,a.*,b.*,c.* FROM prj_project x,prj_subproject y,main_test z,prj_order a,prj_order_details b,prj_order_add c WHERE x.id = y.pid AND z.project_id = x.id AND z.subp_id = y.id AND a.unique_id = b.unique_id AND a.unique_id = c.unique_id AND a.project_name = x.id AND b.sp_name = y.id AND c.habitatname = z.habitat AND x.ptype = 'EPC' AND x.status='1' AND z.status = '1'AND y.status='1' ORDER BY x.id ASC");
        }
        else{
           $resultqry = mysqli_query($con,"SELECT x.*,x.id as xid,y.*,y.id as yid,z.*,z.unique_id as zunique,a.*,b.*,c.* FROM prj_project x,prj_subproject y,main_test z,prj_order a,prj_order_details b,prj_order_add c WHERE x.id = y.pid AND z.project_id = x.id AND z.subp_id = y.id AND a.unique_id = b.unique_id AND a.unique_id = c.unique_id AND a.project_name = x.id AND b.sp_name = y.id AND c.habitatname = z.habitat AND x.ptype = 'EPC' AND z.assign_person = '$user_id' AND x.status='1' AND z.status = '1'AND y.status='1' ORDER BY x.id ASC");
        }

            $a=1; 
            while($fetch_prj=mysqli_fetch_object($resultqry))
                 {
                    $a++;
                    $result2['sl_no.']=$a;
                        $prj_name = mysqli_query($con,"SELECT * FROM `prj_project` WHERE id = '$fetch_prj->xid' AND status='1'");
                        $f_prj_name = mysqli_fetch_object($prj_name);
                        $project_name= $f_prj_name->pname;
                    $result2['project_name']=$project_name;
                        $sub_prj_name = mysqli_query($con,"SELECT * FROM `prj_subproject` WHERE id = '$fetch_prj->yid' AND status='1'");
                        $f_subprj_name = mysqli_fetch_object($sub_prj_name);
                        $subproject_name= $f_subprj_name->spname;
                    $result2['sub_project_name']=$subproject_name;
                        $dist_name = mysqli_query($con,"SELECT * FROM `prj_district` WHERE id = '".$fetch_prj->did."' AND status='1'");
                        $f_dist_name = mysqli_fetch_object($dist_name);
                        $dist_name= $f_dist_name->distname;
                    $result2['dist_name']=$dist_name;
                        $block_name = mysqli_query($con,"SELECT * FROM `prj_block` WHERE id = '".$fetch_prj->bid."' AND status='1'");
                        $f_block_name = mysqli_fetch_object($block_name);
                        $block_name= $f_block_name->blockname;
                    $result2['block_name']=$block_name;
                        $gname = mysqli_query($con,"SELECT * FROM `prj_gpanchayat` WHERE id = '".$fetch_prj->gid."'AND status='1'");
                        $f_gp_name = mysqli_fetch_object($gname);
                        $gp_name= $f_gp_name->gpname;
                    $result2['gp_name']=$gp_name;
                        $vname = mysqli_query($con,"SELECT * FROM `prj_village` WHERE id = '".$fetch_prj->vid."'AND status='1'");
                        $f_v_name = mysqli_fetch_object($vname);
                        $village_name= $f_v_name->villagename;
                    $result2['village_name']=$village_name;
                    $result2['habitatname']=$fetch_prj->habitatname;
                    $result2['qty']=$fetch_prj->qty;
                        $assign_dt = $fetch_prj->initial_month;
                    $result2['assign_dt']=$assign_dt;
                            $mode = mysqli_query($con,"SELECT * FROM `prj_valuation` WHERE `project_id`='$fetch_prj->xid' AND `subprj_id` = '$fetch_prj->yid'");
                                if(mysqli_num_rows($mode)>0)
                                {
                                    $fetch_mode = mysqli_fetch_object($mode);
                                        if($fetch_mode->main_time != '')
                                    {
                                    $duration = $fetch_mode->main_time;
                                    }
                                    else{
                                    $duration = 0;
                                    }

                                }
                                else{
                                    $mode_alt = mysqli_query($con,"SELECT * FROM main_valuation_add WHERE `project_id`='$fetch_prj->xid' AND `subproject_id` = '$fetch_prj->yid' AND status = '1'");
                                
                                    if(mysqli_num_rows($mode_alt)>0)
                                    {
                                        
                                        $fetch_mode = mysqli_fetch_object($mode_alt);
                                        if($fetch_mode->cmc_per != '')
                                        {
                                            
                                        $duration = $fetch_mode->cmc_per;
                                        }
                                        else{
                                        $duration = 0;
                                        }
                                    }
                                    else{
                                        
                                    $duration = 0;
                                    }
                                }
                                $last = mysqli_query($con,"SELECT x.*,y.* FROM main_prj x,main_prj_details y WHERE x.id = y.p_id AND x.project = '$fetch_prj->xid' AND x.sub_project = '$fetch_prj->yid' AND y.habitat = '$fetch_prj->habitatname' AND x.status = '1'ORDER BY y.id DESC LIMIT 1");
                                if(mysqli_num_rows($last) > 0)
                                {    
                                                
                                    $fetch_last = mysqli_fetch_object($last);
                                    $last_date = $fetch_last->date ;
                                    $last_dt = $fetch_last->date;
                                }
                                else{
                                
                                $last_dt = '0000-00-00';
                                    $last_date = '0000-00-00';
                                }
                                if($last_date != '0000-00-00')
                                {
                                
                                $date = new DateTime($last_date);
                                    $date->modify('+'.$duration.'Year');
                                    $last_dur = $date->format('Y-m-d');
                                $weekdate = $fetch_prj->initial_month;
                                $today_date = date('Y-m-d');
                                if($today_date > $last_dur)
                                {
                                $query_update = mysqli_query($con,"UPDATE  main_test SET `validity_status` = '0' WHERE `assign_person`='$fetch_prj->assign_person' AND `project_id`='$fetch_prj->xid' AND `subp_id` = '$fetch_prj->yid' AND `habitat` ='$fetch_prj->habitatname' AND `status` = '1'");
                                                        }
                                                        else{
                                $query_update = mysqli_query($con,"UPDATE  main_test SET `validity_status` = '1' WHERE `assign_person`='$fetch_prj->assign_person' AND `project_id`='$fetch_prj->xid' AND `subp_id` = '$fetch_prj->yid' AND `habitat` ='$fetch_prj->habitatname' AND `status` = '1'");
                                                        }
                                }
                                else{
                                    $last_dur = '0000-00-00';
                                    $weekdate = $fetch_prj->initial_month;
                                    $query_update = mysqli_query($con,"UPDATE  main_test SET `validity_status` = '0' WHERE `assign_person`='$fetch_prj->assign_person' AND `project_id`='$fetch_prj->xid' AND `subp_id` = '$fetch_prj->yid' AND `habitat` ='$fetch_prj->habitatname' AND `status` = '1'");

                                }
                               $arr_date = array();

                                while ($weekdate <= $last_dur) {
                                    if( $fetch_prj->mode == 'Daily')
                                    {
                                        $weekdays= new DateTime($weekdate);
                                        $weekdays->modify('+1day');
                                        $next_day = $weekdays->format('Y-m-d');
                                        $arr_date[]=$next_day;
                                        $weekdate = $next_day;
                                    }
                                    else if($fetch_prj->mode == 'Weekly')
                                    {
                                        $weekdays= new DateTime($weekdate);
                                        $weekdays->modify('+7day');
                                        $next_day = $weekdays->format('Y-m-d');
                                        $arr_date[]=$next_day;
                                        $weekdate = $next_day;   
                                    }
                                    else if($fetch_prj->mode == 'Monthly')
                                    {
                                        $weekdays= new DateTime($weekdate);
                                        $weekdays->modify('+1month');
                                        $next_day = $weekdays->format('Y-m-d');
                                        $arr_date[]=$next_day;
                                        $weekdate = $next_day;
                                    }
                                    else if($fetch_prj->mode == 'Quaterly')
                                    {
                                        $weekdays= new DateTime($weekdate);
                                        $weekdays->modify('+3month');
                                        $next_day = $weekdays->format('Y-m-d');
                                        $arr_date[]=$next_day;
                                        $weekdate = $next_day;
                                    }
                                    else if($fetch_prj->mode == 'Half Yearly')
                                    {
                                        $weekdays= new DateTime($weekdate);
                                        $weekdays->modify('+6month');
                                        $next_day = $weekdays->format('Y-m-d');
                                        $arr_date[]=$next_day;
                                        $weekdate = $next_day;
                                    }
                                    else if($fetch_prj->mode == 'Yearly')
                                    {
                                        $weekdays= new DateTime($weekdate);
                                        $weekdays->modify('+12month');
                                        $next_day = $weekdays->format('Y-m-d');
                                        $arr_date[]=$next_day;
                                        $weekdate = $next_day;
                                    }
                                    else{
                                        $weekdate = 0;
                                    }
                                }
                                $today_date =date('Y-m-d');
                                $time_comp = array();
                                $next_day = array();
                                if(!empty($arr_date))
                                {
                                foreach($arr_date as $date)
                                {
                                  // echo $date;
                                  // echo $today_date;
                                  if($date < $today_date)
                                  {
                                    $time_comp[] = $date;
                                
                                  }
                                  else{
                                    $next_day[] = $date;
                                  }
                                  
                                }
                                if(!empty($next_day))
                                {
                                $scedule_date = array_values($next_day)[0];
                                }
                                else if(!empty($time_comp))
                                {
                                $last_date = array_values($time_comp)[0];
                                }
                                }
                                else{
                                  
                                  $scedule_date = 0;
                                  $last_date = '0000-00-00';
                                }
                                $last = end($time_comp);
                                if($last_date != '0000-00-00')
                                {
                                    $peroid_complete= count($time_comp);
                                }else{
                                    $peroid_complete="";
                                }

                        $result2['peroid_complete']=$peroid_complete;
                                if($last_date != '0000-00-00')
                                { 
                                    if( $scedule_date != 0)
                                    {
                                        $schedule_date= $scedule = $scedule_date;
                                    }
                                }else{
                                    $schedule_date="";
                                }
                        $result2['schedule_date']=$schedule_date;
                                if($last_date != '0000-00-00')
                                {
                                $test_status = mysqli_query($con,"SELECT `testing_status` FROM `main_test_report` WHERE `scedule_date`<='$scedule' AND `status`='1' AND `unique_id` = '$fetch_prj->zunique' ORDER BY id ");
                                    if(mysqli_num_rows($test_status)>0)
                                    {
                                        while($fetch_status = mysqli_fetch_object($test_status))
                                        {
                                            $status_date[]=$fetch_status->testing_status;
                                        }
                                        if (in_array("Issue", $status_date))
                                        {
                                            $test_status_info= "Issue";
                                        }
                                        else{
                                            $test_status_info= "OK";
                                        }
                                        unset($status_date);
                                    }
                                }else{
                                    $test_status_info= "";
                                }
                        $result2['test_status']=$test_status;
                                if($last_date != '0000-00-00')
                                {
                                    $person_id = mysqli_query($con,"SELECT * FROM `mstr_emp` WHERE `id`='$fetch_prj->assign_person' AND `status`='1'");
                                    if(mysqli_num_rows($person_id)>0)
                                    {
                                    $person_name = mysqli_fetch_object($person_id);
                                    $assigned= $person_name->fullname;
                                    }
                                }else{
                                    $assigned="";
                                }
                        $result2['assigned']=$assigned;
                        if($last_date != '0000-00-00')
                        {
                           if (!in_array($user_id, $arr_admin)) {
                                if($fetch_prj->project_type == 'WTP')
                                {
                                    $query = mysqli_query($con,"SELECT COUNT(*) as `num` from `main_test_report` where `status`='1' AND `unique_id` ='$fetch_prj->zunique'AND `scedule_date`='$scedule_date'");
                                    $fetch_num = mysqli_fetch_object($query);
                                    $total = $fetch_num->num;
                                        if($fetch_prj->qty != $total)
                                        {
                                            $result2['testing_btn']="yes";
                                        }else{
                                            $result2['testing_btn']="no";
                                        }
                                }
                            }
                        }else{
                            $result2['testing_btn']="no";
                        }
                        if($last_date != '0000-00-00')
                        {
                            $result2['view_btn']="yes";
                        }else{
                            $result2['view_btn']="yes";
                        }
                        if($last_date != '0000-00-00')
                        {
                           if (!in_array($user_id, $arr_admin)) {
                                if($fetch_prj->project_type == 'WTP')
                                {
                                    $query_update = mysqli_query($con,"SELECT * from `main_test_report` where `status`='1' AND `unique_id` ='$fetch_prj->zunique'");
                                    if(mysqli_num_rows($query_update)>0)
                                    {
                                    $result2['update_btn']="yes";
                                    }else{
                                    $result2['update_btn']="no";
                                    }
                                }
                            }
                        }else{
                            $result2['update_btn']="no";
                        }
                        $result2['unique_id']=$fetch_prj->zunique;
                        $result2['qty']=$fetch_prj->qty;
                        $result2['qty']=$fetch_prj->mode;
                        $result2['p_id']=$fetch_prj->xid;
                        $result2['s_id']=$fetch_prj->yid;
                        $result2['habitat']=$fetch_prj->habitatname;
                        $result2['weekdate']=$fetch_prj->initial_month;
                        $result2['last_durtion']=$last_dur;
                        $result2['time_comp_data']=$time_comp;

                    array_push($response2,$result2);
                    unset($next_day); unset($time_comp);unset($arr_date);
                 }      
                 if (in_array($user_id, $arr_admin)) 
                 {
          $result1 = mysqli_query($con,"SELECT x.*,x.id as xid,y.*,y.id as yid,z.*,z.unique_id as zunique,z.mode as xmode,a.* FROM prj_project x,prj_subproject y,main_test z,main_prj_add a WHERE x.id = y.pid AND z.project_id = x.id AND z.subp_id = y.id AND a.project_id = x.id AND a.subprj_id = y.id AND a.habitatname = z.habitat AND x.status='1' AND z.status = '1'AND y.status='1' ORDER BY x.id ASC ");
                }
             else{
         $result1 = mysqli_query($con,"SELECT x.*,x.id as xid,y.*,y.id as yid,z.*,z.unique_id as zunique,z.mode as xmode,a.* FROM prj_project x,prj_subproject y,main_test z,main_prj_add a WHERE x.id = y.pid AND z.project_id = x.id AND z.subp_id = y.id AND a.project_id = x.id AND a.subprj_id = y.id AND a.habitatname = z.habitat AND z.assign_person = '$user_id' AND x.status='1' AND z.status = '1'AND y.status='1' ORDER BY x.id ASC");
                }
                if(mysqli_num_rows($result1)>0)
                { 
                    $sl=0;
                    while($fetch_prj1=mysqli_fetch_object($result1))
                    {
                        $sl++;
                        $result2['sl_no.']=$sl;
                            $prj_name = mysqli_query($con,"SELECT * FROM `prj_project` WHERE id = '$fetch_prj1->xid' AND status='1'");
                            $f_prj_name = mysqli_fetch_object($prj_name);
                            $project_name= $f_prj_name->pname;
                        $result2['project_name']=$project_name;
                            $sub_prj_name = mysqli_query($con,"SELECT * FROM `prj_subproject` WHERE id = '$fetch_prj1->yid' AND status='1'");
                            $f_subprj_name = mysqli_fetch_object($sub_prj_name);
                            $subproject_name= $f_subprj_name->spname;
                        $result2['sub_project_name']=$subproject_name;
                            $dist_name = mysqli_query($con,"SELECT * FROM `prj_district` WHERE id = '".$fetch_prj1->did."' AND status='1'");
                            $f_dist_name = mysqli_fetch_object($dist_name);
                            $dist_name= $f_dist_name->distname;
                        $result2['dist_name']=$dist_name;
                            $block_name = mysqli_query($con,"SELECT * FROM `prj_block` WHERE id = '".$fetch_prj1->bid."' AND status='1'");
                            $f_block_name = mysqli_fetch_object($block_name);
                            $block_name= $f_block_name->blockname;
                        $result2['block_name']=$block_name;
                            $gname = mysqli_query($con,"SELECT * FROM `prj_gpanchayat` WHERE id = '".$fetch_prj1->gid."'AND status='1'");
                            $f_gp_name = mysqli_fetch_object($gname);
                            $gp_name= $f_gp_name->gpname;
                        $result2['gp_name']=$gp_name;
                            $vname = mysqli_query($con,"SELECT * FROM `prj_village` WHERE id = '".$fetch_prj1->vid."'AND status='1'");
                            $f_v_name = mysqli_fetch_object($vname);
                            $village_name= $f_v_name->villagename;
                        $result2['village_name']=$village_name;
                        $result2['habitatname']=$fetch_prj1->habitatname;
                        $result2['qty']=$fetch_prj1->qty;
                            $assign_dt = $fetch_prj1->initial_month;
                        $result2['assign_dt']=$assign_dt;
                        $mode = mysqli_query($con,"SELECT * FROM `prj_valuation` WHERE `project_id`='$fetch_prj1->xid' AND `subprj_id` = '$fetch_prj1->yid'");
                                if(mysqli_num_rows($mode)>0)
                                {
                                    $fetch_mode = mysqli_fetch_object($mode);
                                        if($fetch_mode->main_time != '')
                                    {
                                     $duration = $fetch_mode->main_time;
                                    }
                                    else{
                                    $duration = 0;
                                    }

                                }
                                else{
                                    $mode_alt = mysqli_query($con,"SELECT * FROM main_valuation_add WHERE `project_id`='$fetch_prj1->xid' AND `subproject_id` = '$fetch_prj1->yid' AND status = '1'");
                                
                                    if(mysqli_num_rows($mode_alt)>0)
                                    {
                                        
                                        $fetch_mode = mysqli_fetch_object($mode_alt);
                                        if($fetch_mode->cmc_per != '')
                                        {
                                            
                                        $duration = $fetch_mode->cmc_per;
                                        }
                                        else{
                                        $duration = 0;
                                        }
                                    }
                                    else{
                                        
                                    $duration = 0;
                                    }
                                }
                                $last = mysqli_query($con,"SELECT * FROM `main_prj_add` WHERE `project_id` ='$fetch_prj1->xid' AND `subprj_id`='$fetch_prj1->yid' AND `habitatname`='$fetch_prj1->habitatname'");
                                if(mysqli_num_rows($last) > 0)
                                {    
                                                
                                    $fetch_last = mysqli_fetch_object($last);
                                    $last_date = $fetch_last->start_date ;
                                    $last_dt = $fetch_last->start_date;
                                }
                                else{
                          
                                    $last_dt = '0000-00-00';
                                     $last_date = '0000-00-00';
                                 }
                                if($last_date != '0000-00-00')
                                {
                                $date = new DateTime($last_date);
                                    $date->modify('+'.$duration.'Year');
                                    $last_dur = $date->format('Y-m-d');
                                $weekdate = $fetch_prj1->initial_month;
                                $today_date = date('Y-m-d');
                                if($today_date > $last_dur)
                                {
                                $query_update = mysqli_query($con,"UPDATE  main_test SET `validity_status` = '0' WHERE `assign_person`='$fetch_prj1->assign_person' AND `project_id`='$fetch_prj1->xid' AND `subp_id` = '$fetch_prj1->yid' AND `habitat` ='$fetch_prj1->habitatname' AND `status` = '1'");
                                                        }
                                }
                                else{
                                    $last_dur = '0000-00-00';
                                    $weekdate = $fetch_prj1->initial_month;
                                    $query_update = mysqli_query($con,"UPDATE  main_test SET `validity_status` = '0' WHERE `assign_person`='$fetch_prj1->assign_person' AND `project_id`='$fetch_prj1->xid' AND `subp_id` = '$fetch_prj1->yid' AND `habitat` ='$fetch_prj1->habitatname' AND `status` = '1'");
        
        
                                }
                                   $arr_date = array();
                                    while ($weekdate <= $last_dur) {

                                        if( $fetch_prj1->xmode == 'Daily')
                                        {
                                    
                                        $weekdays= new DateTime($weekdate);
                                        $weekdays->modify('+1day');
                                        $next_day = $weekdays->format('Y-m-d');
                                        $arr_date[]=$next_day;
                                    $weekdate = $next_day;
                                        }
                                    
                                        else if($fetch_prj1->xmode == 'Weekly')
                                        { 
                                            // echo "123";
                                        
                                        $weekdays= new DateTime($weekdate);
                                        $weekdays->modify('+7day');
                                            $next_day = $weekdays->format('Y-m-d');
                                            $arr_date[]=$next_day;
                                            $weekdate = $next_day;
                                    
                                        }
                                        else if($fetch_prj1->xmode == 'Monthly')
                                        {
                                            
                                    $weekdays= new DateTime($weekdate);
                                        $weekdays->modify('+1month');
                                            $next_day = $weekdays->format('Y-m-d');
                                            $arr_date[]=$next_day;
                                        $weekdate = $next_day;
                                        }
                                        else if($fetch_prj1->xmode == 'Quaterly')
                                        {
                                        $weekdays= new DateTime($weekdate);
                                        $weekdays->modify('+3month');
                                            $next_day = $weekdays->format('Y-m-d');
                                            $arr_date[]=$next_day;
                                            $weekdate = $next_day;
                                        }
                                        else if($fetch_prj1->xmode == 'Half Yearly')
                                        {
                                        $weekdays= new DateTime($weekdate);
                                        $weekdays->modify('+6month');
                                            $next_day = $weekdays->format('Y-m-d');
                                            $arr_date[]=$next_day;
                                            $weekdate = $next_day;
                                        }
                                        else if($fetch_prj1->xmode == 'Yearly')
                                        {
                                        $weekdays= new DateTime($weekdate);
                                        $weekdays->modify('+12month');
                                            $next_day = $weekdays->format('Y-m-d');
                                            $arr_date[]=$next_day;
                                            $weekdate = $next_day;
                                        }
                                        else{
                                        
                                        $weekdate = 0;
                                        }
                                        
                                    }
                                    $today_date =date('Y-m-d');
                                        $time_comp = array();
                                        $next_day = array();
                                        if(!empty($arr_date))
                                        {
                                        foreach($arr_date as $date)
                                        {
                                        // echo $date;
                                        // echo $today_date;
                                        if($date < $today_date)
                                        {
                                            $time_comp[] = $date;

                                        }
                                        else{
                                            $next_day[] = $date;
                                        }
                                        
                                        }
                                        if(!empty($next_day))
                                        {
                                        $scedule_date = array_values($next_day)[0];
                                        }
                                        else if(!empty($time_comp))
                                        {
                                        $last_date = array_values($time_comp)[0];
                                        }
                                        }
                                        else{
                                        
                                        $scedule_date = 0;
                                        $last_date = '0000-00-00';
                                        }
                                        $last = end($time_comp);
                                        if($last_date != '0000-00-00')
                                        {
                                            $peroid_complete=count($time_comp);
                                        }
                                        else{
                                            $peroid_complete="";
                                        }
                                    $result2['peroid_complete']=$peroid_complete;
                                        if($last_date != '0000-00-00')
                                        { 
                                            if( $scedule_date != 0)
                                            {
                                                $schedule_date= $scedule = $scedule_date ;
                                            }else{
                                                $schedule_date=""; 
                                            }
                                        }
                                        else{
                                            $schedule_date="";
                                        }
                                    $result2['schedule_date']=$schedule_date;
                                        if($last_date != '0000-00-00')
                                        {
                                            $test_status = mysqli_query($con,"SELECT `testing_status` FROM `main_test_report` WHERE `scedule_date`<='$scedule' AND `status`='1' AND `unique_id` = '$fetch_prj1->zunique' ORDER BY id ");
                                            
                                            if(mysqli_num_rows($test_status)>0)
                                            {
                                                while($fetch_status = mysqli_fetch_object($test_status))
                                                {
                                                $status_date[]=$fetch_status->testing_status;
                                                
                                                }
                                        
                                            if (in_array("Issue", $status_date))
                                                {
                                                    $test_status_info= "Issue";
                                                }
                                                else{
                                                    $test_status_info= "OK";
                                                }
                                                unset($status_date);
                                            }else{
                                                $test_status_info="";
                                            }
                                        }else{
                                                $test_status_info="";
                                        }
                                    $result2['test_status']=$test_status_info;
                                        if($last_date != '0000-00-00')
                                        {
                                            $person_id = mysqli_query($con,"SELECT * FROM `mstr_emp` WHERE `id`='$fetch_prj1->assign_person' AND `status`='1'");
                                            if(mysqli_num_rows($person_id)>0)
                                            {
                                            $person_name = mysqli_fetch_object($person_id);
                                            $assigned= $person_name->fullname;
                                            }
                                        }else{
                                            $assigned="";
                                        }
                                    $result2['assigned']=$assigned;
                                    if($last_date != '0000-00-00')
                                    {
                                       if (!in_array($user_id, $arr_admin)) {
                                            if($fetch_prj1->project_type == 'WTP')
                                            {
                                                $query = mysqli_query($con,"SELECT COUNT(*) as `num` from `main_test_report` where `status`='1' AND `unique_id` ='$fetch_prj1->zunique'AND `scedule_date`='$scedule_date'");
                                                $fetch_num = mysqli_fetch_object($query);
                                                $total = $fetch_num->num;
                                                    if($fetch_prj1->qty != $total)
                                                    {
                                                        $result2['testing_btn']="yes";
                                                    }else{
                                                        $result2['testing_btn']="no";
                                                    }
                                            }else{
                                                 $result2['testing_btn']="no";
                                            }
                                        }else{
                                            $result2['testing_btn']="no";
                                        }
                                    }else{
                                        $result2['testing_btn']="no";
                                    }
                                    if($last_date != '0000-00-00')
                                    {
                                        $result2['view_btn']="yes";
                                    }else{
                                        $result2['view_btn']="no";
                                    }
                                    if($last_date != '0000-00-00')
                                    {
                                       if (!in_array($user_id, $arr_admin)) {
                                            if($fetch_prj1->project_type == 'WTP')
                                            {
                                                $query_update = mysqli_query($con,"SELECT * from `main_test_report` where `status`='1' AND `unique_id` ='$fetch_prj1->zunique'");
                                                if(mysqli_num_rows($query_update)>0)
                                                {
                                                $result2['update_btn']="yes";
                                                }else{
                                                $result2['update_btn']="no";
                                                }
                                            }else{
                                                $result2['update_btn']="no";
                                            }
                                        }else{
                                            $result2['update_btn']="no";
                                        }
                                    }else{
                                        $result2['update_btn']="no";
                                    }
                                $result2['unique_id']=$fetch_prj1->zunique;
                                $result2['qty2']=$fetch_prj1->qty;
                                $result2['mode']=$fetch_prj1->mode;
                                $result2['p_id']=$fetch_prj1->xid;
                                $result2['s_id']=$fetch_prj1->yid;
                                $result2['habitat']=$fetch_prj1->habitatname;
                                $result2['weekdate']=$fetch_prj1->initial_month;
                                $result2['last_durtion']=$last_dur;
                                $result2['time_comp_data']=$time_comp;

                        array_push($response2,$result2);

                    }
                }

              


$result['status'] = "200";
$result['message'] = "Credential Matched.";
$result['assigned_by'] = $asigned_by;
$result['data_details'] = $response2;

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