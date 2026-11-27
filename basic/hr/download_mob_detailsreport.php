<?php require_once('../config.php'); ?>
<?php
if (isset($_POST['mobiledetails_report']))
{

$filename = "active_mobiledetails_report.csv";

$file = fopen($filename,"w");


    $lineData = array("Mobile No","Service Provider","Plan","Used By","From","To");
    fputcsv($file,$lineData);


$mobdtlsqry = mysqli_query($con,"SELECT x.id,x.mob_no, x.plan, y.srvc_provider,z.used_by,z.assign_dt, z.recovery_dt, z.recovery_status FROM `hr_mstr_srvcprov` y, `hr_mobile_entry` x LEFT JOIN (SELECT id, mob_id, used_by, assign_dt, recovery_dt, recovery_status FROM hr_mobile_assignrecovry where id IN (SELECT max(id) from hr_mobile_assignrecovry GROUP BY mob_id ORDER BY mob_id)) as z ON x.id = z.mob_id WHERE x.`srvc_provider_id`=y.`id` AND x.`status`='1' order by x.id ASC");
while($fetch = mysqli_fetch_object($mobdtlsqry)){ 

$mobno = $fetch->mob_no; 
$serviceprovider = $fetch->srvc_provider; 
$plan = $fetch->plan; 
$usedby = $fetch->used_by;
    $ftchnm=mysqli_query($con,"SELECT fullname FROM mstr_emp WHERE id='$usedby'");
    $ftchnmrs=mysqli_fetch_object($ftchnm);
$usedby1=$ftchnmrs->fullname;
$from    = $fetch->assign_dt; 
$to  = $fetch->recovery_dt;  


	
$lineData = array($mobno,$serviceprovider,$plan,$usedby1,$from,$to);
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



// Download query for Inactive mobile details.
if (isset($_POST['mobiledetails_reportia']))
{

$filename2 = "inactive_mobiledetails_report.csv";

$file2 = fopen($filename2,"w");


    $lineData = array("Mobile No","Service Provider","Plan","Used By","From","To");
    fputcsv($file2,$lineData);


$mobdtlsqry2 = mysqli_query($con,"SELECT x.id,x.mob_no, x.plan, y.srvc_provider,z.used_by,z.assign_dt, z.recovery_dt, z.recovery_status FROM `hr_mstr_srvcprov` y, `hr_mobile_entry` x LEFT JOIN (SELECT id, mob_id, used_by, assign_dt, recovery_dt, recovery_status FROM hr_mobile_assignrecovry where id IN (SELECT max(id) from hr_mobile_assignrecovry GROUP BY mob_id ORDER BY mob_id)) as z ON x.id = z.mob_id WHERE x.`srvc_provider_id`=y.`id` AND x.`status`='0' order by x.id ASC");
while($fetch2 = mysqli_fetch_object($mobdtlsqry2)){ 

$mobno2 = $fetch2->mob_no; 
$serviceprovider2 = $fetch2->srvc_provider; 
$plan2 = $fetch2->plan; 
$usedby2 = $fetch2->used_by;
    $ftchnm2=mysqli_query($con,"SELECT fullname FROM mstr_emp WHERE id='$usedby2'");
    $ftchnmrs2=mysqli_fetch_object($ftchnm2);
$usedby3=$ftchnmrs2->fullname;
$from2    = $fetch2->assign_dt; 
$to2  = $fetch2->recovery_dt;  


	
$lineData2 = array($mobno2,$serviceprovider2,$plan2,$usedby3,$from2,$to2);
fputcsv($file2,$lineData2);
	
}
fclose($file2); 


// Download
header("Content-Description: File Transfer");
header("Content-Disposition: attachment; filename=".$filename2);
header("Content-Type: application/csv"); 

readfile($filename2);

// deleting file
//unlink($filename);
exit();
										
} 
?>