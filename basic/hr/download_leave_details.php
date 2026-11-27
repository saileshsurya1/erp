<?php require_once('../config.php'); ?>
<?php

$filename = "leave_details_report.csv";

$file = fopen($filename,"w");


    $lineData = array("Employee Name","Location","Start Date","End Date","No of LV Duration","Total Lv apply","Date","Full Day","First Half","Second Half","Status");
    fputcsv($file,$lineData);

$curentd = date('Y-m-d');
$lvqry = mysqli_query($con,"SELECT z.id,z.fullname,x.from_date,x.to_date,x.lv_duration,x.t_lv_apply, y.dated,y.fullday,y.first_half,y.second_half, x.first_approve_status, x.reapply_status, x.cncl_status, k.lname FROM hr_leave_app x, hr_chk_leave y, mstr_emp z, hr_location k WHERE x.unique_id=y.unique_id AND x.name=z.id AND x.location=k.id");
while($fetch = mysqli_fetch_object($lvqry)){ 


$emp_name = $fetch->fullname; 
$location = $fetch->lname; 
$frm_date = $fetch->from_date; 
$to_date = $fetch->to_date; 
$lv_duration = $fetch->lv_duration;  
$ttl_lv = $fetch->t_lv_apply; 
$dates = $fetch->dated;
$fldy = $fetch->fullday;
$fsthlf = $ftch->first_half;
$scndhlf = $fetch->second_half;
if($fetch->first_approve_status == '1'){
                                $status='Approved';
                            }else if ($fetch->first_approve_status == '2') {
                                
                                $status='Rejected';
                            }
                            else if($fetch->first_approve_status == '0' && $fetch->reapply_status == '0' && $fetch->cncl_status == '2'){
                               
                                $status='Auto Cancelled';
                            }
                             else if($fetch->first_approve_status == '0' && $fetch->reapply_status == '0' && $fetch->cncl_status != '1'){
                               
                                 $status='Pending';
                            }
                            else if($fetch->first_approve_status == '0' && $fetch->reapply_status == '1'){
                                
                                 $status='ReApply';
                            }
                              else if($fetch->first_approve_status == '0' && $fetch->cncl_status == '1'){
                                
                                  $status='Self Cancelled';
                            }
                            else if($fetch->first_approve_status == '1' && $fetch->cncl_status == '1'){
                                
                                $status='Leave Cancelled';
                            }


	
$lineData = array($emp_name,$location,$frm_date,$to_date,$lv_duration,$ttl_lv,$dates,$fldy,$fsthlf,$scndhlf,$status);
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


?>