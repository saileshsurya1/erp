<?php require_once('../config.php'); ?>
<?php
    $rawdata = file_get_contents("php://input");
    $stgid= $_GET["stgid"];

    // We capture all the incoming data from CAMS into file: cams-attendance-record.txt.
    // If you need to maintain it in your own database, you need to impletement the same here.
    $raw = json_decode($rawdata);

    $ret = "done";
    $data = json_decode($rawdata, true);

    if( isset( $data["RealTime"] ))
    {
        $ret = handle_attendance_log($stgid, $rawdata);
    }
    else
        $ret = "Else";

    $response = new StdClass();
    $response->status="done";

    header("Content-Type: application/text;charset=utf-8");
    http_response_code(200);
    echo json_encode($response);


// You can test url of this file through postman with POST->body->x-www-form-urlencoded parameter rawdata
// the results will be avilable in http://<domain:port>/cams-attendance-record.txt
// ------------------------------------------------------------------------------------------------------------


function handle_attendance_log($stgid, $rawdata)
{

    $ret = "done";
        // Sample rawdata
        // {
        //      "RealTime": {
        //           "OperationID": "123123123",
        //           "PunchLog": {
        //                "Type": "CheckOut",
        //                "Temperature": "36.8",
        //                "FaceMask": false,
        //                "InputType": "Fingerprint",
        //                "UserId": "2",
        //                "LogTime": "2020-09-17 07:48:22 GMT +0530"
        //           },
        //           "AuthToken": "COJJ7eiiPBGUfmIQPvh2PJWWDLX7OuKs",
        //           "Time": "2020-09-17 04:19:03 GMT +0000"
        //      }
        // }

    $request = new StdClass();
    $request->RealTime = new StdClass();
    $request->RealTime->AuthToken="";
    $request->RealTime->Time="";
    $request->RealTime->OperationID="";
    $request->RealTime->PunchLog = new StdClass();
    $request->RealTime->PunchLog->UserId="";
    $request->RealTime->PunchLog->LogTime="";
    $request->RealTime->PunchLog->Temperature="";
    $request->RealTime->PunchLog->FaceMask="";
    $request->RealTime->PunchLog->InputType="";
    $request->RealTime->PunchLog->Type= "";

    $request = json_decode($rawdata);


    $content = 'ServiceTagId:' . $stgid . ",\t";
    $content = $content . 'UserId:' . $request->RealTime->PunchLog->UserId . ",\t";
    $content = $content . 'AttendanceTime:' . $request->RealTime->PunchLog->LogTime . ",\t";
    $content = $content . 'AttendanceType:' . $request->RealTime->PunchLog->Type . ",\t";
    $content = $content . 'InputType:' . $request->RealTime->PunchLog->InputType . ",\t";
    $content = $content . 'Operation: RealTime->PunchLog' . ",\t";
    $content = $content . 'AuthToken:' . $request->RealTime->AuthToken . "\n";

    $file = fopen("bio-attendance-record.txt","a");
    fwrite($file, $content);

     
    //DB Script 
    $ServiceTagId = $stgid;
    $UserId = $request->RealTime->PunchLog->UserId;
    $AttendanceTime = $request->RealTime->PunchLog->LogTime;
    $AttendanceType = $request->RealTime->PunchLog->Type;

    // Server info
    $servername = "localhost";
    $username = "erpsurya_app";
    $password = "hsRyud}E4[qO";
    $dbname = "erpsurya_app";


    // Create connection
    $conn = new mysqli($servername, $username, $password, $dbname);

    // Check connection
    if ($conn->connect_error) {
        fwrite($file,"Connection failed: " . $conn->connect_error);
        die("Connection failed: " . $conn->connect_error);
    }

    $sql = "INSERT INTO hr_attend_bio (userid, attend_time, attend_type)
                VALUES ('". $UserId ."', '" . $AttendanceTime . "', '" . $AttendanceType . "')";
    $sqlrs = $conn->query($sql);
    fwrite($file,$sql);
    if ($sqlrs) {
         fwrite($file, " -- inserted in db");
    //Update data in attendance master table.
          
          $atttime = $AttendanceTime;
          $datetime = new DateTime( $atttime, new DateTimeZone( 'Asia/Kolkata' ) );
          $ctime = $datetime->format( 'Y-m-d' );
         //-----------------------------------------fetching employee's Att-bio data to define in and out time.
           $ftchattbio = mysqli_query($conn,"SELECT `userid` ,DATE(`attend_time`) AS pdate, MIN(TIME(`attend_time`)) AS intime, MAX(TIME(`attend_time`)) AS outtime , MIN(attend_time) AS dateintm FROM `hr_attend_bio` WHERE `userid`='$UserId' AND DATE(`attend_time`)='$ctime'");
           $ftchattbiors = mysqli_fetch_object($ftchattbio); 
           $intime = $ftchattbiors->intime;
           $outtime = $ftchattbiors->outtime;
           $intimewdt = $ftchattbiors->dateintm;
        
         //----------------------------------------fetching employee's location and location type to get office timing.
          $ftchloc = mysqli_query($conn,"SELECT x.loc_id, x.loc_type,x.p_in_time, x.m_in_time, x.in_status,x.in_app_status, x.out_status, x.out_app_status, y.in_time, y.out_time, y.dated FROM hr_attendance_mstr x,hr_timing y WHERE x.mstr_emp_id = '$UserId' AND x.loc_id = y.office AND x.pdate='$ctime' ORDER BY y.dated Desc LIMIT 1");
          $ftchlocrw = mysqli_num_rows($ftchloc);
          $ftchlocrs = mysqli_fetch_object($ftchloc);
         //----------------------------------------fetching employee's od out time from od master.
          $ftchodout = mysqli_query($conn,"SELECT `out_time` FROM `hr_od` WHERE `office`='$ftchlocrs->loc_id' AND `dated`='$ctime' ORDER BY `dated` DESC LIMIT 1");
          $ftchodoutrw = mysqli_num_rows($ftchloc);
          $ftchodoutrs = mysqli_fetch_object($ftchloc);
         
          //$time = explode(' ',$atttime);
          //$pin = $time[1];
          //$pin = date('H:i:s', strtotime($atttime));
          //$ctime = date('Y-m-d', strtotime($atttime));
          //Checking wheather employee's basic data present or noy.
          if($ftchlocrw>0)
          {
             
              $office = $ftchlocrs->loc_id;
              $loc_type = $ftchlocrs->loc_type;
              $ointime = $ftchlocrs->in_time;
              $ointimes = date('H:i:s',strtotime($ointime));
              if($ftchodoutrw > 0)
                {
                  $oouttime = $ftchodoutrs->out_time;
                }
              else{
                  $oouttime = $ftchlocrs->out_time;
                }
              $oouttimes = date('H:i:s',strtotime($oouttime));
          
             if(isset($intime))
               {          
                 // if the employee IN time is greater than office IN time then only lateby time will be countable.
                       if($intime > $ointimes && isset($intime)){
               
                           $ointime2 = new DateTime($ointimes);
                           $manual_in2 = new DateTime($intime);
                           $difference = $manual_in2 ->diff($ointime2 );
                           $lateby = $difference ->format('%H:%I:%S');
        
                         }
                       else{
                            $lateby='00:00:00';
                        }
                
                //Checking wheather already in time exist or not.
                     if($ftchlocrs->in_status == '0' && $ftchlocrs->in_app_status == '0')
                      {
                         $upin = "UPDATE `hr_attendance_mstr` SET `p_in_time`='$intime',`in_status`='1',`in_app_status`='1', `latecome`='$lateby' WHERE `mstr_emp_id`= '$UserId' AND pdate ='$ctime' ";
                         $conn->query($upin);
                      } 
                      else if(($ftchlocrs->in_status == '2' && ($ftchlocrs->in_app_status == '2' || $ftchlocrs->in_app_status == '3')) && $ftchlocrs->out_status == '0' && $ftchlocrs->out_app_status == '0' ) {
                   
                          //----Calculation of Early by and duration.............
                        if($intime < $oouttimes) {
                            $oouttime     = new DateTime($oouttimes);
                            $manual_out2  = new DateTime($intime);
                            $difference2  = $manual_out2 ->diff($oouttime );
                            $earlyby      = $difference2 ->format('%H:%I:%S');
                        } else {
                            $earlyby='00:00:00';
                        }
                        
                        if($ftchlocrs->in_status == '1' && $ftchlocrs->in_app_status == '1') {
                            $intm   = $ftchlocrs->p_in_time;
                        } else if($ftchlocrs->in_status == '2' && ($ftchlocrs->in_app_status == '2' || $ftchlocrs->in_app_status == '3')) {
                            $intm   = $ftchlocrs->m_in_time;
                        }
                   
                        $outtmr     = new DateTime($outtime);
                        $intmr      = new DateTime($intm);
                        $duration   = $intmr ->diff($outtmr);
                        $durationr  = $duration ->format('%h')." Hrs ".$duration->format('%i')." Min";
                        //----Calculation of Early by and duration.............
                    
                        $upout ="UPDATE `hr_attendance_mstr` SET `p_out_time`='$intime',`out_status`='1',`out_app_status`='1', `earlyleave`='$earlyby', `duration`='$durationr' WHERE `mstr_emp_id`= '$UserId' AND pdate ='$ctime' ";
                            $conn->query($upout);
                            //fwrite($file,$upout); 
                   
                   
                    }
                
                
                
                
                    //-----------------Checking wheather OD OUT EXIST for out station duty or not.
                    $chkod = mysqli_query($con,"SELECT * FROM hr_outstation_duty WHERE date(intime)<='$ctime' AND p_name='$UserId' AND od_type='Outstation Duty' ORDER BY DATE(intime) DESC LIMIT 1 ");
                    $chkodrw = mysqli_num_rows();
                    $chkodrs = mysqli_fetch_object($chkod);
                    if($chkodrw>0 && $chkodrs->outtime == '0000-00-00 00:00:00')
                     {
                        $upodouttm =mysqli_query($con,"UPDATE `hr_outstation_duty` SET `outtime`='$intimewdt' AND outtime_status='Approved' AND attendance_outtime='1' WHERE p_name='$chkodrs->p_name' AND id='$chkodrs->id'");
                     }
                     $attdt= date('Y-m-d',strtotime($intimewdt));
                        //Updating od out time in attendance......
                        if($intime <= $ointimes){
                            $updtodout = mysqli_query($con,"UPDATE `hr_attendance_mstr` SET `od_out_time`='$intimewdt',od_out_type='Outstation Duty' WHERE `mstr_emp_id`='$chkodrs->p_name' AND `pdate`='$attdt' AND (`od_out_time`<'$intimewdt' OR `od_out_time`='0000-00-00 00:00:00') "
                        );
                        }else{
                            $odintimefrdt = $attdt .' '.$ointimes;
                            $updtodout = mysqli_query($con,"UPDATE `hr_attendance_mstr` SET `od_in_time`='$odintimefrdt',od_out_type='Outstation Duty' WHERE `mstr_emp_id`='$chkodrs->p_name' AND `pdate`='$attdt' AND (`od_in_time` > '$intimewdt' OR `od_in_time`='0000-00-00 00:00:00')");
                            $updtodout = mysqli_query($con,"UPDATE `hr_attendance_mstr` SET `od_out_time`='$intimewdt',od_out_type='Outstation Duty' WHERE `mstr_emp_id`='$chkodrs->p_name' AND `pdate`='$attdt' AND (`od_out_time` < '$intimewdt' OR `od_out_time`='0000-00-00 00:00:00')");
                        }
                        
                   //----------Updation of OD part ends here..
                  
            }
             if(isset($outtime) && $intime != $outtime)
               {
               
                        // if the employee OUT time is less than office OUT time then only earlyby time will be countable.
                        if($outtime < $oouttimes && isset($outtime)){
               
                              $oouttime = new DateTime($oouttimes);
                              $manual_out2 = new DateTime($outtime);
                              $difference2 = $manual_out2 ->diff($oouttime );
                              $earlyby = $difference2 ->format('%H:%I:%S');
                              }
                         else{
                              $earlyby='00:00:00';
                             }
                         //Getting in time.
                         if($ftchlocrs->in_status == '1' && $ftchlocrs->in_app_status == '1')
                             {
                              $intm = $ftchlocrs->p_in_time;
                             }
                         else if($ftchlocrs->in_status == '2' && ($ftchlocrs->in_app_status == '2' || $ftchlocrs->in_app_status == '3'))
                             {
                              $intm = $ftchlocrs->m_in_time;
                             }
                  
                         $outtmr = new DateTime($outtime);
                         $intmr = new DateTime($intm);
                         $duration = $intmr ->diff($outtmr);
                         $durationr = $duration ->format('%h')." Hrs ".$duration->format('%i')." Min";
                 
               
               
                         if(($ftchlocrs->in_status == '1' && $ftchlocrs->in_app_status == '1') || ($ftchlocrs->in_status == '2' && ($ftchlocrs->in_app_status == '2' || $ftchlocrs->in_app_status == '3')))
                         {
                   
                            $upout ="UPDATE `hr_attendance_mstr` SET `p_out_time`='$outtime',`out_status`='1',`out_app_status`='1', `earlyleave`='$earlyby', `duration`='$durationr' WHERE `mstr_emp_id`= '$UserId' AND pdate ='$ctime' ";
                            $conn->query($upout);
                         }
               }
       
        
          }
          else{
       
               $data_ftch = mysqli_query($conn,"SELECT id,mstr_ref_id FROM mstr_emp WHERE status='1' AND id='$UserId'");
                $data_ftch_rs = mysqli_fetch_object($data_ftch);
                $data_ftch_rw = mysqli_num_rows($data_ftch);
                  if($data_ftch_rw>0)
                  {
                      if($data_ftch_rs->mstr_ref_id == 0)
                         {
                            $data_ftch1 = mysqli_query($conn,"SELECT x.id, y.id as srvc_id, y.location_id, y.reporting_person, y.department_id, z.loc_type, k.in_time FROM mstr_emp x, hr_employee_service_register y, hr_location z,hr_timing k WHERE y.emp_name=x.id AND y.location_id=z.id AND y.location_id=k.office AND y.emp_name='$data_ftch_rs->id' ORDER BY k.id DESC LIMIT 1");
                          
        
                           }
                      else{
                            $data_ftch1 = mysqli_query($conn,"SELECT x.id, y.id as srvc_id, y.location_id,y.reporting_person, y.department_id, z.loc_type, k.in_time FROM mstr_emp x, hr_employee_service_register y, hr_location z, hr_timing k WHERE  y.location_id=z.id AND y.ref_id=x.mstr_ref_id  AND y.location_id=k.office AND y.ref_id='$data_ftch_rs->mstr_ref_id' ORDER BY k.id DESC LIMIT 1"); 
                         
                          }
                      $datars = mysqli_fetch_object($data_ftch1);
                      $rowcount = mysqli_num_rows($data_ftch1);
                      
                    if($datars->location_id == '1' && $datars->loc_type == 'office'){         
                      $emp_code = 0;
                      $f_in_time = '';
                      $m_in_time = '';
                      $min_entry_time = '';
                      $in_status = '1';
                      $in_app_status = '1';
                      $dept_appr_by_in = '';
                      $dept_appr_time_in = '';
                      $dept_appr_msgin = '';
                      $hr_appr_by_in = '';
                      $hr_appr_time_in = '';
                      $hr_appr_msgin = '';
                      $f_out_time = '';
                      $p_out_time = '';
                      $m_out_time = '';
                      $mout_entry_time = '';
                      $out_status = '0';
                      $out_app_status = '0';
                      $dept_appr_by_out = '';
                      $dept_appr_time_out = '';
                      $dept_appr_msgout = '';
                      $hr_appr_by_out = '';
                      $hr_appr_time_out = '';
                      $hr_appr_msgout = '';
                      $duration = '';
                      $status = 1;
                      $earlyleave = '';
                      $intm =$datars->in_time;
                      $ointimes = date('H:i:s',strtotime($intm));
                        // if the employee IN time is greater than office IN time then only lateby time will be countable.
                        if($intime>$ointimes){
                  
                           $ointime2 = new DateTime($ointimes);
                           $manual_in2 = new DateTime($intime);
                           $difference = $manual_in2 ->diff($ointime2 );
                           $lateby = $difference ->format('%H:%I:%S');
        
                          }
                        else{
                            $lateby='00:00:00';
                         }
     
                       if($rowcount>0)
                        {
                         
                            $ins_query = mysqli_query($conn,"INSERT INTO `hr_attendance_mstr` (`mstr_emp_id`,`srvc_reg_id`, `emp_code`,`loc_id`, `loc_type`, `r_authority`, `dept`, `pdate`, `f_in_time`,`p_in_time`, `m_in_time`,`min_entry_time`, `in_status`,`in_app_status`, `dept_appr_by_in`, `dept_appr_time_in`, `dept_appr_msgin`, `hr_appr_by_in`, `hr_appr_time_in`, `hr_appr_msgin`, `f_out_time`,`p_out_time`, `m_out_time`, `mout_entry_time`, `out_status`, `out_app_status`, `dept_appr_by_out`, `dept_appr_time_out`, `dept_appr_msgout`, `hr_appr_by_out`, `hr_appr_time_out`, `hr_appr_msgout`,`duration`, `latecome`, `earlyleave`, `status`, `created_on`) VALUES ('".$UserId."','".$datars->srvc_id."', '".$emp_code."', '".$datars->location_id."', '".$datars->loc_type."', '".$datars->reporting_person."', '".$datars->department_id."', '".$ctime."', '".$f_in_time."','".$intime."', '".$m_in_time."', '".$min_entry_time."', '".$in_status."', '".$in_app_status."', '".$dept_appr_by_in."', '".$dept_appr_time_in."', '".$dept_appr_msgin."', '".$hr_appr_by_in."', '".$hr_appr_time_in."', '".$hr_appr_msgin."','".$f_out_time."','".$p_out_time."', '".$m_out_time."', '".$mout_entry_time."','".$out_status."', '".$out_app_status."', '".$dept_appr_by_out."', '".$dept_appr_time_out."', '".$dept_appr_msgout."', '".$hr_appr_by_out."', '".$hr_appr_time_out."', '".$hr_appr_msgout."','".$duration."', '".$lateby."', '".$earlyleave."', '".$status."', '".$ctime."')");
                           //echo mysqli_error($con);
                       }
                     } ///Checking location....
                  
              }
             
             
        } 
       
    } 
    else {
        fwrite($file, " -- DB Error: " . $sql . "<br>" . $conn->error);
    }

    $conn->close();
    

    fclose($file);

    return $ret;

}
?>
