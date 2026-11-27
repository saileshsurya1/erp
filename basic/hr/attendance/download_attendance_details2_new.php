<?php require_once('../../config.php'); ?>
<?php
if (isset($_POST['attendance_raise_report']))
{

$filename = "attendance_raise_report.csv";

$file = fopen($filename,"w");


    $lineData = array("SL. NO","Employee id","Employee Name","Location","Department","Fstlt","2nd late","3rd late","4TH late","1st early","2nd early","3rd early","4th early","Present","Absent","Off Days","OD","Total","FL","HL","AP","AB","LV Blnc","LA","AO","OT","Leave CB","Present Days");
    fputcsv($file,$lineData);
    
    
          $year = $_POST['year'];
          $month = $_POST['month'];
          $locationid = $_POST['locationid'];
          $loc_type =$_POST['loc_type'];
          $uniqueid =$_POST['unique_id'];
    
$ftchdtls = mysqli_query($con,"SELECT * FROM hr_attendance_monthly_details WHERE unique_id='$uniqueid' ");
   $slno = 1; 
while($ftchdtlsrs = mysqli_fetch_object($ftchdtls))
{
  
     $emp_id = $ftchdtlsrs->mstr_id;
     $emp_name = $ftchdtlsrs->emp_name;
     $ftchloc = mysqli_query($con,"SELECT `id`,`lname` FROM `hr_location` WHERE `id`='$ftchdtlsrs->l_id'");
     $ftchlocrs = mysqli_fetch_object($ftchloc); 
     $l_name = $ftchlocrs->lname;
     $ftchdept = mysqli_query($con,"SELECT MAX(y.id) AS attid,x.dept_name,x.id FROM `hr_department` x,`hr_attendance_mstr` y WHERE x.`id` = y.`dept` AND y.`mstr_emp_id`='$ftchdtlsrs->mstr_id' AND YEAR(y.`pdate`)='$year' AND MONTH(y.`pdate`)='$month'");
     
     $ftchdeptrs = mysqli_fetch_object($ftchdept); 
     $d_name = $ftchdeptrs->dept_name;
     
     $fstlt = $ftchdtlsrs->flentry;
     $sndlt = $ftchdtlsrs->slentry;
     $trdlt = $ftchdtlsrs->tlentry; 
     $fthlt = $ftchdtlsrs->frthlentry;
     $fsterly = $ftchdtlsrs->feleave;
     $snderly = $ftchdtlsrs->seleave; 
     $trderly = $ftchdtlsrs->teleave; 
     $ftherly = $ftchdtlsrs->frtheleave; 
     $ttlprsnt = $ftchdtlsrs->present; 
     $ttlabsnt = $ftchdtlsrs->ttlabsent;
     $offdy = $ftchdtlsrs->offday; 
     $tod = $ftchdtlsrs->od;
     $trprt = $ftchdtlsrs->totalrpt;
     $tfl = $ftchdtlsrs->fl;
     $thl = $ftchdtlsrs->hl; 
     $tap = $ftchdtlsrs->ap;
     $tab = $ftchdtlsrs->ab; 
     $tlb = $ftchdtlsrs->lb;
     $tla = $ftchdtlsrs->la;
     $tao = $ftchdtlsrs->ao; 
     $tot = $ftchdtlsrs->ot; 
     $tpd = $ftchdtlsrs->pd;
     //$tcb = $tlb - $tla;
     $tcb = ($tlb - $tla + ($tao));
  
$lineData = array($slno,$emp_id,$emp_name,$l_name,$d_name,$fstlt,$sndlt,$trdlt,$fthlt,$fsterly,$snderly,$trderly,$ftherly,$ttlprsnt,$ttlabsnt,$offdy,$tod,$trprt,$tfl,$thl,$tap,$tab,$tlb,$tla,$tao,$tot,$tcb,$tpd);
fputcsv($file,$lineData);
     $slno++;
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