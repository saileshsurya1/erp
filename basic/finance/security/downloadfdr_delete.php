<?php 
require_once('../../auth.php');
require_once('../../config.php');
$filename = "fd_register_creport_sheet.csv";
$file = fopen($filename,"w");
$lineData = array("Slno","FD Date","FD No.","FD Amount","Bank Ac","Bank Name","Exp Date","Lien","Raised By","Used In","Status");
fputcsv($file,$lineData);
$ordid= $_GET['orgcl'];
$today = date("Y-m-d");
        //$result = mysqli_query($con,"SELECT x.*,y.* FROM `fin_fddtls` x, `fin_fdregister_status` y WHERE x.`id`=y.`fd_id` AND x.`scnd_stgapv` = '2' AND (y.`reg_status`='2' OR y.`reg_status`='3') AND y.`status` = '1' AND x.`orgnist` ='$ordid'");
        $result = mysqli_query($con, "SELECT x.* FROM `fin_fddtls` x WHERE (x.`status`='5' or x.`status`='10') And fdexpr_date > $today AND x.`orgnist`='$ordid' ORDER BY x.`id` DESC"); 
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
    if($fetch->reg_status==2){
      $chst="Cancel";
    }elseif ($fetch->reg_status== 3) {
         $chst="Encashed";
    } 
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