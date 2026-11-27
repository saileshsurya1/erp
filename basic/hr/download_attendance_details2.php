<?php require_once('../config.php'); ?>
<?php
if (isset($_POST['attendance_raise_report']))
{

$filename = "attendance_raise_report.csv";

$file = fopen($filename,"w");


    $lineData = array("SL. NO","Employee id","Employee Name","Location","Department","Fstlt","2nd late","3rd late","4TH late","1st early","2nd early","3rd early","4th early","Present","Absent","Off Days","OD","Total","FL","HL","AP","AB","LV Blnc","LA","AO","Leave CB","Present Days");
    fputcsv($file,$lineData);
    
    
          $year = $_POST['year'];
          $month = $_POST['month'];
          $locationid = $_POST['locationid'];
          $loc_type =$_POST['loc_type'];
    
$ftchdtls = mysqli_query($con,"SELECT * FROM hr_attendance_monthly_details WHERE pyear='$year' AND pmonth='$month' AND l_id='$locationid' AND l_type = '$loc_type' ");
   $slno = 1; 
while($ftchdtlsrs = mysqli_fetch_object($ftchdtls))
{
  
     $emp_id = $ftchdtlsrs->mstr_id;
     $emp_name = $ftchdtlsrs->emp_name;
    
      $yrmntharray = array($year,$month);
      $yrmnth= implode('-',$yrmntharray);
      $lday = date("Y-m-t", strtotime($yrmnth));
      $ftchdpt = mysqli_query($con,"SELECT y.dept_name,z.lname FROM `hr_attendance_mstr` x, `hr_department` y, `hr_location` z WHERE x.dept=y.id AND x.loc_id=z.id AND x.`mstr_emp_id`='$ftchdtlsrs->mstr_id' AND x.`pdate`='$lday'");
      $ftchdptrs =  mysqli_fetch_object($ftchdpt);
      $ftchdptrw = mysqli_num_rows($ftchdpt);
      $dept=$ftchdptrs->dept_name;
      $lname=$ftchdptrs->lname;
    
    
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
     $tpd = $ftchdtlsrs->pd;
     $tcb = $tlb - $tla;
  
$lineData = array($slno,$emp_id,$emp_name,$lname,$dept,$fstlt,$sndlt,$trdlt,$fthlt,$fsterly,$snderly,$trderly,$ftherly,$ttlprsnt,$ttlabsnt,$offdy,$tod,$trprt,$tfl,$thl,$tap,$tab,$tlb,$tla,$tao,$tcb,$tpd);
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