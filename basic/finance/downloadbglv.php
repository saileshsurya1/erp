<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>
<?php 
$filename = "bg_register_lreport_sheet.csv";

$file = fopen($filename,"w");
$lineData = array("Slno","Organisation","BG Date","Doc No","Doc Date","Amount","Bank","Expiry","Issued To","State","Prepared By","Dept","Status");
 fputcsv($file,$lineData);

$ornglv= $_GET['orgnl']; 

 $tdatel= date('Y-m-d');
                   
                $result = mysqli_query($con,"SELECT * FROM `fin_bgdtls` WHERE `bgexpr_dt` > '$tdatel' AND `status`='2' AND `orgnstion`='$ornglv' ORDER BY `id` DESC"); 
                 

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
  $bgprddt = $fetch->bgpreprd_dt;
  $bgdocn = $fetch->bgdoc_no;
  $bgsdt = $fetch->bgd_dt; 
  $bgamt = $fetch->bg_amnt;
  $bgbnknm = $fetch->bg_bnknm;
  $bgexpdt = $fetch->bgexpr_dt;
  $isuto = $fetch->isuedto;
    $statsq = mysqli_query($con, "SELECT `sname` FROM `prj_state` WHERE `id`='$fetch->state_bg'");
             $fetchst = mysqli_fetch_object($statsq);

                        $stnm=$fetchst->sname;
 
  $emps= mysqli_query($con, "SELECT `fullname` FROM `mstr_emp` WHERE `id`='$fetch->created_by'");
                        $fetche= mysqli_fetch_object($emps);

                      $bgby= $fetche->fullname;

          $dptbg= $fetch->dept_bg;            

  $chst="Live";

      
        
                       $lineData = array($slno,$orgns,$bgprddt,$bgdocn,$bgsdt,$bgamt,$bgbnknm,$bgexpdt,$isuto,$stnm,$bgby,$chst);

                                      
  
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