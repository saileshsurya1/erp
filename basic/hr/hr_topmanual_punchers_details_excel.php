<?php require_once('../config.php'); 

if (isset($_POST['manual_report_view'])) {
    echo 'hi';exit;
    $filename = "top25manual_report_view.csv";
    $file = fopen($filename,"w");
    $lineData = array("SL NO","RAISED DATE","APPLIED DATE","TYPE");
    fputcsv($file,$lineData);
    $manualrep_dtlsqry = mysqli_query($con,"SELECT * FROM hr_attendance_mstr WHERE mstr_emp_id = '".$_POST['empname']."' AND DATE_FORMAT(pdate,'%Y-%m') = '".$_POST['yearmonth']."'");
    $i = 1;
    while($fetch_manualrep = mysqli_fetch_object($manualrep_dtlsqry)) { 
        if($fetch_manualrep->in_status == '2') {
            $slno           = $i++;
            $raiseDate      = $fetch_manualrep->created_on; 
            $appliedDate    = $fetch->pdate;
            $type           = 'IN';
        } if($res->out_status == '2') {
            $slno           = $i++;
            $raiseDate      = $fetch_manualrep->created_on; 
            $appliedDate    = $fetch->pdate;
            $type           = 'OUT';
        }
        
        $lineData = array($slno,$raiseDate,$appliedDate,$type);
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