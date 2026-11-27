<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>
<?php 
$filename = "fd_register_lreport_sheet.csv";

$file = fopen($filename,"w");
$lineData = array("Slno","FD Date","FD No.","FD Amount","Bank Ac","Bank Name","Exp Date","Lien","Raised By","Used In","Status");
 fputcsv($file,$lineData);
$ordidl= $_GET['orglv'];
                   
                $result = mysqli_query($con,"SELECT * FROM `fin_fddtls` WHERE `id` NOT IN (SELECT `fd_id` FROM `fin_fdregister_status` WHERE `reg_status`='2' OR `reg_status`='3' AND `status`='1') AND `status` = '1' AND `orgnist` ='$ordidl'"); 
            

        $total_results = mysqli_num_rows($result);
        if($total_results == 0) // Set For Record Not Found 
        {
          $Error_message="NO RECORDS FOUND.";
        }
     
$i=1; 
while($fetch=mysqli_fetch_object($result))
{

  
  $slno =  $i;
  $fddate = $fetch->fd_date;
  $fdno = $fetch->fd_no;
  $fdamt = $fetch->fd_amt;
  $fdacn = $fetch->accntno;
  $fdbaknm = $fetch->fd_banknm;
  $fdexpdt = $fetch->fdexpr_date;
  $fdln = $fetch->fd_lien;
    $sqlrby= mysqli_query($con, "SELECT `fullname` FROM `mstr_emp` WHERE `id`='$fetch->created_by'");
                        $fetchemp = mysqli_fetch_object($sqlrby);
                       $fdby = $fetchemp->fullname;
    $usinfd= "";    


  
$chst="Live";

  
        
                       $lineData = array($slno,$fddate,$fdno,$fdamt,$fdacn,$fdbaknm,$fdexpdt,$fdln,$fdby,$usinfd,$chst);

                                      
  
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