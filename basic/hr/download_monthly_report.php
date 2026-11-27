<?php
require_once('../config.php'); ?>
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
    $ldt  = date('Y-m-t', strtotime($first_date)); // A leap year!
   

//echo 'hi';exit();
$fetchdata = mysqli_query($con,"SELECT x.mstr_emp_id,x.loc_id,x.pdate,y.fullname FROM hr_attendance_mstr x, mstr_emp y WHERE x.mstr_emp_id=y.id AND x.pdate BETWEEN '$fdt' AND '$ldt' AND x.loc_id='1'");
    $xyz = "SELECT x.mstr_emp_id,x.loc_id,x.pdate,y.fullname FROM hr_attendance_mstr x, mstr_emp y WHERE x.mstr_emp_id=y.id AND x.pdate BETWEEN '$fdt' AND '$ldt' AND x.loc_id='1'";
    
  
    while($fetchdatars = mysqli_fetch_object($fetchdata))
    {
        $uid =$fetchdatars->mstr_emp_id;
       // echo $uid
        $pdate = $fetchdatars->pdate;
        $chk1 = mysqli_query($con,"SELECT userid FROM hr_attend_bio WHERE userid='$uid' AND DATE(attend_time)='$pdate' LIMIT 1");
        $chk1rw = mysqli_num_rows($chk1);
        $chk1rs = mysqli_fetch_object($chk1);
        //$chk1rs->userid;
       
        if($chk1rs->userid!= '')
        {
            $ftchdata= mysqli_query($con,"SELECT x.userid, y.fullname, z.pdate AS dates, TIME(MIN(x.attend_time)) AS intime, TIME(MAX(x.attend_time)) AS outtime, TIMEDIFF(TIME(MAX(x.attend_time)), TIME(MIN(x.attend_time))) as DURATION, TIMEDIFF(TIME(min(attend_time)),'10:00:00') as lateby, TIMEDIFF('19:15:00',TIME(max(attend_time))) as earlyby FROM mstr_emp y, hr_attendance_mstr z,hr_attend_bio x WHERE z.pdate=DATE(x.attend_time) AND y.id=z.mstr_emp_id AND z.mstr_emp_id=x.userid AND z.pdate='$pdate' AND z.mstr_emp_id='$uid'");
         
            $ftchdatars = mysqli_fetch_object($ftchdata);
            $empid= $ftchdatars->userid;
            $empname = $ftchdatars->fullname;
            $date = $ftchdatars->dates;
            $intime = $ftchdatars->intime;
            $outtime= $ftchdatars->outtime;
            $duration =$ftchdatars->DURATION;
             $lateby = $ftchdatars->lateby;
            $earlyvy = $ftchdatars->earlyby;
           
             //$msg='hi';
        }
        else{
            $empid= $fetchdatars->mstr_emp_id;
            $empname = $fetchdatars->fullname;
            $date = $fetchdatars->pdate;
            $intime = '00:00:00';
            $outtime= '00:00:00';
            $duration ='00:00:00';
             $lateby = '00:00:00';
            $earlyvy = '00:00:00';
             //$msg='Hello';
        }
        
   
	
$lineData = array($empid,$empname,$pdate,$xyz,$first_date,$ldt,$fdt,$month);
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