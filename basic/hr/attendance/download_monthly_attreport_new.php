<?php require_once('../../auth.php');
require_once('../../config.php');
require_once('function.php');
require_once('attendance_function_new.php');
include_once("../mpdf/mpdf/mpdf.php"); ?>
<?php
if (isset($_POST['attendance_rptcsv']))
{

$filename = "monthly_attendance_report.csv";

$file = fopen($filename,"w");


    $lineData = array("DATE","IN TIME","OUT TIME","LATE BY","EARLY BY","DURATION","STATUS");
    fputcsv($file,$lineData);
$emp_id = $_POST['emp_id'];
$sdate = $_POST['sdate'];
$edate = $_POST['edate'];
$id = $emp_id;

$attdtlqry = mysqli_query($con,"SELECT * FROM hr_attendance_mstr WHERE mstr_emp_id='$emp_id' AND pdate BETWEEN '$sdate' AND '$edate' ORDER BY pdate ASC");
    $i=1;
     while($fetch = mysqli_fetch_object($attdtlqry)){ 

         $pdate = $fetch->pdate; 
         $emp_id = $fetch->mstr_emp_id; 
         $newDate = $pdate;
       //Fetching IN time.
       
      //-------New In-Time Start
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
           
           $attdata = checkattendance($con,$unique_ids,$id);
           //  echo '<pre>';
           //  print_r($attdata);
           if($attdata[0] > 0)
           {
              $inTimeQry_a = "SELECT att_in_time FROM attendance_status WHERE mstr_emp_id='$id' AND att_date='$newDate'";
              $inTimeQry_b = mysqli_query($con, $inTimeQry_a);
              $inTimeQry = mysqli_fetch_object($inTimeQry_b);
              echo $att_in_time = $inTimeQry->att_in_time;
           }else{
              $inTimes = '00:00:00';
              if(($p_in_times!='00:00:00' && ($in_app_statuss == '1' || $in_app_statuss == '3')) && ($m_in_times!='00:00:00' && $in_app_statuss == '3') && ($od_in_times!='00:00:00' && $od_in_times!=NULL)){
                  $inTimes = MIN($p_in_times, $m_in_times, $od_in_times);
              }
              if(($p_in_times!='00:00:00' && $in_app_statuss == '1') && ($m_in_times=='00:00:00' || ($m_in_times!='00:00:00' && $in_app_statuss != '3')) && ($od_in_times=='00:00:00' || $od_in_times==NULL)){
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
              if($p_in_times=='00:00:00' && ($m_in_times=='00:00:00' || ($m_in_times!='00:00:00' && $in_app_statuss != '3')) && ($od_in_times!='00:00:00' && $od_in_times!=NULL)){
                    $inTimes = $od_in_times;
              }
              if($p_in_times=='00:00:00' && ($m_in_times=='00:00:00' || ($m_in_times!='00:00:00' && $in_app_statuss != '3')) && ($od_in_times=='00:00:00' || $od_in_times==NULL)){
                    $inTimes = $m_in_times;
              }
              // will add corrent month time...
              echo $inTimes;
           }
        }
      }else{
        if($fetch->loc_type == 'office' || $fetch->loc_type == 'fact')
        {
          $ftchtm = mysqli_query($con,"SELECT in_time FROM hr_timing WHERE office='$fetch->loc_id' AND dated < '$pdate' ORDER BY dated DESC LIMIT 1");
          $ftchtmrs = mysqli_fetch_object($ftchtm);
          $mstrin = $ftchtmrs->in_time;
          $mstrin2 =date('H:i:s',strtotime($mstrin));
          //echo $row['p_in_time'];
          if($fetch->f_in_time != '0000-00-00 00:00:00' )
          {
              //echo 'hi';
              $fptm=$fetch->f_in_time;
              $intime=date('H:i:s',strtotime($fptm));
          }
          else if($fetch->p_in_time != '00:00:00' && $fetch->p_in_time == $mstrin2)
          {
          //echo 'hlo';
            $ptm=$fetch->p_in_time;
            $intime=date('H:i:s',strtotime($ptm));
          }
          else if($fetch->p_in_time != '00:00:00' && $fetch->p_in_time > $mstrin2)
          {
          //echo 'df';
            $chkod = mysqli_query($con,"SELECT id FROM hr_outstation_duty WHERE p_name = '$emp_id' AND od_status='Approved' AND ((od_type='Onduty' AND date(intime)='$pdate' AND ofc_intime='Before') OR (od_type='Outstation Duty' AND date(outtime)='$pdate' AND ofc_outtime='Before'))");
            $chkodrw = mysqli_num_rows($chkod);
            if($chkodrw>0)
            {
              $intime =$mstrin2;
            }
            else{
              $ptm=$fetch->p_in_time;
              $intime=date('H:i:s',strtotime($ptm));
            }
          }
          else if($fetch->p_in_time != '00:00:00' && $fetch->p_in_time < $mstrin2)
          {
            //echo 'gh';
            $ptm=$fetch->p_in_time;
            $intime=date('H:i:s',strtotime($ptm));
          }
          else if($fetch->m_in_time != '00:00:00' && $fetch->m_in_time == $mstrin2)
          {
            //echo 'kl';
            $mtm=$fetch->m_in_time;
            $intime=date('H:i:s',strtotime($mtm));
          } 
          else if($fetch->m_in_time != '00:00:00' && $fetch->m_in_time > $mstrin2)
          {
            //echo 'jk';
            $chkodmin = mysqli_query($con,"SELECT id FROM hr_outstation_duty WHERE '$pdate' BETWEEN intime AND outtime AND ofc_intime='Before' AND od_status='Approved' and p_name = '$emp_id'");
            $chkodminrw = mysqli_num_rows($chkodmin);
            if($chkodminrw>0)
            {
              $intime =$mstrin2;
            }
            else{
              $mtm=$fetch->m_in_time;
              $intime=date('H:i:s',strtotime($mtm));
            }
          }
          else if($fetch->m_in_time != '00:00:00' && $fetch->m_in_time < $mstrin2)
          {
            // echo 'lm';
            $mtm=$fetch->m_in_time;
            $intime=date('H:i:s',strtotime($mtm));
          }
          else {
            $intime='00:00:00';
          }
        }
        else
        {
            $intime='00:00:00';
        }
      }
      //-------New In-Time End
         
         
         
    
        //Fetching OUT time.
         

        //----New Out-Time Start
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
             // echo 'unique_ids :- '.$unique_ids.'---'.$id;
             //Checking for attendance processed record.
             $attdata = checkattendance($con,$unique_ids,$id);
             //  echo '<pre>';
             //  print_r($attdata);
             if($attdata[0] > 0)
             {
                $inTimeQry_a = "SELECT att_out_time FROM attendance_status WHERE mstr_emp_id='$id' AND att_date='$newDate'";
                $inTimeQry_b = mysqli_query($con, $inTimeQry_a);
                $inTimeQry = mysqli_fetch_object($inTimeQry_b);
                echo $att_out_time = $inTimeQry->att_out_time;
             }else{
                $outTimes = '00:00:00';
                if(($p_out_times!='00:00:00' && ($out_app_statuss == '1' || $out_app_statuss == '3')) && ($m_out_times!='00:00:00' && $out_app_statuss == '3') && ($od_out_times!='00:00:00' && $od_out_times!=NULL)){
                    $outTimes = MAX($p_out_times, $m_out_times, $od_out_times);
                }
                if(($p_out_times!='00:00:00' && $out_app_statuss == '1') && ($m_out_times=='00:00:00' || ($m_out_times!='00:00:00' && $out_app_statuss != '3')) && ($od_out_times=='00:00:00' || $od_out_times==NULL)){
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
                echo $outTimes;
             }
          }
      }else{
        if($fetch->loc_type == 'office' || $fetch->loc_type == 'fact')
        {
          if($fetch->in_app_status == '1' || $fetch->in_app_status == '2' || $fetch->in_app_status == '3' )
          {
            //echo $row['p_out_time'].'<br>';
            $ftchotm = mysqli_query($con,"SELECT out_time FROM hr_timing WHERE office='$fetch->loc_id' ORDER BY id DESC LIMIT 1");
            $ftchotmrs = mysqli_fetch_object($ftchotm);
            $mstrout=$ftchotmrs->out_time;
            $mstrout2 =date('H:i:s',strtotime($mstrout));
            //echo $mstrout2;
            if($fetch->f_out_time != '0000-00-00 00:00:00' )
            {
              $fotm = $fetch->f_out_time;
              $outtime = date('H:i:s',strtotime($fotm));
            } 
            else if($fetch->p_out_time != '00:00:00' && $fetch->p_out_time == $mstrout2 )
            {
              $potm = $fetch->p_out_time;
              $outtime=date('H:i:s',strtotime($potm));
            }
            else if($fetch->p_out_time != '00:00:00' && $fetch->p_out_time < $mstrout2)
            {
              $chkodotm = mysqli_query($con,"SELECT id FROM hr_outstation_duty WHERE '$pdate'=DATE(outtime) AND ofc_outtime='After' AND od_status='Approved' and p_name = '$emp_id'");
              $chkodotmrw = mysqli_num_rows($chkodotm);
              if($chkodotmrw>0)
              {
                $outtime =$mstrout2;
              }
              else
              {
                $potm=$fetch->p_out_time;
                $outtime=date('H:i:s',strtotime($potm));
              } 
            }
            else if($fetch->p_out_time != '00:00:00' && $fetch->p_out_time==$mstrout2)
            {     
              $potm=$fetch->p_out_time;
              $outtime=date('H:i:s',strtotime($potm));
            }
            else if($fetch->p_out_time != '00:00:00' && $fetch->p_out_time>$mstrout2)
            {     
              $potm=$fetch->p_out_time;
              $outtime=date('H:i:s',strtotime($potm));
            }
            else if($fetch->m_out_time != '0000-00-00 00:00:00' && $fetch->m_out_time == $mstrout2 && ($fetch->out_app_status == '2' || $fetch->out_app_status == '3'))
            {    
              $motm=$fetch->m_out_time;
              $outtime=date('H:i:s',strtotime($motm));
            }
            else if($fetch->m_out_time != '0000-00-00 00:00:00' && $fetch->m_out_time < $mstrout2 && ($fetch->out_app_status == '2' || $fetch->out_app_status == '3'))
            {   
              $chkodmout = mysqli_query($con,"SELECT id FROM hr_outstation_duty WHERE '$pdate' BETWEEN intime AND outtime AND ofc_outtime='After' AND od_status='Approved' and p_name = '$emp_id'");
              $chkodmoutrw = mysqli_num_rows($chkodmout);
              if($chkodmoutrw>0)
              {
                $outtime =$mstrout2;
              }
              else{
                $motm=$fetch->m_out_time;
                $outtime=date('H:i:s',strtotime($motm));
              }
            }
            else if($fetch->m_out_time != '0000-00-00 00:00:00' && $fetch->m_out_time > $mstrout2 && ($fetch->out_app_status == '2' || $fetch->out_app_status == '3'))
            {    
              $motm=$fetch->m_out_time;
              $outtime=date('H:i:s',strtotime($motm));
            }
            else if($fetch->p_out_time == '00:00:00' && $fetch->m_out_time == '0000-00-00 00:00:00')
            {    
              $chkodotm = mysqli_query($con,"SELECT id FROM hr_outstation_duty WHERE '$pdate'=DATE(intime) AND ofc_outtime='After' AND od_status='Approved' and p_name = '$emp_id'");
              $chkodotmrw = mysqli_num_rows($chkodotm);
              if($chkodotmrw>0)
              {
                $outtime =$mstrout2;
              }
              else
              {
                $potm=$fetch->p_out_time;
                $outtime=date('H:i:s',strtotime($potm));
              }
            }
            else
            {
              $outtime='00:00:00';
            }
          }
          else
          {
            $outtime='00:00:00';
          }
        }
        else
        {
          $outtime='00:00:00';   
        }
      }
        //----New Out-Time End


          
         
         
         
         //Fetching latecome time.
        $latecome = $fetch->latecome;
         //Fetching early go time.
        $earlyleave = $fetch->earlyleave;
         //Calculating Duration.
                $outtmr = new DateTime($outtime);
                $intmr = new DateTime($intime);
                $duration = $intmr ->diff($outtmr);
                $duration = $duration ->format('%h')." Hrs ".$duration->format('%i')." Min";
         $duration  = $fetch->duration;  
      
      
         //Attendance Status.

          //-------New Status Start
          if($newDate >= '2024-08-01'){
            $ftchattend_exist = mysqli_query($con,"SELECT loc_type,loc_id FROM hr_attendance_mstr WHERE mstr_emp_id='$id' AND pdate='$newDate'");
         
            $ftchattend_existrws = mysqli_num_rows($ftchattend_exist);
            if($ftchattend_existrws>0)
            {
               $ftchattend_vls = mysqli_fetch_object($ftchattend_exist);
               $l_type = $ftchattend_vls->loc_type;
               $l_ids = $ftchattend_vls->loc_id;
               $years = date('Y', strtotime($newDate)); 
               $months = date('m',strtotime($newDate));
               $unique_ids = $l_ids.'-'.$l_type.'-'.$years.'-'.$months;
               // echo 'unique_ids :- '.$unique_ids.'---'.$id;
               //Checking for attendance processed record.
               $attdata = checkattendance($con,$unique_ids,$id);
               //  echo '<pre>';
               //  print_r($attdata);
               if($attdata[0] > 0)
               {
                  $qrystmnt = mysqli_query($con,"SELECT att_status FROM attendance_status WHERE mstr_emp_id='$id' AND att_date='$newDate' AND unique_id='$unique_ids'");
                  $qrystmnt_vls = mysqli_fetch_object($qrystmnt);
                  $attStatus = $qrystmnt_vls->att_status;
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
                  if($attStatus=='FL' || $attStatus=='FL.'){
                     $stsClr = "red";
                  }
                  if($attStatus=='FHL,SHA' || $attStatus=='FHL,SHA.'){
                     $stsClr = "red";
                  }
                  if($attStatus=='P. FHL' || $attStatus=='P. FHL.'){
                     $attStatus = '<b style="color:green;">P.</b> <b style="color:red;">FHL.</b>';
                  }
                  if($attStatus=='SHL,FHA' || $attStatus=='SHL,FHA.'){
                     $stsClr = "red";
                  }
                  if($attStatus=='FHA,SHL' || $attStatus=='FHA,SHL.'){
                     $stsClr = "red";
                  }
                  if($attStatus=='P,SHL' || $attStatus=='P,SHL.'){
                     $attStatus = '<b style="color:green;">P.</b> <b style="color:red;">SHL.</b>';
                  }
                  if($attStatus=='P. SHL' || $attStatus=='P. SHL.'){
                     $attStatus = '<b style="color:green;">P.</b> <b style="color:red;">SHL.</b>';
                  }
                  if($attStatus=='S' || $attStatus=='S.'){
                     $stsClr = "Fuchsia";
                  }
                  if($attStatus=='OFF OD' || $attStatus=='OFF OD.' || $attStatus=='ON OD.' || $attStatus=='OSD.'){
                     $stsClr = "orange";
                  }
                  echo '<span style="color:'.$stsClr.'"><b>'.$attStatus.'</b></span>';
               }else{
                  include('new_attendance_status.php');
               }
            }
         }else{
              if(isset($fetch->loc_type) && ($fetch->loc_type == 'office' || $fetch->loc_type == 'fact'))
              {
              $year = date('Y',strtotime($pdate));
            //---------------------------------------Checking wheather the day is holiday or not.
              $holi = checkforHoliday($con,$pdate,$fetch->loc_id,$year);
              // echo $holi;
            //if($ftchhldyrs>0){echo $holiday = 'H'; }
            
            //---------------------------------------Checking wheather the day is sunday or not.
            $ConverDateTomatch = checkSunday($pdate);
            
            
            //---------------------------------------Checking wheather the day is Additional holiday or not.
            
            $adhldy = checkAdditionalholiday($con,$pdate,$fetch->loc_id,$year);
            
            //echo $adhldy;
            //---------------------------------------Checking wheather the day is absent or present.
            //Checking wheather full leave exist or not...
            $ftchflrs = FullLeaveornot($con,$pdate,$emp_id);
          
            
            if($fetch->in_app_status == '0' || $fetch->in_app_status == '2' || $fetch->in_app_status == '4' || $fetch->in_app_status == '5'){
                //Checking wheather Out Station Duty exist or not...
              
                $od = ODPresentorNot($con,$pdate,$emp_id);
                }
            else{
              
              //Checking On Duty OD..
              $chkondutyod = mysqli_query($con,"SELECT COUNT(*) AS pod FROM hr_outstation_duty WHERE p_name = '$emp_id' AND od_type = 'Onduty' AND DATE(intime) = '$pdate' AND DATE(outtime) = '$pdate' AND od_status='Approved' ");
              $chkondutyodrs = mysqli_fetch_object($chkondutyod);
              $pod = $chkondutyodrs->pod;
              
              //Checking wheather 1st half leave exist or not...
              $ftch1sthl = mysqli_query($con,"SELECT COUNT(*) AS fsthlf FROM hr_leave_app x, hr_chk_leave y WHERE  x.name='$emp_id' AND  '$pdate' BETWEEN x.from_date AND x.to_date AND x.unique_id=y.unique_id AND x.first_approve_status = '1' AND x.cncl_status <> '1' AND y.dated='$pdate' AND (y.first_half='1st_half' OR y.first_half='0.5')");
              $ftch1sthlrw = mysqli_fetch_object($ftch1sthl);
              $fhl = $ftch1sthlrw->fsthlf;
              
              //Checking wheather 2nd half leave exist or not...
              $ftch2ndhl = mysqli_query($con,"SELECT COUNT(*) AS scndhlf FROM hr_leave_app x, hr_chk_leave y WHERE  x.name='$emp_id' AND  '$pdate' BETWEEN x.from_date AND x.to_date AND x.unique_id=y.unique_id AND x.first_approve_status = '1' AND x.cncl_status <> '1' AND y.dated='$pdate' AND (y.second_half='2nd_half' OR y.second_half='0.5')");
              
              $ftch2ndhlrw = mysqli_fetch_object($ftch2ndhl);
              $shl = $ftch2ndhlrw->scndhlf;
              
              
              
              
              

              
              // Second deduction for punch out missing....
              $ftchouttime = mysqli_query($con,"SELECT COUNT(*)AS hlfabs FROM hr_attendance_mstr x WHERE x.in_app_status IN ('1','3') 
    AND x.out_app_status='0' AND x.pdate = '$pdate' AND x.mstr_emp_id='$emp_id' 
    AND NOT EXISTS(SELECT z.* FROM hr_leave_app z WHERE z.name='$emp_id' AND x.pdate BETWEEN z.from_date AND z.to_date AND z.first_approve_status = '1' AND z.cncl_status<>'1') AND DAYNAME(x.pdate) not in ('Sunday') 
    AND NOT EXISTS(SELECT k.dated FROM hr_common_holidays k,hr_holidays l WHERE k.unique_id=l.unique_id AND l.comm_app_status = '1' AND l.office='$fetch->loc_id' AND l.year='$year' AND k.dated = x.pdate) 
    AND NOT EXISTS(SELECT m.dated FROM hr_addional_holidays m, hr_holidays n WHERE m.unique_id=n.unique_id AND m.add_app_status = '1' AND n.office='$fetch->loc_id' AND n.year='$year' AND m.dated = x.pdate)
    AND NOT EXISTS(SELECT DATE(p.intime) AS oddate1 FROM hr_outstation_duty p WHERE p.p_name='$emp_id' AND p.od_type='Onduty' AND DATE(p.intime)=x.pdate AND p.ofc_intime='After' AND DATE(p.outtime)=x.pdate AND p.ofc_outtime='After' AND p.od_status= 'Approved')
    AND NOT EXISTS(SELECT DATE(q.intime) AS oddate2 FROM hr_outstation_duty q WHERE q.p_name='$emp_id' AND q.od_type='Outstation Duty' AND DATE(q.intime)=x.pdate AND q.ofc_intime='After' AND q.od_status= 'Approved')");
              $ftchouttimerw = mysqli_fetch_object($ftchouttime);
              $outnull = $ftchouttimerw->hlfabs;
              
              
              
              // First deduction for befor lunch time punch out....

              $ttlfulabsnt1 = mysqli_query($con,"SELECT x.pdate FROM hr_attendance_mstr x WHERE x.in_app_status IN ('1','3') 
    AND ((x.out_app_status='1' AND x.p_out_time < (SELECT STR_TO_DATE(from_time, '%l:%i %p') FROM hr_timing WHERE office='$fetch->loc_id' AND dated < x.pdate ORDER BY dated DESC LIMIT 1 )) OR (x.out_app_status='3' AND TIME(x.m_out_time) < (SELECT STR_TO_DATE(from_time, '%l:%i %p') FROM hr_timing WHERE office='$fetch->loc_id' AND dated < x.pdate ORDER BY dated DESC LIMIT 1 ))) AND x.pdate = '$pdate' AND x.mstr_emp_id='$emp_id'
    AND NOT EXISTS(SELECT y.dated FROM hr_leave_app z, hr_chk_leave y WHERE z.unique_id=y.unique_id AND x.pdate BETWEEN z.from_date AND z.to_date AND z.name='$emp_id' AND z.first_approve_status = '1' AND z.cncl_status <> '1' AND y.`dated`=x.`pdate` AND (y.fullday='fullday' OR y.fullday='1'))
    AND DAYNAME(pdate) not in ('Sunday') 
    AND NOT EXISTS(SELECT k.dated FROM hr_common_holidays k,hr_holidays l WHERE k.unique_id=l.unique_id AND l.comm_app_status = '1' AND l.office='$fetch->loc_id' AND l.year='$year' AND k.dated = x.pdate) 
    AND NOT EXISTS(SELECT n.dated FROM hr_holidays m, hr_addional_holidays n WHERE m.unique_id=n.unique_id AND m.add_app_status = '1' AND m.office='$fetch->loc_id' AND m.year='$year' AND n.dated = x.pdate)
    AND NOT EXISTS(SELECT DATE(p.intime) AS oddate1 FROM hr_outstation_duty p WHERE p.p_name='$emp_id' AND p.od_type='Onduty' AND DATE(p.intime)=x.pdate AND p.ofc_intime='After' AND DATE(p.outtime)=x.pdate AND p.ofc_outtime='After' AND p.od_status= 'Approved')
    AND NOT EXISTS(SELECT DATE(q.intime) AS oddate2 FROM hr_outstation_duty q WHERE q.p_name='$emp_id' AND q.od_type='Outstation Duty' AND DATE(q.intime)=x.pdate AND q.ofc_intime='After' AND q.od_status= 'Approved')GROUP BY x.pdate");
              
              $ttlfulabsntrw = mysqli_num_rows($ttlfulabsnt1);
              
              
              
              // Third deduction for after break punch out without approval....
              /*$ttlhlfabsntpout3 = mysqli_query($con,"SELECT x.pdate FROM hr_attendance_mstr x WHERE x.in_app_status IN ('1','3') 
    AND ((x.out_app_status='1' AND x.p_out_time > (SELECT STR_TO_DATE(from_time, '%l:%i %p') FROM hr_timing WHERE office='$loc_id' AND dated < x.pdate ORDER BY dated DESC LIMIT 1 ) 
    AND x.p_out_time < (SELECT SUBTIME(STR_TO_DATE(out_time, '%l:%i %p'),'01:00:00') FROM hr_timing WHERE office='$loc_id' AND dated < x.pdate ORDER BY dated DESC LIMIT 1 )) OR ((x.out_app_status='2' OR x.out_app_status='3') AND TIME(x.m_out_time) > (SELECT STR_TO_DATE(from_time, '%l:%i %p') FROM hr_timing WHERE office='$loc_id' AND dated < x.pdate ORDER BY dated DESC LIMIT 1 ) 
    AND TIME(x.m_out_time) < (SELECT SUBTIME(STR_TO_DATE(out_time, '%l:%i %p'), '01:00:00') FROM hr_timing WHERE office='$loc_id' AND dated < x.pdate ORDER BY dated DESC LIMIT 1 ))) AND x.pdate = '$newDate' AND x.mstr_emp_id='$emp_id' 
    AND NOT EXISTS(SELECT y.dated FROM hr_leave_app z, hr_chk_leave y WHERE z.unique_id=y.unique_id AND x.pdate BETWEEN z.from_date AND z.to_date AND z.name='$emp_id' AND z.first_approve_status = '1' AND z.cncl_status <> '1' AND (y.second_half='2nd_half' OR y.second_half='0.5'))
    AND DAYNAME(pdate) NOT IN ('Sunday')
    AND NOT EXISTS(SELECT a.dated FROM hr_od a WHERE a.office='$loc_id' AND a.dated= '$newDate' AND a.out_time > (SELECT STR_TO_DATE(out_time, '%l:%i %p') FROM hr_timing WHERE office='$loc_id' AND dated < x.pdate ORDER BY dated DESC LIMIT 1 ))
    AND NOT EXISTS(SELECT k.dated FROM hr_common_holidays k,hr_holidays l WHERE k.unique_id=l.unique_id AND l.office='$loc_id' AND l.year='$year' AND k.dated = x.pdate) 
    AND NOT EXISTS(SELECT n.dated FROM hr_holidays m, hr_addional_holidays n WHERE m.id=n.holiday_id AND m.office='$loc_id' AND m.year='$year' AND n.dated = x.pdate)
    AND NOT EXISTS(SELECT DATE(p.intime) AS oddate1 FROM hr_outstation_duty p WHERE p.p_name='$emp_id' AND p.od_type='Onduty' AND DATE(p.intime)=x.pdate AND p.ofc_intime='After' AND DATE(p.outtime)=x.pdate AND p.ofc_outtime='After' AND p.od_status= 'Approved')
    AND NOT EXISTS(SELECT DATE(q.intime) AS oddate2 FROM hr_outstation_duty q WHERE q.p_name='$emp_id' AND q.od_type='Outstation Duty' AND DATE(q.intime)=x.pdate AND q.ofc_intime='After' AND q.od_status= 'Approved')GROUP BY x.pdate");
              $ttlhlfabsntpoutrw = mysqli_fetch_object($ttlhlfabsntpout3);
              $ttlhlfabsntpoutrws = mysqli_num_rows($ttlhlfabsntpout3);

    */


    //Total halfday deduction as per punch in after break time but not taken any first half leave... .
      $ttlhlfabsntpin = mysqli_query($con,"SELECT x.pdate FROM hr_attendance_mstr x WHERE x.in_app_status IN ('1','3') 
    AND ((x.in_app_status='1' AND x.p_in_time > (SELECT STR_TO_DATE(from_time, '%l:%i %p') FROM hr_timing WHERE office='$fetch->loc_id' AND dated < x.pdate ORDER BY dated DESC LIMIT 1 ) 
    AND x.p_in_time < (SELECT SUBTIME(STR_TO_DATE(out_time, '%l:%i %p'),'01:00:00') FROM hr_timing WHERE office='$loc_id' AND dated < x.pdate ORDER BY dated DESC LIMIT 1 )) OR (x.in_app_status='3' AND x.m_in_time > (SELECT STR_TO_DATE(from_time, '%l:%i %p') FROM hr_timing WHERE office='$fetch->loc_id' AND dated < x.pdate ORDER BY dated DESC LIMIT 1 ) 
    AND x.m_in_time < (SELECT SUBTIME(STR_TO_DATE(out_time, '%l:%i %p'), '01:00:00') FROM hr_timing WHERE office='$fetch->loc_id' AND dated < x.pdate ORDER BY dated DESC LIMIT 1 ))) AND x.pdate='$pdate' AND x.mstr_emp_id='$emp_id' 
    AND NOT EXISTS(SELECT y.dated FROM hr_leave_app z, hr_chk_leave y WHERE z.unique_id=y.unique_id AND x.pdate BETWEEN z.from_date AND z.to_date AND z.name='$emp_id' AND z.first_approve_status = '1' AND z.cncl_status <> '1' AND y.dated=x.pdate AND (y.first_half='1st_half' OR y.second_half='0.5'))
    AND DAYNAME(pdate) NOT IN ('Sunday') 
    AND NOT EXISTS(SELECT k.dated FROM hr_common_holidays k,hr_holidays l WHERE k.unique_id=l.unique_id AND l.comm_app_status = '1' AND l.office='$fetch->loc_id' AND l.year='$year' AND k.dated = x.pdate) 
    AND NOT EXISTS(SELECT n.dated FROM hr_holidays m, hr_addional_holidays n WHERE m.unique_id=n.unique_id AND m.add_app_status = '1' AND m.office='$fetch->loc_id' AND m.year='$year' AND n.dated = x.pdate)
    AND NOT EXISTS(SELECT DATE(p.intime) AS oddate1 FROM hr_outstation_duty p WHERE p.p_name='$emp_id' AND p.od_type='Onduty' AND DATE(p.intime)=x.pdate AND p.ofc_intime='Before' AND DATE(p.outtime)=x.pdate AND p.od_status= 'Approved')
    AND NOT EXISTS(SELECT DATE(q.intime) AS oddate2 FROM hr_outstation_duty q WHERE q.p_name='$emp_id' AND q.od_type='Outstation Duty' AND DATE(q.intime)=x.pdate AND q.ofc_outtime='Before' AND q.od_status= 'Approved')GROUP BY x.pdate");
                

              $ttlhlfabsntpinrw = mysqli_num_rows($ttlhlfabsntpin);
              
              
              
              
              
              //Half day deduction for in time between 1 hr 10 minutes to 1:30 pm///
    $halfdydctnin = mysqli_query($con,"SELECT x.pdate FROM hr_attendance_mstr x WHERE x.in_app_status IN ('1','3') AND ((x.in_app_status='1' AND x.p_in_time > (SELECT ADDTIME(STR_TO_DATE(in_time, '%l:%i %p'), '01:10:00') FROM hr_timing WHERE office='$fetch->loc_id' AND dated < x.pdate ORDER BY dated DESC LIMIT 1) AND x.p_in_time < (SELECT STR_TO_DATE(from_time, '%l:%i %p') FROM hr_timing WHERE office='$fetch->loc_id' AND dated < x.pdate ORDER BY dated DESC LIMIT 1 )) OR (x.in_app_status='3' AND x.m_in_time > (SELECT ADDTIME(STR_TO_DATE(in_time, '%l:%i %p'), '01:10:00') FROM hr_timing WHERE office='$fetch->loc_id' AND dated < x.pdate ORDER BY dated DESC LIMIT 1) AND x.m_in_time < (SELECT STR_TO_DATE(from_time, '%l:%i %p') FROM hr_timing WHERE office='$fetch->loc_id' AND dated < x.pdate ORDER BY dated DESC LIMIT 1 ))) AND x.pdate='$pdate' AND x.mstr_emp_id='$emp_id' AND NOT EXISTS(SELECT k.dated FROM hr_leave_app z, hr_chk_leave k WHERE z.unique_id=k.unique_id AND z.name='$emp_id' AND x.pdate BETWEEN z.from_date AND z.to_date AND k.dated=x.pdate AND z.cncl_status <> '1' AND (k.first_half='1st_half' OR k.first_half='0.5') AND z.first_approve_status='1') AND NOT EXISTS(SELECT DATE(k.intime) AS oddate1l FROM hr_outstation_duty k WHERE k.p_name='$emp_id' AND x.pdate=date(k.intime) AND k.ofc_intime = 'Before' AND k.od_status= 'Approved' AND k.od_type = 'Onduty') AND DAYNAME(pdate) NOT IN ('Sunday') AND NOT EXISTS(SELECT k.dated FROM hr_common_holidays k,hr_holidays l WHERE k.unique_id=l.unique_id AND l.comm_app_status = '1' AND l.office='$fetch->loc_id' AND l.year='$year' AND k.dated = x.pdate) AND NOT EXISTS(SELECT n.dated FROM hr_holidays m, hr_addional_holidays n WHERE m.unique_id=n.unique_id AND m.add_app_status = '1' AND m.office='$fetch->loc_id' AND m.year='$year' AND n.dated = x.pdate)");
            
              
              $halfdydctninrw = mysqli_num_rows($halfdydctnin);


    //Half day deduction for out time between 1.30 pm to early 45 minutes..
    $halfdydctnout = mysqli_query($con,"SELECT x.pdate FROM hr_attendance_mstr x WHERE x.in_app_status IN ('1','3') 
    AND (
    (x.out_app_status='1' AND x.p_out_time > (SELECT STR_TO_DATE(from_time, '%l:%i %p') FROM hr_timing WHERE office='$fetch->loc_id' AND dated < x.pdate ORDER BY dated DESC LIMIT 1) AND x.p_out_time < (SELECT SUBTIME(STR_TO_DATE(out_time, '%l:%i %p'),'01:10:00') FROM hr_timing WHERE office='$fetch->loc_id' AND dated < x.pdate ORDER BY dated DESC LIMIT 1 )
    ) 
    OR 
    (x.out_app_status='3' AND TIME(x.m_out_time) > (SELECT STR_TO_DATE(from_time, '%l:%i %p') FROM hr_timing WHERE office='$fetch->loc_id' AND dated<x.pdate ORDER BY dated DESC LIMIT 1) AND TIME(x.m_out_time) < (SELECT SUBTIME(STR_TO_DATE(out_time, '%l:%i %p'), '01:10:00') FROM hr_timing WHERE office='$fetch->loc_id' AND dated < x.pdate ORDER BY dated DESC LIMIT 1 )
    )
    ) AND x.pdate='$pdate' AND x.mstr_emp_id='$emp_id' 
    AND NOT EXISTS(SELECT y.dated FROM hr_leave_app z, hr_chk_leave y WHERE z.unique_id=y.unique_id AND x.pdate BETWEEN z.from_date AND z.to_date AND z.name='$emp_id' AND z.first_approve_status = '1' AND z.cncl_status<>'1' AND y.dated=x.pdate AND (y.second_half='2nd_half' OR y.second_half='0.5')) 
    AND DAYNAME(pdate) NOT IN ('Sunday') 
    AND NOT EXISTS(SELECT a.dated FROM hr_od a WHERE a.office='$fetch->loc_id' AND a.dated= x.pdate AND a.out_time < (SELECT STR_TO_DATE(out_time, '%l:%i %p') FROM hr_timing WHERE office='$fetch->loc_id' AND dated < x.pdate ORDER BY dated DESC LIMIT 1 ))
    AND NOT EXISTS(SELECT k.dated FROM hr_common_holidays k,hr_holidays l WHERE k.unique_id=l.unique_id AND l.comm_app_status = '1' AND l.office='$fetch->loc_id' AND l.year='$year' AND k.dated = x.pdate) 
    AND NOT EXISTS(SELECT n.dated FROM hr_holidays m, hr_addional_holidays n WHERE m.unique_id=n.unique_id AND m.add_app_status = '1' AND m.office='$fetch->loc_id' AND m.year='$year' AND n.dated = x.pdate) 
    AND NOT EXISTS(SELECT DATE(p.intime) AS oddate1 FROM hr_outstation_duty p WHERE p.p_name='$emp_id' AND p.od_type='Onduty' AND DATE(p.intime)=x.pdate AND p.ofc_intime='After' AND DATE(p.outtime)=x.pdate AND p.ofc_outtime='After' AND p.od_status= 'Approved') 
    AND NOT EXISTS(SELECT DATE(q.intime) AS oddate2 FROM hr_outstation_duty q WHERE q.p_name='$emp_id' AND q.od_type='Outstation Duty' AND DATE(q.intime)=x.pdate AND q.ofc_intime='After' AND q.od_status= 'Approved')GROUP BY x.pdate");
              $halfdydctnoutrw = mysqli_num_rows($halfdydctnout);

              }



          //Checking for off duty.
          if($ConverDateTomatch == "sunday" || $holi>0 || $adhldy>0)
          {
              //Checking wheather Out Station Duty exist or not...
              $offoddtl = mysqli_query($con,"SELECT COUNT(*) AS offod FROM hr_outstation_duty WHERE ((date(intime)<='$pdate' AND outtime='0000-00-00 00:00:00') OR ('$pdate' BETWEEN date(intime) AND date(outtime))) AND od_type='Offduty' AND od_status='Approved' AND p_name='$emp_id'");
              $offoddtlrs = mysqli_fetch_object($offoddtl);
              $offod=$offoddtlrs->offod;
          }
    //Late Come Early Go deduction status.......................................


    //Late Come Count...
    $ttlqry4 = mysqli_query($con,"SELECT x.pdate FROM hr_attendance_mstr x WHERE x.in_app_status IN ('1','3') AND ((x.in_app_status='1' AND x.p_in_time > (SELECT ADDTIME(STR_TO_DATE(in_time, '%l:%i %p'), '00:45:00') FROM hr_timing WHERE office='$fetch->loc_id' AND dated < x.pdate ORDER BY dated DESC LIMIT 1) AND x.p_in_time < (SELECT ADDTIME(STR_TO_DATE(in_time, '%l:%i %p'), '01:10:00') FROM hr_timing WHERE office='$fetch->loc_id' AND dated < x.pdate ORDER BY dated DESC LIMIT 1)) OR (x.in_app_status='3' AND x.m_in_time > (SELECT ADDTIME(STR_TO_DATE(in_time, '%l:%i %p'), '00:45:00') FROM hr_timing WHERE office='$fetch->loc_id' AND dated < x.pdate ORDER BY dated DESC LIMIT 1) AND x.m_in_time < (SELECT ADDTIME(STR_TO_DATE(in_time, '%l:%i %p'), '01:10:00') FROM hr_timing WHERE office='$fetch->loc_id' AND dated < x.pdate ORDER BY dated DESC LIMIT 1 ))) AND x.pdate='$pdate' AND x.mstr_emp_id='$emp_id' AND NOT EXISTS(SELECT k.dated FROM hr_leave_app z, hr_chk_leave k WHERE z.unique_id=k.unique_id AND z.name='$emp_id' AND x.pdate BETWEEN z.from_date AND z.to_date AND k.dated=x.pdate AND z.cncl_status <> '1' AND (k.first_half='1st_half' OR k.first_half='0.5') AND z.first_approve_status='1') AND NOT EXISTS(SELECT DATE(k.intime) AS oddate1l FROM hr_outstation_duty k WHERE k.p_name='$emp_id' AND x.pdate=date(k.intime) AND k.ofc_intime = 'Before' AND k.od_status= 'Approved' AND k.od_type = 'Onduty') AND DAYNAME(pdate) NOT IN ('Sunday') AND NOT EXISTS(SELECT k.dated FROM hr_common_holidays k,hr_holidays l WHERE k.unique_id=l.unique_id AND l.comm_app_status = '1' AND l.office='$fetch->loc_id' AND l.year='$year' AND k.dated = x.pdate) AND NOT EXISTS(SELECT n.dated FROM hr_holidays m, hr_addional_holidays n WHERE m.unique_id=n.unique_id AND m.add_app_status = '1' AND m.office='$fetch->loc_id' AND m.year='$year' AND n.dated = x.pdate)");

    $latecmrw = mysqli_num_rows($ttlqry4);



    //Early Go Count......
    $ttlfrtherly = mysqli_query($con,"SELECT x.pdate FROM hr_attendance_mstr x WHERE x.in_app_status IN('1','3') AND ((x.out_app_status='1' AND x.p_out_time > (SELECT SUBTIME(STR_TO_DATE(out_time, '%l:%i %p'),'01:10:00') FROM hr_timing WHERE office='$fetch->loc_id' AND dated < x.pdate ORDER BY dated DESC LIMIT 1) AND x.p_out_time < (SELECT SUBTIME(STR_TO_DATE(out_time, '%l:%i %p'),'00:45:00') FROM hr_timing WHERE office='$fetch->loc_id' AND dated < x.pdate ORDER BY dated DESC LIMIT 1 )) OR ( x.out_app_status='3' AND TIME(x.m_out_time) > (SELECT SUBTIME(STR_TO_DATE(out_time, '%l:%i %p'),'01:10:00') FROM hr_timing WHERE office='$fetch->loc_id' AND dated < x.pdate ORDER BY dated DESC LIMIT 1) AND TIME(x.m_out_time) < (SELECT SUBTIME(STR_TO_DATE(out_time, '%l:%i %p'), '00:45:00') FROM hr_timing WHERE office='$fetch->loc_id' AND dated < x.pdate ORDER BY dated DESC LIMIT 1))) AND x.pdate='$pdate' AND x.mstr_emp_id='$emp_id' AND NOT EXISTS(SELECT y.dated FROM hr_leave_app z, hr_chk_leave y WHERE z.unique_id=y.unique_id AND x.pdate BETWEEN z.from_date AND z.to_date AND z.name='$emp_id' AND z.first_approve_status = '1' AND z.cncl_status <> '1' AND y.dated=x.pdate AND (y.second_half='2nd_half' OR y.second_half='0.5')) AND DAYNAME(pdate) NOT IN ('Sunday') AND NOT EXISTS(SELECT a.dated FROM hr_od a WHERE a.office='$fetch->loc_id' AND a.dated= x.pdate AND a.out_time < (SELECT STR_TO_DATE(out_time, '%l:%i %p') FROM hr_timing WHERE office='$fetch->loc_id' AND dated < x.pdate ORDER BY dated DESC LIMIT 1 )) AND NOT EXISTS(SELECT k.dated FROM hr_common_holidays k,hr_holidays l WHERE k.unique_id=l.unique_id AND l.comm_app_status = '1' AND l.office='$fetch->loc_id' AND l.year='$year' AND k.dated = x.pdate) AND NOT EXISTS(SELECT n.dated FROM hr_holidays m, hr_addional_holidays n WHERE m.unique_id=n.unique_id AND m.add_app_status = '1' AND m.office='$fetch->loc_id' AND m.year='$year' AND n.dated = x.pdate) AND NOT EXISTS(SELECT DATE(p.intime) AS oddate1 FROM hr_outstation_duty p WHERE p.p_name='$emp_id' AND p.od_type='Onduty' AND DATE(p.intime)=x.pdate AND p.ofc_intime='After' AND DATE(p.outtime)=x.pdate AND p.ofc_outtime='After' AND p.od_status= 'Approved') AND NOT EXISTS(SELECT DATE(q.intime) AS oddate2 FROM hr_outstation_duty q WHERE q.p_name='$emp_id' AND q.od_type='Outstation Duty' AND DATE(q.intime)=x.pdate AND q.ofc_intime='After' AND q.od_status= 'Approved')GROUP BY x.pdate");

    $earlygorw = mysqli_num_rows($ttlfrtherly);


    //Sunday or not..
    //Holiday or not..
    //Additional Holiday....
    // echo $halfdydctnoutrw;
    
    if($ConverDateTomatch == "sunday"){ $status='S'; 
    if($offod>0){ $status='OFF OD';}} 
    else if($holi>0){ $status='H';  
    if($offod>0){  $status='OFF OD'; } }
    else if($adhldy>0){ $status='AH'; if($offod>0){ $status='OFF OD'; }}
    //Absent or not....
    // echo 'hi';
    if($fetch->in_app_status == '0' || $fetch->in_app_status == '2' || $fetch->in_app_status == '4' || $fetch->in_app_status == '5'){
    //echo 'hi';
    if($ftchflrs > 0)
      {
        //echo 'FL.';
        $status='FL';
        
      }
    else if($od>0)
      {
        
        $status='OSD'; 
      }
    else if($ConverDateTomatch != "sunday" && $holi == 0 && $adhldy == 0)
    {
        $status='A';
    }

    }
    else{
    if($pdate > '2023-04-30')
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
        //echo 'FL.';
        $status='FL';
        
      }
    else if($ttlfulabsntrw > 0)
    {
    
        $status='A';
    
    }
    else if($outnullh > 0 || $ttlhlfabsntpinrw > 0 || $halfdydctninrw > 0 || $halfdydctnoutrw > 0)
    {
        $sum = $outnullh + $ttlhlfabsntpinrw + $halfdydctninrw + $halfdydctnoutrw;
        if($sum > 1)
          {   
          $status='A';
          }
        else{
          
          $status='HD';
        }
    }
    else if($ttlfulabsntrw > 0 || $outnullf >0 || $flddctinaoutrw>0 )
    {
    
        $status='A';
    
    }
    else{
    $status='P';
    }
    //echo $latecmrw;
    //echo $earlygorw;
    //Late Come deduction....

    if($latecmrw > 0 && $lcdcnt == 0)
    {

    $lcdcnt ++;
    }
    else if($latecmrw > 0 && $lcdcnt != 0)
    {
      $status='FHD';
    }

    //Early Go deduction....
    if($earlygorw > 0 && $egdcnt == 0)
    {

    $egdcnt ++;
    }
    else if($earlygorw > 0 && $egdcnt != 0)
    {
      $status='SHD'; 
    }





    if($pod >0)
    {
      $status='ON OD'; 
    }
    else if($fhl>0)
    {
    $status='FHL'; 
    }
    else if($shl>0)
    {
    $status='SHL'; 
    }

    }
    }//Condition for Site Employee....
        else
          {               //$year = date('Y',strtotime($newDate));
            //---------------------------------------Checking wheather the day is holiday or not.
              $holi = checkforHoliday($con,$pdate,$fetch->loc_id,$year);
            
            
            //---------------------------------------Checking wheather the day is sunday or not.
            $ConverDateTomatch = checkSunday($pdate);
            
            
            //---------------------------------------Checking wheather the day is Additional holiday or not.
            
            $adhldy = checkAdditionalholiday($con,$pdate,$fetch->loc_id,$year);


            //---------------------------------------Checking wheather the day is absent or present.
            //Checking wheather full leave exist or not...
            $ftchflrs = FullLeaveornot($con,$pdate,$emp_id2);

          //Checking wheather 1st half leave exist or not...
              $ftch1sthl = mysqli_query($con,"SELECT COUNT(*) AS fsthlf FROM hr_leave_app x, hr_chk_leave y WHERE  x.name='$emp_id' AND  '$pdate' BETWEEN x.from_date AND x.to_date AND x.unique_id=y.unique_id AND x.first_approve_status = '1' AND x.cncl_status <> '1' AND y.dated='$pdate' AND (y.first_half='1st_half' OR y.first_half='0.5')");
              $ftch1sthlrw = mysqli_fetch_object($ftch1sthl);
              $fhl = $ftch1sthlrw->fsthlf;
              
              //Checking wheather 2nd half leave exist or not...
              $ftch2ndhl = mysqli_query($con,"SELECT COUNT(*) AS scndhlf FROM hr_leave_app x, hr_chk_leave y WHERE  x.name='$emp_id' AND  '$pdate' BETWEEN x.from_date AND x.to_date AND x.unique_id=y.unique_id AND x.first_approve_status = '1' AND x.cncl_status <> '1' AND y.dated='$pdate' AND (y.second_half='2nd_half' OR y.second_half='0.5')");
              
              $ftch2ndhlrw = mysqli_fetch_object($ftch2ndhl);
              $shl = $ftch2ndhlrw->scndhlf;
              
          
            
            
          
            if($ConverDateTomatch == "sunday"){ $status='S'; } 
            else if($holi>0){ $status='H'; }
            else if($adhldy>0){ $status='AH'; }

            if($fetch->in_app_status == '1')
            {
                  
                  if($ftchflrs >0)
                  {
                    $status='FL'; 
                  }
                  else if($fhl >0)
                  {
                      $status='FHL'; 
                  }
                  else if($shl > 0)
                  {
                      $status='SHL'; 
                  }
                  
                  $status='P'; 
                  
            }
            else
            {
                  if($ftchflrs >0)
                  {
                    $status='FL'; 
                  }
                  else if($ConverDateTomatch != "sunday" && $holi == 0 && $adhldy == 0)
                  {
                    $status='A'; 
                  }

            }
            
    }
         }
          //-------New Status End


          
             
	
$lineData = array($pdate,$intime,$outtime,$latecome,$earlyleave,$duration,$status);
fputcsv($file,$lineData);
$i++;	
}
fclose($file); 


// Download
header("Content-Description: File Transfer");
header("Content-Disposition: attachment; filename=".$filename);
header("Content-Type: application/csv"); 

readfile($filename);

// deleting file
//unlink($filename);
exit();
										
} 



//---------------------------------------------------------------------------------------------------------------- Download query for PDF FORMAT.
if (isset($_POST['attendance_rptpdf']))
{
$emp_id2 = $_POST['emp_id'];
$sdate2 = $_POST['sdate'];
$edate2 = $_POST['edate'];
$id = $emp_id2;



//if(isset($_GET['did'])){


$mpdf = $mpdf = new mPDF('c',    // mode - default ''
 '',    // format - A4, for example, default ''
 0,     // font size - default 0
 '',    // default font family
 15,    // margin_left
 15,    // margin right
 16,    // margin top
 16,    // margin bottom
 9,     // margin header
 9,     // margin footer
 'P');  // L - landscape, P - portrait
 
 // Define the Header/Footer before writing anything so they appear on the first page

// Set a simple Footer including the page number
$mpdf->setFooter('{PAGENO}'); 
 
ob_start();
?>
<html lang="en">
<head>
<meta charset="utf-8">        
	<meta http-equiv="X-UA-Compatible" content="IE=edge">        
	<meta name="viewport" content="width=device-width, initial-scale=1">       
	
<!-- Bootstrap Core CSS -->

        <link href="../../css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div id="page_print">
 <div id="print_header">
 </div>
 
 <div id="print_body">

	<div class="full_page">
        
      
        <div class="row" style="height:auto;border: 2px solid black;margin-left:20px;margin-top:50px;margin-right:20px;background-color:#B3B6B7; text-align: center;" >
           <b>MONTHLY ATTENDANCE SHEET</b>
        </div>
<div class="row" style="height:auto;border: 2px solid black;margin-left:20px;margin-top:5px;margin-right:20px;" >
    <?php 
    
    
    $getempmstrref = mysqli_query($con,"SELECT mstr_ref_id FROM mstr_emp WHERE id='$emp_id2'");
    $getempmstrrefrs = mysqli_fetch_object($getempmstrref);
    $m_ref = $getempmstrrefrs->mstr_ref_id;
    if($m_ref == 0){
			
    $getempdtl = mysqli_query($con,"SELECT x.fullname,y.date_of_joining, y.position,z.dept_name, k.lname, l.organisation FROM mstr_emp x, hr_employee_service_register y, hr_department z, hr_location k ,prj_organisation l WHERE x.id=y.emp_name AND y.department_id= z.id AND y.location_id=k.id AND y.org_nm=l.id AND x.id='$emp_id2'");
       
                    
    } else {
          
    $getempdtl = mysqli_query($con,"SELECT x.id, x.mstr_ref_id, x.fullname, y.date_of_joining,  y.position,z.dept_name, k.lname, l.organisation FROM mstr_emp x, hr_employee_service_register y, hr_department z, hr_location k, prj_organisation l WHERE x.mstr_ref_id=y.ref_id AND y.department_id= z.id AND y.location_id=k.id AND y.org_nm=l.id AND y.ref_id='$m_ref'");
                                                               
    }
    $getempdtlrs =mysqli_fetch_object($getempdtl);
    $fdate = date('F',strtotime($sdate2));
    
    ?>
   <table>
     
       <tr><td style="padding-left:5px;"><b>EMPLOYEE NAME:</b></td><td style="padding-left:3px;"> <?php echo $getempdtlrs->fullname;?></td><td style="padding-left:5px;"><b>ORGANISATION:</b></td><td style="padding-left:3px;"><?php echo $getempdtlrs->organisation;?></td></tr>
       <tr><td style="padding-left:5px;"><b>DESIGNATION:</b></td><td style="padding-left:3px;"> <?php echo $getempdtlrs->position;?></td><td style="padding-left:5px;"><b>DEPARTMENT:</b></td><td style="padding-left:3px;"><?php echo $getempdtlrs->dept_name;?></td></tr>
       <tr><td style="padding-left:5px;"><b>MONTH:</b></td><td> <?php echo $fdate?></td></tr>
    </table>
        </div>
   
        <table style="height:600px;border: 2px solid black;margin-left:20px;margin-top:5px;margin-right:20px;padding-top:20px;">
            <tr style="border:2px splid black; background-color:gray;"> <th style="height:100%;width:100%;padding-left:7px;border: 2px solid black;">DATE</th><th style="height:100%;width:100%;border: 2px solid black;">IN TIME</th><th style="height:100%;width:100%;border: 2px solid black;">OUT TIME</th><th style="height:100%;width:100%;border: 2px solid black;">LATE COME</th><th style="height:100%;width:100%;border: 2px solid black;">EARLY LEAVE</th><th style="height:100%;width:100%;border: 2px solid black;">DURATION</th><th style="height:100%;width:100%;border: 2px solid black;">STATUS</th></tr>
           
       
        <?php 
        
        $ftchpdfdata = mysqli_query($con,"select x.* from hr_attendance_mstr x where x.mstr_emp_id='$emp_id2' AND x.pdate BETWEEN '$sdate2' AND '$edate2'");	

while($ftchpdfdatars = mysqli_fetch_object($ftchpdfdata))
	{   	
		
        $pdate = $ftchpdfdatars->pdate;
        $newDate = $pdate;
			?>
        
        <tr style="border: 2px solid black;">
            <td style="height:100%;width:100%;padding-left:7px;border: 2px solid black;"><?php echo  $ftchpdfdatars->pdate;?></td>
            <td style="height:100%;width:100%;padding-left:7px;border: 2px solid black;">
              <?php
              
              //------New In-Time Start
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
                   
                   $attdata = checkattendance($con,$unique_ids,$id);
                   //  echo '<pre>';
                   //  print_r($attdata);
                   if($attdata[0] > 0)
                   {
                      $inTimeQry_a = "SELECT att_in_time FROM attendance_status WHERE mstr_emp_id='$id' AND att_date='$newDate'";
                      $inTimeQry_b = mysqli_query($con, $inTimeQry_a);
                        $inTimeQry = mysqli_fetch_object($inTimeQry_b);
                      echo $att_in_time = $inTimeQry->att_in_time;
                   }else{
                      if($p_in_times!='00:00:00' && ($m_in_times!='00:00:00' && $in_app_statuss == '3') && ($od_in_times!='00:00:00' && $od_in_times!=NULL)){
                         $inTimes = MIN($p_in_times, $m_in_times, $od_in_times);
                      }
                      if($p_in_times!='00:00:00' && ($m_in_times=='00:00:00' || ($m_in_times!='00:00:00' && $in_app_statuss != '3')) && ($od_in_times=='00:00:00' || $od_in_times==NULL)){
                            $inTimes = $p_in_times;
                      }
                      if($p_in_times!='00:00:00' && ($m_in_times!='00:00:00' && $in_app_statuss == '3') && ($od_in_times=='00:00:00' || $od_in_times==NULL)){
                            $inTimes = MIN($p_in_times, $m_in_times);
                      }
                      if($p_in_times!='00:00:00' && ($m_in_times=='00:00:00' || ($m_in_times!='00:00:00' && $in_app_statuss != '3')) && ($od_in_times!='00:00:00' && $od_in_times!=NULL)){
                            $inTimes = MIN($p_in_times, $od_in_times);
                      }
                      if($p_in_times=='00:00:00' && ($m_in_times!='00:00:00' && $in_app_statuss == '3') && ($od_in_times!='00:00:00' && $od_in_times!=NULL)){
                            $inTimes = MIN($m_in_times, $od_in_times);
                      }
                      if($p_in_times=='00:00:00' && ($m_in_times!='00:00:00' && $in_app_statuss == '3') && ($od_in_times=='00:00:00' || $od_in_times==NULL)){
                            $inTimes = $m_in_times;
                      }
                      if($p_in_times=='00:00:00' && ($m_in_times=='00:00:00' || ($m_in_times!='00:00:00' && $in_app_statuss != '3')) && ($od_in_times!='00:00:00' && $od_in_times!=NULL)){
                            $inTimes = $od_in_times;
                      }
                      if($p_in_times=='00:00:00' && ($m_in_times=='00:00:00' || ($m_in_times!='00:00:00' && $in_app_statuss != '3')) && ($od_in_times=='00:00:00' || $od_in_times==NULL)){
                            $inTimes = $m_in_times;
                      }
                      // will add corrent month time...
                      echo $inTimes;
                   }
                }
             }else{
                if($ftchpdfdatars->loc_type == 'office' || $ftchpdfdatars->loc_type == 'fact')
                {
                    $ftchtm = mysqli_query($con,"SELECT in_time FROM hr_timing WHERE office='$ftchpdfdatars->loc_id' AND dated < '$pdate' ORDER BY dated DESC LIMIT 1");
                    $ftchtmrs = mysqli_fetch_object($ftchtm);
                    $mstrin = $ftchtmrs->in_time;
                    $mstrin2 =date('H:i:s',strtotime($mstrin));
                    //echo $row['p_in_time'];
                      if($ftchpdfdatars->f_in_time != '0000-00-00 00:00:00' )
                      {
                          //echo 'hi';
                          $fptm=$ftchpdfdatars->f_in_time;
                              $intime=date('H:i:s',strtotime($fptm));
                              echo $intime;
                      }
                    else if($ftchpdfdatars->p_in_time != '00:00:00' && $ftchpdfdatars->p_in_time == $mstrin2)
                          {
                        //echo 'hlo';
                              $ptm=$ftchpdfdatars->p_in_time;
                              $intime=date('H:i:s',strtotime($ptm));
                              echo $intime;
                    
                            }
                      else if($ftchpdfdatars->p_in_time != '00:00:00' && $ftchpdfdatars->p_in_time > $mstrin2)
                            {
                            //echo 'df';
                                $chkod = mysqli_query($con,"SELECT id FROM hr_outstation_duty WHERE p_name = '$emp_id2' AND od_status='Approved' AND ((od_type='Onduty' AND date(intime)='$pdate' AND ofc_intime='Before') OR (od_type='Outstation Duty' AND date(outtime)='$pdate' AND ofc_outtime='Before'))");
                                $chkodrw = mysqli_num_rows($chkod);
                                if($chkodrw>0)
                                  {
                          
                                    $intime =$mstrin2;
                                      echo $intime;
                        
                                    }
                                else{
                                    $ptm=$ftchpdfdatars->p_in_time;
                                    $intime=date('H:i:s',strtotime($ptm));
                                      echo $intime;
                                      }
                    
                    
                            }
                      else if($ftchpdfdatars->p_in_time != '00:00:00' && $ftchpdfdatars->p_in_time < $mstrin2)
                            {
                          //echo 'gh';
                                $ptm=$ftchpdfdatars->p_in_time;
                                $intime=date('H:i:s',strtotime($ptm));
                                echo $intime;
                            }
                      else if($ftchpdfdatars->m_in_time != '00:00:00' && $ftchpdfdatars->m_in_time == $mstrin2)
                            {
                          //echo 'kl';
                                $mtm=$ftchpdfdatars->m_in_time;
                                $intime=date('H:i:s',strtotime($mtm));
                                echo $intime;
                            } 
                      else if($ftchpdfdatars->m_in_time != '00:00:00' && $ftchpdfdatars->m_in_time > $mstrin2)
                            {
                          //echo 'jk';
                    
                                $chkodmin = mysqli_query($con,"SELECT id FROM hr_outstation_duty WHERE '$pdate' BETWEEN intime AND outtime AND ofc_intime='Before' AND od_status='Approved' and p_name = '$emp_id2'");
                                $chkodminrw = mysqli_num_rows($chkodmin);
                                if($chkodminrw>0)
                                  {
                        
                                      $intime =$mstrin2;
                                      echo $intime;
                                    }
                                else{
                                    $mtm=$ftchpdfdatars->m_in_time;
                                    $intime=date('H:i:s',strtotime($mtm));
                                    echo $intime;
                                    }
    
                                }
                      else if($ftchpdfdatars->m_in_time != '00:00:00' && $ftchpdfdatars->m_in_time < $mstrin2)
                                {
                        // echo 'lm';
                                  $mtm=$ftchpdfdatars->m_in_time;
                                  $intime=date('H:i:s',strtotime($mtm));
                                    echo $intime;
                                  }
                      else {
                              $intime='00:00:00';
                              echo $intime;
                            }
                }
                else
                {
                    $intime='00:00:00';
                    echo $intime;
                }
             }

              //------New Out-Time End
              
              
                     ?>
                                                      </td>
            <td style="height:100%;width:100%;padding-left:7px;border: 2px solid black;">
              <?php
                //------New Out-Time Start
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
                     // echo 'unique_ids :- '.$unique_ids.'---'.$id;
                     //Checking for attendance processed record.
                     $attdata = checkattendance($con,$unique_ids,$id);
                     //  echo '<pre>';
                     //  print_r($attdata);
                     if($attdata[0] > 0)
                     {
                        $inTimeQry_a = "SELECT att_out_time FROM attendance_status WHERE mstr_emp_id='$id' AND att_date='$newDate'";
                        $inTimeQry_b = mysqli_query($con, $inTimeQry_a);
                        $inTimeQry = mysqli_fetch_object($inTimeQry_b);
                        echo $att_out_time = $inTimeQry->att_out_time;
                     }else{
                        if($p_out_times!='00:00:00' && ($m_out_times!='00:00:00' && $out_app_statuss == '3') && ($od_out_times!='00:00:00' && $od_out_times!=NULL)){
                           $outTimes = MAX($p_out_times, $m_out_times, $od_out_times);
                        }
                        if($p_out_times!='00:00:00' && ($m_out_times=='00:00:00' || ($m_out_times!='00:00:00' && $out_app_statuss != '3')) && ($od_out_times=='00:00:00' || $od_out_times==NULL)){
                              $outTimes = $p_out_times;
                        }
                        if($p_out_times!='00:00:00' && ($m_out_times!='00:00:00' && $out_app_statuss == '3') && ($od_out_times=='00:00:00' || $od_out_times==NULL)){
                              $outTimes = MAX($p_out_times, $m_out_times);
                        }
                        if($p_out_times!='00:00:00' && ($m_out_times=='00:00:00' || ($m_out_times!='00:00:00' && $out_app_statuss != '3')) && ($od_out_times!='00:00:00' && $od_out_times!=NULL)){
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
                        echo $outTimes;
                     }
                  }
                }else{
                  if($ftchpdfdatars->loc_type == 'office' || $ftchpdfdatars->loc_type == 'fact')
                  {
                    if($ftchpdfdatars->in_app_status == '1' || $ftchpdfdatars->in_app_status == '3' )
                    {
                      //echo $row['p_out_time'].'<br>';
                      $ftchotm = mysqli_query($con,"SELECT out_time FROM hr_timing WHERE office='$ftchpdfdatars->loc_id' ORDER BY id DESC LIMIT 1");
                      $ftchotmrs = mysqli_fetch_object($ftchotm);
                      $mstrout=$ftchotmrs->out_time;
                      $mstrout2 =date('H:i:s',strtotime($mstrout));
                      //echo $mstrout2;
                      if($ftchpdfdatars->f_out_time != '0000-00-00 00:00:00' )
                      {
                        $fotm = $ftchpdfdatars->f_out_time;
                        $outtime = date('H:i:s',strtotime($fotm));
                        echo $outtime;
                      } 
                      else if($ftchpdfdatars->p_out_time != '00:00:00' && $ftchpdfdatars->p_out_time == $mstrout2 )
                      {
                                  $potm = $ftchpdfdatars->p_out_time;
                                  $outtime=date('H:i:s',strtotime($potm));
                                  echo $outtime;
                      }
                      else if($ftchpdfdatars->p_out_time != '00:00:00' && $ftchpdfdatars->p_out_time < $mstrout2)
                        {
                          $chkodotm = mysqli_query($con,"SELECT id FROM hr_outstation_duty WHERE '$pdate'=DATE(outtime) AND ofc_outtime='After' AND od_status='Approved' and p_name = '$emp_id2'");
                          $chkodotmrw = mysqli_num_rows($chkodotm);
                            if($chkodotmrw>0)
                                {
                                
                                  $outtime =$mstrout2;
                                  echo $outtime;
                              
                                }
                            else{
                                  
                                  $potm=$ftchpdfdatars->p_out_time;
                                  $outtime=date('H:i:s',strtotime($potm));
                                  echo $outtime;
                                }
                          
                          
                        }
                      else if($ftchpdfdatars->p_out_time != '00:00:00' && $ftchpdfdatars->p_out_time==$mstrout2)
                        {
                            
                                  $potm=$ftchpdfdatars->p_out_time;
                                  $outtime=date('H:i:s',strtotime($potm));
                                  echo $outtime;
                      }
                      else if($ftchpdfdatars->p_out_time != '00:00:00' && $ftchpdfdatars->p_out_time>$mstrout2)
                        {
                            
                                  $potm=$ftchpdfdatars->p_out_time;
                                  $outtime=date('H:i:s',strtotime($potm));
                                  echo $outtime;
                      }
                      else if($ftchpdfdatars->m_out_time != '0000-00-00 00:00:00' && $ftchpdfdatars->m_out_time == $mstrout2 && $ftchpdfdatars->out_app_status == '3')
                        {
                          
                              $motm=$ftchpdfdatars->m_out_time;
                              $outtime=date('H:i:s',strtotime($motm));
                              echo $outtime;
                      }
                      else if($ftchpdfdatars->m_out_time != '0000-00-00 00:00:00' && $ftchpdfdatars->m_out_time < $mstrout2 && $ftchpdfdatars->out_app_status == '3')
                        {
                          
                          $chkodmout = mysqli_query($con,"SELECT id FROM hr_outstation_duty WHERE '$pdate' BETWEEN intime AND outtime AND ofc_outtime='After' AND od_status='Approved' and p_name = '$emp_id2'");
                          $chkodmoutrw = mysqli_num_rows($chkodmout);
                          if($chkodmoutrw>0)
                          {
                                  $outtime =$mstrout2;
                                  echo $outtime;
                          }
                          else{
                              $motm=$ftchpdfdatars->m_out_time;
                              $outtime=date('H:i:s',strtotime($motm));
                              echo $outtime;
                              }
                          //echo 'hi';
          
                          }
                      else if($ftchpdfdatars->m_out_time != '0000-00-00 00:00:00' && $ftchpdfdatars->m_out_time > $mstrout2 && $ftchpdfdatars->out_app_status == '3')
                        {
                          
                              $motm=$ftchpdfdatars->m_out_time;
                              $outtime=date('H:i:s',strtotime($motm));
                              echo $outtime;
                      }
                      else if($ftchpdfdatars->p_out_time == '00:00:00' && $ftchpdfdatars->m_out_time == '0000-00-00 00:00:00')
                        {
                          
                          $chkodotm = mysqli_query($con,"SELECT id FROM hr_outstation_duty WHERE '$pdate'=DATE(intime) AND ofc_outtime='After' AND od_status='Approved' and p_name = '$emp_id2'");
                          $chkodotmrw = mysqli_num_rows($chkodotm);
                            if($chkodotmrw>0)
                                {
                                  $outtime =$mstrout2;
                                  echo $outtime;
                              
                                }
                            else{
                                  
                                  $potm=$ftchpdfdatars->p_out_time;
                                  $outtime=date('H:i:s',strtotime($potm));
                                  echo $outtime;
                                }
                        }
                      else {
                          $outtime='00:00:00';
                          echo $outtime;
                        }
            
                  }
                    else
                    {
                      echo $outtime='00:00:00';
                    }
                  }
                  else
                  {
                    echo $outtime='00:00:00';   
                  }
              }
                //------New Out-Time End

               
                ?></td>
            <td style="height:100%;width:100%;padding-left:7px;border: 2px solid black;"><?php echo  $ftchpdfdatars->latecome;?></td>
            <td style="height:100%;width:100%;padding-left:7px;border: 2px solid black;"><?php echo  $ftchpdfdatars->earlyleave;?></td>
            <td style="height:100%;width:100%;padding-left:7px;border: 2px solid black;"><?php 
                      $outtimeonly = date('H:i:s', strtotime($outtime));
                      $outtmr = new DateTime($outtimeonly);  
                      $intmr = new DateTime($intime);
                      $duration = $intmr ->diff($outtmr);
                      $duration = $duration ->format('%h')." Hrs ".$duration->format('%i')." Min"; //echo  $duration;
                      //------------
                      echo $duration  = $ftchpdfdatars->duration;
                      ?></td>
            <td style="height:100%;width:100%;padding-left:7px;border: 2px solid black;">
              <?php

                //--------New Status Start
                if($newDate >= '2024-08-01'){
                  $ftchattend_exist = mysqli_query($con,"SELECT loc_type,loc_id FROM hr_attendance_mstr WHERE mstr_emp_id='$id' AND pdate='$newDate'");
               
                  $ftchattend_existrws = mysqli_num_rows($ftchattend_exist);
                  if($ftchattend_existrws>0)
                  {
                     $ftchattend_vls = mysqli_fetch_object($ftchattend_exist);
                     $l_type = $ftchattend_vls->loc_type;
                     $loc_type = $l_type;
                     $l_ids = $ftchattend_vls->loc_id;
                     $years = date('Y', strtotime($newDate)); 
                     $months = date('m',strtotime($newDate));
                     $unique_ids = $l_ids.'-'.$l_type.'-'.$years.'-'.$months;
                     // echo 'unique_ids :- '.$unique_ids.'---'.$id;
                     //Checking for attendance processed record.
                     $attdata = checkattendance($con,$unique_ids,$id);
                     //  echo '<pre>';
                     //  print_r($attdata);
                     if($attdata[0] > 0)
                     {
                        $qrystmnt = mysqli_query($con,"SELECT att_status FROM attendance_status WHERE mstr_emp_id='$id' AND att_date='$newDate' AND unique_id='$unique_ids'");
                        $qrystmnt_vls = mysqli_fetch_object($qrystmnt);
                        $attStatus = $qrystmnt_vls->att_status;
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
                        if($attStatus=='FL' || $attStatus=='FL.'){
                           $stsClr = "red";
                        }
                        if($attStatus=='FHL,SHA' || $attStatus=='FHL,SHA.'){
                           $stsClr = "red";
                        }
                        if($attStatus=='P. FHL' || $attStatus=='P. FHL.'){
                           $attStatus = '<b style="color:green;">P.</b> <b style="color:red;">FHL.</b>';
                        }
                        if($attStatus=='SHL,FHA' || $attStatus=='SHL,FHA.'){
                           $stsClr = "red";
                        }
                        if($attStatus=='FHA,SHL' || $attStatus=='FHA,SHL.'){
                           $stsClr = "red";
                        }
                        if($attStatus=='P,SHL' || $attStatus=='P,SHL.'){
                           $attStatus = '<b style="color:green;">P.</b> <b style="color:red;">SHL.</b>';
                        }
                        if($attStatus=='P. SHL' || $attStatus=='P. SHL.'){
                           $attStatus = '<b style="color:green;">P.</b> <b style="color:red;">SHL.</b>';
                        }
                        if($attStatus=='S' || $attStatus=='S.'){
                           $stsClr = "Fuchsia";
                        }
                        if($attStatus=='OFF OD' || $attStatus=='OFF OD.' || $attStatus=='ON OD.' || $attStatus=='OSD.'){
                           $stsClr = "orange";
                        }
                        echo '<span style="color:'.$stsClr.'"><b>'.$attStatus.'</b></span>';
                     }else{
                        include('new_attendance_status.php');
                     }
                  }
               }else{
                    if(isset($ftchpdfdatars->loc_type) && ($ftchpdfdatars->loc_type == 'office' || $ftchpdfdatars->loc_type == 'fact'))
                    {
                    $year = date('Y',strtotime($pdate));
                  //---------------------------------------Checking wheather the day is holiday or not.
                    $holi = checkforHoliday($con,$pdate,$ftchpdfdatars->loc_id,$year);
                    // echo $holi;
                  //if($ftchhldyrs>0){echo $holiday = 'H'; }
                  
                  //---------------------------------------Checking wheather the day is sunday or not.
                  $ConverDateTomatch = checkSunday($pdate);
                  
                  
                  //---------------------------------------Checking wheather the day is Additional holiday or not.
                  
                  $adhldy = checkAdditionalholiday($con,$pdate,$ftchpdfdatars->loc_id,$year);
                  
                  //echo $adhldy;
                  //---------------------------------------Checking wheather the day is absent or present.
                  //Checking wheather full leave exist or not...
                  $ftchflrs = FullLeaveornot($con,$pdate,$emp_id2);
                
                  
                  if($ftchpdfdatars->in_app_status == '0' || $ftchpdfdatars->in_app_status == '2' || $ftchpdfdatars->in_app_status == '4' || $ftchpdfdatars->in_app_status == '5'){
                      //Checking wheather Out Station Duty exist or not...
                    
                      $od = ODPresentorNot($con,$pdate,$emp_id2);
                      }
                  else{
                    
                    //Checking On Duty OD..
                    $chkondutyod = mysqli_query($con,"SELECT COUNT(*) AS pod FROM hr_outstation_duty WHERE p_name = '$emp_id2' AND od_type = 'Onduty' AND DATE(intime) = '$pdate' AND DATE(outtime) = '$pdate' AND od_status='Approved' ");
                    $chkondutyodrs = mysqli_fetch_object($chkondutyod);
                    $pod = $chkondutyodrs->pod;
                    
                    //Checking wheather 1st half leave exist or not...
                    $ftch1sthl = mysqli_query($con,"SELECT COUNT(*) AS fsthlf FROM hr_leave_app x, hr_chk_leave y WHERE  x.name='$emp_id2' AND  '$pdate' BETWEEN x.from_date AND x.to_date AND x.unique_id=y.unique_id AND x.first_approve_status = '1' AND x.cncl_status <> '1' AND y.dated='$pdate' AND (y.first_half='1st_half' OR y.first_half='0.5')");
                    $ftch1sthlrw = mysqli_fetch_object($ftch1sthl);
                    $fhl = $ftch1sthlrw->fsthlf;
                    
                    //Checking wheather 2nd half leave exist or not...
                    $ftch2ndhl = mysqli_query($con,"SELECT COUNT(*) AS scndhlf FROM hr_leave_app x, hr_chk_leave y WHERE  x.name='$emp_id2' AND  '$pdate' BETWEEN x.from_date AND x.to_date AND x.unique_id=y.unique_id AND x.first_approve_status = '1' AND x.cncl_status <> '1' AND y.dated='$pdate' AND (y.second_half='2nd_half' OR y.second_half='0.5')");
                    
                    $ftch2ndhlrw = mysqli_fetch_object($ftch2ndhl);
                    $shl = $ftch2ndhlrw->scndhlf;
                    
                    
                    
                    
                    

                    
                    // Second deduction for punch out missing....
                    $ftchouttime = mysqli_query($con,"SELECT COUNT(*)AS hlfabs FROM hr_attendance_mstr x WHERE x.in_app_status IN ('1','3') 
    AND (x.out_app_status='0' OR x.out_app_status='2') AND x.pdate = '$pdate' AND x.mstr_emp_id='$emp_id2' 
    AND NOT EXISTS(SELECT z.* FROM hr_leave_app z WHERE z.name='$emp_id2' AND x.pdate BETWEEN z.from_date AND z.to_date AND z.first_approve_status = '1' AND z.cncl_status<>'1') AND DAYNAME(x.pdate) not in ('Sunday') 
    AND NOT EXISTS(SELECT k.dated FROM hr_common_holidays k,hr_holidays l WHERE k.unique_id=l.unique_id AND l.comm_app_status = '1' AND l.office='$ftchpdfdatars->loc_id' AND l.year='$year' AND k.dated = x.pdate) 
    AND NOT EXISTS(SELECT m.dated FROM hr_addional_holidays m, hr_holidays n WHERE m.unique_id=n.unique_id AND m.add_app_status = '1' AND n.office='$ftchpdfdatars->loc_id' AND n.year='$year' AND m.dated = x.pdate)
    AND NOT EXISTS(SELECT DATE(p.intime) AS oddate1 FROM hr_outstation_duty p WHERE p.p_name='$emp_id2' AND p.od_type='Onduty' AND DATE(p.intime)=x.pdate AND p.ofc_intime='After' AND DATE(p.outtime)=x.pdate AND p.ofc_outtime='After' AND p.od_status= 'Approved')
    AND NOT EXISTS(SELECT DATE(q.intime) AS oddate2 FROM hr_outstation_duty q WHERE q.p_name='$emp_id2' AND q.od_type='Outstation Duty' AND DATE(q.intime)=x.pdate AND q.ofc_intime='After' AND q.od_status= 'Approved')");
                    $ftchouttimerw = mysqli_fetch_object($ftchouttime);
                    $outnull = $ftchouttimerw->hlfabs;
                    
                    
                    
                    // First deduction for befor lunch time punch out....

                    $ttlfulabsnt1 = mysqli_query($con,"SELECT x.pdate FROM hr_attendance_mstr x WHERE x.in_app_status IN ('1','3') 
    AND ((x.out_app_status='1' AND x.p_out_time < (SELECT STR_TO_DATE(from_time, '%l:%i %p') FROM hr_timing WHERE office='$ftchpdfdatars->loc_id' AND dated < x.pdate ORDER BY dated DESC LIMIT 1 )) OR (x.out_app_status='3' AND TIME(x.m_out_time) < (SELECT STR_TO_DATE(from_time, '%l:%i %p') FROM hr_timing WHERE office='$ftchpdfdatars->loc_id' AND dated < x.pdate ORDER BY dated DESC LIMIT 1 ))) AND x.pdate = '$pdate' AND x.mstr_emp_id='$emp_id2'
    AND NOT EXISTS(SELECT y.dated FROM hr_leave_app z, hr_chk_leave y WHERE z.unique_id=y.unique_id AND x.pdate BETWEEN z.from_date AND z.to_date AND z.name='$emp_id2' AND z.first_approve_status = '1' AND z.cncl_status <> '1' AND y.`dated`=x.`pdate` AND (y.fullday='fullday' OR y.fullday='1'))
    AND DAYNAME(pdate) not in ('Sunday') 
    AND NOT EXISTS(SELECT k.dated FROM hr_common_holidays k,hr_holidays l WHERE k.unique_id=l.unique_id AND l.comm_app_status = '1' AND l.office='$ftchpdfdatars->loc_id' AND l.year='$year' AND k.dated = x.pdate) 
    AND NOT EXISTS(SELECT n.dated FROM hr_holidays m, hr_addional_holidays n WHERE m.unique_id=n.unique_id AND m.add_app_status = '1' AND m.office='$ftchpdfdatars->loc_id' AND m.year='$year' AND n.dated = x.pdate)
    AND NOT EXISTS(SELECT DATE(p.intime) AS oddate1 FROM hr_outstation_duty p WHERE p.p_name='$emp_id2' AND p.od_type='Onduty' AND DATE(p.intime)=x.pdate AND p.ofc_intime='After' AND DATE(p.outtime)=x.pdate AND p.ofc_outtime='After' AND p.od_status= 'Approved')
    AND NOT EXISTS(SELECT DATE(q.intime) AS oddate2 FROM hr_outstation_duty q WHERE q.p_name='$emp_id2' AND q.od_type='Outstation Duty' AND DATE(q.intime)=x.pdate AND q.ofc_intime='After' AND q.od_status= 'Approved')GROUP BY x.pdate");
                    
                    $ttlfulabsntrw = mysqli_num_rows($ttlfulabsnt1);
                    
                    
                    
                    // Third deduction for after break punch out without approval....
                    /*$ttlhlfabsntpout3 = mysqli_query($con,"SELECT x.pdate FROM hr_attendance_mstr x WHERE x.in_app_status IN ('1','2','3') 
    AND ((x.out_app_status='1' AND x.p_out_time > (SELECT STR_TO_DATE(from_time, '%l:%i %p') FROM hr_timing WHERE office='$loc_id' AND dated < x.pdate ORDER BY dated DESC LIMIT 1 ) 
    AND x.p_out_time < (SELECT SUBTIME(STR_TO_DATE(out_time, '%l:%i %p'),'01:00:00') FROM hr_timing WHERE office='$loc_id' AND dated < x.pdate ORDER BY dated DESC LIMIT 1 )) OR ((x.out_app_status='2' OR x.out_app_status='3') AND TIME(x.m_out_time) > (SELECT STR_TO_DATE(from_time, '%l:%i %p') FROM hr_timing WHERE office='$loc_id' AND dated < x.pdate ORDER BY dated DESC LIMIT 1 ) 
    AND TIME(x.m_out_time) < (SELECT SUBTIME(STR_TO_DATE(out_time, '%l:%i %p'), '01:00:00') FROM hr_timing WHERE office='$loc_id' AND dated < x.pdate ORDER BY dated DESC LIMIT 1 ))) AND x.pdate = '$newDate' AND x.mstr_emp_id='$emp_id' 
    AND NOT EXISTS(SELECT y.dated FROM hr_leave_app z, hr_chk_leave y WHERE z.unique_id=y.unique_id AND x.pdate BETWEEN z.from_date AND z.to_date AND z.name='$emp_id' AND z.first_approve_status = '1' AND z.cncl_status <> '1' AND (y.second_half='2nd_half' OR y.second_half='0.5'))
    AND DAYNAME(pdate) NOT IN ('Sunday')
    AND NOT EXISTS(SELECT a.dated FROM hr_od a WHERE a.office='$loc_id' AND a.dated= '$newDate' AND a.out_time > (SELECT STR_TO_DATE(out_time, '%l:%i %p') FROM hr_timing WHERE office='$loc_id' AND dated < x.pdate ORDER BY dated DESC LIMIT 1 ))
    AND NOT EXISTS(SELECT k.dated FROM hr_common_holidays k,hr_holidays l WHERE k.unique_id=l.unique_id AND l.office='$loc_id' AND l.year='$year' AND k.dated = x.pdate) 
    AND NOT EXISTS(SELECT n.dated FROM hr_holidays m, hr_addional_holidays n WHERE m.id=n.holiday_id AND m.office='$loc_id' AND m.year='$year' AND n.dated = x.pdate)
    AND NOT EXISTS(SELECT DATE(p.intime) AS oddate1 FROM hr_outstation_duty p WHERE p.p_name='$emp_id' AND p.od_type='Onduty' AND DATE(p.intime)=x.pdate AND p.ofc_intime='After' AND DATE(p.outtime)=x.pdate AND p.ofc_outtime='After' AND p.od_status= 'Approved')
    AND NOT EXISTS(SELECT DATE(q.intime) AS oddate2 FROM hr_outstation_duty q WHERE q.p_name='$emp_id' AND q.od_type='Outstation Duty' AND DATE(q.intime)=x.pdate AND q.ofc_intime='After' AND q.od_status= 'Approved')GROUP BY x.pdate");
                    $ttlhlfabsntpoutrw = mysqli_fetch_object($ttlhlfabsntpout3);
                    $ttlhlfabsntpoutrws = mysqli_num_rows($ttlhlfabsntpout3);
        
        */
        
        
        //Total halfday deduction as per punch in after break time but not taken any first half leave... .
            $ttlhlfabsntpin = mysqli_query($con,"SELECT x.pdate FROM hr_attendance_mstr x WHERE x.in_app_status IN ('1','3') 
    AND ((x.in_app_status='1' AND x.p_in_time > (SELECT STR_TO_DATE(from_time, '%l:%i %p') FROM hr_timing WHERE office='$ftchpdfdatars->loc_id' AND dated < x.pdate ORDER BY dated DESC LIMIT 1 ) 
    AND x.p_in_time < (SELECT SUBTIME(STR_TO_DATE(out_time, '%l:%i %p'),'01:00:00') FROM hr_timing WHERE office='$loc_id' AND dated < x.pdate ORDER BY dated DESC LIMIT 1 )) OR (x.in_app_status='3' AND x.m_in_time > (SELECT STR_TO_DATE(from_time, '%l:%i %p') FROM hr_timing WHERE office='$ftchpdfdatars->loc_id' AND dated < x.pdate ORDER BY dated DESC LIMIT 1 ) 
    AND x.m_in_time < (SELECT SUBTIME(STR_TO_DATE(out_time, '%l:%i %p'), '01:00:00') FROM hr_timing WHERE office='$ftchpdfdatars->loc_id' AND dated < x.pdate ORDER BY dated DESC LIMIT 1 ))) AND x.pdate='$pdate' AND x.mstr_emp_id='$emp_id2' 
    AND NOT EXISTS(SELECT y.dated FROM hr_leave_app z, hr_chk_leave y WHERE z.unique_id=y.unique_id AND x.pdate BETWEEN z.from_date AND z.to_date AND z.name='$emp_id2' AND z.first_approve_status = '1' AND z.cncl_status <> '1' AND y.dated=x.pdate AND (y.first_half='1st_half' OR y.second_half='0.5'))
    AND DAYNAME(pdate) NOT IN ('Sunday') 
    AND NOT EXISTS(SELECT k.dated FROM hr_common_holidays k,hr_holidays l WHERE k.unique_id=l.unique_id AND l.comm_app_status = '1' AND l.office='$ftchpdfdatars->loc_id' AND l.year='$year' AND k.dated = x.pdate) 
    AND NOT EXISTS(SELECT n.dated FROM hr_holidays m, hr_addional_holidays n WHERE m.unique_id=n.unique_id AND m.add_app_status = '1' AND m.office='$ftchpdfdatars->loc_id' AND m.year='$year' AND n.dated = x.pdate)
    AND NOT EXISTS(SELECT DATE(p.intime) AS oddate1 FROM hr_outstation_duty p WHERE p.p_name='$emp_id2' AND p.od_type='Onduty' AND DATE(p.intime)=x.pdate AND p.ofc_intime='Before' AND DATE(p.outtime)=x.pdate AND p.od_status= 'Approved')
    AND NOT EXISTS(SELECT DATE(q.intime) AS oddate2 FROM hr_outstation_duty q WHERE q.p_name='$emp_id2' AND q.od_type='Outstation Duty' AND DATE(q.intime)=x.pdate AND q.ofc_outtime='Before' AND q.od_status= 'Approved')GROUP BY x.pdate");
                      

                    $ttlhlfabsntpinrw = mysqli_num_rows($ttlhlfabsntpin);
                    
                    
                    
                    
                    
                    //Half day deduction for in time between 1 hr 10 minutes to 1:30 pm///
    $halfdydctnin = mysqli_query($con,"SELECT x.pdate FROM hr_attendance_mstr x WHERE x.in_app_status IN ('1','3') AND ((x.in_app_status='1' AND x.p_in_time > (SELECT ADDTIME(STR_TO_DATE(in_time, '%l:%i %p'), '01:10:00') FROM hr_timing WHERE office='$ftchpdfdatars->loc_id' AND dated < x.pdate ORDER BY dated DESC LIMIT 1) AND x.p_in_time < (SELECT STR_TO_DATE(from_time, '%l:%i %p') FROM hr_timing WHERE office='$ftchpdfdatars->loc_id' AND dated < x.pdate ORDER BY dated DESC LIMIT 1 )) OR ((x.in_app_status='2' OR x.in_app_status='3') AND x.m_in_time > (SELECT ADDTIME(STR_TO_DATE(in_time, '%l:%i %p'), '01:10:00') FROM hr_timing WHERE office='$ftchpdfdatars->loc_id' AND dated < x.pdate ORDER BY dated DESC LIMIT 1) AND x.m_in_time < (SELECT STR_TO_DATE(from_time, '%l:%i %p') FROM hr_timing WHERE office='$ftchpdfdatars->loc_id' AND dated < x.pdate ORDER BY dated DESC LIMIT 1 ))) AND x.pdate='$pdate' AND x.mstr_emp_id='$emp_id2' AND NOT EXISTS(SELECT k.dated FROM hr_leave_app z, hr_chk_leave k WHERE z.unique_id=k.unique_id AND z.name='$emp_id2' AND x.pdate BETWEEN z.from_date AND z.to_date AND k.dated=x.pdate AND z.cncl_status <> '1' AND (k.first_half='1st_half' OR k.first_half='0.5') AND z.first_approve_status='1') AND NOT EXISTS(SELECT DATE(k.intime) AS oddate1l FROM hr_outstation_duty k WHERE k.p_name='$emp_id2' AND x.pdate=date(k.intime) AND k.ofc_intime = 'Before' AND k.od_status= 'Approved' AND k.od_type = 'Onduty') AND DAYNAME(pdate) NOT IN ('Sunday') AND NOT EXISTS(SELECT k.dated FROM hr_common_holidays k,hr_holidays l WHERE k.unique_id=l.unique_id AND l.comm_app_status = '1' AND l.office='$ftchpdfdatars->loc_id' AND l.year='$year' AND k.dated = x.pdate) AND NOT EXISTS(SELECT n.dated FROM hr_holidays m, hr_addional_holidays n WHERE m.unique_id=n.unique_id AND m.add_app_status = '1' AND m.office='$ftchpdfdatars->loc_id' AND m.year='$year' AND n.dated = x.pdate)");
                  
                    
                    $halfdydctninrw = mysqli_num_rows($halfdydctnin);
          

    //Half day deduction for out time between 1.30 pm to early 45 minutes..
    $halfdydctnout = mysqli_query($con,"SELECT x.pdate FROM hr_attendance_mstr x WHERE x.in_app_status IN ('1','3') 
    AND (
    (x.out_app_status='1' AND x.p_out_time > (SELECT STR_TO_DATE(from_time, '%l:%i %p') FROM hr_timing WHERE office='$ftchpdfdatars->loc_id' AND dated < x.pdate ORDER BY dated DESC LIMIT 1) AND x.p_out_time < (SELECT SUBTIME(STR_TO_DATE(out_time, '%l:%i %p'),'01:10:00') FROM hr_timing WHERE office='$ftchpdfdatars->loc_id' AND dated < x.pdate ORDER BY dated DESC LIMIT 1 )
    ) 
    OR 
    (x.out_app_status='3' AND TIME(x.m_out_time) > (SELECT STR_TO_DATE(from_time, '%l:%i %p') FROM hr_timing WHERE office='$ftchpdfdatars->loc_id' AND dated<x.pdate ORDER BY dated DESC LIMIT 1) AND TIME(x.m_out_time) < (SELECT SUBTIME(STR_TO_DATE(out_time, '%l:%i %p'), '01:10:00') FROM hr_timing WHERE office='$ftchpdfdatars->loc_id' AND dated < x.pdate ORDER BY dated DESC LIMIT 1 )
    )
    ) AND x.pdate='$pdate' AND x.mstr_emp_id='$emp_id2' 
    AND NOT EXISTS(SELECT y.dated FROM hr_leave_app z, hr_chk_leave y WHERE z.unique_id=y.unique_id AND x.pdate BETWEEN z.from_date AND z.to_date AND z.name='$emp_id2' AND z.first_approve_status = '1' AND z.cncl_status<>'1' AND y.dated=x.pdate AND (y.second_half='2nd_half' OR y.second_half='0.5')) 
    AND DAYNAME(pdate) NOT IN ('Sunday') 
    AND NOT EXISTS(SELECT a.dated FROM hr_od a WHERE a.office='$ftchpdfdatars->loc_id' AND a.dated= x.pdate AND a.out_time < (SELECT STR_TO_DATE(out_time, '%l:%i %p') FROM hr_timing WHERE office='$ftchpdfdatars->loc_id' AND dated < x.pdate ORDER BY dated DESC LIMIT 1 ))
    AND NOT EXISTS(SELECT k.dated FROM hr_common_holidays k,hr_holidays l WHERE k.unique_id=l.unique_id AND l.comm_app_status = '1' AND l.office='$ftchpdfdatars->loc_id' AND l.year='$year' AND k.dated = x.pdate) 
    AND NOT EXISTS(SELECT n.dated FROM hr_holidays m, hr_addional_holidays n WHERE m.unique_id=n.unique_id AND m.add_app_status = '1' AND m.office='$ftchpdfdatars->loc_id' AND m.year='$year' AND n.dated = x.pdate) 
    AND NOT EXISTS(SELECT DATE(p.intime) AS oddate1 FROM hr_outstation_duty p WHERE p.p_name='$emp_id2' AND p.od_type='Onduty' AND DATE(p.intime)=x.pdate AND p.ofc_intime='After' AND DATE(p.outtime)=x.pdate AND p.ofc_outtime='After' AND p.od_status= 'Approved') 
    AND NOT EXISTS(SELECT DATE(q.intime) AS oddate2 FROM hr_outstation_duty q WHERE q.p_name='$emp_id2' AND q.od_type='Outstation Duty' AND DATE(q.intime)=x.pdate AND q.ofc_intime='After' AND q.od_status= 'Approved')GROUP BY x.pdate");
                    $halfdydctnoutrw = mysqli_num_rows($halfdydctnout);

                    }



                //Checking for off duty.
                if($ConverDateTomatch == "sunday" || $holi>0 || $adhldy>0)
                {
                    //Checking wheather Out Station Duty exist or not...
                    $offoddtl = mysqli_query($con,"SELECT COUNT(*) AS offod FROM hr_outstation_duty WHERE ((date(intime)<='$pdate' AND outtime='0000-00-00 00:00:00') OR ('$pdate' BETWEEN date(intime) AND date(outtime))) AND od_type='Offduty' AND od_status='Approved' AND p_name='$emp_id2'");
                    $offoddtlrs = mysqli_fetch_object($offoddtl);
                    $offod=$offoddtlrs->offod;
                }
    //Late Come Early Go deduction status.......................................


    //Late Come Count...
    $ttlqry4 = mysqli_query($con,"SELECT x.pdate FROM hr_attendance_mstr x WHERE x.in_app_status IN ('1','3') AND ((x.in_app_status='1' AND x.p_in_time > (SELECT ADDTIME(STR_TO_DATE(in_time, '%l:%i %p'), '00:45:00') FROM hr_timing WHERE office='$ftchpdfdatars->loc_id' AND dated < x.pdate ORDER BY dated DESC LIMIT 1) AND x.p_in_time < (SELECT ADDTIME(STR_TO_DATE(in_time, '%l:%i %p'), '01:10:00') FROM hr_timing WHERE office='$ftchpdfdatars->loc_id' AND dated < x.pdate ORDER BY dated DESC LIMIT 1)) OR ((x.in_app_status='2' OR x.in_app_status='3') AND x.m_in_time > (SELECT ADDTIME(STR_TO_DATE(in_time, '%l:%i %p'), '00:45:00') FROM hr_timing WHERE office='$ftchpdfdatars->loc_id' AND dated < x.pdate ORDER BY dated DESC LIMIT 1) AND x.m_in_time < (SELECT ADDTIME(STR_TO_DATE(in_time, '%l:%i %p'), '01:10:00') FROM hr_timing WHERE office='$ftchpdfdatars->loc_id' AND dated < x.pdate ORDER BY dated DESC LIMIT 1 ))) AND x.pdate='$pdate' AND x.mstr_emp_id='$emp_id2' AND NOT EXISTS(SELECT k.dated FROM hr_leave_app z, hr_chk_leave k WHERE z.unique_id=k.unique_id AND z.name='$emp_id2' AND x.pdate BETWEEN z.from_date AND z.to_date AND k.dated=x.pdate AND z.cncl_status <> '1' AND (k.first_half='1st_half' OR k.first_half='0.5') AND z.first_approve_status='1') AND NOT EXISTS(SELECT DATE(k.intime) AS oddate1l FROM hr_outstation_duty k WHERE k.p_name='$emp_id2' AND x.pdate=date(k.intime) AND k.ofc_intime = 'Before' AND k.od_status= 'Approved' AND k.od_type = 'Onduty') AND DAYNAME(pdate) NOT IN ('Sunday') AND NOT EXISTS(SELECT k.dated FROM hr_common_holidays k,hr_holidays l WHERE k.unique_id=l.unique_id AND l.comm_app_status = '1' AND l.office='$ftchpdfdatars->loc_id' AND l.year='$year' AND k.dated = x.pdate) AND NOT EXISTS(SELECT n.dated FROM hr_holidays m, hr_addional_holidays n WHERE m.unique_id=n.unique_id AND m.add_app_status = '1' AND m.office='$ftchpdfdatars->loc_id' AND m.year='$year' AND n.dated = x.pdate)");

    $latecmrw = mysqli_num_rows($ttlqry4);



    //Early Go Count......
    $ttlfrtherly = mysqli_query($con,"SELECT x.pdate FROM hr_attendance_mstr x WHERE x.in_app_status IN('1','3') AND ((x.out_app_status='1' AND x.p_out_time > (SELECT SUBTIME(STR_TO_DATE(out_time, '%l:%i %p'),'01:10:00') FROM hr_timing WHERE office='$ftchpdfdatars->loc_id' AND dated < x.pdate ORDER BY dated DESC LIMIT 1) AND x.p_out_time < (SELECT SUBTIME(STR_TO_DATE(out_time, '%l:%i %p'),'00:45:00') FROM hr_timing WHERE office='$ftchpdfdatars->loc_id' AND dated < x.pdate ORDER BY dated DESC LIMIT 1 )) OR ((x.out_app_status='2' OR x.out_app_status='3') AND TIME(x.m_out_time) > (SELECT SUBTIME(STR_TO_DATE(out_time, '%l:%i %p'),'01:10:00') FROM hr_timing WHERE office='$ftchpdfdatars->loc_id' AND dated < x.pdate ORDER BY dated DESC LIMIT 1) AND TIME(x.m_out_time) < (SELECT SUBTIME(STR_TO_DATE(out_time, '%l:%i %p'), '00:45:00') FROM hr_timing WHERE office='$ftchpdfdatars->loc_id' AND dated < x.pdate ORDER BY dated DESC LIMIT 1))) AND x.pdate='$pdate' AND x.mstr_emp_id='$emp_id2' AND NOT EXISTS(SELECT y.dated FROM hr_leave_app z, hr_chk_leave y WHERE z.unique_id=y.unique_id AND x.pdate BETWEEN z.from_date AND z.to_date AND z.name='$emp_id2' AND z.first_approve_status = '1' AND z.cncl_status <> '1' AND y.dated=x.pdate AND (y.second_half='2nd_half' OR y.second_half='0.5')) AND DAYNAME(pdate) NOT IN ('Sunday') AND NOT EXISTS(SELECT a.dated FROM hr_od a WHERE a.office='$ftchpdfdatars->loc_id' AND a.dated= x.pdate AND a.out_time < (SELECT STR_TO_DATE(out_time, '%l:%i %p') FROM hr_timing WHERE office='$ftchpdfdatars->loc_id' AND dated < x.pdate ORDER BY dated DESC LIMIT 1 )) AND NOT EXISTS(SELECT k.dated FROM hr_common_holidays k,hr_holidays l WHERE k.unique_id=l.unique_id AND l.comm_app_status = '1' AND l.office='$ftchpdfdatars->loc_id' AND l.year='$year' AND k.dated = x.pdate) AND NOT EXISTS(SELECT n.dated FROM hr_holidays m, hr_addional_holidays n WHERE m.unique_id=n.unique_id AND m.add_app_status = '1' AND m.office='$ftchpdfdatars->loc_id' AND m.year='$year' AND n.dated = x.pdate) AND NOT EXISTS(SELECT DATE(p.intime) AS oddate1 FROM hr_outstation_duty p WHERE p.p_name='$emp_id2' AND p.od_type='Onduty' AND DATE(p.intime)=x.pdate AND p.ofc_intime='After' AND DATE(p.outtime)=x.pdate AND p.ofc_outtime='After' AND p.od_status= 'Approved') AND NOT EXISTS(SELECT DATE(q.intime) AS oddate2 FROM hr_outstation_duty q WHERE q.p_name='$emp_id2' AND q.od_type='Outstation Duty' AND DATE(q.intime)=x.pdate AND q.ofc_intime='After' AND q.od_status= 'Approved')GROUP BY x.pdate");

    $earlygorw = mysqli_num_rows($ttlfrtherly);


    //Sunday or not..
    //Holiday or not..
    //Additional Holiday....
    // echo $halfdydctnoutrw;
          
    if($ConverDateTomatch == "sunday"){ echo '<span style="color:Fuchsia"><b>S.</b></span>'; 
    if($offod>0){ echo '<span style="color:orange"><b>OFF OD.</b></span>'; }} 
    else if($holi>0){ echo '<span style="color:pink"><b>H.</b></span>'; 
    if($offod>0){  echo '<span style="color:orange"><b>OFF OD.</b></span>'; } }
    else if($adhldy>0){ echo '<span style=""><b>AH.</b></span>'; if($offod>0){ echo '<span style="color:orange"><b>OFF OD.</b></span>'; }}
    //Absent or not....
    // echo 'hi';
    if($ftchpdfdatars->in_app_status == '0' || $ftchpdfdatars->in_app_status == '2' || $ftchpdfdatars->in_app_status == '4' || $ftchpdfdatars->in_app_status == '5'){
      //echo 'hi';
          if($ftchflrs > 0)
            {
              //echo 'FL.';
              echo '<span style="color:red"><b>FL.</b></span>';
              
            }
          else if($od>0)
            {
              
              echo '<span style="color:orange"><b>OSD.</b></span>';
            }
          else if($ConverDateTomatch != "sunday" && $holi == 0 && $adhldy == 0)
          {
              echo '<span style="color:red"><b>A.</b></span>';
          }
      
    }
    else{
      
      if($pdate > '2023-04-30')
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
              //echo 'FL.';
              echo '<span style="color:red"><b>FL.</b></span>';
              
            }
      else if($ttlfulabsntrw > 0)
          {
          
              echo '<span style="color:red"><b>A.</b></p></span>';
          
          }
      else if($outnullh > 0 || $ttlhlfabsntpinrw > 0 || $halfdydctninrw > 0 || $halfdydctnoutrw > 0)
          {
              $sum = $outnullh + $ttlhlfabsntpinrw + $halfdydctninrw + $halfdydctnoutrw;
              if($sum > 1)
                {   
                echo '<span style="color:red"><b>A.</b></span>';  
                }
              else{
                
                echo '<span style="color:red"><b>HD.</b></span>';
              }
          }
      else if($ttlfulabsntrw > 0 || $outnullf >0 || $flddctinaoutrw>0 )
          {
          
              echo '<span style="color:red"><b>A.</b></p></span>';
          
          }
      else{
          echo '<span style="color:green"><b>P.</b></span>';
          }
    //echo $latecmrw;
      //echo $earlygorw;
      //Late Come deduction....
    
      if($latecmrw > 0 && $lcdcnt == 0)
      {
        
          $lcdcnt ++;
      }
      else if($latecmrw > 0 && $lcdcnt != 0)
      {
            echo '<span style="color:red"><b>FHD.</b></span>';
      }
      
      //Early Go deduction....
      if($earlygorw > 0 && $egdcnt == 0)
      {
        
          $egdcnt ++;
      }
      else if($earlygorw > 0 && $egdcnt != 0)
      {
            echo '<span style="color:red"><b>SHD.</b></span>';
      }
      
      
      
      
      
      if($pod >0)
        {
            echo '<span style="color:orange"><b>ON OD.</b></span>';
        }
      else if($fhl>0)
        {
          echo '<span style="color:red"><b>FHL.</b></span>';
        }
      else if($shl>0)
        {
        echo '<span style="color:red"><b>SHL.</b></span>';
        }
      
      
    


      }
    }//Condition for Site Employee....
              else
                {               //$year = date('Y',strtotime($newDate));
                  //---------------------------------------Checking wheather the day is holiday or not.
                    $holi = checkforHoliday($con,$pdate,$ftchpdfdatars->loc_id,$year);
                  
                  
                  //---------------------------------------Checking wheather the day is sunday or not.
                  $ConverDateTomatch = checkSunday($pdate);
                  
                  
                  //---------------------------------------Checking wheather the day is Additional holiday or not.
                  
                  $adhldy = checkAdditionalholiday($con,$pdate,$ftchpdfdatars->loc_id,$year);
        
        
                  //---------------------------------------Checking wheather the day is absent or present.
                  //Checking wheather full leave exist or not...
                  $ftchflrs = FullLeaveornot($con,$pdate,$emp_id2);

                //Checking wheather 1st half leave exist or not...
                    $ftch1sthl = mysqli_query($con,"SELECT COUNT(*) AS fsthlf FROM hr_leave_app x, hr_chk_leave y WHERE  x.name='$emp_id2' AND  '$pdate' BETWEEN x.from_date AND x.to_date AND x.unique_id=y.unique_id AND x.first_approve_status = '1' AND x.cncl_status <> '1' AND y.dated='$pdate' AND (y.first_half='1st_half' OR y.first_half='0.5')");
                    $ftch1sthlrw = mysqli_fetch_object($ftch1sthl);
                    $fhl = $ftch1sthlrw->fsthlf;
                    
                    //Checking wheather 2nd half leave exist or not...
                    $ftch2ndhl = mysqli_query($con,"SELECT COUNT(*) AS scndhlf FROM hr_leave_app x, hr_chk_leave y WHERE  x.name='$emp_id2' AND  '$pdate' BETWEEN x.from_date AND x.to_date AND x.unique_id=y.unique_id AND x.first_approve_status = '1' AND x.cncl_status <> '1' AND y.dated='$pdate' AND (y.second_half='2nd_half' OR y.second_half='0.5')");
                    
                    $ftch2ndhlrw = mysqli_fetch_object($ftch2ndhl);
                    $shl = $ftch2ndhlrw->scndhlf;
                    
                
                  
                  
                
                  if($ConverDateTomatch == "sunday"){ echo '<span style="color:Fuchsia"><b>S.</b></span>'; } 
                  else if($holi>0){ echo '<span style="color:pink"><b>H.</b></span>'; }
                  else if($adhldy>0){ echo '<span style=""><b>AH.</b></span>'; }
        
                  if($ftchpdfdatars->in_app_status == '1')
                  {
                        
                        if($ftchflrs >0)
                        {
                          echo '<span style="color:red"><b>FL.</b></span>';
                        }
                        else if($fhl >0)
                        {
                            echo '<span style="color:red"><b>FHL.</b></span>';
                        }
                        else if($shl > 0)
                        {
                            echo '<span style="color:red"><b>SHL.</b></span>';
                        }
                        
                        echo '<span style="color:green"><b>P.</b></span>';
                        
                  }
                  else
                  {
                        if($ftchflrs >0)
                        {
                          echo '<span style="color:red"><b>FL.</b></span>';
                        }
                        else if($ConverDateTomatch != "sunday" && $holi == 0 && $adhldy == 0)
                        {
                          echo '<span style="color:red"><b>A.</b></span>';
                        }
          
                  }
                  
                  }
               }

                //--------New Status End

                  
                        
                
                
                ?></td>
           
       </tr>
        
        
        <?php
			
			
			//echo $current_date;
			//$data1 = getDtls($con, 'cur_loc', 'hr_cv_shortlisting_format', );
			
	}?>
        

        </table>
        
     
	
 </div>
</div>
    </div>
</body>
</html>

<?php
    //}
$html = ob_get_contents();
ob_end_clean();
//echo $html;
// send the captured HTML from the output buffer to the mPDF class for processing.
$mpdf->WriteHTML($html);
// D is for download, I is for browser output, F is for local save, S is to return as string.
$mpdf->Output('Attendance Report-'.date("Y-m-d").'.pdf', 'D'); 
//exit;
									
} 
?>