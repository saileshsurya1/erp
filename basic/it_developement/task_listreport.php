<?php require_once('../auth.php'); 
 require_once('../config.php'); 
 ?>
<?php
// Excel download for task_list.php

if (isset($_POST['task_list_report'])){

$filename = "task_list_report.csv";

$file = fopen($filename,"w");


    $lineData = array("sl no.","Task Id","Type","Title","Status","Assignee","Exp start date", "Exp end date","start date","end date","reporter");
    fputcsv($file,$lineData);


// $ofrltr_dtlsqry = mysqli_query($con,"SELECT a.*,e.fullname as assigned FROM it_dev_task_create a LEFT JOIN mstr_emp e on a.reporter = e.id ORDER BY a.id DESC");
 $ofrltr_dtlsqry = mysqli_query($con,"SELECT i.*,m.fullname,e.fullname as assigned  FROM it_dev_task_create as i LEFT JOIN mstr_emp as m on i.assigned_to = m.id LEFT JOIN mstr_emp as e on i.reporter = e.id ORDER BY i.id DESC");
$i = 1;
while($fetch = mysqli_fetch_object($ofrltr_dtlsqry)){ 
$slno = $i;
$task_id = $fetch->task_id; 
if($fetch->task_type == '1') {
            $taskType = "New";
	} elseif ($fetch->task_type == '2') {
	    $taskType = "Modification";
	} elseif ($fetch->task_type == '3') {
	    $taskType = "Rectification";
	}
$title = $fetch->title;
if($fetch->status == '0') {
        $statusfetch = "To do";
    } elseif ($fetch->status == '1') {
        $statusfetch = "Done";
    } elseif ($fetch->status == '2') {
        $statusfetch = "Inprogress";
    } elseif ($fetch->status == '3') {
        $statusfetch = "Hold";
    } elseif ($fetch->status == '4') {
        $statusfetch = "Confirmation Pending";
    }
$name = $fetch->fullname;
if($fetch->exp_start_date == '0000-00-00') {
        $expStartDate = '';
    } else {
        $expStartDate = date("d-m-Y", strtotime($fetch->exp_start_date));
    }
if(empty($fetch->exp_end_date) || $fetch->exp_end_date == '0000-00-00') {
        $expEndDate = '';
    } else {
        $expEndDate = date("d-m-Y", strtotime($fetch->exp_end_date));
    }
if(empty($fetch->start_date) || $fetch->start_date == '0000-00-00') {
        $startDate = '';
    } else {
        $startDate = date("d-m-Y", strtotime($fetch->start_date));
    }
    if(empty($fetch->end_date) || $fetch->end_date == '0000-00-00') {
        $endDate = '';
    } else {
        $endDate = date("d-m-Y", strtotime($fetch->end_date));
    }
$assigned = $fetch->assigned;

$lineData = array($slno,$task_id,$taskType,$title,$statusfetch,$name,$expStartDate,$expEndDate,$startDate,$endDate,$assigned);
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

// Excel download for task_admin_mstr_list.php

if (isset($_POST['task_admin_mstr_list_report'])){

$filename = "task_admin_mstr_list_report.csv";

$file = fopen($filename,"w");


    $lineData = array("sl no.","Admin");
    fputcsv($file,$lineData);

 $ofrltr_dtlsqry = mysqli_query($con,"SELECT i.*,e.fullname FROM it_dev_task_admin_master as i LEFT JOIN mstr_emp as e on e.id = i.emp_id");
$i = 1;
while($fetch = mysqli_fetch_object($ofrltr_dtlsqry)){ 
$slno = $i;
$name = $fetch->fullname; 

$lineData = array($slno,$name);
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
?>