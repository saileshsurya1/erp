<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>
<?php 
    $filename = "apslive_sheet.csv";
    $file = fopen($filename,"w");
    $lineData = array("Slno","Organisation","Tender Number","State","Dept","Amount","Return Date");
    fputcsv($file,$lineData);
    $ornglv= $_GET['orgnl']; 
    $tdatel= date('Y-m-d');
    $result = mysqli_query($con,"SELECT * FROM `fin_apsdtls` WHERE `status`='2' AND `return_dt` > '$tdatel' AND `orgnstion`='$ornglv' ORDER BY `id` DESC"); 
    $total_results = mysqli_num_rows($result);
        if($total_results == 0) // Set For Record Not Found 
        {
               $Error_message="NO RECORDS FOUND.";
        }
    $i=1; 
    while($fetch=mysqli_fetch_object($result))
    { 
        $slno =  $i;
        $orgp= mysqli_query($con, "SELECT `organisation` FROM `prj_organisation` WHERE `id`='$fetch->orgnstion'");
        $ftporg= mysqli_fetch_object($orgp);
        $orgns= $ftporg->organisation; 
        $tend= mysqli_query($con, "SELECT `tndrnum` FROM `tend_searching` WHERE `id`='$fetch->aps_tender_no'");
        $fted= mysqli_fetch_object($tend);
        $tendername=$fted->tndrnum;
        $bds=$fetch->state_aps;
        $sqry= mysqli_query($con, "SELECT * FROM `prj_state` WHERE `id`='$bds'");
        $fetchst = mysqli_fetch_object($sqry);
        $state = $fetchst->sname;
        $deptid = $fetch->dept_aps;
        $sqry= mysqli_query($con, "SELECT * FROM `tend_department` WHERE `id`='$deptid'");
        $fetchst = mysqli_fetch_object($sqry);
        $dept = $fetchst->department;             
        $chst="Live";
        $lineData = array($slno,$orgns,$tendername,$state,$dept,$fetch->amount,$fetch->return_dt);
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
   unlink($filename);
   exit();
?>