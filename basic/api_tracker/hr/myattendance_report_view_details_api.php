<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");
 
include_once '../../config.php';
require_once('attendance_function_new.php');
// require_once('../attendance_function.php');
// ../../hr/attendance/

$data = json_decode(file_get_contents("php://input"));

if( !empty($data->user_id) && !empty($data->auth)){    

    $user_id = $data->user_id;
    $id = $data->view_id;
    $sdt = $data->sdt;
    $edt = $data->edt;
    $auth = $data->auth; 
    $detailsList=array();
    $fetchmatdata=array();
    $fetchapprv=array();
    $response=array();
    $response2=array();
    $response3=array();
    $response4=array();
    $response5=array();
    $response6=array();
    $response7=array();
    $response8=array();
    $response9=array();
    $response10=array();
    $response11=array();
    $response12=array();


    $sql1="SELECT * FROM mstr_emp WHERE id ='$user_id' AND auth_key ='$auth'";
    $result1 = mysqli_query($con,$sql1); 
    $count1= mysqli_num_rows($result1);
    if($count1 > 0){
      
          $ftch=mysqli_query($con,"SELECT * FROM hr_attendance_mstr WHERE mstr_emp_id='$id' AND pdate BETWEEN '$sdt' AND '$edt' AND status='1'GROUP BY pdate");
          $ftchrw=mysqli_num_rows($ftch);
          $empdtl = mysqli_query($con,"SELECT mstr_ref_id FROM mstr_emp WHERE id='$id'");
          $res = mysqli_fetch_object($empdtl);
          $m_ref = $res->mstr_ref_id;
          if($m_ref == 0){
          $ftchempdtl = mysqli_query($con,"SELECT x.fullname,y.employee_id FROM mstr_emp x, hr_employee_service_register y WHERE x.id=y.emp_name AND x.id='$id'");
          }
          else{
          $ftchempdtl = mysqli_query($con,"SELECT x.fullname, y.employee_id FROM mstr_emp x, hr_employee_service_register y WHERE x.mstr_ref_id=y.ref_id AND y.ref_id='$m_ref'");
            }

          $fetchnamers=mysqli_fetch_object($ftchempdtl);


          $result5['fullname']= $fetchnamers->fullname;
          $result5['employee_id']= $fetchnamers->employee_id;
          array_push($response5,$result5);


          $lcdcnt = 0;
          $egdcnt = 0;
          $i=0;
          $days=1;
          while($row=mysqli_fetch_array($ftch))// Here this loop is used to iterate All dates in a month.
          {
            $i++;
            $days++;
            
            $newDate = $row['pdate']; 
            $emp_id = $row['mstr_emp_id'];
            $srvc_id = $row['srvc_reg_id']; 
            $loc_id = $row['loc_id'];
            $loc_type = $row['loc_type']; 
             
            //--------------------OT & Without OT
            // $otQry = "SELECT b.otornot FROM mstr_emp a, hr_employee_service_register b WHERE a.id='$mstr_id' AND ((a.mstr_ref_id='0' AND a.id=b.emp_name) OR  (a.mstr_ref_id<>'0' AND a.mstr_ref_id=b.ref_id))";
            $otQry = "SELECT c.otornot FROM mstr_emp a, hr_employee_service_register b, hr_assignment_promotion_archive_new c WHERE a.id='$id' AND ((a.mstr_ref_id='0' AND a.id=b.emp_name) OR  (a.mstr_ref_id<>'0' AND a.mstr_ref_id=b.ref_id)) AND b.id=c.row_id AND c.from_dt<='$newDate' AND c.status_action='1' ORDER BY c.id DESC LIMIT 1";
            $otQry = mysqli_query($con, $otQry);
            $otQry = mysqli_fetch_object($otQry);
            $otornot = $otQry->otornot;
            if($otornot=='0' && $loc_type=='fact'){
              $loc_type = 'office';
            }
            //--------------------OT & Without OT

          $result3['newdate']= $newDate;
          array_push($response2,$result3);


// ******************* New Code (SANJAY 29-07-2024)
if($newDate >= '2024-08-01'){
   $ftchattend_exist = mysqli_query($con,"SELECT loc_type,loc_id,p_in_time,m_in_time,od_in_time,od_in_type,in_app_status FROM hr_attendance_mstr WHERE mstr_emp_id='$id' AND pdate='$newDate'");
   $ftchattend_existrws = mysqli_num_rows($ftchattend_exist);
   $ftchattend_vls = mysqli_fetch_object($ftchattend_exist);
   $p_in_times = $ftchattend_vls->p_in_time;
   $m_in_times = $ftchattend_vls->m_in_time;
   $od_in_times = $ftchattend_vls->od_in_time;
   $inTms = explode(' ', $od_in_times);
   $od_in_times = $inTms[1];
   $in_app_statuss = $ftchattend_vls->in_app_status;
   if($ftchattend_existrws>0)
   {
      $l_type = $ftchattend_vls->loc_type;
      $l_ids = $ftchattend_vls->loc_id;
      $years = date('Y', strtotime($newDate)); 
      $months = date('m',strtotime($newDate));
      $unique_ids = $l_ids.'-'.$l_type.'-'.$years.'-'.$months;
      // echo 'unique_ids :- '.$unique_ids.'---'.$id;
      //Checking for attendance processed record.
      
      $attdata = checkattendance($con,$years,$months,$id);
      //  echo '<pre>';
      //  print_r($attdata);
      
      
      if($attdata[0] > 0)
      {
         $inTimeQry_a = "SELECT att_in_time FROM attendance_status WHERE mstr_emp_id='$id' AND att_date='$newDate'";
         $inTimeQry_b = mysqli_query($con, $inTimeQry_a);
         $inTimeQry = mysqli_fetch_object($inTimeQry_b);
        //  echo $att_in_time = $inTimeQry->att_in_time;
         if($att_in_time=='' || $att_in_time==NULL){
             $inTimes = '00:00:00';
             if(($p_in_times!='00:00:00' && ($in_app_statuss == '1' || $in_app_statuss == '3')) && ($m_in_times!='00:00:00' && $in_app_statuss == '3') && ($od_in_times!='00:00:00' && $od_in_times!=NULL)){
                $inTimes = MIN($p_in_times, $m_in_times, $od_in_times);
             }
             if(($p_in_times!='00:00:00' && ($in_app_statuss == '1' || $in_app_statuss == '4')) && ($m_in_times=='00:00:00' || ($m_in_times!='00:00:00' && $in_app_statuss != '3')) && ($od_in_times=='00:00:00' || $od_in_times==NULL)){
                   $inTimes = $p_in_times;
             }
             if(($p_in_times!='00:00:00' && ($in_app_statuss == '1' || $in_app_statuss == '3')) && ($m_in_times!='00:00:00' && $in_app_statuss == '3') && ($od_in_times=='00:00:00' || $od_in_times==NULL)){
                   $inTimes = MIN($p_in_times, $m_in_times);
             }
             if(($p_in_times!='00:00:00' && $in_app_statuss == '1') && ($m_in_times=='00:00:00' || ($m_in_times!='00:00:00' && $in_app_statuss != '3')) && ($od_in_times!='00:00:00' && $od_in_times!=NULL)){
                   $inTimes = MIN($p_in_times, $od_in_times);
             }
             if($p_in_times=='00:00:00' && ($m_in_times!='00:00:00' && $in_app_statuss == '3') && ($od_in_times!='00:00:00' && $od_in_times!=NULL)){
                   $inTimes = MIN($m_in_times, $od_in_times);
             }
             if($p_in_times=='00:00:00' && ($m_in_times!='00:00:00' && $in_app_statuss == '3') && ($od_in_times=='00:00:00' || $od_in_times==NULL)){
                   $inTimes = $m_in_times;
             }
             if($p_in_times=='00:00:00' && ($m_in_times=='00:00:00' || ($m_in_times!='00:00:00' && $in_app_statuss == '3')) && ($od_in_times!='00:00:00' && $od_in_times!=NULL)){
                   $inTimes = $od_in_times;
             }
             if($p_in_times=='00:00:00' && ($m_in_times=='00:00:00' || ($m_in_times!='00:00:00' && $in_app_statuss == '3')) && ($od_in_times=='00:00:00' || $od_in_times==NULL)){
                   $inTimes = $m_in_times;
             }
             // will add corrent month time...
            //  echo $inTimes;
             $result4['oin']=$inTimes;
         }
      }else{
      
        $inTimes = '00:00:00';
         if(($p_in_times!='00:00:00' && ($in_app_statuss == '1' || $in_app_statuss == '3')) && ($m_in_times!='00:00:00' && $in_app_statuss == '3') && ($od_in_times!='00:00:00' && $od_in_times!=NULL)){
            $inTimes = MIN($p_in_times, $m_in_times, $od_in_times);
         }
         if(($p_in_times!='00:00:00' && ($in_app_statuss == '1' || $in_app_statuss == '4')) && ($m_in_times=='00:00:00' || ($m_in_times!='00:00:00' && $in_app_statuss != '3')) && ($od_in_times=='00:00:00' || $od_in_times==NULL)){
               $inTimes = $p_in_times;
         }
         if(($p_in_times!='00:00:00' && ($in_app_statuss == '1' || $in_app_statuss == '3')) && ($m_in_times!='00:00:00' && $in_app_statuss == '3') && ($od_in_times=='00:00:00' || $od_in_times==NULL)){
               $inTimes = MIN($p_in_times, $m_in_times);
         }
         if(($p_in_times!='00:00:00' && $in_app_statuss == '1') && ($m_in_times=='00:00:00' || ($m_in_times!='00:00:00' && $in_app_statuss != '3')) && ($od_in_times!='00:00:00' && $od_in_times!=NULL)){
               $inTimes = MIN($p_in_times, $od_in_times);
         }
         if($p_in_times=='00:00:00' && ($m_in_times!='00:00:00' && $in_app_statuss == '3') && ($od_in_times!='00:00:00' && $od_in_times!=NULL)){
               $inTimes = MIN($m_in_times, $od_in_times);
         }
         if($p_in_times=='00:00:00' && ($m_in_times!='00:00:00' && $in_app_statuss == '3') && ($od_in_times=='00:00:00' || $od_in_times==NULL)){
               $inTimes = $m_in_times;
         }
         if($p_in_times=='00:00:00' && ($m_in_times=='00:00:00' || ($m_in_times!='00:00:00' && $in_app_statuss == '3')) && ($od_in_times!='00:00:00' && $od_in_times!=NULL)){
               $inTimes = $od_in_times;
         }
         if($p_in_times=='00:00:00' && ($m_in_times=='00:00:00' || ($m_in_times!='00:00:00' && $in_app_statuss == '3')) && ($od_in_times=='00:00:00' || $od_in_times==NULL)){
               $inTimes = $m_in_times;
         }
         // will add corrent month time...
        //  echo $inTimes;
         $result4['oin']=$inTimes;
      }
   }
}else{

          //**************** */
          if($loc_type == 'office')
          {
          $ftchtm = mysqli_query($con,"SELECT in_time FROM hr_timing WHERE office='$loc_id' AND dated < '$newDate' ORDER BY dated DESC LIMIT 1");
          $ftchtmrs = mysqli_fetch_object($ftchtm);
          $mstrin = $ftchtmrs->in_time;
          $mstrin2 =date('H:i:s',strtotime($mstrin));
          //echo $row['p_in_time'];
                if($row['f_in_time'] != '0000-00-00 00:00:00' )
                {
                    //echo 'hi';
                    $fptm=$row['f_in_time'];
                        $oin=date('H:i:s',strtotime($fptm));
                        $result4['oin']=$oin;
                }
              else if($row['p_in_time'] != '00:00:00' && $row['p_in_time']==$mstrin2)
                    {
                  //echo 'hlo';
                        $ptm=$row['p_in_time'];
                        $oin=date('H:i:s',strtotime($ptm));
                        $result4['oin']=$oin;
              
                      }
                else if($row['p_in_time'] != '00:00:00' && $row['p_in_time']>$mstrin2)
                      {
                      //echo 'df';
                          $chkod = mysqli_query($con,"SELECT id FROM hr_outstation_duty WHERE p_name = '$emp_id' AND od_status='Approved' AND ((od_type='Onduty' AND date(intime)='$newDate' AND ofc_intime='Before') OR (od_type='Outstation Duty' AND date(outtime)='$newDate' AND ofc_outtime='Before'))");
                          $chkodrw = mysqli_num_rows($chkod);
                          if($chkodrw>0)
                            {
                    
                              $oin =$mstrin2;
                                $result4['oin']=$oin;
                  
                              }
                          else{
                              $ptm=$row['p_in_time'];
                              $oin=date('H:i:s',strtotime($ptm));
                                $result4['oin']=$oin;
                                }
              
              
                      }
                else if($row['p_in_time'] != '00:00:00' && $row['p_in_time']<$mstrin2)
                      {
                    //echo 'gh';
                          $ptm=$row['p_in_time'];
                          $oin=date('H:i:s',strtotime($ptm));
                          $result4['oin']=$oin;
                      }
                else if($row['m_in_time'] != '00:00:00' && $row['m_in_time']==$mstrin2)
                      {
                    //echo 'kl';
                          $mtm=$row['m_in_time'];
                          $oin=date('H:i:s',strtotime($mtm));
                          $result4['oin']=$oin;
                      } 
                else if($row['m_in_time'] != '00:00:00' && $row['m_in_time']>$mstrin2)
                      {
                    //echo 'jk';
              
                          $chkodmin = mysqli_query($con,"SELECT id FROM hr_outstation_duty WHERE '$newDate' BETWEEN intime AND outtime AND ofc_intime='Before' AND od_status='Approved' and p_name = '$emp_id'");
                          $chkodminrw = mysqli_num_rows($chkodmin);
                          if($chkodminrw>0)
                            {
                  
                                $oin =$mstrin2;
                                $result4['oin']=$oin;
                              }
                          else{
                              $mtm=$row['m_in_time'];
                              $oin=date('H:i:s',strtotime($mtm));
                              $result4['oin']=$oin;
                              }

                          }
                else if($row['m_in_time'] != '00:00:00' && $row['m_in_time']<$mstrin2)
                          {
                  // echo 'lm';
                            $mtm=$row['m_in_time'];
                            $oin=date('H:i:s',strtotime($mtm));
                              $result4['oin']=$oin;
                            }

                // New Added
                else if($row['od_in_time'] != '0000-00-00 00:00:00')
                {
                  $ptm=$row['od_in_time'];
                  $join=date('H:i:s',strtotime($ptm));
                  $result4['oin']=$oin;
                }
                // New Added


                else if($row['f_in_time'] == '0000-00-00 00:00:00' && $row['p_in_time'] == '00:00:00' && $row['m_in_time'] == '00:00:00')
                      {
                        $onodexist = mysqli_query($con,"SELECT date(`intime`) AS pdate FROM `hr_outstation_duty` WHERE date(`intime`)='$newDate' AND `od_type`='Onduty' AND `ofc_intime`='Before' AND `ofc_outtime`='After' AND `p_name`='$emp_id' 
                        AND DAYNAME(`intime`) not in ('Sunday') 
                        AND date(`intime`) NOT IN (SELECT x.`dated` FROM `hr_common_holidays` x,`hr_holidays` y WHERE x.`unique_id`=y.`unique_id` AND y.`office`='$loc_id' AND y.`year`='$year') 
                        AND date(`intime`) NOT IN (SELECT j.`dated` FROM `hr_addional_holidays` j, `hr_holidays` k WHERE j.`holiday_id`=k.`id` AND k.`office`='$loc_id' AND k.`year`='$year')");
                      
                      $onodexist2 = mysqli_query($con,"SELECT date(p.intime) AS pdate FROM hr_outstation_duty p WHERE date(p.intime)='$newDate' AND p.od_type='Onduty' AND p.ofc_intime='Before' AND TIME(p.outtime)>(SELECT STR_TO_DATE(in_time, '%l:%i %p') FROM hr_timing WHERE office='$loc_id' AND dated < date(p.intime) ORDER BY dated DESC LIMIT 1 ) AND TIME(p.outtime)<(SELECT STR_TO_DATE(out_time, '%l:%i %p') FROM hr_timing WHERE office='$loc_id' AND dated < date(p.intime) ORDER BY dated DESC LIMIT 1 ) AND p_name='$emp_id' 
    
                      AND DAYNAME(intime) not in ('Sunday') 
                      AND date(intime) NOT IN (SELECT x.dated FROM hr_common_holidays x,hr_holidays y WHERE x.unique_id=y.unique_id AND y.office='$loc_id' AND y.year='$year') 
                      AND date(intime) NOT IN (SELECT j.dated FROM hr_addional_holidays j, hr_holidays k WHERE j.holiday_id=k.id AND k.office='$loc_id' AND k.year='$year')");
                    
                    
                        $onodexistrw = mysqli_num_rows($onodexist);
                        $onodexist2rw = mysqli_num_rows($onodexist2);
                        if($onodexistrw > 0 || $onodexist2rw >0)
                        {
                            $oin=$mstrin2;
                            $result4['oin']=$oin;
                            
                        }
                        else{ $oin='00:00:00';
                          $result4['oin']=$oin; }
                      }
                else {
                        $oin='00:00:00';
                        $result4['oin']=$oin;
                      }
          }
          else
          {
              $oin='00:00:00';
              $result4['oin']=$oin;
          }
    }


          //*****************/
            
            if($newDate >= '2024-08-01'){
              $ftchattend_exist = mysqli_query($con,"SELECT loc_type,loc_id,p_in_time,m_in_time,od_in_time FROM hr_attendance_mstr WHERE mstr_emp_id='$id' AND pdate='$newDate'");
              $ftchattend_existrws = mysqli_num_rows($ftchattend_exist);
              $ftchattend_vls = mysqli_fetch_object($ftchattend_exist);
              $p_in_times = $ftchattend_vls->p_in_time;
              $m_in_times = $ftchattend_vls->m_in_time;
              $od_in_times = $ftchattend_vls->od_in_time;
              $inTms = explode(' ', $od_in_times);
              $od_in_times = $inTms[1];
            }else{
              $p_in_times = "00:00:00";
              $m_in_times = "00:00:00";
              $od_in_times = "00:00:00";
            }
            // Biometric In-Time
            $result4['p_in_times']=$p_in_times;
            // Manual In-Time
            $result4['m_in_times']=$m_in_times;
            // OD In-Time
            $result4['od_in_times']=$od_in_times;

          //*****************/
           $result4['newdate']=$newDate;
          array_push($response4,$result4);

    if($newDate >= '2024-08-01'){
      $ftchattend_exist = mysqli_query($con,"SELECT loc_type,loc_id,p_out_time,m_out_time,od_out_time,od_out_type,out_app_status FROM hr_attendance_mstr WHERE mstr_emp_id='$id' AND pdate='$newDate'");
      $ftchattend_vls = mysqli_fetch_object($ftchattend_exist);
      $p_out_times = $ftchattend_vls->p_out_time;
      $m_out_times = $ftchattend_vls->m_out_time;
      $mOutTms = explode(' ', $m_out_times);
      $m_out_times = $mOutTms[1];
      $od_out_times = $ftchattend_vls->od_out_time;
      $outTms = explode(' ', $od_out_times);
      $od_out_times = $outTms[1];
      $out_app_statuss = $ftchattend_vls->out_app_status;

      $ftchattend_existrws = mysqli_num_rows($ftchattend_exist);
      if($ftchattend_existrws>0)
      {
          $l_type = $ftchattend_vls->loc_type;
          $l_ids = $ftchattend_vls->loc_id;
          $years = date('Y', strtotime($newDate)); 
          $months = date('m',strtotime($newDate));
          $unique_ids = $l_ids.'-'.$l_type.'-'.$years.'-'.$months;
          $attdata = checkattendance($con,$years,$months,$id);
          
          if($attdata[0] > 0)
          {
            $inTimeQry_a = "SELECT att_out_time FROM attendance_status WHERE mstr_emp_id='$id' AND att_date='$newDate'";
            $inTimeQry_b = mysqli_query($con, $inTimeQry_a);
            $inTimeQry = mysqli_fetch_object($inTimeQry_b);
            // echo $att_out_time = $inTimeQry->att_out_time;
            if($att_out_time=='' || $att_out_time==NULL){
                $outTimes = '00:00:00';
                if(($p_out_times!='00:00:00' && ($out_app_statuss == '1' || $out_app_statuss == '3')) && ($m_out_times!='00:00:00' && $out_app_statuss == '3') && ($od_out_times!='00:00:00' && $od_out_times!=NULL)){
                    $outTimes = MAX($p_out_times, $m_out_times, $od_out_times);
                }
                if(($p_out_times!='00:00:00' && ($out_app_statuss == '1' || $out_app_statuss == '4')) && ($m_out_times=='00:00:00' || ($m_out_times!='00:00:00' && $out_app_statuss != '3')) && ($od_out_times=='00:00:00' || $od_out_times==NULL)){
                      $outTimes = $p_out_times;
                }
                if(($p_out_times!='00:00:00' && ($out_app_statuss == '1' || $out_app_statuss == '3')) && ($m_out_times!='00:00:00' && $out_app_statuss == '3') && ($od_out_times=='00:00:00' || $od_out_times==NULL)){
                      $outTimes = MAX($p_out_times, $m_out_times);
                }
                if(($p_out_times!='00:00:00' && $out_app_statuss == '1') && ($m_out_times=='00:00:00' || ($m_out_times!='00:00:00' && $out_app_statuss != '3')) && ($od_out_times!='00:00:00' && $od_out_times!=NULL)){
                      $outTimes = MAX($p_out_times, $od_out_times);
                }
                if($p_out_times=='00:00:00' && ($m_out_times!='00:00:00' && $out_app_statuss == '3') && ($od_out_times!='00:00:00' && $od_out_times!=NULL)){
                      $outTimes = MAX($m_out_times, $od_out_times);
                }
                if($p_out_times=='00:00:00' && ($m_out_times!='00:00:00' && $out_app_statuss == '3') && ($od_out_times=='00:00:00' || $od_out_times==NULL)){
                      $outTimes = $m_out_times;
                }
                if($p_out_times=='00:00:00' && ($m_out_times=='00:00:00' || ($m_out_times!='00:00:00' && $out_app_statuss != '3')) && ($od_out_times!='00:00:00' && $od_out_times!=NULL)){
                      $outTimes = $od_out_times;
                }
                if($p_out_times=='00:00:00' && ($m_out_times=='00:00:00' || ($m_out_times!='00:00:00' && $out_app_statuss != '3')) && ($od_out_times=='00:00:00' || $od_out_times==NULL)){
                      $outTimes = '00:00:00';
                }
                // echo $outTimes;
                $result6['oout']=$outTimes;
            }
          }else{
          
            $outTimes = '00:00:00';
            if(($p_out_times!='00:00:00' && ($out_app_statuss == '1' || $out_app_statuss == '3')) && ($m_out_times!='00:00:00' && $out_app_statuss == '3') && ($od_out_times!='00:00:00' && $od_out_times!=NULL)){
                $outTimes = MAX($p_out_times, $m_out_times, $od_out_times);
            }
            if(($p_out_times!='00:00:00' && ($out_app_statuss == '1' || $out_app_statuss == '4')) && ($m_out_times=='00:00:00' || ($m_out_times!='00:00:00' && $out_app_statuss != '3')) && ($od_out_times=='00:00:00' || $od_out_times==NULL)){
                  $outTimes = $p_out_times;
            }
            if(($p_out_times!='00:00:00' && ($out_app_statuss == '1' || $out_app_statuss == '3')) && ($m_out_times!='00:00:00' && $out_app_statuss == '3') && ($od_out_times=='00:00:00' || $od_out_times==NULL)){
                  $outTimes = MAX($p_out_times, $m_out_times);
            }
            if(($p_out_times!='00:00:00' && $out_app_statuss == '1') && ($m_out_times=='00:00:00' || ($m_out_times!='00:00:00' && $out_app_statuss != '3')) && ($od_out_times!='00:00:00' && $od_out_times!=NULL)){
                  $outTimes = MAX($p_out_times, $od_out_times);
            }
            if($p_out_times=='00:00:00' && ($m_out_times!='00:00:00' && $out_app_statuss == '3') && ($od_out_times!='00:00:00' && $od_out_times!=NULL)){
                  $outTimes = MAX($m_out_times, $od_out_times);
            }
            if($p_out_times=='00:00:00' && ($m_out_times!='00:00:00' && $out_app_statuss == '3') && ($od_out_times=='00:00:00' || $od_out_times==NULL)){
                  $outTimes = $m_out_times;
            }
            if($p_out_times=='00:00:00' && ($m_out_times=='00:00:00' || ($m_out_times!='00:00:00' && $out_app_statuss != '3')) && ($od_out_times!='00:00:00' && $od_out_times!=NULL)){
                  $outTimes = $od_out_times;
            }
            if($p_out_times=='00:00:00' && ($m_out_times=='00:00:00' || ($m_out_times!='00:00:00' && $out_app_statuss != '3')) && ($od_out_times=='00:00:00' || $od_out_times==NULL)){
                  $outTimes = '00:00:00';
            }
            // echo $outTimes;
            $result6['oout']=$outTimes;
          }
      }
    }else{
      

          if($loc_type == 'office')
                 {
                     $ftchotm = mysqli_query($con,"SELECT out_time FROM hr_timing WHERE office='$loc_id' ORDER BY id DESC LIMIT 1");
                     $ftchotmrs = mysqli_fetch_object($ftchotm);
                     $mstrout=$ftchotmrs->out_time;
                     $mstrout2 =date('H:i:s',strtotime($mstrout));
                   if($row['in_app_status'] == '1' || $row['in_app_status'] == '3' )
                    {
                     //echo $row['p_out_time'].'<br>';
                     
                     //echo $mstrout2;
                     if($row['f_out_time'] != '0000-00-00 00:00:00' )
                    {
                      $fotm=$row['f_out_time'];
                      $oout=date('H:i:s',strtotime($fotm));
                      $result6['oout']=$oout;
         
                     } 
                     else if($row['p_out_time'] != '00:00:00' && $row['p_out_time']==$mstrout2 )
                     {
                               $potm=$row['p_out_time'];
                                 $oout=date('H:i:s',strtotime($potm));
                                 $result6['oout']=$oout;
                     }
                     else if($row['p_out_time'] != '00:00:00' && $row['p_out_time']<$mstrout2)
                       {
                         $chkodotm = mysqli_query($con,"SELECT id FROM hr_outstation_duty WHERE '$newDate'=DATE(outtime) AND ofc_outtime='After' AND od_status='Approved' and p_name = '$emp_id'");
                         $chkodotmrw = mysqli_num_rows($chkodotm);
                            if($chkodotmrw>0)
                               {
                                
                                 $oout =$mstrout2;
                                 $result6['oout']=$oout;
                             
                               }
                            else{
                                  
                                 $potm=$row['p_out_time'];
                                 $oout=date('H:i:s',strtotime($potm));
                                 $result6['oout']=$oout;
                                }
                         
                         
                       }
                     else if($row['p_out_time'] != '00:00:00' && $row['p_out_time']==$mstrout2)
                       {
                           
                         $potm=$row['p_out_time'];
                                 $oout=date('H:i:s',strtotime($potm));
                                 $result6['oout']=$oout;
                     }
                     else if($row['p_out_time'] != '00:00:00' && $row['p_out_time']>$mstrout2)
                       {
                           
                         $potm=$row['p_out_time'];
                                 $oout=date('H:i:s',strtotime($potm));
                                 $result6['oout']=$oout;
                     }
                     else if($row['m_out_time'] != '0000-00-00 00:00:00' && $row['m_out_time']==$mstrout2 && $row['out_app_status'] == '3')
                       {
                          
                          $motm=$row['m_out_time'];
                              $oout=date('H:i:s',strtotime($motm));
                              $result6['oout']=$oout;
                      }
                     else if($row['m_out_time'] != '0000-00-00 00:00:00' && $row['m_out_time']<$mstrout2 && $row['out_app_status'] == '3')
                        {
                         
                          $chkodmout = mysqli_query($con,"SELECT id FROM hr_outstation_duty WHERE '$newDate' BETWEEN intime AND outtime AND ofc_outtime='After' AND od_status='Approved' and p_name = '$emp_id'");
                         $chkodmoutrw = mysqli_num_rows($chkodmout);
                          if($chkodmoutrw>0)
                          {
                                 $oout =$mstrout2;
                                 $result6['oout']=$oout;
                          }
                          else{
                              $motm=$row['m_out_time'];
                              $oout=date('H:i:s',strtotime($motm));
                              $result6['oout']=$oout;
                              }
                          //echo 'hi';
         
                         }
                     else if($row['m_out_time'] != '0000-00-00 00:00:00' && $row['m_out_time']>$mstrout2 && $row['out_app_status'] == '3')
                       {
                          
                              $motm=$row['m_out_time'];
                              $oout=date('H:i:s',strtotime($motm));
                              $result6['oout']=$oout;
                     }
                     else if($row['p_out_time'] == '00:00:00' && $row['m_out_time'] == '0000-00-00 00:00:00')
                        {
                          
                         $chkodotm = mysqli_query($con,"SELECT id FROM hr_outstation_duty WHERE '$newDate'=DATE(intime) AND '$newDate'=DATE(outtime) AND ofc_outtime='After' AND od_status='Approved' and p_name = '$emp_id'");
                         $chkodotmrw = mysqli_num_rows($chkodotm);
                            if($chkodotmrw>0)
                               {
                                  $oout =$mstrout2;
                                 $result6['oout']=$oout;
                             
                               }
                            else{
                                 
                                 $potm=$row['p_out_time'];
                                 $oout=date('H:i:s',strtotime($potm));
                                 $result6['oout']=$oout;
                                }
                        }
                     else {
                         $oout='00:00:00';
                        $result6['oout']=$oout;
                       }
            
                 }

                                                
                // New Added
                else if($row['od_out_time'] != '0000-00-00 00:00:00')
                {
                  $ptm=$row['od_out_time'];
                  $join=date('H:i:s',strtotime($ptm));
                  $result6['oout']=$join;
                }
                // New Added


                   else
                    {
                       if($row['f_out_time'] == '0000-00-00 00:00:00' && $row['p_out_time'] == '00:00:00' && $row['m_out_time'] == '0000-00-00 00:00:00')
                                 {
                                   $onodexist = mysqli_query($con,"SELECT date(`intime`) AS pdate FROM `hr_outstation_duty` WHERE date(`intime`)='$newDate' AND `od_type`='Onduty' AND `ofc_intime`='Before' AND `ofc_outtime`='After' AND `p_name`='$emp_id' 
                                   AND DAYNAME(`intime`) not in ('Sunday') 
                                   AND date(`intime`) NOT IN (SELECT x.`dated` FROM `hr_common_holidays` x,`hr_holidays` y WHERE x.`unique_id`=y.`unique_id` AND y.`office`='$loc_id' AND y.`year`='$year') 
                                   AND date(`intime`) NOT IN (SELECT j.`dated` FROM `hr_addional_holidays` j, `hr_holidays` k WHERE j.`holiday_id`=k.`id` AND k.`office`='$loc_id' AND k.`year`='$year')");
                               
                                   $onodexistrw = mysqli_num_rows($onodexist);
                                   if($onodexistrw > 0)
                                   {
                                       $oout=$mstrout2;
                                       $result6['oout']=$oout;
                                   }
                                   else{ $oout='00:00:00';
                                         $result6['oout']=$oout; }
                                 }
                       else{
                           $oout='00:00:00';
                           $result6['oout']=$oout;
                       }
                     
                    }
                 }
                 else
                 {
                   $result6['oout']='00:00:00'; 
                 }
      }
                 $result6['newdate']=$newDate;

                 array_push($response6,$result6);

                 // biometric, manual & OD in-time rows added start
                  if($newDate >= '2024-08-01'){
                    $ftchattend_exist = mysqli_query($con,"SELECT loc_type,loc_id,p_out_time,m_out_time,od_out_time FROM hr_attendance_mstr WHERE mstr_emp_id='$id' AND pdate='$newDate'");
                    $ftchattend_vls = mysqli_fetch_object($ftchattend_exist);
                    $p_out_times = $ftchattend_vls->p_out_time;
                    $m_out_times = $ftchattend_vls->m_out_time;
                    $mOutTms = explode(' ', $m_out_times);
                    $m_out_times = $mOutTms[1];
                    $od_out_times = $ftchattend_vls->od_out_time;
                    $outTms = explode(' ', $od_out_times);
                    $od_out_times = $outTms[1];
                  }else{
                    $p_out_times = "00:00:00";
                    $m_out_times = "00:00:00";
                    $od_out_times = "00:00:00";
                  }
                  
                  $result6['p_out_times']=$p_out_times; // Biometric out-time
                  $result6['m_out_times']=$m_out_times; // Manual out-time
                  $result6['od_out_times']=$od_out_times; // OD out-time


                 if($loc_type == 'office')
                 {
                   $result7['latecome']=$row['latecome'];
                 }
                else
                 {
                    $result7['latecome']='00:00:00';
                 }
                 $result7['newdate']=$newDate;
                 array_push($response7,$result7);

                 if($loc_type == 'office')
                 {
                   $result12['earlyleave']=$row['earlyleave'];
                 }
                 else{
                  $result12['earlyleave']='00:00:00';
                 }
                 $result12['newdate']=$newDate;
                 array_push($response12,$result12);

                 if($loc_type == 'office')
                {
                   if($row['duration'] == '')
                    {
                      $result9['duration']='0Hrs 0Min';
                    }else{
                      $result9['duration']=$row['duration'];
                    }
                }
               else
               {
                   $result9['duration']='0Hrs 0Min';
               }
               $result9['newdate']=$newDate;
               array_push($response9,$result9);

               if($loc_type == 'office')
                    {
                       if($row['duration'] == '')
                        {
                         $result10['duration_od']='0Hrs 0Min';
                        }else{   
                        //Fetching OD in time...
                        $odin = mysqli_query($con,"SELECT TIME(intime) AS intime from hr_outstation_duty WHERE p_name='$emp_id' AND od_type='Onduty' AND TIME(intime)<(SELECT STR_TO_DATE(in_time, '%l:%i %p') as x FROM hr_timing WHERE office='$loc_id' AND dated<'$newDate' ORDER BY dated DESC LIMIT 1) AND DATE(intime)='$newDate'");
                        //echo "SELECT TIME(intime) from hr_outstation_duty WHERE p_name='$emp_id' AND od_type='Onduty' AND TIME(intime)<(SELECT STR_TO_DATE(in_time, '%l:%i %p') as x FROM hr_timing WHERE office='$loc_id' AND dated<'$newDate' ORDER BY dated DESC LIMIT 1) AND DATE(intinme)='$newDate'";
                        $odinrw = mysqli_num_rows($odin);
                        $odinrs = mysqli_fetch_object($odin);
                        $odout = mysqli_query($con,"SELECT TIME(outtime) AS outtime from hr_outstation_duty WHERE p_name='$emp_id' AND od_type='Onduty' AND TIME(outtime) > (SELECT STR_TO_DATE(out_time, '%l:%i %p') as x FROM hr_timing WHERE office='$loc_id' AND dated<'$newDate' ORDER BY dated DESC LIMIT 1) AND DATE(outtime)='$newDate'");
                        $odoutrw = mysqli_num_rows($odout);
                        $odoutrs = mysqli_fetch_object($odout);
                        //IN TIME
                        if($odinrw>0)
                         {
                          //echo 'hi';
                          $in = $odinrs->intime;
                         }
                       else{
                          $in = $oin;
                          }
                       //OUT TIME
                       if($odoutrw>0)
                        {
                          $out = $odoutrs->outtime;
                        }
                       else{
                          $out = $oout;
                        }
                      //Duration Calculation..
                      if($odinrw>0 || $odoutrw>0)
                       {
                         $outtmr = new DateTime($in);
                         $intmr = new DateTime($out);
                         $duration = $intmr ->diff($outtmr);
                         $durationr = $duration ->format('%h')." Hrs ".$duration->format('%i')." Min";
                         $result10['duration_od']=$durationr;
                       }
                      else
                       {
                        $result10['duration_od']='0Hrs 0Min';
                       }
         
                   } 
                    }else{
                      $result10['duration_od']='0Hrs 0Min';
                    }

                    // TR FOR DURATION WITH Over Time (OT)
                    // OverTime
                    if($newDate < '2024-08-01'){
                        $result10['otData']='0';
                    }else{
                        $dateWithEmpID = "SELECT over_time as otVls FROM hr_attendance_mstr WHERE pdate = '$newDate' AND mstr_emp_id = '$id' ";
                        $notHoliday = " AND loc_type = 'fact'
                        AND pdate NOT IN (SELECT x.dated FROM hr_common_holidays x, hr_holidays y WHERE x.unique_id=y.unique_id AND y.comm_app_status = '1' AND y.office='$l_id' AND y.year='$year')
                        AND pdate NOT IN (SELECT j.dated FROM hr_addional_holidays j, hr_holidays k WHERE j.unique_id=k.unique_id AND k.add_app_status = '1' AND k.office='$l_id' AND k.year='$year')";

                        // No Leave
                        $noLeave = "  AND pdate NOT IN (SELECT b.dated FROM hr_leave_app a, hr_chk_leave b WHERE a.unique_id=b.unique_id AND a.name='$id' AND b.dated = hr_attendance_mstr.pdate AND (b.fullday='fullday' OR b.first_half='1st_half' OR b.second_half='2nd_half') AND a.first_approve_status='1' AND (a.cncl_status='0' OR a.cncl_status='2'))";

                        // OT
                        $ot_qry = mysqli_query($con, "$dateWithEmpID AND over_time!='' $notHoliday $noLeave");
                        $otRows = mysqli_fetch_object($ot_qry);
                        $otData = $otRows->otVls;
                        if($otData==''){
                          $otData='0';
                        }
                        $result10['otData']=$otData;
                    }

                    $result10['newdate']=$newDate;
                    array_push($response10,$result10);

                    //status//
                    if($newDate >= '2024-08-01'){
                      $ftchattend_exist = mysqli_query($con,"SELECT loc_type,loc_id,srvc_reg_id FROM hr_attendance_mstr WHERE mstr_emp_id='$id' AND pdate='$newDate'");
                  
                      $ftchattend_existrws = mysqli_num_rows($ftchattend_exist);
                      if($ftchattend_existrws>0)
                      {
                        $ftchattend_vls = mysqli_fetch_object($ftchattend_exist);
                        $l_type = $ftchattend_vls->loc_type;
                        //--------------------OT & Without OT
                        // $otQry = "SELECT b.otornot FROM mstr_emp a, hr_employee_service_register b WHERE a.id='$id' AND ((a.mstr_ref_id='0' AND a.id=b.emp_name) OR  (a.mstr_ref_id<>'0' AND a.mstr_ref_id=b.ref_id))";
                        $otQry = "SELECT c.otornot FROM mstr_emp a, hr_employee_service_register b, hr_assignment_promotion_archive_new c WHERE a.id='$id' AND ((a.mstr_ref_id='0' AND a.id=b.emp_name) OR  (a.mstr_ref_id<>'0' AND a.mstr_ref_id=b.ref_id)) AND b.id=c.row_id AND c.from_dt<='$newDate' AND c.status_action='1' ORDER BY c.id DESC LIMIT 1";
                        $otQry_a = mysqli_query($con, $otQry);
                        $otQry_b = mysqli_fetch_object($otQry_a);
                        $otornot = $otQry_b->otornot;
                        if($otornot=='0' && $l_type=='fact'){
                            $l_type = 'office';
                        }
                        //--------------------OT & Without OT
                        $l_ids = $ftchattend_vls->loc_id;
                        $srvc_reg_id = $ftchattend_vls->srvc_reg_id;
                        $years = date('Y', strtotime($newDate)); 
                        $months = date('m',strtotime($newDate));
                        $unique_ids = $l_ids.'-'.$l_type.'-'.$years.'-'.$months;
                        $attdata = checkattendance($con,$years,$months,$id);
                        
                        if($attdata[0] > 0)
                        {
                            $qrystmnt = mysqli_query($con,"SELECT att_status FROM attendance_status WHERE mstr_emp_id='$id' AND att_date='$newDate' AND unique_id='$unique_ids'");
                            if(mysqli_num_rows($qrystmnt) == 0){
                                include('new_attendance_status.php');
                            }else{
                                $qrystmnt_vls = mysqli_fetch_object($qrystmnt);
                                $attStatus = $qrystmnt_vls->att_status;
                                $stsClr='';
                                if($attStatus=='P' || $attStatus=='P.'){
                                  $stsClr = "green";
                                }
                                if($attStatus=='A' || $attStatus=='A.'){
                                  $stsClr = "red";
                                }
                                if($attStatus=='SHL' || $attStatus=='SHL.'){
                                  $stsClr = "red";
                                }
                                if($attStatus=='H' || $attStatus=='H.'){
                                  $stsClr = "pink";
                                }
                                if($attStatus=='AH' || $attStatus=='AH.'){
                                  $stsClr = "pink";
                                }
                                if($attStatus=='FL' || $attStatus=='FL.'){
                                  $stsClr = "red";
                                }
                                if($attStatus=='FHL.SHA' || $attStatus=='FHL.SHA.'){
                                  $stsClr = "red";
                                }
                                if($attStatus=='P.FHL' || $attStatus=='P.FHL.'){
                                  $attStatus = '<b style="color:green;">P.</b> <b style="color:red;">FHL.</b>';
                                }
                                if($attStatus=='SHL.FHA' || $attStatus=='SHL.FHA.'){
                                  $stsClr = "red";
                                }
                                if($attStatus=='FHA.SHL' || $attStatus=='FHA.SHL.'){
                                  $stsClr = "red";
                                }
                                if($attStatus=='P.SHL' || $attStatus=='P.SHL.'){
                                  $attStatus = '<b style="color:green;">P.</b> <b style="color:red;">SHL.</b>';
                                }
                                if($attStatus=='P.SHL' || $attStatus=='P.SHL.'){
                                  $attStatus = '<b style="color:green;">P.</b> <b style="color:red;">SHL.</b>';
                                }
                                if($attStatus=='S' || $attStatus=='S.'){
                                  $stsClr = "Fuchsia";
                                }
                                if($attStatus=='OFF.OD' || $attStatus=='OFF.OD.' || $attStatus=='ON.OD.' || $attStatus=='OSD.'){
                                  $stsClr = "orange";
                                }
                                if($attStatus=='0.5P' || $attStatus=='1P' || $attStatus=='2P' || $attStatus=='3P'){
                                  $stsClr = "green";
                                }
                                if($attStatus=='S.0.5P' || $attStatus=='S.1P' || $attStatus=='S.2P' || $attStatus=='S.3P'){
                                  $stsClr = "green";
                                }
                                // echo '<span style="color:'.$stsClr.'"><b>'.$attStatus.'</b></span>';
                                $result11['status_msg']='AH.';
                            }
                        }else{
                            include('new_attendance_status.php');
                        }
                      }
                  }else{
                      // ************************* old attendance status start
                                  if(isset($loc_type) && ($loc_type == 'office' || $loc_type == 'fact'))
                                  {
                                    $year = date('Y',strtotime($newDate));
                                    //---------------------------------------Checking wheather the day is holiday or not.
                                      $holi = checkforHoliday($con,$newDate,$loc_id,$year);
                                    // echo $holi;
                                    //if($ftchhldyrs>0){echo $holiday = 'H'; }
                                    
                                    //---------------------------------------Checking wheather the day is sunday or not.
                                    $ConverDateTomatch = checkSunday($newDate);
                                    
                                    
                                    //---------------------------------------Checking wheather the day is Additional holiday or not.
                                    
                                    $adhldy = checkAdditionalholiday($con,$newDate,$loc_id,$year);
                                    
                                    
                                    //---------------------------------------Checking wheather the day is absent or present.
                                    //Checking wheather full leave exist or not...
                                    $ftchflrs = FullLeaveornot($con,$newDate,$emp_id);
                                  
                                    if($row['in_app_status'] == '0'){
                                          //Checking On Duty OD..
                                      $chkondutyod = mysqli_query($con,"SELECT COUNT(*) AS pod FROM hr_outstation_duty WHERE p_name = '$emp_id' AND od_type = 'Onduty' AND DATE(intime) = '$newDate' AND DATE(outtime) = '$newDate' AND ofc_intime='Before' AND ofc_outtime='After' AND od_status='Approved' AND outtime_status='Approved'");
                                      $chkondutyodrs = mysqli_fetch_object($chkondutyod);
                                      $pod = $chkondutyodrs->pod;
                                      if($newDate >='2024-08-01'){
                                        $od = ODPresentorNot($con,$newDate,$emp_id);
                                      }else{
                                        $od = ODPresentorNot_original($con,$newDate,$emp_id);
                                      }
                                    }
                                    if($row['in_app_status'] == '0' || $row['in_app_status'] == '2' || $row['in_app_status'] == '4' || $row['in_app_status'] == '5'){
                                        //Checking wheather Out Station Duty exist or not...
                                      
                                        // $od = ODPresentorNot($con,$newDate,$emp_id); // original code...

                                          if($newDate >='2024-08-01'){
                                            $od = ODPresentorNot($con,$newDate,$emp_id);
                                          }else{
                                            $od = ODPresentorNot_original($con,$newDate,$emp_id);
                                          }
                                        
                                        }
                                    else{
                                      
                                      //Checking On Duty OD..
                                      $chkondutyod = mysqli_query($con,"SELECT COUNT(*) AS pod FROM hr_outstation_duty WHERE p_name = '$emp_id' AND od_type = 'Onduty' AND DATE(intime) = '$newDate' AND DATE(outtime) = '$newDate' AND od_status='Approved' ");
                                      $chkondutyodrs = mysqli_fetch_object($chkondutyod);
                                      $pod = $chkondutyodrs->pod;
                                      
                                      //Checking wheather 1st half leave exist or not...
                                      $ftch1sthl = mysqli_query($con,"SELECT COUNT(*) AS fsthlf FROM hr_leave_app x, hr_chk_leave y WHERE  x.name='$emp_id' AND  '$newDate' BETWEEN x.from_date AND x.to_date AND x.unique_id=y.unique_id AND x.first_approve_status = '1' AND x.cncl_status <> '1' AND y.dated='$newDate' AND (y.first_half='1st_half' OR y.first_half='0.5')");
                                      $ftch1sthlrw = mysqli_fetch_object($ftch1sthl);
                                      $fhl = $ftch1sthlrw->fsthlf;
                                      
                                      //Checking wheather 2nd half leave exist or not...
                                      $ftch2ndhl = mysqli_query($con,"SELECT COUNT(*) AS scndhlf FROM hr_leave_app x, hr_chk_leave y WHERE  x.name='$emp_id' AND  '$newDate' BETWEEN x.from_date AND x.to_date AND x.unique_id=y.unique_id AND x.first_approve_status = '1' AND x.cncl_status <> '1' AND y.dated='$newDate' AND (y.second_half='2nd_half' OR y.second_half='0.5')");
                                      
                                      $ftch2ndhlrw = mysqli_fetch_object($ftch2ndhl);
                                      $shl = $ftch2ndhlrw->scndhlf;

                                      $ftchouttime = mysqli_query($con,"SELECT COUNT(*)AS hlfabs FROM hr_attendance_mstr x WHERE x.in_app_status IN ('1','3') 
              AND (x.out_app_status='0' || x.out_app_status='2') AND x.pdate = '$newDate' AND x.mstr_emp_id='$emp_id' 
              AND NOT EXISTS(SELECT z.* FROM hr_leave_app z, hr_chk_leave k WHERE z.unique_id=k.unique_id AND z.name='$emp_id' AND x.pdate BETWEEN z.from_date AND z.to_date AND z.first_approve_status = '1' AND z.cncl_status<>'1' AND k.dated=x.pdate AND k.cancel_status='0') 
              AND DAYNAME(x.pdate) not in ('Sunday') 
              AND NOT EXISTS(SELECT k.dated FROM hr_common_holidays k,hr_holidays l WHERE k.unique_id=l.unique_id AND l.office='$loc_id' AND l.year='$year' AND k.dated = x.pdate) 
              AND NOT EXISTS(SELECT m.dated FROM hr_addional_holidays m, hr_holidays n WHERE m.holiday_id=n.id AND n.office='$loc_id' AND n.year='$year' AND m.dated = x.pdate)
              AND NOT EXISTS(SELECT DATE(p.intime) AS oddate1 FROM hr_outstation_duty p WHERE p.p_name='$emp_id' AND p.od_type='Onduty' AND DATE(p.intime)=x.pdate AND p.ofc_intime='After' AND DATE(p.outtime)=x.pdate AND p.ofc_outtime='After' AND p.od_status= 'Approved')
              AND NOT EXISTS(SELECT DATE(q.intime) AS oddate2 FROM hr_outstation_duty q WHERE q.p_name='$emp_id' AND q.od_type='Outstation Duty' AND DATE(q.intime)=x.pdate AND q.ofc_intime='After' AND q.od_status= 'Approved')");
                                      $ftchouttimerw = mysqli_fetch_object($ftchouttime);
                                      $outnull = $ftchouttimerw->hlfabs;

                                      $ttlfulabsnt1 = mysqli_query($con,"SELECT x.pdate FROM hr_attendance_mstr x WHERE x.in_app_status IN ('1','3') 
              AND ((x.out_app_status='1' AND x.p_out_time < (SELECT STR_TO_DATE(from_time, '%l:%i %p') FROM hr_timing WHERE office='$loc_id' AND dated < x.pdate ORDER BY dated DESC LIMIT 1 )) OR (x.out_app_status='3' AND TIME(x.m_out_time) < (SELECT STR_TO_DATE(from_time, '%l:%i %p') FROM hr_timing WHERE office='$loc_id' AND dated < x.pdate ORDER BY dated DESC LIMIT 1 ))) AND x.pdate = '$newDate' AND x.mstr_emp_id='$emp_id'
              AND NOT EXISTS(SELECT y.dated FROM hr_leave_app z, hr_chk_leave y WHERE z.unique_id=y.unique_id AND x.pdate BETWEEN z.from_date AND z.to_date AND z.name='$emp_id' AND z.first_approve_status = '1' AND z.cncl_status <> '1' AND y.`dated`=x.`pdate` AND (y.fullday='fullday' OR y.fullday='1'))
              AND DAYNAME(pdate) not in ('Sunday') 
              AND NOT EXISTS(SELECT k.dated FROM hr_common_holidays k,hr_holidays l WHERE k.unique_id=l.unique_id AND l.office='$loc_id' AND l.year='$year' AND k.dated = x.pdate) 
              AND NOT EXISTS(SELECT n.dated FROM hr_holidays m, hr_addional_holidays n WHERE m.id=n.holiday_id AND m.office='$loc_id' AND m.year='$year' AND n.dated = x.pdate)
              AND NOT EXISTS(SELECT DATE(p.intime) AS oddate1 FROM hr_outstation_duty p WHERE p.p_name='$emp_id' AND p.od_type='Onduty' AND DATE(p.intime)=x.pdate AND p.ofc_intime='After' AND DATE(p.outtime)=x.pdate AND p.`ofc_outtime`='Before' AND (TIME(p.`outtime`) > (SELECT STR_TO_DATE(`from_time`, '%l:%i %p') FROM `hr_timing` WHERE `office`='$loc_id' AND `dated` < x.`pdate` ORDER BY `dated` DESC LIMIT 1)) AND p.od_status= 'Approved')
              AND NOT EXISTS(SELECT DATE(q.intime) AS oddate2 FROM hr_outstation_duty q WHERE q.p_name='$emp_id' AND q.od_type='Outstation Duty' AND DATE(q.intime)=x.pdate AND q.ofc_intime='After' AND q.od_status= 'Approved')GROUP BY x.pdate");
                                        
                                      
                                      $ttlfulabsntrw = mysqli_num_rows($ttlfulabsnt1);
                          
                          //Total halfday deduction as per punch in after break time but not taken any first half leave... .
                              $ttlhlfabsntpin = mysqli_query($con,"SELECT x.pdate FROM hr_attendance_mstr x WHERE x.in_app_status IN ('1','3') 
              AND ((x.in_app_status='1' AND x.p_in_time > (SELECT STR_TO_DATE(from_time, '%l:%i %p') FROM hr_timing WHERE office='$loc_id' AND dated < x.pdate ORDER BY dated DESC LIMIT 1 ) 
              AND x.p_in_time < (SELECT SUBTIME(STR_TO_DATE(out_time, '%l:%i %p'),'01:00:00') FROM hr_timing WHERE office='$loc_id' AND dated < x.pdate ORDER BY dated DESC LIMIT 1 )) OR (x.in_app_status='3' AND x.m_in_time > (SELECT STR_TO_DATE(from_time, '%l:%i %p') FROM hr_timing WHERE office='$loc_id' AND dated < x.pdate ORDER BY dated DESC LIMIT 1 ) 
              AND x.m_in_time < (SELECT SUBTIME(STR_TO_DATE(out_time, '%l:%i %p'), '01:00:00') FROM hr_timing WHERE office='$loc_id' AND dated < x.pdate ORDER BY dated DESC LIMIT 1 ))) AND x.pdate='$newDate' AND x.mstr_emp_id='$emp_id' 
              AND NOT EXISTS(SELECT y.dated FROM hr_leave_app z, hr_chk_leave y WHERE z.unique_id=y.unique_id AND x.pdate BETWEEN z.from_date AND z.to_date AND z.name='$emp_id' AND z.first_approve_status = '1' AND z.cncl_status <> '1' AND y.dated=x.pdate AND (y.first_half='1st_half' OR y.second_half='0.5'))
              AND DAYNAME(pdate) NOT IN ('Sunday') 
              AND NOT EXISTS(SELECT k.dated FROM hr_common_holidays k,hr_holidays l WHERE k.unique_id=l.unique_id AND l.office='$loc_id' AND l.year='$year' AND k.dated = x.pdate) 
              AND NOT EXISTS(SELECT n.dated FROM hr_holidays m, hr_addional_holidays n WHERE m.id=n.holiday_id AND m.office='$loc_id' AND m.year='$year' AND n.dated = x.pdate)
              AND NOT EXISTS(SELECT DATE(p.intime) AS oddate1 FROM hr_outstation_duty p WHERE p.p_name='$emp_id' AND p.od_type='Onduty' AND DATE(p.intime)=x.pdate AND p.ofc_intime='Before' AND DATE(p.outtime)=x.pdate AND p.od_status= 'Approved')
              AND NOT EXISTS(SELECT DATE(q.intime) AS oddate2 FROM hr_outstation_duty q WHERE q.p_name='$emp_id' AND q.od_type='Outstation Duty' AND DATE(q.outtime)=x.pdate AND q.ofc_outtime='Before' AND (TIME(q.`outtime`) >= (SELECT STR_TO_DATE(`from_time`, '%l:%i %p') FROM `hr_timing` WHERE `office`='$loc_id' AND `dated` < x.`pdate` ORDER BY `dated` DESC LIMIT 1)) AND q.od_status= 'Approved')GROUP BY x.pdate");
                                        
                    
                                      $ttlhlfabsntpinrw = mysqli_num_rows($ttlhlfabsntpin);
                                      
                                      
                                      
                                      
                                      
                                      //Half day deduction for in time between 1 hr 10 minutes to 1:30 pm///
                      $halfdydctnin = mysqli_query($con,"SELECT x.pdate FROM hr_attendance_mstr x WHERE x.in_app_status IN ('1','3') AND ((x.in_app_status='1' AND x.p_in_time > (SELECT ADDTIME(STR_TO_DATE(in_time, '%l:%i %p'), '01:10:00') FROM hr_timing WHERE office='$loc_id' AND dated < x.pdate ORDER BY dated DESC LIMIT 1) AND x.p_in_time < (SELECT STR_TO_DATE(from_time, '%l:%i %p') FROM hr_timing WHERE office='$loc_id' AND dated < x.pdate ORDER BY dated DESC LIMIT 1 )) OR (x.in_app_status='3' AND x.m_in_time > (SELECT ADDTIME(STR_TO_DATE(in_time, '%l:%i %p'), '01:10:00') FROM hr_timing WHERE office='$loc_id' AND dated < x.pdate ORDER BY dated DESC LIMIT 1) AND x.m_in_time < (SELECT STR_TO_DATE(from_time, '%l:%i %p') FROM hr_timing WHERE office='$loc_id' AND dated < x.pdate ORDER BY dated DESC LIMIT 1 ))) AND x.pdate='$newDate' AND x.mstr_emp_id='$emp_id' AND NOT EXISTS(SELECT k.dated FROM hr_leave_app z, hr_chk_leave k WHERE z.unique_id=k.unique_id AND z.name='$emp_id' AND x.pdate BETWEEN z.from_date AND z.to_date AND k.dated=x.pdate AND z.cncl_status <> '1' AND (k.first_half='1st_half' OR k.first_half='0.5') AND z.first_approve_status='1') AND NOT EXISTS(SELECT DATE(k.intime) AS oddate1l FROM hr_outstation_duty k WHERE k.p_name='$emp_id' AND x.pdate=date(k.intime) AND k.ofc_intime = 'Before' AND k.od_status= 'Approved' AND k.od_type = 'Onduty') AND DAYNAME(pdate) NOT IN ('Sunday') AND NOT EXISTS(SELECT k.dated FROM hr_common_holidays k,hr_holidays l WHERE k.unique_id=l.unique_id AND l.office='$loc_id' AND l.year='$year' AND k.dated = x.pdate) AND NOT EXISTS(SELECT n.dated FROM hr_holidays m, hr_addional_holidays n WHERE m.id=n.holiday_id AND m.office='$loc_id' AND m.year='$year' AND n.dated = x.pdate) AND NOT EXISTS(SELECT DATE(q.intime) AS oddate2 FROM hr_outstation_duty q WHERE q.p_name='$emp_id' AND q.od_type='Outstation Duty' AND DATE(q.intime)=x.pdate AND q.ofc_outtime='Before' AND q.od_status= 'Approved')GROUP BY x.pdate");
                                    
                                      
                                      $halfdydctninrw = mysqli_num_rows($halfdydctnin);
                            
                  if($newDate >'2023-02-28'){
                            //Due to changes in query result may vary, thats why here two types of queries are used with date condition .  
                    //Half day deduction for out time between 1.30 pm to early 45 minutes..
                      $halfdydctnout = mysqli_query($con,"SELECT x.pdate FROM hr_attendance_mstr x WHERE x.in_app_status IN ('1','3') 
              AND (
              (x.out_app_status='1' AND x.p_out_time > (SELECT STR_TO_DATE(from_time, '%l:%i %p') FROM hr_timing WHERE office='$loc_id' AND dated < x.pdate ORDER BY dated DESC LIMIT 1) AND x.p_out_time < (SELECT (IF((SELECT COUNT(*) FROM hr_od WHERE office='$loc_id' AND dated = x.pdate GROUP BY dated) > 0, (SELECT SUBTIME(STR_TO_DATE(out_time, '%l:%i %p'),'01:10:00') FROM hr_od WHERE office='$loc_id' AND dated = x.pdate ),(SELECT SUBTIME(STR_TO_DATE(out_time, '%l:%i %p'),'01:10:00') FROM hr_timing WHERE office='$loc_id' AND dated < '$newDate' ORDER BY dated DESC LIMIT 1))) AS out_time)
              ) 
              OR 
              (x.out_app_status='3' AND TIME(x.m_out_time) > (SELECT STR_TO_DATE(from_time, '%l:%i %p') FROM hr_timing WHERE office='$loc_id' AND dated<x.pdate ORDER BY dated DESC LIMIT 1) AND TIME(x.m_out_time) < (SELECT (IF((SELECT COUNT(*) FROM hr_od WHERE office='$loc_id' AND dated = x.pdate GROUP BY dated) > 0, (SELECT SUBTIME(STR_TO_DATE(out_time, '%l:%i %p'),'01:10:00') FROM hr_od WHERE office='$loc_id' AND dated = x.pdate ),(SELECT SUBTIME(STR_TO_DATE(out_time, '%l:%i %p'),'01:10:00') FROM hr_timing WHERE office='$loc_id' AND dated < '$newDate' ORDER BY dated DESC LIMIT 1))) AS out_time)
              )
              ) AND x.pdate='$newDate' AND x.mstr_emp_id='$emp_id' 
              AND NOT EXISTS(SELECT y.dated FROM hr_leave_app z, hr_chk_leave y WHERE z.unique_id=y.unique_id AND x.pdate BETWEEN z.from_date AND z.to_date AND z.name='$emp_id' AND z.first_approve_status = '1' AND z.cncl_status<>'1' AND y.dated=x.pdate AND (y.second_half='2nd_half' OR y.second_half='0.5')) 
              AND DAYNAME(pdate) NOT IN ('Sunday') 
              AND NOT EXISTS(SELECT k.dated FROM hr_common_holidays k,hr_holidays l WHERE k.unique_id=l.unique_id AND l.office='$loc_id' AND l.year='$year' AND k.dated = x.pdate) 
              AND NOT EXISTS(SELECT n.dated FROM hr_holidays m, hr_addional_holidays n WHERE m.id=n.holiday_id AND m.office='$loc_id' AND m.year='$year' AND n.dated = x.pdate) 
              AND NOT EXISTS(SELECT DATE(p.intime) AS oddate1 FROM hr_outstation_duty p WHERE p.p_name='$emp_id' AND p.od_type='Onduty' AND DATE(p.intime)=x.pdate AND p.ofc_intime='After' AND DATE(p.outtime)=x.pdate AND p.ofc_outtime='After' AND p.od_status= 'Approved') 
              AND NOT EXISTS(SELECT DATE(q.intime) AS oddate2 FROM hr_outstation_duty q WHERE q.p_name='$emp_id' AND q.od_type='Outstation Duty' AND DATE(q.intime)=x.pdate AND q.ofc_intime='After' AND q.od_status= 'Approved')GROUP BY x.pdate");
                      }else{
                          $halfdydctnout = mysqli_query($con,"SELECT x.pdate FROM hr_attendance_mstr x WHERE x.in_app_status IN ('1','3') 
              AND (
              (x.out_app_status='1' AND x.p_out_time > (SELECT STR_TO_DATE(from_time, '%l:%i %p') FROM hr_timing WHERE office='$loc_id' AND dated < x.pdate ORDER BY dated DESC LIMIT 1) AND x.p_out_time < (SELECT SUBTIME(STR_TO_DATE(out_time, '%l:%i %p'),'01:10:00') FROM hr_timing WHERE office='$loc_id' AND dated < x.pdate ORDER BY dated DESC LIMIT 1 )
              ) 
              OR 
              (x.out_app_status='3' AND TIME(x.m_out_time) > (SELECT STR_TO_DATE(from_time, '%l:%i %p') FROM hr_timing WHERE office='$loc_id' AND dated<x.pdate ORDER BY dated DESC LIMIT 1) AND TIME(x.m_out_time) < (SELECT SUBTIME(STR_TO_DATE(out_time, '%l:%i %p'), '01:10:00') FROM hr_timing WHERE office='$loc_id' AND dated < x.pdate ORDER BY dated DESC LIMIT 1 )
              )
              ) AND x.pdate='$newDate' AND x.mstr_emp_id='$emp_id' 
              AND NOT EXISTS(SELECT y.dated FROM hr_leave_app z, hr_chk_leave y WHERE z.unique_id=y.unique_id AND x.pdate BETWEEN z.from_date AND z.to_date AND z.name='$emp_id' AND z.first_approve_status = '1' AND z.cncl_status<>'1' AND y.dated=x.pdate AND (y.second_half='2nd_half' OR y.second_half='0.5')) 
              AND DAYNAME(pdate) NOT IN ('Sunday') 
              AND NOT EXISTS(SELECT a.dated FROM hr_od a WHERE a.office='$loc_id' AND a.dated= x.pdate AND a.out_time < (SELECT STR_TO_DATE(out_time, '%l:%i %p') FROM hr_timing WHERE office='$loc_id' AND dated < x.pdate ORDER BY dated DESC LIMIT 1 ))
              AND NOT EXISTS(SELECT k.dated FROM hr_common_holidays k,hr_holidays l WHERE k.unique_id=l.unique_id AND l.office='$loc_id' AND l.year='$year' AND k.dated = x.pdate) 
              AND NOT EXISTS(SELECT n.dated FROM hr_holidays m, hr_addional_holidays n WHERE m.id=n.holiday_id AND m.office='$loc_id' AND m.year='$year' AND n.dated = x.pdate) 
              AND NOT EXISTS(SELECT DATE(p.intime) AS oddate1 FROM hr_outstation_duty p WHERE p.p_name='$emp_id' AND p.od_type='Onduty' AND DATE(p.intime)=x.pdate AND p.ofc_intime='After' AND DATE(p.outtime)=x.pdate AND p.ofc_outtime='After' AND p.od_status= 'Approved') 
              AND NOT EXISTS(SELECT DATE(q.intime) AS oddate2 FROM hr_outstation_duty q WHERE q.p_name='$emp_id' AND q.od_type='Outstation Duty' AND DATE(q.intime)=x.pdate AND q.ofc_intime='After' AND q.od_status= 'Approved')GROUP BY x.pdate");
                      }
                                      $halfdydctnoutrw = mysqli_num_rows($halfdydctnout);
                    
                                      }
                    
                                  //Checking for off duty.
                                  if($ConverDateTomatch == "sunday" || $holi>0 || $adhldy>0)
                                  {
                                      //Checking wheather Out Station Duty exist or not...
                                      $offoddtl = mysqli_query($con,"SELECT COUNT(*) AS offod FROM hr_outstation_duty WHERE ((date(intime)<='$newDate' AND outtime='0000-00-00 00:00:00') OR ('$newDate' BETWEEN date(intime) AND date(outtime))) AND od_type='Offduty' AND od_status='Approved' AND p_name='$emp_id'");
                                      $offoddtlrs = mysqli_fetch_object($offoddtl);
                                      $offod=$offoddtlrs->offod;
                                  }
                    //Late Come Early Go deduction status.......................................
                    
                    
                    //Late Come Count...
                    $ttlqry4 = mysqli_query($con,"SELECT x.pdate FROM hr_attendance_mstr x WHERE x.in_app_status IN ('1','3') AND ((x.in_app_status='1' AND x.p_in_time > (SELECT ADDTIME(STR_TO_DATE(in_time, '%l:%i %p'), '00:45:00') FROM hr_timing WHERE office='$loc_id' AND dated < x.pdate ORDER BY dated DESC LIMIT 1) AND x.p_in_time < (SELECT ADDTIME(STR_TO_DATE(in_time, '%l:%i %p'), '01:10:00') FROM hr_timing WHERE office='$loc_id' AND dated < x.pdate ORDER BY dated DESC LIMIT 1)) OR (x.in_app_status='3' AND x.m_in_time > (SELECT ADDTIME(STR_TO_DATE(in_time, '%l:%i %p'), '00:45:00') FROM hr_timing WHERE office='$loc_id' AND dated < x.pdate ORDER BY dated DESC LIMIT 1) AND x.m_in_time < (SELECT ADDTIME(STR_TO_DATE(in_time, '%l:%i %p'), '01:10:00') FROM hr_timing WHERE office='$loc_id' AND dated < x.pdate ORDER BY dated DESC LIMIT 1 ))) AND x.pdate='$newDate' AND x.mstr_emp_id='$emp_id' AND NOT EXISTS(SELECT k.dated FROM hr_leave_app z, hr_chk_leave k WHERE z.unique_id=k.unique_id AND z.name='$emp_id' AND x.pdate BETWEEN z.from_date AND z.to_date AND k.dated=x.pdate AND z.cncl_status <> '1' AND (k.first_half='1st_half' OR k.first_half='0.5') AND z.first_approve_status='1') AND NOT EXISTS(SELECT DATE(k.intime) AS oddate1l FROM hr_outstation_duty k WHERE k.p_name='$emp_id' AND x.pdate=date(k.intime) AND k.ofc_intime = 'Before' AND k.od_status= 'Approved' AND k.od_type = 'Onduty') AND DAYNAME(pdate) NOT IN ('Sunday') AND NOT EXISTS(SELECT k.dated FROM hr_common_holidays k,hr_holidays l WHERE k.unique_id=l.unique_id AND l.office='$loc_id' AND l.year='$year' AND k.dated = x.pdate) AND NOT EXISTS(SELECT n.dated FROM hr_holidays m, hr_addional_holidays n WHERE m.id=n.holiday_id AND m.office='$loc_id' AND m.year='$year' AND n.dated = x.pdate)");
                  
                    $latecmrw = mysqli_num_rows($ttlqry4);
                    
                    
                    
                    //Early Go Count......
                    $ttlfrtherly = mysqli_query($con,"SELECT x.pdate FROM hr_attendance_mstr x WHERE x.in_app_status IN('1','3') AND ((x.out_app_status='1' AND x.p_out_time > (SELECT SUBTIME(STR_TO_DATE(out_time, '%l:%i %p'),'01:10:00') FROM hr_timing WHERE office='$loc_id' AND dated < x.pdate ORDER BY dated DESC LIMIT 1) AND x.p_out_time < (SELECT SUBTIME(STR_TO_DATE(out_time, '%l:%i %p'),'00:45:00') FROM hr_timing WHERE office='$loc_id' AND dated < x.pdate ORDER BY dated DESC LIMIT 1 )) OR (x.out_app_status='3' AND TIME(x.m_out_time) > (SELECT SUBTIME(STR_TO_DATE(out_time, '%l:%i %p'),'01:10:00') FROM hr_timing WHERE office='$loc_id' AND dated < x.pdate ORDER BY dated DESC LIMIT 1) AND TIME(x.m_out_time) < (SELECT SUBTIME(STR_TO_DATE(out_time, '%l:%i %p'), '00:45:00') FROM hr_timing WHERE office='$loc_id' AND dated < x.pdate ORDER BY dated DESC LIMIT 1))) AND x.pdate='$newDate' AND x.mstr_emp_id='$emp_id' AND NOT EXISTS(SELECT y.dated FROM hr_leave_app z, hr_chk_leave y WHERE z.unique_id=y.unique_id AND x.pdate BETWEEN z.from_date AND z.to_date AND z.name='$emp_id' AND z.first_approve_status = '1' AND z.cncl_status <> '1' AND y.dated=x.pdate AND (y.second_half='2nd_half' OR y.second_half='0.5')) AND DAYNAME(pdate) NOT IN ('Sunday') AND NOT EXISTS(SELECT a.dated FROM hr_od a WHERE a.office='$loc_id' AND a.dated= x.pdate AND a.out_time < (SELECT STR_TO_DATE(out_time, '%l:%i %p') FROM hr_timing WHERE office='$loc_id' AND dated < x.pdate ORDER BY dated DESC LIMIT 1 )) AND NOT EXISTS(SELECT k.dated FROM hr_common_holidays k,hr_holidays l WHERE k.unique_id=l.unique_id AND l.office='$loc_id' AND l.year='$year' AND k.dated = x.pdate) AND NOT EXISTS(SELECT n.dated FROM hr_holidays m, hr_addional_holidays n WHERE m.id=n.holiday_id AND m.office='$loc_id' AND m.year='$year' AND n.dated = x.pdate) AND NOT EXISTS(SELECT DATE(p.intime) AS oddate1 FROM hr_outstation_duty p WHERE p.p_name='$emp_id' AND p.od_type='Onduty' AND DATE(p.intime)=x.pdate AND p.ofc_intime='After' AND DATE(p.outtime)=x.pdate AND p.ofc_outtime='After' AND p.od_status= 'Approved') AND NOT EXISTS(SELECT DATE(q.intime) AS oddate2 FROM hr_outstation_duty q WHERE q.p_name='$emp_id' AND q.od_type='Outstation Duty' AND DATE(q.intime)=x.pdate AND q.ofc_intime='After' AND q.od_status= 'Approved')GROUP BY x.pdate");
                    
                    $earlygorw = mysqli_num_rows($ttlfrtherly);
                      
                      
                    //Fullday deduction after office time punch in......
                        $flddctinaout = mysqli_query($con,"SELECT `pdate` FROM `hr_attendance_mstr` WHERE `in_app_status` IN ('1','3') AND `p_in_time` > (SELECT STR_TO_DATE(`out_time`, '%l:%i %p') FROM `hr_timing` WHERE `office`='$loc_id' AND `dated` < `hr_attendance_mstr`.`pdate` ORDER BY `dated` DESC LIMIT 1 ) AND `pdate` = '$newDate' AND `mstr_emp_id`='$emp_id'
                        AND DAYNAME(`pdate`) not in ('Sunday') 
                              AND `pdate` NOT IN (SELECT x.`dated` FROM `hr_common_holidays` x,`hr_holidays` y WHERE x.`unique_id`=y.`unique_id` AND y.`office`='$loc_id' AND y.`year`='$year') 
                              AND `pdate` NOT IN (SELECT j.`dated` FROM `hr_addional_holidays` j, `hr_holidays` k WHERE j.`holiday_id`=k.`id` AND k.`office`='$loc_id' AND k.`year`='$year') 
                              AND `pdate` NOT IN (SELECT date(p.`intime`) AS pdate FROM `hr_outstation_duty` p WHERE date(p.`intime`)= `hr_attendance_mstr`.`pdate` AND date(p.`outtime`)= `hr_attendance_mstr`.`pdate` AND p.`od_type`='Onduty' AND p.`ofc_intime`='Before' AND p.`ofc_outtime`='After' AND `p_name`='$emp_id' )
                              AND `pdate` NOT IN (SELECT date(p.`intime`) AS pdate FROM `hr_outstation_duty` p WHERE date(p.`outtime`)= `hr_attendance_mstr`.`pdate` AND p.`od_type`='Outstation Duty' AND p.`ofc_outtime`='After' AND `p_name`='$emp_id' )");
                                    
                          $flddctinaoutrw = mysqli_num_rows($flddctinaout);
                                    
                      
                    
                    
                    //Sunday or not..
                    //Holiday or not..
                    //Additional Holiday....
                  // echo $halfdydctnoutrw;
                    if($ConverDateTomatch == "sunday"){ 
                      $result11['status_msg']='S.';
                    if($offod>0){ $result11['status_msg']='OFF OD.'; }} 
                    else if($holi>0){ $result11['status_msg']='H.';
                    if($offod>0){  $result11['status_msg']='OFF OD.'; } }
                    else if($adhldy>0){ $result11['status_msg']='AH.'; 
                    if($offod>0){ $result11['status_msg']='OFF OD.';}}
                    //Absent or not....
                  // echo 'hi';
                    if($row['in_app_status'] == '0' || $row['in_app_status'] == '2' || $row['in_app_status'] == '4' || $row['in_app_status'] == '5'){
                        //echo 'hi';
                            if($pod > 0)
                            {
                              $result11['status_msg']='ON OD.';
                            }
                            else if($onodexist2rw > 0){
                              $result11['status_msg']='HD.';
                              }
                            else if($ftchflrs > 0)
                              {
                                $result11['status_msg']='FL.';                                
                              }
                            else if($od>0)
                              {
                                $result11['status_msg']='OSD.';
                              }
                            else if($onodexistrw >0)
                            {
                                $result11['status_msg']='ON OD.';
                            }
                            else if($ConverDateTomatch != "sunday" && $holi == 0 && $adhldy == 0)
                            {
                                $result11['status_msg']='A.';
                            }
                        
                      }
                    else{
                        if($newDate > '2023-04-30')
                        {
                          $outnullh =0;
                          $outnullf = $outnull;
                        }
                        else{
                            $outnullh = $outnull;
                            $outnullf = 0;
                        }
                        //echo 'hlo';
                        if($ftchflrs>0)
                              {
                                $result11['status_msg']='FL.';
                                
                              }
                        else if($ttlfulabsntrw > 0)
                            {
                                $result11['status_msg']='A.';
                            
                            }
                        else if($outnullh > 0 || $ttlhlfabsntpinrw > 0 || $halfdydctninrw > 0 || $halfdydctnoutrw > 0)
                            {
                                $sum = $outnullh + $ttlhlfabsntpinrw + $halfdydctninrw + $halfdydctnoutrw;
                                if($sum > 1)
                                  {   
                                  $result11['status_msg']='A.';
                                  }
                                else{
                                  $result11['status_msg']='HD.';
                                }
                            }
                        else if($ttlfulabsntrw > 0 || $outnullf >0 || $flddctinaoutrw>0 )
                            {
                                $result11['status_msg']='A.';
                            
                            }
                        else{
                          $result11['status_msg']='P.';
                            }
                        ///Half day leave...
                      if($fhl>0)
                          {
                            $result11['status_msg']='FHL.';
                          }
                        else if($shl>0)
                          {
                            $result11['status_msg']='SHL.';
                          
                          }
                      
                        if($latecmrw > 0 && $lcdcnt == 0)
                        {
                          
                            $lcdcnt ++;
                        }
                        else if($latecmrw > 0 && $lcdcnt != 0)
                        {
                              $result11['status_msg']='FHD.';
                        }
                        
                        //Early Go deduction....
                        if($earlygorw > 0 && $egdcnt == 0)
                        {
                          
                            $egdcnt ++;
                        }
                        else if($earlygorw > 0 && $egdcnt != 0)
                        {
                              $result11['status_msg']='SHD.';
                        }
                        if($pod >0)
                          {
                              $result11['status_msg']='ON OD.';
                          }
                        }
                    }
                                else //Condition for Site Employee....
                                  {               $year = date('Y',strtotime($newDate));
                                    //---------------------------------------Checking wheather the day is holiday or not.
                                      $holi = checkforHoliday($con,$newDate,$loc_id,$year);
                                    
                                    
                                    //---------------------------------------Checking wheather the day is sunday or not.
                                    $ConverDateTomatch = checkSunday($newDate);
                                    
                                    
                                    //---------------------------------------Checking wheather the day is Additional holiday or not.
                                    
                                    $adhldy = checkAdditionalholiday($con,$newDate,$loc_id,$year);
                          
                          
                                    //---------------------------------------Checking wheather the day is absent or present.
                                    //Checking wheather full leave exist or not...
                                    $ftchflrs = FullLeaveornot($con,$newDate,$emp_id);
                    
                                  //Checking wheather 1st half leave exist or not...
                                      $ftch1sthl = mysqli_query($con,"SELECT COUNT(*) AS fsthlf FROM hr_leave_app x, hr_chk_leave y WHERE  x.name='$emp_id' AND  '$newDate' BETWEEN x.from_date AND x.to_date AND x.unique_id=y.unique_id AND x.first_approve_status = '1' AND x.cncl_status <> '1' AND y.dated='$newDate' AND (y.first_half='1st_half' OR y.first_half='0.5')");
                                      $ftch1sthlrw = mysqli_fetch_object($ftch1sthl);
                                      $fhl = $ftch1sthlrw->fsthlf;
                                      
                                      //Checking wheather 2nd half leave exist or not...
                                      $ftch2ndhl = mysqli_query($con,"SELECT COUNT(*) AS scndhlf FROM hr_leave_app x, hr_chk_leave y WHERE  x.name='$emp_id' AND  '$newDate' BETWEEN x.from_date AND x.to_date AND x.unique_id=y.unique_id AND x.first_approve_status = '1' AND x.cncl_status <> '1' AND y.dated='$newDate' AND (y.second_half='2nd_half' OR y.second_half='0.5')");
                                      
                                      $ftch2ndhlrw = mysqli_fetch_object($ftch2ndhl);
                                      $shl = $ftch2ndhlrw->scndhlf;
                                    
                                    
                                    
                                    //Deductionssss...................
                                    //Total fullday deduction as per fullday leave WITH punch in and out present... .
                              $ttlfulabsnt = mysqli_query($con,"SELECT x.pdate FROM hr_attendance_mstr x WHERE (x.in_app_status IN ('1','3') AND x.out_app_status IN ('1','3')) AND x.pdate='$newDate' AND x.mstr_emp_id='$mstr_id' AND EXISTS(SELECT y.dated FROM hr_leave_app z, hr_chk_leave y WHERE z.unique_id=y.unique_id AND x.pdate BETWEEN z.from_date AND z.to_date AND z.name='$mstr_id' AND z.first_approve_status = '1' AND z.cncl_status <> '1' AND y.dated=x.pdate AND (y.fullday='fullday' OR y.fullday='1'))");
                      
                              //Total halfday deduction as per fullday leave WITH punch in present... .
                              $ttlhlfabsntout = mysqli_query($con,"SELECT x.pdate FROM hr_attendance_mstr x WHERE (x.in_app_status IN ('1','3') AND x.out_app_status IN ('0','5')) AND x.pdate='$newDate' AND x.mstr_emp_id='$mstr_id' AND EXISTS(SELECT y.dated FROM hr_leave_app z, hr_chk_leave y WHERE z.unique_id=y.unique_id AND x.pdate BETWEEN z.from_date AND z.to_date AND z.name='$mstr_id' AND z.first_approve_status = '1' AND z.cncl_status <> '1' AND y.dated=x.pdate AND (y.second_half='2nd_half' OR y.second_half='0.5'))");
                      
                      
                              //Total fullday deduction as per fullday leave WITH punch in present... .
                              $ttlhlfabsntin = mysqli_query($con,"SELECT x.pdate FROM hr_attendance_mstr x WHERE (x.in_app_status IN ('0','5') AND x.out_app_status IN ('1','3')) AND x.pdate='$newDate' AND x.mstr_emp_id='$mstr_id' AND EXISTS(SELECT y.dated FROM hr_leave_app z, hr_chk_leave y WHERE z.unique_id=y.unique_id AND x.pdate BETWEEN z.from_date AND z.to_date AND z.name='$mstr_id' AND z.first_approve_status = '1' AND z.cncl_status <> '1' AND y.dated=x.pdate AND (y.first_half='1st_half' OR y.first_half='0.5'))");
                            
                              //Half day deduction as per punch in status 0.
                              $ttlhalfddctin = mysqli_query($con,"SELECT x.`pdate` FROM `hr_attendance_mstr` x WHERE x.in_app_status IN ('0','5') AND x.out_app_status='1' AND x.pdate='$newDate' AND x.mstr_emp_id='$mstr_id'
                              AND NOT EXISTS(SELECT y.dated FROM hr_leave_app z, hr_chk_leave y WHERE z.unique_id=y.unique_id AND x.pdate BETWEEN z.from_date AND z.to_date AND z.name='$mstr_id' AND z.first_approve_status = '1' AND z.cncl_status<>'1' AND y.dated=x.pdate AND (y.first_half='1st_half' OR y.first_half='0.5')) AND DAYNAME(pdate) NOT IN ('Sunday') AND NOT EXISTS(SELECT k.dated FROM hr_common_holidays k,hr_holidays l WHERE k.unique_id=l.unique_id AND l.office='$l_id' AND l.year='$year' AND k.dated = x.pdate) AND NOT EXISTS(SELECT n.dated FROM hr_holidays m, hr_addional_holidays n WHERE m.id=n.holiday_id AND m.office='$l_id' AND m.year='$year' AND n.dated = x.pdate) ");
                      
                      
                              //Half day deduction as per punch out status 0.
                              $ttlhalfddctout = mysqli_query($con,"SELECT x.`pdate` FROM `hr_attendance_mstr` x WHERE x.in_app_status IN ('1') AND x.out_app_status IN ('0','5') AND x.pdate='$newDate' AND x.mstr_emp_id='$mstr_id'
                              AND NOT EXISTS(SELECT y.dated FROM hr_leave_app z, hr_chk_leave y WHERE z.unique_id=y.unique_id AND x.pdate BETWEEN z.from_date AND z.to_date AND z.name='$mstr_id' AND z.first_approve_status = '1' AND z.cncl_status<>'1' AND y.dated=x.pdate AND (y.second_half='2nd_half' OR y.second_half='0.5')) AND DAYNAME(pdate) NOT IN ('Sunday') AND NOT EXISTS(SELECT k.dated FROM hr_common_holidays k,hr_holidays l WHERE k.unique_id=l.unique_id AND l.office='$l_id' AND l.year='$year' AND k.dated = x.pdate) AND NOT EXISTS(SELECT n.dated FROM hr_holidays m, hr_addional_holidays n WHERE m.id=n.holiday_id AND m.office='$l_id' AND m.year='$year' AND n.dated = x.pdate) "); 
                      
                      
                              $ttlfulabsntrw = mysqli_num_rows($ttlfulabsnt);
                              $ttlhlfabsntoutrw = mysqli_num_rows($ttlhlfabsntout);
                              $ttlhlfabsntinrw = mysqli_num_rows($ttlhlfabsntin);
                              $ttlhalfddctinrw = mysqli_num_rows($ttlhalfddctin);
                              $ttlhalfddctoutrw = mysqli_num_rows($ttlhalfddctout);
                                  
                                    if($ConverDateTomatch == "sunday"){ $result11['status_msg']='S.'; } 
                                    else if($holi>0){ $result11['status_msg']='H.'; }
                                    else if($adhldy>0){ $result11['status_msg']='AH.'; }
                                    else if($ftchflrs >0){ $result11['status_msg']='FL.'; }
                                    else if($fhl>0){ $result11['status_msg']='FHL.'; }
                                    else if($shl>0){ $result11['status_msg']='SHL.'; }
                                    if($row['in_app_status'] == '1' && $row['out_app_status'] != '1')
                                      {
                                            
                                          if($fhl >0)
                                            {
                                                $result11['status_msg']='A.';
                                            }
                                            else if($ftchflrs <= 0){
                                                  $result11['status_msg']='FHP.';
                                            }
                                      }
                                      else if($row['in_app_status'] != '1' && $row['out_app_status'] == '1')
                                      {
                                          if($shl >0)
                                            {
                                              $result11['status_msg']='A.';
                                            }
                                          else if($ftchflrs <= 0){
                                              $result11['status_msg']='SHP.';
                                          }
                                      }
                                      else if($row['in_app_status'] == '1' && $row['out_app_status'] == '1' && $ftchflrs <= 0)
                                      {
                                          $result11['status_msg']='P.';
                                      }
                                      else
                                      {
                                            if($ConverDateTomatch != "sunday" && $holi == 0 && $adhldy == 0 && $ftchflrs <= 0)
                                            {
                                              $result11['status_msg']='A.';
                                            }
                                  
                                      }
                                    
                    }

                }
                    $result11['newdate']=$newDate;
                    array_push($response11,$result11);

        }



        $result['status'] = "200";
        $result['message'] = "Credential Matched.";
        $result['emp_data'] = $response5;
        $result['column'] = $response2;
        $result['in_time'] = $response4;
        $result['out_time'] = $response6;
        $result['late_come'] = $response7;
        $result['earlyleave'] = $response12;
        $result['duration'] = $response9;
        $result['duration_od'] = $response10;
        $result['status_msg'] = $response11;
        // $result['abc'] = $abc;

        // $result['query'] = $a2sql;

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