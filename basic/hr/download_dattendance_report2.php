<?php require_once('../config.php'); ?>
<?php
if (isset($_POST['attendance_report2']))
{

$filename = "daily_attendance_report.csv";

$file = fopen($filename,"w");
      $lineData = array("Employee id","Employee Name","Date","In time","out time","Duration","Late by","Early by");
    fputcsv($file,$lineData);

    $location = $_POST['location'];
    $month = $_POST['month'];
    $first_date = $month.'-01';
    $fdt  = date('Y-m-d', strtotime($first_date));
    $ldt  = date('Y-m-t', strtotime($first_date)); 
    

    //Function to fetch hr_attendance_mstr data
    function getmsdtdata($con,$uid,$pdate)
    {
        $chkattmstrdata = mysqli_query($con,"SELECT p_in_time,m_in_time,in_status,in_app_status,p_out_time,m_out_time,out_status,out_app_status FROM hr_attendance_mstr WHERE mstr_emp_id='$uid' AND pdate='$pdate'");
            
            $chkattmstrdatarw = mysqli_num_rows($chkattmstrdata);
            $chkattmstrdatars = mysqli_fetch_object($chkattmstrdata);
        $data = array($chkattmstrdatarw,$chkattmstrdatars->p_in_time,$chkattmstrdatars->m_in_time,$chkattmstrdatars->in_status,$chkattmstrdatars->in_app_status,$chkattmstrdatars->p_out_time,$chkattmstrdatars->m_out_time,$chkattmstrdatars->out_status,$chkattmstrdatars->out_app_status);
        
       
        return $data;
    }
    //Function to calculate time duration.
    function duration($intime,$outtime)
    {     
        if($outtime == '00:00:00')
        {
            $durationr = '0Hrs 0Min';
        }
        else{
           $outtmr = new DateTime($outtime);
           $intmr = new DateTime($intime);
           $duration = $intmr ->diff($outtmr);
           $durationr = $duration ->format('%h')." Hrs ".$duration->format('%i')." Min";
        }
                 return $durationr;
    }
    //Function to calculate late by and early by
    function lateearly($con,$location,$pdate,$intime,$outtime)
    {
        
        $chkofctime = mysqli_query($con,"SELECT in_time,out_time FROM hr_timing WHERE office='$location' AND dated <= '$pdate'");
        $chkofctimerw = mysqli_num_rows($chkofctime);
        $chkofctimers = mysqli_fetch_object($chkofctime);
        if($chkofctimerw>0)
        {
            $ointimerw = $chkofctimers->in_time;
            $ointime = date('H:i:s',strtotime($ointimerw));
            $oouttimerw = $chkofctimers->out_time;
            $oouttime = date('H:i:s',strtotime($oouttimerw));
                               $ointimes = new DateTime($ointime);
                               $pintime = new DateTime($intime);
                               $difference = $pintime ->diff($ointimes );
                               $lateby = $difference ->format('%H:%I:%S');
            
                              $oouttimes = new DateTime($oouttime);
                              $pouttime = new DateTime($outtime);
                              $difference2 = $pouttime ->diff($oouttimes);
                              $earlyby = $difference2 ->format('%H:%I:%S');
        }
        else
        {
            $lateby = '00:00:00';
            $earlyby = '00:00:00';
        }
        $lelyby = array($lateby,$earlyby);
        return $lelyby;
        
    }

   
$fetchdata = mysqli_query($con,"SELECT x.mstr_emp_id,x.loc_id,x.pdate,y.fullname FROM hr_attendance_mstr x, mstr_emp y WHERE x.mstr_emp_id=y.id AND x.pdate BETWEEN '$fdt' AND '$ldt' AND x.loc_id='$location'");
    //$fetchmonth = mysqli_fetch_array($fetchdata);
   
    
    
    
    
    while($fetchdatars = mysqli_fetch_object($fetchdata))
    {
        $uid =$fetchdatars->mstr_emp_id;
        $empname = $fetchdatars->fullname;
        $pdate = $fetchdatars->pdate;
        $chkbiodata = mysqli_query($con,"SELECT x.userid, y.fullname, z.pdate AS dates, TIME(MIN(x.attend_time)) AS intime, TIME(MAX(x.attend_time)) AS outtime, TIMEDIFF(TIME(MAX(x.attend_time)), TIME(MIN(x.attend_time))) as DURATION, TIMEDIFF(TIME(min(attend_time)),'10:00:00') as lateby, TIMEDIFF('19:15:00',TIME(max(attend_time))) as earlyby FROM mstr_emp y, hr_attendance_mstr z,hr_attend_bio x WHERE z.pdate=DATE(x.attend_time) AND y.id=z.mstr_emp_id AND z.mstr_emp_id=x.userid AND z.pdate='$pdate' AND z.mstr_emp_id='$uid'");
        //$xyz = "SELECT x.userid, y.fullname, z.pdate AS dates, TIME(MIN(x.attend_time)) AS intime, TIME(MAX(x.attend_time)) AS outtime, TIMEDIFF(TIME(MAX(x.attend_time)), TIME(MIN(x.attend_time))) as DURATION, TIMEDIFF(TIME(min(attend_time)),'10:00:00') as lateby, TIMEDIFF('19:15:00',TIME(max(attend_time))) as earlyby FROM mstr_emp y, hr_attendance_mstr z,hr_attend_bio x WHERE z.pdate=DATE(x.attend_time) AND y.id=z.mstr_emp_id AND z.mstr_emp_id=x.userid AND z.pdate='$pdate' AND z.mstr_emp_id='$uid'";
        
        
        $chkbiodatarw = mysqli_num_rows($chkbiodata);
        $chkbiodatars = mysqli_fetch_object($chkbiodata);
        
        
        if($chkbiodatarw > 0 && $chkbiodatars->intime != $chkbiodatars->outtime && !empty($chkbiodatars->userid))
        {
            
            $date = $chkbiodatars->dates;
            $intimef = $chkbiodatars->intime;
            $outtimef= $chkbiodatars->outtime;
            $duration =$chkbiodatars->DURATION;
            $latebyf = $chkbiodatars->lateby;
            $earlybyf = $chkbiodatars->earlyby;
            
        }
        else if($chkbiodatarw>0 && $chkbiodatars->intime == $chkbiodatars->outtime && !empty($chkbiodatars->userid))
        {    
            
            $pdate = $chkbiodatars->dates;
            $mstrdata = getmsdtdata($con,$uid,$pdate);
            //Fetching in time.
            if($mstrdata[3] == '1')
            {
                $intimef = $mstrdata[1];
            }
            else if($mstrdata[3] == '3' && $mstrdata[4] == '2' )
            {
                $intimef = $mstrdata[2];
            }
            //Fetching out time.
            if($mstrdata[7] == '1')
            {
                $outtimef = $mstrdata[5];
            }
            else if($mstrdata[7] == '3' && $mstrdata[8] == '2' )
            {
                $outtimef = $mstrdata[6];
            }
            $duration = duration($intimef,$outtimef);
            $lterlycal = lateearly($con,$location,$pdate,$intimef,$outtimef);
            $latebyf = $lterlycal[0];
            $earlybyf = $lterlycal[1];
            
        }
       /* else if(empty($chkbiodatars->userid)){
            $mstrdata = getmsdtdata($con,$uid,$pdate);
            if($mstrdata[0]>0){
            //Fetching in time.
            if($mstrdata[3] == '1')
            {
                $intimef = $mstrdata[1];
            }
            else if($mstrdata[3] == '3' && $mstrdata[4] == '2' )
            {
                $intimef = $mstrdata[2];
            }
            //Fetching out time.
            if($mstrdata[7] == '1')
            {
                $outtimef = $mstrdata[5];
            }
            else if($mstrdata[7] == '3' && $mstrdata[8] == '2' )
            {
                $outtimef = $mstrdata[6];
            }
            $duration = duration($intimef,$outtimef);
            $lterlycal = lateearly($location,$pdate,$intime,$outtime);
            $latebyf = $lterlycal[0];
            $earlybyf = $lterlycal[1];
            
          }
        }*/
          else
          {
              $intimef = '00:00:00';
              $outtimef = '00:00:00';
              $duration = '0 Hrs 0 Min';
              $latebyf = '00:00:00';
              $earlybyf = '00:00:00';
          }
     
   
	
$lineData = array($uid,$empname,$pdate,$intimef,$outtimef,$duration,$latebyf,$earlybyf);
fputcsv($file,$lineData);
	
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
?>