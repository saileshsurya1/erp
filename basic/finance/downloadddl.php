<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>
<?php 
$filename = "dd_register_lreport_sheet.csv";

$file = fopen($filename,"w");
$lineData = array("Slno","Organisation","DD No","DD Date","DD Exp Date","DD Amount","Beneficiary","Payable Branch","Bank Name","Account No.","Raised By","Status");
 fputcsv($file,$lineData);

$ornglv= $_GET['orgnl']; 

$tdatel= date('Y-m-d');
                   
$result = mysqli_query($con,"SELECT * FROM `fin_ddtls` WHERE '$tdatel' < `ddexpr_date` AND `scndstg_apv`='2' AND `finaldd_status`='1' AND `status`='1' AND `orgns_dd`='$ornglv' ORDER BY `id` DESC"); 
                 

$total_results = mysqli_num_rows($result);
if($total_results == 0) // Set For Record Not Found 
{
    $Error_message="NO RECORDS FOUND.";
}
     
$i=1; 
while($fetch=mysqli_fetch_object($result))
{

  
  $slno =  $i;
 $orgp= mysqli_query($con, "SELECT `organisation` FROM `prj_organisation` WHERE `id`='$fetch->orgns_dd'");
                           $ftporg= mysqli_fetch_object($orgp);

                        $orgns= $ftporg->organisation; 
  $ddno = $fetch->dd_no;
  $ddate = $fetch->dd_date;
  $ddexpdt = $fetch->ddexpr_date;
  $ddamt = $fetch->dd_amt;
  $ddbnf = $fetch->benfry_dd;
  $ddbrn = $fetch->pbranch_dd;
  $ddbnknm = $fetch->dd_banknm;
  $ddancn = $fetch->dd_accntno;
  $emps= mysqli_query($con, "SELECT `fullname` FROM `mstr_emp` WHERE `id`='$fetch->created_by'");
                        $fetche= mysqli_fetch_object($emps);

                      $ddby= $fetche->fullname;

  $chst="Live";

      
        
                       $lineData = array($slno,$orgns,$ddno,$ddate,$ddexpdt,$ddamt,$ddbnf,$ddbrn,$ddbnknm,$ddancn,$ddby,$chst);

                                      
  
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